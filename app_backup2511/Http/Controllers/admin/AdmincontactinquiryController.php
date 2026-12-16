<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\quote_admin;
use App\Models\product_bond;
use App\Models\StoreContact;
use Illuminate\Support\Facades\DB;
use App\Models\admin_whoweare;
use Illuminate\Support\Facades\Input;
use App\Models\customer;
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
        return view('Mohan-BA-Admin/contact/contact',compact('contact_inquiry'));
    }
     public function inquirydestroy($id)
    {

        $insContact = DB::table('contact_inquiry')->where('id',$id)->first();
        DB::table('contact_inquiry')->where('id',$id)->delete();
        return redirect(route('contact.index'))->with('success','Inquiry Deleted Successfully ');


    }

    public function edit($id,Request $request)

    {

        $newclient = StoreContact::where('id',$id)->update(['status' => 2]);

        $city= StoreContact::where('id',$id)->first();    

        return View('Mohan-BA-Admin/contact/edit',compact(['city','newclient']));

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
        return redirect(route('contact.index'))->with('error','Your Record has been banned');
       }
       else
       {
        $usersdel = DB::table('banned_emails')->where('email', '=', $email1)->delete();
        return redirect(route('contact.index'))->with('success','Your Record has been unbanned');
       }

    }

    public function destroy($id)

    {

        StoreContact::where('id',$id)->delete();

        return redirect(route('contact.index'))->with('error','Your Record Deleted Successfully');

    }

}
