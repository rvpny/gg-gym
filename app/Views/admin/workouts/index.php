<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1">Program Workout</h4>
        <p class="text-muted small mb-0">Kelola paket program latihan terstruktur untuk member.</p>
    </div>
    <a href="<?= url('/admin/workouts/create') ?>" class="btn btn-primary-custom">
        <i class="fa-solid fa-plus me-1"></i> Buat Program Baru
    </a>
</div>

<div class="card-custom">
    <?php if (empty($workouts)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-fire-flame-curved text-muted fa-3x mb-3"></i>
            <h5 class="text-white">Belum Ada Program Workout</h5>
            <p class="text-muted small">Buat program latihan pertama Anda untuk ditampilkan ke member.</p>
            <a href="<?= url('/admin/workouts/create') ?>" class="btn btn-sm btn-primary-custom mt-2">
                <i class="fa-solid fa-plus me-1"></i> Buat Program
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Program</th>
                        <th>Target Fokus</th>
                        <th>Total Gerakan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($workouts as $item): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-white fs-6"><?= e($item['name']) ?></div>
                                <small class="text-muted"><?= e($item['description'] ?? '-') ?></small>
                            </td>
                            <td>
                                <span class="badge bg-secondary"><?= e($item['target_muscle'] ?? 'Full Body') ?></span>
                            </td>
                            <td>
                                <span class="badge bg-dark border border-secondary">
                                    <i class="fa-solid fa-dumbbell text-warning me-1"></i> <?= e($item['total_exercises'] ?? 0) ?> Gerakan
                                </span>
                            </td>
                            <td>
                                <?php if ($item['status'] === 'active'): ?>
                                    <span class="badge badge-active">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Non-Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?= url('/admin/workouts/edit/' . $item['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus Workout"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-action="<?= url('/admin/workouts/delete/' . $item['id']) ?>"
                                        data-title="Hapus Program Workout"
                                        data-name="Program <?= e($item['name']) ?>">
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
