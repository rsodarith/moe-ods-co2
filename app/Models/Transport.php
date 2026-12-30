<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transport extends Model
{
    //protected $fillable=['vill_name'];
    public function Materialrequest()
    {
        return $this->hasOne('App\Models\Materialrequest','transport');

    }
    public function Equipmentrequest()
    {
        return $this->hasOne('App\Models\Equipmentrequest','transport');
    }
}
