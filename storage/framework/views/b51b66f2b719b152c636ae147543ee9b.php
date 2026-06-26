<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Transaction History - The Grand Maison Royale</title>
    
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

        .btn-back {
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
            font-size: 0.9rem;
        }

        .btn-back:hover {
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
            font-size: 1rem;
            font-style: italic;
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

        .table-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--gold);
            margin: 0;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
        }

        .history-table thead {
            background: rgba(212,175,55,0.1);
        }

        .history-table th {
            padding: 1.2rem 1rem;
            text-align: left;
            color: var(--gold);
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            border-bottom: 2px solid var(--gold);
        }

        .history-table tbody tr {
            border-bottom: 1px solid rgba(212,175,55,0.1);
            transition: all 0.3s ease;
        }

        .history-table tbody tr:hover {
            background: rgba(212,175,55,0.05);
            transform: scale(1.005);
        }

        .history-table td {
            padding: 1.2rem 1rem;
            color: var(--text);
        }

        /* ===== MENU ITEMS LIST ===== */
        .menu-items {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .menu-items li {
            padding: 0.25rem 0;
            color: var(--muted);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .menu-items li i {
            color: var(--gold);
            font-size: 0.6rem;
        }

        /* ===== BADGES ===== */
        .badge {
            display: inline-block;
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .badge-tunai {
            background: rgba(16, 185, 129, 0.15);
            color: #4ade80;
            border: 1px solid rgba(16, 185, 129, 0.3);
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

        /* ===== TOTAL HARGA ===== */
        .total-harga {
            color: var(--gold);
            font-weight: 700;
            font-size: 1.1rem;
            font-family: 'Cormorant Garamond', serif;
        }

        /* ===== BUTTONS ===== */
        .btn-detail {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.85rem;
            margin-right: 0.5rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .btn-detail:hover:not(:disabled) {
            background: #3b82f6;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
        }

        .btn-detail:disabled {
            background: rgba(100, 100, 100, 0.1);
            color: #666;
            border-color: rgba(100, 100, 100, 0.3);
            cursor: not-allowed;
            opacity: 0.7;
        }

        .btn-delete {
            background: linear-gradient(135deg, #8B0000, #4A0404);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 10px rgba(139,0,0,0.3);
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #A52A2A, #8B0000);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139,0,0,0.5);
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state i {
            font-size: 5rem;
            color: rgba(212,175,55,0.2);
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--gold);
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--muted);
        }

        /* ===== MODALS ===== */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: rgba(17, 19, 22, 0.95);
            border: 2px solid var(--gold);
            border-radius: 40px;
            padding: 2rem;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.9);
            animation: modalFadeIn 0.4s ease;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(212, 175, 55, 0.3);
        }

        .modal-title {
            font-family: 'Cormorant Garamond', serif;
            color: var(--gold);
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .btn-close {
            background: none;
            border: none;
            color: var(--gold);
            font-size: 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .btn-close:hover {
            background: rgba(212,175,55,0.2);
            transform: rotate(90deg);
        }

        .modal-body {
            text-align: center;
        }

        .proof-image {
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            border: 3px solid var(--gold);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .qris-detail {
            text-align: left;
        }

        .qris-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 0;
            border-bottom: 1px solid rgba(212, 175, 55, 0.15);
        }

        .qris-detail-row:last-child {
            border-bottom: none;
        }

        .qris-detail-label {
            color: var(--muted);
            font-size: 0.95rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .qris-detail-label i {
            color: var(--gold);
        }

        .qris-detail-value {
            color: var(--text);
            font-weight: 700;
            text-align: right;
        }

        .qris-detail-value.gold {
            color: var(--gold);
            font-size: 1.2rem;
        }

        .qris-bukti-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(16, 185, 129, 0.15);
            color: #4ade80;
            border: 1px solid rgba(16, 185, 129, 0.3);
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* ===== TOAST ===== */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #b8932a, var(--gold));
            color: black;
            padding: 1.2rem 2rem;
            border-radius: 50px;
            box-shadow: 0 8px 30px rgba(212,175,55,0.5);
            z-index: 100;
            font-weight: 600;
            font-size: 1rem;
            opacity: 0;
            transform: translateX(400px);
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border: 2px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(5px);
        }

        .toast.show {
            opacity: 1;
            transform: translateX(0);
        }

        .toast.success {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            border-color: #059669;
        }

        .toast.error {
            background: linear-gradient(135deg, #8B0000, #4A0404);
            color: white;
            border-color: #8B0000;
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

            .page-title {
                font-size: 2rem;
            }

            .table-card {
                padding: 1rem;
            }

            .history-table th,
            .history-table td {
                padding: 1rem 0.5rem;
                font-size: 0.85rem;
            }

            .btn-detail, .btn-delete {
                padding: 0.4rem 0.8rem;
                font-size: 0.75rem;
            }

            .modal-content {
                padding: 1.5rem;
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
            <i class="fas fa-history"></i>
            <h1>Transaction History</h1>
        </div>
        <div class="navbar-user">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn-back">
                <i class="fas fa-arrow-left"></i> Dashboard
            </a>
        </div>
    </nav>

    <div class="container">
        <!-- Page Title -->
        <div class="page-title-wrapper">
            <div class="gold-bar"></div>
            <h1 class="page-title">Transaction History</h1>
            <p class="page-subtitle">✦ Complete list of all payment transactions ✦</p>
        </div>

        <!-- Table Card -->
        <?php if($transaksi->count() > 0): ?>
        <div class="table-card">
            <div class="table-header">
                <div class="table-icon">
                    <i class="fas fa-list"></i>
                </div>
                <h2>Transaction Records</h2>
            </div>

            <table class="history-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Order Items</th>
                        <th>Method</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Date & Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr id="row-<?php echo e($item->id); ?>">
                        <td><strong style="color: var(--gold);">#<?php echo e(str_pad($index + 1, 3, '0', STR_PAD_LEFT)); ?></strong></td>
                        <td>
                            <ul class="menu-items">
                                <?php $__currentLoopData = $item->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <i class="fas fa-circle"></i>
                                    <?php echo e($menu['nama_menu']); ?> <span style="color: var(--gold);">(<?php echo e($menu['jumlah']); ?>x)</span>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </td>
                        <td>
                            <span class="badge badge-<?php echo e(strtolower($item->metode_pembayaran)); ?>">
                                <?php if(strtolower($item->metode_pembayaran) === 'tunai'): ?>
                                    <i class="fas fa-money-bill-wave"></i> Cash
                                <?php elseif(strtolower($item->metode_pembayaran) === 'qris'): ?>
                                    <i class="fas fa-qrcode"></i> QRIS
                                <?php elseif(strtolower($item->metode_pembayaran) === 'transfer'): ?>
                                    <i class="fas fa-university"></i> Transfer
                                <?php elseif(strtolower($item->metode_pembayaran) === 'kartu'): ?>
                                    <i class="fas fa-credit-card"></i> Card
                                <?php else: ?>
                                    <?php echo e(ucfirst($item->metode_pembayaran)); ?>

                                <?php endif; ?>
                            </span>
                        </td>
                        <td><span style="color: var(--muted);"><?php echo e($item->total_items); ?> items</span></td>
                        <td class="total-harga"><?php echo e($item->formatted_total_harga); ?></td>
                        <td>
                            <span style="color: var(--muted);">
                                <i class="fas fa-calendar-alt" style="margin-right: 5px; color: var(--gold);"></i>
                                <?php echo e($item->formatted_date); ?>

                            </span>
                        </td>
                        <td>
                            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                                <?php if(strtolower($item->metode_pembayaran) === 'qris'): ?>
                                    <button class="btn-detail"
                                        data-id="<?php echo e($item->id); ?>"
                                        data-total="<?php echo e($item->formatted_total_harga); ?>"
                                        data-date="<?php echo e($item->formatted_date); ?>"
                                        data-no="<?php echo e($index + 1); ?>"
                                        onclick="showQrisDetail(this)">
                                        <i class="fas fa-qrcode"></i> Detail
                                    </button>
                                <?php elseif(strtolower($item->metode_pembayaran) === 'tunai'): ?>
                                    <button class="btn-detail" disabled>
                                        <i class="fas fa-money-bill-wave"></i> Cash
                                    </button>
                                <?php elseif($item->bukti_pembayaran): ?>
                                    <button class="btn-detail" onclick="showProof('<?php echo e($item->bukti_pembayaran); ?>')">
                                        <i class="fas fa-image"></i> Proof
                                    </button>
                                <?php else: ?>
                                    <button class="btn-detail" disabled>
                                        <i class="fas fa-ban"></i> No Proof
                                    </button>
                                <?php endif; ?>
                                <button class="btn-delete" data-id="<?php echo e($item->id); ?>" onclick="deleteHistory(this.dataset.id)">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="table-card">
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>No Transactions Yet</h3>
                <p>Transaction history will appear here after payments are made</p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Modal Bukti Pembayaran (Transfer/Kartu) -->
    <div class="modal" id="proofModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-image"></i> Payment Proof
                </h3>
                <button class="btn-close" onclick="closeModal('proofModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <img id="proofImage" src="" alt="Payment Proof" class="proof-image">
            </div>
        </div>
    </div>

    <!-- Modal Detail QRIS -->
    <div class="modal" id="qrisModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-qrcode"></i> QRIS Transaction Detail
                </h3>
                <button class="btn-close" onclick="closeModal('qrisModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="qris-detail">
                    <div class="qris-detail-row">
                        <span class="qris-detail-label">
                            <i class="fas fa-hashtag"></i> Transaction
                        </span>
                        <span class="qris-detail-value gold" id="qrisNo"></span>
                    </div>
                    <div class="qris-detail-row">
                        <span class="qris-detail-label">
                            <i class="fas fa-credit-card"></i> Method
                        </span>
                        <span class="qris-detail-value">
                            <span class="badge badge-qris">QRIS</span>
                        </span>
                    </div>
                    <div class="qris-detail-row">
                        <span class="qris-detail-label">
                            <i class="fas fa-coins"></i> Total
                        </span>
                        <span class="qris-detail-value gold" id="qrisTotal"></span>
                    </div>
                    <div class="qris-detail-row">
                        <span class="qris-detail-label">
                            <i class="fas fa-calendar"></i> Date
                        </span>
                        <span class="qris-detail-value" id="qrisDate"></span>
                    </div>
                    <div class="qris-detail-row">
                        <span class="qris-detail-label">
                            <i class="fas fa-check-circle"></i> Status
                        </span>
                        <span class="qris-detail-value">
                            <span class="status-badge">
                                <i class="fas fa-check-circle"></i> Completed
                            </span>
                        </span>
                    </div>
                    <div class="qris-detail-row">
                        <span class="qris-detail-label">
                            <i class="fas fa-qrcode"></i> Proof
                        </span>
                        <span class="qris-detail-value">
                            <span class="qris-bukti-badge">
                                <i class="fas fa-check"></i> Digital Payment
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast" class="toast"></div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 The Grand Maison Royale. All Rights Reserved.</p>
    </footer>

    <!-- Custom Modal -->
    <script src="/js/custom-modal.js"></script>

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

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.remove('success', 'error');
            toast.classList.add(type);
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        function showProof(filename) {
            const modal = document.getElementById('proofModal');
            const image = document.getElementById('proofImage');
            image.src = `/images/bukti_pembayaran/${filename}`;
            modal.classList.add('show');
        }

        function showQrisDetail(btn) {
            document.getElementById('qrisNo').textContent = '#' + String(btn.dataset.id).padStart(3, '0');
            document.getElementById('qrisTotal').textContent = btn.dataset.total;
            document.getElementById('qrisDate').textContent = btn.dataset.date;
            document.getElementById('qrisModal').classList.add('show');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
        }

        // Close modal saat klik di luar
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                }
            });
        });

        // Close modal dengan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal.show').forEach(m => m.classList.remove('show'));
            }
        });

        async function deleteHistory(id) {
            showConfirm('Are you sure you want to delete this transaction?', async function() {
                try {
                    const response = await fetch(`/admin/history/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Failed to delete transaction');
                    }

                    document.getElementById(`row-${id}`).remove();
                    showToast(data.message, 'success');

                    setTimeout(() => {
                        const tableBody = document.querySelector('.history-table tbody');
                        if (tableBody && tableBody.children.length === 0) {
                            location.reload();
                        }
                    }, 1000);

                } catch (error) {
                    console.error('Error:', error);
                    showToast(error.message, 'error');
                }
            }, {
                title: 'Delete Transaction',
                icon: '🗑️',
                confirmText: 'Yes, Delete',
                cancelText: 'Cancel'
            });
        }
    </script>
</body>
</html><?php /**PATH D:\laragon\www\kantin-digital\resources\views/admin/history.blade.php ENDPATH**/ ?>