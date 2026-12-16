<?php
namespace App\Http\Controllers\brokeragent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
// use App\admin\agent_admin;
use App\Models\agent_admin;
// use App\admin\agencyagent_agent;
use App\Models\agencyagent_agent; 
// use App\admin\taxstate;
use App\Models\taxstate;
// use App\admin\Adminupload;
use App\Models\Adminupload;
// use App\admin\taxfederal;
use App\Models\taxfederal;
// use App\admin\taxfederalstate;
use App\Models\taxfederalstate;
use App\Models\agent_shareholder;
use Auth;

use DB;
use Mail;

class AgencyagentController extends Controller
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
       return view('broker-agent/agentempuser/agent');
    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
      return view('broker-agent/agentempuser/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        

        $agencyid=agent_admin::where('id',Auth::user()->id)->first();
        
        if($request->type=='Agent')
        {
            $subagent = DB::table('Agencyagent')->select('agent_id')->where('agency_id',Auth::user()->id)->where('type','Agent')->orderby('id','DESC')->first();
            $subagentid = DB::table('Agencyagent')->select('agent_id')->where('agency_id',Auth::user()->id)->where('type','Agent')->orderby('id','DESC')->first();

           if(isset($subagent))
            {
                $agentid = $subagent->agent_id;
                $agent_id_digit_array = explode('(',$agentid);
                $agent_id_digit_array1=trim($agent_id_digit_array[1], ')');
                $agent_id = $agencyid->agent_id.'-AG-'.'('.str_pad($agent_id_digit_array1 + 1, 2, 0, STR_PAD_LEFT).')';
                
            }else{
                $number = "01";
                 $agent_id =  $agencyid->agent_id.'-AG-'.'('.$number.')';
            }
            $next_agent_suggestion = str_pad($agent_id, 4, '0', STR_PAD_LEFT); 
        }
        if($request->type=='Employee')
        {
            $subagent = DB::table('Agencyagent')->select('agent_id')->where('agency_id',Auth::user()->id)->where('type','Employee')->orderby('id','DESC')->first();
            $subagentid = DB::table('Agencyagent')->select('agent_id')->where('agency_id',Auth::user()->id)->where('type','Employee')->orderby('id','DESC')->first();

           if(isset($subagent))
            {
                $agentid = $subagent->agent_id;
                $agent_id_digit_array = explode('(',$agentid);
                $agent_id_digit_array1=trim($agent_id_digit_array[1], ')');
                $agent_id = $agencyid->agent_id.'-EE-'.'('.str_pad($agent_id_digit_array1 + 1, 2, 0, STR_PAD_LEFT).')';
                
            }else{
                $number = "01";
                 $agent_id =  $agencyid->agent_id.'-EE-'.'('.$number.')';
            }
            $next_agent_suggestion = str_pad($agent_id, 4, '0', STR_PAD_LEFT); 
        }
         if($request->type=='User')
        {
            $subagent = DB::table('Agencyagent')->select('agent_id')->where('agency_id',Auth::user()->id)->where('type','User')->orderby('id','DESC')->first();
            $subagentid = DB::table('Agencyagent')->select('agent_id')->where('agency_id',Auth::user()->id)->where('type','User')->orderby('id','DESC')->first();

           if(isset($subagent))
            {
                $agentid = $subagent->agent_id;
                $agent_id_digit_array = explode('(',$agentid);
                $agent_id_digit_array1=trim($agent_id_digit_array[1], ')');
                $agent_id = $agencyid->agent_id.'-US-'.'('.str_pad($agent_id_digit_array1 + 1, 2, 0, STR_PAD_LEFT).')';
                
            }else{
                $number = "01";
                 $agent_id =  $agencyid->agent_id.'-US-'.'('.$number.')';
            }
            $next_agent_suggestion = str_pad($agent_id, 4, '0', STR_PAD_LEFT); 
        }

         $password =  $this->generateStrongPassword();

        $agent= new agencyagent_agent;       
        $agent->usertype = $request->type;
        $agent->company_name = $request->company_name;
        $agent->agency_name = $request->agency_name;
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
        $agent->typename = $request->typename;
        $agent->fname= $request->fname;
        $agent->mname= $request->mname;
        $agent->lname= $request->lname;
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
        $agent->email= $request->email;
        $agent->status= $request->status;
        $agent->username  = $request->username;
        $agent->newpassword = $password;
        $agent->password  = bcrypt($password);
        $agent->que1  = $request->que1;
        $agent->ans1 = $request->ans1;
        $agent->que2  = $request->que2;
        $agent->ans2 = $request->ans2;
        $agent->que3  = $request->que3;
        $agent->ans3 = $request->ans3;
        $agent->agency_id = Auth::user()->id;
        $agent->agent_id = $next_agent_suggestion;
        
        
//        $agent->term = $request->term;
        $agent->save();
        //return redirect('broker-agent/agentempuser/agent')->with('success','Successfully Added Agent / Agency');

       return redirect('broker-agent/Agencyagent')->with('success','Successfully Added Agent / Employee / User');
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
        $agent = agencyagent_agent::where('id',$id)->first(); 
        $type= $agent->typeofcorp ?? '';
        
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
        return view('broker-agent/agentempuser/edit',compact(['agent','taxstate','upload','taxfederal','taxfederal1','conversations','notes','taskall','empfsc','relatedNames','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','agentContactData','agent_shareholder']));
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
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function agentupdateagency(Request $request, $id)
    {
        $requestData = $request->all();
        $editNoteData['agentemployeuserall'] =$request->agentemployeuserall;
        $editNoteData['addaccess'] = $request->addaccess;
        $editNoteData['editaccess'] = $request->editaccess;
        $editNoteData['updateaccess'] = $request->updateaccess;
        $editNoteData['deleteaccess'] = $request->deleteaccess;
         DB::table('Agencyagent')->where('id',$id)->update($editNoteData);
         $redirect_link = 'broker-agent/agencyagentedit/'.$id.'?selectedtab=User_tab&subtablic=User_tab';
        return redirect($redirect_link)->with('success', 'Agent / Employee / User Rights Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function agentdestroyagency(Request $request,$id)
    {
        $getdata=DB::table('Agencyagent')->where('id',$id)->first();
        DB::table('Agencyagent')->where('id',$id)->delete();
        $redirect_link = 'broker-agent/agentempuser/agent';
        return redirect()->back()->with('success', 'Agent / Employee / User delete Successfully');

    }
    public function showInquiryForm()
    {
        return view('broker-agent/inquiry');
    }

    function getCurlData($url)
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_TIMEOUT, 10);
        curl_setopt($curl, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.2.16) Gecko/20110319 Firefox/3.6.16");
        $curlData = curl_exec($curl);
        curl_close($curl);
        return $curlData;
    }

    public function submitInquiryForm(Request $request)
    {
        $recaptcha=$_POST['g-recaptcha-response'];
        if(!empty($recaptcha)){
            $google_url="https://www.google.com/recaptcha/api/siteverify";
            $secret='6Lc8_EQUAAAAAEoSU-PvSUSKjifrOCtT-HRCpSoe';
            $ip=$_SERVER['REMOTE_ADDR'];
            $url=$google_url."?secret=".$secret."&response=".$recaptcha."&remoteip=".$ip;
            $res=$this->getCurlData($url);
            $res= json_decode($res, true);
            $company_name=$request->company_name;
            $agency_name=$request->agency_name;
            $email=$request->email;
            $telephone=$request->telephone;
            $website=$request->website;
            $inquiry=$request->inquiry;

            // check maximum inquiry reached

            $total_inquiry = DB::table('agent_agency_inquiry')->where('email', $request->email)->count();
            
            if($total_inquiry >= 3)
            {
                return redirect()->back()->with('error','Sorry! Maximum inquiry reached!');
            }
            // End check maximum inquiry reached

            // check banned email extention -- START
            $banned_emails = DB::table('tbl_banned_email')->get();
            $banned_email_ext = array();
            foreach ($banned_emails as $email_ext) {
                $banned_email_ext[] = $email_ext->extention;
            }

            $parts = explode('@', $request->email);
            $domain = $parts[1]; 
            $extension = substr($domain, strrpos($domain, '.') + 1);
            if(in_array($extension, $banned_email_ext)){
                return redirect()->back()->with('error','Sorry! This email is banned.');
            }
            // check banned email extention -- END
            if(!in_array($extension, $banned_email_ext))
            {
                $user = DB::table('banned_emails')->where('email', $request->email)->count();
                //echo $user;die;
                if($user==0)
                {
                    $returnValue = DB::table('agent_agency_inquiry')
                        ->insertGetId([ 
                        'company_name' => $company_name,
                        'agency_name' => $agency_name,
                        'email' => $email,
                        'telephone' =>$telephone,
                        'website' =>$website,
                        'inquiry' =>$inquiry,
                        ]);
                        
                    return redirect()->back()->with('success','Agent / Agency Inquiry Submitted.');
                }
                else
                {  
                    return redirect()->back()->with('error','Sorry! This email is banned.');
                }
            }
        }
        else
        {
            return redirect()->back()->withInput()->with('error','Error! Google Recaptcha verification is required.');
        }
    }

    public function addagentliceaddagency(Request $request) 
        {
             foreach ($request->agent as $key => $value) {
                      $agentfile = null; 

                      if (isset($value['agentfile']) && $value['agentfile'] != '') {
                            $filename = $value['agentfile']->getClientOriginalName();
                            $agentfile = time() . '_' . $filename;  
                            $value['agentfile']->move(public_path('agentfile'), $agentfile); 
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
                            'agent_id' =>$request->agencyisredirect,
                        ]); 
                }

           
                $redirect_link = 'broker-agent/agencyagentedit/'.$request->agencyisredirect.'?selectedtab=Agent_tab&subtablic=Agent_tab';
                return redirect($redirect_link)->with('success', 'Agent license Added Successfully');
        }
        public function updatecoversationsheeteditagent(Request $request)
    {
    
        $requestData = $request->all();

        $editNoteData['state'] = $requestData['state'];
        $editNoteData['profession'] = $requestData['profession'];
        $editNoteData['license'] = $requestData['license'];
        $editNoteData['duedate'] = $requestData['duedate'];
        $editNoteData['effectivedate'] = $requestData['licen_eff_date'];
        if ($request->hasFile('agentfile')) {
        $file = $request->file('agentfile');
        $filename = time() . '_' . $file->getClientOriginalName();
        $s3Path = s3_upload($file, 'public_main/agentfile', 's3', $filename);
        $editNoteData['agentfile'] = basename($s3Path);

        // Optional: delete old file
        // $oldFile = DB::table('AgencyInsurancelicense')->where('id', $requestData['liceince_id'])->value('agentfile');
        // if ($oldFile && file_exists(public_path('agentfile/' . $oldFile))) {
        //     unlink(public_path('agentfile/' . $oldFile));
        // }
        }
         DB::table('AgencyInsurancelicense')->where('id',$requestData['liceince_id'])->update($editNoteData);
        $redirect_link = 'broker-agent/agencyagentedit/'.$requestData['agent_id'].'?selectedtab=Agent_tab&subtablic=Agent_tab';
        return redirect($redirect_link)->with('success', 'Agent license Updated Successfully');

    }

    public function agentremovelice(Request $request,$id) {
    
        $getdata=DB::table('AgencyInsurancelicense')->where('id',$id)->first();
        DB::table('AgencyInsurancelicense')->where('id',$id)->delete();

      $redirect_link = 'broker-agent/agencyagentedit/'.$getdata->agent_id.'?selectedtab=Agent_tab&subtablic=Agent_tab';
      return redirect($redirect_link)->with('success', 'Agent license delete Successfully');

    }

    public function agent_getthecode(Request $request)
    {  
        $seed = str_split('abcdefghijklmnopqrstuvwxyz'
           .'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
                     .'0123456789!@#$%^&*()'); 
        shuffle($seed); 
        $rand = '';
        foreach (array_rand($seed, 8) as $k) $rand .= $seed[$k];
        
        $email=$request->email;

        // check banned email extention -- START
        $banned_emails = DB::table('tbl_banned_email')->get();
        $banned_email_ext = array();
        foreach ($banned_emails as $email_ext) {
            $banned_email_ext[] = $email_ext->extention;
        }

        $parts = explode('@', $request->email);
        $domain = $parts[1]; 
        $extension = substr($domain, strrpos($domain, '.') + 1);
        if(in_array($extension, $banned_email_ext)){
            $response = 'Reload';
            $message = 'Sorry! Your email is banned!'; // Replace this with your desired message
            $request->session()->flash('error', $message);
            return response()->json($response);
        }
        // check banned email extention -- END

        $user = DB::table('banned_emails')->where('email', $request->email)->count();

        if($user==0)
        {
            $total_inquiry = DB::table('agent_agency_inquiry')->where('email', $request->email)->count();
            if($total_inquiry>=3)
            {
                $response = 'Reload';
                $message = 'Sorry! Maximum Inquiry Reached!'; // Replace this with your desired message
                $request->session()->flash('error', $message);
                return response()->json($response);
            }
            else
            {
                $to = $email;
                $data = array('email' => $to, 'firstName' => $request->company_name, 'from' =>'vijay@domyinsurance.com', 'code' =>$rand,'type'=>'vimbot1@gmail.com');       
                Mail::send( 'front-section/email/agent_inquiry', $data, function( $message ) use ($data)
                {
                    $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance Agent Inquiry Get Code', $data['code'], $data['type'] )->subject( 'Do My Insurance Agent Inquiry Code.' );
                });
                return response()->json($rand);
            }
        }
        else
        {
            $response = 'Reload';
            $message = 'Sorry! Your email is banned!'; // Replace this with your desired message
            $request->session()->flash('error', $message);
            return response()->json($response);
        }
        
        
    }
}
