<!-- 1. TOP HEADER (BRANDING & LOGO) -->
<header class="top-header">
    <div class="container d-flex flex-row align-items-center justify-content-between flex-nowrap gap-3">
        <div class="text-start text-truncate pe-1" style="min-width: 0;">
            <div class="header-title-main font-utama mb-0 text-truncate">
                Balai Kekarantinaan Kesehatan Kelas II Sorong
            </div>
            <div class="header-subtitle text-truncate">
                Kementerian Kesehatan Republik Indonesia
            </div>
        </div>

        <div class="logo-slot d-flex align-items-center justify-content-end gap-2 flex-nowrap flex-shrink-0">
            <img src="{{ asset('images/bkksorong.gif') }}" alt="Logo Kemenkes BKK" title="BKK Kelas II Sorong" onerror="this.style.display='none'">
            <img src="{{ asset('images/logo-karkes.png') }}" alt="Logo Lambang Karkes" title="Kekarantinaan Kesehatan" onerror="this.style.display='none'">
            <img src="{{ asset('images/logo-tolak-korupsi.gif') }}" alt="Logo Tolak Korupsi" title="Zona Integritas Tolak Korupsi" onerror="this.style.display='none'">
        </div>
    </div>
</header>

<!-- 2. NAVIGASI MENU -->
<nav class="navbar navbar-expand-lg navbar-bkk py-1">
    <div class="container">
        <span class="navbar-brand text-white font-utama fs-6 d-lg-none mb-0">SI-VAKSIN BKK Sorong</span>
        <button class="navbar-toggler text-white border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Buka navigasi">
            <i class="bi bi-list fs-2 text-white"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ url('/') }}"><i class="bi bi-pencil-square me-1.5"></i> Formulir Pendaftaran</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://bkksorong.com" target="_blank" rel="noopener noreferrer"><i class="bi bi-building me-1.5"></i> Profil BKK</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#bantuan"><i class="bi bi-telephone me-1.5"></i> Kontak Layanan</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2 py-2 py-lg-0">
                <span class="hero-status-pill">
                    <i class="bi bi-shield-check"></i> Sistem Resmi Kemenkes RI
                </span>
            </div>
        </div>
    </div>
</nav>

<!-- 3. HERO BANNER -->
<section class="hero-section">
    <div class="container">
        <div class="mx-auto" style="max-width: 760px;">
            <span class="hero-kicker">SI-VAKSIN &middot; Pendaftaran Daring</span>
            <h1 class="font-utama hero-title">Pelayanan Vaksinasi Internasional</h1>
            <p class="hero-lead mb-4">
                Pendaftaran daring, unggah dokumen SINKARKES, serta penapisan awal kelayakan vaksinasi sebelum kedatangan di loket BKK Kelas II Sorong.
            </p>
            <div class="hero-steps d-inline-flex flex-wrap justify-content-center gap-2">
                <span class="hero-step-item"><span class="hero-step-num">1</span> Isi Data &amp; Berkas</span>
                <span class="hero-step-item"><span class="hero-step-num">2</span> Pilih Jadwal &amp; Vaksin</span>
                <span class="hero-step-item"><span class="hero-step-num">3</span> Penapisan &amp; Simpan Nomor</span>
            </div>
        </div>
    </div>
</section>
