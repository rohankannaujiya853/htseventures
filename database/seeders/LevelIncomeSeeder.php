<?php

namespace Database\Seeders;

use App\Models\LevelIncome;
use Illuminate\Database\Seeder;

class LevelIncomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $memberCounts = array_map(function ($i) {
            return $i === 1 ? 5 : pow(5, $i);
        }, range(1, 13));

        $magicGifts = [
            5 => 'TIE',
            25 => 'BLAZER',
            125 => 'PRESS',
            625 => 'LED TV',
            3125 => 'MOBILE',
            15625 => 'LAPTOP',
            78125 => 'BIKE',
            390625 => 'CAR',
            1953125 => 'HOME',
            9765625 => 'TOUR+',
            48828125 => '------',
            244140625 => '-----',
            1220703125 => '-----'
        ];

        foreach (range(1, 13) as $i) {
            $members = $memberCounts[$i - 1];
            $referral = $members * 150;

            $performBonuses = [400, 1000, 2500, 6250, 15625, 46875, 156250, 390625, 976562.5, 2441406.25, 5859375, 146484375, 366210937.5];
            $perform = $performBonuses[$i - 1] ?? 0;

            $scholarBonuses = [100, 400, 1600, 6400, 25600, 102350, 409600, 1638400, 6553600, 26214400, 104857600, 419430400, 1677721600];
            $scholar = $scholarBonuses[$i - 1] ?? 0;

            $magic = $magicGifts[$members] ?? '-----';

            $sisterSpot = 0;

            $repurchase = ($i <= 5) ? '2%' : (($i <= 9) ? '3%' : '4%');

            $medical = ($i >= 7 && $i <= 9) ? '₹1,00,000' : (($i >= 10) ? '₹5,00,000' : '---');

            LevelIncome::create([
                'level' => $i,
                'members' => $members,
                'referral_bonus' => $referral,
                'perform_bonus' => $perform,
                'scholar_bonus' => $scholar,
                'magic_bonus' => $magic,
                'sister_spot_bonus' => $sisterSpot,
                'repurchase_income' => $repurchase,
                'medical_fund_bonus' => $medical,
            ]);
        }
    }
}
