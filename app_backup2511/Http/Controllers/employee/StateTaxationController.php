<?php

namespace App\Http\Controllers\employee;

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
        $this->middleware('auth:employee');
    } 


    public function index()

    {


       return view('employee/states/index');

    }

    public function create()

    {


       return view('employee/states/taxation');

    }

    public function store(Request $request)
    {

        DB::table('serviceduedate')->insert([
            'typeoftaxation' => $request->typeoftaxation,
            'period' => $request->period,
            'duedate' => $request->duedate,
            'state' => $request->state,
        ]);

        return redirect('employee/taxation')->with('success','Success fully add services');

    }
    public function show($id)

    {

    }

    public function edit($id)

    {
        $statetaxation = DB::table('serviceduedate')->where('id',$id)->first();
        return View('employee.states.taxedit',compact('statetaxation'));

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

        return redirect()->route('taxation.index')->with('success','Success fully update services');

    }

    public function destroy($id)

    {

         DB::table('serviceduedate')->where('id', '=',$id)->delete();

        return redirect(route('taxation.index'));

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

