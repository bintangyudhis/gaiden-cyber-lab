<?php

namespace App\Http\Controllers;

use App\Models\LabModule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $modules = LabModule::where('is_active', true)->orderBy('id')->get();
        $doneIds = $request->user()->completions()->pluck('lab_module_id')->all();

        return view('dashboard', [
            'modules' => $modules,
            'doneIds' => $doneIds,
            'totalPoints' => $request->user()->totalPoints(),
            'doneCount' => count(array_intersect($doneIds, $modules->pluck('id')->all())),
            'totalModules' => $modules->count(),
            'maxPoints' => (int) $modules->sum('points'),
        ]);
    }
}
