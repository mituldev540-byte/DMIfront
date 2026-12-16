<?php



namespace App\Http\Controllers\admin;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\customer;
use App\Models\leadprospact;
use Illuminate\Support\Facades\DB;
 
use Illuminate\Support\Facades\Auth;
use Mail;

class AdminagentLeadprospactController extends Controller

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
       // $leadprospact = leadprospact::All();
       
        $agentleadprospact = leadprospact::where('type', 'Agent')->get();
        $agentleadprospactactive = leadprospact::where('type', 'Agency')->get();
        $agentleadprospactall = leadprospact::where('user_type', 'Agent')->get();
        $agentleadprospactactive = leadprospact::where('user_type', 'Agent')->where('status','1')->get();
        $agentleadprospactinactive = leadprospact::where('user_type', 'Agent')->where('status','0')->get();
        return view('Mohan-BA-Admin/agentleadprospact/index',compact('agentleadprospact','agentleadprospactactive','agentleadprospactall','agentleadprospactactive','agentleadprospactinactive'));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        return view('/Mohan-BA-Admin/agentleadprospact/create');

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

$customerid=DB::table('tbl_lead')->where('type',$request->businesstype)->orderBy('id','desc')->first();
        $year=date("y");
        if(!empty($customerid))

        {

            if($request->businesstype=='Agent')
            {
                  $cuscode=explode('-',$customerid->lead_no);
      
                  $yearvalue =$cuscode[2];
       
                  $lead_id='A'.'-'.$year.'-'.str_pad($yearvalue + 1, 5, 0, STR_PAD_LEFT);

            }
            else
            {
                  $cuscode=explode('-',$customerid->lead_no);
                  $yearvalue =$cuscode[2];
                  $lead_id='Ag'.'-'.$year.'-'.str_pad($yearvalue + 1, 5, 0, STR_PAD_LEFT);

            }

        }
        else
        {
            if($request->businesstype=='Agent')
            {
                $lead_id='A'.'-'.$year.'-'.'00001';
            }
            else
            {
                $lead_id='Ag'.'-'.$year.'-'.'00001';
            }

        }

        $leadprospact = new leadprospact;

        //$leadprospact->filename = $cus_id;

        //$leadprospact->position = $request->position;

        $leadprospact->type = $request->businesstype;

        $leadprospact->lead_no = $lead_id;
        $leadprospact->user_type = 'Agent';
        

        $leadprospact->legal_name = $request->company_name;
        $leadprospact->dba_name = $request->business_name;

        $leadprospact->fname = $request->fname;  

        $leadprospact->mname = $request->mname;      

        $leadprospact->lname = $request->lname;

        $leadprospact->address1= $request->address;

        $leadprospact->address2= $request->address1;

        $leadprospact->country = $request->country;

        $leadprospact->state = $request->state;      

        $leadprospact->city = $request->city; 

        $leadprospact->zipcode= $request->zip;

        $leadprospact->telephone = $request->telephone1;

        $leadprospact->teletype1 = $request->telephone1type;      

        $leadprospact->ext1 = $request->telephone1ext;

        $leadprospact->telephone2 = $request->telephone2;

        $leadprospact->teletype2 = $request->telephone2type;      

        $leadprospact->ext2 = $request->telephone2ext;
        
        $leadprospact->category = $request->category;

        $leadprospact->email = $request->email;
        $leadprospact->insurance_for = $request->insurance_for;
        $leadprospact->effectivedate = $request->effectivedate;
        

       

       

        $leadprospact->save();

        return redirect('Ganesh-Admin/agentleadprospact')->with('success','Successfully add agentleadprospact');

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
    
        $leadprospact = leadprospact::where('id',$id)->first();
 
        return view('Mohan-BA-Admin/agentleadprospact/edit',compact(['leadprospact']));
    }

     public function addLeadprospact(Request $request)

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

        $data = [];

         $data['message'] = 'Your Record Insert Successfully';

         $data['data'] = $returnValue;

        return response()->json($data);



    }



    public function editMemberContactInfo(Request $request)

    {

        $returnValue = DB::table('customers_detail')->where('id',$request->id)->get()->toArray()[0];

        return response()->json($returnValue);  

    }



    public function deleteMemberContactInfo($id)

    {

        $CusContact = DB::table('customers_detail')->where('id',$id)->first();

        DB::table('customers_detail')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/customer/'.$CusContact->customerid.'/edit?tab=3')->with('success','Your Record Deleted Successfully'); 

    }



    public function updatememberContactInfo(Request $request){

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

         $update = DB::table('customers_detail')->where('id', $editContactData['id'])->update($editContactData);

         $data = [];

         $data['message'] = 'Your Record Update Successfully';

         $data['data'] = $update;

         return response()->json($data); 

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
        
       

            
            $leadprospact= leadprospact::find($id);
    
            $get_locked = leadprospact::where('id', $id)->first();
    
            $old_locked_flag = $get_locked->locked;
    
    
    
            $locked = $request->locked;
    
            // echo $locked.' '.$old_locked_flag;exit;
    
            $leadprospact->type = $request->businesstype;

            //$leadprospact->lead_no = $lead_id;
            $leadprospact->user_type = 'Agent';
            
    
            $leadprospact->legal_name = $request->company_name;
            $leadprospact->dba_name = $request->business_name;
    
            $leadprospact->fname = $request->fname;  
    
            $leadprospact->mname = $request->mname;      
    
            $leadprospact->lname = $request->lname;
    
            $leadprospact->address1= $request->address1;
    
            $leadprospact->address2= $request->address2;
    
            $leadprospact->country = $request->country;
    
            $leadprospact->state = $request->state;      
    
            $leadprospact->city = $request->city; 
    
            $leadprospact->zipcode= $request->zipcode;
    
            $leadprospact->telephone = $request->telephone;
    
            $leadprospact->teletype1 = $request->telephone1type;      
    
            $leadprospact->ext1 = $request->telephone1ext;
    
            $leadprospact->telephone2 = $request->telephone2;
    
            $leadprospact->teletype2 = $request->telephone2type;      
    
            $leadprospact->ext2 = $request->telephone2ext;
            
            $leadprospact->category = $request->category;
    
            $leadprospact->email = $request->email;
            $leadprospact->insurance_for = $request->insurance_for;
            $leadprospact->effectivedate = $request->effectivedate;
    
            //$customer->resetdays= $request->resetdays;
    
            //$customer->resetdate= $request->resetdate;
    
            $leadprospact->update();
    
           
    
        if($leadprospact->update()) {
    
            $locked = $request->locked;
    
            if($locked !== $old_locked_flag)
    
            {
    
                leadprospact::where('id', $id)->update(['login_count'=>0]);
    
            }
            
    
    //        return response()->json([
    
    //            'status'     => 'success',
    
    //             'newopt'     => $customer->fname]);
    
            return redirect ('Ganesh-Admin/agentleadprospact')->with('success','Successfully update Agent Lead prospact');
    
        } else {
    
            return response()->json([
    
                'status' => 'error']);
    
        }
    

        
        
    
        
        
    }

    public function productagentupdate(Request $request, $id)

    {
        
       

            
            $leadprospact= leadprospact::find($id);
    
            $get_locked = leadprospact::where('id', $id)->first();
    
            $old_locked_flag = $get_locked->locked;
    
    
    
            $locked = $request->locked;
    
           
            
            $leadprospact->category = $request->category;
    
           
            $leadprospact->insurance_for = $request->insurance_for;
            $leadprospact->effectivedate = $request->effectivedate;
    
            //$customer->resetdays= $request->resetdays;
    
            //$customer->resetdate= $request->resetdate;
    
            $leadprospact->update();
    
           
    
        if($leadprospact->update()) {
    
            $locked = $request->locked;
    
            if($locked !== $old_locked_flag)
    
            {
    
                leadprospact::where('id', $id)->update(['login_count'=>0]);
    
            }
            
    
    //        return response()->json([
    
    //            'status'     => 'success',
    
    //             'newopt'     => $customer->fname]);
    
            return back()->with('success','Successfully update Lead prospact');
    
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

    public function agentLeadprospactdestroy($id)

    {

        leadprospact::where('id',$id)->delete();

       
        return back()->with('success','Successfully Deleted Lead prospact');
      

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

}

