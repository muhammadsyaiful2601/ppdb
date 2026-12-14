<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB {{ date('Y') }}/{{ date('Y') + 1 }} — SD IT Nurul Ummah tigo Jangko | SDIT</title>
    <meta name="description"
        content="Penerimaan Peserta Didik Baru SD IT NURUL UMMAHT IGO JANGKO. Daftarkan putra-putri Anda secara online.">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Tailwind (utility untuk ikon/logo; preflight dimatikan agar tidak bentrok dengan Bootstrap) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: {
                preflight: false
            },
            theme: {
                extend: {
                    boxShadow: {
                        xs: '0 1px 2px 0 rgb(15 23 42 / 0.05)'
                    }
                }
            }
        };
    </script>
    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('storage/logo.jpeg') }}">
</head>

<style>
    /* ===== VARIABEL WARNA ===== */
    :root {
        --primary: #1a6b3a;
        --primary-dark: #1a6b3a;
        --secondary: #148f77;
        --accent: #f39c12;
        --light-bg: #f0f4f8;
        --text-muted: #6c757d;
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: #fff;
        color: #1a1a2e;
    }

    /* ===== NAVBAR ===== */
    .navbar {
        background: #fff;
        border-bottom: 1px solid #e8ecf0;
        padding: 0 2rem;
        min-height: 64px;
        position: sticky;
        top: 0;
        z-index: 1050;
        box-shadow: 0 1px 12px rgba(0, 0, 0, .05);
        isolation: isolate;
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        text-decoration: none;
    }

    /* Tailwind's .collapse utility conflicts with Bootstrap's collapse component. */
    .navbar .navbar-collapse {
        visibility: visible;
    }

    .brand-logo {
        width: 40px;
        height: 40px;
        background: var(--primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 14px;
    }

    .brand-name {
        font-size: 15px;
        font-weight: 700;
        color: var(--primary);
        line-height: 1.2;
    }

    .brand-sub {
        font-size: 11px;
        color: var(--text-muted);
    }

    .nav-link {
        font-size: 14px;
        color: #555;
        padding: 0 14px !important;
    }

    .nav-link:hover {
        color: var(--primary);
    }

    .btn-masuk {
        border: 1px solid var(--primary);
        color: var(--primary);
        padding: 7px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-masuk:hover {
        background: #f0f4f8;
    }

    .btn-daftar-nav {
        background: var(--primary);
        color: #fff;
        padding: 8px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-daftar-nav:hover {
        background: var(--primary-dark);
        color: #fff;
    }

    /* ===== HERO ===== */
    .hero {
        background: linear-gradient(135deg, #f8faff 0%, #edf3fb 60%, #e8f8f5 100%);
        padding: 80px 0 60px;
        border-bottom: 1px solid #e0e8f0;
        text-align: center;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #e8f4fd;
        color: var(--primary);
        border: 1px solid #b8d8f0;
        border-radius: 30px;
        padding: 5px 16px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .hero-badge .dot {
        width: 7px;
        height: 7px;
        background: #27ae60;
        border-radius: 50%;
        animation: pulse 1.8s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: .4;
        }
    }

    .hero h1 {
        font-size: 42px;
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 16px;
        color: #0f1f3d;
    }

    .hero h1 .accent {
        color: var(--primary);
    }

    .hero .lead {
        font-size: 16px;
        color: #5a6b82;
        max-width: 520px;
        margin: 0 auto 32px;
        line-height: 1.75;
    }

    .hero-cta {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-hero-primary {
        background: var(--primary);
        color: #fff;
        padding: 14px 32px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-hero-primary:hover {
        background: var(--primary-dark);
        color: #fff;
    }

    .btn-hero-outline {
        border: 1.5px solid #c8d8e8;
        color: var(--primary);
        padding: 14px 32px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
    }

    .btn-hero-outline:hover {
        border-color: var(--primary);
        background: #f0f4f8;
        color: var(--primary);
    }

    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 0;
        margin-top: 48px;
        border-top: 1px solid #d8e6f0;
        padding-top: 32px;
        flex-wrap: wrap;
    }

    .stat-item {
        text-align: center;
        padding: 0 36px;
        border-right: 1px solid #d8e6f0;
    }

    .stat-item:last-child {
        border-right: none;
    }

    .stat-num {
        font-size: 28px;
        font-weight: 700;
        color: var(--primary);
    }

    .stat-lbl {
        font-size: 13px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    /* ===== SECTION UMUM ===== */
    section {
        padding: 64px 0;
    }

    .section-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--primary);
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-bottom: 8px;
    }

    .section-title {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 10px;
        color: #0f1f3d;
    }

    .section-sub {
        font-size: 15px;
        color: var(--text-muted);
        line-height: 1.75;
    }

    /* ===== JENJANG ===== */
    .jenjang-card {
        border: 1px solid #e0e8f2;
        border-radius: 16px;
        padding: 28px 24px;
        text-align: center;
        background: #fff;
        transition: box-shadow .2s, transform .2s;
        height: 100%;
    }

    .jenjang-card:hover {
        box-shadow: 0 8px 24px rgba(26, 82, 118, .1);
        transform: translateY(-3px);
    }

    .jenjang-name {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .jenjang-full {
        font-size: 12px;
        color: var(--text-muted);
        margin-bottom: 12px;
    }

    .jenjang-desc {
        font-size: 13px;
        color: #5a6b82;
        line-height: 1.7;
        margin-bottom: 14px;
    }

    .jenjang-badge {
        display: inline-block;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Warna per jenjang */
    .tkit-card {
        border-top: 4px solid var(--secondary);
    }

    .sdit-card {
        border-top: 4px solid var(--primary);
    }

    .smpit-card {
        border-top: 4px solid #6c3483;
    }

    /* ===== ALUR PPDB ===== */
    .alur-section {
        background: #f8faff;
    }

    .alur-tab-wrapper {
        display: flex;
        gap: 8px;
        margin-bottom: 28px;
        border-bottom: 1px solid #e0e8f0;
        padding-bottom: 0;
    }

    .alur-tab-btn {
        padding: 10px 20px;
        border: none;
        background: transparent;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-muted);
        cursor: pointer;
        border-bottom: 2px solid transparent;
        margin-bottom: -1px;
    }

    .alur-tab-btn.active {
        color: var(--primary);
        border-bottom-color: var(--primary);
    }

    .step-timeline {
        position: relative;
        padding-left: 0;
    }

    .step-item {
        display: flex;
        gap: 16px;
        margin-bottom: 0;
    }

    .step-left {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex-shrink: 0;
    }

    .step-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--primary);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .step-line-v {
        width: 2px;
        background: #d0dde8;
        flex: 1;
        min-height: 20px;
        margin: 4px 0;
    }

    .step-right {
        padding-bottom: 24px;
        padding-top: 6px;
    }

    .step-title-text {
        font-size: 15px;
        font-weight: 600;
        color: #0f1f3d;
        margin-bottom: 4px;
    }

    .step-desc-text {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.7;
    }

    /* ===== FITUR ===== */
    .fitur-card {
        border: 1px solid #e0e8f2;
        border-radius: 14px;
        padding: 22px;
        background: #fff;
        height: 100%;
    }

    .fitur-title {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #0f1f3d;
    }

    .fitur-desc {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.7;
    }

    /* ===== SYARAT ===== */
    .syarat-box {
        background: #f8faff;
        border: 1px solid #dae6f0;
        border-radius: 14px;
        padding: 28px;
    }

    .syarat-col-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 14px;
    }

    .syarat-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 13px;
        color: #4a5568;
        line-height: 1.6;
    }

    /* ===== JADWAL ===== */
    .jadwal-section {
        background: var(--primary);
        color: #fff;
    }

    .jadwal-section .section-label {
        color: #7fc6f0;
    }

    .jadwal-section .section-title {
        color: #fff;
    }

    .jadwal-section .section-sub {
        color: rgba(255, 255, 255, .75);
    }

    .jadwal-card {
        background: rgba(255, 255, 255, .1);
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 14px;
        padding: 20px;
        text-align: center;
    }

    .jadwal-num {
        font-size: 26px;
        font-weight: 700;
        color: #fff;
    }

    .jadwal-mon {
        font-size: 12px;
        color: #7fc6f0;
        margin-bottom: 8px;
    }

    .jadwal-event {
        font-size: 13px;
        font-weight: 600;
        color: #fff;
        margin-bottom: 4px;
    }

    .jadwal-detail {
        font-size: 11px;
        color: rgba(255, 255, 255, .65);
    }

    /* ===== FAQ ===== */
    .faq-item {
        border: 1px solid #e0e8f0;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 8px;
    }

    .faq-question {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        background: #fff;
        color: #0f1f3d;
    }

    .faq-question:hover {
        background: #f8faff;
    }

    .faq-answer {
        padding: 0 20px;
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.8;
        display: none;
        background: #fafcff;
    }

    .faq-answer.show {
        display: block;
        padding: 14px 20px;
    }

    .faq-icon {
        font-size: 12px;
        transition: transform .2s;
        color: var(--text-muted);
    }

    .faq-icon.rotated {
        transform: rotate(180deg);
    }

    /* ===== CTA SECTION ===== */
    .cta-box {
        background: linear-gradient(135deg, var(--primary), #1a7a5e);
        border-radius: 20px;
        padding: 52px 40px;
        text-align: center;
        color: #fff;
    }

    .cta-box h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .cta-box p {
        font-size: 15px;
        color: rgba(255, 255, 255, .8);
        max-width: 480px;
        margin: 0 auto 28px;
        line-height: 1.75;
    }

    .btn-cta-white {
        background: #fff;
        color: var(--primary);
        padding: 12px 28px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-cta-white:hover {
        background: #f0f4f8;
        color: var(--primary);
    }

    .btn-cta-ghost {
        border: 1.5px solid rgba(255, 255, 255, .5);
        color: #fff;
        padding: 12px 28px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-cta-ghost:hover {
        background: rgba(255, 255, 255, .1);
        color: #fff;
    }

    /* ===== FOOTER ===== */
    footer {
        background: #1a6b3a;
        color: rgba(255, 255, 255, .75);
        padding: 48px 0 24px;
    }

    .footer-logo-text {
        font-size: 16px;
        font-weight: 700;
        color: #fff;
    }

    .footer-tagline {
        font-size: 13px;
        color: rgba(255, 255, 255, .55);
        margin-top: 8px;
        line-height: 1.7;
    }

    .footer-heading {
        font-size: 13px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 14px;
    }

    .footer-link {
        display: block;
        font-size: 13px;
        color: rgba(255, 255, 255, .6);
        text-decoration: none;
        margin-bottom: 8px;
        overflow-wrap: anywhere;
    }

    .footer-link:hover {
        color: #fff;
    }

    .footer-divider {
        border-color: rgba(255, 255, 255, .1);
        margin: 24px 0;
    }

    .footer-bottom {
        font-size: 12px;
        color: rgba(255, 255, 255, .45);
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1199.98px) {
        .navbar {
            padding: 0 1rem;
        }

        .navbar > .container {
            flex-wrap: wrap;
        }

        .navbar-brand {
            flex: 1 1 auto;
            max-width: calc(100% - 56px);
            gap: 8px;
        }

        .navbar-brand img {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: clamp(11px, 2.8vw, 14px);
        }

        .navbar-toggler {
            flex: 0 0 44px;
            width: 44px;
            height: 40px;
            padding: .4rem;
            border: 1px solid #d5e0dc !important;
            border-radius: 10px;
            background: #f6faf8;
            box-shadow: none !important;
        }

        #navMenu {
            flex-basis: 100%;
            width: 100%;
            margin: 0 0 12px;
            padding: 8px;
            background: #fff;
            border: 1px solid #dfe8e2;
            border-radius: 12px;
            box-shadow: 0 12px 24px rgba(15, 31, 61, .14);
        }

        #navMenu .navbar-nav {
            width: 100%;
            margin: 0 !important;
        }

        #navMenu .nav-link {
            display: block;
            padding: 10px 12px !important;
            border-radius: 8px;
            color: #334155;
        }

        #navMenu .nav-link:hover,
        #navMenu .nav-link:focus-visible {
            background: #f0f7f3;
            color: var(--primary);
        }

        #navMenu .d-flex.gap-2 {
            flex-direction: column;
            align-items: stretch !important;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #e8ecf0;
        }

        #navMenu .btn-daftar-nav,
        #navMenu .btn-masuk {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            min-height: 42px;
        }
    }

    @media (max-width: 768px) {
        .hero h1 {
            font-size: 28px;
        }

        .stat-item {
            padding: 0 18px;
            border-right: none;
        }

        .hero-stats {
            gap: 16px;
        }

        .cta-box {
            padding: 36px 24px;
        }

        .cta-box h2 {
            font-size: 22px;
        }
    }

    @media (max-width: 576px) {
        .navbar {
            padding: 0 .5rem;
        }

        .navbar-toggler {
            flex-basis: 42px;
            width: 42px;
        }

        .brand-name {
            font-size: clamp(10px, 3.15vw, 12px);
        }
    }
