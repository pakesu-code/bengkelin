@php
    $selectedProduct = $selectedProduct ?? null;
    $quantity = $quantity ?? 1;
    $purchase_price = $purchase_price ?? null;
@endphp
<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-zinc-900 dark:bg-black p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/10 rounded-full blur-3xl group-hover:bg-blue-500/20 transition-all duration-700"></div>
        <div class="relative z-10 space-y-1">
            <h1 class="text-3xl font-black uppercase tracking-tighter bg-gradient-to-r from-white via-zinc-200 to-zinc-400 bg-clip-text text-transparent">
                Purchase Order System
            </h1>
            <p class="text-zinc-400 text-sm font-medium flex items-center gap-2">
                <flux:icon name="truck" class="w-4 h-4 text-blue-400" />
                Catat penambahan stok barang dari supplier dan perbarui harga pokok penjualan.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- KOLOM KIRI: FORM PEMBELIAN -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm transition-all">
                <!-- Step 1: Pencarian Produk -->
                <div class="relative mb-10">
                    <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] mb-4">1. Cari & Pilih Barang</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <flux:icon name="magnifying-glass" class="w-5 h-5 text-zinc-400 group-focus-within:text-blue-500 transition-colors" />
                        </div>
                        <input 
                            wire:model.live.debounce.300ms="searchProduct" 
                            type="text" 
                            placeholder="Scan Barcode atau Ketik Nama Barang..." 
                            class="w-full pl-12 pr-4 py-4 bg-zinc-50 dark:bg-zinc-950 border-zinc-200 dark:border-zinc-800 rounded-2xl shadow-inner focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm font-medium"
                        >

                        <!-- Dropdown Hasil Pencarian -->
                        @if(!empty($searchResults))
                            <div class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-[1.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.2)] overflow-hidden animate-in slide-in-from-top-2">
                                @foreach($searchResults as $p)
                                    <button 
                                        wire:click="selectProduct({{ $p->id }})"
                                        class="w-full text-left px-5 py-4 hover:bg-blue-50 dark:hover:bg-blue-900/20 flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 last:border-0 group/item"
                                    >
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-zinc-100 dark:bg-zinc-800 rounded-xl flex items-center justify-center font-black text-zinc-400 text-xs uppercase shadow-inner group-hover/item:bg-white dark:group-hover/item:bg-zinc-700 transition-colors">
                                                {{ substr($p->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <div class="font-black text-sm text-zinc-900 dark:text-zinc-100 group-hover/item:text-blue-600 transition-colors">{{ $p->name }}</div>
                                                <div class="text-[10px] text-zinc-400 font-mono mt-0.5 uppercase tracking-tighter">
                                                    {{ $p->sku }} • Stok: <span class="font-bold text-zinc-600">{{ $p->stock_current }} {{ $p->unit->abbreviation }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <flux:icon name="plus-circle" class="w-6 h-6 text-zinc-200 group-hover/item:text-blue-500 transition-all transform group-hover/item:scale-110" />
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                @if($selectedProduct)
                    <!-- Step 2: Form Rincian -->
                    <form wire:submit.prevent="save" class="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-500">
                        <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] -mb-4">2. Detail Pembelian</label>
                        
                        <div class="p-6 bg-blue-50 dark:bg-blue-900/10 rounded-[1.5rem] border border-blue-100 dark:border-blue-900/30 flex flex-col sm:flex-row items-center gap-6 relative overflow-hidden group">
                             <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/5 rounded-full -mr-12 -mt-12"></div>
                             
                             <div class="w-20 h-20 bg-white dark:bg-zinc-900 rounded-2xl flex items-center justify-center border border-blue-200 dark:border-blue-800 shadow-sm text-blue-500 shrink-0">
                                <flux:icon name="cube" class="w-10 h-10" />
                             </div>
                             <div class="text-center sm:text-left flex-1 min-w-0">
                                <div class="text-[10px] font-black text-blue-400 uppercase tracking-widest mb-1">Item Terpilih</div>
                                <div class="text-sm lg:text-xl font-black text-zinc-900 dark:text-zinc-100 truncate">{{ $selectedProduct->name }}</div>
                                <div class="mt-2 flex flex-wrap justify-center sm:justify-start gap-3">
                                    <span class="px-3 py-1 bg-white dark:bg-zinc-800 rounded-lg text-[10px] font-mono font-bold border border-blue-100 dark:border-blue-900/50">STOK: {{ $selectedProduct->stock_current }}</span>
                                    <span class="px-3 py-1 bg-white dark:bg-zinc-800 rounded-lg text-[10px] font-mono font-bold border border-blue-100 dark:border-blue-900/50">HPP LAMA: Rp{{ number_format($selectedProduct->price_capital, 0) }}</span>
                                </div>
                             </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <flux:input wire:model.live.debounce.300ms="quantity" label="Kuantitas Beli" type="number" suffix="{{ $selectedProduct->unit->abbreviation }}" class="font-bold" />
                            <flux:input wire:model.live.debounce.300ms="purchase_price" label="Harga Modal Baru (Satuan)" type="number" icon="banknotes" class="font-mono" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <flux:select wire:model="supplier_id" label="Pemasok (Supplier)" placeholder="Pilih Supplier...">
                                <option value="">-- Tanpa Supplier --</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </flux:select>
                            <flux:select wire:model="payment_source" label="Sumber Dana">
                                @foreach($paymentAccounts as $acc)
                                    <option value="{{ $acc->code }}">{{ $acc->name }} ({{ $acc->code }})</option>
                                @endforeach
                            </flux:select>
                        </div>

                        <flux:textarea wire:model="notes" label="Catatan Tambahan" placeholder="Contoh: Nota #123, kondisi barang baik..." rows="2" />

                        <div class="pt-4">
                            <flux:button type="submit" variant="primary" class="w-full py-2 text-sm lg:text-lg font-black uppercase shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all" icon="check-badge">
                                Konfirmasi & Masuk Gudang
                            </flux:button>
                        </div>
                    </form>
                @else
                    <div class="py-32 text-center border-2 border-dashed border-zinc-100 dark:border-zinc-800 rounded-[2rem] flex flex-col items-center justify-center group transition-colors hover:border-zinc-200">
                        <div class="w-20 h-20 bg-zinc-50 dark:bg-zinc-950 rounded-full flex items-center justify-center mb-6 shadow-inner group-hover:scale-110 transition-transform">
                            <flux:icon name="magnifying-glass" class="w-10 h-10 text-zinc-300 dark:text-zinc-700" />
                        </div>
                        <h3 class="text-lg font-bold text-zinc-900 dark:text-zinc-100">Belum Ada Produk Dipilih</h3>
                        <p class="text-zinc-400 text-sm mt-1 max-w-xs">Gunakan kotak pencarian di atas untuk memilih barang yang akan ditambah stoknya.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- KOLOM KANAN: RINGKASAN & STATS -->
        <div class="space-y-6 lg:sticky lg:top-8">
            <div class="bg-zinc-900 dark:bg-black text-white p-8 rounded-[2rem] shadow-2xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-24 h-24 bg-blue-500/20 rounded-full blur-2xl group-hover:scale-125 transition-transform"></div>
                
                <flux:heading size="lg" class="text-white mb-8 font-black uppercase tracking-tight">Financial Summary</flux:heading>
                
                <div class="space-y-5">
                    <div class="flex justify-between items-center group/row">
                        <span class="text-xs font-bold text-zinc-500 uppercase tracking-widest">Total Kuantitas</span>
                        <span class="font-black font-mono text-xl">{{ $quantity ?: 0 }} <span class="text-[10px] text-zinc-600">{{ $selectedProduct->unit->abbreviation ?? 'Unit' }}</span></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-zinc-500 uppercase tracking-widest">HPP Per Unit</span>
                        <span class="font-black font-mono text-lg">Rp{{ number_format($purchase_price ?: 0, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="pt-5 border-t border-white/5">
                        <div class="flex justify-between items-center mb-2">
                             <span class="text-[10px] font-black uppercase text-blue-400 tracking-[0.2em]">Total Pengeluaran</span>
                             <span class="px-2 py-0.5 rounded bg-blue-500/10 text-blue-400 text-[8px] font-black uppercase tracking-tighter">Debit Persediaan</span>
                        </div>
                        <div class="text-3xl font-black font-mono tracking-tighter text-white">
                            <span class="text-sm font-bold text-zinc-600 mr-1 not-italic">Rp</span>{{ number_format(($quantity ?: 0) * ($purchase_price ?: 0), 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="mt-10 p-4 bg-white/5 rounded-2xl border border-white/10 text-[10px] leading-relaxed text-zinc-400 font-medium space-y-2">
                    <div class="flex gap-2">
                        <flux:icon name="information-circle" class="w-4 h-4 text-blue-500 shrink-0" />
                        <p>Setiap transaksi pembelian akan otomatis menambah saldo di akun <b>103.01 (Persediaan Barang)</b>.</p>
                    </div>
                    <div class="flex gap-2">
                        <flux:icon name="arrow-path" class="w-4 h-4 text-blue-500 shrink-0" />
                        <p>Harga modal pada master produk akan diperbarui mengikuti input HPP terbaru Anda.</p>
                    </div>
                </div>
            </div>

            <!-- Quick Info: Warehouse Status -->
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 rounded-2xl flex items-center justify-center shadow-inner">
                    <flux:icon name="shield-check" variant="mini" />
                </div>
                <div>
                    <h4 class="font-black text-zinc-900 dark:text-zinc-100 text-xs uppercase tracking-tight">Audit Ready</h4>
                    <p class="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mt-0.5">Log Stok Terkoneksi</p>
                </div>
            </div>
        </div>
    </div>
</div>