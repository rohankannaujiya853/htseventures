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
        'backup_password',
        'SponsorId',
        'SponsorIdname',
        'IntroducerId',
        'country',
        'package',
        'category_name', // ✅ Add this line
        'phone',
        'upi',
        // 'epin',
        'memberId',
        'side',
        'upline',
        'amount',
        'Lcount',
        'Rcount',
        'role',
        'status',
        'quantity',
    ];

    protected $hidden = [
        'password',
        'backup_password',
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


    public function kyc()
    {
        return $this->hasOne(Kyc::class, 'user_id');
    }

    public function scopePendingKyc($query)
    {
        return $query->where('role', 'member')->whereDoesntHave('kyc', function ($kyc) {
            $kyc->complete();
        });
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    public function sponsorMemberId(): ?string
    {
        return $this->SponsorId ?: null;
    }
}
