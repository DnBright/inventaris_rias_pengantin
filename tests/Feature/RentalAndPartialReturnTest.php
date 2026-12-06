<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\DetailPengembalian;
use App\Models\DetailTransaksi;
use App\Models\KategoriBarang;
use App\Models\Penyewa;
use App\Models\RiwayatBarang;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalAndPartialReturnTest extends TestCase
{
    use RefreshDatabase;

    public function test_rental_blocks_double_booking_and_supports_partial_returns(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $kategori = KategoriBarang::query()->create(['nama_kategori' => 'Aksesoris']);
        $barang1 = Barang::query()->create([
            'kategori_id' => $kategori->id,
            'kode_barang' => 'MH-010',
            'nama_barang' => 'Mahkota Silver',
            'qr_code' => 'QR-MH-010',
            'kondisi' => Barang::KONDISI_BAIK,
            'status' => Barang::STATUS_TERSEDIA,
            'harga_sewa' => 150000,
        ]);
        $barang2 = Barang::query()->create([
            'kategori_id' => $kategori->id,
            'kode_barang' => 'KL-010',
            'nama_barang' => 'Kalung Mutiara',
            'qr_code' => 'QR-KL-010',
            'kondisi' => Barang::KONDISI_BAIK,
            'status' => Barang::STATUS_TERSEDIA,
            'harga_sewa' => 100000,
        ]);
        $barang3 = Barang::query()->create([
            'kategori_id' => $kategori->id,
            'kode_barang' => 'AT-010',
            'nama_barang' => 'Anting Tidak Terkait',
            'qr_code' => 'QR-AT-010',
            'kondisi' => Barang::KONDISI_BAIK,
            'status' => Barang::STATUS_TERSEDIA,
            'harga_sewa' => 50000,
        ]);

        $penyewa = Penyewa::query()->create([
            'nama' => 'Siti Aminah',
            'no_telepon' => '08123456789',
        ]);

        // Create rental with 2 items
        $this->post('/transaksi', [
            'penyewa_id' => $penyewa->id,
            'no_transaksi' => 'TRX-TEST-001',
            'tanggal_sewa' => now()->toDateString(),
            'tanggal_jatuh_tempo' => now()->addDays(2)->toDateString(),
            'items' => [
                ['barang_id' => $barang1->id, 'harga_sewa' => 150000],
                ['barang_id' => $barang2->id, 'harga_sewa' => 100000],
            ],
        ])->assertRedirect();

        $tx = Transaksi::query()->where('no_transaksi', 'TRX-TEST-001')->firstOrFail();
        $this->assertSame(Transaksi::STATUS_AKTIF, $tx->status);
        $this->assertSame(Barang::STATUS_DISEWA, $barang1->fresh()->status);
        $this->assertSame(Barang::STATUS_DISEWA, $barang2->fresh()->status);

        // Attempt double-booking barang1 must fail
        $this->post('/transaksi', [
            'penyewa_id' => $penyewa->id,
            'no_transaksi' => 'TRX-TEST-002',
            'tanggal_sewa' => now()->toDateString(),
            'tanggal_jatuh_tempo' => now()->addDays(2)->toDateString(),
            'items' => [
                ['barang_id' => $barang1->id, 'harga_sewa' => 150000],
            ],
        ])->assertSessionHasErrors('items');

        // QR match check on pengembalian: unrelated item returns warning (422)
        $this->getJson(route('api.pengembalian.match-qr', ['transaksi' => $tx->id, 'code' => 'QR-AT-010']))
            ->assertStatus(422)
            ->assertJsonPath('matched', false);

        // QR match check on barang1 succeeds
        $detail1 = DetailTransaksi::query()->where('transaksi_id', $tx->id)->where('barang_id', $barang1->id)->firstOrFail();
        $detail2 = DetailTransaksi::query()->where('transaksi_id', $tx->id)->where('barang_id', $barang2->id)->firstOrFail();

        $this->getJson(route('api.pengembalian.match-qr', ['transaksi' => $tx->id, 'code' => 'QR-MH-010']))
            ->assertOk()
            ->assertJsonPath('matched', true)
            ->assertJsonPath('detail_transaksi_id', $detail1->id);

        // Partial return: return ONLY barang1 in good condition
        $this->post('/pengembalian', [
            'transaksi_id' => $tx->id,
            'tanggal_pemeriksaan' => now()->format('Y-m-d H:i:s'),
            'keterangan' => 'Tahap 1',
            'items' => [
                [
                    'detail_transaksi_id' => $detail1->id,
                    'kondisi_kembali' => DetailPengembalian::KONDISI_BAIK,
                    'catatan' => 'Aman',
                ],
            ],
        ])->assertRedirect(route('transaksi.show', $tx));

        $this->assertSame(Transaksi::STATUS_SEBAGIAN_KEMBALI, $tx->fresh()->status);
        $this->assertSame(Barang::STATUS_TERSEDIA, $barang1->fresh()->status);
        $this->assertSame(Barang::STATUS_DISEWA, $barang2->fresh()->status);

        // Second return: barang2 is marked rusak
        $this->post('/pengembalian', [
            'transaksi_id' => $tx->id,
            'tanggal_pemeriksaan' => now()->format('Y-m-d H:i:s'),
            'keterangan' => 'Tahap 2',
            'items' => [
                [
                    'detail_transaksi_id' => $detail2->id,
                    'kondisi_kembali' => DetailPengembalian::KONDISI_RUSAK,
                    'catatan' => 'Pengait patah',
                ],
            ],
        ])->assertRedirect(route('transaksi.show', $tx));

        $this->assertSame(Transaksi::STATUS_SELESAI, $tx->fresh()->status);
        $this->assertSame(Barang::STATUS_RUSAK, $barang2->fresh()->status);
        $this->assertGreaterThanOrEqual(4, RiwayatBarang::query()->count());
    }
}
