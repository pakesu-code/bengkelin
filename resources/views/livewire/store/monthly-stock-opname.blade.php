@php
    $isLocked = $isLocked ?? false;
    $periodName = $periodName ?? date('F Y');
    $selectedProduct = $selectedProduct ?? null;
    $isPrinting = $isPrinting ?? false;
    $showAuditModal = $showAuditModal ?? false;
@endphp
<div class="space-y-8 animate-in fade-in duration-500" 
     x-data="{ isPrinting: $wire.entangle('isPrinting') }"
     x-on:trigger-print.window="setTimeout(() => { window.print(); $wire.finishPrint(); }, 500)">
    
    <!-- Header (Hidden on Print) -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden print:hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10 flex items-center gap-4">
            <div>
                <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                    Monthly Stock Audit
                </flux:heading>
                <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                    Pengecekan rutin kondisi fisik barang tanpa mengubah saldo stok sistem.
                </flux:subheading>
            </div>
            @if($isLocked)
                <span class="px-4 py-1 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-[10px] font-black rounded-full uppercase border border-red-100 dark:border-red-900/30 flex items-center gap-2 shadow-sm">
                    <flux:icon name="lock-closed" variant="solid" class="w-3 h-3" /> Periode Terkunci
                </span>
            @endif
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 relative z-10">
            <div class="flex items-center gap-3 bg-zinc-50 dark:bg-zinc-800 p-2 rounded-2xl border border-zinc-100 dark:border-zinc-700">
                <flux:select wire:model.live="month" class="w-36 font-bold">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}">{{ Carbon\Carbon::create(null, $m)->translatedFormat('F') }}</option>
                    @endforeach
                </flux:select>
                <flux:input wire:model.live="year" type="number" class="w-24 font-black font-mono text-center" />
            </div>

            <div class="flex gap-2 h-full">
                <flux:button wire:click="preparePrint" variant="ghost" icon="printer" class="font-bold text-sm border border-zinc-200 dark:border-zinc-800">
                    Cetak
                </flux:button>

                @if(!$isLocked)
                    <flux:button 
                        wire:click="lockAudit" 
                        wire:confirm="PERINGATAN: Mengunci audit akan mematikan fitur input dan edit untuk periode ini secara permanen. Lanjutkan?"
                        variant="danger" 
                        icon="lock-closed" 
                        class="font-black text-sm shadow-lg shadow-red-500/10">
                        Kunci
                    </flux:button>
                @endif
            </div>
        </div>
    </div>

    <!-- Header Khusus Cetak (Only Visible on Print) -->
    <div class="hidden print:block mb-8 border-b-4 border-zinc-900 pb-8">
        <div class="flex justify-between items-start">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-zinc-900 flex items-center justify-center rounded-2xl text-white font-black text-3xl shadow-xl">K</div>
                <div>
                    <h1 class="text-3xl font-black uppercase tracking-tighter leading-none">Bengkel Onderdil</h1>
                    <p class="text-[11px] text-zinc-500 uppercase font-black tracking-[0.4em] mt-2">Laporan Audit Stock Opname Bulanan</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs font-black uppercase tracking-widest text-zinc-400 mb-1">Periode Laporan</p>
                <p class="text-xl font-black uppercase">{{ $periodName }}</p>
                <p class="text-[9px] text-zinc-400 font-mono mt-2 uppercase tracking-tighter">Waktu Cetak: {{ now()->translatedFormat('d F Y H:i') }}</p>
            </div>
        </div>
    </div>

    <!-- Toolbar (Search) (Hidden on Print) -->
    <div class="w-full md:w-96 print:hidden">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama barang atau SKU..." icon="magnifying-glass" />
    </div>

    <!-- Table Audit -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm print:border-none print:shadow-none">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b print:bg-zinc-100 print:text-zinc-900">
                    <tr>
                        <th class="px-6 py-5">Produk / SKU</th>
                        <th class="px-6 py-5 text-center">Stok Sistem</th>
                        <th class="px-6 py-5 text-center">Hasil Fisik</th>
                        <th class="px-6 py-5 text-center">Selisih (Var)</th>
                        <th class="px-6 py-5 text-center print:hidden">Status Audit</th>
                        <th class="px-6 py-5 text-center print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 print:divide-zinc-200">
                    @forelse($products as $p)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors group print:break-inside-avoid">
                            <td class="px-6 py-5">
                                <div class="font-black text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 transition-colors print:text-xs">{{ $p->name }}</div>
                                <div class="text-[10px] text-zinc-400 uppercase font-mono mt-0.5 tracking-tighter">{{ $p->sku }} | {{ $p->category->name }}</div>
                            </td>
                            <td class="px-6 py-5 text-center font-mono text-zinc-600 dark:text-zinc-400">
                                <span class="font-bold">{{ $p->stock_current }}</span> <span class="text-[9px] uppercase opacity-70">{{ $p->unit->abbreviation }}</span>
                            </td>
                            <td class="px-6 py-5 text-center font-mono">
                                @if($p->last_audit)
                                    <span class="font-black text-zinc-900 dark:text-zinc-100 print:text-xs underline decoration-blue-500/30 underline-offset-4">{{ $p->last_audit->physical_qty }}</span> <span class="text-[9px] uppercase opacity-70">{{ $p->unit->abbreviation }}</span>
                                @else
                                    <span class="text-zinc-300 dark:text-zinc-700 text-[10px] font-black uppercase tracking-widest">N/A</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-center font-mono">
                                @if($p->last_audit)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black border
                                        {{ $p->last_audit->variance == 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-red-50 text-red-700 border-red-100' }}">
                                        {{ $p->last_audit->variance > 0 ? '+' : '' }}{{ $p->last_audit->variance }}
                                    </span>
                                @else
                                    <span class="text-zinc-200 dark:text-zinc-800">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-center print:hidden">
                                @if($p->last_audit)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 text-[9px] font-black rounded-full uppercase border border-emerald-100 dark:border-emerald-900/30">
                                        <flux:icon name="check-circle" variant="mini" class="w-3 h-3" /> Audited
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-[9px] font-black rounded-full uppercase border border-red-100 dark:border-red-900/30 {{ !$isLocked ? 'animate-pulse' : '' }}">
                                        <flux:icon name="clock" variant="mini" class="w-3 h-3" /> {{ $isLocked ? 'Skipped' : 'Pending' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-center print:hidden">
                                @if($isLocked)
                                    <flux:icon name="lock-closed" class="w-4 h-4 mx-auto text-zinc-300 dark:text-zinc-700" />
                                @else
                                    <flux:button wire:click="openAudit({{ $p->id }})" size="xs" variant="{{ $p->last_audit ? 'ghost' : 'primary' }}" icon="clipboard-document-check" class="font-bold">
                                        {{ $p->last_audit ? 'Audit Ulang' : 'Input' }}
                                    </flux:button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-24 text-center text-zinc-400 font-medium">
                                <flux:icon name="magnifying-glass" class="w-12 h-12 mx-auto mb-4 opacity-10" />
                                Tidak ada data barang yang tersedia untuk periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6 flex justify-center print:hidden">
            {{ $products->links() }}
        </div>
    </div>

    <!-- MODAL AUDIT (Hidden on Print) -->
    <flux:modal wire:model="showAuditModal" class="w-full max-w-2xl mx-auto p-0 md:p-4 print:hidden">
        @if($selectedProduct)
            <div class="space-y-8 p-4 md:p-2">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                             <flux:icon name="clipboard-document-check" class="w-8 h-8" />
                        </div>
                        <div>
                            <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">Audit Fisik</flux:heading>
                            <flux:subheading class="font-bold text-[10px] uppercase tracking-widest text-zinc-400 mt-1">Periode: {{ $periodName }}</flux:subheading>
                        </div>
                    </div>
                </div>

                <!-- Product Snapshot Card (Responsive Layout) -->
                <div class="p-6 bg-zinc-900 rounded-[2rem] text-white flex flex-col sm:flex-row justify-between items-center gap-6 shadow-2xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mr-6 -mt-6 w-24 h-24 bg-white/5 rounded-full blur-xl group-hover:scale-110 transition-transform"></div>
                    <div class="relative z-10 text-center sm:text-left min-w-0 flex-1">
                        <div class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500 mb-1">Identitas Barang</div>
                        <div class="text-xl font-black truncate pr-0 sm:pr-4">{{ $selectedProduct->name }}</div>
                        <div class="text-[10px] font-mono text-zinc-500 mt-1 uppercase">{{ $selectedProduct->sku }}</div>
                    </div>
                    <div class="text-center sm:text-right relative z-10 shrink-0">
                        <div class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-500 mb-1">Stok Aplikasi</div>
                        <div class="text-4xl font-black font-mono text-primary-400 tracking-tighter leading-none">{{ $selectedProduct->stock_current }}</div>
                    </div>
                </div>

                <form wire:submit.prevent="saveAudit" class="space-y-8">
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <flux:input 
                                wire:model.live="physical_qty" 
                                label="Jumlah Fisik Hasil Perhitungan" 
                                type="number" 
                                icon="archive-box" 
                                suffix="{{ $selectedProduct->unit->abbreviation }}"
                                class="h-14 text-xl font-black font-mono"
                                autofocus
                            />
                            <p class="text-[10px] text-zinc-400 px-1 leading-snug">Pastikan barang dihitung satu per satu untuk akurasi data.</p>
                        </div>

                        @php $variance = (int)$physical_qty - (int)$selectedProduct->stock_current; @endphp
                        <div class="p-5 rounded-[1.8rem] border flex flex-col sm:flex-row justify-between items-center gap-4 transition-all duration-500 {{ $variance == 0 ? 'bg-emerald-50 dark:bg-emerald-900/10 border-emerald-100 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400' : 'bg-red-50 dark:bg-red-900/10 border-red-100 dark:border-red-800 text-red-700 dark:text-red-400' }}">
                            <div class="flex items-center gap-3">
                                <flux:icon name="{{ $variance == 0 ? 'check-circle' : 'exclamation-circle' }}" variant="solid" class="w-6 h-6" />
                                <span class="text-[10px] font-black uppercase tracking-widest">Kalkulasi Selisih Audit:</span>
                            </div>
                            <span class="text-3xl font-black font-mono tracking-tight">{{ $variance > 0 ? '+' : '' }}{{ $variance }}</span>
                        </div>
                    </div>

                    <flux:textarea wire:model="notes" label="Catatan / Justifikasi Selisih" placeholder="Berikan alasan jika terdapat selisih yang signifikan (misal: Barang sobek, hilang, atau salah input stok masuk)..." rows="3" class="text-sm" />

                    <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                        <flux:button wire:click="$set('showAuditModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs">Batal</flux:button>
                        <flux:button type="submit" variant="primary" class="flex-[2] font-black py-2 rounded-2xl shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                            Simpan Data Audit
                        </flux:button>
                    </div>
                </form>
            </div>
        @endif
    </flux:modal>

    <!-- Footer Laporan (Only Visible on Print) -->
    <div class="hidden print:block mt-16">
        <div class="grid grid-cols-2 gap-20">
            <div class="space-y-20">
                <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Petugas Pemeriksa,</p>
                <div class="pt-4 border-t border-zinc-900 w-full text-center font-black text-sm uppercase tracking-tight">{{ auth()->user()->name }}</div>
            </div>
            <div class="space-y-20">
                <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 text-right">Otorisasi Manajemen,</p>
                <div class="pt-4 border-t border-zinc-900 w-full text-center font-black text-sm uppercase tracking-tight">( ......................................... )</div>
            </div>
        </div>
        <div class="mt-20 pt-8 border-t border-zinc-100 text-[8px] text-zinc-400 text-center leading-relaxed font-medium">
            Dokumen audit stok ini diterbitkan secara otomatis oleh Sistem ERP Bengkel Onderdil sebagai salinan digital resmi.<br>
            Audit Hash ID: {{ strtoupper(bin2hex(random_bytes(6))) }} • Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}
        </div>
    </div>

    <!-- Style Khusus Print & Custom Scrollbar -->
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
                size: A4 portrait;
                margin: 1.5cm;
            }
            .rounded-[2.5rem], .rounded-3xl, .rounded-2xl, .rounded-xl { border-radius: 0 !important; }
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