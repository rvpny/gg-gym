<?php

namespace App\Controllers\Admin;

use App\Core\View;
use App\Models\Exercise;

class ExerciseController
{
    public function index(): void
    {
        $exercises = Exercise::all();

        View::render('admin/exercises/index', [
            'title'     => 'Database Latihan / Exercise - Admin Guntur Geni Gym',
            'exercises' => $exercises,
            'activeNav' => 'exercises',
        ], 'layouts/admin');
    }

    public function create(): void
    {
        View::render('admin/exercises/form', [
            'title'     => 'Tambah Data Latihan (Exercise)',
            'exercise'  => null,
            'activeNav' => 'exercises',
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $targetMuscle = trim($_POST['target_muscle'] ?? '');
        $instructions = trim($_POST['instructions'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $videoUrl = trim($_POST['video_url'] ?? '');
        $status = $_POST['status'] ?? 'active';

        if ($name === '') {
            flash('error', 'Nama latihan wajib diisi.');
            save_old_input();
            redirect('/admin/exercises/create');
            return;
        }

        $created = Exercise::create([
            'name'          => $name,
            'description'   => $description ?: null,
            'target_muscle' => $targetMuscle ?: null,
            'instructions'  => $instructions ?: null,
            'image'         => $image ?: null,
            'video_url'     => $videoUrl ?: null,
            'status'        => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ]);

        clear_old_input();

        if ($created) {
            flash('success', 'Data latihan berhasil ditambahkan.');
            redirect('/admin/exercises');
        } else {
            flash('error', 'Gagal menambahkan data latihan.');
            redirect('/admin/exercises/create');
        }
    }

    public function edit(string $id): void
    {
        $exercise = Exercise::find((int) $id);
        if (!$exercise) {
            flash('error', 'Data latihan tidak ditemukan.');
            redirect('/admin/exercises');
            return;
        }

        View::render('admin/exercises/form', [
            'title'     => 'Edit Data Latihan: ' . $exercise['name'],
            'exercise'  => $exercise,
            'activeNav' => 'exercises',
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $exerciseId = (int) $id;
        $exercise = Exercise::find($exerciseId);
        if (!$exercise) {
            flash('error', 'Data latihan tidak ditemukan.');
            redirect('/admin/exercises');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $targetMuscle = trim($_POST['target_muscle'] ?? '');
        $instructions = trim($_POST['instructions'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $videoUrl = trim($_POST['video_url'] ?? '');
        $status = $_POST['status'] ?? 'active';

        if ($name === '') {
            flash('error', 'Nama latihan wajib diisi.');
            redirect("/admin/exercises/edit/{$exerciseId}");
            return;
        }

        $updated = Exercise::update($exerciseId, [
            'name'          => $name,
            'description'   => $description ?: null,
            'target_muscle' => $targetMuscle ?: null,
            'instructions'  => $instructions ?: null,
            'image'         => $image ?: null,
            'video_url'     => $videoUrl ?: null,
            'status'        => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ]);

        if ($updated) {
            flash('success', 'Data latihan berhasil diperbarui.');
            redirect('/admin/exercises');
        } else {
            flash('error', 'Gagal memperbarui data latihan.');
            redirect("/admin/exercises/edit/{$exerciseId}");
        }
    }

    public function destroy(string $id): void
    {
        $exerciseId = (int) $id;
        $deleted = Exercise::delete($exerciseId);

        if ($deleted) {
            flash('success', 'Data latihan berhasil dihapus.');
        } else {
            flash('error', 'Gagal menghapus data latihan. Pastikan latihan ini tidak digunakan dalam program workout.');
        }

        redirect('/admin/exercises');
    }
}
