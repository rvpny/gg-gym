<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1">Pesan Masuk (Inbox)</h4>
        <p class="text-muted small mb-0">Daftar pertanyaan, pesan, dan permohonan kontak dari pengunjung website.</p>
    </div>
</div>

<div class="card-custom">
    <?php if (empty($messages)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-envelope-open-text text-muted fa-3x mb-3"></i>
            <h5 class="text-white">Kotak Masuk Kosong</h5>
            <p class="text-muted small">Belum ada pesan yang dikirimkan oleh pengunjung melalui formulir kontak.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Pengirim</th>
                        <th>Subjek / Pesan Singkat</th>
                        <th>Waktu Masuk</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <tr class="<?= $msg['status'] === 'unread' ? 'table-active' : '' ?>">
                            <td>
                                <?php if ($msg['status'] === 'unread'): ?>
                                    <span class="badge badge-unread">Baru</span>
                                <?php elseif ($msg['status'] === 'replied'): ?>
                                    <span class="badge badge-active">Dibalas</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Dibaca</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-bold text-white"><?= e($msg['name']) ?></div>
                                <small class="text-muted d-block"><?= e($msg['email'] ?? '-') ?></small>
                                <?php if (!empty($msg['phone'])): ?>
                                    <small class="text-muted"><i class="fa-solid fa-phone me-1"></i><?= e($msg['phone']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-white"><?= e($msg['subject'] ?? 'Pesan Kontak') ?></div>
                                <small class="text-muted" style="max-width: 300px; display: inline-block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <?= e($msg['message']) ?>
                                </small>
                            </td>
                            <td class="text-muted small">
                                <?= e($msg['created_at'] ? date('d M Y, H:i', strtotime($msg['created_at'])) : '-') ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?= url('/admin/messages/view/' . $msg['id']) ?>" class="btn btn-sm btn-outline-info" title="Buka Pesan">
                                        <i class="fa-solid fa-envelope-open me-1"></i> Baca
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus Pesan"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-action="<?= url('/admin/messages/delete/' . $msg['id']) ?>"
                                        data-title="Hapus Pesan Masuk"
                                        data-name="Pesan dari <?= e($msg['name']) ?>">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
