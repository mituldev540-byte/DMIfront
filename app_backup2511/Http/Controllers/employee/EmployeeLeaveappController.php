<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeLeaveappController extends Controller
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
        $id=Auth::user()->id;
        /* $leavedata = DB::table('leaves')->where('emp_id',$id)->get(); */  
        $leavedata = DB::table('leaves')->get();  
        return view('employee/leaveapp/leaveapp',compact(['leavedata']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    { 
       return view('employee/leaveapp/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'leavedate' =>'required',
            'leavedays' =>'required',
            'reason' =>'required',
        ]);
         
        $id=Auth::user()->id;
        $returnValue = DB::table('leaves')
        ->insert([
                   'emp_id' =>$id,
                   'leavedate' => $request->leavedate,
                   'leavedays' => $request->leavedays,
                   'enddate' => $request->enddate,
                   'reason' =>$request->reason,
            ]);
        
        return redirect('employee/leaveapp')->with('success','Success fully add Leave');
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
        //$id=Auth::user()->id;
        $leaves = DB::table('leaves')->where('id',$id)->first(); 
        return view('employee.leaveapp.edit',compact(['leaves']));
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
        $this->validate($request,[
            'leavedate' =>'required',
            'leavedays' =>'required',
            'reason' =>'required',
        ]);
         
        $id=$request->id;
        $returnValue = DB::table('leaves')->where('id',$id)
        ->update([
                   'leavedate' => $request->leavedate,
                   'leavedays' => $request->leavedays,
                   'enddate' => $request->enddate,
                   'reason' =>$request->reason,
            ]); 
        return redirect('employee/leaveapp')->with('success','Success fully update Leave');
    }
  

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('leaves')->where('id',$id)->delete();
        return redirect('employee/leaveapp')->with('error','Success fully delete Record');
        
    }
}
