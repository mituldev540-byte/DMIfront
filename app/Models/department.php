<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class department extends Model
{
    protected $table ='department';
    public $timestamps = true;
    protected $fillable = ['id','department_name','created_at','updated_at'];
}
