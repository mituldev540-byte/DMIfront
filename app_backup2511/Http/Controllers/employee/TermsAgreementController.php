<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TermsAgreement;
use Illuminate\Support\Facades\DB;

class TermsAgreementController extends Controller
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
        $termsagreement = TermsAgreement::All();
        return view('/employee/terms-agreement/termsagreement',compact('termsagreement'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $panel_list  = DB::table('panel_master')->select('title')->get();
        return view('/employee/terms-agreement/create',compact('panel_list'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $termsagreement= new TermsAgreement;
        $termsagreement->title=$request->title;
        $termsagreement->description=$request->description;
        $termsagreement->location=$request->location;
        $termsagreement->panel_title=$request->panel_title;
        $termsagreement->save();
       return redirect('employee/emptermsagreement')->with('success','Seccessfully add Terms & Agreement');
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
        $termsagreement = TermsAgreement::where('id',$id)->first(); 
        $panel_list  = DB::table('panel_master')->select('id','title')->get();
        return view('/employee/terms-agreement/edit',compact(['termsagreement','panel_list']));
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
        $termsagreement= TermsAgreement::find($id);
        $termsagreement->title=$request->title;
        $termsagreement->description=$request->description;
        $termsagreement->location=$request->location;
        $termsagreement->panel_title=$request->panel_title;
        $termsagreement->save();
       return redirect('employee/emptermsagreement')->with('success','Seccessfully edit Terms & Agreement');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        TermsAgreement::where('id',$id)->delete();
         return redirect('employee/emptermsagreement')->with('success','Seccessfully Deleted Terms & Agreement');
    }
    
    public function addpanelname(){
        $new_panel_title = $_POST['new_panel_title'];
        $returnValue = DB::table('panel_master')
                            ->insert([ 
                                      'title' =>$new_panel_title
                                ]);
            return response()->json([
            'status'     => 'success',
             'new_panel_title'     => $new_panel_title
             ]);
    }

    public function updatelists(Request $request)
    {
        $title_id = $request->input('fromToId');
        $newtype = $request->input('title');

        // Check if the record exists
        $title = DB::table('panel_master')->where('id', $title_id)->first();
        
        if (!$title) {
            return response()->json(['success' => false, 'message' => 'Title not found']);
        }

        // Update the record
        DB::table('panel_master')
            ->where('id', $title_id)
            ->update(['title' => $newtype]);

        return response()->json(['success' => true, 'message' => 'Updated Successfully']);
    }
    
    public function deletepanelname(Request $request){
        
        DB::table('panel_master')->where('id', '=', $request->id)->delete();
           
        return response()->json([
            'status'     => 'success',
            
             ]);
    } 

}
