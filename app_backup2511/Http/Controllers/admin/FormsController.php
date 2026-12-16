<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Models\Aggrement;
use Illuminate\Support\Facades\Response;
class FormsController extends Controller
{
    public function __construct()
    {
      $this->middleware('auth');
    }
    public function index()
    {   
        $forms=DB::table('forms')->orderby('created_at','desc')->get(); 
        return view('Mohan-BA-Admin/forms/forms', compact(['forms']));
    }
    public function store(Request $request)
    {
        $this->validate($request,[
            'aggtypes' =>'required',
            'usertype' =>'required',
            'name' =>'required',            
            
        ]);
        
        $agreementdoc = null;
        if (isset($request->agreementdoc) && $request->agreementdoc != '') {

            $filename = $request->agreementdoc->getClientOriginalName();
            $agreementdoc = time() . '_' . $filename;

            s3_upload(
                $request->agreementdoc,
                'public_main/forms',
                's3',
                $agreementdoc
            );

        }
        if(isset($request->formno))
            {
                $formno=$request->formno;
            }else{
                $formno='';
            }
            $foruser = is_array($request->foruser) ? $request->foruser : (array) $request->foruser;
            $selectedUsersStr = implode(',', array_filter($foruser));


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
            'company'=> $request->company,
        ]);
        return redirect('Ganesh-Admin/forms')->with('success','Form Added Successfully');   
    }

    public function edit($id)

    { 

         $aggreement  = DB::table('forms')->where('id',$id)->orderBy('id', 'desc')->first();   

        return View('Mohan-BA-Admin.forms.edit',compact(['aggreement']));

    }
    public function addform()
    { 
        return View('Mohan-BA-Admin.forms.Addcreate');
    }
    public function Editform($id)
    { 
        $aggreement = DB::table('forms')->where('id',$id)->orderBy('id', 'desc')->first();
        return View('Mohan-BA-Admin.forms.Editcreate',compact(['aggreement']));
    }

        public function update(Request $request, $id)
        {

            
            $agreementdoc = null;
            if (isset($request->agreementdoc) && $request->agreementdoc != '') {

                $filename = $request->agreementdoc->getClientOriginalName();
                $agreementdoc = time() . '_' . $filename;

                s3_upload(
                    $request->agreementdoc,
                    'public_main/forms',
                    's3',
                    $agreementdoc
                );

            }
            else
            {
               $agreementdoc=$request->agreementdoc;
            }
            $foruser = is_array($request->foruser) ? $request->foruser : (array) $request->foruser;
            $selectedUsersStr = implode(',', array_filter($foruser));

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
                'company'=> $request->company,
            );

            /* if(isset($request->edit_form_file) && $request->edit_form_file!=''){
                $filename = $request->edit_form_file->getClientOriginalName();
                $edit_form_file = time().$filename;  
                $request->edit_form_file->move('forms', $edit_form_file);
                $data['file_name'] = $edit_form_file;
            } */
            
            $returnValue = DB::table('forms')->where('id', '=', $id)
            ->update($data);   
            return redirect('Ganesh-Admin/forms')->with('success','Form Updated Successfully.');   
        }

    public function destroy($id)
    {
        DB::table('forms')->where('id',$id)->delete();
        return redirect('Ganesh-Admin/forms')->with('success','Form Deleted Successfully.'); 
    }

    public function editFormInfo(Request $request)
    {
        $returnValue = DB::table('forms')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }

    public function addaggrement(Request $request)
    {
        $type = $request->input('type');
        DB::table('aggreement')->insert([
        'type' => $type,]);
        return Response::json(['status' => 'success']);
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

    public function deleteaggrement(Request $request)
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
}