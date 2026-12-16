<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class admin_shareholder extends Model
{
    protected $table ='admin_shareholder';
    protected $fillable = ['agent_fname1','agent_mname1','agent_mname1','agent_lname1','agent_position','admin_id','agent_per','effective_date'];
    public $timestamps = true;
}
