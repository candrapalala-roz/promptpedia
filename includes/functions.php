<?php
// Fungsi pembantu yang dipakai di banyak halaman.

/**
 * Membersihkan teks sebelum dicetak ke HTML (mencegah XSS).
 */
function e(?string $teks): string
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Mengubah judul menjadi slug URL. Contoh: "Halo Dunia!" -> "halo-dunia"
 */
function buatSlug(string $teks): string
{
    $slug = strtolower(trim($teks));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

/**
 * Format tanggal Indonesia sederhana.
 */
function tanggalIndo(string $tanggal): string
{
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}