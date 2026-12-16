<?php

namespace App\Models;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\AdminResetPasswordNotification;

use Illuminate\Database\Eloquent\Model;

class agencyagent_agent extends Authenticatable
{
	
    use Notifiable;
    protected $guard = 'agencyagent';
    protected $table ='Agencyagent';
    public $timestamps = true;
}
