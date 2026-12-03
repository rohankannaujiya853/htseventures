<?php

namespace App\Http\Controllers;

use App\Models\LevelIncome;
use App\Services\PlanConfig;


class LevelController extends Controller
{

    public function index()
    {
        $levels = LevelIncome::orderBy('level')->get();
        $packages = PlanConfig::activePackages();
        return view('level.level', compact('levels', 'packages'));
    }

}
