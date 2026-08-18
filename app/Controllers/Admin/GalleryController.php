<?php

namespace App\Controllers\Admin;

use App\Core\View;
use App\Models\Gallery;

class GalleryController
{
    public function index(): void
    {
        $gallery = Gallery::all();

        View::render('admin/gallery/index', [
            'title'     => 'Galeri & Fasilitas - Admin Guntur Geni Gym',
            'gallery'   => $gallery,
            'activeNav' => 'gallery',
        ], 'layouts/admin');
    }

    public function create(): void
    {
        View::render('admin/gallery/form', [
            'title'     => 'Tambah Foto / Media Galeri',
            'item'      => null,
            'activeNav' => 'gallery',
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $title = trim($_POST['title'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? 'facility');
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        if ($image === '') {
            flash('error', 'Path / URL gambar wajib diisi.');
            save_old_input();
            redirect('/admin/gallery/create');
            return;
        }

        $created = Gallery::create([
            'title'       => $title ?: null,
            'image'       => $image,
            'description' => $description ?: null,
            'category'    => $category ?: 'facility',
            'sort_order'  => $sortOrder,
            'status'      => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ]);

        clear_old_input();

        if ($created) {
            flash('success', 'Foto galeri berhasil ditambahkan.');
            redirect('/admin/gallery');
        } else {
            flash('error', 'Gagal menambahkan foto galeri.');
            redirect('/admin/gallery/create');
        }
    }

    public function edit(string $id): void
    {
        $item = Gallery::find((int) $id);
        if (!$item) {
            flash('error', 'Foto galeri tidak ditemukan.');
            redirect('/admin/gallery');
            return;
        }

        View::render('admin/gallery/form', [
            'title'     => 'Edit Foto Galeri: ' . ($item['title'] ?? '#' . $item['id']),
            'item'      => $item,
            'activeNav' => 'gallery',
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $galleryId = (int) $id;
        $item = Gallery::find($galleryId);
        if (!$item) {
            flash('error', 'Foto galeri tidak ditemukan.');
            redirect('/admin/gallery');
            return;
        }

        $title = trim($_POST['title'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? 'facility');
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $status = $_POST['status'] ?? 'active';

        if ($image === '') {
            flash('error', 'Path / URL gambar wajib diisi.');
            redirect("/admin/gallery/edit/{$galleryId}");
            return;
        }

        $updated = Gallery::update($galleryId, [
            'title'       => $title ?: null,
            'image'       => $image,
            'description' => $description ?: null,
            'category'    => $category ?: 'facility',
            'sort_order'  => $sortOrder,
            'status'      => in_array($status, ['active', 'inactive']) ? $status : 'active',
        ]);

        if ($updated) {
            flash('success', 'Foto galeri berhasil diperbarui.');
            redirect('/admin/gallery');
        } else {
            flash('error', 'Gagal memperbarui foto galeri.');
            redirect("/admin/gallery/edit/{$galleryId}");
        }
    }

    public function destroy(string $id): void
    {
        $galleryId = (int) $id;
        $deleted = Gallery::delete($galleryId);

        if ($deleted) {
            flash('success', 'Foto galeri berhasil dihapus.');
        } else {
            flash('error', 'Gagal menghapus foto galeri.');
        }

        redirect('/admin/gallery');
    }
}
