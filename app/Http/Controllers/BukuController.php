<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    // Menampilkan daftar buku, pencarian, dan filter kategori
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori_id' => [
                'nullable',
                'integer',
                'exists:kategoris,id'
            ],
        ]);

        $cari = trim((string) ($filter['cari'] ?? ''));
        $kategoriId = $filter['kategori_id'] ?? null;

        $kategoris = Kategori::orderBy('nama')->get();

        $bukus = Buku::with('kategori')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where('judul', 'like', '%' . $cari . '%');
            })
            ->when($kategoriId, function ($query, $id) {
                $query->where('kategori_id', $id);
            })
            ->orderBy('kode')
            ->get();

        return view('buku.index', compact(
            'bukus',
            'kategoris',
            'cari',
            'kategoriId'
        ));
    }

    // Menampilkan form tambah buku
    public function create(): View
    {
        $buku = new Buku();
        $kategoris = Kategori::orderBy('nama')->get();

        return view('buku.form', compact('buku', 'kategoris'));
    }

    // Menyimpan buku baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:bukus,kode',
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('status', 'Data buku berhasil ditambahkan.');
    }

    // Menampilkan form edit buku
    public function edit(Buku $buku): View
    {
        $kategoris = Kategori::orderBy('nama')->get();

        return view('buku.form', compact('buku', 'kategoris'));
    }

    // Memperbarui data buku
    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:10',
                Rule::unique('bukus', 'kode')->ignore($buku->id),
            ],
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        $buku->update($validated);

        return redirect()->route('buku.index')
            ->with('status', 'Data buku berhasil diperbarui.');
    }

    // Menghapus data buku
    public function destroy(Buku $buku): RedirectResponse
    {
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('status', 'Data buku berhasil dihapus.');
    }
}
