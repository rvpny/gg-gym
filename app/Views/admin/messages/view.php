<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1">Detail Pesan Masuk</h4>
        <p class="text-muted small mb-0">Informasi lengkap pesan dari calon member / pengunjung website.</p>
    </div>
    <a href="<?= url('/admin/messages') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Kotak Masuk
    </a>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card-custom mb-4">
            <div class="d-flex justify-content-between align-items-start border-bottom border-secondary border-opacity-25 pb-3 mb-3">
                <div>
                    <h5 class="fw-bold text-white mb-1"><?= e($message['subject'] ?? 'Pesan Kontak') ?></h5>
                    <small class="text-muted">
                        Diterima pada: <?= e($message['created_at'] ? date('d F Y, H:i:s', strtotime($message['created_at'])) : '-') ?>
                    </small>
                </div>
                <div>
                    <span class="badge badge-active">Telah Dibaca</span>
                </div>
            </div>

            <div class="p-3 bg-black bg-opacity-25 rounded-3 border border-secondary border-opacity-25 text-white" style="white-space: pre-wrap; font-size: 1rem; line-height: 1.6;">
<?= e($message['message']) ?>
            </div>

            <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                <?php if (!empty($message['email'])): ?>
                    <a href="mailto:<?= e($message['email']) ?>?subject=Re: <?= urlencode($message['subject'] ?? 'Guntur Geni Gym') ?>" class="btn btn-primary-custom">
                        <i class="fa-solid fa-reply me-1"></i> Balas via Email
                    </a>
                <?php elseif (!empty($message['phone'])): ?>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $message['phone']) ?>" target="_blank" class="btn btn-success">
                        <i class="fa-brands fa-whatsapp me-1"></i> Hubungi via WhatsApp
                    </a>
                <?php endif; ?>

                <button type="button" class="btn btn-outline-danger" title="Hapus Pesan"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteConfirmModal"
                    data-action="<?= url('/admin/messages/delete/' . $message['id']) ?>"
                    data-title="Hapus Pesan Masuk"
                    data-name="Pesan dari <?= e($message['name']) ?>">
                    <i class="fa-solid fa-trash me-1"></i> Hapus Pesan
                </button>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card-custom">
            <h6 class="fw-bold text-white mb-3 border-bottom border-secondary border-opacity-25 pb-2">Informasi Pengirim</h6>
            <div class="mb-3">
                <small class="text-muted d-block fw-bold">NAMA LENGKAP</small>
                <span class="text-white fs-6"><?= e($message['name']) ?></span>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block fw-bold">EMAIL</small>
                <?php if (!empty($message['email'])): ?>
                    <a href="mailto:<?= e($message['email']) ?>" class="text-info text-decoration-none"><?= e($message['email']) ?></a>
                <?php else: ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <small class="text-muted d-block fw-bold">NO. TELEPON / WHATSAPP</small>
                <?php if (!empty($message['phone'])): ?>
                    <span class="text-white"><?= e($message['phone']) ?></span>
                <?php else: ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
