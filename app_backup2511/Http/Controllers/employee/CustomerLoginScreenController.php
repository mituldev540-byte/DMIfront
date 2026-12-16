<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\customer_screen;
use App\User;
use Illuminate\Support\Facades\DB;

class CustomerLoginScreenController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
      $this->middleware('auth:employee');
    }

    public function index()
    {
        $employee = customer_screen::All();
        return view('employee/customer-screen/employee',compact('employee'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('employee/customer-screen/create');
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
            'details'=>'required',
            'photo'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',   
        ]);

        $filname = null;
        if($request->hasFile('photo'))
        {
         $s3Path = s3_upload($request->file('photo'), 'internal/employeescreen');
         $filname = basename($s3Path);
        }        

        $employee = new customer_screen;
        $employee->details = $request->details;      
        $employee->photo = $filname;

        $employee->save();
        return redirect(route('employee-empsetup.index'))->with('success', 'Employee Login Image Successfully Add');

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
        
        $employee = customer_screen::where('id',$id)->first(); 
        return View('employee.customer-screen.edit',compact('employee'));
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
        ]);
        if($request->hasFile('photo'))
        {
         $s3Path = s3_upload($request->file('photo'), 'public_main/customerscreen');
         $filname = basename($s3Path);
        }  
        else
        {
            $filname = $request->slider_image1;   
        }      

        $employee  = customer_screen::find($id);
        $employee->details = $request->details;      
        $employee->photo = $filname;

        $employee->update();
        return redirect(route('customer-empsetup.index'))->with('success', 'Employee Login Image Successfully Update');
       
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        employee_screen::where('id',$id)->delete();
        return redirect(route('customer-empsetup.index'));
    }
}
