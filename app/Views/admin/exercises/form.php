<?php
$isEdit = !empty($exercise['id']);
$formAction = $isEdit ? url('/admin/exercises/edit/' . $exercise['id']) : url('/admin/exercises/create');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1"><?= $isEdit ? 'Edit Gerakan Latihan' : 'Tambah Gerakan Latihan Baru' ?></h4>
        <p class="text-muted small mb-0">Lengkapi data gerakan latihan untuk database gym.</p>
    </div>
    <a href="<?= url('/admin/exercises') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="card-custom">
    <form action="<?= $formAction ?>" method="POST">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="name" class="form-label text-muted small fw-bold">NAMA LATIHAN <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="name"
                    name="name"
                    value="<?= e(old('name', $exercise['name'] ?? '')) ?>"
                    placeholder="Contoh: Barbell Bench Press, Deadlift, Tactical Pull-Up"
                    required
                >
            </div>

            <div class="col-12 col-md-3">
                <label for="target_muscle" class="form-label text-muted small fw-bold">TARGET OTOT</label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="target_muscle"
                    name="target_muscle"
                    value="<?= e(old('target_muscle', $exercise['target_muscle'] ?? '')) ?>"
                    placeholder="Contoh: Chest, Back, Legs, Core, Shoulders"
                >
            </div>

            <div class="col-12 col-md-3">
                <label for="status" class="form-label text-muted small fw-bold">STATUS</label>
                <select name="status" id="status" class="form-select form-select-custom">
                    <option value="active" <?= old('status', $exercise['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="inactive" <?= old('status', $exercise['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Non-Aktif</option>
                </select>
            </div>

            <div class="col-12">
                <label for="description" class="form-label text-muted small fw-bold">DESKRIPSI LATIHAN</label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="description"
                    name="description"
                    value="<?= e(old('description', $exercise['description'] ?? '')) ?>"
                    placeholder="Contoh: Latihan compound utama untuk membangun kekuatan dan massa otot dada"
                >
            </div>

            <div class="col-12">
                <label for="instructions" class="form-label text-muted small fw-bold">INSTRUKSI & TEKNIK GERAKAN</label>
                <textarea
                    class="form-control form-control-custom"
                    id="instructions"
                    name="instructions"
                    rows="4"
                    placeholder="Tuliskan panduan langkah demi langkah cara melakukan gerakan dengan aman dan benar..."
                ><?= e(old('instructions', $exercise['instructions'] ?? '')) ?></textarea>
            </div>

            <div class="col-12 col-md-6">
                <label for="image" class="form-label text-muted small fw-bold">PATH / URL GAMBAR</label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="image"
                    name="image"
                    value="<?= e(old('image', $exercise['image'] ?? '')) ?>"
                    placeholder="assets/img/exercises/bench-press.jpg"
                >
            </div>

            <div class="col-12 col-md-6">
                <label for="video_url" class="form-label text-muted small fw-bold">LINK VIDEO DEMONSTRASI (YOUTUBE)</label>
                <input
                    type="url"
                    class="form-control form-control-custom"
                    id="video_url"
                    name="video_url"
                    value="<?= e(old('video_url', $exercise['video_url'] ?? '')) ?>"
                    placeholder="https://www.youtube.com/watch?v=..."
                >
            </div>
        </div>

        <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="fa-solid fa-floppy-disk me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Latihan' ?>
            </button>
            <a href="<?= url('/admin/exercises') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
