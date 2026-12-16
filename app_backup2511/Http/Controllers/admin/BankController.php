<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Models\Bank;
use App\Models\employee_admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
class BankController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bankmaster = Bank::All();
        $in_active_bank= DB::table('bankmaster')->select('client_id','bankname')->where('is_active_flag',0)->orderBy('id', 'DESC')->get();
        $bankdata = DB::table('bankmaster')->orderBy('bankname', 'ASC')->get();
        $employee = DB::table('employees')->select('employees.*', 'utilities.id as uid', 'utilities.utilitiesname as uname', 'insurance_companies.id as iid', 'insurance_companies.insurance_company as iname')
            ->leftJoin('utilities', function ($join) {
                $join->on('utilities.id', '=', 'employees.utilitiesname');
            })
            ->leftJoin('insurance_companies', function ($join) {
                $join->on('insurance_companies.id', '=', 'employees.insurance_company');
            })
            ->where('employees.types', 'Vendor')->orderBy('employees.business_name', 'ASC')->get();
            $employeee = DB::table('employees')->select('employees.*', 'utilities.id as uid', 'utilities.utilitiesname as uname', 'insurance_companies.id as iid', 'insurance_companies.insurance_company as iname')
        ->leftJoin('utilities', function ($join) {
            $join->on('utilities.id', '=', 'employees.utilitiesname');
        })
        ->leftJoin('insurance_companies', function ($join) {
            $join->on('insurance_companies.id', '=', 'employees.insurance_company');
        })
        ->where('employees.type', 'Employer')->orderBy('employees.business_name', 'ASC')->get();
        $admin_lender = DB::table('admin_lender')->select('admin_lender.*','admin_lender_master.lendertype')->join('admin_lender_master','admin_lender_master.id','=','admin_lender.lendor_type')->orderBy('name', 'ASC')->get();


        return view('/Mohan-BA-Admin/bank-master/bank',compact('bankmaster','in_active_bank','bankdata','employee','employeee','admin_lender'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countriesmaster = DB::table('countriesmaster')->orWhereIn('id', [101,233])->orderBy('iso3','ASC')->get();
        $statedata = DB::table('statesmaster')->select('state_code as state','id')->where('country_id',233)->orderBy('state_code','ASC')->take(1000)->get();
        return view('/Mohan-BA-Admin/bank-master/create',compact(['countriesmaster','statedata']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    /* public function store(Request $request)
    {
        $this->validate($request,[
            'bankname' => 'required',
            'bankaddress' => 'required',
            'routingnumber' => 'required|unique:bankmaster',
            'contactnumber' => 'required',
            'bankwebsite' => 'required'
        ]); 
        $bank= new Bank;
        $bank->bankname=$request->bankname;
        $bank->bankaddress=$request->bankaddress;
        $bank->routingnumber=$request->routingnumber;
        $bank->contactnumber=$request->contactnumber;
        $bank->bankwebsite=$request->bankwebsite;
        $bank->save(); */

public function store(Request $request)
{
/* dd($request->all()); */
  $this->validate($request,[
    'bankname'=>'required|unique:bankmaster,bankname',
    'routingnumber'=>'required',                    
  ]);
  if(isset($request->is_active_flag)){
    $is_active_flag=1;
  }else{

    $is_active_flag=0;

  }

  if ($request->hasFile('bcard')) {

    $filname = $request->bcard->getClientOriginalName();

    s3_upload(
        $request->bcard,
        'internal/employeeimage',
        's3',
        $filname
    );

} else {

    $filname = '';

}

  $bankname = $request->bankname;

  $bank_countryId=isset($request->bank_countryId) ? $request->bank_countryId:"";

  $bankcity=isset($request->bankcity) ? $request->bankcity:"";

  $bankstate=isset($request->bankstate) ? $request->bankstate:"";

  $bankzip=isset($request->bankzip) ? $request->bankzip:"";

  $bankaddress=isset($request->bankaddress) ? $request->bankaddress:"";

  $routingnumber =  implode(", ", $request->routingnumber);

  $routingnumber2 =  implode(", ", $request->routingnumber2);

  $routingnumber3 =  implode(", ", $request->routingnumber3);

  $contactnumber = $request->contactnumber;

  $support_contactnumber = $request->support_contactnumber;

  $csr_contactnumber = $request->csr_contactnumber;

  $bankwebsite = $request->bankwebsite;

  $bankphonetype = $request->bankphonetype;

  $banknumber=isset($request->banknumber) ? $request->banknumber:"";

  if (!empty($request->business_type)) {
            $business_types = implode(",", $request->business_type);
        } else {
            $business_types = '';
        }

   $basicinfo  = DB::table('bankmaster')

  ->insertGetId([ 

   'bankname' =>$bankname,

   'bank_countryId' =>$bank_countryId,

   'bankcity' =>$bankcity,

   'bankstate' =>$bankstate,

   'bankzip' =>$bankzip,

   'bankaddress' =>$bankaddress,

   'routingnumber' =>$routingnumber,

   'routingnumber2' =>$routingnumber2,

   'routingnumber3' =>$routingnumber3,

   'contactnumber' =>$contactnumber,

   'banknumber' =>$banknumber,

   'support_contactnumber' =>$support_contactnumber,

   'csr_contactnumber' =>$csr_contactnumber,

   'bankwebsite' =>$bankwebsite,

   'bankphonetype'=>$bankphonetype,

   'is_active_flag'=>"1",

   'business_type' =>$business_types,

   'bcard' => $filname,

 ]);



  /* Contact Info  Info*/

  DB::table('bank_lender_contact_userinfos')->insertGetId([ 

    'b_v_o_id'=> $basicinfo,

    'contact_type'=> "Bank",

    'contact_nametype'   =>   $request->contact_nametype,

    'contact_first_name'   =>   $request->contact_first_name,

    'contact_middle_name'   =>   $request->contact_middle_name,

    'contact_last_name'   =>   $request->contact_last_name,

    'contact_address'   =>   $request->contact_address,

    'contact_address1'   =>   $request->contact_address1,

    'contact_city'   =>   $request->contact_city,

    'contact_state'   =>   $bankstate,

    'contact_zip'   =>   $request->contact_zip,

    'contact_telno1'   =>   $request->contact_telno1,

    'contact_telno2'   =>   $request->contact_telno2,

    'contact_email'   =>   $request->contact_email,

    'is_primary'=>1

  ]);

  if(!empty($request->notes))
    {
      $currentDate = date('Y-m-d');
      $currentDay = date('l'); 
      $currentTime = date('H:i:s');

       foreach ($request->notes as $key => $value) {
            DB::table('notes_sheet')->insertGetId([  /*borrower   Info*/
                 'notes' =>   $value,
                 'bankid'   => $basicinfo,
                 'notetype_user'=>$request->type,
                 'creattiondate'=> $currentDate,
                 'noteday'=>  $currentDay ,
                 'notetime'=>   $currentTime,
                 'notesrelatedcat' => "Permenant Note",
                 'created_by' => 'Admin',
                 'noterelated' => 4 ]);
        } 
    }
    
  if(!empty($request->conversationsheet))
    {
      $currentDate = date('Y-m-d');
      $currentDay = date('l'); 
      $currentTime = date('H:i:s');

       foreach ($request->conversationsheet as $key => $value) {
            DB::table('conversation_sheet')->insertGetId([  
                 'condescription' =>   $value,
                 'bankid'   => $basicinfo,
                 'type_user'=>$request->type,
                 'creattiondate'=> $currentDate,
                 'day'=>  $currentDay ,
                 'time'=>   $currentTime,
                 'conrelatedname' => 30
                 ]);
        } 
    }

    if(!empty($business_types)){
     DB::table('product_info')->insertGetId([  
                 'productid'   => 1,
                 'lenderproducts'=>$business_types,
                 'lender_id'=> $basicinfo
                 ]);
      }
       return redirect('Ganesh-Admin/residentialLendor')->with('success','Seccessfully add Bank');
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
        $emp = employee_admin::where('id',$id)->first();
        $bankdata= DB::table('bankmaster')->where('id','=',$id)->first();
        $countriesmaster = DB::table('countriesmaster')->orWhereIn('id', [101,233])->orderBy('iso3','ASC')->get();
        /* $bank = Bank::where('id',$id)->first();  */
        $contact_info= DB::table('bank_lender_contact_userinfos')->where('b_v_o_id','=',$id)->where('contact_type','=',"Bank")->get();
        $statedata = DB::table('statesmaster')->select('state_code as state','id')->where('country_id',233)->orderBy('state_code','ASC')->take(1000)->get();
  $relatedNames = DB::table('relatednames')->get();
  $NotesNames = DB::table('notesrelateds')->get();
  $insuranceCompany = DB::table('insurancecompany')->get();
  $customers = DB::table('customers')->get();
  $agentBroker = DB::table('agents')->get();
  $all_bankmaster= DB::table('bankmaster')->orderby('bankname','ASC')->get();
  $listemployeeuser = DB::table('employees')->where('fname','!=','')->where('lname','!=','')->orderBy('fname', 'ASC')->get();
  $listbank = DB::table('bankmaster')->get();
 /*  $conversation = DB::table('conversation_sheet as t1')
    ->select('t1.*', 't2.id as ids', 't2.relatednames')
    ->join('relatednames as t2', function ($join) {
        $join->on('t2.id', '=', 't1.conrelatedname');
    })
    ->where('t1.bankid', '=', $id)
    ->get(); */
    $conversation = DB::table('conversation_sheet')->where('type_user' , 'Bank')->get();

    $permenant_note = DB::table('notes_sheet as t1')->select('t1.*', 't2.id as ids', 't2.notesrelated')
    ->Join('notesrelateds as t2', function ($join) {
      $join->on('t2.id', '=', 't1.noterelated');
    })
    ->where('t1.bankid', '=', $id)->where('t1.notesrelatedcat','=','Permenant Note')->get();

  $temporary_note = DB::table('notes_sheet as t1')->select('t1.*', 't2.id as ids', 't2.notesrelated')
  ->Join('notesrelateds as t2', function ($join) {
    $join->on('t2.id', '=', 't1.noterelated');
  })
  ->where('t1.bankid', '=', $id)->where('t1.notesrelatedcat','=','Temporary Note')
  ->get();
        return view('/Mohan-BA-Admin/bank-master/edit',compact(['listbank','agentBroker','customers','insuranceCompany','emp','listemployeeuser','statedata','bankdata','countriesmaster','contact_info','conversation','relatedNames','all_bankmaster','permenant_note','temporary_note','NotesNames']));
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

 $this->validate($request,[

  'bankname'=>'unique:bankmaster,bankname,' . $id,

  'routingnumber'=>'required',

]);

  if ($request->hasFile('bcard')) {

    $filname = $request->bcard->getClientOriginalName();

    s3_upload(
        $request->bcard,
        'internal/employeeimage',
        's3',
        $filname
    );

} else {

    $filname = '';

}

 $bankname =$request->bankname; 

 $bank_countryId=isset($request->bank_countryId) ? $request->bank_countryId:"";

 $bankcity=isset($request->bankcity) ? $request->bankcity:"";

 $bankstate=isset($request->bankstate) ? $request->bankstate:"";

 $bankzip=isset($request->bankzip) ? $request->bankzip:"";

 $bankaddress=isset($request->bankaddress) ? $request->bankaddress:"";

 $banknumber=isset($request->banknumber) ? $request->banknumber:"";

 $routingnumber =  implode(", ", $request->routingnumber);

 $routingnumber2 =  implode(", ", $request->routingnumber2);

 $routingnumber3 =  implode(", ", $request->routingnumber3);

 $contactnumber = $request->contactnumber;

 $support_contactnumber = $request->support_contactnumber;

 $csr_contactnumber = $request->csr_contactnumber;

 $bankwebsite = $request->bankwebsite;



 if(isset($request->is_active_flag)){

  $is_active_flag=1;

  $is_active_status=1;

}else{

  $is_active_flag=0;

  $is_active_status=0;

}

if(isset($request->routingnumber_flag)){

  $routingnumber_flag=$request->routingnumber_flag;

}else{

  $routingnumber_flag=0;

}
if($request->bcard != ''){
$returnValue = DB::table('bankmaster')->where('id', '=', $id)

->update([ 

 'bankname' =>$bankname,

 'banknumber' =>$banknumber,

 'bank_countryId' =>$bank_countryId,

 'bankcity' =>$bankcity,

 'bankstate' =>$bankstate,

 'bankzip' =>$bankzip,

 'bankaddress' =>$bankaddress,

 'routingnumber' =>$routingnumber,

 'routingnumber2' =>$routingnumber2,

 'routingnumber3' =>$routingnumber3,

 'contactnumber' =>$contactnumber,

 'contactnumber' =>$contactnumber,

 'bankwebsite' =>$bankwebsite,

 'is_active_flag'=>$is_active_flag,

 'is_active_status'=>$is_active_status,

 'routingnumber_flag'=>$routingnumber_flag,

 'support_contactnumber'=>$support_contactnumber,

 'csr_contactnumber'=>$csr_contactnumber,

 'bcard'=>$filname,

]);
} else {
$returnValue = DB::table('bankmaster')->where('id', '=', $id)

->update([ 

 'bankname' =>$bankname,

 'banknumber' =>$banknumber,

 'bank_countryId' =>$bank_countryId,

 'bankcity' =>$bankcity,

 'bankstate' =>$bankstate,

 'bankzip' =>$bankzip,

 'bankaddress' =>$bankaddress,

 'routingnumber' =>$routingnumber,

 'routingnumber2' =>$routingnumber2,

 'routingnumber3' =>$routingnumber3,

 'contactnumber' =>$contactnumber,

 'bankwebsite' =>$bankwebsite,

 'is_active_flag'=>$is_active_flag,

 'is_active_status'=>$is_active_status,

 'routingnumber_flag'=>$routingnumber_flag,

 'support_contactnumber'=>$support_contactnumber,

 'csr_contactnumber'=>$csr_contactnumber,

]);
}
       return redirect('Ganesh-Admin/residentialLendor?tab=tab1primary')->with('success','Bank Updated Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Bank::where('id',$id)->delete();
        return redirect('Ganesh-Admin/residentialLendor?tab=tab1primary');
    }

    public function checkduplicationroutingnumber($routingnumber) {
        
        $user = DB::table('bankmaster')->where('routingnumber', $routingnumber)->count();
    
        if($user > 0) {
           return "<span style=\"color:red;font-size:16px;\">Routing Number Already Exists</span>";
        } else {
           return '';
        }
}
public function addbanktype(Request $request)
    { 
        /* dd($request->all()); */
        $businessType = $request->input('businessType');
        $type = "Bank";
         DB::table('typeofbusiness')->insert([
        'businessType' => $businessType,
        'type' => $type // Include the 'type' value
         ]);

        // Respond with a JSON indicating success
        return response()->json(['status' => 'success']);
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
public function addorupdatecontact(Request $request)

{

  $id = $request->clientbank_id;

  $cid=isset($request->cid) ? $request->cid:"";

  $ccid=isset($request->ccid) ? $request->ccid:"";



  $contact_nametype=isset($request->contact_nametype) ? $request->contact_nametype:"";

  $contact_first_name=isset($request->contact_first_name) ? $request->contact_first_name:"";

  $contact_middle_name=isset($request->contact_middle_name) ? $request->contact_middle_name:"";

  $contact_last_name=isset($request->contact_last_name) ? $request->contact_last_name:"";

  $contact_address=isset($request->contact_address) ? $request->contact_address:"";

  $contact_address1=isset($request->contact_address1) ? $request->contact_address1:"";

  $contact_title=isset($request->contact_title) ? $request->contact_title:"";

  $contact_city=isset($request->contact_city) ? $request->contact_city:"";

  $contact_state=isset($request->contact_state) ? $request->contact_state:"";

  $contact_zip=isset($request->contact_zip) ? $request->contact_zip:"";

  $contact_telno1=isset($request->contact_telno1) ? $request->contact_telno1:"";

  $contact_telno2=isset($request->contact_telno2) ? $request->contact_telno2:"";

  $contact_email=isset($request->contact_email) ? $request->contact_email:"";

 

  if($ccid == '0')

  {

    $branch_ids = DB::table('bank_lender_contact_userinfos')

    ->insertGetId([ 

     'b_v_o_id' => $cid,

     'contact_type' => 'Bank',

     'contact_nametype' =>$contact_nametype,

     'contact_first_name' =>$contact_first_name,

     'contact_middle_name' =>$contact_middle_name,

     'contact_last_name' =>$contact_last_name,

     'contact_address' =>$contact_address,

     'contact_address1' =>$contact_address1,

     'contact_title' =>$contact_title,

     'contact_city' =>$contact_city,

     'contact_state' =>$contact_state,

     'contact_zip' =>$contact_zip,

     'contact_telno1' =>$contact_telno1,

     'contact_telno2' =>$contact_telno2,

     'contact_email' =>$contact_email,

     

 ]);

    return redirect()->back()->with(['tab'=>'tab2primary','success'=> 'Record Added Successfully']);

}

else

{

    if($request->stid === 1)

    {

     $branch_update = DB::table('bank_lender_contact_userinfos')->where('id', '=', $ccid)

     ->update([ 

         

    

     'contact_nametype' =>$contact_nametype,

     'contact_first_name' =>$contact_first_name,

     'contact_middle_name' =>$contact_middle_name,

     'contact_last_name' =>$contact_last_name,

     'contact_address' =>$contact_address,

     'contact_address1' =>$contact_address1,

     'contact_title' =>$contact_title,

     'contact_city' =>$contact_city,

     'contact_state' =>$contact_state,

     'contact_zip' =>$contact_zip,

     'contact_telno1' =>$contact_telno1,

     'contact_telno2' =>$contact_telno2,

     'contact_email' =>$contact_email,

     

     ]);

 }

 else

 {

     $branch_update = DB::table('bank_lender_contact_userinfos')->where('id', '=', $ccid)

     ->update([ 

       

       'contact_nametype' =>$contact_nametype,

       'contact_first_name' =>$contact_first_name,

       'contact_middle_name' =>$contact_middle_name,

       'contact_last_name' =>$contact_last_name,

       'contact_address' =>$contact_address,

       'contact_address1' =>$contact_address1,

       'contact_title' =>$contact_title,

       'contact_city' =>$contact_city,

       'contact_state' =>$contact_state,

       'contact_zip' =>$contact_zip,

       'contact_telno1' =>$contact_telno1,

       'contact_telno2' =>$contact_telno2,

       'contact_email' =>$contact_email,

    ]);

 }

 return redirect()->back()->with(['tab'=>'tab2primary','success'=> 'Record Updated Successfully']);

}
}
/* public function updatenotes(Request $request)

    {
        dd($request->all());
        exit();

        $this->validate($request, [

            'notetype_user' => 'required',

            'notesrelatedcat' => 'required',

        ]);

        $NoteID = $request->NoteID;

        $notedate = $request->notedate;

        $noteday = $request->noteday;

        $notetime = $request->notetime;

        $notetype_user = $request->notetype_user;

        if ($request->noteclientid != '') {

            $noteclientid = $request->noteclientid;

        } else {

            $noteclientid = '';

        }

        if ($request->noteemployeeuserid != '') {

            $noteemployeeuserid = $request->noteemployeeuserid;

        } else {

            $noteemployeeuserid = '';

        }

        if ($request->notevendorid != '') {

            $notevendorid = $request->notevendorid;

        } else {

            $notevendorid = '';

        }

        if ($request->noteotherid != '') {

            $noteotherid = $request->noteotherid;

        } else {

            $noteotherid = '';

        }

        $notesrelatedcat = $request->notesrelatedcat;

        $notes = $request->notes;

        $returnValue = DB::table('notes_sheet')->where('id', $NoteID)

            ->update([

                'creattiondate' => $notedate,

                'noteday' => $noteday,

                'notetime' => $notetime,

                'notetype_user' => $notetype_user,

                'noteclientid' => $noteclientid,

                'noteemployeeuserid' => $noteemployeeuserid,

                'notevendorid' => $notevendorid,

                'noteotherid' => $noteotherid,

                'notesrelatedcat' => $notesrelatedcat,

                'notes' => $notes,

            ]);

        return redirect()->back()->with('success', 'Record Updated Successfully');

    } */

    public function updatenotes(Request $request)
{
   /*  dd($request->all());
    exit(); */
    $NoteID=$request->NoteID;
    $notedate=$request->notedate;
    $noteday=$request->noteday;
    $notetime=$request->notetime;
    $notetype_user=$request->notetype_user;
    $withwhomnote=$request->withwhomnote;
    if(isset($request->noteclientid) && $request->noteclientid!='')
    {
        $noteclientid=$request->noteclientid;    
    }
    else
    {
        $noteclientid='';    
    }
    if(isset($request->noteemployeeuserid) && $request->noteemployeeuserid!='')
    {
        $noteemployeeuserid=$request->noteemployeeuserid;    
    }
    else
    {
        $noteemployeeuserid='';    
    }
    if( isset($request->notevendorid) && $request->notevendorid!='')
    {
      $notevendorid=$request->notevendorid;    
    }
    else
    {
      $notevendorid='';    
    }
    if( isset($request->noteotherid) && $request->noteotherid!='')
    {
      $noteotherid=$request->noteotherid;    
    }
    else
    {
      $noteotherid='';    
    }

     if ( isset($request->bankid) && $request->bankid != '') {
        $bankid = $request->bankid;
    } else {
        $bankid = '';
    }

    $notesrelatedname=$request->notenotesrelatedname;
    $notesrelatedcat=$request->notesrelatedcat;
    $notes=$request->notes;
    $returnValue = DB::table('notes_sheet')->where('id',$NoteID)
    ->update([ 
       'noterelated' =>$request->notenotesrelatedname,
       'notesrelatedcat' =>$notesrelatedcat,
       'bankid' =>$bankid,
       'notes' =>$notes,
       'withwhomnote'=>$withwhomnote,
   ]);     
    return redirect()->back()->with(['tab'=>'tab4primary','success'=>'Notes Updated Successfully']);
}
    public function getcontactdata(Request $request)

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

            'contact_last_name','contact_address','contact_address1','contact_title','contact_city',

            'contact_state','contact_zip','contact_telno1','contact_telno2','contact_email')

          ->where('id','=',$id)->where('contact_type','=','Bank')->first();


        }

        else

        {

         $data = DB::table('bank_lender_contact_userinfos')->select(

          'id as id','contact_nametype','contact_first_name', 'contact_middle_name',

          'contact_last_name','contact_address','contact_address1','contact_title','contact_city',

          'contact_state','contact_zip','contact_telno1','contact_telno2','contact_email')

         ->where('id','=',$id)->where('contact_type','=','Bank')->first();       }

       return response()->json($data);

   }

   public function addcoversationsheet(Request $request)
    {
        /* dd($request->all());
        exit(); */
        $requestData = $request->all();
        $date=$request->date;
        $day=$request->day;
        $time=$request->time;
        $withwhom=$request->withwhom;
        $type_user=$request->type_user_add ?? $request->type_user;

        if($request->bankid!='')
        {
            $bankid=$request->bankid;    
        }
        else
        {
            $bankid = null;
        }

        if($request->vendorid!='')
        {
            $vendorid=$request->vendorid;    
        }
        else
        {
            $vendorid = null;
        }

        if($request->employerid!='')
        {
            $employerid=$request->employerid;    
        }
        else
        {
            $employerid = null;
        }

        if($request->otherid!='')
        {
            $otherid=$request->otherid;    
        }
        else
        {
            $otherid = null;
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
                   'employeeuserid' => $employeeuserid ?? null,
                   'insurancecompanyid' =>$insurancecompanyid ?? null,
                   'customerid' =>$customerid ?? null, 
                   'agentbrokerid' =>$agentbrokerid ?? null,
                   'conrelatedname' =>$conrelatedname,
                   'condescription' =>$condescription,
                   'connotes' =>$connotes,
                   'bankid' =>$bankid,
                   'vendorid' =>$vendorid,
                   'employerid' =>$employerid,
                   'otherid' =>$otherid,
                   'withwhom' =>$withwhom,
            ]);    
            
            if($type_user == 'Bank') {
                $redirect_link = 'Ganesh-Admin/bank/'.$requestData['bankid'].'/edit?tab=4&active=1';
            }
     elseif ($type_user == 'Vendor') {
        $redirect_link = 'Ganesh-Admin/vendor/' . ($requestData['vendorid'] ?? '') . '/edit?tab=4&active=1';
    } 

    elseif ($type_user == 'Employer') {
        $redirect_link = 'Ganesh-Admin/employer/' . ($requestData['employerid'] ?? '') . '/edit?tab=4&active=1';
    } 
    elseif ($type_user == 'Other') {
        $redirect_link = 'Ganesh-Admin/residentialLendor/' . ($requestData['otherid'] ?? '') . '/edit?tab=4&active=1';
    } 

        return redirect($redirect_link)->with('success', 'Conversation sheet Added Successfully');
    }
function conversationdelete(Request $request, $id){

        $bank = DB::table('conversation_sheet')->where('id', '=', $id)->first();

        if (!$bank) {
            return redirect()->back()->with('error', 'Record not found.');
        }

        // Delete the record
        DB::table('conversation_sheet')->where('id', '=', $id)->delete();

        if (isset($bank->bankid)) {
            return redirect('Ganesh-Admin/bank/' . $bank->bankid . '/edit?tab=4&active=1')
                ->with('success', 'Conversation sheet Deleted Successfully');
        } elseif (isset($bank->employerid)) {
            return redirect('Ganesh-Admin/employer/' . $bank->employerid . '/edit?tab=4&active=1')
                ->with('success', 'Conversation sheet Deleted Successfully');
        } elseif (isset($bank->otherid)) {
            return redirect('Ganesh-Admin/residentialLendor/' . $bank->otherid . '/edit?tab=4&active=1')
                ->with('success', 'Conversation sheet Deleted Successfully');
        }
    
        // Fallback if no identifier is found
        return redirect()->back()->with('error', 'Redirection path could not be determined.');
    }
       
       

    function conversationdeletevendor(Request $request, $id){

        /*  DB::table('conversation_sheet')->where('id', '=', $id)->delete();
        
         return redirect()->back()->with('success', 'Your Record Deleted Successfully '); */
         $vendor = DB::table('conversation_sheet')->where('id', '=', $id)->first();
 
         if (!$vendor) {
             return redirect()->back()->with('error', 'Record not found.');
         }
 
         // Delete the record
         DB::table('conversation_sheet')->where('id', '=', $id)->delete();
 
         // Use the retrieved `bankid` for the redirect
         return redirect('Ganesh-Admin/vendor/'.$vendor->vendorid.'/edit?tab=4&active=1')
     ->with('error', 'Conversation Sheet Deleted Successfully');
        
        }

function notesheetdelete(Request $request, $id){
       
       $bank = DB::table('notes_sheet')->where('id', '=', $id)->first();

if (!$bank) {
    return redirect()->back()->with('error', 'Record not found.');
}

// Delete the record
DB::table('notes_sheet')->where('id', '=', $id)->delete();

if (isset($bank->bankid)) {
    return redirect('Ganesh-Admin/bank/'.$bank->bankid.'/edit?tab=4&active=2')
        ->with('success', 'Notes Deleted Successfully');
}

// Redirect based on `notevendorid` if `bankid` is not set
if (isset($bank->notevendorid)) {
    return redirect('Ganesh-Admin/vendor/'.$bank->notevendorid.'/edit?tab=4&active=2')
        ->with('success', 'Notes Deleted Successfully');
}

// Redirect based on `noteemployerid` if `notevendorid` is not set
if (isset($bank->noteemployerid)) {
    return redirect('Ganesh-Admin/employer/'.$bank->noteemployerid.'/edit?tab=4&active=2')
        ->with('success', 'Notes Deleted Successfully');
}

// Redirect based on `noteemployerid` if `notevendorid` is not set
if (isset($bank->noteotherid)) {
    return redirect('Ganesh-Admin/residentialLendor/'.$bank->noteotherid.'/edit?tab=4&active=2')
        ->with('success', 'Notes Deleted Successfully');
}

}

function vendornotesheetdelete(Request $request, $id){

    $bank = DB::table('notes_sheet')->where('id', '=', $id)->first();

if (!$bank) {
 return redirect()->back()->with('error', 'Record not found.');
}

DB::table('notes_sheet')->where('id', '=', $id)->delete();

if (isset($bank->bankid)) {
    return redirect('Ganesh-Admin/bank/'.$bank->bankid.'/edit?tab=4&active=2')
        ->with('success', 'Notes Deleted Successfully');
}

// Redirect based on `vendorid` if `bankid` is not set
if (isset($bank->notevendorid)) {
    return redirect('Ganesh-Admin/bank/'.$bank->notevendorid.'/edit?tab=4&active=2')
        ->with('success', 'Notes Deleted Successfully');
}


}
       public function getNotesemp(Request $request)
{
    $documentRow = DB::table('notes_sheet')->where('id',$request->documentid)->first();
    return response()->json($documentRow);
}

public function getConversationdataemp(Request $request)
{
    $documentRow = DB::table('conversation_sheet')->select('conversation_sheet.*','commonregisters.filename')->leftjoin('commonregisters','commonregisters.id','=','conversation_sheet.clientid')->where('conversation_sheet.id',$request->documentid)->first();
    return response()->json($documentRow);
}
public function addtitle(Request $request)
{ 
    // Insert the record into the database
    $titleadd = $request->input('title');
    $lastInsertedId = DB::table('fin_title')->insertGetId(['title' => $titleadd]);

    // Respond with a JSON indicating success
    return Response::json(['status' => 'success','id'=>$lastInsertedId]);
}
public function updatetitle(Request $request)
{
    $update_titleid = $request->input('update_titleid');
    $updatetitle = $request->input('updatetitle');

    // Update the record in the database
    $affected = DB::table('fin_title')
                ->where('id', $update_titleid)
                ->update(['title' => $updatetitle]);

    if ($affected) {
        return response()->json(['status' => 'success']);
    } else {
        return response()->json(['status' => 'error']);
    }
}
public function deletetitle(Request $request)
{
    $Id = $request->input('id');

    // Delete the record from the database
    $deleted = DB::table('fin_title')->where('id', $Id)->delete();

    if ($deleted) {
        return response()->json(['status' => 'success']);
    } else {
        return response()->json(['status' => 'error']);
    }
}

public function bankingsetupdelete($id)
{
    DB::table('bank_lender_contact_userinfos')->where('id', $id)->delete();
    return redirect()->back()->with('error', 'Contact data Deleted Successfully');
}

public function othersetup($id)
{
    DB::table('bank_lender_contact_userinfos')->where('id', $id)->delete();
    return redirect()->back()->with('error', 'Contact data Deleted Successfully');
}

}