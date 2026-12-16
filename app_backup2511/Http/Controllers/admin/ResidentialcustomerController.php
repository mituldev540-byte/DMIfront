<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Front\Commonregister;
use App\Model\BusinessBrand;
use URL;
use App\admin\Category;
use App\admin\Business;
use App\admin\Employee;
use App\admin\client_professional;
use App\admin\client_shareholder;
use App\User;
use App\admin\Categorybusiness;
use App\admin\Contact_userinfo;
use App\Mail\Activationmail;
use App\admin\taxstate;
use DB;
use Hash;
use Carbon; 
use App\Submissionlogin\Submissionlogin;
use App\admin\Admin;
use Auth;
use App\admin\Price;
use App\admin\Currency; 
use App\admin\Typeofser; 
use App\admin\Period;
use App\admin\Taxtitle;
use App\admin\Language;
use App\admin\Ethnic;
use App\Model\Service;
use App\employees\Fscemployee;
use Illuminate\Support\Facades\Input;
use App\Model\Logo;
use Mail;
use Illuminate\Support\Facades\Response;

class ResidentialcustomerController extends Controller
{
    /* public function __construct()
    {
        $this->middleware('auth:admin');
    } */
    public function index(Request $request)
    {
        $name = $request->input('user_type');
        $residential_clients=   DB::table('financial_service_clients')->where('resclientId','=','RES')->get();
    

        $logo = Logo::where('id', '=', 1)->first(); 
        return view('fac-Bhavesh-0554.residentialcustomer.residentialcustomer', compact(['residential_clients','logo']));
    }
    public function getclientmanared(Request $request)
    {
      $name = $request->input('user_type');
      $residential_clients=   DB::table('financial_service_clients')->where('resclientId','=','RES')->get();
  

      $logo = Logo::where('id', '=', 1)->first(); 
      return view('fac-Bhavesh-0554.residentialcustomer.residentialcustomer', compact(['residential_clients','logo']));
    }
    
