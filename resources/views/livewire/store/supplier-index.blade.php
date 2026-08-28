<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Master Database Supplier
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Kelola data vendor dan mitra pemasok barang untuk menjaga kelancaran rantai pasok toko.
            </flux:subheading>
        </div>
        <div class="relative z-10 w-full md:w-auto">
            <flux:button wire:click="create" variant="primary" icon="plus" class="w-full md:w-auto font-bold bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg transition-transform active:scale-95">
                Tambah Supplier
            </flux:button>
        </div>
    </div>

    <!-- Toolbar: Search & Meta Info -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="w-full md:w-96 relative group">
            <flux:input 
                wire:model.live.debounce.300ms="search" 
                placeholder="Cari nama supplier atau PIC..." 
                icon="magnifying-glass" 
                class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm"
            />
        </div>
        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400 px-2">
            <flux:icon name="truck" variant="mini" class="w-3 h-3" />
            Total: {{ $suppliers->total() }} Mitra Terdaftar
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-5">Nama Perusahaan</th>
                        <th class="px-6 py-5">Kontak Person (PIC)</th>
                        <th class="px-6 py-5">No. Telp / WA</th>
                        <th class="px-6 py-5">Alamat Kantor</th>
                        <th class="px-6 py-5 text-center">Status</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($suppliers as $sup)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                            <td class="px-6 py-4">
                                <div class="font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    {{ $sup->name }}
                                </div>
                            </td>
                            <td class="px-6 py-4 font-medium text-zinc-700 dark:text-zinc-300">
                                {{ $sup->contact_person ?? '-' }}
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-zinc-500">
                                {{ $sup->phone ?? '-' }}
                            </td>
                            <td class="px-6 py-4 max-w-xs">
                                <div class="truncate text-xs text-zinc-400" title="{{ $sup->address }}">
                                    {{ $sup->address ?? 'Alamat belum diatur.' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($sup->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 text-[9px] font-black rounded-full uppercase border border-emerald-100 dark:border-emerald-900/30 shadow-sm">
                                        <span class="w-1 h-1 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-100 dark:bg-zinc-800 text-zinc-400 text-[9px] font-black rounded-full uppercase border border-zinc-200 dark:border-zinc-700">
                                        Non-Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center items-center gap-1">
                                    <flux:button wire:click="edit({{ $sup->id }})" size="xs" icon="pencil-square" variant="ghost" class="text-zinc-400 hover:text-blue-600" />
                                    <flux:button 
                                        wire:click="delete({{ $sup->id }})" 
                                        wire:confirm="PERINGATAN: Menghapus supplier dapat berdampak pada riwayat pembelian barang yang terhubung. Lanjutkan?"
                                        size="xs" icon="trash" variant="ghost" class="text-zinc-400 hover:text-red-600" 
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center justify-center opacity-20">
                                    <flux:icon name="truck" class="w-16 h-16 mb-4" />
                                    <p class="font-black uppercase tracking-[0.2em] text-xs">Belum ada data supplier</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $suppliers->links() }}
    </div>

    <!-- Modal Form (Premium UI) -->
    <flux:modal name="supplier-modal" class="w-full max-w-2xl mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                    <flux:icon name="truck" class="w-8 h-8" />
                </div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">
                        {{ $isEditMode ? 'Update Supplier' : 'Supplier Baru' }}
                    </flux:heading>
                    <flux:subheading class="font-medium text-xs text-zinc-500">Lengkapi identitas vendor untuk mempermudah klaim dan retur.</flux:subheading>
                </div>
            </div>

            <form wire:submit.prevent="save" class="space-y-6">
                <flux:input 
                    wire:model="name" 
                    label="Nama Perusahaan / Supplier" 
                    placeholder="Contoh: PT. Sumber Makmur" 
                    class="font-bold uppercase tracking-tight h-12 rounded-xl"
                />
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input 
                        wire:model="contact_person" 
                        label="Kontak Person (Sales/PIC)" 
                        placeholder="Nama orang yang bisa dihubungi" 
                        class="h-12 rounded-xl"
                    />
                    <flux:input 
                        wire:model="phone" 
                        label="No. Telepon / WhatsApp" 
                        placeholder="Contoh: 08123456789" 
                        class="font-mono font-bold h-12 rounded-xl"
                    />
                </div>
                
                <flux:textarea 
                    wire:model="address" 
                    label="Alamat Lengkap Kantor" 
                    placeholder="Input alamat pengiriman atau pengambilan barang..." 
                    rows="3" 
                    class="rounded-2xl"
                />
                
                <div class="p-5 bg-zinc-50 dark:bg-zinc-800 rounded-3xl border border-zinc-100 dark:border-zinc-700 relative overflow-hidden group transition-all hover:border-blue-400/30 shadow-inner">
                    <div class="absolute top-0 right-0 -mr-4 -mt-4 w-12 h-12 bg-blue-500/5 rounded-full blur-xl group-hover:bg-blue-500/10 transition-colors"></div>
                    <div class="relative z-10 flex flex-col gap-2">
                        <flux:checkbox wire:model="is_active" label="Status Kemitraan Aktif" />
                        <p class="text-[10px] text-zinc-400 px-6 leading-tight">
                            Hanya supplier aktif yang akan muncul sebagai pilihan saat Anda mencatat Pembelian Barang atau Konsinyasi.
                        </p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:modal.close>
                        <flux:button variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs w-full">Batal</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" class="flex-[2] py-2 font-black rounded-2xl shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                        {{ $isEditMode ? 'Simpan Perubahan' : 'Daftarkan Mitra' }}
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>