<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class EmpPersonalmembershipController extends Controller
{
    public function __construct()
    {
        
        $this->middleware('auth:employee');
    }
    public function index()
    {   
        $Personalmembership = DB::table('personalmembership')->get();
        $Personalagency = DB::table('personalagency')->get();
        return view('employee/personal/personalmembershipagency', compact('Personalmembership','Personalagency'));
    }
    public function create()
    {  
        return view('Mohan-BA-Admin/personal/personalmembershipagency');
    }
    public function store(Request $request)
    {
        DB::table('personalmembership')->insert([
            'effectivedate' => $request->effectivedate,
            'price' => $request->price,
            'currency' => $request->currency,
            'discount' => $request->discount,
            'peramount' => $request->peramount,
            'amount' => $request->amount,
            'netprice' => $request->netprice,
            'stopdate' => $request->stopdate,
            'reason' => $request->reason,
        ]);
        return redirect('employee/emppersonalmembership')->with('success','MemberShip Due Added Successfully');   
    }
    
    public function show($id)
    {
    }

    public function edit($id)
    {
        $personalmembership=DB::table('personalmembership')->where('id',$id)->first(); 
        return view('Mohan-BA-Admin.personal.personalmembership',compact(['personalmembership']));
    }

    public function empgetpesonalmebership(Request $request)
    {
        $personalmembership=DB::table('personalmembership')->where('id',$request->id)->first(); 

        return response()->json([
            'success' => true,
            'data' => $personalmembership
        ]);
    }

    public function update(Request $request, $id)
    {
        return redirect('Ganesh-Admin/personalmembership')->with('success','Rating Updated Successfully.');   
    }

    public function empupdatepersonalmembership(Request $request)
    {
        DB::table('personalmembership')
        ->where('id', $request->editmemberid)
        ->update([
            'effectivedate' => $request->effectivedate,
            'price' => $request->price,
            'currency' => $request->currency,
            'discount' => $request->discount,
            'peramount' => $request->peramount,
            'amount' => $request->amount,
            'netprice' => $request->netprice,
            'stopdate' => $request->stopdate,
            'reason' => $request->reason,
        ]);

        return redirect('employee/emppersonalmembership')->with('success','MemberShip Due Updated Successfully');   
    }

    public function destroy($id)
    {
        DB::table('personalmembership')->where('id',$id)->delete();
        return redirect('employee/emppersonalmembership')->with('success','Membership Due Deleted Successfully.'); 
    }
    public function empaddcurrency(Request $request)
    { 

        $currencys = $request->input('currencys');
        $lastInsertedId = DB::table('Currency')->insertGetId(['currency' => $currencys]);

        // Respond with a JSON indicating success
        return Response::json(['status' => 'success','id'=>$lastInsertedId]);
    }
    public function empupdatecurrency(Request $request)
    {
        $updatecurrencyid = $request->input('updatecurrencyid');
        $updatecurrency = $request->input('updatecurrency');

        // Update the record in the database
        $affected = DB::table('Currency')
                    ->where('id', $updatecurrencyid)
                    ->update(['currency' => $updatecurrency]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    public function empdeletecurrency(Request $request)
    {
        $Id = $request->input('id');

        // Delete the record from the database
        $deleted = DB::table('Currency')->where('id', $Id)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
}