<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\KategoriBarang;
use App\Models\Penyewa;
use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OverdueReminderAndReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_overdue_items_are_automatically_flagged_and_shown_on_dashboard(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $kategori = KategoriBarang::query()->create(['nama_kategori' => 'Kebaya']);
        $barang = Barang::query()->create([
            'kategori_id' => $kategori->id,
            'kode_barang' => 'KB-999',
            'nama_barang' => 'Kebaya Uji Terlambat',
            'qr_code' => 'QR-KB-999',
            'kondisi' => Barang::KONDISI_BAIK,
            'status' => Barang::STATUS_DISEWA,
            'harga_sewa' => 300000,
        ]);

        $penyewa = Penyewa::query()->create([
            'nama' => 'Rina Terlambat',
            'no_telepon' => '081999888777',
        ]);

        $tx = Transaksi::query()->create([
            'user_id' => $user->id,
            'penyewa_id' => $penyewa->id,
            'no_transaksi' => 'TRX-OVERDUE-001',
            'tanggal_sewa' => now()->subDays(5)->toDateString(),
            'tanggal_jatuh_tempo' => now()->subDays(2)->toDateString(),
            'status' => Transaksi::STATUS_AKTIF,
        ]);

        DetailTransaksi::query()->create([
            'transaksi_id' => $tx->id,
            'barang_id' => $barang->id,
            'harga_sewa' => 300000,
        ]);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('TRX-OVERDUE-001')
            ->assertSee('Rina Terlambat')
            ->assertSee('081999888777')
            ->assertSee('KB-999');

        $this->assertSame(Barang::STATUS_TERLAMBAT, $barang->fresh()->status);
    }

    public function test_sync_overdue_command_only_flags_disewa_items_and_preserves_rusak_or_hilang(): void
    {
        $user = User::factory()->create();
        $kategori = KategoriBarang::query()->create(['nama_kategori' => 'Perhiasan']);

        $barangDisewa = Barang::query()->create([
            'kategori_id' => $kategori->id,
            'kode_barang' => 'KL-777',
            'nama_barang' => 'Kalung Uji Command',
            'qr_code' => 'QR-KL-777',
            'kondisi' => Barang::KONDISI_BAIK,
            'status' => Barang::STATUS_DISEWA,
            'harga_sewa' => 100000,
        ]);
        $barangRusak = Barang::query()->create([
            'kategori_id' => $kategori->id,
            'kode_barang' => 'KL-778',
            'nama_barang' => 'Kalung Rusak Uji',
            'qr_code' => 'QR-KL-778',
            'kondisi' => Barang::KONDISI_RUSAK,
            'status' => Barang::STATUS_RUSAK,
            'harga_sewa' => 100000,
        ]);

        $penyewa = Penyewa::query()->create([
            'nama' => 'Dewi Uji',
            'no_telepon' => '081111222333',
        ]);

        $tx = Transaksi::query()->create([
            'user_id' => $user->id,
            'penyewa_id' => $penyewa->id,
            'no_transaksi' => 'TRX-CMD-001',
            'tanggal_sewa' => now()->subDays(4)->toDateString(),
            'tanggal_jatuh_tempo' => now()->subDay()->toDateString(),
            'status' => Transaksi::STATUS_AKTIF,
        ]);

        DetailTransaksi::query()->create([
            'transaksi_id' => $tx->id,
            'barang_id' => $barangDisewa->id,
            'harga_sewa' => 100000,
        ]);
        DetailTransaksi::query()->create([
            'transaksi_id' => $tx->id,
            'barang_id' => $barangRusak->id,
            'harga_sewa' => 100000,
        ]);

        $this->artisan('app:sync-overdue-rentals')->assertSuccessful();

        $this->assertSame(Barang::STATUS_TERLAMBAT, $barangDisewa->fresh()->status);
        $this->assertSame(Barang::STATUS_RUSAK, $barangRusak->fresh()->status);
    }

    public function test_seeder_and_all_pages_and_reports_work(): void
    {
        $this->seed(DatabaseSeeder::class);
        // Re-running seeder must be idempotent without duplicate errors
        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThan(20, Barang::query()->count());
        $this->assertSame(26, Barang::query()->count());

        $admin = User::query()->where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $this->get('/dashboard')->assertOk();
        $this->get('/kategori')->assertOk();
        $this->get('/barang')->assertOk();
        $this->get('/barang/qr-print')->assertOk();
        $this->get('/penyewa')->assertOk();
        $this->get('/transaksi')->assertOk();
        $this->get('/transaksi/create')->assertOk();
        $this->get('/pengembalian')->assertOk();
        $this->get('/pengembalian/create')->assertOk();
        $this->get('/monitoring')->assertOk();
        $this->get('/riwayat-barang')->assertOk();
        $this->get('/scan-qr')->assertOk();

        $activeTx = Transaksi::query()->where('status', '!=', Transaksi::STATUS_SELESAI)->firstOrFail();
        $this->get(route('transaksi.show', $activeTx))->assertOk();
        $this->get(route('pengembalian.create', ['transaksi_id' => $activeTx->id]))->assertOk();

        $penyewaWithTx = Penyewa::query()->has('transaksi')->firstOrFail();
        $this->get(route('penyewa.show', $penyewaWithTx))->assertOk();
        $this->delete(route('penyewa.destroy', $penyewaWithTx))->assertSessionHas('error');

        foreach (['inventaris', 'penyewaan', 'pengembalian', 'keterlambatan', 'kerusakan_kehilangan'] as $jenis) {
            $this->get(route('laporan.index', ['jenis' => $jenis]))->assertOk();
            $this->get(route('laporan.print', ['jenis' => $jenis]))->assertOk();
            $this->get(route('laporan.export-csv', ['jenis' => $jenis]))->assertOk();
            $this->get(route('laporan.export-pdf', ['jenis' => $jenis]))
                ->assertOk()
                ->assertHeader('Content-Type', 'application/pdf');
        }
    }
}
