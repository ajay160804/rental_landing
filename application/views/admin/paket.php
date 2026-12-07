<?php
$pg          = $pagination ?? ['total' => count($packages ?? []), 'per_page' => 8, 'current_page' => 1, 'last_page' => 1, 'from' => 0, 'to' => 0];
$currentPage = (int) ($pg['current_page'] ?? 1);
$lastPage    = (int) ($pg['last_page'] ?? 1);
$totalItems  = (int) ($pg['total'] ?? 0);
$fromItem    = (int) ($pg['from'] ?? 0);
$toItem      = (int) ($pg['to'] ?? 0);

$formatFeatures = static function ($raw): string {
	$decoded = json_decode((string) ($raw ?? '[]'), true);
	if (!is_array($decoded)) {
		return '';
	}
	$lines = [];
	foreach ($decoded as $item) {
		$prefix = (isset($item['included']) && !$item['included']) ? '- ' : '';
		$lines[] = $prefix . ($item['text'] ?? '');
	}
	return implode("\n", $lines);
};

$editPkgJson = 'null';
if (!empty($edit_pkg)) {
	$editPkgJson = json_encode([
		'id'             => (int) $edit_pkg->id,
		'tag'            => (string) ($edit_pkg->tag ?? ''),
		'name'           => (string) $edit_pkg->name,
		'description'    => (string) ($edit_pkg->description ?? ''),
		'price_amount'   => (int) $edit_pkg->price_amount,
		'price_label'    => (string) $edit_pkg->price_label,
		'duration_label' => (string) $edit_pkg->duration_label,
		'service_type'   => (string) $edit_pkg->service_type,
		'badge_popular'  => (string) ($edit_pkg->badge_popular ?? ''),
		'is_popular'     => (int) $edit_pkg->is_popular,
		'features_text'  => $formatFeatures($edit_pkg->features),
		'cta_label'      => (string) $edit_pkg->cta_label,
		'sort_order'     => (int) $edit_pkg->sort_order,
		'is_active'      => (int) $edit_pkg->is_active,
	], JSON_UNESCAPED_UNICODE);
}
?>

<?php if (!empty($flash_ok)): ?>
	<div class="gx-alert gx-alert-success"><?= e($flash_ok) ?></div>
<?php endif; ?>
<?php if (!empty($flash_err)): ?>
	<div class="gx-alert gx-alert-danger"><?= e($flash_err) ?></div>
<?php endif; ?>

