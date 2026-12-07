<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($title ?? 'Sign In — RentCar') ?></title>
	<link rel="icon" type="image/svg+xml" href="<?= base_url('assets/geex/images/favicon.svg') ?>?v=3">

	<link href="<?= base_url('assets/fillow/icons/font-awesome/css/all.min.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/geex/css/geex.css') ?>?v=<?= @filemtime(FCPATH . 'assets/geex/css/geex.css') ?: time() ?>" rel="stylesheet">
</head>
<body>
	<?php $brandName = $brand_name ?? 'RentCar'; ?>
	<!-- Preloader (Landing Page Brand Logo) -->
	<div id="preloader">
		<div class="rentcar-loader-brand" style="gap:12px;">
			<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#1a56db" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/>
				<circle cx="7" cy="17" r="2"/>
				<path d="M9 17h6"/>
				<circle cx="17" cy="17" r="2"/>
			</svg>
			<span class="rentcar-loader-text"><?= e($brandName) ?></span>
		</div>
	</div>

	<div class="gx-auth-page">
		<div class="gx-auth-card">
			<div class="gx-auth-brand" style="margin-bottom:10px;">
				<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#1a56db" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/>
					<circle cx="7" cy="17" r="2"/>
					<path d="M9 17h6"/>
					<circle cx="17" cy="17" r="2"/>
				</svg>
				<span class="gx-brand-text">
					<strong><?= e($brandName) ?></strong>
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
