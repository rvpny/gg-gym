<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1">Daftar Pelatih & Trainer</h4>
        <p class="text-muted small mb-0">Kelola layanan pendampingan trainer profesional non-membership Guntur Geni Gym.</p>
    </div>
    <a href="<?= url('/admin/trainers/create') ?>" class="btn btn-primary-custom">
        <i class="fa-solid fa-plus me-1"></i> Tambah Trainer
    </a>
</div>

<div class="card-custom">
    <?php if (empty($trainers)): ?>
        <div class="text-center py-5">
            <div class="mb-3 text-muted">
                <i class="fa-solid fa-person-chalkboard fa-3x"></i>
            </div>
            <h5 class="text-white">Belum Ada Data Trainer</h5>
            <p class="text-muted small">Tambahkan trainer pertama untuk pendampingan latihan member di gym.</p>
            <a href="<?= url('/admin/trainers/create') ?>" class="btn btn-sm btn-primary-custom mt-2">
                <i class="fa-solid fa-plus me-1"></i> Tambah Trainer
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark-custom table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 70px;">Foto</th>
                        <th>Nama Trainer</th>
                        <th>Layanan / Spesialisasi</th>
                        <th>Tarif Sewa</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($trainers as $t): ?>
                        <tr>
                            <td>
                                <div class="rounded-circle overflow-hidden bg-dark border border-secondary" style="width: 48px; height: 48px;">
                                    <?php if (!empty($t['photo'])): ?>
                                        <img src="<?= e($t['photo']) ?>" alt="<?= e($t['name']) ?>" class="w-100 h-100 object-fit-cover" onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80'">
                                    <?php else: ?>
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-white fs-6"><?= e($t['name']) ?></div>
                                <small class="text-muted">ID: #TR-<?= str_pad((string) $t['id'], 3, '0', STR_PAD_LEFT) ?></small>
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-75 text-light fw-medium">
                                    <i class="fa-solid fa-medal text-warning me-1"></i> <?= e($t['specialization'] ?? 'Pendampingan Trainer') ?>
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-warning font-monospace">
                                    Rp <?= number_format((float) $t['price'], 0, ',', '.') ?>
                                </div>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">/ <?= e($t['price_detail'] ?? '4 pertemuan') ?></small>
                            </td>
                            <td>
                                <?php if ($t['status'] === 'active'): ?>
                                    <span class="badge badge-active">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Non-Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small class="text-muted" style="max-width: 260px; display: inline-block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <?= e($t['description'] ?? '-') ?>
                                </small>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?= url('/admin/trainers/edit/' . $t['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit Data Trainer">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus Trainer"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-action="<?= url('/admin/trainers/delete/' . $t['id']) ?>"
                                        data-title="Hapus Data Trainer"
                                        data-name="Trainer <?= e($t['name']) ?>">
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
