<?php

session_start();

function requireAdmin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: /web-gg/admin/login.php');
        exit;
    }
}