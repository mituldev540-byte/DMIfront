<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\agent_admin;
use Illuminate\Support\Facades\DB;
use App\Models\Adminupload;
use App\Models\agent_shareholder;
use App\Models\agent_registration;
use App\Models\taxstate;
use App\Models\taxfederal;
use App\Models\admin_shareholder;
use App\Models\taxfederalstate;
use View;
use Validator;
use Redirect;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
class AdminAgentController extends Controller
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
        $total = agent_shareholder::sum('agent_per');
        //$agent = agent_admin::All();
        $agent = agent_admin::where('status', 1)->get();
        $agentinactive = agent_admin::where('status', 0)->get();
        $agenthold = agent_admin::where('status', 2)->get();
        $agentinactiveAgent = agent_admin::where('usertype', 'Agent')->get();
        $agentinactiveAgency = agent_admin::where('usertype','Agency')->get();
        $agentinactiveall = agent_admin::get();
        // $agent = agent_registration::ALL();
        $admin2 = agent_shareholder::All();
        $taxstate = taxstate::All();
        return view('/employee/agent/agent',compact('agent','agentinactive','agentinactiveall','agentinactiveAgent','agentinactiveAgency','agenthold'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $agent_id = "0001";
        $agency_id = "0001";
        $lastagent = DB::table('agents')->select('agent_id')->where('usertype','Agent')->orderby('id','DESC')->first();
        $lastagency = DB::table('agents')->select('agent_id')->where('usertype','Agency')->orderby('id','DESC')->first();
           
        if(isset($lastagent))
        {

            $number='0001';
            $agentid = $lastagent->agent_id;
            $agent_id_digit_array = explode('-',$agentid);

            $agent_id = $agent_id_digit_array[2].'-'.$number;
             
        }
        if(isset($lastagency))
        {
            $number='0001';
            $agencyid = $lastagency->agent_id;
            $agency_id_digit_array = explode('-',$agencyid);
            $agency_id = $agency_id_digit_array[2].'-'.$number;
        }
        $next_agent_suggestion = str_pad($agent_id, 4, '0', STR_PAD_LEFT);
        $next_agency_suggestion = str_pad($agency_id, 4, '0', STR_PAD_LEFT);
        return view('/employee/agent/create',compact('next_agent_suggestion','next_agency_suggestion'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       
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
        // echo "<pre>";print_r($request->all());exit;
        $next_agent_suggestionnew = $request->filename1 . '-' . $request->filename2 . '-' . $request->filename5;
        $agent= new agent_admin;       
        $agent->agent_id =$next_agent_suggestionnew;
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
        $agent->status = 0;
        $password =  $this->generateStrongPassword();
        $password1 =  bcrypt($password);
        $agent->password = $password1;
        $agent->newpassword = $password;
        $cc='siddharth.sheth@meghtechnologies.com';
        
        $data = array('email' => $request->email, 'firstName' => $request->fname, 'from' =>'leena@meghtechnologies.com', 'password' =>$password,'type'=>$cc);       
        Mail::send('employee/email/agent_register', $data, function( $message ) use ($data)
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
        return redirect('employee/empagent')->with('success','Successfully Added Agent / Agency');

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
        $agent = agent_admin::where('id',$id)->first(); 
        $admin2 = admin_shareholder::All();
        $type= $agent->typeofcorp;
 
        if(isset($agent)) {
        $type= $agent->typeofcorp;
        } else {
        $type= '';
        }
     
        
        
        $taxstate = taxstate::All();
        $upload = Adminupload::where('user_type','=','Agent')->get();
         $taxfederal= taxfederal::where('type_of_entity','=', $type)->first();
        $taxfederal1= taxfederalstate::where('type_of_entity','=', $type)->first();
        $conversations = DB::table('conversation_sheet')->where('agentbrokerid',$id)->orderBy('created_at','desc')->get(); 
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
      $notes = DB::table('notes_sheet')->where('notetype_user','Agent/Agency')->where('noteagentbrokerid',$id)->orderBy('created_at','desc')->get(); 
      $appoinment = DB::table('appointment')->where('client_type','agent_broker')->where('client_id_no',$id)->orderBy('created_at','desc')->get();
      $trainings = DB::table('training')->get();
      $agent_shareholder = agent_shareholder::orderBy('id', 'ASC')->where('agent_id',$id)->get();
      $insCommissionData = DB::table('agent_commission_info')->where('agen_id',$id)->get();
      
      $insuranceLicens = DB::table('Insurancelicense')->where('agent_id',$id)->get();
      $professions = [];
      $states = [];
      foreach ($insuranceLicens as $license) {
        if ($license->state) {
        $states[] = $license->state;
        }
        if($license->profession == 'Life'){
            $professions[] = 'Life-Health';
        } elseif($license->profession == 'Health'){
            $professions[] = 'Life-Health';
        }elseif($license->profession == 'Property-Casualty'){
            $professions[] = 'Bond Commercial Line';
        } else {
            $professions[] = $license->profession;
        }
      }
      
      
    $professions = array_unique($professions);
    $states = array_unique($states);

    $InsuranceCompanies = DB::table('insurancecompany')
        ->whereIn('type_of_insurance_company', $professions)
        ->whereIn('state', $states)
        ->orderBy('company_name', 'ASC')
        ->get();

    //dd($InsuranceCompanies);
          
          $agentCommissionInfo = DB::table('agent_commission_info')
            ->where('agen_id', $agent->id)
            ->pluck('commission_insurance_company')
            ->toArray();

    
        return view('/employee/agent/edit',compact(['trainings','appoinment','agent','taxstate','upload','total','taxfederal','taxfederal1','conversations','notes','taskall','insCommissionData','empfsc','relatedNames','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','agentContactData','agent_shareholder','InsuranceCompanies','agentCommissionInfo']));
    }

    public function editAgentContactInfo(Request $request)
    {
        $returnValue = DB::table('agent_contact_info')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }

    public function deleteAgentContactInfo($id)
    {
        $agentagency = DB::table('agent_contact_info')->where('id',$id)->first();
        if($agentagency){
            $agent_id = $agentagency->agent_id;
        DB::table('agent_contact_info')->where('id',$id)->delete();
        return redirect('employee/empagent/'.$agentagency->agent_id.'/edit?tab=2')->with('error','Your Record Deleted Successfully');
    }
    else{
        return redirect()->back()->with('error','Your Record Not Found');
    } 
   }
    
    public function addempagentContactInfo(Request $request)
    {
        $requestData = $request->all();
        $agent_id = $requestData['id'] ?? '';  
        $dmi_agent_id = $requestData['dmi_agent_id'] ?? '';  
        $typename = $requestData['typename'] ?? '';  
        $fname = $requestData['fname'] ?? '';  
        $mname = $requestData['mname'] ?? '';  
        $lname = $requestData['lname'] ?? '';  
        $address1 = $requestData['address1'] ?? '';  
        $address2 = $requestData['address2'] ?? '';  
        $country = $requestData['country'] ?? '';  
        $city = $requestData['city'] ?? '';  
        $state = $requestData['state'] ?? '';  
        $zip = $requestData['zip'] ?? '';  
        $telephone1 = $requestData['telephone1'] ?? '';  
        $telephone_type1 = $requestData['telephone_type1'] ?? '';  
        $ext1 = $requestData['ext1'] ?? '';  
        $telephone2 = $requestData['telephone2'] ?? '';  
        $telephone_type2 = $requestData['telephone_type2'] ?? '';  
        $ext2 = $requestData['ext2'] ?? '';  
        $fax = $requestData['fax'] ?? '';  
        $email = $requestData['email'] ?? '';  
        $billingcity = $requestData['billingcity'] ?? '';  
        $billingtelephone = $requestData['billingtelephone'] ?? '';  
        $billingemail = $requestData['billingemail'] ?? '';  
        $billingcontact = $requestData['billingcontact'] ?? '';  

        $insert2 = DB::table('agent_contact_info')->insert([
                    'agent_id'         => $agent_id,
                    'agent_dmi_id'     => $dmi_agent_id,
                    'nametype'         => $typename,
                    'fname'            => $fname,
                    'mname'            => $mname,
                    'lname'            => $lname,
                    'address1'         => $address1,
                    'address2'         => $address2,
                    'country'          => $country,
                    'city'             => $city,
                    'state'            => $state,
                    'zip'              => $zip,
                    'telephone1'       => $telephone1,
                    'telephone1_type'  => $telephone_type1,
                    'ext1'             => $ext1,
                    'telephone2'       => $telephone2,
                    'telephone2_type'  => $telephone_type2,
                    'ext2'             => $ext2,
                    'fax'              => $fax,
                    'email'            => $email,
                    'billingcity'      => $billingcity,
                    'billingtelephone' => $billingtelephone,
                    'billingemail'     => $billingemail,
                    'billingcontact'   => $billingcontact,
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
        //print_r($tabtoredirect);
       // exit();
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
            $agent->state= $request->state;
            $agent->zip= $request->zip;
            $agent->country= $request->country;
            $agent->telephone1= $request->telephone1;
            $agent->telephone2= $request->telephone2;
            $agent->ext1= $request->ext1;
            $agent->ext2= $request->ext2;
            $agent->telephone_type1= $request->telephone_type1;
            $agent->telephone_type2= $request->telephone_type2;
            $agent->email= $request->basic_email;
            $agent->status= $request->adminstatus;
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
                    Mail::send( 'employee/send_agent_unlock_email', $data, function( $message ) use ($data)
                    {
                        $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance', $data['code'], $data['link'] )->subject( 'Do My Insurance Agent Unlock Account' );
                    });
                    agent_admin::where('id', $id)->update(['vcode'=>$rand]);
                }
                agent_admin::where('id', $id)->update(['login_count'=>0]);
            }
        }
        else if($tabtoredirect == '10')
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
        else if($tabtoredirect == '5')
        {
            // Update Taxaion Info
        }
        else if($tabtoredirect == '4')
        {
            $agent->status= $request->adminstatuss;
        }
        else 
        {
            /* dd($request->all()); */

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
            $agent->business_license2 = $request->business_license2;
            $agent->business_license3 = $request->business_license3;
            $agent->due_date2 = $request->due_date2;
            /* $agent->type_of_agreement = $filename; */
            // Update License Info
        }      
        
        $agent->update();
        return redirect('employee/empagent/'.$id.'/edit?tab='.$tabtoredirect)->with('success','Successfully Update Agent');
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
        Mail::send( 'employee/email/agent_register', $data, function( $message ) use ($data)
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
        return redirect(route('empagent.index'))->with('success','Successfully Deleted Agent');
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
    public function addnotesrelatedinlice1(Request $request)
{
    $professionString = is_array($request->profession)
        ? implode(',', $request->profession)
        : $request->profession;

    if ($file = $request->hasFile('Licensename'))
    {
        $file = $request->file('Licensename');

        $filename = $request->Licensename->getClientOriginalName();

        s3_upload(
            $file,
            'internal/Licensepdf',
            's3',
            $filename
        );

        $filname = $filename;

        $returnValue = DB::table('Insurancelicense')
            ->insert([
                'state' => $request->state,
                'agentlince_country' => $request->agentlince_country,
                'profession' => $professionString,
                'typeoflicense' => $request->typeoflicense,
                'license' => $request->license,
                'duedate' => $request->duedate,
                'effectivedate' => $request->effectivedate,
                'agent_id' => $request->agent_id,
                'licensename' => $filename,
            ]);
    }
    else
    {
        $returnValue = DB::table('Insurancelicense')
            ->insert([
                'state' => $request->state,
                'agentlince_country' => $request->agentlince_country,
                'profession' => $professionString,
                'typeoflicense' => $request->typeoflicense,
                'license' => $request->license,
                'duedate' => $request->duedate,
                'effectivedate' => $request->effectivedate,
                'agent_id' => $request->agent_id,
            ]);
    }

    $redirect_link = 'employee/empagent/' . $request->agent_id . '/edit?tab=6&active=2';

    return redirect($redirect_link)
        ->with('success', 'Insurance license Added Successfully');
}

 public function updatecoversationsheetedit1(Request $request)
{
    $requestData = $request->all();

    $editNoteData = [];

    if ($file = $request->hasFile('Licensename'))
    {
        $file = $request->file('Licensename');

        $filename = $request->Licensename->getClientOriginalName();

        s3_upload(
            $file,
            'internal/Licensepdf',
            's3',
            $filename
        );

        $filname = $filename;

        $editNoteData['licensename'] = $filename;
    }

    $editNoteData['state'] = $requestData['state'];

    //$editNoteData['profession'] = $requestData['profession'];

    $editNoteData['profession'] = isset($requestData['profession'])
        ? (is_array($requestData['profession'])
            ? implode(',', $requestData['profession'])
            : $requestData['profession'])
        : null;

    $editNoteData['license'] = $requestData['license'];
    $editNoteData['duedate'] = $requestData['duedate'];
    $editNoteData['effectivedate'] = $requestData['effectivedate'];

    DB::table('Insurancelicense')
        ->where('id', $requestData['liceince_id'])
        ->update($editNoteData);

    $redirect_link = 'employee/empagent/' . $requestData['agent_id'] . '/edit?tab=6&active=2';

    return redirect($redirect_link)
        ->with('success', 'License Updated Successfully');
}
    public function insurancelidestroy1(Request $request,$id) {
    
        $getdata=DB::table('Insurancelicense')->where('id',$id)->first();
        DB::table('Insurancelicense')->where('id',$id)->delete();

      $redirect_link = 'employee/empagent/'.$getdata->agent_id.'/edit?tab=6&active=2';
      return redirect($redirect_link)->with('success', 'Insurance license delete Successfully');

    }

    public function deletecoversationsheet(Request $request, $id)
    {
        $agentagency =  DB::table('conversation_sheet')->where('id',$id)->first();

       if ($agentagency) {

            $agentbrokerid = $agentagency->agentbrokerid;
            
            DB::table('conversation_sheet')->where('id', $id)->delete();
    
            return redirect('employee/empagent/' . $agentbrokerid . '/edit?tab=8&active=1')
                   ->with('success', 'Conversation Deleted Successfully');
        } else {
            return redirect()->back()->with('error', 'Conversation not found.');
        }
    }

    public function deletenotesheet($id)
    {
        $agentagency =  DB::table('notes_sheet')->where('id',$id)->first();

       if ($agentagency) {

            $noteagentbrokerid = $agentagency->noteagentbrokerid;
        $notes = DB::table('notes_sheet')->where('id',$id)->first();
        DB::table('notes_sheet')->where('id',$id)->delete();
        return redirect('employee/empagent/' . $noteagentbrokerid . '/edit?tab=8&active=2')
            ->with('success', 'Notes Deleted Successfully');
       }else{
        return redirect()->back()->with('success','Notes Deleted Successfully');
    }
}
public function empaddAgreement(Request $request) {

    $form = DB::table('forms')->where('id', $request->agreement_name)->first();
    $str = $form->description ?? '';

    $pdfFilename = null;

    if ($form && ($form->formno == 'DMI-1052 (Acord 25)' || $form->formno == 'Accord 125 new')) {
        
        $logo = s3_public_url('admincss/img/logo.png');
    
        require_once base_path('storage/app/public/libs/fdpf/fpdf.php');

        $pdf = new \FPDF();
        $pdf->AddPage();
        
        try {
            $pdf->Image($logo, 80, 10, 50);
        } catch (\Exception $e) {
        }

        $pdf->Ln(40);

        // Title
        $pdf->SetFont('Arial', 'B', 16);
        if ($form->formno == 'DMI-1052 (Acord 25)') {$pdf->Cell(0, 8, 'CERTIFICATE OF LIABILITY INSURANCE New', 0, 1, 'C');
        } else {
            $pdf->Cell(0, 8, 'COMMERCIAL INSURANCE APPLICATION new', 0, 1, 'C');
        }

        $pdf->Ln(10);$pdf->SetFont('Arial', '', 12);

        // Fields array based on form type
        $fields = ($form->formno == 'DMI-1052 (Acord 25)') ? [
            'Company Name' => '', 'Dba Name' => '', 'Telephone' => '', 'Telephone Type' => '',
            'Address' => '', 'Country' => '', 'City' => '', 'State' => '', 'Zip' => '',
            'Business Email' => '', 'Contact Mobile' => '', 'Effective Date' => '',
            'Obligee State' => '', 'INSURER A' => '', 'INSURER B' => '', 'INSURER C' => '',
            'INSURER D' => '', 'INSURER E' => '', 'INSURER F' => '', 'CERTIFICATE Number' => '',
            'REVISION Number' => '', 'COMMERCIAL GENERAL LIABILITY' => '', 'GENL AGGREGATE LIMIT' => '',
            'AUTOMOBILE LIABILITY' => '', 'AUTHORIZED REPRESENTATIVE' => '', 'EACH OCCURRENCE' => '',
            'INSRLTR' => '', 'DAMAGE TO RENTED' => '', 'PERSONAL & ADV INJURY' => '',
            'GENERAL AGGREGATE' => '', 'PRODUCTS - COMP/OP AGG' => '', 'COMBINED SINGLE' => '',
            'BODILY INJURY' => '', 'PROPERTY DAMAGE' => '', 'WORKERS COMPENSATION' => '',
            'ANYPROPRIET' => '', 'E.L. DISEASE' => '', 'E.L. DISEASE - POLICY LIMIT' => '',
            'DESCRIPTION OF OPERATIONS' => '', 'ERTIFICATE HOLDER' => '', 'MED EXP (Any one person)' => '',
            'BODILY INJURY (Per accident)' => '', 'E.L. EACH ACCIDENT' => ''
        ] : [
            'Company' => '', 'Company Name' => '', 'Dba Name' => '', 'Telephone' => '',
            'Telephone Type' => '', 'Address' => '', 'Country' => '', 'City' => '',
            'State' => '', 'Zip' => '', 'Business Email' => '', 'Contact Mobile' => '',
            'Effective Date' => '', 'Obligee State' => '', 'Agency Customer ID' => '',
            'Agency' => '', 'Phone (A/C, No. Ext)' => '', 'Policy Number' => '',
            'Today' => '', 'Payment Plan' => '', 'linesofbusiness' => '', 'billingplan' => '',
            'paymentplan' => '', 'natureofbusiness' => '', 'interest' => '', 'citulimit' => '',
            'fulltimeempl' => '', 'parttimrempl' => '', 'annualrevenue' => '', 'occupiedarea' => '',
            'opentopublica' => '', 'totalbuidinga' => '', 'anyarealeasedtoother' => '',
            'additionalinterest' => '', 'losehistory' => '', 'parentcompany' => '',
            'prelationdescription' => '', 'powne' => '', 'AMOUNT' => '', 'FORMALSAFETY' => '',
            'ANYEXPOSURETOFLAMMABLES' => '', 'LINEOFBUSINESS' => '', 'POLICYNUMBER' => '',
            'POLICYORCOVERAGE' => '', 'anypastlosses' => '', 'propertyinsurance' => '',
            'OCCURDATE' => '', 'EXPLANATION' => '', 'RESOLUTION' => '', 'RESOLVEDATE' => '',
            'OCCURDATEF' => '', 'EXPLANATIONF' => '', 'RESOLUTIONF' => '', 'RESOLVEDATEF' => '',
            'OCCURDATEJ' => '', 'EXPLANATIONJ' => '', 'RESOLUTIONJ' => '', 'RESOLVEDATEJ' => '',
            'hasbusiness' => '', 'anyforeignopersttons' => '', 'doesapplicant' => '',
            'doesapplicantol' => '', 'doesapplicantoo' => '', 'occurancedateone' => '',
            'occurancedatetwo' => '', 'occurancedatethree' => '', 'lineone' => '',
            'linetwo' => '', 'linethree' => '', 'occurateclaimone' => '', 'occurateclaimtwo' => '',
            'occurateclaimthree' => '', 'dateofone' => '', 'dateoftwo' => '', 'dateofthree' => '',
            'amountpaidone' => '', 'amountpaidtwo' => '', 'amountpaidthree' => '',
            'amountresone' => '', 'amountrestwo' => '', 'amountresthree' => '', 'subrogone' => '',
            'subrogtwo' => '', 'subrogthree' => '', 'claimopenone' => '', 'claimopentwo' => '',
            'claimopenthree' => ''
        ];

        // Loop through fields to create table rows
        foreach ($fields as $key =>$value) {
            $pdf->Cell(80, 10,$key, 1, 0, 'L');
            $pdf->Cell(100, 10,$value, 1, 1, 'L');
        }

        // PDF को सीधे AWS S3 पर अपलोड करना (`s3_upload` हेल्पर का उपयोग करके)
        $pdfFilename = time() . '_form.pdf';
        s3_upload($pdf->Output('S'), 'internal/adminupload', 's3',$pdfFilename);
    }

    // Agreement Document Upload to AWS S3
    $agreementDocName = null;
    if ($request->hasFile('agreement_documents')) {
        $file =$request->file('agreement_documents');
        $agreementDocName =$file->getClientOriginalName();
        
        // S3 पर अपलोड करें
        s3_upload($file, 'internal/agreement_documents', 's3',$agreementDocName);
    }

    // Database Insert
    DB::table('Agent_agreement')->insert([
        'agreement_name' => $request->agreement_name,
        'agent_id' => $request->agent_id,
        'agreement_documents' => $agreementDocName,
        'file' => $pdfFilename ?? '',
        'type' => $request->typeagreement,
        'updated_at' => now(),
        'created_at' => now(),
    ]);

    $redirect_link = 'employee/empagent/' .$request->agent_id . '/edit?tab=6&active=3';
    return redirect($redirect_link)->with('success', 'Agreement Added Successfully');
}
public function empupdateagreement(Request $request)
{
    $requestData = $request->all();

    if ($file = $request->hasFile('agreement_documents'))
    {
        $file = $request->file('agreement_documents');

        $filename = $request->agreement_documents->getClientOriginalName();

        s3_upload(
            $file,
            'internal/agreement_documents',
            's3',
            $filename
        );

        $editNoteData = [];

        $editNoteData['agreement_name'] = $requestData['agreement_name'];
        $editNoteData['agreement_documents'] = $filename;
        $editNoteData['updated_at'] = date('y-m-d H:i:s');

        $update = DB::table('Agent_agreement')
            ->where('id', $requestData['agrement_id'])
            ->update($editNoteData);
    }
    else
    {
        $editNoteData = [];

        $editNoteData['agreement_name'] = $requestData['agreement_name'];
        $editNoteData['updated_at'] = date('y-m-d H:i:s');

        $update = DB::table('Agent_agreement')
            ->where('id', $requestData['agrement_id'])
            ->update($editNoteData);
    }

    $redirect_link = 'employee/empagent/' . $request->agent_id . '/edit?tab=6&active=3';

    return redirect($redirect_link)
        ->with('success', 'Agreement Added Successfully');
}
public function empAgreementdestroy(Request $request,$id) {
    
    $getdata=DB::table('Agent_agreement')->where('id',$id)->first();
    DB::table('Agent_agreement')->where('id',$id)->delete();

  $redirect_link = 'employee/empagent/'.$getdata->agent_id.'/edit?tab=6&active=3';
  return redirect($redirect_link)->with('success', 'Agreement delete Successfully');

}
public function empeditAgeCommissionInfo(Request $request)
    {
        $returnValue = DB::table('agent_commission_info')->where('id',$request->id)->get();
        return response()->json($returnValue);  
    }


    public function empeditCommissionInfoagen(Request $request)
    {

        $statedata = $request->statename; 

      $statename = is_array($statedata) ? implode(',', $statedata) : '';

        $updaterefe = DB::table('agent_commission_info')->where('id', $request->businessidupdate)
    ->update([
        'statename' => $statename,
        'commission_note' => $request->commission_note
    ]);
        return redirect()->back()->with('success', 'Record updated successfully.');
    }
public function empgetcompanyselectsate(Request $request)
{
      $getallstate =DB::table('business_state')->where('insurancecompanyid',$request->company_id)->get();
      $alldata='';
      foreach ($getallstate as $key => $value) {
        $alldata.='<option value='.$value->statecode.'>'.$value->statecode.'</option>';
      }
      return response()->json($alldata); 
}

public function empeditAgreement(Request $request)
{

    $returnValue = DB::table('Agent_agreement')->where('id',$request->id)->get()->toArray()[0];
    return response()->json([
            'returnValue'     =>$returnValue
           ]);  
}

public function getcountycodes(Request $request)
    {
        $county = $request->input('county'); // Get the selected county
        $countyCode = TaxState::where('county', $county)->value('countycode'); // Fetch the county code
    
        return response()->json(['countycode' => $countyCode]);
    }
    public function getcountycode(Request $request)
    {
        $county = $request->input('county'); // Get the selected county
        $countyCode = TaxState::where('county', $county)->value('countycode'); // Fetch the county code
    
        return response()->json(['countycode' => $countyCode]);
    }



    function empupdateadminformationsinfo(Request $request, $agent)
    {
        // Fetch the shareholder details by ID using Eloquent
        $admin_shareholder = agent_admin::find($agent); // Replace with your model
    
        if (!$admin_shareholder) {
            return redirect()->back()->with('error', 'Agent not found.');
        }
    
        // Update the shareholder details based on the form data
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

        $userid = DB::table('users')->pluck('id')->first();
        $corporation = $request->corporation; 

    DB::table('users')
        ->where('id', $userid)
        ->update(['corporation' => $corporation]);
    
        return redirect('employee/emplAgentedit/' . $agent . '?tab=12')
            ->with('success', 'Admin Shareholder information updated successfully.');
    }

    public function empdeleteCertificate(Request $request, $agent){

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
        'redirect_url' => url('employee/emplAgentedit/' . $agent . '/?tab=12')
    ]);
    
    }

    function empshareinformation(request $request,$agent)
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
            return redirect('employee/empagent/'.$agent.'/edit?tab=12')->with('success', ' Shareholder information added successfully.');
    }
    
    function updateempshareinformation(Request $request, $agent)
    {

        
    
        // Fetch the shareholder details by ID
        $admin_shareholder = admin_shareholder::findOrFail($request->input('shareholder_id'));
     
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
        

            return redirect('employee/empagent/'.$agent.'/edit?tab=12')->with('success', ' Shareholder information updated successfully.');
    }


    public function deleteempshareinformation(Request $request, $agent)
    {
        $admin_shareholderId = $request->input('shareholder_id');
    
        // Delete the shareholder record
        $deleted = DB::table('admin_shareholder')->where('id', $admin_shareholderId)->delete();
    
        if ($deleted) {
            return response()->json([
                'success' => true,
                'redirect_url' => url('employee/empagent/'.$agent.'/edit?tab=12'),
                'message' => 'Conversation sheet deleted successfully.'
            ]);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    function getempshareinformation($id)
    {
        
        $admin_shareholder = admin_shareholder::findOrFail($id);
       
        return response()->json($admin_shareholder);
    }

   

    public function addempagentInsCommissionInfo(Request $request)
{
    $requestData = $request->all();

    $agentId = $requestData['id'];
    $commissionCompany = $requestData['commission_insurance_company'];
    $commissionNote = $requestData['commission_note'];
    //$billingType = $requestData['commission_type_of_billing'];
    //$commissionRate = $requestData['ins_commission_rate'];
    $states = $requestData['commission_state']; // this is an array
    $agreementLicense = $requestData['agreement_license'];
    $agreementState = $requestData['agreement_state'];

    // Get all matching agreement license records
    $licenseRecords = DB::table('Insurancelicense')
        ->where('id', $agreementLicense)
        ->where('state', $agreementState)
        ->get();

    // Loop and insert for each license record (in case of multiple)
    foreach ($licenseRecords as $license) {
        DB::table('agent_commission_info')->insert([
            'agen_id' => $agentId,
            'commission_insurance_company' => $commissionCompany,
            //'commission_type_of_billing' => $billingType,
            //'commission_rate' => $commissionRate,
            'commission_note' => $commissionNote,
            'statename' => implode(',', (array) $states),
            'agreement_license' => $license->id,
            'agreement_state' => $license->state,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return response()->json([
        'message' => 'Commission records added successfully',
    ]);
}


    public function editempAgeCommissionInfo(Request $request)
    {
        $returnValue = DB::table('agent_commission_info')->where('id',$request->id)->get();
        return response()->json($returnValue);  
    }

    public function editempCommissionInfoagen(Request $request)
    {
        
        $statedata =$request->statename;
        $statename = is_array($statedata) ? implode(',', $statedata) : '';
        $agent = $request->agentid;
        
        $updaterefe=DB::table('agent_commission_info')->where('id',  $request->businessidupdate)
        ->update([
             'statename' =>  $statename,
            'commission_note'=> $request->commission_note,
            'agreement_license'=> $request->agreement_license,
            'agreement_state'=> $request->agreement_state,
            
        ]);
        return redirect('https://domyinsurance.com/live/employee/emplAgentedit/' . $agent . '?tab=11')->with('success', 'Record updated successfully.');
    }

    public function ageempupdateInsCommission(Request $request, $id)
    {
            $agent = $request->agentid;
            DB::table('agent_commission_info')->where('id',$id)->delete();
            // Return success response
            return redirect('employee/emplAgentedit/' . $agent . '?tab=11')->with('success', 'Record updated successfully.');
        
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


public function agentdeleteproduct($id)
{
    DB::table('agent_licence_pro')->where('id', $id)->delete();
    return back()->with('error', 'Your Record Deleted Successfully');
}
   
public function getAgreementStates(Request $request)
{
   $licenseId = $request->input('licenseId');
    $agentId = $request->input('agentId');

    $license = DB::table('Insurancelicense')
        ->where('id', $licenseId)
        ->where('agent_id', $agentId)
        ->first();

    if (!$license) {
        return response()->json([
            'states' => [],
            'companies' => [],
        ]);
    }

    if (in_array($license->profession, ['Life', 'Health'])) {
        $type = 'Life-Health';
    } elseif ($license->profession == 'Property-Casualty') {
        $type = 'Property-Casualty';
    }elseif ($license->profession == 'Bond') {
        $type = 'Bond';
    }
     else {
        $type = $license->profession;
    }

    $companies = DB::table('insurancecompany')
        ->where('type_of_insurance_company', $type)
        ->where('state', $license->state)
        ->orderBy('company_name', 'ASC')
        ->get();
   
    $states = [$license->state => $license->state];

    return response()->json([
        'states' => $states,
        'companies' => $companies,
    ]);
}

public function getAgreementproduct(Request $request)
{
    $existingProfessions = DB::table('Insurancelicense')
        ->where('agent_id', $request->agentid)
        ->where('state', $request->licenseId) // e.g., 'GA'
        ->pluck('profession') // Get only the profession values
        ->toArray(); // Convert to array for PHP logic

    return response()->json($existingProfessions);
}
public function getempAgreementStates(Request $request)
{
    $existingProfessions = DB::table('Insurancelicense')
        ->where('agent_id', $request->agentid)
        ->where('state', $request->licenseId) // e.g., 'GA'
        ->pluck('profession') // Get only the profession values
        ->toArray(); // Convert to array for PHP logic

    return response()->json($existingProfessions);
}
public function getAgreementName(Request $request)
{
    $names = DB::table('forms')
        ->where('aggtypes', $request->type)
        ->whereNotNull('formno')
        ->get(['id', 'formno']);

    return response()->json(['name' => $names]);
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
public function getaggdata(Request $request)
{
    if (!file_exists('public/givetoclient')) {

        mkdir('public/givetoclient', 0755, true);
    }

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

    if (!$agent || !$form) {
        return response()->json(['error' => 'Agent or Form not found.'], 404);
    }

    $email = $agent->email;
    $subject = $form->formno;
    $subject1 = $request->typeagreement;
    $str = $form->description;

    require base_path('storage/app/public/libs/fdpf/fpdf.php');
    $pdf = new \FPDF();

    $logo = s3_public_url('admincss/img/logo.png');

    if ($form->formno == 'DMI-1052 (Acord 25)') {
        $pdf->AddPage();
        
        try {
            $pdf->Image($logo, 80, 10, 50);
        } catch (\Exception $e) {
        }
        
        $pdf->Ln(40);

        // Title
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 8, 'CERTIFICATE OF LIABILITY INSURANCE New', 0, 1, 'C');
        $pdf->Ln(10);

        // Table Rows
        $fields = [
            'Company Name' => '', 'Dba Name' => '', 'Telephone' => '', 'Telephone Type' => '',
            'Address' => '', 'Country' => '', 'City' => '', 'State' => '', 'Zip' => '',
            'Business Email' => '', 'Contact Mobile' => '', 'Effective Date' => '',
            'Obligee State' => '', 'INSURER A' => '', 'INSURER B' => '', 'INSURER C' => '',
            'INSURER D' => '', 'INSURER E' => '', 'INSURER F' => '', 'CERTIFICATE Number' => '',
            'REVISION Number' => '', 'COMMERCIAL GENERAL LIABILITY' => '', 'GENL AGGREGATE LIMIT' => '',
            'AUTOMOBILE LIABILITY' => '', 'AUTHORIZED REPRESENTATIVE' => '', 'EACH OCCURRENCE' => '',
            'INSRLTR' => '', 'DAMAGE TO RENTED' => '', 'PERSONAL & ADV INJURY' => '',
            'GENERAL AGGREGATE' => '', 'PRODUCTS - COMP/OP AGG' => '', 'COMBINED SINGLE' => '',
            'BODILY INJURY' => '', 'PROPERTY DAMAGE' => '', 'WORKERS COMPENSATION' => '',
            'ANYPROPRIET' => '', 'E.L. DISEASE' => '', 'E.L. DISEASE - POLICY LIMIT' => '',
            'DESCRIPTION OF OPERATIONS' => '', 'ERTIFICATE HOLDER' => '', 'AUTHORIZED REPRESENTATIVE' => '',
            'MED EXP (Any one person)' => '', 'BODILY INJURY (Per accident)' => '', 'E.L. EACH ACCIDENT' => '',
        ];

        foreach ($fields as $key => $value) {
            $pdf->Cell(80, 10, $key, 1, 0, 'L');
            $pdf->Cell(100, 10, $value, 1, 1, 'L');
        }

    } else if ($form->formno == 'Accord 125 new') {
        $pdf->AddPage();
        
        try {
            $pdf->Image($logo, 80, 10, 50);
        } catch (\Exception $e) {
            // Ignore if logo fails
        }
        
        $pdf->Ln(40);

        // Title
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 8, 'COMMERCIAL INSURANCE APPLICATION new', 0, 1, 'C');
        $pdf->Ln(10);

        $fields = [
            'Company' => '', 'Company Name' => '', 'Dba Name' => '', 'Telephone' => '',
            'Telephone Type' => '', 'Address' => '', 'Country' => '', 'City' => '',
            'State' => '', 'Zip' => '', 'Business Email' => '', 'Contact Mobile' => '',
            'Effective Date' => '', 'Obligee State' => '', 'Agency Customer ID' => '',
            'Agency' => '', 'Phone (A/C, No. Ext)' => '', 'Policy Number' => '',
            'Today' => '', 'Payment Plan' => '', 'linesofbusiness' => '', 'billingplan' => '',
            'paymentplan' => '', 'natureofbusiness' => '', 'interest' => '', 'citulimit' => '',
            'fulltimeempl' => '', 'parttimrempl' => '', 'annualrevenue' => '', 'occupiedarea' => '',
            'opentopublica' => '', 'totalbuidinga' => '', 'anyarealeasedtoother' => '',
            'additionalinterest' => '', 'losehistory' => '', 'parentcompany' => '',
            'prelationdescription' => '', 'powne' => '', 'BOWNED' => '', 'AMOUNT' => '',
            'FORMALSAFETY' => '', 'ANYEXPOSURETOFLAMMABLES' => '', 'LINEOFBUSINESS' => '',
            'POLICYNUMBER' => '', 'POLICYORCOVERAGE' => '', 'anypastlosses' => '',
            'propertyinsurance' => '', 'OCCURDATE' => '', 'EXPLANATION' => '',
            'RESOLUTION' => '', 'RESOLVEDATE' => '', 'OCCURDATEF' => '', 'EXPLANATIONF' => '',
            'RESOLUTIONF' => '', 'RESOLVEDATEF' => '', 'OCCURDATEJ' => '', 'EXPLANATIONJ' => '',
            'RESOLUTIONJ' => '', 'RESOLVEDATEJ' => '', 'hasbusiness' => '',
            'anyforeignopersttons' => '', 'doesapplicant' => '', 'doesapplicantol' => '',
            'doesapplicantoo' => '', 'occurancedateone' => '', 'occurancedatetwo' => '',
            'occurancedatethree' => '', 'lineone' => '', 'linetwo' => '', 'linethree' => '',
            'occurateclaimone' => '', 'occurateclaimtwo' => '', 'occurateclaimthree' => '',
            'dateofone' => '', 'dateoftwo' => '', 'dateofthree' => '', 'amountpaidone' => '',
            'amountpaidtwo' => '', 'amountpaidthree' => '', 'amountresone' => '',
            'amountrestwo' => '', 'amountresthree' => '', 'subrogone' => '', 'subrogtwo' => '',
            'subrogthree' => '', 'claimopenone' => '', 'claimopentwo' => '', 'claimopenthree' => '',
        ];

        foreach ($fields as $key => $value) {
            $pdf->Cell(80, 10, $key, 1, 0, 'L');
            $pdf->Cell(100, 10, $value, 1, 1, 'L');
        }
    } else {
        return response()->json(['error' => 'Unsupported form type.'], 400);
    }

    $pdfFilename = time() . '_form.pdf';
    $pdfBinaryContent = $pdf->Output('S'); 
    
    s3_upload($pdfBinaryContent, 'internal/adminupload', 's3', $pdfFilename);

    $tempPdfPath = sys_get_temp_dir() . '/' . $pdfFilename;
    file_put_contents($tempPdfPath, $pdfBinaryContent);

    // Send email with attachment
    Mail::raw("Please find the attached agreement PDF.", function($message) use ($email, $subject, $subject1, $tempPdfPath, $pdfFilename) {
        $message->to($email)
                ->from('vijay@domyinsurance.com', 'DoMyInsurance')
                ->subject($subject1 . ' - ' . $subject)
                ->attach($tempPdfPath, [
                    'as' => $pdfFilename,
                    'mime' => 'application/pdf',
                ]);
    });

    @unlink($tempPdfPath);

    return response()->json(['message' => 'Email with PDF attachment sent successfully.']);
}

public function empaddeandoins(Request $request) 
    {


        $returnValue = DB::table('e_and_o_ins')
                ->insert([
          
            
            'company_name' => $request->company_name,
            'coverage_amount' => $request->coverage_amount,
            'policy_start_date' => $request->policy_start_date,
            'policy_end_date' => $request->policy_end_date,
            'agent_id' => $request->agent_id,
            'updated_at'=> date('y-m-d H:i:s'),
            'created_at'=> date('y-m-d H:i:s'),
            
        ]);

      
        
        
        // $redirect_link = 'employee/emplAgentedit/'.$request->agent_id;
       $redirect_link = 'employee/emplAgentedit/' . $request->agent_id . '?tab=18';
            return redirect($redirect_link)->with('success', 'Agent Added Successfully');
    }
     public function editeandoinsget(Request $request) 
    {
            $eandoins = DB::table('e_and_o_ins')->where('id',$request ->id)->first();

            return response()->json($eandoins);
       
    }

    public function empupdateeandoins(Request $request) 
    {

        $returnValue = DB::table('e_and_o_ins')->where('id',$request->id)
                ->update([
            'company_name' => $request->company_name,
            'coverage_amount' => $request->coverage_amount,
            'policy_start_date' => $request->policy_start_date,
            'policy_end_date' => $request->policy_end_date,
            'agent_id' => $request->agent_id,
            'updated_at'=> date('y-m-d H:i:s'),
        ]);
   

       

        // $redirect_link = 'employee/agent/'.$request->agent_id.'/edit?tab=18';
        $redirect_link = 'employee/emplAgentedit/' . $request->agent_id . '?tab=18';
            return redirect($redirect_link)->with('success', 'Agent Update Successfully');
    }
     public function empeandoinsdelete(Request $request,$id) 
    {
    
        
        DB::table('e_and_o_ins')->where('id',$id)->delete();

    //   return redirect()->back()->with('success', 'Record Delete Successfully');
    $redirect_link = 'employee/emplAgentedit/' . $request->agent_id . '?tab=18';
            return redirect($redirect_link)->with('success', 'Agent delete Successfully');

    }
public function addagentliceadd(Request $request) 
{

    $lastagent = DB::table('agents')->select('agent_id')->where('usertype','Agent')->orderby('id','DESC')->first();
    $subagent = DB::table('Agencyagent')->select('agency_id','agent_id')->where('agency_id',$request->agencyisredirect)->orderby('id','DESC')->first();

    $subagentid = DB::table('agents')->select('agent_id')->where('company_name',$request->agencycompayname)->orderby('id','DESC')->first();

    if(isset($subagent))
    {
        $agentid = $subagent->agent_id;

        if (preg_match('/\((\d+)\)$/', $agentid, $matches)) {
            $number = $matches[1]; // "02"
            $newNumber = str_pad(((int)$number + 1), strlen($number), '0', STR_PAD_LEFT); // "03"
            $agent_id = preg_replace('/\(\d+\)$/', "($newNumber)", $agentid); // Replace (02) with (03)
        }

    }else{
        $number = "01";
        $agent_id =  $subagentid->agent_id.'-'.'AG'.'-'.'('.$number.')';
    }

    $next_agent_suggestion = str_pad($agent_id, 4, '0', STR_PAD_LEFT);

    $returnValue = DB::table('Agencyagent')
            ->insert([
        'usertype'=> $request->types,
        'fname' => $request->fname,
        'mname' => $request->mname,
        'lname' => $request->lname,
        'address1' => $request->address1,
        'address2' => $request->basic_address2,
        'country' => $request->basic_country,
        'city' => $request->basic_city,
        'state' => $request->state,
        'zip' => $request->zip,
        'email' => $request->email,
        'telephone1' => $request->telephone1,
        'telephone_type1' => $request->telephone_type1,
        'ext1' => $request->ext1,
        'telephone2' => $request->telephone2,
        'telephone_type2' => $request->telephone_type2,
        'ext2' => $request->ext2,
        'fax' => $request->fax,
        'agent_id'=>$agent_id,
        'agency_id'=> $request->agencyisredirect,
    ]);

    $lastInsertedID =DB::getPdo()->lastInsertId();
    
    foreach ($request->agent as $key => $value) {
            $agentfile = null; 

           if (isset($value['agentfile']) && $value['agentfile'] != '') {

                $filename = $value['agentfile']->getClientOriginalName();

                $agentfile = time() . '_' . $filename;

                s3_upload(
                    $pdf->Output('S'),
                    'internal/adminupload',
                    's3',
                    $agentfile
                );
            }
            $retur = DB::table('AgencyInsurancelicense')
                        ->insert([
                    'state' => $value['agentstate'],
                    'profession' => $value['position'],
                    'agentfile' => $agentfile,
                    'typeoflicense' => 'Agent',
                    'license' => $value['licensenumber'],
                    'duedate' => $value['explicensedate'],
                    'effectivedate' => $value['efflicensedate'],
                    'agent_id' =>$lastInsertedID,
                ]); 
        }
        
    $redirect_link = 'employee/emplAgentedit/'.$request->agencyisredirect.'?tab=9';
        return redirect($redirect_link)->with('success', 'Agent Added Successfully');
}
public function editagentliceedit(Request $request) 
{

    $returnValue = DB::table('Agencyagent')->where('id',$request->editid)
            ->update([
        'usertype'=> $request->types,
        'fname' => $request->fname,
        'mname' => $request->mname,
        'lname' => $request->lname,
        'address1' => $request->address1,
        'address2' => $request->basic_address2,
        'country' => $request->basic_country,
        'city' => $request->basic_city,
        'state' => $request->state,
        'zip' => $request->zip,
        'email' => $request->email,
        'telephone1' => $request->telephone1,
        'telephone_type1' => $request->telephone_type1,
        'ext1' => $request->ext1,
        'telephone2' => $request->telephone2,
        'telephone_type2' => $request->telephone_type2,
        'ext2' => $request->ext2,
        'fax' => $request->fax,
    ]);

    DB::table('AgencyInsurancelicense')->where('agent_id',$request->editid)->delete();

    foreach ($request->agent as $key => $value) {
        $agentfile = null; 

        if (isset($value['agentfile']) && $value['agentfile'] != '') {
            $filename = $value['agentfile']->getClientOriginalName();
            $agentfile = time() . '_' . $filename;  
            s3_upload(
                $pdf->Output('S'),
                'internal/adminupload',
                's3',
                $agentfile
            );
            
        }
        $retur = DB::table('AgencyInsurancelicense')
                    ->insert([
                'state' => $value['agentstate'],
                'profession' => $value['position'],
                'agentfile' => $agentfile,
                'typeoflicense' => 'Agent',
                'license' => $value['licensenumber'],
                'duedate' => $value['explicensedate'],
                'effectivedate' => $value['efflicensedate'],
                'agent_id' =>$request->editid,
            ]); 
    }

    $redirect_link = 'employee/emplAgentedit/'.$request->agencyisredirect.'?tab=9';
        return redirect($redirect_link)->with('success', 'Agent Update Successfully');
}
public function agenteeuserdelete(Request $request, $id)
{
   
        DB::table('Agencyagent')->where('id',$id)->delete();
        DB::table('AgencyInsurancelicense')->where('agent_id',$id)->delete();
        // Return success response
        $redirect_link = 'employee/emplAgentedit/'.$request->agent_id.'?tab=9';
        return redirect($redirect_link)->with('success', 'Agent delete Successfully');
    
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

    return redirect('employee/emplAgentedit/'.$id.'/edit?tab=14')->with('success','Successfully Update Agent!');
}
}
