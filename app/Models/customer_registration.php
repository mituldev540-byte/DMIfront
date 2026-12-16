<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
//use App\Notifications\AdminResetPasswordNotification;

use Illuminate\Database\Eloquent\Model;
class customer_registration extends Authenticatable
{
    use Notifiable;
    protected $guard = 'customer';
    protected $table ='tbl_member_regisration';
    public $timestamps = true;
}
