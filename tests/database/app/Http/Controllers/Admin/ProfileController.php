<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil admin
     */
    public function index()
    {
        $admin = Auth::user();
        $currentBackground = Setting::get('background_image', 'default-bg.jpg');
        
        return view('admin.profile', compact('admin', 'currentBackground'));
    }

    /**
     * Update password admin
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:5|confirmed',
        ], [
            'current_password.required' => 'Password lama harus diisi',
            'new_password.required' => 'Password baru harus diisi',
            'new_password.min' => 'Password baru minimal 5 karakter',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Cek password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        
        if ($user->save()) {
            return back()->with('success', 'Password berhasil diubah!');
        }
        
        return back()->withErrors(['error' => 'Gagal mengubah password']);
    }

    /**
     * Update background image
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateBackground(Request $request)
    {
        $request->validate([
            'background_image' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120'
        ], [
            'background_image.required' => 'Gambar background harus dipilih',
            'background_image.image' => 'File harus berupa gambar',
            'background_image.mimes' => 'Format gambar harus jpeg, jpg, png, atau webp',
            'background_image.max' => 'Ukuran gambar maksimal 5MB'
        ]);

        try {
            $file = $request->file('background_image');
            
            // Buat nama file unik
            $filename = 'bg_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Pastikan folder ada
            $uploadPath = public_path('images/backgrounds');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            // Hapus background lama jika ada
            $oldBackground = Setting::get('background_image');
            if ($oldBackground && $oldBackground !== 'default-bg.jpg') {
                $oldPath = public_path('images/backgrounds/' . $oldBackground);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            
            // Upload file baru
            $file->move($uploadPath, $filename);
            
            // Simpan ke database
            Setting::set('background_image', $filename);
            
            return back()->with('success', 'Background berhasil diubah!');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal mengubah background: ' . $e->getMessage()]);
        }
    }
}