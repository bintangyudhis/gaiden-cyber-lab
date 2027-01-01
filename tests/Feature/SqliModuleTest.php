<?php

namespace Tests\Feature;

use App\Models\LabModule;
use App\Models\LabProduct;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SqliModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        LabModule::create([
            'slug' => 'sql-injection', 'title' => 'SQL Injection',
            'owasp_category' => 'A03:2025 Injection', 'difficulty' => 'mudah',
            'points' => 100, 'description' => 'modul', 'is_active' => true,
        ]);
        LabProduct::create(['name' => 'Kopi Arabika', 'category' => 'minuman', 'price' => 85000, 'is_public' => true]);
        LabProduct::create(['name' => 'Harga grosir distributor', 'category' => 'internal', 'price' => 15000, 'is_public' => false]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/lab/sql-injection')->assertRedirect('/login');
    }

    public function test_versi_rentan_bisa_dibypass_untuk_produk_internal(): void
    {
        $user = User::factory()->create();
        $payload = "%' OR 1=1 -- ";

        $this->actingAs($user)
            ->get('/lab/sql-injection?q='.urlencode($payload))
            ->assertOk()
            ->assertSee('Harga grosir distributor');
    }

    public function test_versi_aman_menolak_payload_yang_sama(): void
    {
        $user = User::factory()->create();
        $payload = "%' OR 1=1 -- ";

        $this->actingAs($user)
            ->get('/lab/sql-injection/aman?q='.urlencode($payload))
            ->assertOk()
            ->assertDontSee('Harga grosir distributor')
            ->assertDontSee('Kopi Arabika');
    }

    public function test_versi_aman_tetap_menemukan_produk_publik(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/lab/sql-injection/aman?q=kopi')
            ->assertOk()
            ->assertSee('Kopi Arabika')
            ->assertDontSee('Harga grosir distributor');
    }

    public function test_halaman_perbaikan_tampil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/lab/sql-injection/perbaikan')
            ->assertOk()
            ->assertSee('parameter binding');
    }
}
