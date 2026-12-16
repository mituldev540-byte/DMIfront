<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class taxfederal extends Model
{
    protected $fillable =['authority_name','short_name','type_of_tax','telephone','address','city','state','zip','website
','website_link_name','website_link','amendment_federal_formname'];
public function filing()
    {
        return $this->hasOne('App\admin\FilingFrequency.php');
    }
}
