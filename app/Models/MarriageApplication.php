<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarriageApplication extends Model
{
    protected $fillable = [
        'user_id',
        'member_id',
        'pool_year',
        'distribution_year',
        'applicant_name',
        'spouse_name',
        'notes',
        'document',
        'status',
        'payout_amount',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'payout_amount' => 'float',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}