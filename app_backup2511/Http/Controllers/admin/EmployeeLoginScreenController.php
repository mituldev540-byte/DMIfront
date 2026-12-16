<?php



namespace App\Http\Controllers\admin;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\employee_screen;

use App\User;


use Illuminate\Support\Facades\DB;



class EmployeeLoginScreenController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function __construct()

    {

      $this->middleware('auth');

    }



    public function index()

    {

        $employee = employee_screen::All();

        return view('Mohan-BA-Admin/employee-screen/employee',compact('employee'));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        return view('Mohan-BA-Admin/employee-screen/create');

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)

    {

        $this->validate($request,[

            'details'=>'required',

            'photo'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',   

        ]);



        if($request->hasFile('photo'))

        {

         $filname = $request->photo->getClientOriginalName();

          s3_upload(
                $request->photo,
                'public_main/employeescreen',
                's3',
                $filname
            );

        }        



        $employee = new employee_screen;

        $employee->details = $request->details;      

        $employee->photo = $filname;



        $employee->save();

        return redirect(route('employee-setup.index'))->with('success', 'Employee Login Image Successfully Add');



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

        

        $employee = employee_screen::where('id',$id)->first(); 

        return View('Mohan-BA-Admin.employee-screen.edit',compact('employee'));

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



        $this->validate($request,[

            'details'=>'required',

        ]);

        if($request->hasFile('photo'))

        {

         $filname = $request->photo->getClientOriginalName();

            s3_upload(
                $request->photo,
                'public_main/employeescreen',
                's3',
                $filname
            );

        }  

        else

        {

            $filname = $request->slider_image1;   

        }      



        $employee  = employee_screen::find($id);

        $employee->details = $request->details;      

        $employee->photo = $filname;



        $employee->update();

        return redirect(route('employee-setup.index'))->with('success', 'Employee Login Image Successfully Update');

       

    }



    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        employee_screen::where('id',$id)->delete();

        return redirect(route('employee-setup.index'));

    }

}

