<div class="row g-4 mb-4">
    <!-- Stat 1: Memberships -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Paket Membership</span>
                    <h2 class="mt-2 mb-0 fw-bold text-white"><?= e($stats['total_memberships'] ?? 0) ?></h2>
                </div>
                <div class="p-3 bg-danger bg-opacity-10 text-danger rounded-3">
                    <i class="fa-solid fa-id-card fa-xl"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary border-opacity-25">
                <a href="<?= url('/admin/memberships') ?>" class="text-decoration-none small text-danger fw-semibold">
                    Kelola Membership <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 2: Trainers -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Layanan Trainer</span>
                    <h2 class="mt-2 mb-0 fw-bold text-white"><?= e($stats['total_trainers'] ?? 0) ?></h2>
                </div>
                <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3">
                    <i class="fa-solid fa-person-chalkboard fa-xl"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary border-opacity-25">
                <a href="<?= url('/admin/trainers') ?>" class="text-decoration-none small text-primary fw-semibold">
                    Kelola Trainer <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 3: Exercises -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Database Latihan</span>
                    <h2 class="mt-2 mb-0 fw-bold text-white"><?= e($stats['total_exercises'] ?? 0) ?></h2>
                </div>
                <div class="p-3 bg-info bg-opacity-10 text-info rounded-3">
                    <i class="fa-solid fa-person-running fa-xl"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary border-opacity-25">
                <a href="<?= url('/admin/exercises') ?>" class="text-decoration-none small text-info fw-semibold">
                    Kelola Latihan <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 4: Messages -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card-custom h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Pesan Masuk</span>
                    <h2 class="mt-2 mb-0 fw-bold text-white">
                        <?= e($stats['total_messages'] ?? 0) ?>
                        <?php if (!empty($stats['unread_messages'])): ?>
                            <span class="badge badge-unread ms-1 fs-6"><?= e($stats['unread_messages']) ?> Baru</span>
                        <?php endif; ?>
                    </h2>
                </div>
                <div class="p-3 bg-success bg-opacity-10 text-success rounded-3">
                    <i class="fa-solid fa-envelope fa-xl"></i>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top border-secondary border-opacity-25">
                <a href="<?= url('/admin/messages') ?>" class="text-decoration-none small text-success fw-semibold">
                    Lihat Kotak Masuk <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Recent Messages -->
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-white mb-0">Pesan Pengunjung Terbaru</h5>
                <a href="<?= url('/admin/messages') ?>" class="btn btn-outline-light btn-sm">Lihat Semua</a>
            </div>

            <?php if (empty($recentMessages)): ?>
                <div class="text-center py-4">
                    <i class="fa-solid fa-envelope-open text-muted fa-2x mb-2 d-block"></i>
                    <p class="text-muted small mb-0">Belum ada pesan kontak dari pengunjung.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark-custom table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Pengirim</th>
                                <th>Subjek</th>
                                <th>Status</th>
                                <th>Waktu</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentMessages as $msg): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-white"><?= e($msg['name']) ?></div>
                                        <small class="text-muted"><?= e($msg['email'] ?? $msg['phone'] ?? '-') ?></small>
                                    </td>
                                    <td><?= e($msg['subject'] ?? 'Pesan Kontak') ?></td>
                                    <td>
                                        <?php if ($msg['status'] === 'unread'): ?>
                                            <span class="badge badge-unread">Belum Dibaca</span>
                                        <?php else: ?>
                                            <span class="badge badge-active">Dibaca</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small"><?= e($msg['created_at'] ? date('d M Y H:i', strtotime($msg['created_at'])) : '-') ?></td>
                                    <td class="text-end">
                                        <a href="<?= url('/admin/messages/view/' . $msg['id']) ?>" class="btn btn-sm btn-outline-light">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card-custom h-100">
            <h5 class="fw-bold text-white mb-3">Aksi Cepat</h5>
            <div class="d-grid gap-2">
                <a href="<?= url('/admin/memberships/create') ?>" class="btn btn-outline-light text-start p-3">
                    <i class="fa-solid fa-plus text-danger me-2"></i> Tambah Paket Membership
                </a>
                <a href="<?= url('/admin/trainers/create') ?>" class="btn btn-outline-light text-start p-3">
                    <i class="fa-solid fa-plus text-primary me-2"></i> Tambah Trainer Baru
                </a>
                <a href="<?= url('/admin/workouts/create') ?>" class="btn btn-outline-light text-start p-3">
                    <i class="fa-solid fa-plus text-warning me-2"></i> Buat Program Workout Baru
                </a>
                <a href="<?= url('/admin/exercises/create') ?>" class="btn btn-outline-light text-start p-3">
                    <i class="fa-solid fa-plus text-info me-2"></i> Tambah Gerakan Exercise
                </a>
            </div>
        </div>
    </div>
</div>
