<?php



namespace App\Http\Controllers\customerss;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\User;

use App\customer\customerprofile;

use App\admin\quote_admin;

use Auth;

use DB;



class CustomerProfileController extends Controller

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



    public function index($id)

    {

        $taxstate = taxstate::All();
        $quotes = DB::table('quote_admin')->orderby('quot_id', 'asc')->get();

        $customer = customer::where('id',$id)->first();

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
       
        return view('customer.customerprofile',compact(['quotes','taxstate','customer','conversations','notes','taskall','empfsc','relatedNames','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','customers_detail','customer_notes','producttypeInsurance']));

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

    public function update(Request $request, $id)

    {

        $insurance =  quote_admin::find ($id);

        $insurance->insurance_type= $request->insurance_type;

        $insurance->fname= $request->fname;

        $insurance->mname= $request->mname;

        $insurance->lname= $request->lname;

        $insurance->client= $request->client;

        $insurance->cont_telephone_number1= $request->cont_telephone_number1;

        $insurance->cont_telephone_number2= $request->cont_telephone_number2;

        $insurance->cont_telephone_type1= $request->cont_telephone_type1;

        $insurance->cont_telephone_type2= $request->cont_telephone_type2;

        $insurance->cont_telephone_ext1= $request->cont_telephone_ext1;

        $insurance->cont_telephone_ext2= $request->cont_telephone_ext2;

        $insurance->cont_address= $request->cont_address;

        $insurance->cont_city= $request->cont_city;

        $insurance->cont_state= $request->cont_state;

        $insurance->cont_zip= $request->cont_zip;

        $insurance->email= $request->email;

        $insurance->residential = $request->residential;

        $insurance->bond_state = $request->bond_state;

        $insurance->type_of_bond = $request->type_of_bond;

        $insurance->amount = $request->amount;

        $insurance->effective_date = $request->effective_date;

        $insurance->obilgee = $request->obilgee;

        $insurance->obilgee_address = $request->obilgee_address;

        $insurance->obilgee_city = $request->obilgee_city;

        $insurance->obilgee_state = $request->obilgee_state;

        $insurance->obilgee_zip = $request->obilgee_zip;



        $bond_state = $request->bond_state;

        $type_of_bond= $request->type_of_bond;

        $obilgee_name= $request->obilgee_name;

        $commission_rate= $request->commission_rate;

        $random= $request->random;



        $insurance->username  = $request->username;

        $insurance->cpassword = $request->password;

        $insurance->password  = bcrypt($request->password);

        $insurance->update();

        return redirect('customer/profile')->with('success','Successfully Update Profile');

    }



    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        //

    }
    public function addcoversationsheetscustomers(Request $request)
    {
        //print_r($request->all());
        //exit();
         $request->validate([
        'type_user' => 'nullable|string',
        
    ]);


    
        $id=Auth::user()->id;

        $date=$request->date;

        $day=$request->day;

        $time=$request->time;

        $type_user = $request->type_user;

        $withwhom = $request->withwhom;
        $othername = $request->othernamess;

        if($request->agentbrokerid!='')
        {
            $agentbrokerid=$request->agentbrokerid;    
        }
        else
        {
            $agentbrokerid='';    
        }
        if ($request->customerid != '') {
            $customerid = $request->customerid;
        } else {
            $customerid = null;
        }
        if ($request->employeeuserid != '') {
            $employeeuserid = $request->employeeuserid;
        } else {
            $employeeuserid = null;
        }
        if ($request->insurancecompanyid != '') {
            $insurancecompanyid = $request->insurancecompanyid;
        } else {
            $insurancecompanyid = null;
        }

        $conrelatedname=$request->conrelatedname;

        $condescription=$request->condescription;

        $connotes=$request->connotes;


        $returnValue = DB::table('conversation_sheet')

        ->insert([ 

                   'creattiondate' => $date,

                   'day' => $day,

                   'time' =>$time,

                   'type_user' =>$type_user,

                   'employeeuserid' => $employeeuserid,

                   'insurancecompanyid' => $insurancecompanyid,

                   //'clientid' =>$clientid,
                    'agentbrokerid' =>$agentbrokerid,
                   //'otherid' =>$otherid,
                   'customerid' => $customerid, 

                   'conrelatedname' =>$conrelatedname,

                   'condescription' =>$condescription,

                   'connotes' =>$connotes,

                   'withwhom' =>$withwhom,

                   'othername' =>$othername,

            ]);  

        if($type_user == 'EE-User')
        {
            $redirect_link = 'customers/memberemployee/'.$employeeuserid.'/edit?tab=10active=1';
        }
       else if($type_user == 'Insurance Company')
        {
            $redirect_link = 'customers/membercompany/'.$insurancecompanyid.'/edit?tab=8&active=1';
        }
        else if($type_user == 'Member')
        {
            //?tab=9&active=1
            $redirect_link = 'customers/memberprofile?tab=6active=1';
        }
        else
        {
            $redirect_link = 'customers/memberagent/'.$agentbrokerid.'/edit?tab=8active=1';

        }
        return redirect($redirect_link)->with('success', 'Record Added Successfully');   

    }
    public function customeraddnotesrelateds(Request $request)
    {
        
        /* dd($request->all());
        exit(); */

        $id=Auth::user()->id;

        $notedate=$request->notedate;

        $noteday=$request->noteday;

        $notetime=$request->notetime;

        $notetype_user=$request->notetype_user;

        $noteothername = $request->noteothername;

        $withwhomnote = $request->withwhomnote;

        if ($request->noteinsurancecompanyid != '') {

            $noteinsurancecompanyid = $request->noteinsurancecompanyid;

        } else {

            $noteinsurancecompanyid = null;

        }
        if ($request->noteemployeeuserid != '') {

            $noteemployeeuserid = $request->noteemployeeuserid;

        } else {

            $noteemployeeuserid = null;
        }
         if($request->noteagentagency!='')
        {
            $noteagentagency=$request->noteagentagency; 
            //dd($noteagentagency);   
        }
        else
        {
            $noteagentagency= null;    
        }
        if ($request->notecustomerid != '') {
            $notecustomerid = $request->notecustomerid;
        } else {
            $notecustomerid = null;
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
                   'noteinsurancecompanyid' => $noteinsurancecompanyid,
                   'noteemployeeuserid' => $noteemployeeuserid,
                   'noteagentbrokerid' =>$noteagentagency, 
                   'notecustomerid' => $notecustomerid,
                   'noterelated' =>$noterelated,
                   'notesrelatedcat' =>$notesrelatedcat,
                   'withwhomnote' => $request->withwhomnote,
                   'noteothername' => $request->noteothername,
                   'notes' =>$notes,     
            ]);  
            
            if ($notetype_user == 'EE-User') {
                $redirect_link = 'customers/memberemployee/'.$noteemployeeuserid.'/edit?tab=10&active=2';
            } else if ($notetype_user == 'Insurance Company') {
                $redirect_link = 'customers/membercompany/'.$noteinsurancecompanyid.'/edit?tab=8&active=2';
            }   else if (isset($notetype_user) && $notetype_user == 'Agent/Agency') {
                $redirect_link = 'customers/memberagent/' . $noteagentagency . '/edit?tab=8&active=2'; 
            } else {
                $redirect_link = 'customers/memberprofile?tab=6&active=2';
                
            }
            
            return redirect($redirect_link)->with('success', 'Note Added Successfully');
        }            
        public function editContactInfomember(Request $request)
        {
            $returnValue = DB::table('customers_detail')->where('id',$request->id)->first();
            return response()->json($returnValue);  
    
        }

        public function updateContactInfomember(Request $request){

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
    
            /*  $data = [];
    
             $data['message'] = 'Your Record Update Successfully';
    
             $data['data'] = $update;
    
             return response()->json($data); */ 
             return response()->json([
                'success' => true,
                'redirect_url' => url('customers/memberprofile?tab=12'),
                'message' => 'Contact Data updated successfully.'
                ]);
    
        }
}
