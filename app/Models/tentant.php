<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tentant extends Model
{
         protected $fillable = [
         'name',
        'phone',
        'proof',
        'email',
        'room_no',
        'rent',
        'status',
    ];
     public function room(){
        return $this->belongsTo(room::class, 'room_no', 'room_no');
    }
}
