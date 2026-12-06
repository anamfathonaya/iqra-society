<?php
/**
 * Helper terpadu resolusi URL avatar (URL Google/eksternal vs file lokal uploads/avatars)
 * dan pemformatan harga kelas/buku.
 */

if (!function_exists('iqra_avatar_url')) {
    /**
     * Mengembalikan URL aman untuk menampilkan avatar user, atau null jika kosong / tidak ditemukan.
     */
    function iqra_avatar_url(?string $avatar, string $local_prefix = '../uploads/avatars/'): ?string
    {
        $raw = trim((string) $avatar);
        if ($raw === '' || preg_match('/[\x00-\x20\x7f]/', $raw)) {
            return null;
        }

        if (preg_match('#^https?://#i', $raw)) {
            if (filter_var($raw, FILTER_VALIDATE_URL) === false) {
                return null;
            }
            $scheme = strtolower((string) parse_url($raw, PHP_URL_SCHEME));
            $host   = (string) parse_url($raw, PHP_URL_HOST);
            if (($scheme !== 'https' && $scheme !== 'http') || $host === '') {
                return null;
            }
            return $raw;
        }

        $file = basename($raw);
        if ($file === '' || $file === '.' || $file === '..') {
            return null;
        }

        if (is_file(__DIR__ . '/../uploads/avatars/' . $file)) {
            return rtrim($local_prefix, '/') . '/' . rawurlencode($file);
        }

        return null;
    }
}

if (!function_exists('iqra_format_price')) {
    /**
     * Memformat harga numerik menjadi 'Gratis' bila <= 0 atau 'Rp X.XXX'.
     */
    function iqra_format_price($price, string $free_label = 'Gratis'): string
    {
        $amount = (float) $price;
        if ($amount <= 0) {
            return $free_label;
        }
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
