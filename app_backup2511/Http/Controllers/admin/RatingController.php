<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\File;

class RatingController extends Controller

{

    public function __construct()

    {

      $this->middleware('auth');

    }

    public function index()

    {   

        $rating=DB::table('ratings')->get(); 

        return view('Mohan-BA-Admin/rating/rating', compact(['rating']));

    }

    public function create()

    {  

        return view('Mohan-BA-Admin/rating/create');

    }

    public function store(Request $request)

    {

        $this->validate($request,[

            'company_name' =>'required',

            'telephone' =>'required'

        ]);

        $returnValue = DB::table('ratings')

        ->insert([

            'company_name' => $request->company_name,

            'website' => $request->website,

            'telephone' => $request->telephone

        ]);

        return redirect('Ganesh-Admin/rating')->with('success','Rating Added Successfully');   

    }

    

    public function show($id)

    {

    }



    public function edit($id)

    {

        $rating=DB::table('ratings')->where('id',$id)->first(); 

        return view('Mohan-BA-Admin.rating.edit',compact(['rating']));

    }



    public function update(Request $request, $id)

    {

        $this->validate($request,[

            'company_name' =>'required',

            'telephone' =>'required'

        ]);

        

        $returnValue = DB::table('ratings')->where('id', '=', $id)

        ->update([ 

            'company_name' => $request->company_name,

            'website' => $request->website,

            'telephone' => $request->telephone

        ]);   

        return redirect('Ganesh-Admin/rating')->with('success','Rating Updated Successfully.');   

    }



    public function destroy($id)

    {

        DB::table('ratings')->where('id',$id)->delete();

        return redirect('Ganesh-Admin/rating')->with('success','Rating Deleted Successfully.'); 

    }

}