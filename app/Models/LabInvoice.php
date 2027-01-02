<?php

namespace App\Models;

use Database\Factories\LabInvoiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabInvoice extends Model
{
    /** @use HasFactory<LabInvoiceFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 'number', 'item', 'amount', 'status', 'note',
    ];

    protected function casts(): array
    {
        return ['amount' => 'integer'];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function amountFormatted(): string
    {
        return 'Rp'.number_format($this->amount, 0, ',', '.');
    }
}
