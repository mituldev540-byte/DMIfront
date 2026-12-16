<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\admin_screen;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
class AdminLoginScreenController extends Controller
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
        $admin = admin_screen::All();
        return view('Mohan-BA-Admin/admin/admin',compact('admin'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Mohan-BA-Admin/admin/create');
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
            'details'=>'required',
            'photo'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',   
        ]);

       if ($request->hasFile('photo'))
        {
            $filname = $request->photo->getClientOriginalName();

            s3_upload(
                $request->photo,
                'internal/adminscreen',
                's3',
                $filname
            );
        }       

        $admin = new admin_screen;
        $admin->details = $request->details;      
        $admin->photo = $filname;

        $admin->save();
        return redirect(route('admin.index'))->with('success', 'Admin Login Image Successfully Add');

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
        
        $admin = admin_screen::where('id',$id)->first(); 
        return View('Mohan-BA-Admin.admin.edit',compact('admin'));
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
            'details'=>'required',
        ]);
       if ($request->hasFile('photo'))
        {
            $filname = $request->photo->getClientOriginalName();

            s3_upload(
                $request->photo,
                'internal/adminscreen',
                's3',
                $filname
            );
        } 
        else
        {
            $filname = $request->slider_image1;   
        }      

        $admin  = admin_screen::find($id);
        $admin->details = $request->details;      
        $admin->photo = $filname;

        $admin->update();
        return redirect(route('admin.index'))->with('success', 'Admin Login Image Successfully Update');
       
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        admin_screen::where('id',$id)->delete();
        return redirect(route('admin.index'));
    }
}
