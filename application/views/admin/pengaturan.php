<?php
$st = $settings ?? [];
$u  = $auth_user ?? ['name' => 'Admin RentCar', 'email' => 'admin@rentcar.com'];
?>

<?php if (!empty($flash_ok)): ?>
	<div class="gx-alert gx-alert-success"><?= e($flash_ok) ?></div>
<?php endif; ?>
<?php if (!empty($flash_err)): ?>
	<div class="gx-alert gx-alert-danger"><?= e($flash_err) ?></div>
<?php endif; ?>

<div class="gx-two-col">
	<!-- Profil Bisnis RentCar -->
	<div class="gx-card">
		<div class="gx-card-head gx-card-head-bar">
			<div>
				<h2 class="gx-card-title">Profil Bisnis &amp; Landing Page</h2>
				<p class="gx-rail-sub" style="margin:4px 0 0;">Otomatis mengubah nama brand di Panel &amp; Landing Page, nomor WA tujuan booking, serta email bisnis.</p>
			</div>
		</div>

		<form method="post" action="<?= base_url('panel/pengaturan/business') ?>" data-confirm="Apakah Anda setuju untuk menyimpan perubahan profil bisnis RentCar?" data-confirm-title="Simpan Profil Bisnis" data-confirm-ok="Ya, Setuju">
			<?= csrf_field() ?>

			<div class="gx-form-group">
				<label class="gx-form-label" for="s_bname">Nama Usaha</label>
				<input type="text" name="business_name" id="s_bname" class="gx-form-control" value="<?= e($st['business_name'] ?? 'RentCar') ?>" required>
			</div>

			<div class="gx-form-row">
				<div class="gx-form-group">
					<label class="gx-form-label" for="s_wa">Nomor WhatsApp Booking (62...)</label>
					<input type="text" name="whatsapp_number" id="s_wa" class="gx-form-control" value="<?= e($st['whatsapp_number'] ?? '') ?>" placeholder="6281234567890">
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label" for="s_email">Email Bisnis</label>
					<input type="email" name="business_email" id="s_email" class="gx-form-control" value="<?= e($st['business_email'] ?? '') ?>">
				</div>
			</div>

			<div class="gx-form-group">
				<label class="gx-form-label" for="s_hours">Jam Operasional</label>
				<input type="text" name="business_hours" id="s_hours" class="gx-form-control" value="<?= e($st['business_hours'] ?? '') ?>">
			</div>

			<div class="gx-form-group">
				<label class="gx-form-label" for="s_addr">Alamat Kantor / Pool</label>
				<textarea name="business_address" id="s_addr" class="gx-form-control" rows="2" style="height:auto;"><?= e($st['business_address'] ?? '') ?></textarea>
			</div>

			<button type="submit" class="gx-btn-primary">Simpan Profil Bisnis</button>
		</form>
	</div>

	<!-- Pengaturan Akun Administrator -->
	<div class="gx-card">
		<div class="gx-card-head gx-card-head-bar">
			<div>
				<h2 class="gx-card-title">Akun Administrator</h2>
				<p class="gx-rail-sub" style="margin:4px 0 0;">Ubah nama, email login, atau ganti password panel admin.</p>
			</div>
		</div>

		<form method="post" action="<?= base_url('panel/pengaturan/account') ?>" data-confirm="Apakah Anda setuju untuk memperbarui data akun administrator ini?" data-confirm-title="Simpan Akun Admin" data-confirm-ok="Ya, Setuju">
			<?= csrf_field() ?>

			<div class="gx-form-group">
				<label class="gx-form-label" for="a_name">Nama Administrator *</label>
				<input type="text" name="name" id="a_name" class="gx-form-control" value="<?= e($u['name']) ?>" required>
			</div>

			<div class="gx-form-group">
				<label class="gx-form-label" for="a_email">Email Login *</label>
				<input type="email" name="email" id="a_email" class="gx-form-control" value="<?= e($u['email']) ?>" required>
			</div>

			<div class="gx-form-row">
				<div class="gx-form-group">
					<label class="gx-form-label" for="a_old">Password Lama (isi jika ganti password)</label>
					<input type="password" name="old_password" id="a_old" class="gx-form-control" placeholder="••••••••">
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label" for="a_new">Password Baru (min. 6 karakter)</label>
					<input type="password" name="new_password" id="a_new" class="gx-form-control" placeholder="••••••••">
				</div>
			</div>

			<button type="submit" class="gx-btn-primary">Simpan Perubahan Akun</button>
		</form>
	</div>
</div>
