<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Payroll & Employee Management
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Kelola data pegawai, rincian gaji pokok & bonus, serta proses pembayaran gaji kolektif secara terstruktur.
            </flux:subheading>
        </div>
        
        <div class="relative z-10 flex gap-2 p-1.5 bg-zinc-100 dark:bg-zinc-800/80 rounded-2xl border border-zinc-200 dark:border-zinc-700">
            <button 
                wire:click="$set('activeTab', 'payroll')" 
                class="px-5 py-2.5 rounded-xl font-black text-xs uppercase tracking-wider transition-all {{ $activeTab === 'payroll' ? 'bg-white dark:bg-zinc-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white' }}"
            >
                Penggajian Kolektif
            </button>
            <button 
                wire:click="$set('activeTab', 'employees')" 
                class="px-5 py-2.5 rounded-xl font-black text-xs uppercase tracking-wider transition-all {{ $activeTab === 'employees' ? 'bg-white dark:bg-zinc-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white' }}"
            >
                Manajemen Pegawai
            </button>
            <button 
                wire:click="$set('activeTab', 'history')" 
                class="px-5 py-2.5 rounded-xl font-black text-xs uppercase tracking-wider transition-all {{ $activeTab === 'history' ? 'bg-white dark:bg-zinc-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white' }}"
            >
                Riwayat Gaji
            </button>
        </div>
    </div>

    <!-- TAB 1: PENGGAJIAN KOLEKTIF -->
    @if($activeTab === 'payroll')
        <!-- Configuration Panel (Filters & Defaults) -->
        <div class="bg-white dark:bg-zinc-900 p-6 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-end">
                <flux:select wire:model.live="month" label="Bulan Penggajian">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}">{{ Carbon\Carbon::create(null, $m)->translatedFormat('F') }}</option>
                    @endforeach
                </flux:select>

                <flux:input wire:model.live="year" type="number" label="Tahun Buku" class="font-bold" />

                <flux:select wire:model="target_account" label="Sumber Dana (Kredit)">
                    <option value="101.01">101.01 Kas Bengkel</option>
                    <option value="101.02">101.02 Bank BCA</option>
                </flux:select>

                <flux:button wire:click="applyDefaultSalariesAll" variant="ghost" class="w-full font-bold border border-zinc-200 dark:border-zinc-700 h-10 rounded-xl hover:bg-blue-50 dark:hover:bg-blue-900/10 text-xs uppercase tracking-wider" icon="arrow-path">
                    Muat Standard Gaji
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
                            {{ count($selectedMembers) }} Pegawai Terpilih
                        </span>
                    </div>
                </div>

                <flux:button 
                    wire:click="savePayroll" 
                    variant="primary" 
                    :disabled="count($selectedMembers) === 0" 
                    class="w-full md:w-auto h-12 px-8 font-black uppercase tracking-widest shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all" 
                    icon="paper-airplane" 
                    wire:confirm="Konfirmasi pembayaran gaji kolektif untuk pegawai yang dipilih? Aksi ini akan mencatat beban gaji 502.01 di pembukuan otomatis.">
                    Eksekusi Gaji ({{ count($selectedMembers) }})
                </flux:button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-zinc-50 dark:bg-zinc-800 text-[10px] uppercase font-black text-zinc-400 tracking-widest border-b">
                        <tr>
                            <th class="px-6 py-5 w-12 text-center"></th>
                            <th class="px-6 py-5">Nama Pegawai & Jabatan</th>
                            <th class="px-6 py-5">Rincian Standard (Pokok + Bonus)</th>
                            <th class="px-6 py-5 text-center">Status Periode</th>
                            <th class="px-6 py-5 text-right min-w-[200px]">Total Nominal Dibayarkan</th>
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
                                            <div class="flex items-center gap-2 mt-0.5">
                                                <span class="text-[10px] font-bold text-blue-600 dark:text-blue-400 uppercase tracking-wide">{{ $member->position_title ?: ucwords(str_replace('_', ' ', $member->role)) }}</span>
                                                <span class="text-[9px] text-zinc-400 font-medium">• {{ $member->bank_name ? $member->bank_name.' ('.$member->bank_account.')' : 'Tunai' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="text-xs font-semibold text-zinc-700 dark:text-zinc-300 flex items-center gap-3">
                                        <span>Pokok: <b class="font-mono text-zinc-900 dark:text-white">Rp {{ number_format($member->basic_salary, 0, ',', '.') }}</b></span>
                                        <span class="text-zinc-300 dark:text-zinc-700">|</span>
                                        <span>Bonus: <b class="font-mono text-emerald-600 dark:text-emerald-400">+Rp {{ number_format($member->bonus_allowance, 0, ',', '.') }}</b></span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    @if($member->has_paid_period)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 text-[9px] font-black rounded-full uppercase border border-emerald-100 dark:border-emerald-900/30">
                                            <flux:icon name="check-circle" variant="solid" class="w-3 h-3 shrink-0" /> <span>TERBAYAR</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-[9px] font-black rounded-full uppercase border border-red-100 dark:border-red-900/30 animate-pulse tracking-tighter">
                                            <flux:icon name="clock" variant="mini" class="w-3 h-3 shrink-0" /> <span>BELUM</span>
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
                                            <div class="font-mono font-black text-emerald-600 dark:text-emerald-400 text-sm">SETTLED</div>
                                            <div class="text-[8px] text-zinc-400 font-bold uppercase tracking-widest mt-0.5">Sudah Dijurnal</div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-32 text-center">
                                    <div class="flex flex-col items-center justify-center opacity-20">
                                        <flux:icon name="user-group" class="w-16 h-16 mb-4" variant="solid" />
                                        <p class="font-black uppercase tracking-[0.2em] text-xs">Tidak ada pegawai aktif terdeteksi</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 2: MANAJEMEN PEGAWAI & SALARY MASTER -->
    @if($activeTab === 'employees')
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="w-full md:w-96 relative">
                <flux:input 
                    wire:model.live.debounce.300ms="searchEmployee" 
                    placeholder="Cari nama pegawai, jabatan, atau email..." 
                    icon="magnifying-glass" 
                    class="bg-white dark:bg-zinc-900 rounded-2xl border-zinc-200 dark:border-zinc-800 shadow-sm"
                />
            </div>
            <flux:button wire:click="createEmployee" variant="primary" icon="plus" class="font-black bg-blue-600 hover:bg-blue-700 text-white border-none shadow-md w-full md:w-auto">
                Tambah Pegawai Baru
            </flux:button>
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                        <tr>
                            <th class="px-6 py-5">Pegawai & Kontak</th>
                            <th class="px-6 py-5">Role & Jabatan</th>
                            <th class="px-6 py-5 text-right">Gaji Pokok</th>
                            <th class="px-6 py-5 text-right">Bonus / Tunjangan</th>
                            <th class="px-6 py-5 text-right text-blue-600">Total Standard Gaji</th>
                            <th class="px-6 py-5 text-center">Status</th>
                            <th class="px-6 py-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse($allEmployees as $emp)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-black flex items-center justify-center text-sm shadow-inner shrink-0">
                                            {{ substr($emp->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">{{ $emp->name }}</div>
                                            <div class="text-[10px] text-zinc-400 font-medium">{{ $emp->email }} {{ $emp->phone ? '• '.$emp->phone : '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="font-bold text-zinc-800 dark:text-zinc-200">{{ $emp->position_title ?: '-' }}</div>
                                    <span class="px-2 py-0.5 text-[8px] font-black rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-500 border border-zinc-200 dark:border-zinc-700 uppercase">
                                        {{ str_replace('_', ' ', $emp->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-right font-mono font-bold text-zinc-900 dark:text-zinc-100">
                                    Rp {{ number_format($emp->basic_salary, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-5 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">
                                    +Rp {{ number_format($emp->bonus_allowance, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-5 text-right font-mono font-black text-blue-600 dark:text-blue-400 text-base">
                                    Rp {{ number_format($emp->total_salary, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <button 
                                        wire:click="toggleEmployeeStatus({{ $emp->id }})" 
                                        class="px-2.5 py-1 text-[9px] font-black rounded-full border uppercase tracking-wider transition {{ $emp->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/20' : 'bg-red-50 text-red-700 border-red-200 dark:bg-red-900/20' }}"
                                    >
                                        {{ $emp->is_active ? 'Aktif' : 'Non-Aktif' }}
                                    </button>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <flux:button wire:click="editEmployee({{ $emp->id }})" variant="ghost" size="sm" icon="pencil-square" class="font-bold text-blue-600 hover:bg-blue-50">
                                        Edit
                                    </flux:button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-20 text-center text-zinc-400 font-bold uppercase tracking-widest text-xs opacity-40">
                                    Tidak ada data pegawai ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 3: RIWAYAT PENGGAJIAN -->
    @if($activeTab === 'history')
        <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                        <tr>
                            <th class="px-6 py-5 text-zinc-400">Tanggal / Ref</th>
                            <th class="px-6 py-5">Pegawai Penerima Gaji</th>
                            <th class="px-6 py-5">Rincian Catatan Jurnal</th>
                            <th class="px-6 py-5 text-right text-emerald-600">Nominal Dibayar</th>
                            <th class="px-6 py-5 text-center">Metode</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse($payrollHistory as $trx)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="font-mono font-black text-xs text-zinc-900 dark:text-zinc-100 uppercase tracking-tighter">
                                        {{ $trx->invoice_code }}
                                    </div>
                                    <div class="text-[10px] text-zinc-400 mt-1 font-bold">{{ $trx->created_at->translatedFormat('d M Y H:i') }}</div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap font-bold text-zinc-900 dark:text-zinc-100">
                                    {{ $trx->user->name ?? 'Staf' }}
                                </td>
                                <td class="px-6 py-5 max-w-md">
                                    @php
                                        $cleanNotes = trim(preg_replace('/\[(Category|Target):[^\]]+\]/', '', $trx->notes));
                                    @endphp
                                    <div class="text-sm font-bold text-zinc-800 dark:text-zinc-200 line-clamp-1">
                                        {{ $cleanNotes }}
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-right whitespace-nowrap">
                                    <div class="font-mono font-black text-emerald-600 dark:text-emerald-400 text-base">
                                        Rp {{ number_format($trx->final_amount, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 text-[9px] font-black rounded-full border uppercase tracking-wider bg-blue-50 text-blue-700 border-blue-100 dark:bg-blue-900/20 dark:text-blue-400">
                                        {{ $trx->payment_method }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center text-zinc-400 font-bold uppercase tracking-widest text-xs opacity-40">
                                    Belum ada riwayat penggajian pada periode ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 px-2">
            {{ $payrollHistory->links() }}
        </div>
    @endif

    <!-- Modal Employee Form -->
    <flux:modal wire:model="showEmployeeModal" class="w-full max-w-2xl mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                    <flux:icon name="user-group" class="w-8 h-8" />
                </div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">
                        {{ $editingEmployeeId ? 'Edit Data & Standar Gaji Pegawai' : 'Tambah Pegawai Baru' }}
                    </flux:heading>
                    <flux:subheading class="font-medium text-xs">Kelola identitas, jabatan, serta nominal gaji pokok & bonus bulanan.</flux:subheading>
                </div>
            </div>

            <form wire:submit.prevent="saveEmployee" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input wire:model="emp_name" label="Nama Lengkap Pegawai" placeholder="Nama..." />
                    <flux:input wire:model="emp_email" label="Email Login / Akun" type="email" placeholder="email@bengkel.com" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <flux:select wire:model="emp_role" label="Akses System (Role)">
                        <option value="staff">Staf</option>
                        <option value="cashier">Kasir</option>
                        <option value="technician">Teknisi / Mekanik</option>
                        <option value="admin">Administrator</option>
                    </flux:select>

                    <flux:input wire:model="emp_position_title" label="Jabatan Detail" placeholder="Contoh: Mekanik Senior..." />
                    <flux:input wire:model="emp_phone" label="No Telepon / WhatsApp" placeholder="0812..." />
                </div>

                <div class="p-6 bg-zinc-900 rounded-[1.8rem] border border-zinc-800 space-y-4">
                    <div class="text-xs font-black uppercase tracking-widest text-blue-400">Pengaturan Standar Gaji Bulanan</div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <flux:input 
                            wire:model="emp_basic_salary" 
                            label="Gaji Pokok (Rp)" 
                            type="number" 
                            prefix="Rp" 
                            class="font-mono font-bold text-white bg-zinc-800 border-none"
                            placeholder="0" 
                        />
                        <flux:input 
                            wire:model="emp_bonus_allowance" 
                            label="Bonus & Tunjangan (Rp)" 
                            type="number" 
                            prefix="Rp" 
                            class="font-mono font-bold text-emerald-400 bg-zinc-800 border-none"
                            placeholder="0" 
                        />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input wire:model="emp_bank_name" label="Nama Bank (Transfer)" placeholder="BCA / Mandiri / BRI..." />
                    <flux:input wire:model="emp_bank_account" label="Nomor Rekening Bank" placeholder="1234567890..." />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                    <flux:input wire:model="emp_password" label="Password Login (Opsional)" type="password" placeholder="Kosongkan jika tidak diubah" />
                    <div class="flex items-center gap-3 pt-6">
                        <input type="checkbox" wire:model="emp_is_active" id="emp_is_active" class="rounded border-zinc-300 text-blue-600 w-5 h-5 cursor-pointer">
                        <label for="emp_is_active" class="text-xs font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300 cursor-pointer">Status Pegawai Aktif</label>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:button wire:click="$set('showEmployeeModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="flex-[2] py-2 font-black rounded-2xl shadow-xl shadow-blue-500/20 bg-blue-600 hover:bg-blue-700 text-white border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                        Simpan Data Pegawai
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>