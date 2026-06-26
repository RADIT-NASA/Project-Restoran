<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Admin Dashboard - The Grand Maison Royale</title>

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
            background: radial-gradient(circle at 30% 50%, rgba(212,175,55,0.05) 0%, transparent 50%),
                        radial-gradient(circle at 70% 80%, rgba(212,175,55,0.05) 0%, transparent 50%);
            z-index: -2;
        }

        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(10,11,14,0.98), rgba(17,19,22,0.98));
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

        /* ===== NAVBAR ===== */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 1.2rem 2rem;
            background: rgba(10,11,14,0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(212,175,55,0.25);
            box-shadow: 0 5px 30px rgba(0,0,0,0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .navbar-brand i {
            font-size: 2rem;
            color: var(--gold);
            filter: drop-shadow(0 0 10px rgba(212,175,55,0.5));
        }

        .navbar-brand h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--gold), var(--gold-soft));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .user-name {
            color: var(--text);
            font-weight: 600;
            font-size: 1rem;
            background: rgba(212,175,55,0.1);
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            border: 1px solid rgba(212,175,55,0.3);
        }

        .logout-btn {
            background: linear-gradient(135deg, #8B0000, #4A0404);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 40px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            letter-spacing: 0.05em;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(139,0,0,0.4);
        }

        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(139,0,0,0.6);
        }

        /* ===== MAIN CONTAINER ===== */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            position: relative;
            z-index: 10;
        }

        /* ===== PAGE TITLE ===== */
        .page-title-wrapper {
            text-align: center;
            margin-bottom: 2.5rem;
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
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--gold), var(--gold-soft), #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 1rem;
            font-style: italic;
        }

        /* ===== WELCOME CARD ===== */
        .welcome-card {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 40px;
            padding: 3rem;
            margin-bottom: 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7);
            animation: fadeInUp 0.8s ease-out;
        }

        .welcome-card::before {
            content: '👑';
            position: absolute;
            top: -30px;
            right: -30px;
            font-size: 12rem;
            opacity: 0.08;
            transform: rotate(15deg);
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

        .welcome-card h2 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--gold);
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }

        .welcome-card p {
            color: var(--muted);
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        .role-badge {
            display: inline-block;
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: black;
            padding: 0.6rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.1em;
            box-shadow: 0 4px 15px rgba(212,175,55,0.4);
        }

        /* ===== STATS GRID ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.8rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 30px;
            padding: 2rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            transition: all 0.4s ease;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            border-color: rgba(212,175,55,0.6);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7), 0 0 30px rgba(212,175,55,0.2);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            background: rgba(212,175,55,0.1);
            border: 2px solid rgba(212,175,55,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--gold);
        }

        .stat-info h3 {
            color: var(--muted);
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .stat-info .stat-value {
            color: var(--gold);
            font-size: 2rem;
            font-weight: 700;
            font-family: 'Cormorant Garamond', serif;
            text-shadow: 0 2px 10px rgba(212,175,55,0.3);
        }

        /* ===== INFO CARD ===== */
        .info-card {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 30px;
            padding: 2rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
        }

        .info-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid rgba(212,175,55,0.3);
            padding-bottom: 1rem;
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background: rgba(212,175,55,0.1);
            border: 1px solid rgba(212,175,55,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: var(--gold);
        }

        .info-header h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gold);
            margin: 0;
        }

        .info-table {
            width: 100%;
        }

        .info-table tr {
            border-bottom: 1px solid rgba(212,175,55,0.1);
            transition: all 0.3s ease;
        }

        .info-table tr:last-child {
            border-bottom: none;
        }

        .info-table td {
            padding: 1.2rem 0;
        }

        .info-table td:first-child {
            font-weight: 600;
            color: var(--muted);
            width: 200px;
        }

        .info-table td:last-child {
            color: var(--text);
            font-weight: 500;
        }

        .status-badge {
            display: inline-block;
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* ===== MENU GRID ===== */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.8rem;
            margin-top: 1rem;
        }

        .menu-card {
            background: rgba(17, 19, 22, 0.5);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(212,175,55,0.2);
            border-radius: 25px;
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all 0.4s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
            position: relative;
            overflow: hidden;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 30%, rgba(212,175,55,0.1), transparent);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            border-color: var(--gold);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6), 0 0 30px rgba(212,175,55,0.2);
        }

        .menu-card:hover::before {
            opacity: 1;
        }

        .menu-icon {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            display: block;
            color: var(--gold);
            transition: all 0.4s ease;
        }

        .menu-card:hover .menu-icon {
            transform: scale(1.15) rotate(5deg);
        }

        .menu-card h4 {
            color: var(--gold);
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
            font-family: 'Cormorant Garamond', serif;
        }

        .menu-card p {
            color: var(--muted);
            font-size: 0.85rem;
            margin: 0;
        }

        .menu-card.active {
            background: rgba(212,175,55,0.1);
            border-color: var(--gold);
            box-shadow: 0 0 30px rgba(212,175,55,0.2);
        }

        /* ===== FOOTER ===== */
        footer {
            text-align: center;
            padding: 2rem;
            color: rgba(200,200,200,0.5);
            border-top: 1px solid rgba(212,175,55,0.2);
            margin-top: 3rem;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(5px);
            font-size: 0.85rem;
            letter-spacing: 0.05em;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .navbar-brand h1 {
                font-size: 1.5rem;
            }

            .welcome-card h2 {
                font-size: 2rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .info-table td:first-child {
                width: 120px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }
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

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-crown"></i>
            <h1>Admin Panel</h1>
        </div>
        <div class="navbar-user">
            <span class="user-name">
                <i class="fas fa-user-circle" style="margin-right: 8px;"></i>
                <?php echo e(Auth::user()->name); ?>

            </span>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="container">
        <!-- Page Title -->
        <div class="page-title-wrapper">
            <div class="gold-bar"></div>
            <h1 class="page-title">Dashboard Administrasi</h1>
            <p class="page-subtitle">✦ Kelola The Grand Maison Royale ✦</p>
        </div>

        <!-- Welcome Card -->
        <div class="welcome-card">
            <h2>Selamat Datang, Administrator! 👑</h2>
            <p>Panel kontrol untuk mengelola The Grand Maison Royale</p>
            <span class="role-badge">
                <i class="fas fa-shield-alt" style="margin-right: 8px;"></i>
                ROLE: <?php echo e(strtoupper(Auth::user()->role)); ?>

            </span>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Menu</h3>
                    <div class="stat-value"><?php echo e(\App\Models\Menu::count()); ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-info">
                    <h3>Pendapatan Hari Ini</h3>
                    <div class="stat-value">Rp <?php echo e(number_format(\App\Models\Transaksi::whereDate('created_at', today())->where('status', 'selesai')->sum('total_harga'), 0, ',', '.')); ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-info">
                    <h3>Pesanan Hari Ini</h3>
                    <div class="stat-value"><?php echo e(\App\Models\Transaksi::whereDate('created_at', today())->where('status', 'selesai')->count()); ?></div>
                </div>
            </div>
        </div>

        <!-- Info Card -->
        <div class="info-card">
            <div class="info-header">
                <div class="info-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3>Informasi Akun</h3>
            </div>
            <table class="info-table">
                <tr>
                    <td>Nama Lengkap</td>
                    <td><strong style="color: var(--gold); font-size: 1.1rem;"><?php echo e(Auth::user()->name); ?></strong></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td><?php echo e(Auth::user()->username); ?></td>
                </tr>
                <tr>
                    <td>Role</td>
                    <td><strong style="color: var(--gold);"><?php echo e(strtoupper(Auth::user()->role)); ?></strong></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td><span class="status-badge"><i class="fas fa-check-circle" style="margin-right: 5px;"></i> Aktif</span></td>
                </tr>
            </table>
        </div>

        <!-- Menu Grid -->
        <div class="info-card">
            <div class="info-header">
                <div class="info-icon">
                    <i class="fas fa-th-large"></i>
                </div>
                <h3>Menu Administrasi</h3>
            </div>
            <div class="menu-grid">
                <a href="<?php echo e(route('admin.menu.index')); ?>" class="menu-card active">
                    <span class="menu-icon">🍽️</span>
                    <h4>Kelola Menu</h4>
                    <p>Atur menu makanan & minuman</p>
                </a>

                <a href="<?php echo e(route('admin.laporan.index')); ?>" class="menu-card">
                    <span class="menu-icon">📊</span>
                    <h4>Laporan Penjualan</h4>
                    <p>Lihat laporan & statistik</p>
                </a>

                <a href="<?php echo e(route('admin.history.index')); ?>" class="menu-card">
                    <span class="menu-icon">📜</span>
                    <h4>History Pesanan</h4>
                    <p>Riwayat transaksi pelanggan</p>
                </a>

                <a href="<?php echo e(route('admin.profile.index')); ?>" class="menu-card">
                    <span class="menu-icon">⚙️</span>
                    <h4>Pengaturan</h4>
                    <p>Atur profil & preferensi</p>
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 The Grand Maison Royale. All Rights Reserved.</p>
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

</html><?php /**PATH D:\laragon\www\kantin-digital\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>