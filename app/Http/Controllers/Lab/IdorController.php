<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\LabInvoice;
use App\Models\LabModule;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Modul Broken Access Control dan IDOR.
 *
 * Versi rentan mengambil faktur hanya dari id di URL tanpa memeriksa
 * pemiliknya, jadi peserta bisa membaca faktur peserta lain dengan
 * mengganti angka id. Versi aman memeriksa kepemilikan lewat policy.
 * PERINGATAN: hanya untuk latihan di localhost, data dummy.
 */
class IdorController extends Controller
{
    public function vulnerable(Request $request): View
    {
        return view('lab.idor', [
            'module' => $this->module(),
            'mode' => 'rentan',
            'invoices' => $request->user()->invoices()->latest()->get(),
        ]);
    }

    public function vulnerableShow(int $id): View
    {
        // SENGAJA RENTAN (lab): tidak ada cek pemilik. Siapa pun yang
        // sudah masuk bisa membuka faktur id berapa pun.
        $invoice = LabInvoice::with('owner')->findOrFail($id);

        return view('lab.idor-detail', [
            'module' => $this->module(),
            'mode' => 'rentan',
            'invoice' => $invoice,
        ]);
    }

    public function safe(Request $request): View
    {
        return view('lab.idor', [
            'module' => $this->module(),
            'mode' => 'aman',
            'invoices' => $request->user()->invoices()->latest()->get(),
        ]);
    }

    public function safeShow(Request $request, int $id): View
    {
        // AMAN: faktur dicari di dalam milik peserta sendiri, lalu
        // policy memeriksa kepemilikan sekali lagi. Faktur orang lain
        // menjawab 404, seolah tidak ada.
        $invoice = $request->user()->invoices()->with('owner')->findOrFail($id);
        $this->authorize('view', $invoice);

        return view('lab.idor-detail', [
            'module' => $this->module(),
            'mode' => 'aman',
            'invoice' => $invoice,
        ]);
    }

    public function fix(): View
    {
        return view('lab.idor-perbaikan', ['module' => $this->module()]);
    }

    private function module(): LabModule
    {
        return LabModule::where('slug', 'idor')->firstOrFail();
    }
}
