<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(): View
    {
        $bukus = Buku::with('kategori')
            ->orderBy('id')
            ->get();

        return view('buku.index', compact('bukus'));
    }

    public function create(): View
    {
        $buku = new Buku();
        $kategoris = Kategori::orderBy('nama')->get();

        return view('buku.form', compact('buku', 'kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'max:10', 'unique:bukus,kode'],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        Buku::create($data);

        return redirect()
            ->route('buku.index')
            ->with('status', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku): View
    {
        $kategoris = Kategori::orderBy('nama')->get();

        return view('buku.form', compact('buku', 'kategoris'));
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $data = $request->validate([
            'kode' => [
                'required',
                'max:10',
                Rule::unique('bukus', 'kode')->ignore($buku->id),
            ],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        $buku->update($data);

        return redirect()
            ->route('buku.index')
            ->with('status', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        $buku->delete();

        return redirect()
            ->route('buku.index')
            ->with('status', 'Buku berhasil dihapus.');
    }
}
