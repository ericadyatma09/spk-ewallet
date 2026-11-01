@extends('layouts.app')

@section('title', 'SPK E-Wallet — Rekomendasi yang Lebih Jelas')
@section('body_class', 'landing-body')

@push('styles')
<style>
    :root {
        --ink: #25112d;
        --muted: #725f77;
        --plum: #350d3c;
        --pink: #d928a7;
        --cream: #fff7dd;
        --line: rgba(54, 25, 61, .12);
    }

    body.landing-body {
        background: #fff;
        color: var(--ink);
        font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    body.landing-body .container {
        width: min(100% - 40px, 1320px);
        max-width: none;
        margin: 0 auto;
        padding: 18px 0 56px;
    }

    .landing-shell { overflow: hidden; }
    .landing-shell a { color: inherit; text-decoration: none; }
    .landing-shell a:focus-visible {
        outline: 3px solid #7a37e8;
        outline-offset: 4px;
        border-radius: 8px;
    }

    .site-nav {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        width: min(100%, 1080px);
        min-height: 66px;
        margin: 0 auto -66px;
        padding: 10px 14px 10px 20px;
        border: 1px solid rgba(67, 31, 71, .13);
        border-radius: 18px;
        background: rgba(255, 250, 232, .82);
        box-shadow: 0 8px 28px rgba(81, 48, 64, .07);
        backdrop-filter: blur(14px);
    }

    .brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
        color: var(--plum);
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.04em;
    }

    .brand-mark {
        display: grid;
        width: 36px;
        height: 36px;
        place-items: center;
        border: 2px solid currentColor;
        border-radius: 50%;
        color: #5e1f70;
    }

    .brand-mark svg { width: 21px; height: 21px; }
    .nav-links, .nav-actions { display: flex; align-items: center; gap: 26px; }
    .nav-links a {
        color: #65536a;
        font-size: 13px;
        font-weight: 650;
        transition: color .2s ease;
    }
    .nav-links a:hover { color: var(--pink); }
    .nav-actions { gap: 9px; }
    .nav-login, .nav-cta {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        padding: 0 15px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 750;
    }
    .nav-login { border: 1px solid var(--line); background: rgba(255,255,255,.55); }
    .landing-shell .nav-cta {
        background: var(--pink);
        color: #fff;
        box-shadow: 0 5px 14px rgba(217, 40, 167, .2);
    }

    .hero {
        position: relative;
        isolation: isolate;
        min-height: 640px;
        padding: 122px 28px 210px;
        border-radius: 28px;
        background:
            radial-gradient(ellipse at 3% 18%, rgba(255, 150, 207, .72), transparent 34%),
            radial-gradient(ellipse at 96% 5%, rgba(255, 221, 111, .8), transparent 36%),
            radial-gradient(ellipse at 55% 100%, rgba(255, 226, 145, .78), transparent 47%),
            linear-gradient(115deg, #ffe0e7 0%, #fff0d4 48%, #fff2b8 100%);
        text-align: center;
    }

    .hero::before, .hero::after {
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(90, 44, 91, .1);
        border-radius: 50%;
        content: "";
    }
    .hero::before { width: 340px; height: 340px; top: 150px; left: -185px; }
    .hero::after { width: 250px; height: 250px; top: 112px; right: -130px; }

    .hero-copy { width: min(100%, 850px); margin: 0 auto; }
    .hero-kicker, .section-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #715477;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .15em;
        text-transform: uppercase;
    }
    .hero-kicker {
        padding: 9px 14px;
        border: 1px solid rgba(64, 34, 68, .12);
        border-radius: 999px;
        background: rgba(255,255,255,.42);
    }
    .kicker-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #8e52e7;
        box-shadow: 0 0 0 4px rgba(142,82,231,.12);
    }
    .hero h1 {
        max-width: 850px;
        margin: 24px auto 18px;
        color: #2d0b37;
        font-size: clamp(42px, 6.5vw, 80px);
        font-weight: 850;
        letter-spacing: -.075em;
        line-height: .98;
    }
    .hero h1 em { color: #a81a83; font-style: normal; }
    .hero-lead {
        max-width: 720px;
        margin: 0 auto;
        color: #604d63;
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(17px, 2vw, 21px);
        line-height: 1.55;
    }
    .hero-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
    }
    .hero-button {
        display: inline-flex;
        min-height: 52px;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 0 22px;
        border: 1px solid transparent;
        border-radius: 13px;
        font-size: 14px;
        font-weight: 800;
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .hero-button:hover { transform: translateY(-2px); }
    .landing-shell .hero-primary {
        background: var(--pink);
        color: #fff;
        box-shadow: 0 9px 20px rgba(217, 40, 167, .2);
    }
    .hero-secondary {
        border-color: rgba(69, 39, 73, .14);
        background: rgba(255,255,255,.42);
        color: var(--plum);
    }
    .hero-note { margin-top: 19px; color: #735f76; font-size: 12px; }

    .alternative-row {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 32px;
    }
    .alternative-chip {
        padding: 7px 12px;
        border: 1px solid rgba(57, 30, 64, .12);
        border-radius: 999px;
        background: rgba(255,255,255,.4);
        color: #69556d;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .showcase {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
        width: min(100% - 80px, 1120px);
        margin: -146px auto 0;
    }
    .show-card {
        min-height: 245px;
        padding: 14px;
        border: 1px solid rgba(48, 29, 54, .12);
        border-radius: 21px;
        background: #fff;
        box-shadow: 0 20px 50px rgba(54, 32, 59, .13);
    }
    .show-card-inner {
        display: flex;
        min-height: 128px;
        flex-direction: column;
        justify-content: space-between;
        padding: 19px;
        border-radius: 14px;
        background: #f6eff9;
    }
    .show-card:nth-child(2) .show-card-inner { background: #ffe3d5; }
    .show-card:nth-child(3) .show-card-inner { background: #f2efff; }
    .mini-label {
        color: #76627a;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }
    .mini-title { margin-top: 12px; font-size: 19px; font-weight: 850; letter-spacing: -.04em; }
    .mini-decoration { display: flex; gap: 5px; margin-top: 18px; }
    .mini-decoration span {
        width: 30px;
        height: 7px;
        border-radius: 999px;
        background: rgba(91, 46, 107, .2);
    }
    .mini-decoration span:first-child { width: 54px; background: #b04fc0; }
    .show-card-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 17px 8px 5px;
    }
    .show-card-meta strong { font-size: 14px; letter-spacing: -.02em; }
    .show-card-meta span { color: #837387; font-size: 10px; font-weight: 750; letter-spacing: .08em; text-transform: uppercase; }
    .mini-icon {
        display: grid;
        width: 36px;
        height: 36px;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 50%;
        background: #f7e8f7;
        color: #9d2a9c;
        font-size: 17px;
        font-weight: 900;
    }

    .intro {
        width: min(100%, 730px);
        margin: 112px auto 60px;
        text-align: center;
    }
    .intro h2, .section-heading {
        margin: 13px 0 12px;
        color: var(--plum);
        font-size: clamp(30px, 4.5vw, 48px);
        font-weight: 850;
        letter-spacing: -.06em;
        line-height: 1.08;
    }
    .intro p, .section-description {
        color: var(--muted);
        font-size: 15px;
        line-height: 1.75;
    }

    .section-block { padding: 58px 0; }
    .section-head { max-width: 680px; margin: 0 auto 30px; text-align: center; }
    .steps-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
    .step-card, .criterion-card {
        border: 1px solid var(--line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 12px 32px rgba(48, 27, 55, .045);
    }
    .step-card { padding: 24px; }
    .step-number {
        display: grid;
        width: 38px;
        height: 38px;
        place-items: center;
        border-radius: 12px;
        background: #fbe3f4;
        color: #a51c84;
        font-size: 13px;
        font-weight: 850;
    }
    .step-card h3, .criterion-card h3 {
        margin: 18px 0 8px;
        color: var(--plum);
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.03em;
    }
    .step-card p, .criterion-card p {
        margin: 0;
        color: #756779;
        font-size: 13px;
        line-height: 1.7;
    }

    .criteria-section {
        margin-top: 32px;
        padding: 66px 38px 70px;
        border-radius: 26px;
        background: #fbf7fc;
    }
    .criteria-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 13px; }
    .criterion-card { min-height: 155px; padding: 20px; background: rgba(255,255,255,.88); }
    .criterion-top { display: flex; align-items: center; gap: 11px; }
    .criterion-icon {
        display: grid;
        width: 34px;
        height: 34px;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 11px;
        background: #fff0d8;
        color: #8b4f12;
        font-size: 15px;
        font-weight: 850;
    }
    .criterion-card h3 { margin: 0; font-size: 14px; }

    .closing-cta {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        margin: 72px 0 38px;
        padding: 42px 46px;
        overflow: hidden;
        border-radius: 24px;
        background:
            radial-gradient(circle at 92% 10%, rgba(222, 66, 186, .42), transparent 35%),
            linear-gradient(120deg, #2a0d34, #48104e);
        color: #fff;
    }
    .closing-cta h2 {
        max-width: 640px;
        margin: 0 0 9px;
        font-size: clamp(27px, 4vw, 42px);
        font-weight: 850;
        letter-spacing: -.055em;
        line-height: 1.08;
    }
    .closing-cta p { margin: 0; color: rgba(255,255,255,.74); font-size: 14px; line-height: 1.6; }
    .closing-cta .hero-button { flex: 0 0 auto; background: #f05ac5; color: #fff; }

    .site-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 19px 4px 0;
        border-top: 1px solid var(--line);
        color: #817286;
        font-size: 12px;
    }
    .footer-links { display: flex; flex-wrap: wrap; gap: 18px; }
    .footer-links a:hover { color: #a51c84; }

    @media (max-width: 760px) {
        body.landing-body .container { width: min(100% - 24px, 620px); padding-top: 12px; }
        .site-nav { min-height: 58px; margin-bottom: -58px; padding: 8px 10px 8px 13px; }
        .brand { font-size: 14px; }
        .brand-mark { width: 32px; height: 32px; }
        .nav-links { display: none; }
        .nav-actions { gap: 6px; }
        .nav-login, .nav-cta { min-height: 36px; padding: 0 10px; font-size: 11px; }
        .hero { min-height: 600px; padding: 110px 18px 185px; border-radius: 22px; }
        .hero h1 { margin-top: 22px; font-size: clamp(40px, 11vw, 62px); }
        .hero-lead { font-size: 16px; }
        .hero-actions { flex-direction: column; align-items: stretch; width: min(100%, 360px); margin: 24px auto 0; }
        .hero-button { min-height: 49px; }
        .alternative-row { margin-top: 24px; gap: 6px; }
        .alternative-chip { padding: 7px 9px; font-size: 9px; }
        .showcase { grid-template-columns: 1fr; gap: 12px; width: min(100% - 24px, 440px); margin-top: -135px; }
        .show-card { min-height: 0; padding: 10px; }
        .show-card-inner { min-height: 108px; }
        .show-card-meta { padding: 13px 7px 3px; }
        .intro { margin: 76px auto 34px; }
        .section-block { padding: 38px 0; }
        .steps-grid, .criteria-grid { grid-template-columns: 1fr; }
        .criteria-section { margin-top: 12px; padding: 42px 16px; border-radius: 20px; }
        .criterion-card { min-height: 0; }
        .closing-cta { flex-direction: column; align-items: flex-start; margin: 44px 0 28px; padding: 30px 22px; border-radius: 20px; }
        .site-footer { flex-direction: column; align-items: flex-start; }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
</style>
@endpush

@section('content')
<div class="landing-shell">
    <header class="site-nav">
        <a class="brand" href="{{ route('public.home') }}" aria-label="SPK E-Wallet, beranda">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4 8.3c0-2.4 1.9-4.3 4.3-4.3h7.4C18.1 4 20 5.9 20 8.3v7.4c0 2.4-1.9 4.3-4.3 4.3H8.3C5.9 20 4 18.1 4 15.7V8.3Z" stroke="currentColor" stroke-width="1.6"/>
                    <path d="M7 9.2c0-1.2 1-2.2 2.2-2.2h5.6C16 7 17 8 17 9.2v5.6c0 1.2-1 2.2-2.2 2.2H9.2C8 17 7 16 7 14.8V9.2Z" stroke="currentColor" stroke-width="1.6"/>
                    <circle cx="12" cy="12" r="1.7" fill="currentColor"/>
                </svg>
            </span>
            <span>SPK E-Wallet</span>
        </a>

        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="#cara-kerja">Cara kerja</a>
            <a href="#kriteria">Kriteria</a>
            <a href="{{ route('public.results') }}">Peringkat</a>
        </nav>

        <div class="nav-actions">
            <a class="nav-login" href="{{ route('login') }}">Masuk</a>
            <a class="nav-cta" href="{{ route('ratings.create') }}">Isi survei</a>
        </div>
    </header>

    <main>
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-copy">
                <div class="hero-kicker"><span class="kicker-dot"></span> Rekomendasi transparan · Metode SMART</div>
                <h1 id="hero-title">Temukan e-wallet yang paling <em>cocok</em> untukmu.</h1>
                <p class="hero-lead">Bantu masyarakat memilih dengan lebih yakin melalui penilaian yang terukur, mudah dipahami, dan berbasis pengalaman pengguna.</p>
                <div class="hero-actions">
                    <a class="hero-button hero-primary" href="{{ route('ratings.create') }}">Isi survei penilaian <span aria-hidden="true">→</span></a>
                    <a class="hero-button hero-secondary" href="{{ route('public.results') }}">Lihat hasil peringkat</a>
                </div>
                <p class="hero-note">Jawabanmu membantu membentuk rekomendasi e-wallet yang lebih bermanfaat.</p>
                <div class="alternative-row" aria-label="Alternatif yang dibandingkan">
                    <span class="alternative-chip">DANA</span>
                    <span class="alternative-chip">OVO</span>
                    <span class="alternative-chip">GoPay</span>
                    <span class="alternative-chip">ShopeePay</span>
                    <span class="alternative-chip">LinkAja</span>
                </div>
            </div>
        </section>

        <section class="showcase" aria-label="Ringkasan sistem">
            <article class="show-card">
                <div class="show-card-inner">
                    <span class="mini-label">Dasar penilaian</span>
                    <div>
                        <div class="mini-title">6 kriteria utama</div>
                        <div class="mini-decoration" aria-hidden="true"><span></span><span></span><span></span></div>
                    </div>
                </div>
                <div class="show-card-meta"><strong>Dinilai menyeluruh</strong><span>01 / 03</span></div>
            </article>
            <article class="show-card">
                <div class="show-card-inner">
                    <span class="mini-label">Metode perhitungan</span>
                    <div>
                        <div class="mini-title">SMART, langkah demi langkah</div>
                        <div class="mini-decoration" aria-hidden="true"><span></span><span></span><span></span></div>
                    </div>
                </div>
                <div class="show-card-meta"><strong>Skor yang terukur</strong><span>02 / 03</span></div>
            </article>
            <article class="show-card">
                <div class="show-card-inner">
                    <span class="mini-label">Hasil untuk publik</span>
                    <div>
                        <div class="mini-title">Peringkat mudah dipahami</div>
                        <div class="mini-decoration" aria-hidden="true"><span></span><span></span><span></span></div>
                    </div>
                </div>
                <div class="show-card-meta"><strong>Berbasis data survei</strong><span>03 / 03</span></div>
            </article>
        </section>

        <section class="intro" id="tentang">
            <span class="section-kicker">Memilih dengan lebih jelas</span>
            <h2>Pengalaman pengguna menjadi rekomendasi yang bermakna.</h2>
            <p>SPK E-Wallet mengolah penilaian masyarakat menggunakan metode SMART. Hasil peringkat ditampilkan setelah admin menyelesaikan perhitungan terbaru.</p>
        </section>

        <section class="section-block" id="cara-kerja">
            <div class="section-head">
                <span class="section-kicker">Sederhana dan transparan</span>
                <h2 class="section-heading">Dari penilaian hingga hasil akhir.</h2>
                <p class="section-description">Setiap tahap punya tujuan yang jelas agar rekomendasi mudah ditelusuri.</p>
            </div>
            <div class="steps-grid">
                <article class="step-card">
                    <span class="step-number">01</span>
                    <h3>Berikan penilaian</h3>
                    <p>Isi survei berdasarkan pengalamanmu menggunakan berbagai layanan e-wallet.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">02</span>
                    <h3>Data diolah dengan SMART</h3>
                    <p>Admin menyusun matriks keputusan, bobot kriteria, nilai utilitas, dan skor akhir.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">03</span>
                    <h3>Lihat peringkat terbaru</h3>
                    <p>Hasil perhitungan yang sudah selesai dapat dilihat oleh semua pengunjung.</p>
                </article>
            </div>
        </section>

        <section class="criteria-section" id="kriteria">
            <div class="section-head">
                <span class="section-kicker">Aspek yang dibandingkan</span>
                <h2 class="section-heading">Enam kriteria, satu gambaran yang lebih utuh.</h2>
                <p class="section-description">Setiap alternatif dinilai pada aspek yang sama, lalu dinormalisasi sesuai tipe benefit atau cost.</p>
            </div>
            <div class="criteria-grid">
                <article class="criterion-card">
                    <div class="criterion-top"><span class="criterion-icon" aria-hidden="true">%</span><h3>Cashback</h3></div>
                    <p>Manfaat cashback yang dirasakan saat bertransaksi.</p>
                </article>
                <article class="criterion-card">
                    <div class="criterion-top"><span class="criterion-icon" aria-hidden="true">✦</span><h3>Promo</h3></div>
                    <p>Ketersediaan dan kemudahan memanfaatkan promo.</p>
                </article>
                <article class="criterion-card">
                    <div class="criterion-top"><span class="criterion-icon" aria-hidden="true">↯</span><h3>Kecepatan Transaksi</h3></div>
                    <p>Kelancaran proses transaksi sehari-hari.</p>
                </article>
                <article class="criterion-card">
                    <div class="criterion-top"><span class="criterion-icon" aria-hidden="true">⌑</span><h3>Keamanan Transaksi</h3></div>
                    <p>Rasa aman saat mengakses akun dan bertransaksi.</p>
                </article>
                <article class="criterion-card">
                    <div class="criterion-top"><span class="criterion-icon" aria-hidden="true">＋</span><h3>Kemudahan Top Up</h3></div>
                    <p>Kemudahan mengisi saldo melalui berbagai cara.</p>
                </article>
                <article class="criterion-card">
                    <div class="criterion-top"><span class="criterion-icon" aria-hidden="true">Rp</span><h3>Biaya Admin</h3></div>
                    <p>Besaran biaya yang muncul saat menggunakan layanan.</p>
                </article>
            </div>
        </section>

        <section class="closing-cta">
            <div>
                <h2>Punya pengalaman menggunakan e-wallet?</h2>
                <p>Bagikan penilaianmu dan bantu masyarakat melihat rekomendasi dari sudut pandang pengguna.</p>
            </div>
            <a class="hero-button" href="{{ route('ratings.create') }}">Mulai isi survei <span aria-hidden="true">→</span></a>
        </section>
    </main>

    <footer class="site-footer">
        <a class="brand" href="{{ route('public.home') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4 8.3c0-2.4 1.9-4.3 4.3-4.3h7.4C18.1 4 20 5.9 20 8.3v7.4c0 2.4-1.9 4.3-4.3 4.3H8.3C5.9 20 4 18.1 4 15.7V8.3Z" stroke="currentColor" stroke-width="1.6"/>
                    <path d="M7 9.2c0-1.2 1-2.2 2.2-2.2h5.6C16 7 17 8 17 9.2v5.6c0 1.2-1 2.2-2.2 2.2H9.2C8 17 7 16 7 14.8V9.2Z" stroke="currentColor" stroke-width="1.6"/>
                    <circle cx="12" cy="12" r="1.7" fill="currentColor"/>
                </svg>
            </span>
            <span>SPK E-Wallet</span>
        </a>
        <div class="footer-links">
            <a href="#tentang">Tentang SPK</a>
            <a href="#cara-kerja">Cara kerja</a>
            <a href="#kriteria">Kriteria</a>
            <a href="{{ route('public.results') }}">Hasil peringkat</a>
        </div>
        <span>Metode SMART · © {{ date('Y') }}</span>
    </footer>
</div>
@endsection
