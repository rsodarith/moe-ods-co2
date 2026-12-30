<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotarequest extends Model
{
	protected $table='quotarequests';
    protected $fillable=['customer_id','status', 'licensefile'];

    public function Quotarequestfiles()
    {
    	return $this->hasMany('App\Models\Quotarequestfile');
    }

    public function Quotarequestdetails()
    {
    	return $this->hasMany('App\Models\Quotarequestde_tail');
    }

    public function Customer()
    {

        return $this->belongsTo('App\Models\Customer');
    }


}
