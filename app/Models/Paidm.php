<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paidm extends Model
{
	
    protected $fillable=['customer_id','fee','materialrequest_id'];

    public function customer()
    {
    	return $this->belongsTo('App\Models\Customer');
    }

    public function materialrequest(){
    	return $this->belongsTo('App\Models\Materialrequest');
    }
}