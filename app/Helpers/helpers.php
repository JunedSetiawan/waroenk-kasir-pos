<?php

if (!function_exists('formatRupiah')) {
    /**
     * Format angka ke format Rupiah
     * 
     * @param mixed $value
     * @param bool $withPrefix
     * @return string
     */
    function formatRupiah($value, $withPrefix = true)
    {
        $formatted = number_format((float) $value, 0, ',', '.');
        return $withPrefix ? 'Rp ' . $formatted : $formatted;
    }
}

if (!function_exists('unformatRupiah')) {
    /**
     * Menghapus format Rupiah dan mengembalikan angka
     * 
     * @param string $value
     * @return float
     */
    function unformatRupiah($value)
    {
        // Hapus Rp, spasi, titik (separator ribuan)
        $value = str_replace(['Rp', ' ', '.'], '', $value);
        // Replace koma dengan titik untuk desimal
        $value = str_replace(',', '.', $value);
        return (float) $value;
    }
}
