<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\LabComment;
use App\Models\LabModule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Modul Stored XSS.
 *
 * Komentar disimpan apa adanya di kedua mode. Bedanya ada di tampilan:
 * versi rentan merender HTML mentah, versi aman meng-escape output.
 * PERINGATAN: hanya untuk latihan di localhost.
 */
class XssController extends Controller
{
    public function vulnerable(): View
    {
        return view('lab.xss', [
            'module' => $this->module(),
            'mode' => 'rentan',
            'comments' => LabComment::latest()->get(),
        ]);
    }

    public function safe(): View
    {
        return view('lab.xss', [
            'module' => $this->module(),
            'mode' => 'aman',
            'comments' => LabComment::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:60'],
            'body' => ['required', 'string', 'max:1000'],
            'mode' => ['nullable', 'in:rentan,aman'],
        ]);

        LabComment::create([
            'author_name' => $data['author_name'],
            'body' => $data['body'],
        ]);

        $target = ($data['mode'] ?? 'rentan') === 'aman'
            ? '/lab/stored-xss/aman'
            : '/lab/stored-xss';

        return redirect($target)->with('status', 'Komentar tersimpan.');
    }

    public function fix(): View
    {
        return view('lab.xss-perbaikan', ['module' => $this->module()]);
    }

    private function module(): LabModule
    {
        return LabModule::where('slug', 'stored-xss')->firstOrFail();
    }
}
