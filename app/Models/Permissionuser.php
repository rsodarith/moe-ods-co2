<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permissionuser extends Model
{
    //

    public function customer()
    {
        return $this->belongsTo('App\Models\User');
    }
}