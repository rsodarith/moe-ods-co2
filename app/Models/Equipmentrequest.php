<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipmentrequest extends Model
{
    protected $fillable=['manufacture_name','country_id','import_port','import_date','other_info','place_import',
    'place_export','address','customer_id','import_status','file_import_department','file_shipping',
    'file_custom_declareation','file_invoice','manufacture_country_id' ,'astatus','checker' , 'verifier' ,
     'rejecter' ,'approver' , 'finalizer' ,'manufacture_option','aircon_service_option','other_option',
     'other_option_description', 'transport', 'incoterm','billdate','billnumber', 'exchange_rate',
     'invoice_value_other_currency', 'currency', 'transit','tcountry', 'licensefile'
    ];

    public function Equipmentrequestdetail()
    {
    	return $this->hasMany('App\Models\Equipmentrequestdetail');
    }

      public function Paideq()
    {
        return $this->hasOne('App\Models\Paideq');
    }

    public function Custom()
    {
        return $this->hasOne('App\Models\Customdeclareationeq');
    }

     public function Customer()
    {

        return $this->belongsTo('App\Models\Customer');
    }

        public function Country()
    {
        return $this->belongsTo('App\Models\Country','manufacture_country_id');
    }

    public function mCountry()
    {
        return $this->belongsTo('App\Models\Country','country_id');
    }

    public function Eladings()    {
        return $this->hasMany('App\Models\Elading');
    }
    public function Epackinglists()    {
        return $this->hasMany('App\Models\Epackinglist');
    }
    public function Einvoices()    {
        return $this->hasMany('App\Models\Einvoice');
    }

    public function Checker(){
        return $this->belongsTo('App\Models\User','checker');
    }

     public function Verifier(){
        return $this->belongsTo('App\Models\User','verifier');
    }
    public function Approver(){
        return $this->belongsTo('App\Models\User','approver');
    }

     public function Finalizer(){
        return $this->belongsTo('App\Models\User','finalizer');
    }

    public function Rejecter(){
        return $this->belongsTo('App\Models\User','rejecter');
    }
    public function Port_Entries()
    {
        return $this->belongsTo('App\Models\Port_Entry','place_import');
    }

    public function Transport()
    {
        return $this->belongsTo('App\Models\Transport','transport');
    }
}
