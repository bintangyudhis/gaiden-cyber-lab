<?php

namespace Tests\Unit;

use App\Services\SsrfGuard;
use PHPUnit\Framework\TestCase;

class SsrfGuardTest extends TestCase
{
    private SsrfGuard $guard;

    protected function setUp(): void
    {
        parent::setUp();
        $this->guard = new SsrfGuard;
    }

    public function test_host_luar_localhost_selalu_ditolak(): void
    {
        $this->assertNotNull($this->guard->check('http://example.com/', false));
        $this->assertNotNull($this->guard->check('http://example.com/', true));
        $this->assertNotNull($this->guard->check('http://192.168.1.1/admin', false));
    }

    public function test_skema_selain_http_ditolak(): void
    {
        $this->assertNotNull($this->guard->check('file:///etc/passwd', false));
        $this->assertNotNull($this->guard->check('gopher://127.0.0.1/', false));
    }

    public function test_mode_rentan_mengizinkan_path_internal_localhost(): void
    {
        $this->assertNull($this->guard->check('http://127.0.0.1:8000/internal/layanan', false));
    }

    public function test_mode_aman_menolak_path_internal(): void
    {
        $this->assertNotNull($this->guard->check('http://127.0.0.1:8000/internal/layanan', true));
    }

    public function test_mode_aman_mengizinkan_path_publik_lab(): void
    {
        $this->assertNull($this->guard->check('http://127.0.0.1:8000/lab/ssrf-lokal/publik/info', true));
        $this->assertNull($this->guard->check('http://localhost:8000/lab/ssrf-lokal/publik/info', true));
    }

    public function test_url_berkredensial_dan_dotdot_ditolak(): void
    {
        $this->assertNotNull($this->guard->check('http://user:pass@127.0.0.1:8000/lab/ssrf-lokal/publik/info', true));
        $this->assertNotNull($this->guard->check('http://127.0.0.1:8000/lab/ssrf-lokal/publik/../internal', true));
    }
}
