<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class ScoreboardController extends Controller
{
    public function __invoke(): View
    {
        $rows = User::query()
            ->withCount('completions')
            ->withSum('completions', 'points_awarded')
            ->orderByDesc('completions_sum_points_awarded')
            ->orderBy('name')
            ->get();

        return view('scoreboard', ['rows' => $rows]);
    }
}
