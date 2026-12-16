<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferType extends Model
{
    protected $table='fsc_sharetrf';

        /**
         * The attributes that are mass assignable.
         *
         * @var array
         */
        protected $fillable = [
            'admin_id','transname','transtype','created_at','updated_at',
        ];
}
