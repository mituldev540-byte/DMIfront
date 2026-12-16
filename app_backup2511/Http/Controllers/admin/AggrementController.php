<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\Accountcode;
use App\Models\Aggrement;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

use App;

use Illuminate\Support\Facades\Response;

class aggrementController extends Controller

{

    /* public function __construct()

    {

      $this->middleware('auth:admin');

    }
 */
    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index()

    {  

       $aggreement = DB::table('aggreement_master')->orderBy('id', 'desc')->get(); 

       return view('Mohan-BA-Admin.forms.forms',compact('aggreement'));

    }

    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        $agreement_types = DB::table('agreement_types')->orderBy('name', 'asc')->get(); 

     return view('fac-Bhavesh-0554.aggrement.create',compact('agreement_types'));

    }

    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)
    {

       if (isset($request->agreementdoc) && $request->agreementdoc != '') {

            $agreement_doc = time() . '.' . $request->agreementdoc->extension();

            s3_upload(
                $request->agreementdoc,
                'internal/clientdymanicdoc',
                's3',
                $agreement_doc
            );

        } else {

            $agreement_doc = '';

        }

$agreementdocument=$agreement_doc;

       $returnValue = DB::table('aggreement_master')

        ->insert([

            'aggtypes' => $request->aggtypes,

            'usertype' => $request->usertype,

            'subtype' => $request->subtype,

            'name' => $request->name,

            'description' => $request->description,

            'docstag' => $request->docstag,

            'agreementdoc' => $agreementdocument,

            'statename' => $request->statename,

            'countyname' => $request->countyname,

            'cityname' => $request->cityname,

            'uState' => $request->uState,

            'uCounty' => $request->uCounty,

            'uCity' => $request->uCity,

        ]);

        return redirect(route('aggrement.index'))->with('success','Agrement Added Seccessfully ');

    }

    public function addagrementtype(Request $request)

    {

       $returnValue = DB::table('agreement_types')

        ->insert([

            'name' => $request->name,

            'description' => $request->description,

        ]);

        return redirect(route('aggrement.create'))->with('success','Agrement type Added Seccessfully ');

    }

    /**

     * Display the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function show($id)

    {

    $accountcode = Accountcode::where('id', $id)->first();

    return View::make('fac-Bhavesh-0554.accountcode.accountcode', compact('accountcode'));

    }

    /**

     * Show the form for editing the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function edit($id)

    { 

         $aggreement = DB::table('aggreement_master')->where('id',$id)->orderBy('id', 'desc')->first();   

        return View('fac-Bhavesh-0554.aggrement.edit',compact(['aggreement']));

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

        if (isset($request->agreementdoc) && $request->agreementdoc != '') {

            $agreement_doc = time() . '.' . $request->agreementdoc->extension();

            s3_upload(
                $request->agreementdoc,
                'internal/clientdymanicdoc',
                's3',
                $agreement_doc
            );

        }

        else

        {

        $agreement_doc=$request->agreementdoc_2;

        }

        $returnValue = DB::table('aggreement_master')

        ->where('id', $id)->update([

             'aggtypes' => $request->aggtypes,

            'usertype' => $request->usertype,

            'subtype' => $request->subtype,

            'name' => $request->name,

            'description' => $request->description,

            'docstag' => $request->docstag,

            'agreementdoc' => $agreement_doc,

            'statename' => $request->statename,

            'countyname' => $request->countyname,

            'cityname' => $request->cityname,

            'uState' => $request->uState,

            'uCounty' => $request->uCounty,

            'uCity' => $request->uCity,

        ]);

        return redirect(route('aggrement.index'))->with('success','Agreement Updated Seccessfully ');

    }

    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        DB::table('aggreement_master')->where('id',$id)->delete();

        return redirect(route('aggrement.index'))->with('success','Aggreement Deleted Successfully ');

    }

    public function delete_aggtype(Request $request)

    {

        DB::table('agreement_types')->where('id',$request->agg_type_id)->delete();

        return redirect(route('aggrement.create'))->with('success','Agreement type deleted Successfully ');

    }
    public function storeaggrement(Request $request)
    {  
    
        $type = $request->input('type');

        $aggreement = new Aggrement();
        $aggreement->type = $type;
        $aggreement->save();

        return redirect('Ganesh-Admin/forms')->with('success','Added Successfully');   
    }
    public function addaggrement(Request $request)
    {  /* dd($request->all()); */
    
        $type = $request->input('type');
        
        DB::table('aggreement')->insert([
        'type' => $type,]);

        // Respond with a JSON indicating success
        return Response::json(['status' => 'success']);
       /*  $type = $request->input('type');
        $aggreement = new Aggrement();
        $aggreement->type = $type;
        $aggreement->aggtypes = $aggtypes;
        $aggreement->save();

        return redirect('Ganesh-Admin/forms')->with('success','Added Successfully');    */
    }
    public function deleteaggrement($id)
    {
       /*  $aggrement_id = $request->input('aggrement_id');

        // Delete the business type by ID
        $aggreement = Aggrement::find($aggrement_id);

        if ($aggreement) {
            $aggreement->delete();
            return response()->json(['success' => true, 'message' => 'Aggrement type deleted successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Aggrement type not found']);
        } */
        DB::table('aggreement')->where('id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Reference'); 
    }
    public function getaggrement($id)
    {
        $type = $request->input('type');
        $options = Aggrement::where('type', $request->input('type'))->get();

        return response()->json(['options' => $options]);
    }
    public function updateaggrement(Request $request)
    {
        $aggrement_id = $request->input('fromToId');
        $newtype = $request->input('firstlastName');

        $aggreement = Aggrement::find($aggrement_id);

        if (!$aggreement) {
            return redirect()->back()->with('success', 'Updated Successfully');
        }

        $aggreement->type = $newtype;
        $aggreement->save();

        return redirect()->back()->with('success', 'Updated Successfully');
    }
    public function getAggreCounty(Request $request)
    {
        $countys = $request->filecounty;

        // Fetch county rows based on the state code
        $countyRow = DB::table('taxstates')->where('state', $countys)->get();

        $options = [];

        foreach ($countyRow as $countyname) {
            // Encode HTML special characters for safety
            $optionValue = htmlspecialchars($countyname->county, ENT_QUOTES, 'UTF-8');
            $options[] = [
                'value' => $optionValue,
                'text'  => $optionValue
            ];
        }

        return response()->json($options);
    }
    public function addsubtype(Request $request)
    {
        $subtypes = $request->input('subtypes');
        
        DB::table('aggreement_subtype')->insert([
        'subtype' => $subtypes,]);

        // Respond with a JSON indicating success
        return Response::json(['status' => 'success']);
    }
    public function deletesubtype(Request $request)
    {
        $updateId = $request->input('updateId');

        // Delete the record from the database
        $deleted = DB::table('aggreement_subtype')->where('id', $updateId)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    public function updatesubtype(Request $request)
    {
        $update_subid = $request->input('update_subid');
        $updatesubtypes = $request->input('updatesubtypes');
        
        // Update the record in the database
        $affected = DB::table('aggreement_subtype')
                    ->where('id', $update_subid)
                    ->update(['subtype' => $updatesubtypes,
                ]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    } 

}

