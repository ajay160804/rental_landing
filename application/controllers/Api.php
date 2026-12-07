<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Public REST API for RentCar Landing Page
 *
 * Endpoints:
 *   GET /api/landing   - Combined payload (services, featured_car, categories, cars, packages)
 *   GET /api/services  - Lepas Kunci & Dengan Supir config + pickup locations
 *   GET /api/cars      - Catalog & availability search (?service_type, ?category, ?status, ?q)
 *   GET /api/cars/:id  - Single car detail
 *   GET /api/packages  - Pilihan Paket Hemat (?service_type)
 */
#[\AllowDynamicProperties]
class Api extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->output
			->set_header('Access-Control-Allow-Origin: *')
			->set_header('Access-Control-Allow-Methods: GET, POST, OPTIONS')
			->set_header('Access-Control-Allow-Headers: Content-Type, Accept, X-Requested-With');

		if ($this->input->method(true) === 'OPTIONS') {
			$this->output->set_status_header(204)->_display();
			exit;
		}

		$this->load->model('Car_model', 'carModel');
		$this->load->model('Package_model', 'packageModel');
		$this->load->model('Service_config_model', 'serviceModel');
		$this->load->model('Setting_model', 'settingModel');
		$this->load->model('Message_model', 'messageModel');
	}

	/**
	 * GET /api/landing
	 */
	public function landing(): void
	{
		$services = array_map([$this, 'formatService'], $this->serviceModel->getAllModes());
		$carsRaw  = $this->carModel->searchCatalog([]);
		$cars     = array_map([$this, 'formatCar'], $carsRaw);
		$packages = array_map([$this, 'formatPackage'], $this->packageModel->getOrdered(true));
		$settings = $this->settingModel->getAllMap();

		$featured = null;
		foreach ($cars as $car) {
			if (!empty($car['is_featured'])) {
				$featured = $car;
				break;
			}
		}
		if ($featured === null && !empty($cars)) {
			$featured = $cars[0];
		}

		$this->success([
			'settings'     => [
				'business_name'    => $settings['business_name'] ?? 'RentCar',
				'whatsapp_number'  => $settings['whatsapp_number'] ?? '',
				'business_email'   => $settings['business_email'] ?? '',
				'business_hours'   => $settings['business_hours'] ?? '',
				'business_address' => $settings['business_address'] ?? '',
			],
			'services'     => $services,
			'featured_car' => $featured,
			'categories'   => $this->carModel->getCategories(),
			'cars'         => $cars,
			'packages'     => $packages,
		], 'RentCar landing data loaded.');
	}

	/**
	 * GET /api/settings
	 */
	public function settings(): void
	{
		$settings = $this->settingModel->getAllMap();
		$this->success([
			'business_name'    => $settings['business_name'] ?? 'RentCar',
			'whatsapp_number'  => $settings['whatsapp_number'] ?? '',
			'business_email'   => $settings['business_email'] ?? '',
			'business_hours'   => $settings['business_hours'] ?? '',
			'business_address' => $settings['business_address'] ?? '',
		], 'Business settings loaded.');
	}

	/**
	 * POST /api/messages — submit inquiry/message from landing page to admin inbox.
	 */
	public function create_message(): void
	{
		if ($this->input->method(true) !== 'POST') {
			$this->error('Method not allowed.', 405, [], 'METHOD_NOT_ALLOWED');
			return;
		}

		try {
			$this->throttle('api_messages', 15, 60);
		} catch (Throwable $e) {
			$this->handleException($e);
			return;
		}

		$json = $this->inputJson();
		$src  = !empty($json) ? $json : ($this->input->post(null, true) ?: []);

		$name    = trim((string) ($src['name'] ?? ''));
		$phone   = trim((string) ($src['phone'] ?? ''));
		$email   = trim((string) ($src['email'] ?? ''));
		$subject = trim((string) ($src['subject'] ?? 'Pertanyaan Landing Page'));
		$msg     = trim((string) ($src['message'] ?? ''));

		if ($name === '' || $msg === '') {
			$this->error('Nama dan isi pesan wajib diisi.', 422, [
				'name'    => $name === '' ? 'Nama wajib diisi.' : null,
				'message' => $msg === '' ? 'Pesan wajib diisi.' : null,
			], 'VALIDATION_ERROR');
			return;
		}

		$id = $this->messageModel->create([
			'sender_name'  => substr($name, 0, 140),
			'sender_phone' => substr($phone, 0, 32),
			'sender_email' => substr($email, 0, 160),
			'subject'      => substr($subject ?: 'Pertanyaan Landing Page', 0, 180),
			'message'      => substr($msg, 0, 3000),
			'is_read'      => 0,
		]);

		$this->success(['id' => (int) $id], 'Pesan berhasil dikirim. Tim kami akan segera menghubungi Anda.', 201);
	}

	/**
	 * GET /api/services
	 */
	public function services(): void
	{
		$modes = array_map([$this, 'formatService'], $this->serviceModel->getAllModes());
		$this->success($modes, 'Service modes loaded.');
	}

	/**
	 * GET /api/cars
	 */
	public function cars(): void
	{
		$serviceType = trim((string) $this->input->get('service_type', true));
		$category    = trim((string) $this->input->get('category', true));
		$status      = trim((string) $this->input->get('status', true));
		$q           = trim((string) $this->input->get('q', true));
		$location    = trim((string) $this->input->get('location', true));
		$startDate   = trim((string) $this->input->get('start_date', true));
		$endDate     = trim((string) $this->input->get('end_date', true));

		$rows = $this->carModel->searchCatalog([
			'service_type' => $serviceType,
			'category'     => $category,
			'status'       => $status,
			'q'            => $q,
		]);

		$cars = array_map(function ($row) use ($serviceType) {
			$item = $this->formatCar($row);
			$item['active_price'] = ($serviceType === 'dengan_supir')
				? $item['price_with_driver']
				: $item['price_self_drive'];
			return $item;
		}, $rows);

		$this->success($cars, 'Cars catalog loaded.', 200, [
			'total'      => count($cars),
			'categories' => $this->carModel->getCategories(),
			'filters'    => [
				'service_type' => $serviceType !== '' ? $serviceType : 'all',
				'category'     => $category !== '' ? $category : 'all',
				'status'       => $status !== '' ? $status : 'all',
				'location'     => $location,
				'start_date'   => $startDate,
				'end_date'     => $endDate,
			],
		]);
	}

	/**
	 * GET /api/cars/{id}
	 */
	public function car_detail($id = null): void
	{
		$carId = (int) $id;
		$row = $carId > 0 ? $this->carModel->find($carId) : null;
		if (!$row) {
			$this->error('Unit mobil tidak ditemukan.', 404, [], 'NOT_FOUND');
			return;
		}

		$this->success($this->formatCar($row), 'Car detail loaded.');
	}

	/**
	 * GET /api/packages
	 */
	public function packages(): void
	{
		$serviceType = trim((string) $this->input->get('service_type', true));
		$rows = $this->packageModel->getOrdered(true, $serviceType !== '' ? $serviceType : null);
		$packages = array_map([$this, 'formatPackage'], $rows);

		$this->success($packages, 'Rental packages loaded.', 200, [
			'total' => count($packages),
		]);
	}

	/**
	 * @param object $row
	 * @return array<string, mixed>
	 */
	private function formatService(object $row): array
	{
		$locations = json_decode((string) ($row->pickup_locations ?? '[]'), true);
		if (!is_array($locations)) {
			$locations = [];
		}

		return [
			'id'                => (int) $row->id,
			'code'              => (string) $row->code,
			'name'              => (string) $row->name,
			'description'       => (string) ($row->description ?? ''),
			'extra_fee_per_day' => (int) $row->extra_fee_per_day,
			'pickup_locations'  => array_values($locations),
			'is_active'         => (bool) $row->is_active,
		];
	}

	/**
	 * @param object $row
	 * @return array<string, mixed>
	 */
	private function formatCar(object $row): array
	{
		$img = (string) ($row->image_url ?? '');
		if ($img !== '' && strpos($img, 'http://') !== 0 && strpos($img, 'https://') !== 0) {
			$img = base_url(ltrim($img, '/'));
		}

		$selfPrice   = (int) $row->price_self_drive;
		$driverPrice = (int) $row->price_with_driver;

		$allowSelf   = (bool) $row->allow_self_drive;
		$allowDriver = (bool) $row->allow_with_driver;
		$status      = (string) $row->status;
		if (!$allowSelf && !$allowDriver && $status === 'tersedia') {
			$status = 'tidak_tersedia';
		}

		return [
			'id'                  => (int) $row->id,
			'name'                => (string) $row->name,
			'category'            => (string) $row->category,
			'badge'               => (string) ($row->badge ?? ''),
			'year'                => (int) $row->year,
			'subtitle'            => (string) ($row->subtitle ?? ''),
			'image_url'           => $img,
			'seats'               => (string) $row->seats,
			'transmission'        => (string) $row->transmission,
			'fuel_info'           => (string) $row->fuel_info,
			'features'            => (string) ($row->features ?? ''),
			'price_self_drive'    => $selfPrice,
			'price_with_driver'   => $driverPrice,
			'price_self_formatted'   => 'Rp ' . number_format($selfPrice, 0, ',', '.'),
			'price_driver_formatted' => 'Rp ' . number_format($driverPrice, 0, ',', '.'),
			'allow_self_drive'    => $allowSelf,
			'allow_with_driver'   => $allowDriver,
			'status'              => $status,
			'is_featured'         => (bool) $row->is_featured,
		];
	}

	/**
	 * @param object $row
	 * @return array<string, mixed>
	 */
	private function formatPackage(object $row): array
	{
		$features = json_decode((string) ($row->features ?? '[]'), true);
		if (!is_array($features)) {
			$features = [];
		}

		$isPopular    = (bool) $row->is_popular;
		$badgePopular = trim((string) ($row->badge_popular ?? ''));
		if ($isPopular && $badgePopular === '') {
			$badgePopular = 'PAKET POPULER';
		}

		return [
			'id'             => (int) $row->id,
			'tag'            => (string) ($row->tag ?? ''),
			'name'           => (string) $row->name,
			'description'    => (string) ($row->description ?? ''),
			'price_amount'   => (int) $row->price_amount,
			'price_label'    => (string) $row->price_label,
			'duration_label' => (string) $row->duration_label,
			'service_type'   => (string) $row->service_type,
			'badge_popular'  => $badgePopular,
			'is_popular'     => $isPopular,
			'features'       => array_values($features),
			'cta_label'      => (string) $row->cta_label,
			'sort_order'     => (int) $row->sort_order,
			'is_active'      => (bool) $row->is_active,
		];
	}
}
