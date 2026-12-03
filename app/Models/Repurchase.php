<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repurchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'member_id',
        'amount',
        'package',
        'product_name',
        'remark',
        'status',
        'distributed_at',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'distributed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
