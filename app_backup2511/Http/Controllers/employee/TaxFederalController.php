<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\taxfederal;
use App\Models\Taxfederal_statetax;
use App\Models\FilingFrequency;
use App\Models\PaymentFrequency;
use App\Models\taxstate;
use App\Models\Federal;
use App\Models\SocialSecPayTaxRate;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class TaxFederalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:employee');
    } 
    public function index()
    {
       $price = taxfederal::All();
       return view('employee/taxfederal/taxfederal', compact(['price']));
   }
    public function create()
    {
       $position = taxfederal::All();
       $entity = DB::table('typeofentity')->get();
       return view('employee/taxfederal/create', compact(['position','entity'])); 
   }
    public function store(Request $request)
    {
        /* dd($request->all()); */
        $position = new taxfederal;
        $position->short_name= $request->short_name;
        $position->filling_frequency= $request->filling_frequency;
        $position->yearlytype= $request->yearlytype;
        $position->authority_name= $request->authority_name;  
        $position->typeofform= $request->typeofform;
        $position->formname= $request->formname;
        $duedt = $request->duemonth.'-'.$request->dueday;
        $position->due_date= $duedt;
        $extduedt = $request->extduemonth.'-'.$request->extdueday;
        $position->extension_due_date= $extduedt;
        $position->authority_level= $request->authority_level;
        $position->authority_name1= $request->authority_name1;
        $position->website= $request->website;
        $position->telephone= $request->telephone;
        $position->payroll_name= $request->payroll_name;
        $position->renewlink= $request->renewlink;
        $position->uniques= $request->type;
        $position->payroll_department_name= $request->payroll_department_name;
        $position->payroll_link= $request->payroll_link;
        $position->payroll_telephone= $request->payroll_telephone;
        $position->payroll = $request->payroll;  
        $position->extension_federal_formname = $request->extension_federal_formname;  
        $position->amendment_federal_formname= $request->amendment_federal_formname;  
        $position->save();
        $id=$position->id;
        $fil=0;
        foreach($request->filing_frequency_form as $filing_frequency_form)
        {
            $filing_frequency_form =$request->filing_frequency_form[$fil];
            $filing_frequency_name =$request->filing_frequency_name[$fil];
            $filing_frequency =$request->filing_frequency[$fil];
            $filing_frequency_due_date =$request->filing_frequency_due_date[$fil];
            $id;
            $fil++;
            $insert2 = DB::table('filingfrequencies')->insert([
                'filing_frequency_form'     => $filing_frequency_form,
                'filing_frequency_name'     => $filing_frequency_name,
                'filing_frequency'          => $filing_frequency,
                'filing_frequency_due_date' => $filing_frequency_due_date,
                't_id'                      => $id,
            ]);
        }
        $pay=0;
        foreach($request->filing_frequency_form1 as $filing_frequency_form1)
        {
            $filing_frequency_form1 =$request->filing_frequency_form1[$pay];
            $filing_frequency_name1 =$request->filing_frequency_name1[$pay];
            $filing_frequency1 =$request->filing_frequency1[$pay];
            $filing_frequency_due_date1 =$request->filing_frequency_due_date1[$pay];
            $id;
            $pay++;
            $insert3 = DB::table('paymentfrequency')->insert([
                'filing_frequency_form1'     => $filing_frequency_form1,
                'filing_frequency_name1'     => $filing_frequency_name1,
                'filing_frequency1'          => $filing_frequency1,
                'filing_frequency_due_date1' => $filing_frequency_due_date1,
                't_id'                       => $id,
            ]);
        }
        return redirect('employee/taxfederal')->with('success','Successfully added');
    }
    public function show(Federal $federal)
    {
    }
    public function edit($id)
    {   
        $entity = DB::table('typeofentity')->get();
        $bussiness = taxfederal::where('id', $id)->first();
 
        $fills = DB::table('filingfrequencies')->where('t_id','=',$id)->get();
        $fillsCount = $fills->count();
        $pay = DB::table('paymentfrequency')->where('t_id','=',$id)->get();
        $social_sec_payroll_tax_rate = DB::table('social_sec_payroll_tax_rate')->where('payroll_id','=',$id)->get();
         $madicare_payroll_tax_rate = DB::table('madicare_payroll_tax_rate')->where('payroll_id','=',$id)->get();
        $payCount = $pay->count();
        return View('employee.taxfederal.edit',compact(['bussiness','fills','pay','entity','payCount','fillsCount','social_sec_payroll_tax_rate','madicare_payroll_tax_rate']));
    }
    public function update(Request $request, $id)
    {
        $position = taxfederal::find($id);
        $position->filling_frequency=$request->filling_frequency;
        $position->authority_name= $request->authority_name;  
        $position->typeofform= $request->typeofform;
        $position->formname= $request->formname;
        $duedt = $request->duemonth.'-'.$request->dueday;
        $position->due_date= $duedt;
        $extduedt = $request->extduemonth.'-'.$request->extdueday;
        $position->extension_due_date= $extduedt;
        $position->authority_level= $request->authority_level;
        $position->authority_name1= $request->authority_name1;
        $position->website= $request->website;
        $position->telephone= $request->telephone;
        $position->businessincomeline= $request->businessincomeline;
        $position->totaltaxline= $request->totaltaxline;
        $position->totaltaxtaymentline= $request->totaltaxtaymentline;
        $position->payroll_name= $request->payroll_name;
        $position->renewlink= $request->renewlink;
        $position->uniques= $request->type;
        $position->payroll_department_name= $request->payroll_department_name;
        $position->payroll_link= $request->payroll_link;
        $position->payroll_telephone= $request->payroll_telephone;
           $position->extension_federal_formname = $request->extension_federal_formname; 
        $position->amendment_federal_formname= $request->amendment_federal_formname;
        $fedrelid=$position->id;
        $fil=0;
        if(!empty($request->filing_frequency_form))
        {
            DB::table('filingfrequencies')->where('t_id','=',$fedrelid)->delete();
            foreach($request->filing_frequency_form as $filing_frequency_form)
            {
                $filing_frequency_form =$request->filing_frequency_form[$fil];
                $filing_frequency_name =$request->filing_frequency_name[$fil];
                $filing_frequency =$request->filing_frequency[$fil];
                $filing_frequency_due_date =$request->filing_frequency_due_date[$fil];
                $fil++;
                $insert2 = DB::table('filingfrequencies')->insert([
                    'filing_frequency_form'     => $filing_frequency_form,
                    'filing_frequency_name'     => $filing_frequency_name,
                    'filing_frequency'          => $filing_frequency,
                    'filing_frequency_due_date' => $filing_frequency_due_date,
                    't_id'                      => $fedrelid,
                ]);
            }
        }
        $pay=0;
        if(!empty($request->filing_frequency_form1))
        {
            DB::table('paymentfrequency')->where('t_id','=',$fedrelid)->delete();
            foreach($request->filing_frequency_form1 as $filing_frequency_form1)
            {
                $filing_frequency_form1 =$request->filing_frequency_form1[$pay];
                $filing_frequency_name1 =$request->filing_frequency_name1[$pay];
                $filing_frequency1 =$request->filing_frequency1[$pay];
                $filing_frequency_due_date1 =$request->filing_frequency_due_date1[$pay];
                $pay++;
                $insert3 = DB::table('paymentfrequency')->insert([
                    'filing_frequency_form1'     => $filing_frequency_form1,
                    'filing_frequency_name1'     => $filing_frequency_name1,
                    'filing_frequency1'          => $filing_frequency1,
                    'filing_frequency_due_date1' => $filing_frequency_due_date1,
                    't_id'                       => $fedrelid,
                ]);
            } 
        }
        $position->update();
        return redirect('employee/taxfederal')->with('success','Successfully updated');
    }
       public function managestatetax($id)
    { 
        $id=$id;
          $stateauthority = DB::table('state_authorities')->where('fadral_id',$id)->orderBy('id', 'desc')->get();
          $clienttaxstate=DB::table('client_taxstate')->where('federal_id',$id)->get();
       return view('employee/taxfederalstate/taxfederalstate', compact(['stateauthority','id','clienttaxstate']));
    }
     public function create_stateauthority($id)
    {
        $id=$id;
        $federal = taxfederal::find($id);
        $state_federal = DB::table('state_authorities')->where('authority_name',$federal->authority_name)->orderBy('id', 'desc')->get()->toArray();
         $added_states_array = array();
         foreach ($state_federal as $ss) {
            $added_states_array[] = $ss->statename;
         }
         $datastate = DB::table('state')->where('countrycode','USA')->select('code as state')->orderBy('code', 'asc')->get();  
       $entity = DB::table('typeofentity')->get();
       return view('employee/taxfederalstate/create', compact(['federal','added_states_array','entity','datastate','id']));
   }
      public function state_authority_store(Request $request)
    {
        $position = new Taxfederal_statetax;
        $position->filling_frequency= $request->filling_frequency;
        $position->extensionformname= $request->extensionformname;
        $position->authority_name= $request->authority_name;  
        $position->typeofform= $request->typeofform;
        $position->formname= $request->formname;
        $position->statename= $request->statename;
        $duedt = $request->due_state_month.'-'.$request->due_state_day;
        $position->due_date= $duedt;
        $extduedt = $request->extdue_state_month.'-'.$request->extdue_state_day;
        $position->extension_due_date= $extduedt;
        $position->authority_level= $request->authority_level;
        $position->authority_name1= $request->authority_name1;
        $position->website= $request->website;
        $position->telephone= $request->telephone;
        $position->fadral_id = $request->federalid;    
        $position->amendment_state_formname = $request->amendment_state_formname;    
        $position->save();
        $id=$position->id;
        return redirect('employee/taxfederal/managestatetax/'.$request->federalid)->with('success','Successfully added');
    }
    public function taxfederaldelete(Request $request,$id,$businessid)
    {
        DB::table('filingfrequencies')->where('id','=',$id)->delete();
        return redirect('employee/taxfederal/'.$businessid.'/edit')->with('success','Successfully deleted');
    }
    public function delete_state_authority(Request $request,$id,$federalid)
    {
        DB::table('state_authorities')->where('id','=',$id)->delete();
        return redirect('/employee/taxfederal/managestatetax/'.$federalid)->with('success','Successfully deleted');
    }
     public function taxfederaldeletepay($id)
    {
        DB::table('paymentfrequency')->where('id','=',$id)->delete();
        return redirect('employee/taxfederal')->with('success','Successfully deleted');
    }

