<?php
$isEdit = !empty($edit_car);
$c = $edit_car ?? null;
?>

<?php if (!empty($flash_ok)): ?>
	<div class="gx-alert gx-alert-success"><?= e($flash_ok) ?></div>
<?php endif; ?>
<?php if (!empty($flash_err)): ?>
	<div class="gx-alert gx-alert-danger"><?= e($flash_err) ?></div>
<?php endif; ?>

<div class="gx-crud-grid">
	<!-- Form Tambah / Ubah Mobil -->
	<div class="gx-card">
		<div class="gx-card-head">
			<h2 class="gx-card-title"><?= $isEdit ? 'Ubah Unit Armada' : 'Tambah Unit Mobil' ?></h2>
			<?php if ($isEdit): ?>
				<a href="<?= base_url('panel/armada') ?>" class="gx-card-link js-nav-link">Batal Edit</a>
			<?php endif; ?>
		</div>

		<form method="post" action="<?= base_url('panel/armada/save') ?>" enctype="multipart/form-data">
			<?= csrf_field() ?>
			<input type="hidden" name="id" value="<?= $isEdit ? (int) $c->id : 0 ?>">

			<div class="gx-form-row">
				<div class="gx-form-group">
					<label class="gx-form-label">Nama Mobil *</label>
					<input type="text" name="name" class="gx-form-control" placeholder="Contoh: Toyota Innova Zenix Hybrid" value="<?= e($isEdit ? $c->name : '') ?>" required>
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label">Kategori Filter</label>
					<input type="text" name="category" class="gx-form-control" placeholder="MPV Keluarga / SUV Tangguh / City Car Ringkas" value="<?= e($isEdit ? $c->category : 'MPV Keluarga') ?>">
				</div>
			</div>

			<div class="gx-form-row">
				<div class="gx-form-group">
					<label class="gx-form-label">Badge Kartu</label>
					<input type="text" name="badge" class="gx-form-control" placeholder="MPV Premium / Compact SUV / 100% Listrik (EV)" value="<?= e($isEdit ? ($c->badge ?? '') : '') ?>">
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label">Tahun</label>
					<input type="number" name="year" class="gx-form-control" value="<?= e($isEdit ? $c->year : date('Y')) ?>" min="1990" max="2035">
				</div>
			</div>

			<div class="gx-form-group">
				<label class="gx-form-label">Subjudul Model</label>
				<input type="text" name="subtitle" class="gx-form-control" placeholder="Contoh: Model Generasi V / VTEC Turbocharged" value="<?= e($isEdit ? ($c->subtitle ?? '') : '') ?>">
			</div>

			<div class="gx-form-row-3">
				<div class="gx-form-group">
					<label class="gx-form-label">Kapasitas</label>
					<input type="text" name="seats" class="gx-form-control" placeholder="7 Kursi" value="<?= e($isEdit ? $c->seats : '5 Kursi') ?>">
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label">Transmisi</label>
					<input type="text" name="transmission" class="gx-form-control" placeholder="Otomatis (e-CVT)" value="<?= e($isEdit ? $c->transmission : 'Otomatis') ?>">
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label">BBM / Daya</label>
					<input type="text" name="fuel_info" class="gx-form-control" placeholder="1:21 km/L" value="<?= e($isEdit ? $c->fuel_info : '1:15 km/L') ?>">
				</div>
			</div>

			<div class="gx-form-group">
				<label class="gx-form-label">Highlight Fitur</label>
				<input type="text" name="features" class="gx-form-control" placeholder="Contoh: Double Blower AC Digital · Sunroof" value="<?= e($isEdit ? ($c->features ?? '') : '') ?>">
			</div>

			<div class="gx-form-row">
				<div class="gx-form-group">
					<label class="gx-form-label">Harga Lepas Kunci / Hari (Rp)</label>
					<input type="number" name="price_self_drive" class="gx-form-control" placeholder="450000" value="<?= e($isEdit ? $c->price_self_drive : 0) ?>" min="0">
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label">Harga Dengan Supir / Hari (Rp)</label>
					<input type="number" name="price_with_driver" class="gx-form-control" placeholder="600000" value="<?= e($isEdit ? $c->price_with_driver : 0) ?>" min="0">
				</div>
			</div>

			<div class="gx-form-row">
				<div class="gx-form-group">
					<label class="gx-form-label">Upload Foto Mobil (JPG/PNG/WEBP)</label>
					<input type="file" name="image_file" class="gx-form-control" accept=".jpg,.jpeg,.png,.webp" style="padding-top:9px;">
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label">Atau URL Gambar</label>
					<input type="text" name="image_url" class="gx-form-control" placeholder="https://... atau uploads/cars/..." value="<?= e($isEdit ? ($c->image_url ?? '') : '') ?>">
				</div>
			</div>

			<div class="gx-form-row">
				<div class="gx-form-group">
					<label class="gx-form-label">Status Unit</label>
					<select name="status" class="gx-form-control">
						<?php $st = $isEdit ? $c->status : 'tersedia'; ?>
						<option value="tersedia" <?= $st === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
						<option value="disewa" <?= $st === 'disewa' ? 'selected' : '' ?>>Disewa</option>
						<option value="perawatan" <?= $st === 'perawatan' ? 'selected' : '' ?>>Perawatan</option>
					</select>
				</div>
				<div class="gx-form-group" style="display:flex;flex-direction:column;justify-content:center;gap:8px;padding-top:16px;">
					<label class="gx-check"><input type="checkbox" name="allow_self_drive" value="1" <?= (!$isEdit || $c->allow_self_drive) ? 'checked' : '' ?>> Tersedia Lepas Kunci</label>
					<label class="gx-check"><input type="checkbox" name="allow_with_driver" value="1" <?= (!$isEdit || $c->allow_with_driver) ? 'checked' : '' ?>> Tersedia Dengan Supir</label>
					<label class="gx-check"><input type="checkbox" name="is_featured" value="1" <?= ($isEdit && $c->is_featured) ? 'checked' : '' ?>> Jadikan Unit Rekomendasi (Hero)</label>
				</div>
			</div>

			<button type="submit" class="gx-btn-primary"><?= $isEdit ? 'Simpan Perubahan Unit' : '+ Tambah ke Katalog' ?></button>
		</form>
	</div>

	<!-- Daftar Katalog Mobil -->
	<div class="gx-card">
		<div class="gx-card-head">
			<div>
				<h2 class="gx-card-title">Daftar Katalog Mobil (<?= count($cars ?? []) ?>)</h2>
				<p class="gx-rail-sub" style="margin:4px 0 0;">API: <code><?= e(base_url('api/cars')) ?></code></p>
			</div>
		</div>

		<?php if (empty($cars)): ?>
			<div class="gx-empty-chart" style="padding:56px 20px;">
				<i class="fas fa-car"></i>
				<p style="font-weight:600;color:#262632;margin-bottom:4px;">Katalog Mobil Masih Kosong</p>
				<p>Tambahkan unit mobil pertama menggunakan form di sebelah kiri.</p>
			</div>
		<?php else: ?>
			<div class="gx-table-wrap">
				<table class="gx-table">
					<thead>
						<tr>
							<th>Unit</th>
							<th>Kategori & Layanan</th>
							<th>Tarif / Hari</th>
							<th>Status</th>
							<th style="text-align:right;">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($cars as $car): ?>
							<?php
								$img = (string) ($car->image_url ?? '');
								if ($img !== '' && strpos($img, 'http://') !== 0 && strpos($img, 'https://') !== 0) {
									$img = base_url(ltrim($img, '/'));
								}
							?>
							<tr>
								<td>
									<div style="display:flex;align-items:center;gap:12px;">
										<?php if ($img !== ''): ?>
											<img src="<?= e($img) ?>" alt="<?= e($car->name) ?>" class="gx-thumb">
										<?php else: ?>
											<span class="gx-thumb gx-thumb-empty"><i class="fas fa-car"></i></span>
										<?php endif; ?>
										<div>
											<strong style="display:block;color:#262632;"><?= e($car->name) ?></strong>
											<small style="color:#9898AA;">Tahun <?= (int) $car->year ?> &bull; <?= e($car->seats) ?> &bull; <?= e($car->transmission) ?></small>
										</div>
									</div>
								</td>
								<td>
									<span class="gx-pill purple"><?= e($car->category) ?></span>
									<div style="margin-top:6px;display:flex;gap:4px;flex-wrap:wrap;">
										<?php if ($car->allow_self_drive): ?><span class="gx-pill teal">Lepas Kunci</span><?php endif; ?>
										<?php if ($car->allow_with_driver): ?><span class="gx-pill amber">Dengan Supir</span><?php endif; ?>
									</div>
								</td>
								<td>
									<div style="font-size:12.5px;">
										<div>Lepas Kunci: <strong>Rp <?= number_format((int) $car->price_self_drive, 0, ',', '.') ?></strong></div>
										<div style="color:#5E5E72;">Supir: <strong>Rp <?= number_format((int) $car->price_with_driver, 0, ',', '.') ?></strong></div>
									</div>
								</td>
								<td>
									<?php $pillClass = $car->status === 'tersedia' ? 'teal' : ($car->status === 'disewa' ? 'amber' : 'coral'); ?>
									<span class="gx-pill <?= $pillClass ?>"><?= e(ucfirst($car->status)) ?></span>
								</td>
								<td style="text-align:right;white-space:nowrap;">
									<a href="<?= base_url('panel/armada?edit=' . (int) $car->id) ?>" class="gx-btn-sm edit js-nav-link">Ubah</a>
									<form method="post" action="<?= base_url('panel/armada/delete/' . (int) $car->id) ?>" style="display:inline;" onsubmit="return confirm('Hapus unit ini dari katalog?');">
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
