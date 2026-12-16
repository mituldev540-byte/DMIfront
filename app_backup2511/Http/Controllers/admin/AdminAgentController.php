<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\agent_admin;

use App\Models\Adminupload;
use App\Models\agent_shareholder;
use App\Models\agent_registration;
use App\Models\taxstate;
use App\Models\taxfederal;
use App\Models\taxfederalstate;
use App\Models\admin_shareholder;
use App\Models\Appointment_worktype;
use App\Models\CorporationRenewRecord;
use Illuminate\Support\Facades\Storage;
use View;
use Validator;
use Redirect;
use Illuminate\Support\Facades\DB;
 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;


use URL;


use Illuminate\Support\Facades\Session;
class AdminAgentController extends Controller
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
        
        $agentinactive = agent_admin::where('status', 0)->get();
        $agent = agent_admin::where('status', 1)->get();
        $agenthold = agent_admin::where('status', 2)->get();
        $agentinactiveAgent = agent_admin::where('usertype', 'Agent')->get();
        $agentinactiveAgency = agent_admin::where('usertype','Agency')->get();
        $agentinactiveall = agent_admin::get();
        
        // $agent = agent_registration::ALL();
        $admin2 = agent_shareholder::All();
        $taxstate = taxstate::All();
        $last_renew_year_record = CorporationRenewRecord::orderBy('id','desc')->limit(1)->pluck('renew_year')->toArray();

        // var_dump($last_renew_year_record);

        $last_renew_year = date('Y',strtotime('-2 year'));

        if(!empty($last_renew_year_record)){

           $last_renew_year = (explode(',',$last_renew_year_record[0]));

           $last_renew_year = end($last_renew_year)+1;
        }
        return view('/Mohan-BA-Admin/agent/agent',compact('agent','last_renew_year','agentinactive','agentinactiveall','agentinactiveAgent','agentinactiveAgency','agenthold'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
       
        $lastagent = DB::table('agents')->select('agent_id')->where('usertype','Agent')->orderby('id','DESC')->first();

        $lastagency = DB::table('agents')->select('agent_id')->where('usertype','Agency')->orderby('id','DESC')->first();
           
        
        $next_agent_suggestion = '0';
        $next_agency_suggestion = '0';
        return view('/Mohan-BA-Admin/agent/create',compact('next_agent_suggestion','next_agency_suggestion'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //echo "<pre>";print_r($request->all());exit;
        $this->validate($request,[
            'address1' => 'required',
            'city' => 'required',
            'zip' => 'required',
            'state' => 'required',
            'country' => 'required',
            'telephone1' => 'required',  
            'telephone_type1' => 'required',  
            'email' => 'required|unique:agents',
        ]);

        $lastagent = DB::table('agents')->select('agent_id')->where('usertype','Agent')->orderby('id','DESC')->first();

        $lastagency = DB::table('agents')->select('agent_id')->where('usertype','Agency')->orderby('id','DESC')->first();
           
        
        if($request->type_of_agent=='Affiliate agent')
        {
            $subagent = DB::table('agents')->select('agent_id')->where('addaffiliate',$request->addaffiliate)->orderby('id','DESC')->first();

            $subagentid = DB::table('agents')->select('agent_id')->where('company_name',$request->addaffiliate)->orderby('id','DESC')->first();

            if(isset($subagent))
            {
                $agentid = $subagent->agent_id;
                $agent_id_digit_array = explode('(',$agentid);
                $agent_id_digit_array1=trim($agent_id_digit_array[1], ')');
                $agent_id = $subagentid->agent_id.'('.str_pad($agent_id_digit_array1 + 1, 2, 0, STR_PAD_LEFT).')';
                
            }else{
                $number = "01";
                 $agent_id =  $subagentid->agent_id.'('.$number.')';
            }

            $next_agent_suggestion = str_pad($agent_id, 4, '0', STR_PAD_LEFT);
           
        }else{
            if(isset($lastagent))
            {
                $agentid = $lastagent->agent_id;
                $agent_id_digit_array = explode('-',$agentid);
                // $number=$agent_id_digit_array[2];
                //$agent_id = "DMI-AG-".str_pad($number + 1, 4, 0, STR_PAD_LEFT);
                $number = (int) $agent_id_digit_array[2];

                $agent_id = "DMI-AG-".str_pad($number + 1, 4, '0', STR_PAD_LEFT);
            }else{
                $number = "0001";
                 $agent_id = "DMI-AG-".str_pad($number, 4, 0, STR_PAD_LEFT);
            }
            if(isset($lastagency))
            {
                $agencyid = $lastagency->agent_id;
                $agency_id_digit_array = explode('-',$agencyid);
                 $number=$agency_id_digit_array[2];
                $agency_id = "DMI-AGC-".str_pad($number+1, 4, 0, STR_PAD_LEFT);
            }else{
                 $number = "0001";
                 $agency_id = "DMI-AGC-".str_pad($number, 4, 0, STR_PAD_LEFT);
            }

            if($request->type=='Agent')
            {
                 $next_agent_suggestion = str_pad($agent_id, 4, '0', STR_PAD_LEFT);
            }else{
                $next_agent_suggestion = str_pad($agency_id, 4, '0', STR_PAD_LEFT);
            }
        }


        $next_agent_suggestionnew = $request->filename1 . '-' . $request->filename2 . '-' . $request->filename5;

        
       
        

        $agent= new agent_admin;       
        $agent->agent_id = $next_agent_suggestionnew;
        $agent->usertype = $request->type;
        $agent->type = $request->typename;
        $agent->fname= $request->fname;
        $agent->mname= $request->mname;
        $agent->lname= $request->lname;
        $agent->company_name= $request->company_name;
        $agent->agency_name= $request->agency_name;
        $agent->basic_address1= $request->address1;
        $agent->basic_address2= $request->address2;
        $agent->basic_city= $request->city;
        $agent->basic_state= $request->state;
        $agent->basic_zip= $request->zip;
        $agent->basic_country= $request->country;
        $agent->basic_telephone1= $request->telephone1;
        $agent->basic_telephone2= $request->telephone2;
        $agent->basic_ext1= $request->ext1;
        $agent->basic_ext2= $request->ext2;
        $agent->basic_telephone_type1= $request->telephone_type1;
        $agent->basic_telephone_type2= $request->telephone_type2;
        $agent->basic_email= $request->email;
        $agent->email= $request->email;
        $agent->basic_fax = $request->fax;
        $agent->type_of_agent = $request->type_of_agent;
        $agent->addaffiliate = $request->addaffiliate;
        $agent->status = 0;
        $password =  $this->generateStrongPassword();
        $password1 =  bcrypt($password);
        $agent->password = $password1;
        $agent->newpassword = $password;
        $agent->first_time_login = 1;
        
        $cc='siddharth.sheth@meghtechnologies.com';
        
        $data = array('email' => $request->email, 'firstName' => $request->fname, 'from' =>'leena@meghtechnologies.com', 'password' =>$password,'type'=>$cc);       
        Mail::send( 'Mohan-BA-Admin/email/agent_register', $data, function( $message ) use ($data)
        {
            $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance Agent Registration', $data['password'], $data['type'] )->subject( 'Do My Insurance Agent Username and Password.' );
        });
      
        $agent->save();
        $agentId = $agent->id;

        DB::table('agent_contact_info')->insert([
            'agent_dmi_id' => $next_agent_suggestionnew . ' (Primary)',
            'agent_id' => $agentId,
            'nametype' => $request->typename,
            'fname' => $request->fname,
            'mname' => $request->mname,
            'lname' => $request->lname,
            'address1' => $request->address1,
            'address2' => $request->address2,
            'country' => $request->country,
            'city' => $request->city,
            'state' => $request->state,
            'zip' => $request->zip,
            'telephone1' => $request->telephone1,
            'telephone1_type' => $request->telephone_type1,
            'ext1' => $request->ext1,
            'telephone2' => $request->telephone2,
            'telephone2_type' => $request->telephone_type2,
            'ext2' => $request->ext2,
            'fax' => $request->fax,
            'email' => $request->email,
        ]);
        
        return redirect('Ganesh-Admin/agent')->with('success','Successfully Added Agent / Agency');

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
    public function edit($id,Request $request)
    {

        $total = admin_shareholder::where('agent_id', $id)->sum('agent_per');

        $admin2 = admin_shareholder::All();

        $upload = Adminupload::where('user_type','=','Admin')->get();

        $admin_shareholder=admin_shareholder::orderBy('agent_position', 'ASC')->get();

        $agent=admin_shareholder::where('agent_position','=','Agent')->get()->first();

        $ceo=admin_shareholder::where('agent_position','=','CEO')->get()->first();

        $cfo=admin_shareholder::where('agent_position','=','CFO')->get()->first();

        $sece=admin_shareholder::where('agent_position','=','Secretary')->get()->first();

        $sec=admin_shareholder::where('agent_position','=','Sec')->get()->first();

        $agent = agent_admin::where('id',$id)->first(); 
        
        if(isset($agent)) {
        $type= $agent->typeofcorp;
        } else {
        $type= '';
        }
        
        $taxstate = taxstate::All();
        $upload = Adminupload::where('user_type','=','Agent')->get();
         $taxfederal= taxfederal::where('type_of_entity','=', $type)->first();
        $taxfederal1= taxfederalstate::where('type_of_entity','=', $type)->first();
        $conversations = DB::table('conversation_sheet')->where('type_user','Agent/Agency')->where('agentbrokerid',$id)->orderBy('created_at','desc')->get(); 
      $taskall = DB::table('tasks')->orderBy('created_at','desc')->get(); 
        $empfsc= DB::table('employees')->where('fname','!=','')->get();
        $relatedNames = DB::table('relatednames')->get();
        $relatedNames1 = DB::table('relatednames')->get();
        $notesRelated = DB::table('notesrelateds')->get();
        $notesRelated1 = DB::table('notesrelateds')->get();
        $insuranceCompany = DB::table('insurancecompany')->get();
        $listemployeeuser = DB::table('employees')->where('fname','!=','')->where('lname','!=','')->orderBy('fname', 'ASC')->get();
        $insurancecompany1 = DB::table('insurancecompany')->where('type','=','Insurance Company')->count();
        $insurancecompany = DB::table('insurancecompany')->where('type','=','Agency')->count();
        $customers = DB::table('customers')->get();
        $agentContactData = DB::table('agent_contact_info')->where('agent_id',$id)->orderBy('created_at','desc')->get(); 
        $agentBroker = DB::table('agents')->get();
        //$appoinment_data = DB::table('appointment')->Where('employee',$id)->get();
        $appoinment = DB::table('appointment')->where('client_type','agent_broker')->where('client_id_no',$id)->orderBy('created_at','desc')->get();
        $worktype = Appointment_worktype::orderby('worktype','asc')->get();
        $trainings = DB::table('training')->get();
      $notes = DB::table('notes_sheet')->where('notetype_user','Agent/Agency')->where('noteagentbrokerid',$id)->orderBy('creattiondate','desc')->orderBy('noteday','desc')->orderBy('notetime','desc')->get(); 
      //$admin_shareholder=admin_shareholder::All();
      $insCommissionData = DB::table('agent_commission_info')->where('agen_id',$id)->get();
      $agent_shareholder = agent_shareholder::orderBy('id', 'ASC')->where('agent_id',$id)->get();
      
      $insuranceLicens = DB::table('Insurancelicense')->where('agent_id',$id)->get();
      $professions = [];
      foreach ($insuranceLicens as $license) {
        if($license->profession == 'Life'){
            $professions[] = 'Life-Health';
        } elseif($license->profession == 'Health'){
            $professions[] = 'Life-Health';
        }elseif($license->profession == 'Bond'){
            $professions[] = 'Bond';
        } else {
            $professions[] = $license->profession;
        }
      }
      
      // Use whereIn to check for multiple profession values
      $InsuranceCompanies = DB::table('insurancecompany')          
          ->whereIn('type_of_insurance_company', $professions) // Match profession with type_of_insurance_company
          ->where('itype','!=','Only Through Wholesaler')
          ->orderBy('company_name', 'ASC')
          ->get();
          
          $agentCommissionInfo = DB::table('agent_commission_info')
            ->where('agen_id', $agent->id)
            ->pluck('commission_insurance_company')
            ->toArray();

        return view('/Mohan-BA-Admin/agent/edit',compact(['agent', 'agentCommissionInfo','insCommissionData','InsuranceCompanies','appoinment','trainings','worktype','total','taxstate','upload','taxfederal','taxfederal1','conversations','notes','taskall','empfsc','relatedNames','admin_shareholder','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','agentContactData','agent_shareholder']));
    }

    public function addagentInsCommissionInfo(Request $request)
    {
        $requestData = $request->all();
        
        $statedata = $requestData['commission_state'];
            $statename = implode(',', $statedata);

       $insert2 = DB::table('agent_commission_info')->insert([
                'agen_id'                     => $requestData['id'],
                'commission_insurance_company' => $requestData['commission_insurance_company'],
                'commission_note'              => $requestData['commission_note'],
                'statename'                    => $statename,
                'agreement_license'            => $requestData['agreement_license'],
                'agreement_state'              => $requestData['agreement_state'],
            ]);
        $data = [];
         $data['message'] = 'Represent added Successfully';
         $data['data'] = $insert2;
        return response()->json($data); 

    }

    public function addagentproductlice(Request $request)
{
    $requestData = $request->all();

    // Insert into the agent_licence_pro table
    $insert2 = DB::table('agent_licence_pro')->insert([
        'typeofinsurance' => $requestData['typeofinsurance'],
        'state' => $requestData['agg_state'],
        'agent_id' => $requestData['agent_id']
    ]);

    // Response with success message
    $data = [];
    $data['message'] = 'Product added successfully';
    $data['data'] = $insert2;
    return response()->json($data);
}


    
    public function getcompanyselectsate(Request $request)
    {
          $getallstate =DB::table('business_state')->where('insurancecompanyid',$request->company_id)->get();
          $alldata='';
          foreach ($getallstate as $key => $value) {
            $alldata.='<option value='.$value->statecode.'>'.$value->statecode.'</option>';
          }
          return response()->json($alldata); 
    }

    public function ageupdateInsCommission(Request $request, $id)
    {
            DB::table('agent_commission_info')->where('id',$id)->delete();
            // Return success response
            return redirect()->back()->with('success', 'Record updated successfully.');
        
    }
    public function agenteeuserdelete(Request $request, $id)
    {
            DB::table('Agencyagent')->where('id',$id)->delete();
            DB::table('AgencyInsurancelicense')->where('agent_id',$id)->delete();
            // Return success response
            return redirect('Ganesh-Admin/agent/'.$request->agent_id.'/edit?tab=9')->with('success','Successfully Delete Record!');
        
    }

    public function editAgentContactInfo(Request $request)
    {
        $returnValue = DB::table('agent_contact_info')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }

    public function deleteAgentContactInfo($id)
    {
        DB::table('agent_contact_info')->where('id',$id)->delete();
        return back()->with('error','Your Record Deleted Successfully');
    }

    public function addagentContactInfo(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'typename' => ['required', 'string', 'max:100'],
        ]);

        $requestData = $request->all();
         $insert2 = DB::table('agent_contact_info')->insert([
            'agent_id'           => $requestData['id'],
            'agent_dmi_id'       => $requestData['dmi_agent_id'],
            'nametype'           => $requestData['typename'],
            'fname'              => $requestData['fname'],
            'mname'              => $requestData['mname'],
            'lname'              => $requestData['lname'],
            'address1'           => $requestData['address1'],
            'address2'           => $requestData['address2'],
            'country'            => $requestData['country'],
            'city'               => $requestData['city'],
            'state'              => $requestData['state'],
            'zip'                => $requestData['zip'],
            'telephone1'         => $requestData['telephone1'],
            'telephone1_type'    => $requestData['telephone_type1'],
            'ext1'               => $requestData['ext1'],
            'telephone2'         => $requestData['telephone2'],
            'telephone2_type'    => $requestData['telephone_type2'],
            'ext2'               => $requestData['ext2'],
            'fax'                => $requestData['fax'],
            'email'              => $requestData['email'],
            'billingcity'        => $requestData['billingcity'],
            'billingtelephone'   => $requestData['billingtelephone'],
            'billingemail'       => $requestData['billingemail'],
            'billingcontact'     => $requestData['billingcontact'],
        ]);
    
        $data = [];
         $data['message'] = 'Your Record Insert Successfully';
         $data['data'] = $insert2;
        return response()->json($data); 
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

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
        $tabtoredirect = $request->tabtoredirect;
        //print_r($request->all());
        //exit();
        $get_locked = agent_admin::where('id', $id)->first();
        $old_locked_flag = $get_locked->locked;
        
        $agent= agent_admin::find($id);
        $cc='vimbot1@gmail.com';

       if($get_locked->frontregisation!='1')
       {
            $password =  $this->generateStrongPassword();
            $password1 =  bcrypt($password);
            $npassword=$password;
           
            if($request->status == '1')
            
            {

                // echo 'dewfc';die;

                $subject = 'Do My Insurance Agent Registration';

                $subject1 = 'Do My Insurance';

                $type ="Agent";
               // $email = $request->basic_email;
                $email = $agent->basic_email;
            
            
            DB::table('agents')->where('id', @$id)->update(['status'=>@$status,'password'=>@$password1,'newpassword'=>@$password]);

            $data = array('basic_email' => @$email ,'subject' => @$subject, 'subject1' => @$subject1,  'from' =>'vijay@domyinsurance.com', 'password' =>@$password,'usertype'=>@$cc,'type' => @$type);       

            // echo "<pre>";print_r($data);exit;

            Mail::send( 'broker-agent/agent_agency', $data, function( $message ) use ($data)

            {

                $message->to( $data['basic_email'] )->from( $data['from'], $data['subject1'], $data['password'], $data['usertype'] )->subject( $data['subject'] );

            });

            }
       } 
        if($tabtoredirect == '1')
        {
            /* print_r($request->all());
            exit(); */
            // Update General Info
            $agent->agent_id = $request->agent_id;   
            $agent->usertype = $request->type;
            
            $agent->basic_address1 = $request->basic_address1;
            $agent->basic_address2 = $request->basic_address2;
            $agent->basic_country = $request->basic_country;
            $agent->basic_city = $request->basic_city;
            $agent->basic_state = $request->basic_state;
            $agent->basic_zip = $request->basic_zip;
            $agent->basic_telephone1 = $request->basic_telephone1;
            $agent->basic_telephone2 = $request->basic_telephone2;
            $agent->basic_ext1 = $request->basic_ext1;
            $agent->basic_ext2 = $request->basic_ext2;
            $agent->basic_telephone_type1 = $request->basic_telephone_type1;
            $agent->basic_telephone_type2 = $request->basic_telephone_type2;
            $agent->basic_email = $request->basic_email;
            $agent->basic_fax = $request->basic_fax;
            $agent->same_physical= $request->billingphical;
            $agent->physical_1= $request->physical_1;
            $agent->physical_2= $request->physical_2;
            $agent->physical_city= $request->physical_city;
            $agent->physical_state= $request->physical_state;
            $agent->physical_zip= $request->physical_zip;
            $agent->physical_county= $request->physical_county;
            $agent->physical_county_no= $request->physical_countyno;  
            $agent->status= $request->adminstatus;
            if($request->type == 'Agent')
            {
                $agent->type = $request->typename;
                $agent->fname= $request->fname;
                $agent->mname= $request->mname;
                $agent->lname= $request->lname;
            }
            else
            {
                $agent->company_name = $request->company_name;
                $agent->agency_name = $request->agency_name;
            }
            $agent->address1= $request->address1;
            $agent->address2= $request->address2;
            $agent->city= $request->city;
            
            
            $agent->zip= $request->zip;
            $agent->country= $request->country;
            $agent->telephone1= $request->telephone1;
            $agent->telephone2= $request->telephone2;
            $agent->ext1= $request->ext1;
            $agent->ext2= $request->ext2;
            $agent->telephone_type1= $request->telephone_type1;
            $agent->telephone_type2= $request->telephone_type2;
            $agent->email= $request->basic_email;
            $agent->fax= $request->fax;     
        }
        else if($tabtoredirect == '3')
        {
            // Update Login Info
            $agent->locked = $request->locked;
            $locked = $request->locked;
            if($locked !== $old_locked_flag)
            {
                if($locked == 0)
                {
                    $agent->first_login = 0;
                    $agent->reset_attempts = 0;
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
                    $link = env('APP_URL').'/live/broker-agent/unlock';

                    $data = array('email' => $email, 'name' => $name, 'from' =>'vijay@domyinsurance.com', 'code' =>$rand,'link'=>$link);       
                    Mail::send( 'Mohan-BA-Admin/send_agent_unlock_email', $data, function( $message ) use ($data)
                    {
                        $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance', $data['code'], $data['link'] )->subject( 'Do My Insurance Agent Unlock Account' );
                    });
                    agent_admin::where('id', $id)->update(['vcode'=>$rand]);
                }
                agent_admin::where('id', $id)->update(['login_count'=>0]);
            }
        }
        else if($tabtoredirect == '5')
        {
            // Update Formation Info
            $agent->federal_id = $request->federal_id;
            $agent->authority = $request->authority;
            $agent->typeofcorp_effect = $request->typeofcorp_effect;
            $agent->typeofcorp1 = $request->typeofcorp1;
            $agent->typeofcorp = $request->typeofcorp;
            $agent->state_of_formation  = $request->state_of_formation;
            $agent->formation_legalname = $request->formation_legalname;
            $agent->contact_number  = $request->contact_number;
            $agent->agent_fname = $request->agent_fname;
            $agent->agent_mname  = $request->agent_mname;
            $agent->agent_lname = $request->agent_lname;
            $agent->billingtoo = $request->billingtoo;

            if(isset($request->sos_certi_one) && $request->sos_certi_one != ''){
                $filename = time() . '_' . str_replace(' ', '_', $request->sos_certi_one->getClientOriginalName());
                
                $path = s3_upload($request->sos_certi_one, 'internal/sos_certificates', 's3', $filename);
                
                $agent->sos_certi_one = $path; 
            }

            if(isset($request->sos_certi_two) && $request->sos_certi_two != ''){
                $filename = time() . '_' . str_replace(' ', '_', $request->sos_certi_two->getClientOriginalName());
                
                $path = s3_upload($request->sos_certi_two, 'internal/sos_certificates', 's3', $filename);
                
                $agent->sos_certi_two = $path;
            }

            $agent_fname1 = $request->agent_fname1;
            $agent_mname1= $request->agent_mname1;
            $agent_lname1= $request->agent_lname1;
            $agent_position= $request->agent_position;
            $agent_per=$request->agent_per;
            $effective_date=$request->effective_date;
            // echo "<pre>";print_r($request->all());exit;
            agent_shareholder::where('agent_id',$id)->delete();
            foreach($agent_fname1 as $key=>$value){
                if($value != ""){
                    //add shareholder                    
                    $share_holder_data = new agent_shareholder;                    
                    $share_holder_data->agent_fname1 = $value;
                    $share_holder_data->agent_mname1 = $agent_mname1[$key];
                    $share_holder_data->agent_lname1 = $agent_lname1[$key];
                    $share_holder_data->agent_position1 = $agent_position[$key];
                    $share_holder_data->agent_id = $id;
                    $share_holder_data->agent_per = $agent_per[$key];
                    $share_holder_data->effective_date = ($effective_date[$key] != '') ? date('Y-m-d',strtotime($effective_date[$key])) : null;
                    $share_holder_data->save();
                }
            }
        }
        /* else if($tabtoredirect == '5')
        {
            // Update Taxaion Info
        } */
        else if($tabtoredirect == '4')
        {
            $agent->status= $request->adminstatus;

        }
        else
        {

            if ($file = $request->hasFile('type_of_agreement')) {
                $file = $request->file('type_of_agreement');
                $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                $path = s3_upload($file, 'uploadlicense', 's3', $filename);
                $agent->type_of_agreement = $path;
            } else {
                $filename = $agent->type_of_agreement ?? null;
            }

            $agent->business_license_jurisdiction = $request->business_license_jurisdiction;
            $agent->business_license = $request->business_license;
            $agent->business_license1 = $request->business_license1; 
            $agent->city_name = $request->city_name;
            $agent->business_license2 = $request->business_license2;
            $agent->business_license3 = $request->business_license3;
            $agent->due_date2 = $request->due_date2;
            $agent->type_of_agreement = $filename;
            // Update License Info
        }        
        
        $agent->update();
        return redirect('Ganesh-Admin/agent/'.$id.'/edit?tab='.$tabtoredirect)->with('success','Successfully Update Agent!');
    }

    public function updateemail(Request $request,$id)
    {
        // print_r($request->email);exit;
        $agent = agent_admin::where('id',$id)->first();
        $fname = $agent->fname;
        $email= $request->email;
        $password =  $this->generateStrongPassword();
        $password1 =  bcrypt($password);
        $cc='leena@meghtechnologies.com';
        
        $data = array('email' => $email, 'firstName' => $fname, 'from' =>'leena@meghtechnologies.com', 'password' =>$password,'type'=>$cc);       
        Mail::send( 'Mohan-BA-Admin/email/agent_register', $data, function( $message ) use ($data)
        {
            $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance Employee Email Update', $data['password'], $data['type'] )->subject( 'Do My Insurance Employee Username and Password.' );
        });

        DB::table('employees')->where('id', $id)->update(['email'=>$email,'password'=>$password1,'npassword'=> $password]);
        echo true;
    }

     

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        agent_admin::where('id',$id)->delete();
        return redirect(route('agent.index'))->with('success','Successfully Deleted Agent');
    }
    public function uploadlicense(Request $request)
    {
        print_r($request->all());
        exit();
    }
    public function agentEmailValidation(Request $request)
    {
//        print_r($request->all());die;
        $email= agent_admin::where('email',$request->email)->get()->first();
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
    public function uniqueIDValidation(Request $request)
    {
//        print_r($request->all());die;
        $agent= agent_admin::where('agent_id',$request->agent_id)->get()->first();
        if(empty($request->id)){
            return response()->json($agent);  
        }
        else{
            if($request->id == $agent->id){
                $agent = 'agent-id valid for these id';
                return response()->json($agent);  
            }
            else{
                return response()->json($agent);  
            }
        }
    }

   public function deletesoscerti(Request $request){
    $certi_name = $request->certiname; 
    $agent_id = $request->agent_id;
    $type = $request->type;

    if($certi_name != null){
        $filePath = str_starts_with($certi_name, 'sos_certificates/') ? $certi_name : 'sos_certificates/' . $certi_name;
        
        s3_delete($filePath);

        if($type == 'sos_certi_one')
        {
            DB::table('agents')->where('id', $agent_id)->update(['sos_certi_one' => '']);
        }
        if($type == 'sos_certi_two')
        {
            DB::table('agents')->where('id', $agent_id)->update(['sos_certi_two' => '']);
        }
    }
    
    return response()->json('success');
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

        return view('/Mohan-BA-Admin/profile', compact(['bankdata','carddata','loandata','bankmaster','admin_notes','taxfederal1','upload1','admin_shareholder','admin2','total','upload','admin_professional','taxstate','agent','ceo','cfo','sece','sec','taxfederal']));

        //return view('/VARR-Admin/profile');

    }


    
    // Update the shareholder details based on the form data
    function updateadminformationsinfo(Request $request, $agent)
    {

    //dd($request->all());
    $admin_shareholder = agent_admin::find($agent); // Replace with your model

    if (!$admin_shareholder) {
        return redirect()->back()->with('error', 'Agent not found.');
    }
      $admin_shareholder->typeofcorp = $request->input('typeofcorp');

    if ($request->hasFile('sos_certi_one')) {
        $file = $request->file('sos_certi_one');
        $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
        
        s3_upload($file, 'internal/sos_certificates', 's3', $filename);
        
        $admin_shareholder->sos_certi_one = $filename;
    }

    if ($request->hasFile('sos_certi_two')) {
        $file = $request->file('sos_certi_two');
        $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
        
        s3_upload($file, 'internal/sos_certificates', 's3', $filename);
        
        $admin_shareholder->sos_certi_two = $filename;
    }

    
    $admin_shareholder->contact_number  = $request->contact_number;
    $admin_shareholder->fname = $request->agent_fname;
    $admin_shareholder->mname  = $request->agent_mname;
    $admin_shareholder->lname = $request->agent_lname;
   
    $admin_shareholder->save();

    $userid = Auth::user()->id;

    $corporation = $request->corporation; 

   DB::table('users')
    ->where('id', $userid)
    ->update(['corporation' => $corporation]);


    return redirect('Ganesh-Admin/agent/' . $agent . '/edit?tab=5')
        ->with('success', 'Admin Shareholder information updated successfully.');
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
            return redirect('Ganesh-Admin/agent/'.$agent.'/edit?tab=5')->with('success', 'Admin Shareholder information added successfully.');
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

            return redirect('Ganesh-Admin/agent/'.$agent.'/edit?tab=5')->with('success', 'Admin Shareholder information updated successfully.');
    }





    public function deleteadminshareinformation(Request $request, $agent)
{
    $admin_shareholderId = $request->input('shareholder_id');

    // Delete the shareholder record
    $deleted = DB::table('admin_shareholder')->where('id', $admin_shareholderId)->delete();

    if ($deleted) {
        return response()->json([
            'success' => true,
            'redirect_url' => url('Ganesh-Admin/agent/'.$agent.'/edit?tab=5'),
            'message' => 'Conversation sheet deleted successfully.'
        ]);
    } else {
        return response()->json(['status' => 'error']);
    }
}

public function deleteCertificate(Request $request, $agent){

    $sos_certi = $request->input('certificate');

    $admin_shareholder = agent_admin::find($agent);
    if (!$admin_shareholder) {
        return response()->json(['error' => 'Agent not found'], 404);
    }

    $column = $sos_certi;
    $certi_name = $admin_shareholder->$column;

    if ($certi_name) {
        $filePath = 'adminupload/' . $certi_name;
        
        s3_delete($filePath);

        $admin_shareholder->update([$column => '']);
    }

    return response()->json([
        'success' => true,
        'redirect_url' => url('Ganesh-Admin/agent/' . $agent . '/edit?tab=5')
    ]);
}

    function getadminshareinformation($id)
    {
        
        $admin_shareholder = admin_shareholder::findOrFail($id);
       
        return response()->json($admin_shareholder);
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

    public function editAgeCommissionInfo(Request $request)
    {
        $returnValue = DB::table('agent_commission_info')->where('id',$request->id)->get();
        return response()->json($returnValue);  
    }
    public function editAgenteeInfo(Request $request)
    {
        $returnValue = DB::table('Agencyagent')->where('id', $request->id)->first();
        $returnValue2 = DB::table('AgencyInsurancelicense')->where('agent_id', $request->id)->get();

        return response()->json([
            'returnValue' => $returnValue,
            'returnValue2' => $returnValue2
        ]);
    }

    public function editCommissionInfoagen(Request $request)
    {

       $statedata = $request->statename; // this is an array because of name="statename[]"

      $statename = is_array($statedata) ? implode(',', $statedata) : '';

        $updaterefe = DB::table('agent_commission_info')->where('id', $request->businessidupdate)
    ->update([
        'statename' => $statename,
        'commission_note' => $request->commission_note
    ]);

        return redirect('Ganesh-Admin/agent/'.$request->agentid.'/edit?tab=12')->with('success', 'Record updated successfully.');
    }

    public function agentdeleteproduct($id)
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
        ->orderBy(DB::raw('CAST(SUBSTRING_INDEX(agent_id, "-", -1) AS UNSIGNED)'), 'desc')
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

public function getAgreementStates(Request $request)
{
    $existingProfessions = DB::table('Insurancelicense')
        ->where('agent_id', $request->agentid)
        ->where('state', $request->licenseId) // e.g., 'GA'
        ->pluck('profession') // Get only the profession values
        ->toArray(); // Convert to array for PHP logic

    return response()->json($existingProfessions);
}

public function getAgreementtypeproduct(Request $request)
{
    // Step 1: Fetch professions
    $rawRecords = DB::table('Insurancelicense')
        ->where('agent_id', $request->agentid)
        ->where('state', $request->licenseId)
        ->pluck('profession')
        ->toArray();

    // Step 2: Normalize professions (split comma-separated)
    $record = [];
    foreach ($rawRecords as $item) {
        $record = array_merge($record, explode(',', $item));
    }
    $record = array_unique(array_map('trim', $record));

    // Step 3: Build dropdown options based on professions
    $options = '';

      if (in_array('Health', $record)) {
        $options .= '<option value="Health">Accident and Sickness</option>';
    }

    if (in_array('Property-Casualty', $record)) {
        $options .= '<option value="Bond">Bond</option>';
        $options .= '<option value="Commercial Line">Commercial Line</option>';
        $options .= '<option value="Personal Line">Personal Line</option>';
        
        
    }

    if (in_array('Life', $record)) {
        $options .= '<option value="Annuity">Annuity</option>';
        $options .= '<option value="Life">Life</option>';
        
    }

  

    // Step 4: Fetch existing type of insurance (already selected)
    $existingTypeofInsurance = DB::table('agent_licence_pro')
        ->where('agent_id', $request->agentid)
        ->where('state', $request->licenseId)
        ->orderBy('typeofinsurance', 'ASC')  
        ->pluck('typeofinsurance')
        ->toArray();

    return response()->json([
        'options' => $options,
        'existing' => $existingTypeofInsurance
    ]);
}



public function getAgreementStatess(Request $request)
{
   /*  $existingProfessions = DB::table('Insurancelicense')
        ->where('agent_id', $request->agentid)
        ->where('state', $request->licenseId) // e.g., 'GA'
        ->pluck('profession') // Get only the profession values
        ->toArray(); // Convert to array for PHP logic

    return response()->json($existingProfessions); */

    $licenseId = $request->input('licenseId');
    $agentId = $request->input('agentId');

    $license = DB::table('Insurancelicense')
        ->where('id', $licenseId)
        ->where('agent_id', $agentId)
        ->orderBy('profession', 'ASC')
        ->first();

    if (!$license) {
        return response()->json([
            'states' => [],
            'companies' => [],
        ]);
    }

   if (in_array($license->profession, ['Life', 'Health'])) {
    $type = ['Life-Health', 'Annuity'];
    } elseif ($license->profession == 'Property-Casualty') {
        $type = ['Property-Casualty'];
    } elseif ($license->profession == 'Bond') {
        $type = ['Bond'];
    } elseif ($license->profession == 'Life') {
        $type = ['Life-Health'];
    } elseif ($license->profession == 'Health') {
        $type = ['Life-Health'];
    } else {
        $type = [$license->profession];
    }

    $companies = DB::table('insurancecompany')
        ->whereIn('type_of_insurance_company', $type)
        ->where('state', $license->state)
        ->orderBy('company_name', 'ASC')
        ->get();
   
    $states = [$license->state => $license->state];

    return response()->json([
        'states' => $states,
        'companies' => $companies,
    ]);
}
public function getAgreementName(Request $request)
{
    $names = DB::table('forms')
        ->where('aggtypes', $request->type)
        ->whereNotNull('formno')
        ->get(['id', 'formno']);

    return response()->json(['name' => $names]);
}
public function getaggdata(Request $request)
{
    $form = DB::table('forms')->where('id', $request->formname)->first();
    $companyname = ' ';
    

    $str = $form->description;

    if ($str != '') {

        $array_values = array($companyname);

        $arr = array("{(companyname)}");
            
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

    return response()->json($data);
}
public function sendEmail(Request $request) 
{
    $agent = DB::table('agents')->where('id', $request->agent_id)->first();
    $form = DB::table('forms')->where('id', $request->agreement_name)->first();

    $email = $agent->email;
    $subject = $form->formno;
    $subject1 = $request->typeagreement;
    $str =$form->description;


    if ($form->formno == 'DMI-1052 (Acord 25)') {
        $logo =  s3_public_url('admincss/img/logo.png');
            
    
    require base_path('storage/app/public/libs/fdpf/fpdf.php');

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->Image($logo, 80, 10, 50);
        $pdf->Ln(40);

        // Title
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 8, 'CERTIFICATE OF LIABILITY INSURANCE New', 0, 1, 'C');

        $pdf->Ln(10);

        // Table Headers
        $pdf->SetFont('Arial', 'B', 12);
        
        $pdf->SetFont('Arial', '', 12);

        // Table Rows
        $fields = [
            'Company Name' => '',
            'Dba Name' => '',
            'Telephone' => '',
            'Telephone Type' => '',
            'Address' => '',
            'Country' => '',
            'City' => '',
            'State' => '',
            'Zip' => '',
            'Business Email' => '',
            'Contact Mobile' => '',
            'Effective Date' => '',
            'Obligee State' => '',
            'INSURER A' => '',
            'INSURER B' => '',
            'INSURER C' => '',
            'INSURER D' => '',
            'INSURER E' => '',
            'INSURER F' => '',
            'CERTIFICATE Number' => '',
            'REVISION Number' => '',
            'COMMERCIAL GENERAL LIABILITY' => '',
            'GENL AGGREGATE LIMIT' => '',
            'AUTOMOBILE LIABILITY' => '',
            'AUTHORIZED REPRESENTATIVE' => '',
            'EACH OCCURRENCE' => '',
            'INSRLTR' => '',
            'DAMAGE TO RENTED' => '',
            'PERSONAL & ADV INJURY' => '',
            'GENERAL AGGREGATE' => '',
            'PRODUCTS - COMP/OP AGG' => '',
            'COMBINED SINGLE' => '',
            'BODILY INJURY' => '',
            'PROPERTY DAMAGE' => '',
            'WORKERS COMPENSATION' => '',
            'ANYPROPRIET' => '',
            'E.L. DISEASE' => '',
            'E.L. DISEASE - POLICY LIMIT' => '',
            'DESCRIPTION OF OPERATIONS' => '',
            'ERTIFICATE HOLDER' => '',
            'AUTHORIZED REPRESENTATIVE' => '',
            'MED EXP (Any one person)' => '',
            'BODILY INJURY (Per accident)' => '',
            'E.L. EACH ACCIDENT' => '',
            
        ];

        // Loop through fields to create table rows
        foreach ($fields as $key => $value) {
            $pdf->Cell(80, 10, $key, 1, 0, 'L');
            $pdf->Cell(100, 10, $value, 1, 1, 'L');
        }

    
        // Save the PDF file
        $pdfFilename = time() . '_form.pdf';
        s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
    
    }else if ($form->formno == 'Accord 125 new') {
            $logo =  s3_public_url('admincss/img/logo.png');
    
    require base_path('storage/app/public/libs/fdpf/fpdf.php');

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->Image($logo, 80, 10, 50);
        $pdf->Ln(40);

        // Title
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 8, 'COMMERCIAL INSURANCE APPLICATION new', 0, 1, 'C');

        $pdf->Ln(10);

        // Table Headers
        $pdf->SetFont('Arial', 'B', 12);
        
        $pdf->SetFont('Arial', '', 12);

        // Table Rows
        $fields = [
                'Company' => '',
                'Company Name' => '',
                'Dba Name' => '',
                'Telephone' => '',
                'Telephone Type' => '',
                'Address' => '',
                'Country' => '',
                'City' => '',
                'State' => '',
                'Zip' => '',
                'Business Email' => '',
                'Contact Mobile' => '',
                'Effective Date' => '',
                'Obligee State' => '',
                'Agency Customer ID' => '',
                'Agency' => '',
                'Phone (A/C, No. Ext)' => '',
                'Policy Number' => '',
                'Today' => '',
                'Payment Plan' => '',
                'linesofbusiness' => '',
                'billingplan' => '',
                'paymentplan' => '',
                'natureofbusiness' => '',
                'interest' => '',
                'citulimit' => '',
                'fulltimeempl' => '',
                'parttimrempl' => '',
                'annualrevenue' => '',
                'occupiedarea' => '',
                'opentopublica' => '',
                'totalbuidinga' => '',
                'anyarealeasedtoother' => '',
                'additionalinterest' => '',
                'losehistory' => '',
                'parentcompany' => '',
                'prelationdescription' => '',
                'powne' => '',
                'BOWNED' => '',
                'AMOUNT' => '',
                'BOWNED' => '',
                'FORMALSAFETY' => '',
                'ANYEXPOSURETOFLAMMABLES' => '',
                'LINEOFBUSINESS' => '',
                'POLICYNUMBER' => '',
                'POLICYORCOVERAGE' => '',
                'anypastlosses' => '',
                'propertyinsurance' => '',
                'OCCURDATE' => '',
                'EXPLANATION' => '',
                'RESOLUTION' => '',
                'RESOLVEDATE' => '',
                'OCCURDATEF' => '',
                'EXPLANATIONF' => '',
                'RESOLUTIONF' => '',
                'RESOLVEDATEF' => '',
                'OCCURDATEJ' => '',
                'EXPLANATIONJ' => '',
                'RESOLUTIONJ' => '',
                'RESOLVEDATEJ' => '',
                'hasbusiness' => '',
                'anyforeignopersttons' => '',
                'doesapplicant' => '',
                'doesapplicantol' => '',
                'doesapplicantoo' => '',
                'occurancedateone' => '',
                'occurancedatetwo' => '',
                'occurancedatethree' => '',
                'lineone' => '',
                'linetwo' => '',
                'linethree' => '',
                'occurateclaimone' => '',
                'occurateclaimtwo' => '',
                'occurateclaimthree' => '',
                'dateofone' => '',
                'dateoftwo' => '',
                'dateofthree' => '',
                'amountpaidone' => '',
                'amountpaidtwo' => '',
                'amountpaidthree' => '',
                'amountresone' => '',
                'amountrestwo' => '',
                'amountresthree' => '',
                'subrogone' => '',
                'subrogtwo' => '',
                'subrogthree' => '',
                'claimopenone' => '',
                'claimopentwo' => '',
                'claimopenthree' => '',
                
            ];

        // Loop through fields to create table rows
        foreach ($fields as $key => $value) {
            $pdf->Cell(80, 10, $key, 1, 0, 'L');
            $pdf->Cell(100, 10, $value, 1, 1, 'L');
        }

    
        // Save the PDF file
        $pdfFilename = time() . '_form.pdf';
        s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
    }
            

    // Send email with attachment (no blade view)
    Mail::raw("Please find the attached agreement PDF.", function($message) use ($email, $subject, $subject1, $pdfPath, $pdfFilename) {
        $message->to($email)
                ->from('vijay@domyinsurance.com', 'DoMyInsurance')
                ->subject($subject1 . ' - ' . $subject)
                ->attach($pdfPath, [
                    'as' => $pdfFilename,
                    'mime' => 'application/pdf',
                ]);
    });

    return response()->json(['message' => 'Email with PDF attachment sent successfully.']);
}
public function getclient(Request $request)
{
    $id = $request->id;

    if(isset($id)) {
    $client = DB::table('commonregisters')->where('filename',$id)->first();
    $clientid = $client->id;
    }

    return response()->json(['clientid' => $clientid]);
}
public function updateClient(Request $request, $id)
{
    $updated = DB::table('agents')
        ->where('id', $id)
        ->update([
            'isfsc' => $request->isfsc,
            'clientid' => $request->clientid,
        ]);

    return redirect('Ganesh-Admin/agent/'.$id.'/edit?tab=14')->with('success','Successfully Update Agent!');
}

}


