<?php

namespace Tests\Feature;

use App\Models\LabModule;
use App\Models\ModuleCompletion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_menampilkan_progres_modul(): void
    {
        $user = User::factory()->create();
        $selesai = LabModule::create([
            'slug' => 'idor', 'title' => 'IDOR',
            'owasp_category' => 'A01:2025 Broken Access Control', 'difficulty' => 'mudah',
            'points' => 100, 'description' => 'modul', 'is_active' => true,
        ]);
        LabModule::create([
            'slug' => 'ssrf-lokal', 'title' => 'SSRF lokal',
            'owasp_category' => 'A10:2025 Server-Side Request Forgery', 'difficulty' => 'sedang',
            'points' => 150, 'description' => 'modul', 'is_active' => true,
        ]);
        ModuleCompletion::create([
            'user_id' => $user->id, 'lab_module_id' => $selesai->id,
            'points_awarded' => 100, 'completed_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('dari 250 poin')
            ->assertSee('dari 2 modul');
    }
}
