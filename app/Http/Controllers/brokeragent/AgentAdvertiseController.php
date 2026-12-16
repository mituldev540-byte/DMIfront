<?php
namespace App\Http\Controllers\brokeragent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Advertise;
use Illuminate\Support\Facades\View;

class AgentAdvertiseController extends Controller
{
    /*public function __construct()
    {
      $this->middleware('auth:admin');
    }*/
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()

    {

        $this->middleware('auth:agent');

    } 
    public function index()
    {  
       $advertises = Advertise::All(); 
       return view('broker-agent.advertise.advertise',compact('advertises'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
     return view('broker-agent.advertise.create');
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
            'advertise'=>'required|unique:advertises,advertise_name',
            'advertise_image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',            
            'advertise_type'=>'required',            
        ]);
        if($request->hasFile('advertise_image'))
        {
        //  $filname = $request->advertise_image->getClientOriginalName();
        //  $request->advertise_image->move('public/advertiser', $filname);
        $s3Path = s3_upload($request->file('advertise_image'), 'public_main/advertiser');
        $filname = basename($s3Path);
        }
        $business = new Advertise;
        $business->advertise_name = $request->advertise;
        $business->type = $request->advertise_type;
        $business->image_name = $filname;
        $business->save();
        return redirect(route('agentadvertise.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    $business = Advertise::where('id', $id)->first();
    return View::make('broker-agent.advertise.advertise', compact('business'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {   
        $business = Advertise::where('id',$id)->first();    
        return View('broker-agent.advertise.edit',compact('business'));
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
            'advertise'=>'required',
            'advertise_type'=>'required',            
        ]);
       
        /*else
        {
            $filname = $request->upload1;
        }*/
        
        $business =Advertise::find($id);
         if($request->hasFile('advertise_image'))
        {
        //  $filname = $request->advertise_image->getClientOriginalName();
        //  $request->advertise_image->move('public/advertiser', $filname);
         $s3Path = s3_upload($request->file('advertise_image'), 'public_main/advertiser');
         $filname = basename($s3Path);
         $business->image_name = $s3Path;
        }
        $business->advertise_name = $request->advertise;
        $business->type = $request->advertise_type;
        
        $business->update();
        return redirect(route('agentadvertise.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Advertise::where('id',$id)->delete();
        return redirect(route('agentadvertise.index'));
    }
}
