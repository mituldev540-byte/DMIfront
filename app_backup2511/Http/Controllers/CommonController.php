<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use View;
use Session;
use Validator;
use Redirect;
use App;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use \ConvertApi\ConvertApi;
use Exception;

class CommonController extends Controller
{


  public function index()
  {

  }

  public function generatedocpdf(Request $request ,$id)
  {
   $data = DB::table('work_status_docs')->where('id', $request->id)->first();
   $clientdetail= DB::table('commonregisters')->where('id',$data->client_id)->first();
   $aggrement = DB::table('aggreement_master')->where('id',$data->documentid)->first();
   $shareholder = DB::table('client_shareholders')->where('client_id', '=', $data->client_id)->orderBy('id', 'asc')->get();
   //echo "<pre>";print_r($clientdetail);die;
   $file = $aggrement->agreementdoc;
   $formation_date = date('F jS, Y',strtotime($clientdetail->formation_date));
   $agentname = $clientdetail->agent_fname.' '.$clientdetail->agent_mname.' '.$clientdetail->agent_lname;
    $statename="";
    if($clientdetail->state=="GA")
    {
        $statename="GEORGIA";
    }
    if($clientdetail->state=="CO")
    {
        $statename="COLORADO";
    }
    if($clientdetail->state=="AL")
    {
        $statename="ALABAMA";
    }
    if($clientdetail->state=="LA")
    {
        $statename="LOS ANGELES";
    }
    if($clientdetail->state=="TN")
    {
        $statename="TENNESSEE";
    }
    if($clientdetail->state=="WY")
    {
        $statename="WYOMING";
    }
      $shareholderdata1='<table style="width: 100%; border: none;">
    <thead>
    <tr>
    <th style="border: none;">Name</th>
    <th style="border: none;">Contributions</th>
    <th style="border: none;">Fair Market Value</th>
    <th style="border: none;">% interest in LLC</th>
    </tr>
    </thead>
    <tbody>';
    $shareholderdata2='';
    foreach ($shareholder as $key) {
        if($key->agent_fname1!=''){
            $shareholderdata2.='<tr>
            <td style="border: none; text-align: center;"><u>'.$key->agent_fname1.' '.$key->agent_mname1.' '.$key->agent_lname1.'</u></td>
            <td style="border: none; text-align: center;">___________</td>
            <td style="border: none; text-align: center;">___________</td>
            <td style="border: none; text-align: center;"><u>'.$key->agent_per.'</u></td>
            </tr>';
        }
    }
    $shareholderdata2.='</tbody>
    </table>';
    
    $totalshareholder = $shareholderdata1.$shareholderdata2;

   $domPdfPath = base_path('vendor/dompdf/dompdf');
   \PhpOffice\PhpWord\Settings::setPdfRendererPath($domPdfPath);
   \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');
   $document = new \PhpOffice\PhpWord\TemplateProcessor(public_path('clientdymanicdoc/'.$file));
   $document->setValue('companyname', $clientdetail->company_name);
   $document->setValue('formationdate', $formation_date);
   $document->setValue('agentname', $agentname);
   $document->setValue('formationaddress', $clientdetail->business_address_2.' '.$clientdetail->business_address_3.', '.$clientdetail->business_city_1.', '.$clientdetail->business_state_1.', '.$clientdetail->business_country_1.', '.$clientdetail->bussiness_zip_1);
   $document->setValue('headingformationaddress1', $clientdetail->business_address_2);
   $document->setValue('headingformationaddress2', $clientdetail->business_address_3);
   $document->setValue('headingformationaddress3', $clientdetail->business_city_1.', '.$clientdetail->business_state_1.', '.$clientdetail->business_country_1.', '.$clientdetail->bussiness_zip_1);
   $document->setValue('state', $statename);
   $document->setValue('multipleshareholder', $totalshareholder);
   $document->setValue('currentdate', date('M d,Y'));

            // File name
          $fileName = $clientdetail->filename . '_' . $data->doctype;

          // Directory
          $directory = public_path('clientdoc');

          // Make sure directory exists
          if (!is_dir($directory)) {
              mkdir($directory, 0755, true);
          }

          // Full DOCX and PDF paths
          $docxPath = $directory . DIRECTORY_SEPARATOR . $fileName . '.docx';
          $pdfPath  = $directory . DIRECTORY_SEPARATOR . $fileName . '.pdf';

          // Save Word document
          $document->saveAs($docxPath);

          // Load Word file
          $Content = \PhpOffice\PhpWord\IOFactory::load($docxPath);

          // Get ConvertAPI secret from .env
          ConvertApi::setApiSecret(
              config('services.convertapi.secret1')
          );

          // Convert DOCX to PDF
          $result = ConvertApi::convert('pdf', [
              'File' => $docxPath,
          ]);

            // Save PDF
            $result->getFile()->save($pdfPath);


 }
 public function getcountywise_state(Request $request)
    {
        $data = DB::table('statesmaster')->select('state_code as state','id')->where('country_id',$request->id)->orderBy('state_code','ASC')->take(1000)->get();
        return response()->json($data);  
    }

