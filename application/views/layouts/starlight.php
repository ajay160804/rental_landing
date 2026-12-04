<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($title ?? 'RentCar — Admin Panel') ?></title>

	<link href="<?= base_url('assets/fillow/icons/font-awesome/css/all.min.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/starlight/css/starlight.css') ?>" rel="stylesheet">
</head>
<body>
	<?php
		$userName   = $auth_user['name'] ?? 'Admin RentCar';
		$userEmail  = $auth_user['email'] ?? 'admin@rentcar.com';
		$initials   = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $userName) ?: 'AR', 0, 2));
		$activeMenu = $active_menu ?? 'dashboard';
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

	<!-- Starlight Left Logo -->
	<div class="sl-logo">
		<a href="<?= base_url('dashboard') ?>" class="js-nav-link">
			<span class="sl-logo-icon">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M5 11L6.5 6.5C6.8 5.6 7.6 5 8.6 5H15.4C16.4 5 17.2 5.6 17.5 6.5L19 11M5 11H19M5 11L3.8 11.6C3.3 11.9 3 12.4 3 13V16.5C3 17.1 3.4 17.5 4 17.5H5.5M19 11L20.2 11.6C20.7 11.9 21 12.4 21 13V16.5C21 17.1 20.6 17.5 20 17.5H18.5M5.5 17.5V19C5.5 19.6 5.9 20 6.5 20H7.5C8.1 20 8.5 19.6 8.5 19V17.5M5.5 17.5H18.5M18.5 17.5V19C18.5 19.6 18.1 20 17.5 20H16.5C15.9 20 15.5 19.6 15.5 19V17.5" stroke="#FFFFFF" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
					<circle cx="7" cy="14.2" r="1.1" fill="#FFFFFF"/>
					<circle cx="17" cy="14.2" r="1.1" fill="#FFFFFF"/>
				</svg>
			</span>
			<span class="sl-logo-text">RentCar</span>
		</a>
	</div>

	<!-- Starlight Left Sidebar (No Search Bar) -->
	<aside class="sl-sideleft" aria-label="Sidebar Navigation">
		<span class="sl-sideleft-label">Navigation</span>
		<ul class="sl-sideleft-menu">
			<li class="sl-menu-item">
				<a href="<?= base_url('dashboard') ?>" class="sl-menu-link js-nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
					<i class="menu-item-icon fas fa-home"></i>
					<span class="menu-item-label">Dashboard</span>
				</a>
			</li>
			<li class="sl-menu-item">
				<a href="<?= base_url('panel/armada') ?>" class="sl-menu-link js-nav-link <?= $activeMenu === 'armada' ? 'active' : '' ?>">
					<i class="menu-item-icon fas fa-car"></i>
					<span class="menu-item-label">Armada Mobil</span>
				</a>
			</li>
			<li class="sl-menu-item">
				<a href="<?= base_url('panel/pesanan') ?>" class="sl-menu-link js-nav-link <?= $activeMenu === 'pesanan' ? 'active' : '' ?>">
					<i class="menu-item-icon fas fa-clipboard-list"></i>
					<span class="menu-item-label">Pesanan Rental</span>
				</a>
			</li>
			<li class="sl-menu-item">
				<a href="<?= base_url('panel/pelanggan') ?>" class="sl-menu-link js-nav-link <?= $activeMenu === 'pelanggan' ? 'active' : '' ?>">
					<i class="menu-item-icon fas fa-users"></i>
					<span class="menu-item-label">Pelanggan</span>
				</a>
			</li>
			<li class="sl-menu-item">
				<a href="<?= base_url('panel/laporan') ?>" class="sl-menu-link js-nav-link <?= $activeMenu === 'laporan' ? 'active' : '' ?>">
					<i class="menu-item-icon fas fa-chart-bar"></i>
					<span class="menu-item-label">Laporan</span>
				</a>
			</li>
			<li class="sl-menu-item">
				<a href="<?= base_url('panel/pengaturan') ?>" class="sl-menu-link js-nav-link <?= $activeMenu === 'pengaturan' ? 'active' : '' ?>">
					<i class="menu-item-icon fas fa-cog"></i>
					<span class="menu-item-label">Pengaturan</span>
				</a>
			</li>
		</ul>
	</aside>

	<!-- Starlight Top Header -->
	<header class="sl-header">
		<div class="sl-header-left">
			<button type="button" class="navicon-left" id="btnLeftMenu" aria-label="Toggle Menu">
				<i class="fas fa-bars"></i>
			</button>
		</div>
		<div class="sl-header-right">
			<div class="sl-user-dropdown" id="userDropdown">
				<button type="button" class="sl-user-trigger" id="btnUserDropdown">
					<span><?= e($userName) ?></span>
					<span class="sl-user-avatar"><?= e($initials) ?></span>
				</button>
				<div class="sl-dropdown-menu">
					<div class="sl-dropdown-header">
						<strong><?= e($userName) ?></strong>
						<small><?= e($userEmail) ?></small>
					</div>
					<a href="<?= base_url('panel/pengaturan') ?>" class="sl-dropdown-item js-nav-link">
						<i class="fas fa-cog"></i>
						<span>Pengaturan</span>
					</a>
					<a href="<?= base_url('logout') ?>" class="sl-dropdown-item text-danger js-nav-link">
						<i class="fas fa-sign-out-alt"></i>
						<span>Sign Out</span>
					</a>
				</div>
			</div>
			<button type="button" class="navicon-right" id="btnRightMenu" aria-label="Notifications">
				<i class="far fa-bell"></i>
			</button>
		</div>
	</header>

	<!-- Starlight Right Slide-out Drawer (Messages & Notifications — Empty) -->
	<div class="sl-sideright-backdrop" id="siderightBackdrop"></div>
	<aside class="sl-sideright" id="siderightDrawer" aria-label="Notifications Drawer">
		<div class="sl-sideright-tabs">
			<button type="button" class="sl-sideright-tab active" data-tab="messages">Messages (0)</button>
			<button type="button" class="sl-sideright-tab" data-tab="notifications">Notifications (0)</button>
		</div>
		<div class="sl-sideright-body">
			<div class="sl-sideright-pane active" id="pane-messages">
				<div class="sl-empty-box">
					<i class="far fa-envelope"></i>
					<p>Belum ada pesan masuk.</p>
				</div>
			</div>
			<div class="sl-sideright-pane" id="pane-notifications">
				<div class="sl-empty-box">
					<i class="far fa-bell"></i>
					<p>Belum ada notifikasi.</p>
				</div>
			</div>
		</div>
	</aside>

	<!-- Starlight Main Panel -->
	<div class="sl-mainpanel">
		<nav class="sl-breadcrumb" aria-label="Breadcrumb">
			<a href="<?= base_url('dashboard') ?>" class="js-nav-link">RentCar</a>
			<span class="sep">/</span>
			<span class="current"><?= e($page_title ?? 'Dashboard') ?></span>
		</nav>

		<main class="sl-pagebody">
			<?= $content ?? '' ?>
		</main>

		<footer class="sl-footer">
			<span>Copyright &copy; <?= date('Y') ?> <strong>RentCar</strong>. All Rights Reserved.</span>
			<span>Admin Panel</span>
		</footer>
	</div>

	<script>
		(function () {
			// Hide initial preloader smoothly
			var preloader = document.getElementById('preloader');
			window.addEventListener('load', function () {
				setTimeout(function () {
					if (preloader) preloader.classList.add('hidden');
				}, 320);
			});

			// Show RentCar + Car Logo overlay on every menu navigation click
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

			// Sidebar toggle (Desktop collapse / Mobile drawer)
			var btnLeft = document.getElementById('btnLeftMenu');
			if (btnLeft) {
				btnLeft.addEventListener('click', function () {
					if (window.innerWidth <= 991) {
						document.body.classList.toggle('sl-mobile-open');
					} else {
						document.body.classList.toggle('sl-collapsed');
					}
				});
			}

			// User profile dropdown
			var userDrop = document.getElementById('userDropdown');
			var btnUser = document.getElementById('btnUserDropdown');
			if (btnUser && userDrop) {
				btnUser.addEventListener('click', function (e) {
					e.stopPropagation();
					userDrop.classList.toggle('open');
				});
				document.addEventListener('click', function () {
					userDrop.classList.remove('open');
				});
			}

			// Right slide-out drawer
			var btnRight = document.getElementById('btnRightMenu');
			var drawer = document.getElementById('siderightDrawer');
			var backdrop = document.getElementById('siderightBackdrop');
			function closeDrawer() {
				if (drawer) drawer.classList.remove('open');
				if (backdrop) backdrop.classList.remove('open');
			}
			if (btnRight && drawer && backdrop) {
				btnRight.addEventListener('click', function () {
					drawer.classList.toggle('open');
					backdrop.classList.toggle('open');
				});
				backdrop.addEventListener('click', closeDrawer);
			}

			// Right drawer tabs
			var tabs = document.querySelectorAll('.sl-sideright-tab');
			tabs.forEach(function (tab) {
				tab.addEventListener('click', function () {
					tabs.forEach(function (t) { t.classList.remove('active'); });
					tab.classList.add('active');
					var target = tab.getAttribute('data-tab');
					document.querySelectorAll('.sl-sideright-pane').forEach(function (p) {
						p.classList.toggle('active', p.id === 'pane-' + target);
					});
				});
			});

			// Segmented period buttons on Dashboard Statistics card
			var segBtns = document.querySelectorAll('.sl-btn-group button');
			segBtns.forEach(function (btn) {
				btn.addEventListener('click', function () {
					var group = btn.parentElement;
					group.querySelectorAll('button').forEach(function (b) { b.classList.remove('active'); });
					btn.classList.add('active');
				});
			});
		})();
	</script>
</body>
</html>
