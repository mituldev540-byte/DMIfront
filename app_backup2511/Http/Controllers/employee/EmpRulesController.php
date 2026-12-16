<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Rules;
use App\Models\employee_admin;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;

class EmpRulesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
      $this->middleware('auth:employee');
    }
    public function index()
    {
        $employee = employee_admin::where('type','=','employee')->get(); 
        $homecontent =DB::table('rules')->orderby('type','desc')->orderby('created_at','desc')->get();
        return view('employee/emprules/rules', compact(['homecontent','employee']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        /* $employee = employee_admin::where('type','=','employee')->get();  */
        $typeofser = DB::table('typeofser')->get();
        $howtodos = DB::table('howtodos')->get();
        $employee = DB::table('employees as t1')->select('t1.*','t2.id as ids','t2.team as teams')
           ->join('teams as t2', function($join){ $join->on('t2.id', '=','t1.team');})
           ->where('t1.check','=','1')->where('t1.status','=','1')
           ->get();
        return view('employee/emprules/create', compact(['employee','howtodos','typeofser']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    { 
        $user_id = Auth::user()->id;
        $this->validate($request,[
            'rules' =>'required','type' =>'required','title' =>'required',
                     
        ]);
        $position = new Rules;
        $position->rules= $request->rules;
        $position->type= $request->type;
        $position->day = $request->day;
        $position->date = $request->date;
        $position->time = $request->time;
        $position->typeofservice = $request->typeofservice;
        $position->respon_type= $request->respon_type;
        $position->usertype= $request->usertype;
        $position->howmany_time= $request->howmany_time;
        $position->choose_date= $request->choose_date;
        $position->choose_day1= $request->choose_day1;
        $position->choose_day2= $request->choose_day2;
        $position->choose_day3= $request->choose_day3;
        $position->choose_day4= $request->choose_day4;
        $position->choose_day5= $request->choose_day5;
        $position->choose_day6= $request->choose_day6;
        $position->choose_day7= $request->choose_day7;
        $position->title= $request->title;
        $position->howtodo_id= $request->howtodo_id;
        $position->employee_id= $request->employee_id;
        $position->created_by= $user_id;

        if($position->howmany_time != ''){

            $position->choose_time = implode(',', $request->choose_time);
            $position->choose_ampm = implode(',', $request->choose_ampm);
            $position->choose_sec = implode(',', $request->choose_sec);
            }

            
        $position->save();
        if($request->type == 'Rules'){
        $employee = Employee::findOrFail($request->employee_id);
        $employee->msgrule = 1;
        $employee->save();
        }
        if($request->type=='Rules')
        {
            DB::table('employees')
                ->where('id', $employeeId)
                ->update([
                    'rule_status' => 1,
                    'rulesdate' => '',
                ]);
        }

        if ($request->respon_type == "General") {
            DB::table('general_step')->insert([
                'resp_id' => $position->id,        // Ensure $position is defined and has an 'id' property
                'description' => $request->rules, // Ensure $request->rules contains valid data
            ]);
        }

     
        return redirect('employee/employeerules')->with('success','Add Rules Successfully');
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
        
        $typeofser = DB::table('typeofser')->get();
        $homecontent = Rules::where('id',$id)->first(); 
        $employee = DB::table('employees as t1')->select('t1.*','t2.id as ids','t2.team as teams')
        ->join('teams as t2', function($join){ $join->on('t2.id', '=','t1.team');})
        ->where('t1.check','=','1')->where('t1.status','=','1')
        ->get();

        
        $howtodos = DB::table('howtodos')->get();
        return view('employee.emprules.edit',compact(['homecontent','employee','howtodos','typeofser']));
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
            'rules' =>'required',
             'type' =>'required',             
        ]);

        $position = Rules::find($id);
        $position->rules= $request->rules;
        $position->type= $request->type;
        $position->title= $request->title;
        $position->day = $request->day;
        $position->date = $request->date;
        $position->time = $request->time;
        $position->usertype= $request->usertype;
        $position->typeofservice = $request->typeofservice;
        $position->respon_type= $request->respon_type;
        $position->howmany_time= $request->howmany_time;
        $position->choose_date= $request->choose_date;
        $position->employee_id= $request->employee_id;
        $position->choose_day1= $request->choose_day1;
        $position->choose_day2= $request->choose_day2;
        $position->choose_day3= $request->choose_day3;
        $position->choose_day4= $request->choose_day4;
        $position->choose_day5= $request->choose_day5;
        $position->choose_day6= $request->choose_day6;
        $position->choose_day7= $request->choose_day7;
        $position->howtodo_id= $request->howtodo_id;
        $position->update_count += 1;

        if($position->howmany_time != ''){

            $position->choose_time = implode(',', $request->choose_time);
            $position->choose_ampm = implode(',', $request->choose_ampm);
            $position->choose_sec = implode(',', $request->choose_sec);
            }

        $position->save();

        $employee = Employee::find($request->employee_id);

        if ($employee) {
            $employee->msgrule = 1;
            $employee->save();  

            return redirect('employee/employeerules')->with('success', 'Update Rules Successfully');
        } else {
            return redirect('employee/employeerules')->with('error', 'Employee not found.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Rules::where('id',$id)->delete();
        return redirect(route('employeerules.index'))->with('error','Deleted Rules Successfully');
    }

    public function getusertypeemp(Request $request)
    {
        if($request->id != 'All')
        {
            if($request->id == 'DomyInsurance Employee')
            {
                $emp='employee';
            }
            else if($request->id == 'DomyInsurance User')
            {
                $emp='user';
            }
            $data = DB::table('employees as t1')->select('t1.*','t2.id as ids','t2.team as teams')
               ->leftJoin('teams as t2', function($join){ $join->on('t2.id', '=','t1.team');})
               ->where('t1.status','=','1')->where('t1.check','=','1')->where('type',$emp)
               ->orderby('fname','asc')->take(1000)->get();
        }
        else
        {   
            $data = DB::table('employees as t1')->select('t1.*','t2.id as ids','t2.team as teams')
               ->leftJoin('teams as t2', function($join){ $join->on('t2.id', '=','t1.team');})
               ->where('t1.status','=','1')->where('t1.check','=','1')->whereIn('type',['employee','user'])
               ->orderby('fname','asc')->take(1000)->get();
        }
        return response()->json($data);  
    }

    public function isconfirm(Request $request)
    {
        $data= DB::table('rules')->where('id', $request->id)->update(array('isconfirm' => 1));
        return response()->json($data);  
    }
    
    public function responsibilityperson()
    {   
        $employee = Employee::where('type','=','employee')->get(); 
        $homecontent = Rules::orderBy('created_at', 'DESC')->get();
        return view('employee/emprules/responsibilityperson', compact(['homecontent','employee']));
    }

    public function addrtype(Request $request)
    { 
        // Insert the record into the database
        $titleadd = $request->input('type');
        $lastInsertedId = DB::table('responsibility_type')->insertGetId(['type' => $titleadd]);

        // Respond with a JSON indicating success
        return response()->json(['status' => 'success','id'=>$lastInsertedId]);
    }
    public function updatertype(Request $request)
    {
        $update_typeid = $request->input('update_typeid');
        $update_types = $request->input('update_types');

        // Update the record in the database
        $affected = DB::table('responsibility_type')
                    ->where('id', $update_typeid)
                    ->update(['type' => $update_types]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function deletertype(Request $request)
    {
        $Id = $request->input('id');

        // Delete the record from the database
        $deleted = DB::table('responsibility_type')->where('id', $Id)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function addgeneral(Request $request)
    { 
        
        $name = $request->input('name');
        $respid = $request->input('respid');
        $lastInsertedId = DB::table('general_step')->insertGetId(['description' => $name,
                                                                   'resp_id' => $respid]);

        // Respond with a JSON indicating success
        return response()->json(['status' => 'success','id'=>$lastInsertedId]);
    }
    public function deletegeneral(Request $request)
    {
        $Id = $request->input('id');

        // Delete the record from the database
        $deleted = DB::table('general_step')->where('id', $Id)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
}
