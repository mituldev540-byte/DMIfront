<?php



namespace App\Http\Controllers\brokeragent;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\User;

use App\brokeragent\agentprofile;

use App\Models\agent_admin;

use App\Models\admin_shareholder;

use App\Models\agent_shareholder;

use App\Models\taxstate;

use App\Models\Appointment_worktype;

use Illuminate\Support\Facades\Session;

use Carbon\Carbon;

use DateTime;

use Auth;

use DB;





class AgentProfileController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */



    public function __construct()

    {

        $this->middleware('auth:agent');

    }



    public function index()

    {

        $total = admin_shareholder::sum('agent_per');

          $conversations = DB::table('conversation_sheet')->where('type_user','Agent/Agency')->where('agentbrokerid',Auth::user()->id)->orderBy('created_at','desc')->get();         

           $notes = DB::table('notes_sheet')->where('notetype_user','Agent/Agency')->where('noteagentbrokerid',Auth::user()->id)->orderBy('created_at','desc')->get(); 

           $relatedNames = DB::table('relatednames')->get();

           $notesRelateddata = DB::table('notesrelateds')->get();

           $listemployeeuser = DB::table('employees')->where('fname','!=','')->where('lname','!=','')->orderBy('fname', 'ASC')->get();



        $customers = DB::table('customers')->get();

        $insuranceCompany = DB::table('insurancecompany')->get();

        $agentBroker = DB::table('agents')->get();

        $notesRelated = DB::table('notesrelateds')->get();

        $notesRelated1 = DB::table('notesrelateds')->get();

        $taxstate = taxstate::All();

        $insCommissionData = DB::table('agent_commission_info')->where('agen_id',Auth::user()->id)->get();

      $agent_shareholder = agent_shareholder::orderBy('id', 'ASC')->where('agent_id',Auth::user()->id)->get();

      $insuranceLicens = DB::table('Insurancelicense')->where('agent_id',Auth::user()->id)->get();

      $professions = [];

      foreach ($insuranceLicens as $license) {

        if($license->profession == 'Life'){

            $professions[] = 'Life-Health';

        } elseif($license->profession == 'Health'){

            $professions[] = 'Life-Health';

        } else {

            $professions[] = $license->profession;

        }

      }

      $InsuranceCompanies = DB::table('insurancecompany')          

          ->whereIn('type_of_insurance_company', $professions) // Match profession with type_of_insurance_company

          ->where('itype','!=','Only Through Wholesaler')

          ->orderBy('company_name', 'ASC')

          ->get();

          

          $agentCommissionInfo = DB::table('agent_commission_info')

            ->where('agen_id', Auth::user()->id)

            ->pluck('commission_insurance_company')

            ->toArray();

        $appoinment = DB::table('appointment')->where('client_type','agent_broker')->where('client_id_no',Auth::user()->id)->orderBy('created_at','desc')->get();

        $worktype = Appointment_worktype::orderby('worktype','asc')->get();

        $trainings = DB::table('training')->get();



        return view('broker-agent/agentprofile',compact(['trainings','worktype','appoinment','insuranceLicens','agentCommissionInfo','InsuranceCompanies','agent_shareholder','insCommissionData','total','taxstate','customers','insuranceCompany','agentBroker','notesRelated','notesRelated1','listemployeeuser','conversations','notes','relatedNames','notesRelateddata']));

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

//dd($request->all());

        $admindetail =  agent_admin::find ($id);



        $admindetail->type = $request->input('type');

        $admindetail->agent_id = $request->input('agent_id');

        $admindetail->company_name = $request->input('company_name');

        $admindetail->agency_name = $request->input('agency_name');

        $admindetail->fname = $request->input('fname');

        $admindetail->mname = $request->input('mname');

        $admindetail->lname = $request->input('lname');

        $admindetail->basic_address1 = $request->input('basic_address1');

        $admindetail->basic_address2 = $request->input('basic_address2');

        $admindetail->basic_country = $request->input('basic_country');

        $admindetail->basic_city = $request->input('basic_city');

        $admindetail->basic_state = $request->input('basic_state');

        $admindetail->basic_zip = $request->input('basic_zip');

        $admindetail->basic_telephone1  = $request->input('basic_telephone1');

        $admindetail->basic_telephone_type1 = $request->input('basic_telephone_type1');

        $admindetail->basic_ext1  = $request->input('basic_ext1');

        $admindetail->basic_fax = $request->input('basic_fax');

        $admindetail->company_website = $request->input('company_website');

        $admindetail->email = $request->input('email');

        $admindetail->status = $request->input('status');

        //$admindetail->billingphical = $request->input('billingphical');

        $admindetail->physical_1 = $request->input('physical_1');

        $admindetail->physical_2 = $request->input('physical_2');

        $admindetail->physical_city = $request->input('physical_city');

        $admindetail->physical_state = $request->input('physical_state');

        $admindetail->physical_zip  = $request->input('physical_zip');

        $admindetail->physical_county = $request->input('physical_county');

        $admindetail->physical_county_no = $request->input('physical_countyno');

    

        $admindetail->update();



        return redirect('broker-agent/agentprofile')->with('success','Successfully Updated Information!');

        



    }





    public function updatedetails(Request $request, $id)

    {    

     

        $today = date('Y-m-d');

        DB::table('password_history')->insert([

            'type' => '2',

            'user_id' => $id,

            'password' => @$request->newpassword, 

            'changed_at' =>$today

        ]);  



        $admindetail =  agent_admin::find ($id);

        $admindetail->fname = @$request->firstName;

        $admindetail->mname = @$request->middleName;

        $admindetail->lname = @$request->lastName;

        $admindetail->address1  = @$request->address1;

        $admindetail->address2 = @$request->address2;

        $admindetail->city  = @$request->city;

        $admindetail->state = @$request->stateId;

        $admindetail->zip = @$request->zip;

        $admindetail->telephone1 = @$request->telephoneNo1;

        $admindetail->telephone_type1 = @$request->telephoneNo1Type;

        $admindetail->ext1 = @$request->ext1;

        $admindetail->telephone2 = @$request->telephoneNo2;

        $admindetail->telephone_type2 = @$request->telephoneNo2Type;

        $admindetail->ext2 = @$request->ext2;

        $admindetail->email  = @$request->email;



        $admindetail->username  = @$request->email;

        $admindetail->newpassword = @$request->newpassword;

        $admindetail->password  = bcrypt($request->newpassword);

        $admindetail->resetdays = @$request->reset;

        $admindetail->resetdate = date('Y-m-d',strtotime($request->reset_date));

        $admindetail->que1  = @$request->question1;

        $admindetail->ans1 = @$request->answer1;

        $admindetail->que2  = @$request->question2;

        $admindetail->ans2 = @$request->answer2;

        $admindetail->que3  = @$request->question3;

        $admindetail->ans3 = @$request->answer3;

        $admindetail->first_login = 1;

        $admindetail->update();

        

        return redirect('broker-agent/agentdashboard')->with('success','Successfully Updated Information!');

    }



    public function addcoversationsheetsbrokeragent(Request $request)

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



        $withwhom=$request->withwhom;



        $othernames=$request->othernamess;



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



                   'withwhom' =>$withwhom,



                   'othername' =>$othernames,



                   'connotes' =>$connotes,

                 

            ]);  



        if($type_user == 'EE-User')

        {

            $redirect_link = 'broker-agent/agentemployee/'.$employeeuserid.'/edit?tab=10&active=1';

        }

       else if($type_user == 'Insurance Company')

        {

            $redirect_link = 'broker-agent/agentcompany/'.$insurancecompanyid.'/edit?tab=8&active=1';

        }

        else if($type_user == 'Member')

        {

            //?tab=9&active=1

            $redirect_link = 'broker-agent/customeragent/'.$customerid.'/edit?tab=9&active=1';

        }

        else

        {

            $redirect_link = 'broker-agent/agentprofile?tab=8&active=1';



        }

        return redirect($redirect_link)->with('success', 'Record Added Successfully');   



    }



    public function agentaddnotesrelateds(Request $request) {

        //echo "<pre>";

       //print_r($_REQUEST);die;

       $this->validate($request, [

           'notetype_user' => 'required',

           'notesrelatedcat' => 'required',

       ]);



       $notedate = date('Y-m-d',strtotime($request->date));

       $noteday = $request->day;

       $notetime = $request->time;

       $notetype_user = $request->notetype_user;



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





       if ($request->notecustomerid != '') {

           $notecustomerid = $request->notecustomerid;

       } else {

           $notecustomerid = null;

       }



       if ($request->noteagentagency != '') {

           $noteagentagency = $request->noteagentagency;

       } else {

           $noteagentagency = null;

       }



       $noterelated = $request->noterelated; 

       $notesrelatedcat = $request->notesrelatedcat;

       $withwhomnote = $request->withwhomnote;

       $noteothername = $request->noteothername;

       $notes = $request->notes;



       $returnValue = DB::table('notes_sheet')

               ->insert([

           'creattiondate' => $notedate,

           'noteday' => $noteday,

           'notetime' => $notetime,

           'notetype_user' => $notetype_user,

           'noteinsurancecompanyid' => $noteinsurancecompanyid,

           'noteemployeeuserid' => $noteemployeeuserid,

           'notecustomerid' => $notecustomerid,

           'noteagentbrokerid' => $noteagentagency,

           'noterelated' => $noterelated,

           'notesrelatedcat' => $notesrelatedcat,

           'withwhomnote' => $withwhomnote,

           'noteothername' => $noteothername,

           'notes' => $notes,

       ]);

       if($notetype_user == 'EE-User')

       {

           $redirect_link = 'broker-agent/agentemployee/'.$employeeuserid.'/edit?tab=10&active=2';

       }

       else if($notetype_user == 'Insurance Company')

       {

           $redirect_link = 'broker-agent/agentcompany/'.$noteinsurancecompanyid.'/edit?tab=8&active=2';



       }

       else if($notetype_user == 'Member')

       {

           //?tab=9&active=2

           $redirect_link = 'broker-agent/customeragent/'.$notecustomerid.'/edit?tab=9&active=2';

           //$redirect_link = 'broker-agent/customeragent/'.$notecustomerid.'/  edit?tab=9&active=2';

       }

       else

       {

           $redirect_link = 'broker-agent/agentprofile?tab=8&active=2';

       }



       return redirect($redirect_link)->with('success', 'Note Added Successfully');

   }





    public function agentminusNotes(Request $request) {



        $notes_sheet=DB::table('notes_sheet')->get();

        $notesRelated1 = DB::table('notesrelateds')->get();



        return view('broker-agent.brokerlayouts.minus_notes_model')->with(['notesRelated1' => $notesRelated1,'notes_sheet'=>$notes_sheet]);



       

    }

     public function agentminusConversation(Request $request) {

        





         $conversation_sheet=DB::table('conversation_sheet')->get();

        $relatedNames1 = DB::table('relatednames')->get();

     

        return view('broker-agent.brokerlayouts.minus_conversation_model')->with(['relatedNames1' => $relatedNames1,'conversation_sheet'=>$conversation_sheet]);



    }

    

    public function agentdeletenotesheet($id)

    {

        DB::table('notes_sheet')->where('id',$id)->delete();

        return redirect('broker-agent/agentprofile?tab=8&active=2')->with('error','Data Deleted Successfully');

    }

    public function agentupdatecoversationsheetedit(Request $request)

    {

        $requestData = $request->all();

        //echo"<pre>";print_r($requestData);die;

        $id=Auth::user()->id;

        $editNoteData['conrelatedname'] = $requestData['conrelatedname'];

        $editNoteData['connotes'] = $requestData['connotes'];

         DB::table('conversation_sheet')->where('id',$requestData['cs_id'])->update($editNoteData);

         return redirect('broker-agent/agentprofile?tab=8&active=1')->with('success','Data Updated Successfully');

    }

    public function agentupdatenotesheet(Request $request)

    {

        $requestData = $request->all();

        $id=Auth::user()->id;

        $editNoteData['noterelated'] = $requestData['noterelated'];

        $editNoteData['notesrelatedcat'] = $requestData['notesrelatedcat'];

        $editNoteData['notes'] = $requestData['notes'];

         DB::table('notes_sheet')->where('id',$requestData['edit_notes_id'])->update($editNoteData);

         return redirect('broker-agent/agentprofile?tab=8&active=2')->with('success','Data Updated Successfully');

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

    public function agentupdatearalatednamessheet(Request $request)

     {

        //dd($request->all());

        $requestData = $request->all();

        $editNoteData = [];

        $editNoteData['id'] = $requestData['id'];

        $editNoteData['relatednames'] = $requestData['relatednames'];

         $update = DB::table('relatednames')->where('id', $editNoteData['id'])->update($editNoteData);

         $data = [];

         $data['message'] = 'Your Record Update Successfully';

         $data['data'] = $requestData['id'];

         return response()->json($data); 

    }

    

    public function deletecoversationsheet(Request $request, $id)

    {

        

        DB::table('conversation_sheet')->where('id',$id)->delete();

   

        return response()->json([

            'success' => true,

            'redirect_url' => url('broker-agent/agentprofile?tab=8&active=1'),

            'message' => 'Coversation sheet deleted successfully.'

        ]);

    }



    public function getcountycode(Request $request)

    {

        $county = $request->input('county'); // Get the selected county

        $countyCode = TaxState::where('county', $county)->value('countycode'); // Fetch the county code

    

        return response()->json(['countycode' => $countyCode]);

    }

    

    public function getcountycodes(Request $request)

    {

        $county = $request->input('county'); // Get the selected county

        $countyCode = TaxState::where('county', $county)->value('countycode'); // Fetch the county code

    

        return response()->json(['countycode' => $countyCode]);

    }



    public function editAgentContactInfo(Request $request)

    {

        $returnValue = DB::table('agent_contact_info')->where('id',$request->id)->get()->toArray()[0];

        return response()->json($returnValue);  

    }



    public function deleteAgentContactInfo($id)

    {

        DB::table('agent_contact_info')->where('id',$id)->delete();

        return redirect('/broker-agent/agentprofile?tab=2')->with('error', 'Your Record Deleted Successfully');



    }



    public function addbrokerContactInfo(Request $request)

{

    //dd($request->all());

    $agent_id = $request->agent_id; // Hidden input from form

    $typename = $request->typename;

    $fname = $request->fname;

    $mname = $request->mname;

    $lname = $request->lname;

    $address1 = $request->address1;

    $address2 = $request->address2;

    $country = $request->country;

    $city = $request->city;

    $state = $request->state;

    $zip = $request->zip;

    $telephone1 = $request->telephone1;

    $telephone_type1 = $request->telephone_type1;

    $ext1 = $request->ext1;

    $telephone2 = $request->telephone2;

    $telephone_type2 = $request->telephone_type2;

    $ext2 = $request->ext2;

    $fax = $request->fax;

    $email = $request->email;

    $billingcontact = $request->billingcontact;

    $billingcity = $request->billingcity;

    $billingtelephone = $request->billingtelephone;

    $billingemail = $request->billingemail;

    $dmi_agent_id = $request->dmi_agent_id;



    $insert = DB::table('agent_contact_info')->insert([

        'agent_id' => $agent_id,

        'agent_dmi_id' => $dmi_agent_id,

        'nametype' => $typename,

        'fname' => $fname,

        'mname' => $mname,

        'lname' => $lname,

        'address1' => $address1,

        'address2' => $address2,

        'country' => $country,

        'city' => $city,

        'state' => $state,

        'zip' => $zip,

        'telephone1' => $telephone1,

        'telephone1_type' => $telephone_type1,

        'ext1' => $ext1,

        'telephone2' => $telephone2,

        'telephone2_type' => $telephone_type2,

        'ext2' => $ext2,

        'fax' => $fax,

        'email' => $email,

        'billingcontact' => $billingcontact,

        'billingcity' => $billingcity,

        'billingtelephone' => $billingtelephone,

        'billingemail' => $billingemail,

    ]);



    return response()->json([

        'success' => true,

        'redirect_url' => url('broker-agent/agentprofile?tab=2'),

        'message' => 'Contact Added successfully.'

        ]);



    }





    public function updateagentContactInfo(Request $request){

        $requestData = $request->all();

        $editContactData = [];

        $editContactData['agent_id'] = $requestData['agent_id'];

        $editContactData['nametype'] = $requestData['typename'];

        $editContactData['fname'] = $requestData['fname'];

        $editContactData['mname'] = $requestData['mname'];

        $editContactData['lname'] = $requestData['lname'];

        $editContactData['address1'] = $requestData['address1'];

        $editContactData['address2'] = $requestData['address2'];

        $editContactData['country'] = $requestData['country'];

        $editContactData['city'] = $requestData['city'];

        $editContactData['state'] = $requestData['state'];

        $editContactData['zip'] = $requestData['zip'];

        $editContactData['telephone1'] = $requestData['telephone1'];

        $editContactData['telephone1_type'] = $requestData['telephone_type1'];

        $editContactData['ext1'] = $requestData['ext1'];

        $editContactData['telephone2'] = $requestData['telephone2'];

        $editContactData['telephone2_type'] = $requestData['telephone_type2'];

        $editContactData['ext2'] = $requestData['ext2'];

        $editContactData['fax'] = $requestData['fax'];

        $editContactData['email'] = $requestData['email'];



        $editContactData['billingcity'] = $requestData['billingcity'];



        $editContactData['billingtelephone'] = $requestData['billingtelephone'];



        $editContactData['billingcontact'] = $requestData['billingcontact'];



        $editContactData['billingemail'] = $requestData['billingemail'];



         $update = DB::table('agent_contact_info')->where('id', $requestData['id'])->update($editContactData);

         $data = [];

         $data['message'] = 'Your Record Update Successfully';

         $data['data'] = $update;

         Session::flash('message', 'Contact Updated Successfully!'); 



         return response()->json($data); 

    }





    function adminshareinformation(request $request,$agent)

    {

           /*  $agent = admin_shareholder::where('agent_position','=','Agent')->get()->first(); */

           

            $admin_shareholder = new admin_shareholder();

            $admin_shareholder->agent_fname1 = $request->input('agent_fname1');

            $admin_shareholder->agent_id = $request->input('agent_id');

            $admin_shareholder->agent_mname1 = $request->input('agent_mname1');

            $admin_shareholder->agent_lname1 = $request->input('agent_lname1');

            $admin_shareholder->agent_position = $request->input('agent_position');

            $admin_shareholder->agent_per = $request->input('agent_per');

            $admin_shareholder->effective_date = $request->input('effective_date');

            $admin_shareholder->agent_orignalissue = $request->input('agent_orignalissue');

            $admin_shareholder->agentstatus = $request->input('agentstatus');



            // Save the new record to the database

            $admin_shareholder->save();



            // Redirect the user back with a success message

            // return redirect('broker-agent/agentprofile?tab=4')->with('success', 'Admin Shareholder information added successfully.');

            return redirect()->to('broker-agent/agentprofile?tab=4')

                ->with('success', 'Admin Shareholder information added successfully.');

    }



    function updateadminshareinformation(Request $request, $agent)

    {

        // Fetch the shareholder details by ID

        $admin_shareholder = admin_shareholder::findOrFail($request->input('agentid'));



        // Update the shareholder details based on the form data

        $admin_shareholder->agent_fname1 = $request->input('agent_fname1');

        $admin_shareholder->agent_mname1 = $request->input('agent_mname1');

        $admin_shareholder->agent_lname1 = $request->input('agent_lname1');

        $admin_shareholder->agent_position = $request->input('agent_position');

        $admin_shareholder->agent_per = $request->input('agent_per');

        $admin_shareholder->effective_date = $request->input('effective_date');

        $admin_shareholder->agent_orignalissue = $request->input('agent_orignalissue');

        $admin_shareholder->agentstatus = $request->input('agentstatus');



        $admin_shareholder->save();



            return redirect('broker-agent/agentprofile?tab=4')->with('success', 'Admin Shareholder information updated successfully.');

    }





    public function deleteadminshareinformation(Request $request, $agent)

{

    $admin_shareholderId = $request->input('shareholder_id');



    // Delete the shareholder record

    $deleted = DB::table('admin_shareholder')->where('id', $admin_shareholderId)->delete();



    if ($deleted) {

        return response()->json([

            'success' => true,

            'redirect_url' => url('broker-agent/agentprofile?tab=4'),

            'message' => 'Data deleted successfully.'

        ]);

    } else {

        return response()->json(['status' => 'error']);

    }

}



public function deleteCertificate(Request $request, $agent)

{

    $sos_certi = $request->input('certificate');



    $admin_shareholder = agent_admin::find($agent);

    if (!$admin_shareholder) {

        return response()->json(['error' => 'Agent not found'], 404);

    }



    $column = $sos_certi;

    $certi_name = $admin_shareholder->$column;



    if ($certi_name) {

        $certi_path = public_path("adminupload/{$certi_name}");

        if (file_exists($certi_path)) {

            unlink($certi_path);

        }

        DB::table('agents')->where('id', $agent)->update([$column => '']);

    }



    return response()->json(['message' => 'Certificate deleted successfully.']);



}



    function getadminshareinformation($id)

    {

        

        $admin_shareholder = admin_shareholder::findOrFail($id);

       

        return response()->json($admin_shareholder);

    }



    function updateadminformationsinfo(Request $request, $agent)

{

    dd($request->all());

    $admin_shareholder = agent_admin::find($agent); // Replace with your model



    if (!$admin_shareholder) {

        return redirect()->back()->with('error', 'Agent not found.');

    }

$admin_shareholder->typeofcorp = $request->input('typeofcorp');



    if ($request->hasFile('sos_certi_one')) {

        $filename = $request->sos_certi_one->getClientOriginalName();

        $sos_certi_one = time() . $filename;  

        s3_upload($request->sos_certi_one, 'public_main/sos_certificates', 's3', $sos_certi_one);

        $admin_shareholder->sos_certi_one = $sos_certi_one;

    }



    if ($request->hasFile('sos_certi_two')) {

        $filename = $request->sos_certi_two->getClientOriginalName();

        $sos_certi_two = time() . $filename;  

        s3_upload($request->sos_certi_two, 'public_main/sos_certificates', 's3', $sos_certi_two);

        $admin_shareholder->sos_certi_two = $sos_certi_two;

    }



    $admin_shareholder->save();



    return redirect('broker-agent/agentprofile?tab=4')

        ->with('success', 'Admin Shareholder information updated successfully.');

}



public function updateAgentSecurity(Request $request, $id)

{

    $request->validate([

        'locked' => 'required|in:0,1', // Validate locked input

    ]);



    $agent = agent_admin::findOrFail($id); // Fetch agent

    $old_locked_flag = $agent->locked;

    $locked = $request->locked;



    if ($locked != $old_locked_flag) {

        $agent->locked = $locked;



        if ($locked == 0) {

            // Agent is being unlocked

            $agent->first_login = 0;

            $agent->reset_attempts = 0;



            $seed = str_split('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()');

            shuffle($seed);

            $rand = '';

            foreach (array_rand($seed, 6) as $k) $rand .= $seed[$k];



            $email = $agent->email;



            if ($agent->type == 'Agent') {

                $name = $agent->fname . ' ' . $agent->lname;

            } else {

                $name = $agent->company_name;

            }



            $link = env('APP_URL') . '/live/broker-agent/unlock';



            $data = [

                'email' => $email,

                'name' => $name,

                'from' => 'vijay@domyinsurance.com',

                'code' => $rand,

                'link' => $link

            ];



            Mail::send('Mohan-BA-Admin/send_agent_unlock_email', $data, function ($message) use ($data) {

                $message->to($data['email'])

                    ->from($data['from'], 'Do My Insurance')

                    ->subject('Do My Insurance Agent Unlock Account');

            });



            $agent->vcode = $rand;

        }



        $agent->login_count = 0;

        $agent->save();

    }



    return redirect('broker-agent/agentprofile?tab=3')->with('success', 'Login information updated successfully.');

}



public function updateBusiness(Request $request, $id)

{

    $request->validate([

        'business_license_jurisdiction' => '|string|max:255',

        'business_license' => '|string|max:255',

        'business_license1' => '|string|max:255',

        'business_license2' => '|string|max:255',

        'business_license3' => '|string|max:255',

        'due_date2' => '|date',

        'type_of_agreement' => '|file|mimes:jpg,jpeg,png,pdf|max:2048',

    ]);



    $agent = agent_admin::findOrFail($id);



    // Handle file upload

    if ($request->hasFile('type_of_agreement')) {

        $file = $request->file('type_of_agreement');

        $s3Path = s3_upload($file, 'public_main/uploadlicense');

        $agent->type_of_agreement = basename($s3Path);

        $agent->bu_licdnsefile = s3_public_url($s3Path);

    }



    // Update business license info

    $agent->business_license_jurisdiction = $request->business_license_jurisdiction;

    $agent->business_license = $request->business_license;

    $agent->business_license1 = $request->business_license1;

    $agent->business_license2 = $request->business_license2;

    $agent->business_license3 = $request->business_license3;

    $agent->due_date2 = $request->due_date2;



    $agent->save();



    $tab = $request->tabtoredirect ?? 6;

    return redirect('broker-agent/agentprofile?tab=6')->with('success','Successfully Updated Business!');

}



private function formatDate($date)

{

    try {

        // Replace slashes with dashes

        $date = str_replace('/', '/', $date);



        // Try parsing in 'm/d/y' format

        $formattedDate = Carbon::createFromFormat('m/d/y', $date);



        // Adjust year if it's less than 2000

        if ($formattedDate->year < 2000) {

            $formattedDate->addCentury();

        }

    } catch (\Exception $e) {

        try {

            // Try parsing in 'm/d/Y' format

            $formattedDate = Carbon::createFromFormat('m/d/Y', $date);

        } catch (\Exception $e) {

            return null; // Return null if parsing fails

        }

    }



    return $formattedDate->format('m/d/Y');

}



public function brokeraddnotesrelatedinlice(Request $request)

{

    // Convert 'profession' array to comma-separated string if it's an array

    $professionString = is_array($request->profession) ? implode(',', $request->profession) : $request->profession;



    // Format effectivedate

    $effectivedate = !empty($request->effectivedate) ? $this->formatDate($request->effectivedate) : null;



    // Format duedate

    $duedate = !empty($request->duedate) ? $this->formatDate($request->duedate) : null;



    // Prepare data array for insertion

    $data = [

        'state' => $request->state,

        'agentlince_country' => $request->agentlince_country,

        'profession' => $professionString,

        'typeoflicense' => $request->typeoflicense,

        'license' => $request->license,

        'duedate' => $duedate,

        'effectivedate' => $effectivedate,

        'agent_id' => $request->agent_id,

    ];



    // File Upload

    if ($request->hasFile('Licensename')) {

        $file = $request->file('Licensename');

        $filename = time() . '_' . $file->getClientOriginalName();

        $s3Path = s3_upload($file, 'public_main/storage/Licensepdf', 's3', $filename);

        $data['licensename'] = basename($s3Path);

    }



    // Insert Data

    DB::table('Insurancelicense')->insert($data);



    // Redirect with success message

    $redirect_link = 'broker-agent/agentprofile?tab=6&active=2';

    return redirect($redirect_link)->with('success', 'Insurance license added successfully.');

}



public function brokerinsurancelidestroy (Request $request,$id) {

    

    $getdata=DB::table('Insurancelicense')->where('id',$id)->first();

    DB::table('Insurancelicense')->where('id',$id)->delete();



  $redirect_link = 'broker-agent/agentprofile?tab=6&active=2';

  return redirect($redirect_link)->with('success', 'Insurance license delete Successfully');



}



public function brokereditcoversationsheetinli(Request $request)

    {



        $returnValue = DB::table('Insurancelicense')->where('id',$request->id)->get()->toArray()[0];



        $statemaster=DB::table('statemaster')->where('countrycode',$returnValue->agentlince_country)->get();

        $dropdown=[];

        foreach ($statemaster as $key => $value) {

            $dropdown[]='

        <option value='.$value->code.'>'.$value->code.'</option>';

        }

       

        return response()->json([

                'returnValue'     =>$returnValue,

                'dropdown'     => $dropdown]);  

    }



    public function brokerupdatecoversationsheetedit(Request $request)

{

    try {

        $requestData = $request->all();

        $editNoteData = [];



        // Format effectivedate

        $effectivedate = !empty($request->effectivedate) ? $this->formatDate($request->effectivedate) : null;

        $editNoteData['effectivedate'] = $effectivedate;



        // Format duedate

        $duedate = !empty($request->duedate) ? $this->formatDate($request->duedate) : null;

        $editNoteData['duedate'] = $duedate;



        // Handle file upload for 'Licensename'

        if ($request->hasFile('Licensename')) {

            $file = $request->file('Licensename');

            $filename = time() . '_' . $file->getClientOriginalName();

            $s3Path = s3_upload($file, 'public_main/storage/Licensepdf', 's3', $filename);

            $editNoteData['licensename'] = basename($s3Path);

        }



        // Handle multiple selected professions

        $editNoteData['profession'] = is_array($requestData['profession']) ? implode(',', $requestData['profession']) : $requestData['profession'];



        // Update other fields

        $editNoteData['state'] = $requestData['state'] ?? null;

        $editNoteData['license'] = $requestData['license'] ?? null;



        // Update the record in the database

        if (!empty($requestData['liceince_id'])) {

            DB::table('Insurancelicense')

                ->where('id', $requestData['liceince_id'])

                ->update($editNoteData);

        }



        // Redirect with success message

        $redirect_link = 'broker-agent/agentprofile?tab=6&active=2';

        return redirect($redirect_link)->with('success', 'Insurance License Updated Successfully');



    } catch (\Exception $e) {

        return back()->with('error', 'Failed to update note: ' . $e->getMessage());

    }

}



public function brokeraddAgreement(Request $request) {

    if($request->hasFile('agreement_documents'))

    {

        $file = $request->file('agreement_documents');

        $s3Path = s3_upload($file, 'public_main/storage/agreement_documents');

        $filename = basename($s3Path);

        $returnValue = DB::table('Agent_agreement')

                ->insert([

            'agreement_name' => $request->agreement_name,

             'agent_id' =>$request->agent_id,

            'agreement_documents'=>$filename,

            'updated_at'=> date('y-m-d H:i:s'),

            'created_at'=> date('y-m-d H:i:s'),

        ]);   

    }else

    {

        $returnValue = DB::table('Agent_agreement')

                ->insert([

            'agreement_name' => $request->agreement_name,

            'agent_id' =>$request->agent_id,

            'updated_at'=> date('y-m-d H:i:s'),

            'created_at'=> date('y-m-d H:i:s'),

        ]);

    }

    $redirect_link = '/broker-agent/agentprofile?tab=6&active=3';

    return redirect($redirect_link)->with('success', 'Agreement Added Successfully');

}



public function brokerupdateagreement(Request $request) {



    $requestData = $request->all();

   if($file =  $request->hasFile('agreement_documents'))

   {

       $file = $request->file('agreement_documents');

       $s3Path = s3_upload($file, 'public_main/storage/agreement_documents');

       $filename = basename($s3Path);        

       $editNoteData = [];

       $editNoteData['agreement_name'] = $requestData['agreement_name'];

       $editNoteData['agreement_documents'] = $filename;

        $editNoteData['updated_at'] =  date('y-m-d H:i:s');

        $update = DB::table('Agent_agreement')->where('id', $requestData['agrement_id'])->update($editNoteData);





      

   }else

   {

      $editNoteData = [];

       $editNoteData['agreement_name'] = $requestData['agreement_name'];

        $editNoteData['updated_at'] =  date('y-m-d H:i:s');

        $update = DB::table('Agent_agreement')->where('id', $requestData['agrement_id'])->update($editNoteData);

   }

   $redirect_link = '/broker-agent/agentprofile?tab=6&active=3';

   return redirect($redirect_link)->with('success', 'Agreement Updated Successfully');

      

}

public function brokerAgreementdestroy(Request $request,$id) {

    

    $getdata=DB::table('Agent_agreement')->where('id',$id)->first();

    DB::table('Agent_agreement')->where('id',$id)->delete();



  $redirect_link = '/broker-agent/agentprofile?tab=6&active=3';

  return redirect($redirect_link)->with('success', 'Agreement delete Successfully');



}



public function brokeraddagentproductlice(Request $request)

{

    $requestData = $request->all();



    // Insert into the agent_licence_pro table

    $insert2 = DB::table('agent_licence_pro')->insert([

        'typeofinsurance' => $requestData['typeofinsurance'],

        'state' => $requestData['insuranceState'],

        'agent_id' => $requestData['agent_id']

    ]);



    // Response with success message

    $data = [];

    $data['message'] = 'Product added successfully';

    $data['data'] = $insert2;

    return response()->json($data);

}



public function brokeragentdeleteproduct($id)

{

    DB::table('agent_licence_pro')->where('id', $id)->delete();

    return back()->with('error', 'Your Record Deleted Successfully');

}





public function getagenidData(Request $request)

{

    // Validate input parameters

    $request->validate([

        'filename2' => 'required',

    ]);



    // Initialize the query

    $query = DB::table('agents')
    ->where('usertype', $request->filename2)
    ->orderBy(
        DB::raw('CAST(SUBSTRING_INDEX(agent_id, "-", -1) AS UNSIGNED)'),
        'desc'
    )
    ->pluck('agent_id'); // Get all 'agent_id' values



    // Fetch the first record from the sorted data

    $firstFilename = $query->first(); // First 'agent_id' from the sorted results



    // Set fallback value if no record exists

    $response = $firstFilename ?? 'DMI-AG-0000';



    // Return structured JSON response

    return response()->json([

        'status' => 'success',

        'data' => ['agent_id' => $response]

    ]);

}





public function getagenidDatavelue(Request $request)

{

    // Validate input parameters

    $request->validate([

        'filename2' => 'required',

    ]);



    $fl2 = '';

    if ($request->filename2 == "AG") {

        $fl2 = "Agent";

    } else if ($request->filename2 == "AGC") {

        $fl2 = "Agency";

    }



    // Initialize the query

    $query = DB::table('agents')

        ->where('usertype', $fl2)

        ->orderBy(DB::raw('CAST(SUBSTRING_INDEX(agent_id, "-", -1) AS UNSIGNED)'), 'desc')

        ->pluck('agent_id'); 
        // Get all 'agent_id' values



    // Fetch the first record from the sorted data

    $firstFilename = $query->first(); // First 'agent_id' from the sorted results



    // Set fallback value if no record exists

    $response = $firstFilename ?? 'DMI-AG-0000';



    // Return structured JSON response

    return response()->json([

        'status' => 'success',

        'data' => ['agent_id' => $response]

    ]);

}







public function getIdDataage(Request $request)

{



    $fl2 = '';

    if ($request->filename2 == "Agent") {

        $fl2 = "AG";

    } else if ($request->filename2 == "Agency") {

        $fl2 = "AGC";

    }



    $filename5 = 'DMI-' . $fl2 . '-' . $request->filename5;



    $record = DB::table('agents')

    ->where('agent_id', $filename5)

    ->where('usertype', $request->filename2)

    ->count();



    return $record > 0 ? '1' : '0';

}



public function brokeraddagentInsCommissionInfo(Request $request)

{

    $request->validate([

      

    ]);

    $agent_id = Auth::user()->id;

    $company = $request->input('commission_insurance_company');

    $billing = $request->input('commission_type_of_billing');

    $rate = $request->input('ins_commission_rate');

    $note = $request->input('commission_note');

    $states = implode(',', $request->input('commission_state'));



    DB::table('agent_commission_info')->insert([

        'agen_id' => $agent_id,

        'commission_insurance_company' => $company,

        'commission_type_of_billing' => $billing,

        'ins_commission_rate' => $rate,

        'commission_note' => $note,

        'statename' => $states,

    ]);



    return response()->json([

        'message' => 'Commission added successfully',

    ]);

}





    public function brokereditAgeCommissionInfo(Request $request)

    {

        $returnValue = DB::table('agent_commission_info')->where('id',$request->id)->get();

        return response()->json($returnValue);  

    }





    public function brokereditCommissionInfoagem(Request $request)

    {



        $statedata =$request->stateoldRepresent;

        $statename = implode(',', $statedata);



        $updaterefe=DB::table('agent_commission_info')->where('id',  $request->businessidupdate)

        ->update([

             'statename' =>  $statename,

            'commission_note'=> $request->commission_note

        ]);

        return redirect('/broker-agent/agentprofile?tab=12')->with('success', 'Record updated successfully.');

    }



    public function brokergetcompanyselectsate(Request $request)

    {

          $getallstate =DB::table('business_state')->where('insurancecompanyid',$request->company_id)->get();

          $alldata='';

          foreach ($getallstate as $key => $value) {

            $alldata.='<option value='.$value->statecode.'>'.$value->statecode.'</option>';

          }

          return response()->json($alldata); 

    }



    public function brokerageupdateInsCommission(Request $request, $id)

    {

            DB::table('agent_commission_info')->where('id',$id)->delete();

            // Return success response

            return redirect()->back()->with('success', 'Record updated successfully.');

        

    }



    public function updateStatus(Request $request, $id)

{

    $request->validate([

        'adminstatus' => '|string',

    ]);



    DB::table('agents')

        ->where('id', $id)

        ->update([

            'status' => $request->adminstatus,

            'updated_at' => now(), // Optional: update timestamp

        ]);



    return redirect('/broker-agent/agentprofile?tab=5')->with('success', 'Status updated successfully.');   

}

}





