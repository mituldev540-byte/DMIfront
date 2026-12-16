<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\DB;
 
use Illuminate\Support\Facades\Auth;



class AdmintasksController extends Controller

{

    public function index()
    {

      $task = DB::table('tasks')->orderBy('priority', 'desc')->orderBy('duedate','desc')->get();

      //print_r($task);die;

   
  


      $emp = DB::table('employees')->get();

      $emp1 = DB::table('employees')->get();

      //$logo = Logo::where('id','=',1)->first();

    

      return view('Mohan-BA-Admin/admintask/admintask', compact(['task','emp','emp1']));

    }

    

    public function create()

    {

       // $emp = Fscemployee::All();

        //$emp1 = Employee::where('check','=',1)->where('status','=',1)->orderBy('firstName', 'asc')->get();

       

       // $task = DB::table('tasks')->where('id','=',$id)->first();

        $emp1 = DB::table('employees')->where('fname','!=','')->get();

        $insurancecompany = DB::table('insurancecompany')->where('company_name','!=','')->get();
        $agent = DB::table('agents')->where('fname','!=','')->get();
        $member = DB::table('customers')->where('fname','!=','')->get();

        //$customer = Commonregister::where('status','=','Active')->get();

        return view('Mohan-BA-Admin/admintask/create',compact(['emp1','insurancecompany','agent','member']));

    }

    

    public function store(Request $request)

    {
        //dd($request->all());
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

        
        //$othername= $request->othername;
        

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

                       //'work_status' => $work_status,

                       'status' => $status,

                       'etime' => $request->etime,

                       'whone' =>$whone,

                       'insurance_company' =>$combinedValue,

                       /* 'agent_agency' =>$agent_agency,

                       'member' =>$member, */

                       //'othername' =>$othername,

                       'priority' =>$priority,

                       'duedate' =>$duedate,

                       'creattiondate' =>$creattiondate,

                       'time' =>$time,

                       'day' =>$day,

                       

                ]);

        

        return redirect('Ganesh-Admin/admintask')->with('success','Task Added Successfully');

    }



    

    public function edit($id)

    {   

        

        $task = DB::table('tasks')->where('id','=',$id)->first();

        // $emp1 = DB::table('employees')->where('check','=',1)->where('status','=',1)->orderBy('firstName', 'asc')->get();

        $emp1 = DB::table('employees')->where('fname','!=','')->get();
        $insurancecompany = DB::table('insurancecompany')->where('company_name','!=','')->get();
        $agent = DB::table('agents')->where('fname','!=','')->get();
        $member = DB::table('customers')->where('fname','!=','')->get();

        //$customer = DB::table('commonregisters')->get();

        // echo "<pre>";

        // print_r($customer);die;

        return View('Mohan-BA-Admin.admintask.edit',compact(['task','emp1','insurancecompany','agent','member']));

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

        

        return redirect('Ganesh-Admin/admintask')->with('success','Task Updated Successfully');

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

        return redirect('Ganesh-Admin/admintask')->with('success','Task Deleted Successfully');

    }

    

}

