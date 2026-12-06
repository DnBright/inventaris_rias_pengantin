<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPengembalian;
use App\Models\DetailTransaksi;
use App\Models\Pengembalian;
use App\Models\RiwayatBarang;
use App\Models\Transaksi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengembalianController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $pengembalian = Pengembalian::query()
            ->with(['transaksi.penyewa', 'user', 'detailPengembalian.detailTransaksi.barang'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('transaksi', function ($tx) use ($search): void {
                    $tx->where('no_transaksi', 'like', "%{$search}%")
                        ->orWhereHas('penyewa', fn ($p) => $p->where('nama', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('tanggal_pemeriksaan')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('pengembalian.index', compact('pengembalian', 'search'));
    }

    public function create(Request $request): View
    {
        $activeTransaksiList = Transaksi::query()
            ->with(['penyewa', 'detailTransaksi' => function ($query): void {
                $query->whereDoesntHave('detailPengembalian')->with('barang');
            }])
            ->where('status', '!=', Transaksi::STATUS_SELESAI)
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        $selectedTransaksi = null;
        $transaksiId = $request->integer('transaksi_id');
        if ($transaksiId > 0) {
            $selectedTransaksi = Transaksi::query()
                ->with([
                    'penyewa',
                    'detailTransaksi.barang.kategori',
                    'detailTransaksi.detailPengembalian.pengembalian',
                ])
                ->where('status', '!=', Transaksi::STATUS_SELESAI)
                ->find($transaksiId);
        }

        return view('pengembalian.create', compact('activeTransaksiList', 'selectedTransaksi'));
    }

    public function matchQr(Request $request, Transaksi $transaksi): JsonResponse
    {
        $code = trim((string) $request->query('code', ''));
        if ($code === '') {
            return response()->json([
                'matched' => false,
                'message' => 'Kode QR atau kode barang tidak boleh kosong.',
            ], 422);
        }

        $normalized = strtoupper($code);
        $barang = Barang::query()
            ->whereRaw('UPPER(qr_code) = ?', [$normalized])
            ->orWhereRaw('UPPER(kode_barang) = ?', [$normalized])
            ->first();

        if ($barang === null) {
            return response()->json([
                'matched' => false,
                'message' => "Barang dengan kode '{$code}' tidak ditemukan di inventaris.",
            ], 404);
        }

        $detail = DetailTransaksi::query()
            ->with('detailPengembalian')
            ->where('transaksi_id', $transaksi->id)
            ->where('barang_id', $barang->id)
            ->first();

        if ($detail === null) {
            return response()->json([
                'matched' => false,
                'message' => "Peringatan: {$barang->kode_barang} ({$barang->nama_barang}) TIDAK termasuk dalam transaksi {$transaksi->no_transaksi}.",
            ], 422);
        }

        if ($detail->detailPengembalian !== null) {
            return response()->json([
                'matched' => false,
                'message' => "Barang {$barang->kode_barang} ({$barang->nama_barang}) sudah diproses pada pengembalian sebelumnya.",
            ], 422);
        }

        return response()->json([
            'matched' => true,
            'detail_transaksi_id' => $detail->id,
            'barang' => [
                'id' => $barang->id,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
            ],
            'message' => "Barang {$barang->kode_barang} ({$barang->nama_barang}) cocok dan ditandai untuk pemeriksaan.",
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'transaksi_id' => ['required', 'exists:transaksi,id'],
            'tanggal_pemeriksaan' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.detail_transaksi_id' => ['required', 'integer', 'distinct', 'exists:detail_transaksi,id'],
            'items.*.kondisi_kembali' => [
                'required',
                Rule::in([
                    DetailPengembalian::KONDISI_BAIK,
                    DetailPengembalian::KONDISI_RUSAK,
                    DetailPengembalian::KONDISI_BELUM_DITEMUKAN,
                ]),
            ],
            'items.*.catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'transaksi_id.required' => 'Transaksi penyewaan wajib dipilih.',
            'items.required' => 'Pilih atau pindai minimal satu barang yang diperiksa/dikembalikan.',
            'items.min' => 'Pilih atau pindai minimal satu barang yang diperiksa/dikembalikan.',
        ]);

        $itemsInput = collect($validated['items']);

        $pengembalian = DB::transaction(function () use ($validated, $itemsInput): Pengembalian {
            /** @var Transaksi $transaksi */
            $transaksi = Transaksi::query()
                ->with('penyewa')
                ->lockForUpdate()
                ->findOrFail($validated['transaksi_id']);

            if ($transaksi->status === Transaksi::STATUS_SELESAI) {
                throw ValidationException::withMessages([
                    'transaksi_id' => "Transaksi {$transaksi->no_transaksi} sudah berstatus selesai.",
                ]);
            }

            $detailIds = $itemsInput->pluck('detail_transaksi_id')->map(fn ($id): int => (int) $id)->all();
            $details = DetailTransaksi::query()
                ->with(['detailPengembalian', 'barang'])
                ->where('transaksi_id', $transaksi->id)
                ->whereIn('id', $detailIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($itemsInput as $index => $row) {
                $detailId = (int) $row['detail_transaksi_id'];
                /** @var DetailTransaksi|null $detail */
                $detail = $details->get($detailId);

                if ($detail === null) {
                    throw ValidationException::withMessages([
                        "items.{$index}.detail_transaksi_id" => 'Barang tidak sesuai dengan transaksi yang dipilih.',
                    ]);
                }

                if ($detail->detailPengembalian !== null) {
                    throw ValidationException::withMessages([
                        "items.{$index}.detail_transaksi_id" => "Barang {$detail->barang->kode_barang} sudah pernah diproses pengembaliannya.",
                    ]);
                }
            }

            $barangIds = $details->pluck('barang_id')->all();
            $lockedBarang = Barang::query()
                ->whereIn('id', $barangIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $returnRecord = Pengembalian::query()->create([
                'transaksi_id' => $transaksi->id,
                'user_id' => Auth::id(),
                'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            foreach ($itemsInput as $row) {
                /** @var DetailTransaksi $detail */
                $detail = $details->get((int) $row['detail_transaksi_id']);
                /** @var Barang $barang */
                $barang = $lockedBarang->get($detail->barang_id);
                $kondisiKembali = $row['kondisi_kembali'];
                $catatanItem = $row['catatan'] ?? null;

                DetailPengembalian::query()->create([
                    'pengembalian_id' => $returnRecord->id,
                    'detail_transaksi_id' => $detail->id,
                    'kondisi_kembali' => $kondisiKembali,
                    'catatan' => $catatanItem,
                ]);

                $statusSebelumnya = $barang->status;
                [$statusBaru, $kondisiBaru] = match ($kondisiKembali) {
                    DetailPengembalian::KONDISI_RUSAK => [Barang::STATUS_RUSAK, Barang::KONDISI_RUSAK],
                    DetailPengembalian::KONDISI_BELUM_DITEMUKAN => [Barang::STATUS_HILANG, Barang::KONDISI_HILANG],
                    default => [Barang::STATUS_TERSEDIA, Barang::KONDISI_BAIK],
                };

                $barang->update([
                    'status' => $statusBaru,
                    'kondisi' => $kondisiBaru,
                ]);

                $labelKondisi = DetailPengembalian::kondisiLabels()[$kondisiKembali] ?? $kondisiKembali;
                $ketRiwayat = "Pemeriksaan pengembalian transaksi {$transaksi->no_transaksi} ({$labelKondisi})";
                if ($catatanItem !== null && trim($catatanItem) !== '') {
                    $ketRiwayat .= ": {$catatanItem}";
                }

                RiwayatBarang::query()->create([
                    'barang_id' => $barang->id,
                    'user_id' => Auth::id(),
                    'status_sebelumnya' => $statusSebelumnya,
                    'status_baru' => $statusBaru,
                    'tanggal' => $validated['tanggal_pemeriksaan'],
                    'keterangan' => $ketRiwayat,
                ]);
            }

            $remainingCount = DetailTransaksi::query()
                ->where('transaksi_id', $transaksi->id)
                ->whereDoesntHave('detailPengembalian')
                ->count();

            $transaksi->update([
                'status' => $remainingCount === 0
                    ? Transaksi::STATUS_SELESAI
                    : Transaksi::STATUS_SEBAGIAN_KEMBALI,
            ]);

            return $returnRecord;
        });

        $pengembalian->load('transaksi');
        $statusMsg = $pengembalian->transaksi->status === Transaksi::STATUS_SELESAI
            ? "Seluruh barang transaksi {$pengembalian->transaksi->no_transaksi} telah selesai diproses."
            : "Pengembalian bertahap untuk {$pengembalian->transaksi->no_transaksi} berhasil dicatat. Barang yang belum kembali masih berstatus aktif.";

        return redirect()->route('transaksi.show', $pengembalian->transaksi)
            ->with('success', $statusMsg);
    }

    public function show(Pengembalian $pengembalian): View
    {
        $pengembalian->load([
            'transaksi.penyewa',
            'user',
            'detailPengembalian.detailTransaksi.barang.kategori',
        ]);

        return view('pengembalian.show', compact('pengembalian'));
    }
}
