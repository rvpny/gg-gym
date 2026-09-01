<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Membership;
use App\Models\Workout;
use App\Models\Message;
use App\Models\Trainer;

class HomeController
{
    public function index(): void
    {
        $memberships = Membership::all(true);
        $trainers    = Trainer::all(true);
        $workouts    = Workout::all(true);

        View::render('public/home', [
            'title'       => 'Guntur Geni Gym | Tactical Fitness & Modern Gym Magelang',
            'memberships' => $memberships,
            'trainers'    => $trainers,
            'workouts'    => $workouts,
        ]);
    }

    public function sendMessage(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || $message === '') {
            flash('contact_error', 'Mohon isi nama dan pesan Anda.');
            redirect('/#contact');
            return;
        }

        $success = Message::create([
            'name'    => $name,
            'email'   => $email ?: null,
            'phone'   => $phone ?: null,
            'subject' => 'Pesan Pengunjung Website',
            'message' => $message,
        ]);

        if ($success) {
            flash('contact_success', 'Terima kasih! Pesan Anda telah kami terima.');
        } else {
            flash('contact_error', 'Gagal mengirim pesan. Silakan coba lagi.');
        }

        redirect('/#contact');
    }
}