    public function create()
        { 

          $clientlist = DB::table('commonregisters')->select('firstname', 'middlename', 'commonregisters.lastname', 'commonregisters.company_name','commonregisters.user_type','commonregisters.id as cid','filename')->where('commonregisters.filename', '!=', "")->where('commonregisters.business_id','!=',"6")->orderBy('filename', 'asc')->get();

          $clientlistperson = DB::table('commonregisters')->select('firstname', 'middlename', 'commonregisters.lastname', 'commonregisters.company_name','commonregisters.user_type','commonregisters.id as cid','filename')->where('commonregisters.filename', '!=', "")->where('commonregisters.business_id',"6")->orderBy('filename', 'asc')->get();

          $servicetypes=  DB::table('servicetypes')->where('servicetype','=',17)->orderBy('servicename','ASC')->get();
              $bankdata = DB::table('bankmaster')->orderBy('id', 'DESC')->get();
            
              $admin_lender = DB::table('admin_lender')->where('lendor_type','=',14)->whereNotNull('name')->orderBy('id', 'DESC')->get();
              $admin_lendersellagent = DB::table('admin_lender')->where('lendor_type','=',19)->whereNotNull('name')->orderBy('id', 'DESC')->get();
            
              $admin_lenderPurchase  = DB::table('admin_lender')->where('lendor_type','=',19)->whereNotNull('name')->orderBy('id', 'DESC')->get();
              $admin_lenderAttorney = DB::table('admin_lender')->where('lendor_type','=',20)->whereNotNull('name')->orderBy('id', 'DESC')->get();
              $insurance_company = DB::table('employees')->where('type_of_insurance_com','Vander')->whereNotNull('firstName_1')->orderBy('id', 'DESC')->get();
              $insurance_company_agent = DB::table('employees')->where('type_of_insurance_com','Agent')->whereNotNull('firstName_1')->orderBy('id', 'DESC')->get();
              $taxstates = DB::table('taxstates')->where('state','=','GA')->orderBy('county', 'ASC')->get();

          return view('fac-Bhavesh-0554/residentialcustomer/create', compact(['clientlist','clientlistperson','servicetypes','bankdata','admin_lender','admin_lendersellagent','admin_lenderPurchase','admin_lenderAttorney','taxstates','insurance_company','insurance_company_agent']));
      }


public function store(Request $request)
{

  if($request->co_borrower_type=="Spouse")
  {
      $borrower_maritial_nametype=$request->borrower_maritial_nametypesp;
      $borrower_maritial_first_name=$request->borrower_maritial_first_namesp;
      $borrower_maritial_middle_name=$request->borrower_maritial_middle_namesp;
      $borrower_maritial_last_name=$request->borrower_maritial_last_namesp;
  }else{
      $borrower_maritial_nametype=$request->borrower_maritial_nametype;
      $borrower_maritial_first_name=$request->borrower_maritial_first_name;
      $borrower_maritial_middle_name=$request->borrower_maritial_middle_name;
      $borrower_maritial_last_name=$request->borrower_maritial_last_name;
  }

  if(isset($request->fsc_client_id_cobusiness))
             {
              $fsc_client_id_codata=isset($request->fsc_client_id_cobusiness) ? $request->fsc_client_id_cobusiness : ""; 
             }else{
              $fsc_client_id_codata=isset($request->fsc_client_id_co) ? $request->fsc_client_id_co : "";
             }
             if(isset($request->fsc_client_idbusiness))
             {
              $fsc_client_idborrow=isset($request->fsc_client_idbusiness) ? $request->fsc_client_idbusiness : ""; 
             }else{
              $fsc_client_idborrow=isset($request->fsc_client_id) ? $request->fsc_client_id : "";
             }
             if(!empty($request->BusinessLegalNamesame))
             {
              $first_name=$request->BusinessLegalNamesame;
             }else{
              $first_name=$request->borrower_first_name;
             }
             $filenamenew=$request->resclientId.'-'.$request->resclientId2.'-'.$request->resclientId3;
             if($request->fsc_client_type=='Business')
             {
                $addbusiness="1";
             }else{
               $addbusiness="6";
             }
    $basicinfo = DB::table('financial_service_clients')->insertGetId([ 
             /*borrower   Info*/
             'resclientId' =>   $request->resclientId, 
             'resclientId2'   =>   $request->resclientId2,
             'resclientId3'   =>   $request->resclientId3,
             'res_type'   =>   $request->res_type,
             'fsc_client'   =>   $request->fsc_client,
             'fsc_client_type'   =>   $request->fsc_client_type,
             'co_borrower_fsc_client'   =>   $request->co_borrower_fsc_client,
             'co_borrower_type'   =>   $request->co_borrower_type,
             'co_borrower_address'   =>   $request->co_borrower_address,
             'fsc_client_id'   =>   $fsc_client_idborrow,
             'borrower_nametype'   =>   $request->borrower_nametype,
             'borrower_company_name' => $request->borrower_company_name,
             'borrower_first_name'   =>   $first_name,
             'ContactPersonName' =>$request->ContactPersonName,
             'borrower_middle_name'   =>   $request->borrower_middle_name,
             'borrower_last_name'   =>   $request->borrower_last_name,
             'borrower_type'   =>   $request->borrower_type,
             'borrower_maritial_nametype'   =>   $borrower_maritial_nametype,
             'borrower_maritial_first_name'   =>   $borrower_maritial_first_name,
             'borrower_maritial_middle_name'   =>   $borrower_maritial_middle_name,
             'borrower_maritial_last_name'   =>   $borrower_maritial_last_name,
             'borrower_maritial_type'   =>   $request->borrower_maritial_type,
             'borrower_address'   =>   $request->borrower_address,
             'borrower_address1'   =>   $request->borrower_address1,
             'borrower_countryId'   =>   $request->borrower_countryId,
             'borrower_city'   =>   $request->borrower_city,
             'borrower_stateId'   =>   $request->borrower_stateId,
             'borrower_zip'   =>   $request->borrower_zip,
             'borrower_telno1'   =>   $request->borrower_telno1,
             'borrower_telephoneNo1Type'   =>   $request->borrower_telephoneNo1Type,
             'borrower_businessext'   =>   $request->borrower_businessext,             
             'co_borrower_fsc_client_id'   => $fsc_client_id_codata,
             'borrower_telephone1guardian'   => isset($request->borrower_telephone1guardian) ? $request->borrower_telephone1guardian : "", 
             'borrower_telephone2'   =>   $request->borrower_telephone2,
             'borrower_telephoneNo2Type'   =>   $request->borrower_telephoneNo2Type,
             'borrower_ext2'   =>   $request->borrower_ext2,
             'borrower_telephone2guardian'   =>  isset($request->borrower_telephone2guardian) ? $request->borrower_telephone2guardian : "" ,
             'borrower_email'   =>   $request->borrower_email,
             'contact_borrower_billingtoo'   =>   $request->contact_borrower_billingtoo,
             'co_borrower_city'   =>   $request->co_borrower_city,
             'co_borrower_stateId'   =>   $request->co_borrower_stateId,
             'co_borrower_zip'   =>   $request->co_borrower_zip,
             'filename'   =>   $filenamenew,
             'status'   => '1',
             'business_id'   =>$addbusiness,
             'createddate'=>date('Y-m-d')
         ]);


   
         if(!empty($request->BusinessLegalNamesame))
         {
          $first_name=$request->BusinessLegalNamesame;
         }else{
          $first_name=$request->contact_borrower_first_name;
         }

         if(!empty($request->cobowserBusinessLegalNamesame))
         {
          $cofirst_name=$request->cobowserBusinessLegalNamesame;
         }else{
          $cofirst_name=$request->co_contact_borrower_first_name;
         }

             /*co_borrower   Info*/
             DB::table('residential_clients_contact_userinfos')->insertGetId([ 
            'user_id'=> $basicinfo,
             'contact_borrower_nametype'   =>   $request->contact_borrower_nametype,
             'contact_borrower_first_name'   =>   $first_name,
             'contact_borrower_middle_name'   =>   $request->contact_borrower_middle_name,
             'contact_borrower_last_name'   =>   $request->contact_borrower_last_name,
             'co_contact_borrower_address'   =>   $request->co_contact_borrower_address,
             'co_contact_borrower_address1'   =>   $request->co_contact_borrower_address1,
             'co_contact_borrower_city'   =>   $request->co_contact_borrower_city,
             'co_contact_borrower_state'   =>   $request->co_borrower_stateId,
             'co_contact_borrower_zip'   =>   $request->co_contact_borrower_zip,
             'contact_borrower_telno1'   =>   $request->contact_borrower_telno1,
             'contact_borrower_telephoneNo1Type'   =>   $request->borrower_telephoneNo1Type,
             'contact_borrower_ext1'   =>   $request->contact_borrower_ext1,
             'contact_borrower_telephone1guardian'   => isset($request->contact_borrower_telephone1guardian) ? $request->contact_borrower_telephone1guardian : "" ,
             'contact_borrower_telno2'   =>   $request->contact_borrower_telno2,
             'contact_borrower_telephoneNo2Type'   =>   $request->contact_borrower_telephoneNo2Type,
             'contact_borrower_ext2'   =>   $request->contact_borrower_ext2,
             'contact_borrower_telephone2guardian'   => isset($request->contact_borrower_telephone2guardian) ? $request->contact_borrower_telephone2guardian : "" ,
             'contact_email'   =>   $request->contact_email,
             'co_contact_borrower_nametype'   =>   $request->co_contact_borrower_nametype,
             'co_contact_borrower_first_name'   =>   $cofirst_name,
             'co_contact_borrower_middle_name'   =>   $request->co_contact_borrower_middle_name,
             'co_contact_borrower_last_name'   =>   $request->co_contact_borrower_last_name,
             'co_contact_borrower_telno1'   =>   $request->co_contact_borrower_telno1,
             'co_contact_borrower_telephoneNo1Type'   =>   $request->co_contact_borrower_telephoneNo1Type,
             'co_contact_borrower_ext1'   =>   $request->co_contact_borrower_ext1,
             'co_contact_borrower_telno2'   =>   $request->co_contact_borrower_telno2,
             'co_contact_borrower_telephoneNo2Type'   =>   $request->co_contact_borrower_telephoneNo2Type,
             'co_contact_borrower_ext2'   =>   $request->co_contact_borrower_ext2,
             'co_borrowercontact_borrower_city'   =>   $request->co_borrowercontact_borrower_city,
             'co_borrowercontact_borrower_state'   =>   $request->co_borrowercontact_borrower_state,
             'co_borrowercontact_borrower_zip'   =>   $request->co_borrowercontact_borrower_zip,
             'co_contact_email'   =>   $request->co_contact_email,
             
              'is_primary'=>1
         ]);
         if(empty($request->Seller_Information_type)){
          $pstring='';
          for ($i=0; $i <=$request->totalproduct ; $i++) { 
          if(isset($request->lenderproducts[$i]))
          {
             $pstring =$pstring.$request->productid[$i].','; 
          }
      }
     $pstring = rtrim($pstring, ",");
            $minss=isset($request->seller_nametype) ? $request->seller_nametype:"";
      $firstname=isset($request->seller_first_name) ? $request->seller_first_name:"";
      $middlename=isset($request->seller_middle_name) ? $request->seller_middle_name:"";
      $lastname=isset($request->seller_last_name) ? $request->seller_last_name:"";
      $contact_address1=isset($request->contact_address1) ? $request->contact_address1:"";
      $contact_address2=isset($request->contact_address2) ? $request->contact_address2:"";
      $city_1=isset($request->city_1) ? $request->city_1:"";
      $state_1=isset($request->state_1) ? $request->state_1:"";
      $zip_1=isset($request->zip_1) ? $request->zip_1:"";
      $etelephone1=isset($request->seller_telephone_no) ? $request->seller_telephone_no:"";
      $mobiletype_1=isset($request->seller_telephoneNo1Type) ? $request->seller_telephoneNo1Type:"";
      $eext1=isset($request->seller_businessext) ? $request->seller_businessext:"";
      $mobile_2=isset($request->seller_telephone2) ? $request->seller_telephone2:"";
      $mobiletype_2=isset($request->seller_telephoneNo2Type) ? $request->seller_telephoneNo2Type:"";
      $ext2_2=isset($request->seller_ext2) ? $request->seller_ext2:"";
      $contact_fax_1=isset($request->contact_fax_1) ? $request->contact_fax_1:"";
      $email_1=isset($request->email_1) ? $request->email_1:"";
      $faxbli3=isset($request->faxbli3) ? $request->faxbli3:"0";
      $emailbli2=isset($request->emailbli2) ? $request->emailbli2:"0";
      $faxbli3_g=isset($request->faxbli3_g) ? $request->faxbli3_g:"0";
      $contact_title=isset($request->contact_title) ? $request->contact_title:"";
      DB::table('admin_lender')
      ->insertGetId([ 
       'lendor_type' =>'14',
       'name' =>$request->seller_first_name,
       'countryId' =>$request->countryId,
       'modal_type' => 'Residential',
       'seller_Agent_Company_Name' =>$request->seller_Agent_Company_Name,
       'seller_attending_farm_name' =>$request->seller_attending_farm_name,
       'city' =>$request->seller_city,
       'stateId' =>$request->seller_stateId,
       'zip' =>$request->seller_zip,
       'address' =>$request->seller_address,
       'address2' =>$request->address2,
       'business_no' =>$request->seller_telephone_no,
       'businesstype' =>$request->seller_telephoneNo1Type,
       'businessext' =>$request->seller_businessext,
       'business_no2' =>$request->seller_telephone2,
       'businesstype2' =>$request->seller_telephoneNo2Type,
       'businessext2' =>$request->seller_ext2,
       'email' =>$request->seller_email,
       'cname' =>$request->seller_cname,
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
                 ]);
         }else{
          
          
         }
         if(empty($request->Seller_Agent_Information_type)){
          $pstring='';
        for ($i=0; $i <=$request->totalproduct ; $i++) { 
        if(isset($request->lenderproducts[$i]))
        {
           $pstring =$pstring.$request->productid[$i].','; 
        }
    }
   $pstring = rtrim($pstring, ",");
    $minss=isset($request->seller_agent_nametype) ? $request->seller_agent_nametype:"";
    $firstname=isset($request->seller_agent_first_name) ? $request->seller_agent_first_name:"";
    $middlename=isset($request->seller_agent_middle_name) ? $request->seller_agent_middle_name:"";
    $lastname=isset($request->seller_agent_last_name) ? $request->seller_agent_last_name:"";
    $contact_address1=isset($request->contact_address1) ? $request->contact_address1:"";
    $contact_address2=isset($request->contact_address2) ? $request->contact_address2:"";
    $city_1=isset($request->city_1) ? $request->city_1:"";
    $state_1=isset($request->state_1) ? $request->state_1:"";
    $zip_1=isset($request->zip_1) ? $request->zip_1:"";
    $etelephone1=isset($request->seller_agent_telephone_no) ? $request->seller_agent_telephone_no:"";
    $mobiletype_1=isset($request->seller_agent_telephoneNo1Type) ? $request->seller_agent_telephoneNo1Type:"";
    $eext1=isset($request->seller_agent_sbusinessext) ? $request->seller_agent_sbusinessext:"";
    $mobile_2=isset($request->seller_agent_telephone2) ? $request->seller_agent_telephone2:"";
    $mobiletype_2=isset($request->seller_agent_telephoneNo2Type) ? $request->seller_agent_telephoneNo2Type:"";
    $ext2_2=isset($request->seller_agent_ext2) ? $request->seller_agent_ext2:"";
    $contact_fax_1=isset($request->contact_fax_1) ? $request->contact_fax_1:"";
    $email_1=isset($request->email_1) ? $request->email_1:"";
    $faxbli3=isset($request->faxbli3) ? $request->faxbli3:"0";
    $emailbli2=isset($request->emailbli2) ? $request->emailbli2:"0";
    $faxbli3_g=isset($request->faxbli3_g) ? $request->faxbli3_g:"0";
    $contact_title=isset($request->contact_title) ? $request->contact_title:"";
    DB::table('admin_lender')
    ->insertGetId([ 
     'lendor_type' => '15',
     'name' =>$request->seller_agent_first_name,
     'countryId' =>$request->countryId,
     'modal_type' => 'Residential',
     'seller_Agent_Company_Name' =>$request->seller_Agent_Company_Name,
     'seller_attending_farm_name' =>$request->seller_attending_farm_name,
     'city' =>$request->seller_agent_city,
     'stateId' =>$request->seller_agent_stateId,
     'zip' =>$request->seller_agent_zip,
     'address' =>$request->seller_agent_address,
     'address2' =>$request->address2,
     'business_no' =>$request->seller_agent_telephone_no,
     'businesstype' =>$request->seller_agent_telephoneNo1Type,
     'businessext' =>$request->seller_agent_sbusinessext,
     'business_no2' =>$request->seller_agent_telephone2,
     'businesstype2' =>$request->seller_agent_telephoneNo2Type,
     'businessext2' =>$request->seller_agent_ext2,
     'email' =>$request->seller_agent_email,
     'cname' =>$request->seller_agent_cname,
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
               ]);
         }else{
          
          
         }
         if(empty($request->Seller_Attorney_Information_type)){
          $pstring='';
          for ($i=0; $i <=$request->totalproduct ; $i++) { 
          if(isset($request->lenderproducts[$i]))
          {
             $pstring =$pstring.$request->productid[$i].','; 
          }
      }
      $pstring = rtrim($pstring, ",");
      $minss=isset($request->seller_attending_nametype) ? $request->seller_attending_nametype:"";
      $firstname=isset($request->seller_attending_first_name) ? $request->seller_attending_first_name:"";
      $middlename=isset($request->seller_attending_middle_name) ? $request->seller_attending_middle_name:"";
      $lastname=isset($request->seller_attending_last_name) ? $request->seller_attending_last_name:"";
      $contact_address1=isset($request->contact_address1) ? $request->contact_address1:"";
      $contact_address2=isset($request->contact_address2) ? $request->contact_address2:"";
      $city_1=isset($request->city_1) ? $request->city_1:"";
      $state_1=isset($request->state_1) ? $request->state_1:"";
      $zip_1=isset($request->zip_1) ? $request->zip_1:"";
      $etelephone1=isset($request->etelephone1) ? $request->etelephone1:"";
      $mobiletype_1=isset($request->seller_attending_telephone_no) ? $request->seller_attending_telephone_no:"";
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
      DB::table('admin_lender')
      ->insertGetId([ 
       'lendor_type'  => '17',
       'name' =>$request->seller_attending_first_name,
       'countryId' =>$request->countryId,
       'modal_type' => 'Residential',
       'seller_Agent_Company_Name' =>$request->seller_Agent_Company_Name,
       'seller_attending_farm_name' =>$request->seller_attending_farm_name,
       'city' =>$request->seller_attending_city,
       'stateId' =>$request->seller_attending_stateId,
       'zip' =>$request->seller_attending_zip,
       'address' =>$request->seller_attending_address,
       'address2' =>$request->address2,
       'business_no' =>$request->seller_attending_telephone_no,
       'businesstype' =>$request->seller_attending_telephoneNo1Type,
       'businessext' =>$request->seller_attending_sbusinessext,
       'business_no2' =>$request->seller_attending_telephone2,
       'businesstype2' =>$request->seller_attending_telephoneNo2Type,
       'businessext2' =>$request->seller_attending_ext2,
       'email' =>$request->seller_attending_email,
       'cname' =>$request->seller_attending_cname,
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
                 ]);
         }else{
         
          
         }if(empty($request->Purchase_Agent_Information_type)){
          $pstring='';
          for ($i=0; $i <=$request->totalproduct ; $i++) { 
          if(isset($request->lenderproducts[$i]))
          {
             $pstring =$pstring.$request->productid[$i].','; 
          }
      }
     $pstring = rtrim($pstring, ",");
            $minss=isset($request->purchaser_agent_nametype) ? $request->purchaser_agent_nametype:"";
      $firstname=isset($request->purchaser_agent_first_name) ? $request->purchaser_agent_first_name:"";
      $middlename=isset($request->purchaser_agent_middle_name) ? $request->purchaser_agent_middle_name:"";
      $lastname=isset($request->purchaser_agent_last_name) ? $request->purchaser_agent_last_name:"";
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
      DB::table('admin_lender')
      ->insertGetId([ 
       'lendor_type'  => '16',
       'agent_company_name'   => $request->agent_company_name,
       'name' =>$request->purchaser_agent_first_name,
       'modal_type' => 'Residential',
       'countryId' =>$request->purchaser_agent_countryId,
       'seller_Agent_Company_Name' =>$request->seller_Agent_Company_Name,
       'seller_attending_farm_name' =>$request->seller_attending_farm_name,
       'city' =>$request->purchaser_agent_city,
       'stateId' =>$request->purchaser_agent_stateId,
       'zip' =>$request->agent_zip,
       'address' =>$request->purchaser_agent_address,
       'address2' =>$request->address2,
       'business_no' =>$request->purchaser_agent_telephone_no,
       'businesstype' =>$request->purchaser_agent_telephoneNo1Type,
       'businessext' =>$request->purchaser_agent_businessext,
       'business_no2' =>$request->purchaser_agent_telephone2,
       'businesstype2' =>$request->purchaser_agent_telephoneNo2Type,
       'businessext2' =>$request->purchaser_agent_ext2,
       'email' =>$request->agent_email,
       'cname' =>$request->agent_cname,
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
                 ]);
         }else{
         
          
         }
        
         if(!empty($request->Purchase_Agent_Information))
             {
             
                          
                /* Purchaser  Info*/
               DB::table('financial_service_purchase_info')->insertGetId([ 
               'user_id'=> $basicinfo,
       
                /* Purchaser Agent Info*/
                'Purchase_Agent_Information' =>  $request->Purchase_Agent_Information,
                'purchaser_agent_nametype'   => $request->purchaser_agent_nametype,
                'purchaser_agent_first_name'   => $request->purchaser_agent_first_name,
                'purchaser_agent_middle_name'   => $request->purchaser_agent_middle_name,
                'purchaser_agent_last_name'   => $request->purchaser_agent_last_name,
                'agent_company_name'   => $request->agent_company_name,
                'agent_email'   => $request->agent_email,
                'agent_cname'   => $request->agent_cname,
                'purchaser_agent_address'   => $request->purchaser_agent_address,
                'purchaser_agent_address1'   => $request->purchaser_agent_address1,
                'purchaser_agent_countryId'   => $request->purchaser_agent_countryId,
                'purchaser_agent_city'   => $request->purchaser_agent_city,
                'purchaser_agent_stateId'   => $request->purchaser_agent_stateId,
                'agent_zip'   => $request->agent_zip,
                'purchaser_agent_telephone_no'   => $request->purchaser_agent_telephone_no,
                
                'purchaser_agent_telephoneNo1Type'   => $request->purchaser_agent_telephoneNo1Type,
                'purchaser_agent_ext1'   => $request->purchaser_agent_ext1,
                'purchaser_agent_telephone1guardian'   => $request->purchaser_agent_telephone1guardian,
                'purchaser_agent_telephone2'   => $request->purchaser_agent_telephone2,
                'purchaser_agent_telephoneNo2Type'   => $request->purchaser_agent_telephoneNo2Type,
                'purchaser_agent_ext2'   => $request->purchaser_agent_ext2,
                'purchaser_agent_telephone2guardian'   => $request->purchaser_agent_telephone2guardian,
                'Purchase_Agent_Information_type'   => $request->Purchase_Agent_Information_type,
                  ]);
             }
            

           if(!empty($request->Seller_Attorney_Information))
           {
               /* Seller Info*/
               DB::table('financial_service_seller_info')->insertGetId([ 
                 'user_id'=> $basicinfo,
                  'client_type' =>   $request->resclientId,
                  'modal_type' => 'Residential',
                  'seller_attending_farm_name'   => $request->seller_attending_farm_name,
                  'Seller_Attorney_Information_type'   => $request->Seller_Attorney_Information_type,
                  'Seller_Attorney_Information'   => $request->Seller_Attorney_Information,
                  /* Seller attending Info*/
                  'seller_attending_nametype'   => $request->seller_attending_nametype,
                  'seller_attending_first_name'   => $request->seller_attending_first_name,
                  'seller_attending_middle_name'   => $request->seller_attending_middle_name,
                  'seller_attending_last_name'   => $request->seller_attending_last_name,
                  'seller_attending_email'   => $request->seller_attending_email,
                  'seller_attending_cname'   => $request->seller_attending_cname,
                  'seller_attending_address'   => $request->seller_attending_address,
                  'seller_attending_city'   => $request->seller_attending_city,
                  'seller_attending_stateId'   => $request->seller_attending_stateId,
                  'seller_attending_zip'   => $request->seller_attending_zip,
                  'seller_attending_telephone_no'   => $request->seller_attending_telephone_no,
                  'seller_attending_telephoneNo1Type'   => $request->seller_attending_telephoneNo1Type,
                  'seller_attending_sbusinessext'   => $request->seller_attending_sbusinessext,
                  'seller_attending_telephone1guardian'   => $request->seller_attending_telephone1guardian,
                  'seller_attending_telephone2'   => $request->seller_attending_telephone2,
                  'seller_attending_telephoneNo2Type'   => $request->seller_attending_telephoneNo2Type,
                  'seller_attending_ext2'   => $request->seller_attending_ext2,
                  'seller_attending_telephone2guardian'   => $request->seller_attending_telephone2guardian,
     
     
                  'createddate'=>date('Y-m-d')
             ]);
           }
           if(!empty($request->Seller_Agent_Information))
           {
             DB::table('financial_service_seller_info')->insertGetId([ 
               'user_id'=> $basicinfo,
                'client_type' =>   $request->resclientId,
                'modal_type' => 'Residential',
                'Seller_Agent_Information'   => $request->Seller_Agent_Information,
                'Seller_Agent_Information_type'   => $request->Seller_Agent_Information_type,
                'seller_agent_nametype'   => $request->seller_agent_nametype,
                'seller_Agent_Company_Name'   => $request->seller_Agent_Company_Name,
                  'seller_agent_first_name'   => $request->seller_agent_first_name,
                  'seller_agent_middle_name'   => $request->seller_agent_middle_name,
                  'seller_agent_last_name'   => $request->seller_agent_last_name,
                  'seller_agent_email'   => $request->seller_agent_email,
                  'seller_agent_cname'   => $request->seller_agent_cname,
                  'seller_agent_address'   => $request->seller_agent_address,
                  'seller_agent_city'   => $request->seller_agent_city,
                  'seller_agent_zip'   => $request->seller_agent_zip,
                  'seller_agent_telephone_no'   => $request->seller_agent_telephone_no,
                  'seller_agent_telephoneNo1Type'   => $request->seller_agent_telephoneNo1Type,
                  'seller_agent_sbusinessext'   => $request->seller_agent_sbusinessext,
                  'seller_agent_telephone1guardian'   => $request->seller_agent_telephone1guardian,
                  'seller_agent_telephone2'   => $request->seller_agent_telephone2,
                  'seller_agent_telephoneNo2Type'   => $request->seller_agent_telephoneNo2Type,
                  'seller_agent_telephone2guardian'   => $request->seller_agent_telephone2guardian,
                  'createddate'=>date('Y-m-d')
                 ]);
           }
           if(!empty($request->Seller_Information))
           {


             DB::table('financial_service_seller_info')->insertGetId([ 
               'user_id'=> $basicinfo,
                'client_type' =>   $request->resclientId,
                'modal_type' => 'Residential',
                'Seller_Information'   => $request->Seller_Information,

                'Seller_Information_type'   => $request->Seller_Information_type,
                'seller_nametype'   => $request->seller_nametype,
                
                  'seller_first_name'   => $request->seller_first_name,
                  'seller_middle_name'   => $request->seller_middle_name,
                  'seller_last_name'   => $request->seller_last_name,
                  'seller_email'   => $request->seller_email,
                  'seller_cname'   => $request->seller_cname,
                  'seller_address'   => $request->seller_address,
                  'seller_city'   => $request->seller_city,
                  'seller_stateId'   => $request->seller_stateId,
                  'seller_zip'   => $request->seller_zip,
                  'seller_telephone_no'   => $request->seller_telephone_no,
                  'seller_telephoneNo1Type'   => $request->seller_telephoneNo1Type,
                  'seller_ext1'   => $request->seller_ext1,
                  'seller_telephone1guardian'   => $request->seller_telephone1guardian,
                  'seller_telephone2'   => $request->seller_telephone2,
                  'seller_telephoneNo2Type'   => $request->seller_telephoneNo2Type,
                  'seller_ext2'   => $request->seller_ext2,
                  'seller_telephone2guardian'   => $request->seller_telephone2guardian,
                
                  'createddate'=>date('Y-m-d')
                 ]);

             
           }
             if($request->res_type=="Purchase"){

      
              $datepuchase=date('Y-m-d',strtotime($request->purchase_estimate_datenew));

              DB::table('financial_service_purchase_info')->insertGetId([ 
                'user_id'=> $basicinfo,
                 'client_type' =>   $request->resclientId,
                 'modal_type' => 'Residential',
                 'Purchase_Agent_Information' =>   $request->Purchase_Agent_Information,
                 'purchase_type'   =>   $request->purchase_type,
                 'purchase_estimate_date'   =>$datepuchase,
                  'purchase_price'=>$request->purchase_price_parches,
                 'est_down_price'   => $request->est_down_price_parches,
                 'est_percentage'   => $request->est_percentage_parches,
                 'Closing_Clost_Paid_By_Seller'   => $request->Closing_Clost_Paid_By_Seller,
                 'earnets_money_given'   => $request->earnets_money_given,
                 'without_closing_cost' =>$request->without_closing_cost,
                 'loan_amount'   => $request->loan_amount,
                 'loan_per'   => $request->loan_per,
              ]);
             
             

             }else if ($request->res_type == "Refinance") {
              /* Refinance Info */
              DB::table('Refinance_loan')->insertGetId([
                  'user_id' => $basicinfo,
                  'client_type' => $request->resclientId,
                  
                  'purchase_estimate_date' => $request->purchase_estimate_date,
                  'purchase_price' => $request->purchase_price,
                  'purchase_price1' => $request->purchase_price1,
                  'est_down_price_1' => $request->est_down_price_1,
                  'est_down_price_2' => $request->est_down_price_2,
                  'est_percentage' => $request->est_percentage,
                  'est_percentage1' => $request->est_percentage1,
                  'co_borrowercontact_borrower_state2' => $request->co_borrowercontact_borrower_state2,
                  'co_borrowercontact_borrower_state1' => $request->co_borrowercontact_borrower_state1,
                  'difference' => $request->difference,
                  'co_borrowercontact_borrower_state3' => $request->co_borrowercontact_borrower_state3,
                  'co_borrowercontact_borrower_state4' => $request->co_borrowercontact_borrower_state4,
                  'Expected_Rate' => $request->Expected_Rate,
                  'est_down_price1' => $request->est_down_price1,
                  'est_percentagenew1' => $request->est_percentagenew1,
                  'Require_for' => $request->Require_for,
                  'est_down_price' => $request->est_down_price,
                  'Requireest_down_price' => $request->Requireest_down_price, 
                  'Expected_Rate1' => $request->Expected_Rate1,
                  'est_down_price2' => $request->est_down_price2,
                  'est_percentagenew2' => $request->est_percentagenew2,
                  'Require_for1' => $request->Require_for1,
                  'est_down_priceRequire' => $request->est_down_priceRequire,
                  'est_down_priceMonthly' => $request->est_down_priceMonthly,
                  
                  'total_Monthly_Payment' => $request->total_Monthly_Payment,
                  'Loan_AMount_res' => $request->Loan_AMount_res,
                  'Interesst_Rate_res' => $request->Interesst_Rate_res,
                  'Term_Year_res' => $request->Term_Year_res,
                  'res_Requireest_down_price_res' => $request->res_Requireest_down_price_res, 
                  'Term' => $request->Term,
                  'AMortize' => $request->AMortize,
                  'Loan_AMount' => $request->Loan_AMount,
                  'Interesst_Rate' => $request->Interesst_Rate,
                  'Term_Year' => $request->Term_Year,
                  'Requireest_down_price1' => $request->Requireest_down_price1,
                  'Current_Monthly_Payment' => $request->Current_Monthly_Payment,
                  'Current_Monthly_Payment1' => $request->Current_Monthly_Payment1,
                  
              ]);

              
               
          }
             else{


               DB::table('residential_clients')->insertGetId([ 
            'user_id'=> $basicinfo,
             'current_lender_bank'   => $request->current_lender_bank,
           'current_lender_bank_type'   => $request->current_lender_bank_type,
           'lender_bank_name'   => $request->lender_bank_name,
           'res_telephone'   => $request->res_telephone,
           'home_owner_ins'   => $request->home_owner_ins,
           'home_owner_telephone'   => $request->home_owner_telephone,
           'ho_ins_agent_name'   => $request->ho_ins_agent_name,
           'ho_ins_telephone'   => $request->ho_ins_telephone,
           'ho_tax_city1'   => $request->ho_tax_city1,
           'ho_tax_city_name1'   => $request->ho_tax_city_name1,
           'ho_tax_city_name2'   => $request->ho_tax_city_name2,
           'ho_property_tax_city1'   =>  str_replace('$', '' , $request->ho_property_tax_city1),
           'ho_property_tax_county1'   =>  str_replace('$', '' , $request->ho_property_tax_county1),
           'annual_amount1'   =>   str_replace('$', '' , $request->annual_amount1),
           'ho_tax_city2'   =>  str_replace('$', '' , $request->ho_tax_city2),
           'ho_property_tax_city2'   =>  str_replace('$', '' , $request->ho_property_tax_city2),
           'ho_property_tax_county2' => str_replace('$', '' , $request->ho_property_tax_county2),
           'annual_amount2'   =>  str_replace('$', '' , $request->annual_amount2),
           'ho_tax_city3'   =>  str_replace('$', '' , $request->ho_tax_city3),
           'ho_tax_city_name3'   =>  str_replace('$', '' , $request->ho_tax_city_name3),
           'ho_property_tax_city3'   =>   str_replace('$', '' ,$request->ho_property_tax_city3),
           'ho_property_tax_county3'   =>   str_replace('$', '' , $request->ho_property_tax_county3),
           'annual_amount3'   => str_replace('$', '' , $request->annual_amount3),
           'originalAmt'   =>  str_replace('$', '' ,$request->originalAmt) ,
           'current_loan_balance'   =>  str_replace('$', '' ,$request->current_loan_balance),
           'current_interest_rate'   =>  str_replace('%','',$request->current_interest_rate),
           'terms'   => $request->terms,
           'property_tax_county'   => str_replace('$','',$request->property_tax_county),
           'property_tax_local'   =>  str_replace('$','',$request->property_tax_local),
           'payment_pi'   => str_replace('$', '' ,$request->payment_pi),
           'property_tax'   =>  str_replace('$', '' ,$request->property_tax ),
           'ho_insuance'   =>   str_replace('$', '' ,$request->ho_insuance ),
           'total_amt'   =>   str_replace('$', '' ,$request->total_amt),
           'cr_purpose_of_loan'   => $request->cr_purpose_of_loan,
           'cr_est_close_date'   =>  date('Y-m-d',strtotime($request->cr_est_close_date)),
           'cr_requirement'   => $request->cr_requirement,
           'cr_terms'   => $request->cr_terms,
           'cr_property_tax_city'   =>  str_replace('$','',$request->cr_property_tax_city ),
           'cr_property_tax_county'   => str_replace('$','',$request->cr_property_tax_county ),
           'cr_property_tax_local'   =>  str_replace('$','',$request->cr_property_tax_local ),
           'cr_closing_cost'   =>  str_replace('$', '' ,$request->cr_closing_cost),
           'cr_loan_balance'   =>  str_replace('$', '' ,$request->cr_loan_balance), 
           'cr_loan_amt'   =>  str_replace('$', '' ,$request->cr_loan_amt),
           'cr_current_interest_rate'   =>  str_replace('%', '' ,$request->cr_current_interest_rate),
           'cr_payment_pi'   =>  str_replace('$', '' ,$request->cr_payment_pi),
           'cr_ho_insuance'   =>  str_replace('$', '' ,$request->cr_ho_insuance),
           'cr_total_amount'   =>   str_replace('$', '' ,$request->cr_total_amount),
           'createddate'=>date('Y-m-d'),
               ]);

             }

             

             if(!empty($request->licid)) {
             

          foreach ($request->licid as $index => $licid) {

          $total = str_replace(['$', ' '], '', $request->total);
          $amount = str_replace(['$', ' '], '', $request->amount);
          $discount = str_replace(['$', ' '], '', $request->discount);
      
              // Insert a new record
              DB::table('financialservice_license')->insert([
                  'user_id' => $basicinfo,
                  'licid' => $licid, // Assuming $licid is the primary key
                  'licenses' => $request->licenses[$index],
                  'juridiction_name' => $request->juridiction_name[$index],
                  'regularprice_lic' => $request->regularprice_lic[$index],
                  'service_note_details' => $request->service_note_details[$index],
                  'total' => $request->total,
                  'amount' => $request->amount,
                  'discount' => $request->discount,

              ]);
          
      }} else {
        
    }

    if(!empty($request->notes))
    {
       foreach ($request->notes as $key => $value) {
            DB::table('notes')->insertGetId([  /*borrower   Info*/
                 'notes' =>   $value,
                 'admin_id'   => $basicinfo,
                 'type'=>$request->type ]);
        } 
    }

    
if($request->resclientId=='FIN')
{
  return redirect('Ganesh-Admin/financial_servicelist')->with('success', 'Client added successfully');
}
elseif ($request->resclientId == 'INS') {
  return redirect('Ganesh-Admin/insuranceclient_servicelist')->with('success', 'Client added successfully');
}
else{
  return redirect('Ganesh-Admin/residentialcustomer')->with('success', 'Client added successfully');
}

}

