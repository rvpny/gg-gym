<?php

namespace App\Middleware;

class MemberMiddleware
{
    public function handle(): void
    {
        if (empty($_SESSION['member_id'])) {
            flash('error', 'Silakan login terlebih dahulu untuk mengakses area member.');
            redirect('/member/login');
            exit;
        }
    }
}