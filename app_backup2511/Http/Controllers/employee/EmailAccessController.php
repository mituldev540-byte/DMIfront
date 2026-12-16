<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use App\Models\customer;

class EmailAccessController extends Controller

{

    public function __construct()

    {

      $this->middleware('auth:employee');

    }  

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index()

    {   

        
        $emailtelephone = DB::table('email_telephone')->get();

        return view('employee/emailaccess/emailaccess',compact(['emailtelephone']));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {  

        

       return view('employee/emailaccess/create');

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

        return redirect('employee/emailaccess')->with('success','Successfully insert Emailaccess');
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

    {
        $emailtelephone = DB::table('email_telephone')->where('id',$id)->first(); ;
        /* return view('Mohan-BA-Admin.Email_Phone.edit',compact(['emailtelephone'])); */
        return view('employee.emailaccess.edit',compact(['emailtelephone']));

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
     
        return redirect('employee/emailaccess')->with('success','Successfully update Email Phone');   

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

        return redirect('employee/emailaccess')->with('success','Success fully Deleted Emailaccess'); 

    }

}

