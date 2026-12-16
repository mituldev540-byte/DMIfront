<?php
namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Adminupload;
use App\Models\admin_professional;
use App\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
class AdminUploadController extends Controller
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
        $upload = Adminupload::All();
        $professional= admin_professional::All();
        return view('Mohan-BA-Admin/adminupload/adminupload',compact(['upload','professional']));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $admin_professional = admin_professional::All();
        return view('Mohan-BA-Admin.adminupload.create',compact('admin_professional'));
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
        return redirect(route('adminupload.index'));
        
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
    public function edit(Adminupload $adminupload)
    {   
        $admin_professional = admin_professional::All();
        return View('Mohan-BA-Admin.adminupload.edit',compact(['adminupload','admin_professional']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    
    public function update(Request $request, Adminupload $adminupload)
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
        
        $business = $adminupload;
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
        return redirect(route('adminupload.index'))->with('success','List of Upload Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Adminupload $adminupload)
    {  
        $adminupload->delete();
        return redirect(route('adminupload.index'))->with('error','List of Upload Deleted Successfully');
    }
}
