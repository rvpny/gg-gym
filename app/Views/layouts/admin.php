<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Admin Panel - Guntur Geni Gym') ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & FontAwesome Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg-body: #757678;
            --bg-sidebar: #303031;
            --bg-card: #9d9ea0;
            --bg-card-hover: #86878c;
            --border-color: rgba(255, 255, 255, 0.08);
            --color-primary: #e63946;
            --color-gold: #ffb703;
            --text-main: #f1faee;
            --text-muted: #d8d9da;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .admin-sidebar {
            width: 260px;
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid var(--border-color);
            font-family: 'Barlow Condensed', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 1.35rem;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-brand span {
            color: var(--color-primary);
        }

        .sidebar-nav {
            padding: 1.25rem 0.75rem;
            flex-grow: 1;
            overflow-y: auto;
        }

        .nav-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            padding: 0.5rem 0.75rem;
            font-weight: 700;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.75rem 1rem;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
            transition: all 0.2s ease;
        }

        .sidebar-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.05);
        }

        .sidebar-link.active {
            color: #fff;
            background-color: var(--color-primary);
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border-color);
            background-color: rgba(0, 0, 0, 0.2);
        }

        /* Main Content Wrapper */
        .admin-main {
            margin-left: 260px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Topbar */
        .admin-topbar {
            height: 64px;
            background-color: var(--bg-sidebar);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .admin-content {
            padding: 2rem;
            flex-grow: 1;
        }

        /* Cards & Tables */
        .card-custom {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
        }

        .table-dark-custom {
            --bs-table-bg: var(--bg-card);
            --bs-table-border-color: var(--border-color);
            color: var(--text-main);
            border-radius: 8px;
            overflow: hidden;
        }

        .table-dark-custom th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            background-color: rgba(0, 0, 0, 0.3);
            border-bottom: 2px solid var(--border-color);
            padding: 1rem;
        }

        .table-dark-custom td {
            padding: 1rem;
            vertical-align: middle;
        }

        /* Badges & Buttons */
        .btn-primary-custom {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
            color: #fff;
            font-weight: 600;
            border-radius: 6px;
            padding: 0.5rem 1.25rem;
            transition: all 0.2s ease;
        }

        .btn-primary-custom:hover {
            background-color: #d00000;
            border-color: #d00000;
            color: #fff;
        }

        .badge-active {
            background-color: rgba(46, 196, 182, 0.15);
            color: #2ec4b6;
            border: 1px solid rgba(46, 196, 182, 0.3);
        }

        .badge-inactive {
            background-color: rgba(230, 57, 70, 0.15);
            color: #e63946;
            border: 1px solid rgba(230, 57, 70, 0.3);
        }

        .badge-unread {
            background-color: rgba(255, 183, 3, 0.15);
            color: #ffb703;
            border: 1px solid rgba(255, 183, 3, 0.3);
        }

        /* Form elements */
        .form-control-custom, .form-select-custom {
            background-color: #111317;
            border: 1px solid var(--border-color);
            color: #fff;
            border-radius: 8px;
            padding: 0.65rem 1rem;
        }

        .form-control-custom:focus, .form-select-custom:focus {
            background-color: #111317;
            border-color: var(--color-primary);
            color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(230, 57, 70, 0.25);
        }

        @media (max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="<?= url('/admin') ?>" class="sidebar-brand">
            <i class="fa-solid fa-dumbbell text-danger"></i>
            <div>Guntur Geni <span>Gym</span></div>
        </a>

        <div class="sidebar-nav">
            <div class="nav-section-title">Menu Utama</div>
            <a href="<?= url('/admin') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= url('/admin/members') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'members' ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i>
                <span>Data Member</span>
            </a>

            <div class="nav-section-title mt-3">Konten & Program</div>
            <a href="<?= url('/admin/memberships') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'memberships' ? 'active' : '' ?>">
                <i class="fa-solid fa-id-card"></i>
                <span>Membership</span>
            </a>
            <a href="<?= url('/admin/workouts') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'workouts' ? 'active' : '' ?>">
                <i class="fa-solid fa-fire-flame-curved"></i>
                <span>Workouts</span>
            </a>
            <a href="<?= url('/admin/exercises') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'exercises' ? 'active' : '' ?>">
                <i class="fa-solid fa-person-running"></i>
                <span>Database Exercise</span>
            </a>
            <a href="<?= url('/admin/gallery') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'gallery' ? 'active' : '' ?>">
                <i class="fa-solid fa-images"></i>
                <span>Galeri & Fasilitas</span>
            </a>

            <div class="nav-section-title mt-3">Interaksi</div>
            <a href="<?= url('/admin/messages') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'messages' ? 'active' : '' ?>">
                <i class="fa-solid fa-envelope"></i>
                <span>Pesan Masuk</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted d-block" style="font-size: 0.75rem;">Login sebagai:</small>
                    <span class="fw-bold text-white small"><?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
                </div>
                <a href="<?= url('/admin/logout') ?>" class="btn btn-sm btn-outline-danger" title="Logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="admin-main">
        <!-- Topbar -->
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h5 class="mb-0 fw-bold font-monospace text-white" style="font-size: 1.1rem;">
                    <?= e($title ?? 'Admin Dashboard') ?>
                </h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="<?= url('/') ?>" target="_blank" class="btn btn-outline-light btn-sm">
                    <i class="fa-solid fa-globe me-1"></i> Lihat Web Publik
                </a>
                <a href="<?= url('/admin/logout') ?>" class="btn btn-danger btn-sm">
                    <i class="fa-solid fa-power-off me-1"></i> Logout
                </a>
            </div>
        </header>

        <!-- Centralized Bootstrap Toast Notification Container -->
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
            <?php foreach (get_flashes() as $type => $message): ?>
                <?php
                    $bgClass = match ($type) {
                        'success' => 'bg-success text-white',
                        'error', 'danger' => 'bg-danger text-white',
                        'warning' => 'bg-warning text-dark',
                        'info' => 'bg-info text-dark',
                        default => 'bg-dark text-white'
                    };
                    $iconClass = match ($type) {
                        'success' => 'fa-solid fa-circle-check text-white',
                        'error', 'danger' => 'fa-solid fa-triangle-exclamation text-white',
                        'warning' => 'fa-solid fa-circle-exclamation text-dark',
                        'info' => 'fa-solid fa-circle-info text-dark',
                        default => 'fa-solid fa-bell text-white'
                    };
                    $titleText = match ($type) {
                        'success' => 'Berhasil',
                        'error', 'danger' => 'Gagal / Kesalahan',
                        'warning' => 'Perhatian',
                        'info' => 'Informasi',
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

        <!-- Content Body -->
        <main class="admin-content">
            <!-- Rendered Dynamic Content -->
            <?= $content ?? '' ?>
        </main>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Toast Auto-init Script -->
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
