<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Materialrequest extends Model
{
    protected $table='materialrequests';
    protected $fillable=[
    	'manufacture_name','manufacture_country_id','import_port','import_date','manufacture_option',
        'transport', 'incoterm','billdate','billnumber', 'exchange_rate',
        'manufacture_option_description','aircon_service_option','aircon_service_option_description',
        'other_option','invoice_value_other_currency','currency', 'transit','tcountry','des_port',
        'other_option_description','self_usage_percent','other_usage_percent','other_info','quality',
        'request_id','licence_id','astatus', 'checker' , 'verifier' , 'rejecter' ,'approver' , 'finalizer', 'licensefile'
    ];
    public function Materialrequestdetails()
    {
        return $this->hasMany('App\Models\Materialrequestdetail');
    }
    public function Iladings()    {
        return $this->hasMany('App\Models\Ilading');
    }
    public function Ipackinglists()    {
        return $this->hasMany('App\Models\Ipackinglist');
    }
    public function Iinvoices()    {
        return $this->hasMany('App\Models\Iinvoice');
    }

    public function Tcountry()
    {
        return $this->belongsTo('App\Models\Country','tcountry');
    }

    public function Country()
    {
        return $this->belongsTo('App\Models\Country','manufacture_country_id');
    }

    public function mCountry()
    {
        return $this->belongsTo('App\Models\Country','from_country_id');
    }

    public function Customer()
    {

        return $this->belongsTo('App\Models\Customer');
    }

     public function Paidm()
    {
        return $this->hasOne('App\Models\Paidm');
    }

    public function Custom()
    {
        return $this->hasOne('App\Models\Customdeclareation');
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

    public function Port_Exported()
    {
        return $this->belongsTo('App\Models\Port_Entry','place_export');
    }

}