<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Subject extends Model
{
     protected $table = 'subject'; // 👈 यहाँ table का सही नाम दो
    protected $fillable = [ 'subject', 'status'];
}
