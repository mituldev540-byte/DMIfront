<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\admin_whoweare;

class AdminWhoweareController extends Controller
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
        $who = admin_whoweare::All();
        return view('/employee/whoweare/whoweare',compact('who'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('/employee/whoweare/create');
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
            'description' => 'required',
                
        ]); 

        $who= new admin_whoweare;       
        $who->description = $request->description;

        $who->save();
        return redirect('employee/empwhoweare')->with('success','Seccessfully who we are');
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
        $who = admin_whoweare::where('id',$id)->first(); 
        return view('/employee/whoweare/edit',compact(['who']));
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
        
        $who = admin_whoweare::find($id);  

        $who->description = $request->description;

        $who->update();
        return redirect('employee/empwhoweare')->with('success','Seccessfully Update who we are');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        admin_whoweare::where('id',$id)->delete();
        return redirect(route('empwhoweare.index'));
    }
}
