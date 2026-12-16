<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermsAgreement extends Model
{
    protected $table ='terms_agreement_master';
    protected $fillable =['title','description','location','panel_title'];
}
