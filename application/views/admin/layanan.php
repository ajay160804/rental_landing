<?php
$pg          = $pagination ?? ['total' => count($services ?? []), 'per_page' => 8, 'current_page' => 1, 'last_page' => 1, 'from' => 0, 'to' => 0];
$currentPage = (int) ($pg['current_page'] ?? 1);
$lastPage    = (int) ($pg['last_page'] ?? 1);
$totalItems  = (int) ($pg['total'] ?? 0);
$fromItem    = (int) ($pg['from'] ?? 0);
$toItem      = (int) ($pg['to'] ?? 0);
?>

<?php if (!empty($flash_ok)): ?>
	<div class="gx-alert gx-alert-success"><?= e($flash_ok) ?></div>
<?php endif; ?>
<?php if (!empty($flash_err)): ?>
	<div class="gx-alert gx-alert-danger"><?= e($flash_err) ?></div>
<?php endif; ?>

<!-- Card Index Layanan & Lokasi -->
<div class="gx-card">
	<div class="gx-card-head gx-card-head-bar">
		<div>
			<h2 class="gx-card-title">Daftar Layanan &amp; Lokasi Penjemputan (<?= $totalItems ?>)</h2>
			<p class="gx-rail-sub" style="margin:4px 0 0;">
				Endpoint API: <code><?= e(base_url('api/services')) ?></code> &nbsp;|&nbsp;
				Landing: <code><?= e(base_url('api/landing')) ?></code>
			</p>
		</div>
	</div>

	<?php if (empty($services)): ?>
		<div class="gx-empty-chart" style="padding:64px 20px;">
			<i class="fas fa-sliders-h"></i>
			<p style="font-weight:600;color:#262632;margin-bottom:4px;">Belum Ada Data Layanan</p>
			<p>Jalankan migrasi untuk menginisialisasi layanan Lepas Kunci &amp; Dengan Supir.</p>
		</div>
	<?php else: ?>
		<div class="gx-table-wrap">
			<table class="gx-table">
				<thead>
					<tr>
						<th style="width:44px;">No</th>
						<th>Layanan</th>
						<th>Kode API</th>
						<th>Biaya Tambahan / Hari</th>
						<th>Lokasi Penjemputan</th>
						<th>Status</th>
						<th style="text-align:right;">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($services as $idx => $svc): ?>
						<?php
							$rowNumber = $fromItem + $idx;
							$locs = json_decode((string) ($svc->pickup_locations ?? '[]'), true);
							if (!is_array($locs)) {
								$locs = [];
							}
							$svcPayload = htmlspecialchars(json_encode([
								'id'                => (int) $svc->id,
								'code'              => (string) $svc->code,
								'name'              => (string) $svc->name,
								'description'       => (string) ($svc->description ?? ''),
								'extra_fee_per_day' => (int) $svc->extra_fee_per_day,
								'pickup_locations'  => implode("\n", $locs),
								'is_active'         => (int) $svc->is_active,
							], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
						?>
						<tr>
							<td style="color:#9898AA;font-weight:600;"><?= $rowNumber ?></td>
							<td>
								<strong style="display:block;color:#262632;"><?= e($svc->name) ?></strong>
								<small style="color:#9898AA;display:block;max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($svc->description ?? '') ?></small>
							</td>
							<td><code><?= e($svc->code) ?></code></td>
							<td><strong>Rp <?= number_format((int) $svc->extra_fee_per_day, 0, ',', '.') ?></strong></td>
							<td>
								<span class="gx-pill purple"><?= count($locs) ?> Lokasi</span>
								<?php if (!empty($locs)): ?>
									<small style="display:block;color:#9898AA;margin-top:4px;max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
										<?= e(implode(', ', $locs)) ?>
									</small>
								<?php endif; ?>
							</td>
							<td>
								<span class="gx-pill <?= $svc->is_active ? 'teal' : 'coral' ?>">
									<?= $svc->is_active ? 'Aktif' : 'Nonaktif' ?>
								</span>
							</td>
							<td style="text-align:right;white-space:nowrap;">
								<button type="button" class="gx-btn-sm edit js-edit-svc" data-svc="<?= $svcPayload ?>">Ubah</button>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<!-- Pagination Bar (8 per halaman) -->
		<div class="gx-pagination-bar">
			<span class="gx-pagination-info">
				Menampilkan <strong><?= $fromItem ?>–<?= $toItem ?></strong> dari <strong><?= $totalItems ?></strong> layanan (8 per halaman)
			</span>
			<nav class="gx-pagination" aria-label="Pagination Layanan">
				<?php if ($currentPage > 1): ?>
					<a href="<?= base_url('panel/layanan?page=' . ($currentPage - 1)) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-left"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-left"></i></span>
				<?php endif; ?>

				<?php for ($p = 1; $p <= $lastPage; $p++): ?>
					<?php if ($p === $currentPage): ?>
						<span class="gx-page-btn active"><?= $p ?></span>
					<?php else: ?>
						<a href="<?= base_url('panel/layanan?page=' . $p) ?>" class="gx-page-btn js-nav-link"><?= $p ?></a>
					<?php endif; ?>
				<?php endfor; ?>

				<?php if ($currentPage < $lastPage): ?>
					<a href="<?= base_url('panel/layanan?page=' . ($currentPage + 1)) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-right"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-right"></i></span>
				<?php endif; ?>
			</nav>
		</div>
	<?php endif; ?>
</div>

<!-- Modal Pop-up Ubah Layanan & Lokasi -->
<div class="gx-modal-backdrop" id="layananModal" style="display:none;" aria-hidden="true">
	<div class="gx-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="layananModalTitle">
		<div class="gx-modal-header">
			<div>
				<h3 class="gx-modal-title" id="layananModalTitle">Ubah Layanan &amp; Lokasi</h3>
				<p class="gx-modal-sub" id="layananModalSub">Sesuaikan konfigurasi tab layanan dan lokasi penjemputan.</p>
			</div>
			<button type="button" class="gx-modal-close" id="btnCloseLayananModal" aria-label="Tutup">
				<i class="fas fa-times"></i>
			</button>
		</div>

		<form method="post" action="<?= base_url('panel/layanan/save') ?>" id="layananForm" data-confirm="Apakah Anda setuju untuk menyimpan perubahan layanan &amp; lokasi ini?" data-confirm-title="Simpan Layanan" data-confirm-ok="Ya, Setuju">
			<?= csrf_field() ?>
			<input type="hidden" name="id" id="l_id" value="0">

			<div class="gx-modal-body">
				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="l_name">Label Tab Layanan *</label>
						<input type="text" name="name" id="l_name" class="gx-form-control" required>
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="l_fee">Biaya Supir Default / Hari (Rp)</label>
						<input type="text" name="extra_fee_per_day" id="l_fee" class="gx-form-control js-money" value="0">
					</div>
				</div>

				<div class="gx-form-group">
					<label class="gx-form-label" for="l_desc">Deskripsi</label>
					<textarea name="description" id="l_desc" class="gx-form-control" rows="2" style="height:auto;"></textarea>
				</div>

				<div class="gx-form-group">
					<label class="gx-form-label" for="l_locs">Daftar Lokasi Penjemputan (1 baris = 1 lokasi)</label>
					<textarea name="pickup_locations_text" id="l_locs" class="gx-form-control" rows="5" style="height:auto;"></textarea>
				</div>

				<div>
					<label class="gx-check">
						<input type="checkbox" name="is_active" id="l_active" value="1">
						Tampilkan opsi layanan ini di form pencarian Landing Page
					</label>
				</div>
			</div>

			<div class="gx-modal-footer">
				<button type="button" class="gx-btn-secondary" id="btnCancelLayananModal">Batal</button>
				<button type="submit" class="gx-btn-primary" style="width:auto;padding:0 24px;">Simpan Perubahan</button>
			</div>
		</form>
	</div>
</div>

<script>
(function () {
	var modal = document.getElementById('layananModal');
	var form = document.getElementById('layananForm');
	var titleEl = document.getElementById('layananModalTitle');
	var subEl = document.getElementById('layananModalSub');
	if (!modal || !form) return;

	function openModal() {
		modal.style.display = 'flex';
		modal.classList.add('open');
		modal.setAttribute('aria-hidden', 'false');
		document.body.style.overflow = 'hidden';
	}

	function closeModal() {
		modal.classList.remove('open');
		modal.style.display = 'none';
		modal.setAttribute('aria-hidden', 'true');
		document.body.style.overflow = '';
	}

	document.querySelectorAll('.js-edit-svc').forEach(function (btn) {
		btn.addEventListener('click', function () {
			try {
				var svc = JSON.parse(btn.getAttribute('data-svc') || '{}');
				document.getElementById('l_id').value = svc.id || 0;
				document.getElementById('l_name').value = svc.name || '';
				document.getElementById('l_fee').value = svc.extra_fee_per_day || 0;
				document.getElementById('l_desc').value = svc.description || '';
				document.getElementById('l_locs').value = svc.pickup_locations || '';
				document.getElementById('l_active').checked = !!Number(svc.is_active);
				titleEl.textContent = 'Ubah Layanan: ' + (svc.name || '');
				subEl.textContent = 'Kode API: ' + (svc.code || '');
				openModal();
			} catch (err) {}
		});
	});

	var bc = document.getElementById('btnCloseLayananModal');
	var bx = document.getElementById('btnCancelLayananModal');
	if (bc) bc.addEventListener('click', closeModal);
	if (bx) bx.addEventListener('click', closeModal);
	modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) closeModal(); });
})();
</script>
