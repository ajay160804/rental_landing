<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Paket extends Auth_Controller
{
	protected string $layout = 'layouts/geex';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Package_model', 'packageModel');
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
		$editPkg = $editId > 0 ? $this->packageModel->find($editId) : null;
		$paged   = $this->packageModel->paginatePackages($page, 8);

		$this->renderLayout('admin/paket', [
			'title'            => 'Pilihan Paket Hemat — RentCar',
			'page_title'       => 'Pilihan Paket Hemat',
			'section_subtitle' => 'Skema Sewa Sesuai Kebutuhan Anda (Harian, Mingguan, Korporasi Bulanan)',
			'active_menu'      => 'paket',
			'packages'         => $paged['items'],
			'pagination'       => $paged,
			'edit_pkg'         => $editPkg,
			'flash_ok'         => $this->session->flashdata('crud_success'),
			'flash_err'        => $this->session->flashdata('crud_error'),
		]);
	}

	public function save(): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/paket');
			return;
		}

		$id   = (int) $this->input->post('id');
		$name = trim((string) $this->input->post('name', true));

		if ($name === '') {
			$this->session->set_flashdata('crud_error', 'Nama paket wajib diisi.');
			redirect('panel/paket' . ($id > 0 ? '?edit=' . $id : ''));
			return;
		}

		$featuresRaw = (string) $this->input->post('features_text', true);
		$lines = preg_split('/\r\n|\r|\n/', $featuresRaw) ?: [];
		$features = [];
		foreach ($lines as $line) {
			$trimmed = trim($line);
			if ($trimmed === '') {
				continue;
			}
			$included = true;
			if (strpos($trimmed, '- ') === 0) {
				$included = false;
				$trimmed = trim(substr($trimmed, 2));
			}
			if ($trimmed !== '') {
				$features[] = ['text' => $trimmed, 'included' => $included];
			}
		}

		$serviceType = (string) $this->input->post('service_type', true);
		if (!in_array($serviceType, ['both', 'lepas_kunci', 'dengan_supir'], true)) {
			$serviceType = 'both';
		}

		$priceAmount = max(0, (int) preg_replace('/[^0-9]/', '', (string) $this->input->post('price_amount')));
		$priceLabel  = trim((string) $this->input->post('price_label', true));
		if ($priceLabel === '') {
			if ($priceAmount >= 1000000) {
				$jt = rtrim(rtrim(number_format($priceAmount / 1000000, 2, '.', ''), '0'), '.');
				$priceLabel = 'Rp ' . $jt . 'jt';
			} elseif ($priceAmount >= 1000) {
				$rb = rtrim(rtrim(number_format($priceAmount / 1000, 1, '.', ''), '0'), '.');
				$priceLabel = 'Rp ' . $rb . 'rb';
			} else {
				$priceLabel = 'Rp ' . number_format($priceAmount, 0, ',', '.');
			}
		}

		$existing = $id > 0 ? $this->packageModel->find($id) : null;
		$hasFeaturesField = $this->input->post('features_text') !== null;
		$featuresJson = $hasFeaturesField
			? json_encode($features, JSON_UNESCAPED_UNICODE)
			: ($existing ? (string) ($existing->features ?? '[]') : '[]');

		$isPopular    = $this->input->post('is_popular') ? 1 : 0;
		$badgePopular = trim((string) $this->input->post('badge_popular', true));
		if ($isPopular && $badgePopular === '') {
			$badgePopular = 'PAKET POPULER';
		}

		$payload = [
			'tag'            => trim((string) $this->input->post('tag', true)),
			'name'           => $name,
			'description'    => trim((string) $this->input->post('description', true)),
			'price_amount'   => $priceAmount,
			'price_label'    => $priceLabel,
			'duration_label' => trim((string) $this->input->post('duration_label', true)) ?: '/ 24 Jam',
			'service_type'   => $serviceType,
			'badge_popular'  => $badgePopular,
			'is_popular'     => $isPopular,
			'features'       => $featuresJson,
			'cta_label'      => trim((string) $this->input->post('cta_label', true)) ?: ('Pilih ' . $name),
			'sort_order'     => max(1, (int) ($this->input->post('sort_order') ?: ($existing ? $existing->sort_order : 1))),
			'is_active'      => $this->input->post('is_active') ? 1 : 0,
		];

		if ($id > 0) {
			$this->packageModel->update($id, $payload);
			$this->session->set_flashdata('crud_success', 'Paket "' . $name . '" berhasil diperbarui.');
		} else {
			$this->packageModel->create($payload);
			$this->session->set_flashdata('crud_success', 'Paket "' . $name . '" berhasil ditambahkan.');
		}

		redirect('panel/paket');
	}

	public function delete($id = null): void
	{
		if ($this->input->method(true) !== 'POST') {
			redirect('panel/paket');
			return;
		}

		$pkgId = (int) $id;
		if ($pkgId > 0) {
			$this->packageModel->delete($pkgId);
			$this->session->set_flashdata('crud_success', 'Paket berhasil dihapus.');
		}

		redirect('panel/paket');
	}
}
