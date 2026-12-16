<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Appointment_worktype;
use App\Models\Position;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
class AppointmentWorkTypeController extends Controller
{
    public function __construct()
    {
    $this->middleware('auth:employee');
    }  
    public function index()
    {   
        $worktype = Appointment_worktype::orderby('worktype','asc')->get();
        return view('employee/appointment_worktype/worktype', compact(['worktype']));
    }
    public function create()
    {  
       return view('employee/appointment_worktype/create');
    }
    public function store(Request $request)
    {
      $this->validate($request,[
            'work_type' =>'required',
            'short_name' =>'required',
            'color' =>'required',
        ]);
        $worktype  = new Appointment_worktype;
        $worktype->worktype = $request->work_type;
        $worktype->short_name = $request->short_name;
        $worktype->color = $request->color;
        $worktype->save();
        return redirect('employee/empappointment_worktype')->with('success','Success fully add Work type');
    }
    public function show($id)
    {
    }
    public function edit($id)
    {
     $worktype = Appointment_worktype::where('id',$id)->first(); 
     return view('employee.appointment_worktype.edit',compact(['worktype']));
    }
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'work_type' =>'required',
            'short_name' =>'required',
            'color' =>'required',
        ]);        
        $worktype  = Appointment_worktype::find($id);
        $worktype->worktype = $request->work_type;
        $worktype->short_name = $request->short_name;
        $worktype->color = $request->color;
        $worktype->update();
        return redirect('employee/empappointment_worktype')->with('success','Success fully Update Work type');
    }
    public function destroy($id)
    {
        Appointment_worktype::where('id',$id)->delete();
        return redirect(route('empappointment_worktype.index'));
    }
}
