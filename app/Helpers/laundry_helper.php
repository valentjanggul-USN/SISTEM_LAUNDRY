<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount): string
    {
        return 'Rp ' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (! function_exists('format_tanggal')) {
    function format_tanggal(?string $date, bool $withTime = false): string
    {
        if (empty($date)) {
            return '-';
        }
        try {
            $format = $withTime ? 'd/m/Y H:i' : 'd/m/Y';
            return (new DateTime($date))->format($format);
        } catch (Throwable $e) {
            return $date;
        }
    }
}
