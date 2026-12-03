<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LevelIncome extends Model
{

     use HasFactory;

    protected $fillable = [
        'level',
        'members',
        'referral_bonus',
        'perform_bonus',
        'scholar_bonus',
        'magic_bonus',
        'sister_spot_bonus',
        'repurchase_income',
        'medical_fund_bonus',
    ];
}
