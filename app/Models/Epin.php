<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\HasMany;









class Epin extends Model
{
    protected $fillable = [
        'epin_number',
         'price',
          'status',
           'user_id',
        //    'total_pin',
           'memberId',
           'TransferID',
           'used_member_details',
           'login_member_details',
           'date_of_use',

    ];
}

