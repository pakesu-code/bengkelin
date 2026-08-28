<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden print:hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Commission & Productivity Report
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Rekapitulasi pendapatan bagi hasil staf pelaksana berdasarkan performa layanan jasa.
            </flux:subheading>
        </div>
        <div class="relative z-10">
            <flux:button icon="printer" variant="ghost" onclick="window.print()" class="font-bold border border-zinc-200 dark:border-zinc-800 shadow-sm">
                Cetak Laporan
            </flux:button>
        </div>
    </div>

    <!-- Filter Section (Hidden on Print) -->
    <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm print:hidden">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-end">
            <flux:input wire:model.live="dateStart" type="date" label="Mulai Tanggal" />
            <flux:input wire:model.live="dateEnd" type="date" label="Sampai Tanggal" />
            
            <flux:select wire:model.live="selectedExecutor" label="Filter Petugas">
                <option value="">Semua Petugas</option>
                @foreach($executors as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                @endforeach
            </flux:select>

            <div class="flex items-center gap-3 h-10 px-2">
                <flux:icon name="information-circle" class="w-5 h-5 text-zinc-400" />
                <p class="text-[10px] text-zinc-500 leading-tight font-medium">
                    Menghitung transaksi jasa yang memiliki <b>Executor</b> aktif.
                </p>
            </div>
        </div>
    </div>

    <!-- Header Khusus Cetak (Only Visible on Print) -->
    <div class="hidden print:block mb-8 border-b-4 border-zinc-900 pb-8">
        <div class="flex justify-between items-start">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-zinc-900 flex items-center justify-center rounded-2xl text-white font-black text-3xl shadow-xl">K</div>
                <div>
                    <h1 class="text-3xl font-black uppercase tracking-tighter leading-none text-zinc-900">Bengkel Onderdil</h1>
                    <p class="text-[11px] text-zinc-500 uppercase font-black tracking-[0.4em] mt-2">Laporan Rekapitulasi Komisi Staf Pelaksana</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs font-black uppercase tracking-widest text-zinc-400 mb-1">Periode Laporan</p>
                <p class="text-xl font-black uppercase">{{ \Carbon\Carbon::parse($dateStart)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($dateEnd)->translatedFormat('d M Y') }}</p>
                <p class="text-[9px] text-zinc-400 font-mono mt-2 uppercase tracking-tighter">Waktu Cetak: {{ now()->translatedFormat('d F Y H:i') }}</p>
            </div>
        </div>
    </div>

    <!-- Report Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm overflow-hidden print:border-none print:shadow-none">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b print:bg-zinc-100 print:text-zinc-900">
                    <tr>
                        <th class="px-6 py-5">Nama Petugas Pelaksana</th>
                        <th class="px-6 py-5 text-center">Volume Pekerjaan</th>
                        <th class="px-6 py-5 text-right">Total Akumulasi Komisi</th>
                        <th class="px-6 py-5 text-center print:hidden">Status Payroll</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 print:divide-zinc-200">
                    @forelse($report as $data)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group print:break-inside-avoid">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-xs font-black text-zinc-400 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-inner">
                                        {{ substr($data->executor_name, 0, 2) }}
                                    </div>
                                    <div class="font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight group-hover:text-blue-600 transition-colors print:text-[11px]">
                                        {{ $data->executor_name }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl font-mono text-xs font-black bg-zinc-50 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 border border-zinc-100 dark:border-zinc-700 shadow-inner">
                                    {{ $data->total_jobs }}
                                    <span class="text-[9px] font-normal uppercase opacity-60">Jobs</span>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="font-mono font-black text-emerald-600 dark:text-emerald-400 text-lg tracking-tighter">
                                    Rp {{ number_format($data->total_commission, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center print:hidden">
                                <span class="px-3 py-1 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 text-[9px] font-black rounded-full uppercase border border-blue-100 dark:border-blue-800 shadow-sm">
                                    Pending Payout
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-24 text-center text-zinc-400 font-medium uppercase tracking-widest text-xs">
                                <flux:icon name="magnifying-glass" class="mx-auto w-12 h-12 mb-4 opacity-10" />
                                Tidak ada data komisi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($report->count() > 0)
                    <tfoot class="bg-zinc-900 text-white dark:bg-black border-t border-zinc-800 print:bg-zinc-200 print:text-zinc-900">
                        <tr>
                            <td colspan="2" class="px-6 py-6 text-right uppercase tracking-[0.2em] text-[10px] opacity-70 font-black">Total Pengeluaran Komisi Kolektif</td>
                            <td class="px-6 py-6 text-right font-mono text-2xl font-black text-blue-400 tracking-tighter print:text-lg">
                                Rp {{ number_format($report->sum('total_commission'), 0, ',', '.') }}
                            </td>
                            <td class="print:hidden"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- Signature Section (Only Visible on Print) -->
    <div class="hidden print:block mt-16">
        <div class="grid grid-cols-2 gap-20">
            <div class="space-y-20">
                <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Dibuat Oleh (Admin/Kasir),</p>
                <div class="pt-4 border-t border-zinc-900 w-full text-center font-black text-sm uppercase tracking-tight">{{ auth()->user()->name }}</div>
            </div>
            <div class="space-y-20">
                <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 text-right">Otorisasi Keuangan,</p>
                <div class="pt-4 border-t border-zinc-900 w-full text-center font-black text-sm uppercase tracking-tight">( ......................................... )</div>
            </div>
        </div>
        <div class="mt-20 pt-8 border-t border-zinc-100 text-[8px] text-zinc-400 text-center leading-relaxed font-medium">
            Dokumen ini dihasilkan secara otomatis oleh Sistem ERP Bengkel Onderdil.<br>
            Security Hash: {{ strtoupper(bin2hex(random_bytes(8))) }}
        </div>
    </div>

    <style>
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
            .rounded-[2.5rem], .rounded-[2rem], .rounded-3xl, .rounded-2xl { border-radius: 0 !important; }
            .shadow-sm, .shadow-xl, .shadow-2xl { box-shadow: none !important; }
            table { width: 100% !important; border-collapse: collapse !important; }
            th, td { border-bottom: 1px solid #e4e4e7 !important; padding: 12px 10px !important; }
            th { background-color: #f4f4f5 !important; color: #18181b !important; font-weight: 900 !important; }
            .bg-zinc-900 { background-color: #000000 !important; color: white !important; }
        }
    </style>
</div>