<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Donation extends Model
{
      use HasFactory;
     protected $fillable = [
        'user_id', 'name', 'amount', 'image'
    ];

      public function user()
    {
        return $this->belongsTo(User::class);
    }

}
