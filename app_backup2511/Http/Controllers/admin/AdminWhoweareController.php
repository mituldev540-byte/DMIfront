<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\admin_whoweare;

class AdminWhoweareController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $who = admin_whoweare::All();
        return view('/Mohan-BA-Admin/whoweare/whoweare',compact('who'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('/Mohan-BA-Admin/whoweare/create');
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
        return redirect('Ganesh-Admin/whoweare')->with('success','Seccessfully who we are');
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
        return view('/Mohan-BA-Admin/whoweare/edit',compact(['who']));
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
        return redirect('Ganesh-Admin/whoweare')->with('success','Seccessfully Update who we are');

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
        return redirect(route('whoweare.index'));
    }
}
