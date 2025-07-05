<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'SponsorId',
        'SponsorIdname',
        'country',
        'phone',
        'upi',
        'epin',
        'memberId',
        'side',
        'upline',
        'amount',
        'Lcount',
        'Rcount',
         'role', // ✅ Add this line
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'amount' => 'decimal:2',
            'Lcount' => 'integer',
            'Rcount' => 'integer',
        ];
    }


    // ✅ Yeh method add karo
    public function kyc()
    {
        return $this->hasOne(Kyc::class, 'user_id');
    }
}
