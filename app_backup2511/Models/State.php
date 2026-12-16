<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $table ='statemaster';
    protected $fillable =['code','name','countrycode','stateid'];
}