     public function myworkservicetype(Request $request)
    {
        $data = DB::table('servicetypes')->select('servicename as servicename','id')->where('servicetype',$request->id)->orderBy('servicename','ASC')->take(1000)->get();
        return response()->json($data);  
    } 


public function getConversation_sheet_data(Request $request)
{
    $documentRow = DB::table('conversation_sheet')->select('conversation_sheet.*','commonregisters.filename')->leftjoin('commonregisters','commonregisters.id','=','conversation_sheet.clientid')->where('conversation_sheet.id',$request->documentid)->first();
    return response()->json($documentRow);
}

public function updatecoversation(Request $request)
{
 /*  dd($request->all());
  exit(); */
  $requestData = $request->all();
    $CovID = $request->CovID;
    $date = $request->date;
    $day = $request->day;
    $time = $request->time;
    $type_user = $request->type_user;
    $withwhom = $request->withwhom;
    $condescription = $request->condescription;
    $connotes = $request->connotes;
    if (isset($request->clientid) && $request->clientid != '') {
        $clientid = $request->clientid;
    } else {
        $clientid = '';
    }
    if ( isset($request->employeeuserid) && $request->employeeuserid != '') {
        $employeeuserid = $request->employeeuserid;
    } else {
        $employeeuserid = '';
    }
    if ( isset($request->vendorid) && $request->vendorid != '') {
        $vendorid = $request->vendorid;
    } else {
        $vendorid = '';
    }
    if ( isset($request->otherid) && $request->otherid != '') {
        $otherid = $request->otherid;
    } else {
        $otherid = '';
    }

    if ( isset($request->bankid) && $request->bankid != '') {
        $bankid = $request->bankid;
    } else {
        $bankid = '';
    }
    $conrelatedname = $request->conrelatedname;

    $returnValue = DB::table('conversation_sheet')->where('id', $CovID)
    ->update([
        'type_user' => $type_user,
        'clientid' => $clientid,
        'employeeuserid' => $employeeuserid,
        'vendorid' => $vendorid,
        'otherid' => $otherid,
        'bankid' => $bankid,
        'conrelatedname' => $conrelatedname,
        'condescription' => $condescription,
        'connotes' => $connotes,
        'withwhom'=>$withwhom,
    ]);

    if ($type_user == 'Bank') {
      $redirect_link = 'Ganesh-Admin/bank/' . ($requestData['bankid'] ?? '') . '/edit?tab=4&active=1';
  } elseif ($type_user == 'Vendor') {
      $redirect_link = 'Ganesh-Admin/vendor/' . ($requestData['vendorid'] ?? '') . '/edit?tab=4&active=1';
  } elseif ($type_user == 'Employer') {
      $redirect_link = 'Ganesh-Admin/employer/' . ($requestData['employerid'] ?? '') . '/edit?tab=4&active=1';
  } elseif ($type_user == 'Other') {
      $redirect_link = 'Ganesh-Admin/residentialLendor/' . ($requestData['otherid'] ?? '') . '/edit?tab=4&active=1';
  }
  
  // Redirect to the constructed link
  return redirect($redirect_link)->with('success', 'Conversation sheet Updated Successfully');
}  

public function empupdatecoversation(Request $request)
{
 /*  dd($request->all());
  exit(); */
  $requestData = $request->all();
    $CovID = $request->CovID;
    $date = $request->date;
    $day = $request->day;
    $time = $request->time;
    $type_user = $request->type_user;
    $withwhom = $request->withwhom;
    $condescription = $request->condescription;
    $connotes = $request->connotes;
    if (isset($request->clientid) && $request->clientid != '') {
        $clientid = $request->clientid;
    } else {
        $clientid = '';
    }
    if ( isset($request->employeeuserid) && $request->employeeuserid != '') {
        $employeeuserid = $request->employeeuserid;
    } else {
        $employeeuserid = '';
    }
    if ( isset($request->vendorid) && $request->vendorid != '') {
        $vendorid = $request->vendorid;
    } else {
        $vendorid = '';
    }
    if ( isset($request->otherid) && $request->otherid != '') {
        $otherid = $request->otherid;
    } else {
        $otherid = '';
    }

    if ( isset($request->bankid) && $request->bankid != '') {
        $bankid = $request->bankid;
    } else {
        $bankid = '';
    }
    $conrelatedname = $request->conrelatedname;

    $returnValue = DB::table('conversation_sheet')->where('id', $CovID)
    ->update([
        'type_user' => $type_user,
        'clientid' => $clientid,
        'employeeuserid' => $employeeuserid,
        'vendorid' => $vendorid,
        'otherid' => $otherid,
        'bankid' => $bankid,
        'conrelatedname' => $conrelatedname,
        'condescription' => $condescription,
        'connotes' => $connotes,
        'withwhom'=>$withwhom,
    ]);

    if ($type_user == 'Bank') {
      $redirect_link = 'employee/empbank/' . ($requestData['bankid'] ?? '') . '/edit?tab=4&active=1';
  } elseif ($type_user == 'Vendor') {
      $redirect_link = 'employee/empvendor/' . ($requestData['vendorid'] ?? '') . '/edit?tab=4&active=1';
  } elseif ($type_user == 'Employer') {
      $redirect_link = 'employee/employeremp/' . ($requestData['employerid'] ?? '') . '/edit?tab=4&active=1';
  } elseif ($type_user == 'Other') {
      $redirect_link = 'employee/empresidentialLendor/' . ($requestData['otherid'] ?? '') . '/edit?tab=4&active=1';
  }
  
  // Redirect to the constructed link
  return redirect($redirect_link)->with('success', 'Conversation sheet Updated Successfully');
}

public function updatenotes(Request $request)
{
  /* dd($request->all());
  exit(); */
    $requestData = $request->all();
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
       'notevendorid' =>$notevendorid,
       'noteemployerid' =>$noteemployeeuserid,
       'noteotherid' =>$noteotherid,
       'notes' =>$notes,
       'withwhomnote'=>$withwhomnote,
       'created_by'=>'Admin',
   ]);     
   if($notetype_user == 'Bank') {
    $redirect_link = 'Ganesh-Admin/bank/'.$requestData['bankid'].'/edit?tab=4&active=2';
}

