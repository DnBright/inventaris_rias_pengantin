<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Penyewa;
use App\Models\RiwayatBarang;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $status = $request->input('status');

        $transaksi = Transaksi::query()
            ->with(['penyewa', 'user', 'detailTransaksi.barang', 'detailTransaksi.detailPengembalian'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('no_transaksi', 'like', "%{$search}%")
                        ->orWhereHas('penyewa', function ($p) use ($search): void {
                            $p->where('nama', 'like', "%{$search}%")
                                ->orWhere('no_telepon', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status === 'terlambat', function ($query): void {
                $query->where('status', '!=', Transaksi::STATUS_SELESAI)
                    ->whereDate('tanggal_jatuh_tempo', '<', today()->toDateString());
            })
            ->when($status && $status !== 'terlambat', fn ($query) => $query->where('status', $status))
            ->orderByDesc('tanggal_sewa')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('transaksi.index', compact('transaksi', 'search', 'status'));
    }

    public function create(Request $request): View
    {
        $penyewaList = Penyewa::query()->orderBy('nama')->get();
        $barangTersedia = Barang::query()
            ->with('kategori')
            ->where('status', Barang::STATUS_TERSEDIA)
            ->whereDoesntHave('detailTransaksi', function ($query): void {
                $query->whereDoesntHave('detailPengembalian')
                    ->whereHas('transaksi', function ($tx): void {
                        $tx->where('status', '!=', Transaksi::STATUS_SELESAI);
                    });
            })
            ->orderBy('kode_barang')
            ->get();

        $suggestedNoTransaksi = $this->generateNoTransaksi();
        $preselectedBarangId = $request->integer('barang_id') ?: null;

        return view('transaksi.create', compact(
            'penyewaList',
            'barangTersedia',
            'suggestedNoTransaksi',
            'preselectedBarangId'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'penyewa_id' => ['required', 'exists:penyewa,id'],
            'no_transaksi' => ['required', 'string', 'max:60', 'unique:transaksi,no_transaksi'],
            'tanggal_sewa' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_sewa'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'integer', 'distinct', 'exists:barang,id'],
            'items.*.harga_sewa' => ['required', 'integer', 'min:0'],
        ], [
            'penyewa_id.required' => 'Penyewa wajib dipilih.',
            'no_transaksi.required' => 'Nomor transaksi wajib diisi.',
            'no_transaksi.unique' => 'Nomor transaksi sudah digunakan.',
            'tanggal_jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh lebih awal dari tanggal sewa.',
            'items.required' => 'Pilih minimal satu barang untuk disewakan.',
            'items.min' => 'Pilih minimal satu barang untuk disewakan.',
            'items.*.barang_id.distinct' => 'Barang yang sama tidak dapat dimasukkan lebih dari satu kali.',
        ]);

        $penyewa = Penyewa::query()->findOrFail($validated['penyewa_id']);
        $itemsInput = collect($validated['items']);
        $barangIds = $itemsInput->pluck('barang_id')->map(fn ($id): int => (int) $id)->all();

        $transaksi = DB::transaction(function () use ($validated, $penyewa, $itemsInput, $barangIds): Transaksi {
            $lockedBarang = Barang::query()
                ->whereIn('id', $barangIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($itemsInput as $index => $itemRow) {
                $barangId = (int) $itemRow['barang_id'];
                /** @var Barang|null $barang */
                $barang = $lockedBarang->get($barangId);

                if ($barang === null) {
                    throw ValidationException::withMessages([
                        "items.{$index}.barang_id" => 'Barang tidak ditemukan.',
                    ]);
                }

                if ($barang->status !== Barang::STATUS_TERSEDIA || $barang->hasUnreturnedActiveRental()) {
                    throw ValidationException::withMessages([
                        'items' => "Barang {$barang->kode_barang} ({$barang->nama_barang}) tidak tersedia atau sedang berada dalam transaksi aktif lain.",
                    ]);
                }
            }

            $tx = Transaksi::query()->create([
                'user_id' => Auth::id(),
                'penyewa_id' => $penyewa->id,
                'no_transaksi' => strtoupper(trim($validated['no_transaksi'])),
                'tanggal_sewa' => $validated['tanggal_sewa'],
                'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                'status' => Transaksi::STATUS_AKTIF,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($itemsInput as $itemRow) {
                $barangId = (int) $itemRow['barang_id'];
                /** @var Barang $barang */
                $barang = $lockedBarang->get($barangId);

                DetailTransaksi::query()->create([
                    'transaksi_id' => $tx->id,
                    'barang_id' => $barang->id,
                    'harga_sewa' => (int) $itemRow['harga_sewa'],
                ]);

                $barang->update(['status' => Barang::STATUS_DISEWA]);

                RiwayatBarang::query()->create([
                    'barang_id' => $barang->id,
                    'user_id' => Auth::id(),
                    'status_sebelumnya' => Barang::STATUS_TERSEDIA,
                    'status_baru' => Barang::STATUS_DISEWA,
                    'tanggal' => now(),
                    'keterangan' => "Disewakan pada transaksi {$tx->no_transaksi} oleh {$penyewa->nama} (jatuh tempo {$tx->tanggal_jatuh_tempo->format('d/m/Y')}).",
                ]);
            }

            return $tx;
        });

        return redirect()->route('transaksi.show', $transaksi)
            ->with('success', "Transaksi penyewaan {$transaksi->no_transaksi} berhasil disimpan.");
    }

    public function show(Transaksi $transaksi): View
    {
        $transaksi->load([
            'penyewa',
            'user',
            'detailTransaksi.barang.kategori',
            'detailTransaksi.detailPengembalian.pengembalian.user',
            'pengembalian.user',
            'pengembalian.detailPengembalian.detailTransaksi.barang',
        ]);

        return view('transaksi.show', compact('transaksi'));
    }

    private function generateNoTransaksi(): string
    {
        $prefix = 'TRX-'.now()->format('Ymd').'-';
        $latest = Transaksi::query()
            ->where('no_transaksi', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('no_transaksi');

        $nextNumber = 1;
        if ($latest !== null) {
            $suffix = (int) substr($latest, strlen($prefix));
            $nextNumber = $suffix + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
