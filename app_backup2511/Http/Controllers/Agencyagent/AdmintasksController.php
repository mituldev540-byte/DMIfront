<?php

namespace App\Http\Controllers\Agencyagent;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use Auth;

use DB;



class AdmintasksController extends Controller

{

    public function __construct()
    {
        $this->middleware('auth:agencyagent');
    }

    public function index()

    {

      $task = DB::table('tasks')->orderBy('work_status', 'asc')->get();

      //print_r($task);die;

      $emp = DB::table('employees')->get();

      $emp1 = DB::table('employees')->get();

      //$logo = Logo::where('id','=',1)->first();

    

      return view('Agencyagent/admintask/admintask', compact(['task','emp','emp1']));

    }

    

    public function create()

    {

       // $emp = Fscemployee::All();

        //$emp1 = Employee::where('check','=',1)->where('status','=',1)->orderBy('firstName', 'asc')->get();

       

       // $task = DB::table('tasks')->where('id','=',$id)->first();

        $emp1 = DB::table('employees')->where('fname','!=','')->get();

        //$customer = Commonregister::where('status','=','Active')->get();

        return view('Agencyagent/admintask/create',compact(['emp1']));

    }

    

    public function store(Request $request)

    {

        $title= $request->title;

        $content= $request->description;

       // $admin_id= $request->admin_id;

        $employeeid= $request->employee;

        //$whone= $request->whone;

        //$client= $request->client;

        //$othername= $request->othername;

        $priority= $request->priority;

        $duedate= $request->duedate;

        $creattiondate= $request->date;

        $day= $request->day;

        $time = $request->time;

        

        $returnValue = DB::table('tasks')

            ->insert([ 

                       'title' =>$title,

                       'content' =>$content,

                       'admin_id' => Auth::user()->id,

                       'employeeid' =>$employeeid,

                       'work_status' => $request->work_status,

                       //'whone' =>$whone,

                       //'othername' =>$othername,

                       'priority' =>$priority,

                       'duedate' =>$duedate,

                       'creattiondate' =>$creattiondate,

                       'time' =>$time,

                       'day' =>$day,

                       

                ]);

        

        return redirect('Agencyagent/agentadmintask')->with('success','Task Added Successfully');

    }



    

    public function edit($id)

    {   

        

        $task = DB::table('tasks')->where('id','=',$id)->first();

        // $emp1 = DB::table('employees')->where('check','=',1)->where('status','=',1)->orderBy('firstName', 'asc')->get();

        $emp1 = DB::table('employees')->where('fname','!=','')->get();

        //$customer = DB::table('commonregisters')->get();

        // echo "<pre>";

        // print_r($customer);die;

        return View('Agencyagent.admintask.edit',compact(['task','emp1']));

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

    //     $position = Task::find($id);

    //     $position->title= $request->title;

    //     $position->content= $request->description;

    //   // $position->admin_id= $request->admin_id;

    //     $position->employeeid= $request->employee;

    //     $position->whone= $request->whone;

    //     //$position->client= $request->client;

    //     $position->othername= $request->othername;

    //     $position->priority= $request->priority;

    //     $position->duedate= $request->duedate;

    //     $position->creattiondate= $request->date;

    //     $position->day= $request->day;

    //     $position->time = $request->time;

    //    $position->update();

      

        

        $title= $request->title;

        $content= $request->description;

       // $admin_id= $request->admin_id;

        $employeeid= $request->employee;

        //$whone= $request->whone;

        //$client= $request->client;

       // $othername= $request->othername;

        $priority= $request->priority;

        $duedate= $request->duedate;

        $creattiondate= $request->date;

        $day= $request->day;

        $time = $request->time;

        

        $returnValue = DB::table('tasks')->where('id', '=', $id)

            ->update([ 

                       'title' =>$title,

                       'content' =>$content,

                       'employeeid' =>$employeeid,

                       'work_status' =>$request->work_status,

                       //'othername' =>$othername,

                       'priority' =>$priority,

                       'duedate' =>$duedate,

                       'creattiondate' =>$creattiondate,

                       'time' =>$time,

                       'day' =>$day,

                       

                ]);     

        

        return redirect('Agencyagent/agentadmintask')->with('success','Task Updated Successfully');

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

        return redirect('Agencyagent/admintask')->with('success','Task Deleted Successfully');

    }
    public function agencyagentaddnotesrelateds(Request $request)

