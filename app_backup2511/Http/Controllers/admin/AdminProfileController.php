<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\User;

use App\Models\admin_shareholder;

use App\Models\taxfederal;

use App\Models\Taxfederal_statetax;

use App\Models\taxstate;

use App\Models\Control;

use App\Models\admin_profession;

use App\Models\admin_professional;

use Illuminate\Support\Facades\Storage;

use App\Models\Adminupload;

use App\Models\taxfederalstate;

use App\Models\CorporationRenewRecord;


use View;

use Validator;


use Illuminate\Support\Facades\Redirect;
 

use Session;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;



class AdminProfileController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */



    public function __construct()

    {

      $this->middleware('auth');

    }



    public function index()

    {

        $total = admin_shareholder::where('void','0')->sum('agent_per');



        //$control = Control::All();

        $taxstate = taxstate::All();

        $admin2 = admin_shareholder::All();

        $upload = Adminupload::where('user_type','=','Admin')->get();

        $admin_shareholder=admin_shareholder::orderBy('agent_position', 'ASC')->where('void','0')->get();

        $agent=admin_shareholder::where('agent_position','=','Agent')->get()->first();

        $ceo=admin_shareholder::where('agent_position','=','CEO')->get()->first();

        $cfo=admin_shareholder::where('agent_position','=','CFO')->get()->first();

        $sece=admin_shareholder::where('agent_position','=','Secretary')->get()->first();

        $sec=admin_shareholder::where('agent_position','=','Sec')->get()->first();

        $admin_professional = admin_professional::All();
        $allowed_agentagancy = DB::table('admin_profile_agentandagency')->get();

        $upload1 = Adminupload::where('upload_name','=','SOS Certificate')->where('user_type','=','Admin')->first();

        $type = Auth::user()->typeofservice;

        $taxfederal= taxfederal::where('type_of_entity','=', $type)->first();

        $taxfederals = taxfederal::All();

        $taxfederal1= taxfederalstate::where('type_of_entity','=', $type)->first();

        $start = Auth::user()->lock1;

        $start1 = strtotime($start."+30 minutes");

        $end1 = strtotime($start);

        $ck =  $start1-$end1;

        $currentdate = strtotime(date('Y-m-d H:i:s'));

        $admin_notes = DB::table('notes')->where('admin_id','=','3')->where('type','=','admin')->orderBy('created_at','desc')->get(); 

        $buslicense1 = DB::table('admin_license')->select('*')->where('admin_id', '=',3)->orderBy('id', 'DESC')->get();

        $bankdata = DB::table('admin_bank')->select('*')->where('admin_id', '=',3)->orderBy('created_at','desc')->get(); 

        $carddata = DB::table('admin_credit_information')->select('*')->where('admin_id', '=',3)->orderBy('created_at','desc')->get(); 

        $bankmaster = DB::table('bankmaster')->orderby('bankname', 'asc')->get();

        $loandata = DB::table('admin_loan_information')->select('*')->where('admin_id', '=',3)->orderBy('created_at','desc')->get(); 

        $buslicense = DB::table('admin_license')->select('*')->where('admin_id', '=',3)->orderBy('id', 'DESC')->first(); 

        $last_renew_year_record = CorporationRenewRecord::orderBy('id','desc')->limit(1)->pluck('renew_year')->toArray();

        // var_dump($last_renew_year_record);

        $last_renew_year = date('Y',strtotime('-2 year'));

        if(!empty($last_renew_year_record)){

           $last_renew_year = (explode(',',$last_renew_year_record[0]));

           $last_renew_year = end($last_renew_year)+1;

        }



        if($currentdate >= $start1)

        {

            $returnValue = DB::table('users')->where('flag', '=', '3')->update(['flag' => '0']);

        }

        $usa_states=DB::table('statemaster')->where('countrycode','=', 'USA')->get();

        $ind_states=DB::table('statemaster')->where('countrycode','=', 'IND')->get();

        $allowed_states = DB::table('admin_professionals')->get();
       
        return view('/Mohan-BA-Admin/profile', compact(['taxfederals','buslicense1','buslicense','bankdata','carddata','loandata','bankmaster','admin_notes','taxfederal1','upload1','admin_shareholder','admin2','total','upload','admin_professional','allowed_agentagancy','taxstate','agent','ceo','cfo','sece','sec','taxfederal','last_renew_year','usa_states','ind_states','allowed_states']));

    }

    public function profile($tab)

    {

//        echo"<pre>";print_r($request->all());die;

        $total = admin_shareholder::sum('agent_per');



        //$control = Control::All();

        $taxstate = taxstate::All();

        $admin2 = admin_shareholder::All();

        $upload = Adminupload::where('user_type','=','Admin')->get();

        $admin_shareholder=admin_shareholder::orderBy('agent_position', 'ASC')->get();

        $agent=admin_shareholder::where('agent_position','=','Agent')->get()->first();

        $ceo=admin_shareholder::where('agent_position','=','CEO')->get()->first();

        $cfo=admin_shareholder::where('agent_position','=','CFO')->get()->first();

        $sece=admin_shareholder::where('agent_position','=','Secretary')->get()->first();

        $sec=admin_shareholder::where('agent_position','=','Sec')->get()->first();

        $admin_professional = admin_professional::All();

        $admin_professionlist = admin_profession::get();

        $upload1 = Adminupload::where('upload_name','=','SOS Certificate')->where('user_type','=','Admin')->first();

        $type = Auth::user()->typeofservice;

        $taxfederal= taxfederal::where('type_of_entity','=', $type)->first();

        $taxfederal1= taxfederalstate::where('type_of_entity','=', $type)->first();

        $start = Auth::user()->lock1;

        $start1 = strtotime($start."+30 minutes");

        $end1 = strtotime($start);

        $ck =  $start1-$end1;

        $currentdate = strtotime(date('Y-m-d H:i:s'));

        $admin_notes = DB::table('notes')->where('admin_id','=','3')->where('type','=','admin')->get();
        
        $bankdata = DB::table('admin_bank')->select('*')->where('admin_id', '=',3)->get();

        $carddata = DB::table('admin_credit_information')->select('*')->where('admin_id', '=',3)->get();

        $bankmaster = DB::table('bankmaster')->get();

        $loandata = DB::table('admin_loan_information')->select('*')->where('admin_id', '=',3)->get();
        
        if($currentdate >= $start1)

        {

            $returnValue = DB::table('users')->where('flag', '=', '3')->update(['flag' => '0']);

        }

        return view('/Mohan-BA-Admin/profile', compact(['admin_professionlist','bankdata','carddata','loandata','bankmaster','admin_notes','taxfederal1','upload1','admin_shareholder','admin2','total','upload','admin_professional','taxstate','agent','ceo','cfo','sece','sec','taxfederal']));

        //return view('/VARR-Admin/profile');

    }

    
    public function notedelete($id)

    { 

       $users = DB::table('notes')->where('id',$id)->delete();

       return redirect()->back()->with('error','Your Record Deleted Successfully');

       //return redirect('Ganesh-Admin/profile')->with('error','Your Record Deleted Successfully');

    }





    public function adminbankdelete($id)

    { 

       DB::table('admin_bank')->where('id',$id)->delete();

       return redirect()->back()->with('error','Your Record Deleted Successfully');

    }

    

    

    public function admincarddelete($id)

    { 

       DB::table('admin_credit_information')->where('id',$id)->delete();

       return redirect()->back()->with('error','Your Record Deleted Successfully');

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

        $requestData = $request->all();

    // Prepare the data for update
    $editNoteData = [
        'firstname' => $requestData['firstname'],
        //'lastname' => $requestData['lastname'],
        //'legalname' => $requestData['legalname']
    ];

    // Perform the update operation
    $update = DB::table('admin_profile_agentandagency')
                ->where('id', $requestData['id'])
                ->update($editNoteData);

    // Prepare the response data
    $data = [];
    if ($update) {
        $data['message'] = 'Your Record Update Successfully';
        $data['data'] = $requestData['id'];
    } else {
        $data['message'] = 'Failed to Update Record';
        $data['data'] = null;
    }

    // Check if the request expects a JSON response
    if ($request->expectsJson()) {
        return response()->json($data);
    }

    // For non-AJAX requests, redirect back with a session flash message
    return back()->with('status', $data['message']);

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
         /* $Referances = DB::table('tech_info')->where('id',$id)->first();
         return View('/Mohan-BA-Admin/profile',compact(['Referances'])); */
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

            $admindetail->federal_id  = $request->input('federal_id');

            $admindetail->type_form = $request->input('type_form');

            $admindetail->due_date = $request->input('due_date');

            $admindetail->typeofcorp1 = $request->input('typeofcorp1');

            $admindetail->typeofcorp_effect = $request->input('typeofcorp_effect');

            $admindetail->typeofcorp_effect_2 = $request->input('typeofcorp_effect_2');

            $admindetail->due_date_2= $request->input('due_date_2');

            $admindetail->due_date2= $request->input('due_date2');

            $admindetail->extension_due_date2 = $request->input('extension_due_date2');

            //$admindetail->due_date3= $request->input('due_date3');

    
            $admindetail->pro_license_required= $request->input('pro_license_required');
            /* $admindetail->lic_required= $request->input('lic_required'); */
            
            $admindetail->business_license_jurisdiction= $request->input('business_license_jurisdiction');

            $admindetail->fedral_state  = $request->input('fedral_state');

            $admindetail->state_id = $request->input('state_id');

            $admindetail->type_form1 = $request->input('type_form1');

            $admindetail->ex_date = $request->input('ex_date');

            $admindetail->business_license3 = $request->input('business_license3');

            $admindetail->business_license2 = $request->input('business_license2');

            $admindetail->business_license1 = $request->input('business_license1');

            $admindetail->business_license = $request->input('business_license');

    

    

            $admindetail->taxpayer_id = $request->input('taxpayer_id');

            $admindetail->holding_state  = $request->input('holding_state');

            $admindetail->unemployment_state = $request->input('unemployment_state');

            $admindetail->business_licence_jurisdiction  = $request->input('business_licence_jurisdiction');

            $admindetail->business_licence = $request->input('business_licence');

            $admindetail->expire_date = $request->input('expire_date');

            $agent_fname1 = $request->agent_fname1;

            $agent_mname1= $request->agent_mname1;

            $agent_lname1= $request->agent_lname1;

            $agent_position= $request->agent_position;

            $agent_position2=$request->agent_position1;

            $agent_per=$request->agent_per;

            $effective_date=$request->effective_date;

            $conid=$request->conid;

            $total = $request->total;

            
            $requestData = $request->all();
            if (isset($requestData['agent'])) {
                $share_holders = array_values($requestData['agent']);
            } else {
                
                $share_holders = [];
                
            }

        
            // $share_holders = array_values($request->all()['agent']);

           // echo "<pre>"; print_r($request->all()['agent']);

            //echo "<pre>"; print_r($share_holders);die;

            foreach($share_holders AS $key=>$share_holder){
              //  print_r($share_holder);
                //exit();

                if($share_holder['fname1'] != ""){

                    if($share_holder['conid'] > 0){

                        //update shareholder

                        admin_shareholder::where('id',$share_holder['conid'])

                            ->update([

                                'agent_fname1' => $share_holder['fname1'],

                                'agent_mname1' => $share_holder['mname1'],

                                'agent_lname1' => $share_holder['lname1'],

                                'agent_position' => $share_holder['position'],

                                'admin_id' => Auth::user()->id,

                                'agent_per' => $share_holder['per'],

                                'effective_date' => ($share_holder['effective_date'] != '') ? date('Y-m-d',strtotime($share_holder['effective_date'])) : null,

                            ]);

                    }else{

                        //add shareholder                    


                        $share_holder_data = new admin_shareholder;                    

                        $share_holder_data->agent_fname1 = $share_holder['fname1'];

                        $share_holder_data->agent_mname1 = $share_holder['mname1'];

                        $share_holder_data->agent_lname1 = $share_holder['lname1'];

                        $share_holder_data->agent_position = $share_holder['position'];

                        $share_holder_data->admin_id = Auth::user()->id;

                        $share_holder_data->agent_per = $share_holder['per'];

                        $share_holder_data->effective_date = ($share_holder['effective_date'] != '') ? date('Y-m-d',strtotime($share_holder['effective_date'])) : null;

                        $share_holder_data->save();
                    }

                }

            }

            $professional = $request->professional;

          
            $profession_state= $request->profession_state;

            $profession_epr_date= $request->profession_epr_date;

            $profession_Expiration_date= $request->profession_Expiration_date;

            $profession_license= $request->profession_license;

            $profession_license_type= $request->profession_license_type;
            if(isset($request->profession_license_typeagentname))
            {
                $profession_license_typeagentname= $request->profession_license_typeagentname;     
            }
           if(isset($request->profession_license_typeagentname1))
            {
                $profession_license_typeagentname= $request->profession_license_typeagentname1;     
            }
            

            $profession_note=$request->profession_note;

            $profession_id=$request->profession_id;

    

            $j = 0;

            $info = admin_professional::where('admin_id', '=', $id)->first();

               

            $noteid = $request->noteid;

            $adminnotes= $request->adminnotes;

            $subject= $request->subject;

            $k=0;

            $users = DB::table('notes')->where('admin_id', '=', $id)->first();

            if(!empty($adminnotes))

            {

                foreach($adminnotes as $notess)

                { 

                   $noteid1 = $noteid[$k];

                   $note1 =$adminnotes[$k];

                   $k++;

                   if(empty($noteid1))

                    {

                       $insert2 = DB::table('notes')->insert([
                                'notes'    => $note1,
                                'admin_id' => $id,
                                'type'     => 'Admin',
                                'subject'  => $subject,
                            ]);
                    }

                    else

                    {

                    $returnValue = DB::table('notes')->where('id', '=', $noteid1)

                    ->update([ 'notes' => $note1,

                               'admin_id' =>$id,

                               'type' =>'admin'

                    ]);    

                    $users = DB::table('notes')->where('notes','')->delete();

                    }

                }

            }



        $usa_state = $request->usa_state;

        $ind_state = $request->ind_state;

        DB::table('ins_states_licensed')->truncate();
        if(!empty($usa_state))
        {
        foreach($usa_state as $state)

        {

            DB::table('ins_states_licensed')->insert([

                'country' => 'USA',

                'state' => $state

            ]);

        }
    }
    if(!empty($ind_state))
    {
        foreach($ind_state as $state)

        {

            DB::table('ins_states_licensed')->insert([

                'country' => 'IND',

                'state' => $state

            ]);

        }
    }
      $status =   $admindetail->update();

      //dd($status);

        if($admindetail->update()) {

        return response()->json([

            'status'     => 'success',

             'newopt'     => $admindetail->company_name]);

                } else {

                return response()->json([

            'status' => 'error']);

    }

    return Redirect::to(url('Ganesh-Admin/profile?tab=8'));

    }



    public function checkpassword(Request $request)

    {    

     

     $data = $request->all();        

     $user = User::find(auth()->user()->id);

     if(!Hash::check($data['password'], $user->password))

     {

         $isAvailable = false;

     }

     else

     {

         $isAvailable = true;   

     }

     echo json_encode(

        array('valid' => $isAvailable));

    }

    

    public function getadminpassword(Request $request)

    {    

     

     $data = $request->all();        

     $user = User::find(auth()->user()->id);

     if(!Hash::check($data['password'], $user->password))

     {

         $isAvailable = false;

     }

     else

     {

         $isAvailable = true;   

     }

     echo json_encode(

        array('valid' => $isAvailable));

    }



    public function admindelete($id)

    { 

       $logoStatus = admin_shareholder::findOrFail($id);

       admin_shareholder::where('id',$id)->delete();

       return redirect('Ganesh-Admin/profile')->with('error','Your Record Deleted Successfully');

    }

    function adminshareinformation(request $request)
    {
        /* dd($request->all()); */
            $admin_shareholder = new admin_shareholder();
            $admin_shareholder->nametype = $request->input('nametype');
            $admin_shareholder->agent_fname1 = $request->input('agent_fname1');
            $admin_shareholder->agent_mname1 = $request->input('agent_mname1');
            $admin_shareholder->agent_lname1 = $request->input('agent_lname1');
            $admin_shareholder->agent_position = $request->input('agent_position');
            $admin_shareholder->agent_per = $request->input('agent_per');
            $admin_shareholder->effective_date = $request->input('effective_date');
            $admin_shareholder->agent_orignalissue = $request->input('agent_orignalissue');
            $admin_shareholder->agentstatus = $request->input('agentstatus');

            // Save the new record to the database
            $admin_shareholder->save();

            return redirect('Ganesh-Admin/profile?selectedtab=tab3primar#4')->with('success','Admin Shareholder information added successfully');

            // Redirect the user back with a success message
            //return redirect()->back()->with('tab', 'activ4')->with('success', 'Admin Shareholder information added successfully.');
    }
    function deleteadminshareinformation(Request $request)
    {
        $admin_shareholderId = $request->input('shareholder_id');

        // Delete the shareholder record
        $deleted = DB::table('admin_shareholder')->where('id', $admin_shareholderId)->delete();

        if($deleted){
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    function getadminshareinformation($id)
    {
        $admin_shareholder = admin_shareholder::findOrFail($id);
        return response()->json($admin_shareholder);
    }
    function updateadminshareinformation(Request $request)
    {
       
        // Fetch the shareholder details by ID
        $admin_shareholder = admin_shareholder::findOrFail($request->input('agent_id')); 

        // Update the shareholder details based on the form data
        $admin_shareholder->nametype = $request->input('nametype');
        $admin_shareholder->agent_fname1 = $request->input('agent_fname1');
        $admin_shareholder->agent_mname1 = $request->input('agent_mname1');
        $admin_shareholder->agent_lname1 = $request->input('agent_lname1');
        $admin_shareholder->agent_position = $request->input('agent_position');
        $admin_shareholder->agent_per = $request->input('agent_per');
        $admin_shareholder->effective_date = $request->input('effective_date');
        $admin_shareholder->agent_orignalissue = $request->input('agent_orignalissue');
        $admin_shareholder->agentstatus = $request->input('agentstatus');

        // Save the updated shareholder details
        $admin_shareholder->save();
        return redirect('Ganesh-Admin/profile?selectedtab=tab3primar#4')->with('success','Admin Shareholder information update successfully');
       // return redirect()->back()->with('tab', 'activ4')->with('success', 'Admin Shareholder information update successfully');
    }



    public function admindelete1($id)

    { 

       $logoStatus = admin_professional::findOrFail($id);

       admin_professional::where('id',$id)->delete();

       return redirect('Ganesh-Admin/profile?tab=6&active=2')->with('error','Professional License Record Deleted Successfully');

    }
    
    public function adminagentdelete(Request $request)
    {
        $data=$request->all();
        $logoStatus = DB::table('admin_profile_agentandagency')->where('id', $data['id'])->first();
        if ($logoStatus) {
            DB::table('admin_profile_agentandagency')->where('id', $data['id'])->delete();
             $data = "Your Record Deleted Successfully";
            return response()->json($data);
        } else {
             $data = "Record not found";
            return response()->json($data);
        }
    }
    

    public function getcontrol1(Request $request)

    {

    $data = Control::select('controlname')->where('statename',$request->id)->take(100)->get();
    return response()->json($data);  
    }

    /* public function getform1(Request $request)
    {
    $data = taxfederal::select('authority_name','short_name','telephone','address','city','zip','website_link_name')->where('typeofcorp',$request->id)->take(100)->get();

    return response()->json($data);  
    } */

    public function getformss(Request $request)
    {
    $data = taxfederal::select('authority_name','extension_due_date','short_name','telephone','formname','address','due_date','city','zip','website_link_name','typeofform')->where('telephone',$request->id)->take(100)->get();
    return response()->json($data);  
    }

    public function getfaderal(Request $request)
    {
      // $silver = DB::table("taxfederalstates")->select("taxfederalstates.state1");
      //$data = DB::table("taxfederals")->select("taxfederals.shortname")->where('type_of_entity',$request->id)->unionAll($silver)->count();     
    /* $data = DB::table('taxfederals')->select('taxfederals.type_of_entity as type_of_entity','taxfederals.type as type','taxfederals.fedaralform as fedaralform','taxfederals.due_date as due_date','taxfederals.telephone as telephone','taxfederals.extensionallow as extensionallow','taxfederals.shortname as shortname','taxfederals.extension_due_date as extension_due_date','taxfederals.federal_fax_authotiry as federal_fax_authotiry','taxfederals.reminder as reminder','taxfederals.notification as notification','taxfederals.warning as warning',
    'taxfederalstates.state1 as state1','taxfederalstates.form1 as form1','taxfederalstates.due_date1 as due_date1','taxfederalstates.extension1 as extension1','taxfederalstates.ext_due_date1 as ext_due_date1','taxfederalstates.authotitoes1 as authotitoes1','taxfederalstates.website_link_name1 as website_link_name1','taxfederalstates.federalid as federalid')
        ->leftJoin('taxfederalstates', function($join){ $join->on('taxfederals.type_of_entity', '=', 'taxfederalstates.type_of_entity');})
        ->where('taxfederals.type_of_entity', '=', $request->id)->take(100)->get();   */  

        $data = taxfederal::select('authority_name','payroll_department_name','extension_due_date','short_name','typeofform1','due_date','authority_level','typeofform','payroll_name','payroll','website_link_name','formname')->where('authority_name',$request->id)->take(100)->get();
    return response()->json($data); 

    //$data = taxfederalstate::select('state1','type','form1','due_date1','extension1','ext_due_date1','authotitoes1','website_link_name1','federalid')->where('type_of_entity',$request->id)->take(100)->get();    

    // $data = taxfederal::select('type_of_entity','type','fedaralform','due_date','telephone','extensionallow','shortname','extension_due_date','federal_fax_authotiry','reminder','notification','warning')->where('type_of_entity',$request->id)->take(100)->get();

    

   // $silver= DB::table("taxfederalstates")->select('taxfederalstates.state1','taxfederalstates.type','taxfederalstates.form1','taxfederalstates.due_date1','taxfederalstates.extension1','taxfederalstates.ext_due_date1','taxfederalstates.authotitoes1','taxfederalstates.website_link_name1','taxfederalstates.federalid')->where('type_of_entity',$request->id)->take(100)->get();    

  //  $data =  DB::table("taxfederals")->select('taxfederals.type_of_entity','taxfederals.type','taxfederals.fedaralform','taxfederals.due_date','taxfederals.telephone','taxfederals.extensionallow','taxfederals.shortname','taxfederals.extension_due_date','taxfederals.federal_fax_authotiry','taxfederals.reminder','taxfederals.notification','taxfederals.warning')->where('type_of_entity',$request->id)->take(100)->get();

    

    return response()->json($data);  

    }

    public function getfaderalss(Request $request)
    {
    /* $data = Taxfederal_statetax::select('*')->where('authority_name',$request->id)->where('statename',$request->statename)->get(); */
    $data = DB::table('state_authorities')->where('authority_name',$request->id)->where('statename',$request->statename)->get();
    return response()->json($data);  
    }

    public function getimages(Request $request)

    {

        $data = Adminupload::select('upload_name','upload')->where('upload_name',$request->id)->take(100)->get();

        if(! $data)

        {

            $data = "File not Uploaded";

            return response()->json($data); 

        }

        else

        {

            return response()->json($data);  

        }

    }

    public function getfederaldata() {
    }

    public function getcounty2(Request $request)

    {

        $data = taxstate::select('county','id','countycode','zip')->where('type',$request->id)->where('state',$request->state)->take(1000)->get();

        return response()->json($data);  

    }


    public function getcountycode2(Request $request)

    {

        $data = taxstate::select('countycode','id')->where('county',$request->id)->take(1000)->get();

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

    

    public function addNotes(Request $request)
    {
       $requestData = $request->all();
       
        $insert2 = DB::table('notes')->insert([
            'notes'         => $requestData['notes'],
            'admin_id'      => $requestData['id'],
            'type'          => $requestData['type'],
            'subject'       => $requestData['subject'],
            'type_of_notes' => $requestData['type_of_notes'],
        ]);       
        $data = [];
        /* $data['message'] = 'Your Record Insert Successfully';
        $data['data'] = $insert2;
        return response()->json($data);   */

        if ($insert2) {
            return response()->json([
                'success' => true,
                'redirect_url' => url('Ganesh-Admin/profile?tab=8primar#note'),
                'message' => 'Your Record Add Successfully.',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'redirect_url' => url('Ganesh-Admin/profile?tab=8primar#note'),
                'message' => 'Failed to Add the record.',
            ]);
        }
    }
    
    public function editAdminNotesheet(Request $request)
    {
        $returnValue = DB::table('notes')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }

    public function updateAdminNotesheet(Request $request){

        $requestData = $request->all();

       //echo"<pre>";print_r($requestData);die;

        $editNoteData = [];

        $editNoteData['id'] = $requestData['editnoteid'];

        $editNoteData['subject'] = $requestData['editsubject'];

        $editNoteData['type_of_notes'] = $requestData['edit_type_of_notes'];

        $editNoteData['notes'] = $requestData['editadminnotes'];

         $update = DB::table('notes')->where('id', $editNoteData['id'])->update($editNoteData);

         $data = [];

         if ($update) {
            return response()->json([
                'success' => true,
                'redirect_url' => url('Ganesh-Admin/profile?tab=8primar#note'),
                'message' => 'Your Record Updated Successfully.',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'redirect_url' => url('Ganesh-Admin/profile?tab=8primar#note'),
                'message' => 'Failed to Updated the record.',
            ]);
        }

    }

    public function deleteAdminNotesheet($id)

    {

        DB::table('notes')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/profile?selectedtab=tab3primar#8')->with('error','Your Record Deleted Successfully');

    }


    public function addBanking(Request $request)

    {

        $requestData = $request->all();
$bank_name = $request->bank_name;
$nick_name = $request->nick_name;
$fourdigit = $request->fourdigit;
$opendate = $request->opendate;
$stubs = $request->stubs;
$statement = $request->statement;
$bankstatus = $request->bankstatus;
$closedate = $request->closedate;
$banking_notes = $request->banking_notes;

$bankdetails = DB::table('admin_bank')->insert([
    'admin_id'      => Auth::user()->id,
    'bank_name'     => $bank_name,
    'nick_name'     => $nick_name,
    'fourdigit'     => $fourdigit,
    'opendate'      => $opendate,
    'stubs'         => $stubs,
    'statement'     => $statement,
    'bankstatus'    => $bankstatus,
    'closedate'     => $closedate,
    'banking_notes' => $banking_notes,
]);

// Redirect back with a success message
return Redirect::to(url('Ganesh-Admin/profile?tab=7'));
    }

    public function editAdminBanking(Request $request)

    {

//         echo "<pre>";

//         print_r($request->all());die;

        $returnValue = DB::table('admin_bank')->where('id',$request->id)->get()->toArray()[0];

//        return view('Mohan-BA-Admin.employee.conversation_model')->with(['returnValue'=>$returnValue,'relatedNames'=>$relatedNames,'insuranceCompany'=>$insuranceCompany,'listemployeeuser'=>$listemployeeuser]);

        return response()->json($returnValue);  

    }

    public function updateAdminBanking(Request $request){

        $requestData = $request->all();

        $editBankingData = [];

        $editBankingData['id'] = $requestData['editbankingid'];

        $editBankingData['admin_id'] = $requestData['edit_admin_id'];

        $editBankingData['bank_name'] = $requestData['edit_bank_name'];

        $editBankingData['nick_name'] = $requestData['edit_nick_name'];

        $editBankingData['fourdigit'] = $requestData['edit_fourdigit'];

        $editBankingData['statement'] = $requestData['edit_statement'];

        $editBankingData['stubs'] = $requestData['edit_stubs'];

        $editBankingData['bankstatus'] = $requestData['edit_bankstatus'];

        if($requestData['edit_banking_notes1']){

            $editBankingData['banking_notes'] = $requestData['edit_banking_notes1'];

            $editBankingData['closedate'] = $requestData['edit_closedate'];

        }

        else{

            $editBankingData['opendate'] = $requestData['edit_opendate'];

            $editBankingData['banking_notes'] = $requestData['edit_banking_notes1'];

        }

         /* $update = DB::table('admin_bank')->where('id', $editBankingData['id'])->update($editBankingData);

          $data = [];

         $data['message'] = 'Your Record Update Successfully';

         $data['data'] = $update;

         return response()->json([
            'success' => true,
            'redirect_url' => url('Ganesh-Admin/profile?tab=7'),
            'message' => 'Data updated successfully.'
            ]); */

            $update = DB::table('admin_bank')
            ->where('id', $editBankingData['id'])
            ->update($editBankingData);
    
        $data = [];
    
        if ($update) {
            $data['message'] = 'Your Record Update Successfully';
            $data['data'] = $update;
    
            // Return JSON response with a redirect URL
            return response()->json([
                'success' => true,
                'redirect_url' => url('Ganesh-Admin/profile?tab=7'),
                'message' => 'Data updated successfully.'
            ]);
        } else {
            // Handle no changes or failure scenario
            return response()->json([
                'success' => false,
                'message' => 'No changes were made.'
            ]);
        }
    }


 
            
        /*  return response()->json($data);  

         // Redirect back with a success message
          return redirect('https://domyinsurance.com/live/Ganesh-Admin/profile?tab=7')->with('success', $data['message']); 
    } */

    public function deleteAdminBanking($id)

    {
      
        DB::table('admin_bank')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/profile?tab=7
         ')->with('error','Your Record Deleted Successfully');

    }

    
    public function addCreditCard(Request $request)

    {
        $requestData = $request->all();
        $card_bank_name = $request->card_bank_name;
        $card_nick_name = $request->card_nick_name;
        $card_fourdigit = $request->card_fourdigit;
        $card_statement = $request->card_statement;
        $card_notes = $request->card_notes;
        $card_opendate = $request->card_opendate;
        $card_bankstatus = $request->card_bankstatus;
        $card_closedate = $request->card_closedate;
       
       $bankdetails = DB::table('admin_credit_information')->insert([
                'admin_id'         => Auth::user()->id,
                'card_bank_name'   => $card_bank_name,
                'card_nick_name'   => $card_nick_name,
                'card_fourdigit'   => $card_fourdigit,
                'card_statement'   => $card_statement,
                'card_notes'       => $card_notes,
                'card_opendate'    => $card_opendate,
                'card_bankstatus'  => $card_bankstatus,
                'card_closedate'   => $card_closedate,
            ]);    
        return redirect('Ganesh-Admin/profile?tab=7primar#credit_card_information
         ')->with('success', 'Your Data successfully inserted.');
            

    }

    public function editAdminCreditCard(Request $request)

    {

//         echo "<pre>";

//         print_r($request->all());die;

        $returnValue = DB::table('admin_credit_information')->where('id',$request->id)->get()->toArray()[0];

//        return view('Mohan-BA-Admin.employee.conversation_model')->with(['returnValue'=>$returnValue,'relatedNames'=>$relatedNames,'insuranceCompany'=>$insuranceCompany,'listemployeeuser'=>$listemployeeuser]);

        return response()->json($returnValue);  

    }

    public function updateAdminCreditCard(Request $request){

        $requestData = $request->all();

        //echo"<pre>";print_r($requestData);die;

        $editCardData = [];

        $editCardData['id'] = $requestData['editcreditcardid'];

        $editCardData['admin_id'] = $requestData['edit_card_admin_id'];

        $editCardData['card_bank_name'] = $requestData['edit_card_bank_name'];

        if (!empty($requestData['edit_card_nick_name'])) {
            $editCardData['card_nick_name'] = $requestData['edit_card_nick_name'];
        } elseif (!empty($requestData['edit_card_nick_name1'])) {
            $editCardData['card_nick_name'] = $requestData['edit_card_nick_name1'];
        }


        $editCardData['card_fourdigit'] = $requestData['edit_card_fourdigit'];

        $editCardData['card_statement'] = $requestData['edit_card_statement'];

        $editCardData['card_bankstatus'] = $requestData['edit_card_bankstatus'];

        $editCardData['card_opendate'] = $requestData['edit_card_opendate'];

        $editCardData['card_notes'] = $requestData['edit_card_notes'];

        if($requestData['edit_card_closedate']){

            $editCardData['card_closedate'] = $requestData['edit_card_closedate'];

        }

         /* $update = DB::table('admin_credit_information')->where('id', $editCardData['id'])->update($editCardData);

         $data = [];

         $data['message'] = 'Your Record Update Successfully';

         $data['data'] = $update;

         return response()->json($data);  */

         $update = DB::table('admin_credit_information')->where('id', $editCardData['id'])->update($editCardData);

         $data = [];

         if ($update) {
            $data['message'] = 'Your Record Update Successfully';
            $data['data'] = $update;
    
            // Return JSON response with a redirect URL
            return response()->json([
                'success' => true,
                'redirect_url' => url('Ganesh-Admin/profile?tab=7primar#credit_card_information'),
                'message' => 'Data updated successfully.'
            ]);
        } else {
            // Handle no changes or failure scenario
            return response()->json([
                'success' => true,
                'redirect_url' => url('Ganesh-Admin/profile?tab=7primar#credit_card_information'),
                'message' => 'Data updated successfully.'
            ]);
        }

    }

    public function deleteAdminCreditCard($id)

    {

        DB::table('admin_credit_information')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/profile?tab=7primar#credit_card_information
         ')->with('error','Your Record Deleted Successfully');

    }

    

    public function addLoan(Request $request)

    {

$types_of_loan = $request->input('types_of_loan');

 if ($types_of_loan === 'Business Loan' || $types_of_loan === 'Property Loan') {
    $loan_nick_name = $request->input('loan_nick_name_select'); 
} else {
    $loan_nick_name = $request->input('loan_nick_name');
}
$loan_fourdigit = $request->input('loan_fourdigit');
$loan_statement = $request->input('loan_statement');
$loan_status = $request->input('loan_status');
$loan_opendate = $request->input('loan_opendate');
$loan_notes = $request->input('loan_notes', ''); 
$loan_closedate = $request->input('loan_closedate', null);

$inserted = DB::table('admin_loan_information')->insert([
    'admin_id'       => Auth::user()->id,
    'types_of_loan'  => $types_of_loan,
    'loan_nick_name' => $loan_nick_name,
    'loan_fourdigit' => $loan_fourdigit,
    'loan_statement' => $loan_statement,
    'loan_opendate'  => date('Y-m-d', strtotime($loan_opendate)),
    'loan_status'    => $loan_status,
    'loan_closedate' => $loan_closedate
        ? date('Y-m-d', strtotime($loan_closedate))
        : null,
    'loan_notes'     => $loan_notes,
]);

 return redirect('Ganesh-Admin/profile?tab=7primar#loan_information
         ')->with('success', 'Loan Information successfully inserted.');
     

}

    public function editAdminloan(Request $request)

    {

         //echo "<pre>";

         //print_r($request->all());die;

        $returnValue = DB::table('admin_loan_information')->where('id',$request->id)->get()->toArray()[0];

//        return view('Mohan-BA-Admin.employee.conversation_model')->with(['returnValue'=>$returnValue,'relatedNames'=>$relatedNames,'insuranceCompany'=>$insuranceCompany,'listemployeeuser'=>$listemployeeuser]);

        return response()->json($returnValue);  

    }

    /* public function updateAdminLoan(Request $request){

        $requestData = $request->all();

        //echo"<pre>";print_r($requestData);die;

        $editLoanData = [];

        $editLoanData['id'] = $requestData['editloanid'];

        $editLoanData['admin_id'] = $requestData['edit_loan_admin_id'];

        $editLoanData['types_of_loan'] = $requestData['edit_types_of_loan'];

        $editLoanData['loan_nick_name'] = $requestData['edit_loan_nick_name'];

        $editLoanData['loan_fourdigit'] = $requestData['edit_loan_fourdigit'];

        $editLoanData['loan_statement'] = $requestData['edit_loan_statement'];

        $editLoanData['loan_status'] = $requestData['edit_loan_status'];

        $editLoanData['loan_opendate'] = $requestData['edit_loan_opendate'];

        $editLoanData['loan_notes'] = $requestData['edit_loan_notes'];

        if($requestData['edit_loan_closedate']){

            $editLoanData['loan_closedate'] = $requestData['edit_loan_closedate'];

        }

        $update = DB::table('admin_loan_information')
        ->where('id', $editLoanData['id'])
        ->update($editLoanData);

    if ($update) {
        return response()->json([
            'success' => true,
            'redirect_url' => url('Ganesh-Admin/profile?tab=7primar#loan_information'),
            'message' => 'Your Record Update Successfully.',
        ]);
    } else {
        return response()->json([
            'success' => false,
            'redirect_url' => url('Ganesh-Admin/profile?tab=7primar#loan_information'),
            'message' => 'Failed to update the record.',
        ]);
    }

    } */

    public function updateAdminLoan(Request $request)
{
    $requestData = $request->all();

    // Determine which field to use for loan_nick_name
    if ($requestData['edit_types_of_loan'] === 'Business Loan' || $requestData['edit_types_of_loan'] === 'Property Loan') {
        $loanNickName = $requestData['edit_loan_nick_name_select']; // use dropdown
    } else {
        $loanNickName = $requestData['edit_loan_nick_name']; // use text input
    }

    // Prepare data for update
    $editLoanData = [
        'admin_id' => $requestData['edit_loan_admin_id'],
        'types_of_loan' => $requestData['edit_types_of_loan'],
        'loan_nick_name' => $loanNickName,
        'loan_fourdigit' => $requestData['edit_loan_fourdigit'],
        'loan_statement' => $requestData['edit_loan_statement'],
        'loan_status' => $requestData['edit_loan_status'],
        'loan_opendate' => $requestData['edit_loan_opendate'],
        'loan_notes' => $requestData['edit_loan_notes'],
    ];

    // Add closedate if present
    if (!empty($requestData['edit_loan_closedate'])) {
        $editLoanData['loan_closedate'] = $requestData['edit_loan_closedate'];
    }

    // Update the record
    $update = DB::table('admin_loan_information')
        ->where('id', $requestData['editloanid'])
        ->update($editLoanData);

    if ($update) {
        return response()->json([
            'success' => true,
            'redirect_url' => url('Ganesh-Admin/profile?tab=7primar#loan_information'),
            'message' => 'Your Record Updated Successfully.',
        ]);
    } else {
        return response()->json([
            'success' => false,
            'redirect_url' => url('Ganesh-Admin/profile?tab=7primar#loan_information'),
            'message' => 'Failed to update the record.',
        ]);
    }
}


    public function deleteAdminLoan($id)

    {

        DB::table('admin_loan_information')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/profile?tab=7primar#loan_information
         ')->with('error','Loan Information Deleted Successfully');

    }

    public function workstatus()

    {

        return view('Mohan-BA-Admin.workstatus');

    }



    /*

    *

    *this function is use to delete admin profile SOS certificates

    */

    public function deleteCertificate(Request $request)
{
    $sos_certi = $request->input('certificate');

    if ($sos_certi == 'sos_certi_one') {

        $certi_name = Auth::user()->sos_certi_one;

        if (!empty($certi_name)) {

            // S3 private file path
            $certi_path = 'internal/adminupload/' . $certi_name;

            // Delete from S3
            Storage::disk('s3')->delete($certi_path);

            // Clear filename from DB
            DB::table('users')
                ->where('id', Auth::user()->id)
                ->update([
                    'sos_certi_one' => ''
                ]);
        }
    }

    if ($sos_certi == 'sos_certi_two') {

        $certi_name = Auth::user()->sos_certi_two;

        if (!empty($certi_name)) {

            // S3 private file path
            $certi_path = 'internal/adminupload/' . $certi_name;

            // Delete from S3
            Storage::disk('s3')->delete($certi_path);

            // Clear filename from DB
            DB::table('users')
                ->where('id', Auth::user()->id)
                ->update([
                    'sos_certi_two' => ''
                ]);
        }
    }

    return redirect('Ganesh-Admin/profile?tab=4')
        ->with('success', 'Certificate Deleted Successfully');
}

   

    public function addagentanyde(Request $request)
{
    if ($request->has('legalname')) {
        $dataToInsert = [
            'type' => $request->type,
            'legalname' => $request->legalname,
            'firstname' => $request->fname,
            'lastname' => $request->lname
        ];
    } else {
        $dataToInsert = [
            'type' => $request->type,
            'firstname' => $request->fname,
            'lastname' => $request->lname
        ];
    }

    $inserted = DB::table('admin_profile_agentandagency')->insert($dataToInsert);

    if ($inserted) {
        return response()->json([
            'message' => 'Added Successfully',
            'data' => $dataToInsert
        ], 200);
    } else {
        return response()->json([
            'message' => 'Failed to insert data',
        ], 500);
    }
}

    public function addContactInsurance(Request $request)
{
    $requestData = $request->all();
    $admin_id = Auth::user()->id;
    $licenfile = '';

    // 1. License Copy Upload (Using Updated Helper & Error Handling)
    if ($request->hasFile('licensecopy') && $request->file('licensecopy')->isValid()) {
        try {
            // Upload to S3 internal/adminupload (Original name handled by helper)
            $storedPath = s3_upload(
                $request->file('licensecopy'),
                'internal/adminupload'
            );

            if ($storedPath) {
                // Only filename in DB
                $licenfile = basename($storedPath);
            }
        } catch (\Exception $e) {
            \Log::error('S3 Upload Error License Copy: ' . $e->getMessage());
        }
    } else {
        // 2. Generate PDF if no file is uploaded
        $datetime = date('m/d/Y - H:i:s');

        if ($request->has('lic')) {
            // Dynamic logo URL
            $logo = s3_public_url('admincss/img/logo.png');

            $professiontype = $requestData['professiontype'] ?? '';
            $professional = $requestData['professional'] ?? '';
            $profession_priority = $requestData['profession_priority'] ?? '';
            $profession_state = $requestData['profession_state'] ?? '';
            $editlic = $requestData['lic'];
            $profession_license = $requestData['profession_license'] ?? '';
            $profession_note = $requestData['profession_note'] ?? '';
            $profession_epr_date = $requestData['profession_epr_date'] ?? '';
            $profession_Expiration_date = $requestData['profession_Expiration_date'] ?? '';
            $dateof_payment = date('Y-m-d H:i:s');

            // Generate PDF
            require base_path('storage/app/public/libs/fdpf/fpdf.php');

            $pdf = new \FPDF();
            $pdf->AddPage();

            // Add logo (Try-catch in case server config blocks remote URLs)
            try {
                $pdf->Image($logo, 80, 10, 50);
            } catch (\Exception $e) {
                \Log::warning('FPDF Logo Issue: ' . $e->getMessage());
            }

            $pdf->Ln(40);
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
            $pdf->Ln(5);

            $licensePeriod = '';
            if ($profession_priority == 1) {
                $licensePeriod = 'Annually';
            } elseif ($profession_priority == 2) {
                $licensePeriod = 'Bi Annual';
            } else {
                $licensePeriod = 'Other';
            }

            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, 'Type : ' . $professiontype, 0, 1, 'L');
            $pdf->Cell(0, 10, 'Admin ID : Admin', 0, 1, 'L');
            $pdf->Cell(0, 10, 'Professional : ' . $professional, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Period : ' . $licensePeriod, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License No : ' . $profession_license, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Note : ' . $profession_note, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Issue Date : ' . $profession_epr_date, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Expiry Date : ' . $profession_Expiration_date, 0, 1, 'L');
            $pdf->Cell(0, 10, 'Done By: Admin ' . $datetime, 0, 1, 'L');

            // Generate PDF in memory
            $pdfFilename = time() . '_license.pdf';
            $pdfContent = $pdf->Output('S');

            // Upload generated PDF to S3
            $pdfPath = 'internal/adminupload/' . $pdfFilename;
            
            try {
                Storage::disk('s3')->put($pdfPath, $pdfContent);
                // Only filename in DB
                $licenfile = $pdfFilename;
            } catch (\Exception $e) {
                \Log::error('S3 PDF Generate Error: ' . $e->getMessage());
            }
        }
    }

    // 3. Database Insert
    DB::table('admin_professionals')->insert([
        'profession_state' => $requestData['profession_state'] ?? null,
        'professional' => $requestData['professional'] ?? null,
        'editlic' => isset($requestData['lic']) ? $requestData['lic'] : null,
        'profession_license' => $requestData['profession_license'] ?? null,
        'profession_epr_date' => $requestData['profession_epr_date'] ?? null,
        'profession_Expiration_date' => $requestData['profession_Expiration_date'] ?? null,
        'profession_note' => $requestData['profession_note'] ?? null,
        'admin_id' => $admin_id,
        'licensecopy' => $licenfile,
        'professiontype' => $requestData['professiontype'] ?? null,
        'profession_priority' => $requestData['profession_priority'] ?? null,
    ]);

    return redirect('Ganesh-Admin/profile?tab=6&active=2')->with('success', 'Professional License added Successfully');
}

    public function editContactInsurance(Request $request)
{
    $requestData = $request->all();
    $licenfile = '';
    
    // 1. License Copy Upload (Using Updated Helper & Error Handling)
    if ($request->hasFile('licensecopy') && $request->file('licensecopy')->isValid()) {
        try {
            // Upload to S3 internal/adminupload (Original name handled by helper)
            $storedPath = s3_upload(
                $request->file('licensecopy'),
                'internal/adminupload'
            );

            if ($storedPath) {
                // Only filename in DB
                $licenfile = basename($storedPath);
            }
        } catch (\Exception $e) {
            \Log::error('S3 Upload Error License Copy Edit: ' . $e->getMessage());
        }
    } else {
        // 2. Generate PDF if no file is uploaded and "lic" is checked
        $datetime = date('m/d/Y - H:i:s');
        
        if ($request->has('lic')) {
            // Dynamic logo URL
            $logo = s3_public_url('admincss/img/logo.png');

            $professiontype = $requestData['professiontype'] ?? '';
            $professional = $requestData['professional_'] ?? '';
            $profession_priority = $requestData['profession_priority'] ?? '';
            $profession_state = $requestData['profession_state'] ?? '';
            $editlic = $requestData['lic'];
            $profession_license = $requestData['profession_license'] ?? '';
            $profession_note = $requestData['profession_note'] ?? '';
            $profession_epr_date = $requestData['profession_epr_date'] ?? '';
            $profession_Expiration_date = $requestData['profession_Expiration_date'] ?? '';
            $dateof_payment = date('Y-m-d H:i:s');

            // Generate and save the PDF using FPDF
            require base_path('storage/app/public/libs/fdpf/fpdf.php');
            $pdf = new \FPDF();
            $pdf->AddPage();

            // Add the logo with Try-Catch in case of remote URL issues
            try {
                $pdf->Image($logo, 80, 10, 50); // Position logo: x=80, y=10, width=50
            } catch (\Exception $e) {
                \Log::warning('FPDF Logo Issue: ' . $e->getMessage());
            }

            // Move to the next line after the logo
            $pdf->Ln(40);
            
            // Add the title
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
            $pdf->Ln(5);

            $licensePeriod = '';
            if ($profession_priority == 1) {
                $licensePeriod = 'Annually';
            } elseif ($profession_priority == 2) {
                $licensePeriod = 'Bi Annual';
            } else {
                $licensePeriod = 'Other';
            }

            // Add License details
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, 'Type : ' . $professiontype, 0, 1, 'L');
            $pdf->Cell(0, 10, 'Admin ID : Admin', 0, 1, 'L');
            $pdf->Cell(0, 10, 'Professional : ' . $professional, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Period : ' . $licensePeriod, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License No : ' . $profession_license, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Note : ' . $profession_note, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Issue Date : ' . $profession_epr_date, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Expiry Date : ' . $profession_Expiration_date, 0, 1, 'L');
            $pdf->Cell(0, 10, 'Done By: Admin ' . $datetime, 0, 1, 'L');

            // Save the PDF file in memory
            $pdfFilename = time() . '_license.pdf';
            $pdfContent = $pdf->Output('S');

            try {
                Storage::disk('s3')->put(
                    'internal/adminupload/' . $pdfFilename,
                    $pdfContent
                );
                // Only set $licenfile if upload is successful
                $licenfile = $pdfFilename;
            } catch (\Exception $e) {
                \Log::error('S3 PDF Generate Error Edit: ' . $e->getMessage());
            }
        }
    }

    // 3. Database Update Setup
    $updateData = [
        'profession_state' => $requestData['profession_state'] ?? null,
        'professiontype' => $requestData['professiontype'] ?? null,
        'profession_priority' => $requestData['profession_priority'] ?? null,
        'profession_license' => $requestData['profession_license'] ?? null,
        'profession_epr_date' => $requestData['profession_epr_date'] ?? null,
        'profession_Expiration_date' => $requestData['profession_Expiration_date'] ?? null,
        'profession_note' => $requestData['profession_note'] ?? null,
        'admin_id' => $requestData['editadmin_id'] ?? null,
        'professional' => $requestData['professional_'] ?? null,
        'editlic' => isset($requestData['lic']) ? $requestData['lic'] : null,
    ];

    // FIX: Only update 'licensecopy' in DB if a new file was uploaded or generated
    // This prevents wiping out the existing file if the user just updates text fields
    if (!empty($licenfile)) {
        $updateData['licensecopy'] = $licenfile;
    }

    DB::table('admin_professionals')
        ->where('id', '=', $requestData['editlinceinsurcace'])
        ->update($updateData);

    return redirect('Ganesh-Admin/profile?tab=6&active=2')->with('success', 'Professional License updated successfully');
}

    
    public function addContactInscheckpofes(Request $request)
    {
          $requestData = $request->all();
         
         $admin_professional=DB::table('admin_professionals')->where('profession_state',$requestData['profession_state'])->where('profession_license_type',$requestData['profession_license_typenew'])->where('profession_license_typeagentname',$requestData['profession_license_agentname'])->get();

          $arrs = array();

        foreach ($admin_professional as $per) {

            $arrs[] = $per->professional;

        }
            if(in_array("Life", $arrs))
            {
             $disabled='disabled="disabled"';

             }else{
                $disabled='';
             }

             if (in_array('Health', $arrs)) {
               $disabled1='disabled="disabled"';
            }else{
                $disabled1='';
            }

             if (in_array('Life & Health', $arrs)) {
               $disabled2='disabled="disabled"';
            }else{
                $disabled2='';
            }

             if (in_array('Property & Casualty', $arrs)) {
               $disabled3='disabled="disabled"';
            }else{
                $disabled3='';
            }

         $dropdown='<option value="">Select</option>
        <option value="Life" '.$disabled.'>Life</option>
        <option value="Health" '.$disabled1.'>Health</option>
        <option value="Life & Health" '.$disabled2.'>Life & Health</option>
        <option value="Property & Casualty" '.$disabled3.'>Property & Casualty</option>';
       $flashArr = array('status' => 'success', 'result' =>$dropdown);
             return $flashArr;
             exit();
        
        exit();

    }
    public function editInsuranceLicense(Request $request)
    {
        $requestData = $request->all();
          $admin_professional=DB::table('admin_professionals')->where('id',$requestData['id'])->first();
            return response()->json($admin_professional);  

    }

    public function updateaprofileadmin(Request $request)
{   
   
 
     $requestData = $request->all();
  
     $editagent = DB::table('admin_profile_agentandagency')
        ->where('id', $requestData['id'])  // find your user by their email
        
        ->update(array('firstname' => $requestData['name']));
    $data = [
        'message' => 'agent agancy updated successfully',
        'data' => $editagent,
    ];

    return response()->json($data);
}
    public function addContactInscheckpofes1(Request $request)
    {
          $requestData = $request->all();
         
         $admin_professional=DB::table('admin_professionals')->where('profession_state',$requestData['profession_state'])->where('profession_license_type',$requestData['profession_license_typenew'])->where('profession_license_typeagentname',$requestData['profession_license_agentname'])->get();

          $arrs = array();

        foreach ($admin_professional as $per) {

            $arrs[] = $per->professional;

        }
            if(in_array("Life", $arrs))
            {
             $disabled='disabled="disabled"';

             }else{
                $disabled='';
             }

             if (in_array('Health', $arrs)) {
               $disabled1='disabled="disabled"';
            }else{
                $disabled1='';
            }

             if (in_array('Life & Health', $arrs)) {
               $disabled2='disabled="disabled"';
            }else{
                $disabled2='';
            }

             if (in_array('Property & Casualty', $arrs)) {
               $disabled3='disabled="disabled"';
            }else{
                $disabled3='';
            }

         $dropdown='<option value="">Select</option>
        <option value="Life" '.$disabled.'>Life</option>
        <option value="Health" '.$disabled1.'>Health</option>
        <option value="Life & Health" '.$disabled2.'>Life & Health</option>
        <option value="Property & Casualty" '.$disabled3.'>Property & Casualty</option>';
       $flashArr = array('status' => 'success', 'result' =>$dropdown);
             return $flashArr;
             exit();
        
        exit();

    }
    

       /* public function updateaprofileagent(Request $request)
     {
        $requestData = $request->all();
        $editNoteData = [];
        $editNoteData['id'] = $requestData['id'];
        $editNoteData['firstname'] = $requestData['firstname'];
        $editNoteData2['legalname'] = $requestData2['legalname'];
         $update = DB::table('admin_profile_agentandagency')->where('id', $editNoteData['id'])->update($editNoteData);
         $data = [];
         $data['message'] = 'Your Record Update Successfully';
         $data['data'] = $requestData['id'];
         return response()->json($data); 
    }  */
    
    public function addpasswordhistroy()
    {

        /*$alladmindata=DB::table('users')->first();

        $today = date('Y-m-d');
        DB::table('password_history')->insert([
            'type' => '0',
            'user_id' => $alladmindata->id,
            'password' => $alladmindata->newpassword, 
            'changed_at' =>$today
        ]);

        $employeedetails=DB::table('employees')->get();

        $today = date('Y-m-d');
        foreach ($employeedetails as $key => $value) {
            DB::table('password_history')->insert([
                'type' => '1',
                'user_id' => $value->id,
                'password' => $value->npassword, 
                'changed_at' =>$today
            ]);
    
        }*/

        $employeedetails=DB::table('customers')->get();

        $today = date('Y-m-d');
        foreach ($employeedetails as $key => $value) {
            DB::table('password_history')->insert([
                'type' => '3',
                'user_id' => $value->id,
                'password' => $value->newpassword, 
                'changed_at' =>$today
            ]);
    
        }
       
    }

    public function updateCompanyInfo(Request $request, $id)
    {
       
        $admindetail =User::find($id);
        $samadd1 = '0';
        if(isset($request->Samadd1))
        {
            $samadd1 = $request->Samadd1;
        }
        $admindetail->company_name = $request->input('company_name');

        $admindetail->business_name = $request->input('business_name');

        $admindetail->company_address1 = $request->input('company_address1');

        $admindetail->company_address2 = $request->input('company_address2');

        $admindetail->company_city = $request->input('company_city');

        $admindetail->company_state = $request->input('company_state');

        $admindetail->company_zip = $request->input('company_zip');  

        $admindetail->company_telphone = $request->input('company_telphone');

        $admindetail->company_tel_type = $request->input('company_tel_type');

        $admindetail->company_tel_ext = $request->input('company_tel_ext');

        $admindetail->company_telphone2 = $request->input('company_telphone2');

        $admindetail->company_tel_type2 = $request->input('company_tel_type2');

        $admindetail->company_tel_ext2 = $request->input('company_tel_ext2');

        $admindetail->company_fax = $request->input('company_fax');

        $admindetail->company_website = $request->input('company_website');

        $admindetail->company_email = $request->input('company_email');

        $admindetail->sameaddress  = $request->input('billingphical');

        $admindetail->physical_county= $request->input('physical_county');
        $admindetail->physical_county_no= $request->input('physical_county_no');

            
             $admindetail->billingtoo  = $request->input('billingtoo');

            if($admindetail->sameaddress=='1')
            {

                $admindetail->physical_1= $request->input('company_address1');

            $admindetail->physical_2=  $request->input('company_address2');

            $admindetail->physical_city= $request->input('company_city');

            $admindetail->physical_state= $request->input('company_state');

            $admindetail->physical_zip= $request->input('company_zip');


            }else{

            $admindetail->physical_1= $request->input('physical_1');

            $admindetail->physical_2= $request->input('physical_2');

            $admindetail->physical_city= $request->input('physical_city');

            $admindetail->physical_state= $request->input('physical_state');

            $admindetail->physical_zip= $request->input('physical_zip');

            }
            
        $juri = Auth::user()->business_license_jurisdiction;
        if($juri == 'City')
        {
            $admindetail->business_license2 = $request->physical_city;
        }
        else if($juri == 'County')
        {
            $admindetail->business_license2 = $request->physical_county;
        }
        $admindetail->update();
        if($admindetail->update())
        {
            return Redirect::to(url('Ganesh-Admin/profile?tab=1')); 

            /* return redirect()->back()->with('tab', 'active1')->with('success', 'Data Updated successfully!'); */
        } 
        else
        {
            return redirect()->back()->with('tab', 'active1')->with('success', 'Data Updated successfully!');
        }
    }

    public function updateContactInfo(Request $request, $id)
    {
        /* dd($request->all());
        exit(); */
        $admindetail =User::find(3);

        $admindetail->mr = $request->input('mr');

            $admindetail->first_name = $request->input('first_name');

            $admindetail->mid_name = $request->input('mid_name');

            $admindetail->last_name = $request->input('last_name');
            $admindetail->samecontactaddress  = $request->input('samecontactaddress');
            $admindetail->sametelephone  = $request->input('sametelephone');
            
            if($admindetail->samecontactaddress=='1')
            {
                 $admindetail->address  = $request->input('address');
                 $admindetail->address2 = $request->input('address2');
 
                 $admindetail->city  = $request->input('city');

                 $admindetail->state = $request->input('state');

                $admindetail->zip = $request->input('zip');

            }else{
                

                $admindetail->address  = $request->input('company_address1');
                 $admindetail->address2 = $request->input('company_address2');
 
                 $admindetail->city  = $request->input('company_city');

                 $admindetail->state = $request->input('company_state');

                $admindetail->zip = $request->input('company_zip');
                /* $admindetail->sametelephone  = $request->input('sametelephone'); */
            }
            if($admindetail->sametelephone=='1')
            {

                $admindetail->telephone = $request->input('telephone');

                $admindetail->telephone_type = $request->input('telephone_type');

                $admindetail->telephone_ext = $request->input('telephone_ext');

                $admindetail->telephone2 = $request->input('telephone2');

                $admindetail->telephone2_type = $request->input('telephone2_type');

                $admindetail->telephone2_ext = $request->input('telephone2_ext');
                $admindetail->samefax  = $request->input('samefax');
                $admindetail->samecontactemail  = $request->input('samecontactemail');
                $admindetail->samecontactemail  = 1;
                
            }else{

        
                 $admindetail->telephone = $request->input('company_telphone');

                $admindetail->telephone_type = $request->input('company_tel_type');

                $admindetail->telephone_ext = $request->input('company_tel_ext');

                $admindetail->telephone2 = $request->input('company_telphone2');

                $admindetail->telephone2_type =  $request->input('company_tel_type2');

                $admindetail->telephone2_ext = $request->input('company_tel_ext2');

            }
           
             if($admindetail->samefax=='1')
            {
                 $admindetail->fax = $request->input('fax');
            }else{
                 $admindetail->fax = $request->input('company_fax');
            }
           if($admindetail->samecontactemail=='1')
            {
                  $admindetail->contactemail  = $request->input('contactemail');
            }else{
                  $admindetail->email  = $request->input('company_email');
            }
        $admindetail->update();
        if($admindetail->update())
        {
          
           return Redirect::to(url('Ganesh-Admin/profile?tab=2')); 
           
        } 
        else
        {
            return redirect()->back()->with('tab', 'active2')->with('success', 'Contact Information Updated successfully!');
          
        }
    }

    public function updateSecurityInfo(Request $request, $id)
    {
       /*  dd($request->all());
        exit(); */
        $day = $request->input('resetdays');

        $startdate = date('d-m-Y');

        $enddate = date('d-m-Y', strtotime("+$day days"));

        //return $enddate;

        $admindetail =  User::find ($id);

       
       if ($request->hasFile('sos_certi_one'))
        {
            $storedPath = s3_upload(
                $request->sos_certi_one,
                'internal/adminupload'
            );

            $admindetail->sos_certi_one = basename($storedPath);
        }

        if ($request->hasFile('sos_certi_two'))
        {
            $storedPath = s3_upload(
                $request->sos_certi_two,
                'internal/adminupload'
            );

            $admindetail->sos_certi_two = basename($storedPath);
        }



        if($request->input('admin')=='admin')

        {

            if($request->input('newpassword') != NULL){

   
                $val='0';
                $id=$id;
                $passwordhistroy=$request->newpassword;
                $date = new \DateTime();
                // Subtract 3 years from the current date
                $date->modify('-3 years');
                // Format the date to a string that MySQL understands
                $threeYearsAgo = $date->format('Y-m-d');
            
                $results = DB::table('password_history')
                    ->select('id')
                    ->where('type', $val)
                    ->where('user_id', $id)
                    ->where('password',$passwordhistroy)
                    ->where('changed_at', '>', $threeYearsAgo)
                    ->get();
     
                if(count($results)>0)
                {
                    return redirect(route('profile.index'))->with('error', 'The password cannot be one of your last three passwords');
                }else{
                    $admindetail->newpassword = $request->input('newpassword');

                    $admindetail->password  = bcrypt($request->newpassword);

                    $admindetail->resetdays = $request->input('resetdays');

                    $admindetail->reset_date = $request->input('reset_date');

                    $admindetail->start_date = $startdate;

                    $admindetail->end_date = $enddate;

                    $admindetail->flag = 1;

                    $today = date('Y-m-d');
                        DB::table('password_history')->insert([
                            'type' => '0',
                            'user_id' =>$id,
                            'password' => $request->newpassword, 
                            'changed_at' =>$today
                        ]);
                }

            }

        }

        else

        {

            if($request->input('newpassword') != NULL){

                $val='0';
                $id=$id;
                $passwordhistroy=$request->newpassword;
                $date = new \DateTime();
                // Subtract 3 years from the current date
                $date->modify('-3 years');
                // Format the date to a string that MySQL understands
                $threeYearsAgo = $date->format('Y-m-d');
            
                $results = DB::table('password_history')
                    ->select('id')
                    ->where('type', $val)
                    ->where('user_id', $id)
                    ->where('password',$passwordhistroy)
                    ->where('changed_at', '>', $threeYearsAgo)
                    ->get();
     
                if(count($results)>0)
                {
                    return redirect(route('profile.index'))->with('error', 'The password cannot be one of your last three passwords');
                }else{

                    $admindetail->newpassword = $request->input('newpassword');

                    $admindetail->password  = bcrypt($request->newpassword);

                    $admindetail->resetdays = $request->input('resetdays');

                    $admindetail->reset_date = $request->input('reset_date');

                    $admindetail->start_date = $startdate;

                    $admindetail->end_date = $enddate;

                    $admindetail->flag = 1;

                    $today = date('Y-m-d');
                        DB::table('password_history')->insert([
                            'type' => '0',
                            'user_id' =>$id,
                            'password' => $request->newpassword, 
                            'changed_at' =>$today
                        ]);
                }

            }

            if($request->input('corporation') != null){

                $admindetail->corporation = $request->input('corporation');

            }
           

            $admindetail->username  = $request->input('username');
           
            

            $admindetail->resetdays = $request->input('resetdays');

            $admindetail->reset_date = $request->input('reset_date');

            $admindetail->start_date = $startdate;

            $admindetail->end_date = $enddate;

            $admindetail->que1  = $request->input('que1');

            $admindetail->ans1 = $request->input('ans1');

            $admindetail->que2  = $request->input('que2');

            $admindetail->ans2 = $request->input('ans2');

            $admindetail->que3  = $request->input('que3');

            $admindetail->ans3 = $request->input('ans3');
        $admindetail->update();
       
        if($admindetail->update())
        {
            return Redirect::to(url('Ganesh-Admin/profile?tab=3'));
        } 
        else
        {
            return redirect()->back()->with('tab', 'active3')->with('success', 'Security Information Updated successfully!');
        }
    }  
}

public function updateFormationInfo(Request $request, $id)
{
    /*
    |--------------------------------------------------------------------------
    | Shareholder Information
    |--------------------------------------------------------------------------
    */
    $agent_fname1    = $request->agent_fname1;
    $agent_mname1    = $request->agent_mname1;
    $agent_lname1    = $request->agent_lname1;
    $agent_position  = $request->agent_position;
    $agent_position2 = $request->agent_position1;
    $agent_per       = $request->agent_per;
    $effective_date  = $request->effective_date;
    $conid           = $request->conid;
    $agentstatus     = $request->agentstatus;
    $total           = $request->total;

    if (isset($request->totalshareholder) && !empty($request->totalshareholder)) {
        $totalshareholder = $request->totalshareholder;
        for ($i = 1; $i <= $totalshareholder; $i++) {
            if (isset($agent_fname1[$i])) {
                $conid1           = $conid[$i];
                $agent_fname11    = $agent_fname1[$i];
                $agent_mname11    = $agent_mname1[$i];
                $agent_lname11    = $agent_lname1[$i];
                $agentstatus1     = $agentstatus[$i];
                $agent_position1  = $agent_position[$i];
                $agent_position11 = $agent_position2;
                $agent_per1       = $agent_per[$i];
                $effective_date1  = $effective_date[$i];
                $total1           = $total;

                if (empty($conid1)) {
                    DB::table('admin_shareholder')->insert([
                        'agentstatus'     => $agentstatus1,
                        'agent_fname1'    => $agent_fname11,
                        'agent_mname1'    => $agent_mname11,
                        'agent_lname1'    => $agent_lname11,
                        'agent_position'  => $agent_position1,
                        'agent_position1' => $agent_position11,
                        'total'           => $total1,
                        'admin_id'        => $id,
                        'agent_per'       => $agent_per1,
                        'effective_date'  => $effective_date1,
                    ]);
                } else {
                    DB::table('admin_shareholder')
                        ->where('id', $conid1)
                        ->update([
                            'agent_fname1'    => $agent_fname11,
                            'agent_mname1'    => $agent_mname11,
                            'agent_lname1'    => $agent_lname11,
                            'agent_position'  => $agent_position1,
                            'agent_position1' => $agent_position11,
                            'total'           => $total1,
                            'admin_id'        => $id,
                            'agent_per'       => $agent_per1,
                            'effective_date'  => $effective_date1,
                            'agentstatus'     => $agentstatus1,
                        ]);
                }
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Get existing user & Set Old File Names
    |--------------------------------------------------------------------------
    */
    $admindetail = User::find($id);

    $sosCertiOne = $admindetail ? $admindetail->sos_certi_one : '';
    $sosCertiTwo = $admindetail ? $admindetail->sos_certi_two : '';


    /*
    |--------------------------------------------------------------------------
    | Certificate One - S3 Upload with Error Handling
    |--------------------------------------------------------------------------
    */
    $fileOne = $request->file('sos_certi_one');

    if ($fileOne && $fileOne->isValid()) {
        try {
            $storedPath = s3_upload($fileOne, 'internal/adminupload');
            
            if ($storedPath) {
                $sosCertiOne = basename($storedPath);

                DB::table('admintodocument')->insert([
                    'doctype'         => 'Certificate Of Corporation',
                    'documentid'      => '10002000',
                    'document'        => $sosCertiOne,
                    'amount'          => '',
                    'documenttype'    => 'content',
                    'donedatetime'    => date('m/d/Y'),
                    'doneby'          => 'FSC',
                    'meetingdate'     => date('m/d/Y'),
                    'client_document' => $sosCertiOne,
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('S3 Upload Error Cert 1: ' . $e->getMessage());
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Certificate Two - S3 Upload with Error Handling
    |--------------------------------------------------------------------------
    */
    $fileTwo = $request->file('sos_certi_two');

    if ($fileTwo && $fileTwo->isValid()) {
        try {
            $storedPath = s3_upload($fileTwo, 'internal/adminupload');
            
            if ($storedPath) {
                $sosCertiTwo = basename($storedPath);

                DB::table('admintodocument')->insert([
                    'doctype'         => 'Articles Of Incorporation',
                    'documentid'      => '11002100',
                    'document'        => $sosCertiTwo,
                    'amount'          => '',
                    'documenttype'    => 'content',
                    'donedatetime'    => date('m/d/Y'),
                    'doneby'          => 'FSC',
                    'meetingdate'     => date('m/d/Y'),
                    'client_document' => $sosCertiTwo,
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('S3 Upload Error Cert 2: ' . $e->getMessage());
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Formation Information
    |--------------------------------------------------------------------------
    */
    $stateOfFormation = $admindetail ? $admindetail->state_of_formation : null;
    $dateOfFormation  = $admindetail ? $admindetail->date_of_formation : null;
    $formationLegalName = $admindetail ? $admindetail->formation_legalname : null;
    $contactNumber    = $admindetail ? $admindetail->contact_number : null;

    if ($request->input('state_of_formation') != '') {
        $stateOfFormation = $request->input('state_of_formation');
    }

    if ($request->input('date_of_formation') != '') {
        $dateOfFormation = date('Y-m-d', strtotime($request->input('date_of_formation')));
    }

    if ($request->input('formation_legalname') != '') {
        $formationLegalName = $request->input('formation_legalname');
    }

    if ($request->input('contact_number') != '') {
        $contactNumber = $request->input('contact_number');
    }

    /*
    |--------------------------------------------------------------------------
    | Agent Information & Entity/Corporation (FIXED)
    |--------------------------------------------------------------------------
    */
    // Pehle Database se existing data nikalenge
    $agentFname      = $admindetail ? $admindetail->agent_fname : null;
    $agentMname      = $admindetail ? $admindetail->agent_mname : null;
    $agentLname      = $admindetail ? $admindetail->agent_lname : null;
    $typeofcorp      = $admindetail ? $admindetail->typeofcorp : null;
    $corporation     = $admindetail ? $admindetail->corporation : null;
    $agentExpiredate = $admindetail ? $admindetail->agent_expiredate : null;

    // Agar Form (Request) me naya data fill kiya gaya hai tabhi overwrite karein
    if ($request->input('agent_fname') != '') {
        $agentFname = $request->input('agent_fname');
    }
    if ($request->input('agent_mname') != '') {
        $agentMname = $request->input('agent_mname');
    }
    if ($request->input('agent_lname') != '') {
        $agentLname = $request->input('agent_lname');
    }
    if ($request->input('typeofcorp') != '') {
        $typeofcorp = $request->input('typeofcorp');
    }
    if ($request->input('corporation') != '') {
        $corporation = $request->input('corporation');
    }
    if ($request->input('agent_expiredate') != '') {
        $agentExpiredate = $request->input('agent_expiredate');
    }


    /*
    |--------------------------------------------------------------------------
    | USERS TABLE (Main Update Query)
    |--------------------------------------------------------------------------
    */
    DB::table('users')->updateOrInsert(
        ['id' => $id],
        [
            'sos_certi_one'       => $sosCertiOne,
            'sos_certi_two'       => $sosCertiTwo,
            'state_of_formation'  => $stateOfFormation,
            'date_of_formation'   => $dateOfFormation,
            'formation_legalname' => $formationLegalName,
            'contact_number'      => $contactNumber,
            'agent_fname'         => $agentFname,
            'agent_mname'         => $agentMname,
            'agent_lname'         => $agentLname,
            'typeofcorp'          => $typeofcorp,
            'corporation'         => $corporation,
            'agent_expiredate'    => $agentExpiredate,
        ]
    );

    /*
    |--------------------------------------------------------------------------
    | Redirect
    |--------------------------------------------------------------------------
    */
    return Redirect::to(url('Ganesh-Admin/profile?tab=4'));
}

    public function updateLicenceInfo(Request $request, $id)
    {
   
      /* dd($request->all());
      exit(); */

        $business =User::find($id);
        $business->business_license_jurisdiction= $request->business_license_jurisdiction;
        $business->lic_required= 1;
        $business->pro_license_required= $request->pro_license_required;
        $business->business_license3= $request->business_license3;
        $business->business_license1= $request->business_license1;
        if($request->business_license_jurisdiction == 'County')
        {
            $business->business_license2= $request->business_license2;
        }
        else
        {
            $business->business_license2= $request->business_license2;
        }
        $business->business_license= $request->business_license;
        /* $business->notes= $request->notes; */
        $business->update();
        $bus_license_exp_date=$request->bus_license_exp_date;
        if(!empty($request->bus_license_exp_date))
        {
            $business_id=$request->business_id;
            $bus_license_exp_date=$request->bus_license_exp_date;
            $returnValue = DB::table('admin_license')->where('id', '=', $business_id)
            ->update([ 
                      'bus_license_exp_date'=>date('M-d-Y',strtotime($bus_license_exp_date)),
                ]);     
        }
        
        if($business->update())
        {
          
            return Redirect::to(url('Ganesh-Admin/profile?tab=6&active=1'));
        } 
        else
        {
           
            return redirect()->back()->with('tab', 'active6')->with('success', 'License Information Updated successfully!');
        }

    } 

    public function updateBankingInfo(Request $request, $id)
    {
        dd($request->all());
        exit();
        $business =User::find($id);
        $business->bank_accounts_count = $request->bank_accounts_count;
        if(isset($request->bank_name)!='')

        {

            $bank_id = $request->bank_id;

            $persinfo = count(array_filter($request->bank_name));

            for($i=0; $i < $persinfo; $i++)

            {

                if($request->bank_name!='' || $request->bank_name!=null || $request->bank_name!='0')

    			{

    			    if(isset($bank_id[$i])!='' || isset($bank_id[$i])!=null || isset($bank_id[$i])!='0')

    			    {

    			        $bank_id1 = $bank_id[$i];    

    			    }

    			    else

    			    {

    			       

    			    }

    			    

                        $admin_id = $id;

                        $bank_name1 = isset($request->bank_name[$i]) ? $request->bank_name[$i]:"" ;

                        $nick_name1 = isset($request->nick_name[$i]) ? $request->nick_name[$i]:"";

                        $fourdigit1 = isset($request->fourdigit[$i]) ? $request->fourdigit[$i]:"";

                        $statement1 = isset($request->statement[$i]) ? $request->statement[$i]:"";

                        $stubs1 = isset($request->stubs[$i]) ? $request->stubs[$i]:"";

                        $opendate1 = isset($request->opendate[$i]) ? $request->opendate[$i]:"";

                        $bankstatus1 = isset($request->bankstatus[$i]) ? $request->bankstatus[$i]:"";

                        $closedate1 = isset($request->closedate[$i]) ? $request->closedate[$i]:"";

                        

                       DB::table('admin_bank')->insert([
                            'admin_id'    => $admin_id,
                            'bank_name'   => $bank_name1,
                            'nick_name'   => $nick_name1,
                            'fourdigit'   => $fourdigit1,
                            'statement'   => $statement1,
                            'stubs'       => $stubs1,
                            'opendate'    => $opendate1,
                            'bankstatus'  => $bankstatus1,
                            'closedate'   => $closedate1,
                        ]);
                        if(empty($bank_id))

                        {

                            

                        }

                        else

                        {

                            DB::table('admin_bank')->where('id', '=', $bank_id1)->delete();

                        }     

    			}

            }

        }

        // Banking End

        

        

        

        // Card Start

        

        

        if(isset($request->card_bank_name)!='')

        {

            $card_id = $request->card_id;

            $persinfo = count(array_filter($request->card_bank_name));

            for($i=0; $i < $persinfo; $i++)

            {

                if($request->card_bank_name!='' || $request->card_bank_name!=null || $request->card_bank_name!='0')

    			{

    			    if(isset($card_id[$i])!='' || isset($card_id[$i])!=null || isset($card_id[$i])!='0')

    			    {

    			        $card_id1 = $card_id[$i];    

    			    }

    			    else

    			    {

    			       

    			    }

    			    

                        $admin_id = $id;

                        $card_bank_name1 = isset($request->card_bank_name[$i]) ? $request->card_bank_name[$i]:"" ;

                        $card_nick_name1 = isset($request->card_nick_name[$i]) ? $request->card_nick_name[$i]:"";

                        $card_fourdigit1 = isset($request->card_fourdigit[$i]) ? $request->card_fourdigit[$i]:"";

                        $card_statement1 = isset($request->card_statement[$i]) ? $request->card_statement[$i]:"";

                        $card_notes1 = isset($request->card_notes[$i]) ? $request->card_notes[$i]:"";

                        $card_opendate1 = isset($request->card_opendate[$i]) ? $request->card_opendate[$i]:"";

                        $card_bankstatus1 = isset($request->card_bankstatus[$i]) ? $request->card_bankstatus[$i]:"";

                        $card_closedate1 = isset($request->card_closedate[$i]) ? $request->card_closedate[$i]:"";

                        

                       DB::table('admin_credit_information')->insert([
                            'admin_id'        => $admin_id,
                            'card_bank_name'  => $card_bank_name1,
                            'card_nick_name'  => $card_nick_name1,
                            'card_fourdigit'  => $card_fourdigit1,
                            'card_statement'  => $card_statement1,
                            'card_notes'      => $card_notes1,
                            'card_opendate'   => $card_opendate1,
                            'card_bankstatus' => $card_bankstatus1,
                            'card_closedate'  => $card_closedate1,
                        ]);
    			    

                        if(empty($card_id))

                        {

                            

                        }

                        else

                        {

                            DB::table('admin_credit_information')->where('id', '=', $card_id1)->delete();

                        }     

    			}

            }

        }
        $business->update();
        if($business->update())
        {
           
            return Redirect::to(url('Ganesh-Admin/profile?tab=7'));
        } 
        else
        {
           
            return Redirect::to(url('Ganesh-Admin/profile?tab=7'));
        }
    }

    public function updateTaxationInfo(Request $request, $id)
    {
    
        $business =User::find($id);
        $business->typeofcorp1 = $request->typeofcorp1;
        $business->state_id = $request->state_id;
        $business->typeofservice = $request->typeofservice;
        $business->typeofcorp= $request->typeofcorp;
        $business->typeofcorp_effect_2= $request->typeofcorp_effect_2;
        $business->federal_id= $request->federal_id;
        $business->type_form= $request->type_form;
        $business->due_date= $request->due_date;
        $business->fedral_state= $request->fedral_state;
        $business->extension_due_date = $request->extension_due_date;
        $business->extension_due_date2 = $request->extension_due_date2;
        $business->type_form_file2= $request->type_form_file2;
        $business->payroll_required= $request->payroll_required;
        $business->due_date_2= $request->due_date_2;
        $business->federal_payment_frequency_date = $request->federal_payment_frequency_date;
        $business->federal_frequency_due_date = $request->federal_frequency_due_date;
        $business->quarter_type = $request->quarter_type;
        $business->quarter_date = $request->quarter_date;
        $business->typeofcorp_effect = $request->typeofcorp_effect;
        $business->eptpspin = $request->eptpspin;
        $business->pin = $request->pin;
        $business->pay_pw = $request->pay_pw;
        $business->quarter_type_holding1 = $request->quarter_type_holding1;
        $business->quarter_date_holding = $request->quarter_date_holding;
        $business->frequency_type_holding1 = $request->frequency_type_holding1;
        $business->federal_frequency_due_date_holding = $request->federal_frequency_due_date_holding;
        $business->payment_frequency_type_holding2 = $request->payment_frequency_type_holding2;
        $business->payment_frequency_due_date_holding = $request->payment_frequency_due_date_holding;
        $business->quarter_type_unemploy1 = $request->quarter_type_unemploy1;
        $business->quarter_date_unemploy = $request->quarter_date_unemploy;
        $business->frequency_type_unemploy1 = $request->frequency_type_unemploy1;
        $business->federal_frequency_due_date_unemploy = $request->federal_frequency_due_date_unemploy;
        $business->payment_frequency_type_unemploy2 = $request->payment_frequency_type_unemploy2;
        $business->payment_frequency_due_date_unemploy = $request->payment_frequency_due_date_unemploy;
       
        $business->update();
        if($business->update())
        {
           
            return Redirect::to(url('Ganesh-Admin/profile?tab=5'));
        } 
        else
        {
           
            return redirect()->back()->with('tab', 'active6')->with('success', 'Taxation Information Updated successfully!');
        }
    } 

    public function updateOtherInfo(Request $request, $id)
    {
        $business =User::find($id);
        $business->tec_company_name = $request->tech_company_name;
        $business->tec_business_name = $request->tech_business_name;
        $business->tec_company_address1 = $request->tech_address1;
        $business->tec_company_address2 = $request->tech_address2;
        $business->tec_company_city = $request->tech_city;
        $business->tec_state = $request->tech_state;
        $business->tec_company_zip = $request->tech_zip;
        $business->tec_company_telphone = $request->telephone1;
        $business->tec_company_tel_type = $request->tech_telephone_type1;
        $business->tec_company_tel_ext = $request->tech_ext1;
        $business->tec_company_fax = $request->tech_fax;
        $business->tec_company_website = $request->tech_website;
        $business->tec_company_email = $request->tech_email;
        $business->update();
        if($business->update())
        {
           
            return Redirect::to(url('Ganesh-Admin/profile?tab=8'));
        } 
        else
        {
            return Redirect::to(url('Ganesh-Admin/profile?tab=8'));
        }
    } 

    public function getAdmincertificate(Request $request)
{
    $data = CorporationRenewRecord::select(
        'id',
        'annually_receipt'
    )
    ->where('id', $request->id)
    ->get();

    if ($data->isEmpty()) {

        $data = "File not Uploaded";

        return response()->json($data);
    }
    else {

        foreach ($data as $item) {

            if (!empty($item->annually_receipt)) {

                $item->annually_receipt_url = s3_private_url(
                    'adminupload/' . $item->annually_receipt
                );

            } else {

                $item->annually_receipt_url = '';
            }
        }

        return response()->json($data);
    }
}

    public function getAdminaoi(Request $request)
{
    $data = CorporationRenewRecord::select('id', 'officer')
        ->where('id', $request->id)
        ->get();

    if ($data->isEmpty()) {
        $data = "File not Uploaded";
        return response()->json($data);
    } else {

        foreach ($data as $item) {

            if (!empty($item->officer)) {

                $item->officer_url = s3_private_url(
                    'adminupload/' . $item->officer
                );

            } else {

                $item->officer_url = '';
            }
        }

        return response()->json($data);
    }
}
    
    public function getTypeProfession(Request $request)
    {
       
        $professiontype = $request->input('professiontype');
        
        
        // Query to get the professions added to the professional list
        $admin_professionals = DB::table('admin_professionals')
            ->where('professiontype', $professiontype)
            ->get();
           
        // Collect the professions that have already been added
        $addedProfessions = [];
        if ($admin_professionals) {
            foreach ($admin_professionals as $professional) {
                $addedProfessions[] = $professional->professional;
                 // Assuming 'profession' is the column name
            }
        }
       
        $admin_professionlist = admin_profession::get();

        $admin_professional = []; 

        if ($admin_professionlist->isNotEmpty()) {
            $professionNames = $admin_professionlist->pluck('name');

            $admin_professionals = DB::table('admin_professionals')
                ->whereIn('professional', $professionNames)
                ->get();

            $admin_professional = $admin_professionals->pluck('professional')->toArray(); // Ensure it's an array
        }

        // Return the filtered professions as a JSON response
        return response()->json([
            'addedProfessions' => $addedProfessions,
            'Professions' => $admin_professional
        ]);
    }
   
    public function editTypeProfession(Request $request)
    {

        $id = $request->input('id');
        
        // Query to get the professions added to the professional list
        $admin_professionals = DB::table('admin_professionals')
            ->where('id', $id)
            ->first();

        return response()->json(['data' => $admin_professionals]);
    }
    public function updateprolic(Request $request)
    {
    
        $profession = $request->profession;
        $professiontype = $request->professiontype;
        $profession_state= $request->profession_state;
        $profession_effective_date= $request->profession_effective_date;
        $profession_license= $request->profession_license;
        $profession_note=$request->profession_note;
        $profession_id=$request->profession_id;
        $ce = $request->check_flag;
        //$profession_effective_date=$request->profession_effective_date;
        $profession_exp_date=$request->profession_epr_date;
        if($request->profession_priority!='')
        {
            $profession_priority=$request->profession_priority3;
        }
        else
        {
            $profession_priority=$request->profession_priority3;
        }
        // $profession_priority=$request->profession_priority;
        $check_status=$request->check_status;
    
        $returnValue = DB::table('admin_professionals')->where('id', '=',$profession_id)
        ->update([ 
                'profession' => $profession,
                'professiontype' => $professiontype,
                'profession_state' => $profession_state,
                //'profession_epr_date' =>$profession_epr_date1,
                'profession_license' => $profession_license,
                'profession_note' => $profession_note,
                'admin_id' => 1,
                'profession_epr_date1' => $profession_effective_date,
                'profession_exp_date' => date('Y-m-d',strtotime($profession_exp_date)),
                //'profession_exp_date2' =>date('M-d-Y',strtotime($profession_exp_date2)),
                'profession_priority' => $profession_priority,
                'ce_check'=> $ce,
                'check_status'=> $check_status,
        ]);  
        
        return Redirect::to(url('Ganesh-Admin/profile?tab=6&active=2'))->with('success','Your Profile Successfully Updated');
    }

    public function addupdatetechinfo(Request $request, $id)
    {
 
         $techInfo = DB::table('tech_info')->where('id',$id)->first();
        $techData = [
            'tech_company_name' => $request->tech_company_name,
            'tech_business_name' => $request->tech_business_name,
            'tech_address' => $request->tech_address,
            'tech_address2' => $request->tech_address2,
            'tech_city' => $request->tech_city,
            'tech_state' => $request->tech_state,
            'tech_zip' => $request->tech_zip,
            'telephone1' => $request->telephone1,
            'tech_telephone_type1' => $request->tech_telephone_type1,
            'tech_ext1' => $request->tech_ext1,
            'tech_fax' => $request->tech_fax,
            'tech_website' => $request->tech_website,
            'tech_email' => $request->tech_email,
        ];
    
        // Update record
        $updated = DB::table('tech_info')->where('id', '=', $id)->update($techData);
    
        if ($updated) {
            return Redirect::to(url('https://domyinsurance.com/live/Ganesh-Admin/profile?tab=8primar#tech_company_information'))
                ->with('success', 'Tech Info updated successfully.');
        } else {
            return Redirect::back()->withErrors('Failed to update Tech Info. No changes were made.');
        }
    }

   
}
