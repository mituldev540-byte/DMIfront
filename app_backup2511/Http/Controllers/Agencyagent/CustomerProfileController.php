<?php

namespace App\Http\Controllers\customer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\customer\customerprofile;
use App\admin\quote_admin;
use Auth;

class CustomerProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
        $this->middleware('auth:customer');
    }

    public function index()
    {
        return view('customer.customerprofile');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        /*$this->validate($request,[
            'company_name'=>'required',  
            'business_name'=>'required',
            'company_address1'=>'required',
            'company_city'=>'required',
            'company_state'=>'required', 
            'company_zip'=>'required',
            'company_telphone'=>'required', 
            'company_email'=>'required',                
        ]);*/

       
        $insurance =  quote_admin::find ($id);
        
        $insurance->insurance_type= $request->insurance_type;
        $insurance->fname= $request->fname;
        $insurance->mname= $request->mname;
        $insurance->lname= $request->lname;
        $insurance->client= $request->client;
        $insurance->cont_telephone_number1= $request->cont_telephone_number1;
        $insurance->cont_telephone_number2= $request->cont_telephone_number2;
        $insurance->cont_telephone_type1= $request->cont_telephone_type1;
        $insurance->cont_telephone_type2= $request->cont_telephone_type2;
        $insurance->cont_telephone_ext1= $request->cont_telephone_ext1;
        $insurance->cont_telephone_ext2= $request->cont_telephone_ext2;
        $insurance->cont_address= $request->cont_address;
        $insurance->cont_city= $request->cont_city;
        $insurance->cont_state= $request->cont_state;
        $insurance->cont_zip= $request->cont_zip;
        $insurance->email= $request->email;

        $insurance->residential = $request->residential;
        $insurance->bond_state = $request->bond_state;
        $insurance->type_of_bond = $request->type_of_bond;
        $insurance->amount = $request->amount;
        $insurance->effective_date = $request->effective_date;
        $insurance->obilgee = $request->obilgee;
        $insurance->obilgee_address = $request->obilgee_address;
        $insurance->obilgee_city = $request->obilgee_city;
        $insurance->obilgee_state = $request->obilgee_state;
        $insurance->obilgee_zip = $request->obilgee_zip;

        $bond_state = $request->bond_state;
        $type_of_bond= $request->type_of_bond;
        $obilgee_name= $request->obilgee_name;
        $commission_rate= $request->commission_rate;
        $random= $request->random;

        $insurance->username  = $request->username;
        $insurance->cpassword = $request->password;
        $insurance->password  = bcrypt($request->password);

        $insurance->update();
        return redirect('customer/profile')->with('success','Successfully Update Profile');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
