<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class NotificationBell extends Component
{
    public $lastNotificationId = null;

    public function mount()
    {
        // Simpan ID notifikasi terakhir saat pertama kali load agar tidak muncul pop-up lama
        if (Auth::check()) {
            $latest = Auth::user()->notifications()->latest()->first();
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
        $latest = $user->notifications()->latest()->first();

        // 1. Cek Notifikasi Baru untuk Pop-up Sistem
        if ($latest && $latest->id !== $this->lastNotificationId) {
            if (!$latest->read_at) {
                $this->dispatch('trigger-system-notification', [
                    'title' => $latest->data['title'] ?? 'Notifikasi Baru',
                    'body' => $latest->data['message'] ?? 'Anda memiliki notifikasi baru.',
                    'url' => $latest->data['link'] ?? '#'
                ]);
            }
            $this->lastNotificationId = $latest->id;
        }

        // 2. Update Badge Counter Ikon PWA
        $this->updateBadgeCount();
    }

    public function updateBadgeCount()
    {
        $count = Auth::user()->unreadNotifications()->count();
        // Kirim event ke browser untuk update badge ikon (App Badging API)
        $this->dispatch('update-app-badge', count: $count);
    }

    public function markAsRead($notificationId)
    {
        $notification = Auth::user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            $this->updateBadgeCount();

            if (isset($notification->data['link'])) {
                return redirect($notification->data['link']);
            }
        }
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        $this->updateBadgeCount();
    }

    public function render()
    {
        $notifications = Auth::user()->notifications()->latest()->take(5)->get();
        $unreadCount = Auth::user()->unreadNotifications()->count();

        return view('livewire.components.notification-bell', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount
        ]);
    }
}