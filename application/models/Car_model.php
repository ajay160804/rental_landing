<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Car_model extends MY_Model
{
	protected string $table = 'cars';
	protected string $primaryKey = 'id';
	protected bool $timestamps = true;

	protected array $fillable = [
		'name',
		'category',
		'badge',
		'year',
		'subtitle',
		'image_url',
		'seats',
		'transmission',
		'fuel_info',
		'features',
		'price_self_drive',
		'price_with_driver',
		'allow_self_drive',
		'allow_with_driver',
		'status',
		'is_featured',
	];

	/**
	 * Filter cars for catalog & booking search API.
	 *
	 * @param array<string, mixed> $filters
	 * @return array<int, object>
	 */
	public function searchCatalog(array $filters = []): array
	{
		$this->db->from($this->table);

		if (!empty($filters['category']) && $filters['category'] !== 'all') {
			$this->db->where('category', $filters['category']);
		}

		if (!empty($filters['status'])) {
			$this->db->where('status', $filters['status']);
		}

		if (!empty($filters['service_type'])) {
			if ($filters['service_type'] === 'lepas_kunci') {
				$this->db->where('allow_self_drive', 1);
			} elseif ($filters['service_type'] === 'dengan_supir') {
				$this->db->where('allow_with_driver', 1);
			}
		}

		if (!empty($filters['q'])) {
			$q = trim((string) $filters['q']);
			$this->db->group_start()
				->like('name', $q)
				->or_like('category', $q)
				->or_like('badge', $q)
				->or_like('subtitle', $q)
				->group_end();
		}

		return $this->db
			->order_by('is_featured', 'DESC')
			->order_by('id', 'DESC')
			->get()
			->result();
	}

	/**
	 * Get distinct categories currently in catalog.
	 *
	 * @return array<int, string>
	 */
	public function getCategories(): array
	{
		$rows = $this->db
			->distinct()
			->select('category')
			->from($this->table)
			->where('category !=', '')
			->order_by('category', 'ASC')
			->get()
			->result();

		$list = [];
		foreach ($rows as $row) {
			$list[] = (string) $row->category;
		}
		return $list;
	}
}
