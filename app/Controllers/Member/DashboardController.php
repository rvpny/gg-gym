<?php

namespace App\Controllers\Member;

use App\Core\View;
use App\Models\User;

class DashboardController
{
    public function index(): void
    {
        $memberId = (int) ($_SESSION['member_id'] ?? 0);
        $member = User::find($memberId);

        if (!$member) {
            unset($_SESSION['member_id'], $_SESSION['member_name']);
            flash('error', 'Sesi member tidak valid. Silakan login kembali.');
            redirect('/member/login');
            return;
        }

        View::render('member/dashboard', [
            'title'  => 'Dashboard Member - Guntur Geni Gym',
            'member' => $member,
        ]);
    }
}