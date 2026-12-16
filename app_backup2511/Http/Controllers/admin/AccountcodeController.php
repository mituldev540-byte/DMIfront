<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Accountcode;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;


class AccountcodeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {  
       
       $supervisors = DB::connection('mysql3')->table('tbl_account_code')->orderByRaw('CAST(SUBSTRING_INDEX(account_code_number, "-", -1) AS UNSIGNED)')->get();
       return view('/Mohan-BA-Admin/accountcode/accountcode',compact('supervisors'));
    }
    public function create()
    {
        $accountcode = Accountcode::orderBy('accountcode', 'asc')->get(); 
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
    public function storeSupervisor(Request $request)
    {
        

        $insertData = [
            'accounting_system' => $request->has('accounting_system')
            ? json_encode($request->input('accounting_system'))
            : null,
            'account_code_number' => $request->input('account_code_numbersshortname'). '' .$request->input('account_code_number'),
            'account_code_name' => $request->input('account_code_name'),
            'head_office' => $request->input('head_office'),
            'productservice' => $request->input('productservice'),
            'product' => $request->input('product'),
            'product_name' => $request->input('product_name'),
            'service_name' => $request->input('service_name'),
            'category_name' => $request->input('category_name'),
            'service' => $request->input('service'),
            'category' => $request->input('category'),
            'type_of_account' => $request->input('type_of_account'),
            'expensetype' => $request->input('expensetype'),
            'account_name' => $request->input('account_names'),
            'clientid' => $request->has('clientid')
            ? json_encode($request->input('clientid'))
            : null,
            'typecategory' => $request->has('typecategory')
            ? json_encode($request->input('typecategory'))
            : null,
            'custom_name' => $request->input('custom_name'),
        ];

        if ($request->input('productservice') == 'product') {
            $insertData['service'] = null;
            $insertData['service_name'] = null;
            $insertData['category_name'] = null;
            $insertData['category'] = null;
        } 
        elseif ($request->input('productservice') == 'service') {
            $insertData['product'] = null;
            $insertData['product_name'] = null;
            $insertData['category'] = null;
            $insertData['category_name'] = null;
        } 
        elseif ($request->input('productservice') == 'category') {
            $insertData['product'] = null;
            $insertData['product_name'] = null;
            $insertData['service'] = null;
            $insertData['service_name'] = null;
        }


        DB::connection('mysql3')->table('tbl_account_code')->insert($insertData);
       if ($request->has('mainaccountadd') && $request->input('mainaccountadd') == 'mainaccountadd') {
            return redirect()->back()->with('success', 'Data Added Successfully');
        }else{
            return redirect()->back()->with('success', 'Data Added Successfully');
        }
       
    }
     public function editsuperedit($id)
    {
        
        $data = DB::connection('mysql3')->table('tbl_account_code')->where('id', $id)->first();
        
        
        return response()->json($data);
    }
     public function updateSupervisor(Request $request)
    {
        //dd($request->all());
        $id = $request->input('supervisor_id');
        

        $updateData = [
            /*'accounting_system' => $request->has('accounting_system')
            ? json_encode($request->input('accounting_system'))
            : null,*/
            'account_code_number' => $request->input('account_code_numbersshortname'). '' .$request->input('account_code_number'),
            'account_code_name' => $request->input('account_code_name'),
            'head_office' => $request->input('head_office'),
            'productservice' => $request->input('productservice'),
            'product' => $request->input('product'),
            'product_name' => $request->input('product_name'),
            'service_name' => $request->input('service_name'),
            'category_name' => $request->input('category_name'),
            'service' => $request->input('service'),
            'category' => $request->input('category'),
            'type_of_account' => $request->input('type_of_account'),
            'expensetype' => $request->input('expensetype'),
            'account_name' => $request->input('account_names'),
            'clientid' => $request->has('clientid')
            ? json_encode($request->input('clientid'))
            : null,
            'typecategory' => $request->has('typecategory')
            ? json_encode($request->input('typecategory'))
            : null,
            'custom_name' => $request->input('custom_name'),
        ];

        if ($request->productservice == 'product') {
            $updateData['service'] = null;
            $updateData['service_name'] = null;
            $updateData['category_name'] = null;
            $updateData['category'] = null;

        } elseif ($request->productservice == 'service') {
            $updateData['product'] = null;
            $updateData['product_name'] = null;
            $updateData['category_name'] = null;
            $updateData['category'] = null;

        } elseif ($request->productservice == 'category') {
            $updateData['product'] = null;
            $updateData['product_name'] = null;
            $updateData['service'] = null;
            $updateData['service_name'] = null;
        }


            DB::connection('mysql3')->table('tbl_account_code')->where('id', $id)->update($updateData);

        
        //dd($updateData);

        if ($request->has('editmainaccountadd') && $request->input('editmainaccountadd') == 'editmainaccountadd') {
           return redirect()->back()->with('success', 'Data Updated Successfully!');
        }else{

           return redirect()->back()->with('success', 'Data Updated Successfully!');
        }

        
    }
       public function Supervisordelete($id)
    {

        DB::connection('mysql3')->table('tbl_account_code')->where('id', $id)->delete();
        
    }
     public function branchaccount(Request $request)
    {
        $branch = DB::connection('mysql3')->table('tbl_branch_type')->insertGetId([
            'name' => $request->branchname,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if($branch){
            return response()->json([
                'status' => 'success',
                'id' => $branch 
            ]);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    public function branchtypeupdate(Request $request, $id)
    {
        $request->validate([
            'branchname' => '',
        ]);

        DB::connection('mysql3')->table('tbl_branch_type')
            ->where('id', $id)
            ->update([
                'name' => $request->branchname,
            ]);

        return response()->json(['success' => true, 'branchname' => $request->branchname]);
    }
     public function branchdestroy($id)
    {
        DB::connection('mysql3')->table('tbl_branch_type')->where('id', $id)->delete();

        return response()->json(['status' => 'success']);
    }
     public function typeaccount(Request $request)
    {
        $request->validate([
            'typename' => 'required',
        ]);

        $id = DB::connection('mysql3')->table('tbl_account_type')->insertGetId([
            'name'       => $request['typename'],
            'type'       => $request['type'],
            'shortname'  => $request['shortname'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'id' => $id
        ]);
    }
    public function accounttypeupdate(Request $request, $id)
    {
        $request->validate([
            'typename' => '',
        ]);

        DB::connection('mysql3')->table('tbl_account_type')
            ->where('id', $id)
            ->update([
                'name' => $request->typename,
                'type' => $request->type,
                'shortname' => $request->shortname,
            ]);

        return response()->json(['success' => true, 'typename' => $request->typename, 'type' => $request->type, 'shortname' => $request->shortname]);
    }
      public function deleteAccountType($id)
    {
        DB::connection('mysql3')->table('tbl_account_type')->where('id', $id)->delete();

        return response()->json(['status' => 'success']);
    }
     public function productaccount(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'productname' => 'required',
            'types' => '',
        ]);

        $id = DB::connection('mysql3')->table('tbl_product_type')->insertGetId([
            'name'       => $request['productname'],
            'types'       => $request['types'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'id' => $id
        ]);
    }
      public function producttypeupdate(Request $request, $id)
    {
        $request->validate([
            'productname' => '',
            'types' => '',
        ]);

        DB::connection('mysql3')->table('tbl_product_type')
            ->where('id', $id)
            ->update([
                'name' => $request->productname,
                'types' => $request->types,
            ]);

        return response()->json(['success' => true, 'productname' => $request->productname, 'types' => $request->types]);
    }
       public function deleteproductType($id)
    {
        DB::connection('mysql3')->table('tbl_product_type')->where('id', $id)->delete();

        return response()->json(['status' => 'success']);
    }

}
