<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\quote_admin;
use App\admin\product_bond;
use App\admin\StoreContact;
use DB;
use App\admin\admin_whoweare;
use Illuminate\Support\Facades\Input;
use App\admin\customer;
class AdmincontactinquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $contact_inquiry = DB::table('contact_inquiry')->where('verify','1')->get();

        return view('employee/contact/complaint',compact('contact_inquiry'));
    }

    public function edit($id,Request $request)

    {

        $newclient = StoreContact::where('id',$id)->update(['status' => 2]);

        $city= StoreContact::where('id',$id)->first();    

        return View('employee/contact/edit',compact(['city','newclient']));

    }
    
      public function bannedcontact($id,$ban,$email)
    {
       $id1=$id;
       $ban1=$ban;
       $email1=$email;
       //echo $ban1;die;
       if($ban1=='ban')
       {
        $returnValue = DB::table('banned_emails')
        ->insertGetId([ 
         'email' =>$email1,
         'is_banned' =>1,                      
     ]);
        return redirect(route('empcontact.index'))->with('error','Your Record has been banned');
       }
       else
       {
        $usersdel = DB::table('banned_emails')->where('email', '=', $email1)->delete();
        return redirect(route('empcontact.index'))->with('success','Your Record has been unbanned');
       }

    }

    public function destroy($id)

    {

        StoreContact::where('id',$id)->delete();

        return redirect(route('empcontact.index'))->with('error','Your Record Deleted Successfully');

    }

}
