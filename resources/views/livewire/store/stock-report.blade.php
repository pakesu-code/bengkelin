<div class="space-y-6 animate-in fade-in duration-500" x-data="{ printing: false }">

    {{-- ===================== PRINT STYLES ===================== --}}
    <style>
        @media print {
            body * { visibility: hidden; }
            #stock-report-printable, #stock-report-printable * { visibility: visible; }
            #stock-report-printable { position: absolute; inset: 0; padding: 20px; }
            .no-print { display: none !important; }
            .print-break { page-break-inside: avoid; }
            table { font-size: 10px; }
            th, td { padding: 4px 6px !important; }
        }
    </style>

    {{-- ===================== HEADER ===================== --}}
    <div class="no-print flex flex-col md:flex-row justify-between items-start md:items-center gap-6
                bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-emerald-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-emerald-600 to-teal-600 dark:from-emerald-400 dark:to-teal-400 bg-clip-text text-transparent">
                Laporan Stok Onderdil
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Ringkasan posisi stok seluruh onderdil bengkel — per {{ now()->isoFormat('D MMMM YYYY, HH:mm') }} WIB
            </flux:subheading>
        </div>
        <div class="relative z-10 flex gap-3">
            <flux:button onclick="window.print()" icon="printer" variant="ghost"
                class="font-bold border border-zinc-200 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                Cetak Laporan
            </flux:button>
        </div>
    </div>

    {{-- ===================== SUMMARY CARDS ===================== --}}
    <div class="no-print grid grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Produk --}}
        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-5 shadow-sm">
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-1">Total SKU</p>
            <p class="text-3xl font-black text-zinc-900 dark:text-zinc-100">{{ number_format($this->summary['total']) }}</p>
            <p class="text-[10px] text-zinc-400 mt-1">Jenis onderdil terdaftar</p>
        </div>
        {{-- Normal --}}
        <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-2xl border border-emerald-100 dark:border-emerald-900/30 p-5 shadow-sm">
            <p class="text-[10px] font-black uppercase tracking-widest text-emerald-600 dark:text-emerald-400 mb-1">Stok Normal</p>
            <p class="text-3xl font-black text-emerald-700 dark:text-emerald-300">{{ number_format($this->summary['normal']) }}</p>
            <p class="text-[10px] text-emerald-500 mt-1">Di atas batas minimum</p>
        </div>
        {{-- Low Stock --}}
        <div class="bg-amber-50 dark:bg-amber-900/20 rounded-2xl border border-amber-100 dark:border-amber-900/30 p-5 shadow-sm">
            <p class="text-[10px] font-black uppercase tracking-widest text-amber-600 dark:text-amber-400 mb-1">Stok Menipis</p>
            <p class="text-3xl font-black text-amber-700 dark:text-amber-300">{{ number_format($this->summary['lowStock']) }}</p>
            <p class="text-[10px] text-amber-500 mt-1">Di atau di bawah minimum</p>
        </div>
        {{-- Empty --}}
        <div class="bg-red-50 dark:bg-red-900/20 rounded-2xl border border-red-100 dark:border-red-900/30 p-5 shadow-sm">
            <p class="text-[10px] font-black uppercase tracking-widest text-red-600 dark:text-red-400 mb-1">Stok Habis</p>
            <p class="text-3xl font-black text-red-700 dark:text-red-300">{{ number_format($this->summary['empty']) }}</p>
            <p class="text-[10px] text-red-500 mt-1">Stok = 0, perlu restock</p>
        </div>
    </div>

    {{-- Nilai Inventaris --}}
    <div class="no-print bg-gradient-to-r from-zinc-900 to-zinc-800 dark:from-zinc-800 dark:to-zinc-900 rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between gap-4 shadow-lg">
        <div>
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-1">Total Nilai Inventaris (HPP × Stok)</p>
            <p class="text-3xl font-black text-white font-mono">Rp {{ number_format($this->summary['totalNilai'], 0, ',', '.') }}</p>
        </div>
        <div class="text-right">
            <p class="text-[10px] text-zinc-500 uppercase tracking-widest">Berdasarkan Harga Modal</p>
            <p class="text-xs text-zinc-400">Hanya produk aktif & stok > 0</p>
        </div>
    </div>

    {{-- ===================== FILTER TOOLBAR ===================== --}}
    <div class="no-print bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-5 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            {{-- Search --}}
            <div class="lg:col-span-2">
                <flux:input wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama produk atau SKU..."
                    icon="magnifying-glass" />
            </div>

            {{-- Kategori --}}
            <flux:select wire:model.live="filterCategory">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </flux:select>

            {{-- Merek --}}
            <flux:select wire:model.live="filterBrand">
                <option value="">Semua Merek</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                @endforeach
            </flux:select>

            {{-- Status Stok --}}
            <flux:select wire:model.live="filterStatus">
                <option value="">Semua Status Stok</option>
                <option value="normal">✅ Normal</option>
                <option value="low">⚠️ Menipis</option>
                <option value="empty">🔴 Habis (0)</option>
            </flux:select>
        </div>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mt-4 pt-4 border-t border-zinc-100 dark:border-zinc-800">
            <div class="flex items-center gap-3">
                <span class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Tampilkan:</span>
                <flux:select wire:model.live="perPage" class="w-20">
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="9999">Semua</option>
                </flux:select>
                <span class="text-[10px] text-zinc-400">baris per halaman</span>
            </div>
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                {{ $products->total() }} Produk Ditemukan
            </div>
        </div>
    </div>

    {{-- ===================== TABLE (PRINTABLE) ===================== --}}
    <div id="stock-report-printable">
        {{-- Print Header (hanya tampil saat cetak) --}}
        <div class="hidden print:block mb-6 text-center border-b-2 border-zinc-800 pb-4">
            <h1 class="text-2xl font-black uppercase tracking-widest">LAPORAN STOK ONDERDIL</h1>
            <p class="text-sm font-bold text-zinc-600 mt-1">Bengkel Onderdil — Dicetak: {{ now()->isoFormat('D MMMM YYYY, HH:mm') }} WIB</p>
            @if($search || $filterCategory || $filterBrand || $filterStatus)
                <p class="text-xs text-zinc-500 mt-1">
                    Filter aktif:
                    @if($search) Cari: "{{ $search }}" @endif
                    @if($filterCategory) | Kategori: {{ $categories->find($filterCategory)?->name }} @endif
                    @if($filterBrand) | Merek: {{ $brands->find($filterBrand)?->name }} @endif
                    @if($filterStatus) | Status: {{ $filterStatus }} @endif
                </p>
            @endif
        </div>

        {{-- Table --}}
        <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm print-break">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-zinc-600 dark:text-zinc-400">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black tracking-widest text-zinc-500 border-b border-zinc-100 dark:border-zinc-800">
                        <tr>
                            <th class="px-4 py-4 w-8">#</th>
                            <th class="px-4 py-4">Nama Onderdil</th>
                            <th class="px-4 py-4">SKU</th>
                            <th class="px-4 py-4">Kategori</th>
                            <th class="px-4 py-4">Merek</th>
                            <th class="px-4 py-4 text-center">Satuan</th>
                            <th class="px-4 py-4 text-right">HPP (Modal)</th>
                            <th class="px-4 py-4 text-right">Harga Jual</th>
                            <th class="px-4 py-4 text-center">Stok</th>
                            <th class="px-4 py-4 text-center">Min.</th>
                            <th class="px-4 py-4 text-right">Nilai Stok</th>
                            <th class="px-4 py-4 text-center no-print">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @php $rowNum = ($products->currentPage() - 1) * $products->perPage(); @endphp
                        @forelse($products as $product)
                            @php
                                $rowNum++;
                                $isEmpty  = $product->stock_current == 0;
                                $isLow    = !$isEmpty && $product->stock_current <= $product->stock_min_alert;
                                $isNormal = !$isEmpty && !$isLow;
                                $nilaiStok = $product->stock_current * $product->price_capital;
                                $rowClass = $isEmpty  ? 'bg-red-50/60 dark:bg-red-900/10'
                                          : ($isLow  ? 'bg-amber-50/60 dark:bg-amber-900/10' : '');
                            @endphp
                            <tr class="{{ $rowClass }} hover:bg-zinc-50 dark:hover:bg-zinc-800/40 transition print-break group">
                                <td class="px-4 py-3 text-zinc-400 text-[10px] font-mono">{{ $rowNum }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-zinc-900 dark:text-zinc-100 uppercase text-[11px] tracking-tight leading-tight">
                                        {{ $product->name }}
                                    </div>
                                    @if($product->ownership_type === 'consignment')
                                        <span class="text-[8px] bg-amber-100 text-amber-700 rounded px-1 uppercase font-black">Konsinyasi</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-mono text-[10px] text-zinc-500">{{ $product->sku }}</td>
                                <td class="px-4 py-3 text-[11px]">{{ $product->category?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-[11px]">{{ $product->brand?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-0.5 bg-zinc-100 dark:bg-zinc-800 rounded font-mono text-[10px] text-zinc-500 border border-zinc-200 dark:border-zinc-700">
                                        {{ $product->unit?->abbreviation ?? 'Pcs' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-mono text-[11px] text-zinc-600 dark:text-zinc-400">
                                    Rp {{ number_format($product->price_capital, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-[11px] text-blue-700 dark:text-blue-400">
                                    Rp {{ number_format($product->price_selling, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg font-mono font-black text-[11px]
                                        {{ $isEmpty ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 animate-pulse'
                                          : ($isLow ? 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400'
                                          : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400') }}">
                                        {{ $product->stock_current }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center font-mono text-[10px] text-zinc-400">
                                    {{ $product->stock_min_alert }}
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-[11px]
                                    {{ $isEmpty ? 'text-red-500' : 'text-zinc-800 dark:text-zinc-200' }}">
                                    Rp {{ number_format($nilaiStok, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center no-print">
                                    @if($isEmpty)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 text-[8px] font-black rounded-full uppercase border border-red-200 dark:border-red-900/50">
                                            <span class="w-1 h-1 rounded-full bg-red-500 animate-pulse"></span> Habis
                                        </span>
                                    @elseif($isLow)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400 text-[8px] font-black rounded-full uppercase border border-amber-200 dark:border-amber-900/50">
                                            <span class="w-1 h-1 rounded-full bg-amber-500 animate-pulse"></span> Menipis
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-50 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400 text-[8px] font-black rounded-full uppercase border border-emerald-100 dark:border-emerald-900/30">
                                            <span class="w-1 h-1 rounded-full bg-emerald-500"></span> Normal
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center gap-3 opacity-30">
                                        <flux:icon name="cube" class="w-14 h-14" />
                                        <p class="font-black uppercase tracking-[0.2em] text-xs">Tidak ada data ditemukan</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    {{-- Footer Total --}}
                    @if($products->count() > 0)
                    <tfoot class="bg-zinc-900 dark:bg-zinc-950 text-white">
                        <tr>
                            <td colspan="10" class="px-4 py-4 text-right">
                                <span class="text-[10px] font-black uppercase tracking-widest text-zinc-400">
                                    Total Nilai Inventaris (halaman ini):
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right font-mono font-black text-emerald-400 text-sm">
                                Rp {{ number_format($products->sum(fn($p) => $p->stock_current * $p->price_capital), 0, ',', '.') }}
                            </td>
                            <td class="no-print"></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

        {{-- Print Footer --}}
        <div class="hidden print:block mt-6 pt-4 border-t border-zinc-300 text-center text-xs text-zinc-500">
            <p>Total {{ $products->total() }} produk &nbsp;|&nbsp; Nilai Inventaris: Rp {{ number_format($this->summary['totalNilai'], 0, ',', '.') }}</p>
            <p class="mt-1">Dokumen ini dicetak otomatis dari Sistem Bengkel Onderdil</p>
        </div>
    </div>

    {{-- ===================== PAGINATION ===================== --}}
    <div class="no-print">
        {{ $products->links() }}
    </div>

</div>
