<?php

namespace App\Http\Controllers\employee;

use App\Models\taxstate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class TaxStateController extends Controller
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
       $price = taxstate::All();

    //$affectedRows = taxstate::where('city', '=', Null)->update(array('type' => 'County'));


       return view('employee/taxstate/taxstate', compact(['price']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $position = taxstate::All();
        return view('employee/taxstate/create', compact(['position']));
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
        'countycode' =>'required', 
        'county' =>'required', 
        'state' =>'required', 
                     
        ]);

        $position = new taxstate;
       
        $position->countycode= $request->countycode;
        $position->county= $request->county;
        $position->state= $request->state;
        $position->type= $request->type;
        $position->rate= $request->rate;

        $position->save();
        return redirect('employee/empcountry?tab=county')->with('success','Success fully add County');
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
        $state = taxstate::where('id',$id)->first();
        return View('employee.taxstate.edit',compact('state'));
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
        'countycode' =>'required', 
        'county' =>'required', 
        'state' =>'required', 
                     
        ]);

        $position =taxstate::find($id);
       
        $position->countycode= $request->countycode;
        $position->county= $request->county;
        $position->state= $request->state;
        $position->type= $request->type;
        $position->rate= $request->rate; 

        $position->update();
        return redirect('employee/empcountry?tab=county')->with('success','Success fully update state');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Model\State  $state
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        taxstate::where('id',$id)->delete();;
        return redirect('employee/empcountry?tab=county');
    }
}
