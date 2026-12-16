<?php

namespace App\Models;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\AdminResetPasswordNotification;

use Illuminate\Database\Eloquent\Model;

class leadprospact extends Authenticatable
{
	
    use Notifiable;
   
    protected $table ='tbl_lead';
    public $timestamps = true;
}
