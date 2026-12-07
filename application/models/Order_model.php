<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Order_model extends MY_Model
{
	protected string $table = 'orders';
	protected string $primaryKey = 'id';
	protected bool $timestamps = true;

	protected array $fillable = [
		'booking_code',
		'customer_id',
		'customer_name',
		'customer_phone',
		'car_id',
		'car_name',
		'service_type',
		'pickup_location',
		'start_date',
		'end_date',
		'actual_return_date',
		'fuel_level',
		'return_condition',
		'duration_days',
		'total_price',
		'late_fee',
		'fuel_fee',
		'damage_fee',
		'deposit_amount',
		'final_total',
		'status',
		'notes',
		'damage_notes',
		'damage_photo',
		'returned_at',
	];

	/**
	 * @return array{items: array<int, object>, total: int, per_page: int, current_page: int, last_page: int, from: int, to: int}
	 */
	public function paginateOrders(int $page = 1, int $perPage = 8, string $status = ''): array
	{
		$perPage = max(1, $perPage);

		$this->db->from($this->table);
		if ($status !== '' && $status !== 'all') {
			$this->db->where('status', $status);
		}
		$total = (int) $this->db->count_all_results();

		$lastPage    = max(1, (int) ceil($total / $perPage));
		$currentPage = max(1, min($page, $lastPage));
		$offset      = ($currentPage - 1) * $perPage;

		$this->db->from($this->table);
		if ($status !== '' && $status !== 'all') {
			$this->db->where('status', $status);
		}
		$items = $this->db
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

	/**
	 * Fetch report summary and paginated rows within optional date range.
	 *
	 * @return array<string, mixed>
	 */
	public function getReportData(string $startDate = '', string $endDate = '', int $page = 1, int $perPage = 8): array
	{
		$applyRange = function () use ($startDate, $endDate): void {
			if ($startDate !== '') {
				$this->db->where('start_date >=', $startDate);
			}
			if ($endDate !== '') {
				$this->db->where('start_date <=', $endDate);
			}
		};

		// All rows in range for aggregate stats
		$this->db->from($this->table);
		$applyRange();
		$all = $this->db->order_by('id', 'DESC')->get()->result();

		$totalOrders     = count($all);
		$totalRevenue    = 0;
		$completedCount  = 0;
		$cancelledCount  = 0;
		$selfDriveCount  = 0;
		$withDriverCount = 0;

		foreach ($all as $row) {
			$effectiveAmount = ((int) ($row->final_total ?? 0)) > 0 ? (int) $row->final_total : (int) $row->total_price;
			if ($row->status === 'selesai' || $row->status === 'disewa' || $row->status === 'dikonfirmasi') {
				$totalRevenue += $effectiveAmount;
			}
			if ($row->status === 'selesai') {
				$completedCount++;
			}
			if ($row->status === 'dibatalkan') {
				$cancelledCount++;
			}
			if ($row->service_type === 'dengan_supir') {
				$withDriverCount++;
			} else {
				$selfDriveCount++;
			}
		}

		$perPage     = max(1, $perPage);
		$lastPage    = max(1, (int) ceil($totalOrders / $perPage));
		$currentPage = max(1, min($page, $lastPage));
		$offset      = ($currentPage - 1) * $perPage;
		$items       = array_slice($all, $offset, $perPage);
		$count       = count($items);

		return [
			'summary' => [
				'total_orders'      => $totalOrders,
				'total_revenue'     => $totalRevenue,
				'completed_count'   => $completedCount,
				'cancelled_count'   => $cancelledCount,
				'self_drive_count'  => $selfDriveCount,
				'with_driver_count' => $withDriverCount,
			],
			'all_rows'   => $all,
			'pagination' => [
				'items'        => $items,
				'total'        => $totalOrders,
				'per_page'     => $perPage,
				'current_page' => $currentPage,
				'last_page'    => $lastPage,
				'from'         => $count > 0 ? ($offset + 1) : 0,
				'to'           => $count > 0 ? ($offset + $count) : 0,
			],
		];
	}

	public function generateBookingCode(): string
	{
		return 'RC-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
	}
}
