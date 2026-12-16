<?php
namespace App\Http\Controllers\customer;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\User;

use App\customer\customerprofile;

use App\admin\quote_admin;

use Auth;

class AdminfaqController extends Controller

{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()

    {

        $this->middleware('auth:customer');

    } 
    public function index()
    {
        $faqs = DB::table('faq')->orderBy('created_at','desc')->get();
        return view('customer/faq/faq',compact(['faqs']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('customer/faq/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $question= $request->question;
        $answer= $request->answer;
        $View_Access_FSC_Employee= $request->View_Access_FSC_Employee;
        $View_Access_Client= $request->View_Access_Client;
        $View_Access_Client_Employee= $request->View_Access_Client_Employee;
       
       $faqs = DB::table('faq')->insert([
                    'question'                  => $question,
                    'answer'                    => $answer,
                    'View_Access_FSC_Employee'  => $View_Access_FSC_Employee,
                    'View_Access_Client'        => $View_Access_Client,
                    'View_Access_Client_Employee' => $View_Access_Client_Employee,
                ]);
        return redirect()->route('faq.index')->with('success','Successfully insert FAQ');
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
        $faqs = DB::table('faq')->where('id',$id)->first(); ;
        //$notes = DB::table('schedulesetup_notes')->where('she_setup_id','=',$id)->get();
        return View('customer.faq.edit',compact(['faqs']));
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
        $question= $request->question;
        $answer= $request->answer;
        $View_Access_FSC_Employee= $request->View_Access_FSC_Employee;
        $View_Access_Client= $request->View_Access_Client;
        $View_Access_Client_Employee= $request->View_Access_Client_Employee;
        
        $returnValue = DB::table('faq')->where('id', '=', $id)
                ->update([ 
                      'question' =>$question,
                      'answer' =>$answer,
                      'View_Access_FSC_Employee' =>$View_Access_FSC_Employee,
                      'View_Access_Client' =>$View_Access_Client,
                      'View_Access_Client_Employee' =>$View_Access_Client_Employee,
                ]);

        return redirect()->route('faq.index')->with('success','Successfully update FAQ');               
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $ids
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('faq')->where('id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted FAQ'); 
    }
}
