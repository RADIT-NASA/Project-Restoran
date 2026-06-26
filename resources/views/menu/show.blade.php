{{-- resources/views/menu/show.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Menu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #0b0b0c;
            color: #f3f4f6;
            font-family: 'Inter', sans-serif;
        }
        .card {
            background-color: #111316;
            border: 1px solid #d4af37;
            color: #f3f4f6;
        }
        h1, h2, h4, .text-warning {
            color: #d4af37 !important;
        }
        .btn-warning {
            background-color: #d4af37;
            color: #000;
            border: none;
        }
        .btn-warning:hover {
            background-color: #b9962e;
        }
        .btn-secondary {
            background-color: #333;
            color: #fff;
            border: none;
        }
        .btn-secondary:hover {
            background-color: #444;
        }
        .btn-danger {
            background-color: #b91c1c;
            border: none;
        }
        .btn-danger:hover {
            background-color: #dc2626;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4 text-center text-warning">🍽️ Detail Menu</h1>

    <div class="card shadow-lg p-4">
        <div class="row">
            <div class="col-md-4 text-center">
                @if ($menu->gambar)
                    <img src="{{ asset('images/menu/' . $menu->gambar) }}" 
                         alt="Gambar Menu" 
                         class="img-fluid rounded shadow-sm border border-warning">
                @else
                    <img src="https://via.placeholder.com/250x250?text=No+Image" 
                         alt="Gambar Kosong" 
                         class="img-fluid rounded shadow-sm border border-warning">
                @endif
            </div>

            <div class="col-md-8 d-flex flex-column justify-content-center">
                <h2 class="mb-3 text-warning">{{ $menu->nama_menu }}</h2>
                <p class="text-muted mb-2">Kategori: {{ $menu->kategori ?? 'Tidak ada kategori' }}</p>
                <h4 class="mb-4">Rp {{ number_format($menu->harga, 0, ',', '.') }}</h4>

                <div class="mt-3">
                    <a href="{{ route('menu.index') }}" class="btn btn-secondary me-2">⬅️ Kembali</a>
                    <a href="{{ route('menu.edit', $menu->id_menu) }}" class="btn btn-warning me-2">✏️ Edit</a>

                    <form action="{{ route('menu.destroy', $menu->id_menu) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">🗑️ Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>