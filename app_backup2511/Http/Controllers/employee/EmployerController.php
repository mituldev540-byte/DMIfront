<?php
namespace App\Http\Controllers\employee;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Fscemployee;
use Illuminate\Http\Request;
use App\Models\Position;
use App\Models\Branch;
use App\Models\Rules;
use App\User;
use View;
use Validator;
use Redirect;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Hash;
use Mail;
use App\Models\Super;
use App\Models\Schedule;
use App\Models\Msg;
use App\Models\Task;
use App\Models\Language;
use App\Models\Holiday;
use Illuminate\Support\Facades\Input;
use App\Front\ApplyEmployment;
use Illuminate\Support\Facades\File;
use App\Models\Logo;
class EmployerController extends Controller
{
    public function __construct()
    {
        
        $this->middleware('auth:employee');
    }
    public function index()
    {

        $position = Position::All(); 
        $branch = Branch::All(); 
        $employee2 = Employee::where('type','=','clientemployee')->orderBy('firstName_1', 'asc')->get(); 
        $logo = Logo::where('id','=',1)->first();
        $user_id  = Auth::user()->user_id;
        $employee = DB::table('client_employee')->where('id',$user_id)->get();
        $clientemployees= DB::table('client_employee')->get();
        return view('employee.employees.employees',compact(['employee2','employee','position','branch','logo','clientemployees']));
    }
    public function create()
     {    
       $user_id  = Auth::user()->user_id;
       $employee = Employee::where('id',$user_id)->first();
       $clientlist=DB::table('commonregisters')->get();
       $state = DB::table('citystate')->get();
       $countriesmaster = DB::table('countriesmaster')->orWhereIn('id', [101,233])->orderBy('iso3','ASC')->get();
       $businesstypes = DB::table('other_businesstypes')->orderby('businesstype', 'asc')->get();
       $utilities = DB::table('utilities')->orderby('utilitiesname', 'asc')->get();
       $insurance = DB::table('insurance_companies')->orderby('insurance_company', 'asc')->get();
       return view('employee/employer/create',compact(['insurance','utilities','businesstypes','countriesmaster','clientlist','employee','state']));
    }
    public function countclientemp(Request $request)
        {
            $data = DB::table('client_employee')->where('client_id', $request->client_id)->count();
            return response()->json($data);  
        }
     public function clientEmployee_id_duplication() {
            $user = DB::table('client_employee')->where('employee_id', Input::get('employee_id'))->count();
            if($user > 0) {
                $isAvailable = FALSE;
            } else {
                $isAvailable = TRUE;
            }        
            echo json_encode(
                array(
                    'valid' => $isAvailable
                ));
        }
        public function clientEmployee_email_duplication() {
            $user = DB::table('client_employee')->where('email', Input::get('email'))->count();
            if($user > 0) {
                $isAvailable = FALSE;
            } else {
                $isAvailable = TRUE;
            }        
            echo json_encode(
                array(
                    'valid' => $isAvailable
                ));
        }
    public function store(Request $request)
    {
        if($request->hasFile('bcard'))
        {
        // $filname = $request->bcard->getClientOriginalName();
        // $request->bcard->move('public/employeeimage', $filname);
        $s3Path = s3_upload($request->file('bcard'), 'public_main/employeeimage');
         $filname = basename($s3Path);
        }
        else
        { 
        $filname ='';
        }  

        if (!empty($request->business_type)) {
            $business_types = implode(",", $request->business_type);
        } else {
            $business_types = '';
        }
        $employee = new Employee;
        $employee->type = 'Employer';
        $employee->firstName_1 = isset($request->business_name) ? $request->business_name : "";
        $employee->federal_id = isset($request->federal_id) ? $request->federal_id : "";
        $employee->countryId = isset($request->countryId) ? $request->countryId : "";
        $employee->address1 = isset($request->address) ? $request->address : "";
        $employee->address2 = isset($request->address1) ? $request->address1 : "";
        $employee->typeofindustry = isset($request->typeofindustry) ? $request->typeofindustry : "";
        $employee->city = isset($request->city) ? $request->city : "";
        $employee->stateId = isset($request->stateId) ? $request->stateId : "";
        $employee->zip = isset($request->zip) ? $request->zip : "";
        $employee->telephone1 = isset($request->telephone) ? $request->telephone : "";
        $employee->telephone_type1 = isset($request->telephone_type1) ? $request->telephone_type1 : "";
        $employee->ext1 = isset($request->ext1) ? $request->ext1 : "";
        $employee->telephone2 = isset($request->motelephoneile1) ? $request->motelephoneile1 : "";
        $employee->telephone_type2 = isset($request->telephone_type2) ? $request->telephone_type2 : "";
        $employee->ext2 = isset($request->ext2) ? $request->ext2 : "";
        $employee->email = isset($request->email) ? $request->email : "";
        $employee->fax = isset($request->business_fax) ? $request->business_fax : "";
        $employee->company_website = isset($request->company_website) ? $request->company_website : "";
        $employee->business_types =  $business_types;
        $employee->vendordate = date('Y-m-d H:i:s');
        $employee->bcard = $filname; 
        $employee->save();
        $basicinfo= $employee->id;

        $emailbli2 = 0;
        if($request->emailbli2)
        {
            $emailbli2 = $request->emailbli2;
        }
        $faxbli3 = 0;
        if($request->faxbli3)
        {
            $faxbli3 = $request->faxbli3;
        }
        $billingtoo = 0;
        if($request->billingtoo)
        {
            $billingtoo = $request->billingtoo;
        }

        DB::table('bank_lender_contact_userinfos')->insertGetId([ 
            'b_v_o_id'=> $basicinfo,
            'contact_type'=> "Employer",
            'title'   =>   $request->contact_title,
            'contact_nametype'   =>   $request->contact_nametype,
            'contact_first_name'   =>   $request->contact_first_name,
            'contact_middle_name'   =>   $request->contact_middle_name,
            'contact_last_name'   =>   $request->contact_last_name,
            'contact_address'   =>   $request->contact_address,
            'contact_address1'   =>   $request->contact_address1,
            'contact_city'   =>   $request->contact_city,
            'contact_state'   =>   isset($request->stateId) ? $request->stateId : "",
            'contact_zip'   =>   $request->contact_zip,
            'contact_telno1'   =>   isset($request->contact_telno1) ? $request->contact_telno1 : "",
            'contact_telephoneNo1Type' => isset($request->contact_telephoneNo1Type) ? $request->contact_telephoneNo1Type : "",
            'contact_ext1' => isset($request->contact_ext1) ? $request->contact_ext1 : "",
            'contact_telno2'   =>    isset($request->contact_telno2) ? $request->contact_telno2 : "",
            'contact_telephoneNo2Type' => isset($request->contact_telephoneNo2Type) ? $request->contact_telephoneNo2Type : "",
            'contact_ext2' => isset($request->contact_ext2) ? $request->contact_ext2 : "",
            'contact_fax' => isset($request->contact_fax_1) ? $request->contact_fax_1 : "",
            'contact_email'   =>   $request->contact_email,
            'same_as_b_address' =>$faxbli3,
            'same_as_b_telephone' =>$billingtoo,
            'same_as_b_email' =>$emailbli2,
            'is_primary'=>1
        ]);

        if(!empty($request->notes))
            {
            foreach ($request->notes as $key => $value) {
                    DB::table('notes')->insertGetId([  
                        'notes' =>   $value,
                        'admin_id'   => $basicinfo,
                        'type'=>$request->type ]);
                } 
            }

        if(!empty($business_types)){
                DB::table('product_info')->insertGetId([  
                    'productid'   => 1,
                    'lenderproducts'=>$business_types,
                    'lender_id'=> $basicinfo
                    ]);
        }
        
        if(isset($request->prevURL) && $request->prevURL == 'residentialLendor'){
            return redirect('employee/empresidentialLendor?tab=tab3primary')->with('success', 'Employer Add Successfully');
        }else{
            return redirect('employee/empresidentialLendor?tab=tab3primary')->with('success', 'Employer Add Successfully');
        }
    }
     public function show($id,Request $request)
    {
        $user_id  = Auth::user()->user_id;
        $emp = DB::table('client_employee')->where('id',$id)->first();
        $position = Position::All();
        $branch  = DB::table('client_branches')->select('city')->groupBy('city')->get(); 
        $language = Language::orderBy('language', 'asc')->get();
        $employee = Employee::where('id',$user_id)->first();
        $world_holidays = Holiday::where('holiday_type','3')->orderBy('holiday_date','asc')->get();
        $india_holidays = Holiday::where('holiday_type','2')->orderBy('holiday_date','asc')->get();
        $holiday = Holiday::orderBy('holiday_name', 'asc')->get();
        $usa_holidays = Holiday::where('holiday_type','1')->orderBy('holiday_date','asc')->get();
        $service1 = DB::table('typeofser')->whereIn('id', [2, 8])->get();
        $service2 = DB::table('taxtitles')->get();
        $accservice1 = DB::table('typeofser')->whereIn('id', [2, 8])->get();
        $accservice2 = DB::table('taxtitles')->get();
        $rules = Rules::All();
        $info = DB::table('client_employee_pay_info')->where('emp_id', $id)->get(); 
        $reviewinfo = DB::table('client_emp_review')->where('emp_id', $id)->get();
        $state = DB::table('citystate')->get();
        
        $clientdata= DB::table('commonregisters')->select('client_check_tips')->where('id', $emp->user_id ?? 0)->first();
        return View('employee.employer.edit',compact(['employee','emp','position','branch','language','world_holidays','india_holidays','holiday','usa_holidays','service1','service2','accservice1','accservice2','rules','info','reviewinfo','state','clientdata']));
    }
   public function getstate(Request $request)
        {
            $data = DB::table('citystate')->where('country', $request->country)->groupBy('state')->take(100)->get();
            return response()->json($data);  
        }
     public function updategeneralInfo(Request $request, $id)
    {
          $user_id = Auth::user()->user_id;
              if($request->hasFile('photo'))
              {
                //  $filname = time().$request->photo->getClientOriginalName();
                //  $request->photo->move('public/client_employee_doc/employeeimage', $filname);
                 $s3Path = s3_upload($request->file('photo'), 'public_main/public/client_employee_doc/employeeimage');
                 $filname = basename($s3Path);
             }  
             else
             {
                 $filname=$request->hidden_photo;
             }
                DB::table('client_employee') ->where('id', $id)
              ->limit(1)
               ->update(
                [ 
                    'employee_id' => $request->employee_id,
                    'user_type' => $request->user_type, 
                    'status' => $request->status,
                    'prifex_name' => $request->prifex_name, 
                    'fname'=>$request->fname,
                    'mname'=>$request->mname,
                    'lname'=>$request->lname,
                    'address1'=>$request->address1,
                    'address2'=>$request->address2,
                    'country'=>$request->country,
                    'city'=>$request->city,
                    'state'=>$request->state,
                    'zipcode'=> $request->zipcode,
                    'telephone1'=>$request->telephone1,
                    'telephone_type1'=>$request->telephone_type1,
                    'ext1'=>$request->ext1,
                    'telephone2'=>$request->telephone2,
                    'telephone_type2'=>$request->telephone_type2,
                    'ext2'=>$request->ext2,
                    'email'=>$request->email,
                    'photo'=>$filname
                ] ); 
                 return redirect('employee/employees/'.$id.'#tab1primary')->with('success','Successfully Update Employee');   
    }
      public function updatepaymentInfo(Request $request, $id)
    {
          $user_id = Auth::user()->user_id;
          DB::table('client_employee') ->where('id', $id)
          ->limit(1)
          ->update(
            [ 
                'pay_method' => $request->pay_method,
                'hiremonth' => $request->hiremonth, 
                'position' => $request->position,
                'pay_method' => $request->pay_method, 
                'pay_frequency'=>$request->pay_frequency,
                'pay_rate'=>$request->pay_rate,
                'currency'=>$request->currency,
                'memt_cost'=>$request->memt_cost,
                'total_cost'=>$request->total_cost,
                'branch_city'=>$request->branch_city,
                'branch_name'=>$request->branch_name,
            ] ); 
               return redirect('employee/employees/'.$id.'#tab2primary')->with('success','Successfully Update Employee');  
    }
    public function updatepersonalInfo(Request $request, $id)
        {
              $user_id = Auth::user()->user_id;
                  if($request->hasFile('id_proof_1_document'))
                  {
                    //  $filname1 = time().$request->id_proof_1_document->getClientOriginalName();
                    //  $request->id_proof_1_document->move('public/client_employee_doc/employeeProof1', $filname1);
                     $s3Path = s3_upload($request->file('id_proof_1_document'), 'public_main/public/client_employee_doc/employeeProof1');
                    $filname1 = basename($s3Path);
                 }  
                 else
                 {
                      $filname1=$request->id_proof_1_document_hidden;
                 }
                 if($request->hasFile('id_proof_2_document'))
                  {
                     $s3Path = s3_upload(
                            $request->file('id_proof_2_document'),
                            'public_main/public/client_employee_doc/employeeProof2'
                        );
                        $filname2 = basename($s3Path);
                 }  
                 else
                 {
                     $filname2=$request->id_proof_2_document_hidden;
                 }
                 if($request->hasFile('resume'))
                 {
                   $s3Path = s3_upload(
                        $request->file('resume'),
                        'public_main/public/client_employee_doc/resume'
                    );
                    $resume = basename($s3Path);
               }  
               else
               {
                   $resume=$request->resume_1;
               }
               if($request->hasFile('agreement'))
                 {
                   $s3Path = s3_upload(
                        $request->file('agreement'),
                        'public_main/public/client_employee_doc/agreement'
                    );
                    $agreement = basename($s3Path);
               }  
               else
               {
                   $agreement=$request->agreement_1;
               }
               if(isset($request->languages))
               {
                $languages=implode(',',$request->languages);
                }
                else
                {
                    $languages='';
                }
                DB::table('client_employee') ->where('id', $id)
                ->limit(1)
                ->update(
                    [ 
                        'gender' => $request->gender,
                        'marital_status' => $request->marital_status, 
                        'date_of_birth' => $request->date_of_birth,
                        'id_proof_1' => $request->id_proof_1, 
                        'id_proof_1_document'=>$filname1,
                        'id_proof_2'=>$request->id_proof_2,
                        'id_proof_2_document'=>$filname2,
                        'resume'=>$resume,
                        'agreement'=>$agreement,
                        'languages'=>$languages,
                        'type_agreement'=>$request->type_agreement,
                        'firstName_1'=>$request->firstName_1,
                        'middleName_1'=>$request->middleName_1,
                        'lastName_1'=>$request->lastName_1,
                        'address11'=>$request->address11,
                        'eaddress1'=>$request->eaddress1,
                        'ecity'=>$request->ecity,
                        'estate'=>$request->estate,
                        'ezipcode'=>$request->ezipcode,
                        'etelephone1'=>$request->etelephone1,
                        'eteletype1'=>$request->eteletype1,
                        'eext1'=>$request->eext1,
                        'etelephone2'=>$request->etelephone2,
                        'eteletype2'=>$request->eteletype2,
                        'eext2'=>$request->eext2,
                        'efax'=>$request->efax,
                        'eemail'=>$request->eemail,
                        'relation'=>$request->relation,
                        'comments1'=>$request->comments1
                    ] ); 
                  return redirect('employee/employees/'.$id.'#tab4primary')->with('success','Successfully Update Employee');  
        }
         public function view_Proof1(Request $request)
    {
        $data = DB::table('client_employee')->select('id','id_proof_1_document')->where('id',$request->id)->take(100)->get();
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
    public function view_Proof2(Request $request)
    {
        $data = DB::table('client_employee')->select('id','id_proof_2_document')->where('id',$request->id)->take(100)->get();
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
    public function edit(Request $request,$id)
    {  
            $logo = Logo::where('id','=',1)->first();
            $user_id  = Auth::user()->user_id;
            $employee = Employee::where('id',$user_id)->first();
            $super=DB::table('employees')->join('super', function ($join) 
            { 
               $join->on('employees.id', '=', 'super.username')
                 ->groupBy('super.username');
            })->get();
           $newclient = Employee::where('id',$id)->update(['newemp' => 2]);
           $emp = Employee::where('id',$id)->first();
           $super1 = Employee::where('super','=','1')->get();
           $empfsc = Fscemployee::where('user_id',$id)->first();
           $position = Position::orderBy('position_name', 'asc')->get(); 
           $language = Language::orderBy('language', 'asc')->get(); 
           $holiday = Holiday::orderBy('holiday_name', 'asc')->get(); 
           $rules = Rules::All(); 
           $branch  = DB::table('branches')->select('city')->groupBy('city')->get();
           $info1 = DB::table('employee_pay_info')->where('employee_id', $id)->first();
           $employes = DB::table('employee_rules')->where('emp_id', $id)->get();
           $employes2 = DB::table('employee_rules')->where('emp_id', $id)->first();
           $info = DB::table('employee_pay_info')->where('employee_id', $id)->get(); 
           $info3 = DB::table('employee_other_info')->where('employee_id', $id)->get();
           $info2 = DB::table('employee_other_info')->where('employee_id', $id)->first();
           $review1= DB::table('employee_review')->where('employee_id', $id)->get();
           $review = DB::table('employee_review')->where('employee_id', $id)->first();
           $reviewinfo = DB::table('client_emp_review')->where('emp_id', $id)->get();
           /* $admin_notes = DB::table('notes')->where('admin_id','=',$id)->where('type','=',$emp->type)->get(); */
           if (isset($emp) && is_object($emp)) {
            $admin_notes = DB::table('notes')
                ->where('admin_id', '=', $id)
                ->where('type', '=', $emp->type)
                ->get();
        } else {
            // handle the error or use a fallback
            $admin_notes = collect(); // empty collection
        }
        
            $world_holidays = Holiday::where('holiday_type','3')->orderBy('holiday_date','asc')->get();
            $usa_holidays = Holiday::where('holiday_type','1')->orderBy('holiday_date','asc')->get();
           $clientdata= DB::table('commonregisters')->select('client_check_tips')->where('id',$emp->user_id)->first();
           $countriesmaster = DB::table('countriesmaster')->orWhereIn('id', [101,233])->orderBy('iso3','ASC')->get();
           $contact_info= DB::table('bank_lender_contact_userinfos')->where('b_v_o_id','=',$id)->where('contact_type','=',"Employer")->get();
           $statedata = DB::table('statesmaster')->select('state_code as state','id')->where('country_id',233)->orderBy('state_code','ASC')->take(1000)->get();
           /* $conversation = DB::table('conversation_sheet as t1')->select('t1.*', 't2.id as ids', 't2.relatednames')
            ->Join('relatednames as t2', function ($join) {
                $join->on('t2.id', '=', 't1.conrelatedname');
            })
            ->where('t1.vendorid', '=', $id)
            ->get(); */
            $conversation = DB::table('conversation_sheet')->where('type_user' , 'Employer')->get();
             $temporary_note = DB::table('notes_sheet as t1')->select('t1.*', 't2.id as ids', 't2.notesrelated')
            ->Join('notesrelateds as t2', function ($join) {
                $join->on('t2.id', '=', 't1.noterelated');
            })
            ->where('t1.noteemployerid', '=', $id)->where('t1.notesrelatedcat','=','Temporary Note')
            ->get();
            $permenant_note = DB::table('notes_sheet as t1')->select('t1.*', 't2.id as ids', 't2.notesrelated')
            ->Join('notesrelateds as t2', function ($join) {
                $join->on('t2.id', '=', 't1.noterelated');
            })
            ->where('t1.noteemployerid', '=', $id)->where('t1.notesrelatedcat','=','Permenant Note')
            ->get();
            $relatedNames  = DB::table('relatednames')->get();
            $listvendoe = DB::table('employees')->where('type', 'Employer')->orderBy('business_name', 'ASC')->get();
            $NotesNames = DB::table('notesrelateds')->get();
            $listclient = DB::table('commonregisters')->where('first_name', '!=', '')->where('last_name', '!=', '')->orderBy('first_name', 'ASC')->get();
            $listemployeeuser = DB::table('employees')->where('type', 'employee')->where('firstName_1', '!=', '')->where('lastName_1', '!=', '')->orderBy('firstName_1', 'ASC')->get();
            $insurance = DB::table('insurance_companies')->orderby('insurance_company', 'asc')->get();
            $utilities = DB::table('utilities')->orderby('utilitiesname', 'asc')->get();
            $products1 = DB::table('products')->orderby('productname', 'asc')->get();
           return View('employee.employer.edit',compact(['products1','utilities','insurance','listemployeeuser','listclient','NotesNames','listvendoe','relatedNames','permenant_note','temporary_note','conversation','statedata','contact_info','countriesmaster','employee','logo','holiday','language','super','super1','admin_notes','rules','emp','info1','info','empfsc','info2','info3','review1','review','position','branch','employes','employes2','clientdata','world_holidays'
            ,'usa_holidays','reviewinfo']));
    }
    public function update(Request $request,$id)
    {
      if($request->hasFile('bcard'))
        {
        // $filname = $request->bcard->getClientOriginalName();
        // $request->bcard->move('public/employeeimage', $filname);
        $s3Path = s3_upload($request->file('bcard'), 'public_main/employeeimage');
         $filname = basename($s3Path);
        }
        else
        { 
        $filname ='';
        }  
        $employee = Employee::find($id);

        if($request->bcard != ''){

        $employee->employee_id = $request->employee_id;

        $employee->vendorid = Auth::user()->fname . ' ' . Auth::user()->mname . ' ' . Auth::user()->lname;

        $employee->type = 'Employer';

        $employee->federal_id = isset($request->federal_id) ? $request->federal_id : "";

        $employee->firstName_1 = isset($request->business_name) ? $request->business_name : "";

        $employee->typeofindustry = isset($request->typeofindustry) ? $request->typeofindustry : "";

        $employee->countryId = isset($request->countryId) ? $request->countryId : "";

        $employee->city = isset($request->city) ? $request->city : "";

        $employee->stateId = isset($request->stateId) ? $request->stateId : "";

        $employee->zip = isset($request->zip) ? $request->zip : "";

        $employee->address1 = isset($request->address) ? $request->address : "";

        $employee->address2 = isset($request->address1) ? $request->address1 : "";

        $employee->telephone1 = isset($request->telephone) ? $request->telephone : "";

        $employee->telephone2 = isset($request->motelephoneile1) ? $request->motelephoneile1 : "";

        $employee->telephone_type1 = isset($request->telephone_type1) ? $request->telephone_type1 : "";

        $employee->telephone_type2 = isset($request->telephone_type2) ? $request->telephone_type2 : "";

        $employee->ext1 = isset($request->ext1) ? $request->ext1 : "";

        $employee->ext2 = isset($request->ext2) ? $request->ext2 : "";

        $employee->email = isset($request->email) ? $request->email : "";

        $employee->fax = isset($request->business_fax) ? $request->business_fax : "";

        $employee->company_website = isset($request->company_website) ? $request->company_website : "";

        $employee->vendordate = date('Y-m-d H:i:s');

        $employee->bcard = $filname;

        $employee->update();

        } else {

        $employee->employee_id = $request->employee_id;

        $employee->vendorid = Auth::user()->fname . ' ' . Auth::user()->mname . ' ' . Auth::user()->lname;

        $employee->type = 'Employer';

        $employee->federal_id = isset($request->federal_id) ? $request->federal_id : "";

        $employee->firstName_1 = isset($request->business_name) ? $request->business_name : "";

        $employee->typeofindustry = isset($request->typeofindustry) ? $request->typeofindustry : "";

        $employee->countryId = isset($request->countryId) ? $request->countryId : "";

        $employee->city = isset($request->city) ? $request->city : "";

        $employee->stateId = isset($request->stateId) ? $request->stateId : "";

        $employee->zip = isset($request->zip) ? $request->zip : "";

        $employee->address1 = isset($request->address) ? $request->address : "";

        $employee->address2 = isset($request->address1) ? $request->address1 : "";

        $employee->telephone1 = isset($request->telephone) ? $request->telephone : "";

        $employee->telephone2 = isset($request->motelephoneile1) ? $request->motelephoneile1 : "";

        $employee->telephone_type1 = isset($request->telephone_type1) ? $request->telephone_type1 : "";

        $employee->telephone_type2 = isset($request->telephone_type2) ? $request->telephone_type2 : "";

        $employee->ext1 = isset($request->ext1) ? $request->ext1 : "";

        $employee->ext2 = isset($request->ext2) ? $request->ext2 : "";

        $employee->email = isset($request->email) ? $request->email : "";

        $employee->fax = isset($request->business_fax) ? $request->business_fax : "";

        $employee->company_website = isset($request->company_website) ? $request->company_website : "";

        $employee->vendordate = date('Y-m-d H:i:s');

        $employee->update();
        }

        // return redirect(route('residentialLendor.index'))->with('success', 'Vendor Information Update Successfully');
        if(isset($request->prevURL) && $request->prevURL == 'residentialLendor'){
            return redirect('employee/empresidentialLendor?tab=tab3primary')->with('success', 'Employer Information Update Successfully');
        }else{
            return redirect('employee/empresidentialLendor?tab=tab3primary')->with('success', 'Employer Information Update Successfully');
        }

    }
    public function destroy($id)
    {
      Employee::where('id', $id)->delete();
      return redirect('employee/empresidentialLendor?tab=tab3primary')->with('success', 'Employer Delete Successfully');
    }
    
    public function empreviewdelete($id)
     { 
              $user = DB::table('client_emp_review')->where('id','=',$id)->first();
       $users = DB::table('client_emp_review')->where('id',$id)->delete();
           return redirect('fscemployee/employees')->with('success','Your Record Deleted Successfully');  
     }
    public function updatepayInfo(Request $request, $id)
        {

           if(isset($request->payroll_tips)){
            $update3 = DB::table('client_employee')->where('id',$id)->update([
                'payroll_tips' => '1','type_of_tips'=>$request->type_of_tips ]);
        }else{
         $update3 = DB::table('client_employee')->where('id',$id)->update([
            'payroll_tips' => '0','type_of_tips'=>'']);
     }   
     if(isset($request->payroll_pay_method)){
        $update3 = DB::table('client_employee')->where('id',$id)->update(['payroll_pay_method'=>$request->payroll_pay_method]);
    }else{
     $update3 = DB::table('client_employee')->where('id',$id)->update(['payroll_pay_method'=>'']);
 }   
          $user_id = Auth::user()->user_id;
          $pay_method = $request->pay_method;
                $pay_frequency = $request->pay_frequency;
                $pay_scale = $request->pay_scale;
                $effective_date = $request->effective_date;
                $fields = $request->fields;
                $employee= $request->employee;
                $work= $request->work;
                $work_responsibility1= $request->work_responsibility;
                $i = 0;
                $j = 0; 
                $k = 0;
                $find_payinfo = DB::table('client_employee_pay_info')->where('emp_id', $id)->first();
                if(!empty($pay_scale))
                {
                    foreach($pay_scale as $post)
                    { 
                        $pay_method1 = $pay_method[$i];
                        $pay_frequency1 = $pay_frequency[$i];
                        $pay_scale1 = $pay_scale[$i];
                        $effective_date1 = date('Y-m-d',strtotime($effective_date[$i]));
                        $fields1 = $fields[$i];
                        $employee1 = $employee[$i];
                        $i++; 
                        if($find_payinfo)
                        {
                            $update = DB::table('client_employee_pay_info')->where('emp_id', $id)->update(array(
                                'pay_method' => $pay_method1,
                                'pay_frequency' => $pay_frequency1,
                                'pay_scale' => $post,
                                'effective_date' => $effective_date1,
                                'fields' => $fields1
                            ));
                        }
                        else
                        {
                           $insert2 = DB::table('client_employee_pay_info')->insert([
                                    'emp_id'         => $id,
                                    'pay_method'     => $pay_method1,
                                    'pay_frequency'  => $pay_frequency1,
                                    'pay_scale'      => $post,
                                    'effective_date' => $effective_date1,
                                    'fields'         => $fields1,
                                ]);
                        }
                    }
                }
        $review_date = $request->review_date;
        $reviewday= $request->review_day;
        $next_review_date= $request->next_review_date;
        $review_rate= $request->review_rate;
        $effective_date3 = $request->effective_date3;
        $review_comments= $request->review_comments;
        $find_reviewinfo = DB::table('client_emp_review')->where('emp_id', $id)->get();
        if($find_reviewinfo)
        {
            $last_review1 = end($find_reviewinfo);
            $last_review= end($last_review1);
            $key = key($last_review1);
        }
        if($review_date)
        {
        foreach($review_date as $post)
        { 
            if($post != '')
            {
                $review_date1 = date('Y-m-d',strtotime($post));
            }
            else
            {
                $review_date1 = '';
            }
        $reviewday1 = $reviewday[$k];
        if($next_review_date[$k] != '')
        {
            $next_review_date1=date('Y-m-d',strtotime($next_review_date[$k]));
        }
        else
        {
            $next_review_date1= '';
        }
        $review_rate1= $review_rate[$k];
        $review_comments1= $review_comments[$k];
                if (isset($request->review_rate) && $request->review_rate != '') {
          $review_rate1= $review_rate[$k];
        }
        else{
          $review_rate1= '';
        }
        if (isset($request->review_comments) && $request->review_comments != '') {
          $review_comments1= $review_comments[$k];
        }
        else{
          $review_comments= '';
        }
         if (isset($request->effective_date3) && $request->effective_date3 != '') {
          $review_effective_date3= $effective_date3[$k];
        }
        else{
          $review_effective_date3= '';
        }
        $find_exist = DB::table('client_emp_review')->where('emp_id',$id)->where('review_date','=',$review_date1)->get();
        if((count($find_reviewinfo) > 0 ) && $k == $key)
        {
            $update2 = DB::table('client_emp_review')->where('id', $last_review->id)->update(array(
                'review_date' => $review_date1,
                'review_day' => $reviewday1,
                'next_review_date' => $next_review_date1,
                'review_rate' => $review_rate1,
                'review_effective_date' => $review_effective_date3,
                'review_comments' => $review_comments1
            ));
        }
        if(count($find_exist) == 0)
        {
            $insert2 = DB::table('client_emp_review')->insert([
                    'emp_id'                => $id,
                    'review_date'           => $review_date1,
                    'review_day'            => $reviewday1,
                    'next_review_date'      => $next_review_date1,
                    'review_rate'           => $review_rate1,
                    'review_effective_date' => $review_effective_date3,
                    'review_comments'       => $review_comments1,
                ]);   
        }
        $k++;
        }
        }
          return redirect('fscemployee/employees/'.$id.'#tab9primary')->with('success','Successfully Update Employee');  
        }
         public function getcountywise_state(Request $request)
        {
            $data = DB::table('statesmaster')->select('state_code as state','id')->where('country_id',$request->id)->orderBy('state_code','ASC')->take(1000)->get();
            return response()->json($data);  
        }
        public function addindustrytype(Request $request)
        { 
            // Insert the record into the database
            $businessType = $request->input('businessType');
            DB::table('industry_type')->insert([
            'typeofindustry' => $businessType,
            ]);

            // Respond with a JSON indicating success
            return response()->json(['status' => 'success']);
        }
        public function updateindustrytype(Request $request)
        {
            $businesstypeId = $request->input('businesstypeId');
            $updatedBusinesstype = $request->input('updatedBusinesstype');

            // Update the record in the database
            $affected = DB::table('industry_type')
                        ->where('id', $businesstypeId)
                        ->update(['typeofindustry' => $updatedBusinesstype]);

            if ($affected) {
                return response()->json(['status' => 'success']);
            } else {
                return response()->json(['status' => 'error']);
            }
        }
        /* public function deleteindustrytype(Request $request)
        {
            $BusinesstypeId = $request->input('BusinesstypeId');

            // Delete the record from the database
            $deleted = DB::table('industry_type')->where('id', $BusinesstypeId)->delete();

            if ($deleted) {
                return response()->json(['status' => 'success']);
            } else {
                return response()->json(['status' => 'error']);
            }
        } */

        public function deleteindustrytype(Request $request)
{
    $BusinesstypeId = $request->input('BusinesstypeId');

    if (!$BusinesstypeId) {
        return response()->json(['status' => 'error', 'message' => 'Invalid Business Type ID']);
    }

    // Attempt to delete the record
    try {
        $deleted = DB::table('industry_type')->where('id', $BusinesstypeId)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success', 'message' => 'Record deleted successfully!']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Record not found or already deleted']);
        }
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => 'An error occurred while deleting']);
    }
}

        public function addemployeetype(Request $request)
        { 
            // Insert the record into the database
            $businessType = $request->input('businesspType');
            $type = "Employee";
            DB::table('typeofbusiness')->insert([
            'businessType' => $businessType,
            'type' => $type // Include the 'type' value
            ]);

            // Respond with a JSON indicating success
            return response()->json(['status' => 'success']);
        }
        public function updateemployeetype(Request $request)
        {
            $businesstypeId = $request->input('businesstypeId');
            $updatedBusinesstype = $request->input('updatedBusinesstype');

            // Update the record in the database
            $affected = DB::table('typeofbusiness')
                        ->where('id', $businesstypeId)
                        ->update(['businessType' => $updatedBusinesstype]);

            if ($affected) {
                return response()->json(['status' => 'success']);
            } else {
                return response()->json(['status' => 'error']);
            }
        }
        public function deleteemployeetype(Request $request)
        {
            $BusinesstypeId = $request->input('BusinesstypeId');

            // Delete the record from the database
            $deleted = DB::table('typeofbusiness')->where('id', $BusinesstypeId)->delete();

            if ($deleted) {
                return response()->json(['status' => 'success']);
            } else {
                return response()->json(['status' => 'error']);
            }
        }
