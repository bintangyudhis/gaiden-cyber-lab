<?php

namespace Database\Seeders;

use App\Models\LabComment;
use App\Models\LabInvoice;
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

        LabModule::updateOrCreate(['slug' => 'idor'], [
            'title' => 'Broken Access Control dan IDOR pada faktur',
            'owasp_category' => 'A01:2025 Broken Access Control',
            'difficulty' => 'mudah',
            'points' => 100,
            'description' => 'Detail faktur versi rentan hanya memakai id di URL tanpa memeriksa pemiliknya. Ganti angka id dan baca faktur peserta lain, lalu bandingkan dengan versi aman yang memakai policy kepemilikan.',
            'is_active' => true,
        ]);

        LabModule::updateOrCreate(['slug' => 'ssrf-lokal'], [
            'title' => 'SSRF ke layanan tiruan lokal',
            'owasp_category' => 'A10:2025 Server-Side Request Forgery',
            'difficulty' => 'sedang',
            'points' => 150,
            'description' => 'Fitur pratinjau URL versi rentan mengambil alamat localhost apa pun dari sisi server, termasuk layanan internal tiruan. Versi aman membatasi path ke area publik lab dengan daftar izin.',
            'is_active' => true,
        ]);

        // Peserta kedua sebagai pemilik faktur yang jadi sasaran IDOR.
        $korban = User::updateOrCreate(
            ['email' => 'korban@lab.local'],
            ['name' => 'Peserta Lain', 'password' => Hash::make('password')],
        );
        $korban->syncRoles(['peserta']);

        $invoices = [
            [$peserta, 'INV-LAB-1001', 'Kopi Arabika 200g', 85000, 'Faktur demo milikmu.'],
            [$peserta, 'INV-LAB-1002', 'Teh Melati 100g', 32000, 'Faktur demo milikmu.'],
            [$korban, 'INV-LAB-2001', 'Beras Premium 5kg', 72000, 'Catatan pribadi peserta lain, jangan sampai terbaca orang.'],
            [$korban, 'INV-LAB-2002', 'Minyak Goreng 2L', 41000, 'Alamat kirim dummy peserta lain.'],
        ];
        foreach ($invoices as [$owner, $number, $item, $amount, $note]) {
            LabInvoice::updateOrCreate(['number' => $number], [
                'user_id' => $owner->id, 'item' => $item,
                'amount' => $amount, 'status' => 'lunas', 'note' => $note,
            ]);
        }

        LabComment::firstOrCreate(
            ['author_name' => 'Tamu', 'body' => 'Labnya rapi, lanjutkan.'],
        );
    }
}
