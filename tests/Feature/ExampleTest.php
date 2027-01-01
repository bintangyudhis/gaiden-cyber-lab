<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_tampil_dengan_peringatan_lab(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Gaiden Cyber Lab')
            ->assertSee('Jangan pernah deploy ke internet');
    }
}