</style>
</head>

<body>

    {{-- ============================================================
     NAVBAR
     ============================================================ --}}
    <nav class="navbar navbar-expand-xl navbar-light">
        <div class="container">
            <a href="{{ route('landing') }}" class="navbar-brand">
                <img src="{{ asset('storage/logo.jpeg') }}" alt="Logo SD IT Nurul Ummah Tigo Jangko"
                    class="h-9 w-9 object-contain rounded-lg">

                <div>
                    <div class="brand-name">SD IT NURUL UMMAH TIGO JANGKO</div>
                    <div class="brand-sub">SDIT</div>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
                aria-controls="navMenu" aria-expanded="false" aria-label="Tampilkan atau sembunyikan menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#jenjang">Jenjang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#alur">Alur PPDB</a></li>
                    <li class="nav-item"><a class="nav-link" href="#syarat">Syarat</a></li>
                    <li class="nav-item"><a class="nav-link" href="#jadwal">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                </ul>
                <div class="d-flex gap-2 align-items-center">
                    @if ($spmbDibuka)
                        <a href="{{ route('register') }}" class="btn-daftar-nav inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                            </svg>
                            Daftar Sekarang
                        </a>
                    @endif
                    @auth
                        <a href="{{ route('user.dashboard') }}" class="btn-masuk">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-masuk">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- ============================================================
     HERO SECTION
     ============================================================ --}}
    @php
        $slideshowPath = storage_path('app/public/slideshow');
        $allFiles = file_exists($slideshowPath)
            ? glob($slideshowPath . '/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE)
            : [];
        $videoFiles = file_exists($slideshowPath) ? glob($slideshowPath . '/*.{mp4,MP4}', GLOB_BRACE) : [];

        // Foto slideshow
        $fotoSlides = collect($allFiles)->map(fn($f) => basename($f))->values()->all();

        // Video (ambil 1 saja)
        $videoFile = !empty($videoFiles) ? basename($videoFiles[0]) : null;

        // Jika tidak ada foto sama sekali, pakai placeholder warna
        $adaVideo = $videoFile !== null;
        $adaFoto = count($fotoSlides) > 0;
    @endphp

    {{-- ── HERO SECTION ── --}}
    <section class="hero"
        style="padding:0;position:relative;overflow:hidden;min-height:92vh;display:flex;align-items:center">

        {{-- ══════════════════════════════════
 {{-- ── HERO SECTION ── --}}
        <div id="heroSlideshow" style="position:absolute;inset:0;z-index:0">

            {{-- 1. Slide Video (Diatur sebagai slide pertama jika ada) --}}
            @if ($adaVideo)
                <div class="hero-slide hero-slide-video" id="videoSlide"
                    style="
            position:absolute;inset:0;
            opacity: 1; {{-- Default 1 agar langsung terlihat --}}
            transition:opacity 1.2s ease-in-out;
            z-index: 2; {{-- Di atas slide lainnya --}}
            background:#000">
                    <video id="heroVideo" src="{{ asset('storage/slideshow/' . $videoFile) }}" muted playsinline
                        autoplay {{-- Tambahkan autoplay agar langsung jalan --}} loop
                        style="width:100%;height:100%;object-fit:cover;opacity:.85">
                    </video>
                </div>
            @endif

            {{-- 2. Foto-foto slideshow --}}
            @if ($adaFoto)
                @foreach ($fotoSlides as $i => $foto)
                    <div class="hero-slide"
                        style="
                position:absolute;inset:0;
                background: url('{{ asset('storage/slideshow/' . $foto) }}') center center / cover no-repeat;
                {{-- Jika ada video, semua foto mulai dari opacity 0.
                     Jika tidak ada video, baru foto index 0 yang opacity 1 --}}
                opacity: {{ !$adaVideo && $i === 0 ? '1' : '0' }};
                transition: opacity 1.2s ease-in-out;
                z-index: {{ !$adaVideo && $i === 0 ? '2' : '1' }};
             ">
                    </div>
                @endforeach
            @else
                {{-- Fallback: muncul hanya jika tidak ada foto DAN tidak ada video --}}
                @if (!$adaVideo)
                    <div
                        style="position:absolute;inset:0;background:linear-gradient(135deg,#0f2744 0%,#1a6b3a 50%,#148f77 100%)">
                    </div>
                @endif
            @endif

            {{-- Overlay gelap agar teks tetap terbaca --}}
            <div style="position:absolute;inset:0;background:rgba(10,25,48,.52);z-index:3"></div>
        </div>

        {{-- ══════════════════════════════════
         INDIKATOR SLIDE (dots)
    ══════════════════════════════════ --}}
        @php $totalSlides = count($fotoSlides) + ($adaVideo ? 1 : 0); @endphp
        @if ($totalSlides > 1)
            <div id="slideDots"
                style="position:absolute;bottom:28px;left:50%;transform:translateX(-50%);
                display:flex;gap:8px;z-index:10">
                @for ($i = 0; $i < $totalSlides; $i++)
                    <button onclick="goToSlide({{ $i }})" class="slide-dot" id="dot-{{ $i }}"
                        style="
                    width:{{ $i === 0 ? '28px' : '8px' }};
                    height:8px;
                    border-radius:4px;
                    border:none;
                    background:{{ $i === 0 ? '#fff' : 'rgba(255,255,255,.4)' }};
                    cursor:pointer;
                    transition:all .3s;
                    padding:0;
                ">
                    </button>
                @endfor
            </div>

            {{-- Tombol panah kiri/kanan --}}
            <button onclick="prevSlide()"
                style="position:absolute;left:20px;top:50%;transform:translateY(-50%);
                   z-index:10;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);
                   color:#fff;width:44px;height:44px;border-radius:50%;font-size:1.2rem;
                   cursor:pointer;transition:background .2s;display:flex;align-items:center;justify-content:center"
                onmouseover="this.style.background='rgba(255,255,255,.25)'"
                onmouseout="this.style.background='rgba(255,255,255,.15)'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m15 18-6-6 6-6"></path>
                </svg>
            </button>
            <button onclick="nextSlide()"
                style="position:absolute;right:20px;top:50%;transform:translateY(-50%);
                   z-index:10;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);
                   color:#fff;width:44px;height:44px;border-radius:50%;font-size:1.2rem;
                   cursor:pointer;transition:background .2s;display:flex;align-items:center;justify-content:center"
                onmouseover="this.style.background='rgba(255,255,255,.25)'"
                onmouseout="this.style.background='rgba(255,255,255,.15)'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m9 18 6-6-6-6"></path>
                </svg>
            </button>
        @endif

        {{-- Indikator foto/video di pojok kanan atas --}}
        @if ($adaVideo)
            <div id="mediaTypeIndicator"
                style="position:absolute;top:20px;right:20px;z-index:10;
                background:rgba(0,0,0,.35);border:1px solid rgba(255,255,255,.2);
                color:rgba(255,255,255,.8);font-size:.72rem;font-weight:600;
                padding:4px 12px;border-radius:20px;display:flex;align-items:center;gap:5px">
                <svg id="mediaIconPhoto" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <circle cx="9" cy="9" r="2"></circle>
                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                </svg>
                <svg id="mediaIconVideo" class="w-3.5 h-3.5 hidden" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polygon points="10 8 16 12 10 16 10 8"></polygon>
                </svg>
                <span id="mediaLabel">Foto</span>
            </div>
        @endif

        {{-- ══════════════════════════════════
         KONTEN HERO (teks + tombol)
    ══════════════════════════════════ --}}
        <div class="container" style="position:relative;z-index:5;text-align:center;padding:80px 20px">

            {{-- Badge status PPDB --}}
            @if ($spmbDibuka)
                <div
                    style="display:inline-flex;align-items:center;gap:7px;
                    background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.3);
                    color:#fff;font-size:.82rem;font-weight:600;
                    padding:6px 18px;border-radius:30px;margin-bottom:24px">
                    <span
                        style="width:8px;height:8px;border-radius:50%;background:#2ecc71;
                         animation:pulse 1.8s infinite;flex-shrink:0"></span>
                    {{ $konten['hero']['badge_teks'] ?? 'PPDB ' . date('Y') . '/' . (date('Y') + 1) . ' Sedang Dibuka' }}
                </div>
            @endif

            {{-- Judul utama --}}
            <h1
                style="font-size:clamp(1.8rem,4vw,3rem);font-weight:800;color:#fff;
                   line-height:1.2;margin-bottom:16px;text-shadow:0 2px 12px rgba(0,0,0,.3)">
                {{ $konten['hero']['judul_1'] ?? 'Seleksi Penerimaan Murid Baru' }}<br>
                <span style="color:#5dcaa5">
                    {{ $konten['hero']['judul_2'] ?? 'SD IT NURUL UMMAHTIGO JANGKO' }}
                </span>
            </h1>

            {{-- Sub judul --}}
            <p
                style="font-size:clamp(.9rem,2vw,1.1rem);color:rgba(255,255,255,.82);
                  max-width:540px;margin:0 auto 36px;line-height:1.75">
                {{ $konten['hero']['sub_judul'] ?? 'Daftarkan putra-putri Anda di sekolah Islam terpadu berkualitas.' }}
            </p>

            {{-- Tombol CTA --}}
            <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
                @if ($spmbDibuka)
                    <a href="{{ route('register') }}"
                        style="background:#1D9E75;color:#fff;padding:14px 32px;border-radius:12px;
                          font-size:.95rem;font-weight:700;text-decoration:none;
                          display:inline-flex;align-items:center;gap:8px;
                          transition:background .2s,transform .15s;box-shadow:0 4px 16px rgba(29,158,117,.4)"
                        onmouseover="this.style.background='#0F6E56';this.style.transform='translateY(-2px)'"
                        onmouseout="this.style.background='#1D9E75';this.style.transform='translateY(0)'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                        </svg>
                        {{ $konten['hero']['btn_daftar'] ?? 'Mulai Pendaftaran' }}
                    </a>
                @endif
                <a href="#jadwal"
                    style="background:rgba(255,255,255,.12);color:#fff;padding:14px 32px;
                      border-radius:12px;font-size:.95rem;font-weight:600;text-decoration:none;
                      display:inline-flex;align-items:center;gap:8px;
                      border:1.5px solid rgba(255,255,255,.4);transition:background .2s,transform .15s"
                    onmouseover="this.style.background='rgba(255,255,255,.22)';this.style.transform='translateY(-2px)'"
                    onmouseout="this.style.background='rgba(255,255,255,.12)';this.style.transform='translateY(0)'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polygon points="10 8 16 12 10 16 10 8"></polygon>
                    </svg>
                    {{ $konten['hero']['btn_info'] ?? 'Pelajari Alurnya' }}
                </a>
            </div>

            {{-- Statistik sekolah --}}
            <div
                style="display:flex;justify-content:center;gap:0;
                    margin-top:56px;padding-top:32px;
                    border-top:1px solid rgba(255,255,255,.15);
                    flex-wrap:wrap">
                @foreach (['1', '2', '3', '4'] as $i)
                    @if (isset($konten['hero']['stat_' . $i . '_angka']))
                        <div
                            style="text-align:center;padding:0 28px;
                        border-right:1px solid rgba(255,255,255,.15)">
                            <div style="font-size:1.8rem;font-weight:800;color:#fff">
                                {{ $konten['hero']['stat_' . $i . '_angka'] }}
                            </div>
                            <div style="font-size:.78rem;color:rgba(255,255,255,.6);margin-top:3px">
                                {{ $konten['hero']['stat_' . $i . '_label'] ?? '' }}
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

        </div>

    </section>

    {{-- ============================================================
     JENJANG SECTION
     ============================================================ --}}
    <section id="jenjang">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Jenjang Pendidikan</div>
                <h2 class="section-title">Penerimaan Peserta Didik Baru</h2>
                <p class="section-sub">Sekolah Dasar Islam Terpadu dengan kurikulum nasional dipadukan nilai-nilai Islam.</p>
            </div>
            <div class="row g-4 justify-content-center">
                {{-- SDIT --}}
                <div class="col-md-5">
                    <div class="jenjang-card sdit-card">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M22 10v6"></path>
                                <path d="M2 10 12 5l10 5-10 5-10-5Z"></path>
                                <path d="M6 12v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"></path>
                            </svg>
                        </div>
                        <div class="jenjang-name" style="color: var(--primary)">SDIT</div>
                        <div class="jenjang-full">Sekolah Dasar Islam Terpadu</div>
                        <div class="jenjang-desc">
                            Kurikulum nasional dipadukan dengan nilai-nilai Islam dan program tahfizh Al-Qur'an secara
                            intensif.
                        </div>
                        @if (isset($pengaturans['SDIT']))
                            <div class="mb-2" style="font-size:13px;color:var(--text-muted)">
                                Biaya: <strong>Rp
                                    {{ number_format($pengaturans['SDIT']->biaya_pendaftaran, 0, ',', '.') }}</strong>
                            </div>
                        @endif
                        <span class="jenjang-badge" style="background:#eaf3fb; color: var(--primary)">Usia 6–12
                            Tahun</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
     ALUR PPDB SECTION
     ============================================================ --}}
    <section id="alur" class="alur-section">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="section-label">Prosedur</div>
                    <h2 class="section-title">Alur PPDB</h2>
                    <p class="section-sub">
                        Ikuti langkah-langkah berikut untuk menyelesaikan proses pendaftaran dengan mudah.
                    </p>
                    <div class="mt-4">
                        @if ($spmbDibuka)
                            <a href="{{ route('register') }}" class="btn-hero-primary"
                                style="font-size:14px; padding: 12px 24px">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m12 16 4-4-4-4"></path>
                                    <path d="M8 12h8"></path>
                                </svg>
                                Mulai Sekarang
                            </a>
                        @endif
                    </div>
                </div>
                <div class="col-md-8">
                    {{-- Tab --}}
                    <div class="alur-tab-wrapper">
                        <button class="alur-tab-btn active inline-flex items-center gap-1.5" onclick="switchTab('user', this)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            Alur Pendaftar
                        </button>
                        <button class="alur-tab-btn inline-flex items-center gap-1.5" onclick="switchTab('admin', this)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                                <path d="m9 14 2 2 4-4"></path>
                            </svg>
                            Alur Panitia
                        </button>
                    </div>

                    {{-- Tab User --}}
                    <div id="tab-user" class="step-timeline">
                        @php
                            $stepsUser = [
                                [
                                    'num' => 1,
                                    'title' => 'Register & Login',
                                    'desc' =>
                                        'Buat akun dengan NIK Calon Siswa & Email aktif, lalu login menggunakan NIK sebagai username.',
                                ],
                                [
                                    'num' => 2,
                                    'title' => 'Isi Formulir Pendaftaran',
                                    'desc' =>
                                        'Lengkapi data calon siswa dan orang tua. Simpan sebagai draft dan edit kapan saja sebelum dikirim.',
                                ],
                                [
                                    'num' => 3,
                                    'title' => 'Kirim Pendaftaran',
                                    'desc' =>
                                        'Setelah formulir lengkap, klik "Kirim Pendaftaran". Status berubah menjadi Submitted dan data dikunci.',
                                ],
                                [
                                    'num' => 4,
                                    'title' => 'Upload Bukti & Grup WA Umum',
                                    'desc' =>
                                        'Upload bukti transfer biaya pendaftaran. Setelah diverifikasi admin, Anda bisa bergabung ke Grup WA Umum sekolah.',
                                ],
                                [
                                    'num' => 5,
                                    'title' => 'Pengumuman Hasil Seleksi',
                                    'desc' =>
                                        'Pantau status kelulusan akhir (Lulus atau Tidak Lulus) secara transparan langsung dari dashboard Anda.',
                                ],
                                [
                                    'num' => 6,
                                    'title' => 'Daftar Ulang & WA Jenjang',
                                    'desc' =>
                                        'Jika dinyatakan Lulus, lakukan konfirmasi daftar ulang dan dapatkan link khusus Grup WA jenjang baru Anda.',
                                ],
                            ];
                        @endphp
                        @foreach ($stepsUser as $step)
                            <div class="step-item">
                                <div class="step-left">
                                    <div class="step-circle"
                                        style="{{ $loop->last ? 'background: var(--secondary)' : '' }}">
                                        {{ $step['num'] }}
                                    </div>
                                    @if (!$loop->last)
                                        <div class="step-line-v"></div>
                                    @endif
                                </div>
                                <div class="step-right">
                                    <div class="step-title-text">{{ $step['title'] }}</div>
                                    <div class="step-desc-text">{{ $step['desc'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tab Admin --}}
                    <div id="tab-admin" class="step-timeline" style="display:none">
                        @php
                            $stepsAdmin = [
                                [
                                    'num' => 1,
                                    'title' => 'Terima Pendaftaran Masuk',
                                    'desc' => 'Admin menerima notifikasi setiap kali ada pendaftar baru yang mengirim formulir pendaftaran.',
                                ],
                                [
                                    'num' => 2,
                                    'title' => 'Verifikasi Bukti Bayar',
                                    'desc' => 'Periksa bukti transfer yang diunggah pendaftar, lalu setujui atau tolak dengan keterangan yang jelas.',
                                ],
                                [
                                    'num' => 3,
                                    'title' => 'Tetapkan Hasil Seleksi',
                                    'desc' => 'Tentukan status kelulusan tiap pendaftar (Lulus / Tidak Lulus) berdasarkan hasil tes dan kelengkapan dokumen.',
                                ],
                                [
                                    'num' => 4,
                                    'title' => 'Kirim Pengumuman & Link WA Jenjang',
                                    'desc' => 'Sistem otomatis mengirim pengumuman kelulusan ke user, serta merilis Link Grup WA khusus jenjang bagi siswa yang dinyatakan Lulus.',
                                ],
                            ];
                        @endphp



                        @foreach ($stepsAdmin as $step)
                            <div class="step-item">
                                <div class="step-left">
                                    <div class="step-circle" style="background: #6c3483">{{ $step['num'] }}</div>
                                    @if (!$loop->last)
                                        <div class="step-line-v"></div>
                                    @endif
                                </div>
                                <div class="step-right">
                                    <div class="step-title-text">{{ $step['title'] }}</div>
                                    <div class="step-desc-text">{{ $step['desc'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
     FITUR SECTION
     ============================================================ --}}
    <section id="fitur">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Keunggulan Platform</div>
                <h2 class="section-title">Fitur Unggulan Sistem PPDB</h2>
                <p class="section-sub">Semua kebutuhan pendaftaran dalam satu platform yang mudah digunakan.</p>
            </div>
            <div class="row g-3">
                @php
                    $fiturs = [
                        [
                            'svg' =>
                                '<path d="m12 14 4-4"></path><path d="M3.34 19a10 10 0 1 1 17.32 0"></path>',
                            'title' => 'Dashboard Realtime',
                            'desc' =>
                                'Pantau status pendaftaran kapan saja. Semua informasi tersedia dalam satu halaman yang ringkas.',
                        ],
                        [
                            'svg' =>
                                '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>',
                            'title' => 'Notifikasi Otomatis',
                            'desc' =>
                                'Pemberitahuan langsung muncul di dashboard saat ada perubahan status verifikasi atau hasil seleksi.',
                        ],
                        [
                            'svg' =>
                                '<path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"></path><path d="M12 12v9"></path><path d="m16 16-4-4-4 4"></path>',
                            'title' => 'Upload Dokumen Online',
                            'desc' =>
                                'Upload bukti pembayaran dan dokumen persyaratan langsung dari browser. Dukungan format JPG, PNG, dan PDF.',
                        ],
                        [
                            'svg' =>
                                '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1 1 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path>',
                            'title' => 'Verifikasi Transparan',
                            'desc' =>
                                'Setiap dokumen diverifikasi admin dengan keterangan yang jelas. Anda tahu alasan jika ada penolakan.',
                        ],
                        [
                            'svg' =>
                                '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path><path d="M8 12h.01"></path><path d="M12 12h.01"></path><path d="M16 12h.01"></path>',
                            'title' => 'Integrasi WhatsApp',
                            'desc' =>
                                'Link grup WhatsApp diberikan secara otomatis kepada pendaftar yang dinyatakan lulus.',
                        ],
                    ];
                @endphp
                @foreach ($fiturs as $f)
                    <div class="col-md-4 col-6">
                        <div class="fitur-card">
                            <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center mb-3.5">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    {!! $f['svg'] !!}
                                </svg>
                            </div>
                            <div class="fitur-title">{{ $f['title'] }}</div>
                            <div class="fitur-desc">{{ $f['desc'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================================
     SYARAT SECTION
     ============================================================ --}}
    <section id="syarat" style="background: #f8faff; padding: 50px 0;">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Persyaratan</div>
                <h2 class="section-title">Syarat Pendaftaran</h2>
                <p class="section-sub">Siapkan dokumen berikut sebelum memulai pendaftaran online.</p>
            </div>

            <div class="row g-4 mb-4 justify-content-center">
                {{-- Kotak SDIT --}}
                <div class="col-md-5">
                    <div class="card h-100 border-0 shadow-sm p-4" style="border-radius: 15px;">
                        <div class="syarat-col-title"
                            style="color: var(--primary); font-weight: bold; margin-bottom: 20px;">SDIT</div>
                        <div class="syarat-item">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                            </svg>Akta kelahiran anak
                        </div>
                        <div class="syarat-item">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                            </svg>Kartu Keluarga (KK)
                        </div>
                        <div class="syarat-item">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                            </svg>Pas foto 3×4
                        </div>
                        <div class="syarat-item">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                            </svg>Rapor TK/PAUD <span
                                style="color:#999;font-size:11px">(opsional)</span>
                        </div>
                        <div class="syarat-item">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                            </svg>Bukti pembayaran pendaftaran
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian bawah tidak berubah --}}
            <div style="background:#fff8e1;border:1px solid #ffe082;border-radius:10px;padding:16px">
                <div class="fw-bold mb-2 d-flex align-items-center gap-2" style="color:#e65100;font-size:14px">
                    <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <path d="M12 9v4"></path>
                        <path d="M12 17h.01"></path>
                    </svg>
                    Dibawa Saat Hadir Tes / Wawancara (Dokumen Asli)
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="syarat-item">
                            <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                            </svg>Akta kelahiran <strong>asli</strong>
                        </div>
                        <div class="syarat-item">
                            <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                            </svg>Kartu Keluarga <strong>asli</strong>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="syarat-item">
                            <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                            </svg>Print bukti pendaftaran dari dashboard
                        </div>
                        <div class="syarat-item">
                            <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                            </svg>Pas foto terbaru (2 lembar, 3×4)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
     JADWAL SECTION
     ============================================================ --}}
    <section id="jadwal" class="jadwal-section">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Timeline</div>
                <h2 class="section-title">{{ $jadwal['judul'] }} {{ $tahunAjaran }}</h2>
                <p class="section-sub">{{ $jadwal['deskripsi'] }}</p>
            </div>

            <div class="row g-3 mb-4">
                @if ($pengaturans->isNotEmpty())
                    @php $p = $pengaturans->first(); @endphp
                    @if ($p && $p->tanggal_buka)
                        <div class="col-6 col-md-2">
                            <div class="jadwal-card">
                                <div class="jadwal-num">{{ $p->tanggal_buka->format('d') }}</div>
                                <div class="jadwal-mon">{{ $p->tanggal_buka->translatedFormat('M Y') }}</div>
                                <div class="jadwal-event">{{ $jadwal['buka']['event'] }}</div>
                                <div class="jadwal-detail">{{ $jadwal['buka']['detail'] }}</div>
                            </div>
                        </div>
                    @endif
                    @if ($p && $p->tanggal_tutup)
                        <div class="col-6 col-md-2">
                            <div class="jadwal-card">
                                <div class="jadwal-num">{{ $p->tanggal_tutup->format('d') }}</div>
                                <div class="jadwal-mon">{{ $p->tanggal_tutup->translatedFormat('M Y') }}</div>
                                <div class="jadwal-event">{{ $jadwal['tutup']['event'] }}</div>
                                <div class="jadwal-detail">{{ $jadwal['tutup']['detail'] }}</div>
                            </div>
                        </div>
                    @endif
                @endif

                @foreach ($jadwal['tahapan'] as $tahapan)
                    <div class="col-6 col-md-2">
                        <div class="jadwal-card">
                            <div class="jadwal-num">{{ $tahapan['angka'] ?? '' }}</div>
                            <div class="jadwal-mon">{{ $tahapan['bulan'] ?? '' }}</div>
                            <div class="jadwal-event">{{ $tahapan['event'] ?? '' }}</div>
                            <div class="jadwal-detail">{{ $tahapan['detail'] ?? '' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Biaya per jenjang --}}
            @if ($pengaturans->isNotEmpty())
                <div class="row g-3">
                    @foreach ($pengaturans as $jenjang => $pen)
                        <div class="col-md-4">
                            <div
                                style="background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);
                            border-radius:12px;padding:16px 20px;
                            display:flex;justify-content:space-between;align-items:center">
                                <div>
                                    <div style="font-size:13px;color:rgba(255,255,255,.7)">
                                        Biaya Pendaftaran {{ $jenjang }}
                                    </div>
                                    <div style="font-size:18px;font-weight:700;color:#fff">
                                        Rp {{ number_format($pen->biaya_pendaftaran, 0, ',', '.') }}
                                    </div>
                                </div>
                                <span
                                    style="background:rgba(255,255,255,.15);color:#fff;
                                 padding:4px 12px;border-radius:20px;font-size:12px">
                                    {{ $pen->is_aktif ? 'Buka' : 'Tutup' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

    {{-- ============================================================
     FAQ SECTION
     ============================================================ --}}
    <section id="faq">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="section-label">FAQ</div>
                    <h2 class="section-title">Pertanyaan yang Sering Diajukan</h2>
                    <p class="section-sub">Tidak menemukan jawaban? Hubungi kami langsung.</p>
                    <div class="mt-4">
                        <a href="https://api.whatsapp.com/send?phone=6282285337920&text=Assalamualaikum,%20saya%20ingin%20bertanya%20tentang%20PPDB%20SD%20IT%20Nurul%20Ummahtigo%20Jangko."
                            target="_blank" class="btn-hero-outline" style="font-size: 13px; padding: 10px 20px;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
                                <path d="M8 12h.01"></path>
                                <path d="M12 12h.01"></path>
                                <path d="M16 12h.01"></path>
                            </svg>
                            Hubungi via WhatsApp
                        </a>
                    </div>
                </div>
                <div class="col-md-8">
                    @php
                        $faqs = [
                            [
                                'q' => 'Apakah pendaftaran bisa dilakukan secara offline (langsung ke sekolah)?',
                                'a' =>
                                    'Pendaftaran dilakukan secara online melalui sistem ini. Namun untuk tes dan wawancara, calon siswa diwajibkan hadir langsung ke sekolah sesuai jadwal yang ditetapkan panitia.',
                            ],
                            [
                                'q' => 'Bisakah satu akun mendaftar untuk lebih dari satu anak?',
                                'a' =>
                                    'Bisa. Satu akun dapat membuat beberapa formulir pendaftaran untuk anak yang berbeda. Namun setiap anak hanya dapat mendaftar pada satu jenjang yang sesuai dengan usianya.',
                            ],
                            [
                                'q' => 'Apa yang terjadi jika bukti pembayaran saya ditolak oleh admin?',
                                'a' =>
                                    'Anda akan menerima notifikasi di dashboard beserta keterangan alasan penolakan. Anda dapat mengunggah ulang bukti pembayaran yang benar melalui halaman pembayaran.',
                            ],
                            [
                                'q' => 'Bagaimana cara mengetahui hasil seleksi?',
                                'a' =>
                                    'Hasil seleksi akan tampil sebagai notifikasi di dashboard pendaftaran Anda. Status akan berubah menjadi "Lulus" atau "Tidak Lulus" disertai catatan dari panitia PPDB.',
                            ],
                            [
                                'q' => 'Apakah ada program beasiswa atau keringanan biaya?',
                                'a' =>
                                    'Program beasiswa tersedia untuk calon siswa berprestasi dan keluarga kurang mampu. Silakan hubungi langsung pihak sekolah untuk informasi lebih lanjut.',
                            ],
                            [
                                'q' => 'Dokumen apa yang perlu dibawa saat tes dan wawancara?',
                                'a' =>
                                    'Bawa dokumen asli yang sudah diunggah (akte kelahiran, KK, pas foto) serta print bukti pendaftaran dari dashboard. Panitia akan mengkonfirmasi persyaratan detail melalui notifikasi.',
                            ],
                        ];
                    @endphp

                    @foreach ($faqs as $i => $faq)
                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq({{ $i }})">
                                {{ $faq['q'] }}
                                <svg class="w-4 h-4 text-slate-400 transition-transform faq-icon" id="faq-icon-{{ $i }}"
                                     fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6"></path>
                                </svg>
                            </div>
                            <div class="faq-answer" id="faq-ans-{{ $i }}">{{ $faq['a'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
     CTA + KONTAK SECTION
     ============================================================ --}}
    {{-- CTA + KONTAK SECTION --}}
    <section style="background: #f8faff; padding: 60px 0;">
        <div class="container">
            <div class="cta-box">
                <h2>Daftarkan Putra-Putri Anda Sekarang</h2>
                <p>
                    Bergabunglah bersama ratusan keluarga yang telah mempercayakan pendidikan anak mereka
                    kepada SD IT NURUL UMMAH TIGO JANGKO. Pendaftaran online, mudah, dan transparan.
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    @if ($spmbDibuka)
                        <a href="{{ route('register') }}" class="btn-cta-white inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                            </svg>
                            Daftar Sekarang
                        </a>
                    @endif
                    <a href="{{ route('login') }}" class="btn-cta-ghost inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                            <path d="m10 17 5-5-5-5"></path>
                            <path d="M15 12H3"></path>
                        </svg>
                        Sudah Punya Akun? Masuk
                    </a>
                </div>
            </div>

            {{-- Informasi Kontak --}}
            {{-- justify-content-center memastikan kotak berada di tengah jika total kolom kurang dari 12 --}}
            <div class="row g-3 mt-4 justify-content-center">

                {{-- Kotak Telepon --}}
                <div class="col-md-3 col-6">
                    <div class="text-center p-3"
                        style="background: #fff; border-radius: 12px; border: 1px solid #e0e8f0; height: 100%;">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center mx-auto mb-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <div style="font-size: 12px; font-weight: 700; color: #0f1f3d;">Telepon</div>
                        <div style="font-size: 12px; color: var(--text-muted);">(021) 1234-5678</div>
                    </div>
                </div>

                {{-- Kotak Email --}}
                <div class="col-md-3 col-6">
                    <div class="text-center p-3"
                        style="background: #fff; border-radius: 12px; border: 1px solid #e0e8f0; height: 100%;">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center mx-auto mb-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </svg>
                        </div>
                        <div style="font-size: 12px; font-weight: 700; color: #0f1f3d;">Email</div>
                        <div style="font-size: 12px; color: var(--text-muted); overflow-wrap: anywhere;">PPDB@sditnurulummahtigojangko.sch.id</div>
                    </div>
                </div>

                {{-- Kotak Jam Layanan --}}
                <div class="col-md-3 col-6">
                    <div class="text-center p-3"
                        style="background: #fff; border-radius: 12px; border: 1px solid #e0e8f0; height: 100%;">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center mx-auto mb-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 6v6l4 2"></path>
                            </svg>
                        </div>
                        <div style="font-size: 12px; font-weight: 700; color: #0f1f3d;">Jam Layanan</div>
                        <div style="font-size: 12px; color: var(--text-muted);">Senin–Jumat<br>08.00–16.00 WIB</div>
                    </div>
                </div>

                {{-- Kotak Lokasi (Sekarang berada dalam kolom yang sama ukurannya) --}}
                <div class="col-md-3 col-6">
                    <a href="https://maps.google.com/?q=SD+IT+Nurul+Ummahtigo+Jangko" target="_blank"
                        class="text-decoration-none">
                        <div class="text-center p-3"
                            style="background: #fff; border-radius: 12px; border: 1px solid #e0e8f0; transition: transform 0.3s; height: 100%;"
                            onmouseover="this.style.transform='translateY(-5px)'"
                            onmouseout="this.style.transform='translateY(0)'">
                            <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.75"
                                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div style="font-size: 12px; font-weight: 700; color: #0f1f3d;">Lokasi</div>
                            <div style="font-size: 11px; color: var(--text-muted);">Jl. Contoh No. 1<br>Kota Anda</div>
                            <span class="badge bg-light text-primary mt-2" style="font-size: 10px;">Lihat Peta</span>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- ============================================================
     FOOTER
     ============================================================ --}}
    <footer>
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-white p-1.5 rounded-lg shadow-xs shrink-0">
                            <img src="{{ asset('storage/logo.jpeg') }}" alt="Logo SD IT NURUL UMMAH TIGO JANGKO"
                                class="h-9 w-9 object-contain rounded">
                        </div>
                        <div class="footer-logo-text">SD IT NURUL UMMAHT IGO JANGKO</div>
                    </div>
                    <div class="footer-tagline">
                       Hadirkan Generasi Pembawa Berkah
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="footer-heading">PPDB</div>
                    <a href="#alur" class="footer-link">Alur Pendaftaran</a>
                    <a href="#syarat" class="footer-link">Syarat Masuk</a>
                    <a href="#jadwal" class="footer-link">Jadwal Seleksi</a>
                    <a href="#faq" class="footer-link">FAQ</a>
                </div>
                <div class="col-md-2">
                    <div class="footer-heading">Jenjang</div>
                    <a href="#jenjang" class="footer-link">SDIT</a>
                </div>
                <div class="col-md-2">
                    <div class="footer-heading">Akun</div>
                    @if ($spmbDibuka)
                        <a href="{{ route('register') }}" class="footer-link">Daftar Baru</a>
                    @endif
                    <a href="{{ route('login') }}" class="footer-link">Login</a>
                    <a href="{{ route('login') }}" class="footer-link">Dashboard</a>
                </div>
                <div class="col-md-2">
                    <div class="footer-heading">Kontak</div>
                    <a href="tel:021-1234-5678" class="footer-link">(021) 1234-5678</a>
                    <a href="mailto:PPDB@sditnurulummahtigojangko.sch.id" class="footer-link">PPDB@sditnurulummahtigojangko.sch.id</a>
                    <a href="https://wa.me/6281234567890" target="_blank" class="footer-link">WhatsApp</a>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="footer-bottom">
                <div>© {{ date('Y') }} SD IT NURUL UMMAH TIGO JANGKO — PPDB Online. All rights reserved.</div>
                <div>Dibangun dengan Laravel &hearts;</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Switch tab alur user/admin
        function switchTab(type, btn) {
            document.querySelectorAll('.alur-tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('tab-user').style.display = type === 'user' ? 'block' : 'none';
            document.getElementById('tab-admin').style.display = type === 'admin' ? 'block' : 'none';
        }

        // Toggle FAQ accordion
        function toggleFaq(i) {
            const ans = document.getElementById('faq-ans-' + i);
            const icon = document.getElementById('faq-icon-' + i);
            const isOpen = ans.classList.contains('show');

            // Tutup semua
            document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('show'));
            document.querySelectorAll('.faq-icon').forEach(ic => ic.classList.remove('rotated'));

            // Buka yang diklik (jika belum terbuka)
            if (!isOpen) {
                ans.classList.add('show');
                icon.classList.add('rotated');
            }
        }

        // Smooth scroll untuk anchor link
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                const target = document.querySelector(a.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });

                    const navMenu = document.getElementById('navMenu');
                    if (a.closest('#navMenu') && navMenu.classList.contains('show')) {
                        bootstrap.Collapse.getOrCreateInstance(navMenu).hide();
                    }
                }
            });
        });
    </script>

    <style>
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: .6;
                transform: scale(.85);
            }
        }
    </style>

    <script>
        (function() {
            // ── Konfigurasi ──
            const INTERVAL = 4000; // jeda per slide: 4 detik (range 3-5 detik)
            const FADE_DURATION = 1200; // durasi fade: 1.2 detik

            // ── State ──
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.slide-dot');
            const totalSlides = slides.length;
            let current = 0;
            let timer = null;
            let isAnimating = false;

            if (totalSlides <= 1) return; // Tidak perlu slideshow jika hanya 1 slide

            // ── Fungsi tampilkan slide ke-n ──
            window.goToSlide = function(n) {
                if (isAnimating || n === current) return;
                isAnimating = true;

                const prev = current;
                current = (n + totalSlides) % totalSlides;

                // Fade out slide lama
                slides[prev].style.opacity = '0';
                slides[prev].style.zIndex = '1';

                // Fade in slide baru
                slides[current].style.zIndex = '2';
                slides[current].style.opacity = '1';

                // Handle video slide
                const videoSlide = document.getElementById('videoSlide');
                const heroVideo = document.getElementById('heroVideo');
                const mediaIconPhoto = document.getElementById('mediaIconPhoto');
                const mediaIconVideo = document.getElementById('mediaIconVideo');
                const mediaLabel = document.getElementById('mediaLabel');

                if (videoSlide) {
                    const isVideoSlide = slides[current].classList.contains('hero-slide-video');
                    if (isVideoSlide && heroVideo) {
                        heroVideo.currentTime = 0;
                        heroVideo.play().catch(() => {});
                        if (mediaIconPhoto) mediaIconPhoto.classList.add('hidden');
                        if (mediaIconVideo) mediaIconVideo.classList.remove('hidden');
                        if (mediaLabel) mediaLabel.textContent = 'Video';
                    } else {
                        if (heroVideo) heroVideo.pause();
                        if (mediaIconPhoto) mediaIconPhoto.classList.remove('hidden');
                        if (mediaIconVideo) mediaIconVideo.classList.add('hidden');
                        if (mediaLabel) mediaLabel.textContent = 'Foto';
                    }
                }

                // Update dots
                dots.forEach((dot, i) => {
                    dot.style.width = i === current ? '28px' : '8px';
                    dot.style.background = i === current ? '#fff' : 'rgba(255,255,255,.4)';
                });

                setTimeout(() => {
                    isAnimating = false;
                }, FADE_DURATION);
            };

            window.nextSlide = function() {
                goToSlide(current + 1);
                resetTimer();
            };

            window.prevSlide = function() {
                goToSlide(current - 1);
                resetTimer();
            };

            // ── Auto play ──
            function startTimer() {
                timer = setInterval(() => goToSlide(current + 1), INTERVAL);
            }

            function resetTimer() {
                clearInterval(timer);
                startTimer();
            }

            // ── Pause saat hover di hero ──
            const heroSection = document.querySelector('.hero');
            if (heroSection) {
                heroSection.addEventListener('mouseenter', () => clearInterval(timer));
                heroSection.addEventListener('mouseleave', () => startTimer());
            }

            // ── Swipe touch untuk mobile ──
            let touchStartX = 0;
            if (heroSection) {
                heroSection.addEventListener('touchstart', e => {
                    touchStartX = e.touches[0].clientX;
                }, {
                    passive: true
                });

                heroSection.addEventListener('touchend', e => {
                    const diff = touchStartX - e.changedTouches[0].clientX;
                    if (Math.abs(diff) > 50) {
                        diff > 0 ? nextSlide() : prevSlide();
                    }
                }, {
                    passive: true
                });
            }

            // ── Keyboard navigation ──
            document.addEventListener('keydown', e => {
                if (e.key === 'ArrowRight') nextSlide();
                if (e.key === 'ArrowLeft') prevSlide();
            });

            // ── Start ──
            startTimer();
        })();
    </script>
</body>

</html>
