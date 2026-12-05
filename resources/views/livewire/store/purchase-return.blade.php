@php
    $activeTab = $activeTab ?? 'sales_return';
    $selectedCustomer = $selectedCustomer ?? null;
    $returnItems = $returnItems ?? [];
    $oldItems = $oldItems ?? [];
    $newItems = $newItems ?? [];
    $selectedProduct = $selectedProduct ?? null;
    $searchResults = $searchResults ?? [];
    $searchOldResults = $searchOldResults ?? [];
    $searchNewResults = $searchNewResults ?? [];
    $searchSaleResults = $searchSaleResults ?? [];
    $recentSaleTransactions = $recentSaleTransactions ?? collect();
    $selectedSaleTransaction = $selectedSaleTransaction ?? null;
    $manualProductMode = $manualProductMode ?? false;
    $suppliers = $suppliers ?? collect();
    $accounts = $accounts ?? collect();
    $history = $history ?? new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);
    $selectedTransaction = $selectedTransaction ?? null;
    $showDetailModal = $showDetailModal ?? false;
@endphp
<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Manajemen Retur & Penukaran
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Kelola retur penjualan customer (multi-item), penukaran barang (multi-item), retur supplier, dan klaim garansi.
            </flux:subheading>
        </div>

        <!-- Navigation Tabs -->
        <div class="relative z-10 flex flex-wrap p-1.5 bg-zinc-100 dark:bg-zinc-800 rounded-2xl border border-zinc-200 dark:border-zinc-700 shadow-inner w-full md:w-auto">
            <button wire:click="$set('activeTab', 'sales_return')"
                class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $activeTab === 'sales_return' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Retur Customer
            </button>
            <button wire:click="$set('activeTab', 'item_exchange')"
                class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $activeTab === 'item_exchange' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Penukaran
            </button>
            <button wire:click="$set('activeTab', 'purchase_return')"
                class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $activeTab === 'purchase_return' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Retur Supplier
            </button>
            <button wire:click="$set('activeTab', 'warranty_claim')"
                class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $activeTab === 'warranty_claim' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Garansi
            </button>
            <button wire:click="$set('activeTab', 'history')"
                class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $activeTab === 'history' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Riwayat & Jurnal
            </button>
        </div>
    </div>

    <!-- Alert Notifikasi Flash -->
    @if (session('success'))
        <div class="p-5 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-2xl flex flex-wrap items-center justify-between gap-4 animate-in slide-in-from-top-2">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                    <flux:icon name="check-circle" class="w-6 h-6" />
                </div>
                <div>
                    <div class="font-black text-xs uppercase tracking-wider text-emerald-800 dark:text-emerald-200">Transaksi Diproses</div>
                    <div class="text-sm font-medium text-emerald-700 dark:text-emerald-300">{{ session('success') }}</div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @if (session('lastCreatedInvoice'))
                    <a href="{{ route('print.store-return', str_replace('/', '-', session('lastCreatedInvoice'))) }}" target="_blank"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs uppercase rounded-xl flex items-center gap-2 shadow-sm transition-all">
                        <flux:icon name="printer" class="w-4 h-4" />
                        Cetak Struk Retur
                    </a>
                @endif
                <button wire:click="$set('activeTab', 'history')" class="text-xs font-black uppercase text-emerald-700 hover:text-emerald-900 underline shrink-0 px-2">
                    Lihat di Riwayat &rarr;
                </button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="p-5 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 rounded-2xl flex items-center gap-3 animate-in slide-in-from-top-2">
            <div class="w-10 h-10 rounded-xl bg-red-500/10 text-red-600 dark:text-red-400 flex items-center justify-center shrink-0">
                <flux:icon name="exclamation-triangle" class="w-6 h-6" />
            </div>
            <div>
                <div class="font-black text-xs uppercase tracking-wider text-red-800 dark:text-red-200">Retur Tidak Diizinkan</div>
                <div class="text-sm font-medium text-red-700 dark:text-red-300">{{ session('error') }}</div>
            </div>
        </div>
    @endif

    <!-- 1. TAB: RETUR PENJUALAN CUSTOMER (SALES RETURN - MULTI ITEM) -->
    @if ($activeTab === 'sales_return')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start animate-in slide-in-from-bottom-4 duration-500">
            <!-- Form Column (7 Cols) -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm space-y-6">
                    <div>
                        <flux:heading size="lg" class="font-black uppercase tracking-tight">Formulir Retur Penjualan Customer</flux:heading>
                        <flux:subheading class="text-zinc-500">Pilih nomor transaksi nota, lalu centang 1 atau lebih barang yang akan diretur.</flux:subheading>
                    </div>

                    <!-- KARTU DATA PELANGGAN (TERKUNCI / READ ONLY) -->
                    <div class="p-5 bg-gradient-to-r from-blue-50/80 to-indigo-50/80 dark:from-zinc-800/80 dark:to-zinc-800/50 border border-blue-200/80 dark:border-zinc-700 rounded-2xl space-y-3 shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between relative z-10">
                            <div class="text-[10px] font-black uppercase text-blue-700 dark:text-blue-300 tracking-wider flex items-center gap-2">
                                <flux:icon name="user" class="w-4 h-4 text-blue-600 dark:text-blue-400" />
                                Data Pelanggan (Terkunci dari Transaksi)
                            </div>
                            @if ($selectedCustomer)
                                <span class="px-2.5 py-1 text-[10px] font-black uppercase rounded-full {{ strtolower($selectedCustomer->customer_type) === 'reseller' ? 'bg-purple-600 text-white shadow-sm' : 'bg-blue-600 text-white shadow-sm' }}">
                                    Pelanggan {{ strtoupper($selectedCustomer->customer_type ?? 'Umum') }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase rounded-full bg-zinc-200 dark:bg-zinc-700 text-zinc-600 dark:text-zinc-300">
                                    Umum / Retail
                                </span>
                            @endif
                        </div>

                        @if ($selectedCustomer)
                            <div class="flex items-center justify-between p-3.5 bg-white/90 dark:bg-zinc-900/90 rounded-xl border border-blue-100 dark:border-zinc-700 shadow-sm relative z-10">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl {{ strtolower($selectedCustomer->customer_type) === 'reseller' ? 'bg-purple-600' : 'bg-blue-600' }} text-white flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                                        {{ strtoupper(substr($selectedCustomer->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-black text-sm text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                                            {{ $selectedCustomer->name }}
                                            @if (strtolower($selectedCustomer->customer_type) === 'reseller')
                                                <span class="text-[9px] font-extrabold px-2 py-0.5 bg-purple-100 text-purple-700 dark:bg-purple-950 dark:text-purple-300 rounded-md border border-purple-200">Harga Reseller Aktif</span>
                                            @else
                                                <span class="text-[9px] font-extrabold px-2 py-0.5 bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300 rounded-md border border-blue-200">Harga Retail / Umum Aktif</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">
                                            {{ $selectedCustomer->phone ? 'HP: '.$selectedCustomer->phone : 'Tanpa No HP' }} • {{ $selectedCustomer->address ? 'Alamat: '.$selectedCustomer->address : 'Alamat N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="p-3 bg-white/70 dark:bg-zinc-900/70 rounded-xl text-xs text-zinc-500 font-medium">
                                Cari Nomor Transaksi / Nota di bawah ini untuk memuat data pelanggan.
                            </div>
                        @endif
                    </div>

                    <!-- STEP 1: CARI & PILIH NOMOR TRANSAKSI PENJUALAN -->
                    <div class="p-5 bg-blue-50/50 dark:bg-blue-950/20 border border-blue-200 dark:border-blue-900/40 rounded-2xl space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-[10px] font-black uppercase text-blue-600 dark:text-blue-400 tracking-widest flex items-center gap-2">
                                    <span class="w-5 h-5 rounded-full bg-blue-600 text-white flex items-center justify-center text-[10px]">1</span>
                                    Cari Nomor Transaksi Penjualan / Nota
                                </div>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Ketik No. Invoice atau Nama Customer untuk menampilkan barang pada nota.</p>
                            </div>
                            @if ($manualProductMode)
                                <button type="button" wire:click="toggleManualMode" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline">
                                    &larr; Cari Nota Transaksi
                                </button>
                            @else
                                <button type="button" wire:click="toggleManualMode" class="text-xs font-bold text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300 underline">
                                    Input Manual Tanpa Nota
                                </button>
                            @endif
                        </div>

                        @if (!$manualProductMode && !$selectedSaleTransaction)
                            <!-- Input Search Invoice -->
                            <div class="relative">
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <flux:icon name="magnifying-glass" class="w-5 h-5 text-blue-500" />
                                    </div>
                                    <input
                                        wire:model.live.debounce.300ms="searchSaleInvoice"
                                        type="text"
                                        placeholder="Ketik No. Invoice (contoh: TRX/2026...) / Nama Customer..."
                                        class="w-full pl-12 pr-4 py-3 bg-white dark:bg-zinc-950 border border-blue-200 dark:border-zinc-800 rounded-xl shadow-inner focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm font-medium"
                                    >
                                </div>

                                <!-- Dropdown Hasil Pencarian Transaksi -->
                                @if (!empty($searchSaleResults))
                                    <div class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-zinc-900 border border-blue-200 dark:border-zinc-800 rounded-2xl shadow-2xl overflow-hidden animate-in slide-in-from-top-2">
                                        @foreach ($searchSaleResults as $st)
                                            <button type="button" wire:click="selectSaleTransaction({{ $st->id }})" class="w-full text-left px-5 py-3.5 hover:bg-blue-50 dark:hover:bg-blue-900/20 flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 last:border-0 group/item">
                                                <div>
                                                    <div class="flex items-center gap-3">
                                                        <span class="font-mono font-black text-sm text-blue-600 dark:text-blue-400">{{ $st->invoice_code }}</span>
                                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 uppercase">{{ $st->payment_method }}</span>
                                                    </div>
                                                    <div class="text-xs text-zinc-500 mt-1">
                                                        Customer: <span class="font-bold text-zinc-800 dark:text-zinc-200">{{ $st->customer->name ?? 'Umum / Retail' }}</span> • Tanggal: {{ \Carbon\Carbon::parse($st->created_at)->format('d M Y H:i') }}
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="font-mono font-black text-sm text-emerald-600 dark:text-emerald-400">Rp {{ number_format($st->final_amount, 0, ',', '.') }}</div>
                                                    <div class="text-[10px] text-zinc-400 font-bold uppercase">{{ $st->items->count() }} Jenis Barang &rarr;</div>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Quick Pick Transaksi Penjualan Terakhir -->
                            @if ($recentSaleTransactions->isNotEmpty() && empty($searchSaleInvoice))
                                <div class="space-y-2 pt-2 border-t border-blue-100 dark:border-zinc-800">
                                    <div class="text-[10px] font-black uppercase text-zinc-400 tracking-wider">Atau Pilih dari Transaksi Penjualan Terakhir:</div>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($recentSaleTransactions as $rt)
                                            <button type="button" wire:click="selectSaleTransaction({{ $rt->id }})"
                                                class="px-3 py-1.5 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 hover:border-blue-500 dark:hover:border-blue-500 rounded-xl text-xs font-mono font-bold text-zinc-700 dark:text-zinc-300 flex items-center gap-2 transition-all shadow-sm">
                                                <flux:icon name="receipt-percent" class="w-3.5 h-3.5 text-blue-500" />
                                                <span>{{ $rt->invoice_code }}</span>
                                                <span class="text-[10px] text-zinc-400 font-normal">({{ $rt->customer->name ?? 'Umum' }})</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>

                    <!-- STEP 2: MULTI-ITEM SELECTION DARI NOTA TERPILIH -->
                    @if ($selectedSaleTransaction)
                        <div class="bg-blue-50/80 dark:bg-blue-950/30 p-5 rounded-2xl border border-blue-200 dark:border-blue-900/50 space-y-4 animate-in slide-in-from-top-2">
                            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-blue-200/60 dark:border-blue-900/60 pb-3">
                                <div>
                                    <div class="text-[10px] font-black uppercase text-blue-600 dark:text-blue-400 tracking-widest flex items-center gap-1.5">
                                        <span class="w-4 h-4 rounded-full bg-blue-600 text-white flex items-center justify-center text-[9px]">2</span>
                                        Pilih Barang yang Akan Diretur (Bisa Pilih > 1 Barang)
                                    </div>
                                    <div class="flex items-center gap-3 mt-1">
                                        <span class="font-mono font-black text-base text-zinc-900 dark:text-zinc-100">{{ $selectedSaleTransaction->invoice_code }}</span>
                                        <span class="px-2 py-0.5 text-[10px] font-black uppercase rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
                                            {{ $selectedSaleTransaction->payment_method }}
                                        </span>
                                    </div>
                                </div>
                                <button type="button" wire:click="resetSaleTransaction" class="px-3 py-1 text-xs font-bold text-red-600 hover:text-red-700 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900 rounded-xl transition-all">
                                    Ganti Nota
                                </button>
                            </div>

                            <div class="space-y-2">
                                <div class="text-[10px] font-black uppercase text-zinc-400 tracking-wider">Klik barang di bawah untuk menambah / menghapus dari daftar retur:</div>
                                <div class="grid grid-cols-1 gap-2.5">
                                    @foreach ($selectedSaleTransaction->items as $item)
                                        @php
                                            $isItemSelected = false;
                                            foreach ($returnItems as $ri) {
                                                if (($ri['sale_item_id'] ?? null) === $item->id) {
                                                    $isItemSelected = true;
                                                    break;
                                                }
                                            }
                                            $alreadyReturned = $returnedQtyMap[$item->product_id] ?? 0;
                                            $remainingQty = max(0, (int)$item->quantity - (int)$alreadyReturned);
                                            $isFullyReturned = ($remainingQty <= 0);
                                        @endphp
                                        <button type="button"
                                            @if($isFullyReturned) disabled @else wire:click="toggleReturnItemFromSale({{ $item->id }})" @endif
                                            class="w-full text-left p-4 rounded-xl border transition-all flex items-center justify-between {{ $isFullyReturned ? 'bg-zinc-100 dark:bg-zinc-800/60 border-zinc-200 dark:border-zinc-700 opacity-60 cursor-not-allowed' : ($isItemSelected ? 'bg-blue-600 text-white border-blue-600 ring-2 ring-blue-500/30 shadow-md' : 'bg-white dark:bg-zinc-900 border-zinc-200 dark:border-zinc-800 hover:border-blue-400') }}">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg flex items-center justify-center font-black text-xs {{ $isFullyReturned ? 'bg-zinc-200 text-zinc-500' : ($isItemSelected ? 'bg-white/20 text-white' : 'bg-blue-50 dark:bg-blue-950 text-blue-600') }}">
                                                    <flux:icon name="{{ $isFullyReturned ? 'lock-closed' : ($isItemSelected ? 'check' : 'shopping-bag') }}" class="w-4 h-4" />
                                                </div>
                                                <div>
                                                    <div class="font-black text-sm uppercase {{ $isFullyReturned ? 'text-zinc-500 line-through' : ($isItemSelected ? 'text-white' : 'text-zinc-900 dark:text-zinc-100') }}">{{ $item->item_name }}</div>
                                                    <div class="text-xs {{ $isItemSelected ? 'text-blue-100' : 'text-zinc-500' }}">
                                                        Harga Nota: Rp {{ number_format($item->price, 0) }} • Dibeli: {{ $item->quantity }} Pcs • Sisa Nota: <span class="font-bold">{{ $remainingQty }} Pcs</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                @if ($isFullyReturned)
                                                    <span class="px-2.5 py-1 bg-red-100 dark:bg-red-950/60 text-red-700 dark:text-red-300 font-black text-[10px] uppercase rounded-lg border border-red-200">Retur Full</span>
                                                @elseif ($isItemSelected)
                                                    <span class="px-2.5 py-1 bg-white text-blue-600 font-black text-[10px] uppercase rounded-lg shadow-sm">&check; Terpilih</span>
                                                @else
                                                    <span class="px-2.5 py-1 bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-400 font-bold text-[10px] uppercase rounded-lg border border-blue-200 dark:border-blue-800">+ Retur</span>
                                                @endif
                                            </div>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- MANUAL MODE SEARCH BAR -->
                    @if ($manualProductMode)
                        <div class="relative">
                            <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] mb-3">Cari & Tambah Produk Manual</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <flux:icon name="magnifying-glass" class="w-5 h-5 text-zinc-400 group-focus-within:text-blue-500 transition-colors" />
                                </div>
                                <input
                                    wire:model.live.debounce.300ms="searchProduct"
                                    type="text"
                                    placeholder="Cari nama barang / SKU..."
                                    class="w-full pl-12 pr-4 py-3.5 bg-zinc-50 dark:bg-zinc-950 border-zinc-200 dark:border-zinc-800 rounded-2xl shadow-inner focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm font-medium"
                                >
                            </div>

                            @if (!empty($searchResults))
                                <div class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-[1.5rem] shadow-2xl overflow-hidden animate-in slide-in-from-top-2">
                                    @foreach ($searchResults as $p)
                                        @php
                                            $activePPrice = $this->getProductPriceForCustomer($p);
                                        @endphp
                                        <button type="button" wire:click="addManualReturnItem({{ $p->id }})" class="w-full text-left px-5 py-3.5 hover:bg-blue-50 dark:hover:bg-blue-900/20 flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 last:border-0 group/item">
                                            <div class="flex items-center gap-4">
                                                <div class="w-10 h-10 bg-zinc-100 dark:bg-zinc-800 rounded-xl flex items-center justify-center font-black text-zinc-400 text-xs uppercase">
                                                    {{ substr($p->name, 0, 2) }}
                                                </div>
                                                <div>
                                                    <div class="font-black text-sm text-zinc-900 dark:text-zinc-100 group-hover/item:text-blue-600 transition-colors">{{ $p->name }}</div>
                                                    <div class="text-[10px] text-zinc-400 font-mono mt-0.5 uppercase tracking-tighter">
                                                        Stok: <span class="font-bold text-zinc-600">{{ $p->stock_current }} Pcs</span> • Harga Jual: <span class="font-bold text-emerald-600">Rp {{ number_format($activePPrice, 0) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <span class="text-xs font-bold text-blue-600 underline">+ Tambah</span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- STEP 3: DAFTAR BARANG YANG AKAN DIRETUR (MULTI-ITEM LIST) -->
                    @if (!empty($returnItems))
                        <div class="space-y-4 pt-4 border-t border-zinc-200 dark:border-zinc-800 animate-in fade-in duration-300">
                            <div class="flex items-center justify-between">
                                <div class="text-xs font-black uppercase text-blue-600 dark:text-blue-400 tracking-wider flex items-center gap-2">
                                    <flux:icon name="shopping-cart" class="w-4 h-4" />
                                    Daftar Barang yang Diretur ({{ count($returnItems) }} Barang)
                                </div>
                                <span class="text-xs text-zinc-400 font-medium">Atur Qty & Kondisi Barang</span>
                            </div>

                            <div class="space-y-3">
                                @foreach ($returnItems as $idx => $ri)
                                    <div class="p-4 bg-zinc-50 dark:bg-zinc-800/60 rounded-2xl border border-zinc-200 dark:border-zinc-700 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                        <div class="flex-1">
                                            <div class="font-black text-sm text-zinc-900 dark:text-zinc-100 uppercase">{{ $ri['item_name'] }}</div>
                                            <div class="text-xs text-zinc-500 font-mono mt-0.5">
                                                Harga Satuan: <span class="font-bold text-emerald-600">Rp {{ number_format($ri['price'], 0, ',', '.') }}</span>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-4">
                                            <!-- Qty Input -->
                                            <div class="flex items-center gap-2">
                                                <label class="text-[10px] font-black uppercase text-zinc-400">Qty:</label>
                                                <input
                                                    type="number" min="1" max="{{ $ri['max_qty'] ?? 9999 }}"
                                                    value="{{ $ri['quantity'] }}"
                                                    wire:change="updateReturnItemQty({{ $idx }}, $event.target.value)"
                                                    class="w-20 px-3 py-1.5 bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 rounded-xl text-center font-bold text-sm"
                                                >
                                            </div>

                                            <!-- Condition Selector -->
                                            <div class="flex items-center gap-1.5">
                                                <button type="button" wire:click="updateReturnItemCondition({{ $idx }}, 'GOOD')"
                                                    class="px-2.5 py-1 text-[10px] font-black uppercase rounded-lg border transition-all {{ $ri['condition'] === 'GOOD' ? 'bg-emerald-500 text-white border-emerald-500' : 'bg-white dark:bg-zinc-900 text-zinc-600 border-zinc-200 dark:border-zinc-700' }}">
                                                    Good (Bagus)
                                                </button>
                                                <button type="button" wire:click="updateReturnItemCondition({{ $idx }}, 'DAMAGED')"
                                                    class="px-2.5 py-1 text-[10px] font-black uppercase rounded-lg border transition-all {{ $ri['condition'] === 'DAMAGED' ? 'bg-red-500 text-white border-red-500' : 'bg-white dark:bg-zinc-900 text-zinc-600 border-zinc-200 dark:border-zinc-700' }}">
                                                    Damaged (Rusak)
                                                </button>
                                            </div>

                                            <!-- Subtotal & Remove -->
                                            <div class="text-right font-mono font-black text-sm text-blue-600 dark:text-blue-400 shrink-0">
                                                Rp {{ number_format($ri['quantity'] * $ri['price'], 0, ',', '.') }}
                                            </div>

                                            <button type="button" wire:click="removeReturnItem({{ $idx }})" class="text-red-500 hover:text-red-700 p-1">
                                                <flux:icon name="trash" class="w-4 h-4" />
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Destination & Notes -->
                            <div class="space-y-4 pt-4 border-t border-zinc-200 dark:border-zinc-800">
                                <flux:select wire:model="sales_refund_destination" label="Tujuan Pengembalian Dana Customer">
                                    @foreach ($accounts as $acc)
                                        <flux:select.option value="{{ $acc->code }}">{{ $acc->code }} - {{ $acc->name }}</flux:select.option>
                                    @endforeach
                                </flux:select>

                                <flux:input wire:model="sales_notes" label="Keterangan / Alasan Retur" placeholder="Contoh: Salah beli barang / ukuran tidak cocok" />

                                <div class="pt-4 flex justify-end">
                                    <flux:button wire:click="saveSalesReturn" variant="primary" icon="check-circle" class="px-8 py-3.5 font-black uppercase text-xs">
                                        Proses Retur Penjualan ({{ count($returnItems) }} Barang)
                                    </flux:button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Preview Journal & Summary (5 Cols) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-zinc-900 dark:bg-black p-7 rounded-[2rem] border border-zinc-800 text-white shadow-2xl relative overflow-hidden">
                    <div class="relative z-10 flex items-center justify-between border-b border-zinc-800 pb-4 mb-4">
                        <h3 class="text-xs font-black uppercase tracking-widest text-zinc-200">Ringkasan & Jurnal Retur</h3>
                        <span class="px-2.5 py-1 bg-blue-500/20 text-blue-400 font-mono text-[10px] font-bold uppercase rounded-lg border border-blue-500/30">
                            Auto Balance
                        </span>
                    </div>

                    @php
                        $totalSalesRefund = array_sum(array_map(fn($item) => $item['quantity'] * $item['price'], $returnItems));
                    @endphp

                    <div class="space-y-4 text-xs font-mono relative z-10">
                        <div class="p-5 bg-zinc-800/80 rounded-2xl border border-zinc-700/60 space-y-2">
                            <div class="text-[11px] font-black uppercase tracking-wider text-emerald-400 mb-2">Total Pengembalian Dana</div>
                            <div class="text-2xl font-black text-emerald-400 font-mono">Rp {{ number_format($totalSalesRefund, 0, ',', '.') }}</div>
                            <div class="text-[10px] text-zinc-400">Total nilai {{ count($returnItems) }} jenis barang yang dikembalikan ke customer.</div>
                        </div>

                        <div class="p-5 bg-zinc-800/50 rounded-2xl border border-zinc-700/40 space-y-2">
                            <div class="text-[11px] font-black uppercase tracking-wider text-blue-400 mb-2">Simulasi Entri Jurnal</div>
                            <div class="font-mono text-zinc-200 leading-relaxed py-0.5">DEBIT 401.02 (Retur Penjualan): <span class="font-bold text-white">Rp {{ number_format($totalSalesRefund, 0, ',', '.') }}</span></div>
                            <div class="font-mono text-zinc-400 leading-relaxed py-0.5">KREDIT {{ $sales_refund_destination }} (Kas/Bank): <span class="font-bold text-zinc-300">Rp {{ number_format($totalSalesRefund, 0, ',', '.') }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- 2. TAB: PENUKARAN BARANG (ITEM EXCHANGE - MULTI ITEM) -->
    @if ($activeTab === 'item_exchange')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start animate-in slide-in-from-bottom-4 duration-500">
            <!-- Form Column (7 Cols) -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm space-y-6">
                    <div>
                        <flux:heading size="lg" class="font-black uppercase tracking-tight">Formulir Penukaran Barang (Exchange)</flux:heading>
                        <flux:subheading class="text-zinc-500">Pilih 1 atau lebih barang lama yang dikembalikan, dan 1 atau lebih barang pengganti baru.</flux:subheading>
                    </div>

                    <!-- KARTU DATA PELANGGAN (TERKUNCI / READ ONLY) -->
                    <div class="p-5 bg-gradient-to-r from-blue-50/80 to-indigo-50/80 dark:from-zinc-800/80 dark:to-zinc-800/50 border border-blue-200/80 dark:border-zinc-700 rounded-2xl space-y-3 shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between relative z-10">
                            <div class="text-[10px] font-black uppercase text-blue-700 dark:text-blue-300 tracking-wider flex items-center gap-2">
                                <flux:icon name="user" class="w-4 h-4 text-blue-600 dark:text-blue-400" />
                                Data Pelanggan (Terkunci dari Transaksi)
                            </div>
                            @if ($selectedCustomer)
                                <span class="px-2.5 py-1 text-[10px] font-black uppercase rounded-full {{ strtolower($selectedCustomer->customer_type) === 'reseller' ? 'bg-purple-600 text-white shadow-sm' : 'bg-blue-600 text-white shadow-sm' }}">
                                    Pelanggan {{ strtoupper($selectedCustomer->customer_type ?? 'Umum') }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase rounded-full bg-zinc-200 dark:bg-zinc-700 text-zinc-600 dark:text-zinc-300">
                                    Umum / Retail
                                </span>
                            @endif
                        </div>

                        @if ($selectedCustomer)
                            <div class="flex items-center justify-between p-3.5 bg-white/90 dark:bg-zinc-900/90 rounded-xl border border-blue-100 dark:border-zinc-700 shadow-sm relative z-10">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl {{ strtolower($selectedCustomer->customer_type) === 'reseller' ? 'bg-purple-600' : 'bg-blue-600' }} text-white flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                                        {{ strtoupper(substr($selectedCustomer->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-black text-sm text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                                            {{ $selectedCustomer->name }}
                                            @if (strtolower($selectedCustomer->customer_type) === 'reseller')
                                                <span class="text-[9px] font-extrabold px-2 py-0.5 bg-purple-100 text-purple-700 dark:bg-purple-950 dark:text-purple-300 rounded-md border border-purple-200">Harga Reseller Aktif</span>
                                            @else
                                                <span class="text-[9px] font-extrabold px-2 py-0.5 bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300 rounded-md border border-blue-200">Harga Retail / Umum Aktif</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">
                                            {{ $selectedCustomer->phone ? 'HP: '.$selectedCustomer->phone : 'Tanpa No HP' }} • {{ $selectedCustomer->address ? 'Alamat: '.$selectedCustomer->address : 'Alamat N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="p-3 bg-white/70 dark:bg-zinc-900/70 rounded-xl text-xs text-zinc-500 font-medium">
                                Cari Nomor Transaksi / Nota di bawah ini untuk memuat data pelanggan.
                            </div>
                        @endif
                    </div>

                    <!-- STEP 1: CARI NOTA UNTUK BARANG LAMA -->
                    <div class="p-5 bg-blue-50/50 dark:bg-blue-950/20 border border-blue-200 dark:border-blue-900/40 rounded-2xl space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-[10px] font-black uppercase text-blue-600 dark:text-blue-400 tracking-widest flex items-center gap-2">
                                    <span class="w-5 h-5 rounded-full bg-blue-600 text-white flex items-center justify-center text-[10px]">1</span>
                                    Cari Nomor Transaksi Nota Barang Lama
                                </div>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Ketik No. Invoice atau Nama Customer untuk memilih barang lama yang pernah dibeli.</p>
                            </div>
                            @if ($manualProductMode)
                                <button type="button" wire:click="toggleManualMode" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline">
                                    &larr; Cari Nota Transaksi
                                </button>
                            @else
                                <button type="button" wire:click="toggleManualMode" class="text-xs font-bold text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300 underline">
                                    Input Manual Tanpa Nota
                                </button>
                            @endif
                        </div>

                        @if (!$manualProductMode && !$selectedSaleTransaction)
                            <div class="relative">
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <flux:icon name="magnifying-glass" class="w-5 h-5 text-blue-500" />
                                    </div>
                                    <input
                                        wire:model.live.debounce.300ms="searchSaleInvoice"
                                        type="text"
                                        placeholder="Ketik No. Invoice (contoh: TRX/2026...) / Nama Customer..."
                                        class="w-full pl-12 pr-4 py-3 bg-white dark:bg-zinc-950 border border-blue-200 dark:border-zinc-800 rounded-xl shadow-inner focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm font-medium"
                                    >
                                </div>

                                @if (!empty($searchSaleResults))
                                    <div class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-zinc-900 border border-blue-200 dark:border-zinc-800 rounded-2xl shadow-2xl overflow-hidden animate-in slide-in-from-top-2">
                                        @foreach ($searchSaleResults as $st)
                                            <button type="button" wire:click="selectSaleTransaction({{ $st->id }})" class="w-full text-left px-5 py-3.5 hover:bg-blue-50 dark:hover:bg-blue-900/20 flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 last:border-0 group/item">
                                                <div>
                                                    <div class="flex items-center gap-3">
                                                        <span class="font-mono font-black text-sm text-blue-600 dark:text-blue-400">{{ $st->invoice_code }}</span>
                                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 uppercase">{{ $st->payment_method }}</span>
                                                    </div>
                                                    <div class="text-xs text-zinc-500 mt-1">
                                                        Customer: <span class="font-bold text-zinc-800 dark:text-zinc-200">{{ $st->customer->name ?? 'Umum / Retail' }}</span> • Tanggal: {{ \Carbon\Carbon::parse($st->created_at)->format('d M Y H:i') }}
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="font-mono font-black text-sm text-emerald-600 dark:text-emerald-400">Rp {{ number_format($st->final_amount, 0, ',', '.') }}</div>
                                                    <div class="text-[10px] text-zinc-400 font-bold uppercase">{{ $st->items->count() }} Jenis Barang &rarr;</div>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- STEP 2: PILIH BARANG LAMA DARI NOTA (MULTI ITEM) -->
                    @if ($selectedSaleTransaction)
                        <div class="bg-red-50/60 dark:bg-red-950/20 p-5 rounded-2xl border border-red-200 dark:border-red-900/40 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-red-200/60 pb-3">
                                <div>
                                    <div class="text-[10px] font-black uppercase text-red-600 dark:text-red-400 tracking-widest flex items-center gap-1.5">
                                        <span class="w-4 h-4 rounded-full bg-red-600 text-white flex items-center justify-center text-[9px]">2</span>
                                        Pilih Barang Lama yang Dikembalikan Customer (Bisa Pilih > 1)
                                    </div>
                                </div>
                                <button type="button" wire:click="resetSaleTransaction" class="px-3 py-1 text-xs font-bold text-red-600 hover:text-red-700 bg-white border border-red-200 rounded-xl">
                                    Ganti Nota
                                </button>
                            </div>

                            <div class="grid grid-cols-1 gap-2">
                                @foreach ($selectedSaleTransaction->items as $item)
                                    @php
                                        $isOldSelected = false;
                                        foreach ($oldItems as $oi) {
                                            if (($oi['sale_item_id'] ?? null) === $item->id) {
                                                $isOldSelected = true;
                                                break;
                                            }
                                        }
                                        $alreadyReturned = $returnedQtyMap[$item->product_id] ?? 0;
                                        $remainingQty = max(0, (int)$item->quantity - (int)$alreadyReturned);
                                        $isFullyReturned = ($remainingQty <= 0);
                                    @endphp
                                    <button type="button"
                                        @if($isFullyReturned) disabled @else wire:click="toggleOldItemFromSale({{ $item->id }})" @endif
                                        class="w-full text-left p-3.5 rounded-xl border transition-all flex items-center justify-between {{ $isFullyReturned ? 'bg-zinc-100 opacity-60 cursor-not-allowed' : ($isOldSelected ? 'bg-red-600 text-white border-red-600 shadow-md' : 'bg-white dark:bg-zinc-900 border-zinc-200 dark:border-zinc-800 hover:border-red-400') }}">
                                        <div class="flex items-center gap-3">
                                            <div class="w-7 h-7 rounded-lg flex items-center justify-center font-black text-xs {{ $isOldSelected ? 'bg-white/20 text-white' : 'bg-red-50 text-red-600' }}">
                                                <flux:icon name="{{ $isOldSelected ? 'check' : 'arrow-path' }}" class="w-4 h-4" />
                                            </div>
                                            <div>
                                                <div class="font-black text-sm uppercase {{ $isOldSelected ? 'text-white' : 'text-zinc-900 dark:text-zinc-100' }}">{{ $item->item_name }}</div>
                                                <div class="text-xs {{ $isOldSelected ? 'text-red-100' : 'text-zinc-500' }}">
                                                    Harga Nota: Rp {{ number_format($item->price, 0) }} • Sisa: <span class="font-bold">{{ $remainingQty }} Pcs</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            @if ($isOldSelected)
                                                <span class="px-2.5 py-1 bg-white text-red-600 font-black text-[10px] uppercase rounded-lg shadow-sm">&check; Terpilih</span>
                                            @else
                                                <span class="px-2.5 py-1 bg-red-50 text-red-600 font-bold text-[10px] uppercase rounded-lg border border-red-200">+ Kembalikan</span>
                                            @endif
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- DAFTAR BARANG LAMA YANG DIKEMBALIKAN (MULTI-ITEM) -->
                    @if (!empty($oldItems))
                        <div class="space-y-3 p-4 bg-red-50/40 dark:bg-red-950/20 rounded-2xl border border-red-200 dark:border-red-900/40">
                            <div class="text-xs font-black uppercase text-red-700 dark:text-red-300 tracking-wider">
                                Daftar Barang Lama yang Dikembalikan ({{ count($oldItems) }} Barang)
                            </div>
                            <div class="space-y-2">
                                @foreach ($oldItems as $idx => $oi)
                                    <div class="p-3 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 flex items-center justify-between gap-3">
                                        <div class="flex-1">
                                            <div class="font-black text-xs uppercase text-zinc-900 dark:text-zinc-100">{{ $oi['item_name'] }}</div>
                                            <div class="text-[11px] text-zinc-500">Harga Satuan: Rp {{ number_format($oi['price'], 0) }}</div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <input
                                                type="number" min="1" max="{{ $oi['max_qty'] ?? 9999 }}"
                                                value="{{ $oi['quantity'] }}"
                                                wire:change="updateOldItemQty({{ $idx }}, $event.target.value)"
                                                class="w-16 px-2 py-1 bg-zinc-50 dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-lg text-center font-bold text-xs"
                                            >
                                            <div class="font-mono font-black text-xs text-red-600 shrink-0">
                                                Rp {{ number_format($oi['quantity'] * $oi['price'], 0) }}
                                            </div>
                                            <button type="button" wire:click="removeOldItem({{ $idx }})" class="text-red-500 hover:text-red-700">
                                                <flux:icon name="trash" class="w-4 h-4" />
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- STEP 3: PILIH BARANG PENGGANTI BARU (MULTI ITEM) -->
                    <div class="space-y-4 pt-4 border-t border-zinc-200 dark:border-zinc-800">
                        <div class="text-[10px] font-black uppercase text-emerald-600 dark:text-emerald-400 tracking-widest flex items-center gap-1.5">
                            <span class="w-4 h-4 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[9px]">3</span>
                            Pilih Barang Pengganti Baru (Bisa Pilih > 1)
                        </div>

                        <!-- Search New Product -->
                        <div class="relative">
                            <input
                                wire:model.live.debounce.300ms="searchNewProduct"
                                type="text"
                                placeholder="Cari barang pengganti baru (nama / SKU)..."
                                class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 rounded-xl text-sm font-medium focus:ring-2 focus:ring-emerald-500"
                            >
                            @if (!empty($searchNewResults))
                                <div class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl shadow-2xl overflow-hidden animate-in slide-in-from-top-2">
                                    @foreach ($searchNewResults as $p)
                                        @php
                                            $activePPrice = $this->getProductPriceForCustomer($p);
                                        @endphp
                                        <button type="button" wire:click="addNewProduct({{ $p->id }})" class="w-full text-left px-4 py-3 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 last:border-0">
                                            <div>
                                                <div class="font-black text-sm text-zinc-900 dark:text-zinc-100">{{ $p->name }}</div>
                                                <div class="text-xs text-zinc-500">Stok: <span class="font-bold text-zinc-700">{{ $p->stock_current }} Pcs</span> • Harga Jual: <span class="font-bold text-emerald-600">Rp {{ number_format($activePPrice, 0) }}</span></div>
                                            </div>
                                            <span class="text-xs font-bold text-emerald-600 underline">+ Pilih Barang Ini</span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- DAFTAR BARANG PENGGANTI BARU TERPILIH (MULTI-ITEM) -->
                        @if (!empty($newItems))
                            <div class="space-y-3 p-4 bg-emerald-50/40 dark:bg-emerald-950/20 rounded-2xl border border-emerald-200 dark:border-emerald-900/40">
                                <div class="text-xs font-black uppercase text-emerald-700 dark:text-emerald-300 tracking-wider">
                                    Daftar Barang Pengganti Baru ({{ count($newItems) }} Barang)
                                </div>
                                <div class="space-y-2">
                                    @foreach ($newItems as $idx => $ni)
                                        <div class="p-3 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 flex items-center justify-between gap-3">
                                            <div class="flex-1">
                                                <div class="font-black text-xs uppercase text-zinc-900 dark:text-zinc-100">{{ $ni['item_name'] }}</div>
                                                <div class="text-[11px] text-zinc-500">Harga Satuan: <span class="font-bold text-emerald-600">Rp {{ number_format($ni['price'], 0) }}</span></div>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <input
                                                    type="number" min="1" max="{{ $ni['stock_current'] ?? 9999 }}"
                                                    value="{{ $ni['quantity'] }}"
                                                    wire:change="updateNewItemQty({{ $idx }}, $event.target.value)"
                                                    class="w-16 px-2 py-1 bg-zinc-50 dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-lg text-center font-bold text-xs"
                                                >
                                                <div class="font-mono font-black text-xs text-emerald-600 shrink-0">
                                                    Rp {{ number_format($ni['quantity'] * $ni['price'], 0) }}
                                                </div>
                                                <button type="button" wire:click="removeNewItem({{ $idx }})" class="text-red-500 hover:text-red-700">
                                                    <flux:icon name="trash" class="w-4 h-4" />
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Method & Notes -->
                        @if (!empty($oldItems) && !empty($newItems))
                            <div class="space-y-4 pt-4 border-t border-zinc-200 dark:border-zinc-800">
                                <flux:select wire:model="exchange_payment_method" label="Metode Transaksi Selisih Penukaran">
                                    <flux:select.option value="CASH">CASH / Tunai Kasir</flux:select.option>
                                    <flux:select.option value="TRANSFER">TRANSFER / BCA</flux:select.option>
                                </flux:select>

                                <flux:input wire:model="exchange_notes" label="Catatan Penukaran Barang" placeholder="Contoh: Tukar tambah ukuran / tipe barang" />

                                <div class="pt-4 flex justify-end">
                                    <flux:button wire:click="saveItemExchange" variant="primary" icon="arrows-right-left" class="px-8 py-3.5 font-black uppercase text-xs">
                                        Proses Penukaran ({{ count($oldItems) }} Lama &rarr; {{ count($newItems) }} Baru)
                                    </flux:button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Preview Journal & Exchange Summary (5 Cols) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-zinc-900 dark:bg-black p-7 rounded-[2rem] border border-zinc-800 text-white shadow-2xl relative overflow-hidden">
                    <div class="relative z-10 flex items-center justify-between border-b border-zinc-800 pb-4 mb-4">
                        <h3 class="text-xs font-black uppercase tracking-widest text-zinc-200">Kalkulasi & Jurnal Penukaran</h3>
                        <span class="px-2.5 py-1 bg-indigo-500/20 text-indigo-400 font-mono text-[10px] font-bold uppercase rounded-lg border border-indigo-500/30">
                            Multi-Item
                        </span>
                    </div>

                    @php
                        $totOldVal = array_sum(array_map(fn($item) => $item['quantity'] * $item['price'], $oldItems));
                        $totNewVal = array_sum(array_map(fn($item) => $item['quantity'] * $item['price'], $newItems));
                        $netDiff = $totNewVal - $totOldVal;
                    @endphp

                    <div class="space-y-4 text-xs font-mono relative z-10">
                        <div class="p-4 bg-zinc-800/80 rounded-2xl border border-zinc-700/60 space-y-2">
                            <div class="flex justify-between items-center text-zinc-300">
                                <span>Total Barang Lama:</span>
                                <span class="font-bold text-red-400">Rp {{ number_format($totOldVal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-zinc-300">
                                <span>Total Barang Baru:</span>
                                <span class="font-bold text-emerald-400">Rp {{ number_format($totNewVal, 0, ',', '.') }}</span>
                            </div>
                            <div class="pt-2 border-t border-zinc-700/80 flex justify-between items-center">
                                <span class="font-bold text-white">Selisih Kas:</span>
                                @if ($netDiff > 0)
                                    <span class="font-black text-emerald-400 text-sm">Customer Bayar +Rp {{ number_format($netDiff, 0, ',', '.') }}</span>
                                @elseif ($netDiff < 0)
                                    <span class="font-black text-amber-400 text-sm">Refund Customer -Rp {{ number_format(abs($netDiff), 0, ',', '.') }}</span>
                                @else
                                    <span class="font-black text-zinc-300 text-sm">Tukar Impas (Rp 0)</span>
                                @endif
                            </div>
                        </div>

                        <div class="p-5 bg-zinc-800/50 rounded-2xl border border-zinc-700/40 space-y-2">
                            <div class="text-[11px] font-black uppercase tracking-wider text-indigo-400 mb-2">Simulasi Jurnal 4-Langkah Penukaran</div>

                            <div class="text-[10px] uppercase font-black text-red-400 mb-0.5">1. Penerimaan Barang Lama</div>
                            <div class="text-zinc-200 leading-relaxed">DR 401.02 (Retur Penjualan): <span class="font-bold text-white">Rp {{ number_format($totOldVal, 0, ',', '.') }}</span></div>

                            <div class="text-[10px] uppercase font-black text-emerald-400 mt-2 mb-0.5">2. Penjualan Barang Baru</div>
                            <div class="text-zinc-400 leading-relaxed">CR 401.01 (Pendapatan Toko): <span class="font-bold text-zinc-300">Rp {{ number_format($totNewVal, 0, ',', '.') }}</span></div>

                            <div class="text-[10px] uppercase font-black text-blue-400 mt-2 mb-0.5">3. Selisih Kas/Bank</div>
                            @if ($netDiff > 0)
                                <div class="text-emerald-400 leading-relaxed">DR Kas/Bank (Penerimaan Selisih): <span class="font-bold">Rp {{ number_format($netDiff, 0, ',', '.') }}</span></div>
                            @elseif ($netDiff < 0)
                                <div class="text-amber-400 leading-relaxed">CR Kas/Bank (Pengembalian Selisih): <span class="font-bold">Rp {{ number_format(abs($netDiff), 0, ',', '.') }}</span></div>
                            @else
                                <div class="text-zinc-400 leading-relaxed">Selisih Kas: Rp 0</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- 3. TAB: RETUR PEMBELIAN SUPPLIER (PURCHASE RETURN) -->
    @if ($activeTab === 'purchase_return')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start animate-in slide-in-from-bottom-4 duration-500">
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm space-y-6">
                    <div>
                        <flux:heading size="lg" class="font-black uppercase tracking-tight">Formulir Retur Pembelian ke Supplier</flux:heading>
                        <flux:subheading class="text-zinc-500">Pengembalian barang ke supplier (stok berkurang & kas/utang disesuaikan).</flux:subheading>
                    </div>

                    <!-- Search Product -->
                    <div class="relative">
                        <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] mb-2">Cari Barang yang Diretur ke Supplier</label>
                        <input
                            wire:model.live.debounce.300ms="searchProduct"
                            type="text"
                            placeholder="Cari nama barang / SKU..."
                            class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 rounded-2xl text-sm font-medium"
                        >
                        @if (!empty($searchResults))
                            <div class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl shadow-xl overflow-hidden">
                                @foreach ($searchResults as $p)
                                    <button type="button" wire:click="selectProduct({{ $p->id }})" class="w-full text-left px-4 py-3 hover:bg-blue-50 dark:hover:bg-blue-900/20 flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 last:border-0">
                                        <div>
                                            <div class="font-bold text-sm text-zinc-900 dark:text-zinc-100">{{ $p->name }}</div>
                                            <div class="text-xs text-zinc-500">Stok: {{ $p->stock_current }} Pcs</div>
                                        </div>
                                        <span class="text-xs font-bold text-blue-600 underline">Pilih &rarr;</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if ($selectedProduct)
                        <div class="p-4 bg-amber-50 dark:bg-amber-950/40 rounded-2xl border border-amber-200 dark:border-amber-800">
                            <div class="font-black text-sm text-amber-900 dark:text-amber-200 uppercase">{{ $selectedProduct->name }}</div>
                            <div class="text-xs text-amber-700 dark:text-amber-300">Stok Tersedia: {{ $selectedProduct->stock_current }} Pcs</div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <flux:input wire:model.live="purchase_quantity" type="number" min="1" max="{{ $selectedProduct->stock_current }}" label="Jumlah Retur" class="font-bold" />
                            <flux:input wire:model="purchase_return_price" type="number" min="0" label="Harga Retur Satuan (Rp)" prefix="Rp" class="font-mono font-bold" />
                        </div>

                        <div class="p-4 bg-zinc-50 dark:bg-zinc-950 rounded-2xl border border-zinc-200 dark:border-zinc-800 space-y-3">
                            <flux:checkbox wire:model.live="purchase_is_debt_reduction" label="Potong Hutang Usaha ke Supplier (Tanpa Penerimaan Kas/Bank)" />

                            @if (!$purchase_is_debt_reduction)
                                <flux:select wire:model="purchase_refund_destination" label="Akun Penerimaan Pengembalian Kas/Bank">
                                    @foreach ($accounts as $acc)
                                        <flux:select.option value="{{ $acc->code }}">{{ $acc->code }} - {{ $acc->name }}</flux:select.option>
                                    @endforeach
                                </flux:select>
                            @endif
                        </div>

                        <flux:input wire:model="purchase_notes" label="Alasan Retur Supplier" placeholder="Contoh: Barang cacat dari pabrik" />

                        <div class="pt-4 border-t flex justify-end">
                            <flux:button wire:click="savePurchaseReturn" variant="primary" icon="check-badge" class="px-8 py-3 font-black uppercase text-xs">
                                Proses Retur Supplier
                            </flux:button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Preview Journal (5 Cols) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-zinc-900 dark:bg-black p-7 rounded-[2rem] border border-zinc-800 text-white shadow-2xl relative overflow-hidden">
                    <div class="relative z-10 flex items-center justify-between border-b border-zinc-800 pb-4 mb-4">
                        <h3 class="text-xs font-black uppercase tracking-widest text-zinc-200">Simulasi Jurnal Retur Supplier</h3>
                    </div>
                    @php $pTot = ($purchase_quantity ?? 1) * ($purchase_return_price ?? 0); @endphp
                    <div class="space-y-4 text-xs font-mono">
                        <div class="p-5 bg-zinc-800/80 rounded-2xl border border-zinc-700/60 space-y-2">
                            <div class="text-[11px] font-black uppercase tracking-wider text-amber-400 mb-2">Pengurangan Utang / Penerimaan Kas</div>
                            <div class="text-zinc-200 leading-relaxed py-0.5">DEBIT {{ $purchase_is_debt_reduction ? '201.04 (HUTANG SUPPLIER)' : $purchase_refund_destination . ' (KAS/BANK)' }}: <span class="font-bold text-white">Rp {{ number_format($pTot, 0, ',', '.') }}</span></div>
                            <div class="text-zinc-400 leading-relaxed py-0.5">KREDIT 103.01 (PERSEDIAAN BARANG): <span class="font-bold text-zinc-300">Rp {{ number_format($pTot, 0, ',', '.') }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- 4. TAB: KLAIM GARANSI SUPPLIER (WARRANTY CLAIM) -->
    @if ($activeTab === 'warranty_claim')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start animate-in slide-in-from-bottom-4 duration-500">
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm space-y-6">
                    <div>
                        <flux:heading size="lg" class="font-black uppercase tracking-tight">Formulir Barang Garansi & Klaim Supplier</flux:heading>
                        <flux:subheading class="text-zinc-500">Pengelolaan alur garansi supplier (Claim Filed &rarr; Replaced / Rejected).</flux:subheading>
                    </div>

                    <!-- Stage Selector -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <button type="button" wire:click="$set('warranty_stage', 'CLAIM_FILED')"
                            class="p-3 rounded-xl border text-center transition {{ $warranty_stage === 'CLAIM_FILED' ? 'bg-purple-50 border-purple-500 text-purple-700 font-bold' : 'bg-zinc-50' }}">
                            1. Ajukan Klaim
                        </button>
                        <button type="button" wire:click="$set('warranty_stage', 'REPLACED')"
                            class="p-3 rounded-xl border text-center transition {{ $warranty_stage === 'REPLACED' ? 'bg-emerald-50 border-emerald-500 text-emerald-700 font-bold' : 'bg-zinc-50' }}">
                            2. Supplier Ganti Barang
                        </button>
                        <button type="button" wire:click="$set('warranty_stage', 'REJECTED')"
                            class="p-3 rounded-xl border text-center transition {{ $warranty_stage === 'REJECTED' ? 'bg-red-50 border-red-500 text-red-700 font-bold' : 'bg-zinc-50' }}">
                            3. Klaim Ditolak
                        </button>
                    </div>

                    <!-- Search Product -->
                    <div class="relative">
                        <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] mb-2">Pilih Barang Garansi</label>
                        <input
                            wire:model.live.debounce.300ms="searchProduct"
                            type="text"
                            placeholder="Cari nama barang..."
                            class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 rounded-2xl text-sm font-medium"
                        >
                        @if (!empty($searchResults))
                            <div class="absolute z-50 left-0 right-0 mt-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl shadow-xl overflow-hidden">
                                @foreach ($searchResults as $p)
                                    <button type="button" wire:click="selectProduct({{ $p->id }})" class="w-full text-left px-4 py-3 hover:bg-purple-50 flex items-center justify-between border-b last:border-0">
                                        <div class="font-bold text-sm text-zinc-900 dark:text-zinc-100">{{ $p->name }}</div>
                                        <span class="text-xs font-bold text-purple-600 underline">Pilih &rarr;</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if ($selectedProduct)
                        <div class="p-4 bg-purple-50 dark:bg-purple-950/40 rounded-2xl border border-purple-200 dark:border-purple-800">
                            <div class="font-bold text-sm text-purple-900 dark:text-purple-200 uppercase">{{ $selectedProduct->name }}</div>
                        </div>

                        <flux:input wire:model.live="warranty_quantity" type="number" min="1" label="Jumlah Qty Garansi" />
                        <flux:input wire:model="warranty_notes" label="Catatan Klaim Garansi" placeholder="Contoh: Lampu mati total setelah 1 minggu pemakaian" />

                        <div class="pt-4 border-t flex justify-end">
                            <flux:button wire:click="saveWarrantyClaim" variant="primary" icon="shield-check" class="px-8 py-3 font-black uppercase text-xs">
                                Simpan Transaksi Garansi
                            </flux:button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Preview Journal -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-zinc-900 dark:bg-black p-7 rounded-[2rem] border border-zinc-800 text-white shadow-2xl relative overflow-hidden">
                    <div class="relative z-10 flex items-center justify-between border-b border-zinc-800 pb-4 mb-4">
                        <h3 class="text-xs font-black uppercase tracking-widest text-zinc-200">Status & Jurnal Garansi</h3>
                    </div>
                    <div class="space-y-4 text-xs font-mono">
                        <div class="p-5 bg-zinc-800/80 rounded-2xl border border-zinc-700/60 space-y-2">
                            <div class="text-[11px] font-black uppercase tracking-wider text-purple-400 mb-1">Tahap Aktif</div>
                            <div class="text-sm font-bold text-white uppercase">{{ $warranty_stage }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- 5. TAB: RIWAYAT & DETAIL JURNAL -->
    @if ($activeTab === 'history')
        <div class="space-y-6 animate-in slide-in-from-bottom-4 duration-500">
            <!-- Filter Section -->
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 items-end">
                    <flux:input wire:model.live.debounce.300ms="searchHistory" icon="magnifying-glass" label="Pencarian" placeholder="No. Invoice / Catatan / Pelanggan..." />

                    <flux:select wire:model.live="filterHistoryType" label="Tipe Transaksi">
                        <flux:select.option value="ALL">Semua Tipe Retur & Penukaran</flux:select.option>
                        <flux:select.option value="SALES_RETURN">Retur Penjualan Customer</flux:select.option>
                        <flux:select.option value="ITEM_EXCHANGE">Penukaran Barang (Exchange)</flux:select.option>
                        <flux:select.option value="PURCHASE_RETURN">Retur Pembelian Supplier</flux:select.option>
                        <flux:select.option value="WARRANTY_CLAIM">Klaim Garansi Supplier</flux:select.option>
                    </flux:select>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                            <tr>
                                <th class="px-6 py-5">No. Bukti & Waktu</th>
                                <th class="px-6 py-5">Pelanggan</th>
                                <th class="px-6 py-5 text-center">Tipe Transaksi</th>
                                <th class="px-6 py-5">Detail Barang</th>
                                <th class="px-6 py-5 text-right">Nominal</th>
                                <th class="px-6 py-5">Petugas</th>
                                <th class="px-6 py-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @forelse ($history as $item)
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors group">
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="font-mono font-black text-xs text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 uppercase tracking-tight">
                                            {{ $item->invoice_code }}
                                        </div>
                                        <div class="text-[10px] text-zinc-400 mt-0.5">
                                            {{ $item->created_at->translatedFormat('d M Y H:i') }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-5 whitespace-nowrap text-xs">
                                        <div class="font-bold text-zinc-800 dark:text-zinc-200">{{ $item->customer->name ?? 'Umum / Retail' }}</div>
                                        @if ($item->customer && strtolower($item->customer->customer_type) === 'reseller')
                                            <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded bg-purple-100 text-purple-700 dark:bg-purple-950 dark:text-purple-300">Reseller</span>
                                        @elseif($item->customer)
                                            <span class="text-[9px] font-bold uppercase text-zinc-500">Umum</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5 text-center whitespace-nowrap">
                                        @php
                                            $badgeClasses = match($item->type) {
                                                'SALES_RETURN' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-400',
                                                'ITEM_EXCHANGE' => 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/40 dark:text-indigo-400',
                                                'PURCHASE_RETURN' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-400',
                                                'WARRANTY_CLAIM' => 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-950/40 dark:text-purple-400',
                                                default => 'bg-zinc-50 text-zinc-700 border-zinc-200',
                                            };
                                            $label = str_replace('_', ' ', $item->type);
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $badgeClasses }}">
                                            {{ $label }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5 max-w-xs">
                                        @foreach($item->items as $it)
                                            <div class="text-xs font-bold text-zinc-800 dark:text-zinc-200 truncate">{{ $it->item_name }} ({{ $it->quantity }}x)</div>
                                        @endforeach
                                        <div class="text-[10px] text-zinc-400 mt-0.5 truncate">
                                            {{ trim(preg_replace('/\[(Condition|HPP|Mode|Target|OldPrice|OldHPP|NewPrice|NewHPP|Stage):[^\]]+\]/', '', $item->notes)) }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-5 text-right whitespace-nowrap font-mono font-black text-sm text-zinc-900 dark:text-zinc-100">
                                        Rp {{ number_format($item->final_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-5 whitespace-nowrap text-xs text-zinc-500">
                                        {{ $item->cashier->name ?? 'Sistem' }}
                                    </td>

                                    <td class="px-6 py-5 text-right whitespace-nowrap space-x-2">
                                        <a href="{{ route('print.store-return', str_replace('/', '-', $item->invoice_code)) }}" target="_blank"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-400 hover:bg-blue-100 rounded-xl font-bold text-xs border border-blue-200 dark:border-blue-800 transition-all">
                                            <flux:icon name="printer" class="w-3.5 h-3.5" />
                                            Struk
                                        </a>
                                        <flux:button wire:click="viewDetail({{ $item->id }})" size="xs" variant="ghost" icon="eye" class="font-bold">
                                            Detail Jurnal
                                        </flux:button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-12 text-center text-zinc-400">Belum ada riwayat transaksi retur atau penukaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($history->hasPages())
                    <div class="p-4 border-t border-zinc-100 dark:border-zinc-800">
                        {{ $history->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- MODAL DETAIL JURNAL TRANSAKSI -->
    <flux:modal wire:model.live="showDetailModal" class="max-w-2xl">
        @if ($selectedTransaction)
            <div class="space-y-6">
                <div class="flex items-start justify-between border-b border-zinc-100 dark:border-zinc-800 pb-4">
                    <div>
                        <flux:heading size="lg" class="font-black uppercase tracking-tight">Rincian Jurnal {{ str_replace('_', ' ', $selectedTransaction->type) }}</flux:heading>
                        <flux:subheading class="font-mono text-xs text-blue-600 dark:text-blue-400 font-bold">
                            {{ $selectedTransaction->invoice_code }}
                        </flux:subheading>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 p-4 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl text-xs">
                    <div>
                        <div class="text-[10px] font-black uppercase text-zinc-400">Tanggal Transaksi</div>
                        <div class="font-bold mt-0.5">{{ $selectedTransaction->created_at->translatedFormat('d F Y H:i') }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] font-black uppercase text-zinc-400">Pelanggan</div>
                        <div class="font-bold mt-0.5 text-blue-600 dark:text-blue-400">{{ $selectedTransaction->customer->name ?? 'Umum / Retail' }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] font-black uppercase text-zinc-400">Petugas Kasir</div>
                        <div class="font-bold mt-0.5">{{ $selectedTransaction->cashier->name ?? 'Sistem' }}</div>
                    </div>
                </div>

                <!-- Items list -->
                <div class="space-y-2">
                    <div class="text-xs font-black uppercase text-zinc-400 tracking-wider">Item Transaksi:</div>
                    <div class="space-y-1.5">
                        @foreach ($selectedTransaction->items as $it)
                            <div class="p-3 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-100 dark:border-zinc-800 flex justify-between items-center text-xs">
                                <div>
                                    <div class="font-bold text-zinc-800 dark:text-zinc-200">{{ $it->item_name }}</div>
                                    <div class="text-[10px] text-zinc-400">Qty: {{ $it->quantity }} x Rp {{ number_format($it->price, 0) }}</div>
                                </div>
                                <div class="font-mono font-bold text-zinc-900 dark:text-zinc-100">
                                    Rp {{ number_format($it->subtotal, 0) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Journal Entries List -->
                <div class="space-y-2">
                    <div class="text-xs font-black uppercase text-zinc-400 tracking-wider">Jurnal Umum Terbentuk:</div>
                    <div class="border rounded-2xl overflow-hidden divide-y text-xs font-mono">
                        @foreach ($selectedTransaction->journalEntries as $je)
                            <div class="p-3 flex justify-between items-center bg-white dark:bg-zinc-900">
                                <div>
                                    <span class="font-bold text-zinc-700 dark:text-zinc-300">{{ $je->account->code }} - {{ $je->account->name }}</span>
                                    <div class="text-[10px] text-zinc-400">{{ $je->description }}</div>
                                </div>
                                <div class="text-right">
                                    @if ($je->type === 'DEBIT')
                                        <span class="text-emerald-600 font-bold">DR Rp {{ number_format($je->amount, 0) }}</span>
                                    @else
                                        <span class="text-blue-600 font-bold">CR Rp {{ number_format($je->amount, 0) }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </flux:modal>
</div>