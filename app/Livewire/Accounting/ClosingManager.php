<?php

namespace App\Livewire\Accounting;

use Livewire\Component;
use App\Models\ClosingPeriod;
use App\Models\JournalEntry;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Livewire\Attributes\Title;

#[Title('Penutupan Buku Akuntansi')]
class ClosingManager extends Component
{
    public $selectedMonth;
    public $selectedYear;
    public $notes;

    public function mount()
    {
        // Default ke bulan lalu karena biasanya tutup buku dilakukan setelah bulan berakhir
        $lastMonth = now()->subMonth();
        $this->selectedMonth = $lastMonth->month;
        $this->selectedYear = $lastMonth->year;
    }

    public function processClosing()
    {
        $periodName = Carbon::create($this->selectedYear, $this->selectedMonth, 1)->translatedFormat('F Y');

        // 1. Cek apakah sudah pernah ditutup
        $exists = ClosingPeriod::where('month', $this->selectedMonth)
                                ->where('year', $this->selectedYear)
                                ->exists();

        if ($exists) {
            $this->dispatch('notify', message: "Periode {$periodName} sudah dikunci sebelumnya.", type: 'error');
            return;
        }

        // 2. Simpan status kunci
        ClosingPeriod::create([
            'month' => $this->selectedMonth,
            'year' => $this->selectedYear,
            'period_name' => $periodName,
            'is_closed' => true,
            'closed_by' => Auth::id(),
            'closed_at' => now(),
            'notes' => $this->notes
        ]);

        $this->reset('notes');
        $this->dispatch('notify', message: "Periode {$periodName} berhasil dikunci secara permanen.");
    }

    public function render()
    {
        $history = ClosingPeriod::with('user')->latest()->get();

        return view('livewire.accounting.closing-manager', [
            'history' => $history
        ]);
    }
}