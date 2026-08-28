<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Stock Opname Control
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Penyesuaian stok fisik dan sinkronisasi sistem (Audit Inventaris).
            </flux:subheading>
        </div>
        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400 relative z-10">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
            </span>
            Real-time Sync
        </div>
    </div>

    <!-- Search & Filter Area -->
    <div class="flex flex-col md:flex-row gap-4">
        <div class="w-full md:w-96">
            <flux:input 
                wire:model.live.debounce.300ms="search" 
                placeholder="Cari produk atau scan SKU..." 
                icon="magnifying-glass" 
                class="bg-white dark:bg-zinc-900 rounded-2xl"
            />
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-5">Produk / SKU</th>
                        <th class="px-6 py-5 text-center">Kategori</th>
                        <th class="px-6 py-5 text-center">Stok Sistem</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($products as $product)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-xs font-black text-zinc-400 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-inner">
                                        {{ substr($product->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 transition-colors">{{ $product->name }}</div>
                                        <div class="text-[10px] font-mono text-zinc-400 uppercase tracking-tighter">{{ $product->sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="px-2.5 py-1 text-[10px] font-black rounded-full uppercase border border-zinc-200 bg-zinc-50 text-zinc-500 dark:bg-zinc-800 dark:border-zinc-700">
                                    {{ $product->category->name }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-2xl font-mono text-sm font-black bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 shadow-lg">
                                    {{ $product->stock_current }}
                                    <span class="text-[9px] font-normal uppercase tracking-widest opacity-60">{{ $product->unit->abbreviation }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <flux:button 
                                    wire:click="adjust({{ $product->id }})" 
                                    size="xs" 
                                    icon="clipboard-document-check" 
                                    variant="primary" 
                                    class="font-black uppercase text-[10px] h-9 px-4 rounded-xl shadow-lg shadow-blue-500/10"
                                >
                                    Atur Stok
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-24 text-center text-zinc-400">
                                <flux:icon name="magnifying-glass" class="w-12 h-12 mx-auto mb-3 opacity-20" />
                                <p class="font-medium uppercase tracking-widest text-xs">Produk tidak ditemukan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $products->links() }}
    </div>

    <!-- Modal Form (Premium Audit Control) -->
    <flux:modal wire:model="showModal" class="w-full max-w-2xl mx-auto p-0 md:p-4">
        @if($selectedProduct)
            <div class="space-y-8 p-4 md:p-2">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                             <flux:icon name="clipboard-document-check" class="w-8 h-8" />
                        </div>
                        <div>
                            <flux:heading size="xl" class="font-black uppercase tracking-tight">Audit Fisik</flux:heading>
                            <flux:subheading class="font-mono text-[10px] uppercase tracking-widest text-zinc-400 mt-1">Inventory Sync Mode</flux:subheading>
                        </div>
                    </div>
                </div>

                <!-- Product Detail Snapshot Card (Responsive Layout) -->
                <div class="p-6 bg-zinc-900 rounded-[1.5rem] text-white flex flex-col sm:flex-row justify-between items-center gap-6 shadow-2xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mr-6 -mt-6 w-24 h-24 bg-white/5 rounded-full blur-xl group-hover:scale-110 transition-transform"></div>
                    <div class="relative z-10 min-w-0 text-center sm:text-left flex-1">
                        <div class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500 mb-1">Nama Barang</div>
                        <div class="text-xl font-black truncate pr-0 sm:pr-4 leading-tight">{{ $selectedProduct->name }}</div>
                        <div class="text-[10px] font-mono text-zinc-500 mt-1 uppercase">{{ $selectedProduct->sku }}</div>
                    </div>
                    <div class="text-center sm:text-right relative z-10 shrink-0 border-t sm:border-t-0 sm:border-l border-white/5 pt-4 sm:pt-0 sm:pl-6">
                        <div class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500 mb-1">Stok Aplikasi</div>
                        <div class="text-4xl font-black font-mono text-blue-400 tracking-tighter leading-none">{{ $selectedProduct->stock_current }}</div>
                    </div>
                </div>

                <form wire:submit.prevent="save" class="space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <flux:input 
                                wire:model.live="real_stock" 
                                label="Stok Fisik (Real)" 
                                type="number" 
                                min="0" 
                                icon="archive-box" 
                                suffix="{{ $selectedProduct->unit->abbreviation }}"
                                class="h-14 text-xl font-black font-mono"
                                autofocus
                            />
                            <p class="text-[10px] text-zinc-400 px-1 leading-snug">Input jumlah fisik yang dihitung di rak.</p>
                        </div>
                        
                        <div class="space-y-2">
                            <flux:select wire:model="adjustment_type" label="Alasan Penyesuaian">
                                <flux:select.option value="adjustment">Koreksi Stok (Selisih)</flux:select.option>
                                <flux:select.option value="purchase">Pembelian Barang Masuk</flux:select.option>
                                <flux:select.option value="initial">Stok Awal (Saldo Awal)</flux:select.option>
                                <flux:select.option value="damage">Barang Rusak / Musnah</flux:select.option>
                            </flux:select>
                            <p class="text-[10px] text-zinc-400 px-1 leading-snug">Menentukan kategori pemetaan jurnal akuntansi.</p>
                        </div>
                    </div>
                    
                    <!-- Indikator Perubahan Dinamis (Responsive) -->
                    <div class="p-5 rounded-3xl border flex flex-col sm:flex-row justify-between items-center gap-4 transition-all duration-500 {{ $this->difference == 0 ? 'bg-zinc-50 dark:bg-zinc-800 border-zinc-100 dark:border-zinc-700 text-zinc-500' : ($this->difference > 0 ? 'bg-emerald-50 dark:bg-emerald-900/10 border-emerald-100 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400' : 'bg-red-50 dark:bg-red-900/10 border-red-100 dark:border-red-800 text-red-700 dark:text-red-400') }}">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-white dark:bg-zinc-900 flex items-center justify-center shadow-sm">
                                <flux:icon name="calculator" variant="solid" class="w-4 h-4" />
                            </div>
                            <span class="text-[10px] font-black uppercase tracking-widest">Kalkulasi Selisih Audit:</span>
                        </div>
                        <span class="text-3xl font-black font-mono tracking-tight leading-none">
                            @if($this->difference > 0) +@endif{{ $this->difference }}
                        </span>
                    </div>

                    <flux:textarea wire:model="note" label="Justifikasi Auditor" placeholder="Berikan catatan singkat jika terdapat selisih..." rows="2" />

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <flux:button wire:click="$set('showModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase text-[10px] tracking-widest">Batal</flux:button>
                        <flux:button type="submit" variant="primary" class="flex-[2] font-black py-2 rounded-2xl shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                            SIMPAN & SINKRONISASI JURNAL
                        </flux:button>
                    </div>
                </form>
            </div>
        @endif
    </flux:modal>
</div>