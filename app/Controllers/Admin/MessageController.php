<?php

namespace App\Controllers\Admin;

use App\Core\View;
use App\Models\Message;

class MessageController
{
    public function index(): void
    {
        $messages = Message::all();

        View::render('admin/messages/index', [
            'title'     => 'Pesan Masuk (Inbox) - Admin Guntur Geni Gym',
            'messages'  => $messages,
            'activeNav' => 'messages',
        ], 'layouts/admin');
    }

    public function view(string $id): void
    {
        $messageId = (int) $id;
        $message = Message::find($messageId);

        if (!$message) {
            flash('error', 'Pesan tidak ditemukan.');
            redirect('/admin/messages');
            return;
        }

        // Mark message as read
        Message::markAsRead($messageId);

        View::render('admin/messages/view', [
            'title'     => 'Detail Pesan: ' . ($message['subject'] ?? 'Pesan #' . $message['id']),
            'message'   => $message,
            'activeNav' => 'messages',
        ], 'layouts/admin');
    }

    public function destroy(string $id): void
    {
        $messageId = (int) $id;
        $deleted = Message::delete($messageId);

        if ($deleted) {
            flash('success', 'Pesan berhasil dihapus.');
        } else {
            flash('error', 'Gagal menghapus pesan.');
        }

        redirect('/admin/messages');
    }
}
