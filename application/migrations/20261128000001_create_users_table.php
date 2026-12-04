<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_users_table extends CI_Migration
{
	public function up(): void
	{
		if (!$this->db->table_exists('users')) {
			$this->dbforge->add_field([
				'id' => [
					'type'           => 'BIGINT',
					'unsigned'       => true,
					'auto_increment' => true,
				],
				'name' => [
					'type'       => 'VARCHAR',
					'constraint' => 120,
				],
				'email' => [
					'type'       => 'VARCHAR',
					'constraint' => 160,
				],
				'password' => [
					'type'       => 'VARCHAR',
					'constraint' => 255,
				],
				'role' => [
					'type'       => 'VARCHAR',
					'constraint' => 30,
					'default'    => 'admin',
				],
				'is_active' => [
					'type'       => 'TINYINT',
					'constraint' => 1,
					'default'    => 1,
				],
				'created_at' => [
					'type' => 'DATETIME',
					'null' => true,
				],
				'updated_at' => [
					'type' => 'DATETIME',
					'null' => true,
				],
			]);
			$this->dbforge->add_key('id', true);
			$this->dbforge->add_key('email', false, true);
			$this->dbforge->create_table('users', true);
		}

		// Seed default admin account if not present
		$existing = $this->db->where('email', 'admin@rentcar.com')->get('users')->row();
		if (!$existing) {
			$now = date('Y-m-d H:i:s');
			$this->db->insert('users', [
				'name'       => 'Admin RentCar',
				'email'      => 'admin@rentcar.com',
				'password'   => password_hash('admin123', PASSWORD_DEFAULT),
				'role'       => 'admin',
				'is_active'  => 1,
				'created_at' => $now,
				'updated_at' => $now,
			]);
		}
	}

	public function down(): void
	{
		$this->dbforge->drop_table('users', true);
	}
}
