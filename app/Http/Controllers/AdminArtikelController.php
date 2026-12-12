<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminArtikelController extends Controller
{
    // Menampilkan semua artikel
    public function index()
    {
        $artikels = Artikel::latest()->get();

        return view('admin.artikels.index', compact('artikels'));
    }

    // Menampilkan form tambah artikel
    public function create()
    {
        return view('admin.artikels.create');
    }

    // Menyimpan artikel baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal' => 'nullable|date',
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')
                ->store('artikels', 'public');
        }

        Artikel::create([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul) . '-' . uniqid(),
            'isi' => $request->isi,
            'gambar' => $gambar ? 'storage/' . $gambar : null,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('admin.artikels.index')
            ->with('success', 'Artikel berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('admin.artikels.edit', compact('artikel'));
    }

    // Memperbarui artikel
    public function update(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal' => 'nullable|date',
        ]);

        $data = [
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul) . '-' . $artikel->id,
            'isi' => $request->isi,
            'tanggal' => $request->tanggal,
        ];

        if ($request->hasFile('gambar')) {

            if ($artikel->gambar) {
                Storage::disk('public')->delete(
                    str_replace('storage/', '', $artikel->gambar)
                );
            }

            $gambar = $request->file('gambar')
                ->store('artikels', 'public');

            $data['gambar'] = 'storage/' . $gambar;
        }

        $artikel->update($data);

        return redirect()->route('admin.artikels.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    // Menghapus artikel
    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);

        if ($artikel->gambar) {
            Storage::disk('public')->delete(
                str_replace('storage/', '', $artikel->gambar)
            );
        }

        $artikel->delete();

        return redirect()->route('admin.artikels.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }
}
