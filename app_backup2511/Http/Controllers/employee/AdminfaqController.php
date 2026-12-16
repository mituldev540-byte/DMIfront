<?php

namespace App\Http\Controllers\employee;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use Illuminate\Http\Request;

class AdminfaqController extends Controller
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
        $faqs = DB::table('faq')->orderBy('created_at','desc')->get();
        return view('/employee/faq/faq',compact(['faqs']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('/employee/faq/create');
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
        $View_Access_FSC_Employee = 1;
       
        $faqs = DB::table('faq')->insert([
                'question'               => $question,
                'answer'                 => $answer,
                'View_Access_FSC_Employee' => $View_Access_FSC_Employee,
            ]);
        return redirect()->route('empfaq.index')->with('success','Successfully insert FAQ');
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
        return View('employee.faq.edit',compact(['faqs']));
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
        $View_Access_FSC_Employee = 1;
        
        $returnValue = DB::table('faq')->where('id', '=', $id)
                ->update([ 
                      'question' =>$question,
                      'answer' =>$answer,
                      'View_Access_FSC_Employee' =>$View_Access_FSC_Employee,
                      
                ]);

        return redirect()->route('empfaq.index')->with('success','Successfully update FAQ');               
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
    public function getfaq(Request $request)
    {
        $alldetails=$request->all();

        $query = $request->input('notes');

        $clientdetails = DB::table('faq')
            ->where('question', 'like', "%$query%")
            ->get();
        $alldisdata=[];
        $i=1;
        foreach($clientdetails as $clientdetail)
        {
           $clientname=$clientdetail->question;
                $alldisdata[]='<tr>
                    <td>'.$clientdetail->question.'</td>
                    <td>'.$clientdetail->answer.'</td>
                    
                </tr>';
                $i++;
        }
                
        $flashArr = array('status' => 'success', 'result' =>$alldisdata);
        return $flashArr;
        exit();

    }
}
