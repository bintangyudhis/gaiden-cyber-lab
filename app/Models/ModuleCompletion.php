<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModuleCompletion extends Model
{
    protected $fillable = ['user_id', 'lab_module_id', 'points_awarded', 'completed_at'];

    protected function casts(): array
    {
        return ['completed_at' => 'datetime', 'points_awarded' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function labModule(): BelongsTo
    {
        return $this->belongsTo(LabModule::class);
    }
}
