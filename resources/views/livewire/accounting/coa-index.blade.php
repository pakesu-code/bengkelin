<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Chart of Accounts (COA)
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Struktur klasifikasi akun standar pembukuan untuk seluruh unit bisnis koperasi.
            </flux:subheading>
        </div>
        <div class="relative z-10 w-full md:w-auto">
            <flux:button wire:click="create" variant="primary" icon="plus" class="w-full md:w-auto font-bold bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg transition-transform active:scale-95">
                Tambah Akun Baru
            </flux:button>
        </div>
    </div>

    <!-- Responsive Groups Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
        @foreach($accounts as $type => $group)
            <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm overflow-hidden flex flex-col group hover:shadow-xl transition-all duration-300">
                <!-- Group Header -->
                <div class="px-6 py-4 bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800 flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-4 bg-blue-600 rounded-full"></div>
                        <flux:heading size="sm" class="uppercase font-black tracking-[0.2em] text-zinc-500 dark:text-zinc-400">
                            {{ $type }}
                        </flux:heading>
                    </div>
                    <span class="text-[10px] font-black text-zinc-300 uppercase tracking-tighter">{{ count($group) }} Accounts</span>
                </div>
                
                <!-- Table in Card -->
                <div class="flex-1 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <tbody class="divide-y divide-zinc-50 dark:divide-zinc-800">
                            @foreach($group as $acc)
                                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800 transition-colors">
                                    <td class="px-6 py-4 w-24">
                                        <span class="font-mono text-xs font-black text-zinc-400 dark:text-zinc-600 bg-zinc-100 dark:bg-zinc-900/50 px-2 py-0.5 rounded-lg border border-zinc-200 dark:border-zinc-700 shadow-inner">
                                            {{ $acc->code }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="font-bold text-zinc-900 dark:text-zinc-100 text-sm leading-tight uppercase tracking-tight group-hover:text-blue-600 transition-colors">
                                            {{ $acc->name }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wider border {{ $acc->normal_balance == 'DEBIT' ? 'bg-blue-50 text-blue-700 border-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:border-blue-900/30' : 'bg-emerald-50 text-emerald-700 border-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:border-emerald-900/30' }}">
                                            {{ $acc->normal_balance }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Empty State -->
    @if($accounts->isEmpty())
        <div class="py-32 flex flex-col items-center justify-center text-center opacity-30">
            <flux:icon name="book-open" class="w-20 h-20 mb-6" />
            <h3 class="text-xl font-black uppercase tracking-widest">Belum Ada Akun</h3>
            <p class="text-sm font-medium mt-1">Silakan klik tombol tambah untuk menyusun struktur pembukuan.</p>
        </div>
    @endif

    <!-- Modal Form (Premium Financial UI) -->
    <flux:modal wire:model="showModal" class="w-full max-w-lg mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                     <flux:icon name="list-bullet" class="w-8 h-8" />
                </div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">Registrasi Akun Baru</flux:heading>
                    <flux:subheading class="font-medium text-xs">Pastikan penomoran akun sesuai dengan standar akuntansi koperasi.</flux:subheading>
                </div>
            </div>

            <form wire:submit.prevent="save" class="space-y-6">
                <!-- Code & Type (Adaptive Grid) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <flux:input 
                            wire:model="code" 
                            label="Nomor Kode Akun" 
                            placeholder="Contoh: 101.01" 
                            class="font-mono font-black text-blue-600 dark:text-blue-400 text-lg h-12"
                        />
                    </div>
                    <div class="space-y-2">
                        <flux:select wire:model="type" label="Tipe Laporan">
                            <option value="">Pilih Tipe...</option>
                            <flux:select.option value="ASSET">ASSET (Harta)</flux:select.option>
                            <flux:select.option value="LIABILITY">LIABILITY (Kewajiban)</flux:select.option>
                            <flux:select.option value="EQUITY">EQUITY (Modal)</flux:select.option>
                            <flux:select.option value="REVENUE">REVENUE (Pendapatan)</flux:select.option>
                            <flux:select.option value="EXPENSE">EXPENSE (Beban)</flux:select.option>
                        </flux:select>
                    </div>
                </div>

                <flux:input 
                    wire:model="name" 
                    label="Label Nama Akun" 
                    placeholder="Contoh: Kas Kecil Operasional" 
                    class="font-bold uppercase tracking-tight h-12"
                />

                <!-- Normal Balance & Info (Adaptive Grid) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    <flux:select wire:model="normal_balance" label="Arah Saldo Normal">
                        <flux:select.option value="DEBIT">Debit</flux:select.option>
                        <flux:select.option value="CREDIT">Kredit</flux:select.option>
                    </flux:select>

                    <div class="p-5 bg-zinc-50 dark:bg-zinc-800 rounded-2xl border border-zinc-100 dark:border-zinc-700 text-[10px] text-zinc-500 leading-relaxed shadow-inner group transition-all hover:border-blue-400/30">
                        <flux:icon name="information-circle" variant="mini" class="inline-block mr-1 text-blue-500" />
                        Arah saldo menentukan perilaku penambahan nilai di Buku Besar. Pastikan aset/beban berposisi DEBIT.
                    </div>
                </div>

                <!-- Action Buttons (Responsive Stack) -->
                <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:button wire:click="$set('showModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="flex-[2] py-2 font-black rounded-2xl shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                        Publikasikan Akun
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>