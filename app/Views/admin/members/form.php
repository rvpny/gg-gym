<?php
$isEdit = !empty($member['id']);
$formAction = $isEdit ? url('/admin/members/edit/' . $member['id']) : url('/admin/members/create');
$today = date('Y-m-d');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1"><?= $isEdit ? 'Edit Data Member' : 'Pendaftaran Member Baru' ?></h4>
        <p class="text-muted small mb-0">Isi data member dan tentukan masa aktif paket membership.</p>
    </div>
    <a href="<?= url('/admin/members') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="card-custom">
    <form action="<?= $formAction ?>" method="POST" id="memberForm">
        <?= csrf_field() ?>

        <h5 class="fw-bold text-white mb-3 border-bottom border-secondary border-opacity-25 pb-2">
            <i class="fa-solid fa-user me-2 text-danger"></i>Informasi Pribadi & Kontak
        </h5>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <label for="name" class="form-label text-muted small fw-bold">NAMA LENGKAP <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="name"
                    name="name"
                    value="<?= e(old('name', $member['name'] ?? '')) ?>"
                    placeholder="Contoh: Pratama Rava"
                    required
                >
            </div>

            <div class="col-12 col-md-6">
                <label for="phone" class="form-label text-muted small fw-bold">NOMOR WHATSAPP / HP</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-muted">
                        <i class="fa-brands fa-whatsapp text-success"></i>
                    </span>
                    <input
                        type="tel"
                        class="form-control form-control-custom"
                        id="phone"
                        name="phone"
                        value="<?= e(old('phone', $member['phone'] ?? '')) ?>"
                        placeholder="Contoh: 085866330781"
                    >
                </div>
                <small class="text-muted">Digunakan untuk konfirmasi & notifikasi via WhatsApp.</small>
            </div>

            <div class="col-12 col-md-6">
                <label for="email" class="form-label text-muted small fw-bold">EMAIL <span class="text-muted fw-normal">(Opsional)</span></label>
                <input
                    type="email"
                    class="form-control form-control-custom"
                    id="email"
                    name="email"
                    value="<?= e(old('email', $member['email'] ?? '')) ?>"
                    placeholder="Contoh: member@example.com"
                >
            </div>

            <div class="col-12 col-md-6">
                <label for="status" class="form-label text-muted small fw-bold">STATUS AKUN</label>
                <select name="status" id="status" class="form-select form-select-custom">
                    <option value="active" <?= old('status', $member['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="inactive" <?= old('status', $member['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Non-Aktif (Ditangguhkan)</option>
                </select>
                <small class="text-muted">
                    <?= $isEdit
                        ? 'Member login ke area member menggunakan email / No. WhatsApp.'
                        : 'Setelah disimpan, berikan kode aktivasi (tampil di halaman detail) kepada member untuk membuat password.' ?>
                </small>
            </div>
        </div>

        <h5 class="fw-bold text-white mb-3 border-bottom border-secondary border-opacity-25 pb-2">
            <i class="fa-solid fa-id-card me-2 text-warning"></i>Paket Membership & Periode
        </h5>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <label for="membership_id" class="form-label text-muted small fw-bold">PILIH PAKET MEMBERSHIP</label>
                <select name="membership_id" id="membership_id" class="form-select form-select-custom">
                    <option value="" data-days="0">-- Tanpa Paket / Belum Memilih --</option>
                    <?php foreach ($memberships as $p): ?>
                        <option 
                            value="<?= $p['id'] ?>" 
                            data-days="<?= (int) $p['duration_days'] ?>"
                            <?= old('membership_id', $member['membership_id'] ?? '') == $p['id'] ? 'selected' : '' ?>
                        >
                            <?= e($p['name']) ?> (<?= e($p['duration_days']) ?> hari - Rp <?= number_format((float) $p['price'] / 1000, 0) ?>K)
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Durasi paket akan otomatis menghitung tanggal berakhir.</small>
            </div>

            <div class="col-12 col-md-4">
                <label for="start_date" class="form-label text-muted small fw-bold">TANGGAL MULAI</label>
                <input
                    type="date"
                    class="form-control form-control-custom"
                    id="start_date"
                    name="start_date"
                    value="<?= e(old('start_date', $member['start_date'] ?? $today)) ?>"
                >
            </div>

            <div class="col-12 col-md-4">
                <label for="end_date" class="form-label text-muted small fw-bold">TANGGAL BERAKHIR</label>
                <input
                    type="date"
                    class="form-control form-control-custom"
                    id="end_date"
                    name="end_date"
                    value="<?= e(old('end_date', $member['end_date'] ?? '')) ?>"
                >
                <small class="text-muted">Bisa diedit manual jika ada perpanjangan khusus.</small>
            </div>

            <div class="col-12">
                <label for="notes" class="form-label text-muted small fw-bold">CATATAN KHUSUS / KETERANGAN</label>
                <textarea
                    class="form-control form-control-custom"
                    id="notes"
                    name="notes"
                    rows="3"
                    placeholder="Contoh: Pembayaran tunai di meja kasir, target program fat loss, kontak darurat, dsb."
                ><?= e(old('notes', $member['notes'] ?? '')) ?></textarea>
            </div>
        </div>

        <div class="pt-3 border-top border-secondary border-opacity-25 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="fa-solid fa-floppy-disk me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Daftarkan Member' ?>
            </button>
            <a href="<?= url('/admin/members') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectPlan = document.getElementById('membership_id');
        const inputStart = document.getElementById('start_date');
        const inputEnd = document.getElementById('end_date');

        function autoCalculateEndDate() {
            const selectedOpt = selectPlan.options[selectPlan.selectedIndex];
            const days = parseInt(selectedOpt ? selectedOpt.getAttribute('data-days') : 0, 10);
            const startVal = inputStart.value;

            if (days > 0 && startVal) {
                const startDate = new Date(startVal);
                startDate.setDate(startDate.getDate() + days);
                const yyyy = startDate.getFullYear();
                const mm = String(startDate.getMonth() + 1).padStart(2, '0');
                const dd = String(startDate.getDate()).padStart(2, '0');
                inputEnd.value = `${yyyy}-${mm}-${dd}`;
            }
        }

        selectPlan.addEventListener('change', function() {
            if (!inputEnd.value || <?= $isEdit ? 'false' : 'true' ?>) {
                autoCalculateEndDate();
            }
        });

        inputStart.addEventListener('change', function() {
            if (selectPlan.value) {
                autoCalculateEndDate();
            }
        });
    });
</script>
