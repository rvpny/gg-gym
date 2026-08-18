<?php

namespace App\Controllers\Admin;

use App\Core\View;
use App\Models\Admin;

class AuthController
{
    public function showLoginForm(): void
    {
        if (!empty($_SESSION['admin_id'])) {
            redirect('/admin');
            return;
        }

        View::render('admin/auth/login', [
            'title' => 'Admin Login - Guntur Geni Gym',
        ]);
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/admin/login');
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            flash('error', 'Username dan password wajib diisi.');
            redirect('/admin/login');
            return;
        }

        $admin = Admin::verifyCredentials($username, $password);

        if (!$admin) {
            flash('error', 'Username atau password salah atau akun tidak aktif.');
            redirect('/admin/login');
            return;
        }

        // Regenerate session id for security
        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_role'] = $admin['role'];

        flash('success', 'Selamat datang kembali, ' . $admin['name'] . '!');
        redirect('/admin');
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        flash('success', 'Anda telah berhasil logout.');
        redirect('/admin/login');
    }
}
