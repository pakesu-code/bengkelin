<div x-data="{ mobileCartOpen: false }" 
     x-on:open-print-window.window="window.open($event.detail.url, '_blank', 'width=450,height=600')"
     class="flex flex-col lg:flex-row gap-6 animate-in fade-in duration-500 h-[calc(100vh-6rem)] lg:h-[calc(100vh-5.5rem)] overflow-hidden relative">
    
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
    <div class="flex-[1.5] flex flex-col min-w-0 gap-4 h-full pb-24 lg:pb-0">
        
        @if(!\App\Models\CashierShift::getActiveShift(auth()->id()))
            <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-800 dark:text-amber-300 font-bold text-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2">
                    <flux:icon name="exclamation-triangle" class="w-5 h-5 text-amber-500 shrink-0" />
                    <span>Perhatian: <strong>Shift Kasir belum dibuka</strong>. Anda harus membuka shift sebelum dapat bertransaksi.</span>
                </div>
                <a href="{{ route('store.cashier-shift') }}" class="px-3 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-[11px] uppercase tracking-wider shrink-0">
                    Buka Kas Shift
                </a>
            </div>
        @endif
        
        <!-- Search & Scan Bar -->
        <div class="relative shrink-0 z-10">
            <form wire:submit.prevent="scanProduct" class="flex gap-2">
                <div class="flex-1 relative group/input">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <flux:icon name="magnifying-glass" class="w-5 h-5 text-zinc-400 group-focus-within/input:text-blue-500 transition-colors" />
                    </div>
                    <input 
                        wire:model.live.debounce.300ms="searchProduct" 
                        type="text" 
                        placeholder="Scan Barcode atau Cari nama / SKU produk..." 
                        class="w-full pl-12 pr-10 py-4 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm font-medium h-14"
                        autofocus
                    >
                    @if($searchProduct)
                        <button type="button" wire:click="$set('searchProduct', '')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 transition-colors">
                            <flux:icon name="x-mark" variant="mini" class="w-5 h-5" />
                        </button>
                    @endif
                </div>
                <button type="submit" class="h-14 px-6 lg:px-8 rounded-2xl font-black uppercase tracking-widest bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-md text-xs text-white transition-all active:scale-95 shrink-0 flex items-center justify-center gap-2">
                    <flux:icon name="qr-code" class="w-5 h-5" />
                    <span class="hidden sm:inline">Scan</span>
                </button>
            </form>
        </div>

        <!-- Category Filter Bar -->
        <div class="flex gap-2 overflow-x-auto pb-1 shrink-0 no-scrollbar">
            <button wire:click="$set('filterCategory', '')" class="px-4 py-2 rounded-xl text-[11px] font-black uppercase tracking-wider shrink-0 transition-all {{ $filterCategory == '' ? 'bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 shadow-md' : 'bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-500 hover:border-blue-400 hover:text-blue-600' }}">
                Semua
            </button>
            @foreach($categories as $cat)
                <button wire:click="$set('filterCategory', {{ $cat->id }})" class="px-4 py-2 rounded-xl text-[11px] font-black uppercase tracking-wider shrink-0 transition-all {{ $filterCategory == $cat->id ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-500 hover:border-blue-400 hover:text-blue-600' }}">
                    {{ $cat->name }}
                </button>
            @endforeach
        </div>

        <!-- Product Grid Container -->
        <div class="flex-1 overflow-y-auto pr-1 custom-scrollbar min-h-0 relative">
            
            <!-- Loading Overlay / Skeleton -->
            <div wire:loading wire:target="searchProduct, filterCategory" class="absolute inset-0 bg-white/60 dark:bg-zinc-950/60 backdrop-blur-sm z-20 flex items-center justify-center rounded-2xl">
                <div class="flex flex-col items-center gap-3">
                    <flux:icon name="arrow-path" class="w-8 h-8 text-blue-600 animate-spin" />
                    <span class="text-xs font-bold uppercase tracking-widest text-zinc-500">Memuat Data...</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-3 pb-4">
                @forelse($products as $product)
                    @php $isInCart = isset($cart[$product->id]); @endphp
                    <div class="group relative flex flex-col bg-white dark:bg-zinc-900 border rounded-2xl overflow-hidden transition-all shadow-sm {{ $isInCart ? 'border-blue-500 ring-2 ring-blue-500/20' : 'border-zinc-200 dark:border-zinc-800 hover:border-blue-400 hover:ring-2 hover:ring-blue-500/10' }}">
                        <!-- Image Area -->
                        <button wire:click="addToCart({{ $product->id }})" wire:loading.attr="disabled" class="relative block aspect-square bg-zinc-50 dark:bg-zinc-950 overflow-hidden text-left w-full disabled:opacity-70 disabled:cursor-wait">
                            @if($product->image_path)
                                <img src="{{ Str::startsWith($product->image_path, 'http') ? $product->image_path : Storage::url($product->image_path) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-zinc-300 dark:text-zinc-700">
                                    <flux:icon name="cube" class="w-10 h-10" />
                                </div>
                            @endif

                            <!-- Badges -->
                            <div class="absolute top-1.5 left-1.5 flex flex-col gap-1">
                                @if($product->stock_current <= $product->stock_min_alert)
                                    <span class="px-1.5 py-0.5 bg-red-500 text-white text-[8px] font-black rounded uppercase">Low</span>
                                @endif
                                @if($isInCart)
                                    <span class="px-1.5 py-0.5 bg-blue-600 text-white text-[8px] font-black rounded uppercase">×{{ $cart[$product->id]['qty'] }}</span>
                                @endif
                            </div>

                            <!-- Price Tag -->
                            <div class="absolute bottom-1.5 right-1.5 px-2 py-0.5 {{ $isInCart ? 'bg-blue-600' : 'bg-zinc-900/85 group-hover:bg-blue-600' }} backdrop-blur-sm text-white rounded-lg transition-colors">
                                <p class="text-[9px] font-black font-mono">Rp{{ number_format($product->price_selling, 0, ',', '.') }}</p>
                            </div>
                        </button>
                        
                        <!-- Info + Quick Add -->
                        <div class="p-2.5 flex items-center gap-2">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-[10px] text-zinc-800 dark:text-zinc-200 line-clamp-1 uppercase tracking-tight">
                                    {{ $product->name }}
                                </h3>
                                <div class="flex items-center gap-1 mt-0.5">
                                    @php $stockPct = $product->stock_min_alert > 0 ? min(100, ($product->stock_current / max(1, $product->stock_min_alert * 3)) * 100) : 100; @endphp
                                    <div class="h-1 flex-1 bg-zinc-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all {{ $product->stock_current <= $product->stock_min_alert ? 'bg-red-400' : 'bg-emerald-400' }}" style="width: {{ $stockPct }}%"></div>
                                    </div>
                                    <span class="text-[8px] font-mono font-black text-zinc-400 shrink-0">{{ $product->stock_current }}</span>
                                </div>
                            </div>
                            <button wire:click="addToCart({{ $product->id }})" wire:loading.attr="disabled" class="w-7 h-7 rounded-lg bg-zinc-100 dark:bg-zinc-800 hover:bg-blue-600 hover:text-white text-zinc-500 flex items-center justify-center font-black text-sm transition-all shrink-0 active:scale-90 disabled:opacity-50 disabled:cursor-wait">
                                +
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-24 flex flex-col items-center justify-center text-center opacity-30">
                         <flux:icon name="cube" class="w-14 h-14 mb-3" />
                         <h3 class="text-xs font-bold uppercase tracking-widest">Produk tidak ditemukan</h3>
                         <p class="text-[10px] mt-1 text-zinc-400">Coba kata kunci lain</p>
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
                    <p class="text-[9px] font-black uppercase text-orange-100 tracking-widest">Keranjang Kasir</p>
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
        <div class="flex-1 overflow-y-auto p-4 space-y-3 custom-scrollbar min-h-0">
            @forelse($cart as $id => $item)
                <div class="flex gap-3 animate-in slide-in-from-right-4 duration-300 group/cart bg-zinc-50 dark:bg-zinc-950 rounded-2xl p-3 border border-zinc-100 dark:border-zinc-800">
                    <!-- Thumbnail -->
                    <div class="w-11 h-11 bg-white dark:bg-zinc-900 rounded-xl overflow-hidden border border-zinc-100 dark:border-zinc-800 shrink-0 relative">
                        @if(!empty($item['image_path']))
                            <img src="{{ Str::startsWith($item['image_path'], 'http') ? $item['image_path'] : Storage::url($item['image_path']) }}" class="w-full h-full object-cover">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-zinc-300 dark:text-zinc-600">
                                <flux:icon name="cube" class="w-5 h-5" />
                            </div>
                        @endif
                    </div>
                    <!-- Name & price -->
                    <div class="flex-1 min-w-0">
                        <p class="font-black text-[11px] text-zinc-900 dark:text-zinc-100 truncate uppercase tracking-tight leading-tight">{{ $item['name'] }}</p>
                        <p class="text-[9px] text-zinc-400 font-mono mt-0.5">Rp{{ number_format($item['price'], 0) }} / item</p>
                        <!-- Qty Control -->
                        <div class="flex items-center gap-1 mt-2">
                            <button wire:click="updateQty({{ $id }}, {{ $item['qty'] - 1 }})" class="w-6 h-6 rounded-lg bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 flex items-center justify-center text-zinc-500 hover:bg-red-50 hover:text-red-500 hover:border-red-300 transition-all font-black text-sm">−</button>
                            <span class="px-2 text-xs font-black font-mono text-zinc-900 dark:text-zinc-100 min-w-[1.5rem] text-center">{{ $item['qty'] }}</span>
                            <button wire:click="updateQty({{ $id }}, {{ $item['qty'] + 1 }})" class="w-6 h-6 rounded-lg bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 flex items-center justify-center text-zinc-500 hover:bg-blue-50 hover:text-blue-500 hover:border-blue-300 transition-all font-black text-sm">+</button>
                        </div>
                    </div>
                    <!-- Subtotal + Delete -->
                    <div class="flex flex-col items-end justify-between shrink-0">
                        <button wire:click="updateQty({{ $id }}, 0)" class="w-5 h-5 rounded-full bg-zinc-200 dark:bg-zinc-700 flex items-center justify-center text-zinc-400 hover:bg-red-100 hover:text-red-500 transition-all text-[10px] font-black">
                            ×
                        </button>
                        <p class="font-black text-xs font-mono text-blue-600 dark:text-blue-400 mt-1">Rp{{ number_format($item['subtotal'], 0) }}</p>
                    </div>
                </div>
            @empty
                <div class="h-full flex flex-col items-center justify-center text-zinc-300 dark:text-zinc-700 py-16 text-center">
                    <flux:icon name="shopping-cart" class="w-14 h-14 mb-3" />
                    <p class="text-[10px] font-black uppercase tracking-[0.25em]">Keranjang kosong</p>
                    <p class="text-[9px] mt-1 text-zinc-400">Klik produk untuk menambahkan</p>
                </div>
            @endforelse
        </div>

        <!-- Footer Total & Checkout -->
        <div class="p-5 bg-zinc-900 dark:bg-black text-white space-y-4 relative shrink-0">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-[9px] font-black text-zinc-500 uppercase tracking-widest">{{ count($cart) }} Item</p>
                    <p class="text-[9px] font-black text-zinc-500 uppercase tracking-widest">Total Tagihan</p>
                </div>
                <span class="font-black text-2xl text-white font-mono tracking-tighter">
                    Rp{{ number_format($this->total, 0, ',', '.') }}
                </span>
            </div>
            
            <button 
                wire:click="openCheckout" 
                wire:loading.attr="disabled"
                wire:target="openCheckout"
                class="w-full h-14 text-base font-black uppercase tracking-widest shadow-2xl shadow-blue-500/20 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white border-none rounded-2xl transition-all active:scale-95 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-3"
                {{ count($cart) == 0 ? 'disabled' : '' }}
            >
                <flux:icon name="credit-card" class="w-5 h-5" />
                BAYAR SEKARANG
            </button>
            
            @if(count($cart) > 0)
                <button wire:click="resetCart" wire:confirm="Reset semua item di keranjang?" class="w-full py-2 text-[10px] font-black uppercase tracking-widest text-zinc-600 hover:text-red-400 transition-colors">
                    Kosongkan Keranjang
                </button>
            @endif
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
                    wire:loading.attr="disabled"
                    wire:target="processCheckout"
                    variant="primary" 
                    class="flex-[2] py-2 text-sm font-black uppercase tracking-widest shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all rounded-2xl disabled:opacity-50 disabled:cursor-wait" 
                    icon="check-badge"
                    :disabled="$payment_method === 'CASH' && $cash_received < $this->total"
                >
                    <span wire:loading.remove wire:target="processCheckout">KONFIRMASI LUNAS</span>
                    <span wire:loading wire:target="processCheckout">MEMPROSES...</span>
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