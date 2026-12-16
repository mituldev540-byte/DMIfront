<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class admin_professional extends Model
{
    //protected $table ='admin_professionals';
    //public $timestamps = true;
    protected $fillable=['profession','profession_state','profession_epr_date','profession_license','profession_note','admin_id'];
}
