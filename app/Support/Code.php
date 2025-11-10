<?php

// app/Support/Code.php
namespace App\Support;

use Illuminate\Support\Facades\DB;

class Code
{
    /**
     * Ambil kode berikutnya untuk prefix tertentu.
     * Format akhir: "{prefix}-{NNN}" kalau prefix belum punya -###, kamu yang tentukan di pemanggil.
     * Contoh pemanggil: $prefix = 'CUT-MRF-251106'; hasil 'CUT-MRF-251106-003'
     */
    public static function next(string $prefix, int $pad = 3): string
    {
        // SQLite & MySQL sama-sama mendukung upsert (ON CONFLICT/ON DUPLICATE KEY)
        // Kita jalankan dalam transaction biar aman.
        return DB::transaction(function () use ($prefix, $pad) {
            // 1) Insert baris baru kalau belum ada, start 0
            // 2) Lalu update +1
            // SQLite syntax:
            DB::statement('
                INSERT INTO code_sequences (prefix, last_number, created_at, updated_at)
                VALUES (?, 0, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
                ON CONFLICT(prefix) DO NOTHING
            ', [$prefix]);

            DB::statement('
                UPDATE code_sequences
                SET last_number = last_number + 1, updated_at = CURRENT_TIMESTAMP
                WHERE prefix = ?
            ', [$prefix]);

            $num = DB::table('code_sequences')->where('prefix', $prefix)->value('last_number') ?? 1;
            return $prefix . '-' . str_pad((string) $num, $pad, '0', STR_PAD_LEFT);
        });
    }
}
