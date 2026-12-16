<?php

namespace App\Http\Controllers\brokeragent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\product_bond;
use App\Models\Country;
use App\Models\insurance_policy;
use DB;
use Auth;

class AgentPolicyController extends Controller

{

    public function __construct()

    {

        $this->middleware('auth:agent');

    }

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index()

    {
        $agent_id = Auth::user()->id;

         $Referance = DB::table('insurance_policy')->where('agent_id',$agent_id)->get();
         //$states = DB::table('state')->select('code')->get();
        
       // $logo = Logo::where('id','=',1)->first();
        return view('broker-agent/policy/policy',compact(['Referance']));
    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create(Request $request)

    {

        $countryNames = DB::table('countrymaster')->select('name', 'code')->get();
        $stateNames = DB::table('state')->select('code')->get(); 

        return view('broker-agent/policy/create',compact('countryNames','stateNames'));

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)

   {
    //dd($request->all());

    $this->validate($request, [
        'policy_name' => '|string|max:255',
        'policy_details' => '|string|max:255',
        'country' => '|string|max:255',
        'state' => '|string|max:255',
        'code' => '',

    ]);
    $policy_name = $request->policy_name;
    $policy_details = $request->policy_details;
    $country = $request->country;

    $state = $request->state;
    $code = $request->code;
    $agent_id = Auth::user()->id;

    
    $rand = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $generate_code = "DMI-B/P-Q/P-($code)-$state-($rand)";

    $insert2 = DB::table('insurance_policy')->insert([
            'policy_name'    => $policy_name,
            'policy_details' => $policy_details,
            'country'        => $country,
            'state'          => $state,
            'code'           => $code,
            'generate_code'  => $generate_code,
            'agent_id'       => $agent_id,
        ]);

    return redirect('broker-agent/agentpolicy')->with('success', 'Successfully inserted Insurance Policy');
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
        $countryNames = DB::table('countrymaster')->select('name', 'code')->get();

        $states = DB::table('state')->select('name','code')->get();

        $Referances = DB::table('insurance_policy')->where('policy_id',$id)->first();

        return View('broker-agent.policy.edit',compact(['countryNames','Referances','states']));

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
    $agent_id = Auth::user()->id;

    $returnValue = DB::table('insurance_policy')->where('policy_id', '=', $id)
        ->update([
            'policy_name' => $policy_name,
            'policy_details' => $policy_details,
            'country' => $country,
            'state' => $state,
            'code' => $code,
            'agent_id' => $agent_id,
        ]);

    return redirect('broker-agent/agentpolicy')->with('success', 'Successfully updated Insurance Policy');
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

