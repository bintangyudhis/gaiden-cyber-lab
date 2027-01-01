<?php

namespace Database\Seeders;

use App\Models\LabComment;
use App\Models\LabModule;
use App\Models\LabProduct;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Seeder demo ditolak di production. Lab ini hanya untuk localhost.');

            return;
        }

        foreach (['admin', 'peserta'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@lab.local'],
            ['name' => 'Admin Lab', 'password' => Hash::make('password')],
        );
        $admin->syncRoles(['admin']);

        $peserta = User::updateOrCreate(
            ['email' => 'peserta@lab.local'],
            ['name' => 'Peserta Demo', 'password' => Hash::make('password')],
        );
        $peserta->syncRoles(['peserta']);

        LabModule::updateOrCreate(['slug' => 'sql-injection'], [
            'title' => 'SQL Injection pada pencarian produk',
            'owasp_category' => 'A03:2025 Injection',
            'difficulty' => 'mudah',
            'points' => 100,
            'description' => 'Pencarian produk versi rentan menggabungkan input langsung ke query SQL. Coba tampilkan produk yang tidak publik, lalu bandingkan dengan versi aman yang memakai parameter binding.',
            'is_active' => true,
        ]);

        LabModule::updateOrCreate(['slug' => 'stored-xss'], [
            'title' => 'Stored XSS pada buku tamu',
            'owasp_category' => 'A03:2025 Injection',
            'difficulty' => 'mudah',
            'points' => 100,
            'description' => 'Buku tamu versi rentan menampilkan komentar tanpa escaping sehingga HTML dan script ikut dirender. Bandingkan dengan versi aman yang meng-escape output.',
            'is_active' => true,
        ]);

        $products = [
            ['Kopi Arabika 200g', 'minuman', 85000, true],
            ['Teh Melati 100g', 'minuman', 32000, true],
            ['Beras Premium 5kg', 'sembako', 72000, true],
            ['Minyak Goreng 2L', 'sembako', 41000, true],
            ['Harga grosir distributor', 'internal', 15000, false],
            ['Kode promo karyawan', 'internal', 0, false],
        ];
        foreach ($products as [$name, $category, $price, $public]) {
            LabProduct::updateOrCreate(['name' => $name], [
                'category' => $category, 'price' => $price, 'is_public' => $public,
            ]);
        }

        LabComment::firstOrCreate(
            ['author_name' => 'Tamu', 'body' => 'Labnya rapi, lanjutkan.'],
        );
    }
}
