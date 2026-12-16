<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\taxstate;
use Illuminate\Support\Facades\DB;
class EmpPricingAgencyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     public function __construct()
    {
        
        $this->middleware('auth:employee');
    }

    public function index()
    {
        $pricinfcommem = DB::table('PricingCommercialmem')->get();
        $PricingCommercialagency = DB::table('PricingCommercialagency')->get();
        
        //  echo "<pre>";print_r($citymaster);exit;
        return view('/employee/pricingCommercial/index',compact('PricingCommercialagency','pricinfcommem'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('/employee/country/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
     public function store(Request $request)
    {
       
          DB::table('PricingCommercialagency')->insert([
        'pricing_effective_date' => $request->agencypricing_effective_date,
        'price' => $request->agencyprice,
        'currency' => $request->agencycurrency,
        'special_discount_amount' => $request->agencyspecial_discount_amount,
        'percentage_amount' => $request->agencypercentage_amount,
         'price_persentage' => $request->agencyprice_percentage,
     
        'net_price' => $request->agencynet_price,
        'special_discount_reason' => $request->agencyspecial_discount_reason,
        'stop_price_date' => $request->agencystop_price_date,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
         return redirect('employee/emppricingCommercial?tab=out')->with('success','Agency Due Added Successfully'); 
       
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


    public function empeditpricingcomagency(Request $request)
    {
        $returnValue = DB::table('PricingCommercialagency')->where('id',$request->id)->first();
        return response()->json($returnValue);  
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
        return view('/employee/country/edit',compact(['bank']));
    }

  public function empupdatepricingcommagency(Request $request)
{
    DB::table('PricingCommercialagency')->where('id', $request->agencyid)
    ->update([
        'pricing_effective_date'     => $request->agencypricing_effective_date,
        'price'                      => $request->agencyprice,
        'currency'                   => $request->agencycurrency,
        'special_discount_amount'    => $request->agencyspecial_discount_amount,
        'percentage_amount'          => $request->agencypercentage_amount,
        'price_persentage'           => $request->agencyprice_percentage,
        'net_price'                  => $request->agencynet_price,
        'special_discount_reason'    => $request->special_discount_reason,
        'stop_price_date'            => $request->agencystop_price_date,
        'updated_at'                 => now(),
    ]);

    return redirect('employee/emppricingCommercial?tab=out')->with('success','Agency Due Updated Successfully'); 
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
       return redirect('employee/country')->with('success','Seccessfully update Country');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         DB::table('PricingCommercialagency')->where('id', $id)->delete();

    return redirect('employee/emppricingCommercial?tab=out')->with('success','Agency Due Delete Successfully'); 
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
