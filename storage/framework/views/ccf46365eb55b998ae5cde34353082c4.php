<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Register - The Grand Maison Royale</title>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

    <style>
        :root {
            --bg: #06070a;
            --bg-soft: #0e0f13;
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
            display: flex;
            overflow: hidden;
            position: relative;
        }

        /* ══════════════════════════════
           BACKGROUND LAYERS
        ══════════════════════════════ */

        /* rotating conic gradient ring */
        .bg-ring {
            position: fixed;
            width: 900px; height: 900px;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            background: conic-gradient(
                from 0deg,
                transparent 0deg,
                rgba(212,175,55,0.04) 60deg,
                transparent 120deg,
                rgba(243,217,139,0.03) 200deg,
                transparent 260deg,
                rgba(212,175,55,0.05) 330deg,
                transparent 360deg
            );
            animation: ringRotate 30s linear infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes ringRotate { to { transform: translate(-50%,-50%) rotate(360deg); } }

        /* grid lines */
        .bg-grid {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(212,175,55,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(212,175,55,0.025) 1px, transparent 1px);
            background-size: 60px 60px;
            mask-image: radial-gradient(ellipse at center, black 20%, transparent 75%);
        }

        /* orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
        }
        .orb-1 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(212,175,55,0.18), transparent);
            top: -10%; right: -10%;
            animation: orbDrift1 22s ease-in-out infinite;
        }
        .orb-2 {
            width: 380px; height: 380px;
            background: radial-gradient(circle, rgba(243,217,139,0.12), transparent);
            bottom: -10%; left: -10%;
            animation: orbDrift2 28s ease-in-out infinite;
        }
        @keyframes orbDrift1 {
            0%,100% { transform: translate(0,0); }
            50% { transform: translate(-40px, 50px); }
        }
        @keyframes orbDrift2 {
            0%,100% { transform: translate(0,0); }
            50% { transform: translate(40px, -40px); }
        }

        /* stars */
        .stars { position: fixed; inset: 0; z-index: 1; pointer-events: none; }
        .star {
            position: absolute;
            border-radius: 50%;
            background: var(--gold-soft);
            animation: starTwinkle ease-in-out infinite;
        }
        @keyframes starTwinkle {
            0%,100% { opacity: 0.06; transform: scale(1); }
            50%      { opacity: 0.8;  transform: scale(2); }
        }

        /* floating runes / ornamental chars */
        .runes { position: fixed; inset: 0; z-index: 1; pointer-events: none; overflow: hidden; }
        .rune {
            position: absolute;
            font-family: 'Cormorant Garamond', serif;
            color: rgba(212,175,55,0.08);
            font-size: clamp(1rem, 3vw, 2.5rem);
            animation: runeFloat linear infinite;
            user-select: none;
        }
        @keyframes runeFloat {
            0%   { transform: translateY(110vh) rotate(0deg);   opacity: 0; }
            5%   { opacity: 1; }
            95%  { opacity: 0.5; }
            100% { transform: translateY(-20vh) rotate(720deg); opacity: 0; }
        }

        /* vignette */
        .vignette {
            position: fixed; inset: 0; z-index: 2; pointer-events: none;
            background: radial-gradient(ellipse at center, transparent 30%, rgba(0,0,0,0.65) 100%);
        }

        /* ══════════════════════════════
           SPLIT LAYOUT
        ══════════════════════════════ */

        .split-left {
            position: relative;
            z-index: 10;
            flex: 0 0 42%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 2.5rem;
            border-right: 1px solid rgba(212,175,55,0.15);
            background: linear-gradient(160deg, rgba(212,175,55,0.05) 0%, transparent 60%);
            overflow: hidden;
        }

        /* animated vertical line on right edge */
        .split-left::after {
            content: '';
            position: absolute;
            top: -100%; right: -1px;
            width: 1px; height: 60%;
            background: linear-gradient(to bottom, transparent, var(--gold), transparent);
            animation: lineSlide 4s ease-in-out infinite;
        }
        @keyframes lineSlide {
            0%   { top: -60%; }
            100% { top: 120%; }
        }

        .split-right {
            position: relative;
            z-index: 10;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 2.5rem;
            overflow-y: auto;
        }

        /* custom scrollbar */
        .split-right::-webkit-scrollbar { width: 6px; }
        .split-right::-webkit-scrollbar-track { background: transparent; }
        .split-right::-webkit-scrollbar-thumb { background: rgba(212,175,55,0.3); border-radius: 10px; }

        /* ── LEFT PANEL CONTENT ── */
        .brand-panel {
            text-align: center;
            animation: fadeSlideRight 1s cubic-bezier(0.16,1,0.3,1) both;
        }
        @keyframes fadeSlideRight {
            from { opacity: 0; transform: translateX(-40px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .brand-logo {
            width: 100px; height: auto;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 8px 32px rgba(212,175,55,0.8));
            animation: logoBreath 5s ease-in-out infinite;
        }
        @keyframes logoBreath {
            0%,100% { transform: scale(1);    filter: drop-shadow(0 8px 32px rgba(212,175,55,0.8)); }
            50%      { transform: scale(1.06); filter: drop-shadow(0 14px 48px rgba(212,175,55,1)); }
        }

        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.4rem, 2.5vw, 2rem);
            font-weight: 700;
            background: linear-gradient(135deg, var(--gold), var(--gold-soft), var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.25;
            letter-spacing: 0.03em;
            margin-bottom: 0.5rem;
        }

        .brand-tagline {
            font-family: 'Cormorant Garamond', serif;
            font-size: 0.9rem;
            font-style: italic;
            color: rgba(212,175,55,0.55);
            letter-spacing: 0.12em;
            margin-bottom: 2.5rem;
        }

        /* five stars */
        .five-stars {
            display: flex; gap: 0.4rem;
            justify-content: center;
            margin-bottom: 2.5rem;
        }
        .five-stars i {
            color: var(--gold);
            font-size: 1.1rem;
            animation: starPop 0.4s ease both;
        }
        .five-stars i:nth-child(1) { animation-delay: 0.1s; }
        .five-stars i:nth-child(2) { animation-delay: 0.2s; }
        .five-stars i:nth-child(3) { animation-delay: 0.3s; }
        .five-stars i:nth-child(4) { animation-delay: 0.4s; }
        .five-stars i:nth-child(5) { animation-delay: 0.5s; }
        @keyframes starPop {
            0%   { opacity: 0; transform: scale(0) rotate(-30deg); }
            70%  { transform: scale(1.3) rotate(10deg); }
            100% { opacity: 1; transform: scale(1) rotate(0deg); }
        }

        /* ornamental divider */
        .ornament {
            display: flex; align-items: center; gap: 0.8rem;
            margin-bottom: 2rem;
            width: 100%;
        }
        .ornament-line {
            flex: 1; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(212,175,55,0.4), transparent);
        }
        .ornament-icon { color: var(--gold); font-size: 0.6rem; }

        /* privilege list */
        .privilege-list { width: 100%; text-align: left; }
        .privilege-item {
            display: flex; align-items: center; gap: 0.8rem;
            padding: 0.6rem 0;
            border-bottom: 1px solid rgba(212,175,55,0.08);
            animation: fadeIn 0.5s ease both;
        }
        .privilege-item:last-child { border-bottom: none; }
        .privilege-item:nth-child(1) { animation-delay: 0.6s; }
        .privilege-item:nth-child(2) { animation-delay: 0.75s; }
        .privilege-item:nth-child(3) { animation-delay: 0.9s; }
        .privilege-item:nth-child(4) { animation-delay: 1.05s; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(-12px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        .privilege-icon {
            width: 28px; height: 28px;
            background: var(--gold-dim);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.75rem;
            color: var(--gold);
            flex-shrink: 0;
        }
        .privilege-text {
            font-size: 0.8rem;
            color: var(--muted);
            line-height: 1.4;
        }
        .privilege-text strong { color: var(--text); font-weight: 600; }

        /* ── RIGHT PANEL: FORM ── */
        .form-wrapper {
            width: 100%;
            max-width: 400px;
            animation: fadeSlideUp 1s cubic-bezier(0.16,1,0.3,1) 0.2s both;
        }
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(40px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* form header */
        .form-header { margin-bottom: 1.8rem; }
        .form-header-top {
            display: flex; align-items: center; gap: 0.7rem;
            margin-bottom: 0.3rem;
        }
        .form-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--gold), var(--gold-soft));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            box-shadow: 0 4px 16px rgba(212,175,55,0.35);
            animation: iconGlow 3s ease-in-out infinite;
        }
        @keyframes iconGlow {
            0%,100% { box-shadow: 0 4px 16px rgba(212,175,55,0.35); }
            50%      { box-shadow: 0 4px 28px rgba(212,175,55,0.65); }
        }
        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.9rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--gold), var(--gold-soft));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .form-subtitle {
            color: var(--muted);
            font-size: 0.8rem;
            letter-spacing: 0.05em;
        }

        /* shimmer bar */
        .shimmer-bar {
            height: 2px;
            width: 100%;
            background: linear-gradient(90deg, transparent, var(--gold), var(--gold-soft), var(--gold), transparent);
            background-size: 300% 100%;
            animation: shimmerMove 3s linear infinite;
            border-radius: 2px;
            margin-bottom: 1.8rem;
        }
        @keyframes shimmerMove {
            0%   { background-position: -100% 0; }
            100% { background-position: 200% 0; }
        }

        /* role selector */
        .role-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(212,175,55,0.75);
            margin-bottom: 0.7rem;
            display: block;
        }

        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            margin-bottom: 1.4rem;
        }

        .role-option { position: relative; }
        .role-option input[type="radio"] { position: absolute; opacity: 0; }

        .role-option label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 0.8rem;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(212,175,55,0.2);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.35s ease;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: var(--muted);
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
        }

        .role-option label .r-icon { font-size: 1.6rem; transition: transform 0.35s ease; }

        .role-option label:hover {
            border-color: rgba(212,175,55,0.5);
            background: rgba(212,175,55,0.06);
            color: var(--gold);
            transform: translateY(-2px);
        }
        .role-option label:hover .r-icon { transform: scale(1.15); }

        .role-option input[type="radio"]:checked + label {
            background: linear-gradient(135deg, var(--gold), var(--gold-soft));
            color: #050505;
            border-color: var(--gold);
            box-shadow: 0 6px 24px rgba(212,175,55,0.45);
            transform: translateY(-2px);
        }
        .role-option input[type="radio"]:checked + label .r-icon { transform: scale(1.2); }

        /* form group */
        .form-group { margin-bottom: 1.2rem; }

        label:not(.role-option label) {
            display: block;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(212,175,55,0.75);
            margin-bottom: 0.5rem;
        }

        .input-wrapper { position: relative; }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 0.85rem 1rem;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(212,175,55,0.2);
            border-radius: 10px;
            color: var(--text);
            font-family: 'Montserrat', sans-serif;
            font-size: 0.9rem;
            transition: all 0.35s ease;
            outline: none;
        }
        input[type="password"] { padding-right: 3rem; }
        input::placeholder { color: rgba(200,200,200,0.28); }
        input:focus {
            border-color: var(--gold);
            background: rgba(212,175,55,0.05);
            box-shadow: 0 0 0 3px rgba(212,175,55,0.1);
            transform: translateY(-1px);
        }

        .password-toggle {
            position: absolute;
            right: 10px; top: 50%;
            transform: translateY(-50%);
            background: rgba(212,175,55,0.1);
            border: none;
            color: var(--gold);
            cursor: pointer;
            padding: 0.45rem;
            font-size: 0.9rem;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        .password-toggle:hover {
            background: rgba(212,175,55,0.22);
            transform: translateY(-50%) scale(1.1);
        }

        /* submit button */
        .btn-register {
            width: 100%;
            padding: 0.95rem 1.5rem;
            margin-top: 0.5rem;
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft), var(--gold));
            background-size: 300% 300%;
            color: #050505;
            border: none;
            border-radius: 10px;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            cursor: pointer;
            animation: gradientShift 4s ease infinite;
            box-shadow: 0 6px 28px rgba(212,175,55,0.35);
            position: relative;
            overflow: hidden;
            transition: all 0.35s ease;
        }
        .btn-register::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.35), transparent);
            transition: left 0.55s;
        }
        .btn-register:hover::before { left: 100%; }
        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 44px rgba(212,175,55,0.55);
        }
        .btn-register:active { transform: translateY(-1px); }
        .btn-register:disabled { opacity: 0.65; cursor: not-allowed; }
        .btn-register.loading::after {
            content: '';
            position: absolute;
            width: 16px; height: 16px;
            top: 50%; left: 50%;
            margin: -8px 0 0 -8px;
            border: 2px solid #050505;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes gradientShift {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* error */
        .error-message {
            background: rgba(220,38,38,0.1);
            border: 1px solid rgba(220,38,38,0.35);
            border-left: 3px solid #dc2626;
            color: #fecaca;
            padding: 0.8rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.2rem;
            font-size: 0.85rem;
            display: flex; align-items: center; gap: 0.6rem;
            animation: slideIn 0.45s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-14px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* login link */
        .login-link {
            text-align: center;
            margin-top: 1.2rem;
            padding-top: 1.2rem;
            border-top: 1px solid rgba(212,175,55,0.12);
            font-size: 0.82rem;
            color: var(--muted);
        }
        .login-link a {
            color: var(--gold);
            text-decoration: none;
            font-weight: 700;
            position: relative;
            transition: color 0.3s;
        }
        .login-link a::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0;
            width: 0; height: 1px;
            background: var(--gold-soft);
            transition: width 0.3s;
        }
        .login-link a:hover { color: var(--gold-soft); }
        .login-link a:hover::after { width: 100%; }

        /* page footer */
        .page-footer {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            padding: 0.8rem;
            text-align: center;
            font-size: 0.7rem;
            color: rgba(200,200,200,0.3);
            background: linear-gradient(to top, rgba(6,7,10,0.9), transparent);
            z-index: 20;
            letter-spacing: 0.05em;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 860px) {
            body { flex-direction: column; overflow-y: auto; }
            .split-left {
                flex: none;
                width: 100%;
                padding: 2rem 1.5rem 1.5rem;
                border-right: none;
                border-bottom: 1px solid rgba(212,175,55,0.15);
            }
            .split-left::after { display: none; }
            .privilege-list { display: none; }
            .split-right { padding: 1.5rem; }
            .bg-ring { width: 500px; height: 500px; }
        }

        @media (max-width: 480px) {
            .role-selector { grid-template-columns: 1fr 1fr; }
            .brand-name { font-size: 1.3rem; }
        }
    </style>
</head>

<body>

    <!-- BG layers -->
    <div class="bg-ring"></div>
    <div class="bg-grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="stars" id="stars"></div>
    <div class="runes" id="runes"></div>
    <div class="vignette"></div>

    <!-- ── SPLIT LEFT ── -->
    <div class="split-left">
        <div class="brand-panel">
            <img src="/img/maison.png" alt="The Grand Maison Royale" class="brand-logo">

            <div class="brand-name">The Grand Maison<br>Royale</div>
            <div class="brand-tagline">"L'art de vivre à la française"</div>

            <div class="five-stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>

            <div class="ornament">
                <div class="ornament-line"></div>
                <i class="fas fa-crown ornament-icon"></i>
                <div class="ornament-line"></div>
            </div>

            <div class="privilege-list">
                <div class="privilege-item">
                    <div class="privilege-icon"><i class="fas fa-utensils"></i></div>
                    <div class="privilege-text"><strong>Fine Dining Experience</strong><br>pemesanan eksklusif</div>
                </div>
                <div class="privilege-item">
                    <div class="privilege-icon"><i class="fas fa-crown"></i></div>
                    <div class="privilege-text"><strong>Member Privilege</strong><br>Akses menu & penawaran spesial</div>
                </div>
                <div class="privilege-item">
                    <div class="privilege-icon"><i class="fas fa-history"></i></div>
                    <div class="privilege-text"><strong>Riwayat Transaksi</strong><br>Pantau semua pesanan Anda</div>
                </div>
                <div class="privilege-item">
                    <div class="privilege-icon"><i class="fas fa-concierge-bell"></i></div>
                    <div class="privilege-text"><strong>Layanan Premium 24/7</strong><br>Concierge digital siap membantu</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── SPLIT RIGHT: FORM ── -->
    <div class="split-right">
        <div class="form-wrapper">

            <div class="form-header">
                <div class="form-header-top">
                    <div class="form-icon">👑</div>
                    <div class="form-title">Get Started</div>
                </div>
                <div class="form-subtitle">Be part of our luxury dining experience</div>
            </div>

            <div class="shimmer-bar"></div>

            
            <?php if($errors->any()): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <span><?php echo e($errors->first()); ?></span>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('register.post')); ?>">
                <?php echo csrf_field(); ?>

                <!-- Role -->
                <div class="form-group">
                    <span class="role-label">Select Role</span>
                    <div class="role-selector">
                        <div class="role-option">
                            <input type="radio" name="role" id="role-admin" value="admin" required <?php echo e(old('role') == 'admin' ? 'checked' : ''); ?>>
                            <label for="role-admin">
                                <span class="r-icon">👨‍💼</span>
                                <span>Admin</span>
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" name="role" id="role-customer" value="customer" required <?php echo e(old('role') == 'customer' ? 'checked' : ''); ?>>
                            <label for="role-customer">
                                <span class="r-icon">🛍️</span>
                                <span>Customer</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Username -->
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text"
                        id="username"
                        name="username"
                        value="<?php echo e(old('username')); ?>"
                        placeholder="Masukkan username"
                        required
                        autocomplete="username">
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            autocomplete="new-password">
                        <button type="button" class="password-toggle" onclick="togglePassword('password','icon1')">
                            <i class="fas fa-eye" id="icon1"></i>
                        </button>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <div class="input-wrapper">
                        <input type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            required
                            autocomplete="new-password">
                        <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation','icon2')">
                            <i class="fas fa-eye" id="icon2"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-register">Create Account</button>

                <div class="login-link">
                    Already have an account? <a href="<?php echo e(route('login')); ?>">Sign in</a>
                </div>
            </form>
        </div>
    </div>

    <div class="page-footer">
        &copy; 2026 The Grand Maison Royale. All Rights Reserved.
    </div>

    <script>
        /* ── STARS ── */
        const starsEl = document.getElementById('stars');
        for (let i = 0; i < 130; i++) {
            const s = document.createElement('div');
            s.className = 'star';
            const sz = Math.random() * 2.2 + 0.5;
            s.style.cssText = `
                width:${sz}px; height:${sz}px;
                left:${Math.random()*100}%;
                top:${Math.random()*100}%;
                animation-duration:${Math.random()*4+2}s;
                animation-delay:${Math.random()*6}s;
            `;
            starsEl.appendChild(s);
        }

        /* ── FLOATING RUNES (ornamental chars) ── */
        const runesEl = document.getElementById('runes');
        const chars = ['✦','◆','❖','✧','⬡','◈','⟡','❋','✺','⁂','❦','☙','⚜','❧','✾'];
        for (let i = 0; i < 18; i++) {
            const r = document.createElement('div');
            r.className = 'rune';
            r.textContent = chars[Math.floor(Math.random() * chars.length)];
            r.style.cssText = `
                left:${Math.random()*100}%;
                bottom:-60px;
                animation-duration:${Math.random()*20+15}s;
                animation-delay:${Math.random()*18}s;
                font-size:${Math.random()*1.5+0.8}rem;
            `;
            runesEl.appendChild(r);
        }

        /* ── PASSWORD TOGGLE ── */
        function togglePassword(inputId, iconId) {
            const el   = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (el.type === 'password') {
                el.type = 'text';
                icon.classList.replace('fa-eye','fa-eye-slash');
            } else {
                el.type = 'password';
                icon.classList.replace('fa-eye-slash','fa-eye');
            }
        }

        /* ── FORM SUBMIT ── */
        document.querySelector('form').addEventListener('submit', function() {
            const btn = this.querySelector('.btn-register');
            btn.disabled = true;
            btn.classList.add('loading');
            btn.textContent = '';
        });

        /* ── PARALLAX ORBS ── */
        document.addEventListener('mousemove', e => {
            const mx = e.clientX / window.innerWidth;
            const my = e.clientY / window.innerHeight;
            document.querySelectorAll('.orb').forEach((o, i) => {
                const sp = (i + 1) * 16;
                o.style.transform = `translate(${(mx-.5)*sp}px,${(my-.5)*sp}px)`;
            });
        });
    </script>
</body>
</html><?php /**PATH D:\laragon\www\kantin-digital\resources\views/auth/register.blade.php ENDPATH**/ ?>