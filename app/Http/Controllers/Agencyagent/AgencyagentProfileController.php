<?php


namespace App\Http\Controllers\Agencyagent;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\admin\customer;
use App\admin\agencyagent_agent;
use App\brokeragent\agentprofile;
use App\admin\agent_admin;
use App\admin\admin_shareholder;
use Auth;
use DB;

class AgencyagentProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
        $this->middleware('auth:agencyagent');
    }

    public function index()
    {
         $conversations = DB::table('conversation_sheet')->orderBy('created_at','desc')->get(); 
           $notes = DB::table('notes_sheet')->where('notetype_user','Member')->orderBy('created_at','desc')->get(); 
           $relatedNames = DB::table('relatednames')->get();
           $notesRelated = DB::table('notesrelateds')->get();     
        return view('Agencyagent/profile',compact(['conversations','notes','relatedNames','notesRelated']));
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


        $admindetail =  agencyagent_agent::find ($id);
        $admindetail->company_name = @$request->input('company_name');
        $admindetail->business_name = @$request->input('agency_name');
        $admindetail->address1 = @$request->input('basic_address1');
        $admindetail->address2 = @$request->input('basic_address2');
        $admindetail->city = @$request->input('basic_city');
        $admindetail->state = @$request->input('state');
        $admindetail->zip = @$request->input('basic_zip');  
        $admindetail->basic_telephone1 = @$request->input('basic_telephone1');
        $admindetail->basic_telephone_type1 = @$request->input('basic_telephone_type1');
        $admindetail->basic_ext1 = @$request->input('basic_ext1');
        $admindetail->basic_fax = @$request->input('basic_fax');
        $admindetail->company_website = @$request->input('company_website');
        $admindetail->email = @$request->input('email');
        $admindetail->fname = @$request->input('fname');
        $admindetail->mname = @$request->input('mname');
        $admindetail->lname = @$request->input('lname');
        $admindetail->resetdate = @$request->input('resetdate');
        $admindetail->resetdays = @$request->input('reset_days');
        
        

        /*$admindetail->mr = $request->input('mr');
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
        $admindetail->email  = $request->input('email');*/

        // $admindetail->username  = @$request->input('username');
         //$admindetail->newpassword = @$request->input('newpassword');
        // $admindetail->password  = bcrypt($request->newpassword);
        // $admindetail->resetdays = @$request->input('reset_days');
        $admindetail->que1  = @$request->input('que1');
         $admindetail->ans1 = @$request->input('ans1');
        $admindetail->que2  = @$request->input('que2');
        $admindetail->ans2 = @$request->input('ans2');
        $admindetail->que3  = @$request->input('que3');
        $admindetail->ans3 = @$request->input('ans3');

        // $admindetail->typeofservice  = @$request->input('typeofservice');
        // $admindetail->state_of_formation  = @$request->input('state_of_formation');
        // $admindetail->formation_legalname = @$request->input('formation_legalname');
        // $admindetail->contact_number  = @$request->input('contact_number');
         $admindetail->agent_fname = @$request->input('agent_fname');
         $admindetail->agent_mname  = @$request->input('agent_mname');
         $admindetail->agent_lname = @$request->input('agent_lname');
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

        return redirect('Agencyagent/profile')->with('success','Successfully Updated Information!');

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

        $admindetail =  agencyagent_agent::find ($id);
        $admindetail->address1 = @$request->input('address1');
        $admindetail->address2 = @$request->input('address2');
        $admindetail->city = @$request->input('city');
        $admindetail->state = @$request->input('state');
        $admindetail->zip = @$request->input('zip');  
        $admindetail->telephone1 = @$request->input('telephoneNo1');
        $admindetail->telephone1type = @$request->input('telephoneNo1Type');
        $admindetail->telephone1ext = @$request->input('ext1');

        $admindetail->telephone1 = @$request->input('telephoneNo2');
        $admindetail->telephone1type = @$request->input('telephoneNo2Type');
        $admindetail->telephone1ext = @$request->input('ext2');


        $admindetail->busfax = @$request->input('basic_fax');
        $admindetail->website = @$request->input('company_website');
        $admindetail->email = @$request->input('email');
        $admindetail->fname = @$request->input('firstName');
        $admindetail->mname = @$request->input('middleName');
        $admindetail->lname = @$request->input('lastName');

   
        $admindetail->newpassword = @$request->newpassword;
        $admindetail->password  = bcrypt($request->newpassword);
        $admindetail->resetdays = @$request->reset;
        $admindetail->resetdate = date('Y-m-d',strtotime($request->reset_date));
        $admindetail->question1  = @$request->question1;
        $admindetail->answer1 = @$request->answer1;
        $admindetail->question2  = @$request->question2;
        $admindetail->answer2 = @$request->answer2;
        $admindetail->question3  = @$request->question3;
        $admindetail->answer3 = @$request->answer3;
        $admindetail->first_login = 1;
        $admindetail->update();
        return redirect('Agencyagent/profile')->with('success','Successfully Updated Information!');
    }

    public function addcoversationsheetsagencyagent(Request $request)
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

        $condescription=$request->condescription;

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

                   'condescription' =>$condescription,

                   'connotes' =>$connotes,

                 

            ]);     

       

        

        return redirect()->back()->with('success','Record Added Successfully');

    }

     public function memberaddnotesrelateds(Request $request)

    {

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
        return back()->with('error','Your Record Deleted Successfully');
    }
    public function agencyagentupdatecoversationsheetedit(Request $request)
    {
        $requestData = $request->all();
        //echo"<pre>";print_r($requestData);die;
        $id=Auth::user()->id;
        $editNoteData['conrelatedname'] = $requestData['conrelatedname'];
        $editNoteData['condescription'] = $requestData['condescription'];
        $editNoteData['connotes'] = $requestData['connotes'];
         DB::table('conversation_sheet')->where('id',$requestData['cs_id'])->update($editNoteData);
         return redirect()->back()->with('success','Updated Data Successfully');
    }
    public function memberupdatenotesheet(Request $request)
    {
        $requestData = $request->all();
        $id=Auth::user()->id;
        $editNoteData['noterelated'] = $requestData['noterelated'];
        $editNoteData['notesrelatedcat'] = $requestData['notesrelatedcat'];
        $editNoteData['notes'] = $requestData['notes'];
         DB::table('notes_sheet')->where('id',$requestData['edit_notes_id'])->update($editNoteData);
         return redirect()->back()->with('success','Updated Data Successfully');
    }

    public function agencyageupdatearalatednamessheet(Request $request)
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
    public function destroy($id)
    {
        //
    }
    public function agencyagendeletecoversationsheet(Request $request, $id)
    {
        DB::table('conversation_sheet')->where('id',$id)->delete();
        
        return back()->with('error','Your Record Deleted Successfully');
    }
    public function agencyagentrelatednames(Request $request) {

        if (DB::table('relatednames')->where('relatednames', '=', $request->newopt)->exists()) {

        } else {

           $relatednames = DB::table('relatednames')->insert([
                    'relatednames' => $request->newopt,
                    'updated_at'   => date('Y-m-d H:i:s'),
                    'created_at'   => date('Y-m-d H:i:s'),
                ]);
            if ($relatednames) {

                return response()->json([

                            'status' => 'success',

                            'newopt' => $request->newopt]);

            } else {

                return response()->json([

                            'status' => 'error']);

            }

        }

    }
    public function agencyagenminusconveration(Request $request) {
        


        $conversation_sheet=DB::table('conversation_sheet')->get();
       $relatedNames1 = DB::table('relatednames')->get();
    
       return view('customers.layouts.minus_conversation_model')->with(['relatedNames1' => $relatedNames1,'conversation_sheet'=>$conversation_sheet]);

   }
   public function agencyageremoverelated(Request $request) {

    $id = $request->input('id');

    $relatedname = DB::table('relatednames')->where('id', $id)->first();

    $check = DB::table('conversation_sheet')->where('conrelatedname',$relatedname->relatednames)->get();

    if(count($check))

    {

        echo "Can not delete. Related to already used!";

    }

    else

    {

        $student = DB::table('relatednames')->where('id', $id)->delete();

        if ($student) {

            echo 'Data Deleted';

        }

    }        

}
}
