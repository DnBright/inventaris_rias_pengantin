<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\RiwayatBarang;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $kategoriId = $request->input('kategori_id');
        $status = $request->input('status');
        $viewMode = $request->input('view', 'galeri') === 'tabel' ? 'tabel' : 'galeri';

        $barang = Barang::query()
            ->with('kategori')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('kode_barang', 'like', "%{$search}%")
                        ->orWhere('nama_barang', 'like', "%{$search}%")
                        ->orWhere('qr_code', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId, fn ($query) => $query->where('kategori_id', $kategoriId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy('kode_barang')
            ->paginate(12)
            ->withQueryString();

        $kategoriList = KategoriBarang::query()->orderBy('nama_kategori')->get();

        return view('barang.index', compact('barang', 'kategoriList', 'search', 'kategoriId', 'status', 'viewMode'));
    }

    public function create(): View
    {
        $kategoriList = KategoriBarang::query()->orderBy('nama_kategori')->get();

        return view('barang.create', compact('kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_barang,id'],
            'kode_barang' => ['required', 'string', 'max:50', 'unique:barang,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'qr_code' => ['nullable', 'string', 'max:100', 'unique:barang,qr_code'],
            'kondisi' => ['required', Rule::in([Barang::KONDISI_BAIK, Barang::KONDISI_RUSAK])],
            'harga_sewa' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'kategori_id.required' => 'Kategori barang wajib dipilih.',
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah digunakan unit lain.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'qr_code.unique' => 'Kode QR sudah digunakan unit lain.',
        ]);

        $kode = strtoupper(trim($validated['kode_barang']));
        $qrCode = trim((string) ($validated['qr_code'] ?? ''));
        if ($qrCode === '') {
            $qrCode = 'QR-'.$kode;
        }

        if (Barang::query()->where('qr_code', $qrCode)->exists()) {
            return back()
                ->withInput()
                ->withErrors(['qr_code' => "Kode QR '{$qrCode}' sudah terdaftar pada barang lain."]);
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('barang', 'public');
        }

        $statusAwal = $validated['kondisi'] === Barang::KONDISI_RUSAK
            ? Barang::STATUS_RUSAK
            : Barang::STATUS_TERSEDIA;

        $barang = DB::transaction(function () use ($validated, $kode, $qrCode, $fotoPath, $statusAwal): Barang {
            $item = Barang::query()->create([
                'kategori_id' => $validated['kategori_id'],
                'kode_barang' => $kode,
                'nama_barang' => $validated['nama_barang'],
                'qr_code' => $qrCode,
                'kondisi' => $validated['kondisi'],
                'status' => $statusAwal,
                'harga_sewa' => $validated['harga_sewa'],
                'foto' => $fotoPath,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            RiwayatBarang::query()->create([
                'barang_id' => $item->id,
                'user_id' => Auth::id(),
                'status_sebelumnya' => null,
                'status_baru' => $statusAwal,
                'tanggal' => now(),
                'keterangan' => 'Penambahan unit barang baru ke inventaris.',
            ]);

            return $item;
        });

        return redirect()->route('barang.show', $barang)
            ->with('success', "Barang {$barang->kode_barang} berhasil ditambahkan beserta QR Code unik.");
    }

    public function show(Barang $barang, QrCodeService $qrCodeService): View
    {
        $barang->load([
            'kategori',
            'activeDetailTransaksi.transaksi.penyewa',
            'riwayat.user',
            'detailTransaksi.transaksi.penyewa',
            'detailTransaksi.detailPengembalian',
        ]);

        $qrSvg = $qrCodeService->generateSvg($barang->qr_code, 210);

        return view('barang.show', compact('barang', 'qrSvg'));
    }

    public function edit(Barang $barang): View
    {
        $kategoriList = KategoriBarang::query()->orderBy('nama_kategori')->get();

        return view('barang.edit', compact('barang', 'kategoriList'));
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_barang,id'],
            'kode_barang' => ['required', 'string', 'max:50', Rule::unique('barang', 'kode_barang')->ignore($barang->id)],
            'nama_barang' => ['required', 'string', 'max:150'],
            'qr_code' => ['required', 'string', 'max:100', Rule::unique('barang', 'qr_code')->ignore($barang->id)],
            'kondisi' => ['required', Rule::in([Barang::KONDISI_BAIK, Barang::KONDISI_RUSAK, Barang::KONDISI_HILANG])],
            'harga_sewa' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($barang->hasUnreturnedActiveRental() && $validated['kondisi'] !== $barang->kondisi) {
            return back()
                ->withInput()
                ->with('error', 'Barang sedang dalam penyewaan aktif. Ubah kondisi fisik melalui proses Pengembalian Barang.');
        }

        if ($request->boolean('hapus_foto') && $barang->hasUploadedFoto()) {
            Storage::disk('public')->delete($barang->foto);
            $barang->foto = null;
        }

        if ($request->hasFile('foto')) {
            if ($barang->hasUploadedFoto()) {
                Storage::disk('public')->delete($barang->foto);
            }
            $barang->foto = $request->file('foto')->store('barang', 'public');
        }

        $oldStatus = $barang->status;
        $newStatus = $oldStatus;

        if (! $barang->hasUnreturnedActiveRental()) {
            $newStatus = match ($validated['kondisi']) {
                Barang::KONDISI_RUSAK => Barang::STATUS_RUSAK,
                Barang::KONDISI_HILANG => Barang::STATUS_HILANG,
                default => Barang::STATUS_TERSEDIA,
            };
        }

        DB::transaction(function () use ($barang, $validated, $oldStatus, $newStatus): void {
            $barang->fill([
                'kategori_id' => $validated['kategori_id'],
                'kode_barang' => strtoupper(trim($validated['kode_barang'])),
                'nama_barang' => $validated['nama_barang'],
                'qr_code' => trim($validated['qr_code']),
                'kondisi' => $validated['kondisi'],
                'status' => $newStatus,
                'harga_sewa' => $validated['harga_sewa'],
                'catatan' => $validated['catatan'] ?? null,
            ]);
            $barang->save();

            if ($oldStatus !== $newStatus) {
                RiwayatBarang::query()->create([
                    'barang_id' => $barang->id,
                    'user_id' => Auth::id(),
                    'status_sebelumnya' => $oldStatus,
                    'status_baru' => $newStatus,
                    'tanggal' => now(),
                    'keterangan' => 'Pembaruan data/kondisi barang oleh admin.',
                ]);
            }
        });

        return redirect()->route('barang.show', $barang)
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if ($barang->detailTransaksi()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena memiliki riwayat transaksi penyewaan.');
        }

        if ($barang->hasUploadedFoto()) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }

    public function resolveStatus(Request $request, Barang $barang): RedirectResponse
    {
        if (! in_array($barang->status, [Barang::STATUS_RUSAK, Barang::STATUS_HILANG], true)) {
            return back()->with('error', 'Hanya barang berstatus rusak atau hilang yang dapat dipulihkan.');
        }

        $validated = $request->validate([
            'keterangan' => ['required', 'string', 'max:500'],
        ], [
            'keterangan.required' => 'Catatan tindak lanjut wajib diisi.',
        ]);

        $oldStatus = $barang->status;

        DB::transaction(function () use ($barang, $oldStatus, $validated): void {
            $barang->update([
                'kondisi' => Barang::KONDISI_BAIK,
                'status' => Barang::STATUS_TERSEDIA,
            ]);

            RiwayatBarang::query()->create([
                'barang_id' => $barang->id,
                'user_id' => Auth::id(),
                'status_sebelumnya' => $oldStatus,
                'status_baru' => Barang::STATUS_TERSEDIA,
                'tanggal' => now(),
                'keterangan' => $validated['keterangan'],
            ]);
        });

        return back()->with('success', "Status {$barang->kode_barang} berhasil dipulihkan menjadi Tersedia.");
    }

    public function qrLabel(Barang $barang, QrCodeService $qrCodeService): View
    {
        $barang->load('kategori');
        $qrSvg = $qrCodeService->generateSvg($barang->qr_code, 180);

        return view('barang.qr-label', [
            'items' => collect([['barang' => $barang, 'qrSvg' => $qrSvg]]),
        ]);
    }

    public function qrPrintBatch(Request $request, QrCodeService $qrCodeService): View
    {
        $ids = $request->input('ids', []);
        $query = Barang::query()->with('kategori')->orderBy('kode_barang');

        if (is_array($ids) && count($ids) > 0) {
            $query->whereIn('id', $ids);
        }

        $items = $query->get()->map(fn (Barang $item): array => [
            'barang' => $item,
            'qrSvg' => $qrCodeService->generateSvg($item->qr_code, 150),
        ]);

        return view('barang.qr-label', compact('items'));
    }

    public function qrDownload(Barang $barang, QrCodeService $qrCodeService): Response
    {
        $svg = $qrCodeService->generateSvg($barang->qr_code, 300);
        $filename = 'qr-'.preg_replace('/[^A-Za-z0-9\-_]/', '_', $barang->kode_barang).'.svg';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
