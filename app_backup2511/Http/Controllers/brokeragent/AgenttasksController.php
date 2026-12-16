<?php
namespace App\Http\Controllers\brokeragent;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\User;

use App\customer\customerprofile;

use App\Models\quote_admin;

use Auth;
use DB;



class AgenttasksController extends Controller

{
      /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->middleware('auth:agent');
    }

    public function index()

    {

      $task = DB::table('tasks')->orderBy('priority', 'desc')->orderBy('duedate','desc')->get();

      //print_r($task);die;

      $emp = DB::table('employees')->get();

      $emp1 = DB::table('employees')->get();

      //$logo = Logo::where('id','=',1)->first();

    

      return view('broker-agent/agenttask/admintask', compact(['task','emp','emp1']));

    }

    

    public function create()

    {

        $emp1 = DB::table('employees')->where('fname','!=','')->get();

        $insurancecompany = DB::table('insurancecompany')->where('company_name','!=','')->get();
        $agent = DB::table('agents')->where('fname','!=','')->get();
        $member = DB::table('customers')->where('fname','!=','')->get();

        return view('broker-agent/agenttask/create',compact(['emp1','insurancecompany','agent','member']));

    }

    

    public function store(Request $request)

    {

        $title= $request->title;

        $content= $request->description;

        $admin_id= $request->admin_id;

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

        $duedate= $request->duedate;

        //$work_status= 'Send';
        $status= '1';

        $creattiondate= $request->date;

        $day= $request->day;

        $time = $request->time;

        $returnValue = DB::table('tasks')

            ->insert([ 

                       'title' =>$title,

                       'content' =>$content,

                       'admin_id' => Auth::user()->id,

                       'employeeid' =>$employeeid,

                       'status' => $status,

                       'etime' => $request->etime,

                       'whone' =>$whone,

                       'insurance_company' =>$combinedValue,

                       'priority' =>$priority,

                       'duedate' =>$duedate,

                       'creattiondate' =>$creattiondate,

                       'time' =>$time,

                       'day' =>$day,

                       

                ]);

        

        return redirect('broker-agent/agenttask')->with('success','Task Added Successfully');

    }



    

    public function edit($id)

    {   
        
        $task = DB::table('tasks')->where('id','=',$id)->first();
        $emp1 = DB::table('employees')->where('fname','!=','')->get();
        $insurancecompany = DB::table('insurancecompany')->where('company_name','!=','')->get();
        $agent = DB::table('agents')->where('fname','!=','')->get();
        $member = DB::table('customers')->where('fname','!=','')->get();
        return View('broker-agent.agenttask.edit',compact(['task','emp1','insurancecompany','agent','member']));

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

        $title= $request->title;

        $content= $request->description;

       // $admin_id= $request->admin_id;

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

        
       


        /* $insurance_company= $request->insurance_company;

        $agent_agency= $request->agent_agency;

        $member= $request->member; */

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

                      /*  'agent_agency' =>$request->agent_agency,

                       'member' =>$member, */

                       'whone' =>$whone,

                       'othername' =>$othername,

                       'priority' =>$priority,

                       'duedate' =>$duedate,

                       'creattiondate' =>$creattiondate,

                       'time' =>$time,

                       'day' =>$day,

                ]); 

        
                
        return redirect('broker-agent/agenttask')->with('success','Task Updated Successfully');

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

        return redirect('broker-agent/agenttask')->with('success','Task Deleted Successfully');

    }

    

}

