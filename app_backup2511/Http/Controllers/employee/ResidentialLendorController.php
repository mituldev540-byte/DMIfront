<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use App\Models\Position;
use App\Models\Category;

class ResidentialLendorController extends Controller
{
    public function __construct()

    {

      $this->middleware('auth:employee');

    }
    
  public function index()
  {  
    $admin_lender = DB::table('admin_lender')->select('admin_lender.*','admin_lender_master.lendertype')->join('admin_lender_master','admin_lender_master.id','=','admin_lender.lendor_type')->orderBy('name', 'ASC')->get();
    /* Bank Details*/
    $bankdata = DB::table('bankmaster')->orderBy('bankname', 'ASC')->get();
    $in_active_bank= DB::table('bankmaster')->select('client_id','bankname')->where('is_active_flag',0)->orderBy('id', 'DESC')->get();

        /* Vendor Details*/
      $position = Position::All();
        $category = Category::orderby('business_cat_name', 'asc')->get();
        
        $employee = DB::table('employees')->select('employees.*', 'utilities.id as uid', 'utilities.utilitiesname as uname', 'insurance_companies.id as iid', 'insurance_companies.insurance_company as iname')
            ->leftJoin('utilities', function ($join) {
                $join->on('utilities.id', '=', 'employees.utilitiesname');
            })
            ->leftJoin('insurance_companies', function ($join) {
                $join->on('insurance_companies.id', '=', 'employees.insurance_company');
            })
            ->where('employees.type', 'Vendor')->orderBy('employees.business_name', 'ASC')->get();

        $employeee = DB::table('employees')->select('employees.*', 'utilities.id as uid', 'utilities.utilitiesname as uname', 'insurance_companies.id as iid', 'insurance_companies.insurance_company as iname')
        ->leftJoin('utilities', function ($join) {
            $join->on('utilities.id', '=', 'employees.utilitiesname');
        })
        ->leftJoin('insurance_companies', function ($join) {
            $join->on('insurance_companies.id', '=', 'employees.insurance_company');
        })
        ->where('employees.type', 'Employer')->orderBy('employees.business_name', 'ASC')->get();



    return view('employee.residentialLendor.residentialLendor',compact(['employeee','admin_lender','bankdata','in_active_bank','position','category','employee']));
}
public function create(Request $request)
{
 $statedata = DB::table('state')->where('countrycode','=','USA')->get();
 $lender_master = DB::table('admin_lender_master')->get();
 $lender_product_master = DB::table('admin_lender_product_master')->get();

 $countriesmaster = DB::table('countriesmaster')->orWhereIn('id', [101,233])->orderBy('iso3','ASC')->get();
 $statedata = DB::table('statesmaster')->select('state_code as state','id')->where('country_id',233)->orderBy('state_code','ASC')->take(1000)->get();


 return view('employee.residentialLendor.create',compact(['statedata','lender_master','lender_product_master','countriesmaster','statedata']));
}
public function store(Request $request)
{
  // print_r($request);exit;
    if($request->hasFile('bcard'))
    {
    // $filname = $request->bcard->getClientOriginalName();
    // $request->bcard->move('public/employeeimage', $filname);
    $s3Path = s3_upload($request->file('bcard'), 'internal/employeeimage');
         $filname = basename($s3Path);
    }
    else
    { 
    $filname ='';
    }  
    $pstring='';
        for ($i=0; $i <=$request->totalproduct ; $i++) { 
        if(isset($request->lenderproducts[$i]))
        {
           $pstring =$pstring.$request->productid[$i].','; 
        }
    }
   $pstring = rtrim($pstring, ",");
    
    $minss=isset($request->minss) ? $request->minss:"";
    $firstname=isset($request->firstname) ? $request->firstname:"";
    $middlename=isset($request->middlename) ? $request->middlename:"";
    $lastname=isset($request->lastname) ? $request->lastname:"";
    $contact_address1=isset($request->contact_address1) ? $request->contact_address1:"";
    $contact_address2=isset($request->contact_address2) ? $request->contact_address2:"";
    $city_1=isset($request->city_1) ? $request->city_1:"";
    $state_1=isset($request->state_1) ? $request->state_1:"";
    $zip_1=isset($request->zip_1) ? $request->zip_1:"";
    $etelephone1=isset($request->etelephone1) ? $request->etelephone1:"";
    $mobiletype_1=isset($request->mobiletype_1) ? $request->mobiletype_1:"";
    $eext1=isset($request->eext1) ? $request->eext1:"";
    $mobile_2=isset($request->mobile_2) ? $request->mobile_2:"";
    $mobiletype_2=isset($request->mobiletype_2) ? $request->mobiletype_2:"";
    $ext2_2=isset($request->ext2_2) ? $request->ext2_2:"";
    $contact_fax_1=isset($request->contact_fax_1) ? $request->contact_fax_1:"";
    $email_1=isset($request->email_1) ? $request->email_1:"";
    $faxbli3=isset($request->faxbli3) ? $request->faxbli3:"0";
    $emailbli2=isset($request->emailbli2) ? $request->emailbli2:"0";
    $faxbli3_g=isset($request->faxbli3_g) ? $request->faxbli3_g:"0";
    $contact_title=isset($request->contact_title) ? $request->contact_title:"";
    if (!empty($request->business_type)) {
        $business_types = implode(",", $request->business_type);
    } else {
        $business_types = '';
    }
    $branch_ids = DB::table('admin_lender')
    ->insertGetId([ 
     'lendor_type' =>$request->lendor_type,
     'seller_Agent_Company_Name' =>$request->seller_Agent_Company_Name,
     'seller_attending_farm_name' =>$request->seller_attending_farm_name,
     'agent_company_name' =>$request->agent_company_name,
     'cname' =>$request->cname,
     'name' =>$request->name,
     'lname' =>$request->lname,
     'countryId' =>$request->countryId,
     'city' =>$request->city,
     'stateId' =>$request->stateId,
     'zip' =>$request->zip,
     'address' =>$request->address,
     'address2' =>$request->address2,
     'business_no' =>$request->business_no,
     'businesstype' =>$request->businesstype,
     'businessext' =>$request->businessext,
     'business_no2' =>$request->motelephoneile1,
     'businesstype2' =>$request->telephoneNo2Type,
     'businessext2' =>$request->ext2,
     'email' =>$request->email,
     'minss' =>$minss,
     'title' =>$contact_title,
     'firstname' =>$firstname,
     'middlename' =>$middlename,
     'lastname' =>$lastname,
     'contact_address1' =>$contact_address1,
     'contact_address2' =>$contact_address2,
     'city_1' =>$city_1,
     'state_1' =>$state_1,
     'zip_1' =>$zip_1,
     'mobile_1' =>$etelephone1,
     'mobiletype_1' =>$mobiletype_1,
     'eext1' =>$eext1,
     'mobile_2' =>$mobile_2,
     'mobiletype_2' =>$mobiletype_2,
     'eext2' =>$ext2_2,
     'contact_fax_1' =>$contact_fax_1,
     'faxbli3' =>$faxbli3,
     'emailbli2' =>$emailbli2,
     'faxbli3_g' =>$faxbli3_g,
     'email_1' =>$email_1,
     'product' =>$pstring,
     'business_type' =>$business_types,
     'bcard' =>$filname,

 ]);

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
    $billingtooname = 0;
    if($request->billingtooname)
    {
        $billingtooname = $request->billingtooname;
    }
    

    DB::table('bank_lender_contact_userinfos')
    ->insertGetId([ 
     'b_v_o_id' =>$branch_ids,
     'contact_type' =>"Other",
     'title' =>$request->contact_title,
     'contact_nametype' =>$request->contact_nametype,
     'contact_first_name' =>$request->contact_first_name,
     'contact_middle_name' =>$request->contact_middle_name,
     'contact_last_name' =>$request->contact_last_name,
     'contact_address' =>$request->contact_address,
     'same_as_b_address' =>$faxbli3,
     'contact_address1' =>$request->contact_address1,
     'contact_city' =>$request->contact_city,
     'contact_state' =>$request->stateId,
     'contact_zip' =>$request->contact_zip,
     'same_as_b_telephone' =>$billingtoo,
     'contact_telno1' =>$request->contact_telno1,
     'contact_telephoneNo1Type' =>$request->businesstype,
     'contact_telno2' =>$request->contact_telno2,
     'contact_telephoneNo2Type' =>$request->telephoneNo2Type,
     'contact_ext1' =>$request->contact_ext1,
     'contact_ext2' =>$request->contact_ext2,
     'same_as_b_email' =>$emailbli2,
     'contact_email' =>$request->contact_email,
     'contact_fax' =>$request->contact_fax,
     'billingtooname'=>$billingtooname,
     'is_primary' => '1',
 ]);

 if(!empty($request->notes))
    {
       foreach ($request->notes as $key => $value) {
            DB::table('notes_sheet')->insertGetId([  /*borrower   Info*/
                 'notes' =>   $value,
                 'noteotherid'   => $branch_ids,
                 'notetype_user'=>$request->type,
                 'noterelated' =>4,
                 'notesrelatedcat'=> "Temporary Note",
                 'created_by'=> 'Admin'  ]);
       }
    }

    if(!empty($business_types)){
     DB::table('product_info')->insertGetId([  
                 'productid'   => 1,
                 'lenderproducts'=>$business_types,
                 'lender_id'=> $branch_ids
                 ]);
      }


    return redirect('employee/empresidentialLendor?tab=tab6primary')->with('success', 'Other Information added successfully');
}

public function show($id)
{
}

public function getcontactdatas(Request $request)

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

