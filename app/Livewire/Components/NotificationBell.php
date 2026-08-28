<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class NotificationBell extends Component
{
    public $lastNotificationId = null;

    public function mount()
    {
        if (Auth::check()) {
            $userId = Auth::id();
            $latest = Auth::user()->notifications()->latest()->select('id')->first();
            $this->lastNotificationId = $latest ? $latest->id : null;
            $this->updateBadgeCount();
        }
    }

    /**
     * Dipanggil secara berkala oleh wire:poll
     */
    public function checkNotifications()
    {
        if (!Auth::check()) return;

        $user = Auth::user();
        // Hanya ambil kolom yang diperlukan untuk perbandingan
        $latest = $user->notifications()->latest()->select('id', 'read_at', 'data')->first();

        // 1. Cek Notifikasi Baru untuk Pop-up Sistem
        if ($latest && $latest->id !== $this->lastNotificationId) {
            if (!$latest->read_at) {
                $this->dispatch('trigger-system-notification', [
                    'title' => $latest->data['title'] ?? 'Notifikasi Baru',
                    'body'  => $latest->data['message'] ?? 'Anda memiliki notifikasi baru.',
                    'url'   => $latest->data['link'] ?? '#'
                ]);
            }
            $this->lastNotificationId = $latest->id;
        }

        // 2. Update Badge Counter
        Cache::forget('notif_unread_' . Auth::id());
        $this->updateBadgeCount();
    }

    public function updateBadgeCount()
    {
        $count = Cache::remember('notif_unread_' . Auth::id(), 60, function () {
            return Auth::user()->unreadNotifications()->count();
        });
        $this->dispatch('update-app-badge', count: $count);
    }

    public function markAsRead($notificationId)
    {
        $notification = Auth::user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            Cache::forget('notif_unread_' . Auth::id());
            $this->updateBadgeCount();

            if (isset($notification->data['link'])) {
                return redirect($notification->data['link']);
            }
        }
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        Cache::forget('notif_unread_' . Auth::id());
        $this->updateBadgeCount();
    }

    public function render()
    {
        // 1 query: ambil 5 notifikasi sekaligus, reuse untuk unread count juga
        $notifications = Auth::user()->notifications()->latest()->take(5)->get();
        $unreadCount   = Cache::remember('notif_unread_' . Auth::id(), 60, function () {
            return Auth::user()->unreadNotifications()->count();
        });

        return view('livewire.components.notification-bell', [
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
        ]);
    }
}