<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\Accountcode;
use Illuminate\Support\Facades\Response;
use DB;


class MemberhistoryController extends Controller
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

       return view('/Mohan-BA-Admin/memberhistory/memberhistory', compact('datains', 'datainb', 'datainh', 'datainl'));
    }
    public function create()
    {
        $accountcode = DB::table('member_history')->orderBy('name', 'asc')->get(); 
     return view('/Mohan-BA-Admin/memberhistory/create',compact('accountcode'));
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
    return View::make('/Mohan-BA-Admin/memberhistory/accountcode', compact('accountcode'));
    }
    public function edit($id)
    {     
        $accountcode1 = Accountcode::orderBy('accountcode', 'asc')->get(); 
        $accountcode = Accountcode::where('id',$id)->first();    
        return View('/Mohan-BA-Admin.memberhistory.edit',compact(['accountcode','accountcode1']));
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
    public function memberhistory(Request $request)
    {
        if($request->Product == 'All') {
            if($request->Period == 'Monthly'){
                if($request->Month == 'All' && $request->Year == 'All'){

                    $datains = DB::table('commercial_industry')
                            ->leftJoin('producttypeInsurance', 'commercial_industry.member_id', '=', 'producttypeInsurance.memberid')
                            ->where('commercial_industry.member_id', $request->Member)
                            ->select('commercial_industry.*')
                            ->groupBy('commercial_industry.id')
                            ->get();
                    $datainb = DB::table('commercial_bond')
                            ->leftJoin('producttypeInsurance', 'commercial_bond.member_id', '=', 'producttypeInsurance.memberid')
                            ->where('commercial_bond.member_id', $request->Member)
                            ->select('commercial_bond.*')
                            ->groupBy('commercial_bond.id')
                            ->get();
                    $datainh = DB::table('commercial_health')
                            ->leftJoin('producttypeInsurance', 'commercial_health.member_id', '=', 'producttypeInsurance.memberid')
                            ->where('commercial_health.member_id', $request->Member)
                            ->select('commercial_health.*')
                            ->groupBy('commercial_health.id')
                            ->get();
                    $datainl = DB::table('commercial_life')
                            ->leftJoin('producttypeInsurance', 'commercial_life.member_id', '=', 'producttypeInsurance.memberid')
                            ->where('commercial_life.member_id', $request->Member)
                            ->select('commercial_life.*')
                            ->groupBy('commercial_life.id')
                            ->get();
                } else {
                    $datains = DB::table('commercial_industry')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_industry.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_industry.member_id', $request->Member)
                    ->whereRaw(
                        "MONTH(STR_TO_DATE(commercial_industry.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Month]
                    )
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_industry.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_industry.*')
                    ->groupBy('commercial_industry.id')
                    ->get();

                $datainb = DB::table('commercial_bond')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_bond.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_bond.member_id', $request->Member)
                    ->whereRaw(
                        "MONTH(STR_TO_DATE(commercial_bond.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Month]
                    )
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_bond.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_bond.*')
                    ->groupBy('commercial_bond.id')
                    ->get();

                $datainh = DB::table('commercial_health')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_health.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_health.member_id', $request->Member)
                    ->whereRaw(
                        "MONTH(STR_TO_DATE(commercial_health.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Month]
                    )
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_health.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_health.*')
                    ->groupBy('commercial_health.id')
                    ->get();

                $datainl = DB::table('commercial_life')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_life.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_life.member_id', $request->Member)
                    ->whereRaw(
                        "MONTH(STR_TO_DATE(commercial_life.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Month]
                    )
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_life.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_life.*')
                    ->groupBy('commercial_life.id')
                    ->get();
                }
            }  else if($request->Period == 'Yearly') {
                if($request->Year == 'All'){

                    $datains = DB::table('commercial_industry')
                            ->leftJoin('producttypeInsurance', 'commercial_industry.member_id', '=', 'producttypeInsurance.memberid')
                            ->where('commercial_industry.member_id', $request->Member)
                            ->select('commercial_industry.*')
                            ->groupBy('commercial_industry.id')
                            ->get();
                    $datainb = DB::table('commercial_bond')
                            ->leftJoin('producttypeInsurance', 'commercial_bond.member_id', '=', 'producttypeInsurance.memberid')
                            ->where('commercial_bond.member_id', $request->Member)
                            ->select('commercial_bond.*')
                            ->groupBy('commercial_bond.id')
                            ->get();
                    $datainh = DB::table('commercial_health')
                            ->leftJoin('producttypeInsurance', 'commercial_health.member_id', '=', 'producttypeInsurance.memberid')
                            ->where('commercial_health.member_id', $request->Member)
                            ->select('commercial_health.*')
                            ->groupBy('commercial_health.id')
                            ->get();
                    $datainl = DB::table('commercial_life')
                            ->leftJoin('producttypeInsurance', 'commercial_life.member_id', '=', 'producttypeInsurance.memberid')
                            ->where('commercial_life.member_id', $request->Member)
                            ->select('commercial_life.*')
                            ->groupBy('commercial_life.id')
                            ->get();
                } else {

                        $datains = DB::table('commercial_industry')
                            ->leftJoin(
                                'producttypeInsurance',
                                'commercial_industry.member_id',
                                '=',
                                'producttypeInsurance.memberid'
                            )
                            ->where('commercial_industry.member_id', $request->Member)
                            ->whereRaw("YEAR(STR_TO_DATE(commercial_industry.transactiondate, '%m/%d/%Y')) = ?",[(int) $request->Year]
                            )
                            ->select('commercial_industry.*')
                            ->groupBy('commercial_industry.id')
                            ->get();


                        $datainb = DB::table('commercial_bond')
                            ->leftJoin(
                                'producttypeInsurance',
                                'commercial_bond.member_id',
                                '=',
                                'producttypeInsurance.memberid'
                            )
                            ->where('commercial_bond.member_id', $request->Member)
                            ->whereRaw(
                                "YEAR(STR_TO_DATE(commercial_bond.transactiondate, '%m/%d/%Y')) = ?",
                                [(int) $request->Year]
                            )
                            ->select('commercial_bond.*')
                            ->groupBy('commercial_bond.id')
                            ->get();


                        $datainh = DB::table('commercial_health')
                            ->leftJoin(
                                'producttypeInsurance',
                                'commercial_health.member_id',
                                '=',
                                'producttypeInsurance.memberid'
                            )
                            ->where('commercial_health.member_id', $request->Member)
                            ->whereRaw(
                                "YEAR(STR_TO_DATE(commercial_health.transactiondate, '%m/%d/%Y')) = ?",
                                [(int) $request->Year]
                            )
                            ->select('commercial_health.*')
                            ->groupBy('commercial_health.id')
                            ->get();


                        $datainl = DB::table('commercial_life')
                            ->leftJoin(
                                'producttypeInsurance',
                                'commercial_life.member_id',
                                '=',
                                'producttypeInsurance.memberid'
                            )
                            ->where('commercial_life.member_id', $request->Member)
                            ->whereRaw(
                                "YEAR(STR_TO_DATE(commercial_life.transactiondate, '%m/%d/%Y')) = ?",
                                [(int) $request->Year]
                            )
                            ->select('commercial_life.*')
                            ->groupBy('commercial_life.id')
                            ->get();
                    }
            }

        } else {
            if ($request->Period == 'Monthly') {

                $datains = DB::table('commercial_industry')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_industry.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_industry.member_id', $request->Member)
                    ->where('producttypeInsurance.name', $request->Product)
                    ->whereRaw(
                        "MONTH(STR_TO_DATE(commercial_industry.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Month]
                    )
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_industry.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_industry.*')
                    ->get();


                $datainb = DB::table('commercial_bond')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_bond.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_bond.member_id', $request->Member)
                    ->where('producttypeInsurance.name', $request->Product)
                    ->whereRaw(
                        "MONTH(STR_TO_DATE(commercial_bond.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Month]
                    )
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_bond.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_bond.*')
                    ->get();


                $datainh = DB::table('commercial_health')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_health.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_health.member_id', $request->Member)
                    ->where('producttypeInsurance.name', $request->Product)
                    ->whereRaw(
                        "MONTH(STR_TO_DATE(commercial_health.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Month]
                    )
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_health.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_health.*')
                    ->get();


                $datainl = DB::table('commercial_life')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_life.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_life.member_id', $request->Member)
                    ->where('producttypeInsurance.name', $request->Product)
                    ->whereRaw(
                        "MONTH(STR_TO_DATE(commercial_life.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Month]
                    )
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_life.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_life.*')
                    ->get();
            } else if ($request->Period == 'Yearly') {

                $datains = DB::table('commercial_industry')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_industry.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_industry.member_id', $request->Member)
                    ->where('producttypeInsurance.name', $request->Product)
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_industry.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_industry.*')
                    ->get();


                $datainb = DB::table('commercial_bond')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_bond.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_bond.member_id', $request->Member)
                    ->where('producttypeInsurance.name', $request->Product)
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_bond.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_bond.*')
                    ->get();


                $datainh = DB::table('commercial_health')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_health.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_health.member_id', $request->Member)
                    ->where('producttypeInsurance.name', $request->Product)
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_health.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_health.*')
                    ->get();


                $datainl = DB::table('commercial_life')
                    ->leftJoin(
                        'producttypeInsurance',
                        'commercial_life.member_id',
                        '=',
                        'producttypeInsurance.memberid'
                    )
                    ->where('commercial_life.member_id', $request->Member)
                    ->where('producttypeInsurance.name', $request->Product)
                    ->whereRaw(
                        "YEAR(STR_TO_DATE(commercial_life.transactiondate, '%m/%d/%Y')) = ?",
                        [(int) $request->Year]
                    )
                    ->select('commercial_life.*')
                    ->get();
            } else if ($request->Period == 'Custom') {

                    $datains = DB::table('commercial_industry')
                        ->leftJoin(
                            'producttypeInsurance',
                            'commercial_industry.member_id',
                            '=',
                            'producttypeInsurance.memberid'
                        )
                        ->where('commercial_industry.member_id', $request->Member)
                        ->where('producttypeInsurance.name', $request->Product)
                        ->whereRaw(
                            "STR_TO_DATE(commercial_industry.transactiondate, '%m/%d/%Y')
                            BETWEEN STR_TO_DATE(?, '%m/%d/%Y')
                            AND STR_TO_DATE(?, '%m/%d/%Y')",
                            [
                                $request->fromDate,
                                $request->toDate
                            ]
                        )
                        ->select('commercial_industry.*')
                        ->get();


                    $datainb = DB::table('commercial_bond')
                        ->leftJoin(
                            'producttypeInsurance',
                            'commercial_bond.member_id',
                            '=',
                            'producttypeInsurance.memberid'
                        )
                        ->where('commercial_bond.member_id', $request->Member)
                        ->where('producttypeInsurance.name', $request->Product)
                        ->whereRaw(
                            "STR_TO_DATE(commercial_bond.transactiondate, '%m/%d/%Y')
                            BETWEEN STR_TO_DATE(?, '%m/%d/%Y')
                            AND STR_TO_DATE(?, '%m/%d/%Y')",
                            [
                                $request->fromDate,
                                $request->toDate
                            ]
                        )
                        ->select('commercial_bond.*')
                        ->get();


                    $datainh = DB::table('commercial_health')
                        ->leftJoin(
                            'producttypeInsurance',
                            'commercial_health.member_id',
                            '=',
                            'producttypeInsurance.memberid'
                        )
                        ->where('commercial_health.member_id', $request->Member)
                        ->where('producttypeInsurance.name', $request->Product)
                        ->whereRaw(
                            "STR_TO_DATE(commercial_health.transactiondate, '%m/%d/%Y')
                            BETWEEN STR_TO_DATE(?, '%m/%d/%Y')
                            AND STR_TO_DATE(?, '%m/%d/%Y')",
                            [
                                $request->fromDate,
                                $request->toDate
                            ]
                        )
                        ->select('commercial_health.*')
                        ->get();


                    $datainl = DB::table('commercial_life')
                        ->leftJoin(
                            'producttypeInsurance',
                            'commercial_life.member_id',
                            '=',
                            'producttypeInsurance.memberid'
                        )
                        ->where('commercial_life.member_id', $request->Member)
                        ->where('producttypeInsurance.name', $request->Product)
                        ->whereRaw(
                            "STR_TO_DATE(commercial_life.transactiondate, '%m/%d/%Y')
                            BETWEEN STR_TO_DATE(?, '%m/%d/%Y')
                            AND STR_TO_DATE(?, '%m/%d/%Y')",
                            [
                                $request->fromDate,
                                $request->toDate
                            ]
                        )
                        ->select('commercial_life.*')
                        ->get();
                }
        }
        return view('/Mohan-BA-Admin/memberhistory/memberhistory', compact('datains', 'datainb', 'datainh', 'datainl'));
    }
    public function getmemberProduct(Request $request)
    {
        
        $products = DB::table('producttypeInsurance')->where('memberid', $request->Member)->get();

        return response()->json(['status' => 'success', 'products' => $products ]);
    }
}
