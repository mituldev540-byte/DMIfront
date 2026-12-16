<?php

namespace App\Models;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
//use App\Notifications\AdminResetPasswordNotification;

use Illuminate\Database\Eloquent\Model;

class quote_admin extends Authenticatable
{
	
	use Notifiable;
    protected $guard = 'customer';
    protected $table ='quote_admin';
    public $timestamps = true;

}
