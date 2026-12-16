<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\Insurancehistory;
use Illuminate\Support\Facades\Response;
use DB;


class InsurancehistoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {  
        $datains = [];
        $datainb = [];
        $datainh = [];
        $datainl = [];    

       return view('/Mohan-BA-Admin/insurancehistory/insurancehistory', compact('datains', 'datainb', 'datainh', 'datainl'));
    }
    public function create()
    {
        $accountcode = Insurancehistory::orderBy('name', 'asc')->get(); 
     return view('/Mohan-BA-Admin/insurancehistory/create',compact('accountcode'));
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
    public function insurancehistory(Request $request)
    {
    
            if($request->Period == 'Monthly'){
                $datains = DB::table('commercial_industry')
                        ->where('commercial_industry.wholseller', $request->Company)
                        ->whereRaw("MONTH(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int)$request->Month])
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int) $request->Year])
                        ->select('commercial_industry.*')
                        ->get();
                $datainb = DB::table('commercial_bond')
                        ->where('commercial_bond.wholseller', $request->Company)
                        ->whereRaw("MONTH(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int)$request->Month])
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int) $request->Year])
                        ->select('commercial_bond.*')
                        ->get();
                $datainh = DB::table('commercial_health')
                        ->where('commercial_health.wholseller', $request->Company)
                        ->whereRaw("MONTH(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int)$request->Month])
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int) $request->Year])
                        ->select('commercial_health.*')
                        ->get();
                $datainl = DB::table('commercial_life')
                        ->where('commercial_life.wholseller', $request->Company)
                        ->whereRaw("MONTH(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int)$request->Month])
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int) $request->Year])
                        ->select('commercial_life.*')
                        ->get();
            } else if($request->Period == 'Yearly'){
                $datains = DB::table('commercial_industry')
                        ->where('commercial_industry.wholseller', $request->Company)
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int) $request->Year])
                        ->select('commercial_industry.*')
                        ->get();
                $datainb = DB::table('commercial_bond')
                        ->where('commercial_bond.wholseller', $request->Company)
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int) $request->Year])
                        ->select('commercial_bond.*')
                        ->get();
                $datainh = DB::table('commercial_health')
                        ->where('commercial_health.wholseller', $request->Company)
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int) $request->Year])
                        ->select('commercial_health.*')
                        ->get();
                $datainl = DB::table('commercial_life')
                        ->where('commercial_life.wholseller', $request->Company)
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int) $request->Year])
                        ->select('commercial_life.*')
                        ->get();
            } else if($request->Period == 'Custom'){
            
                $datains = DB::table('commercial_industry')
                        ->where('commercial_industry.wholseller', $request->Company)
                        ->whereRaw("STR_TO_DATE(transactiondate, '%m/%d/%Y') BETWEEN STR_TO_DATE(?, '%m/%d/%Y') AND STR_TO_DATE(?, '%m/%d/%Y')", [
                            $request->fromDate,
                            $request->toDate
                        ])
                        ->select('commercial_industry.*')
                        ->get();
                $datainb = DB::table('commercial_bond')
                        ->where('commercial_bond.wholseller', $request->Company)
                        ->whereRaw("STR_TO_DATE(transactiondate, '%m/%d/%Y') BETWEEN STR_TO_DATE(?, '%m/%d/%Y') AND STR_TO_DATE(?, '%m/%d/%Y')", [
                            $request->fromDate,
                            $request->toDate
                        ])
                        ->select('commercial_bond.*')
                        ->get();
                $datainh = DB::table('commercial_health')
                        ->where('commercial_health.wholseller', $request->Company)
                        ->whereRaw("STR_TO_DATE(transactiondate, '%m/%d/%Y') BETWEEN STR_TO_DATE(?, '%m/%d/%Y') AND STR_TO_DATE(?, '%m/%d/%Y')", [
                            $request->fromDate,
                            $request->toDate
                        ])
                        ->select('commercial_health.*')
                        ->get();
                $datainl = DB::table('commercial_life')
                        ->where('commercial_life.wholseller', $request->Company)
                        ->whereRaw("STR_TO_DATE(transactiondate, '%m/%d/%Y') BETWEEN STR_TO_DATE(?, '%m/%d/%Y') AND STR_TO_DATE(?, '%m/%d/%Y')", [
                            $request->fromDate,
                            $request->toDate
                        ])
                        ->select('commercial_life.*')
                        ->get();
            }
        return view('/Mohan-BA-Admin/insurancehistory/insurancehistory', compact('datains', 'datainb', 'datainh', 'datainl'));
    }
    public function getProduct(Request $request)
    {
        $company = DB::table('insurancecompany')->where('company_name',$request->Company)->first();

        $products = DB::table('insurance_product')
        ->join('products', 'insurance_product.product_id', '=', 'products.id')
        ->where('insurance_product.insurance_id',$company->id)
        ->select('insurance_product.id', 'products.productname as productname')
        ->groupBy('products.id', 'products.productname')  
        ->orderBy('products.productname')
        ->get();
        $insurancevbond = DB::table('insurance_bond')->select('id', 'obilgee_name')
                    ->where('insurance_bond.insurance_id',$company->id)
                    ->groupBy('obilgee_name')
                    ->get();
        $insuranvehelth = DB::table('insurance_helth')->where('insurance_helth.insurance_id',$company->id)->select('id', 'obilgee_name')->get();
        $insuranvelife = DB::table('insurance_life')->where('insurance_life.insurance_id',$company->id)->select('id', 'obilgee_name')->get();
        
         return response()->json(['status' => 'success',
                                'products' => $products,
                                'bond' => $insurancevbond,
                                'health' => $insuranvehelth,
                                'life' => $insuranvelife,
                            ]);
    }
}
