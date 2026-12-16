<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class agreement extends Model
{
    protected $table ='agreement';
    protected $fillable = ['id','date','type_of_agreement','typeofagreement','ins_id','created_at','updated_at'];
}
