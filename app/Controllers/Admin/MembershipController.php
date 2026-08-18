<?php

namespace App\Controllers\Admin;

use App\Core\View;
use App\Models\Membership;

class MembershipController
{
    public function index(): void
    {
        $memberships = Membership::all();

        View::render('admin/memberships/index', [
            'title'       => 'Manajemen Membership - Admin Guntur Geni Gym',
            'memberships' => $memberships,
            'activeNav'   => 'memberships',
        ], 'layouts/admin');
    }

    public function create(): void
    {
        View::render('admin/memberships/form', [
            'title'      => 'Tambah Paket Membership',
            'membership' => null,
            'activeNav'  => 'memberships',
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $durationDays = (int) ($_POST['duration_days'] ?? 0);
        $price = (float) ($_POST['price'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $benefits = trim($_POST['benefits'] ?? '');
        $status = $_POST['status'] ?? 'active';

        if ($name === '' || $durationDays <= 0 || $price < 0) {
            flash('error', 'Nama paket, durasi (hari), dan harga harus diisi dengan benar.');
            save_old_input();
            redirect('/admin/memberships/create');
            return;
        }

        $created = Membership::create([
            'name'          => $name,
            'duration_days' => $durationDays,
            'price'         => $price,
            'description'   => $description ?: null,
            'benefits'      => $benefits ?: null,
            'status'        => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ]);

        clear_old_input();

        if ($created) {
            flash('success', 'Paket membership berhasil ditambahkan.');
            redirect('/admin/memberships');
        } else {
            flash('error', 'Gagal menambahkan paket membership.');
            redirect('/admin/memberships/create');
        }
    }

    public function edit(string $id): void
    {
        $membership = Membership::find((int) $id);
        if (!$membership) {
            flash('error', 'Paket membership tidak ditemukan.');
            redirect('/admin/memberships');
            return;
        }

        View::render('admin/memberships/form', [
            'title'      => 'Edit Paket Membership: ' . $membership['name'],
            'membership' => $membership,
            'activeNav'  => 'memberships',
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $membershipId = (int) $id;
        $membership = Membership::find($membershipId);
        if (!$membership) {
            flash('error', 'Paket membership tidak ditemukan.');
            redirect('/admin/memberships');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $durationDays = (int) ($_POST['duration_days'] ?? 0);
        $price = (float) ($_POST['price'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $benefits = trim($_POST['benefits'] ?? '');
        $status = $_POST['status'] ?? 'active';

        if ($name === '' || $durationDays <= 0 || $price < 0) {
            flash('error', 'Nama paket, durasi (hari), dan harga harus diisi dengan benar.');
            redirect("/admin/memberships/edit/{$membershipId}");
            return;
        }

        $updated = Membership::update($membershipId, [
            'name'          => $name,
            'duration_days' => $durationDays,
            'price'         => $price,
            'description'   => $description ?: null,
            'benefits'      => $benefits ?: null,
            'status'        => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ]);

        if ($updated) {
            flash('success', 'Paket membership berhasil diperbarui.');
            redirect('/admin/memberships');
        } else {
            flash('error', 'Gagal memperbarui paket membership.');
            redirect("/admin/memberships/edit/{$membershipId}");
        }
    }

    public function destroy(string $id): void
    {
        $membershipId = (int) $id;
        $deleted = Membership::delete($membershipId);

        if ($deleted) {
            flash('success', 'Paket membership berhasil dihapus.');
        } else {
            flash('error', 'Gagal menghapus paket membership.');
        }

        redirect('/admin/memberships');
    }
}
