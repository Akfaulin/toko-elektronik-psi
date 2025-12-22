<?php

namespace App\Filament\Kasir\Pages;

use App\Models\Barang;
use App\Models\Diskon;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;

class POSPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    
    protected static string $view = 'filament.kasir.pages.pos-page';
    
    protected static ?string $navigationLabel = 'POS';
    
    protected static ?int $navigationSort = 1;

    public $searchQuery = '';
    public $cart = [];
    public $selectedDiskonId = null;
    public $bayar = 0;
    public $kembalian = 0;
    public $metodePembayaran = 'tunai';

    public $subtotal = 0;
    public $diskonTotal = 0;
    public $total = 0;

    public function mount(): void
    {
        //
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('searchQuery')
                    ->label('Cari Barang (Kode/Nama)')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state) => $this->searchProduct($state)),
            ]);
    }

    public function searchProduct($query): void
    {
        if (empty($query)) {
            return;
        }

        $barang = Barang::where('aktif', true)
            ->where(function ($q) use ($query) {
                $q->where('kode', 'like', "%{$query}%")
                  ->orWhere('nama', 'like', "%{$query}%");
            })
            ->where('stok', '>', 0)
            ->first();

        if ($barang) {
            $this->addToCart($barang->id);
            $this->searchQuery = '';
        }
    }

    public function addToCart($barangId): void
    {
        $barang = Barang::find($barangId);
        
        if (!$barang || $barang->stok <= 0) {
            Notification::make()
                ->title('Stok tidak tersedia')
                ->danger()
                ->send();
            return;
        }

        $existingIndex = collect($this->cart)->search(function ($item) use ($barangId) {
            return $item['barang_id'] == $barangId;
        });

        if ($existingIndex !== false) {
            $this->cart[$existingIndex]['jumlah']++;
        } else {
            $this->cart[] = [
                'barang_id' => $barang->id,
                'nama' => $barang->nama,
                'harga_jual' => $barang->harga_jual,
                'jumlah' => 1,
                'stok' => $barang->stok,
            ];
        }

        $this->calculateTotal();
    }

    public function removeFromCart($index): void
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
        $this->calculateTotal();
    }

    public function updateQuantity($index, $quantity): void
    {
        if ($quantity <= 0) {
            $this->removeFromCart($index);
            return;
        }

        if ($quantity > $this->cart[$index]['stok']) {
            Notification::make()
                ->title('Jumlah melebihi stok tersedia')
                ->danger()
                ->send();
            return;
        }

        $this->cart[$index]['jumlah'] = $quantity;
        $this->calculateTotal();
    }

    public function updatedSelectedDiskonId(): void
    {
        $this->calculateTotal();
    }

    public function updatedBayar(): void
    {
        $this->calculateKembalian();
    }

    public function calculateTotal(): void
    {
        $this->subtotal = collect($this->cart)->sum(function ($item) {
            return $item['harga_jual'] * $item['jumlah'];
        });

        $this->diskonTotal = 0;
        if ($this->selectedDiskonId) {
            $diskon = Diskon::find($this->selectedDiskonId);
            if ($diskon && $diskon->aktif) {
                if ($diskon->tipe === 'persen') {
                    $this->diskonTotal = $this->subtotal * ($diskon->nilai / 100);
                } else {
                    $this->diskonTotal = $diskon->nilai;
                }
            }
        }

        $this->total = $this->subtotal - $this->diskonTotal;
        $this->calculateKembalian();
    }

    public function calculateKembalian(): void
    {
        $this->kembalian = max(0, $this->bayar - $this->total);
    }

    public function processTransaction(): void
    {
        if (empty($this->cart)) {
            Notification::make()
                ->title('Keranjang kosong')
                ->danger()
                ->send();
            return;
        }

        if ($this->bayar < $this->total) {
            Notification::make()
                ->title('Pembayaran kurang')
                ->danger()
                ->send();
            return;
        }

        // Generate nomor struk
        $nomorStruk = 'STR-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        // Create penjualan
        $penjualan = Penjualan::create([
            'pengguna_id' => auth()->id(),
            'tanggal' => now(),
            'nomor_struk' => $nomorStruk,
            'total' => $this->subtotal,
            'diskon_total' => $this->diskonTotal,
            'bayar' => $this->bayar,
            'kembalian' => $this->kembalian,
            'metode_pembayaran' => $this->metodePembayaran,
        ]);

        // Create detail penjualan and update stock
        foreach ($this->cart as $item) {
            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'barang_id' => $item['barang_id'],
                'jumlah' => $item['jumlah'],
                'harga_jual' => $item['harga_jual'],
                'diskon_item' => 0,
                'subtotal' => $item['harga_jual'] * $item['jumlah'],
            ]);

            // Update stock
            $barang = Barang::find($item['barang_id']);
            $barang->stok -= $item['jumlah'];
            $barang->save();
        }

        Notification::make()
            ->title('Transaksi berhasil')
            ->body('Nomor Struk: ' . $nomorStruk)
            ->success()
            ->send();

        // Reset form
        $this->cart = [];
        $this->selectedDiskonId = null;
        $this->bayar = 0;
        $this->kembalian = 0;
        $this->subtotal = 0;
        $this->diskonTotal = 0;
        $this->total = 0;
        $this->searchQuery = '';

        // Optionally redirect to view penjualan
        // return redirect()->route('filament.kasir.resources.penjualan.view', ['record' => $penjualan->id]);
    }

    public function getAvailableDiskonProperty()
    {
        return Diskon::where('aktif', true)
            ->where(function ($q) {
                $q->whereNull('mulai')
                  ->orWhere('mulai', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('berakhir')
                  ->orWhere('berakhir', '>=', now());
            })
            ->get();
    }
}

