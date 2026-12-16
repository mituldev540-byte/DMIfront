<?php

namespace App\Http\Controllers\Admin;

use App\Models\taxstate;

use App\Models\countytosalestax;

use Illuminate\Http\Request;

use App\Models\Employee;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\DB;


use Barryvdh\DomPDF\Facade as PDF;

class CountyController extends Controller

{

    /* public function __construct()

    {

        $this->middleware('auth:admin');

    } */

    public function index()

    {

       $price = taxstate::All();

       return view('Mohan-BA-Admin/taxstate/taxstate', compact(['price']));

    }

    public function create()
    {
        $position = taxstate::All();
        $county = DB::table('county_master')->get();
        return view('Mohan-BA-Admin/taxstate/create', compact(['position','county']));
    }

    public function getcountytax(Request $request)
    {
        $countys = $request->filecounty;

        // Fetch county rows based on the state code
        $countyRow = DB::table('county_master')->where('state_code', $countys)->get();

        $options = [];

        foreach ($countyRow as $countyname) {
            // Encode HTML special characters for safety
            $optionValue = htmlspecialchars($countyname->county_name, ENT_QUOTES, 'UTF-8');
            $options[] = [
                'value' => $optionValue,
                'text'  => $optionValue
            ];
        }

        return response()->json($options);
    }


    public function getcountycodes(Request $request)
    {

         $countyRow = DB::table('county_master')
                   ->select('county_code', 'state_code')
                   ->where('county_name', $request->filename)
                   ->where('state_code', $request->filename2)
                   ->first();

        return response()->json($countyRow);

    }

    public function store(Request $request)

