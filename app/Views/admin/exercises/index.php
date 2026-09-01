<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1">Database Latihan (Exercises)</h4>
        <p class="text-muted small mb-0">Kelola daftar gerakan latihan, instruksi teknik, dan target otot.</p>
    </div>
    <a href="<?= url('/admin/exercises/create') ?>" class="btn btn-primary-custom">
        <i class="fa-solid fa-plus me-1"></i> Tambah Latihan
    </a>
</div>

<div class="card-custom">
    <?php if (empty($exercises)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-person-running text-muted fa-3x mb-3"></i>
            <h5 class="text-white">Belum Ada Gerakan Latihan</h5>
            <p class="text-muted small">Tambahkan gerakan latihan pertama untuk database workout.</p>
            <a href="<?= url('/admin/exercises/create') ?>" class="btn btn-sm btn-primary-custom mt-2">
                <i class="fa-solid fa-plus me-1"></i> Tambah Latihan
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Gerakan</th>
                        <th>Target Otot</th>
                        <th>Status</th>
                        <th>Instruksi / Penjelasan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($exercises as $item): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-white fs-6"><?= e($item['name']) ?></div>
                                <small class="text-muted"><?= e($item['description'] ?? '-') ?></small>
                            </td>
                            <td>
                                <span class="badge bg-secondary"><?= e($item['target_muscle'] ?? 'All Body') ?></span>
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
                                    <?= e($item['instructions'] ?? '-') ?>
                                </small>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?= url('/admin/exercises/edit/' . $item['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus Latihan"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-action="<?= url('/admin/exercises/delete/' . $item['id']) ?>"
                                        data-title="Hapus Gerakan Latihan"
                                        data-name="Latihan <?= e($item['name']) ?>">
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
