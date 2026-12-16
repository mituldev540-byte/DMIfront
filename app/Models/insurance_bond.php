<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class insurance_bond extends Model
{
    protected $table ='insurance_bond';
    public $timestamps = true;
    protected $fillable = ['insurance_id','type_of_bond','bond_category','bond_state','obilgee_name','commission_rate','commission_rate_renew','statuscheck','product_bond_id'];
}
