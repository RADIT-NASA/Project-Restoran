{{-- resources/views/menu/edit.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Menu - The Grand Maison Royale</title>
    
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

        /* ===== MAIN CONTAINER ===== */
        .container {
            max-width: 800px;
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

        /* ===== FORM CARD ===== */
        .form-card {
            background: rgba(17, 19, 22, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(212,175,55,0.25);
            border-radius: 40px;
            padding: 2.5rem;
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

        .card-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid rgba(212,175,55,0.3);
            padding-bottom: 1rem;
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background: rgba(212,175,55,0.1);
            border: 2px solid rgba(212,175,55,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--gold);
        }

        .card-header h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--gold);
            margin: 0;
        }

        /* ===== ALERT ===== */
        .alert {
            background: rgba(220, 38, 38, 0.1);
            backdrop-filter: blur(5px);
            border: 1px solid #dc2626;
            color: #fecaca;
            padding: 1.2rem 2rem;
            border-radius: 50px;
            margin-bottom: 2rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            box-shadow: 0 5px 20px rgba(220,38,38,0.2);
        }

        .alert i {
            font-size: 1.2rem;
        }

        .alert ul {
            margin: 0;
            padding-left: 1.5rem;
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

        .form-control, .form-select {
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

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: var(--gold);
            background: rgba(0, 0, 0, 0.6);
            box-shadow: 0 0 0 3px rgba(212,175,55,0.1), 0 0 20px rgba(212,175,55,0.2);
            transform: translateY(-2px);
        }

        .form-control::placeholder, .form-select::placeholder {
            color: rgba(200,200,200,0.3);
            font-style: italic;
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23d4af37'%3e%3cpath d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1.5rem center;
            background-size: 1.5rem;
        }

        .form-select option {
            background-color: #1a1c20;
            color: var(--text);
            padding: 1rem;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
            padding: 1rem 1.5rem;
            background: rgba(212,175,55,0.05);
            border-radius: 20px;
            border: 1px solid rgba(212,175,55,0.2);
        }

        .form-check-input {
            width: 22px;
            height: 22px;
            cursor: pointer;
            accent-color: var(--gold);
        }

        .form-check-label {
            color: var(--text);
            font-weight: 500;
            cursor: pointer;
        }

        .form-check-label strong {
            color: var(--gold);
        }

        .text-muted {
            color: var(--muted) !important;
            font-size: 0.85rem;
            margin-top: 0.5rem;
            display: block;
        }

        /* ===== FILE INPUT ===== */
        .file-input-wrapper {
            position: relative;
        }

        .form-control[type="file"] {
            padding: 0.8rem 1.5rem;
        }

        .form-control[type="file"]::file-selector-button {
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

        .form-control[type="file"]::file-selector-button:hover {
            background: var(--gold-soft);
            transform: scale(1.05);
        }

        .preview-img {
            max-width: 200px;
            margin-top: 1rem;
            border-radius: 20px;
            border: 3px solid var(--gold);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            transition: all 0.3s ease;
        }

        .preview-img:hover {
            transform: scale(1.05);
        }

        .current-image {
            margin: 1rem 0;
            padding: 1rem;
            background: rgba(212,175,55,0.05);
            border-radius: 20px;
            border: 1px dashed rgba(212,175,55,0.3);
        }

        .current-image p {
            color: var(--gold);
            margin-bottom: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .current-image p i {
            color: var(--gold-soft);
        }

        /* ===== ACTION BUTTONS ===== */
        .action-buttons {
            display: flex;
            gap: 1.5rem;
            margin-top: 2.5rem;
        }

        .btn {
            flex: 1;
            padding: 1.2rem 2rem;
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
            gap: 0.8rem;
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

        .btn-secondary {
            background: transparent;
            color: var(--text);
            border: 2px solid var(--gold);
        }

        .btn-secondary:hover {
            background: var(--gold);
            color: black;
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(212,175,55,0.5);
        }

        .btn-gold {
            background: linear-gradient(135deg, #b8932a, var(--gold), var(--gold-soft));
            color: #050505;
        }

        .btn-gold:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(212,175,55,0.7);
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
            .container {
                padding: 1rem;
            }
            
            .form-card {
                padding: 1.5rem;
            }
            
            .card-header h2 {
                font-size: 1.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .page-title {
                font-size: 2rem;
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

    <div class="container">
        <!-- Page Title -->
        <div class="page-title-wrapper">
            <div class="gold-bar"></div>
            <h1 class="page-title">Edit Menu</h1>
            <p class="page-subtitle">✦ Perbarui detail hidangan eksklusif ✦</p>
        </div>

        {{-- Pesan error --}}
        @if ($errors->any())
            <div class="alert">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form edit menu --}}
        <div class="form-card">
            <div class="card-header">
                <div class="card-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <h2>Edit Menu</h2>
            </div>

            <form action="{{ route('admin.menu.update', $menu->id_menu) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_menu" class="form-label">
                        <i class="fas fa-tag"></i> Nama Menu
                    </label>
                    <input type="text" name="nama_menu" id="nama_menu" class="form-control" 
                           value="{{ old('nama_menu', $menu->nama) }}" placeholder="Masukkan nama menu" required>
                </div>

                <div class="form-group">
                    <label for="harga_display" class="form-label">
                        <i class="fas fa-coins"></i> Harga
                    </label>
                    <input type="text" name="harga_display" id="harga_display" class="form-control" 
                           value="{{ old('harga_display', 'Rp ' . number_format($menu->harga, 0, ',', '.')) }}" 
                           placeholder="Masukkan harga" required oninput="formatRupiah(this)">
                    <input type="hidden" name="harga" id="harga" value="{{ old('harga', $menu->harga) }}">
                </div>

                <div class="form-group">
                    <label for="kategori" class="form-label">
                        <i class="fas fa-list"></i> Kategori
                    </label>
                    <select name="kategori" id="kategori" class="form-select" required>
                        <option value="" disabled>Pilih Kategori</option>
                        <option value="Daging" {{ old('kategori', $menu->kategori) == 'Daging' ? 'selected' : '' }}>🍖 Daging</option>
                        <option value="Chinese Food" {{ old('kategori', $menu->kategori) == 'Chinese Food' ? 'selected' : '' }}>🐉 Chinese Food</option>
                        <option value="Indonesian Food" {{ old('kategori', $menu->kategori) == 'Indonesian Food' ? 'selected' : '' }}>🍃 Indonesian Food</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="deskripsi" class="form-label">
                        <i class="fas fa-align-left"></i> Deskripsi Menu
                    </label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" 
                              placeholder="Masukkan deskripsi menu, bahan-bahan, cara memasak, dll...">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                    <small class="text-muted"><i class="fas fa-info-circle"></i> Opsional - Jelaskan tentang menu ini</small>
                </div>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="stok_tersedia" id="stok_tersedia" value="1" {{ old('stok_tersedia', $menu->stok_tersedia) ? 'checked' : '' }}>
                    <label class="form-check-label" for="stok_tersedia">
                        <strong><i class="fas fa-check-circle"></i> Stok Tersedia</strong> (Centang jika menu tersedia, hilangkan centang jika habis)
                    </label>
                </div>

                <div class="form-group">
                    <label for="gambar" class="form-label">
                        <i class="fas fa-image"></i> Gambar Menu
                    </label>
                    <div class="file-input-wrapper">
                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*" onchange="previewImage(event)">
                    </div>

                    {{-- Gambar Lama --}}
                    @if($menu->gambar)
                        <div class="current-image">
                            <p><i class="fas fa-image"></i> Gambar saat ini:</p>
                            <img src="{{ asset('images/menu/' . $menu->gambar) }}" id="currentImage" class="preview-img" alt="Gambar Lama">
                        </div>
                    @endif

                    {{-- Preview Gambar Baru --}}
                    <img id="preview" class="preview-img" style="display:none;" alt="Preview Gambar Baru">
                </div>

                <div class="action-buttons">
                    <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-gold">
                        <i class="fas fa-save"></i> Update Menu
                    </button>
                </div>
            </form>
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

        // Preview Gambar
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview');
            const currentImage = document.getElementById('currentImage');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (currentImage) {
                        currentImage.style.opacity = '0.5';
                        currentImage.style.filter = 'grayscale(0.5)';
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Format Rupiah otomatis
        function formatRupiah(input) {
            let nilai = input.value.replace(/[^\d]/g, '');
            document.getElementById('harga').value = nilai;
            
            if (nilai) {
                input.value = 'Rp ' + nilai.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            } else {
                input.value = '';
            }
        }
    </script>

</body>
</html>