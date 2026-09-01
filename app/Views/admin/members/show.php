<?php
$cleanPhone = preg_replace('/[^0-9]/', '', $member['phone'] ?? '');
if (str_starts_with($cleanPhone, '0')) {
    $waUrl = 'https://wa.me/62' . substr($cleanPhone, 1);
} elseif (str_starts_with($cleanPhone, '62')) {
    $waUrl = 'https://wa.me/' . $cleanPhone;
} else {
    $waUrl = $cleanPhone ? 'https://wa.me/' . $cleanPhone : null;
}

$isActivated = !empty($member['activated_at']) || empty($member['activation_code']);
$activateUrl = url('/member/activate');
$waActivateText = rawurlencode(
    "Halo {$member['name']}, akun Anda sudah terdaftar di Guntur Geni Gym. "
    . "Aktivasi akun website Anda di {$activateUrl} — kode aktivasi: {$member['activation_code']}."
);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1">Profil Member: <?= e($member['name']) ?></h4>
        <p class="text-muted small mb-0">Informasi detail keanggotaan dan riwayat paket member.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('/admin/members/edit/' . $member['id']) ?>" class="btn btn-outline-warning btn-sm">
            <i class="fa-solid fa-pen-to-square me-1"></i> Edit Data
        </a>
        <a href="<?= url('/admin/members') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Member Card Summary -->
    <div class="col-12 col-lg-4">
        <div class="card-custom text-center p-4">
            <div class="rounded-circle bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 mx-auto d-flex align-items-center justify-content-center fw-bold mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                <?= strtoupper(substr($member['name'], 0, 1)) ?>
            </div>

            <h5 class="fw-bold text-white mb-1"><?= e($member['name']) ?></h5>
            <p class="text-muted small mb-2">Member ID: #MEM-<?= str_pad((string)$member['id'], 4, '0', STR_PAD_LEFT) ?></p>

            <div class="d-flex justify-content-center gap-2 mb-4">
                <?php if ($member['status'] === 'active'): ?>
                    <span class="badge badge-active py-1 px-3">
                        <i class="fa-solid fa-circle-check me-1"></i> Akun Aktif
                    </span>
                <?php else: ?>
                    <span class="badge badge-inactive py-1 px-3">
                        <i class="fa-solid fa-circle-xmark me-1"></i> Non-Aktif
                    </span>
                <?php endif; ?>
            </div>

            <div class="d-grid gap-2">
                <?php if ($waUrl): ?>
                    <a href="<?= $waUrl ?>?text=Halo%20<?= urlencode($member['name']) ?>,%20kami%20dari%20Guntur%20Geni%20Gym..." target="_blank" class="btn btn-success">
                        <i class="fa-brands fa-whatsapp me-1"></i> Hubungi via WhatsApp
                    </a>
                <?php endif; ?>

                <form action="<?= url('/admin/members/toggle/' . $member['id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-secondary w-100">
                        <i class="fa-solid fa-power-off me-1"></i> 
                        <?= $member['status'] === 'active' ? 'Nonaktifkan Akun' : 'Aktifkan Akun' ?>
                    </button>
                </form>
            </div>
        </div>

        <div class="card-custom mt-4 p-3">
            <h6 class="text-muted text-uppercase small fw-bold mb-3 border-bottom border-secondary border-opacity-25 pb-2">Informasi Kontak</h6>
            <div class="d-flex flex-column gap-3 small">
                <div>
                    <span class="text-muted d-block">Nomor WhatsApp:</span>
                    <span class="text-white fw-semibold"><?= e($member['phone'] ?? '-') ?></span>
                </div>
                <div>
                    <span class="text-muted d-block">Email:</span>
                    <span class="text-white fw-semibold"><?= e($member['email'] ?? '-') ?></span>
                </div>
                <div>
                    <span class="text-muted d-block">Tanggal Bergabung:</span>
                    <span class="text-white"><?= $member['created_at'] ? date('d F Y, H:i', strtotime($member['created_at'])) : '-' ?></span>
                </div>
                <div>
                    <span class="text-muted d-block">Terakhir Diperbarui:</span>
                    <span class="text-white"><?= $member['updated_at'] ? date('d F Y, H:i', strtotime($member['updated_at'])) : '-' ?></span>
                </div>
            </div>
        </div>

        <div class="card-custom mt-4 p-3">
            <h6 class="text-muted text-uppercase small fw-bold mb-3 border-bottom border-secondary border-opacity-25 pb-2">
                <i class="fa-solid fa-user-lock me-1 text-info"></i> Aksi Aktivasi Akun Website
            </h6>

            <?php if ($isActivated): ?>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge badge-active py-1 px-3">
                        <i class="fa-solid fa-circle-check me-1"></i> Akun Website Aktif
                    </span>
                    <small class="text-muted">
                        <?= $member['activated_at'] ? 'Diaktivasi: ' . date('d F Y, H:i', strtotime($member['activated_at'])) : '' ?>
                    </small>
                </div>
                <p class="text-muted small mt-3 mb-0">
                    Member dapat login melalui halaman <a href="<?= $activateUrl ?>" target="_blank" class="text-info">Login Member</a> menggunakan email / No. WhatsApp yang terdaftar.
                </p>
            <?php else: ?>
                <p class="text-muted small">Bagikan kode aktivasi kepada member (via WhatsApp) agar dapat membuat password dan login ke area member.</p>
                <div class="p-2 bg-black bg-opacity-50 rounded-3 border border-secondary border-opacity-50 d-flex align-items-center justify-content-between mb-3">
                    <code class="text-warning fw-bold fs-6" style="letter-spacing: 3px;" id="activationCode"><?= e($member['activation_code']) ?></code>
                    <button type="button" class="btn btn-sm btn-outline-light" id="copyActivationCode" title="Salin kode">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                </div>
                <div class="d-grid gap-2">
                    <?php if ($waUrl): ?>
                        <a href="<?= $waUrl ?>?text=<?= $waActivateText ?>" target="_blank" class="btn btn-success btn-sm">
                            <i class="fa-brands fa-whatsapp me-1"></i> Kirim Kode via WhatsApp
                        </a>
                    <?php endif; ?>
                    <a href="<?= $activateUrl ?>" target="_blank" class="btn btn-outline-info btn-sm">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Halaman Aktivasi Member
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Column: Membership Status & Notes -->
    <div class="col-12 col-lg-8">
        <!-- Membership Package Card -->
        <div class="card-custom mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom border-secondary border-opacity-25 pb-2">
                <h5 class="fw-bold text-white mb-0">
                    <i class="fa-solid fa-id-card me-2 text-danger"></i>Status Paket Membership
                </h5>
                <a href="<?= url('/admin/members/edit/' . $member['id']) ?>" class="btn btn-sm btn-outline-warning">
                    <i class="fa-solid fa-arrows-rotate me-1"></i> Perpanjang / Ubah Paket
                </a>
            </div>

            <?php if (!empty($member['membership_name'])): ?>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-black bg-opacity-25 rounded-3 border border-secondary border-opacity-25">
                            <span class="text-muted small text-uppercase d-block">Nama Paket</span>
                            <h5 class="text-white fw-bold mt-1 mb-0"><?= e($member['membership_name']) ?></h5>
                            <small class="text-danger fw-semibold">
                                Rp <?= number_format((float) $member['membership_price'], 0, ',', '.') ?> (<?= e($member['membership_duration']) ?> Hari)
                            </small>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-black bg-opacity-25 rounded-3 border border-secondary border-opacity-25">
                            <span class="text-muted small text-uppercase d-block">Status Masa Aktif</span>
                            <div class="mt-1">
                                <?php if ($member['is_expired']): ?>
                                    <span class="badge badge-inactive fs-6 py-1 px-3">
                                        <i class="fa-solid fa-circle-xmark me-1"></i> EXPIRED (<?= abs((int)$member['days_remaining']) ?> Hari Lalu)
                                    </span>
                                <?php elseif (isset($member['days_remaining'])): ?>
                                    <?php if ($member['days_remaining'] <= 7): ?>
                                        <span class="badge bg-warning text-dark fw-bold fs-6 py-1 px-3">
                                            <i class="fa-solid fa-triangle-exclamation me-1"></i> <?= e($member['days_remaining']) ?> Hari Tersisa
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-active fs-6 py-1 px-3">
                                            <i class="fa-solid fa-circle-check me-1"></i> <?= e($member['days_remaining']) ?> Hari Tersisa
                                        </span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="p-3 bg-black bg-opacity-15 rounded-3 border border-secondary border-opacity-10">
                            <span class="text-muted small d-block">Tanggal Mulai Berlaku:</span>
                            <span class="text-white fw-bold fs-6">
                                <?= $member['start_date'] ? date('d F Y', strtotime($member['start_date'])) : '-' ?>
                            </span>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="p-3 bg-black bg-opacity-15 rounded-3 border border-secondary border-opacity-10">
                            <span class="text-muted small d-block">Tanggal Jatuh Tempo / Berakhir:</span>
                            <span class="text-white fw-bold fs-6">
                                <?= $member['end_date'] ? date('d F Y', strtotime($member['end_date'])) : '-' ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-4">
                    <i class="fa-solid fa-id-card-clip text-muted fa-2x mb-2"></i>
                    <p class="text-muted mb-2">Member ini belum memiliki paket membership aktif.</p>
                    <a href="<?= url('/admin/members/edit/' . $member['id']) ?>" class="btn btn-sm btn-primary-custom">
                        <i class="fa-solid fa-plus me-1"></i> Tetapkan Paket Membership
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Notes Card -->
        <div class="card-custom">
            <h5 class="fw-bold text-white mb-3 border-bottom border-secondary border-opacity-25 pb-2">
                <i class="fa-solid fa-clipboard me-2 text-info"></i>Catatan Tambahan & Keterangan
            </h5>
            <div class="p-3 bg-black bg-opacity-25 rounded-3 border border-secondary border-opacity-25 text-light" style="min-height: 100px;">
                <?php if (!empty($member['notes'])): ?>
                    <p class="mb-0" style="white-space: pre-line;"><?= e($member['notes']) ?></p>
                <?php else: ?>
                    <span class="text-muted fst-italic">Tidak ada catatan untuk member ini.</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (!$isActivated): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const copyBtn = document.getElementById('copyActivationCode');
        if (!copyBtn) return;
        copyBtn.addEventListener('click', function () {
            navigator.clipboard.writeText(document.getElementById('activationCode').textContent.trim()).then(function () {
                const icon = copyBtn.querySelector('i');
                icon.className = 'fa-solid fa-check text-success';
                setTimeout(function () { icon.className = 'fa-regular fa-copy'; }, 1500);
            });
        });
    });
</script>
<?php endif; ?>
