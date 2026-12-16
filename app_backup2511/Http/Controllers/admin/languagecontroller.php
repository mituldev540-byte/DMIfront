<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\admin\Language;
use DB;



class languagecontroller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $language_setting = Language::All();
        return view('/Mohan-BA-Admin/Languages/language',compact('language_setting'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('/Mohan-BA-Admin/Languages/create');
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
            
            'name' => 'required',
        ]); 

        $language= new Language;
        
        $language->name=$request->input('name');
        $language->save();
       return redirect('Ganesh-Admin/language')->with('success','Seccessfully edit Language');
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
        $language = Language::where('id', $id)->first(); 
        return view('/Mohan-BA-Admin/Languages/edit', compact('language'));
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
        $language= Language::find($id);
        $language->language=$request->input('language');
        $language->name=$request->input('name');

        $language->save();
       return redirect('Ganesh-Admin/language')->with('success','Seccessfully edit language');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Language::where('id',$id)->delete();
        return redirect('Ganesh-Admin/language');
    }
}
