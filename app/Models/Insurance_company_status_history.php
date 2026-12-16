<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Insurance_company_status_history extends Model
{
    protected $table ='Insurance_company_status_history';
    public $timestamps = true;
    protected $fillable = ['ins_id','status','date','updated_at','created_at'];
}
