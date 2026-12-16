<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use App\Models\customer;

class HowtodosController extends Controller

{

    public function __construct()

    {

      $this->middleware('auth:employee');

    }  

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index()

    {   

        $emp = DB::table('employees')->where('id',Auth::user()->id)->first();

        $howtodo=DB::table('howtodos_steps')->where('noteid','=',null)->get(); 

        $howtodo1 =DB::table('howtodos_steps')->get(); 

        $homecontent = DB::table('howtodos')->where('view_access_ee_user',1)->orderby('howtodoid','asc')->get(); 

        return view('employee/howtodos/howtodos', compact(['howtodo','homecontent','howtodo1','emp']));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {  

        $emp = DB::table('employees')->where('id',Auth::user()->id)->first();

       return view('employee/howtodos/create',compact(['emp']));

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)

    {

        $subject= $request->subject;
        $website= $request->website;
        $telephone= $request->telephone;
        $software= $request->software;
        $view_access_ee_user= $request->view_access_ee_user;
        $access_for_client= $request->access_for_client;
        $access_for_client_employee= $request->access_for_client_employee;
        $finalstep= $request->finalstep;
        $howtodoid = $request->howtodoids . '' . $request->howtodoid;
        $created_at = date('Y-m-d H:i:s');
        $howto = DB::table('howtodos')->insertGetId([
            'howtodoid' => $howtodoid,
            'subject' => $subject,
            'website' => $website,
            'telephone' => $telephone,
            'software' => $software,
            'finalstep' => $finalstep,
            'view_access_ee_user' => $view_access_ee_user,
            'access_for_client' => $access_for_client,
            'access_for_client_employee' => $access_for_client_employee,
            'created_at' => $created_at,
        ]);
    
        $noteid = $request->stepid;
        $adminnotes = $request->step;
        $filename = $request->filename;
        $k = 0;
    
        foreach ($adminnotes as $notess) {
            $copy = null;
    
            if ($request->hasFile("photo.$k")) {
                $file = $request->file("photo.$k");
                $s3Path = s3_upload($file, 'internal/adminupload');
                $copy = basename($s3Path);
            } elseif ($request->has('filename')) {
                // PDF Generation
                $pdfFilename = $this->generateHowToDoPDF($request);
                $copy = $pdfFilename;
            }
    
            $noteid1 = $noteid[$k] ?? null;
            $note1 = $adminnotes[$k];
            $filename = $filename;
            $k++;
    
            if (empty($noteid1)) {
                DB::table('howtodos_steps')->insert([
                    'steps' => $note1,
                    'howtodo_id' => $howto,
                    'photo' => $copy,
                    'filename' => $filename,
                    'created_at' => $created_at,
                ]);
            } else {
                DB::table('howtodos_steps')->where('id', $noteid1)->update([
                    'steps' => $note1,
                    'howtodo_id' => $howto,
                    'filename' => $filename,
                ]);
            }
        }
    
        return redirect()->route('howtodos.index')->with('success', 'How To Do Added Successfully');
    }
    
    private function generateHowToDoPDF($request)
    {
        $logo = public_path('admincss/img/logo.png');
        $subject = $request->subject;
        $website = $request->website;
        $software = $request->software;
        $telephone = $request->telephone;
        $steps = $request->step;
    
        //require base_path('storage/app/public/libs/fdpf/fpdf.php');
        require_once base_path('storage/app/public/libs/fdpf/fpdf.php');
    
        $pdf = new \FPDF();
        $pdf->AddPage();
    
        // Logo
        $pdf->Image($logo, 80, 10, 50);
        $pdf->Ln(40);
    
        // Title
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 8, 'How To Do - ' . $subject, 0, 1, 'C');
        $pdf->Ln(5);
    
        // Content
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, 'Subject: ' . $subject, 0, 1, 'C');
        $pdf->SetTextColor(0, 0, 255); 
        $pdf->SetFont('', 'U'); 
        $pdf->Cell(0, 10, 'Website: ' .$website, 0, 1, 'C', false, $website); 
        $pdf->SetTextColor(0, 0, 0); 
        $pdf->SetFont('', ''); 
        $pdf->Cell(0, 10, 'Software: ' . $software, 0, 1, 'C');
        $pdf->Cell(0, 10, 'Telephone: ' . $telephone, 0, 1, 'C');
    
        if (is_array($steps)) {
            foreach ($steps as $index => $step) {
                $pdf->MultiCell(0, 8, 'Step' . ($index + 1) . ': ' . $step, 0, 'C');
            }        
        } else {
            $pdf->MultiCell(0, 8, $steps, 0, 'C');
        }
        
    
        
        $pdfFilename = time() . '_howtodo.pdf';
        $pdfContent = $pdf->Output('S');
        s3_upload($pdfContent, 'internal/adminupload', 's3', $pdfFilename);
    
