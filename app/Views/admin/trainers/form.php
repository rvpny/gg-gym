<?php
$isEdit = !empty($trainer['id']);
$formAction = $isEdit ? url('/admin/trainers/edit/' . $trainer['id']) : url('/admin/trainers/create');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1"><?= $isEdit ? 'Edit Data Trainer' : 'Tambah Trainer Baru' ?></h4>
        <p class="text-muted small mb-0">Kelola informasi data instruktur dan pelatih Guntur Geni Gym.</p>
    </div>
    <a href="<?= url('/admin/trainers') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="card-custom">
    <form action="<?= $formAction ?>" method="POST">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="name" class="form-label text-muted small fw-bold">NAMA TRAINER <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="name"
                    name="name"
                    value="<?= e(old('name', $trainer['name'] ?? '')) ?>"
                    placeholder="Contoh: Kaka Ray"
                    required
                >
            </div>

            <div class="col-12 col-md-6">
                <label for="specialization" class="form-label text-muted small fw-bold">SPESIALISASI / PERAN</label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="specialization"
                    name="specialization"
                    value="<?= e(old('specialization', $trainer['specialization'] ?? 'Pendampingan Trainer')) ?>"
                    placeholder="Contoh: Pendampingan Trainer / Strength Coach"
                >
            </div>

            <div class="col-12 col-md-4">
                <label for="price" class="form-label text-muted small fw-bold">TARIF HARGA (RP) <span class="text-danger">*</span></label>
                <input
                    type="number"
                    step="500"
                    class="form-control form-control-custom"
                    id="price"
                    name="price"
                    value="<?= e((string) old('price', $trainer['price'] ?? '20000')) ?>"
                    placeholder="20000"
                    required
                >
            </div>

            <div class="col-12 col-md-4">
                <label for="price_detail" class="form-label text-muted small fw-bold">SATUAN / PERTEMUAN</label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="price_detail"
                    name="price_detail"
                    value="<?= e(old('price_detail', $trainer['price_detail'] ?? '4 pertemuan')) ?>"
                    placeholder="Contoh: 4 pertemuan"
                >
            </div>

            <div class="col-12 col-md-4">
                <label for="status" class="form-label text-muted small fw-bold">STATUS</label>
                <select name="status" id="status" class="form-select form-select-custom">
                    <option value="active" <?= old('status', $trainer['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="inactive" <?= old('status', $trainer['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Non-Aktif</option>
                </select>
            </div>

            <div class="col-12">
                <label for="photo" class="form-label text-muted small fw-bold">URL FOTO TRAINER (Pinterest / Web Image URL)</label>
                <input
                    type="url"
                    class="form-control form-control-custom"
                    id="photo"
                    name="photo"
                    value="<?= e(old('photo', $trainer['photo'] ?? '')) ?>"
                    placeholder="https://images.unsplash.com/... atau link foto web"
                >
                <div class="form-text text-muted small">Gunakan link URL langsung gambar dari internet/pinterest (jangan upload file lokal).</div>
            </div>

            <div class="col-12">
                <label for="description" class="form-label text-muted small fw-bold">KETERANGAN / DESKRIPSI PELATIH</label>
                <textarea
                    class="form-control form-control-custom"
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="Tuliskan pengalaman, fokus pembinaan latihan, atau latar belakang instruktur..."
                ><?= e(old('description', $trainer['description'] ?? '')) ?></textarea>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="fa-solid fa-floppy-disk me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Trainer' ?>
            </button>
            <a href="<?= url('/admin/trainers') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
