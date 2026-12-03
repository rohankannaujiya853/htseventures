<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarriageFundContribution extends Model
{
    protected $fillable = [
        'marriage_fund_pool_id',
        'user_id',
        'member_id',
        'amount',
    ];

    public function pool(): BelongsTo
    {
        return $this->belongsTo(MarriageFundPool::class, 'marriage_fund_pool_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}