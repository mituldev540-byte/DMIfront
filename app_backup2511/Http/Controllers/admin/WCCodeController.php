<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Input;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\File;

class WCCodeController extends Controller

{

    public function __construct()

    {

      $this->middleware('auth');

    }

    public function index()

    {   

        $wccodes=DB::table('tbl_wccode')->get(); 

        return view('Mohan-BA-Admin/wccode/wccode', compact(['wccodes']));

    }

    public function store(Request $request)

    {

        $this->validate($request,[

            'country' =>'required',

            'state' =>'required',

            'code_no' =>'required',

            'description' =>'required'

        ]);



        $returnValue = DB::table('tbl_wccode')

        ->insert([

            'country' => $request->country,

            'state' => $request->state,

            'code_no' => $request->code_no,

            'description' => $request->description,

        ]);

        return redirect('Ganesh-Admin/wccode')->with('success','Workers Compensation Code Added Successfully');   

    }



    public function update(Request $request, $id)

    {

        $this->validate($request,[

            'edit_country' =>'required',

            'edit_state' =>'required',

            'edit_code_no' =>'required',

            'edit_description' =>'required'

        ]);



        $data = array(

            'country' => $request->edit_country,

            'state' => $request->edit_state,

            'code_no' => $request->edit_code_no,

            'description' => $request->edit_description,

        );

        

        $returnValue = DB::table('tbl_wccode')->where('id', '=', $id)

        ->update($data);   

        return redirect('Ganesh-Admin/wccode')->with('success','Workers Compensation Code Updated Successfully.');   

    }



    public function destroy($id)

    {

        DB::table('tbl_wccode')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/wccode')->with('error','Workers Compensation Code Deleted Successfully.'); 

    }



    public function editWCCodeInfo(Request $request)

    {

        $returnValue = DB::table('tbl_wccode')->where('id',$request->id)->get()->toArray()[0];

        return response()->json($returnValue);  

    }



    public function checkDuplication(Request $request)

    {

        $code= DB::table('tbl_wccode')->where('code_no',$request->code_no)->where('state',$request->state)->first();

        if($code){

            return response()->json($code);  

        }

        else{

            $code = 'code valid for these id';

            return response()->json($code);  

        }

    }

    public function checkDuplication1(Request $request)

    {

        $code= DB::table('tbl_wccode')->where('code_no',$request->code_no)->where('state',$request->state)->where('id','!=',$request->wccode_id)->first();

        if($code){

            return response()->json($code);  

        }

        else{

            $code = 'code valid for these id';

            return response()->json($code);  

        }

    }

}