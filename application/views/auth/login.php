<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($title ?? 'Sign In — RentCar') ?></title>

	<link href="<?= base_url('assets/fillow/icons/font-awesome/css/all.min.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/geex/css/geex.css') ?>" rel="stylesheet">
</head>
<body>
	<!-- Preloader (RentCar + Car Logo only) -->
	<div id="preloader">
		<div class="rentcar-loader-brand">
			<span class="rentcar-loader-icon">
				<svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M5 11L6.5 6.5C6.8 5.6 7.6 5 8.6 5H15.4C16.4 5 17.2 5.6 17.5 6.5L19 11M5 11H19M5 11L3.8 11.6C3.3 11.9 3 12.4 3 13V16.5C3 17.1 3.4 17.5 4 17.5H5.5M19 11L20.2 11.6C20.7 11.9 21 12.4 21 13V16.5C21 17.1 20.6 17.5 20 17.5H18.5M5.5 17.5V19C5.5 19.6 5.9 20 6.5 20H7.5C8.1 20 8.5 19.6 8.5 19V17.5M5.5 17.5H18.5M18.5 17.5V19C18.5 19.6 18.1 20 17.5 20H16.5C15.9 20 15.5 19.6 15.5 19V17.5" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					<circle cx="7" cy="14.2" r="1.1" fill="#FFFFFF"/>
					<circle cx="17" cy="14.2" r="1.1" fill="#FFFFFF"/>
				</svg>
			</span>
			<span class="rentcar-loader-text">RentCar</span>
		</div>
	</div>

	<div class="gx-auth-page">
		<div class="gx-auth-card">
			<div class="gx-auth-brand">
				<span class="gx-brand-mark">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5 11L6.5 6.5C6.8 5.6 7.6 5 8.6 5H15.4C16.4 5 17.2 5.6 17.5 6.5L19 11M5 11H19M5 11L3.8 11.6C3.3 11.9 3 12.4 3 13V16.5C3 17.1 3.4 17.5 4 17.5H5.5M19 11L20.2 11.6C20.7 11.9 21 12.4 21 13V16.5C21 17.1 20.6 17.5 20 17.5H18.5M5.5 17.5V19C5.5 19.6 5.9 20 6.5 20H7.5C8.1 20 8.5 19.6 8.5 19V17.5M5.5 17.5H18.5M18.5 17.5V19C18.5 19.6 18.1 20 17.5 20H16.5C15.9 20 15.5 19.6 15.5 19V17.5" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
						<circle cx="7" cy="14.2" r="1.1" fill="#FFFFFF"/>
						<circle cx="17" cy="14.2" r="1.1" fill="#FFFFFF"/>
					</svg>
				</span>
				<span class="gx-brand-text">
					<strong>RentCar</strong>
					<span>Modern Admin Dashboard</span>
				</span>
			</div>
			<p class="gx-auth-sub">Masuk ke akun admin untuk melanjutkan</p>

			<?php if (!empty($error)): ?>
				<div class="gx-alert gx-alert-danger"><?= e($error) ?></div>
			<?php endif; ?>

			<?php if (!empty($flash_ok)): ?>
				<div class="gx-alert gx-alert-success"><?= e($flash_ok) ?></div>
			<?php endif; ?>

			<form method="post" action="<?= base_url('login') ?>">
				<?= csrf_field() ?>
				<div class="gx-form-group">
					<label class="gx-form-label" for="email">Email</label>
					<input
						type="email"
						name="email"
						id="email"
						class="gx-form-control"
						placeholder="admin@rentcar.com"
						value="<?= e($old_email ?? '') ?>"
						required
						autofocus
					>
				</div>
				<div class="gx-form-group">
					<label class="gx-form-label" for="password">Password</label>
					<input
						type="password"
						name="password"
						id="password"
						class="gx-form-control"
						placeholder="Masukkan password"
						style="padding-right:40px;"
						required
					>
					<button type="button" class="gx-pass-toggle" id="togglePass" aria-label="Toggle Password">
						<i class="far fa-eye"></i>
					</button>
				</div>
				<button type="submit" class="gx-btn-primary" style="margin-top:6px;">Sign In</button>
			</form>
		</div>
	</div>

	<script>
		(function () {
			var preloader = document.getElementById('preloader');
			window.addEventListener('load', function () {
				setTimeout(function () {
					if (preloader) preloader.classList.add('hidden');
				}, 300);
			});

			var toggle = document.getElementById('togglePass');
			var input = document.getElementById('password');
			if (toggle && input) {
				toggle.addEventListener('click', function () {
					var isPwd = input.type === 'password';
					input.type = isPwd ? 'text' : 'password';
					toggle.innerHTML = isPwd ? '<i class="far fa-eye-slash"></i>' : '<i class="far fa-eye"></i>';
				});
			}
		})();
	</script>
</body>
</html>
