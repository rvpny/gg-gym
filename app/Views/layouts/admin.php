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
            --bg-body: #1e2024;
            --bg-sidebar: #131518;
            --bg-card: #282b30;
            --bg-card-hover: #32363d;
            --border-color: rgba(255, 255, 255, 0.1);
            --color-primary: #dc2626;
            --color-primary-hover: #d00000;
            --color-gold: #f59e0b;
            --text-main: #f8f9fa;
            --text-muted: #adb5bd;
            --bs-secondary-color: #adb5bd;
            --shadow-card: 0 4px 18px rgba(0, 0, 0, 0.25);
            --shadow-card-hover: 0 10px 28px rgba(0, 0, 0, 0.4);

            /* ══ Bootstrap color utilities → tactical palette ══ */
            --bs-danger: #dc2626;
            --bs-danger-rgb: 220, 38, 38;
            --bs-primary: #dc2626;
            --bs-primary-rgb: 220, 38, 38;
            --bs-warning: #f59e0b;
            --bs-warning-rgb: 245, 158, 11;
            --bs-success: #22c55e;
            --bs-success-rgb: 34, 197, 94;
            --bs-info: #64748b;
            --bs-info-rgb: 100, 116, 139;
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
            transition: transform 0.3s ease;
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
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.15s ease;
        }

        .sidebar-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.07);
            transform: translateX(3px);
        }

        .sidebar-link.active {
            color: #fff;
            background-color: var(--color-primary);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.35);
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border-color);
            background-color: rgba(0, 0, 0, 0.25);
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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .admin-content {
            padding: 2rem;
            flex-grow: 1;
        }

        /* Cards & Tables */
        .card-custom {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: var(--shadow-card);
            transition: box-shadow 0.25s ease, border-color 0.25s ease, transform 0.2s ease;
        }

        .card-custom:hover {
            box-shadow: var(--shadow-card-hover);
            border-color: rgba(255, 255, 255, 0.18);
        }

        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .table-dark-custom {
            --bs-table-bg: var(--bg-card);
            --bs-table-border-color: var(--border-color);
            --bs-table-color: var(--text-main);
            color: var(--text-main);
            margin-bottom: 0;
        }

        .table-dark-custom th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            background-color: rgba(0, 0, 0, 0.35);
            border-bottom: 2px solid var(--border-color);
            padding: 1rem;
            white-space: nowrap;
        }

        .table-dark-custom td {
            padding: 1rem;
            vertical-align: middle;
        }

        .table-dark-custom tbody tr {
            transition: background-color 0.15s ease;
        }

        .table-dark-custom tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.04);
        }

        /* Badges & Buttons */
        .btn-primary-custom {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.55rem 1.25rem;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
            transition: all 0.2s ease;
        }

        .btn-primary-custom:hover {
            background-color: var(--color-primary-hover);
            border-color: var(--color-primary-hover);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.45);
        }

        .btn-group .btn {
            border-radius: 6px;
            margin: 0 2px;
            transition: all 0.15s ease;
        }

        .btn-group .btn:hover {
            transform: translateY(-1px);
        }

        .badge-active {
            background-color: rgba(34, 197, 94, 0.18);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.4);
            padding: 0.4rem 0.65rem;
            border-radius: 4px;
            font-weight: 600;
        }

        .badge-inactive {
            background-color: rgba(220, 38, 38, 0.18);
            color: #ff6b6b;
            border: 1px solid rgba(220, 38, 38, 0.4);
            padding: 0.4rem 0.65rem;
            border-radius: 4px;
            font-weight: 600;
        }

        .badge-unread {
            background-color: rgba(245, 158, 11, 0.18);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.4);
            padding: 0.4rem 0.65rem;
            border-radius: 4px;
            font-weight: 600;
        }

        /* Form elements */
        .form-control-custom, .form-select-custom {
            background-color: #1a1c20;
            border: 1px solid var(--border-color);
            color: #fff;
            border-radius: 8px;
            padding: 0.65rem 1rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control-custom:focus, .form-select-custom:focus {
            background-color: #1a1c20;
            border-color: var(--color-primary);
            color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(220, 38, 38, 0.25);
        }

        .form-control-custom::placeholder {
            color: #6c757d;
        }

        /* Modal styling */
        .modal-custom .modal-content {
            background-color: #23262b;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 14px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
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
            <a href="<?= url('/admin/trainers') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'trainers' ? 'active' : '' ?>">
                <i class="fa-solid fa-person-chalkboard"></i>
                <span>Layanan Trainer</span>
            </a>
            <a href="<?= url('/admin/workouts') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'workouts' ? 'active' : '' ?>">
                <i class="fa-solid fa-fire-flame-curved"></i>
                <span>Workouts</span>
            </a>
            <a href="<?= url('/admin/exercises') ?>" class="sidebar-link <?= ($activeNav ?? '') === 'exercises' ? 'active' : '' ?>">
                <i class="fa-solid fa-person-running"></i>
                <span>Database Exercise</span>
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
                        'warning' => 'Peringatan',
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

        <!-- Centralized Delete Confirmation Bootstrap Modal -->
        <div class="modal fade modal-custom" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-white">
                    <div class="modal-header border-secondary border-opacity-50">
                        <h5 class="modal-title d-flex align-items-center gap-2" id="deleteConfirmModalLabel">
                            <i class="fa-solid fa-triangle-exclamation text-danger"></i> Konfirmasi Hapus
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-4">
                        <p class="mb-2 text-light" id="deleteConfirmPrompt">Apakah Anda yakin ingin menghapus data berikut?</p>
                        <div class="p-3 my-2 rounded-3 bg-black bg-opacity-50 border border-secondary border-opacity-50 fw-bold text-danger fs-6 text-break" id="deleteItemNameDisplay">
                            <!-- Item name injected via JS -->
                        </div>
                        <small class="text-muted"><i class="fa-solid fa-circle-info me-1"></i> Tindakan ini bersifat permanen dan tidak dapat dibatalkan.</small>
                    </div>
                    <div class="modal-footer border-secondary border-opacity-50">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fa-solid fa-xmark me-1"></i> Batal
                        </button>
                        <form id="deleteConfirmForm" method="POST" action="" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-danger" id="deleteConfirmSubmitBtn">
                                <i class="fa-solid fa-trash-can me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Body -->
        <main class="admin-content">
            <!-- Rendered Dynamic Content -->
            <?= $content ?? '' ?>
        </main>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Global Admin Scripts (Modal and Toasts) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Delete confirmation modal handler
            const deleteModal = document.getElementById('deleteConfirmModal');
            if (deleteModal) {
                deleteModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    if (!button) return;

                    const action = button.getAttribute('data-action') || '';
                    const name = button.getAttribute('data-name') || 'Item ini';
                    const title = button.getAttribute('data-title') || 'Konfirmasi Hapus';

                    const modalTitle = deleteModal.querySelector('#deleteConfirmModalLabel');
                    const itemNameDisplay = deleteModal.querySelector('#deleteItemNameDisplay');
                    const form = deleteModal.querySelector('#deleteConfirmForm');

                    if (modalTitle) {
                        modalTitle.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>' + title;
                    }
                    if (itemNameDisplay) {
                        itemNameDisplay.textContent = name;
                    }
                    if (form && action) {
                        form.action = action;
                    }
                });
            }

            // Centralized Bootstrap Toast auto-init
            const toastElList = [].slice.call(document.querySelectorAll('.toast'));
            toastElList.forEach(function (toastEl) {
                const toast = new bootstrap.Toast(toastEl, { delay: 4500, autohide: true });
                toast.show();
            });
        });
    </script>
</body>
</html>
