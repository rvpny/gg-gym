<?php

namespace App\Middleware;

class AuthMiddleware
{
    public function handle(): void
    {
        if (empty($_SESSION['admin_id'])) {
            flash('error', 'Silakan login terlebih dahulu untuk mengakses panel admin.');
            redirect('/admin/login');
            exit;
        }
    }
}
