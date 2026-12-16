<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Models\CorporationRenewRecord;
use View;
use Validator;
use Redirect;
use Session;
use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;
use App\Models\TransferType;
use Illuminate\Support\Facades\DB;
 
use Illuminate\Support\Facades\Auth;
use DateTime;


use Illuminate\Support\Facades\Response;

class AdminWorkstatusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
      $this->middleware('auth');
    }

    public function index()
    {
         $id=Auth::user()->id;
        $renew_records = CorporationRenewRecord::select('*',
                    DB::raw('(CASE WHEN status = "active-owes-curr-yr-ar" THEN "Active Owes Curr. Yr. AR" '
                    . 'WHEN status = "active-compliance" THEN "Active Compliance" '
                    . 'WHEN status = "active-noncompliance" THEN "Active Noncompliance" '
                    . 'WHEN status = "admin-dissolved" THEN "Admin. Dissolved" '
                    . 'WHEN status = "dis-cancel-termin" THEN "Dis-Cancel-Termin" '                    
                    . 'END) AS status_text')
                )
                ->orderBy('renew_year','desc')
                ->get()->toArray();
            
          $pre_year = date('Y')-1;       
        $last_renew_year_record = CorporationRenewRecord::orderBy('id','desc')->limit(1)->pluck('renew_year')->toArray();
        // var_dump($last_renew_year_record);
        $last_renew_year = date('Y',strtotime('-2 year'));
        if(!empty($last_renew_year_record)){
           $last_renew_year = (explode(',',$last_renew_year_record[0]));
           $last_renew_year = end($last_renew_year) + 1;
        }
        $Notes = DB::table('workstatus_notes')->get(); 
         $federal_tax_last = DB::table('admin_federal_income_tax')->orderBy('filling_year', 'DESC')->orderBy('id', 'DESC')->LIMIT(1)->get();
         $state_tax_last = DB::table('admin_state_income_tax')->orderBy('state_filling_year', 'DESC')->orderBy('id', 'DESC')->LIMIT(1)->get();
        $federaloriginaltax_year = DB::table('admin_federal_income_tax')->where('filling_year','=',$pre_year)->where('filling_type','=','Original')->groupBy('filling_year')->get();
        $Incometaxfederal = DB::table('admin_federal_income_tax')->orderBy('filling_year', 'DESC')->groupBy('filling_year')->get(); 
        $Incometaxstate = DB::table('admin_ppt_taxation')->orderBy('taxation_year', 'DESC')->get(); 
        $Incometaxstates = DB::table('admin_state_income_tax')->orderBy('state_filling_year', 'DESC')->groupBy('state_filling_year')->get(); 
        $Incometax2 = DB::table('admin_federal_income_tax')->select('*')->orderBy('filling_year', 'DESC')->get();
        $Incometaxstatee = DB::table('admin_state_income_tax')->select('*')->orderBy('state_filling_year', 'DESC')->get();
        $Incometax = DB::table('admin_ppt_taxation')->select('*')->orderBy('taxation_year', 'DESC')->get();

         $bankdata = DB::table('admin_bank')->select('*')->where('admin_id',$id)->get();
        $buslicense = DB::table('admin_license')->select('*')->where('admin_id', '=',$id)->get();
         $buslicenselicense = DB::table('admin_license')->select('*')->where('admin_id', '=',$id)->where('type','Business License')->orderby('license_year','desc')->get();
         $professionallicense = DB::table('admin_license')->select('*')->where('admin_id', '=',$id)->where('type','Professional License')->orderby('license_year','desc')->get();
         $common = DB::table('users')->select('*')->where('id', '=',$id)->get()->first(); 
         
         /* $formation_latest = DB::table('admin_formation')->where('admin_id','=',1)->latest('id')->first(); */
         $formation = DB::table('admin_formation')->where('admin_id','=',1)->first();
         $adminminutes = DB::table('fsc_minutes')->join('aggreement_master', 'aggreement_master.id', '=', 'fsc_minutes.docminutes')->select('fsc_minutes.*', 'aggreement_master.name')->get();
        $admindoc = DB::table('admintodocument')->leftjoin('aggreement_master', 'aggreement_master.id', '=', 'admintodocument.documentid')->select('admintodocument.*', 'aggreement_master.name')->get();
        return view('Mohan-BA-Admin.workstatus', compact(['Incometaxstatee','Incometax','Incometaxstate','admindoc','adminminutes','formation','renew_records','last_renew_year','Notes','buslicense','buslicenselicense','professionallicense','bankdata','federal_tax_last','state_tax_last','federaloriginaltax_year','Incometaxfederal','Incometaxstates','Incometax2','pre_year','common']));
    }
    public function getbuslicense(Request $request)
{
    $licenseRow = DB::table('admin_license')->where('id',$request->licenseid)->first();
    return response()->json($licenseRow);
}
public function destroylicense(Request $request,$id)
{
    DB::table('admin_license')->where('id','=',$id)->delete();
    $check_licence_record = DB::table('admin_license')->where('id',$id)->get();
    if(count($check_licence_record) == 0)
    {
        DB::table('users')->where('id',Auth::user()->id)->update([
            'business_license_jurisdiction' => '',
            'business_license2' => '',
            'business_license2' => '',
            'business_license1' => '',
            'lic_required' => '2',
            
        ]);
    }
    return redirect('Ganesh-Admin/workstatus?selectedtab=License_tab&subtablic=bus_license')->with('error','Your License Deleted Successfully');
}
public function getbankcodes(Request $request)
{

    $data = DB::table('admin_bank as t1')->select('t1.*','t2.*')->leftJoin('new_banking as t2', function($join){ $join->on('t1.id', '=', 't2.bank_id');})->where('t1.id',$request->id)->get();
    return response()->json($data);  
}



public function updatingeprolicense(Request $request)
{
    $licence_id = $request->licence_id;

    $data = [
        'admin_id' => $request->admin_id,
        'license_year' => $request->license_year,
        'license_gross' => $request->license_gross,
        'license_no' => $request->license_no,
        'license_fee' => $request->license_fee,
        'editlic' => $request->lic,
        'license_status' => $request->license_status,
        'license_method' => $request->license_method,
        'website' => $request->website_link,
        'certificate_no' => $request->certificate_no,
        'license_renew_date' => $request->license_renew_date,
        'bus_license_exp_date' => $request->license_epr_date,
        'license_note' => $request->license_note,
    ];

    $license_copy = null;

    if ($request->hasFile('license_copy')) {
        $file = $request->file('license_copy');
        if ($file->isValid()) {
            $storedPath = s3_upload($file, 'internal/adminupload/license_copy');
            $license_copy = basename($storedPath);
        }
    } else {
        $datetime=date('m/d/Y - H:i:s');
        if ($request->has('lic')) {
            $logo = s3_public_url('admincss/img/logo.png');

            $dateof_payment = date('Y-m-d H:i:s');

            $clirntname = DB::table('users')->first();

            require base_path('storage/app/public/libs/fdpf/fpdf.php');
            $pdf = new \FPDF();
            $pdf->AddPage();
            $pdf->Image($logo, 80, 10, 50); 
            $pdf->Ln(40);
        
            // Add the title
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C'); 
            $pdf->Ln(5); // Line break
        
            // Add License details
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, 'Year: ' . $request->license_year, 0, 1, 'L');
            $pdf->Cell(0, 10, 'Admin ID: ' . 'Admin', 0, 1, 'L');
            $pdf->Cell(0, 10, 'Client Name: ' .$clirntname->legal_name , 0, 1, 'L');
            $pdf->Cell(0, 10, 'Gross Revenue: ' . $request->license_gross, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License No: ' . $request->license_no, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Fee: $' . $request->license_fee, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Status: ' . $request->license_status, 0, 1, 'L');
            $pdf->Cell(0,10,  'Method Of Renewal: ' .$request->license_method, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Certificate: ' . $request->certificate_no, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Issue Date: ' . $request->license_renew_date, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Expiry Date: ' . $request->license_epr_date, 0, 1, 'L');           
            $pdf->Cell(0, 10, 'Done By: ' . 'Admin: '.$datetime, 0, 1, 'L');
        
            // Save the PDF file
            $pdfFilename = time() . '_license.pdf';
            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

            $license_copy = $pdfFilename;
        }
    }
    $license = DB::table('admin_license')->where('id', $licence_id)->update(array_merge($data, ['license_copy' => $license_copy]));

        return redirect('Ganesh-Admin/workstatus?selectedtab=License_tab&subtablic=bus_license')
            ->with('success', 'License updated successfully!');
    
}

    public function saveRenewalRecord(Request $request) {
        try {
            
            $renew_for_year = $request->input('renew_for_year', 
            $request->input('formation_yearbox2', 
            $request->input('formation_yearbox3', '')));

            $renew_record = new CorporationRenewRecord();
            $renew_record->renew_for_year = $request->input('renew_for_year');
            $renew_record->renew_year = $request->input('renew_year');
            $renew_record->renew_amount = $request->input('renew_amount');
            $renew_record->paid_amount = $request->input('paid_amount');
            $renew_record->paid_date = $request->input('paid_date');
            $renew_record->payment_method = $request->input('payment_method');
            $renew_record->receipt = $request->input('receipt');
            $renew_record->officer2 = $request->input('officer2');
            $renew_record->status = $request->input('status');
            $datetime = date('m/d/Y H:i:s');

            // Handle file uploads
           if ($request->hasFile('annually_receipt')) {
                $file = $request->file('annually_receipt');
                $filename = time() . '_annually_receipt_' . $file->getClientOriginalName();
                s3_upload($file, 'internal/adminupload', 's3', $filename);
                $renew_record->annually_receipt = $filename;
            }

            if ($request->hasFile('officer')) {
                $file = $request->file('officer');
                $filename = time() . '_officer_' . $file->getClientOriginalName();
                s3_upload($file, 'internal/adminupload', 's3', $filename);
                $renew_record->officer = $filename;
            }
            
            // Generate PDF if receipt is set
            require base_path('storage/app/public/libs/fdpf/fpdf.php');
            
            if ($request->input('receipt')) {
                
                 $logo = s3_public_url('admincss/img/logo.png'); 
                $datetime = date('m/d/Y H:i:s');
                $pdf = new \FPDF();
                $pdf->AddPage();
                $pdf->Image($logo, 80, 10, 50); 
        
                $pdf->Ln(30);
                // Set title
                $pdf->SetFont('Arial', 'B', 16);
                $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
                $pdf->SetFont('Arial', 'I', 12);
                $pdf->Cell(0, 8, '-- Corporation Renewal --', 0, 1, 'C');
                $pdf->Cell(0, 8, ' State- GA -- SOS', 0, 1, 'C');

                // Add content
                $pdf->SetFont('Arial', '', 12);
                $pdf->Ln(5); // Line break
                $pdf->Cell(0, 8, 'Client Name : Domyinsurance', 0, 1);
                $pdf->Cell(0, 8, 'Renew For : ' . htmlspecialchars($renew_for_year) . ' Year', 0, 1);
                $pdf->Cell(0, 8, 'Renew Year : ' . htmlspecialchars($request->input('renew_year')), 0, 1);
                $pdf->Cell(0, 8, 'Renew Amount : ' . htmlspecialchars($request->input('renew_amount')), 0, 1);
                $pdf->Cell(0, 8, 'Paid Amount : $' . htmlspecialchars($request->input('paid_amount')), 0, 1);
                $pdf->Cell(0, 8, 'Method of Payment : ' . htmlspecialchars($request->input('payment_method')), 0, 1);
                $pdf->Cell(0, 8, 'Paid Date : ' . htmlspecialchars($request->input('paid_date')), 0, 1);
                $pdf->Cell(0, 8, 'Status : ' . htmlspecialchars($request->input('status')), 0, 1);
                $pdf->Cell(0, 8, 'Enter By: Admin - ' . htmlspecialchars($datetime), 0, 1); 
            
                // Output PDF to a file
                $pdfFilename = time() . '_receipt.pdf';

                    s3_upload(
                        $pdf->Output('S'),
                        'internal/adminupload',
                        's3',
                        $pdfFilename
                    );

                    $renew_record->pdffile = $pdfFilename;
            }

            if ($request->input('officer2')) {
                $annualofficers = DB::table('admin_shareholder')->whereNotIn('agent_position', ['transfer', 'Shareholder'])->where('void', '0')->get();
            // Set up FPDF
            $logo = s3_public_url('admincss/img/logo.png'); 
            $datetime = date('m/d/Y H:i:s');
            $pdf = new \FPDF();
            $pdf->AddPage();
            
            // Set logo image
            $pdf->Image($logo, 80, 10, 50);
            
            // Move to the next line after the logo
            $pdf->Ln(30);
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
            $pdf->SetFont('Arial', 'I', 12);
            $pdf->Cell(0, 6, '--Annual Officer--', 0, 1, 'C');
            $pdf->Cell(0, 6, 'State - GA -- SOS', 0, 1, 'C');
            
            // Set client and renewal information
            $pdf->SetFont('Arial', '', 12);
            $pdf->Ln(5); // Line break
            $pdf->Cell(0, 8, 'Client Name: Mitul', 0, 1);
            $pdf->Cell(0, 8, 'Renew For: ' . htmlspecialchars($renew_for_year) . ' Year', 0, 1);
            $pdf->Cell(0, 8, 'Renew Year: ' . htmlspecialchars($request->input('renew_year')), 0, 1);
            $pdf->Cell(0, 8, 'Renew Amount: ' . htmlspecialchars($request->input('renew_amount')), 0, 1);
            $pdf->Cell(0, 8, 'Paid Amount: $' . htmlspecialchars($request->input('paid_amount')), 0, 1);
            $pdf->Cell(0, 8, 'Method of Payment: ' . htmlspecialchars($request->input('payment_method')), 0, 1);
            $pdf->Cell(0, 8, 'Paid Date: ' . htmlspecialchars($request->input('paid_date')), 0, 1);
            $pdf->Cell(0, 8, 'Status: ' . htmlspecialchars($request->input('status')), 0, 1);
            $pdf->Cell(0, 8, 'Entered By: Admin - ' . htmlspecialchars($datetime), 0, 1);
            
            // Officer Information Table
            $pdf->Ln(10); // Line break
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(0, 8, 'Officer Information', 0, 1);
            
            $pdf->SetFont('Arial', '', 10);
            
            // Table header
            $pdf->Cell(30, 8, 'First Name', 1);
            $pdf->Cell(30, 8, 'Middle Name', 1);
            $pdf->Cell(30, 8, 'Last Name', 1);
            $pdf->Cell(20, 8, 'Title', 1);
            $pdf->Ln();
            
            foreach ($annualofficers as $annualofficer) {
                $effective_year = date('Y', strtotime($annualofficer->effective_date));
                $year = $request->input('renew_year');
                $yearArray = explode(',', $year); 

            $minYear = max($yearArray);
                if ($minYear >= $effective_year) {
                    $pdf->Cell(30, 8, $annualofficer->nametype . ' ' . $annualofficer->agent_fname1, 1); 
                    $pdf->Cell(30, 8, $annualofficer->agent_mname1, 1);
                    $pdf->Cell(30, 8, $annualofficer->agent_lname1, 1);
                    $pdf->Cell(20, 8, $annualofficer->agent_position, 1);
                    $pdf->Ln();
               
            }
        }
            // Output the PDF file
            $pdfFilename1 = time().'officer2' . '.pdf';
            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename1);
                $renew_record->pdffile1 = $pdfFilename1;
            }
                $renew_record->save();
    
            return redirect(route('workstatus'))->with('success','Renew record added successfully');
        }catch(\Exception $e){
            return redirect(route('workstatus'))->with('error',$e->getMessage());
        }
    }

     public function update(Request $request)
{
    $requestData = $request->all();

    $renew_record = [];

    $renew_record['renew_for_year'] = $requestData['renew_for_year'];
    $renew_record['renew_year']     = $requestData['renew_year'];
    $renew_record['renew_amount']   = $requestData['renew_amount'];
    $renew_record['paid_amount']    = $requestData['paid_amount'];
    $renew_record['paid_date']      = $requestData['paid_date'];
    $renew_record['payment_method'] = $requestData['payment_method'];
    $renew_record['status']         = $requestData['status'];

    // 1. Annually Receipt Upload
    if ($request->hasFile('annually_receipt')) {
        $file = $request->file('annually_receipt'); // Define file variable here
        $filename = time() . '_annually_receipt_' . $file->getClientOriginalName();
        s3_upload($file, 'internal/adminupload', 's3', $filename);
        
        $renew_record['annually_receipt'] = $filename;
    }

    // 2. Officer File Upload
    if ($request->hasFile('officer')) {
        $file = $request->file('officer'); // Define file variable here
        $filename = time() . '_officer_' . $file->getClientOriginalName();
        s3_upload($file, 'internal/adminupload', 's3', $filename);
        
        $renew_record['officer'] = $filename;
    }

    require base_path('storage/app/public/libs/fdpf/fpdf.php');

    // 3. Edit Receipt FPDF Generation
    if ($request->input('editreceipt')) {
        $pdf = new \FPDF();
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Record On File', 0, 1, 'C');
        $pdf->SetFont('Arial', 'I', 12);
        $pdf->Cell(0, 10, '-- Corporation Renewal--- State- GA -- SOS', 0, 1, 'C');

        $pdf->SetFont('Arial', '', 12);
        $pdf->Ln(10);
        $pdf->Cell(0, 10, 'Client Name : Domyinsurance', 0, 1);
        $pdf->Cell(0, 10, 'Renew For : ' . htmlspecialchars($requestData['renew_for_year']) . ' Year', 0, 1);
        $pdf->Cell(0, 10, 'Renew Year : ' . htmlspecialchars($requestData['renew_year']), 0, 1);
        $pdf->Cell(0, 10, 'Renew Amount : ' . htmlspecialchars($requestData['renew_amount']), 0, 1);
        $pdf->Cell(0, 10, 'Paid Amount : $' . htmlspecialchars($requestData['paid_amount']), 0, 1);
        $pdf->Cell(0, 10, 'Method of Payment : ' . htmlspecialchars($requestData['payment_method']), 0, 1);
        $pdf->Cell(0, 10, 'Paid Date : ' . htmlspecialchars($requestData['paid_date']), 0, 1);
        $pdf->Cell(0, 10, 'Status : ' . htmlspecialchars($requestData['status']), 0, 1);

        $pdfFilename = time() . '.pdf';
        s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

        $renew_record['pdffile'] = $pdfFilename;
    }

    // 4. Edit Officers FPDF Generation
    if ($request->input('editofficers')) {
        $pdf = new \FPDF();
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Record On File', 0, 1, 'C');
        $pdf->SetFont('Arial', 'I', 12);
        $pdf->Cell(0, 10, '-- Corporation Renewal--- State- GA -- SOS', 0, 1, 'C');

        $pdf->SetFont('Arial', '', 12);
        $pdf->Ln(10);
        $pdf->Cell(0, 10, 'Client Name : Domyinsurance', 0, 1);
        $pdf->Cell(0, 10, 'Renew For : ' . htmlspecialchars($requestData['renew_for_year']) . ' Year', 0, 1);
        $pdf->Cell(0, 10, 'Renew Year : ' . htmlspecialchars($requestData['renew_year']), 0, 1);
        $pdf->Cell(0, 10, 'Renew Amount : ' . htmlspecialchars($requestData['renew_amount']), 0, 1);
        $pdf->Cell(0, 10, 'Paid Amount : $' . htmlspecialchars($requestData['paid_amount']), 0, 1);
        $pdf->Cell(0, 10, 'Method of Payment : ' . htmlspecialchars($requestData['payment_method']), 0, 1);
        $pdf->Cell(0, 10, 'Paid Date : ' . htmlspecialchars($requestData['paid_date']), 0, 1);
        $pdf->Cell(0, 10, 'Status : ' . htmlspecialchars($requestData['status']), 0, 1);

        $pdfFilename1 = time() . '_officer2.pdf';
        s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename1);
        
        $renew_record['pdffile1'] = $pdfFilename1;
    }

    $renew_record['receipt'] = isset($requestData['editreceipt']) ? $requestData['editreceipt'] : null;
    $renew_record['officer2'] = isset($requestData['editofficers']) ? $requestData['editofficers'] : null;

    // Database Update
    CorporationRenewRecord::where('id', $requestData['updateid'])->update($renew_record);
    
    return redirect(route('workstatus'))->with('success', 'Renew record Update successfully');
}

 

    public function deleteRenewalRecord(Request $request, $id)
{
    try {
        $renew_record = CorporationRenewRecord::find($id);
        
        if ($renew_record) {
            $renew_record->delete();
            return redirect()->back()->with('success', 'Renew record deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Renew record not found');
        }
    } catch (\Exception $e) {
        return redirect()->route('workstatus')->with('error', $e->getMessage());
    }
}

    public function deleteWorkstatusNote(Request $request){
        try{
             $validated = $request->validate([
                'id'   => 'required|integer',
            ]);

            $id = $validated['id'];
            if(isset($id)){
                $renew_record = DB::table('workstatus_notes')->where('id',$id)->get()->toArray();
                if(!empty($renew_record)){
                    DB::table('workstatus_notes')->where('id',$id)->delete();
                    return redirect('Ganesh-Admin/workstatus?selectedtab=Note_tab&subtab=Note_tab')->with('error','Note deleted successfully');
                }
            }
        }catch(\Exception $e){
            return redirect('Ganesh-Admin/workstatus?selectedtab=Note_tab&subtab=Note_tab')->with('error',$e->getMessage());
        }
    }

    public function addWorkstatusNotes(Request $request)
    {
        $requestData = $request->all();
         $insert2 = DB::table('workstatus_notes')->insert([
                'note' => $requestData['notes'],
            ]);
            $data = [];
                 $data['message'] = 'Your Record Insert Successfully';
                 $data['data'] = $insert2;
                return response()->json($data);
    }
        public function getadminlic(Request $request)
        {
            $data = DB::table('admin_license')
                ->select('id', 'license_copy')
                ->where('id', $request->id)
                ->take(100)
                ->get();

            if ($data->isEmpty())
            {
                $data = "File not Uploaded";

                return response()->json($data);
            }
            else
            {
                foreach ($data as $item)
                {
                    if (!empty($item->license_copy))
                    {
                        $item->license_copy_url = s3_private_url(
                            'adminupload/' . $item->license_copy
                        );
                    }
                    else
                    {
                        $item->license_copy_url = '';
                    }
                }

                return response()->json($data);
            }
        }
    public function adminworkstatuslicen(Request $request)
{
    /*  dd($request->all());  */
    $requestData = $request->all();
    $id = Auth::user()->id;
    $dateof_payment = date('Y-m-d H:i:s');
    $licenfile = '';

    if ($request->hasFile('license_copy')) {
    $file = $request->file('license_copy');
    
    $filename = time() . '_license_copy_' . $file->getClientOriginalName();
    
    // S3 par upload karein
    s3_upload($file, 'internal/adminupload', 's3', $filename);
    
    $licenfile = $filename; 
}else {
        $datetime=date('m/d/Y - H:i:s');
        if ($request->has('lic')) {
            $logo = s3_public_url('admincss/img/logo.png');
        
            // License-related variables (replace these with actual request data or variables)  $license_method=$request->license_method;
            $license_year = $requestData['license_year'];
            $admin_id = $requestData['admin_id'];
            $license_gross = $requestData['license_gross'];
            $license_no = $requestData['license_no'];
            $license_fee = $requestData['license_fee'];
            $editlic = $requestData['lic'];
            $license_status = $requestData['license_status'];
            $license_method = $requestData['license_method'];
            $certificate_no = $requestData['certificate_no'];
            $website = $requestData['website'];
            $license_renew_date = $requestData['license_renew_date'];
            $bus_license_exp_date = $requestData['license_epr_date'];
            $dateof_payment = date('Y-m-d H:i:s');

            $clientnames = DB::table('users')->first();
        
            // Generate and save the PDF using FPDF
            require base_path('storage/app/public/libs/fdpf/fpdf.php');
            $pdf = new \FPDF();
            $pdf->AddPage();
        
            // Add the logo
            $pdf->Image($logo, 80, 10, 50); // Position logo: x=80, y=10, width=50
        
            // Move to the next line after the logo
            $pdf->Ln(40);
        
            // Add the title
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C'); // Title centered
            $pdf->Ln(5); // Line break
        
            // Add License details
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, 'Year : ' . $license_year, 0, 1, 'L');
            $pdf->Cell(0, 10, 'Admin ID : ' . 'Admin', 0, 1, 'L');
            $pdf->Cell(0, 10, 'Client Name : ' . $clientnames->legal_name, 0, 1, 'L');
            $pdf->Cell(0, 10, 'Gross Revenue : ' . $license_gross, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License No : ' . $license_no, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Fee : $' . $license_fee, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Status : ' . $license_status, 0, 1, 'L');
            $pdf->Cell(0, 10, 'Method Of Renewal : ' . $license_method, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Certificate : ' . $certificate_no, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Issue Date : ' . $license_renew_date, 0, 1, 'L');
            $pdf->Cell(0, 10, 'License Expiry Date : ' . $bus_license_exp_date, 0, 1, 'L');
            $pdf->Cell(0, 10, 'Done By:' .'Admin '. $datetime, 0, 1, 'L');
        
            // Save the PDF file
            $pdfFilename = time() . '_license.pdf';
            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
            $licenfile = $pdfFilename;
        }
    }    

    $license_type = isset($requestData['license_type']) ? $requestData['license_type'] : null;
    $license_year = isset($requestData['license_year']) ? $requestData['license_year'] : null;
    $license_gross = isset($requestData['license_gross']) ? $requestData['license_gross'] : null;
    $license_fee = isset($requestData['license_fee']) ? $requestData['license_fee'] : null;
    $license_status = isset($requestData['license_status']) ? $requestData['license_status'] : null;
    $license_method = isset($requestData['license_method']) ? $requestData['license_method'] : null;
    $license_no = isset($requestData['license_no']) ? $requestData['license_no'] : null;
    $certificate_no = isset($requestData['certificate_no']) ? $requestData['certificate_no'] : null;
    $website = isset($requestData['website']) ? $requestData['website'] : null;
    $license_note = isset($requestData['license_note']) ? $requestData['license_note'] : null;
    $license_renew_date = isset($requestData['license_renew_date']) ? $requestData['license_renew_date'] : null;
    $license_epr_date = isset($requestData['license_epr_date']) ? $requestData['license_epr_date'] : null;
    $lic = isset($requestData['lic']) ? $requestData['lic'] : null;
        
    $insert2 = DB::table('admin_license')->insert([
        'type'                => $license_type,
        'admin_id'            => $id,
        'license_year'        => $license_year,
        'license_gross'       => $license_gross,
        'license_fee'         => $license_fee,
        'dateof_payment'      => $dateof_payment,
        'license_status'      => $license_status,
        'license_method'      => $license_method,
        'license_copy'        => $licenfile,
        'license_no'          => $license_no,
        'certificate_no'      => $certificate_no,
        'website'             => $website,
        'license_note'        => $license_note,
        'license_renew_date'  => $license_renew_date,
        'bus_license_exp_date'=> $license_epr_date,
        'editlic'             => $lic,
    ]);

    if($license_type == 'Business License'){

        return redirect('Ganesh-Admin/workstatus?selectedtab=License_tab&subtablic=bus_license')->with('success', 'License added successfully');

    }else{
        return redirect('Ganesh-Admin/workstatus?selectedtab=License_tab&subtablic=Pro_license')->with('success', 'License added successfully');
    }
}

    
    public function getformation(Request $request)
    {
        $formationRow = DB::table('corporation_renew_records')->where('id',$request->formationid)->first();
        return response()->json($formationRow);
    }
    public function addshareledger(Request $request)
{
    $this->validate($request,[
    ]);
    $admin_id=Auth::user()->id;
    $holder_name=$request->holder_name;
    $issue_certificate=$request->issue_certificate;
    $origine_issue_from=$request->origine_issue_from;
    $paid_amount=$request->paid_amount;
    $transfer_date=$request->transfer_date;
    $surrender_certificate=$request->surrender_certificate;
    $surrender_certificate_no=$request->surrender_certificate_no;
    $returnValue = DB::table('admin_shareledger')
    ->insert([ 
       'admin_id' => $admin_id,
       'holder_name' => $holder_name,
       'issue_certificate' =>$issue_certificate,
       'origine_issue_from' =>$origine_issue_from,
       'paid_amount' =>$paid_amount,
       'transfer_date' =>$transfer_date,
       'surrender_certificate' =>$surrender_certificate,
       'surrender_certificate_no' =>$surrender_certificate_no,
   ]);     
    return redirect('Ganesh-Admin/workstatus')->with('success','Share Ledger Added Successfully');
}
public function updateshareledger(Request $request)
{
    $this->validate($request,[
    ]);
    $id=$_REQUEST['ledger_id'];
    $admin_id=Auth::user()->id;
    $holder_name=$_REQUEST['holder_name'];
    $issue_certificate=$_REQUEST['issue_certificate'];
    $origine_issue_from=$_REQUEST['origine_issue_from'];
    $paid_amount=$_REQUEST['paid_amount'];
    $transfer_date=$_REQUEST['transfer_date'];
    $surrender_certificate=$_REQUEST['surrender_certificate'];
    $surrender_certificate_no=$_REQUEST['surrender_certificate_no'];
    DB::table('admin_shareledger')->where('id', '=', $id)
    ->update([
       'admin_id' => $admin_id,
       'holder_name' => $holder_name,
       'issue_certificate' =>$issue_certificate,
       'origine_issue_from' =>$origine_issue_from,
       'paid_amount' =>$paid_amount,
       'transfer_date' =>$transfer_date,
       'surrender_certificate' =>$surrender_certificate,
       'surrender_certificate_no' =>$surrender_certificate_no,
   ]);     
    return redirect('Ganesh-Admin/workstatus')->with('success','Share Ledger Updated Successfully');
}
public function addnewbanking(Request $request)
{
    $this->validate($request,[
    ]);
    $admin_id=$request->admin_id;
    $bank_id=$request->bank_id;
    $bankname_banking=$request->bankname_banking;
    $bankfourdigit=$request->bankfourdigit;
    $banknick_name=$request->banknick_name;
    $bankstartdate=$request->bankstartdate;
    $bank_beginnigbalance=$request->bank_beginnigbalance;
    $bankenddate=$request->bankenddate;
    $bank_notes=$request->bank_notes;
    $bank_accountdoneby=$request->bank_accountdoneby;
    $bank_endingbalance=$request->bank_endingbalance;
    $bank_accountdonedate=$request->bank_accountdonedate;
    $returnValue = DB::table('new_banking')
    ->insert([ 
       'admin_id' => $admin_id,
       'bank_id' => $bank_id,
       'bankfourdigit' =>$bankfourdigit,
       'banknick_name' =>$banknick_name,
       'bankstartdate' =>$bankstartdate,
       'bank_beginnigbalance' =>$bank_beginnigbalance,
       'bankenddate' =>$bankenddate,
       'bank_notes' =>$bank_notes,
       'bank_accountdoneby' =>$bank_accountdoneby,                 
       'bank_endingbalance' =>$bank_endingbalance,
       'bank_accountdonedate' =>$bank_accountdonedate,
   ]);     
    return redirect('Ganesh-Admin/workstatus?selectedtab=Banking_tab&subtab=Banking_tab')->with('error','New Banking Added Successfully');
}

