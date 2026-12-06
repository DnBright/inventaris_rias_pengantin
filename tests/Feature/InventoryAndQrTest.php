<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryAndQrTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_kategori_and_barang_with_auto_qr_and_lookup(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/kategori', [
            'nama_kategori' => 'Kebaya Pengantin',
            'keterangan' => 'Busana pengantin',
        ])->assertRedirect('/kategori');

        $kategori = KategoriBarang::query()->firstOrFail();

        $this->post('/barang', [
            'kategori_id' => $kategori->id,
            'kode_barang' => 'kb-101',
            'nama_barang' => 'Kebaya Akad Putih',
            'qr_code' => '',
            'kondisi' => 'baik',
            'harga_sewa' => 250000,
        ])->assertRedirect();

        $barang = Barang::query()->where('kode_barang', 'KB-101')->firstOrFail();
        $this->assertSame('QR-KB-101', $barang->qr_code);
        $this->assertSame(Barang::STATUS_TERSEDIA, $barang->status);

        $this->get(route('barang.show', $barang))
            ->assertOk()
            ->assertSee('QR-KB-101')
            ->assertSee('<svg', false);

        $this->get(route('barang.qr-label', $barang))
            ->assertOk()
            ->assertSee('KB-101');

        $this->get(route('barang.qr-download', $barang))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml');

        $this->getJson(route('api.qr-lookup', ['code' => 'QR-KB-101']))
            ->assertOk()
            ->assertJsonPath('found', true)
            ->assertJsonPath('barang.kode_barang', 'KB-101')
            ->assertJsonPath('barang.is_available', true);

        $this->getJson(route('api.qr-lookup', ['code' => 'kb-101']))
            ->assertOk()
            ->assertJsonPath('found', true)
            ->assertJsonPath('barang.id', $barang->id);

        // Mark item rusak via edit, then recover status via resolveStatus
        $this->put(route('barang.update', $barang), [
            'kategori_id' => $kategori->id,
            'kode_barang' => 'KB-101',
            'nama_barang' => 'Kebaya Akad Putih',
            'qr_code' => 'QR-KB-101',
            'kondisi' => 'rusak',
            'harga_sewa' => 250000,
        ])->assertRedirect(route('barang.show', $barang));

        $this->assertSame(Barang::STATUS_RUSAK, $barang->fresh()->status);

        $this->post(route('barang.resolve-status', $barang), [
            'keterangan' => 'Sudah selesai dijahit ulang',
        ])->assertRedirect();

        $this->assertSame(Barang::STATUS_TERSEDIA, $barang->fresh()->status);
    }
}
