<?php

namespace Tests\Feature;

use App\Models\LabModule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ScoreboardTest extends TestCase
{
    use RefreshDatabase;

    private function module(): LabModule
    {
        return LabModule::create([
            'slug' => 'sql-injection', 'title' => 'SQL Injection',
            'owasp_category' => 'A03:2025 Injection', 'difficulty' => 'mudah',
            'points' => 100, 'description' => 'modul', 'is_active' => true,
        ]);
    }

    public function test_selesai_memberi_poin_satu_kali_saja(): void
    {
        $this->module();
        $user = User::factory()->create();

        $this->actingAs($user)->post('/lab/sql-injection/selesai')
            ->assertRedirect('/dashboard');
        $this->actingAs($user)->post('/lab/sql-injection/selesai')
            ->assertRedirect('/dashboard');

        $this->assertSame(100, $user->fresh()->totalPoints());
        $this->assertDatabaseCount('module_completions', 1);
    }

    public function test_scoreboard_mengurutkan_poin_tertinggi(): void
    {
        $module = $this->module();
        $rendah = User::factory()->create(['name' => 'Rendah']);
        $tinggi = User::factory()->create(['name' => 'Tinggi']);
        $tinggi->completions()->create([
            'lab_module_id' => $module->id,
            'points_awarded' => 100,
            'completed_at' => now(),
        ]);

        $this->actingAs($rendah)->get('/scoreboard')
            ->assertOk()
            ->assertSeeInOrder(['Tinggi', 'Rendah']);
    }

    public function test_pendaftar_baru_berperan_peserta(): void
    {
        Role::findOrCreate('peserta');

        $this->post('/register', [
            'name' => 'Baru',
            'email' => 'baru@lab.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertTrue(User::where('email', 'baru@lab.local')->first()->hasRole('peserta'));
    }

    public function test_api_progres_hanya_untuk_pemilik_token(): void
    {
        $this->module();
        $user = User::factory()->create();
        $token = $user->createToken('tes')->plainTextToken;

        $this->withToken($token)->getJson('/api/v1/modules')
            ->assertOk()
            ->assertJsonPath('0.slug', 'sql-injection')
            ->assertJsonPath('0.completed', false);

        $this->getJson('/api/v1/modules')->assertUnauthorized();
    }
}