    public function edit($id)
    {  
      
      $typeofwork = array('loan originator','loan processor','loan quality control' ); 

      $residential_clients = DB::table('financial_service_clients')->where('id', '=', $id)->first();
      
      $purchase_info = DB::table('financial_service_purchase_info')->where('user_id', '=', $id)->where('client_type','=','RES')->first();
      $Refinance_loan = DB::table('Refinance_loan')->where('user_id', '=', $id)->first();
      $sellert_info = DB::table('financial_service_seller_info')->where('user_id', '=', $id)->where('client_type','=','RES')->first();
      $refinance_data = DB::table('residential_clients')->where('user_id', '=', $id)->first();

        $states = DB::table('citystate')->get();
        $clientlist = DB::table('commonregisters')->select('firstname', 'middlename', 'commonregisters.lastname','commonregisters.company_name', 'commonregisters.id as cid','filename')->where('commonregisters.filename', '!=', "")->orderBy('filename', 'asc')->get();
        $clientlistperson = DB::table('commonregisters')->select('firstname', 'middlename', 'commonregisters.lastname', 'commonregisters.company_name','commonregisters.user_type','commonregisters.id as cid','filename')->where('commonregisters.filename', '!=', "")->where('commonregisters.business_id',"6")->orderBy('filename', 'asc')->get();
           $contact_info = DB::table('residential_clients_contact_userinfos')->where('user_id', '=', $id)->get();
           $contact_info_seller = DB::table('financial_service_seller_info')->where('client_type','=','RES')->where('user_id', '=', $id)->get();
           $contact_info_purchase = DB::table('financial_service_purchase_info')->where('client_type','=','RES')->where('user_id', '=', $id)->get();


           $purchase_contact_info = DB::table('financial_service_purchase_info')->where('client_type','=','RES')->where('user_id', '=', $id)->get();

           $service_contact_info = DB::table('financial_service_seller_info')->where('client_type','=','RES')->where('user_id', '=', $id)->get();

           $servicetypes=  DB::table('servicetypes')->where('servicetype','=',17)->get();
           $bankdata = DB::table('bankmaster')->orderBy('id', 'DESC')->get();
           $admin_lender = DB::table('admin_lender')->orderBy('id', 'DESC')->get();
           $insurance_company = DB::table('admin_lender')->where('lendor_type','=',12)->orderBy('id', 'DESC')->get();
           $insurance_company_agent = DB::table('admin_lender')->where('lendor_type','=',14)->orderBy('id', 'DESC')->get();
           $taxstates = DB::table('taxstates')->where('state','=','GA')->orderBy('county', 'ASC')->get();
           $employees_list = DB::table('employees')->select('*')->where('type','=','employee')->get();

        return view('fac-Bhavesh-0554.residentialcustomer.residentialcustomer-edit', compact(['Refinance_loan','contact_info_purchase','contact_info_seller','residential_clients','purchase_contact_info','service_contact_info','clientlist','clientlistperson','states','contact_info','servicetypes','bankdata','admin_lender','insurance_company','insurance_company_agent','taxstates','typeofwork' ,'purchase_info','sellert_info','refinance_data','employees_list']));
    }
    public function clientsetup($id)
    {  
      $typeofwork = array('loan originator','loan processor','loan quality control' ); 
      
      $residential_clients = DB::table('financial_service_clients')->where('id', '=', $id)->first();
      $purchase_info = DB::table('financial_service_purchase_info')->where('user_id', '=', $id)->where('client_type','=','RES')->first();
      $sellert_info = DB::table('financial_service_seller_info')->where('user_id', '=', $id)->where('client_type','=','RES')->first();
      $Refinance_loan = DB::table('Refinance_loan')->where('user_id', '=', $id)->first();
      $refinance_data = DB::table('residential_clients')->where('user_id', '=', $id)->first();

        $states = DB::table('citystate')->get();
        $clientlist = DB::table('commonregisters')->select('firstname', 'middlename', 'commonregisters.lastname','commonregisters.company_name', 'commonregisters.id as cid','filename')->where('commonregisters.filename', '!=', "")->orderBy('filename', 'asc')->get();
        $clientlistperson = DB::table('commonregisters')->select('firstname', 'middlename', 'commonregisters.lastname', 'commonregisters.company_name','commonregisters.user_type','commonregisters.id as cid','filename')->where('commonregisters.filename', '!=', "")->where('commonregisters.business_id',"6")->orderBy('filename', 'asc')->get();
           $contact_info = DB::table('residential_clients_contact_userinfos')->where('user_id', '=', $id)->get();
           $contact_info_seller = DB::table('financial_service_seller_info')->where('user_id', '=', $id)->get();
           $contact_info_purchase = DB::table('financial_service_purchase_info')->where('user_id', '=', $id)->get();


           $purchase_contact_info = DB::table('financial_service_purchase_info')->where('user_id', '=', $id)->get();

           $service_contact_info = DB::table('financial_service_seller_info')->where('user_id', '=', $id)->get();

           $servicetypes=  DB::table('servicetypes')->where('servicetype','=',17)->get();
           $bankdata = DB::table('bankmaster')->orderBy('id', 'DESC')->get();
           $admin_lender = DB::table('admin_lender')->orderBy('id', 'DESC')->get();
           $insurance_company = DB::table('admin_lender')->where('lendor_type','=',12)->orderBy('id', 'DESC')->get();
           $insurance_company_agent = DB::table('admin_lender')->where('lendor_type','=',14)->orderBy('id', 'DESC')->get();
           $taxstates = DB::table('taxstates')->where('state','=','GA')->orderBy('county', 'ASC')->get();
           $employees_list = DB::table('employees')->select('*')->where('type','=','employee')->get();
      return view('fac-Bhavesh-0554.residentialcustomer.clientsetup', compact(['Refinance_loan','contact_info_purchase','contact_info_seller','residential_clients','purchase_contact_info','service_contact_info','clientlist','clientlistperson','states','contact_info','servicetypes','bankdata','admin_lender','insurance_company','insurance_company_agent','taxstates','typeofwork' ,'purchase_info','sellert_info','refinance_data','employees_list']));
    }

