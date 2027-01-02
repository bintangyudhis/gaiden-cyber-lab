<?php

namespace Database\Factories;

use App\Models\LabInvoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LabInvoice> */
class LabInvoiceFactory extends Factory
{
    protected $model = LabInvoice::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'number' => 'INV-LAB-'.fake()->unique()->numerify('####'),
            'item' => fake()->randomElement(['Kopi Arabika 200g', 'Teh Melati 100g', 'Beras Premium 5kg']),
            'amount' => fake()->numberBetween(20000, 200000),
            'status' => 'lunas',
            'note' => 'Catatan dummy lab.',
        ];
    }
}
