<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use View;
use Validator;
use Redirect;
use Session;
use Illuminate\Support\Facades\DB;
 
use Illuminate\Support\Facades\Auth;

class LeaveappController extends Controller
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
        $leavedata = DB::table('leaves')->select('leaves.*','employees.fname','employees.lname')->join('employees', 'employees.id', '=', 'leaves.emp_id')->get();    
        return view('Mohan-BA-Admin.leave.leave',compact(['leavedata']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    { 
       return view('Mohan-BA-Admin.leave.create');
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
        
        return redirect('Ganesh-Admin/leave')->with('success','Success fully add Leave');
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
        $leaves = DB::table('leaves')->where('id',$id)->first(); 
        return view('Mohan-BA-Admin.leave.edit',compact(['leaves']));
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
            'status' =>'required',
        ]);
         
        $id=$request->id;
        $returnValue = DB::table('leaves')->where('id',$id)
        ->update([
                   'leavedate' => $request->leavedate,
                   'leavedays' => $request->leavedays,
                   'enddate' => $request->enddate,
                   'reason' =>$request->reason,
                   'status' =>$request->status,
            ]); 
        return redirect('Ganesh-Admin/leave')->with('success','Success fully update Leave');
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
        return redirect('Ganesh-Admin/leave')->with('error','Success fully delete Record');
        
    }
}
