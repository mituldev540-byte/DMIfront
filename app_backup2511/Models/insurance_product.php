<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class insurance_product extends Model
{
    protected $table ='insurance_product';
    protected $fillable = ['insurance_id','product_type','product_id','industry_id','country','productname','state'];
    public $timestamps = true;
}
