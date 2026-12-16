<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Database\Eloquent\Factories\HasFactory;

class Taxfederal_statetax extends Model
{
   public $table = "state_authorities";
   //use HasFactory;
  protected $fillable =['fadral_id','authority_name','short_name','type_of_tax','telephone','address','city','state','zip','website
','website_link_name','website_link','extension_due_date','due_date','statename','typeofform1','id','extensionformname','amendment_state_formname'];
   public function filing()
   {
    return $this->hasOne('App\admin\FilingFrequency.php');
}
}
