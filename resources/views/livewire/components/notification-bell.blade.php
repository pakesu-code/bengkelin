<div class="relative" x-data="{ open: false }" @click.outside="open = false" wire:poll.30s="checkNotifications" {{-- Listener untuk Notifikasi Pop-up Sistem --}} x-on:trigger-system-notification.window="window.showSystemNotification($event.detail[0].title, $event.detail[0].body, $event.detail[0].url)" {{-- Listener untuk Badge Ikon Aplikasi (PWA) --}} x-on:update-app-badge.window="
        if ('setAppBadge' in navigator) {
            if ($event.detail.count > 0) {
                navigator.setAppBadge($event.detail.count);
            } else {
                navigator.clearAppBadge();
            }
        }
     ">
    <!-- Bell Button -->
    <button @click="open = !open" class="relative p-2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 transition-colors rounded-full hover:bg-zinc-100 dark:hover:bg-zinc-800">
        <flux:icon.bell class="w-6 h-6" />

        @if ($unreadCount > 0)
            <span class="absolute top-1 right-1 flex h-4 w-4">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 text-[10px] font-bold text-white items-center justify-center">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            </span>
        @endif
    </button>

    <!-- Dropdown -->
    <template x-teleport="body">
        <div
            x-show="open"
            x-transition
            class="
                fixed
                top-16 right-4 lg:left-4
                w-80
                bg-white dark:bg-zinc-900
                rounded-xl shadow-2xl
                border border-zinc-200 dark:border-zinc-800
                z-[9999]
                overflow-hidden
            "
        >
            <div class="p-3 border-b border-zinc-100 dark:border-zinc-800 flex justify-between items-center bg-zinc-50 dark:bg-zinc-950">
                <h3 class="text-sm font-bold text-zinc-900 dark:text-white">Notifikasi</h3>
                @if ($unreadCount > 0)
                    <button wire:click="markAllAsRead" class="text-xs text-blue-600 hover:underline">
                        Tandai semua dibaca
                    </button>
                @endif
            </div>

            <div class="max-h-80 overflow-y-auto">
                @forelse($notifications as $notif)
                    <button
                        wire:click="markAsRead('{{ $notif->id }}')"
                        class="w-full text-left p-3 border-b border-zinc-50 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800 {{ $notif->read_at ? 'opacity-60' : 'bg-blue-50/50 dark:bg-blue-900/10' }}"
                    >
                        <p class="text-sm font-bold">{{ $notif->data['title'] ?? 'Notifikasi' }}</p>
                        <p class="text-xs text-zinc-500 mt-0.5 line-clamp-2">{{ $notif->data['message'] ?? '' }}</p>
                        <p class="text-[10px] text-zinc-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                    </button>
                @empty
                    <div class="p-8 text-center text-zinc-400 text-sm">
                        Tidak ada notifikasi baru.
                    </div>
                @endforelse
            </div>

            <a href="{{ route('notifications') }}" class="block p-3 text-center text-xs font-bold text-blue-600 hover:bg-zinc-50 dark:hover:bg-zinc-800 border-t">
                Lihat Semua Notifikasi
            </a>
        </div>
    </template>
</div>
