<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    protected $table ='bankmaster';
    protected $fillable =['bankname','bankaddress','routingnumber','contactnumber','bankwebsite'];
}
