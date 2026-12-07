<?php
$s           = $summary ?? ['total_orders' => 0, 'total_revenue' => 0, 'completed_count' => 0, 'cancelled_count' => 0, 'self_drive_count' => 0, 'with_driver_count' => 0];
$pg          = $pagination ?? ['total' => 0, 'per_page' => 8, 'current_page' => 1, 'last_page' => 1, 'from' => 0, 'to' => 0];
$currentPage = (int) ($pg['current_page'] ?? 1);
$lastPage    = (int) ($pg['last_page'] ?? 1);
$totalItems  = (int) ($pg['total'] ?? 0);
$fromItem    = (int) ($pg['from'] ?? 0);
$toItem      = (int) ($pg['to'] ?? 0);
$qsRange     = ($start_date !== '' ? '&start_date=' . urlencode($start_date) : '') . ($end_date !== '' ? '&end_date=' . urlencode($end_date) : '');
?>

<!-- Summary KPI Row -->
<div class="gx-kpi-grid" style="margin-bottom:22px;">
	<div class="gx-kpi-card">
		<div>
			<span class="gx-kpi-label">Total Pendapatan</span>
			<strong class="gx-kpi-val">Rp <?= number_format((int) $s['total_revenue'], 0, ',', '.') ?></strong>
			<span class="gx-kpi-delta teal"><?= (int) $s['completed_count'] ?> pesanan selesai</span>
		</div>
	</div>
	<div class="gx-kpi-card">
		<div>
			<span class="gx-kpi-label">Total Transaksi</span>
			<strong class="gx-kpi-val"><?= (int) $s['total_orders'] ?></strong>
			<span class="gx-kpi-delta purple"><?= (int) $s['self_drive_count'] ?> Lepas Kunci &bull; <?= (int) $s['with_driver_count'] ?> Supir</span>
		</div>
	</div>
	<div class="gx-kpi-card">
		<div>
			<span class="gx-kpi-label">Pesanan Dibatalkan</span>
			<strong class="gx-kpi-val"><?= (int) $s['cancelled_count'] ?></strong>
			<span class="gx-kpi-delta coral">Periode terpilih</span>
		</div>
	</div>
</div>

<!-- Filter & Rekap Transaksi -->
<div class="gx-card">
	<div class="gx-card-head gx-card-head-bar">
		<div>
			<h2 class="gx-card-title">Rekap Transaksi Rental (<?= $totalItems ?>)</h2>
			<p class="gx-rail-sub" style="margin:4px 0 0;">Filter berdasarkan tanggal mulai sewa dan ekspor laporan ke CSV.</p>
		</div>
		<a href="<?= base_url('panel/laporan/export' . ($qsRange !== '' ? '?' . ltrim($qsRange, '&') : '')) ?>" class="gx-btn-add" style="text-decoration:none;">
			<i class="fas fa-file-csv"></i>
			<span>Export CSV</span>
		</a>
	</div>

	<form method="get" action="<?= base_url('panel/laporan') ?>" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;margin-bottom:18px;">
		<div>
			<label class="gx-form-label" for="rep_start">Dari Tanggal</label>
			<input type="date" name="start_date" id="rep_start" class="gx-form-control" value="<?= e($start_date ?? '') ?>" style="height:40px;">
		</div>
		<div>
			<label class="gx-form-label" for="rep_end">Sampai Tanggal</label>
			<input type="date" name="end_date" id="rep_end" class="gx-form-control" value="<?= e($end_date ?? '') ?>" style="height:40px;">
		</div>
		<button type="submit" class="gx-btn-add" style="height:40px;">Terapkan Filter</button>
		<?php if (!empty($start_date) || !empty($end_date)): ?>
			<a href="<?= base_url('panel/laporan') ?>" class="gx-btn-secondary js-nav-link" style="height:40px;display:inline-flex;align-items:center;">Reset</a>
		<?php endif; ?>
	</form>

	<?php if (empty($orders)): ?>
		<div class="gx-empty-chart" style="padding:56px 20px;">
			<i class="far fa-file-alt"></i>
			<p style="font-weight:600;color:#262632;margin-bottom:4px;">Belum Ada Data Laporan</p>
			<p>Data transaksi akan muncul otomatis setelah pesanan dicatat di menu Pesanan Rental.</p>
		</div>
	<?php else: ?>
		<div class="gx-table-wrap">
			<table class="gx-table">
				<thead>
					<tr>
						<th style="width:44px;">No</th>
						<th>Kode Booking</th>
						<th>Pelanggan</th>
						<th>Unit &amp; Layanan</th>
						<th>Tanggal</th>
						<th>Total</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($orders as $idx => $ord): ?>
						<?php $pill = $ord->status === 'selesai' ? 'teal' : ($ord->status === 'dibatalkan' ? 'coral' : ($ord->status === 'disewa' ? 'purple' : 'amber')); ?>
						<tr>
							<td style="color:#9898AA;font-weight:600;"><?= $fromItem + $idx ?></td>
							<td><code><?= e($ord->booking_code) ?></code></td>
							<td><strong><?= e($ord->customer_name) ?></strong></td>
							<td>
								<?= e($ord->car_name) ?>
								<small style="display:block;color:#9898AA;"><?= $ord->service_type === 'dengan_supir' ? 'Dengan Supir' : 'Lepas Kunci' ?> &bull; <?= (int) $ord->duration_days ?> hari</small>
							</td>
							<td><?= e($ord->start_date) ?> &rarr; <?= e($ord->end_date) ?></td>
							<td><strong>Rp <?= number_format((int) $ord->total_price, 0, ',', '.') ?></strong></td>
							<td><span class="gx-pill <?= $pill ?>"><?= e(ucfirst($ord->status)) ?></span></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="gx-pagination-bar">
			<span class="gx-pagination-info">Menampilkan <strong><?= $fromItem ?>–<?= $toItem ?></strong> dari <strong><?= $totalItems ?></strong> transaksi (8 per halaman)</span>
			<nav class="gx-pagination">
				<?php if ($currentPage > 1): ?>
					<a href="<?= base_url('panel/laporan?page=' . ($currentPage - 1) . $qsRange) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-left"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-left"></i></span>
				<?php endif; ?>
				<?php for ($p = 1; $p <= $lastPage; $p++): ?>
					<?php if ($p === $currentPage): ?>
						<span class="gx-page-btn active"><?= $p ?></span>
					<?php else: ?>
						<a href="<?= base_url('panel/laporan?page=' . $p . $qsRange) ?>" class="gx-page-btn js-nav-link"><?= $p ?></a>
					<?php endif; ?>
				<?php endfor; ?>
				<?php if ($currentPage < $lastPage): ?>
					<a href="<?= base_url('panel/laporan?page=' . ($currentPage + 1) . $qsRange) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-right"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-right"></i></span>
				<?php endif; ?>
			</nav>
		</div>
	<?php endif; ?>
</div>
