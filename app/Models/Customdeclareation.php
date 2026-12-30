<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customdeclareation extends Model
{
	
   
    //protected $table = 'uoms';
    protected $fillable=['materialrequest_id','content'];
    //protected $table = 'uoms';
    public function equipmentrequest(){
    	return $this->belongsTo('App\Models\Materialrequest');
    }

  
}
