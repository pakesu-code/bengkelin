<div class="space-y-8 animate-in fade-in duration-500">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-12 -mt-12 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <flux:heading size="xl" class="font-black uppercase tracking-tighter bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">
                All System Notifications
            </flux:heading>
            <flux:subheading class="text-zinc-500 dark:text-zinc-400 font-medium">
                Pantau seluruh aktivitas sistem, info pesanan, dan pengumuman koperasi dalam satu jendela.
            </flux:subheading>
        </div>
        
        <div class="relative z-10 flex gap-2 w-full md:w-auto">
            <flux:button wire:click="clearAll" variant="ghost" class="flex-1 md:flex-none font-bold text-red-500 hover:bg-red-50 dark:hover:bg-red-950/20 border-zinc-200 dark:border-zinc-800" wire:confirm="Anda yakin ingin menghapus seluruh riwayat notifikasi?">
                Bersihkan Semua
            </flux:button>
            <flux:button wire:click="markAllAsRead" variant="primary" icon="check-badge" class="flex-1 md:flex-none font-black uppercase tracking-widest bg-zinc-900 hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200 border-none shadow-lg transition-transform active:scale-95">
                Baca Semua
            </flux:button>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="flex p-1.5 bg-zinc-100 dark:bg-zinc-800 rounded-2xl w-fit border border-zinc-200 dark:border-zinc-700 shadow-inner">
        <button wire:click="setFilter('all')" 
            class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $filter === 'all' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
            Semua
        </button>
        <button wire:click="setFilter('unread')" 
            class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all {{ $filter === 'unread' ? 'bg-white dark:bg-zinc-700 shadow-sm text-blue-600 dark:text-blue-400 ring-1 ring-zinc-200 dark:ring-zinc-600' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
            Belum Dibaca
        </button>
    </div>

    <!-- Main List Container -->
    <div class="bg-white dark:bg-zinc-900 rounded-[2.5rem] border border-zinc-200 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
            @forelse($notifications as $notif)
                <div class="group p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 transition-all hover:bg-zinc-50 dark:hover:bg-zinc-800/50 {{ $notif->read_at ? 'opacity-60' : 'bg-blue-50/20 dark:bg-blue-900/5 ring-l-4 ring-blue-500' }}">
                    <div class="flex gap-5 flex-1 min-w-0">
                        <!-- Icon Column -->
                        <div class="shrink-0 mt-1">
                            @php
                                $isSuccess = isset($notif->data['type']) && $notif->data['type'] === 'success';
                                $isCanteen = isset($notif->data['type']) && $notif->data['type'] === 'CANTEEN_ORDER';
                            @endphp
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-inner transition-transform group-hover:scale-110 
                                {{ $isSuccess ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600' : ($isCanteen ? 'bg-orange-100 dark:bg-orange-900/30 text-orange-600' : 'bg-blue-100 dark:bg-blue-900/30 text-blue-600') }}">
                                <flux:icon name="{{ $isCanteen ? 'cake' : 'bell' }}" variant="mini" />
                            </div>
                        </div>

                        <!-- Content Column -->
                        <div class="min-w-0 flex-1">
                            <h4 class="font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight text-sm group-hover:text-blue-600 transition-colors">
                                {{ $notif->data['title'] ?? 'Notifikasi Sistem' }}
                            </h4>
                            <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-1 leading-relaxed font-medium">
                                {{ $notif->data['message'] ?? 'Tidak ada detil pesan.' }}
                            </p>
                            <div class="flex items-center gap-3 mt-3">
                                <div class="flex items-center gap-1.5">
                                    <flux:icon name="clock" variant="mini" class="w-3 h-3 text-zinc-400" />
                                    <span class="text-[10px] font-mono font-bold text-zinc-400 uppercase tracking-tighter">{{ $notif->created_at->translatedFormat('d M Y • H:i') }}</span>
                                </div>
                                <div class="h-3 w-[1px] bg-zinc-200 dark:bg-zinc-700"></div>
                                <span class="text-[9px] font-black uppercase tracking-widest text-zinc-400">{{ $notif->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Column -->
                    <div class="shrink-0 flex items-center gap-3 w-full md:w-auto">
                        @if(!$notif->read_at)
                            <flux:button wire:click="markAsRead('{{ $notif->id }}')" size="sm" variant="primary" class="flex-1 md:flex-none font-black uppercase text-[10px] h-9 px-4 rounded-xl shadow-lg shadow-blue-500/10">
                                Buka Pesan
                            </flux:button>
                        @elseif(isset($notif->data['link']))
                            <flux:button href="{{ $notif->data['link'] }}" wire:navigate size="sm" variant="ghost" icon="arrow-right" class="flex-1 md:flex-none font-bold text-[10px] uppercase">
                                Lihat Link
                            </flux:button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-32 flex flex-col items-center justify-center text-center opacity-30">
                    <div class="w-20 h-20 bg-zinc-100 dark:bg-zinc-800 rounded-full flex items-center justify-center mb-6">
                        <flux:icon name="bell-slash" class="w-10 h-10" />
                    </div>
                    <h3 class="text-lg font-black uppercase tracking-widest">Arsip Kosong</h3>
                    <p class="text-xs font-medium mt-1">Anda tidak memiliki riwayat notifikasi untuk ditampilkan.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 px-2">
        {{ $notifications->links() }}
    </div>

    <!-- Footer Security context -->
    <div class="p-6 bg-zinc-50 dark:bg-zinc-800/30 rounded-[2.5rem] border border-zinc-100 dark:border-zinc-800 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/20 text-blue-600 rounded-2xl flex items-center justify-center shadow-inner border border-blue-100 dark:border-blue-800">
            <flux:icon name="shield-check" variant="mini" />
        </div>
        <div>
            <h4 class="font-black text-zinc-900 dark:text-zinc-100 text-xs uppercase tracking-tight">Privacy & Security Verified</h4>
            <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest mt-0.5 leading-relaxed">
                Halaman ini hanya menampilkan data personal yang ditujukan khusus untuk akun Anda. Seluruh riwayat akan dihapus otomatis jika Anda menekan tombol bersihkan.
            </p>
        </div>
    </div>
</div>