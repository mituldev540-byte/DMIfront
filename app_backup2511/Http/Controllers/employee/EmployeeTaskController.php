<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class EmployeeTaskController extends Controller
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

      $user_id=Auth::user()->id;
      
      $task = DB::table('tasks')->where('employeeid','=',$user_id)->orWhere('sendby','=',$user_id)->orderBy('priority', 'desc')->orderBy('duedate','desc')->get();
      
      $emp = DB::table('employees')->get();
      $emp1 = DB::table('employees')->get();
    
      return view('employee/tasks/task', compact(['task','emp','emp1']));
    }
    
    

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    
        $emp1 = DB::table('employees')->where('fname','!=','')->get();
        $insurancecompany = DB::table('insurancecompany')->where('company_name','!=','')->get();
        $agent = DB::table('agents')->where('fname','!=','')->get();
        $member = DB::table('customers')->where('fname','!=','')->get();
        return view('employee/tasks/create',compact(['emp1','insurancecompany','agent','member']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user_id=Auth::user()->id;
        $title= $request->title;
        $content= $request->description;
        $employeeid= $request->employee;
        $whone= $request->whone;
        $combinedValue = '';

        if ($request->whone == 'Insurance Company') {

            $combinedValue = $request->insurance_company;

        } elseif ($request->whone == 'Agent / Agency') {

            $combinedValue = $request->agent_agency;

        } elseif ($request->whone == 'Member') {

            $combinedValue = $request->member;

        }else if ($request->whone == 'Other') {

            $combinedValue = $request->othername; 
        }

        $priority= $request->priority;

        //$sendby -> sendby = $user_id;

        $duedate= $request->duedate;
        $status = '1';
        $etime = $request->etime;
        $creattiondate= $request->date;
        $day= $request->day;
        $time = $request->time;
        
        $returnValue = DB::table('tasks')
            ->insert([ 
                       'title' =>$title,
                       'content' =>$content,
                       //'admin_id' => Auth::user()->id,
                       'employeeid' =>$employeeid,
                       'whone' =>$whone,
                       'insurance_company' =>$combinedValue,
                       'priority' =>$priority,
                       'duedate' =>$duedate,
                        'sendby' => Auth::user()->id,
                       'status' => $status,
                       'etime' => $etime,
                       'creattiondate' =>$creattiondate,
                       'time' =>$time,
                       'day' =>$day,
                       
                ]);
        
        return redirect('employee/tasks')->with('success','Task Added Successfully');
    }

    
    public function edit($id)
    {   
        //echo $id;die;
         $returnValue = DB::table('tasks')->where('id', '=', $id)
            ->update([ 
                       'checked' =>0,
                ]); 
        
        $task = DB::table('tasks')->where('id','=',$id)->first();
        $emp1 = DB::table('employees')->where('fname','!=','')->get();
        $insurancecompany = DB::table('insurancecompany')->where('company_name','!=','')->get();
        $agent = DB::table('agents')->where('fname','!=','')->get();
        $member = DB::table('customers')->where('fname','!=','')->get();

        return View('employee.tasks.edit',compact(['task','emp1','insurancecompany','agent','member']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Model\State  $state
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)

    {

    //dd($request->all());
        $title= $request->title;

        $content= $request->description;

        $employeeid= $request->employee;

        $whone= $request->whone;

         $combinedValue = '';

        if ($request->whone == 'Insurance Company') {

            $combinedValue = $request->insurance_company;

        } elseif ($request->whone == 'Agent / Agency') {

            $combinedValue = $request->agent_agency;

        } elseif ($request->whone == 'Member') {

            $combinedValue = $request->member; 

        }else if ($request->whone == 'Other') {

            $combinedValue = $request->othername; 

            }

        $othername= $request->othername;

        $priority= $request->priority;

        $duedate= $request->duedate;

        $status= $request->status;

        $creattiondate= $request->date;

        $day= $request->day;

        $time = $request->time;

        

        $returnValue = DB::table('tasks')->where('id', '=', $id)

            ->update([ 

                       'title' =>$title,

                       'content' =>$content,

                       'employeeid' =>$employeeid,

                       'status' =>$status,

                       'etime' =>$request->etime,

                       'insurance_company' =>$combinedValue,

                       'whone' =>$whone,

                       'othername' =>$othername,

                       'priority' =>$priority,

                       'duedate' =>$duedate,

                       'creattiondate' =>$creattiondate,

                       'time' =>$time,

                       'day' =>$day,

                       

                ]);     
        
        return redirect('employee/tasks')->with('success','Task Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Model\State  $state
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$id)
    {
        //echo $id;die;
        DB::table('tasks')->where('id',$id)->delete();
        return redirect('employee/tasks')->with('success','Task Deleted Successfully');
    }
}
