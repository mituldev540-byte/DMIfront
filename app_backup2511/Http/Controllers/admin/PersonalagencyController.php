<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
class PersonalagencyController extends Controller
{
    public function __construct()
    {
      $this->middleware('auth');
    }
    public function index()
    {   
        $Personalmembership = DB::table('personalmembership')->get();
        $Personalagency = DB::table('personalagency')->get();
        return view('Mohan-BA-Admin/personal/personalmembershipagency?tab=out', compact('Personalagency','Personalmembership'));
    }
    public function create()
    {  
        return view('Mohan-BA-Admin/personal/personalmembershipagency?tab=out');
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
        return redirect('Ganesh-Admin/personalmembership?tab=out')->with('success','Agency Due Added Successfully');
    }
    
    public function show($id)
    {
    }

    public function edit($id)
    {
        $Personalagency=DB::table('personalagency')->where('id',$id)->first(); 
        return view('Mohan-BA-Admin.personal.personalmembership?tab=out',compact(['Personalagency']));
    }
     public function getpesonalagency(Request $request)
    {
        $personalagency=DB::table('personalagency')->where('id',$request->id)->first(); 

        return response()->json([
            'success' => true,
            'data' => $personalagency
        ]);
    }
     public function updatepersonalagency(Request $request)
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

        return redirect('Ganesh-Admin/personalmembership?tab=out')->with('success','Agency Due Updated Successfully');   
    }
    public function update(Request $request, $id)
    {
        
        return redirect('Ganesh-Admin/personalmembership')->with('success','Rating Updated Successfully.');   
    }

    public function destroy($id)
    {
        DB::table('personalagency')->where('id',$id)->delete();
        return redirect('Ganesh-Admin/personalmembership?tab=out')->with('success','Agency Due Deleted Successfully.');  
    }
    
}