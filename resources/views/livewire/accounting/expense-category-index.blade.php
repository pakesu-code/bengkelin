<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Expense Category Master
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Kelola klasifikasi biaya operasional koperasi untuk struktur laporan laba rugi yang lebih terorganisir.
            </flux:subheading>
        </div>
        
        <div class="relative z-10 flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            <flux:button href="{{ route('accounting.expense-manager') }}" variant="ghost" icon="chevron-left" class="font-bold border border-zinc-200 dark:border-zinc-800 flex-1 md:flex-none py-2">
                Kembali
            </flux:button>
            <flux:button wire:click="create" variant="primary" icon="plus" class="font-black uppercase tracking-widest bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg transition-transform active:scale-95 flex-1 md:flex-none py-2">
                Tambah Kategori
            </flux:button>
        </div>
    </div>

    <!-- Toolbar: Search & Meta Info -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 px-2">
        <div class="w-full md:w-96 relative group">
            <flux:input 
                wire:model.live.debounce.300ms="search" 
                placeholder="Cari nama kategori..." 
                icon="magnifying-glass" 
                class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border-zinc-200 dark:border-zinc-800"
            />
        </div>
        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400">
            <flux:icon name="tag" variant="mini" class="w-3 h-3 text-blue-500" />
            Total: {{ $categories->total() }} Kategori Terdaftar
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-5 text-zinc-400">Nama Kategori</th>
                        <th class="px-6 py-5">Deskripsi</th>
                        <th class="px-6 py-5 text-center">Status</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                            <td class="px-6 py-5">
                                <div class="font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    {{ $cat->name }}
                                </div>
                            </td>
                            <td class="px-6 py-5 max-w-xs md:max-w-md">
                                <div class="truncate text-xs font-medium text-zinc-500" title="{{ $cat->description }}">
                                    {{ $cat->description ?: 'Tidak ada deskripsi.' }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if($cat->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 text-[9px] font-black rounded-full uppercase border border-emerald-100 dark:border-emerald-900/30">
                                        <span class="w-1 h-1 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-zinc-100 dark:bg-zinc-800 text-zinc-400 text-[9px] font-black rounded-full uppercase border border-zinc-200 dark:border-zinc-700">
                                        Non-Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-center">
                                <flux:button wire:click="edit({{ $cat->id }})" size="xs" icon="pencil-square" variant="ghost" class="text-zinc-400 hover:text-blue-600 transition-colors" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center justify-center opacity-20">
                                    <flux:icon name="tag" class="w-16 h-16 mb-4" />
                                    <p class="font-black uppercase tracking-[0.2em] text-xs">Belum ada kategori ditambahkan</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 px-2">
        {{ $categories->links() }}
    </div>

    <!-- Modal Form (FIXED RESPONSIVE) -->
    <flux:modal wire:model="showModal" class="w-full max-w-lg mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                    <flux:icon name="tag" class="w-8 h-8" />
                </div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">
                        {{ $isEditMode ? 'Update Kategori' : 'Kategori Baru' }}
                    </flux:heading>
                    <flux:subheading class="font-medium text-xs">Pastikan penamaan kategori spesifik untuk kemudahan audit biaya.</flux:subheading>
                </div>
            </div>

            <form wire:submit.prevent="save" class="space-y-6">
                <flux:input 
                    wire:model="name" 
                    label="Nama Kategori Pengeluaran" 
                    placeholder="Contoh: Listrik & Air, ATK Kantor, Konsumsi Rapat" 
                    class="font-bold uppercase tracking-tight h-12"
                />
                
                <flux:textarea 
                    wire:model="description" 
                    label="Deskripsi Kategori (Opsional)" 
                    placeholder="Jelaskan jenis-jenis biaya yang termasuk dalam kategori ini..." 
                    rows="3" 
                    class="text-sm"
                />

                <div class="p-5 bg-zinc-50 dark:bg-zinc-800 rounded-3xl border border-zinc-100 dark:border-zinc-700 relative overflow-hidden group transition-all hover:border-blue-400/30">
                    <div class="absolute top-0 right-0 -mr-4 -mt-4 w-12 h-12 bg-blue-500/5 rounded-full blur-xl group-hover:bg-blue-500/10 transition-colors"></div>
                    <div class="relative z-10 flex flex-col gap-2">
                        <flux:checkbox wire:model="is_active" label="Kategori Tersedia untuk Input Biaya" />
                        <p class="text-[10px] text-zinc-400 px-6 leading-tight">
                            Kategori non-aktif tidak akan muncul sebagai opsi pada form pencatatan biaya operasional.
                        </p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:button wire:click="$set('showModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="flex-[2] py-2 font-black rounded-2xl shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                        {{ $isEditMode ? 'Simpan Perubahan' : 'Terbitkan Kategori' }}
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>