    {

        $position = new taxstate;

        $position->countycode= $request->countycode;

        $position->county= $request->county;

        $position->state= $request->state;

        $position->personal_filling_frequency= $request->personal_filling_frequency;

        $position->month= $request->month;

        $position->period= $request->period;

        $position->property_filling_frequency= $request->property_filling_frequency;

        $position->personal_form_number= $request->personal_form_number;

        $position->personal_form_name= $request->personal_form_name;

        $position->personal_due_date= $request->personal_due_date;

        $position->personal_website= $request->personal_website;

        $position->personal_telephone= $request->personal_telephone; 

        $position->personal_contact_name= $request->personal_contact_name;

        $position->personal_secondary_telephone= $request->personal_secondary_telephone;

        $position->personal_email = $request->personal_email;

        $position->personal_file= $request->personal_file;

        $position->personal_tax_note= $request->personal_tax_note;

        $position->property_form_number= $request->property_form_number;

        $position->property_form_name= $request->property_form_name; 

        $position->property_due_date= $request->property_due_date;

        $position->property_website= $request->property_website;

        $position->property_telephone= $request->property_telephone;

        $position->property_contact_name= $request->property_contact_name;

        $position->property_secondary_telephone= $request->property_secondary_telephone; 

        $position->property_email= $request->property_email;

        $position->property_file= $request->property_file;

        $position->property_tax_note= $request->property_tax_note;

        $position->personal_tax_year= $request->personal_tax_year;

        $position->personal_payment_online= $request->personal_payment_online;

        $position->property_tax_year= $request->property_tax_year;

        $position->property_payment_online= $request->property_payment_online;

        $position->county_website= $request->county_website;

        $position->county_address= $request->county_address;

        $position->county_telephone= $request->county_telephone;

        $position->county_city= $request->county_city;

        $position->county_state= $request->county_state;

        $position->county_zip= $request->county_zip;

        $position->county_fax= $request->county_fax;

         $position->licence_form_number= $request->licence_form_number;

         $position->licence_form_name= $request->licence_form_name;

         $position->licence_tax_year= $request->licence_tax_year;

         $position->licence_filling_frequency= $request->licence_filling_frequency;

         $position->licence_due_date= $request->licence_due_date;

         $position->licence_telephone= $request->licence_telephone;

         $position->licence_contact_name= $request->licence_contact_name;

         $position->licence_secondary_telephone= $request->licence_secondary_telephone;

         $position->licence_email= $request->licence_email;

         $position->licence_file= $request->licence_file;

         $position->licence_website= $request->licence_website;

         $position->licence_payment_online= $request->licence_payment_online;

         $position->licence_note= $request->licence_note;

         $position->county_authority_name= $request->county_authority_name;

         $position->licence_date= $request->licence_date;

         $position->licence_due_month= $request->licence_due_month;

        $position->save();

        $id=$position->id;

        $county_tax_month = $request->county_tax_month;

        $county_tax_year = $request->county_tax_year;

        $county_tax_personal_rate = $request->county_tax_personal_rate;

        $county_lost = $request->county_lost;

        $county_educational = $request->county_educational;

        $county_splost = $request->county_splost;

        $county_tsplost = $request->county_tsplost;

        $county_host = $request->county_host;

        $county_marta = $request->county_marta;

        $county_other = $request->county_other;

        $county_tsplost2 = $request->county_tsplost2;

        $county_filtontf = $request->county_filtontf;

        $county_atlantata = $request->county_atlantata;

        $countyss = count(array_filter($request->county_tax_month));

        for($i=0; $i < $countyss; $i++)

        {

            if($county_tax_month!='' || $county_tax_month!=null || $county_tax_month!='0')

            {

                $models = new countytosalestax;

                $models->countysalesid =  $id;

                $models->county_tax_month = $county_tax_month[$i] ? $county_tax_month[$i] : '0';

                $models->county_tax_month=$county_tax_month[$i] ? $county_tax_month[$i] : '0';

                $models->county_tax_year=$county_tax_year[$i] ? $county_tax_year[$i] : '0';

                $models->county_tax_personal_rate=$county_tax_personal_rate[$i] ? $county_tax_personal_rate[$i] : '0';

                $models->county_lost=isset($county_lost[$i]) ? $county_lost[$i] : '0';

                $models->county_educational=isset($county_educational[$i]) ? $county_educational[$i] : '0';

                $models->county_splost=isset($county_splost[$i]) ? $county_splost[$i] : '0';

                $models->county_tsplost=isset($county_tsplost[$i]) ? $county_tsplost[$i] : '0';

                $models->county_host=isset($county_host[$i]) ? $county_host[$i] : '0';

                $models->county_marta=isset($county_marta[$i]) ? $county_marta[$i] : '0';

                $models->county_other=isset($county_other[$i]) ? $county_other[$i] : '0';

                $models->county_tsplost2=isset($county_tsplost2[$i]) ? $county_tsplost2[$i] : '0';

                $models->county_filtontf=isset($county_filtontf[$i]) ? $county_filtontf[$i] : '0';

                $models->county_atlantata=isset($county_atlantata[$i]) ? $county_atlantata[$i] : '0';

                $models->save();

            }

        }

        return redirect('Mohan-BA-Admin/taxstate')->with('success','Success fully add County');


    }

    public function edit($id)

    {  

        $countys = DB::table('county_master')->get();

        $countyRow = DB::table('countytosalestax')->where('countysalesid','=',$id)->get();

        $singlecountyRow = DB::table('countytosalestax')->where('countysalesid','=',$id)->orderBy('id', 'desc')->first();

        $wordCount = $countyRow->count();

        $editcounty = DB::table('countytosalestax')->where('countysalesid','=',$id)->orderBy('county_tax_year', 'ASC')->orderBy('county_tax_month', 'asc')->get(); 

         $county = DB::table('countytosalestax')->where('countysalesid','=',$id) ->orderBy('county_tax_year', 'ASC')->orderBy('county_tax_month', 'asc')->get();

        $countyrecord = DB::table('countytosalestax')->where('countysalesid','=',$id)->orderBy('id', 'desc')->first();

        $state = taxstate::where('id',$id)->first();

        return View('Mohan-BA-Admin.taxstate.edit',compact('state','county','wordCount','countys','countyrecord','singlecountyRow','editcounty'));

    }

