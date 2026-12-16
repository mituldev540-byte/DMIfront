<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\employee_admin;
use App\Models\Holiday;
use App\Models\Position;
use App\Models\Branch;
use App\Models\employee_review;
use App\Models\employee_pay_info;
use App\Models\Rules;
use App\User;
use App\Models\Teams;
use App\Models\Team;
use View;
use Validator;
use Redirect;
use Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
 
use Illuminate\Support\Facades\DB;
 
use Illuminate\Support\Facades\Auth;
use Mail;
use App\Models\EmployeePersonalInfo;
use App\Models\EmployeeContactInfo;
use App\Models\Appointment_worktype;
use Carbon\Carbon;

class AdminEmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    /*public function __construct()
    {
      $this->middleware('auth');
    }*/

    public function index()
    {

        $position = Position::All(); 
        
        $branch = Branch::All(); 
       $emp = employee_admin::where('status', '!=', 5)
    ->where('status', '=', 1)
    ->whereIn('type', ['User', 'Employee'])
    ->get();


        $empin = employee_admin::where('status','!=',5)->where('status','!=',1)->whereIn('type', ['User', 'Employee'])->get();
        $empinall=employee_admin::where('status','!=',5)->whereIn('type', ['User', 'Employee'])->get();
        return view('/Mohan-BA-Admin/employee/employee',compact('emp','position','branch','empin','empinall'));
    }

