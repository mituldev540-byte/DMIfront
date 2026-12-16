<?php



namespace App\Http\Controllers\brokeragent;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\admin\customer;

use Auth;

use DB;

use Mail;

class AdminCustomerController extends Controller

{

     public function __construct()

    {

     $this->middleware('auth:agent');

    }

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index()

    { 



        //$customers = customer::All();
        $customers = customer::where('businesstype', 'Personal')->get();
        $customersactive = customer::where('businesstype', 'Business')->get();
        $customersactiveall = customer::get();
        $customersactiveactive = customer::where('status', '1')->get();
        $customersactiveinactive = customer::where('status', '0')->get();
         $relatedNames = DB::table('relatednames')->get();
           $notesRelateddata = DB::table('notesrelateds')->get();
        return view('broker-agent/customer/index',compact('customers','customersactive','customersactiveall','customersactiveactive','customersactiveinactive','relatedNames','notesRelateddata'));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {
           $relatedNames = DB::table('relatednames')->get();
           $notesRelateddata = DB::table('notesrelateds')->get();
        return view('/broker-agent/customer/create',compact('relatedNames','notesRelateddata'));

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

        

           $this->validate($request,[

        'fname' =>'required',

        'lname' =>'required',

        'address' =>'required',

        'city' =>'required',

        'state' =>'required',

        'zip' =>'required',

        'telephone1' =>'required',

        'email' =>'required',

    ]);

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

//        echo $cus_id;die;

        $customer = new customer;

        $customer->filename = $cus_id;

        $customer->position = $request->position;

        $customer->businesstype = $request->businesstype;

        $customer->nametype = $request->nametype;

        $customer->company_name = $request->company_name;

        $customer->business_name = $request->business_name;

        $customer->fname = $request->fname; 
        
        $customer->productname = $request->productname;

        $customer->mname = $request->mname;      

        $customer->lname = $request->lname;

        $customer->address= $request->address;

        $customer->address1= $request->address1;

        $customer->country = $request->country;

        $customer->state = $request->state;      

        $customer->city = $request->city; 

        $customer->zip= $request->zip;

        $customer->telephone1 = $request->telephone1;

        $customer->telephone1type = $request->telephone1type;      

        $customer->telephone1ext = $request->telephone1ext;

        $customer->telephone2= $request->telephone2;        

        $customer->telephone2type = $request->telephone2type;      

        $customer->telephone2ext = $request->telephone2ext; 

        $customer->fax = $request->fax;

        $customer->email = $request->email;

        

            

        $password =  $this->generateStrongPassword();

        $password1 =  bcrypt($password);

        $customer->password = $password1;

        $customer->newpassword = $password;

        $cc='vijay@domyinsurance.com';

        

        $data = array('email' => $request->email, 'firstName' => $request->fname, 'from' =>'leena@meghtechnologies.com', 'password' =>$password,'type'=>$cc);       

        Mail::send( 'Mohan-BA-Admin/email/member_register', $data, function( $message ) use ($data)

        {

            $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance Member Registration', $data['password'], $data['type'] )->subject( 'Do My Insurance Member Username and Password.' );

        });

        $customer->save();

        return redirect('broker-agent/customeragent')->with('success','Successfully add Customer');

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



    function generateStrongPassword($length = 9, $add_dashes = false, $available_sets = 'luds')

    {

        $sets = array();

        if(strpos($available_sets, 'l') !== false)

            $sets[] = 'abcdefghjkmnpqrstuvwxyz';

        if(strpos($available_sets, 'u') !== false)

            $sets[] = 'ABCDEFGHJKMNPQRSTUVWXYZ';

        if(strpos($available_sets, 'd') !== false)

            $sets[] = '23456789';

        if(strpos($available_sets, 's') !== false)

            $sets[] = '!@#$%&*?';



        $all = '';

        $password = '';

        foreach($sets as $set)

        {

            $password .= $set[array_rand(str_split($set))];

            $all .= $set;

        }



        $all = str_split($all);

        for($i = 0; $i < $length - count($sets); $i++)

            $password .= $all[array_rand($all)];



        $password = str_shuffle($password);



        if(!$add_dashes)

            return $password;



        $dash_len = floor(sqrt($length));

        $dash_str = '';

        while(strlen($password) > $dash_len)

        {

            $dash_str .= substr($password, 0, $dash_len) . '-';

            $password = substr($password, $dash_len);

        }

        $dash_str .= $password;

        return $dash_str;

    }



    /**

     * Show the form for editing the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function edit($id)

    {

        $customer = customer::where('id',$id)->first();

        $conversations = DB::table('conversation_sheet')->where('type_user','Member')->orderBy('created_at','desc')->get(); 

        $taskall = DB::table('tasks')->orderBy('created_at','desc')->get(); 

        $empfsc= DB::table('employees')->where('fname','!=','')->get();

        $relatedNames = DB::table('relatednames')->get();

        $relatedNames1 = DB::table('relatednames')->get();

        $notesRelated = DB::table('notesrelateds')->get();

        $notesRelated1 = DB::table('notesrelateds')->get();

        $insuranceCompany = DB::table('insurancecompany')->get();

        $listemployeeuser = DB::table('employees')->where('fname','!=','')->where('lname','!=','')->orderBy('fname', 'ASC')->get();

        $insurancecompany1 = DB::table('insurancecompany')->where('type','=','Insurance Company')->count();

        $insurancecompany = DB::table('insurancecompany')->where('type','=','Broker')->count();

        $customers = DB::table('customers')->get();

        $agentBroker = DB::table('agents')->get();

        $customers_detail = DB::table('customers_detail')->where('customerid',$id)->get();

        $producttypeInsurance = DB::table('producttypeInsurance')->where('memberid',$id)->get();

        $notes = DB::table('notes_sheet')->where('notetype_user','Member')->orderBy('created_at','desc')->get(); 

        $customer_notes = DB::table('customers_notes')->where('customerid',$id)->get();

        //$relatedNames = DB::table('relatednames')->get();
           $notesRelateddata = DB::table('notesrelateds')->get();

        return view('broker-agent/customer/edit',compact(['customer','conversations','notes','taskall','empfsc','relatedNames','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','customers_detail','customer_notes','producttypeInsurance','notesRelateddata']));

    }

     public function addCustomers(Request $request)

    {

        // echo "<pre>";print_r($_POST);die;

        //$requestData = $request->all();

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

     $returnValue = DB::table('customers_detail')

        ->insert([

            'customerid' => $request->customerid,

            'nametype' => $request->nametype,

            'first_name' => $request->firstname,

          'middle_name' => $request->middlename,

          'last_name' => $request->lastname,

          'con_address1' => $request->con_address1,

          'con_address2' => $request->con_address2,

          'city_1' => $request->city_1,

          'state_1' => $request->state_1,

          'zip_1' => $request->zip_1,

          'telephone_1' => $request->mobile_1,

          'telephonetype_1' => $request->mobiletype_1,

          'telephoneext_1' => $request->ext2_1,

          'telephone_2' => $request->mobile_2,

          'telephonetype_2' => $request->mobiletype_2,

          'telephoneext_2' => $request->ext2_2,

          'contact_fax_1' => $request->contact_fax_1,

          'email_1' => $request->email_1,

          'faxbli1' => $faxbli1,

          'emailbli1' => $emailbli1

        ]);

        return response()->json([
            'success' => true,
            'redirect_url' => url('broker-agent/customeragentedit/' . $request->customerid . '?tab=3'),
            'message' => 'Contact Data Added successfully.'
            ]);



    }
    public function addCustomerproduct(Request $request)
    {
       
         $returnValue = DB::table('producttypeInsurance')
    
            ->insert([    
                'name' => $request->name,    
                'businesstype' => $request->type,
                'memberid' => $request->memberid,
    
            ]); 
        /*  $data = [];

         $data['message'] = 'Your Record Insert Successfully';

         $data['data'] = $returnValue;

        return response()->json($data); */

        return response()->json([
            'success' => true,
            'redirect_url' => url('broker-agent/customeragentedit/' . $request->customerid . '/?tab=3'),
            'message' => 'Contact Data Added successfully.'
            ]);

    }
 public function deleteproductype(Request $request)
    {
         $returnValue = DB::table('producttypeInsurance')->where('id',$request->id)->delete(); 
         $data = [];

         $data['message'] = 'Your Record Delete Successfully';

         $data['data'] = true;

        return response()->json($data);
    }



    public function editMemberContactInfos(Request $request)

    {
    
        $returnValue = DB::table('customers_detail')->where('id',$request->id)->get()->toArray()[0];

        return response()->json($returnValue);  

    }



    public function deleteagentmemContactInfo ($id)

    {

        $CusContact = DB::table('customers_detail')->where('id',$id)->first();

        DB::table('customers_detail')->where('id',$id)->delete();

        return redirect('broker-agent/customeragentedit/'.$CusContact->customerid.'/?tab=3')->with('success','Your Record Deleted Successfully'); 

    }



    public function updateagentcontactinfos(Request $request){
        $requestData = $request->all();

        /* dd($requestData);
        exit(); */

        $editContactData = [];

        $editContactData['id'] = $requestData['id'];

        $editContactData['customerid'] = $requestData['customerid'];

        $editContactData['nametype'] = $requestData['nametype'];

        $editContactData['first_name'] = $requestData['firstname'];

        $editContactData['middle_name'] = $requestData['middlename'];

        $editContactData['last_name'] = $requestData['lastname'];

        $editContactData['con_address1'] = $requestData['con_address1'];

        $editContactData['con_address2'] = $requestData['con_address2'];

        $editContactData['city_1'] = $requestData['city_1'];

        $editContactData['state_1'] = $requestData['state_1'];

        $editContactData['zip_1'] = $requestData['zip_1'];

        $editContactData['telephone_1'] = $requestData['mobile_1'];

        $editContactData['telephonetype_1'] = $requestData['mobiletype_1'];

        $editContactData['telephoneext_1'] = $requestData['ext2_1'];

        $editContactData['telephone_2'] = $requestData['mobile_2'];

        $editContactData['telephonetype_2'] = $requestData['mobiletype_2'];

        $editContactData['telephoneext_2'] = $requestData['ext2_2'];

        $editContactData['contact_fax_1'] = $requestData['contact_fax_1'];

        $editContactData['email_1'] = $requestData['email_1'];

         $update = DB::table('customers_detail')->where('id', $editContactData['id'])->update($editContactData);
         
         return response()->json([
            'success' => true,
            'redirect_url' => url('broker-agent/customeragentedit/' . $requestData['customerid'] . '/?tab=3'),
            'message' => 'Contact Data Updated successfully.'
            ]);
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
        if($request->get('status')=='1'){
            $status = 3;

            $email = @$request->email;

            $cus_id;

            $fname = @$request->fname.' '.$request->mname.' '.$request->lname;

            // $password =  mt_rand(); $password1 =  bcrypt($password);

            $password =  $this->generateStrongPassword();
            $password1 =  bcrypt($password);
            $npassword=$password;

            

            $user = DB::table('customers')->where('status', '=', $status)->where('id', '=', $id)->first();

            if(empty($user->password))

            {

                $resetdays = @$request->resetdays;

                $resetdate =@$request->resetdate;

                $startdate = date('d-m-Y');

                DB::table('customers')->where('id', @$id)->update(['status'=>@$status,'password'=>@$password1,'newpassword'=>@$password,'resetdays'=>@$resetdays,'resetdate'=>@$resetdate,'startdate'=>@$startdate]);

                $to = $email;

                $subject = "Member Registration"; 

                $message = "<html class='no-js' lang='en-US'><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><meta name='viewport' content='width=device-width, initial-scale=1.0' /><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><style> body { margin: 0px;padding: 0px;font-family: Arial, Helvetica, sans-serif;} </style></head><body><table style='width:800px; margin-top: 30px; border:1px solid #ccc; font-family: Arial, Helvetica, sans-serif;'align='center'><tr><td style='text-align: center; padding:20px;'><img src='http://domyinsurance.com/public/admincss/img/logo.png' /></td></tr><tr><td style='background:#29abe2; color:#ffffff; padding:5px; text-align: center; font-size:20px; font-weight: bold;'> DMI Member </td></tr><tr><td style='text-align: left; width:100%;'><table style='font-size:14px; text-align:left;width:100%;' cellpadding='5'><tr><td style='width:40%; padding:7px 10px;'>Member ID</td><td style='width: 10px; text-align: left;'>:</td><td></td></tr><tr><td style='width:40%; padding:7px 10px;'>Member Name</td><td style='width: 10px; text-align: left;'>:</td><td>$fname</td></tr><tr><td style='width:40%; padding:7px 10px;'>Member Email</td><td style='width: 10px; text-align: left;'>:</td><td>$email</td></tr><tr><td style='wwidth:40%; padding:7px 10px;'>Password</td><td style='width: 10px; text-align: left;'>:</td><td>$password</td></tr><tr><td style='width:40%; padding:7px 10px;;'>Link</td><td style='width: 10px; text-align: left;'>:</td><td><a href='http://domyinsurance.com/customer/login'> Click Here </a></td></tr></table></td></tr><tr><td style='background:#025f86; color:#fff; font-size:12px; text-align:center; padding:10px 0px;'>&copy; 2018 Do My Insurance. All Rights Reserved.</td></table></body></html>";

                $headers= 'MIME-Version: 1.0' . "\r\n";

                $headers.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

                $headers.= 'From: <vimbot1@gmail.com>' . "\r\n";

                $headers.= 'Cc: vimbot1@gmail.com' . "\r\n";

                mail($to,$subject,$message,$headers);

            }
        }
        if($request->get('status')=='2'){
            $email = $request->get('email');
        $to = $email;
        $from = 'info@vimboce.com';
        $subject = "your account is rejected";
        $message = '<div><img src="https://domyinsurance.com/live/public/admincss/img/logo.png" alt="logo" 
 		style="display:block;margin:auto;width:170px;"><br>'.$request->get('rejectreason').'</div>';        
        $headers = "From: " . strip_tags($from) . "\r\n";
        $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
        $res = mail($to, $subject, $message, $headers);

        $data = array(
            'new_member' => '0',
          );
          customer::where('id', $id)->update($data);
        }

            if(empty($request->filename)){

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
    
            }
    
            $customer= customer::find($id);
    
            $get_locked = customer::where('id', $id)->first();
    
            $old_locked_flag = $get_locked->locked;
    
    
    
            $locked = $request->locked;
    
            // echo $locked.' '.$old_locked_flag;exit;
    
                if($locked != $old_locked_flag)
    
                {
    
                    if($locked == 0)
    
                    {
    
                        $customer->first_login = 0;
    
                        $customer->reset_attempts = 0;
    
                        $seed = str_split('abcdefghijklmnopqrstuvwxyz'
    
                            .'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
    
                            .'0123456789!@#$%^&*()');
    
                            shuffle($seed);
    
                        $rand = '';
    
                        foreach (array_rand($seed, 6) as $k) $rand .= $seed[$k];
    
                        $email = $get_locked->email;
    
                        if($request->type == 'Agent')
    
                        {
    
                            $name = $get_locked->fname.' '.$get_locked->lname;
    
                        }
    
                        else
    
                        {
    
                            $name = $get_locked->company_name;
    
                        }
    
                        $link = env('APP_URL').'/live/customers/unlock';
    
    
    
                        $data = array('email' => $email, 'name' => $name, 'from' =>'vijay@domyinsurance.com', 'code' =>$rand,'link'=>$link);       
    
                        Mail::send( 'Mohan-BA-Admin/send_member_unlock_email', $data, function( $message ) use ($data)
    
                        {
    
                            $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance', $data['code'], $data['link'] )->subject( 'Do My Insurance Member Unlock Account' );
    
                        });
    
                        customer::where('id', $id)->update(['vcode'=>$rand]);
    
                    }
    
                    customer::where('id', $id)->update(['login_count'=>0]);
    
                }
    
            
    
             
    
            $customer->businesstype = $request->businesstype;
    
            $customer->nametype = $request->nametype;
    
            $customer->company_name = $request->company_name;
    
            $customer->business_name = $request->business_name;
    
            $customer->filename = $cus_id;

            $customer->productname = $request->industry;
    
            $customer->fname = $request->fname;  
    
            $customer->mname = $request->mname;      
    
            $customer->lname = $request->lname;
    
            $customer->address= $request->address;
    
            $customer->address1= $request->address1;
    
            $customer->country = $request->country;
    
            $customer->state = $request->state;      
    
            $customer->city = $request->city; 
    
            $customer->zip= $request->zip;
    
            $customer->telephone1 = $request->telephone1;
    
            $customer->telephone1type = $request->telephone1type;      
    
            $customer->telephone1ext = $request->telephone1ext;
    
            $customer->telephone2= $request->telephone2;        
    
            $customer->telephone2type = $request->telephone2type;      
    
            $customer->telephone2ext = $request->telephone2ext; 
    
            $customer->email = $request->email;
    
            $customer->status = $request->status;
    
            $customer->question1= $request->question1;
    
            $customer->question2= $request->question2;
    
            $customer->question3= $request->question3;
    
            $customer->answer1= $request->answer1;
    
            $customer->answer2= $request->answer2;
    
            $customer->answer3= $request->answer3;
    
            $customer->locked = $request->locked;
    
            $customer->fax = $request->fax;
    
            //$customer->resetdays= $request->resetdays;
    
            //$customer->resetdate= $request->resetdate;
    
            $customer->save();
    
            DB::table('customers_notes')->where('customerid',$id)->delete();
    
            $addmore = isset($request->addmore) ? $request->addmore : "";
    
                if (empty($addmore)) {
    
            } else {
    
            foreach ($addmore as $addmore1) {
    
                $returnValue = DB::table('customers_notes')
    
            ->insert([
    
                'customerid' => $id,
    
                'notes' => $addmore1,
    
            ]); 
    
            }
    
            }
    
        if($customer->update()) {
    
            $locked = $request->locked;
    
            if($locked !== $old_locked_flag)
    
            {
    
              customer::where('id', $id)->update(['login_count'=>0]);
    
            }
            
    
    //        return response()->json([
    
    //            'status'     => 'success',
    
    //             'newopt'     => $customer->fname]);
    
    if ($request->tab == 1) {
        return redirect('broker-agent/customeragent/' . $request->customerid . '/edit?tab=1')
            ->with('success', 'Successfully updated Customer');
    } else if ($request->tab == 4) {
        return redirect('broker-agent/customeragent/' . $request->customerid . '/edit?tab=4')
            ->with('success', 'Successfully updated Customer');
    } else if ($request->tab == 2) {
        return redirect('broker-agent/customeragent/' . $request->customerid . '/edit?tab=2')
            ->with('success', 'Successfully updated Customer');

    }
    
        } else {
    
            return response()->json([
    
                'status' => 'error']);
    
        }
    

        
        
    
        
        
    }



    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        customer::where('id',$id)->delete();

        DB::table('customers_detail')->where('customerid',$id)->delete();

        DB::table('customers_notes')->where('customerid',$id)->delete();

        return redirect('/broker-agent/customeragent')->with('error','Your Record Deleted Successfully');//

    }

