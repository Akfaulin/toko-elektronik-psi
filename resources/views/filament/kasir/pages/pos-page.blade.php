<x-filament-panels::page>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Product Search & Cart -->
        <div class="lg:col-span-2 space-y-4">
            <!-- Search -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                {{ $this->form }}
            </div>

            <!-- Cart -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <h3 class="text-lg font-semibold mb-4">Keranjang</h3>
                @if(empty($cart))
                    <p class="text-gray-500 text-center py-8">Keranjang kosong</p>
                @else
                    <div class="space-y-2">
                        @foreach($cart as $index => $item)
                            <div class="flex items-center justify-between p-3 border rounded-lg">
                                <div class="flex-1">
                                    <p class="font-medium">{{ $item['nama'] }}</p>
                                    <p class="text-sm text-gray-500">Rp {{ number_format($item['harga_jual'], 0, ',', '.') }} x {{ $item['jumlah'] }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input 
                                        type="number" 
                                        wire:model.live="cart.{{ $index }}.jumlah"
                                        wire:change="updateQuantity({{ $index }}, $event.target.value)"
                                        min="1"
                                        max="{{ $item['stok'] }}"
                                        class="w-20 px-2 py-1 border rounded"
                                    >
                                    <button 
                                        wire:click="removeFromCart({{ $index }})"
                                        class="text-red-500 hover:text-red-700"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column - Payment -->
        <div class="space-y-4">
            <!-- Discount -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <h3 class="text-lg font-semibold mb-4">Diskon</h3>
                <select 
                    wire:model.live="selectedDiskonId"
                    class="w-full px-3 py-2 border rounded-lg"
                >
                    <option value="">Pilih Diskon</option>
                    @foreach($this->availableDiskon as $diskon)
                        <option value="{{ $diskon->id }}">
                            {{ $diskon->nama }} 
                            ({{ $diskon->tipe === 'persen' ? $diskon->nilai . '%' : 'Rp ' . number_format($diskon->nilai, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Summary -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <h3 class="text-lg font-semibold mb-4">Ringkasan</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Diskon:</span>
                        <span class="text-red-500">- Rp {{ number_format($diskonTotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between font-bold text-lg border-t pt-2">
                        <span>Total:</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <h3 class="text-lg font-semibold mb-4">Pembayaran</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Metode Pembayaran</label>
                        <select 
                            wire:model.live="metodePembayaran"
                            class="w-full px-3 py-2 border rounded-lg"
                        >
                            <option value="tunai">Tunai</option>
                            <option value="non_tunai">Non Tunai</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Bayar</label>
                        <input 
                            type="number" 
                            wire:model.live="bayar"
                            class="w-full px-3 py-2 border rounded-lg"
                            placeholder="0"
                        >
                    </div>
                    <div class="flex justify-between font-bold text-lg">
                        <span>Kembalian:</span>
                        <span class="text-green-600">Rp {{ number_format($kembalian, 0, ',', '.') }}</span>
                    </div>
                    <button 
                        wire:click="processTransaction"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg"
                    >
                        Proses Transaksi
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>



