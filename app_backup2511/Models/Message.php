<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable =['admin_id','message_to','employee_id','subject','message','priority','status','in_out','created_at','date','day','time'];
}