    public function customerEmailValidation(Request $request)

    {

//        print_r($request->all());die;

        $email= customer::where('email',$request->email)->get()->first();

        if(empty($request->id)){

            return response()->json($email);  

        }

        else{

            if($request->id == $email->id){

                $email = 'email valid for these id';

                return response()->json($email);  

            }

            else{

                return response()->json($email);  

            }

        }

    }

    public function deletecoversationsheet(Request $request, $id)
    {
        $customerid = $request->customerid;

        DB::table('conversation_sheet')->where('id',$id)->delete();
        
        return redirect('broker-agent/customeragentedit/'.$customerid.'?tab=9&active=1')->with('error','Conversation sheet deleted Successfully');
    }

    public function agentdeletenotesheet(Request $request, $id)
    {
        $notecustomerid = $request->notecustomerid;

        DB::table('notes_sheet')->where('id',$id)->delete();
        
        return redirect('broker-agent/customeragentedit/'.$notecustomerid.'?tab=9&active=2')->with('error','Note deleted Successfully');
    }

    public function getPersonalData(Request $request)
{
    $selectedValue = $request->selectedValue;

    if ($selectedValue == "Business") {
        $personalData = DB::table('industries_master')
            ->select('id', 'name')
            ->get();

        // Add healthcategory data for 'Commercial' product_type
        $healthData = DB::table('helthcategory')
            ->where('product_type', 'Commercial')
            ->select('id', 'name')
            ->get();
            
        // Merge industries and healthcategory data
        $personalData = $personalData->merge($healthData);
    } else {
        $personalData = DB::table('products')
            ->whereIn('producttype', ['Personal', 'Life', 'Annuity'])
            ->select('id', 'productname')
            ->get();

            $healthData2 = DB::table('helthcategory')
            ->where('product_type', 'Personal')
            ->select('id', 'name')
            ->get();
            
        // Merge industries and healthcategory data
        $personalData = $personalData->merge($healthData2);
    }

    return response()->json(['data' => $personalData]);
}

}