elseif ($notetype_user == 'Vendor') {
$redirect_link = 'Ganesh-Admin/vendor/' . ($requestData['notevendorid'] ?? '') . '/edit?tab=4&active=2';
} 

elseif ($notetype_user == 'Employer') {
$redirect_link = 'Ganesh-Admin/employer/' . ($requestData['noteemployerid'] ?? '') . '/edit?tab=4&active=2';
} 
elseif ($notetype_user == 'Other') {
$redirect_link = 'Ganesh-Admin/residentialLendor/' . ($requestData['noteotherid'] ?? '') . '/edit?tab=4&active=2';
} 

return redirect($redirect_link)->with('success', 'Notes Updated Successfully');
}

public function empupdatenotes(Request $request)
{

    $requestData = $request->all();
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
       'notevendorid' =>$notevendorid,
       'noteemployerid' =>$noteemployeeuserid,
       'noteotherid' =>$noteotherid,
       'notes' =>$notes,
       'withwhomnote'=>$withwhomnote,
       'created_by'=>'Admin',
   ]);     
   if($notetype_user == 'Bank') {
    $redirect_link = 'employee/empbank/'.$requestData['bankid'].'/edit?tab=4&active=2';
}

elseif ($notetype_user == 'Vendor') {
$redirect_link = 'employee/empvendor/' . ($requestData['notevendorid'] ?? '') . '/edit?tab=4&active=2';
} 

elseif ($notetype_user == 'Employer') {
$redirect_link = 'employee/employeremp/' . ($requestData['noteemployerid'] ?? '') . '/edit?tab=4&active=2';
} 
elseif ($notetype_user == 'Other') {
$redirect_link = 'employee/empresidentialLendor/' . ($requestData['noteotherid'] ?? '') . '/edit?tab=4&active=2';
} 

return redirect($redirect_link)->with('success', 'Notes Updated Successfully');
}

