<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\MediaLibrary\HasMedia\HasMedia;
use Spatie\MediaLibrary\HasMedia\HasMediaTrait;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Ratingview extends Authenticatable implements JWTSubject

{
    use Notifiable;
    protected $table='ratingview';
    protected $fillable = [
        'id','driver_id','user_id','rating','reviewmsg'];
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }
    public function getJWTCustomClaims()
    {
        return [];
    }
    protected $hidden = [
        'password', 'remember_token',
    ];
     

    public function resume()
    {
        return $this->hasOne('App\Model\Media', 'model_id')->where('collection_name', '=', 'resume_file');
    }

    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = (Hash::needsRehash($password)) ? Hash::make($password) : $password;
    }

    public function scopeUsers($query)
    {
        return $query->where('role', 'user');
    }

    public function scopeAgents($query)
    {
        return $query->where('role', 'agent');
    }

    public function scopeCompanies($query)
    {
        return $query->where('role', 'company');
    }
    public function modulelist()
    {
        return $this->hasMany('App\Model\rolemenumanage','id', 'u_id');
    }
    public function productpricesuserwise()
    {
        return $this->hasMany('App\Model\productpricesuser','userid','id');
    }

    /*  public function orderdetails()
    {
        return $this->hasMany('App\Model\orderdetails','id','id');
    } */
   
}
