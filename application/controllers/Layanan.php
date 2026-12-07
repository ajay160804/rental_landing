<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Layanan extends Auth_Controller
{
	protected string $layout = 'layouts/geex';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Service_config_model', 'serviceModel');
		$this->data['auth_user'] = [
			'id'    => $this->session->userdata('user_id'),
			'name'  => $this->session->userdata('user_name') ?: 'Admin RentCar',
			'email' => $this->session->userdata('user_email') ?: 'admin@rentcar.com',
			'role'  => $this->session->userdata('user_role') ?: 'admin',
		];
	}

	public function index(): void
	{
		$page  = max(1, (int) $this->input->get('page'));
		$paged = $this->serviceModel->paginateModes($page, 8);

		$this->renderLayout('admin/layanan', [
			'title'            => 'Layanan & Lokasi — RentCar',
			'page_title'       => 'Layanan & Lokasi',
			'section_subtitle' => 'Atur skema Lepas Kunci, Dengan Supir, dan daftar Lokasi Penjemputan',
			'active_menu'      => 'layanan',
			'services'         => $paged['items'],
			'pagination'       => $paged,
			'flash_ok'         => $this->session->flashdata('crud_success'),
			'flash_err'        => $this->session->flashdata('crud_error'),
		]);
	}

	public function save(): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/layanan');
			return;
		}

		$id   = (int) $this->input->post('id');
		$name = trim((string) $this->input->post('name', true));

		if ($id <= 0 || $name === '') {
			$this->session->set_flashdata('crud_error', 'Data layanan tidak valid.');
			redirect('panel/layanan');
			return;
		}

		$locRaw = (string) $this->input->post('pickup_locations_text', true);
		$lines  = preg_split('/\r\n|\r|\n/', $locRaw) ?: [];
		$locations = [];
		foreach ($lines as $line) {
			$t = trim($line);
			if ($t !== '') {
				$locations[] = $t;
			}
		}

		$this->serviceModel->update($id, [
			'name'              => $name,
			'description'       => trim((string) $this->input->post('description', true)),
			'extra_fee_per_day' => max(0, (int) preg_replace('/[^0-9]/', '', (string) $this->input->post('extra_fee_per_day'))),
			'pickup_locations'  => json_encode(array_values($locations), JSON_UNESCAPED_UNICODE),
			'is_active'         => $this->input->post('is_active') ? 1 : 0,
		]);

		$this->session->set_flashdata('crud_success', 'Pengaturan layanan "' . $name . '" berhasil disimpan.');
		redirect('panel/layanan');
	}
}
