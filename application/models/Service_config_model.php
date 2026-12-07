<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Service_config_model extends MY_Model
{
	protected string $table = 'service_configs';
	protected string $primaryKey = 'id';
	protected bool $timestamps = true;

	protected array $fillable = [
		'code',
		'name',
		'description',
		'extra_fee_per_day',
		'pickup_locations',
		'is_active',
	];

	/**
	 * Get all service modes ordered with Lepas Kunci first.
	 *
	 * @return array<int, object>
	 */
	public function getAllModes(): array
	{
		return $this->db
			->from($this->table)
			->order_by('id', 'ASC')
			->get()
			->result();
	}

	/**
	 * Paginate service configs for admin table (default 8 per page).
	 *
	 * @param int $page
	 * @param int $perPage
	 * @return array{items: array<int, object>, total: int, per_page: int, current_page: int, last_page: int, from: int, to: int}
	 */
	public function paginateModes(int $page = 1, int $perPage = 8): array
	{
		$perPage     = max(1, $perPage);
		$total       = (int) $this->db->count_all($this->table);
		$lastPage    = max(1, (int) ceil($total / $perPage));
		$currentPage = max(1, min($page, $lastPage));
		$offset      = ($currentPage - 1) * $perPage;

		$items = $this->db
			->from($this->table)
			->order_by('id', 'ASC')
			->limit($perPage, $offset)
			->get()
			->result();

		$count = count($items);
		return [
			'items'        => $items,
			'total'        => $total,
			'per_page'     => $perPage,
			'current_page' => $currentPage,
			'last_page'    => $lastPage,
			'from'         => $count > 0 ? ($offset + 1) : 0,
			'to'           => $count > 0 ? ($offset + $count) : 0,
		];
	}

	/**
	 * Find a service config by code ('lepas_kunci' or 'dengan_supir').
	 */
	public function findByCode(string $code): ?object
	{
		return $this->db
			->where('code', $code)
			->limit(1)
			->get($this->table)
			->row();
	}
}
