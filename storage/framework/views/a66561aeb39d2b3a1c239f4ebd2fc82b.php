<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Pembayaran - The Grand Maison Royale</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

    <!-- QR Code Generator Library -->
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.1/build/qrcode.min.js"></script>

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
            padding-top: 100px;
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

        /* ===== HEADER ===== */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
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
            margin: 2rem 0 2rem;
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
        .content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 1.5rem 3rem;
            position: relative;
            z-index: 10;
        }

        /* ===== CARDS ===== */
        .payment-card {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 30px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7);
            transition: all 0.4s ease;
            animation: fadeInUp 0.8s ease-out;
        }

        .payment-card:hover {
            border-color: rgba(212,175,55,0.5);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.8), 0 0 30px rgba(212,175,55,0.2);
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
            margin-bottom: 1.5rem;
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

        /* ===== ORDER SUMMARY ===== */
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(212,175,55,0.1);
            transition: all 0.3s ease;
        }

        .order-item:hover {
            background: rgba(212,175,55,0.05);
            padding-left: 1rem;
            padding-right: 1rem;
            border-radius: 12px;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--gold);
            margin-bottom: 0.25rem;
        }

        .item-qty {
            font-size: 0.9rem;
            color: var(--muted);
        }

        .item-price {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--gold-soft);
            text-align: right;
        }

        /* ===== TOTAL SECTION ===== */
        .total-section {
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: #050505;
            padding: 2rem;
            border-radius: 30px;
            text-align: center;
            margin: 2rem 0;
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.5);
            border: 2px solid rgba(255,255,255,0.2);
            position: relative;
            overflow: hidden;
        }

        .total-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 200%; }
        }

        .total-label {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .total-amount {
            font-size: 3rem;
            font-weight: 700;
            font-family: 'Cormorant Garamond', serif;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        /* ===== PAYMENT METHODS ===== */
        .payment-grid {
            display: grid;
            gap: 1rem;
        }

        .payment-option {
            display: flex;
            align-items: center;
            padding: 1.25rem 1.5rem;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-option:hover {
            background: rgba(212,175,55,0.1);
            border-color: var(--gold);
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(212,175,55,0.2);
        }

        .payment-option.selected {
            background: rgba(212,175,55,0.15);
            border-color: var(--gold);
            box-shadow: 0 0 20px rgba(212,175,55,0.3);
        }

        .payment-option input[type="radio"] {
            margin-right: 1.25rem;
            width: 22px;
            height: 22px;
            cursor: pointer;
            accent-color: var(--gold);
        }

        .payment-option i {
            font-size: 1.8rem;
            margin-right: 1.2rem;
            color: var(--gold);
            width: 30px;
            text-align: center;
        }

        .payment-label {
            flex: 1;
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--text);
        }

        /* ===== QR SECTION ===== */
        .qr-section {
            display: none;
            margin-top: 2rem;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.98);
            border: 3px solid var(--gold);
            border-radius: 30px;
            text-align: center;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .qr-section.show {
            display: block;
        }

        .qr-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }

        .qr-code-container {
            display: flex;
            justify-content: center;
            margin: 1.5rem 0;
            padding: 1.5rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 2px solid var(--gold);
        }

        .qr-code-container canvas {
            border-radius: 12px;
        }

        .qr-instructions {
            color: #333;
            font-size: 0.95rem;
            line-height: 1.8;
            margin-top: 1rem;
            padding: 1rem;
            background: rgba(212,175,55,0.05);
            border-radius: 16px;
        }

        .qr-instructions strong {
            color: var(--gold);
        }

        .btn-qris-confirm {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.1em;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.4);
            position: relative;
            overflow: hidden;
        }

        .btn-qris-confirm::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-qris-confirm:hover::before {
            left: 100%;
        }

        .btn-qris-confirm:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(16, 185, 129, 0.6);
        }

        .btn-qris-confirm:active {
            transform: translateY(-1px);
        }

        .btn-qris-confirm i {
            margin-right: 8px;
        }

        /* ===== UPLOAD SECTION ===== */
        .upload-section {
            display: none;
            margin-top: 2rem;
            padding: 2rem;
            background: rgba(212,175,55,0.05);
            border: 2px dashed var(--gold);
            border-radius: 30px;
            animation: fadeIn 0.5s ease;
        }

        .upload-section.show {
            display: block;
        }

        .upload-label {
            display: block;
            font-weight: 600;
            color: var(--gold);
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .upload-input {
            display: block;
            width: 100%;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid var(--gold);
            border-radius: 16px;
            color: var(--text);
            cursor: pointer;
        }

        .upload-input::file-selector-button {
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: black;
            border: none;
            padding: 0.5rem 2rem;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            margin-right: 1rem;
            transition: all 0.3s ease;
        }

        .upload-input::file-selector-button:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px rgba(212,175,55,0.5);
        }

        .upload-preview {
            display: none;
            margin-top: 1.5rem;
            text-align: center;
        }

        .upload-preview.show {
            display: block;
        }

        .upload-preview img {
            max-width: 100%;
            max-height: 250px;
            border-radius: 16px;
            border: 3px solid var(--gold);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        /* ===== ACTION BUTTONS ===== */
        .action-buttons {
            display: flex;
            gap: 1.5rem;
            margin-top: 2.5rem;
        }

        .btn {
            flex: 1;
            padding: 1rem 2rem;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-back {
            background: transparent;
            color: var(--text);
            border: 2px solid var(--gold);
        }

        .btn-back:hover {
            background: var(--gold);
            color: black;
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5);
        }

        .btn-confirm {
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: black;
        }

        .btn-confirm:hover:not(:disabled) {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(212, 175, 55, 0.7);
        }

        .btn-confirm:disabled {
            background: #555;
            cursor: not-allowed;
            opacity: 0.5;
            transform: none;
            box-shadow: none;
        }

        .btn-confirm:disabled::before {
            display: none;
        }

        /* ===== TOAST ===== */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #b8932a, var(--gold));
            color: black;
            padding: 1.25rem 2rem;
            border-radius: 50px;
            box-shadow: 0 8px 30px rgba(212, 175, 55, 0.5);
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
            border-top: 1px solid rgba(212, 175, 55, 0.2);
            margin-top: 3rem;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(5px);
            font-size: 0.85rem;
            letter-spacing: 0.05em;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            body { padding-top: 120px; }
            .navbar { padding: 1rem; }
            .nav-link { padding: 0.6rem 1.2rem; font-size: 0.8rem; }
            .page-title { font-size: 2rem; }
            .total-amount { font-size: 2.25rem; }
            .action-buttons { flex-direction: column; }
            .toast { left: 20px; right: 20px; }
            .payment-option { padding: 1rem; }
            .payment-option i { font-size: 1.5rem; margin-right: 1rem; }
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
                <a href="/kontak" class="nav-link">Kontak</a>
                <a href="/pesanan" class="nav-link">Pesanan</a>
            </nav>
        </div>
    </header>

    <!-- Page Title -->
    <div class="page-title-wrapper">
        <div class="gold-bar"></div>
        <h1 class="page-title">Pembayaran</h1>
        <p class="page-subtitle">✦ Complete Your Transaction ✦</p>
    </div>

    <!-- Main Content -->
    <div class="content">
        
        <!-- Ringkasan Pesanan -->
        <div class="payment-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <h2 class="card-title">Ringkasan Pesanan</h2>
            </div>
            <div id="orderSummary"></div>
        </div>

        <!-- Total Section -->
        <div class="total-section">
            <div class="total-label">TOTAL PEMBAYARAN</div>
            <div class="total-amount" id="totalAmount">Rp 0</div>
        </div>

        <!-- Metode Pembayaran -->
        <div class="payment-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h2 class="card-title">Metode Pembayaran</h2>
            </div>
            
            <div class="payment-grid">
                <label class="payment-option">
                    <input type="radio" name="payment" value="tunai" />
                    <i class="fas fa-money-bill-wave"></i>
                    <span class="payment-label">Tunai</span>
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment" value="qris" />
                    <i class="fas fa-qrcode"></i>
                    <span class="payment-label">QRIS</span>
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment" value="transfer" />
                    <i class="fas fa-university"></i>
                    <span class="payment-label">Transfer Bank</span>
                </label>
                <label class="payment-option">
                    <input type="radio" name="payment" value="kartu" />
                    <i class="fas fa-credit-card"></i>
                    <span class="payment-label">Kartu Kredit/Debit</span>
                </label>
            </div>

            <!-- QRIS Section -->
            <div class="qr-section" id="qrSection">
                <div class="qr-title">
                    <i class="fas fa-qrcode"></i> Scan QR Code
                </div>
                <div class="qr-code-container">
                    <canvas id="qrCode"></canvas>
                </div>
                <div class="qr-instructions">
                    <strong>Payment Steps:</strong><br>
                    1. Buka aplikasi mobile banking atau e-wallet<br>
                    2. Pilih <strong>Scan QRIS</strong><br>
                    3. Scan QR Code di atas<br>
                    4. Selesaikan pembayaran di aplikasi<br>
                    5. Klik tombol <strong>"Konfirmasi Pembayaran"</strong>
                </div>
                
                <div style="margin-top: 1.5rem;">
                    <button class="btn-qris-confirm" id="btnQrisConfirm" onclick="confirmQrisPayment()">
                        <i class="fas fa-check-circle"></i> Konfirmasi Pembayaran
                    </button>
                </div>
            </div>

            <!-- Upload Section (Transfer/Kartu) -->
            <div class="upload-section" id="uploadSection">
                <label class="upload-label">
                    <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                </label>
                <input type="file" id="proofFile" class="upload-input" accept="image/*" onchange="previewProof(event)">
                <div class="upload-preview" id="uploadPreview">
                    <img id="previewImage" src="" alt="Preview">
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="/pesanan" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button class="btn btn-confirm" id="confirmBtn" onclick="confirmPayment()" disabled>
                <i class="fas fa-check-circle"></i> Konfirmasi
            </button>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast" class="toast"></div>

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

        // CSRF Token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let selectedPayment = null;
        let uploadedFile = null;
        let totalAmount = 0;
        let qrisConfirmed = false;

        document.addEventListener('DOMContentLoaded', function() {
            loadOrderData();
            setupPaymentSelection();
        });

        function formatCurrency(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
        }

        async function loadOrderData() {
            try {
                const response = await fetch('/pesanan', {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                if (!response.ok) throw new Error('Gagal memuat data pesanan');

                const data = await response.json();

                if (data.pesanan.length === 0) {
                    showToast('Tidak ada pesanan!', 'error');
                    setTimeout(() => window.location.href = '/menu', 1500);
                    return;
                }

                const orderSummary = document.getElementById('orderSummary');
                totalAmount = 0;

                data.pesanan.forEach(item => {
                    totalAmount += parseFloat(item.total_harga);

                    const orderItem = document.createElement('div');
                    orderItem.className = 'order-item';
                    orderItem.innerHTML = `
                        <div class="item-details">
                            <div class="item-name">${item.menu.nama}</div>
                            <div class="item-qty">${item.jumlah}x @ ${formatCurrency(item.menu.harga)}</div>
                        </div>
                        <div class="item-price">${formatCurrency(item.total_harga)}</div>
                    `;
                    orderSummary.appendChild(orderItem);
                });

                document.getElementById('totalAmount').textContent = formatCurrency(totalAmount);

            } catch (error) {
                console.error('Error:', error);
                showToast('Gagal memuat pesanan', 'error');
                setTimeout(() => window.location.href = '/menu', 1500);
            }
        }

        function setupPaymentSelection() {
            const paymentOptions = document.querySelectorAll('.payment-option');
            const qrSection = document.getElementById('qrSection');
            const uploadSection = document.getElementById('uploadSection');
            
            paymentOptions.forEach(option => {
                option.addEventListener('click', function() {
                    paymentOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                    selectedPayment = radio.value;
                    
                    qrSection.classList.remove('show');
                    uploadSection.classList.remove('show');
                    uploadedFile = null;
                    qrisConfirmed = false;
                    document.getElementById('proofFile').value = '';
                    document.getElementById('uploadPreview').classList.remove('show');
                    
                    if (selectedPayment === 'qris') {
                        qrSection.classList.add('show');
                        generateQRCode();
                        document.getElementById('confirmBtn').disabled = true;
                    } else if (selectedPayment === 'transfer' || selectedPayment === 'kartu') {
                        uploadSection.classList.add('show');
                        document.getElementById('confirmBtn').disabled = true;
                    } else {
                        document.getElementById('confirmBtn').disabled = false;
                    }
                });
            });
        }

        function generateQRCode() {
            const qrData = `QRIS Payment
Merchant: The Grand Maison Royale
Total: ${formatCurrency(totalAmount)}
ID: TXN-${Date.now()}`;

            const canvas = document.getElementById('qrCode');
            QRCode.toCanvas(canvas, qrData, {
                width: 250,
                margin: 2,
                color: {
                    dark: '#000000',
                    light: '#FFFFFF'
                }
            }, function (error) {
                if (error) console.error('QR Code generation error:', error);
            });
        }

        function confirmQrisPayment() {
            qrisConfirmed = true;
            document.getElementById('confirmBtn').disabled = false;
            document.getElementById('btnQrisConfirm').style.display = 'none';
            showToast('✓ Pembayaran QRIS dikonfirmasi', 'success');
        }

        function previewProof(event) {
            const file = event.target.files[0];
            if (file) {
                uploadedFile = file;
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImage').src = e.target.result;
                    document.getElementById('uploadPreview').classList.add('show');
                    document.getElementById('confirmBtn').disabled = false;
                }
                reader.readAsDataURL(file);
            }
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.remove('success', 'error');
            if (type === 'success') toast.classList.add('success');
            if (type === 'error') toast.classList.add('error');
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }

        async function confirmPayment() {
            if (!selectedPayment) {
                showToast('Pilih metode pembayaran terlebih dahulu!', 'error');
                return;
            }

            if (selectedPayment === 'qris' && !qrisConfirmed) {
                showToast('Konfirmasi pembayaran QRIS terlebih dahulu!', 'error');
                return;
            }

            if ((selectedPayment === 'transfer' || selectedPayment === 'kartu') && !uploadedFile) {
                showToast('Upload bukti pembayaran terlebih dahulu!', 'error');
                return;
            }

            const confirmBtn = document.getElementById('confirmBtn');
            confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            confirmBtn.disabled = true;

            try {
                const formData = new FormData();
                formData.append('payment_method', selectedPayment);
                if (uploadedFile) formData.append('bukti_pembayaran', uploadedFile);

                const response = await fetch('/proses-pembayaran', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    body: formData
                });

                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Gagal memproses pembayaran');

                showToast('✓ Pembayaran Berhasil!', 'success');
                setTimeout(() => window.location.href = '/menu', 1500);

            } catch (error) {
                console.error('Error:', error);
                showToast(error.message, 'error');
                
                confirmBtn.innerHTML = '<i class="fas fa-check-circle"></i> Konfirmasi';
                if (selectedPayment === 'qris' && qrisConfirmed) confirmBtn.disabled = false;
                else if (selectedPayment !== 'qris') confirmBtn.disabled = false;
            }
        }
    </script>

</body>

</html><?php /**PATH D:\laragon\www\kantin-digital\resources\views/pembayaran.blade.php ENDPATH**/ ?>