public function applyindex()
    {
        $position = Position::All(); 
        $branch = Branch::All(); 
        $emp = employee_admin::where('status','=',5)->get();

        return view('/Mohan-BA-Admin/applyemployee/applyemployee',compact('emp','position','branch'));
    }
    public function getemp1(Request $request) {
        
            $user = DB::table('employees')->where('employee_id', Input::get('employee_id'))->count();        
            if($user > 0) {
               return "<span style=\"color:red;font-size:16px;\">Client Id already exists</span>";
            } else {
            return "<span style=\"color:green;font-size:16px;\">Client Id Available</span>";
            }      
    }

   
    public function checkemailAvailability(Request $request) {
        
            $user = DB::table('employees')->where('email', Input::get('email'))->count();
        
            if($user > 0) {
               return "<span style=\"color:red;font-size:16px;\">Email Id already exists</span>";
            } else {
               return "<span style=\"color:green;font-size:16px;\">Email Id Available</span>";
            }
            
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $position = Position::All(); 
        $branch = Branch::All(); 
        $lastemployee_id = DB::table('employees')->select('employee_id')->where('type','Employee')->orderby('id','DESC')->first();
        $employee_id = '0001';
        if($lastemployee_id)
        {
            $emp_id = $lastemployee_id->employee_id;
            $emp_id_digit_array = explode('-',$emp_id);
            $employee_id = $emp_id_digit_array[2] + '0001';
        }
        $next_emp_suggestion = str_pad($employee_id, 4, '0', STR_PAD_LEFT);
        $lastuser_id = DB::table('employees')->select('employee_id')->where('type','User')->orderby('id','DESC')->first();
        $user_id = '0001';
        if($lastuser_id)
        {
            $usr_id = $lastuser_id->employee_id;
            $usr_id_digit_array = explode('-',$usr_id);
            $user_id = $usr_id_digit_array[2] + '0001';
        }
        $next_user_suggestion = str_pad($user_id, 4, '0', STR_PAD_LEFT);
        return view('/Mohan-BA-Admin/employee/create',compact(['position','branch','next_emp_suggestion','next_user_suggestion']));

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
            'fname' => 'required',
            'lname' => 'required',
            'address1' => 'required',
            'city' => 'required',
            'zip' => 'required',
            'state' => 'required',
            'country' => 'required',
            'telephone1' => 'required',  
           // 'telephone_type1' => 'required',  
            'email' => 'required|unique:employees',
//            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
                
        ]); 
        
        //print_r($_REQUEST);die;
         
       if ($request->hasFile('photo')) {

            $file = $request->file('photo');

            // Original filename
            $filename = $file->getClientOriginalName();

            // Upload directly to S3
            $s3Path = s3_upload(
                $file,
                'employeeimage',
                's3',
                $filename
            );

            // If you need the stored path
            $filname = $s3Path;

        } else {

            $filname = '';
        }

   //     $employee= new employee_admin;       
        $employee_id = $request->employee_id;
        $type = $request->type;
        $typename = $request->typename;
        $fname= $request->fname;
        $mname= $request->mname;
        $lname= $request->lname;
        $address1= $request->address1;
        $address2= $request->address2;
        $city= $request->city;
        $state= $request->state;
        $zip= $request->zip;
        $country= $request->country;
        $telephone1= $request->telephone1;
        $telephone2= $request->telephone2;
        $ext1= $request->ext1;
        $ext2= $request->ext2;
        $telephone_type1= $request->telephone_type1;
        $telephone_type2= $request->telephone_type2;
        $email= $request->email;
        $fax= $request->fax;
        $personalemail= $request->personalemail;
        
        
        $first_time_login='1';
       $insert2 = DB::table('employees')->insert([
                    'employee_id'       => $employee_id,
                    'type'              => $type,
                    'fname'             => $fname,
                    'mname'             => $mname,
                    'lname'             => $lname,
                    'address1'          => $address1,
                    'address2'          => $address2,
                    'city'              => $city,
                    'state'             => $state,
                    'zip'               => $zip,
                    'country'           => $country,
                    'telephone1'        => $telephone1,
                    'telephone2'        => $telephone2,
                    'ext1'               => $ext1,
                    'ext2'               => $ext2,
                    'telephone_type1'   => $telephone_type1,
                    'telephone_type2'   => $telephone_type2,
                    'email'             => $email,
                    'fax'               => $fax,
                    'photo'             => $filname,
                    'updated_at'        => now(),
                    'created_at'        => now(),
                    'nametype'          => $typename,
                    'first_time_login'  => $first_time_login,
                    'personalemail'     => $personalemail,
                ]);   
        return redirect('Ganesh-Admin/employee')->with('success','Employee added successfully');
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

    public function addtax_witholding(Request $request,$id)
    {
        $emp_id = $request->emp_id;
        $fed_id = $request->fed_id;
        $fillingstatus = $request->fillingstatus;
        $fed_claim = $request->fed_claim;
        $fed_wh = $request->fed_wh;
        $st_claim = $request->st_claim;
        $st_wh = $request->st_wh;
        $local_claim = $request->local_claim;
        $local_claims = $request->local_claims;

        if(isset($request->tax_file) && $request->tax_file != ''){
        $tax_file = time() . '.' . $request->tax_file->extension();  
        
        s3_upload($request->tax_file, 'internal/employee_taxwithhold', 's3', $tax_file);            
    }
    else {
        $tax_file = '';
    }
      $insert2 = DB::table('emp_wh')->insert([
                'emp_id'       => $emp_id,
                'year_wh'      => $fed_id,
                'fillingstatus' => $fillingstatus,
                'fed_claim'    => $fed_claim,
                'fed_wh'       => $fed_wh,
                'st_claim'     => $st_claim,
                'st_wh'        => $st_wh,
                'local_claims' => $local_claim,
                'local_wh'     => $local_claims,
                'tax_file'     => $tax_file,
                'locked'       => 0,
            ]);
       return redirect()->route('employee.edit', $emp_id)->with('success','Employee Successfully Updated');
   }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id,Request $request)
    {
      $emp = employee_admin::where('id',$id)->first();
    //   print_r($emp);exit; 
    $training = DB::table('training')->get();
    $appoinment_data = DB::table('appointment')->Where('employee',$id)->get();
    $service2 = DB::table('taxtitles')->get();
    $accservice2 = DB::table('taxtitles')->get();
    $service1 = DB::table('typeofser')->whereIn('id', [2, 8])->get();
    $accservice1 = DB::table('typeofser')->whereIn('id', [2, 8])->get();
    $rules = DB::table('rules')->where('type','=','rules')->get();
    $team = Team::orderBy('team', 'asc')->get();
      $position = Position::All(); 
      $branch  = DB::table('branches')->select('city')->groupBy('city')->get();

      $info1 = DB::table('employee_pay_info')->where('employee_id', $id)->first();
      $info = DB::table('employee_pay_info')->where('employee_id', $id)->get(); 
      
      $info3 = DB::table('employee_other_info')->where('employee_id', $id)->get();
      $info2 = DB::table('employee_other_info')->where('employee_id', $id)->first();

      $employes = DB::table('employee_rules')->where('emp_id', $id)->get();
      $employes2 = DB::table('employee_rules')->where('emp_id', $id)->first();

      $review1= DB::table('employee_review')->where('employee_id', $id)->get();
      $employee_review = employee_review::where('employee_id', $id)->get()->toArray();
    //   echo "<pre>"; print_r($employee_review);die;
      $rules = Rules::All();
      $conversations = DB::table('conversation_sheet')->where('type_user','EE-User')->orderBy('id','desc')->get();
    //  echo "<pre>"; print_r($conversations);die;
      $taskall = DB::table('tasks')->orderBy('priority','desc')->get(); 
    //   echo "<pre>"; print_r($taskall);exit;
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
        $notes = DB::table('notes_sheet')->where('notetype_user','EE-User')->orderBy('id','desc')->get();
    //  echo "<pre>"; print_r($notes);die;

        $payInfoData = employee_pay_info::where('employee_id',$id)->get()->toArray();

        $pay_info['pay_method'] = '';
        $pay_info['pay_duration'] = '';
        $pay_info['pay_scale'] = '';
        $pay_info['effective_date'] = '';
        $pay_info['note'] = '';

        if(!empty($payInfoData)){
            $pay_info['pay_method'] = $payInfoData[0]['pay_method'];
            $pay_info['pay_duration'] = $payInfoData[0]['pay_frequency'];
            $pay_info['pay_scale'] = $payInfoData[0]['pay_scale'];
            $pay_info['effective_date'] = ($payInfoData[0]['effective_date'] != '') ? date('m-D-Y',strtotime($payInfoData[0]['effective_date'])) : '';
            $pay_info['note'] = $payInfoData[0]['note'];
        }

        
        $taxWhInfoDataLast = DB::table('emp_wh')->where('emp_id',$id)->orderby('id','DESC')->first();
        $taxWhInfoData = DB::table('emp_wh')->where('emp_id',$id)->get();
        if($taxWhInfoDataLast)
        {
            $taxWhInfoData = DB::table('emp_wh')->where('emp_id',$id)->where('id','!=',$taxWhInfoDataLast->id)->get();
        }
        
        $taxWhInfoALLData = DB::table('emp_wh')->where('emp_id',$id)->get();
        // echo "<pre>";print_r($taxWhInfoDataLast);exit();
        $personalInfoData = EmployeePersonalInfo::where('employee_id',$id)->get()->toArray();
        
        $personal_info['gender'] = '';
        $personal_info['marital_status'] = '';
        $personal_info['dob'] = '';
        $personal_info['languages'] = [];
        $personal_info['proof_1'] = '';
        $personal_info['proof_1_doc'] = '';     
        $personal_info['proof_2'] = '';
        $personal_info['proof_2_doc'] = '';
        $personal_info['resume_doc'] = '';
        $personal_info['type_of_agreement'] = '';
        $personal_info['agreement_doc'] = '';

        if(!empty($personalInfoData)){
            $personal_info['gender'] = $personalInfoData[0]['gender'];
            $personal_info['marital_status'] = $personalInfoData[0]['marital_status'];
            $personal_info['dob'] = ($personalInfoData[0]['dob'] != '') ? date('Y-m-d',strtotime($personalInfoData[0]['dob'])) : '';
            $personal_info['languages'] = explode(',',$personalInfoData[0]['languages']);
            $personal_info['proof_1'] = $personalInfoData[0]['proof_1'];
            $personal_info['proof_1_doc'] = $personalInfoData[0]['proof_1_doc'];     
            $personal_info['proof_2'] = $personalInfoData[0]['proof_2'];
            $personal_info['proof_2_doc'] = $personalInfoData[0]['proof_2_doc'];
            $personal_info['resume_doc'] = $personalInfoData[0]['resume_doc'];
            $personal_info['type_of_agreement'] = $personalInfoData[0]['type_of_agreement'];
            $personal_info['agreement_doc'] = $personalInfoData[0]['agreement_doc'];
        }

        $contactInfoData = EmployeeContactInfo::where('employee_id',$id)->get()->toArray();

        $contact_info['first_name'] = '';
        $contact_info['middle_name'] = '';
        $contact_info['last_name'] = '';
        $contact_info['address1'] = '';
        $contact_info['address2'] = '';
        $contact_info['city'] = '';
        $contact_info['state'] = '';
        $contact_info['zipcode'] = '';
        $contact_info['telephone1'] = '';
        $contact_info['teletype1'] = '';
        $contact_info['ext1'] = '';
        $contact_info['telephone2'] = '';
        $contact_info['teletype2'] = '';
        $contact_info['ext2'] = '';
        $contact_info['fax'] = '';
        $contact_info['email'] = '';
        $contact_info['relationship'] = '';
        $contact_info['notes'] = '';

        if(!empty($contactInfoData)){
            $contact_info['first_name'] = $contactInfoData[0]['first_name'];
            $contact_info['middle_name'] = $contactInfoData[0]['middle_name'];
            $contact_info['last_name'] = $contactInfoData[0]['last_name'];
            $contact_info['address1'] = $contactInfoData[0]['address1'];
            $contact_info['address2'] = $contactInfoData[0]['address2'];
            $contact_info['city'] = $contactInfoData[0]['city'];
            $contact_info['state'] = $contactInfoData[0]['state'];
            $contact_info['zipcode'] = $contactInfoData[0]['zipcode'];
            $contact_info['telephone1'] = $contactInfoData[0]['telephone1'];
            $contact_info['teletype1'] = $contactInfoData[0]['teletype1'];
            $contact_info['ext1'] = $contactInfoData[0]['ext1'];
            $contact_info['telephone2'] = $contactInfoData[0]['telephone2'];
            $contact_info['teletype2'] = $contactInfoData[0]['teletype2'];
            $contact_info['ext2'] = $contactInfoData[0]['ext2'];
            $contact_info['fax'] = $contactInfoData[0]['fax'];
            $contact_info['email'] = $contactInfoData[0]['email'];
            $contact_info['relationship'] = $contactInfoData[0]['relationship'];
            $contact_info['notes'] = $contactInfoData[0]['notes'];
        }
        $employee_benefits = DB::table('employee_benefits')->where('emp_id',$id)->first();
        $holiday = Holiday::orderBy('holiday_date')->get(); 
        $usa_holidays = Holiday::where('holiday_type','1')->orderBy('holiday_date','asc')->get();
        $india_holidays = Holiday::where('holiday_type','2')->orderBy('holiday_date','asc')->get();
        $world_holidays = Holiday::where('holiday_type','3')->orderBy('holiday_date','asc')->get();

        $worktype = Appointment_worktype::orderby('worktype','asc')->get();

      return view('/Mohan-BA-Admin/employee/edit',compact(['worktype','emp','info1','info','info2','info3','review1','employee_review','employes','employes2','position','branch','rules','conversations','notes','taskall','empfsc','relatedNames','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','personal_info','contact_info','pay_info','holiday','usa_holidays','india_holidays','world_holidays','taxWhInfoDataLast','taxWhInfoData','taxWhInfoALLData','employee_benefits','team','training','appoinment_data','rules','service2','accservice2','service1','accservice1']));
    }

    public function updateemail(Request $request,$id)
    {
        // print_r($request->email);exit;
        $emp = employee_admin::where('id',$id)->first();
        $fname = $emp->fname;
        $email= $request->email;
        $password =  $this->generateStrongPassword();
        $password1 =  bcrypt($password);

        $cc='vimbot1@gmail.com';
        
        $data = array('email' => $email, 'firstName' => $fname, 'from' =>'vijay@domyinsurance.com', 'password' =>$password,'type'=>$cc);       
        Mail::send( 'Mohan-BA-Admin/employeeemail/employe', $data, function( $message ) use ($data)
        {
            $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance Employee Email Update', $data['password'], $data['type'] )->subject( 'Do My Insurance Employee Username and Password.' );
        });

        DB::table('employees')->where('id', $id)->update(['email'=>$email,'uname' => $email,'password'=>$password1,'npassword'=> $password,'first_login' => 0]);
        echo true;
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
        $tabtoredirect = $request->tabtoredirect;
        
        $employee= employee_admin::find($id); 
        if ($request->work_responsibility) {
            $employee->work_responsibility = implode(',', $request->work_responsibility);
        } else {
            $employee->work_responsibility = null;
        }
        $type = $request->type;
        $email= $request->email;
        $fname= $request->fname;
        //echo"<pre>";print_r($request->all());die;  
        if($request->get('status')=='1'){
        $password =  $this->generateStrongPassword();
        $password1 =  bcrypt($password);
        $npassword=$password;
        $cc='info@vimboce.com';
        
        if($type == 'Employee')
        {
            $mail_template = 'employe';
            $subject = 'Do My Insurance Employee Registration';
            $subject1 = 'Do My Insurance';
        }
        else
        {
            $mail_template = 'user';
            $subject = 'Do My Insurance User Registration';
            $subject1 = 'Do My Insurance';
        }
        
        //noreply@dimuinsurance.com
        $data = array('email' => $email,'subject' => $subject, 'subject1' => $subject1, 'firstName' => $fname, 'from' =>'support@businesssolutionteam.com', 'password' =>$password,'type'=>$cc);       
        Mail::send( 'Mohan-BA-Admin/employeeemail/'.$mail_template, $data, function( $message ) use ($data)
        {
            $message->to( $data['email'] )->from( $data['from'], $data['subject1'], $data['password'], $data['type'] )->subject( $data['subject'] );
        });
        $data = array(
            'password' =>  $password1,
            'npassword'=> $npassword,
        );
          employee_admin::where('id', $id)->update($data);
        } 
        if($tabtoredirect == '1')
        {
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                
                s3_upload($file, 'internal/employeeimage', 's3', $filename);
                
                $filname = $filename; 
            } 
            else {
                $filname = $request->photo1;
            }

           /* if($request->status=='0')
            { 
                $status = 0;
                $employee_id = $id;
                $password1 =  '';
                $name = $request->fname .' '. $request->mname .' '. $request->lname;   
                DB::table('employees')->where('id', $id)->update(['statcheck'=>0,'password'=>$password1,'npassword'=>$password1]);
            }
            else 
            { 
                $status = 1;
                $name = $request->fname .' '. $request->mname .' '. $request->lname;   
                $email = $request->email;
                $employee_id = $request->employee_id;
                $fname = ucfirst($request->fname).' '.ucfirst($request->mname).' '.ucfirst($request->lname);
                DB::table('employees')->where('id', $id)->update(['statcheck'=>1]);
                //$password2 =  $request->password;
                $password1= $request->password;
            }*/

            $employee->employee_id = $request->employee_id;
            $employee->nametype= $request->typename;
            $employee->fname= $request->fname;
            $employee->mname= $request->mname;
            $employee->team= $request->team;
            
            $employee->lname= $request->lname;
            $employee->address1= $request->address1;
            $employee->address2= $request->address2;
            $employee->city= $request->city;
            $employee->state= $request->state;
            $employee->zip= $request->zip;
            $employee->fax= $request->fax;
            $employee->country= $request->country;
            $employee->telephone1= $request->telephone1;
            $employee->telephone2= $request->telephone2;
            $employee->ext1= $request->ext1;
            $employee->ext2= $request->ext2;
            $employee->telephone_type1= $request->telephone_type1;
            $employee->telephone_type2= $request->telephone_type2;
            
            $employee->technical_support= $request->technical_support;
            $employee->timing_support= $request->timing_support;
            $employee->system_support= $request->system_support;
            $employee->other_support= $request->other_support;
            
            $employee->email= $request->email;
            $employee->personalemail= $request->personalemail;
          
            $employee->status=$request->status;
            $employee->updated_at=date('Y-m-d H:i:s');
            
            $employee->photo= $filname;
        } 
        else if($tabtoredirect == '7')
        {   if(isset($request->emp_service1))
            {
                 $selectedValuesStringsub = implode(',', $request->emp_service1);
            }else{
                $selectedValuesStringsub = '';
            }
           
            if(isset($request->emp_service2))
            {
                 $selectedValuesStringsub1 = implode(',', $request->emp_service2);
            }else{
                $selectedValuesStringsub1 = '';
            }

             if(isset($request->acc_service_1))
            {
                 $selectedValuesStringsub2 = implode(',', $request->acc_service_1);
            }else{
                $selectedValuesStringsub2 = '';
            }
             if(isset($request->acc_service_2))
            {
                 $selectedValuesStringsub3 = implode(',', $request->acc_service_2);
            }else{
                $selectedValuesStringsub3 = '';
            }

            $employee->emp_service1= $selectedValuesStringsub;
            $employee->emp_service2= $selectedValuesStringsub1;
            $employee->acc_service_1= $selectedValuesStringsub2;
            $employee->acc_service_2= $selectedValuesStringsub3;
            $employee->types= $request->emptypes;
            $employee->real_work_time= $request->real_work_time;
            $employee->time_period_start= $request->time_period_start;
            $employee->time_period_end= $request->time_period_end;
            $employee->Monday= $request->Monday;
            $employee->Tuesday= $request->Tuesday;
            $employee->Wednesday= $request->Wednesday;
            $employee->Thursday= $request->Thursday;
            $employee->Friday= $request->Friday;
            $employee->Saturday= $request->Saturday;
            $employee->Sunday= $request->Sunday;

            $employee->time_period_startm = $request->time_period_startm;
            $employee->time_period_endm = $request->time_period_endm;
            $employee->time_period_startt = $request->time_period_startt;
            $employee->time_period_endt = $request->time_period_endt;
            $employee->time_period_startw = $request->time_period_startw;
            $employee->time_period_endw = $request->time_period_endw;
            $employee->time_period_startth = $request->time_period_startth;
            $employee->time_period_endth = $request->time_period_endth;
            $employee->time_period_startf = $request->time_period_startf;
            $employee->time_period_endf = $request->time_period_endf;
            $employee->time_period_starts = $request->time_period_starts;
            $employee->time_period_ends = $request->time_period_ends;
            $employee->time_period_startsu = $request->time_period_startsu;
            $employee->time_period_endsu = $request->time_period_endsu;

            $employee->Mon = $request->Mon;
            $employee->Mon2 = $request->Mon2;
            $employee->Mon3 = $request->Mon3;
            $employee->Mon4 = $request->Mon4;
            $employee->Mon5 = $request->Mon5;
            $employee->Mon6 = $request->Mon6;
            $employee->Mon7 = $request->Mon7;

            $employee->Tue = $request->Tue;
            $employee->Tue2 = $request->Tue2;
            $employee->Tue3 = $request->Tue3;
            $employee->Tue4 = $request->Tue4;
            $employee->Tue5 = $request->Tue5;
            $employee->Tue6 = $request->Tue6;
            $employee->Tue7 = $request->Tue7;

            $employee->Wed = $request->Wed;
            $employee->Wed2 = $request->Wed2;
            $employee->Wed3 = $request->Wed3;
            $employee->Wed4 = $request->Wed4;
            $employee->Wed5 = $request->Wed5;
            $employee->Wed6 = $request->Wed6;
            $employee->Wed7 = $request->Wed7;

            $employee->Thu = $request->Thu;
            $employee->Thu2 = $request->Thu2;
            $employee->Thu3 = $request->Thu3;
            $employee->Thu4 = $request->Thu4;
            $employee->Thu5 = $request->Thu5;
            $employee->Thu6 = $request->Thu6;
            $employee->Thu7 = $request->Thu7;

            $employee->Fri = $request->Fri;
            $employee->Fri2 = $request->Fri2;
            $employee->Fri3 = $request->Fri3;
            $employee->Fri4 = $request->Fri4;
            $employee->Fri5 = $request->Fri5;
            $employee->Fri6 = $request->Fri6;
            $employee->Fri7 = $request->Fri7;

            $employee->Sat = $request->Sat;
            $employee->Sat2 = $request->Sat2;
            $employee->Sat3 = $request->Sat3;
            $employee->Sat4 = $request->Sat4;
            $employee->Sat5 = $request->Sat5;
            $employee->Sat6 = $request->Sat6;
            $employee->Sat7 = $request->Sat7;

            $employee->Sun = $request->Sun;
            $employee->Sun2 = $request->Sun2;
            $employee->Sun3 = $request->Sun3;
            $employee->Sun4 = $request->Sun4;
            $employee->Sun5 = $request->Sun5;
            $employee->Sun6 = $request->Sun6;
            $employee->Sun7 = $request->Sun7;
        } 
        else if($tabtoredirect == '2')
        {
            $employee->hiremonth= $request->hiremonth;
            $employee->termimonth= $request->termimonth;
            $employee->hireday= $request->hireday;
            $employee->hireyear= $request->hireyear;
            $employee->termiday= $request->termiday;
            $employee->termiyear= $request->termiyear;
            $employee->tnote= $request->tnote;
            $employee->rehiremonth= $request->rehiremonth;
            $employee->rehireday= $request->rehireday;
            $employee->rehireyear= $request->rehireyear;
            $employee->branch_city= $request->branch_city;
            $employee->branch_name= $request->branch_name;
            $employee->position= $request->position;
            $employee->rh_note= $request->rh_note;
            $employee->super = $request->super;
            $employee->note = $request->note;
        }
        else if($tabtoredirect == '3')
        {
            
            $pay_method = $request->pay_method;
            $pay_frequency = $request->pay_frequency;
            $employee_pay2 =  $request->employee_pay;
            $pay_scale = $request->pay_scale;
            $effective_date = $request->effective_date;
            $fields = $request->fields;
            $i = 0;
            
            $id2 =  $request->id;
            $first_rev_day1 = $request->first_rev_day1;
            $reviewmonth1 = $request->reviewmonth1;
            $hiring_comments1 = $request->hiring_comments1;

            if(isset($request->review_info)){
                foreach($request->review_info as $review)
                { 
                    if($review['id'] == 0 && $review['day'] != ''){
                        $employee_review = new employee_review;
                        $employee_review->employee_id = $id;
                        $employee_review->review_date = date('Y-m-d',strtotime($review['date']));
                        $employee_review->day = $review['day'];
                        $employee_review->next_rev_date = date('Y-m-d', strtotime($review['next_review_date']));                
                        $employee_review->next_pay_rate = $review['rate'];
                        $employee_review->effective_date = date('Y-m-d', strtotime($review['effective_date']));
                        $employee_review->hiring_comments1 = $review['comments'];
                        $employee_review->save();
                    }
                }
            }

            $taxWhInfoDataLast = DB::table('emp_wh')->where('emp_id',$id)->orderby('id','DESC')->first();
            $fed_id = $request->year_wh;
            $fillingstatus = $request->fillingstatus;
            $fed_claim = $request->fed_claim;
            $fed_wh = $request->fed_wh;
            $st_claim = $request->st_claim;
            $st_wh = $request->st_wh;
            $local_claim = $request->local_claims;
            $local_wh = $request->local_wh;
            
           if(isset($request->tax_file) && $request->tax_file != '') {
                $tax_file = time() . '.' . $request->tax_file->extension();  
                
                s3_upload($request->tax_file, 'internal/employee_taxwithhold', 's3', $tax_file);
            }
            else {
                if($taxWhInfoDataLast) {
                    $tax_file = $taxWhInfoDataLast->tax_file;
                }
                else {
                    $tax_file = '';
                }
            }
            if($taxWhInfoDataLast)
            {
                $update = DB::table('emp_wh')->where('id',$taxWhInfoDataLast->id)->update(array(
                    'year_wh' => $fed_id,
                    'fillingstatus' => $fillingstatus,
                    'fed_claim' => $fed_claim,
                    'fed_wh' => $fed_wh,
                    'st_claim' => $st_claim,
                    'st_wh' => $st_wh,
                    'local_claims' => $local_claim,
                    'local_wh' => $local_wh,
                    'tax_file' => $tax_file,
                ));
            }
            else
            {
                if($fed_id)
                {
                
                   $insert2 = DB::table('emp_wh')->insert([
                        'emp_id'        => $id,
                        'year_wh'       => $fed_id,
                        'fillingstatus' => $fillingstatus,
                        'fed_claim'     => $fed_claim,
                        'fed_wh'        => $fed_wh,
                        'st_claim'      => $st_claim,
                        'st_wh'         => $st_wh,
                        'local_claims'  => $local_claim,
                        'local_wh'      => $local_wh,
                        'tax_file'      => $tax_file,
                        'locked'        => 0,
                    ]);                
                }
            }

            $total_reg_leave = $request->total_reg_leave;
            $reg_leave_type = $request->reg_leave_type;
            $regular_leave_type_2 = $request->regular_leave_type_2;
            $regular_leave_startdate = $request->regular_leave_startdate;
            $total_sick_leave = $request->total_sick_leave;
            $sick_leave_type = $request->sick_leave_type;
            $sick_leave_type_2 = $request->sick_leave_type_2;
            $sick_leave_startdate = $request->sick_leave_startdate;
            $total_vacation_leave = $request->total_vacation_leave;
            $vacation_type = $request->vacation_type;
            $vacation_type_2 = $request->vacation_type_2;
            $vacation_startdate = $request->vacation_startdate;
            $allowbreakcount = 0;
            if($request->allowbreakcount != '')
            {
                $allowbreakcount = $request->allowbreakcount;
            }
            $break1_minutes = $request->break1_minutes;
            $break2_minutes = $request->break2_minutes;
            $company_holiday = $request->holiday;
            if(isset($company_holiday))
            {
                $cmp_holidays = implode(',',$company_holiday);
            }
            else 
            {
                $cmp_holidays = '';
            }
            $employee_benefits = DB::table('employee_benefits')->where('emp_id',$id)->first();
            if(!empty($employee_benefits) && !isset($request->none_benefit))
            {
                $update3 = DB::table('employee_benefits')->where('emp_id',$id)->update([
                    'reg_leave_count' => $total_reg_leave,
                    'reg_leave_type' => $reg_leave_type,
                    'reg_leave_period' => $regular_leave_type_2,
                    'reg_leave_start_date' => $regular_leave_startdate,
                    'sick_leave_count' => $total_sick_leave,
                    'sick_leave_type' => $sick_leave_type,
                    'sick_leave_period' => $sick_leave_type_2,
                    'sick_leave_start_date' => $sick_leave_startdate,
                    'vacation_count' => $total_vacation_leave,
                    'vacation_type' =>$vacation_type,
                    'vacation_period' => $vacation_type_2,
                    'vacation_start_date' => $vacation_startdate,
                    'company_benefit' => '1',
                    'allowbreakcount' => $allowbreakcount,
                    'break1_minutes' => $break1_minutes,
                    'break2_minutes' => $break2_minutes,
                    'holiday' => $cmp_holidays,
                ]);
            }
            else if(empty($employee_benefits) && !isset($request->none_benefit))
            {
                $create3 = DB::table('employee_benefits')->insert([
                    'emp_id' => $id,
                    'reg_leave_count' => $total_reg_leave,
                    'reg_leave_type' => $reg_leave_type,
                    'reg_leave_period' => $regular_leave_type_2,
                    'reg_leave_start_date' => $regular_leave_startdate,
                    'sick_leave_count' => $total_sick_leave,
                    'sick_leave_type' => $sick_leave_type,
                    'sick_leave_period' => $sick_leave_type_2,
                    'sick_leave_start_date' => $sick_leave_startdate,
                    'vacation_count' => $total_vacation_leave,
                    'vacation_type' =>$vacation_type,
                    'vacation_period' => $vacation_type_2,
                    'vacation_start_date' => $vacation_startdate,
                    'holiday' => $cmp_holidays,
                    'company_benefit' => '1',
                    'allowbreakcount' => $allowbreakcount,
                    'break1_minutes' => $break1_minutes,
                    'break2_minutes' => $break2_minutes,
                    'created_at' => date('Y-m-d h:i:s')
                ]);
            }
            else if(!empty($employee_benefits) && isset($request->none_benefit))
            {
                $update3 = DB::table('employee_benefits')->where('emp_id',$id)->update([
                    'reg_leave_count' => $total_reg_leave,
                    'reg_leave_type' => $reg_leave_type,
                    'reg_leave_period' => $regular_leave_type_2,
                    'reg_leave_start_date' => $regular_leave_startdate,
                    'sick_leave_count' => $total_sick_leave,
                    'sick_leave_type' => $sick_leave_type,
                    'sick_leave_period' => $sick_leave_type_2,
                    'sick_leave_start_date' => $sick_leave_startdate,
                    'vacation_count' => $total_vacation_leave,
                    'vacation_type' =>$vacation_type,
                    'vacation_period' => $vacation_type_2,
                    'vacation_start_date' => $vacation_startdate,
                    'holiday' => $cmp_holidays,
                    'company_benefit' => '0',
                    'allowbreakcount' => $allowbreakcount,
                    'break1_minutes' => $break1_minutes,
                    'break2_minutes' => $break2_minutes,
                ]);
            }
            //save employee payinfo start
            $pay_info_req = $request->all()['pay_info'];
            $employee_pay_info['employee_id'] = $id;
            $employee_pay_info['pay_method'] = $pay_info_req['pay_method'];
            $employee_pay_info['pay_frequency'] = $pay_info_req['frequency'];
            $employee_pay_info['pay_scale'] = $pay_info_req['pay_scale'];
            $employee_pay_info['effective_date'] = ($pay_info_req['effective_date'] != '') ? date('Y-m-d',strtotime($pay_info_req['effective_date'])) : null;
            $employee_pay_info['note'] = $pay_info_req['note'];        
            employee_pay_info::updateOrCreate(['employee_id' => $id],$employee_pay_info);

            //save employee payinfo end
        }
       else if ($tabtoredirect == '4') 
        {
            if ($request->hasFile('pfid1')) {
                $filename1 = $request->pfid1->getClientOriginalName();
                s3_upload($request->pfid1, 'internal/employeeProof1', 's3', $filename1);
            } else {
                $filename1 = $request->pfid12;
            }

            if ($request->hasFile('pfid2')) {
                $filename2 = $request->pfid2->getClientOriginalName();
                s3_upload($request->pfid2, 'internal/employeeProof2', 's3', $filename2);
            } else {
                $filename2 = $request->pfid22;
            }

            if ($request->hasFile('agreement')) {
                $agreement1 = $request->agreement->getClientOriginalName();
                s3_upload($request->agreement, 'internal/agreement', 's3', $agreement1);
            } else {
                $agreement1 = $request->agreement_1;
            }

            if ($request->hasFile('resume')) {
                $resume1 = $request->resume->getClientOriginalName();
                s3_upload($request->resume, 'internal/resumes', 's3', $resume1);
            } else {
                $resume1 = $request->resume_1;
            }

            $employee->gender= $request->gender;
            $employee->marital= $request->marital;
            $employee->month= $request->month;
            $employee->day= $request->day;
            $employee->year= $request->year;
            $employee->pf1= $request->pf1;
            $employee->pfid1= $filename1;
            $employee->pf2= $request->pf2;
            $employee->pfid2= $filename2;
            $employee->resume= $resume1;
            $employee->type_agreement= $request->type_agreement;
            $employee->agreement= $agreement1;
            $employee->firstName_1= $request->firstName_1;
            $employee->middleName_1= $request->middleName_1;
            $employee->lastName_1= $request->lastName_1;
            $employee->address11= $request->address11;
            $employee->eaddress1= $request->eaddress1;
            $employee->ecity= $request->ecity;
            $employee->estate= $request->estate;
            $employee->ezipcode= $request->ezipcode;       
            $employee->etelephone1= $request->etelephone1;
            $employee->eteletype1= $request->eteletype1;
            $employee->eext1= $request->eext1;
            $employee->etelephone2= $request->etelephone2;
            $employee->eteletype2= $request->eteletype2;
            $employee->eext2= $request->eext2;
            $employee->efax= $request->efax;
            $employee->eemail= $request->eemail;
            $employee->relation= $request->relation;
            $employee->comments1= $request->comments1; 
            //save personal information code start
            $personalInfoData = $request->personal_info;
            $personal_info = array();
            $personal_info['employee_id'] = $id;
            $personal_info['gender'] = $personalInfoData['gender'];
            $personal_info['marital_status'] = $personalInfoData['marital_status'];
            $personal_info['dob'] = ($personalInfoData['dob'] != '') ? date('Y-m-d',strtotime($personalInfoData['dob'])) : null;
            $personal_info['languages'] = isset($personalInfoData['languages']) ? implode(',',$personalInfoData['languages']) : '';
            $personal_info['proof_1'] = $personalInfoData['proof_1'];
            
            $personal_info['proof_2'] = $personalInfoData['proof_2'];
            
            
            $personal_info['type_of_agreement'] = $personalInfoData['type_of_agreement'];
                    
            if (isset($request->personal_info['proof_1_doc']) && !empty($request->personal_info['proof_1_doc'])) {
            $filename = time().'_proof1_'.$id.'_'.$request->personal_info['proof_1_doc']->getClientOriginalName();
            s3_upload($request->personal_info['proof_1_doc'], 'internal/employeeimage', 's3', $filename);
            $personal_info['proof_1_doc'] = $filename;
        } else {
            $personal_info['proof_1_doc'] = $personalInfoData['proof_1_doc_old'];
        }

        if (isset($request->personal_info['proof_2_doc']) && !empty($request->personal_info['proof_2_doc'])) {
            $filename = time().'_proof2_'.$id.'_'.$request->personal_info['proof_2_doc']->getClientOriginalName();
            s3_upload($request->personal_info['proof_2_doc'], 'internal/employeeimage', 's3', $filename);
            $personal_info['proof_2_doc'] = $filename;
        } else {
            $personal_info['proof_2_doc'] = $personalInfoData['proof_2_doc_old'];
        }

        if (isset($request->personal_info['resume_doc']) && !empty($request->personal_info['resume_doc'])) {
            $filename = time().'_resume_doc_'.$id.'_'.$request->personal_info['resume_doc']->getClientOriginalName();
            s3_upload($request->personal_info['resume_doc'], 'internal/employeeimage', 's3', $filename);
            $personal_info['resume_doc'] = $filename;
        } else {
            $personal_info['resume_doc'] = $personalInfoData['resume_doc_old'];
        }

        if (isset($request->personal_info['agreement_doc']) && !empty($request->personal_info['agreement_doc'])) {
            $filename = time().'_agreement_doc_'.$id.'_'.$request->personal_info['agreement_doc']->getClientOriginalName();
            s3_upload($request->personal_info['agreement_doc'], 'internal/employeeimage', 's3', $filename);
            $personal_info['agreement_doc'] = $filename;
        } else {
            $personal_info['agreement_doc'] = $personalInfoData['agreement_doc_old'];
        }

            EmployeePersonalInfo::updateOrCreate(['employee_id' => $id],$personal_info);
            //save personal information code end
            //save contact information code start        
            $contactInfoData = $request->all()['contact_info'];

            $contact_info = array();
            $contact_info['employee_id'] = $id;
            $contact_info['first_name'] = $contactInfoData['first_name'];
            $contact_info['middle_name'] = $contactInfoData['middle_name'];
            $contact_info['last_name'] = $contactInfoData['last_name'];
            $contact_info['address1'] = $contactInfoData['address1'];
            $contact_info['address2'] = $contactInfoData['address2'];
            $contact_info['city'] = $contactInfoData['city'];
            $contact_info['state'] = $contactInfoData['state'];
            $contact_info['zipcode'] = $contactInfoData['zipcode'];
            $contact_info['telephone1'] = $contactInfoData['telephone1'];
            $contact_info['teletype1'] = $contactInfoData['teletype1'];
            $contact_info['ext1'] = $contactInfoData['ext1'];
            $contact_info['telephone2'] = $contactInfoData['telephone2'];
            $contact_info['teletype2'] = $contactInfoData['teletype2'];
            $contact_info['ext2'] = $contactInfoData['ext2'];
            $contact_info['fax'] = $contactInfoData['fax'];
            $contact_info['email'] = $contactInfoData['email'];
            $contact_info['relationship'] = $contactInfoData['relationship'];
            $contact_info['notes'] = $contactInfoData['notes'];

            EmployeeContactInfo::updateOrCreate(['employee_id' => $id],$contact_info);
        }
        else if($tabtoredirect == '5')
        {
            $employee->locked = $request->locked;
            $get_locked = employee_admin::where('id', $id)->first();
            $old_locked_flag = $get_locked->locked;
            $locked = $request->locked;
            if($old_locked_flag == 1){
                if($locked == 0)
                {
                    $employee->first_login = 0;
                    $employee->reset_attempts = 0;
                $seed = str_split('abcdefghijklmnopqrstuvwxyz'
                    .'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
                    .'0123456789!@#$%^&*()');
                    shuffle($seed);
                $rand = '';
                foreach (array_rand($seed, 6) as $k) $rand .= $seed[$k];
                $email = $get_locked->email;
                $name = $get_locked->fname.' '.$get_locked->lname;
                $link = env('APP_URL').'/live/employee/unlock';

                $data = array('email' => $email, 'name' => $name, 'from' =>'vijay@domyinsurance.com', 'code' =>$rand,'link'=>$link);       
                Mail::send( 'Mohan-BA-Admin/send_employee_unlock_email', $data, function( $message ) use ($data)
                {
                    $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance', $data['code'], $data['link'] )->subject( 'Do My Insurance Employee Unlock Account' );
                });

                 $data = array('email' => $email, 'name' => $name, 'from' =>'vijay@domyinsurance.com', 'code' =>$rand,'link'=>$link);      
                 Mail::send( 'Mohan-BA-Admin/send_employee_unlock_email', $data, function( $message ) use ($data)
                 {
                   $message->to( 'leena@meghtechnologies.com' )->from( $data['from'], 'Do My Insurance', $data['code'], $data['link'] )->subject( 'Do My Insurance Employee Unlock Account' );
                 });

                    employee_admin::where('id', $id)->update(['vcode'=>$rand]);
                }
            }
        }
        else if($tabtoredirect == '6')
        {
//form
            $employee->form_setup_all_access1 = $request->form_setup_all_access1;
            $employee->emp_add_form_rights = $request->emp_add_form_rights;
            $employee->emp_edit_form_rights = $request->emp_edit_form_rights;
            $employee->emp_view_form_rights = $request->emp_view_form_rights;
            $employee->emp_delete_form_rights = $request->emp_delete_form_rights;
//Task
            $employee->taskall_access1 = $request->taskall_access1;
            $employee->emp_add_task_rights = $request->emp_add_task_rights;
            $employee->emp_edit_task_rights = $request->emp_edit_task_rights;
            $employee->emp_view_task_rights = $request->emp_view_task_rights;
            $employee->emp_delete_task_rights = $request->emp_delete_task_rights;
//schedule
            $employee->scheduleall_access1 = $request->scheduleall_access1;
            $employee->emp_add_schedule_rights = $request->emp_add_schedule_rights;
            $employee->emp_edit_schedule_rights = $request->emp_edit_schedule_rights;
            $employee->emp_view_schedule_rights = $request->emp_view_schedule_rights;
            $employee->emp_delete_schedule_rights = $request->emp_delete_schedule_rights;

//Message   
            $employee->messageall_access1 = $request->messageall_access1;
            $employee->emp_add_message_rights = $request->emp_add_message_rights;
            $employee->emp_edit_message_rights = $request->emp_edit_message_rights;
            $employee->emp_view_message_rights = $request->emp_view_message_rights;
            $employee->emp_delete_message_rights = $request->emp_delete_message_rights;

//Reference   
            $employee->referenceall_access1 = $request->referenceall_access1;
            $employee->emp_add_reference_rights = $request->emp_add_reference_rights;
            $employee->emp_edit_reference_rights = $request->emp_edit_reference_rights;
            $employee->emp_view_reference_rights = $request->emp_view_reference_rights;
            $employee->emp_delete_reference_rights = $request->emp_delete_reference_rights;

//R&D   
            $employee->rndall_access1 = $request->rndall_access1;
            $employee->emp_add_rnd_rights = $request->emp_add_rnd_rights;
            $employee->emp_edit_rnd_rights = $request->emp_edit_rnd_rights;
            $employee->emp_view_rnd_rights = $request->emp_view_rnd_rights;
            $employee->emp_delete_rnd_rights = $request->emp_delete_rnd_rights;

//Cronjob   
            $employee->cronjoball_access1 = $request->cronjoball_access1;
            $employee->emp_add_cronjob_rights = $request->emp_add_cronjob_rights;
            $employee->emp_edit_cronjob_rights = $request->emp_edit_cronjob_rights;
            $employee->emp_view_cronjob_rights = $request->emp_view_cronjob_rights;
            $employee->emp_delete_cronjob_rights = $request->emp_delete_cronjob_rights;

//Backup  
            $employee->backupall_access1 = $request->backupall_access1;
            $employee->emp_add_backup_rights = $request->emp_add_backup_rights;
            $employee->emp_edit_backup_rights = $request->emp_edit_backup_rights;
            $employee->emp_view_backup_rights = $request->emp_view_backup_rights;
            $employee->emp_delete_backup_rights = $request->emp_delete_backup_rights;

//Hiring  
            $employee->hiring_access = $request->hiring_access;
            $employee->hiring_add_rights = $request->hiring_add_rights;
            $employee->hiring_edit_rights = $request->hiring_edit_rights;
            $employee->hiring_view_rights = $request->hiring_view_rights;
            $employee->hiring_delete_rights = $request->hiring_delete_rights;

//Application Rec'd  
            $employee->application_Rec_access = $request->application_Rec_access;
            $employee->application_Rec_add_rights = $request->application_Rec_add_rights;
            $employee->application_Rec_edit_rights = $request->application_Rec_edit_rights;
            $employee->application_Rec_view_rights = $request->application_Rec_view_rights;
            $employee->application_Rec_delete_rights = $request->application_Rec_delete_rights;

//Candidate Data
            $employee->Candidate_data_access = $request->Candidate_data_access;
            $employee->Candidate_data_add_rights = $request->Candidate_data_add_rights;
            $employee->Candidate_data_edit_rights = $request->Candidate_data_edit_rights;
            $employee->Candidate_data_view_rights = $request->Candidate_data_view_rights;
            $employee->Candidate_data_delete_rights = $request->Candidate_data_delete_rights;


//Candidate Data
            $employee->leave_application_access = $request->leave_application_access;
            $employee->leave_application_add_rights = $request->leave_application_add_rights;
            $employee->leave_application_edit_rights = $request->leave_application_edit_rights;
            $employee->leave_application_view_rights = $request->leave_application_view_rights;
            $employee->leave_application_delete_rights = $request->leave_application_delete_rights;

//Timer log out  
            $employee->timer_setup_all_access = $request->timer_setup_all_access;
            $employee->emp_add_timer_rights = $request->emp_add_timer_rights;
            $employee->emp_edit_timer_rights = $request->emp_edit_timer_rights;
            $employee->emp_view_timer_rights = $request->emp_view_timer_rights;
            $employee->emp_delete_timer_rights = $request->emp_delete_timer_rights;

//Bend email setup
            $employee->bendemail_setup_all_access = $request->bendemail_setup_all_access;
            $employee->emp_add_bendemail_rights = $request->emp_add_bendemail_rights;
            $employee->emp_edit_bendemail_rights = $request->emp_edit_bendemail_rights;
            $employee->emp_view_bendemail_rights = $request->emp_view_bendemail_rights;
            $employee->emp_delete_bendemail_rights = $request->emp_delete_bendemail_rights;

//Setup Product     
            $employee->product_access1 = $request->product_access1;
            $employee->emp_add_product_rights = $request->emp_add_product_rights;
            $employee->emp_edit_product_rights = $request->emp_edit_product_rights;
            $employee->emp_view_product_rights = $request->emp_view_product_rights;
            

            $employee->insurance_cmp_add_access = $request->insurance_cmp_add_access;
            $employee->insurance_cmp_edit_access = $request->insurance_cmp_edit_access;
            $employee->insurance_cmp_view_access = $request->insurance_cmp_view_access;
            $employee->insurance_cmp_delete_access = $request->insurance_cmp_delete_access;
            $employee->emp_add_access_howtodo = $request->emp_add_access_howtodo;
            $employee->emp_edit_access_howtodo = $request->emp_edit_access_howtodo;
            $employee->emp_view_access_howtodo = $request->emp_view_access_howtodo;
            $employee->emp_delete_access_howtodo = $request->emp_delete_access_howtodo;
            $employee->client_report_view_rights = $request->client_report_view_rights;
            $employee->work_report_view_rights = $request->work_report_view_rights;
            $employee->employee_report_view_rights = $request->employee_report_view_rights;
            $employee->email_access = $request->email_access;


            $employee->emp_add_county_rights = $request->emp_add_county_rights;
            $employee->emp_edit_county_rights = $request->emp_edit_county_rights;
            $employee->emp_view_county_rights = $request->emp_view_county_rights;
            $employee->emp_delete_county_rights = $request->emp_delete_county_rights;
            $employee->emp_add_bank_rights = $request->emp_add_bank_rights;
            $employee->emp_edit_bank_rights = $request->emp_edit_bank_rights;
            $employee->emp_view_bank_rights = $request->emp_view_bank_rights;
            $employee->emp_delete_bank_rights = $request->emp_delete_bank_rights;
            $employee->emp_add_vendor_rights = $request->emp_add_vendor_rights;
            $employee->emp_edit_vendor_rights = $request->emp_edit_vendor_rights;
            $employee->emp_view_vendor_rights = $request->emp_view_vendor_rights;
            $employee->emp_delete_vendor_rights = $request->emp_delete_vendor_rights;
//lead prospect
            $employee->taskadd = $request->taskadd;
            $employee->taskedit = $request->taskedit;
            $employee->taskviews = $request->taskviews;
            $employee->taksdelete = $request->taksdelete;
//Agent/Agency
            $employee->messageadd = $request->messageadd;
            $employee->messageedit = $request->messageedit;
            $employee->messageviews = $request->messageviews;
            $employee->messagedelete = $request->messagedelete;
//Appointment
            $employee->appointmentviews = $request->appointmentviews;
            $employee->appointmentadd = $request->appointmentadd;
            $employee->appointmentedit = $request->appointmentedit;
            $employee->appointmentdelete = $request->appointmentdelete;
//Leave            
            $employee->leaveadd = $request->leaveadd;
            $employee->leaveedit = $request->leaveedit;
            $employee->leaveviews = $request->leaveviews;
            $employee->leavedelete = $request->leavedelete;

//Insurance Basic Info
            $employee->insurance_basicinfo_all = $request->insurance_basicinfo_all;
            $employee->insurance_basicinfo_tab = $request->insurance_basicinfo_tab;
            $employee->insurance_basicinfo_addtab = $request->insurance_basicinfo_addtab;
            $employee->insurance_basicinfo_edittab = $request->insurance_basicinfo_edittab;

//Insurance Contact Info
            $employee->insurance_Contact_all = $request->insurance_Contact_all;
            $employee->insurance_Contact_tab = $request->insurance_Contact_tab;
            $employee->insurance_Contact_addtab = $request->insurance_Contact_addtab;
            $employee->insurance_Contact_edittab = $request->insurance_Contact_edittab;
            $employee->insurance_Contact_deletetab = $request->insurance_Contact_deletetab;

//Insurance Application
            $employee->insurance_application_all = $request->insurance_application_all;
            $employee->insurance_application_tab = $request->insurance_application_tab;
            $employee->insurance_application_addtab = $request->insurance_application_addtab;
            $employee->insurance_application_edittab = $request->insurance_application_edittab;           
//Insurance Agreement/ LIcense
            $employee->insurance_Agreement_all = $request->insurance_Agreement_all;
            $employee->insurance_Agreement_tab = $request->insurance_Agreement_tab;
            $employee->insurance_Agreement_addtab = $request->insurance_Agreement_addtab;
            $employee->insurance_Agreement_edittab = $request->insurance_Agreement_edittab;
            
//Insurance Ratting
            $employee->insurance_Rating_all = $request->insurance_Rating_all;
            $employee->insurance_Rating_tab = $request->insurance_Rating_tab;
            $employee->insurance_Rating_addtab = $request->insurance_Rating_addtab;
            $employee->insurance_Rating_edittab = $request->insurance_Rating_edittab;

//Insurance Product
            $employee->insurance_Product_all = $request->insurance_Product_all;
            $employee->insurance_Product_tab = $request->insurance_Product_tab;
            $employee->insurance_Product_addtab = $request->insurance_Product_addtab;
            $employee->insurance_Product_edittab = $request->insurance_Product_edittab;
            $employee->insurance_Product_deletetab = $request->insurance_Product_deletetab;
            $employee->insurance_Product_viewtab = $request->insurance_Product_viewtab; 

//Insurance Commission
            $employee->insurance_Commission_all = $request->insurance_Commission_all;
            $employee->insurance_Commission_tab = $request->insurance_Commission_tab;
            $employee->insurance_Commission_addtab = $request->insurance_Commission_addtab;
            $employee->insurance_Commission_edittab = $request->insurance_Commission_edittab;

            //Insurance Commission rate
            $employee->insurance_Commissionrate_all = $request->insurance_Commissionrate_all;
            $employee->insurance_Commissionrate_tab = $request->insurance_Commissionrate_tab;
            $employee->insurance_Commissionrate_addtab = $request->insurance_Commissionrate_addtab;
            $employee->insurance_Commissionrate_edittab = $request->insurance_Commissionrate_edittab;
            
//Insurance Other Info
            $employee->insurance_OtherInfo_all = $request->insurance_OtherInfo_all;
            $employee->insurance_OtherInfo_tab = $request->insurance_OtherInfo_tab;
            $employee->insurance_OtherInfo_addtab = $request->insurance_OtherInfo_addtab;
            $employee->insurance_OtherInfo_edittab = $request->insurance_OtherInfo_edittab;

//Employer Other Info
            $employee->insurance_setup_all_access25 = $request->insurance_setup_all_access25;
            $employee->emp_add_employer_rights = $request->emp_add_employer_rights;
            $employee->emp_edit_employer_rights = $request->emp_edit_employer_rights;
            $employee->emp_view_employer_rights = $request->emp_view_employer_rights;
            $employee->emp_delete_employer_rights = $request->emp_delete_employer_rights;

//Other Other Info
            $employee->insurance_setup_all_access30 = $request->insurance_setup_all_access30;
            $employee->emp_add_other_rights = $request->emp_add_other_rights;
            $employee->emp_edit_other_rights = $request->emp_edit_other_rights;
            $employee->emp_view_other_rights = $request->emp_view_other_rights;
            $employee->emp_delete_other_rights = $request->emp_delete_other_rights;

            $employee->lead_views = $request->lead_views;
            $employee->lead_add = $request->lead_add;
            $employee->lead_edit = $request->lead_edit;
            $employee->lead_delete = $request->lead_delete;

            $employee->client_emp_rights_add = $request->client_emp_rights_add;
            $employee->client_emp_rights_edit = $request->client_emp_rights_edit;
            $employee->client_emp_rights_view = $request->client_emp_rights_view;

            $employee->insurance_cmp_all_access = $request->insurance_cmp_all_access;
            $employee->insurance_Agentwork_all_access = $request->insurance_Agentwork_all_access;
            $employee->insurance_Agentwork_all_access1 = $request->insurance_Agentwork_all_access1;
            $employee->insurance_Agentwork_all_access2 = $request->insurance_Agentwork_all_access2;
            $employee->insurance_Agentwork_all_access3 = $request->insurance_Agentwork_all_access3;
            $employee->insurance_Agentwork_all_access4 = $request->insurance_Agentwork_all_access4;
            $employee->insurance_Agentwork_all_access5 = $request->insurance_Agentwork_all_access5;
            $employee->insurance_Agentwork_all_access6 = $request->insurance_Agentwork_all_access6;
            $employee->insurance_Agentwork_all_access7 = $request->insurance_Agentwork_all_access7;
            $employee->insurance_Agentwork_all_access8 = $request->insurance_Agentwork_all_access8;
            $employee->insurance_Agentwork_all_access9 = $request->insurance_Agentwork_all_access9;
            $employee->insurance_Agentwork_all_access10 = $request->insurance_Agentwork_all_access10;
            $employee->insurance_Member_all_access = $request->insurance_Member_all_access;
            $employee->insurance_Member_all_access1 = $request->insurance_Member_all_access1;
            $employee->insurance_Member_all_access2 = $request->insurance_Member_all_access2;
            $employee->insurance_Member_all_access3 = $request->insurance_Member_all_access3;
            $employee->insurance_setup_all_access = $request->insurance_setup_all_access;
            $employee->insurance_setup_all_access1 = $request->insurance_setup_all_access1;
            $employee->insurance_setup_all_access2 = $request->insurance_setup_all_access2;
            $employee->insurance_setup_all_access3 = $request->insurance_setup_all_access3;
            $employee->insurance_tech_all_access = $request->insurance_tech_all_access;
            $employee->insurance_tech_all_access1 = $request->insurance_tech_all_access1;
            $employee->insurance_tech_all_access2 = $request->insurance_tech_all_access2;
            $employee->insurance_tech_all_access3 = $request->insurance_tech_all_access3;
            $employee->insurance_tech_all_access5 = $request->insurance_tech_all_access5;
            $employee->insurance_tech_all_access6 = $request->insurance_tech_all_access6;
            $employee->insurance_tech_all_access7 = $request->insurance_tech_all_access7;
            $employee->insurance_other_all_access = $request->insurance_other_all_access;
//rnd
            $employee->insurance_other_all_randd = $request->insurance_other_all_randd;
            $employee->randdaddaccess = $request->randdaddaccess;
            $employee->randdeditaccess = $request->randdeditaccess;
            $employee->randdupdateaccess = $request->randdupdateaccess;
            $employee->randddeleteaccess = $request->randddeleteaccess;
//Reference
            $employee->insurance_other_all_reference = $request->insurance_other_all_reference;
            $employee->referencedaddaccess = $request->referencedaddaccess;
            $employee->referenceeditaccess = $request->referenceeditaccess;
            $employee->referenceupdateaccess = $request->referenceupdateaccess;
            $employee->referencedeleteaccess = $request->referencedeleteaccess;

            $employee->addaccess = $request->addaccess123;
            $employee->editaccess = $request->editaccess123;
            $employee->updateaccess = $request->updateaccess123;
            $employee->deleteaccess = $request->deleteaccess123;

//Small icon
            $employee->con_sheet_all_access = $request->con_sheet_all_access;
            $employee->add_con_sheet = $request->add_con_sheet;
            $employee->edit_con_sheet = $request->edit_con_sheet;
            $employee->view_con_sheet = $request->view_con_sheet;
            $employee->delete_con_sheet = $request->delete_con_sheet;

            $employee->notes_all_access = $request->notes_all_access;
            $employee->add_notes = $request->add_notes;
            $employee->edit_notes = $request->edit_notes;
            $employee->view_notes = $request->view_notes;
            $employee->delete_notes = $request->delete_notes;

            $employee->Quote_all_access = $request->Quote_all_access ;
            $employee->add_Quote = $request->add_Quote;
            $employee->edit_Quote = $request->edit_Quote;
            $employee->view__Quote = $request->view__Quote;
            $employee->delete_Quote = $request->delete_Quote;

            $employee->Appointment_all_access = $request->Appointment_all_access;
            $employee->add_Appointment = $request->add_Appointment;
            $employee->edit_Appointment = $request->edit_Appointment;
            $employee->view_Appointment = $request->view_Appointment;
            $employee->delete_Appointment = $request->delete_Appointment;

            $employee->Complaint_all_access = $request->Complaint_all_access;
            $employee->add_Complaint = $request->add_Complaint;
            $employee->edit_Complaint = $request->edit_Complaint;
            $employee->view_Complaint = $request->view_Complaint;
            $employee->delete_Complaint = $request->delete_Complaint;

            $employee->task_all_access = $request->task_all_access;
            $employee->add_task = $request->add_task;
            $employee->edit_task = $request->edit_task;
            $employee->view_task = $request->view_task;
            $employee->delete_task = $request->delete_task;

            $employee->how_to_do_all_access = $request->how_to_do_all_access;
            $employee->add_how_to_do = $request->add_how_to_do;
            $employee->edit_how_to_do = $request->edit_how_to_do;
            $employee->view_how_to_do = $request->view_how_to_do;
            $employee->delete_how_to_do = $request->delete_how_to_do;

            $employee->Message_all_access = $request->Message_all_access;
            $employee->add_Message_small = $request->add_Message_small;
            $employee->edit__Message_small = $request->edit__Message_small;
            $employee->view_Message_small = $request->view_Message_small;
            $employee->delete_Message_small = $request->delete_Message_small;

            $employee->faq_all_access = $request->faq_all_access;
            $employee->add_faq = $request->add_faq;
            $employee->edit_faq = $request->edit_faq;
            $employee->view_faq = $request->view_faq;
            $employee->delete_faq = $request->delete_faq;

            //Federal
            $employee->federal_setup_all_access = $request->federal_setup_all_access;
            $employee->emp_add_federal_rights = $request->emp_add_federal_rights;
            $employee->emp_edit_federal_rights = $request->emp_edit_federal_rights;
            $employee->emp_view_federal_rights = $request->emp_view_federal_rights;
            $employee->emp_delete_federal_rights = $request->emp_delete_federal_rights;

            //State
            $employee->state_setup_all_access = $request->state_setup_all_access;
            $employee->emp_add_state_rights = $request->emp_add_state_rights;
            $employee->emp_edit_state_rights = $request->emp_edit_state_rights;
            $employee->emp_view_state_rights = $request->emp_view_state_rights;
            $employee->emp_delete_state_rights = $request->emp_delete_state_rights;
            
            $employee->insurance_all_accessInquiry = $request->insurance_all_accessInquiry;
            $employee->addInquiry = $request->addInquiry;
            $employee->editInquiry = $request->editInquiry;
            $employee->Inquiryviews = $request->Inquiryviews;
            $employee->Inquirydelete = $request->Inquirydelete;
            $employee->insurance_all_accessRegistration = $request->insurance_all_accessRegistration;
            $employee->addRegistration = $request->addRegistration;
            $employee->editRegistration = $request->editRegistration;
            $employee->Registrationviews = $request->Registrationviews;
            $employee->Registrationdelete = $request->Registrationdelete;
            $employee->insurance_Memberaccessmeminquiry = $request->insurance_Memberaccessmeminquiry;
            $employee->meminquiry_emp_rights_add = $request->meminquiry_emp_rights_add;
            $employee->meminquiry_emp_rights_edit = $request->meminquiry_emp_rights_edit;
            $employee->meminquiry_emp_rights_view = $request->meminquiry_emp_rights_view;
            $employee->insurance_MemberaccessmemRegistration = $request->insurance_MemberaccessmemRegistration;
            $employee->memRegistration_emp_rights_add = $request->memRegistration_emp_rights_add;
            $employee->memRegistration_emp_rights_edit = $request->memRegistration_emp_rights_edit;
            $employee->memRegistration_emp_rights_view = $request->memRegistration_emp_rights_view;
            $employee->sameasadminallrights = $request->sameasadminallrights;

            $employee->client_emp_rights_delete = $request->client_emp_rights_delete;
            $employee->meminquiry_emp_rights_delete = $request->meminquiry_emp_rights_delete;
            $employee->memRegistration_emp_rights_delete = $request->memRegistration_emp_rights_delete;

            $employee->rules_all_access1 = $request->rules_all_access1;
            $employee->emp_add_rules_rights = $request->emp_add_rules_rights;
            $employee->emp_edit_rules_rights = $request->emp_edit_rules_rights;
            $employee->emp_view_rules_rights = $request->emp_view_rules_rights;
            $employee->emp_delete_rules_rights = $request->emp_delete_rules_rights;

            $employee->accountcode_all_access = $request->accountcode_all_access;
            $employee->accountcode_add_access = $request->accountcode_add_access;
            $employee->accountcode_edit_access = $request->accountcode_edit_access;
            $employee->accountcode_view_access = $request->accountcode_view_access;
            $employee->accountcode_delete_access = $request->accountcode_delete_access;

             $employee->payment_all_access = $request->payment_all_access;
            $employee->payment_add_access = $request->payment_add_access;
            $employee->payment_edit_access = $request->payment_edit_access;
            $employee->payment_view_access = $request->payment_view_access;
            $employee->payment_delete_access = $request->payment_delete_access;

             $employee->receipt_all_access = $request->receipt_all_access;
            $employee->receipt_add_access = $request->receipt_add_access;
            $employee->receipt_edit_access = $request->receipt_edit_access;
            $employee->receipt_view_access = $request->receipt_view_access;
            $employee->receipt_delete_access = $request->receipt_delete_access;

            $employee->journal_all_access = $request->journal_all_access;
            $employee->journal_add_access = $request->journal_add_access;
            $employee->journal_edit_access = $request->journal_edit_access;
            $employee->journal_view_access = $request->journal_view_access;
            $employee->journal_delete_access = $request->journal_delete_access;

        }
        
        
       
        $employee->update();
        
        if($employee->update())
        {
            return redirect('Ganesh-Admin/employee/'.$id.'/edit?tab='.$tabtoredirect)->with('success','Employee update successfully');
            return response()->json([
                'status'     => 'success',
                'newopt'     => $employee->email]);
        }
        else
        {
            return response()->json([
            'status' => 'error']);
        }
            // return redirect('Ganesh-Admin/employee')->with('success','Your Employee Updated Successfully');
    }

    public function empwhlock($id)
    { 
        $user = DB::table('emp_wh')->where('id','=',$id)->first();
        $users = DB::table('emp_wh')->where('id','=',$id)->update(['locked' => '1']);
        return redirect()->route('employee.edit', $user->emp_id)->with('success','Your Record Locked Successfully');      
    }
    public function empwhunlock($id)
    {
        $user = DB::table('emp_wh')->where('id','=',$id)->first();
        $users = DB::table('emp_wh')->where('id','=',$id)->update(['locked' => '0']);
        return redirect()->route('employee.edit', $user->emp_id)->with('success','Your Record Unlocked Successfully');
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



    public function getbranch1(Request $request)
    {
        $data = Branch::select('branchname','city')->where('city',$request->id)->take(100)->get();
        return response()->json($data);  
    }

    public function employeedelete($id)
    { 
       $logoStatus = employee_review::findOrFail($id);
       employee_review::where('id',$id)->delete();
       return redirect('Ganesh-Admin/employee')->with('error','Your Record Deleted Successfully');
    }

    public function employeepay($id)
    { 
       $logoStatus = employee_pay_info::findOrFail($id);
       employee_pay_info::where('id',$id)->delete();
       return redirect('Ganesh-Admin/employee')->with('error','Your Record Deleted Successfully');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
    employee_admin::where('id',$id)->delete();
        return redirect(route('employee.index'))->with('error','Your Record Deleted Successfully');
    }
    
    public function emailValidation(Request $request)
    {
        $email= employee_admin::where('email',$request->email)->get()->first();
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
    public function editcoversationsheet(Request $request)
    {
        $returnValue = DB::table('conversation_sheet')->where('id',$request->id)->get()->toArray();
        return response()->json($returnValue);  
    }
    public function editcoversationsheetinli(Request $request)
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
    public function editcovObligee(Request $request)
    {
        $returnValue = DB::table('quote_address')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }

    /* public function deletecoversationsheet($id, $customerid)
    {

        DB::table('conversation_sheet')->where('id',$id)->delete();
        
        return redirect('Ganesh-Admin/customer/'.$customerid.'/edit?tab=9&active=1')->with('success','Your Record Deleted Successfully');
       
    } */

    /* public function deletecoversationsheet(Request $request ,$id)
    {
            $memberid = $request->customerid;
            dd($memberid);
       $coversation = DB::table('conversation_sheet')->where('id',$id)->delete();
        
        return redirect('Ganesh-Admin/customer/'.$memberid.'/edit?tab=9&active=1')->with('success','Your Record Deleted Successfully');
       
    } */

    public function deletecoversationsheet(Request $request, $id)
{
    $customerid = $request->customerid;

    DB::table('conversation_sheet')->where('id', $id)->delete();

    // Redirect with success message
    return redirect('Ganesh-Admin/customer/' . $customerid . '/edit?tab=9&active=1')
        ->with('success', 'Your Record Deleted Successfully');
}

public function deletecoversationsheetemp(Request $request, $id)
{
    $employeeuserid = $request->employeeuserid;
    DB::table('conversation_sheet')->where('id', $id)->delete();

    // Redirect with success message
    return redirect('Ganesh-Admin/employee/' . $employeeuserid . '/edit?tab=10&active=1')
        ->with('success', 'Your Record Deleted Successfully');
}

    
    public function addcoversationsheet(Request $request)
    {
        $requestData = $request->all();
        $date=$request->date;
        $day=$request->day;
        $time=$request->time;
        $othername=$request->othername;
        $withwhom=$request->withwhom;
        $type_user=$request->type_user_add ?? $request->type_user;

        if($request->employeeuserid!='')
        {
            $employeeuserid=$request->employeeuserid;    
        }
        else
        {
            $employeeuserid = null;
        }
        
        if($request->insurancecompanyid!='')
        {
            $insurancecompanyid=$request->insurancecompanyid;    
        }
        else
        {
            $insurancecompanyid = null;
        }
        
        if($request->customerid!='')
        {
            $customerid=$request->customerid;    
        }
        else
        {
            $customerid = null;
        }
      
        if($request->agentbrokerid!='')
        {
            $agentbrokerid=$request->agentbrokerid;    
        }
        else
        {
            $agentbrokerid = null;
        }
        
        $conrelatedname=$request->conrelatedname;
        $connotes=$request->connotes;
        
        $returnValue = DB::table('conversation_sheet')
        ->insert([ 
                   'creattiondate' => date('Y-m-d',strtotime($date)),
                   'day' => $day,
                   'time' =>$time,
                   'type_user' =>$type_user,
                   'employeeuserid' =>$employeeuserid,
                   'insurancecompanyid' =>$insurancecompanyid,
                   'customerid' =>$customerid,
                   'agentbrokerid' =>$agentbrokerid,
                   'conrelatedname' =>$conrelatedname,
                   'connotes' =>$connotes,
                   'othername' =>$othername,
                   'withwhom' =>$withwhom,
            ]);    
            
            if($type_user == 'EE-User')
        {
            $redirect_link = 'Ganesh-Admin/employee/'.$requestData['employeeuserid'].'/edit?tab=10&active=1';
               
        }   else if($type_user == 'Member')
        {
            $redirect_link = 'Ganesh-Admin/customer/'.$requestData['customerid'].'/edit?tab=9&active=1';
        }
        else  if($type_user == 'Agent/Agency')
        {
            $redirect_link = 'Ganesh-Admin/agent/'.$requestData['agentbrokerid'].'/edit?tab=9&active=1';
        }
        else{
            $redirect_link = 'Ganesh-Admin/agent/'.$requestData['agentbrokerid'].'/edit?tab=9&active=1';
        }

        return redirect($redirect_link)->with('success', 'Conversation sheet Added Successfully');
    }
       
       /*  if($returnValue){
            return redirect()->back()->with('success','Record Added Successfully');
        } */

    public function deletenotesheet(Request $request, $id)
    {

        $notecustomerid = $request->notecustomerid;

        $noteagentbrokerid = $request->noteagentbrokerid;

    // Delete the record    
    DB::table('notes_sheet')->where('id', $id)->delete();

    if($notecustomerid){

    return redirect('Ganesh-Admin/customer/' . $notecustomerid . '/edit?tab=8&active=2')->with('error', 'Your Record Deleted Successfully');

    }else{

        return redirect('Ganesh-Admin/agent/' . $noteagentbrokerid . '/edit?tab=8&active=2')->with('error', 'Your Record Deleted Successfully');

    }
    }

    public function deletenotesheetemp(Request $request, $id)
    {
        $noteemployeeuserid = $request->noteemployeeuserid;

    // Delete the record    
    DB::table('notes_sheet')->where('id', $id)->delete();

    // Redirect with success message
    return redirect('Ganesh-Admin/employee/' . $noteemployeeuserid . '/edit?tab=10&active=2')
        ->with('success', 'Your Record Deleted Successfully');

    }
    public function updatecoversationsheet(Request $request)
    {
/* dd($request->all());
exit(); */
         $requestData = $request->all();
//         echo"<pre>";print_r($requestData);die;
         $editData = [];
         $editData['id'] = $requestData['cs_id'];
        $editData['creattiondate'] = date('Y-m-d',strtotime($requestData['date']));
        $editData['day'] = $requestData['day'];
        $editData['time'] = $requestData['time'];
        $editData['conrelatedname'] = $requestData['edittype_user_edit_conversation'];
        $editData['conrelatedname'] = $requestData['conrelatedname'];
        $editData['othername'] = $requestData['othername'];
        $editData['withwhom'] = $requestData['withwhom'];
        $type_user = $requestData['edittype_user_edit_conversation'];
        if($requestData['edittype_user_edit_conversation'] == 'EE-User'){
            $editData['employeeuserid'] = $requestData['editemployeeuserid'];
        } elseif($requestData['edittype_user_edit_conversation'] == 'Insurance Company'){
            $editData['insurancecompanyid'] = $requestData['editinsurancecompanyid'];
        }elseif($requestData['edittype_user_edit_conversation'] == 'Member'){
            $editData['customerid'] = $requestData['editcustomerid'];
        }elseif($requestData['edittype_user_edit_conversation'] == 'Agent/Agency'){
            $editData['agentbrokerid'] = $requestData['editagentbrokerid'];
        }
        $editData['connotes'] = $requestData['connotes'];

        
          DB::table('conversation_sheet')->where('id', $editData['id'])->update($editData);
     
        if($type_user == 'EE-User')
        {
           
            $redirect_link = 'Ganesh-Admin/employee/'.$requestData['editemployeeuserid'].'/edit?tab=10&active=1';
           
        }
        else if($type_user == 'Insurance Company')
        {
            $redirect_link = 'Ganesh-Admin/insurance/'.$requestData['editinsurancecompanyid'].'/edit?tab=8&active=1';
        }
        
        else if($type_user == 'Member')
        {
            $redirect_link = 'Ganesh-Admin/customer/'.$requestData['editcustomerid'].'/edit?tab=9&active=1';
        }
        else  if($type_user == 'Agent/Agency')
        {
            $redirect_link = 'Ganesh-Admin/agent/'.$requestData['editagentbrokerid'].'/edit?tab=8&active=1';
        }else{
            $redirect_link = 'Ganesh-Admin/agent/'.$requestData['editagentbrokerid'].'/edit';
        }


        return redirect($redirect_link)->with('success', 'Conversation sheet Updated Successfully');
    }
    public function editnotesheet(Request $request)
    {
        $returnValue = DB::table('notes_sheet')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }
    public function updatenotesheet(Request $request)
    {
         $requestData = $request->all();
       //echo"<pre>";print_r($requestData);die;
        $editNoteData = [];
        $editNoteData['id'] = $requestData['edit_notes_id'];
        $editNoteData['creattiondate'] = date('Y-m-d',strtotime($requestData['notedate']));
        $editNoteData['noteday'] = $requestData['noteday'];
        $editNoteData['notetime'] = $requestData['notetime'];
        $editNoteData['notetype_user'] = $requestData['editnote_type_user_edit'];
        $type_user = $requestData['editnote_type_user_edit'];
        $editNoteData['noterelated'] = $requestData['noterelated'];
        $editNoteData['noteothername'] = $requestData['noteothername'];
        $editNoteData['withwhomnote'] = $requestData['withwhomnote'];
        if(isset($requestData['editnoteemployeeuserid']))
        {
               $editNoteData['noteemployeeuserid'] = $requestData['editnoteemployeeuserid'];
        }
        if(isset($requestData['editnoteinsurancecompanyid']))
        {
                $editNoteData['noteinsurancecompanyid'] = $requestData['editnoteinsurancecompanyid'];
        }
        if(isset($requestData['editnotecustomerid']))
        {
                 $editNoteData['notecustomerid'] = $requestData['editnotecustomerid'];
        }
       if(isset($requestData['editnoteagentbrokerid']))
        {
                 $editNoteData['noteagentbrokerid'] = $requestData['editnoteagentbrokerid'];
        }
       
        $editNoteData['notesrelatedcat'] = $requestData['notesrelatedcat'];
        $editNoteData['notes'] = $requestData['notes'];
       
         DB::table('notes_sheet')->where('id', $editNoteData['id'])->update($editNoteData);
         if($type_user == 'EE-User')
        {  
            
             $redirect_link = 'Ganesh-Admin/employee/'.$request->editnoteemployeeuserid.'/edit?tab=10&active=2';
           
        }
        else if($type_user == 'Insurance Company')
        {
           
            $redirect_link = 'Ganesh-Admin/insurance/'.$request->noteinsurancecompanyid.'/edit?tab=8&active=2';
        }
        else if($type_user == 'Member')
        {
            $redirect_link = 'Ganesh-Admin/customer/'. $request->editnotecustomerid.'/edit?tab=9&active=2';
        }
        else
        {
            $redirect_link = 'Ganesh-Admin/agent/'.$request->editnoteagentbrokerid.'/edit?tab=8&active=2';
        }
          return redirect($redirect_link)->with('success', 'Note Updated Successfully');
    }

  
public function updatecoversationsheetedit(Request $request)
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

            s3_upload($file, 'internal/Licensepdf', 's3', $filename);

            $editNoteData['licensename'] = $filename;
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
        $redirect_link = 'Ganesh-Admin/agent/' . $requestData['agent_id'] . '/edit?tab=6&active=2';
        return redirect($redirect_link)->with('success', 'Note Updated Successfully');

    } catch (\Exception $e) {
        return back()->with('error', 'Failed to update note: ' . $e->getMessage());
    }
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

    public function updateObligeeeditdetails(Request $request)
{

    $request->validate([
      
       
    ]);

    $Obligee_name = $request->Obligee_name;
    
    $id = $request->id;

    $updated = DB::table('quote_address')
        ->where('id', $id)
        ->update(['Obligee_name' => $Obligee_name]);
        
    if ($updated) {
        return response()->json(['message' => 'Successfully Updated', 'success' => true]);
    } else {
        return response()->json(['message' => 'Record not found or no changes made', 'success' => false], 404);
    }
}

    public function uniqueIDValidation(Request $request)
    {
//        print_r($request->all());die;
        $employee= employee_admin::where('employee_id',$request->employee_id)->get()->first();
        if(empty($request->id)){
            return response()->json($employee);  
        }
        else{
            if($request->id == $employee->id){
                $agent = 'Employee ID valid ';
                return response()->json($employee);  
            }
            else{
                $agent = "Employee ID is already used";
                return response()->json($employee);  
            }
        }
    }

    public function deleteEmployeeReview(Request $request){
        $id = $request->input('id');
        $employee_id = $request->input('employee_id');
        if($id != ''){
           employee_review::where('id',$id)->delete();
        }
       return redirect(route('employee.edit',['employee'=>$employee_id]))->with('success','Review Deleted Successfully');
    }
}
