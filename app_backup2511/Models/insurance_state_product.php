<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Model;



class insurance_state_product extends Model

{

    protected $table ='insurance_state_product';

    protected $fillable = ['insurance_id','state_code','product_id','productinsurancecompany','billing','commission_rate','product_insurance_company_commisionbasic'];

    public $timestamps = true;

}

