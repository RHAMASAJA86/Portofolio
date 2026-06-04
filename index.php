<?php
$form_success = false;
$form_error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if ($nama === '' || $email === '' || $pesan === '') {
        $form_error = 'Semua field wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_error = 'Format email tidak valid!';
    } else {
        // Simpan / kirim pesan (contoh: tulis ke log)
        $log  = date('Y-m-d H:i:s') . " | $nama | $email | $pesan" . PHP_EOL;
        @file_put_contents(__DIR__ . '/pesan_log.txt', $log, FILE_APPEND);
        $form_success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio pribadi — Mahasiswa & Web Developer. Lihat project, skill, dan hubungi saya.">
    <title>Portfolio</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.8 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ── ROOT VARIABLES ── */
        :root {
            --bg-primary:    #0a0a0f;
            --bg-secondary:  #111118;
            --bg-card:       #16161f;
            --bg-card-hover: #1c1c28;
            --accent:        #6c5ce7;
            --accent-light:  #a29bfe;
            --accent-glow:   rgba(108, 92, 231, 0.25);
            --text-primary:  #e8e8ef;
            --text-secondary:#8b8b9e;
            --text-muted:    #5a5a72;
            --border-color:  rgba(255,255,255,0.06);
            --gradient-hero: linear-gradient(135deg, #0a0a0f 0%, #12121f 50%, #0d0d1a 100%);
            --font-family:   'Plus Jakarta Sans', sans-serif;
            --radius:        12px;
            --radius-sm:     8px;
            --transition:    all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ── RESET & BASE ── */
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 76px; }
        body {
            font-family: var(--font-family);
            background: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.7;
            overflow-x: hidden;
        }

        ::selection {
            background: var(--accent);
            color: #fff;
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-primary); }
        ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 3px; }

        /* ── SECTION SPACING ── */
        .section-padding { padding: 100px 0; }
        .section-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            position: relative;
            display: inline-block;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 48px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }
        .section-subtitle {
            color: var(--text-secondary);
            margin-bottom: 3rem;
            margin-top: 1rem;
            font-size: 1.05rem;
        }

        /* ── NAVBAR ── */
        .navbar-custom {
            background: rgba(10, 10, 15, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid transparent;
            padding: 14px 0;
            transition: var(--transition);
        }
        .navbar-custom.scrolled {
            background: rgba(10, 10, 15, 0.95);
            border-bottom: 1px solid var(--border-color);
            padding: 10px 0;
            box-shadow: 0 4px 30px rgba(0,0,0,0.3);
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.35rem;
            color: var(--text-primary) !important;
            letter-spacing: -0.5px;
        }
        .navbar-brand span { color: var(--accent); }
        .navbar-nav .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            font-size: 0.92rem;
            padding: 8px 18px !important;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            position: relative;
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--text-primary) !important;
            background: rgba(108, 92, 231, 0.1);
        }
        .navbar-toggler {
            border: 1px solid var(--border-color);
            padding: 6px 10px;
        }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(232,232,239,0.8)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* ── HERO ── */
        #home {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: var(--gradient-hero);
            position: relative;
            overflow: hidden;
        }
        #home::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
            pointer-events: none;
        }
        #home::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(162, 155, 254, 0.08) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-photo {
            width: 260px;
            height: 260px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--accent);
            box-shadow: 0 0 60px var(--accent-glow), 0 20px 40px rgba(0,0,0,0.4);
        }
        .hero-greeting {
            font-size: 1.1rem;
            color: var(--accent-light);
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        .hero-name {
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 0.6rem;
            background: linear-gradient(135deg, var(--text-primary) 0%, var(--accent-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-role {
            font-size: 1.15rem;
            color: var(--text-secondary);
            margin-bottom: 2rem;
        }
        .btn-accent {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 12px 28px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.95rem;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-accent:hover {
            background: #5a4bd4;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--accent-glow);
        }
        .btn-outline-accent {
            background: transparent;
            color: var(--accent-light);
            border: 1.5px solid var(--accent);
            padding: 12px 28px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.95rem;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-outline-accent:hover {
            background: var(--accent);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--accent-glow);
        }

        /* ── ABOUT ── */
        #about { background: var(--bg-secondary); }
        .about-text {
            color: var(--text-secondary);
            font-size: 1.05rem;
            line-height: 1.85;
        }
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .info-list li {
            padding: 14px 0;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            font-size: 0.95rem;
        }
        .info-list li:last-child { border-bottom: none; }
        .info-label {
            color: var(--text-muted);
            font-weight: 500;
        }
        .info-value {
            color: var(--text-primary);
            font-weight: 600;
            text-align: right;
        }

        /* ── SKILLS ── */
        #skills { background: var(--bg-primary); }
        .skill-category-title {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent-light);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .skill-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--transition);
        }
        .skill-card:hover {
            background: var(--bg-card-hover);
            border-color: rgba(108, 92, 231, 0.3);
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        }
        .skill-card i {
            font-size: 1.5rem;
            color: var(--accent-light);
            width: 32px;
            text-align: center;
            flex-shrink: 0;
        }
        .skill-card span {
            font-weight: 600;
            font-size: 0.92rem;
        }

        /* ── PROJECTS ── */
        #projects { background: var(--bg-secondary); }
        .project-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 28px;
            height: 100%;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }
        .project-card:hover {
            transform: translateY(-6px);
            border-color: rgba(108, 92, 231, 0.35);
            box-shadow: 0 16px 40px rgba(0,0,0,0.35);
        }
        .project-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-sm);
            background: rgba(108, 92, 231, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
            font-size: 1.3rem;
            color: var(--accent-light);
        }
        .project-card h5 {
            font-weight: 700;
            font-size: 1.15rem;
            margin-bottom: 0.6rem;
        }
        .project-card p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            flex-grow: 1;
            margin-bottom: 1.2rem;
        }
        .project-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 1.2rem;
        }
        .badge-stack {
            background: rgba(108, 92, 231, 0.15);
            color: var(--accent-light);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid rgba(108, 92, 231, 0.2);
        }
        .project-links { display: flex; gap: 10px; }
        .project-links a {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: var(--transition);
        }
        .project-links a:hover { color: var(--accent-light); }

        /* ── CONTACT ── */
        #contact { background: var(--bg-primary); }
        .contact-info-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 28px;
            height: 100%;
        }
        .contact-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 0;
        }
        .contact-item:not(:last-child) { border-bottom: 1px solid var(--border-color); }
        .contact-icon {
            width: 42px;
            height: 42px;
            border-radius: var(--radius-sm);
            background: rgba(108, 92, 231, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-light);
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .contact-item-label {
            font-size: 0.8rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        .contact-item-value {
            font-size: 0.95rem;
            color: var(--text-primary);
            font-weight: 500;
        }
        .contact-item-value a {
            color: var(--text-primary);
            text-decoration: none;
            transition: var(--transition);
        }
        .contact-item-value a:hover { color: var(--accent-light); }
        .social-links {
            display: flex;
            gap: 10px;
            margin-top: 1.5rem;
        }
        .social-link {
            width: 42px;
            height: 42px;
            border-radius: var(--radius-sm);
            background: var(--bg-card-hover);
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            font-size: 1.1rem;
            text-decoration: none;
            transition: var(--transition);
        }
        .social-link:hover {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
            transform: translateY(-3px);
        }

        /* ── FORM ── */
        .form-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            padding: 28px;
        }
        .form-control-dark {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            color: var(--text-primary);
            padding: 12px 16px;
            font-size: 0.95rem;
            font-family: var(--font-family);
            transition: var(--transition);
        }
        .form-control-dark::placeholder { color: var(--text-muted); }
        .form-control-dark:focus {
            background: var(--bg-secondary);
            border-color: var(--accent);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px var(--accent-glow);
            outline: none;
        }
        .form-label-dark {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
        }

        /* ── FOOTER ── */
        footer {
            background: var(--bg-secondary);
            border-top: 1px solid var(--border-color);
            padding: 24px 0;
        }
        footer p {
            color: var(--text-muted);
            font-size: 0.88rem;
            margin: 0;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: rgba(10, 10, 15, 0.98);
                border-radius: var(--radius);
                padding: 16px;
                margin-top: 10px;
                border: 1px solid var(--border-color);
            }
        }
        @media (max-width: 767.98px) {
            .hero-photo { width: 180px; height: 180px; }
            .section-padding { padding: 70px 0; }
            .hero-content-col { text-align: center; }
            .hero-photo-col { text-align: center; margin-bottom: 2rem; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="#home">My<span>.</span>Portofolio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navMenu" aria-controls="navMenu"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<section id="home">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Foto -->
            <div class="col-md-5 text-center hero-photo-col">
                <img src="img/profile.png"
                     alt="Foto Profil"
                     class="hero-photo">
            </div>
            <!-- Teks -->
            <div class="col-md-7 hero-content-col">
                <p class="hero-greeting">Halo, Saya</p>
                <h1 class="hero-name">Rhamasaja</h1>
                <p class="hero-role">Mahasiswa &amp; Web Developer membangun pengalaman digital yang bermakna.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#projects" class="btn-accent">
                        <i class="bi bi-folder2-open"></i> Lihat Project
                    </a>
                    <a href="#contact" class="btn-outline-accent">
                        <i class="bi bi-envelope"></i> Kontak Saya
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" class="section-padding">
    <div class="container">
        <h2 class="section-title">Tentang Saya</h2>
        <p class="section-subtitle">Sedikit cerita tentang perjalanan saya di dunia teknologi.</p>

        <div class="row g-5 align-items-start">
            <!-- Bio -->
            <div class="col-lg-7">
                <p class="about-text">
                    Saya mulai tertarik dengan pemrograman sejak semester awal kuliah — awalnya cuma iseng
                    mengotak-atik HTML, tapi lama-lama ketagihan. Sekarang saya fokus di pengembangan web,
                    baik sisi frontend maupun backend. Saya percaya bahwa teknologi terbaik adalah yang
                    bisa dirasakan manfaatnya langsung oleh pengguna, bukan sekadar kode yang "jalan".
                </p>
                <p class="about-text">
                    Di waktu luang, saya suka eksplorasi framework baru, baca dokumentasi (serius, saya
                    memang suka baca docs), dan sesekali berkontribusi di project open-source. Kalau tidak
                    sedang ngoding, kemungkinan besar saya sedang ngopi sambil nonton tech talk di YouTube.
                </p>
                <a href="#" class="btn-accent mt-3">
                    <i class="bi bi-download"></i> Download CV
                </a>
            </div>
            <!-- Info -->
            <div class="col-lg-5">
                <ul class="info-list">
                    <li>
                        <span class="info-label">Nama</span>
                        <span class="info-value">M Ubaydillah Romadhon</span>
                    </li>
                    <li>
                        <span class="info-label">Umur</span>
                        <span class="info-value">20 Tahun</span>
                    </li>
                    <li>
                        <span class="info-label">Kota</span>
                        <span class="info-value">Nganjuk</span>
                    </li>
                    <li>
                        <span class="info-label">Status</span>
                        <span class="info-value">Mahasiswa Aktif</span>
                    </li>
                    <li>
                        <span class="info-label">Ketersediaan</span>
                        <span class="info-value" style="color: #00b894;">Open to Work</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section id="skills" class="section-padding">
    <div class="container">
        <h2 class="section-title">Keahlian</h2>
        <p class="section-subtitle">Teknologi dan tools yang saya gunakan sehari-hari.</p>

        <div class="row g-5">
            <!-- Frontend -->
            <div class="col-lg-4">
                <p class="skill-category-title"><i class="bi bi-palette me-2"></i>Frontend</p>
                <div class="d-flex flex-column gap-3">
                    <div class="skill-card"><i class="bi bi-filetype-html"></i><span>HTML5</span></div>
                    <div class="skill-card"><i class="bi bi-filetype-css"></i><span>CSS3 / SCSS</span></div>
                    <div class="skill-card"><i class="bi bi-filetype-js"></i><span>JavaScript</span></div>
                    <div class="skill-card"><i class="bi bi-bootstrap"></i><span>Bootstrap</span></div>
                    <div class="skill-card"><i class="bi bi-braces"></i><span>React.js</span></div>
                </div>
            </div>
            <!-- Backend -->
            <div class="col-lg-4">
                <p class="skill-category-title"><i class="bi bi-server me-2"></i>Backend</p>
                <div class="d-flex flex-column gap-3">
                    <div class="skill-card"><i class="bi bi-filetype-php"></i><span>PHP</span></div>
                    <div class="skill-card"><i class="bi bi-database"></i><span>MySQL</span></div>
                    <div class="skill-card"><i class="bi bi-node-plus"></i><span>Node.js</span></div>
                    <div class="skill-card"><i class="bi bi-braces-asterisk"></i><span>Laravel</span></div>
                    <div class="skill-card"><i class="bi bi-hdd-stack"></i><span>REST API</span></div>
                </div>
            </div>
            <!-- Tools -->
            <div class="col-lg-4">
                <p class="skill-category-title"><i class="bi bi-tools me-2"></i>Tools</p>
                <div class="d-flex flex-column gap-3">
                    <div class="skill-card"><i class="bi bi-git"></i><span>Git &amp; GitHub</span></div>
                    <div class="skill-card"><i class="bi bi-terminal"></i><span>VS Code</span></div>
                    <div class="skill-card"><i class="bi bi-diagram-3"></i><span>Figma</span></div>
                    <div class="skill-card"><i class="bi bi-box-seam"></i><span>Docker</span></div>
                    <div class="skill-card"><i class="bi bi-kanban"></i><span>Trello / Notion</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="projects" class="section-padding">
    <div class="container">
        <h2 class="section-title">Project</h2>
        <p class="section-subtitle">Beberapa karya yang sudah saya kerjakan.</p>

        <div class="row g-4">
            <!-- Project 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="project-card">
                    <div class="project-icon"><i class="bi bi-cart3"></i></div>
                    <h5>E-Commerce Platform</h5>
                    <div class="project-stack">
                        <span class="badge-stack">Laravel</span>
                        <span class="badge-stack">MySQL</span>
                        <span class="badge-stack">Bootstrap</span>
                    </div>
                    <p>Toko online lengkap dengan sistem keranjang, checkout, dan dashboard admin untuk manajemen produk.</p>
                    <div class="project-links">
                        <a href="#"><i class="bi bi-github"></i> GitHub</a>
                        <a href="#"><i class="bi bi-box-arrow-up-right"></i> Live Demo</a>
                    </div>
                </div>
            </div>
            <!-- Project 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="project-card">
                    <div class="project-icon"><i class="bi bi-chat-dots"></i></div>
                    <h5>Realtime Chat App</h5>
                    <div class="project-stack">
                        <span class="badge-stack">Node.js</span>
                        <span class="badge-stack">Socket.io</span>
                        <span class="badge-stack">React</span>
                    </div>
                    <p>Aplikasi chat realtime dengan fitur room, notifikasi, dan indikator typing yang responsif.</p>
                    <div class="project-links">
                        <a href="#"><i class="bi bi-github"></i> GitHub</a>
                        <a href="#"><i class="bi bi-box-arrow-up-right"></i> Live Demo</a>
                    </div>
                </div>
            </div>
            <!-- Project 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="project-card">
                    <div class="project-icon"><i class="bi bi-journal-text"></i></div>
                    <h5>Blog CMS</h5>
                    <div class="project-stack">
                        <span class="badge-stack">PHP</span>
                        <span class="badge-stack">MySQL</span>
                        <span class="badge-stack">AJAX</span>
                    </div>
                    <p>Content management system sederhana dengan WYSIWYG editor, kategori, dan sistem komentar.</p>
                    <div class="project-links">
                        <a href="#"><i class="bi bi-github"></i> GitHub</a>
                        <a href="#"><i class="bi bi-box-arrow-up-right"></i> Live Demo</a>
                    </div>
                </div>
            </div>
            <!-- Project 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="project-card">
                    <div class="project-icon"><i class="bi bi-cloud-sun"></i></div>
                    <h5>Weather Dashboard</h5>
                    <div class="project-stack">
                        <span class="badge-stack">JavaScript</span>
                        <span class="badge-stack">API</span>
                        <span class="badge-stack">Chart.js</span>
                    </div>
                    <p>Dashboard cuaca dengan data realtime dari API, visualisasi grafik, dan pencarian berdasarkan lokasi.</p>
                    <div class="project-links">
                        <a href="#"><i class="bi bi-github"></i> GitHub</a>
                        <a href="#"><i class="bi bi-box-arrow-up-right"></i> Live Demo</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="section-padding">
    <div class="container">
        <h2 class="section-title">Kontak</h2>
        <p class="section-subtitle">Punya pertanyaan atau ingin bekerja sama? Jangan ragu untuk menghubungi.</p>

        <div class="row g-5">
            <!-- Info Kontak -->
            <div class="col-lg-5">
                <div class="contact-info-card">
                    <div class="contact-item">
                        <div class="contact-icon"><i class="bi bi-envelope"></i></div>
                        <div>
                            <div class="contact-item-label">Email</div>
                            <div class="contact-item-value">
                                <a href="mailto:email@email.com">email@email.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <div class="contact-item-label">Lokasi</div>
                            <div class="contact-item-value">Nganjuk, Indonesia</div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="bi bi-github"></i></div>
                        <div>
                            <div class="contact-item-label">GitHub</div>
                            <div class="contact-item-value">
                                <a href="https://github.com/RHAMASAJA86" target="_blank" rel="noopener">@Rhamasaja86</a>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="GitHub"><i class="bi bi-github"></i></a>
                        <a href="#" class="social-link" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-link" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>
            </div>

            <!-- Form Kontak -->
            <div class="col-lg-7">
                <div class="form-card">
                    <!-- Alert hasil form -->
                    <?php if ($form_success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert" id="formAlert">
                            <i class="bi bi-check-circle me-2"></i>
                            Pesan berhasil dikirim! Terima kasih sudah menghubungi saya.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php elseif ($form_error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" id="formAlert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?= htmlspecialchars($form_error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="#contact" id="contactForm" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="inputNama" class="form-label-dark">Nama Lengkap</label>
                                <input type="text" name="nama" id="inputNama"
                                       class="form-control form-control-dark"
                                       placeholder="Nama kamu"
                                       value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="inputEmail" class="form-label-dark">Email</label>
                                <input type="email" name="email" id="inputEmail"
                                       class="form-control form-control-dark"
                                       placeholder="Rhamasaja@gmail.com"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="inputPesan" class="form-label-dark">Pesan</label>
                                <textarea name="pesan" id="inputPesan" rows="5"
                                          class="form-control form-control-dark"
                                          placeholder="Tulis pesan kamu di sini..." required><?= htmlspecialchars($_POST['pesan'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-accent w-100 justify-content-center">
                                    <i class="bi bi-send"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container text-center">
        <p>&copy; <?= date('Y') ?> Rhamasaja</p>
    </div>
</footer>

<!-- Bootstrap 5.3.8 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    (function () {
        'use strict';

        // ── Navbar background on scroll ──
        const navbar = document.getElementById('mainNav');
        function handleNavScroll() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }
        window.addEventListener('scroll', handleNavScroll, { passive: true });
        handleNavScroll(); // initial check

        // ── Active nav link on scroll (Intersection Observer) ──
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

        const observerOptions = {
            root: null,
            rootMargin: '-20% 0px -60% 0px',
            threshold: 0
        };

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    navLinks.forEach(function (link) {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === '#' + id) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        }, observerOptions);

        sections.forEach(function (section) {
            observer.observe(section);
        });

        // ── Collapse navbar on link click (mobile) ──
        const navCollapse = document.getElementById('navMenu');
        const bsCollapse = bootstrap.Collapse.getOrCreateInstance(navCollapse, { toggle: false });

        navLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    bsCollapse.hide();
                }
            });
        });

        // ── Scroll to contact if form was submitted ──
        <?php if ($form_success || $form_error): ?>
        document.getElementById('contact').scrollIntoView({ behavior: 'smooth' });
        <?php endif; ?>

    })();
</script>

</body>
</html>