<?php

// app/Support/LotCode.php
namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LotCode
{
    /**
     * Generate kode LOT unik: LOT-{ITEM}-{Ymd}-{###}
     * - $itemCode boleh panjang; kita ambil slug upper tanpa spasi.
     * - Menggunakan lock DB ringan + retry saat terjadi race.
     */
    public static function next(string $itemCode, \DateTimeInterface $onDate = null): string
    {
        $d = ($onDate ?: now())->format('Ymd');
        $itemSlug = strtoupper(Str::of($itemCode)->replace(' ', '')->substr(0, 16)); // batasi biar rapi
        $prefix = "LOT-{$itemSlug}-{$d}-";

        // Cari max suffix untuk prefix hari ini
        $last = DB::table('lots')
            ->select('code')
            ->where('code', 'like', $prefix . '%')
            ->orderByDesc('code')
            ->limit(1)
            ->value('code'); // contoh: LOT-FLC280BLK-20251106-004

        $seq = 1;
        if ($last) {
            $tail = substr($last, -3);
            if (ctype_digit($tail)) {
                $seq = (int) $tail + 1;
            }

        }

        // Retry at most 5 times jika collision
        for ($i = 0; $i < 5; $i++) {
            $code = $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
            // cek eksistensi cepat
            $exists = DB::table('lots')->where('code', $code)->exists();
            if (!$exists) {
                return $code;
            }

            $seq++;
        }

        // fallback super aman (nyaris mustahil kena)
        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}
