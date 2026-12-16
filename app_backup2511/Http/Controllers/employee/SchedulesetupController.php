<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Models\Schedule;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\Schedulesetup;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
class SchedulesetupController extends Controller
{
public function __construct()
    {
    $this->middleware('auth:employee');
    } 
    public function index()
    {   
        $schedule = Schedulesetup::where('type','employee')->get();
        return view('/employee/schedulesetup/schedulesetup',compact(['schedule']));
    }
    public function create()
    {
       $schedule = Schedulesetup::All(); 
       return view('/employee/schedulesetup/create',compact('schedule'));
    }
    public function store(Request $request)
    {
        $position = new Schedulesetup;
        $position->duration= $request->duration;
        $position->type="employee";
        $position->sch_start_date = $request->sch_start_date;
        $position->sch_start_day = $request->sch_start_day;
        $position->sch_end_date = $request->sch_end_date;
        $position->sch_end_day = $request->sch_end_day;
        $position->sch_pay_date = $request->sch_pay_date;
        $position->sch_pay_day= $request->sch_pay_day;
        $position->save();
        $lastId = $position->id;
        $note = $request->note;  
        $i=0;
        foreach($note as $note1) 
        {
            $note2 = $note[$i];
            $i++;
            $insert2 = DB::table('schedulesetup_notes')->insert([
            'note'         => $note2,
            'she_setup_id' => $lastId,
            ]);  
        }
    return redirect('/employee/empschedulesetup')->with('success','Success fully add Schedule');
    }
    public function show(Schedule $schedule)
    {
        //
    }
    public function edit($id)
    { 
      $schedule = Schedulesetup::where('id',$id)->first();
      $notes = DB::table('schedulesetup_notes')->where('she_setup_id','=',$id)->get();
      return View('/employee/schedulesetup/edit',compact(['schedule','notes']));
    }
    public function update(Request $request, $id)
    {
        $position = Schedulesetup::find($id);                  
        $position->duration= $request->duration;
         $position->type="employee";
        $position->sch_start_date = $request->sch_start_date;
        $position->sch_start_day = $request->sch_start_day;
        $position->sch_end_date = $request->sch_end_date;
        $position->sch_end_day = $request->sch_end_day;
        $position->sch_pay_date = $request->sch_pay_date;
        $position->sch_pay_day= $request->sch_pay_day;
        $position->update();
        $note = $request->note;
        $noteid = $request->noteid;
        $i=0;
foreach($note as $note1) 
{
    $note2 = $note[$i];
    $noteid1 = $noteid[$i];
    $i++;
    if(empty($noteid1))
{
    $insert2 = DB::table('schedulesetup_notes')->insert([
            'note'         => $note2,
            'she_setup_id' => $id,
        ]);
}
else
{
 $returnValue = DB::table('schedulesetup_notes')->where('id', '=', $noteid1)
->update([ 'note' => $note2]);     
}
}
return redirect('/employee/empschedulesetup')->with('success','Success fully Update Schedule');
    }
    public function destroy($id)
    {
       Schedulesetup::where('id',$id)->delete();
    return redirect(route('empschedulesetup.index'))->with('success','Success Fully Delete Record');
    }
}