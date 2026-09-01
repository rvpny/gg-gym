<?php

namespace App\Controllers\Admin;

use App\Core\View;
use App\Models\User;
use App\Models\Membership;

class MemberController
{
    /**
     * Display listing of members with search & filter
     */
    public function index(): void
    {
        $search = trim($_GET['search'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $membershipId = trim($_GET['membership_id'] ?? '');
        $membershipStatus = trim($_GET['membership_status'] ?? '');

        $filters = [
            'search'            => $search,
            'status'            => $status,
            'membership_id'     => $membershipId ? (int) $membershipId : null,
            'membership_status' => $membershipStatus,
        ];

        $members = User::all($filters);
        $memberships = Membership::all();

        $stats = [
            'total'         => User::count(),
            'active'        => User::countActive(),
            'expiring_soon' => User::countExpiringSoon(7),
            'expired'       => User::countExpired(),
        ];

        View::render('admin/members/index', [
            'title'       => 'Manajemen Member - Admin Guntur Geni Gym',
            'members'     => $members,
            'memberships' => $memberships,
            'filters'     => $filters,
            'stats'       => $stats,
            'activeNav'   => 'members',
        ], 'layouts/admin');
    }

    /**
     * Show form to register a new member
     */
    public function create(): void
    {
        $memberships = Membership::all(true);

        View::render('admin/members/form', [
            'title'       => 'Tambah Member Baru',
            'member'      => null,
            'memberships' => $memberships,
            'activeNav'   => 'members',
        ], 'layouts/admin');
    }

    /**
     * Store newly created member
     */
    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $membershipId = !empty($_POST['membership_id']) ? (int) $_POST['membership_id'] : null;
        $startDate = trim($_POST['start_date'] ?? '');
        $endDate = trim($_POST['end_date'] ?? '');
        $notes = trim($_POST['notes'] ?? '');
        $status = $_POST['status'] ?? 'active';

        // Validation
        if ($name === '') {
            flash('error', 'Nama lengkap member wajib diisi.');
            save_old_input();
            redirect('/admin/members/create');
            return;
        }

        // Clean phone number (format 08... or 62...)
        if ($phone !== '') {
            $phone = preg_replace('/[^0-9+]/', '', $phone);
        }

        // If membership selected and start_date is set, calculate end_date if empty
        if ($membershipId && $startDate !== '' && $endDate === '') {
            $plan = Membership::find($membershipId);
            if ($plan && !empty($plan['duration_days'])) {
                $endDate = date('Y-m-d', strtotime($startDate . ' +' . ((int) $plan['duration_days']) . ' days'));
            }
        }

        // Activation code for the member website account (created on registration)
        $activationCode = User::newActivationCode();

        $createdId = User::create([
            'name'            => $name,
            'phone'           => $phone ?: null,
            'email'           => $email ?: null,
            'activation_code' => $activationCode,
            'membership_id'   => $membershipId,
            'start_date'      => $startDate ?: null,
            'end_date'        => $endDate ?: null,
            'notes'           => $notes ?: null,
            'status'          => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ]);

        clear_old_input();

        if ($createdId) {
            flash('success', 'Member "' . $name . '" berhasil didaftarkan. Kode aktivasi website: ' . $activationCode);
            redirect('/admin/members');
        } else {
            flash('error', 'Gagal mendaftarkan member. Periksa kembali format data (kemungkinan email sudah terdaftar).');
            redirect('/admin/members/create');
        }
    }

    /**
     * Show detail view of a member
     */
    public function show(string $id): void
    {
        $memberId = (int) $id;
        $member = User::find($memberId);

        if (!$member) {
            flash('error', 'Data member tidak ditemukan.');
            redirect('/admin/members');
            return;
        }

        View::render('admin/members/show', [
            'title'     => 'Detail Member: ' . $member['name'],
            'member'    => $member,
            'activeNav' => 'members',
        ], 'layouts/admin');
    }

    /**
     * Show form to edit an existing member
     */
    public function edit(string $id): void
    {
        $memberId = (int) $id;
        $member = User::find($memberId);

        if (!$member) {
            flash('error', 'Data member tidak ditemukan.');
            redirect('/admin/members');
            return;
        }

        $memberships = Membership::all();

        View::render('admin/members/form', [
            'title'       => 'Edit Member: ' . $member['name'],
            'member'      => $member,
            'memberships' => $memberships,
            'activeNav'   => 'members',
        ], 'layouts/admin');
    }

    /**
     * Update an existing member
     */
    public function update(string $id): void
    {
        $memberId = (int) $id;
        $member = User::find($memberId);

        if (!$member) {
            flash('error', 'Data member tidak ditemukan.');
            redirect('/admin/members');
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $membershipId = !empty($_POST['membership_id']) ? (int) $_POST['membership_id'] : null;
        $startDate = trim($_POST['start_date'] ?? '');
        $endDate = trim($_POST['end_date'] ?? '');
        $notes = trim($_POST['notes'] ?? '');
        $status = $_POST['status'] ?? 'active';

        if ($name === '') {
            flash('error', 'Nama lengkap member wajib diisi.');
            redirect("/admin/members/edit/{$memberId}");
            return;
        }

        if ($phone !== '') {
            $phone = preg_replace('/[^0-9+]/', '', $phone);
        }

        // Auto calculate end date if plan selected and end date is empty
        if ($membershipId && $startDate !== '' && $endDate === '') {
            $plan = Membership::find($membershipId);
            if ($plan && !empty($plan['duration_days'])) {
                $endDate = date('Y-m-d', strtotime($startDate . ' +' . ((int) $plan['duration_days']) . ' days'));
            }
        }

        $updated = User::update($memberId, [
            'name'          => $name,
            'phone'         => $phone ?: null,
            'email'         => $email ?: null,
            'membership_id' => $membershipId,
            'start_date'    => $startDate ?: null,
            'end_date'      => $endDate ?: null,
            'notes'         => $notes ?: null,
            'status'        => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ]);

        if ($updated) {
            flash('success', 'Data member "' . $name . '" berhasil diperbarui.');
            redirect('/admin/members');
        } else {
            flash('error', 'Gagal memperbarui data member.');
            redirect("/admin/members/edit/{$memberId}");
        }
    }

    /**
     * Toggle status active/inactive
     */
    public function toggleStatus(string $id): void
    {
        $memberId = (int) $id;
        $member = User::find($memberId);

        if (!$member) {
            flash('error', 'Data member tidak ditemukan.');
            redirect('/admin/members');
            return;
        }

        $success = User::toggleStatus($memberId);

        if ($success) {
            $newStatus = $member['status'] === 'active' ? 'dinonaktifkan' : 'diaktifkan';
            flash('success', "Member {$member['name']} berhasil {$newStatus}.");
        } else {
            flash('error', 'Gagal mengubah status member.');
        }

        redirect('/admin/members');
    }

    /**
     * Delete a member
     */
    public function destroy(string $id): void
    {
        $memberId = (int) $id;
        $member = User::find($memberId);

        if (!$member) {
            flash('error', 'Data member tidak ditemukan.');
            redirect('/admin/members');
            return;
        }

        $deleted = User::delete($memberId);

        if ($deleted) {
            flash('success', "Member {$member['name']} berhasil dihapus.");
        } else {
            flash('error', 'Gagal menghapus data member.');
        }

        redirect('/admin/members');
    }
}
