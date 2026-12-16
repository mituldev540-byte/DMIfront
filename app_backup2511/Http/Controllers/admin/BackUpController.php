<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Models\Howtodo;
use App\Models\Employee;
use App\employees\Fscemployee;
use Illuminate\Support\Facades\DB;
use App\Models\Logo;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
class BackUpController extends Controller
{
   
    public function __construct()
    {
        //$this->middleware('auth:admin');
    }
    public function index()
    {
        $backups = DB::table('tab_backup')->orderby('how_to_do','asc')->get();
        return view('Mohan-BA-Admin/backup/index',compact('backups'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Mohan-BA-Admin/backup/create');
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
        $periodbackup= $request->periodbackup;
        $nextbackupdate= $request->nextbackupdate;
        $how_to_do= $request->how_to_do;
        $nextbackupdata=date('Y-m-d', strtotime($nextbackupdate));
        $created=date('Y-m-d');

  
        $Reference = DB::table('tab_backup')->insert([
                    'subject'        => $subject,
                    'period'         => $periodbackup,
                    'nextbackupdate' => $nextbackupdata,
                    'how_to_do'      => $how_to_do,
                    'created_at'     => $created,
                ]);

        return redirect()->route('backup.index')->with('success','Successfully insert Backup');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $Referances = DB::table('tab_backup')->where('id',$id)->first(); 
        //$notes = DB::table('schedulesetup_notes')->where('she_setup_id','=',$id)->get();
        return View('Mohan-BA-Admin.backup.edit',compact(['Referances']));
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

        $subject= $request->subject;
        $periodbackup= $request->periodbackup;
        $nextbackupdate= $request->nextbackupdate;
        $how_to_do= $request->how_to_do;
        $nextbackupdata=date('Y-m-d', strtotime($nextbackupdate));
        $created=date('Y-m-d');

        $returnValue = DB::table('tab_backup')->where('id', '=', $id)
                ->update([ 
                      'subject' =>$subject,
                      'period' =>$periodbackup,
                      'nextbackupdate' =>$nextbackupdata,
                      'how_to_do' =>$how_to_do,
                       'created_at' =>$created,
                     
                      

                ]);
    
        return redirect()->route('backup.index')->with('success','Successfully update Backup');               
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('tab_backup')->where('id', '=',$id)->delete();
        return redirect()->back()->with('error','Successfully Deleted Backup'); 
    }
}