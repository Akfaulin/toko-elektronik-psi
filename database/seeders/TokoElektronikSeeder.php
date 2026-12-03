<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use App\Models\DetailPenjualan;
use App\Models\Diskon;
use App\Models\KategoriBarang;
use App\Models\Penjualan;
use App\Models\PenyesuaianStok;
use App\Models\ReturBarang;
use App\Models\Supplier;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Mengisi database dengan data realistis Toko Elektronik & Kelistrikan "Sedulur Listrik".
 */
class TokoElektronikSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            ReturBarang::truncate();
            PenyesuaianStok::truncate();
            DetailPenjualan::truncate();
            Penjualan::truncate();
            DetailBarangMasuk::truncate();
            BarangMasuk::truncate();
            Barang::truncate();
            KategoriBarang::truncate();
            Supplier::truncate();
            Diskon::truncate();
            User::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        } else {
            ReturBarang::query()->delete();
            PenyesuaianStok::query()->delete();
            DetailPenjualan::query()->delete();
            Penjualan::query()->delete();
            DetailBarangMasuk::query()->delete();
            BarangMasuk::query()->delete();
            Barang::query()->delete();
            KategoriBarang::query()->delete();
            Supplier::query()->delete();
            Diskon::query()->delete();
            User::query()->delete();
        }

        $passwordHash = Hash::make('12345678');
        $now = Carbon::now('Asia/Jakarta');

        // 1. Pengguna
        $admin = User::create([
            'name' => 'Zidan',
            'email' => 'zidan@gmail.com',
            'password' => $passwordHash,
            'peran' => 'admin',
            'aktif' => true,
        ]);

        $kasirAli = User::create([
            'name' => 'Ali',
            'email' => 'ali@gmail.com',
            'password' => $passwordHash,
            'peran' => 'kasir',
            'aktif' => true,
        ]);

        $kasirFufa = User::create([
            'name' => 'Fufa',
            'email' => 'fufa@gmail.com',
            'password' => $passwordHash,
            'peran' => 'kasir',
            'aktif' => true,
        ]);

        // 2. Kategori Barang
        $kategoriData = [
            [
                'nama' => 'Lampu & Penerangan',
                'contoh_tipe' => 'LED Bulb, LED Tube / TL, Downlight, Lampu Sorot, Lampu Emergency',
                'deskripsi' => 'Berbagai jenis lampu rumah, kantor, dan penerangan luar ruangan.',
            ],
            [
                'nama' => 'Kabel & Konduktor',
                'contoh_tipe' => 'Kabel NYM, Kabel NYA, Kabel NYY, Kabel Serabut NYYHY, Kabel Roll, Kabel HDMI',
                'deskripsi' => 'Kabel instalasi listrik bangunan, kabel ekstensi, dan kabel audio/video.',
            ],
            [
                'nama' => 'Saklar & Stop Kontak',
                'contoh_tipe' => 'Saklar Tunggal, Saklar Ganda, Stop Kontak Dinding, Stop Kontak Terminal',
                'deskripsi' => 'Saklar tanam/tempel dan stop kontak arde untuk instalasi rumah.',
            ],
            [
                'nama' => 'MCB & Panel Listrik',
                'contoh_tipe' => 'MCB 1 Phase, Box MCB, Sekring / Fuse, Stabilizer / AVR',
                'deskripsi' => 'Pengaman arus listrik, pembatas daya, dan pelindung tegangan.',
            ],
            [
                'nama' => 'Elektronik Rumah Tangga',
                'contoh_tipe' => 'TV LED, Kipas Angin, Setrika Listrik, Magic Com, Blender, Dispenser',
                'deskripsi' => 'Peralatan elektronik harian untuk kebutuhan rumah tangga.',
            ],
            [
                'nama' => 'Aksesoris & Alat Listrik',
                'contoh_tipe' => 'Fitting Lampu, Steker / Colokan, Isolasi Listrik, Tespen, Baterai',
                'deskripsi' => 'Komponen pendukung dan alat bantu pemasangan kelistrikan.',
            ],
        ];

        $kategoriMap = [];
        foreach ($kategoriData as $kat) {
            $kategoriMap[$kat['nama']] = KategoriBarang::create($kat + ['aktif' => true]);
        }

        // 3. Supplier Realistis
        $supCahaya = Supplier::create([
            'nama' => 'PT Sumber Cahaya Elektrindo',
            'telepon' => '031-5552100',
            'email' => 'sales@sumbercahaya.co.id',
            'kontak' => 'Hendra Wijaya',
            'alamat' => 'Jl. Basuki Rahmat No. 84, Surabaya',
            'keterangan' => 'Distributor resmi lampu LED, downlight, dan peralatan penerangan.',
        ]);

        $supKabel = Supplier::create([
            'nama' => 'CV Kabel Nusantara Jaya',
            'telepon' => '031-8941122',
            'email' => 'order@kabelnusantara.co.id',
            'kontak' => 'Budi Santoso',
            'alamat' => 'Kawasan Industri Rungkut Blok C-12, Sidoarjo',
            'keterangan' => 'Pemasok kabel NYM, NYA, NYYHY, kabel roll, dan aksesoris instalasi.',
        ]);

        $supTeknik = Supplier::create([
            'nama' => 'PT Karya Teknik Mandiri',
            'telepon' => '021-6240880',
            'email' => 'mitra@karyateknik.id',
            'kontak' => 'Agus Pratama',
            'alamat' => 'Komplek Glodok Jaya Lt. 2 No. 18, Jakarta Barat',
            'keterangan' => 'Distributor saklar, stop kontak, MCB, box panel, dan stabilizer.',
        ]);

        $supKediri = Supplier::create([
            'nama' => 'UD Sinar Elektronik Kediri',
            'telepon' => '0354-681442',
            'email' => 'gudang@sinarelektro.id',
            'kontak' => 'Dewi Kartika',
            'alamat' => 'Jl. Dhoho No. 112, Kota Kediri',
            'keterangan' => 'Grosir elektronik rumah tangga: kipas angin, setrika, magic com, TV LED.',
        ]);

        // 4. Data Barang Realistis (dengan garansi_hari)
        // [kode, nama, kategori, tipe, merk, stok, stok_min, satuan, beli, jual, garansi_hari, deskripsi]
        $produkList = [
            // Lampu & Penerangan
            ['LMP-LED09', 'Lampu LED 9W Putih', 'Lampu & Penerangan', 'LED Bulb', 'Philips', 38, 10, 'pcs', 24000, 32000, 365, 'Lampu LED 9 Watt cahaya putih dingin (6500K), fitting E27, hemat energi.'],
            ['LMP-LED12', 'Lampu LED 12W Putih', 'Lampu & Penerangan', 'LED Bulb', 'Philips', 26, 10, 'pcs', 31000, 42000, 365, 'Lampu LED 12 Watt cahaya putih terang untuk ruang tamu dan toko.'],
            ['LMP-LED18', 'Lampu LED 18W Jumbo', 'Lampu & Penerangan', 'LED Bulb', 'Hannochs', 7, 8, 'pcs', 45000, 58000, 90, 'Lampu LED daya besar 18 Watt setara 150W pijar untuk ruangan luas.'],
            ['LMP-DWN12', 'Downlight Panel LED 12W Bulat', 'Lampu & Penerangan', 'Downlight', 'Panasonic', 18, 6, 'pcs', 48000, 65000, 90, 'Lampu plafon tanam (inbow) tipis 12 Watt cahaya putih netral.'],
            ['LMP-TL18', 'Lampu TL LED 18W 120cm + Kap', 'Lampu & Penerangan', 'LED Tube / TL', 'Philips', 14, 5, 'set', 62000, 82000, 180, 'Satu set lampu neon LED panjang 120 cm lengkap dengan rumah lampu.'],
            ['LMP-SRT50', 'Lampu Sorot Floodlight LED 50W', 'Lampu & Penerangan', 'Lampu Sorot', 'Visicom', 4, 5, 'unit', 95000, 128000, 30, 'Lampu tembak luar ruangan tahan hujan (IP65) 50 Watt untuk halaman/toko.'],
            ['LMP-EMG15', 'Lampu Emergency LED Charge 15W', 'Lampu & Penerangan', 'Lampu Emergency', 'Luby', 11, 5, 'unit', 52000, 72000, 30, 'Lampu otomatis menyala saat mati listrik, baterai tahan hingga 6 jam.'],

            // Kabel & Konduktor
            ['KBL-NYM215', 'Kabel NYM 2x1.5 mm (Roll 50m)', 'Kabel & Konduktor', 'Kabel NYM', 'Eterna', 9, 4, 'roll', 315000, 375000, 0, 'Kabel tembaga kaku isi 2 berisolasi ganda SNI untuk instalasi lampu & stop kontak.'],
            ['KBL-NYM325', 'Kabel NYM 3x2.5 mm (Roll 50m)', 'Kabel & Konduktor', 'Kabel NYM', 'Eterna', 6, 3, 'roll', 540000, 635000, 0, 'Kabel instalasi utama isi 3 dengan kabel arde, standar SNI LMK.'],
            ['KBL-NYA15M', 'Kabel Tunggal NYA 1.5 mm (Eceran/Meter)', 'Kabel & Konduktor', 'Kabel NYA', 'Supreme', 120, 30, 'meter', 4500, 6500, 0, 'Kabel kaku tunggal isi 1 untuk jalur pipa listrik dalam dinding.'],
            ['KBL-NYYHY2', 'Kabel Serabut NYYHY 2x0.75 mm (Eceran/Meter)', 'Kabel & Konduktor', 'Kabel Serabut NYYHY', 'Eterna', 85, 25, 'meter', 6000, 8500, 0, 'Kabel fleksibel lentur untuk stop kontak portabel dan peralatan rumah.'],
            ['KBL-ROLL10', 'Kabel Roll Box 10 Meter + Saklar', 'Kabel & Konduktor', 'Kabel Roll / Ekstensi', 'Uticon', 12, 5, 'unit', 88000, 115000, 7, 'Gulungan kabel ekstensi 10 meter dengan 4 lubang colokan dan lampu indikator.'],
            ['KBL-HDMI2', 'Kabel HDMI Full HD 2 Meter', 'Kabel & Konduktor', 'Kabel HDMI / Data', 'Vention', 15, 5, 'pcs', 28000, 45000, 7, 'Kabel penghubung TV LED ke set top box, laptop, atau proyektor.'],

            // Saklar & Stop Kontak
            ['SKL-TGL01', 'Saklar Tunggal Tanam (Inbow)', 'Saklar & Stop Kontak', 'Saklar Tunggal', 'Broco', 34, 10, 'pcs', 14000, 21000, 0, 'Saklar lampu 1 tombol model tanam seri Galleo warna putih.'],
            ['SKL-GND02', 'Saklar Seri Ganda Tanam (Inbow)', 'Saklar & Stop Kontak', 'Saklar Ganda', 'Broco', 28, 10, 'pcs', 19000, 27500, 0, 'Saklar lampu 2 tombol model tanam untuk mengontrol 2 lampu sekaligus.'],
            ['SKL-STK01', 'Stop Kontak Dinding Arde 1 Lubang', 'Saklar & Stop Kontak', 'Stop Kontak Dinding', 'Panasonic', 22, 8, 'pcs', 21000, 30000, 0, 'Stop kontak tembok dengan pengaman arde dan pelindung anak.'],
            ['SKL-TRM04', 'Stop Kontak Terminal 4 Lubang + Kabel 3m', 'Saklar & Stop Kontak', 'Stop Kontak Terminal', 'Uticon', 16, 6, 'pcs', 54000, 74000, 7, 'Terminal kuningan asli 4 lubang dilengkapi saklar on/off utama dan kabel 3 meter.'],

            // MCB & Panel Listrik
            ['MCB-06A', 'MCB 1 Phase 6A (1300VA)', 'MCB & Panel Listrik', 'MCB 1 Phase', 'Schneider', 19, 6, 'pcs', 44000, 62000, 90, 'Pemutus arus otomatis Domae 6 Ampere untuk proteksi instalasi rumah 1300 Watt.'],
            ['MCB-10A', 'MCB 1 Phase 10A (2200VA)', 'MCB & Panel Listrik', 'MCB 1 Phase', 'Schneider', 4, 6, 'pcs', 45000, 64000, 90, 'Pemutus arus otomatis Domae 10 Ampere untuk instalasi rumah 2200 Watt.'],
            ['MCB-BOX04', 'Box MCB Tanam Isi 4 Group', 'MCB & Panel Listrik', 'Box MCB', 'Presto', 9, 4, 'unit', 38000, 55000, 0, 'Kotak pelindung MCB kapasitas hingga 4 modul dengan pintu transparan.'],
            ['MCB-STB1000', 'Stabilizer Tegangan Matsunaga 1000W', 'MCB & Panel Listrik', 'Stabilizer / AVR', 'Matsunaga', 3, 2, 'unit', 320000, 415000, 180, 'Penstabil tegangan listrik otomatis 1000VA untuk kulkas, TV, atau komputer.'],

            // Elektronik Rumah Tangga
            ['ELK-KPS16', 'Kipas Angin Berdiri 16 Inch', 'Elektronik Rumah Tangga', 'Kipas Angin', 'Cosmos', 8, 3, 'unit', 235000, 295000, 365, 'Kipas angin stand fan 3 kecepatan dengan timer dan baling-baling senyap.'],
            ['ELK-STR01', 'Setrika Listrik Otomatis Anti Lengket', 'Elektronik Rumah Tangga', 'Setrika Listrik', 'Philips', 10, 4, 'unit', 245000, 310000, 365, 'Setrika 350W dengan tapak anti lengket dan pengatur suhu otomatis.'],
            ['ELK-RICE18', 'Magic Com Rice Cooker 1.8 Liter', 'Elektronik Rumah Tangga', 'Magic Com', 'Miyako', 6, 3, 'unit', 265000, 335000, 365, 'Penanak nasi 3-in-1 (masak, kukus, hangatkan) kapasitas 1.8L.'],
            ['ELK-TV32', 'TV LED Digital 32 Inch HD', 'Elektronik Rumah Tangga', 'TV LED', 'Sharp', 3, 2, 'unit', 1750000, 2150000, 365, 'Televisi LED 32 inch sudah mendukung siaran digital DVB-T2 tanpa STB.'],

            // Aksesoris & Alat Listrik
            ['AKS-FIT01', 'Fitting Plafon Segi E27 Keramik', 'Aksesoris & Alat Listrik', 'Fitting Lampu', 'Broco', 42, 12, 'pcs', 9500, 15000, 0, 'Rumah lampu tempel plafon bahan tahan panas dengan drat kuningan E27.'],
            ['AKS-STK01', 'Steker Arde Bulat Heavy Duty', 'Aksesoris & Alat Listrik', 'Steker / Colokan', 'Broco', 36, 10, 'pcs', 11000, 17500, 0, 'Colokan listrik model L/lurus dengan pin kuningan tebal dan pengaman arde.'],
            ['AKS-ISO01', 'Isolasi Listrik Hitam 3M 18mm', 'Aksesoris & Alat Listrik', 'Isolasi Listrik', '3M', 48, 15, 'pcs', 7500, 12000, 0, 'Selotip isolasi kabel listrik tahan panas dan tidak mudah mengelupas.'],
            ['AKS-TSP01', 'Tespen Obeng Cek Arus Listrik', 'Aksesoris & Alat Listrik', 'Tespen', 'Tekiro', 3, 8, 'pcs', 14000, 22000, 0, 'Alat uji arus tegangan AC 100-500V dengan lampu indikator terang.'],
        ];

        $barangMap = [];
        foreach ($produkList as $p) {
            [$kode, $nama, $katNama, $tipe, $merk, $stok, $stokMin, $satuan, $beli, $jual, $garansi, $desk] = $p;
            $kat = $kategoriMap[$katNama];
            $barangMap[$kode] = Barang::create([
                'kode' => $kode,
                'nama' => $nama,
                'kategori' => $kat->nama,
                'kategori_id' => $kat->id,
                'tipe' => $tipe,
                'merk' => $merk,
                'stok' => $stok,
                'stok_minimum' => $stokMin,
                'satuan' => $satuan,
                'harga_beli' => $beli,
                'harga_jual' => $jual,
                'garansi_hari' => $garansi,
                'deskripsi' => $desk,
                'aktif' => true,
            ]);
        }

        // 5. Diskon Promo Aktif
        Diskon::create([
            'nama' => 'Promo Pelanggan Akhir Tahun 5%',
            'tipe' => 'persen',
            'nilai' => 5,
            'aktif' => true,
            'mulai' => $now->copy()->subDays(15)->toDateString(),
            'berakhir' => $now->copy()->addDays(30)->toDateString(),
        ]);

        // 6. Riwayat Barang Masuk (Pembelian awal di luar 14 hari + kulakan rutin dalam 14 hari)
        $restocks = [
            [
                'supplier' => $supKediri,
                'tanggal' => $now->copy()->subDays(26)->toDateString(),
                'catatan' => 'Stok awal elektronik rumah tangga & TV LED',
                'items' => [
                    ['ELK-KPS16', 10],
                    ['ELK-STR01', 12],
                    ['ELK-RICE18', 8],
                    ['ELK-TV32', 4],
                ],
            ],
            [
                'supplier' => $supKabel,
                'tanggal' => $now->copy()->subDays(21)->toDateString(),
                'catatan' => 'Stok awal kabel instalasi & perlengkapan',
                'items' => [
                    ['KBL-NYM215', 10],
                    ['KBL-NYM325', 6],
                    ['KBL-NYA15M', 150],
                    ['KBL-NYYHY2', 120],
                    ['KBL-ROLL10', 14],
                    ['KBL-HDMI2', 18],
                ],
            ],
            [
                'supplier' => $supCahaya,
                'tanggal' => $now->copy()->subDays(11)->toDateString(),
                'catatan' => 'Kulakan rutin lampu LED & downlight',
                'items' => [
                    ['LMP-LED09', 40],
                    ['LMP-LED12', 35],
                    ['LMP-DWN12', 20],
                    ['LMP-EMG15', 10],
                ],
            ],
            [
                'supplier' => $supTeknik,
                'tanggal' => $now->copy()->subDays(8)->toDateString(),
                'catatan' => 'Restock saklar Broco, MCB Schneider & aksesoris',
                'items' => [
                    ['SKL-TGL01', 35],
                    ['SKL-GND02', 25],
                    ['SKL-STK01', 20],
                    ['MCB-06A', 15],
                    ['AKS-FIT01', 40],
                    ['AKS-ISO01', 40],
                ],
            ],
            [
                'supplier' => $supKediri,
                'tanggal' => $now->copy()->subDays(5)->toDateString(),
                'catatan' => 'Tambah stok kipas angin & magic com',
                'items' => [
                    ['ELK-KPS16', 6],
                    ['ELK-RICE18', 5],
                    ['ELK-STR01', 6],
                ],
            ],
            [
                'supplier' => $supKabel,
                'tanggal' => $now->copy()->subDays(2)->toDateString(),
                'catatan' => 'Kulakan kabel NYM & terminal stop kontak',
                'items' => [
                    ['KBL-NYM215', 5],
                    ['KBL-ROLL10', 8],
                    ['SKL-TRM04', 15],
                ],
            ],
        ];

        foreach ($restocks as $r) {
            $bm = BarangMasuk::create([
                'supplier_id' => $r['supplier']->id,
                'pengguna_id' => $admin->id,
                'tanggal' => $r['tanggal'],
                'total' => 0,
                'catatan' => $r['catatan'],
            ]);
            $totalMasuk = 0;
            foreach ($r['items'] as [$kode, $qty]) {
                $b = $barangMap[$kode];
                $subtotal = $b->harga_beli * $qty;
                DetailBarangMasuk::create([
                    'barang_masuk_id' => $bm->id,
                    'barang_id' => $b->id,
                    'jumlah' => $qty,
                    'harga_beli' => $b->harga_beli,
                    'subtotal' => $subtotal,
                ]);
                $totalMasuk += $subtotal;
            }
            $bm->update(['total' => $totalMasuk]);
        }

        // 7. Riwayat Penjualan Realistis (kasir Ali & Fufa)
        $transaksiSamples = [
            [17, 9, 15, $kasirAli, 'tunai', 0, [['LMP-LED09', 6], ['AKS-FIT01', 6], ['AKS-ISO01', 4]]],
            [16, 11, 40, $kasirFufa, 'non_tunai', 0, [['KBL-NYM215', 2], ['SKL-TGL01', 4], ['SKL-STK01', 3], ['MCB-06A', 2]]],
            [15, 14, 20, $kasirAli, 'tunai', 5, [['ELK-KPS16', 2], ['SKL-TRM04', 2]]],
            [14, 10, 5, $kasirFufa, 'tunai', 0, [['LMP-DWN12', 8], ['KBL-NYA15M', 30], ['AKS-ISO01', 4]]],
            [13, 10, 20, $kasirAli, 'non_tunai', 0, [['ELK-TV32', 1], ['KBL-HDMI2', 2]]],
            [13, 16, 30, $kasirFufa, 'tunai', 0, [['ELK-KPS16', 2], ['LMP-LED12', 6]]],
            [12, 11, 10, $kasirAli, 'tunai', 0, [['LMP-LED12', 8], ['LMP-EMG15', 2], ['AKS-STK01', 4]]],
            [12, 15, 40, $kasirFufa, 'non_tunai', 0, [['KBL-NYM215', 2], ['SKL-GND02', 4], ['MCB-06A', 2]]],
            [11, 13, 45, $kasirAli, 'tunai', 0, [['ELK-STR01', 2], ['KBL-ROLL10', 2], ['ELK-RICE18', 1]]],
            [10, 9, 50, $kasirFufa, 'non_tunai', 5, [['KBL-NYM325', 2], ['MCB-BOX04', 2], ['MCB-06A', 3], ['MCB-10A', 2]]],
            [9, 14, 15, $kasirAli, 'tunai', 0, [['LMP-TL18', 4], ['SKL-GND02', 5], ['ELK-KPS16', 2]]],
            [8, 10, 35, $kasirFufa, 'tunai', 0, [['LMP-SRT50', 3], ['KBL-NYYHY2', 25], ['AKS-STK01', 4]]],
            [8, 16, 15, $kasirAli, 'non_tunai', 0, [['ELK-TV32', 1], ['SKL-TRM04', 2]]],
            [7, 11, 10, $kasirFufa, 'non_tunai', 0, [['ELK-RICE18', 2], ['ELK-STR01', 2], ['LMP-LED09', 6]]],
            [6, 11, 25, $kasirAli, 'tunai', 0, [['MCB-STB1000', 2], ['SKL-TRM04', 2], ['LMP-DWN12', 6]]],
            [5, 16, 5, $kasirFufa, 'tunai', 5, [['ELK-KPS16', 3], ['KBL-ROLL10', 2], ['AKS-ISO01', 4]]],
            [4, 9, 45, $kasirAli, 'non_tunai', 0, [['LMP-LED18', 6], ['LMP-LED12', 6], ['AKS-FIT01', 6], ['ELK-RICE18', 1]]],
            [3, 13, 55, $kasirFufa, 'tunai', 0, [['KBL-NYM215', 2], ['SKL-TGL01', 6], ['SKL-GND02', 4], ['AKS-TSP01', 3]]],
            [2, 10, 30, $kasirAli, 'non_tunai', 0, [['ELK-TV32', 1], ['KBL-HDMI2', 2], ['SKL-TRM04', 2]]],
            [2, 15, 50, $kasirFufa, 'tunai', 0, [['ELK-KPS16', 2], ['ELK-STR01', 2], ['LMP-LED12', 5]]],
            [1, 10, 15, $kasirAli, 'tunai', 0, [['LMP-LED12', 8], ['LMP-DWN12', 6], ['MCB-10A', 3], ['ELK-RICE18', 1]]],
            [1, 16, 40, $kasirFufa, 'non_tunai', 5, [['ELK-STR01', 3], ['KBL-ROLL10', 3], ['LMP-EMG15', 2]]],
            // Transaksi Hari Ini
            [0, 8, 30, $kasirAli, 'tunai', 0, [['LMP-LED09', 8], ['SKL-TGL01', 4], ['AKS-ISO01', 4], ['ELK-KPS16', 1]]],
            [0, 9, 45, $kasirFufa, 'non_tunai', 0, [['ELK-RICE18', 2], ['SKL-TRM04', 2], ['LMP-EMG15', 2]]],
            [0, 10, 35, $kasirAli, 'tunai', 5, [['KBL-NYM325', 1], ['MCB-10A', 2], ['ELK-TV32', 1]]],
        ];

        $kodeUrut = 1;
        $seededPenjualan = [];
        foreach ($transaksiSamples as [$daysAgo, $hour, $minute, $kasir, $metode, $diskonPersen, $items]) {
            $tanggal = $now->copy()->subDays($daysAgo)->setTime($hour, $minute, 0);
            $total = 0;
            foreach ($items as [$kode, $qty]) {
                $total += $barangMap[$kode]->harga_jual * $qty;
            }
            $diskon = $diskonPersen > 0 ? floor(($total * $diskonPersen) / 100) : 0;
            $tagihan = $total - $diskon;

            if ($metode === 'tunai') {
                $pecahan = $tagihan >= 200000 ? 50000 : 10000;
                $bayar = ceil($tagihan / $pecahan) * $pecahan;
                $kembalian = $bayar - $tagihan;
            } else {
                $bayar = $tagihan;
                $kembalian = 0;
            }

            $nomorStruk = sprintf('TRX-%s-%03d', $tanggal->format('Ymd'), $kodeUrut++);

            $penjualan = Penjualan::create([
                'pengguna_id' => $kasir->id,
                'tanggal' => $tanggal,
                'nomor_struk' => $nomorStruk,
                'total' => $total,
                'diskon_total' => $diskon,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
                'metode_pembayaran' => $metode,
            ]);

            foreach ($items as [$kode, $qty]) {
                $b = $barangMap[$kode];
                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'barang_id' => $b->id,
                    'jumlah' => $qty,
                    'harga_jual' => $b->harga_jual,
                    'harga_beli' => $b->harga_beli,
                    'diskon_item' => 0,
                    'subtotal' => $b->harga_jual * $qty,
                ]);
            }

            $seededPenjualan[] = $penjualan;
        }

        // 8. Contoh Data Retur & Klaim Garansi
        if (isset($seededPenjualan[6])) {
            ReturBarang::create([
                'penjualan_id' => $seededPenjualan[6]->id,
                'barang_id' => $barangMap['LMP-LED12']->id,
                'pengguna_id' => $admin->id,
                'tanggal' => $now->copy()->subDays(4)->setTime(11, 20),
                'jumlah' => 1,
                'alasan' => 'Klaim Garansi - Lampu Mati / Redup',
                'tindakan' => 'tukar_baru',
                'kondisi_barang' => 'rusak',
                'nominal_kembali' => 0,
                'catatan' => 'Ditukar unit baru, masih dalam garansi 1 tahun Philips.',
            ]);
        }

        if (isset($seededPenjualan[18])) {
            ReturBarang::create([
                'penjualan_id' => $seededPenjualan[18]->id,
                'barang_id' => $barangMap['KBL-HDMI2']->id,
                'pengguna_id' => $admin->id,
                'tanggal' => $now->copy()->subDays(1)->setTime(14, 15),
                'jumlah' => 1,
                'alasan' => 'Salah Beli / Tidak Cocok',
                'tindakan' => 'kembali_uang',
                'kondisi_barang' => 'layak_jual',
                'nominal_kembali' => $barangMap['KBL-HDMI2']->harga_jual,
                'catatan' => 'Kemasan masih utuh tersegel, barang dikembalikan ke rak stok.',
            ]);
        }

        // 9. Contoh Data Penyesuaian Stok (Stok Opname)
        PenyesuaianStok::create([
            'barang_id' => $barangMap['LMP-LED09']->id,
            'pengguna_id' => $admin->id,
            'tanggal' => $now->copy()->subDays(6)->setTime(17, 10),
            'stok_sistem' => 40,
            'stok_fisik' => 38,
            'selisih' => -2,
            'alasan' => 'Barang Rusak / Pecah',
            'catatan' => '2 pcs lampu pecah saat bongkar muat kardus di gudang.',
        ]);

        PenyesuaianStok::create([
            'barang_id' => $barangMap['KBL-NYA15M']->id,
            'pengguna_id' => $admin->id,
            'tanggal' => $now->copy()->subDays(2)->setTime(16, 45),
            'stok_sistem' => 117,
            'stok_fisik' => 120,
            'selisih' => 3,
            'alasan' => 'Salah Hitung / Stok Opname',
            'catatan' => 'Hasil ukur ulang fisik gulungan kabel NYA 1.5mm di rak.',
        ]);
    }
}