<!-- Card Index Paket Hemat -->
<div class="gx-card">
	<div class="gx-card-head gx-card-head-bar">
		<div>
			<h2 class="gx-card-title">Skema Sewa Sesuai Kebutuhan Anda (<?= $totalItems ?>)</h2>
			<p class="gx-rail-sub" style="margin:4px 0 0;">Endpoint API: <code><?= e(base_url('api/packages')) ?></code></p>
		</div>
		<button type="button" class="gx-btn-add" id="btnOpenPaketModal">
			<i class="fas fa-plus"></i>
			<span>Tambah Paket Hemat</span>
		</button>
	</div>

	<?php if (empty($packages)): ?>
		<div class="gx-empty-chart" style="padding:64px 20px;">
			<i class="fas fa-tags"></i>
			<p style="font-weight:600;color:#262632;margin-bottom:6px;">Belum Ada Paket Hemat</p>
			<p style="margin-bottom:18px;">Klik tombol <strong>Tambah Paket Hemat</strong> untuk menambahkan Sewa Harian, Mingguan, atau Korporasi Bulanan.</p>
			<button type="button" class="gx-btn-add" id="btnOpenPaketEmpty">
				<i class="fas fa-plus"></i>
				<span>Tambah Paket Hemat</span>
			</button>
		</div>
	<?php else: ?>
		<div class="gx-table-wrap">
			<table class="gx-table">
				<thead>
					<tr>
						<th style="width:44px;">No</th>
						<th>Paket</th>
						<th>Harga &amp; Durasi</th>
						<th>Skema Layanan</th>
						<th>Urutan</th>
						<th>Status</th>
						<th style="text-align:right;">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($packages as $idx => $pkg): ?>
						<?php
							$rowNumber = $fromItem + $idx;
							$pkgPayload = htmlspecialchars(json_encode([
								'id'             => (int) $pkg->id,
								'tag'            => (string) ($pkg->tag ?? ''),
								'name'           => (string) $pkg->name,
								'description'    => (string) ($pkg->description ?? ''),
								'price_amount'   => (int) $pkg->price_amount,
								'price_label'    => (string) $pkg->price_label,
								'duration_label' => (string) $pkg->duration_label,
								'service_type'   => (string) $pkg->service_type,
								'badge_popular'  => (string) ($pkg->badge_popular ?? ''),
								'is_popular'     => (int) $pkg->is_popular,
								'features_text'  => $formatFeatures($pkg->features),
								'cta_label'      => (string) $pkg->cta_label,
								'sort_order'     => (int) $pkg->sort_order,
								'is_active'      => (int) $pkg->is_active,
							], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
							$svcLabel = $pkg->service_type === 'both' ? 'Lepas Kunci & Supir' : ($pkg->service_type === 'lepas_kunci' ? 'Lepas Kunci' : 'Dengan Supir');
						?>
						<tr>
							<td style="color:#9898AA;font-weight:600;"><?= $rowNumber ?></td>
							<td>
								<?php if (!empty($pkg->tag)): ?>
									<small style="display:block;font-size:10px;font-weight:700;color:#1A56DB;text-transform:uppercase;"><?= e($pkg->tag) ?></small>
								<?php endif; ?>
								<strong style="color:#262632;">
									<?= e($pkg->name) ?>
									<?php if ($pkg->is_popular): ?>
										<span class="gx-pill purple" style="margin-left:6px;font-size:10px;"><?= e($pkg->badge_popular ?: 'Populer') ?></span>
									<?php endif; ?>
								</strong>
								<?php if (!empty($pkg->description)): ?>
									<small style="display:block;color:#9898AA;max-width:340px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($pkg->description) ?></small>
								<?php endif; ?>
							</td>
							<td>
								<strong style="color:#262632;"><?= e($pkg->price_label) ?></strong>
								<small style="color:#9898AA;"><?= e($pkg->duration_label) ?></small>
							</td>
							<td><span class="gx-pill teal"><?= e($svcLabel) ?></span></td>
							<td style="color:#5E5E72;font-weight:600;">#<?= (int) $pkg->sort_order ?></td>
							<td>
								<span class="gx-pill <?= $pkg->is_active ? 'teal' : 'coral' ?>">
									<?= $pkg->is_active ? 'Aktif' : 'Nonaktif' ?>
								</span>
							</td>
							<td style="text-align:right;white-space:nowrap;">
								<button type="button" class="gx-btn-sm edit js-edit-pkg" data-pkg="<?= $pkgPayload ?>">Ubah</button>
								<form method="post" action="<?= base_url('panel/paket/delete/' . (int) $pkg->id) ?>" style="display:inline;" data-confirm="Apakah Anda setuju untuk menghapus paket <?= e($pkg->name) ?>?" data-confirm-type="danger" data-confirm-title="Hapus Paket Hemat" data-confirm-ok="Ya, Hapus">
									<?= csrf_field() ?>
									<button type="submit" class="gx-btn-sm delete">Hapus</button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<!-- Pagination Bar (8 per halaman) -->
		<div class="gx-pagination-bar">
			<span class="gx-pagination-info">
				Menampilkan <strong><?= $fromItem ?>–<?= $toItem ?></strong> dari <strong><?= $totalItems ?></strong> paket (8 per halaman)
			</span>
			<nav class="gx-pagination" aria-label="Pagination Paket">
				<?php if ($currentPage > 1): ?>
					<a href="<?= base_url('panel/paket?page=' . ($currentPage - 1)) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-left"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-left"></i></span>
				<?php endif; ?>

				<?php for ($p = 1; $p <= $lastPage; $p++): ?>
					<?php if ($p === $currentPage): ?>
						<span class="gx-page-btn active"><?= $p ?></span>
					<?php else: ?>
						<a href="<?= base_url('panel/paket?page=' . $p) ?>" class="gx-page-btn js-nav-link"><?= $p ?></a>
					<?php endif; ?>
				<?php endfor; ?>

				<?php if ($currentPage < $lastPage): ?>
					<a href="<?= base_url('panel/paket?page=' . ($currentPage + 1)) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-right"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-right"></i></span>
				<?php endif; ?>
			</nav>
		</div>
	<?php endif; ?>
</div>

<!-- Modal Pop-up Tambah / Ubah Paket Hemat (Ringkas) -->
<div class="gx-modal-backdrop" id="paketModal" style="display:none;" aria-hidden="true">
	<div class="gx-modal-dialog" style="max-width:480px;" role="dialog" aria-modal="true" aria-labelledby="paketModalTitle">
		<div class="gx-modal-header">
			<div>
				<h3 class="gx-modal-title" id="paketModalTitle">Tambah Paket Hemat</h3>
				<p class="gx-modal-sub">Cukup isi nama paket dan harga — label harga diformat otomatis.</p>
			</div>
			<button type="button" class="gx-modal-close" id="btnClosePaketModal" aria-label="Tutup">
				<i class="fas fa-times"></i>
			</button>
		</div>

		<form method="post" action="<?= base_url('panel/paket/save') ?>" id="paketForm" data-confirm="Apakah Anda setuju untuk menyimpan data paket hemat ini?" data-confirm-title="Simpan Paket Hemat" data-confirm-ok="Ya, Setuju">
			<?= csrf_field() ?>
			<input type="hidden" name="id" id="p_id" value="0">
			<input type="hidden" name="service_type" id="p_service" value="both">
			<input type="hidden" name="price_label" id="p_price_label" value="">

			<div class="gx-modal-body">
				<div class="gx-form-group">
					<label class="gx-form-label" for="p_name">Nama Paket *</label>
					<input type="text" name="name" id="p_name" class="gx-form-control" placeholder="Contoh: Sewa Harian / Sewa Mingguan" required>
				</div>

				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="p_price_amount">Harga (Rp) *</label>
						<input type="text" name="price_amount" id="p_price_amount" class="gx-form-control js-money" placeholder="450.000" value="0" required>
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="p_duration">Durasi</label>
						<select name="duration_label" id="p_duration" class="gx-form-control">
							<option value="/ 24 Jam">/ 24 Jam</option>
							<option value="/ 7 Hari">/ 7 Hari</option>
							<option value="/ Bulan">/ Bulan</option>
						</select>
					</div>
				</div>

				<div style="display:flex;gap:18px;flex-wrap:wrap;margin-bottom:14px;">
					<label class="gx-check"><input type="checkbox" name="is_active" id="p_active" value="1" checked> Aktif di Landing Page</label>
					<label class="gx-check"><input type="checkbox" name="is_popular" id="p_popular" value="1"> Paket Populer</label>
				</div>

				<details id="p_more_details" style="border:1px solid #ECECF2;border-radius:12px;padding:12px 14px;background:#FAFAFD;">
					<summary style="cursor:pointer;font-size:12.5px;font-weight:600;color:#5E5E72;">Opsi Tambahan (Deskripsi, Fitur, Tag — Opsional)</summary>
					<div style="margin-top:14px;">
						<div class="gx-form-row">
							<div class="gx-form-group">
								<label class="gx-form-label" for="p_tag">Tag Atas</label>
								<input type="text" name="tag" id="p_tag" class="gx-form-control" placeholder="KEBUTUHAN SINGKAT">
							</div>
							<div class="gx-form-group">
								<label class="gx-form-label" for="p_sort">Urutan</label>
								<input type="number" name="sort_order" id="p_sort" class="gx-form-control" value="1" min="1">
							</div>
						</div>
						<div class="gx-form-group">
							<label class="gx-form-label" for="p_desc">Deskripsi Singkat</label>
							<textarea name="description" id="p_desc" class="gx-form-control" rows="2" style="height:auto;" placeholder="Opsional..."></textarea>
						</div>
						<div class="gx-form-row">
							<div class="gx-form-group">
								<label class="gx-form-label" for="p_badge">Badge Populer</label>
								<input type="text" name="badge_popular" id="p_badge" class="gx-form-control" placeholder="PALING POPULER · HEMAT 20%">
							</div>
							<div class="gx-form-group">
								<label class="gx-form-label" for="p_cta">Teks Tombol</label>
								<input type="text" name="cta_label" id="p_cta" class="gx-form-control" placeholder="Pilih Paket">
							</div>
						</div>
						<div class="gx-form-group" style="margin-bottom:0;">
							<label class="gx-form-label" for="p_features">Daftar Fitur (1 baris = 1 fitur)</label>
							<textarea name="features_text" id="p_features" class="gx-form-control" rows="3" style="height:auto;" placeholder="Durasi sewa murni 24 Jam&#10;Antar unit area dalam kota"></textarea>
						</div>
					</div>
				</details>
			</div>

			<div class="gx-modal-footer">
				<button type="button" class="gx-btn-secondary" id="btnCancelPaketModal">Batal</button>
				<button type="submit" class="gx-btn-primary" id="btnSubmitPaketModal" style="width:auto;padding:0 24px;">Simpan Paket</button>
			</div>
		</form>
	</div>
</div>

<script>
(function () {
	var modal = document.getElementById('paketModal');
	var form = document.getElementById('paketForm');
	var titleEl = document.getElementById('paketModalTitle');
	var submitBtn = document.getElementById('btnSubmitPaketModal');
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

	function resetToCreate() {
		form.reset();
		var more = document.getElementById('p_more_details');
		if (more) more.open = false;
		document.getElementById('p_id').value = '0';
		document.getElementById('p_price_amount').value = '0';
		document.getElementById('p_price_label').value = '';
		document.getElementById('p_duration').value = '/ 24 Jam';
		document.getElementById('p_service').value = 'both';
		document.getElementById('p_cta').value = '';
		document.getElementById('p_sort').value = '1';
		document.getElementById('p_popular').checked = false;
		document.getElementById('p_active').checked = true;
		titleEl.textContent = 'Tambah Paket Hemat';
		submitBtn.textContent = 'Simpan Paket';
		openModal();
	}

	function openForEdit(pkg) {
		form.reset();
		var more = document.getElementById('p_more_details');
		if (more) more.open = false;
		document.getElementById('p_id').value = pkg.id || 0;
		document.getElementById('p_tag').value = pkg.tag || '';
		document.getElementById('p_name').value = pkg.name || '';
		document.getElementById('p_desc').value = pkg.description || '';
		document.getElementById('p_price_amount').value = pkg.price_amount || 0;
		document.getElementById('p_price_label').value = '';
		document.getElementById('p_duration').value = pkg.duration_label || '/ 24 Jam';
		document.getElementById('p_service').value = pkg.service_type || 'both';
		document.getElementById('p_cta').value = pkg.cta_label || '';
		document.getElementById('p_badge').value = pkg.badge_popular || '';
		document.getElementById('p_sort').value = pkg.sort_order || 1;
		document.getElementById('p_features').value = pkg.features_text || '';
		document.getElementById('p_popular').checked = !!Number(pkg.is_popular);
		document.getElementById('p_active').checked = !!Number(pkg.is_active);
		titleEl.textContent = 'Ubah Paket Hemat';
		submitBtn.textContent = 'Simpan Perubahan';
		openModal();
	}

	var b1 = document.getElementById('btnOpenPaketModal');
	var b2 = document.getElementById('btnOpenPaketEmpty');
	var bc = document.getElementById('btnClosePaketModal');
	var bx = document.getElementById('btnCancelPaketModal');
	if (b1) b1.addEventListener('click', resetToCreate);
	if (b2) b2.addEventListener('click', resetToCreate);
	if (bc) bc.addEventListener('click', closeModal);
	if (bx) bx.addEventListener('click', closeModal);

	modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) closeModal(); });

	document.querySelectorAll('.js-edit-pkg').forEach(function (btn) {
		btn.addEventListener('click', function () {
			try { openForEdit(JSON.parse(btn.getAttribute('data-pkg') || '{}')); } catch (err) {}
		});
	});

	var initialEdit = <?= $editPkgJson ?>;
	if (initialEdit && initialEdit.id) openForEdit(initialEdit);
})();
</script>
