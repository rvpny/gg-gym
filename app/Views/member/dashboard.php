<?php
/** @var string $title */
/** @var array{name: string, phone: ?string, email: ?string, status: string, is_expired: int, streak_count: int, membership_name: ?string, membership_price: ?float, membership_duration: ?int, days_remaining: ?int, start_date: ?string, end_date: ?string, activated_at: ?string, last_workout_date: ?string} $member */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Dashboard Member - Guntur Geni Gym') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bs-secondary-color: #adb5bd;
        }

        body {
            background: linear-gradient(135deg, #0d0e12 0%, #171a22 100%);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: #f1faee;
        }

        .member-nav {
            background-color: #14171e;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 1rem 0;
        }
        .brand-title {
            font-family: 'Barlow Condensed', sans-serif;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 1px;
            font-size: 1.4rem;
            color: #fff;
            margin: 0;
            text-decoration: none;
        }
        .brand-title span { color: #dc2626; }

        .member-card {
            background-color: #1b2029;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.6);
        }

        .member-avatar {
            background-color: rgba(220, 38, 38, 0.15);
            color: #dc2626;
            border: 1px solid rgba(220, 38, 38, 0.4);
            border-radius: 50%;
            width: 72px;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.8rem;
        }

        .badge-member-active {
            background-color: rgba(34, 197, 94, 0.18);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.4);
        }
        .badge-member-inactive {
            background-color: rgba(220, 38, 38, 0.18);
            color: #ff6b6b;
            border: 1px solid rgba(220, 38, 38, 0.4);
        }
        .badge-member-warn {
            background-color: rgba(245, 158, 11, 0.18);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.4);
        }

        .stat-box {
            background-color: rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1rem;
        }
    </style>
