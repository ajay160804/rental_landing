<?php
$pg          = $pagination ?? ['total' => count($orders ?? []), 'per_page' => 8, 'current_page' => 1, 'last_page' => 1, 'from' => 0, 'to' => 0];
$currentPage = (int) ($pg['current_page'] ?? 1);
$lastPage    = (int) ($pg['last_page'] ?? 1);
$totalItems  = (int) ($pg['total'] ?? 0);
$fromItem    = (int) ($pg['from'] ?? 0);
$toItem      = (int) ($pg['to'] ?? 0);
$curStatus   = $filter_status ?? 'all';
$statusLabels = [
	'all'          => 'Semua',
	'menunggu'     => 'Menunggu',
	'dikonfirmasi' => 'Dikonfirmasi',
	'disewa'       => 'Disewa',
	'selesai'      => 'Selesai',
	'dibatalkan'   => 'Dibatalkan',
];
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
			<h2 class="gx-card-title">Daftar Pesanan Rental (<?= $totalItems ?>)</h2>
			<p class="gx-rail-sub" style="margin:4px 0 0;">Pantau booking masuk, ubah status sewa, dan kirim konfirmasi WhatsApp.</p>
		</div>
		<button type="button" class="gx-btn-add" id="btnOpenOrderModal">
			<i class="fas fa-plus"></i>
			<span>Tambah Pesanan</span>
		</button>
	</div>

	<div class="gx-filter-pills">
		<?php foreach ($statusLabels as $key => $label): ?>
			<a href="<?= base_url('panel/pesanan' . ($key !== 'all' ? '?status=' . $key : '')) ?>" class="gx-filter-pill js-nav-link <?= $curStatus === $key ? 'active' : '' ?>">
				<?= e($label) ?>
			</a>
		<?php endforeach; ?>
	</div>

	<?php if (empty($orders)): ?>
		<div class="gx-empty-chart" style="padding:64px 20px;">
			<i class="far fa-clipboard"></i>
			<p style="font-weight:600;color:#262632;margin-bottom:6px;">Belum Ada Pesanan Rental</p>
			<p style="margin-bottom:18px;">Klik tombol <strong>Tambah Pesanan</strong> untuk mencatat booking baru.</p>
			<button type="button" class="gx-btn-add" id="btnOpenOrderEmpty">
				<i class="fas fa-plus"></i>
				<span>Tambah Pesanan</span>
			</button>
		</div>
	<?php else: ?>
		<div class="gx-table-wrap">
			<table class="gx-table">
				<thead>
					<tr>
						<th style="width:44px;">No</th>
						<th>Kode &amp; Penyewa</th>
						<th>Armada &amp; Layanan</th>
						<th>Jadwal Sewa</th>
						<th>Total Biaya</th>
						<th>Status</th>
						<th style="text-align:right;">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($orders as $idx => $ord): ?>
						<?php
							$rowNumber = $fromItem + $idx;
							$pill = $ord->status === 'selesai' ? 'teal' : ($ord->status === 'dibatalkan' ? 'coral' : ($ord->status === 'disewa' ? 'purple' : 'amber'));
							$waPhone = preg_replace('/[^0-9]/', '', (string) $ord->customer_phone);
							if (strpos($waPhone, '0') === 0) {
								$waPhone = '62' . substr($waPhone, 1);
							}
							$ordPayload = htmlspecialchars(json_encode([
								'id'                 => (int) $ord->id,
								'booking_code'       => (string) $ord->booking_code,
								'customer_id'        => (int) ($ord->customer_id ?? 0),
								'customer_name'      => (string) $ord->customer_name,
								'customer_phone'     => (string) $ord->customer_phone,
								'car_id'             => (int) ($ord->car_id ?? 0),
								'car_name'           => (string) $ord->car_name,
								'service_type'       => (string) $ord->service_type,
								'pickup_location'    => (string) ($ord->pickup_location ?? ''),
								'start_date'         => (string) $ord->start_date,
								'end_date'           => (string) $ord->end_date,
								'actual_return_date' => (string) ($ord->actual_return_date ?? ''),
								'fuel_level'         => (string) ($ord->fuel_level ?? 'Full (100%)'),
								'return_condition'   => (string) ($ord->return_condition ?? 'aman'),
								'total_price'        => (int) $ord->total_price,
								'late_fee'           => (int) ($ord->late_fee ?? 0),
								'fuel_fee'           => (int) ($ord->fuel_fee ?? 0),
								'damage_fee'         => (int) ($ord->damage_fee ?? 0),
								'deposit_amount'     => (int) ($ord->deposit_amount ?? 0),
								'final_total'        => (int) ($ord->final_total ?? 0),
								'status'             => (string) $ord->status,
								'notes'              => (string) ($ord->notes ?? ''),
								'damage_notes'       => (string) ($ord->damage_notes ?? ''),
								'damage_photo'       => !empty($ord->damage_photo) ? base_url(ltrim((string) $ord->damage_photo, '/')) : '',
							], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
							$displayTotal = ((int) ($ord->final_total ?? 0)) > 0 ? (int) $ord->final_total : (int) $ord->total_price;
							$extraFees    = (int) ($ord->late_fee ?? 0) + (int) ($ord->fuel_fee ?? 0) + (int) ($ord->damage_fee ?? 0);
							$waMsg = !empty($ord->returned_at)
								? 'Halo ' . $ord->customer_name . ', bukti pengembalian ' . $ord->booking_code . ' (' . $ord->car_name . '). Kondisi: ' . strtoupper((string) $ord->return_condition) . ', BBM: ' . ($ord->fuel_level ?: '-') . ', Total Akhir: Rp ' . number_format($displayTotal, 0, ',', '.') . '.'
								: 'Halo ' . $ord->customer_name . ', konfirmasi pesanan (' . $ord->booking_code . ') untuk unit ' . $ord->car_name . '.';
						?>
						<tr>
							<td style="color:#9898AA;font-weight:600;"><?= $rowNumber ?></td>
							<td>
								<small style="display:block;font-weight:700;color:#1A56DB;"><?= e($ord->booking_code) ?></small>
								<strong style="display:block;color:#262632;"><?= e($ord->customer_name) ?></strong>
								<small style="color:#9898AA;"><?= e($ord->customer_phone) ?></small>
							</td>
							<td>
								<strong style="display:block;color:#262632;"><?= e($ord->car_name) ?></strong>
								<span class="gx-pill <?= $ord->service_type === 'dengan_supir' ? 'amber' : 'teal' ?>" style="margin-top:4px;">
									<?= $ord->service_type === 'dengan_supir' ? 'Dengan Supir' : 'Lepas Kunci' ?>
								</span>
							</td>
							<td>
								<div style="font-size:12.5px;color:#262632;"><?= e($ord->start_date) ?> &rarr; <?= e($ord->end_date) ?></div>
								<small style="color:#9898AA;"><?= (int) $ord->duration_days ?> hari<?= !empty($ord->pickup_location) ? ' &bull; ' . e($ord->pickup_location) : '' ?></small>
								<?php if (!empty($ord->returned_at)): ?>
									<div style="margin-top:4px;font-size:11px;color:#64748B;">
										Kembali: <strong><?= e($ord->actual_return_date) ?></strong> &bull; BBM: <strong><?= e($ord->fuel_level) ?></strong>
									</div>
								<?php endif; ?>
							</td>
							<td>
								<strong>Rp <?= number_format($displayTotal, 0, ',', '.') ?></strong>
								<?php if ($extraFees > 0): ?>
									<small style="display:block;color:#F05C6B;">+Denda/Klaim Rp <?= number_format($extraFees, 0, ',', '.') ?></small>
								<?php endif; ?>
							</td>
							<td>
								<span class="gx-pill <?= $pill ?>"><?= e(ucfirst($ord->status)) ?></span>
								<?php if (!empty($ord->return_condition)): ?>
									<?php
										$cPill = $ord->return_condition === 'aman' ? 'teal' : ($ord->return_condition === 'rusak_ringan' ? 'amber' : 'coral');
										$cText = $ord->return_condition === 'aman' ? 'Aman' : ($ord->return_condition === 'rusak_ringan' ? 'Rusak Ringan' : 'Kecelakaan');
									?>
									<div style="margin-top:4px;"><span class="gx-pill <?= $cPill ?>"><?= $cText ?></span></div>
								<?php endif; ?>
							</td>
							<td style="text-align:right;white-space:nowrap;">
								<?php if ($ord->status === 'disewa' || $ord->status === 'dikonfirmasi'): ?>
									<button type="button" class="gx-btn-sm js-open-return" data-order="<?= $ordPayload ?>" style="background:#E3F6F2;color:#00A389;margin-right:4px;">Pengembalian</button>
								<?php elseif (!empty($ord->returned_at)): ?>
									<button type="button" class="gx-btn-sm js-open-return" data-order="<?= $ordPayload ?>" style="background:#F4F7FB;color:#334155;margin-right:4px;">Cek Kembali</button>
								<?php endif; ?>
								<?php if ($waPhone !== ''): ?>
									<a href="https://wa.me/<?= e($waPhone) ?>?text=<?= urlencode($waMsg) ?>" target="_blank" rel="noopener" class="gx-btn-sm" style="background:#E3F6F2;color:#00A389;margin-right:4px;" title="Kirim via WhatsApp"><i class="fab fa-whatsapp"></i></a>
								<?php endif; ?>
								<button type="button" class="gx-btn-sm edit js-edit-order" data-order="<?= $ordPayload ?>">Ubah</button>
								<form method="post" action="<?= base_url('panel/pesanan/delete/' . (int) $ord->id) ?>" style="display:inline;" data-confirm="Apakah Anda setuju untuk menghapus pesanan <?= e($ord->booking_code) ?>?" data-confirm-type="danger" data-confirm-title="Hapus Pesanan" data-confirm-ok="Ya, Hapus">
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
			<span class="gx-pagination-info">Menampilkan <strong><?= $fromItem ?>–<?= $toItem ?></strong> dari <strong><?= $totalItems ?></strong> pesanan (8 per halaman)</span>
			<nav class="gx-pagination">
				<?php $qs = $curStatus !== 'all' ? '&status=' . urlencode($curStatus) : ''; ?>
				<?php if ($currentPage > 1): ?>
					<a href="<?= base_url('panel/pesanan?page=' . ($currentPage - 1) . $qs) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-left"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-left"></i></span>
				<?php endif; ?>
				<?php for ($p = 1; $p <= $lastPage; $p++): ?>
					<?php if ($p === $currentPage): ?>
						<span class="gx-page-btn active"><?= $p ?></span>
					<?php else: ?>
						<a href="<?= base_url('panel/pesanan?page=' . $p . $qs) ?>" class="gx-page-btn js-nav-link"><?= $p ?></a>
					<?php endif; ?>
				<?php endfor; ?>
				<?php if ($currentPage < $lastPage): ?>
					<a href="<?= base_url('panel/pesanan?page=' . ($currentPage + 1) . $qs) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-right"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-right"></i></span>
				<?php endif; ?>
			</nav>
		</div>
	<?php endif; ?>
</div>

<!-- Modal Tambah / Ubah Pesanan -->
<div class="gx-modal-backdrop" id="orderModal" style="display:none;" aria-hidden="true">
	<div class="gx-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
		<div class="gx-modal-header">
			<div>
				<h3 class="gx-modal-title" id="orderModalTitle">Tambah Pesanan Rental</h3>
				<p class="gx-modal-sub">Catat detail penyewa, armada, jadwal sewa, dan total biaya.</p>
			</div>
			<button type="button" class="gx-modal-close" id="btnCloseOrderModal" aria-label="Tutup"><i class="fas fa-times"></i></button>
		</div>

		<form method="post" action="<?= base_url('panel/pesanan/save') ?>" id="orderForm" data-confirm="Apakah Anda setuju untuk menyimpan data pesanan rental ini?" data-confirm-title="Simpan Pesanan" data-confirm-ok="Ya, Setuju">
			<?= csrf_field() ?>
			<input type="hidden" name="id" id="o_id" value="0">

			<div class="gx-modal-body">
				<?php if (!empty($customers)): ?>
					<div class="gx-form-group">
						<label class="gx-form-label" for="o_customer_id">Pilih Pelanggan Terdaftar (Opsional)</label>
						<select name="customer_id" id="o_customer_id" class="gx-form-control">
							<option value="0">— Input manual di bawah —</option>
							<?php foreach ($customers as $cu): ?>
								<option value="<?= (int) $cu->id ?>" data-name="<?= e($cu->name) ?>" data-phone="<?= e($cu->phone) ?>"><?= e($cu->name) ?> (<?= e($cu->phone) ?>)</option>
							<?php endforeach; ?>
						</select>
					</div>
				<?php endif; ?>

				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="o_customer_name">Nama Penyewa *</label>
						<input type="text" name="customer_name" id="o_customer_name" class="gx-form-control" placeholder="Nama lengkap penyewa" required>
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="o_customer_phone">No. WhatsApp / HP *</label>
						<input type="text" name="customer_phone" id="o_customer_phone" class="gx-form-control" placeholder="0812xxxxxxxx" required>
					</div>
				</div>

				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="o_car_id">Pilih Armada dari Katalog</label>
						<select name="car_id" id="o_car_id" class="gx-form-control">
							<option value="0">— Atau ketik nama mobil —</option>
							<?php foreach ($cars as $car): ?>
								<option value="<?= (int) $car->id ?>" data-name="<?= e($car->name) ?>" data-self="<?= (int) $car->price_self_drive ?>" data-driver="<?= (int) $car->price_with_driver ?>"><?= e($car->name) ?> (Rp <?= number_format((int) $car->price_self_drive, 0, ',', '.') ?>/hr)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="o_car_name">Nama Unit Mobil *</label>
						<input type="text" name="car_name" id="o_car_name" class="gx-form-control" placeholder="Contoh: Toyota Innova Zenix" required>
					</div>
				</div>

				<div class="gx-form-row-3">
					<div class="gx-form-group">
						<label class="gx-form-label" for="o_service">Layanan</label>
						<select name="service_type" id="o_service" class="gx-form-control">
							<option value="lepas_kunci">Lepas Kunci</option>
							<option value="dengan_supir">Dengan Supir</option>
						</select>
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="o_start">Mulai Sewa *</label>
						<input type="date" name="start_date" id="o_start" class="gx-form-control" value="<?= date('Y-m-d') ?>" required>
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="o_end">Selesai Sewa *</label>
						<input type="date" name="end_date" id="o_end" class="gx-form-control" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
					</div>
				</div>

				<div class="gx-form-row-3">
					<div class="gx-form-group">
						<label class="gx-form-label" for="o_pickup">Lokasi Penjemputan</label>
						<input type="text" name="pickup_location" id="o_pickup" class="gx-form-control" placeholder="Stasiun / Alamat">
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="o_total">Total Biaya (Rp) *</label>
						<input type="text" name="total_price" id="o_total" class="gx-form-control js-money" value="0" required>
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="o_status">Status</label>
						<select name="status" id="o_status" class="gx-form-control">
							<option value="menunggu">Menunggu</option>
							<option value="dikonfirmasi">Dikonfirmasi</option>
							<option value="disewa">Disewa</option>
							<option value="selesai">Selesai</option>
							<option value="dibatalkan">Dibatalkan</option>
						</select>
					</div>
				</div>

				<div class="gx-form-group" style="margin-bottom:0;">
					<label class="gx-form-label" for="o_notes">Catatan</label>
					<textarea name="notes" id="o_notes" class="gx-form-control" rows="2" style="height:auto;" placeholder="Catatan tambahan (opsional)"></textarea>
				</div>
			</div>

			<div class="gx-modal-footer">
				<button type="button" class="gx-btn-secondary" id="btnCancelOrderModal">Batal</button>
				<button type="submit" class="gx-btn-primary" id="btnSubmitOrderModal" style="width:auto;padding:0 24px;">Simpan Pesanan</button>
			</div>
		</form>
	</div>
</div>

<!-- Modal Proses Pengembalian & Cek Kondisi / BBM -->
<div class="gx-modal-backdrop" id="returnModal" style="display:none;" aria-hidden="true">
	<div class="gx-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="returnModalTitle">
		<div class="gx-modal-header">
			<div>
				<h3 class="gx-modal-title" id="returnModalTitle">Proses Pengembalian Unit</h3>
				<p class="gx-modal-sub" id="returnModalSub">Cek BBM, kondisi unit, serta denda keterlambatan atau kerusakan.</p>
			</div>
			<button type="button" class="gx-modal-close" id="btnCloseReturnModal" aria-label="Tutup"><i class="fas fa-times"></i></button>
		</div>

		<form method="post" action="<?= base_url('panel/pesanan/return') ?>" enctype="multipart/form-data" id="returnForm" data-confirm="Apakah Anda setuju untuk menyelesaikan pengembalian unit ini? Status pesanan dan armada akan otomatis diperbarui." data-confirm-title="Konfirmasi Pengembalian" data-confirm-ok="Ya, Selesaikan">
			<?= csrf_field() ?>
			<input type="hidden" name="order_id" id="r_order_id" value="0">

			<div class="gx-modal-body">
				<div style="background:#F4F7FB;border:1px solid #E2E8F0;border-radius:12px;padding:12px 14px;margin-bottom:16px;font-size:12.5px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;">
					<div>
						<strong id="r_summary_car" style="color:#0F172A;">-</strong>
						<div id="r_summary_cust" style="color:#64748B;">-</div>
					</div>
					<div style="text-align:right;">
						<span style="color:#64748B;display:block;">Harga Sewa Awal</span>
						<strong id="r_summary_base" style="color:#1A56DB;">Rp 0</strong>
					</div>
				</div>

				<div class="gx-form-row-3">
					<div class="gx-form-group">
						<label class="gx-form-label" for="r_actual_date">Tanggal Kembali *</label>
						<input type="date" name="actual_return_date" id="r_actual_date" class="gx-form-control" value="<?= date('Y-m-d') ?>" required>
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="r_fuel">Level BBM Kembali</label>
						<select name="fuel_level" id="r_fuel" class="gx-form-control">
							<option value="Full (100%)">Full (100%)</option>
							<option value="3/4 (75%)">3/4 (75%)</option>
							<option value="1/2 (50%)">1/2 (50%)</option>
							<option value="1/4 (25%)">1/4 (25%)</option>
							<option value="Kosong (< 25%)">Kosong (&lt; 25%)</option>
						</select>
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="r_condition">Kondisi Unit *</label>
						<select name="return_condition" id="r_condition" class="gx-form-control">
							<option value="aman">Aman / Normal</option>
							<option value="rusak_ringan">Kerusakan Ringan</option>
							<option value="kecelakaan">Kecelakaan / Berat</option>
						</select>
					</div>
				</div>

				<!-- Bagian Kerusakan / Kecelakaan (tampil otomatis jika bukan Aman) -->
				<div id="r_damage_box" style="display:none;background:#FEF2F2;border:1px solid #FECACA;border-radius:12px;padding:14px;margin-bottom:16px;">
					<div class="gx-form-group">
						<label class="gx-form-label" for="r_damage_notes">Deskripsi Kerusakan / Kronologi Kecelakaan</label>
						<textarea name="damage_notes" id="r_damage_notes" class="gx-form-control" rows="2" style="height:auto;" placeholder="Contoh: Bumper depan baret, spion kanan retak..."></textarea>
					</div>
					<div class="gx-form-row">
						<div class="gx-form-group" style="margin-bottom:8px;">
							<label class="gx-form-label" for="r_damage_photo">Upload Foto Bukti (JPG/PNG/WEBP)</label>
							<input type="file" name="damage_photo_file" id="r_damage_photo" class="gx-form-control" accept=".jpg,.jpeg,.png,.webp" style="padding-top:9px;">
							<div id="r_photo_preview" style="margin-top:6px;font-size:12px;"></div>
						</div>
						<div class="gx-form-group" style="margin-bottom:8px;">
							<label class="gx-form-label" for="r_next_car_status">Status Mobil Setelah Kembali</label>
							<select name="next_car_status" id="r_next_car_status" class="gx-form-control">
								<option value="perawatan">Perawatan (Tidak bisa disewa dulu)</option>
								<option value="tersedia">Tetap Tersedia</option>
							</select>
						</div>
					</div>
					<label class="gx-check" style="color:#991B1B;font-weight:600;">
						<input type="checkbox" name="blacklist_customer" id="r_blacklist" value="1">
						Tandai penyewa sebagai Blacklist di menu Pelanggan
					</label>
				</div>

				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="r_late_fee">Denda Keterlambatan (Rp)</label>
						<input type="text" name="late_fee" id="r_late_fee" class="gx-form-control js-ret-fee js-money" value="0">
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="r_fuel_fee">Biaya Selisih BBM (Rp)</label>
						<input type="text" name="fuel_fee" id="r_fuel_fee" class="gx-form-control js-ret-fee js-money" value="0">
					</div>
				</div>

				<div class="gx-form-row">
					<div class="gx-form-group">
						<label class="gx-form-label" for="r_damage_fee">Biaya Kerusakan / Klaim (Rp)</label>
						<input type="text" name="damage_fee" id="r_damage_fee" class="gx-form-control js-ret-fee js-money" value="0">
					</div>
					<div class="gx-form-group">
						<label class="gx-form-label" for="r_deposit">Potongan Deposit / Jaminan (Rp)</label>
						<input type="text" name="deposit_amount" id="r_deposit" class="gx-form-control js-ret-fee js-money" value="0">
					</div>
				</div>

				<div style="background:#EBF3FF;border-radius:12px;padding:12px 16px;display:flex;justify-content:space-between;align-items:center;">
					<span style="font-size:13px;font-weight:600;color:#0F172A;">Total Tagihan Akhir</span>
					<strong id="r_final_total" style="font-size:18px;color:#1A56DB;">Rp 0</strong>
				</div>
			</div>

			<div class="gx-modal-footer">
				<button type="button" class="gx-btn-secondary" id="btnCancelReturnModal">Batal</button>
				<button type="submit" class="gx-btn-primary" style="width:auto;padding:0 24px;">Selesaikan Pengembalian</button>
			</div>
		</form>
	</div>
</div>

<script>
(function () {
	var modal = document.getElementById('orderModal');
	var form = document.getElementById('orderForm');
	var titleEl = document.getElementById('orderModalTitle');
	var custSel = document.getElementById('o_customer_id');
	var carSel = document.getElementById('o_car_id');
	var svcSel = document.getElementById('o_service');
	var startIn = document.getElementById('o_start');
	var endIn = document.getElementById('o_end');
	var totalIn = document.getElementById('o_total');
	if (!modal || !form) return;

	function openModal() { modal.style.display = 'flex'; modal.classList.add('open'); document.body.style.overflow = 'hidden'; }
	function closeModal() { modal.classList.remove('open'); modal.style.display = 'none'; document.body.style.overflow = ''; }

	function recalcTotal() {
		if (!carSel) return;
		var opt = carSel.options[carSel.selectedIndex];
		if (!opt || !Number(opt.value)) return;
		var rate = svcSel.value === 'dengan_supir' ? Number(opt.dataset.driver || 0) : Number(opt.dataset.self || 0);
		var d1 = new Date(startIn.value), d2 = new Date(endIn.value);
		var days = (!isNaN(d1) && !isNaN(d2) && d2 >= d1) ? Math.max(1, Math.round((d2 - d1) / 86400000)) : 1;
		totalIn.value = rate * days;
	}

	if (custSel) {
		custSel.addEventListener('change', function () {
			var opt = custSel.options[custSel.selectedIndex];
			if (opt && Number(opt.value)) {
				document.getElementById('o_customer_name').value = opt.dataset.name || '';
				document.getElementById('o_customer_phone').value = opt.dataset.phone || '';
			}
		});
	}
	if (carSel) {
		carSel.addEventListener('change', function () {
			var opt = carSel.options[carSel.selectedIndex];
			if (opt && Number(opt.value)) {
				document.getElementById('o_car_name').value = opt.dataset.name || '';
				recalcTotal();
			}
		});
	}
	[svcSel, startIn, endIn].forEach(function (el) { if (el) el.addEventListener('change', recalcTotal); });

	function openCreate() {
		form.reset();
		delete form.dataset.confirmed;
		document.getElementById('o_id').value = '0';
		titleEl.textContent = 'Tambah Pesanan Rental';
		openModal();
	}

	function openEdit(ord) {
		form.reset();
		delete form.dataset.confirmed;
		document.getElementById('o_id').value = ord.id || 0;
		if (custSel) custSel.value = ord.customer_id || 0;
		document.getElementById('o_customer_name').value = ord.customer_name || '';
		document.getElementById('o_customer_phone').value = ord.customer_phone || '';
		if (carSel) carSel.value = ord.car_id || 0;
		document.getElementById('o_car_name').value = ord.car_name || '';
		svcSel.value = ord.service_type || 'lepas_kunci';
		document.getElementById('o_pickup').value = ord.pickup_location || '';
		startIn.value = ord.start_date || '';
		endIn.value = ord.end_date || '';
		totalIn.value = ord.total_price || 0;
		document.getElementById('o_status').value = ord.status || 'menunggu';
		document.getElementById('o_notes').value = ord.notes || '';
		titleEl.textContent = 'Ubah Pesanan ' + (ord.booking_code || '');
		openModal();
	}

	var b1 = document.getElementById('btnOpenOrderModal'), b2 = document.getElementById('btnOpenOrderEmpty');
	var bc = document.getElementById('btnCloseOrderModal'), bx = document.getElementById('btnCancelOrderModal');
	if (b1) b1.addEventListener('click', openCreate);
	if (b2) b2.addEventListener('click', openCreate);
	if (bc) bc.addEventListener('click', closeModal);
	if (bx) bx.addEventListener('click', closeModal);
	modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
	document.querySelectorAll('.js-edit-order').forEach(function (btn) {
		btn.addEventListener('click', function () { try { openEdit(JSON.parse(btn.getAttribute('data-order') || '{}')); } catch (err) {} });
	});

	// Modal Pengembalian Unit
	var retModal  = document.getElementById('returnModal');
	var retForm   = document.getElementById('returnForm');
	var condSel   = document.getElementById('r_condition');
	var dmgBox    = document.getElementById('r_damage_box');
	var nextCar   = document.getElementById('r_next_car_status');
	var basePrice = 0;

	function fmtRp(n) {
		return 'Rp ' + Math.max(0, Number(n) || 0).toLocaleString('id-ID');
	}

	function syncDamageUI() {
		var c = condSel.value;
		dmgBox.style.display = (c === 'aman') ? 'none' : 'block';
		if (c === 'kecelakaan') {
			nextCar.value = 'perawatan';
		}
	}

	function recalcReturnTotal() {
		var late = Number(document.getElementById('r_late_fee').value || 0);
		var fuel = Number(document.getElementById('r_fuel_fee').value || 0);
		var dmg  = Number(document.getElementById('r_damage_fee').value || 0);
		var dep  = Number(document.getElementById('r_deposit').value || 0);
		document.getElementById('r_final_total').textContent = fmtRp(basePrice + late + fuel + dmg - dep);
	}

	function openReturnModal(ord) {
		retForm.reset();
		delete retForm.dataset.confirmed;
		basePrice = Number(ord.total_price || 0);
		document.getElementById('r_order_id').value = ord.id || 0;
		document.getElementById('r_summary_car').textContent = (ord.booking_code || '') + ' — ' + (ord.car_name || '');
		document.getElementById('r_summary_cust').textContent = (ord.customer_name || '') + ' (' + (ord.start_date || '') + ' → ' + (ord.end_date || '') + ')';
		document.getElementById('r_summary_base').textContent = fmtRp(basePrice);
		document.getElementById('r_actual_date').value = ord.actual_return_date || '<?= date('Y-m-d') ?>';
		document.getElementById('r_fuel').value = ord.fuel_level || 'Full (100%)';
		condSel.value = ord.return_condition || 'aman';
		document.getElementById('r_damage_notes').value = ord.damage_notes || '';
		document.getElementById('r_late_fee').value = ord.late_fee || 0;
		document.getElementById('r_fuel_fee').value = ord.fuel_fee || 0;
		document.getElementById('r_damage_fee').value = ord.damage_fee || 0;
		document.getElementById('r_deposit').value = ord.deposit_amount || 0;
		var prev = document.getElementById('r_photo_preview');
		prev.innerHTML = ord.damage_photo ? '<a href="' + ord.damage_photo + '" target="_blank" rel="noopener">Lihat foto bukti tersimpan</a>' : '';
		syncDamageUI();
		recalcReturnTotal();
		retModal.style.display = 'flex';
		retModal.classList.add('open');
		document.body.style.overflow = 'hidden';
	}

	function closeReturnModal() {
		retModal.classList.remove('open');
		retModal.style.display = 'none';
		document.body.style.overflow = '';
	}

	if (condSel) condSel.addEventListener('change', syncDamageUI);
	document.querySelectorAll('.js-ret-fee').forEach(function (el) { el.addEventListener('input', recalcReturnTotal); });
	document.querySelectorAll('.js-open-return').forEach(function (btn) {
		btn.addEventListener('click', function () { try { openReturnModal(JSON.parse(btn.getAttribute('data-order') || '{}')); } catch (err) {} });
	});
	var rbc = document.getElementById('btnCloseReturnModal'), rbx = document.getElementById('btnCancelReturnModal');
	if (rbc) rbc.addEventListener('click', closeReturnModal);
	if (rbx) rbx.addEventListener('click', closeReturnModal);
	if (retModal) retModal.addEventListener('click', function (e) { if (e.target === retModal) closeReturnModal(); });
})();
</script>
