<?php if (!empty($flash_ok)): ?>
	<div class="gx-alert gx-alert-success"><?= e($flash_ok) ?></div>
<?php endif; ?>
<?php if (!empty($flash_err)): ?>
	<div class="gx-alert gx-alert-danger"><?= e($flash_err) ?></div>
<?php endif; ?>

<div class="gx-card" style="margin-bottom:20px;">
	<div class="gx-card-head" style="margin-bottom:6px;">
		<h2 class="gx-card-title">Endpoint REST API Landing Page</h2>
	</div>
	<p class="gx-rail-sub" style="margin-bottom:0;">
		Gabungan semua data: <code><?= e(base_url('api/landing')) ?></code> &nbsp;|&nbsp;
		Layanan: <code><?= e(base_url('api/services')) ?></code> &nbsp;|&nbsp;
		Katalog: <code><?= e(base_url('api/cars')) ?></code> &nbsp;|&nbsp;
		Paket Hemat: <code><?= e(base_url('api/packages')) ?></code>
	</p>
</div>

<div class="gx-two-col">
	<?php foreach ($services as $svc): ?>
		<?php
			$locs = json_decode((string) ($svc->pickup_locations ?? '[]'), true);
			$locText = is_array($locs) ? implode("\n", $locs) : '';
		?>
		<div class="gx-card">
			<div class="gx-card-head">
				<div>
					<h2 class="gx-card-title"><?= e($svc->name) ?></h2>
					<p class="gx-rail-sub" style="margin:3px 0 0;">Kode API: <code><?= e($svc->code) ?></code></p>
				</div>
				<span class="gx-pill <?= $svc->is_active ? 'teal' : 'coral' ?>">
					<?= $svc->is_active ? 'Aktif' : 'Nonaktif' ?>
				</span>
			</div>

			<form method="post" action="<?= base_url('panel/layanan/save') ?>">
				<?= csrf_field() ?>
				<input type="hidden" name="id" value="<?= (int) $svc->id ?>">

				<div class="gx-form-group">
					<label class="gx-form-label">Label Tab Layanan</label>
					<input type="text" name="name" class="gx-form-control" value="<?= e($svc->name) ?>" required>
				</div>

				<div class="gx-form-group">
					<label class="gx-form-label">Deskripsi</label>
					<textarea name="description" class="gx-form-control" rows="2" style="height:auto;"><?= e($svc->description ?? '') ?></textarea>
				</div>

				<div class="gx-form-group">
					<label class="gx-form-label">Tambahan Biaya Supir Default / Hari (Rp)</label>
					<input type="number" name="extra_fee_per_day" class="gx-form-control" value="<?= (int) $svc->extra_fee_per_day ?>" min="0">
				</div>

				<div class="gx-form-group">
					<label class="gx-form-label">Daftar Lokasi Penjemputan (1 baris = 1 lokasi)</label>
					<textarea name="pickup_locations_text" class="gx-form-control" rows="4" style="height:auto;"><?= e($locText) ?></textarea>
				</div>

				<div style="margin-bottom:16px;">
					<label class="gx-check">
						<input type="checkbox" name="is_active" value="1" <?= $svc->is_active ? 'checked' : '' ?>>
						Tampilkan opsi ini di form pencarian Landing Page
					</label>
				</div>

				<button type="submit" class="gx-btn-primary">Simpan <?= e($svc->name) ?></button>
			</form>
		</div>
	<?php endforeach; ?>
</div>
