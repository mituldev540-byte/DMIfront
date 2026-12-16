<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Accountcode;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;


class GeneralledgerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {  
       $accountcode = DB::table('general_ledger')->orderBy('name', 'asc')->get(); 
       return view('/Mohan-BA-Admin/generalledger/generalledger',compact('accountcode'));
    }
    public function create()
    {
        $accountcode = DB::table('general_ledger')->orderBy('name', 'asc')->get(); 
     return view('/Mohan-BA-Admin/accountcode/create',compact('accountcode'));
    }
    public function store(Request $request)
    {
        $this->validate($request,[
            'accountcode'=>'required|unique:accountcodes,accountcode',
            'account_name'=>'required',            
            'account_belongs_to'=>'required',            
        ]);
        $business = new Accountcode;
        $business->accountcode = $request->accountcode;
        $business->account_name = $request->account_name;
        $business->account_belongs_to = $request->account_belongs_to;
        $business->save();
        return redirect(route('accountcode.index'))->with('success','Account Code Added Seccessfully ');
    }
    public function show($id)
    {
    $accountcode = Accountcode::where('id', $id)->first();
    return View::make('/Mohan-BA-Admin/accountcode/accountcode', compact('accountcode'));
    }
    public function edit($id)
    {     
        $accountcode1 = Accountcode::orderBy('accountcode', 'asc')->get(); 
        $accountcode = Accountcode::where('id',$id)->first();    
        return View('/Mohan-BA-Admin.accountcode.edit',compact(['accountcode','accountcode1']));
    }
    public function update(Request $request, $id)
    {
           $this->validate($request,[
            'accountcode'=>'required',
            'account_name'=>'required',            
            'account_belongs_to'=>'required',            
        ]);
        $business =Accountcode::find($id);
        $business->accountcode = $request->accountcode;
        $business->account_name = $request->account_name;
        $business->account_belongs_to = $request->account_belongs_to;
        $business->update();
        return redirect(route('accountcode.index'))->with('success','Account Code Updated Seccessfully ');
    }
    public function destroy($id)
    {
        Accountcode::where('id',$id)->delete();
        return redirect(route('accountcode.index'))->with('success','Account Code Deleted Seccessfully ');
    }
    public function addaccname(Request $request)
    { 
        // Insert the record into the database
        $name = $request->input('name');
        $lastInsertedId = DB::table('typeofaccount')->insertGetId(['name' => $name]);

        // Respond with a JSON indicating success
        return Response::json(['status' => 'success','id'=>$lastInsertedId]);
    }
    public function updateaccname(Request $request)
    {
        $update_nameid = $request->input('update_nameid');
        $update_names = $request->input('update_names');

        // Update the record in the database
        $affected = DB::table('typeofaccount')
                    ->where('id', $update_nameid)
                    ->update(['name' => $update_names]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    public function deleteaccname(Request $request)
    {
        $Id = $request->input('id');

        // Delete the record from the database
        $deleted = DB::table('typeofaccount')->where('id', $Id)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
}
