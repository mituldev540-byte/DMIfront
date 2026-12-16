<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\admin\Country;
use App\admin\City;
class AdminCityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $countryaster = Country::All();
         $statemaster = State::All();
         $citymaster = City::All();
        return view('/Mohan-BA-Admin/city/city',compact('citymaster','statemaster','countryaster'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countryaster = Country::All();
        $countyaster = taxstate::All();
        $statemaster = State::All();
        return view('/Mohan-BA-Admin/city/create',compact('countryaster','countyaster','statemaster'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $city= new City;
        $city->zipcode=$request->zipcode;
        $city->city=$request->city;
        $city->county=$request->county;
        $city->state=$request->state;
        $city->country=$request->country;
        $city->save();
       return redirect('Ganesh-Admin/country#city')->with('city-success','Successfully Added City');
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
        $countryaster = Country::All();
        $bank = State::where('id',$id)->first(); 
        return view('/Mohan-BA-Admin/state/edit',compact(['bank','countryaster']));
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
        $country= State::find($id);
        
        $country->name=$request->state_name;
        $country->code=$request->state_code;
        $country->save();
       return redirect('Ganesh-Admin/country#state')->with('state-success','Successfully edit state');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        State::where('id',$id)->delete();
        return redirect('Ganesh-Admin/country#state');
    }
}
