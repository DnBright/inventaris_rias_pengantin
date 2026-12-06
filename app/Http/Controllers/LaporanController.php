<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPengembalian;
use App\Models\KategoriBarang;
use App\Models\Pengembalian;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildReportData($request);
        $kategoriList = KategoriBarang::query()->orderBy('nama_kategori')->get();

        return view('laporan.index', array_merge($data, compact('kategoriList')));
    }

    public function print(Request $request): View
    {
        $data = $this->buildReportData($request);

        return view('laporan.print', $data);
    }

    public function exportPdf(Request $request): HttpResponse
    {
        $data = $this->buildReportData($request);
        $pdf = Pdf::loadView('laporan.pdf', $data)->setPaper('a4', 'landscape');
        $filename = 'laporan-'.$data['jenis'].'-'.now()->format('Ymd-His').'.pdf';

        return $pdf->download($filename);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);
        $filename = 'laporan-'.$data['jenis'].'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($data): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM for Microsoft Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $data['headers']);

            foreach ($data['rows'] as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{
     *     jenis: string,
     *     judul: string,
     *     tanggalMulai: ?string,
     *     tanggalSelesai: ?string,
     *     statusFilter: ?string,
     *     kategoriId: ?string,
     *     headers: list<string>,
     *     rows: Collection<int, list<string|int>>,
     *     summaryText: string
     * }
     */
    private function buildReportData(Request $request): array
    {
        $jenis = (string) $request->input('jenis', 'penyewaan');
        $validTypes = ['inventaris', 'penyewaan', 'pengembalian', 'keterlambatan', 'kerusakan_kehilangan'];
        if (! in_array($jenis, $validTypes, true)) {
            $jenis = 'penyewaan';
        }

        $tanggalMulai = $request->input('tanggal_mulai') ?: now()->startOfMonth()->toDateString();
        $tanggalSelesai = $request->input('tanggal_selesai') ?: now()->toDateString();
        $statusFilter = $request->input('status') ?: null;
        $kategoriId = $request->input('kategori_id') ?: null;

        return match ($jenis) {
            'inventaris' => $this->inventarisReport($statusFilter, $kategoriId, $tanggalMulai, $tanggalSelesai),
            'pengembalian' => $this->pengembalianReport($tanggalMulai, $tanggalSelesai),
            'keterlambatan' => $this->keterlambatanReport($tanggalMulai, $tanggalSelesai),
            'kerusakan_kehilangan' => $this->kerusakanKehilanganReport($tanggalMulai, $tanggalSelesai),
            default => $this->penyewaanReport($tanggalMulai, $tanggalSelesai, $statusFilter),
        };
    }

    private function inventarisReport(?string $statusFilter, ?string $kategoriId, ?string $tanggalMulai, ?string $tanggalSelesai): array
    {
        $items = Barang::query()
            ->with('kategori')
            ->when($statusFilter, fn ($q) => $q->where('status', $statusFilter))
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', $kategoriId))
            ->orderBy('kode_barang')
            ->get();

        $rows = $items->map(fn (Barang $item): array => [
            $item->kode_barang,
            $item->nama_barang,
            $item->kategori?->nama_kategori ?? '-',
            $item->qr_code,
            $item->kondisi_label,
            $item->status_label,
            'Rp '.number_format($item->harga_sewa, 0, ',', '.'),
            $item->catatan ?? '-',
        ]);

        return [
            'jenis' => 'inventaris',
            'judul' => 'Laporan Inventaris Perlengkapan Rias Pengantin',
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'statusFilter' => $statusFilter,
            'kategoriId' => $kategoriId,
            'headers' => ['Kode Barang', 'Nama Barang', 'Kategori', 'QR Code', 'Kondisi', 'Status', 'Harga Sewa', 'Catatan'],
            'rows' => $rows,
            'summaryText' => "Total {$items->count()} unit barang tercatat.",
        ];
    }

    private function penyewaanReport(string $tanggalMulai, string $tanggalSelesai, ?string $statusFilter): array
    {
        $transaksi = Transaksi::query()
            ->with(['penyewa', 'user', 'detailTransaksi.barang'])
            ->whereDate('tanggal_sewa', '>=', $tanggalMulai)
            ->whereDate('tanggal_sewa', '<=', $tanggalSelesai)
            ->when($statusFilter, fn ($q) => $q->where('status', $statusFilter))
            ->orderByDesc('tanggal_sewa')
            ->orderByDesc('id')
            ->get();

        $totalNilai = 0;
        $rows = $transaksi->map(function (Transaksi $tx) use (&$totalNilai): array {
            $nilai = $tx->total_harga_sewa;
            $totalNilai += $nilai;
            $daftarBarang = $tx->detailTransaksi
                ->map(fn ($d): string => ($d->barang?->kode_barang ?? '-').' - '.($d->barang?->nama_barang ?? '-'))
                ->implode('; ');

            return [
                $tx->no_transaksi,
                $tx->tanggal_sewa?->format('d/m/Y') ?? '-',
                $tx->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-',
                $tx->penyewa?->nama ?? '-',
                $tx->penyewa?->no_telepon ?? '-',
                $daftarBarang,
                'Rp '.number_format($nilai, 0, ',', '.'),
                $tx->isOverdue() ? $tx->status_label.' (Terlambat '.$tx->overdue_days.' hari)' : $tx->status_label,
            ];
        });

        return [
            'jenis' => 'penyewaan',
            'judul' => 'Laporan Transaksi Penyewaan',
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'statusFilter' => $statusFilter,
            'kategoriId' => null,
            'headers' => ['No. Transaksi', 'Tgl Sewa', 'Jatuh Tempo', 'Penyewa', 'No. Telepon', 'Barang Disewa', 'Total Sewa', 'Status'],
            'rows' => $rows,
            'summaryText' => "Total {$transaksi->count()} transaksi penyewaan dengan total nilai sewa Rp ".number_format($totalNilai, 0, ',', '.').'.',
        ];
    }

    private function pengembalianReport(string $tanggalMulai, string $tanggalSelesai): array
    {
        $pengembalian = Pengembalian::query()
            ->with(['transaksi.penyewa', 'user', 'detailPengembalian.detailTransaksi.barang'])
            ->whereDate('tanggal_pemeriksaan', '>=', $tanggalMulai)
            ->whereDate('tanggal_pemeriksaan', '<=', $tanggalSelesai)
            ->orderByDesc('tanggal_pemeriksaan')
            ->orderByDesc('id')
            ->get();

        $rows = $pengembalian->map(function (Pengembalian $ret): array {
            $items = $ret->detailPengembalian->map(function (DetailPengembalian $dp): string {
                $barang = $dp->detailTransaksi?->barang;

                return ($barang?->kode_barang ?? '-').' ('.$dp->kondisi_label.')';
            })->implode('; ');

            return [
                $ret->tanggal_pemeriksaan?->format('d/m/Y H:i') ?? '-',
                $ret->transaksi?->no_transaksi ?? '-',
                $ret->transaksi?->penyewa?->nama ?? '-',
                $ret->user?->nama ?? '-',
                $items,
                $ret->keterangan ?? '-',
            ];
        });

        return [
            'jenis' => 'pengembalian',
            'judul' => 'Laporan Pengembalian & Pemeriksaan Barang',
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'statusFilter' => null,
            'kategoriId' => null,
            'headers' => ['Tanggal Pemeriksaan', 'No. Transaksi', 'Penyewa', 'Petugas', 'Item & Kondisi', 'Keterangan'],
            'rows' => $rows,
            'summaryText' => "Total {$pengembalian->count()} sesi pemeriksaan pengembalian.",
        ];
    }

    private function keterlambatanReport(string $tanggalMulai, string $tanggalSelesai): array
    {
        $transaksi = Transaksi::query()
            ->with(['penyewa', 'detailTransaksi' => function ($q): void {
                $q->whereDoesntHave('detailPengembalian')->with('barang');
            }])
            ->where('status', '!=', Transaksi::STATUS_SELESAI)
            ->whereDate('tanggal_jatuh_tempo', '<', today()->toDateString())
            ->whereDate('tanggal_jatuh_tempo', '>=', $tanggalMulai)
            ->whereDate('tanggal_jatuh_tempo', '<=', $tanggalSelesai)
            ->orderBy('tanggal_jatuh_tempo')
            ->get()
            ->filter(fn (Transaksi $tx): bool => $tx->detailTransaksi->isNotEmpty())
            ->values();

        $rows = $transaksi->map(function (Transaksi $tx): array {
            $unreturned = $tx->detailTransaksi
                ->map(fn ($d): string => ($d->barang?->kode_barang ?? '-').' - '.($d->barang?->nama_barang ?? '-'))
                ->implode('; ');

            return [
                $tx->no_transaksi,
                $tx->penyewa?->nama ?? '-',
                $tx->penyewa?->no_telepon ?? '-',
                $tx->tanggal_sewa?->format('d/m/Y') ?? '-',
                $tx->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-',
                $tx->overdue_days.' hari',
                $unreturned,
            ];
        });

        return [
            'jenis' => 'keterlambatan',
            'judul' => 'Laporan Keterlambatan / Jatuh Tempo',
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'statusFilter' => null,
            'kategoriId' => null,
            'headers' => ['No. Transaksi', 'Penyewa', 'No. Telepon', 'Tgl Sewa', 'Jatuh Tempo', 'Terlambat', 'Barang Belum Kembali'],
            'rows' => $rows,
            'summaryText' => "Terdapat {$transaksi->count()} transaksi terlambat pada rentang tanggal jatuh tempo tersebut.",
        ];
    }

    private function kerusakanKehilanganReport(string $tanggalMulai, string $tanggalSelesai): array
    {
        $insiden = DetailPengembalian::query()
            ->with(['pengembalian.transaksi.penyewa', 'pengembalian.user', 'detailTransaksi.barang'])
            ->whereIn('kondisi_kembali', [
                DetailPengembalian::KONDISI_RUSAK,
                DetailPengembalian::KONDISI_BELUM_DITEMUKAN,
            ])
            ->whereHas('pengembalian', function ($q) use ($tanggalMulai, $tanggalSelesai): void {
                $q->whereDate('tanggal_pemeriksaan', '>=', $tanggalMulai)
                    ->whereDate('tanggal_pemeriksaan', '<=', $tanggalSelesai);
            })
            ->orderByDesc('id')
            ->get();

        $rows = $insiden->map(function (DetailPengembalian $dp): array {
            $barang = $dp->detailTransaksi?->barang;
            $tx = $dp->pengembalian?->transaksi;

            return [
                $dp->pengembalian?->tanggal_pemeriksaan?->format('d/m/Y H:i') ?? '-',
                $tx?->no_transaksi ?? '-',
                $tx?->penyewa?->nama ?? '-',
                $barang?->kode_barang ?? '-',
                $barang?->nama_barang ?? '-',
                $dp->kondisi_label,
                $barang?->status_label ?? '-',
                $dp->catatan ?? '-',
            ];
        });

        return [
            'jenis' => 'kerusakan_kehilangan',
            'judul' => 'Laporan Kerusakan & Kehilangan Barang',
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'statusFilter' => null,
            'kategoriId' => null,
            'headers' => ['Tgl Pemeriksaan', 'No. Transaksi', 'Penyewa', 'Kode Barang', 'Nama Barang', 'Hasil Pemeriksaan', 'Status Saat Ini', 'Catatan'],
            'rows' => $rows,
            'summaryText' => "Tercatat {$insiden->count()} insiden kerusakan/kehilangan pada periode dipilih.",
        ];
    }
}
