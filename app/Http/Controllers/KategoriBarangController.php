<?php

namespace App\Http\Controllers;

use App\Models\KategoriBarang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriBarangController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $kategori = KategoriBarang::query()
            ->withCount('barang')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('nama_kategori', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            })
            ->orderBy('nama_kategori')
            ->paginate(12)
            ->withQueryString();

        return view('kategori.index', compact('kategori', 'search'));
    }

    public function create(): View
    {
        return view('kategori.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_barang,nama_kategori'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah terdaftar.',
        ]);

        KategoriBarang::query()->create($validated);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    public function edit(KategoriBarang $kategori): View
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriBarang $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_barang,nama_kategori,'.$kategori->id],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $kategori->update($validated);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori barang berhasil diperbarui.');
    }

    public function destroy(KategoriBarang $kategori): RedirectResponse
    {
        if ($kategori->barang()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki data barang.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori barang berhasil dihapus.');
    }
}