    public function update(Request $request, $id)

    {

       

        $position =taxstate::find($id);

        $position->countycode= $request->countycode;

        $position->county= $request->county;

        $position->state= $request->state;

        $position->personal_filling_frequency= $request->personal_filling_frequency;

        $position->month= $request->month;

        $position->period= $request->period;

        $position->property_filling_frequency= $request->property_filling_frequency;

        $position->personal_form_number= $request->personal_form_number;

        $position->personal_form_name= $request->personal_form_name;

        $position->personal_due_date= $request->personal_due_date;

        $position->personal_website= $request->personal_website;

        $position->personal_telephone= $request->personal_telephone; 

        $position->personal_contact_name= $request->personal_contact_name;

        $position->personal_secondary_telephone= $request->personal_secondary_telephone;

        $position->personal_email = $request->personal_email;

        $position->personal_file= $request->personal_file;

        $position->personal_tax_note= $request->personal_tax_note;

        $position->property_form_number= $request->property_form_number;

        $position->property_form_name= $request->property_form_name; 

        $position->property_due_date= $request->property_due_date;

        $position->property_website= $request->property_website;

        $position->property_telephone= $request->property_telephone;

        $position->property_contact_name= $request->property_contact_name;

        $position->property_secondary_telephone= $request->property_secondary_telephone; 

        $position->licence_date= $request->licence_date;

        $position->licence_due_month= $request->licence_due_month;

        $position->property_email= $request->property_email; 

        $position->property_file= $request->property_file;

        $position->property_tax_note= $request->property_tax_note;

        $position->personal_tax_year= $request->personal_tax_year;

        $position->personal_payment_online= $request->personal_payment_online;

        $position->property_tax_year= $request->property_tax_year;

        $position->property_payment_online= $request->property_payment_online;

        $position->county_website= $request->county_website;

        $position->county_address= $request->county_address;

        $position->county_telephone= $request->county_telephone;

        $position->county_city= $request->county_city;

        $position->county_state= $request->county_state;

        $position->county_zip= $request->county_zip;

        $position->county_fax= $request->county_fax;

         $position->licence_form_number= $request->licence_form_number;

         $position->licence_form_name= $request->licence_form_name;

         $position->licence_tax_year= $request->licence_tax_year;

         $position->licence_filling_frequency= $request->licence_filling_frequency;

         $position->licence_due_date= $request->licence_due_date;

         $position->licence_telephone= $request->licence_telephone;

         $position->licence_contact_name= $request->licence_contact_name;

         $position->licence_secondary_telephone= $request->licence_secondary_telephone;

         $position->licence_email= $request->licence_email;

         $position->licence_file= $request->licence_file;

         $position->licence_website= $request->licence_website;

         $position->licence_payment_online= $request->licence_payment_online;

         $position->licence_note= $request->licence_note;

         $position->county_authority_name= $request->county_authority_name;

         $position->newzpaper_name= $request->newzpaper_name;

         $position->newzpaper_email= $request->newzpaper_email;

         $position->newzpaper_website= $request->newzpaper_website;

         $position->newzpaper_telephone= $request->newzpaper_telephone;

         $position->newzpaper_fax= $request->newzpaper_fax;

         $position->newzpaper_contact_name= $request->newzpaper_contact_name;

         $position->newzpaper_address= $request->newzpaper_address;

         $position->newzpaper_city= $request->newzpaper_city;

         $position->newzpaper_zip= $request->newzpaper_zip;

         $position->newzpaper_fees= $request->newzpaper_fees;

         $position->newzpaper_contactno= $request->newzpaper_contactno;

         $position->newzpaper_contactemail= $request->newzpaper_contactemail;

         $position->newzpaper_note= $request->newzpaper_note;

         $position->update();



         $id=$position->id;

        $county_tax_month = $request->county_tax_month;

        $county_tax_year = $request->county_tax_year;

        $county_tax_personal_rate = $request->county_tax_personal_rate;

        $county_salce_tax_rate = $request->county_salce_tax_rate;

         $county_lost = $request->county_lost;

        $county_educational = $request->county_educational;

        $county_splost = $request->county_splost;

        $county_tsplost = $request->county_tsplost;

        $county_host = $request->county_host;

         $county_marta = $request->county_marta;

         $local_county_marta = $request->local_county_marta;

        $county_other = $request->county_other;

        $county_tsplost2 = $request->county_tsplost2;

        $county_filtontf = $request->county_filtontf;

        $county_atlantata = $request->county_atlantata;

        $sid = $request->sid;

        $countyss = $request->hidden_flag;

        for($i=0; $i <=$countyss; $i++)

        {

             if(isset($county_tax_year[$i]) && $county_tax_year[$i]!='')

                {

                if(isset($sid[$i])!='' || isset($sid[$i])!=null || isset($sid[$i])!='0')

                {

                    $id1 = $sid[$i];  

                     $affectedRows1 = countytosalestax::where('id', '=',$sid[$i])->delete();  

                }

                else

                {

                }

                $models = new countytosalestax;

                $models->countysalesid =  $id;

                $models->county_tax_month=isset($county_tax_month[$i]) ? $county_tax_month[$i] : '0';

                $models->county_tax_year=isset($county_tax_year[$i]) ? $county_tax_year[$i] : '0'; 

                $models->county_tax_personal_rate=isset($county_tax_personal_rate[$i]) ? $county_tax_personal_rate[$i] : '0';

                $models->county_salce_tax_rate=isset($county_salce_tax_rate[$i]) ? $county_salce_tax_rate[$i] : '0';

                $models->county_marta=isset($county_marta[$i]) ? $county_marta[$i] : '0';

                $models->county_lost=isset($county_lost[$i]) ? $county_lost[$i] : '0';

                $models->county_educational=isset($county_educational[$i]) ? $county_educational[$i] : '0';

                $models->county_host=isset($county_host[$i]) ? $county_host[$i] : '0';

                $models->county_splost=isset($county_splost[$i]) ? $county_splost[$i] : '0';

                $models->county_other=isset($county_other[$i]) ? $county_other[$i] : '0';

                $models->county_tsplost=isset($county_tsplost[$i]) ? $county_tsplost[$i] : '0';

                $models->county_tsplost2=isset($county_tsplost2[$i]) ? $county_tsplost2[$i] : '0';

                $models->local_county_marta=isset($local_county_marta[$i]) ? $local_county_marta[$i] : '0';

                $models->county_atlantata=isset($county_atlantata[$i]) ? $county_atlantata[$i] : '0';

                $models->county_filtontf=isset($county_filtontf[$i]) ? $county_filtontf[$i] : '0';

                $models->save();

                if(empty($sid))

                {

                }

                else

                {

                } 

                }  

        }

        $type = 'Vendor';

        $vendortype = 'Admin';

        $vendorid =isset($request->newzpaper_contact_name) ? $request->newzpaper_contact_name : "";

        $newzpaper_contact_name = isset($request->newzpaper_contact_name) ? $request->newzpaper_contact_name : "";

         $howtoshow = isset($request->newzpaper_name) ? $request->newzpaper_name : "";

         $address1 = isset($request->newzpaper_address) ? $request->newzpaper_address : "";

          $countryId = 233;

         $newzpaper_city = isset($request->newzpaper_city) ? $request->newzpaper_city : "";

        $county_state = isset($request->county_state) ? $request->county_state : "";

        $newzpaper_zip = isset($request->newzpaper_zip) ? $request->newzpaper_zip : "";

        $newzpaper_telephone = isset($request->newzpaper_telephone) ? $request->newzpaper_telephone : "";

        $telephoneNo1Type = "Business";

        $email = isset($request->newzpaper_email) ? $request->newzpaper_email : "";

        $newzpaper_website = isset($request->newzpaper_website) ? $request->newzpaper_website : "";

        $newzpaper_fax = isset($request->newzpaper_fax) ? $request->newzpaper_fax : "";

        $check = 1;

        $newzpaper_note = isset($request->newzpaper_note) ? $request->newzpaper_note : "";

        $vendordate = date('Y-m-d H:i:s');







DB::table('employees')->insert(

     array(

        'entity'     =>   'Legal Newspaper Agency', 

        'type'     =>   $type, 

        'vendortype'     =>   $vendortype, 

        'vendorid'     =>   $vendorid, 

        'business_name'   =>   $newzpaper_contact_name,

        'howtoshow'   =>   $howtoshow,

        'address1'   =>   $address1,

        'countryId'   =>   $countryId,

        'city'   =>   $newzpaper_city,

        'stateId'   =>   $county_state,

        'zip'   =>   $newzpaper_zip,

        'telephoneNo1'   =>   $newzpaper_telephone,

        'telephoneNo1Type'   =>   $telephoneNo1Type,

        'email'   =>   $email,

        'fax'   =>   $newzpaper_fax,

        'website'   =>   $newzpaper_website,

        'vendordate'=>$vendordate,

        'check'=>1

     )

);

/** Create Vendor **/

 /*

        1.entity

        2.business_name

        2.countryId

        2.city

        2.city

        2.stateId

        2.zip

        2.address

        2.email

        2.business_fax

        2.howtoshow

        2.telephone

        2.telephoneNo1Type





 */

/** Create Vendor **/



// newzpaper_name







     return redirect('Mohan-BA-Admin/taxstate/'.$id.'/edit')->with('success','Success fully update county');

    }

