<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Armada extends Auth_Controller
{
	protected string $layout = 'layouts/geex';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Car_model', 'carModel');
		$this->data['auth_user'] = [
			'id'    => $this->session->userdata('user_id'),
			'name'  => $this->session->userdata('user_name') ?: 'Admin RentCar',
			'email' => $this->session->userdata('user_email') ?: 'admin@rentcar.com',
			'role'  => $this->session->userdata('user_role') ?: 'admin',
		];
	}

	public function index(): void
	{
		$page    = max(1, (int) $this->input->get('page'));
		$editId  = (int) $this->input->get('edit');
		$editCar = $editId > 0 ? $this->carModel->find($editId) : null;
		$paged   = $this->carModel->paginateCatalog($page, 8);

		$this->renderLayout('admin/armada', [
			'title'            => 'Armada Mobil — RentCar',
			'page_title'       => 'Armada Mobil',
			'section_subtitle' => 'Kelola Katalog Mobil Siap Meluncur (Lepas Kunci & Dengan Supir)',
			'active_menu'      => 'armada',
			'cars'             => $paged['items'],
			'pagination'       => $paged,
			'edit_car'         => $editCar,
			'flash_ok'         => $this->session->flashdata('crud_success'),
			'flash_err'        => $this->session->flashdata('crud_error'),
		]);
	}

	public function save(): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/armada');
			return;
		}

		$id   = (int) $this->input->post('id');
		$name = trim((string) $this->input->post('name', true));

		if ($name === '') {
			$this->session->set_flashdata('crud_error', 'Nama mobil wajib diisi.');
			redirect('panel/armada' . ($id > 0 ? '?edit=' . $id : ''));
			return;
		}

		$imageUrl = trim((string) $this->input->post('image_url', true));
		if (!empty($_FILES['image_file']['name'])) {
			$uploaded = $this->handleImageUpload();
			if ($uploaded === null) {
				redirect('panel/armada' . ($id > 0 ? '?edit=' . $id : ''));
				return;
			}
			$imageUrl = $uploaded;
		}

		$allowSelf   = $this->input->post('allow_self_drive') ? 1 : 0;
		$allowDriver = $this->input->post('allow_with_driver') ? 1 : 0;
		$rawStatus   = (string) $this->input->post('status', true);
		$status      = in_array($rawStatus, ['tersedia', 'disewa', 'perawatan', 'tidak_tersedia'], true)
			? $rawStatus
			: 'tersedia';

		if (!$allowSelf && !$allowDriver && $status === 'tersedia') {
			$status = 'tidak_tersedia';
		}

		$payload = [
			'name'              => $name,
			'category'          => trim((string) $this->input->post('category', true)) ?: 'MPV Keluarga',
			'badge'             => trim((string) $this->input->post('badge', true)),
			'year'              => max(1990, (int) $this->input->post('year')),
			'subtitle'          => trim((string) $this->input->post('subtitle', true)),
			'image_url'         => $imageUrl,
			'seats'             => trim((string) $this->input->post('seats', true)) ?: '5 Kursi',
			'transmission'      => trim((string) $this->input->post('transmission', true)) ?: 'Otomatis',
			'fuel_info'         => trim((string) $this->input->post('fuel_info', true)) ?: '1:15 km/L',
			'features'          => trim((string) $this->input->post('features', true)),
			'price_self_drive'  => max(0, (int) preg_replace('/[^0-9]/', '', (string) $this->input->post('price_self_drive'))),
			'price_with_driver' => max(0, (int) preg_replace('/[^0-9]/', '', (string) $this->input->post('price_with_driver'))),
			'allow_self_drive'  => $allowSelf,
			'allow_with_driver' => $allowDriver,
			'status'            => $status,
			'is_featured'       => $this->input->post('is_featured') ? 1 : 0,
		];

		if ($id > 0) {
			$this->carModel->update($id, $payload);
			$this->session->set_flashdata('crud_success', 'Unit "' . $name . '" berhasil diperbarui.');
		} else {
			$this->carModel->create($payload);
			$this->session->set_flashdata('crud_success', 'Unit "' . $name . '" berhasil ditambahkan ke katalog.');
		}

		redirect('panel/armada');
	}

	public function delete($id = null): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/armada');
			return;
		}

		$carId = (int) $id;
		if ($carId > 0) {
			$this->carModel->delete($carId);
			$this->session->set_flashdata('crud_success', 'Unit mobil berhasil dihapus dari katalog.');
		}

		redirect('panel/armada');
	}

	private function handleImageUpload(): ?string
	{
		$uploadDir = upload_path('cars');
		if (!is_dir($uploadDir)) {
			@mkdir($uploadDir, 0755, true);
		}

		$file = $_FILES['image_file'];
		if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
			$this->session->set_flashdata('crud_error', 'Gagal mengunggah gambar mobil.');
			return null;
		}

		$ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
		if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
			$this->session->set_flashdata('crud_error', 'Format gambar harus JPG, PNG, atau WEBP.');
			return null;
		}

		if (($file['size'] ?? 0) > 4 * 1024 * 1024) {
			$this->session->set_flashdata('crud_error', 'Ukuran gambar maksimal 4 MB.');
			return null;
		}

		$filename = 'car_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
		$target = $uploadDir . DIRECTORY_SEPARATOR . $filename;

		if (!move_uploaded_file($file['tmp_name'], $target)) {
			$this->session->set_flashdata('crud_error', 'Tidak dapat menyimpan file gambar.');
			return null;
		}

		return 'uploads/cars/' . $filename;
	}
}
