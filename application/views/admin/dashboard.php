<?php
$st = $stats ?? [
	'total_cars'       => 0,
	'available_cars'   => 0,
	'total_orders'     => 0,
	'active_orders'    => 0,
	'completed_orders' => 0,
	'cancelled_orders' => 0,
	'total_customers'  => 0,
	'total_revenue'    => 0,
	'weekly_count'     => 0,
	'day_buckets'      => ['Sun' => 0, 'Mon' => 0, 'Tue' => 0, 'Wed' => 0, 'Thu' => 0, 'Fri' => 0, 'Sat' => 0],
	'completion_pct'   => 0,
];
$recentOrders = $recent_orders ?? [];
$maxDay = max(1, max(array_values($st['day_buckets'])));
?>

<div class="gx-dashboard-grid">
	<!-- Center Column -->
	<div class="gx-center-col">
		<!-- Row 1: 3 Live KPI Cards -->
		<div class="gx-kpi-grid">
			<div class="gx-kpi-card">
				<div>
					<span class="gx-kpi-label">Total Armada</span>
					<strong class="gx-kpi-val"><?= (int) $st['total_cars'] ?></strong>
					<span class="gx-kpi-delta teal"><?= (int) $st['available_cars'] ?> tersedia</span>
				</div>
				<svg width="74" height="36" viewBox="0 0 74 36" fill="none" aria-hidden="true">
					<path d="M2 24H72" stroke="#00A389" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 4" opacity="0.45"/>
				</svg>
			</div>

			<div class="gx-kpi-card">
				<div>
					<span class="gx-kpi-label">Total Pesanan</span>
					<strong class="gx-kpi-val"><?= (int) $st['total_orders'] ?></strong>
					<span class="gx-kpi-delta coral"><?= (int) $st['active_orders'] ?> aktif</span>
				</div>
				<svg width="74" height="36" viewBox="0 0 74 36" fill="none" aria-hidden="true">
					<path d="M2 24H72" stroke="#F05C6B" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 4" opacity="0.45"/>
				</svg>
			</div>

			<div class="gx-kpi-card">
				<div>
					<span class="gx-kpi-label">Total Pelanggan</span>
					<strong class="gx-kpi-val"><?= (int) $st['total_customers'] ?></strong>
					<span class="gx-kpi-delta purple">Rp <?= number_format((int) $st['total_revenue'], 0, ',', '.') ?></span>
				</div>
				<svg width="74" height="36" viewBox="0 0 74 36" fill="none" aria-hidden="true">
					<path d="M2 24H72" stroke="#1A56DB" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 4" opacity="0.45"/>
				</svg>
			</div>
		</div>

		<!-- Row 2: Live Rental Activity / Recent Orders Table -->
		<div class="gx-card">
			<div class="gx-card-head">
				<h2 class="gx-card-title">Rental Activity</h2>
				<div class="gx-legend">
					<span class="gx-legend-item"><i class="gx-dot teal"></i> Selesai (<?= (int) $st['completed_orders'] ?>)</span>
					<span class="gx-legend-item"><i class="gx-dot amber"></i> Berjalan (<?= (int) $st['active_orders'] ?>)</span>
				</div>
			</div>

			<?php if (empty($recentOrders)): ?>
				<div class="gx-empty-chart">
					<i class="fas fa-chart-line"></i>
					<p>Belum ada data aktivitas rental.</p>
				</div>
			<?php else: ?>
				<div class="gx-table-wrap">
					<table class="gx-table">
						<thead>
							<tr>
								<th>Kode</th>
								<th>Penyewa</th>
								<th>Unit</th>
								<th>Jadwal</th>
								<th>Total</th>
								<th>Status</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($recentOrders as $ord): ?>
								<?php $pill = $ord->status === 'selesai' ? 'teal' : ($ord->status === 'dibatalkan' ? 'coral' : ($ord->status === 'disewa' ? 'purple' : 'amber')); ?>
								<tr>
									<td><small style="font-weight:700;color:#1A56DB;"><?= e($ord->booking_code) ?></small></td>
									<td><strong><?= e($ord->customer_name) ?></strong></td>
									<td><?= e($ord->car_name) ?></td>
									<td style="font-size:12px;color:#64748B;"><?= e($ord->start_date) ?> &rarr; <?= e($ord->end_date) ?></td>
									<td><strong>Rp <?= number_format((int) $ord->total_price, 0, ',', '.') ?></strong></td>
									<td><span class="gx-pill <?= $pill ?>"><?= e(ucfirst($ord->status)) ?></span></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>

		<!-- Row 3: 2 Equal Cards (Weekly Bars + Donut Summary) -->
		<div class="gx-two-col">
			<div class="gx-card">
				<div class="gx-card-head">
					<h2 class="gx-card-title">Pesanan Mingguan</h2>
					<a href="<?= base_url('panel/pesanan') ?>" class="gx-card-link js-nav-link">View more</a>
				</div>
				<div class="gx-week-hero">
					<strong><?= (int) $st['weekly_count'] ?></strong>
					<span>7 hari terakhir</span>
				</div>
				<div class="gx-week-bars" aria-label="Weekly orders chart">
					<?php foreach ($st['day_buckets'] as $day => $cnt): ?>
						<?php $h = $cnt > 0 ? max(28, (int) round(($cnt / $maxDay) * 96)) : 18; ?>
						<div class="gx-week-bar-col" title="<?= e($day) ?>: <?= (int) $cnt ?> pesanan">
							<div class="gx-week-bar-pill" style="height:<?= $h ?>px;<?= $cnt > 0 ? 'background:#1A56DB;' : '' ?>"></div>
							<span><?= e($day) ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="gx-card">
				<div class="gx-card-head">
					<h2 class="gx-card-title">Chart Summary</h2>
					<a href="<?= base_url('panel/laporan') ?>" class="gx-card-link js-nav-link">Download Report</a>
				</div>
				<div class="gx-donut-empty" style="<?= (int) $st['completion_pct'] > 0 ? 'border-color:#1A56DB;color:#0F172A;' : '' ?>">
					<?= (int) $st['completion_pct'] ?>%
				</div>
				<div class="gx-summary-stats">
					<div>
						<span><i class="gx-dot purple"></i> Selesai</span>
						<strong><?= (int) $st['completed_orders'] ?></strong>
					</div>
					<div>
						<span><i class="gx-dot coral"></i> Batal</span>
						<strong><?= (int) $st['cancelled_orders'] ?></strong>
					</div>
					<div>
						<span><i class="gx-dot amber"></i> Berjalan</span>
						<strong><?= (int) $st['active_orders'] ?></strong>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Right Rail Column -->
	<div class="gx-right-col">
		<!-- Section 1: Status Armada -->
		<div>
			<h2 class="gx-rail-title">Status Armada</h2>
			<p class="gx-rail-sub"><?= (int) $st['available_cars'] ?> dari <?= (int) $st['total_cars'] ?> unit siap jalan</p>
			<div class="gx-status-bars" aria-label="Fleet status">
				<?php foreach ($st['day_buckets'] as $day => $cnt): ?>
					<?php $fillPct = $cnt > 0 ? min(100, (int) round(($cnt / $maxDay) * 100)) : 0; ?>
					<div class="gx-status-col">
						<div class="gx-status-track">
							<?php if ($fillPct > 0): ?>
								<div style="position:absolute;bottom:0;left:0;right:0;height:<?= $fillPct ?>%;background:#1A56DB;border-radius:999px;"></div>
							<?php endif; ?>
						</div>
						<span><?= e($day) ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Section 2: Pesanan Terbaru -->
		<div>
			<h2 class="gx-rail-title">Pesanan Terbaru</h2>
			<p class="gx-rail-sub">Daftar status pesanan terbaru</p>
			<?php if (empty($recentOrders)): ?>
				<div class="gx-rail-empty-card">Belum ada pesanan terbaru.</div>
			<?php else: ?>
				<div style="display:flex;flex-direction:column;gap:10px;">
					<?php foreach (array_slice($recentOrders, 0, 3) as $ord): ?>
						<?php $pill = $ord->status === 'selesai' ? 'teal' : ($ord->status === 'dibatalkan' ? 'coral' : ($ord->status === 'disewa' ? 'purple' : 'amber')); ?>
						<div class="gx-rail-empty-card" style="text-align:left;padding:14px 16px;display:flex;align-items:center;justify-content:space-between;gap:10px;">
							<div style="min-width:0;">
								<strong style="display:block;color:#0F172A;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($ord->car_name) ?></strong>
								<small style="color:#64748B;"><?= e($ord->customer_name) ?></small>
							</div>
							<span class="gx-pill <?= $pill ?>"><?= e(ucfirst($ord->status)) ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<!-- Section 3: Latest Activity Timeline -->
		<div>
			<h2 class="gx-rail-title">Latest Activity</h2>
			<p class="gx-rail-sub">Aktivitas terbaru panel admin</p>
			<div class="gx-timeline">
				<?php if (empty($recentOrders)): ?>
					<div class="gx-timeline-item">
						<span class="gx-timeline-dot"></span>
						<strong>Belum ada aktivitas</strong>
						<p>Log aktivitas sistem akan tercatat otomatis di sini.</p>
					</div>
				<?php else: ?>
					<?php foreach (array_slice($recentOrders, 0, 3) as $ord): ?>
						<div class="gx-timeline-item" style="padding-bottom:14px;">
							<span class="gx-timeline-dot"></span>
							<strong><?= e($ord->booking_code) ?> &bull; <?= e(ucfirst($ord->status)) ?></strong>
							<p><?= e($ord->customer_name) ?> menyewa <?= e($ord->car_name) ?> (Rp <?= number_format((int) $ord->total_price, 0, ',', '.') ?>).</p>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
