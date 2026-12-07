<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Pelanggan extends Auth_Controller
{
	protected string $layout = 'layouts/geex';

	public function __construct()
	{
		parent::__construct();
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
		$page  = max(1, (int) $this->input->get('page'));
		$paged = $this->customerModel->paginateCustomers($page, 8);

		$this->renderLayout('admin/pelanggan', [
			'title'            => 'Pelanggan — RentCar',
			'page_title'       => 'Pelanggan',
			'section_subtitle' => 'Data penyewa, kontak WhatsApp, dan identitas KTP/SIM',
			'active_menu'      => 'pelanggan',
			'customers'        => $paged['items'],
			'pagination'       => $paged,
			'flash_ok'         => $this->session->flashdata('crud_success'),
			'flash_err'        => $this->session->flashdata('crud_error'),
		]);
	}

	public function save(): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/pelanggan');
			return;
		}

		$id    = (int) $this->input->post('id');
		$name  = trim((string) $this->input->post('name', true));
		$phone = trim((string) $this->input->post('phone', true));

		if ($name === '' || $phone === '') {
			$this->session->set_flashdata('crud_error', 'Nama dan nomor WhatsApp/HP wajib diisi.');
			redirect('panel/pelanggan');
			return;
		}

		$status = (string) $this->input->post('status', true);
		if (!in_array($status, ['aktif', 'blacklist'], true)) {
			$status = 'aktif';
		}

		$payload = [
			'name'      => $name,
			'phone'     => $phone,
			'email'     => trim((string) $this->input->post('email', true)),
			'id_number' => trim((string) $this->input->post('id_number', true)),
			'address'   => trim((string) $this->input->post('address', true)),
			'notes'     => trim((string) $this->input->post('notes', true)),
			'status'    => $status,
		];

		if ($id > 0) {
			$this->customerModel->update($id, $payload);
			$this->session->set_flashdata('crud_success', 'Data pelanggan "' . $name . '" berhasil diperbarui.');
		} else {
			$this->customerModel->create($payload);
			$this->session->set_flashdata('crud_success', 'Pelanggan "' . $name . '" berhasil ditambahkan.');
		}

		redirect('panel/pelanggan');
	}

	public function delete($id = null): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/pelanggan');
			return;
		}

		$custId = (int) $id;
		if ($custId > 0) {
			$this->customerModel->delete($custId);
			$this->session->set_flashdata('crud_success', 'Data pelanggan berhasil dihapus.');
		}

		redirect('panel/pelanggan');
	}
}
