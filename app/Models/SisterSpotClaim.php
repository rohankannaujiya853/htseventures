<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SisterSpotClaim extends Model
{
    protected $fillable = [
        'user_id',
        'claim_year',
        'amount_requested',
        'amount_approved',
        'status',
        'description',
        'document',
        'admin_remark',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_requested' => 'float',
            'amount_approved' => 'float',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}