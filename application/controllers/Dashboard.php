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
		$this->data['auth_user'] = [
			'id'    => $this->session->userdata('user_id'),
			'name'  => $this->session->userdata('user_name') ?: 'Admin RentCar',
			'email' => $this->session->userdata('user_email') ?: 'admin@rentcar.com',
			'role'  => $this->session->userdata('user_role') ?: 'admin',
		];
	}

	/**
	 * Main RentCar Starlight Dashboard (all statistics & widgets empty by default).
	 */
	public function index(): void
	{
		$this->renderLayout('admin/dashboard', [
			'title'       => 'Dashboard — RentCar',
			'page_title'  => 'Dashboard',
			'active_menu' => 'dashboard',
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
