<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class position extends Model
{
    protected $table ='position';
    protected $fillable = ['id','position_name','created_at','updated_at'];
}
