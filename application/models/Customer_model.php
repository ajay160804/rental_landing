<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Customer_model extends MY_Model
{
	protected string $table = 'customers';
	protected string $primaryKey = 'id';
	protected bool $timestamps = true;

	protected array $fillable = [
		'name',
		'phone',
		'email',
		'id_number',
		'address',
		'notes',
		'status',
	];

	/**
	 * @return array{items: array<int, object>, total: int, per_page: int, current_page: int, last_page: int, from: int, to: int}
	 */
	public function paginateCustomers(int $page = 1, int $perPage = 8): array
	{
		$perPage     = max(1, $perPage);
		$total       = (int) $this->db->count_all($this->table);
		$lastPage    = max(1, (int) ceil($total / $perPage));
		$currentPage = max(1, min($page, $lastPage));
		$offset      = ($currentPage - 1) * $perPage;

		$items = $this->db
			->from($this->table)
			->order_by('id', 'DESC')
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
	 * @return array<int, object>
	 */
	public function getActiveList(): array
	{
		return $this->db
			->select('id, name, phone')
			->from($this->table)
			->where('status', 'aktif')
			->order_by('name', 'ASC')
			->get()
			->result();
	}
}