    public function destroy($id)

    {

        taxstate::where('id',$id)->delete();

          return redirect('Mohan-BA-Admin/taxstate')->with('success','Success fully deleted county');

    }

    public function countydelete($id,$countyid)

    {

        DB::table('countytosalestax')->where('id','=',$id)->delete();

        return redirect('Mohan-BA-Admin/taxstate/'.$countyid.'/edit')->with('success','Success fully deleted county');

    }

  function getmonthyear(Request $request) 

{

    $year = $request->year;

    $month = $request->month;

    $output = '';

     $output_year='';

     $output_month='';

             $starting_year="2022";

             $current_month=date('m');

             $Sales_tax_month="07";

             $nextyear= date('Y')+1;

             if($Sales_tax_month <= $current_month){

                if($year==$nextyear){

                    $disabled="disabled";

                }else{

                      $disabled="";

                }

              $output_year .="<option value=".date('Y')." ".$disabled.">".date('Y')."</option>";

              $output_year .= "<option value= ".$nextyear.">".$nextyear."</option>";

          }else{

           $output_year='';

        }

        $starting_month =12;

        if(isset($month)){

            $starting_month =$month+1;

        }else{

            $starting_month =1;

        }

        for ($i=$starting_month; $i <= 12 ; $i++) { 

            $output_month .= "<option value='".$i."'>".$i."</option>";

        }

    $data=array('year'=>$output_year,'month'=>$output_month);

    return response()->json($data);

}

      public function pdfview($id)  

    {  

           $county = DB::table('taxstates')->where('id','=',$id)->orderBy('id', 'asc')->first();

          $countyrecord = DB::table('countytosalestax')->where('countysalesid','=',$id)->orderBy('id', 'asc')->get();

            $pdf = PDF::loadView('Mohan-BA-Admin.taxstate.pdfview',compact(['countyrecord','county']));  

        return $pdf->stream('sharecert.pdf');

        } 

}

