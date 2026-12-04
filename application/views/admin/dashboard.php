<div class="gx-dashboard-grid">
	<!-- Center Column (Exact Geex 3-row structure, all empty / 0) -->
	<div class="gx-center-col">
		<!-- Row 1: 3 KPI Cards -->
		<div class="gx-kpi-grid">
			<div class="gx-kpi-card">
				<div>
					<span class="gx-kpi-label">Total Armada</span>
					<strong class="gx-kpi-val">0</strong>
					<span class="gx-kpi-delta teal">0%</span>
				</div>
				<svg width="74" height="36" viewBox="0 0 74 36" fill="none" aria-hidden="true">
					<path d="M2 24H72" stroke="#00A389" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 4" opacity="0.45"/>
				</svg>
			</div>

			<div class="gx-kpi-card">
				<div>
					<span class="gx-kpi-label">Total Pesanan</span>
					<strong class="gx-kpi-val">0</strong>
					<span class="gx-kpi-delta coral">0%</span>
				</div>
				<svg width="74" height="36" viewBox="0 0 74 36" fill="none" aria-hidden="true">
					<path d="M2 24H72" stroke="#F05C6B" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 4" opacity="0.45"/>
				</svg>
			</div>

			<div class="gx-kpi-card">
				<div>
					<span class="gx-kpi-label">Total Pelanggan</span>
					<strong class="gx-kpi-val">0</strong>
					<span class="gx-kpi-delta purple">0%</span>
				</div>
				<svg width="74" height="36" viewBox="0 0 74 36" fill="none" aria-hidden="true">
					<path d="M2 24H72" stroke="#9B51E0" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 4" opacity="0.45"/>
				</svg>
			</div>
		</div>

		<!-- Row 2: Main Line/Area Statistics Card (Empty) -->
		<div class="gx-card">
			<div class="gx-card-head">
				<h2 class="gx-card-title">Rental Activity</h2>
				<div class="gx-legend">
					<span class="gx-legend-item"><i class="gx-dot teal"></i> Active</span>
					<span class="gx-legend-item"><i class="gx-dot amber"></i> Completed</span>
				</div>
			</div>
			<div class="gx-empty-chart">
				<i class="fas fa-chart-line"></i>
				<p>Belum ada data aktivitas rental.</p>
			</div>
		</div>

		<!-- Row 3: 2 Equal Cards (Weekly Bars + Donut Summary, all empty) -->
		<div class="gx-two-col">
			<div class="gx-card">
				<div class="gx-card-head">
					<h2 class="gx-card-title">Pesanan Mingguan</h2>
					<a href="<?= base_url('panel/pesanan') ?>" class="gx-card-link js-nav-link">View more</a>
				</div>
				<div class="gx-week-hero">
					<strong>0</strong>
					<span>0%<br>Than last week</span>
				</div>
				<div class="gx-week-bars" aria-label="Empty weekly chart">
					<?php foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day): ?>
						<div class="gx-week-bar-col">
							<div class="gx-week-bar-pill"></div>
							<span><?= $day ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="gx-card">
				<div class="gx-card-head">
					<h2 class="gx-card-title">Chart Summary</h2>
					<a href="<?= base_url('panel/laporan') ?>" class="gx-card-link js-nav-link">Download Report</a>
				</div>
				<div class="gx-donut-empty">0%</div>
				<div class="gx-summary-stats">
					<div>
						<span><i class="gx-dot purple"></i> Selesai</span>
						<strong>0</strong>
					</div>
					<div>
						<span><i class="gx-dot coral"></i> Batal</span>
						<strong>0</strong>
					</div>
					<div>
						<span><i class="gx-dot amber"></i> Berjalan</span>
						<strong>0</strong>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Right Rail Column (Exact Geex Right Sidebar Sections, all empty) -->
	<div class="gx-right-col">
		<!-- Section 1: Status Armada -->
		<div>
			<h2 class="gx-rail-title">Status Armada</h2>
			<p class="gx-rail-sub">Ringkasan ketersediaan unit mingguan</p>
			<div class="gx-status-bars" aria-label="Empty fleet status">
				<?php foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day): ?>
					<div class="gx-status-col">
						<div class="gx-status-track"></div>
						<span><?= $day ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Section 2: Recent Orders / Status -->
		<div>
			<h2 class="gx-rail-title">Pesanan Terbaru</h2>
			<p class="gx-rail-sub">Daftar status pesanan terbaru</p>
			<div class="gx-rail-empty-card">
				Belum ada pesanan terbaru.
			</div>
		</div>

		<!-- Section 3: Latest Activity Timeline -->
		<div>
			<h2 class="gx-rail-title">Latest Activity</h2>
			<p class="gx-rail-sub">Aktivitas terbaru panel admin</p>
			<div class="gx-timeline">
				<div class="gx-timeline-item">
					<span class="gx-timeline-dot"></span>
					<strong>Belum ada aktivitas</strong>
					<p>Log aktivitas sistem akan tercatat otomatis di sini.</p>
				</div>
			</div>
		</div>
	</div>
</div>
