<div class="space-y-8 animate-in fade-in duration-500" wire:poll.60s>
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Dashboard Bengkel Onderdil
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Analisis stok onderdil, penjualan sparepart & performa bengkel.
            </flux:subheading>
        </div>
        <div class="flex gap-3 w-full md:w-auto relative z-10">
            <flux:button href="{{ route('store.pos') }}" variant="primary" icon="shopping-cart" class="flex-1 font-bold text-blue-100 bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-500/20">
                Buka Kasir
            </flux:button>
            <flux:button href="{{ route('store.stock-opname') }}" variant="ghost" icon="clipboard-document-check" class="font-bold border border-zinc-200 dark:border-zinc-700">
                Opname Stok
            </flux:button>
        </div>
    </div>

    <!-- Financial Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card: Daily Sales -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 shadow-sm group hover:shadow-md transition-all border-b-4 border-b-blue-500">
            <div class="w-10 h-10 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 mb-4 shadow-inner">
                <flux:icon name="arrow-trending-up" variant="mini" />
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Omzet Hari Ini</p>
            <h3 class="text-2xl font-black font-mono text-zinc-900 dark:text-zinc-100 mt-1">
                Rp {{ number_format($todaySales, 0, ',', '.') }}
            </h3>
            <div class="mt-3 flex items-center gap-1">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase">Live Transaction</span>
            </div>
        </div>

        <!-- Card: Monthly Sales -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 shadow-sm group hover:shadow-md transition-all">
            <div class="w-10 h-10 rounded-2xl bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-zinc-400 mb-4 shadow-inner">
                <flux:icon name="calendar" variant="mini" />
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Total Omzet ({{ date('M') }})</p>
            <h3 class="text-2xl font-black font-mono text-zinc-900 dark:text-zinc-100 mt-1">
                Rp {{ number_format($monthlySales, 0, ',', '.') }}
            </h3>
            <p class="mt-3 text-[10px] text-zinc-500 font-bold uppercase tracking-tighter">Bulan Berjalan</p>
        </div>

        <!-- Card: Gross Profit (Gradient Highlight) -->
        <div class="bg-gradient-to-br from-zinc-900 to-zinc-800 dark:from-zinc-900 dark:to-black p-6 rounded-3xl shadow-xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-20 h-20 bg-primary-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform"></div>
            <div class="w-10 h-10 rounded-2xl bg-white/5 flex items-center justify-center text-primary-400 mb-4 backdrop-blur-md border border-white/10 shadow-inner">
                <flux:icon name="presentation-chart-line" variant="mini" />
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-200">Estimasi Laba Kotor</p>
            <h3 class="text-2xl font-black font-mono text-zinc-100 mt-1">
                Rp {{ number_format($monthlyGrossProfit, 0, ',', '.') }}
            </h3>
            <p class="mt-3 text-[10px] text-zinc-400/60 font-bold uppercase tracking-tighter">Profit Margin Unit</p>
        </div>

        <!-- Card: Inventory Value -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 shadow-sm group hover:shadow-md transition-all">
            <div class="w-10 h-10 rounded-2xl bg-orange-50 dark:bg-orange-900/20 flex items-center justify-center text-orange-600 mb-4 shadow-inner">
                <flux:icon name="archive-box" variant="mini" />
            </div>
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Nilai Stok (HPP)</p>
            <h3 class="text-2xl font-black font-mono text-zinc-900 dark:text-zinc-100 mt-1">
                Rp {{ number_format($inventoryValue, 0, ',', '.') }}
            </h3>
            <p class="mt-3 text-[10px] text-orange-600 font-bold uppercase tracking-tighter">Aset Persediaan</p>
        </div>
    </div>

    <!-- Central Visualization Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Sales Trend Chart -->
        <div class="lg:col-span-8 bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
                <div>
                    <flux:heading size="lg" icon="chart-bar" class="font-black uppercase tracking-tighter">Tren Penjualan Toko</flux:heading>
                    <flux:subheading class="text-xs">Statistik omzet harian 30 hari terakhir.</flux:subheading>
                </div>
                <div class="px-5 py-2.5 bg-blue-50 dark:bg-blue-900/20 rounded-2xl border border-blue-100 dark:border-blue-800/50">
                    <span class="text-[10px] font-black text-blue-600/60 dark:text-blue-400/60 uppercase tracking-widest">Puncak Tertinggi:</span>
                    <span class="ml-2 font-mono font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($salesTrend->max('total'), 0, ',', '.') }}</span>
                </div>
            </div>
            
            <div class="overflow-x-auto no-scrollbar pb-4">
                <div class="flex items-end gap-1.5 h-72 pt-16 min-w-[700px] md:min-w-full">
                    @php $maxVal = $salesTrend->max('total') ?: 100000; @endphp
                    @foreach($salesTrend as $index => $day)
                        <div class="flex-1 flex flex-col items-center gap-2 group h-full">

                            <div class="relative w-full flex items-end h-full focus:outline-none" tabindex="0">

                                <div class="relative w-full bg-zinc-50 dark:bg-zinc-800/50
                                            rounded-t-lg overflow-hidden flex items-end h-full shadow-inner">
                                    <div class="w-full bg-blue-500 group-hover:bg-blue-400
                                                transition-all duration-300 rounded-t-sm"
                                        style="height: {{ ($day->total / $maxVal) * 100 }}%">
                                    </div>
                                </div>

                                <!-- Tooltip -->
                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-3
                                            opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 transition-all duration-300
                                            z-30 transform group-hover:-translate-y-1">
                                    <div class="bg-zinc-900 text-white text-[9px] font-black font-mono
                                                px-3 py-1.5 rounded-lg shadow-2xl whitespace-nowrap
                                                border border-white/10">
                                        Rp {{ number_format($day->total, 0) }}
                                    </div>
                                    <div class="w-2 h-2 bg-zinc-900 rotate-45 mx-auto -mt-1
                                                border-r border-b border-white/10"></div>
                                </div>

                            </div>

                            <!-- SLOT LABEL TETAP -->
                            <div class="h-4 flex items-center justify-center">
                                @if($index % 5 == 0 || $loop->last)
                                    <span class="text-[9px] font-black text-zinc-400 uppercase tracking-tighter">
                                        {{ date('d/m', strtotime($day->date)) }}
                                    </span>
                                @endif
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
            <!-- Indikator Geser di Mobile -->
            <div class="md:hidden mt-2 flex justify-center items-center gap-2 text-zinc-400">
                <flux:icon name="chevron-left" variant="mini" class="w-3 h-3 animate-pulse" />
                <span class="text-[8px] font-black uppercase tracking-widest">Geser untuk melihat riwayat</span>
                <flux:icon name="chevron-right" variant="mini" class="w-3 h-3 animate-pulse" />
            </div>
        </div>

        <!-- Top Products List -->
        <div class="lg:col-span-4 bg-white dark:bg-zinc-900 p-8 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col">
            <flux:heading size="lg" icon="fire" class="font-black uppercase tracking-tighter mb-8 text-zinc-800 dark:text-zinc-200">Top 5 Terlaris</flux:heading>
            
            <div class="space-y-6 flex-1">
                @foreach($topProducts as $idx => $prod)
                    <div class="group">
                        <div class="flex justify-between items-end mb-2">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="text-xs font-black text-zinc-300">#{{ $idx+1 }}</span>
                                <span class="text-xs font-bold text-zinc-700 dark:text-zinc-300 truncate">{{ $prod->item_name }}</span>
                            </div>
                            <span class="font-mono font-black text-xs text-blue-600 dark:text-blue-400">{{ $prod->total_qty }} <span class="text-[9px] font-normal text-zinc-400">Pcs</span></span>
                        </div>
                        <div class="w-full bg-zinc-50 dark:bg-zinc-800 h-2 rounded-full overflow-hidden shadow-inner border border-zinc-100 dark:border-zinc-700">
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-full rounded-full group-hover:from-blue-400 group-hover:to-indigo-400 transition-all" 
                                 style="width: {{ ($prod->total_qty / ($topProducts->first()->total_qty ?: 1)) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 p-4 bg-zinc-50 dark:bg-zinc-800/50 rounded-2xl border border-zinc-100 dark:border-zinc-700">
                <div class="flex gap-3">
                    <flux:icon name="light-bulb" class="w-5 h-5 text-amber-500 shrink-0" variant="solid" />
                    <p class="text-[10px] text-zinc-500 leading-relaxed font-medium">
                        Menu kasir kini mendukung <span class="text-zinc-800 dark:text-zinc-200 font-black uppercase tracking-tighter italic">QRIS statis</span> untuk transaksi non-tunai yang lebih cepat.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Alert & Top Customers -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Low Stock Alerts -->
        <div class="lg:col-span-7 bg-white dark:bg-zinc-900 rounded-[2rem] border border-red-200 dark:border-red-900/30 overflow-hidden shadow-sm flex flex-col">
            <div class="p-6 bg-red-50/50 dark:bg-red-950/10 border-b border-red-100 dark:border-red-900/20 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center shadow-inner">
                        <flux:icon name="exclamation-triangle" variant="mini" />
                    </div>
                    <flux:heading size="md" class="text-red-700 dark:text-red-400 font-black uppercase tracking-tighter">Peringatan Stok Kritis</flux:heading>
                </div>
                <flux:button href="{{ route('store.purchase-order') }}" size="xs" variant="ghost" class="font-black text-red-600 hover:bg-red-100">Restock</flux:button>
            </div>
            <div class="flex-1 overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <tbody class="divide-y divide-red-50 dark:divide-red-900/10">
                        @forelse($lowStockAlerts as $item)
                            <tr class="hover:bg-red-50/30 dark:hover:bg-red-900/5 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-zinc-900 dark:text-zinc-100 text-xs group-hover:text-red-600 transition-colors">{{ $item->name }}</div>
                                    <div class="text-[9px] font-mono text-zinc-400 uppercase tracking-widest mt-0.5">Threshold: {{ $item->stock_min_alert }}</div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="px-3 py-1 bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-400 rounded-full font-mono font-black text-xs shadow-sm ring-1 ring-red-200 dark:ring-red-900/50">
                                        {{ $item->stock_current }} <span class="text-[9px] font-normal opacity-70">Sisa</span>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-6 py-16 text-center text-zinc-400 font-medium">
                                    <flux:icon name="check-circle" class="mx-auto w-12 h-12 mb-4 text-emerald-500/20" variant="solid" />
                                    <p class="text-xs uppercase tracking-widest font-black">Inventaris Aman</p>
                                    <p class="text-[10px] mt-1">Seluruh stok barang toko masih mencukupi hari ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Buyers (Member Engagement) -->
        <div class="lg:col-span-5 bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm flex flex-col">
            <div class="p-6 bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                        <flux:icon name="user-group" variant="mini" />
                    </div>
                    <flux:heading size="md" class="text-zinc-800 dark:text-zinc-200 font-black uppercase tracking-tighter">Top 5 Pembeli ({{ date('M') }})</flux:heading>
                </div>
            </div>
            <div class="flex-1">
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse($topBuyers as $buyer)
                            <tr class="hover:bg-blue-50/30 dark:hover:bg-blue-900/10 transition-colors">
                                <td class="px-6 py-4 flex items-center gap-4">
                                    <div class="w-9 h-9 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-black text-[11px] shadow-md">
                                        {{ substr($buyer->customer->name ?? '?', 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-zinc-900 dark:text-zinc-100 text-xs truncate max-w-[150px]">{{ $buyer->customer->name ?? 'Unknown' }}</div>
                                        <div class="text-[9px] text-zinc-400 font-mono tracking-tighter uppercase">{{ $buyer->customer->phone }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="text-[9px] text-zinc-400 font-black uppercase tracking-widest mb-0.5">Total Belanja</div>
                                    <div class="font-mono font-black text-emerald-600 dark:text-emerald-400 text-xs">
                                        Rp {{ number_format($buyer->total_spent, 0, ',', '.') }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-6 py-16 text-center text-zinc-400">Belum ada transaksi anggota bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Custom Style for Non-invasive Scroll -->
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</div>