<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Model\Howtodo;
use App\Model\Employee;
use App\employees\Fscemployee;
use Illuminate\Support\Facades\DB;
use App\Model\Logo;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
class TimelogoutController extends Controller
{
   
    public function __construct()
    {
        //$this->middleware('auth:admin');
    }
    public function index()
    {
        $alllistcronjob = DB::table('Timer_Log_out')->get();
        
        return view('Mohan-BA-Admin/timerLogout/index',compact(['alllistcronjob']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Mohan-BA-Admin/timerLogout/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $subject= $request->type;
        $periodbackup= $request->time;
        $created=date('Y-m-d');

  
        $Reference = DB::table('Timer_Log_out')->insert([
                'type'       => $subject,
                'time'       => $periodbackup,
                'created_at' => $created,
                'updated_at' => $created,
            ]);
        return redirect()->route('Timelogout.index')->with('success','Successfully insert Timer Log out');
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
        $Referances = DB::table('Timer_Log_out')->where('id',$id)->first(); 
        //$notes = DB::table('schedulesetup_notes')->where('she_setup_id','=',$id)->get();
        return View('Mohan-BA-Admin.timerLogout.edit',compact(['Referances']));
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

        $subject= $request->time;
       
        $created=date('Y-m-d');

        $returnValue = DB::table('Timer_Log_out')->where('id', '=', $id)
                ->update([ 
                      'time' =>$subject,
                      'updated_at' =>$created,
                ]);
    
        return redirect()->route('Timelogout.index')->with('success','Successfully update Timer Log out');               
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('Timer_Log_out')->where('id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Timer Log out'); 
    }
}