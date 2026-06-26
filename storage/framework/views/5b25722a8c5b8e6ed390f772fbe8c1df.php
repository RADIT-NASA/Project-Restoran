<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Pesanan - The Grand Maison Royale</title>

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
            margin: 2rem 0 3rem;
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 1.5rem 3rem;
            position: relative;
            z-index: 10;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 2px dashed rgba(212, 175, 55, 0.4);
            border-radius: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 0.8s ease-out;
        }

        .empty-state i {
            font-size: 5rem;
            color: var(--gold);
            margin-bottom: 1.5rem;
            opacity: 0.8;
            animation: floatIcon 3s ease-in-out infinite;
        }

        @keyframes floatIcon {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .empty-state h3 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--gold);
            font-size: 2rem;
            margin-bottom: 0.75rem;
        }

        .empty-state p {
            color: var(--muted);
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        .btn-empty {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: #050505;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(212,175,55,0.4);
            position: relative;
            overflow: hidden;
        }

        .btn-empty::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-empty:hover::before {
            left: 100%;
        }

        .btn-empty:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(212,175,55,0.6);
        }

        /* ===== ORDER TABLE ===== */
        .order-table {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 40px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7);
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .order-item {
            padding: 1.75rem;
            border-bottom: 1px solid rgba(212,175,55,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item:hover {
            background: rgba(212,175,55,0.05);
            transform: translateX(5px);
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--gold);
            margin-bottom: 0.5rem;
        }

        .item-price {
            color: var(--muted);
            font-size: 0.95rem;
        }

        .item-price i {
            color: var(--gold);
            margin-right: 5px;
        }

        .item-controls {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .qty-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: rgba(0, 0, 0, 0.4);
            padding: 0.5rem 1rem;
            border-radius: 40px;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        .qty-btn {
            background: linear-gradient(135deg, #b8932a, var(--gold));
            color: black;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.3rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(212, 175, 55, 0.4);
        }

        .qty-btn:hover {
            background: var(--gold-soft);
            transform: scale(1.15);
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.6);
        }

        .qty-display {
            min-width: 40px;
            text-align: center;
            font-weight: bold;
            color: var(--gold);
            font-size: 1.25rem;
        }

        .item-subtotal {
            min-width: 130px;
            text-align: right;
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--gold);
            font-family: 'Cormorant Garamond', serif;
        }

        .delete-btn {
            background: linear-gradient(135deg, #8B0000, #4A0404);
            color: white;
            border: none;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(139,0,0,0.4);
        }

        .delete-btn:hover {
            background: linear-gradient(135deg, #A52A2A, #8B0000);
            transform: scale(1.15) rotate(5deg);
            box-shadow: 0 4px 15px rgba(139,0,0,0.6);
        }

        /* ===== ACTION BUTTONS ===== */
        .action-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .btn {
            padding: 1rem 2.5rem;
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

        .btn-pay {
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: black;
        }

        .btn-pay:hover {
            background: var(--gold-soft);
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(212, 175, 55, 0.7);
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
            
            .order-item {
                flex-direction: column;
                gap: 1.5rem;
                align-items: flex-start;
                padding: 1.5rem;
            }
            
            .item-controls {
                width: 100%;
                flex-wrap: wrap;
                gap: 1rem;
            }
            
            .qty-controls {
                flex: 1;
            }
            
            .item-subtotal {
                min-width: auto;
                text-align: left;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .toast {
                left: 20px;
                right: 20px;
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

    <!-- Header -->
    <header>
        <div class="navbar">
            <nav class="nav-links">
                <a href="/" class="nav-link">Beranda</a>
                <a href="/menu" class="nav-link">Menu</a>
                <a href="/tentang" class="nav-link">Tentang</a>
                <a href="/kontak" class="nav-link">Kontak</a>
                <a href="/pesanan" class="nav-link active">Pesanan</a>
            </nav>
        </div>
    </header>

    <!-- Page Title -->
    <div class="page-title-wrapper">
        <div class="gold-bar"></div>
        <h1 class="page-title">Pesanan Anda</h1>
        <p class="page-subtitle">✦ Fine Dining Experience ✦</p>
    </div>

    <!-- Main Content -->
    <div class="content">
        <!-- Empty State -->
        <div id="emptyState" class="empty-state">
            <i class="fas fa-utensils"></i>
            <h3>Belum Ada Pesanan</h3>
            <p>Yuk, pilih menu favorit Anda dari koleksi eksklusif kami</p>
            <a href="/menu" class="btn-empty">
                <i class="fas fa-shopping-cart" style="margin-right: 10px;"></i> Lihat Menu
            </a>
        </div>

        <!-- Order List (hidden by default) -->
        <div id="orderList" style="display: none;">
            <div class="order-table" id="orderTable"></div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="/menu" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i> Tambah Menu
                </a>
                <button class="btn btn-pay" onclick="goToPayment()">
                    Bayar Sekarang <i class="fas fa-arrow-right"></i>
                </button>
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

        document.addEventListener('DOMContentLoaded', function() {
            loadCartData();
        });

        function formatCurrency(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
        }

        function showToast(message, isError = false) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.remove('error');
            if (isError) toast.classList.add('error');
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 2500);
        }

        async function loadCartData() {
            try {
                const response = await fetch('/pesanan', {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });

                if (!response.ok) throw new Error('Gagal memuat data');

                const data = await response.json();

                if (data.pesanan.length === 0) {
                    document.getElementById('emptyState').style.display = 'block';
                    document.getElementById('orderList').style.display = 'none';
                    return;
                }

                document.getElementById('emptyState').style.display = 'none';
                document.getElementById('orderList').style.display = 'block';

                const orderTable = document.getElementById('orderTable');
                orderTable.innerHTML = '';
                data.pesanan.forEach(item => orderTable.appendChild(createOrderItem(item)));
                
            } catch (error) {
                console.error('Error:', error);
                showToast('Gagal memuat pesanan', true);
            }
        }

        function createOrderItem(item) {
            const div = document.createElement('div');
            div.className = 'order-item';
            div.id = `item-${item.id_pesanan}`;
            div.innerHTML = `
                <div class="item-info">
                    <div class="item-name">${item.menu.nama}</div>
                    <div class="item-price"><i class="fas fa-tag"></i> ${formatCurrency(item.menu.harga)} / porsi</div>
                </div>
                <div class="item-controls">
                    <div class="qty-controls">
                        <button class="qty-btn" onclick="updateQty(${item.id_pesanan}, 'decrement')">−</button>
                        <span class="qty-display" id="qty-${item.id_pesanan}">${item.jumlah}</span>
                        <button class="qty-btn" onclick="updateQty(${item.id_pesanan}, 'increment')">+</button>
                    </div>
                    <div class="item-subtotal" id="subtotal-${item.id_pesanan}">${formatCurrency(item.total_harga)}</div>
                    <button class="delete-btn" onclick="deleteItem(${item.id_pesanan}, '${item.menu.nama}')" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
            return div;
        }

        async function updateQty(pesananId, action) {
            try {
                const response = await fetch(`/pesanan/${pesananId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ action: action })
                });

                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Gagal update pesanan');

                if (data.deleted) {
                    document.getElementById(`item-${pesananId}`).remove();
                    showToast(data.message);
                    const orderTable = document.getElementById('orderTable');
                    if (orderTable.children.length === 0) loadCartData();
                    return;
                }

                document.getElementById(`qty-${pesananId}`).textContent = data.pesanan.jumlah;
                document.getElementById(`subtotal-${pesananId}`).textContent = formatCurrency(data.pesanan.total_harga);
                showToast(data.message);
                
            } catch (error) {
                console.error('Error:', error);
                showToast(error.message, true);
            }
        }

        function deleteItem(pesananId, namaMenu) {
            showConfirm(`Hapus "${namaMenu}" dari pesanan?`, async function() {
                try {
                    const response = await fetch(`/pesanan/${pesananId}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                    });

                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || 'Gagal menghapus pesanan');

                    document.getElementById(`item-${pesananId}`).remove();
                    showToast(data.message);

                    const orderTable = document.getElementById('orderTable');
                    if (orderTable.children.length === 0) loadCartData();
                    
                } catch (error) {
                    console.error('Error:', error);
                    showToast(error.message, true);
                }
            }, {
                title: 'Hapus Menu',
                icon: '🍽️',
                confirmText: 'Ya, Hapus',
                cancelText: 'Batal'
            });
        }

        async function goToPayment() {
            try {
                const response = await fetch('/pesanan/total', {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });

                const data = await response.json();
                if (data.total === 0) { showToast('Keranjang kosong!', true); return; }

                showToast('Menuju pembayaran...');
                setTimeout(() => { window.location.href = '/pembayaran'; }, 500);
            } catch (error) {
                console.error('Error:', error);
                showToast('Gagal memproses pembayaran', true);
            }
        }
    </script>

</body>

</html><?php /**PATH D:\laragon\www\kantin-digital\resources\views/pesanan.blade.php ENDPATH**/ ?>