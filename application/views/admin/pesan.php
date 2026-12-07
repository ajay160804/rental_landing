<?php
$pg          = $pagination ?? ['total' => count($messages ?? []), 'per_page' => 8, 'current_page' => 1, 'last_page' => 1, 'from' => 0, 'to' => 0];
$currentPage = (int) ($pg['current_page'] ?? 1);
$lastPage    = (int) ($pg['last_page'] ?? 1);
$totalItems  = (int) ($pg['total'] ?? 0);
$fromItem    = (int) ($pg['from'] ?? 0);
$toItem      = (int) ($pg['to'] ?? 0);
$unreadTotal = (int) ($topbar_messages['unread_count'] ?? 0);
$openMsgJson = !empty($open_msg) ? json_encode($open_msg, JSON_UNESCAPED_UNICODE) : 'null';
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
			<h2 class="gx-card-title">Kotak Masuk Pesan (<?= $totalItems ?>)</h2>
			<p class="gx-rail-sub" style="margin:4px 0 0;">Endpoint API: <code>POST <?= e(base_url('api/messages')) ?></code></p>
		</div>
		<?php if ($unreadTotal > 0): ?>
			<form method="post" action="<?= base_url('panel/pesan/read-all') ?>" data-confirm="Tandai seluruh pesan sebagai sudah dibaca?" data-confirm-title="Tandai Semua Dibaca" data-confirm-ok="Ya, Setuju">
				<?= csrf_field() ?>
				<button type="submit" class="gx-btn-add">
					<i class="fas fa-check-double"></i>
					<span>Tandai Semua Dibaca (<?= $unreadTotal ?>)</span>
				</button>
			</form>
		<?php endif; ?>
	</div>

	<?php if (empty($messages)): ?>
		<div class="gx-empty-chart" style="padding:64px 20px;">
			<i class="far fa-comment-dots"></i>
			<p style="font-weight:600;color:#0F172A;margin-bottom:6px;">Belum Ada Pesan Masuk</p>
			<p>Pesan dari pengunjung landing page akan otomatis masuk ke sini dan muncul di ikon Pesan kanan atas.</p>
		</div>
	<?php else: ?>
		<div class="gx-table-wrap">
			<table class="gx-table">
				<thead>
					<tr>
						<th style="width:44px;">No</th>
						<th>Pengirim</th>
						<th>Subjek &amp; Pesan</th>
						<th>Waktu</th>
						<th>Status</th>
						<th style="text-align:right;">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($messages as $idx => $m): ?>
						<?php
							$rowNumber = $fromItem + $idx;
							$waPhone = preg_replace('/[^0-9]/', '', (string) ($m->sender_phone ?? ''));
							if (strpos($waPhone, '0') === 0) {
								$waPhone = '62' . substr($waPhone, 1);
							}
							$mPayload = htmlspecialchars(json_encode([
								'id'           => (int) $m->id,
								'sender_name'  => (string) $m->sender_name,
								'sender_phone' => (string) ($m->sender_phone ?? ''),
								'sender_email' => (string) ($m->sender_email ?? ''),
								'subject'      => (string) ($m->subject ?? ''),
								'message'      => (string) $m->message,
								'is_read'      => (int) $m->is_read,
								'created_at'   => (string) ($m->created_at ?? ''),
								'wa_phone'     => $waPhone,
							], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
						?>
						<tr style="<?= !(int) $m->is_read ? 'background:#F8FAFF;' : '' ?>">
							<td style="color:#64748B;font-weight:600;"><?= $rowNumber ?></td>
							<td>
								<strong style="display:block;color:#0F172A;"><?= e($m->sender_name) ?></strong>
								<small style="color:#64748B;"><?= e($m->sender_phone ?: ($m->sender_email ?: '-')) ?></small>
							</td>
							<td>
								<strong style="display:block;font-size:12.5px;color:#0F172A;"><?= e($m->subject ?: 'Pertanyaan') ?></strong>
								<small style="display:block;color:#64748B;max-width:360px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e($m->message) ?></small>
							</td>
							<td><small style="color:#64748B;"><?= e($m->created_at ?: '-') ?></small></td>
							<td>
								<span class="gx-pill <?= (int) $m->is_read ? 'teal' : 'amber' ?>">
									<?= (int) $m->is_read ? 'Dibaca' : 'Baru' ?>
								</span>
							</td>
							<td style="text-align:right;white-space:nowrap;">
								<button type="button" class="gx-btn-sm edit js-view-msg" data-msg="<?= $mPayload ?>">Baca</button>
								<?php if ($waPhone !== ''): ?>
									<a href="https://wa.me/<?= e($waPhone) ?>?text=<?= urlencode('Halo ' . $m->sender_name . ', menanggapi pesan Anda: "' . substr((string) $m->message, 0, 80) . '"') ?>" target="_blank" rel="noopener" class="gx-btn-sm" style="background:#E3F6F2;color:#00A389;margin-right:4px;" title="Balas via WhatsApp"><i class="fab fa-whatsapp"></i></a>
								<?php endif; ?>
								<?php if (!(int) $m->is_read): ?>
									<form method="post" action="<?= base_url('panel/pesan/read/' . (int) $m->id) ?>" style="display:inline;">
										<?= csrf_field() ?>
										<button type="submit" class="gx-btn-sm" style="background:#EBF3FF;color:#1A56DB;margin-right:4px;" title="Tandai Dibaca"><i class="fas fa-check"></i></button>
									</form>
								<?php endif; ?>
								<form method="post" action="<?= base_url('panel/pesan/delete/' . (int) $m->id) ?>" style="display:inline;" data-confirm="Apakah Anda setuju untuk menghapus pesan dari <?= e($m->sender_name) ?>?" data-confirm-type="danger" data-confirm-title="Hapus Pesan" data-confirm-ok="Ya, Hapus">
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
			<span class="gx-pagination-info">Menampilkan <strong><?= $fromItem ?>–<?= $toItem ?></strong> dari <strong><?= $totalItems ?></strong> pesan (8 per halaman)</span>
			<nav class="gx-pagination">
				<?php if ($currentPage > 1): ?>
					<a href="<?= base_url('panel/pesan?page=' . ($currentPage - 1)) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-left"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-left"></i></span>
				<?php endif; ?>
				<?php for ($p = 1; $p <= $lastPage; $p++): ?>
					<?php if ($p === $currentPage): ?>
						<span class="gx-page-btn active"><?= $p ?></span>
					<?php else: ?>
						<a href="<?= base_url('panel/pesan?page=' . $p) ?>" class="gx-page-btn js-nav-link"><?= $p ?></a>
					<?php endif; ?>
				<?php endfor; ?>
				<?php if ($currentPage < $lastPage): ?>
					<a href="<?= base_url('panel/pesan?page=' . ($currentPage + 1)) ?>" class="gx-page-btn js-nav-link"><i class="fas fa-chevron-right"></i></a>
				<?php else: ?>
					<span class="gx-page-btn disabled"><i class="fas fa-chevron-right"></i></span>
				<?php endif; ?>
			</nav>
		</div>
	<?php endif; ?>
</div>

<!-- Modal Baca Detail Pesan -->
<div class="gx-modal-backdrop" id="msgModal" style="display:none;" aria-hidden="true">
	<div class="gx-modal-dialog" style="max-width:520px;" role="dialog" aria-modal="true" aria-labelledby="msgModalTitle">
		<div class="gx-modal-header">
			<div>
				<h3 class="gx-modal-title" id="msgModalTitle">Detail Pesan</h3>
				<p class="gx-modal-sub" id="msgModalMeta">-</p>
			</div>
			<button type="button" class="gx-modal-close" id="btnCloseMsgModal" aria-label="Tutup"><i class="fas fa-times"></i></button>
		</div>
		<div class="gx-modal-body">
			<div style="background:#F4F7FB;border:1px solid #E2E8F0;border-radius:12px;padding:14px 16px;font-size:13.5px;color:#0F172A;white-space:pre-wrap;line-height:1.6;" id="msgModalContent"></div>
		</div>
		<div class="gx-modal-footer">
			<button type="button" class="gx-btn-secondary" id="btnCancelMsgModal">Tutup</button>
			<a href="#" target="_blank" rel="noopener" class="gx-btn-add" id="btnReplyWa" style="display:none;text-decoration:none;">
				<i class="fab fa-whatsapp"></i>
				<span>Balas via WhatsApp</span>
			</a>
		</div>
	</div>
</div>

<script>
(function () {
	var modal = document.getElementById('msgModal');
	if (!modal) return;

	function showMsg(m) {
		document.getElementById('msgModalTitle').textContent = m.subject || 'Pesan Masuk';
		var contact = [m.sender_name, m.sender_phone, m.sender_email, m.created_at].filter(Boolean).join(' • ');
		document.getElementById('msgModalMeta').textContent = contact;
		document.getElementById('msgModalContent').textContent = m.message || '';

		var waBtn = document.getElementById('btnReplyWa');
		var ph = (m.wa_phone || m.sender_phone || '').replace(/[^0-9]/g, '');
		if (ph.indexOf('0') === 0) ph = '62' + ph.slice(1);
		if (ph) {
			waBtn.href = 'https://wa.me/' + ph + '?text=' + encodeURIComponent('Halo ' + (m.sender_name || '') + ', menanggapi pesan Anda: ');
			waBtn.style.display = 'inline-flex';
		} else {
			waBtn.style.display = 'none';
		}

		modal.style.display = 'flex';
		modal.classList.add('open');
		document.body.style.overflow = 'hidden';
	}

	function closeMsg() {
		modal.classList.remove('open');
		modal.style.display = 'none';
		document.body.style.overflow = '';
	}

	document.querySelectorAll('.js-view-msg').forEach(function (btn) {
		btn.addEventListener('click', function () {
			try { showMsg(JSON.parse(btn.getAttribute('data-msg') || '{}')); } catch (err) {}
		});
	});
	var bc = document.getElementById('btnCloseMsgModal'), bx = document.getElementById('btnCancelMsgModal');
	if (bc) bc.addEventListener('click', closeMsg);
	if (bx) bx.addEventListener('click', closeMsg);
	modal.addEventListener('click', function (e) { if (e.target === modal) closeMsg(); });

	var initialOpen = <?= $openMsgJson ?>;
	if (initialOpen && initialOpen.id) showMsg(initialOpen);
})();
</script>
