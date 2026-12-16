<?php
namespace App\Http\Controllers\Employee;
use Illuminate\Http\Request;
use App\Model\Howtodo;
use App\Model\Employee;
use App\employees\Fscemployee;
use DB;
use App\Model\Logo;
use Illuminate\Support\Facades\Input;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Auth;
class RNDController extends Controller
{
   
    public function __construct()
    {
        $this->middleware('auth:employee');
    }
    public function index()
    {
        $user_id  = Auth::user()->user_id;
        $Referance = DB::table('RandD')->where('user_id',$user_id)->get();
        $logo = Logo::where('id','=',1)->first();
        return view('fscemployee/rnd/index',compact(['Referance','logo']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('fscemployee/rnd/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user_id  = Auth::user()->user_id;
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
        $result= $request->result;
        $source= $request->source;
        $note= $request->note;
       
       $Referance = DB::table('RandD')->insert([
                'Referance_name' => $Referance_name,
                'regarding'      => $regarding,
                'description'    => $description,
                'result'         => $result,
                'source'         => $source,
                'note'           => $note,
                'uplode'         => $filname,
                'user_id'        => $user_id,
            ]);

        return redirect()->route('emprnd.index')->with('success','Successfully insert Reference');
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
        $Referances = DB::table('RandD')->where('id',$id)->first(); ;
        //$notes = DB::table('schedulesetup_notes')->where('she_setup_id','=',$id)->get();
        return View('fscemployee.rnd.edit',compact(['Referances']));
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
    $result= $request->result;
    $source= $request->source;
    $note= $request->note;
        $this->validate($request,['uplode' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',]); 
        if($request->hasFile('uplode'))
        {
        //  $filname = $request->uplode->getClientOriginalName();
        //  $request->uplode->move('public/uplode', $filname);
        $s3Path = s3_upload($request->file('uplode'), 'public_main/uplode');
         $filname = basename($s3Path);
         $returnValue = DB::table('RandD')->where('id', '=', $id)
         ->update([ 
               'Referance_name' =>$Referance_name,
               'regarding' =>$regarding,
               'description' =>$description,
               'result' =>$result,
               'source' =>$source,
               'note' =>$note,
               'uplode' =>$filname,
               

         ]);
     }
     else
     { 
        $returnValue = DB::table('RandD')->where('id', '=', $id)
                ->update([ 
                      'Referance_name' =>$Referance_name,
                      'regarding' =>$regarding,
                      'description' =>$description,
                       'result' =>$result,
                        'source' =>$source,
                      'note' =>$note,
                     
                      

                ]);
    } 
    
        
       

        return redirect()->route('emprnd.index')->with('success','Successfully update Reference');               
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('RandD')->where('id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Reference'); 
    }
}