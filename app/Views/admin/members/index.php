<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1">Manajemen Member</h4>
        <p class="text-muted small mb-0">Kelola pendaftaran member gym, status paket membership, dan masa aktif.</p>
    </div>
    <a href="<?= url('/admin/members/create') ?>" class="btn btn-primary-custom">
        <i class="fa-solid fa-user-plus me-1"></i> Tambah Member
    </a>
</div>

<!-- Stats Counter Badges -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-custom p-3 d-flex align-items-center gap-3">
            <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3">
                <i class="fa-solid fa-users fa-lg"></i>
            </div>
            <div>
                <small class="text-muted d-block" style="font-size: 0.75rem;">TOTAL MEMBER</small>
                <span class="fs-4 fw-bold text-white"><?= e($stats['total']) ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom p-3 d-flex align-items-center gap-3">
            <div class="p-3 bg-success bg-opacity-10 text-success rounded-3">
                <i class="fa-solid fa-user-check fa-lg"></i>
            </div>
            <div>
                <small class="text-muted d-block" style="font-size: 0.75rem;">STATUS AKTIF</small>
                <span class="fs-4 fw-bold text-success"><?= e($stats['active']) ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom p-3 d-flex align-items-center gap-3">
            <div class="p-3 bg-warning bg-opacity-10 text-warning rounded-3">
                <i class="fa-solid fa-clock-rotate-left fa-lg"></i>
            </div>
            <div>
                <small class="text-muted d-block" style="font-size: 0.75rem;">SEGERA HABIS (&le;7 Hari)</small>
                <span class="fs-4 fw-bold text-warning"><?= e($stats['expiring_soon']) ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom p-3 d-flex align-items-center gap-3">
            <div class="p-3 bg-danger bg-opacity-10 text-danger rounded-3">
                <i class="fa-solid fa-user-xmark fa-lg"></i>
            </div>
            <div>
                <small class="text-muted d-block" style="font-size: 0.75rem;">EXPIRED / HABIS</small>
                <span class="fs-4 fw-bold text-danger"><?= e($stats['expired']) ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card-custom mb-4">
    <form action="<?= url('/admin/members') ?>" method="GET" class="row g-3 align-items-end">
        <div class="col-12 col-md-4">
            <label for="search" class="form-label text-muted small fw-bold">CARI NAMA / NO. WHATSAPP</label>
            <div class="input-group">
                <span class="input-group-text bg-dark border-secondary text-muted">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="search"
                    name="search"
                    value="<?= e($filters['search'] ?? '') ?>"
                    placeholder="Ketik nama / 08..."
                >
            </div>
        </div>

        <div class="col-6 col-md-3">
            <label for="membership_id" class="form-label text-muted small fw-bold">PAKET MEMBERSHIP</label>
            <select name="membership_id" id="membership_id" class="form-select form-select-custom">
                <option value="">-- Semua Paket --</option>
                <?php foreach ($memberships as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= ($filters['membership_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                        <?= e($p['name']) ?> (Rp <?= number_format((float) $p['price'] / 1000, 0) ?>K)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label for="status" class="form-label text-muted small fw-bold">STATUS AKUN</label>
            <select name="status" id="status" class="form-select form-select-custom">
                <option value="">-- Semua --</option>
                <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Non-Aktif</option>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label for="membership_status" class="form-label text-muted small fw-bold">STATUS PAKET</label>
            <select name="membership_status" id="membership_status" class="form-select form-select-custom">
                <option value="">-- Semua --</option>
                <option value="active" <?= ($filters['membership_status'] ?? '') === 'active' ? 'selected' : '' ?>>Paket Aktif</option>
                <option value="expired" <?= ($filters['membership_status'] ?? '') === 'expired' ? 'selected' : '' ?>>Expired</option>
                <option value="none" <?= ($filters['membership_status'] ?? '') === 'none' ? 'selected' : '' ?>>Tanpa Paket</option>
            </select>
        </div>

        <div class="col-6 col-md-1 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom w-100" title="Filter Data">
                <i class="fa-solid fa-filter"></i>
            </button>
            <?php if (!empty($filters['search']) || !empty($filters['status']) || !empty($filters['membership_id']) || !empty($filters['membership_status'])): ?>
                <a href="<?= url('/admin/members') ?>" class="btn btn-outline-secondary" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card-custom">
    <?php if (empty($members)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-users-slash text-muted fa-3x mb-3"></i>
            <h5 class="text-white">Tidak Ada Data Member</h5>
            <p class="text-muted small">
                <?= !empty($filters['search']) || !empty($filters['status']) || !empty($filters['membership_id'])
                    ? 'Tidak ada member yang cocok dengan filter pencarian.'
                    : 'Belum ada member yang didaftarkan ke sistem.' ?>
            </p>
            <a href="<?= url('/admin/members/create') ?>" class="btn btn-sm btn-primary-custom mt-2">
                <i class="fa-solid fa-user-plus me-1"></i> Tambah Member Pertama
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>Member / Kontak</th>
                        <th>Paket Membership</th>
                        <th>Periode Berlaku</th>
                        <th>Status Akun</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $m): ?>
                        <?php 
                            $cleanPhone = preg_replace('/[^0-9]/', '', $m['phone'] ?? '');
                            if (str_starts_with($cleanPhone, '0')) {
                                $waUrl = 'https://wa.me/62' . substr($cleanPhone, 1);
                            } elseif (str_starts_with($cleanPhone, '62')) {
                                $waUrl = 'https://wa.me/' . $cleanPhone;
                            } else {
                                $waUrl = $cleanPhone ? 'https://wa.me/' . $cleanPhone : null;
                            }
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px; font-size: 1.1rem;">
                                        <?= strtoupper(substr($m['name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-white fs-6">
                                            <a href="<?= url('/admin/members/show/' . $m['id']) ?>" class="text-white text-decoration-none">
                                                <?= e($m['name']) ?>
                                            </a>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <?php if (!empty($m['phone'])): ?>
                                                <a href="<?= $waUrl ?>" target="_blank" class="text-success text-decoration-none small d-inline-flex align-items-center gap-1">
                                                    <i class="fa-brands fa-whatsapp"></i> <?= e($m['phone']) ?>
                                                </a>
                                            <?php else: ?>
                                                <small class="text-muted">No WA -</small>
                                            <?php endif; ?>

                                            <?php if (!empty($m['email'])): ?>
                                                <span class="text-muted small">&bull; <?= e($m['email']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <?php if (!empty($m['membership_name'])): ?>
                                    <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 px-2 py-1">
                                        <i class="fa-solid fa-id-card me-1"></i> <?= e($m['membership_name']) ?>
                                    </span>
                                    <div class="small text-muted mt-1">
                                        Rp <?= number_format((float) $m['membership_price'], 0, ',', '.') ?>
                                    </div>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tanpa Paket</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if (!empty($m['start_date']) || !empty($m['end_date'])): ?>
                                    <div class="small text-white">
                                        <?= $m['start_date'] ? date('d M Y', strtotime($m['start_date'])) : '-' ?>
                                        <span class="text-muted">&rarr;</span>
                                        <?= $m['end_date'] ? date('d M Y', strtotime($m['end_date'])) : '-' ?>
                                    </div>
                                    <div class="mt-1">
                                        <?php if ($m['is_expired']): ?>
                                            <span class="badge badge-inactive">
                                                <i class="fa-solid fa-circle-xmark me-1"></i> Expired (<?= abs((int)$m['days_remaining']) ?> hari lalu)
                                            </span>
                                        <?php elseif (isset($m['days_remaining'])): ?>
                                            <?php if ($m['days_remaining'] <= 7): ?>
                                                <span class="badge bg-warning text-dark fw-bold">
                                                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Sisa <?= e($m['days_remaining']) ?> hari
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-active">
                                                    <i class="fa-solid fa-circle-check me-1"></i> Sisa <?= e($m['days_remaining']) ?> hari
                                                </span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <form action="<?= url('/admin/members/toggle/' . $m['id']) ?>" method="POST" class="d-inline">
                                    <?= csrf_field() ?>
                                    <?php if ($m['status'] === 'active'): ?>
                                        <button type="submit" class="btn btn-sm badge-active border-0 py-1 px-2 rounded" title="Klik untuk nonaktifkan">
                                            <i class="fa-solid fa-toggle-on me-1 text-success"></i> Aktif
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" class="btn btn-sm badge-inactive border-0 py-1 px-2 rounded" title="Klik untuk aktifkan">
                                            <i class="fa-solid fa-toggle-off me-1 text-danger"></i> Non-Aktif
                                        </button>
                                    <?php endif; ?>
                                </form>
                                <?php if (empty($m['activation_code']) && !empty($m['activated_at'])): ?>
                                    <div class="mt-1">
                                        <span class="badge badge-active fw-normal py-1 px-2" style="font-size:0.68rem; letter-spacing:0.3px;">
                                            <i class="fa-solid fa-user-lock me-1"></i> Website
                                        </span>
                                    </div>
                                <?php else: ?>
                                    <div class="mt-1">
                                        <a href="<?= url('/admin/members/show/' . $m['id']) ?>" class="badge badge-unread text-decoration-none fw-normal py-1 px-2" style="font-size:0.68rem; letter-spacing:0.3px;" title="Kode aktivasi belum digunakan member">
                                            <i class="fa-solid fa-user-plus me-1"></i> Belum Aktivasi
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?= url('/admin/members/show/' . $m['id']) ?>" class="btn btn-sm btn-outline-info" title="Detail Lengkap">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?= url('/admin/members/edit/' . $m['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit Data">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus Member"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-action="<?= url('/admin/members/delete/' . $m['id']) ?>"
                                        data-title="Hapus Data Member"
                                        data-name="Member <?= e($m['name']) ?>">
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