    public function worktodo($id)
    {  
      $residential_clients = DB::table('financial_service_clients')->where('id', '=', $id)->first();
      return view('fac-Bhavesh-0554.residentialcustomer.worktodo',compact(['residential_clients']));
    }

    public function workstatus($id)
    {  
      $residential_clients = DB::table('financial_service_clients')->where('id', '=', $id)->first();
      return view('fac-Bhavesh-0554.residentialcustomer.workstatus',compact(['residential_clients']));
    }


  public function update_updateResponsible(Request $request, $id)
  {


        $returnValue11 = DB::table('financial_service_clients')
        ->where('id', '=', $id)
        ->update([
            'employee_r' => isset($request->employee_r) ? $request->employee_r : "", 
           'acc_check_by' => isset($request->acc_check_by) ? $request->acc_check_by : "", 
           'typeofworkaccount' => isset($request->typeofworkaccount) ? $request->typeofworkaccount : "", 
           'accounting_software' => isset($request->accounting_software) ? $request->accounting_software : "", 
           'accounting_location' => isset($request->accounting_location) ? $request->accounting_location : "", 
           'monthlynote' => isset($request->monthlynote) ? $request->monthlynote : "", 
       ]);
        if($request->Type == "editClient"){
         return redirect('/Ganesh-Admin/residentialcustomer/' . $id . '/clientsetup?action=tab4primary')->with('success', 'Basic Information updated successfully!');
        } else {
         return redirect('/Ganesh-Admin/residentialcustomer/' . $id . '/edit?action=tab6primary')->with('success', 'Basic Information updated successfully!');
        }
  }

public function update(Request $request, $id)
{

if($request->co_borrower_type=="Spouse")
{
     $borrower_maritial_first_name=$request->borrower_maritial_first_name_spo;
}else{
    $borrower_maritial_first_name=$request->borrower_maritial_first_name;
}

$returnValue11 = DB::table('financial_service_clients')
        ->where('id', '=', $id)
        ->update([

           'fsc_client' => isset($request->fsc_client) ? $request->fsc_client : "",
           'co_borrower_type'   =>isset($request->co_borrower_type) ? $request->co_borrower_type : "",
           //'fsc_client_id' => isset($request->fsc_client_id) ? $request->fsc_client_id : "",
           'borrower_nametype' => isset($request->borrower_nametype) ? $request->borrower_nametype : "",
           'borrower_first_name' => isset($request->borrower_first_name) ? $request->borrower_first_name : "",
           'borrower_middle_name' => isset($request->borrower_middle_name) ? $request->borrower_middle_name : "",
           'borrower_last_name' => isset($request->borrower_last_name) ? $request->borrower_last_name : "",
           'borrower_type'   =>   $request->borrower_type,
           'borrower_maritial_nametype'   =>   $request->borrower_maritial_nametype,
           'borrower_maritial_first_name'   =>   $borrower_maritial_first_name,
           'borrower_maritial_middle_name'   =>   $request->borrower_maritial_middle_name,
           'borrower_maritial_last_name'   =>   $request->borrower_maritial_last_name,
           'borrower_maritial_type'   =>   $request->borrower_maritial_type,
           'borrower_address' => isset($request->borrower_address) ? $request->borrower_address : "",
           'borrower_address1' => isset($request->borrower_address1) ? $request->borrower_address1 : "",
           'borrower_countryId' => isset($request->borrower_countryId) ? $request->borrower_countryId : "",
           'borrower_city' => isset($request->borrower_city) ? $request->borrower_city : "",
           'borrower_stateId' => isset($request->borrower_stateId) ? $request->borrower_stateId : "",
           'borrower_zip' => isset($request->borrower_zip) ? $request->borrower_zip : "",
           'borrower_telno1' => isset($request->borrower_telno1) ? $request->borrower_telno1 : "",
           'borrower_telephoneNo1Type' => isset($request->borrower_telephoneNo1Type) ? $request->borrower_telephoneNo1Type : "",
           'borrower_businessext' => isset($request->borrower_businessext) ? $request->borrower_businessext : "",
           'borrower_telephone1guardian' => isset($request->borrower_telephone1guardian) ? $request->borrower_telephone1guardian : "",
           'borrower_telephone2' => isset($request->borrower_telephone2) ? $request->borrower_telephone2 : "",
           'borrower_telephoneNo2Type' => isset($request->borrower_telephoneNo2Type) ? $request->borrower_telephoneNo2Type : "",
           'borrower_ext2' => isset($request->borrower_ext2) ? $request->borrower_ext2 : "",
           'borrower_telephone2guardian' => isset($request->borrower_telephone2guardian) ? $request->borrower_telephone2guardian : "",
           'borrower_email' => isset($request->borrower_email) ? $request->borrower_email : "",
           'borrower_billingtoo' => $request->borrower_billingtoo,
           'co_borrower_fsc_client' => isset($request->co_borrower_fsc_client) ? $request->co_borrower_fsc_client : "",
           //'co_borrower_fsc_client_id' => isset($request->co_borrower_fsc_client_id) ? $request->co_borrower_fsc_client_id : "",
           'co_borrower_nametype' => isset($request->co_borrower_nametype) ? $request->co_borrower_nametype : "",
           'co_borrower_first_name' => isset($request->co_borrower_first_name) ? $request->co_borrower_first_name : "",
           'co_borrower_middle_name' => isset($request->co_borrower_middle_name) ? $request->co_borrower_middle_name : "", 
           'co_borrower_last_name' => isset($request->co_borrower_last_name) ? $request->co_borrower_last_name : "",
           'co_borrower_address' => isset($request->second_co_borrower_address) ? $request->second_co_borrower_address : "",
           'co_borrower_address1' => isset($request->co_borrower_address1) ? $request->co_borrower_address1 : "",
           'co_borrower_city' => isset($request->co_borrower_city) ? $request->co_borrower_city : "",
           'co_borrower_stateId' => isset($request->co_borrower_stateId) ? $request->co_borrower_stateId : "",
           'co_borrower_zip' => isset($request->co_borrower_zip) ? $request->co_borrower_zip : "",
           'co_borrower_telno1' => isset($request->co_borrower_telno1) ? $request->co_borrower_telno1 : "",
           'co_borrower_telephoneNo1Type' => isset($request->co_borrower_telephoneNo1Type) ? $request->co_borrower_telephoneNo1Type : "",
           'co_borrower_ext1' => isset($request->co_borrower_ext1) ? $request->co_borrower_ext1 : "",
           'co_borrower_telephone1guardian' => isset($request->co_borrower_telephone1guardian) ? $request->co_borrower_telephone1guardian : "",
           'co_borrower_telno2' => isset($request->co_borrower_telno2) ? $request->co_borrower_telno2 : "",
           'co_borrower_telephoneNo2Type' => isset($request->co_borrower_telephoneNo2Type) ? $request->co_borrower_telephoneNo2Type : "",
           'co_borrower_ext2' => isset($request->co_borrower_ext2) ? $request->co_borrower_ext2 : "",
           'co_borrower_telephone2guardian' => isset($request->co_borrower_telephone2guardian) ? $request->co_borrower_telephone2guardian : "",
           'co_borrower_email' => isset($request->co_borrower_email) ? $request->co_borrower_email : "",
           'monthlynote' => isset($request->monthlynote) ? $request->monthlynote : "",
           
       ]);


       if($request->clientsetup=="clientsetup")
{
  return redirect('Ganesh-Admin/residentialcustomer/' . $id . '/clientsetup')->with('success', 'Basic Information updated successfully!');
}else{
  return redirect('Ganesh-Admin/residentialcustomer/' . $id . '/edit')->with('success', 'Basic Information updated successfully!');
}
    

}       
public function residentialpurchaseloanupdate(Request $request, $id)
{

if($request->co_borrower_type=="Spouse")
{
     $borrower_maritial_first_name=$request->borrower_maritial_first_name_spo;
}else{
    $borrower_maritial_first_name=$request->borrower_maritial_first_name;
}

$datepuchase22=date('Y-m-d',strtotime($request->purchase_estimate_datenew));

if($request->type == "Purchase"){
$returnValue111 = DB::table('financial_service_purchase_info')
        ->where('user_id', '=', $id)
        ->update([

           
           'purchase_type' => isset($request->purchase_type) ? $request->purchase_type : "",
           'purchase_estimate_date' =>$datepuchase22,
           'purchase_price' => isset($request->purchase_price_parches) ? $request->purchase_price_parches : "",
           'est_down_price' => isset($request->est_down_price_parches) ? $request->est_down_price_parches : "",
           'est_percentage' => isset($request->est_percentage_parches) ? $request->est_percentage_parches : "",
           'Closing_Clost_Paid_By_Seller' => isset($request->Closing_Clost_Paid_By_Seller) ? $request->Closing_Clost_Paid_By_Seller : "",
           'earnets_money_given' => isset($request->earnets_money_given) ? $request->earnets_money_given : "",
           'without_closing_cost' => isset($request->without_closing_cost) ? $request->without_closing_cost : "",
           'loan_amount' => $request->loan_amount,
           'loan_per' => $request->loan_per,
          
       ]);
} else {
$returnValue111 = DB::table('Refinance_loan')
        ->where('user_id', '=', $id)
        ->update([
          'purchase_estimate_date' => $request->purchase_estimate_date,
          'purchase_price' => $request->purchase_price,
          'purchase_price1' => $request->purchase_price1,
          'est_down_price_1' => $request->est_down_price_1,
          'est_down_price_2' => $request->est_down_price_2,
          'est_percentage' => $request->est_percentage,
          'est_percentage1' => $request->est_percentage1,
          'co_borrowercontact_borrower_state2' => $request->co_borrowercontact_borrower_state2,
          'co_borrowercontact_borrower_state1' => $request->co_borrowercontact_borrower_state1,
          'difference' => $request->difference,
          'co_borrowercontact_borrower_state3' => $request->co_borrowercontact_borrower_state3,
          'co_borrowercontact_borrower_state4' => $request->co_borrowercontact_borrower_state4,
          'Expected_Rate' => $request->Expected_Rate,
          'est_down_price1' => $request->est_down_price1,
          'est_percentagenew1' => $request->est_percentagenew1,
          'Require_for' => $request->Require_for,
          'est_down_price' => $request->est_down_price,
          'Requireest_down_price' => $request->Requireest_down_price, 
          'Expected_Rate1' => $request->Expected_Rate1,
          'est_down_price2' => $request->est_down_price2,
          'est_percentagenew2' => $request->est_percentagenew2,
          'Require_for1' => $request->Require_for1,
          'est_down_priceRequire' => $request->est_down_priceRequire,
          'est_down_priceMonthly' => $request->est_down_priceMonthly,
          
          'total_Monthly_Payment' => $request->total_Monthly_Payment,
          'Loan_AMount_res' => $request->Loan_AMount_res,
          'Interesst_Rate_res' => $request->Interesst_Rate_res,
          'Term_Year_res' => $request->Term_Year_res,
          'res_Requireest_down_price_res' => $request->res_Requireest_down_price_res, 
          'Term' => $request->Term,
          'AMortize' => $request->AMortize,
          'Loan_AMount' => $request->Loan_AMount,
          'Interesst_Rate' => $request->Interesst_Rate,
          'Term_Year' => $request->Term_Year,
          'Requireest_down_price1' => $request->Requireest_down_price1,
          'Current_Monthly_Payment' => $request->Current_Monthly_Payment,
          'Current_Monthly_Payment1' => $request->Current_Monthly_Payment1,
       ]);
}


if($request->clientsetupparches=="clientsetupparches")
{
  return redirect('Ganesh-Admin/residentialcustomer/' . $id . '/clientsetup?action=tab6primary')->with('success', 'Basic Information updated successfully!');
}else{
  return redirect('Ganesh-Admin/residentialcustomer/' . $id . '/edit?action=tabservice')->with('success', 'Basic Information updated successfully!');
}
    

}          
public function getcontactdata()
{
   $validated = $request->validate([
                'id'   => 'required|integer|exists:residential_clients,id',
                'stid' => 'nullable|integer',
            ]);

            $id = $validated['id'];
            $stid = $validated['stid'] ?? null;
    if($stid==1)
    {
        $data = DB::table('residential_clients')->select(
            'id as id',
            'contact_borrower_billingtoo as contact_borrower_billingtoo',
            'contact_borrower_nametype as contact_borrower_nametype',
            'contact_borrower_first_name as contact_borrower_first_name',
            'contact_borrower_middle_name as contact_borrower_middle_name',
            'contact_borrower_last_name as contact_borrower_last_name',
            'co_contact_borrower_address as co_contact_borrower_address',
            'co_contact_borrower_address1 as co_contact_borrower_address1',
            'co_contact_borrower_city as co_contact_borrower_city',
            'co_contact_borrower_state as co_contact_borrower_state',
            'co_contact_borrower_zip as co_contact_borrower_zip',
            'contact_borrower_telno1 as contact_borrower_telno1',
            'contact_borrower_telephoneNo1Type as contact_borrower_telephoneNo1Type',
            'contact_borrower_telno2 as contact_borrower_telno2',
            'contact_borrower_telephoneNo2Type as contact_borrower_telephoneNo2Type',
            'contact_borrower_ext1 as contact_borrower_ext1',
            'contact_borrower_ext2 as contact_borrower_ext2',
            'contact_email as contact_email',
            'contact_borrower_telephone1guardian as contact_borrower_telephone1guardian',
            'contact_borrower_telephone2guardian as contact_borrower_telephone2guardian')
        ->where('id','=',$id)->first();
    }
    else if($stid==7)
    {
     $data = DB::table('residential_clients_contact_userinfos')->select(
        'id as id',
        'contact_borrower_nametype as contact_borrower_nametype',
        'contact_borrower_first_name as contact_borrower_first_name',
        'contact_borrower_middle_name as contact_borrower_middle_name',
        'contact_borrower_last_name as contact_borrower_last_name',
        'co_contact_borrower_address as co_contact_borrower_address',
        'co_contact_borrower_address1 as co_contact_borrower_address1',
        'co_contact_borrower_city as co_contact_borrower_city',
        'co_contact_borrower_state as co_contact_borrower_state',
        'co_contact_borrower_zip as co_contact_borrower_zip',
        'contact_borrower_telno1 as contact_borrower_telno1',
        'contact_borrower_telephoneNo1Type as contact_borrower_telephoneNo1Type',
        'contact_borrower_telno2 as contact_borrower_telno2',
        'contact_borrower_telephoneNo2Type as contact_borrower_telephoneNo2Type',
        'contact_borrower_ext1 as contact_borrower_ext1',
        'contact_borrower_ext2 as contact_borrower_ext2',
        'contact_email as contact_email',
        'contact_borrower_telephone1guardian as contact_borrower_telephone1guardian',
        'contact_borrower_telephone2guardian as contact_borrower_telephone2guardian')->where('id','=',$id)->first();
    } else if($stid==77)
    {
     $data = DB::table('financial_service_clients_contact_userinfos')->select(
        'id as id',
        'contact_borrower_nametype as contact_borrower_nametype',
        'contact_borrower_first_name as contact_borrower_first_name',
        'contact_borrower_middle_name as contact_borrower_middle_name',
        'contact_borrower_last_name as contact_borrower_last_name',
        'co_contact_borrower_address as co_contact_borrower_address',
        'co_contact_borrower_address1 as co_contact_borrower_address1',
        'co_contact_borrower_city as co_contact_borrower_city',
        'co_contact_borrower_state as co_contact_borrower_state',
        'co_contact_borrower_zip as co_contact_borrower_zip',
        'contact_borrower_telno1 as contact_borrower_telno1',
        'contact_borrower_telephoneNo1Type as contact_borrower_telephoneNo1Type',
        'contact_borrower_telno2 as contact_borrower_telno2',
        'contact_borrower_telephoneNo2Type as contact_borrower_telephoneNo2Type',
        'contact_borrower_ext1 as contact_borrower_ext1',
        'contact_borrower_ext2 as contact_borrower_ext2',
        'contact_email as contact_email',
        'contact_borrower_telephone1guardian as contact_borrower_telephone1guardian',
        'contact_borrower_telephone2guardian as contact_borrower_telephone2guardian')->where('id','=',$id)->first();
    }   else if($stid==2)
    {
     $data = DB::table('residential_clients_contact_userinfos')->select(
        'id as id',
        'co_contact_borrower_nametype as contact_borrower_nametype',
        'co_contact_borrower_first_name as contact_borrower_first_name',
        'co_contact_borrower_middle_name as contact_borrower_middle_name',
        'co_contact_borrower_last_name as contact_borrower_last_name',
        'co_contact_borrower_address as co_contact_borrower_address',
        'co_contact_borrower_address1 as co_contact_borrower_address1',
        'co_contact_borrower_city as co_contact_borrower_city',
        'co_contact_borrower_state as co_contact_borrower_state',
        'co_contact_borrower_zip as co_contact_borrower_zip',
        'contact_borrower_telno1 as contact_borrower_telno1',
        'contact_borrower_telephoneNo1Type as contact_borrower_telephoneNo1Type',
        'contact_borrower_telno2 as contact_borrower_telno2',
        'contact_borrower_telephoneNo2Type as contact_borrower_telephoneNo2Type',
        'contact_borrower_ext1 as contact_borrower_ext1',
        'contact_borrower_ext2 as contact_borrower_ext2',
        'contact_email as contact_email',
        'contact_borrower_telephone1guardian as contact_borrower_telephone1guardian',
        'contact_borrower_telephone2guardian as contact_borrower_telephone2guardian')->where('id','=',$id)->first();
 }else if($stid==3){
 
 $data = DB::table('financial_service_seller_info')->select(
              'id as id',
              'seller_nametype as contact_borrower_nametype',
              'seller_first_name as contact_borrower_first_name',
              'seller_middle_name as contact_borrower_middle_name',
              'seller_last_name as contact_borrower_last_name',
              'seller_address as co_contact_borrower_address',
              // 'co_contact_borrower_address1 as co_contact_borrower_address1',
              'seller_city as co_contact_borrower_city',
              'seller_stateId as co_contact_borrower_state',
              'seller_zip as co_contact_borrower_zip',
              'seller_telephone_no as contact_borrower_telno1',
              'seller_telephoneNo1Type as contact_borrower_telephoneNo1Type',
              'seller_telephone2 as contact_borrower_telno2',
              'seller_telephoneNo2Type as contact_borrower_telephoneNo2Type',
              'seller_ext1 as contact_borrower_ext1',
              'seller_ext2 as contact_borrower_ext2',
              'seller_email as contact_email',
              'seller_telephone1guardian as contact_borrower_telephone1guardian',
              'seller_telephone2guardian as contact_borrower_telephone2guardian')->where('id','=',$id)->first();
 } else if($stid==4){
      $data = DB::table('financial_service_purchase_info')->select(
              'id as id',
              'purchaser_agent_nametype as contact_borrower_nametype',
              'purchaser_agent_first_name as contact_borrower_first_name',
              'purchaser_agent_middle_name as contact_borrower_middle_name',
              'purchaser_agent_last_name as contact_borrower_last_name',
              'purchaser_agent_address as co_contact_borrower_address',
              'purchaser_agent_address1 as co_contact_borrower_address1',
              'purchaser_agent_city as co_contact_borrower_city',
              'purchaser_agent_stateId as co_contact_borrower_state',
              'agent_zip as co_contact_borrower_zip',
              'purchaser_agent_telephone_no as contact_borrower_telno1',
              'purchaser_agent_telephoneNo1Type as contact_borrower_telephoneNo1Type',
              'purchaser_agent_telephone2 as contact_borrower_telno2',
              'purchaser_agent_telephoneNo2Type as contact_borrower_telephoneNo2Type',
              'purchaser_agent_ext1 as contact_borrower_ext1',
              'purchaser_agent_ext2 as contact_borrower_ext2',
              'agent_email as contact_email',
              'purchaser_agent_telephone1guardian as contact_borrower_telephone1guardian',
              'purchaser_agent_telephone2guardian as contact_borrower_telephone2guardian')->where('id','=',$id)->first();
 } else if($stid==5){
      $data = DB::table('financial_service_seller_info')->select(
              'id as id',
              'seller_agent_nametype as contact_borrower_nametype',
              'seller_agent_first_name as contact_borrower_first_name',
              'seller_agent_middle_name as contact_borrower_middle_name',
              'seller_agent_last_name as contact_borrower_last_name',
              'seller_agent_address as co_contact_borrower_address',
              // 'purchaser_agent_address1 as co_contact_borrower_address1',
              'seller_agent_city as co_contact_borrower_city',
              'seller_agent_stateId as co_contact_borrower_state',
              'seller_agent_zip as co_contact_borrower_zip',
              'seller_agent_telephone_no as contact_borrower_telno1',
              'seller_agent_telephoneNo1Type as contact_borrower_telephoneNo1Type',
              'seller_agent_telephone2 as contact_borrower_telno2',
              'seller_agent_telephoneNo2Type as contact_borrower_telephoneNo2Type',
              'seller_agent_sbusinessext as contact_borrower_ext1',
              'seller_agent_ext2 as contact_borrower_ext2',
              'seller_agent_email as contact_email',
              'seller_agent_telephone1guardian as contact_borrower_telephone1guardian',
              'seller_agent_telephone2guardian as contact_borrower_telephone2guardian')->where('id','=',$id)->first();
 } else if($stid==1121){
   $data = DB::table('financial_service_clients')->select(
            'id as id',
            'contact_borrower_billingtoo as contact_borrower_billingtoo',
            'contact_borrower_nametype as contact_borrower_nametype',
            'ContactPersonName as contact_borrower_first_name',
            'contact_borrower_middle_name as contact_borrower_middle_name',
            'contact_borrower_last_name as contact_borrower_last_name',
            'borrower_address as co_contact_borrower_address',
            'borrower_city as co_contact_borrower_city',
            'borrower_stateId as co_contact_borrower_state',
            'borrower_zip as co_contact_borrower_zip',
            'borrower_telno1 as contact_borrower_telno1',
            'borrower_telephoneNo1Type as contact_borrower_telephoneNo1Type',
            'borrower_telephone2 as contact_borrower_telno2',
            'borrower_telephoneNo2Type as contact_borrower_telephoneNo2Type',
            'borrower_businessext as contact_borrower_ext1',
            'borrower_ext2 as contact_borrower_ext2',
            'borrower_email as contact_email',
            'contact_borrower_telephone1guardian as contact_borrower_telephone1guardian',
            'contact_borrower_telephone2guardian as contact_borrower_telephone2guardian')
        ->where('id','=',$id)->first();
 } else {
      $data = DB::table('financial_service_seller_info')->select(
              'id as id',
              'seller_attending_nametype as contact_borrower_nametype',
              'seller_attending_first_name as contact_borrower_first_name',
              'seller_attending_middle_name as contact_borrower_middle_name',
              'seller_attending_last_name as contact_borrower_last_name',
              'seller_attending_address as co_contact_borrower_address',
              // 'purchaser_agent_address1 as co_contact_borrower_address1',
              'seller_attending_city as co_contact_borrower_city',
              'seller_attending_stateId as co_contact_borrower_state',
              'seller_attending_zip as co_contact_borrower_zip',
              'seller_attending_telephone_no as contact_borrower_telno1',
              'seller_attending_telephoneNo1Type as contact_borrower_telephoneNo1Type',
              'seller_attending_telephone2 as contact_borrower_telno2',
              'seller_attending_telephoneNo2Type as contact_borrower_telephoneNo2Type',
              'seller_attending_sbusinessext as contact_borrower_ext1',
              'seller_attending_ext2 as contact_borrower_ext2',
              'seller_attending_email as contact_email',
              'seller_attending_telephone1guardian as contact_borrower_telephone1guardian',
              'seller_attending_telephone2guardian as contact_borrower_telephone2guardian')->where('id','=',$id)->first();
 }
 return response()->json($data);
}


public function addorupdatecontact(Request $request)
{
    // echo "<pre>";
    // print_r($_POST);die;
  $id = $request->clientbank_id;
  $cid=isset($request->cid) ? $request->cid:"";
  $ccid=isset($request->ccid) ? $request->ccid:"";


  $contact_borrower_nametype=isset($request->contact_borrower_nametype) ? $request->contact_borrower_nametype:"";
  $contact_borrower_first_name=isset($request->contact_borrower_first_name) ? $request->contact_borrower_first_name:"";

  $contact_borrower_middle_name=isset($request->contact_borrower_middle_name) ? $request->contact_borrower_middle_name:"";
  $contact_borrower_last_name=isset($request->contact_borrower_last_name) ? $request->contact_borrower_last_name:"";

  $co_contact_borrower_address=isset($request->co_contact_borrower_address) ? $request->co_contact_borrower_address:"";
  $co_contact_borrower_address1=isset($request->co_contact_borrower_address1) ? $request->co_contact_borrower_address1:"";

  $co_borrower_city=isset($request->co_borrower_city) ? $request->co_borrower_city:"";
  $co_borrower_state=isset($request->borrower_stateId) ? $request->borrower_stateId:"";
  $co_borrower_zip=isset($request->co_borrower_zip) ? $request->co_borrower_zip:"";


  $contact_borrower_telno1=isset($request->contact_borrower_telno1) ? $request->contact_borrower_telno1:"";
  $contact_borrower_telephoneNo1Type=isset($request->contact_borrower_telephoneNo1Type) ? $request->contact_borrower_telephoneNo1Type:"";
  $contact_borrower_ext1=isset($request->contact_borrower_ext1) ? $request->contact_borrower_ext1:"";
  $contact_borrower_telephone1guardian=isset($request->contact_borrower_telephone1guardian) ? $request->contact_borrower_telephone1guardian:"";
  $contact_borrower_telno2=isset($request->contact_borrower_telno2) ? $request->contact_borrower_telno2:"";
  $contact_borrower_telephoneNo2Type=isset($request->contact_borrower_telephoneNo2Type) ? $request->contact_borrower_telephoneNo2Type:"";
  $contact_borrower_ext2=isset($request->contact_borrower_ext2) ? $request->contact_borrower_ext2:"";
  $contact_borrower_telephone2guardian=isset($request->contact_borrower_telephone2guardian) ? $request->contact_borrower_telephone2guardian:"";
  $contact_email=isset($request->contact_email) ? $request->contact_email:"";
 
  if($ccid == '0')
  {
    $branch_ids = DB::table('residential_clients_contact_userinfos')
    ->insertGetId([ 
     'user_id' => $cid,
     'contact_borrower_nametype' =>$contact_borrower_nametype,
    
     'contact_borrower_first_name' =>$contact_borrower_first_name,
     'contact_borrower_middle_name' =>$contact_borrower_middle_name,
     'contact_borrower_last_name' =>$contact_borrower_last_name,
     'co_contact_borrower_address' =>$co_contact_borrower_address,
     'co_contact_borrower_address1' =>$co_contact_borrower_address1,
     'co_contact_borrower_city' =>$co_borrower_city,
     'co_contact_borrower_state' =>$co_borrower_state,
     'co_contact_borrower_zip' =>$co_borrower_zip,
     'contact_borrower_telno1' =>$contact_borrower_telno1,
     'contact_borrower_telephoneNo1Type' =>$contact_borrower_telephoneNo1Type,
     'contact_borrower_ext1' =>$contact_borrower_ext1,
     'contact_borrower_telno2' =>$contact_borrower_telno2,
     'contact_borrower_telephoneNo2Type' =>$contact_borrower_telephoneNo2Type,
     'contact_borrower_ext2' =>$contact_borrower_ext2,
     'contact_borrower_telephone2guardian' =>$contact_borrower_telephone2guardian,
     'contact_email' =>$contact_email,
     
 ]);
 if($request->clientContact == "clientContact"){
 return redirect('/Ganesh-Admin/residentialcustomer/'. $cid.'/clientsetup?action=tab2primary')->with('success', 'Your Record Added Successfully');
 } else {
  return redirect('/Ganesh-Admin/residentialcustomer/'. $cid.'/edit?action=tab2primary')->with('success', 'Your Record Added Successfully');
 }
}
else
{
    if($request->stid === 1)
    {
     $branch_update = DB::table('residential_clients')->where('id', '=', $ccid)
     ->update([ 
     'contact_borrower_nametype' =>$contact_borrower_nametype,
     'contact_borrower_first_name' =>$contact_borrower_first_name,
     'contact_borrower_middle_name' =>$contact_borrower_middle_name,
     'contact_borrower_last_name' =>$contact_borrower_last_name,
     'co_contact_borrower_address' =>$co_contact_borrower_address,
     'co_contact_borrower_address1' =>$co_contact_borrower_address1,
     'co_contact_borrower_city' =>$co_borrower_city,
     'co_contact_borrower_state' =>$co_borrower_state,
     'co_contact_borrower_zip' =>$co_borrower_zip,
     'contact_borrower_telno1' =>$contact_borrower_telno1,
     'contact_borrower_telephoneNo1Type' =>$contact_borrower_telephoneNo1Type,
     'contact_borrower_ext1' =>$contact_borrower_ext1,
     'contact_borrower_telno2' =>$contact_borrower_telno2,
     'contact_borrower_telephoneNo2Type' =>$contact_borrower_telephoneNo2Type,
     'contact_borrower_ext2' =>$contact_borrower_ext2,
     'contact_borrower_telephone2guardian' =>$contact_borrower_telephone2guardian,
     'contact_email' =>$contact_email,
     ]);
 }
 else if($request->stid === 7)
 {
     $branch_update = DB::table('residential_clients_contact_userinfos')->where('id', '=', $ccid)
     ->update([ 
       'user_id' => $cid,
       'contact_borrower_nametype' =>$contact_borrower_nametype,
       'contact_borrower_first_name' =>$contact_borrower_first_name,
       'contact_borrower_middle_name' =>$contact_borrower_middle_name,
       'contact_borrower_last_name' =>$contact_borrower_last_name,
       'co_contact_borrower_address' =>$co_contact_borrower_address,
       'co_contact_borrower_address1' =>$co_contact_borrower_address1,
       'co_contact_borrower_city' =>$co_borrower_city,
       'co_contact_borrower_state' =>$co_borrower_state,
       'co_contact_borrower_zip' =>$co_borrower_zip,
       'contact_borrower_telno1' =>$contact_borrower_telno1,
       'contact_borrower_telephoneNo1Type' =>$contact_borrower_telephoneNo1Type,
       'contact_borrower_ext1' =>$contact_borrower_ext1,
       'contact_borrower_telno2' =>$contact_borrower_telno2,
       'contact_borrower_telephoneNo2Type' =>$contact_borrower_telephoneNo2Type,
       'contact_borrower_ext2' =>$contact_borrower_ext2,
       'contact_borrower_telephone2guardian' =>$contact_borrower_telephone2guardian,
       'contact_email' =>$contact_email,
    ]);
 } else if($request->stid === 2)
 {
     $branch_update = DB::table('residential_clients_contact_userinfos')->where('id', '=', $ccid)
     ->update([ 
       'user_id' => $cid,
       'co_contact_borrower_nametype' =>$contact_borrower_nametype,
       'co_contact_borrower_first_name' =>$contact_borrower_first_name,
       'co_contact_borrower_middle_name' =>$contact_borrower_middle_name,
       'co_contact_borrower_last_name' =>$contact_borrower_last_name,
       'co_contact_borrower_address' =>$co_contact_borrower_address,
       'co_contact_borrower_address1' =>$co_contact_borrower_address1,
       'co_contact_borrower_city' =>$co_borrower_city,
       'co_contact_borrower_state' =>$co_borrower_state,
       'co_contact_borrower_zip' =>$co_borrower_zip,
       'contact_borrower_telno1' =>$contact_borrower_telno1,
       'contact_borrower_telephoneNo1Type' =>$contact_borrower_telephoneNo1Type,
       'contact_borrower_ext1' =>$contact_borrower_ext1,
       'contact_borrower_telno2' =>$contact_borrower_telno2,
       'contact_borrower_telephoneNo2Type' =>$contact_borrower_telephoneNo2Type,
       'contact_borrower_ext2' =>$contact_borrower_ext2,
       'contact_borrower_telephone2guardian' =>$contact_borrower_telephone2guardian,
       'contact_email' =>$contact_email,
    ]);
  }  else if($request->stid === 3) 
  {
     $branch_update = DB::table('financial_service_seller_info')->where('id', '=', $ccid)
          ->update([ 
            'user_id' => $cid,
            'seller_nametype' =>$contact_borrower_nametype,
            'seller_first_name' =>$contact_borrower_first_name,
            'seller_middle_name' =>$contact_borrower_middle_name,
            'seller_last_name' =>$contact_borrower_last_name,
            'seller_address' =>$co_contact_borrower_address,
            // 'co_contact_borrower_address1' =>$co_contact_borrower_address1,
            'seller_city' =>$co_borrower_city,
            'seller_stateId' =>$co_borrower_state,
            'seller_zip' =>$co_borrower_zip,
            'seller_telephone_no' =>$contact_borrower_telno1,
            'seller_telephoneNo1Type' =>$contact_borrower_telephoneNo1Type,
            'seller_ext1' =>$contact_borrower_ext1,
            'seller_telephone2' =>$contact_borrower_telno2,
            'seller_telephoneNo2Type' =>$contact_borrower_telephoneNo2Type,
            'seller_ext2' =>$contact_borrower_ext2,
            'seller_telephone1guardian' =>$contact_borrower_telephone2guardian,
            'seller_email' =>$contact_email,
          ]);
  } else if($request->stid === 4)  {
       $branch_update = DB::table('financial_service_purchase_info')->where('id', '=', $ccid)
          ->update([ 
            'user_id' => $cid,
            'purchaser_agent_nametype' =>$contact_borrower_nametype,
            'purchaser_agent_first_name' =>$contact_borrower_first_name,
            'purchaser_agent_middle_name' =>$contact_borrower_middle_name,
            'purchaser_agent_last_name' =>$contact_borrower_last_name,
            'purchaser_agent_address' =>$co_contact_borrower_address,
            'purchaser_agent_address1' =>$co_contact_borrower_address1,
            'purchaser_agent_city' =>$co_borrower_city,
            'purchaser_agent_stateId' =>$co_borrower_state,
            'agent_zip' =>$co_borrower_zip,
            'purchaser_agent_telephone_no' =>$contact_borrower_telno1,
            'purchaser_agent_telephoneNo1Type' =>$contact_borrower_telephoneNo1Type,
            'purchaser_agent_ext1' =>$contact_borrower_ext1,
            'purchaser_agent_telephone2' =>$contact_borrower_telno2,
            'purchaser_agent_telephoneNo2Type' =>$contact_borrower_telephoneNo2Type,
            'purchaser_agent_ext2' =>$contact_borrower_ext2,
            'purchaser_agent_telephone2guardian' =>$contact_borrower_telephone2guardian,
            'agent_email' =>$contact_email,
          ]);
  }else if($request->stid === 5) 
  {
     $branch_update = DB::table('financial_service_seller_info')->where('id', '=', $ccid)
          ->update([ 
            'user_id' => $cid,
            'seller_agent_nametype' =>$contact_borrower_nametype,
            'seller_agent_first_name' =>$contact_borrower_first_name,
            'seller_agent_middle_name' =>$contact_borrower_middle_name,
            'seller_agent_last_name' =>$contact_borrower_last_name,
            'seller_agent_address' =>$co_contact_borrower_address,
            // 'co_contact_borrower_address1' =>$co_contact_borrower_address1,
            'seller_agent_city' =>$co_borrower_city,
            'seller_agent_stateId' =>$co_borrower_state,
            'seller_agent_zip' =>$co_borrower_zip,
            'seller_agent_telephone_no' =>$contact_borrower_telno1,
            'seller_agent_telephoneNo1Type' =>$contact_borrower_telephoneNo1Type,
            'seller_agent_sbusinessext' =>$contact_borrower_ext1,
            'seller_agent_telephone2' =>$contact_borrower_telno2,
            'seller_agent_telephoneNo2Type' =>$contact_borrower_telephoneNo2Type,
            'seller_agent_ext2' =>$contact_borrower_ext2,
            'seller_agent_telephone1guardian' =>$contact_borrower_telephone2guardian,
            'seller_agent_email' =>$contact_email,
          ]);
  }else 
  {
     $branch_update = DB::table('financial_service_seller_info')->where('id', '=', $ccid)
          ->update([ 
            'user_id' => $cid,
            'seller_attending_nametype' =>$contact_borrower_nametype,
            'seller_attending_first_name' =>$contact_borrower_first_name,
            'seller_attending_middle_name' =>$contact_borrower_middle_name,
            'seller_attending_last_name' =>$contact_borrower_last_name,
            'seller_attending_address' =>$co_contact_borrower_address,
            // 'co_contact_borrower_address1' =>$co_contact_borrower_address1,
            'seller_attending_city' =>$co_borrower_city,
            'seller_attending_stateId' =>$co_borrower_state,
            'seller_attending_zip' =>$co_borrower_zip,
            'seller_attending_telephone_no' =>$contact_borrower_telno1,
            'seller_attending_telephoneNo1Type' =>$contact_borrower_telephoneNo1Type,
            'seller_attending_sbusinessext' =>$contact_borrower_ext1,
            'seller_attending_telephone2' =>$contact_borrower_telno2,
            'seller_attending_telephoneNo2Type' =>$contact_borrower_telephoneNo2Type,
            'seller_attending_ext2' =>$contact_borrower_ext2,
            'seller_attending_telephone1guardian' =>$contact_borrower_telephone2guardian,
            'seller_attending_email' =>$contact_email,
          ]);

          
 
  }
  if($request->clientContact == "clientContact"){
 return redirect('/Ganesh-Admin/residentialcustomer/'. $cid.'/clientsetup?action=tab2primary')->with('success', 'Your Record Added Successfully');
 } else {
  return redirect('/Ganesh-Admin/residentialcustomer/'. $cid.'/edit?action=tab2primary')->with('success', 'Your Record Added Successfully');
 }
}
}
           

/* Update Purchase Info Start*/
public function update_purchaseinfo(Request $request)
{

$est_percentage=str_replace("%","",$request->est_percentage);

$id=$request->id;

  $branch_update = DB::table('financial_service_purchase_info')->where('client_type','=','RES')->where('user_id', '=', $id)
  ->update([ 
      'purchase_type'   =>   $request->purchase_type,
              'purchase_estimate_date'   =>   date('Y-m-d',strtotime($request->purchase_estimate_date)),
              'purchase_price'=>$request->purchase_price,
              'est_down_price'   => $request->est_down_price,
              'est_percentage'   => $est_percentage.'%',
              'earnets_money_given'   => $request->earnets_money_given,
              'loan_amount'   => $request->loan_amount,
              'loan_per'   => $request->loan_per,
              'without_closing_cost' =>$request->without_closing_cost,

              /* Purchaser Agent Info*/
             'purchaser_agent_nametype'   => $request->purchaser_agent_nametype,
             'purchaser_agent_first_name'   => $request->purchaser_agent_first_name,
             'purchaser_agent_middle_name'   => $request->purchaser_agent_middle_name,
             'purchaser_agent_last_name'   => $request->purchaser_agent_last_name,
             'agent_company_name'   => $request->agent_company_name,
             'agent_email'   => $request->agent_email,
             'purchaser_agent_address'   => $request->purchaser_agent_address,
             'purchaser_agent_address1'   => $request->purchaser_agent_address1,
             'purchaser_agent_countryId'   => $request->purchaser_agent_countryId,
             'purchaser_agent_city'   => $request->purchaser_agent_city,
             'purchaser_agent_stateId'   => $request->purchaser_agent_stateId,
             'agent_zip'   => $request->agent_zip,
             'purchaser_agent_telephone_no'   => $request->purchaser_agent_telephone_no,
             
             'purchaser_agent_telephoneNo1Type'   => $request->purchaser_agent_telephoneNo1Type,
             'purchaser_agent_ext1'   => $request->purchaser_agent_ext1,
             'purchaser_agent_telephone1guardian'   => $request->purchaser_agent_telephone1guardian,
             'purchaser_agent_telephone2'   => $request->purchaser_agent_telephone2,
             'purchaser_agent_telephoneNo2Type'   => $request->purchaser_agent_telephoneNo2Type,
             'purchaser_agent_ext2'   => $request->purchaser_agent_ext2,
             'purchaser_agent_telephone2guardian'   => $request->purchaser_agent_telephone2guardian,
          
]);


  return redirect()->back()->with('success', 'Purchase Information Updated Successfully');

}

function update_sellerinfo(Request $request){


    $id=$request->id;

  $branch_update = DB::table('residential_clients')->where('id', '=', $id)
  ->update([ 
        /* Seller Info*/
        'seller_nametype'   => $request->seller_nametype,
        'seller_first_name'   => $request->seller_first_name,
        'seller_middle_name'   => $request->seller_middle_name,
        'seller_last_name'   => $request->seller_last_name,
        'seller_email'   => $request->seller_email,
        'seller_address'   => $request->seller_address,
        'seller_city'   => $request->seller_city,
        'seller_stateId'   => $request->seller_stateId,
        'seller_zip'   => $request->seller_zip,
        'seller_telephone_no'   => $request->seller_telephone_no,
        'seller_telephoneNo1Type'   => $request->seller_telephoneNo1Type,
        'seller_ext1'   => $request->seller_ext1,
        'seller_telephone1guardian'   => $request->seller_telephone1guardian,
        'seller_telephone2'   => $request->seller_telephone2,
        'seller_telephoneNo2Type'   => $request->seller_telephoneNo2Type,
        'seller_ext2'   => $request->seller_ext2,
        'seller_telephone2guardian'   => $request->seller_telephone2guardian,
        /* Seller Agent Info*/

        'seller_agent_nametype'   => $request->seller_agent_nametype,
        'seller_agent_first_name'   => $request->seller_agent_first_name,
        'seller_agent_middle_name'   => $request->seller_agent_middle_name,
        'seller_agent_last_name'   => $request->seller_agent_last_name,
        'seller_agent_email'   => $request->seller_agent_email,
        'seller_agent_address'   => $request->seller_agent_address,
        'seller_agent_city'   => $request->seller_agent_city,
        'seller_agent_zip'   => $request->seller_agent_zip,
        'seller_agent_telephone_no'   => $request->seller_agent_telephone_no,
        'seller_agent_telephoneNo1Type'   => $request->seller_agent_telephoneNo1Type,
        'seller_agent_sbusinessext'   => $request->seller_agent_sbusinessext,
        'seller_agent_telephone1guardian'   => $request->seller_agent_telephone1guardian,
        'seller_agent_telephone2'   => $request->seller_agent_telephone2,
        'seller_agent_telephoneNo2Type'   => $request->seller_agent_telephoneNo2Type,
        'seller_agent_telephone2guardian'   => $request->seller_agent_telephone2guardian,

        /* Seller attending Info*/
        'seller_attending_nametype'   => $request->seller_attending_nametype,
        'seller_attending_first_name'   => $request->seller_attending_first_name,
        'seller_attending_middle_name'   => $request->seller_attending_middle_name,
        'seller_attending_last_name'   => $request->seller_attending_last_name,
        'seller_attending_email'   => $request->seller_attending_email,
        'seller_attending_address'   => $request->seller_attending_address,
        'seller_attending_city'   => $request->seller_attending_city,
        'seller_agent_stateId'   => $request->seller_agent_stateId,
        'seller_attending_stateId'   => $request->seller_attending_stateId,
        'seller_attending_zip'   => $request->seller_attending_zip,
        'seller_attending_telephone_no'   => $request->seller_attending_telephone_no,
        'seller_attending_telephoneNo1Type'   => $request->seller_attending_telephoneNo1Type,
        'seller_attending_sbusinessext'   => $request->seller_attending_sbusinessext,
        'seller_attending_telephone1guardian'   => $request->seller_attending_telephone1guardian,
        'seller_attending_telephone2'   => $request->seller_attending_telephone2,
        'seller_attending_telephoneNo2Type'   => $request->seller_attending_telephoneNo2Type,
        'seller_attending_ext2'   => $request->seller_attending_ext2,
        'seller_attending_telephone2guardian'   => $request->seller_attending_telephone2guardian,
          
]);


  return redirect()->back()->with('success', 'Purchase Information Updated Successfully');

}
/* Update Purchase Info End*/

