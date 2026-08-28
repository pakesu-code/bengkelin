<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                Master Service Catalog
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Atur katalog jasa, penetapan tarif pelanggan, dan pembagian komisi otomatis untuk staf pelaksana.
            </flux:subheading>
        </div>
        <div class="relative z-10 w-full md:w-auto">
            <flux:button wire:click="create" variant="primary" icon="plus" class="w-full md:w-auto font-bold bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg transition-transform active:scale-95">
                Tambah Layanan
            </flux:button>
        </div>
    </div>

    <!-- Toolbar: Info & Visual Context -->
    <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-zinc-400 px-2">
        <flux:icon name="wrench-screwdriver" variant="mini" class="w-3 h-3 text-blue-500" />
        Total: {{ $services->total() }} Jenis Layanan Terdaftar
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-500 dark:text-zinc-400">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black text-zinc-500 tracking-widest border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-5 text-zinc-400">Nama Layanan Jasa</th>
                        <th class="px-6 py-5">Kategori</th>
                        <th class="px-6 py-5 text-right">Tarif (Retail)</th>
                        <th class="px-6 py-5 text-right text-orange-600">Komisi (Staf)</th>
                        <th class="px-6 py-5 text-right text-emerald-600">Net Koperasi</th>
                        <th class="px-6 py-5 text-center">Status</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($services as $svc)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition group">
                            <td class="px-6 py-5">
                                <div class="font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors text-base">
                                    {{ $svc->name }}
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <span class="px-2.5 py-1 text-[9px] font-black rounded-full uppercase border border-zinc-200 bg-zinc-50 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400 dark:border-zinc-700">
                                    {{ $svc->category->name }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="font-mono font-black text-zinc-900 dark:text-zinc-100">
                                    Rp {{ number_format($svc->price_selling, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="font-mono font-black text-orange-600 dark:text-orange-400">
                                    Rp {{ number_format($svc->commission_fee, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="font-mono font-black text-emerald-600 dark:text-emerald-400 text-base">
                                    Rp {{ number_format($svc->price_selling - $svc->commission_fee, 0, ',', '.') }}
                                </div>
                                <div class="text-[8px] font-black text-zinc-400 uppercase tracking-tighter mt-1">Laba Bersih Per Unit</div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if($svc->is_active)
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
                                <flux:button wire:click="edit({{ $svc->id }})" size="xs" icon="pencil-square" variant="ghost" class="text-zinc-400 hover:text-blue-600" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center justify-center opacity-20">
                                    <flux:icon name="wrench-screwdriver" class="w-16 h-16 mb-4" />
                                    <p class="font-black uppercase tracking-[0.2em] text-xs">Belum ada layanan terdaftar</p>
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
        {{ $services->links() }}
    </div>

    <!-- Modal Form (Premium UI) -->
    <flux:modal wire:model="showModal" class="w-full max-w-2xl mx-auto p-0 md:p-4">
        <div class="space-y-8 p-4 md:p-2">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 shadow-inner border border-blue-100 dark:border-blue-800">
                    <flux:icon name="wrench-screwdriver" class="w-8 h-8" />
                </div>
                <div>
                    <flux:heading size="xl" class="font-black uppercase tracking-tight leading-tight">
                        {{ ($isEditMode ?? false) ? 'Update Layanan' : 'Layanan Jasa Baru' }}
                    </flux:heading>
                    <flux:subheading class="font-medium text-xs">Pastikan skema bagi hasil sudah adil bagi staf pelaksana dan koperasi.</flux:subheading>
                </div>
            </div>

            <form wire:submit.prevent="save" class="space-y-8">
                <!-- Name & Category (Responsive Grid) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <flux:input 
                            wire:model="name" 
                            label="Nama Layanan Jasa" 
                            placeholder="Contoh: Cuci Mobil Eksekutif" 
                            class="font-bold uppercase tracking-tight h-12"
                        />
                    </div>
                    
                    <flux:select wire:model="category_id" label="Kategori Jasa">
                        <option value="">Pilih Kategori...</option>
                        @foreach(($categories ?? $this->categories ?? []) as $cat) 
                            <flux:select.option value="{{ $cat->id }}">{{ $cat->name }}</flux:select.option> 
                        @endforeach
                    </flux:select>

                    <div class="flex items-center p-4 bg-zinc-50 dark:bg-zinc-800 rounded-2xl border border-zinc-100 dark:border-zinc-700">
                        <p class="text-[10px] text-zinc-500 leading-relaxed">
                            <flux:icon name="information-circle" variant="mini" class="inline-block mr-1" />
                            Kategori membantu pengelompokan pendapatan pada laporan keuangan.
                        </p>
                    </div>
                </div>

                <!-- Financial Data Section (Responsive Cards) -->
                <div class="space-y-4">
                    <label class="block text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] px-1">Parameter Finansial</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-6 bg-zinc-50 dark:bg-zinc-800/50 rounded-3xl border border-zinc-100 dark:border-zinc-800 space-y-4 shadow-inner group transition-all hover:border-blue-400/30">
                            <flux:input 
                                wire:model.live="price_selling" 
                                label="Tarif ke Pelanggan" 
                                type="number" 
                                icon="banknotes" 
                                prefix="Rp" 
                                class="font-mono font-black text-blue-600 dark:text-blue-400 h-12"
                            />
                        </div>
                        <div class="p-6 bg-orange-50 dark:bg-orange-950/20 rounded-3xl border border-orange-100 dark:border-orange-900/30 space-y-4 group transition-all hover:border-orange-400/30">
                            <flux:input 
                                wire:model.live="commission_fee" 
                                label="Komisi Petugas" 
                                type="number" 
                                icon="gift" 
                                prefix="Rp" 
                                class="font-mono font-black text-orange-600 dark:text-orange-400 h-12"
                            />
                        </div>
                    </div>
                </div>

                <!-- Net Summary (Responsive Highlight) -->
                <div class="p-6 bg-zinc-900 rounded-[1.8rem] flex flex-col sm:flex-row justify-between items-center text-white shadow-2xl relative overflow-hidden group gap-4 text-center sm:text-left">
                    <div class="absolute top-0 right-0 -mr-4 -mt-4 w-12 h-12 bg-white/5 rounded-full blur-xl group-hover:scale-110 transition-transform"></div>
                    <div class="relative z-10">
                        <p class="text-[9px] font-black uppercase tracking-widest text-zinc-500 mb-1">Estimasi Net Koperasi</p>
                        <p class="text-3xl font-black font-mono text-emerald-400 tracking-tighter">
                            Rp {{ number_format(max(0, (float)$price_selling - (float)$commission_fee), 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="relative z-10 bg-white/5 px-4 py-2 rounded-2xl border border-white/5">
                        <flux:checkbox wire:model="is_active" label="Aktifkan Layanan" class="text-white font-bold" />
                    </div>
                </div>

                <!-- Actions (Responsive Stack/Row) -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-zinc-100 dark:border-zinc-800">
                    <flux:button wire:click="$set('showModal', false)" variant="ghost" class="flex-1 font-bold py-2 rounded-2xl uppercase tracking-widest text-xs">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="flex-[2] py-2 font-black rounded-2xl shadow-xl shadow-blue-500/20 bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none transition-all uppercase tracking-widest text-sm" icon="check-badge">
                        {{ ($isEditMode ?? false) ? 'Simpan Perubahan' : 'Terbitkan Layanan' }}
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>