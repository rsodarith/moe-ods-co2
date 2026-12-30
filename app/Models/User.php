<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $fillable = [
        'name', 'email', 'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function Materialrequests_check()
    {
        return $this->hasMany('App\Models\Materialrequest');
    }

    public function Materialrequests_verify()
    {
        return $this->hasMany('App\Models\Materialrequest');
    }

    public function Materialrequests_approve()
    {
        return $this->hasMany('App\Models\Materialrequest');
    }

    public function Materialrequests_finalize()
    {
        return $this->hasMany('App\Models\Materialrequest');
    }

    public function Materialrequests_reject()
    {
        return $this->hasMany('App\Models\Materialrequest');
    }

    public function Equipmentrequests_check()
    {
        return $this->hasMany('App\Models\Equipmentrequest');
    }

    public function Equipmentrequests_verify()
    {
        return $this->hasMany('App\Models\Equipmentrequest');
    }

    public function Equipmentrequests_approve()
    {
        return $this->hasMany('App\Models\Equipmentrequest');
    }

    public function Equipmentrequests_finalize()
    {
        return $this->hasMany('App\Models\Equipmentrequest');
    }

    public function Equipmentrequests_reject()
    {
        return $this->hasMany('App\Models\Equipmentrequest');
    }
}
