<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Position;
use App\Models\Branchtype;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
class BranchController extends Controller
{
    public function __construct()
    {
    $this->middleware('auth');
    }  
    public function index()
    {   
     $position = Position::All();
$branch = Branch::orderby('branchname','asc')->get();
        return view('Mohan-BA-Admin/branch/branch', compact(['branch','position']));
    }
    public function create()
    {  
       $position = Position::All();
       $branch = Branch::All();
       return view('Mohan-BA-Admin/branch/create', compact(['position','branch']));
    }
    public function store(Request $request)
    {
      $this->validate($request,[
            'country' =>'required',
            'city' =>'required',
            'branch' =>'required',
            'branchtype' =>'required',                     
        ]);
        $branch  = new Branch;
        $branch->positionid = $request->branchtype;
        $branch->branchname = $request->branch;
        $branch->city = $request->city;
        $branch->country = $request->country;
        $branch->save();
        return redirect('Ganesh-Admin/branch')->with('success','Success fully add Branch');
    }
    public function show($id)
    {
    }
    
    public function branchtype(Request $request)
    {
        $alldata=$request->all();
        $newopt = $alldata['branchtype'];
        if (DB::table('branchtypes')->where('branchtype', '=', $newopt)->exists()) {
        } else {
            $position = new Branchtype;
            $position->branchtype = $newopt;
            $position->save();
            if ($position) {
                return response()->json([
                    'status' => 'success',
                    'newopt' => $newopt]);
            } else {
                return response()->json([
                    'status' => 'error']);
            }
        }
    }
     public function removebrachtype(Request $request)
    {
        $student = Branchtype::find($request->input('id'));
        if ($student->delete()) {
            echo 'Data Deleted';
        }
    }

    public function updatebranch(Request $request)
    {
        $branch_id = $request->input('fromToId');
        $newtype = $request->input('branchtype');
    
        $branch = Branchtype::find($branch_id);
        if (!$branch) {
            return response()->json(['success' => false, 'message' => 'Branch not found']);
        }
    
        $branch->branchtype = $newtype;
        $branch->save();
    
        return response()->json(['success' => true, 'message' => 'Updated Successfully']);
    }
    
    public function edit($id)
    {
     $branch = Branch::where('id',$id)->first(); 
     $position = Position::All(); 
     return view('Mohan-BA-Admin.branch.edit',compact(['branch','position']));
    }
    public function update(Request $request, $id)
    {
      $this->validate($request,[
            'country' =>'required',
            'city' =>'required',
            'branch' =>'required',
            'branchtype' =>'required',                     
        ]);
        $branch  = Branch::find($id);
        $branch->positionid = $request->branchtype;
        $branch->branchname = $request->branch;
        $branch->city = $request->city;
        $branch->country = $request->country;
        $branch->update();
        return redirect('Ganesh-Admin/branch')->with('success','Success fully Update Branch');
    }
    public function destroy($id)
    {
        Branch::where('id',$id)->delete();
        return redirect(route('branch.index'));
    }
}
