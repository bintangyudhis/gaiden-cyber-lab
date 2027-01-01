<?php

namespace Tests\Feature;

use App\Models\LabComment;
use App\Models\LabModule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class XssModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        LabModule::create([
            'slug' => 'stored-xss', 'title' => 'Stored XSS',
            'owasp_category' => 'A03:2025 Injection', 'difficulty' => 'mudah',
            'points' => 100, 'description' => 'modul', 'is_active' => true,
        ]);
        LabComment::create([
            'author_name' => 'Penyerang',
            'body' => '<script>alert(1)</script>',
        ]);
    }

    public function test_versi_rentan_merender_html_mentah(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/lab/stored-xss')
            ->assertOk()
            ->assertSee('<script>alert(1)</script>', false);
    }

    public function test_versi_aman_meng_escape_html(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/lab/stored-xss/aman')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_komentar_tersimpan_dan_kembali_ke_mode_asal(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/lab/stored-xss/komentar', [
                'author_name' => 'Peserta',
                'body' => 'halo lab',
                'mode' => 'aman',
            ])
            ->assertRedirect('/lab/stored-xss/aman');

        $this->assertDatabaseHas('lab_comments', ['body' => 'halo lab']);
    }

    public function test_halaman_perbaikan_tampil(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/lab/stored-xss/perbaikan')
            ->assertOk()
            ->assertSee('Escape output');
    }
}
