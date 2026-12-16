<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Input;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\File;

class BannedEmailController extends Controller

{

    public function __construct()

    {

      $this->middleware('auth');

    }

    public function index()

    {   

        $banned_email=DB::table('tbl_banned_email')->get(); 

        return view('Mohan-BA-Admin/banned_email/banned_email', compact(['banned_email']));

    }

    public function create()

    {  

        return view('Mohan-BA-Admin/banned_email/create');

    }

    public function store(Request $request)

    {

        $this->validate($request,[

            'extention' =>'required'

        ]);

        $returnValue = DB::table('tbl_banned_email')

        ->insert([

            'extention' => $request->extention,

        ]);

        return redirect('Ganesh-Admin/bannedemail')->with('success','Email Extention Added Successfully');   

    }

    

    public function show($id)

    {

    }



    public function edit($id)

    {

        $banned_email=DB::table('tbl_banned_email')->where('id',$id)->first(); 

        return view('Mohan-BA-Admin.banned_email.edit',compact(['banned_email']));

    }



    public function update(Request $request, $id)

    {

        $this->validate($request,[

            'extention' =>'required'

        ]);

        

        $returnValue = DB::table('tbl_banned_email')->where('id', '=', $id)

        ->update([ 

            'extention' => $request->extention,

        ]);   

        return redirect('Ganesh-Admin/bannedemail')->with('success','Email Extention Updated Successfully.');   

    }



    public function destroy($id)

    {

        DB::table('tbl_banned_email')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/bannedemail')->with('success','Email Extention Deleted Successfully.'); 

    }

}