        public function destroy($id)
        {
               DB::table('financial_service_clients')->where('id', '=', $id)->delete();
            return redirect(route('residentialcustomer.index'))->with('error', 'Your Record Deleted Successfully');
        }
   
      
     
       
       
      
  public function show($id)
    {
    }


    public function checkduplicate_borrower_email(Request $request)
    {  
      $borrower_email =Input::get('borrower_email');
      $id =Input::get('id');
      if(isset($id)){
         $count=DB::table('residential_clients')->where('borrower_email', '=', $borrower_email)->where('id','!=',$id)->count();
      }else{
         $count=DB::table('residential_clients')->where('borrower_email', '=', $borrower_email)->count();
      }
     
   
        echo $count;
        
    } 

    public function contactdestroy($id,$cid)
    {
        $users = DB::table('residential_clients_contact_userinfos')->where('id', '=', $id)->delete();
        return redirect()->back()->with('success', 'Record Deleted Successfully');
    }

    function update_refinance_info(Request $request){


      $id=$request->id;

      $branch_update = DB::table('residential_clients')->where('user_id', '=', $id)
      ->update([ 
        /* Seller Info*/
        /*Refinance Info*/
        'current_lender_bank'   => $request->current_lender_bank,
        'current_lender_bank_type'   => $request->current_lender_bank_type,
        'lender_bank_name'   => $request->lender_bank_name,
        'res_telephone'   => $request->res_telephone,
        'home_owner_ins'   => $request->home_owner_ins,
        'home_owner_telephone'   => $request->home_owner_telephone,
        'ho_ins_agent_name'   => $request->ho_ins_agent_name,
        'ho_ins_telephone'   => $request->ho_ins_telephone,
        'ho_tax_city1'   => $request->ho_tax_city1,
        'ho_tax_city_name1'   => $request->ho_tax_city_name1,
        'ho_tax_city_name2'   => $request->ho_tax_city_name2,
        'ho_property_tax_city1'   =>  str_replace('$', '' , $request->ho_property_tax_city1),
        'ho_property_tax_county1'   =>  str_replace('$', '' , $request->ho_property_tax_county1),
        'annual_amount1'   =>   str_replace('$', '' , $request->annual_amount1),
        'ho_tax_city2'   =>  str_replace('$', '' , $request->ho_tax_city2),
        'ho_property_tax_city2'   =>  str_replace('$', '' , $request->ho_property_tax_city2),
        'ho_property_tax_county2' => str_replace('$', '' , $request->ho_property_tax_county2),
        'annual_amount2'   =>  str_replace('$', '' , $request->annual_amount2),
        'ho_tax_city3'   =>  str_replace('$', '' , $request->ho_tax_city3),
        'ho_tax_city_name3'   =>  str_replace('$', '' , $request->ho_tax_city_name3),
        'ho_property_tax_city3'   =>   str_replace('$', '' ,$request->ho_property_tax_city3),
        'ho_property_tax_county3'   =>   str_replace('$', '' , $request->ho_property_tax_county3),
        'annual_amount3'   => str_replace('$', '' , $request->annual_amount3),
        'originalAmt'   =>  str_replace('$', '' ,$request->originalAmt) ,
        'current_loan_balance'   =>  str_replace('$', '' ,$request->current_loan_balance),
        'current_interest_rate'   =>  str_replace('%','',$request->current_interest_rate),
        'terms'   => $request->terms,
        'property_tax_county'   => str_replace('$','',$request->property_tax_county),
        'property_tax_local'   =>  str_replace('$','',$request->property_tax_local),
        'payment_pi'   => str_replace('$', '' ,$request->payment_pi),
        'property_tax'   =>  str_replace('$', '' ,$request->property_tax ),
        'ho_insuance'   =>   str_replace('$', '' ,$request->ho_insuance ),
        'total_amt'   =>   str_replace('$', '' ,$request->total_amt),

      ]);

      return redirect('Ganesh-Admin/residentialcustomer')->with('success', 'residential Mortgage Service Client added successfully');
    }

