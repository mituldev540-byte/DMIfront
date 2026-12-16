<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Model\Howtodo;
use App\Model\Employee;
use App\employees\Fscemployee;
use Illuminate\Support\Facades\DB;
use App\Model\Logo;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
class IpaddressController extends Controller
{
   
    public function __construct()
    {
        //$this->middleware('auth:admin');
    }
     public function index()
    { 
       $ipaddress = DB::table('allowed_ips')->orderBy('name','asc')->get();
       return view('Mohan-BA-Admin/ipaddress/index',compact(['ipaddress']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Mohan-BA-Admin/ipaddress/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
     public function store(Request $request)
    {
        //dd($request->all());
        $exists = DB::table('allowed_ips')
            ->where('ip_address', $request->ip_address)
            ->exists();

        if (!$exists) {
                DB::table('allowed_ips')->insert([
                                    'ip_address' => $request->ip_address,
                                    'status' => $request->status,
                                    'name' => $request->name,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
            
                return redirect('Ganesh-Admin/ipaddress')->with('success', 'IP Address Successfully added');
        }else{
            return redirect('Ganesh-Admin/ipaddress')
            ->with('error', 'This IP Address already exists');
        }
                
            }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id,Request $request)
    {
        return View('Mohan-BA-Admin.ipaddress.edit');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
         $ipaddress = DB::table('allowed_ips')->where('id', $id)->first();
        return View('Mohan-BA-Admin.ipaddress.edit',compact(['ipaddress']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        DB::table('allowed_ips')->where('id', $id)->update([
            'ip_address' => $request->ip_address,
            'status' => $request->status,
            'name' => $request->name,
            'updated_at' => now(),
        ]);

        return redirect('Ganesh-Admin/ipaddress')->with('success', 'IP Address updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
      DB::table('allowed_ips')->where('id','=',$id)->delete();

     return redirect('Ganesh-Admin/ipaddress')->with('success','IP Address Delete SuccessFully');
    }
}