<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Pesanan extends Auth_Controller
{
	protected string $layout = 'layouts/geex';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Order_model', 'orderModel');
		$this->load->model('Car_model', 'carModel');
		$this->load->model('Customer_model', 'customerModel');
		$this->data['auth_user'] = [
			'id'    => $this->session->userdata('user_id'),
			'name'  => $this->session->userdata('user_name') ?: 'Admin RentCar',
			'email' => $this->session->userdata('user_email') ?: 'admin@rentcar.com',
			'role'  => $this->session->userdata('user_role') ?: 'admin',
		];
	}

	public function index(): void
	{
		$page   = max(1, (int) $this->input->get('page'));
		$status = trim((string) $this->input->get('status', true));
		$paged  = $this->orderModel->paginateOrders($page, 8, $status);

		$this->renderLayout('admin/pesanan', [
			'title'            => 'Pesanan Rental — RentCar',
			'page_title'       => 'Pesanan Rental',
			'section_subtitle' => 'Kelola transaksi penyewaan armada Lepas Kunci & Dengan Supir',
			'active_menu'      => 'pesanan',
			'orders'           => $paged['items'],
			'pagination'       => $paged,
			'filter_status'    => $status !== '' ? $status : 'all',
			'cars'             => $this->carModel->searchCatalog([]),
			'customers'        => $this->customerModel->getActiveList(),
			'flash_ok'         => $this->session->flashdata('crud_success'),
			'flash_err'        => $this->session->flashdata('crud_error'),
		]);
	}

	public function save(): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/pesanan');
			return;
		}

		$id            = (int) $this->input->post('id');
		$customerId    = (int) $this->input->post('customer_id');
		$customerName  = trim((string) $this->input->post('customer_name', true));
		$customerPhone = trim((string) $this->input->post('customer_phone', true));
		$carId         = (int) $this->input->post('car_id');
		$carName       = trim((string) $this->input->post('car_name', true));
		$serviceType   = (string) $this->input->post('service_type', true);
		$startDate     = trim((string) $this->input->post('start_date', true));
		$endDate       = trim((string) $this->input->post('end_date', true));

		if ($customerId > 0 && ($customerName === '' || $customerPhone === '')) {
			$cust = $this->customerModel->find($customerId);
			if ($cust) {
				if ($customerName === '') {
					$customerName = (string) $cust->name;
				}
				if ($customerPhone === '') {
					$customerPhone = (string) $cust->phone;
				}
			}
		}

		if ($carId > 0 && $carName === '') {
			$car = $this->carModel->find($carId);
			if ($car) {
				$carName = (string) $car->name;
			}
		}

		if ($customerName === '' || $carName === '' || $startDate === '' || $endDate === '') {
			$this->session->set_flashdata('crud_error', 'Nama penyewa, unit mobil, serta tanggal mulai & selesai wajib diisi.');
			redirect('panel/pesanan');
			return;
		}

		// Auto-register customer into customers table if not yet registered
		if ($customerId <= 0 && $customerPhone !== '') {
			$existingCust = $this->db
				->where('phone', $customerPhone)
				->limit(1)
				->get('customers')
				->row();

			if ($existingCust) {
				$customerId = (int) $existingCust->id;
			} else {
				$customerId = (int) $this->customerModel->create([
					'name'   => $customerName,
					'phone'  => $customerPhone,
					'status' => 'aktif',
				]);
			}
		}

		$startTs = strtotime($startDate);
		$endTs   = strtotime($endDate);
		$days    = ($startTs && $endTs && $endTs >= $startTs)
			? max(1, (int) round(($endTs - $startTs) / 86400))
			: 1;

		$validStatuses = ['menunggu', 'dikonfirmasi', 'disewa', 'selesai', 'dibatalkan'];
		$status = (string) $this->input->post('status', true);
		if (!in_array($status, $validStatuses, true)) {
			$status = 'menunggu';
		}

		if (!in_array($serviceType, ['lepas_kunci', 'dengan_supir'], true)) {
			$serviceType = 'lepas_kunci';
		}

		$payload = [
			'customer_id'     => $customerId > 0 ? $customerId : null,
			'customer_name'   => $customerName,
			'customer_phone'  => $customerPhone,
			'car_id'          => $carId > 0 ? $carId : null,
			'car_name'        => $carName,
			'service_type'    => $serviceType,
			'pickup_location' => trim((string) $this->input->post('pickup_location', true)),
			'start_date'      => $startDate,
			'end_date'        => $endDate,
			'duration_days'   => $days,
			'total_price'     => max(0, (int) preg_replace('/[^0-9]/', '', (string) $this->input->post('total_price'))),
			'status'          => $status,
			'notes'           => trim((string) $this->input->post('notes', true)),
		];

		if ($id > 0) {
			$this->orderModel->update($id, $payload);
			$this->session->set_flashdata('crud_success', 'Pesanan atas nama "' . $customerName . '" berhasil diperbarui.');
		} else {
			$payload['booking_code'] = $this->orderModel->generateBookingCode();
			$this->orderModel->create($payload);
			$this->session->set_flashdata('crud_success', 'Pesanan baru (' . $payload['booking_code'] . ') berhasil ditambahkan.');
		}

		// Auto-sync car status when order is actively rented
		if ($carId > 0 && $status === 'disewa') {
			$this->carModel->update($carId, ['status' => 'disewa']);
		}

		redirect('panel/pesanan');
	}

	/**
	 * Process vehicle return (fuel level, overtime, damage/accident claim, auto car & customer status).
	 */
	public function process_return(): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/pesanan');
			return;
		}

		$orderId = (int) $this->input->post('order_id');
		$order   = $orderId > 0 ? $this->orderModel->find($orderId) : null;
		if (!$order) {
			$this->session->set_flashdata('crud_error', 'Data pesanan tidak ditemukan.');
			redirect('panel/pesanan');
			return;
		}

		$actualReturn = trim((string) $this->input->post('actual_return_date', true)) ?: date('Y-m-d');
		$fuelLevel    = trim((string) $this->input->post('fuel_level', true)) ?: 'Full (100%)';
		$condition    = (string) $this->input->post('return_condition', true);
		if (!in_array($condition, ['aman', 'rusak_ringan', 'kecelakaan'], true)) {
			$condition = 'aman';
		}

		$lateFee   = max(0, (int) preg_replace('/[^0-9]/', '', (string) $this->input->post('late_fee')));
		$fuelFee   = max(0, (int) preg_replace('/[^0-9]/', '', (string) $this->input->post('fuel_fee')));
		$damageFee = max(0, (int) preg_replace('/[^0-9]/', '', (string) $this->input->post('damage_fee')));
		$deposit   = max(0, (int) preg_replace('/[^0-9]/', '', (string) $this->input->post('deposit_amount')));

		$basePrice  = (int) $order->total_price;
		$finalTotal = max(0, $basePrice + $lateFee + $fuelFee + $damageFee - $deposit);
		$damageNotes = trim((string) $this->input->post('damage_notes', true));

		$damagePhoto = (string) ($order->damage_photo ?? '');
		if (!empty($_FILES['damage_photo_file']['name'])) {
			$uploaded = $this->handleDamagePhotoUpload();
			if ($uploaded === null) {
				redirect('panel/pesanan');
				return;
			}
			$damagePhoto = $uploaded;
		}

		$this->orderModel->update($orderId, [
			'actual_return_date' => $actualReturn,
			'fuel_level'         => $fuelLevel,
			'return_condition'   => $condition,
			'late_fee'           => $lateFee,
			'fuel_fee'           => $fuelFee,
			'damage_fee'         => $damageFee,
			'deposit_amount'     => $deposit,
			'final_total'        => $finalTotal,
			'damage_notes'       => $damageNotes,
			'damage_photo'       => $damagePhoto,
			'status'             => 'selesai',
			'returned_at'        => date('Y-m-d H:i:s'),
		]);

		// Auto-update car status based on return condition
		$carId = (int) ($order->car_id ?? 0);
		if ($carId > 0) {
			$nextCarStatus = 'tersedia';
			if ($condition === 'kecelakaan') {
				$nextCarStatus = 'perawatan';
			} elseif ($condition === 'rusak_ringan') {
				$chosen = (string) $this->input->post('next_car_status', true);
				$nextCarStatus = in_array($chosen, ['tersedia', 'perawatan'], true) ? $chosen : 'perawatan';
			}
			$this->carModel->update($carId, ['status' => $nextCarStatus]);
		}

		// Optional: blacklist customer if checked during damage/accident
		$custId = (int) ($order->customer_id ?? 0);
		if ($custId > 0 && $condition !== 'aman' && $this->input->post('blacklist_customer')) {
			$custUpdate = ['status' => 'blacklist'];
			if ($damageNotes !== '') {
				$custUpdate['notes'] = '[' . $order->booking_code . '] ' . $damageNotes;
			}
			$this->customerModel->update($custId, $custUpdate);
		}

		$condLabel = $condition === 'aman' ? 'Aman' : ($condition === 'rusak_ringan' ? 'Kerusakan Ringan' : 'Kecelakaan');
		$this->session->set_flashdata(
			'crud_success',
			'Pengembalian ' . $order->booking_code . ' selesai (' . $condLabel . '). Total akhir: Rp ' . number_format($finalTotal, 0, ',', '.') . '.'
		);
		redirect('panel/pesanan');
	}

	private function handleDamagePhotoUpload(): ?string
	{
		$uploadDir = upload_path('returns');
		if (!is_dir($uploadDir)) {
			@mkdir($uploadDir, 0755, true);
		}

		$file = $_FILES['damage_photo_file'];
		if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
			$this->session->set_flashdata('crud_error', 'Gagal mengunggah foto bukti kerusakan.');
			return null;
		}

		$ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
		if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
			$this->session->set_flashdata('crud_error', 'Format foto bukti harus JPG, PNG, atau WEBP.');
			return null;
		}

		if (($file['size'] ?? 0) > 4 * 1024 * 1024) {
			$this->session->set_flashdata('crud_error', 'Ukuran foto bukti maksimal 4 MB.');
			return null;
		}

		$filename = 'ret_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
		$target   = $uploadDir . DIRECTORY_SEPARATOR . $filename;

		if (!move_uploaded_file($file['tmp_name'], $target)) {
			$this->session->set_flashdata('crud_error', 'Tidak dapat menyimpan foto bukti.');
			return null;
		}

		return 'uploads/returns/' . $filename;
	}

	public function delete($id = null): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/pesanan');
			return;
		}

		$orderId = (int) $id;
		if ($orderId > 0) {
			$this->orderModel->delete($orderId);
			$this->session->set_flashdata('crud_success', 'Data pesanan berhasil dihapus.');
		}

		redirect('panel/pesanan');
	}
}
