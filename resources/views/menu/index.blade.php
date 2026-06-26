<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Menu | Admin - The Grand Maison Royale</title>
    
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

        .back-btn {
            background: rgba(212,175,55,0.1);
            color: var(--gold);
            border: 1px solid rgba(212,175,55,0.3);
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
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

        .user-name {
            color: var(--text);
            font-weight: 600;
            font-size: 0.95rem;
            background: rgba(212,175,55,0.1);
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            border: 1px solid rgba(212,175,55,0.3);
        }

        .logout-btn {
            background: linear-gradient(135deg, #8B0000, #4A0404);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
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

        /* ===== HEADER CARD ===== */
        .header-card {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 40px;
            padding: 2rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .header-title {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-icon {
            width: 60px;
            height: 60px;
            background: rgba(212,175,55,0.1);
            border: 2px solid rgba(212,175,55,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: var(--gold);
        }

        .header-title h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--gold);
            margin: 0;
        }

        .btn-add {
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: #050505;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            box-shadow: 0 4px 20px rgba(212,175,55,0.4);
            position: relative;
            overflow: hidden;
        }

        .btn-add::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-add:hover::before {
            left: 100%;
        }

        .btn-add:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(212,175,55,0.6);
        }

        /* ===== ALERT ===== */
        .alert {
            background: rgba(16, 185, 129, 0.1);
            backdrop-filter: blur(5px);
            border: 1px solid #10b981;
            color: #10b981;
            padding: 1.2rem 2rem;
            border-radius: 50px;
            margin-bottom: 2rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            box-shadow: 0 5px 20px rgba(16,185,129,0.2);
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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: rgba(212,175,55,0.15);
        }

        thead th {
            color: var(--gold);
            font-weight: 700;
            padding: 1.2rem 1rem;
            text-align: center;
            font-size: 0.9rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            border-bottom: 2px solid var(--gold);
        }

        tbody tr {
            border-bottom: 1px solid rgba(212,175,55,0.1);
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: rgba(212,175,55,0.05);
            transform: scale(1.01);
        }

        tbody td {
            padding: 1.2rem 1rem;
            text-align: center;
            vertical-align: middle;
        }

        .menu-image {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 15px;
            border: 2px solid var(--gold);
            box-shadow: 0 5px 15px rgba(0,0,0,0.5);
        }

        .no-image {
            color: var(--muted);
            font-style: italic;
        }

        .menu-name {
            font-weight: 600;
            color: var(--gold);
            font-size: 1.1rem;
        }

        .menu-category {
            color: var(--muted);
            font-size: 0.95rem;
        }

        .menu-price {
            color: var(--gold-soft);
            font-weight: 700;
            font-size: 1.2rem;
            font-family: 'Cormorant Garamond', serif;
        }

        .action-buttons {
            display: flex;
            gap: 0.8rem;
            justify-content: center;
        }

        .btn-edit {
            background: linear-gradient(135deg, #b8932a, var(--gold));
            color: #050505;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            box-shadow: 0 4px 10px rgba(212,175,55,0.3);
        }

        .btn-edit:hover {
            background: var(--gold-soft);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(212,175,55,0.5);
        }

        .btn-delete {
            background: linear-gradient(135deg, #8B0000, #4A0404);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            box-shadow: 0 4px 10px rgba(139,0,0,0.3);
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #A52A2A, #8B0000);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(139,0,0,0.5);
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--muted);
            font-size: 1.1rem;
        }

        .empty-state i {
            font-size: 4rem;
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

        .footer-date {
            margin-top: 0.5rem;
            color: rgba(212,175,55,0.3);
            font-size: 0.8rem;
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

            .navbar-user {
                flex-wrap: wrap;
                justify-content: center;
            }

            .header-card {
                flex-direction: column;
                gap: 1.5rem;
                text-align: center;
            }

            .header-title {
                flex-direction: column;
            }

            .page-title {
                font-size: 2rem;
            }

            .action-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }

            thead th, tbody td {
                padding: 0.8rem 0.5rem;
                font-size: 0.85rem;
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
            <a href="{{ route('admin.dashboard') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Dashboard
            </a>
            <span class="user-name">
                <i class="fas fa-user-circle" style="margin-right: 8px;"></i>
                {{ Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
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
            <h1 class="page-title">Manajemen Menu</h1>
            <p class="page-subtitle">✦ Kelola hidangan eksklusif The Grand Maison Royale ✦</p>
        </div>

        <!-- Header Card -->
        <div class="header-card">
            <div class="header-title">
                <div class="header-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h2>Kelola Menu Kantin</h2>
            </div>
            <a href="{{ route('admin.menu.create') }}" class="btn-add">
                <i class="fas fa-plus-circle"></i>
                Tambah Menu Baru
            </a>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
            <div class="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Table Card -->
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th width="100px">Gambar</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th width="220px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menus as $menu)
                    <tr>
                        <td>
                            @if($menu->gambar && file_exists(public_path('images/menu/' . $menu->gambar)))
                                <img src="{{ asset('images/menu/' . $menu->gambar) }}" class="menu-image" alt="{{ $menu->nama_menu }}">
                            @else
                                <span class="no-image">-</span>
                            @endif
                        </td>
                        <td class="menu-name">{{ $menu->nama_menu }}</td>
                        <td class="menu-category">{{ $menu->kategori ?? '-' }}</td>
                        <td class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.menu.edit', $menu->id_menu) }}" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" class="btn-delete"
                                    data-action="{{ route('admin.menu.destroy', $menu->id_menu) }}"
                                    data-nama="{{ $menu->nama_menu }}"
                                    onclick="hapusMenu(this)">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="fas fa-utensils"></i>
                            <p>Belum ada menu tersedia</p>
                            <a href="{{ route('admin.menu.create') }}" style="color: var(--gold); text-decoration: none; font-weight: 600;">
                                Tambah menu sekarang →
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Form hapus tersembunyi -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 The Grand Maison Royale. All Rights Reserved.</p>
        <div class="footer-date">
            {{ now()->format('l, F j, Y') }}
        </div>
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

        // Hapus menu dengan konfirmasi
        function hapusMenu(btn) {
            const nama = btn.dataset.nama;
            const action = btn.dataset.action;

            showConfirm(`Yakin ingin menghapus menu "${nama}"?`, function() {
                const form = document.getElementById('deleteForm');
                form.action = action;
                form.submit();
            }, {
                title: 'Hapus Menu',
                icon: '🍽️',
                confirmText: 'Ya, Hapus',
                cancelText: 'Batal'
            });
        }
    </script>
</body>
</html>