<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductStateMaster extends Model
{
    protected $table = "product_state_master";
    protected $fillable = ['state_code','product_id'];
}
