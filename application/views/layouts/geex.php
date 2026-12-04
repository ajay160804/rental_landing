<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($title ?? 'RentCar — Modern Admin Dashboard') ?></title>

	<link href="<?= base_url('assets/fillow/icons/font-awesome/css/all.min.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/geex/css/geex.css') ?>" rel="stylesheet">
</head>
<body>
	<?php
		$userName   = $auth_user['name'] ?? 'Admin RentCar';
		$userEmail  = $auth_user['email'] ?? 'admin@rentcar.com';
		$initials   = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $userName) ?: 'AR', 0, 2));
		$activeMenu = $active_menu ?? 'dashboard';
		$pageTitle  = $page_title ?? 'Dashboard';
		$pageSub    = $section_subtitle ?? 'Welcome to RentCar Modern Admin Dashboard';
	?>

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

	<!-- Menu Transition Overlay (RentCar + Car Logo only) -->
	<div id="rentcar-nav-loader" aria-hidden="true">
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

	<div class="gx-sidebar-backdrop" id="sidebarBackdrop"></div>

	<div class="gx-shell">
		<!-- Geex Floating White Sidebar -->
		<aside class="gx-sidebar" aria-label="Sidebar Navigation">
			<a href="<?= base_url('dashboard') ?>" class="gx-brand js-nav-link">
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
			</a>

			<ul class="gx-nav">
				<li class="gx-nav-item">
					<a href="<?= base_url('dashboard') ?>" class="gx-nav-link js-nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
						<i class="fas fa-home"></i>
						<span>Dashboard</span>
					</a>
				</li>
				<li class="gx-nav-item">
					<a href="<?= base_url('panel/armada') ?>" class="gx-nav-link js-nav-link <?= $activeMenu === 'armada' ? 'active' : '' ?>">
						<i class="fas fa-car"></i>
						<span>Armada Mobil</span>
					</a>
				</li>
				<li class="gx-nav-item">
					<a href="<?= base_url('panel/paket') ?>" class="gx-nav-link js-nav-link <?= $activeMenu === 'paket' ? 'active' : '' ?>">
						<i class="fas fa-tags"></i>
						<span>Paket Hemat</span>
					</a>
				</li>
				<li class="gx-nav-item">
					<a href="<?= base_url('panel/layanan') ?>" class="gx-nav-link js-nav-link <?= $activeMenu === 'layanan' ? 'active' : '' ?>">
						<i class="fas fa-sliders-h"></i>
						<span>Layanan &amp; Lokasi</span>
					</a>
				</li>
				<li class="gx-nav-item">
					<a href="<?= base_url('panel/pesanan') ?>" class="gx-nav-link js-nav-link <?= $activeMenu === 'pesanan' ? 'active' : '' ?>">
						<i class="far fa-clipboard"></i>
						<span>Pesanan Rental</span>
					</a>
				</li>
				<li class="gx-nav-item">
					<a href="<?= base_url('panel/pelanggan') ?>" class="gx-nav-link js-nav-link <?= $activeMenu === 'pelanggan' ? 'active' : '' ?>">
						<i class="far fa-user"></i>
						<span>Pelanggan</span>
					</a>
				</li>
				<li class="gx-nav-item">
					<a href="<?= base_url('panel/laporan') ?>" class="gx-nav-link js-nav-link <?= $activeMenu === 'laporan' ? 'active' : '' ?>">
						<i class="far fa-file-alt"></i>
						<span>Laporan</span>
					</a>
				</li>
				<li class="gx-nav-item">
					<a href="<?= base_url('panel/pengaturan') ?>" class="gx-nav-link js-nav-link <?= $activeMenu === 'pengaturan' ? 'active' : '' ?>">
						<i class="fas fa-cog"></i>
						<span>Pengaturan</span>
					</a>
				</li>
			</ul>

			<div class="gx-sidebar-footer">
				<strong>RentCar Modern Dashboard</strong>
				<span>&copy; <?= date('Y') ?> All Rights Reserved</span>
			</div>
		</aside>

		<!-- Main Workspace -->
		<div class="gx-main">
			<header class="gx-topbar">
				<div class="gx-topbar-left">
					<button type="button" class="gx-mobile-toggle" id="btnMobileMenu" aria-label="Toggle Menu">
						<i class="fas fa-bars"></i>
					</button>
					<div>
						<h1 class="gx-page-title"><?= e($pageTitle) ?></h1>
						<p class="gx-page-subtitle"><?= e($pageSub) ?></p>
					</div>
				</div>

				<div class="gx-topbar-right">
					<div class="gx-dropdown" data-dropdown>
						<button type="button" class="gx-icon-btn" data-dropdown-toggle aria-label="Messages">
							<i class="far fa-comment-dots"></i>
							<span class="gx-badge amber">0</span>
						</button>
						<div class="gx-dropdown-menu">
							<div class="gx-dropdown-header">
								<strong>Pesan</strong>
								<small>0 pesan baru</small>
							</div>
							<div style="padding:14px 12px;text-align:center;font-size:12px;color:#9898AA;">
								Belum ada pesan masuk.
							</div>
						</div>
					</div>

					<div class="gx-dropdown" data-dropdown>
						<button type="button" class="gx-icon-btn" data-dropdown-toggle aria-label="Notifications">
							<i class="far fa-bell"></i>
							<span class="gx-badge sky">0</span>
						</button>
						<div class="gx-dropdown-menu">
							<div class="gx-dropdown-header">
								<strong>Notifikasi</strong>
								<small>0 notifikasi baru</small>
							</div>
							<div style="padding:14px 12px;text-align:center;font-size:12px;color:#9898AA;">
								Belum ada notifikasi.
							</div>
						</div>
					</div>

					<div class="gx-dropdown" data-dropdown>
						<button type="button" class="gx-avatar-btn" data-dropdown-toggle aria-label="Account Menu">
							<?= e($initials) ?>
						</button>
						<div class="gx-dropdown-menu">
							<div class="gx-dropdown-header">
								<strong><?= e($userName) ?></strong>
								<small><?= e($userEmail) ?></small>
							</div>
							<a href="<?= base_url('panel/pengaturan') ?>" class="gx-dropdown-item js-nav-link">
								<i class="fas fa-cog"></i>
								<span>Pengaturan</span>
							</a>
							<a href="<?= base_url('logout') ?>" class="gx-dropdown-item danger js-nav-link">
								<i class="fas fa-sign-out-alt"></i>
								<span>Sign Out</span>
							</a>
						</div>
					</div>
				</div>
			</header>

			<main>
				<?= $content ?? '' ?>
			</main>
		</div>
	</div>

	<script>
		(function () {
			// Initial Preloader
			var preloader = document.getElementById('preloader');
			window.addEventListener('load', function () {
				setTimeout(function () {
					if (preloader) preloader.classList.add('hidden');
				}, 300);
			});

			// Menu navigation overlay (RentCar + Car Logo)
			var navLoader = document.getElementById('rentcar-nav-loader');
			document.addEventListener('click', function (e) {
				var link = e.target.closest('a.js-nav-link');
				if (!link || !navLoader) return;
				var href = link.getAttribute('href');
				if (!href || href === '#' || href.indexOf('javascript:') === 0) return;
				if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || link.target === '_blank') return;
				navLoader.classList.add('active');
			});

			window.addEventListener('pageshow', function (e) {
				if (e.persisted && navLoader) navLoader.classList.remove('active');
			});

			// Mobile Sidebar Toggle
			var btnMobile = document.getElementById('btnMobileMenu');
			var backdrop = document.getElementById('sidebarBackdrop');
			if (btnMobile && backdrop) {
				btnMobile.addEventListener('click', function () {
					document.body.classList.toggle('gx-mobile-open');
					backdrop.classList.toggle('open');
				});
				backdrop.addEventListener('click', function () {
					document.body.classList.remove('gx-mobile-open');
					backdrop.classList.remove('open');
				});
			}

			// Dropdown Menus
			var dropdowns = document.querySelectorAll('[data-dropdown]');
			dropdowns.forEach(function (dd) {
				var toggle = dd.querySelector('[data-dropdown-toggle]');
				if (!toggle) return;
				toggle.addEventListener('click', function (e) {
					e.stopPropagation();
					var wasOpen = dd.classList.contains('open');
					dropdowns.forEach(function (other) { other.classList.remove('open'); });
					if (!wasOpen) dd.classList.add('open');
				});
			});
			document.addEventListener('click', function () {
				dropdowns.forEach(function (dd) { dd.classList.remove('open'); });
			});
		})();
	</script>
</body>
</html>
