<?php

namespace App\Http\Controllers;

use App\Models\Penyewa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenyewaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $penyewa = Penyewa::query()
            ->withCount([
                'transaksi',
                'transaksi as transaksi_aktif_count' => function ($query): void {
                    $query->where('status', '!=', 'selesai');
                },
            ])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('no_telepon', 'like', "%{$search}%")
                        ->orWhere('identitas', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return view('penyewa.index', compact('penyewa', 'search'));
    }

    public function create(): View
    {
        return view('penyewa.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'no_telepon' => ['required', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'identitas' => ['nullable', 'string', 'max:100'],
        ], [
            'nama.required' => 'Nama penyewa wajib diisi.',
            'no_telepon.required' => 'Nomor telepon penyewa wajib diisi.',
        ]);

        $penyewa = Penyewa::query()->create($validated);

        return redirect()->route('penyewa.show', $penyewa)
            ->with('success', 'Data penyewa berhasil ditambahkan.');
    }

    public function show(Penyewa $penyewa): View
    {
        $penyewa->load([
            'transaksi.detailTransaksi.barang',
            'transaksi.detailTransaksi.detailPengembalian',
            'transaksi.user',
        ]);

        return view('penyewa.show', compact('penyewa'));
    }

    public function edit(Penyewa $penyewa): View
    {
        return view('penyewa.edit', compact('penyewa'));
    }

    public function update(Request $request, Penyewa $penyewa): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'no_telepon' => ['required', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'identitas' => ['nullable', 'string', 'max:100'],
        ], [
            'nama.required' => 'Nama penyewa wajib diisi.',
            'no_telepon.required' => 'Nomor telepon penyewa wajib diisi.',
        ]);

        $penyewa->update($validated);

        return redirect()->route('penyewa.show', $penyewa)
            ->with('success', 'Data penyewa berhasil diperbarui.');
    }

    public function destroy(Penyewa $penyewa): RedirectResponse
    {
        if ($penyewa->transaksi()->exists()) {
            return back()->with('error', 'Data penyewa tidak dapat dihapus karena memiliki riwayat transaksi penyewaan.');
        }

        $penyewa->delete();

        return redirect()->route('penyewa.index')
            ->with('success', 'Data penyewa berhasil dihapus.');
    }
}
