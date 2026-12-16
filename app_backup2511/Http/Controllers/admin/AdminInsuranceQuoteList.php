<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\insurancequote_admin;
use DB;

class AdminInsuranceQuoteList extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $insquote = insurancequote_admin::All();
        return view('Mohan-BA-Admin/insurancequote/insurancequote', compact(['insquote']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Mohan-BA-Admin/insurancequote/create');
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
            'bondtype' =>'required',
            'bondname' =>'required',
                               
        ]);
        $insquote  = new insurancequote_admin;
        $insquote->bondtype = $request->bondtype;
        $insquote->bondname = $request->bondname;
        
        $insquote->save();
        return redirect('Ganesh-Admin/insurancequote')->with('success','Successfully Insurance Quote');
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
        $insquote = insurancequote_admin::where('id',$id)->first(); 

        return view('Mohan-BA-Admin.insurancequote.edit',compact(['insquote']));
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
            'bondtype' =>'required',
            'bondname' =>'required',                     
        ]);
        $insquote  = insurancequote_admin::find($id);
        $insquote->bondtype = $request->bondtype;
        $insquote->bondname = $request->bondname;
        $insquote->update();
        return redirect('Ganesh-Admin/insurancequote')->with('success','Successfully Update Insurance Quote');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        insurancequote_admin::where('id',$id)->delete();
        return redirect(route('insurancequote.index'));
    }
}