public function add_update_adminnotes(Request $request)
{

$ccountry = "America/New_York";
date_default_timezone_set($ccountry);



$subject=isset($request->subject) ? $request->subject:"";
$notes=isset($request->notes) ? $request->notes:"";
$client_id=isset($request->client_id) ? $request->client_id:"";
$notetype='Employer';
// $created_at=isset($request->type) ? $request->type:"";


    if($request->ccid == '0')
    {
        $branch_ids = DB::table('notes')
        ->insertGetId([ 
         'admin_id' => $client_id,
         'subject' =>$subject,
         'notes' =>$notes,
         'type' =>$notetype,
         'status' =>0,
         'created_at' =>date('Y-m-d H:i:s'),
     ]);

        return redirect('/employee/residentialLendor/'. $client_id.'/edit')->with('success', 'Record Added Successfully');
    }
    else
    {

        $subject=isset($request->subject) ? $request->subject:"";
        $notes=isset($request->notes) ? $request->notes:"";
        $client_id=isset($request->client_id) ? $request->client_id:"";
         $notetype='RES';
        $branch_update = DB::table('notes')->where('id', '=', $request->ccid)
        ->update([ 
           'subject' =>$subject,
           'notes' =>$notes,
           'type' =>$notetype,
           
       ]);

        return redirect('/employee/residentialcustomer/'. $client_id.'/edit')->with('success', 'Record Updated Successfully');
    }
}
public function empgetcontactdata(Request $request)
    {
       $validated = $request->validate([
                'id'   => 'required|integer',
                'stid' => 'nullable|integer',
            ]);

            $id = $validated['id'];
            $stid = $validated['stid'] ?? null;
        if($stid==1)
        {
          $data = DB::table('bank_lender_contact_userinfos')->select(
            'id as id','contact_nametype','contact_first_name','contact_middle_name',
            'contact_last_name','contact_address','contact_address1','contact_city',
            'contact_state','contact_zip','contact_telno1','contact_telno2','contact_email','title','same_as_b_address','same_as_b_telephone','same_as_b_email')
          ->where('id','=',$id)->where('contact_type','=','Vendor')->first();
        }
        else
        {
         $data = DB::table('bank_lender_contact_userinfos')->select(
            'id as id','contact_nametype','contact_first_name','contact_middle_name',
            'contact_last_name','contact_address','contact_address1','contact_city',
            'contact_state','contact_zip','contact_telno1','contact_telno2','contact_email','title','same_as_b_address','same_as_b_telephone','same_as_b_email')
         ->where('id','=',$id)->where('contact_type','=','Vendor')->first();
       }
       return response()->json($data);
   } 

}