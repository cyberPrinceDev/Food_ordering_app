<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    //
    protected $guarded = ['id'];

    public function rider()
    {
        return $this->belongsTo(User::class, 'rider_id');
    }
}
