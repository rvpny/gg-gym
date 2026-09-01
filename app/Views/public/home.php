<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Guntur Geni Gym Magelang — Pusat kebugaran taktis & fitness center terbaik di Kota Magelang. Fasilitas premium, trainer profesional, jam buka 06.30–21.00 WIB.">
  <meta name="keywords" content="Guntur Geni Gym, Gym Magelang, Fitness Magelang, Personal Trainer Magelang, Tactical Fitness Gelangan">
  <meta name="author" content="Guntur Geni Gym">

  <!-- Open Graph -->
  <meta property="og:title" content="Guntur Geni Gym — Tactical Fitness Magelang">
  <meta property="og:description" content="Gym paling intens di Magelang Tengah. Fasilitas standar militer, trainer tersertifikasi & atmosfer latihan energik.">
  <meta property="og:type" content="website">

  <title><?= e($title ?? 'Guntur Geni Gym | Tactical Fitness & Modern Gym Magelang') ?></title>

  <!-- Google Fonts: Barlow Condensed (Headings) + Inter (Body) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= asset('css/variables.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/components.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/sections.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/responsive.css') ?>">
</head>
<body>

  <!-- ═══════════════════════════════════════════════════════════════
       1. NAVBAR
       ═══════════════════════════════════════════════════════════════ -->
  <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark fixed-top"
       style="background: rgba(10,10,10,0.82);">
    <div class="container">
      <!-- Brand / Logo -->
      <a class="navbar-brand d-flex align-items-center gap-3" href="#home">
        <img src="<?= asset('assets/images/logo.webp') ?>" alt="Logo Guntur Geni Gym" class="brand-logo-img" width="42" height="42">
        <div class="brand-text-block">
          <span class="brand-title-main">GUNTUR<span>GENI</span></span>
          <span class="brand-subtitle-tag">GYM &bull; MAGELANG</span>
        </div>
      </a>

      <!-- Hamburger -->
      <button class="navbar-toggler border-0" type="button"
              data-bs-toggle="collapse" data-bs-target="#navbarNav"
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Nav Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">
          <li class="nav-item"><a class="nav-link px-3" href="#home">Beranda</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#about">Tentang</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#programs">Program</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#trainers">Trainer</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#gallery">Galeri</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#pricing">Membership</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#location">Lokasi</a></li>
          <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
            <a href="<?= url('/member/login') ?>" class="btn btn-outline-light px-4 py-2 fw-bold me-lg-2 d-block">
              <i class="fa-solid fa-user-lock me-1"></i> Member Login
            </a>
          </li>
          <li class="nav-item ms-lg-0 mt-2 mt-lg-0">
            <a href="#pricing" class="btn btn-primary px-4 py-2 fw-bold d-block">
              Daftar Sekarang
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main>
    <!-- ═══════════════════════════════════════════════════════════════
         2. HERO SECTION
         ═══════════════════════════════════════════════════════════════ -->
    <section id="home" class="hero">
      <div class="hero-bg-photo"></div>
      <div class="hero-overlay"></div>
      <div class="hero-accent-stripe"></div>

      <div class="container">
        <div class="hero-content fade-up">
          <div class="hero-eyebrow">
            <span class="hero-eyebrow-dot"></span>
            Tactical Fitness — Magelang
          </div>

          <h1 class="hero-title">
            KSATRIA GUNTUR GENI<br>
            <span class="accent-red">TETAP</span>
            <span class="accent-gold">MENYALA</span>
          </h1>

          <p class="hero-subtitle">
            Tempa fisik dan mentalmu di pusat kebugaran paling intens di Magelang.
            Fasilitas standar militer — untuk hasil yang tidak bisa ditawar.
          </p>

          <div class="hero-cta-group">
            <a href="#pricing" class="btn btn-primary btn-lg px-5 fw-bold">
              DAFTAR SEKARANG
            </a>
            <a href="#programs" class="btn btn-outline-light btn-lg px-5 fw-bold">
              LIHAT PROGRAM
            </a>
          </div>

          <div class="hero-stats-bar">
            <div class="hero-stat-item">
              <div class="hero-stat-num">
                <span class="counter" data-target="50" data-suffix="+">50+</span>
              </div>
              <div class="hero-stat-label">Member Aktif</div>
            </div>
            <div class="hero-stat-item">
              <div class="hero-stat-num">
                <span class="counter" data-target="3" data-suffix="+">3+</span>
              </div>
              <div class="hero-stat-label">Trainer Berpengalaman</div>
            </div>
            <div class="hero-stat-item">
              <div class="hero-stat-num">07:00</div>
              <div class="hero-stat-label">Buka Senin &ndash; Sabtu</div>
            </div>
            <div class="hero-stat-item">
              <div class="hero-stat-num" style="font-size: 1.6rem; line-height: 1.2;">GELANGAN</div>
              <div class="hero-stat-label">Magelang Tengah</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════════
         3. ABOUT SECTION
         ═══════════════════════════════════════════════════════════════ -->
    <section id="about" class="about-section py-5">
      <div class="container py-5">
        <div class="row align-items-center g-5">
          <div class="col-lg-5 fade-up">
            <div class="about-image-frame">
              <img src="<?= asset('assets/images/about.webp') ?>"
                   alt="Suasana Latihan di Guntur Geni Gym Magelang"
                   class="w-100 h-100 object-fit-cover"
                   loading="lazy"
                   width="540"
                   height="460">
              <div class="about-float-badge">
                <div class="about-float-icon">
                  <i class="fa-solid fa-dumbbell text-white"></i>
                </div>
                <div>
                  <div class="about-float-num">100<span class="text-flame">%</span></div>
                  <div class="about-float-label">Fokus &amp; Terarah</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7 fade-up">
            <div class="section-label">Tentang Kami</div>
            <h2 class="section-title mb-3">
              PUSAT LATIHAN<br>PALING DISIPLIN<br>
              <span class="text-flame">DI MAGELANG</span>
            </h2>
            <div class="divider-red"></div>
            <p class="section-desc mb-4">
              Guntur Geni Gym bukan sekadar tempat fitness biasa. Kami menerapkan
              standar disiplin tinggi untuk membantu Anda mencapai target fisik melalui
              program yang terukur, peralatan premium, dan bimbingan trainer berpengalaman.
            </p>
            <p class="mb-4" style="font-size:0.95rem; color: var(--text-muted);">
              Berlokasi di jantung Magelang Tengah, kami telah melayani ratusan member
              dari berbagai latar belakang — dari pemula hingga atlet kompetitif.
            </p>

            <div class="feature-grid">
              <div class="feature-box">
                <div class="feature-box-icon">
                  <svg viewBox="0 0 24 24"><path d="M20.57 14.86L22 13.43 20.57 12 17 15.57 8.43 7 12 3.43 10.57 2 9.14 3.43 7.71 2 6.29 3.43 4.86 2 3.43 3.43 2 4.86 3.43 6.29 2 7.71 3.43 9.14 2 10.57 3.43 12 7 8.43 15.57 17 12 20.57 13.43 22 14.86 20.57 16.29 22 17.71 20.57 19.14 22 20.57 20.57 22 19.14 20.57 17.71 22 16.29 20.57z"/></svg>
                </div>
                <h4>Alat Standar Impor</h4>
                <p>Peralatan beban berat dan cardio modern berkualitas tinggi.</p>
              </div>
              <div class="feature-box">
                <div class="feature-box-icon">
                  <svg viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                </div>
                <h4>Coach Berpengalaman</h4>
                <p>Trainer tersertifikasi untuk bimbingan teknis yang aman.</p>
              </div>
              <div class="feature-box">
                <div class="feature-box-icon">
                  <svg viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>
                </div>
                <h4>Jam Fleksibel</h4>
                <p>Buka 07.00–21.00 WIB, Senin sampai Sabtu.</p>
              </div>
              <div class="feature-box">
                <div class="feature-box-icon">
                  <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
                </div>
                <h4>Lingkungan Aman</h4>
                <p>Area bersih, terorganisir, dan kondusif untuk latihan intens.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════════
         4. PROGRAMS SECTION
         ═══════════════════════════════════════════════════════════════ -->
    <section id="programs" class="programs-section py-5">
      <div class="container py-5">
        <div class="row justify-content-center mb-5 text-center">
          <div class="col-lg-7 fade-up">
            <div class="section-label justify-content-center">Program Latihan</div>
            <h2 class="section-title">PILIH JALUR<br><span class="text-flame">KEKUATANMU</span></h2>
            <p class="section-desc mx-auto">
              Program utama yang dirancang untuk target fisik terukur — semua dipimpin
              oleh trainer berpengalaman dengan metodologi terarah.
            </p>
          </div>
        </div>

        <div class="row g-4">
          <?php if (!empty($workouts)): ?>
            <?php foreach ($workouts as $w): ?>
              <div class="col-md-4 fade-up">
                <div class="program-card h-100 d-flex flex-column justify-content-between">
                  <div>
                    <div class="program-icon-box">
                      <i class="fa-solid fa-fire text-danger fa-xl"></i>
                    </div>
                    <h3><?= e($w['name']) ?></h3>
                    <p><?= e($w['description'] ?? 'Program latihan intensif untuk hasil fisik optimal.') ?></p>
                  </div>
                  <div class="program-meta-row mt-3">
                    <span><?= e($w['target_muscle'] ?? 'Target Khusus') ?></span>
                    <span class="program-level">★ <?= e($w['total_exercises'] ?? 0) ?> Gerakan</span>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <!-- Fallback Default Programs -->
            <div class="col-md-4 fade-up">
              <div class="program-card">
                <div class="program-icon-box">
                  <svg viewBox="0 0 24 24"><path d="M20.57 14.86L22 13.43 20.57 12 17 15.57 8.43 7 12 3.43 10.57 2 9.14 3.43 7.71 2 6.29 3.43 4.86 2 3.43 3.43 2 4.86 3.43 6.29 2 7.71 3.43 9.14 2 10.57 3.43 12 7 8.43 15.57 17 12 20.57 13.43 22 14.86 20.57 16.29 22 17.71 20.57 19.14 22 20.57 20.57 22 19.14 20.57 17.71 22 16.29 20.57z"/></svg>
                </div>
                <h3>Hypertrophy</h3>
                <p>Fokus pada pembentukan massa otot secara simetris dan estetis. Menggunakan progressive overload yang terstruktur untuk hasil maksimal.</p>
                <div class="program-meta-row">
                  <span>3–5× / minggu</span>
                  <span class="program-level">★ Semua Level</span>
                </div>
              </div>
            </div>
            <div class="col-md-4 fade-up">
              <div class="program-card">
                <div class="program-icon-box">
                  <svg viewBox="0 0 24 24"><path d="M13.5 5.5c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zM9.8 8.9L7 23h2.1l1.8-8 2.1 2v6h2v-7.5l-2.1-2 .6-3C14.8 12 16.8 13 19 13v-2c-1.9 0-3.5-1-4.3-2.4l-1-1.6c-.4-.6-1-1-1.7-1-.3 0-.5.1-.8.1L6 8.3V13h2V9.6l1.8-.7z"/></svg>
                </div>
                <h3>Fat Loss</h3>
                <p>Pembakaran lemak intensif melalui kombinasi cardio HIIT dan latihan beban. Defisit kalori yang terencana untuk hasil yang berkelanjutan.</p>
                <div class="program-meta-row">
                  <span>4–6× / minggu</span>
                  <span class="program-level">★★ Intermediate</span>
                </div>
              </div>
            </div>
            <div class="col-md-4 fade-up">
              <div class="program-card">
                <div class="program-icon-box">
                  <svg viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A4.49 4.49 0 008 20c5 0 7-3 11-3h2V8h-4z"/></svg>
                </div>
                <h3>Tactical Strength</h3>
                <p>Kekuatan fungsional untuk performa fisik tingkat tinggi. Squat, deadlift, dan compound movement untuk kekuatan dunia nyata.</p>
                <div class="program-meta-row">
                  <span>3–4× / minggu</span>
                  <span class="program-level">★★★ Advanced</span>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════════
         5. GALLERY / CAROUSEL
         ═══════════════════════════════════════════════════════════════ -->
    <section id="gallery" class="gallery-section py-5">
      <div class="container py-5">
        <div class="row justify-content-center mb-5 text-center">
          <div class="col-lg-6 fade-up">
            <div class="section-label justify-content-center">Galeri Fasilitas</div>
            <h2 class="section-title">MEDAN TEMPUR<br><span class="text-flame">ANDA SIAP</span></h2>
          </div>
        </div>

        <div class="fade-up">
          <div id="gymCarousel" class="carousel slide gallery-carousel rounded-3 overflow-hidden shadow-lg border border-secondary border-opacity-25"
               data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active" data-bs-interval="4500">
                <img src="<?= asset('assets/images/facility.webp') ?>" class="d-block w-100" alt="Area Peralatan & Beban Guntur Geni Gym" loading="lazy">
                <div class="carousel-caption">
                  <h5 class="fw-bold text-uppercase">Area Beban &amp; Mesin Komersial</h5>
                  <p>Peralatan lengkap dan terawat untuk program pembentukan fisik dan kekuatan maksimal.</p>
                </div>
              </div>
              <div class="carousel-item" data-bs-interval="4500">
                <img src="<?= asset('assets/images/about.webp') ?>" class="d-block w-100" alt="Suasana Latihan Disiplin" loading="lazy">
                <div class="carousel-caption">
                  <h5 class="fw-bold text-uppercase">Atmosfer Latihan Intensif</h5>
                  <p>Lingkungan latihan kondusif dengan pendampingan instruktur yang fokus dan disiplin.</p>
                </div>
              </div>
              <div class="carousel-item" data-bs-interval="4500">
                <img src="<?= asset('assets/images/hero.webp') ?>" class="d-block w-100" alt="Fasilitas Pusat Kebugaran Guntur Geni" loading="lazy">
                <div class="carousel-caption">
                  <h5 class="fw-bold text-uppercase">Fasilitas Standar Atlet</h5>
                  <p>Zonasi latihan terstruktur untuk pemula hingga penggiat fitness berpengalaman.</p>
                </div>
              </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#gymCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#gymCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════════
         6. PRICING / MEMBERSHIP
         ═══════════════════════════════════════════════════════════════ -->
    <section id="pricing" class="pricing-section py-5">
      <div class="container py-5">
        <div class="row justify-content-center mb-5 text-center">
          <div class="col-lg-6 fade-up">
            <div class="section-label justify-content-center">Membership</div>
            <h2 class="section-title">PAKET<br><span class="text-flame">MEMBERSHIP</span></h2>
            <p class="section-desc mx-auto">
              Investasi untuk versi terbaik dirimu. Pilih paket yang sesuai dengan intensitas latihanmu.
            </p>
          </div>
        </div>

        <div class="row g-4 justify-content-center align-items-stretch">
          <?php if (!empty($memberships)): ?>
            <?php foreach ($memberships as $idx => $m): ?>
              <?php $isPopular = ($idx === 1); ?>
              <div class="col-md-6 col-lg-4 fade-up">
                <div class="card pricing-card h-100 <?= $isPopular ? 'card-featured' : '' ?>">
                  <?php if ($isPopular): ?>
                    <div class="pricing-badge">PALING DIMINATI</div>
                  <?php endif; ?>
                  <div class="card-body p-4 p-xl-5 d-flex flex-column justify-content-between">
                    <div>
                      <p class="pricing-plan-name <?= $isPopular ? 'text-flame' : '' ?>"><?= e($m['name']) ?></p>
                      <div class="pricing-price <?= $isPopular ? 'text-danger' : '' ?>">
                        Rp <?= number_format((float) $m['price'] / 1000, 0) ?>K
                      </div>
                      <p class="pricing-period">per <?= e($m['duration_days']) ?> hari</p>

                      <div class="mb-4">
                        <?php
                          $benefitsList = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $m['benefits'] ?? '')));
                          if (empty($benefitsList)) {
                            $benefitsList = ['Akses Seluruh Fasilitas', 'Loker & Ruang Ganti', 'Bebas Datang Kapanpun'];
                          }
                        ?>
                        <?php foreach ($benefitsList as $ben): ?>
                          <div class="pricing-feature">
                            <svg viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                            <?= e($ben) ?>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    </div>

                    <button class="btn <?= $isPopular ? 'btn-danger' : 'btn-outline-danger' ?> w-100 py-2 fw-bold open-join-modal"
                            data-plan="<?= e($m['name']) ?>">
                      AMBIL SEKARANG
                    </button>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12 text-center py-5 fade-up">
              <div class="p-4 rounded border border-secondary border-opacity-25 d-inline-block bg-dark bg-opacity-50">
                <i class="fa-solid fa-circle-info text-muted fs-3 d-block mb-2"></i>
                <p class="text-muted mb-0">Belum ada membership yang ditambahkan.</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════════
         7. TRAINER SERVICE (NON-MEMBERSHIP)
         ═══════════════════════════════════════════════════════════════ -->
    <section id="trainers" class="trainers-section py-5">
      <div class="container py-5">
        <div class="row justify-content-center mb-5 text-center">
          <div class="col-lg-7 fade-up">
            <div class="section-label justify-content-center">Layanan Personal Trainer</div>
            <h2 class="section-title">PENDAMPINGAN<br><span class="text-flame">TRAINER PROFESIONAL</span></h2>
            <p class="section-desc mx-auto">
              Layanan privat non-membership. Panduan form gerak, teknik angkat beban yang aman, dan pendisiplinan program intensif bersama instruktur berpengalaman.
            </p>
          </div>
        </div>

        <div class="row g-4 justify-content-center align-items-stretch">
          <?php if (!empty($trainers)): ?>
            <?php foreach ($trainers as $t): ?>
              <?php
                $waPhone = '085866330781';
                $waPhoneFormatted = '6285866330781';
                $trainerName = $t['name'] ?? 'Trainer';
                $waMessage = "Halo Admin Guntur Geni Gym, saya ingin Sewa Trainer " . $trainerName . " (Rp20.000 / 4 pertemuan). Mohon info jadwal dan pendaftarannya.";
                $waUrl = "https://wa.me/" . $waPhoneFormatted . "?text=" . rawurlencode($waMessage);
                $trainerPhoto = !empty($t['photo']) ? $t['photo'] : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80';
              ?>
              <div class="col-md-6 col-lg-4 fade-up">
                <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-lg position-relative d-flex flex-column justify-content-between trainer-card">
                  <div>
                    <div class="trainer-img-wrap">
                      <img src="<?= e($trainerPhoto) ?>" alt="<?= e($trainerName) ?>" class="w-100 h-100 object-fit-cover" onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80'">
                      <div class="trainer-img-overlay">
                        <span class="badge bg-danger text-uppercase px-2 py-1 fw-bold trainer-badge">
                          <?= e($t['specialization'] ?? 'Pendampingan Trainer') ?>
                        </span>
                      </div>
                    </div>
                    <div class="p-4">
                      <h4 class="fw-bold text-white mb-2"><?= e($trainerName) ?></h4>
                      <p class="text-muted small mb-3 trainer-desc">
                        <?= e($t['description'] ?? 'Pendampingan teknik latihan intensif, evaluasi repetisi, dan motivasi target fisik optimal.') ?>
                      </p>
                      <div class="p-3 rounded-3 bg-black bg-opacity-40 border border-secondary border-opacity-25 mb-4">
                        <small class="text-muted d-block text-uppercase fw-bold trainer-tarif-label">Tarif Sewa</small>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                          <span class="fs-4 fw-bold text-warning font-monospace">Rp <?= number_format((float) ($t['price'] ?? 20000), 0, ',', '.') ?></span>
                          <span class="text-muted small">/ <?= e($t['price_detail'] ?? '4 pertemuan') ?></span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="p-4 pt-0">
                    <a href="<?= $waUrl ?>" target="_blank" rel="noopener noreferrer" class="btn btn-danger w-100 py-3 fw-bold rounded-3 d-flex align-items-center justify-content-center gap-2 shadow-sm">
                      <i class="fa-brands fa-whatsapp fs-5"></i> Sewa Trainer
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12 text-center py-5 fade-up">
              <div class="p-4 rounded border border-secondary border-opacity-25 d-inline-block bg-dark bg-opacity-50">
                <i class="fa-solid fa-person-chalkboard text-muted fs-3 d-block mb-2"></i>
                <p class="text-muted mb-0">Layanan trainer sedang dalam pembaruan jadwal.</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════════
         8. TESTIMONIALS
         ═══════════════════════════════════════════════════════════════ -->
    <section id="testimonials" class="testimonials-section py-5">
      <div class="container py-5">
        <div class="row justify-content-center mb-5 text-center">
          <div class="col-lg-6 fade-up">
            <div class="section-label justify-content-center">Testimoni Member</div>
            <h2 class="section-title">APA KATA<br><span class="text-flame">MEREKA</span></h2>
          </div>
        </div>

        <div class="row g-4">
          <div class="col-md-4 fade-up">
            <div class="testimonial-card">
              <div class="testimonial-stars">★★★★★</div>
              <p class="testimonial-text">
                "Suasana gym-nya beda banget — serius tapi supportif. Trainer-nya juga
                nggak asal, beneran pantau progres gue tiap sesi."
              </p>
              <div class="testimonial-author">Dimas</div>
              <div class="testimonial-role">Member Bulanan — Sejak 2026</div>
            </div>
          </div>
          <div class="col-md-4 fade-up">
            <div class="testimonial-card">
              <div class="testimonial-stars">★★★★★</div>
              <p class="testimonial-text">
                "Dalam 3 bulan berat badan turun 8 kg. Program Fat Loss di sini
                structured banget. Harganya juga sangat terjangkau untuk Magelang."
              </p>
              <div class="testimonial-author">Yovi</div>
              <div class="testimonial-role">Program Fat Loss — Sejak 2026</div>
            </div>
          </div>
          <div class="col-md-4 fade-up">
            <div class="testimonial-card">
              <div class="testimonial-stars">★★★★★</div>
              <p class="testimonial-text">
                "Peralatan lengkap, bersih, dan terawat. Saya sudah pernah gym di
                beberapa tempat di Magelang, dan Guntur Geni yang paling recommended."
              </p>
              <div class="testimonial-author">Agung Budi</div>
              <div class="testimonial-role">Member 3 Bulan — Sejak 2026</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════════
         8. LOCATION & CONTACT FORM
         ═══════════════════════════════════════════════════════════════ -->
    <section id="location" class="location-section py-5">
      <div class="container py-5">
        <div class="row g-5 align-items-center">
          <div class="col-lg-5 fade-up">
            <div class="section-label">Lokasi &amp; Kontak</div>
            <h2 class="section-title mb-4">TEMUKAN<br><span class="text-flame">KAMI</span></h2>

            <div class="info-row">
              <div class="info-icon">
                <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
              </div>
              <div class="info-text">
                <strong>Alamat</strong>
                <span>Jl. Dr. Koesen Hirohusodo Timur, Gelangan,<br>Kec. Magelang Tengah, Kota Magelang 56112</span>
              </div>
            </div>

            <div class="info-row">
              <div class="info-icon">
                <svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
              </div>
              <div class="info-text">
                <strong>Jam Operasional</strong>
                <span>Senin – Sabtu: 07.30 – 21.00 WIB</span>
                <br><span style="color: var(--primary-500); font-weight: 700; font-size:0.9rem;">Minggu: Tutup</span>
              </div>
            </div>

            <div class="info-row">
              <div class="info-icon">
                <svg viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
              </div>
              <div class="info-text">
                <strong>Instagram</strong>
                <span>
                  <a href="https://www.instagram.com/gym.guntur_geni" target="_blank" rel="noopener" style="color: var(--text-muted); text-decoration: none;">
                    @gym.guntur_geni
                  </a>
                </span>
              </div>
            </div>

            <div class="ratio ratio-16x9 rounded-4 overflow-hidden mt-4" style="border: 1px solid rgba(255,255,255,0.12);">
              <iframe
                src="https://www.google.com/maps?q=-7.4711842,110.2221789&z=16&output=embed"
                width="600"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Map Lokasi Guntur Geni Fitness Center"
              ></iframe>
            </div>

            <a href="https://share.google/h8ZCGQ0nk6QjNFDZx" target="_blank" rel="noopener" class="btn btn-warning btn-lg px-5 fw-bold mt-2" id="btn-maps">
              BUKA DI GOOGLE MAPS
            </a>
          </div>

          <div class="col-lg-7 fade-up" id="contact">
            <!-- Contact Message Form -->
            <div class="p-4 rounded-4" style="background: rgba(24, 27, 34, 0.9); border: 1px solid rgba(255,255,255,0.08);">
              <h4 class="fw-bold text-white mb-2 font-monospace">KIRIM PESAN</h4>
              <p class="text-muted small mb-3">Punya pertanyaan seputar fasilitas atau konsultasi program? Tulis pesan Anda.</p>

              <?php if (has_flash('contact_success')): ?>
                <div class="alert alert-success border-0 bg-success bg-opacity-25 text-white mb-3">
                  <i class="fa-solid fa-circle-check me-2 text-success"></i> <?= e(get_flash('contact_success')) ?>
                </div>
              <?php endif; ?>

              <?php if (has_flash('contact_error')): ?>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-25 text-white mb-3">
                  <i class="fa-solid fa-circle-exclamation me-2 text-danger"></i> <?= e(get_flash('contact_error')) ?>
                </div>
              <?php endif; ?>

              <form action="<?= url('/contact') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="row g-3">
                  <div class="col-12 col-md-6">
                    <label class="form-label text-muted small fw-bold">NAMA LENGKAP <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control bg-dark border-secondary text-white" placeholder="Nama Anda" required>
                  </div>
                  <div class="col-12 col-md-6">
                    <label class="form-label text-muted small fw-bold">WHATSAPP / NO. HP</label>
                    <input type="tel" name="phone" class="form-control bg-dark border-secondary text-white" placeholder="085866330781">
                  </div>
                  <div class="col-12">
                    <label class="form-label text-muted small fw-bold">EMAIL</label>
                    <input type="email" name="email" class="form-control bg-dark border-secondary text-white" placeholder="email@contoh.com">
                  </div>
                  <div class="col-12">
                    <label class="form-label text-muted small fw-bold">PESAN ANDA <span class="text-danger">*</span></label>
                    <textarea name="message" rows="3" class="form-control bg-dark border-secondary text-white" placeholder="Tuliskan pertanyaan Anda..." required></textarea>
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                      <i class="fa-solid fa-paper-plane me-2"></i> KIRIM PESAN SEKARANG
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ═══════════════════════════════════════════════════════════════
       9. FOOTER
       ═══════════════════════════════════════════════════════════════ -->
  <footer class="site-footer">
    <div class="container">
      <div class="row g-4 g-lg-5">
        <div class="col-lg-5">
          <span class="footer-logo-text">GUNTUR<span>GENI</span></span>
          <p class="footer-desc">
            Membangun disiplin dan kekuatan fisik bagi warga Magelang. Kami bukan sekadar gym —
            kami adalah tempat di mana karakter dibentuk.
          </p>
          <div class="d-flex gap-2 mt-4">
            <a href="https://www.instagram.com/gym.guntur_geni" target="_blank" rel="noopener" class="social-btn" aria-label="Instagram">
              <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </a>
            <a href="https://wa.me/6285866330781" target="_blank" rel="noopener" class="social-btn" aria-label="WhatsApp">
              <svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.464 3.488"/></svg>
            </a>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="footer-col-title">Navigasi</div>
          <nav>
            <a class="footer-link" href="#home">Beranda</a>
            <a class="footer-link" href="#about">Tentang Kami</a>
            <a class="footer-link" href="#programs">Program Latihan</a>
            <a class="footer-link" href="#trainers">Layanan Trainer</a>
            <a class="footer-link" href="#pricing">Membership</a>
            <a class="footer-link" href="#gallery">Galeri</a>
            <a class="footer-link" href="#location">Lokasi</a>
          </nav>
        </div>

        <div class="col-sm-6 col-lg-4">
          <div class="footer-col-title">Jam Operasional</div>
          <div style="font-size:0.9rem;">
            <div class="d-flex justify-content-between py-2 border-bottom" style="border-color: var(--border-subtle) !important;">
              <span style="color: var(--text-muted);">Senin – Sabtu</span>
              <span style="color: var(--text-main); font-weight: 600;">07.00 – 21.00</span>
            </div>
            <div class="d-flex justify-content-between py-2">
              <span style="color: var(--text-muted);">Minggu</span>
              <span style="color: var(--primary-500); font-weight: 700;">TUTUP</span>
            </div>
          </div>
          <div class="mt-4">
            <a href="#pricing" class="btn btn-primary w-100 fw-bold">
              DAFTAR MEMBER
            </a>
          </div>
        </div>
      </div>

      <hr class="footer-divider">

      <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
        <p class="footer-bottom-text mb-0">
          &copy; 2026 Guntur Geni Gym Magelang. All rights reserved.
        </p>
        <p class="footer-bottom-text mb-0">
          <a href="<?= url('/admin/login') ?>" class="text-muted text-decoration-none small">Admin Portal</a>
        </p>
      </div>
    </div>
  </footer>

  <!-- Centralized Bootstrap Toast Container for Public Contact Form -->
  <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    <?php if (has_flash('contact_success')): ?>
      <div class="toast align-items-center bg-success text-white border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4500" data-bs-autohide="true">
        <div class="d-flex">
          <div class="toast-body d-flex align-items-center gap-3 py-3 px-3 fs-6">
            <i class="fa-solid fa-circle-check fa-xl text-white"></i>
            <div>
              <strong class="d-block small text-uppercase fw-bold" style="letter-spacing: 0.5px; opacity: 0.9;">Pesan Terkirim</strong>
              <span><?= e(get_flash('contact_success')) ?></span>
            </div>
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>
    <?php endif; ?>
    <?php if (has_flash('contact_error')): ?>
      <div class="toast align-items-center bg-danger text-white border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4500" data-bs-autohide="true">
        <div class="d-flex">
          <div class="toast-body d-flex align-items-center gap-3 py-3 px-3 fs-6">
            <i class="fa-solid fa-triangle-exclamation fa-xl text-white"></i>
            <div>
              <strong class="d-block small text-uppercase fw-bold" style="letter-spacing: 0.5px; opacity: 0.9;">Gagal Mengirim</strong>
              <span><?= e(get_flash('contact_error')) ?></span>
            </div>
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Modal Pendaftaran Member -->
  <div class="modal fade" id="joinModal" tabindex="-1" aria-labelledby="modalPlanTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-dark text-white border-secondary">
        <div class="modal-header border-secondary">
          <h5 class="modal-title font-monospace fw-bold" id="modalPlanTitle">PENDAFTARAN MEMBER</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="joinForm" novalidate>
            <input type="hidden" id="modalPlanInput" value="">

            <div class="mb-3">
              <label class="form-label text-muted small fw-bold" for="modalName">Nama Lengkap</label>
              <input type="text" class="form-control bg-black border-secondary text-white" id="modalName"
                     placeholder="Masukkan nama lengkap Anda" required autocomplete="name">
            </div>

            <div class="mb-4">
              <label class="form-label text-muted small fw-bold" for="modalPhone">Nomor WhatsApp</label>
              <input type="tel" class="form-control bg-black border-secondary text-white" id="modalPhone"
                     placeholder="Contoh: 085866330781" required autocomplete="tel">
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" id="btn-modal-submit">
              <i class="fa-brands fa-whatsapp me-2"></i> LANJUTKAN KE WHATSAPP
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= asset('js/main.js') ?>"></script>
  <script src="<?= asset('js/navigation.js') ?>"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const toastElList = [].slice.call(document.querySelectorAll('.toast'));
      toastElList.map(function (toastEl) {
        const toast = new bootstrap.Toast(toastEl, { delay: 4500 });
        toast.show();
        return toast;
      });
    });

    document.querySelectorAll('.open-join-modal').forEach(btn => {
      btn.addEventListener('click', function () {
        const plan = this.getAttribute('data-plan') || 'Member Baru';
        document.getElementById('modalPlanTitle').textContent = 'DAFTAR: ' + plan.toUpperCase();
        document.getElementById('modalPlanInput').value = plan;
        new bootstrap.Modal(document.getElementById('joinModal')).show();
      });
    });

    document.getElementById('joinForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const name  = document.getElementById('modalName').value.trim();
      const phone = document.getElementById('modalPhone').value.trim();
      const plan  = document.getElementById('modalPlanInput').value;
      if (!name || !phone) return;

      const wa   = '6285866330781';
      const text = `Halo Admin Guntur Geni Gym! Saya *${name}* (📱 ${phone}) ingin mendaftar paket *${plan}*. Tolong info prosedur selanjutnya ya!`;
      window.open(`https://wa.me/${wa}?text=${encodeURIComponent(text)}`, '_blank');

      bootstrap.Modal.getInstance(document.getElementById('joinModal')).hide();
      this.reset();
    });

    (function () {
      const nav = document.getElementById('mainNavbar');
      const onScroll = () => {
        if (window.scrollY > 50) {
          nav.classList.add('scrolled');
        } else {
          nav.classList.remove('scrolled');
        }
      };
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    })();
  </script>
</body>
</html>
