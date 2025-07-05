<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
    'member_id',
    'referral_number',
    'upi_number',
    'transaction_id',
    'amount',
    'screenshot',
    'type',
];
}
