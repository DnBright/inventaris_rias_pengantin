<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QrScanController extends Controller
{
    public function index(): View
    {
        return view('scan.index');
    }

    public function lookup(Request $request): JsonResponse
    {
        $code = trim((string) $request->query('code', ''));

        if ($code === '') {
            return response()->json([
                'found' => false,
                'message' => 'Kode QR atau kode barang tidak boleh kosong.',
            ], 422);
        }

        $normalized = strtoupper($code);

        $barang = Barang::query()
            ->with(['kategori', 'activeDetailTransaksi.transaksi.penyewa'])
            ->whereRaw('UPPER(qr_code) = ?', [$normalized])
            ->orWhereRaw('UPPER(kode_barang) = ?', [$normalized])
            ->first();

        if ($barang === null) {
            return response()->json([
                'found' => false,
                'message' => "Barang dengan kode '{$code}' tidak ditemukan dalam inventaris.",
            ], 404);
        }

        $activeDetail = $barang->activeDetailTransaksi;
        $activeTransaksi = $activeDetail?->transaksi;

        return response()->json([
            'found' => true,
            'barang' => [
                'id' => $barang->id,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'qr_code' => $barang->qr_code,
                'kategori' => $barang->kategori?->nama_kategori ?? '-',
                'kondisi' => $barang->kondisi,
                'kondisi_label' => $barang->kondisi_label,
                'status' => $barang->status,
                'status_label' => $barang->status_label,
                'harga_sewa' => $barang->harga_sewa,
                'catatan' => $barang->catatan,
                'foto_url' => $barang->foto_url,
                'is_available' => $barang->isAvailableForRental(),
                'detail_url' => route('barang.show', $barang),
            ],
            'active_rental' => $activeTransaksi ? [
                'transaksi_id' => $activeTransaksi->id,
                'detail_transaksi_id' => $activeDetail->id,
                'no_transaksi' => $activeTransaksi->no_transaksi,
                'penyewa_nama' => $activeTransaksi->penyewa?->nama ?? '-',
                'penyewa_telepon' => $activeTransaksi->penyewa?->no_telepon ?? '-',
                'tanggal_sewa' => $activeTransaksi->tanggal_sewa?->format('d/m/Y'),
                'tanggal_jatuh_tempo' => $activeTransaksi->tanggal_jatuh_tempo?->format('d/m/Y'),
                'is_overdue' => $activeTransaksi->isOverdue(),
                'overdue_days' => $activeTransaksi->overdue_days,
                'transaksi_url' => route('transaksi.show', $activeTransaksi),
                'return_url' => route('pengembalian.create', ['transaksi_id' => $activeTransaksi->id]),
            ] : null,
        ]);
    }
}
