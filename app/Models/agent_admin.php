<?php

namespace App\Models;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\AdminResetPasswordNotification;
use Illuminate\Database\Eloquent\Model;

// class agent_admin extends Authenticatable
class agent_admin extends Authenticatable
{
	
    use Notifiable;
    protected $guard = 'admin';
    protected $table ='agents';
    public $timestamps = true;
}
