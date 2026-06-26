<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Menu - The Grand Maison Royale</title>
  <meta name="csrf-token" content="your-csrf-token-here">

  <!-- jQuery CDN harus dimuat SEBELUM script yang menggunakannya -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

  <style>
    /* CSS Variables untuk konsistensi */
    :root {
      --bg: #0b0b0c;
      --bg-soft: #111316;
      --text: #f3f4f6;
      --muted: #c8c8c8;
      --gold: #d4af37;
      --gold-soft: #f3d98b;
      --shadow: 0 10px 30px rgba(0, 0, 0, .35);
    }

    html, body {
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--bg);
      color: var(--text);
    }

    header {
      background-color: var(--bg);
      border-bottom: 2px solid var(--gold);
      transition: all 0.18s ease;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
    }

    .nav-links {
      display: flex;
      gap: 1.5rem;
    }

    .nav-link {
      position: relative;
      padding: 0.75rem 1.5rem;
      color: var(--text);
      text-decoration: none;
      font-weight: 600;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 8px;
      transition: all 0.18s ease;
    }

    .nav-link:hover {
      background: var(--gold);
      color: black;
      box-shadow: var(--shadow);
    }

    /* Active state untuk halaman menu */
    .nav-link.active {
      background: var(--gold);
      color: black;
    }

    .logo {
      display: flex;
      align-items: center;
      margin-left: auto;
    }

    .logo img {
      height: 70px;
      margin-right: 10px;
    }

    .logo h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.5rem;
      color: var(--gold);
      margin: 0;
    }

    .toast {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background-color: #d4af37;
      color: black;
      padding: 12px 20px;
      border-radius: 8px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, .3);
      opacity: 0;
      transform: translateY(50px);
      transition: all 0.4s ease;
      z-index: 100;
    }

    .toast.show {
      opacity: 1;
      transform: translateY(0);
    }

    .toast.error {
      background-color: #dc2626;
      color: white;
    }

    .loading {
      pointer-events: none;
      opacity: 0.7;
    }

    /* Gambar persegi */
    .menu-image {
      width: 100%;
      aspect-ratio: 16 / 9;
      object-fit: cover;
    }

    /* Responsive design improvements */
    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        gap: 1rem;
        padding: 1rem;
      }
      
      .nav-links {
        flex-wrap: wrap;
        justify-content: center;
      }
      
      .logo h1 {
        font-size: 1.8rem;
      }
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <header>
    <div class="navbar">
      <nav class="nav-links">
        <!-- Ganti href="#" dengan URL yang sesuai -->
        <a href="/" class="nav-link">Beranda</a>
        <a href="/menu" class="nav-link active">Menu</a>
        <a href="/tentang" class="nav-link">Tentang</a>
        <a href="/kontak" class="nav-link">Kontak</a>
        <a href="/pesanan" class="nav-link">Pesanan</a>
      </nav>

      <div class="logo">
        <img src="img/maison.png" alt="maison" />
        <h1>The Grand Maison Royale</h1>
      </div>
    </div>
  </header>

  <!-- Menu Section -->
  <section class="py-16 px-6 relative bg-cover bg-center" style="background-image: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');">
    <div class="container mx-auto relative z-10">
      <h2 class="text-3xl md:text-4xl font-bold text-yellow-400 mb-10 text-center">MENU</h2>

      <!-- Makanan -->
      <h3 class="text-2xl font-semibold text-yellow-300 mb-6">Makanan</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 gap-8 mb-12">

        <!-- Menu Item 1 -->
        <div class="bg-gray-900 bg-opacity-90 rounded-lg overflow-hidden shadow-lg">
          <img src="img/seafood.avif" alt="kepiting" class="menu-image">
          <div class="p-4">
            <h3 class="text-xl font-semibold text-yellow-400">Udang</h3>
            <p class="text-gray-300 text-sm mt-2">Nkmati gigitan kenyal manis yang melebur di lidah, kelezatan laut yang tak terlupakan.</p>
            <div class="flex justify-between items-center mt-4">
              <span class="text-yellow-300 font-bold">Rp 274.000</span>
              <div class="flex items-center">
                <button class="bg-yellow-400 text-black px-2 py-1 rounded hover:bg-yellow-300" onclick="updateQuantity('quantity-Kepiting',1)">+</button>
                <input type="number" id="quantity-Kepiting" value="0" min="0" class="w-16 text-center mx-2 bg-gray-800 text-yellow-300" readonly>
                <button class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-500" onclick="updateQuantity('quantity-Kepiting',-1)">-</button>
                <button class="bg-yellow-400 text-black px-3 py-1 rounded hover:bg-yellow-300 text-sm font-medium ml-2" onclick="addToCart('Udang',274000,'quantity-Kepiting')"><i class="fas fa-shopping-cart"></i> Pesan</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Menu Item 2 -->
        <div class="bg-gray-900 bg-opacity-90 rounded-lg overflow-hidden shadow-lg">
          <img src="img/nasi goreng.jpeg" alt="Nasi Goreng Jawa" class="menu-image">
          <div class="p-4">
            <h3 class="text-xl font-semibold text-yellow-400">Nasi Goreng Jawa</h3>
            <p class="text-gray-300 text-lg mt-2 leading-relaxed">Cicipi nasi yang smoky, gurih manis, dan sedikit pedas, dimasak sempurna dengan bumbu rahasia warisan.</p>
            <div class="flex justify-between items-center mt-4">
              <span class="text-yellow-300 font-bold">Rp 30.000</span>
              <div class="flex items-center">
                <button class="bg-yellow-400 text-black px-2 py-1 rounded hover:bg-yellow-300" onclick="updateQuantity('quantity-Tomahawk',1)">+</button>
                <input type="number" id="quantity-Tomahawk" value="0" min="0" class="w-16 text-center mx-2 bg-gray-800 text-yellow-300" readonly>
                <button class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-500" onclick="updateQuantity('quantity-Tomahawk',-1)">-</button>
                <button class="bg-yellow-400 text-black px-3 py-1 rounded hover:bg-yellow-300 text-sm font-medium ml-2" onclick="addToCart('Nasi Goreng Jawa',30000,'quantity-Tomahawk')"><i class="fas fa-shopping-cart"></i> Pesan</button>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Minuman -->,
      <h3 class="text-2xl font-semibold text-yellow-300 mb-6">Minuman</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 gap-8">

        <!-- Minuman 1 -->
        <div class="bg-gray-900 bg-opacity-90 rounded-lg overflow-hidden shadow-lg">
          <img src="img/teh.jpg" alt="Es Teh" class="menu-image">
          <div class="p-4">
            <h3 class="text-xl font-semibold text-yellow-400">Es Teh</h3>
            <p class="text-gray-300 text-lg mt-2 leading-relaxed"> Segelas kesegaran sempurna, dingin, manis, dan pelepas dahaga klasik yang tak pernah salah.</p>
            <div class="flex justify-between items-center mt-4">
              <span class="text-yellow-300 font-bold">Rp 6.000</span>
              <div class="flex items-center">
                <button class="bg-yellow-400 text-black px-2 py-1 rounded hover:bg-yellow-300" onclick="updateQuantity('quantity-Lychee',1)">+</button>
                <input type="number" id="quantity-Lychee" value="0" min="0" class="w-16 text-center mx-2 bg-gray-800 text-yellow-300" readonly>
                <button class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-500" onclick="updateQuantity('quantity-Lychee',-1)">-</button>
                <button class="bg-yellow-400 text-black px-3 py-1 rounded hover:bg-yellow-300 text-sm font-medium ml-2" onclick="addToCart('Es Teh',6000,'quantity-Lychee')"><i class="fas fa-shopping-cart"></i> Pesan</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Minuman 2 -->
        <div class="bg-gray-900 bg-opacity-90 rounded-lg overflow-hidden shadow-lg">
          <img src="img/americano.jpg" alt="Americano" class="menu-image">
          <div class="p-4">
            <h3 class="text-xl font-semibold text-yellow-400">Americano</h3>
            <p class="text-gray-300 text-lg mt-2 leading-relaxed"> Espresso pekat yang diperpanjang dengan air, memberikan cita rasa kopi yang kuat, bersih, dan klasik.</p>
            <div class="flex justify-between items-center mt-4">
              <span class="text-yellow-300 font-bold">Rp 28.000</span>
              <div class="flex items-center">
                <button class="bg-yellow-400 text-black px-2 py-1 rounded hover:bg-yellow-300" onclick="updateQuantity('quantity-Dom',1)">+</button>
                <input type="number" id="quantity-Dom" value="0" min="0" class="w-16 text-center mx-2 bg-gray-800 text-yellow-300" readonly>
                <button class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-500" onclick="updateQuantity('quantity-Dom',-1)">-</button>
                <button class="bg-yellow-400 text-black px-3 py-1 rounded hover:bg-yellow-300 text-sm font-medium ml-2" onclick="addToCart('Americano',28000,'quantity-Dom')"><i class="fas fa-shopping-cart"></i> Pesan</button>
              </div>
            </div>
          </div>
        </div>

      </div>

      <div class="text-center mt-12">
        <button onclick="orderNow()" class="bg-yellow-400 text-black px-6 py-3 rounded-lg font-semibold hover:bg-yellow-300">Order Sekarang</button>
      </div>
    </div>
  </section>

  <!-- Toast Notifikasi -->
  <div id="toast" class="toast"></div>

  <script>
    // Setup CSRF token untuk semua request AJAX
    $(document).ready(function() {
      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });
    });

    function updateQuantity(id, change) {
      const input = document.getElementById(id);
      let val = parseInt(input.value);
      val += change;
      if (val < 0) val = 0;
      input.value = val;
    }

    function showToast(message, isError = false) {
      const toast = document.getElementById("toast");
      toast.textContent = message;
      toast.classList.remove("error");
      if (isError) {
        toast.classList.add("error");
      }
      toast.classList.add("show");
      setTimeout(() => toast.classList.remove("show"), 3000);
    }

    function getCart() {
      const cart = localStorage.getItem('restaurantCart');
      return cart ? JSON.parse(cart) : [];
    }

    function saveCart(cart) {
      localStorage.setItem('restaurantCart', JSON.stringify(cart));
    }

    function addToCart(name, price, qtyId) {
      const qty = parseInt(document.getElementById(qtyId).value);
      if (qty <= 0) {
        showToast("Silakan pilih jumlah terlebih dahulu", true);
        return;
      }

      // Set loading state
      const button = event.target;
      const originalText = button.innerHTML;
      button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
      button.classList.add('loading');

      // Simulate AJAX delay
      setTimeout(() => {
        // Ambil cart dari localStorage
        let cart = getCart();
        
        // Cek apakah item sudah ada di cart
        const existingItemIndex = cart.findIndex(item => item.name === name);
        
        if (existingItemIndex > -1) {
          // Update quantity jika sudah ada
          cart[existingItemIndex].qty += qty;
        } else {
          // Tambah item baru
          cart.push({
            id: Date.now(), // Generate unique ID
            name: name,
            price: price,
            qty: qty
          });
        }
        
        // Simpan ke localStorage
        saveCart(cart);
        
        // Show success message
        showToast(`${name} berhasil ditambahkan ke pesanan!`);
        document.getElementById(qtyId).value = 0;
        
        // Reset button state
        button.innerHTML = originalText;
        button.classList.remove('loading');
      }, 500);
    }

    // Tombol 'Order Sekarang' → ke halaman Pesanan
    function orderNow() {
      showToast("Menuju ke halaman pesanan...");
      setTimeout(() => {
        window.location.href = "/pesanan";
      }, 500);
    } 
  </script>

</body>

</html>