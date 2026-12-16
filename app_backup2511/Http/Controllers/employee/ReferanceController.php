<?php

namespace App\Http\Controllers;
namespace App\Http\Controllers\employee;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReferanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->middleware('auth:employee');
    }
    public function index()
    {
        $user_id  = Auth::user()->id;
       
        $Referance = DB::table('Referance')->where('user_id',$user_id)->get();
        // $logo = Logo::where('id','=',1)->first();
        return view('employee/Referance/Referance',compact(['Referance']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('employee/Referance/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user_id  = Auth::user()->id;
        $this->validate($request,['uplode' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',]); 
      if($request->hasFile('uplode'))
      {
    //    $filname = $request->uplode->getClientOriginalName();
       
    //    $request->uplode->move('public/uplode', $filname);
       $s3Path = s3_upload($request->file('uplode'), 'public_main/uplode');
         $filname = basename($s3Path);
   }
   else
   { 
      $filname ='';
  }  
        $Referance_name= $request->Referance_name;
        $regarding= $request->regarding;
        $description= $request->description;
        $note= $request->note;
        $Referance = DB::table('Referance')->insert([
                'Referance_name' => $Referance_name,
                'regarding'      => $regarding,
                'description'    => $description,
                'note'           => $note,
                'uplode'         => $filname,
                'user_id'        => $user_id,
            ]);
        return redirect()->route('empReferance.index')->with('success','Successfully insert Reference');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $Referances = DB::table('Referance')->where('id',$id)->first(); ;
        //$notes = DB::table('schedulesetup_notes')->where('she_setup_id','=',$id)->get();
        return View('employee.Referance.edit',compact(['Referances']));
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

        $Referance_name= $request->Referance_name;
    $regarding= $request->regarding;
    $description= $request->description;
    $note= $request->note;
        $this->validate($request,['uplode' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',]); 
        if($request->hasFile('uplode'))
        {
        //  $filname = $request->uplode->getClientOriginalName();
        //  $request->uplode->move('public/uplode', $filname);
         $s3Path = s3_upload($request->file('uplode'), 'public_main/uplode');
         $filname = basename($s3Path);
         $returnValue = DB::table('Referance')->where('id', '=', $id)
         ->update([ 
               'Referance_name' =>$Referance_name,
               'regarding' =>$regarding,
               'description' =>$description,
               'note' =>$note,
               'uplode' =>$filname,
               

         ]);
     }
     else
     { 
        $returnValue = DB::table('Referance')->where('id', '=', $id)
                ->update([ 
                      'Referance_name' =>$Referance_name,
                      'regarding' =>$regarding,
                      'description' =>$description,
                      'note' =>$note,
                     
                      

                ]);
    } 
    
        
       

        return redirect()->route('empReferance.index')->with('success','Successfully update Reference');               
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('Referance')->where('id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Reference'); 
    }
}
