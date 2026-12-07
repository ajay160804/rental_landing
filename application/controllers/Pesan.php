<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Pesan extends Auth_Controller
{
	protected string $layout = 'layouts/geex';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Message_model', 'messageModel');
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
		$openId = (int) $this->input->get('open');
		$openMsg = null;

		if ($openId > 0) {
			$openMsg = $this->messageModel->find($openId);
			if ($openMsg && !(int) $openMsg->is_read) {
				$this->messageModel->update($openId, ['is_read' => 1]);
				$openMsg->is_read = 1;
				$this->loadTopbarAlerts();
			}
		}

		$paged = $this->messageModel->paginateMessages($page, 8);

		$this->renderLayout('admin/pesan', [
			'title'            => 'Pesan Masuk — ' . ($this->data['brand_name'] ?? 'RentCar'),
			'page_title'       => 'Pesan Masuk',
			'section_subtitle' => 'Kotak masuk pertanyaan & pesan dari pengunjung landing page',
			'active_menu'      => 'pesan',
			'messages'         => $paged['items'],
			'pagination'       => $paged,
			'open_msg'         => $openMsg,
			'flash_ok'         => $this->session->flashdata('crud_success'),
			'flash_err'        => $this->session->flashdata('crud_error'),
		]);
	}

	public function mark_read($id = null): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/pesan');
			return;
		}

		$msgId = (int) $id;
		if ($msgId > 0) {
			$this->messageModel->update($msgId, ['is_read' => 1]);
			$this->session->set_flashdata('crud_success', 'Pesan ditandai sudah dibaca.');
		}
		redirect('panel/pesan');
	}

	public function mark_all_read(): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/pesan');
			return;
		}

		$this->messageModel->markAllRead();
		$this->session->set_flashdata('crud_success', 'Semua pesan telah ditandai sudah dibaca.');
		redirect('panel/pesan');
	}

	public function delete($id = null): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/pesan');
			return;
		}

		$msgId = (int) $id;
		if ($msgId > 0) {
			$this->messageModel->delete($msgId);
			$this->session->set_flashdata('crud_success', 'Pesan berhasil dihapus.');
		}
		redirect('panel/pesan');
	}
}
