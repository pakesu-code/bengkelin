<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Financial Health Diagnostic
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Analisis mendalam rasio likuiditas, solvabilitas, dan profitabilitas berdasarkan standar akuntansi koperasi.
            </flux:subheading>
        </div>
        
        <div class="relative z-10 flex items-center gap-3 bg-zinc-50 dark:bg-zinc-800 p-2 rounded-2xl border border-zinc-100 dark:border-zinc-700 shadow-inner">
            <span class="text-[10px] font-black uppercase text-zinc-400 tracking-widest pl-2">Posisi Data:</span>
            <flux:input wire:model.live="dateEnd" type="date" class="font-black font-mono border-none bg-transparent focus:ring-0" />
        </div>
    </div>

    <!-- Ratios Grid: 4 Core KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- 1. Likuiditas -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col justify-between group hover:border-blue-400/50 transition-all duration-300">
            <div class="space-y-1">
                <div class="flex justify-between items-start">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner">
                        <flux:icon name="eye-dropper" variant="mini" />
                    </div>
                    <span class="text-[9px] font-black text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/40 px-2 py-0.5 rounded-lg border border-blue-100 dark:border-blue-800 uppercase">Liquidity</span>
                </div>
                <p class="text-[10px] font-black uppercase text-zinc-400 tracking-widest mt-4">Current Ratio</p>
                <div class="text-3xl font-black font-mono text-zinc-900 dark:text-zinc-100 tracking-tighter">{{ number_format($ratios['current_ratio'], 1) }}%</div>
            </div>
            <div class="mt-6">
                <div class="w-full bg-zinc-100 dark:bg-zinc-800 h-2 rounded-full overflow-hidden shadow-inner border border-zinc-50 dark:border-zinc-700">
                    <div class="bg-blue-600 h-full rounded-full transition-all duration-1000 shadow-lg" style="width: {{ min(100, $ratios['current_ratio'] / 2) }}%"></div>
                </div>
                <p class="text-[9px] text-zinc-500 mt-2 leading-relaxed font-medium">Target optimal > 200%. Mengukur kemampuan bayar kewajiban jangka pendek.</p>
            </div>
        </div>

        <!-- 2. Solvabilitas -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col justify-between group hover:border-orange-400/50 transition-all duration-300">
            <div class="space-y-1">
                <div class="flex justify-between items-start">
                    <div class="w-10 h-10 rounded-2xl bg-orange-50 dark:bg-orange-900/20 flex items-center justify-center text-orange-600 shadow-inner">
                        <flux:icon name="shield-check" variant="mini" />
                    </div>
                    <span class="text-[9px] font-black text-orange-600 dark:text-orange-400 bg-orange-50 dark:bg-orange-900/40 px-2 py-0.5 rounded-lg border border-orange-100 dark:border-orange-800 uppercase">Solvency</span>
                </div>
                <p class="text-[10px] font-black uppercase text-zinc-400 tracking-widest mt-4">Debt to Equity</p>
                <div class="text-3xl font-black font-mono text-zinc-900 dark:text-zinc-100 tracking-tighter">{{ number_format($ratios['debt_to_equity'], 1) }}%</div>
            </div>
            <div class="mt-6">
                <div class="w-full bg-zinc-100 dark:bg-zinc-800 h-2 rounded-full overflow-hidden shadow-inner border border-zinc-50 dark:border-zinc-700">
                    <div class="bg-orange-500 h-full rounded-full transition-all duration-1000 shadow-lg" style="width: {{ min(100, $ratios['debt_to_equity']) }}%"></div>
                </div>
                <p class="text-[9px] text-zinc-500 mt-2 leading-relaxed font-medium">Batas maksimal 100%. Kekuatan modal sendiri terhadap total hutang.</p>
            </div>
        </div>

        <!-- 3. Profitabilitas -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col justify-between group hover:border-emerald-400/50 transition-all duration-300">
            <div class="space-y-1">
                <div class="flex justify-between items-start">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600 shadow-inner">
                        <flux:icon name="arrow-trending-up" variant="mini" />
                    </div>
                    <span class="text-[9px] font-black text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/40 px-2 py-0.5 rounded-lg border border-emerald-100 dark:border-emerald-800 uppercase">Profitability</span>
                </div>
                <p class="text-[10px] font-black uppercase text-zinc-400 tracking-widest mt-4">Net Profit Margin</p>
                <div class="text-3xl font-black font-mono text-zinc-900 dark:text-zinc-100 tracking-tighter">{{ number_format($ratios['net_profit_margin'], 1) }}%</div>
            </div>
            <div class="mt-6">
                <div class="w-full bg-zinc-100 dark:bg-zinc-800 h-2 rounded-full overflow-hidden shadow-inner border border-zinc-50 dark:border-zinc-700">
                    <div class="bg-emerald-500 h-full rounded-full transition-all duration-1000 shadow-lg" style="width: {{ min(100, $ratios['net_profit_margin'] * 5) }}%"></div>
                </div>
                <p class="text-[9px] text-zinc-500 mt-2 leading-relaxed font-medium">Persentase SHU bersih yang dihasilkan dari total omzet pendapatan.</p>
            </div>
        </div>

        <!-- 4. ROI (High Impact Card) -->
        <div class="bg-zinc-900 text-white p-6 rounded-[2rem] shadow-2xl flex flex-col justify-between relative overflow-hidden group">
            <div class="absolute top-0 right-0 -mr-6 -mt-6 w-32 h-32 bg-primary-500/10 rounded-full blur-3xl group-hover:scale-125 transition-transform duration-700"></div>
            <div class="relative z-10 space-y-1">
                <div class="flex justify-between items-start">
                    <div class="w-10 h-10 rounded-2xl bg-white/5 flex items-center justify-center text-primary-400 shadow-inner border border-white/10 backdrop-blur-md">
                        <flux:icon name="presentation-chart-line" variant="mini" />
                    </div>
                    <span class="text-[9px] font-black text-primary-400 bg-primary-500/10 px-2 py-0.5 rounded-lg border border-primary-500/20 uppercase">Returns</span>
                </div>
                <p class="text-[10px] font-black uppercase text-zinc-500 tracking-widest mt-4">Return on Investment</p>
                <div class="text-3xl font-black font-mono text-white tracking-tighter">{{ number_format($ratios['roi'], 1) }}%</div>
            </div>
            <div class="mt-6 relative z-10">
                <div class="w-full bg-white/10 h-2 rounded-full overflow-hidden shadow-inner border border-white/5">
                    <div class="bg-primary-500 h-full rounded-full transition-all duration-1000 shadow-lg shadow-primary-500/50" style="width: {{ min(100, $ratios['roi'] * 4) }}%"></div>
                </div>
                <p class="text-[9px] text-zinc-400 mt-2 leading-relaxed font-medium uppercase tracking-tighter">Hasil atas investasi modal anggota.</p>
            </div>
        </div>
    </div>

    <!-- Main Visualizer: Composition Analysis -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Asset vs Liabilities Visualization (8 Columns) -->
        <div class="lg:col-span-8 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm flex flex-col relative overflow-hidden group">
            <div class="absolute bottom-0 right-0 -mr-8 -mb-8 w-40 h-40 bg-blue-500/5 rounded-full blur-3xl"></div>
            
            <div class="flex items-center gap-4 mb-10 border-b border-zinc-100 dark:border-zinc-800 pb-5">
                <div class="w-12 h-12 rounded-2xl bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-blue-600 shadow-inner">
                    <flux:icon name="magnifying-glass-plus" variant="mini" />
                </div>
                <div>
                    <flux:heading size="lg" class="font-black uppercase tracking-tight">Komposisi Aktiva vs Pasiva</flux:heading>
                    <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest mt-0.5">Struktur keseimbangan sumber dana</p>
                </div>
            </div>
            
            <div class="space-y-10 relative z-10 px-2">
                <!-- Row Aktiva -->
                <div class="space-y-3">
                    <div class="flex justify-between items-end">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-4 bg-blue-600 rounded-full"></span>
                            <span class="text-[11px] font-black uppercase text-zinc-500 tracking-widest">Total Harta (Aset)</span>
                        </div>
                        <span class="font-mono font-black text-zinc-900 dark:text-zinc-100 text-base">Rp {{ number_format($ratios['raw']['assets'], 0, ',', '.') }}</span>
                    </div>
                    <div class="h-10 w-full bg-zinc-50 dark:bg-zinc-950 rounded-2xl border border-zinc-100 dark:border-zinc-800 shadow-inner p-1.5">
                        <div class="h-full bg-blue-600 rounded-xl shadow-lg shadow-blue-500/20 transition-all duration-1000" style="width: 100%"></div>
                    </div>
                </div>

                <!-- Row Pasiva (Stacked Bar) -->
                <div class="space-y-3">
                    <div class="flex justify-between items-end">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-4 bg-orange-500 rounded-full"></span>
                            <span class="text-[11px] font-black uppercase text-zinc-500 tracking-widest">Dana Pihak Ketiga & Modal</span>
                        </div>
                        <span class="font-mono font-black text-zinc-900 dark:text-zinc-100 text-base">Rp {{ number_format($ratios['raw']['liabilities'] + $ratios['raw']['equity'], 0, ',', '.') }}</span>
                    </div>
                    <div class="h-10 w-full bg-zinc-50 dark:bg-zinc-950 rounded-2xl border border-zinc-100 dark:border-zinc-800 shadow-inner p-1.5 flex gap-1">
                        @php 
                            $totalPasiva = $ratios['raw']['liabilities'] + $ratios['raw']['equity'];
                            $debtPct = $totalPasiva > 0 ? ($ratios['raw']['liabilities'] / $totalPasiva) * 100 : 0;
                            $equityPct = 100 - $debtPct;
                        @endphp
                        <div class="h-full bg-orange-500 rounded-l-xl rounded-r-sm flex items-center justify-center text-[9px] font-black text-white uppercase tracking-tighter shadow-lg transition-all duration-1000" style="width: {{ $debtPct }}%">
                            {{ round($debtPct) }}% HUTANG
                        </div>
                        <div class="h-full bg-indigo-600 rounded-r-xl rounded-l-sm flex items-center justify-center text-[9px] font-black text-white uppercase tracking-tighter shadow-lg transition-all duration-1000" style="width: {{ $equityPct }}%">
                            {{ round($equityPct) }}% MODAL
                        </div>
                    </div>
                    <div class="flex justify-center gap-8 pt-2">
                         <div class="flex items-center gap-2">
                             <div class="w-2 h-2 rounded-full bg-orange-500"></div>
                             <span class="text-[9px] font-bold text-zinc-400 uppercase tracking-widest">Kewajiban</span>
                         </div>
                         <div class="flex items-center gap-2">
                             <div class="w-2 h-2 rounded-full bg-indigo-600"></div>
                             <span class="text-[9px] font-bold text-zinc-400 uppercase tracking-widest">Ekuitas + SHU</span>
                         </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analysis & Recommendations (4 Columns) -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <div class="bg-zinc-50 dark:bg-zinc-800/50 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-700 h-full flex flex-col group">
                <flux:heading size="lg" class="mb-6 font-black uppercase tracking-tight">Financial Health Status</flux:heading>
                
                <div class="space-y-6 flex-1">
                    <!-- Status Likuiditas -->
                    <div class="p-4 bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-100 dark:border-zinc-800 shadow-sm flex gap-4 transition-transform group-hover:-translate-y-1">
                        <div class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center {{ $ratios['current_ratio'] >= 200 ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-orange-50 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400' }}">
                            <flux:icon name="{{ $ratios['current_ratio'] >= 200 ? 'check-circle' : 'exclamation-circle' }}" variant="solid" class="w-5 h-5" />
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-900 dark:text-white leading-tight">Likuiditas</p>
                            <p class="text-[11px] text-zinc-500 leading-snug">
                                @if($ratios['current_ratio'] >= 200)
                                    <b>Sangat Aman.</b> Cadangan kas memadai untuk kewajiban segera.
                                @else
                                    <b>Monitor Ketat.</b> Dana lancar cukup terbatas untuk operasional.
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Status Solvabilitas -->
                    <div class="p-4 bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-100 dark:border-zinc-800 shadow-sm flex gap-4 transition-transform group-hover:-translate-y-1">
                        <div class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center {{ $ratios['debt_to_equity'] <= 50 ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400' }}">
                            <flux:icon name="{{ $ratios['debt_to_equity'] <= 50 ? 'check-circle' : 'exclamation-triangle' }}" variant="solid" class="w-5 h-5" />
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-900 dark:text-white leading-tight">Solvabilitas</p>
                            <p class="text-[11px] text-zinc-500 leading-snug">
                                @if($ratios['debt_to_equity'] <= 50)
                                    <b>Struktur Kuat.</b> Koperasi didominasi oleh modal anggota.
                                @else
                                    <b>Risiko Hutang.</b> Ketergantungan pada dana luar cukup tinggi.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-zinc-200 dark:border-zinc-700">
                    <div class="flex items-center gap-2 text-zinc-400">
                        <flux:icon name="shield-check" variant="mini" class="w-4 h-4" />
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] leading-none">Automated Intelligence Audit</span>
                    </div>
                    <p class="text-[8px] text-zinc-400 mt-2 leading-relaxed">
                        Analisis diagnostik ini dihasilkan secara otomatis berdasarkan Standar Operasional Manajemen Koperasi (SOM) Nasional Indonesia.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Extra Disclaimer/Info Footer -->
    <div class="p-6 bg-zinc-900 dark:bg-black rounded-[2.5rem] flex items-center gap-4 border border-zinc-800 shadow-2xl relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-transparent"></div>
        <div class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center text-zinc-500 shadow-inner border border-white/5 relative z-10">
            <flux:icon name="information-circle" variant="mini" />
        </div>
        <div class="relative z-10">
            <h4 class="font-black text-white text-xs uppercase tracking-tight leading-none">Interpretasi Data</h4>
            <p class="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mt-1.5">Angka rasio di atas merefleksikan performa unit konsolidasi (Toko, Kantin, Jasa, & SP).</p>
        </div>
    </div>
</div>