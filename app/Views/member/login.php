<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Member Login - Guntur Geni Gym') ?></title>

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
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            color: #f1faee;
            padding: 1.5rem;
        }

        .login-card {
            background-color: #14171e;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
            width: 100%;
            max-width: 420px;
            padding: 2.5rem 2rem;
        }

        .brand-header { text-align: center; margin-bottom: 2rem; }
        .brand-title { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; font-size: 2rem; font-weight: 800; letter-spacing: 1px; margin-bottom: 0.25rem; }
        .brand-title span { color: #dc2626; }
        .brand-subtitle { color: #8d99ae; font-size: 0.9rem; }

        .form-control-dark {
            background-color: #0d0e12;
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #fff;
            padding: 0.75rem 1rem;
            border-radius: 8px;
        }
        .form-control-dark:focus {
            background-color: #0d0e12;
            border-color: #dc2626;
            color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(220, 38, 38, 0.25);
        }

        .btn-submit {
            background-color: #dc2626;
            border: none;
            color: #fff;
            font-weight: 700;
            padding: 0.85rem;
            border-radius: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            width: 100%;
            transition: all 0.2s ease;
        }
        .btn-submit:hover { background-color: #c9182b; transform: translateY(-1px); }

        .btn-outline-member {
            background-color: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #f1faee;
            font-weight: 600;
            padding: 0.85rem;
            border-radius: 8px;
            width: 100%;
            transition: all 0.2s ease;
        }
        .btn-outline-member:hover { border-color: #dc2626; color: #fff; }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="brand-header">
            <div class="mb-2">
                <i class="fa-solid fa-dumbbell text-danger fa-3x"></i>
            </div>
            <div class="brand-title">GUNTUR GENI <span>GYM</span></div>
            <div class="brand-subtitle">Member Area</div>
        </div>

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
                        'error', 'danger' => 'Gagal Masuk',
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

        <form action="<?= url('/member/login') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="identifier" class="form-label text-muted small fw-bold">EMAIL ATAU NO. WHATSAPP</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-muted">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input
                        type="text"
                        class="form-control form-control-dark"
                        id="identifier"
                        name="identifier"
                        placeholder="member@gmail.com / 08xxxx"
                        required
                        autocomplete="username"
                    >
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label text-muted small fw-bold">PASSWORD</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-muted">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input
                        type="password"
                        class="form-control form-control-dark"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Member
            </button>
        </form>

        <div class="d-grid gap-2 mt-3">
            <a href="<?= url('/member/activate') ?>" class="btn-outline-member">
                <i class="fa-solid fa-user-plus me-2"></i> Aktivasi Akun (Pertama Kali)
            </a>
        </div>

        <div class="text-center mt-4">
            <a href="<?= url('/') ?>" class="text-muted text-decoration-none small">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Website Utama
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toastElList = [].slice.call(document.querySelectorAll('.toast'));
            toastElList.map(function (toastEl) {
                const toast = new bootstrap.Toast(toastEl, { delay: 4500 });
                toast.show();
                return toast;
            });
        });
    </script>
</body>
</html>