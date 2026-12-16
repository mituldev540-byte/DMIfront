<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\Control;
use DB;

class ControlController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
        $this->middleware('auth');
    }  

    public function index()
    {
        $control = Control::All();
        return view('Mohan-BA-Admin/control/control', compact(['control']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Mohan-BA-Admin/control/create');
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
            'controlname' =>'required',
            'statename' =>'required',
                               
        ]);
        $branch  = new Control;
        $branch->controlname = $request->controlname;
        $branch->statename = $request->statename;
        
        $branch->save();
        return redirect('Ganesh-Admin/control')->with('success','Success fully add Control');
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
        $branch = Control::where('id',$id)->first(); 

        return view('Mohan-BA-Admin.control.edit',compact(['branch']));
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
               'controlname' =>'required',
            'statename' =>'required',                     
        ]);
        $branch  = Control::find($id);
        $branch->controlname = $request->controlname;
        $branch->statename = $request->statename;
        $branch->update();
        return redirect('Ganesh-Admin/control')->with('success','Success fully Update control');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Control::where('id',$id)->delete();
        return redirect(route('control.index'));
    }
}
