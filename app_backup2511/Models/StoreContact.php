<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StoreContact extends Model
{
    protected $table = 'contact_inquiry';
    
    protected $fillable = ['fullname','email','telephone','subject','status','verify','verifycheck','address'];
}
