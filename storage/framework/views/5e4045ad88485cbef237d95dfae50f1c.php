<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Laporan Penjualan - The Grand Maison Royale</title>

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

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .pdf-btn {
            background: linear-gradient(135deg, #8B0000, #4A0404);
            color: white;
            border: none;
            padding: 0.8rem 1.8rem;
            border-radius: 40px;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            box-shadow: 0 4px 15px rgba(139,0,0,0.4);
        }

        .pdf-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(139,0,0,0.6);
        }

        .pdf-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .back-btn {
            background: rgba(212,175,55,0.1);
            color: var(--gold);
            border: 1px solid rgba(212,175,55,0.3);
            padding: 0.8rem 1.8rem;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-btn:hover {
            background: rgba(212,175,55,0.2);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212,175,55,0.3);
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
            margin-bottom: 2rem;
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
            font-size: 2.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--gold), var(--gold-soft), #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 1.1rem;
            font-style: italic;
        }

        .period-badge {
            display: inline-block;
            background: rgba(212,175,55,0.15);
            border: 1px solid rgba(212,175,55,0.3);
            padding: 0.5rem 2rem;
            border-radius: 40px;
            margin-top: 0.5rem;
            color: var(--gold);
        }

        /* ===== FILTER CARD ===== */
        .filter-card {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 40px;
            padding: 2rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7);
            animation: fadeInUp 0.8s ease-out;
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

        .filter-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid rgba(212,175,55,0.3);
            padding-bottom: 1rem;
        }

        .filter-icon {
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

        .filter-header h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gold);
            margin: 0;
        }

        .filter-buttons {
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .filter-btn {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(212,175,55,0.3);
            color: var(--text);
            padding: 0.8rem 1.8rem;
            border-radius: 40px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.05em;
        }

        .filter-btn:hover {
            background: rgba(212,175,55,0.15);
            border-color: var(--gold);
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #b8932a, var(--gold));
            color: black;
            border-color: var(--gold);
            box-shadow: 0 4px 15px rgba(212,175,55,0.4);
        }

        .custom-range {
            display: none;
            margin-top: 2rem;
            padding: 2rem;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 30px;
            border: 1px dashed rgba(212,175,55,0.4);
        }

        .custom-range.show {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .form-group {
            flex: 1;
            min-width: 200px;
        }

        .form-group label {
            display: block;
            color: var(--gold);
            margin-bottom: 0.8rem;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .form-group input {
            width: 100%;
            padding: 1rem 1.5rem;
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(212,175,55,0.3);
            border-radius: 20px;
            color: var(--text);
            font-family: 'Montserrat', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--gold);
            background: rgba(0, 0, 0, 0.6);
            box-shadow: 0 0 0 3px rgba(212,175,55,0.1);
            transform: translateY(-2px);
        }

        .submit-btn {
            background: linear-gradient(135deg, #b8932a, var(--gold));
            color: #050505;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 40px;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.1em;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            box-shadow: 0 4px 15px rgba(212,175,55,0.3);
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212,175,55,0.5);
        }

        /* ===== STATS GRID ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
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
            width: 80px;
            height: 80px;
            background: rgba(212,175,55,0.1);
            border: 2px solid rgba(212,175,55,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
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
            font-size: 2.2rem;
            font-weight: 700;
            font-family: 'Cormorant Garamond', serif;
            text-shadow: 0 2px 10px rgba(212,175,55,0.3);
        }

        .stat-info .stat-small {
            color: var(--gold-soft);
            font-size: 1rem;
            margin-top: 0.3rem;
        }

        /* ===== TABLE CARD ===== */
        .table-card {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 40px;
            padding: 2rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7);
            overflow-x: auto;
        }

        .table-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid rgba(212,175,55,0.3);
            padding-bottom: 1rem;
        }

        .table-icon {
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

        .table-header h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gold);
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: rgba(212,175,55,0.1);
        }

        th {
            padding: 1.2rem 1rem;
            text-align: left;
            color: var(--gold);
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            border-bottom: 2px solid var(--gold);
        }

        td {
            padding: 1.2rem 1rem;
            border-bottom: 1px solid rgba(212,175,55,0.1);
            color: var(--text);
        }

        tr:hover {
            background: rgba(212,175,55,0.05);
        }

        .items-list {
            font-size: 0.9rem;
            color: var(--muted);
            line-height: 1.5;
        }

        .badge {
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-tunai {
            background: rgba(34, 197, 94, 0.15);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .badge-qris {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .badge-transfer {
            background: rgba(168, 85, 247, 0.15);
            color: #c084fc;
            border: 1px solid rgba(168, 85, 247, 0.3);
        }

        .badge-kartu {
            background: rgba(251, 146, 60, 0.15);
            color: #fb923c;
            border: 1px solid rgba(251, 146, 60, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 5rem;
            color: rgba(212,175,55,0.2);
            margin-bottom: 1rem;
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

        /* ===== PRINT STYLES ===== */
        @media print {
            .navbar, .filter-card, .pdf-btn, .back-btn, footer {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .container {
                padding: 1rem !important;
            }

            .page-title-wrapper, .stat-card, .table-card {
                background: white !important;
                border: 2px solid #d4af37 !important;
                color: black !important;
                box-shadow: none !important;
            }

            .page-title {
                -webkit-text-fill-color: #b8860b !important;
            }

            .stat-value, th, td {
                color: black !important;
            }

            .badge {
                border: 1px solid #d4af37 !important;
                background: #f8f4e8 !important;
                color: #b8860b !important;
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .navbar-actions {
                flex-wrap: wrap;
                justify-content: center;
            }

            .filter-buttons {
                flex-direction: column;
            }

            .custom-range.show {
                flex-direction: column;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .stat-icon {
                width: 60px;
                height: 60px;
                font-size: 2rem;
            }

            .stat-info .stat-value {
                font-size: 1.8rem;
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
            <i class="fas fa-chart-line"></i>
            <h1>Laporan Penjualan</h1>
        </div>
        <div class="navbar-actions">
            <button class="pdf-btn" id="pdfBtn" onclick="exportPDF()">
                <i class="fas fa-file-pdf"></i> Export PDF
            </button>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="back-btn">
                <i class="fas fa-arrow-left"></i> Dashboard
            </a>
        </div>
    </nav>

    <div class="container" id="laporanContent">
        <!-- Page Title -->
        <div class="page-title-wrapper">
            <div class="gold-bar"></div>
            <h1 class="page-title">Laporan Penjualan</h1>
            <p class="page-subtitle">✦ Analisis & Statistik Transaksi ✦</p>
            <div class="period-badge">
                <i class="fas fa-calendar-alt" style="margin-right: 8px;"></i>
                <?php echo e($startDate->format('d M Y')); ?> - <?php echo e($endDate->format('d M Y')); ?>

            </div>
        </div>

        <!-- Filter Card -->
        <div class="filter-card">
            <div class="filter-header">
                <div class="filter-icon">
                    <i class="fas fa-filter"></i>
                </div>
                <h3>Filter Laporan</h3>
            </div>
            
            <form method="GET" action="<?php echo e(route('admin.laporan.index')); ?>" id="filterForm">
                <div class="filter-buttons">
                    <button type="button" class="filter-btn <?php echo e($filter == 'hari_ini' ? 'active' : ''); ?>" onclick="setFilter('hari_ini')">
                        📅 Hari Ini
                    </button>
                    <button type="button" class="filter-btn <?php echo e($filter == 'kemarin' ? 'active' : ''); ?>" onclick="setFilter('kemarin')">
                        📆 Kemarin
                    </button>
                    <button type="button" class="filter-btn <?php echo e($filter == '7_hari' ? 'active' : ''); ?>" onclick="setFilter('7_hari')">
                        📊 7 Hari Terakhir
                    </button>
                    <button type="button" class="filter-btn <?php echo e($filter == 'bulan_ini' ? 'active' : ''); ?>" onclick="setFilter('bulan_ini')">
                        📈 Bulan Ini
                    </button>
                    <button type="button" class="filter-btn <?php echo e($filter == 'custom' ? 'active' : ''); ?>" onclick="toggleCustom()">
                        🔍 Custom Range
                    </button>
                </div>

                <input type="hidden" name="filter" id="filterInput" value="<?php echo e($filter); ?>">

                <div class="custom-range <?php echo e($filter == 'custom' ? 'show' : ''); ?>" id="customRange">
                    <div class="form-group">
                        <label>Dari Tanggal</label>
                        <input type="date" name="start_date" value="<?php echo e(request('start_date', $startDate->format('Y-m-d'))); ?>">
                    </div>
                    <div class="form-group">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="end_date" value="<?php echo e(request('end_date', $endDate->format('Y-m-d'))); ?>">
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-search"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Penjualan</h3>
                    <div class="stat-value">Rp <?php echo e(number_format($totalPenjualan, 0, ',', '.')); ?></div>
                    <div class="stat-small">Total revenue periode ini</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="stat-info">
                    <h3>Jumlah Transaksi</h3>
                    <div class="stat-value"><?php echo e($jumlahTransaksi); ?></div>
                    <div class="stat-small"><?php echo e($jumlahTransaksi > 0 ? 'Rata-rata Rp ' . number_format($totalPenjualan / $jumlahTransaksi, 0, ',', '.') : 'Tidak ada transaksi'); ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="stat-info">
                    <h3>Menu Terlaris</h3>
                    <div class="stat-value" style="font-size: 1.5rem;"><?php echo e($menuTerlaris['nama']); ?></div>
                    <div class="stat-small"><?php echo e($menuTerlaris['jumlah']); ?> kali dipesan</div>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-header">
                <div class="table-icon">
                    <i class="fas fa-list"></i>
                </div>
                <h3>Detail Transaksi</h3>
            </div>

            <?php if($transaksi->count() > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal & Waktu</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Metode Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($t->created_at->format('d M Y, H:i')); ?></td>
                            <td>
                                <div class="items-list">
                                    <?php $__currentLoopData = $t->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        • <?php echo e($item['nama_menu']); ?> (<?php echo e($item['jumlah']); ?>x)<br>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </td>
                            <td><strong style="color: var(--gold);">Rp <?php echo e(number_format($t->total_harga, 0, ',', '.')); ?></strong></td>
                            <td>
                                <span class="badge badge-<?php echo e(strtolower($t->metode_pembayaran)); ?>">
                                    <?php echo e(strtoupper($t->metode_pembayaran)); ?>

                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Tidak ada transaksi pada periode ini</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 The Grand Maison Royale. All Rights Reserved.</p>
    </footer>

    <!-- jsPDF + html2canvas CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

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

        // Filter functions
        function setFilter(filter) {
            document.getElementById('filterInput').value = filter;
            if (filter !== 'custom') {
                document.getElementById('filterForm').submit();
            }
        }

        function toggleCustom() {
            const customRange = document.getElementById('customRange');
            const filterInput = document.getElementById('filterInput');
            
            customRange.classList.toggle('show');
            filterInput.value = 'custom';
            
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
        }

        // Export PDF
        async function exportPDF() {
            const btn = document.getElementById('pdfBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

            try {
                const { jsPDF } = window.jspdf;

                // Sembunyikan elemen yang tidak perlu di PDF
                const navbar = document.querySelector('.navbar');
                const filterCard = document.querySelector('.filter-card');
                const footer = document.querySelector('footer');

                navbar.style.display = 'none';
                filterCard.style.display = 'none';
                footer.style.display = 'none';

                const content = document.getElementById('laporanContent');

                const canvas = await html2canvas(content, {
                    scale: 2,
                    useCORS: true,
                    backgroundColor: '#0a0b0e',
                    logging: false
                });

                // Tampilkan kembali elemen yang disembunyikan
                navbar.style.display = '';
                filterCard.style.display = '';
                footer.style.display = '';

                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: 'a4'
                });

                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = pdf.internal.pageSize.getHeight();
                const imgWidth = canvas.width;
                const imgHeight = canvas.height;
                const ratio = imgWidth / imgHeight;
                const pageImgHeight = pdfWidth / ratio;

                let heightLeft = pageImgHeight;
                let position = 0;

                pdf.addImage(imgData, 'PNG', 0, position, pdfWidth, pageImgHeight);
                heightLeft -= pdfHeight;

                while (heightLeft > 0) {
                    position = heightLeft - pageImgHeight;
                    pdf.addPage();
                    pdf.addImage(imgData, 'PNG', 0, position, pdfWidth, pageImgHeight);
                    heightLeft -= pdfHeight;
                }

                const now = new Date();
                const dateStr = now.toISOString().slice(0, 10);
                pdf.save(`Laporan-Penjualan-${dateStr}.pdf`);

            } catch (err) {
                alert('Gagal export PDF. Silakan coba lagi.');
                console.error(err);
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-file-pdf"></i> Export PDF';
            }
        }
    </script>
</body>

</html><?php /**PATH D:\laragon\www\kantin-digital\resources\views/admin/laporan.blade.php ENDPATH**/ ?>