public function newbankingdelete(Request $request,$id)
{
    DB::table('new_banking')->where('id','=',$id)->delete();
    return redirect('Ganesh-Admin/workstatus?selectedtab=Banking_tab&subtab=Banking_tab')->with('error','New Bank Deleted Successfully ');
}
public function getnewbank(Request $request)
{
    $newbankRow = DB::table('new_banking')->where('id',$request->newbankid)->first();
    return response()->json($newbankRow);
}

public function updatenewbanking(Request $request)
{
    $this->validate($request,[
    ]);
    $admin_id=$request->adminnewnk_id;
    $id=$request->newbank_id;
    $bankname_banking=$request->bankname_banking;
    $bankfourdigit=$request->bankfourdigit;
    $banknick_name=$request->banknick_name;
    $bankstartdate=$request->bankstartdate;
    $bank_beginnigbalance=$request->bank_beginnigbalance;
    $bankenddate=$request->bankenddate;
    $bank_notes=$request->bank_notes;
    $bank_accountdoneby=$request->bank_accountdoneby;
    $bank_endingbalance=$request->bank_endingbalance;
    $bank_accountdonedate=$request->bank_accountdonedate;
    $returnValue = DB::table('new_banking')->where('id', '=', $id)
    ->update([ 
       'admin_id' => $admin_id,
       'bankname_banking' => $bankname_banking,
       'bankfourdigit' =>$bankfourdigit,
       'banknick_name' =>$banknick_name,
       'bankstartdate' =>$bankstartdate,
       'bank_beginnigbalance' =>$bank_beginnigbalance,
       'bankenddate' =>$bankenddate,
       'bank_notes' =>$bank_notes,
       'bank_accountdoneby' =>$bank_accountdoneby,                 
       'bank_endingbalance' =>$bank_endingbalance,
       'bank_accountdonedate' =>$bank_accountdonedate,
   ]);     
    return redirect('Ganesh-Admin/workstatus?selectedtab=Banking_tab&subtab=Banking_tab')->with('success','New Banking Updated Successfully');
}

