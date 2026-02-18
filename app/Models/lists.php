<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class lists extends Model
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
        return $this->belongsTo(room::class);
    }
}