            'contact_last_name','contact_address','contact_address1','title','contact_city',

            'contact_state','contact_zip','contact_telno1','contact_telno2','contact_email')

          ->where('id','=',$id)->where('contact_type','=','Other')->first();


        }

        else

        {

         $data = DB::table('bank_lender_contact_userinfos')->select(

          'id as id','contact_nametype','contact_first_name', 'contact_middle_name',

          'contact_last_name','contact_address','contact_address1','title','contact_city',

          'contact_state','contact_zip','contact_telno1','contact_telno2','contact_email')

         ->where('id','=',$id)->where('contact_type','=','Other')->first();      
         }

       return response()->json($data);

   }


public function edit($id)
{
    $states = DB::table('citystate')->get();
    $lenderdetail = DB::table('admin_lender')->where('id',$id)->first();
    $userinfos = DB::table('admin_lender_contact')->where('lender_id',$id)->get();
    $lender_master = DB::table('admin_lender_master')->get();
    $lender_product_master = DB::table('admin_lender_product_master')->get();
    $countriesmaster = DB::table('countriesmaster')->orWhereIn('id', [101,233])->orderBy('iso3','ASC')->get();
    $statedata = DB::table('statesmaster')->select('state_code as state','id')->where('country_id',233)->orderBy('state_code','ASC')->take(1000)->get();
    $state = DB::table('state')->where('countrycode','=','USA')->get();
    $listclient = DB::table('commonregisters')->where('first_name', '!=', '')->where('last_name', '!=', '')->orderBy('first_name', 'ASC')->get();
    $contact_info= DB::table('bank_lender_contact_userinfos')->where('b_v_o_id','=',$id)->where('contact_type','=',"Other")->get();
    $listemployeeuser = DB::table('employees')->where('type', 'employee')->where('firstName_1', '!=', '')->where('lastName_1', '!=', '')->orderBy('firstName_1', 'ASC')->get();
    $listvendoe = DB::table('employees')->where('type', 'Vendor')->orderBy('business_name', 'ASC')->get();
    $NotesNames = DB::table('notesrelateds')->get();
     /*  $conversation = DB::table('conversation_sheet as t1')
    ->select('t1.*', 't2.id as ids', 't2.relatednames')
    ->join('relatednames as t2', function ($join) {
        $join->on('t2.id', '=', 't1.conrelatedname');
    })
    ->where('t1.bankid', '=', $id)
    ->get(); */
    $conversation = DB::table('conversation_sheet')->where('type_user' , 'Other')->get();

  $permenant_note = DB::table('notes_sheet as t1')->select('t1.*', 't2.id as ids', 't2.notesrelated')
  ->Join('notesrelateds as t2', function ($join) {
    $join->on('t2.id', '=', 't1.noterelated');
  })
  ->where('t1.noteotherid', '=', $id)->where('t1.notesrelatedcat','=','Permenant Note')
  ->get();
  $temporary_note = DB::table('notes_sheet as t1')->select('t1.*', 't2.id as ids', 't2.notesrelated')
  ->Join('notesrelateds as t2', function ($join) {
    $join->on('t2.id', '=', 't1.noterelated');
  })
  ->where('t1.noteotherid', '=', $id)->where('t1.notesrelatedcat','=','Temporary Note')
  ->get();

    return view('employee.residentialLendor.edit',compact(['temporary_note','permenant_note','conversation','NotesNames','listvendoe','listemployeeuser','listclient','state','lenderdetail','states','userinfos','lender_master','lender_product_master','countriesmaster','statedata','contact_info']));     
}
public function update(Request $request, $id)
{
    $pstring='';
        for ($i=0; $i <=$request->totalproduct ; $i++) { 
        if(isset($request->lenderproducts[$i]))
        {
           $pstring =$pstring.$request->productid[$i].','; 
        }
    }
   $pstring = rtrim($pstring, ",");
   if($request->hasFile('bcard'))
    {
    // $filname = $request->bcard->getClientOriginalName();
    // $request->bcard->move('public/employeeimage', $filname);
    $s3Path = s3_upload($request->file('bcard'), 'internal/employeeimage');
         $filname = basename($s3Path);
    }
    else
    { 
    $filname ='';
    } 
    if($request->bcard != ''){

    $returnValue = DB::table('admin_lender')->where('id', $id)
    ->update([
        'lendor_type' =>$request->lendor_type,
        'cname' =>$request->cname,
        'name' =>$request->name,
        'lname' =>$request->lname,
        'countryId' =>$request->countryId,
        'city' =>$request->city,
        'stateId' =>$request->stateId,
        'zip' =>$request->zip,
        'address' =>$request->address,
        'address2' =>$request->address2,
        'business_no' =>$request->business_no,
        'businesstype' =>$request->businesstype,
        'businessext' =>$request->businessext,
        'business_no2' =>$request->motelephoneile1,
        'businesstype2' =>$request->telephoneNo2Type,
        'businessext2' =>$request->ext2,
        'email' =>$request->email,
        'product' =>$pstring,
        'bcard' =>$filname,
    ]);
    } else {
    $returnValue = DB::table('admin_lender')->where('id', $id)
    ->update([
        'lendor_type' =>$request->lendor_type,
        'cname' =>$request->cname,
        'name' =>$request->name,
        'lname' =>$request->lname,
        'countryId' =>$request->countryId,
        'city' =>$request->city,
        'stateId' =>$request->stateId,
        'zip' =>$request->zip,
        'address' =>$request->address,
        'address2' =>$request->address2,
        'business_no' =>$request->business_no,
        'businesstype' =>$request->businesstype,
        'businessext' =>$request->businessext,
        'business_no2' =>$request->motelephoneile1,
        'businesstype2' =>$request->telephoneNo2Type,
        'businessext2' =>$request->ext2,
        'email' =>$request->email,
        'product' =>$pstring,
    ]);
    }
    return redirect('employee/empresidentialLendor?tab=tab6primary')->with('success', 'Other Information updated successfully');
}
public function destroy($id)
{
    DB::table('admin_lender')->where('id', '=', $id)->delete();
    DB::table('bank_lender_contact_userinfos')->where('contact_type','=','Other')->where('b_v_o_id', '=', $id)->delete();
    return redirect('employee/empresidentialLendor?tab=tab6primary')->with('success', 'Record deleted successfully');
}
/*public function updateproduct(Request $request)
{
    
    if (!empty($request->business_type)) {
        $sevicesub_bustype = implode(",", $request->business_type);
    } else {
        $sevicesub_bustype = '';
    }

    $branch_ids = DB::table('bankmaster')
    ->where('id', $request->bankid)
    ->update([
        'business_type' => $sevicesub_bustype,
    ]);


    // Redirect or return response
    return redirect()->back()->with('status', 'Products updated successfully!');
}*/