public function storefederal(Request $request)
    {
        /* print_r($request->all());
        exit(); */
        $tax_type = isset($request->tax_type)
        ? $request->tax_type
        : null;
        $admin_id=Auth::user()->id;
        $both_extension = $request->extension_both_tax;
       if ($both_extension == 'both_extension') {

        $filling_type = $request->filling_type;

        $filling_year = $request->filling_year;

        if ($filling_year == '') {
            $filling_year = $request->filling_year_amendment;
        }
            else{
                $filling_year = $request->filling_year;
            }
            $taxationform_no = $request->taxationform_no;
            $federal_tax_duedate=date('Y-m-d',strtotime($request->federal_tax_duedate));
            $federal_filling_method=$request->federal_filling_method;
            $fillingdate=date('Y-m-d',strtotime($request->fillingdate));
            if ($federal_filling_method == 'E-File') {
                $filing_status=$request->filing_status_efile;
            }
            else{
                $filing_status=$request->filing_status;
            }
            $federal_tax_note = $request->federal_tax_note;
            
            $federalpayment_amount = $request->federalpayment_amount;
            $state_filling_type=$request->state_filling_type;
            $state_filling_year=$request->state_filling_year;
            if ($state_filling_year == '') {
                $state_filling_year = $request->state_filling_year_amendment;
            }
            else{
                $state_filling_year = $request->state_filling_year;
            }
            $state_taxationform_no=$request->state_taxationform_no;
            $state_tax_duedate=date('Y-m-d',strtotime($request->state_tax_duedate));
            $state_filling_method=$request->state_filling_method;
            $state_fillingdate=date('Y-m-d',strtotime($request->state_fillingdate));
            if ($state_filling_method == 'E-File') {
                $state_filing_status=$request->state_filing_status_efile;
            }
            else{
                $state_filing_status=$request->state_filing_status;
            }
           $state_tax_note = $request->state_tax_note;
            $statepayment_amount = $request->statepayment_amount;
            $fed_taxfile = '';

            if ($request->hasFile('federal_taxfile')) {
                $file = $request->file('federal_taxfile');
                $filename_federal = time() . '_' . $file->getClientOriginalName();
                
                // S3 par upload karein
                s3_upload($file, 'internal/adminupload', 's3', $filename_federal);
                
                $fed_taxfile = $filename_federal;
            }
          else
          {
            $datetime=date('m/d/Y - H:i:s');
            if(isset($request->taxfile)){
                $logo = s3_public_url('admincss/img/logo.png'); 
                $datetime = date('m/d/Y H:i:s');
                $clientnames = DB::table('users')->first();
                require base_path('storage/app/public/libs/fdpf/fpdf.php');
                $pdf = new \FPDF();
                $pdf->AddPage();
                $pdf->Image($logo, 80, 10, 50); 
        
                $pdf->Ln(30);
                // Set title
                $pdf->SetFont('Arial', 'B', 16);
                $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
                $pdf->SetFont('Arial', 'B', 12);
            
            $pdf->Cell(60, 10, 'Tax Return :', 1, 0, 'L');
            $pdf->Cell(130, 10, $filling_type, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filling Year :', 1, 0, 'L');
            $pdf->Cell(130, 10, $filling_year, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Admin Id:', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin', 1, 1, 'L');

            $pdf->Cell(60, 10, 'Client Name :', 1, 0, 'L');
            $pdf->Cell(130, 10, $clientnames->legal_name, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Form No. :', 1, 0, 'L');
            $pdf->Cell(130, 10, $taxationform_no, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Due Date :', 1, 0, 'L');
            $pdf->Cell(130, 10, $request->federal_tax_duedate, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filing Method :', 1, 0, 'L');
            $pdf->Cell(130, 10, $federal_filling_method, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filing Date :', 1, 0, 'L');
            $pdf->Cell(130, 10, $request->fillingdate, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Status of E-File :', 1, 0, 'L');
            $pdf->Cell(130, 10, $filing_status, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Payment Amount :', 1, 0, 'L');
            $pdf->Cell(130, 10, $federalpayment_amount, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Note :', 1, 0, 'L');
            $pdf->Cell(130, 10, $federal_tax_note, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Enter By:', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin - ' . $datetime, 1, 1, 'L');
            
                // Output PDF to a file
                $pdfFilename = time().'federal' . '.pdf'; 
                s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
                $federalsfile = $pdfFilename;

                        $fed_taxfile =  $federalsfile;
                }else{
                    $fed_taxfile='';
                }
            }
                $federalsfile = $fed_taxfile;

       DB::table('admin_federal_income_tax')->insert([
                'tax_type'               => $tax_type,
                'filling_type'           => $filling_type,
                'filling_year'           => $filling_year,
                'taxationform_no'        => $taxationform_no,
                'federal_tax_duedate'    => $federal_tax_duedate,
                'federal_filling_method' => $federal_filling_method,
                'fillingdate'            => $fillingdate,
                'filing_status'          => $filing_status,
                'federal_taxfile'        => $federalsfile,
                'federalpayment_amount'  => $federalpayment_amount,
                'federal_tax_note'       => $federal_tax_note,
                'taxfile'                => $request->taxfile,
            ]);
        
        $filename_state=time().'_'.$_FILES['state_taxfile']['name'];
        if($_FILES["state_taxfile"]["tmp_name"] !="")
        {
            move_uploaded_file($_FILES['state_taxfile']['tmp_name'],$path1.'/'.$filename_state);
            $state_taxfile=$filename_state;
        }
        else
        {
           /*  $state_taxfile=''; */
           $datetime=date('m/d/Y - H:i:s');
            if(isset($request->statetaxfile)){
                $logo = s3_public_url('admincss/img/logo.png'); 
                $datetime = date('m/d/Y H:i:s');
                $clientnames = DB::table('users')->first();
                $pdf = new \FPDF();
                $pdf->AddPage();
                $pdf->Image($logo, 80, 10, 50); 
        
                $pdf->Ln(30);
                // Set title
                $pdf->SetFont('Arial', 'B', 16);
                $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
                $pdf->SetFont('Arial', 'B', 12);
            
            $pdf->Cell(60, 10, 'Tax Return :', 1, 0, 'L');
            $pdf->Cell(130, 10, $state_filling_type, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filling Year :', 1, 0, 'L');
            $pdf->Cell(130, 10, $state_filling_year, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Admin Id:', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin', 1, 1, 'L');

            $pdf->Cell(60, 10, 'Client Name :', 1, 0, 'L');
            $pdf->Cell(130, 10, $clientnames->legal_name, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Form No. :', 1, 0, 'L');
            $pdf->Cell(130, 10, $state_taxationform_no, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Due Date :', 1, 0, 'L');
            $pdf->Cell(130, 10, $request->state_tax_duedate, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filing Method :', 1, 0, 'L');
            $pdf->Cell(130, 10, $state_filling_method, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filing Date :', 1, 0, 'L');
            $pdf->Cell(130, 10, $request->state_fillingdate, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Status of E-File :', 1, 0, 'L');
            $pdf->Cell(130, 10, $filing_status, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Payment Amount :', 1, 0, 'L');
            $pdf->Cell(130, 10, $statepayment_amount, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Note :', 1, 0, 'L');
            $pdf->Cell(130, 10, $state_tax_note, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Enter By:', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin - ' . $datetime, 1, 1, 'L');
            
                // Output PDF to a file
                 $pdfFilename = time().'state' . '.pdf'; 
                 s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
                $state_taxfile = $pdfFilename;

                        $fed_taxfile =  $state_taxfile;
                }else{
                    $fed_taxfile='';
                }
            }
                $state_taxfile = $fed_taxfile;
        
        
       DB::table('admin_state_income_tax')->insert([
                    'admin_id'              => $admin_id,
                    'state_filling_type'    => $state_filling_type,
                    'state_filling_year'    => $state_filling_year,
                    'state_taxationform_no' => $state_taxationform_no,
                    'state_tax_duedate'     => $state_tax_duedate,
                    'state_filling_method'  => $state_filling_method,
                    'state_fillingdate'     => $state_fillingdate,
                    'filing_status'         => $state_filing_status,
                    'state_taxfile'         => $state_taxfile,
                    'statepayment_amount'   => $statepayment_amount,
                    'state_tax_note'        => $state_tax_note,
                    'statetaxfile'          => $request->statetaxfile,
                ]);
        return redirect('Ganesh-Admin/workstatus?selectedtab=Taxation_tab&subtab=Taxation_tab')->with('success','Taxation Added Successfully');
        exit; 
    }
    else if ($tax_type == 'federal') {
        $filling_type=$request->filling_type;
        $filling_year=$request->filling_year;
        if ($filling_year == '') {
            $filling_year = $request->filling_year_amendment;
        }
        else{
            $filling_year = $request->filling_year;
        }
        $taxationform_no=$request->taxationform_no;
        $federal_tax_duedate=date('Y-m-d',strtotime($request->federal_tax_duedate));
        $federal_filling_method=$request->federal_filling_method;
        $fillingdate=date('Y-m-d',strtotime($request->fillingdate));
        if ($federal_filling_method == 'E-File') {
            $filing_status=$request->filing_status_efile;
        }
        else{
            $filing_status=$request->filing_status;
        }
        $federal_tax_note = $request->federal_tax_note;
        $federalpayment_amount = $request->federalpayment_amount;
        $filename_federal = time() . '_' . $_FILES['federal_taxfile']['name'];

        if (!empty($_FILES['federal_taxfile']['tmp_name'])) {

            $file = $_FILES['federal_taxfile'];

            s3_upload($file, 'internal/adminupload', 's3', $filename_federal);

            $fed_taxfile = $filename_federal;
        }
        else
        {
            $datetime=date('m/d/Y - H:i:s');
            
            if(isset($request->taxfile)){
                $logo = s3_public_url('admincss/img/logo.png'); 
                $datetime = date('m/d/Y H:i:s');
                $clientnames = DB::table('users')->first();
                require base_path('storage/app/public/libs/fdpf/fpdf.php');
                $pdf = new \FPDF();
                $pdf->AddPage();
                $pdf->Image($logo, 80, 10, 50); 
        
                $pdf->Ln(30);
                // Set title
                $pdf->SetFont('Arial', 'B', 16);
                $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
                $pdf->SetFont('Arial', 'B', 12);
                
                // Add content
            
            // Set font for table content
           
            // Add table content
            $pdf->Cell(60, 10, 'Tax Return :', 1, 0, 'L');
            $pdf->Cell(130, 10, $filling_type, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filling Year :', 1, 0, 'L');
            $pdf->Cell(130, 10, $filling_year, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Admin Id:', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin', 1, 1, 'L');

            $pdf->Cell(60, 10, 'Client Name :', 1, 0, 'L');
            $pdf->Cell(130, 10, $clientnames->legal_name, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Form No. :', 1, 0, 'L');
            $pdf->Cell(130, 10, $taxationform_no, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Due Date :', 1, 0, 'L');
            $pdf->Cell(130, 10, $request->federal_tax_duedate, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filing Method :', 1, 0, 'L');
            $pdf->Cell(130, 10, $federal_filling_method, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filing Date :', 1, 0, 'L');
            $pdf->Cell(130, 10, $request->fillingdate, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Status of E-File :', 1, 0, 'L');
            $pdf->Cell(130, 10, $filing_status, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Payment Amount :', 1, 0, 'L');
            $pdf->Cell(130, 10, $federalpayment_amount, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Note :', 1, 0, 'L');
            $pdf->Cell(130, 10, $federal_tax_note, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Enter By:', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin - ' . $datetime, 1, 1, 'L');
            
                // Output PDF to a file
                 $pdfFilename = time().'federal' . '.pdf'; 
                s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
                $federalsfile = $pdfFilename;

                        $fed_taxfile =  $federalsfile;
                }else{
                    $fed_taxfile='';
                }
            }
                $federalsfile = $fed_taxfile;

                DB::table('admin_federal_income_tax')->insert([
                    'admin_id'               => $admin_id,
                    'tax_type'               => $tax_type,
                    'filling_type'           => $filling_type,
                    'filling_year'           => $filling_year,
                    'taxationform_no'        => $taxationform_no,
                    'federal_tax_duedate'    => $federal_tax_duedate,
                    'federal_filling_method' => $federal_filling_method,
                    'fillingdate'            => $fillingdate,
                    'filing_status'          => $filing_status,
                    'federal_taxfile'        => $fed_taxfile,
                    'federalpayment_amount'  => $federalpayment_amount,
                    'federal_tax_note'       => $federal_tax_note,
                    'taxfile'                => $request->taxfile,
                ]);
         return redirect('Ganesh-Admin/workstatus?selectedtab=Taxation_tab&subtab=Taxation_tab')->with('success','Taxation Added Successfully');
        exit;
    }   
    else {
     $state_filling_type=$request->state_filling_type;
     /* $state_filling_year=$request->state_filling_year; */
     if (isset($request->state_filling_year)) {
        $state_filling_year = $request->state_filling_year;
    } else {
        $state_filling_year = '';  // or assign a default value
    }
     if ($state_filling_year == '') {
        $state_filling_year = $request->state_filling_year_amendment;
    }
    else{
       $state_filling_year = $request->state_filling_year;
   }
   $state_taxationform_no=$request->state_taxationform_no;
   $state_tax_duedate=date('Y-m-d',strtotime($request->state_tax_duedate));
   $state_filling_method=$request->state_filling_method;
   $state_fillingdate=date('Y-m-d',strtotime($request->state_fillingdate));
   if ($state_filling_method == 'E-File') {
    $state_filing_status=$request->state_filing_status_efile;
}
else{
    $state_filing_status=$request->state_filing_status;
}
$state_tax_note = $request->state_tax_note;
$statepayment_amount = $request->statepayment_amount;

$filename_state = time() . '_' . $_FILES['state_taxfile']['name'];

if (!empty($_FILES['state_taxfile']['tmp_name'])) {

    $file = $_FILES['state_taxfile'];

    s3_upload($file, 'internal/adminupload', 's3', $filename_state);

    $fed_taxfile = $filename_state;
}
else
{
    $datetime=date('m/d/Y - H:i:s');
    
            if($request->hasFile('statetaxfile')){
                $logo = s3_public_url('admincss/img/logo.png'); 
                $datetime = date('m/d/Y H:i:s');
                $clientnames = DB::table('users')->first();
                require base_path('storage/app/public/libs/fdpf/fpdf.php');
                $pdf = new \FPDF();
                $pdf->AddPage();
                $pdf->Image($logo, 80, 10, 50); 
        
                $pdf->Ln(30);
                // Set title
                $pdf->SetFont('Arial', 'B', 16);
                $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
                $pdf->SetFont('Arial', 'B', 12);
            
            $pdf->Cell(60, 10, 'Tax Return :', 1, 0, 'L');
            $pdf->Cell(130, 10, $state_filling_type, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filling Year :', 1, 0, 'L');
            $pdf->Cell(130, 10, $state_filling_year, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Admin Id:', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin', 1, 1, 'L');

            $pdf->Cell(60, 10, 'Client Name :', 1, 0, 'L');
            $pdf->Cell(130, 10, $clientnames->legal_name, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Form No. :', 1, 0, 'L');
            $pdf->Cell(130, 10, $state_taxationform_no, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Due Date :', 1, 0, 'L');
            $pdf->Cell(130, 10, $request->state_tax_duedate, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filing Method :', 1, 0, 'L');
            $pdf->Cell(130, 10, $state_filling_method, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filing Date :', 1, 0, 'L');
            $pdf->Cell(130, 10, $request->state_fillingdate, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Status of E-File :', 1, 0, 'L');
            $pdf->Cell(130, 10, $request->filing_status, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Payment Amount :', 1, 0, 'L');
            $pdf->Cell(130, 10, $request->statepayment_amount, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Note :', 1, 0, 'L');
            $pdf->Cell(130, 10, $request->state_tax_note, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Enter By:', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin - ' . $datetime, 1, 1, 'L');
            
                // Output PDF to a file
                 $pdfFilename = time().'state' . '.pdf'; 
               s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
                $state_taxfile = $pdfFilename;

                        $fed_taxfile =  $state_taxfile;
                }else{
                    $fed_taxfile='';
                }
            }
               $fed_taxfile='';
                $state_taxfile = $fed_taxfile;

            DB::table('admin_state_income_tax')->insert([
                'admin_id'              => $admin_id,
                'state_filling_type'    => $state_filling_type,
                'state_filling_year'    => $state_filling_year,
                'state_taxationform_no' => $state_taxationform_no,
                'state_tax_duedate'     => $state_tax_duedate,
                'state_filling_method'  => $state_filling_method,
                'state_fillingdate'     => $state_fillingdate,
                'filing_status'         => $state_filing_status,
                'state_taxfile'         => $state_taxfile,
                'statepayment_amount'   => $statepayment_amount,
                'state_tax_note'        => $state_tax_note,
                'statetaxfile'          => $request->statetaxfile,
            ]);

return redirect('Ganesh-Admin/workstatus?selectedtab=Taxation_tab&subtab=Taxation_tab')->with('success','Taxation Added Successfully');
exit;
}
}   
public function updatetaxation(Request $request)
{
    $federal_tax_id = $request->federal_tax_id;
    $filling_type=$request->filling_type;
    $filling_year=$request->filling_year;
    $taxationform_no=$request->taxationform_no;
    $federal_tax_duedate=date('Y-m-d',strtotime($request->federal_tax_duedate));
    $federal_filling_method=$request->federal_filling_method;
    $fillingdate=date('Y-m-d',strtotime($request->fillingdate));
    if ($federal_filling_method == 'E-File') {
        $filing_status=$request->filing_status_efile;
    }
    else{
        $filing_status=$request->filing_status;
    }
    $federal_tax_note = $request->federal_tax_note;
    $federalpayment_amount =$request->federalpayment_amount;
    $filename2 = time() . '_' . $_FILES['federal_taxfile2']['name'];

    if (isset($_FILES['federal_taxfile2']) && !empty($_FILES['federal_taxfile2']['tmp_name'])) {

    $file = request()->file('federal_taxfile2');

    s3_upload($file, 'internal/adminupload', 's3', $filename2);

    $fed_taxfile = $filename2;

    if (!empty($request->fed_taxfile_2)) {

            Storage::disk('s3')->delete(
                'internal/adminupload/' . $request->fed_taxfile_2
            );
        }
    }
    else
    {
       $datetime=date('m/d/Y - H:i:s');
       if(isset($request->edittaxfile)){
           $logo = s3_public_url('admincss/img/logo.png'); 
           $datetime = date('m/d/Y H:i:s');
           $clientnames = DB::table('users')->first();
           require base_path('storage/app/public/libs/fdpf/fpdf.php');
           $pdf = new \FPDF();
           $pdf->AddPage();
           $pdf->Image($logo, 80, 10, 50); 
   
           $pdf->Ln(30);
           // Set title
           $pdf->SetFont('Arial', 'B', 16);
           $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
           $pdf->SetFont('Arial', 'B', 12);
           
           // Add content
       
       // Set font for table content
      
       // Add table content
       $pdf->Cell(60, 10, 'Tax Return :', 1, 0, 'L');
       $pdf->Cell(130, 10, $filling_type, 1, 1, 'L');

       $pdf->Cell(60, 10, 'Filling Year :', 1, 0, 'L');
       $pdf->Cell(130, 10, $filling_year, 1, 1, 'L');

       $pdf->Cell(60, 10, 'Admin Id:', 1, 0, 'L');
       $pdf->Cell(130, 10, 'Admin', 1, 1, 'L');

       $pdf->Cell(60, 10, 'Client Name :', 1, 0, 'L');
       $pdf->Cell(130, 10, $clientnames->legal_name, 1, 1, 'L');

       $pdf->Cell(60, 10, 'Form No. :', 1, 0, 'L');
       $pdf->Cell(130, 10, $taxationform_no, 1, 1, 'L');

       $pdf->Cell(60, 10, 'Due Date :', 1, 0, 'L');
       $pdf->Cell(130, 10, $request->federal_tax_duedate, 1, 1, 'L');

       $pdf->Cell(60, 10, 'Filing Method :', 1, 0, 'L');
       $pdf->Cell(130, 10, $federal_filling_method, 1, 1, 'L');

       $pdf->Cell(60, 10, 'Filing Date :', 1, 0, 'L');
       $pdf->Cell(130, 10, $request->fillingdate, 1, 1, 'L');

       $pdf->Cell(60, 10, 'Status of E-File :', 1, 0, 'L');
       $pdf->Cell(130, 10, $filing_status, 1, 1, 'L');

       $pdf->Cell(60, 10, 'Payment Amount :', 1, 0, 'L');
       $pdf->Cell(130, 10, $federalpayment_amount, 1, 1, 'L');

       $pdf->Cell(60, 10, 'Note :', 1, 0, 'L');
       $pdf->Cell(130, 10, $federal_tax_note, 1, 1, 'L');

       $pdf->Cell(60, 10, 'Enter By:', 1, 0, 'L');
       $pdf->Cell(130, 10, 'Admin - ' . $datetime, 1, 1, 'L');
       
           // Output PDF to a file
            $pdfFilename = time().'federal' . '.pdf'; 
           s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
           $federalsfile = $pdfFilename;

                   $fed_taxfile =  $federalsfile;
           }else{
               $fed_taxfile='';
           }
       }
           $federalsfile = $fed_taxfile;
    $returnValue = DB::table('admin_federal_income_tax')->where('id', '=', $federal_tax_id)
    ->update([ 
       'filling_type' =>$filling_type,
       'filling_year' =>$filling_year,
       'taxationform_no' =>$taxationform_no,
       'federal_tax_duedate' =>$federal_tax_duedate,
       'federal_filling_method' =>$federal_filling_method,
       'fillingdate' =>$fillingdate,
       'taxfile' => $request->edittaxfile,
       'filing_status' =>$filing_status,
       'federal_tax_note' =>$federal_tax_note,
       'federal_taxfile' =>$fed_taxfile,
       'federalpayment_amount' =>$federalpayment_amount]);     
    return redirect('Ganesh-Admin/workstatus?selectedtab=Taxation_tab&subtab=Taxation_tab')->with('success','Your Taxation Updated Successfully ');
}
public function updatestatetaxation(Request $request)
{
   $state_tax_id=$request->state_tax_id;
   $state_filling_type=$request->state_filling_type;
   $stae_filling_year=$request->state_filling_year;
   if ($stae_filling_year == '') {
    $state_filling_year = $request->state_filling_year_amendment;
    }
    else{
        $state_filling_year = $request->state_filling_year;
    }
    $state_taxationform_no=$request->state_taxationform_no;
    $state_tax_duedate=date('Y-m-d',strtotime($request->state_tax_duedate));
    $state_filling_method=$request->state_filling_method;
    $state_fillingdate=date('Y-m-d',strtotime($request->state_fillingdate));
    if ($state_filling_method == 'E-File') {
        $state_filing_status=$request->state_filing_status_efile;
    }
    else{
        $state_filing_status=$request->state_filing_status;
    }
    $state_tax_note = $request->state_tax_note;
    $statepayment_amount =$request->statepayment_amount;

    $filename2 = time() . '_' . $_FILES['state_taxfile2']['name'];

    if (isset($_FILES['state_taxfile2']) && !empty($_FILES['state_taxfile2']['tmp_name'])) {

    $file = request()->file('state_taxfile2');

    s3_upload($file, 'internal/adminupload', 's3', $filename2);

    $state_taxfile  = $filename2;

    if (!empty($request->state_taxfile_2)) {

            Storage::disk('s3')->delete(
                'internal/adminupload/' . $request->state_taxfile_2
            );
        }
    }
    else
    {
        $state_taxfile=$request->state_taxfile_2;
    }
    $returnValue = DB::table('admin_state_income_tax')->where('id', '=', $state_tax_id)
    ->update([ 
       'state_filling_type' =>$state_filling_type,
       'state_filling_year' =>$state_filling_year,
       'state_taxationform_no' =>$state_taxationform_no,
       'state_tax_duedate' =>$state_tax_duedate,
       'state_filling_method' =>$state_filling_method,
       'state_fillingdate' =>$state_fillingdate,
       'filing_status' =>$state_filing_status,
       'state_tax_note' =>$state_tax_note,
       'state_taxfile' =>$state_taxfile,
       'statepayment_amount' =>$statepayment_amount]);
    return redirect('Ganesh-Admin/workstatus?selectedtab=Taxation_tab&subtab=Taxation_tab')->with('success','Your Taxation Updated Successfully ');
}
public function destroyfedtax(Request $request, $id)
{
    $check_fed_file = DB::table('admin_federal_income_tax')
        ->where('id', $id)
        ->get();

    $check_fedfile = $check_fed_file[0]->federal_taxfile;

    if (isset($check_fedfile) && $check_fedfile != '') {

        s3_delete('adminupload/' . $check_fedfile);
    }

    $formation = DB::table('admin_federal_income_tax')
        ->where('id', '=', $id)
        ->delete();

    return redirect(
        'Ganesh-Admin/workstatus?selectedtab=Taxation_tab&subtab=Taxation_tab'
    )->with(
        'error',
        'Your Federal Tax Deleted Successfully '
    );
}
public function gettaxation(Request $request)
{
    $taxationRow = DB::table('admin_federal_income_tax')->where('id',$request->taxationid)->first();
    return response()->json($taxationRow);
}

public function getadminformation(Request $request)
{
    $data = DB::table('corporation_renew_records')
        ->select('id', 'annually_receipt')
        ->where('id', $request->id)
        ->take(100)
        ->get();

    if ($data->isEmpty())
    {
        return response()->json("File not Uploaded");
    }
    else
    {
        foreach ($data as $item)
        {
            if (!empty($item->annually_receipt))
            {
                $item->annually_receipt_url = s3_private_url('adminupload/' . $item->annually_receipt);
            }
            else
            {
                $item->annually_receipt_url = '';
            }
        }

        return response()->json($data);  
    }
}

public function getadminformation2(Request $request)
{
    $data = DB::table('corporation_renew_records')
        ->select('id', 'officer')
        ->where('id', $request->id)
        ->take(100)
        ->get();

    // अगर डेटा खाली है (empty)
    if ($data->isEmpty())
    {
        return response()->json("File not Uploaded");
    }
    else
    {
        foreach ($data as $item)
        {
            if (!empty($item->officer))
            {
                $item->officer_url = s3_private_url('adminupload/' . $item->officer);
            }
            else
            {
                $item->officer_url = '';
            }
        }

        return response()->json($data);  
    }
}

    public function resetcerti(Request $request)
    {
        DB::table('sharecerti_pno')->delete();
        $client_shareholders = DB::table('admin_shareholder')
        ->orderBy('id')
        ->get();
        foreach ($client_shareholders as $shareholder) {
            DB::table('admin_shareholder')
                ->where('id', $shareholder->id)
                ->update(['certificate_number' =>'']);
            }
        //return redirect()->back()->with('success', 'Your Data Reset Successfully ');
        return redirect('Ganesh-Admin/workstatus?action2=ShareCerti')->with('error', 'Your Data Reset Successfully.');
    } 

    public function insertpData(Request $request)
    {

        // Insert data into the database
        DB::table('sharecerti_pno')->insert([
            'issueno' => $request->input('issueno'),
            'stockno' => $request->input('stockno'),
            'starting_certi' => $request->input('starting_certi'),
        ]);

        $client_shareholders = DB::table('admin_shareholder')
        ->where('agent_per','!=','0.00')
        ->orderBy('id')
        ->get();

        $certificate_number = $request->starting_certi;
        
        foreach ($client_shareholders as $shareholder) {
            DB::table('admin_shareholder')
                ->where('id', $shareholder->id) 
                ->update(['certificate_number' => $certificate_number]);
            $certificate_number++;
        }

        // Return response
        return redirect('/Ganesh-Admin/workstatus?action2=ShareCerti')
         ->with('success', 'Data saved Successfully');

        /* return  redirect('/Ganesh-Admin/workstatus')->with('success', 'data inserted successfully'); */
    }

    public function CertificateAdd(Request $request)
    {
        
        foreach ($request->certi_no as $key => $certi_no) {
            $existingCertificate = Certificate::where('certi_no', $certi_no)->first();
            
            if ($existingCertificate) {
                // Update the existing record
                $existingCertificate->update([
                    'holder_name' => $request->holder_name[$key],
                    'no_of_share' => $request->no_of_share[$key],
                    'effective_date' => $request->effective_date[$key],
                    'amount' => $request->amount[$key],
                    'void' => $request->has('void') ? $request->void[$key] : null,
                ]);
            } else {
                
                Certificate::create([
                    'certi_no' => $certi_no,
                    'holder_name' => $request->holder_name[$key],
                    'no_of_share' => $request->no_of_share[$key],
                    'effective_date' => $request->effective_date[$key],
                    'amount' => $request->amount[$key],
                    'void' => $request->has('void') ? $request->void[$key] : null,
                ]);
            }
        }  
}   

public function delete($certi_id)
{
    $certificate = Certificate::find($certi_id);

    if ($certificate) {
        $certificate->delete();
        return response()->json(['message' => 'Certificate deleted successfully'], 200);
    } else {
        return response()->json(['error' => 'Certificate not found'], 404);
    }
}

/* public function deletetranstype($id)
{
    $transtype =    DB::table('fsc_sharetrf')->where('id', $id)->delete();

    return redirect('/Ganesh-Admin/workstatus?action2=ShareTrf')
         ->with('success', 'Transtype deleted successfully');

    return redirect()->back()->with('success', 'Transtype deleted successfully');
} */

public function deletetranstype($id)
{

    DB::table('agreementshare')->where('sharetransid',$id)->delete();
    $transtype = TransferType::find($id);

    if (!$transtype) {
        return redirect('/Ganesh-Admin/workstatus?action2=ShareTrf')
->with('error', 'Transtype not found');
    }

    $transtype->delete();

    return redirect('/Ganesh-Admin/workstatus?action2=ShareTrf')
         ->with('error', 'Transtype deleted successfully');
}



public function storetranstype(Request $request)
{
    
   
    /* echo "<pre>";print_r($_GET);die;  */

       if ($request->hasFile('givetoclient_file')) {

            $file = $request->file('givetoclient_file');

            $filename = time() . '_' . $file->getClientOriginalName();

            s3_upload(
                $file,
                'internal/givetoclient',
                's3',
                $filename
            );
        }

        $transfer = DB::table('aggreement_master')->where('name', $request->trans_sharetrans)->first();

        $clientdetail = DB::table('users')->first();

        $shareholder = DB::table('admin_shareholder')->orderBy('id', 'asc')->get();

        $formation_date = date('F jS, Y', strtotime($clientdetail->due_date));

        $agentname = $clientdetail->agent_fname . ' ' . $clientdetail->agent_mname . ' ' . $clientdetail->agent_lname;

        $state = $clientdetail->state_of_formation;

        $formationadd = $clientdetail->address;

        if ($clientdetail->company_name == '') {

            $clientname = ucfirst($clientdetail->nametype) . '. ' . $clientdetail->first_name . ' ' . $clientdetail->last_name;
        } else {

            $clientname = $clientdetail->company_name;
        }

        $business_city_1 = $clientdetail->company_city;

        $business_state_1 = $clientdetail->company_state;

        $bussiness_zip_1 = $clientdetail->company_zip;

        $business_country_1 = $clientdetail->physical_city;

        $no = DB::table('sharecerti_pno')->value('starting_certi'); 

        $trans_from = $request->trans_from;
        $trans_to = $request->trans_to;
        $opendate = $request->trans_date;
        $total_price = $request->total_price;
        $trans_shares = $request->trans_shares;
        $purchase_price = $request->purchase_price;
        $trans_shares_name = $request->trans_shares_name;

        

        if($no != ''){
        $trans_no = $no;
        } else {
        $trans_no = '';
        }

        $date = DateTime::createFromFormat('m/d/Y', $opendate);

        // Format the date into 'Month day, year' format
        $formattedDate = $date->format('F d, Y');

        function numberToWords($number) {
    // Array of words for numbers
    $words = [
        '', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine',
        'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'
    ];

    // Array of tens
    $tens = [
        '', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'
    ];

    // Special case for zero
    if ($number == 0) {
        return 'zero';
    }

    $wordsString = '';

    // Handling hundreds place
    if ($number >= 100) {
        $wordsString .= $words[(int)($number / 100)] . ' hundred ';
        $number %= 100;
    }

    
}

$trans_shares_words = numberToWords($trans_shares);


if (isset($transfer) && is_object($transfer) && isset($transfer->agreementdoc)) {
    $file1 = $transfer->agreementdoc;
} else {
    
    $file1 = null; 
}

        $file_ext = basename($file1, ".docx");

        $statename = "";

        if ($state == "GA") {

            $statename = "GEORGIA";
        }

        if ($state == "CO") {

            $statename = "COLORADO";
        }

        if ($state == "AL") {

            $statename = "ALABAMA";
        }

        if ($state == "LA") {

            $statename = "LOS ANGELES";
        }

        if ($state == "TN") {

            $statename = "TENNESSEE";
        }

        if ($state == "WY") {

            $statename = "WYOMING";
        }





        //echo "<pre>";print_r($shareholder);die;

        $shareholderdata1 = '<table style="width: 100%; border: none;">

    <thead>

    <tr>

    <th style="border: none;text-align: left !important;">Name</th>

    <th style="border: none;">Contributions</th>

    <th style="border: none;">Fair Market Value</th>

    <th style="border: none;">% interest in LLC</th>

    </tr>

    </thead>

    <tbody>';

        $shareholderdata2 = '';

        foreach ($shareholder as $key) {

            if ($key->agent_fname1 != '') {

                $shareholderdata2 .= '<tr>

            <td style="text-align: left;"><p>' . $key->agent_fname1 . ' ' . $key->agent_mname1 . ' ' . $key->agent_lname1 . '</p></td>

           <td style="text-align: center;"><p></p></td>

            <td style="text-align: center;"><p></p></td>

            <td style="text-align: right;"><p>' . $key->agent_per . '</p></td>

            </tr>';
            }
        }

        $shareholderdata2 .= '</tbody>

    </table>';



        $totalshareholder = $shareholderdata1 . $shareholderdata2;

        $currentdate = date('M d, Y');

        $whattogive = '';

        if (isset($transfer) && is_object($transfer) && isset($transfer->description)) {
            $str = $transfer->description;
        } else {
            // Handle the case where $transfer is not an object or description is not set
            $str = 'Default value or error message'; // Adjust as needed
        }
        
            
        if ($str != '') {

            
            $returnValue = DB::table('fsc_sharetrf')
                ->insertGetId([
                   //'document' => $file,
                    'admintrans_no' => $request->input('trans_no'),
                    'admintrans_date' => $request->input('trans_date'),
                    'admintrans_from' => $request->input('trans_from'),
                    'admintrans_shares_name' => $request->input('trans_shares_name'),
                    'admintrans_shares' => $request->input('trans_shares'),
                    'admintrans_to' => $request->input('trans_to'),
                    'adminpurchase_price' => $request->input('purchase_price'),
                    'admintotal_price' => $request->input('total_price'),
                    'admin_position' => $request->input('position'),
                    'admintrans_sharetrans' => $request->input('trans_sharetrans'),
                    //'sharetranfer'=>$federalsfile,
                ]);

            $tranname=explode(' ',$request->input('trans_from'));
            $getdetailsaftertr=DB::table('admin_shareholder')->where('agent_fname1',$tranname['0'])->where('agent_lname1',$tranname['2'])->where('void','0')->first();
            $lastnumber=DB::table('admin_shareholder')->select('certificate_number','agent_per')->where('agent_per','!=','0.00')->orderBy('id','DESC')->first();
            $trans_toname=explode(' ',$request->input('trans_to'));


            
            $newCertificateNumber = (int)$lastnumber->certificate_number + 1;
            $newCertificateNumbertwoold = (int)$lastnumber->certificate_number + 2;

            DB::table('admin_shareholder')
                ->insertGetId([
                   //'document' => $file,
                    'nametype' => $trans_toname['0'],
                    'agent_fname1' =>  $trans_toname['1'],
                    'agent_mname1' => $trans_toname['2'],
                    'agent_lname1' =>  $trans_toname['3'], 
                    'admin_id' => '',   
                    'agent_orignalissue' => $request->input('trans_from'),
                    'agent_per' => $request->input('trans_shares'),
                    'effective_date' => $request->input('trans_date'),
                    'amount' => $request->input('total_price'),
                    'trans_no' => $request->input('trans_no'),                
                    'agentstatus' => 'Active',
                    'sharetype' => 'transfer', 
                    'agent_position' =>$request->input('agent_position'),            
                    'void'=>'0',
                    'certificate_number'=>$newCertificateNumber,    
                    
                ]);

                DB::table('admin_shareholder')
                        ->where('id', $getdetailsaftertr->id) 
                        ->update(array(
                            'void' => '1',
                            'agentstatus' =>'InActive',
                            'ShareCertificateNoSurrendered' => isset($getdetailsaftertr->certificate_number) ? $getdetailsaftertr->certificate_number : NULL,
                            'sellshare'=>$request->input('trans_shares'),
                            ));
 
                    $remainingshare= sprintf("%.2f", $getdetailsaftertr->agent_per)- sprintf("%.2f", $request->input('trans_shares'));
                    if($remainingshare != '0.00')
                    {
                        DB::table('admin_shareholder')
                        ->insertGetId([
                            'nametype' =>  $getdetailsaftertr->nametype,
                            'agent_fname1' =>  $getdetailsaftertr->agent_fname1,
                            'agent_mname1' =>$getdetailsaftertr->agent_mname1,
                            'agent_lname1' =>  $getdetailsaftertr->agent_lname1, 
                            'admin_id' => '',   
                            'agent_orignalissue' =>$getdetailsaftertr->agent_orignalissue,
                            'agent_per' => number_format($remainingshare,2),
                            'effective_date' => $getdetailsaftertr->effective_date,
                            'agentstatus' => 'Active',
                            'sharetype' => $getdetailsaftertr->sharetype, 
                            'agent_position' =>$request->input('agent_position'),            
                            'void'=>'0',
                            'certificate_number'=>$newCertificateNumbertwoold,    
                        ]);
        
                    }
                
             require base_path('storage/app/public/libs/fdpf/fpdf.php');
        if($clientdetail->corporation=='Corporation'){
            if($request->input('trans_sharetrans')=="Offer To Purchase Shares")
            {
                $transferoff = DB::table('forms')->where('name','Offer To Purchase Shares')->first();
                $str = str_replace('&nbsp;', '', $transferoff->description);          
                    if ($str != '') {
                        $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                        $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                        $new = '';
                        for ($i = 0; $i < count($arr); $i++) {
                            
                            if ($i == 0) {
                                $new = str_replace($arr[$i], $array_values[$i], $str);
                            } else {
                                $new = str_replace($arr[$i], $array_values[$i], $new);
                            }
                        }
                        $file = $new;
                        $files = [];
                        $datetime = date('Y-m-d H:i:s');
                        $alldata=explode(' ',$request->input('trans_to'));
                        $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();
                        
                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($file), 0, 1); 
                          
                            $pdfFilename = time() . '_offer.pdf';
                           s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

                            $federalsfile6 = $pdfFilename; 

                       DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Offer To Purchase Shares',
                                'filename'=>$federalsfile6,
                            ]);
                    }
                       //secound pdf
                       $transferac= DB::table('forms')->where('name','Acceptance Of Offer To Purchase Shares')->first();
                       /*  $strnew = $transferac->description;  */
                        $strnew = str_replace('&nbsp;', '', $transferac->description);  
                        if ($strnew != '') {
                            $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                            $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                            $new = '';
                            for ($i = 0; $i < count($arr); $i++) {
                                if ($i == 0) {
                                    $new = str_replace($arr[$i], $array_values[$i], $strnew);
                                } else {
                                    $new = str_replace($arr[$i], $array_values[$i], $new);
                                }
                            }
                            $fileaccews = $new;
                            
                            $files = [];
                            $datetime = date('Y-m-d H:i:s');
                            $alldata=explode(' ',$request->input('trans_to'));
                            $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();                            
                            
                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($fileaccews), 0, 1); 
                            $pdfFilename = time() . '_acceptance.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

                            $federalsfile1 = $pdfFilename; 
                            DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Acceptance Of Offer To Purchase Shares',
                                'filename'=>$federalsfile1,
                            ]);
                        }  
                        
                        //3th pdf
                       $transferst = DB::table('forms')->where('name','Stock Transfer')->first();
                       $strnewst = str_replace('&nbsp;', '', $transferst->description); 
                       
                       if ($strnew != '') {
                           $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                           $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                           $new = '';
                           for ($i = 0; $i < count($arr); $i++) {
                               if ($i == 0) {
                                 $new = str_replace($arr, $array_values, $strnewst);
                                  /*  $new = str_replace($arr[$i], $array_values[$i], $strnewst); */
                               } else {
                                $new = str_replace($arr, $array_values, $new);
                                   /* $new = str_replace($arr[$i], $array_values[$i], $new); */
                               }
                           }
                           $fileaccewss = $new;
                          
                           $files = [];
                           $datetime = date('Y-m-d H:i:s');
                           $alldata=explode(' ',$request->input('trans_to'));
                           $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();

                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($fileaccewss), 0, 1); 
                            $pdfFilename = time() . '_stock.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
                           $federalsfile2 = $pdfFilename; 

                           DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Stock Transfer',
                                'filename'=>$federalsfile2,
                            ]);
                       } 

            }elseif ($request->input('trans_sharetrans')=="Acceptance Of Offer To Purchase Shares") {
                    //secound pdf
                    $transferac= DB::table('forms')->where('name','Acceptance Of Offer To Purchase Shares')->first();
                    
                    /* $strnew = $transferac->description; */   
                    $strnew = str_replace('&nbsp;', '', $transferac->description);             
                    if ($strnew != '') {
                        $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                        $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                        $new = '';
                        
                        for ($i = 0; $i < count($arr); $i++) {
                            if ($i == 0) {
                                $new = str_replace($arr[$i], $array_values[$i], $strnew);
                            } else {
                                $new = str_replace($arr[$i], $array_values[$i], $new);
                            }
                        }
                        $fileaccewsss = $new;
                        $files = [];
                        $datetime = date('Y-m-d H:i:s');
                        $alldata=explode(' ',$request->input('trans_to'));
                        $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();
                       
                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($fileaccewsss), 0, 1); 
                           
                            $pdfFilename = time() . '_acceptance.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

                        $federalsfile3 = $pdfFilename; 
                      
                        DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Acceptance Of Offer To Purchase Shares',
                                'filename'=>$federalsfile3,
                            ]);
                    }  
              
                    //3th pdf
                    $transferst = DB::table('forms')->where('name','Stock Transfer')->first();
                    /* $strnewst = $transferst->description; */  
                    $strnewst = str_replace('&nbsp;', '', $transferst->description);
                    if ($strnew != '') {
                        $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                        $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                        $new = '';
                        for ($i = 0; $i < count($arr); $i++) {
                            if ($i == 0) {
                                $new = str_replace($arr[$i], $array_values[$i], $strnewst);
                            } else {
                                $new = str_replace($arr[$i], $array_values[$i], $new);
                            }
                        }
                        $fileaccewsssr = $new;
                        $files = [];
                        $datetime = date('Y-m-d H:i:s');
                        $alldata=explode(' ',$request->input('trans_to'));
                        $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();

                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($fileaccewsssr), 0, 1); 
                            $pdfFilename = time() . '_stock.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
                          
                        $federalsfile4 = $pdfFilename; 

                        DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Stock Transfer',
                                'filename'=>$federalsfile4,
                            ]);
                    } 
            }elseif ($request->input('trans_sharetrans')=="Stock Transfer") {
              //3th pdf
              $transferst = DB::table('forms')->where('name','Stock Transfer')->first();
             /* $strnewst = isset($transferst->description) ? $transferst->description : 'No description available';  */
             $strnewst = str_replace('&nbsp;', '', $transferst->description);    
                  
              if ($strnewst != '') {
                  $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                  $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                  $new = '';
                  for ($i = 0; $i < count($arr); $i++) {
                      if ($i == 0) {
                          $new = str_replace($arr[$i], $array_values[$i], $strnewst);
                      } else {
                          $new = str_replace($arr[$i], $array_values[$i], $new);
                      }
                  }
                  $fileaccewsssrr = $new;
                  $files = [];
                  $datetime = date('Y-m-d H:i:s');
                  $alldata=explode(' ',$request->input('trans_to'));
                  $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();
                  
                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($fileaccewsssrr), 0, 1); 
                            $pdfFilename = time() . '_stock.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
                           $federalsfile2 = $pdfFilename;

                     $federalsfile5 = $pdfFilename; 

                  DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Stock Transfer',
                                'filename'=>$federalsfile5,
                            ]);
              } 
            }
        } 

        if($clientdetail->corporation=='LLC'){
            if($request->input('trans_sharetrans')=="Offer To Purchase Membership")
            {
                $transferoff = DB::table('forms')->where('name','Offer To Purchase Membership')->first();
                $str = str_replace('&nbsp;', '', $transferoff->description);          
                    if ($str != '') {
                        $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                        $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                        $new = '';
                        for ($i = 0; $i < count($arr); $i++) {
                            
                            if ($i == 0) {
                                $new = str_replace($arr[$i], $array_values[$i], $str);
                            } else {
                                $new = str_replace($arr[$i], $array_values[$i], $new);
                            }
                        }
                        $file = $new;
                        $files = [];
                        $datetime = date('Y-m-d H:i:s');
                        $alldata=explode(' ',$request->input('trans_to'));
                        $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();
                        
                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($file), 0, 1); 
                          
                            $pdfFilename = time() . '_offer.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

                            $federalsfile6 = $pdfFilename; 

                       DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Offer To Purchase Membership',
                                'filename'=>$federalsfile6,
                            ]);
                    }
                       //secound pdf
                       $transferac= DB::table('forms')->where('name','Acceptance Of Offer To Purchase Membership')->first();
                       /*  $strnew = $transferac->description;  */
                        $strnew = str_replace('&nbsp;', '', $transferac->description);  
                        if ($strnew != '') {
                            $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                            $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                            $new = '';
                            for ($i = 0; $i < count($arr); $i++) {
                                if ($i == 0) {
                                    $new = str_replace($arr[$i], $array_values[$i], $strnew);
                                } else {
                                    $new = str_replace($arr[$i], $array_values[$i], $new);
                                }
                            }
                            $fileaccews = $new;
                            
                            $files = [];
                            $datetime = date('Y-m-d H:i:s');
                            $alldata=explode(' ',$request->input('trans_to'));
                            $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();                            
                            
                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($fileaccews), 0, 1); 
                            $pdfFilename = time() . '_acceptance.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

                            $federalsfile1 = $pdfFilename; 
                            DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Acceptance Of Offer To Purchase Membership',
                                'filename'=>$federalsfile1,
                            ]);
                        }  
                        
                        //3th pdf
                       $transferst = DB::table('forms')->where('name','Stock Transfer Membership')->first();
                       $strnewst = str_replace('&nbsp;', '', $transferst->description); 
                       
                       if ($strnew != '') {
                           $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                           $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                           $new = '';
                           for ($i = 0; $i < count($arr); $i++) {
                               if ($i == 0) {
                                 $new = str_replace($arr, $array_values, $strnewst);
                                  /*  $new = str_replace($arr[$i], $array_values[$i], $strnewst); */
                               } else {
                                $new = str_replace($arr, $array_values, $new);
                                   /* $new = str_replace($arr[$i], $array_values[$i], $new); */
                               }
                           }
                           $fileaccewss = $new;
                          
                           $files = [];
                           $datetime = date('Y-m-d H:i:s');
                           $alldata=explode(' ',$request->input('trans_to'));
                           $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();

                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($fileaccewss), 0, 1); 
                            $pdfFilename = time() . '_stock.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
                           $federalsfile2 = $pdfFilename; 

                           DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Stock Transfer Membership',
                                'filename'=>$federalsfile2,
                            ]);
                       } 

            }elseif ($request->input('trans_sharetrans')=="Acceptance Of Offer To Purchase Membership") {
                    //secound pdf
                    $transferac= DB::table('forms')->where('name','Acceptance Of Offer To Purchase Membership')->first();
                    
                    /* $strnew = $transferac->description; */   
                    $strnew = str_replace('&nbsp;', '', $transferac->description);             
                    if ($strnew != '') {
                        $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                        $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                        $new = '';
                        
                        for ($i = 0; $i < count($arr); $i++) {
                            if ($i == 0) {
                                $new = str_replace($arr[$i], $array_values[$i], $strnew);
                            } else {
                                $new = str_replace($arr[$i], $array_values[$i], $new);
                            }
                        }
                        $fileaccewsss = $new;
                        $files = [];
                        $datetime = date('Y-m-d H:i:s');
                        $alldata=explode(' ',$request->input('trans_to'));
                        $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();
                       
                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($fileaccewsss), 0, 1); 
                           
                            $pdfFilename = time() . '_acceptance.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

                        $federalsfile3 = $pdfFilename; 
                      
                        DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Acceptance Of Offer To Purchase Membership',
                                'filename'=>$federalsfile3,
                            ]);
                    }  
              
                    //3th pdf
                    $transferst = DB::table('forms')->where('name','Stock Transfer Membership')->first();
                    /* $strnewst = $transferst->description; */  
                    $strnewst = str_replace('&nbsp;', '', $transferst->description);
                    if ($strnew != '') {
                        $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                        $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                        $new = '';
                        for ($i = 0; $i < count($arr); $i++) {
                            if ($i == 0) {
                                $new = str_replace($arr[$i], $array_values[$i], $strnewst);
                            } else {
                                $new = str_replace($arr[$i], $array_values[$i], $new);
                            }
                        }
                        $fileaccewsssr = $new;
                        $files = [];
                        $datetime = date('Y-m-d H:i:s');
                        $alldata=explode(' ',$request->input('trans_to'));
                        $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();

                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($fileaccewsssr), 0, 1); 
                            $pdfFilename = time() . '_stock.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
                          
                        $federalsfile4 = $pdfFilename; 

                        DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Stock Transfer Membership',
                                'filename'=>$federalsfile4,
                            ]);
                    } 
            }elseif ($request->input('trans_sharetrans')=="Stock Transfer Membership") {
              //3th pdf
              $transferst = DB::table('forms')->where('name','Stock Transfer Membership')->first();
             /* $strnewst = isset($transferst->description) ? $transferst->description : 'No description available';  */
             $strnewst = str_replace('&nbsp;', '', $transferst->description);    
                  
              if ($strnewst != '') {
                  $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                  $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                  $new = '';
                  for ($i = 0; $i < count($arr); $i++) {
                      if ($i == 0) {
                          $new = str_replace($arr[$i], $array_values[$i], $strnewst);
                      } else {
                          $new = str_replace($arr[$i], $array_values[$i], $new);
                      }
                  }
                  $fileaccewsssrr = $new;
                  $files = [];
                  $datetime = date('Y-m-d H:i:s');
                  $alldata=explode(' ',$request->input('trans_to'));
                  $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();
                  
                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($fileaccewsssrr), 0, 1); 
                            $pdfFilename = time() . '_stock.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);
                           $federalsfile2 = $pdfFilename;

                     $federalsfile5 = $pdfFilename; 

                  DB::table('agreementshare')
                            ->insert([
                                'sharetransid' =>$returnValue,
                                'agreementname' =>'Stock Transfer Membership',
                                'filename'=>$federalsfile5,
                            ]);
              } 
            }

        }
            
            $file='';
            $data = array('file' => $file, 'doctype' => 'content');
        } else {

    $domPdfPath = base_path('vendor/dompdf/dompdf');

    \PhpOffice\PhpWord\Settings::setPdfRendererPath($domPdfPath);
    \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');


    // --------------------------------------------------
    // 1. Get DOCX template from S3
    // --------------------------------------------------

    $templateS3Path = 'internal/clientdymanicdoc/' . $file1;

    if (!Storage::disk('s3')->exists($templateS3Path)) {
        throw new \Exception(
            'DOCX template not found on S3: ' . $templateS3Path
        );
    }

    $s3FileContent = Storage::disk('s3')->get($templateS3Path);


    // --------------------------------------------------
    // 2. Create temporary template file
    // --------------------------------------------------

    $tempTemplatePath = tempnam(sys_get_temp_dir(), 'tpl_') . '.docx';

    file_put_contents(
        $tempTemplatePath,
        $s3FileContent
    );


    // --------------------------------------------------
    // 3. Load DOCX template
    // --------------------------------------------------

    $document = new \PhpOffice\PhpWord\TemplateProcessor(
        $tempTemplatePath
    );


    // --------------------------------------------------
    // 4. Set values
    // --------------------------------------------------

    $document->setValue('companyname', $clientname);
    $document->setValue('totalprice', $total_price);
    $document->setValue('no', $trans_no);
    $document->setValue('sellername', $trans_from);
    $document->setValue('shares', $trans_shares);
    $document->setValue('pershares', $trans_shares_name);
    $document->setValue('sharesword', $trans_shares_words);
    $document->setValue('purchaseprice', $purchase_price);
    $document->setValue('buyername', $trans_to);
    $document->setValue('date', $formattedDate);
    $document->setValue('agentname', $agentname);

    $document->setValue(
        'formationaddress',
        $formationadd . ', ' .
        $business_city_1 . ', ' .
        $business_state_1 . ' ' .
        $bussiness_zip_1
    );

    $document->setValue(
        'headingformationaddress1',
        $formationadd
    );

    $document->setValue(
        'headingformationaddress2',
        $business_city_1 . ', ' .
        $business_state_1 . ' ' .
        $bussiness_zip_1
    );

    $document->setValue(
        'headingformationaddress3',
        $business_country_1
    );

    $document->setValue('state', $statename);
    $document->setValue('multipleshareholder', $totalshareholder);
    $document->setValue('currentdate', $currentdate);
    $document->setValue('whattogive', $whattogive);


    // --------------------------------------------------
    // 5. Safe filenames
    // --------------------------------------------------

    $clientid = (string) $clientid;
    $file_ext = (string) $file_ext;

    if (!preg_match('/^[A-Za-z0-9_-]+$/', $clientid)) {
        throw new \Exception('Invalid client ID.');
    }

    if (!preg_match('/^[A-Za-z0-9_-]*$/', $file_ext)) {
        throw new \Exception('Invalid file suffix.');
    }

    $filename = $clientid . $file_ext;

    $docxName = $filename . '.docx';
    $pdfName  = $filename . '.pdf';


    // --------------------------------------------------
    // 6. Temporary system paths
    // --------------------------------------------------

    $tempDir = sys_get_temp_dir();

    $docxPath = $tempDir . DIRECTORY_SEPARATOR . $docxName;
    $pdfPath  = $tempDir . DIRECTORY_SEPARATOR . $pdfName;


    // --------------------------------------------------
    // 7. Generate DOCX temporarily
    // --------------------------------------------------

    $document->saveAs($docxPath);

    if (!is_file($docxPath)) {
        throw new \Exception(
            'DOCX file was not created: ' . $docxPath
        );
    }


    // --------------------------------------------------
    // 8. Upload generated DOCX to S3
    // --------------------------------------------------

    s3_upload(
        file_get_contents($docxPath),
        'internal/clientdoc',
        's3',
        $docxName
    );


    // --------------------------------------------------
    // 9. Convert DOCX to PDF
    // --------------------------------------------------

    ConvertApi::setApiSecret(
        config('services.convertapi.secret')
    );

    $result = ConvertApi::convert('pdf', [
        'File' => $docxPath
    ]);


    // --------------------------------------------------
    // 10. Save PDF temporarily
    // --------------------------------------------------

    $result->getFile()->save($pdfPath);

    if (!is_file($pdfPath)) {
        throw new \Exception(
            'PDF file was not created: ' . $pdfPath
        );
    }


    // --------------------------------------------------
    // 11. Upload PDF to S3
    // --------------------------------------------------

    $file = $pdfName;

    s3_upload(
        file_get_contents($pdfPath),
        'internal/clientdoc',
        's3',
        $pdfName
    );


    // --------------------------------------------------
    // 12. Delete ONLY temporary local files
    // --------------------------------------------------

    if (is_file($tempTemplatePath)) {
        unlink($tempTemplatePath);
    }

    if (is_file($docxPath)) {
        unlink($docxPath);
    }

    if (is_file($pdfPath)) {
        unlink($pdfPath);
    }


    // --------------------------------------------------
    // 13. Final response data
    // --------------------------------------------------

    $data = [
        'file'    => $file,
        'doctype' => 'pdf'
    ];
}

    // You can also redirect or perform other actions here
    /* return redirect()->back()->with('success','Transtype Created Successfully '); */

    return redirect('/Ganesh-Admin/workstatus?action2=ShareTrf')
         ->with('success', 'Data Saved Successfully');

}

