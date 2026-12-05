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


// ===== Sesi aman dan token CSRF =====
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,   // tidak bisa dibaca JavaScript
        'samesite' => 'Lax',  // tidak ikut terkirim dari situs lain
        'secure'   => !empty($_SERVER['HTTPS']), // wajib HTTPS saat di hosting
    ]);
    session_start();
}

/**
 * Mengambil token CSRF sesi ini (dibuat otomatis jika belum ada).
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/**
 * Memeriksa token dari formulir dengan token di sesi.
 */
function csrfValid(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $token);
}