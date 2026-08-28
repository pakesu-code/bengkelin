<div x-data="{ mobileCartOpen: false }" 
     x-on:open-print-window.window="window.open($event.detail.url, '_blank', 'width=450,height=600')"
     class="flex flex-col lg:flex-row gap-6 animate-in fade-in duration-500 h-auto lg:h-[calc(100vh-8rem)] overflow-hidden p-1 relative">
    
    <!-- BACKDROP MOBILE (Sembunyi di Desktop) -->
    <div x-show="mobileCartOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileCartOpen = false" 
         class="lg:hidden fixed inset-0 bg-zinc-950/60 backdrop-blur-sm z-40">
    </div>

    <!-- LEFT PANEL: Product Catalog & Search -->
    <div class="flex-[1.5] flex flex-col min-w-0 gap-6 h-full pb-24 lg:pb-0">
        
        <!-- Search & Scan Bar -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden group shrink-0">
            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-blue-500/5 rounded-full blur-2xl"></div>
            
            <form wire:submit.prevent="scanProduct" class="relative z-10 flex gap-3">
                <div class="flex-1 relative group/input">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <flux:icon name="magnifying-glass" class="w-5 h-5 text-zinc-400 group-focus-within/input:text-blue-500 transition-colors" />
                    </div>
                    <input 
                        wire:model.live.debounce.300ms="searchProduct" 
                        type="text" 
                        placeholder="Scan Barcode atau Cari Produk..." 
                        class="w-full pl-12 pr-4 py-4 bg-zinc-50 dark:bg-zinc-950 border-zinc-200 dark:border-zinc-800 rounded-2xl shadow-inner focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm font-medium h-14"
                        autofocus
                    >
                </div>
                <button type="submit" class="h-14 px-6 md:px-8 rounded-2xl font-black uppercase tracking-widest bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg text-xs md:text-sm text-white transition-transform active:scale-95 shrink-0">
                    <span class="hidden md:inline">Cari / Scan</span>
                    <flux:icon name="magnifying-glass" class="md:hidden w-5 h-5 text-white dark:text-zinc-900" />
                </button>
            </form>
        </div>

        <!-- Product Grid Container -->
        <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar min-h-0">
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 pb-12">
                @forelse($products as $product)
                    <button 
                        wire:click="addToCart({{ $product->id }})" 
                        class="group relative flex flex-col bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-[2rem] overflow-hidden hover:border-blue-500 hover:ring-4 hover:ring-blue-500/10 transition-all text-left shadow-sm active:scale-95 h-full"
                    >
                        <div class="aspect-square bg-zinc-50 dark:bg-zinc-950 relative overflow-hidden">
                            @if($product->image_path)
                                <img src="{{ Str::startsWith($product->image_path, 'http') ? $product->image_path : Storage::url($product->image_path) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-zinc-200 dark:text-zinc-800">
                                    <flux:icon name="shopping-bag" class="w-12 h-12 opacity-20" />
                                </div>
                            @endif
                            
                            <div class="absolute top-2 left-2 flex flex-col gap-1">
                                @if($product->stock_current <= $product->stock_min_alert)
                                    <span class="px-2 py-0.5 bg-red-500/90 backdrop-blur-sm text-white text-[7px] font-black rounded-lg uppercase shadow-sm">Low</span>
                                @endif
                            </div>

                            <div class="absolute bottom-2 right-2 px-2.5 py-1 bg-zinc-900/90 backdrop-blur-md text-white rounded-xl shadow-lg border border-white/10 group-hover:bg-blue-600 transition-colors">
                                <p class="text-[10px] font-black font-mono">Rp{{ number_format($product->price_selling, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="font-bold text-[11px] text-zinc-900 dark:text-zinc-100 line-clamp-2 leading-tight min-h-[2rem] uppercase tracking-tight">
                                {{ $product->name }}
                            </h3>
                            <div class="mt-auto pt-3 border-t border-zinc-50 dark:border-zinc-800 flex justify-between items-center text-[8px] font-black text-zinc-400 uppercase">
                                <span>{{ $product->unit?->abbreviation ?? 'Pcs' }}</span>
                                <span class="font-mono text-blue-500">Stok: {{ $product->stock_current }}</span>
                            </div>
                        </div>
                    </button>
                @empty
                    <div class="col-span-full py-32 flex flex-col items-center justify-center text-center opacity-40">
                         <flux:icon name="magnifying-glass" class="w-16 h-16 mb-4" />
                         <h3 class="text-sm font-bold uppercase tracking-widest">Katalog Kosong</h3>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- FLOATING MOBILE BAR (Muncul hanya di Mobile/Tablet) -->
    <div class="lg:hidden fixed bottom-6 left-6 right-6 z-40 transition-all duration-500"
         :class="mobileCartOpen ? 'opacity-0 pointer-events-none translate-y-10' : 'opacity-100 translate-y-0'">
        <button @click="mobileCartOpen = true" 
                class="w-full bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 h-16 px-6 rounded-[1.8rem] shadow-2xl flex justify-between items-center bg-gradient-to-r from-blue-600 to-indigo-600 border-none active:scale-95 transition-transform group">
            <div class="flex items-center gap-4">
                <div class="relative">
                    <flux:icon name="shopping-cart" class="w-6 h-6 text-white" variant="solid" />
                    @if(count($cart) > 0)
                        <span class="absolute -top-2 -right-2 bg-white text-orange-600 text-[10px] font-black w-5 h-5 rounded-full flex items-center justify-center border-2 border-orange-600 shadow-sm animate-bounce">{{ count($cart) }}</span>
                    @endif
                </div>
                <div class="text-left leading-none">
                    <p class="text-[9px] font-black uppercase text-orange-100 tracking-widest">Kitchen Queue</p>
                    <p class="text-sm font-black uppercase dark:text-orange-100">Lihat Pesanan</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-[9px] font-black uppercase text-orange-100 tracking-widest leading-none">Total</p>
                <p class="text-base font-black font-mono dark:text-orange-100">Rp{{ number_format($this->total, 0) }}</p>
            </div>
        </button>
    </div>

    <!-- RIGHT PANEL: Cart & Checkout (Desktop: Sidebar, Mobile: Slide-up Panel) -->
    <div :class="mobileCartOpen ? 'translate-y-0' : 'translate-y-full lg:translate-y-0'"
         class="fixed inset-x-0 bottom-0 z-50 lg:static lg:flex w-full lg:w-[420px] flex flex-col bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-t-[3rem] lg:rounded-[2.5rem] shadow-2xl h-[85vh] lg:h-full overflow-hidden transition-transform duration-500 ease-in-out shrink-0">
        
        <!-- Drag Handle (Mobile Only) -->
        <div class="lg:hidden w-full flex justify-center py-4 cursor-pointer shrink-0" @click="mobileCartOpen = false">
            <div class="w-12 h-1.5 bg-zinc-200 dark:bg-zinc-800 rounded-full"></div>
        </div>

        <!-- Header Cart -->
        <div class="px-8 pb-6 lg:pt-8 border-b border-zinc-100 dark:border-zinc-800 bg-white dark:bg-zinc-900 flex justify-between items-center relative shrink-0">
            <div>
                <h2 class="font-black text-sm uppercase tracking-[0.2em] text-zinc-500 flex items-center gap-2">
                    <flux:icon name="shopping-cart" size="sm" class="text-blue-600" /> Store Receipt
                </h2>
                <p class="text-[10px] text-zinc-400 font-bold mt-1 uppercase">{{ count($cart) }} Items Active</p>
            </div>
            <button @click="mobileCartOpen = false" class="lg:hidden w-10 h-10 rounded-full bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-zinc-400">
                <flux:icon name="x-mark" variant="mini" />
            </button>
            <flux:button wire:click="resetCart" size="xs" variant="ghost" class="hidden lg:flex text-red-500 font-black hover:bg-red-50">RESET</flux:button>
        </div>

        <!-- Customer Selector Autocomplete -->
        <div class="p-6 bg-zinc-50/50 dark:bg-zinc-950 border-b border-zinc-100 dark:border-zinc-800 shrink-0" x-data="{ open: false }">
            <label class="text-[10px] font-black uppercase tracking-widest text-zinc-400 px-1 block mb-2">Pilih Profil Pelanggan (SHU)</label>
            <div class="relative">
                <div class="flex gap-2">
                    <input
                        wire:model.live.debounce.300ms="searchCustomer"
                        @focus="open = true"
                        @click.away="open = false"
                        type="text"
                        placeholder="Cari Nama / Telepon Pelanggan..."
                        class="w-full pl-4 pr-10 py-2.5 bg-white dark:bg-zinc-900 border-zinc-200 dark:border-zinc-800 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 text-sm font-medium transition-all"
                    >
                    @if($customer_id)
                        <button wire:click="selectCustomer(null, '')" class="px-3 bg-red-100 text-red-600 hover:bg-red-200 rounded-xl text-xs font-bold shrink-0 transition-colors">Batal</button>
                    @endif
                </div>

                <!-- Terpilih Info -->
                @if($customer_id && $selectedCustomerName)
                    <div class="mt-2 px-3 py-2 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-xl text-xs font-bold flex items-center gap-2 border border-blue-100 dark:border-blue-800 animate-in fade-in zoom-in duration-300">
                        <flux:icon name="user-circle" class="w-4 h-4" />
                        Terpilih: {{ $selectedCustomerName }}
                    </div>
                @endif

                <div x-show="open && $wire.searchCustomer.length > 0"
                     x-transition
                     style="display: none;"
                     class="absolute z-50 w-full mt-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-xl overflow-hidden max-h-48 overflow-y-auto custom-scrollbar">
                    @if(count($customers) > 0)
                        @foreach($customers as $m)
                            <button wire:click="selectCustomer({{ $m->id }}, '{{ addslashes($m->name) }}'); open = false"
                                    class="w-full text-left px-4 py-3 hover:bg-zinc-50 dark:hover:bg-zinc-800 border-b border-zinc-50 dark:border-zinc-800 last:border-0 transition-colors flex flex-col">
                                <span class="text-sm font-bold text-zinc-900 dark:text-zinc-100">{{ $m->name }}</span>
                                <span class="text-[10px] font-mono text-zinc-500">{{ $m->phone }}</span>
                            </button>
                        @endforeach
                    @else
                        <div class="px-4 py-3 text-sm text-zinc-500 text-center font-bold">Tidak ditemukan</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Cart Items List (Independent Scroll) -->
        <div class="flex-1 overflow-y-auto p-8 space-y-6 custom-scrollbar min-h-0">
            @forelse($cart as $id => $item)
                <div class="flex gap-5 animate-in slide-in-from-right-4 duration-300 group/cart">
                    <div class="w-12 h-12 bg-zinc-100 dark:bg-zinc-800 rounded-xl overflow-hidden shadow-inner shrink-0 relative">
                        @if(!empty($item['image_path']))
                            <img src="{{ Str::startsWith($item['image_path'], 'http') ? $item['image_path'] : Storage::url($item['image_path']) }}" class="w-full h-full object-cover">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-zinc-300 dark:text-zinc-600">
                                <flux:icon name="shopping-bag" class="w-6 h-6" />
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0 flex flex-col justify-center">
                        <p class="font-black text-[13px] text-zinc-900 dark:text-zinc-100 truncate uppercase tracking-tight group-hover/cart:text-blue-600 transition-colors">{{ $item['name'] }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-[10px] text-zinc-400 font-mono font-bold">@Rp{{ number_format($item['price'], 0) }}</span>
                        </div>
                    </div>
                    
                    <div class="flex flex-col items-end gap-3 shrink-0">
                        <div class="flex items-center bg-zinc-100 dark:bg-zinc-800 rounded-xl p-1 shadow-inner border border-zinc-200/50 dark:border-zinc-700">
                            <button wire:click="updateQty({{ $id }}, {{ $item['qty'] - 1 }})" class="w-8 h-8 flex items-center justify-center hover:bg-white dark:hover:bg-zinc-700 rounded-lg text-zinc-500 transition-all font-black">-</button>
                            <span class="px-3 text-xs font-black font-mono text-zinc-900 dark:text-zinc-100">{{ $item['qty'] }}</span>
                            <button wire:click="updateQty({{ $id }}, {{ $item['qty'] + 1 }})" class="w-8 h-8 flex items-center justify-center hover:bg-white dark:hover:bg-zinc-700 rounded-lg text-zinc-500 transition-all font-black">+</button>
                        </div>
                        <p class="font-black text-sm font-mono text-blue-600 dark:text-blue-400">Rp{{ number_format($item['subtotal'], 0) }}</p>
                    </div>
                </div>
            @empty
                <div class="h-full flex flex-col items-center justify-center text-zinc-400 opacity-20 py-20 text-center">
                    <flux:icon name="shopping-cart" class="w-16 h-16 mb-4" />
                    <p class="text-[10px] font-black uppercase tracking-[0.3em]">Daftar belanja kosong</p>
                </div>
            @endforelse
        </div>

        <!-- Footer Total & Checkout -->
        <div class="p-8 bg-zinc-900 dark:bg-black text-white space-y-6 relative shrink-0">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 -mt-8 w-32 h-16 bg-blue-500/10 blur-2xl rounded-full"></div>
            
            <div class="flex justify-between items-center relative z-10">
                <span class="text-xs font-black text-zinc-500 uppercase tracking-[0.2em]">Total Tagihan</span>
                <span class="font-black text-3xl text-blue-400 font-mono tracking-tighter">
                    Rp{{ number_format($this->total, 0, ',', '.') }}
                </span>
            </div>
            
            <flux:button 
                wire:click="openCheckout" 
                variant="primary" 
                class="w-full py-3 text-lg font-black uppercase tracking-widest shadow-2xl shadow-blue-500/20 dark:text-blue-100 bg-gradient-to-r from-blue-600 to-indigo-700 border-none hover:scale-[1.02] transition-all rounded-2xl" 
                :disabled="empty($cart)"
            >
                BAYAR SEKARANG
            </flux:button>
        </div>
    </div>

    <!-- Modal Checkout (FIXED RESPONSIVE) -->
    <flux:modal wire:model="showCheckoutModal" class="w-full max-w-lg mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="text-center">
                <flux:heading size="xl" class="font-black uppercase tracking-tight">Checkout Details</flux:heading>
                <div class="mt-6 p-8 bg-zinc-900 rounded-[2.5rem] shadow-2xl relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-transparent"></div>
                    <span class="text-zinc-500 text-[10px] font-black uppercase tracking-[0.3em] block mb-2 relative z-10">Grand Total Payment</span>
                    <div class="text-4xl font-black text-blue-400 font-mono tracking-tighter relative z-10">Rp{{ number_format($this->total, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <flux:select wire:model.live="payment_method" label="Metode Settlement">
                        <flux:select.option value="CASH">Tunai (Cash)</flux:select.option>
                        <flux:select.option value="TRANSFER">Digital / Transfer</flux:select.option>
                        <flux:select.option value="DEBT">Kasbon Pelanggan</flux:select.option>
                        <flux:select.option value="QRIS">QRIS</flux:select.option>
                    </flux:select>

                    @if($payment_method === 'CASH')
                        <flux:input wire:model.live.debounce.300ms="cash_received" label="Uang Diterima" type="number" icon="banknotes" class="font-mono font-black text-lg" autofocus />
                    @endif
                </div>

                @if($payment_method === 'CASH')
                    <div class="p-6 bg-emerald-50 dark:bg-emerald-950/20 rounded-3xl flex justify-between items-center border border-emerald-100 dark:border-emerald-900/30 shadow-inner transition-all animate-in slide-in-from-top-2">
                        <div class="flex items-center gap-3">
                            <flux:icon name="banknotes" variant="mini" class="text-emerald-500" />
                            <span class="text-[10px] font-black uppercase text-emerald-600 dark:text-emerald-400 tracking-widest">Kembalian:</span>
                        </div>
                        <span class="text-2xl font-black font-mono text-emerald-600 tracking-tight">Rp{{ number_format($this->change, 0, ',', '.') }}</span>
                    </div>
                @endif

                <flux:textarea wire:model="notes" label="Catatan Transaksi" placeholder="Contoh: Titipan barang, pesanan khusus..." rows="2" class="rounded-2xl border-none ring-1 ring-zinc-200 dark:ring-zinc-800 bg-zinc-50 dark:bg-zinc-950" />
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-zinc-100 dark:border-zinc-800">
                <flux:button wire:click="$set('showCheckoutModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs">Kembali</flux:button>
                <flux:button 
                    wire:click="processCheckout" 
                    variant="primary" 
                    class="flex-[2] py-2 text-sm font-black uppercase tracking-widest shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all rounded-2xl" 
                    icon="check-badge"
                    :disabled="$payment_method === 'CASH' && $cash_received < $this->total"
                >
                    KONFIRMASI LUNAS
                </flux:button>
            </div>
        </div>
    </flux:modal>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e4e4e7; border-radius: 10px; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</div>