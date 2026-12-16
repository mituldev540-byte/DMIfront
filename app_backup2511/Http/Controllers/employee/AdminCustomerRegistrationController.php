<?php



namespace App\Http\Controllers\employee;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\admin\customer_registration;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

class AdminCustomerRegistrationController extends Controller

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

        // echo 'dsawefc';die;

       /*  $inquiries = DB::table('customers')->where('frontend_login','1')->get(); */
        $inquiries = DB::table('customers')->get();

        // print_r($inquiries);die;

        return view('employee/member_registration/member_registration',compact(['inquiries']));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        return view('/employee/customerinquiry/create');

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)

    {

        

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

        

    }



    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        DB::table('tbl_member_inquiry')->where('id',$id)->delete();

        return redirect(route('employeemember_registration.index'))->with('error','Successfully Deleted Inquiry!');

    }

}

