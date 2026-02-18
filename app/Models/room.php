<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class room extends Model
{
       protected $fillable = [
         'room_no',
        'capacity',
        'rent',
        'status',
    ];
}
