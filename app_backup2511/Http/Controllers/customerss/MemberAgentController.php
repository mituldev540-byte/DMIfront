<?php
namespace App\Http\Controllers\customerss;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\agent_admin;
use DB;
use App\admin\Adminupload;
use App\admin\admin_shareholder;
use App\admin\agent_shareholder;
use App\admin\agent_registration;
use App\admin\taxstate;
use App\admin\taxfederal;
use App\admin\taxfederalstate;
use View;
use Validator;
use Redirect;
use Auth;
use Mail;


use URL;


use Illuminate\Support\Facades\Session;
class MemberAgentController extends Controller
{

    
    
    public function __construct()
    {
      $this->middleware('auth:customer');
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
        $agentinactiveAgent = agent_admin::where('usertype', 'Agent')->get();
        $agentinactiveAgency = agent_admin::where('usertype','Agency')->get();
        $agentinactiveall = agent_admin::get();
    
        // $agent = agent_registration::ALL();
        $admin2 = agent_shareholder::All();
        $taxstate = taxstate::All();
        return view('/customers/agent/agent',compact('agent','agentinactive','agentinactiveall','agentinactiveAgent','agentinactiveAgency'));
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
        return view('/customers/agent/create',compact('next_agent_suggestion','next_agency_suggestion'));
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
                 $number=$agent_id_digit_array[2];
                $agent_id = "DMI-AG-".str_pad($number + 1, 4, 0, STR_PAD_LEFT);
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

        $agent= new agent_admin;       
        $agent->agent_id = $next_agent_suggestion;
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
        $agent->adminstatus = 0;
        $password =  $this->generateStrongPassword();
        $password1 =  bcrypt($password);
        $agent->password = $password1;
        $agent->newpassword = $password;
        $agent->first_time_login = 1;
        
        /*$cc='siddharth.sheth@meghtechnologies.com';
        
        $data = array('email' => $request->email, 'firstName' => $request->fname, 'from' =>'leena@meghtechnologies.com', 'password' =>$password,'type'=>/*);       
        Mail::send( 'customers/email/agent_register', $data, function( $message ) use ($data)
        {
            $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance Agent Registration', $data['password'], $data['type'] )->subject( 'Do My Insurance Agent Username and Password.' );
        }); */
      
        $agent->save();
        return redirect('customers/memberagent')->with('success','Successfully Added Agent / Agency');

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
        $agent = agent_admin::where('id',$id)->first(); 
        $total = admin_shareholder::where('agent_id', $id)->sum('agent_per');
        $type= $agent->typeofcorp;
        $admin2 = admin_shareholder::All();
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
      $notes = DB::table('notes_sheet')->where('notetype_user','Agent/Agency')->orderBy('created_at','desc')->get(); 
      $agent_shareholder = agent_shareholder::orderBy('id', 'ASC')->where('agent_id',$id)->get();

      $insuranceLicens = DB::table('Insurancelicense')->where('agent_id',$id)->get();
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
      
      
      // Use whereIn to check for multiple profession values
      $InsuranceCompanies = DB::table('insurancecompany')
          
          ->whereIn('type_of_insurance_company', $professions) // Match profession with type_of_insurance_company
          ->orderBy('company_name', 'ASC')
          ->get();
          
          $agentCommissionInfo = DB::table('agent_commission_info')
            ->where('agen_id', $agent->id)
            ->pluck('commission_insurance_company')
            ->toArray();

      $insCommissionData = DB::table('agent_commission_info')->where('agen_id',$id)->get();
        return view('/customers/agent/edit',compact(['agent','InsuranceCompanies','agentCommissionInfo','insCommissionData','taxstate','upload','admin2','total','taxfederal','taxfederal1','conversations','notes','taskall','empfsc','relatedNames','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','agentContactData','agent_shareholder']));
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
        $requestData = $request->all();
       
       $insert2 = DB::table('agent_contact_info')->insert([
                        'agent_id'         => $requestData['id'],
                        'nametype'         => $requestData['typename'],
                        'fname'            => $requestData['fname'],
                        'mname'            => $requestData['mname'],
                        'lname'            => $requestData['lname'],
                        'address1'         => $requestData['address1'],
                        'address2'         => $requestData['address2'],
                        'country'          => $requestData['country'],
                        'city'             => $requestData['city'],
                        'state'            => $requestData['state'],
                        'zip'              => $requestData['zip'],
                        'telephone1'       => $requestData['telephone1'],
                        'telephone1_type'  => $requestData['telephone_type1'],
                        'ext1'             => $requestData['ext1'],
                        'telephone2'       => $requestData['telephone2'],
                        'telephone2_type'  => $requestData['telephone_type2'],
                        'ext2'             => $requestData['ext2'],
                        'fax'              => $requestData['fax'],
                        'email'            => $requestData['email'],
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
            $agent->physical_county_no= $request->physical_county_no;  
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
            
            $agent->status= $request->statuss;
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
        /* else if($tabtoredirect == '10')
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
            if(isset($request->sos_certi_one) && $request->sos_certi_one!=''){
                $filename = $request->sos_certi_one->getClientOriginalName();
                $sos_certi_one = time().$filename;  
                $request->sos_certi_one->move('sos_certificates', $sos_certi_one);
                $agent->sos_certi_one = $sos_certi_one;
            }
            if(isset($request->sos_certi_two) && $request->sos_certi_two!=''){
                $filename = $request->sos_certi_two->getClientOriginalName();
                $sos_certi_two = time().$filename;  
                $request->sos_certi_two->move('sos_certificates', $sos_certi_two);
                $agent->sos_certi_two = $sos_certi_two;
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
        } */
        else if($tabtoredirect == '5')
        {
            // Update Taxaion Info
        }
        else if($tabtoredirect == '4')
        {
            $agent->adminstatus= $request->adminstatus;
        }
        else
        {

            if ($request->hasFile('type_of_agreement')) {
                // Get the uploaded file
                $file = $request->file('type_of_agreement');
                $s3Path = s3_upload($file, 'public_main/uploadlicense');
                $filename = basename($s3Path);
                $agent->type_of_agreement = $filename;

            
                // Save the file URL to the agent
               
            }
            

            $agent->business_license_jurisdiction = $request->business_license_jurisdiction;
            $agent->business_license = $request->business_license;
            $agent->business_license1 = $request->business_license1;
            $agent->business_license2 = $request->business_license2;
            $agent->business_license3 = $request->business_license3;
            $agent->due_date2 = $request->due_date2;
            // Update License Info
        }        
        
        $agent->update();
        return redirect('customers/memberagent/'.$id.'/edit?tab='.$tabtoredirect)->with('success','Successfully Update Agent!');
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
        return redirect('customers/memberagent')->with('success','Successfully Deleted Agent');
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
            $certi_path = url("sos_certificates/{$certi_name}");
            if(file_exists($certi_path)){
                unlink($certi_path);
            }
            if($type == 'sos_certi_one')
            {
                DB::table('agents')->where('id',$agent_id)->update(['sos_certi_one'=>'']);
            }
            if($type == 'sos_certi_two')
            {
                DB::table('agents')->where('id',$agent_id)->update(['sos_certi_two'=>'']);
            }
            
        }
        return response()->json('success');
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

    public function memberagentdeletecoversationsheets(Request $request ,$id)
    {
        $agentbrokerid = $request->agentbrokerid;
        DB::table('conversation_sheet')->where('id',$id)->delete();
        
        return redirect('customers/memberagent/'.$agentbrokerid.'/edit?tab=8&active=1')->with('error','Conversation sheet deleted Successfully');
    }

    public function memberagentdeletenotesheets(Request $request, $id)
    {
        $noteagentbrokerid = $request->noteagentbrokerid;
        DB::table('notes_sheet')->where('id',$id)->delete();
        return redirect('customers/memberagent/'.$noteagentbrokerid.'/edit?tab=8&active=2')->with('error','Your Record Deleted Successfully');
    }


    function updatememberformationsinfo(Request $request, $agent)
    {
        // Fetch the shareholder details by ID using Eloquent
        $admin_shareholder = agent_admin::find($agent); // Replace with your model
    
        if (!$admin_shareholder) {
            return redirect()->back()->with('error', 'Agent not found.');
        }
    
        // Update the shareholder details based on the form data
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
    
        /*
        $admin_shareholder->agent_lname1 = $request->input('agent_lname1');
        $admin_shareholder->agent_position = $request->input('agent_position');
        $admin_shareholder->agent_per = $request->input('agent_per');
        $admin_shareholder->effective_date = $request->input('effective_date');
        $admin_shareholder->agent_orignalissue = $request->input('agent_orignalissue');
        $admin_shareholder->agentstatus = $request->input('agentstatus');
        */
    
        $admin_shareholder->save();
    
        return redirect('customers/memberagent/' . $agent . '/edit?tab=11')
            ->with('success', 'Admin Shareholder information updated successfully.');
    }

    public function deletememberCertificate(Request $request, $agent){

        $sos_certi = $request->input('certificate');
    
        // echo Auth::user()->sos_certi_one;die;
    
        if($sos_certi == 'sos_certi_one'){
    
            $certi_name = Auth::user()->sos_certi_one;
    
            if($certi_name != null){
    
                $certi_path = public_path("adminupload/{$certi_name}");
    
                if(file_exists($certi_path)){
                    unlink($certi_path);
                }
                DB::table('users')->where('id',Auth::user()->id)->update(['sos_certi_one'=>'']);
            }
        }
        if($sos_certi == 'sos_certi_two'){
            $certi_name = Auth::user()->sos_certi_two;
            if($certi_name != null){
                $certi_path = public_path("adminupload/{$certi_name}");
                if(file_exists($certi_path)){
                    unlink($certi_path);
                }
                DB::table('users')->where('id',Auth::user()->id)->update(['sos_certi_two'=>'']);
            }
        }
        return redirect('customers/memberagent/'.$agent.'?tab=11')->with('message', 'Certificate deleted successfully.');
    
    }


    function membershareinformations(request $request,$agent)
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
            return redirect('customers/memberagent/'.$agent.'/edit?tab=11')->with('success', ' Shareholder information added successfully.');
    }

    function getmembershareinformation($id)
    {
        $admin_shareholder = admin_shareholder::findOrFail($id);
        return response()->json($admin_shareholder);
    }


    function updatemembershareinformations(Request $request, $agent)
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
        

            return redirect('customers/memberagent/'.$agent.'/edit?tab=11')->with('success', ' Shareholder information updated successfully.');
    }

