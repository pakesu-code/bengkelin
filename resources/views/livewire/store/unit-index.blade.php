<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Master Satuan Unit
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Kelola daftar satuan unit barang untuk standarisasi inventaris (Pcs, Box, Kg, dll).
            </flux:subheading>
        </div>
        <div class="relative z-10 w-full md:w-auto">
            <flux:button wire:click="create" variant="primary" icon="plus" class="w-full md:w-auto font-bold bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg transition-transform active:scale-95">
                Tambah Satuan
            </flux:button>
        </div>
    </div>

    <!-- Toolbar: Info & Visual Context -->
    <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400 px-2">
        <flux:icon name="scale" variant="mini" class="w-3 h-3" />
        Total: {{ $units->total() }} Satuan Terdaftar
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm max-w-4xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-5">Nama Satuan</th>
                        <th class="px-6 py-5 text-center">Singkatan</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($units as $unit)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                            <td class="px-6 py-5">
                                <div class="font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    {{ $unit->name }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="px-3 py-1 bg-zinc-100 dark:bg-zinc-800 rounded-lg font-mono text-xs font-bold text-zinc-500 border border-zinc-200 dark:border-zinc-700">
                                    {{ $unit->abbreviation }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <div class="flex justify-center items-center gap-1">
                                    <flux:button wire:click="edit({{ $unit->id }})" size="xs" icon="pencil-square" variant="ghost" class="text-zinc-400 hover:text-blue-600" />
                                    <flux:button 
                                        wire:click="delete({{ $unit->id }})" 
                                        wire:confirm="PERINGATAN: Menghapus satuan dapat berdampak pada perhitungan stok barang yang terhubung. Lanjutkan?"
                                        size="xs" icon="trash" variant="ghost" class="text-zinc-400 hover:text-red-600" 
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center justify-center opacity-20">
                                    <flux:icon name="scale" class="w-16 h-16 mb-4" />
                                    <p class="font-black uppercase tracking-[0.2em] text-xs">Belum ada data satuan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 max-w-4xl">
        {{ $units->links() }}
    </div>

    <!-- Modal Form (Premium UI) -->
    <flux:modal name="unit-modal" class="w-full max-w-lg mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                    <flux:icon name="scale" class="w-8 h-8" />
                </div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">
                        {{ ($isEditMode ?? false) ? 'Update Satuan' : 'Satuan Baru' }}
                    </flux:heading>
                    <flux:subheading class="font-medium text-xs text-zinc-500">Gunakan standar penamaan yang konsisten untuk laporan audit.</flux:subheading>
                </div>
            </div>

            <form wire:submit.prevent="save" class="space-y-6">
                <div class="grid grid-cols-1 gap-6">
                    <flux:input 
                        wire:model="name" 
                        label="Nama Lengkap Satuan" 
                        placeholder="Contoh: Kilogram, Pieces, Dus, dll." 
                        class="font-bold uppercase tracking-tight h-12 rounded-xl"
                        autofocus
                    />
                    
                    <div class="p-6 bg-zinc-50 dark:bg-zinc-800 rounded-[2rem] border border-zinc-100 dark:border-zinc-700 relative overflow-hidden group transition-all hover:border-blue-400/30 shadow-inner">
                        <div class="absolute top-0 right-0 -mr-4 -mt-4 w-12 h-12 bg-blue-500/5 rounded-full blur-xl group-hover:bg-blue-500/10 transition-colors"></div>
                        <div class="relative z-10">
                            <flux:input 
                                wire:model="abbreviation" 
                                label="Singkatan (Kode Unit)" 
                                placeholder="Contoh: Kg, Pcs, Box" 
                                class="font-mono font-black uppercase text-blue-600 dark:text-blue-400 text-lg border-none bg-transparent focus:ring-0"
                            />
                            <p class="text-[10px] text-zinc-400 mt-3 leading-relaxed px-1">
                                * Kode ini akan muncul pada struk belanja, label barcode, dan kartu stok.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions (Responsive Stack/Row) -->
                <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:modal.close>
                        <flux:button variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-[10px] w-full">Batal</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" class="flex-[2] py-2 font-black rounded-2xl shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                        {{ ($isEditMode ?? false) ? 'Simpan Perubahan' : 'Terbitkan Satuan' }}
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>