public function entityies(Request $request)
{
    $request->validate([
        'newopt' => ['required', 'string', 'max:255'],
    ]);

    $newopt = $request->input('newopt');

    $exists = DB::table('typeofentity')
        ->where('typeentity', $newopt)
        ->exists();

    if ($exists) {
        return response()->json([
            'status' => 'exists',
            'message' => 'Entity already exists.',
        ]);
    }

    $inserted = DB::table('typeofentity')->insert([
        'typeentity' => $newopt,
    ]);

    if ($inserted) {
        return response()->json([
            'status' => 'success',
            'newopt' => $newopt,
        ]);
    }

    return response()->json([
        'status' => 'error',
        'message' => 'Unable to add entity.',
    ], 500);
}
    public function destroy($id)
    {
       taxfederal::where('id',$id)->delete();
       return redirect('employee/taxfederal')->with('success','Successfully deleted');
   }
    public function editstatetax($id,$stateid)
    {   
        $bussiness = DB::table('state_authorities')->where('id',$id)->first();
        $federal = DB::table('taxfederals')->where('id',$bussiness->fadral_id)->first();
         $datastate = DB::table('state')->where('countrycode','USA')->select('code as state')->orderBy('code', 'asc')->get();  
        $state_federal = DB::table('state_authorities')->where('authority_name',$federal->authority_name)->where('id','!=',$id)->orderBy('id', 'desc')->get()->toArray();
         $added_states_array = array();
         foreach ($state_federal as $ss) {
            $added_states_array[] = $ss->statename;
         }
       $entity = DB::table('typeofentity')->get();
        return View('employee.taxfederalstate.edit', compact(['bussiness','added_states_array','federal','entity','datastate','id','stateid']));
    }
     public function updatestatetax(Request $request, $id)
    {
      $duedt = $request->due_state_month.'-'.$request->due_state_day;
        $extduedt = $request->extdue_state_month.'-'.$request->extdue_state_day;
      $position = Taxfederal_statetax::find($id);
      Taxfederal_statetax::where('id', $id)
       ->update([
           'filling_frequency' => $request->filling_frequency,
           'extensionformname' => $request->extensionformname,
           'authority_name' => $request->authority_name,
           'typeofform' => $request->typeofform,
           'formname' => $request->formname,
           'statename' => $request->statename,
           'due_date' => $duedt,
           'extension_due_date' => $extduedt,
           'authority_name1' => $request->authority_name1,
           'website' => $request->website,
           'authority_level' => $request->authority_level,
           'telephone' => $request->telephone,
           'amendment_state_formname' => $request->amendment_state_formname
        ]);
        return redirect('employee/taxfederal/managestatetax/'.$position->fadral_id)->with('success','Successfully updated');
    }
        public function add_social_security_tax(Request $request, $id)
        {
            if(isset($request->security_tax_id))
            {
                $bankdetails = DB::table('social_sec_payroll_tax_rate')->where('id','=',$request->security_tax_id)->update([
                    'pay_year' => $request->pay_year,
                    'pay_limit' => $request->pay_limit,
                    'pay_rate' => $request->pay_rate,
                     'effectivedate'=>$request->effectivedate,
                ]);
            }
            else
            {
                $pay_year = $request->pay_year;
                $pay_limit = $request->pay_limit;
                $pay_rate = $request->pay_rate;
                 $effectivedate= $request->effectivedate;
                $payroll_id= $id;
                $bankdetails = DB::table('social_sec_payroll_tax_rate')->insert([
                    'admin_id'     => Auth::user()->id,
                    'pay_year'     => $pay_year,
                    'pay_limit'    => $pay_limit,
                    'pay_rate'     => $pay_rate,
                    'payroll_id'   => $payroll_id,
                    'effectivedate' => $effectivedate,
                ]);
            }
            return redirect()->route('taxfederal.edit', [$id])->with('success','Successfully added');
        }
      public function getsocial_security_tax(Request $request)
    {
        $validated = $request->validate([
            'id'   => 'required|integer',
        ]);

        $id = $validated['id'];
        $data = DB::table('social_sec_payroll_tax_rate')->find($id);
        return response()->json($data);
    }
     public function social_security_delete($id)
    { 
       DB::table('social_sec_payroll_tax_rate')->where('id',$id)->delete();
       return redirect()->back()->with('error','Successfully deleted');
    }
    public function madicare_tax_delete($id)
    { 
       DB::table('madicare_payroll_tax_rate')->where('id',$id)->delete();
       return redirect()->back()->with('error','Successfully deleted');
    }
         public function add_madicare_tax(Request $request, $id)
        {
            if(isset($request->madicare_tax_id))
            {
                $bankdetails = DB::table('madicare_payroll_tax_rate')->where('id','=',$request->madicare_tax_id)->update([
                    'pay_year' => $request->madicare_year,
                    'pay_limit' => $request->madicare_limit,
                    'pay_rate' => $request->madicare_rate,
                    'effectivedate'=>$request->effectivedate,
                ]);
            }
            else
            {
                $pay_year = $request->madicare_year;
                $pay_limit = $request->madicare_limit;
                $pay_rate = $request->madicare_rate;
                $effectivedate= $request->effectivedate;
                $payroll_id= $id;
                $bankdetails = DB::table('madicare_payroll_tax_rate')->insert([
                    'admin_id'      => Auth::user()->id,
                    'pay_year'      => $pay_year,
                    'pay_limit'     => $pay_limit,
                    'pay_rate'      => $pay_rate,
                    'payroll_id'    => $payroll_id,
                    'effectivedate' => $effectivedate,
                ]);
            }
            return redirect()->route('taxfederal.edit', [$id])->with('success','Successfully added');
        }
          public function getmadicare_tax(Request $request)
    {
         $validated = $request->validate([
                'id'   => 'required|integer',
            ]);

            $id = $validated['id'];
        $data = DB::table('madicare_payroll_tax_rate')->find($id);
        return response()->json($data);
    }
       public function removetypeofentity1(Request $request)
    {
        $typeofentity= DB::table('typeofentity')->where('id', $request->input('id'))->delete();
        echo 'Data Deleted';
    }
   
    public function empdeleteentity(Request $request)
    {
        $aggrement_id = $request->input('aggrement_id');
        /* $aggreement = Aggrement::find($aggrement_id); */
        $deleted = DB::table('aggreement')->where('id', $aggrement_id)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function deleteentity(Request $request)
    {
        $entity_id = $request->input('entity_id');
        $deleted = DB::table('typeofentity')->where('id', $entity_id)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
   
    public function updateentity(Request $request)
{
    $entity_id = $request->input('fromToId');
    $newtype = $request->input('firstlastName');

    // Check if the record exists
    $aggreement = DB::table('typeofentity')->where('id', $entity_id)->first();
    
    if (!$aggreement) {
        return redirect()->back()->with('error', 'Entity not found');
    }

    // Update the typeentity column
    DB::table('typeofentity')->where('id', $entity_id)->update([
        'typeentity' => $newtype
    ]);

    return redirect()->back()->with('success', 'Updated Successfully');
}

}
