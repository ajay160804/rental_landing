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
