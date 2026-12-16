<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Authenticatable
{
    protected $table ='holidays';
}

