<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class States extends Model
{
    protected $fillable =['authority_name','short_name','type_of_tax','telephone','address','city','state','zip','website
','website_link_name','website_link','taxation_1','taxation_2','taxation_3','service_period_1','service_period_2','service_period_3','due_date_1','due_date_2','due_date_3'];
}
