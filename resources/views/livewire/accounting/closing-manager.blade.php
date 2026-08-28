<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-slate-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-slate-700 to-zinc-900 dark:from-zinc-100 dark:to-zinc-500 bg-clip-text text-transparent">
                Accounting Period Lock
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Kunci periode transaksi secara permanen untuk menjamin integritas laporan keuangan yang telah diaudit.
            </flux:subheading>
        </div>
        <div class="relative z-10">
            <div class="w-14 h-14 rounded-2xl bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-zinc-400 shadow-inner border border-zinc-100 dark:border-zinc-700">
                <flux:icon name="lock-closed" variant="mini" />
            </div>
        </div>
    </div>

    <!-- Execution Panel -->
    <div class="bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden group">
        <div class="absolute top-0 right-0 -mr-6 -mt-6 w-24 h-24 bg-red-500/5 rounded-full blur-2xl group-hover:bg-red-500/10 transition-all duration-700"></div>
        
        <div class="mb-8 border-b border-zinc-100 dark:border-zinc-800 pb-5">
            <flux:heading size="lg" class="font-black uppercase tracking-tight">Eksekusi Tutup Buku</flux:heading>
            <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest mt-0.5">Finalization & Ledger Protection</p>
        </div>

        <form wire:submit.prevent="processClosing" class="space-y-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-end">
                <flux:select wire:model="selectedMonth" label="Bulan Target">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}">{{ Carbon\Carbon::create(null, $m)->translatedFormat('F') }}</option>
                    @endforeach
                </flux:select>

                <flux:input wire:model="selectedYear" type="number" label="Tahun Buku" class="font-black font-mono" />

                <div class="lg:col-span-1">
                    <flux:input wire:model="notes" label="Catatan Audit (Opsional)" placeholder="E.g. Laporan Tahunan Disetujui" />
                </div>

                <flux:button 
                    type="submit" 
                    variant="primary" 
                    icon="lock-closed" 
                    class="w-full py-2 font-black uppercase tracking-widest shadow-xl shadow-red-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all"
                    wire:confirm="PERINGATAN KRITIS: Mengunci periode akan mematikan fitur edit/hapus transaksi untuk bulan tersebut secara permanen. Tindakan ini tidak dapat dibatalkan. Lanjutkan?">
                    Kunci Periode
                </flux:button>
            </div>

            <!-- Danger Alert Box -->
            <div class="p-5 bg-red-50 dark:bg-red-900/10 rounded-3xl border border-red-100 dark:border-red-900/30 flex gap-4 animate-pulse">
                <flux:icon name="exclamation-triangle" variant="solid" class="w-6 h-6 shrink-0 text-red-600 dark:text-red-500" />
                <div class="space-y-1">
                    <p class="text-xs font-black uppercase tracking-tight text-red-800 dark:text-red-400">Prosedur Penguncian Database</p>
                    <p class="text-[10px] leading-relaxed text-red-700/80 dark:text-red-400/60 font-medium">
                        Setelah dieksekusi, sistem akan menolak seluruh permintaan penulisan data (Jurnal Baru, Update, atau Delete) yang memiliki tanggal di dalam periode terpilih. Pastikan seluruh rekonsiliasi bank dan stok telah selesai.
                    </p>
                </div>
            </div>
        </form>
    </div>

    <!-- History Log Table -->
    <div class="space-y-4">
        <div class="flex items-center justify-between px-2">
            <flux:heading size="lg" icon="clock" class="font-black uppercase tracking-tighter">Log Riwayat Penutupan</flux:heading>
            <span class="text-[10px] font-black uppercase text-zinc-400 tracking-widest bg-zinc-100 dark:bg-zinc-800 px-3 py-1 rounded-full border border-zinc-200 dark:border-zinc-700 shadow-sm">
                Immutable Records
            </span>
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                        <tr>
                            <th class="px-6 py-5">Periode Laporan</th>
                            <th class="px-6 py-5">Waktu Eksekusi</th>
                            <th class="px-6 py-5 text-center">Oleh (Validator)</th>
                            <th class="px-6 py-5">Catatan Audit</th>
                            <th class="px-6 py-5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse($history as $item)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight group-hover:text-blue-600 transition-colors text-base leading-none">
                                        {{ $item->period_name }}
                                    </div>
                                    <div class="text-[9px] font-bold text-zinc-400 mt-1 uppercase tracking-tighter">Fiscal Period Lock</div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="font-bold text-zinc-600 dark:text-zinc-400 text-xs">{{ $item->closed_at->translatedFormat('d M Y') }}</div>
                                    <div class="text-[10px] font-mono text-zinc-400 mt-0.5">{{ $item->closed_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <div class="flex flex-col items-center gap-1.5">
                                        <div class="w-8 h-8 rounded-lg bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-[10px] font-black text-zinc-400 shadow-inner group-hover:bg-zinc-900 group-hover:text-white dark:group-hover:bg-white dark:group-hover:text-black transition-all">
                                            {{ substr($item->user->name, 0, 1) }}
                                        </div>
                                        <span class="text-[10px] font-bold text-zinc-500 uppercase tracking-tighter">{{ $item->user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 max-w-xs">
                                    <div class="text-xs text-zinc-400 truncate group-hover:text-zinc-600 dark:group-hover:text-zinc-300 transition-colors" title="{{ $item->notes }}">
                                        "{{ $item->notes ?: 'Proses tutup buku standar tanpa catatan tambahan.' }}"
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 text-[9px] font-black rounded-full uppercase border border-red-100 dark:border-red-900/30 shadow-sm">
                                        <flux:icon name="lock-closed" variant="solid" class="w-3 h-3" /> Locked
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-24 text-center">
                                    <div class="flex flex-col items-center justify-center opacity-20">
                                        <flux:icon name="lock-closed" class="w-16 h-16 mb-4" />
                                        <p class="font-black uppercase tracking-[0.2em] text-xs">Belum ada periode terkunci</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>