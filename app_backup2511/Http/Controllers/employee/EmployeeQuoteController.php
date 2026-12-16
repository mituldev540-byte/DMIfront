<?php



namespace App\Http\Controllers\employee;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\quote_admin;

use App\Models\product_bond;

use App\Models\customer;

use App\Models\insurancequote_admin;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\DB;



class EmployeeQuoteController extends Controller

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

        $bond = quote_admin::orderBy('quot_id', 'asc')->get();
       $bondlist = product_bond::orderBy('created_at', 'desc')->get();
        return view('/employee/quote/quote',compact(['bond','bondlist']));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        $bondlist = product_bond::All();

        $industries = DB::table('industries_master')->orderby('name', 'asc')->get();

        $wccodes = DB::table('tbl_wccode')->get();

        $usa_states = DB::table('ins_states_licensed')->where('country','USA')->select('state')->get()->toArray();

        $ind_states = DB::table('ins_states_licensed')->where('country','IND')->select('state')->get()->toArray();

        $allowed_usa_states = array();

        $allowed_ind_states = array();

        foreach($usa_states as $state)

        {

            array_push($allowed_usa_states,$state->state);

        }

        foreach($ind_states as $state)

        {

            array_push($allowed_ind_states,$state->state);

        }

        $typesofbonds = DB::table('insurance_bond')->distinct()->pluck('type_of_bond')->toArray();

        return view('/employee/quote/create',compact(['bondlist','industries','wccodes','allowed_usa_states','allowed_ind_states','typesofbonds']));

    }



    public function getproductt(Request $request)

    {

        $data = DB::table('products')->where('industry_id',$request->type_of_industry)->get();

        $st1=array(

            '<option value="">Type of Insurance</option>'

        );

        foreach($data as $st)

        {

            $st1[]="<option value='".$st->productname."'>".$st->productname."</option>";

        }

        return response()->json($st1);

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

     public function store(Request $request)
     {
          //echo "<pre>";print_r($_POST);die;
             /* exit(); */
 
         $insurance = new quote_admin;     
 
         
 
         $typecode = 'B';
 
         if($insurance->insurance_type == 'Residential')
 
         {
 
             $type = 'P';
 
         }
 
         $countrycode = 'USA';
 
         if($insurance->cont_country == 'IND')
 
         {
 
             $countrycode = 'IND';
 
         }
 
         $lastquot_id = DB::table('quote_admin')->select('quot_id')->orderby('id','DESC')->first();
 
         $quote_id = '000001';
 
         if($lastquot_id)
 
         {
 
             $quot_id = $lastquot_id->quot_id;
 
             $quot_id_digit_array = explode('-',$quot_id);
 
             $quote_id = isset($quot_id_digit_array[5]) ? $quot_id_digit_array[5] + '000001' : '000001';
 
 
         }
 
         $next_id = str_pad($quote_id, 6, '0', STR_PAD_LEFT);
 
         $insurance->quot_id = 'DMI-'.$typecode.'-Q-'.$countrycode.'-GA-'.$next_id;
 
         $insurance->insurance_type= $request->insurance_type;
 
         if($request->insurance_type == 'Commercial')
 
         {
 
             $insurance->type_of_industry= $request->type_of_industry_commercial;
 
         }
 
         else
 
         {
 
             $insurance->type_of_industry= $request->type_of_industry_personal;
 
         }
 
         $insurance->type_of_insurance= $request->type_of_insurance;
 
         $insurance->client_name= $request->client_name;
 
         $insurance->clientStatus= $request->clientStatus;
 
         $insurance->company_name = $request->company_name;
 
         $insurance->business_name = $request->dba_name;
 
         $insurance->type = 'Insurance';
 
         $insurance->cont_telephone_number1= $request->cont_telephone_number1;
 
         
 
         $insurance->cont_telephone_number2= $request->cont_telephone_number2;
 
         $insurance->cont_telephone_type1= $request->cont_telephone_type1;
 
         $insurance->cont_telephone_type2= $request->cont_telephone_type2;
 
         $insurance->cont_telephone_ext1= $request->cont_telephone_ext1;
 
         $insurance->cont_telephone_ext2= $request->cont_telephone_ext2;
 
         $insurance->cont_address= $request->cont_address;
 
         $insurance->cont_country= $request->cont_country;
 
         $insurance->cont_city= $request->cont_city;
 
         $insurance->cont_state= $request->cont_state;
 
         $insurance->cont_zip= $request->cont_zip;
 
         $insurance->business_email= $request->business_email;
 
         $insurance->contact_name= $request->contact_typename.' '.$request->contact_fname.' '.$request->contact_lname;
 
         $insurance->cont_mobile= $request->cont_mobile;
 
         $insurance->cont_mobile_type= $request->cont_mobile_type;
 
         $insurance->cont_mobile_ext= $request->cont_mobile_ext;
 
         $insurance->sameasbusiness= $request->sameasbusiness;
 
         $insurance->email= $request->email;
 
         $insurance->effective_date = $request->effective_date;
 
         $insurance->form_name = $request->form_name; 
 
         $insurance->selected_forms = implode(',', array_values($request->selected_forms));
         
         $insurance->insurance_company = $request->insurance_company;
 
         $insurance->description = $request->description;
 
         $insurance->renewalduedate = $request->renewalduedate;
 
         $insurance->renewal_expiry_date = $request->renewal_expiry_date;
 
         $insurance->due_expiry_date = $request->due_expiry_date;
 
         $insurance->remarks = $request->remarks;
 
         $insurance->status = ($request->action == 'send') ? 2 : 0;
 
         $insurance->save();
 
         $quoteId = $insurance->id;
 
         $individuals_state = $request->individuals_state;
 
         $individuals_loc = $request->individuals_loc;
 
         $individuals_name = $request->individuals_name;
 
         $individuals_dob = $request->individuals_dob;
 
         $individuals_title = $request->individuals_title;
 
         $individuals_ownership = $request->individuals_ownership;
 
         $individuals_duties = $request->individuals_duties;
 
         $individuals_incexc = $request->individuals_incexc;
 
         $individuals_classcode = $request->individuals_classcode;
 
         $individuals_remuneration = $request->individuals_remuneration;
 
         
 
         if(count($individuals_name))
 
         {
 
             foreach($individuals_name as $key=>$val)
 
             {
 
                 $data = array(
                     'quote_id' => $quoteId,
 
                     'state' => isset($individuals_state[$key]) ? $individuals_state[$key] : null,
 
                     'loc' => isset($individuals_loc[$key]) ? $individuals_loc[$key] : null,
 
                     'name' => $val,
 
                     'title_relationship' => isset($individuals_title[$key]) ? $individuals_title[$key] : null,
 
                     'ownership' => isset($individuals_ownership[$key]) ? $individuals_ownership[$key] : null,
 
                     'duties' => isset($individuals_duties[$key]) ? $individuals_duties[$key] : null,
 
                     'inc_exc' => isset($individuals_incexc[$key]) ? $individuals_incexc[$key] : null,
 
                     'renumeration_payroll' => isset($individuals_remuneration[$key]) ? $individuals_remuneration[$key] : null,
                 );
 
 
 
                 if($individuals_dob[$key])
 
                 {
 
                     $data['date_of_birth'] = date('Y-m-d',strtotime($individuals_dob[$key]));
 
                 }
 
 
 
                 if($individuals_incexc[$key] == 'INC')
 
                 {
 
                     $data['classcode'] = $individuals_classcode[$key];
 
                 }
 
 
 
                 DB::table('tbl_individuals_incexc')->insert($data);
 
             }
 
         }
 
         if ($request->action == 'send') {
             $data11 = [
                 'company_name' => $request->company_name,
                 'fav_language' => $request->fav_language,
                 'description' => $request->description, 
                 'effective_date' => $request->effective_date,
                 'form_name' => $request->form_name,
                 
             ];
         
             // Fetch insurance company email
             $insurance_email = DB::table('insurancecompany')
                 ->select('email')
                 ->where('company_name', '=', $request->insurance_company)
                 ->first();
         
             $ee_email = isset($insurance_email->email) && $insurance_email->email != '' ? $insurance_email->email : '';
         
             if ($ee_email != '') {
                 // Render email view with data
                 $email_content = view('Memployee.send_give_to_client_desc', ['emailData' => $data11])->render();
         
                 $data_email = [
                     'message' => $email_content,
                     'company_name' => 'Do My Insurance',
                     'from' => 'vijay@domyinsurance.com',
                 ];
         
                 // Send email
                 Mail::send([], [], function ($message) use ($data_email, $ee_email) {
                     $message->to($ee_email)
                         ->from($data_email['from'], $data_email['company_name'])
                         ->subject('Welcome To Do My Insurance')
                         ->setBody($data_email['message'], 'text/html');
                 });
         
                 return redirect('/employee/employeequote')->with('success', 'Quote Added and Email Sent Successfully');
             } else {
                 return redirect('/employee/employeequote')->with('error', 'No email found for the selected company');
             }
         }

         return redirect('/employee/employeequote')->with('success', 'Successfully Add Quote');
    }

    public function storebond(Request $request)
    {
      
         /* echo "<pre>";print_r($_POST);die;

            exit(); */
       
        $insurance = new quote_admin;     
        $typecode = 'B';

        if($insurance->insurance_type == 'Residential')

        {

            $type = 'P';

        }

        $countrycode = 'USA';

        if($insurance->cont_country == 'IND')

        {

            $countrycode = 'IND';

        }
        $lastquot_id = DB::table('quote_admin')->select('quot_id')->orderBy('id', 'DESC')->first();
        $quote_id = '000001';
        
        if ($lastquot_id) {
            $quot_id = $lastquot_id->quot_id;
            $quot_id_digit_array = explode('-', $quot_id);
        
            if (count($quot_id_digit_array) >= 6) {
                $quote_id = (int)$quot_id_digit_array[5] + 1;
            } else {
                // Handle the case where the array doesn't have at least 6 elements.
                // You may want to set a default value or handle it as needed.
            }
        }
        
        $next_id = str_pad($quote_id, 6, '0', STR_PAD_LEFT);
        
        $insurance->quot_id = 'DMI-' . $typecode . '-Q-' . $countrycode . '-GA-' . $next_id;

        $insurance->insurance_type= $request->insurance_type_bond;

        if($request->insurance_type_bond == 'Commercial')

        {

            $insurance->type_of_industry= $request->type_of_industry_bond;

        }

        else

        {

            $insurance->type_of_industry= $request->type_of_industry_personal;

        }

        $insurance->type_of_insurance= $request->type_of_insurance_bond;
        $insurance->company_name = $request->company_name_bond;

        $insurance->business_name = $request->dba_name_bond;

        $insurance->cont_telephone_number1= $request->cont_telephone_number1;

        $insurance->state_name = $request->insurance_type_statebond;

        $insurance->cont_telephone_number2= $request->cont_telephone_number2_bond;

        $insurance->cont_telephone_type1= $request->cont_telephone_type1_bond;

        $insurance->client_name= $request->client_namebond;

        $insurance->companylist = implode(',', $request->companylist);

        $insurance->businesstype = is_array($request->businesstype)
                                    ? implode(',', $request->businesstype)
                                    : $request->businesstype;

        $insurance->clientStatus= $request->clientStatusbond;

        $insurance->cont_telephone_type2= $request->cont_telephone_type2_bond;

        $insurance->cont_telephone_ext1= $request->cont_telephone_ext1_bond;

        $insurance->cont_telephone_ext2= $request->cont_telephone_ext2;

        $insurance->cont_address= $request->cont_address_bond;

        $insurance->cont_country= $request->cont_country_bond;

        $insurance->cont_fax= $request->cont_fax;

        $insurance->type='Bond';

        $insurance->cont_city= $request->cont_city_bond;

        $insurance->cont_state= $request->cont_state_bond;

        $insurance->cont_zip= $request->cont_zip_bond;

        $insurance->business_email= $request->business_email_bond;

        $insurance->contact_name= $request->contact_typename_bond.' '.$request->contact_fname_bond.' '.$request->contact_lname_bond;

        $insurance->cont_mobile= $request->cont_mobile_bond;

        $insurance->cont_mobile_type= $request->cont_mobile_type_bond;

        $insurance->cont_mobile_ext= $request->cont_mobile_ext_bond;

        $insurance->sameasbusiness= $request->sameasbusiness;

        $insurance->email= $request->email_bond;

        $insurance->effective_date = $request->effective_date;

        $insurance->form_name = $request->form_name;

        $insurance->renewalduedate = $request->renewalduedate;

        $insurance->renewal_expiry_date = $request->renewal_expiry_date;

        $insurance->due_expiry_date = $request->due_expiry_date;

        $insurance->type_of_bond = $request->Type_of_Bond;

        $insurance->obilgee_city = $request->obilgee_city;

        $insurance->obilgee_state = $request->obilgee_state;

        $insurance->obilgee_zip = $request->obilgee_zip;
        $insurance->obilgee_address = $request->sameasbusinessadd;
        
        $insurance->amount = $request->amount;
        $insurance->obilgee = $request->Obligee;
        $insurance->info_yearwith_bond = $request->info_yearwith_bond;
        $insurance->individule = $request->individule;
        $insurance->partnership = $request->partnership;
        $insurance->corporation = $request->corporation;
        $insurance->s_crop = $request->s_crop;
        $insurance->llp = $request->llp;
        $insurance->data_business_date1 = $request->data_business_date1;
        $insurance->outstanding = $request->outstanding;
        $insurance->lawsuits_or_judgments = $request->lawsuits_or_judgments;
        $insurance->lawsuits_or_judgments1 = $request->lawsuits_or_judgments1;
        $insurance->business_or_declared = $request->business_or_declared;
        $insurance->license_or_bond_cancelled = $request->license_or_bond_cancelled;
        $insurance->Obligee_address1 = $request->Obligee_address1;
        $insurance->obligee_address2 = $request->obligee_address2;
        $insurance->type_of_insurance_bond = $request->type_of_industry_commercial_bond;
        $insurance->remarks = $request->remarks;


        $insurance->bankname = $request->bankname;
        $insurance->bankaddress = $request->bankaddress;
        $insurance->bankcontact	= $request->bankcontact;	
		$insurance->contactphone = $request->contactphone;		
		$insurance->yearwithbank = $request->yearwithbank;		
		$insurance->creditline	= $request->creditline;	
		$insurance->priorsurety	= $request->priorsurety;	
		$insurance->nameowner	= $request->nameowner;	
		$insurance->ssnowner	= $request->ssnowner;	
		$insurance->emailowner	= $request->emailowner;	
		$insurance->dobowner	= $request->dobowner;	
		$insurance->ownrent		= $request->ownrent;
		$insurance->addressowner = $request->addressowner;		
		$insurance->cityowner	= $request->cityowner;	
		$insurance->stateowner	= $request->stateowner;	
		$insurance->zipowner	= $request->zipowner;	
		$insurance->phoneowner	= $request->phoneowner;	
		$insurance->spouseowner	= $request->spouseowner;	
		$insurance->networth	= $request->networth;	
		$insurance->ownership	= $request->ownership;	
		$insurance->expindustry	= $request->expindustry;	
		$insurance->finname		= $request->finname;
		$insurance->findate		= $request->findate;
		$insurance->cashonhand	= $request->cashonhand;	
		$insurance->accpay		= $request->accpay;
		$insurance->saveacc		= $request->saveacc;
		$insurance->notepay		= $request->notepay;
		$insurance->iraacc		= $request->iraacc;
		$insurance->notepayother = $request->notepayother;		
		$insurance->receivable	= $request->receivable;	
		$insurance->insacc		= $request->insacc;
		$insurance->lifeins		= $request->lifeins;
		$insurance->loanlife	= $request->loanlife;	
		$insurance->stcbnd		= $request->stcbnd;
		$insurance->untax		= $request->untax;
		$insurance->homestd		= $request->homestd;
		$insurance->morstd		= $request->morstd;
		$insurance->invmnt		= $request->invmnt;
		$insurance->mrgivst		= $request->mrgivst;
		$insurance->autosss		= $request->autosss;
		$insurance->olibts		= $request->olibts;
		$insurance->opp		= $request->opp;
		$insurance->tl		= $request->tl;
		$insurance->oa		= $request->oa;
		$insurance->nw      = $request->nw;
        $insurance->save();

        return redirect('/employee/employeequote')->with('success','Successfully Add Quote');    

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



    public function getquote(Request $request)

    {  

      $data = insurancequote_admin::select('bondtype','bondname','id')->where('bondtype',$request->id)->take(100)->get();

        return response()->json($data);  

    }





    /**

     * Show the form for editing the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response 

     */

    public function edit($id)

    {

        $bond = quote_admin::where('id',$id)->first();

        $bd =$bond->insurance_type;

        $wccodes = DB::table('tbl_wccode')->get();

        $bondlist = insurancequote_admin::where('bondtype',$bd)->get(); 

        $industries = DB::table('industries_master')->orderby('name' , 'asc')->get();

        $individuals = DB::table('tbl_individuals_incexc')->where('quote_id',$id)->get();

        $usa_states = DB::table('ins_states_licensed')->where('country','USA')->select('state')->get()->toArray();

        $ind_states = DB::table('ins_states_licensed')->where('country','IND')->select('state')->get()->toArray();

        $allowed_usa_states = array();

        $allowed_ind_states = array();

        foreach($usa_states as $state)

        {

            array_push($allowed_usa_states,$state->state);

        }

        foreach($ind_states as $state)

        {

            array_push($allowed_ind_states,$state->state);

        }

        return view('/employee/quote/edit',compact(['bond','bondlist','industries','individuals','wccodes','allowed_usa_states','allowed_ind_states']));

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
        //  dd($request->all());
        //  exit(); 
 
         $insurance= quote_admin::find($id);
 
         $insurance->insurance_type= $request->insurance_type;
 
         if($request->insurance_type == 'Commercial')
         {
             $insurance->type_of_industry= $request->type_of_industry_commercial;
         }
         else
         {
             $insurance->type_of_industry= $request->type_of_industry_personal;
         }
 
         $insurance->type_of_insurance= $request->type_of_insurance;

        $insurance->type_of_insurance_bond = $request->type_of_insurance_bond;

        $insurance->company_name = $request->company_name;

        $insurance->business_name = $request->dba_name;

        $insurance->client= $request->client;

        $insurance->cont_fax= $request->cont_fax;

       
        $insurance->companylist = implode(',', (array) $request->companylist);
        $insurance->businesstype = is_array($request->businesstype)
                                    ? implode(',', $request->businesstype)
                                    : $request->businesstype;

        $insurance->cont_telephone_number1= $request->cont_telephone_number1;

        $insurance->cont_telephone_number2= $request->cont_telephone_number2;

        $insurance->cont_telephone_type1= $request->cont_telephone_type1;

        $insurance->cont_telephone_type2= $request->cont_telephone_type2;

        $insurance->cont_telephone_ext1= $request->cont_telephone_ext1;

        $insurance->cont_telephone_ext2= $request->cont_telephone_ext2;

        $insurance->cont_address= $request->cont_address;

        $insurance->cont_country= $request->cont_country;

        $insurance->cont_city= $request->cont_city;

        $insurance->cont_state= $request->cont_state;

        $insurance->cont_zip= $request->cont_zip;

        $insurance->business_email= $request->business_email;

        $insurance->contact_name= $request->contact_typename.' '.$request->contact_fname.' '.$request->contact_lname;

        $insurance->cont_mobile= $request->cont_mobile;

        $insurance->cont_mobile_type= $request->cont_mobile_type;

        $insurance->cont_mobile_ext= $request->cont_mobile_ext;

        $insurance->sameasbusiness= $request->sameasbusiness;

        $insurance->email= $request->cont_email;

        $insurance->status = $request->status;

        $insurance->effective_date = $request->effective_date;

        $insurance->form_name = $request->form_name;

        $insurance->renewalduedate = $request->renewalduedate;

        $insurance->renewal_expiry_date = $request->renewal_expiry_date;

        $insurance->due_expiry_date = $request->due_expiry_date;

        $insurance->obilgee_city = $request->obilgee_city;

        $insurance->obilgee_state = $request->obilgee_state;

        $insurance->obilgee_zip = $request->obilgee_zip;
        $insurance->obilgee_address = $request->sameasbusinessadd;
        
        $insurance->amount = $request->amount;
        $insurance->obilgee = $request->Obligee;
        $insurance->info_yearwith_bond = $request->info_yearwith_bond;
        $insurance->individule = $request->individule;
        $insurance->partnership = $request->partnership;
        $insurance->corporation = $request->corporation;
        $insurance->s_crop = $request->s_crop;
        $insurance->llp = $request->llp;
        $insurance->data_business_date1 = $request->data_business_date1;
        $insurance->lawsuits_or_judgments = $request->lawsuits_or_judgments;
        $insurance->lawsuits_or_judgments1 = $request->lawsuits_or_judgments1;
        $insurance->business_or_declared = $request->business_or_declared;
        $insurance->license_or_bond_cancelled = $request->license_or_bond_cancelled;
        $insurance->Obligee_address1 = $request->Obligee_address1;
        $insurance->obligee_address2 = $request->obligee_address2;
        $insurance->type_of_insurance_bond = $request->type_of_industry_commercial_bond;
        $insurance->remarks = $request->remarks;

        $insurance->client_name = $request->client_name;
        $insurance->clientStatus = $request->clientStatus;
        $insurance->state_name = $request->insurance_type_state;

        $insurance->bankname = $request->bankname;
        $insurance->bankaddress = $request->bankaddress;
        $insurance->bankcontact	= $request->bankcontact;	
		$insurance->contactphone = $request->contactphone;		
		$insurance->yearwithbank = $request->yearwithbank;		
		$insurance->creditline	= $request->creditline;	
		$insurance->priorsurety	= $request->priorsurety;	
		$insurance->nameowner	= $request->nameowner;	
		$insurance->ssnowner	= $request->ssnowner;	
		$insurance->emailowner	= $request->emailowner;	
		$insurance->dobowner	= $request->dobowner;	
		$insurance->ownrent		= $request->ownrent;
		$insurance->addressowner = $request->addressowner;		
		$insurance->cityowner	= $request->cityowner;	
		$insurance->stateowner	= $request->stateowner;	
		$insurance->zipowner	= $request->zipowner;	
		$insurance->phoneowner	= $request->phoneowner;	
		$insurance->spouseowner	= $request->spouseowner;	
		$insurance->networth	= $request->networth;	
		$insurance->ownership	= $request->ownership;	
		$insurance->expindustry	= $request->expindustry;	
		$insurance->finname		= $request->finname;
		$insurance->findate		= $request->findate;
		$insurance->cashonhand	= $request->cashonhand;	
		$insurance->accpay		= $request->accpay;
		$insurance->saveacc		= $request->saveacc;
		$insurance->notepay		= $request->notepay;
		$insurance->iraacc		= $request->iraacc;
		$insurance->notepayother = $request->notepayother;		
		$insurance->receivable	= $request->receivable;	
		$insurance->insacc		= $request->insacc;
		$insurance->lifeins		= $request->lifeins;
		$insurance->loanlife	= $request->loanlife;	
		$insurance->stcbnd		= $request->stcbnd;
		$insurance->untax		= $request->untax;
		$insurance->homestd		= $request->homestd;
		$insurance->morstd		= $request->morstd;
		$insurance->invmnt		= $request->invmnt;
		$insurance->mrgivst		= $request->mrgivst;
		$insurance->autosss		= $request->autosss;
		$insurance->olibts		= $request->olibts;
		$insurance->opp		= $request->opp;
		$insurance->tl		= $request->tl;
		$insurance->oa		= $request->oa;
		$insurance->nw      = $request->nw;
 
         //form 125
 
         $form = DB::table('forms')->where('name', $request->form_name)->first();
         $policy =  DB::table('cust_commricial_ind')->where('ind_name',$request->type_of_insurance)->first();
         $policyId = DB::table('commercial_industry')->where('comm_id',$policy->id)->orderby('id','desc')->first();
         $agent = DB::table('agents')->where('id',$policyId->agent)->first();
         $customers = DB::table('customers')->where('id',$request->clientname)->first();
         $agentcontact = DB::table('agent_contact_info')->where('agent_id',$policyId->agent)->first();
         $policyone = DB::table('commercial_industry')->where('comm_id',$policy->id)->first();
         $policytwo = DB::table('commercial_industry')->where('comm_id',$policy->id)->skip(1)->first();
         $policythree = DB::table('commercial_industry')->where('comm_id',$policy->id)->skip(2)->first();
 
         $numone = $policyone->policy_number;
         $numtwo = $policytwo->policy_number;
         $numthree = $policythree->policy_number;
         $companyname = $agent->company_name;
         $agentid = $agent->agent_id;
         $contactname = $agent->fname.' '.$agent->mname.' '.$agent->lname;
         $phoneno = $agent->basic_telephone1;
         $faxno = $agent->basic_fax;
         $email = $agent->basic_email;
 
         $insurance->linesofbusiness = $request->linesofbusiness;  
         $insurance->billingplan = $request->billingplan;
         $insurance->paymentplan = $request->paymentplan;
         $insurance->natureofbusiness = $request->natureofbusiness;
         $insurance->interest = $request->interest;
         $insurance->citulimit = $request->citulimit;
         $insurance->fulltimeempl = $request->fulltimeempl;
         $insurance->parttimrempl = $request->parttimrempl;
         $insurance->annualrevenue = $request->annualrevenue;
         $insurance->occupiedarea = $request->occupiedarea;
         $insurance->opentopublica = $request->opentopublica;
         $insurance->totalbuidinga = $request->totalbuidinga;
         $insurance->anyarealeasedtoother = $request->anyarealeasedtoother;
         $insurance->additionalinterest = $request->additionalinterest;
         $insurance->losehistory = $request->losehistory;
         $insurance->parentcompany = $request->parentcompany;
         $insurance->prelationdescription = $request->prelationdescription;
         $insurance->powne = $request->powne;
         $insurance->subsidiarycompany = $request->subsidiarycompany;
         $insurance->BRELATIONSHIPDESCRIPTION = $request->BRELATIONSHIPDESCRIPTION;
         $insurance->BOWNED = $request->BOWNED;
         $insurance->FORMALSAFETY = $request->FORMALSAFETY;
         $insurance->ANYEXPOSURETOFLAMMABLES = $request->ANYEXPOSURETOFLAMMABLES;
         $insurance->LINEOFBUSINESS = $request->LINEOFBUSINESS;
         $insurance->POLICYNUMBER = $request->POLICYNUMBER;
         $insurance->POLICYORCOVERAGE = $request->POLICYORCOVERAGE;
         $insurance->anypastlosses = $request->anypastlosses;
         $insurance->propertyinsurance = $request->propertyinsurance;
         $insurance->OCCURDATE = $request->OCCURDATE;
         $insurance->EXPLANATION = $request->EXPLANATION;
         $insurance->RESOLUTION = $request->RESOLUTION;
         $insurance->RESOLVEDATE = $request->RESOLVEDATE;
         $insurance->OCCURDATEF = $request->OCCURDATEF;
         $insurance->EXPLANATIONF = $request->EXPLANATIONF;
         $insurance->RESOLUTIONF = $request->RESOLUTIONF;
         $insurance->RESOLVEDATEF = $request->RESOLVEDATEF;
         $insurance->OCCURDATEJ = $request->OCCURDATEJ;
         $insurance->EXPLANATIONJ = $request->EXPLANATIONJ;
         $insurance->RESOLUTIONJ = $request->RESOLUTIONJ;
         $insurance->RESOLVEDATEJ = $request->RESOLVEDATEJ;
         $insurance->hasbusiness = $request->hasbusiness;
         $insurance->anyforeignopersttons = $request->anyforeignopersttons;
         $insurance->doesapplicant = $request->doesapplicant;
         $insurance->doesapplicantol = $request->doesapplicantol;
         $insurance->doesapplicantoo = $request->doesapplicantoo;
         $insurance->occurancedateone = $request->occurancedateone;
         $insurance->occurancedatetwo = $request->occurancedatetwo;
         $insurance->occurancedatethree = $request->occurancedatethree;
         $insurance->lineone = $request->lineone;
         $insurance->linetwo = $request->linetwo;
         $insurance->linethree = $request->linethree;
         $insurance->occurateclaimone = $request->occurateclaimone;
         $insurance->occurateclaimtwo = $request->occurateclaimtwo;
         $insurance->occurateclaimthree = $request->occurateclaimthree;
         $insurance->dateofone = $request->dateofone;
         $insurance->dateoftwo = $request->dateoftwo;
         $insurance->dateofthree = $request->dateofthree;
         $insurance->amountpaidone = $request->amountpaidone;
         $insurance->amountpaidtwo = $request->amountpaidtwo;
         $insurance->amountpaidthree = $request->amountpaidthree;
         $insurance->amountresone = $request->amountresone;
         $insurance->amountrestwo = $request->amountrestwo;
         $insurance->amountresthree = $request->amountresthree;
         $insurance->subrogone = $request->subrogone;
         $insurance->subrogtwo = $request->subrogtwo;
         $insurance->subrogthree = $request->subrogthree;
         $insurance->claimopenone = $request->claimopenone;
         $insurance->claimopentwo = $request->claimopentwo;
         $insurance->claimopenthree = $request->claimopenthree;
         $agentsname = $request->products;
         $pr = $request->products;
         $pr = $request->products;
         $pr = $request->products;
         $today = date("m/d/Y");
 
          // Decode and save the Signature image
     if (preg_match('/^data:image\/(\w+);base64,/', $request->signature, $matches)) {
         $signatureImageData = base64_decode(substr($request->signature, strpos($request->signature, ',') + 1));
         $extension = $matches[1]; 
         $filename = 'signature_' . time() . '.' . $extension;
         $path = public_path('signature');
 
         if (!file_exists($path)) {
             mkdir($path, 0755, true);
         }
 
         file_put_contents($path . '/' . $filename, $signatureImageData);
         $signPath = public_path('signature/' . $filename);
     } else {
         $signPath = null;
     }
 
     // Decode and save the App Signature image
     if (preg_match('/^data:image\/(\w+);base64,/', $request->appsignature, $appmatches)) {
         $appsignatureImageData = base64_decode(substr($request->appsignature, strpos($request->appsignature, ',') + 1));
         $appextension = $appmatches[1]; 
         $appfilename = 'appsignature_' . time() . '.' . $appextension;
         $apppath = public_path('appsignature');
 
         if (!file_exists($apppath)) {
             mkdir($apppath, 0755, true);
         }
 
         file_put_contents($apppath . '/' . $appfilename, $appsignatureImageData);
         $appsignPath = public_path('appsignature/' . $appfilename);
     } else {
         $appsignPath = null;
     }
        
         /* form 126 pdf data */
 
         $pr = $request->products;
         $gl = $request->generalaggegate;
         $ad = $request->advertising;
         $oc = $request->occurrence;
         $md = $request->medical;
         $cr = $request->coverages;
         $de = $request->deductibles;
         $dm = $request->damage;
         $emp = $request->employee;
         $it = $request->interested;
         $add = $request->address;
         $gr1 = $request->general1;
         $gr2 = $request->general2;
         $gr3 = $request->general3;
         $gr4 = $request->general4;
         $gr5 = $request->general5;
         $gr6 = $request->general6;
         $gr7 = $request->general7;
         $gr8 = $request->general8;
         $gr9 = $request->general9;
         $gr10 = $request->general10;
         $gr11 = $request->general11;
         $gr12 = $request->general12;
         $gr13 = $request->general13;
         $gr14 = $request->general14;
         $gr15 = $request->general15;
         $gr16 = $request->general16;
         $gr17 = $request->general17;
         $gr18 = $request->general18;
         $gr19 = $request->general19;
         $gr20 = $request->general20;
         $gr21 = $request->general21;
         $fl = $request->fulltimess;
         $prt = $request->parttimess;
         $pre = $request->premises;
         $ppr = $request->pproducts;
         $ot = $request->other;
         $rs = $request->restrictions;
         $lc = $request->location;
         $bl = $request->building;
         $itc = $request->itemclass;
         $itm = $request->itemss;
 
         $loc = $request->loc;
         $loc1 = $request->loc1;
         $loc2 = $request->loc2;
         $haz = $request->haz;
         $haz1 = $request->haz1;
         $haz2 = $request->haz2;
         $classification = $request->classification;
         $classification1 = $request->classification1;
         $classification2 = $request->classification2;
         $classcode = $request->classcode;
         $classcode1 = $request->classcode1;
         $classcode2 = $request->classcode2;
         $premiumbasis = $request->premiumbasis;
         $premiumbasis1 = $request->premiumbasis1;
         $premiumbasis2 = $request->premiumbasis2;
         $exposure = $request->exposure;
         $exposure1 = $request->exposure1;
         $exposure2 = $request->exposure2;
         $terr = $request->terr;
         $terr1 = $request->terr1;
         $terr2 = $request->terr2;
         $premops = $request->premops;
         $premops1 = $request->premops1;
         $premops2 = $request->premops2;
         $scproducts = $request->scproducts;
         $scproducts1 = $request->scproducts1;
         $scproducts2 = $request->scproducts2;
         $ppremops = $request->ppremops;
         $ppremops1 = $request->ppremops1;
         $ppremops2 = $request->ppremops2;
         $spcproducts = $request->spcproducts;
         $spcproducts1 = $request->spcproducts1;
         $spcproducts2 = $request->spcproducts2;
         $limit = $request->limit;
         $tm = $request->itme;
 
         /* form 140 */
         $fpremises = $request->fpremises;
         $street = $request->street;
         $fbuilding = $request->fbuilding;
         $bdescription = $request->bdescription;
         $sbinsurance = $request->sbinsurance;
         $famount = $request->famount;
         $coins = $request->coins;
         $valuation = $request->valuation;
         $causeloss = $request->causeloss;
         $inflation = $request->inflation;
         $ded = $request->ded;
         $blkt = $request->blkt;
         $fcondition = $request->fcondition;
         $fbusines = $request->fbusines;
         $fcoverage = $request->fcoverage;
         $pdescription = $request->pdescription;
         $flimit = $request->flimit;
         $deductible = $request->deductible;
         $refrig = $request->refrig;
         $breakdown = $request->breakdown;
         $sinkhole = $request->sinkhole;
         $propertys = $request->propertys;
         $fside = $request->fside;
         $fconstruction = $request->fconstruction;
         $fdistance = $request->fdistance;
         $fdistance1 = $request->fdistance1;
         $fdistric = $request->fdistric;
         $fnumber = $request->fnumber;
         $fprot = $request->fprot;
         $stories = $request->stories;
         $fbasm = $request->fbasm;
         $fbuilt = $request->fbuilt;
         $ftotal = $request->ftotal;
         $fbldg = $request->fbldg;
         $ftaxcode = $request->ftaxcode;
         $froof = $request->froof;
         $fother = $request->fother;
         $haz2 = $request->haz2;
         $fwind = $request->fwind;
         $fboiler = $request->fboiler;
         $fboiler1 = $request->fboiler1;
         $fprimary = $request->fprimary;
         $finsurance = $request->finsurance;
         $fsecondary = $request->fsecondary;
         $fplaced = $request->fplaced;
         $fright = $request->fright;
         $fexposure = $request->fexposure;
         $fdistances = $request->fdistances;
         $frear = $request->frear;
         $fburglar = $request->fburglar;
         $fcertificate = $request->fcertificate;
         $fdate = $request->fdate;
         $fdeductibles = $request->fdeductibles;
         $falarm = $request->falarm;
         $fextent = $request->fextent;
         $fgrade = $request->fgrade;
         $fguards = $request->fguards;
         $fpremises = $request->fpremises;
         $fsprink = $request->fsprink;
         $fmanu = $request->fmanu;
         $fintrest = $request->fintrest;
         $fsdrank = $request->fsdrank;
         $frefrences = $request->frefrences;
         $flocations = $request->flocations;
         $fbuild = $request->fbuild;
         $fitemc = $request->fitemc;
         $fitmvs = $request->fitmvs;
         $fitdescr = $request->fitdescr;
         $fhistricalL = $request->fhistricalL;
         $fremark = $request->fremark;
         $fremark2 = $request->fremark2;
 
         /* form 25 */
         $insurer = $request->insurer;
         $insurer1 = $request->insurer1;
         $insurer2 = $request->insurer2;
         $insurer3 = $request->insurer3;
         $insurer4 = $request->insurer4;
         $insurer5 = $request->insurer5;
         $insurer6 = $request->insurer6;
         $insurer7 = $request->insurer7;
         $insurer8 = $request->insurer8;
         $insurer9 = $request->insurer9;
         $insurer10 = $request->insurer10;
         $insurer11 = $request->insurer11;
         $insurer12 = $request->insurer12;
         $insurer13 = $request->insurer13;
         $insurer14 = $request->insurer14;
         $insurer15 = $request->insurer15;
         $insurer16 = $request->insurer16;
         $insurer17 = $request->insurer17;
         $insurer18 = $request->insurer18;
         $insurer19 = $request->insurer19;
         $insurer20 = $request->insurer20;
         $insurer21 = $request->insurer21;
         $insurer22 = $request->insurer22;
         $insurer23 = $request->insurer23;
         $insurer24 = $request->insurer24;
         $insurer25 = $request->insurer25;
         $insurer26 = $request->insurer26;
         $insurer27 = $request->insurer27;
         $insurer28 = $request->insurer28;
         $insurer29 = $request->insurer29;
         $insurer30 = $request->insurer30;
 
         /* form 37 */
         $named = $request->named;
         $named1 = $request->named1;
         $named2 = $request->named2;
         $named3 = $request->named3;
         $named4 = $request->named4;
         $named5 = $request->named5;
         $named6 = $request->named6;
         $named7 = $request->named7;
         $named8 = $request->named8;
         $named9 = $request->named9;
         $named10 = $request->named10;
         $named11 = $request->named11;
         $named12 = $request->named12;
         $named13 = $request->named13;
         $named14 = $request->named14;
 
         if (preg_match('/^data:image\/(\w+);base64,/', $request->tssignature, $matches)) {
             $tssignatureImageData = base64_decode(substr($request->tssignature, strpos($request->tssignature, ',') + 1));
             $extension = $matches[1]; 
             $tsfilename = 'tssignature_' . time() . '.' . $extension;
             $tspath = public_path('tssignature');
            
 
             if (!file_exists($tspath)) {
                 mkdir($tspath, 0755, true);
             }
 
             file_put_contents($tspath . '/' . $tsfilename, $tssignatureImageData);
             $tssign = '<img src="' . asset("public/tssignature/" . $tsfilename) . '" alt="Signature">';
         } else {
         }
         
        /* form 125 */
 
         if ($request->form_name == 'COMMERCIAL INSURANCE APPLICATION') {
             $logo = 'https://domyinsurance.com/live/public/admincss/img/logo.png'; // Example logo URL
         
             $dateof_payment = date('Y-m-d H:i:s');
         
             $client = DB::table('users')->first();
         
             require base_path('storage/app/public/libs/fdpf/fpdf.php');
 
             $pdf = new \FPDF();
             $pdf->AddPage();
             $pdf->Image($logo, 80, 10, 50);
             $pdf->Ln(40);
 
             // Title
             $pdf->SetFont('Arial', 'B', 16);
             $pdf->Cell(0, 8, 'COMMERCIAL INSURANCE APPLICATION', 0, 1, 'C');
 
             $pdf->Ln(10);
 
             // Table Headers
             $pdf->SetFont('Arial', 'B', 12);
         
             $pdf->SetFont('Arial', '', 12);
 
             // Table Rows
             $fields = [
                 'Company' => $request->company_name,
                 'Company Name' => $request->company_name,
                 'Dba Name' => $request->dba_name,
                 'Telephone' => $request->cont_telephone_number1,
                 'Telephone Type' => $request->cont_telephone_type1,
                 'Address' => $request->cont_address,
                 'Country' => $request->cont_country,
                 'City' => $request->cont_city,
                 'State' => $request->cont_state,
                 'Zip' => $request->cont_zip,
                 'Business Email' => $request->business_email,
                 'Contact Mobile' => $request->cont_mobile,
                 'Effective Date' => $request->effective_date,
                 'Obligee State' => $request->obilgee_state,
                 'Agency Customer ID' => $agentid,
                 'Agency' => $companyname,
                 'Phone (A/C, No. Ext)' => $phoneno,
                 'Policy Number' => $numone,
                 'Today' => $today,
                 'Payment Plan' => $request->paymentplan,
                 'linesofbusiness' => $request->linesofbusiness,
                 'billingplan' => $request->billingplan,
                 'paymentplan' => $request->paymentplan,
                 'natureofbusiness' => $request->natureofbusiness,
                 'interest' => $request->interest,
                 'citulimit' => $request->citulimit,
                 'fulltimeempl' => $request->fulltimeempl,
                 'parttimrempl' => $request->parttimrempl,
                 'annualrevenue' => $request->annualrevenue,
                 'occupiedarea' => $request->occupiedarea,
                 'opentopublica' => $request->opentopublica,
                 'totalbuidinga' => $request->totalbuidinga,
                 'anyarealeasedtoother' => $request->anyarealeasedtoother,
                 'additionalinterest' => $request->additionalinterest,
                 'losehistory' => $request->losehistory,
                 'parentcompany' => $request->parentcompany,
                 'prelationdescription' => $request->prelationdescription,
                 'powne' => $request->powne,
                 'BOWNED' => $request->BOWNED,
                 'AMOUNT' => $request->famount,
                 'BOWNED' => $request->subsidiarycompany,
                 'FORMALSAFETY' => $request->FORMALSAFETY,
                 'ANYEXPOSURETOFLAMMABLES' => $request->ANYEXPOSURETOFLAMMABLES,
                 'LINEOFBUSINESS' => $request->LINEOFBUSINESS,
                 'POLICYNUMBER' => $request->POLICYNUMBER,
                 'POLICYORCOVERAGE' => $request->POLICYORCOVERAGE,
                 'anypastlosses' => $request->anypastlosses,
                 'propertyinsurance' => $request->propertyinsurance,
                 'OCCURDATE' => $request->OCCURDATE,
                 'EXPLANATION' => $request->EXPLANATION,
                 'RESOLUTION' => $request->RESOLUTION,
                 'RESOLVEDATE' => $request->RESOLVEDATE,
                 'OCCURDATEF' => $request->OCCURDATEF,
                 'EXPLANATIONF' => $request->EXPLANATIONF,
                 'RESOLUTIONF' => $request->RESOLUTIONF,
                 'RESOLVEDATEF' => $request->RESOLVEDATEF,
                 'OCCURDATEJ' => $request->OCCURDATEJ,
                 'EXPLANATIONJ' => $request->EXPLANATIONJ,
                 'RESOLUTIONJ' => $request->RESOLUTIONJ,
                 'RESOLVEDATEJ' => $request->RESOLVEDATEJ,
                 'hasbusiness' => $request->hasbusiness,
                 'anyforeignopersttons' => $request->anyforeignopersttons,
                 'doesapplicant' => $request->doesapplicant,
                 'doesapplicantol' => $request->doesapplicantol,
                 'doesapplicantoo' => $request->doesapplicantoo,
                 'occurancedateone' => $request->occurancedateone,
                 'occurancedatetwo' => $request->occurancedatetwo,
                 'occurancedatethree' => $request->occurancedatethree,
                 'lineone' => $request->lineone,
                 'linetwo' => $request->linetwo,
                 'linethree' => $request->linethree,
                 'occurateclaimone' => $request->occurateclaimone,
                 'occurateclaimtwo' => $request->occurateclaimtwo,
                 'occurateclaimthree' => $request->occurateclaimthree,
                 'dateofone' => $request->dateofone,
                 'dateoftwo' => $request->dateoftwo,
                 'dateofthree' => $request->dateofthree,
                 'amountpaidone' => $request->amountpaidone,
                 'amountpaidtwo' => $request->amountpaidtwo,
                 'amountpaidthree' => $request->amountpaidthree,
                 'amountresone' => $request->amountresone,
                 'amountrestwo' => $request->amountrestwo,
                 'amountresthree' => $request->amountresthree,
                 'subrogone' => $request->subrogone,
                 'subrogtwo' => $request->subrogtwo,
                 'subrogthree' => $request->subrogthree,
                 'claimopenone' => $request->claimopenone,
                 'claimopentwo' => $request->claimopentwo,
                 'claimopenthree' => $request->claimopenthree,
                 
             ];
 
             // Loop through fields to create table rows
             foreach ($fields as $key => $value) {
                 $pdf->Cell(80, 10, $key, 1, 0, 'L');
                 $pdf->Cell(100, 10, $value, 1, 1, 'L');
             }
 
             // Add Signature inside the table, aligned with DATE AND TIME
             $pdf->Cell(80, 10, 'PRODUCERS SIGNATURE', 1, 0, 'L'); // Label
             if ($signPath && file_exists($signPath)) {
                 $pdf->Cell(100, 10, '', 1, 0, 'L'); // Empty cell for spacing
                 $y = $pdf->GetY(); // Get current Y position
                 $pdf->Image($signPath, 95, $y + 2, 40, 10); // Adjust X, Y, width, height
                 $pdf->Ln(10); // Move cursor to next line
             } else {
                 
             }
 
             // Add App Signature inside the table, aligned with DATE AND TIME
             $pdf->Cell(80, 10, 'APPLICANTS SIGNATURE', 1, 0, 'L'); // Label
             if ($appsignPath && file_exists($appsignPath)) {
                 $pdf->Cell(100, 10, '', 1, 0, 'L'); // Empty cell for spacing
                 $y = $pdf->GetY(); // Get current Y position
                 $pdf->Image($appsignPath, 95, $y + 2, 40, 10); // Adjust X, Y, width, height
                 $pdf->Ln(10); // Move cursor to next line
             } else {
                 
             }
         
             // Save the PDF file
             $pdfFilename = time() . '_form.pdf';
             $pdfContent = $pdf->Output('S');
             s3_upload($pdfContent, 'internal/adminupload', 's3', $pdfFilename);
             
             // Store the PDF filename in the database
             $insurance->license_copy = $pdfFilename;
 
             /* form 126 */
         }else if ($request->form_name == 'COMMERCIAL GENERAL LIABILITY SECTION') {
             $logo = 'https://domyinsurance.com/live/public/admincss/img/logo.png'; // Example logo URL
         
             $dateof_payment = date('Y-m-d H:i:s');
         
             $client = DB::table('users')->first();
         
             require base_path('storage/app/public/libs/fdpf/fpdf.php');
 
             $pdf = new \FPDF();
             $pdf->AddPage();
             $pdf->Image($logo, 80, 10, 50);
             $pdf->Ln(40);
 
             // Title
             $pdf->SetFont('Arial', 'B', 16);
             $pdf->Cell(0, 8, 'COMMERCIAL GENERAL LIABILITY SECTION', 0, 1, 'C');
 
             $pdf->Ln(10);
 
             // Table Headers
             $pdf->SetFont('Arial', 'B', 12);
           
             $pdf->SetFont('Arial', '', 12);
 
             // Table Rows
             $fields = [
                 'Company Name' => $request->company_name,
                 'Dba Name' => $request->dba_name,
                 'Telephone' => $request->cont_telephone_number1,
                 'Telephone Type' => $request->cont_telephone_type1,
                 'Address' => $request->cont_address,
                 'Country' => $request->cont_country,
                 'City' => $request->cont_city,
                 'State' => $request->cont_state,
                 'Zip' => $request->cont_zip,
                 'Business Email' => $request->business_email,
                 'Contact Mobile' => $request->cont_mobile,
                 'Effective Date' => $request->effective_date,
                 'Obligee State' => $request->obilgee_state,
                'products' => $request->products,
                 'GENERAL AGGREGATE' => $request->generalaggegate,
                 'advertising' => $request->advertising,
                 'ADVERTISING INJURY' => $request->occurrence,
                 'MEDICAL EXPENSE' => $request->medical,
                 'COVERAGES' => $request->coverages,
                 'DEDUCTIBLES' => $request->deductibles,
                 'damage' => $request->damage,
                 'DAMAGE RENTED PREMISES' => $request->employee,
                 'INTEREST' => $request->interested,
                 'address' => $request->address,
                 'Name AND Address' => $request->general1,
                 'RADIOACTIVE/NUCLEAR' => $request->general2,
                 'PRESENT' => $request->general3,
                 'ACQUIRED DISCONTINUED' => $request->general4,
                 'MACHINERY EQUIPMENT' => $request->general5,
                 'FLOATS OWNED' => $request->general6,
                 'PARKING OWNED/RENTED' => $request->general7,
                 'CHARGED FOR PARKING' => $request->general8,
                 'RECREATION PROVIDED' => $request->general9,
                 'A SWIMMING POOL' => $request->general10,
                 'SPORTING OR SOCIAL' => $request->general11,
                 'STRUCTURAL ALTERATIONS' => $request->general12,
                 'DEMOLITION EXPOSURE ' => $request->general13,
                 'HAS APPLICANT BEEN' => $request->general14,
                 'LEASE EMPLOYEES' => $request->general15,
                 'THERE A LABOR ' => $request->general16,
                 'CARE FACILITIES' => $request->general17,
                 'OCCURRED' => $request->general18,
                 'WRITTEN SAFETY' => $request->general19,
                 'THE BUSINESSES' => $request->general20,
                 'REMARKS' => $request->general21,
                 'FULL-TIME STAFF' => $request->fulltimess,
                 'PART-TIME STAFF' => $request->parttimess,
                 'PREMISES/OPERATIONS' => $request->premises,
                 'PRODUCTS' => $request->pproducts,
                 'OTHER' => $request->other,
                 'OTHER COVERAGES' => $request->restrictions,
                 'LOCATION' => $request->location,
                 'BUILDING' => $request->building,
                 'ITEM CLASS' => $request->itemclass,
                 'ITEM' => $request->itemss,
                 'LOC' => $request->loc . ', ' . $request->loc1 . ', ' . $request->loc2,
                 'HAZ' => $request->haz .', '. $request->haz1 . ', ' .$request->haz2,
                 'CLASSIFICATION' => $request->classification .', '. $request->classification1 . ', ' .$request->classification2,
                 'CLASS CODE' => $request->classcode.', '. $request->classcode1 . ', ' .$request->classcode2,
                 'PREMIUM BASIS' => $request->premiumbasis.', '. $request->premiumbasis1 . ', ' .$request->premiumbasis2,
                 'EXPOSURE' => $request->exposure.', '. $request->exposure1 . ', ' .$request->exposure2,
                 'TERR' => $request->terr.', '. $request->terr1 . ', ' .$request->terr2,
                 'RATE / PREM/OPS' => $request->premops.', '. $request->premops1 . ', ' .$request->premops2,
                 'PRODUCTS' => $request->scproducts.', '. $request->scproducts1 . ', ' .$request->scproducts2,
                 'PREMIUM / PREM/OPS' => $request->ppremops.', '. $request->ppremops1 . ', ' .$request->ppremops2,
                 'PRODUCTS' => $request->spcproducts.', '. $request->spcproducts1 . ', ' .$request->spcproducts2,
                 'limit' => $request->limit,
                 'itme' => $request->itme,
                
             ];
 
             // Loop through fields to create table rows
             foreach ($fields as $key => $value) {
                 $pdf->Cell(80, 10, $key, 1, 0, 'L');
                 $pdf->Cell(100, 10, $value, 1, 1, 'L');
             }
 
         
             // Save the PDF file
             $pdfFilename = time() . '_form.pdf';
             $pdfContent = $pdf->Output('S');
             s3_upload($pdfContent, 'internal/adminupload', 's3', $pdfFilename);
             
             // Store the PDF filename in the database
             $insurance->license_copy = $pdfFilename;
 
         }else if ($request->form_name == 'CERTIFICATE OF LIABILITY INSURANCE') {
             $logo = 'https://domyinsurance.com/live/public/admincss/img/logo.png'; // Example logo URL
         
             $dateof_payment = date('Y-m-d H:i:s');
         
             $client = DB::table('users')->first();
         
             require base_path('storage/app/public/libs/fdpf/fpdf.php');
 
             $pdf = new \FPDF();
             $pdf->AddPage();
             $pdf->Image($logo, 80, 10, 50);
             $pdf->Ln(40);
 
             // Title
             $pdf->SetFont('Arial', 'B', 16);
             $pdf->Cell(0, 8, 'COMMERCIAL GENERAL LIABILITY SECTION', 0, 1, 'C');
 
             $pdf->Ln(10);
 
             // Table Headers
             $pdf->SetFont('Arial', 'B', 12);
           
             $pdf->SetFont('Arial', '', 12);
 
             // Table Rows
             $fields = [
                 'Company Name' => $request->company_name,
                 'Dba Name' => $request->dba_name,
                 'Telephone' => $request->cont_telephone_number1,
                 'Telephone Type' => $request->cont_telephone_type1,
                 'Address' => $request->cont_address,
                 'Country' => $request->cont_country,
                 'City' => $request->cont_city,
                 'State' => $request->cont_state,
                 'Zip' => $request->cont_zip,
                 'Business Email' => $request->business_email,
                 'Contact Mobile' => $request->cont_mobile,
                 'Effective Date' => $request->effective_date,
                 'Obligee State' => $request->obilgee_state,
                 'INSURER A' => $request->insurer,
                 'INSURER B' => $request->insurer1,
                 'INSURER C' => $request->insurer10,
                 'INSURER D' => $request->insurer11,
                 'INSURER E' => $request->insurer26,
                 'INSURER F' => $request->insurer27,
                 'CERTIFICATE Number' => $request->insurer2,
                 'REVISION Number' => $request->insurer3,
                 'COMMERCIAL GENERAL LIABILITY' => $request->insurer4,
                 'GENL AGGREGATE LIMIT' => $request->insurer5,
                 'AUTOMOBILE LIABILITY' => $request->insurer6,
                 'AUTHORIZED REPRESENTATIVE' => $request->insurer7,
                 'EACH OCCURRENCE' => $request->insurer8,
                'INSRLTR' => $request->insurer9,
                 'DAMAGE TO RENTED' => $request->insurer12,
                 'PERSONAL & ADV INJURY' => $request->insurer13,
                 'GENERAL AGGREGATE' => $request->insurer14,
                 'PRODUCTS - COMP/OP AGG' => $request->insurer15,
                 'COMBINED SINGLE' => $request->insurer16,
                 'BODILY INJURY' => $request->insurer17,
                 'PROPERTY DAMAGE' => $request->insurer18,
                 'WORKERS COMPENSATION' => $request->insurer19,
                 'ANYPROPRIET' => $request->insurer20,
                 'E.L. DISEASE' => $request->insurer21,
                 'E.L. DISEASE - POLICY LIMIT' => $request->insurer22,
                 'DESCRIPTION OF OPERATIONS' => $request->insurer23,
                 'ERTIFICATE HOLDER' => $request->insurer24,
                 'AUTHORIZED REPRESENTATIVE' => $request->insurer25,
                 'MED EXP (Any one person)' => $request->insurer28,
                 'BODILY INJURY (Per accident)' => $request->insurer29,
                 'E.L. EACH ACCIDENT' => $request->insurer30,
                 
             ];
 
             // Loop through fields to create table rows
             foreach ($fields as $key => $value) {
                 $pdf->Cell(80, 10, $key, 1, 0, 'L');
                 $pdf->Cell(100, 10, $value, 1, 1, 'L');
             }
 
         
             // Save the PDF file
             $pdfFilename = time() . '_form.pdf';
             $pdfContent = $pdf->Output('S');
             s3_upload($pdfContent, 'internal/adminupload', 's3', $pdfFilename);
             
             // Store the PDF filename in the database
             $insurance->license_copy = $pdfFilename;
 
         }
         else if ($request->form_name == 'PROPERTY SECTION') {
             $logo = 'https://domyinsurance.com/live/public/admincss/img/logo.png'; // Example logo URL
         
             $dateof_payment = date('Y-m-d H:i:s');
         
             $client = DB::table('users')->first();
         
             require base_path('storage/app/public/libs/fdpf/fpdf.php');
 
             $pdf = new \FPDF();
             $pdf->AddPage();
             $pdf->Image($logo, 80, 10, 50);
             $pdf->Ln(40);
 
             // Title
             $pdf->SetFont('Arial', 'B', 16);
             $pdf->Cell(0, 8, 'COMMERCIAL GENERAL LIABILITY SECTION', 0, 1, 'C');
 
             $pdf->Ln(10);
 
             // Table Headers
             $pdf->SetFont('Arial', 'B', 12);
           
             $pdf->SetFont('Arial', '', 12);
 
             // Table Rows
             $fields = [
                 'Company Name' => $request->company_name,
                 'Dba Name' => $request->dba_name,
                 'Telephone' => $request->cont_telephone_number1,
                 'Telephone Type' => $request->cont_telephone_type1,
                 'Address' => $request->cont_address,
                 'Country' => $request->cont_country,
                 'City' => $request->cont_city,
                 'State' => $request->cont_state,
                 'Zip' => $request->cont_zip,
                 'Business Email' => $request->business_email,
                 'Contact Mobile' => $request->cont_mobile,
                 'Effective Date' => $request->effective_date,
                 'Obligee State' => $request->obilgee_state,
                'PREMISES' => $request->fpremises,
                 'STREET Address' => $request->street,
                 'BUILDING' => $request->fbuilding,
                 'BLDG DESCRIPTION' => $request->bdescription,
                 'SUBJECT OF INSURANCE' => $request->sbinsurance,
                 'AMOUNT' => $request->coverafamountges,
                 'COINS %' => $request->coins,
                 'VALUATION' => $request->valuation,
                 'CAUSES OF LOSS' => $request->causeloss,
                 'INFLATION GUARD %' => $request->inflation,
                 'DED' => $request->ded,
                 'BLKT' => $request->blkt,
                 'FORMS AND CONDITIONS' => $request->fcondition,
                 'SPOILAGE COVERAGE' => $request->fcoverage,
                 'DESCRIPTION OF PROPERTY' => $request->pdescription,
                 'LIMIT $' => $request->flimit,
                 'DEDUCTIBLE $' => $request->deductible,
                 'REFRIG MAINT AGREEMENT' => $request->refrig,
                 'OPTIONS' => $request->breakdown,
                 'SINKHOLE COVERAGE' => $request->sinkhole,
                 'DESIGNATED AN HISTORICAL' => $request->propertys,
                 'SIDES ON STRUCTURE' => $request->fside,
                 'CONSTRUCTION TYPE' => $request->fconstruction,
                 'DISTANCE TO HYDRANT ' => $request->fdistance . ', ' . $request->fdistance1,
                 'FIRE DISTRICT' => $request->fdistric,
                 'CODE Number' => $request->fnumber,
                 'PROT CL ' => $request->fprot,
                 'STORIES' => $request->stories,
                 'BASMTS' => $request->fbasm,
                 'YR BUILT' => $request->fbuilt,
                 'TOTAL AREA' => $request->ftotal,
                 'BLDG CODE GRADE' => $request->fbldg,
                 'TAX CODE' => $request->ftaxcode,
                 'ROOF TYPE' => $request->froof,
                 'OTHER OCCUPANCIES' => $request->fother,
                 'WIND CLASS' => $request->fwind,
                 'WOODBURNING STOVE' => $request->fboiler . ', ' .$request->fboiler1,
                 'PRIMARY HEAT' => $request->fprimary,
                 'INSURANCE PLACED' => $request->finsurance,
                 'SECONDARY HEAT' => $request->fsecondary,
                 'INSURANCE PLACED ELSEWHERE' => $request->fplaced,
                 'RIGHT EXPOSURE' => $request->fright,
                 'LEFT EXPOSURE & DISTANCE' => $request->fexposure,
                 'FRONT EXPOSURE' => $request->fdistances,
                 'REAR EXPOSURE' => $request->frear,
                 'BURGLAR ALARM TYPE' => $request->fburglar,
                 'CERTIFICATE' => $request->fcertificate,
                 'EXPIRATION DATE' => $request->fdate,
                 'BUILDING IMPROVEMENTS' => $request->fdeductibles,
                 'BURGLAR ALARM' => $request->falarm,
                 'EXTENT' => $request->fextent,
                 'GRADE' => $request->fgrade,
                 'GUARDS 1 WATCHMEN' => $request->fguards,
                 'PREMISES FIRE PROTECTION' => $request->fpremises,
                 '% SPRNK' => $request->fsprink,
                 'FIRE ALARM' => $request->fmanu,
                 'INTEREST' => $request->fintrest,
                 'Name AND Address RANK' => $request->fsdrank,
                 'REFERENCE 1 LOAN' => $request->frefrences,
                 'LOCATION' => $request->flocations,
                 'BUILDING' => $request->fbuild,
                 'ITEM CLAASS' => $request->fitemc,
                 'ITEM' => $request->fitmvs,
                 'ITEM DESCRIPTION' => $request->fitdescr,
                 'HISTORICAL LANDMARK' => $request->fhistrical,
                 'REMARK' => $request->fremark,
                 'REMARKS' => $request->fremark2,
             ];
 
             // Loop through fields to create table rows
             foreach ($fields as $key => $value) {
                 $pdf->Cell(80, 10, $key, 1, 0, 'L');
                 $pdf->Cell(100, 10, $value, 1, 1, 'L');
             }
 
             // Save the PDF file
             $pdfFilename = time() . '_form.pdf';
             $pdfContent = $pdf->Output('S');
             s3_upload($pdfContent, 'internal/adminupload', 's3', $pdfFilename);
             
             // Store the PDF filename in the database
             $insurance->license_copy = $pdfFilename;
             /* form 37 */
         }else if ($request->form_name == 'STATEMENT OF NO LOSS') {
             $logo = 'https://domyinsurance.com/live/public/admincss/img/logo.png'; // Example logo URL
         
             $dateof_payment = date('Y-m-d H:i:s');
         
             $client = DB::table('users')->first();
         
             require base_path('storage/app/public/libs/fdpf/fpdf.php');
 
             $pdf = new \FPDF();
             $pdf->AddPage();
             $pdf->Image($logo, 80, 10, 50);
             $pdf->Ln(40);
 
             // Title
             $pdf->SetFont('Arial', 'B', 16);
             $pdf->Cell(0, 8, 'STATEMENT OF NO LOSS', 0, 1, 'C');
 
             $pdf->Ln(10);
 
             // Table Headers
             $pdf->SetFont('Arial', 'B', 12);
 
             // Save Signature Image
             $tsfilename = 'tssignature_' . time() . '.png'; // Unique filename
             $tspath = public_path('tssignature');
             file_put_contents($tspath . '/' . $tsfilename, $tssignatureImageData);
             
             $tssignPath = public_path('tssignature/' . $tsfilename); // Correct path
           
             $pdf->SetFont('Arial', '', 12);
 
             $pdf->Cell(80, 10, 'Cpmpany Name :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->company_name, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Dba Name :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->dba_name, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Telephone :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->cont_telephone_number1, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Telephone Type :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->cont_telephone_type1, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Address :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->cont_address, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Country :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->cont_country, 1, 1, 'L');
             $pdf->Cell(80, 10, 'City :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->cont_city, 1, 1, 'L');
             $pdf->Cell(80, 10, 'State :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->cont_state, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Zip :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->cont_zip, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Business Email :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->business_email, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Contact Mobile :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->cont_mobile, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Effective Date :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->effective_date, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Obligee State :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->obilgee_state, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Agency Customer ID :', 1, 0, 'L');
             $pdf->Cell(100, 10, $agentid, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Agency :', 1, 0, 'L');
             $pdf->Cell(100, 10, $companyname, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Phone (A/C, No. Ext) :', 1, 0, 'L');
             $pdf->Cell(100, 10, $phoneno, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Policy Number :', 1, 0, 'L');
             $pdf->Cell(100, 10, $numone, 1, 1, 'L');
             $pdf->Cell(80, 10, 'E-mail Address :', 1, 0, 'L');
             $pdf->Cell(100, 10, $email, 1, 1, 'L');
             $pdf->Cell(80, 10, 'NAMED Insured :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named, 1, 1, 'L');
             $pdf->Cell(80, 10, 'Contact Name :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->contactname, 1, 1, 'L');
             $pdf->Cell(80, 10, 'CARRIER :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named2, 1, 1, 'L');
             $pdf->Cell(80, 10, 'NAIC CODE :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named3, 1, 1, 'L');
             $pdf->Cell(80, 10, 'APPROVED BY :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named4, 1, 1, 'L');
             $pdf->Cell(80, 10, 'CODE :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named5, 1, 1, 'L');
             $pdf->Cell(80, 10, 'SUBCODE :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named6, 1, 1, 'L');
             $pdf->Cell(80, 10, 'CANCELLATION DATE START :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named7, 1, 1, 'L');
             $pdf->Cell(80, 10, 'CANCELLATION DATE END :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named8, 1, 1, 'L');
             $pdf->Cell(80, 10, 'AMOUNT RECEIVED $ :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named9, 1, 1, 'L');
             $pdf->Cell(80, 10, 'AMOUNT RECEIVED BY :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named10, 1, 1, 'L');
             $pdf->Cell(80, 10, 'PRODUCER :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named11, 1, 1, 'L');
             $pdf->Cell(80, 10, 'WITNESS :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named12, 1, 1, 'L');
             $pdf->Cell(80, 10, 'DATE AND TIME :', 1, 0, 'L');
             $pdf->Cell(100, 10, $request->named13, 1, 1, 'L');
 
             // Add App Signature inside the table, aligned with DATE AND TIME
             $pdf->Cell(80, 10, 'APPLICANTS SIGNATURE', 1, 0, 'L'); // Label
             if (file_exists($tssignPath)) {
                 $y = $pdf->GetY(); // Get current Y position
                 $pdf->Image($tssignPath, 90, $y + 1, 45, 5); // Adjust X, Y, width, height
                 $pdf->Cell(100, 10, '', 1, 1, 'L'); // Empty cell for spacing
                
                 $pdf->Ln(10); // Move cursor to next line
             } else {
             }
              
             // Save the PDF file
             $pdfFilename = time() . '_form.pdf';
             $pdfContent = $pdf->Output('S');
             s3_upload($pdfContent, 'internal/adminupload', 's3', $pdfFilename);
             
             // Store the PDF filename in the database
             $insurance->license_copy = $pdfFilename;
         }
 
         $insurance->update();
         
         $individuals_state = $request->individuals_state;
 
         $individuals_loc = $request->individuals_loc;
 
         $individuals_name = $request->individuals_name;
 
         $individuals_dob = $request->individuals_dob;
 
         $individuals_title = $request->individuals_title;
 
         $individuals_ownership = $request->individuals_ownership;
 
         $individuals_duties = $request->individuals_duties;
 
         $individuals_incexc = $request->individuals_incexc;
 
         $individuals_classcode = $request->individuals_classcode;
 
         $individuals_remuneration = $request->individuals_remuneration;
 
         if(is_array($individuals_name) && count($individuals_name))
         {
             DB::table('tbl_individuals_incexc')->where('quote_id',$id)->delete();
 
             foreach($individuals_name as $key=>$val)
 
             {
 
                 $data = array(
                     'quote_id' => $id,
                     'state' => isset($individuals_state[$key]) ? $individuals_state[$key] : null,
                     'loc' => isset($individuals_loc[$key]) ? $individuals_loc[$key] : null,
                     'name' => $val,
                     'title_relationship' => isset($individuals_title[$key]) ? $individuals_title[$key] : null,
                     'ownership' => isset($individuals_ownership[$key]) ? $individuals_ownership[$key] : null,
                     'duties' => isset($individuals_duties[$key]) ? $individuals_duties[$key] : null,
                     'inc_exc' => isset($individuals_incexc[$key]) ? $individuals_incexc[$key] : null,
                     'renumeration_payroll' => isset($individuals_remuneration[$key]) ? $individuals_remuneration[$key] : null,
                 );
                 
                 if($individuals_dob[$key])
                 {
                     $data['date_of_birth'] = date('Y-m-d',strtotime($individuals_dob[$key]));
                 }
 
                 if($individuals_incexc[$key] == 'INC')
                 {
                     $data['classcode'] = $individuals_classcode[$key];
                 }
                 DB::table('tbl_individuals_incexc')->insert($data);
             }
 
         }
 
         
         if($request->form_name != "") {
         $data = [
                     'form_id' =>  $request->form_name,
                     'quoteit' =>  $id,
                     'licensecopy' => $pdfFilename,
                     'created_at' => now(),
                     'updated_at' => now(),
                 ];
                 
         DB::table('form_information')->insert($data);
 
         }
 
 
         if (!empty($request->sendemail)) {
             $selectedForms = $request->sendemail; // Only checked form IDs
             $pdfFiles = [];
             $dmipdfFiles = [];
             $form = [];
 
             foreach ($selectedForms as $formId) {
                     $form[] = $formId;
                 if (!empty($request->pdf[$formId])) {
                     $pdfFiles[] = public_path("Accordpdf/" . $request->pdf[$formId]);
                 }
                 if (!empty($request->pdfdmi[$formId])) {
                     $dmipdfFiles[] = public_path("adminupload/" . $request->pdfdmi[$formId]);
                 }
             }
 
             // Fetch recipient emails
             $companies = DB::table('insurance_product')
                 ->where('industry_id', $request->type_of_industry_commercial)
                 ->pluck('insurance_id');
 
             $emails = DB::table('ins_contact_info')
                 ->whereIn('ins_id', $companies)
                 ->where('ins_position', 'Quote')
                 ->pluck('ins_email');
 
             foreach ($emails as $email) {
                 if (filter_var(trim($email), FILTER_VALIDATE_EMAIL)) { // Validate email
                     Mail::send([], [], function ($message) use ($email, $pdfFiles, $dmipdfFiles, $form) {
                         $subject = "Forms: " . implode(", ", $form);
                         $message->to($email)
                             ->from('vijay@domyinsurance.com', 'Do My Insurance')
                             ->subject($subject)
                             ->setBody('Please find the attached forms.', 'text/html'); // Add body
 
                         foreach ($pdfFiles as $pdf) {
                             if (file_exists($pdf)) {
                                 $message->attach($pdf);
                             } else {
                                 echo "❌ File does not exist: " . $pdf . "<br>";
                             }
                         }
 
                         foreach ($dmipdfFiles as $dmipdf) {
                              if (file_exists($dmipdf)) {
                                     $message->attach($dmipdf);
                                 } else {
                                     echo "❌ DMI File does not exist: " . $dmipdf . "<br>";
                                 }
                         }
                     });
 
                 }
             }
         }

        return redirect()->back()->with('success','Successfully Update Quote');

    }


    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        DB::table('tbl_individuals_incexc')->where('quote_id',$id)->delete();

        quote_admin::where('id',$id)->delete();

        return redirect(route('employeequote.index'));

    }

    public function getType(Request $request)
    {
        $insuranceTypeState = $request->get('insurance_type_state');

        // Get all type_of_bond values for the specified state
        $getType = DB::table('product_bond')
            ->where('state', $insuranceTypeState)
            ->where('bond_category', 'commercial')
            ->get();

        // Extracting unique type_of_bond values
        $typesOfBond = $getType->pluck('type_of_bond')->unique();

        // Return as JSON response
        return response()->json(['data' => $typesOfBond]);
    }
    public function getClientt(Request $request)
    {
        $client_name = $request->get('client_name');

        // Get all type_of_bond values for the specified state
        $getType = DB::table('customers')
            ->where('id', $client_name)
            ->get();

        // Return as JSON response
        return response()->json(['data' => $getType]);
    }

    public function subcategoryajax(Request $request)
    {
        $category_id = $request['category_id'];
        $record = $request['record'];
        $subcategory = typeofbonds_names::where('typeofbondidname', $category_id)->get();
        $html = '';
        

        foreach ($subcategory as $subdatacategory) {
            // Find the selected value for this subcategory
            $selectedValue = quote_admin::where('type_of_insurance', $subdatacategory->id)->first();

            $selected = ''; // Initialize selected variable
            // Check if the option's value matches the selected value
            if ($subdatacategory->name == $record) {
                $selected = 'selected'; // Set 'selected' attribute
            }
            // Add the option to the HTML string
            $html .= '<option value="'.$subdatacategory->id.'" '.$selected.'>'.$subdatacategory->name.'</option>';
        }

        return $html; // Return the HTML string containing the options
    }

    public function getProductNameemp(Request $request)
    {
        $client = customer::find($request->client_name);

        return response()->json(['productname' => $client ? $client->productname : null]);

    } 

    public function empgetquotedata(Request $request)
    {
        if (!file_exists('public/givetoclient')) {

            mkdir('public/givetoclient', 0755, true);
        }

        $form = DB::table('forms')->where('name', $request->formname)->first();
        $policy =  DB::table('cust_commricial_ind')->where('ind_name',$request->policy)->first();
        $policyId = DB::table('commercial_industry')->where('comm_id',$policy->id)->orderby('id','desc')->first();
        if (!$policyId) {
            return back()->with('error', 'No commercial industry record found for this policy.');
        }
        $agent = DB::table('agents')->where('id',$policyId->agent)->first();
        $customers = DB::table('customers')->where('id',$request->clientname)->first();
        $agentcontact = DB::table('agent_contact_info')->where('agent_id',$policyId->agent)->first();
        $policyone = DB::table('commercial_industry')->where('comm_id',$policy->id)->first();
        $policytwo = DB::table('commercial_industry')->where('comm_id',$policy->id)->skip(1)->first();
        $policythree = DB::table('commercial_industry')->where('comm_id',$policy->id)->skip(2)->first();

        $attchments= DB::table('products')->where('productname',$request->policy)->where('industry_id',$request->typeofindustry)->first();

        $numone = $policyone->policy_number;
        $numtwo = $policytwo->policy_number;
        $numthree = $policythree->policy_number;

        $primeone = $policyone->total_prime;
        $primetwo = $policytwo->total_prime;
        $primethree = $policythree->total_prime;

        $effone = $policyone->effective_date;
        $efftwo = $policytwo->effective_date;
        $effthree = $policythree->effective_date;

        $expone = $policyone->expiry_date;
        $exptwo = $policytwo->expiry_date;
        $expthree = $policythree->expiry_date;
        

        if(isset($policyone->priority) && $policyone->priority == "Anully") {
            $yone = "1 Year";    
        }
        if(isset($policytwo->priority) && $policytwo->priority == "Anully") {
            $ytwo = "1 Year";    
        }
        if(isset($policythree->priority) && $policythree->priority == "Anully") {
            $ythree = "1 Year";    
        }

        $companyname = $agent->company_name ?? '';
        $agentid = $agent->agent_id ?? '';
        $effectivedate = $agent->effective_date ?? '';
        $contactname = trim(($agent->fname ?? '') . ' ' . ($agent->mname ?? '') . ' ' . ($agent->lname ?? ''));
        $phoneno = $agent->basic_telephone1 ?? '';
        $faxno = $agent->basic_fax ?? '';
        $email = $agent->basic_email ?? '';
        $agentId = $agent->agent_id ?? '';
        $today = date("m/d/Y");

        $effdate = $policyId->effective_date;
        $expdate = $policyId->effective_date;

        $paymentplan = $request->paymentplan;
        
        $name = $customers->company_name;
        $address = $customers->address.','.$customers->city.' '.$customers->state.'-'.$customers->zip;
        $businessphone = $customers->telephone1;
        $website = $customers->websitenew ?? '';
        $typeofantity = $customers->typeofantity ?? '';

        $agentname = $agentcontact->fname.' '.$agentcontact->mname.' '.$agentcontact->lname;
        $agentaddress = $agentcontact->address1.' , '.$agentcontact->address2;
        $agentemail = $agentcontact->email;
        $agenttelephone = $agentcontact->telephone1;
        $agentteltype = $agentcontact->telephone1_type;
        $agenttelephoneo = $agentcontact->telephone2 ?? '';
        $agentteltypeo = $agentcontact->telephone2_type ?? '';
        $agentcountry = $agentcontact->country;
        $agentcity = $agentcontact->city;
        $agentstate = $agentcontact->state;
        $agentzip = $agentcontact->zip;

        $ft = $request->fulltime;
        $pt = $request->parttime;
        $ar = $request->annualrevenue;
        $oa = $request->occupiedarea;
        $pa = $request->opentopublica;
        $ba = $request->totalbuidinga;
        $yn = $request->leasedtoother;

        $parentcn = $request->parentcompany;
        $prd = $request->prelationdescription;
        $po = $request->powne;
        $subsidairycn = $request->subsidiarycompany;
        $srd = $request->srelationdescription;
        $so = $request->sowne;
        $chemical = $request->explosivechemicals;
        $lineb = $request->lineofb;
        $policyn = $request->policyn;
        $pastlose = $request->pastlosses;
        $property = $request->propertyinsurance;
        $ud = $request->occurdate;
        $ue = $request->explanation;
        $ur = $request->resolution;
        $rdu = $request->resolvedate;
        $fd = $request->occurdatef;
        $fe = $request->explanationf;
        $fr = $request->resolutionf;
        $rdf = $request->resolvedatef;
        $jd = $request->occurdatej;
        $je = $request->explanationj;
        $jr = $request->resolutionj;
        $rdj = $request->resolvedatej;
        $nametrust = $request->hasbusiness;
        $acord815 = $request->anyforeignopersttons;
        $businessv = $request->doesapplicant;
        $olo = $request->doesapplicantol;
        $hoo = $request->doesapplicantoo;

        $oo = $request->occurancedateone;
        $ot = $request->occurancedatetwo;
        $oth = $request->occurancedatethree;
        $lo = $request->lineone;
        $lt = $request->linetwo;
        $lth = $request->linethree;
        $oco = $request->occurateclaimone;
        $oct = $request->occurateclaimtwo;
        $octh = $request->occurateclaimthree;
        $do = $request->dateofone;
        $dt = $request->dateoftwo;
        $dth = $request->dateofthree;
        $ao = $request->amountpaidone;
        $at = $request->amountpaidtwo;
        $ath = $request->amountpaidthree;
        $aro = $request->amountresone;
        $art = $request->amountrestwo;
        $arth = $request->amountresthree;
        $sbo = $request->subrogone;
        $sbt = $request->subrogtwo;
        $sbth = $request->subrogthree;
        $coo = $request->claimopenone;
        $cot = $request->claimopentwo;
        $coth = $request->claimopenthree;

        $linbusiness = $request->linbusiness;
        $billingplan = $request->billingplan;
        $attchment = $attchments->ATTACHMENTS;
        $citylimits = $request->citylimits;
        $interest = $request->interest;
        $natureofbusiness = $request->natureofbusiness;
        $additionalinterest = $request->additionalinterest;
        $formsafety = $request->formsafety;
        $policycoverage = $request->policycoverage;
        $losshistory = $request->losshistory; 

        //form 126
        $pr = $request->products;
        $gl = $request->generalaggegate;
        $ad = $request->advertising;
        $oc = $request->occurrence;
        $md = $request->medical;
        $cr = $request->coverages;
        $de = $request->deductibles;
        $dm = $request->damage;
        $emp = $request->employee;
        $it = $request->interested;
        $add = $request->address;
        $gr1 = $request->general1;
        $gr2 = $request->general2;
        $gr3 = $request->general3;
        $gr4 = $request->general4;
        $gr5 = $request->general5;
        $gr6 = $request->general6;
        $gr7 = $request->general7;
        $gr8 = $request->general8;
        $gr9 = $request->general9;
        $gr10 = $request->general10;
        $gr11 = $request->general11;
        $gr12 = $request->general12;
        $gr13 = $request->general13;
        $gr14 = $request->general14;
        $gr15 = $request->general15;
        $gr16 = $request->general16;
        $gr17 = $request->general17;
        $gr18 = $request->general18;
        $gr19 = $request->general19;
        $gr20 = $request->general20;
        $gr21 = $request->general21;
        $fl = $request->fulltimess;
        $prt = $request->parttimess;
        $pre = $request->premises;
        $ppr = $request->pproducts;
        $ot = $request->other;
        $rs = $request->restrictions;
        $lc = $request->location;
        $bl = $request->building;
        $itc = $request->itemclass;
        $itm = $request->itemss;
        $loc = $request->loc;
        $loc1 = $request->loc1;
        $loc2 = $request->loc2;
        $haz = $request->haz;
        $haz1 = $request->haz1;
        $haz2 = $request->haz2;
        $classification = $request->classification;
        $classification1 = $request->classification1;
        $classification2 = $request->classification2;
        $classcode = $request->classcode;
        $classcode1 = $request->classcode1;
        $classcode2 = $request->classcode2;
        $premiumbasis = $request->premiumbasis;
        $premiumbasis1 = $request->premiumbasis1;
        $premiumbasis2 = $request->premiumbasis2;
        $exposure = $request->exposure;
        $exposure1 = $request->exposure1;
        $exposure2 = $request->exposure2;
        $terr = $request->terr;
        $terr1 = $request->terr1;
        $terr2 = $request->terr2;
        $premops = $request->premops;
        $premops1 = $request->premops1;
        $premops2 = $request->premops2;
        $scproducts = $request->scproducts;
        $scproducts1 = $request->scproducts1;
        $scproducts2 = $request->scproducts2;
        $ppremops = $request->ppremops;
        $ppremops1 = $request->ppremops1;
        $ppremops2 = $request->ppremops2;
        $spcproducts = $request->spcproducts;
        $spcproducts1 = $request->spcproducts1;
        $spcproducts2 = $request->spcproducts2;
        $limit = $request->limit;
        $tm = $request->itme;

        /* form 140 */

        $fpremises = $request->fpremises;
        $street = $request->street;
        $fbuilding = $request->fbuilding;
        $bdescription = $request->bdescription;
        $sbinsurance = $request->sbinsurance;
        $famount = $request->famount;
        $coins = $request->coins;
        $valuation = $request->valuation;
        $causeloss = $request->causeloss;
        $inflation = $request->inflation;
        $ded = $request->ded;
        $blkt = $request->blkt;
        $fcondition = $request->fcondition;
        $fbusines = $request->fbusines;
        $fcoverage = $request->fcoverage;
        $pdescription = $request->pdescription;
        $flimit = $request->flimit;
        $deductible = $request->deductible;
        $refrig = $request->refrig;
        $breakdown = $request->breakdown;
        $sinkhole = $request->sinkhole;
        $propertys = $request->propertys;
        $fside = $request->fside;
        $fconstruction = $request->fconstruction;
        $fdistance = $request->fdistance;
        $fdistance1 = $request->fdistance1;
        $fdistric = $request->fdistric;
        $fnumber = $request->fnumber;
        $fprot = $request->fprot;
        $stories = $request->stories;
        $fbasm = $request->fbasm;
        $fbuilt = $request->fbuilt;
        $ftotal = $request->ftotal;
        $fbldg = $request->fbldg;
        $ftaxcode = $request->ftaxcode;
        $froof = $request->froof;
        $fother = $request->fother;
        $haz2 = $request->haz2;
        $fwind = $request->fwind;
        $fboiler = $request->fboiler;
        $fboiler1 = $request->fboiler1;
        $fprimary = $request->fprimary;
        $finsurance = $request->finsurance;
        $fsecondary = $request->fsecondary;
        $fplaced = $request->fplaced;
        $fright = $request->fright;  
        $fexposure = $request->fexposure;
        $fdistances = $request->fdistances;
        $frear = $request->frear;
        $fburglar = $request->fburglar;
        $fcertificate = $request->fcertificate;
        $fdate = $request->fdate;
        $fdeductibles = $request->fdeductibles;
        $falarm = $request->falarm;
        $fextent = $request->fextent;
        $fgrade = $request->fgrade;
        $fguards = $request->fguards;
        $fpremises = $request->fpremises;
        $fsprink = $request->fsprink;
        $fmanu = $request->fmanu;
        $fintrest = $request->fintrest;
        $fsdrank = $request->fsdrank;
        $frefrences = $request->frefrences;
        $flocations = $request->flocations;
        $fbuild = $request->fbuild;
        $fitemc = $request->fitemc;
        $fitmvs = $request->fitmvs;
        $fitdescr = $request->fitdescr;
        $fhistricalL = $request->fhistricalL;
        $fremark = $request->fremark;
        $fremark2 = $request->fremark2;

        /* form 25 */
        $insurer = $request->insurer;
        $insurer1 = $request->insurer1;
        $insurer2 = $request->insurer2;
        $insurer3 = $request->insurer3;
        $insurer4 = $request->insurer4;
        $insurer5 = $request->insurer5;
        $insurer6 = $request->insurer6;
        $insurer7 = $request->insurer7;
        $insurer8 = $request->insurer8;
        $insurer9 = $request->insurer9;
        $insurer10 = $request->insurer10;
        $insurer11 = $request->insurer11;
        $insurer12 = $request->insurer12;
        $insurer13 = $request->insurer13;
        $insurer14 = $request->insurer14;
        $insurer15 = $request->insurer15;
        $insurer16 = $request->insurer16;
        $insurer17 = $request->insurer17;
        $insurer18 = $request->insurer18;
        $insurer19 = $request->insurer19;
        $insurer20 = $request->insurer20;
        $insurer21 = $request->insurer21;
        $insurer22 = $request->insurer22;
        $insurer23 = $request->insurer23;
        $insurer24 = $request->insurer24;
        $insurer25 = $request->insurer25;
        $insurer26 = $request->insurer26;
        $insurer27 = $request->insurer27;
        $insurer28 = $request->insurer28;
        $insurer29 = $request->insurer29;  
        $insurer30 = $request->insurer30;

        $named = $request->named;
        $named1 = $request->named1;
        $named2 = $request->named2;
        $named3 = $request->named3;
        $named4 = $request->named4;
        $named5 = $request->named5;
        $named6 = $request->named6;
        $named7 = $request->named7;
        $named8 = $request->named8;
        $named9 = $request->named9;
        $named10 = $request->named10;
        $named11 = $request->named11;
        $named12 = $request->named12;
        $named13 = $request->named13;
        $named14 = $request->named14;

        if (preg_match('/^data:image\/(\w+);base64,/', $request->signature, $matches)) {
            $signatureImageData = base64_decode(substr($request->signature, strpos($request->signature, ',') + 1));
            $extension = $matches[1]; 
            $filename = 'signature_' . time() . '.' . $extension;
            $path = public_path('signature');

            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }

            file_put_contents($path . '/' . $filename, $signatureImageData);
            $sign = '<img src="' . asset("public/signature/" . $filename) . '" alt="Signature">';
        } else {
        }

        if (preg_match('/^data:image\/(\w+);base64,/', $request->tssignature, $matches)) {
            $tssignatureImageData = base64_decode(substr($request->tssignature, strpos($request->tssignature, ',') + 1));
            $extension = $matches[1]; 
            $tsfilename = 'tssignature_' . time() . '.' . $extension;
            $tspath = public_path('tssignature');
           

            if (!file_exists($tspath)) {
                mkdir($tspath, 0755, true);
            }

            file_put_contents($tspath . '/' . $tsfilename, $tssignatureImageData);
            $tssign = '<img src="' . asset("public/tssignature/" . $tsfilename) . '" alt="Signature">';
        } else {
        }

        if (preg_match('/^data:image\/(\w+);base64,/', $request->appsignature, $appmatches)) {
            $appsignatureImageData = base64_decode(substr($request->appsignature, strpos($request->appsignature, ',') + 1));
            $appextension = $appmatches[1]; 
            $appfilename = 'appsignature_' . time() . '.' . $appextension;
            $apppath = public_path('appsignature');

            if (!file_exists($apppath)) {
                mkdir($apppath, 0755, true);
            }

            file_put_contents($apppath . '/' . $appfilename, $appsignatureImageData);
            $appsign = '<img src="' . asset("public/appsignature/" . $appfilename) . '" alt="Signature">';
        } else {
        }

        $str = $form->description;

        if ($str != '') {

            $array_values = array($effectivedate, $agentid, $companyname, $today, $contactname, $phoneno, $faxno, $email, $agentId, $expdate, $effdate, $paymentplan, $name, $address, $businessphone, $website, $agentname, $agentemail, $agentcountry, $agentcity, $agentstate, $agentzip, $agentaddress, $ft, $pt, $ar, $oa, $pa, $ba, $yn, $parentcn, $prd, $po, $subsidairycn, $srd, $so, $chemical, $lineb, $policyn, $pastlose, $property, $ud, $ue, $ur, $rdu, $fd, $fe, $fr, $rdf, $jd, $je, $jr, $rdj, $nametrust, $acord815, $businessv, $olo, $hoo, $oo, $ot, $oth, $lo, $lt, $lth, $oco, $oct, $octh, $do, $dt, $dth, $ao, $at, $ath, $aro, $art, $arth, $sbo, $sbt, $sbth, $coo, $cot, $coth, $sign, $appsign, $tssign, $numone, $numtwo, $numthree, $primeone, $primetwo, $primethree, $effone, $efftwo, $effthree, $expone, $exptwo, $expthree, $yone, $ytwo, $ythree, $agenttelephone, $agenttelephoneo, $pr, $gl, $ad, $oc, $dm, $md, $emp,
              $add, $gr1, $gr2, $gr3, $gr4, $gr5, $gr6, $gr7, $gr8, $gr9, $gr10, $gr11, $gr12, $gr13, $gr14, $gr15, $gr16, $gr17, $gr18, $gr19, $gr20, $gr21, $fl, $prt, $tm, $pre, $ppr, $ot, $rs, $lc, $bl, $itc, $itm,
             $loc, $loc1, $loc2, $haz, $haz1, $haz2, $classification, $classification1, $classification2, $classcode, $classcode1, $classcode2, $premiumbasis, $premiumbasis1, $premiumbasis2, $exposure, $exposure1, $exposure2, $terr, $terr1, $terr2, $premops, $premops1, $premops2, $scproducts, $scproducts1, $scproducts2, $ppremops, $ppremops1, $ppremops2, $spcproducts, $spcproducts1, $spcproducts2,
              $fpremises, $street, $fbuilding, $bdescription, $sbinsurance, $famount, $coins, $valuation, $causeloss, $inflation, $ded, $blkt, $fcondition, $fbusines, $fcoverage, $pdescription, $flimit, $deductible, $refrig, $sinkhole, $propertys, $fside, $fconstruction, $fdistance, $fdistance1, $fdistric, $fnumber, $fprot, $stories, $fbasm, $fbuilt, $ftotal, $fbldg, $ftaxcode, $froof, $fother, $fwind, $fboiler, $fboiler1, $finsurance, $fplaced, $fright, $fexposure, $fdistances, $frear, $fburglar, $fcertificate, $fdate, $falarm, $fextent, $fgrade, $fguards, $fpremises, $fsprink, $fmanu, $fsdrank, $frefrences, $flocations, $fbuild, $fitemc, $fitmvs, $fitdescr, $fhistricalL, $fremark, $fremark2,
              $insurer, $insurer1, $insurer2, $insurer3, $insurer7, $insurer8, $insurer9, $insurer10, $insurer11, $insurer12, $insurer13, $insurer14, $insurer15, $insurer16, $insurer17, $insurer18, $insurer19, $insurer20, $insurer21, $insurer22, $insurer23, $insurer24, $insurer25, $insurer26, $insurer27, $insurer28, $insurer29, $insurer30,
              $named, $named1, $named2, $named3, $named4, $named5, $named6, $named7, $named8, $named9, $named10, $named11, $named12, $named13);

            $arr = array("{(effectivedate)}", "{(agentid)}", "{(companyname)}", "{(tod)}", "{(contactname)}", "{(phoneno)}", "{(faxno)}", "{(email)}", "{(id)}", "{(ex)}","{(ef)}", "{(payp)}", "{(name)}", "{(address)}", "{(bphone)}", "{(website)}", "{(aname)}", "{(aemail)}", "{(acounty)}", "{(acity)}", "{(astate)}", "{(azip)}", "{(aaddress)}", "{(ft)}", "{(pt)}", "{(ar)}", "{(oa)}", "{(pa)}", "{(ba)}", "{(yn)}", "{(parentcn)}", "{(prd)}", "{(po)}", "{(subsidairycn)}", "{(srd)}", "{(so)}", "{(chemical)}", "{(line)}", "{(policyn)}", "{(pastlose)}", "{(property)}", "{(ud)}", "{(ue)}", "{(ur)}" ,"{(rdu)}", "{(fd)}", "{(fe)}", "{(fr)}", "{(rdf)}", "{(jd)}", "{(je)}", "{(jr)}", "{(rdj)}", "{(nametrust)}", "{(acord815)}", "{(businessv)}", "{(olo)}",  "{(hoo)}", "{(oo)}", "{(ot)}", "{(oth)}", "{(lo)}", "{(lt)}", "{(lth)}", "{(oco)}", "{(oct)}", "{(octh)}", "{(do)}", "{(dt)}", "{(dth)}", "{(ao)}", "{(at)}", "{(ath)}", "{(aro)}", "{(art)}", "{(arth)}", "{(sbo)}", "{(sbt)}", "{(sbth)}", "{(coo)}", "{(cot)}", "{(coth)}", "{(sign)}", "{(as)}", "{(tssign)}", "{(no)}", "{(nt)}", "{(ntt)}", "{(o)}", "{(t)}", "{(f)}", "{(eo)}", "{(d)}", "{(eth)}", "{(xo)}", "{(xt)}", "{(xtt)}","{(yone)}","{(ytwo)}", "{(ythree)}", "{(phonea)}", "{(phonet)}", "{(pr)}", "{(gl)}", "{(ad)}", "{(oc)}", "{(dm)}", "{(md)}", "{(emp)}",
             "{(add)}", "{(gr1)}", "{(gr2)}", "{(gr3)}", "{(gr4)}", "{(gr5)}", "{(gr6)}", "{(gr7)}", "{(gr8)}", "{(gr9)}", "{(gr10)}", "{(gr11)}", "{(gr12)}", "{(gr13)}", "{(gr14)}", "{(gr15)}", "{(gr16)}", "{(gr17)}", "{(gr18)}", "{(gr19)}", "{(gr20)}", "{(gr21)}", "{(fl)}", "{(prt)}", "{(tm)}", "{(pre)}", "{(ppr)}", "{(ot)}", "{(rs)}", "{(lc)}", "{(bl)}", "{(itc)}", "{(itm)}", "{(loc)}", "{(loc1)}", "{(loc2)}", "{(haz)}", "{(haz1)}", "{(haz2)}", "{(classification)}", "{(classification1)}", "{(classification2)}", "{(classcode)}", "{(classcode1)}", "{(classcode2)}", "{(premiumbasis)}", "{(premiumbasis1)}", "{(premiumbasis2)}", "{(exposure)}", "{(exposure1)}", "{(exposure2)}", "{(terr)}", "{(terr1)}", "{(terr2)}", "{(premops)}", "{(premops1)}", "{(premops2)}", "{(scproducts)}", "{(scproducts1)}", "{(scproducts2)}", "{(ppremops)}", "{(ppremops1)}", "{(ppremops2)}", "{(spcproducts)}", "{(spcproducts1)}", "{(spcproducts2)}",
             "{(fpremises)}", "{(street)}", "{(fbuilding)}", "{(bdescription)}", "{(sbinsurance)}", "{(famount)}", "{(coins)}", "{(valuation)}", "{(causeloss)}", "{(inflation)}", "{(ded)}", "{(blkt)}", "{(fcondition)}", "{(fbusines)}", "{(fcoverage)}", "{(pdescription)}", "{(flimit)}", "{(deductible)}", "{(refrig)}", "{(sinkhole)}", "{(propertys)}", "{(fside)}", "{(fconstruction)}", "{(fdistance)}", "{(fdistance1)}", "{(fdistric)}", "{(fnumber)}", "{(fprot)}", "{(stories)}", "{(fbasm)}", "{(fbuilt)}",
             "{(ftotal)}", "{(fbldg)}", "{(ftaxcode)}", "{(froof)}", "{(fother)}", "{(fwind)}", "{(fboiler)}", "{(fboiler1)}", "{(finsurance)}", "{(fplaced)}", "{(fright)}", "{(fexposure)}", "{(fdistances)}", "{(frear)}", "{(fburglar)}", "{(fcertificate)}", "{(fdate)}", "{(falarm)}", "{(fextent)}", "{(fgrade)}", "{(fguards)}", "{(fpremises)}", "{(fsprink)}", "{(fmanu)}", "{(fsdrank)}", "{(frefrences)}", "{(flocations)}", "{(fbuild)}", "{(fitemc)}", "{(fitmvs)}", "{(fitdescr)}", "{(fhistricalL)}", "{(fremark)}", "{(fremark2)}",
             "{(insurer)}", "{(insurer1)}", "{(insurer2)}", "{(insurer3)}", "{(insurer7)}", "{(insurer8)}", "{(insurer9)}", "{(insurer10)}", "{(insurer11)}", "{(insurer12)}", "{(insurer13)}", "{(insurer14)}", "{(insurer15)}", "{(insurer16)}", "{(insurer17)}", "{(insurer18)}", "{(insurer19)}", "{(insurer20)}", "{(insurer21)}", "{(insurer22)}", "{(insurer23)}", "{(insurer24)}", "{(insurer25)}", "{(insurer26)}", "{(insurer27)}", "{(insurer28)}", "{(insurer29)}", "{(insurer30)}",
             "{(named)}", "{(named1)}", "{(named2)}", "{(named3)}", "{(named4)}", "{(named5)}", "{(named6)}", "{(named7)}", "{(named8)}", "{(named9)}", "{(named10)}", "{(named11)}", "{(named12)}", "{(named13)}");
              
            $new = '';
            
            for ($i = 0; $i < count($arr); $i++) {

                if ($i == 0) {

                    $new = str_replace($arr[$i], $array_values[$i], $str);
                } else {

                    $new = str_replace($arr[$i], $array_values[$i], $new);
                }
            }

            $file = $new;

            

            $data = array('file' => $file, 'doctype' => 'content', 'billingplan' => $billingplan, 'linbusiness' => $linbusiness, 'attchment' => $attchment, 'agentteltype' => $agentteltype, 'agentteltypeo' => $agentteltypeo, 'citylimits' => $citylimits, 'interest' => $interest, 'natureofbusiness' => $natureofbusiness, 'additionalinterest' => $additionalinterest, 'typeofantity' => $typeofantity, 'formsafety' => $formsafety, 'policycoverage' => $policycoverage, 'losshistory' => $losshistory,
            'coverages' => $cr, 'deductibles' => $de, 'limit' => $limit, 'interested' => $it, 'breakdown' => $breakdown, 'sinkhole' => $sinkhole, 'fwind' => $fwind, 'fprimary' => $fprimary, 'fsecondary' => $fsecondary, 'fdeductibles' => $fdeductibles, 'fintrest' => $fintrest, 'insurer4' => $insurer4, 'insurer5' => $insurer5, 'insurer6' => $insurer6, 'insurer19' => $insurer19);
        }

        return response()->json($data);
    }
    public function getpolicy(Request $request)
    {
        $policy = DB::table('customers')
                    ->where('id', $request->clientname)
                    ->first();

        return response()->json(['policy' => $policy]);

    } 
    public function getinsurancecompany(Request $request)
    {
        $company = DB::table('insurance_bond')
        ->leftJoin('insurancecompany', 'insurance_bond.insurance_id', '=', 'insurancecompany.id')
        ->where('insurance_bond.type_of_bond', $request->typebond)
        ->select('insurance_bond.*', 'insurancecompany.company_name', 'insurancecompany.id as insurancecompany_id') // customize fields
        ->get();

        return response()->json(['company' => $company]);

    }  
    public function getcompanyform(Request $request)
    {
        $companyIds = $request->input('companylist');

        // Ensure it's always an array
        if (!is_array($companyIds)) {
            $companyIds = [$companyIds];
        }

        $forms = DB::table('forms')
            ->whereIn('company', $companyIds)
            ->get();

        return response()->json($forms);
    }
    public function getbonddata(Request $request)
    {
        // Ensure the directory exists
        if (!file_exists(public_path('givetoclient'))) {
            mkdir(public_path('givetoclient'), 0755, true);
        }

        // Default response in case of failure
        $data = [
            'file' => '',
            'formno' => '',
            'bondform' => '',
            'businesstype' => '',
            'outstanding' => '',
            'lawsuits' => '',
            'bankruptcy' => '',
            'canceled' => '',
            'bankcontactname' => '',
            'bankname' => '',
            'bankaddress' => '',
            'contactphone' => '',
            'yearwithbank' => '',
            'creditline' => '',
            'priorsurety' => '',
            'nameowner' => '',
            'ssnowner' => '',
            'emailowner' => '',
            'dobowner' => '',
            'ownrent' => '',
            'addressowner' => '',
            'cityowner' => '',
            'stateowner' => '',
            'zipowner' => '',
            'phoneowner' => '',
            'spouseowner' => '',
            'networth' => '',
            'ownership' => '',
            'expindustry' => '',
            'finname' => '',
            'findate' => '',
            'doctype' => 'content'
        ];

        $companyList = $request->input('companylist');

        if (!is_array($companyList)) {
            // If it's a comma-separated string like "1,2,3", convert it
            $companyList = explode(',', $companyList);
        }

        // Fetch the form template for the given company
        $form = DB::table('forms')->whereIn('company', $companyList)->first();

        function clean_number($value) {
            return floatval(str_replace(',', '', $value));
        }

        // Total assets
        $totalassests = (
            clean_number($request->cashonhand) +
            clean_number($request->saveacc) +
            clean_number($request->iraacc) +
            clean_number($request->receivable) +
            clean_number($request->lifeins) +
            clean_number($request->stcbnd) +
            clean_number($request->homestd) +
            clean_number($request->invmnt) +
            clean_number($request->autosss) +
            clean_number($request->opp) +
            clean_number($request->oa)
        );

        // Total liabilities
        $totalnwandl = (
            clean_number($request->accpay) +
            clean_number($request->notepay) +
            clean_number($request->notepayother) +
            clean_number($request->insacc) +
            clean_number($request->loanlife) +
            clean_number($request->untax) +
            clean_number($request->morstd) +
            clean_number($request->mrgivst) +
            clean_number($request->olibts) +
            clean_number($request->tl) +
            clean_number($request->nw)
        );

        $formattedTotalAssets = number_format($totalassests, 2); // e.g., 23,324.00
        $formattedTotalLiabilities = number_format($totalnwandl, 2); // e.g., 18,547.25

        if ($form && !empty($form->description)) {
            // Placeholder keys and values
            $arr = [
                "{(obligeename)}", "{(effectivedate)}", "{(bondtype)}",
                "{(amount)}", "{(address)}", "{(city)}", "{(state)}", "{(zip)}", "{(applicantname)}", "{(maddress)}", "{(mcity)}", "{(mstate)}", "{(mzip)}", "{(mcounty)}", "{(mphone)}", "{(mfax)}", "{(explanation)}", "{(businessdate)}" ,"{(cashhand)}", "{(payacc)}",
                "{(accsav)}", "{(paynote)}", "{(accira)}", "{(othernote)}", "{(accnote)}", "{(accins)}", "{(inslife)}", "{(lli)}", "{(sbond)}", "{(taxunp)}", "{(reh)}", "{(moh)}", "{(rei)}", "{(mori)}", "{(atoyota)}", "{(old)}", "{(perpro)}", "{(tlia)}", "{(dao)}", 
                "{(awn)}", "{(totass)}", "{(tnotnwl)}"
            ];

            $array_values = [
                $request->Obligeename,
                $request->effectivedate,
                $request->typeofbond,
                $request->amount,
                $request->address,
                $request->city,
                $request->state,
                $request->zip,
                $request->applicantname,
                $request->maddress,
                $request->mcity,
                $request->mstate,
                $request->mzip,
                $request->mcounty,
                $request->mphone,
                $request->mfax,
                $request->explanation,
                $request->businessdate,
                $request->cashonhand,
                $request->accpay,
                $request->saveacc,
                $request->notepay,
                $request->iraacc,
                $request->notepayother,
                $request->receivable,
                $request->insacc,
                $request->lifeins,
                $request->loanlife,
                $request->stcbnd,
                $request->untax,
                $request->homestd,
                $request->morstd,
                $request->invmnt,
                $request->mrgivst,
                $request->autosss,
                $request->olibts,
                $request->opp,
                $request->tl,
                $request->oa,
                $request->nw,
                $formattedTotalAssets,
                $formattedTotalLiabilities
            ];

            // Replace placeholders
            $file = str_replace($arr, $array_values, $form->description);

            // Prepare response
            $data['file'] = $file;
            $data['formno'] = $form->formno;
            $data['bondform'] = $request->bondform;
            $data['outstanding'] = $request->outstanding;
            $data['lawsuits'] = $request->lawsuits;
            $data['bankruptcy'] = $request->bankruptcy;
            $data['canceled'] = $request->canceled;
            $data['businesstype'] = $request->businesstype;
            $data['bankcontactname'] = $request->bankcontact;
            $data['bankname'] = $request->bankname;
            $data['bankaddress'] = $request->bankaddress;
            $data['contactphone'] = $request->contactphone;
            $data['yearwithbank'] = $request->yearwithbank;
            $data['creditline'] = $request->creditline;
            $data['priorsurety'] = $request->priorsurety;
            
            $data['nameowner'] = $request->nameowner;
            $data['ssnowner'] = $request->ssnowner;
            $data['emailowner'] = $request->emailowner;
            $data['dobowner'] = $request->dobowner;
            $data['ownrent'] = $request->ownrent;
            $data['addressowner'] = $request->addressowner;
            $data['cityowner'] = $request->cityowner;
            $data['stateowner'] = $request->stateowner;
            $data['zipowner'] = $request->zipowner;
            $data['phoneowner'] = $request->phoneowner;
            $data['spouseowner'] = $request->spouseowner;
            $data['networth'] = $request->networth;
            $data['ownership'] = $request->ownership;
            $data['expindustry'] = $request->expindustry;
            $data['finname'] = $request->finname;
            $data['findate'] = $request->findate;
        }

        return response()->json($data);
    }
}

