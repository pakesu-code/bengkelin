<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Collective Payroll System
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Proses pembayaran gaji pengurus, staf, dan petugas kasir secara massal dalam satu langkah efisien.
            </flux:subheading>
        </div>
        <div class="relative z-10">
            <span class="px-4 py-1 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-[10px] font-black rounded-full uppercase border border-blue-100 dark:border-blue-900/30 shadow-sm">
                Payroll Processing Mode
            </span>
        </div>
    </div>

    <!-- Configuration Panel (Filters & Defaults) -->
    <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 items-end">
            <flux:select wire:model.live="month" label="Bulan Penggajian">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}">{{ Carbon\Carbon::create(null, $m)->translatedFormat('F') }}</option>
                @endforeach
            </flux:select>

            <flux:input wire:model.live="year" type="number" label="Tahun Buku" class="font-bold" />

            <flux:input 
                wire:model="default_amount" 
                type="number" 
                label="Nominal Default" 
                prefix="Rp" 
                icon="banknotes"
                class="font-mono font-bold text-emerald-600 dark:text-emerald-400" 
            />

            <flux:select wire:model="target_account" label="Sumber Dana (Kredit)">
                <option value="101.01">101.01 Kas Bengkel</option>
                <option value="101.02">101.02 Bank BCA</option>
            </flux:select>

            <flux:button wire:click="applyDefaultAmount" variant="ghost" class="w-full font-bold border border-zinc-200 dark:border-zinc-700 h-10 rounded-xl hover:bg-blue-50 dark:hover:bg-blue-900/10" icon="arrow-path-rounded-square">
                Isi Semua
            </flux:button>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-[2rem] overflow-hidden shadow-sm">
        <!-- Table Toolbar -->
        <div class="p-6 bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3 bg-white dark:bg-zinc-900 px-4 py-2 rounded-2xl border border-zinc-200 dark:border-zinc-700 shadow-sm">
                    <input type="checkbox" wire:model.live="selectAll" id="selectAll" class="rounded border-zinc-300 text-blue-600 w-4 h-4 cursor-pointer focus:ring-blue-500">
                    <label for="selectAll" class="text-xs font-black uppercase tracking-widest text-zinc-500 cursor-pointer">Pilih Staf Belum Digaji</label>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-blue-500 animate-pulse"></span>
                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">
                        {{ count($selectedMembers) }} Staf Terpilih
                    </span>
                </div>
            </div>

            <flux:button 
                wire:click="save" 
                variant="primary" 
                :disabled="count($selectedMembers) === 0" 
                class="w-full md:w-auto h-12 px-8 font-black uppercase tracking-widest shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all" 
                icon="paper-airplane" 
                wire:confirm="Konfirmasi pembayaran gaji kolektif untuk staf yang dipilih? Aksi ini akan mencatat beban gaji di pembukuan otomatis.">
                Eksekusi Gaji ({{ count($selectedMembers) }})
            </flux:button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-zinc-50 dark:bg-zinc-800 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b">
                    <tr>
                        <th class="px-6 py-5 w-12 text-center"></th>
                        <th class="px-6 py-5">Nama Staf / Identitas</th>
                        <th class="px-6 py-5 hidden md:table-cell">Jabatan (Role)</th>
                        <th class="px-6 py-5 text-center">Status</th>
                        <th class="px-6 py-5 text-right min-w-[180px] md:w-64">Nominal Gaji (Net)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($members as $member)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group {{ $member->has_paid_period ? 'bg-emerald-50/20 dark:bg-emerald-900/5' : '' }}">
                            <td class="px-6 py-5 text-center">
                                @if($member->has_paid_period)
                                    <div class="flex items-center justify-center w-5 h-5 rounded-full bg-emerald-500 text-white shadow-sm mx-auto">
                                        <flux:icon name="check" class="w-3 h-3" variant="mini" />
                                    </div>
                                @else
                                    <input type="checkbox" wire:model.live="selectedMembers" value="{{ $member->id }}" class="rounded border-zinc-300 text-blue-600 w-5 h-5 cursor-pointer focus:ring-blue-500">
                                @endif
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-xs font-black text-zinc-400 shadow-inner group-hover:bg-blue-600 group-hover:text-white transition-all shrink-0">
                                        {{ substr($member->name ?? '?', 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-black text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 transition-colors uppercase tracking-tight truncate {{ $member->has_paid_period ? 'opacity-40' : '' }}">
                                            {{ $member->name }}
                                        </div>
                                        <!-- Role muncul di bawah nama pada mobile -->
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-[9px] font-mono text-zinc-400 font-bold uppercase tracking-tighter">{{ $member->email }}</span>
                                            <span class="md:hidden px-1.5 py-0.5 text-[8px] font-black rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-500 border border-zinc-200 dark:border-zinc-700 uppercase">
                                                {{ str_replace('_', ' ', $member->role ?? '-') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 hidden md:table-cell">
                                <span class="px-2.5 py-1 text-[9px] font-black rounded-full border border-zinc-200 bg-zinc-50 text-zinc-500 dark:bg-zinc-800 dark:border-zinc-700 uppercase tracking-tighter whitespace-nowrap">
                                    {{ str_replace('_', ' ', $member->role ?? '-') }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if($member->has_paid_period)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 text-[9px] font-black rounded-full uppercase border border-emerald-100 dark:border-emerald-900/30">
                                        <flux:icon name="check-circle" variant="solid" class="w-3 h-3 shrink-0" /> <span class="hidden sm:inline">TERBAYAR</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-[9px] font-black rounded-full uppercase border border-red-100 dark:border-red-900/30 animate-pulse tracking-tighter">
                                        <flux:icon name="clock" variant="mini" class="w-3 h-3 shrink-0" /> <span class="hidden sm:inline">BELUM</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-right">
                                @if(!$member->has_paid_period)
                                    <div class="relative group/input max-w-[200px] ml-auto">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-zinc-400 text-[9px] font-bold">Rp</div>
                                        <input 
                                            wire:model="salaryAmounts.{{ $member->id }}" 
                                            type="number" 
                                            class="w-full pl-8 pr-3 py-2.5 bg-zinc-50 dark:bg-zinc-950 border-zinc-200 dark:border-zinc-800 rounded-xl text-right font-mono font-black text-sm text-blue-600 dark:text-blue-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-inner" 
                                            placeholder="0" 
                                        />
                                    </div>
                                @else
                                    <div class="flex flex-col items-end">
                                        <div class="font-mono font-black text-zinc-300 dark:text-zinc-700 text-sm">SETTLED</div>
                                        <div class="text-[8px] text-zinc-400 font-bold uppercase tracking-widest mt-1 hidden sm:block">Automatic Journal Entry</div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-32 text-center">
                                <div class="flex flex-col items-center justify-center opacity-20">
                                    <flux:icon name="user-group" class="w-16 h-16 mb-4" variant="solid" />
                                    <p class="font-black uppercase tracking-[0.2em] text-xs">Tidak ada staf aktif terdeteksi</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Security & Audit Info Footer -->
    <div class="p-6 bg-zinc-50 dark:bg-zinc-800/30 rounded-[2rem] border border-zinc-100 dark:border-zinc-800 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/20 text-blue-600 rounded-2xl flex items-center justify-center shadow-inner border border-blue-100 dark:border-blue-800">
            <flux:icon name="shield-check" variant="mini" />
        </div>
        <div>
            <h4 class="font-black text-zinc-900 dark:text-zinc-100 text-xs uppercase tracking-tight">Financial Integrity Verified</h4>
            <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest mt-0.5 leading-relaxed">
                Setiap penggajian yang dieksekusi akan otomatis menjurnal: <b>Debit Beban Gaji (503.xx)</b> dan <b>Kredit Akun Kas/Bank</b> yang dipilih.
            </p>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</div>