    public function deletemembershareinformations(Request $request, $agent)
    {
        $admin_shareholderId = $request->input('shareholder_id');
    
        // Delete the shareholder record
        $deleted = DB::table('admin_shareholder')->where('id', $admin_shareholderId)->delete();
    
        if ($deleted) {
            return response()->json([
                'success' => true,
                'redirect_url' => url('customers/memberagent/'.$agent.'/edit?tab=11'),
                'message' => 'Conversation sheet deleted successfully.'
            ]);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function membergetcompanyselectsate(Request $request)
{
      $getallstate =DB::table('business_state')->where('insurancecompanyid',$request->company_id)->get();
      $alldata='';
      foreach ($getallstate as $key => $value) {
        $alldata.='<option value='.$value->statecode.'>'.$value->statecode.'</option>';
      }
      return response()->json($alldata); 
}

public function addmemberagentInsCommissionInfo(Request $request)
    {
        $requestData = $request->all();
        
        $statedata = $requestData['commission_state'];
            $statename = implode(',', $statedata);

        $insert2 = DB::table('agent_commission_info')->insert([
                    'agen_id'                      => $requestData['id'],
                    'commission_insurance_company' => $requestData['commission_insurance_company'],
                    'commission_note'              => $requestData['commission_note'],
                    'statename'                    => $statename,
                ]);        

        $data = [];
         $data['message'] = 'Represent added Successfully';
         $data['data'] = $insert2;
        return response()->json($data); 

    }


    public function membereditAgeCommissionInfo(Request $request)
    {
        $returnValue = DB::table('agent_commission_info')->where('id',$request->id)->get();
        return response()->json($returnValue);  
    }


    public function editmemberCommissionInfoagen(Request $request)
    {

        $agentid= $request->agentid;
        $statedata =$request->stateoldRepresent;
        $statename = implode(',', $statedata);

        $updaterefe=DB::table('agent_commission_info')->where('id',  $request->businessidupdate)
        ->update([
             'statename' =>  $statename,
            'commission_note'=> $request->commission_note
        ]);
        return redirect('customers/memberagent/'.$agentid.'/edit?tab=12')->with('success', 'Record updated successfully.');
    }

    public function memberupdateInsCommission(Request $request, $id)
    {
            $agentid= $request->agentid;
            DB::table('agent_commission_info')->where('id',$id)->delete();
            // Return success response
            return redirect('customers/memberagent/'.$agentid.'/edit?tab=12')->with('success', 'Record delete successfully.');
        
    }



}
