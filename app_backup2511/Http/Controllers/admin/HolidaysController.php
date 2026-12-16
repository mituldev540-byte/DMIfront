<?php



namespace App\Http\Controllers\admin;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\taxfederal;

use App\Models\Holiday;

use App\Models\taxfederalstate;

use Illuminate\Support\Facades\DB;

class HolidaysController extends Controller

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

        // $price = taxfederal::All();

        $price = DB::table('holidays')->get();

        return view('Mohan-BA-Admin/holidays/holidays', compact(['price']));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

    //   $position = holidays::All();

       return view('Mohan-BA-Admin/holidays/create');

    }





    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)

    {
      //print_r($request->all());
      //exit();
        $this->validate($request,[

            'holiday_type' => 'required',

            'holiday_name' => 'required',

            'holiday_date' => 'required',

        ]);

       

        $holiday_name = $request->holiday_name;

        $customize_date = $request->customize_date;

        $holiday_date = $request->holiday_date;

        $holiday_type = $request->holiday_type;

       

      

       $returnValue = DB::table('holidays')

                    ->insert([ 

                              'holiday_name' =>$holiday_name,

                              'customize_date' =>$customize_date,

                              'holiday_date' =>$holiday_date,

                              'holiday_type' =>$holiday_type,    

                        ]); 

        return redirect('Ganesh-Admin/holidays')->with('success','Success fully add Holiday');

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

        $holiday = Holiday::where('id',$id)->first(); 

        return View('Mohan-BA-Admin.holidays.edit',compact(['holiday']));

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

            'holiday_type' => 'required',

            'holiday_name' => 'required',

            'holiday_date' => 'required',

        ]);



        $holiday  = Holiday::find($id);

        $holiday->holiday_type= $request->holiday_type;

        $holiday->holiday_name= $request->holiday_name;

        $holiday->customize_date= $request->customize_date;

        $holiday->holiday_date= $request->holiday_date;

        $holiday->update();

        return redirect('Ganesh-Admin/holidays')->with('success','Success fully update Federal');

    }





 public function statefaddelete($id)

    { 

       $logoStatus = taxfederalstate::findOrFail($id);

       taxfederalstate::where('id',$id)->delete();

       return redirect('Ganesh-Admin/taxfederal')->with('error','Your Record Deleted Successfully');

    }

    

    

    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        Holiday::where('id',$id)->delete();

        return redirect('Ganesh-Admin/holidays');

    }

}