    {

        // echo "<pre>";

        // print_r($_REQUEST);die;
        

        $id=Auth::user()->id;

        $notedate=$request->notedate;

        $noteday=$request->noteday;

        $notetime=$request->notetime;

        $notetype_user='Member';

        if ($request->noteinsurancecompanyid != '') {

            $noteinsurancecompanyid = $request->noteinsurancecompanyid;

        } else {

            $noteinsurancecompanyid = null;

        }
        if($id!='')

        {

            $notecustomerid=$id;    

        }

        else

        {

            $notecustomerid=null;    

        }

        $noterelated=$request->noterelated;

        $notesrelatedcat=$request->notesrelatedcat;

        $notes=$request->notes;

        $returnValue = DB::table('notes_sheet')

        ->insert([ 

                   'creattiondate' => $notedate,

                   'noteday' => $noteday,

                   'notetime' =>$notetime,

                   'notetype_user' =>$notetype_user,

                   'notecustomerid' =>$notecustomerid,

                   'noterelated' =>$noterelated,

                   'notesrelatedcat' =>$notesrelatedcat,

                   'notes' =>$notes,

                 

            ]);     
        return redirect()->back()->with('success','Record Added Successfully');

    }
    public function agencyagentupdatenotesheet(Request $request)
    {
        $requestData = $request->all();
        $id=Auth::user()->id;
        $editNoteData['noterelated'] = $requestData['noterelated'];
        $editNoteData['notesrelatedcat'] = $requestData['notesrelatedcat'];
        $editNoteData['notes'] = $requestData['notes'];
         DB::table('notes_sheet')->where('id',$requestData['edit_notes_id'])->update($editNoteData);
         return redirect()->back()->with('success','Updated Data Successfully');
    }
    public function agencyagentdeletenotesheet($id)
    {
        DB::table('notes_sheet')->where('id',$id)->delete();
        return back()->with('error','Your Record Deleted Successfully');
    }
    public function agencyagentnotesrelateds(Request $request) {

        if (DB::table('notesrelateds')->where('notesrelated', '=', $request->newopt2)->exists()) {

        } else {

           $notesrelated = DB::table('notesrelateds')->insert([
                        'notesrelated' => $request->newopt2,
                        'updated_at'   => date('Y-m-d H:i:s'),
                        'created_at'   => date('Y-m-d H:i:s'),
                    ]);
            if ($notesrelated) {

                return response()->json([

                            'status' => 'success',

                            'newopt2' => $request->newopt2]);

            } else {

                return response()->json([

                            'status' => 'error']);

            }

        }

    }
    public function Agencyagentminusnotes(Request $request) {

        $notes_sheet=DB::table('notes_sheet')->get();
        $notesRelated1 = DB::table('notesrelateds')->get();

        return view('customers.layouts.minus_notes_model')->with(['notesRelated1' => $notesRelated1,'notes_sheet'=>$notes_sheet]);

       
    }
    public function Agencyagentupdatearalatednamesnote(Request $request)
     {
        $requestData = $request->all();
        $editNoteData = [];
        $editNoteData['id'] = $requestData['id'];
        $editNoteData['notesrelated'] = $requestData['name'];
         $update = DB::table('notesrelateds')->where('id', $editNoteData['id'])->update($editNoteData);
         $data = [];
         $data['message'] = 'Your Record Update Successfully';
         $data['data'] = $requestData['id'];
         return response()->json($data); 
    }


    

}

