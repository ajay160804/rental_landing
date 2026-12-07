<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Package_model extends MY_Model
{
	protected string $table = 'rental_packages';
	protected string $primaryKey = 'id';
	protected bool $timestamps = true;

	protected array $fillable = [
		'tag',
		'name',
		'description',
		'price_amount',
		'price_label',
		'duration_label',
		'service_type',
		'badge_popular',
		'is_popular',
		'features',
		'cta_label',
		'sort_order',
		'is_active',
	];

	/**
	 * Fetch packages ordered for landing page or admin panel.
	 *
	 * @param bool        $onlyActive
	 * @param string|null $serviceType
	 * @return array<int, object>
	 */
	public function getOrdered(bool $onlyActive = false, ?string $serviceType = null): array
	{
		$this->db->from($this->table);

		if ($onlyActive) {
			$this->db->where('is_active', 1);
		}

		if ($serviceType === 'lepas_kunci' || $serviceType === 'dengan_supir') {
			$this->db->where_in('service_type', ['both', $serviceType]);
		}

		return $this->db
			->order_by('sort_order', 'ASC')
			->order_by('id', 'ASC')
			->get()
			->result();
	}

	/**
	 * Paginate rental packages for admin table (default 8 per page).
	 *
	 * @param int $page
	 * @param int $perPage
	 * @return array{items: array<int, object>, total: int, per_page: int, current_page: int, last_page: int, from: int, to: int}
	 */
	public function paginatePackages(int $page = 1, int $perPage = 8): array
	{
		$perPage     = max(1, $perPage);
		$total       = (int) $this->db->count_all($this->table);
		$lastPage    = max(1, (int) ceil($total / $perPage));
		$currentPage = max(1, min($page, $lastPage));
		$offset      = ($currentPage - 1) * $perPage;

		$items = $this->db
			->from($this->table)
			->order_by('sort_order', 'ASC')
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
}