/*Add Update Contact Info Start*/
public function addorupdate_vendor_contactinfo(Request $request)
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
  $contact_city=isset($request->contact_city) ? $request->contact_city:"";
  $contact_state=isset($request->contact_state) ? $request->contact_state:"";
  $contact_zip=isset($request->contact_zip) ? $request->contact_zip:"";
  $contact_telno1=isset($request->contact_telno1) ? $request->contact_telno1:"";
  $contact_telno2=isset($request->contact_telno2) ? $request->contact_telno2:"";
  $contact_email=isset($request->contact_email) ? $request->contact_email:"";
  $contact_title=isset($request->contact_title) ? $request->contact_title:"";

  $same_as_b_address=isset($request->faxbli3) ? $request->faxbli3:"0";
  $same_as_b_telephone=isset($request->billingtoo123) ? $request->billingtoo123:"0";
  $same_as_b_email=isset($request->emailbli2) ? $request->emailbli2:"0";

  $user_info_count=DB::table('bank_lender_contact_userinfos')->where('contact_type','Vendor')->where('b_v_o_id','=',$cid)->count();

  if($user_info_count==0){
    $is_primary=1;
  }else{
    $is_primary=0;
  }

  if($ccid == '0')
  {
    $branch_ids = DB::table('bank_lender_contact_userinfos')
    ->insertGetId([ 
     'b_v_o_id' => $cid,
     'contact_type' => 'Vendor',
     'contact_nametype' =>$contact_nametype,
     'title' =>$contact_title,
     'contact_first_name' =>$contact_first_name,
     'contact_middle_name' =>$contact_middle_name,
     'contact_last_name' =>$contact_last_name,
     'contact_address' =>$contact_address,
     'contact_address1' =>$contact_address1,
     'contact_city' =>$contact_city,
     'contact_state' =>$contact_state,
     'contact_zip' =>$contact_zip,
     'contact_telno1' =>$contact_telno1,
     'contact_telno2' =>$contact_telno2,
     'contact_email' =>$contact_email,
     'same_as_b_address' =>$same_as_b_address,
     'same_as_b_telephone' =>$same_as_b_telephone,
     'same_as_b_email' =>$same_as_b_email,
     'is_primary'=>$is_primary,
     
   ]);
    return redirect()->back()->with(['tab'=>'tab2primary','success'=> 'Record Added Successfully']);
  }
  else
  {
    if($request->stid == 1)
    {
     $branch_update = DB::table('bank_lender_contact_userinfos')->where('id', '=', $ccid)
     ->update([ 


       'contact_nametype' =>$contact_nametype,
       'title' =>$contact_title,
       'contact_first_name' =>$contact_first_name,
       'contact_middle_name' =>$contact_middle_name,
       'contact_last_name' =>$contact_last_name,
       'contact_address' =>$contact_address,
       'contact_address1' =>$contact_address1,
       'contact_city' =>$contact_city,
       'contact_state' =>$contact_state,
       'contact_zip' =>$contact_zip,
       'contact_telno1' =>$contact_telno1,
       'contact_telno2' =>$contact_telno2,
       'contact_email' =>$contact_email,
       'same_as_b_address' =>$same_as_b_address,
       'same_as_b_telephone' =>$same_as_b_telephone,
       'same_as_b_email' =>$same_as_b_email,

     ]);
   }
   else
   {
     $branch_update = DB::table('bank_lender_contact_userinfos')->where('id', '=', $ccid)
     ->update([ 

       'contact_nametype' =>$contact_nametype,
       'title' =>$contact_title,
       'contact_first_name' =>$contact_first_name,
       'contact_middle_name' =>$contact_middle_name,
       'contact_last_name' =>$contact_last_name,
       'contact_address' =>$contact_address,
       'contact_address1' =>$contact_address1,
       'contact_city' =>$contact_city,
       'contact_state' =>$contact_state,
       'contact_zip' =>$contact_zip,
       'contact_telno1' =>$contact_telno1,
       'contact_telno2' =>$contact_telno2,
       'contact_email' =>$contact_email,
       'same_as_b_address' =>$same_as_b_address,
       'same_as_b_telephone' =>$same_as_b_telephone,
       'same_as_b_email' =>$same_as_b_email,
     ]);
   }
   return redirect()->back()->with(['tab'=>'tab2primary','success'=> 'Record Updated Successfully']);
 }
}

