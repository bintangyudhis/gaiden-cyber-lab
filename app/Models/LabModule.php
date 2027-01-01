<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LabModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'title', 'owasp_category', 'difficulty',
        'points', 'description', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'points' => 'integer'];
    }

    public function completions(): HasMany
    {
        return $this->hasMany(ModuleCompletion::class);
    }

    public function isCompletedBy(User $user): bool
    {
        return $this->completions()->where('user_id', $user->id)->exists();
    }
}