public function updateproduct(Request $request)
    {
        $vendorid = $request->vendorid;
        $typeofbusiness = $request->typeofbusiness;
        $typeofproduct = $request->typeofproduct;
        $typeofservice = $request->typeofservice;
        
        // Update the record in the database
        $affected = DB::table('employees')
                    ->where('id', $vendorid)
                    ->update(['typeofservice' => $typeofservice,
                    'typeofproduct' => $typeofproduct,
                    'typeofbusiness' => $typeofbusiness,
                    'check' => isset($request->status) ? $request->status : "",
                    'accountcode' => isset($request->accountcode) ? $request->accountcode : "",
                    'account_name' => isset($request->account_name) ? $request->account_name : "",
                    'account_belongs_to' => isset($request->account_belongs_to) ? $request->account_belongs_to : "",
                    'notes' => isset($request->note) ? $request->note : "",
                ]);

        return redirect()->back()->with('success', 'Product details updated successfully.');

    }

    

public function getlendercontactdata(Request $request)
{
    $validated = $request->validate([
            'id'   => 'required|integer',
            'stid' => 'nullable|integer',
        ]);

        $id = $validated['id'];
        $stid = $validated['stid'] ?? null;
    if($stid==1)
    {
        $data = DB::table('admin_lender')->select('id as id','title as title','minss as nametype','firstname as firstname','middlename as middlename','lastname as lastname','contact_address1 as contactadd1','contact_address2 as contaactadd2','city_1 as city','state_1 as state','zip_1 as zip','mobile_1 as mobileno','mobiletype_1 as mobiletype','mobile_2 as mobileno2','mobiletype_2 as mobiletype2','eext1 as ext1','eext2 as ext2','contact_fax_1 as contactfax','email_1 as contactemail','faxbli3 as checkbusinessaddress','faxbli3_g as checkbasictelephone','faxbli1 as checkbusinessfax','emailbli2 as checkbusinessemail')->where('id','=',$id)->first();
    }
    else
    {
       $data = DB::table('admin_lender_contact')->select('id as id','title as title','nametype_sec as nametype','firstname_sec as firstname','middlename_sec as middlename','lastname_sec as lastname','contact_address_sec_1 as contactadd1','contact_address_sec_2 as contaactadd2','city_sec as city','state_sec as state','zip_sec as zip','mobile_sec_1 as mobileno','mobiletype_sec_1 as mobiletype','mobile_sec_2 as mobileno2','mobiletype_sec_2 as mobiletype2','ext_sec_1 as ext1','ext_sec_2 as ext2','contact_fax_sec as contactfax','email_sec as contactemail','checkbusinessaddress as checkbusinessaddress','checkbasictelephone as checkbasictelephone','checkbusinessfax as checkbusinessfax','checkbusinessemail as checkbusinessemail')->where('id','=',$id)->first(); 
   }
   return response()->json($data);
}
public function addorupdatelendercontact(Request $request)
{
    //echo "<pre>";print_r($_POST);die;
  $cid=isset($request->cid) ? $request->cid:"";
  $ccid=isset($request->ccid) ? $request->ccid:"";
  $minss=isset($request->minss) ? $request->minss:"";
  $firstname=isset($request->firstname) ? $request->firstname:"";
  $middlename=isset($request->middlename) ? $request->middlename:"";
  $lastname=isset($request->lastname) ? $request->lastname:"";
  $contact_address1=isset($request->contact_address1) ? $request->contact_address1:"";
  $contact_address2=isset($request->contact_address2) ? $request->contact_address2:"";
  $city_1=isset($request->city_1) ? $request->city_1:"";
  $state_1=isset($request->state_1) ? $request->state_1:"";
  $zip_1=isset($request->zip_1) ? $request->zip_1:"";
  $etelephone1=isset($request->etelephone1) ? $request->etelephone1:"";
  $mobiletype_1=isset($request->mobiletype_1) ? $request->mobiletype_1:"";
  $eext1=isset($request->eext1) ? $request->eext1:"";
  $mobile_2=isset($request->mobile_2) ? $request->mobile_2:"";
  $mobiletype_2=isset($request->mobiletype_2) ? $request->mobiletype_2:"";
  $ext2_2=isset($request->ext2_2) ? $request->ext2_2:"";
  $faxbli2=isset($request->faxbli2) ? $request->faxbli2:"";
  $contact_fax_1=isset($request->contact_fax_1) ? $request->contact_fax_1:"";
  $email_1=isset($request->email_1) ? $request->email_1:"";
  $faxbli3=isset($request->faxbli3) ? $request->faxbli3:"";
  $emailbli2=isset($request->emailbli2) ? $request->emailbli2:"";
  $faxbli3_g=isset($request->faxbli3_g) ? $request->faxbli3_g:"";
  $sec_title=isset($request->sec_title) ? $request->sec_title:"";
  if($ccid == '0')
  {
    $branch_ids = DB::table('admin_lender_contact')
    ->insertGetId([ 
     'lender_id' => $cid,
     'nametype_sec' =>$minss,
     'title' =>$sec_title,
     'firstname_sec' =>$firstname,
     'middlename_sec' =>$middlename,
     'lastname_sec' =>$lastname,
     'contact_address_sec_1' =>$contact_address1,
     'contact_address_sec_2' =>$contact_address2,
     'city_sec' =>$city_1,
     'state_sec' =>$state_1,
     'zip_sec' =>$zip_1,
     'mobile_sec_1' =>$etelephone1,
     'mobiletype_sec_1' =>$mobiletype_1,
     'ext_sec_1' =>$eext1,
     'mobile_sec_2' =>$mobile_2,
     'mobiletype_sec_2' =>$mobiletype_2,
     'ext_sec_2' =>$ext2_2,
     'contact_fax_sec' =>$contact_fax_1,
     'checkbusinessfax' =>$faxbli2,
     'checkbusinessaddress' =>$faxbli3,
     'checkbusinessemail' =>$emailbli2,
     'checkbasictelephone' =>$faxbli3_g,
     'email_sec' =>$email_1,
 ]);
    return redirect()->back()->with('success', 'Record Added Successfully');
}
else
{
    if($_POST['stid']==1)
    {
     $branch_update = DB::table('admin_lender')->where('id', '=', $ccid)
     ->update([ 
         'minss' =>$minss,
         'firstname' =>$firstname,
         'middlename' =>$middlename,
         'lastname' =>$lastname,
         'title' =>$sec_title,
         'contact_address1' =>$contact_address1,
         'contact_address2' =>$contact_address2,
         'city_1' =>$city_1,
         'state_1' =>$state_1,
         'zip_1' =>$zip_1,
         'mobile_1' =>$etelephone1,
         'mobiletype_1' =>$mobiletype_1,
         'eext1' =>$eext1,
         'mobile_2' =>$mobile_2,
         'mobiletype_2' =>$mobiletype_2,
         'eext2' =>$ext2_2,
         'contact_fax_1' =>$contact_fax_1,
         'email_1' =>$email_1,
         'faxbli1' =>$faxbli2,
         'faxbli3' =>$faxbli3,
         'emailbli2' =>$emailbli2,
         'faxbli3_g' =>$faxbli3_g,
     ]);
 }
 else
 {
     $branch_update = DB::table('admin_lender_contact')->where('id', '=', $ccid)
     ->update([ 
        'lender_id' => $cid,
        'nametype_sec' =>$minss,
        'firstname_sec' =>$firstname,
        'middlename_sec' =>$middlename,
        'lastname_sec' =>$lastname,
        'title' =>$sec_title,
        'contact_address_sec_1' =>$contact_address1,
        'contact_address_sec_2' =>$contact_address2,
        'city_sec' =>$city_1,
        'state_sec' =>$state_1,
        'zip_sec' =>$zip_1,
        'mobile_sec_1' =>$etelephone1,
        'mobiletype_sec_1' =>$mobiletype_1,
        'ext_sec_1' =>$eext1,
        'mobile_sec_2' =>$mobile_2,
        'mobiletype_sec_2' =>$mobiletype_2,
        'ext_sec_2' =>$ext2_2,
        'contact_fax_sec' =>$contact_fax_1,
        'email_sec' =>$email_1,
        'checkbusinessfax' =>$faxbli2,
        'checkbusinessaddress' =>$faxbli3,
        'checkbusinessemail' =>$emailbli2,
        'checkbasictelephone' =>$faxbli3_g,
    ]);
 }
 return redirect()->back()->with('success', 'Record Updated Successfully');
}
}
  public function add_update_adminnotes(Request $request)
{

$ccountry = "America/New_York";
date_default_timezone_set($ccountry);



$subject=isset($request->subject) ? $request->subject:"";
$notes=isset($request->notes) ? $request->notes:"";
$client_id=isset($request->client_id) ? $request->client_id:"";
$notetype='Other';
// $created_at=isset($request->type) ? $request->type:"";


    if($request->ccid == '0')
    {
        $branch_ids = DB::table('notes_sheet')
        ->insertGetId([ 
         'noteotherid' => $client_id,
         'notes' =>$notes,
         'notetype_user' =>$notetype,
         'withwhomnote' =>$request->withwhomnote,
         'created_by' => 'Admin',
         'notesrelatedcat' =>$request->notesrelatedcat,
         'noterelated' =>$request->notenotesrelatedname,
     ]);

        return redirect()->back()->with(['tab'=>'tab4primary','success'=> 'Record Added Successfully']);
    }
    else
    {

        $subject=isset($request->subject) ? $request->subject:"";
        $notes=isset($request->notes) ? $request->notes:"";
        $client_id=isset($request->client_id) ? $request->client_id:"";
        $notetype='Other';
        $branch_update = DB::table('notes_sheet')->where('id', '=', $request->ccid)
        ->update([ 
           'notes' =>$notes,
           'notetype_user' =>$notetype,
           'withwhomnote' =>$request->withwhomnote,
           'notesrelatedcat' =>$request->notesrelatedcat,
           'noterelated' =>$request->notenotesrelatedname,
           
       ]);

        return redirect()->back()->with(['tab'=>'tab4primary','success'=> 'Record Update Successfully']);
    }
}
public function admin_note_delete($id,$cid)
{ 
    

    // DB::table('notes')->where('id', '=', $id)->delete();
    DB::table('notes_sheet')->where('id', '=', $id)->delete();

    return redirect()->back()->with(['tab'=>'tab4primary','success'=> 'Record Deleted Successfully']);
}
public function getadmin_note(Request $request)
    {
         $validated = $request->validate([
                'id'   => 'required|integer',
            ]);
            $id = $validated['id'];      
        $data = DB::table('notes_sheet')->select('*')->where('id','=',$id)->first(); 

    return response()->json($data);
    }
