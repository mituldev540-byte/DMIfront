<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class hiring extends Model
{
    protected $fillable = ['postdate','position_name','country','state','city','jobtype','description','link'];
}