    function update_client_requirement(Request $request){

      $id=$request->id;

      $branch_update = DB::table('residential_clients')->where('user_id', '=', $id)
      ->update([ 
        /* Seller Info*/
        /*Refinance Info*/
        'cr_purpose_of_loan'   => $request->cr_purpose_of_loan,
        'cr_est_close_date'   =>  date('Y-m-d',strtotime($request->cr_est_close_date)),
        'cr_requirement'   => $request->cr_requirement,
        'cr_terms'   => $request->cr_terms,
        'cr_property_tax_city'   =>  str_replace('$','',$request->cr_property_tax_city ),
        'cr_property_tax_county'   => str_replace('$','',$request->cr_property_tax_county ),
        'cr_property_tax_local'   =>  str_replace('$','',$request->cr_property_tax_local ),
        'cr_closing_cost'   =>  str_replace('$', '' ,$request->cr_closing_cost),
        'cr_loan_balance'   =>  str_replace('$', '' ,$request->cr_loan_balance), 
        'cr_loan_amt'   =>  str_replace('$', '' ,$request->cr_loan_amt),
        'cr_current_interest_rate'   =>  str_replace('%', '' ,$request->cr_current_interest_rate),
        'cr_payment_pi'   =>  str_replace('$', '' ,$request->cr_payment_pi),
        'cr_ho_insuance'   =>  str_replace('$', '' ,$request->cr_ho_insuance),
        'cr_total_amount'   =>   str_replace('$', '' ,$request->cr_total_amount),

      ]);

      return redirect('fac-Bhavesh-0554/residentialcustomer')->with('success', 'residential Mortgage Service Client added successfully');
    }



