<?php
$isEdit = !empty($workout['id']);
$formAction = $isEdit ? url('/admin/workouts/edit/' . $workout['id']) : url('/admin/workouts/create');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-white mb-1"><?= $isEdit ? 'Edit Program Workout' : 'Buat Program Workout Baru' ?></h4>
        <p class="text-muted small mb-0">Rancang jadwal latihan dan tentukan daftar gerakan yang termasuk di dalamnya.</p>
    </div>
    <a href="<?= url('/admin/workouts') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="card-custom mb-4">
    <form action="<?= $formAction ?>" method="POST">
        <?= csrf_field() ?>

        <h5 class="fw-bold text-white mb-3 border-bottom border-secondary border-opacity-25 pb-2">Informasi Program</h5>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="name" class="form-label text-muted small fw-bold">NAMA WORKOUT <span class="text-danger">*</span></label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="name"
                    name="name"
                    value="<?= e(old('name', $workout['name'] ?? '')) ?>"
                    placeholder="Contoh: Tactical Chest Blast, Spartan Leg Day"
                    required
                >
            </div>

            <div class="col-12 col-md-3">
                <label for="target_muscle" class="form-label text-muted small fw-bold">TARGET FOKUS</label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="target_muscle"
                    name="target_muscle"
                    value="<?= e(old('target_muscle', $workout['target_muscle'] ?? '')) ?>"
                    placeholder="Contoh: Dada & Triceps, Full Body"
                >
            </div>

            <div class="col-12 col-md-3">
                <label for="status" class="form-label text-muted small fw-bold">STATUS</label>
                <select name="status" id="status" class="form-select form-select-custom">
                    <option value="active" <?= old('status', $workout['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="inactive" <?= old('status', $workout['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Non-Aktif</option>
                </select>
            </div>

            <div class="col-12 col-md-6">
                <label for="description" class="form-label text-muted small fw-bold">DESKRIPSI PROGRAM</label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="description"
                    name="description"
                    value="<?= e(old('description', $workout['description'] ?? '')) ?>"
                    placeholder="Contoh: Program intensif pembentukan otot dada dalam 45 menit"
                >
            </div>

            <div class="col-12 col-md-6">
                <label for="image" class="form-label text-muted small fw-bold">PATH / URL GAMBAR</label>
                <input
                    type="text"
                    class="form-control form-control-custom"
                    id="image"
                    name="image"
                    value="<?= e(old('image', $workout['image'] ?? '')) ?>"
                    placeholder="assets/img/workouts/tactical-chest.jpg"
                >
            </div>
        </div>

        <!-- Exercise Items Selection -->
        <div class="mt-5 mb-3 d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-25 pb-2">
            <h5 class="fw-bold text-white mb-0">Daftar Gerakan (Exercises) Dalam Program Ini</h5>
            <button type="button" class="btn btn-sm btn-outline-warning" id="btnAddExercise">
                <i class="fa-solid fa-plus me-1"></i> Tambah Gerakan
            </button>
        </div>

        <div id="exerciseList" class="d-flex flex-column gap-3 mb-4">
            <?php if (!empty($selectedExercises)): ?>
                <?php foreach ($selectedExercises as $index => $item): ?>
                    <div class="card-custom bg-black bg-opacity-25 border border-secondary border-opacity-50 p-3 exercise-row">
                        <div class="row g-2 align-items-center">
                            <div class="col-12 col-md-4">
                                <label class="small text-muted fw-bold d-block">PILIH GERAKAN</label>
                                <select name="exercises[<?= $index ?>][exercise_id]" class="form-select form-select-custom" required>
                                    <option value="">-- Pilih Exercise --</option>
                                    <?php foreach ($availableExercises as $ex): ?>
                                        <option value="<?= $ex['id'] ?>" <?= $ex['id'] == $item['exercise_id'] ? 'selected' : '' ?>>
                                            <?= e($ex['name']) ?> (<?= e($ex['target_muscle'] ?? 'General') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-4 col-md-2">
                                <label class="small text-muted fw-bold d-block">SETS</label>
                                <input type="number" name="exercises[<?= $index ?>][sets]" value="<?= e($item['sets'] ?? '4') ?>" class="form-control form-control-custom" placeholder="4">
                            </div>
                            <div class="col-4 col-md-2">
                                <label class="small text-muted fw-bold d-block">REPS</label>
                                <input type="number" name="exercises[<?= $index ?>][reps]" value="<?= e($item['reps'] ?? '12') ?>" class="form-control form-control-custom" placeholder="12">
                            </div>
                            <div class="col-4 col-md-3">
                                <label class="small text-muted fw-bold d-block">DURASI (DETIK)</label>
                                <input type="number" name="exercises[<?= $index ?>][duration_seconds]" value="<?= e($item['duration_seconds'] ?? '') ?>" class="form-control form-control-custom" placeholder="Opsional (misal: 60)">
                            </div>
                            <div class="col-12 col-md-1 text-end pt-md-3">
                                <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" title="Hapus Gerakan">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="pt-3 border-top border-secondary border-opacity-25 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="fa-solid fa-floppy-disk me-1"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Buat Program Workout' ?>
            </button>
            <a href="<?= url('/admin/workouts') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

<!-- Template for adding dynamic exercises -->
<template id="exerciseRowTemplate">
    <div class="card-custom bg-black bg-opacity-25 border border-secondary border-opacity-50 p-3 exercise-row">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <label class="small text-muted fw-bold d-block">PILIH GERAKAN</label>
                <select name="exercises[__INDEX__][exercise_id]" class="form-select form-select-custom" required>
                    <option value="">-- Pilih Exercise --</option>
                    <?php foreach ($availableExercises as $ex): ?>
                        <option value="<?= $ex['id'] ?>"><?= e($ex['name']) ?> (<?= e($ex['target_muscle'] ?? 'General') ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-4 col-md-2">
                <label class="small text-muted fw-bold d-block">SETS</label>
                <input type="number" name="exercises[__INDEX__][sets]" value="4" class="form-control form-control-custom" placeholder="4">
            </div>
            <div class="col-4 col-md-2">
                <label class="small text-muted fw-bold d-block">REPS</label>
                <input type="number" name="exercises[__INDEX__][reps]" value="12" class="form-control form-control-custom" placeholder="12">
            </div>
            <div class="col-4 col-md-3">
                <label class="small text-muted fw-bold d-block">DURASI (DETIK)</label>
                <input type="number" name="exercises[__INDEX__][duration_seconds]" class="form-control form-control-custom" placeholder="Opsional">
            </div>
            <div class="col-12 col-md-1 text-end pt-md-3">
                <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" title="Hapus Gerakan">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let rowIdx = <?= count($selectedExercises ?? []) ?>;
        const btnAdd = document.getElementById('btnAddExercise');
        const list = document.getElementById('exerciseList');
        const tmpl = document.getElementById('exerciseRowTemplate').innerHTML;

        btnAdd.addEventListener('click', function() {
            const html = tmpl.replace(/__INDEX__/g, rowIdx++);
            const div = document.createElement('div');
            div.innerHTML = html;
            list.appendChild(div.firstElementChild);
        });

        list.addEventListener('click', function(e) {
            if (e.target.closest('.btn-remove-row')) {
                e.target.closest('.exercise-row').remove();
            }
        });
    });
</script>
