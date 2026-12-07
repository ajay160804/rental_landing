<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Laporan extends Auth_Controller
{
	protected string $layout = 'layouts/geex';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Order_model', 'orderModel');
		$this->data['auth_user'] = [
			'id'    => $this->session->userdata('user_id'),
			'name'  => $this->session->userdata('user_name') ?: 'Admin RentCar',
			'email' => $this->session->userdata('user_email') ?: 'admin@rentcar.com',
			'role'  => $this->session->userdata('user_role') ?: 'admin',
		];
	}

	public function index(): void
	{
		$startDate = trim((string) $this->input->get('start_date', true));
		$endDate   = trim((string) $this->input->get('end_date', true));
		$page      = max(1, (int) $this->input->get('page'));

		$report = $this->orderModel->getReportData($startDate, $endDate, $page, 8);

		$this->renderLayout('admin/laporan', [
			'title'            => 'Laporan — RentCar',
			'page_title'       => 'Laporan',
			'section_subtitle' => 'Rekapitulasi pendapatan, transaksi sewa, dan ekspor CSV',
			'active_menu'      => 'laporan',
			'start_date'       => $startDate,
			'end_date'         => $endDate,
			'summary'          => $report['summary'],
			'orders'           => $report['pagination']['items'],
			'pagination'       => $report['pagination'],
		]);
	}

	public function export(): void
	{
		$startDate = trim((string) $this->input->get('start_date', true));
		$endDate   = trim((string) $this->input->get('end_date', true));
		$report    = $this->orderModel->getReportData($startDate, $endDate, 1, 9999);

		$filename = 'laporan_rentcar_' . date('Ymd_His') . '.csv';
		header('Content-Type: text/csv; charset=utf-8');
		header('Content-Disposition: attachment; filename="' . $filename . '"');

		$out = fopen('php://output', 'w');
		if ($out !== false) {
			fputcsv($out, ['Kode Booking', 'Pelanggan', 'Telepon', 'Unit Mobil', 'Layanan', 'Mulai', 'Selesai', 'Durasi (Hari)', 'Total (Rp)', 'Status']);
			foreach ($report['all_rows'] as $row) {
				fputcsv($out, [
					$row->booking_code,
					$row->customer_name,
					$row->customer_phone,
					$row->car_name,
					$row->service_type,
					$row->start_date,
					$row->end_date,
					$row->duration_days,
					$row->total_price,
					$row->status,
				]);
			}
			fclose($out);
		}
		exit;
	}
}
