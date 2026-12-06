<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\RiwayatBarang;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class OverdueSyncService
{
    /**
     * Automatically flag unreturned items past tanggal_jatuh_tempo as 'terlambat'
     * without altering items already inspected as 'rusak' or 'hilang'.
     */
    public function syncOverdueItems(?int $actorUserId = null): int
    {
        $today = today()->toDateString();

        $overdueTransactions = Transaksi::query()
            ->where('status', '!=', Transaksi::STATUS_SELESAI)
            ->whereDate('tanggal_jatuh_tempo', '<', $today)
            ->whereHas('detailTransaksi', function ($query): void {
                $query->whereDoesntHave('detailPengembalian')
                    ->whereHas('barang', function ($barangQuery): void {
                        $barangQuery->where('status', Barang::STATUS_DISEWA);
                    });
            })
            ->with([
                'detailTransaksi' => function ($query): void {
                    $query->whereDoesntHave('detailPengembalian')->with('barang');
                },
            ])
            ->get();

        if ($overdueTransactions->isEmpty()) {
            return 0;
        }

        $updatedCount = 0;

        DB::transaction(function () use ($overdueTransactions, $actorUserId, &$updatedCount): void {
            foreach ($overdueTransactions as $transaksi) {
                foreach ($transaksi->detailTransaksi as $detail) {
                    $barang = $detail->barang;
                    if ($barang === null || $barang->status !== Barang::STATUS_DISEWA) {
                        continue;
                    }

                    $barang->update(['status' => Barang::STATUS_TERLAMBAT]);

                    RiwayatBarang::query()->create([
                        'barang_id' => $barang->id,
                        'user_id' => $actorUserId ?? $transaksi->user_id,
                        'status_sebelumnya' => Barang::STATUS_DISEWA,
                        'status_baru' => Barang::STATUS_TERLAMBAT,
                        'tanggal' => now(),
                        'keterangan' => "Otomatis ditandai terlambat karena melewati tanggal jatuh tempo ({$transaksi->tanggal_jatuh_tempo->format('d/m/Y')}) pada transaksi {$transaksi->no_transaksi}.",
                    ]);

                    $updatedCount++;
                }
            }
        });

        return $updatedCount;
    }

    /**
     * Retrieve overdue active transactions along with unreturned items and renter info.
     *
     * @return Collection<int, Transaksi>
     */
    public function getOverdueReminders(): Collection
    {
        return Transaksi::query()
            ->where('status', '!=', Transaksi::STATUS_SELESAI)
            ->whereDate('tanggal_jatuh_tempo', '<', today()->toDateString())
            ->with([
                'penyewa',
                'detailTransaksi' => function ($query): void {
                    $query->whereDoesntHave('detailPengembalian')
                        ->with('barang.kategori');
                },
            ])
            ->orderBy('tanggal_jatuh_tempo')
            ->get()
            ->filter(fn (Transaksi $transaksi): bool => $transaksi->detailTransaksi->isNotEmpty())
            ->values();
    }
}
