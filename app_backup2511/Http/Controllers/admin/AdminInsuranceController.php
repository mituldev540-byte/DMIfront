<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\insurance_admin;

use App\Models\insurance_bond;

use App\Models\product_bond;

use App\Models\insurance_helth;

use App\Models\Product;

use App\Models\position;

use App\Models\agreement; 

use App\Models\Insurance_company_status_history; 

use App\Models\Productcategory;

use App\Models\department; 

use App\Models\insurance_product;

use App\Models\insurance_state_product;

use App\Models\Country;

use Illuminate\Support\Facades\Storage;

use App\Models\employee_admin;

use Illuminate\Support\Facades\Response;

use Illuminate\Support\Facades\DB;



class AdminInsuranceController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index()

    {

        /* $insurance = insurance_admin::All()->orderBy('created_at', 'desc'); */

        $insurance = insurance_admin::orderBy('id', 'desc')->get();

        $insurancelife = insurance_admin::whereRaw('FIND_IN_SET(?, type_of_insurance_company)', ['Life-Health'])->get();

        $insuranceProperty = insurance_admin::whereRaw('FIND_IN_SET(?, type_of_insurance_company)', ['Property-Casualty'])->get();

        $insuranceAnnuity = insurance_admin::whereRaw('FIND_IN_SET(?, type_of_insurance_company)', ['Annuity'])->get();

        $insuranceBond = insurance_admin::whereRaw('FIND_IN_SET(?, type_of_insurance_company)', ['Bond'])->get();

        $insuranceWholesaler = insurance_admin::whereRaw('FIND_IN_SET(?, type)', ['Insurance Company Wholesaler'])->get();

        $insuranceBroker = insurance_admin::whereRaw('FIND_IN_SET(?, type)', ['Insurance Company Broker'])->get();



        return view('/Mohan-BA-Admin/insurance/insurance',compact('insurance','insurancelife','insuranceProperty','insuranceAnnuity','insuranceBond','insuranceWholesaler','insuranceBroker'));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        return view('/Mohan-BA-Admin/insurance/create');

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */



     public function addInsagreement(Request $request)

     { 

        

            $agreementdata=$request->all();

    

            if ($request->hasFile('type_of_agreement')) {



                $img_ext = $request->file('type_of_agreement')->getClientOriginalExtension();

                $filename = 'type_of_agreement-' . time() . '.' . $img_ext;



                s3_upload(

                    $request->file('type_of_agreement'),

                    'internal/type_of_agreement',

                    's3',

                    $filename

                );



                $agreement = $filename;



                $agreement = agreement::create([

                    'date' => $agreementdata['date'],

                    'ins_id' => $agreementdata['ins_id_agree'],

                    'type_of_agreement' => $agreement,

                    'typeofagreement' => $agreementdata['typeofagreement'],

                ]);



            } else {



                $agreement = agreement::create([

                    'date' => $agreementdata['date'],

                    'ins_id' => $agreementdata['ins_id_agree'],

                    'typeofagreement' => $agreementdata['typeofagreement'],

                ]);



            }

             

            

            

             return redirect('Ganesh-Admin/insurance/'.$agreementdata['ins_id_agree'].'/edit?tab=5&active=Agreement')->with('success','Agreement Info Added Successfully'); 

       

     }

    public function store(Request $request)

    {

     /* print_r($request->all());

     exit(); */

     if ($request->has('thru') && $request->thru === 'thru') {

        $direct = 0; 

        $thru = 1;   

        $wholesaler = $request->wholesaler; 

    } else {

        $direct = 1; 

        $thru = 0;   

        $wholesaler = null;

    }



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



        if (isset($data['type_of_insurance_company'])) {

            $selectedValues = $data['type_of_insurance_company'];

            $selectedValuesString = implode(',', $selectedValues);

        } else {

            $selectedValuesString = '';

        }

        //echo"<pre>";print_r($_POST);die;

        if(isset($request->product_type)){

        $request->product_type = implode(',', $request->product_type) ?? null;

        }

        // print_r($info);exit;



        if($request->itype == 'Accepted')

        {

        

        if($request->type=='Insurance Company')

        {



            //print_r($request->all());

            //exit();

            if (isset($request->type_of_insurance_company) && is_array($request->type_of_insurance_company) && count($request->type_of_insurance_company) > 0) {

                $subcategoryshortname = $request->type_of_insurance_company[0];

            } else {

                $subcategoryshortname = '';

            }

            //$subcategoryshortname=$request->type_of_insurance_company[0];

            if($subcategoryshortname=='Property-Casualty')

            {

                $subcatename='PC';

            }

            elseif ($subcategoryshortname=='Life-Health')

            {

                $subcatename='LH';

            }

            elseif($subcategoryshortname=='Annuity')

            {

                $subcatename='An';

            }

            elseif($subcategoryshortname=='Bond')

            {

                $subcatename='Bo';

            }

            if($request->typecommercial == 'commercial' && $request->typepersonal == 'personal')

            {

                $info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->where('typepersonal',$request->typepersonal)->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

              

                if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                    $infoval=$infoval1[3];

                }

                else

                {

                    $infoval=0;

                }

               

                $insid = "IC-".$subcatename."-CP-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

               

            }

            elseif ($request->typecommercial == 'commercial')

             {

                $info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->WhereNull('typepersonal')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

                /* if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                    $infoval=$infoval1[3];

                }

                else

                {

                    $infoval=0;

                } */



                if (isset($info->insuranceid)) {

                    $infoval1 = explode('-', $info->insuranceid);

                    // Check if $infoval1 has at least 4 elements

                    $infoval = isset($infoval1[3]) ? (int)$infoval1[3] : 0;

                } else {

                    $infoval = 0;

                }

                



                $insid = "IC-".$subcatename."-C-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

              }elseif ($request->typepersonal == 'personal') {

                $info = insurance_admin::where('type', '=',$request->type)->where('typepersonal',$request->typepersonal)->WhereNull('typecommercial')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

                if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                    $infoval = isset($infoval1[3]) ? (int)$infoval1[3] : 0;

                }

                else

                {

                    $infoval=0;

                }



                $insid = "IC-".$subcatename."-P-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

            }  

            /*if($request->type_of_insurance_company == 'Life-Health')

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

            }*/



           

            

        }

        else if($request->type=='Insurance Company Broker')

        {

            $subcategoryshortname=$request->type_of_insurance_company[0];

            if($subcategoryshortname=='Property-Casualty')

            {

                $subcatename='PC';

            }

            elseif ($subcategoryshortname=='Life-Health')

            {

                $subcatename='LH';

            }

            elseif($subcategoryshortname=='Annuity')

            {

                $subcatename='An';

            }

            elseif($subcategoryshortname=='Bond')

            {

                $subcatename='Bo';

            }

            if($request->typecommercial == 'commercial' && $request->typepersonal == 'personal')

            {

                $info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->where('typepersonal',$request->typepersonal)->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

              

                if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                     $infoval = isset($infoval1[3]) ? (int)$infoval1[3] : 0;

                }

                else

                {

                    $infoval=0;

                }

               

                $insid = "ICB-".$subcatename."-CP-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

               

            }

            elseif ($request->typecommercial == 'commercial')

             {

                $info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->WhereNull('typepersonal')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

                if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                     $infoval = isset($infoval1[3]) ? (int)$infoval1[3] : 0;

                }

                else

                {

                    $infoval=0;

                }



                $insid = "ICB-".$subcatename."-C-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

              }elseif ($request->typepersonal == 'personal') {

                $info = insurance_admin::where('type', '=',$request->type)->where('typepersonal',$request->typepersonal)->WhereNull('typecommercial')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

                if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                     $infoval = isset($infoval1[3]) ? (int)$infoval1[3] : 0;

                }

                else

                {

                    $infoval=0;

                }



                $insid = "ICB-".$subcatename."-P-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

            }

            /*if($request->type_of_insurance_company == 'Health-Life')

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

            }*/

        }

        else

        {

            

            if (isset($request->type_of_insurance_company) && is_array($request->type_of_insurance_company) && !empty($request->type_of_insurance_company)) {

                $subcategoryshortname = $request->type_of_insurance_company[0];

            } else {

                // Handle the case where type_of_insurance_company is null, not an array, or empty

                $subcategoryshortname = null; // Or any default value

            }

            //$subcategoryshortname=$request->type_of_insurance_company[0];

            if($subcategoryshortname=='Property-Casualty')

            {

                $subcatename='PC';

            }

            elseif ($subcategoryshortname=='Life-Health')

            {

                $subcatename='LH';

            }

            elseif($subcategoryshortname=='Annuity')

            {

                $subcatename='An';

            }

            elseif($subcategoryshortname=='Bond')

            {

                $subcatename='Bo';

            }

            if($request->typecommercial == 'commercial' && $request->typepersonal == 'personal')

            {

                $info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->where('typepersonal',$request->typepersonal)->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

              

                if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                     $infoval = isset($infoval1[3]) ? (int)$infoval1[3] : 0;

                }

                else

                {

                    $infoval=0;

                }

               

                $insid = "ICW-".$subcatename."-CP-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

               

            }

            elseif ($request->typecommercial == 'commercial')

             {

                $info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->WhereNull('typepersonal')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

                if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                     $infoval = isset($infoval1[3]) ? (int)$infoval1[3] : 0;

                }

                else

                {

                    $infoval=0;

                }

               

                $insid = "ICW-".$subcatename."-C-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

              }elseif ($request->typepersonal == 'personal') {

                $info = insurance_admin::where('type', '=',$request->type)->where('typepersonal',$request->typepersonal)->WhereNull('typecommercial')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

               

                if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                     $infoval = isset($infoval1[3]) ? (int)$infoval1[3] : 0;

                }

                else

                {

                    $infoval=0;

                }



                $insid = "ICW-".$subcatename."-P-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

            }

            /*if($request->type_of_insurance_company == 'Health-Life')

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

            }*/

        }



    }else{

        $insid = '';

   

    }



    $insidnew = $request->filename1 . '-' . $request->filename2 . '-' . $request->filename3 . '-' . $request->filename4 . '-' . $request->filename5;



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

        $insurance->insuranceid = $insidnew;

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

        $insurance->agencycode = $request->agencycode;

       

        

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



         $insurance->direct = $direct;

         $insurance->thru = $thru;

        $insurance->wholesaler= $request->wholesaler;



        $insurance->typecommercial= $request->typecommercial;

        $insurance->typepersonal= $request->typepersonal;



        $bond_state = $request->bond_state;

        $type_of_bond= $request->type_of_bond;

        $obilgee_name= $request->obilgee_name;

        $commission_rate= $request->commission_rate;

        $random= $request->random;





        if(!empty($request->homepagedisplay))

        {

            $insurance->homepagedisplay = $request->homepagedisplay;

        }

       if ($request->hasFile('insuranceCompanylogo')) {



        $file = $request->file('insuranceCompanylogo');

        $filename = $file->getClientOriginalName();



        s3_upload($file, 'internal/insuranceCompanylogo', 's3', $filename);



        $insurance->insuranceCompanylogo = $filename;

    }



        $insurance->product_type= $request->product_type;



        $insurance->save();

        

        $lastInsertId = $insurance->id;

       

        if($request->thru=='thru')

        {

            DB::table('ins_commission_info')->insert([

                'ins_id'                       => $request->wholesaler,

                'commission_insurance_company' => $lastInsertId,

                'statename'                    => $request->statewh,

                'methodofappointment'          => $request->thru,

            ]);       

        }



        $lastInsertIdstoreb = $insurance->id;

        $statestore = DB::table('business_state')->insert(

            [

                'statecode' => $request->statewh,

                'countrycode'=> $request->country,

                'insurancecompanyid' =>$lastInsertIdstoreb,



            ]

        );

      

        if($insurance){

            return redirect('Ganesh-Admin/insurance')->with('success','Successfully add Insurance Company');

        }else{

            return redirect()->route('Mohan-BA-Admin/insurance/create')->with('error', 'Something went wrong, please try again');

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

    public function adddepartment(Request $request)

    {

        // Insert the record into the database

        $name = $request->input('department_name');

        $lastInsertedId = DB::table('department')->insertGetId(['department_name' => $name]);



        // Respond with a JSON indicating success

        return Response::json(['status' => 'success','id'=>$lastInsertedId]);

    }

    public function addposition(Request $request)

    {



        $position_name = $request->input('position_name');

        $lastInsertedId = DB::table('position')->insertGetId(['position_name' => $position_name]);



        // Respond with a JSON indicating success

        return Response::json(['status' => 'success','id'=>$lastInsertedId]);

    }

    public function updatedepartment(Request $request)

    {   



        $update_departmentid = $request->input('update_departmentid');

        $update_department = $request->input('update_department');



        // Update the record in the database

        $affected = DB::table('department')

                    ->where('id', $update_departmentid)

                    ->update(['department_name' => $update_department]);



        if ($affected) {

            return response()->json(['status' => 'success']);

        } else {

            return response()->json(['status' => 'error']);

        }

    }

    public function updateposition(Request $request)

    {   

        

    

        $update_positionid = $request->input('update_positionid');

        $update_position = $request->input('update_position');



        // Update the record in the database

        $affected = DB::table('position')

                    ->where('id', $update_positionid)

                    ->update(['position_name' => $update_position]);



        if ($affected) {

            return response()->json(['status' => 'success']);

        } else {

            return response()->json(['status' => 'error']);

        }

    }



    public function updatecontactDepartment(Request $request)

    {

        //$requestData = $request->all();

       // $requestnew['department_name'] = $request->typesofbonds;

      

    

        //$update = DB::table('department')->where('id', $requestData['editbond'])->update($requestnew);



        //return redirect()->back();

    }

    public function addcommisionrate(Request $request)

    {

        $insuranceid = $request->input('insuranceid');

        $productid   = $request->input('productid');

        $states      = $request->input('comm_states'); 

        $rates       = $request->input('comm_rate');    



        DB::table('commercialrate_product')->where('insuranceid', $insuranceid)->where('productid',$productid)->delete();

        foreach ($states as $index => $state) {

            $rate = isset($rates[$index]) ? $rates[$index] : null;





            DB::table('commercialrate_product')->insert([

                'insuranceid' => $insuranceid,

                'productid'   => $productid,

                'state'       => $state,

                'rate'        => $rate,

                'created_at'  => now(),

                'updated_at'  => now(),

            ]);

        }



        return response()->json(['status' => 'success']);

    }

    public function getcommissionrate(Request $request)

    {

        $insuranceid = $request->input('insuranceid');

        $productid   = $request->input('productid');



        $comrate = DB::table('commercialrate_product')

                    ->where('insuranceid', $insuranceid)

                    ->where('productid', $productid)

                    ->get();

        

        return response()->json([

            'status' => 'success',

            'data'   => $comrate

        ]);

    }

    public function removedepartment(Request $request)

    {

        $data = department::find($request->input('id'));

        if ($data->delete()) {



            echo 'Data Deleted';



        }else{

            echo false;

        }

   

    }

    /**

     * Show the form for editing the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function edit($id)

    {

        /* $employees = employee_admin::where('id',$id)->get(); */

       

        $insurance = insurance_admin::where('id',$id)->first(); 

     

        $quotes = DB::table('quote_admin')->where('insurance_company', $insurance->company_name ?? '')->orderBy('quot_id', 'asc')->get();

     

        $conversations = DB::table('conversation_sheet')->where('type_user','Insurance Company')->where('insurancecompanyid',$id)->orderBy('created_at','desc')->get(); 

      $taskall = DB::table('tasks')->orderBy('created_at','desc')->get(); 

        $empfsc= DB::table('employees')->where('fname','!=','')->get();

        $relatedNames = DB::table('relatednames')->get();

        $relatedNames1 = DB::table('relatednames')->get();

        $notesRelated = DB::table('notesrelateds')->orderBy('created_at','desc')->get();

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

      $insQuestionData = DB::table('insurance_company_question_answers')->where('ins_id',$id)->orderBy('created_at','asc')->get(); 

      $instasktodoData = DB::table('tasktodo')->where('insurance_id',$id)->orderBy('created_at','asc')->get();

      $insfollowupData = DB::table('followup')->where('ins_id',$id)->orderBy('created_at','asc')->get(); 

      $insagreement = DB::table('agreement')->where('ins_id',$id)->orderBy('created_at','asc')->get(); 

      $insCommissionData = DB::table('ins_commission_info')->where('ins_id',$id)->orderBy('created_at','asc')->get(); 

      $insCommission = DB::table('insurancecompany')->get(); 

      $producttype_val12='';

        if(isset($request->id)){

              $producttype_val12=$request->id;

        }else{

            $producttype_val12='';

        }

        // exit;

        $bond = product_bond::All();

        $bond_commercial = product_bond::where('bond_category','commercial')->get();

        $bond_personal = product_bond::where('bond_category','personal')->get();

        $product =Product::where('producttype','=','Personal')->get();



        $product1 =Product::where('producttype','=','Commercial')->get();

        $product2 =Product::where('producttype','=','Life')->get();

        $product3 =Product::where('producttype','=','Health')->get();

        $category = Productcategory::All();

    

        $industries_list=DB::table('industries_master')->orderBy('name','asc')->get();    

       

        $personal_list=DB::table('products')->where('producttype', 'Personal')->get();  



        $personall_list=DB::table('products')->where('producttype', 'Life')->get();  



        $personall_lista=DB::table('products')->where('producttype', 'Annuity')->get();  



        $insuranceProduct = Product::select('products.*','products.id as products_id')

                ->join('insurance_product','insurance_product.product_id','products.id')

                ->join('industries_master','industries_master.id','products.industry_id')  

                ->where('insurance_product.insurance_id',$id)->get();

                //dd($insuranceProduct);



        $insurancepersonal = Product::select('products.*','products.id as products_id')

                ->join('insurance_product','insurance_product.product_id','products.id')

                ->join('productcategories','productcategories.product_id','products.id')  

                ->where('insurance_product.insurance_id',$id)->groupby('products.productname')->get();

               

        $product_insurance = Product::select('industries_master.*','industries_master.id as industries_master_id')

                ->leftjoin('insurance_product','insurance_product.product_id','products.id')

                ->leftjoin('industries_master','industries_master.id','products.industry_id','left')

                ->where('insurance_product.insurance_id',$id)->groupby('products.industry_id')->get();

                

        $personal_insurance = Product::select(

                    'productcategories.*',

                    'productcategories.id as id',

                    'products.id as product_id'

                )

                ->leftJoin('insurance_product', 'insurance_product.product_id', '=', 'products.id')

                ->leftJoin('productcategories', 'productcategories.product_id', '=', 'products.id')

                ->where('insurance_product.insurance_id', $id)->where('insurance_product.product_type', 'Personal')

                ->groupBy('products.id')

                ->get();

            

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

    $ins_app_requirements = DB::table('ins_app_requirements')->where('ins_id',$id)->get();

    $used_requirements = array();

    foreach($ins_app_requirements as $req)

    {

        array_push($used_requirements,$req->requirement);

    }

    $typesofbonds = DB::table('typeofbonds')->get();

    $position = DB::table('position')->get();

    $statushistory = DB::table('Insurance_company_status_history')->where('ins_id',$id)->get();



   



    $typeofbonds_names = DB::table('typeofbonds_names')->get();

    //->where('type','Insurance Company') remove this condisation

    $InsuranceCompanies = DB::table('insurancecompany')->where('type','=','Insurance Company')->orderBy('company_name','ASC')->get();

    $InsuranceCompaniesWithProducts = DB::table('insurancecompany')
        ->select(
            'insurancecompany.*',
            DB::raw('GROUP_CONCAT(insurance_product.product_id) as product_ids')
        )
        ->leftJoin(
            'insurance_product',
            'insurancecompany.id',
            '=',
            'insurance_product.insurance_id'
        )
        ->where('insurancecompany.type', '=', 'Insurance Company')
        ->orderBy('company_name', 'ASC')
        ->groupBy('insurancecompany.id', 'insurancecompany.company_name')
        ->get();

            // echo "<pre>";print_r($InsuranceCompaniesWithProducts);exit;

    $usedInsuranceCompaniesForCommission = array();

    



    foreach($insCommissionData as $commission)

    {

        array_push($usedInsuranceCompaniesForCommission,$commission->commission_insurance_company);

    }



    $Insurancewhores = DB::table('insurancecompany')->where('type','=','Insurance Company Wholesaler')->orderBy('company_name','ASC')->get();



        return view('/Mohan-BA-Admin/insurance/edit',compact(['personal_insurance','insurancepersonal','personall_list', 'personall_lista', 'quotes','insCommission','personal_list','insurance','Insurancewhores','conversations','notes','taskall','empfsc','relatedNames','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','insContactData','bond','product','product1','category','producttype_val12','product2','product3','industries_list','product_insurance','insuranceProduct','ratings','insQuestionData','insLicenseData','insuranceBond','licence_states','insuranceProductBond','bond_commercial','bond_personal','usa_licences','ind_licences','insRatingData','ratings_used','insApplicationRequirements','ins_app_requirements','used_requirements','typesofbonds','position','statushistory','typeofbonds_names','usedPersonalBonds','usedCommercialBonds','InsuranceCompanies','insCommissionData','usedInsuranceCompaniesForCommission','InsuranceCompaniesWithProducts','insfollowupData','insagreement','instasktodoData']));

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

         //echo "<pre>";print_r($request->all());exit;



         if ($request->has('thru') && $request->thru === 'thru') {

            $direct = 0; 

            $thru = 1;   

            $wholesaler = $request->wholesaler; 

        } else {

            $direct = 1;

            $thru = 0;   

            $wholesaler = null; 

        }



        $tabtoredirect = $request->redirect_tab;  



        if($tabtoredirect == '1')

        {

            $insurance= insurance_admin::find($id);  

            

            $data = $request->all();



        if (isset($data['type_of_insurance_company'])) {

            $selectedValues = $data['type_of_insurance_company'];

            $selectedValuesString = implode(',', $selectedValues);

        } else {

            $selectedValuesString = '';

        }

        //echo"<pre>";print_r($_POST);die;

        if(isset($request->product_type)){

        $request->product_type = implode(',', $request->product_type) ?? null;

        }

        // print_r($info);exit;



        if($request->itype == 'Accepted')

        {

            

        

         if(!empty($insurance['insuranceid']))

         {



         }else{

            if($request->type=='Insurance Company')

            {

                if (isset($request->type_of_insurance_company) && is_array($request->type_of_insurance_company) && count($request->type_of_insurance_company) > 0) {

                    $subcategoryshortname = $request->type_of_insurance_company[0];

                } else {

                    $subcategoryshortname = '';

                }

                //$subcategoryshortname=$request->type_of_insurance_company[0];

                if($subcategoryshortname=='Property-Casualty')

                {

                    $subcatename='PC';

                }

                elseif ($subcategoryshortname=='Life-Health')

                {

                    $subcatename='LH';

                }

                elseif($subcategoryshortname=='Annuity')

                {

                    $subcatename='An';

                }

                elseif($subcategoryshortname=='Bond')

                {

                    $subcatename='Bo';

                }

                if($request->typecommercial == 'commercial' && $request->typepersonal == 'personal')

                {

                    $info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->where('typepersonal',$request->typepersonal)->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

                

                    /* if(isset($info->insuranceid))

                    {

                        $infoval1=explode('-',$info->insuranceid);

                        $infoval=$infoval1[3];

                    }

                    else

                    {

                        $infoval=0;

                    } */



                    if (isset($info->insuranceid)) {

                        $infovalParts = explode('-', $info->insuranceid);

                        

                        $infoval = isset($infovalParts[3]) ? $infovalParts[3] : 0;

                    } else {

                        $infoval = 0;

                    }                    

                

                    $insid = "IC-".$subcatename."-CP-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

                }

                elseif ($request->typecommercial == 'commercial')

                {

                    $info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->WhereNull('typepersonal')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

                    

                    if (isset($info->insuranceid)) {

                        $infoval1 = explode('-', $info->insuranceid);

                        // Check if $infoval1 has at least 4 elements

                        $infoval = isset($infoval1[3]) ? (int)$infoval1[3] : 0;

                    } else {

                        $infoval = 0;

                    }

                    



                    $insid = "IC-".$subcatename."-C-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

                }elseif ($request->typepersonal == 'personal') {

                    $info = insurance_admin::where('type', '=',$request->type)->where('typepersonal',$request->typepersonal)->WhereNull('typecommercial')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

                    if(isset($info->insuranceid))

                    {

                        $infoval1=explode('-',$info->insuranceid);

                        $infoval=$infoval1[3];

                    }

                    else

                    {

                        $infoval=0;

                    }



                    $insid = "IC-".$subcatename."-P-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

                }  

            

                

            }

            else if($request->type=='Insurance Company Broker')

        {

            $subcategoryshortname=$request->type_of_insurance_company[0];

            if($subcategoryshortname=='Property-Casualty')

            {

                $subcatename='PC';

            }

            elseif ($subcategoryshortname=='Life-Health')

            {

                $subcatename='LH';

            }

            elseif($subcategoryshortname=='Annuity')

            {

                $subcatename='An';

            }

            elseif($subcategoryshortname=='Bond')

            {

                $subcatename='Bo';

            }

            if($request->typecommercial == 'commercial' && $request->typepersonal == 'personal')

            {

                $info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->where('typepersonal',$request->typepersonal)->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

             

                if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                    $infoval=$infoval1[3];

                }

                else

                {

                    $infoval=0;

                }

               

                $insid = "ICB-".$subcatename."-CP-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

               

            }

            elseif ($request->typecommercial == 'commercial')

             {

                $info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->WhereNull('typepersonal')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

               

                if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                    $infoval=$infoval1[3];

                }

                else

                {

                    $infoval=0;

                }



                $insid = "ICB-".$subcatename."-C-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

              }elseif ($request->typepersonal == 'personal') {

                $info = insurance_admin::where('type', '=',$request->type)->where('typepersonal',$request->typepersonal)->WhereNull('typecommercial')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

                if(isset($info->insuranceid))

                {

                    $infoval1=explode('-',$info->insuranceid);

                    $infoval=$infoval1[3];

                }

                else

                {

                    $infoval=0;

                }



                $insid = "ICB-".$subcatename."-P-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

            }

            

        }

            

            else

            {

                

                if (isset($request->type_of_insurance_company) && is_array($request->type_of_insurance_company) && !empty($request->type_of_insurance_company)) {

                    $subcategoryshortname = $request->type_of_insurance_company[0];

                } else {

                    $subcategoryshortname = null; // Or any default value

                }

                if($subcategoryshortname=='Property-Casualty')

                {

                    $subcatename='PC';

                }

                elseif ($subcategoryshortname=='Life-Health')

                {

                    $subcatename='LH';

                }

                elseif($subcategoryshortname=='Annuity')

                {

                    $subcatename='An';

                }

                elseif($subcategoryshortname=='Bond')

                {

                    $subcatename='Bo';

                }

                if($request->typecommercial == 'commercial' && $request->typepersonal == 'personal')

                {



                  



                    //$info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->whereNotNull('insuranceid')->where('typepersonal',$request->typepersonal)->orderby('id','DESC')->first();

                    $info = insurance_admin::where('type', '=', $request->type)

                    ->where('typecommercial', $request->typecommercial)

                    ->whereNotNull('insuranceid') // Ensures not null

                    ->where('insuranceid', '!=', '') // Excludes empty strings if applicable

                    ->where('typepersonal', $request->typepersonal)

                    ->orderBy('id', 'DESC')

                    ->first();



             

                    if(isset($info->insuranceid))

                    {

                        $infoval1=explode('-',$info->insuranceid);

                        $infoval=$infoval1[3];

                    }

                    else

                    {

                        $infoval=0;

                    }

                

                    $insid = "ICW-".$subcatename."-CP-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

                

                }

                elseif ($request->typecommercial == 'commercial')

                {



                        

                    $info = insurance_admin::where('type', '=',$request->type)->where('typecommercial',$request->typecommercial)->WhereNull('typepersonal')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

                   

                    if(!empty($info->insuranceid))

                    {

                      

                        $infoval1=explode('-',$info->insuranceid);

                        $infoval=$infoval1[3];

                    }

                    else

                    {

   

                        $infoval=0;

                    }



                    $insid = "ICW-".$subcatename."-C-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

                }elseif ($request->typepersonal == 'personal') {

                    $info = insurance_admin::where('type', '=',$request->type)->where('typepersonal',$request->typepersonal)->WhereNull('typecommercial')->where('insuranceid', '!=', '')->orderby('id','DESC')->first();

                    if(isset($info->insuranceid))

                    {

                        $infoval1=explode('-',$info->insuranceid);

                        $infoval=$infoval1[3];

                    }

                    else

                    {

                        $infoval=0;

                    }



                    $insid = "ICW-".$subcatename."-P-".str_pad($infoval + 1, 3, 0, STR_PAD_LEFT);

                }

                

            }

         }

    }else{

        $insid='';

    }

            $insurance->company_name = $request->company_name;

            //$insurance->type = $request->type;



            

             $selectedValues = $request->type_of_insurance_company;

            $selectedValuesString = implode(',', $selectedValues);

            $insurance->type_of_insurance_company = $selectedValuesString;



            $selectedValues1 = $request->sub_type_of_insurance_company_healthlife;

            $selectedValuesString1 = implode(',', $selectedValues1);

            $insurance->sub_type_of_insurance_company = $selectedValuesString1;

            if(!empty($insurance['insuranceid']))

            {



            }else{

                if($request->itype == 'database')

                {

                }else{

                    $insurance->insuranceid = $insid;

                }

          

            }

            $insurance->itype = $request->itype;

            $insurance->adate = $request->adates;

            $insurance->agencycode = $request->agencycode;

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

            $insurance->business_through = $request->business_through;

            $insurance->producer_no = $request->producer_no;

            $insurance->direct = $direct;

            $insurance->thru = $thru;

            $insurance->wholesaler= $request->wholesaler;

            if(!empty($request->homepagedisplay))

            {

                $insurance->homepagedisplay = $request->homepagedisplay;

            }

           if ($request->hasFile('insuranceCompanylogo')) {



                $file = $request->file('insuranceCompanylogo');

                $filename = $file->getClientOriginalName();



                s3_upload($file, 'internal/insuranceCompanylogo', 's3', $filename);



                $insurance->insuranceCompanylogo = $filename;

            }

            

            $insurance->update();

        }

        if($tabtoredirect == '9')

        {

            $insurance= insurance_admin::find($id);

            

             $itype = $request->itypes;

            if ($insurance->itype != $itype) {

               

                $insurancestatus = new Insurance_company_status_history;       

                $insurancestatus->status = $request->itype;

                $insurancestatus->ins_id = $id;

                $insurancestatus->date = $request->application_submitted_date;

                $insurancestatus->save();

            }

            $insurance->application_through = $request->application_through;

            $insurance->itype = $itype;

            $insurance->adate = $request->adates;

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

            if (isset($request->application_document) && $request->application_document != '') {



                $application_document = time() . '.' . $request->application_document->extension();



                s3_upload(

                    $request->application_document,

                    'internal/application_document',

                    's3',

                    $application_document

                );



            } else {



                $application_document = '';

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

                //if(array_key_exists($req->id,$is_done)) 

                if(is_array($is_done) && array_key_exists($req->id, $is_done))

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

            if($tabtoredirect=='9')

            {

                return redirect('Ganesh-Admin/insurance/'.$id.'/edit?tab='.$tabtoredirect.'&question=3')->with('success','Insurance company update Successfully');

            }else{

                return redirect('Ganesh-Admin/insurance/'.$id.'/edit?tab='.$tabtoredirect)->with('success','Insurance company update Successfully');

            }

            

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

        DB::table('notes_sheet')->where('notetype_user','Insurance Company')->where('noteinsurancecompanyid',$id)->delete();

        DB::table('conversation_sheet')->where('type_user','Insurance Company')->where('insurancecompanyid',$id)->delete();



        $getdetails=DB::table('ins_commission_info')->where('commission_insurance_company',$id)->get()->count();

        if($getdetails>0)

        {

            DB::table('ins_commission_info')->where('commission_insurance_company',$id)->delete();

        }

        

        insurance_admin::where('id',$id)->delete();

        return redirect(route('insurance.index'));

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

                'ins_id'                 => $requestData['id'],

                'ins_name'               => $requestData['name'],

                'ins_department'         => $requestData['department'],

                'ins_position'           => $requestData['position'],

                'ins_direct_call'        => $requestData['direct_call'],

                'ins_direct_call_type'   => $requestData['direct_call_type'],

                'ins_ext'                => $requestData['ext'],

                'ins_email'              => $requestData['email'],

                'ins_notes'              => $requestData['notes'],

                'ins_facebook_id'        => $requestData['facebook'],

                'ins_linkedin_id'        => $requestData['linkedin'],

                'ins_twitter_id'         => $requestData['twitter'],

                'ins_direct_call1'       => $requestData['direct_call1'],

                'ins_direct_call_type1'  => $requestData['direct_call_type1'],

                'ins_ext1'               => $requestData['ext1'],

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

      

        //if($requestData['uploadlicetype']=='2')

       // {

           if ($request->hasFile('license_file')) {



                $file = $request->file('license_file');

                $filename = $file->getClientOriginalName();



                s3_upload($file, 'internal/insurancelicense', 's3', $filename);



                $insert2 = DB::table('ins_license')->insert([

                    'ins_id'          => $requestData['insuranceid'],

                    'country'         => $requestData['license_country'],

                    'state'           => $requestData['license_state'],

                    'license_no'      => $requestData['license_no'],

                    'typeofInsurance' => $requestData['typeodinsurancecompanylice'],

                    'license_file'    => $filename,

                ]);

            }else{

                    $insert2 = DB::table('ins_license')->insert([

                        'ins_id'          => $requestData['insuranceid'],

                        'country'         => $requestData['license_country'],

                        'state'           => $requestData['license_state'],

                        'license_no'      => $requestData['license_no'],

                        'typeofInsurance' => $requestData['typeodinsurancecompanylice'],

                    ]);             

            } 



            

       // }

        

      

       // $data = [];

       //  $data['message'] = 'License added Successfully';

      //   $data['data'] = $insert2;

        //return response()->json($data); 



         return redirect('Ganesh-Admin/insurance/'.$requestData['insuranceid'].'/edit?tab=5&active=licence')->with('success','License added Successfully!');



    }

    public function addInsLicenseInfoagreem(Request $request)

    {

/* dd($request->all());

exit(); */

        $requestData = $request->all();

            $agreendata=DB::table('insurance_agreement_need')->where('insurance_id',$requestData['ins_id'])->get()->count();

        if($agreendata>0)

        {

            $getdataal=DB::table('insurance_agreement_need')->where('insurance_id',$requestData['ins_id'])->first();

            $editContactData = [];

            $editContactData['youneedagreement'] = $requestData['youneedagreement'];

            $editContactData['producerid'] = $requestData['producerid'];

            $editContactData['effectivedate'] = $requestData['effective_da'];   

             $update = DB::table('insurance_agreement_need')->where('id',$getdataal->id)->update($editContactData);

              $data = [];

             $data['message'] = 'Agreement / License info Successfully!';

             $data['data'] = $update;

            return response()->json($data); 



        }else{

            

            $insert2 = DB::table('insurance_agreement_need')->insert([

                'insurance_id'      => $requestData['ins_id'],

                'youneedagreement'  => $requestData['youneedagreement'],

                'producerid'        => $requestData['producerid'],

                'effectivedate'     => $requestData['effective_da'],

            ]);            

            $data = [];

             $data['message'] = 'Agreement / License info Successfully!';

             $data['data'] = $insert2;

            return response()->json($data); 

        }

        



    }



    public function addInsQuestionInfo(Request $request)

    {



        $requestData = $request->all();

        $insert2 = DB::table('insurance_company_question_answers')->insert([

            'ins_id'   => $requestData['id'],

            'question' => $requestData['question'],

            'answer'   => $requestData['answer'],

        ]);

        $data = [];

         $data['message'] = 'Question added Successfully';

         $data['data'] = $insert2;

        return response()->json($data); 



    }

    public function addInsTasktodoInfo(Request $request)

    {



        $requestData = $request->all();

        

        $insert2 = DB::table('tasktodo')->insert([

            'insurance_id' => $requestData['id'],

            'tasktodo'    => $requestData['ins_tasktodo'],

            'note'        => $requestData['ins_note'],

            'status'      => $requestData['ins_status'],

            'Norequire'   => $requestData['ins_Norequire'],

        ]);        

        $data = [];

         $data['message'] = 'Task to Do added Successfully';

         $data['data'] = $insert2;

        return response()->json($data); 



    }

    

    public function addInsQuestionInfoup(Request $request)

    {



        $requestData = $request->all();



        $insert2 = DB::table('followup')->insert([

            'ins_id'      => $requestData['id'],

            'Date'        => $requestData['date'],

            'time'        => $requestData['time'],

            'whom'        => $requestData['whom'],

            'subject'     => $requestData['subject'],

            'result'      => $requestData['result'],

            'particulars' => $requestData['particulars'],

        ]);

        $data = [];

         $data['message'] = 'Follow up added Successfully';

         $data['data'] = $insert2;

        return response()->json($data); 



    }

    

   



    public function addInsCommissionInfo(Request $request)

{



    $requestData = $request->all();

    $typeinc = $requestData['typeinc'] ?? '';  // Default to empty string if not set

$commission_insurance_company = $requestData['commission_insurance_company'] ?? '';

$commission_note = $requestData['commission_note'] ?? '';

$ins_id = $requestData['id'] ?? '';

    

    // Handle commission state data

    $statedata = $requestData['commission_state'] ?? '';

    /* $statename = implode(',', $statedata);



    // Handle typeof_inc_cmp and sub_typeof_inc_cmp

    $typeofIncCmpData = $requestData['typeof_inc_cmp'];

    $subTypeofIncCmpData = $requestData['sub_typeof_inc_cmp'];

    $implodedTypeofIncCmp = implode(',', $typeofIncCmpData);

    $implodedSubTypeofIncCmp = implode(',', $subTypeofIncCmpData); */





$typeofIncCmpData = $requestData['typeof_inc_cmp'] ?? [];

$subTypeofIncCmpData = $requestData['sub_typeof_inc_cmp'] ?? [];



// Ensure they are arrays before using implode()

$implodedTypeofIncCmp = is_array($typeofIncCmpData) ? implode(',', $typeofIncCmpData) : '';

$implodedSubTypeofIncCmp = is_array($subTypeofIncCmpData) ? implode(',', $subTypeofIncCmpData) : '';

$statename = is_array($statedata) ? implode(',', $statedata) : '';



    // Insert into ins_commission_info table

    $insert2 = DB::table('ins_commission_info')->insert([

        'ins_id' => $ins_id,

        'commission_insurance_company' => $commission_insurance_company,

        'commission_note' => $commission_note,

        'statename' => $statename,

        'methodofappointment' => 'thru',

        'typeinc' => $typeinc,

        'typeof_inc_cmp' => $implodedTypeofIncCmp,

        'sub_typeof_inc_cmp' => $implodedSubTypeofIncCmp,

    ]);





    // Update insurancecompany table

    $affected = DB::table('insurancecompany')

        ->where('id', $requestData['commission_insurance_company'])

        ->update([

            'thru' => '1',

            'direct' => '0'

        ]);



    // Prepare response data

    $data = [];

    $data['message'] = 'Commission added Successfully';

    $data['data'] = $insert2;



    return response()->json($data);

}





    public function addInsCommissionInfowolseler(Request $request)

    {

        $requestData = $request->all();

        

        $statedata = $requestData['commission_state'] ?? '';

        $statename = is_array($statedata) ? implode(',', $statedata) : $statedata;



       $insert2 = DB::table('ins_commission_info')->insert([

                'ins_id' => $requestData['commission_insurance_company'],

                'commission_insurance_company' => $requestData['id'],

                'commission_note' => $requestData['commission_note'],

                'statename' => $statename,

                'methodofappointment' => 'thru',

            ]);

        

        $affected = DB::table('insurancecompany')

        ->where('id', $requestData['id'])

        ->update(['thru' => '1','direct' => '0']);



        $data = [];

         $data['message'] = 'Business Commission added Successfully';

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

    public function editInsTasktodoInfo(Request $request)

    {

        $returnValue = DB::table('tasktodo')->where('id',$request->id)->get()->toArray()[0];

        return response()->json($returnValue);  

    }



    public function editInsQuestionInfoup(Request $request)

    {



        $returnValue = DB::table('followup')->where('id',$request->id)->get()->toArray()[0];

        

        return response()->json($returnValue);  

    }

    public function editInsagreement(Request $request)

    {



        $returnValue = DB::table('agreement')->where('id',$request->id)->get()->toArray()[0];

        

        return response()->json($returnValue);  

    }

   public function updateInsagreement(Request $request)

    {

        $requestData = $request->all();



        if ($request->hasFile('type_of_agreement')) {



            $img_ext = $request->file('type_of_agreement')->getClientOriginalExtension();

            $filename = 'type_of_agreement-' . time() . '.' . $img_ext;



            s3_upload(

                $request->file('type_of_agreement'),

                'internal/type_of_agreement',

                's3',

                $filename

            );



            $editagreement['type_of_agreement'] = $filename;

        }



        $editagreement['ins_id'] = $requestData['edit_ins_id'];

        $editagreement['date'] = $requestData['edit_date'];

        $editagreement['typeofagreement'] = $requestData['typeofagreement'];



        $update = DB::table('agreement')

            ->where('id', $requestData['agreementid'])

            ->update($editagreement);



        return redirect(

            'Ganesh-Admin/insurance/' . $requestData['edit_ins_id'] . '/edit?tab=5&active=Agreement'

        )->with('success', 'Agreement Info Updated Successfully');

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

    public function editInshealthInfo(Request $request)

    {

        $returnValue = DB::table('insurance_helth')->where('id',$request->id)->get()->toArray()[0];

        return response()->json($returnValue);  

    }

    public function editInslifeInfo(Request $request)

    {

        $returnValue = DB::table('insurance_life')->where('id',$request->id)->get()->toArray()[0];

        return response()->json($returnValue);  

    }

    public function editInsannuityInfo(Request $request)

    {

        $returnValue = DB::table('insurance_annuity')->where('id',$request->id)->get()->toArray()[0];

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

        $editContactData['ins_facebook_id'] = $requestData['edit_ins_facebook_id'];

        $editContactData['ins_linkedin_id'] = $requestData['edit_ins_linkedin_id'];

        $editContactData['ins_twitter_id'] = $requestData['edit_ins_twitter_id'];

        $editContactData['ins_direct_call1'] = $requestData['edit_direct_call1'];

        $editContactData['ins_direct_call_type1'] = $requestData['edit_direct_call_type1'];

        $editContactData['ins_ext1'] = $requestData['edit_ext1'];

         $update = DB::table('ins_contact_info')->where('id', $editContactData['id'])->update($editContactData);

         /* $data = [];

         $data['message'] = 'Contact Update Successfully';

         $data['data'] = $update;

         return response()->json($data);  */



         return response()->json([

            'success' => true,

            'data' => 1,

            'redirect_url' => url('Ganesh-Admin/insurance/' . $requestData['edit_ins_id'] . '/edit?tab=2'),

            'message' => 'Contact Info Updated successfully.'

            ]);

    }

    public function updateINSLicenseInfo(Request $request){

        $requestData = $request->all();

//         echo"<pre>";print_r($requestData);die;



        // if($requestData['uploadtype']=='2')

        //{

          if (!empty($request->hasFile('license_file')))

            {

                if ($file = $request->hasFile('license_file'))

                {

                    $file = $request->file('license_file');



                    $filename = $request->license_file->getClientOriginalName();



                    s3_upload($file, 'internal/insurancelicense', 's3', $filename);



                    $filname = $filename;

                }



                $editContactData['license_no'] = $filname;

            }

            

            $editContactData = [];

            $editContactData['id'] = $requestData['editlicenseid'];

            $editContactData['ins_id'] = $requestData['edit_ins_id'];

            $editContactData['country'] = $requestData['edit_country'];

            $editContactData['state'] = $requestData['edit_state'];

            $editContactData['typeofInsurance'] = $requestData['edit_typeoflicense'];

             $update = DB::table('ins_license')->where('id', $editContactData['id'])->update($editContactData);

            

        /*}else{

            $editContactData = [];

            $editContactData['id'] = $requestData['editlicenseid'];

            $editContactData['ins_id'] = $requestData['edit_ins_id'];

            $editContactData['country'] = $requestData['edit_country'];

            $editContactData['state'] = $requestData['edit_state'];

            $editContactData['license_no'] = $requestData['edit_license_no'];

            $editContactData['typeofInsurance'] = $requestData['edit_typeoflicense'];

             $update = DB::table('ins_license')->where('id', $editContactData['id'])->update($editContactData);



        } */       

         $data = [];

         //$data['message'] = 'License Update Successfully';

         //$data['data'] = $update;

         //return response()->json($data);



          return redirect('Ganesh-Admin/insurance/'.$requestData['edit_ins_id'].'/edit?tab=5&active=licence')->with('success','License Info Updated Successfully');  

    }

    public function updateInsQuestionInfo(Request $request){

        $requestData = $request->all();

        $editQuestionData = [];

        $editQuestionData['ins_id'] = $requestData['edit_ins_id'];

        $editQuestionData['question'] = $requestData['question'];

        $editQuestionData['answer'] = $requestData['answer'];

         $update = DB::table('insurance_company_question_answers')->where('id', $requestData['editquestionid'])->update($editQuestionData);

         $data = [];

         $data['message'] = 'Question Update Successfully';

         $data['data'] = $update;

         return response()->json($data); 

    }

    public function updateInstasktodoInfo(Request $request)

    {

        $requestData = $request->all();

        $editQuestionData = [];

        $editQuestionData['insurance_id'] = $requestData['edit_ins_id'];

        $editQuestionData['tasktodo'] = $requestData['edit_tasktodo'];

        $editQuestionData['note'] = $requestData['edit_note'];

         $editQuestionData['status'] = $requestData['edit_status'];

         $editQuestionData['Norequire'] = $requestData['edit_Norequire'];

         $update = DB::table('tasktodo')->where('id', $requestData['edittasktodoid'])->update($editQuestionData);

         $data = [];

         $data['message'] = 'Task to Do Update Successfully';

         $data['data'] = $update;

         return response()->json($data); 

    }

    

    public function updateInsQuestionInfoup(Request $request){

        $requestData = $request->all();

      

        $datetimeup=explode(' ',$requestData['date']);



       $datetimeup1=$requestData['time'];

        $editQuestionData = [];

        $editQuestionData['ins_id'] = $requestData['edit_ins_id'];

        $editQuestionData['date'] = $datetimeup[0];

        $editQuestionData['time'] = $datetimeup1;

        $editQuestionData['whom'] = $requestData['whom'];

        $editQuestionData['subject'] = $requestData['subject'];

        $editQuestionData['result'] = $requestData['result'];

        $editQuestionData['particulars'] = $requestData['particulars'];

         $update = DB::table('followup')->where('id', $requestData['editquestionidup'])->update($editQuestionData);

         $data = [];

         $data['message'] = 'Follow up Update Successfully';

         $data['data'] = $update;

         return response()->json($data); 

    }

    

    public function deletedepartment(Request $request){



    $Id = $request->input('id');

    // Delete the record from the database

    $deleted = DB::table('department')->where('id', $Id)->delete();



    if ($deleted) {

        return response()->json(['status' => 'success']);

    } else {

        return response()->json(['status' => 'error']);

    }

    }

    public function deleteposition(Request $request){

        $Id = $request->input('id');

    // Delete the record from the database

    $deleted = DB::table('position')->where('id', $Id)->delete();



    if ($deleted) {

        return response()->json(['status' => 'success']);

    } else {

        return response()->json(['status' => 'error']);

    }

    }



    public function updateInsCommissionInfo(Request $request){

        $requestData = $request->all();

        $editQuestionData = [];

        $editQuestionData['ins_id'] = $requestData['edit_ins_id'];

        $editQuestionData['commission_insurance_company'] = $requestData['commission_insurance_company'];

       // $editQuestionData['commission_type_of_billing'] = $requestData['commission_type_of_billing'];

        //$editQuestionData['ins_commission_rate'] = $requestData['ins_commission_rate'];

        $editQuestionData['commission_note'] = $requestData['commission_note'];



        $statedata = $requestData['commission_state'];

        $statename = implode(',', $statedata);

        $editQuestionData['statename'] = $statename;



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

        $editBondData['commission_rate_renew'] = $requestData['commission_rate_renew'];

         $update = DB::table('insurance_bond')->where('id', $requestData['editbondid'])->update($editBondData);

         $data = [];

         $data['message'] = 'Bond Update Successfully';

         $data['data'] = $update;

         return response()->json($data); 

    }

    public function updateInshelthInfo(Request $request)

    {

        $requestData = $request->all();

        $editBondData = [];

        $editBondData['insurance_id'] = $requestData['edit_ins_id'];

        $editBondData['commission_rate'] = $requestData['commission_rate'];

        $editBondData['commission_rate_renew'] = $requestData['commission_rate_renew'];

         $update = DB::table('insurance_helth')->where('id', $requestData['editbondid'])->update($editBondData);

         $data = [];

         $data['message'] = 'Helth Update Successfully';

         $data['data'] = $update;

         return response()->json($data); 

    }

    public function updateInslifeInfo(Request $request)

    {

        $requestData = $request->all();

        $editBondData = [];

        $editBondData['insurance_id'] = $requestData['edit_ins_id'];

        $editBondData['commission_rate'] = $requestData['commission_rate'];

        $editBondData['commission_rate_renew'] = $requestData['commission_rate_renew'];

         $update = DB::table('insurance_life')->where('id', $requestData['editlifeid'])->update($editBondData);

         $data = [];

         $data['message'] = 'Life Update Successfully';

         $data['data'] = $update;

         return response()->json($data); 

    }

    public function updateInsannuityInfo(Request $request)

    {

        $requestData = $request->all();

        $editBondData = [];

        $editBondData['insurance_id'] = $requestData['edit_ins_id'];

        $editBondData['commission_rate'] = $requestData['commission_rate'];

        $editBondData['commission_rate_renew'] = $requestData['commission_rate_renew'];

         $update = DB::table('insurance_annuity')->where('id', $requestData['editannuityid'])->update($editBondData);

         $data = [];

         $data['message'] = 'Annuity Update Successfully';

         $data['data'] = $update;

         return response()->json($data); 

    }



    public function minusRatingCompany(Request $request) {

        $companies = DB::table('ratings')->get();

        return view('Mohan-BA-Admin.layouts.minus_ratingcompany_model')->with(['companies' => $companies]);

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

        $editRatingData['rating'] = $requestData['rating'] ?? null;

        $editRatingData['as_of_rating'] = $requestData['as_of_rating'];

        $update = DB::table('ins_rating_info')->where('id', $requestData['editratingid'])->update($editRatingData);

        $data = [];

        $data['message'] = 'Rating Updated Successfully!';

        $data['data'] = $update;

        return response()->json($data); 

    }

    public function addRatingCompany(Request $request) {

        if (DB::table('ratings')->where('company_name', '=', $request->rating_company_name)->exists()) {

        } else {

           

            $ratingcompany = DB::table('ratings')->insert([

                'company_name' => $request->rating_company_name,

                'website'      => $request->rating_company_website,

                'note'         => $request->rating_company_note,

                'created_at'   => now(),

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

            'created_at'  => now(),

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

                'created_at'  => now(),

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

        return redirect('Ganesh-Admin/insurance/'.$insContact->ins_id.'/edit?tab=2')->with('error','Contact Deleted Successfully'); 

    }

    public function deleteINSLicenseInfo(Request $request, $id)

    {

        $ins_id = $request->ins_id;

        DB::table('ins_license')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/insurance/'.$ins_id.'/edit?tab=5&active=licence')->with('error','License Deleted Successfully');

    }

    public function deleteINSQuestionInfo(Request $request, $id)

    {

        $ins_id = $request->ins_id;

        DB::table('insurance_company_question_answers')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/insurance/'.$ins_id.'/edit?tab=9&question=1')->with('error','Question Deleted Successfully');

    }

    public function deleteInstasktodoInfo(Request $request, $id)

    {

        $ins_id = $request->ins_id;

        DB::table('tasktodo')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/insurance/'.$ins_id.'/edit?tab=9&question=4')->with('error','Task to Do Deleted Successfully');

    }

    

    public function deleteInsQuestionInfoup(Request $request, $id)

    {

        $ins_id = $request->ins_id;

        DB::table('followup')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/insurance/'.$ins_id.'/edit?tab=9&question=2')->with('error','Question Deleted Successfully');

    }

    public function deleteInsQuestionInfoagreement(Request $request, $id)

    {

        $ins_id = $request->ins_id;

        DB::table('agreement')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/insurance/'.$ins_id.'/edit?tab=5')->with('error','follow up Deleted Successfully');

    }

    

    public function deleteInsCommissionInfo(Request $request, $id)

    {

        $ins_id = $request->ins_id;

        DB::table('ins_commission_info')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/insurance/'.$ins_id.'/edit?tab=11')->with('error','Commission Deleted Successfully');

    }

    public function deleteINSRatingInfo(Request $request, $id)

    {

        $ins_id = $request->ins_id;

        DB::table('ins_rating_info')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/insurance/'.$ins_id.'/edit?tab=10')->with('error','Rating Deleted Successfully');

    }

    public function deleteInsAppRequirementInfo(Request $request, $id)

    {

        $ins_id = $request->ins_id;

        DB::table('ins_app_requirements')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/insurance/'.$ins_id.'/edit?tab=9')->with('error','Application Requirement Deleted Successfully');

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

        $editData['creattiondate'] = date('Y-m-d',strtotime($requestData['date']));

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

        $editData['conrelatedname'] = $requestData['conrelatedname'];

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

         return redirect('Ganesh-Admin/insurance/'.$editData['insurancecompanyid'].'/edit?tab=8&active=1')->with('success','Your Record update Successfully'); 

        //  return redirect('Ganesh-Admin/employee')->with('success','Successfully add Employee');

    }

    

    public function deletecoversationsheet(Request $request ,$id)

    {

        $insurancecompanyid = $request->insurancecompanyid;



        $agentbrokerid = $request->agentbrokerid;



        DB::table('conversation_sheet')->where('id',$id)->delete();

        if($insurancecompanyid){

        return redirect('Ganesh-Admin/insurance/'.$insurancecompanyid.'/edit?tab=8&active=1')->with('error','Conversation sheet deleted Successfully');

        }

        else{



            return redirect('Ganesh-Admin/agent/'.$agentbrokerid.'/edit?tab=8&active=1')->with('error','Conversation sheet deleted Successfully');



        }

    }

    

    public function deletenotesheet(Request $request, $id)

    {

        $noteinsurancecompanyid = $request->noteinsurancecompanyid;

        

    // Delete the record

    DB::table('notes_sheet')->where('id', $id)->delete();



    // Redirect with success message

    return redirect('Ganesh-Admin/insurance/' . $noteinsurancecompanyid . '/edit?tab=8&active=2')

        ->with('success', 'Your Record Deleted Successfully');



    }



    public function updatecoversationsheet(Request $request)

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

            $redirect = "insurance/".$insurancecompanyid; 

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

        

        

        $editData['connotes'] = $requestData['connotes'];

          DB::table('conversation_sheet')->where('id', $editData['id'])->update($editData);

        //   echo $request->insurancecompanyid;exit;

          return redirect('Ganesh-Admin/'.$redirect.'/edit?'.$active)->with('success','Conversation sheet Updated Successfully');

        //  return redirect('Ganesh-Admin/employee')->with('success','Successfully add Employee');

    }

    

    public function addcoversationsheet(Request $request)

    {



        

        $date=$request->date;

        $day=$request->day;

        $time=$request->time;

        $withwhom = $request->withwhom;

        $othername = $request->othername;

        $type_user=$request->type_user_add ?? $request->type_user;

        // if($request->clientid!='')

        // {

        //     $clientid=$request->clientid;    

        // }

        // else

        // {

        //     $clientid='';    

        // }

        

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

            $redirect = "insurance/".$insurancecompanyid; 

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

        // $condescription=$request->condescription;

        $connotes=$request->connotes;

       /*  $withwhom = $request->withwhom;

        $othername = $request->othername; */

        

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

                //    'condescription' =>$condescription,

                   'connotes' =>$connotes,

                   'withwhom' => $withwhom,

                   'othername' => $othername,

            ]);     

       

        if($returnValue){

//         

            return redirect('Ganesh-Admin/'. $redirect .'/edit?'.$active)->with('success','Conversation sheet Added Successfully');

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



        $requestDataStates = array_values(array_filter($requestData['insustates']));

        $requestDataproducts = array_values(array_filter(request()->input('insuproduct', [])));

        $requestDataproductname = array_filter($requestData['insname'] ?? []);

        

        foreach ($requestDataStates as $key => $value) {         

            $insurance_product = $requestDataproducts;    

            $insurance_product_id = $insurance_product[$key];

            $productname = $requestDataproductname[$key] ?? '';

            $productData = Product::where('id', $insurance_product_id)->first();





        if ($requestData['product_type'] == 'Personal') {

            insurance_product::updateOrCreate(

                [

                    'insurance_id' => $requestData['insurance_id'],

                    'product_type' => $requestData['product_type'],

                    'product_id' => $insurance_product_id,

                    'country' => $productData->country ?? '',

                    'productname' => $productname,

                    'state' => $value,

                ],

                [

                    'insurance_id' => $requestData['insurance_id'],

                    'product_type' => $requestData['product_type'],

                    'product_id' => $insurance_product_id,

                    'country' => $productData->country ?? '',

                    'productname' => $productname,

                    'state' => $value,

                    // don't include industry_id at all

                ]

            );

        }else{

            insurance_product::updateOrCreate(

                [

                    'insurance_id' => $requestData['insurance_id'],

                    'product_type' => $requestData['product_type'],

                    'product_id' => $insurance_product_id,

                    'country' => isset($productData) && isset($productData->country) ? $productData->country : '',

                    'state' => $value,

                ],[

                    'insurance_id' => $requestData['insurance_id'],

                    'product_type' => $requestData['product_type'],

                    'product_id' => $insurance_product_id,

                    'country' => isset($productData) && isset($productData->country) ? $productData->country : '',

                    'state' => $value,

                ]);

        }



            insurance_state_product::where('insurance_id',$requestData['insurance_id'])->where('product_id',$insurance_product_id)->delete();

            

            insurance_state_product::create([

                'insurance_id' => $requestData['insurance_id'],

                'product_id' => $insurance_product_id,

                'state_code' => $value,

            ]);

            

        }

        return redirect('Ganesh-Admin/insurance/'.$requestData['insurance_id'].'/edit?tab=3&active=commercial')->with('success','Record Added Successfully');     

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



    public function saveInsuranceBond(Request $request)

    {

        $requestData = $request->all();

        

        $insurance = DB::table('insurancecompany')->where('id',$requestData['insurance_id'])->first();

        $product_types = explode(',',$insurance->product_type);

        if(!in_array('Bond',$product_types))

        {

            array_push($product_types,'Bond');

            $productTypes = implode(',',$product_types);

            $updateIns = DB::table('insurancecompany')->where('id',$requestData['insurance_id'])->update(['product_type' => $productTypes]);

        }

         //print_r($requestData['insurance_bond_id']);exit;



        $bond_value=array_values(array_filter($requestData['bond_commission']));

          $bond_value1=array_values(array_filter($requestData['bond_commissionRenew']));

        foreach ($requestData['insurance_bond_id'] as $key => $value) {  

            

            //print_r($value);



            $insurance_bond_id = $value;

            $bondData = product_bond::where('id', $insurance_bond_id)->first();

            //insurance_bond::where('insurance_id',$requestData['insurance_id'])->delete();

            $insurance_bond = insurance_bond::create(

                [

                    'insurance_id' => $requestData['insurance_id'],

                    'type_of_bond' => $bondData->type_of_bond,

                    'bond_category' => $bondData->bond_category,

                    'bond_state' => $bondData->state,

                    'obilgee_name' => $bondData->obilgee_name,

                    'product_bond_id'=>$insurance_bond_id,

                    'commission_rate' => $bond_value[$key] ?? null,

                    'commission_rate_renew'=>$bond_value1[$key] ?? null,

                ]);

        }

        

        return redirect('Ganesh-Admin/insurance/'.$requestData['insurance_id'].'/edit?tab=3&active=bond')->with('success','Record Added Successfully');

            

    }

public function saveInsuranceHelth(Request $request)

    {

        $requestData = $request->all();

        

        $insurance = DB::table('insurancecompany')->where('id',$requestData['insurance_id'])->first();

        $product_types = explode(',',$insurance->product_type);

        if(!in_array('Helth',$product_types))

        {

            array_push($product_types,'Helth');

            $productTypes = implode(',',$product_types);

            $updateIns = DB::table('insurancecompany')->where('id',$requestData['insurance_id'])->update(['product_type' => $productTypes]);

        }

         //print_r($requestData['insurance_bond_id']);exit;



        $bond_value=array_values(array_filter($requestData['helth_commission']));

          $bond_value1=array_values(array_filter($requestData['helth_commissionRenew']));

        foreach ($requestData['insurance_helth_id'] as $key => $value) {  

            $insurance_helth_id = $value;

            $bondData = DB::table('products')->where('id', $insurance_helth_id)->first();



            $statename=DB::table('product_state_master')->where('product_id',$insurance_helth_id)->first();

            //insurance_bond::where('insurance_id',$requestData['insurance_id'])->delete();

            $insurance_bond = insurance_helth::create(

                [

                    'insurance_id' => $requestData['insurance_id'],

                    'type_of_bond' => 'Helth',

                    'helth_category' => $bondData->product_subtype,

                    'helth_state' => $statename->state_code,

                    'obilgee_name' => $bondData->productname,

                    'product_helth_id'=>$insurance_helth_id,

                    'commission_rate' => $bond_value[$key] ?? null,

                    'commission_rate_renew'=>$bond_value1[$key] ?? null,

                ]);

        }

        

        return redirect('Ganesh-Admin/insurance/'.$requestData['insurance_id'].'/edit?tab=3&active=bond')->with('success','Record Added Successfully');

            

    }

public function saveInsuranceLife(Request $request)

{

        $requestData = $request->all();

        

        $insurance = DB::table('insurancecompany')->where('id',$requestData['insurance_id'])->first();

        $product_types = explode(',',$insurance->product_type);

        if(!in_array('Life',$product_types))

        {

            array_push($product_types,'Life');

            $productTypes = implode(',',$product_types);

            $updateIns = DB::table('insurancecompany')->where('id',$requestData['insurance_id'])->update(['product_type' => $productTypes]);

        }

         //print_r($requestData['insurance_bond_id']);exit;



        $bond_value=array_values(array_filter($requestData['life_commission']));

          $bond_value1=array_values(array_filter($requestData['life_commissionRenew']));

          $bond_value2=array_values(array_filter($requestData['product_name']));

        foreach ($requestData['product_life_id'] as $key => $value) {  

            $insurance_helth_id = $value;

            $bondData = DB::table('products')->where('id', $insurance_helth_id)->first();





            $statename=DB::table('product_state_master')->where('product_id',$insurance_helth_id)->first();

            //insurance_bond::where('insurance_id',$requestData['insurance_id'])->delete();

            $insurance_bond = DB::table('insurance_life')->insert(

                [

                    'insurance_id' => $requestData['insurance_id'],

                    'type_of_bond' => 'Life',

                    'helth_category' => $bondData->product_subtype,

                    'helth_state' => $statename->state_code,

                    'obilgee_name' => $bond_value2[$key] ?? null,

                    'product_helth_id'=>$insurance_helth_id,

                    'commission_rate' => $bond_value[$key] ?? null,

                    'commission_rate_renew'=>$bond_value1[$key] ?? null,

                ]);

        }

        

        return redirect('Ganesh-Admin/insurance/'.$requestData['insurance_id'].'/edit?tab=3&active=helth')->with('success','Record Added Successfully');

        

}



public function saveInsuranceAnnuity(Request $request)

{

        $requestData = $request->all();

        

        $insurance = DB::table('insurancecompany')->where('id',$requestData['insurance_id'])->first();

        $product_types = explode(',',$insurance->product_type);

        if(!in_array('Annuity',$product_types))

        {

            array_push($product_types,'Annuity');

            $productTypes = implode(',',$product_types);

            $updateIns = DB::table('insurancecompany')->where('id',$requestData['insurance_id'])->update(['product_type' => $productTypes]);

        }

         //print_r($requestData['insurance_bond_id']);exit;



        $bond_value=array_values(array_filter($requestData['annuity_commission']));

          $bond_value1=array_values(array_filter($requestData['annuity_commissionRenew']));

          $bond_value2=array_values(array_filter($requestData['product_name']));

        foreach ($requestData['product_annuity_id'] as $key => $value) {  

            $insurance_helth_id = $value;

            $bondData = DB::table('products')->where('id', $insurance_helth_id)->first();





            $statename=DB::table('product_state_master')->where('product_id',$insurance_helth_id)->first();

            //insurance_bond::where('insurance_id',$requestData['insurance_id'])->delete();

            $insurance_bond = DB::table('insurance_annuity')->insert(

                [

                    'insurance_id' => $requestData['insurance_id'],

                    'type_of_bond' => 'Annuity',

                    'helth_category' => $bondData->product_subtype,

                    'helth_state' => $statename->state_code,

                    'obilgee_name' => $bond_value2[$key] ?? null,

                    'product_helth_id'=>$insurance_helth_id,

                    'commission_rate' => $bond_value[$key] ?? null,

                    'commission_rate_renew'=>$bond_value1[$key] ?? null,

                ]);

        }

        

        return redirect('Ganesh-Admin/insurance/'.$requestData['insurance_id'].'/edit?tab=5&active=annuity')->with('success','Record Added Successfully');

        

}

    

    public function deleteInsuranceProduct(Request $request)

    {

//        echo"<pre>";print_r($request->all());die;

        DB::table('insurance_product')->where('insurance_id',$request->insurance_id)

                ->where('product_type',$request->product_type)

                ->where('product_id',$request->product_id)->delete();

        

        return redirect('Ganesh-Admin/insurance/'.$request->insurance_id.'/edit?tab=3&active=commercial')->with('error','Insurance product deleted Successfully');

    }

    public function deleteInsuranceBond(Request $request,$id)

    {

        DB::table('insurance_bond')->where('id',$id)->delete();

        

        return redirect('Ganesh-Admin/insurance/'.$request->insurance_id.'/edit?tab=3&active=bond')->with('error','Insurance bond deleted Successfully');

    }

    public function deleteInsurancehelth(Request $request,$id)

    {

        DB::table('insurance_helth')->where('id',$id)->delete();

        

        return redirect('Ganesh-Admin/insurance/'.$request->insurance_id.'/edit?tab=3&active=helth')->with('error','Insurance Helth deleted Successfully');

    }

    public function deleteInsurancelife(Request $request,$id)

    {

        DB::table('insurance_life')->where('id',$id)->delete();

        

        return redirect('Ganesh-Admin/insurance/'.$request->insurance_id.'/edit?tab=3&active=life')->with('error','Insurance Life deleted Successfully');

    }

    public function deleteInsuranceannuity(Request $request,$id)

    {

        DB::table('insurance_annuity')->where('id',$id)->delete();

        

        return redirect('Ganesh-Admin/insurance/'.$request->insurance_id.'/edit?tab=3&active=annuity')->with('error','Insurance Life deleted Successfully');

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

        $countryCode=Country::where('name','=', $request->input('country_name'))->first();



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



    public function checkproduct(Request $request) {

        $product_id = $request->productId;

        $insurance_name = $request->insuranceId;

        if($insurance_name)

        {

            $insurance_id = DB::table('insurancecompany')->where('company_name',$insurance_name)->where('type','Insurance Company')->first()->id;

        

            $check_count = DB::table('insurance_state_product')->where('product_id',$product_id)->where('insurance_id',$insurance_id)->get();

            return response()->json([

                'count' => count($check_count)

            ]);

        }

        else

        {

            return response()->json([

                'count' => '1'

            ]);

        }

    }

    

    public function updateStateInsuranceProduct(Request $request)

    {

        

        $requestData = $request->all();

    

        // Check if 'state' exists and is not null or empty

        if (!empty($requestData['state'])) {

    

            // If 'state' is an array or a valid string, loop through it

            foreach ((array) $requestData['state'] as $stateCode) {

                // Update existing records or create a new one if it doesn't exist

                insurance_state_product::updateOrCreate(

                    [

                        'insurance_id' => $requestData['insuranceId'],

                        'product_id' => $requestData['product_id'],

                        'state_code' => $stateCode,

                    ],

                    [

                        'productinsurancecompany' => isset($requestData['product_insurance_company']) ? $requestData['product_insurance_company'] : null,

                        'billing' => isset($requestData['product_insurance_company_billing']) ? $requestData['product_insurance_company_billing'] : null,

                        'commission_rate' => isset($requestData['product_insurance_company_commission']) ? $requestData['product_insurance_company_commission'] : null,

                        'product_insurance_company_commisionbasic' => isset($requestData['product_insurance_company_commisionbasic']) ? $requestData['product_insurance_company_commisionbasic'] : null,

                        'updated_at' => now(),

                    ]

                );

            }

        } else {

            // Handle case where 'state' is null or empty

            return redirect()->back()->withErrors(['state' => 'State is required and must not be empty.']);

        }

    

        // Redirect to the "Commercial" tab with a success message

        return redirect('Ganesh-Admin/insurance/' . $requestData['insuranceId'] . '/edit?tab=3&active=commercial')

            ->with('success', 'Record Updated Successfully');

    }

    

    







    public function saveStates(Request $request)

    {

        $validated = $request->validate([

            'productId' => 'required|exists:products,id',

            'states' => 'required|array|min:1',

        ]);

    

        foreach ($validated['states'] as $state) {

            DB::table('insurance_state_product')->updateOrInsert(

                [

                    'product_id' => $validated['productId'],

                    'state_code' => $state,

                ],

                ['updated_at' => now()]

            );

        }

    

        return response()->json(['message' => 'States saved successfully.']);

    }



    public function updateInsCommission(Request $request, $id)

    {

        

        $updaterefe=DB::table('ins_commission_info')->where('id',$id)->first();

        $data =  DB::table('insurancecompany')

            ->where('id',  $updaterefe->commission_insurance_company)

            ->update([

                'thru' => '0',

                'direct' => '1'

            ]);

            DB::table('ins_commission_info')->where('id',$id)->delete();

            // Return success response

            return redirect('Ganesh-Admin/insurance/'.$request->insuranceid.'/edit?tab=11')->with('success','Record Delete Successfully');

        

    }



    public function updateInsCommissionemp(Request $request, $id)

    {

        

        $updaterefe=DB::table('ins_commission_info')->where('id',$id)->first();

        $data =  DB::table('insurancecompany')

            ->where('id',  $updaterefe->commission_insurance_company)

            ->update([

                'thru' => '0',

                'direct' => '1'

            ]);

            DB::table('ins_commission_info')->where('id',$id)->delete();

            // Return success response

            return redirect('employee/insurancecompany/'.$request->insuranceid.'?tab=11')->with('success','Record Delete Successfully');

        

    }



    public function editCommissionInfo(Request $request)

    {

       



        //$statedata =$request->stateoldRepresentbusiness;

       // $statename = implode(',', $statedata);

       $statedata = $request->stateoldRepresentbusiness;



$statename = is_array($statedata)

    ? implode(',', $statedata)

    : $statedata;



        $updaterefe=DB::table('ins_commission_info')->where('id',  $request->businessidupdate)

        ->update([

            'statename' =>  $statename,

            'commission_note'=> $request->commission_notebusibe

        ]);

        return redirect('Ganesh-Admin/insurance/'.$request->insuranceid121111.'/edit?tab=11&active=2')->with('success','Record Update Successfully');

    }

    





    public function addbusinessstate(Request $request)

{

    $insurancecompanyid = $request->insurancecompanyid;



    // Get selected USA and IND states

    $usaStates = $request->input('usa_states', []);

    $indStates = $request->input('ind_states', []);



    // Delete existing records for this insurancecompanyid

    DB::table('business_state')

        ->where('insurancecompanyid', $insurancecompanyid)

        ->delete();



    // Prepare data for insertion

    $data = [];

    foreach ($usaStates as $stateCode) {

        $data[] = ['countrycode' => 'USA', 'statecode' => $stateCode, 'insurancecompanyid' => $insurancecompanyid];

    }



    foreach ($indStates as $stateCode) {

        $data[] = ['countrycode' => 'IND', 'statecode' => $stateCode, 'insurancecompanyid' => $insurancecompanyid];

    }



    // Insert new records into the business_state table

    DB::table('business_state')->insert($data);



    return redirect('Ganesh-Admin/insurance/'.$insurancecompanyid.'/edit?tab=13')->with('success','Statesupdate Successfully');

}



public function getinccomapnyidData(Request $request)

{

    // Validate input parameters

    $request->validate([

        'filename2' => 'required',

        'filename3' => 'required',

        'filename4' => 'nullable',

    ]);



    // Initialize the query

    $query = DB::table('insurancecompany')

        ->where('type', $request->filename2)

        ->where('type_of_insurance_company', $request->filename3);



    // Apply conditions based on filename4

    if ($request->filename4 === 'C') {

        $query->where('typecommercial', 'commercial')

            ->whereNull('typepersonal'); // Ensure typepersonal is NULL

    } elseif ($request->filename4 === 'P') {

        $query->where('typepersonal', 'personal')

            ->whereNull('typecommercial'); // Ensure typecommercial is NULL

    } elseif ($request->filename4 === 'CP') {

        $query->where('typecommercial', 'commercial')

            ->where('typepersonal', 'personal'); // Ensure both fields have values

    }



    // Order by the numeric part of the insurance ID and fetch the first record

    $insuranceIds = $query->orderBy(DB::raw('CAST(SUBSTRING_INDEX(insuranceid, "-", -1) AS UNSIGNED)'), 'desc')->pluck('insuranceid');

    // Get the first record or set the fallback value

    $firstFilename = $insuranceIds->first() ?? 'DMI-ICB-Bo-C-000';



    // Return structured JSON response

    return response()->json([

        'status' => 'success',

        'data' => ['insuranceid' => $firstFilename],

    ]);

}





public function getIdDatainc(Request $request) {



    $fl2 = '';

    if ($request->filename2 == "Insurance Company") {

        $fl2 = "IC";

    } else if ($request->filename2 == "Insurance Company Wholesaler") {

        $fl2 = "ICW";

    } else if ($request->filename2 == "Insurance Company Broker") {

        $fl2 = "ICB";

    }



    $fl3 ='';

    if ($request->filename3 == "Life-Health"){

        $fl3 ="LH";

    } else if ($request->filename3 == "Property-Casualty") {

        $fl3 = "PC";

    } else if ($request->filename3 == "Annuity") {

        $fl3 = "An";

    }else if ($request->filename3 == "Bond") {

        $fl3 = "Bo";

    }



    // Construct `filename5`

    $filename5 = 'DMI-' . $fl2 . '-' . $fl3 . '-' . $request->filename4 . '-' . $request->filename5;

 

    // Initialize the query

    $query = DB::table('insurancecompany')

        ->where('insuranceid', $filename5)

        ->where('type', $request->filename2)

        ->where('type_of_insurance_company', $request->filename3);



    // Add conditions based on filename4

    if ($request->filename4 == 'C') {

        $query->where('typecommercial', 'commercial');

    } elseif ($request->filename4 == 'P') {

        $query->where('typepersonal', 'personal');

    }elseif ($request->filename4 == 'CP') {

        $query->where('typepersonal', 'personal')->where('typecommercial', 'commercial');

    }



    // Execute the query and count the results

    $record = $query->count();



    // Return the result

    return $record > 0 ? '1' : '0';

}





public function getinsurancecom(Request $request)

{

    // Retrieve parameters from the request

    $typeinc = $request->typeinc;

    $typeof_inc_cmp_values = array_filter(explode(',', $request->typeof_inc_cmp)); 

    $sub_type_of_inc_cmp_values = array_filter(explode(',', $request->sub_type_of_inc_cmp));



    // Initialize the query

    $query = DB::table('insurancecompany')->whereIn('type', ['Insurance Company', 'Insurance Company Wholesaler']);



    // Apply typeinc condition: commercial or personal type

    if ($typeinc == "Commercial") {

        $query->where('typecommercial', 'commercial');

    } else {

        $query->where('typepersonal', 'personal');

    }



    // Add conditions for type_of_insurance_company

    if (!empty($typeof_inc_cmp_values)) {



            $query->whereIn('type_of_insurance_company', $typeof_inc_cmp_values);

        

    }



    // Add conditions for sub_type_of_insurance_company

    if (!empty($sub_type_of_inc_cmp_values)) {



            $query->whereIn('sub_type_of_insurance_company', $sub_type_of_inc_cmp_values);

       

    }



    // Fetch results

    $companies = $query->orderBy('company_name', 'asc')->get();

    // Return the results as a JSON response

    return response()->json([

        'companies' => $companies

    ]);

}

   

}

