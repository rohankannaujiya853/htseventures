<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cr',
        'dr',
        'total_amount',
        'work',
        'remark',
        'status',
    ];


        // ✅ Ensure float values (null nahi, 0.0 convert kare)
    protected $casts = [
        'cr' => 'float',
        'dr' => 'float',
        'total_amount' => 'float',
    ];


    // Optional: relationship to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
