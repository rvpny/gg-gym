<?php
/** @var string $title */
/** @var bool $isExpired */
/** @var array{id: int, name: string, description: ?string, target_muscle: ?string} $workout */
/** @var array{id: int, workout_id: int, status: string, is_primary: int}|null $userWorkout */
/** @var array<int, array{exercise_id: int, exercise_name: string, exercise_image: ?string, target_muscle: ?string, sets: ?string, reps: ?string, duration_seconds: ?int, video_url: ?string}> $exercises */
/** @var int[] $completedIds */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>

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
            height: 10px;
        }

        .exercise-item {
            background-color: #0d0e12;
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 8px;
            padding: 1rem 1.25rem;
            transition: border-color 0.2s ease;
        }
        .exercise-item:hover {
            border-color: rgba(255, 255, 255, 0.15);
        }
        .exercise-item.completed {
            border-color: rgba(34, 197, 94, 0.3);
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.05), rgba(34, 197, 94, 0.02));
        }
        .exercise-item.locked {
            opacity: 0.55;
        }

        .exercise-check {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }
        .exercise-check:hover {
            border-color: #22c55e;
        }
        .exercise-check.checked {
            background: #22c55e;
            border-color: #22c55e;
        }
        .exercise-check.disabled {
            cursor: not-allowed;
            opacity: 0.4;
        }

        .exercise-thumb {
            width: 80px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }
        .exercise-thumb-placeholder {
            width: 80px;
            height: 60px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            flex-shrink: 0;
        }

        .video-link {
            color: #dc2626;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: color 0.2s ease;
        }
        .video-link:hover {
            color: #ff6b6b;
        }

        .program-icon-box {
            width: 56px;
            height: 56px;
            background: rgba(220, 38, 38, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.4);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dc2626;
        }

        .btn-join {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            border: none;
            color: #fff;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.85rem 2rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .btn-join:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(220, 38, 38, 0.3);
            color: #fff;
        }

        .form-control-dark {
            background-color: #0d0e12;
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #fff;
            border-radius: 8px;
        }
        .form-control-dark:focus {
            background-color: #0d0e12;
            border-color: #dc2626;
            color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(220, 38, 38, 0.25);
        }

        .modal-content {
            background-color: #14171e;
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #f1faee;
        }
        .modal-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .modal-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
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

                <div class="mb-4">
                    <a href="<?= url('/member/workouts') ?>" class="text-muted text-decoration-none small">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Program
                    </a>
                </div>

                <div class="member-card p-4 mb-4">
                    <div class="d-flex flex-column flex-sm-row align-items-start gap-3">
                        <div class="program-icon-box flex-shrink-0" style="width: 56px; height: 56px;">
                            <i class="fa-solid fa-fire fa-xl"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <h4 class="fw-bold text-white mb-0"><?= e($workout['name']) ?></h4>
                                <?php if ($userWorkout): ?>
                                    <?php if (!empty($userWorkout['is_primary'])): ?>
                                        <span class="badge badge-member-primary py-1 px-2">
                                            <i class="fa-solid fa-star me-1"></i> Program Utama
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($userWorkout['status'] === 'active'): ?>
                                        <span class="badge badge-member-active py-1 px-2">Aktif</span>
                                    <?php elseif ($userWorkout['status'] === 'locked'): ?>
                                        <span class="badge badge-member-warn py-1 px-2">
                                            <i class="fa-solid fa-lock me-1"></i> Locked
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-member-active py-1 px-2">
                                            <i class="fa-solid fa-check me-1"></i> Selesai
                                        </span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted mb-3" style="font-size: 0.95rem; line-height: 1.7;">
                                <?= e($workout['description'] ?? 'Program latihan intensif untuk hasil fisik optimal.') ?>
                            </p>
                            <div class="d-flex flex-wrap gap-4 align-items-center" style="font-size: 0.85rem;">
                                <span class="text-muted">
                                    <i class="fa-solid fa-bullseye me-1 text-danger"></i><?= e($workout['target_muscle'] ?? 'Target Khusus') ?>
                                </span>
                                <span class="text-muted">
                                    <i class="fa-solid fa-layer-group me-1 text-danger"></i><?= count($exercises) ?> Gerakan
                                </span>
                            </div>
                        </div>
                    </div>

                    <?php if ($userWorkout): ?>
                        <?php
                            $total = count($exercises);
                            $completedCount = count($completedIds);
                            $pct = $total > 0 ? round(($completedCount / $total) * 100) : 0;
                        ?>
                        <div class="mt-4 pt-3" style="border-top: 1px solid rgba(255,255,255,0.06);">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted fw-bold text-uppercase" style="letter-spacing: 0.06em;">Progress</small>
                                <small class="text-white fw-bold"><?= $completedCount ?>/<?= $total ?> selesai</small>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar-custom h-100" style="width: <?= $pct ?>%;"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!$userWorkout && !$isExpired): ?>
                    <div class="member-card p-4 text-center mb-4">
                        <i class="fa-solid fa-circle-plus text-danger fa-3x mb-3"></i>
                        <h5 class="fw-bold text-white mb-2">Belum Bergabung</h5>
                        <p class="text-muted mb-4">Gabung dengan program ini untuk mulai melatih diri.</p>
                        <button type="button" class="btn btn-join" data-bs-toggle="modal" data-bs-target="#joinModal">
                            <i class="fa-solid fa-play me-2"></i> Mulai Program
                        </button>
                    </div>
                <?php endif; ?>

                <h5 class="fw-bold mb-3">
                    <i class="fa-solid fa-list-ol me-2 text-danger"></i>Daftar Latihan
                </h5>

                <div class="d-flex flex-column gap-3 mb-5">
                    <?php if (empty($exercises)): ?>
                        <div class="member-card p-4 text-center">
                            <i class="fa-solid fa-dumbbell text-muted fa-2x mb-2"></i>
                            <p class="text-muted mb-0">Belum ada latihan dalam program ini.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($exercises as $idx => $ex): ?>
                            <?php
                                $exId = (int) $ex['exercise_id'];
                                $isDone = in_array($exId, $completedIds);
                                $canCheck = $userWorkout && $userWorkout['status'] === 'active' && !$isExpired;
                            ?>
                            <div class="exercise-item <?= $isDone ? 'completed' : '' ?> <?= ($userWorkout && $userWorkout['status'] === 'locked') ? 'locked' : '' ?>">
                                <div class="d-flex align-items-start gap-3">
                                    <?php if ($canCheck): ?>
                                        <form action="<?= url('/member/exercises/' . $exId . '/complete') ?>" method="POST" class="m-0">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="user_workout_id" value="<?= $userWorkout['id'] ?>">
                                            <button type="submit" class="exercise-check <?= $isDone ? 'checked' : '' ?>" title="<?= $isDone ? 'Batalkan' : 'Selesai' ?>">
                                                <?php if ($isDone): ?>
                                                    <i class="fa-solid fa-check text-white" style="font-size: 0.75rem;"></i>
                                                <?php endif; ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <div class="exercise-check <?= $isDone ? 'checked' : 'disabled' ?>">
                                            <?php if ($isDone): ?>
                                                <i class="fa-solid fa-check text-white" style="font-size: 0.75rem;"></i>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($ex['exercise_image'])): ?>
                                        <img src="<?= e($ex['exercise_image']) ?>" alt="<?= e($ex['exercise_name']) ?>" class="exercise-thumb">
                                    <?php else: ?>
                                        <div class="exercise-thumb-placeholder">
                                            <i class="fa-solid fa-dumbbell"></i>
                                        </div>
                                    <?php endif; ?>

                                    <div class="flex-grow-1">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <h6 class="fw-bold text-white mb-0">
                                                <span class="text-muted me-1"><?= $idx + 1 ?>.</span>
                                                <?= e($ex['exercise_name']) ?>
                                            </h6>
                                            <?php if ($isDone): ?>
                                                <span class="badge py-1 px-2" style="background: rgba(34, 197, 94, 0.15); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.4); font-size: 0.7rem;">
                                                    <i class="fa-solid fa-check me-1"></i>Selesai
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($ex['target_muscle'])): ?>
                                            <small class="text-muted d-block mb-1">
                                                <i class="fa-solid fa-bullseye me-1"></i><?= e($ex['target_muscle']) ?>
                                            </small>
                                        <?php endif; ?>
                                        <div class="d-flex flex-wrap gap-3 align-items-center" style="font-size: 0.82rem;">
                                            <?php if (!empty($ex['sets'])): ?>
                                                <span class="text-muted"><strong class="text-white"><?= e($ex['sets']) ?></strong> sets</span>
                                            <?php endif; ?>
                                            <?php if (!empty($ex['reps'])): ?>
                                                <span class="text-muted"><strong class="text-white"><?= e($ex['reps']) ?></strong> reps</span>
                                            <?php endif; ?>
                                            <?php if (!empty($ex['duration_seconds'])): ?>
                                                <span class="text-muted"><strong class="text-white"><?= e($ex['duration_seconds']) ?></strong> detik</span>
                                            <?php endif; ?>
                                            <?php if (!empty($ex['video_url'])): ?>
                                                <a href="<?= e($ex['video_url']) ?>" target="_blank" class="video-link">
                                                    <i class="fa-brands fa-youtube me-1"></i>Lihat Video
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </main>

    <?php if (!$userWorkout && !$isExpired): ?>
        <div class="modal fade" id="joinModal" tabindex="-1" aria-labelledby="joinModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="joinModalLabel">
                            <i class="fa-solid fa-dumbbell me-2 text-danger"></i>Gabung Program
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?= url('/member/workouts/' . $workout['id'] . '/start') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="modal-body">
                            <p class="text-muted mb-3">Anda akan bergabung dengan program <strong class="text-white"><?= e($workout['name']) ?></strong>.</p>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_primary" value="1" id="isPrimaryCheck">
                                <label class="form-check-label text-muted" for="isPrimaryCheck">
                                    Jadikan sebagai <strong class="text-white">program utama</strong>
                                </label>
                            </div>
                            <small class="text-muted d-block mt-2" style="font-size: 0.8rem;">
                                <i class="fa-solid fa-circle-info me-1"></i>
                                Hanya satu program utama yang aktif. Program lain tetap bisa diakses.
                            </small>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm" style="background: rgba(255,255,255,0.08); color: #94a1b2; border: 1px solid rgba(255,255,255,0.12);" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-join btn-sm">
                                <i class="fa-solid fa-play me-1"></i> Gabung Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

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