        return $pdfFilename;
    }

    public function howtodo11delete($id)

    {

            DB::table('howtodos_steps')->where('id', '=',$id)->delete();

            return redirect()->route('howtodos.index')->with('success','Record Deleted Successfully');        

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

        $emp = DB::table('employees')->where('id',Auth::user()->id)->first();

        $homecontent = DB::table('howtodos')->where('id',$id)->first(); 

        $howtodo=DB::table('howtodos_steps')->where('howtodo_id','=',$id)->get();

        $howtodo1=DB::table('howtodos_steps')->where('howtodo_id','=',$id)->get();

        

        return view('employee.howtodos.edit',compact(['homecontent','howtodo','howtodo1','emp']));

    }



    /**

     * Update the specified resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */
    public function gethowtodosdocument(Request $request)

    {

        $data = DB::table('howtodos_steps')->where('id', '=',$request->id)->take(10000)->first();

        if (!$data || !$data->photo) {

            $data = "File not Uploaded";

            return response()->json($data);

        } else {

            $data->photo_url = s3_private_url('internal/adminupload/' . $data->photo);

            return response()->json($data);

        }

    }

    

    public function update(Request $request, $id)

    {        

        $subject= $request->subject;

        $website= $request->website;

        $telephone= $request->telephone;

        $software= $request->software;

        $finalstep = isset($_POST['finalstep']) && $_POST['finalstep'] != '' ? $_POST['finalstep'] : 0;
     
        // Handle 'view_access_ee_user' value
        $access_for_employee = isset($_POST['view_access_ee_user']) && $_POST['view_access_ee_user'] != '' ? 1 : 0;
        $access_for_client = isset($_POST['access_for_client']) && $_POST['access_for_client'] != '' ? 1 : 0;
        $access_for_client_employee = isset($_POST['access_for_client_employee']) && $_POST['access_for_client_employee'] != '' ? 1 : 0;

        DB::table('howtodos')->where('id', $id)->update([
            'subject' => $request->subject,
            'website' => $request->website,
            'telephone' => $request->telephone,
            'software' => $request->software,
            'finalstep' => $finalstep,
            'view_access_ee_user' => $access_for_employee,
            'access_for_client' => $access_for_client,
            'access_for_client_employee' => $access_for_client_employee,
            'updated_at' => now(),
        ]);
    
        $noteid = $request->stepid;     // Existing step IDs
        $noteid2 = $request->noteid;    // Note IDs
        $adminnotes = $request->step;   // Step text array
        $filename = $request->filename;
    
        $k = 0;
        foreach ($adminnotes as $notess) {
            $copy = null;
    
            if ($request->hasFile("photo.$k")) {
                $file = $request->file("photo.$k");
                $s3Path = s3_upload($file, 'internal/adminupload');
                $copy = basename($s3Path);
            } elseif ($request->has('filename')) {
                $pdfFilename = $this->generateHowToDoupdatePDF($request);
                $copy = $pdfFilename;
            }
    
            $noteid1 = $noteid[$k] ?? null;         // Step ID (null for new step)
            $note1 = $adminnotes[$k];               // Step text
            $noteid3 = $noteid2[$k];                // Note ID
            $img = $copy;                           // Image/PDF filename
            $filename = $filename;
            
    
            if (empty($noteid1)) {
                // Insert New Step
                DB::table('howtodos_steps')->insert([
                    'steps' => $note1,
                    'howtodo_id' => $id,
                    'noteid' => $noteid3,
                    'photo' => $img,
                    'filename' => $filename,
                ]);
            } else {
                // Update Existing Step
                DB::table('howtodos_steps')->where('id', '=', $noteid1)->update([
                    'steps' => $note1,
                    'howtodo_id' => $id,
                    'noteid' => $noteid3,
                    'photo' => $img,
                    'filename' => $filename,
                ]);
            }
    
            $k++;
        }

        return redirect()->route('howtodos.index')->with('success','Success fully updated How To Do');   

    }

    private function generateHowToDoupdatePDF($request)
{
    $logo = public_path('admincss/img/logo.png');
    $subject = $request->subject;
    $website = $request->website;
    $software = $request->software;
    $telephone = $request->telephone;
    $steps = $request->step;

    //require base_path('storage/app/public/libs/fdpf/fpdf.php');
    require_once base_path('storage/app/public/libs/fdpf/fpdf.php');

    $pdf = new \FPDF();
    $pdf->AddPage();

    // Logo
    $pdf->Image($logo, 80, 10, 50);
    $pdf->Ln(40);

    // Title
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 8, 'How To Do - ' . $subject, 0, 1, 'C');
    $pdf->Ln(5);

    // Content
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, 'Subject: ' . $subject, 0, 1, 'C');
    $pdf->SetTextColor(0, 0, 255); 
    $pdf->SetFont('', 'U'); 
    $pdf->Cell(0, 10, 'Website: ' .$website, 0, 1, 'C', false, $website); 
    $pdf->SetTextColor(0, 0, 0); 
    $pdf->SetFont('', ''); 
    $pdf->Cell(0, 10, 'Software: ' . $software, 0, 1, 'C');
    $pdf->Cell(0, 10, 'Telephone: ' . $telephone, 0, 1, 'C');

    if (is_array($steps)) {
        foreach ($steps as $index => $step) {
            $pdf->MultiCell(0, 8, 'Step' . ($index + 1) . ': ' . $step, 0, 'C');
        }        
    } else {
        $pdf->MultiCell(0, 8, $steps, 0, 'C');
    }
    

    
    $pdfFilename = time() . '_howtodo.pdf';
    $pdfContent = $pdf->Output('S');
    s3_upload($pdfContent, 'internal/adminupload', 's3', $pdfFilename);

    return $pdfFilename;
}



    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        //Howtodo::where('id',$id)->delete();

        DB::table('howtodos')->where('id', '=',$id)->delete();

        return redirect()->back()->with('success','Success fully Deleted How To Do'); 

    }
    public function howtodo_add_formemp() {
        $user = DB::table('howtodos')->where('howtodoid', $_POST['filename'])->count();            
     if($user > 0) {
            echo 1;
        } 
        else {
            echo 0;
        }
}

}

