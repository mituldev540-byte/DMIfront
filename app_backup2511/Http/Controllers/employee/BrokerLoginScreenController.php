<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\broker_screen;
use Illuminate\Support\Facades\DB;

class BrokerLoginScreenController extends Controller
{

    public function __construct()
    {
      $this->middleware('auth:employee');
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $employee=broker_screen::get();
        return view('employee/broker/broker',compact('employee'));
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
         $employee=broker_screen::first();
        return view('employee/broker/edit',compact('employee'));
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

        $this->validate($request,[
            'details'=>'required',  
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',             
        ]);
         $brokerscreen =  broker_screen::find ($id);
            if($request->hasFile('photo'))
            {
             $s3Path = s3_upload($request->file('photo'), 'public_main/brokerlogin/img');
             $filname = basename($s3Path);
              $brokerscreen->photo = $filname;
            }  
            

           
            $brokerscreen->details = $request->input('details');
           


            $brokerscreen->update();
      
        

        
        return redirect('employee/empsetup')->with('success','Successfully Update Admin Login Screen Details');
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
