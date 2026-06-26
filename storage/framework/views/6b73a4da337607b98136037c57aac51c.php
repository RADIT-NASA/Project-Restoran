<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Tentang Kami - The Grand Maison Royale</title>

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
            background-image: url('img/tentang.jpg');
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
        .content-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 1.5rem 4rem;
            position: relative;
            z-index: 10;
        }

        .about-card {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 30px;
            padding: 3rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7);
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .about-text {
            color: var(--muted);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 2rem;
            text-align: justify;
        }

        .about-text strong {
            color: var(--gold);
            font-weight: 600;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 2.5rem 0;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(212,175,55,0.5), transparent);
        }

        .divider-icon {
            color: var(--gold);
            font-size: 1.2rem;
            opacity: 0.8;
        }

        .vision-mission {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.5rem;
            margin-top: 2rem;
        }

        @media (min-width: 768px) {
            .vision-mission {
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
            }
        }

        .vm-card {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(212,175,55,0.2);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .vm-card:hover {
            transform: translateY(-8px);
            border-color: rgba(212,175,55,0.5);
            box-shadow: 0 15px 35px rgba(0,0,0,0.5), 0 0 30px rgba(212,175,55,0.15);
        }

        .vm-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--gold), var(--gold-soft), var(--gold), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .vm-card:hover::before {
            transform: translateX(100%);
        }

        .vm-icon {
            width: 60px;
            height: 60px;
            background: rgba(212,175,55,0.1);
            border: 1px solid rgba(212,175,55,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            color: var(--gold);
        }

        .vm-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 1.5rem;
            border-bottom: 1px solid rgba(212,175,55,0.3);
            padding-bottom: 0.75rem;
        }

        .vm-list {
            list-style: none;
            padding: 0;
        }

        .vm-list li {
            position: relative;
            padding-left: 2rem;
            margin-bottom: 1rem;
            color: var(--muted);
            line-height: 1.6;
        }

        .vm-list li::before {
            content: '✦';
            position: absolute;
            left: 0;
            color: var(--gold);
            font-size: 1.1rem;
        }

        .quote-section {
            margin-top: 3rem;
            text-align: center;
            padding: 2rem;
            background: rgba(212,175,55,0.05);
            border-radius: 20px;
            border: 1px dashed rgba(212,175,55,0.3);
        }

        .quote-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-style: italic;
            color: var(--gold-soft);
            margin-bottom: 0.5rem;
        }

        .quote-author {
            color: var(--muted);
            font-size: 0.9rem;
            letter-spacing: 0.1em;
        }

        /* ===== FOOTER ===== */
        footer {
            position: relative;
            width: 100%;
            background: rgba(10,11,14,0.9);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(212,175,55,0.25);
            padding: 1.5rem;
            text-align: center;
            color: rgba(200,200,200,0.5);
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            margin-top: 2rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            header { padding: 1rem; }
            .nav-link { padding: 0.6rem 1.2rem; font-size: 0.8rem; }
            .about-card { padding: 1.5rem; }
            .vm-card { padding: 1.5rem; }
            .vm-title { font-size: 1.5rem; }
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
                <a href="/tentang" class="nav-link active">Tentang</a>
                <a href="/kontak" class="nav-link">Kontak</a>
                <a href="/pesanan" class="nav-link">Pesanan</a>
            </nav>
        </div>
    </header>

    <!-- Page Title -->
    <div class="page-title-wrapper">
        <div class="gold-bar"></div>
        <h1 class="page-title">Tentang Kami</h1>
        <p class="page-subtitle">✦ L'art de vivre à la française ✦</p>
    </div>

    <!-- Main Content -->
    <div class="content-container">
        <div class="about-card">
            <!-- Deskripsi -->
            <p class="about-text">
                <strong>The Grand Maison Royale</strong> adalah platform pemesanan makanan berbasis digital yang hadir untuk memudahkan pengguna dalam melihat menu, melakukan pemesanan, dan menyelesaikan pembayaran hanya dalam beberapa klik. Dirancang untuk lingkungan sekolah, kampus, kantor, dan umum, kami menghadirkan pengalaman baru dalam dunia pelayanan kantin yang lebih praktis dan modern.
            </p>

            <p class="about-text">
                Kami percaya bahwa proses membeli makanan seharusnya cepat, praktis, dan menyenangkan. Dengan desain antarmuka yang sederhana dan fitur yang lengkap, The Grand Maison Royale hadir sebagai mitra terpercaya dalam meningkatkan efisiensi layanan kantin.
            </p>

            <!-- Divider -->
            <div class="divider">
                <div class="divider-line"></div>
                <i class="fas fa-crown divider-icon"></i>
                <div class="divider-line"></div>
            </div>

            <!-- Visi & Misi Grid -->
            <div class="vision-mission">
                <!-- Visi Card -->
                <div class="vm-card">
                    <div class="vm-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h2 class="vm-title">Visi</h2>
                    <p class="about-text" style="margin-bottom: 0;">
                        Menjadi platform pemesanan makanan digital terdepan di Indonesia yang memberikan kemudahan, kecepatan, dan kenyamanan bagi pengguna serta mendukung transformasi digital di lingkungan kantin.
                    </p>
                </div>

                <!-- Misi Card -->
                <div class="vm-card">
                    <div class="vm-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h2 class="vm-title">Misi</h2>
                    <ul class="vm-list">
                        <li>Menyederhanakan proses pemesanan makanan dengan sistem digital yang cepat, efisien, dan mudah digunakan.</li>
                        <li>Meningkatkan pengalaman pengguna melalui tampilan antarmuka yang modern dan ramah pengguna.</li>
                        <li>Memberdayakan pelaku usaha kantin lokal agar mampu beradaptasi dengan perkembangan teknologi.</li>
                        <li>Mengurangi antrean dan waktu tunggu di kantin melalui sistem pre-order dan notifikasi pesanan.</li>
                        <li>Mendukung lingkungan digital yang aman, transparan, dan terpercaya bagi seluruh pengguna.</li>
                    </ul>
                </div>
            </div>

            <!-- Quote -->
            <div class="quote-section">
                <p class="quote-text">"La cuisine est l'art de transformer des produits en émotions"</p>
                <p class="quote-author">— Masakan adalah seni mengubah produk menjadi emosi</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2026 The Grand Maison Royale. All Rights Reserved.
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

</html><?php /**PATH D:\laragon\www\kantin-digital\resources\views/tentang.blade.php ENDPATH**/ ?>