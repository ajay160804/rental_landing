<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_catalog_and_packages_tables extends CI_Migration
{
	public function up(): void
	{
		// 1. Service Modes (Lepas Kunci & Dengan Supir) + Pickup Locations
		if (!$this->db->table_exists('service_configs')) {
			$this->dbforge->add_field([
				'id' => [
					'type'           => 'INT',
					'unsigned'       => true,
					'auto_increment' => true,
				],
				'code' => [
					'type'       => 'VARCHAR',
					'constraint' => 40,
				],
				'name' => [
					'type'       => 'VARCHAR',
					'constraint' => 100,
				],
				'description' => [
					'type' => 'TEXT',
					'null' => true,
				],
				'extra_fee_per_day' => [
					'type'       => 'INT',
					'unsigned'   => true,
					'default'    => 0,
				],
				'pickup_locations' => [
					'type' => 'TEXT',
					'null' => true,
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
			$this->dbforge->add_key('code', false, true);
			$this->dbforge->create_table('service_configs', true);

			$now = date('Y-m-d H:i:s');
			$defaultLocations = json_encode([
				'Stasiun Purwakarta',
				'Jl. Veteran Purwakarta',
				'Bandara Soekarno-Hatta',
				'Bandara Husein Sastranegara',
			], JSON_UNESCAPED_UNICODE);

			$this->db->insert_batch('service_configs', [
				[
					'code'              => 'lepas_kunci',
					'name'              => 'Lepas Kunci',
					'description'       => 'Kebebasan berkendara sendiri dengan syarat mudah dan unit prima terawat.',
					'extra_fee_per_day' => 0,
					'pickup_locations'  => $defaultLocations,
					'is_active'         => 1,
					'created_at'        => $now,
					'updated_at'        => $now,
				],
				[
					'code'              => 'dengan_supir',
					'name'              => 'Dengan Supir',
					'description'       => 'Perjalanan nyaman ditemani pengemudi profesional bersertifikat.',
					'extra_fee_per_day' => 150000,
					'pickup_locations'  => $defaultLocations,
					'is_active'         => 1,
					'created_at'        => $now,
					'updated_at'        => $now,
				],
			]);
		}

		// 2. Cars Catalog (Katalog Mobil Siap Meluncur)
		if (!$this->db->table_exists('cars')) {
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
				'category' => [
					'type'       => 'VARCHAR',
					'constraint' => 60,
					'default'    => 'MPV Keluarga',
				],
				'badge' => [
					'type'       => 'VARCHAR',
					'constraint' => 60,
					'null'       => true,
				],
				'year' => [
					'type'       => 'SMALLINT',
					'unsigned'   => true,
					'default'    => 2024,
				],
				'subtitle' => [
					'type'       => 'VARCHAR',
					'constraint' => 160,
					'null'       => true,
				],
				'image_url' => [
					'type'       => 'VARCHAR',
					'constraint' => 255,
					'null'       => true,
				],
				'seats' => [
					'type'       => 'VARCHAR',
					'constraint' => 40,
					'default'    => '5 Kursi',
				],
				'transmission' => [
					'type'       => 'VARCHAR',
					'constraint' => 60,
					'default'    => 'Otomatis',
				],
				'fuel_info' => [
					'type'       => 'VARCHAR',
					'constraint' => 60,
					'default'    => '1:15 km/L',
				],
				'features' => [
					'type'       => 'VARCHAR',
					'constraint' => 255,
					'null'       => true,
				],
				'price_self_drive' => [
					'type'     => 'INT',
					'unsigned' => true,
					'default'  => 0,
				],
				'price_with_driver' => [
					'type'     => 'INT',
					'unsigned' => true,
					'default'  => 0,
				],
				'allow_self_drive' => [
					'type'       => 'TINYINT',
					'constraint' => 1,
					'default'    => 1,
				],
				'allow_with_driver' => [
					'type'       => 'TINYINT',
					'constraint' => 1,
					'default'    => 1,
				],
				'status' => [
					'type'       => 'VARCHAR',
					'constraint' => 24,
					'default'    => 'tersedia',
				],
				'is_featured' => [
					'type'       => 'TINYINT',
					'constraint' => 1,
					'default'    => 0,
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
			$this->dbforge->add_key('category');
			$this->dbforge->add_key('status');
			$this->dbforge->create_table('cars', true);
		}

		// 3. Rental Packages (Pilihan Paket Hemat — Skema Sewa Sesuai Kebutuhan Anda)
		if (!$this->db->table_exists('rental_packages')) {
			$this->dbforge->add_field([
				'id' => [
					'type'           => 'BIGINT',
					'unsigned'       => true,
					'auto_increment' => true,
				],
				'tag' => [
					'type'       => 'VARCHAR',
					'constraint' => 80,
					'null'       => true,
				],
				'name' => [
					'type'       => 'VARCHAR',
					'constraint' => 120,
				],
				'description' => [
					'type' => 'TEXT',
					'null' => true,
				],
				'price_amount' => [
					'type'     => 'INT',
					'unsigned' => true,
					'default'  => 0,
				],
				'price_label' => [
					'type'       => 'VARCHAR',
					'constraint' => 60,
				],
				'duration_label' => [
					'type'       => 'VARCHAR',
					'constraint' => 40,
					'default'    => '/ 24 Jam',
				],
				'service_type' => [
					'type'       => 'VARCHAR',
					'constraint' => 24,
					'default'    => 'both',
				],
				'badge_popular' => [
					'type'       => 'VARCHAR',
					'constraint' => 80,
					'null'       => true,
				],
				'is_popular' => [
					'type'       => 'TINYINT',
					'constraint' => 1,
					'default'    => 0,
				],
				'features' => [
					'type' => 'TEXT',
					'null' => true,
				],
				'cta_label' => [
					'type'       => 'VARCHAR',
					'constraint' => 80,
					'default'    => 'Pilih Paket',
				],
				'sort_order' => [
					'type'    => 'INT',
					'default' => 0,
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
			$this->dbforge->add_key('sort_order');
			$this->dbforge->create_table('rental_packages', true);
		}
	}

	public function down(): void
	{
		$this->dbforge->drop_table('rental_packages', true);
		$this->dbforge->drop_table('cars', true);
		$this->dbforge->drop_table('service_configs', true);
	}
}
