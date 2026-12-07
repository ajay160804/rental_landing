<?php
$pg          = $pagination ?? ['total' => count($customers ?? []), 'per_page' => 8, 'current_page' => 1, 'last_page' => 1, 'from' => 0, 'to' => 0];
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

<div class="gx-card">
	<div class="gx-card-head gx-card-head-bar">
		<div>
			<h2 class="gx-card-title">Daftar Pelanggan (<?= $totalItems ?>)</h2>
			<p class="gx-rail-sub" style="margin:4px 0 0;">Data penyewa, kontak WhatsApp, identitas KTP/SIM, dan status pelanggan.</p>
		</div>
		<button type="button" class="gx-btn-add" id="btnOpenCustModal">
			<i class="fas fa-plus"></i>
			<span>Tambah Pelanggan</span>
		</button>
	</div>

	<?php if (empty($customers)): ?>
		<div class="gx-empty-chart" style="padding:64px 20px;">
			<i class="far fa-user"></i>
			<p style="font-weight:600;color:#262632;margin-bottom:6px;">Belum Ada Data Pelanggan</p>
			<p style="margin-bottom:18px;">Klik tombol <strong>Tambah Pelanggan</strong> untuk mencatat penyewa baru.</p>
			<button type="button" class="gx-btn-add" id="btnOpenCustEmpty">
				<i class="fas fa-plus"></i>
				<span>Tambah Pelanggan</span>
			</button>
		</div>
	<?php else: ?>
		<div class="gx-table-wrap">
			<table class="gx-table">
				<thead>
					<tr>
						<th style="width:44px;">No</th>
						<th>Nama Pelanggan</th>
						<th>Kontak</th>
						<th>No. KTP / SIM</th>
						<th>Alamat</th>
						<th>Status</th>
						<th style="text-align:right;">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($customers as $idx => $cu): ?>
						<?php
							$rowNumber = $fromItem + $idx;
							$cuPayload = htmlspecialchars(json_encode([
								'id'        => (int) $cu->id,
								'name'      => (string) $cu->name,
								'phone'     => (string) $cu->phone,
								'email'     => (string) ($cu->email ?? ''),
								'id_number' => (string) ($cu->id_number ?? ''),
								'address'   => (string) ($cu->address ?? ''),
								'notes'     => (string) ($cu->notes ?? ''),
								'status'    => (string) $cu->status,
							], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
						?>
						<tr>
							<td style="color:#9898AA;font-weight:600;"><?= $rowNumber ?></td>
							<td><strong style="color:#262632;"><?= e($cu->name) ?></strong></td>
							<td>
								<div style="font-size:12.5px;color:#262632;"><?= e($cu->phone) ?></div>
								<?php if (!empty($cu->email)): ?><small style="color:#9898AA;"><?= e($cu->email) ?></small><?php endif; ?>
							</td>
							<td><code><?= e($cu->id_number ?: '-') ?></code></td>
							<td><small style="color:#5E5E72;display:block;max-width:240px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($cu->address ?: '-') ?></small></td>
							<td><span class="gx-pill <?= $cu->status === 'aktif' ? 'teal' : 'coral' ?>"><?= e(ucfirst($cu->status)) ?></span></td>
							<td style="text-align:right;white-space:nowrap;">
								<button type="button" class="gx-btn-sm edit js-edit-cust" data-cust="<?= $cuPayload ?>">Ubah</button>
								<form method="post" action="<?= base_url('panel/pelanggan/delete/' . (int) $cu->id) ?>" style="display:inline;" data-confirm="Apakah Anda setuju untuk menghapus pelanggan <?= e($cu->name) ?>?" data-confirm-type="danger" data-confirm-title="Hapus Pelanggan" data-confirm-ok="Ya, Hapus">
									<?= csrf_field() ?>
									<button type="submit" class="gx-btn-sm delete">Hapus</button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="gx-pagination-bar">
			<span class="gx-pagination-info">Menampilkan <strong><?= $fromItem ?>–<?= $toItem ?></strong> dari <strong><?= $totalItems ?></strong> pelanggan (8 per halaman)</span>
			<nav class="gx-pagination">
				<?php if ($currentPage > 1): ?>
					<a href="<?= base_url('panel/pelanggan?page=' . ($currentPage - 1)) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-left"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-left"></i></span>
				<?php endif; ?>
				<?php for ($p = 1; $p <= $lastPage; $p++): ?>
					<?php if ($p === $currentPage): ?>
						<span class="gx-page-btn active"><?= $p ?></span>
					<?php else: ?>
						<a href="<?= base_url('panel/pelanggan?page=' . $p) ?>" class="gx-page-btn js-nav-link"><?= $p ?></a>
					<?php endif; ?>
				<?php endfor; ?>
				<?php if ($currentPage < $lastPage): ?>
					<a href="<?= base_url('panel/pelanggan?page=' . ($currentPage + 1)) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-right"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-right"></i></span>
				<?php endif; ?>
			</nav>
		</div>
	<?php endif; ?>
</div>

<!-- Modal Tambah / Ubah Pelanggan -->
<div class="gx-modal-backdrop" id="custModal" style="display:none;" aria-hidden="true">
	<div class="gx-modal-dialog" style="max-width:560px;" role="dialog" aria-modal="true" aria-labelledby="custModalTitle">
		<div class="gx-modal-header">
			<div>
				<h3 class="gx-modal-title" id="custModalTitle">Tambah Pelanggan</h3>
				<p class="gx-modal-sub">Isi data identitas dan kontak penyewa.</p>
			</div>
			<button type="button" class="gx-modal-close" id="btnCloseCustModal" aria-label="Tutup"><i class="fas fa-times"></i></button>
		</div>

		<form method="post" action="<?= base_url('panel/pelanggan/save') ?>" id="custForm" data-confirm="Apakah Anda setuju untuk menyimpan data pelanggan ini?" data-confirm-title="Simpan Pelanggan" data-confirm-ok="Ya, Setuju">
			<?= csrf_field() ?>
			<input type="hidden" name="id" id="cu_id" value="0">

			<div class="gx-modal-body">
				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="cu_name">Nama Lengkap *</label>
						<input type="text" name="name" id="cu_name" class="gx-form-control" placeholder="Nama lengkap" required>
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="cu_phone">No. WhatsApp / HP *</label>
						<input type="text" name="phone" id="cu_phone" class="gx-form-control" placeholder="0812xxxxxxxx" required>
					</div>
				</div>

				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="cu_email">Email</label>
						<input type="email" name="email" id="cu_email" class="gx-form-control" placeholder="nama@email.com">
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="cu_idnum">No. KTP / SIM</label>
						<input type="text" name="id_number" id="cu_idnum" class="gx-form-control" placeholder="3214xxxxxxxxxxxx">
					</div>
				</div>

				<div class="gx-form-group">
					<label class="gx-form-label" for="cu_addr">Alamat</label>
					<textarea name="address" id="cu_addr" class="gx-form-control" rows="2" style="height:auto;" placeholder="Alamat domisili"></textarea>
				</div>

				<div class="gx-form-row">
					<div class="gx-form-group" style="margin-bottom:0;">
						<label class="gx-form-label" for="cu_status">Status</label>
						<select name="status" id="cu_status" class="gx-form-control">
							<option value="aktif">Aktif</option>
							<option value="blacklist">Blacklist</option>
						</select>
					</div>
					<div class="gx-form-group" style="margin-bottom:0;">
						<label class="gx-form-label" for="cu_notes">Catatan</label>
						<input type="text" name="notes" id="cu_notes" class="gx-form-control" placeholder="Opsional">
					</div>
				</div>
			</div>

			<div class="gx-modal-footer">
				<button type="button" class="gx-btn-secondary" id="btnCancelCustModal">Batal</button>
				<button type="submit" class="gx-btn-primary" style="width:auto;padding:0 24px;">Simpan Pelanggan</button>
			</div>
		</form>
	</div>
</div>

<script>
(function () {
	var modal = document.getElementById('custModal');
	var form = document.getElementById('custForm');
	var titleEl = document.getElementById('custModalTitle');
	if (!modal || !form) return;

	function openModal() { modal.style.display = 'flex'; modal.classList.add('open'); document.body.style.overflow = 'hidden'; }
	function closeModal() { modal.classList.remove('open'); modal.style.display = 'none'; document.body.style.overflow = ''; }

	function openCreate() {
		form.reset();
		delete form.dataset.confirmed;
		document.getElementById('cu_id').value = '0';
		titleEl.textContent = 'Tambah Pelanggan';
		openModal();
	}

	function openEdit(cu) {
		form.reset();
		delete form.dataset.confirmed;
		document.getElementById('cu_id').value = cu.id || 0;
		document.getElementById('cu_name').value = cu.name || '';
		document.getElementById('cu_phone').value = cu.phone || '';
		document.getElementById('cu_email').value = cu.email || '';
		document.getElementById('cu_idnum').value = cu.id_number || '';
		document.getElementById('cu_addr').value = cu.address || '';
		document.getElementById('cu_status').value = cu.status || 'aktif';
		document.getElementById('cu_notes').value = cu.notes || '';
		titleEl.textContent = 'Ubah Data Pelanggan';
		openModal();
	}

	var b1 = document.getElementById('btnOpenCustModal'), b2 = document.getElementById('btnOpenCustEmpty');
	var bc = document.getElementById('btnCloseCustModal'), bx = document.getElementById('btnCancelCustModal');
	if (b1) b1.addEventListener('click', openCreate);
	if (b2) b2.addEventListener('click', openCreate);
	if (bc) bc.addEventListener('click', closeModal);
	if (bx) bx.addEventListener('click', closeModal);
	modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
	document.querySelectorAll('.js-edit-cust').forEach(function (btn) {
		btn.addEventListener('click', function () { try { openEdit(JSON.parse(btn.getAttribute('data-cust') || '{}')); } catch (err) {} });
	});
})();
</script>
