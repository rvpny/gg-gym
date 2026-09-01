<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1">Daftar Paket Membership</h4>
        <p class="text-muted small mb-0">Kelola daftar paket langganan dan harga untuk member gym.</p>
    </div>
    <a href="<?= url('/admin/memberships/create') ?>" class="btn btn-primary-custom">
        <i class="fa-solid fa-plus me-1"></i> Tambah Paket
    </a>
</div>

<div class="card-custom">
    <?php if (empty($memberships)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-id-card text-muted fa-3x mb-3"></i>
            <h5 class="text-white">Belum Ada Paket Membership</h5>
            <p class="text-muted small">Mulai tambahkan paket membership baru untuk ditampilkan di website.</p>
            <a href="<?= url('/admin/memberships/create') ?>" class="btn btn-sm btn-primary-custom mt-2">
                <i class="fa-solid fa-plus me-1"></i> Tambah Sekarang
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Paket</th>
                        <th>Durasi</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Fasilitas / Benefit</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($memberships as $item): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-white fs-6"><?= e($item['name']) ?></div>
                                <small class="text-muted"><?= e($item['description'] ?? '-') ?></small>
                            </td>
                            <td>
                                <span class="badge bg-secondary"><?= e($item['duration_days']) ?> Hari</span>
                            </td>
                            <td class="fw-bold text-warning font-monospace">
                                Rp <?= number_format((float) $item['price'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <?php if ($item['status'] === 'active'): ?>
                                    <span class="badge badge-active">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Non-Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small class="text-muted" style="max-width: 250px; display: inline-block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <?= e($item['benefits'] ?? '-') ?>
                                </small>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?= url('/admin/memberships/edit/' . $item['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus Paket"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-action="<?= url('/admin/memberships/delete/' . $item['id']) ?>"
                                        data-title="Hapus Paket Membership"
                                        data-name="Paket <?= e($item['name']) ?>">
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