</head>
<body>

    <nav class="member-nav">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="<?= url('/') ?>" class="brand-title">GUNTUR GENI <span>GYM</span></a>
            <div class="d-flex align-items-center gap-3">
                <a href="<?= url('/member/dashboard') ?>" class="text-white text-decoration-none small fw-bold d-none d-sm-inline">Dashboard</a>
                <a href="<?= url('/member/workouts') ?>" class="text-muted text-decoration-none small d-none d-sm-inline">Program</a>
                <a href="<?= url('/member/stats') ?>" class="text-muted text-decoration-none small d-none d-sm-inline">Stats</a>
                <form action="<?= url('/member/logout') ?>" method="POST" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
        <?php foreach (get_flashes() as $type => $message): ?>
            <?php
                $bgClass = match ($type) {
                    'success' => 'bg-success text-white',
                    'error', 'danger' => 'bg-danger text-white',
                    'warning' => 'bg-warning text-dark',
                    default => 'bg-dark text-white'
                };
                $iconClass = match ($type) {
                    'success' => 'fa-solid fa-circle-check text-white',
                    'error', 'danger' => 'fa-solid fa-triangle-exclamation text-white',
                    'warning' => 'fa-solid fa-circle-exclamation text-dark',
                    default => 'fa-solid fa-bell text-white'
                };
                $titleText = match ($type) {
                    'success' => 'Berhasil',
                    'error', 'danger' => 'Gagal',
                    'warning' => 'Peringatan',
                    default => 'Notifikasi'
                };
                $isDarkBg = !in_array($type, ['warning', 'info']);
            ?>
            <div class="toast align-items-center <?= $bgClass ?> border-0 shadow-lg mb-2" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4500" data-bs-autohide="true">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center gap-3 py-3 px-3 fs-6">
                        <i class="<?= $iconClass ?> fa-xl"></i>
                        <div>
                            <strong class="d-block small text-uppercase fw-bold" style="letter-spacing: 0.5px; opacity: 0.9;"><?= e($titleText) ?></strong>
                            <span><?= e($message) ?></span>
                        </div>
                    </div>
                    <button type="button" class="btn-close <?= $isDarkBg ? 'btn-close-white' : '' ?> me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <main class="container py-5">
        <div class="row g-4 justify-content-center">
            <div class="col-12 col-lg-9">

                <?php if (!empty($member['is_expired'])): ?>
                    <div class="member-card p-3 mb-4" style="border-color: rgba(245, 158, 11, 0.4); background: linear-gradient(135deg, rgba(245, 158, 11, 0.08), rgba(245, 158, 11, 0.03));">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <i class="fa-solid fa-triangle-exclamation fa-xl" style="color: #f59e0b;"></i>
                                <div>
                                    <strong class="text-white">Membership Kedaluwarsa</strong>
                                    <div class="small text-muted">Progress latihan Anda tersimpan. Perpanjang untuk melanjutkan latihan.</div>
                                </div>
                            </div>
                            <a href="https://wa.me/6285866330781?text=Halo%20Guntur%20Geni%20Gym%2C%20saya%20ingin%20memperpanjang%20membership." target="_blank" class="btn btn-sm fw-bold" style="background: rgba(245, 158, 11, 0.2); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.5);">
                                <i class="fa-brands fa-whatsapp me-1"></i> Perpanjang via WhatsApp
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Profile header card -->
                <div class="member-card p-4 mb-4">
                    <div class="d-flex flex-column flex-sm-row align-items-center gap-3">
                        <div class="member-avatar"><?= e(strtoupper(substr($member['name'], 0, 1))) ?></div>
                        <div class="text-center text-sm-start flex-grow-1">
                            <h4 class="fw-bold mb-1"><?= e($member['name']) ?></h4>
                            <div class="d-flex flex-wrap justify-content-center text-sm-start gap-2 align-items-center">
                                <span class="text-muted small">
                                    <i class="fa-solid fa-phone me-1"></i><?= e($member['phone'] ?? '-') ?>
                                </span>
                                <?php if (!empty($member['email'])): ?>
                                    <span class="text-muted small">
                                        <i class="fa-solid fa-envelope me-1"></i><?= e($member['email']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ($member['status'] === 'active'): ?>
                            <span class="badge badge-member-active fs-6 py-2 px-3">
                                <i class="fa-solid fa-circle-check me-1"></i> Akun Aktif
                            </span>
                        <?php else: ?>
                            <span class="badge badge-member-inactive fs-6 py-2 px-3">
                                <i class="fa-solid fa-circle-xmark me-1"></i> Akun Non-Aktif
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <a href="<?= url('/member/workouts') ?>" class="member-card p-3 text-decoration-none d-block" style="transition: border-color 0.2s ease;" onmouseover="this.style.borderColor='rgba(220, 38, 38, 0.4)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.08)'">
                            <i class="fa-solid fa-dumbbell fa-2x mb-2" style="color: #dc2626;"></i>
                            <h6 class="fw-bold text-white mb-1">Program Latihan</h6>
                            <small class="text-muted">Lihat & mulai program</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= url('/member/stats') ?>" class="member-card p-3 text-decoration-none d-block" style="transition: border-color 0.2s ease;" onmouseover="this.style.borderColor='rgba(245,158,11,0.4)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.08)'">
                            <i class="fa-solid fa-fire-flame-curved fa-2x mb-2" style="color: #f59e0b;"></i>
                            <h6 class="fw-bold text-white mb-1">Streak & Stats</h6>
                            <small class="text-muted">Lihat progress latihan</small>
                        </a>
                    </div>
                </div>

                <!-- Streak Card -->
                <div class="member-card p-4 mb-4" style="background: linear-gradient(135deg, rgba(220, 38, 38, 0.1), rgba(220, 38, 38, 0.03)); border-color: rgba(220, 38, 38, 0.25);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-fire-flame-curved fa-2x" style="color: #dc2626;"></i>
                            <div>
                                <div class="fw-bold text-white">Streak Saat Ini</div>
                                <small class="text-muted">Teruskan semangat latihan Anda!</small>
                            </div>
                        </div>
                        <div class="text-end">
                            <span style="font-family: 'Barlow Condensed', sans-serif; font-size: 2.2rem; font-weight: 900; line-height: 1; color: #dc2626;"><?= (int) ($member['streak_count'] ?? 0) ?></span>
                            <div class="text-muted" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.08em;">Hari</div>
                        </div>
                    </div>
                </div>

                <!-- Membership card -->
                <div class="member-card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-25 mb-3 pb-2 flex-wrap gap-2">
                        <h5 class="fw-bold mb-0">
                            <i class="fa-solid fa-id-card me-2 text-danger"></i>Status Paket Membership
                        </h5>

                        <?php if (!empty($member['membership_name'])): ?>
                            <?php if ($member['is_expired']): ?>
                                <span class="badge badge-member-inactive fs-6 py-2 px-3">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> EXPIRED (<?= abs((int) $member['days_remaining']) ?> Hari Lalu)
                                </span>
                            <?php elseif (isset($member['days_remaining'])): ?>
                                <?php if ($member['days_remaining'] <= 7): ?>
                                    <span class="badge badge-member-warn fs-6 py-2 px-3">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i> Sisa <?= e($member['days_remaining']) ?> Hari
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-member-active fs-6 py-2 px-3">
                                        <i class="fa-solid fa-circle-check me-1"></i> Sisa <?= e($member['days_remaining']) ?> Hari
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($member['membership_name'])): ?>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <div class="stat-box h-100">
                                    <span class="text-muted small text-uppercase d-block">Nama Paket</span>
                                    <h4 class="text-white fw-bold mt-1 mb-0"><?= e($member['membership_name']) ?></h4>
                                    <small class="text-danger fw-semibold">
                                        Rp <?= number_format((float) $member['membership_price'], 0, ',', '.') ?>
                                        (<?= e($member['membership_duration']) ?> Hari)
                                    </small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="stat-box h-100">
                                    <span class="text-muted small d-block">Tanggal Mulai</span>
                                    <span class="text-white fw-bold">
                                        <?= $member['start_date'] ? date('d F Y', strtotime($member['start_date'])) : '-' ?>
                                    </span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="stat-box h-100">
                                    <span class="text-muted small d-block">Berakhir</span>
                                    <span class="text-white fw-bold">
                                        <?= $member['end_date'] ? date('d F Y', strtotime($member['end_date'])) : '-' ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fa-solid fa-id-card-clip text-muted fa-2x mb-2"></i>
                            <p class="text-muted mb-2">Anda belum memiliki paket membership.</p>
                            <span class="small text-muted">Silakan hubungi admin gym untuk informasi pendaftaran.</span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Account activation status -->
                <div class="member-card p-4">
                    <h5 class="fw-bold mb-3 border-bottom border-secondary border-opacity-25 pb-2">
                        <i class="fa-solid fa-user-lock me-2 text-info"></i>Status Akun Website
                    </h5>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <?php if (!empty($member['activated_at'])): ?>
                            <span class="badge badge-member-active py-2 px-3">
                                <i class="fa-solid fa-circle-check me-1"></i> Sudah Diaktivasi
                            </span>
                            <small class="text-muted"><?= date('d F Y, H:i', strtotime($member['activated_at'])) ?></small>
                        <?php else: ?>
                            <span class="badge badge-member-warn py-2 px-3">
                                <i class="fa-solid fa-hourglass-half me-1"></i> Belum Diaktivasi
                            </span>
                            <small class="text-muted">Gunakan kode aktivasi dari admin gym.</small>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toastElList = [].slice.call(document.querySelectorAll('.toast'));
            toastElList.forEach(function (toastEl) {
                const toast = new bootstrap.Toast(toastEl, { delay: 4500 });
                toast.show();
            });
        });
    </script>
</body>
</html>