public function storeminutes(Request $request)
{
    $minutestype = str_replace(' ', '', $request->minutestype);
    $docminutes = str_replace(' ', '', $request->docminutes);
    $aggrement = DB::table('aggreement_master')->where('id', $request->docminutes)->first();
    $clientdetail = DB::table('users')->first();
    $shareholder = DB::table('admin_shareholder')->orderBy('id', 'asc')->get();
    $formation_date = date('F jS, Y', strtotime($clientdetail->due_date));
    $agentname = trim($clientdetail->agent_fname . ' ' . $clientdetail->agent_mname . ' ' . $clientdetail->agent_lname);
    $state = $clientdetail->state_of_formation;

    if (empty($clientdetail->company_name)) {
        $clientname = ucfirst($clientdetail->nametype) . '. ' . $clientdetail->first_name . ' ' . $clientdetail->last_name;
    } else {
        $clientname = $clientdetail->company_name;
    }

    $file1 = $aggrement->agreementdoc;
    $states = [
        "GA" => "GEORGIA",
        "CO" => "COLORADO",
        "AL" => "ALABAMA",
        "LA" => "LOS ANGELES",
        "TN" => "TENNESSEE",
        "WY" => "WYOMING"
    ];
    $statename = $states[$state] ?? $state; // Fallback to state code if no match

    $shareholderdata1 = '<table style="width: 100%; border: none;">
    <thead>
        <tr>
            <th style="border: none;text-align: left !important;">Name</th>
            <th style="border: none;">Contributions</th>
            <th style="border: none;">Fair Market Value</th>
            <th style="border: none;">% interest in LLC</th>
        </tr>
    </thead>
    <tbody>';

        $shareholderdata2 = '';
        foreach ($shareholder as $key) {
            if (!empty($key->agent_fname1)) {
                $shareholderdata2 .= '<tr>
                    <td style="text-align: left;">' . $key->agent_fname1 . ' ' . $key->agent_mname1 . ' ' . $key->agent_lname1 . '</td>
                    <td style="text-align: center;"></td>
                    <td style="text-align: center;"></td>
                    <td style="text-align: right;">' . $key->agent_per . '%</td>
                </tr>';
            }
        }
        $shareholderdata2 .= '</tbody></table>';

        $totalshareholder = $shareholderdata1 . $shareholderdata2;

        $str = str_replace('&nbsp;', '', $aggrement->description); 
        $currentdate = date('M d, Y');
        $array_values = [$clientname, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, ''];
        $arr = ["{(companyname)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}"];
        $file = str_replace($arr, $array_values, $str);

        require base_path('storage/app/public/libs/fdpf/fpdf.php');
        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', '', 12);
        $pdf->Ln(10);
        $pdf->MultiCell(0, 10, strip_tags($file), 0, 1); 
        $pdfFilename = time() . '_minutes.pdf';
        
        s3_upload($pdf->Output('S'),'internal/adminupload','s3',$pdfFilename);
        
            $datetime = date('Y-m-d H:i:s');

            $returnValue = DB::table('fsc_minutes')

                ->insert([

                    'minutestype' => $minutestype,

                    'docminutes' => $docminutes,

                    'document' => $pdfFilename,

                    'documenttype' => 'content',

                    'donedatetime' => date("Y-m-d H:i:s"),

                    'doneby' => 'FSC',

                ]);
       

    // You can also redirect or perform other actions here
    /* return redirect(route('workstatus'))->with('success','Minutes Created Successfully '); */
    return redirect('/Ganesh-Admin/workstatus?action2=Minutes')
         ->with('success', 'Minutes Created Successfully');
}

