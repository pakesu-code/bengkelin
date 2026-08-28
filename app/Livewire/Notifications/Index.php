<?php

namespace App\Livewire\Notifications;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;

#[Title('Riwayat Notifikasi')]
class Index extends Component
{
    use WithPagination;

    public $filter = 'all'; // all, unread

    /**
     * Mengatur filter tampilan
     */
    public function setFilter($status)
    {
        $this->filter = $status;
        $this->resetPage();
    }

    /**
     * Menandai notifikasi tertentu sebagai dibaca
     */
    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        
        if (isset($notification->data['link'])) {
            return redirect($notification->data['link']);
        }
    }

    /**
     * Menandai seluruh notifikasi sebagai dibaca
     */
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        $this->dispatch('notify', message: 'Semua notifikasi ditandai telah dibaca.');
    }

    /**
     * Menghapus seluruh riwayat notifikasi
     */
    public function clearAll()
    {
        Auth::user()->notifications()->delete();
        $this->dispatch('notify', message: 'Seluruh riwayat notifikasi telah dibersihkan.');
    }

    public function render()
    {
        $query = Auth::user()->notifications();

        if ($this->filter === 'unread') {
            $query->whereNull('read_at');
        }

        return view('livewire.notifications.index', [
            'notifications' => $query->latest()->paginate(15)
        ]);
    }
}