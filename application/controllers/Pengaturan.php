<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Pengaturan extends Auth_Controller
{
	protected string $layout = 'layouts/geex';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Setting_model', 'settingModel');
		$this->load->model('User_model', 'userModel');
		$this->data['auth_user'] = [
			'id'    => $this->session->userdata('user_id'),
			'name'  => $this->session->userdata('user_name') ?: 'Admin RentCar',
			'email' => $this->session->userdata('user_email') ?: 'admin@rentcar.com',
			'role'  => $this->session->userdata('user_role') ?: 'admin',
		];
	}

	public function index(): void
	{
		$this->renderLayout('admin/pengaturan', [
			'title'            => 'Pengaturan — RentCar',
			'page_title'       => 'Pengaturan',
			'section_subtitle' => 'Kelola profil bisnis RentCar dan keamanan akun administrator',
			'active_menu'      => 'pengaturan',
			'settings'         => $this->settingModel->getAllMap(),
			'flash_ok'         => $this->session->flashdata('crud_success'),
			'flash_err'        => $this->session->flashdata('crud_error'),
		]);
	}

	public function save_business(): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/pengaturan');
			return;
		}

		$this->settingModel->saveMap([
			'business_name'    => trim((string) $this->input->post('business_name', true)) ?: 'RentCar',
			'whatsapp_number'  => preg_replace('/[^0-9]/', '', (string) $this->input->post('whatsapp_number', true)),
			'business_email'   => trim((string) $this->input->post('business_email', true)),
			'business_hours'   => trim((string) $this->input->post('business_hours', true)),
			'business_address' => trim((string) $this->input->post('business_address', true)),
		]);

		$this->session->set_flashdata('crud_success', 'Pengaturan profil bisnis RentCar berhasil disimpan.');
		redirect('panel/pengaturan');
	}

	public function save_account(): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/pengaturan');
			return;
		}

		$userId  = (int) $this->session->userdata('user_id');
		$user    = $this->userModel->find($userId);
		$name    = trim((string) $this->input->post('name', true));
		$email   = trim((string) $this->input->post('email', true));
		$oldPass = (string) $this->input->post('old_password', false);
		$newPass = (string) $this->input->post('new_password', false);

		if (!$user || $name === '' || $email === '') {
			$this->session->set_flashdata('crud_error', 'Nama dan email administrator wajib diisi.');
			redirect('panel/pengaturan');
			return;
		}

		$updateData = [
			'name'  => $name,
			'email' => $email,
		];

		if ($newPass !== '') {
			if (strlen($newPass) < 6) {
				$this->session->set_flashdata('crud_error', 'Password baru minimal 6 karakter.');
				redirect('panel/pengaturan');
				return;
			}
			if (!password_verify($oldPass, (string) $user->password)) {
				$this->session->set_flashdata('crud_error', 'Password lama tidak sesuai.');
				redirect('panel/pengaturan');
				return;
			}
			$updateData['password'] = password_hash($newPass, PASSWORD_DEFAULT);
		}

		$this->userModel->update($userId, $updateData);
		$this->session->set_userdata([
			'user_name'  => $name,
			'user_email' => $email,
		]);

		$this->session->set_flashdata('crud_success', 'Profil akun administrator berhasil diperbarui.');
		redirect('panel/pengaturan');
	}
}
