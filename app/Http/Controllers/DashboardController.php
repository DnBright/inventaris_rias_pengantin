<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\RiwayatBarang;
use App\Models\Transaksi;
use App\Services\OverdueSyncService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(OverdueSyncService $overdueSyncService): View
    {
        $statusCounts = Barang::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'total' => (int) $statusCounts->sum(),
            'tersedia' => (int) ($statusCounts[Barang::STATUS_TERSEDIA] ?? 0),
            'disewa' => (int) ($statusCounts[Barang::STATUS_DISEWA] ?? 0),
            'terlambat' => (int) ($statusCounts[Barang::STATUS_TERLAMBAT] ?? 0),
            'rusak' => (int) ($statusCounts[Barang::STATUS_RUSAK] ?? 0),
            'hilang' => (int) ($statusCounts[Barang::STATUS_HILANG] ?? 0),
        ];

        $overdueReminders = $overdueSyncService->getOverdueReminders();

        $transaksiTerbaru = Transaksi::query()
            ->with(['penyewa', 'detailTransaksi.barang', 'detailTransaksi.detailPengembalian'])
            ->orderByDesc('tanggal_sewa')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $barangPerluDiperiksa = Barang::query()
            ->with(['kategori', 'activeDetailTransaksi.transaksi.penyewa'])
            ->whereIn('status', [
                Barang::STATUS_TERLAMBAT,
                Barang::STATUS_RUSAK,
                Barang::STATUS_HILANG,
            ])
            ->orderByRaw("CASE status WHEN 'terlambat' THEN 1 WHEN 'rusak' THEN 2 WHEN 'hilang' THEN 3 ELSE 4 END")
            ->orderByDesc('updated_at')
            ->limit(8)
            ->get();

        $aktivitasTerbaru = RiwayatBarang::query()
            ->with(['barang', 'user'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('dashboard.index', compact(
            'summary',
            'overdueReminders',
            'transaksiTerbaru',
            'barangPerluDiperiksa',
            'aktivitasTerbaru'
        ));
    }
}
