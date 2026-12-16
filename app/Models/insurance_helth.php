<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class insurance_helth extends Model
{
    protected $table ='insurance_helth';
    public $timestamps = true;
    protected $fillable = ['insurance_id','type_of_bond','helth_category','helth_state','obilgee_name','commission_rate','commission_rate_renew','statuscheck','product_helth_id'];
}
