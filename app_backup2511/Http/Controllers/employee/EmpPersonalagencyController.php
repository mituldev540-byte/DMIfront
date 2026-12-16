<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
class EmpPersonalagencyController extends Controller
{
    public function __construct()
    {
     $this->middleware('auth:employee');
    }
    public function index()
    {   
        $Personalmembership = DB::table('personalmembership')->get();
        $Personalagency = DB::table('personalagency')->get();
        return view('employee/personal/personalmembershipagency?tab=out', compact('Personalagency','Personalmembership'));
    }
    public function create()
    {  
        return view('employee/personal/personalmembershipagency?tab=out');
    }
    public function store(Request $request)
    {
        DB::table('personalagency')->insert([
            'effectivedate' => $request->agencyeffectivedate,
            'price' => $request->agencyprice,
            'currency' => $request->agencycurrency,
            'discount' => $request->agencydiscount,
            'peramount' => $request->agencyperamount,
            'amount' => $request->agencyamount,
            'netprice' => $request->agencynetprice,
            'stopdate' => $request->agencystopdate,
            'reason' => $request->agencyreason,
        ]);
        return redirect('employee/emppersonalmembership?tab=out')->with('success','Agency Due Added Successfully');
    }
    
    public function show($id)
    {
    }

    public function edit($id)
    {
        $Personalagency=DB::table('personalagency')->where('id',$id)->first(); 
        return view('employee.personal.personalmembership?tab=out',compact(['Personalagency']));
    }
     public function empgetpesonalagency(Request $request)
    {
        $personalagency=DB::table('personalagency')->where('id',$request->id)->first(); 

        return response()->json([
            'success' => true,
            'data' => $personalagency
        ]);
    }
     public function empupdatepersonalagency(Request $request)
    {
        DB::table('personalagency')
        ->where('id', $request->editagencyid)
        ->update([
            'effectivedate' => $request->agencyeffectivedate,
            'price' => $request->agencyprice,
            'currency' => $request->agencycurrency,
            'discount' => $request->agencydiscount,
            'peramount' => $request->agencyperamount,
            'amount' => $request->agencyamount,
            'netprice' => $request->agencynetprice,
            'stopdate' => $request->agencystopdate,
            'reason' => $request->agencyreason,
        ]);

        return redirect('employee/emppersonalmembership?tab=out')->with('success','Agency Due Updated Successfully');   
    }
    public function update(Request $request, $id)
    {
        
        return redirect('employee/emppersonalmembership')->with('success','Rating Updated Successfully.');   
    }

    public function destroy($id)
    {
        DB::table('personalagency')->where('id',$id)->delete();
        return redirect('employee/emppersonalmembership?tab=out')->with('success','Agency Due Deleted Successfully.');  
    }
    
}