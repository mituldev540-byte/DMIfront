<?php
namespace App\Http\Controllers\customerss;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\customer_registration;
use DB;
use Hash;
use Mail;
use Session;
class MemberRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     // print_r($description);die;
    //     $description  = DB::table('terms_agreement_master')->select('description')->where('panel_title','member')->get();
    //     return view('customers/memberregistration',compact(['description']));
    // }
    public function showRegistrationForm()
    {
        // echo 'dferf';die;
        $description  = DB::table('terms_agreement_master')->select('description')->where('panel_title','agent')->get();
        return view('customers/memberregistration',compact(['description']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        ///
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {   
        
        $customerid=DB::table('tbl_member_regisration')->where('usertype',$request->agent)->where('basic_country',$request->basic_country)->where('basic_state',$request->basic_state)->orderBy('id','desc')->first();

        if(!empty($customerid->cus_id))
        {
            if($request->agent=='Personal')
            {
                $cuscode=intval(substr($customerid->cus_id,9))+1;
    	        $cuscode1=str_pad($cuscode,4,'0',STR_PAD_LEFT);
                $cus_id='P'.'-'.$request->basic_country.'-'.$request->basic_state.'-'.$cuscode1;
            }
            else
            {
                $cuscode=intval(substr($customerid->cus_id,9))+1;
    	        $cuscode1=str_pad($cuscode,5,'0',STR_PAD_LEFT);
                $cus_id='B'.'-'.$request->basic_country.'-'.$request->basic_state.'-'.$cuscode1;
            }
        }
        else
        {
            if($request->agent=='Personal')
            {
                $cus_id='P'.'-'.$request->basic_country.'-'.$request->basic_state.'-'.'0001';
            }
            else
            {
                $cus_id='B'.'-'.$request->basic_country.'-'.$request->basic_state.'-'.'00001';
            }
        }
        if(isset($request->faxbli1) && $request->faxbli1=='on')
        {
            $faxbli1=1;
        }
        else
        {
            $faxbli1=0;
        }
        if(isset($request->emailbli1) && $request->emailbli1=='on')
        {
            $emailbli1=1;
        }
        else
        {
            $emailbli1=0;
        }
       
        // if($request->agent=='Personal')
        // {
            
        //     $cus_id='P'.'-'.$request->basic_country.'-'.$request->basic_state.'-'.'0001';
        // }
        // else
        // {
        //     $cus_id='B'.'-'.$request->basic_country.'-'.$request->basic_state.'-'.'00001';
        // }
        
        // if(isset($request->faxbli1) && $request->faxbli1=='on')
        // {
        //     $faxbli1=1;
        // }
        // else
        // {
        //     $faxbli1=0;
        // }
        // if(isset($request->emailbli1) && $request->emailbli1=='on')
        // {
        //     $emailbli1=1;
        // }
        // else
        // {
        //     $emailbli1=0;
        // }
        // echo '<prev>';print_r($_POST);die;
     $customer = new customer_registration;
    //  echo $cus_id;exit;
      $customer->cus_id = $cus_id;
    // $customer->cus_id = $request->cus_id;
       $customer->usertype = $request->agent;
    //   $customer->businesstype = $request->businesstype;
    
      $customer->company_name = $request->company_name;
      $customer->business_name = $request->business_name;
      $customer->basic_address1 = $request->basic_address1;
      $customer->basic_address2 = $request->basic_address2;
      $customer->business_address = $request->business_address;
      $customer->business_address1 = $request->business_address1;
      $customer->position = $request->position; 
      $customer->fname = $request->fname;  
      $customer->mname = $request->mname;      
      $customer->lname = $request->lname;
   
      $customer->basic_country = $request->basic_country;
      $customer->basic_state = $request->basic_state;      
      $customer->basic_city = $request->basic_city; 
      $customer->basic_telephone1 = $request->basic_telephone1;      
      $customer->basic_telephone_type1 = $request->basic_telephone_type1;
      $customer->basic_ext1 = $request->basic_ext1;
      
    //   $customer->website = $request->website;
      $customer->adminstatus= '0';
      $customer->basic_zip= $request->basic_zip;
         
   
      $customer->basic_telephone2= $request->basic_telephone2;        
      $customer->basic_telephone_type2 = $request->basic_telephone_type2;      
      $customer->basic_ext2 = $request->basic_ext2; 
      $customer->basic_email = $request->basic_email;
      $customer->basic_fax = $request->basic_fax;
      $customer->que1 = $request->que1;
      $customer->ans1 = $request->ans1;
      $customer->que2 = $request->que2;
      $customer->ans2 = $request->ans2;
      $customer->ans3 = $request->ans3;
      $customer->que3 = $request->que3;
      $customer->username  = $request->username;
      $customer->newpassword = $request->password;
      $customer->password  = bcrypt($request->password);
      $password = $request->password;
      $customer->enddate = $request->enddate;
      $customer->resetdate = $request->resetdate;
      $customer->resetdays= $request->resetdays;
      $customer->startdate = $request->startdate;
      $cc='vimbot1@gmail.com';
    // print_r($request->agent);die;
      if($request->agent == 'Personal')
      {
    //   echo 'sdsf';die;
          $subject = 'Do My Insurance Personal Registration';
          $subject1 = 'Do My Insurance';
          $type ="Personal";
        //   print_r($type);die;
          
      }
      else
      {
        // echo 'sdsf';die;
          $subject = 'Do My Insurance Business Registration';
          $subject1 = 'Do My Insurance';
          $type ="Business";
     
      }
      $email = $request->basic_email;
 
      
      $data = array('basic_email' => $email ,'subject' => $subject, 'subject1' => $subject1,  'from' =>'vijay@domyinsurance.com', 'password' =>$password,'usertype'=>$cc,'type' => $type);       
    //   echo "<pre>";print_r($data);exit;
      Mail::send( 'customers/member_registration', $data, function( $message ) use ($data)
      {
          $message->to( $data['basic_email'] )->from( $data['from'], $data['subject1'], $data['password'], $data['usertype'] )->subject( $data['subject'] );
      });
      $customer->save();
    //   $id=$customer->id;
        return redirect('customers/memberregistration')->with('success','Seccessfully add Member');
    }
    public function emailValidation(Request $request)
    {
    
        $basic_email= customer_registration::where('basic_email',$request->basic_email)->get()->first();
        if(empty($request->id)){
            return response()->json($basic_email);  
        }
        else{
            if($request->id == $basic_email->id){
                $basic_email = 'email valid for these id';
                return response()->json($basic_email);  
            }
            else{
                return response()->json($basic_email);  
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function show($id)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function edit($id)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request, $id)
    // {
    //     //
    // }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function destroy($id)
    // {
    //     //
    // }

   

    function getCurlData($url)
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_TIMEOUT, 10);
        curl_setopt($curl, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.2.16) Gecko/20110319 Firefox/3.6.16");
        $curlData = curl_exec($curl);
        curl_close($curl);
        return $curlData;
    }

    public function submitInquiryForm(Request $request)
    {
        $recaptcha=$_POST['g-recaptcha-response'];
        if(!empty($recaptcha)){
            $google_url="https://www.google.com/recaptcha/api/siteverify";
            $secret='6Lc8_EQUAAAAAEoSU-PvSUSKjifrOCtT-HRCpSoe';
            $ip=$_SERVER['REMOTE_ADDR'];
            $url=$google_url."?secret=".$secret."&response=".$recaptcha."&remoteip=".$ip;
            $res=$this->getCurlData($url);
            $res= json_decode($res, true);
            $member_name=$request->member_name;
            // $agency_name=$request->agency_name;
            $email=$request->email;
            $telephone=$request->telephone;
            $website=$request->website;
            $inquiry=$request->inquiry;

            // check banned email extention -- START
            $banned_emails = DB::table('tbl_banned_email')->get();
            $banned_email_ext = array();
            foreach ($banned_emails as $email_ext) {
                $banned_email_ext[] = $email_ext->extention;
            }

            $parts = explode('@', $request->email);
            $domain = $parts[1]; 
            $extension = substr($domain, strrpos($domain, '.') + 1);
            if(in_array($extension, $banned_email_ext)){
                return redirect()->back()->with('error','Sorry! This email is banned.');
            }
            // check banned email extention -- END
            if(!in_array($extension, $banned_email_ext))
            {
                $user = DB::table('banned_emails')->where('email', $request->email)->count();
                //echo $user;die;
                if($user==0)
                {
                    $returnValue = DB::table('tbl_member_inquiry')
                        ->insertGetId([ 
                        'member_name' => $member_name,
                        // 'agency_name' => $agency_name,
                        'email' => $email,
                        'telephone' =>$telephone,
                        'website' =>$website,
                        'inquiry' =>$inquiry,
                        ]);
                        
                    return redirect()->back()->with('success','Member Inquiry Submitted.');
                }
                else
                {  
                    return redirect()->back()->with('error','Sorry! This email is banned.');
                }
            }
        }
        else
        {
            return redirect()->back()->withInput()->with('error','Error! Google Recaptcha verification is required.');
        }
    }
    public function member_getthecode(Request $request)
    {  
        $seed = str_split('abcdefghijklmnopqrstuvwxyz'
           .'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
                     .'0123456789!@#$%^&*()'); 
        shuffle($seed); 
        $rand = '';
        foreach (array_rand($seed, 8) as $k) $rand .= $seed[$k];
        
        $email=$request->email;

        // check banned email extention -- START
        $banned_emails = DB::table('tbl_banned_email')->get();
        $banned_email_ext = array();
        foreach ($banned_emails as $email_ext) {
            $banned_email_ext[] = $email_ext->extention;
        }

        $parts = explode('@', $request->email);
        $domain = $parts[1]; 
        $extension = substr($domain, strrpos($domain, '.') + 1);
        if(in_array($extension, $banned_email_ext)){
            $response = 'Reload';
            $message = 'Sorry! Your email is banned!'; // Replace this with your desired message
            $request->session()->flash('error', $message);
            return response()->json($response);
        }
        // check banned email extention -- END

        $user = DB::table('banned_emails')->where('email', $request->email)->count();

        if($user==0)
        {
            $total_inquiry = DB::table('tbl_member_inquiry')->where('email', $request->email)->count();
            if($total_inquiry>=3)
            {
                $response = 'Reload';
                $message = 'Sorry! Maximum Inquiry Reached!'; // Replace this with your desired message
                $request->session()->flash('error', $message);
                return response()->json($response);
            }
            else
            {
                $to = $email;
                $data = array('email' => $to, 'firstName' => $request->member_name, 'from' =>'vijay@domyinsurance.com', 'code' =>$rand,'type'=>'vimbot1@gmail.com');       
                Mail::send( 'front-section/email/member_inquiry', $data, function( $message ) use ($data)
                {
                    $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance Member Inquiry Get Code', $data['code'], $data['type'] )->subject( 'Do My Insurance Member Inquiry Code.' );
                });
                return response()->json($rand);
            }
        }
        else
        {
            $response = 'Reload';
            $message = 'Sorry! Your email is banned!'; // Replace this with your desired message
            $request->session()->flash('error', $message);
            return response()->json($response);
        }
        
        
    }
}
