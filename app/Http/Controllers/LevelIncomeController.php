<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LevelIncome;
use Illuminate\Support\Facades\Auth;
use App\Models\LevelRank;

use App\Models\User;

class LevelIncomeController extends Controller
{
 public function index()
{
    $user = auth()->user();

    $levelSettings = [
        1 => ['amount' => 150, 'upgrade' => '300', 'sponsor' => 50, 'rank' => 'Prime'],
        2 => ['amount' => 300, 'upgrade' => '500+100 global ID', 'sponsor' => 100, 'rank' => 'Star'],
        3 => ['amount' => 500, 'upgrade' => '1000', 'sponsor' => 200, 'rank' => 'Five Star'],
        4 => ['amount' => 1000, 'upgrade' => '2000', 'sponsor' => 500, 'rank' => 'Bronze'],
        5 => ['amount' => 2000, 'upgrade' => '5000', 'sponsor' => 1000, 'rank' => 'Silver'],
        6 => ['amount' => 5000, 'upgrade' => '12000', 'sponsor' => 2500, 'rank' => 'Gold'],
        7 => ['amount' => 12000, 'upgrade' => '25000', 'sponsor' => 5000, 'rank' => 'Platinum'],
        8 => ['amount' => 25000, 'upgrade' => '50000', 'sponsor' => 10000, 'rank' => 'Ruby'],
        9 => ['amount' => 50000, 'upgrade' => '100000', 'sponsor' => 20000, 'rank' => 'Emerald'],
        10 => ['amount' => 100000, 'upgrade' => '200000', 'sponsor' => 50000, 'rank' => 'Crown'],
        11 => ['amount' => 200000, 'upgrade' => '500000', 'sponsor' => 100000, 'rank' => 'Blue Diamond'],
        12 => ['amount' => 500000, 'upgrade' => 'No upgrade', 'sponsor' => 200000, 'rank' => 'Diamond'],
    ];

    $levels = [];
    $currentLevel = 1;
    $currentMembers = [$user->memberId];

    while ($currentLevel <= 12 && count($currentMembers)) {
        $nextLevelMembers = [];

        foreach ($currentMembers as $memberId) {
            $children = \App\Models\User::where('SponsorId', $memberId)
                        ->where('status', 'active') // Only active users
                        ->get();

            foreach ($children as $child) {
                $nextLevelMembers[] = $child->memberId;
            }
        }

        $memberCount = count($nextLevelMembers);
        $amount = $levelSettings[$currentLevel]['amount'] ?? 0;
        $received = $memberCount * $amount;
        $upgrade = $levelSettings[$currentLevel]['upgrade'] ?? '--';
        $sponsor = $levelSettings[$currentLevel]['sponsor'] ?? 0;
        $profit = $received - $sponsor;
        $rank = $levelSettings[$currentLevel]['rank'] ?? '---';

        $levels[] = [
            'level' => $currentLevel,
            'members' => $memberCount,
            'amount' => $amount,
            'received' => $received,
            'upgrade' => $upgrade,
            'sponsor' => $sponsor,
            'profit' => $profit,
            'rank' => $rank,
        ];

        $currentMembers = $nextLevelMembers;
        $currentLevel++;
    }

    return view('level.income', compact('user', 'levels'));
}


// public function showLevelTeam($memberId)
// {
//     $rootMember = User::where('memberId', $memberId)->firstOrFail();

//     // Existing logic for finding levels
//     $levels = []; // 👈 आपकी जो भी level logic है वो यहां रहेगी

//     return view('team_manager.level_team', [
//         'rootMember' => $rootMember,
//         'levels' => $levels,
//         'user' => $rootMember // 👈 यह जोड़ना जरूरी है
//     ]);
// }


}
