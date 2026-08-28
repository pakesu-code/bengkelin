<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Account Opening Balance
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Inisialisasi saldo kas dan rekening bank untuk memulai pembukuan pada sistem ERP.
            </flux:subheading>
        </div>
        <div class="relative z-10">
            <flux:button wire:click="create" variant="primary" icon="plus" class="font-black uppercase tracking-widest bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg">
                Input Saldo Awal
            </flux:button>
        </div>
    </div>

    <!-- History Table -->
    <div class="space-y-4">
        <flux:heading size="lg" icon="clock" class="font-black uppercase tracking-tighter px-2">Log Inisialisasi Saldo</flux:heading>
        
        <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b">
                        <tr>
                            <th class="px-6 py-5">Tanggal Buku</th>
                            <th class="px-6 py-5">Nama Akun</th>
                            <th class="px-6 py-5 text-right">Saldo Disuntikkan</th>
                            <th class="px-6 py-5">Keterangan</th>
                            <th class="px-6 py-5 text-center">Status Jurnal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse($history as $item)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                                <td class="px-6 py-5 font-mono text-xs font-bold text-zinc-900 dark:text-zinc-100 uppercase">
                                    {{ $item->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-5">
                                    <div class="font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-tight group-hover:text-blue-600 transition-colors">
                                        {{ explode(': ', explode('. ', $item->notes)[0] ?? '')[1] ?? 'Akun Kas' }}
                                    </div>
                                    <div class="text-[9px] font-mono text-zinc-400 mt-0.5">REF: {{ $item->invoice_code }}</div>
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <div class="font-mono font-black text-emerald-600 dark:text-emerald-400 text-base">
                                        Rp {{ number_format($item->final_amount, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="px-6 py-5 max-w-xs truncate text-zinc-500 text-xs">
                                    {{ explode(' [', $item->notes)[0] }}
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 text-[9px] font-black rounded-full uppercase border border-emerald-100 dark:border-emerald-900/30">
                                        <flux:icon name="check-circle" variant="solid" class="w-3 h-3" /> Balanced
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-24 text-center text-zinc-400 font-medium uppercase tracking-widest text-xs">
                                    <flux:icon name="magnifying-glass" class="mx-auto w-12 h-12 mb-4 opacity-10" />
                                    Belum ada inisialisasi saldo awal.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL FORM (FIXED RESPONSIVE) -->
    <flux:modal wire:model="showModal" class="w-full max-w-lg mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                    <flux:icon name="building-library" class="w-8 h-8" />
                </div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">Setup Saldo Awal</flux:heading>
                    <flux:subheading class="font-medium text-xs">Tentukan posisi keuangan awal untuk Kas dan Bank.</flux:subheading>
                </div>
            </div>

            <form wire:submit.prevent="save" class="space-y-6">
                <flux:select wire:model="account_id" label="Pilih Akun Kas/Bank">
                    <option value="">-- Cari Akun --</option>
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->code }} — {{ $acc->name }}</option>
                    @endforeach
                </flux:select>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input wire:model="amount" label="Nominal Saldo" type="number" icon="banknotes" prefix="Rp" class="font-mono font-black text-lg text-emerald-600" />
                    <flux:input wire:model="entry_date" label="Tanggal Pembukuan" type="date" />
                </div>

                <flux:textarea wire:model="notes" label="Catatan Tambahan" placeholder="Contoh: Saldo per audit 31 Des atau saldo pembukaan bank..." rows="2" class="text-sm" />

                <div class="p-5 bg-blue-50 dark:bg-blue-900/10 rounded-3xl border border-blue-100 dark:border-blue-900/30 text-[10px] text-blue-800 dark:text-blue-400 leading-relaxed flex gap-3">
                    <flux:icon name="information-circle" class="w-5 h-5 shrink-0" variant="solid" />
                    <p>
                        Sistem akan menjurnal otomatis: <br>
                        <b>(D) Akun Kas/Bank Terpilih</b> <br>
                        <b>(K) 301.01 - Modal Awal</b>
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:button wire:click="$set('showModal', false)" variant="ghost" class="flex-1 font-bold h-14 rounded-2xl uppercase tracking-widest text-[10px]">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="flex-[2] h-14 font-black rounded-2xl shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                        Simpan Saldo Awal
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>