<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $game = Game::with('kategori')
            ->when($request->q, function ($query, $cari) {
                $query->where('nama_game', 'like', "%{$cari}%");
            })
            ->orderBy('nama_game')
            ->paginate(10);

        return view('admin.data-game', compact('game'));
    }
        
     public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $game = new Game();
    
        return view('admin.game.create', compact('kategori', 'game'));
    }
 
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Game::create($data);

        return redirect()->route('admin.game.index')
            ->with('success', 'Game berhasil ditambahkan.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_game'   => 'required|string|max:150',
            'developer'   => 'required|string|max:100',
            'publisher'   => 'required|string|max:100',
            'tahun_rilis' => 'required|integer|min:2000|max:' . date('Y'),
            'platform'    => 'required|string|max:100',
            'deskripsi'   => 'required|string',
            'harga'       => 'required|numeric|min:0',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'numeric'  => ':attribute harus berupa angka.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'exists'   => 'Kategori yang dipilih tidak valid.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => 'Format :attribute harus JPG, JPEG, PNG, atau WEBP.',
        ], [
            'kategori_id' => 'Kategori',
            'nama_game'   => 'Nama game',
            'developer'   => 'Developer',
            'publisher'   => 'Publisher',
            'tahun_rilis' => 'Tahun rilis',
            'platform'    => 'Platform',
            'deskripsi'   => 'Deskripsi',            
            'harga'       => 'Harga',
            'cover'       => 'Cover game',
        ]);

        // File cover diproses terpisah
        unset($data['cover']);

        return $data;
    }
 
    public function show(Game $game)
    {
        return view('admin.game.show', compact('game'));
    }
 
    public function edit(Game $game)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
 
        return view('admin.game.edit', compact('game', 'kategori'));
    }
 
    public function update(Request $request, Game $game)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('cover')) {

            // Hapus cover lama jika berasal dari Storage
            $this->hapusCover($game);

            // Simpan cover baru
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $game->update($data);

        return redirect()->route('admin.game.index')
            ->with('success', 'Data game berhasil diperbarui.');
    }
 
    public function destroy(Game $game)
    {
        $this->hapusCover($game);

        $game->delete();

        return redirect()->route('admin.game.index')
            ->with('success', 'Game "' . $game->nama_game . '" berhasil dihapus.');
    }

    private function hapusCover(Game $game): void
    {
        // Hanya hapus cover hasil upload Laravel Storage
        if ($game->cover && str_starts_with($game->cover, 'covers/')) {
            Storage::disk('public')->delete($game->cover);
        }
    }
}