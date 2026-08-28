@php
    $activeTab = $activeTab ?? 'form';
    $selectedProduct = $selectedProduct ?? null;
    $quantity = $quantity ?? 1;
    $return_price = $return_price ?? null;
    $is_debt_reduction = $is_debt_reduction ?? false;
    $searchResults = $searchResults ?? [];
    $suppliers = $suppliers ?? collect();
    $accounts = $accounts ?? collect();
    $history = $history ?? new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);
@endphp
<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Purchase Return Management
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Kelola pengembalian barang ke supplier dan pantau riwayat klaim refund secara real-time.
            </flux:subheading>
        </div>
        
        <!-- Navigation Tabs (Sleek Modern Style) -->
        <div class="relative z-10 flex p-1.5 bg-zinc-100 dark:bg-zinc-800 rounded-2xl border border-zinc-200 dark:border-zinc-700 shadow-inner w-full md:w-auto">
            <button wire:click="$set('activeTab', 'form')" 
                class="flex-1 md:flex-none px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $activeTab === 'form' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Form Retur
            </button>
            <button wire:click="$set('activeTab', 'history')" 
                class="flex-1 md:flex-none px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $activeTab === 'history' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Riwayat
            </button>
        </div>
    </div>

    @if($activeTab === 'form')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start animate-in slide-in-from-bottom-4 duration-500">
            <!-- LEFT: FORM INPUT (8 Cols) -->
            <div class="lg:col-span-8 space-y-8">
                <div class="bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm">
                    <!-- Step 1: Search -->
                    <div class="relative mb-10">
                        <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] mb-4">1. Identifikasi Produk</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <flux:icon name="magnifying-glass" class="w-5 h-5 text-zinc-400 group-focus-within:text-blue-500 transition-colors" />
                            </div>
                            <input 
                                wire:model.live.debounce.300ms="searchProduct" 
                                type="text" 
                                placeholder="Cari barang yang akan diretur (Nama / SKU)..." 
                                class="w-full pl-12 pr-4 py-4 bg-zinc-50 dark:bg-zinc-950 border-zinc-200 dark:border-zinc-800 rounded-2xl shadow-inner focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm font-medium"
                            >
                        </div>

                        <!-- Dropdown Search Results -->
                        @if(!empty($searchResults))
                            <div class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-[1.5rem] shadow-2xl overflow-hidden animate-in slide-in-from-top-2">
                                @foreach($searchResults as $p)
                                    <button wire:click="selectProduct({{ $p->id }})" class="w-full text-left px-5 py-4 hover:bg-blue-50 dark:hover:bg-blue-900/20 flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 last:border-0 group/item">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-zinc-100 dark:bg-zinc-800 rounded-xl flex items-center justify-center font-black text-zinc-400 text-xs uppercase group-hover/item:bg-white dark:group-hover/item:bg-zinc-700">
                                                {{ substr($p->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <div class="font-black text-sm text-zinc-900 dark:text-zinc-100 group-hover/item:text-blue-600 transition-colors">{{ $p->name }}</div>
                                                <div class="text-[10px] text-zinc-400 font-mono mt-0.5 uppercase tracking-tighter">
                                                    Stok: <span class="font-bold text-zinc-600">{{ $p->stock_current }} {{ $p->unit->abbreviation }}</span> • HPP: Rp {{ number_format($p->price_capital, 0) }}
                                                </div>
                                            </div>
                                        </div>
                                        <flux:icon name="arrow-right-circle" class="w-6 h-6 text-zinc-200 group-hover/item:text-blue-500 transition-all transform group-hover/item:translate-x-1" />
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if($selectedProduct)
                        <form wire:submit.prevent="save" class="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-500">
                            <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] -mb-4">2. Detail Pengembalian</label>
                            
                            <div class="p-6 bg-red-50 dark:bg-red-900/10 rounded-[1.5rem] border border-red-100 dark:border-red-900/30 flex flex-col sm:flex-row items-center gap-6 relative overflow-hidden group">
                                <div class="absolute top-0 right-0 w-24 h-24 bg-red-500/5 rounded-full -mr-12 -mt-12"></div>
                                <div class="w-20 h-20 bg-white dark:bg-zinc-900 rounded-2xl flex items-center justify-center border border-red-200 dark:border-red-800 shadow-sm text-red-500 shrink-0">
                                    <flux:icon name="archive-box-x-mark" class="w-10 h-10" />
                                </div>
                                <div class="text-center sm:text-left flex-1 min-w-0">
                                    <div class="text-[10px] font-black text-red-600 uppercase tracking-widest mb-1">Item Retur</div>
                                    <div class="text-sm lg:text-xl font-black text-zinc-900 dark:text-zinc-100 truncate uppercase tracking-tight">{{ $selectedProduct->name }}</div>
                                    <div class="mt-2 text-[10px] font-mono text-zinc-500 font-bold uppercase tracking-widest">{{ $selectedProduct->sku }}</div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <flux:input wire:model.live="quantity" label="Kuantitas Retur" type="number" suffix="{{ $selectedProduct->unit->abbreviation }}" class="font-bold" />
                                <flux:input wire:model="return_price" label="Nilai Klaim (HPP Satuan)" type="number" icon="banknotes" class="font-mono" />
                            </div>

                            <div class="p-6 bg-zinc-50 dark:bg-zinc-800/50 rounded-3xl border border-zinc-100 dark:border-zinc-800 space-y-5">
                                <div class="flex items-center gap-3">
                                    <flux:checkbox wire:model.live="is_debt_reduction" label="Potong Saldo Hutang Supplier" class="font-bold" />
                                    <flux:icon name="information-circle" variant="mini" class="text-zinc-400" title="Centang jika retur ini untuk mengurangi utang konsinyasi, bukan pengembalian uang tunai." />
                                </div>
                                
                                @if(!$is_debt_reduction)
                                    <flux:select wire:model="refund_destination" label="Terima Pengembalian Dana Ke">
                                        @foreach($accounts as $acc)
                                            <option value="{{ $acc->code }}">{{ $acc->name }} ({{ $acc->code }})</option>
                                        @endforeach
                                    </flux:select>
                                @else
                                    <div class="text-[11px] text-amber-600 dark:text-amber-400 font-medium flex gap-2 items-start bg-amber-50 dark:bg-amber-900/20 p-3 rounded-xl border border-amber-100 dark:border-amber-900/30">
                                        <flux:icon name="light-bulb" variant="mini" class="shrink-0" />
                                        Mode Potong Hutang: Transaksi ini akan otomatis menjurnal pengurangan akun 202.01 (Utang Supplier).
                                    </div>
                                @endif
                            </div>

                            <flux:textarea wire:model="notes" label="Alasan Retur / Kondisi Barang" placeholder="Contoh: Kemasan sobek, barang mendekati expired..." rows="2" />

                            <div class="pt-4">
                                <flux:button type="submit" variant="danger" class="w-full py-2 text-sm lg:text-lg font-black uppercase tracking-widest shadow-xl shadow-red-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-red-600 dark:hover:bg-red-700 border-none transition-all" icon="arrow-uturn-left">
                                    PROSES RETUR SEKARANG
                                </flux:button>
                            </div>
                        </form>
                    @else
                        <div class="py-32 text-center border-2 border-dashed border-zinc-100 dark:border-zinc-800 rounded-[2.5rem] flex flex-col items-center justify-center group hover:border-zinc-200 transition-colors">
                            <div class="w-20 h-20 bg-zinc-50 dark:bg-zinc-950 rounded-full flex items-center justify-center mb-6 shadow-inner group-hover:scale-110 transition-transform">
                                <flux:icon name="magnifying-glass" class="w-10 h-10 text-zinc-300 dark:text-zinc-700" />
                            </div>
                            <h3 class="text-lg font-bold text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">Belum Ada Produk Dipilih</h3>
                            <p class="text-zinc-400 text-sm mt-1 max-w-xs">Gunakan kotak pencarian di atas untuk memilih barang yang ingin dikembalikan ke supplier.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- RIGHT: SUMMARY (4 Cols) -->
            <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-8">
                <div class="bg-zinc-900 dark:bg-black text-white p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mr-8 -mt-8 w-24 h-24 bg-red-500/20 rounded-full blur-2xl group-hover:scale-125 transition-transform"></div>
                    
                    <flux:heading size="lg" class="text-white mb-8 font-black uppercase tracking-tight">Estimasi Refund</flux:heading>
                    
                    <div class="space-y-5">
                        <div class="flex justify-between items-center group/row">
                            <span class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Total Kuantitas</span>
                            <span class="font-black font-mono text-xl">{{ $quantity ?: 0 }} <span class="text-[10px] text-zinc-600">{{ $selectedProduct->unit->abbreviation ?? 'Unit' }}</span></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Harga Klaim (HPP)</span>
                            <span class="font-black font-mono text-lg">Rp{{ number_format($return_price ?: 0, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="pt-6 border-t border-white/5">
                            <div class="flex justify-between items-center mb-2">
                                 <span class="text-[10px] font-black uppercase text-red-400 tracking-[0.2em]">Total Klaim Pengembalian</span>
                                 <span class="px-2 py-0.5 rounded bg-red-500/10 text-red-400 text-[8px] font-black uppercase tracking-tighter">Kredit Persediaan</span>
                            </div>
                            <div class="text-3xl font-black font-mono tracking-tighter text-white">
                                <span class="text-sm font-bold text-zinc-600 mr-1 not-italic">Rp</span>{{ number_format(($quantity ?: 0) * ($return_price ?: 0), 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 p-4 bg-white/5 rounded-2xl border border-white/10 text-[10px] leading-relaxed text-zinc-400 font-medium space-y-3">
                        <div class="flex gap-3">
                            <flux:icon name="shield-check" class="w-4 h-4 text-emerald-500 shrink-0" />
                            <p>Proses retur akan secara otomatis mengurangi saldo akun <b>103.01 (Persediaan Barang)</b> di Neraca.</p>
                        </div>
                    </div>
                </div>

                <!-- Info Card: Inventory Status -->
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/20 text-amber-600 rounded-2xl flex items-center justify-center shadow-inner">
                        <flux:icon name="exclamation-triangle" variant="mini" />
                    </div>
                    <div>
                        <h4 class="font-black text-zinc-900 dark:text-zinc-100 text-xs uppercase tracking-tight">Warning</h4>
                        <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest mt-0.5">Pastikan Barang Masih Ada</p>
                    </div>
                </div>
            </div>
        </div>

    @else
        <!-- TAB RIWAYAT: RIWAYAT RETUR -->
        <div class="bg-white dark:bg-zinc-900 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm overflow-hidden animate-in fade-in duration-300">
            <div class="p-6 border-b border-zinc-100 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/50 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="w-full md:w-96">
                    <flux:input wire:model.live.debounce.500ms="searchHistory" placeholder="Cari Kode TRX atau alasan retur..." icon="magnifying-glass" class="rounded-xl shadow-sm" />
                </div>
                <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400">
                    <flux:icon name="clock" variant="mini" class="w-3 h-3" />
                    Total Riwayat: {{ $history->total() }} Transaksi
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b">
                        <tr>
                            <th class="px-6 py-5">Ref / Tanggal</th>
                            <th class="px-6 py-5">Detail Item & Alasan</th>
                            <th class="px-6 py-5 text-center">Metode Refund</th>
                            <th class="px-6 py-5 text-right">Nilai Retur</th>
                            <th class="px-6 py-5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse($history as $trx)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="font-mono font-black text-xs text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 transition-colors uppercase tracking-tighter">
                                        {{ $trx->invoice_code }}
                                    </div>
                                    <div class="text-[10px] text-zinc-400 mt-1 font-bold">{{ $trx->created_at->translatedFormat('d M Y H:i') }}</div>
                                </td>
                                <td class="px-6 py-5">
                                    @php 
                                        $item = $trx->items->first(); 
                                        $displayName = $item ? $item->item_name : explode(' (', explode('Retur: ', $trx->notes)[1] ?? 'Barang Retur')[0];
                                        $displayQty = $item ? $item->quantity : 0;
                                    @endphp
                                    <div class="flex flex-col gap-1">
                                        <div class="font-black text-xs text-zinc-800 dark:text-zinc-200 uppercase tracking-tight">
                                            {{ $displayQty }}x {{ $displayName }}
                                        </div>
                                        <div class="text-[10px] text-zinc-400 truncate max-w-xs group-hover:text-zinc-600 transition-colors">
                                            "{{ explode(' [', $trx->notes)[0] }}"
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="px-2.5 py-1 text-[9px] font-black rounded-full border uppercase tracking-wider
                                        {{ $trx->payment_method === 'OTHER' ? 'bg-amber-50 text-amber-700 border-amber-100 dark:bg-amber-900/20 dark:text-amber-400 dark:border-amber-900/30' : 'bg-blue-50 text-blue-700 border-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:border-blue-900/30' }}">
                                        {{ $trx->payment_method === 'OTHER' ? 'Potong Hutang' : $trx->payment_method }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-right whitespace-nowrap">
                                    <div class="font-mono font-black text-red-600 dark:text-red-400 text-sm">
                                        Rp {{ number_format($trx->final_amount, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <div class="flex items-center justify-center gap-1.5 text-emerald-600 dark:text-emerald-400 font-black text-[10px] uppercase tracking-widest">
                                        <flux:icon name="check-circle" variant="solid" class="w-4 h-4" /> Selesai
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-24 text-center text-zinc-400">
                                    <flux:icon name="magnifying-glass" class="w-12 h-12 mx-auto mb-3 opacity-20" />
                                    <p class="font-medium uppercase tracking-widest text-xs">Belum ada riwayat retur pembelian</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-6 border-t border-zinc-100 dark:border-zinc-800 bg-zinc-50/30 dark:bg-zinc-900/30">
                {{ $history->links() }}
            </div>
        </div>
    @endif
</div>