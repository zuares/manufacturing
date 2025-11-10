<?php

if (!function_exists('format_dec')) {
    function format_dec($value, int $decimals = 2): string
    {
        return number_format((float) $value, $decimals, ',', '.');
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah($value): string
    {
        return 'Rp ' . number_format(round((float) $value, 0), 0, ',', '.');
    }
}
