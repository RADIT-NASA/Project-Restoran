<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Tampilkan semua menu (admin)
    public function index()
    {
        $menus = Menu::latest()->get();
        return view('menu.index', compact('menus'));
    }

    // Form tambah menu baru
    public function create()
    {
        return view('menu.create');
    }

    // Simpan data menu baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'stok_tersedia' => 'nullable|boolean',  // TAMBAHAN BARU!
            'gambar' => 'nullable|file|max:5120',
        ]);

        $data = [
            'nama' => $request->nama_menu,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'stok_tersedia' => $request->has('stok_tersedia') ? 1 : 0,  // TAMBAHAN BARU!
        ];

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/menu'), $filename);
            $data['gambar'] = $filename;
        }

        Menu::create($data);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    // Lihat detail menu
    public function show($id)
    {
        $menu = Menu::findOrFail($id);
        return view('menu.show', compact('menu'));
    }

    // Form edit menu
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('menu.edit', compact('menu'));
    }

    // Update data menu
    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        // Validasi data wajib (tanpa gambar dulu)
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'stok_tersedia' => 'nullable|boolean',  // TAMBAHAN BARU!
        ]);

        // Validasi gambar hanya jika ada file yang diupload
        if ($request->hasFile('gambar')) {
            $request->validate([
                'gambar' => 'file|max:5120', // Terima semua jenis gambar, max 5MB
            ]);
        }

        $data = [
            'nama' => $request->nama_menu,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'stok_tersedia' => $request->has('stok_tersedia') ? 1 : 0,  // TAMBAHAN BARU!
        ];

        // Cek kalau upload gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama kalau ada
            if ($menu->gambar && file_exists(public_path('images/menu/' . $menu->gambar))) {
                unlink(public_path('images/menu/' . $menu->gambar));
            }

            // Upload gambar baru
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/menu'), $filename);
            $data['gambar'] = $filename;
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil diperbarui!');
    }

    // Hapus menu
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->gambar && file_exists(public_path('images/menu/' . $menu->gambar))) {
            unlink(public_path('images/menu/' . $menu->gambar));
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil dihapus!');
    }

    // 🎯 Halaman menu khusus pembeli
    public function showToCustomer()
    {
        $menus = Menu::all();
        return view('menu.pembeli', compact('menus'));
    }
}