<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_return_fields_to_orders extends CI_Migration
{
	public function up(): void
	{
		if (!$this->db->table_exists('orders')) {
			return;
		}

		$fields = [
			'actual_return_date' => ['type' => 'DATE', 'null' => true, 'after' => 'end_date'],
			'fuel_level'         => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true, 'after' => 'actual_return_date'],
			'return_condition'   => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true, 'after' => 'fuel_level'],
			'late_fee'           => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'after' => 'total_price'],
			'fuel_fee'           => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'after' => 'late_fee'],
			'damage_fee'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'after' => 'fuel_fee'],
			'deposit_amount'     => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'after' => 'damage_fee'],
			'final_total'        => ['type' => 'BIGINT', 'unsigned' => true, 'default' => 0, 'after' => 'deposit_amount'],
			'damage_notes'       => ['type' => 'TEXT', 'null' => true, 'after' => 'notes'],
			'damage_photo'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'damage_notes'],
			'returned_at'        => ['type' => 'DATETIME', 'null' => true, 'after' => 'damage_photo'],
		];

		$toAdd = [];
		foreach ($fields as $col => $def) {
			if (!$this->db->field_exists($col, 'orders')) {
				$toAdd[$col] = $def;
			}
		}

		if (!empty($toAdd)) {
			$this->dbforge->add_column('orders', $toAdd);
		}
	}

	public function down(): void
	{
		$cols = [
			'actual_return_date',
			'fuel_level',
			'return_condition',
			'late_fee',
			'fuel_fee',
			'damage_fee',
			'deposit_amount',
			'final_total',
			'damage_notes',
			'damage_photo',
			'returned_at',
		];

		foreach ($cols as $col) {
			if ($this->db->field_exists($col, 'orders')) {
				$this->dbforge->drop_column('orders', $col);
			}
		}
	}
}
