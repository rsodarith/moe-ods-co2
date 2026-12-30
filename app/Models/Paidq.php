<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paidq extends Model
{
	
    protected $fillable=
    [
    	'customer_id',
    	'fee',
    	'year',
    ];

    public function customer()
    {
    	return $this->belongsTo('App\Models\Customer');
    }

    public function qlicense(){
    	return $this->belongsTo('App\Models\Qlicense');
    }
}