<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section (Hidden on Print) -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden print:hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                General Ledger Assistant
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Pantau detil mutasi debet-kredit dan histori saldo berjalan untuk setiap akun buku besar.
            </flux:subheading>
        </div>
        
        <div class="relative z-10 w-full md:w-auto">
            <flux:button icon="printer" variant="ghost" onclick="window.print()" class="w-full md:w-auto font-bold border border-zinc-200 dark:border-zinc-800 shadow-sm">
                Cetak Buku Besar
            </flux:button>
        </div>
    </div>

    <!-- Filters Section (Hidden on Print) -->
    <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm print:hidden">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-end">
            <div class="lg:col-span-2">
                <flux:select wire:model.live="accountId" label="Pilih Akun Buku Besar">
                    @foreach($accounts as $acc)
                        <flux:select.option value="{{ $acc->id }}">{{ $acc->code }} — {{ $acc->name }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>
            <flux:input wire:model.live="dateStart" type="date" label="Dari Tanggal" />
            <flux:input wire:model.live="dateEnd" type="date" label="Sampai Tanggal" />
        </div>
    </div>

    @if($selectedAccount)
        <!-- Account Status Header (Visible on Print) -->
        <div class="hidden print:block mb-8 border-b-4 border-zinc-900 pb-8">
            <div class="flex justify-between items-start">
                <div class="flex items-center gap-6">
                    <div class="w-16 h-16 bg-zinc-900 flex items-center justify-center rounded-2xl text-white font-black text-3xl shadow-xl">K</div>
                    <div>
                        <h1 class="text-3xl font-black uppercase tracking-tighter leading-none text-zinc-900">Bengkel Onderdil</h1>
                        <p class="text-[11px] text-zinc-500 uppercase font-black tracking-[0.4em] mt-2">Laporan Buku Besar Pembantu (Subsidiary Ledger)</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs font-black uppercase tracking-widest text-zinc-400 mb-1">Periode Laporan</p>
                    <p class="text-xl font-black uppercase">{{ \Carbon\Carbon::parse($dateStart)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($dateEnd)->translatedFormat('d M Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Account Detail Banner -->
        <div class="bg-zinc-900 dark:bg-black p-8 rounded-[2.5rem] text-white shadow-2xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl group-hover:scale-125 transition-transform duration-700"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center border border-white/10 backdrop-blur-md shadow-inner text-blue-400">
                        <flux:icon name="book-open" class="w-8 h-8" />
                    </div>
                    <div>
                        <h3 class="text-2xl font-black uppercase tracking-tight leading-none">{{ $selectedAccount->name }}</h3>
                        <div class="flex items-center gap-3 mt-2">
                            <span class="text-xs font-mono font-black text-blue-400 bg-blue-400/10 px-2 py-0.5 rounded border border-blue-400/20 tracking-widest">{{ $selectedAccount->code }}</span>
                            <span class="text-[10px] font-black text-zinc-500 uppercase tracking-widest">Saldo Normal: {{ $selectedAccount->normal_balance }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="text-left md:text-right">
                    <p class="text-[10px] font-black text-zinc-500 uppercase tracking-[0.2em] mb-1">Saldo Akhir Berjalan</p>
                    <div class="text-4xl font-black font-mono text-white tracking-tighter">
                        <span class="text-sm font-bold text-zinc-600 mr-1 not-italic">Rp</span>{{ number_format(!empty($entries) && count($entries) > 0 ? $entries->last()->current_balance : $openingBalance, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Ledger Table -->
        <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm print:border-none print:shadow-none">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b print:bg-zinc-100 print:text-zinc-900">
                        <tr>
                            <th class="px-6 py-5">Tanggal</th>
                            <th class="px-6 py-5">Keterangan / Referensi</th>
                            <th class="px-6 py-5 text-right">Debit (-)</th>
                            <th class="px-6 py-5 text-right">Kredit (+)</th>
                            <th class="px-6 py-5 text-right">Saldo Berjalan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 print:divide-zinc-200">
                        <!-- Row: Saldo Awal -->
                        <tr class="bg-amber-50/30 dark:bg-amber-900/5 group">
                            <td class="px-6 py-5 font-mono text-zinc-400 text-xs">{{ date('d/m/Y', strtotime($dateStart)) }}</td>
                            <td class="px-6 py-5">
                                <div class="font-black text-zinc-800 dark:text-zinc-200 uppercase text-xs tracking-tight">Saldo Awal (Carry Over)</div>
                                <div class="text-[9px] text-zinc-400 font-medium mt-0.5">Saldo kumulatif dari periode sebelumnya</div>
                            </td>
                            <td class="px-6 py-5 text-right text-zinc-300">-</td>
                            <td class="px-6 py-5 text-right text-zinc-300">-</td>
                            <td class="px-6 py-5 text-right font-mono font-black text-zinc-900 dark:text-zinc-100 text-base">
                                Rp {{ number_format($openingBalance, 0, ',', '.') }}
                            </td>
                        </tr>

                        <!-- Rows: Mutasi -->
                        @forelse($entries as $entry)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group print:break-inside-avoid">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="font-bold text-zinc-900 dark:text-zinc-100 print:text-[10px]">{{ $entry->entry_date->translatedFormat('d/m/Y') }}</div>
                                    <div class="text-[10px] text-zinc-400 mt-1 font-medium group-hover:text-blue-500 transition-colors uppercase">{{ $entry->entry_date->translatedFormat('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-5 max-w-md">
                                    <div class="text-xs font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-tight group-hover:text-zinc-900 dark:group-hover:text-white transition-colors">
                                        {{ $entry->description }}
                                    </div>
                                    <div class="text-[10px] font-mono text-zinc-400 mt-1 font-bold tracking-tighter">
                                        Ref: {{ $entry->transaction->invoice_code ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-right whitespace-nowrap">
                                    <div class="font-mono font-bold text-sm {{ $entry->type == 'DEBIT' ? 'text-blue-600 dark:text-blue-400' : 'text-zinc-200 dark:text-zinc-800' }}">
                                        {{ $entry->type == 'DEBIT' ? number_format($entry->amount, 0, ',', '.') : '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-right whitespace-nowrap">
                                    <div class="font-mono font-bold text-sm {{ $entry->type == 'CREDIT' ? 'text-emerald-600 dark:text-emerald-400' : 'text-zinc-200 dark:text-zinc-800' }}">
                                        {{ $entry->type == 'CREDIT' ? number_format($entry->amount, 0, ',', '.') : '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-right whitespace-nowrap">
                                    <div class="font-mono font-black text-zinc-900 dark:text-zinc-100 text-base tracking-tighter">
                                        Rp {{ number_format($entry->current_balance, 0, ',', '.') }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-24 text-center text-zinc-400 font-medium">
                                    <flux:icon name="magnifying-glass" class="mx-auto w-12 h-12 mb-4 opacity-10" />
                                    <p class="font-black uppercase tracking-widest text-xs">Data Mutasi Kosong</p>
                                    <p class="text-[10px] mt-1 uppercase font-bold">Tidak ada aktivitas transaksi pada periode ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Signature Section (Only Visible on Print) -->
    <div class="hidden print:block mt-16">
        <div class="grid grid-cols-2 gap-20">
            <div class="space-y-20">
                <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Petugas Akuntansi,</p>
                <div class="pt-4 border-t border-zinc-900 w-full text-center font-black text-sm uppercase tracking-tight">{{ auth()->user()->name }}</div>
            </div>
            <div class="space-y-20">
                <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 text-right">Otorisasi Keuangan,</p>
                <div class="pt-4 border-t border-zinc-900 w-full text-center font-black text-sm uppercase tracking-tight">( ......................................... )</div>
            </div>
        </div>
        <div class="mt-20 pt-8 border-t border-zinc-100 text-[8px] text-zinc-400 text-center leading-relaxed font-medium">
            Dokumen ini diterbitkan secara elektronik oleh Sistem ERP Bengkel Onderdil sebagai salinan Buku Besar Pembantu yang sah.<br>
            Ledger Hash ID: {{ strtoupper(bin2hex(random_bytes(8))) }} • Dicetak pada: {{ now()->translatedFormat('d F Y H:i:s') }}
        </div>
    </div>

    <!-- Custom Style for Printing & Utilities -->
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e4e4e7; border-radius: 10px; }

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
                margin: 1.2cm;
            }
            .rounded-[2.5rem], .rounded-[2rem], .rounded-3xl, .rounded-2xl { border-radius: 0 !important; }
            .shadow-sm, .shadow-xl, .shadow-2xl { box-shadow: none !important; }
            table { width: 100% !important; border-collapse: collapse !important; }
            th, td { border-bottom: 1px solid #e4e4e7 !important; padding: 12px 10px !important; }
            th { background-color: #f4f4f5 !important; color: #18181b !important; font-weight: 900 !important; }
            .bg-zinc-900 { background-color: #000000 !important; color: white !important; }
            .text-blue-600 { color: #1e40af !important; }
            .text-emerald-600 { color: #065f46 !important; }
        }
    </style>
</div>