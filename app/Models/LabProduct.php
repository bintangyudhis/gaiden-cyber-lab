<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabProduct extends Model
{
    protected $fillable = ['name', 'category', 'price', 'is_public'];

    protected function casts(): array
    {
        return ['is_public' => 'boolean', 'price' => 'integer'];
    }
}
