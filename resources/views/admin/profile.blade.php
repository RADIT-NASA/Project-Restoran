<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Admin - The Grand Maison Royale</title>
    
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

        .btn-back {
            background: rgba(212,175,55,0.1);
            color: var(--gold);
            border: 1px solid rgba(212,175,55,0.3);
            padding: 0.8rem 1.8rem;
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

        /* ===== ALERTS ===== */
        .alert {
            padding: 1.2rem 2rem;
            border-radius: 50px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 600;
            backdrop-filter: blur(5px);
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid #10b981;
            color: #4ade80;
        }

        .alert-error {
            background: rgba(220, 38, 38, 0.15);
            border: 1px solid #dc2626;
            color: #f87171;
        }

        /* ===== CARDS ===== */
        .card {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 40px;
            padding: 2rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7);
            transition: all 0.4s ease;
            animation: fadeInUp 0.8s ease-out;
            margin-bottom: 2rem;
        }

        .card:hover {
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
            margin-bottom: 2rem;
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
            font-size: 1.3rem;
            color: var(--gold);
        }

        .card-header h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gold);
            margin: 0;
        }

        /* ===== INFO TABLE ===== */
        .info-table {
            width: 100%;
        }

        .info-table tr {
            border-bottom: 1px solid rgba(212,175,55,0.1);
            transition: all 0.3s ease;
        }

        .info-table tr:hover {
            background: rgba(212,175,55,0.05);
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
            width: 180px;
        }

        .info-table td:last-child {
            color: var(--text);
            font-weight: 500;
        }

        .badge {
            display: inline-block;
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: black;
            padding: 0.4rem 1.2rem;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.05em;
        }

        .status-aktif {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(16, 185, 129, 0.15);
            color: #4ade80;
            padding: 0.4rem 1.2rem;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        /* ===== FORM STYLES ===== */
        .form-group {
            margin-bottom: 1.8rem;
        }

        .form-label {
            display: block;
            color: var(--gold);
            font-weight: 600;
            margin-bottom: 0.8rem;
            font-size: 0.9rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .form-label i {
            margin-right: 8px;
            color: var(--gold-soft);
        }

        .form-input {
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

        .form-input:focus {
            outline: none;
            border-color: var(--gold);
            background: rgba(0, 0, 0, 0.6);
            box-shadow: 0 0 0 3px rgba(212,175,55,0.1), 0 0 20px rgba(212,175,55,0.2);
            transform: translateY(-2px);
        }

        .form-input::placeholder {
            color: rgba(200,200,200,0.3);
            font-style: italic;
        }

        .form-input[type="file"] {
            padding: 0.8rem 1.5rem;
            cursor: pointer;
        }

        .form-input[type="file"]::file-selector-button {
            background: linear-gradient(135deg, #b8932a, var(--gold));
            color: #050505;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            margin-right: 1rem;
            transition: all 0.3s ease;
        }

        .form-input[type="file"]::file-selector-button:hover {
            background: var(--gold-soft);
            transform: scale(1.05);
        }

        .error-text {
            color: #f87171;
            font-size: 0.85rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .error-text i {
            color: #dc2626;
        }

        /* ===== BACKGROUND PREVIEW ===== */
        .bg-info {
            background: rgba(212,175,55,0.1);
            padding: 1rem 1.5rem;
            border-radius: 20px;
            color: var(--muted);
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            border: 1px solid rgba(212,175,55,0.2);
        }

        .bg-info i {
            color: var(--gold);
            font-size: 1.2rem;
        }

        .bg-preview {
            margin-top: 1.2rem;
            border-radius: 20px;
            overflow: hidden;
            border: 3px solid var(--gold);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .bg-preview img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .bg-preview:hover img {
            transform: scale(1.05);
        }

        /* ===== BUTTONS ===== */
        .btn-submit {
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: #050505;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            box-shadow: 0 4px 20px rgba(212,175,55,0.4);
            position: relative;
            overflow: hidden;
            width: 100%;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(212,175,55,0.7);
        }

        /* ===== GRID ===== */
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin-top: 1rem;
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
        @media (max-width: 992px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .info-table td:first-child {
                width: 120px;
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
            <i class="fas fa-user-shield"></i>
            <h1>Profil Admin</h1>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Dashboard
        </a>
    </nav>

    <div class="container">
        <!-- Page Title -->
        <div class="page-title-wrapper">
            <div class="gold-bar"></div>
            <h1 class="page-title">Pengaturan Akun</h1>
            <p class="page-subtitle">✦ Kelola informasi profil dan keamanan ✦</p>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        <!-- Error Message -->
        @if($errors->has('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ $errors->first('error') }}</span>
        </div>
        @endif

        <!-- Info Akun Card -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h3>Informasi Akun</h3>
            </div>
            <table class="info-table">
                <tr>
                    <td>Nama Lengkap</td>
                    <td><strong style="color: var(--gold); font-size: 1.1rem;">{{ $admin->name }}</strong></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td>{{ $admin->username }}</td>
                </tr>
                <tr>
                    <td>Role</td>
                    <td><span class="badge">{{ strtoupper($admin->role) }}</span></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td><span class="status-aktif"><i class="fas fa-check-circle"></i> Aktif</span></td>
                </tr>
                <tr>
                    <td>Terdaftar Sejak</td>
                    <td>{{ $admin->created_at->format('d M Y') }}</td>
                </tr>
            </table>
        </div>

        <!-- Grid 2 Kolom -->
        <div class="settings-grid">
            <!-- Background Beranda Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <h3>Background Beranda</h3>
                </div>

                <div class="bg-info">
                    <i class="fas fa-info-circle"></i> 
                    Upload gambar background untuk halaman beranda customer. Format: JPG, PNG, WEBP (max. 5MB)
                </div>

                <!-- Preview Background Saat Ini -->
                @if($currentBackground && $currentBackground !== 'default-bg.jpg')
                <div class="bg-preview">
                    <img src="{{ asset('images/backgrounds/' . $currentBackground) }}" alt="Current Background">
                </div>
                @endif

                <form method="POST" action="{{ route('admin.profile.updateBackground') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-cloud-upload-alt"></i> Pilih Gambar Baru
                        </label>
                        <input 
                            type="file" 
                            name="background_image" 
                            class="form-input" 
                            accept="image/jpeg,image/jpg,image/png,image/webp"
                            required
                            onchange="previewBackground(event)"
                        >
                        @error('background_image')
                        <div class="error-text">
                            <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Preview Upload Baru -->
                    <div id="newPreview" class="bg-preview" style="display: none;">
                        <img id="previewImg" src="" alt="Preview">
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-upload"></i> Upload Background
                    </button>
                </form>
            </div>

            <!-- Ubah Password Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <h3>Ubah Password</h3>
                </div>
                
                <form method="POST" action="{{ route('admin.profile.updatePassword') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i> Password Lama
                        </label>
                        <input 
                            type="password" 
                            name="current_password" 
                            class="form-input" 
                            placeholder="Masukkan password lama"
                            required
                        >
                        @error('current_password')
                        <div class="error-text">
                            <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i> Password Baru
                        </label>
                        <input 
                            type="password" 
                            name="new_password" 
                            class="form-input" 
                            placeholder="Masukkan password baru (min. 5 karakter)"
                            required
                        >
                        @error('new_password')
                        <div class="error-text">
                            <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-check-circle"></i> Konfirmasi Password Baru
                        </label>
                        <input 
                            type="password" 
                            name="new_password_confirmation" 
                            class="form-input" 
                            placeholder="Masukkan ulang password baru"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Simpan Password
                    </button>
                </form>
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

        function previewBackground(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('newPreview').style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>