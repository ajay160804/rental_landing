<?php
$isEdit = !empty($edit_pkg);
$p = $edit_pkg ?? null;
$featuresText = '';
if ($isEdit && !empty($p->features)) {
	$decoded = json_decode((string) $p->features, true);
	if (is_array($decoded)) {
		$lines = [];
		foreach ($decoded as $item) {
			$prefix = (isset($item['included']) && !$item['included']) ? '- ' : '';
			$lines[] = $prefix . ($item['text'] ?? '');
		}
		$featuresText = implode("\n", $lines);
	}
}
?>

<?php if (!empty($flash_ok)): ?>
	<div class="gx-alert gx-alert-success"><?= e($flash_ok) ?></div>
<?php endif; ?>
<?php if (!empty($flash_err)): ?>
	<div class="gx-alert gx-alert-danger"><?= e($flash_err) ?></div>
<?php endif; ?>

<div class="gx-crud-grid">
	<!-- Form Tambah / Ubah Paket Hemat -->
	<div class="gx-card">
		<div class="gx-card-head">
			<h2 class="gx-card-title"><?= $isEdit ? 'Ubah Paket Hemat' : 'Tambah Paket Hemat' ?></h2>
			<?php if ($isEdit): ?>
				<a href="<?= base_url('panel/paket') ?>" class="gx-card-link js-nav-link">Batal Edit</a>
			<?php endif; ?>
		</div>

		<form method="post" action="<?= base_url('panel/paket/save') ?>">
			<?= csrf_field() ?>
			<input type="hidden" name="id" value="<?= $isEdit ? (int) $p->id : 0 ?>">

			<div class="gx-form-row">
				<div class="gx-form-group">
					<label class="gx-form-label">Tag Atas (Uppercase)</label>
					<input type="text" name="tag" class="gx-form-control" placeholder="KEBUTUHAN SINGKAT / EKSPLORASI SANTAI" value="<?= e($isEdit ? ($p->tag ?? '') : '') ?>">
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label">Nama Paket *</label>
					<input type="text" name="name" class="gx-form-control" placeholder="Sewa Harian / Sewa Mingguan / Korporasi Bulanan" value="<?= e($isEdit ? $p->name : '') ?>" required>
				</div>
			</div>

			<div class="gx-form-group">
				<label class="gx-form-label">Deskripsi Singkat</label>
				<textarea name="description" class="gx-form-control" rows="2" style="height:auto;" placeholder="Ideal untuk liburan akhir pekan singkat, perjalanan dinas..."><?= e($isEdit ? ($p->description ?? '') : '') ?></textarea>
			</div>

			<div class="gx-form-row-3">
				<div class="gx-form-group">
					<label class="gx-form-label">Harga Numerik (Rp)</label>
					<input type="number" name="price_amount" class="gx-form-control" placeholder="450000" value="<?= e($isEdit ? $p->price_amount : 0) ?>" min="0">
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label">Label Harga Tampil</label>
					<input type="text" name="price_label" class="gx-form-control" placeholder="Rp 450rb / Rp 2.75jt" value="<?= e($isEdit ? $p->price_label : '') ?>">
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label">Durasi</label>
					<input type="text" name="duration_label" class="gx-form-control" placeholder="/ 24 Jam / 7 Hari / Bulan" value="<?= e($isEdit ? $p->duration_label : '/ 24 Jam') ?>">
				</div>
			</div>

			<div class="gx-form-row">
				<div class="gx-form-group">
					<label class="gx-form-label">Skema Layanan</label>
					<?php $svc = $isEdit ? $p->service_type : 'both'; ?>
					<select name="service_type" class="gx-form-control">
						<option value="both" <?= $svc === 'both' ? 'selected' : '' ?>>Lepas Kunci &amp; Dengan Supir</option>
						<option value="lepas_kunci" <?= $svc === 'lepas_kunci' ? 'selected' : '' ?>>Khusus Lepas Kunci</option>
						<option value="dengan_supir" <?= $svc === 'dengan_supir' ? 'selected' : '' ?>>Khusus Dengan Supir</option>
					</select>
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label">Teks Tombol CTA</label>
					<input type="text" name="cta_label" class="gx-form-control" placeholder="Pilih Paket Harian" value="<?= e($isEdit ? $p->cta_label : 'Pilih Paket') ?>">
				</div>
			</div>

			<div class="gx-form-row">
				<div class="gx-form-group">
					<label class="gx-form-label">Badge Populer (Opsional)</label>
					<input type="text" name="badge_popular" class="gx-form-control" placeholder="PALING POPULER · HEMAT 20%" value="<?= e($isEdit ? ($p->badge_popular ?? '') : '') ?>">
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label">Urutan Tampil</label>
					<input type="number" name="sort_order" class="gx-form-control" value="<?= e($isEdit ? $p->sort_order : 1) ?>">
				</div>
			</div>

			<div class="gx-form-group">
				<label class="gx-form-label">Daftar Fitur Paket (1 baris = 1 fitur; awali <code>- </code> jika catatan/tidak termasuk)</label>
				<textarea name="features_text" class="gx-form-control" rows="5" style="height:auto;" placeholder="Durasi sewa murni 24 Jam&#10;Antar unit area dalam kota&#10;Asuransi standar termasuk&#10;- Deposit reguler diperlukan"><?= e($featuresText) ?></textarea>
			</div>

			<div style="display:flex;gap:18px;margin-bottom:18px;flex-wrap:wrap;">
				<label class="gx-check"><input type="checkbox" name="is_popular" value="1" <?= ($isEdit && $p->is_popular) ? 'checked' : '' ?>> Highlight Paket Populer</label>
				<label class="gx-check"><input type="checkbox" name="is_active" value="1" <?= (!$isEdit || $p->is_active) ? 'checked' : '' ?>> Aktif di Landing Page</label>
			</div>

			<button type="submit" class="gx-btn-primary"><?= $isEdit ? 'Simpan Perubahan Paket' : '+ Tambah Paket Hemat' ?></button>
		</form>
	</div>

	<!-- Daftar Paket Hemat -->
	<div class="gx-card">
		<div class="gx-card-head">
			<div>
				<h2 class="gx-card-title">Skema Sewa Sesuai Kebutuhan Anda (<?= count($packages ?? []) ?>)</h2>
				<p class="gx-rail-sub" style="margin:4px 0 0;">API: <code><?= e(base_url('api/packages')) ?></code></p>
			</div>
		</div>

		<?php if (empty($packages)): ?>
			<div class="gx-empty-chart" style="padding:56px 20px;">
				<i class="fas fa-tags"></i>
				<p style="font-weight:600;color:#262632;margin-bottom:4px;">Belum Ada Paket Hemat</p>
				<p>Tambahkan skema seperti Sewa Harian, Sewa Mingguan, atau Korporasi Bulanan di form sebelah kiri.</p>
			</div>
		<?php else: ?>
			<div class="gx-table-wrap">
				<table class="gx-table">
					<thead>
						<tr>
							<th>Paket</th>
							<th>Harga</th>
							<th>Layanan</th>
							<th>Status</th>
							<th style="text-align:right;">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($packages as $pkg): ?>
							<tr>
								<td>
									<?php if (!empty($pkg->tag)): ?>
										<small style="display:block;font-size:10px;font-weight:700;color:#9B51E0;text-transform:uppercase;"><?= e($pkg->tag) ?></small>
									<?php endif; ?>
									<strong style="color:#262632;"><?= e($pkg->name) ?></strong>
									<?php if ($pkg->is_popular): ?>
										<span class="gx-pill purple" style="margin-left:6px;"><?= e($pkg->badge_popular ?: 'Populer') ?></span>
									<?php endif; ?>
								</td>
								<td>
									<strong><?= e($pkg->price_label) ?></strong>
									<small style="color:#9898AA;"><?= e($pkg->duration_label) ?></small>
								</td>
								<td><span class="gx-pill teal"><?= e($pkg->service_type) ?></span></td>
								<td>
									<span class="gx-pill <?= $pkg->is_active ? 'teal' : 'coral' ?>">
										<?= $pkg->is_active ? 'Aktif' : 'Nonaktif' ?>
									</span>
								</td>
								<td style="text-align:right;white-space:nowrap;">
									<a href="<?= base_url('panel/paket?edit=' . (int) $pkg->id) ?>" class="gx-btn-sm edit js-nav-link">Ubah</a>
									<form method="post" action="<?= base_url('panel/paket/delete/' . (int) $pkg->id) ?>" style="display:inline;" onsubmit="return confirm('Hapus paket ini?');">
										<?= csrf_field() ?>
										<button type="submit" class="gx-btn-sm delete">Hapus</button>
									</form>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>
</div>
