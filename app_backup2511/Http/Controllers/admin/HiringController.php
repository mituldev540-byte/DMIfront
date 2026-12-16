<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\hiring;
use DB;

use Auth;
class HiringController extends Controller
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
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $insurance = hiring::All();
        return view('/Mohan-BA-Admin/hiring/hiring',compact('insurance'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('/Mohan-BA-Admin/hiring/create');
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
            //'postdate' => 'required',
            'position_name' => 'required',
            'city' => 'required',
            'type' => 'required',
            //'country' => 'required',
        ]);
// $request->postdate;
        $insurance= new hiring;
        $insurance->postdate=$request->postdate;
        $insurance->position_name=$request->position_name;
        $insurance->jobtype=$request->type;
        $insurance->country=$request->country;
        $insurance->state=$request->state;
        $insurance->city=$request->city;
       $insurance->link=$request->link;
        $insurance->description=$request->description;
        $insurance->save();
       return redirect('Ganesh-Admin/hiring')->with('success','Seccessfully add Insurance Company');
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
        $insurance = hiring::where('id',$id)->first(); 
        return view('/Mohan-BA-Admin/hiring/edit',compact(['insurance']));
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
        $insurance= hiring::find($id);
        $insurance->postdate=$request->postdate;
        $insurance->position_name=$request->position_name;
        $insurance->jobtype=$request->type;
        $insurance->country=$request->country;
        $insurance->state=$request->state;
        $insurance->city=$request->city;
        $insurance->link=$request->link;
        $insurance->description=$request->description; 
        $insurance->update();
        return redirect('Ganesh-Admin/hiring')->with('success','Seccessfully add Insurance Company');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        hiring::where('id',$id)->delete();
        return redirect(route('hiring.index'));
    }
}
