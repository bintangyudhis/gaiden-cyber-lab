<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\LabModule;
use App\Models\LabProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Modul SQL Injection.
 *
 * PERINGATAN: method vulnerable() SENGAJA rentan untuk latihan di
 * localhost. Jangan pernah menyalin pola itu ke aplikasi nyata,
 * dan jangan deploy lab ini ke internet.
 */
class SqliController extends Controller
{
    public function vulnerable(Request $request): View
    {
        $keyword = (string) $request->query('q', '');
        $products = [];

        if ($keyword !== '') {
            // SENGAJA RENTAN (lab): input digabung langsung ke query.
            $sql = "SELECT id, name, category, price, is_public FROM lab_products "
                ."WHERE is_public = 1 AND name LIKE '%{$keyword}%' ORDER BY id";
            try {
                $products = DB::select($sql);
            } catch (\Throwable) {
                $products = [];
            }
        }

        return view('lab.sqli', [
            'module' => $this->module(),
            'mode' => 'rentan',
            'keyword' => $keyword,
            'products' => $products,
        ]);
    }

    public function safe(Request $request): View
    {
        $keyword = (string) $request->query('q', '');
        $products = collect();

        if ($keyword !== '') {
            // AMAN: parameter binding, input tidak pernah menjadi bagian query.
            $products = LabProduct::where('is_public', true)
                ->where('name', 'like', '%'.$keyword.'%')
                ->orderBy('id')
                ->get();
        }

        return view('lab.sqli', [
            'module' => $this->module(),
            'mode' => 'aman',
            'keyword' => $keyword,
            'products' => $products,
        ]);
    }

    public function fix(): View
    {
        return view('lab.sqli-perbaikan', ['module' => $this->module()]);
    }

    private function module(): LabModule
    {
        return LabModule::where('slug', 'sql-injection')->firstOrFail();
    }
}
