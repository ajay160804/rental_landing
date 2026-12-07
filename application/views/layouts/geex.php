<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($title ?? 'RentCar — Modern Admin Dashboard') ?></title>
	<link rel="icon" type="image/svg+xml" href="<?= base_url('assets/geex/images/favicon.svg') ?>?v=3">

	<link href="<?= base_url('assets/fillow/icons/font-awesome/css/all.min.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/geex/css/geex.css') ?>?v=<?= @filemtime(FCPATH . 'assets/geex/css/geex.css') ?: time() ?>" rel="stylesheet">
</head>
<body>
	<?php
		$brandName  = $brand_name ?? 'RentCar';
		$userName   = $auth_user['name'] ?? ('Admin ' . $brandName);
		$userEmail  = $auth_user['email'] ?? 'admin@rentcar.com';
		$initials   = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $userName) ?: 'AR', 0, 2));
		$activeMenu = $active_menu ?? 'dashboard';
		$pageTitle  = $page_title ?? 'Dashboard';
		$pageSub    = $section_subtitle ?? ('Welcome to ' . $brandName . ' Modern Admin Dashboard');
	?>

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

	<!-- Menu Transition Overlay (Landing Page Brand Logo) -->
	<div id="rentcar-nav-loader" aria-hidden="true">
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

	<div class="gx-sidebar-backdrop" id="sidebarBackdrop"></div>

	<div class="gx-shell">
		<!-- Geex Floating White Sidebar -->
		<aside class="gx-sidebar" aria-label="Sidebar Navigation">
			<a href="<?= base_url('dashboard') ?>" class="gx-brand js-nav-link">
				<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#1a56db" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink:0;">
					<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/>
					<circle cx="7" cy="17" r="2"/>
					<path d="M9 17h6"/>
					<circle cx="17" cy="17" r="2"/>
				</svg>
				<span class="gx-brand-text">
					<strong><?= e($brandName) ?></strong>
					<span>Admin Panel</span>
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
					<?php $unreadNav = (int) ($topbar_messages['unread_count'] ?? 0); ?>
					<a href="<?= base_url('panel/pesan') ?>" class="gx-nav-link js-nav-link <?= $activeMenu === 'pesan' ? 'active' : '' ?>" style="justify-content:space-between;">
						<span style="display:inline-flex;align-items:center;gap:13px;">
							<i class="far fa-comment-dots"></i>
							<span>Pesan Masuk</span>
						</span>
						<?php if ($unreadNav > 0): ?>
							<span class="gx-pill amber" style="padding:2px 8px;font-size:10.5px;"><?= $unreadNav ?></span>
						<?php endif; ?>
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
				<strong><?= e($brandName) ?> Dashboard</strong>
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
					<?php
						$tbMsgUnread = (int) ($topbar_messages['unread_count'] ?? 0);
						$tbMsgItems  = $topbar_messages['items'] ?? [];
						$tbNotifCnt  = (int) ($topbar_notifications['count'] ?? 0);
						$tbNotifList = $topbar_notifications['items'] ?? [];
					?>
					<div class="gx-dropdown" data-dropdown>
						<button type="button" class="gx-icon-btn" data-dropdown-toggle aria-label="Messages">
							<i class="far fa-comment-dots"></i>
							<span class="gx-badge amber"><?= $tbMsgUnread ?></span>
						</button>
						<div class="gx-dropdown-menu" style="min-width:300px;max-width:330px;">
							<div class="gx-dropdown-header" style="display:flex;justify-content:space-between;align-items:center;">
								<strong>Pesan Masuk</strong>
								<small><?= $tbMsgUnread ?> belum dibaca</small>
							</div>
							<?php if (empty($tbMsgItems)): ?>
								<div style="padding:18px 12px;text-align:center;font-size:12px;color:#64748B;">
									Belum ada pesan masuk.
								</div>
							<?php else: ?>
								<div style="max-height:260px;overflow-y:auto;">
									<?php foreach ($tbMsgItems as $m): ?>
										<a href="<?= base_url('panel/pesan?open=' . (int) $m->id) ?>" class="gx-dropdown-item js-nav-link" style="align-items:flex-start;flex-direction:column;gap:3px;<?= !(int) $m->is_read ? 'background:#F8FAFF;' : '' ?>">
											<div style="display:flex;justify-content:space-between;width:100%;align-items:center;gap:8px;">
												<strong style="font-size:12.5px;color:#0F172A;"><?= e($m->sender_name) ?></strong>
												<?php if (!(int) $m->is_read): ?>
													<span class="gx-pill amber" style="font-size:9.5px;padding:1px 7px;">Baru</span>
												<?php endif; ?>
											</div>
											<span style="font-size:11.5px;color:#64748B;display:block;width:100%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($m->message) ?></span>
										</a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<div style="border-top:1px solid #F1F5F9;margin-top:6px;padding-top:6px;">
								<a href="<?= base_url('panel/pesan') ?>" class="gx-dropdown-item js-nav-link" style="justify-content:center;color:#1A56DB;font-weight:700;font-size:12px;">
									Lihat Semua Pesan
								</a>
							</div>
						</div>
					</div>

					<div class="gx-dropdown" data-dropdown>
						<button type="button" class="gx-icon-btn" data-dropdown-toggle aria-label="Notifications">
							<i class="far fa-bell"></i>
							<span class="gx-badge sky"><?= $tbNotifCnt ?></span>
						</button>
						<div class="gx-dropdown-menu" style="min-width:310px;max-width:340px;">
							<div class="gx-dropdown-header" style="display:flex;justify-content:space-between;align-items:center;">
								<strong>Notifikasi Sistem</strong>
								<small><?= $tbNotifCnt ?> info aktif</small>
							</div>
							<?php if (empty($tbNotifList)): ?>
								<div style="padding:18px 12px;text-align:center;font-size:12px;color:#64748B;">
									Belum ada notifikasi aktif.
								</div>
							<?php else: ?>
								<div style="max-height:280px;overflow-y:auto;">
									<?php foreach ($tbNotifList as $nf): ?>
										<a href="<?= e($nf['url']) ?>" class="gx-dropdown-item js-nav-link" style="align-items:flex-start;gap:10px;">
											<span class="gx-pill <?= e($nf['type']) ?>" style="padding:6px 8px;margin-top:2px;"><i class="<?= e($nf['icon']) ?>"></i></span>
											<div style="min-width:0;flex:1;">
												<strong style="display:block;font-size:12.5px;color:#0F172A;"><?= e($nf['title']) ?></strong>
												<small style="display:block;font-size:11.5px;color:#64748B;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($nf['desc']) ?></small>
											</div>
										</a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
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

	<!-- Global Geex Confirmation Pop-up (Setuju / Batal) -->
	<div class="gx-modal-backdrop" id="gxConfirmModal" style="display:none;z-index:1090;" aria-hidden="true">
		<div class="gx-modal-dialog gx-confirm-dialog" role="alertdialog" aria-modal="true" aria-labelledby="gxConfirmTitle">
			<div class="gx-confirm-body">
				<div class="gx-confirm-icon primary" id="gxConfirmIcon">
					<i class="fas fa-question"></i>
				</div>
				<h3 class="gx-confirm-title" id="gxConfirmTitle">Konfirmasi Tindakan</h3>
				<p class="gx-confirm-msg" id="gxConfirmMsg">Apakah Anda setuju untuk melanjutkan perubahan ini?</p>
			</div>
			<div class="gx-confirm-actions">
				<button type="button" class="gx-btn-secondary" id="gxConfirmCancel">Tidak, Batal</button>
				<button type="button" class="gx-btn-confirm primary" id="gxConfirmOk">Ya, Setuju</button>
			</div>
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

			// Global Confirmation Pop-up (Setuju / Tidak) for all forms with data-confirm
			var confirmModal = document.getElementById('gxConfirmModal');
			var confirmTitle = document.getElementById('gxConfirmTitle');
			var confirmMsg   = document.getElementById('gxConfirmMsg');
			var confirmIcon  = document.getElementById('gxConfirmIcon');
			var confirmOk    = document.getElementById('gxConfirmOk');
			var confirmNo    = document.getElementById('gxConfirmCancel');
			var pendingForm  = null;

			function closeConfirm() {
				if (!confirmModal) return;
				confirmModal.classList.remove('open');
				confirmModal.style.display = 'none';
				confirmModal.setAttribute('aria-hidden', 'true');
				pendingForm = null;
			}

			if (confirmModal && confirmOk && confirmNo) {
				document.addEventListener('submit', function (e) {
					var form = e.target;
					if (!form || !form.getAttribute) return;
					var msg = form.getAttribute('data-confirm');
					if (!msg || form.dataset.confirmed === '1') return;

					e.preventDefault();
					pendingForm = form;
					var type = form.getAttribute('data-confirm-type') || 'primary';
					var title = form.getAttribute('data-confirm-title') || (type === 'danger' ? 'Konfirmasi Hapus' : 'Konfirmasi Simpan');
					var okLabel = form.getAttribute('data-confirm-ok') || (type === 'danger' ? 'Ya, Hapus' : 'Ya, Setuju');

					confirmTitle.textContent = title;
					confirmMsg.textContent = msg;
					confirmOk.textContent = okLabel;
					confirmOk.className = 'gx-btn-confirm ' + type;
					confirmIcon.className = 'gx-confirm-icon ' + type;
					confirmIcon.innerHTML = type === 'danger' ? '<i class="fas fa-trash-alt"></i>' : '<i class="fas fa-check"></i>';

					confirmModal.style.display = 'flex';
					confirmModal.classList.add('open');
					confirmModal.setAttribute('aria-hidden', 'false');
				});

				confirmOk.addEventListener('click', function () {
					if (!pendingForm) return closeConfirm();
					var f = pendingForm;
					f.dataset.confirmed = '1';
					closeConfirm();
					if (typeof f.requestSubmit === 'function') {
						f.requestSubmit();
					} else {
						f.submit();
					}
				});

				confirmNo.addEventListener('click', closeConfirm);
				confirmModal.addEventListener('click', function (e) {
					if (e.target === confirmModal) closeConfirm();
				});
				document.addEventListener('keydown', function (e) {
					if (e.key === 'Escape' && confirmModal.classList.contains('open')) closeConfirm();
				});
			}
		})();
	</script>
	<script>
	// Auto thousand separator (titik) untuk semua input nominal .js-money
	(function () {
		var nativeDesc = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value');
		function digits(s) { return String(s == null ? '' : s).replace(/[^0-9]/g, ''); }
		function fmt(s) {
			var d = digits(s);
			return d === '' ? '' : d.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
		}
		document.querySelectorAll('input.js-money').forEach(function (el) {
			el.type = 'text';
			el.setAttribute('inputmode', 'numeric');
			el.setAttribute('autocomplete', 'off');
			// value dibaca sebagai angka murni (tanpa titik) oleh script lain, ditampilkan berformat
			Object.defineProperty(el, 'value', {
				configurable: true,
				get: function () { return digits(nativeDesc.get.call(this)); },
				set: function (v) { nativeDesc.set.call(this, fmt(v)); }
			});
			nativeDesc.set.call(el, fmt(nativeDesc.get.call(el)));
			el.addEventListener('input', function () {
				var raw = nativeDesc.get.call(el);
				var caret = el.selectionStart || 0;
				var digitsBeforeCaret = digits(raw.slice(0, caret)).length;
				var formatted = fmt(raw);
				nativeDesc.set.call(el, formatted);
				var pos = 0, count = 0;
				while (pos < formatted.length && count < digitsBeforeCaret) {
					if (/\d/.test(formatted.charAt(pos))) count++;
					pos++;
				}
				try { el.setSelectionRange(pos, pos); } catch (e) {}
			});
			el.addEventListener('focus', function () { if (digits(nativeDesc.get.call(el)) === '0') el.select(); });
		});
	})();
	</script>
</body>
</html>
