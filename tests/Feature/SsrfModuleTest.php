<?php

namespace Tests\Feature;

use App\Models\LabModule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SsrfModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        LabModule::create([
            'slug' => 'ssrf-lokal', 'title' => 'SSRF lokal',
            'owasp_category' => 'A10:2025 Server-Side Request Forgery',
            'difficulty' => 'sedang', 'points' => 150,
            'description' => 'modul', 'is_active' => true,
        ]);
        Http::fake([
            '127.0.0.1:8000/internal/layanan' => Http::response('{"token_dummy":"lab-dummy"}', 200),
            '127.0.0.1:8000/lab/ssrf-lokal/publik/info' => Http::response('{"layanan":"info-publik-lab"}', 200),
        ]);
    }

    public function test_versi_rentan_mengambil_layanan_internal(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/lab/ssrf-lokal/ambil', ['url' => 'http://127.0.0.1:8000/internal/layanan'])
            ->assertOk()
            ->assertSee('lab-dummy');
    }

    public function test_versi_aman_menolak_layanan_internal(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/lab/ssrf-lokal/aman/ambil', ['url' => 'http://127.0.0.1:8000/internal/layanan'])
            ->assertOk()
            ->assertSee('Mode aman hanya mengizinkan')
            ->assertDontSee('lab-dummy');
    }

    public function test_versi_aman_mengizinkan_info_publik(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/lab/ssrf-lokal/aman/ambil', ['url' => 'http://127.0.0.1:8000/lab/ssrf-lokal/publik/info'])
            ->assertOk()
            ->assertSee('info-publik-lab');
    }

    public function test_host_luar_ditolak_di_kedua_mode(): void
    {
        $user = User::factory()->create();
        foreach (['/lab/ssrf-lokal/ambil', '/lab/ssrf-lokal/aman/ambil'] as $path) {
            $this->actingAs($user)
                ->post($path, ['url' => 'http://example.com/'])
                ->assertOk()
                ->assertSee('Host di luar localhost ditolak');
        }
        Http::assertNothingSent();
    }

    public function test_halaman_perbaikan_tampil(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/lab/ssrf-lokal/perbaikan')
            ->assertOk()
            ->assertSee('daftar izin');
    }
}
