<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorporationRenewRecord extends Model
{
    //protected $table = "product_state_master";
    protected $fillable = ['id','renew_for_year','renew_year','renew_amount','paid_amount','payment_method','status','annually_receipt','officer','receipt','officer'];
}
