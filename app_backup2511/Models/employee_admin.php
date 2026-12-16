<?php

namespace App\Models;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
//use App\Notifications\AdminResetPasswordNotification;

use Illuminate\Database\Eloquent\Model;

class employee_admin extends Authenticatable
{
    use Notifiable;
    protected $guard = 'employee';
    protected $table ='employees';
    public $timestamps = true;
}

