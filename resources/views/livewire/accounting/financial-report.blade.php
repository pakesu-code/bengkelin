@php
    $reportType = $reportType ?? 'INCOME_STATEMENT';
    $dateStart = $dateStart ?? date('Y-m-01');
    $dateEnd = $dateEnd ?? date('Y-m-d');
    $data = $data ?? ['revenues' => collect(), 'expenses' => collect(), 'totalRevenue' => 0, 'totalExpense' => 0, 'netIncome' => 0, 'assets' => collect(), 'totalAsset' => 0, 'liabilities' => collect(), 'totalLiability' => 0, 'equities' => collect(), 'totalEquity' => 0, 'shu_current' => 0];
@endphp
<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header & Controls (Hidden on Print) -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden print:hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        
        <div class="relative z-10 flex flex-col sm:flex-row p-1.5 bg-zinc-100 dark:bg-zinc-800 rounded-2xl border border-zinc-200 dark:border-zinc-700 shadow-inner">
            <button wire:click="$set('reportType', 'INCOME_STATEMENT')" 
                class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $reportType == 'INCOME_STATEMENT' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Laba Rugi (SHU)
            </button>
            <button wire:click="$set('reportType', 'BALANCE_SHEET')" 
                class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $reportType == 'BALANCE_SHEET' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
                Neraca (Balance)
            </button>
        </div>
        
        <div class="relative z-10 flex flex-col sm:flex-row items-end sm:items-center gap-4 w-full lg:w-auto">
            <div class="grid grid-cols-2 gap-4 w-full sm:w-auto">
                @if($reportType == 'INCOME_STATEMENT')
                    <flux:input wire:model.live="dateStart" type="date" label="Mulai" class="font-bold" />
                @endif
                <flux:input wire:model.live="dateEnd" type="date" label="{{ $reportType == 'INCOME_STATEMENT' ? 'Hingga' : 'Per Tanggal' }}" class="font-bold" />
            </div>
            <flux:button icon="printer" variant="ghost" onclick="window.print()" class="h-10 font-bold border border-zinc-200 dark:border-zinc-800 shadow-sm">
                Cetak
            </flux:button>
        </div>
    </div>

    <!-- REPORT DISPLAY AREA (With Horizontal Scroll Support) -->
    <div class="overflow-x-auto custom-scrollbar rounded-[2.5rem] shadow-2xl print:overflow-visible">
        <div class="bg-white dark:bg-zinc-950 p-8 md:p-16 border border-zinc-200 dark:border-zinc-800 transition-all print:shadow-none print:border-none print:p-0 min-w-[768px] md:min-w-full relative overflow-hidden">
            
            <!-- Document Background Decoration -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-zinc-50 dark:bg-zinc-900 rounded-full -mr-32 -mt-32 opacity-50"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-zinc-50 dark:bg-zinc-900 rounded-full -ml-24 -mb-24 opacity-50"></div>

            <!-- Document Header -->
            <div class="text-center mb-16 border-b-4 border-zinc-900 dark:border-zinc-100 pb-12 relative z-10">
                <h1 class="text-3xl font-black text-zinc-900 dark:text-zinc-100 tracking-tighter uppercase leading-none">Bengkel Onderdil</h1>
                <div class="h-1 w-24 bg-blue-600 mx-auto mt-4 rounded-full"></div>
                <h2 class="text-xl font-black text-blue-600 dark:text-blue-400 uppercase tracking-[0.3em] mt-6">
                    {{ $reportType == 'INCOME_STATEMENT' ? 'Laporan Sisa Hasil Usaha' : 'Laporan Posisi Keuangan' }}
                </h2>
                <p class="text-[11px] text-zinc-400 mt-3 font-mono uppercase tracking-widest font-bold">
                    @if($reportType == 'INCOME_STATEMENT')
                        Periode Pencatatan: {{ date('d M Y', strtotime($dateStart)) }} — {{ date('d M Y', strtotime($dateEnd)) }}
                    @else
                        Posisi Keuangan Per Tanggal {{ date('d F Y', strtotime($dateEnd)) }}
                    @endif
                </p>
            </div>

            @if($reportType == 'INCOME_STATEMENT')
                <!-- INCOME STATEMENT CONTENT -->
                <div class="space-y-12 relative z-10 animate-in slide-in-from-bottom-4 duration-700">
                    <!-- Revenues -->
                    <section>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600">
                                <flux:icon name="arrow-trending-up" variant="mini" />
                            </div>
                            <h3 class="text-xs font-black uppercase text-zinc-400 tracking-[0.2em]">Pendapatan Operasional</h3>
                        </div>
                        
                        <div class="space-y-4 px-4">
                            @foreach($data['revenues'] as $acc)
                                <div class="flex justify-between items-center group transition-all border-b border-zinc-50 dark:border-zinc-900 pb-2">
                                    <span class="text-sm font-bold text-zinc-600 dark:text-zinc-400 group-hover:text-zinc-900 dark:group-hover:text-white">{{ $acc->name }}</span>
                                    <span class="font-mono font-black text-zinc-900 dark:text-zinc-100 text-sm">Rp {{ number_format($acc->current_balance, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                            
                            <div class="flex justify-between items-center pt-6 border-t-2 border-zinc-100 dark:border-zinc-800 mt-6">
                                <span class="text-sm font-black uppercase tracking-widest text-zinc-900 dark:text-zinc-100">Total Pendapatan Kotor</span>
                                <span class="text-xl font-black font-mono text-emerald-600 dark:text-emerald-400 underline decoration-emerald-500/30 underline-offset-8">
                                    Rp {{ number_format($data['totalRevenue'], 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </section>

                    <!-- Expenses -->
                    <section>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-900/20 flex items-center justify-center text-red-600">
                                <flux:icon name="arrow-trending-down" variant="mini" />
                            </div>
                            <h3 class="text-xs font-black uppercase text-zinc-400 tracking-[0.2em]">Beban & Harga Pokok</h3>
                        </div>
                        
                        <div class="space-y-4 px-4">
                            @foreach($data['expenses'] as $acc)
                                <div class="flex justify-between items-center group border-b border-zinc-50 dark:border-zinc-900 pb-2">
                                    <span class="text-sm font-bold text-zinc-600 dark:text-zinc-400 group-hover:text-zinc-900 dark:group-hover:text-white">{{ $acc->name }}</span>
                                    <span class="font-mono font-black text-red-600 dark:text-red-400 text-sm">(Rp {{ number_format($acc->current_balance, 0, ',', '.') }})</span>
                                </div>
                            @endforeach
                            
                            <div class="flex justify-between items-center pt-6 border-t-2 border-zinc-100 dark:border-zinc-800 mt-6">
                                <span class="text-sm font-black uppercase tracking-widest text-zinc-900 dark:text-zinc-100">Total Beban Usaha</span>
                                <span class="text-xl font-black font-mono text-red-600">
                                    (Rp {{ number_format($data['totalExpense'], 0, ',', '.') }})
                                </span>
                            </div>
                        </div>
                    </section>

                    <!-- Net Income Hero Card -->
                    <div class="mt-16 p-4 bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 rounded-[2.5rem] flex flex-col md:flex-row justify-between items-center shadow-2xl relative overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="relative z-10 text-center md:text-left mb-4 md:mb-0">
                            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-zinc-400 dark:text-zinc-500">Sisa Hasil Usaha (Bersih)</span>
                            <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mt-1">Laba bersih setelah dikurangi HPP & Beban Operasional</p>
                        </div>
                        <div class="relative z-10 text-center md:text-right">
                            <span class="text-2xl font-black font-mono tracking-tighter text-primary-400 dark:text-primary-600">
                                Rp {{ number_format($data['netIncome'], 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

            @elseif($reportType == 'BALANCE_SHEET')
                <!-- BALANCE SHEET CONTENT -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 relative z-10 animate-in slide-in-from-bottom-4 duration-700">
                    <!-- LEFT COLUMN: ASSETS -->
                    <section class="space-y-10">
                        <div>
                            <div class="flex items-center gap-3 mb-8 border-b border-zinc-100 dark:border-zinc-800 pb-4">
                                <div class="w-10 h-10 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner">
                                    <flux:icon name="building-office" variant="mini" />
                                </div>
                                <h3 class="text-sm font-black uppercase text-zinc-900 dark:text-zinc-100 tracking-tighter">Aktiva (Harta)</h3>
                            </div>
                            
                            <div class="space-y-5 px-2">
                                @foreach($data['assets'] as $acc)
                                    <div class="flex justify-between items-center group border-b border-zinc-50 dark:border-zinc-900 pb-2">
                                        <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-800 dark:group-hover:text-white transition-colors uppercase tracking-tight">{{ $acc->name }}</span>
                                        <span class="font-mono font-black text-zinc-900 dark:text-zinc-100 text-sm">Rp {{ number_format($acc->current_balance, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                                
                                <div class="flex justify-between items-center pt-8 mt-10 border-t-4 border-zinc-900 dark:border-zinc-100">
                                    <span class="text-sm font-black uppercase tracking-widest text-zinc-900 dark:text-zinc-100">TOTAL AKTIVA</span>
                                    <span class="text-2xl font-black font-mono text-blue-600 dark:text-blue-400 tracking-tighter">
                                        Rp {{ number_format($data['totalAsset'], 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- RIGHT COLUMN: LIABILITIES & EQUITY -->
                    <section class="space-y-12">
                        <!-- Kewajiban -->
                        <div>
                            <div class="flex items-center gap-3 mb-8 border-b border-zinc-100 dark:border-zinc-800 pb-4">
                                <div class="w-10 h-10 rounded-2xl bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-zinc-500 shadow-inner">
                                    <flux:icon name="credit-card" variant="mini" />
                                </div>
                                <h3 class="text-sm font-black uppercase text-zinc-900 dark:text-zinc-100 tracking-tighter">Kewajiban (Hutang)</h3>
                            </div>
                            <div class="space-y-4 px-2">
                                @foreach($data['liabilities'] as $acc)
                                    <div class="flex justify-between items-center group border-b border-zinc-50 dark:border-zinc-900 pb-2">
                                        <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-800 transition-colors uppercase tracking-tight">{{ $acc->name }}</span>
                                        <span class="font-mono font-black text-zinc-900 dark:text-zinc-100 text-sm">Rp {{ number_format($acc->current_balance, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Ekuitas -->
                        <div>
                            <div class="flex items-center gap-3 mb-8 border-b border-zinc-100 dark:border-zinc-800 pb-4">
                                <div class="w-10 h-10 rounded-2xl bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center text-indigo-600 shadow-inner">
                                    <flux:icon name="user-group" variant="mini" />
                                </div>
                                <h3 class="text-sm font-black uppercase text-zinc-900 dark:text-zinc-100 tracking-tighter">Ekuitas (Modal)</h3>
                            </div>
                            <div class="space-y-4 px-2">
                                @foreach($data['equities'] as $acc)
                                    <div class="flex justify-between items-center group border-b border-zinc-50 dark:border-zinc-900 pb-2">
                                        <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-800 transition-colors uppercase tracking-tight">{{ $acc->name }}</span>
                                        <span class="font-mono font-black text-zinc-900 dark:text-zinc-100 text-sm">Rp {{ number_format($acc->current_balance, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                                
                                <!-- SHU Component -->
                                <div class="flex justify-between items-center bg-blue-50 dark:bg-blue-900/20 p-4 rounded-2xl border border-blue-100 dark:border-blue-800 shadow-inner">
                                    <span class="text-xs font-black text-blue-700 dark:text-blue-400 uppercase tracking-tighter leading-none">SHU Kumulatif Berjalan</span>
                                    <span class="font-mono font-black text-blue-700 dark:text-blue-400 text-sm">Rp {{ number_format($data['shu_current'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Total Pasiva -->
                        <div class="pt-8 border-t-4 border-zinc-900 dark:border-zinc-100">
                            <div class="flex justify-between items-center px-2">
                                <span class="text-sm font-black uppercase tracking-widest text-zinc-900 dark:text-zinc-100">TOTAL PASIVA</span>
                                <span class="text-2xl font-black font-mono text-blue-600 dark:text-blue-400 tracking-tighter">
                                    Rp {{ number_format($data['totalLiability'] + $data['totalEquity'], 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </section>
                </div>
                
                <!-- Balance Check Seal -->
                <div class="mt-20 text-center relative z-10">
                    @php 
                        $totalPasiva = $data['totalLiability'] + $data['totalEquity'];
                        $balance = round($data['totalAsset'], 0) - round($totalPasiva, 0); 
                    @endphp
                    
                    @if($balance == 0)
                        <div class="inline-flex items-center gap-3 px-8 py-3 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-xs font-black rounded-full uppercase tracking-[0.2em] border-2 border-emerald-500/20 shadow-xl shadow-emerald-500/10">
                            <flux:icon name="check-badge" variant="solid" class="w-5 h-5 animate-bounce" />
                            Statements Are Perfectly Balanced
                        </div>
                    @else
                        <div class="inline-block p-10 bg-red-50 dark:bg-red-900/10 rounded-[2.5rem] border-2 border-red-500/20 shadow-2xl relative">
                            <div class="flex flex-col items-center gap-4 text-red-600">
                                <flux:icon name="exclamation-triangle" class="w-12 h-12" variant="solid" />
                                <h4 class="font-black uppercase tracking-[0.2em] text-sm underline decoration-red-500 decoration-2 underline-offset-8">Critical Error: Out of Balance</h4>
                            </div>

                            <div class="mt-10 grid grid-cols-2 gap-x-12 gap-y-4 text-xs text-left max-w-md mx-auto font-bold uppercase">
                                <div class="text-zinc-400">Total Harta (Aset)</div>
                                <div class="font-mono font-black text-zinc-900 dark:text-zinc-100 text-right">Rp {{ number_format($data['totalAsset'], 0, ',', '.') }}</div>

                                <div class="text-zinc-400">Total Dana (Pasiva)</div>
                                <div class="font-mono font-black text-zinc-900 dark:text-zinc-100 text-right">Rp {{ number_format($totalPasiva, 0, ',', '.') }}</div>

                                <div class="col-span-2 border-t border-red-200 dark:border-red-800 pt-4 font-black text-red-600 flex justify-between tracking-tighter">
                                    <span>SELISIH KETIDAKSEIMBANGAN</span>
                                    <span class="font-mono text-lg">{{ $balance > 0 ? '+' : '' }}Rp {{ number_format($balance, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Signature Area (Hidden on Web, Only for Print) -->
            <div class="hidden print:block mt-24">
                <div class="grid grid-cols-2 gap-32">
                    <div class="space-y-24 text-center">
                        <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Disusun Oleh (Bendahara),</p>
                        <div class="pt-4 border-t-2 border-zinc-900 font-black text-sm uppercase tracking-tighter">{{ Auth::user()->name }}</div>
                    </div>
                    <div class="space-y-24 text-center">
                        <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Disahkan Oleh (Ketua),</p>
                        <div class="pt-4 border-t-2 border-zinc-900 font-black text-sm uppercase tracking-tighter">( ......................................... )</div>
                    </div>
                </div>
                <div class="mt-20 pt-10 border-t border-zinc-100 text-[8px] text-zinc-400 text-center leading-relaxed">
                    Dokumen ini diterbitkan secara elektronik oleh Sistem ERP Bengkel Onderdil.<br>
                    Validasi Digital ID: {{ strtoupper(bin2hex(random_bytes(8))) }} • Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Styles for Print & Custom Scrollbar -->
    <style>
        .custom-scrollbar::-webkit-scrollbar { height: 6px; width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e4e4e7; border-radius: 10px; }

        @media print {
            nav, aside, footer, header, .flux-sidebar, .flux-header, .print\:hidden, [data-flux-sidebar], [data-flux-header] {
                display: none !important;
            }
            body { background: white !important; color: black !important; margin: 0 !important; padding: 0 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            main { margin: 0 !important; padding: 0 !important; width: 100% !important; display: block !important; }
            @page { size: A4 portrait; margin: 1cm; }
            .rounded-[2.5rem], .rounded-[2rem], .rounded-3xl, .rounded-2xl { border-radius: 0 !important; }
            .shadow-2xl, .shadow-xl, .shadow-sm { box-shadow: none !important; }
            .border { border-color: #f4f4f5 !important; }
            .bg-zinc-900 { background-color: #000000 !important; color: white !important; }
            .bg-zinc-50 { background-color: #f9fafb !important; }
            .text-blue-600 { color: #1e40af !important; }
            .text-red-600 { color: #991b1b !important; }
            .text-emerald-600 { color: #065f46 !important; }
        }
    </style>
</div>