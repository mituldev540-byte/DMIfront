<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\taxstate;
use Illuminate\Support\Facades\DB;
class AdminCountryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bankmaster = Country::All();
        $countryaster = Country::All();
        $statemaster = State::All();
        $price = taxstate::All();
        $citymaster = City::All();
        //  echo "<pre>";print_r($citymaster);exit;
        return view('/Mohan-BA-Admin/country/bank',compact('bankmaster','statemaster','countryaster','price','citymaster'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('/Mohan-BA-Admin/country/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
     public function store(Request $request)
    {
        
        $country= new Country;
        $country->name=$request->name;
        $country->code=$request->code;
        $country->save();
       return redirect('Ganesh-Admin/country')->with('success','Seccessfully add Country');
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
        $bank = Country::where('id',$id)->first(); 
        return view('/Mohan-BA-Admin/country/edit',compact(['bank']));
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
        $country= Country::find($id);
//        $bank->bankname=$request->bankname;
//        $bank->bankaddress=$request->bankaddress;
//        $bank->routingnumber=$request->routingnumber;
//        $bank->contactnumber=$request->contactnumber;
//        $bank->bankwebsite=$request->bankwebsite;
        $country->name=$request->name;
        $country->code=$request->code;
        $country->save();
       return redirect('Ganesh-Admin/country')->with('success','Seccessfully update Country');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Country::where('id',$id)->delete();
//        return redirect(route('bank-master.bank'));
        return redirect('Ganesh-Admin/country');
    }

    public function addCity(Request $request)
    {
        $requestData = $request->all();
      $insert2 = DB::table('citymaster')->insert([
            'zipcode' => $requestData['city_zip'],
            'city'    => $requestData['city_name'],
            'state'   => $requestData['city_state'],
            'county'  => $requestData['city_county'],
            'country' => 'USA',
        ]);
        $data = [];
         $data['message'] = 'City added Successfully';
         $data['data'] = $insert2;
        return response()->json($data); 
    }

    public function editCityInfo(Request $request)
    {
        $returnValue = DB::table('citymaster')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);
    }

    public function updateCityInfo(Request $request)
    {
        $requestData = $request->all();
        $editCityData = [];
        $editCityData['state'] = $requestData['city_state'];
        $editCityData['city'] = $requestData['city_name'];
        $editCityData['zipcode'] = $requestData['city_zip'];
        $editCityData['county'] = $requestData['city_county'];
         $update = DB::table('citymaster')->where('id', $requestData['editcityid'])->update($editCityData);
         $data = [];
         $data['message'] = 'City Update Successfully';
         $data['data'] = $update;
         return response()->json($data); 
    }

   /*  public function deleteCityInfo(Request $request)
    {
        DB::table('citymaster')->where('id',$id)->delete();
        return redirect('Ganesh-Admin/country/?tab=city')->with('error','City Deleted Successfully'); 
    } */

    public function deleteCityInfo($id)
{
    // Validate if the city exists
    $city = DB::table('citymaster')->where('id', $id)->first();

    if (!$city) {
        return redirect('Ganesh-Admin/country?tab=city')->with('error', 'City not found.');
    }

    // Delete the city
    DB::table('citymaster')->where('id', $id)->delete();

    return redirect('Ganesh-Admin/country?tab=city')->with('success', 'City Deleted Successfully');
}

}
