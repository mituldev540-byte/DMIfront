<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FilingFrequency extends Model
{
    protected $table ='filingfrequencies';
    
    
    public function federal()
    {
        return $this->belongsTo('App\admin\taxfederal');
    }
}
