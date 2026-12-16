<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\Task;


class TaskController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      // $task = Task::All();
      
       return view('/Mohan-BA-Admin/task/task');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
      //  $emp = Fscemployee::All();
        //$emp1 = Employee::where('type','=','employee')->get();
       return view('/Mohan-BA-Admin/task/create');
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
            'title' =>'required',
            'description' =>'required',
            'employee' =>'required',
                               
        ]);
        $position = new Task;
        $position->title= $request->title;
        $position->content= $request->description;
        $position->admin_id= $request->admin_id;
        $position->employeeid= $request->employee;
        $position->save();
        return redirect('/Ganesh/task')->with('success','Success fully add Task');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Model\State  $state
     * @return \Illuminate\Http\Response
     */
    public function show(State $state)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Model\State  $state
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {  
       // $task = Task::where('id',$id)->first(); 
    // $emp = Fscemployee::All();
     //    $emp1 = Employee::where('type','=','employee')->get();
        return View('/Mohan-BA-Admin.task.edit');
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
       $this->validate($request,[
            'title' =>'required',
            'description' =>'required',
            'employee' =>'required',
                               
        ]);
        $position = Task::find($id);
   $position->title= $request->title;
        $position->content= $request->description;
        $position->admin_id= $request->admin_id;
        $position->employeeid= $request->employee;
        $position->update();
        return redirect('Ganesh-Admin/task')->with('success','Success fully update Task');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Model\State  $state
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$id)
    {
        Task::where('id',$id)->delete();
        return redirect(route('task.index'));
    }
}
