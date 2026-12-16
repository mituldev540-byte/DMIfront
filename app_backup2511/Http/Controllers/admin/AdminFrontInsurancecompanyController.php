<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\quote_admin;
use App\admin\product_bond;
use DB;
use App\admin\admin_whoweare;
use Illuminate\Support\Facades\Input;
use App\admin\customer;
use App\admin\Product;
class AdminFrontInsurancecompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('/Insurancecompany');
    }
    public function helthservice()
    {
        return view('/helthservice');
    }
}
