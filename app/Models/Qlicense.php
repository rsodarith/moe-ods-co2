<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Qlicense extends Model
{
    //
 protected $fillable=[
        'year','customer_id','status','no'];

     public function customer()
    {
        return $this->belongsTo('App\Models\Customer');
    }

     public function qldetail()
    {
        return $this->hasMany('App\Models\Qldetail');
    }

      public function Paidq()
    {
        return $this->hasOne('App\Models\Paidq');
    }

}
