<?php

namespace App\Models;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\AdminResetPasswordNotification;

use Illuminate\Database\Eloquent\Model;

class agent_registration extends Authenticatable
{
	
    use Notifiable;
    protected $guard = 'guest';
    protected $table ='tbl_agents_registration';
    public $timestamps = true;
}
