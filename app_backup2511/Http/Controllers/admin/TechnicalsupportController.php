<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use App\User;
use Illuminate\Support\Facades\Input;

class TechnicalsupportController extends Controller
{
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
        $leave = Leave::All();
        $user_id  = Auth::user()->user_id;
        $uid  = Auth::user()->id;
        $employee = Employee::where('id',$user_id)->first();
        $rules1 = Technical::where('to_supporter','=', $uid)->ORwhere('emp_id','=', $user_id)->get();
        $rules = Technical::where('emp_id','=', $user_id)->get();
        $employee1 = Employee::all();
        $employee2 = Employee::all();
        return view('fscemployee/technicalsupport/technicalsupport',compact(['rules','employee','rules1','employee1','employee2']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    { 
       $user_id  = Auth::user()->user_id;
       $employee = Employee::where('id',$user_id)->first();
       $tech = Fscemployee::where('id','30')->first(); 
               $employee1 = Employee::all();
       return view('fscemployee/technicalsupport/create',compact(['employee','tech','employee1']));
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
            'to' =>'required',
            'subject' =>'required',
                                
        ]);
         $user_id  = Auth::user()->user_id;
  
       if ($request->hasFile('attachment')) {

          $filname = $request->attachment->getClientOriginalName();

          s3_upload(
              $request->attachment,
              'public_main/attachment',
              's3',
              $filname
          );

      } else {

          $filname = '';
      }
        $branch  = new Technical;
        $branch->to_supporter = $request->to;
        $branch->subject = $request->subject;
        $branch->details = $request->details;
        $branch->attachment =  $filname;
         $branch->emp_id = $user_id;
       $branch->date = $request->date;
        $branch->time = $request->time;
        $branch->day = $request->day;
        $branch->save();
        return redirect('fscemployee/technicalsupport')->with('success','Success fully add Technicalsupport');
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
     
     $user_id  = Auth::user()->user_id;
     $employee = Employee::where('id',$user_id)->first(); 
     $homecontent = Technical::where('id',$id)->first(); 
     $tech = Fscemployee::where('id','30')->first();
       $employee1 = Employee::get(); 
     return view('fscemployee.technicalsupport.edit',compact(['homecontent','employee','tech','employee1']));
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
                                
        ]);
       
         $user_id  = Auth::user()->user_id;
  
        if ($request->hasFile('attachment')) {

        $filname = $request->attachment->getClientOriginalName();

        s3_upload(
            $request->attachment,
            'public_main/attachment',
            's3',
            $filname
        );

    } else {

        $filname = '';
    }
      $branch = Technical::find($id);
        $branch->to_supporter = $request->to;
        $branch->subject = $request->subject;
        $branch->details = $request->details;
        $branch->answer = $request->answer;
        $branch->attachment =  $filname;
         $branch->emp_id = $user_id; $branch->date = $request->date;
        $branch->time = $request->time;
        $branch->day = $request->day;
        $branch->update();
        return redirect('fscemployee/technicalsupport')->with('success','Success fully update Technicalsupport');
        //return redirect('fscemployee/leave')->with('success','Success fully Update Leave');
    }
  

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Technical::where('id',$id)->delete();
        return redirect(route('technicalsupport.index'));
        
    }
}
