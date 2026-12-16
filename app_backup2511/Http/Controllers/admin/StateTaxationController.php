<?php

namespace App\Http\Controllers\admin;

use App\admin\State;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\DB;

use App\admin\Statetaxation;

use Illuminate\Support\Facades\Response;


class StateTaxationController extends Controller

{

public function __construct()

    {

    $this->middleware('auth');

    }

    public function index()

    {


       return view('Mohan-BA-Admin/states/index');

    }

    public function create()

    {


       return view('Mohan-BA-Admin/states/taxation');

    }

    public function store(Request $request)
    {

        DB::table('serviceduedate')->insert([
            'typeoftaxation' => $request->typeoftaxation,
            'period' => $request->period,
            'duedate' => $request->duedate,
            'state' => $request->state,
        ]);

        return redirect('Ganesh-Admin/taxations')->with('success','Success fully add services');

    }
    public function show($id)

    {

    }

    public function edit($id)

    {
        $statetaxation = DB::table('serviceduedate')->where('id',$id)->first();
        return View('Mohan-BA-Admin.states.taxedit',compact('statetaxation'));

    }

    public function update(Request $request, $id)
    {
        $typeoftaxation= $request->typeoftaxation;

        $period= $request->period;

        $duedate= $request->duedate;

        $state= $request->state;

        $returnValue = DB::table('serviceduedate')->where('id', '=', $id)
         ->update([ 
               'typeoftaxation' =>$typeoftaxation,
               'period' =>$period,
               'duedate' =>$duedate,
               'state' =>$state,
         ]);

        return redirect()->route('taxations.index')->with('success','Success fully update services');

    }

    public function destroy($id)

    {

         DB::table('serviceduedate')->where('id', '=',$id)->delete();

        return redirect(route('taxations.index'));

    }
    public function addtypeoftaxation(Request $request)
    { 
        // Insert the record into the database
        $typeoftaxations = $request->input('typeoftaxations');
        DB::table('typeoftaxation')->insert(['typeoftaxation' => $typeoftaxations]);

        // Respond with a JSON indicating success
        return Response::json(['status' => 'success']);
    }
    public function updatetypeoftaxation(Request $request)
    {
        $taxation_typeid = $request->input('taxation_typeid');
        $type_of_taxation = $request->input('type_of_taxation');

        // Update the record in the database
        $affected = DB::table('typeoftaxation')
                    ->where('id', $taxation_typeid)
                    ->update(['typeoftaxation' => $type_of_taxation]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    public function deletetypeoftaxation(Request $request)
    {
        $taxationId = $request->input('taxationId');

        // Delete the record from the database
        $deleted = DB::table('typeoftaxation')->where('id', $taxationId)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

}

