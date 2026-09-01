<?php

namespace App\Controllers\Member;

use App\Core\View;
use App\Models\User;

class AuthController
{
    public function showLoginForm(): void
    {
        if (!empty($_SESSION['member_id'])) {
            redirect('/member/dashboard');
            return;
        }

        View::render('member/login', [
            'title' => 'Member Login - Guntur Geni Gym',
        ]);
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/member/login');
            return;
        }

        if (!verify_csrf()) {
            flash('error', 'Sesi tidak valid. Silakan coba lagi.');
            redirect('/member/login');
            return;
        }

        $identifier = trim($_POST['identifier'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($identifier === '' || $password === '') {
            flash('error', 'Email/No. HP dan password wajib diisi.');
            redirect('/member/login');
            return;
        }

        $member = User::findByIdentifier($identifier);

        if (!$member) {
            flash('error', 'Akun tidak ditemukan. Pastikan data Anda sudah terdaftar oleh admin gym.');
            redirect('/member/login');
            return;
        }

        if ($member['status'] !== 'active') {
            flash('error', 'Akun Anda sedang non-aktif. Silakan hubungi admin gym.');
            redirect('/member/login');
            return;
        }

        if (empty($member['password'])) {
            flash('error', 'Akun belum diaktivasi. Gunakan kode aktivasi dari admin gym untuk membuat password.');
            redirect('/member/login');
            return;
        }

        if (!password_verify($password, $member['password'])) {
            flash('error', 'Password salah. Silakan periksa kembali.');
            redirect('/member/login');
            return;
        }

        session_regenerate_id(true);

        $_SESSION['member_id'] = (int) $member['id'];
        $_SESSION['member_name'] = $member['name'];

        flash('success', 'Selamat datang kembali, ' . $member['name'] . '!');
        redirect('/member/dashboard');
    }

    public function showActivateForm(): void
    {
        View::render('member/activate', [
            'title' => 'Aktivasi Akun Member - Guntur Geni Gym',
        ]);
    }

    public function activate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/member/activate');
            return;
        }

        if (!verify_csrf()) {
            flash('error', 'Sesi tidak valid. Silakan coba lagi.');
            redirect('/member/activate');
            return;
        }

        $identifier = trim($_POST['identifier'] ?? '');
        $code = strtoupper(trim($_POST['activation_code'] ?? ''));
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        if ($identifier === '' || $code === '' || $password === '') {
            flash('error', 'Email/No. HP, kode aktivasi, dan password wajib diisi.');
            redirect('/member/activate');
            return;
        }

        if (strlen($password) < 6) {
            flash('error', 'Password minimal 6 karakter.');
            redirect('/member/activate');
            return;
        }

        if ($password !== $passwordConfirm) {
            flash('error', 'Konfirmasi password tidak cocok.');
            redirect('/member/activate');
            return;
        }

        $member = User::findByIdentifier($identifier);

        if (!$member) {
            flash('error', 'Akun tidak ditemukan. Pastikan data Anda sudah terdaftar oleh admin gym.');
            redirect('/member/activate');
            return;
        }

        if ($member['status'] !== 'active') {
            flash('error', 'Akun Anda sedang non-aktif. Silakan hubungi admin gym.');
            redirect('/member/activate');
            return;
        }

        if (empty($member['activation_code'])) {
            flash('error', 'Akun ini sudah diaktivasi. Silakan langsung login.');
            redirect('/member/login');
            return;
        }

        if (!hash_equals((string) $member['activation_code'], $code)) {
            flash('error', 'Kode aktivasi salah. Periksa kembali kode dari admin gym.');
            redirect('/member/activate');
            return;
        }

        $success = User::activateAccount((int) $member['id'], $password);

        if ($success) {
            flash('success', 'Akun berhasil diaktivasi. Silakan login.');
            redirect('/member/login');
        } else {
            flash('error', 'Gagal mengaktivasi akun. Silakan coba lagi.');
            redirect('/member/activate');
        }
    }

    public function logout(): void
    {
        unset($_SESSION['member_id'], $_SESSION['member_name']);

        session_regenerate_id(true);

        flash('success', 'Anda telah berhasil logout.');
        redirect('/member/login');
    }
}