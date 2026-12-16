<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\insurance_admin;
use DB;

class AdminFrontInsuranceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
      $this->middleware('guest:customer');
    }

    public function index()
    {
        return view('/customerthank');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(route('customerthank.create'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'company_name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'zip' => 'required',
            'state' => 'required',
            'country' => 'required',
            'telephone1' => 'required',  
            'telephone_type1' => 'required',  
            'email' => 'required',
        ]);

        $insurance= new insurance_admin;       
        $insurance->company_name = $request->company_name;
        $insurance->address = $request->address;
        $insurance->city = $request->city;
        $insurance->state = $request->state;
        $insurance->zip = $request->zip;
        $insurance->country= $request->country;
        $insurance->telephone1= $request->telephone1;
        $insurance->telephone2= $request->telephone2;
        $insurance->ext1= $request->ext1;
        $insurance->ext2= $request->ext2;
        $insurance->telephone_type1= $request->telephone_type1;
        $insurance->telephone_type2= $request->telephone_type2;
        $insurance->email= $request->email;
        $insurance->website= $request->website;
        
        $insurance->fname= $request->fname;
        $insurance->mname= $request->mname;
        $insurance->lname= $request->lname;
        $insurance->cont_telephone_number1= $request->cont_telephone_number1;
        $insurance->cont_telephone_number2= $request->cont_telephone_number2;
        $insurance->cont_telephone_type1= $request->cont_telephone_type1;
        $insurance->cont_telephone_type2= $request->cont_telephone_type2;
        $insurance->cont_telephone_ext1= $request->cont_telephone_ext1;
        $insurance->cont_telephone_ext2= $request->cont_telephone_ext2;
        $insurance->cont_email= $request->cont_email;
        $insurance->cont_department= $request->cont_department;

        $bond_state = $request->bond_state;
        $type_of_bond= $request->type_of_bond;
        $obilgee_name= $request->obilgee_name;
        $commission_rate= $request->commission_rate;
        $random= $request->random;

        $insurance->save();
        return redirect('Ganesh-Admin/insurance')->with('success','Seccessfully Add Insurance Company');        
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
        //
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
