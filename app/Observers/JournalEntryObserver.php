<?php

namespace App\Observers;

use App\Models\JournalEntry;
use App\Models\ClosingPeriod;
use Exception;

class JournalEntryObserver
{
    /**
     * Validasi sebelum simpan/update
     */
    public function saving(JournalEntry $entry)
    {
        if (ClosingPeriod::isDateLocked($entry->entry_date)) {
            // Lempar error untuk menghentikan transaksi database
            throw new Exception("Gagal: Periode akuntansi untuk tanggal {$entry->entry_date->format('d/m/Y')} sudah ditutup/dikunci.");
        }
    }

    /**
     * Validasi sebelum hapus
     */
    public function deleting(JournalEntry $entry)
    {
        if (ClosingPeriod::isDateLocked($entry->entry_date)) {
            throw new Exception("Gagal: Tidak dapat menghapus jurnal pada periode yang sudah ditutup.");
        }
    }
}