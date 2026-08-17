<?php

require_once __DIR__ . '/../config/auth.php';
requireAdmin();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Guntur Geni Gym</title>
</head>
<body>

    <h1>Dashboard Admin</h1>

    <p>
        Selamat datang,
        <?= htmlspecialchars($_SESSION['admin_name'], ENT_QUOTES, 'UTF-8') ?>.
    </p>

    <nav>
        <a href="#">Membership</a>
        <a href="#">Workout</a>
        <a href="#">Exercise</a>
        <a href="#">Gallery</a>
        <a href="#">Messages</a>
        <a href="logout.php">Logout</a>
    </nav>

</body>
</html>