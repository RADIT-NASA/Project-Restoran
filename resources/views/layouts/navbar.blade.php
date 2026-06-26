{{-- resources/views/layouts/navbar.blade.php --}}
@php
    $currentRoute = request()->route()->getName();
@endphp

<!-- Navbar -->
<header>
    <div class="navbar">
        <nav class="nav-links">
            <a href="{{ route('home') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('menu.pembeli') }}" class="nav-link {{ request()->is('menu') ? 'active' : '' }}">Menu</a>
            <a href="{{ route('tentang') }}" class="nav-link {{ request()->is('tentang') ? 'active' : '' }}">Tentang</a>
            <a href="{{ route('kontak') }}" class="nav-link {{ request()->is('kontak') ? 'active' : '' }}">Kontak</a>
            
            @auth
                {{-- Tampilkan menu Pesanan hanya untuk yang sudah login --}}
                <a href="{{ route('pesanan.index') }}" class="nav-link {{ request()->is('pesanan') ? 'active' : '' }}">Pesanan</a>
            @endauth
        </nav>

        <div class="logo">
            <img src="/img/maison.png" alt="The Grand Maison Royale" />
            <h1>The Grand Maison Royale</h1>
        </div>

        <div class="user-menu">
            @guest
                {{-- Tampilan untuk GUEST --}}
                <span class="guest-badge">
                    <i class="fas fa-user"></i> Guest
                </span>
                <a href="{{ route('login') }}" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="{{ route('register') }}" class="btn-register">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            @else
                {{-- Tampilan untuk USER yang sudah login --}}
                <span class="user-name">
                    <i class="fas fa-user-circle"></i>
                    {{ Auth::user()->name }}
                </span>
                
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn-admin">
                        <i class="fas fa-crown"></i> Admin
                    </a>
                @endif
                
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            @endguest
        </div>
    </div>
</header>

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

    header {
        position: sticky;
        top: 0;
        z-index: 100;
        padding: 1rem 2rem;
        background: rgba(10,11,14,0.85);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(212,175,55,0.25);
        box-shadow: 0 5px 30px rgba(0,0,0,0.3);
    }

    .navbar {
        display: flex;
        justify-content: space-between;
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

    .logo {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .logo img {
        height: 50px;
        width: auto;
        filter: drop-shadow(0 4px 15px rgba(212,175,55,0.5));
        transition: all 0.3s ease;
    }

    .logo:hover img {
        filter: drop-shadow(0 6px 20px rgba(212,175,55,0.8));
        transform: scale(1.02);
    }

    .logo h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--gold), var(--gold-soft));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: 0.03em;
        margin: 0;
    }

    .user-menu {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .guest-badge {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(212,175,55,0.1);
        border: 1px solid rgba(212,175,55,0.3);
        padding: 0.5rem 1.2rem;
        border-radius: 40px;
        color: var(--muted);
        font-size: 0.9rem;
    }

    .guest-badge i {
        color: var(--gold);
    }

    .user-name {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(212,175,55,0.15);
        border: 1px solid rgba(212,175,55,0.4);
        padding: 0.5rem 1.5rem;
        border-radius: 40px;
        color: var(--gold);
        font-weight: 600;
        font-size: 0.9rem;
    }

    .user-name i {
        font-size: 1.1rem;
    }

    .btn-login, .btn-register, .btn-admin, .btn-logout {
        padding: 0.5rem 1.5rem;
        border-radius: 40px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
        cursor: pointer;
    }

    .btn-login {
        background: transparent;
        color: var(--text);
        border: 1px solid rgba(212,175,55,0.4);
    }

    .btn-login:hover {
        background: rgba(212,175,55,0.1);
        color: var(--gold);
        transform: translateY(-2px);
    }

    .btn-register {
        background: linear-gradient(135deg, #b8932a, var(--gold));
        color: black;
        box-shadow: 0 4px 15px rgba(212,175,55,0.3);
    }

    .btn-register:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(212,175,55,0.5);
    }

    .btn-admin {
        background: linear-gradient(135deg, #8B0000, #4A0404);
        color: white;
        box-shadow: 0 4px 15px rgba(139,0,0,0.3);
    }

    .btn-admin:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(139,0,0,0.5);
    }

    .btn-logout {
        background: linear-gradient(135deg, #8B0000, #4A0404);
        color: white;
        box-shadow: 0 4px 15px rgba(139,0,0,0.3);
    }

    .btn-logout:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(139,0,0,0.5);
    }

    @media (max-width: 992px) {
        .navbar {
            flex-direction: column;
        }
        
        .logo h1 {
            font-size: 1.2rem;
        }
        
        .user-menu {
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        header {
            padding: 1rem;
        }
        
        .nav-links {
            justify-content: center;
        }
        
        .logo img {
            height: 40px;
        }
    }
</style>