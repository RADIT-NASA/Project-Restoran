<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Menu - The Grand Maison Royale</title>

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
            padding-bottom: 0;
        }

        /* ===== BACKGROUND LAYERS ===== */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('/img/menu2.jpg');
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

        /* ===== CATEGORY STYLING ===== */
        .category-section {
            margin-bottom: 4rem;
        }

        .category-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid rgba(212,175,55,0.25);
            padding-bottom: 0.75rem;
        }

        .category-icon-wrapper {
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

        .category-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            color: var(--gold);
            margin: 0;
        }

        .category-decoration {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, rgba(212,175,55,0.3), transparent);
        }

        /* ===== MENU CARDS ===== */
        .grid-container {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 2rem;
        }

        @media (min-width: 640px) {
            .grid-container { grid-template-columns: repeat(2, 1fr); }
        }
        @media (min-width: 1024px) {
            .grid-container { grid-template-columns: repeat(3, 1fr); }
        }
        @media (min-width: 1280px) {
            .grid-container { grid-template-columns: repeat(4, 1fr); }
        }

        .menu-card {
            background: rgba(17, 19, 22, 0.8);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(212,175,55,0.2);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            position: relative;
            transform: translateY(0);
        }

        .menu-card:hover {
            transform: translateY(-10px);
            border-color: rgba(212,175,55,0.6);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7), 0 0 30px rgba(212,175,55,0.2);
        }

        .menu-card.out-of-stock {
            opacity: 0.7;
            filter: grayscale(0.5);
        }

        .menu-card.out-of-stock:hover {
            transform: translateY(-5px);
            border-color: rgba(128,128,128,0.5);
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
        }

        .image-wrapper {
            position: relative;
            overflow: hidden;
            aspect-ratio: 4/3;
        }

        .menu-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease, filter 0.4s ease;
        }

        .menu-card:hover img {
            transform: scale(1.1);
        }

        .menu-card.out-of-stock img {
            filter: grayscale(100%) blur(1px);
        }

        .badge-habis {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: linear-gradient(135deg, #8B0000, #4A0404);
            color: white;
            padding: 0.6rem 2rem;
            border-radius: 40px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 2px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.7);
            border: 1px solid rgba(212,175,55,0.3);
            z-index: 5;
            white-space: nowrap;
        }

        .btn-detail {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(212, 175, 55, 0.9);
            color: black;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            z-index: 10;
            backdrop-filter: blur(2px);
        }

        .btn-detail:hover {
            background: var(--gold-soft);
            transform: scale(1.15) rotate(5deg);
            box-shadow: 0 6px 25px rgba(212, 175, 55, 0.7);
            border-color: white;
        }

        .menu-info {
            padding: 1.5rem;
            text-align: center;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        }

        .menu-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 0.75rem;
            text-shadow: 0 2px 5px rgba(0,0,0,0.5);
        }

        .menu-card.out-of-stock .menu-name {
            color: #aaa;
        }

        .menu-price {
            color: var(--text);
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 5px rgba(0,0,0,0.5);
        }

        .menu-price::before {
            content: 'Rp';
            font-size: 0.9rem;
            font-weight: 400;
            margin-right: 5px;
            color: var(--gold);
        }

        .menu-card.out-of-stock .menu-price {
            color: #777;
        }

        .menu-card.out-of-stock .menu-price::before {
            color: #777;
        }

        .btn-order {
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: #050505;
            font-weight: 700;
            padding: 0.9rem 1.5rem;
            border-radius: 40px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 0.95rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);
            position: relative;
            overflow: hidden;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-order::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-order:hover::before {
            left: 100%;
        }

        .btn-order:hover {
            background: var(--gold-soft);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.6);
        }

        .btn-order:disabled {
            background: #333;
            color: #777;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-order:disabled::before {
            display: none;
        }

        /* ===== FLOATING CART ===== */
        .floating-cart {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-soft) 100%);
            color: black;
            width: 75px;
            height: 75px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            cursor: pointer;
            box-shadow: 0 8px 30px rgba(212, 175, 55, 0.5);
            transition: all 0.4s ease;
            z-index: 100;
            text-decoration: none;
            border: 3px solid rgba(10,11,14,0.8);
            animation: cartPulse 2s ease-in-out infinite;
        }

        @keyframes cartPulse {
            0%,100% { box-shadow: 0 8px 30px rgba(212,175,55,0.5); }
            50% { box-shadow: 0 12px 40px rgba(212,175,55,0.8); transform: scale(1.05); }
        }

        .floating-cart:hover {
            background: var(--gold-soft);
            transform: scale(1.15) rotate(5deg);
            box-shadow: 0 15px 45px rgba(212, 175, 55, 0.8);
            animation: none;
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: linear-gradient(135deg, #8B0000, #4A0404);
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            font-weight: 700;
            border: 3px solid var(--bg);
            box-shadow: 0 4px 15px rgba(139,0,0,0.5);
        }

        /* ===== MODAL ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 999;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(8px);
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: rgba(17, 19, 22, 0.98);
            border: 2px solid var(--gold);
            border-radius: 24px;
            max-width: 600px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.9);
            animation: modalSlideIn 0.4s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: black;
            padding: 1.5rem 2rem;
            border-radius: 22px 22px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
        }

        .modal-close {
            background: transparent;
            border: none;
            color: black;
            font-size: 2.2rem;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(0, 0, 0, 0.2);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-image {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            border: 3px solid var(--gold);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .modal-price {
            color: var(--gold);
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
            text-align: center;
        }

        .modal-description {
            color: var(--text);
            line-height: 1.8;
            font-size: 1rem;
            white-space: pre-wrap;
            padding: 1rem;
            background: rgba(0,0,0,0.3);
            border-radius: 12px;
            border-left: 3px solid var(--gold);
        }

        .no-description {
            color: var(--muted);
            font-style: italic;
            text-align: center;
            padding: 2rem;
        }

        /* ===== TOAST ===== */
        .toast {
            position: fixed;
            bottom: 120px;
            right: 30px;
            background: linear-gradient(135deg, #b8932a, var(--gold));
            color: black;
            padding: 1.25rem 2rem;
            border-radius: 50px;
            box-shadow: 0 8px 30px rgba(212, 175, 55, 0.5);
            z-index: 99;
            font-weight: 600;
            font-size: 1rem;
            opacity: 0;
            transform: translateX(400px);
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border: 2px solid rgba(255,255,255,0.3);
        }

        .toast.show {
            opacity: 1;
            transform: translateX(0);
        }

        .toast.error {
            background: linear-gradient(135deg, #8B0000, #4A0404);
            color: white;
            border-color: #8B0000;
        }

        .toast.warning {
            background: linear-gradient(135deg, #B8860B, #8B6914);
            color: white;
            border-color: #B8860B;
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
            margin-top: 3rem;
            letter-spacing: 0.05em;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            header { padding: 1rem; }
            .nav-link { padding: 0.6rem 1.2rem; font-size: 0.8rem; }
            .category-icon-wrapper { width: 40px; height: 40px; font-size: 1.2rem; }
            .category-title { font-size: 1.5rem; }
            .floating-cart { width: 60px; height: 60px; font-size: 1.5rem; bottom: 20px; right: 20px; }
            .cart-badge { width: 28px; height: 28px; font-size: 0.8rem; }
            .toast { bottom: 100px; right: 20px; left: 20px; padding: 1rem 1.5rem; }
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
                <a href="/menu" class="nav-link active">Menu</a>
                <a href="/tentang" class="nav-link">Tentang</a>
                <a href="/kontak" class="nav-link">Kontak</a>
                <a href="/pesanan" class="nav-link">Pesanan</a>
            </nav>
        </div>
    </header>

    <!-- Page Title -->
    <div class="page-title-wrapper">
        <div class="gold-bar"></div>
        <h1 class="page-title">Menu Kami</h1>
        <p class="page-subtitle">✦ Culinary Excellence ✦</p>
    </div>

    <!-- Main Content -->
    <section class="px-6 pb-16">
        <div class="container mx-auto max-w-7xl">
            <?php
                // Kelompokkan menu berdasarkan kategori
                $menuByCategory = $menus->groupBy('kategori');
                
                // Definisi kategori dengan icon
                $categories = [
                    'Daging' => 'fa-drumstick-bite',
                    'Chinese Food' => 'fa-dragon',
                    'Indonesian Food' => 'fa-leaf'
                ];
            ?>

            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryName => $icon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php if($menuByCategory->has($categoryName) && $menuByCategory[$categoryName]->count() > 0): ?>
                    <!-- Category Section -->
                    <div class="category-section">
                        <div class="category-header">
                            <div class="category-icon-wrapper">
                                <i class="fas <?php echo e($icon); ?>"></i>
                            </div>
                            <h2 class="category-title"><?php echo e($categoryName); ?></h2>
                            <div class="category-decoration"></div>
                        </div>
                        
                        <div class="grid-container">
                            <?php $__currentLoopData = $menuByCategory[$categoryName]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <!-- Menu Card -->
                                <div class="menu-card <?php echo e(!$menu->stok_tersedia ? 'out-of-stock' : ''); ?>">
                                    <div class="image-wrapper">
                                        <?php if($menu->gambar): ?>
                                            <img src="<?php echo e(asset('images/menu/'.$menu->gambar)); ?>" alt="<?php echo e($menu->nama); ?>">
                                        <?php else: ?>
                                            <img src="/img/default.jpg" alt="<?php echo e($menu->nama); ?>">
                                        <?php endif; ?>
                                        
                                        <?php if(!$menu->stok_tersedia): ?>
                                            <div class="badge-habis">HABIS</div>
                                        <?php endif; ?>
                                        
                                        <?php if($menu->deskripsi): ?>
                                            <button class="btn-detail" data-menu-id="<?php echo e($menu->id_menu); ?>" title="Lihat Detail">
                                                <i class="fas fa-info"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                    <div class="menu-info">
                                        <h3 class="menu-name"><?php echo e($menu->nama); ?></h3>
                                        <p class="menu-price"><?php echo e(number_format($menu->harga, 0, ',', '.')); ?></p>
                                        
                                        <?php if(auth()->guard()->guest()): ?>
                                            
                                            <a href="<?php echo e(route('register')); ?>" class="btn-order" style="text-decoration: none; display: inline-block; text-align: center; width: 100%;">
                                                <i class="fas fa-shopping-cart" style="margin-right: 8px;"></i>
                                                Pesan Sekarang
                                            </a>
                                        <?php else: ?>
                                            
                                            <button 
                                                class="btn-order" 
                                                data-id="<?php echo e($menu->id_menu); ?>" 
                                                data-nama="<?php echo e($menu->nama); ?>" 
                                                data-harga="<?php echo e($menu->harga); ?>"
                                                data-stok="<?php echo e($menu->stok_tersedia ? '1' : '0'); ?>"
                                                onclick="addToCart(this.dataset.id, this.dataset.nama, this.dataset.harga, this.dataset.stok)"
                                                <?php echo e(!$menu->stok_tersedia ? 'disabled' : ''); ?>>
                                                <i class="fas fa-shopping-cart" style="margin-right: 8px;"></i>
                                                <?php echo e($menu->stok_tersedia ? 'Pesan Sekarang' : 'Stok Habis'); ?>

                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-16">
                    <i class="fas fa-utensils" style="font-size: 4rem; color: rgba(212,175,55,0.3); margin-bottom: 1rem;"></i>
                    <p class="text-xl text-gray-500">Belum ada menu tersedia</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Floating Cart -->
    <a href="/pesanan" class="floating-cart" id="cartButton">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-badge" id="cartBadge">0</span>
    </a>

    <!-- Modal Detail -->
    <div class="modal-overlay" id="modalDetail" onclick="closeModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3 id="modalTitle">Detail Menu</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <img id="modalImage" class="modal-image" src="" alt="Menu">
                <div class="modal-price" id="modalPrice">Rp 0</div>
                <div class="modal-description" id="modalDescription"></div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast"></div>

    <!-- Footer -->
    <footer>
        &copy; 2026 The Grand Maison Royale. All Rights Reserved.
    </footer>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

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

        // Data menu untuk modal (dikirim dari Laravel)
        const menuData = <?php echo json_encode($menus); ?>;

        // Fungsi show modal detail
        function showDetail(menuId) {
            const menu = menuData.find(m => m.id_menu === menuId);
            if (!menu) return;

            document.getElementById('modalTitle').textContent = menu.nama;
            document.getElementById('modalImage').src = menu.gambar ? '/images/menu/' + menu.gambar : '/img/default.jpg';
            document.getElementById('modalPrice').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(menu.harga);
            
            const descElement = document.getElementById('modalDescription');
            if (menu.deskripsi && menu.deskripsi.trim() !== '') {
                descElement.innerHTML = menu.deskripsi.replace(/\n/g, '<br>');
            } else {
                descElement.innerHTML = '<div class="no-description">Belum ada deskripsi untuk menu ini</div>';
            }

            document.getElementById('modalDetail').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Fungsi close modal
        function closeModal(event) {
            if (!event || event.target.id === 'modalDetail') {
                document.getElementById('modalDetail').classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        }

        // Close modal dengan ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Add to cart function (hanya untuk user login)
        async function addToCart(menuId, name, price, stok) {
            if (stok === '0') {
                showToast('Menu "' + name + '" sudah habis!', 'warning');
                return;
            }

            const buttons = document.querySelectorAll('.btn-order');
            buttons.forEach(btn => btn.disabled = true);

            try {
                const response = await fetch('/pesanan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        menu_id: menuId,
                        jumlah: 1
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Gagal menambahkan pesanan');
                }

                showToast(data.message);
                updateCartBadge();

            } catch (error) {
                console.error('Error:', error);
                showToast(error.message, 'error');
            } finally {
                buttons.forEach(btn => {
                    if (btn.dataset.stok === '1') {
                        btn.disabled = false;
                    }
                });
            }
        }

        // Update cart badge
        async function updateCartBadge() {
            try {
                const response = await fetch('/pesanan', {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal memuat data pesanan');
                }

                const data = await response.json();
                const totalItems = data.pesanan.reduce((sum, item) => sum + item.jumlah, 0);
                const badge = document.getElementById('cartBadge');

                badge.textContent = totalItems;
                badge.style.display = totalItems === 0 ? 'none' : 'flex';

            } catch (error) {
                console.error('Error updating badge:', error);
            }
        }

        // Show toast
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.remove('error', 'warning');
            
            if (type === 'error') {
                toast.classList.add('error');
            } else if (type === 'warning') {
                toast.classList.add('warning');
            }
            
            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
            }, 2500);
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCartBadge();
            
            document.querySelectorAll('.btn-detail').forEach(button => {
                button.addEventListener('click', function() {
                    const menuId = parseInt(this.getAttribute('data-menu-id'));
                    showDetail(menuId);
                });
            });
        });
    </script>

</body>

</html><?php /**PATH D:\laragon\www\kantin-digital\resources\views/menu/pembeli.blade.php ENDPATH**/ ?>