<?php

session_start();

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Guntur Geni Gym</title>
</head>
<body>

    <h1>Admin Login</h1>

    <?php if (isset($_GET['error'])): ?>
        <p>Username atau password salah.</p>
    <?php endif; ?>

    <form action="authenticate.php" method="POST">
        <div>
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                required
                autocomplete="username"
            >
        </div>

        <div>
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="current-password"
            >
        </div>

        <button type="submit">Login</button>
    </form>

</body>
</html>