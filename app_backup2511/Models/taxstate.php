<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class taxstate extends Model
{
    protected $fillable =['county','countycode','type','rate','address','city','state','zip','website
','website_link_name','website_link'];
}
