<?php
$isEdit = !empty($item['id']);
$formAction = $isEdit ? url('/admin/gallery/edit/' . $item['id']) : url('/admin/gallery/create');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1"><?= $isEdit ? 'Edit Foto Galeri' : 'Tambah Foto Galeri Baru' ?></h4>
        <p class="text-muted small mb-0">Kelola informasi foto fasilitas atau perlengkapan gym.</p>
    </div>
    <a href="<?= url('/admin/gallery') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="card-custom">
    <form action="<?= $formAction ?>" method="POST">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="title" class="form-label text-muted small fw-bold">JUDUL FOTO</label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="title"
                    name="title"
                    value="<?= e(old('title', $item['title'] ?? '')) ?>"
                    placeholder="Contoh: Area Tactical Training & Rigging"
                >
            </div>

            <div class="col-12 col-md-3">
                <label for="category" class="form-label text-muted small fw-bold">KATEGORI</label>
                <select name="category" id="category" class="form-select form-select-custom">
                    <option value="facility" <?= old('category', $item['category'] ?? '') === 'facility' ? 'selected' : '' ?>>Fasilitas Gym</option>
                    <option value="equipment" <?= old('category', $item['category'] ?? '') === 'equipment' ? 'selected' : '' ?>>Peralatan / Equipment</option>
                    <option value="tactical" <?= old('category', $item['category'] ?? '') === 'tactical' ? 'selected' : '' ?>>Tactical Training</option>
                    <option value="events" <?= old('category', $item['category'] ?? '') === 'events' ? 'selected' : '' ?>>Event & Komunitas</option>
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label for="status" class="form-label text-muted small fw-bold">STATUS</label>
                <select name="status" id="status" class="form-select form-select-custom">
                    <option value="active" <?= old('status', $item['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="inactive" <?= old('status', $item['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Non-Aktif</option>
                </select>
            </div>

            <div class="col-12 col-md-8">
                <label for="image" class="form-label text-muted small fw-bold">PATH / URL GAMBAR <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="image"
                    name="image"
                    value="<?= e(old('image', $item['image'] ?? '')) ?>"
                    placeholder="assets/img/gallery/area-1.jpg"
                    required
                >
            </div>

            <div class="col-12 col-md-4">
                <label for="sort_order" class="form-label text-muted small fw-bold">URUTAN TAMPIL</label>
                <input
                    type="number"
                    class="form-control form-control-custom"
                    id="sort_order"
                    name="sort_order"
                    value="<?= e(old('sort_order', $item['sort_order'] ?? '0')) ?>"
                    placeholder="0"
                >
            </div>

            <div class="col-12">
                <label for="description" class="form-label text-muted small fw-bold">KETERANGAN / CAPTION</label>
                <textarea
                    class="form-control form-control-custom"
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="Tuliskan keterangan singkat mengenai foto ini..."
                ><?= e(old('description', $item['description'] ?? '')) ?></textarea>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="fa-solid fa-floppy-disk me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Foto' ?>
            </button>
            <a href="<?= url('/admin/gallery') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
