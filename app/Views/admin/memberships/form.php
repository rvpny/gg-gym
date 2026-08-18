<?php
$isEdit = !empty($membership['id']);
$formAction = $isEdit ? url('/admin/memberships/edit/' . $membership['id']) : url('/admin/memberships/create');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1"><?= $isEdit ? 'Edit Paket Membership' : 'Tambah Paket Membership' ?></h4>
        <p class="text-muted small mb-0">Isi formulir di bawah ini dengan lengkap.</p>
    </div>
    <a href="<?= url('/admin/memberships') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="card-custom">
    <form action="<?= $formAction ?>" method="POST">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="name" class="form-label text-muted small fw-bold">NAMA PAKET <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="name"
                    name="name"
                    value="<?= e(old('name', $membership['name'] ?? '')) ?>"
                    placeholder="Contoh: Tactical Monthly Pass"
                    required
                >
            </div>

            <div class="col-12 col-md-3">
                <label for="duration_days" class="form-label text-muted small fw-bold">DURASI (HARI) <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control form-control-custom"
                    id="duration_days"
                    name="duration_days"
                    value="<?= e(old('duration_days', $membership['duration_days'] ?? '30')) ?>"
                    min="1"
                    required
                >
            </div>

            <div class="col-12 col-md-3">
                <label for="price" class="form-label text-muted small fw-bold">HARGA (RP) <span class="text-danger">*</span></label>
                <input
                    type="number"
                    class="form-control form-control-custom"
                    id="price"
                    name="price"
                    value="<?= e(old('price', $membership['price'] ?? '')) ?>"
                    min="0"
                    step="1000"
                    placeholder="Contoh: 150000"
                    required
                >
            </div>

            <div class="col-12 col-md-6">
                <label for="status" class="form-label text-muted small fw-bold">STATUS</label>
                <select name="status" id="status" class="form-select form-select-custom">
                    <option value="active" <?= old('status', $membership['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif (Tampil di Website)</option>
                    <option value="inactive" <?= old('status', $membership['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Non-Aktif (Disembunyikan)</option>
                </select>
            </div>

            <div class="col-12">
                <label for="description" class="form-label text-muted small fw-bold">DESKRIPSI SINGKAT</label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="description"
                    name="description"
                    value="<?= e(old('description', $membership['description'] ?? '')) ?>"
                    placeholder="Contoh: Akses penuh ke seluruh area tactical fitness gym selama 1 bulan"
                >
            </div>

            <div class="col-12">
                <label for="benefits" class="form-label text-muted small fw-bold">FASILITAS & BENEFIT (PISAHKAN DENGAN BARIS BARU ATAU KOMA)</label>
                <textarea
                    class="form-control form-control-custom"
                    id="benefits"
                    name="benefits"
                    rows="4"
                    placeholder="Contoh:
- Akses alat gym tanpa batas
- Free locker & shower
- Konsultasi awal dengan trainer"
                ><?= e(old('benefits', $membership['benefits'] ?? '')) ?></textarea>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="fa-solid fa-floppy-disk me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Paket' ?>
            </button>
            <a href="<?= url('/admin/memberships') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
