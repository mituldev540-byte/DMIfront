<?php

namespace App\Http\Controllers\employee;

use App\Models\States;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

class StateController extends Controller

{

    public function __construct()
    {
        $this->middleware('auth:employee');
    } 

    public function index()

    {

   $price = States::All();

       return view('employee/states/state', compact(['price']));

    }

    public function create()

    {

        $position = States::All();

       return view('employee/states/create', compact(['position']));

    }

    public function store(Request $request)

    {

        /* dd($request->all()); */
        $regex_url = "/^((ftp|http|https):\/\/)?(www.)?(?!.*(ftp|http|https|www.))[a-zA-Z0-9_-]+(\.[a-zA-Z]+)+((\/)[\w#]+)*(\/\w+\?[a-zA-Z0-9_]+=\w+(&[a-zA-Z0-9_]+=\w+)*)?\/?$/";

       $this->validate($request,[
        'state_name' =>'required',

        'authority_name' =>'required',

        'short_name' =>'required',

        'telephone' =>'required',

        'address' =>'required', 

        'city' =>'required', 

        'state' =>'required', 

        'website' =>['required','regex:'.$regex_url.''],                     

        ]);

        $position = new States;

        $position->authority_name= $request->authority_name;

        $position->state_name= $request->state_name;

        $position->type_of_tax= $request->type_of_tax;

        $position->website_link_name= $request->website_link_name;

        $position->website_link= $request->website_link;

        $position->short_name= $request->short_name;

        $position->telephone= $request->telephone;

        $position->address= $request->address;

        $position->city= $request->city;

        $position->state= $request->state;

        $position->zip= $request->zip;

        $position->website= $request->website;

        $position->taxation_1= $request->taxation_1;
        $position->service_period_1= $request->service_period_1;
        $position->due_date_1= $request->due_date_1;

        $position->taxation_2= $request->taxation_2;
        $position->service_period_2= $request->service_period_2;
        $position->due_date_2= $request->due_date_2;

        $position->taxation_3= $request->taxation_3;
        $position->service_period_3= $request->service_period_3;
        $position->due_date_3= $request->due_date_3;

        $position->save();

        return redirect('employee/empstates')->with('success','Success fully add state');

    }

    public function show(States $state)

    {

    }

    /* public function edit(States $state)

    {

        return View('employee.states.edit',compact('state'));

    }
 */

 public function edit($id)
{
    $state = States::findOrFail($id);
    return view('employee.states.edit', compact('state'));
}
    public function update(Request $request, States $state)

    {

        /* dd($request->all()); */

        $regex_url = "/^((ftp|http|https):\/\/)?(www.)?(?!.*(ftp|http|https|www.))[a-zA-Z0-9_-]+(\.[a-zA-Z]+)+((\/)[\w#]+)*(\/\w+\?[a-zA-Z0-9_]+=\w+(&[a-zA-Z0-9_]+=\w+)*)?\/?$/";

       $this->validate($request,[

        'authority_name' =>'required',

        'short_name' =>'required',

        'telephone' =>'required',

        'address' =>'required', 

        'city' =>'required', 

        'state' =>'required', 

        'website' =>['required','regex:'.$regex_url.''],                   

        ]);

        $position = $state;

        $position->authority_name= $request->authority_name;

        $position->state_name= $request->state_name;

        $position->type_of_tax= $request->type_of_tax;

        $position->website_link_name= $request->website_link_name;

        $position->website_link= $request->website_link;

        $position->short_name= $request->short_name;

        $position->telephone= $request->telephone;

        $position->address= $request->address;

        $position->city= $request->city;

        $position->state= $request->state;

        $position->zip= $request->zip;

        $position->website= $request->website;

        $position->taxation_1= $request->taxation_1;
        $position->service_period_1= $request->service_period_1;
        $position->due_date_1= $request->due_date_1;

        $position->taxation_2= $request->taxation_2;
        $position->service_period_2= $request->service_period_2;
        $position->due_date_2= $request->due_date_2;

        $position->taxation_3= $request->taxation_3;
        $position->service_period_3= $request->service_period_3;
        $position->due_date_3= $request->due_date_3;

        $position->update();

        return redirect('employee/empstates')->with('success','Success fully update state');

    }

    public function destroy(States $state)
    {
         $state->delete();
        return redirect(route('empstates.index'));
    }

}
            
