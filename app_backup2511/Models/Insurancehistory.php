<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Insurancehistory extends Model
{
protected $table = 'insurance_history';
protected $fillable=['name','insurancecompany_id','created_at','updated_at'];
}
