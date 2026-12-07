<?php
$pg          = $pagination ?? ['total' => count($cars ?? []), 'per_page' => 8, 'current_page' => 1, 'last_page' => 1, 'from' => 0, 'to' => 0];
$currentPage = (int) ($pg['current_page'] ?? 1);
$lastPage    = (int) ($pg['last_page'] ?? 1);
$totalItems  = (int) ($pg['total'] ?? 0);
$fromItem    = (int) ($pg['from'] ?? 0);
$toItem      = (int) ($pg['to'] ?? 0);
$editCarJson = !empty($edit_car) ? json_encode($edit_car, JSON_UNESCAPED_UNICODE) : 'null';
?>

<?php if (!empty($flash_ok)): ?>
	<div class="gx-alert gx-alert-success"><?= e($flash_ok) ?></div>
<?php endif; ?>
<?php if (!empty($flash_err)): ?>
	<div class="gx-alert gx-alert-danger"><?= e($flash_err) ?></div>
<?php endif; ?>

<!-- Card Index Katalog Mobil -->
<div class="gx-card">
	<div class="gx-card-head gx-card-head-bar">
		<div>
			<h2 class="gx-card-title">Daftar Katalog Mobil (<?= $totalItems ?>)</h2>
			<p class="gx-rail-sub" style="margin:4px 0 0;">Endpoint API: <code><?= e(base_url('api/cars')) ?></code></p>
		</div>
		<button type="button" class="gx-btn-add" id="btnOpenAddModal">
			<i class="fas fa-plus"></i>
			<span>Tambah Unit Mobil</span>
		</button>
	</div>

	<?php if (empty($cars)): ?>
		<div class="gx-empty-chart" style="padding:64px 20px;">
			<i class="fas fa-car"></i>
			<p style="font-weight:600;color:#262632;margin-bottom:6px;">Katalog Mobil Masih Kosong</p>
			<p style="margin-bottom:18px;">Klik tombol <strong>Tambah Unit Mobil</strong> di kanan atas untuk menambahkan armada pertama.</p>
			<button type="button" class="gx-btn-add" id="btnOpenAddEmpty">
				<i class="fas fa-plus"></i>
				<span>Tambah Unit Mobil</span>
			</button>
		</div>
	<?php else: ?>
		<div class="gx-table-wrap">
			<table class="gx-table">
				<thead>
					<tr>
						<th style="width:44px;">No</th>
						<th>Unit Mobil</th>
						<th>Kategori &amp; Layanan</th>
						<th>Spesifikasi</th>
						<th>Tarif / Hari</th>
						<th>Status</th>
						<th style="text-align:right;">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($cars as $idx => $car): ?>
						<?php
							$rowNumber = $fromItem + $idx;
							$img = (string) ($car->image_url ?? '');
							if ($img !== '' && strpos($img, 'http://') !== 0 && strpos($img, 'https://') !== 0) {
								$img = base_url(ltrim($img, '/'));
							}
							$carPayload = htmlspecialchars(json_encode([
								'id'                => (int) $car->id,
								'name'              => (string) $car->name,
								'category'          => (string) $car->category,
								'badge'             => (string) ($car->badge ?? ''),
								'year'              => (int) $car->year,
								'subtitle'          => (string) ($car->subtitle ?? ''),
								'image_url'         => (string) ($car->image_url ?? ''),
								'seats'             => (string) $car->seats,
								'transmission'      => (string) $car->transmission,
								'fuel_info'         => (string) $car->fuel_info,
								'features'          => (string) ($car->features ?? ''),
								'price_self_drive'  => (int) $car->price_self_drive,
								'price_with_driver' => (int) $car->price_with_driver,
								'allow_self_drive'  => (int) $car->allow_self_drive,
								'allow_with_driver' => (int) $car->allow_with_driver,
								'status'            => (string) $car->status,
								'is_featured'       => (int) $car->is_featured,
							], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
							$effectiveStatus = (!$car->allow_self_drive && !$car->allow_with_driver && $car->status === 'tersedia') ? 'tidak_tersedia' : $car->status;
							$pillClass = $effectiveStatus === 'tersedia' ? 'teal' : ($effectiveStatus === 'disewa' ? 'amber' : 'coral');
							$statusText = $effectiveStatus === 'tidak_tersedia' ? 'Tidak Tersedia' : ($effectiveStatus === 'disewa' ? 'Disewakan' : ucfirst($effectiveStatus));
						?>
						<tr>
							<td style="color:#9898AA;font-weight:600;"><?= $rowNumber ?></td>
							<td>
								<div style="display:flex;align-items:center;gap:12px;">
									<?php if ($img !== ''): ?>
										<img src="<?= e($img) ?>" alt="<?= e($car->name) ?>" class="gx-thumb">
									<?php else: ?>
										<span class="gx-thumb gx-thumb-empty"><i class="fas fa-car"></i></span>
									<?php endif; ?>
									<div>
										<strong style="display:block;color:#262632;">
											<?= e($car->name) ?>
											<?php if ($car->is_featured): ?>
												<span class="gx-pill purple" style="margin-left:6px;font-size:10px;">Hero</span>
											<?php endif; ?>
										</strong>
										<small style="color:#9898AA;">
											Tahun <?= (int) $car->year ?><?= !empty($car->subtitle) ? ' &bull; ' . e($car->subtitle) : '' ?>
										</small>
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
								<div style="font-size:12.5px;color:#5E5E72;">
									<div><?= e($car->seats) ?> &bull; <?= e($car->transmission) ?></div>
									<small style="color:#9898AA;"><?= e($car->fuel_info) ?></small>
								</div>
							</td>
							<td>
								<div style="font-size:12.5px;">
									<div>Lepas Kunci: <strong>Rp <?= number_format((int) $car->price_self_drive, 0, ',', '.') ?></strong></div>
									<div style="color:#5E5E72;">Supir: <strong>Rp <?= number_format((int) $car->price_with_driver, 0, ',', '.') ?></strong></div>
								</div>
							</td>
							<td>
								<span class="gx-pill <?= $pillClass ?>"><?= e($statusText) ?></span>
							</td>
							<td style="text-align:right;white-space:nowrap;">
								<button type="button" class="gx-btn-sm edit js-edit-car" data-car="<?= $carPayload ?>">Ubah</button>
								<form method="post" action="<?= base_url('panel/armada/delete/' . (int) $car->id) ?>" style="display:inline;" data-confirm="Apakah Anda setuju untuk menghapus unit <?= e($car->name) ?> dari katalog?" data-confirm-type="danger" data-confirm-title="Hapus Unit Mobil" data-confirm-ok="Ya, Hapus">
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
				Menampilkan <strong><?= $fromItem ?>–<?= $toItem ?></strong> dari <strong><?= $totalItems ?></strong> unit (8 per halaman)
			</span>
			<nav class="gx-pagination" aria-label="Pagination Armada">
				<?php if ($currentPage > 1): ?>
					<a href="<?= base_url('panel/armada?page=' . ($currentPage - 1)) ?>" class="gx-page-btn js-nav-link" aria-label="Sebelumnya">
						<i class="fas fa-chevron-left"></i>
					</a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-left"></i></span>
				<?php endif; ?>

				<?php for ($p = 1; $p <= $lastPage; $p++): ?>
					<?php if ($p === $currentPage): ?>
						<span class="gx-page-btn active"><?= $p ?></span>
					<?php else: ?>
						<a href="<?= base_url('panel/armada?page=' . $p) ?>" class="gx-page-btn js-nav-link"><?= $p ?></a>
					<?php endif; ?>
				<?php endfor; ?>

				<?php if ($currentPage < $lastPage): ?>
					<a href="<?= base_url('panel/armada?page=' . ($currentPage + 1)) ?>" class="gx-page-btn js-nav-link" aria-label="Berikutnya">
						<i class="fas fa-chevron-right"></i>
					</a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-right"></i></span>
				<?php endif; ?>
			</nav>
		</div>
	<?php endif; ?>
</div>

<!-- Modal Pop-up Tambah / Ubah Unit Mobil -->
<div class="gx-modal-backdrop" id="armadaModal" style="display:none;" aria-hidden="true">
	<div class="gx-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="armadaModalTitle">
		<div class="gx-modal-header">
			<div>
				<h3 class="gx-modal-title" id="armadaModalTitle">Tambah Unit Mobil</h3>
				<p class="gx-modal-sub">Isi detail armada untuk ditampilkan di katalog landing page.</p>
			</div>
			<button type="button" class="gx-modal-close" id="btnCloseModal" aria-label="Tutup">
				<i class="fas fa-times"></i>
			</button>
		</div>

		<form method="post" action="<?= base_url('panel/armada/save') ?>" enctype="multipart/form-data" id="armadaForm" data-confirm="Apakah Anda setuju untuk menyimpan data unit mobil ini?" data-confirm-title="Simpan Unit Mobil" data-confirm-ok="Ya, Setuju">
			<?= csrf_field() ?>
			<input type="hidden" name="id" id="f_id" value="0">

			<div class="gx-modal-body">
				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_name">Nama Mobil *</label>
						<input type="text" name="name" id="f_name" class="gx-form-control" placeholder="Contoh: Toyota Innova Zenix Hybrid" required>
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_category">Kategori Filter</label>
						<input type="text" name="category" id="f_category" class="gx-form-control" placeholder="MPV Keluarga / SUV Tangguh / City Car Ringkas" value="MPV Keluarga">
					</div>
				</div>

				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_badge">Badge Kartu</label>
						<input type="text" name="badge" id="f_badge" class="gx-form-control" placeholder="MPV Premium / Compact SUV / 100% Listrik (EV)">
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_year">Tahun</label>
						<input type="number" name="year" id="f_year" class="gx-form-control" value="<?= date('Y') ?>" min="1990" max="2035">
					</div>
				</div>

				<div class="gx-form-group">
					<label class="gx-form-label" for="f_subtitle">Subjudul Model</label>
					<input type="text" name="subtitle" id="f_subtitle" class="gx-form-control" placeholder="Contoh: Model Generasi V / VTEC Turbocharged">
				</div>

				<div class="gx-form-row-3">
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_seats">Kapasitas</label>
						<input type="text" name="seats" id="f_seats" class="gx-form-control" placeholder="7 Kursi" value="5 Kursi">
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_transmission">Transmisi</label>
						<input type="text" name="transmission" id="f_transmission" class="gx-form-control" placeholder="Otomatis (e-CVT)" value="Otomatis">
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_fuel_info">BBM / Daya</label>
						<input type="text" name="fuel_info" id="f_fuel_info" class="gx-form-control" placeholder="1:21 km/L" value="1:15 km/L">
					</div>
				</div>

				<div class="gx-form-group">
					<label class="gx-form-label" for="f_features">Highlight Fitur</label>
					<input type="text" name="features" id="f_features" class="gx-form-control" placeholder="Contoh: Double Blower AC Digital · Sunroof">
				</div>

				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_price_self">Harga Lepas Kunci / Hari (Rp)</label>
						<input type="text" name="price_self_drive" id="f_price_self" class="gx-form-control js-money" placeholder="450.000" value="0">
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_price_driver">Harga Dengan Supir / Hari (Rp)</label>
						<input type="text" name="price_with_driver" id="f_price_driver" class="gx-form-control js-money" placeholder="600.000" value="0">
					</div>
				</div>

				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_image_file">Upload Foto Mobil (JPG/PNG/WEBP)</label>
						<input type="file" name="image_file" id="f_image_file" class="gx-form-control" accept=".jpg,.jpeg,.png,.webp" style="padding-top:9px;">
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_image_url">Atau URL Gambar</label>
						<input type="text" name="image_url" id="f_image_url" class="gx-form-control" placeholder="https://... atau uploads/cars/...">
					</div>
				</div>

				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="f_status">Status Unit</label>
						<select name="status" id="f_status" class="gx-form-control">
							<option value="tersedia">Tersedia</option>
							<option value="disewa">Disewakan</option>
							<option value="tidak_tersedia">Tidak Tersedia</option>
							<option value="perawatan">Perawatan</option>
						</select>
					</div>
					<div class="gx-form-group" style="display:flex;flex-direction:column;justify-content:center;gap:8px;padding-top:14px;">
						<label class="gx-check"><input type="checkbox" name="allow_self_drive" id="f_allow_self" value="1" checked> Tersedia Lepas Kunci</label>
						<label class="gx-check"><input type="checkbox" name="allow_with_driver" id="f_allow_driver" value="1" checked> Tersedia Dengan Supir</label>
						<label class="gx-check"><input type="checkbox" name="is_featured" id="f_featured" value="1"> Jadikan Unit Rekomendasi (Hero)</label>
					</div>
				</div>
			</div>

			<div class="gx-modal-footer">
				<button type="button" class="gx-btn-secondary" id="btnCancelModal">Batal</button>
				<button type="submit" class="gx-btn-primary" id="btnSubmitModal" style="width:auto;padding:0 24px;">+ Tambah ke Katalog</button>
			</div>
		</form>
	</div>
</div>

<script>
(function () {
	var modal = document.getElementById('armadaModal');
	var form = document.getElementById('armadaForm');
	var titleEl = document.getElementById('armadaModalTitle');
	var submitBtn = document.getElementById('btnSubmitModal');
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
		document.getElementById('f_id').value = '0';
		document.getElementById('f_category').value = 'MPV Keluarga';
		document.getElementById('f_year').value = '<?= date('Y') ?>';
		document.getElementById('f_seats').value = '5 Kursi';
		document.getElementById('f_transmission').value = 'Otomatis';
		document.getElementById('f_fuel_info').value = '1:15 km/L';
		document.getElementById('f_price_self').value = '0';
		document.getElementById('f_price_driver').value = '0';
		document.getElementById('f_status').value = 'tersedia';
		document.getElementById('f_allow_self').checked = true;
		document.getElementById('f_allow_driver').checked = true;
		document.getElementById('f_featured').checked = false;
		titleEl.textContent = 'Tambah Unit Mobil';
		submitBtn.textContent = '+ Tambah ke Katalog';
		openModal();
	}

	function openForEdit(car) {
		form.reset();
		document.getElementById('f_id').value = car.id || 0;
		document.getElementById('f_name').value = car.name || '';
		document.getElementById('f_category').value = car.category || 'MPV Keluarga';
		document.getElementById('f_badge').value = car.badge || '';
		document.getElementById('f_year').value = car.year || '<?= date('Y') ?>';
		document.getElementById('f_subtitle').value = car.subtitle || '';
		document.getElementById('f_seats').value = car.seats || '5 Kursi';
		document.getElementById('f_transmission').value = car.transmission || 'Otomatis';
		document.getElementById('f_fuel_info').value = car.fuel_info || '1:15 km/L';
		document.getElementById('f_features').value = car.features || '';
		document.getElementById('f_price_self').value = car.price_self_drive || 0;
		document.getElementById('f_price_driver').value = car.price_with_driver || 0;
		document.getElementById('f_image_url').value = car.image_url || '';
		document.getElementById('f_status').value = car.status || 'tersedia';
		document.getElementById('f_allow_self').checked = !!Number(car.allow_self_drive);
		document.getElementById('f_allow_driver').checked = !!Number(car.allow_with_driver);
		document.getElementById('f_featured').checked = !!Number(car.is_featured);
		titleEl.textContent = 'Ubah Unit Mobil';
		submitBtn.textContent = 'Simpan Perubahan';
		openModal();
	}

	var btnAdd = document.getElementById('btnOpenAddModal');
	var btnAddEmpty = document.getElementById('btnOpenAddEmpty');
	var btnClose = document.getElementById('btnCloseModal');
	var btnCancel = document.getElementById('btnCancelModal');

	if (btnAdd) btnAdd.addEventListener('click', resetToCreate);
	if (btnAddEmpty) btnAddEmpty.addEventListener('click', resetToCreate);
	if (btnClose) btnClose.addEventListener('click', closeModal);
	if (btnCancel) btnCancel.addEventListener('click', closeModal);

	modal.addEventListener('click', function (e) {
		if (e.target === modal) closeModal();
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
	});

	document.querySelectorAll('.js-edit-car').forEach(function (btn) {
		btn.addEventListener('click', function () {
			try {
				var data = JSON.parse(btn.getAttribute('data-car') || '{}');
				openForEdit(data);
			} catch (err) {}
		});
	});

	// Auto-open if redirected with ?edit=ID
	var initialEdit = <?= $editCarJson ?>;
	if (initialEdit && initialEdit.id) {
		openForEdit(initialEdit);
	}
})();
</script>