public function addfromtotrans(Request $request)
    {
        $mins = $request->input('mins');
        $firstName = $request->input('first_name');
        $lastName = $request->input('last_name');
        $middleName = $request->input('middle_name');
        $address = $request->input('address');
        $fromcity = $request->input('fromcity');
        $stateId = $request->input('stateId');
        $fromzip = $request->input('fromzip');
        
        DB::table('trans_pfromto')->insert([
        'mins' => $mins,
        'first_name' => $firstName,
        'last_name' => $lastName,
        'middle_name' => $middleName, 
        'address' => $address,
        'fromcity' => $fromcity,
        'stateId' => $stateId,
        'fromzip' => $fromzip,]);

        // Respond with a JSON indicating success
        return Response::json(['status' => 'success']);
    }
    public function deleteaddfromtotrans(Request $request)
    {
        $updateId = $request->input('updateId');

        // Delete the record from the database
        $deleted = DB::table('trans_pfromto')->where('id', $updateId)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    public function updatefromto(Request $request)
    {
        $updatemins = $request->input('updatemins');
        $update_fromnameid = $request->input('update_fromnameid');
        $updatefirst_name = $request->input('updatefirst_name');
        $updatelast_name = $request->input('updatelast_name');
        $updatemiddle_name = $request->input('updatemiddle_name');
        $updatefromtoaddress = $request->input('updatefromtoaddress');
        $updatefromcity = $request->input('updatefromcity');
        $updatestateId = $request->input('updatestateId');
        $updatefromzip = $request->input('updatefromzip');
        
        // Update the record in the database
        $affected = DB::table('trans_pfromto')
                    ->where('id', $update_fromnameid)
                    ->update(['first_name' => $updatefirst_name,
                    'last_name' => $updatelast_name,
                    'middle_name' => $updatemiddle_name,
                    'address' => $updatefromtoaddress,
                    'mins' => $updatemins,
                    'fromcity' => $updatefromcity,
                    'stateId' => $updatestateId,
                    'fromzip' => $updatefromzip,
                ]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    } 

    public function updatetranstype(Request $request, $id)
    {
    
        $id = $request->trans_id;
        $trans_no = $request->trans_no;
        $trans_date = $request->trans_date;
        $trans_from = $request->trans_from;
        $trans_shares_name = $request->trans_shares_name;
        $trans_shares = $request->trans_shares;
        $trans_to = $request->trans_to;
        $purchase_price = $request->purchase_price;
        $total_price = $request->total_price;
        $position = $request->position;
    
        $returnValue = DB::table('fsc_sharetrf')->where('id', '=', $id)
            ->update([
                'admintrans_no' => $trans_no,
                'admintrans_date' => $trans_date,
                'admintrans_from' => $trans_from,
                'admintrans_shares_name' => $trans_shares_name,
                'adminpurchase_price' => $purchase_price,
                'admintrans_to' => $trans_to,
                'admintrans_shares' => $trans_shares,
                'admintotal_price' => $total_price,
                'admin_position' => $position
            ]);
    
            return redirect('/Ganesh-Admin/workstatus?action2=ShareTrf')
         ->with('success', 'Data Updated Successfully');

        /* return redirect()->back()->with('success', 'Transtype Updated Successfully'); */
    } 

    public function gettranstype(Request $request)
{
    $admintranstypeRow = DB::table('fsc_sharetrf')->where('id',$request->transtypeid)->first();
    return response()->json($admintranstypeRow);
}
public function getagreementsviews(Request $request)
{
    $agreviews = DB::table('agreementshare')
        ->where('sharetransid', $request->shareid)
        ->get();

    $ia = 1;
    $alldata = '';

    if ($agreviews->count() > 0) {

        foreach ($agreviews as $key => $value) {

            // Complete S3 file path
            $filePath = 'adminupload/' . $value->filename;

            // Generate signed URL for COMPLETE file path
            $fileUrl = s3_private_url($filePath);

            $alldata .= "
                <tr>
                    <td>{$ia}</td>

                    <td>
                        {$value->agreementname}
                    </td>

                    <td style='text-align: center;'>
                        <a href='{$fileUrl}' target='_blank'>
                            <i class='fa fa-eye' aria-hidden='true'></i>
                        </a>
                    </td>
                </tr>
            ";

            $ia++;
        }

        return response()->json([
            'alldetails' => $alldata
        ]);

    } else {

        $alldata = "
            <tr>
                <td colspan='3'>No Data Found</td>
            </tr>
        ";

        return response()->json([
            'alldetails' => $alldata
        ]);
    }
}
public function getagreementsviewsnewadd(Request $request)
    {
        $alldata=$request->all();

        $clientdetail = DB::table('users')->first();

        $allsharedetails=DB::table('fsc_sharetrf')->where('id', $alldata['newagreeshare'])->first();
       
        $newagreeshare=$alldata['newagreeshare'];
        $addnewagreement=$alldata['addnewagreement'];
        $agentname = $clientdetail->agent_fname . ' ' . $clientdetail->agent_mname . ' ' . $clientdetail->agent_lname;
        
        $state = $clientdetail->state_of_formation;


        function numberToWords($number) {
            // Array of words for numbers
            $words = [
                '', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine',
                'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'
            ];
        
            // Array of tens
            $tens = [
                '', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'
            ];
        
            // Special case for zero
            if ($number == 0) {
                return 'zero';
            }
        
            $wordsString = '';
        
            // Handling hundreds place
            if ($number >= 100) {
                $wordsString .= $words[(int)($number / 100)] . ' hundred ';
                $number %= 100;
            }
        
            // Handling tens and units place
            if ($number >= 20) {
                $wordsString .= $tens[(int)($number / 10)];
                $number %= 10;
                if ($number > 0) {
                    $wordsString .= '-' . $words[$number];
                }
            } elseif ($number > 0) {
                $wordsString .= $words[$number];
            }
        
            return $wordsString;
        }

        $trans_shares_words = isset($allsharedetails) && isset($allsharedetails->admintrans_shares)
    ? numberToWords((int)$allsharedetails->admintrans_shares)
    : null;


        
        $statename = "";
        
        if ($state == "GA") {
        
            $statename = "GEORGIA";
        }
        
        if ($state == "CO") {
        
            $statename = "COLORADO";
        }
        
        if ($state == "AL") {
        
            $statename = "ALABAMA";
        }
        
        if ($state == "LA") {
        
            $statename = "LOS ANGELES";
        }
        
        if ($state == "TN") {
        
            $statename = "TENNESSEE";
        }
        
        if ($state == "WY") {
        
            $statename = "WYOMING";
        }
        if ($clientdetail->company_name == '') {

            $clientname = ucfirst($clientdetail->nametype) . '. ' . $clientdetail->first_name . ' ' . $clientdetail->last_name;
        } else {

            $clientname = $clientdetail->company_name;
        }

        $date = DateTime::createFromFormat('m/d/Y', $allsharedetails->admintrans_date);
        $formattedDate = $date->format('F d, Y');

        $trans_from = $allsharedetails->admintrans_from;
        $trans_to = $allsharedetails->admintrans_to;
        $opendate = $allsharedetails->admintrans_date;
        $total_price = $allsharedetails->admintotal_price;
        $position = $allsharedetails->admin_position;
        $trans_shares = $allsharedetails->admintrans_shares;
        $purchase_price = $allsharedetails->adminpurchase_price;
        $trans_shares_name = $allsharedetails->admintrans_shares_name;
        $trans_shares_in_words = $trans_shares_words;
        $trans_no=$allsharedetails->admintrans_no;
        

        $formation_date = date('F jS, Y', strtotime($clientdetail->date_of_formation));
        $totalshareholder='';
        $currentdate = date('M d, Y');
        $whattogive = '';
        
    
        $transferoff = DB::table('forms')->where('name',$alldata['addnewagreement'])->first();
        
                $str = str_replace('&nbsp;', '', $transferoff->description);  
                
                if ($str != '') 
                {
                    $array_values = array($clientname, $total_price, $trans_no, $trans_shares_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $formattedDate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);
                    $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");
                    $new = '';
                    for ($i = 0; $i < count($arr); $i++) {
                        if ($i == 0) {
                            $new = str_replace($arr[$i], $array_values[$i], $str);
                        } else {
                            $new = str_replace($arr[$i], $array_values[$i], $new);
                        }
                    }
                    $file = $new;
                    
                    $files = [];
                    $datetime = date('Y-m-d H:i:s');
                    $alldata=explode(' ',$allsharedetails->admintrans_to);
      
                    $alldetails=DB::table('trans_pfromto')->where('first_name',$alldata['1'])->where('last_name',$alldata['3'])->first();
                    $logo = s3_public_url('admincss/img/logo.png'); // Example logo URL
                    $pdfContent = "
                        
                        <div style='text-align: center; max-width: 500px; margin: 0 auto;margin-top:50px;'>
                            <div class='pdfinfo'>
                            
                                <p style='text-align: left;font-size: 22px;'>".$allsharedetails->admintrans_to." </p>
                                <hr style='border:none;border-top: 1px dashed #000;'>
                                <p style='text-align: right;font-size: 22px;'>".$alldetails->address.",".$alldetails->fromcity.",".$alldetails->stateId.",".$alldetails->fromzip."</p>
                                
                                <p style='text-align: left;font-size: 22px;'>$file</p>
                            </div>
                        </div>";
                            require base_path('storage/app/public/libs/fdpf/fpdf.php');
                            $pdf = new \FPDF();
                            $pdf->AddPage();
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->Ln(10);
                            $pdf->MultiCell(0, 10, strip_tags($file), 0, 1); 
                            $pdfFilename = time() . '_.pdf';
                            s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

                            
                    $federalsfile = $pdfFilename;

                    DB::table('agreementshare')
                        ->insert([
                            'sharetransid' =>$newagreeshare,
                            'agreementname' =>$addnewagreement,
                            'filename'=>$federalsfile,
                        ]);
                }
    return redirect('Ganesh-Admin/workstatus?action2=ShareTrf')->with('success', 'PDf Generate Successfully');     
    }
    public function getShareholderData(Request $request)
    {
        // Retrieve the ID from the request
        $id = $request->id;
 
        // $shareholder = DB::table('admin_shareholder')->where('id',$id)->first();
        $shareholder = DB::table('fsc_sharetrf')->where('id',$id)->first();
      

        // Check if shareholder exists
        if ($shareholder) {
            // Return data as JSON response
            return response()->json($shareholder);
        } else {
            // Shareholder not found
            return response()->json(['error' => 'Shareholder not found.'], 404);
        }
    }

    public function gettransferdata(Request $request)

    {

        $transfer = DB::table('aggreement_master')->where('name', $request->transfer_id)->first();

        $clientdetail = DB::table('users')->first();

        $shareholder = DB::table('admin_shareholder')->orderBy('id', 'asc')->get();

        $formation_date = date('F jS, Y', strtotime($clientdetail->due_date));

        $agentname = $clientdetail->agent_fname . ' ' . $clientdetail->agent_mname . ' ' . $clientdetail->agent_lname;

        $state = $clientdetail->state_of_formation;

        $formationadd = $clientdetail->address;

        if ($clientdetail->company_name == '') {

            $clientname = ucfirst($clientdetail->nametype) . '. ' . $clientdetail->first_name . ' ' . $clientdetail->last_name;
        } else {

            $clientname = $clientdetail->company_name;
        }

        $business_city_1 = $clientdetail->company_city;

        $business_state_1 = $clientdetail->company_state;

        $bussiness_zip_1 = $clientdetail->company_zip;

        $business_country_1 = $clientdetail->physical_county;

        $trans_from = $request->trans_from;
        $trans_to = $request->trans_to;
        $opendate = $request->opendate;
        $total_price = $request->total_price;
        $trans_shares = $request->trans_shares;
        $purchase_price = $request->purchase_price;
        $trans_shares_name = $request->trans_shares_name;
        $trans_shares_in_words = $request->trans_shares_in_words;
        

        if($request->trans_no != ''){
        $trans_no = $request->trans_no;
        } else {
        $trans_no = '';
        }

        /* $file1 = $transfer->agreementdoc; */
        // Check if $transfer and $transfer->agreementdoc are set
        $file1 = isset($transfer->agreementdoc) ? $transfer->agreementdoc : null;

        $file_ext = $file1 ? basename($file1, ".docx") : '';

        // Optional: Check if a state name should be set based on some condition
        $statename = ''; // Initialize the variable


        $file_ext = basename($file1, ".docx");

        $statename = "";

        if ($state == "GA") {

            $statename = "GEORGIA";
        }

        if ($state == "CO") {

            $statename = "COLORADO";
        }

        if ($state == "AL") {

            $statename = "ALABAMA";
        }

        if ($state == "LA") {

            $statename = "LOS ANGELES";
        }

        if ($state == "TN") {

            $statename = "TENNESSEE";
        }

        if ($state == "WY") {

            $statename = "WYOMING";
        }





        //echo "<pre>";print_r($shareholder);die;

        $shareholderdata1 = '<table style="width: 100%; border: none;">

    <thead>

    <tr>

    <th style="border: none;text-align: left !important;">Name</th>

    <th style="border: none;">Contributions</th>

    <th style="border: none;">Fair Market Value</th>

    <th style="border: none;">% interest in LLC</th>

    </tr>

    </thead>

    <tbody>';

        $shareholderdata2 = '';

        foreach ($shareholder as $key) {

            if ($key->agent_fname1 != '') {

                $shareholderdata2 .= '<tr>

            <td style="text-align: left;"><p>' . $key->agent_fname1 . ' ' . $key->agent_mname1 . ' ' . $key->agent_lname1 . '</p></td>

           <td style="text-align: center;"><p></p></td>

            <td style="text-align: center;"><p></p></td>

            <td style="text-align: right;"><p>' . $key->agent_per . '</p></td>

            </tr>';
            }
        }

        $shareholderdata2 .= '</tbody>

    </table>';



        $totalshareholder = $shareholderdata1 . $shareholderdata2;

        $currentdate = date('M d, Y');

        $whattogive = '';

       /*  $str = $transfer->description; */
     $str = isset($transfer->description) ? $transfer->description : 'No description available';

        if ($str != '') {


            $array_values = array($clientname, $total_price, $trans_no, $trans_shares_in_words, $trans_from, $trans_shares, $trans_shares_name, $purchase_price, $trans_to, $opendate, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);

            $arr = array("{(companyname)}", "{(totalprice)}", "{(no)}", "{(sharesword)}", "{(sellername)}", "{(shares)}", "{(pershares)}", "{(purchaseprice)}", "{(buyername)}", "{(date)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");

            $new = '';



            for ($i = 0; $i < count($arr); $i++) {

                if ($i == 0) {

                    $new = str_replace($arr[$i], $array_values[$i], $str);
                } else {

                    $new = str_replace($arr[$i], $array_values[$i], $new);
                }
            }



            $file = $new;

          

            $data = array('file' => $file, 'doctype' => 'content');
        } else {

    $domPdfPath = base_path('vendor/dompdf/dompdf');

    \PhpOffice\PhpWord\Settings::setPdfRendererPath($domPdfPath);

    \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');


    // Get DOCX template from S3
    $templateS3Path = 'internal/clientdymanicdoc/' . $file1;

    if (!Storage::disk('s3')->exists($templateS3Path)) {
        throw new \Exception(
            'DOCX template not found on S3: ' . $templateS3Path
        );
    }

    $s3FileContent = Storage::disk('s3')->get($templateS3Path);


    // Temporary DOCX template
    $tempTemplatePath = sys_get_temp_dir()
        . DIRECTORY_SEPARATOR
        . uniqid('tpl_', true)
        . '.docx';

    file_put_contents($tempTemplatePath, $s3FileContent);


    $document = new \PhpOffice\PhpWord\TemplateProcessor(
        $tempTemplatePath
    );


    // Set values
    $document->setValue('companyname', $clientname);
    $document->setValue('totalprice', $total_price);
    $document->setValue('sharesword', $trans_shares_in_words);
    $document->setValue('sellername', $trans_from);
    $document->setValue('no', $trans_no);
    $document->setValue('shares', $trans_shares);
    $document->setValue('pershares', $trans_shares_name);
    $document->setValue('purchaseprice', $purchase_price);
    $document->setValue('buyername', $trans_to);
    $document->setValue('date', $opendate);
    $document->setValue('agentname', $agentname);

    $document->setValue(
        'formationaddress',
        $formationadd . ', ' .
        $business_city_1 . ', ' .
        $business_state_1 . ' ' .
        $bussiness_zip_1
    );

    $document->setValue('headingformationaddress1', $formationadd);

    $document->setValue(
        'headingformationaddress2',
        $business_city_1 . ', ' .
        $business_state_1 . ' ' .
        $bussiness_zip_1
    );

    $document->setValue(
        'headingformationaddress3',
        $business_country_1
    );

    $document->setValue('state', $statename);
    $document->setValue('multipleshareholder', $totalshareholder);
    $document->setValue('currentdate', $currentdate);
    $document->setValue('whattogive', $whattogive);


    // File names
    $filename = $clientid . $file_ext;

    $docxName = $filename . '.docx';
    $pdfName  = $filename . '.pdf';


    // Temporary paths
    $tempDir = sys_get_temp_dir();

    $docxPath = $tempDir . DIRECTORY_SEPARATOR . $docxName;
    $pdfPath  = $tempDir . DIRECTORY_SEPARATOR . $pdfName;


    // Save DOCX temporarily
    $document->saveAs($docxPath);

    if (!file_exists($docxPath)) {
        throw new \Exception(
            'DOCX file was not created: ' . $docxPath
        );
    }


    // Upload DOCX to S3
    s3_upload(
        file_get_contents($docxPath),
        'internal/clientdoc',
        's3',
        $docxName
    );


    // Convert DOCX to PDF
    ConvertApi::setApiSecret(
        config('services.convertapi.secret')
    );

    $result = ConvertApi::convert('pdf', [
        'File' => $docxPath
    ]);


    // Save PDF temporarily
    $result->getFile()->save($pdfPath);

    if (!file_exists($pdfPath)) {
        throw new \Exception(
            'PDF file was not created: ' . $pdfPath
        );
    }


    // Upload PDF to S3
    s3_upload(
        file_get_contents($pdfPath),
        'internal/clientdoc',
        's3',
        $pdfName
    );


    $file = $pdfName;


    // Delete temporary files
    if (is_file($tempTemplatePath)) {
        unlink($tempTemplatePath);
    }

    if (is_file($docxPath)) {
        unlink($docxPath);
    }

    if (is_file($pdfPath)) {
        unlink($pdfPath);
    }


    $data = [
        'file' => $file,
        'doctype' => 'pdf'
    ];
}

        return response()->json($data);
    }
    public function getaggrementminutess(Request $request)
    {

        $data = DB::table('aggreement_master')->whereIn('usertype', ['Client', 'All'])->where('aggtypes', $request->minutestype)->get();

        return response()->json($data);
    }

    public function getaggrementminutes(Request $request)
    {

        $data = DB::table('aggreement_master')->whereIn('usertype', ['Client', 'All'])->where('aggtypes', $request->minutestype)->get();

        return response()->json($data);
    }

    public function getaggrementmindata(Request $request)

    {

        $aggrement = DB::table('aggreement_master')->where('id', $request->aggrement_id)->first();



        $clientdetail = DB::table('users')->first();

        $shareholder = DB::table('admin_shareholder')->orderBy('id', 'asc')->get();

        $formation_date = date('F jS, Y', strtotime($clientdetail->date_of_formation));

        $agentname = $clientdetail->agent_fname . ' ' . $clientdetail->agent_mname . ' ' . $clientdetail->agent_lname;

        $state = $clientdetail->state_of_formation;

        $formationadd = $clientdetail->address;

        if ($clientdetail->company_name == '') {

            $clientname = ucfirst($clientdetail->nametype) . '. ' . $clientdetail->first_name . ' ' . $clientdetail->last_name;
        } else {

            $clientname = $clientdetail->company_name;
        }

        $business_city_1 = $clientdetail->company_city;

        $business_state_1 = $clientdetail->company_state;

        $bussiness_zip_1 = $clientdetail->company_zip;

        $business_country_1 = $clientdetail->physical_county;







        $file1 = $aggrement->agreementdoc;

        $file_ext = basename($file1, ".docx");

        $statename = "";

        if ($state == "GA") {

            $statename = "GEORGIA";
        }

        if ($state == "CO") {

            $statename = "COLORADO";
        }

        if ($state == "AL") {

            $statename = "ALABAMA";
        }

        if ($state == "LA") {

            $statename = "LOS ANGELES";
        }

        if ($state == "TN") {

            $statename = "TENNESSEE";
        }

        if ($state == "WY") {

            $statename = "WYOMING";
        }





        //echo "<pre>";print_r($shareholder);die;

        $shareholderdata1 = '<table style="width: 100%; border: none;">

    <thead>

    <tr>

    <th style="border: none;text-align: left !important;">Name</th>

    <th style="border: none;">Contributions</th>

    <th style="border: none;">Fair Market Value</th>

    <th style="border: none;text-align: right;">% interest in LLC</th>

    </tr>

    </thead>

    <tbody>';

        $shareholderdata2 = '';

        foreach ($shareholder as $key) {

            if ($key->agent_fname1 != '') {

                $shareholderdata2 .= '<tr>

            <td style="text-align: left;"><p>' . $key->agent_fname1 . ' ' . $key->agent_mname1 . ' ' . $key->agent_lname1 . '</p></td>

            <td style="text-align: center;"><p></p></td>

            <td style="text-align: center;"><p></p></td>

            <td style="text-align: right;"><p>' . $key->agent_per . '</p></td>

            </tr>';
            }
        }

        $shareholderdata2 .= '</tbody>

    </table>';



        $totalshareholder = $shareholderdata1 . $shareholderdata2;

        $currentdate = date('M d, Y');

        $whattogive = '';

        $str = $aggrement->description;



        if ($str != '') {

            $array_values = array($clientname, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);

            $arr = array("{(companyname)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");

            $new = '';



            for ($i = 0; $i < count($arr); $i++) {

                if ($i == 0) {

                    $new = str_replace($arr[$i], $array_values[$i], $str);
                } else {

                    $new = str_replace($arr[$i], $array_values[$i], $new);
                }
            }



            $file = $new;

            

            $data = array('file' => $file, 'doctype' => 'content');
        } else {

            $domPdfPath = base_path('vendor/dompdf/dompdf');

            \PhpOffice\PhpWord\Settings::setPdfRendererPath($domPdfPath);

            \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');


            /*
            |--------------------------------------------------------------------------
            | Get DOCX template from S3
            |--------------------------------------------------------------------------
            */

            $templateS3Path = 'internal/clientdymanicdoc/' . $file1;

            if (!Storage::disk('s3')->exists($templateS3Path)) {
                throw new \Exception(
                    'DOCX template not found on S3: ' . $templateS3Path
                );
            }

            $s3FileContent = Storage::disk('s3')->get($templateS3Path);


            /*
            |--------------------------------------------------------------------------
            | Temporary DOCX template
            |--------------------------------------------------------------------------
            */

            $tempTemplatePath = sys_get_temp_dir()
                . DIRECTORY_SEPARATOR
                . uniqid('tpl_', true)
                . '.docx';

            file_put_contents($tempTemplatePath, $s3FileContent);


            $document = new \PhpOffice\PhpWord\TemplateProcessor(
                $tempTemplatePath
            );


            /*
            |--------------------------------------------------------------------------
            | Set values
            |--------------------------------------------------------------------------
            */

            $document->setValue('companyname', $clientname);

            $document->setValue('formationdate', $formation_date);

            $document->setValue('agentname', $agentname);

            $document->setValue(
                'formationaddress',
                $formationadd . ', ' .
                $business_city_1 . ', ' .
                $business_state_1 . ' ' .
                $bussiness_zip_1
            );

            $document->setValue(
                'headingformationaddress1',
                $formationadd
            );

            $document->setValue(
                'headingformationaddress2',
                $business_city_1 . ', ' .
                $business_state_1 . ' ' .
                $bussiness_zip_1
            );

            $document->setValue(
                'headingformationaddress3',
                $business_country_1
            );

            $document->setValue('state', $statename);

            $document->setValue(
                'multipleshareholder',
                $totalshareholder
            );

            $document->setValue(
                'currentdate',
                $currentdate
            );

            $document->setValue(
                'whattogive',
                $whattogive
            );


            /*
            |--------------------------------------------------------------------------
            | File names
            |--------------------------------------------------------------------------
            */

            $filename = $clientid . $file_ext;

            $docxName = $filename . '.docx';

            $pdfName = $filename . '.pdf';


            /*
            |--------------------------------------------------------------------------
            | Temporary local paths
            |--------------------------------------------------------------------------
            */

            $tempDir = sys_get_temp_dir();

            $docxPath = $tempDir . DIRECTORY_SEPARATOR . $docxName;

            $pdfPath = $tempDir . DIRECTORY_SEPARATOR . $pdfName;


            /*
            |--------------------------------------------------------------------------
            | Save DOCX temporarily
            |--------------------------------------------------------------------------
            */

            $document->saveAs($docxPath);


            if (!file_exists($docxPath)) {
                throw new \Exception(
                    'DOCX file was not created: ' . $docxPath
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Upload generated DOCX to S3
            |--------------------------------------------------------------------------
            */

            s3_upload(
                file_get_contents($docxPath),
                'internal/clientdoc',
                's3',
                $docxName
            );


            /*
            |--------------------------------------------------------------------------
            | Convert DOCX to PDF
            |--------------------------------------------------------------------------
            */

            ConvertApi::setApiSecret(
                config('services.convertapi.secret')
            );

            $result = ConvertApi::convert('pdf', [
                'File' => $docxPath
            ]);


            /*
            |--------------------------------------------------------------------------
            | Save PDF temporarily
            |--------------------------------------------------------------------------
            */

            $result->getFile()->save($pdfPath);


            if (!file_exists($pdfPath)) {
                throw new \Exception(
                    'PDF file was not created: ' . $pdfPath
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Upload PDF to S3
            |--------------------------------------------------------------------------
            */

            s3_upload(
                file_get_contents($pdfPath),
                'internal/clientdoc',
                's3',
                $pdfName
            );


            /*
            |--------------------------------------------------------------------------
            | Final PDF filename
            |--------------------------------------------------------------------------
            */

            $file = $pdfName;


            /*
            |--------------------------------------------------------------------------
            | Delete temporary local files
            |--------------------------------------------------------------------------
            */

            if (is_file($tempTemplatePath)) {
                unlink($tempTemplatePath);
            }

            if (is_file($docxPath)) {
                unlink($docxPath);
            }

            if (is_file($pdfPath)) {
                unlink($pdfPath);
            }


            /*
            |--------------------------------------------------------------------------
            | Response
            |--------------------------------------------------------------------------
            */

            $data = [
                'file' => $file,
                'doctype' => 'pdf'
            ];
        }

        return response()->json($data);
    }
    public function getaggrementdocdata(Request $request)
    {
     
        $aggrement = DB::table('aggreement_master')->where('id', $request->aggrementid)->first();

        $clientdetail = DB::table('users')->first();

        $wholedate = $clientdetail->date_of_formation;

        $timestamp = strtotime($wholedate);

        $date = date('d', $timestamp);
        $month = date('F', $timestamp); 
        $year = date('Y', $timestamp);
        
        $address = $clientdetail->address;


        if(isset($clientdetail->company_city)) {
            $city = $clientdetail->company_city;
        } else {
            $city = '';
        }

        if(isset($clientdetail->company_state)) {
            $state = $clientdetail->company_state;
        } else {
            $state = '';
        }

        if(isset($clientdetail->company_zip)) {
            $zip = $clientdetail->company_zip;
        } else {
            $zip = '';
        }


        if(isset($clientdetail->physical_city)) {
            $countryId = $clientdetail->physical_city;
        } else {
            $countryId = '';
        }


        if(isset($clientdetail->agent_fname)) {
            $agent_fname = $clientdetail->agent_fname;
        } else {
            $agent_fname = '';
        }

        if(isset($clientdetail->agent_mname)) {
            $agent_mname = $clientdetail->agent_mname;
        } else {
            $agent_mname = '';
        }

        if(isset($clientdetail->agent_lname)) {
            $agent_lname = $clientdetail->agent_lname;
        } else {
            $agent_lname = '';
        }


        $businessoffice = $city . ' ' . $state;

        $meetingaddress = $address . ' ' . $city . ' , ' . $state . ' ' . $zip;

        $statendcity = $city . ' , ' . $state . ' ' . $zip;

        $country = $countryId;

        $secretary = $request->secretary;

        $sumFormationValues = $request->sumFormationValues;

        $allNames = $request->allNames;
        if($allNames != '')
        {
        $allNames = $request->allNames;
        }else {
        $allNames = "Names";
        }

        $allPers = $request->allPers;
        if($allPers != '')
        {
        $allPers = $request->allPers;
        }else {
        $allPers = "% interest in LLC";
        }

        $amount = $request->docamount;

        $meetingdate = $request->meetingdate;

        $dateObject = \DateTime::createFromFormat('m/d/Y', $meetingdate);

        if ($dateObject !== false) {
            // Format the date to display the month as full text and the day with an ordinal suffix
            $meetingdates = $dateObject->format('F jS');
        } else {
            // Handle the case where the provided date is invalid
            $meetingdates = 'JANUARY 5TH';
        }

        $meetingtime = $request->meetingtime;

        if($meetingtime != '')
        {
        $meetingtime = $request->meetingtime;
        }else {
        $meetingtime = "12:00 PM";
        }

        
        
        if($aggrement->name == "Newspaper Letter")
        {
        $type = $clientdetail->address;
        
        $name = $agent_fname . ' ' . $agent_mname . ' ' . $agent_lname;
        }else{
        $type = $aggrement->aggtypes;

        $name = $aggrement->name;
        }

        

        $shareholder = DB::table('admin_shareholder')
                            ->whereNotNull('agent_per')
                            ->get();

        $formation_date = date('F jS, Y', strtotime($clientdetail->date_of_formation));

        $agentname = $clientdetail->agent_fname . ' ' . $clientdetail->agent_mname . ' ' . $clientdetail->agent_lname;

        $state = $clientdetail->state_of_formation;

        $formationadd = $clientdetail->address;

        if ($clientdetail->company_name == '') {

            $clientname = ucfirst($clientdetail->nametype) . '. ' . $clientdetail->first_name . ' ' . $clientdetail->last_name;
        } else {

            $clientname = $clientdetail->company_name;
        }

        $business_city_1 = $clientdetail->company_city;

        $business_state_1 = $clientdetail->company_state;

        $bussiness_zip_1 = $clientdetail->company_zip;

        $business_country_1 = $clientdetail->physical_county;

        $file1 = $aggrement->agreementdoc;

        $file_ext = basename($file1, ".docx");

        $statename = "";

        if ($state == "GA") {

            $statename = "GEORGIA";
        }

        if ($state == "CO") {

            $statename = "COLORADO";
        }

        if ($state == "AL") {

            $statename = "ALABAMA";
        }

        if ($state == "LA") {

            $statename = "LOS ANGELES";
        }

        if ($state == "TN") {

            $statename = "TENNESSEE";
        }

        if ($state == "WY") {

            $statename = "WYOMING";
        }


        $printname1 = '<table style="width: 100%; border: none;">



    <tbody>';

$printname2 = '';

        foreach ($shareholder as $key) {

            if ($key->agent_fname1 != '') {

                $printname2 .= '<tr>
                    <td style="border: none; text-align: left !important;">
                        <p style="margin-bottom:0;" ><strong>' . $key->agent_fname1 . ' ' . $key->agent_mname1 . ' ' . $key->agent_lname1 . '</strong></p>
                    </td>
                    <td></td>
                    <td> <p style="margin-bottom:0;">______________</p></td>          
                </tr>
                <tr>
                    <td>Print Name</td>
                    <td></td>
                    <td>Signature</td>
                </tr>
                  <tr>
                    <td style="padding: 10px;"><br /></td>
                    <td><br /></td>
                    <td><br /></td>     
                </tr>
                ';
                }
        }

        $printname2 .= '</tbody>

    </table>';

    

        //echo "<pre>";print_r($shareholder);die;

        $shareholderdata1 = '<table style="width: 100%; border: none;">

    <thead>

    <tr>

    <th style="border: none;text-align: left !important;">Name</th>

    <th style="border: none;">Contributions</th>

    <th style="border: none;">Fair Market Value</th>

    <th style="border: none;text-align: right;">% interest in LLC</th>

    </tr>

    </thead>

    <tbody>';

        $shareholderdata2 = '';

        foreach ($shareholder as $key) {

            if ($key->agent_fname1 != '') {

                $shareholderdata2 .= '<tr>

            <td style=" text-align: left ;"><p>' . $key->agent_fname1 . ' ' . $key->agent_mname1 . ' ' . $key->agent_lname1 . '</p></td>

            <td style="text-align: center;"><p></p></td>

            <td style="text-align: center;"><p></p></td>

            <td style=" text-align: right;"><p>' . $key->agent_per . '</p></td>

            </tr>';
            }
        }

        $shareholderdata2 .= '</tbody>

    </table>';



        $totalshareholder = $shareholderdata1 . $shareholderdata2;

        $currentdate = date('M d, Y');

        $whattogive = '';

        $str = $aggrement->description;


        if ($str != '') {

            $array_values = array($meetingdates, $printname2, $sumFormationValues, $statename, $shareholderdata1, $shareholderdata2, $meetingaddress, $meetingtime, $agent_fname, $agent_lname, $agent_mname, $secretary, $statendcity, $country, $date, $month, $year, $clientname, $amount, $name,  $type,  $businessoffice, $meetingaddress, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);

            $arr = array("{(meetingdate)}", "{(printname)}", "{(totalprice)}" ,"GEORGIA", "{(row1)}", "{(row2)}", "{(address)}", "{(meetingtime)}", "{(agent_fname)}", "{(agent_lname)}", "{(agent_mname)}", "{(secretary)}", "{(stateandcity)}", "{(country)}", "{(date)}", "{(month)}", "{(year)}", "{(companyname)}"," 40", "{(customername)}", "{(customeraddress)}", "{(businessoffice)}", "{(meetingaddress)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");

            $new = '';



            for ($i = 0; $i < count($arr); $i++) {

                if ($i == 0) {

                    $new = str_replace($arr[$i], $array_values[$i], $str);
                } else {

                    $new = str_replace($arr[$i], $array_values[$i], $new);
                }
            }



            $file = $new;

          

            $data = array('file' => $file, 'doctype' => 'content');
        } else {

            $domPdfPath = base_path('vendor/dompdf/dompdf');

            \PhpOffice\PhpWord\Settings::setPdfRendererPath($domPdfPath);

            \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');


            // Get DOCX template from S3
            $templateS3Path = 'internal/clientdymanicdoc/' . $file1;

            if (!Storage::disk('s3')->exists($templateS3Path)) {
                throw new \Exception(
                    'DOCX template not found on S3: ' . $templateS3Path
                );
            }

            $s3FileContent = Storage::disk('s3')->get($templateS3Path);


            // Temporary DOCX template
            $tempTemplatePath = sys_get_temp_dir()
                . DIRECTORY_SEPARATOR
                . uniqid('tpl_', true)
                . '.docx';

            file_put_contents($tempTemplatePath, $s3FileContent);


            $document = new \PhpOffice\PhpWord\TemplateProcessor(
                $tempTemplatePath
            );


            $document->setValue('companyname', $clientname);

            $document->setValue('customername', $name);

            $document->setValue('printname2', $printname2);

            $document->setValue('totalprice', $sumFormationValues);

            $document->setValue('GEORGIA', $statename);

            $document->setValue('{(row1)}', $shareholderdata1);

            $document->setValue('{(row2)}', $shareholderdata2);

            $document->setValue('stateandcity', $statendcity);

            $document->setValue('address', $meetingaddress);

            $document->setValue('agent_fname', $agent_fname);

            $document->setValue('agent_lname', $agent_lname);

            $document->setValue('agent_mname', $agent_mname);

            $document->setValue('country', $county);

            $document->setValue('secretary', $secretary);

            $document->setValue('meetingtime', $meetingtime);

            $document->setValue('meetingdate', $meetingdates);

            $document->setValue('date', $date);

            $document->setValue('month', $month);

            $document->setValue('year', $year);

            $document->setValue('meetingaddress', $meetingaddress);

            $document->setValue('businessoffice', $businessoffice);

            $document->setValue(' 40', $amount);

            $document->setValue('customeraddress', $type);

            $document->setValue('formationdate', $formation_date);

            $document->setValue('agentname', $agentname);

            $document->setValue(
                'formationaddress',
                $formationadd . ', ' .
                $business_city_1 . ', ' .
                $business_state_1 . ' ' .
                $bussiness_zip_1
            );

            $document->setValue(
                'headingformationaddress1',
                $formationadd
            );

            $document->setValue(
                'headingformationaddress2',
                $business_city_1 . ', ' .
                $business_state_1 . ' ' .
                $bussiness_zip_1
            );

            $document->setValue(
                'headingformationaddress3',
                $business_country_1
            );

            $document->setValue('state', $statename);

            $document->setValue(
                'multipleshareholder',
                $totalshareholder
            );

            $document->setValue(
                'currentdate',
                $currentdate
            );

            $document->setValue(
                'whattogive',
                $whattogive
            );


            // Temporary local paths
            $tempDir = sys_get_temp_dir();

            $docxPath = $tempDir . DIRECTORY_SEPARATOR .
                $clientid . $file_ext . '.docx';

            $pdfPath = $tempDir . DIRECTORY_SEPARATOR .
                $clientid . $file_ext . '.pdf';


            // Save Word file
            $document->saveAs($docxPath);


            if (!file_exists($docxPath)) {
                throw new \Exception(
                    'DOCX file was not created: ' . $docxPath
                );
            }


            // Upload DOCX to S3
            s3_upload(
                file_get_contents($docxPath),
                'internal/clientdoc',
                's3',
                $clientid . $file_ext . '.docx'
            );


            // Convert DOCX to PDF
            ConvertApi::setApiSecret(
                config('services.convertapi.secret')
            );

            $result = ConvertApi::convert('pdf', [
                'File' => $docxPath
            ]);


            // Save PDF
            $result->getFile()->save($pdfPath);


            if (!file_exists($pdfPath)) {
                throw new \Exception(
                    'PDF file was not created: ' . $pdfPath
                );
            }


            // PDF filename
            $file = $clientid . $file_ext . '.pdf';


            // Upload PDF to S3
            s3_upload(
                file_get_contents($pdfPath),
                'internal/clientdoc',
                's3',
                $file
            );


            // Delete temporary files
            if (is_file($tempTemplatePath)) {
                unlink($tempTemplatePath);
            }

            if (is_file($docxPath)) {
                unlink($docxPath);
            }

            if (is_file($pdfPath)) {
                unlink($pdfPath);
            }


            $data = array(
                'file' => $file,
                'doctype' => 'pdf'
            );
        }

        return response()->json($data);
    }

    

public function updateminutes(Request $request, $id)
{


    return redirect(route('workstatus'))->with('success', 'Minutes Updated Successfully');
}

public function deleteminutes($id)
{
    // Find the record by ID
    $minutes = DB::table('fsc_minutes')->where('id',$id);

    // Check if the record exists
    if (!$minutes) {
        return redirect(route('workstatus', ['action2' => 'Minutes']))->with('error', 'Minutes not found');
    }

    // Delete the record
    $minutes->delete();

    // Redirect with success message
    return redirect(route('workstatus', ['action2' => 'Minutes']))->with('error', 'Minutes deleted successfully');
}

public function updatedocument(Request $request)
{
    $amount = $request->docamount;
    
        $meetingdate = $request->meetingdate;

        $dateObject = \DateTime::createFromFormat('m/d/Y', $meetingdate);

        if ($dateObject !== false) {
            if($request->docdocument == 2){
                $meetingdates = $request->meetingdate;
            } else {
            $meetingdates = $dateObject->format('F jS');
            }
        } else {
            if($request->docdocument == 2){
                $meetingdates = date('m/d/Y');
            } else {
            
                $meetingdates = '09/24/2024';
            }
        }
        $meetingtime = $request->meetingtime;

        if($meetingtime != ''){
        $meetingtime = $request->meetingtime;
        } else {
        $meetingtime = '12:00 PM';
        }

        $client_id = $request->client_id;


       /*  $doctype = str_replace(' ', '', $request->doctype); */
       $doctype =$request->doctype;

        $docdocument = $request->docdocument;

    
        $shareholders = DB::table('admin_shareholder')
            ->where(function($query) {
                $query->where('agent_position', 'Secretary')
                    ->orWhere('agent_position', 'CEO/CFO/Secretary');
            })
            ->whereNotNull('agent_per')
            ->first();

        if ($shareholders) {
        $secretary = $shareholders->agent_fname1 . ' ' . $shareholders->agent_lname1;
        } else {
        $secretary = ''; 
        }

        $shareholderAgr = DB::table('admin_shareholder')
                                          ->whereNotNull('agent_per')
                                          ->get();

        $allNames = [];
        $allPers = [];

        foreach ($shareholderAgr as $shareholder) {
            $name = $shareholder->agent_fname1 . ' ' . $shareholder->agent_lname1;
            $per = $shareholder->agent_per;

            $allNames[] = $name;
            $allPers[] = $per;
        }

        // Convert arrays to comma-separated strings if needed
        $allNamesStr = implode(', ', $allNames);
        $allPersStr = implode(', ', $allPers);

        if($allNamesStr != '')
        {
        $allNamesStr = $allNamesStr;
        }else {
        $allNamesStr = "Names";
        }

        if($allPersStr != '')
        {
        $allPersStr = $allPersStr;
        }else {
        $allPersStr = "% interest in LLC";
        }

        $aggrement = DB::table('aggreement_master')->where('id', $request->docdocument)->first();

        $clientdetail = DB::table('users')->first();

        $wholedate = $clientdetail->due_date;

        $timestamp = strtotime($wholedate);

        $date = date('d', $timestamp);
        $month = date('F', $timestamp); 
        $year = date('Y', $timestamp);

        $address = $clientdetail->address;

        if(isset($clientdetail->address)) {
            $address = $clientdetail->address;
        } else {
            $address = '';
        }

        if(isset($clientdetail->city)) {
            $city = $clientdetail->city;
        } else {
            $city = '';
        }

        if(isset($clientdetail->stateId)) {
            $state = $clientdetail->stateId;
        } else {
            $state = '';
        }

        if(isset($clientdetail->zip)) {
            $zip = $clientdetail->zip;
        } else {
            $zip = '';
        }

        if(isset($clientdetail->countryId)) {
            $countryId = $clientdetail->countryId;
        } else {
            $countryId = '';
        }

        if(isset($clientdetail->agent_fname)) {
            $agent_fname = $clientdetail->agent_fname;
        } else {
            $agent_fname = '';
        }

        if(isset($clientdetail->mailing_address1)) {
            $mailing_address1 = $clientdetail->mailing_address1;
        } else {
            $mailing_address1 = '';
        }

        if(isset($clientdetail->agent_mname)) {
            $agent_mname = $clientdetail->agent_mname;
        } else {
            $agent_mname = '';
        }

        if(isset($clientdetail->agent_lname)) {
            $agent_lname = $clientdetail->agent_lname;
        } else {
            $agent_lname = '';
        }

        $statendcity = $city . ' , ' . $state . ' ' . $zip;

        $country = $countryId;


        $meetingaddress = $address . ' ' . $city . ' , ' . $state . ' ' . $zip;

        $businessoffice = $city . ' ' . $state;
        
        if($aggrement->name == "Newspaper Letter")
        {
        $type = $clientdetail->address;
        
        $name = $agent_fname . ' ' . $agent_mname . ' ' . $agent_lname;
        }else{
        $type = $aggrement->aggtypes;

        $name = $aggrement->name;
        }

        $shareholder = DB::table('admin_shareholder')
            ->whereNotNull('agent_per')
            ->get();

        $formation_date = date('F jS, Y', strtotime($clientdetail->due_date));

        $agentname = $clientdetail->agent_fname . ' ' . $clientdetail->agent_mname . ' ' . $clientdetail->agent_lname;

        $state = $clientdetail->state_of_formation;

       $formationadd = $clientdetail->address;

        if ($clientdetail->company_name == '') {

            $clientname = ucfirst($clientdetail->nametype) . '. ' . $clientdetail->first_name . ' ' . $clientdetail->last_name;
        } else {

            $clientname = $clientdetail->company_name;
        }

        $sumFormationValues = DB::table('admin_formation')
                       ->sum('formation_amount');

        $business_city_1 = $clientdetail->company_city;

        $business_state_1 = $clientdetail->company_state;

        $bussiness_zip_1 = $clientdetail->company_zip;

        $business_country_1 = $clientdetail->physical_county;

        $email = $clientdetail->email;

        $file1 = $aggrement->agreementdoc;

        $file_ext = basename($file1, ".docx");

        $statename = "";

        if ($state == "GA") {

            $statename = "GEORGIA";
        }

        if ($state == "CO") {

            $statename = "COLORADO";
        }

        if ($state == "AL") {

            $statename = "ALABAMA";
        }

        if ($state == "LA") {

            $statename = "LOS ANGELES";
        }

        if ($state == "TN") {

            $statename = "TENNESSEE";
        }

        if ($state == "WY") {

            $statename = "WYOMING";
        }

        //echo "<pre>";print_r($shareholder);die;

        $printname1 = '<table style="width: 100%; border: none;">



    <tbody>';

$printname2 = '';

        foreach ($shareholder as $key) {

            if ($key->agent_fname1 != '') {

                $printname2 .= '<tr>
            
                <td style="border: none; text-align: left !important;">
                        <p style="margin-bottom:0;" ><strong>' . $key->agent_fname1 . ' ' . $key->agent_mname1 . ' ' . $key->agent_lname1 . '</strong></p>
                    </td>
                    <td></td>
                    <td> <p style="margin-bottom:0;">______________</p></td>          
                </tr>
                <tr>
                    <td>Print Name</td>
                    <td></td>
                    <td>Signature</td>
    
            </tr>
            <tr>
                <td style="padding: 10px;"><br /></td>
                <td><br /></td>
                <td><br /></td>     
            </tr>
            ';
            }
        }

        $printname2 .= '</tbody>

    </table>';

        $shareholderdata1 = '<table style="width: 100%; border: none;">

    <thead>

    <tr>

    <th style="border: none;text-align: left !important; ">Name</th>

    <th style="border: none;">Contributions</th>

    <th style="border: none;">Fair Market Value</th>

    <th style="border: none;">% interest in LLC</th>

    </tr>

    </thead>

    <tbody>';

        $shareholderdata2 = '';

        foreach ($shareholder as $key) {

            if ($key->agent_fname1 != '') {

                $shareholderdata2 .= '<tr>

            <td style="text-align: left;"><p>' . $key->agent_fname1 . ' ' . $key->agent_mname1 . ' ' . $key->agent_lname1 . '</p></td>

            <td style="text-align: center;"><p></p></td>

            <td style="text-align: center;"><p></p></td>

            <td style="text-align: right;"><p>' . $key->agent_per . '</p></td>

            </tr>';
            }
        }

        $shareholderdata2 .= '</tbody>

    </table>';

        $totalshareholder = $shareholderdata1 . $shareholderdata2;

        $str = str_replace('&nbsp;', '', $aggrement->description); 

        $str = preg_replace('/^\s*\d+\s*$/m', '', $str); 
        $str = preg_replace('/\.\s*\d+\s*/', '. ', $str); 
        $str = str_replace('.', '', $str);

        $currentdate = date('m d, Y');

        $whattogive = "";

        if ($str != '') {

            $array_values = array($meetingdates, $printname2, $sumFormationValues, $statename, $shareholderdata2, $shareholderdata1, $meetingaddress, $agent_fname, $agent_lname, $agent_mname, $meetingtime, $secretary, $statendcity, $country, $date, $year, $month, $clientname, $amount, $type, $name,  $businessoffice, $meetingaddress, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);

            $arr = array("{(meetingdate)}", "{(printname)}", "{(totalprice)}", "GEORGIA", "{(row2)}", "{(row1)}", "{(address)}", "{(agent_fname)}", "{(agent_lname)}", "{(agent_mname)}", "{(meetingtime)}", "{(secretary)}",  "{(stateandcity)}", "{(country)}", "{(date)}", "{(year)}", "{(month)}", "{(companyname)}","$ 40.00", "{(customeraddress)}","{(customername)}", "{(businessoffice)}", "{(meetingaddress)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");

            $new = '';

            for ($i = 0; $i < count($arr); $i++) {

                if ($i == 0) {

                    $new = str_replace($arr[$i], $array_values[$i], $str);
                } else {

                    $new = str_replace($arr[$i], $array_values[$i], $new);
                }
            }

            $file = $new;
      
            $aggname = $aggrement->name;

            $files = [];
           
        require base_path('storage/app/public/libs/fdpf/fpdf.php');
        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', '', 12);
        $pdf->Ln(10);
        $pdf->MultiCell(0, 10, strip_tags($file), 0, 1); 
        $pdfFilename = time() . '_minutes.pdf';
        s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

            $datetime = date('Y-m-d H:i:s');

            $returnValue = DB::table('admintodocument')

                ->insert([

                    'doctype' => $doctype,

                    'documentid' => $docdocument,

                    'docnote' => $request->docnote,

                    'document' => $pdfFilename,

                    'amount' => $amount,

                    'documenttype' => 'content',

                    'donedatetime' => date("Y-m-d H:i:s"),

                    'doneby' => 'FSC',

                    'meetingdate' => $request->meetingdate,

                    'client_document' => $pdfFilename,

                ]);
                
        } else {

            $domPdfPath = base_path('vendor/dompdf/dompdf');

            \PhpOffice\PhpWord\Settings::setPdfRendererPath($domPdfPath);

            \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');


            // Get DOCX template from S3
            $templateS3Path = 'internal/clientdymanicdoc/' . $file1;

            if (!Storage::disk('s3')->exists($templateS3Path)) {
                throw new \Exception(
                    'DOCX template not found on S3: ' . $templateS3Path
                );
            }

            $s3FileContent = Storage::disk('s3')->get($templateS3Path);


            // Temporary DOCX template
            $tempTemplatePath = sys_get_temp_dir()
                . DIRECTORY_SEPARATOR
                . uniqid('tpl_', true)
                . '.docx';

            file_put_contents($tempTemplatePath, $s3FileContent);


            $document = new \PhpOffice\PhpWord\TemplateProcessor(
                $tempTemplatePath
            );


            $document->setValue('companyname', $clientname);

            $document->setValue('meetingdate', $meetingdates);

            $document->setValue('address', $meetingaddress);

            $document->setValue('printname2', $printname2);

            $document->setValue('totalprice', $sumFormationValues);

            $document->setValue('GEORGIA', $statename);

            $document->setValue('{(row1)}', $shareholderdata1);

            $document->setValue('{(row2)}', $shareholderdata2);

            $document->setValue('Names', $allNamesStr);

            $document->setValue('% interest in LLC', $allPersStr);

            $document->setValue('agent_fname', $agent_fname);

            $document->setValue('agent_lname', $agent_lname);

            $document->setValue('agent_mname', $agent_mname);

            $document->setValue('secretary', $secretary);

            $document->setValue('meetingtime', $meetingtime);

            $document->setValue('stateandcity', $statendcity);

            $document->setValue('country', $country);

            $document->setValue('date', $date);

            $document->setValue('year', $year);

            $document->setValue('month', $month);

            $document->setValue('businessoffice', $businessoffice);

            $document->setValue('meetingaddress', $meetingaddress);

            $document->setValue('$ 40.00', $amount);

            $document->setValue('customeraddress', $type);

            $document->setValue('customername', $name);

            $document->setValue('formationdate', $formation_date);

            $document->setValue('agentname', $agentname);

            $document->setValue(
                'formationaddress',
                $formationadd . ', ' .
                $business_city_1 . ', ' .
                $business_state_1 . ' ' .
                $bussiness_zip_1
            );

            $document->setValue(
                'headingformationaddress1',
                $formationadd
            );

            $document->setValue(
                'headingformationaddress2',
                $business_city_1 . ', ' .
                $business_state_1 . ' ' .
                $bussiness_zip_1
            );

            $document->setValue(
                'headingformationaddress3',
                $business_country_1
            );

            $document->setValue('state', $statename);

            $document->setValue(
                'multipleshareholder',
                $totalshareholder
            );

            $document->setValue(
                'currentdate',
                date('M d, Y')
            );

            $document->setValue('whattogive', $whattogive);


            // Temporary local paths
            $tempDir = sys_get_temp_dir();

            $docxPath = $tempDir . DIRECTORY_SEPARATOR .
                $clientid . $file_ext . '.docx';

            $pdfPath = $tempDir . DIRECTORY_SEPARATOR .
                $clientid . $file_ext . '.pdf';


            // Save Word file
            $document->saveAs($docxPath);


            if (!file_exists($docxPath)) {
                throw new \Exception(
                    'DOCX file was not created: ' . $docxPath
                );
            }


            // Upload generated DOCX to S3
            s3_upload(
                file_get_contents($docxPath),
                'internal/clientdoc',
                's3',
                $clientid . $file_ext . '.docx'
            );


            // Convert DOCX to PDF
            ConvertApi::setApiSecret(
                config('services.convertapi.secret')
            );

            $result = ConvertApi::convert('pdf', [
                'File' => $docxPath
            ]);


            // Save PDF
            $result->getFile()->save($pdfPath);


            // PDF filename
            $pdfFileName = $clientid . $file_ext . '.pdf';


            // Check PDF exists
            if (!file_exists($pdfPath)) {
                throw new \Exception(
                    'PDF conversion failed: ' . $pdfPath
                );
            }


            // Upload PDF to S3
            s3_upload(
                file_get_contents($pdfPath),
                'internal/clientdoc',
                's3',
                $pdfFileName
            );


            // Insert document record
            $returnValue = DB::table('admintodocument')->insert([
                'doctype'      => $doctype,
                'documentid'   => $docdocument,
                'documenttype' => 'pdf',
                'document'     => $pdfFileName,
                'donedatetime' => now(),
                'doneby'       => 'FSC',
            ]);


            // Delete temporary files
            if (is_file($tempTemplatePath)) {
                unlink($tempTemplatePath);
            }

            if (is_file($docxPath)) {
                unlink($docxPath);
            }

            if (is_file($pdfPath)) {
                unlink($pdfPath);
            }
        }

        return redirect('Ganesh-Admin/workstatus?action2=docs')->with('success','Docs Created Successfully ');
}
public function getaggrementtypedoc(Request $request)
{
    $data = DB::table('aggreement_master')->whereIn('usertype', ['Client', 'All'])->where('aggtypes', $request->doctype)->get();
    return response()->json($data);
}

public function destroyadmindocument(Request $request, $id)
    {
        DB::table('admintodocument')->where('id', '=', $id)->delete();

        return redirect('Ganesh-Admin/workstatus?action2=docs')->with('success', 'Your Document Successfully Deleted');
    }

    public function getaggrementdocdatas(Request $request)

    {
        $aggrement = DB::table('aggreement_master')->where('id', $request->aggrementid)->first();



        $clientdetail = DB::table('commonregisters')->where('id', 140)->first();

        $shareholder = DB::table('client_shareholder')->where('client_id', '=', 140)->orderBy('id', 'asc')->get();

        $formation_date = date('F jS, Y', strtotime($clientdetail->formation_date));

        $agentname = $clientdetail->agent_fname . ' ' . $clientdetail->agent_mname . ' ' . $clientdetail->agent_lname;

        $state = $clientdetail->formation_register_entity;

        if ($clientdetail->business_address_3 == '') {

            $formationadd = $clientdetail->business_address_2;
        } else {

            $formationadd = $clientdetail->business_address_2 . ', ' . $clientdetail->business_address_3;
        }

        if ($clientdetail->company_name == '') {

            $clientname = ucfirst($clientdetail->nametype) . '. ' . $clientdetail->first_name . ' ' . $clientdetail->last_name;
        } else {

            $clientname = $clientdetail->company_name;
        }

        $clientid = $clientdetail->id;

        $business_city_1 = $clientdetail->business_city_1;

        $business_state_1 = $clientdetail->business_state_1;

        $bussiness_zip_1 = $clientdetail->bussiness_zip_1;

        $business_country_1 = $clientdetail->business_country_1;







        $file1 = $aggrement->agreementdoc;

        $file_ext = basename($file1, ".docx");

        $statename = "";

        if ($state == "GA") {

            $statename = "GEORGIA";
        }

        if ($state == "CO") {

            $statename = "COLORADO";
        }

        if ($state == "AL") {

            $statename = "ALABAMA";
        }

        if ($state == "LA") {

            $statename = "LOS ANGELES";
        }

        if ($state == "TN") {

            $statename = "TENNESSEE";
        }

        if ($state == "WY") {

            $statename = "WYOMING";
        }





        //echo "<pre>";print_r($shareholder);die;

        $shareholderdata1 = '<table style="width: 100%; border: none;">

    <thead>

    <tr>

    <th style="border: none;">Name</th>

    <th style="border: none;">Contributions</th>

    <th style="border: none;">Fair Market Value</th>

    <th style="border: none;">% interest in LLC</th>

    </tr>

    </thead>

    <tbody>';

        $shareholderdata2 = '';

        foreach ($shareholder as $key) {

            if ($key->agent_fname1 != '') {

                $shareholderdata2 .= '<tr>

            <td style="border: none; text-align: center;"><u>' . $key->agent_fname1 . ' ' . $key->agent_mname1 . ' ' . $key->agent_lname1 . '</u></td>

            <td style="border: none; text-align: center;">___________</td>

            <td style="border: none; text-align: center;">___________</td>

            <td style="border: none; text-align: center;"><u>' . $key->agent_per . '</u></td>

            </tr>';
            }
        }

        $shareholderdata2 .= '</tbody>

    </table>';



        $totalshareholder = $shareholderdata1 . $shareholderdata2;

        $currentdate = date('M d, Y');

        $whattogive = '';

        $str = $aggrement->description;

        if ($str != '') {

            $array_values = array($clientname, $formation_date, $agentname, $statename, $totalshareholder, $currentdate, $whattogive);

            $arr = array("{(companyname)}", "{(formation_date)}", "{(agentname)}", "{(state)}", "{(multipleshareholder)}", "{(currentdate)}", "{(whattogive)}");

            $new = '';

            for ($i = 0; $i < count($arr); $i++) {

                if ($i == 0) {

                    $new = str_replace($arr[$i], $array_values[$i], $str);
                } else {

                    $new = str_replace($arr[$i], $array_values[$i], $new);
                }
            }

            $file = $new;

            $data = array('file' => $file, 'doctype' => 'content');
        }else {

            $domPdfPath = base_path('vendor/dompdf/dompdf');

            \PhpOffice\PhpWord\Settings::setPdfRendererPath($domPdfPath);

            \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');


            // Get DOCX template from S3
            $templateS3Path = 'internal/clientdymanicdoc/' . $file1;

            if (!Storage::disk('s3')->exists($templateS3Path)) {
                throw new \Exception(
                    'DOCX template not found on S3: ' . $templateS3Path
                );
            }

            $s3FileContent = Storage::disk('s3')->get($templateS3Path);


            // Temporary DOCX template
            $tempTemplatePath = sys_get_temp_dir()
                . DIRECTORY_SEPARATOR
                . uniqid('tpl_', true)
                . '.docx';

            file_put_contents($tempTemplatePath, $s3FileContent);


            $document = new \PhpOffice\PhpWord\TemplateProcessor(
                $tempTemplatePath
            );


            $document->setValue('companyname', $clientname);

            $document->setValue('formationdate', $formation_date);

            $document->setValue('agentname', $agentname);

            $document->setValue(
                'formationaddress',
                $formationadd . ', ' .
                $business_city_1 . ', ' .
                $business_state_1 . ' ' .
                $bussiness_zip_1
            );

            $document->setValue(
                'headingformationaddress1',
                $formationadd
            );

            $document->setValue(
                'headingformationaddress2',
                $business_city_1 . ', ' .
                $business_state_1 . ' ' .
                $bussiness_zip_1
            );

            $document->setValue(
                'headingformationaddress3',
                $business_country_1
            );

            $document->setValue('state', $statename);

            $document->setValue(
                'multipleshareholder',
                $totalshareholder
            );

            $document->setValue(
                'currentdate',
                $currentdate
            );

            $document->setValue(
                'whattogive',
                $whattogive
            );


            // Temporary paths
            $tempDir = sys_get_temp_dir();

            $docxPath = $tempDir . DIRECTORY_SEPARATOR .
                $clientid . $file_ext . '.docx';

            $pdfPath = $tempDir . DIRECTORY_SEPARATOR .
                $clientid . $file_ext . '.pdf';


            // Save Word file
            $document->saveAs($docxPath);


            if (!file_exists($docxPath)) {
                throw new \Exception(
                    'DOCX file was not created: ' . $docxPath
                );
            }


            // Upload DOCX to S3
            s3_upload(
                file_get_contents($docxPath),
                'internal/clientdoc',
                's3',
                $clientid . $file_ext . '.docx'
            );


            // Convert DOCX to PDF
            ConvertApi::setApiSecret(
                config('services.convertapi.secret')
            );

            $result = ConvertApi::convert('pdf', [
                'File' => $docxPath
            ]);


            // Save PDF
            $result->getFile()->save($pdfPath);


            if (!file_exists($pdfPath)) {
                throw new \Exception(
                    'PDF file was not created: ' . $pdfPath
                );
            }


            // PDF filename
            $file = $clientid . $file_ext . '.pdf';


            // Upload PDF to S3
            s3_upload(
                file_get_contents($pdfPath),
                'internal/clientdoc',
                's3',
                $file
            );


            // Delete temporary files
            if (is_file($tempTemplatePath)) {
                unlink($tempTemplatePath);
            }

            if (is_file($docxPath)) {
                unlink($docxPath);
            }

            if (is_file($pdfPath)) {
                unlink($pdfPath);
            }


            $data = array(
                'file' => $file,
                'doctype' => 'pdf'
            );
        }

        return response()->json($data);
    }

    public function getaggrementtypedocs(Request $request)
    {
        $data = DB::table('aggreement_master')->whereIn('usertype', ['Client', 'All'])->where('aggtypes', $request->admindocument)->get();

        return response()->json($data);
    }

    public function getTypeProfession(Request $request)
    {
        $type = $request->input('type'); // Get the selected type (e.g., Professional License)

    // Fetch all years added for Business License
    $business_license_years = DB::table('admin_license')
        ->where('type', 'Business License')
        ->pluck('license_year')
        ->toArray();

    // Fetch years specifically added for the selected Professional License
    $professional_license_years = DB::table('admin_license')
        ->where('type', $type)
        ->pluck('license_year')
        ->toArray();

    // Return the added years for Professional License
    return response()->json([
        'addeYear' => $professional_license_years,
        'businessYears' => $business_license_years // You can pass this if needed
    ]);
    
    }

    public function getYearOrigin(Request $request)
    {
        $filling_type = $request->input('filling_type');
        
        // Query to get the professions added to the professional list
        $admin_federal_income_tax = DB::table('admin_federal_income_tax')
            ->where('filling_type', $filling_type)
            ->get();

        // Collect the professions that have already been added
        $addedfederal_income_tax = [];
        if ($admin_federal_income_tax) {
            foreach ($admin_federal_income_tax as $federal_income_tax) {
                $addedfederal_income_tax[] = $federal_income_tax->filling_year; // Assuming 'profession' is the column name
            }
        }

        // Return the filtered professions as a JSON response
        return response()->json([
            'addedfederal_income_tax' => $addedfederal_income_tax
        ]);
    }
    public function getstateYearOrigin(Request $request)
    {
        $state_filling_type = $request->input('state_filling_type');
        
        // Query to get the professions added to the professional list
        $admin_federal_income_tax = DB::table('admin_state_income_tax')
            ->where('state_filling_type', $state_filling_type)
            ->get();

        // Collect the professions that have already been added
        $addedfederal_income_tax = [];
        if ($admin_federal_income_tax) {
            foreach ($admin_federal_income_tax as $federal_income_tax) {
                $addedfederal_income_tax[] = $federal_income_tax->state_filling_year; // Assuming 'profession' is the column name
            }
        }

        // Return the filtered professions as a JSON response
        return response()->json([
            'addedfederal_income_tax' => $addedfederal_income_tax
        ]);
    }

    public function addtaxation(Request $request)
    {

        $regularcost = '';

        $regulargallon = '';

        $totalregular = '';

        $premiumcost = '';

        $premiumgallon = '';

        $totalpremium = '';

        $totalgasoline = '';

        $regularyinventory = '';

        $finalinventory = '';

        $priorassetvalue = '';

        $assetpurchasename = '';

        $assetpurchasedate = '';

        $assetpurchasevalue = '';

        $regulardieselcost = '';

        $regulardieselgallon = '';

        $totalregulardiesel = '';

        $offroaddieselcost = '';

        $offroaddieselgallon = '';

        $totaloffroaddiesel = '';

        if (isset($request->tax_check_inventory) && $request->tax_check_inventory == 'Yes') {

            if (isset($request->regularcost)) {

                $regularcost = $request->regularcost;
            }



            if (isset($request->totaloffroaddiesel)) {

                $totaloffroaddiesel = $request->totaloffroaddiesel;
            }

            if (isset($request->offroaddieselgallon)) {

                $offroaddieselgallon = $request->offroaddieselgallon;
            }

            if (isset($request->offroaddieselcost)) {

                $offroaddieselcost = $request->offroaddieselcost;
            }

            if (isset($request->totalregulardiesel)) {

                $totalregulardiesel = $request->totalregulardiesel;
            }

            if (isset($request->regulardieselcost)) {

                $regulardieselcost = $request->regulardieselcost;
            }

            if (isset($request->regulardieselgallon)) {

                $regulardieselgallon = $request->regulardieselgallon;
            }

            if (isset($request->regulargallon)) {

                $regulargallon = $request->regulargallon;
            }

            if (isset($request->totalregular)) {

                $totalregular = $request->totalregular;
            }

            if (isset($request->premiumcost)) {

                $premiumcost = $request->premiumcost;
            }

            if (isset($request->premiumgallon)) {

                $premiumgallon = $request->premiumgallon;
            }

            if (isset($request->totalpremium)) {

                $totalpremium = $request->totalpremium;
            }

            if (isset($request->totalgasoline)) {

                $totalgasoline = $request->totalgasoline;
            }

            if (isset($request->regularyinventory)) {

                $regularyinventory = $request->regularyinventory;
            }

            if (isset($request->finalinventory)) {

                $finalinventory = $request->finalinventory;
            }
        }

        if (isset($request->check_assets) && $request->check_assets == 'Yes') {

            if (isset($request->priorassetvalue)) {

                $priorassetvalue = $request->priorassetvalue;
            }
        }

        if (isset($request->check_assets_yearwise) && $request->check_assets_yearwise == 'Yes') {

            if (isset($request->assetpurchasename)) {

                $assetpurchasename = $request->assetpurchasename;
            }

            if (isset($request->assetpurchasedate)) {

                $assetpurchasedate = $request->assetpurchasedate;
            }

            if (isset($request->assetpurchasevalue)) {

                $assetpurchasevalue = $request->assetpurchasevalue;
            }
        }

        $taxation_id = $request->taxation_id;

        $taxationyear = $request->taxationyear;

        $taxationcounty = $request->taxationcounty;

        $county_no = $request->taxationcountycode;

        $tax_filling_method = $request->tax_filling_method;

        $taxfillingdate = $request->taxfillingdate;

        $taxation_doneby = $request->taxation_doneby;

        $taxation_status = $request->taxation_status;

        $taxation_note = $request->taxation_note;

        $tax_check_inventory = $request->tax_check_inventory;

        $check_assets = $request->check_assets;

        $check_assets_yearwise = $request->check_assets_yearwise;



        if (isset($request->annualreceipt) && $request->annualreceipt != '') {

            $taxation_copy = time() . '.' . $request->annualreceipt->extension();

            s3_upload(
                $request->file('annualreceipt'),
                'internal/adminupload',
                's3',
                $taxation_copy
            );

        }else {

        $datetime=date('m/d/Y - H:i:s');
            if(isset($request->pptlic)){
                $logo = s3_public_url('admincss/img/logo.png'); 
                $datetime = date('m/d/Y H:i:s');
                $clientnames = DB::table('users')->first();
                require base_path('storage/app/public/libs/fdpf/fpdf.php');
                $pdf = new \FPDF();
                $pdf->AddPage();
                $pdf->Image($logo, 80, 10, 50); 
        
                $pdf->Ln(30);
                // Set title
                $pdf->SetFont('Arial', 'B', 16);
                $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
                $pdf->SetFont('Arial', 'B', 12);
            
            $pdf->Cell(60, 10, 'Admin ID :', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin', 1, 1, 'L');

            $pdf->Cell(60, 10, 'Company Name :', 1, 0, 'L');
            $pdf->Cell(130, 10, 'DomyInsurance Service Center, Inc', 1, 1, 'L');

            $pdf->Cell(60, 10, 'Year:', 1, 0, 'L');
            $pdf->Cell(130, 10, $taxationyear, 1, 1, 'L');

            $pdf->Cell(60, 10, 'County / Code :', 1, 0, 'L');
            $pdf->Cell(130, 10, $taxationcounty." / ". $county_no, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filling Method :', 1, 0, 'L');
            $pdf->Cell(130, 10, $tax_filling_method, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filling Date :', 1, 0, 'L');
            $pdf->Cell(130, 10, $taxfillingdate, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Status :', 1, 0, 'L');
            $pdf->Cell(130, 10, $taxation_status, 1, 1, 'L');
            
            $pdf->Cell(60, 10, 'Done By:', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin - ' . $datetime, 1, 1, 'L');
            
                // Output PDF to a file
                 $pdfFilename = time().'taxation' . '.pdf'; 
               s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename); // Save file to the specified path
                $federalsfile = $pdfFilename;

                        $taxation_copy =  $federalsfile;
                }else{
                    $taxation_copy='';
                }
            }
                $federalsfile = $taxation_copy;



        $returnValue = DB::table('admin_ppt_taxation')

            ->insertGetId(['taxation_id' => $taxation_id,'taxation_year' => $taxationyear,'taxationcounty' => $taxationcounty,'taxationcountyno' => $county_no,

                'tax_filling_method' => $tax_filling_method,

                'taxation_date' => $taxfillingdate,

                'taxation_copy' => $federalsfile,

                'taxation_note' => $taxation_note,

                'taxation_status' => $taxation_status,

                'regularcost' => $regularcost,

                'regulargallon' => $regulargallon,

                'totalregular' => $totalregular,

                'premiumcost' => $premiumcost,

                'premiumgallon' => $premiumgallon,

                'totalpremium' => $totalpremium,

                'totalgasoline' => $totalgasoline,

                'regularyinventory' => $regularyinventory,

                'finalinventory' => $finalinventory,

                'priorassetvalue' => $priorassetvalue,

                //'assetpurchasename' => $assetpurchasename,

                //'assetpurchasedate' => $assetpurchasedate,

                //'assetpurchasevalue' => $assetpurchasevalue,

                'tax_check_inventory' => $tax_check_inventory,

                'check_assets' => $check_assets,

                'regulardieselcost' => $regulardieselcost,

                'regulardieselgallon' => $regulardieselgallon,

                'totalregulardiesel' => $totalregulardiesel,

                'offroaddieselcost' => $offroaddieselcost,

                'offroaddieselgallon' => $offroaddieselgallon,

                'totaloffroaddiesel' => $totaloffroaddiesel,

                'check_assets_yearwise' => $check_assets_yearwise,

                'pptlic' => $request->pptlic,

                'done_date' => date("Y-m-d H:i:s"),

                'done_by' => 'Admin',

            ]);

        /* foreach ($request->input('maindata') as $key => $value) {
            Assets_purchase_data::create([
                   'assetpurchasename' => $value['assetpurchasename'],
                   'work_status_taxation_id'=>$returnValue,
                   'assetpurchasedate' => $value['assetpurchasedate'],
                   'assetpurchasevalue' => $value['assetpurchasevalue'],
                   'assetpurchaseyear' => $value['assetpurchaseyear'],
               ]);
       } */


        return redirect('Ganesh-Admin/workstatus?selectedtab=Taxation_tab&subtab=Taxation_tab')->with('success', 'Taxation Successfully Added');
    }

    public function updateworktaxation(Request $request)
    {

       /*  dd($request->all()); */

        $regularcost = '';

        $regulargallon = '';

        $totalregular = '';

        $premiumcost = '';

        $premiumgallon = '';

        $totalpremium = '';

        $totalgasoline = '';

        $regularyinventory = '';

        $finalinventory = '';

        $priorassetvalue = '';

        $assetpurchasename = '';

        $assetpurchasedate = '';

        $assetpurchasevalue = '';

        $regulardieselcost = '';

        $regulardieselgallon = '';

        $totalregulardiesel = '';

        $offroaddieselcost = '';

        $offroaddieselgallon = '';

        $totaloffroaddiesel = '';

        if (isset($request->tax_check_inventory) && $request->tax_check_inventory == 'Yes') {

            if (isset($request->regularcost)) {

                $regularcost = $request->regularcost;
            }

            if (isset($request->totaloffroaddiesel)) {

                $totaloffroaddiesel = $request->totaloffroaddiesel;
            }

            if (isset($request->offroaddieselgallon)) {

                $offroaddieselgallon = $request->offroaddieselgallon;
            }

            if (isset($request->offroaddieselcost)) {

                $offroaddieselcost = $request->offroaddieselcost;
            }

            if (isset($request->totalregulardiesel)) {

                $totalregulardiesel = $request->totalregulardiesel;
            }

            if (isset($request->regulardieselcost)) {

                $regulardieselcost = $request->regulardieselcost;
            }

            if (isset($request->regulardieselgallon)) {

                $regulardieselgallon = $request->regulardieselgallon;
            }

            if (isset($request->regulargallon)) {

                $regulargallon = $request->regulargallon;
            }

            if (isset($request->totalregular)) {

                $totalregular = $request->totalregular;
            }

            if (isset($request->premiumcost)) {

                $premiumcost = $request->premiumcost;
            }

            if (isset($request->premiumgallon)) {

                $premiumgallon = $request->premiumgallon;
            }

            if (isset($request->totalpremium)) {

                $totalpremium = $request->totalpremium;
            }

            if (isset($request->totalgasoline)) {

                $totalgasoline = $request->totalgasoline;
            }

            if (isset($request->regularyinventory)) {

                $regularyinventory = $request->regularyinventory;
            }

            if (isset($request->finalinventory)) {

                $finalinventory = $request->finalinventory;
            }
        }

        if (isset($request->check_assets) && $request->check_assets == 'Yes') {

            if (isset($request->priorassetvalue)) {

                $priorassetvalue = $request->priorassetvalue;
            }
        }

        if (isset($request->check_assets_yearwise) && $request->check_assets_yearwise == 'Yes') {

            if (isset($request->assetpurchasename)) {

                $assetpurchasename = $request->assetpurchasename;
            }

            if (isset($request->assetpurchasedate)) {

                $assetpurchasedate = $request->assetpurchasedate;
            }

            if (isset($request->assetpurchasevalue)) {

                $assetpurchasevalue = $request->assetpurchasevalue;
            }
        }

        $taxation_id = $request->worktaxationid;

        $taxationyear = $request->taxation_year;

        $tax_filling_method = $request->tax_filling_method;

        $taxationcounty = $request->taxation_county;

        $county_no = $request->taxation_countycode;

        $taxation_filling_method = $request->taxation_filling_method;

        $taxfillingdate = $request->taxation_filling_date;

        $taxation_doneby = $request->taxation_doneby;

        $taxation_status = $request->txation_status;

        $taxation_note = $request->taxation_note;

        $tax_check_inventory = $request->tax_check_inventory;

        $check_assets = $request->check_assets;

        $regularcost = $request->regularcost;

        $regulargallon = $request->regulargallon;

        $totalregular = $request->totalregular;

        $check_assets_yearwise = $request->check_assets_yearwise;

        $premiumcost = $request->premiumcost;

        $premiumgallon = $request->premiumgallon;

        $totalpremium = $request->totalpremium;

        $totalgasoline = $request->totalgasoline;

        $regularyinventory = $request->regularyinventory;

        $finalinventory = $request->finalinventory;

        $priorassetvalue = $request->priorassetvalue;

        $regulardieselcost = $request->regulardieselcost;

        $regulardieselgallon = $request->regulardieselgallon;

        $totalregulardiesel = $request->totalregulardiesel;

        $offroaddieselcost = $request->offroaddieselcost;

        $offroaddieselgallon = $request->offroaddieselgallon;

        $totaloffroaddiesel = $request->totaloffroaddiesel;

        if (isset($request->annualreceipt) && $request->annualreceipt != '') {

            $taxation_copy = time() . '.' . $request->annualreceipt->extension();

             s3_upload(
                $request->file('annualreceipt'),
                'internal/adminupload',
                's3',
                $taxation_copy
            );
        } else {

            $datetime=date('m/d/Y - H:i:s');
            if(isset($request->editpptlic)){
                $logo = s3_public_url('admincss/img/logo.png'); 
                $datetime = date('m/d/Y H:i:s');
                $clientnames = DB::table('users')->first();
                require base_path('storage/app/public/libs/fdpf/fpdf.php');
                $pdf = new \FPDF();
                $pdf->AddPage();
                $pdf->Image($logo, 80, 10, 50); 
        
                $pdf->Ln(30);
                // Set title
                $pdf->SetFont('Arial', 'B', 16);
                $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
                $pdf->SetFont('Arial', 'B', 12);
            
            $pdf->Cell(60, 10, 'Admin ID :', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin', 1, 1, 'L');

            $pdf->Cell(60, 10, 'Company Name :', 1, 0, 'L');
            $pdf->Cell(130, 10, 'DomyInsurance Service Center, Inc', 1, 1, 'L');

            $pdf->Cell(60, 10, 'Year:', 1, 0, 'L');
            $pdf->Cell(130, 10, $taxationyear, 1, 1, 'L');

            $pdf->Cell(60, 10, 'County / Code :', 1, 0, 'L');
            $pdf->Cell(130, 10, $taxationcounty." / ". $county_no, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filling Method :', 1, 0, 'L');
            $pdf->Cell(130, 10, $tax_filling_method, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Filling Date :', 1, 0, 'L');
            $pdf->Cell(130, 10, $taxfillingdate, 1, 1, 'L');

            $pdf->Cell(60, 10, 'Status :', 1, 0, 'L');
            $pdf->Cell(130, 10, $taxation_status, 1, 1, 'L');
            
            $pdf->Cell(60, 10, 'Done By:', 1, 0, 'L');
            $pdf->Cell(130, 10, 'Admin - ' . $datetime, 1, 1, 'L');
            
                // Output PDF to a file
                 $pdfFilename = time().'taxation' . '.pdf'; 
               s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename); // Save file to the specified path
                $federalsfile = $pdfFilename;

                        $taxation_copy =  $federalsfile;
                }else{
                    $taxation_copy='';
                }
            }
                $federalsfile = $taxation_copy;
    
               $federalsfile = $taxation_copy;

      $returnValue = DB::table('admin_ppt_taxation')->where('id', $taxation_id) 
    ->update([
        'taxation_year' => $taxationyear,
        'taxationcounty' => $taxationcounty,
        'taxationcountyno' => $county_no,
        'tax_filling_method' => $taxation_filling_method,
        'taxation_date' => $taxfillingdate,
        'taxation_copy' => $federalsfile,
        'taxation_note' => $taxation_note,
        'taxation_status' => $taxation_status,
        'regularcost' => $regularcost,
        'regulargallon' => $regulargallon,
        'totalregular' => $totalregular,
        'premiumcost' => $premiumcost,
        'premiumgallon' => $premiumgallon,
        'totalpremium' => $totalpremium,
        'totalgasoline' => $totalgasoline,
        'regularyinventory' => $regularyinventory,
        'finalinventory' => $finalinventory,
        'priorassetvalue' => $priorassetvalue,
        'tax_check_inventory' => $tax_check_inventory,
        'check_assets' => $check_assets,
        'regulardieselcost' => $regulardieselcost,
        'regulardieselgallon' => $regulardieselgallon,
        'totalregulardiesel' => $totalregulardiesel,
        'offroaddieselcost' => $offroaddieselcost,
        'offroaddieselgallon' => $offroaddieselgallon,
        'totaloffroaddiesel' => $totaloffroaddiesel,
        'check_assets_yearwise' => $check_assets_yearwise,
        'pptlic' => $request->editpptlic,
        'done_date' => date("Y-m-d H:i:s"),
        'done_by' => 'Admin',
    ]);

    /* foreach ($request->input('maindata') as $key => $value) {
        Assets_purchase_data::create([
               'assetpurchasename' => $value['assetpurchasename'],
               'work_status_taxation_id'=>$returnValue,
               'assetpurchasedate' => $value['assetpurchasedate'],
               'assetpurchasevalue' => $value['assetpurchasevalue'],
               'assetpurchaseyear' => $value['assetpurchaseyear'],
           ]); */
   


        return redirect('Ganesh-Admin/workstatus?selectedtab=Taxation_tab&subtab=Taxation_tab')->with('success', 'Taxation Successfully Updated');
    }

    public function destroytaxation(Request $request, $id)
    {
        $id = $request->id;

        DB::table('admin_ppt_taxation')->where('id', '=', $id)->delete();

        return redirect('Ganesh-Admin/workstatus?selectedtab=Taxation_tab&subtab=Taxation_tab')->with('error', 'Taxation Successfully Deleted');
    }

    public function getadminclienttaxation(Request $request)

    {

        $taxationRow = DB::table('admin_ppt_taxation')

            ->where('id', $request->taxationid)

            ->first();



        return response()->json($taxationRow);
    }

    public function destroystatetax(Request $request, $id)
{
    $check_state_file = DB::table('admin_state_income_tax')
        ->where('id', $id)
        ->get();

    $check_statefile = $check_state_file[0]->state_taxfile;

    if (isset($check_statefile) && $check_statefile != '') {

        s3_delete('adminupload/' . $check_statefile);
    }

    $formation = DB::table('admin_state_income_tax')
        ->where('id', '=', $id)
        ->delete();

    return redirect(
        'Ganesh-Admin/workstatus?selectedtab=Taxation_tab&subtab=Taxation_tab'
    )->with(
        'error',
        'Your State Tax Deleted Successfully '
    );
}

public function gettaxationstatedata(Request $request)
{
    $taxationRow = DB::table('admin_state_income_tax')->where('id',$request->taxationid)->first();
    return response()->json($taxationRow);
}

}

?>