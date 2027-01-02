<?php

namespace App\Services;

/**
 * Penjaga target untuk modul SSRF.
 *
 * Batas keras lab: fetcher hanya boleh menyentuh localhost, di kedua
 * mode. Bedanya, mode aman juga membatasi path ke area publik lab dan
 * menolak path layanan internal. Host lain selalu ditolak di kode.
 */
class SsrfGuard
{
    /** @var list<string> */
    public const ALLOWED_HOSTS = ['127.0.0.1', 'localhost', '::1'];

    public const PUBLIC_PATH_PREFIX = '/lab/ssrf-lokal/publik/';

    public function check(string $url, bool $safeMode): ?string
    {
        $parts = parse_url($url);
        if ($parts === false || empty($parts['host'])) {
            return 'URL tidak valid.';
        }

        $scheme = strtolower($parts['scheme'] ?? '');
        if (! in_array($scheme, ['http', 'https'], true)) {
            return 'Skema URL harus http atau https.';
        }

        $host = strtolower(trim($parts['host'], '[]'));
        if (! in_array($host, self::ALLOWED_HOSTS, true)) {
            return 'Host di luar localhost ditolak. Lab ini tidak menyentuh host lain.';
        }

        if (! empty($parts['user']) || ! empty($parts['pass'])) {
            return 'URL berisi kredensial ditolak.';
        }

        $path = $parts['path'] ?? '/';
        if (str_contains($path, '..')) {
            return 'Path berisi .. ditolak.';
        }

        if ($safeMode && ! str_starts_with($path, self::PUBLIC_PATH_PREFIX)) {
            return 'Mode aman hanya mengizinkan path publik lab: '.self::PUBLIC_PATH_PREFIX;
        }

        return null;
    }
}
