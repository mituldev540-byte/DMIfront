<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Model\Howtodo;
use App\Model\Employee;
use App\employees\Fscemployee;
use Illuminate\Support\Facades\DB;
use App\Model\Logo;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
class StartdateController extends Controller
{
   
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        
        return view('Mohan-BA-Admin/startdate/index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Mohan-BA-Admin/startdate/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $servicename= $request->servicename;
        $month= $request->month;
        $year= $request->year;
        $Period= $request->Period;
        

  
       $Referance = DB::table('tab_startdate')->insert([
                    'servicename' => $servicename,
                    'month'       => $month,
                    'year'        => $year,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                    'Period'      => $Period,
                ]);
        return redirect()->route('startdate.index')->with('success','Successfully insert Record');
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
        $Referances = DB::table('tab_startdate')->where('id',$id)->first(); 
        //$notes = DB::table('schedulesetup_notes')->where('she_setup_id','=',$id)->get();
        return View('Mohan-BA-Admin.startdate.edit',compact(['Referances']));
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

        $servicename= $request->servicename;
        $month= $request->month;
        $year= $request->year;        
        $Period= $request->Period;

        $returnValue = DB::table('tab_startdate')->where('id', '=', $id)
                ->update([ 
                      'servicename' =>$servicename,
                      'month' =>$month,
                      'year' =>$year,
                      'Period'=>$Period,
                ]);
    
        return redirect()->route('startdate.index')->with('success','Successfully update Record');               
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('tab_startdate')->where('id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Record'); 
    }
}