<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Beranda - The Grand Maison Royale</title>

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
            overflow-x: hidden;
        }

        /* ===== BACKGROUND LAYERS ===== */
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
            z-index: -2;
            pointer-events: none;
        }

        @keyframes ringRotate { to { transform: translate(-50%,-50%) rotate(360deg); } }

        .bg-grid {
            position: fixed;
            inset: 0;
            z-index: -2;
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
            z-index: -2;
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

        .floating-particles {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            overflow: hidden;
        }
        .particle {
            position: absolute;
            background: radial-gradient(circle, var(--gold-soft), transparent);
            border-radius: 50%;
            animation: floatUp linear infinite;
            opacity: 0;
        }
        @keyframes floatUp {
            0%   { transform: translateY(0) scale(1); opacity: 0; }
            10%  { opacity: 0.4; }
            90%  { opacity: 0.1; }
            100% { transform: translateY(-120vh) scale(0.3); opacity: 0; }
        }

        .vignette {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background: radial-gradient(ellipse at center, transparent 30%, rgba(0,0,0,0.7) 100%);
        }

        /* ===== HEADER & NAVBAR ===== */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 1.5rem 2.5rem;
            background: linear-gradient(to bottom, rgba(10,11,14,0.85), transparent);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(212,175,55,0.2);
            transition: all 0.3s ease;
        }

        header.scrolled {
            padding: 0.8rem 2.5rem;
            background: rgba(10,11,14,0.95);
            backdrop-filter: blur(15px);
            box-shadow: 0 5px 30px rgba(0,0,0,0.3);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .nav-links {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .nav-link {
            position: relative;
            padding: 0.6rem 1.2rem;
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            border: 1px solid transparent;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: var(--gold);
        }

        .nav-link:hover::before {
            width: 30px;
        }

        .btn-logout {
            padding: 0.6rem 1.5rem;
            background: transparent;
            color: var(--text);
            border: 1px solid rgba(212,175,55,0.4);
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Montserrat', sans-serif;
            margin-left: 0.5rem;
        }

        .btn-logout:hover {
            background: rgba(212,175,55,0.1);
            border-color: var(--gold);
            color: var(--gold);
            box-shadow: 0 0 15px rgba(212,175,55,0.3);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo img {
            height: 55px;
            width: auto;
            filter: drop-shadow(0 4px 15px rgba(212,175,55,0.5));
            transition: all 0.3s ease;
        }

        .logo:hover img {
            filter: drop-shadow(0 6px 20px rgba(212,175,55,0.8));
            transform: scale(1.02);
        }

        .logo h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--gold), var(--gold-soft));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 0.03em;
            margin: 0;
        }

        /* ===== HERO SECTION ===== */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            overflow: hidden;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0.7) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            padding: 0 1.5rem;
            max-width: 1000px;
            margin-top: 60px;
            animation: fadeInUp 1.2s cubic-bezier(0.16,1,0.3,1) both;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .gold-bar {
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--gold), var(--gold-soft), var(--gold), transparent);
            margin: 0 auto 1.5rem;
            border-radius: 3px;
            animation: barGlow 3s ease-in-out infinite;
        }

        @keyframes barGlow {
            0%,100% { opacity: 0.7; width: 100px; }
            50% { opacity: 1; width: 150px; }
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3rem, 8vw, 5.5rem);
            font-weight: 700;
            background: linear-gradient(135deg, var(--gold), var(--gold-soft), #ffffff, var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 300% 300%;
            animation: gradientShift 8s ease infinite;
            text-shadow: 0 0 30px rgba(212,175,55,0.3);
            margin-bottom: 1rem;
            line-height: 1.1;
            letter-spacing: 0.02em;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .hero-subtitle {
            color: var(--muted);
            font-size: clamp(1rem, 2vw, 1.3rem);
            max-width: 700px;
            margin: 0 auto 2.5rem;
            line-height: 1.8;
            font-weight: 300;
            letter-spacing: 0.02em;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
            position: relative;
            padding: 0 1rem;
        }

        .hero-subtitle::before,
        .hero-subtitle::after {
            content: '✦';
            color: var(--gold);
            font-size: 1rem;
            margin: 0 1rem;
            opacity: 0.6;
            display: inline-block;
            animation: sparkle 3s ease-in-out infinite;
        }

        .hero-subtitle::before { animation-delay: 0s; }
        .hero-subtitle::after { animation-delay: 1.5s; }

        @keyframes sparkle {
            0%,100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.2); }
        }

        .cta-button {
            display: inline-block;
            padding: 1.2rem 3rem;
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft), var(--gold));
            background-size: 300% 300%;
            color: #050505;
            border: none;
            border-radius: 50px;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            animation: gradientShift 4s ease infinite;
            box-shadow: 0 6px 30px rgba(212,175,55,0.4);
            position: relative;
            overflow: hidden;
            transition: all 0.35s ease;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .cta-button:hover::before {
            left: 100%;
        }

        .cta-button:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 40px rgba(212,175,55,0.6);
        }

        .cta-button:active {
            transform: translateY(-1px);
        }

        /* ===== DECORATIVE ELEMENTS ===== */
        .floating-crown {
            position: absolute;
            top: 15%;
            right: 5%;
            font-size: 2.5rem;
            color: rgba(212,175,55,0.15);
            animation: floatCrown 8s ease-in-out infinite;
            z-index: 5;
            pointer-events: none;
        }

        @keyframes floatCrown {
            0%,100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        .floating-utensils {
            position: absolute;
            bottom: 15%;
            left: 5%;
            font-size: 2rem;
            color: rgba(212,175,55,0.15);
            animation: floatUtensils 10s ease-in-out infinite;
            z-index: 5;
            pointer-events: none;
        }

        @keyframes floatUtensils {
            0%,100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(-5deg); }
        }

        /* ===== FOOTER ===== */
        .page-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1rem;
            text-align: center;
            font-size: 0.7rem;
            color: rgba(200,200,200,0.25);
            background: linear-gradient(to top, rgba(10,11,14,0.9), transparent);
            z-index: 50;
            letter-spacing: 0.05em;
            pointer-events: none;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            header { padding: 1rem 1.5rem; }
            .navbar { flex-direction: column; gap: 1rem; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
            .logo h1 { font-size: 1.4rem; }
        }

        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-subtitle { font-size: 1rem; }
            .hero-subtitle::before,
            .hero-subtitle::after { display: none; }
            .floating-crown, .floating-utensils { display: none; }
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
    <div class="floating-particles" id="particles"></div>
    <div class="vignette"></div>

    <!-- Decorative Floating Elements -->
    <div class="floating-crown"><i class="fas fa-crown"></i></div>
    <div class="floating-utensils"><i class="fas fa-utensils"></i></div>

    <!-- Header -->
    <header id="header">
        <div class="navbar">
            <nav class="nav-links">
                <a href="/" class="nav-link">Beranda</a>
                <a href="/menu" class="nav-link">Menu</a>
                <a href="/tentang" class="nav-link">Tentang</a>
                <a href="/kontak" class="nav-link">Kontak</a>
                
                <?php if(auth()->guard()->check()): ?>
                <form action="<?php echo e(route('logout')); ?>" method="POST" style="margin: 0; display: inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt" style="margin-right: 6px;"></i> Logout</button>
                </form>
                <?php endif; ?>
            </nav>

            <div class="logo">
                <img src="/img/maison.png" alt="The Grand Maison Royale" />
                <h1>The Grand Maison Royale</h1>
            </div>
        </div>
    </header>

    <!-- Hero Section with Dynamic Background -->
    <?php
        $bgImage = asset('images/backgrounds/' . $backgroundImage);
    ?>

    <section class="hero" style="background-image: url('<?php echo e($bgImage); ?>');">
        <div class="hero-overlay"></div>

        <div class="hero-content">
            <div class="gold-bar"></div>
            <h2 class="hero-title">The Grand Maison Royale</h2>
            <p class="hero-subtitle">
                Selamat datang di The Grand Maison Royale. Setiap hidangan adalah karya seni. Setiap rasa adalah perjalanan menuju kemewahan.
            </p>
            <a href="/menu" class="cta-button">Pesan Sekarang</a>
        </div>
    </section>

    <div class="page-footer">
        &copy; 2026 The Grand Maison Royale. All Rights Reserved.
    </div>

    <script>
        // Generate Stars
        const starsContainer = document.getElementById('stars');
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

        // Generate Floating Particles
        const particlesContainer = document.getElementById('particles');
        for (let i = 0; i < 40; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            const size = Math.random() * 4 + 1;
            particle.style.cssText = `
                width: ${size}px;
                height: ${size}px;
                left: ${Math.random() * 100}%;
                bottom: -20px;
                animation-duration: ${Math.random() * 18 + 10}s;
                animation-delay: ${Math.random() * 15}s;
            `;
            particlesContainer.appendChild(particle);
        }

        // Header scroll effect
        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Parallax effect for orbs
        document.addEventListener('mousemove', (e) => {
            const mx = e.clientX / window.innerWidth;
            const my = e.clientY / window.innerHeight;
            document.querySelectorAll('.orb').forEach((orb, i) => {
                const speed = (i + 1) * 20;
                orb.style.transform = `translate(${(mx - 0.5) * speed}px, ${(my - 0.5) * speed}px)`;
            });
        });

        // Active link highlighting (optional)
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.style.color = 'var(--gold)';
                link.style.borderBottom = '2px solid var(--gold)';
            }
        });
    </script>

</body>

</html><?php /**PATH D:\laragon\www\kantin-digital\resources\views/beranda.blade.php ENDPATH**/ ?>