<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $table ='language_setting';
    protected $fillable = ['language','name','created_at','updated_at'];

}
