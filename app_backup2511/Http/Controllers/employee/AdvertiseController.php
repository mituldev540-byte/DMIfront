<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Advertise;

class AdvertiseController extends Controller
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
       $advertises = Advertise::All(); 
       return view('employee.advertise.advertise',compact('advertises'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
     return view('employee.advertise.create');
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
       if ($request->hasFile('advertise_image')) {
        $filname = $request->advertise_image->getClientOriginalName();

        s3_upload(
            $request->advertise_image,
            'public_main/advertiser',
            's3',
            $filname
        );
    }
        $business = new Advertise;
        $business->advertise_name = $request->advertise;
        $business->type = $request->advertise_type;
        $business->image_name = $filname;
        $business->save();
        return redirect(route('empadvertise.index'));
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
    return View::make('employee.advertise.advertise', compact('business'));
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
        return View('employee.advertise.edit',compact('business'));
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
         if ($request->hasFile('advertise_image')) {
            $filname = $request->advertise_image->getClientOriginalName();

            s3_upload(
                $request->advertise_image,
                'public_main/advertiser',
                's3',
                $filname
            );

            $business->image_name = $filname;
        }
        $business->advertise_name = $request->advertise;
        $business->type = $request->advertise_type;
        
        $business->update();
        return redirect(route('empadvertise.index'));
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
        return redirect(route('empadvertise.index'));
    }
}
