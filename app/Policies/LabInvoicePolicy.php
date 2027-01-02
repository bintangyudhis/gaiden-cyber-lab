<?php

namespace App\Policies;

use App\Models\LabInvoice;
use App\Models\User;

/**
 * Aturan akses faktur lab untuk versi aman modul IDOR.
 * Hanya pemilik faktur yang boleh melihat detailnya.
 */
class LabInvoicePolicy
{
    public function view(User $user, LabInvoice $invoice): bool
    {
        return $user->id === $invoice->user_id;
    }
}
