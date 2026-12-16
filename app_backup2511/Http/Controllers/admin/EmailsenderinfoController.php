<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\admin\Branch;
use App\admin\Prospect;
use App\admin\ProspectSub;
use App\admin\Proposal_client_details;
use App\admin\Service;
use App\admin\Position;
use App\admin\Business;
use App\admin\Category;
//use DB;
use Illuminate\Support\Facades\DB;
use Mail;
use Session;

date_default_timezone_set("America/New_York");

class EmailsenderinfoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $getProposal = DB::table('emailsenderinfo')->get();
        return view('Mohan-BA-Admin/emailsenderinfo/index', compact('getProposal'));
    }

    public function create(Request $request)
    {

        return view('Mohan-BA-Admin/emailsenderinfo/create');    

    }


     public function store(Request $request)
     {
        DB::table('emailsenderinfo')->insert([
            'sendermail' => $request->input('sendermail'),
            'receiveremail' => $request->input('receiveremail'),
            'subject' => $request->input('subject')
        ]);

        return redirect()->route('emailsenderinfo.index')->with('success','Successfully Added Email Sender Info');
     }

     

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $emailsenderinfo = DB::table('emailsenderinfo')->where('id',$id)->first(); 
        //$notes = DB::table('schedulesetup_notes')->where('she_setup_id','=',$id)->get();
        return View('Mohan-BA-Admin.emailsenderinfo.edit',compact(['emailsenderinfo']));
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
        $sendermail= $request->sendermail;
        $receiveremail= $request->receiveremail;
        $subject= $request->subject;
        
         $returnValue = DB::table('emailsenderinfo')->where('id', '=', $id)
         ->update([ 
               'sendermail' =>$sendermail,
               'receiveremail' =>$receiveremail,
               'subject' =>$subject,
         ]);
        
        return redirect()->route('emailsenderinfo.index')->with('success','Successfully update Email Sender Info');               
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('emailsenderinfo')->where('id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Email Sender Info'); 
    }
}
