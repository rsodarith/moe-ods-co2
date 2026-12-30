<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customdeclareationeq extends Model
{
	
    protected $fillable=['equipmentrequest_id','content'];
    //protected $table = 'uoms';
    public function equipmentrequest(){
    	return $this->belongsTo('App\Models\Equipmentrequest');
    }

  
}
