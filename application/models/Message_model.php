<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Message_model extends MY_Model
{
	protected string $table = 'messages';
	protected string $primaryKey = 'id';
	protected bool $timestamps = true;

	protected array $fillable = [
		'sender_name',
		'sender_phone',
		'sender_email',
		'subject',
		'message',
		'is_read',
	];

	public function countUnread(): int
	{
		return (int) $this->db
			->where('is_read', 0)
			->count_all_results($this->table);
	}

	/**
	 * @return array<int, object>
	 */
	public function getLatest(int $limit = 5): array
	{
		return $this->db
			->from($this->table)
			->order_by('is_read', 'ASC')
			->order_by('id', 'DESC')
			->limit($limit)
			->get()
			->result();
	}

	/**
	 * @return array{items: array<int, object>, total: int, per_page: int, current_page: int, last_page: int, from: int, to: int}
	 */
	public function paginateMessages(int $page = 1, int $perPage = 8): array
	{
		$perPage     = max(1, $perPage);
		$total       = (int) $this->db->count_all($this->table);
		$lastPage    = max(1, (int) ceil($total / $perPage));
		$currentPage = max(1, min($page, $lastPage));
		$offset      = ($currentPage - 1) * $perPage;

		$items = $this->db
			->from($this->table)
			->order_by('is_read', 'ASC')
			->order_by('id', 'DESC')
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

	public function markAllRead(): void
	{
		$this->db->where('is_read', 0)->update($this->table, [
			'is_read'    => 1,
			'updated_at' => date('Y-m-d H:i:s'),
		]);
	}
}
