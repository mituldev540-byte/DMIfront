<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\Accountcode;
use Illuminate\Support\Facades\Response;
use DB;


class AgenthistoryController extends Controller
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
        
       return view('/Mohan-BA-Admin/agenthistory/agenthistory', compact('datains', 'datainb', 'datainh', 'datainl'));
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
    public function agenthistory(Request $request)
    {
            if($request->Period == 'Monthly'){
                $datains = DB::table('commercial_industry')
                        ->where('commercial_industry.wholseller', $request->Companyname)
                        ->whereRaw("MONTH(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int)$request->Month])
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?",  [(int) $request->Year])
                        ->select('commercial_industry.*')
                        ->get();
                $datainb = DB::table('commercial_bond')
                        ->where('commercial_bond.wholseller', $request->Companyname)
                        ->whereRaw("MONTH(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int)$request->Month])
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?",  [(int) $request->Year])
                        ->select('commercial_bond.*')
                        ->get();
                $datainh = DB::table('commercial_health')
                        ->where('commercial_health.wholseller', $request->Companyname)
                        ->whereRaw("MONTH(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int)$request->Month])
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?",  [(int) $request->Year])
                        ->select('commercial_health.*')
                        ->get();
                $datainl = DB::table('commercial_life')
                        ->where('commercial_life.wholseller', $request->Companyname)
                        ->whereRaw("MONTH(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?", [(int)$request->Month])
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?",  [(int) $request->Year])
                        ->select('commercial_life.*')
                        ->get();
            } else if($request->Period == 'Yearly'){
                $datains = DB::table('commercial_industry')
                        ->where('commercial_industry.wholseller', $request->Companyname)
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?",  [(int) $request->Year])
                        ->select('commercial_industry.*')
                        ->get();
                $datainb = DB::table('commercial_bond')
                        ->where('commercial_bond.wholseller', $request->Companyname)
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?",  [(int) $request->Year])
                        ->select('commercial_bond.*')
                        ->get();
                $datainh = DB::table('commercial_health')
                        ->where('commercial_health.wholseller', $request->Companyname)
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?",  [(int) $request->Year])
                        ->select('commercial_health.*')
                        ->get();
                $datainl = DB::table('commercial_life')
                        ->where('commercial_life.wholseller', $request->Companyname)
                        ->whereRaw("YEAR(STR_TO_DATE(transactiondate, '%m/%d/%Y')) = ?",  [(int) $request->Year])
                        ->select('commercial_life.*')
                        ->get();
            } else if($request->Period == 'Custom'){
            
                $datains = DB::table('commercial_industry')
                        ->where('commercial_industry.wholseller', $request->Companyname)
                        ->whereRaw("STR_TO_DATE(transactiondate, '%m/%d/%Y') BETWEEN STR_TO_DATE(?, '%m/%d/%Y') AND STR_TO_DATE(?, '%m/%d/%Y')", [
                            $request->fromDate,
                            $request->toDate
                        ])
                        ->select('commercial_industry.*')
                        ->get();
                $datainb = DB::table('commercial_bond')
                        ->where('commercial_bond.wholseller', $request->Companyname)
                        ->whereRaw("STR_TO_DATE(transactiondate, '%m/%d/%Y') BETWEEN STR_TO_DATE(?, '%m/%d/%Y') AND STR_TO_DATE(?, '%m/%d/%Y')", [
                            $request->fromDate,
                            $request->toDate
                        ])
                        ->select('commercial_bond.*')
                        ->get();
                $datainh = DB::table('commercial_health')
                        ->where('commercial_health.wholseller', $request->Companyname)
                        ->whereRaw("STR_TO_DATE(transactiondate, '%m/%d/%Y') BETWEEN STR_TO_DATE(?, '%m/%d/%Y') AND STR_TO_DATE(?, '%m/%d/%Y')", [
                            $request->fromDate,
                            $request->toDate
                        ])
                        ->select('commercial_health.*')
                        ->get();
                $datainl = DB::table('commercial_life')
                        ->where('commercial_life.wholseller', $request->Companyname)
                        ->whereRaw("STR_TO_DATE(transactiondate, '%m/%d/%Y') BETWEEN STR_TO_DATE(?, '%m/%d/%Y') AND STR_TO_DATE(?, '%m/%d/%Y')", [
                            $request->fromDate,
                            $request->toDate
                        ])
                        ->select('commercial_life.*')
                        ->get();
            }
        return view('/Mohan-BA-Admin/agenthistory/agenthistory', compact('datains', 'datainb', 'datainh', 'datainl'));
    }
    public function getagentProduct(Request $request)
    {
        $products = DB::table('agent_licence_pro')->where('agent_id',$request->AgentAgency)->get();
        
         return response()->json(['status' => 'success', 'products' => $products ]);
    }
    public function getagentCompany(Request $request)
    {
        $companies = collect();
        $insuranceCompanies = collect();

        if ($request->Product == 'Bond') {
            $companies = DB::table('agent_commission_info')
                ->join('insurance_bond', 'agent_commission_info.commission_insurance_company', '=', 'insurance_bond.insurance_id')
                ->where('agent_commission_info.agen_id', $request->AgentAgency)
                ->select('insurance_bond.*', 'agent_commission_info.commission_insurance_company')
                ->get();

            // Get unique insurance_company IDs
            $insuranceCompanyIds = $companies->pluck('commission_insurance_company')->unique();

            // Fetch matching insurance companies
            $insuranceCompanies = DB::table('insurancecompany')
                ->whereIn('id', $insuranceCompanyIds)
                ->get();

        } else if($request->Product == 'Commercial Line'){
            $companies = DB::table('agent_commission_info')
                ->join('insurance_product', 'agent_commission_info.commission_insurance_company', '=', 'insurance_product.insurance_id')
                ->where('agent_commission_info.agen_id', $request->AgentAgency)
                ->select('insurance_product.*', 'agent_commission_info.commission_insurance_company')
                ->get();

            // Get unique insurance_company IDs
            $insuranceCompanyIds = $companies->pluck('commission_insurance_company')->unique();

            // Fetch matching insurance companies
            $insuranceCompanies = DB::table('insurancecompany')
                ->whereIn('id', $insuranceCompanyIds)
                ->get();

        } else if($request->Product == 'Health'){
            $companies = DB::table('agent_commission_info')
                ->join('insurance_helth', 'agent_commission_info.commission_insurance_company', '=', 'insurance_helth.insurance_id')
                ->where('agent_commission_info.agen_id', $request->AgentAgency)
                ->select('insurance_helth.*', 'agent_commission_info.commission_insurance_company')
                ->get();

            // Get unique insurance_company IDs
            $insuranceCompanyIds = $companies->pluck('commission_insurance_company')->unique();

            // Fetch matching insurance companies
            $insuranceCompanies = DB::table('insurancecompany')
                ->whereIn('id', $insuranceCompanyIds)
                ->get();
        } else if($request->Product == 'Life'){
            $companies = DB::table('agent_commission_info')
                ->join('insurance_life', 'agent_commission_info.commission_insurance_company', '=', 'insurance_life.insurance_id')
                ->where('agent_commission_info.agen_id', $request->AgentAgency)
                ->select('insurance_life.*', 'agent_commission_info.commission_insurance_company')
                ->get();

            // Get unique insurance_company IDs
            $insuranceCompanyIds = $companies->pluck('commission_insurance_company')->unique();

            // Fetch matching insurance companies
            $insuranceCompanies = DB::table('insurancecompany')
                ->whereIn('id', $insuranceCompanyIds)
                ->get();
        }

        return response()->json([
            'status' => 'success',
            'companies' => $insuranceCompanies,
        ]);
    }

}
