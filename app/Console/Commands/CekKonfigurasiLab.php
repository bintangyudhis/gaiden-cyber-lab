<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Cek konfigurasi lab sendiri dari sisi defensive.
 * Hanya membaca konfigurasi aplikasi ini, tidak menyentuh host lain.
 */
class CekKonfigurasiLab extends Command
{
    protected $signature = 'lab:cek-konfigurasi';

    protected $description = 'Periksa konfigurasi keamanan dasar lab ini';

    public function handle(): int
    {
        $checks = [
            ['APP_ENV bukan production', config('app.env') !== 'production',
                'Lab sengaja rentan, jangan pernah jalan sebagai production.'],
            ['APP_DEBUG mati di luar local', config('app.env') === 'local' || ! config('app.debug'),
                'Debug menyala membocorkan stack trace dan konfigurasi.'],
            ['APP_KEY terisi', filled(config('app.key')),
                'Tanpa APP_KEY sesi dan enkripsi tidak aman.'],
            ['Session cookie http_only', (bool) config('session.http_only'),
                'Cookie sesi tidak boleh dibaca JavaScript.'],
            ['Session cookie same_site terisi', filled(config('session.same_site')),
                'SameSite membantu menahan CSRF.'],
            ['APP_URL menunjuk localhost', in_array(parse_url((string) config('app.url'), PHP_URL_HOST), ['127.0.0.1', 'localhost', '::1'], true),
                'Lab sengaja rentan, APP_URL harus localhost, bukan domain publik.'],
        ];

        $failed = 0;
        foreach ($checks as [$name, $ok, $note]) {
            $this->line(($ok ? '[lolos] ' : '[gagal] ').$name);
            if (! $ok) {
                $failed++;
                $this->line('         '.$note);
            }
        }

        $this->newLine();
        $this->info($failed === 0
            ? 'Semua cek konfigurasi lolos.'
            : "{$failed} cek gagal, perbaiki sebelum latihan.");

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
