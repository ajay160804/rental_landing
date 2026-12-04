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
}
