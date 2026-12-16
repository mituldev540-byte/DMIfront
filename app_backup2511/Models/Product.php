<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['producttype','productname','status','country','industry_id','ATTACHMENTS'];
}
