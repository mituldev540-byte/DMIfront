<?php
namespace App\Http\Controllers\customerss;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\Advertise;

class MemberAdvertiseController extends Controller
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
      $this->middleware('auth:customer');
    }
    public function index()
    {  
       $advertises = Advertise::All(); 
       return view('customers.advertise.advertise',compact('advertises'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
     return view('customers.advertise.create');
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
         $s3Path = s3_upload($request->file('internal/advertise_image'), 'public_main/advertiser');
         $filname = basename($s3Path);
        }
        $business = new Advertise;
        $business->advertise_name = $request->advertise;
        $business->type = $request->advertise_type;
        $business->image_name = $filname;
        $business->save();
        return redirect(route('memberadvertise.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $bussiness = Advertise::where('id', $id)->first();
        return View::make('customers.advertise.advertise', compact('business'));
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
        return View('customers.advertise.edit',compact('business'));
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
            $s3Path = s3_upload($request->file('advertise_image'), 'public_main/advertiser');
            $filname = basename($s3Path);
            $business->image_name = $filname;
        }
        $business->advertise_name = $request->advertise;
        $business->type = $request->advertise_type;
        
        $business->update();
        return redirect(route('memberadvertise.index'));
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
        return redirect(route('memberadvertise.index'));
    }
}
