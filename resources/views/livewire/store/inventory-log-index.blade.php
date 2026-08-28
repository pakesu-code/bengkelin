<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden print:hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Inventory Audit Trail
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Laporan lengkap pergerakan barang mencakup arus masuk, keluar, dan koreksi stok.
            </flux:subheading>
        </div>
        <div class="relative z-10">
            <flux:button icon="printer" variant="ghost" onclick="window.print()" class="font-bold border border-zinc-200 dark:border-zinc-800">
                Cetak Laporan
            </flux:button>
        </div>
    </div>

    <!-- Filter Section (Hidden on Print) -->
    <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm print:hidden">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 items-end">
            <!-- Date Range -->
            <flux:input wire:model.live="dateStart" type="date" label="Dari Tanggal" />
            <flux:input wire:model.live="dateEnd" type="date" label="Sampai Tanggal" />

            <!-- Search Product -->
            <flux:input wire:model.live.debounce.500ms="searchProduct" icon="magnifying-glass" label="Cari Produk" placeholder="Nama / SKU..." />

            <!-- Filter User -->
            <flux:select wire:model.live="filterUser" label="Oleh Petugas" placeholder="Semua User">
                <option value="">Semua Petugas</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                @endforeach
            </flux:select>

            <!-- Filter Type -->
            <flux:select wire:model.live="filterType" label="Tipe Mutasi">
                <option value="">Semua Mutasi</option>
                <option value="sale">Penjualan (Sale)</option>
                <option value="purchase">Pembelian (Purchase)</option>
                <option value="adjustment">Koreksi (Adjustment)</option>
                <option value="initial">Stok Awal</option>
                <option value="return">Retur</option>
                <option value="damage">Barang Rusak</option>
            </flux:select>
        </div>
    </div>

    <!-- Header Khusus Cetak (Only Visible on Print) -->
    <div class="hidden print:block mb-8 border-b-4 border-zinc-900 pb-8">
        <div class="flex justify-between items-start">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-zinc-900 flex items-center justify-center rounded-2xl text-white font-black text-3xl shadow-xl">K</div>
                <div>
                    <h1 class="text-3xl font-black uppercase tracking-tighter leading-none text-zinc-900">Bengkel Onderdil</h1>
                    <p class="text-[11px] text-zinc-500 uppercase font-black tracking-[0.4em] mt-2 text-zinc-400">Log Mutasi Inventaris Toko</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs font-black uppercase tracking-widest text-zinc-400 mb-1">Periode Laporan</p>
                <p class="text-xl font-black uppercase">{{ \Carbon\Carbon::parse($dateStart)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($dateEnd)->translatedFormat('d M Y') }}</p>
                <p class="text-[9px] text-zinc-400 font-mono mt-2 uppercase tracking-tighter text-zinc-400">Waktu Cetak: {{ now()->translatedFormat('d F Y H:i') }}</p>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm print:border-none print:shadow-none">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b print:bg-zinc-100 print:text-zinc-900">
                    <tr>
                        <th class="px-6 py-5">Waktu / Ref</th>
                        <th class="px-6 py-5">Identitas Produk</th>
                        <th class="px-6 py-5 text-center">Jenis Mutasi</th>
                        <th class="px-6 py-5 text-center">Oleh</th>
                        <th class="px-6 py-5 text-right">Qty (+/-)</th>
                        <th class="px-6 py-5 text-right">Saldo Akhir</th>
                        <th class="px-6 py-5 print:hidden">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 print:divide-zinc-200">
                    @forelse($logs as $log)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors group print:break-inside-avoid">
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="font-bold text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 transition-colors print:text-[10px]">{{ $log->created_at->translatedFormat('d/m/Y') }}</div>
                                <div class="text-[10px] text-zinc-400 font-mono mt-0.5 tracking-tighter">{{ $log->created_at->format('H:i:s') }}</div>
                            </td>
                            <td class="px-6 py-5">
                                @if($log->product)
                                    <div class="font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-tight print:text-[10px]">{{ $log->product->name }}</div>
                                    <div class="text-[10px] text-zinc-400 font-mono mt-0.5 tracking-tighter">{{ $log->product->sku }}</div>
                                @else
                                    <span class="text-red-500 font-bold text-xs">Produk Terhapus</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-center">
                                @php
                                    $badges = [
                                        'sale' => 'bg-red-50 text-red-700 border-red-100 dark:bg-red-900/20 dark:text-red-400 dark:border-red-900/30',
                                        'damage' => 'bg-red-50 text-red-700 border-red-100 dark:bg-red-900/20 dark:text-red-400 dark:border-red-900/30',
                                        'purchase' => 'bg-emerald-50 text-emerald-700 border-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:border-emerald-900/30',
                                        'initial' => 'bg-blue-50 text-blue-700 border-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:border-blue-900/30',
                                        'adjustment' => 'bg-amber-50 text-amber-700 border-amber-100 dark:bg-amber-900/20 dark:text-amber-400 dark:border-amber-900/30',
                                        'return' => 'bg-orange-50 text-orange-700 border-orange-100 dark:bg-orange-900/20 dark:text-orange-400 dark:border-orange-900/30',
                                    ];
                                    $colorClass = $badges[$log->type] ?? 'bg-zinc-50 text-zinc-500 border-zinc-100';
                                @endphp
                                <span class="px-2.5 py-1 text-[9px] font-black rounded-full border uppercase tracking-wider {{ $colorClass }}">
                                    {{ $log->type }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="text-xs font-bold text-zinc-600 dark:text-zinc-400 print:text-[10px]">{{ $log->user->name ?? 'System' }}</div>
                            </td>
                            <td class="px-6 py-5 text-right font-mono font-black text-base {{ $log->qty_change > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                                {{ $log->qty_change > 0 ? '+' : '' }}{{ $log->qty_change }}
                            </td>
                            <td class="px-6 py-5 text-right font-mono font-black text-zinc-900 dark:text-zinc-100 print:text-xs">
                                {{ $log->stock_after }}
                            </td>
                            <td class="px-6 py-5 print:hidden">
                                <div class="text-xs text-zinc-400 max-w-[180px] truncate group-hover:text-zinc-600 transition-colors" title="{{ $log->note }}">
                                    {{ $log->note ?? '-' }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-24 text-center text-zinc-400 font-medium">
                                <flux:icon name="magnifying-glass" class="mx-auto w-12 h-12 mb-3 opacity-20" />
                                Tidak ada data log mutasi yang sesuai dengan kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination (Hidden on Print) -->
    <div class="mt-4 print:hidden">
        {{ $logs->links() }}
    </div>

    <!-- Footer Laporan (Only Visible on Print) -->
    <div class="hidden print:block mt-16">
        <div class="grid grid-cols-2 gap-20">
            <div class="space-y-20">
                <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Petugas Gudang / Admin,</p>
                <div class="pt-4 border-t border-zinc-900 w-full text-center font-black text-sm uppercase tracking-tight">{{ auth()->user()->name }}</div>
            </div>
            <div class="space-y-20">
                <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 text-right">Otorisasi Manajemen,</p>
                <div class="pt-4 border-t border-zinc-900 w-full text-center font-black text-sm uppercase tracking-tight">( ......................................... )</div>
            </div>
        </div>
        <div class="mt-20 pt-8 border-t border-zinc-100 text-[8px] text-zinc-400 text-center leading-relaxed font-medium">
            Dokumen log mutasi stok ini dihasilkan secara otomatis oleh Sistem ERP Bengkel Onderdil.<br>
            Audit Hash: {{ strtoupper(bin2hex(random_bytes(6))) }} • Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        @media print {
            nav, aside, footer, header, .flux-sidebar, .flux-header, .print\:hidden, [data-flux-sidebar], [data-flux-header] {
                display: none !important;
            }
            body {
                background: white !important;
                color: black !important;
                margin: 0 !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            main, .space-y-8 {
                margin: 0 !important;
                padding: 0 !important;
                max-width: none !important;
                width: 100% !important;
                display: block !important;
            }
            @page {
                size: A4 landscape;
                margin: 1.5cm;
            }
            .rounded-[2.5rem], .rounded-[2rem], .rounded-3xl, .rounded-2xl { border-radius: 0 !important; }
            .shadow-sm, .shadow-xl, .shadow-2xl { box-shadow: none !important; }
            table { width: 100% !important; border-collapse: collapse !important; }
            th, td { border-bottom: 1px solid #e4e4e7 !important; padding: 12px 10px !important; }
            th { background-color: #f4f4f5 !important; color: #18181b !important; font-weight: 900 !important; }
            .bg-emerald-50 { background-color: #f0fdf4 !important; color: #166534 !important; }
            .bg-red-50 { background-color: #fef2f2 !important; color: #991b1b !important; }
            .bg-zinc-900 { background-color: #000000 !important; color: white !important; }
        }
    </style>
</div>