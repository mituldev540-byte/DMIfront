<?php


namespace App\Http\Controllers\customerss;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Models\customer;
use App\brokeragent\agentprofile;
use App\Models\agent_admin;
use App\Models\admin_shareholder;
use DateTime;
use Carbon\Carbon;
use Auth;
use DB;

class MemberProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
        $this->middleware('auth:customer');
    }

    public function index()
    {
       $conversations = DB::table('conversation_sheet')->where('type_user','Member')->where('customerid',Auth::user()->id)->orderBy('created_at','desc')->get(); 
           $notes = DB::table('notes_sheet')->where('notetype_user','Member')->where('notecustomerid',Auth::user()->id)->orderBy('created_at','desc')->get(); 
           $relatedNames = DB::table('relatednames')->get();
           $notesRelated = DB::table('notesrelateds')->get();   
           $customers = DB::table('customers')->get(); 
        return view('customers/memberprofile',compact(['conversations','notes','relatedNames','notesRelated','customers']));
    }

        public function memberaddCustomer(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Member Profile Add Sucessfully',
            'data' => $request->all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
        // public function addupdateproduct(Request $request){
        // $data = $request->all();
        // return redirect()->back()->with('success', 'Product updated successfully');
        // }

    public function update(Request $request, $id)
    {
        $admindetail =  customer::find ($id);
        $admindetail->company_name = @$request->input('company_name');
        $admindetail->business_name = @$request->input('agency_name');
        $admindetail->address = @$request->input('basic_address1');
        $admindetail->address1 = @$request->input('basic_address2');
        $admindetail->city = @$request->input('basic_city');
        $admindetail->state = @$request->input('state');
        $admindetail->zip = @$request->input('basic_zip');  
        $admindetail->telephone1 = @$request->input('basic_telephone1');
        $admindetail->telephone1type = @$request->input('basic_telephone_type1');
        $admindetail->telephone1ext = @$request->input('basic_ext1');
        $admindetail->busfax = @$request->input('basic_fax');
        $admindetail->website = @$request->input('company_website');
        $admindetail->email = @$request->input('email');
        $admindetail->fname = @$request->input('fname');
        $admindetail->mname = @$request->input('mname');
        $admindetail->lname = @$request->input('lname');
        $admindetail->resetdate = @$request->input('resetdate');
        $admindetail->resetdays = @$request->input('reset_days');
        
        

        $admindetail->mr = $request->input('mr');
        $admindetail->first_name = $request->input('first_name');
        $admindetail->mid_name = $request->input('mid_name');
        $admindetail->last_name = $request->input('last_name');
        $admindetail->address  = $request->input('address');
        $admindetail->address2 = $request->input('address2');
        $admindetail->city  = $request->input('city');
        $admindetail->state = $request->input('state');
        $admindetail->zip = $request->input('zip');
        $admindetail->telephone = $request->input('telephone');
        $admindetail->telephone_type = $request->input('telephone_type');
        $admindetail->telephone_ext = $request->input('telephone_ext');
        $admindetail->telephone2 = $request->input('telephone2');
        $admindetail->telephone2_type = $request->input('telephone2_type');
        $admindetail->telephone2_ext = $request->input('telephone2_ext');
        $admindetail->fax = $request->input('fax');
        $admindetail->email  = $request->input('email');

        // $admindetail->username  = @$request->input('username');
        
         $alldata=$request->all();

          $val='3';
          $id=$id;
          $passwordhistroy=$alldata['newpassword'];
          $date = new \DateTime();
         // Subtract 3 years from the current date
         $date->modify('-3 years');
         // Format the date to a string that MySQL understands
          $threeYearsAgo = $date->format('Y-m-d');
     
         $results = DB::table('password_history')
             ->select('id')
             ->where('type', $val)
             ->where('user_id', $id)
             ->where('password','=',$passwordhistroy)
             ->where('changed_at', '>', $threeYearsAgo)
             ->get();
            
         
         if(count($results)>0)
         {

            return redirect('customers/memberprofile')->with('success', 'The password cannot be one of your last three passwords');
         }else{
         $admindetail->newpassword = @$request->input('newpassword');
         $admindetail->password  = bcrypt($request->newpassword);
        $admindetail->resetdays = @$request->input('reset_days');
        $admindetail->question1  = @$request->input('que1');
         $admindetail->answer1 = @$request->input('ans1');
        $admindetail->question2  = @$request->input('que2');
        $admindetail->answer2 = @$request->input('ans2');
        $admindetail->question3  = @$request->input('que3');
        $admindetail->answer3 = @$request->input('ans3');

        $today = date('Y-m-d');
          DB::table('password_history')->insert([
              'type' => '3',
              'user_id' =>$id,
              'password' => @$request->input('newpassword'), 
              'changed_at' =>$today
          ]);
        }

        // $admindetail->typeofservice  = @$request->input('typeofservice');
        // $admindetail->state_of_formation  = @$request->input('state_of_formation');
        // $admindetail->formation_legalname = @$request->input('formation_legalname');
        // $admindetail->contact_number  = @$request->input('contact_number');
         $admindetail->firstname = @$request->input('agent_fname');
         $admindetail->middlename  = @$request->input('agent_mname');
         $admindetail->lastname = @$request->input('agent_lname');
         $admindetail->resetdays = @$request->input('reset_days');
        

        // $admindetail->typeofcorp = @$request->input('typeofcorp');
        
        // $admindetail->federal_id  = @$request->input('federal_id');
        // $admindetail->type_form1 = @$request->input('type_form');
        // $admindetail->due_date = @$request->input('due_date');
        // $admindetail->due_date1= $request->input('due_date1');


      // $business->due_date2=$request->input('due_date2');
       // $business->due_date3= $request->input('due_date3');

        // $admindetail->fedral_state  = @$request->input('fedral_state');
        // $admindetail->authority = @$request->input('authority');
        // $admindetail->type_form1 = @$request->input('type_form1');
        // $admindetail->type_form3 = @$request->input('type_form3');
        // $admindetail->business_license = @$request->input('business_license');
        // $admindetail->business_license1 = @$request->input('business_license1');
        // $admindetail->business_license3 = @$request->input('business_license3');
        // $admindetail->due_date2 = @$request->input('due_date2');
        
       //$admindetail->due_date = $request->input('ex_date');

        //$admindetail->taxpayer_id = $request->input('taxpayer_id');
       // $admindetail->holding_state  = $request->input('holding_state');
        //$admindetail->unemployment_state = $request->input('unemployment_state');
        //$admindetail->business_licence_jurisdiction  = $request->input('business_licence_jurisdiction');
       // $admindetail->business_licence = $request->input('business_licence');
       // $admindetail->expire_date = $request->input('expire_date');

        // $agent_fname1 = @$request->agent_fname1;
        // $agent_mname1= @$request->agent_mname1;
        // $agent_lname1= @$request->agent_lname1;
        // $agent_position= @$request->agent_position;
        // $agent_position2=@$request->agent_position1;
        // $agent_per=@$request->agent_per;
        // $effective_date=@$request->effective_date;
        // $conid=@$request->conid;
        // $total = @$request->total;
       
        $admindetail->update();

        return redirect('customers/memberprofile')->with('success','Successfully Updated Information!');

        //return redirect(route('profile.index'));
    }
    public function addmemCustomer(Request $request)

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

    public function updatedetails(Request $request, $id)
    {    
       //dd($request->All()); 
       $today = date('Y-m-d');
        DB::table('password_history')->insert([
            'type' => '3',
            'user_id' => $id,
            'password' => @$request->newpassword, 
            'changed_at' =>$today
        ]);    

        $admindetail =  customer::find ($id);
        $admindetail->company_name = $request->input('company_name');
        $admindetail->status = $request->input('adminstatus'); 
        $admindetail->business_name = $request->input('agency_name');
        $admindetail->address = $request->input('basic_address1');
        $admindetail->address1 = $request->input('basic_address2'); 
        $admindetail->country = $request->input('country');
        $admindetail->city = $request->input('basic_city');;
        $admindetail->state = $request->input('state');
        $admindetail->zip = $request->input('basic_zip');  
        $admindetail->telephone1 = $request->input('telephone1');
        $admindetail->telephone1type = $request->input('telephone1type');
        $admindetail->telephone2 = $request->input('telephone2');
        $admindetail->telephone2type = $request->input('telephone2type');
        $admindetail->busfax = $request->input('basic_fax');
        $admindetail->website = $request->input('company_website');
        $admindetail->email = $request->input('email');
        $admindetail->typename = $request->input('ins_typename');  
        $admindetail->telephone2ext = $request->input('telephone2type');
        $admindetail->mname = $request->input('mname'); 
        $admindetail->lname = $request->input('lname');
        $admindetail->productname = $request->input('industry'); 
        $admindetail->fax = $request->input('fax');
        $admindetail->typeofantity = $request->input('typeofantity'); 
        $admindetail->physical_county = $request->input('physical_county');
        $admindetail->physical_county_no = $request->input('physical_county_no');
        /* $admindetail->newpassword = @$request->newpassword;
        $admindetail->password  = bcrypt($request->newpassword); */
        /* $admindetail->resetdays = @$request->reset;
        $admindetail->resetdate = date('Y-m-d',strtotime($request->reset_date)); */
        $admindetail->question1  = $request->question1;
        $admindetail->answer1 = $request->answer1;
        $admindetail->question2  = $request->question2;
        $admindetail->answer2 = $request->answer2;
        $admindetail->question3  = $request->question3;
        $admindetail->answer3 = $request->answer3;
        $admindetail->first_login = 1;
        $admindetail->update();
        return redirect('customers/memberprofile')->with('success','Successfully Updated Information!');
    }

    public function addcoversationsheetsbrokermember(Request $request)
    {
           
        $id=Auth::user()->id;

        $date=$request->date;

        $day=$request->day;

        $time=$request->time;

        $type_user='Member';

        if($id!='')

        {

            $customerid=$id;    

        }

        else

        {

            $customerid='';    

        }

        $conrelatedname=$request->conrelatedname;

        $connotes=$request->connotes;


        $returnValue = DB::table('conversation_sheet')

        ->insert([ 

                   'creattiondate' => $date,

                   'day' => $day,

                   'time' =>$time,

                   'type_user' =>$type_user,

                   //'clientid' =>$clientid,
                   'customerid' =>$customerid,
                   //'otherid' =>$otherid,

                   'conrelatedname' =>$conrelatedname,

                   'connotes' =>$connotes,

                 

            ]);     

       

        

        return redirect()->back()->with('success','Record Added Successfully');

    }

     public function memberaddnotesrelateds(Request $request)

    {  
      print_r($request->all());
        // echo "<pre>";

        // print_r($_REQUEST);die;
        

        $id=Auth::user()->id;

        $notedate=$request->notedate;

        $noteday=$request->noteday;

        $notetime=$request->notetime;

        $notetype_user='Member';

        if ($request->noteinsurancecompanyid != '') {

            $noteinsurancecompanyid = $request->noteinsurancecompanyid;

        } else {

            $noteinsurancecompanyid = null;

        }
        if($id!='')

        {

            $notecustomerid=$id;    

        }

        else

        {

            $notecustomerid=null;    

        }

        $noterelated=$request->noterelated;

        $notesrelatedcat=$request->notesrelatedcat;

        $notes=$request->notes;

        $returnValue = DB::table('notes_sheet')

        ->insert([ 

                   'creattiondate' => $notedate,

                   'noteday' => $noteday,

                   'notetime' =>$notetime,

                   'notetype_user' =>$notetype_user,

                   'notecustomerid' =>$notecustomerid,

                   'noterelated' =>$noterelated,

                   'notesrelatedcat' =>$notesrelatedcat,

                   'notes' =>$notes,

                 

            ]);     
        return redirect()->back()->with('success','Record Added Successfully');

    }


    public function memberminusNotes(Request $request) {

        $notes_sheet=DB::table('notes_sheet')->get();
        $notesRelated1 = DB::table('notesrelateds')->get();

        return view('customers.layouts.minus_notes_model')->with(['notesRelated1' => $notesRelated1,'notes_sheet'=>$notes_sheet]);

       
    }
     public function memberminusConversation(Request $request) {
         $conversation_sheet=DB::table('conversation_sheet')->get();
        $relatedNames1 = DB::table('relatednames')->get();
     
        return view('customers.layouts.minus_conversation_model')->with(['relatedNames1' => $relatedNames1,'conversation_sheet'=>$conversation_sheet]);

    }
    
    public function memberdeletenotesheet($id)
    {
        DB::table('notes_sheet')->where('id',$id)->delete();
        return redirect('customers/memberprofile?tab=6&active=2')->with('error','Your Record Deleted Successfully');
    }
    public function memberupdatecoversationsheetedit(Request $request)
    {
        $requestData = $request->all();
        //echo"<pre>";print_r($requestData);die;
        $id=Auth::user()->id;
        $editNoteData['conrelatedname'] = $requestData['conrelatedname'];
        $editNoteData['withwhom'] = $requestData['withwhom'];
        $editNoteData['othername'] = $requestData['othername'];
        $editNoteData['connotes'] = $requestData['connotes'];
         DB::table('conversation_sheet')->where('id',$requestData['cs_id'])->update($editNoteData);
         return redirect('customers/memberprofile?tab=6&active=1')->with('success','Updated Data Successfully');
    }

    public function addCustomerproduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'memberid' => 'required|integer|exists:customers,id',
        ]);
    
        $productId = DB::table('producttypeInsurance')->insertGetId([
            'name' => $validated['name'],
            'businesstype' => $validated['type'],
            'memberid' => $validated['memberid'],
        ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Product added successfully.',
            'redirect_url' => url('customers/memberprofile?tab=5'),
        ]);
    }

    public function editCustomercommindustry(Request $request)
    {
        //dd($request->all());
        $id = $request->id;

        $updateIndustry = DB::table('commercial_industry')
            ->where('id', $id)
            ->update([    
                'effective_date' => $request->date,
                'policy_amount' => $request->policy_amount,
                'ins_company' => $request->inscompany,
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
                'policy_number' => $request->policy_number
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
            
            return response()->json([
                'success' => true,
                'redirect_url' => url('customers/memberprofile?tab=8'),
                'message' => 'Edit successfully.'
                ]);
    }


    public function renewCustomercommindustry(Request $request)
    {
         $id = DB::table('commercial_industry')
            ->insertGetId([    
                'effective_date' => $request->date,
                'ins_company' => $request->inscompany,
                'agentcomm' => $request->agentcomm,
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

            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('customers/memberprofile?tab=8'),
                'message' => 'Renewal successfully.'
                ]);
    }

    public function editCustomerproduct(Request $request)
    {
         $returnValue = DB::table('producttypeInsurance')
    
            ->insert([    
                'name' => $request->name,    
                'businesstype' => $request->type,
                'memberid' => $request->memberid,
    
            ]); 
         $data = [];

         $data['message'] = 'Your Record Insert Successfully';

         $data['data'] = $returnValue;

        return response()->json($data);
    }


    public function deleteproductype(Request $request)
    {
         $returnValue = DB::table('producttypeInsurance')->where('id',$request->id)->delete(); 
         $data = [];

         $data['message'] = 'Your Record Delete Successfully';

         $data['data'] = true;

        return response()->json($data);
    }

    public function memberupdatenotesheet(Request $request)
    {
        $requestData = $request->all();
        $id=Auth::user()->id;
        $editNoteData['noterelated'] = $requestData['noterelated'];
        $editNoteData['notesrelatedcat'] = $requestData['notesrelatedcat'];
        $editNoteData['withwhomnote'] = $requestData['withwhomnote'];
        $editNoteData['othername'] = $requestData['noteothername'];
        $editNoteData['notes'] = $requestData['notes'];
         DB::table('notes_sheet')->where('id',$requestData['edit_notes_id'])->update($editNoteData);
         return redirect('customers/memberprofile?tab=6&active=2')->with('success','Updated Data Successfully');
    }

    public function memberupdatearalatednamessheet(Request $request)
     {
        $requestData = $request->all();
        $editNoteData = [];
        $editNoteData['id'] = $requestData['id'];
        $editNoteData['relatednames'] = $requestData['name'];
         $update = DB::table('relatednames')->where('id', $editNoteData['id'])->update($editNoteData);
         $data = [];
         $data['message'] = 'Your Record Update Successfully';
         $data['data'] = $requestData['id'];
         return response()->json($data); 
    }
    public function memberupdatearalatednamesnote(Request $request)
     {
        $requestData = $request->all();
        $editNoteData = [];
        $editNoteData['id'] = $requestData['id'];
        $editNoteData['notesrelated'] = $requestData['name'];
         $update = DB::table('notesrelateds')->where('id', $editNoteData['id'])->update($editNoteData);
         $data = [];
         $data['message'] = 'Your Record Update Successfully';
         $data['data'] = $requestData['id'];
         return response()->json($data); 
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function memberdeleteconversationsheet(Request $request,$id)
    {
        DB::table('conversation_sheet')->where('id',$id)->delete();
        
        return redirect('customers/memberprofile?tab=6&active=1')->with('error','Conversation sheet deleted Successfully');
    
    }

    public function duestatusmember(Request $request)
    {
        $returnValue = DB::table('customers')
        ->where('id', $request->id)
        ->update([    
            'adminstatuss' => $request->adminstatuss,
        ]); 

        if ($request->tab == 5) {
        return redirect('customers/memberprofile?tab=4')->with('success', 'Successfully updated Customer');
        }
    }

    public function addCustomercommproduct(Request $request)
    {
        
        $returnValue = DB::table('cust_commricial_ind')
    
            ->insert([    
                'ind_name' => $request->product_id,    
                'customer_id' => $request->memberid,
                'tabname' => $request->tabname,
    
            ]); 

            return redirect('customers/memberprofile?tab=8');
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
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');
        } else {
        $companies = DB::table('agent_commission_info')
        ->join('insurancecompany', 'agent_commission_info.commission_insurance_company', '=', 'insurancecompany.id')
        ->where('agent_commission_info.agen_id', $request->agentt)
        ->pluck('insurancecompany.company_name', 'insurancecompany.id');
        }

         return response()->json([
        'companies' => $companies]);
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


public function updatepri(Request $request)
{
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
    $affected = DB::table('total_premium')->where('id',$id)->where('member_id', $memberId)
        ->update([
            'policy_id' => $poliid,
            'premium_count' => $premium_count,
            'surplus_lines_tax' => $surplus_lines_tax,
            'otherfees' => $otherfees,
            'miscfees' => $miscfees,
            'tax_count' => $tax_count,
            'total_premium_count' => $total_premium_count,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Record updated successfully.']);
}

public function addCustomercommindustrys(Request $request)
    {
        //dd($request->all());
         $id = DB::table('commercial_industry')
    
            ->insertGetId([    
                'comm_id' => $request->id,    
                'effective_date' => $request->date,
                'policy_amount' => $request->policy_amount,
                'agentcomm' => $request->agentcomm,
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
                DB::table('warning_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Commercial',
                    'mem_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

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
                DB::table('notification_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Commercial',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->total_premium_count,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $policy_id,
                    'member_id' => $request->member_id,
                ]);

            } elseif ($diffDays > 10 && $diffDays <= 30) {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Commercial',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->total_premium_count,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $policy_id,
                    'member_id' => $request->member_id,
                ]);
            } else {
                DB::table('reminder_productrenewal')->insert([
                    'date' => $request->expirydate,         
                    'ins_id' => $request->id,
                    'type' => 'Commercial',
                    'member_id' => $request->member_id,
                    'policy_id' => $id,
                ]);

                $lastInsertedId = DB::table('total_premium')->insertGetId([
                    'premium_count' => $request->premium_count,
                    'tax_count' => $request->tax_count,
                    'total_premium_count' => $request->total_premium_count,
                    'surplus_lines_tax' => $request->surplus_lines_tax,
                    'otherfees' => $request->otherfees,
                    'miscfees' => $request->miscfees,
                    'policy_id' => $policy_id,
                    'member_id' => $request->member_id,
                ]);
            }

            return response()->json([
                'success' => true,
                'id' => $lastInsertedId,
                'redirect_url' => url('customers/memberprofile?tab=8'),
                'message' => 'Add successfully.'
                ]);
    }

public function deletecommtype(Request $request)
{
    $record = DB::table('commercial_industry')->where('member_id', $request->mem_id)->count();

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
            'ins_id' => $request->ins
        ];

        $updateDatas = [
            'date' => $request->date,
            'policy_id' => $request->id,
            'member_id' => $request->mem_id,
            'ins_id' => $request->ins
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
    // Delete from commercial_industry table
    $returnValue = DB::table('commercial_industry')->where('id', $request->id)->delete();

    if ($returnValue) {
        $data['message'] = 'Your Record Deleted Successfully';
        $data['data'] = true;
    } else {
        $data['message'] = 'No Record Found';
        $data['data'] = false;
    }

    return response()->json($data);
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
        $data['redirect_url'] = url('customers/memberprofile?tab=13');
    } else {
        $data['message'] = 'No Record Found';
        $data['data'] = false;
    }
    
    return response()->json($data);
    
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

public function memeraddCustomer(Request $request)

    {
        //dd($request->all());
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
            'data'=>$returnValue,
            'success' => true,
            'redirect_url' => url('https://domyinsurance.com/live/customers/memberprofile?tab=2'),
            'message' => 'Contact Data Added successfully.'
        ]);
        
    }

    public function memberdeleteCustomer(Request $request, $id)
{

    DB::table('customers_detail')->where('id', $id)->delete();

    // Redirect with success message
    return redirect('https://domyinsurance.com/live/customers/memberprofile?tab=12')
        ->with('success', 'Your Record Deleted Successfully');
}

public function memberdeleteinsurance(Request $request)
{
    $id = $request->id;
    $insuranceProduct = DB::table('cust_commricial_ind')->where('id', '=', $id)->first(); // Use first() instead of get() for a single result

    if ($insuranceProduct) {
        DB::table('cust_commricial_ind')->where('id', '=', $id)->delete();
        DB::table('commercial_industry')->where('comm_id', '=', $id)->delete();

        return redirect('https://domyinsurance.com/live/customers/memberprofile?tab=8')
            ->with('success', 'Your Record Deleted Successfully');
    } else {
        // Flash error message and redirect
        return redirect('https://domyinsurance.com/live/customers/memberprofile?tab=8')
            ->with('error', 'Product not found');
    }
}
public function getagentbond(Request $request)
{

    $companies = DB::table('Agencyagent')->where('agency_id',$request->agentt)->get();

    return response()->json($companies);
}
public function getgivetoclientletter(Request $request)
{
    
    //echo "<pre>";print_r($_GET);die;

    if (!file_exists('public/givetoclient')) {

        mkdir('public/givetoclient', 0755, true);
    }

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

    if (!file_exists('public/givetoclient')) {

        mkdir('public/givetoclient', 0755, true);
    }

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

    $logo = 'https://domyinsurance.com/live/public/admincss/img/logo.png'; 
    $datetime = date('m/d/Y H:i:s');
    require base_path('storage/app/public/libs/fdpf/fpdf.php');
    $pdf = new \FPDF();
    $pdf->AddPage();
    $pdf->Image($logo, 80, 10, 50);  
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
    
    $pdfFilename = time().'form' . '.pdf'; 
    // $pdfPath = public_path('adminupload/') . $pdfFilename;

    // $pdf->Output('F', $pdfPath); 
    $pdfContent = $pdf->Output('S');
    s3_upload($pdfContent, 'internal/adminupload', 's3', $pdfFilename); 

    if($request->type == 'Comm'){
    DB::table('commercial_industry')
        ->where('id', $request->policyfile)
        ->update([
            'policyfile' => $pdfFilename
        ]);
    } else if($request->type == 'Bond'){
    DB::table('commercial_bond')
        ->where('id', $request->policyfile)
        ->update([
            'policyfile' => $pdfFilename
        ]);
    } else if($request->type == 'Health'){
    
    DB::table('commercial_health')
        ->where('id', $request->policyfile)
        ->update([
            'policyfile' => $pdfFilename
        ]);
    } else if($request->type == 'Life'){
    
    DB::table('commercial_life')
        ->where('id', $request->policyfile)
        ->update([
            'policyfile' => $pdfFilename
        ]);
    }
    return redirect()->back()->with('success', 'Data saved successfully.');
}
public function addCustomercommbond(Request $request)
{
    
    $returnValue = DB::table('cust_commricial_bond')

        ->insert([    
            'ind_name' => $request->product_id,    
            'customer_id' => $request->memberid,
            'tabname' => $request->tabname,

        ]); 

        return redirect('customers/memberprofile?tab=13');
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
public function addCustomerbond(Request $request)
{
    //dd($request->all());
        $id = DB::table('commercial_bond')

        ->insertGetId([    
            'comm_id' => $request->id,    
            'effective_date' => $request->date,
            'agentbond'  => $request->agentbond,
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
            'policy_amount' => $request->policy_amount,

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
            DB::table('warning_productrenewal')->insert([
                'date' => $request->expirydate,         
                'ins_id' => $request->id,
                'type' => 'Bond',
                'mem_id' => $request->member_id,
                'policy_id' => $id,
            ]);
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
            DB::table('notification_productrenewal')->insert([
                'date' => $request->expirydate,         
                'ins_id' => $request->id,
                'type' => 'Bond',
                'member_id' => $request->member_id,
                'policy_id' => $id,
            ]);

            $lastInsertedId = DB::table('total_premium')->insertGetId([
                'premium_count' => $request->premium_count,
                'tax_count' => $request->tax_count,
                'total_premium_count' => $request->total_premium_count,
                'surplus_lines_tax' => $request->surplus_lines_tax,
                'otherfees' => $request->otherfees,
                'miscfees' => $request->miscfees,
                'policy_id' => $policy_id,
                'member_id' => $request->member_id,
            ]);

        } elseif ($diffDays > 10 && $diffDays <= 30) {
            DB::table('reminder_productrenewal')->insert([
                'date' => $request->expirydate,         
                'ins_id' => $request->id,
                'type' => 'Bond',
                'member_id' => $request->member_id,
                'policy_id' => $id,
            ]);

            $lastInsertedId = DB::table('total_premium')->insertGetId([
                'premium_count' => $request->premium_count,
                'tax_count' => $request->tax_count,
                'total_premium_count' => $request->total_premium_count,
                'surplus_lines_tax' => $request->surplus_lines_tax,
                'otherfees' => $request->otherfees,
                'miscfees' => $request->miscfees,
                'policy_id' => $policy_id,
                'member_id' => $request->member_id,
            ]);
        } else {
            DB::table('reminder_productrenewal')->insert([
                'date' => $request->expirydate,         
                'ins_id' => $request->id,
                'type' => 'Bond',
                'member_id' => $request->member_id,
                'policy_id' => $id,
            ]);

            $lastInsertedId = DB::table('total_premium')->insertGetId([
                'premium_count' => $request->premium_count,
                'tax_count' => $request->tax_count,
                'total_premium_count' => $request->total_premium_count,
                'surplus_lines_tax' => $request->surplus_lines_tax,
                'otherfees' => $request->otherfees,
                'miscfees' => $request->miscfees,
                'policy_id' => $policy_id,
                'member_id' => $request->member_id,
            ]);
        }

        return response()->json([
            'success' => true,
            'id' => $lastInsertedId,
            'redirect_url' => url('customers/memberprofile?tab=13'),
            'message' => 'Add successfully.'
            ]);
}
public function editCustomercommbond(Request $request)
{

    $id = $request->id;

    $updateIndustry = DB::table('commercial_bond')
        ->where('id', $id)
        ->update([    
            'effective_date' => $request->date,
            'policy_amount' => $request->policy_amount,
            'ins_company' => $request->inscompany,
            'agentbond' => $request->agentbond,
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
            'policy_number' => $request->policy_number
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
        
        return response()->json([
            'success' => true,
            'redirect_url' => url('customers/memberprofile?tab=13'),
            'message' => 'Edit successfully.'
            ]);
}
public function renewCustomercommbond(Request $request)
{

        $id = DB::table('commercial_bond')
        ->insertGetId([    
            'effective_date' => $request->date,
            'ins_company' => $request->inscompany,
            'agentbond' => $request->agentbond,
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

        return response()->json([
            'success' => true,
            'id' => $lastInsertedId,
            'redirect_url' => url('customers/memberprofile?tab=13'),
            'message' => 'Renewal successfully.'
            ]);

}
public function memrenewCustomerpersonalindustry(Request $request)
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
                'redirect_url' => url('customers/memberprofile?tab=8'),
                'message' => 'Renewal successfully.'
                ]);
    
    }

}
