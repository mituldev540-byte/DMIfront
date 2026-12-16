<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\customer;

class AdminHowtodoController extends Controller
{
     public function __construct()
    {
      $this->middleware('auth');
    }  
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        $howtodo=DB::table('howtodos_steps')->where('noteid','=',null)->orwhere('noteid','=','')->get(); 
        $howtodo1 =DB::table('howtodos_steps')->get(); 
        $homecontent = DB::table('howtodos')->orderby('howtodoid','asc')->get(); 
        return view('Mohan-BA-Admin/howtodo/howtodo', compact(['howtodo','homecontent','howtodo1']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {  
       return view('Mohan-BA-Admin/howtodo/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    $subject = $request->subject;
    $website = $request->website;
    $telephone = $request->telephone;
    $software = $request->software;
    $view_access_ee_user = $request->view_access_ee_user;
    $access_for_client = $request->access_for_client;
    $access_for_client_employee = $request->access_for_client_employee;
    $finalstep = $request->finalstep;
    $howtodoid = $request->howtodoids . '' . $request->howtodoid;
    $created_at = now();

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
            $copy = $file->getClientOriginalName();

            s3_upload(
                $file,
                'internal/adminupload',
                's3',
                $copy
            );

        } elseif ($request->has('filename')) {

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

            DB::table('howtodos_steps')
                ->where('id', $noteid1)
                ->update([
                    'steps' => $note1,
                    'howtodo_id' => $howto,
                    'filename' => $filename,
                ]);
        }
    }

    return redirect()
        ->route('howtodo.index')
        ->with('success', 'How To Do Added Successfully');
}


private function generateHowToDoPDF($request)
{
    $subject = $request->subject;
    $website = $request->website;
    $software = $request->software;
    $telephone = $request->telephone;
    $steps = $request->step;

    require_once base_path('storage/app/public/libs/fdpf/fpdf.php');

    $pdf = new \FPDF();
    $pdf->AddPage();

    // Safe Logo loading to prevent FPDF error if image is missing or corrupted
    try {
        if (Storage::disk('s3')->exists('public_main/frontcss/images/logo.png')) {
            $logoContent = Storage::disk('s3')->get('public_main/frontcss/images/logo.png');
            $logoPath = tempnam(sys_get_temp_dir(), 'logo_') . '.png';
            file_put_contents($logoPath, $logoContent);

            if (file_exists($logoPath) && filesize($logoPath) > 0) {
                $pdf->Image($logoPath, 80, 10, 50);
            }
            @unlink($logoPath);
        }
    } catch (\Exception $e) {
        // Ignore logo error and continue generating PDF without crashing
    }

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

    // Steps
    if (is_array($steps)) {
        foreach ($steps as $index => $step) {
            $pdf->MultiCell(0, 8, 'Step' . ($index + 1) . ': ' . $step, 0, 'C');
        }        
    } else {
        $pdf->MultiCell(0, 8, $steps, 0, 'C');
    }
    
    $pdfFilename = time() . '_howtodo.pdf';
    s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

    return $pdfFilename;
}


public function gethowtododocument(Request $request)
    {
        $data = DB::table('howtodos_steps')->where('id', '=',$request->id)->take(10000)->first();
        if (!$data->photo) {
            $data = "File not Uploaded";
            return response()->json($data);
        } else {
            return response()->json($data);
        }
    }

    public function howtodo11delete($id)
    {      
            DB::table('howtodos_steps')->where('id', '=',$id)->delete();
            return redirect()->back()->with('success','Record Deleted Successfully');        
    } 

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $homecontent = DB::table('howtodos')->where('id',$id)->first(); 
        $howtodo=DB::table('howtodos_steps')->where('howtodo_id','=',$id)->get();
        $howtodo1=DB::table('howtodos_steps')->where('howtodo_id','=',$id)->get();
        
        return view('Mohan-BA-Admin.howtodo.edit',compact(['homecontent','howtodo','howtodo1']));
    }

     public function update(Request $request, $id)
{
    $finalstep = isset($request->finalstep) && $request->finalstep != '' ? $request->finalstep: 0;

    $access_for_employee = isset($request->view_access_ee_user) && $request->view_access_ee_user != '' ? 1 : 0;
    $access_for_client = isset($request->access_for_client) && $request->access_for_client != '' ? 1 : 0;
    $access_for_client_employee = isset($request->access_for_client_employee) && $request->access_for_client_employee != '' ? 1 : 0;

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

    $noteid = $request->stepid;    
    $noteid2 = $request->noteid;    
    $adminnotes = $request->step;   
    $filename = $request->filename;

    $k = 0;
    foreach ($adminnotes as $notess) {
        $copy = null;

        if ($request->hasFile("photo.$k")) {

            $file = $request->file("photo.$k");
            $copy = $file->getClientOriginalName();

            s3_upload($file, 'internal/adminupload', 's3', $copy);

        } elseif ($request->has('filename')) {

            $pdfFilename = $this->generateHowToDoupdatePDF($request);
            $copy = $pdfFilename;

        }

        $noteid1 = $noteid[$k] ?? null;        
        $note1 = $adminnotes[$k];              
        $noteid3 = $noteid2[$k];               
        $img = $copy;                          
        $filename = $filename;
        
        if (empty($noteid1)) {
            DB::table('howtodos_steps')->insert([
                'steps' => $note1,
                'howtodo_id' => $id,
                'noteid' => $noteid3,
                'photo' => $img,
                'filename' => $filename,
            ]);
        } else {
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

    return redirect()->route('howtodo.index')->with('success', 'Successfully updated How To Do');
}


private function generateHowToDoupdatePDF($request)
{
    $subject = $request->subject;
    $website = $request->website;
    $software = $request->software;
    $telephone = $request->telephone;
    $steps = $request->step;

    require_once base_path('storage/app/public/libs/fdpf/fpdf.php');

    $pdf = new \FPDF();
    $pdf->AddPage();

    // Safe Logo loading to prevent FPDF error
    try {
        if (Storage::disk('s3')->exists('public_main/frontcss/images/logo.png')) {
            $logoContent = Storage::disk('s3')->get('public_main/frontcss/images/logo.png');
            $logoPath = tempnam(sys_get_temp_dir(), 'logo_') . '.png';
            file_put_contents($logoPath, $logoContent);

            if (file_exists($logoPath) && filesize($logoPath) > 0) {
                $pdf->Image($logoPath, 80, 10, 50);
            }
            @unlink($logoPath);
        }
    } catch (\Exception $e) {
        // Ignore logo error
    }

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
    s3_upload($pdf->Output('S'), 'internal/adminupload', 's3', $pdfFilename);

    return $pdfFilename;
}

    public function destroy($id)
    {
        DB::table('howtodos')->where('id', '=',$id)->delete();
        return redirect()->back()->with('error','Successfully Deleted How To Do'); 
    }

    public function howtodo_add_form(Request $request) {
            $user = DB::table('howtodos')->where('howtodoid', $request->filename)->count();          
         if($user > 0) {
                echo 1;
         } 
         else {
                echo 0;
         }
    }
}