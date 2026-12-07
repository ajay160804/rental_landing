<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Setting_model extends MY_Model
{
	protected string $table = 'app_settings';
	protected string $primaryKey = 'id';
	protected bool $timestamps = false;

	/**
	 * @return array<string, string>
	 */
	public function getAllMap(): array
	{
		$rows = $this->db->from($this->table)->get()->result();
		$map = [];
		foreach ($rows as $row) {
			$map[(string) $row->setting_key] = (string) ($row->setting_value ?? '');
		}
		return $map;
	}

	/**
	 * @param array<string, string> $pairs
	 */
	public function saveMap(array $pairs): void
	{
		$now = date('Y-m-d H:i:s');
		foreach ($pairs as $key => $val) {
			$exists = $this->db->where('setting_key', $key)->limit(1)->get($this->table)->row();
			if ($exists) {
				$this->db->where('setting_key', $key)->update($this->table, [
					'setting_value' => $val,
					'updated_at'    => $now,
				]);
			} else {
				$this->db->insert($this->table, [
					'setting_key'   => $key,
					'setting_value' => $val,
					'updated_at'    => $now,
				]);
			}
		}
	}
}
