<?php

namespace App\Http\Controllers;

use App\Models\LabModule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /** Tandai modul selesai. Poin hanya diberikan satu kali per modul. */
    public function complete(Request $request, string $slug): RedirectResponse
    {
        $module = LabModule::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $completion = $request->user()->completions()->firstOrCreate(
            ['lab_module_id' => $module->id],
            ['points_awarded' => $module->points, 'completed_at' => now()],
        );

        $message = $completion->wasRecentlyCreated
            ? "Modul selesai. Kamu dapat {$module->points} poin."
            : 'Modul ini sudah pernah kamu selesaikan, poin tidak ditambah lagi.';

        return redirect('/dashboard')->with('status', $message);
    }
}
