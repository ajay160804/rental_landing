<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Dashboard extends Auth_Controller
{
	protected string $layout = 'layouts/geex';

	/**
	 * Sidebar section registry (all empty ready for future features).
	 *
	 * @var array<string, array{title: string, subtitle: string}>
	 */
	private array $sections = [
		'armada'     => ['title' => 'Armada Mobil', 'subtitle' => 'Manajemen unit kendaraan RentCar'],
		'pesanan'    => ['title' => 'Pesanan Rental', 'subtitle' => 'Daftar transaksi dan penyewaan'],
		'pelanggan'  => ['title' => 'Pelanggan', 'subtitle' => 'Data penyewa dan kontak pelanggan'],
		'laporan'    => ['title' => 'Laporan', 'subtitle' => 'Rekapitulasi pendapatan dan operasional'],
		'pengaturan' => ['title' => 'Pengaturan', 'subtitle' => 'Konfigurasi sistem panel RentCar'],
	];

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Car_model', 'carModel');
		$this->load->model('Order_model', 'orderModel');
		$this->load->model('Customer_model', 'customerModel');
		$this->data['auth_user'] = [
			'id'    => $this->session->userdata('user_id'),
			'name'  => $this->session->userdata('user_name') ?: 'Admin RentCar',
			'email' => $this->session->userdata('user_email') ?: 'admin@rentcar.com',
			'role'  => $this->session->userdata('user_role') ?: 'admin',
		];
	}

	/**
	 * Main RentCar Geex Dashboard connected to live rental_base database.
	 */
	public function index(): void
	{
		$totalCars      = (int) $this->db->count_all('cars');
		$availableCars  = (int) $this->db->where('status', 'tersedia')->count_all_results('cars');
		$totalCustomers = (int) $this->db->count_all('customers');

		$allOrders = $this->db->from('orders')->order_by('id', 'DESC')->get()->result();
		$totalOrders     = count($allOrders);
		$completedOrders = 0;
		$cancelledOrders = 0;
		$activeOrders    = 0;
		$totalRevenue    = 0;

		$dayBuckets = ['Sun' => 0, 'Mon' => 0, 'Tue' => 0, 'Wed' => 0, 'Thu' => 0, 'Fri' => 0, 'Sat' => 0];
		$weekStart  = strtotime('-6 days 00:00:00');
		$weeklyCount = 0;

		foreach ($allOrders as $ord) {
			$ordAmount = ((int) ($ord->final_total ?? 0)) > 0 ? (int) $ord->final_total : (int) $ord->total_price;
			if ($ord->status === 'selesai') {
				$completedOrders++;
				$totalRevenue += $ordAmount;
			} elseif ($ord->status === 'dibatalkan') {
				$cancelledOrders++;
			} else {
				$activeOrders++;
				if ($ord->status === 'dikonfirmasi' || $ord->status === 'disewa') {
					$totalRevenue += $ordAmount;
				}
			}

			$ts = strtotime((string) ($ord->created_at ?: $ord->start_date));
			if ($ts && $ts >= $weekStart) {
				$weeklyCount++;
				$dayKey = date('D', $ts);
				if (isset($dayBuckets[$dayKey])) {
					$dayBuckets[$dayKey]++;
				}
			}
		}

		$completionPct = $totalOrders > 0 ? (int) round(($completedOrders / $totalOrders) * 100) : 0;

		$this->renderLayout('admin/dashboard', [
			'title'       => 'Dashboard — RentCar',
			'page_title'  => 'Dashboard',
			'active_menu' => 'dashboard',
			'stats'       => [
				'total_cars'       => $totalCars,
				'available_cars'   => $availableCars,
				'total_orders'     => $totalOrders,
				'active_orders'    => $activeOrders,
				'completed_orders' => $completedOrders,
				'cancelled_orders' => $cancelledOrders,
				'total_customers'  => $totalCustomers,
				'total_revenue'    => $totalRevenue,
				'weekly_count'     => $weeklyCount,
				'day_buckets'      => $dayBuckets,
				'completion_pct'   => $completionPct,
			],
			'recent_orders' => array_slice($allOrders, 0, 5),
		]);
	}

	/**
	 * Generic empty section page for sidebar menus.
	 */
	public function section(string $slug = ''): void
	{
		$slug = strtolower(trim($slug));
		if (!isset($this->sections[$slug])) {
			redirect('dashboard');
			return;
		}

		$meta = $this->sections[$slug];
		$this->renderLayout('admin/empty_section', [
			'title'            => $meta['title'] . ' — RentCar',
			'page_title'       => $meta['title'],
			'section_subtitle' => $meta['subtitle'],
			'active_menu'      => $slug,
		]);
	}
}
