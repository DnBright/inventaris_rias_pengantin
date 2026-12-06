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
        $owner = User::query()->updateOrCreate(
            ['username' => 'owner'],
            [
                'nama' => 'Sari Wijaya (Owner)',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ]
        );

        $admin = User::query()->updateOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Rina Putri (Admin)',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $katKebaya = KategoriBarang::query()->firstOrCreate(
            ['nama_kategori' => 'Kebaya & Busana Pengantin'],
            ['keterangan' => 'Kebaya akad, kebaya resepsi, kebaya modern, dan beskap pendamping.']
        );
        $katMahkota = KategoriBarang::query()->firstOrCreate(
            ['nama_kategori' => 'Mahkota & Siger'],
            ['keterangan' => 'Mahkota pengantin emas/silver, siger Sunda, dan cunduk mentul.']
        );
        $katPerhiasan = KategoriBarang::query()->firstOrCreate(
            ['nama_kategori' => 'Perhiasan & Aksesoris'],
            ['keterangan' => 'Kalung mewah, set anting & giwang, gelang ronce, dan bros pengantin.']
        );
        $katSepatu = KategoriBarang::query()->firstOrCreate(
            ['nama_kategori' => 'Sepatu & Selop'],
            ['keterangan' => 'Sepatu pengantin heels, selop bordir wanita dan pria.']
        );
        $katSelendang = KategoriBarang::query()->firstOrCreate(
            ['nama_kategori' => 'Selendang, Veil & Kain'],
            ['keterangan' => 'Selendang tile, veil kerudung pengantin, dan kain jarik batik tulis.']
        );
        $katTangan = KategoriBarang::query()->firstOrCreate(
            ['nama_kategori' => 'Aksesori Tangan & Rambut'],
            ['keterangan' => 'Kipas pengantin, hairpiece sanggul, dan perlengkapan rias satuan.']
        );

        $itemsData = [
            [$katKebaya->id, 'KB-001', 'Kebaya Akad Putih Payet Mutiara (Size M)', 'baik', 'tersedia', 350000, 'assets/barang/kebaya-putih.svg', 'Bahan brokat Prancis, simpan di cover gantung.'],
            [$katKebaya->id, 'KB-002', 'Kebaya Resepsi Merah Marun Bordir Emas (Size L)', 'baik', 'disewa', 450000, 'assets/barang/kebaya-marun.svg', 'Disertai kancing kait cadangan di bagian dalam.'],
            [$katKebaya->id, 'KB-003', 'Kebaya Pengantin Modern Dusty Rose Ekor Panjang (Size M)', 'baik', 'terlambat', 500000, 'assets/barang/kebaya-modern.svg', 'Perlu cek bagian ekor bawah saat kembali.'],
            [$katKebaya->id, 'KB-004', 'Kebaya Akad Brukat Ivory Lengan Panjang (Size S)', 'baik', 'tersedia', 325000, 'assets/barang/kebaya-putih.svg', 'Potongan slim fit dengan payet mutiara di kerah.'],
            [$katKebaya->id, 'KB-005', 'Kebaya Resepsi Plum Beludru Payet (Size M)', 'baik', 'tersedia', 420000, 'assets/barang/kebaya-modern.svg', 'Cuci dry clean khusus bahan beludru.'],
            [$katKebaya->id, 'BS-001', 'Beskap Jawa Hitam Beludru Emas (Size L)', 'baik', 'tersedia', 300000, 'assets/barang/beskap.svg', 'Lengkap dengan rantai saku dan kancing emas.'],
            [$katKebaya->id, 'BS-002', 'Beskap Sunda Putih Mutiara Pendamping (Size XL)', 'baik', 'disewa', 320000, 'assets/barang/beskap.svg', 'Beskap putih gading untuk acara akad.'],

            [$katMahkota->id, 'MK-001', 'Mahkota Pengantin Emas Batu Ruby', 'baik', 'tersedia', 175000, 'assets/barang/mahkota-emas.svg', 'Simpan dalam kotak beludru merah muda.'],
            [$katMahkota->id, 'MK-002', 'Mahkota Pengantin Silver Kristal Zircon', 'baik', 'tersedia', 165000, 'assets/barang/mahkota-silver.svg', 'Kristal zircon penuh, bersihkan dengan kuas lembut.'],
            [$katMahkota->id, 'MK-003', 'Mahkota Tiara Princess Pearl Rose Gold', 'baik', 'tersedia', 155000, 'assets/barang/mahkota-emas.svg', 'Ringan dan nyaman dengan pengait bobby pin.'],
            [$katMahkota->id, 'SG-001', 'Siger Sunda Melati Gold Premium', 'baik', 'terlambat', 225000, 'assets/barang/siger.svg', 'Aksesoris kepala siger lengkap dengan peniti khusus.'],
            [$katMahkota->id, 'SG-002', 'Cunduk Mentul 7 Tangkai Emas Klasik', 'rusak', 'rusak', 120000, 'assets/barang/siger.svg', '2 tangkai pegas longgar, perlu diperbaiki pengrajin.'],

            [$katPerhiasan->id, 'KL-001', 'Kalung Pengantin Mewah Choker Mutiara Zircon', 'baik', 'tersedia', 110000, 'assets/barang/kalung.svg', 'Bersihkan dengan kain mikrofiber setelah dipakai.'],
            [$katPerhiasan->id, 'KL-002', 'Kalung Adat Susun Tiga Lapis Emas', 'baik', 'terlambat', 135000, 'assets/barang/kalung.svg', 'Pengait belakang dicek ulang saat kembali.'],
            [$katPerhiasan->id, 'AT-001', 'Set Anting & Giwang Kristal Teardrop Silver', 'baik', 'disewa', 65000, 'assets/barang/anting.svg', 'Pasangan lengkap dengan stopper silikon.'],
            [$katPerhiasan->id, 'AT-002', 'Anting Jurai Pengantin Emas Klasik', 'hilang', 'hilang', 75000, 'assets/barang/anting.svg', 'Satu sisi tidak ditemukan saat pemeriksaan pengembalian.'],
            [$katPerhiasan->id, 'AT-003', 'Giwang Mutiara Pearl Studs Pengantin', 'baik', 'tersedia', 55000, 'assets/barang/anting.svg', 'Cocok untuk akad nikah minimalis.'],
            [$katPerhiasan->id, 'GL-001', 'Gelang Ronce Pengantin Ukir Emas (Sepasang)', 'baik', 'tersedia', 85000, 'assets/barang/gelang.svg', 'Diameter standar dengan pengunci samping.'],
            [$katPerhiasan->id, 'GL-002', 'Gelang Kana Perak Mutiara (Sepasang)', 'baik', 'tersedia', 90000, 'assets/barang/gelang.svg', 'Disimpan berpasangan dalam pouch beludru.'],

            [$katSepatu->id, 'SP-001', 'Sepatu Pengantin Heels Satin Putih 7cm (Size 38)', 'baik', 'tersedia', 110000, 'assets/barang/sepatu-heels.svg', 'Sol anti-slip sudah terpasang.'],
            [$katSepatu->id, 'SP-002', 'Sepatu Pengantin Heels Rose Gold 9cm (Size 37)', 'baik', 'terlambat', 125000, 'assets/barang/sepatu-heels.svg', 'Periksa hak dan gesper strap saat kembali.'],
            [$katSepatu->id, 'SP-003', 'Selop Pengantin Bordir Emas Marun (Size 39)', 'baik', 'tersedia', 90000, 'assets/barang/selop.svg', 'Disimpan dengan silica gel di dalam dus.'],

            [$katSelendang->id, 'SL-001', 'Selendang Tile Bordir Mutiara Putih 2.5m', 'baik', 'tersedia', 95000, 'assets/barang/selendang.svg', 'Jangan disetrika suhu tinggi, gunakan steamer.'],
            [$katSelendang->id, 'SL-002', 'Kain Jarik Batik Sogan Tulis Halus', 'baik', 'tersedia', 125000, 'assets/barang/selendang.svg', 'Sudah diwiru rapi siap pakai.'],
            [$katSelendang->id, 'VL-001', 'Veil Kerudung Pengantin Panjang Tulle Payet', 'baik', 'tersedia', 140000, 'assets/barang/veil.svg', 'Panjang 2 meter dilengkapi sirkam sisir.'],

            [$katTangan->id, 'KP-001', 'Kipas Pengantin Renda Mutiara & Hairpiece Sanggul', 'baik', 'tersedia', 80000, 'assets/barang/aksesori-tangan.svg', 'Aksesori tangan & rambut dalam satu kotak pelindung.'],
        ];

        $barangMap = [];
        foreach ($itemsData as $row) {
            [$katId, $kode, $nama, $kondisi, $status, $harga, $foto, $catatan] = $row;
            $item = Barang::query()->updateOrCreate(
                ['kode_barang' => $kode],
                [
                    'kategori_id' => $katId,
                    'nama_barang' => $nama,
                    'qr_code' => 'QR-'.$kode,
                    'kondisi' => $kondisi,
                    'status' => $status,
                    'harga_sewa' => $harga,
                    'foto' => $foto,
                    'catatan' => $catatan,
                ]
            );
            $barangMap[$kode] = $item;

            if ($item->wasRecentlyCreated) {
                RiwayatBarang::query()->create([
                    'barang_id' => $item->id,
                    'user_id' => $owner->id,
                    'status_sebelumnya' => null,
                    'status_baru' => Barang::STATUS_TERSEDIA,
                    'tanggal' => now()->subDays(30),
                    'keterangan' => 'Registrasi awal inventaris perlengkapan rias pengantin.',
                ]);
            }
        }

        $penyewa1 = Penyewa::query()->firstOrCreate(
            ['no_telepon' => '081234567890'],
            [
                'nama' => 'Nadia Kusuma',
                'alamat' => 'Jl. Melati No. 14, Kec. Coblong, Bandung',
                'identitas' => 'KTP 3273014506950001',
            ]
        );
        $penyewa2 = Penyewa::query()->firstOrCreate(
            ['no_telepon' => '082198765432'],
            [
                'nama' => 'Dewi Anggraini',
                'alamat' => 'Perum Griya Indah Blok B-7, Cimahi',
                'identitas' => 'KTP 3277025108960004',
            ]
        );
        $penyewa3 = Penyewa::query()->firstOrCreate(
            ['no_telepon' => '085611223344'],
            [
                'nama' => 'Fitri Handayani',
                'alamat' => 'Jl. Kenanga Raya No. 88, Lembang',
                'identitas' => 'KTP 3217036204970002',
            ]
        );
        $penyewa4 = Penyewa::query()->firstOrCreate(
            ['no_telepon' => '081377889900'],
            [
                'nama' => 'Larasati Permata',
                'alamat' => 'Komplek Buah Batu Regency Kav. 12, Bandung',
                'identitas' => 'KTP 3273124401940008',
            ]
        );
        Penyewa::query()->firstOrCreate(
            ['no_telepon' => '087855667788'],
            [
                'nama' => 'Aulia Rahman',
                'alamat' => 'Jl. Setiabudi No. 102, Bandung',
                'identitas' => 'KTP 3273061209930005',
            ]
        );

        // 1. Transaksi Historis Selesai (dengan catatan kerusakan SG-002 dan kehilangan AT-002)
        $noHist = 'TRX-'.now()->subDays(15)->format('Ymd').'-0001';
        if (! Transaksi::query()->where('no_transaksi', $noHist)->exists()) {
            $trxHistory = Transaksi::query()->create([
                'user_id' => $admin->id,
                'penyewa_id' => $penyewa4->id,
                'no_transaksi' => $noHist,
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
                'barang_id' => $barangMap['SG-002']->id,
                'harga_sewa' => $barangMap['SG-002']->harga_sewa,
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
                'keterangan' => 'Pemeriksaan selesai; ditemukan kerusakan ringan pada SG-002 dan AT-002 belum ditemukan.',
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
                ['SG-002', Barang::STATUS_TERSEDIA, Barang::STATUS_DISEWA, 15, "Disewakan pada transaksi {$trxHistory->no_transaksi} oleh {$penyewa4->nama}."],
                ['SG-002', Barang::STATUS_DISEWA, Barang::STATUS_RUSAK, 12, "Dikembalikan kondisi rusak pada {$trxHistory->no_transaksi}: 2 tangkai cunduk mentul bengkok/longgar."],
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
        }

        // 2. Transaksi Aktif Normal (Belum Jatuh Tempo)
        $noActive = 'TRX-'.now()->format('Ymd').'-0001';
        if (! Transaksi::query()->where('no_transaksi', $noActive)->exists()) {
            $trxActive = Transaksi::query()->create([
                'user_id' => $admin->id,
                'penyewa_id' => $penyewa1->id,
                'no_transaksi' => $noActive,
                'tanggal_sewa' => now()->toDateString(),
                'tanggal_jatuh_tempo' => now()->addDays(3)->toDateString(),
                'status' => Transaksi::STATUS_AKTIF,
                'catatan' => 'Acara akad nikah akhir pekan.',
            ]);
            foreach (['KB-002', 'BS-002', 'AT-001'] as $kode) {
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
        }

        // 3. Transaksi Terlambat Penuh (4 hari terlambat)
        $noOverdue = 'TRX-'.now()->subDays(7)->format('Ymd').'-0001';
        if (! Transaksi::query()->where('no_transaksi', $noOverdue)->exists()) {
            $trxOverdue = Transaksi::query()->create([
                'user_id' => $owner->id,
                'penyewa_id' => $penyewa2->id,
                'no_transaksi' => $noOverdue,
                'tanggal_sewa' => now()->subDays(7)->toDateString(),
                'tanggal_jatuh_tempo' => now()->subDays(4)->toDateString(),
                'status' => Transaksi::STATUS_AKTIF,
                'catatan' => 'Penyewaan busana, siger Sunda, dan sepatu heels.',
            ]);
            foreach (['KB-003', 'SG-001', 'SP-002'] as $kode) {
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
        }

        // 4. Transaksi Terlambat Sebagian Kembali (Pengembalian Bertahap - 2 hari terlambat)
        $noPartial = 'TRX-'.now()->subDays(5)->format('Ymd').'-0002';
        if (! Transaksi::query()->where('no_transaksi', $noPartial)->exists()) {
            $trxPartial = Transaksi::query()->create([
                'user_id' => $admin->id,
                'penyewa_id' => $penyewa3->id,
                'no_transaksi' => $noPartial,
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
        }
    }
}
