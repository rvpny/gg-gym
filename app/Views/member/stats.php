<?php
/** @var string $title */
/** @var array{name: string, streak_count: int, last_workout_date: ?string, is_expired: int, membership_name: ?string, days_remaining: ?int} $member */
/** @var array<int, array{user_workout_id: int, workout_name: string, total_exercises: int, completed_exercises: int, status: string, is_primary: int}> $progress */
/** @var int $totalCompleted */
/** @var int $totalWorkouts */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Streak & Stats - Guntur Geni Gym') ?></title>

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

        .streak-card {
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.12), rgba(220, 38, 38, 0.05));
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
        }

        .streak-number {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 4.5rem;
            font-weight: 900;
            line-height: 1;
            color: #dc2626;
        }

        .stat-box {
            background-color: rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1.25rem;
            text-align: center;
        }

        .stat-number {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2.2rem;
            font-weight: 900;
            line-height: 1;
            color: #fff;
        }

        .progress-bar-custom {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            border-radius: 999px;
        }
        .progress-custom {
            background-color: rgba(255, 255, 255, 0.08);
            border-radius: 999px;
            height: 8px;
        }

        .badge-member-active {
            background-color: rgba(34, 197, 94, 0.18);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.4);
        }
        .badge-member-warn {
            background-color: rgba(245, 158, 11, 0.18);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.4);
        }
        .badge-member-primary {
            background-color: rgba(220, 38, 38, 0.18);
            color: #f87171;
            border: 1px solid rgba(220, 38, 38, 0.4);
        }
    </style>
