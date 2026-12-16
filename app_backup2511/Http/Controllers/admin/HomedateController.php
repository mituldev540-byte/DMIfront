<?php

namespace App\Http\Controllers;
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
 
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HomedateController extends Controller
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
        // Fetch the homepage date from the database
        $Referance = DB::table('tbl_homepage_date')->first();
        /* dd($Referance);
        exit(); */
        
        // Pass the data to the view
        return view('Mohan-BA-Admin.homepagedate.homepagedate', compact('Referance'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('homepagedate/Referance/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user_id = Auth::user()->id;
        /* dd($user_id);
        exit(); */
       
        $home_page_date = $request->input('home_page_date');
        /* $id = $request->input('id');  */
    
        if ($user_id) {
            
            $updated = DB::table('tbl_homepage_date')
                ->where('id', $user_id)
                ->update([
                    'home_page_date' => $home_page_date,
                ]);
                
    
            if ($updated) {
                return back()->with('success', 'Successfully Updated Reference');
            } else {
                return back()->with('success', 'Successfully Updated Reference');
            }
        } else {
            $inserted = DB::table('tbl_homepage_date')->insert([
                'home_page_date' => $home_page_date,
            ]);
        
            if ($inserted) {
                return back()->with('success', 'Successfully inserted Reference');
            } else {
                return back()->with('success', 'Successfully inserted Reference');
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
        $Referances = DB::table('Referance')->where('id',$id)->first();
        return View('homepagedate.Referance.edit',compact(['Referances']));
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
    if ($request->hasFile('uplode')) {

        $filname = $request->uplode->getClientOriginalName();

        s3_upload(
            $request->uplode,
            'internal/uplode',
            's3',
            $filname
        );

        $returnValue = DB::table('Referance')
            ->where('id', '=', $id)
            ->update([
                'Referance_name' => $Referance_name,
                'regarding'      => $regarding,
                'description'    => $description,
                'note'           => $note,
                'uplode'         => $filname,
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
