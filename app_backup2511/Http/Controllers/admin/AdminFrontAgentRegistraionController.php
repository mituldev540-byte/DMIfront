<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\agent_admin;
use Illuminate\Support\Facades\Input;
use DB;
class AdminFrontAgentRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $description  = DB::table('terms_agreement_master')->select('description')->where('panel_title','agent')->get();
        return view('/broker-agent/registration');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // return view(route('agentthank.create'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //echo "<pre>";print_r($_POST);die;
        /*$this->validate($request,[
            'company_name' => 'company_name',
            'agency_name' => 'agency_name',

            'fname' => 'required',
            'mname' => 'required',
            'lname' => 'required',
            'address1' => 'required',
            'city' => 'required',
            'zip' => 'required',
            'state' => 'required',
            'country' => 'required',
            'telephone1' => 'required',  
            'telephone_type1' => 'required',  
            'email' => 'required|unique:agents',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                
        ]); */

        $agent= new agent_admin;     
        // echo $agent;die;  
        $agent->agent_id = $request->agent_id;
        $agent->usertype = $request->agent;
        $agent->company_name = $request->company_name;
        $agent->agency_name = $request->agency_name;
        $agent->basic_address1 = $request->basic_address1;
        $agent->basic_address2 = $request->basic_address2;
        $agent->basic_country = $request->basic_country;
        $agent->basic_city = $request->basic_city;
        $agent->basic_state = $request->basic_state;
        $agent->basic_zip = $request->basic_zip;
        $agent->basic_telephone1 = $request->basic_telephone1;
        $agent->basic_telephone2 = $request->basic_telephone2;
        $agent->basic_ext1 = $request->basic_ext1;
        $agent->basic_ext2 = $request->basic_ext2;
        $agent->basic_telephone_type1 = $request->basic_telephone_type1;
        $agent->basic_telephone_type2 = $request->basic_telephone_type2;
        $agent->basic_email = $request->basic_email;
        $agent->basic_fax = $request->basic_fax;
        $agent->fname= $request->fname;
        $agent->mname= $request->mname;
        $agent->lname= $request->lname;
        $agent->address1= $request->address1;
        $agent->address2= $request->address2;
        $agent->city= $request->city;
        $agent->state= $request->state;
        $agent->zip= $request->zip;
        $agent->country= $request->country;
        $agent->telephone1= $request->telephone1;
        $agent->telephone2= $request->telephone2;
        $agent->ext1= $request->ext1;
        $agent->ext2= $request->ext2;
        $agent->telephone_type1= $request->telephone_type1;
        $agent->telephone_type2= $request->telephone_type2;
        $agent->email= $request->email;
        $agent->status= $request->status;

        $agent->username  = $request->username;
        $agent->newpassword = $request->password;
        $agent->password  = bcrypt($request->password);
        $agent->que1  = $request->que1;
        $agent->ans1 = $request->ans1;
        $agent->que2  = $request->que2;
        $agent->ans2 = $request->ans2;
        $agent->que3  = $request->que3;
        $agent->ans3 = $request->ans3;
        $agent->term = $request->term;
        $agent->save();
        return redirect('agentthank')->with('success','Successfully Added Agent / Agency');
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
