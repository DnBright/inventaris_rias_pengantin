<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\RiwayatBarang;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->input('status', 'semua');
        $kategoriId = $request->input('kategori_id');
        $search = trim((string) $request->input('q', ''));

        $statusCounts = Barang::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $counts = [
            'semua' => (int) $statusCounts->sum(),
            'tersedia' => (int) ($statusCounts[Barang::STATUS_TERSEDIA] ?? 0),
            'disewa' => (int) ($statusCounts[Barang::STATUS_DISEWA] ?? 0),
            'terlambat' => (int) ($statusCounts[Barang::STATUS_TERLAMBAT] ?? 0),
            'rusak' => (int) ($statusCounts[Barang::STATUS_RUSAK] ?? 0),
            'hilang' => (int) ($statusCounts[Barang::STATUS_HILANG] ?? 0),
            'jatuh_tempo' => Barang::query()
                ->whereHas('activeDetailTransaksi.transaksi', function ($query): void {
                    $query->whereDate('tanggal_jatuh_tempo', '<', today()->toDateString());
                })
                ->count(),
        ];

        $barang = Barang::query()
            ->with(['kategori', 'activeDetailTransaksi.transaksi.penyewa'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('kode_barang', 'like', "%{$search}%")
                        ->orWhere('nama_barang', 'like', "%{$search}%")
                        ->orWhere('qr_code', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId, fn ($query) => $query->where('kategori_id', $kategoriId))
            ->when($statusFilter === 'jatuh_tempo', function ($query): void {
                $query->whereHas('activeDetailTransaksi.transaksi', function ($tx): void {
                    $tx->whereDate('tanggal_jatuh_tempo', '<', today()->toDateString());
                });
            })
            ->when($statusFilter !== 'semua' && $statusFilter !== 'jatuh_tempo', function ($query) use ($statusFilter): void {
                $query->where('status', $statusFilter);
            })
            ->orderByRaw("CASE status WHEN 'terlambat' THEN 1 WHEN 'rusak' THEN 2 WHEN 'hilang' THEN 3 WHEN 'disewa' THEN 4 ELSE 5 END")
            ->orderBy('kode_barang')
            ->paginate(15)
            ->withQueryString();

        $kategoriList = KategoriBarang::query()->orderBy('nama_kategori')->get();

        return view('monitoring.index', compact(
            'barang',
            'counts',
            'statusFilter',
            'kategoriId',
            'search',
            'kategoriList'
        ));
    }

    public function riwayat(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $statusBaru = $request->input('status_baru');
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');

        $riwayat = RiwayatBarang::query()
            ->with(['barang.kategori', 'user'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('barang', function ($b) use ($search): void {
                            $b->where('kode_barang', 'like', "%{$search}%")
                                ->orWhere('nama_barang', 'like', "%{$search}%");
                        });
                });
            })
            ->when($statusBaru, fn ($query) => $query->where('status_baru', $statusBaru))
            ->when($tanggalMulai, fn ($query) => $query->whereDate('tanggal', '>=', $tanggalMulai))
            ->when($tanggalSelesai, fn ($query) => $query->whereDate('tanggal', '<=', $tanggalSelesai))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('monitoring.riwayat', compact(
            'riwayat',
            'search',
            'statusBaru',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }
}
