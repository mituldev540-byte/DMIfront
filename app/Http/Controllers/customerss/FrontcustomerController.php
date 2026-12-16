<?php
namespace App\Http\Controllers\customerss;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Models\customer;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Hash;
use App\Models\Position;
use App\Models\Branch;
use App\Helpers\S3Helper;
class FrontcustomerController extends Controller
{
    
    public function showCustomerLoginForm()
    {
       return view('/customers/customerlogin');
    }
    
    public function showCustomerRegisterForm()
    {
        $position = Position::All(); 
        $branch = Branch::All(); 
        $description  = DB::table('terms_agreement_master')->select('description')->where('panel_title','member')->first();
       return view('/customers/customerregister',compact(['position','branch','description']));
    }
    
    public function customerdetail(Request $request)
    {
        //print_r($_REQUEST);die;
        $customerid=DB::table('customers')->where('businesstype',$request->businesstype)->orderBy('id','desc')->first();
        if(!empty($customerid->filename))
        {
            if($request->businesstype=='Personal')
            {
                $cuscode=intval(substr($customerid->filename,9))+1;
    	        $cuscode1=str_pad($cuscode,4,'0',STR_PAD_LEFT);
                $cus_id='P'.'-'.$request->country.'-'.$request->state.'-'.$cuscode1;
            }
            else
            {
                $cuscode=intval(substr($customerid->filename,9))+1;
    	        $cuscode1=str_pad($cuscode,5,'0',STR_PAD_LEFT);
                $cus_id='B'.'-'.$request->country.'-'.$request->state.'-'.$cuscode1;
            }
        }
        else
        {
            if($request->businesstype=='Personal')
            {
                $cus_id='P'.'-'.$request->country.'-'.$request->state.'-'.'0001';
            }
            else
            {
                $cus_id='B'.'-'.$request->country.'-'.$request->state.'-'.'00001';
            }
        }
        
      $customer = new customer;
      $customer->filename = $cus_id;
       $customer->position = $request->position;
      $customer->businesstype = $request->businesstype;
      $customer->company_name = $request->company_name;
      $customer->business_name = $request->business_name;
      $customer->address = $request->address;
      $customer->address1 = $request->address1;
      $customer->contact_address1 = $request->contact_address1;
      $customer->contact_address2 = $request->contact_address2;
      //$customer->nametype = $request->nametype;
      $customer->typename = $request->typename;
      $customer->fname = $request->fname;  
      $customer->mname = $request->mname;      
      $customer->lname = $request->lname;
      $customer->address= $request->address;
      $customer->country = $request->country;
      $customer->state = $request->state;      
      $customer->city = $request->city; 
      $customer->bustelephone1 = $request->bustelephone1;      
      $customer->bustelephone1type = $request->bustelephone1type;
      $customer->bustelephone1type = $request->bustelephone1type;
      $customer->bustelephone1ext = $request->bustelephone1ext;
      $customer->website = $request->website;
      
      $customer->zip= $request->zip;
      $customer->telephone1 = $request->telephone1;
      $customer->telephone1type = $request->telephone1type;      
      $customer->telephone1ext = $request->telephone1ext;
      $customer->telephone2= $request->telephone2;        
      $customer->telephone2type = $request->telephone2type;      
      $customer->telephone2ext = $request->telephone2ext; 
      $customer->email = $request->email;
      
      
      $customer->save();
      $id=$customer->id;
      
        if(!empty($id))
        {   
            $cus_id;
            $status=1;
            $password =  mt_rand();
            $password1 =  bcrypt($password);
            
            $resetdays = $request->resetdays;
            $resetdate =$request->resetdate;
            $startdate = date('d-m-Y');
            DB::table('customers')->where('id', $id)->update(['status'=>$status,'password'=>$password1,'newpassword'=>$password,'resetdays'=>$resetdays,'resetdate'=>$resetdate,'startdate'=>$startdate]);
            //DB::table('customers')->where('id', $id)->update(['status'=>$status,'password'=>$password1,'newpassword'=>$password]);
            $fname=$request->fname.' '.$request->mname.' '.$request->lname;  
            $email=$request->email;
            $address=$request->address;
            $to = $request->email;
            $subject = "Member Registration";
            // $message="<html lang='en-US'><head></head><body><img src='https://domyinsurance.com/live/public/frontcss/images/logo.png' alt=''><h2></h2><div><p></p><p>Name: $fullname </p><p>Email Address: $email </p><p>Password: $password </p><p>Address: $address </p><p>Verify Link: <a href='https://domyinsurance.com/live/customers/customerverify?id=$customerid'  style='color:#fff;background-color:#103b68;border: 1px solid #06223f;'>Click Here</a></p></div></body></html>";
            //$message="<html lang='en-US'><head></head><body><img src='https://domyinsurance.com/live/public/frontcss/images/logo.png' alt=''><h2></h2><div><p></p><p>Name: $fullname </p><p>Email Address: $email </p><p>Password: $password </p><p>Address: $address </p></div></body></html>";
            $logo = S3Helper::s3_public_url('admincss/img/logo.png');
            $message = "<html class='no-js' lang='en-US'><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><meta name='viewport' content='width=device-width, initial-scale=1.0' /><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><style> body { margin: 0px;padding: 0px;font-family: Arial, Helvetica, sans-serif;} </style></head><body><table style='width:800px; margin-top: 30px; border:1px solid #ccc; font-family: Arial, Helvetica, sans-serif;'align='center'><tr><td style='text-align: center; padding:20px;'><img src='$logo' /></td></tr><tr><td style='background:#29abe2; color:#ffffff; padding:5px; text-align: center; font-size:20px; font-weight: bold;'> DMI Member </td></tr><tr><td style='text-align: left; width:100%;'><table style='font-size:14px; text-align:left;width:100%;' cellpadding='5'><tr><td style='width:40%; padding:7px 10px;'>Member ID</td><td style='width: 10px; text-align: left;'>:</td><td>$cus_id</td></tr><tr><td style='width:40%; padding:7px 10px;'>Member Name</td><td style='width: 10px; text-align: left;'>:</td><td>$fname</td></tr><tr><td style='width:40%; padding:7px 10px;'>Member Email</td><td style='width: 10px; text-align: left;'>:</td><td>$email</td></tr><tr><td style='wwidth:40%; padding:7px 10px;'>Password</td><td style='width: 10px; text-align: left;'>:</td><td>$password</td></tr><tr><td style='width:40%; padding:7px 10px;;'>Link</td><td style='width: 10px; text-align: left;'>:</td><td><a href='https://domyinsurance.com/customer/login'> Click Here </a></td></tr></table></td></tr><tr><td style='background:#025f86; color:#fff; font-size:12px; text-align:center; padding:10px 0px;'>&copy; 2018 Do My Insurance. All Rights Reserved.</td></table></body></html>";
            $headers= 'MIME-Version: 1.0' . "\r\n";
            $headers.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
            $headers.= 'From: <vimbot1@gmail.com>' . "\r\n";
            $headers.= 'Cc: vimbot1@gmail.com' . "\r\n";
            mail($to,$subject,$message,$headers);               
        }
        
      
        return redirect()->back()->with('success','Member Registered Successfully');
    }
}
