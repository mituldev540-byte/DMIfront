<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\insurance_admin;
use App\admin\insurance_bond;
use App\admin\product_bond;
use App\admin\Product;
use App\admin\Productcategory;
use App\admin\insurance_product;
use App\admin\insurance_state_product;
use App\admin\Country;
use DB;
use Auth;

class EmployeeInsuranceController extends Controller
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
        $emp= DB::table('employees')->where('id',Auth::user()->id)->first();
        $insurancelife = insurance_admin::whereRaw("find_in_set('Life-Health',type_of_insurance_company)")->get();
        $insuranceProperty = insurance_admin::whereRaw("find_in_set('Property-Casualty',type_of_insurance_company)")->get();
        $insuranceAnnuity = insurance_admin::whereRaw("find_in_set('Annuity',type_of_insurance_company)")->get(); 
        $insuranceBond = insurance_admin::whereRaw("find_in_set('Bond',type_of_insurance_company)")->get();     
        $insurance = insurance_admin::orderby('insuranceid','asc')->get();
        return view('/employee/insurance/insurance',compact('insurance','emp','insurancelife','insuranceProperty','insuranceAnnuity','insuranceBond'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $emp= DB::table('employees')->where('id',Auth::user()->id)->first();    
        return view('/employee/insurance/create',compact('emp'));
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
            'company_name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'zip' => 'required',
            'state' => 'required',
            'country' => 'required',
            'telephone1' => 'required',  
            'telephone_type1' => 'required', 
            'itype' => 'required', 
        ]);
        $data = $request->all();

        $selectedValues = $data['type_of_insurance_company'];
        $selectedValuesString = implode(',', $selectedValues);
        //echo"<pre>";print_r($_POST);die;
        if(isset($request->product_type)){
        $request->product_type = implode(',', $request->product_type) ?? null;
        }
        // print_r($info);exit;
        if($request->type=='Insurance Company')
        {

            //print_r($request->all());
           // exit();
            if($request->type_of_insurance_company == 'Life-Health')
            {
                $info = insurance_admin::where('type', '=',$request->type)->where('type_of_insurance_company',$request->type_of_insurance_company)->where('sub_type_of_insurance_company',$request->sub_type_of_insurance_company_healthlife)->orderby('id','DESC')->first();
                if(isset($info->insuranceid))
                {
                    $infoval1=explode('-',$info->insuranceid);
                    $infoval=$infoval1[2];
                }
                else
                {
                    $infoval=0;
                }
                if($request->sub_type_of_insurance_company_healthlife == 'Health Only') 
                {
                    $insid = "ICHO-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
                else if($request->sub_type_of_insurance_company_healthlife == 'Life Only')
                {
                    $insid = "ICLO-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
                else
                {
                    $insid = "ICHL-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
            }
            else
            {
                $info = insurance_admin::orderby('id','DESC')->first();
                if(isset($info->insuranceid))
                {
                    $infoval1=explode('-',$info->insuranceid);
                    $infoval=$infoval1[2];
                }
                else
                {
                    $infoval=0;
                }
                if($request->sub_type_of_insurance_company_property == 'Personal Line') 
                {
                    $insid = "ICPP-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
                else if($request->sub_type_of_insurance_company_property == 'Commercial Line')
                {
                    $insid = "ICPC-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
                else
                {
                    $insid = "ICCP-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
            }
            
        }
        else if($request->type=='Insurance Company Broker')
        {
            if($request->type_of_insurance_company == 'Health-Life')
            {
                $info = insurance_admin::where('type', '=',$request->type)->where('type_of_insurance_company',$request->type_of_insurance_company)->where('sub_type_of_insurance_company',$request->sub_type_of_insurance_company_healthlife)->orderby('id','DESC')->first();
                if(isset($info->insuranceid))
                {
                    $infoval1=explode('-',$info->insuranceid);
                    $infoval=$infoval1[2];
                }
                else
                {
                    $infoval=0;
                }
                if($request->sub_type_of_insurance_company_healthlife == 'Health Only') 
                {
                    $insid = "ICBHO-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
                else if($request->sub_type_of_insurance_company_healthlife == 'Life Only')
                {
                    $insid = "ICBLO-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
                else
                {
                    $insid = "ICBHL-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
            }
            else
            {
                //$info = insurance_admin::where('type', '=',$request->type)->where('type_of_insurance_company',$request->type_of_insurance_company)->where('sub_type_of_insurance_company',$request->sub_type_of_insurance_company_property)->orderby('id','DESC')->first();

                $info = insurance_admin::orderby('id','DESC')->first();
                if(isset($info->insuranceid))
                {
                    $infoval1=explode('-',$info->insuranceid);
                    $infoval=$infoval1[2];
                }
                else
                {
                    $infoval=0;
                }
                if($request->sub_type_of_insurance_company_property == 'Personal Line') 
                {
                    $insid = "ICBPP-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
                else if($request->sub_type_of_insurance_company_property == 'Commercial Line')
                {
                    $insid = "ICBPC-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
                else
                {
                    $insid = "ICBCP-01-".str_pad($infoval + 1, 5, 0, STR_PAD_LEFT);
                }
            }
        }
        else
        {
            if($request->type_of_insurance_company == 'Health-Life')
            {
                $info = insurance_admin::where('type', '=',$request->type)->where('type_of_insurance_company',$request->type_of_insurance_company)->where('sub_type_of_insurance_company',$request->sub_type_of_insurance_company_healthlife)->orderby('id','DESC')->first();
                if(isset($info->insuranceid))
                {
                    $infoval1=explode('-',$info->insuranceid);
                    $infoval=$infoval1[2];
                }
                else
                {
                    $infoval=0;
                }
                if($request->sub_type_of_insurance_company_healthlife == 'Health Only') 
                {
                    $insid = "ICWHO-01-".str_pad($infoval + 1, 4, 0, STR_PAD_LEFT);
                }
                else if($request->sub_type_of_insurance_company_healthlife == 'Life Only')
                {
                    $insid = "ICWLO-01-".str_pad($infoval + 1, 4, 0, STR_PAD_LEFT);
                }
                else
                {
                    $insid = "ICWHL-01-".str_pad($infoval + 1, 4, 0, STR_PAD_LEFT);
                }
            }
            else
            {
               // $info = insurance_admin::where('type', '=',$request->type)->where('type_of_insurance_company',$request->type_of_insurance_company)->where('sub_type_of_insurance_company',$request->sub_type_of_insurance_company_property)->orderby('id','DESC')->first();

                $info = insurance_admin::orderby('id','DESC')->first();
                if(isset($info->insuranceid))
                {
                    $infoval1=explode('-',$info->insuranceid);
                    $infoval=$infoval1[2];
                }
                else
                {
                    $infoval=0;
                }
                if($request->sub_type_of_insurance_company_property == 'Personal Line') 
                {
                    $insid = "ICWPP-01-".str_pad($infoval + 1, 4, 0, STR_PAD_LEFT);
                }
                else if($request->sub_type_of_insurance_company_property == 'Commercial Line')
                {
                    $insid = "ICWPC-01-".str_pad($infoval + 1, 4, 0, STR_PAD_LEFT);
                }
                else
                {
                    $insid = "ICWCP-01-".str_pad($infoval + 1, 4, 0, STR_PAD_LEFT);
                }
            }
        }

        $insurance= new insurance_admin;       
        $insurance->company_name = $request->company_name;
        $insurance->type_of_insurance_company = $request->type_of_insurance_company;


        if(!empty($request->sub_type_of_insurance_company_property_all))
        {

            $selectedValuessub = $request->sub_type_of_insurance_company_property_all;
            $selectedValuesStringsub = implode(',', $selectedValuessub);
            
            $insurance->sub_type_of_insurance_company = $selectedValuesStringsub;
        }
        else
        {
            $insurance->sub_type_of_insurance_company = $request->sub_type_of_insurance_company_property;
        }
        $insurance->type = $request->type;
        $insurance->business_through = $request->business_through;
        $insurance->itype = $request->itype;
        $insurance->producer_no = $request->producer_no;
        if($request->itype == 'Denied')
        {
            $insurance->reason_denied = $request->reason_denied;
        }
        $insurance->insuranceid = $insid;
        $insurance->address = $request->address;
        $insurance->address2 = $request->address2;
        $insurance->city = $request->city;
        $insurance->state = $request->state;
        $insurance->zip = $request->zip;
        $insurance->country= $request->country;
        $insurance->telephone1= $request->telephone1;
        $insurance->telephone2= $request->telephone2;
        $insurance->ext1= $request->ext1;
        $insurance->ext2= $request->ext2;
        $insurance->fax= $request->fax;
        $insurance->telephone_type1= $request->telephone_type1;
        $insurance->telephone_type2= $request->telephone_type2;
        $insurance->email= $request->email;
        $insurance->website= $request->website;
        $insurance->type_of_insurance_company = $selectedValuesString;
       
        
        $insurance->fname= $request->fname;
        $insurance->mname= $request->mname;
        $insurance->lname= $request->lname;
        $insurance->cont_telephone_number1= $request->cont_telephone_number1;
        $insurance->cont_telephone_number2= $request->cont_telephone_number2;
        $insurance->cont_telephone_type1= $request->cont_telephone_type1;
        $insurance->cont_telephone_type2= $request->cont_telephone_type2;
        $insurance->cont_telephone_ext1= $request->cont_telephone_ext1;
        $insurance->cont_telephone_ext2= $request->cont_telephone_ext2;
        $insurance->cont_email= $request->cont_email;
        $insurance->cont_department= $request->cont_department;

        $bond_state = $request->bond_state;
        $type_of_bond= $request->type_of_bond;
        $obilgee_name= $request->obilgee_name;
        $commission_rate= $request->commission_rate;
        $random= $request->random;


        if(!empty($request->homepagedisplay))
        {
            $insurance->homepagedisplay = $request->homepagedisplay;
        }
        if($request->hasFile('insuranceCompanylogo'))
        {
            $file = $request->file('insuranceCompanylogo');
            $s3Path = s3_upload($file, 'internal/insuranceCompanylogo');
            $insurance->insuranceCompanylogo = basename($s3Path);
        }  

        $insurance->product_type= $request->product_type;
        $insurance->save();
            
        if($insurance){
            return redirect('employee/insurancecompany')->with('success','Successfully add Insurance Company');
        }else{
            return redirect()->route('employee/insurancecompany/create')->with('error', 'Something went wrong, please try again');
        }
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
       
        $emp= DB::table('employees')->where('id',Auth::user()->id)->first();    
        $insurance = insurance_admin::where('id',$id)->first(); 
        $conversations = DB::table('conversation_sheet')->where('type_user','Insurance Company')->where('insurancecompanyid',$id)->orderBy('created_at','desc')->get(); 
      $taskall = DB::table('tasks')->orderBy('created_at','desc')->get(); 
        $empfsc= DB::table('employees')->where('fname','!=','')->get();
        $relatedNames = DB::table('relatednames')->get();
        $relatedNames1 = DB::table('relatednames')->get();
        $notesRelated = DB::table('notesrelateds')->get();
        // print_r($notesRelated);exit;
        $notesRelated1 = DB::table('notesrelateds')->get();
        $insuranceCompany = DB::table('insurancecompany')->get();
        $listemployeeuser = DB::table('employees')->where('fname','!=','')->where('lname','!=','')->orderBy('fname', 'ASC')->get();
        $insurancecompany1 = DB::table('insurancecompany')->where('type','=','Insurance Company')->count();
        $insurancecompany = DB::table('insurancecompany')->where('type','=','Broker')->count();
        $customers = DB::table('customers')->get();
        $agentBroker = DB::table('agents')->get();
      $notes = DB::table('notes_sheet')->where('notetype_user','Insurance Company')->where('noteinsurancecompanyid',$id)->orderBy('created_at','desc')->get(); 
      $insContactData = DB::table('ins_contact_info')->where('ins_id',$id)->orderBy('created_at','desc')->get(); 
      $insApplicationRequirements = DB::table('ins_application_requirements')->orderBy('created_at','desc')->get(); 
      $insRatingData = DB::table('ins_rating_info')->where('ins_id',$id)->orderBy('created_at','desc')->get(); 
      $insCommissionData = DB::table('ins_commission_info')->where('ins_id',$id)->orderBy('created_at','asc')->get();
      $insQuestionData = DB::table('insurance_company_question_answers')->where('ins_id',$id)->orderBy('created_at','asc')->get(); 
      $producttype_val12='';
        if(isset($request->id)){
              $producttype_val12=$request->id;
        }else{
            $producttype_val12='';
        }
        // exit;
        $bond = product_bond::All();
        $product =Product::where('producttype','=','Personal')->get();
        $product1 =Product::where('producttype','=','Commercial')->get();
        $product2 =Product::where('producttype','=','Life')->get();
        $product3 =Product::where('producttype','=','Health')->get();
        $category = Productcategory::All();
        $industries_list=DB::table('industries_master')->get();
//        
//        $industries_list = Product::select('industries_master.*','industries_master.id as industries_master_id')
//                ->join('industries_master','industries_master.id','products.industry_id')
//                ->groupBy('products.industry_id')->get();
        
        $insuranceProduct = Product::select('products.*','products.id as products_id')
                ->join('insurance_product','insurance_product.product_id','products.id')
                ->join('industries_master','industries_master.id','products.industry_id')
                ->where('insurance_product.insurance_id',$id)->get();
        
        $product_insurance = Product::select('industries_master.*','industries_master.id as industries_master_id')
                ->join('insurance_product','insurance_product.product_id','products.id')
                ->join('industries_master','industries_master.id','products.industry_id')
                ->where('insurance_product.insurance_id',$id)->groupBy('products.industry_id')->get();
                $ratings = DB::table('ratings')->get();
//        echo"<pre>";print_r($product_insurance);die;
$used_requirements = array();
$ins_app_requirements = DB::table('ins_app_requirements')->where('ins_id',$id)->get();
    foreach($ins_app_requirements as $req)
    {
        array_push($used_requirements,$req->requirement);
    }
    $typesofbonds = DB::table('typeofbonds')->get();
    $typeofbonds_names = DB::table('typeofbonds_names')->get();
    $InsuranceCompanies = DB::table('insurancecompany')->where('type','Insurance Company')->orderBy('company_name','ASC')->get();
    $usedInsuranceCompaniesForCommission = array();

    $insLicenseData = DB::table('ins_license')->where('ins_id',$id)->orderBy('created_at','desc')->get();
    $insuranceBond = DB::table('insurance_bond')->where('insurance_id',$id)->get();
    $usedPersonalBonds = array();
    $usedCommercialBonds = array();
    foreach($insuranceBond as $bond)
    {
        if($bond->bond_category == 'personal')
        {
            array_push($usedPersonalBonds,$bond->id);
        }
        else
        {
            array_push($usedCommercialBonds,$bond->id);
        }
    }
    
    $insuranceProductBond = DB::table('product_bond')->get();
    $licence_states = array();
    $usa_licences = 0;
    $ind_licences = 0;
    foreach($insLicenseData as $inslic)
    {
        if($inslic->country == 'USA') 
        {
            $usa_licences++;
        }
        else
        {
            $ind_licences++;
        }
        array_push($licence_states,$inslic->state);
    }

    $ratings_used = array();
    foreach($insRatingData as $insRating)
    {
        array_push($ratings_used,$insRating->rating_company);
    }

    
    $ratings = DB::table('ratings')->get();
    foreach($insCommissionData as $commission)
    {
        array_push($usedInsuranceCompaniesForCommission,$commission->commission_insurance_company);
    }
        return view('/employee/insurance/edit',compact(['emp','insurance','conversations','notes','taskall','empfsc','relatedNames','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','insContactData','bond','product','product1','category','producttype_val12','product2','product3','industries_list','product_insurance','insuranceProduct','ratings','insQuestionData','insApplicationRequirements','insRatingData','insCommissionData','used_requirements','typesofbonds','typeofbonds_names','InsuranceCompanies','usedInsuranceCompaniesForCommission','ins_app_requirements','insLicenseData','insuranceBond','usedPersonalBonds','usedCommercialBonds','insuranceProductBond','licence_states','usa_licences','ind_licences','ratings_used']));
    }

    public function addnotesrelated(Request $request) {
        // echo "<pre>";
        // print_r($_REQUEST);die;

        $this->validate($request, [
            'notetype_user' => 'required',
            'notesrelatedcat' => 'required',
        ]);

        $notedate = date('Y-m-d',strtotime($request->notedate));
        $noteday = $request->noteday;
        $notetime = $request->notetime;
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
            'notes' => $notes,
        ]);
        if($notetype_user == 'EE-User')
        {
            $redirect_link = 'employee/employee/'.$noteemployeeuserid.'/edit?tab=10&active=2';
        }
        else if($notetype_user == 'Insurance Company')
        {
            $redirect_link = 'employee/insurancecompany/'.$noteinsurancecompanyid.'/edit?tab=8&active=2';
        }
        else if($notetype_user == 'Customer')
        {
            $redirect_link = 'employee/customer/'.$notecustomerid.'/edit?tab=9&active=2';
        }
        else
        {
            $redirect_link = 'employee/agent/'.$noteagentagency.'/edit?tab=8&active=2';
        }

        return redirect($redirect_link)->with('success', 'Note Added Successfully');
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

        $tabtoredirect = $request->redirect_tab;
        $itype = $request->itype;
        
        if($tabtoredirect == '1')
        {
            $insurance= insurance_admin::find($id);            
            
            $insurance->company_name = $request->company_name;
            $insurance->type = $request->type;

            
             $selectedValues = $request->type_of_insurance_company;
            $selectedValuesString = implode(',', $selectedValues);
            $insurance->type_of_insurance_company = $selectedValuesString;

            

            $selectedValues1 = $request->sub_type_of_insurance_company_healthlife;
            $selectedValuesString1 = implode(',', $selectedValues1);
            $insurance->sub_type_of_insurance_company = $selectedValuesString1;
            /*if($request->type == 'Insurance Company')
            {
                if($request->type_of_insurance_company == 'Health-Life')
                {
                    $insurance->sub_type_of_insurance_company = $request->sub_type_of_insurance_company_healthlife;
                }
                else
                {
                    $insurance->sub_type_of_insurance_company = $request->sub_type_of_insurance_company_property;
                }
            }*/
            $insurance->address = $request->address;
            $insurance->address2 = $request->address2;
            $insurance->city = $request->city;
            $insurance->state = $request->state;
            $insurance->zip = $request->zip;
            $insurance->country= $request->country;
            $insurance->telephone1= $request->telephone1;
            $insurance->telephone2= $request->telephone2;
            $insurance->ext1= $request->ext1;
            $insurance->ext2= $request->ext2;
            $insurance->fax= $request->fax;
            $insurance->telephone_type1= $request->telephone_type1;
            $insurance->telephone_type2= $request->telephone_type2;
            $insurance->email= $request->email;
            $insurance->website= $request->website;
            $insurance->status= $request->status;
            $insurance->business_through = $request->business_through;
            $insurance->producer_no = $request->producer_no;
            if(!empty($request->homepagedisplay))
            {
                $insurance->homepagedisplay = $request->homepagedisplay;
            }
            if($request->hasFile('insuranceCompanylogo'))
            {
                $file = $request->file('insuranceCompanylogo');
                $s3Path = s3_upload($file, 'internal/insuranceCompanylogo');
                $insurance->insuranceCompanylogo = basename($s3Path);
            }  
            
            $insurance->update();
        }
        if($tabtoredirect == '9')
        {
            $insurance= insurance_admin::find($id);

            if ($insurance->itype != $itype) {
               
                $insurancestatus = new Insurance_company_status_history;       
                $insurancestatus->status = $request->itype;
                $insurancestatus->ins_id = $id;
                $insurancestatus->date = $request->application_submitted_date;
                $insurancestatus->save();
            }
            $insurance->application_through = $request->application_through;
            $insurance->itype = $itype;
            if($request->application_through == 'Email Submission' || $request->application_through == 'Online Submission')
            {
                $insurance->application_link = $request->application_through_link;
            }
            else
            {
                $insurance->paper_submission_address = $request->paper_submission_address;
                $insurance->paper_submission_city = $request->paper_submission_city;
                $insurance->paper_submission_state = $request->paper_submission_state;
                $insurance->paper_submission_zip = $request->paper_submission_zip;
            }
            if(isset($request->application_document) && $request->application_document!=''){
                $s3Path = s3_upload($request->application_document, 'public_main/application_document');
                $application_document = basename($s3Path);
            }
            else
            {
                $application_document='';
            }
            $insurance->application_document = $application_document;
            if($request->application_completed_date)
            {
                $insurance->application_completed_date = date('Y-m-d',strtotime($request->application_completed_date));
            }
            else
            {
                $insurance->application_completed_date = null;
            }
            if($request->application_submitted_date)
            {
                $insurance->application_submitted_date = date('Y-m-d',strtotime($request->application_submitted_date));
            }
            else
            {
                $insurance->application_submitted_date = null;
            }
            
            $insurance->application_completed_by = 'Admin';
            $insurance->application_submitted_by = 'Admin';
            $insurance->application_note = $request->application_status_note;
            $insurance->application_status = $request->application_status;
            $insurance->hold_reject_reason = $request->reason_hold_reject;
            if($itype == 'Denied')
            {
                $insurance->reason_denied = $request->reason_denied;
            }
            $insurance->update();

            $ins_app_requirements = DB::table('ins_app_requirements')->where('ins_id',$id)->get();
            $is_done = $request->application_req;
            // print_r($is_done);exit;
            foreach($ins_app_requirements as $req)
            {          
                if(array_key_exists($req->id,$is_done)) 
                {
                    $data = array(
                        'is_done' => 1
                    );
                }     
                else
                {
                    $data = array(
                        'is_done' => 0
                    );
                }
                
                $update = DB::table('ins_app_requirements')->where('id',$req->id)->update($data);
            }
        }

        if($tabtoredirect == '10')
        {
            $insurance= insurance_admin::find($id);
            $insurance->as_of_rating = $request->as_of_rating;
            $insurance->rating = $request->rating;
            $insurance->rating_company = $request->rating_company;
            $insurance->update();
        }
        if($tabtoredirect == '3')
        {
            
            $insurance= insurance_admin::find($id);
            if(isset($request->product_type)){
                
                $insurance->product_type = implode(',', $request->product_type) ?? null;
            }
            else
            {
                $insurance->product_type = '';
            }
            $insurance->update();
        }
        if($tabtoredirect == '12')
        {
            if(isset($request->answer))
            {
                $question_answers = $request->answer;
                foreach($question_answers as $key => $answer)
                {
                    DB::table('insurance_company_question_answers')->where('id',$key)->update(array(
                        'answer' => $answer
                    ));
                }
            }
        }

        if($tabtoredirect)
        {
            return redirect('employee/insurancecompany/'.$id.'/edit?tab='.$tabtoredirect)->with('success','Insurance company update successfully');
        }
        else
        {
            return redirect()->back()->with('success','Successfully Update Insurance Company');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        insurance_admin::where('id',$id)->delete();
        return redirect(route('insurancecompany.index'));
    }
    public function emailValidation(Request $request)
    {
        $email= insurance_admin::where('email',$request->email)->get()->first();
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
    
    public function addINSContactInfo(Request $request)
    {

        $requestData = $request->all();
        
        $insert2 = DB::table('ins_contact_info')->insert([
                'ins_id'               => $requestData['id'],
                'ins_name'             => $requestData['name'],
                'ins_department'       => $requestData['department'],
                'ins_position'         => $requestData['position'],
                'ins_direct_call'      => $requestData['direct_call'],
                'ins_direct_call_type' => $requestData['direct_call_type'],
                'ins_ext'              => $requestData['ext'],
                'ins_email'            => $requestData['email'],
                'ins_notes'            => $requestData['notes'],
            ]);
        
        $data = [];
         $data['message'] = 'Contact added Successfully';
         $data['data'] = $insert2;
        return response()->json($data); 

    }
    public function addInsRatingInfo(Request $request)
    {

        $requestData = $request->all();
       
       $insert2 = DB::table('ins_rating_info')->insert([
                'ins_id'         => $requestData['id'],
                'rating_company' => $requestData['rating_company'],
                'rating'         => $requestData['rating'],
                'as_of_rating'   => $requestData['as_of_rating'],
            ]);
       
        $data = [];
         $data['message'] = 'Rating added Successfully';
         $data['data'] = $insert2;
        return response()->json($data); 

    }
    public function addInsLicenseInfo(Request $request)
    {
        $requestData = $request->all();
        
        $insert2 = DB::table('ins_license')->insert([
                'ins_id'     => $requestData['id'],
                'country'    => $requestData['country'],
                'state'      => $requestData['state'],
                'license_no' => $requestData['license_no'],
            ]);
        
        $data = [];
         $data['message'] = 'License added Successfully';
         $data['data'] = $insert2;
         $message = 'License added successfully!'; // Replace this with your desired message
        $request->session()->flash('success', $message);
        return response()->json($data); 

    }
    public function addInsQuestionInfo(Request $request)
    {

        $requestData = $request->all();
        
        $insert2 = DB::table('insurance_company_question_answers')->insert([
                    'ins_id'   => $requestData['id'],
                    'question' => $requestData['question'],
                ]);
        
        $data = [];
         $data['message'] = 'Question added Successfully';
         $data['data'] = $insert2;
        return response()->json($data); 

    }
    public function addInsCommissionInfo(Request $request)
    {
        $requestData = $request->all();
        
        $insert2 = DB::table('ins_commission_info')->insert([
                'ins_id'                       => $requestData['id'],
                'commission_insurance_company' => $requestData['commission_insurance_company'],
                'commission_type_of_billing'   => $requestData['commission_type_of_billing'],
                'ins_commission_rate'          => $requestData['ins_commission_rate'],
                'commission_note'              => $requestData['commission_note'],
            ]);
        
        $data = [];
         $data['message'] = 'Commission added Successfully';
         $data['data'] = $insert2;
        return response()->json($data); 

    }
    public function editINSContactInfo(Request $request)
    {
        $returnValue = DB::table('ins_contact_info')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }
    public function editInsRatingInfo(Request $request)
    {
        $returnValue = DB::table('ins_rating_info')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }
    public function editINSLicenseInfo(Request $request)
    {
        $returnValue = DB::table('ins_license')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }
    public function editINSQuestionInfo(Request $request)
    {
        $returnValue = DB::table('insurance_company_question_answers')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }
    public function editINSCommissionInfo(Request $request)
    {
        $returnValue = DB::table('ins_commission_info')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }
    public function editInsBondInfo(Request $request)
    {
        $returnValue = DB::table('insurance_bond')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }
    public function updateINSContactInfo(Request $request){
        $requestData = $request->all();
        $editContactData = [];
        $editContactData['id'] = $requestData['editcontactid'];
        $editContactData['ins_id'] = $requestData['edit_ins_id'];
        $editContactData['ins_name'] = $requestData['edit_name'];
        $editContactData['ins_department'] = $requestData['edit_department'];
        $editContactData['ins_position'] = $requestData['edit_position'];
        $editContactData['ins_direct_call'] = $requestData['edit_direct_call'];
        $editContactData['ins_direct_call_type'] = $requestData['edit_direct_call_type'];
        $editContactData['ins_ext'] = $requestData['edit_ext'];
        $editContactData['ins_email'] = $requestData['edit_email'];
        $editContactData['ins_notes'] = $requestData['edit_notes'];
         $update = DB::table('ins_contact_info')->where('id', $editContactData['id'])->update($editContactData);
         $data = [];
         $data['message'] = 'Contact Update Successfully';
         $data['data'] = $update;
         return response()->json($data); 
    }
    public function updateINSLicenseInfo(Request $request){
        $requestData = $request->all();
//         echo"<pre>";print_r($requestData);die;
        $editContactData = [];
        $editContactData['id'] = $requestData['editlicenseid'];
        $editContactData['ins_id'] = $requestData['edit_ins_id'];
        $editContactData['country'] = $requestData['edit_country'];
        $editContactData['state'] = $requestData['edit_state'];
        $editContactData['license_no'] = $requestData['edit_license_no'];
         $update = DB::table('ins_license')->where('id', $editContactData['id'])->update($editContactData);
         $data = [];
         $data['message'] = 'License Update Successfully';
         $data['data'] = $update;
         return response()->json($data); 
    }
    public function updateInsQuestionInfo(Request $request){
        $requestData = $request->all();
        $editQuestionData = [];
        $editQuestionData['ins_id'] = $requestData['edit_ins_id'];
        $editQuestionData['question'] = $requestData['question'];
         $update = DB::table('insurance_company_question_answers')->where('id', $requestData['editquestionid'])->update($editQuestionData);
         $data = [];
         $data['message'] = 'Question Update Successfully';
         $data['data'] = $update;
         return response()->json($data); 
    }
    public function updateInsCommissionInfo(Request $request){
        $requestData = $request->all();
        $editQuestionData = [];
        $editQuestionData['ins_id'] = $requestData['edit_ins_id'];
        $editQuestionData['commission_insurance_company'] = $requestData['commission_insurance_company'];
        $editQuestionData['commission_type_of_billing'] = $requestData['commission_type_of_billing'];
        $editQuestionData['ins_commission_rate'] = $requestData['ins_commission_rate'];
        $editQuestionData['commission_note'] = $requestData['commission_note'];
         $update = DB::table('ins_commission_info')->where('id', $requestData['editcommissionid'])->update($editQuestionData);
         $data = [];
         $data['message'] = 'Commission Update Successfully';
         $data['data'] = $update;
         return response()->json($data); 
    }
    public function updateInsBondInfo(Request $request){
        $requestData = $request->all();
        $editBondData = [];
        $editBondData['insurance_id'] = $requestData['edit_ins_id'];
        $editBondData['commission_rate'] = $requestData['commission_rate'];
         $update = DB::table('insurance_bond')->where('id', $requestData['editbondid'])->update($editBondData);
         $data = [];
         $data['message'] = 'Bond Update Successfully';
         $data['data'] = $update;
         return response()->json($data); 
    }
    
    public function product_list(Request $request){
        // echo $request->input('product_type'); 
       echo $type="Personal";
    //   $html='';
    //   $i=1;
        $statecount=DB::table('products')->where('producttype','=', $type)->get();
        print_r($statecount);
    //     $html.=  '<tr>';
    //     foreach($statecount as $s_list){
            
    //         $html.='<td style="padding-left: 15px;"><input type="checkbox" value="'.$s_list->productname.'" name="state"> </td>';
    //         $html.='<td style="padding-left: 15px;"><lable>'.$s_list->productname.'</lable></td>';
            
    //          $i++;
    //     }
    //     $html.=  '</tr>';
    // //  echo $html;
    //          return response()->json([
    //                 'statecount'     => $html,
                   
    //             ]);
    }
    
    public function updatecoversationsheet_ico(Request $request)
    {

         $requestData = $request->all();
        // echo"<pre>";print_r($requestData);die;
         $editData = [];
         $editData['id'] = $requestData['cs_id'];
         $editData['user_id'] = $requestData['ico_id'];
        $editData['creattiondate'] = $requestData['date'];
        $editData['day'] = $requestData['day'];
        $editData['time'] = $requestData['time'];
        $editData['conrelatedname'] = $requestData['edittype_user_edit_conversation'];
        $editData['conrelatedname'] = $requestData['conrelatedname'];
        if($requestData['employeeuserid']!=''){
        $editData['employeeuserid'] = $requestData['employeeuserid'];
        }else{
            $editData['employeeuserid']='';
        }
        if($requestData['editinsurancecompanyid']!=''){
        $editData['insurancecompanyid'] = $requestData['editinsurancecompanyid'];
        }else{
            $editData['insurancecompanyid']='';
        }
        if($requestData['editcustomerid']!=''){
        $editData['customerid'] = $requestData['editcustomerid'];
        }else{
            $editData['customerid']='';
        }
        if($requestData['editagentbrokerid']!=''){
        $editData['agentbrokerid'] = $requestData['editagentbrokerid'];
        }else{
            $editData['agentbrokerid']='';
        }
        $editData['condescription'] = $requestData['condescription'];
        $editData['connotes'] = $requestData['connotes'];
        $insert2 = DB::table('conversation_sheet')->insert([
                'creattiondate'      => $editData['creattiondate'],
                'day'                => $editData['day'],
                'time'               => $editData['time'],
                'conrelatedname'     => $editData['conrelatedname'],
                'employeeuserid'     => $editData['employeeuserid'],
                'insurancecompanyid' => $editData['insurancecompanyid'],
                'customerid'         => $editData['customerid'],
                'agentbrokerid'      => $editData['agentbrokerid'],
                'condescription'     => $editData['condescription'],
                'connotes'           => $editData['connotes'],
                'user_id'            => $editData['user_id'],
            ]);
        //  DB::table('conversation_sheet')->where('id', $editData['id'])->update($editData);
         return back()->with('success','Your Record update Successfully'); 
        //  return redirect('employee/employee')->with('success','Successfully add Employee');
    }
    
    public function deletecoversationsheet(Request $request, $id)
    {
        $conversation = DB::table('conversation_sheet')->where('id',$id)->first();
        DB::table('conversation_sheet')->where('id',$id)->delete();
        $message = 'Conversation sheet Deleted Successfully'; // Replace this with your desired message
        $request->session()->flash('error', $message);
        echo '1';
    }

    public function deletenotesheet($id)
    {
        $notes = DB::table('notes_sheet')->where('id',$id)->first();
        DB::table('notes_sheet')->where('id',$id)->delete();
        return redirect('employee/insurancecompany/'.$notes->noteinsurancecompanyid.'/edit?tab=8&active=2')->with('error','Notes Deleted Successfully');
    }
    
    public function updatecoversationsheet(Request $request)
    {
        $requestData = $request->all();
        $editData = [];
        $editData['id'] = $requestData['cs_id'];
        $editData['creattiondate'] = date('Y-m-d',strtotime($requestData['date']));
        $editData['day'] = $requestData['day'];
        $editData['time'] = $requestData['time'];
        $editData['conrelatedname'] = $requestData['edittype_user_edit_conversation'];
        $editData['conrelatedname'] = $requestData['conrelatedname'];
        if($requestData['edittype_user_edit_conversation'] == 'EE-User'){
            $editData['employeeuserid'] = $requestData['editemployeeuserid'];
        } elseif($requestData['edittype_user_edit_conversation'] == 'Insurance Company'){
            $editData['insurancecompanyid'] = $requestData['editinsurancecompanyid'];
        }elseif($requestData['edittype_user_edit_conversation'] == 'Customer'){
            $editData['customerid'] = $requestData['editcustomerid'];
        }elseif($requestData['edittype_user_edit_conversation'] == 'Agent/Agency'){
            $editData['agentbrokerid'] = $requestData['editagentbrokerid'];
        }
        $type_user = $requestData['edittype_user_edit_conversation'];
        if($type_user=='EE-User')
        {
            $employeeuserid=$request->employeeuserid;    
            $redirect = "employee/".$employeeuserid;
            $active = "tab=10&active=1";
        }
        
        
        if($type_user == 'Insurance Company')
        {
            $insurancecompanyid=$request->insurancecompanyid;   
            $redirect = "insurancecompany/".$insurancecompanyid; 
            $active = "tab=8&active=1";
        }
        
        
        if($type_user == 'Customer')
        {
            $customerid=$request->customerid;    
            $redirect = "customer/".$customerid; 
            $active = "tab=9&active=1";
        }
        
        if($type_user == 'Agent/Agency')
        {
            $agentbrokerid=$request->editagentbrokerid;  
            $redirect = "agent/".$agentbrokerid;   
            $active = "tab=8&active=1";
        }
        
        $editData['condescription'] = $requestData['condescription'];
        $editData['connotes'] = $requestData['connotes'];
        DB::table('conversation_sheet')->where('id', $editData['id'])->update($editData);
        return redirect('employee/'.$redirect.'/edit?'.$active)->with('success','Conversation sheet Updated Successfully');
    }

    public function editnotesheet(Request $request)
    {
        $returnValue = DB::table('notes_sheet')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }

    public function updatenotesheet(Request $request)
    {

         $requestData = $request->all();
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
         DB::table('notes_sheet')->where('id', $editNoteData['id'])->update($editNoteData);
         if($type_user == 'EE-User')
        {
            $redirect_link = 'employee/employee/'.$requestData['editnoteemployeeuserid'].'/edit?tab=10&active=2';
        }
        else if($type_user == 'Insurance Company')
        {
            $redirect_link = 'employee/insurancecompany/'.$requestData['editnoteinsurancecompanyid'].'/edit?tab=8&active=2';
        }
        else if($type_user == 'Customer')
        {
            $redirect_link = 'employee/customer/'.$requestData['editnotecustomerid'].'/edit?tab=9&active=2';
        }
        else
        {
            $redirect_link = 'employee/agent/'.$requestData['editnoteagentbrokerid'].'/edit?tab=8&active=2';
        }
          return redirect($redirect_link)->with('success', 'Note Updated Successfully');
    }
    
    public function addcoversationsheet(Request $request)
    {
        $this->validate($request,[
            'conrelatedname' =>'required',
        ]);
                
    
        $date=$request->date;
        $day=$request->day;
        $time=$request->time;
        $type_user=$request->type_user_add ?? $request->type_user;
        
        if($request->employeeuserid!='')
        {
            $employeeuserid=$request->employeeuserid;    
            $redirect = "employee/".$employeeuserid;
            $active = "tab=10&active=1";
        }
        else
        {
            $employeeuserid = null;
        }
        
        if($request->insurancecompanyid!='')
        {
            $insurancecompanyid=$request->insurancecompanyid;   
            $redirect = "insurancecompany/".$insurancecompanyid; 
            $active = "tab=8&active=1";
        }
        else
        {
            $insurancecompanyid = null;
        }
        
        if($request->customerid!='')
        {
            $customerid=$request->customerid;    
            $redirect = "customer/".$customerid; 
            $active = "tab=9&active=1";
        }
        else
        {
            $customerid = null;
        }
        
        if($request->agentbrokerid!='')
        {
            $agentbrokerid=$request->agentbrokerid;  
            $redirect = "agent/".$agentbrokerid;   
            $active = "tab=8&active=1";
        }
        else
        {
            $agentbrokerid = null;
        }
        
        $conrelatedname=$request->conrelatedname;
        $condescription=$request->condescription;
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
                   'condescription' =>$condescription,
                   'connotes' =>$connotes,
            ]);     
       
        if($returnValue){
            return redirect('employee/'.$redirect.'/edit?'.$active)->with('success','Conversation sheet Added Successfully');
        }
    }
    
    public function saveInsuranceProduct(Request $request)
    {
        $requestData = $request->all();
        $insurance = DB::table('insurancecompany')->where('id',$requestData['insurance_id'])->first();
        $product_types = explode(',',$insurance->product_type);
        if(!in_array('Commercial',$product_types))
        {
            array_push($product_types,'Commercial');
            $productTypes = implode(',',$product_types);
            $updateIns = DB::table('insurancecompany')->where('id',$requestData['insurance_id'])->update(['product_type' => $productTypes]);
        }
        $requestData['insu'] = array_values($requestData['insu']);
        $requestDataStates = array_filter($requestData['insu'][1]);
        $requestDataproducts = array_filter($requestData['insu'][0]);

        // echo "<pre>";
        // print_r($requestDataStates);exit;
        
        foreach ($requestDataStates as $key => $value) {         
            $insurance_product = $requestDataproducts;    
            $insurance_product_id = $insurance_product[$key];
            $productData = Product::where('id', $insurance_product_id)->first();
            // echo "<pre>";print_r($productData);exit;
            insurance_product::updateOrCreate(
            [
                'insurance_id' => $requestData['insurance_id'],
                'product_type' => $requestData['product_type'],
                'product_id' => $insurance_product_id,
                'country' => $productData->country,
                'industry_id' => $productData->industry_id,
            ],[
                'insurance_id' => $requestData['insurance_id'],
                'product_type' => $requestData['product_type'],
                'product_id' => $insurance_product_id,
                'country' => $productData->country,
                'industry_id' => $productData->industry_id,
            ]);
            insurance_state_product::where('insurance_id',$requestData['insurance_id'])->where('product_id',$insurance_product_id)->delete();
            
            insurance_state_product::create([
                'insurance_id' => $requestData['insurance_id'],
                'product_id' => $insurance_product_id,
                'state_code' => $value,
            ]);
            
        }
        return redirect('employee/insurancecompany/'.$requestData['insurance_id'].'/edit?tab=3&active=commercial')->with('success','Record Added Successfully');     
    }

    public function trim_array($Array)
    {
        foreach ($Array as $value) {
            if(trim($value) === '') {
                $index = array_search($value, $Array);
                unset($Array[$index]);
            }
        }
        return $Array;
    }

    public function editcoversationsheet(Request $request)
    {
//         echo "<pre>";
//         print_r($request->all());die;
        $taskall = DB::table('tasks')->orderBy('created_at','desc')->get(); 
        $empfsc= DB::table('employees')->where('fname','!=','')->get();
        $relatedNames = DB::table('relatednames')->get();
        $relatedNames1 = DB::table('relatednames')->get();
        $notesRelated = DB::table('notesrelateds')->get();
        $notesRelated1 = DB::table('notesrelateds')->get();
        $insuranceCompany = DB::table('insurancecompany')->get();
        $listemployeeuser = DB::table('employees')->where('fname','!=','')->where('lname','!=','')->orderBy('fname', 'ASC')->get();
        $insurancecompany1 = DB::table('insurancecompany')->where('type','=','Insurance Company')->count();
        $insurancecompany = DB::table('insurancecompany')->where('type','=','Broker')->count();
        $returnValue = DB::table('conversation_sheet')->where('id',$request->id)->get()->toArray()[0];
//        return view('Mohan-BA-Admin.employee.conversation_model')->with(['returnValue'=>$returnValue,'relatedNames'=>$relatedNames,'insuranceCompany'=>$insuranceCompany,'listemployeeuser'=>$listemployeeuser]);
        return response()->json($returnValue);  
    }
    
    public function deleteInsuranceProduct(Request $request)
    {
//        echo"<pre>";print_r($request->all());die;
        DB::table('insurance_product')->where('insurance_id',$request->insurance_id)
                ->where('product_type',$request->product_type)
                ->where('product_id',$request->product_id)->delete();
        
        return redirect('employee/insurance/'.$request->insurance_id.'/edit#3')->with('error','Record deleted Successfully');
    }

    public function deleteInsuranceBond(Request $request,$id)
    {
        DB::table('insurance_bond')->where('id',$id)->delete();
        
        return redirect('employee/insurancecompany/'.$request->insurance_id.'/edit?tab=3&active=bond')->with('error','Insurance bond deleted Successfully');
    }
    
    public function saveStateInsuranceProduct(Request $request)
    {
        $requestData = $request->all();
//        echo"<pre>";print_r($requestData);die;
        if(isset($requestData['states'])){
            insurance_product::updateOrCreate([
                        'insurance_id' => $requestData['insuranceId'],
                        'product_type' => $requestData['productType'],
                        'product_id' => $requestData['productId'],
                        'country' => $requestData['countryName'],
                        'industry_id' => $requestData['industryId'],
                    ]);
//                echo"<pre>";print_r($returnValue1);die;
//            insurance_state_product::where('insurance_id',$requestData['insuranceId'])
//                        ->where('product_id',$requestData['productId'])->delete();
            foreach($requestData['states'] as $val){
                $returnValue = insurance_state_product::create([
                        'insurance_id' => $requestData['insuranceId'],
                        'product_id' => $requestData['productId'],
                        'state_code' => $val,
                    ]);
            }
            if($returnValue){
                $data['data'] = 'true';
                return response()->json($data);
            }
        }
    }
    
    public function stateNameEditInsurance(Request $request){
        $html='';
        $i=1;
          $productData = Product::join('insurance_state_product','insurance_state_product.product_id','products.id')
                      ->where('insurance_state_product.insurance_id',$request->input('insuranceId'))
                      ->where('products.id',$request->input('productId'))->get()->toArray();
          $countryCode=Country::where('code','=', $request->input('country_name'))->first();
          
          $statecount= \App\admin\State::select("statemaster.*")
                  ->leftjoin('product_state_master','product_state_master.state_code','statemaster.code','left')
                  ->where('statemaster.countrycode','=', $countryCode->code)                
                  ->where('product_state_master.product_id',$request->input('productId'))->get();
          $statecount = json_decode($statecount, true);
  
          foreach($statecount as $key=>$state){
              foreach($productData as $product){
                  if($product['state_code'] == $state['code']){
                      $statecount[$key]['checkbox'] = 'true';
                  }
              
              }
          }
          $html.=  '<tr>';
          foreach($statecount as $s_list){
              if(isset($s_list['checkbox'])){
                  $html.='<td style="padding-left: 15px;"><input type="checkbox" value="'.$s_list['code'].'" checked name="state[]"> </td>';
              }else{
                  $html.='<td style="padding-left: 15px;"><input type="checkbox" value="'.$s_list['code'].'" name="state[]"> </td>';
              }
              $html.='<td style="padding-left: 15px;"><lable>'.$s_list['code'].'</lable></td>';
              if($i % 8 == 0){
              $html.=  '</tr>';
              };
              if($i % 8 == 0){
              $html.=  '<tr>';
              };
               $i++;
          }
       
               return response()->json([
                      'statecount'     => $html,
                     
                  ]);
      }
      
      public function updateStateInsuranceProduct(Request $request)
      {
          $requestData = $request->all();
  //        echo"<pre>";print_r($requestData);die;
          if(isset($requestData['state'])){
              $a = insurance_state_product::where('insurance_id',$requestData['insuranceId'])
                          ->where('product_id',$requestData['product_id'])->delete();
  //            echo"<pre>";print_r($requestData);die;
              foreach($requestData['state'] as $val){
                  $returnValue = insurance_state_product::create([
                          'insurance_id' => $requestData['insuranceId'],
                          'product_id' => $requestData['product_id'],
                          'state_code' => $val,
                      ]);
              }
              if($returnValue){
                  return redirect('employee/insurancecompany/'.$requestData['insuranceId'].'/edit?tab=3&active=commercial')->with('success','Record Added Successfully');
              }
          }
      }

    public function addRatingCompany(Request $request) {
        if (DB::table('ratings')->where('company_name', '=', $request->rating_company_name)->exists()) {
        } else {
           $ratingcompany = DB::table('ratings')->insert([
                    'company_name' => $request->rating_company_name,
                    'website'      => $request->rating_company_website,
                    'note'         => $request->rating_company_note,
                    'created_at'   => date('y-m-d H:i:s'),
                ]);
            if ($ratingcompany) {
                return response()->json([
                            'status' => 'success',
                            'rating_company_name' => $request->rating_company_name]);
            } else {
                return response()->json([
                            'status' => 'error']);
            }
        }
    }

    public function addRequirements(Request $request) {
        if (DB::table('ins_application_requirements')->where('requirement', '=', $request->requirement)->exists()) {
            
        } else {
           $ratingcompany = DB::table('ins_application_requirements')->insert([
                    'requirement' => $request->requirement,
                    'created_at'  => date('y-m-d H:i:s'),
                ]);
            if ($ratingcompany) {
                return response()->json([
                            'status' => 'success',
                            'requirement' => $request->requirement]);
            } else {
                return response()->json([
                            'status' => 'error']);
            }
        }
    }
    
    public function addInsApplicationRequirement(Request $request) {
        if (DB::table('ins_app_requirements')->where('requirement', '=', $request->requirement)->where('ins_id',$request->ins_id)->exists()) {
            
        } else {
            
            $ratingcompany = DB::table('ins_app_requirements')->insert([
                    'requirement' => $request->requirement,
                    'ins_id'      => $request->ins_id,
                    'created_at'  => date('y-m-d H:i:s'),
                ]);
            
            if ($ratingcompany) {
                return response()->json([
                            'status' => 'success',
                            'requirement' => $request->requirement]);
            } else {
                return response()->json([
                            'status' => 'error']);
            }
        }
    }

    public function deleteINSContactInfo($id)
    {
        $insContact = DB::table('ins_contact_info')->where('id',$id)->first();
        DB::table('ins_contact_info')->where('id',$id)->delete();
        return redirect('employee/insurancecompany/'.$insContact->ins_id.'/edit?tab=2')->with('error','Contact Deleted Successfully'); 
    }
    public function deleteINSLicenseInfo(Request $request, $id)
    {
        $ins_id = $request->ins_id;
        DB::table('ins_license')->where('id',$id)->delete();
        return redirect('employee/insurancecompany/'.$ins_id.'/edit?tab=5&active=licence')->with('error','License Deleted Successfully');
    }
    public function deleteINSQuestionInfo(Request $request, $id)
    {
        $ins_id = $request->ins_id;
        DB::table('insurance_company_question_answers')->where('id',$id)->delete();
        return redirect('employee/insurancecompany/'.$ins_id.'/edit?tab=13')->with('error','Question Deleted Successfully');
    }
    public function deleteInsCommissionInfo(Request $request, $id)
    {
        $ins_id = $request->ins_id;
        DB::table('ins_commission_info')->where('id',$id)->delete();
        return redirect('employee/insurancecompany/'.$ins_id.'/edit?tab=12')->with('error','Commission Deleted Successfully');
    }
    public function deleteINSRatingInfo(Request $request, $id)
    {
        $ins_id = $request->ins_id;
        DB::table('ins_rating_info')->where('id',$id)->delete();
        return redirect('employee/insurancecompany/'.$ins_id.'/edit?tab=10')->with('error','Rating Deleted Successfully');
    }
    public function deleteInsAppRequirementInfo(Request $request, $id)
    {
        $ins_id = $request->ins_id;
        DB::table('ins_app_requirements')->where('id',$id)->delete();
        return redirect('employee/insurancecompany/'.$ins_id.'/edit?tab=9')->with('error','Application Requirement Deleted Successfully');
    }

    public function minusRatingCompany(Request $request) {
        $companies = DB::table('ratings')->get();
        return view('employee.employeelayouts.minus_ratingcompany_model')->with(['companies' => $companies]);
    }

    public function removeratingcompany(Request $request) {
        $id = $request->input('id');
        $rating = DB::table('ratings')->where('id', $id)->first();
        $check = DB::table('ins_rating_info')->where('rating_company',$rating->company_name)->get();
        if(count($check))
        {
            echo "Can not delete. Rating company already used!";
        }
        else
        {
            $rating = DB::table('ratings')->where('id', $id)->delete();
            if ($rating) {
                echo 'Data Deleted';
            }
        }        
    }

    public function updateInsRatingInfo(Request $request){
        $requestData = $request->all();
        $editRatingData = [];
        $editRatingData['ins_id'] = $requestData['edit_ins_id'];
        $editRatingData['rating_company'] = $requestData['rating_company'];
        $editRatingData['rating'] = $requestData['rating'];
        $editRatingData['as_of_rating'] = $requestData['as_of_rating'];
        $update = DB::table('ins_rating_info')->where('id', $requestData['editratingid'])->update($editRatingData);
        $data = [];
        $data['message'] = 'Rating Updated Successfully!';
        $data['data'] = $update;
        return response()->json($data); 
    }
}
