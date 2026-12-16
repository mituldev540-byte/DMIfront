<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Eloquent;
class Aggrement extends Model
{
    protected $table='aggreement';

        /**
         * The attributes that are mass assignable.
         *
         * @var array
         */
        protected $fillable = [
            'type','created_at','updated_at',
        ];
}
