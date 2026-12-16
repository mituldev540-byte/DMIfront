<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $table ='countrymaster';
    protected $fillable =['code','name'];
}