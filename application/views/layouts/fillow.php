<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($title ?? 'RentCar Admin Panel') ?></title>

	<link href="<?= base_url('assets/fillow/vendor/bootstrap-select/css/bootstrap-select.min.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/fillow/css/style.css') ?>" rel="stylesheet">
	<style>
		/* RentCar Preloader & Page Transition Overlay (Car Logo + RentCar only) */
		#preloader,
		#rentcar-nav-loader {
			position: fixed;
			inset: 0;
			z-index: 99999;
			background: #ffffff;
			display: flex;
			align-items: center;
			justify-content: center;
			transition: opacity 0.2s ease;
		}
		[data-theme-version="dark"] #preloader,
		[data-theme-version="dark"] #rentcar-nav-loader {
			background: #171622;
		}
		#rentcar-nav-loader {
			display: none;
		}
		#rentcar-nav-loader.active {
			display: flex;
		}
		.rentcar-loader-brand {
			display: inline-flex;
			align-items: center;
			gap: 14px;
			animation: rentcarPulse 1.3s ease-in-out infinite;
		}
		.rentcar-loader-icon {
			width: 48px;
			height: 48px;
			border-radius: 14px;
			background: linear-gradient(135deg, #886CC0 0%, #6E4FA8 100%);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 8px 22px rgba(136, 108, 192, 0.28);
		}
		.rentcar-loader-text {
			font-family: 'Poppins', sans-serif;
			font-size: 26px;
			font-weight: 700;
			color: #202020;
			letter-spacing: -0.4px;
		}
		[data-theme-version="dark"] .rentcar-loader-text {
			color: #ffffff;
		}
		@keyframes rentcarPulse {
			0%, 100% { transform: scale(1); opacity: 1; }
			50% { transform: scale(0.97); opacity: 0.85; }
		}

		/* Sidebar Brand Logo */
		.rentcar-brand-badge {
			width: 44px;
			height: 44px;
			min-width: 44px;
			border-radius: 14px;
			background: linear-gradient(135deg, #886CC0 0%, #6E4FA8 100%);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 6px 16px rgba(136, 108, 192, 0.25);
		}
		.rentcar-brand-title {
			margin-left: 12px;
			line-height: 1.1;
		}
		.rentcar-brand-title .brand-main {
			display: block;
			font-family: 'Poppins', sans-serif;
			font-size: 21px;
			font-weight: 700;
			color: #4E3F6B;
			letter-spacing: -0.3px;
		}
		[data-theme-version="dark"] .rentcar-brand-title .brand-main {
			color: #ffffff;
		}
		.rentcar-brand-title .brand-sub {
			display: block;
			font-size: 11px;
			font-weight: 500;
			color: #886CC0;
			margin-top: 2px;
		}

		/* Avatar Initials */
		.rentcar-avatar {
			width: 40px;
			height: 40px;
			border-radius: 50%;
			background: linear-gradient(135deg, #886CC0 0%, #6E4FA8 100%);
			color: #ffffff;
			font-weight: 700;
			font-size: 15px;
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}

		/* Empty state box inside Fillow cards */
		.rentcar-empty {
			padding: 36px 20px;
			text-align: center;
			color: #888888;
		}
		.rentcar-empty i {
			font-size: 28px;
			color: rgba(136, 108, 192, 0.45);
			margin-bottom: 10px;
			display: block;
		}
		.rentcar-empty p {
			margin-bottom: 0;
			font-size: 13px;
		}
	</style>
</head>
<body<?= (isset($theme_mode) && $theme_mode === 'dark') ? ' data-theme-version="dark"' : '' ?>>
	<?php
		$userName  = $auth_user['name'] ?? 'Admin RentCar';
		$userEmail = $auth_user['email'] ?? 'admin@rentcar.com';
		$initials  = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $userName) ?: 'AR', 0, 2));
		$activeMenu = $active_menu ?? 'dashboard';
		$activeSub  = $active_sub ?? 'dashboard-light';
	?>

	<!--*******************
		Preloader start (RentCar + Car Logo only)
	********************-->
	<div id="preloader">
		<div class="rentcar-loader-brand">
			<span class="rentcar-loader-icon">
				<svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M5 11L6.5 6.5C6.8 5.6 7.6 5 8.6 5H15.4C16.4 5 17.2 5.6 17.5 6.5L19 11M5 11H19M5 11L3.8 11.6C3.3 11.9 3 12.4 3 13V16.5C3 17.1 3.4 17.5 4 17.5H5.5M19 11L20.2 11.6C20.7 11.9 21 12.4 21 13V16.5C21 17.1 20.6 17.5 20 17.5H18.5M5.5 17.5V19C5.5 19.6 5.9 20 6.5 20H7.5C8.1 20 8.5 19.6 8.5 19V17.5M5.5 17.5H18.5M18.5 17.5V19C18.5 19.6 18.1 20 17.5 20H16.5C15.9 20 15.5 19.6 15.5 19V17.5" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					<circle cx="7" cy="14.2" r="1.1" fill="#FFFFFF"/>
					<circle cx="17" cy="14.2" r="1.1" fill="#FFFFFF"/>
				</svg>
			</span>
			<span class="rentcar-loader-text">RentCar</span>
		</div>
	</div>

	<!-- Navigation Transition Overlay (appears on every menu switch / refresh) -->
	<div id="rentcar-nav-loader" aria-hidden="true">
		<div class="rentcar-loader-brand">
			<span class="rentcar-loader-icon">
				<svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M5 11L6.5 6.5C6.8 5.6 7.6 5 8.6 5H15.4C16.4 5 17.2 5.6 17.5 6.5L19 11M5 11H19M5 11L3.8 11.6C3.3 11.9 3 12.4 3 13V16.5C3 17.1 3.4 17.5 4 17.5H5.5M19 11L20.2 11.6C20.7 11.9 21 12.4 21 13V16.5C21 17.1 20.6 17.5 20 17.5H18.5M5.5 17.5V19C5.5 19.6 5.9 20 6.5 20H7.5C8.1 20 8.5 19.6 8.5 19V17.5M5.5 17.5H18.5M18.5 17.5V19C18.5 19.6 18.1 20 17.5 20H16.5C15.9 20 15.5 19.6 15.5 19V17.5" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					<circle cx="7" cy="14.2" r="1.1" fill="#FFFFFF"/>
					<circle cx="17" cy="14.2" r="1.1" fill="#FFFFFF"/>
				</svg>
			</span>
			<span class="rentcar-loader-text">RentCar</span>
		</div>
	</div>
	<!--*******************
		Preloader end
	********************-->

	<!--**********************************
		Main wrapper start
	***********************************-->
	<div id="main-wrapper">

		<!--**********************************
			Nav header start
		***********************************-->
		<div class="nav-header">
			<a href="<?= base_url('dashboard') ?>" class="brand-logo js-nav-link">
				<span class="logo-abbr rentcar-brand-badge">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5 11L6.5 6.5C6.8 5.6 7.6 5 8.6 5H15.4C16.4 5 17.2 5.6 17.5 6.5L19 11M5 11H19M5 11L3.8 11.6C3.3 11.9 3 12.4 3 13V16.5C3 17.1 3.4 17.5 4 17.5H5.5M19 11L20.2 11.6C20.7 11.9 21 12.4 21 13V16.5C21 17.1 20.6 17.5 20 17.5H18.5M5.5 17.5V19C5.5 19.6 5.9 20 6.5 20H7.5C8.1 20 8.5 19.6 8.5 19V17.5M5.5 17.5H18.5M18.5 17.5V19C18.5 19.6 18.1 20 17.5 20H16.5C15.9 20 15.5 19.6 15.5 19V17.5" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
						<circle cx="7" cy="14.2" r="1.1" fill="#FFFFFF"/>
						<circle cx="17" cy="14.2" r="1.1" fill="#FFFFFF"/>
					</svg>
				</span>
				<div class="brand-title rentcar-brand-title">
					<span class="brand-main">RentCar</span>
					<span class="brand-sub">Admin Panel</span>
				</div>
			</a>
			<div class="nav-control">
				<div class="hamburger">
					<span class="line"></span><span class="line"></span><span class="line"></span>
				</div>
			</div>
		</div>
		<!--**********************************
			Nav header end
		***********************************-->

		<!--**********************************
			Header start
		***********************************-->
		<div class="header">
			<div class="header-content">
				<nav class="navbar navbar-expand">
					<div class="collapse navbar-collapse justify-content-between">
						<div class="header-left">
							<div class="dashboard_bar">
								<?= e($page_title ?? 'Dashboard') ?>
							</div>
						</div>
						<ul class="navbar-nav header-right">
							<li class="nav-item d-flex align-items-center">
								<div class="input-group search-area">
									<input type="text" class="form-control" placeholder="Search here...">
									<span class="input-group-text"><a href="javascript:void(0)"><i class="flaticon-381-search-2"></i></a></span>
								</div>
							</li>
							<li class="nav-item dropdown notification_dropdown">
								<a class="nav-link bell dz-theme-mode" href="javascript:void(0);" title="Toggle Light/Dark">
									<i id="icon-light" class="fas fa-sun"></i>
									<i id="icon-dark" class="fas fa-moon"></i>
								</a>
							</li>
							<li class="nav-item dropdown notification_dropdown">
								<a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
									<svg width="24" height="24" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M23.3333 19.8333H23.1187C23.2568 19.4597 23.3295 19.065 23.3333 18.6666V12.8333C23.3294 10.7663 22.6402 8.75902 21.3735 7.12565C20.1068 5.49228 18.3343 4.32508 16.3333 3.80679V3.49996C16.3333 2.88112 16.0875 2.28763 15.6499 1.85004C15.2123 1.41246 14.6188 1.16663 14 1.16663C13.3812 1.16663 12.7877 1.41246 12.3501 1.85004C11.9125 2.28763 11.6667 2.88112 11.6667 3.49996V3.80679C9.66574 4.32508 7.89317 5.49228 6.6265 7.12565C5.35983 8.75902 4.67058 10.7663 4.66667 12.8333V18.6666C4.67053 19.065 4.74316 19.4597 4.88133 19.8333H4.66667C4.35725 19.8333 4.0605 19.9562 3.84171 20.175C3.62292 20.3938 3.5 20.6905 3.5 21C3.5 21.3094 3.62292 21.6061 3.84171 21.8249C4.0605 22.0437 4.35725 22.1666 4.66667 22.1666H23.3333C23.6428 22.1666 23.9395 22.0437 24.1583 21.8249C24.3771 21.6061 24.5 21.3094 24.5 21C24.5 20.6905 24.3771 20.3938 24.1583 20.175C23.9395 19.9562 23.6428 19.8333 23.3333 19.8333Z" fill="#717579"/>
										<path d="M9.9819 24.5C10.3863 25.2088 10.971 25.7981 11.6766 26.2079C12.3823 26.6178 13.1838 26.8337 13.9999 26.8337C14.816 26.8337 15.6175 26.6178 16.3232 26.2079C17.0288 25.7981 17.6135 25.2088 18.0179 24.5H9.9819Z" fill="#717579"/>
									</svg>
									<span class="badge light text-white bg-warning rounded-circle">0</span>
								</a>
								<div class="dropdown-menu dropdown-menu-end">
									<div class="p-3 text-center text-muted fs-13">
										Belum ada notifikasi
									</div>
								</div>
							</li>
							<li class="nav-item dropdown notification_dropdown">
								<a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
									<svg width="24" height="24" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M27.076 6.24662C26.962 5.48439 26.5787 4.78822 25.9955 4.28434C25.4123 3.78045 24.6679 3.50219 23.8971 3.5H4.10289C3.33217 3.50219 2.58775 3.78045 2.00456 4.28434C1.42137 4.78822 1.03803 5.48439 0.924011 6.24662L14 14.7079L27.076 6.24662Z" fill="#717579"/>
										<path d="M14.4751 16.485C14.3336 16.5765 14.1686 16.6252 14 16.6252C13.8314 16.6252 13.6664 16.5765 13.5249 16.485L0.875 8.30025V21.2721C0.875926 22.1279 1.2163 22.9484 1.82145 23.5536C2.42659 24.1587 3.24707 24.4991 4.10288 24.5H23.8971C24.7529 24.4991 25.5734 24.1587 26.1786 23.5536C26.7837 22.9484 27.1241 22.1279 27.125 21.2721V8.29938L14.4751 16.485Z" fill="#717579"/>
									</svg>
									<span class="badge light text-white bg-success rounded-circle">0</span>
								</a>
								<div class="dropdown-menu dropdown-menu-end">
									<div class="p-3 text-center text-muted fs-13">
										Belum ada pesan
									</div>
								</div>
							</li>
							<li class="nav-item dropdown header-profile">
								<a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
									<span class="rentcar-avatar"><?= e($initials) ?></span>
								</a>
								<div class="dropdown-menu dropdown-menu-end">
									<div class="px-3 py-2 border-bottom">
										<strong class="d-block fs-14"><?= e($userName) ?></strong>
										<small class="text-muted"><?= e($userEmail) ?></small>
									</div>
									<a href="<?= base_url('panel/profile') ?>" class="dropdown-item ai-icon js-nav-link">
										<i class="fas fa-user text-primary me-2"></i>
										<span class="ms-1">Profile</span>
									</a>
									<a href="<?= base_url('panel/settings') ?>" class="dropdown-item ai-icon js-nav-link">
										<i class="fas fa-cog text-info me-2"></i>
										<span class="ms-1">Settings</span>
									</a>
									<a href="<?= base_url('logout') ?>" class="dropdown-item ai-icon js-nav-link">
										<i class="fas fa-sign-out-alt text-danger me-2"></i>
										<span class="ms-1">Logout</span>
									</a>
								</div>
							</li>
						</ul>
					</div>
				</nav>
			</div>
		</div>
		<!--**********************************
			Header end
		***********************************-->

		<!--**********************************
			Sidebar start
		***********************************-->
		<div class="dlabnav">
			<div class="dlabnav-scroll">
				<ul class="metismenu" id="menu">
					<li class="<?= $activeMenu === 'dashboard' ? 'mm-active' : '' ?>">
						<a class="js-nav-link" href="<?= base_url('dashboard') ?>" aria-expanded="false">
							<i class="fas fa-home"></i>
							<span class="nav-text">Dashboard</span>
						</a>
					</li>
					<li class="<?= $activeMenu === 'cms' ? 'mm-active' : '' ?>">
						<a class="has-arrow" href="javascript:void(0);" aria-expanded="<?= $activeMenu === 'cms' ? 'true' : 'false' ?>">
							<i class="fas fa-chart-line"></i>
							<span class="nav-text">CMS</span>
						</a>
						<ul aria-expanded="<?= $activeMenu === 'cms' ? 'true' : 'false' ?>">
							<li><a class="js-nav-link <?= $activeSub === 'cms-content' ? 'mm-active' : '' ?>" href="<?= base_url('panel/cms-content') ?>">Content</a></li>
							<li><a class="js-nav-link <?= $activeSub === 'cms-menus' ? 'mm-active' : '' ?>" href="<?= base_url('panel/cms-menus') ?>">Menus</a></li>
							<li><a class="js-nav-link <?= $activeSub === 'cms-blog' ? 'mm-active' : '' ?>" href="<?= base_url('panel/cms-blog') ?>">Blog</a></li>
						</ul>
					</li>
					<li class="<?= $activeMenu === 'apps' ? 'mm-active' : '' ?>">
						<a class="has-arrow" href="javascript:void(0);" aria-expanded="<?= $activeMenu === 'apps' ? 'true' : 'false' ?>">
							<i class="fas fa-info-circle"></i>
							<span class="nav-text">Apps</span>
						</a>
						<ul aria-expanded="<?= $activeMenu === 'apps' ? 'true' : 'false' ?>">
							<li><a class="js-nav-link <?= $activeSub === 'profile' ? 'mm-active' : '' ?>" href="<?= base_url('panel/profile') ?>">Profile</a></li>
							<li><a class="js-nav-link <?= $activeSub === 'email' ? 'mm-active' : '' ?>" href="<?= base_url('panel/email') ?>">Email</a></li>
						</ul>
					</li>
					<li class="<?= $activeMenu === 'charts' ? 'mm-active' : '' ?>">
						<a class="js-nav-link" href="<?= base_url('panel/charts') ?>" aria-expanded="false">
							<i class="fas fa-chart-pie"></i>
							<span class="nav-text">Charts</span>
						</a>
					</li>
					<li class="<?= $activeMenu === 'widget' ? 'mm-active' : '' ?>">
						<a class="js-nav-link" href="<?= base_url('panel/widget') ?>" aria-expanded="false">
							<i class="fas fa-user-check"></i>
							<span class="nav-text">Widget</span>
						</a>
					</li>
					<li class="<?= $activeMenu === 'forms' ? 'mm-active' : '' ?>">
						<a class="js-nav-link" href="<?= base_url('panel/forms') ?>" aria-expanded="false">
							<i class="fas fa-file-alt"></i>
							<span class="nav-text">Forms</span>
						</a>
					</li>
					<li class="<?= $activeMenu === 'table' ? 'mm-active' : '' ?>">
						<a class="js-nav-link" href="<?= base_url('panel/table') ?>" aria-expanded="false">
							<i class="fas fa-table"></i>
							<span class="nav-text">Table</span>
						</a>
					</li>
					<li class="<?= $activeMenu === 'pages' ? 'mm-active' : '' ?>">
						<a class="has-arrow" href="javascript:void(0);" aria-expanded="<?= $activeMenu === 'pages' ? 'true' : 'false' ?>">
							<i class="fas fa-clone"></i>
							<span class="nav-text">Pages</span>
						</a>
						<ul aria-expanded="<?= $activeMenu === 'pages' ? 'true' : 'false' ?>">
							<li><a class="js-nav-link <?= $activeSub === 'settings' ? 'mm-active' : '' ?>" href="<?= base_url('panel/settings') ?>">Settings</a></li>
							<li><a class="js-nav-link" href="<?= base_url('logout') ?>">Logout</a></li>
						</ul>
					</li>
				</ul>

				<div class="side-bar-profile">
					<div class="d-flex align-items-center justify-content-between mb-3">
						<div class="side-bar-profile-img">
							<span class="rentcar-avatar"><?= e($initials) ?></span>
						</div>
						<div class="profile-info1">
							<h5 class="mb-0"><?= e($userName) ?></h5>
							<span><?= e($userEmail) ?></span>
						</div>
					</div>
					<div class="d-flex justify-content-between mb-2 progress-info">
						<span class="fs-12"><i class="fas fa-car text-primary me-2"></i>RentCar Status</span>
						<span class="fs-12">0/0</span>
					</div>
					<div class="progress default-progress">
						<div class="progress-bar bg-gradientf progress-animated" style="width: 0%; height:8px;" role="progressbar">
							<span class="sr-only">0% Complete</span>
						</div>
					</div>
				</div>

				<div class="copyright">
					<p>RentCar Admin Panel © <?= date('Y') ?> All Rights Reserved</p>
				</div>
			</div>
		</div>
		<!--**********************************
			Sidebar end
		***********************************-->

		<!--**********************************
			Content body start
		***********************************-->
		<div class="content-body default-height">
			<?= $content ?? '' ?>
		</div>
		<!--**********************************
			Content body end
		***********************************-->

		<!--**********************************
			Footer start
		***********************************-->
		<div class="footer">
			<div class="copyright">
				<p>Copyright © <?= date('Y') ?> <strong>RentCar</strong> Admin Panel</p>
			</div>
		</div>
		<!--**********************************
			Footer end
		***********************************-->
	</div>
	<!--**********************************
		Main wrapper end
	***********************************-->

	<!-- Required Fillow scripts (no demo.js / styleSwitcher.js promo buttons) -->
	<script src="<?= base_url('assets/fillow/vendor/global/global.min.js') ?>"></script>
	<script src="<?= base_url('assets/fillow/vendor/bootstrap-select/js/bootstrap-select.min.js') ?>"></script>
	<script src="<?= base_url('assets/fillow/js/custom.min.js') ?>"></script>
	<script src="<?= base_url('assets/fillow/js/dlabnav-init.js') ?>"></script>
	<script>
		(function () {
			var navLoader = document.getElementById('rentcar-nav-loader');
			if (!navLoader) return;

			// Show RentCar + Car Logo overlay on every menu navigation click
			document.addEventListener('click', function (e) {
				var link = e.target.closest('a.js-nav-link');
				if (!link) return;
				var href = link.getAttribute('href');
				if (!href || href === '#' || href.indexOf('javascript:') === 0) return;
				if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || link.target === '_blank') return;
				navLoader.classList.add('active');
			});

			// Ensure overlay is hidden if user navigates via browser back/forward cache
			window.addEventListener('pageshow', function (e) {
				if (e.persisted) {
					navLoader.classList.remove('active');
				}
			});
		})();
	</script>
</body>
</html>