    /* Manage Co- Borrower Functionality Start*/

    function co_borrowerlist($id)
    {
      $client_co_borrowers=  DB::table('client_co_borrowers')->where('client_id','=',$id)->get();
      $logo = Logo::where('id', '=', 1)->first(); 
      $client_id=$id;
      return view('fac-Bhavesh-0554.residentialcustomer.co_borrower_list', compact(['client_co_borrowers','logo','client_id']));
    }


    public function create_co_borrower($id)
    { 

      $clientlist = DB::table('commonregisters')->select('firstname', 'middlename', 'commonregisters.lastname','commonregisters.company_name', 'commonregisters.user_type','commonregisters.id as cid','filename')->where('commonregisters.filename', '!=', "")->orderBy('filename', 'asc')->get();

      $client_id=$id;
      return view('fac-Bhavesh-0554/residentialcustomer/co_borrower_create', compact(['clientlist','client_id']));
    }

      public function get_clientetails(Request $request)
      {
      
        $data = DB::table('commonregisters')->select('*')->where('id', $request->clientid)->first();
        return response()->json($data);  
      }
       public function get_sellerdetails(Request $request)
       {

           $data = DB::table('bank_lender_contact_userinfos')
                ->select('admin_lender.*','bank_lender_contact_userinfos.*')
                ->leftJoin('admin_lender', 'bank_lender_contact_userinfos.b_v_o_id', '=', 'admin_lender.id')
                ->where('admin_lender.id', $request->clientid)
                ->first();
         
          return response()->json($data);  
       }
       public function getsellerinfo(Request $request)
       {

            $admin_lender = DB::table('admin_lender')->where('lendor_type','=',14)->whereNotNull('name')->orderBy('id', 'DESC')->get();
            $data='';
            $data.="<option value=''>---Select ---</option>";
            foreach($admin_lender as $row)
            {
              $data.="<option value=".$row->id.">".$row->name."</option>";
            }
         
          $flashArr = array('status' => 'success', 'result' =>$data);
          return $flashArr;
          exit();
       }
       public function getselleragentinfo(Request $request)
       {

            $admin_lender = DB::table('admin_lender')->where('lendor_type','=',19)->whereNotNull('name')->orderBy('id', 'DESC')->get();
            $data='';
            $data.="<option value=''>---Select ---</option>";
            foreach($admin_lender as $row)
            {
              $data.="<option value=".$row->id.">".$row->name."</option>";
            }
         
          $flashArr = array('status' => 'success', 'result' =>$data);
          return $flashArr;
          exit();
       }
       public function getclosingattorneyinfo(Request $request)
       {

            $admin_lender = DB::table('admin_lender')->where('lendor_type','=',20)->whereNotNull('name')->orderBy('id', 'DESC')->get();
            $data='';
            $data.="<option value=''>---Select ---</option>";
            foreach($admin_lender as $row)
            {
              $data.="<option value=".$row->id.">".$row->name."</option>";
            }
         
          $flashArr = array('status' => 'success', 'result' =>$data);
          return $flashArr;
          exit();
       }
       public function getpurchaseagentinfo(Request $request)
       {

            $admin_lender = DB::table('admin_lender')->where('lendor_type','=',19)->whereNotNull('name')->orderBy('id', 'DESC')->get();
            $data='';
            $data.="<option value=''>---Select ---</option>";
            foreach($admin_lender as $row)
            {
              $data.="<option value=".$row->id.">".$row->name."</option>";
            }
         
          $flashArr = array('status' => 'success', 'result' =>$data);
          return $flashArr;
          exit();
       }
      public function create_co_borrower_store(Request $request)
      {

       $client_id = $request->client_id;
       $co_borrower_fsc_client = $request->co_borrower_fsc_client;
       $co_borrower_fsc_client_id = $request->co_borrower_fsc_client_id;
       $co_borrower_nametype= $request->co_borrower_nametype;
       $co_borrower_first_name  = $request->co_borrower_first_name;
       $co_borrower_middle_name = $request->co_borrower_middle_name;
       $co_borrower_last_name= $request->co_borrower_last_name;
       $co_borrower_address = isset($request->second_co_borrower_address) ? $request->second_co_borrower_address : "";
       $co_borrower_address1 = isset($request->second_co_borrower_address1) ? $request->second_co_borrower_address1 : "";
       $co_borrower_city  =  $request->co_borrower_city;
       $co_borrower_state  =  $request->co_borrower_state;
       $co_borrower_zip  =  $request->co_borrower_zip;
       $co_borrower_telno1= $request->co_borrower_telno1;
       $co_borrower_telephoneNo1Type = $request->co_borrower_telephoneNo1Type;
       $co_borrower_ext1 = $request->co_borrower_ext1;
       $co_borrower_telephone1guardian= isset($request->co_borrower_telephone1guardian) ? $request->co_borrower_telephone1guardian : "" ;
       $co_borrower_telno2 = $request->co_borrower_telno2;
       $co_borrower_telephoneNo2Type = $request->co_borrower_telephoneNo2Type;
       $co_borrower_ext2 =  $request->co_borrower_ext2;
       $co_borrower_telephone2guardian=isset($request->co_borrower_telephone2guardian) ? $request->co_borrower_telephone2guardian : "" ;
       $co_borrower_email= $request->co_borrower_email;

       DB::table('client_co_borrowers')->insert(
         array(
          'client_type'=>'residential_customer',
          'client_id'=>$client_id,
          'co_borrower_fsc_client'   =>   $co_borrower_fsc_client,
          'co_borrower_fsc_client_id'   =>   $co_borrower_fsc_client_id,
          'co_borrower_nametype'   =>   $co_borrower_nametype,
          'co_borrower_first_name'   =>   $co_borrower_first_name,
          'co_borrower_middle_name'   =>   $co_borrower_middle_name,
          'co_borrower_last_name'   =>   $co_borrower_last_name,
          'co_borrower_address' => $co_borrower_address,
          'co_borrower_address1' =>$co_borrower_address1,
          'co_borrower_city'   =>   $co_borrower_city,
          'co_borrower_state'   =>   $co_borrower_state,
          'co_borrower_zip'   =>   $co_borrower_zip,
          'co_borrower_telno1'   =>   $co_borrower_telno1,
          'co_borrower_telephoneNo1Type'   =>   $co_borrower_telephoneNo1Type,
          'co_borrower_ext1'   =>   $co_borrower_ext1,
          'co_borrower_telephone1guardian'   => $co_borrower_telephone1guardian ,
          'co_borrower_telno2'   =>   $co_borrower_telno2,
          'co_borrower_telephoneNo2Type'   =>   $co_borrower_telephoneNo2Type,
          'co_borrower_ext2'   =>   $co_borrower_ext2,
          'co_borrower_telephone2guardian'   =>  $co_borrower_telephone2guardian ,
          'co_borrower_email'   =>   $co_borrower_email,

        ));
       return redirect('/residentialcustomer/co_borrowerlist/'.$client_id)->with('success', 'residential Mortgage Service Co -Borrwor  added successfully');
     }

