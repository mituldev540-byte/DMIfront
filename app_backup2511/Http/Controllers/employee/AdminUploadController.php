<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Adminupload;
use App\Models\admin_professional;
use App\User;
use Auth;
class AdminUploadController extends Controller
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
        $upload = Adminupload::All();
        $professional= admin_professional::All();
        return view('employee/adminupload/adminupload',compact(['upload','professional']));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $admin_professional = admin_professional::All();
        return view('employee.adminupload.create',compact('admin_professional'));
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
            'user_type'=>'required',
             'upload_name'=>'required',
            'upload'=>'required',                        
        ]);
         if ($request->hasFile('upload')) {
            $filname = $request->upload->getClientOriginalName();

            s3_upload(
                $request->upload,
                'internal/adminupload',
                's3',
                $filname
            );
        }
        
        $business = new Adminupload;
        $business->user_type = $request->user_type;
        $business->upload_name = $request->upload_name;
        $business->upload = $filname;
        $business->licence_period =  $request->licence_period;
        $business->expired_date =  $request->expired_date.'-'.date('Y');
        $business->reminder =  $request->reminder;
        $business->notification =  $request->notification;
        $business->warning =  $request->warning;
        $business->name =  $request->name;
        $business->main_website =  $request->main_website;
        $business->telephone =  $request->telephone;
        $business->website_link =  $request->website_link;
        
        $business->save();
        return redirect(route('empadminupload.index'));
        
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
    public function edit(Adminupload $empadminupload)
    {   
        $admin_professional = admin_professional::All();
        return View('employee.adminupload.edit',compact(['empadminupload','admin_professional']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    
    public function update(Request $request, Adminupload $empadminupload)
    {
        
        $this->validate($request,[
            'upload_name'=>'required',
                        
        ]);
         if ($request->hasFile('upload')) {
            $filname = $request->upload->getClientOriginalName();

            s3_upload(
                $request->upload,
                'internal/adminupload',
                's3',
                $filname
            );
        }
        else
        {
            $filname = $request->upload1;   
        }
        
        $business = $empadminupload;
        $business->upload_name = $request->upload_name;
        $business->user_type = $request->user_type;
        $business->upload = $filname;
        $business->licence_period =  $request->licence_period;
        $business->expired_date =  date('Y-m-d',strtotime($request->expired_date));
        $business->reminder =  $request->reminder;
        $business->notification =  $request->notification;
        $business->warning =  $request->warning;
        $business->name =  $request->name;
        $business->main_website =  $request->main_website;
        $business->telephone =  $request->telephone;
        $business->website_link =  $request->website_link;
        
        $business->update();
        return redirect(route('empadminupload.index'))->with('success','List of Upload Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Adminupload $empadminupload)
    {  
        $empadminupload->delete();
        return redirect(route('empadminupload.index'))->with('error','List of Upload Deleted Successfully');
    }
}
