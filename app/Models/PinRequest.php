<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PinRequest extends Model
{
    use HasFactory;

protected $fillable = [
    'member_id',
    'name',
    'quantity',
    'amount',
    'transaction_id',
    'screenshot',
    'message',
    'status',
];
}
