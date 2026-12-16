<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class BusinessType extends Model
{
    protected $table='business_type';
    public $timestamps = true;
        /**
         * The attributes that are mass assignable.
         *
         * @var array
         */
        protected $fillable = [
            'business_name','created_at','updated_at',
        ];
        public function getDateFormat()
        {
            return 'Y-m-d H:i:s.u';
        }
}
