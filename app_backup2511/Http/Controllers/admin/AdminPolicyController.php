<?php



namespace App\Http\Controllers\admin;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\product_bond;

use App\Models\Country;
use App\Models\insurance_policy;


use Illuminate\Support\Facades\DB;


class AdminPolicyController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index()

    {
         $Referance = DB::table('insurance_policy')->get();
        
       // $logo = Logo::where('id','=',1)->first();
        return view('Mohan-BA-Admin/policy/policy',compact(['Referance']));
    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create(Request $request)

    {

        //$country = DB::table('Country')->get();

       /* $bondlist = insurance_policy::where('policy_name')->get(); 

        return view('/Mohan-BA-Admin/policy/create',compact('bondlist')); */
         $countryNames = DB::table('countrymaster')->select('name', 'code')->get();

          $stateNames = DB::table('state')->select('code')->get();


        return view('Mohan-BA-Admin/policy/create',compact('countryNames','stateNames'));

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)

   {
     

     //print_r($request->all());
     //exit();
    $this->validate($request, [
        'policy_name' => 'required|string|max:255',
        'policy_details' => 'required|string|max:255',
        'country' => 'required|string|max:255',
        'state' => 'required|string|max:255',
        'code' => '',

    ]);
    $policy_name = $request->policy_name;
    $policy_details = $request->policy_details;
    $country = $request->country;

    $state = $request->state;
    $code = $request->code;
    
    $rand = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $generate_code = "DMI-B/P-Q/P-($code)-$state-($rand)";

   DB::table('insurance_policy')->insert([
            'policy_name'   => $policy_name,
            'policy_details' => $policy_details,
            'country'       => $country,
            'state'         => $state,
            'code'          => $code,
            'generate_code' => $generate_code,
        ]);
    return redirect('Ganesh-Admin/policy')->with('success', 'Successfully inserted Insurance Policy');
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
       //print_r($id);
       //exit();
         $countryNames = DB::table('countrymaster')->select('name', 'code')->get();

          $stateNames = DB::table('state')->select('code')->get();

        $Referances = DB::table('insurance_policy')->where('policy_id',$id)->first();

        return View('Mohan-BA-Admin.policy.edit',compact(['stateNames','countryNames','Referances']));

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
    $this->validate($request, [
        'policy_name' => '',
        'policy_details' => '',
        'country' => '',
        'state' => '',
        'code' => '',
    ]);

    $policy_name = $request->policy_name;
    $policy_details = $request->policy_details;
    $country = $request->country;
    $state = $request->state;
    $code = $request->code;

    $returnValue = DB::table('insurance_policy')->where('policy_id', '=', $id)
        ->update([
            'policy_name' => $policy_name,
            'policy_details' => $policy_details,
            'country' => $country,
            'state' => $state,
            'code' => $code,
        ]);

    return redirect('Ganesh-Admin/policy')->with('success', 'Successfully updated Insurance Policy');
}


    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        DB::table('insurance_policy')->where('policy_id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Insurance Policy'); 

    }

}

