<?php

use App\Models\LabModule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// API v1 hanya membaca progres peserta sendiri. Tidak ada endpoint
// untuk memindai atau menyerang host mana pun.
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::get('/me', fn (Request $request) => [
        'name' => $request->user()->name,
        'email' => $request->user()->email,
        'points' => $request->user()->totalPoints(),
    ]);

    Route::get('/modules', function (Request $request) {
        $doneIds = $request->user()->completions()->pluck('lab_module_id')->all();

        return LabModule::where('is_active', true)->orderBy('id')->get()
            ->map(fn (LabModule $module) => [
                'slug' => $module->slug,
                'title' => $module->title,
                'owasp_category' => $module->owasp_category,
                'difficulty' => $module->difficulty,
                'points' => $module->points,
                'completed' => in_array($module->id, $doneIds, true),
            ]);
    });
});
