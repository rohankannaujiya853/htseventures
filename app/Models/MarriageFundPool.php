<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarriageFundPool extends Model
{
    protected $fillable = [
        'year',
        'total_amount',
        'contribution_count',
        'distribution_year',
        'payout_per_marriage',
        'distributed_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'float',
            'payout_per_marriage' => 'float',
            'distributed_at' => 'datetime',
        ];
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(MarriageFundContribution::class);
    }
}