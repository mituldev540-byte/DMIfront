<?php
namespace App\Http\Controllers\brokeragent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use App\admin\customer;
class EmailAccessController extends Controller
{
    public function __construct()
    {
      $this->middleware('auth:agent');
    }  
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        $emailtelephone = DB::table('email_telephone')->get();
        return view('broker-agent/emailaccess/emailaccess',compact(['emailtelephone']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {  
        
       return view('broker-agent/emailaccess/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         
        $main_email= $request->main_email;
        $main_telephone= $request->main_telephone;
        $main_fax= $request->main_fax;
        $password = bcrypt($request->password); 
        $name= $request->name;
        $address= $request->address;
        $created_at= $request->now;

         $Referance = DB::table('email_telephone')->insert([
            'main_email' => $main_email,
            'main_telephone' => $main_telephone,
            'main_fax' => $main_fax,
            'password' => $password,
            'name' => $name,
            'address' => $address,
            'created_at' => $created_at,
        ]);

        return redirect('broker-agent/agentemailaccess')->with('success','Successfully insert Email/Telephone');

    }

    
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function edit($id)
    {    $emailtelephone = DB::table('email_telephone')->where('id',$id)->first();
        return view('broker-agent/emailaccess/edit',compact(['emailtelephone']));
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
        
        $name= $request->name;
    $main_email= $request->main_email;
    $main_telephone= $request->main_telephone;
    $main_fax= $request->main_fax;
    $address= $request->address;
    $created_at= $request->now;
        
         $returnValue = DB::table('email_telephone')->where('id', '=', $id)
         ->update([ 
               'name' =>$name,
               'main_email' =>$main_email,
               'main_telephone' =>$main_telephone,
               'main_fax' =>$main_fax,
               'address' =>$address,
               'created_at' =>$created_at,
         ]);
     
        return redirect('broker-agent/agentemailaccess')->with('success','Successfully update Email Access');  

    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('email_telephone')->where('id', '=',$id)->delete();
        return redirect('broker-agent/agentemailaccess')->with('success','Success fully Deleted Emailaccess'); 
    }
}
