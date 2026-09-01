<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\View;
use App\Models\Trainer;

class TrainerController
{
    public function index(): void
    {
        $trainers = Trainer::all();

        View::render('admin/trainers/index', [
            'title'     => 'Kelola Layanan Trainer - Admin Guntur Geni Gym',
            'trainers'  => $trainers,
            'activeNav' => 'trainers',
        ], 'layouts/admin');
    }

    public function create(): void
    {
        View::render('admin/trainers/form', [
            'title'     => 'Tambah Trainer Baru',
            'trainer'   => null,
            'activeNav' => 'trainers',
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $specialization = trim($_POST['specialization'] ?? 'Pendampingan Trainer');
        $description = trim($_POST['description'] ?? '');
        $price = (float) ($_POST['price'] ?? 20000);
        $priceDetail = trim($_POST['price_detail'] ?? '4 pertemuan');
        $photo = trim($_POST['photo'] ?? '');
        $status = $_POST['status'] ?? 'active';

        if ($name === '') {
            flash('error', 'Nama trainer wajib diisi.');
            save_old_input();
            redirect('/admin/trainers/create');
            return;
        }

        $created = Trainer::create([
            'name'           => $name,
            'specialization' => $specialization ?: 'Pendampingan Trainer',
            'description'    => $description ?: null,
            'price'          => $price,
            'price_detail'   => $priceDetail ?: '4 pertemuan',
            'photo'          => $photo ?: null,
            'status'         => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ]);

        clear_old_input();

        if ($created) {
            flash('success', 'Data trainer berhasil ditambahkan.');
            redirect('/admin/trainers');
        } else {
            flash('error', 'Gagal menambahkan data trainer.');
            redirect('/admin/trainers/create');
        }
    }

    public function edit(string $id): void
    {
        $trainer = Trainer::find((int) $id);
        if (!$trainer) {
            flash('error', 'Data trainer tidak ditemukan.');
            redirect('/admin/trainers');
            return;
        }

        View::render('admin/trainers/form', [
            'title'     => 'Edit Data Trainer: ' . $trainer['name'],
            'trainer'   => $trainer,
            'activeNav' => 'trainers',
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $trainerId = (int) $id;
        $trainer = Trainer::find($trainerId);
        if (!$trainer) {
            flash('error', 'Data trainer tidak ditemukan.');
            redirect('/admin/trainers');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $specialization = trim($_POST['specialization'] ?? 'Pendampingan Trainer');
        $description = trim($_POST['description'] ?? '');
        $price = (float) ($_POST['price'] ?? 20000);
        $priceDetail = trim($_POST['price_detail'] ?? '4 pertemuan');
        $photo = trim($_POST['photo'] ?? '');
        $status = $_POST['status'] ?? 'active';

        if ($name === '') {
            flash('error', 'Nama trainer wajib diisi.');
            redirect("/admin/trainers/edit/{$trainerId}");
            return;
        }

        $updated = Trainer::update($trainerId, [
            'name'           => $name,
            'specialization' => $specialization ?: 'Pendampingan Trainer',
            'description'    => $description ?: null,
            'price'          => $price,
            'price_detail'   => $priceDetail ?: '4 pertemuan',
            'photo'          => $photo ?: null,
            'status'         => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ]);

        if ($updated) {
            flash('success', 'Data trainer berhasil diperbarui.');
            redirect('/admin/trainers');
        } else {
            flash('error', 'Gagal memperbarui data trainer.');
            redirect("/admin/trainers/edit/{$trainerId}");
        }
    }

    public function destroy(string $id): void
    {
        $trainerId = (int) $id;
        $deleted = Trainer::delete($trainerId);

        if ($deleted) {
            flash('success', 'Data trainer berhasil dihapus.');
        } else {
            flash('error', 'Gagal menghapus data trainer.');
        }

        redirect('/admin/trainers');
    }
}
