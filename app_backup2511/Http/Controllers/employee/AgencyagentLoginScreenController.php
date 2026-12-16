<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\agencyagent_screen;
use Illuminate\Support\Facades\DB;

class AgencyagentLoginScreenController extends Controller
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
        $employee=agencyagent_screen::get();
        return view('employee/agencyagent/agencyagent',compact('employee'));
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
         $employee=agencyagent_screen::first();
        return view('employee/agencyagent/edit',compact('employee'));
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
         $brokerscreen =  agencyagent_screen::find ($id);
            if ($request->hasFile('photo')) {
            $filname = $request->photo->getClientOriginalName();

            s3_upload(
                $request->photo,
                'internal/agencyagent/img',
                's3',
                $filname
            );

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
