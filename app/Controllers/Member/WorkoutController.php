<?php

namespace App\Controllers\Member;

use App\Core\View;
use App\Models\User;
use App\Models\Workout;
use App\Models\UserWorkout;
use App\Models\UserExerciseProgress;

class WorkoutController
{
    public function index(): void
    {
        $memberId = (int) ($_SESSION['member_id'] ?? 0);
        $member = User::find($memberId);
        $workouts = Workout::all(true);
        $userWorkouts = UserWorkout::getByUser($memberId);
        $isExpired = User::isExpired($memberId);

        View::render('member/workouts/index', [
            'title'        => 'Program Latihan - Guntur Geni Gym',
            'member'       => $member,
            'workouts'     => $workouts,
            'userWorkouts' => $userWorkouts,
            'isExpired'    => $isExpired,
        ]);
    }

    public function show(int $id): void
    {
        $memberId = (int) ($_SESSION['member_id'] ?? 0);
        $member = User::find($memberId);
        $workout = Workout::find($id);

        if (!$workout) {
            flash('error', 'Program latihan tidak ditemukan.');
            redirect('/member/workouts');
            return;
        }

        $exercises = Workout::getExercises($id);
        $userWorkout = UserWorkout::findByUserAndWorkout($memberId, $id);
        $isExpired = User::isExpired($memberId);
        $completedIds = [];

        if ($userWorkout) {
            $completedIds = UserExerciseProgress::getCompletedIds((int) $userWorkout['id']);

            if ($userWorkout['status'] === 'locked' && !$isExpired) {
                UserWorkout::unlockAllByUser($memberId);
                $userWorkout = UserWorkout::findByUserAndWorkout($memberId, $id);
            }
        }

        View::render('member/workouts/show', [
            'title'         => e($workout['name']) . ' - Guntur Geni Gym',
            'member'        => $member,
            'workout'       => $workout,
            'exercises'     => $exercises,
            'userWorkout'   => $userWorkout,
            'isExpired'     => $isExpired,
            'completedIds'  => $completedIds,
        ]);
    }

    public function start(int $id): void
    {
        $memberId = (int) ($_SESSION['member_id'] ?? 0);

        if (User::isExpired($memberId)) {
            flash('error', 'Membership telah kedaluwarsa. Silakan perpanjang untuk memulai program latihan.');
            redirect('/member/workouts/' . $id);
            return;
        }

        $workout = Workout::find($id);
        if (!$workout) {
            flash('error', 'Program latihan tidak ditemukan.');
            redirect('/member/workouts');
            return;
        }

        $existing = UserWorkout::findByUserAndWorkout($memberId, $id);
        if ($existing) {
            flash('warning', 'Anda sudah bergabung dengan program ini.');
            redirect('/member/workouts/' . $id);
            return;
        }

        $isPrimary = !empty($_POST['is_primary']);
        $result = UserWorkout::start($memberId, $id, $isPrimary);

        if ($result) {
            flash('success', 'Berhasil bergabung dengan program "' . $workout['name'] . '"!');
        } else {
            flash('error', 'Gagal bergabung dengan program. Silakan coba lagi.');
        }

        redirect('/member/workouts/' . $id);
    }

    public function complete(int $id): void
    {
        $memberId = (int) ($_SESSION['member_id'] ?? 0);

        if (User::isExpired($memberId)) {
            flash('error', 'Membership telah kedaluwarsa. Silakan perpanjang untuk melanjutkan latihan.');
            redirect('/member/workouts');
            return;
        }

        $userWorkoutId = (int) ($_POST['user_workout_id'] ?? 0);
        if ($userWorkoutId <= 0) {
            flash('error', 'Data tidak valid.');
            redirect('/member/workouts');
            return;
        }

        $userWorkout = UserWorkout::findWithWorkout($userWorkoutId);
        if (!$userWorkout || (int) $userWorkout['user_id'] !== $memberId) {
            flash('error', 'Program latihan tidak ditemukan.');
            redirect('/member/workouts');
            return;
        }

        if ($userWorkout['status'] !== 'active') {
            flash('error', 'Program ini sedang tidak aktif.');
            redirect('/member/workouts/' . $userWorkout['workout_id']);
            return;
        }

        $isCompleted = UserExerciseProgress::isCompleted($userWorkoutId, $id);

        if ($isCompleted) {
            UserExerciseProgress::uncomplete($userWorkoutId, $id);
            flash('success', 'Exercise dibatalkan.');
        } else {
            UserExerciseProgress::complete($userWorkoutId, $id);
            User::updateStreak($memberId);
            flash('success', 'Exercise selesai! Streak bertambah!');
        }

        redirect('/member/workouts/' . $userWorkout['workout_id']);
    }

    public function stats(): void
    {
        $memberId = (int) ($_SESSION['member_id'] ?? 0);
        $member = User::find($memberId);
        $progress = UserExerciseProgress::getProgressByUser($memberId);
        $totalCompleted = UserExerciseProgress::getTotalCompleted($memberId);
        $totalWorkouts = UserWorkout::countByUser($memberId);

        View::render('member/stats', [
            'title'           => 'Streak & Stats - Guntur Geni Gym',
            'member'          => $member,
            'progress'        => $progress,
            'totalCompleted'  => $totalCompleted,
            'totalWorkouts'   => $totalWorkouts,
        ]);
    }
}
