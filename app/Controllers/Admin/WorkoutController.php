<?php

namespace App\Controllers\Admin;

use App\Core\View;
use App\Models\Workout;
use App\Models\Exercise;

class WorkoutController
{
    public function index(): void
    {
        $workouts = Workout::all();

        View::render('admin/workouts/index', [
            'title'     => 'Program Workout - Admin Guntur Geni Gym',
            'workouts'  => $workouts,
            'activeNav' => 'workouts',
        ], 'layouts/admin');
    }

    public function create(): void
    {
        $availableExercises = Exercise::all(true);

        View::render('admin/workouts/form', [
            'title'              => 'Tambah Program Workout',
            'workout'            => null,
            'selectedExercises'  => [],
            'availableExercises' => $availableExercises,
            'activeNav'          => 'workouts',
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $targetMuscle = trim($_POST['target_muscle'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $status = $_POST['status'] ?? 'active';

        if ($name === '') {
            flash('error', 'Nama workout wajib diisi.');
            save_old_input();
            redirect('/admin/workouts/create');
            return;
        }

        // Process exercises
        $exercises = [];
        if (!empty($_POST['exercises']) && is_array($_POST['exercises'])) {
            foreach ($_POST['exercises'] as $ex) {
                if (!empty($ex['exercise_id'])) {
                    $exercises[] = [
                        'exercise_id'      => (int) $ex['exercise_id'],
                        'sets'             => !empty($ex['sets']) ? (int) $ex['sets'] : null,
                        'reps'             => !empty($ex['reps']) ? (int) $ex['reps'] : null,
                        'duration_seconds' => !empty($ex['duration_seconds']) ? (int) $ex['duration_seconds'] : null,
                        'sort_order'       => !empty($ex['sort_order']) ? (int) $ex['sort_order'] : 1,
                    ];
                }
            }
        }

        $createdId = Workout::create([
            'name'          => $name,
            'description'   => $description ?: null,
            'target_muscle' => $targetMuscle ?: null,
            'image'         => $image ?: null,
            'status'        => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ], $exercises);

        clear_old_input();

        if ($createdId) {
            flash('success', 'Program workout berhasil dibuat.');
            redirect('/admin/workouts');
        } else {
            flash('error', 'Gagal membuat program workout.');
            redirect('/admin/workouts/create');
        }
    }

    public function edit(string $id): void
    {
        $workoutId = (int) $id;
        $workout = Workout::find($workoutId);
        if (!$workout) {
            flash('error', 'Program workout tidak ditemukan.');
            redirect('/admin/workouts');
            return;
        }

        $selectedExercises = Workout::getExercises($workoutId);
        $availableExercises = Exercise::all(true);

        View::render('admin/workouts/form', [
            'title'              => 'Edit Workout: ' . $workout['name'],
            'workout'            => $workout,
            'selectedExercises'  => $selectedExercises,
            'availableExercises' => $availableExercises,
            'activeNav'          => 'workouts',
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $workoutId = (int) $id;
        $workout = Workout::find($workoutId);
        if (!$workout) {
            flash('error', 'Program workout tidak ditemukan.');
            redirect('/admin/workouts');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $targetMuscle = trim($_POST['target_muscle'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $status = $_POST['status'] ?? 'active';

        if ($name === '') {
            flash('error', 'Nama workout wajib diisi.');
            redirect("/admin/workouts/edit/{$workoutId}");
            return;
        }

        // Process exercises
        $exercises = [];
        if (!empty($_POST['exercises']) && is_array($_POST['exercises'])) {
            foreach ($_POST['exercises'] as $ex) {
                if (!empty($ex['exercise_id'])) {
                    $exercises[] = [
                        'exercise_id'      => (int) $ex['exercise_id'],
                        'sets'             => !empty($ex['sets']) ? (int) $ex['sets'] : null,
                        'reps'             => !empty($ex['reps']) ? (int) $ex['reps'] : null,
                        'duration_seconds' => !empty($ex['duration_seconds']) ? (int) $ex['duration_seconds'] : null,
                        'sort_order'       => !empty($ex['sort_order']) ? (int) $ex['sort_order'] : 1,
                    ];
                }
            }
        }

        $updated = Workout::update($workoutId, [
            'name'          => $name,
            'description'   => $description ?: null,
            'target_muscle' => $targetMuscle ?: null,
            'image'         => $image ?: null,
            'status'        => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ], $exercises);

        if ($updated) {
            flash('success', 'Program workout berhasil diperbarui.');
            redirect('/admin/workouts');
        } else {
            flash('error', 'Gagal memperbarui program workout.');
            redirect("/admin/workouts/edit/{$workoutId}");
        }
    }

    public function destroy(string $id): void
    {
        $workoutId = (int) $id;
        $deleted = Workout::delete($workoutId);

        if ($deleted) {
            flash('success', 'Program workout berhasil dihapus.');
        } else {
            flash('error', 'Gagal menghapus program workout.');
        }

        redirect('/admin/workouts');
    }
}
