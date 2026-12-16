<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\employee\employeeprofile;
use App\Models\Holiday;
use App\Models\employee_shareholder;
use App\Models\employee_pay_info;
use App\Models\Position;
use App\Models\employee_admin;
use App\Models\employee_review;
use App\Models\EmployeePersonalInfo;
use App\Models\EmployeeContactInfo;
use App\Models\taxstate;
use App\Models\Rules;
use App\Models\Team;
use App\Models\Employee;
use App\Models\Appointment_worktype;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->middleware('auth:employee');
    }

    public function index()
    {
        $total = employee_shareholder::sum('agent_per');
        
        $employeeID = Auth::user()->id;
        $team = Team::orderBy('team', 'asc')->get();
        $admin2 = employee_shareholder::where('employee_id',$employeeID)->get();
        
        $employeeDetail = employee_admin::select('*',
            DB::raw('(CASE WHEN status = "1" THEN "Active" '        
        . 'WHEN status = "0" THEN "In Active" '                    
        . 'END) AS status_text'))->where('id',$employeeID)->first();
        $position = Position::All(); 
      $branch  = DB::table('branches')->select('city')->groupBy('city')->get();
        $personalInfoData = EmployeePersonalInfo::where('employee_id',$employeeID)->get()->toArray();
        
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

        $contactInfoData = EmployeeContactInfo::where('employee_id',$employeeID)->get()->toArray();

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
        
        $payInfoData = employee_pay_info::where('employee_id',$employeeID)->get()->toArray();

        $pay_info['pay_method'] = '';
        $pay_info['pay_duration'] = '';
        $pay_info['pay_scale'] = '';
        $pay_info['effective_date'] = '';
        $pay_info['note'] = '';

        if(!empty($payInfoData)){
            $pay_info['pay_method'] = $payInfoData[0]['pay_method'];
            $pay_info['pay_duration'] = $payInfoData[0]['pay_frequency'];
            $pay_info['pay_scale'] = $payInfoData[0]['pay_scale'];
            $pay_info['effective_date'] = ($payInfoData[0]['effective_date'] != '') ? date('m-d-Y',strtotime($payInfoData[0]['effective_date'])) : '';
            $pay_info['note'] = $payInfoData[0]['note'];
        }

        $conversations = DB::table('conversation_sheet')->where('type_user','EE-User')->orderBy('id','desc')->get();
        $notes = DB::table('notes_sheet')->where('notetype_user','EE-User')->orderBy('id','desc')->get();
        $listemployeeuser = DB::table('employees')->where('fname','!=','')->where('lname','!=','')->orderBy('fname', 'ASC')->get();
        $customers = DB::table('customers')->get();
        $insuranceCompany = DB::table('insurancecompany')->get();
        $agentBroker = DB::table('agents')->get();
        $notesRelated = DB::table('notesrelateds')->get();
        $notesRelated1 = DB::table('notesrelateds')->get();

        $employee_review = employee_review::where('employee_id', $employeeID)->get()->toArray();
        $taxWhInfoDataLast = DB::table('emp_wh')->where('emp_id',$employeeID)->orderby('id','DESC')->first();
        $taxWhInfoData = DB::table('emp_wh')->where('emp_id',$employeeID)->get();
        if($taxWhInfoDataLast)
        {
            $taxWhInfoData = DB::table('emp_wh')->where('emp_id',$employeeID)->where('id','!=',$taxWhInfoDataLast->id)->get();
        }
        
        $taxWhInfoALLData = DB::table('emp_wh')->where('emp_id',$employeeID)->get();
        $employee_benefits = DB::table('employee_benefits')->where('emp_id',$employeeID)->first();
        $holiday = Holiday::orderBy('holiday_date')->get(); 
        $usa_holidays = Holiday::where('holiday_type','1')->orderBy('holiday_date','asc')->get();
        $india_holidays = Holiday::where('holiday_type','2')->orderBy('holiday_date','asc')->get();
        $world_holidays = Holiday::where('holiday_type','3')->orderBy('holiday_date','asc')->get();
        $work_type = Appointment_worktype::orderby('worktype','asc')->get();
        $user_id  = Auth::user()->id;
        $rules = Rules::All();
        $emp = Employee::where('id',$user_id)->first();
        $employee = Employee::where('id',$user_id)->first();

        return view('employee.employeeprofile',compact(['user_id','employee','emp','rules','holiday','usa_holidays','india_holidays','world_holidays','admin2','employeeDetail','total','personal_info','contact_info','pay_info','employee_review','position','branch','conversations','notes','listemployeeuser','insuranceCompany','customers','agentBroker','notesRelated','notesRelated1','taxWhInfoDataLast','taxWhInfoData','taxWhInfoALLData','employee_benefits','work_type','team']));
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
        
        $tabtoredirect = @$request->tabtoredirect;
        $employee = employee_admin::find(@$id);
        if($tabtoredirect == '1')
        {
            // General Information Data Save
            if($request->hasFile('photo'))
            {
                $file = $request->file('photo');
                $s3Path = s3_upload($file, 'internal/employeeimage');
                $filname = basename($s3Path);
            }  
            else
            {
                $filname = @$request->photo1;
            }
            $employee->company_name= @$request->company_name;
            $employee->business_name= @$request->business_name;
            $employee->company_address1= @$request->company_address1;
            $employee->company_address2= @$request->company_address2;
            $employee->company_city= @$request->company_city;
            $employee->company_state= @$request->company_state;
            $employee->company_zip= @$request->company_zip;
            $employee->company_telphone= @$request->company_telphone;
            $employee->company_tel_type= @$request->company_tel_type;
            $employee->company_tel_ext= @$request->company_tel_ext;
            $employee->company_fax= @$request->company_fax;
            $employee->company_website= @$request->company_website;
            $employee->company_email= @$request->company_email;
            $employee->fname= @$request->fname;
            $employee->mname= @$request->mname;
            $employee->lname= @$request->lname;
            $employee->address1= @$request->address1;
            $employee->address2= @$request->address2;
            $employee->city= @$request->city;
            $employee->state= @$request->state;
            $employee->zip= @$request->zip;
            $employee->telephone1= @$request->telephone1;
            $employee->telephone2= @$request->telephone2;
            $employee->telephone_type1= @$request->telephone_type1;
            $employee->telephone_type2= @$request->telephone_type2;
            $employee->ext1= @$request->ext1;
            $employee->ext2= @$request->ext2;
            $employee->email= @$request->email;
            $employee->fax= @$request->fax;
            $employee->uname  = @$request->email;
            $employee->photo= @$filname;
            
            $employee->nametype= @$request->typename;
            $employee->fname= @$request->fname;
            $employee->mname= @$request->mname;
            $employee->lname= @@$request->lname;

            $employee->address1= @$request->address1;
            $employee->address2= @$request->address2;
            $employee->city= @$request->city;
            $employee->state= @$request->state;
            $employee->country= @$request->country;
            $employee->telephone1= @$request->telephone1;
            $employee->telephone2= @$request->telephone2;
            $employee->ext1= @$request->ext1;
            $employee->ext2= @$request->ext2;
            $employee->telephone_type1= @$request->telephone_type1;
            $employee->telephone_type2= @$request->telephone_type2;
        }
        else if($tabtoredirect == '2')
        {
            // Personal Information Data Save
            $personalInfoData = @$request->personal_info;
            $personal_info = array();
            $personal_info['employee_id'] = @$id;
            $personal_info['gender'] = @$personalInfoData['gender'];
            $personal_info['marital_status'] = @$personalInfoData['marital_status'];
            $personal_info['dob'] = ($personalInfoData['dob'] != '') ? date('Y-m-d',strtotime($personalInfoData['dob'])) : null;
            $personal_info['languages'] = isset($personalInfoData['languages']) ? implode(',',$personalInfoData['languages']) : '';
            $personal_info['proof_1'] = @$personalInfoData['proof_1'];
            
            $personal_info['proof_2'] = @$personalInfoData['proof_2'];
            
            
            $personal_info['type_of_agreement'] = @$personalInfoData['type_of_agreement'];
                    
            if(isset($request->personal_info['proof_1_doc']) && !empty($request->personal_info['proof_1_doc'])){
                $s3Path = s3_upload($request->personal_info['proof_1_doc'], 'internal/employeeimage');
                $personal_info['proof_1_doc'] = basename($s3Path);
            }else{
                $personal_info['proof_1_doc'] = $personalInfoData['proof_1_doc_old'];
            }

            if(isset($request->personal_info['proof_2_doc']) && !empty($request->personal_info['proof_2_doc'])){
                $s3Path = s3_upload($request->personal_info['proof_2_doc'], 'internal/employeeimage');
                $personal_info['proof_2_doc'] = basename($s3Path);
            }else{
                $personal_info['proof_2_doc'] = $personalInfoData['proof_2_doc_old'];
            }

            if(isset($request->personal_info['resume_doc']) && !empty($request->personal_info['resume_doc'])){
                $s3Path = s3_upload($request->personal_info['resume_doc'], 'internal/employeeimage');
                $personal_info['resume_doc'] = basename($s3Path);
            }else{
                $personal_info['resume_doc'] = $personalInfoData['resume_doc_old'];
            }

            if(isset($request->personal_info['agreement_doc']) && !empty($request->personal_info['agreement_doc'])){
                $s3Path = s3_upload($request->personal_info['agreement_doc'], 'internal/employeeimage');
                $personal_info['agreement_doc'] = basename($s3Path);
            }else{
                $personal_info['agreement_doc'] = $personalInfoData['agreement_doc_old'];
            }

            EmployeePersonalInfo::updateOrCreate(['employee_id' => $id],$personal_info);
            //save contact information code start        
            $contactInfoData = $request->contact_info;

            $contact_info = array();
            $contact_info['employee_id'] = @$id;
            $contact_info['first_name'] = @$contactInfoData['first_name'];
            $contact_info['middle_name'] = @$contactInfoData['middle_name'];
            $contact_info['last_name'] = @$contactInfoData['last_name'];
            $contact_info['address1'] = @$contactInfoData['address1'];
            $contact_info['address2'] = @$contactInfoData['address2'];
            $contact_info['city'] = @$contactInfoData['city'];
            $contact_info['state'] = @$contactInfoData['state'];
            $contact_info['zipcode'] = @$contactInfoData['zipcode'];
            $contact_info['telephone1'] = @$contactInfoData['telephone1'];
            $contact_info['teletype1'] = @$contactInfoData['teletype1'];
            $contact_info['ext1'] = @$contactInfoData['ext1'];
            $contact_info['telephone2'] = @$contactInfoData['telephone2'];
            $contact_info['teletype2'] = @$contactInfoData['teletype2'];
            $contact_info['ext2'] = @$contactInfoData['ext2'];
            $contact_info['fax'] = @$contactInfoData['fax'];
            $contact_info['email'] = @$contactInfoData['email'];
            $contact_info['relationship'] = @$contactInfoData['relationship'];
            $contact_info['notes'] = @$contactInfoData['notes'];

            EmployeeContactInfo::updateOrCreate(['employee_id' => $id],$contact_info);
            //save contact informatoin code end
        }
        else if($tabtoredirect == '3')
        {
        
            $employee =employeeprofile::find($id);
          $alldata=$request->all();

          $val='1';
          $id=$id;
          $passwordhistroy=$alldata['newpassword'];
          $date = new \DateTime();
         $date->modify('-3 years');
          $threeYearsAgo = $date->format('Y-m-d');
         $results = DB::table('password_history')
             ->select('id')
             ->where('type', $val)
             ->where('user_id', $id)
             ->where('password','=',$passwordhistroy)
             ->where('changed_at', '>', $threeYearsAgo)
             ->get();

             $employee->password  = bcrypt($request->newpassword);
            $employee->reset = @$request->reset_days;
            $employee->resetdate = date('Y-m-d',strtotime($request->resetdate));
            $employee->question1  = @$request->que1;
            $employee->answer1  = @$request->ans1;
            $employee->question2  = @$request->que2;
            $employee->answer2  = @$request->ans2;
            $employee->question3  = @$request->que3;
            $employee->answer3  = @$request->ans3;
             $employee->update();

            $today = date('Y-m-d');
            DB::table('password_history')->insert([
                'type' => '1',
                'user_id' =>$id,
                'password' => $request->newpassword, 
                'changed_at' =>$today
            ]);
         if(count($results)>0)
         {
            return redirect('employee/employeeprofile?tab='.$tabtoredirect)->with('success', 'The password cannot be one of your last three passwords');
         }else{
            /* $employee->npassword = @$request->newpassword; */
            
            $employee->password  = bcrypt($request->newpassword);
            $employee->reset = @$request->reset_days;
            $employee->resetdate = date('Y-m-d',strtotime($request->resetdate));
            $employee->question1  = @$request->que1;
            $employee->answer1  = @$request->ans1;
            $employee->question2  = @$request->que2;
            $employee->answer2  = @$request->ans2;
            $employee->question3  = @$request->que3;
            $employee->answer3  = @$request->ans3;
            

            $today = date('Y-m-d');
            DB::table('password_history')->insert([
                'type' => '1',
                'user_id' =>$id,
                'password' => $request->newpassword, 
                'changed_at' =>$today
            ]);
            
         }
            $employee->reset = @$request->reset_days;
            $employee->resetdate = date('m-d-Y',strtotime($request->reset_date)); 
        }
        else if($tabtoredirect == '7')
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
            /* dd($taxWhInfoDataLast);
            exit(); */
            $fed_id = $request->year_wh;
            $fillingstatus = $request->fillingstatus;
            $fed_claim = $request->fed_claim;
            $fed_wh = $request->fed_wh;
            $st_claim = $request->st_claim;
            $st_wh = $request->st_wh;
            $local_claim = $request->local_claims;
            $local_wh = $request->local_wh;
            if(isset($request->tax_file) && $request->tax_file!=''){
                $s3Path = s3_upload($request->tax_file, 'public_main/employee_taxwithhold');
                $tax_file = basename($s3Path);
            }
            else
            {
                if($taxWhInfoDataLast)
                {
                    $tax_file=$taxWhInfoDataLast->tax_file;
                }
                else
                {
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
                        'emp_id'       => $id,
                        'year_wh'      => $fed_id,
                        'fillingstatus'=> $fillingstatus,
                        'fed_claim'    => $fed_claim,
                        'fed_wh'       => $fed_wh,
                        'st_claim'     => $st_claim,
                        'st_wh'        => $st_wh,
                        'local_claims' => $local_claim,
                        'local_wh'     => $local_wh,
                        'tax_file'     => $tax_file,
                        'locked'       => '0',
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
        else if($tabtoredirect == '13')
        {
            echo "personal";
            exit();
            if($file = $request->hasFile('pfid1'))
            {
                $file = $request->file('pfid1') ;
                $destinationPath = storage_path().'/employeeProof1/' ;
                if(!is_dir($destinationPath)){
                /* Directory does not exist, so lets create it. */
                    mkdir($destinationPath, 0755, TRUE);
                }
                $filename1 = $request->pfid1->getClientOriginalName();
                $file->move($destinationPath,$filename1);
                $url = asset('storage/employeeProof1/'.$filename1);
                    $filname1 = "$url";
            } 
            else
            {
            $filname1 = $request->pfid12;
            }

            if($file = $request->hasFile('pfid2'))
            {
                $file = $request->file('pfid2') ;
                $destinationPath = storage_path().'/employeeProof2/' ;
                if(!is_dir($destinationPath)){
                /* Directory does not exist, so lets create it. */
                    mkdir($destinationPath, 0755, TRUE);
                }
                $filename2 = $request->pfid2->getClientOriginalName();
                $file->move($destinationPath,$filename2);
                $url = asset('storage/employeeProof2/'.$filename2);
                    $filename2 = "$url";
            } 
            else
            {
            $filename2 = $request->pfid22;
            }

            if($file = $request->hasFile('agreement'))
            {
                $file = $request->file('agreement') ;
                $destinationPath = storage_path().'/agreement/' ;
                if(!is_dir($destinationPath)){
                /* Directory does not exist, so lets create it. */
                    mkdir($destinationPath, 0755, TRUE);
                }
                $agreement1 = $request->agreement->getClientOriginalName();
                $file->move($destinationPath,$agreement1);
                $url = asset('storage/agreement/'.$agreement1);
                    $agreement1 = "$url"; 
            } 
            else
            {
                $agreement1 = $request->agreement_1;
            }

            if($file = $request->hasFile('resume'))
            {
                $file = $request->file('resume') ;
                $destinationPath = storage_path().'/resumes/' ;
                if(!is_dir($destinationPath)){
                /* Directory does not exist, so lets create it. */
                    mkdir($destinationPath, 0755, TRUE);
                }
                $resume1 = $request->agreement->getClientOriginalName();
                $file->move($destinationPath,$resume1);
                $url = asset('storage/resumes/'.$resume1);
                    $resume1 = "$url";
            } 
            else
            {
                $resume1= $request->resume_1;
            }  
            $employee->gender= $request->gender;
            $employee->marital= $request->marital;
            $employee->month= $request->month;
            $employee->day= $request->day;
            $employee->year= $request->year;
            $employee->pf1= $request->pf1;
            $employee->pfid1= $filname1;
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
                    
            if(isset($request->personal_info['proof_1_doc']) && !empty($request->personal_info['proof_1_doc'])){
                $s3Path = s3_upload($request->personal_info['proof_1_doc'], 'internal/employeeimage');
                $personal_info['proof_1_doc'] = basename($s3Path);
            }else{
                $personal_info['proof_1_doc'] = $personalInfoData['proof_1_doc_old'];
            }

            if(isset($request->personal_info['proof_2_doc']) && !empty($request->personal_info['proof_2_doc'])){
                $s3Path = s3_upload($request->personal_info['proof_2_doc'], 'internal/employeeimage');
                $personal_info['proof_2_doc'] = basename($s3Path);
            }else{
                $personal_info['proof_2_doc'] = $personalInfoData['proof_2_doc_old'];
            }

            if(isset($request->personal_info['resume_doc']) && !empty($request->personal_info['resume_doc'])){
                $s3Path = s3_upload($request->personal_info['resume_doc'], 'internal/employeeimage');
                $personal_info['resume_doc'] = basename($s3Path);
            }else{
                $personal_info['resume_doc'] = $personalInfoData['resume_doc_old'];
            }

            if(isset($request->personal_info['agreement_doc']) && !empty($request->personal_info['agreement_doc'])){
                $s3Path = s3_upload($request->personal_info['agreement_doc'], 'internal/employeeimage');
                $personal_info['agreement_doc'] = basename($s3Path);
            }else{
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
        else if($tabtoredirect == '4')
        {
            // Formation Information Data Save
            $employee->state_of_formation= @$request->state_of_formation;
            $employee->formation_legalname= @$request->formation_legalname;
            $employee->contact_number= @$request->contact_number;
            $employee->agent_fname = @$request->agent_fname;
            $employee->agent_mname  = @$request->agent_mname;
            $employee->agent_lname = @$request->agent_lname;
            $agent_fname1 = @$request->agent_fname1;
            $agent_mname1= @$request->agent_mname1;
            $agent_lname1= @$request->agent_lname1;
            $agent_position= @$request->agent_position;
            $agent_position2=@$request->agent_position1;
            $agent_per=@$request->agent_per;
            $effective_date=@$request->effective_date;
            $conid=@$request->conid;
            $total =@$request->total;
            $i = 0;
            if(!empty($agent_fname1))
            {
                $info = employee_shareholder::where('employee_id', '=', $id)->first();
                foreach($agent_fname1 as $post)
                { 
                    $conid1 =$conid[$i];
                    $agent_fname11 = @$agent_fname1[$i];
                    $agent_mname11 = @$agent_mname1[$i];
                    $agent_lname11 = @$agent_lname1[$i];
                    $agent_position1 = @$agent_position[$i];
                    $agent_position11 = @$agent_position2;
                    $agent_per1 = @$agent_per[$i];
                    $effective_date1 = @$effective_date[$i];
                    $total1 = @$total;  
                    $i++; 
                    
                    $insert2 = DB::table('employee_shareholder')->insert([
                            'agent_fname1'    => $agent_fname11,
                            'agent_mname1'    => $agent_mname11,
                            'agent_lname1'    => $agent_lname11,
                            'agent_position'  => $agent_position1,
                            'agent_position1' => $agent_position11,
                            'total'           => $total1,
                            'employee_id'     => $id,
                            'agent_per'       => $agent_per1,
                            'effective_date'  => $effective_date1,
                            'updated_at'      => date('y-m-d H:i:s'),
                        ]);                    
                    if(empty($conid))
                    {
                    }
                    else
                    {
                        $affectedRows = employee_shareholder::where('id', '=', $conid1)->delete();
                        $affectedRows = employee_shareholder::where('agent_fname1', '=', '')->delete();
                    }
                }
            }
        }
        /* else if($tabtoredirect == '7')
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
        } */
        else if($tabtoredirect == '5')
        {
            // Federal Data Save
            $employee->federal_id  = @$request->federal_id;
            $employee->type_form = @$request->type_form;
            $employee->due_date = @$request->due_date;
        }
        else if($tabtoredirect == '6')
        {
            // Hiring Information Data Save
            $employee->hiremonth= $request->hiremonth;
            $employee->termimonth= $request->termimonth;
            $employee->tnote= @$request->tnote;
            $employee->rehiremonth= @$request->rehiremonth;
            $employee->rehireday= @$request->rehireday;
            $employee->rehireyear= @$request->rehireyear;        
            $employee->rh_note = @$request->rh_note;
            $employee->branch_city= @$request->branch_city;
            $employee->branch_name= @$request->branch_name;
            $employee->position= @$request->position;
            $employee->super = $request->super;
            $employee->note= @$request->note;
        }
        else if($tabtoredirect == '11')
        {
            $employee->work_type = isset($request->work_type) ? implode(',', $request->work_type) : '';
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
        else if($tabtoredirect == '8')
        {
            $employee->question3 = @$request->question3;
        } 
        
        else if($tabtoredirect == '10')
        {
            
            if(isset($request->terms)){
                if($request->terms=='2')
                
                {
                
                 $rules ='2';   
                
                }
                else
                
                {
                
                 $rules ='1';   
                
                
                }
                }
                
                
                if(isset($request->terms3)){
                if($request->terms3=='3')
                
                {
                
                 $rules3 ='3';   
                $rulesdate3 =  now()->format('F-d-Y');
                }
                
                else
                
                {
                
                 $rules3 ='1';   
                 $rulesdate3 =  $request->rulesdate3;
                
                }
                }
                
                if(isset($request->terms4)){
                if($request->terms4=='4')
                
                {
                
                 $rules4 ='4';   
                $rulesdate4 =  now()->format('F-d-Y');
                }
                
                else
                
                {
                
                 $rules4 ='1';   
                 $rulesdate4 =  $request->rulesdate4;
                
                }
                }
                
                if(isset($request->terms5)){
                if($request->terms5=='5')
                
                {
                
                 $rules5 ='5';   
                $rulesdate5 =  now()->format('F-d-Y');
                }
                
                else
                
                {
                
                 $rules5 ='1';   
                 $rulesdate5 =  $request->rulesdate5;
                
                }
                }
                
                if(isset($request->terms6)){
                if($request->terms6=='6')
                {
                 $rules6 ='6';   
                $rulesdate6 =  now()->format('F-d-Y');
                }
                else
                {
                
                 $rules6 ='1';   
                 $rulesdate6 =  $request->rulesdate6;
                }
                }
                
                if(isset($request->terms22)){
                if($request->terms22=='22')
                {
                 $rules22 ='22';   
                $rulesdate22 =  now()->format('F-d-Y');
                }
                else
                {
                
                 $rules22 ='1';   
                 $rulesdate22 =  $request->rulesdate22;
                }
                }
                if(isset($request->terms33)){
                if($request->terms33=='33')
                {
                 $rules33 ='33';   
                $rulesdate33 =  now()->format('F-d-Y');
                }
                else
                {
                
                 $rules33 ='1';   
                 $rulesdate33 =  $request->rulesdate33;
                }
                }
                if(isset($request->terms44)){
                if($request->terms44=='44')
                {
                 $rules44 ='44';   
                $rulesdate44 =  now()->format('F-d-Y');
                }
                else
                {
                
                 $rules44 ='1';   
                 $rulesdate44 =  $request->rulesdate44;
                }
                }
                if(isset($request->terms55)){
                if($request->terms55=='55')
                {
                 $rules55 ='55';   
                $rulesdate55 =  now()->format('F-d-Y');
                }
                else
                {
                
                 $rules55 ='1';   
                 $rulesdate55 =  $request->rulesdate55;
                }
                }
                if(isset($request->terms66)){
                if($request->terms66=='66')
                {
                 $rules66 ='66';   
                $rulesdate66 =  now()->format('F-d-Y');
                }
                else
                {
                
                 $rules66 ='1';   
                 $rulesdate66 =  $request->rulesdate66;
                }
                }
                
                $user_id = Auth::user()->id;
                
                /* $reset = $request->reset;
               
                $enddate = date('Y-m-d', strtotime("+$reset days"));
    
                $startdate = date('Y-m-d');  */
    
                $employee= Employee::find($user_id);  
                
                if(isset($request->work_type) && $request->work_type != ''){
                    $employee->work_type = implode(',', $request->work_type);    
                    }
                    
/*                 $employee->employee_id = $request->employee_id;
 */    
                    if (isset($rules)) {
                    $employee->read = $rules;
                }
                    if (isset($rules3)) {
                    $employee->read3 = $rules3;
                }
                if (isset($rules4)) {
                    $employee->read4 = $rules4;
                }
                if (isset($rules5)) {
                    $employee->read5 = $rules5;
                }
                if (isset($rules6)) {
                    $employee->read6 = $rules6;
                }
    
                $employee->rulesdate = $request->rulesdate;
                if (isset($rulesdate3)) {
                $employee->rulesdate3 = $rulesdate3;
                }
                if (isset($rulesdate4)) {
                $employee->rulesdate4 = $rulesdate4;
                }
                if (isset($rulesdate5)) {
                $employee->rulesdate5 = $rulesdate5;
                }
                if (isset($rulesdate6)) {
                $employee->rulesdate6 = $rulesdate6;
                }
    
                if (isset($rules22)) {
                    $employee->read22 = $rules22;
                }
                    if (isset($rules33)) {
                    $employee->read33 = $rules33;
                }
                if (isset($rules44)) {
                    $employee->read44 = $rules44;
                }
                if (isset($rules55)) {
                    $employee->read55 = $rules55;
                }
                if (isset($rules66)) {
                    $employee->read66 = $rules66;
                }
        
                if (isset($rulesdate22)) {
                $employee->rulesdate22 = $rulesdate22;
                }
                if (isset($rulesdate33)) {
                $employee->rulesdate33 = $rulesdate33;
                }
                if (isset($rulesdate44)) {
                $employee->rulesdate44 = $rulesdate44;
                }
                if (isset($rulesdate55)) {
                $employee->rulesdate55 = $rulesdate55;
                }
                if (isset($rulesdate66)) {
                $employee->rulesdate66 = $rulesdate66;
                }
        } 
        $employee->update();
        
        return redirect('employee/employeeprofile?tab='.$tabtoredirect)->with('success','Successfully Update Profile');
    }

    public function updatedetails(Request $request, $id)
    {
    
        // echo $id;
        // echo "<pre>"; print_r($request->all());die;
        //save personal information code start

        $today = date('Y-m-d');
        DB::table('password_history')->insert([
            'type' => '1',
            'user_id' => $id,
            'password' => @$request->newpassword, 
            'changed_at' =>$today
        ]);
        
        $personalInfoData = $request->all();
        $personal_info = array();
// echo "<pre>"; print_r($personalInfoData);die;
        $personal_info['employee_id'] = @$id;
        $personal_info['gender'] = @$personalInfoData['gender'];
        $personal_info['marital_status'] = @$personalInfoData['marital'];
        $personal_info['dob'] = ($personalInfoData['dob'] != '') ? date('Y-m-d',strtotime($personalInfoData['dob'])) : null;
        $personal_info['proof_1'] = @$personalInfoData['pf1'];
        
        $personal_info['proof_2'] = @$personalInfoData['pf2'];
        
        
                
        if(isset($request->personal_info['pfid1']) && !empty($request->personal_info['pfid1'])){
            $s3Path = s3_upload($request->personal_info['pfid1'], 'internal/employeeimage');
            $personal_info['pfid1'] = basename($s3Path);
        }

        if(isset($request->personal_info['pfid2']) && !empty($request->personal_info['pfid2'])){
            $s3Path = s3_upload($request->personal_info['pfid2'], 'internal/employeeimage');
            $personal_info['pfid2'] = basename($s3Path);
        }

        EmployeePersonalInfo::updateOrCreate(['employee_id' => $id],$personal_info);
        //save personal information code end
        // print_r($request->all());exit;
        //save contact information code start        
        $contactInfoData = $request->all();

        $contact_info = array();
        $contact_info['employee_id'] = @$id;
        $contact_info['first_name'] = @$contactInfoData['firstName_1'];
        $contact_info['middle_name'] = @$contactInfoData['middleName_1'];
        $contact_info['last_name'] = @$contactInfoData['lastName_1'];
        $contact_info['address1'] = @$contactInfoData['address11'];
        $contact_info['city'] = @$contactInfoData['ecity'];
        if(isset($contactInfoData['estate']))
        {
            $contact_info['state'] = @$contactInfoData['estate'];
        }
        
        $contact_info['zipcode'] = @$contactInfoData['ezipcode'];
        $contact_info['telephone1'] = @$contactInfoData['etelephone1'];
        $contact_info['teletype1'] = @$contactInfoData['eteletype1'];
        $contact_info['ext1'] = @$contactInfoData['eext1'];
        if(isset($contactInfoData['etelephone2']))
        {
            $contact_info['telephone2'] = @$contactInfoData['etelephone2'];
        }
        if(isset($contactInfoData['eteletype2']))
        {
            $contact_info['teletype2'] = @$contactInfoData['eteletype2'];
        }
        if(isset($contactInfoData['eext2']))
        {
            $contact_info['ext2'] = @$contactInfoData['eext2'];
        }
        $contact_info['relationship'] = @$contactInfoData['relation'];
        $contact_info['notes'] = @$contactInfoData['comments1'];

        EmployeeContactInfo::updateOrCreate(['employee_id' => $id],$contact_info);
        //save contact informatoin code end

        $employee = employee_admin::find($id);
        $employee->fname= @$request->firstName;
        $employee->mname= @$request->middleName;
        $employee->lname= @$request->lastName;
        $employee->address1= @$request->address1;
        $employee->address2= @$request->address2;
        $employee->city= @$request->city;
        $employee->state= @$request->stateId;
        $employee->zip= @$request->zip;
        $employee->telephone1= @$request->telephoneNo1;
        $employee->telephone2= @$request->telephoneNo2;
        $employee->telephone_type1= @$request->telephoneNo1Type;
        $employee->telephone_type2= @$request->telephoneNo2Type;
        $employee->ext1= @$request->ext1;
        $employee->ext2= @$request->ext2;
        $employee->email= @$request->email;
        $employee->uname  = @$request->email;
        if($request->hasFile('photo'))
        {
            $file = $request->file('photo');
            $s3Path = s3_upload($file, 'internal/employeeimage');
            $employee->photo = basename($s3Path);
        }  
        $employee->note= @$request->comments1;
        $employee->reset = @$request->reset;
        $employee->resetdate = date('Y-m-d',strtotime($request->reset_date));
        //save hire information end

        if(!empty($request->newpassword))
        {
            $employee->npassword = @$request->newpassword;
            $employee->password  = bcrypt($request->newpassword);
        }

        $employee->question1  = @$request->question1;
        $employee->answer1  = @$request->answer1;
        $employee->question2  = @$request->question2;
        $employee->answer2  = @$request->answer2;
        $employee->question3  = @$request->question3;
        $employee->answer3  = @$request->answer3;
        $employee->first_login = '1';

        $employee->update();
        
        return redirect('employee/employeedashboard')->with('success','Successfully Updated Information!');
    }

    public function employeedelete($id)
    { 
       $logoStatus = employee_shareholder::findOrFail($id);
       employee_shareholder::where('id',$id)->delete();
       return redirect('employee/employeeprofile')->with('error','Delete Your Record');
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

    public function updatecoversationsheet1(Request $request)
    {
         $requestData = $request->all();
//         echo"<pre>";print_r($requestData);die;
         $editData = [];
         $editData['id'] = $requestData['cs_id'];
        $editData['creattiondate'] = date('Y-m-d',strtotime($requestData['date']));
        $editData['day'] = $requestData['day'];
        $editData['time'] = $requestData['time'];
        $editData['conrelatedname'] = $requestData['edittype_user_edit_conversation'];
        $editData['conrelatedname'] = $requestData['conrelatedname'];
        $editData['withwhom'] = $requestData['withwhom'];
        $editData['othername'] = $requestData['othername'];
        $type_user = $requestData['edittype_user_edit_conversation'];
        /* if($requestData['edittype_user_edit_conversation'] == 'EE-User'){
            $editData['employeeuserid'] = $requestData['editemployeeuserid'];
        } elseif($requestData['edittype_user_edit_conversation'] == 'Insurance Company'){
            $editData['insurancecompanyid'] = $requestData['editinsurancecompanyid'];
        }elseif($requestData['edittype_user_edit_conversation'] == 'Customer'){
            $editData['customerid'] = $requestData['editcustomerid'];
        }elseif($requestData['edittype_user_edit_conversation'] == 'Agent/Agency'){
            $editData['agentbrokerid'] = $requestData['editagentbrokerid'];
        } */
        if ($type_user == 'EE-User') {
            $editData['employeeuserid'] = $requestData['editemployeeuserid'];
        } elseif ($type_user == 'Insurance Company') {
            $editData['insurancecompanyid'] = $requestData['editinsurancecompanyid'];
        } elseif ($type_user == 'Customer') {
            $editData['customerid'] = $requestData['editcustomerid'];
        } elseif ($type_user == 'Agent/Agency') {
            $editData['agentbrokerid'] = $requestData['editagentbrokerid'];
        }
        // $editData['condescription'] = $requestData['condescription'];
        $editData['connotes'] = $requestData['connotes'];
        

          DB::table('conversation_sheet')->where('id', $editData['id'])->update($editData);
        if($type_user == 'EE-User')
        {
            /* return redirect()->back()->with('success','Record Update Successfully');  */
            $redirect_link = 'employee/employeeprofile?tab=12&active=1';
           
        }
        else if($type_user == 'Insurance Company')
        {
            $redirect_link = 'employee/insurance/'.$requestData['editinsurancecompanyid'].'/edit?tab=8&active=1';
        }
        else if($type_user == 'Customer')
        {
            $redirect_link = 'employee/customer/'.$requestData['editcustomerid'].'/edit?tab=9&active=1';
        }
        else
        {
            $redirect_link = 'employee/agent/'.$requestData['editagentbrokerid'].'/edit?tab=8&active=1';
        }
        return redirect($redirect_link)->with('success', 'Conversation sheet Updated Successfully');
    }
     public function updatenotesheet1(Request $request)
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
        $editNoteData['noteemployeeuserid'] = $requestData['editnoteemployeeuserid'];
        $editNoteData['noteinsurancecompanyid'] = $requestData['editnoteinsurancecompanyid'];
        $editNoteData['notecustomerid'] = $requestData['editnotecustomerid'];
        $editNoteData['noteagentbrokerid'] = $requestData['editnoteagentbrokerid'];
        $editNoteData['notesrelatedcat'] = $requestData['notesrelatedcat'];
        $editNoteData['notes'] = $requestData['notes'];
        $editNoteData['withwhomnote'] = $requestData['withwhomnote'];
        $editNoteData['noteothername'] = $requestData['noteothername'];
       
         DB::table('notes_sheet')->where('id', $editNoteData['id'])->update($editNoteData);
         if($type_user == 'EE-User')
        {  
             $redirect_link = 'employee/employeeprofile?tab=12&active=2';
        }
        else if($type_user == 'Insurance Company')
        {
           
            $redirect_link = 'Ganesh-Admin/insurance/'.$requestData['noteinsurancecompanyid'].'/edit?tab=8&active=2';
        }
        else if($type_user == 'Customer')
        {
            $redirect_link = 'Ganesh-Admin/customer/'.$requestData['editnotecustomerid'].'/edit?tab=9&active=2';
        }
        else
        {
            $redirect_link = 'Ganesh-Admin/agent/'.$requestData['editnoteagentbrokerid'].'/edit?tab=8&active=2';
        }
          return redirect($redirect_link)->with('success', 'Note Updated Successfully');
    }
     public function getcountycode2emp(Request $request)
    {
       
        $data = taxstate::select('countycode','id')->where('county',$request->id)->take(1000)->get();
        return response()->json($data);  

    }

    public function deleteEmployeeRevieew(Request $request){
        $id = $request->input('id');
        $employee_id = $request->input('employee_id');
        if($id != ''){
           employee_review::where('id',$id)->delete();
           $redirect_link = 'employee/employeeprofile?tab=7';
        }
        return redirect($redirect_link)->with('success','Review Deleted Successfully');
    }

    public function geteTrainingdataemp(Request $request)
    {
      $documentRow = DB::table('training')->select('training.*')->where('id',$request->id)->first();
        return response()->json($documentRow);
    }
    public function eupdatetraining(Request $request)
    {
      DB::table('training')->where('id', $request->TrainingID)->update(array('confirm_status' => $request->confirm)); 
      return redirect('employee/employeeprofile?tab=12')->with('success','Record Updated Successfully');
    } 

    public function deletecoversationsheetemp(Request $request, $id)
    {
        
        DB::table('conversation_sheet')->where('id',$id)->delete();
   
        return response()->json([
            'success' => true,
            'redirect_url' => url('employee/employeeprofile?tab=12&active=1'),
            'message' => 'Coversation sheet deleted successfully.'
        ]);
    }

    
    public function deletenotesheetemp($id)
    {
        $notes = DB::table('notes_sheet')->where('id',$id)->first();
        DB::table('notes_sheet')->where('id',$id)->delete();
        return response()->json([
            'success' => true,
            'redirect_url' => url('employee/employeeprofile?tab=12&active=2'),
            'message' => 'Notes deleted successfully.'
        ]);
    }

}