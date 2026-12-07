<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_messages_table extends CI_Migration
{
	public function up(): void
	{
		if (!$this->db->table_exists('messages')) {
			$this->dbforge->add_field([
				'id' => [
					'type'           => 'BIGINT',
					'unsigned'       => true,
					'auto_increment' => true,
				],
				'sender_name' => [
					'type'       => 'VARCHAR',
					'constraint' => 140,
				],
				'sender_phone' => [
					'type'       => 'VARCHAR',
					'constraint' => 32,
					'null'       => true,
				],
				'sender_email' => [
					'type'       => 'VARCHAR',
					'constraint' => 160,
					'null'       => true,
				],
				'subject' => [
					'type'       => 'VARCHAR',
					'constraint' => 180,
					'null'       => true,
				],
				'message' => [
					'type' => 'TEXT',
				],
				'is_read' => [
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
			$this->dbforge->add_key('is_read');
			$this->dbforge->create_table('messages', true);
		}
	}

	public function down(): void
	{
		$this->dbforge->drop_table('messages', true);
	}
}