public function addorupdate_employee_contactinfo(Request $request)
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
  $contact_city=isset($request->contact_city) ? $request->contact_city:"";
  $contact_state=isset($request->contact_state) ? $request->contact_state:"";
  $contact_zip=isset($request->contact_zip) ? $request->contact_zip:"";
  $contact_telno1=isset($request->contact_telno1) ? $request->contact_telno1:"";
  $contact_telno2=isset($request->contact_telno2) ? $request->contact_telno2:"";
  $contact_email=isset($request->contact_email) ? $request->contact_email:"";
  $contact_title=isset($request->contact_title) ? $request->contact_title:"";

  $same_as_b_address=isset($request->faxbli3) ? $request->faxbli3:"0";
  $same_as_b_telephone=isset($request->billingtoo123) ? $request->billingtoo123:"0";
  $same_as_b_email=isset($request->emailbli2) ? $request->emailbli2:"0";

  $user_info_count=DB::table('bank_lender_contact_userinfos')->where('contact_type','Employer')->where('b_v_o_id','=',$cid)->count();

  if($user_info_count==0){
    $is_primary=1;
  }else{
    $is_primary=0;
  }

  if($ccid == '0')
  {
    $branch_ids = DB::table('bank_lender_contact_userinfos')
    ->insertGetId([ 
     'b_v_o_id' => $cid,
     'contact_type' => 'Employer',
     'contact_nametype' =>$contact_nametype,
     'title' =>$contact_title,
     'contact_first_name' =>$contact_first_name,
     'contact_middle_name' =>$contact_middle_name,
     'contact_last_name' =>$contact_last_name,
     'contact_address' =>$contact_address,
     'contact_address1' =>$contact_address1,
     'contact_city' =>$contact_city,
     'contact_state' =>$contact_state,
     'contact_zip' =>$contact_zip,
     'contact_telno1' =>$contact_telno1,
     'contact_telno2' =>$contact_telno2,
     'contact_email' =>$contact_email,
     'same_as_b_address' =>$same_as_b_address,
     'same_as_b_telephone' =>$same_as_b_telephone,
     'same_as_b_email' =>$same_as_b_email,
     'is_primary'=>$is_primary,
     
   ]);
    return redirect()->back()->with(['tab'=>'tab2primary','success'=> 'Record Added Successfully']);
  }
  else
  {
    if ($request->stid === 1)
    {
     $branch_update = DB::table('bank_lender_contact_userinfos')->where('id', '=', $ccid)
     ->update([ 


       'contact_nametype' =>$contact_nametype,
       'title' =>$contact_title,
       'contact_first_name' =>$contact_first_name,
       'contact_middle_name' =>$contact_middle_name,
       'contact_last_name' =>$contact_last_name,
       'contact_address' =>$contact_address,
       'contact_address1' =>$contact_address1,
       'contact_city' =>$contact_city,
       'contact_state' =>$contact_state,
       'contact_zip' =>$contact_zip,
       'contact_telno1' =>$contact_telno1,
       'contact_telno2' =>$contact_telno2,
       'contact_email' =>$contact_email,
       'same_as_b_address' =>$same_as_b_address,
       'same_as_b_telephone' =>$same_as_b_telephone,
       'same_as_b_email' =>$same_as_b_email,

     ]);
   }
   else
   {
     $branch_update = DB::table('bank_lender_contact_userinfos')->where('id', '=', $ccid)
     ->update([ 

       'contact_nametype' =>$contact_nametype,
       'title' =>$contact_title,
       'contact_first_name' =>$contact_first_name,
       'contact_middle_name' =>$contact_middle_name,
       'contact_last_name' =>$contact_last_name,
       'contact_address' =>$contact_address,
       'contact_address1' =>$contact_address1,
       'contact_city' =>$contact_city,
       'contact_state' =>$contact_state,
       'contact_zip' =>$contact_zip,
       'contact_telno1' =>$contact_telno1,
       'contact_telno2' =>$contact_telno2,
       'contact_email' =>$contact_email,
       'same_as_b_address' =>$same_as_b_address,
       'same_as_b_telephone' =>$same_as_b_telephone,
       'same_as_b_email' =>$same_as_b_email,
     ]);
   }
   return redirect()->back()->with(['tab'=>'tab2primary','success'=> 'Record Updated Successfully']);
 }
}


   public function vendorupdatenotes(Request $request)
    {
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

   

   public function addorupdate_lender_contactinfo(Request $request)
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
  $contact_city=isset($request->contact_city) ? $request->contact_city:"";
  $contact_state=isset($request->contact_state) ? $request->contact_state:"";
  $contact_zip=isset($request->contact_zip) ? $request->contact_zip:"";
  $contact_telno1=isset($request->contact_telno1) ? $request->contact_telno1:"";
  $contact_telno2=isset($request->contact_telno2) ? $request->contact_telno2:"";
  $contact_email=isset($request->contact_email) ? $request->contact_email:"";
  $contact_title=isset($request->contact_title) ? $request->contact_title:"";

  $same_as_b_address=isset($request->faxbli3) ? $request->faxbli3:"0";
  $same_as_b_telephone=isset($request->bill1) ? $request->bill1:"0";
  $same_as_b_email=isset($request->emailbli2) ? $request->emailbli2:"0";

  $user_info_count=DB::table('bank_lender_contact_userinfos')->where('contact_type','Other')->where('b_v_o_id','=',$cid)->count();

  if($user_info_count==0){
    $is_primary=1;
  }else{
    $is_primary=0;
  }

  if($ccid == '0')
  {
    $branch_ids = DB::table('bank_lender_contact_userinfos')
    ->insertGetId([ 
     'b_v_o_id' => $cid,
     'contact_type' => 'Other',
     'contact_nametype' =>$contact_nametype,
     'title' =>$contact_title,
     'contact_first_name' =>$contact_first_name,
     'contact_middle_name' =>$contact_middle_name,
     'contact_last_name' =>$contact_last_name,
     'contact_address' =>$contact_address,
     'contact_address1' =>$contact_address1,
     'contact_city' =>$contact_city,
     'contact_state' =>$contact_state,
     'contact_zip' =>$contact_zip,
     'contact_telno1' =>$contact_telno1,
     'contact_telno2' =>$contact_telno2,
     'contact_email' =>$contact_email,
     'same_as_b_address' =>$same_as_b_address,
     'same_as_b_telephone' =>$same_as_b_telephone,
     'same_as_b_email' =>$same_as_b_email,
     'is_primary'=>$is_primary,
     'contact_telephoneNo1Type' =>$request->contact_telephoneNo1Type,
     'contact_telephoneNo2Type' =>$request->contact_telephoneNo2Type,
     'contact_ext1' =>$request->contact_ext1,
     'contact_ext2' =>$request->contact_ext2,
     
   ]);
    return redirect()->back()->with(['tab'=>'tab2primary','success'=> 'Record Added Successfully']);
  }
  else
  {
    if ($request->stid === 1)
    {
     $branch_update = DB::table('bank_lender_contact_userinfos')->where('id', '=', $ccid)
     ->update([ 


       'contact_nametype' =>$contact_nametype,
       'title' =>$contact_title,
       'contact_first_name' =>$contact_first_name,
       'contact_middle_name' =>$contact_middle_name,
       'contact_last_name' =>$contact_last_name,
       'contact_address' =>$contact_address,
       'contact_address1' =>$contact_address1,
       'contact_city' =>$contact_city,
       'contact_state' =>$contact_state,
       'contact_zip' =>$contact_zip,
       'contact_telno1' =>$contact_telno1,
       'contact_telno2' =>$contact_telno2,
       'contact_email' =>$contact_email,
       'same_as_b_address' =>$same_as_b_address,
       'same_as_b_telephone' =>$same_as_b_telephone,
       'same_as_b_email' =>$same_as_b_email,
       'contact_telephoneNo1Type' =>$request->contact_telephoneNo1Type,
       'contact_telephoneNo2Type' =>$request->contact_telephoneNo2Type,
       'contact_ext1' =>$request->contact_ext1,
       'contact_ext2' =>$request->contact_ext2,

     ]);
   }
   else
   {
     $branch_update = DB::table('bank_lender_contact_userinfos')->where('id', '=', $ccid)
     ->update([ 

       'contact_nametype' =>$contact_nametype,
       'title' =>$contact_title,
       'contact_first_name' =>$contact_first_name,
       'contact_middle_name' =>$contact_middle_name,
       'contact_last_name' =>$contact_last_name,
       'contact_address' =>$contact_address,
       'contact_address1' =>$contact_address1,
       'contact_city' =>$contact_city,
       'contact_state' =>$contact_state,
       'contact_zip' =>$contact_zip,
       'contact_telno1' =>$contact_telno1,
       'contact_telno2' =>$contact_telno2,
       'contact_email' =>$contact_email,
       'same_as_b_address' =>$same_as_b_address,
       'same_as_b_telephone' =>$same_as_b_telephone,
       'same_as_b_email' =>$same_as_b_email,
       'contact_telephoneNo1Type' =>$request->contact_telephoneNo1Type,
       'contact_telephoneNo2Type' =>$request->contact_telephoneNo2Type, 
       'contact_ext1' =>$request->contact_ext1,
       'contact_ext2' =>$request->contact_ext2, 
     ]);
   }
   return redirect()->back()->with(['tab'=>'tab2primary','success'=> 'Record Updated Successfully']);
 }
}

