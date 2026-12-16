<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\employee\Leave;

use App\admin\Employee;

use App\admin\Rules;

use Auth;

use DB;

use App\User;

use Illuminate\Support\Facades\Input;

class RulesController extends Controller

{

    public function __construct()

    {

        $this->middleware('auth:employee');

    }  

    public function index()

    {   

        $leave = Leave::All();

        $user_id  = Auth::user()->user_id;

        $employee = Employee::where('id',$user_id)->first();

        $rules = Rules::where('employee_id','=',$employee->id)->get();

        return view('employee/rules/rules',compact(['rules','employee']));

    }

    public function create()

    { 

        $user_id  = Auth::user()->user_id;

        $employee = Employee::where('id',$user_id)->first();

        return view('fscemployee/leave/create',compact(['employee']));

    }

    public function store(Request $request)

    {

      $this->validate($request,[

        'start_date' =>'required',

        'total_days' =>'required',

    ]);

      $branch  = new Leave;

      $branch->start_date = $request->start_date;

      $branch->total_days = $request->total_days;

      $branch->end_date = $request->end_date;

      $branch->leave_reason = $request->leave_reason;

      $branch->employee_id = $request->employee_id;

      $branch->creation_date = date('Y-m-d');

      $branch->save();

      return redirect('fscemployee/leave')->with('success','Success fully add Leave');

  }

    public function show($id)

    {

    }

    public function edit($id)

    {

       $user_id  = Auth::user()->user_id;

       $employee = Employee::where('id',$user_id)->first(); 

       $homecontent = Rules::where('id',$id)->first(); 

       $howtodos = DB::table('howtodos')->get();

       return view('employee.rules.edit',compact(['homecontent','employee','howtodos']));

   }

    public function update(Request $request, $id)

    {

      $this->validate($request,[

      ]);

      $position = Rules::find($id);

      $position->status= $request->checked;

      if($request->checked==2){

        $position->rulesdate= $request->rulesdate;

    }    

    $position->update();

    return redirect('employee/employeeprofile?tab=10')->with('success','Success fully update Data');

}

public function allrulesupdate(Request $request, $id)

{

$checkrulesexist = DB::table('rules_employee_details')->where('emp_usr_id','=',$request->empid)->where('rules_id','=',$id)->count();

 $rulesdate='';

 if($request->checked==2){

    $rulesdate= $request->rulesdate;

}

if($checkrulesexist>0)

{

    $returnValue = DB::table('rules_employee_details')->where('emp_usr_id','=',$request->empid)->where('rules_id','=',$id)

->update([ 

    'checkstatus' =>$request->checked,

    'checkdate' =>$rulesdate,   

]);

}

else

{

    $ids = DB::table('rules_employee_details')->insertGetId(array(

    'emp_usr_id' =>$request->empid,

    'checkdate' =>$rulesdate,

    'checkstatus' =>$request->checked,

    'rules_id' =>$id,

    'created_by' =>$request->empid,

    'flag' =>0,

));

}

return redirect('employee/employeeprofile?tab=10')->with('success','Success fully update Rules');

}

    public function destroy($id)

    {

        Branch::where('id',$id)->delete();

        return redirect(route('addressbook.index'));

    }

}

