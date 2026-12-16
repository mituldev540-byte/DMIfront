<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\customer;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class AdminCustomernewmemberController extends Controller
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
    // public function index()
    // { 
    //     $inquiries = DB::table('tbl_member_inquiry')->get();
    //     return view('Mohan-BA-Admin/customernewmember/index',compact(['inquiries']));
    // }
    public function index()

    { 

        // echo 'dsawefc';die;

        $inquiries = DB::table('customers')->where('new_member','1')->get();

        // print_r($inquiries);die;

        return view('employee/customernewmember/index',compact(['inquiries']));

    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('/employee/customerinquiry/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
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
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('tbl_member_inquiry')->where('id',$id)->delete();
        return redirect(route('employeecustomernewmember.index'))->with('error','Successfully Deleted Inquiry!');
    }
}