</head>
<body>

    <nav class="member-nav">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="<?= url('/') ?>" class="brand-title">GUNTUR GENI <span>GYM</span></a>
            <div class="d-flex align-items-center gap-3">
                <a href="<?= url('/member/dashboard') ?>" class="text-muted text-decoration-none small d-none d-sm-inline">Dashboard</a>
                <a href="<?= url('/member/workouts') ?>" class="text-muted text-decoration-none small d-none d-sm-inline">Program</a>
                <a href="<?= url('/member/stats') ?>" class="text-white text-decoration-none small fw-bold d-none d-sm-inline">Stats</a>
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
        <?php if (!empty($member['is_expired'])): ?>
            <div class="row justify-content-center mb-4">
                <div class="col-12 col-lg-9">
                    <div class="member-card p-3" style="border-color: rgba(245, 158, 11, 0.4); background: linear-gradient(135deg, rgba(245, 158, 11, 0.08), rgba(245, 158, 11, 0.03));">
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
                </div>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <h4 class="fw-bold mb-4">
                    <i class="fa-solid fa-fire me-2 text-danger"></i>Streak & Statistik
                </h4>

                <div class="row g-4 mb-4">
                    <div class="col-12 col-md-5">
                        <div class="streak-card h-100">
                            <div class="mb-2">
                                <i class="fa-solid fa-fire-flame-curved fa-2x" style="color: #dc2626;"></i>
                            </div>
                            <div class="streak-number"><?= (int) ($member['streak_count'] ?? 0) ?></div>
                            <div class="text-uppercase fw-bold mt-1" style="font-size: 0.8rem; letter-spacing: 0.1em; color: #94a1b2;">
                                Hari Streak
                            </div>
                            <small class="text-muted d-block mt-2" style="font-size: 0.78rem;">
                                <i class="fa-solid fa-calendar-day me-1"></i>
                                Terakhir latihan: <?= ($member['last_workout_date'] ?? null) ? date('d M Y', strtotime($member['last_workout_date'])) : 'Belum pernah' ?>
                            </small>
                        </div>
                    </div>
                    <div class="col-12 col-md-7">
                        <div class="row g-3 h-100">
                            <div class="col-6">
                                <div class="stat-box h-100 d-flex flex-column justify-content-center">
                                    <div class="stat-number" style="color: #dc2626;"><?= $totalCompleted ?></div>
                                    <small class="text-muted text-uppercase fw-bold mt-1" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                                        Exercise Selesai
                                    </small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box h-100 d-flex flex-column justify-content-center">
                                    <div class="stat-number" style="color: #f59e0b;"><?= $totalWorkouts ?></div>
                                    <small class="text-muted text-uppercase fw-bold mt-1" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                                        Program Diikuti
                                    </small>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="stat-box d-flex align-items-center justify-content-between">
                                    <div>
                                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.08em;">Status Membership</small>
                                    </div>
                                    <?php if (!empty($member['membership_name'])): ?>
                                        <?php if (!empty($member['is_expired'])): ?>
                                            <span class="badge badge-member-warn py-2 px-3">
                                                <i class="fa-solid fa-circle-xmark me-1"></i> EXPIRED
                                            </span>
                                        <?php elseif (isset($member['days_remaining']) && $member['days_remaining'] <= 7): ?>
                                            <span class="badge badge-member-warn py-2 px-3">
                                                Sisa <?= e($member['days_remaining']) ?> Hari
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-member-active py-2 px-3">
                                                <i class="fa-solid fa-circle-check me-1"></i> Aktif
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge badge-member-warn py-2 px-3">
                                            Belum ada paket
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="member-card p-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fa-solid fa-chart-bar me-2 text-danger"></i>Progress per Program
                    </h5>

                    <?php if (empty($progress)): ?>
                        <div class="text-center py-4">
                            <i class="fa-solid fa-dumbbell text-muted fa-2x mb-2"></i>
                            <p class="text-muted mb-2">Belum ada program yang diikuti.</p>
                            <a href="<?= url('/member/workouts') ?>" class="btn btn-sm" style="background: linear-gradient(135deg, #dc2626, #b91c1c); color: #fff; border: none; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em;">
                                <i class="fa-solid fa-play me-1"></i> Mulai Program
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($progress as $p): ?>
                                <?php
                                    $total = (int) $p['total_exercises'];
                                    $completed = (int) $p['completed_exercises'];
                                    $pct = $total > 0 ? round(($completed / $total) * 100) : 0;
                                    $isActive = $p['status'] === 'active';
                                    $isLocked = $p['status'] === 'locked';
                                    $isDone = $p['status'] === 'completed';
                                ?>
                                <a href="<?= url('/member/workouts/' . $p['user_workout_id']) ?>" class="text-decoration-none" style="color: inherit;">
                                    <div class="p-3" style="background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.06); border-radius: 12px; transition: border-color 0.2s ease;" onmouseover="this.style.borderColor='rgba(220, 38, 38, 0.4)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.06)'">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <h6 class="fw-bold text-white mb-0"><?= e($p['workout_name']) ?></h6>
                                                <?php if (!empty($p['is_primary'])): ?>
                                                    <span class="badge badge-member-primary py-1 px-2" style="font-size: 0.65rem;">
                                                        <i class="fa-solid fa-star me-1"></i> Utama
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <small class="text-muted fw-bold"><?= $completed ?>/<?= $total ?></small>
                                                <?php if ($isActive): ?>
                                                    <span class="badge badge-member-active py-1 px-2" style="font-size: 0.65rem;">Aktif</span>
                                                <?php elseif ($isLocked): ?>
                                                    <span class="badge badge-member-warn py-1 px-2" style="font-size: 0.65rem;">
                                                        <i class="fa-solid fa-lock me-1"></i> Locked
                                                    </span>
                                                <?php elseif ($isDone): ?>
                                                    <span class="badge py-1 px-2" style="font-size: 0.65rem; background: rgba(34, 197, 94, 0.15); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.4);">
                                                        <i class="fa-solid fa-check me-1"></i> Selesai
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="progress-custom">
                                            <div class="progress-bar-custom h-100" style="width: <?= $pct ?>%;"></div>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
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