/* public function addlendertype()
{
   $newopt = Input::get('lendertype');
   if (DB::table('admin_lender_master')->where('lendertype', '=', $newopt)->exists()) {
     return response()->json([
        'status'     => 'duplicate',
    ]); 
 } else {
   $position= DB::table('admin_lender_master')
   ->insertGetId([ 
     'lendertype'     => $newopt
 ]);
   if ($position) {
    return response()->json([
        'status'     => 'success',
        'lendertype'     => $newopt,
        'lendertypeid'     => $position
    ]);
} else {
    return response()->json([
        'status' => 'error'
    ]);
}
}
} */
public function addlendertype()
{
    // Use request() helper to get the input value
    $newopt = request()->input('lendertype');
    
    // Check if the lendertype already exists
    if (DB::table('admin_lender_master')->where('lendertype', '=', $newopt)->exists()) {
        return response()->json([
            'status' => 'duplicate',
        ]); 
    } else {
        // Insert the new lendertype and get the ID
        $position = DB::table('admin_lender_master')
                      ->insertGetId([
                          'lendertype' => $newopt
                      ]);

        if ($position) {
            return response()->json([
                'status' => 'success',
                'lendertype' => $newopt,
                'lendertypeid' => $position
            ]);
        } else {
            return response()->json([
                'status' => 'error'
            ]);
        }
    }
}

public function removeaddlendertype(Request $request)
{

    $student = DB::table('admin_lender_master')->where('id',$request->input('id'))->delete();
    if ($student) {
        echo 'Data Deleted';
    }
}
public function addlenderproduct()
{ 
   $newopt = Input::get('lenderproduct');
   if (DB::table('admin_lender_product_master')->where('lenderproduct', '=', $newopt)->exists()) {
     return response()->json([
        'status'     => 'duplicate',
    ]); 
 } else {
   $position= DB::table('admin_lender_product_master')
   ->insertGetId([ 
     'lenderproduct'     => $newopt
 ]);
   if ($position) {
    return response()->json([
        'status'     => 'success',
        'lenderproduct'     => $newopt,
        'lenderproductid'     => $position
    ]);
} else {
    return response()->json([
        'status' => 'error'
    ]);
}
}
}
public function removeaddlenderproduct(Request $request)
{

    $lenproduct = DB::table('admin_lender_product_master')->where('id',$request->input('id'))->delete();
    if ($lenproduct) {
        echo 'Data Deleted';
    }
}
}
