<?php

namespace App\Http\Controllers;
namespace App\Http\Controllers\employee;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class HomedateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:employee');
    }
    
    
    public function index()
    {       
        $Referance = DB::table('tbl_homepage_date')->first();
        return view('employee/homepagedate/homepagedate',compact(['Referance'])); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('employee/homepagedate/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    $home_page_date = $request->input('home_page_date');
    $id = $request->input('id');

    if ($id) {
        $updated = DB::table('tbl_homepage_date')
            ->where('id', $id)
            ->update([
                'home_page_date' => $home_page_date,
            ]);

        if ($updated) {
            return back()->with('success', 'Successfully Updated Reference');
        } else {
            return back()->with('error', 'Failed to Update Reference');
        }
    } else {
        $inserted = DB::table('tbl_homepage_date')->insert([
            'home_page_date' => $home_page_date,
        ]);

        if ($inserted) {
            return back()->with('success', 'Successfully Inserted Reference');
        } else {
            return back()->with('error', 'Failed to Insert Reference');
        }
    }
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
        $Referances = DB::table('tbl_homepage_date')->where('id',$id)->first();
        return View('employee.homepagedate.edit',compact(['Referances']));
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
         $returnValue = DB::table('tbl_homepage_date')->where('id', '=', $id)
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
        $returnValue = DB::table('tbl_homepage_date')->where('id', '=', $id)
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
        DB::table('tbl_homepage_date')->where('id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Reference'); 
    }
}
