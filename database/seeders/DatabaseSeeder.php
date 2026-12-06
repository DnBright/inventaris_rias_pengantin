<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\DetailPengembalian;
use App\Models\DetailTransaksi;
use App\Models\KategoriBarang;
use App\Models\Pengembalian;
use App\Models\Penyewa;
use App\Models\RiwayatBarang;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::query()->create([
            'nama' => 'Sari Wijaya (Owner)',
            'username' => 'owner',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        $admin = User::query()->create([
            'nama' => 'Rina Putri (Admin)',
            'username' => 'admin',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $katKebaya = KategoriBarang::query()->create([
            'nama_kategori' => 'Kebaya & Busana Pengantin',
            'keterangan' => 'Kebaya akad, kebaya resepsi, gaun pengantin, dan beskap.',
        ]);
        $katMahkota = KategoriBarang::query()->create([
            'nama_kategori' => 'Mahkota & Siger',
            'keterangan' => 'Mahkota modern, siger Sunda, cunduk mentul, dan hiasan kepala.',
        ]);
        $katPerhiasan = KategoriBarang::query()->create([
            'nama_kategori' => 'Perhiasan & Aksesoris',
            'keterangan' => 'Kalung, anting, gelang, bros, dan aksesoris rias satuan.',
        ]);
        $katSepatu = KategoriBarang::query()->create([
            'nama_kategori' => 'Sepatu & Selop',
            'keterangan' => 'Sepatu heels pengantin, selop bordir wanita dan pria.',
        ]);
        $katSelendang = KategoriBarang::query()->create([
            'nama_kategori' => 'Selendang & Kain',
            'keterangan' => 'Selendang tile, kain jarik batik tulis, dan veil pengantin.',
        ]);

        $itemsData = [
            [$katKebaya->id, 'KB-001', 'Kebaya Akad Putih Payet Mutiara (Size M)', 'baik', 'tersedia', 350000, 'Bahan brokat Prancis, simpan di cover gantung.'],
            [$katKebaya->id, 'KB-002', 'Kebaya Resepsi Gold Bordir Mewah (Size L)', 'baik', 'disewa', 450000, 'Disertai kancing kait cadangan di bagian dalam.'],
            [$katKebaya->id, 'KB-003', 'Kebaya Modern Dusty Rose Ekor Panjang (Size M)', 'baik', 'terlambat', 500000, 'Perlu cek bagian ekor bawah saat kembali.'],
            [$katKebaya->id, 'KB-004', 'Beskap Jawa Hitam Beludru Emas (Size L)', 'baik', 'tersedia', 300000, 'Lengkap dengan rantai saku.'],
            [$katMahkota->id, 'MH-001', 'Mahkota Pengantin Kristal Silver', 'baik', 'tersedia', 150000, 'Simpan dalam kotak beludru biru.'],
            [$katMahkota->id, 'MH-002', 'Siger Sunda Melati Gold Premium', 'baik', 'terlambat', 225000, 'Aksesoris kepala siger lengkap dengan peniti khusus.'],
            [$katMahkota->id, 'MH-003', 'Cunduk Mentul 7 Tangkai Emas', 'rusak', 'rusak', 120000, '2 tangkai pegas longgar, perlu diperbaiki pengrajin.'],
            [$katPerhiasan->id, 'KL-001', 'Kalung Pengantin Choker Mutiara Zircon', 'baik', 'tersedia', 100000, 'Bersihkan dengan kain mikrofiber setelah dipakai.'],
            [$katPerhiasan->id, 'KL-002', 'Kalung Adat Susun Tiga Lapis Emas', 'baik', 'terlambat', 135000, 'Pengait belakang dicek ulang saat kembali.'],
            [$katPerhiasan->id, 'AT-001', 'Anting Tusuk Kristal Teardrop Silver', 'baik', 'disewa', 65000, 'Pasangan lengkap dengan stopper silikon.'],
            [$katPerhiasan->id, 'AT-002', 'Anting Jurai Pengantin Emas Klasik', 'hilang', 'hilang', 75000, 'Satu sisi tidak ditemukan saat pemeriksaan pengembalian.'],
            [$katPerhiasan->id, 'GL-001', 'Gelang Pengantin Ukir Emas (Sepasang)', 'baik', 'tersedia', 85000, 'Diameter standar dengan pengunci samping.'],
            [$katSepatu->id, 'SP-001', 'Heels Pengantin Satin Putih 7cm (Size 38)', 'baik', 'tersedia', 110000, 'Sol anti-slip sudah terpasang.'],
            [$katSepatu->id, 'SP-002', 'Selop Pengantin Bordir Emas (Size 39)', 'baik', 'tersedia', 90000, 'Disimpan dengan silica gel di dalam dus.'],
            [$katSelendang->id, 'SL-001', 'Selendang Tile Bordir Mutiara Putih 2.5m', 'baik', 'tersedia', 95000, 'Jangan disetrika suhu tinggi, gunakan steamer.'],
            [$katSelendang->id, 'SL-002', 'Kain Jarik Batik Sogan Tulis Halus', 'baik', 'tersedia', 125000, 'Sudah diwiru rapi siap pakai.'],
        ];

        $barangMap = [];
        foreach ($itemsData as $row) {
            [$katId, $kode, $nama, $kondisi, $status, $harga, $catatan] = $row;
            $item = Barang::query()->create([
                'kategori_id' => $katId,
                'kode_barang' => $kode,
                'nama_barang' => $nama,
                'qr_code' => 'QR-'.$kode,
                'kondisi' => $kondisi,
                'status' => $status,
                'harga_sewa' => $harga,
                'catatan' => $catatan,
            ]);
            $barangMap[$kode] = $item;

            RiwayatBarang::query()->create([
                'barang_id' => $item->id,
                'user_id' => $owner->id,
                'status_sebelumnya' => null,
                'status_baru' => Barang::STATUS_TERSEDIA,
                'tanggal' => now()->subDays(30),
                'keterangan' => 'Registrasi awal inventaris perlengkapan rias pengantin.',
            ]);
        }

        $penyewa1 = Penyewa::query()->create([
            'nama' => 'Nadia Kusuma',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Melati No. 14, Kec. Coblong, Bandung',
            'identitas' => 'KTP 3273014506950001',
        ]);
        $penyewa2 = Penyewa::query()->create([
            'nama' => 'Dewi Anggraini',
            'no_telepon' => '082198765432',
            'alamat' => 'Perum Griya Indah Blok B-7, Cimahi',
            'identitas' => 'KTP 3277025108960004',
        ]);
        $penyewa3 = Penyewa::query()->create([
            'nama' => 'Fitri Handayani',
            'no_telepon' => '085611223344',
            'alamat' => 'Jl. Kenanga Raya No. 88, Lembang',
            'identitas' => 'KTP 3217036204970002',
        ]);
        $penyewa4 = Penyewa::query()->create([
            'nama' => 'Larasati Permata',
            'no_telepon' => '081377889900',
            'alamat' => 'Komplek Buah Batu Regency Kav. 12, Bandung',
            'identitas' => 'KTP 3273124401940008',
        ]);
        $penyewa5 = Penyewa::query()->create([
            'nama' => 'Aulia Rahman',
            'no_telepon' => '087855667788',
            'alamat' => 'Jl. Setiabudi No. 102, Bandung',
            'identitas' => 'KTP 3273061209930005',
        ]);

        // 1. Transaksi Historis Selesai (dengan catatan kerusakan MH-003 dan kehilangan AT-002)
        $trxHistory = Transaksi::query()->create([
            'user_id' => $admin->id,
            'penyewa_id' => $penyewa4->id,
            'no_transaksi' => 'TRX-'.now()->subDays(15)->format('Ymd').'-0001',
            'tanggal_sewa' => now()->subDays(15)->toDateString(),
            'tanggal_jatuh_tempo' => now()->subDays(12)->toDateString(),
            'status' => Transaksi::STATUS_SELESAI,
            'catatan' => 'Penyewaan acara resepsi keluarga.',
        ]);

        $dtHist1 = DetailTransaksi::query()->create([
            'transaksi_id' => $trxHistory->id,
            'barang_id' => $barangMap['KB-001']->id,
            'harga_sewa' => $barangMap['KB-001']->harga_sewa,
        ]);
        $dtHist2 = DetailTransaksi::query()->create([
            'transaksi_id' => $trxHistory->id,
            'barang_id' => $barangMap['MH-003']->id,
            'harga_sewa' => $barangMap['MH-003']->harga_sewa,
        ]);
        $dtHist3 = DetailTransaksi::query()->create([
            'transaksi_id' => $trxHistory->id,
            'barang_id' => $barangMap['AT-002']->id,
            'harga_sewa' => $barangMap['AT-002']->harga_sewa,
        ]);

        $retHistory = Pengembalian::query()->create([
            'transaksi_id' => $trxHistory->id,
            'user_id' => $admin->id,
            'tanggal_pemeriksaan' => now()->subDays(12)->setTime(14, 30),
            'keterangan' => 'Pemeriksaan selesai; ditemukan kerusakan ringan pada MH-003 dan AT-002 belum ditemukan.',
        ]);

        DetailPengembalian::query()->create([
            'pengembalian_id' => $retHistory->id,
            'detail_transaksi_id' => $dtHist1->id,
            'kondisi_kembali' => DetailPengembalian::KONDISI_BAIK,
            'catatan' => 'Kebaya bersih dan lengkap.',
        ]);
        DetailPengembalian::query()->create([
            'pengembalian_id' => $retHistory->id,
            'detail_transaksi_id' => $dtHist2->id,
            'kondisi_kembali' => DetailPengembalian::KONDISI_RUSAK,
            'catatan' => '2 tangkai cunduk mentul bengkok/longgar.',
        ]);
        DetailPengembalian::query()->create([
            'pengembalian_id' => $retHistory->id,
            'detail_transaksi_id' => $dtHist3->id,
            'kondisi_kembali' => DetailPengembalian::KONDISI_BELUM_DITEMUKAN,
            'catatan' => 'Anting tidak berada di kotak saat pengembalian.',
        ]);

        foreach ([
            ['KB-001', Barang::STATUS_TERSEDIA, Barang::STATUS_DISEWA, 15, "Disewakan pada transaksi {$trxHistory->no_transaksi} oleh {$penyewa4->nama}."],
            ['KB-001', Barang::STATUS_DISEWA, Barang::STATUS_TERSEDIA, 12, "Dikembalikan kondisi baik pada {$trxHistory->no_transaksi}."],
            ['MH-003', Barang::STATUS_TERSEDIA, Barang::STATUS_DISEWA, 15, "Disewakan pada transaksi {$trxHistory->no_transaksi} oleh {$penyewa4->nama}."],
            ['MH-003', Barang::STATUS_DISEWA, Barang::STATUS_RUSAK, 12, "Dikembalikan kondisi rusak pada {$trxHistory->no_transaksi}: 2 tangkai cunduk mentul bengkok/longgar."],
            ['AT-002', Barang::STATUS_TERSEDIA, Barang::STATUS_DISEWA, 15, "Disewakan pada transaksi {$trxHistory->no_transaksi} oleh {$penyewa4->nama}."],
            ['AT-002', Barang::STATUS_DISEWA, Barang::STATUS_HILANG, 12, "Ditandai hilang / belum ditemukan saat pengembalian {$trxHistory->no_transaksi}."],
        ] as [$kode, $from, $to, $daysAgo, $ket]) {
            RiwayatBarang::query()->create([
                'barang_id' => $barangMap[$kode]->id,
                'user_id' => $admin->id,
                'status_sebelumnya' => $from,
                'status_baru' => $to,
                'tanggal' => now()->subDays($daysAgo)->setTime(15, 0),
                'keterangan' => $ket,
            ]);
        }

        // 2. Transaksi Aktif Normal (Belum Jatuh Tempo)
        $trxActive = Transaksi::query()->create([
            'user_id' => $admin->id,
            'penyewa_id' => $penyewa1->id,
            'no_transaksi' => 'TRX-'.now()->format('Ymd').'-0001',
            'tanggal_sewa' => now()->toDateString(),
            'tanggal_jatuh_tempo' => now()->addDays(3)->toDateString(),
            'status' => Transaksi::STATUS_AKTIF,
            'catatan' => 'Acara akad nikah akhir pekan.',
        ]);
        foreach (['KB-002', 'AT-001'] as $kode) {
            DetailTransaksi::query()->create([
                'transaksi_id' => $trxActive->id,
                'barang_id' => $barangMap[$kode]->id,
                'harga_sewa' => $barangMap[$kode]->harga_sewa,
            ]);
            RiwayatBarang::query()->create([
                'barang_id' => $barangMap[$kode]->id,
                'user_id' => $admin->id,
                'status_sebelumnya' => Barang::STATUS_TERSEDIA,
                'status_baru' => Barang::STATUS_DISEWA,
                'tanggal' => now()->subHours(3),
                'keterangan' => "Disewakan pada transaksi {$trxActive->no_transaksi} oleh {$penyewa1->nama}.",
            ]);
        }

        // 3. Transaksi Terlambat Penuh (4 hari terlambat)
        $trxOverdue = Transaksi::query()->create([
            'user_id' => $owner->id,
            'penyewa_id' => $penyewa2->id,
            'no_transaksi' => 'TRX-'.now()->subDays(7)->format('Ymd').'-0001',
            'tanggal_sewa' => now()->subDays(7)->toDateString(),
            'tanggal_jatuh_tempo' => now()->subDays(4)->toDateString(),
            'status' => Transaksi::STATUS_AKTIF,
            'catatan' => 'Penyewaan busana dan siger Sunda.',
        ]);
        foreach (['KB-003', 'MH-002'] as $kode) {
            DetailTransaksi::query()->create([
                'transaksi_id' => $trxOverdue->id,
                'barang_id' => $barangMap[$kode]->id,
                'harga_sewa' => $barangMap[$kode]->harga_sewa,
            ]);
            RiwayatBarang::query()->create([
                'barang_id' => $barangMap[$kode]->id,
                'user_id' => $owner->id,
                'status_sebelumnya' => Barang::STATUS_TERSEDIA,
                'status_baru' => Barang::STATUS_DISEWA,
                'tanggal' => now()->subDays(7),
                'keterangan' => "Disewakan pada transaksi {$trxOverdue->no_transaksi} oleh {$penyewa2->nama}.",
            ]);
            RiwayatBarang::query()->create([
                'barang_id' => $barangMap[$kode]->id,
                'user_id' => $owner->id,
                'status_sebelumnya' => Barang::STATUS_DISEWA,
                'status_baru' => Barang::STATUS_TERLAMBAT,
                'tanggal' => now()->subDays(3),
                'keterangan' => "Otomatis ditandai terlambat karena melewati tanggal jatuh tempo ({$trxOverdue->tanggal_jatuh_tempo->format('d/m/Y')}).",
            ]);
        }

        // 4. Transaksi Terlambat Sebagian Kembali (Pengembalian Bertahap - 2 hari terlambat)
        $trxPartial = Transaksi::query()->create([
            'user_id' => $admin->id,
            'penyewa_id' => $penyewa3->id,
            'no_transaksi' => 'TRX-'.now()->subDays(5)->format('Ymd').'-0002',
            'tanggal_sewa' => now()->subDays(5)->toDateString(),
            'tanggal_jatuh_tempo' => now()->subDays(2)->toDateString(),
            'status' => Transaksi::STATUS_SEBAGIAN_KEMBALI,
            'catatan' => 'Sepatu sudah kembali lebih dulu, kalung menyusul.',
        ]);

        $dtPartialReturned = DetailTransaksi::query()->create([
            'transaksi_id' => $trxPartial->id,
            'barang_id' => $barangMap['SP-001']->id,
            'harga_sewa' => $barangMap['SP-001']->harga_sewa,
        ]);
        DetailTransaksi::query()->create([
            'transaksi_id' => $trxPartial->id,
            'barang_id' => $barangMap['KL-002']->id,
            'harga_sewa' => $barangMap['KL-002']->harga_sewa,
        ]);

        $retPartial = Pengembalian::query()->create([
            'transaksi_id' => $trxPartial->id,
            'user_id' => $admin->id,
            'tanggal_pemeriksaan' => now()->subDay()->setTime(11, 15),
            'keterangan' => 'Pengembalian tahap 1: SP-001 sudah dikembalikan, KL-002 masih dibawa penyewa.',
        ]);
        DetailPengembalian::query()->create([
            'pengembalian_id' => $retPartial->id,
            'detail_transaksi_id' => $dtPartialReturned->id,
            'kondisi_kembali' => DetailPengembalian::KONDISI_BAIK,
            'catatan' => 'Heels kembali bersih dan utuh.',
        ]);

        RiwayatBarang::query()->create([
            'barang_id' => $barangMap['SP-001']->id,
            'user_id' => $admin->id,
            'status_sebelumnya' => Barang::STATUS_TERSEDIA,
            'status_baru' => Barang::STATUS_DISEWA,
            'tanggal' => now()->subDays(5),
            'keterangan' => "Disewakan pada transaksi {$trxPartial->no_transaksi} oleh {$penyewa3->nama}.",
        ]);
        RiwayatBarang::query()->create([
            'barang_id' => $barangMap['SP-001']->id,
            'user_id' => $admin->id,
            'status_sebelumnya' => Barang::STATUS_DISEWA,
            'status_baru' => Barang::STATUS_TERSEDIA,
            'tanggal' => now()->subDay()->setTime(11, 15),
            'keterangan' => "Dikembalikan bertahap (kondisi baik) pada {$trxPartial->no_transaksi}.",
        ]);
        RiwayatBarang::query()->create([
            'barang_id' => $barangMap['KL-002']->id,
            'user_id' => $admin->id,
            'status_sebelumnya' => Barang::STATUS_TERSEDIA,
            'status_baru' => Barang::STATUS_DISEWA,
            'tanggal' => now()->subDays(5),
            'keterangan' => "Disewakan pada transaksi {$trxPartial->no_transaksi} oleh {$penyewa3->nama}.",
        ]);
        RiwayatBarang::query()->create([
            'barang_id' => $barangMap['KL-002']->id,
            'user_id' => $admin->id,
            'status_sebelumnya' => Barang::STATUS_DISEWA,
            'status_baru' => Barang::STATUS_TERLAMBAT,
            'tanggal' => now()->subDay(),
            'keterangan' => "Otomatis ditandai terlambat karena melewati tanggal jatuh tempo ({$trxPartial->tanggal_jatuh_tempo->format('d/m/Y')}).",
        ]);

        // Penyewa5 (tanpa transaksi aktif agar bisa dipakai uji coba buat transaksi baru)
        unset($penyewa5);
    }
}