public function lendercontactdestroy($id)
{
    DB::table('bank_lender_contact_userinfos')->where('id', '=', $id)->delete();
    // return redirect()->back()->with('success', 'Record deleted successfully');
     return redirect()->back()->with(['tab'=>'tab2primary','success'=> 'Record deleted successfully']);
} 
public function getfilenameid(Request $request)
{
    
    $data1 = DB::table('commonregisters')->select('filename')->Where('filename','like',"%{$request->filenames}%")->orderby('filename', 'DESC')->first(); 
   // print_r($data1);die;
    if(isset($data1) && $data1 !=''){
        $expload_data=explode("-",$data1->filename);
          $data= $expload_data[1]+1;
    }else{
        $data="001";
    }
  
    return response()->json($data);
}

public function add_income_expence_category(Request $request)
{

    $income_expense_type = $request->income_expense_type;
    $income_expence_category = $request->income_expence_category;
    $income_expense_id = $request->income_expense_id;
    $sub_category = $request->sub_category;

      if(isset($income_expense_id) && $income_expense_id !=''){

      $returnValue = DB::table('income_expense_category')->where('id', $income_expense_id)
      ->update([ 
      'category' =>$income_expence_category,     
      ]);

      return response()->json([
      'incomesource' => 'success']);
    }else{
      
    $insert = DB::table('income_expense_category')->insert([
            'type'         => $income_expense_type,
            'category'     => $income_expence_category,
            'sub_category' => $sub_category,
        ]);
      
      if ($insert) {
          return response()->json([
              'incomesource' => 'success']);
      } else {
          return response()->json([
              'incomesource' => 'error']);
      }
    }
  
}

