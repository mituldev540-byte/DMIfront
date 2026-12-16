<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class insurance_policy extends Model
{
    protected $table ='insurance_policy';

    protected $fillable = ['policy_id','policy_name','policy_details','country','state','code'];

    public $timestamps = true;
}
