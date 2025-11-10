<?php

namespace App\Support;

class ItemCode
{
    /**
     * BSJ-J7BLK / SJH-J7BLK → J7BLK
     * Ubah sesuai standar final kamu (bisa 'BJD-' . core code).
     */
    public static function toFinished(string $code): string
    {
        $x = preg_replace('/^(BSJ-|SJH-)/i', '', trim($code));
        // return 'BJD-' . $x; // kalau mau pakai prefix BJD
        return $x;
    }
}