public function check_duplicate_expence_category(Request $request)
{
 $income_expense_type = $request->income_expense_type;
 $income_expence_category = $request->income_expence_category;
 $sub_category = $request->sub_category;
 $income_expense_category_count= DB::table('income_expense_category')->select('id')->where('category',$income_expence_category)->where('type',$income_expense_type)->where('sub_category','=',$sub_category)->count();
 return response()->json([
  'income_expense_category_count' => $income_expense_category_count]);
}

public function income_category_delete($id,$cid)
{ 

    DB::table('income_expense_category')->where('id', '=', $id)->delete();

    return redirect('/fac-Bhavesh-0554/workstatus/'. $cid.'/edit?action=tab_income')->with('success', 'Income Category Deleted Successfully');
}

public function getpersonal_expenses(Request $request)
{
  $expense2 = DB::table('expense')->where('client_id', '=', $request->id)->orderby('expense', 'asc')->get();


  $category_id = DB::table('income_expense_category')->where('category', $request->expenses)->first();
  $subcategory = DB::table('income_expense_category')->where('sub_category', $category_id->id)->get();

  
  $arrsi = array();
  foreach ($expense2 as $per) {
   $arrsi[] = $per->typeinsurance;
 }


 $arrsu = array();
 foreach ($expense2 as $per) {
   $arrsu[] = $per->typeutilities;
 } 
 
 $html="<option>Select Sub Category </option>";
 foreach ($subcategory as $row) {

   if($request->expenses=="Utilities"){

     if(in_array($row->category, $arrsu)){
      $disabled1='disabled';
    }else{
      $disabled1='';
    }
  }else{

    if(in_array($row->category, $arrsi)){
      $disabled1='disabled';
    }else{
      $disabled1='';
    }
  }


  $html.="<option value='".$row->category."' ".$disabled1.">".$row->category."</option>";
}

$data['html']=$html;
return response()->json($data);
}

      public function check_filing_year_duplication(Request $request)
    {

      $data=DB::table('personaltaxation')->where('year', $request->year)->where('client_id', $request->id)->count();
      return response()->json([
        'data' => $data]);
    }
    public function getclienttaxationservice(Request $request)
    {

      if(isset($request->taxid)){
        $taxid=explode(",", $request->taxid);
        if($request->id==6){
          $data= DB::table('taxtitles')->whereNotIn('id',  $taxid)->where('service_for','=','personal_taxation_service')->get();
        }else{
          $data=  DB::table('taxtitles')->whereNotIn('id',  $taxid)->where('service_for','=','taxation_service')->get();
        }


      }else{
       if($request->id==6){
        $data= DB::table('taxtitles')->where('service_for','=','personal_taxation_service')->get();
      }else{
        $data=  DB::table('taxtitles')->where('service_for','=','taxation_service') ->get();
      }
    }

    
    $html="<option value=''>Select Taxation </option>";
    foreach ($data as $ti) {
      if($ti->id==Session::get("proposal_taxtitles")){$selected= "selected";}else{
        $selected=''; }
        $html.='<option value="'.$ti->id.'" '. $selected.' class="tax_dis_'.$ti->id.' ">'.$ti->title.'</option>';
      }
      $data['html']=$html;
      return response()->json($data);
    } 

    public function getannual_clienttaxationservice(Request $request)
    {
      if(isset($request->taxid)){

        $parts = explode(",",$request->taxid);
        $filteredParts = array_filter($parts, function($part) {
    return trim($part) !== ''; // Filter out empty or whitespace-only parts
  });
        $result = implode(",", $filteredParts);
      
        $taxid=explode(",", $result);
        $data= DB::table('taxtitles')->whereNotIn('id',  $taxid)->where('service_for','=','annualy_taxation_service')->get();

      }else{

       $data= DB::table('taxtitles')->where('service_for','=','annualy_taxation_service')->get();

     }


     $html="<option value=''>Select Taxation </option>";
     foreach ($data as $ti) {
      if($ti->id==Session::get("proposal_taxtitles")){$selected= "selected";}else{
        $selected=''; }
        $html.='<option value="'.$ti->id.'" '. $selected.' class="tax_dis_'.$ti->id.' ">'.$ti->title.'</option>';
      }
      $data['html']=$html;
      return response()->json($data);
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

function check_dependent_year_duplication(Request $request)
{

  $client_id = $request->client_id;
  $dependent_years1= $request->dependent_years1;
  $data=DB::table('personaltaxation')->where('year',$dependent_years1)->where('client_id',$client_id)->where('dependent_taxtation','=',1)->count();

   echo $data;

}

public function sendemailmarketingmail()
{

    $query = DB::table('email_marketing_history')->where('send_type','=','automatic')->where('status','=','Pending')->get();



    foreach ($query as $value) {
      
        if($value->timezone == 'IST'){
            date_default_timezone_set("Asia/Kolkata");
            $current_date = date('Y-m-d');
            $current_time = date('H:i');
        }else if($value->timezone == 'EST'){
            date_default_timezone_set("America/New_York");
            $current_date = date('Y-m-d');
            $current_time = date('H:i');

        }
        echo "<br>";
        echo $value->timezone;
        echo "<br>";
        echo "<br>";
        echo $value->send_date;
        echo "<br>";
        echo $value->send_time;
        echo "<br>";
        echo $current_date;
        echo "<br>";
        echo $current_time;
      
        $client_ids= explode(',', $value->client_id);

        if(strtotime($value->send_date) == strtotime($current_date) && strtotime($value->send_time) == strtotime($current_time)){
       

            if($value->resource=='employee')
            {
                $result_data=DB::table('employees')->select('id as client_id','email as personal_email','business_id','company_name','business_name','firstName as first_name','lastName as last_name')->whereIn('id',$client_ids)->get();
            }
            else if($value->resource=='vendor')
            {
                $result_data=DB::table('employees')->select('id as client_id','email as personal_email','business_id','company_name','business_name','firstName as first_name','lastName as last_name')->whereIn('id',$client_ids)->get();
            } 
            else if($value->resource=='acandtaxclient' && $value->clienttype != '')
            {
                $result_data=DB::table('commonregisters')->select('id as client_id','email as personal_email','business_name','first_name','last_name','company_name','stateId','status','business_id')->whereIn('id',$client_ids)->get();
            } 
            $rowcount = count($result_data);
          

            $letterrows=DB::table('tbl_lettertype')->select('tbl_lettertype.description','tbl_letter.subject','tbl_lettertype.image','tbl_lettertype.template')->JOIN('tbl_letter','tbl_letter.lettertype','=','tbl_lettertype.id')->where('tbl_letter.id',$value->letter_id)->first(); 
          
            foreach ($result_data as $res) {
                if($res->company_name != null && $res->company_name !=''){
                    $company_name= $res->company_name;
                }else{
                    $company_name= '';
                }

                if($res->business_name != null && $res->business_name !=''){
                    $business_name= $res->business_name;
                }else{
                    $business_name= '';
                }

                if($res->first_name != null && $res->first_name !=''){
                    $first_name= $res->first_name;
                }else{
                    $first_name= '';
                }

                if($res->last_name != null && $res->last_name !=''){
                    $last_name= $res->last_name;
                }else{
                    $last_name= '';
                }

                $body ='Dear, ' .ucfirst($company_name).' '.ucfirst($business_name).' '.ucwords($first_name) .' '.ucwords($last_name).'<br>';
                $toemail=trim($res->personal_email);
                $subject = $letterrows->subject;
             
                if($letterrows->template == '0'){
                    $body .= $letterrows->description;
                    $data = array('email' => $toemail, 'name' =>'Financial Service Center', 'from' =>'noreply@businesssolutionteam.com', 'body'=> $body,'subject' => $subject);       
                    try {
                    \Mail::send( 'fac-Bhavesh-0554/sendmailmanually', $data, function( $message ) use ($data)
                    {
                        $message->to( $data['email'] )->from( $data['from'], $data['name'], $data['body'])->subject($data['subject']);
                    }); 
                  }catch (Exception $e) {
                    // return $e;
            }
                }else if($letterrows->template == '1'){
                 
                    $title = $letterrows->image;
                    $data = array('email' => $toemail, 'name' =>'Financial Service Center', 'from' =>'noreply@businesssolutionteam.com', 'body'=> $body,'subject' => $subject,'title' => $title);       
                    try {
                    \Mail::send( 'fac-Bhavesh-0554/sendimagemailmanually', $data, function( $message ) use ($data)
                    {
                        $message->to( $data['email'] )->from( $data['from'], $data['name'], $data['body'], $data['title'])->subject($data['subject']);
                    }); 
                  }catch (Exception $e) {
                    // return $e;
            }
                }
            }
          
            if($rowcount > 0){  
                $update = DB::table('email_marketing_history')->where('id','=',$value->id)->update(['status' => 'Sent']);
            }
        }
    }
}

}