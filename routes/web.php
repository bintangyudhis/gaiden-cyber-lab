<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Lab\IdorController;
use App\Http\Controllers\Lab\SqliController;
use App\Http\Controllers\Lab\SsrfController;
use App\Http\Controllers\Lab\XssController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ScoreboardController;
use App\Models\LabModule;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'modules' => LabModule::where('is_active', true)->orderBy('id')->get(),
    ]);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

// Layanan internal tiruan untuk modul SSRF. Isinya dummy dan tidak
// ditautkan dari halaman mana pun, meniru layanan yang hanya boleh
// dijangkau dari dalam server sendiri.
Route::get('/internal/layanan', [SsrfController::class, 'internal']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', DashboardController::class);
    Route::get('/scoreboard', ScoreboardController::class);

    // Route lab terisolasi: hanya peserta yang sudah masuk, data dummy,
    // dan hanya untuk dijalankan di localhost.
    Route::prefix('lab')->group(function () {
        Route::get('/sql-injection', [SqliController::class, 'vulnerable']);
        Route::get('/sql-injection/aman', [SqliController::class, 'safe']);
        Route::get('/sql-injection/perbaikan', [SqliController::class, 'fix']);

        Route::get('/stored-xss', [XssController::class, 'vulnerable']);
        Route::get('/stored-xss/aman', [XssController::class, 'safe']);
        Route::get('/stored-xss/perbaikan', [XssController::class, 'fix']);
        Route::post('/stored-xss/komentar', [XssController::class, 'store']);

        Route::get('/idor', [IdorController::class, 'vulnerable']);
        Route::get('/idor/faktur/{id}', [IdorController::class, 'vulnerableShow'])->whereNumber('id');
        Route::get('/idor/aman', [IdorController::class, 'safe']);
        Route::get('/idor/aman/faktur/{id}', [IdorController::class, 'safeShow'])->whereNumber('id');
        Route::get('/idor/perbaikan', [IdorController::class, 'fix']);

        Route::get('/ssrf-lokal', [SsrfController::class, 'vulnerable']);
        Route::post('/ssrf-lokal/ambil', [SsrfController::class, 'fetchVulnerable']);
        Route::get('/ssrf-lokal/aman', [SsrfController::class, 'safe']);
        Route::post('/ssrf-lokal/aman/ambil', [SsrfController::class, 'fetchSafe']);
        Route::get('/ssrf-lokal/perbaikan', [SsrfController::class, 'fix']);
        Route::get('/ssrf-lokal/publik/info', [SsrfController::class, 'publicInfo']);

        Route::post('/{slug}/selesai', [ModuleController::class, 'complete']);
    });
});
