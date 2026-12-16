<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Models\Howtodo;
use App\Models\Employee;
use App\employees\Fscemployee;
use Illuminate\Support\Facades\DB;
use App\Models\Logo;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
class CronJobController extends Controller
{
   
    public function __construct()
    {
        $this->middleware('auth:employee');
    }
    public function index()
    {
        $cronjobs = DB::table('tbl_cronjob')->get();
        return view('employee/cronjob/index',compact('cronjobs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('employee/cronjob/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $name= $request->name;
        $run_time= $request->run_time;
        $path= $request->path;
        $regarding= $request->regarding;
        $created=date('Y-m-d');

  
        $Referance = DB::table('tbl_cronjob')->insert([
                    'name'      => $name,
                    'run_time'  => $run_time,
                    'path'      => $path,
                    'regarding' => $regarding,
                    'created'   => $created,
                ]);
        return redirect()->route('empcronjob.index')->with('success','Successfully insert Cron job');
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
        $cronjob = DB::table('tbl_cronjob')->where('id',$id)->first(); 
        //$notes = DB::table('schedulesetup_notes')->where('she_setup_id','=',$id)->get();
        return View('employee.cronjob.edit',compact(['cronjob']));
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

        $name= $request->name;
        $run_time= $request->run_time;
        $path= $request->path;
        $regarding= $request->regarding;
        $created=date('Y-m-d');

        $returnValue = DB::table('tbl_cronjob')->where('id', '=', $id)
                                               ->update([ 
                                                        'name' =>$name,
                                                        'run_time' =>$run_time,
                                                        'path' =>$path,
                                                        'regarding' =>$regarding,
                                                        'created' =>$created
                                                        ]);

        return redirect()->route('empcronjob.index')->with('success','Successfully update Cronjob');               
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('tbl_cronjob')->where('id', '=',$id)->delete();
        return redirect()->back()->with('error','Successfully Deleted Ctronjob'); 
    }
}