     function edit_co_borrower($id)
     {

      $clientlist = DB::table('commonregisters')->select('firstname', 'middlename', 'commonregisters.lastname', 'commonregisters.id as cid','filename')->where('commonregisters.filename', '!=', "")->orderBy('filename', 'asc')->get();
      $client_co_borrowers = DB::table('client_co_borrowers')->select('*')->where('id', $id)->first();
   
      return view('fac-Bhavesh-0554/residentialcustomer/co_borrower_edit', compact(['clientlist','client_co_borrowers']));

    }

    public function create_co_borrower_update(Request $request)
    {

     $client_id = $request->client_id;
     $id = $request->id;
     $co_borrower_fsc_client = $request->co_borrower_fsc_client;
     $co_borrower_fsc_client_id = $request->co_borrower_fsc_client_id;
     $co_borrower_nametype= $request->co_borrower_nametype;
     $co_borrower_first_name  = $request->co_borrower_first_name;
     $co_borrower_middle_name = $request->co_borrower_middle_name;
     $co_borrower_last_name= $request->co_borrower_last_name;
     $co_borrower_address = isset($request->second_co_borrower_address) ? $request->second_co_borrower_address : "";
     $co_borrower_address1 = isset($request->second_co_borrower_address1) ? $request->second_co_borrower_address1 : "";
     $co_borrower_city  =  $request->co_borrower_city;
     $co_borrower_state  =  $request->co_borrower_state;
     $co_borrower_zip  =  $request->co_borrower_zip;
     $co_borrower_telno1= $request->co_borrower_telno1;
     $co_borrower_telephoneNo1Type = $request->co_borrower_telephoneNo1Type;
     $co_borrower_ext1 = $request->co_borrower_ext1;
     $co_borrower_telephone1guardian= isset($request->co_borrower_telephone1guardian) ? $request->co_borrower_telephone1guardian : "" ;
     $co_borrower_telno2 = $request->co_borrower_telno2;
     $co_borrower_telephoneNo2Type = $request->co_borrower_telephoneNo2Type;
     $co_borrower_ext2 =  $request->co_borrower_ext2;
     $co_borrower_telephone2guardian=isset($request->co_borrower_telephone2guardian) ? $request->co_borrower_telephone2guardian : "" ;
     $co_borrower_email= $request->co_borrower_email;

     $branch_update = DB::table('client_co_borrowers')->where('id', '=', $id)
     ->update([ 

      'client_id'=>$client_id,
      'co_borrower_fsc_client'   =>   $co_borrower_fsc_client,
      'co_borrower_fsc_client_id'   =>   $co_borrower_fsc_client_id,
      'co_borrower_nametype'   =>   $co_borrower_nametype,
      'co_borrower_first_name'   =>   $co_borrower_first_name,
      'co_borrower_middle_name'   =>   $co_borrower_middle_name,
      'co_borrower_last_name'   =>   $co_borrower_last_name,
      'co_borrower_address' => $co_borrower_address,
      'co_borrower_address1' =>$co_borrower_address1,
      'co_borrower_city'   =>   $co_borrower_city,
      'co_borrower_state'   =>   $co_borrower_state,
      'co_borrower_zip'   =>   $co_borrower_zip,
      'co_borrower_telno1'   =>   $co_borrower_telno1,
      'co_borrower_telephoneNo1Type'   =>   $co_borrower_telephoneNo1Type,
      'co_borrower_ext1'   =>   $co_borrower_ext1,
      'co_borrower_telephone1guardian'   => $co_borrower_telephone1guardian ,
      'co_borrower_telno2'   =>   $co_borrower_telno2,
      'co_borrower_telephoneNo2Type'   =>   $co_borrower_telephoneNo2Type,
      'co_borrower_ext2'   =>   $co_borrower_ext2,
      'co_borrower_telephone2guardian'   =>  $co_borrower_telephone2guardian ,
      'co_borrower_email'   =>   $co_borrower_email,

    ]);

     return redirect('/residentialcustomer/co_borrowerlist/'.$client_id)->with('success', 'residential Mortgage Service Co -Borrwor  added successfully');
   }
   public function getadmin_note(Request $request)
    {
        $validated = $request->validate([
                'id'   => 'required|integer',
     
            ]);

            $id = $validated['id'];
      
        $data = DB::table('notes')->select('*')->where('id','=',$id)->first(); 

    return response()->json($data);
    }
    public function admin_note_delete($id,$cid)
  { 
      
  
      // DB::table('notes')->where('id', '=', $id)->delete();
      DB::table('notes')->where('id', '=', $id)->delete();
    
        return redirect('/fac-Bhavesh-0554/residentialcustomer/'. $cid.'/edit?action=tab7primary')->with('success', 'Your Record Deleted Successfully');
  }
  public function add_update_adminnotes(Request $request)
{

$ccountry = "America/New_York";
date_default_timezone_set($ccountry);



$subject=isset($request->subject) ? $request->subject:"";
$notes=isset($request->notes) ? $request->notes:"";
$client_id=isset($request->client_id) ? $request->client_id:"";
$notetype='RES';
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

        return redirect('/fac-Bhavesh-0554/residentialcustomer/'. $client_id.'/edit?action=tab7primary')->with('success', 'Record Added Successfully');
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

        return redirect('/fac-Bhavesh-0554/residentialcustomer/'. $client_id.'/edit?action=tab7primary')->with('success', 'Record Updated Successfully');
    }
}
public function storeAgreementType(Request $request)
{
    // Validate the request
    $request->validate([
        'type' => 'required|string|max:255',
    ]);

    // Use a DB query to insert the new AgreementType
    DB::table('Agreement_type')->insert([
        'Agreement_type' => $request->input('type'),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Return a response
    return response()->json(['success' => 'Agreement type saved successfully!']);
}
public function deleteAgreementType(Request $request)
{
    $update_typeId = $request->input('update_typeId');

    // Delete the record from the database
    $deleted = DB::table('Agreement_type')->where('id', $update_typeId)->delete();

    if ($deleted) {
        return response()->json(['status' => 'success']);
    } else {
        return response()->json(['status' => 'error']);
    }
}
public function updateagreementtype(Request $request)
{
    $update_typeid = $request->input('update_typeid');
    $update_type = $request->input('update_type');

    // Update the record in the database
    $affected = DB::table('Agreement_type')
                  ->where('id', $update_typeid)
                  ->update(['Agreement_type' => $update_type]);

    if ($affected) {
        return response()->json(['status' => 'success']);
    } else {
        return response()->json(['status' => 'error']);
    }
}
public function resclientname_add_form(Request $request) {
  // echo "<123>";die;
      $user = DB::table('residential_clients')->where('resclientId3', $request->resclientId3)->count();
      // echo $user
   if($user > 0) {
          echo 1;
      } 
      else {
          echo 0;
      }
          }

    /* Manage Co- Borrower Functionality End*/
    public function addbusinesstype(Request $request)
    { 
        // Insert the record into the database
        $businessType = $request->input('businessType');
        $type = "Other";
         DB::table('typeofbusiness')->insert([
        'businessType' => $businessType,
        'type' => $type // Include the 'type' value
         ]);

        // Respond with a JSON indicating success
        return Response::json(['status' => 'success']);
    }
    public function updatebusinesstype(Request $request)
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
    public function deletebusinesstype(Request $request)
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
    public function updatenote(Request $request)
    {
        $service_note_details_idaccount = $request->input('service_note_details_idaccount');
        $service_note_detailsaccount = $request->input('service_note_detailsaccount');
        $client_id = $request->input('client_id');
    
        // Update the record in the database
        $affected = DB::table('financialservice_license')
                    ->where('licid', $service_note_details_idaccount)
                    ->where('user_id', $client_id)
                    ->update(['service_note_details' => $service_note_detailsaccount,
                ]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    } 
    public function getnote(Request $request)
    {
        $service_note_details_idaccount = $request->input('service_note_details_idaccount');
        $service_note_detailsaccount = $request->input('service_note_detailsaccount');
        $client_id = $request->input('client_id');
        $affected = DB::table('financialservice_license')
                    ->where('licid', $service_note_details_idaccount)
                    ->where('user_id', $client_id)
                    ->get();

        return response()->json(['data' => $affected]);
    }
    public function deleterecord(Request $request)
    {
        $methodPayId = $request->input('method_pay_id');

        // Delete the record from the database
        $deleted = DB::table('financialservice_license')->where('licid', $methodPayId)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    }
    