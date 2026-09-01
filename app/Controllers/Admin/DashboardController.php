<?php

namespace App\Controllers\Admin;

use App\Core\View;
use App\Models\Membership;
use App\Models\Workout;
use App\Models\Exercise;
use App\Models\Message;
use App\Models\Trainer;

class DashboardController
{
    public function index(): void
    {
        $stats = [
            'total_memberships' => Membership::count(),
            'total_trainers'    => Trainer::count(),
            'total_workouts'    => Workout::count(),
            'total_exercises'   => Exercise::count(),
            'total_messages'    => Message::count(),
            'unread_messages'   => Message::countUnread(),
        ];

        $recentMessages = array_slice(Message::all(), 0, 5);

        View::render('admin/dashboard/index', [
            'title'          => 'Dashboard Admin - Guntur Geni Gym',
            'stats'          => $stats,
            'recentMessages' => $recentMessages,
            'activeNav'      => 'dashboard',
        ], 'layouts/admin');
    }
}
