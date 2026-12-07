<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_orders_customers_settings_tables extends CI_Migration
{
	public function up(): void
	{
		// 1. Customers (Pelanggan)
		if (!$this->db->table_exists('customers')) {
			$this->dbforge->add_field([
				'id' => [
					'type'           => 'BIGINT',
					'unsigned'       => true,
					'auto_increment' => true,
				],
				'name' => [
					'type'       => 'VARCHAR',
					'constraint' => 140,
				],
				'phone' => [
					'type'       => 'VARCHAR',
					'constraint' => 32,
				],
				'email' => [
					'type'       => 'VARCHAR',
					'constraint' => 160,
					'null'       => true,
				],
				'id_number' => [
					'type'       => 'VARCHAR',
					'constraint' => 60,
					'null'       => true,
				],
				'address' => [
					'type' => 'TEXT',
					'null' => true,
				],
				'notes' => [
					'type' => 'TEXT',
					'null' => true,
				],
				'status' => [
					'type'       => 'VARCHAR',
					'constraint' => 24,
					'default'    => 'aktif',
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
			$this->dbforge->add_key('phone');
			$this->dbforge->create_table('customers', true);
		}

		// 2. Orders (Pesanan Rental)
		if (!$this->db->table_exists('orders')) {
			$this->dbforge->add_field([
				'id' => [
					'type'           => 'BIGINT',
					'unsigned'       => true,
					'auto_increment' => true,
				],
				'booking_code' => [
					'type'       => 'VARCHAR',
					'constraint' => 40,
				],
				'customer_id' => [
					'type'     => 'BIGINT',
					'unsigned' => true,
					'null'     => true,
				],
				'customer_name' => [
					'type'       => 'VARCHAR',
					'constraint' => 140,
				],
				'customer_phone' => [
					'type'       => 'VARCHAR',
					'constraint' => 32,
				],
				'car_id' => [
					'type'     => 'BIGINT',
					'unsigned' => true,
					'null'     => true,
				],
				'car_name' => [
					'type'       => 'VARCHAR',
					'constraint' => 140,
				],
				'service_type' => [
					'type'       => 'VARCHAR',
					'constraint' => 24,
					'default'    => 'lepas_kunci',
				],
				'pickup_location' => [
					'type'       => 'VARCHAR',
					'constraint' => 200,
					'null'       => true,
				],
				'start_date' => [
					'type' => 'DATE',
				],
				'end_date' => [
					'type' => 'DATE',
				],
				'duration_days' => [
					'type'     => 'INT',
					'unsigned' => true,
					'default'  => 1,
				],
				'total_price' => [
					'type'     => 'BIGINT',
					'unsigned' => true,
					'default'  => 0,
				],
				'status' => [
					'type'       => 'VARCHAR',
					'constraint' => 24,
					'default'    => 'menunggu',
				],
				'notes' => [
					'type' => 'TEXT',
					'null' => true,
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
			$this->dbforge->add_key('booking_code', false, true);
			$this->dbforge->add_key('status');
			$this->dbforge->add_key('start_date');
			$this->dbforge->create_table('orders', true);
		}

		// 3. App Settings (Pengaturan Bisnis)
		if (!$this->db->table_exists('app_settings')) {
			$this->dbforge->add_field([
				'id' => [
					'type'           => 'INT',
					'unsigned'       => true,
					'auto_increment' => true,
				],
				'setting_key' => [
					'type'       => 'VARCHAR',
					'constraint' => 80,
				],
				'setting_value' => [
					'type' => 'TEXT',
					'null' => true,
				],
				'updated_at' => [
					'type' => 'DATETIME',
					'null' => true,
				],
			]);
			$this->dbforge->add_key('id', true);
			$this->dbforge->add_key('setting_key', false, true);
			$this->dbforge->create_table('app_settings', true);

			$now = date('Y-m-d H:i:s');
			$this->db->insert_batch('app_settings', [
				['setting_key' => 'business_name', 'setting_value' => 'RentCar', 'updated_at' => $now],
				['setting_key' => 'whatsapp_number', 'setting_value' => '6281234567890', 'updated_at' => $now],
				['setting_key' => 'business_email', 'setting_value' => 'halo@rentcar.id', 'updated_at' => $now],
				['setting_key' => 'business_hours', 'setting_value' => '24 Jam (Senin - Minggu)', 'updated_at' => $now],
				['setting_key' => 'business_address', 'setting_value' => 'Jl. Veteran No. 10, Purwakarta', 'updated_at' => $now],
			]);
		}
	}

	public function down(): void
	{
		$this->dbforge->drop_table('app_settings', true);
		$this->dbforge->drop_table('orders', true);
		$this->dbforge->drop_table('customers', true);
	}
}
