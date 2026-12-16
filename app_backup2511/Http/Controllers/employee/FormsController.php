<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
class FormsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:employee');
    }
    public function index()
    {   
        $forms=DB::table('forms')->get(); 
        return view('/employee/forms/forms', compact(['forms']));
    }

    public function create()
    {   
        
        return view('/employee/forms/create');
    }

    public function store(Request $request)
    {
        $this->validate($request,[
            'aggtypes' =>'required',
            'usertype' =>'required',
            'name' =>'required',            
            
        ]);
        
        $agreementdoc = null;
        if(isset($request->agreementdoc) && $request->agreementdoc != ''){
            $s3Path = s3_upload($request->agreementdoc, 'public_main/forms');
            $agreementdoc = basename($s3Path);
        }
        if(isset($request->formno))
            {
                $formno=$request->formno;
            }else{
                $formno='';
            }
            $selectedUsersStr = implode(',', $request->foruser);


        $returnValue = DB::table('forms')
        ->insert([
            'aggtypes' => $request->aggtypes,
            'subtype' => $request->subtype,
            'usertype' => $request->usertype,
            'name' => $request->name,
            'agreementdoc' => $agreementdoc,
            'description' => $request->description,
            'state' => $request->statename,
            'county' => $request->countyname,
            'cityname' => $request->cityname,
            'uState' => $request->uState,
            'uCounty' => $request->uCounty,
            'uCity' => $request->uCity,
            'formno' => $request->formno,
            'foruser'=> $selectedUsersStr,
            'company' => $request->company,
        ]);
        return redirect('/employee/empforms')->with('success','Form Added Successfully');   
    }

    public function edit($id)

    { 

         $aggreement  = DB::table('forms')->where('id',$id)->orderBy('id', 'desc')->first();   

        return View('employee.forms.edit',compact(['aggreement']));

    }

    public function empformUpdate(Request $request, $id)
    {
        $this->validate($request,[
            'editaggtypes' =>'required',
            'editusertype'=>'required',
            'edit_form_name' =>'required'
        ]);

        $data = array(
            'usertype' => $request->editusertype,
            'aggtypes' => $request->editaggtypes,
            'name' => $request->edit_form_name,
            'description' => $request->description,
        );

        if(isset($request->edit_form_file) && $request->edit_form_file!=''){
            $s3Path = s3_upload($request->edit_form_file, 'public_main/forms');
            $data['file_name'] = basename($s3Path);
        }
        
        $returnValue = DB::table('forms')->where('id', '=', $id)
        ->update($data);   
        return redirect('employee/empforms')->with('success','Form Updated Successfully.');   
    }
     
    public function update(Request $request, $id)
    {
        $agreementdoc = null;
        if(isset($request->agreementdoc) && $request->agreementdoc != ''){
            $s3Path = s3_upload($request->agreementdoc, 'public_main/forms');
            $agreementdoc = basename($s3Path);
        }
            else
            {
               $agreementdoc=$request->agreementdoc;
            }
            $selectedUsersStr = implode(',', $request->foruser);

            if(isset($request->formno))
                {
                    $formno=$request->formno;
                }else{
                    $formno='';
                }
                            $data = array( 
                'usertype' => $request->usertype,
                'aggtypes' => $request->aggtypes,
                'name' => $request->name,
                'agreementdoc' => $agreementdoc,
                'description' => $request->description,
                'state' => $request->statename,
                'county' => $request->countyname,
                'cityname' => $request->cityname,
                'uState' => $request->uState ? 1 : 0,  // Checkbox for uState
                'uCounty' => $request->uCounty ? 1 : 0,  // Checkbox for uCounty
                'uCity' => $request->uCity ? 1 : 0,
                'formno' => $request->formno,  // Checkbox for uCity
                'foruser'=> $selectedUsersStr,
                'company' => $request->company,
            );

            $returnValue = DB::table('forms')->where('id', '=', $id)
            ->update($data);    
        return redirect('employee/empforms')->with('success','Form Updated Successfully.');   
    }
    public function destroy($id)
    {
        DB::table('forms')->where('id',$id)->delete();
        return redirect('employee/empforms')->with('success','Form Deleted Successfully.'); 
    }

    public function empeditFormInfo(Request $request)
    {
        $returnValue = DB::table('forms')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }

    public function empaddaggrement(Request $request)
    {
        $type = $request->input('type');
        DB::table('aggreement')->insert([
        'type' => $type,]);
        return Response::json(['status' => 'success']);
    }

    public function empupdateaggrement(Request $request)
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

    public function empdeleteaggrement(Request $request)
    {
        $aggrement_id = $request->input('aggrement_id');
        /* $aggreement = Aggrement::find($aggrement_id); */
        $deleted = DB::table('aggreement')->where('id', $aggrement_id)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    public function getaggrement($id)
    {
        $type = $request->input('type');
        $options = Aggrement::where('type', $request->input('type'))->get();

        return response()->json(['options' => $options]);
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

    public function empaddsubtype(Request $request)
    {
        $subtypes = $request->input('subtypes');
        
        DB::table('aggreement_subtype')->insert([
        'subtype' => $subtypes,]);

        // Respond with a JSON indicating success
        return Response::json(['status' => 'success']);
    }
    public function empdeletesubtype(Request $request)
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
    public function empupdatesubtype(Request $request)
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