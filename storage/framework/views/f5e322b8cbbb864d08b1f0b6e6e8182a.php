<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Kontak - The Grand Maison Royale</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

    <style>
        :root {
            --bg: #0a0b0e;
            --bg-soft: #111316;
            --text: #f3f4f6;
            --muted: #b0b0b0;
            --gold: #d4af37;
            --gold-soft: #f3d98b;
            --gold-dim: rgba(212, 175, 55, 0.12);
            --shadow: 0 20px 60px rgba(0,0,0,0.6);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            position: relative;
        }

        /* ===== BACKGROUND LAYERS ===== */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('img/maps.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(3px);
            z-index: -2;
        }

        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            z-index: -2;
        }

        .bg-ring {
            position: fixed;
            width: 1200px; height: 1200px;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            background: conic-gradient(
                from 0deg,
                transparent 0deg,
                rgba(212,175,55,0.03) 60deg,
                transparent 120deg,
                rgba(243,217,139,0.02) 200deg,
                transparent 260deg,
                rgba(212,175,55,0.03) 330deg,
                transparent 360deg
            );
            animation: ringRotate 40s linear infinite;
            z-index: -1;
            pointer-events: none;
        }

        @keyframes ringRotate { to { transform: translate(-50%,-50%) rotate(360deg); } }

        .bg-grid {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(212,175,55,0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(212,175,55,0.02) 1px, transparent 1px);
            background-size: 70px 70px;
            mask-image: radial-gradient(ellipse at center, black 30%, transparent 80%);
        }

        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            pointer-events: none;
            z-index: -1;
        }
        .orb-1 {
            width: 700px; height: 700px;
            background: radial-gradient(circle, rgba(212,175,55,0.12), transparent);
            top: -20%; right: -20%;
            animation: orbDrift1 25s ease-in-out infinite;
        }
        .orb-2 {
            width: 550px; height: 550px;
            background: radial-gradient(circle, rgba(243,217,139,0.08), transparent);
            bottom: -20%; left: -20%;
            animation: orbDrift2 30s ease-in-out infinite;
        }
        @keyframes orbDrift1 {
            0%,100% { transform: translate(0,0); }
            50% { transform: translate(-50px, 60px); }
        }
        @keyframes orbDrift2 {
            0%,100% { transform: translate(0,0); }
            50% { transform: translate(60px, -50px); }
        }

        .stars {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
        }
        .star {
            position: absolute;
            border-radius: 50%;
            background: var(--gold-soft);
            animation: starTwinkle ease-in-out infinite;
        }
        @keyframes starTwinkle {
            0%,100% { opacity: 0.05; transform: scale(1); }
            50%      { opacity: 0.6;  transform: scale(1.8); }
        }

        .vignette {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background: radial-gradient(ellipse at center, transparent 30%, rgba(0,0,0,0.7) 100%);
        }

        /* ===== HEADER ===== */
        header {
            position: relative;
            top: 0;
            z-index: 50;
            padding: 1.2rem 2rem;
            background: rgba(10,11,14,0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(212,175,55,0.25);
            box-shadow: 0 5px 30px rgba(0,0,0,0.3);
        }

        .navbar {
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .nav-links {
            display: flex;
            gap: 0.8rem;
            align-items: center;
            flex-wrap: wrap;
            justify-content: center;
        }

        .nav-link {
            position: relative;
            padding: 0.7rem 1.5rem;
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            border: 1px solid rgba(212,175,55,0.15);
            border-radius: 40px;
            transition: all 0.3s ease;
            background: rgba(0,0,0,0.2);
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: var(--gold);
            border-color: rgba(212,175,55,0.4);
            background: rgba(212,175,55,0.05);
            transform: translateY(-2px);
        }

        .nav-link:hover::before {
            width: 30px;
        }

        .nav-link.active {
            background: rgba(212,175,55,0.15);
            color: var(--gold);
            border-color: rgba(212,175,55,0.5);
            box-shadow: 0 0 15px rgba(212,175,55,0.2);
        }

        /* ===== PAGE TITLE ===== */
        .page-title-wrapper {
            text-align: center;
            margin: 3rem 0 2rem;
            position: relative;
        }

        .gold-bar {
            width: 120px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--gold), var(--gold-soft), var(--gold), transparent);
            margin: 0 auto 1.5rem;
            border-radius: 3px;
            animation: barGlow 3s ease-in-out infinite;
        }

        @keyframes barGlow {
            0%,100% { opacity: 0.7; width: 120px; }
            50% { opacity: 1; width: 180px; }
        }

        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            background: linear-gradient(135deg, var(--gold), var(--gold-soft), #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(212,175,55,0.3);
            margin-bottom: 0.5rem;
            letter-spacing: 0.03em;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 0.95rem;
            font-style: italic;
            letter-spacing: 0.1em;
        }

        /* ===== MAIN CONTENT ===== */
        .content-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem 4rem;
            position: relative;
            z-index: 10;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (min-width: 1024px) {
            .grid-2 {
                grid-template-columns: 1fr 1fr;
                gap: 2.5rem;
            }
        }

        .contact-card {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 30px;
            padding: 2rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7);
            transition: all 0.4s ease;
            animation: fadeInUp 0.8s ease-out;
            height: fit-content;
        }

        .contact-card:hover {
            border-color: rgba(212,175,55,0.5);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.8), 0 0 30px rgba(212,175,55,0.2);
            transform: translateY(-5px);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid rgba(212,175,55,0.3);
            padding-bottom: 1rem;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            background: rgba(212,175,55,0.1);
            border: 1px solid rgba(212,175,55,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--gold);
        }

        .card-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gold);
            margin: 0;
        }

        /* ===== FORM STYLING ===== */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            color: rgba(212,175,55,0.8);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 0.9rem 1.2rem;
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 12px;
            color: var(--text);
            font-family: 'Montserrat', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--gold);
            background: rgba(0, 0, 0, 0.6);
            box-shadow: 0 0 0 3px rgba(212,175,55,0.1);
            transform: translateY(-2px);
        }

        .form-input::placeholder, .form-textarea::placeholder {
            color: rgba(200,200,200,0.3);
            font-style: italic;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: #050505;
            border: none;
            border-radius: 40px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(212,175,55,0.4);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(212,175,55,0.6);
        }

        /* ===== INFO LIST ===== */
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .info-item {
            padding: 1rem 0;
            border-bottom: 1px solid rgba(212,175,55,0.1);
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-icon {
            width: 36px;
            height: 36px;
            background: rgba(212,175,55,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 1rem;
            flex-shrink: 0;
        }

        .info-content {
            flex: 1;
        }

        .info-label {
            font-weight: 600;
            color: var(--gold-soft);
            font-size: 0.85rem;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }

        .info-value {
            color: var(--text);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .info-link {
            color: var(--gold);
            text-decoration: none;
            transition: all 0.3s ease;
            border-bottom: 1px solid transparent;
        }

        .info-link:hover {
            color: var(--gold-soft);
            border-bottom-color: var(--gold-soft);
        }

        /* ===== SOCIAL MEDIA ===== */
        .social-grid {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            margin-top: 1rem;
        }

        .social-item {
            width: 55px;
            height: 55px;
            background: rgba(212,175,55,0.1);
            border: 1px solid rgba(212,175,55,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s ease;
            text-decoration: none;
            color: var(--gold);
            font-size: 1.6rem;
        }

        .social-item:hover {
            background: var(--gold);
            color: black;
            transform: translateY(-8px) scale(1.1);
            box-shadow: 0 10px 25px rgba(212,175,55,0.5);
        }

        /* ===== QR CODE ===== */
        .qr-container {
            display: flex;
            justify-content: center;
            padding: 1.5rem;
            background: white;
            border-radius: 20px;
            width: fit-content;
            margin: 1rem auto 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border: 2px solid var(--gold);
        }

        .qr-container img {
            width: 150px;
            height: 150px;
            border-radius: 12px;
        }

        /* ===== MAP ===== */
        .map-container {
            border-radius: 20px;
            overflow: hidden;
            border: 2px solid rgba(212,175,55,0.3);
            box-shadow: 0 15px 40px rgba(0,0,0,0.6);
            margin-top: 2rem;
        }

        .map-container iframe {
            display: block;
            width: 100%;
            height: 400px;
        }

        /* ===== FOOTER ===== */
        footer {
            position: relative;
            width: 100%;
            background: rgba(10,11,14,0.9);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(212,175,55,0.25);
            padding: 2rem;
            text-align: center;
            color: rgba(200,200,200,0.5);
            font-size: 0.85rem;
            letter-spacing: 0.05em;
            margin-top: 2rem;
        }

        .footer-divider {
            width: 80px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            margin: 0.5rem auto 1rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            header { padding: 1rem; }
            .nav-link { padding: 0.6rem 1.2rem; font-size: 0.8rem; }
            .contact-card { padding: 1.5rem; }
            .card-title { font-size: 1.5rem; }
            .info-item { flex-direction: column; gap: 0.25rem; }
            .info-icon { align-self: center; }
        }
    </style>
</head>

<body>

    <!-- Background Layers -->
    <div class="bg-ring"></div>
    <div class="bg-grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="stars" id="stars"></div>
    <div class="vignette"></div>

    <!-- Header -->
    <header>
        <div class="navbar">
            <nav class="nav-links">
                <a href="/" class="nav-link">Beranda</a>
                <a href="/menu" class="nav-link">Menu</a>
                <a href="/tentang" class="nav-link">Tentang</a>
                <a href="/kontak" class="nav-link active">Kontak</a>
                <a href="/pesanan" class="nav-link">Pesanan</a>
            </nav>
        </div>
    </header>

    <!-- Page Title -->
    <div class="page-title-wrapper">
        <div class="gold-bar"></div>
        <h1 class="page-title">Hubungi Kami</h1>
        <p class="page-subtitle">✦ We'd love to hear from you ✦</p>
    </div>

    <!-- Main Content -->
    <div class="content-wrapper">
        <div class="grid-2">
            
            <!-- Form Section -->
            <div class="contact-card" style="animation-delay: 0.1s;">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-pen"></i>
                    </div>
                    <h2 class="card-title">Kirim Pesan</h2>
                </div>
                <form class="space-y-5">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" placeholder="Masukkan nama lengkap Anda" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" placeholder="nama@email.com" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="tel" placeholder="+62 812-3456-7890" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pesan</label>
                        <textarea rows="5" placeholder="Tulis pesan atau pertanyaan Anda di sini..." class="form-textarea" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane" style="margin-right: 10px;"></i> Kirim Pesan
                    </button>
                </form>
            </div>

            <!-- Info Section -->
            <div class="space-y-6">
                
                <!-- Contact Info Card -->
                <div class="contact-card" style="animation-delay: 0.2s;">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <h2 class="card-title">Informasi Kontak</h2>
                    </div>
                    <ul class="info-list">
                        <li class="info-item">
                            <div class="info-icon"><i class="fas fa-envelope"></i></div>
                            <div class="info-content">
                                <div class="info-label">Email</div>
                                <a href="mailto:juraganmuda@gmail.com" class="info-link">juraganmuda@gmail.com</a>
                            </div>
                        </li>
                        <li class="info-item">
                            <div class="info-icon"><i class="fab fa-whatsapp"></i></div>
                            <div class="info-content">
                                <div class="info-label">WhatsApp</div>
                                <a href="https://wa.me/6282336435140" target="_blank" class="info-link">+62 823-3643-5140</a>
                            </div>
                        </li>
                        <li class="info-item">
                            <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="info-content">
                                <div class="info-label">Alamat</div>
                                <div class="info-value">Office Park, Jl. Bukit Darmo Golf No. 10, Pradahkalikendal, Dukuhpakis, Surabaya, Jawa Timur 60225, Indonesia</div>
                            </div>
                        </li>
                        <li class="info-item">
                            <div class="info-icon"><i class="fas fa-clock"></i></div>
                            <div class="info-content">
                                <div class="info-label">Jam Buka</div>
                                <div class="info-value">Senin - Minggu, 10.00 - 23.00 WIB</div>
                            </div>
                        </li>
                        <li class="info-item">
                            <div class="info-icon"><i class="fas fa-motorcycle"></i></div>
                            <div class="info-content">
                                <div class="info-label">Pesan Via</div>
                                <div class="info-value" style="color: var(--gold);">GoFood, GrabFood</div>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Social Media Card -->
                <div class="contact-card" style="animation-delay: 0.3s;">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-share-alt"></i>
                        </div>
                        <h2 class="card-title">Ikuti Kami</h2>
                    </div>
                    <div class="social-grid">
                        <a href="https://www.instagram.com/the.grand.maison.royale?igsh=OG9lemJtdXEwMHJ6" target="_blank" class="social-item" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.facebook.com/share/1A3mmKs1V1/" target="_blank" class="social-item" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.tiktok.com/@rrr.rrr.rrr.rrr.rr?_t=ZS-8yt9eFNhRBp&_r=1" target="_blank" class="social-item" title="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>

                <!-- QR Code Card -->
                <div class="contact-card" style="animation-delay: 0.4s;">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <h2 class="card-title">Scan untuk WhatsApp</h2>
                    </div>
                    <div class="qr-container">
                        <img src="img/code.jpg" alt="QR Code WhatsApp">
                    </div>
                </div>

            </div>
        </div>

        <!-- Map Section -->
        <div class="map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2826939583696!2d112.71418631477456!3d-7.304687894730877!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbd5a4d1234f%3A0x5678901234abcdef!2sOffice%20Park%2C%20Jl.%20Bukit%20Darmo%20Golf%20No.10%2C%20Pradahkalikendal%2C%20Kec.%20Dukuhpakis%2C%20Surabaya%2C%20Jawa%20Timur%2060225!5e0!3m2!1sid!2sid!4v1734710000000!5m2!1sid!2sid"
                width="100%"
                height="400"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"></iframe>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 The Grand Maison Royale. All Rights Reserved.</p>
        <div class="footer-divider"></div>
        <p style="margin-top: 0.5rem; font-size: 0.8rem;">Jl. Bukit Darmo Golf No. 10, Surabaya | +62 823-3643-5140</p>
    </footer>

    <script>
        // Generate Stars
        const starsContainer = document.querySelector('.stars');
        for (let i = 0; i < 150; i++) {
            const star = document.createElement('div');
            star.className = 'star';
            const size = Math.random() * 2.5 + 0.5;
            star.style.cssText = `
                width: ${size}px;
                height: ${size}px;
                left: ${Math.random() * 100}%;
                top: ${Math.random() * 100}%;
                animation-duration: ${Math.random() * 4 + 2}s;
                animation-delay: ${Math.random() * 6}s;
            `;
            starsContainer.appendChild(star);
        }

        // Parallax effect for orbs
        document.addEventListener('mousemove', (e) => {
            const mx = e.clientX / window.innerWidth;
            const my = e.clientY / window.innerHeight;
            document.querySelectorAll('.orb').forEach((orb, i) => {
                const speed = (i + 1) * 20;
                orb.style.transform = `translate(${(mx - 0.5) * speed}px, ${(my - 0.5) * speed}px)`;
            });
        });
    </script>

</body>

</html><?php /**PATH D:\laragon\www\kantin-digital\resources\views/kontak.blade.php ENDPATH**/ ?>