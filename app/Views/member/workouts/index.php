<?php
/** @var string $title */
/** @var bool $isExpired */
/** @var array<int, array{id: int, name: string, description: ?string, target_muscle: ?string, total_exercises: int}> $workouts */
/** @var array<int, array{id: int, workout_id: int, status: string, is_primary: int, completed_exercises: int}> $userWorkouts */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Program Latihan - Guntur Geni Gym') ?></title>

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
        .badge-member-primary {
            background-color: rgba(220, 38, 38, 0.18);
            color: #f87171;
            border: 1px solid rgba(220, 38, 38, 0.4);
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

        .workout-card-link {
            text-decoration: none;
            color: inherit;
            transition: border-color 0.28s ease, transform 0.28s ease, box-shadow 0.28s ease;
        }
        .workout-card-link:hover {
            border-color: #dc2626 !important;
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4), 0 4px 16px rgba(220, 38, 38, 0.15);
        }

        .program-icon-box {
            width: 48px;
            height: 48px;
            background: rgba(220, 38, 38, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.4);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dc2626;
            margin-bottom: 16px;
        }

        .nav-link-active {
            color: #fff !important;
            border-bottom: 2px solid #dc2626;
        }
    </style>
</head>
<body>

    <nav class="member-nav">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="<?= url('/') ?>" class="brand-title">GUNTUR GENI <span>GYM</span></a>
            <div class="d-flex align-items-center gap-3">
                <a href="<?= url('/member/dashboard') ?>" class="text-muted text-decoration-none small d-none d-sm-inline">Dashboard</a>
                <a href="<?= url('/member/workouts') ?>" class="text-white text-decoration-none small fw-bold d-none d-sm-inline">Program</a>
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
        <?php if ($isExpired): ?>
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">
                        <i class="fa-solid fa-dumbbell me-2 text-danger"></i>Program Latihan
                    </h4>
                    <span class="text-muted small"><?= count($workouts) ?> program tersedia</span>
                </div>

                <div class="row g-4">
                    <?php foreach ($workouts as $w): ?>
                        <?php
                            $userW = null;
                            foreach ($userWorkouts as $uw) {
                                if ((int) $uw['workout_id'] === (int) $w['id']) {
                                    $userW = $uw;
                                    break;
                                }
                            }
                            $joined = $userW !== null;
                            $isActive = $joined && $userW['status'] === 'active';
                            $isLocked = $joined && $userW['status'] === 'locked';
                            $total = (int) ($w['total_exercises'] ?? 0);
                            $completed = $joined ? (int) $userW['completed_exercises'] : 0;
                            $pct = $total > 0 ? round(($completed / $total) * 100) : 0;
                        ?>
                        <div class="col-12">
                            <a href="<?= url('/member/workouts/' . $w['id']) ?>" class="member-card workout-card-link p-4 d-block">
                                <div class="d-flex flex-column flex-sm-row align-items-start gap-3">
                                    <div class="program-icon-box flex-shrink-0">
                                        <i class="fa-solid fa-fire fa-lg"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <h5 class="fw-bold text-white mb-0"><?= e($w['name']) ?></h5>
                                            <?php if ($joined && !empty($userW['is_primary'])): ?>
                                                <span class="badge badge-member-primary py-1 px-2">
                                                    <i class="fa-solid fa-star me-1"></i> Utama
                                                </span>
                                            <?php endif; ?>
                                            <?php if ($isActive): ?>
                                                <span class="badge badge-member-active py-1 px-2">Aktif</span>
                                            <?php elseif ($isLocked): ?>
                                                <span class="badge badge-member-warn py-1 px-2">
                                                    <i class="fa-solid fa-lock me-1"></i> Locked
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-muted mb-2" style="font-size: 0.9rem;">
                                            <?= e($w['description'] ?? 'Program latihan intensif untuk hasil fisik optimal.') ?>
                                        </p>
                                        <div class="d-flex flex-wrap gap-3 align-items-center mb-3" style="font-size: 0.8rem;">
                                            <span class="text-muted">
                                                <i class="fa-solid fa-bullseye me-1"></i><?= e($w['target_muscle'] ?? 'Target Khusus') ?>
                                            </span>
                                            <span class="text-muted">
                                                <i class="fa-solid fa-layer-group me-1"></i><?= $total ?> Gerakan
                                            </span>
                                        </div>
                                        <?php if ($joined): ?>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress-custom flex-grow-1">
                                                    <div class="progress-bar-custom h-100" style="width: <?= $pct ?>%;"></div>
                                                </div>
                                                <small class="text-muted fw-bold" style="white-space: nowrap;"><?= $completed ?>/<?= $total ?></small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-shrink-0 d-none d-sm-block">
                                        <i class="fa-solid fa-chevron-right text-muted"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (empty($workouts)): ?>
                    <div class="member-card p-5 text-center">
                        <i class="fa-solid fa-dumbbell text-muted fa-3x mb-3"></i>
                        <h5 class="fw-bold text-white mb-2">Belum Ada Program</h5>
                        <p class="text-muted">Admin gym belum membuat program latihan. Silakan hubungi admin.</p>
                    </div>
                <?php endif; ?>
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
