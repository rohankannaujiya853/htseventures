<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LevelIncome extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'level', 'members', 'amount', 'received', 'upgrade',
        'sponsor', 'profit', 'rank'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
