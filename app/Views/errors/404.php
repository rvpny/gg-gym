<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | Guntur Geni Gym</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background-color: #0d0e12;
            color: #f1faee;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
        }

        .error-code {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 8rem;
            font-weight: 900;
            line-height: 1;
            color: #dc2626;
            margin-bottom: 0.5rem;
            letter-spacing: 2px;
        }

        .error-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .btn-home {
            background-color: #dc2626;
            color: #fff;
            font-weight: 700;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            text-transform: uppercase;
            display: inline-block;
            margin-top: 1.5rem;
            transition: all 0.2s ease;
        }

        .btn-home:hover {
            background-color: #c9182b;
            color: #fff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div>
        <div class="error-code">404</div>
        <h1 class="error-title">Target / Halaman Tidak Ditemukan</h1>
        <p class="text-muted" style="max-width: 480px; margin: 0 auto;">
            Halaman atau rute yang Anda tuju mungkin telah dipindahkan, dihapus, atau tidak pernah ada.
        </p>
        <div>
            <a href="<?= url('/') ?>" class="btn-home">
                <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
