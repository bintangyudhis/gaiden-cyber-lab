<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\LabModule;
use App\Services\SsrfGuard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

/**
 * Modul SSRF ke layanan tiruan lokal.
 *
 * Fitur pratinjau URL versi rentan mengambil URL apa pun di localhost,
 * termasuk layanan internal tiruan yang tidak ditautkan ke mana pun.
 * Versi aman membatasi path ke area publik lab lewat SsrfGuard.
 * Kedua mode menolak host di luar localhost di kode.
 * PERINGATAN: hanya untuk latihan di localhost, data dummy.
 */
class SsrfController extends Controller
{
    public function __construct(private SsrfGuard $guard) {}

    public function vulnerable(): View
    {
        return view('lab.ssrf', [
            'module' => $this->module(), 'mode' => 'rentan', 'result' => null,
        ]);
    }

    public function safe(): View
    {
        return view('lab.ssrf', [
            'module' => $this->module(), 'mode' => 'aman', 'result' => null,
        ]);
    }

    public function fetchVulnerable(Request $request): View
    {
        return $this->fetch($request, safeMode: false);
    }

    public function fetchSafe(Request $request): View
    {
        return $this->fetch($request, safeMode: true);
    }

    public function fix(): View
    {
        return view('lab.ssrf-perbaikan', ['module' => $this->module()]);
    }

    /** Layanan internal tiruan. Isinya dummy, hanya untuk latihan SSRF. */
    public function internal(): JsonResponse
    {
        return response()->json([
            'layanan' => 'internal-tiruan',
            'catatan' => 'Data dummy layanan internal. Di sistem nyata endpoint seperti ini tidak boleh bisa dijangkau dari fitur pratinjau URL.',
            'token_dummy' => 'lab-dummy-bukan-rahasia-asli',
        ]);
    }

    /** Info publik lab, satu-satunya area yang diizinkan mode aman. */
    public function publicInfo(): JsonResponse
    {
        return response()->json([
            'layanan' => 'info-publik-lab',
            'catatan' => 'Info publik ini memang boleh diambil fitur pratinjau.',
        ]);
    }

    private function fetch(Request $request, bool $safeMode): View
    {
        $data = $request->validate(['url' => ['required', 'string', 'max:500']]);
        $url = trim($data['url']);
        $mode = $safeMode ? 'aman' : 'rentan';

        $error = $this->guard->check($url, $safeMode);
        if ($error !== null) {
            return view('lab.ssrf', [
                'module' => $this->module(), 'mode' => $mode,
                'result' => ['ok' => false, 'url' => $url, 'body' => $error],
            ]);
        }

        try {
            $response = Http::timeout(3)->get($url);
            $body = mb_substr($response->body(), 0, 2000);
            $ok = $response->successful();
        } catch (Throwable) {
            $body = 'Gagal mengambil URL. Pastikan server lab berjalan di alamat itu.';
            $ok = false;
        }

        return view('lab.ssrf', [
            'module' => $this->module(), 'mode' => $mode,
            'result' => ['ok' => $ok, 'url' => $url, 'body' => $body],
        ]);
    }

    private function module(): LabModule
    {
        return LabModule::where('slug', 'ssrf-lokal')->firstOrFail();
    }
}
