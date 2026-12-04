<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Penjualan;
use App\Models\PenyesuaianStok;
use App\Models\ReturBarang;
use App\Models\User;
use Database\Seeders\TokoElektronikSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokoElektronikFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_and_kategori_barang_flow_work(): void
    {
        $this->seed(TokoElektronikSeeder::class);

        $admin = User::where('email', 'zidan@gmail.com')->firstOrFail();

        $this->actingAs($admin)->get('/')->assertStatus(200)
            ->assertSee('omzetTrendChart')
            ->assertSee('Pemasukan (Penjualan)')
            ->assertSee('Pengeluaran (Stok Masuk)')
            ->assertSee('Estimasi Keuntungan')
            ->assertDontSee('kategoriChart');
        $this->actingAs($admin)->get('/?periode=30')->assertStatus(200);
        $this->actingAs($admin)->get('/kategori')->assertStatus(200)->assertSee('Lampu &amp; Penerangan', false);
        $this->actingAs($admin)->get('/kategori/tambah')->assertStatus(200);
        $this->actingAs($admin)->get('/barang')->assertStatus(200)
            ->assertSee('Lampu LED 9W Putih')
            ->assertSee('Garansi 1 Tahun')
            ->assertSee('Berikutnya')
            ->assertDontSee('w-5 h-5');
        $this->actingAs($admin)->get('/barang/tambah')->assertStatus(200);
        $this->actingAs($admin)->get('/supplier')->assertStatus(200)->assertSee('PT Sumber Cahaya Elektrindo');
        $this->actingAs($admin)->get('/barang-masuk')->assertStatus(200);
        $tespen = Barang::where('kode', 'AKS-TSP01')->firstOrFail();
        $this->actingAs($admin)->get('/barang-masuk?barang_id=' . $tespen->id)
            ->assertStatus(200)
            ->assertSee('value="' . $tespen->id . '"', false);
        $this->actingAs($admin)->get('/laporan')->assertStatus(200)->assertSee('Estimasi Keuntungan (Laba)');
        $this->actingAs($admin)->get('/laporan/chart')->assertStatus(200)->assertSee('harianChart');
        $this->actingAs($admin)->get('/user')->assertStatus(200);
        $this->actingAs($admin)->get('/retur')->assertStatus(200)->assertSee('Retur &amp; Klaim Garansi', false);
        $this->actingAs($admin)->get('/retur/tambah')->assertStatus(200);
        $this->actingAs($admin)->get('/stok-opname')->assertStatus(200)->assertSee('Stok Opname');

        // Create kategori and barang with warranty
        $this->actingAs($admin)->post('/kategori', [
            'nama' => 'Audio & Sound System',
            'contoh_tipe' => 'Speaker Aktif, Kabel Audio',
            'aktif' => '1',
        ])->assertRedirect('/kategori');

        $kat = KategoriBarang::where('nama', 'Audio & Sound System')->firstOrFail();

        $this->actingAs($admin)->post('/barang', [
            'kode' => 'AUD-SPK01',
            'nama' => 'Speaker Aktif Bluetooth 12 Inch',
            'kategori_id' => $kat->id,
            'tipe' => 'Speaker Aktif',
            'merk' => 'Polytron',
            'stok' => 5,
            'stok_minimum' => 2,
            'satuan' => 'unit',
            'harga_beli' => 850000,
            'harga_jual' => 1050000,
            'garansi_hari' => 365,
        ])->assertRedirect('/barang');

        $this->assertDatabaseHas('barang', [
            'kode' => 'AUD-SPK01',
            'kategori' => 'Audio & Sound System',
            'kategori_id' => $kat->id,
            'tipe' => 'Speaker Aktif',
            'garansi_hari' => 365,
        ]);

        // Updating barang via edit should update info but never alter stok directly
        $speaker = Barang::where('kode', 'AUD-SPK01')->firstOrFail();
        $this->actingAs($admin)->put('/barang/' . $speaker->id, [
            'kode' => 'AUD-SPK01',
            'nama' => 'Speaker Aktif Bluetooth 12 Inch Pro',
            'kategori_id' => $kat->id,
            'tipe' => 'Speaker Aktif',
            'merk' => 'Polytron',
            'stok' => 999,
            'stok_minimum' => 2,
            'satuan' => 'unit',
            'harga_beli' => 850000,
            'harga_jual' => 1100000,
            'garansi_hari' => 365,
            'aktif' => '1',
        ])->assertRedirect('/barang');

        $speaker->refresh();
        $this->assertEquals('Speaker Aktif Bluetooth 12 Inch Pro', $speaker->nama);
        $this->assertEquals(5, $speaker->stok);

        // Admin cannot demote or deactivate themselves
        $this->actingAs($admin)->put('/user/' . $admin->id, [
            'name' => $admin->name,
            'email' => $admin->email,
            'peran' => 'kasir',
            'aktif' => '0',
        ])->assertSessionHasErrors('peran');
        $this->assertTrue((bool) $admin->fresh()->aktif);

        // Deleting a cashier with existing transactions should succeed and preserve transactions
        $fufa = User::where('email', 'fufa@gmail.com')->firstOrFail();
        $fufaTrxCount = Penjualan::where('pengguna_id', $fufa->id)->count();
        $this->assertGreaterThan(0, $fufaTrxCount);

        $this->actingAs($admin)->delete('/user/' . $fufa->id)->assertRedirect('/user');
        $this->assertDatabaseMissing('pengguna', ['id' => $fufa->id]);
        $this->assertEquals($fufaTrxCount, Penjualan::whereNull('pengguna_id')->count());
    }

    public function test_retur_and_stok_opname_adjust_stock_correctly(): void
    {
        $this->seed(TokoElektronikSeeder::class);

        $admin = User::where('email', 'zidan@gmail.com')->firstOrFail();
        $barang = Barang::where('kode', 'LMP-LED09')->firstOrFail();
        $stokSebelumOpname = $barang->stok;

        // 1. Stok Opname (-2 pcs)
        $this->actingAs($admin)->post('/stok-opname', [
            'barang_id' => $barang->id,
            'stok_fisik' => $stokSebelumOpname - 2,
            'alasan' => 'Barang Rusak / Pecah',
            'catatan' => 'Uji stok opname',
        ])->assertRedirect('/stok-opname');

        $this->assertEquals($stokSebelumOpname - 2, $barang->fresh()->stok);
        $this->assertDatabaseHas('penyesuaian_stok', [
            'barang_id' => $barang->id,
            'stok_sistem' => $stokSebelumOpname,
            'stok_fisik' => $stokSebelumOpname - 2,
            'selisih' => -2,
        ]);

        // 2. Retur Tukar Baru (decrements stock by 1)
        $trx = Penjualan::with('detailPenjualan')
            ->whereHas('detailPenjualan', fn ($q) => $q->where('barang_id', $barang->id))
            ->latest('id')
            ->firstOrFail();

        $stokSebelumRetur = $barang->fresh()->stok;

        $this->actingAs($admin)->post('/retur', [
            'penjualan_id' => $trx->id,
            'barang_id' => $barang->id,
            'jumlah' => 1,
            'alasan' => 'Klaim Garansi - Barang Mati / Tidak Berfungsi',
            'tindakan' => 'tukar_baru',
            'kondisi_barang' => 'rusak',
            'catatan' => 'Tukar garansi 1 unit',
        ])->assertRedirect('/retur');

        $this->assertEquals($stokSebelumRetur - 1, $barang->fresh()->stok);
        $this->assertDatabaseHas('retur_barang', [
            'penjualan_id' => $trx->id,
            'barang_id' => $barang->id,
            'tindakan' => 'tukar_baru',
        ]);
    }

    public function test_kasir_pages_and_transaction_save_hpp_and_warranty_receipt(): void
    {
        $this->seed(TokoElektronikSeeder::class);

        $kasir = User::where('email', 'ali@gmail.com')->firstOrFail();
        $barang = Barang::where('kode', 'LMP-LED09')->firstOrFail();
        $stokAwal = $barang->stok;

        $this->actingAs($kasir)->get('/')->assertStatus(200);
        $this->actingAs($kasir)->get('/penjualan')->assertStatus(200);
        $this->actingAs($kasir)->get('/penjualan/riwayat')->assertStatus(200);

        $this->actingAs($kasir)->post('/penjualan', [
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 2],
            ],
            'metode_pembayaran' => 'tunai',
            'bayar' => $barang->harga_jual * 2,
            'diskon_tipe' => 'nominal',
            'diskon_nilai' => 0,
        ])->assertRedirect('/penjualan/riwayat');

        $this->assertEquals($stokAwal - 2, $barang->fresh()->stok);

        $trx = Penjualan::with('detailPenjualan')->latest('id')->firstOrFail();
        $this->assertEquals((float) $barang->harga_beli, (float) $trx->detailPenjualan->first()->harga_beli);
        $this->assertGreaterThan(0, $trx->hitungLaba());

        $this->actingAs($kasir)->get('/struk/' . $trx->id . '/print')->assertStatus(200);

        // Render HTML struk view directly to verify warranty info is printed
        $html = view('struk.view', ['penjualan' => $trx->load(['detailPenjualan.barang', 'pengguna'])])->render();
        $this->assertStringContainsString('Garansi: 1 Tahun', $html);

        // Public /register should redirect to /login
        $this->post('/logout');
        $this->get('/register')->assertRedirect('/login');

        // Duplicate item rows exceeding combined stock must be rejected cleanly (not 500)
        $tv = Barang::where('kode', 'ELK-TV32')->firstOrFail(); // stok = 3
        $this->actingAs($kasir)->post('/penjualan', [
            'items' => [
                ['barang_id' => $tv->id, 'jumlah' => 2],
                ['barang_id' => $tv->id, 'jumlah' => 2],
            ],
            'metode_pembayaran' => 'non_tunai',
        ])->assertSessionHasErrors('items');

        // Kasir cannot view another cashier's receipt
        $fufa = User::where('email', 'fufa@gmail.com')->firstOrFail();
        $this->actingAs($fufa)->get('/struk/' . $trx->id . '/print')->assertStatus(403);

        // Non-500-multiple cash payment with percentage discount should succeed
        $steker = Barang::where('kode', 'AKS-STK01')->firstOrFail(); // harga_jual 17500, 5% discount = 875 -> 16625
        $this->actingAs($kasir)->post('/penjualan', [
            'items' => [
                ['barang_id' => $steker->id, 'jumlah' => 1],
            ],
            'metode_pembayaran' => 'tunai',
            'bayar' => 16625,
            'diskon_tipe' => 'persen',
            'diskon_nilai' => 5,
        ])->assertRedirect('/penjualan/riwayat');
    }
}
