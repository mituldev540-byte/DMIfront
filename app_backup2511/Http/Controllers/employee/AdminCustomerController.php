<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\Customer;
use App\Models\taxstate;
use App\Models\Product;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


use Mail;
use DateTime;
use Illuminate\Support\Facades\Response;

class AdminCustomerController extends Controller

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
        
        //$customers = customer::All();
        $customersinactiveall = Customer::orderby('filename','asc')->get();
        $customers = Customer::where('businesstype', 'Personal')->get();
        $customersboth = Customer::where('businesstype', 'Both (Com & Per)')->get();
        $customersactive = Customer::where('businesstype', 'Business')->get();
        $customersactiveactive = Customer::where('status', '1')->get();
        $customersactiveinactive = Customer::where('status', '0')->get();
        $customershold = Customer::where('status', '2')->get();
        return view('employee/customer/index',compact('customers','customersactive','customersboth','customersinactiveall','customersactiveactive','customersactiveinactive','customershold'));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {
       
        return view('/employee/customer/create');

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

        // $customerid=DB::table('customers')->where('businesstype',$request->businesstype)->orderBy('id','desc')->first();

        // if(!empty($customerid->filename))

        // {

        //     if($request->businesstype=='Personal')

        //     {

        //         $cuscode=intval(substr($customerid->filename,9))+1;

    	//         $cuscode1=str_pad($cuscode,4,'0',STR_PAD_LEFT);

        //         $cus_id='P'.'-'.$request->country.'-'.$request->state.'-'.$cuscode1;

        //     }

        //     else

        //     {

        //         $cuscode=intval(substr($customerid->filename,9))+1;

    	//         $cuscode1=str_pad($cuscode,5,'0',STR_PAD_LEFT);

        //         $cus_id='B'.'-'.$request->country.'-'.$request->state.'-'.$cuscode1;

        //     }

        // }

        // else

        // {

        //     if($request->businesstype=='Personal')

        //     {

        //         $cus_id='P'.'-'.$request->country.'-'.$request->state.'-'.'0001';

        //     }

        //     else

        //     {

        //         $cus_id='B'.'-'.$request->country.'-'.$request->state.'-'.'00001';

        //     }

        // }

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
        $cus_id = $request->filename1 . '-' . $request->filename2 . '-' . $request->filename3 . '-' . $request->filename4 . '-' . $request->filename5;

//        echo $cus_id;die;

        $customer = new Customer;

        $customer->filename = $cus_id;

        $customer->position = $request->position;

        $customer->businesstype = $request->businesstype;

        $customer->nametype = $request->nametype;

        $customer->company_name = $request->company_name;

        $customer->business_name = $request->business_name;

        $customer->fname = $request->fname;  

        $customer->typename = $request->typename; 

        $customer->mname = $request->mname;      

        $customer->lname = $request->lname;

        $customer->productname= $request->productname;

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
        $customer->policystatus = null;
        $customer->status = $request->adminstatus;

        $password =  $this->generateStrongPassword();

        $password1 =  bcrypt($password);

        $customer->password = $password1;

        $customer->newpassword = $password;

        $cc='vijay@domyinsurance.com';

        

        $data = array('email' => $request->email, 'firstName' => $request->fname, 'from' =>'leena@meghtechnologies.com', 'password' =>$password,'type'=>$cc);       

        /*Mail::send( 'Mohan-BA-Admin/email/member_register', $data, function( $message ) use ($data)

        {

            $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance Member Registration', $data['password'], $data['type'] )->subject( 'Do My Insurance Member Username and Password.' );

        });*/

        $customer->save();

        $customerId = $customer->id;

        $returnValue = DB::table('customers_detail')
            ->insert([
                'dmimember_id' => $cus_id . ' (Primary)',
                'customerid' => $customerId,  // Use the last inserted customer ID
                'nametype' => $request->typename,
                'first_name' => $request->fname,
                'middle_name' => $request->mname,
                'last_name' => $request->lname,
                'con_address1' => $request->address,
                'con_address2' => $request->address1,
                'city_1' => $request->city,
                'state_1' => $request->state,
                'zip_1' => $request->zip,
                'telephone_1' => $request->telephone1,
                'telephonetype_1' => $request->telephone1type,
                'telephoneext_1' => $request->telephone1ext,
                'telephone_2' => $request->telephone2,
                'telephonetype_2' => $request->telephone2type,
                'telephoneext_2' => $request->telephone2ext,
                'contact_fax_1' => $request->fax,
                'email_1' => $request->email,
                'faxbli1' => $faxbli1,
                'emailbli1' => $emailbli1
            ]);

        return redirect('employee/employeecustomer')->with('success','Successfully add Customer');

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
        // $taxstate = taxstate::All();
        $taxstate = taxstate::orderBy('county', 'asc')->get();

        $customer = Customer::where('id',$id)->first();

        $quotes = DB::table('quote_admin')->where('company_name', $customer->company_name)->orderBy('quot_id', 'desc')->get();

        $conversations = DB::table('conversation_sheet')->where('type_user','Member')->where('customerid',$id)->orderBy('created_at','desc')->get(); 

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

        $notes = DB::table('notes_sheet')->where('notetype_user','Member')->where('notecustomerid',$id)->orderBy('created_at','desc')->get(); 

        $customer_notes = DB::table('customers_notes')->where('customerid',$id)->get();

        return view('employee/customer/edit',compact(['taxstate','quotes','customer','conversations','notes','taskall','empfsc','relatedNames','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','customers_detail','customer_notes','producttypeInsurance']));

    }

     public function addCustomer(Request $request)

    {

         //echo "<pre>";print_r($_POST);die;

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
            'dmimember_id' => $request->filename,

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

          'emailbli1' => $emailbli1,

          'same_as_company_address' => $request->same_as_company_address,
          'same_as_company_telephone' => $request->same_as_company_telephone,
          'same_as_company_email' => $request->same_as_company_email,

        ]);
       
        return response()->json([
            'success' => true,
            'redirect_url' => url('employee/employeecustomer/' . $request->customerid . '/edit?tab=3'),
            'message' => 'Contact Data Added successfully.'
            ]);

    }
    public function empaddCustomerproduct(Request $request)
    {
         $returnValue = DB::table('producttypeInsurance')
    
            ->insert([    
                'name' => $request->name,    
                'businesstype' => $request->type,
                'memberid' => $request->memberid,
    
            ]); 
            return response()->json([
                'success' => true,
                'redirect_url' => url('employee/employeecustomer/' . $request['memberid'] . '/edit?tab=5&active=1'),
                'message' => 'Coversation sheet deleted successfully.'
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

    
    public function deletehealthtype(Request $request)
    {
        $record = DB::table('commercial_health')->where('member_id', $request->mem_id)->count();

        if ($record == 1) {
            DB::table('warning_productrenewal')->where(['ins_id' => $request->ins, 'mem_id' => $request->mem_id])->delete();
            DB::table('notification_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
            DB::table('reminder_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
        } else {
            $today = new \DateTime(date('m/d/Y'));
            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $request->date);

            if ($expiryDateTime === false) {
                return response()->json(['message' => 'Invalid Date Format', 'data' => false]);
            }

            $isPast = $expiryDateTime < $today;
            $diffDays = $today->diff($expiryDateTime)->days;

            $updateData = [
                'date' => $request->date,
                'policy_id' => $request->id,
                'mem_id' => $request->mem_id,
                'ins_id' => $request->ins,
                'type' => 'Health'
            ];

            $updateDatas = [
                'date' => $request->date,
                'policy_id' => $request->id,
                'member_id' => $request->mem_id,
                'ins_id' => $request->ins,
                'type' => 'Health'
            ];

            if ($isPast || $diffDays <= 2) {
                DB::table('warning_productrenewal')->where(['ins_id' => $request->ins, 'mem_id' => $request->mem_id])->delete();
                DB::table('warning_productrenewal')->insert($updateData);
            } elseif ($diffDays > 2 && $diffDays <= 10) {
                DB::table('notification_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
                DB::table('notification_productrenewal')->insert($updateDatas);
            } elseif ($diffDays > 10 && $diffDays <= 30) {
                DB::table('reminder_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
                DB::table('reminder_productrenewal')->insert($updateDatas);
            }
        }
        // Delete from commercial_bond table
        $returnValue = DB::table('commercial_health')->where('id', $request->id)->delete();

        if ($returnValue) {
            $data['message'] = 'Your Record Deleted Successfully';
            $data['data'] = true;
            $data['redirect_url'] = url('employee/employeecustomer/' . $request->mem_id . '/edit?tab=10&active=1');
        } else {
            $data['message'] = 'No Record Found';
            $data['data'] = false;
        }
        
        return response()->json($data);
        
    }

    public function deletelifetype(Request $request)
    {
        $record = DB::table('commercial_life')->where('member_id', $request->mem_id)->count();

        if ($record == 1) {
            DB::table('warning_productrenewal')->where(['ins_id' => $request->ins, 'mem_id' => $request->mem_id])->delete();
            DB::table('notification_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
            DB::table('reminder_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
        } else {
            $today = new \DateTime(date('m/d/Y'));
            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $request->date);

            if ($expiryDateTime === false) {
                return response()->json(['message' => 'Invalid Date Format', 'data' => false]);
            }

            $isPast = $expiryDateTime < $today;
            $diffDays = $today->diff($expiryDateTime)->days;

            $updateData = [
                'date' => $request->date,
                'policy_id' => $request->id,
                'mem_id' => $request->mem_id,
                'ins_id' => $request->ins,
                'type' => 'Life'
            ];

            $updateDatas = [
                'date' => $request->date,
                'policy_id' => $request->id,
                'member_id' => $request->mem_id,
                'ins_id' => $request->ins,
                'type' => 'Life'
            ];

            if ($isPast || $diffDays <= 2) {
                DB::table('warning_productrenewal')->where(['ins_id' => $request->ins, 'mem_id' => $request->mem_id])->delete();
                DB::table('warning_productrenewal')->insert($updateData);
            } elseif ($diffDays > 2 && $diffDays <= 10) {
                DB::table('notification_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
                DB::table('notification_productrenewal')->insert($updateDatas);
            } elseif ($diffDays > 10 && $diffDays <= 30) {
                DB::table('reminder_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
                DB::table('reminder_productrenewal')->insert($updateDatas);
            }
        }
        // Delete from commercial_bond table
        $returnValue = DB::table('commercial_life')->where('id', $request->id)->delete();

        if ($returnValue) {
            $data['message'] = 'Your Record Deleted Successfully';
            $data['data'] = true;
            $data['redirect_url'] = url('employee/employeecustomer/' . $request->mem_id . '/edit?tab=7&active=1');
        } else {
            $data['message'] = 'No Record Found';
            $data['data'] = false;
        }
        
        return response()->json($data);
        
    }
    public function deleteannuitytype(Request $request)
{
    $record = DB::table('commercial_anuity')->where('comm_id', $request->ins)->where('member_id', $request->mem_id)->count();

    if ($record == 1) {
        DB::table('warning_productrenewal')->where(['ins_id' => $request->ins, 'mem_id' => $request->mem_id])->delete();
        DB::table('notification_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
        DB::table('reminder_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
    } else {
        $today = new \DateTime(date('m/d/Y'));
        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $request->date);

        if ($expiryDateTime === false) {
            return response()->json(['message' => 'Invalid Date Format', 'data' => false]);
        }

        $isPast = $expiryDateTime < $today;
        $diffDays = $today->diff($expiryDateTime)->days;

        $updateData = [
            'date' => $request->date,
            'policy_id' => $request->id,
            'mem_id' => $request->mem_id,
            'ins_id' => $request->ins,
            'type' => 'Life'
        ];

        $updateDatas = [
            'date' => $request->date,
            'policy_id' => $request->id,
            'member_id' => $request->mem_id,
            'ins_id' => $request->ins,
            'type' => 'Life'
        ];

        if ($isPast || $diffDays <= 2) {
            DB::table('warning_productrenewal')->where(['ins_id' => $request->ins, 'mem_id' => $request->mem_id])->delete();
            DB::table('warning_productrenewal')->insert($updateData);
        } elseif ($diffDays > 2 && $diffDays <= 10) {
            DB::table('notification_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
            DB::table('notification_productrenewal')->insert($updateDatas);
        } elseif ($diffDays > 10 && $diffDays <= 30) {
            DB::table('reminder_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
            DB::table('reminder_productrenewal')->insert($updateDatas);
        }
    }
    // Delete from commercial_bond table
    $returnValue = DB::table('commercial_anuity')->where('id', $request->id)->delete();

    if ($returnValue) {
        $data['message'] = 'Your Record Deleted Successfully';
        $data['data'] = true;
        $data['redirect_url'] = url('employee/employeecustomer/' . $request->mem_id . '/edit?tab=8&active=1');
    } else {
        $data['message'] = 'No Record Found';
        $data['data'] = false;
    }
    
    return response()->json($data);
    
}

    public function employeeeditMemberContactInfo(Request $request)

    {

        $returnValue = DB::table('customers_detail')->where('id',$request->id)->get()->toArray()[0];

        return response()->json($returnValue);  

    }



    public function employeedeleteMemberContactInfo($id)

    {

        $CusContact = DB::table('customers_detail')->where('id',$id)->first();

        DB::table('customers_detail')->where('id',$id)->delete();

        return redirect('employee/emplcustomeredit/'.$CusContact->customerid.'/?tab=3')->with('success','Your Record Deleted Successfully'); 

    }



    public function updatemembercontactinfo(Request $request){

        $requestData = $request->all();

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
        $editContactData['same_as_company_telephone'] = $requestData['sameastel'];
        $editContactData['same_as_company_email'] = $requestData['sameasemail'];
        $editContactData['same_as_company_address'] = $requestData['sameasadderess'];

        $update = DB::table('customers_detail')->where('id', $editContactData['id'])->update($editContactData);

         /* $data = [];

         $data['message'] = 'Your Record Update Successfully';

         $data['data'] = $update;

         return response()->json($data);
 */

        return response()->json([
            'success' => true,
            'redirect_url' => url('employee/emplcustomeredit/' . $requestData['customerid'] . '/?tab=3'),
            'message' => 'Contact Data Added successfully.'
            ]);
        }


    public function deletecoversationsheettt(Request $request, $id)
    {
        $customer = DB::table('conversation_sheet')->where('id',$id)->first();

        if($customer){

            $customerid = $customer->customerid;

           DB::table('conversation_sheet')->where('id',$id)->delete();
        
       
         } return redirect('employee/employeecustomer/'.$customerid.'/edit?tab=9&active=1')->with('success','Coversationsheet Deleted Successfully');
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
            $email = $request->get('email');
        $to = $email;
        $from = 'info@vimboce.com';
        $subject = "Your account is activated";
        $logo = s3_public_url('admincss/img/logo.png');
        $message = '<div><img src="' . $logo . '" alt="logo" 
 		style="display:block;margin:auto;width:170px;"><br>Your account is activated now you login in member panel</div>';        
        $headers = "From: " . strip_tags($from) . "\r\n";
        $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
        $res = mail($to, $subject, $message, $headers);
        }
        if($request->get('status')=='2'){
            $email = $request->get('email');
        $to = $email;
        $from = 'info@vimboce.com';
        $subject = "your account is rejected";
        $logo = s3_public_url('admincss/img/logo.png');
        $message = '<div><img src="' . $logo . '" alt="logo" 
 		style="display:block;margin:auto;width:170px;"><br>'.$request->get('rejectreason').'</div>';        
        $headers = "From: " . strip_tags($from) . "\r\n";
        $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
        $res = mail($to, $subject, $message, $headers);

        $data = array(
            'new_member' => '0',
          );
          Customer::where('id', $id)->update($data);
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
    
            $customer= Customer::find($id);
    
            $get_locked = Customer::where('id', $id)->first();
    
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
    
                        Customer::where('id', $id)->update(['vcode'=>$rand]);
    
                    }
    
                    Customer::where('id', $id)->update(['login_count'=>0]);
    
                }
    
            $customer->businesstype = $request->businesstype;
    
            $customer->nametype = $request->nametype;
    
            $customer->company_name = $request->company_name;
    
            $customer->business_name = $request->business_name;
    
            // $customer->filename = $cus_id;
    
            $customer->fname = $request->fname; 
            $customer->typename = $request->typename; 
    
            $customer->mname = $request->mname;      
    
            $customer->lname = $request->lname;

            $customer->productname= $request->industry;
    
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
    
            $customer->status = $request->adminstatus;   
    
            $customer->question1= $request->question1;
            
            $customer->websitenew = $request->websitenew;

            $customer->typeofantity = $request->typeofantity;

            $customer->noofmembers = $request->noofmembers;

            $customer->adminstatus = $request->adminstatus;
            
            $customer->policystatus = $request->policystatus;

            $customer->physical_county = $request->physical_county;

            $customer->physical_county_no = $request->physical_county_no;
    
            $customer->question2= $request->question2;
    
            $customer->question3= $request->question3;
    
            $customer->answer1= $request->answer1;
    
            $customer->answer2= $request->answer2;
    
            $customer->answer3= $request->answer3;
    
            $customer->locked = $request->locked;
    
            $customer->fax = $request->fax;
    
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
    
              Customer::where('id', $id)->update(['login_count'=>0]);
    
            }
           
            if ($request->tab == 1) {
               
                return redirect('employee/emplcustomeredit/'.$id.'edit?tab=1')->with('success','Customer update Successfully');
            } else if ($request->tab == 4) {
                return redirect('employee/emplcustomeredit/'.$id.'edit?tab=4')->with('success','Customer update Successfully');
            } else if ($request->tab == 2) {
                return redirect('employee/emplcustomeredit/'.$id.'edit?tab=2')->with('success','Customer update Successfully');
            }else if ($request->tab == 5) {
                return redirect('employee/emplcustomeredit/'.$id.'edit?tab=5')->with('success','Customer update Successfully');
            }else{
                 return redirect('employee/emplcustomeredit/'.$id.'edit?tab=1')->with('success','Customer update Successfully');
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

        Customer::where('id',$id)->delete();

        DB::table('customers_detail')->where('customerid',$id)->delete();

        DB::table('customers_notes')->where('customerid',$id)->delete();

        return redirect(route('employeecustomer.index'))->with('error','Your Record Deleted Successfully');//

    }

    public function customerEmailValidation(Request $request)

    {

//        print_r($request->all());die;

        $email= Customer::where('email',$request->email)->get()->first();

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

    public function deletenoteshett ($id)
    {
        $notes = DB::table('notes_sheet')->where('id',$id)->first();
        if ($notes) {

            $notecustomerid = $notes->notecustomerid;
            
            DB::table('notes_sheet')->where('id', $id)->delete();
    
            return redirect('employee/employeecustomer/' . $notecustomerid . 'edit?tab=9&active=2')
                   ->with('success', 'Note Deleted Successfully');
      
        }
        return redirect()->back()->with('error','Notes Not Found ');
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
public function getMemberidData(Request $request)
{
    // Validate input parameters
    $request->validate([
        'filename2' => 'required',
        'filename3' => 'required',
        'filename4' => 'nullable',
    ]);

    // Query to fetch the filename in descending order of 'id'
    $record = DB::table('customers')
        ->where('businesstype', $request->filename2)
        ->where('country', $request->filename3)
        ->where('state', $request->filename4)
        ->orderBy(DB::raw('CAST(SUBSTRING_INDEX(filename, "-", -1) AS UNSIGNED)'), 'desc')
        ->pluck('filename'); // Get all 'filename' values in the query results

    // Fetch the first record from the sorted data
    $firstFilename = $record->first();

    // Fallback value if no records are found
    if (!$firstFilename) {
        if (isset($request->filename4)) {
            $firstFilename = 'DMI-B-USA-GA-00000';
        }
    }

    return response()->json(['filename' => $firstFilename]); // Return the result as JSON
}
public function getIdData(Request $request)
{
    // Fix the condition with "==", not "=" for comparison

    // Fix query syntax by adding 'orderBy' instead of direct calling after the 'where' clause
    if($request->filename2 == "Business"){
    $fl2= "B";
    } else {
    $fl2= "P";
    }
    $filename5 = 'DMI-' . $fl2 . '-' . $request->filename3 . '-' . $request->filename4 . '-' . $request->filename5;

    $record = DB::table('customers')
    ->where('filename', $filename5)
    ->where('businesstype', $request->filename2)
    ->where('country', $request->filename3)
    ->where('state', $request->filename4)
    ->count();

    return $record > 0 ? '1' : '0';
}

public function addCustomercommproduct(Request $request)
{
     $returnValue = DB::table('cust_commricial_ind')

        ->insert([    
            'ind_name' => $request->name,    
            'customer_id' => $request->memberid,
            'tabname' => $request->tabname,

        ]); 

        return response()->json([
            'success' => true,
            'redirect_url' => url('employee/employeecustomer/' . $request['memberid'] . '/edit?tab=6&active=1'),
            'message' => 'Add successfully.'
            ]);

}

public function addCustomercommbond(Request $request)
    {
        
        $returnValue = DB::table('cust_commricial_bond')
    
            ->insert([    
                'ind_name' => $request->product_id,    
                'customer_id' => $request->memberid,
                'tabname' => $request->tabname,
    
            ]); 

        return redirect('employee/employeecustomer/' . $request->memberid . '/edit?tab=12&active=1');
    }

    public function empupdateCustomercommbond(Request $request)
    {
        DB::table('cust_commricial_bond')
        ->where('id', $request->bond_id) 
        ->update([
            'ind_name'    => $request->product_id,
            'customer_id' => $request->memberid,
            'tabname'     => $request->tabname,
        ]);

            return redirect('employee/employeecustomer/' . $request->memberid . '/edit?tab=12&active=1')
            ->with('success', 'Bond updated successfully!');
    }

public function addCustomercommhealth(Request $request)
{
    
    $returnValue = DB::table('cust_commricial_health')

        ->insert([    
            'ind_name' => $request->health_product_id,    
            'customer_id' => $request->memberid,
            'tabname' => $request->tabname,
            'health_product' => $request->industriss_id,

        ]); 

        return redirect('employee/employeecustomer/' . $request->memberid . '/edit?tab=10&active=1');
}
public function addCustomercommlife(Request $request)
    {
        
        $returnValue = DB::table('cust_commricial_life')
    
            ->insert([    
                'ind_name' => $request->life_product_id,    
                'customer_id' => $request->memberid,
                'tabname' => $request->tabname,
                'life_product' => $request->lifeindustris_id,
    
            ]); 

            return redirect('employee/employeecustomer/' . $request->memberid . '/edit?tab=7&active=1');
    }

public function deleteinsurance(Request $request)
{
    // Get the id from the request
    $id = $request->id;

    // Check if insurance product exists
    $insuranceProduct = DB::table('cust_commricial_ind')->where('id', '=', $id)->first(); // Use first() instead of get() for a single result

    // If product exists, delete it and related subcategories
    if ($insuranceProduct) {
        // Delete related records in 'cust_commricial_ind'
        DB::table('cust_commricial_ind')->where('id', '=', $id)->delete();
        
        // Delete related subcategories in 'commercial_industry'
        DB::table('commercial_industry')->where('comm_id', '=', $id)->delete();

        // Set success message
        $message = 'Successfully Deleted Insurance Industry.';
        $request->session()->flash('error', $message);
        return response()->json(['status' => 'success']);
    } else {
        // If no product exists, handle that case
        return response()->json(['status' => 'error', 'message' => 'Product not found']);
    }
}

public function deletebond(Request $request)
{
    
    $id = $request->id;
    $memberId = $request->memberid;
    
    $insuranceProduct = DB::table('cust_commricial_bond')->where('id', '=', $id)->first(); // Use first() instead of get() for a single result

   
    if ($insuranceProduct) {
      
        DB::table('cust_commricial_bond')->where('id', '=', $id)->delete();

       
        $message = 'Successfully Deleted Bond Industry.';
        $request->session()->flash('error', $message);
        return response()->json(['status' => 'success']);
    } else {
       
        return response()->json(['status' => 'error', 'message' => 'Product not found']);
    }
}

public function deletehealth(Request $request)
{
    
    $id = $request->id;
    $memberId = $request->memberid;
    
    $insuranceProduct = DB::table('cust_commricial_health')->where('id', '=', $id)->first(); // Use first() instead of get() for a single result

   
    if ($insuranceProduct) {
      
        DB::table('cust_commricial_health')->where('id', '=', $id)->delete();

       
        $message = 'Successfully Deleted Health Industry.';
        $request->session()->flash('error', $message);
        return response()->json(['status' => 'success']);
    } else {
       
        return response()->json(['status' => 'error', 'message' => 'Product not found']);
    }
}
public function deletelife(Request $request)
{
    
    $id = $request->id;
    $memberId = $request->memberid;
    
    $insuranceProduct = DB::table('cust_commricial_life')->where('id', '=', $id)->first(); // Use first() instead of get() for a single result

   
    if ($insuranceProduct) {
      
        DB::table('cust_commricial_life')->where('id', '=', $id)->delete();

       
        $message = 'Successfully Deleted Life Industry.';
        $request->session()->flash('error', $message);
        return response()->json(['status' => 'success']);
    } else {
       
        return response()->json(['status' => 'error', 'message' => 'Product not found']);
    }
}

public function addCustomercommindustry(Request $request)
    {
         $id = DB::table('commercial_industry')
    
            ->insertGetId([    
                'comm_id' => $request->id,    
                'effective_date' => $request->date,
                'ins_company' => $request->inscompany,
                'policy_amount' => $request->policy_amount,
                'agentcomm' => $request->agentcomm,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'member_id' => $request->member_id,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                
                'policy_number' => $request->policy_number,
    
            ]); 

            echo $id; 

            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;

            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);

            } else {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
            }

            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id . '/?tab=6&active=1'),
                'message' => 'Add successfully.'
                ]);
    
    }


public function addtitle(Request $request)
{ 
    // Insert the record into the database
    $name = $request->input('title');
    $lastInsertedId = DB::table('dmicc')->insertGetId(['name' => $name]);

    // Respond with a JSON indicating success
    return Response::json(['status' => 'success','id'=>$lastInsertedId]);
}
public function updatetitle(Request $request)
{
    $update_dmiid = $request->input('update_dmiid');
    $update_dmi = $request->input('update_dmi');

    // Update the record in the database
    $affected = DB::table('dmicc')
                ->where('id', $update_dmiid)
                ->update(['name' => $update_dmi]);

    if ($affected) {
        return response()->json(['status' => 'success']);
    } else {
        return response()->json(['status' => 'error']);
    }
}
public function deletetitle(Request $request)
{
    $Id = $request->input('id');

    // Delete the record from the database
    $deleted = DB::table('dmicc')->where('id', $Id)->delete();

    if ($deleted) {
        return response()->json(['status' => 'success']);
    } else {
        return response()->json(['status' => 'error']);
    }
}

 public function addpayment(Request $request)
    { 
        // Insert the record into the database
        $name = $request->input('payment_methods');
        $lastInsertedId = DB::table('tbl_paymentmethod')->insertGetId(['payment_method' => $name]);

        // Respond with a JSON indicating success
        return Response::json(['status' => 'success','id'=>$lastInsertedId]);
    }

    public function updatepayment(Request $request)
    {
        $update_dmiidp = $request->input('update_dmiidp');
        $update_dmip = $request->input('update_dmip');

        // Update the record in the database
        $affected = DB::table('tbl_paymentmethod')
                    ->where('id', $update_dmiidp)
                    ->update(['payment_method' => $update_dmip]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    public function deletepayment(Request $request)
    {
        $Id = $request->input('id');

        // Delete the record from the database
        $deleted = DB::table('tbl_paymentmethod')->where('id', $Id)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

public function editCustomercommindustry(Request $request)
    {
        //dd($request->all());
        $id = $request->id;

        $updateIndustry = DB::table('commercial_industry')
            ->where('id', $id)
            ->update([    
                'effective_date' => $request->date,
                'ins_company' => $request->inscompany,
                'policy_amount' => $request->policy_amount,
                'agentcomm' => $request->agentcomm,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number,
                'canceldate' => $request->canceldate
            ]);
        
        $existing = DB::table('total_premium')
            ->where('policy_id', $id)
            ->where('member_id', $request->member_id)
            ->first();
        
        if ($existing) {
        if($request->premium_count == "" && $request->tax_count == "" && $request->surplus_lines_tax == "" && $request->otherfees == "" && $request->miscfees == ""){
        } else{
            DB::table('total_premium')
                ->where('id', $existing->id)
                ->update([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                ]);
            }
            $lastUpdatedId = $existing->id;
        } else {
            $lastUpdatedId = DB::table('total_premium')->insertGetId([
                'premium_count' => $request->premium_count,
                'tax_count' => $request->tax_count,
                'total_premium_count' => $request->totalprime,
                'surplus_lines_tax' => $request->surplus_lines_tax,
                'otherfees' => $request->otherfees,
                'miscfees' => $request->miscfees,
                'policy_id' => $id,
                'member_id' => $request->member_id,
            ]);
        }

        if($request->policystatus == 'Cancel'){
            DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete();   
        }

            return response()->json([
                'success' => true,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id . '/edit?tab=6&active=1'),
                'message' => 'Add successfully.'
                ]);
    
    }

    public function renewCustomercommindustry(Request $request)
    {
         $id = DB::table('commercial_industry')
            ->insertGetId([    
                'effective_date' => $request->date,
                'ins_company' => $request->inscompany,
                'policy_amount' => $request->policy_amount,
                'agentcomm' => $request->agentcomm,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'comm_id' => $request->id,   
                'member_id' => $request->member_id,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number,
                'canceldate' => $request->canceldate,
            ]); 

            echo $id; 

            DB::table('warning_productrenewal')
                ->where('date', $request->date)
                ->where('mem_id', $request->member_id)
                ->delete();

            DB::table('notification_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            DB::table('reminder_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;
           
            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Commercial',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Commercial',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Commercial',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Commercial',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

               
                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }
            }

            if($request->policystatus == 'Cancel'){
                DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete();   
            }

            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('employee/employeecustomer/' . $request['member_id'] . '?tab=6&active=1'),
                'message' => 'Add successfully.'
                ]);
    
    }

    /* public function deletecommtype(Request $request)
    {
         $returnValue = DB::table('commercial_industry')->where('id',$request->id)->delete(); 
         $data = [];

         $data['message'] = 'Your Record Delete Successfully';

         $data['data'] = true;

        return response()->json($data);
    } */
    public function deletecommtype(Request $request)
    {

        $record = DB::table('commercial_industry')->where('member_id',$request->mem_id)->count();

        if($record == '1') {
            DB::table('warning_productrenewal')->where('ins_id' ,$request->ins)->where('mem_id',$request->mem_id)->delete(); 
            DB::table('notification_productrenewal')->where('ins_id',$request->ins)->where('member_id',$request->mem_id)->delete(); 
            DB::table('reminder_productrenewal')->where('ins_id' ,$request->ins)->where('member_id',$request->mem_id)->delete(); 
        } else {

            $today = new \DateTime(date('m/d/Y'));
            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $request->date);
            $isPast = $expiryDateTime < $today;
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) { 
                DB::table('warning_productrenewal')
                    ->where('policy_id', $request->id)
                    ->where('mem_id', $request->mem_id)
                    ->update(['date' => $request->date]);  
            } elseif ($diffDays > 2 && $diffDays <= 10) { 
                DB::table('notification_productrenewal')
                    ->where('policy_id', $request->id)
                    ->where('member_id', $request->mem_id)
                    ->update(['date' => $request->date]); 
            } elseif ($diffDays > 10 && $diffDays <= 30) { 
                DB::table('reminder_productrenewal')
                    ->where('policy_id', $request->id)
                    ->where('member_id', $request->mem_id)
                    ->update(['date' => $request->date]);  
            }

        }


         $returnValue = DB::table('commercial_industry')->where('id',$request->id)->delete(); 

        if ($returnValue) {
            $data['message'] = 'Your Record Deleted Successfully';
            $data['data'] = true;
            $data['redirect_url'] = url('employee/employeecustomer/' . $request->mem_id . '/edit?tab=6&active=1');
        } else {
            $data['message'] = 'No Record Found';
            $data['data'] = false;
        }

        return response()->json($data);
    }

    public function getagecompany(Request $request)
    {

        if($request->type == "Bond"){
        $companies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->join('insurance_bond', 'insurance_bond.insurance_id', '=', 'insurancecompany.id')
        ->join('ins_license', 'ins_license.ins_id', '=', 'agent_commission_info.commission_insurance_company')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->where('ins_license.typeofInsurance', 'Bond')
        ->where('insurancecompany.type_of_insurance_company', $request->type)
        ->where('insurance_bond.obilgee_name', $request->ptype)
        ->whereIn('insurancecompany.type', ['Insurance Company Wholesaler', 'Insurance Company Broker'])
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');

        $iccompanies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->join('insurance_bond', 'insurance_bond.insurance_id', '=', 'insurancecompany.id')
        ->join('ins_license', 'ins_license.ins_id', '=', 'agent_commission_info.commission_insurance_company')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->where('ins_license.typeofInsurance', 'Bond')
        ->where('insurancecompany.type_of_insurance_company', $request->type)
        ->where('insurance_bond.obilgee_name', $request->ptype)
        ->where('insurancecompany.type', 'Insurance Company')
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');
        } else if($request->type == "Life-Health"){
        $companies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->join('insurance_helth', 'insurance_helth.insurance_id', '=', 'insurancecompany.id')
        ->join('ins_license', 'ins_license.ins_id', '=', 'agent_commission_info.commission_insurance_company')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->where('ins_license.typeofInsurance', 'Life-Health')
        ->where('insurancecompany.type_of_insurance_company', $request->type)
        ->where('insurance_helth.obilgee_name', $request->ptype)
        ->whereIn('insurancecompany.type', ['Insurance Company Wholesaler', 'Insurance Company Broker'])
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');

        $iccompanies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->join('insurance_helth', 'insurance_helth.insurance_id', '=', 'insurancecompany.id')
        ->join('ins_license', 'ins_license.ins_id', '=', 'agent_commission_info.commission_insurance_company')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->where('ins_license.typeofInsurance', 'Life-Health')
        ->where('insurancecompany.type_of_insurance_company', $request->type)
        ->where('insurance_helth.obilgee_name', $request->ptype)
        ->where('insurancecompany.type', 'Insurance Company')
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');
        } else if($request->type == "Life"){
        $companies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->join('insurance_life', 'insurance_life.insurance_id', '=', 'insurancecompany.id')
        ->join('ins_license', 'ins_license.ins_id', '=', 'agent_commission_info.commission_insurance_company')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->where('ins_license.typeofInsurance', 'Life-Health')
        ->where('insurancecompany.type_of_insurance_company', 'Life-Health')
        ->where('insurance_life.obilgee_name', $request->ptype)
        ->whereIn('insurancecompany.type', ['Insurance Company Wholesaler', 'Insurance Company Broker'])
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');

        $iccompanies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->join('insurance_life', 'insurance_life.insurance_id', '=', 'insurancecompany.id')
        ->join('ins_license', 'ins_license.ins_id', '=', 'agent_commission_info.commission_insurance_company')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->where('ins_license.typeofInsurance', 'Life-Health')
        ->where('insurancecompany.type_of_insurance_company', 'Life-Health')
        ->where('insurance_life.obilgee_name', $request->ptype)
        ->where('insurancecompany.type', 'Insurance Company')
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');
        } else if($request->type == "Annuity"){
        $companies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->join('insurance_annuity', 'insurance_annuity.insurance_id', '=', 'insurancecompany.id')
        ->join('ins_license', 'ins_license.ins_id', '=', 'agent_commission_info.commission_insurance_company')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->where('ins_license.typeofInsurance', 'Annuity')
        ->where('insurancecompany.type_of_insurance_company', 'Annuity')
        ->where('insurance_annuity.obilgee_name', $request->ptype)
        ->whereIn('insurancecompany.type', ['Insurance Company Wholesaler', 'Insurance Company Broker'])
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');

        $iccompanies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->join('insurance_annuity', 'insurance_annuity.insurance_id', '=', 'insurancecompany.id')
        ->join('ins_license', 'ins_license.ins_id', '=', 'agent_commission_info.commission_insurance_company')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->where('ins_license.typeofInsurance', 'Annuity')
        ->where('insurancecompany.type_of_insurance_company', 'Annuity')
        ->where('insurance_annuity.obilgee_name', $request->ptype)
        ->where('insurancecompany.type', 'Insurance Company')
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');
        } else if($request->type == "Personal"){
        $companies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->join('insurance_product', 'insurance_product.insurance_id', '=', 'insurancecompany.id')
        ->join('ins_license', 'ins_license.ins_id', '=', 'agent_commission_info.commission_insurance_company')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->where('ins_license.typeofInsurance', 'Property-Casualty')
        ->where('insurancecompany.type_of_insurance_company', 'Property-Casualty')
        ->where('insurance_product.productname', $request->ptype)
        ->whereIn('insurancecompany.type', ['Insurance Company Wholesaler', 'Insurance Company Broker'])
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');

        $iccompanies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->join('insurance_product', 'insurance_product.insurance_id', '=', 'insurancecompany.id')
        ->join('ins_license', 'ins_license.ins_id', '=', 'agent_commission_info.commission_insurance_company')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->where('ins_license.typeofInsurance', 'Property-Casualty')
        ->where('insurancecompany.type_of_insurance_company', 'Property-Casualty')
        ->where('insurance_product.productname', $request->ptype)
        ->where('insurancecompany.type', 'Insurance Company')
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');
        } else {
        $companies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->whereIn('insurancecompany.type', ['Insurance Company Wholesaler', 'Insurance Company Broker'])
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');

        $iccompanies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->where('insurancecompany.type', 'Insurance Company')
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');
        }

          return response()->json([
            'companies'   => $companies,
            'iccompanies' => $iccompanies
        ]);
    }
 

    public function getinscompany(Request $request)
    {
        if($request->type == "Bond"){
            $companies = DB::table('insurancecompany as ic')
            ->join('ins_commission_info as ici', 'ici.ins_id', '=', 'ic.id')
            ->join('insurancecompany as ic2', 'ic2.id', '=', 'ici.commission_insurance_company')
            ->join('insurance_bond', 'insurance_bond.insurance_id', '=', 'ic2.id')
            ->join('ins_license', 'ins_license.ins_id', '=', 'ici.commission_insurance_company')
            ->where('ins_license.typeofInsurance', 'Bond')
            ->where('ic2.type_of_insurance_company', $request->type)
            ->where('insurance_bond.obilgee_name', $request->ptype)
            ->where('ic.company_name', $request->wholseller)
            ->select('ic2.id', 'ic2.company_name')
            ->get();

        } else if($request->type == "Health"){
            $companies = DB::table('insurancecompany as ic')
            ->join('ins_commission_info as ici', 'ici.ins_id', '=', 'ic.id')
            ->join('insurancecompany as ic2', 'ic2.id', '=', 'ici.commission_insurance_company')
            ->join('insurance_helth', 'insurance_helth.insurance_id', '=', 'ic2.id')
            ->join('ins_license', 'ins_license.ins_id', '=', 'ici.commission_insurance_company')
            ->where('ins_license.typeofInsurance', 'Life-Health')
            ->where('ic2.type_of_insurance_company', 'Life-Health')
            ->where('insurance_helth.obilgee_name', $request->ptype)
            ->where('ic.company_name', $request->wholseller)
            ->select('ic2.id', 'ic2.company_name')
            ->get();
        
        } else if($request->type == "Life"){
            $companies = DB::table('insurancecompany as ic')
            ->join('ins_commission_info as ici', 'ici.ins_id', '=', 'ic.id')
            ->join('insurancecompany as ic2', 'ic2.id', '=', 'ici.commission_insurance_company')
            ->join('insurance_life', 'insurance_life.insurance_id', '=', 'ic2.id')
            ->join('ins_license', 'ins_license.ins_id', '=', 'ici.commission_insurance_company')
            ->where('ins_license.typeofInsurance', 'Life-Health')
            ->where('ic2.type_of_insurance_company', 'Life-Health')
            ->where('insurance_life.obilgee_name', $request->ptype)
            ->where('ic.company_name', $request->wholseller)
            ->select('ic2.id', 'ic2.company_name')
            ->get();
                    
        }  else if($request->type == "Personal"){
            $companies = DB::table('insurancecompany as ic')
                ->join('ins_commission_info as ici', 'ici.ins_id', '=', 'ic.id')
                ->join('insurancecompany as ic2', 'ic2.id', '=', 'ici.commission_insurance_company')
                ->join('insurance_product', 'insurance_product.insurance_id', '=', 'ic2.id')
                ->join('ins_license', 'ins_license.ins_id', '=', 'ici.commission_insurance_company')
                ->where('ins_license.typeofInsurance', 'Property-Casualty')
                ->where('ic2.type_of_insurance_company', 'Property-Casualty')
                ->where('insurance_product.productname', $request->ptype)
                ->where('ic.company_name', $request->wholseller)
                ->select('ic2.id', 'ic2.company_name')
                ->get();
        } else{
        // Fetch Wholesaler Company
        $wholsellercompany = DB::table('insurancecompany')
        // ->where('type', 'Insurance Company Wholesaler')
            ->where('company_name', $request->wholseller)
            ->select('id', 'state')
            ->first();

        if (!$wholsellercompany) {
            return response()->json(['companies' => [], 'message' => 'Wholesaler Company not found']);
        }

        // Fetch Customer Product Name
        $customerss = DB::table('customers')
            ->where('id', $request->member_id)
            ->select('productname')
            ->first();

        if (!$customerss) {
            return response()->json(['companies' => [], 'message' => 'Customer not found']);
        }

        // Fetch Industry Master Data
        $industriesmaster = DB::table('industries_master')
            ->where('name', $customerss->productname)
            ->select('id')
            ->first();

        if (!$industriesmaster) {
            return response()->json(['companies' => [], 'message' => 'Industry Master not found']);
        }

        // Fetch Commission Companies
        $inscompanies = DB::table('ins_commission_info')
            ->where('ins_id', $wholsellercompany->id)->get();

        if ($inscompanies->isEmpty()) {
            return response()->json(['companies' => [], 'message' => 'No Commission Companies found']);
        }

        $companyIds = $inscompanies->pluck('commission_insurance_company')->unique();
        //dd($companyIds);

        // Fetch Products
        $product = DB::table('insurance_product')
            ->whereIn('insurance_id', $companyIds)
            ->where('industry_id', $industriesmaster->id)
            ->select('insurance_id')
            ->get();

        if ($product->isEmpty()) {
            return response()->json(['companies' => [], 'message' => 'No Products found']);
        }

        $productIds = $product->pluck('insurance_id')->unique();

        // Fetch Companies
        $companies = DB::table('insurancecompany')
            ->whereIn('id', $productIds)
            ->select('id', 'company_name')
            ->get();

        if ($companies->isEmpty()) {
            return response()->json(['companies' => [], 'message' => 'No Companies found']);
        }
        }

        return response()->json([
            'companies' => $companies
        ]);
    }


    public function getpri(Request $request)
    {
        // Get the poliid and memberId from the request
    $poliid = $request->input('poliid');
    $memberId = $request->input('memberId'); // You can use memberId if needed for further processing

    // Query the database using poliid and memberId
    $record = DB::table('total_premium')
        ->where('policy_id', $poliid)
        ->where('member_id', $memberId)
        ->orderBy('id', 'desc')
        ->first();
    
    // Check if the record is found
    if ($record) {
        // Return the record as a JSON response
        return response()->json([
            'id' => $record->id,
            'premium_count' => $record->premium_count,
            'tax_count' => $record->tax_count,
            'total_premium_count' => $record->total_premium_count,
            'otherfees' => $record->otherfees,
            'surplus_lines_tax' => $record->surplus_lines_tax,
            'miscfees' => $record->miscfees
        ]);
    } else {
        // If no record is found, return an error message
        return response()->json([
            'error' => 'Record not found'
        ], 404); // 404 Not Found HTTP status
    }
    }
    
    
    /* public function updatepri(Request $request)
{
    //dd($request->all());
    $requestData = $request->all();
   
    $poliid = $requestData['policy_id'];
    $memberId = $requestData['member_id'];
    $premium_count = $requestData['premium_count'];

    $surplus_lines_tax = $requestData['surplus_lines_tax'];
    $otherfees = $requestData['otherfees'];
    $miscfees = $requestData['miscfees'];

    $tax_count = $requestData['tax_count'];
    $total_premium_count =$requestData['total_premium_count'];
    $id = $requestData['id'];

    // Update the record in the database
    $affected = DB::table('total_premium')->where('id',$id)->where('policy_id', $poliid)
        ->update([
            'policy_id' => $poliid,
            'member_id' => $memberId,
            'premium_count' => $premium_count,
            'surplus_lines_tax' => $surplus_lines_tax,
            'otherfees' => $otherfees,
            'miscfees' => $miscfees,
            'tax_count' => $tax_count,
            'total_premium_count' => $total_premium_count,
        ]);
        return response()->json(['status' => 'success', 'message' => 'Record updated successfully.']);
} */

    /* public function addpri(Request $request)
    { 

        // Insert the record into the database
        $premium_count = $request->input('premium_count');
        $tax_count = $request->input('tax_count');
        $total_premium_count = $request->input('total_premium_count');
        $total_surplus_lines_tax = $request->input('surplus_lines_tax');
        $total_otherfees = $request->input('otherfees');
        $total_miscfees = $request->input('miscfees');
        $policy_id = $request->input('c_id');
        $member_id = $request->input('member_id');
        $lastInsertedId = DB::table('total_premium')->insertGetId([
            'premium_count' => $premium_count,
            'tax_count' => $tax_count,
            'total_premium_count' => $total_premium_count,
            'surplus_lines_tax' => $total_surplus_lines_tax,
            'otherfees' => $total_otherfees,
            'miscfees' => $total_miscfees,
            'policy_id' => $policy_id,
            'member_id' => $member_id,
        ]);

        // Respond with a JSON indicating success
        return Response::json(['status' => 'success','id'=>$lastInsertedId]);
    } */

    public function editcomm(Request $request)
{
    $record = DB::table('commercial_industry')->where('id',$request->id)->first();
    return response()->json($record);
}

public function editcommbond(Request $request)
{
    $record = DB::table('commercial_bond')->where('id',$request->id)->first();
    return response()->json($record);
}

public function editcommhealth(Request $request)
{
    $record = DB::table('commercial_health')->where('id',$request->id)->first();
    return response()->json($record);
}
public function editcommlife(Request $request)
{
    $record = DB::table('commercial_life')->where('id',$request->id)->first();
    return response()->json($record);
}
public function editcommannuity(Request $request)
{
    $record = DB::table('commercial_anuity')->where('id',$request->id)->first();
    return response()->json($record);
}
public function editfinance(Request $request)
{
    $record = DB::table('finance_comm')->where('id',$request->id)->first();
    return response()->json($record);
}

public function editfinancedata(Request $request)
    {
         $returnValue = DB::table('finance_comm')
            ->where('id', $request->id)
            ->update([    
                'finance' => $request->finance,
                'policy_premium' => $request->policy_premium,
                'total_primefine' => $request->total_primefine,
                'down_payment' => $request->down_payment,
                'finance_amount' => $request->finance_amount,
                'how_many_payment' => $request->how_many_payment,
                'interest_rate' => $request->interest_rate,
                'monthly_payment' => $request->monthly_payment,
                'date_finance'=> $request->date_finance,
            ]); 

            return response()->json([
                'success' => true,
                'redirect_url' => url('employee/employeecustomer/' . $request['member_id'] . '?tab=11&active=1'),
                'message' => 'Add successfully.'
                ]);
    
    }


    public function deletefinnins(Request $request)
    {
         $returnValue = DB::table('finance_comm')->where('id',$request->id)->delete(); 
         $data = [];

         $data['message'] = 'Your Record Delete Successfully';

         $data['data'] = true;

        return response()->json($data);
    }

    public function editCustomercommhealth(Request $request)
    {

        $id = $request->id;

        $updateIndustry = DB::table('commercial_health')
            ->where('id', $id)
            ->update([    
                'effective_date' => $request->date,
                'agenthealth' => $request->agenthealth,
                'ins_company' => $request->inscompany,
                'policy_amount' => $request->policy_amount,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number
            ]);
        
        $existing = DB::table('total_premium')
            ->where('policy_id', $id)
            ->where('member_id', $request->member_id)
            ->orderBy('id', 'desc')
            ->first();
        
        if ($existing) {
        if($request->premium_count == "" && $request->tax_count == "" && $request->surplus_lines_tax == "" && $request->otherfees == "" && $request->miscfees == ""){
        } else{
            DB::table('total_premium')
                ->where('id', $existing->id)
                ->update([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                ]);
        }
            $lastUpdatedId = $existing->id;
        } else {
            $lastUpdatedId = DB::table('total_premium')->insertGetId([
                'premium_count' => $request->premium_count,
                'tax_count' => $request->tax_count,
                'total_premium_count' => $request->totalprime,
                'surplus_lines_tax' => $request->surplus_lines_tax,
                'otherfees' => $request->otherfees,
                'miscfees' => $request->miscfees,
                'policy_id' => $id,
                'member_id' => $request->member_id,
            ]);
        }

        if($request->policystatus == 'Cancel'){
            DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete();   
        }
            
            return response()->json([
                'success' => true,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id . '/edit?tab=10&active=1'),
                'message' => 'Add successfully.'
                ]);
    }

    public function editCustomercommlife(Request $request)
    {

        $id = $request->id;

        $updateIndustry = DB::table('commercial_life')
            ->where('id', $id)
            ->update([    
                'effective_date' => $request->date,
                'agentlife' => $request->agentlife,
                'ins_company' => $request->inscompany,
                'policy_amount' => $request->policy_amount,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number
            ]);
        
        $existing = DB::table('total_premium')
            ->where('policy_id', $id)
            ->where('member_id', $request->member_id)
            ->orderBy('id', 'desc')
            ->first();
        
        if ($existing) {
        if($request->premium_count == "" && $request->tax_count == "" && $request->surplus_lines_tax == "" && $request->otherfees == "" && $request->miscfees == ""){
        } else{
            DB::table('total_premium')
                ->where('id', $existing->id)
                ->update([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                ]);
        }
            $lastUpdatedId = $existing->id;
        } else {
            $lastUpdatedId = DB::table('total_premium')->insertGetId([
                'premium_count' => $request->premium_count,
                'tax_count' => $request->tax_count,
                'total_premium_count' => $request->totalprime,
                'surplus_lines_tax' => $request->surplus_lines_tax,
                'otherfees' => $request->otherfees,
                'miscfees' => $request->miscfees,
                'policy_id' => $id,
                'member_id' => $request->member_id,
            ]);
        }

        if($request->policystatus == 'Cancel'){
            DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete();   
        }
            
            return response()->json([
                'success' => true,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id . '/edit?tab=7&active=1'),
                'message' => 'Edit successfully.'
                ]);
    }
     public function editCustomercommannuity(Request $request)
    {

        $id = $request->id;

        $updateIndustry = DB::table('commercial_anuity')
            ->where('id', $id)
            ->update([    
                'effective_date' => $request->date,
                'agentlife' => $request->agentlife,
                'ins_company' => $request->inscompany,
                'policy_amount' => $request->policy_amount,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'policy_number' => $request->policy_number,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
            ]);
        
        $existing = DB::table('total_premium')
            ->where('policy_id', $id)
            ->where('member_id', $request->member_id)
            ->orderBy('id', 'desc')
            ->first();
        
        if ($existing) {
        if($request->premium_count == "" && $request->tax_count == "" && $request->surplus_lines_tax == "" && $request->otherfees == "" && $request->miscfees == ""){
        } else{
            DB::table('total_premium')
                ->where('id', $existing->id)
                ->update([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                ]);
        }
            $lastUpdatedId = $existing->id;
        } else {
            $lastUpdatedId = DB::table('total_premium')->insertGetId([
                'premium_count' => $request->premium_count,
                'tax_count' => $request->tax_count,
                'total_premium_count' => $request->totalprime,
                'surplus_lines_tax' => $request->surplus_lines_tax,
                'otherfees' => $request->otherfees,
                'miscfees' => $request->miscfees,
                'policy_id' => $id,
                'member_id' => $request->member_id,
            ]);
        }

        if($request->policystatus == 'Cancel'){
            DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete();   
        }
            
            return response()->json([
                'success' => true,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id . '/edit?tab=8&active=1'),
                'message' => 'Edit successfully.'
                ]);
    }
    public function renewCustomercommhealth(Request $request)
    {
         $id = DB::table('commercial_health')
            ->insertGetId([    
                'effective_date' => $request->date,
                'agenthealth' => $request->agenthealth,
                'policy_amount' => $request->policy_amount,
                'ins_company' => $request->inscompany,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'comm_id' => $request->id,   
                'member_id' => $request->member_id,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number
            ]); 

            echo $id; 

            DB::table('warning_productrenewal')
                ->where('date', $request->date)
                ->where('mem_id', $request->member_id)
                ->delete();

            DB::table('notification_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            DB::table('reminder_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;
           
            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Health',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Health',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Health',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Health',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

               
                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }
            }

            if($request->policystatus == 'Cancel'){
                DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete();   
            }

            return response()->json([
                'success' => true,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id . '?tab=10&active=1'),
                'message' => 'Add successfully.'
                ]);
    
    }

    public function renewCustomercommlife(Request $request)
    {

         $id = DB::table('commercial_life')
            ->insertGetId([    
                'effective_date' => $request->date,
                'agentlife' => $request->agentlife,
                'policy_amount' => $request->policy_amount,
                'ins_company' => $request->inscompany,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'comm_id' => $request->id,   
                'member_id' => $request->member_id,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number
            ]); 

            echo $id; 

            DB::table('warning_productrenewal')
                ->where('date', $request->date)
                ->where('mem_id', $request->member_id)
                ->delete();

            DB::table('notification_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            DB::table('reminder_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;
           
            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

               
                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }
            }

            if($request->policystatus == 'Cancel'){
                DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete();   
            }

            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('employee/employeecustomer/' . $request['member_id'] . '/edit?tab=7&active=1'),
                'message' => 'Renewal successfully.'
                ]);
    
    }
     public function renewCustomercommannuity(Request $request)
    {
         $id = DB::table('commercial_anuity')
            ->insertGetId([    
                'effective_date' => $request->date,
                'agentlife' => $request->agentlife,
                'policy_amount' => $request->policy_amount,
                'ins_company' => $request->inscompany,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'comm_id' => $request->id,   
                'member_id' => $request->member_id,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'policy_number' => $request->policy_number
            ]); 

            echo $id; 

            DB::table('warning_productrenewal')
                ->where('date', $request->date)
                ->where('mem_id', $request->member_id)
                ->delete();

            DB::table('notification_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            DB::table('reminder_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;
           
            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

               
                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }
            }

            if($request->policystatus == 'Cancel'){
                DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete();   
            }

            if ($isPast) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '2']);
            } else if ($diffDays <= 2) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '4']);
            } else if ($diffDays > 2 && $diffDays <= 10) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '5']);
            } else if ($diffDays > 10 && $diffDays <= 30) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '6']);
            } else {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '1']);
            }

            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('employee/employeecustomer/' . $request['member_id'] . '/edit?tab=8&active=1'),
                'message' => 'Renewal successfully.'
                ]);
    
    }
    public function addfinancedata(Request $request)
    {
         $returnValue = DB::table('finance_comm')
    
            ->insert([    
                'comm_id' => $request->id,    
                'finance' => $request->finance,
                'policy_premium' => $request->policy_premium,
                'total_primefine' => $request->total_primefine,
                'down_payment' => $request->down_payment,
                'finance_amount' => $request->finance_amount,
                'how_many_payment' => $request->how_many_payment,
                'interest_rate' => $request->interest_rate,
                'monthly_payment' => $request->monthly_payment,
                'date_finance'=> $request->date_finance,
                'member_id'=> $request->member_id,
                'policy_id'=> $request->policy_id,
    
            ]); 

            return response()->json([
                'success' => true,
                'redirect_url' => url('employee/employeecustomer/' . $request['member_id'] . '?tab=11&active=1'),
                'message' => 'Add successfully.'
                ]);
    
    }

    public function addupdatetechinfo(Request $request)
    {

        $existing = DB::table('product_customerinfo')
        ->where('c_id', $request->memberid)
        ->first();

        if ($existing) {
            // Update the existing record
            DB::table('product_customerinfo')
                ->where('c_id', $request->memberid)
                ->update([
                    'add1' => $request->physical_1,
                    'add2' => $request->physical_2,
                    'business_status' => $request->business_status,
                    'business_date' => $request->business_date,
                    'city' => $request->physical_city,
                    'state' => $request->physical_state,
                    'zip' => $request->physical_zip,
                    'Samadd1' => $request->Samadd1,
                ]);
        } else {
            // Insert a new record
            DB::table('product_customerinfo')
                ->insert([
                    'c_id' => $request->memberid,
                    'add1' => $request->physical_1,
                    'add2' => $request->physical_2,
                    'city' => $request->physical_city,
                    'business_status' => $request->business_status,
                    'business_date' => $request->business_date,
                    'state' => $request->physical_state,
                    'zip' => $request->physical_zip,
                    'Samadd1' => $request->Samadd1,
                ]);
        }

        return redirect('employee/emplcustomeredit/' . $request->memberid . '?tab=5')
       ->with('success', 'Data saved successfully.');
    }

    public function duestatusemp(Request $request)
    {

         $returnValue = DB::table('customers')
            ->where('id', $request->id)
            ->update([    
                'status' => $request->adminstatuss,
            ]); 

            if ($request->tab == 5) {
                return redirect('employee/employeecustomer/' . $request->customerid . 'edit?tab=2')
                    ->with('success', 'Successfully updated Customer');
            }
    }

    public function getcountycodeemp(Request $request)

    {
        $data = taxstate::select('countycode','id')->where('county',$request->id)->take(1000)->get();

        return response()->json($data);  

    }

    public function addCustomerbond(Request $request)
    {
        //dd($request->all());
         $id = DB::table('commercial_bond')
    
            ->insertGetId([    
                'comm_id' => $request->id,    
                'effective_date' => $request->date,
                'ins_company' => $request->inscompany,
                'agentbond'  => $request->agentbond,
                'policy_amount' => $request->policy_amount,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'member_id' => $request->member_id,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number,

            ]); 

            echo $id; 
        
            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;

            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Bond',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                        'premium_count' => $request->premium_count,
                        'tax_count' => $request->tax_count,
                        'total_premium_count' => $request->totalprime,
                        'surplus_lines_tax' => $request->surplus_lines_tax,
                        'otherfees' => $request->otherfees,
                        'miscfees' => $request->miscfees,
                        'policy_id' => $id,
                        'member_id' => $request->member_id,
                    ]);

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Bond',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Bond',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
            } else {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Bond',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
            }

            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id. '/edit?tab=12&active=1'),
                'message' => 'Add successfully.'
                ]);
    }

    public function addCustomerhealth(Request $request)
    {
        //dd($request->all());
         $id = DB::table('commercial_health')
    
            ->insertGetId([    
                'comm_id' => $request->id,    
                'policy_amount' => $request->policy_amount,
                'effective_date' => $request->date,
                'agenthealth' => $request->agenthealth,
                'ins_company' => $request->inscompany,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'member_id' => $request->member_id,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number,

            ]); 

            echo $id; 
        
            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;

            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Health',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                        'premium_count' => $request->premium_count,
                        'tax_count' => $request->tax_count,
                        'total_premium_count' => $request->totalprime,
                        'surplus_lines_tax' => $request->surplus_lines_tax,
                        'otherfees' => $request->otherfees,
                        'miscfees' => $request->miscfees,
                        'policy_id' => $id,
                        'member_id' => $request->member_id,
                    ]);

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Health',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Health',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
            } else {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Health',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
            }

            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id. '/edit?tab=10&active=1'),
                'message' => 'Add successfully.'
                ]);
    }

    public function addCustomerlife(Request $request)
    {
        //dd($request->all());
         $id = DB::table('commercial_life')
    
            ->insertGetId([    
                'comm_id' => $request->id,    
                'policy_amount' => $request->policy_amount,
                'effective_date' => $request->date,
                'agentlife' => $request->agentlife,
                'ins_company' => $request->inscompany,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'member_id' => $request->member_id,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number,

            ]); 

            echo $id; 
        
            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;

            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                        'premium_count' => $request->premium_count,
                        'tax_count' => $request->tax_count,
                        'total_premium_count' => $request->totalprime,
                        'surplus_lines_tax' => $request->surplus_lines_tax,
                        'otherfees' => $request->otherfees,
                        'miscfees' => $request->miscfees,
                        'policy_id' => $id,
                        'member_id' => $request->member_id,
                    ]);

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
            } else {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Life',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
            }

            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id. '/edit?tab=7&active=1'),
                'message' => 'Add successfully.'
                ]);
    }
      public function addCustomerannuity(Request $request)
    {
      
         $id = DB::table('commercial_anuity')
    
            ->insertGetId([    
                'comm_id' => $request->id,    
                'policy_amount' => $request->policy_amount,
                'effective_date' => $request->date,
                'agentlife' => $request->agentlife,
                'ins_company' => $request->inscompany,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'member_id' => $request->member_id,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'policy_number' => $request->policy_number,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,

            ]); 

            echo $id; 
        
            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;

            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Annuity',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                        'premium_count' => $request->premium_count,
                        'tax_count' => $request->tax_count,
                        'total_premium_count' => $request->totalprime,
                        'surplus_lines_tax' => $request->surplus_lines_tax,
                        'otherfees' => $request->otherfees,
                        'miscfees' => $request->miscfees,
                        'policy_id' => $id,
                        'member_id' => $request->member_id,
                    ]);

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Annuity',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Annuity',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
            } else {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Annuity',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
            }

            if ($isPast) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '2']);
            } else if ($diffDays <= 2) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '4']);
            } else if ($diffDays > 2 && $diffDays <= 10) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '5']);
            } else if ($diffDays > 10 && $diffDays <= 30) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '6']);
            } else {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '1']);
            }

            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id. '/edit?tab=8&active=1'),
                'message' => 'Add successfully.'
                ]);
    }
    public function editCustomercommbond(Request $request)
    {

        //dd($request->all());
       $id = $request->id;

        $updateIndustry = DB::table('commercial_bond')
            ->where('id', $id)
            ->update([    
                'effective_date' => $request->date,
                'ins_company' => $request->inscompany,
                'agentbond'  => $request->agentbond,
                'policy_amount' => $request->policy_amount,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number,
                'canceldate' => $request->canceldate
            ]);
        
        $existing = DB::table('total_premium')
            ->where('policy_id', $id)
            ->where('member_id', $request->member_id)
            ->orderBy('id', 'desc')
            ->first();
        
        if ($existing) {
        if($request->premium_count == "" && $request->tax_count == "" && $request->surplus_lines_tax == "" && $request->otherfees == "" && $request->miscfees == ""){
        } else{
            DB::table('total_premium')
                ->where('id', $existing->id)
                ->update([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                ]);
        }
            $lastUpdatedId = $existing->id;
        } else {
            $lastUpdatedId = DB::table('total_premium')->insertGetId([
                'premium_count' => $request->premium_count,
                'tax_count' => $request->tax_count,
                'total_premium_count' => $request->totalprime,
                'surplus_lines_tax' => $request->surplus_lines_tax,
                'otherfees' => $request->otherfees,
                'miscfees' => $request->miscfees,
                'policy_id' => $id,
                'member_id' => $request->member_id,
            ]);
        }

        if($request->policystatus == 'Cancel'){
            DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete();   
        }
            
            return response()->json([
                'success' => true,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id . '/edit?tab=12&active=1'),
                'message' => 'Edit successfully.'
                ]);
    }

    public function renewCustomercommbond(Request $request)
    {
         $id = DB::table('commercial_bond')
            ->insertGetId([    
                'effective_date' => $request->date,
                'ins_company' => $request->inscompany,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'agentbond'  => $request->agentbond,
                'policy_amount' => $request->policy_amount,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'comm_id' => $request->id,   
                'member_id' => $request->member_id,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number,
                'canceldate' => $request->canceldate
            ]); 

            echo $id; 

            DB::table('warning_productrenewal')
                ->where('date', $request->date)
                ->where('mem_id', $request->member_id)
                ->delete();

            DB::table('notification_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            DB::table('reminder_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;
           
            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Bond',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Bond',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Bond',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Bond',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

               
                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }
            }

            if($request->policystatus == 'Cancel'){
                DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete();   
            }
        
                 return response()->json([
                'success' => true,
                'redirect_url' => url('employee/employeecustomer/' . $request->member_id . '/edit?tab=12&active=1'),
                'message' => 'Renew successfully.'
                ]);
    
    }

    public function deletebondtype(Request $request)
{
    $record = DB::table('commercial_bond')->where('member_id', $request->mem_id)->count();

    if ($record == 1) {
        DB::table('warning_productrenewal')->where(['ins_id' => $request->ins, 'mem_id' => $request->mem_id])->delete();
        DB::table('notification_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
        DB::table('reminder_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
    } else {
        $today = new \DateTime(date('m/d/Y'));
        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $request->date);

        if ($expiryDateTime === false) {
            return response()->json(['message' => 'Invalid Date Format', 'data' => false]);
        }

        $isPast = $expiryDateTime < $today;
        $diffDays = $today->diff($expiryDateTime)->days;

        $updateData = [
            'date' => $request->date,
            'policy_id' => $request->id,
            'mem_id' => $request->mem_id,
            'ins_id' => $request->ins,
            'type' => 'Bond'
        ];

        $updateDatas = [
            'date' => $request->date,
            'policy_id' => $request->id,
            'member_id' => $request->mem_id,
            'ins_id' => $request->ins,
            'type' => 'Bond'
        ];

        if ($isPast || $diffDays <= 2) {
            DB::table('warning_productrenewal')->where(['ins_id' => $request->ins, 'mem_id' => $request->mem_id])->delete();
            DB::table('warning_productrenewal')->insert($updateData);
        } elseif ($diffDays > 2 && $diffDays <= 10) {
            DB::table('notification_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
            DB::table('notification_productrenewal')->insert($updateDatas);
        } elseif ($diffDays > 10 && $diffDays <= 30) {
            DB::table('reminder_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
            DB::table('reminder_productrenewal')->insert($updateDatas);
        }
    }
    // Delete from commercial_bond table
    $returnValue = DB::table('commercial_bond')->where('id', $request->id)->delete();

    if ($returnValue) {
        $data['message'] = 'Your Record Deleted Successfully';
        $data['data'] = true;
        $data['redirect_url'] = url('employee/employeecustomer/' . $request->mem_id . '/edit?tab=12&active=1');
    } else {
        $data['message'] = 'No Record Found';
        $data['data'] = false;
    }
    
    return response()->json($data);
    
}

public function getgivetoclientletter(Request $request)
{

    $aggrement = DB::table('forms')->where('id', $request->givetoclientid)->first();

    $clientdetail = DB::table('agents')->where('id', $request->agentid)->first();

    $agentname = DB::table('customers')->where('id', $request->member_id)->first();

    
    $companyname = $clientdetail->company_name;
    $phonenumber = $clientdetail->basic_telephone1;
    $faxnumber =   $clientdetail->basic_fax;
    $emailname =   $clientdetail->email;

    $memberdetails =   $agentname->address;
    
    $membername = $clientdetail->fname . ' ' . $clientdetail->mname . ' ' . $clientdetail->lname;

    $agentname = $agentname->fname . ' ' . $clientdetail->mname . ' ' . $clientdetail->lname;

    /* $currentdate = Carbon::now()->toDateString(); */
    $currentdate = date('m-d-Y');

    $str =  $aggrement->description;

    if ($str != '') {

        $array_values = array($companyname ,$phonenumber ,$faxnumber ,$emailname, $membername, $agentname ,$memberdetails, $currentdate);

        $arr = array("{(company)}", "{(mobileno)}", "{(faxno)}", "{(emailnam)}", "{(membernam)}", "{(agentnam)}", "{(memaddress)}", "{{tdate}}");

        $new = '';



        for ($i = 0; $i < count($arr); $i++) {

            if ($i == 0) {

                $new = str_replace($arr[$i], $array_values[$i], $str);
            } else {

                $new = str_replace($arr[$i], $array_values[$i], $new);
            }
        }



        $file = $new;
        

        $data = array('file' => $file, 'doctype' => 'content');
    
    }

    if (!$aggrement) {
        return response()->json(['description' => 'No description available'], 404);
    }

    return response()->json($data);
}

public function sendemailtoclientform(Request $request)
{

    //echo "<pre>";print_r($_GET);die;

  

    $aggrement = DB::table('forms')->where('id', $request->form_name)->first();
    $clientdetail = DB::table('agents')->where('id', $request->agentid)->first();

    $agentname = DB::table('customers')->where('id', $request->member_id)->first();
    
    $companyname = $clientdetail->company_name;
    $phonenumber = $clientdetail->basic_telephone1;
    $faxnumber =   $clientdetail->basic_fax;
    $emailname =   $clientdetail->email;

    $memberdetails =   $agentname->address ?? '';
    
    $membername = $clientdetail->fname . ' ' . $clientdetail->mname . ' ' . $clientdetail->lname;

    $agentname = $agentname->fname ?? '' . ' ' . $clientdetail->mname ?? '' . ' ' . $clientdetail->lname ?? '';

    /* $currentdate = Carbon::now()->toDateString(); */
    $currentdate = date('m-d-Y');

    $str =  $aggrement->description;

    if ($str != '') {

        $array_values = array($companyname ,$phonenumber ,$faxnumber ,$emailname, $membername, $agentname ,$memberdetails, $currentdate);

        $arr = array("{(company)}", "{(mobileno)}", "{(faxno)}", "{(emailnam)}", "{(membernam)}", "{(agentnam)}", "{(memaddress)}", "{{tdate}}");

        $new = '';

        for ($i = 0; $i < count($arr); $i++) {

            if ($i == 0) {

                $new = str_replace($arr[$i], $array_values[$i], $str);
            } else {

                $new = str_replace($arr[$i], $array_values[$i], $new);
            }
        }

        $file = $new;

    $data = array('file' => $file, 'doctype' => 'content');
    
    }

    $logoPath = tempnam(sys_get_temp_dir(), 'logo_') . '.png';
file_put_contents($logoPath, Storage::disk('s3')->get('public_main/admincss/img/logo.png'));

$datetime = date('m/d/Y H:i:s');

require base_path('storage/app/public/libs/fdpf/fpdf.php');

$pdf = new \FPDF();
$pdf->AddPage();
$pdf->Image($logoPath, 80, 10, 50);
$pdf->Ln(0);

$pdf->SetFont('Arial', 'B', 16);

$cleanedContent = trim(strip_tags($file));
$cleanedContent = str_replace('&nbsp;', ' ', $cleanedContent);
$cleanedContent = str_replace('Â', '', $cleanedContent);
$cleanedContent = utf8_decode($cleanedContent);

$pdf->SetFont('Arial', '', 12);
$pdf->SetY($pdf->GetY() + 5);

$pdf->MultiCell(0, 8, $cleanedContent);

$pdf->Cell(0, 8, $file);

$pdfFilename = time() . 'form.pdf';

s3_upload(
    $pdf->Output('S'),
    'internal/adminupload',
    's3',
    $pdfFilename
);

@unlink($logoPath);

if ($request->type == 'Comm') {

    DB::table('commercial_industry')
        ->where('id', $request->policyfile)
        ->update([
            'policyfile' => $pdfFilename
        ]);

} else if ($request->type == 'Bond') {

    DB::table('commercial_bond')
        ->where('id', $request->policyfile)
        ->update([
            'policyfile' => $pdfFilename
        ]);

} else if ($request->type == 'Health') {

    DB::table('commercial_health')
        ->where('id', $request->policyfile)
        ->update([
            'policyfile' => $pdfFilename
        ]);

} else if ($request->type == 'Life') {

    DB::table('commercial_life')
        ->where('id', $request->policyfile)
        ->update([
            'policyfile' => $pdfFilename
        ]);
}

return redirect()->back()->with('success', 'Data saved successfully.');
}

public function getHealthProducts(Request $request)
    {
        $selectedHealthCategoryId = $request->input('productty');

        $products = Product::where('producttype', 'Health')
                    ->where('product_subtype', $selectedHealthCategoryId)
                    ->whereNotNull('product_subtype')
                    ->get();
    
        return response()->json($products);
       
    }
    public function getLifeProducts(Request $request)
    {
        $selectedLifehId = $request->input('productty');

        $products = DB::table('productcategories')
                    ->where('product_id', $selectedLifehId)
                    ->get();
    
        return response()->json($products);
       
    }
    public function getagentbond(Request $request)
    {

        $companies = DB::table('Agencyagent')->where('agency_id',$request->agentt)->get();

        return response()->json($companies);
    }
    public function empgetagentbond(Request $request)
    {

        $companies = DB::table('Agencyagent')->where('agency_id',$request->agentt)->get();

        return response()->json($companies);
    }
    public function addCustomerpersonalindustry(Request $request)
    {
        //dd($request->all());
         $id = DB::table('personal_industry')
    
            ->insertGetId([    
                'comm_id' => $request->id,    
                'effective_date' => $request->date,
                'policy_amount' => $request->policy_amount,
                'agentpersonal' => $request->agentpersonal,
                'ins_company' => $request->inscompany,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'member_id' => $request->member_id,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'policy_number' => $request->policy_number,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,

            ]); 

            echo $id; 
        
            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;

            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Personal',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                        'premium_count' => $request->premium_count,
                        'tax_count' => $request->tax_count,
                        'total_premium_count' => $request->totalprime,
                        'surplus_lines_tax' => $request->surplus_lines_tax,
                        'otherfees' => $request->otherfees,
                        'miscfees' => $request->miscfees,
                        'policy_id' => $id,
                        'member_id' => $request->member_id,
                    ]);

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Personal',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Personal',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
            } else {
                if($request->policystatus == "Cancel"){
                } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Personal',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);
                }

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
            }

            if ($isPast) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '2']);
            } else if ($diffDays <= 2) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '4']);
            } else if ($diffDays > 2 && $diffDays <= 10) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '5']);
            } else if ($diffDays > 10 && $diffDays <= 30) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '6']);
            } else {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '1']);
            }


            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('employee/customer/' . $request->member_id. '/edit?tab=6&active=1'),
                'message' => 'Add successfully.'
                ]);

    }
    public function empeditpersonal(Request $request)
{
    $record = DB::table('personal_industry')->where('id',$request->id)->first();
    return response()->json($record);
}
 public function editCustomerpersonalindustry(Request $request)
    {

        //dd($request->all());
        $id = $request->id;

        $updateIndustry = DB::table('personal_industry')
            ->where('id', $id)
            ->update([    
                'effective_date' => $request->date,
                'policy_amount' => $request->policy_amount,
                'ins_company' => $request->inscompany,
                'agentpersonal' => $request->agentpersonal,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'policy_number' => $request->policy_number,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'canceldate' => $request->canceldate,
            ]);
        
        $existing = DB::table('total_premium')
            ->where('policy_id', $id)
            ->where('member_id', $request->member_id)
            ->orderBy('id', 'desc') 
            ->first();
        
        if ($existing) {
        if($request->premium_count == "" && $request->tax_count == "" && $request->surplus_lines_tax == "" && $request->otherfees == "" && $request->miscfees == ""){
        } else{
            DB::table('total_premium')
                ->where('id', $existing->id)
                ->update([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                ]);
        }
            $lastUpdatedId = $existing->id;
        } else {
            $lastUpdatedId = DB::table('total_premium')->insertGetId([
                'premium_count' => $request->premium_count,
                'tax_count' => $request->tax_count,
                'total_premium_count' => $request->totalprime,
                'surplus_lines_tax' => $request->surplus_lines_tax,
                'otherfees' => $request->otherfees,
                'miscfees' => $request->miscfees,
                'policy_id' => $id,
                'member_id' => $request->member_id,
            ]);
        }

        if($request->policystatus == 'Cancel'){
            DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete(); 
            DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('date',$request->expirydate)->delete();   
        }
            
            return response()->json([
                'success' => true,
                'redirect_url' => url('employee/emplcustomeredit/' . $request->member_id),
                'message' => 'Edit successfully.'
                ]);
    } 
    public function deletepersonaltype(Request $request)
{
    $record = DB::table('personal_industry')->where('comm_id', $request->ins)->where('member_id', $request->mem_id)->count();

    if ($record == 1) {
        DB::table('warning_productrenewal')->where(['ins_id' => $request->ins, 'mem_id' => $request->mem_id])->delete();
        DB::table('notification_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
        DB::table('reminder_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
    } else {
        $today = new \DateTime(date('m/d/Y'));
        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $request->date);

        if ($expiryDateTime === false) {
            return response()->json(['message' => 'Invalid Date Format', 'data' => false]);
        }

        $isPast = $expiryDateTime < $today;
        $diffDays = $today->diff($expiryDateTime)->days;

        $updateData = [
            'date' => $request->date,
            'policy_id' => $request->id,
            'mem_id' => $request->mem_id,
            'ins_id' => $request->ins,
            'type' => 'Personal'
        ];

        $updateDatas = [
            'date' => $request->date,
            'policy_id' => $request->id,
            'member_id' => $request->mem_id,
            'ins_id' => $request->ins,
            'type' => 'Personal'
        ];

        if ($isPast || $diffDays <= 2) {
            DB::table('warning_productrenewal')->where(['ins_id' => $request->ins, 'mem_id' => $request->mem_id])->delete();
            DB::table('warning_productrenewal')->insert($updateData);
        } elseif ($diffDays > 2 && $diffDays <= 10) {
            DB::table('notification_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
            DB::table('notification_productrenewal')->insert($updateDatas);
        } elseif ($diffDays > 10 && $diffDays <= 30) {
            DB::table('reminder_productrenewal')->where(['ins_id' => $request->ins, 'member_id' => $request->mem_id])->delete();
            DB::table('reminder_productrenewal')->insert($updateDatas);
        }
    }
    // Delete from personal_industry table
    $returnValue = DB::table('personal_industry')->where('id', $request->id)->delete();

    if ($returnValue) {
        $data['message'] = 'Your Record Deleted Successfully';
        $data['data'] = true;
        $data['redirect_url'] = url('employee/emplcustomeredit/' . $request->mem_id);
    } else {
        $data['message'] = 'No Record Found';
        $data['data'] = false;
    }
    
    return response()->json($data);
    
}
public function renewCustomerpersonalindustry(Request $request)
    {
         $id = DB::table('personal_industry')
            ->insertGetId([    
                'effective_date' => $request->date,
                'ins_company' => $request->inscompany,
                'agentpersonal' => $request->agentpersonal,
                'policy_amount' => $request->policy_amount,
                'wholseller' => $request->wholseller,
                'total_prime' => $request->totalprime,
                'payment_method' => $request->payment_method,
                'note' => $request->notes,
                'agent' => $request->agent,
                'expiry_date'=> $request->expirydate,
                'transaction'=> $request->transaction,
                'priority'=> $request->piority,
                'comm_id' => $request->id,   
                'member_id' => $request->member_id,
                'clientcc'=> $request->clientcc,
                'dmicc'=> $request->dmicc,
                'policy'=> $request->policy,
                'declaration'=> $request->declaration,
                'transactiondate' => $request->transactiondate,
                'policystatus' => $request->policystatus,
                'policy_number' => $request->policy_number,
                'canceldate' => $request->canceldate,
            ]); 

            echo $id; 

            DB::table('warning_productrenewal')
                ->where('date', $request->date)
                ->where('mem_id', $request->member_id)
                ->delete();

            DB::table('notification_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            DB::table('reminder_productrenewal')
                ->where('date', $request->date)
                ->where('member_id', $request->member_id)
                ->delete();

            $expiryDateTime = DateTime::createFromFormat('m/d/Y', $request->expirydate, new \DateTimeZone('Asia/Kolkata'));

            $expiryDateTime->setTime(0, 0, 0); // Set expiry date time to 00:00
            $today = new DateTime('now', new \DateTimeZone('Asia/Kolkata')); // Get today's date
            $today->setTime(0, 0, 0); // Set today's time to 00:00

            // Calculate if expiry date is in the past
            $isPast = $expiryDateTime < $today;
           
            // Calculate the difference in days
            $diffDays = $today->diff($expiryDateTime)->days;

            if ($isPast || $diffDays <= 2) {
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Personal',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 2 && $diffDays <= 10) {
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Personal',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Personal',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }

            } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Personal',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

               
                $existing = DB::table('total_premium')
                    ->where('total_premium_count', $request->totalprime)
                    ->where('member_id', $request->member_id)
                    ->first();
                
                if ($existing) {
                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $existing->premium_count,
                    'tax_count' => $existing->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $existing->surplus_lines_tax,
                    'otherfees' => $existing->otherfees,
                    'miscfees' => $existing->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                ]);
                } else {
                    $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->totalprime,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $id,
                    'member_id' => $request->member_id,
                    ]);
                }
            }

            if($request->policystatus == 'Cancel'){
                DB::table('warning_productrenewal')->where('mem_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('reminder_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete(); 
                DB::table('notification_productrenewal')->where('member_id',$request->member_id)->where('policy_id',$id)->where('ins_id',$request->id)->delete();   
            }

            if ($isPast) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '2']);
            } else if ($diffDays <= 2) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '4']);
            } else if ($diffDays > 2 && $diffDays <= 10) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '5']);
            } else if ($diffDays > 10 && $diffDays <= 30) {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '6']);
            } else {
                DB::table('customers')->where('id', $request->member_id)->update(['policy_status' => '1']);
            }

            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('employee/emplcustomeredit/' . $request['member_id']),
                'message' => 'Renewal successfully.'
                ]);
    
    }



}

