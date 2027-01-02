<?php

namespace Tests\Feature;

use App\Models\LabInvoice;
use App\Models\LabModule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IdorModuleTest extends TestCase
{
    use RefreshDatabase;

    private User $peserta;

    private LabInvoice $fakturSendiri;

    private LabInvoice $fakturOrang;

    protected function setUp(): void
    {
        parent::setUp();
        LabModule::create([
            'slug' => 'idor', 'title' => 'IDOR',
            'owasp_category' => 'A01:2025 Broken Access Control', 'difficulty' => 'mudah',
            'points' => 100, 'description' => 'modul', 'is_active' => true,
        ]);
        $this->peserta = User::factory()->create();
        $orang = User::factory()->create(['name' => 'Peserta Lain']);
        $this->fakturSendiri = LabInvoice::factory()->create([
            'user_id' => $this->peserta->id, 'number' => 'INV-LAB-1001',
        ]);
        $this->fakturOrang = LabInvoice::factory()->create([
            'user_id' => $orang->id, 'number' => 'INV-LAB-2001',
            'note' => 'Catatan pribadi peserta lain.',
        ]);
    }

    public function test_versi_rentan_membuka_faktur_peserta_lain(): void
    {
        $this->actingAs($this->peserta)
            ->get('/lab/idor/faktur/'.$this->fakturOrang->id)
            ->assertOk()
            ->assertSee('INV-LAB-2001')
            ->assertSee('Catatan pribadi peserta lain.');
    }

    public function test_versi_aman_menolak_faktur_peserta_lain(): void
    {
        $this->actingAs($this->peserta)
            ->get('/lab/idor/aman/faktur/'.$this->fakturOrang->id)
            ->assertNotFound();
    }

    public function test_versi_aman_tetap_membuka_faktur_sendiri(): void
    {
        $this->actingAs($this->peserta)
            ->get('/lab/idor/aman/faktur/'.$this->fakturSendiri->id)
            ->assertOk()
            ->assertSee('INV-LAB-1001');
    }

    public function test_daftar_hanya_menampilkan_faktur_sendiri(): void
    {
        $this->actingAs($this->peserta)
            ->get('/lab/idor')
            ->assertOk()
            ->assertSee('INV-LAB-1001')
            ->assertDontSee('INV-LAB-2001');
    }

    public function test_halaman_perbaikan_tampil(): void
    {
        $this->actingAs($this->peserta)
            ->get('/lab/idor/perbaikan')
            ->assertOk()
            ->assertSee('Cara memperbaiki');
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/lab/idor/faktur/'.$this->fakturOrang->id)
            ->assertRedirect('/login');
    }
}
