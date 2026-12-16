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
class BendemailsetupController extends Controller
{
   
    public function __construct()
    {
        $this->middleware('auth:employee');
    }
    public function index()
    {
        $alllistcronjob = DB::table('tbl_bandemail')->get();
        
        return view('employee/bendemailsetup/index',compact(['alllistcronjob']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('employee/bendemailsetup/create');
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
        $created=date('Y-m-d');

  
        $Referance = DB::table('tbl_bandemail')->insert([
                'name'       => $name,
                'created_at' => $created,
                'updated_at' => $created,
            ]);
        return redirect()->route('empBendemailsetup.index')->with('success','Successfully insert Bend email setup');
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
        $Referances = DB::table('tbl_bandemail')->where('id',$id)->first(); 
        //$notes = DB::table('schedulesetup_notes')->where('she_setup_id','=',$id)->get();
        return View('employee.bendemailsetup.edit',compact(['Referances']));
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

        $subject= $request->name;
       
        $created=date('Y-m-d');

        $returnValue = DB::table('tbl_bandemail')->where('id', '=', $id)
                ->update([ 
                      'name' =>$subject,
                      'updated_at' =>$created,
                ]);
    
        return redirect()->route('empBendemailsetup.index')->with('success','Successfully update Bend email setup');               
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('tbl_bandemail')->where('id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Bend email setup'); 
    }
}