<?php

namespace App\Http\Controllers\brokeragent;

use App\Models\Appointment;

use App\Models\employee_admin;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Front\Commonregister;

use App\Models\Branch;

use App\Models\Appointment_worktype;

use App\Models\Service;

use App\Models\Position;

use App\Models\Regards;

use DB;

use Auth;

use Mail;


class AppointmentController extends Controller

{

public function __construct() 

    {

        $this->middleware('auth:agent');

    }

    public function index()

    {

        $employee = employee_admin::All(); 

        $appoinment = Appointment::orderBy('created_at', 'desc')->get();





        $branch = Branch::All(); 

        // $schedule = Schedule::All();

        $emp = employee_admin::All();  

         

        return view('broker-agent/appointment/appointment', compact(['employee','appoinment','branch','emp']));

    }

    public function create(Request $request)

    {
       
        $branch = Branch::All(); 

        $work_type = Appointment_worktype::All();

        $employee = DB::table('employees')

            ->select('employees.*')

            ->where('employees.status','=',1)

            ->orderBy('employees.fname', 'asc')

            ->get();

            // print_r($employee);exit;

        $emp1 = employee_admin::where('status','=',1)->orderBy('fname', 'asc')->get();

        $start =date('Y-m-d',strtotime($request->startdate)); 

        $end = date('Y-m-d',strtotime($request->enddate));

        $employee1 = DB::Table('empschedules')->selectRaw('TIMEDIFF(emp_out,emp_in) as total,TIMEDIFF(launch_out,launch_in) as breaktime,TIMEDIFF(launch_out_second,launch_in_second) as breaktime1,emp_out,launch_in,launch_out,emp_in,ip_address,note,emp_in_date,id,employee_id,launch_out_second,launch_in_second')->whereBetween('emp_in_date', [$start, $end])->get();

        $sum = 0; 
        //->where('status','1')
        $insurance_company = DB::table('insurancecompany')->get();
        //->where('status','1')
        $agent_brokers = DB::table('agents')->get();
        //->where('status','1')
        $members = DB::table('customers')->get();

        foreach($employee1 as $emp)

        {

            $in = date('H:i',strtotime($emp->emp_in));

            $out = date('H:i',strtotime($emp->emp_out));

            $lunch_in = date('H:i',strtotime($emp->launch_in));

            $lunch_out = date('H:i',strtotime($emp->launch_out));

            $total = date("H:i:s",strtotime($emp->total));

            if($emp->breaktime==NULL)

            {

                $breaktime ="00:00:00";

            }

            else

            {

                $breaktime = date("H:i:s",strtotime($emp->breaktime));

            }

            if($emp->breaktime==NULL)

            {

                $breaktime ="00:00:00";

            }

            else

            {

                $breaktime = date("H:i:s",strtotime($emp->breaktime));

            }

            if($emp->breaktime1==NULL)

            {

                $breaktime1 ="00:00:00";

            }

            else

            {

                $breaktime1 = date("H:i:s",strtotime($emp->breaktime1));

            }

            $total1 = floor($total)-(floor($breaktime) + floor ($breaktime1));

            $sum +=$total1;

        }

       $appoinment = Appointment::orderBy('created_at', 'desc')->get();

        $appodata = array();

        foreach($appoinment as $appo)

        {

            $enddates='';

            if($appo->enddate == '0000-00-00'){

                $enddates = date('m/d/Y',strtotime($appo->startdate));

            }else{

                $enddates = date('m/d/Y',strtotime($appo->enddate));

            }

            

            $appo_with = $appo->appo_with;





            $appodata[] = array(

                'id'=>$appo->id,

              

                'regarding'=>$appo->regarding,

                'startdate'=>date('m/d/Y',strtotime($appo->startdate)),

                'enddate'=>$enddates,

                'starttime'=>$appo->starttime,

                'endtime'=>$appo->endtime,

                'client_id'=>$appo->client_id,

                'client_type'=>$appo->client_type,

                'priority'=>$appo->priority,

                'type'=>$appo->work_type_id,

                'work_type'=>$appo->work_type,

                'appo_with'=>$appo_with,

                'appointment_by'=>$appo->appointment_by,

                'first_name'=>$appo->first_name,

                'last_name'=>$appo->last_name,

            );

        }

        $work_type = Appointment_worktype::All();

        return view('broker-agent/appointment/create', compact(['employee','appoinment','appodata','branch','employee1','emp1','sum','work_type','work_type','insurance_company','agent_brokers','members']));

    }



    public function getbworktypeemp(Request $request){

        $work_type = $request->work_type;

        $work_type_emp =DB::table('employees')->select('id','fname','mname','lname')->whereRaw('FIND_IN_SET(?, work_responsibility)', [$work_type])->get();
        

        $list = '<option value="">Select</option>';

        foreach ($work_type_emp as $emp) {

            $list .='<option value="'.$emp->id.'">'.$emp->fname.' '.$emp->mname.' '.$emp->lname.'</option>';

        }

        $data=array('work_type_emp'=>$list);

        return response()->json($data);

    }



    function getsingleTeamName($empid)

    {

        $employee = DB::table('employees')

            ->select('teams.team as teamname')

            ->leftjoin('teams', 'teams.id', '=', 'employees.team')

            ->where('employees.employee_id','=',$empid)->first();

            if(!empty($employee))

            {

               return  $employee->teamname; 

            }

            else

            {

                return  '';

            }

    }

    public function getTeamRep($id)

    {

        $returnData = '';

        $commonRe = DB::table('commonregisters')->select('id')->where('filename','=',$id)->first();

        $client_id = $commonRe->id;

        $clientser = DB::table('clientservices')->select('clientservices.employee_id')->where('clientid','=',$client_id)->orderBy('id', 'asc')->first();

        if(!empty($clientser)){

            $empid = $clientser->employee_id;

            $employee = DB::table('employees')

                ->select('teams.team as teamname')

                ->leftjoin('teams', 'teams.id', '=', 'employees.team')

                ->where('employees.id','=',$empid)->first();

            if(!empty($employee)){

                $returnData = $employee->teamname;    

            }else{

                $returnData = '' ;

            }

        }else{

            $returnData = '' ;

        }

        return $returnData;

    }

    public function getTeamRep2($id)

    {

        $returnData = '';

        $commonRe = DB::table('commonregisters')->select('id')->where('filename','=',$id)->first();

        if(isset($commonRe->id))

        {

              $client_id = $commonRe->id;

        $clientser = DB::table('clientservices')->select('clientservices.employee_id')->where('clientid','=',$client_id)->orderBy('id', 'asc')->first();

        if(!empty($clientser)){

            $empid = $clientser->employee_id;

            $employee = DB::table('employees')

                ->select('teams.team as teamname')

                ->leftjoin('teams', 'teams.id', '=', 'employees.team')

                ->where('employees.id','=',$empid)->first();

            if(!empty($employee)){

                $returnData = $employee->teamname;    

            }else{

                $returnData = '' ;

            }

        }else{

            $returnData = '' ;

        }

        }

        return $returnData;

    }

    function getTeamName($data)

    {

        $datas = explode(',',$data);

        $participant = "";

        for($i=0;$i<count($datas);$i++)

        {

            $employee = DB::table('employees')

            ->select('employees.*', 'teams.team as teamname')

            ->leftjoin('teams', 'teams.id', '=', 'employees.team')

            ->where('employees.employee_id','=',$datas[$i])->first();

            if($i == count($datas)-1){

                $participant .=  $employee->teamname ?? '';    

            }else{

                $participant .=  $employee->teamname  ?? ''.',';

            }

        }

        return $participant;

    }

    function getAppTypeColor($shortname)

    {

        $colors = DB::table('appoinment_wotktype')->where('short_name',$shortname)->first();

        return $colors->color;

    }
    public function getbAppointment()
    {
        $appoinment = Appointment::where('appointment_by','Agent/Boker')->get();
        $data = array();
        foreach($appoinment as $appo)
        {
           $employees= DB::table('employees')->select('id','fname','mname','lname')->where('id','=',$appo->employee)->first();
           if(isset($employees))
           {
            $emp_full_name= $employees->fname.' '.$employees->mname.' '.$employees->lname;
           }else{
            $emp_full_name= '';
           }
           if($appo->client_type=="insurance_company"){

                $insurancecompany= DB::table('insurancecompany')->select('company_name')->where('insuranceid','=',$appo->client_id)->first();
                if(isset($insurancecompany))
                {
                      $client_name= $insurancecompany->company_name .'('.$appo->client_id.')';
                }else{
                      $client_name= '';    
                }
           }elseif($appo->client_type=="agent_broker"){

                $agent= DB::table('agents')->select('fname','lname')->where('agent_id','=',$appo->client_id)->first();
                if(isset($agent))
                {

                  $client_name= $agent->fname.' '.$agent->lname .'('.$appo->client_id.')';
                }else{
                    $client_name='';    
                }

           }else{
            $member= DB::table('customers')->select('company_name')->where('filename','=',$appo->client_id)->first();
                if(isset($member))
                {
                    $client_name= $member->company_name .'('.$appo->client_id.')';
                }else{
                    $client_name='';
                }
           }
            $enddates='';

            if($appo->enddate == null){

                $enddates = $appo->startdate;

            }else{
                $enddates = $appo->enddate;

            }
            $rsttime = substr($appo->starttime,0,5);

            $rendtime = substr($appo->endtime,0,5);

             $color_id=DB::table('appoinment_wotktype')->where('short_name',$appo->work_type_id)->first();

            $color = $color_id->color;

            $data[] = array(

                'id'=>$appo->id,

                'title'=>$appo->starttime.'  '.$appo->endtime.'  |  '.$appo->work_type_id.' | '.$appo->regard_short.'  '. $appo->client_id,

                'start'=>$appo->startdate.' '.$appo->starttime,

                  'description'=>'<b>Appointment Time (EST) : </b>'.$appo->starttime.' - '.$appo->endtime.'<br><b>Appointment Type : </b>'.$appo->work_type_id.'<br><b>Appointment with whom :'.$client_name.' </b><br><b>Appointment with : </b>'.$emp_full_name.'</br><b>Type of service : </b>'.$appo->regard_short,

                'details'=>$appo->details,

                'end'=>$enddates.' '.$appo->endtime,

                'color'=>$color

            );

        }

        echo json_encode($data);

    }

    public function store(Request $request)

    {
        $get_minute =DB::table('appoinment_wotktype')->select('worktype','short_name')->where('id',$request->type_of_meeting)->first();

        $date= $request->date;

      $minute = '30';

       $appointment_time=date('h:i A ', strtotime($request->time));

     $time=date('h:i A ', strtotime($request->time)) .' - '.date("h:i A", strtotime('+'.$minute.' minutes', strtotime($appointment_time)));

    $service_name=$request->regarding;         

      $work_type=$request->type_of_meeting;

     $position = new Appointment;

     $position->regard_short= $request->regarding_shortname;

     $position->regarding= $request->regarding;
     $position->sub_type = $request->subType;

     $position->type_of_meeting= $request->type_of_meeting;

     $position->employee= $request->employee;

     $position->appo_with= $request->employee;

     $position->client_type= $request->client_type;

      $position->client_id= 'Other';

      $position->notification = isset($request->notification) ? 1 : 0;
     $position->reminder = isset($request->reminder) ? 1 : 0;
     $position->notificationreceive = $request->notificationreceive;
     $position->alertOn = $request->alertOn;
     $position->appointment_attend = 'No';

     if($request->client_type=="insurance_company"){

            $position->client_id= $request->insurance_company;

              $insurancecompany =DB::table('insurancecompany')->select('id')->where('insuranceid',$request->insurance_company)->first();

              $position->client_id_no= $insurancecompany->id;

     }else if($request->client_type=="agent_broker"){

         $position->client_id= $request->agent_broker;

         $agentbroker =DB::table('agents')->select('id')->where('agent_id',$request->agent_broker)->first();

              $position->client_id_no= $agentbroker->id;

     }else if($request->client_type=="member"){

         $position->client_id= $request->customer;

         $member =DB::table('customers')->select('id')->where('filename',$request->customer)->first();

            $position->client_id_no= $member->id ?? '';
     }

    $position->work_type_id= $get_minute->short_name ?? '';

    $position->work_type= $get_minute->worktype ?? '';
    
    $position->priority = $request->priority ?? '';

    $position->details = $request->details ?? '';
   
    $position->reminder = $request->reminder;
    
    $position->first_name = $request->first_name;
    $position->last_name = $request->last_name;
    $position->email = $request->email;
    $position->phone_no = $request->phone_no;
    $position->other_details = $request->other_details;
    $position->other_details_email = $request->other_details_email;
    $position->other_details_phone = $request->other_details_phone;
    $position->other_details_select = $request->other_details_select;
    $position->other_details_ext = $request->other_details_ext;
   
     $position->starttime= date('h:i A ', strtotime($request->time));

    $position->endtime = date("h:i A", strtotime('+'.$minute.' minutes', strtotime($appointment_time)));

    $position->startdate= date('Y-m-d',strtotime($request->date));

    $position->enddate=date('Y-m-d',strtotime($request->date));

    $position->appointment_by='Agent';

    $sttime = $request->starttime;

    $endtime = $request->endtime;

    $sttime = $request->starttime;

    $endtime = $request->endtime;

    $appoinment = Appointment::Where('startdate','=',date('Y-m-d',strtotime($request->startdate)))
                ->where(function($query) use($sttime,$endtime)
                    {
                        $query->where('starttime','=',$sttime)
                        ->orWhere('endtime','=',$endtime);
                    })->get();

    $is_saveed = count($appoinment);

       if(!empty($request->participants)){

        $participants = implode(",",$request->participants);    

    }else{

        $participants='';

    }

    $position->participant = $participants;

    $timeParts = explode(' - ', $time);
    $startTime = trim($timeParts[0]);
    $endTime = trim($timeParts[1]);

    // Get the formatted UTC times for Google Calendar
    $eventStart =\Carbon\Carbon::parse($date . ' ' . $startTime)->format('Ymd\THis');
    $eventEnd = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Ymd\THis');

    $eventStartOutlook = \Carbon\Carbon::parse($date . ' ' . $startTime)->format('Y-m-d\TH:i:s');
    $eventEndOutlook = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Y-m-d\TH:i:s');

     if($is_saveed == 0){

           if($request->client_type=="insurance_company"){

            $position->client_id= $request->insurance_company;

              $insurancecompany =DB::table('insurancecompany')->select('id','email','telephone1','company_name','insuranceid')->where('insuranceid',$request->insurance_company)->first();

              $outlook2007Link = "https://domyinsurance.com/live/public/download_outlook_2007.php?"
                                . "eventSummary=" . urlencode($get_minute->worktype ?? '')
                                . "&eventDescription=" . urlencode($request->regarding_shortname ?? '')
                                . "&eventStart=" . urlencode($eventStart ?? '')
                                . "&eventEnd=" . urlencode($eventEnd)
                                . "&eventCompanyname=" . urlencode($insurancecompany->company_name ?? '')
                                . "&eventFilename=" . urlencode($insurancecompany->insuranceid ?? '');

              if(isset($insurancecompany)){

                  $position->client_id_no= $insurancecompany->id;

                  if($insurancecompany->email){

                     $client_email= $insurancecompany->email;

                  }else{

                     $client_email= '';

                  }

                  $html='<!DOCTYPE html>

                  <html lang="en-US">

                  <head>

                      <meta charset="utf-8">

                      <title> Welcome To Do My Insurance</title>

                  </head>

                  <body>

         <div style="margin:40px;display:table;width:96%;text-align:center">

         <center><img style="height:100px;margin-top:20px;margin-bottom:15px"src="https://domyinsurance.com/live/public/admincss/img/logo.png"></center>

          <table border="1" style="color:#333;font-family:Helvetica,Arial,sans-serif;width:100%;border-collapse:collapse;border-spacing:0">

          <tbody>

          <tr style="background:#535da6">

          <td colspan="2" style="text-align:center;font-size:18px;color:#fff;padding:10px 0">Appointment</td>

          </tr>


          <tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment for which service</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$request->regarding_shortname.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Type of meeting</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$get_minute->worktype.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment with whom</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$insurancecompany->company_name.'('.$insurancecompany->insuranceid.')

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment Date</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$date.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment Time (EST)</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

               '. $time .'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Email</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                 '.$client_email.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Phone</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '. $insurancecompany->telephone1 .'

              </p>

          </td>

      </tr></tbody></table>
      <td colspan="2" style="text-align:center;padding:10px 320px;">
        <a href="https://www.google.com/calendar/render?action=TEMPLATE&text=' . urlencode("Appointment: $request->regarding_shortname || $insurancecompany->company_name ($insurancecompany->insuranceid) ") . '&dates=' . urlencode($eventStart . '/' . $eventEnd) . '&details=' . urlencode("$get_minute->worktype") . '&location=&sf=true&output=xml" target="_blank" style="display:inline-block;background-color:#4285f4;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to Google Calendar</a>
        
        <!-- Outlook Calendar button -->
        <a href="https://outlook.live.com/owa/?path=/calendar/action/compose&rru=addevent&startdt=' . urlencode($eventStartOutlook) . '&enddt=' . urlencode($eventEndOutlook) . '&subject=' . urlencode("Appointment: $request->regarding_shortname || $insurancecompany->company_name ($insurancecompany->insuranceid)") . '&location=&body=' . urlencode("$get_minute->worktype") . '" target="_blank" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to 365 Outlook Calendar</a>
        
        <!-- Outlook 2007 Calendar button -->
        <a href="' . $outlook2007Link . '" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px"> Add to Outlook 2007 Calendar</a>
    </td>
      </div>

      </body>

      </html>';

             }else{

               $html='';

             }  

       }else if($request->client_type=="agent_broker"){

        $agentbroker =DB::table('agents')->select('id','company_name','email','telephone1','fname','lname','agent_id')->where('agent_id',$request->agent_broker)->first();

        $outlook2007Link = "https://domyinsurance.com/live/public/download_outlook_2007.php?"  
        . "eventSummary=" . urlencode($get_minute->worktype ?? '')
        . "&eventDescription=" . urlencode($request->regarding_shortname)
        . "&eventStart=" . urlencode($eventStart)
        . "&eventEnd=" . urlencode($eventEnd)
        . "&eventCompanyname=" . urlencode($agentbroker->company_name);

        $timeParts = explode(' - ', $time);
        $startTime = trim($timeParts[0]);
        $endTime = trim($timeParts[1]);

        $eventStart =\Carbon\Carbon::parse($date . ' ' . $startTime)->format('Ymd\THis');
        $eventEnd = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Ymd\THis');

        $eventStartOutlook = \Carbon\Carbon::parse($date . ' ' . $startTime)->format('Y-m-d\TH:i:s');
        $eventEndOutlook = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Y-m-d\TH:i:s');

          $client_email = $agentbroker->email;

          $html='<!DOCTYPE html>

          <html lang="en-US">

          <head>

              <meta charset="utf-8">

              <title> Welcome To Do My Insurance</title>

          </head>

          <body>

 <div style="margin:40px;display:table;width:100%;text-align:center">

 <center><img style="height:100px;margin-top:20px;margin-bottom:15px"src="https://domyinsurance.com/live/public/admincss/img/logo.png"></center>

          <table border="1" style="color:#333;font-family:Helvetica,Arial,sans-serif;width:100%;border-collapse:collapse;border-spacing:0">

          <tbody>

          <tr style="background:#535da6">

          <td colspan="2" style="text-align:center;font-size:18px;color:#fff;padding:10px 0">Appointment</td>

          </tr>

            <tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment for which service</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$request->regarding_shortname.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Type of meeting</p>

          </td>

       <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">
    <p style="margin-bottom:0px">
        ' . ($get_minute->worktype ?? '') . '
    </p>
</tr>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment with whom</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$agentbroker->company_name.'('.$agentbroker->agent_id.')

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment Date</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$date.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment Time (EST)</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

               '. $time .'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Email</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                 '.$client_email.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Phone</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '. $agentbroker->telephone1 .'

              </p>

          </td>

      </tr></tbody></table>
      <td colspan="2" style="text-align:center;padding:10px 320px;">
        <a href="https://www.google.com/calendar/render?action=TEMPLATE&text=' . urlencode("Appointment: $request->regarding_shortname || $agentbroker->company_name ($agentbroker->agent_id) ") . '&dates=' . urlencode($eventStart . '/' . $eventEnd) . '&details=' .urlencode($get_minute->worktype ?? '') . '&location=&sf=true&output=xml" target="_blank" style="display:inline-block;background-color:#4285f4;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to Google Calendar</a>
        
        <!-- Outlook Calendar button -->
        <a href="https://outlook.live.com/owa/?path=/calendar/action/compose&rru=addevent&startdt=' . urlencode($eventStartOutlook) . '&enddt=' . urlencode($eventEndOutlook) . '&subject=' . urlencode("Appointment: $request->regarding_shortname || $agentbroker->company_name ($agentbroker->agent_id)") . '&location=&body=' . urlencode($get_minute->worktype ?? '') . '" target="_blank" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to 365 Outlook Calendar</a>
        
        <!-- Outlook 2007 Calendar button -->
        <a href="' . $outlook2007Link . '" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px"> Add to Outlook 2007 Calendar</a>
    </td></div>

      </body>

      </html>';

       }

       elseif($request->client_type =='member')

       {

          $member =DB::table('customers')->select('id','company_name','email','telephone1','filename','typename','fname','lname')->where('filename',$request->customer)->first();

          $outlook2007Link = "https://domyinsurance.com/live/public/download_outlook_2007.php?"
        . "eventSummary=" . urlencode($get_minute->worktype)
        . "&eventDescription=" . urlencode($request->regarding_shortname)
        . "&eventStart=" . urlencode($eventStart)
        . "&eventEnd=" . urlencode($eventEnd)
        . "&eventCompanyname=" . urlencode($member->company_name)
        . "&eventFilename=" . urlencode($member->filename);

        $timeParts = explode(' - ', $time);
        $startTime = trim($timeParts[0]);
        $endTime = trim($timeParts[1]);

        $eventStart =\Carbon\Carbon::parse($date . ' ' . $startTime)->format('Ymd\THis');
        $eventEnd = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Ymd\THis');

        $eventStartOutlook = \Carbon\Carbon::parse($date . ' ' . $startTime)->format('Y-m-d\TH:i:s');
        $eventEndOutlook = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Y-m-d\TH:i:s');

          $client_email = $member->email;

          $html='

          <!DOCTYPE html>

          <html lang="en-US">

          <head>

              <meta charset="utf-8">

              <title> Welcome To Do My Insurance</title>

          </head>

          <body>

 <div style="margin:40px;display:table;width:96%;text-align:center">

 <center><img style="height:100px;margin-top:20px;margin-bottom:15px"src="https://domyinsurance.com/live/public/admincss/img/logo.png"></center>

          <table border="1" style="color:#333;font-family:Helvetica,Arial,sans-serif;width:100%;border-collapse:collapse;border-spacing:0">

          <tbody>

          <tr style="background:#535da6">

          <td colspan="2" style="text-align:center;font-size:18px;color:#fff;padding:10px 0">Appointment</td>

          </tr>

          <tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment for which service</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$request->regarding_shortname.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Type of meeting</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$get_minute->worktype.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment with whom</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$member->typename . ' ' . $member->fname . ' ' . $member->lname.'('.$member->filename.')

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment Date</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$date.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment Time (EST)</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

               '. $time .'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Email</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                 '.$client_email.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Phone</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '. $member->telephone1 .'

              </p>

          </td>

      </tr></tbody></table>
      <td colspan="2" style="text-align:center;padding:10px 320px;">
        <a href="https://www.google.com/calendar/render?action=TEMPLATE&text=' . urlencode("Appointment: $request->regarding_shortname || $member->company_name ($member->filename) ") . '&dates=' . urlencode($eventStart . '/' . $eventEnd) . '&details=' . urlencode("$get_minute->worktype") . '&location=&sf=true&output=xml" target="_blank" style="display:inline-block;background-color:#4285f4;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to Google Calendar</a>
        
        <!-- Outlook Calendar button -->
        <a href="https://outlook.live.com/owa/?path=/calendar/action/compose&rru=addevent&startdt=' . urlencode($eventStartOutlook) . '&enddt=' . urlencode($eventEndOutlook) . '&subject=' . urlencode("Appointment: $request->regarding_shortname || $member->company_name ($member->filename)") . '&location=&body=' . urlencode("$get_minute->worktype") . '" target="_blank" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to 365 Outlook Calendar</a>
        
        <!-- Outlook 2007 Calendar button -->
        <a href="' . $outlook2007Link . '" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px"> Add to Outlook 2007 Calendar</a>
    </td></div>

      </body>

      </html>';

       }else{

        $html='';

      } 
    
        $employees_email=DB::table('employees')->select('email')->where('id','=',$request->employee)->first();

         if(isset($employees_email->email) && $employees_email->email!=''){

             $ee_email=$employees_email->email;

         }else{

           $ee_email='';

         }

        $employees_email=DB::table('employees')->select('email')->where('id','=',$request->employee)->first();

         if(isset($employees_email->email) && $employees_email->email!=''){

             $ee_email=$employees_email->email;

         }else{

           $ee_email='';

         }

         $emailsenderinfo = DB::table('emailsenderinfo')->where('subject', 'Appointment')->first();
         $to = $client_email ?? '';
         $admin_email = $emailsenderinfo->sendermail ?? '';
         $cc_emails = array_map('trim', explode(',', $emailsenderinfo->receiveremail));
        
        $daE = array(
            'name'=> "Do My Insurance",
            'email'=>  $admin_email,
            'subject'=> "Appointment Scheduled",
            'message'=> $html ?? null,
        );

    // Check if client email is valid
    $validToEmail = filter_var($to, FILTER_VALIDATE_EMAIL) ? $to : null;

    // Check if there are valid CC emails
    $validCcEmails = array_filter($cc_emails, function ($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    });

    if (isset($request->notification)) {
        Mail::send([], [], function ($message) use ($daE, $validToEmail, $validCcEmails) {
            $message->from($daE['email'], $daE['name']);

            if ($validToEmail) {
                $message->to($validToEmail);
            }

            if (!empty($validCcEmails)) {
                $message->cc($validCcEmails);
            }

            $message->subject($daE['subject']);
           $message->html($daE['message']);
        });
    }

        $position->save();

        $id = $position->id;


             return redirect('broker-agent/appointmentss/create?tab=list')->with('success','Appointment Added Successfully');

        }else{

             return redirect()->back()->with('msg', 'Appointment is booked of someone at this selectedtime.');

        }





    }

   public function send_appointment_mail(Request $request)

    { 

       $id=$request->id;

       $appointment_details= DB::table('appointment')->where('id',$id)->first();

       $client_email= DB::table('commonregisters')->select('company_name','filename')->where('filename',$appointment_details->client_id)->first();

        $email= $request->email;

        $company_name =$client_email->company_name;

        $regarding =$appointment_details->regarding;

        $work_type =$appointment_details->work_type;

        $priority =$appointment_details->priority;

        $details =$appointment_details->details;

        $starttime =$appointment_details->starttime;

        $startdate =$appointment_details->startdate;

        } 

    public function storeRegard(Request $request)

    {

        $regading = new Regards();

        $regading->name = $request->name;

        $regading->save();

    }

    public function show()
    {

    }

    public function edit(Request $request, $id)

    {  
        $service = DB::table('services')->get();
        $appoinment = Appointment::where('id', $id)->first();      

        $work_type_emp =DB::table('employees')->select('id','fname','mname','lname')->get();

        $branch = Branch::All(); 

        $work_type = Appointment_worktype::All();

        $employee = DB::table('employees')

            ->select('employees.*')

            ->where('employees.status','=',1)

            ->orderBy('employees.fname', 'asc')

            ->get();

            // print_r($employee);exit;

        $emp1 = employee_admin::where('status','=',1)->orderBy('fname', 'asc')->get();

        $start =date('Y-m-d',strtotime($request->startdate)); 


        $end = date('Y-m-d',strtotime($request->enddate));

        $employee1 = DB::Table('empschedules')->selectRaw('TIMEDIFF(emp_out,emp_in) as total,TIMEDIFF(launch_out,launch_in) as breaktime,TIMEDIFF(launch_out_second,launch_in_second) as breaktime1,emp_out,launch_in,launch_out,emp_in,ip_address,note,emp_in_date,id,employee_id,launch_out_second,launch_in_second')->whereBetween('emp_in_date', [$start, $end])->get();

        $sum = 0; 
        //->where('status','1')
        $insurance_company = DB::table('insurancecompany')->get();
        //->where('status','1')
        $agent_brokers = DB::table('agents')->get();
        //->where('status','1')
        $members = DB::table('customers')->get();

        foreach($employee1 as $emp)

        {

            $in = date('H:i',strtotime($emp->emp_in));

            $out = date('H:i',strtotime($emp->emp_out));

            $lunch_in = date('H:i',strtotime($emp->launch_in));

            $lunch_out = date('H:i',strtotime($emp->launch_out));

            $total = date("H:i:s",strtotime($emp->total));

            if($emp->breaktime==NULL)

            {

                $breaktime ="00:00:00";

            }

            else

            {

                $breaktime = date("H:i:s",strtotime($emp->breaktime));

            }

            if($emp->breaktime==NULL)

            {

                $breaktime ="00:00:00";

            }

            else

            {

                $breaktime = date("H:i:s",strtotime($emp->breaktime));

            }

            if($emp->breaktime1==NULL)

            {

                $breaktime1 ="00:00:00";

            }

            else

            {

                $breaktime1 = date("H:i:s",strtotime($emp->breaktime1));

            }

            $total1 = floor($total)-(floor($breaktime) + floor ($breaktime1));

            $sum +=$total1;

        }

        $work_type = Appointment_worktype::All();  

        return View('broker-agent.appointment.edit',compact(['employee','service','appoinment','employee1','emp1','sum','work_type','work_type','work_type_emp','insurance_company','agent_brokers','members']));

    }

    public function update(Request $request, $id)

    {

    //    echo "<pre>";print_r($_POST);exit;

    $position = new Appointment;

    $position = Appointment::find($id);

    $get_minute =DB::table('appoinment_wotktype')->select('worktype','short_name')->where('id',$request->type_of_meeting)->first();

      // $date= $request->date;

       $date=  date("M d Y",strtotime($request->date));

      $minute = '30';

       $appointment_time=date('h:i A ', strtotime($request->time));

     $time=date('h:i A ', strtotime($request->time)) .' - '.date("h:i A", strtotime('+'.$minute.' minutes', strtotime($appointment_time)));

    //    $service = Service::find($request->regarding);

    //    $service_name=$service->service_name;

       $service_name=$request->regarding;   
      $work_type=$request->type_of_meeting;
     $position->regard_short= $request->regarding_shortname;
     $position->regarding= $request->regarding;
     $position->sub_type = $request->subType;
     $position->type_of_meeting= $request->type_of_meeting;
     $position->employee= $request->employee;
     $position->appo_with= $request->employee;
     $position->client_type= $request->client_type;
     $position->client_id= 'Other';
     $position->notification = isset($request->notification) ? 1 : 0;
     $position->reminder = isset($request->reminder) ? 1 : 0;
     $position->notificationreceive = $request->notificationreceive;
     $position->alertOn = $request->alertOn;   
     $position->appointment_attend = $request->appointment_attend;

   if ($request->client_type == "insurance_company") {

    $position->client_id = $request->insurance_company;

    $insurancecompany = DB::table('insurancecompany')
        ->select('id')
        ->where('insuranceid', $request->insurance_company)
        ->first();

    if (!$insurancecompany) {
        return back()->withInput()->with('error', 'Selected insurance company was not found.');
    }

    $position->client_id_no = $insurancecompany->id;


} else if ($request->client_type == "agent_broker") {

    $position->client_id = $request->agent_broker;

    $agentbroker = DB::table('agents')
        ->select('id')
        ->where('agent_id', $request->agent_broker)
        ->first();

    if (!$agentbroker) {
        return back()->withInput()->with('error', 'Selected agent/broker was not found.');
    }

    $position->client_id_no = $agentbroker->id;


} else if ($request->client_type == "member") {

    $position->client_id = $request->customer;

    $member = DB::table('customers')
        ->select('id')
        ->where('filename', $request->customer)
        ->first();

    if (!$member) {
        return back()->withInput()->with('error', 'Selected member was not found.');
    }

    $position->client_id_no = $member->id;
}

    $position->work_type_id= $get_minute->short_name;
    $position->work_type= $get_minute->worktype;
    $position->priority = $request->priority;
    $position->details = $request->details;
    $position->other_details = $request->other_details;
    $position->other_details_email = $request->other_details_email;
    $position->other_details_phone = $request->other_details_phone;
    $position->other_details_select = $request->other_details_select;
    $position->other_details_ext = $request->other_details_ext;
    $position->starttime= date('h:i A ', strtotime($request->time));
    $position->endtime = date("h:i A", strtotime('+'.$minute.' minutes', strtotime($appointment_time)));
    $position->startdate= date('Y-m-d',strtotime($request->date));
    $position->enddate=date('Y-m-d',strtotime($request->date));
    $position->appointment_by='Admin';
    $sttime = $request->starttime;
    $endtime = $request->endtime;
    $sttime = $request->starttime;
    $endtime = $request->endtime;


    if(!empty($request->participants)){

        $participants = implode(",",$request->participants);    

    }else{

        $participants='';

    }

    $position->participant = $participants;
    $timeParts = explode(' - ', $time);
    $startTime = trim($timeParts[0]);
    $endTime = trim($timeParts[1]);

    // Get the formatted UTC times for Google Calendar
    $eventStart =\Carbon\Carbon::parse($date . ' ' . $startTime)->format('Ymd\THis');
    $eventEnd = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Ymd\THis');

    $eventStartOutlook = \Carbon\Carbon::parse($date . ' ' . $startTime)->format('Y-m-d\TH:i:s');
    $eventEndOutlook = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Y-m-d\TH:i:s');

    $appoinment = Appointment::Where('startdate','=',date('Y-m-d',strtotime($request->startdate)))

                    ->Where('starttime','=',$request->starttime)

                    ->Where('id','!=',$id)

                    ->orWhere('endtime','=',$request->endtime)->get();

    $is_saveed = count($appoinment);


    if($is_saveed == 0){

        $position->save();

        if($request->client_type=="insurance_company"){

            $position->client_id= $request->insurance_company;
            $timeParts = explode(' - ', $time);
            $startTime = trim($timeParts[0]);
            $endTime = trim($timeParts[1]);
    
            // Get the formatted UTC times for Google Calendar
            $eventStart =\Carbon\Carbon::parse($date . ' ' . $startTime)->format('Ymd\THis');
            $eventEnd = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Ymd\THis');
    
            $eventStartOutlook = \Carbon\Carbon::parse($date . ' ' . $startTime)->format('Y-m-d\TH:i:s');
            $eventEndOutlook = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Y-m-d\TH:i:s');

              $insurancecompany =DB::table('insurancecompany')->select('id','email','telephone1','company_name','insuranceid')->where('insuranceid',$request->insurance_company)->first();

              $outlook2007Link = "https://domyinsurance.com/live/public/download_outlook_2007.php?"
                                . "eventSummary=" . urlencode($get_minute->worktype)
                                . "&eventDescription=" . urlencode($request->regarding_shortname)
                                . "&eventStart=" . urlencode($eventStart)
                                . "&eventEnd=" . urlencode($eventEnd)
                                . "&eventCompanyname=" . urlencode($insurancecompany->company_name)
                                . "&eventFilename=" . urlencode($insurancecompany->insuranceid);

              if(isset($insurancecompany)){

                  $position->client_id_no= $insurancecompany->id;

                  if($insurancecompany->email){

                     $client_email= $insurancecompany->email;

                  }else{

                     $client_email= '';

                  }

                $html='<!DOCTYPE html>

                <html lang="en-US">

                <head>

                    <meta charset="utf-8">

                    <title> Welcome To Do My Insurance</title>

                </head>

                <body>

       <div style="margin:40px;display:table;width:96%;text-align:center">

       <center><img style="height:100px;margin-top:20px;margin-bottom:15px"src="https://domyinsurance.com/live/public/admincss/img/logo.png"></center>

        <table border="1" style="color:#333;font-family:Helvetica,Arial,sans-serif;width:100%;border-collapse:collapse;border-spacing:0">

        <tbody>

        <tr style="background:#535da6">

        <td colspan="2" style="text-align:center;font-size:18px;color:#fff;padding:10px 0">Appointment</td>

        </tr>

        <tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Appointment for which service</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

              '.$request->regarding_shortname.'

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Type of meeting</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

              '.$get_minute->worktype.'

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Appointment with whom</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

             '.$insurancecompany->company_name.'('.$insurancecompany->insuranceid.')

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Appointment Date</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

              '.$date.'

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Appointment Time (EST)</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

             '. $time .'

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Email</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

               '.$client_email.'

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Phone</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

              '. $insurancecompany->telephone1 .'

            </p>

        </td>

    </tr></tbody></table>
    <td colspan="2" style="text-align:center;padding:10px 320px;">
        <a href="https://www.google.com/calendar/render?action=TEMPLATE&text=' . urlencode("Appointment: $request->regarding_shortname || $insurancecompany->company_name ($insurancecompany->insuranceid) ") . '&dates=' . urlencode($eventStart . '/' . $eventEnd) . '&details=' . urlencode("$get_minute->worktype") . '&location=&sf=true&output=xml" target="_blank" style="display:inline-block;background-color:#4285f4;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to Google Calendar</a>
        
        <!-- Outlook Calendar button -->
        <a href="https://outlook.live.com/owa/?path=/calendar/action/compose&rru=addevent&startdt=' . urlencode($eventStartOutlook) . '&enddt=' . urlencode($eventEndOutlook) . '&subject=' . urlencode("Appointment: $request->regarding_shortname || $insurancecompany->company_name ($insurancecompany->insuranceid)") . '&location=&body=' . urlencode("$get_minute->worktype") . '" target="_blank" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to 365 Outlook Calendar</a>
        
        <!-- Outlook 2007 Calendar button -->
        <a href="' . $outlook2007Link . '" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px"> Add to Outlook 2007 Calendar</a>
    </td></div>

    </body>

    </html>';

           }else{

             $html='';

           }  

     }else if($request->client_type=="agent_broker"){

        $agentbroker =DB::table('agents')->select('id','company_name','email','telephone1','fname','lname','agent_id')->where('agent_id',$request->agent_broker)->first();

        $outlook2007Link = "https://domyinsurance.com/live/public/download_outlook_2007.php?"
        . "eventSummary=" . urlencode($get_minute->worktype)
        . "&eventDescription=" . urlencode($request->regarding_shortname)
        . "&eventStart=" . urlencode($eventStart)
        . "&eventEnd=" . urlencode($eventEnd)
        . "&eventCompanyname=" . urlencode($agentbroker->company_name);

        $timeParts = explode(' - ', $time);
        $startTime = trim($timeParts[0]);
        $endTime = trim($timeParts[1]);

        $eventStart =\Carbon\Carbon::parse($date . ' ' . $startTime)->format('Ymd\THis');
        $eventEnd = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Ymd\THis');

        $eventStartOutlook = \Carbon\Carbon::parse($date . ' ' . $startTime)->format('Y-m-d\TH:i:s');
        $eventEndOutlook = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Y-m-d\TH:i:s');

        $client_email = $agentbroker->email;

        $html='<!DOCTYPE html>
        <html lang="en-US">
        <head>
            <meta charset="utf-8">
            <title> Welcome To Do My Insurance</title>
        </head>
        <body>
<div style="margin:40px;display:table;width:96%;text-align:center">
<center><img style="height:100px;margin-top:20px;margin-bottom:15px"src="https://domyinsurance.com/live/public/admincss/img/logo.png"></center>
        <table border="1" style="color:#333;font-family:Helvetica,Arial,sans-serif;width:100%;border-collapse:collapse;border-spacing:0">
        <tbody>
        <tr style="background:#535da6">
        <td colspan="2" style="text-align:center;font-size:18px;color:#fff;padding:10px 0">Appointment</td>
        </tr>
        <tr>
        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">
            <p style="margin-bottom:0px">Appointment for which service</p>
        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

              '.$request->regarding_shortname.'

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Type of meeting</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

              '.$get_minute->worktype.'

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Appointment with whom</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

             '.$agentbroker->company_name.'('.$agentbroker->agent_id.')

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Appointment Date</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

              '.$date.'

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Appointment Time (EST)</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

             '. $time .'

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Email</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

               '.$client_email.'

            </p>

        </td>

    </tr><tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Phone</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

              '. $agentbroker->telephone1 .'

            </p>

        </td>

    </tr></tbody></table>
    <td colspan="2" style="text-align:center;padding:10px 320px;">
        <a href="https://www.google.com/calendar/render?action=TEMPLATE&text=' . urlencode("Appointment: $request->regarding_shortname || $agentbroker->company_name ($agentbroker->agent_id) ") . '&dates=' . urlencode($eventStart . '/' . $eventEnd) . '&details=' . urlencode("$get_minute->worktype") . '&location=&sf=true&output=xml" target="_blank" style="display:inline-block;background-color:#4285f4;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to Google Calendar</a>
        
        <!-- Outlook Calendar button -->
        <a href="https://outlook.live.com/owa/?path=/calendar/action/compose&rru=addevent&startdt=' . urlencode($eventStartOutlook) . '&enddt=' . urlencode($eventEndOutlook) . '&subject=' . urlencode("Appointment: $request->regarding_shortname || $agentbroker->company_name ($agentbroker->agent_id)") . '&location=&body=' . urlencode("$get_minute->worktype") . '" target="_blank" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to 365 Outlook Calendar</a>
        
        <!-- Outlook 2007 Calendar button -->
        <a href="' . $outlook2007Link . '" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px"> Add to Outlook 2007 Calendar</a>
    </td></div>

    </body>

    </html>';

     }

     elseif($request->client_type =='member')

     {

        $member =DB::table('customers')->select('id','company_name','email','telephone1','filename','typename','fname','lname')->where('filename',$request->customer)->first();

        $outlook2007Link = "https://domyinsurance.com/live/public/download_outlook_2007.php?"
        . "eventSummary=" . urlencode($get_minute->worktype)
        . "&eventDescription=" . urlencode($request->regarding_shortname)
        . "&eventStart=" . urlencode($eventStart)
        . "&eventEnd=" . urlencode($eventEnd)
        . "&eventCompanyname=" . urlencode($member->company_name);

        $timeParts = explode(' - ', $time);
        $startTime = trim($timeParts[0]);
        $endTime = trim($timeParts[1]);

        $eventStart =\Carbon\Carbon::parse($date . ' ' . $startTime)->format('Ymd\THis');
        $eventEnd = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Ymd\THis');

        $eventStartOutlook = \Carbon\Carbon::parse($date . ' ' . $startTime)->format('Y-m-d\TH:i:s');
        $eventEndOutlook = \Carbon\Carbon::parse($date . ' ' . $endTime)->format('Y-m-d\TH:i:s');
        
        $client_email = $member->email;

        $html='

        <!DOCTYPE html>

        <html lang="en-US">

        <head>

            <meta charset="utf-8">

            <title> Welcome To Do My Insurance</title>

        </head>

        <body>

            <div style="margin:40px;display:table;width:96%;text-align:center">

            <center><img style="height:100px;margin-top:20px;margin-bottom:15px"src="https://domyinsurance.com/live/public/admincss/img/logo.png"></center>

        <table border="1" style="color:#333;font-family:Helvetica,Arial,sans-serif;width:100%;border-collapse:collapse;border-spacing:0">

        <tbody>

        <tr style="background:#535da6">

        <td colspan="2" style="text-align:center;font-size:18px;color:#fff;padding:10px 0">Appointment</td>

        </tr>

        <tr>

        <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

            <p style="margin-bottom:0px">Appointment for which service</p>

        </td>

        <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

            <p style="margin-bottom:0px">

              '.$request->regarding_shortname.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Type of meeting</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$get_minute->worktype.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment with whom</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

             

              <p style="margin-bottom:0px">

               '.$member->typename . ' ' . $member->fname . ' ' . $member->lname.'('.$member->filename.')

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment Date</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '.$date.'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Appointment Time (EST)</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

             

              <p style="margin-bottom:0px">

               '. $time .'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Email</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                 '. $client_email .'

              </p>

          </td>

      </tr><tr>

          <td style="width:40%;text-align:left;font-weight:bold;border:1px solid #ccc;height:30px;padding:0 10px">

              <p style="margin-bottom:0px">Phone</p>

          </td>

          <td style="width:60%;text-align:left;padding:0 10px;border:1px solid #ccc;height:30px">

              <p style="margin-bottom:0px">

                '. $member->telephone1 .'

              </p>

          </td>

      </tr></tbody></table>
      <td colspan="2" style="text-align:center;padding:10px 320px;">
          <a href="https://www.google.com/calendar/render?action=TEMPLATE&text=' . urlencode("Appointment: $request->regarding_shortname || $member->company_name ($member->filename) ") . '&dates=' . urlencode($eventStart . '/' . $eventEnd) . '&details=' . urlencode("$get_minute->worktype") . '&location=&sf=true&output=xml" target="_blank" style="display:inline-block;background-color:#4285f4;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to Google Calendar</a>        
          
          <!-- Outlook Calendar button -->
          <a href="https://outlook.live.com/owa/?path=/calendar/action/compose&rru=addevent&startdt=' . urlencode($eventStartOutlook) . '&enddt=' . urlencode($eventEndOutlook) . '&subject=' . urlencode("Appointment: $request->regarding_shortname || $member->company_name ($member->filename)") . '&location=&body=' . urlencode("$get_minute->worktype") . '" target="_blank" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px">Add to 365 Outlook Calendar</a>
          
          <!-- Outlook 2007 Calendar button -->
          <a href="' . $outlook2007Link . '" style="display:inline-block;background-color:#0072c6;color:#ffffff;font-family:Helvetica, Arial, sans-serif;font-size:14px;line-height:44px;text-align:center;text-decoration:none;width:200px;-webkit-text-size-adjust:none;mso-hide:all;border-radius:2px;margin:5px"> Add to Outlook 2007 Calendar</a>
      </td></div>

      </body>

      </html>';

             }else{

               $html='';

             }  

       }

        $employees_email=DB::table('employees')->select('email')->where('id','=',$request->employee)->first();

         if(isset($employees_email->email) && $employees_email->email!=''){

             $ee_email=$employees_email->email;

         }else{

           $ee_email='';

         }

         $emailsenderinfo = DB::table('emailsenderinfo')->where('subject', 'Appointment')->first();
                
            $to = $client_email ?? '';
            $admin_email = $emailsenderinfo->sendermail ?? '';
            $cc_emails = array_map('trim', explode(',', $emailsenderinfo->receiveremail));

        $daE = array(
            'name' => "Do My Insurance",
            'email' =>  $admin_email,
            'subject' => "Schedule Appointment",
            'message' => $html,
        
        );

        // Check if client email is valid
        $validToEmail = filter_var($to, FILTER_VALIDATE_EMAIL) ? $to : null;

        // Check if there are valid CC emails
        $validCcEmails = array_filter($cc_emails, function ($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        });

        if (isset($request->notification)) {

            Mail::send([], [], function ($message) use ($daE, $validToEmail, $validCcEmails) {

                $message->from($daE['email'], $daE['name']);

                if ($validToEmail) {
                    $message->to($validToEmail);
                }

                if (!empty($validCcEmails)) {
                    $message->cc($validCcEmails);
                }

                $message->subject($daE['subject']);

                // OLD:
                // $message->setBody($daE['message'], 'text/html');

                // NEW:
                $message->html($daE['message']);
            });
        }
            return redirect('broker-agent/appointmentss/create?tab=list')->with('success','Appointment Updated Successfully');

        }

    

public function getcounty(Request $request)

    {

        $data = taxstate::select('county','id','countycode')->where('state',$request->id)->take(1000)->get();

        return response()->json($data);  

    }

public function getcountycode(Request $request)

    {

        $data = taxstate::select('countycode','id')->where('county',$request->id)->take(1000)->get();

        return response()->json($data);  

    }

    public function destroy($id)

    {

        Appointment::where('id',$id)->delete();

        return redirect('broker-agent/appointmentss/create?tab=list')->with('success','Appointment Deleted Successfully');

    }
    public function getavailabletime(Request $request)
    {
        
        $work_type= $request->work_type;
        $emp = $request->employee;       
        $date =  date('Y-m-d',strtotime($request->date));

        /* get total minte -- START */
        
        $get_minute =DB::table('appoinment_wotktype')->select('total_minute')->where('id',$work_type)->first();

        if(isset($get_minute->total_minute) && $get_minute->total_minute != '' && $get_minute->total_minute != null){
            $minute = $get_minute->total_minute;
        }else{
            $minute = '30';
        }
        /*  get total minte -- END */

        /*  Find Employee Schedule -- START */
            $get_emptype = employee_admin::where('id', $emp)->first();
           
            if(isset($get_emptype->types) && $get_emptype->types=='1')
            {
                $columns = [
                    'mon' => ['mon', 'mon2', 'mon3', 'mon4', 'mon5', 'mon6', 'mon7'],
                    'tue' => ['tue', 'tue2', 'tue3', 'tue4', 'tue5', 'tue6', 'tue7'],
                    'wed' => ['wed', 'wed2', 'wed3', 'wed4', 'wed5', 'wed6', 'wed7'],
                    'thu' => ['thu', 'thu2', 'thu3', 'thu4', 'thu5', 'thu6', 'thu7'],
                    'fri' => ['fri', 'fri2', 'fri3', 'fri4', 'fri5', 'fri6', 'fri7'],
                    'sat' => ['sat', 'sat2', 'sat3', 'sat4', 'sat5', 'sat6', 'sat7'],
                    'sun' => ['sun', 'sun2', 'sun3', 'sun4', 'sun5', 'sun6', 'sun7']
                ];

                $day = strtolower(date('D', strtotime($request->date)));
                
                

                if (array_key_exists($day, $columns)) {
                    $chosenColumns = $columns[$day];
                } else {
                    // Handle case if the day doesn't exist in the columns array
                    $chosenColumns = [];
                }

                $get_emp = employee_admin::where('id', $emp)->where(function($query) use ($chosenColumns) {
                    foreach ($chosenColumns as $column) {
                        $query->orWhere($column, 1);
                    }
                })->first();
    
            }else{

                $selecteddate= strtotime($date);
                $get_emp = DB::table('empschedules')->select('empschedules.*','schedule_emp_dates.*')
                            ->leftJoin('schedule_emp_dates', 'schedule_emp_dates.emp_sch_id', 'empschedules.id')
                            ->where('schedule_emp_dates.date_1',$selecteddate)
                            ->where('empschedules.emp_name','=',$emp)->first();

                if(!(isset($get_emp) && $get_emp !='')){
                    $day = strtolower(date('l', strtotime($request->date)));

                    $get_emp = employee_admin::where('id', $emp)->where($day, 1)->first();
                }

            }
            

        if(isset($get_emp) &&   $get_emp !=''){


             if(isset($get_emptype->types) && $get_emptype->types=='1')
            {
                //Tue
                if($day == "tue"){
                if($get_emp->Tue=='1')
                {
                    $startanyone=$get_emp->time_period_startm;
                    $endtimeanyone=$get_emp->time_period_endm;

                }
                elseif ($get_emp->Tue2=='1') {
                    $startanyone=$get_emp->time_period_startt;
                    $endtimeanyone=$get_emp->time_period_endt;
                }
                elseif ($get_emp->Tue3=='1') {
                    $startanyone=$get_emp->time_period_startw;
                    $endtimeanyone=$get_emp->time_period_endw;
                    
                }
                elseif ($get_emp->Tue4=='1') {
                    $startanyone=$get_emp->time_period_startth;
                    $endtimeanyone=$get_emp->time_period_endth;
                }
                elseif ($get_emp->Tue5=='1') {
                    $startanyone=$get_emp->time_period_startf;
                    $endtimeanyone=$get_emp->time_period_endf;
                    
                }
                elseif ($get_emp->Tue6=='1') {
                    $startanyone=$get_emp->time_period_starts;
                    $endtimeanyone=$get_emp->time_period_ends;
                    
                }
                elseif ($get_emp->Tue7=='1') {
                    $startanyone=$get_emp->time_period_startsu;
                    $endtimeanyone=$get_emp->time_period_endsu;
                    
                }
                }

                //Mon
                elseif($day == "mon"){
                if($get_emp->Mon=='1')
                {
                    $startanyone=$get_emp->time_period_startm;
                    $endtimeanyone=$get_emp->time_period_endm;

                }
                elseif ($get_emp->Mon2=='1') {
                    $startanyone=$get_emp->time_period_startt;
                    $endtimeanyone=$get_emp->time_period_endt;
                }
                elseif ($get_emp->Mon3=='1') {
                    $startanyone=$get_emp->time_period_startw;
                    $endtimeanyone=$get_emp->time_period_endw;
                    
                }
                elseif ($get_emp->Mon4=='1') {
                    $startanyone=$get_emp->time_period_startth;
                    $endtimeanyone=$get_emp->time_period_endth;
                
                }
                elseif ($get_emp->Mon5=='1') {
                    $startanyone=$get_emp->time_period_startf;
                    $endtimeanyone=$get_emp->time_period_endf;
                    
                }
                elseif ($get_emp->Mon6=='1') {
                    $startanyone=$get_emp->time_period_starts;
                    $endtimeanyone=$get_emp->time_period_ends;
                    
                }
                elseif ($get_emp->Mon7=='1') {
                    $startanyone=$get_emp->time_period_startsu;
                    $endtimeanyone=$get_emp->time_period_endsu;
                    
                }
                }

                //Wed
                elseif($day == "wed"){
                if($get_emp->Wed=='1')
                {
                    $startanyone=$get_emp->time_period_startm;
                    $endtimeanyone=$get_emp->time_period_endm;

                }
                elseif ($get_emp->Wed2=='1') {
                    $startanyone=$get_emp->time_period_startt;
                    $endtimeanyone=$get_emp->time_period_endt;
                }
                elseif ($get_emp->Wed3=='1') {
                    $startanyone=$get_emp->time_period_startw;
                    $endtimeanyone=$get_emp->time_period_endw;
                    
                }
                elseif ($get_emp->Wed4=='1') {
                    $startanyone=$get_emp->time_period_startth;
                    $endtimeanyone=$get_emp->time_period_endth;
                    
                }
                elseif ($get_emp->Wed5=='1') {
                    $startanyone=$get_emp->time_period_startf;
                    $endtimeanyone=$get_emp->time_period_endf;
                    
                }
                elseif ($get_emp->Wed6=='1') {
                    $startanyone=$get_emp->time_period_starts;
                    $endtimeanyone=$get_emp->time_period_ends;
                    
                }
                elseif ($get_emp->Wed7=='1') {
                    $startanyone=$get_emp->time_period_startsu;
                    $endtimeanyone=$get_emp->time_period_endsu;
                    
                }
                }

                //Thu
                elseif($day == "thu"){
                if($get_emp->Thu=='1')
                {
                    $startanyone=$get_emp->time_period_startm;
                    $endtimeanyone=$get_emp->time_period_endm;

                }
                elseif ($get_emp->Thu2=='1') {
                    $startanyone=$get_emp->time_period_startt;
                    $endtimeanyone=$get_emp->time_period_endt;
                }
                elseif ($get_emp->Thu3=='1') {
                    $startanyone=$get_emp->time_period_startw;
                    $endtimeanyone=$get_emp->time_period_endw;
                    
                }
                elseif ($get_emp->Thu4=='1') {
                    $startanyone=$get_emp->time_period_startth;
                    $endtimeanyone=$get_emp->time_period_endth;
                    
                }
                elseif ($get_emp->Thu5=='1') {
                    $startanyone=$get_emp->time_period_startf;
                    $endtimeanyone=$get_emp->time_period_endf;
                    
                }
                elseif ($get_emp->Thu6=='1') {
                    $startanyone=$get_emp->time_period_starts;
                    $endtimeanyone=$get_emp->time_period_ends;
                    
                }
                elseif ($get_emp->Thu7=='1') {
                    $startanyone=$get_emp->time_period_startsu;
                    $endtimeanyone=$get_emp->time_period_endsu;
                    
                }
                }


                //Fri
                elseif($day == "fri"){
                if($get_emp->Fri=='1')
                {
                    $startanyone=$get_emp->time_period_startm;
                    $endtimeanyone=$get_emp->time_period_endm;

                }
                elseif ($get_emp->Fri2=='1') {
                    $startanyone=$get_emp->time_period_startt;
                    $endtimeanyone=$get_emp->time_period_endt;
                }
                elseif ($get_emp->Fri3=='1') {
                    $startanyone=$get_emp->time_period_startw;
                    $endtimeanyone=$get_emp->time_period_endw;
                    
                }
                elseif ($get_emp->Fri4=='1') {
                    $startanyone=$get_emp->time_period_startth;
                    $endtimeanyone=$get_emp->time_period_endth;
                    
                }
                elseif ($get_emp->Fri5=='1') {
                    $startanyone=$get_emp->time_period_startf;
                    $endtimeanyone=$get_emp->time_period_endf;
                    
                }
                elseif ($get_emp->Fri6=='1') {
                    $startanyone=$get_emp->time_period_starts;
                    $endtimeanyone=$get_emp->time_period_ends;
                    
                }
                elseif ($get_emp->Fri7=='1') {
                    $startanyone=$get_emp->time_period_startsu;
                    $endtimeanyone=$get_emp->time_period_endsu;
                    
                }
                }
                //Sat
                elseif($day == "sat"){
                if($get_emp->Sat=='1')
                {
                    $startanyone=$get_emp->time_period_startm;
                    $endtimeanyone=$get_emp->time_period_endm;

                }
                elseif ($get_emp->Sat2=='1') {
                    $startanyone=$get_emp->time_period_startt;
                    $endtimeanyone=$get_emp->time_period_endt;
                }
                elseif ($get_emp->Sat3=='1') {
                    $startanyone=$get_emp->time_period_startw;
                    $endtimeanyone=$get_emp->time_period_endw;
                    
                }
                elseif ($get_emp->Sat4=='1') {
                    $startanyone=$get_emp->time_period_startth;
                    $endtimeanyone=$get_emp->time_period_endth;
                    
                }
                elseif ($get_emp->Sat5=='1') {
                    $startanyone=$get_emp->time_period_startf;
                    $endtimeanyone=$get_emp->time_period_endf;
                    
                }
                elseif ($get_emp->Sat6=='1') {
                    $startanyone=$get_emp->time_period_starts;
                    $endtimeanyone=$get_emp->time_period_ends;
                    
                }
                elseif ($get_emp->Sat7=='1') {
                    $startanyone=$get_emp->time_period_startsu;
                    $endtimeanyone=$get_emp->time_period_endsu;
                    
                }
                }
                //Sun
                else{
                if($get_emp->Sun=='1')
                {
                    $startanyone=$get_emp->time_period_startm;
                    $endtimeanyone=$get_emp->time_period_endm;

                }
                elseif ($get_emp->Sun2=='1') {
                    $startanyone=$get_emp->time_period_startt;
                    $endtimeanyone=$get_emp->time_period_endt;
                }
                elseif ($get_emp->Sun3=='1') {
                    $startanyone=$get_emp->time_period_startw;
                    $endtimeanyone=$get_emp->time_period_endw;
                    
                }
                elseif ($get_emp->Sun4=='1') {
                    $startanyone=$get_emp->time_period_startth;
                    $endtimeanyone=$get_emp->time_period_endth;
                    
                }
                elseif ($get_emp->Sun5=='1') {
                    $startanyone=$get_emp->time_period_startf;
                    $endtimeanyone=$get_emp->time_period_endf;
                    
                }
                elseif ($get_emp->Sun6=='1') {
                    $startanyone=$get_emp->time_period_starts;
                    $endtimeanyone=$get_emp->time_period_ends;
                    
                }
                elseif ($get_emp->Sun7=='1') {
                    $startanyone=$get_emp->time_period_startsu;
                    $endtimeanyone=$get_emp->time_period_endsu;
                    
                }
                }
                
                $emp_shcedule = $get_emp->schedule_in_time.' - '.$get_emp->schedule_out_time;
                $stime =  strtotime($startanyone); 
                $etime =  strtotime($endtimeanyone);
                $timein_est = $get_emp->schedule_in_time ?? date("h:i A", strtotime($get_emp->real_work_time));
            }else{
       
                $emp_shcedule = $get_emp->schedule_in_time.' - '.$get_emp->schedule_out_time;
                 $stime =  strtotime($get_emp->schedule_in_time); 
                 $etime =  strtotime($get_emp->schedule_out_time);
                $timein_est = $get_emp->schedule_in_time ?? date("h:i A", strtotime($get_emp->real_work_time));
            }



            /* Working Hours start*/
            $working_hrs_array = array(
            '09:00 AM','09:30 AM','10:00 AM','10:30 AM','11:00 AM','11:30 AM','12:00 PM','12:30 PM','01:00 PM','01:30 PM','02:00 PM','02:30 PM','03:00 PM','03:30 PM','04:00 PM','04:30 PM','05:00 PM','05:30 PM'
            );
            /* Working Hours End*/

            /* Break In Break Out Time start*/
            $breakin_est ='01:00 PM';
            $breakout_est = '02:00 PM';
            $breaktime = array();

            for ($j=strtotime($breakin_est); $j < strtotime($breakout_est); $j++) { 
            if($j == strtotime($breakin_est)){
                $aj = date("h:i A", strtotime('+0 minutes', $j));
            }else{
                $aj = date("h:i A", strtotime('+'.$minute.' minutes', $j));
            }
            $j = strtotime($aj);
            $breaktime[] = $aj;
        }

        array_pop($breaktime);

        /* Break In Break Out Time End */

        /* Find another meeting -- START */
            $another_meeting = array();
            $adate = date('M-d-Y',strtotime($date));
            $ddate = date('Y-m-d',strtotime($date));
            $q3  = DB::table('appointment')->select('appointment.*')->leftJoin('employees', 'appointment.appo_with', 'employees.employee_id')->where('appointment.startdate','=',$ddate)->get();

            if(count($q3) > 0){
                foreach ($q3 as $value) {
                    if(isset($request->appo_id)  && $request->appo_id == $value->id){

                    }else{
                        $ams_est = $value->starttime;
                        $ame_est = $value->endtime;
                        $another_meeting[] = date("h:i A", strtotime('+0 minutes', strtotime($ams_est)));
                    }
                }
            }

            $remove_time = array_merge($breaktime,$another_meeting);
            $remove_time = array_unique($remove_time);


                /* Find another meeting -- END */
                $current_date = date('M-d-Y');
            if(strtotime($date) == strtotime($current_date)){
                $current_time = date('h:i A');
            }
            $current_time = '';
            /* Main loop -- START */
            
            $startTimeArray = [];
            $endTimeArray = [];
            $startTimeArray1 = [];
            $endTimeArray1 = [];
            

            if(isset($get_emptype->types) && $get_emptype->types=='1')
            {
            
                // for ($ie=$stime; $ie < $etime; $ie++)
                // {
                //     $minute12='30';
                //     $a = date("h:i A", strtotime('+'.$minute12.' minutes', $ie));
                //     $timein_a =   $a;
                //     $ie = strtotime($a);

                //     $next30Minute = date('h:i A', strtotime($timein_a) + (30 * 60));

                //     $startTimeArray1[strtotime($timein_a)] = [
                //                 'time' => $timein_a
                //             ];
                //     $endTimeArray1[strtotime($next30Minute)] = [
                //             'time' => $next30Minute,
                //         ];

                //     ksort($startTimeArray1);
                //     ksort($endTimeArray1);


                $minute12 = 30;
                    for ($ie = $stime; $ie < $etime; $ie = strtotime("+{$minute12} minutes", $ie)) {
                    $timein_a = date("h:i A", $ie);

                    // Calculate next 30 minutes time
                    $next30Minute = date('h:i A', $ie + (30 * 60));

                    // Store start and end times in arrays
                    $startTimeArray1[$ie] = ['time' => $timein_a];
                    $endTimeArray1[$ie + (30 * 60)] = ['time' => $next30Minute];

                    // Sort arrays by key
                    ksort($startTimeArray1);
                    ksort($endTimeArray1);
                        
                
                        $total_minutenew1 = '<div class="col-xs-5"><select name="time" id="select_startTime" class="form-control" style="margin-left:-14px;">';
                    foreach ($startTimeArray1 as $key => $value) {
                        $total_minutenew1 .= '<option value="'.$value['time'].'">'.$value['time'].'</option>';
                    }
                        $total_minutenew1 .= '</select></div>';

                        $total_next_minutenew= '<div class="col-xs-5"><select name="next_time" id="select_nextTime" class="form-control">';
                    foreach ($endTimeArray1 as $key => $value) {
                        $total_next_minutenew .= '<option value="'.$value['time'].'">'.$value['time'].'</option>';
                    }
                    $total_next_minutenew .='</select></div>';
                
                    if($total_minutenew1 == '')
                    {
                        $total_minutenew2 ='<div class="col-md-6">
                                        <div style="padding-left: 6.25rem!important;color:black!important;font-size:20px!important;">
                                            <label>Not Available.</label>
                                        </div>
                                    </div>';
                    }else{
                        $total_minutenew2 = $total_minutenew1;
                        $total_minutenew2.= '<div class="col-xs-1 text-center">To</div>';
                        $total_minutenew2.= $total_next_minutenew;
                    }
                }
                $data['total_minute'] = $total_minutenew2;
            }else{
                 $total_minute = '<div class="col-xs-5"><select name="time" id="select_startTime" class="form-control">';
             $total_next_minute = '<div class="col-xs-5"><select name="next_time" id="select_nextTime" class="form-control">';

                for ($i=$stime; $i < $etime; $i++)
                { 
                    if($i == $stime)
                    {
            
                        if(in_array($timein_est, $working_hrs_array) && !in_array($timein_est, $remove_time) )
                        {
                          
                            if(isset($request->starttime) && $request->starttime != ''){
                                if(date("h:i A",  strtotime($request->starttime)) === $timein_est){
                                      $selected = 'selected';
                                  }else{
                                     $selected = '';
                                  }
                            }else{
                                 $selected = '';
                            }

                            
                            $next30Minute = date('h:i A', strtotime($timein_est) + (30 * 60));

                            $startTimeArray[strtotime($timein_est)] = [
                                'time' => $timein_est,
                                 'selected' => $selected
                             ];

                             $endTimeArray[strtotime($next30Minute)] = [
                                 'time' => $next30Minute,
                                 'selected' => (isset($request->endtime) && $request->endtime !== '' && $request->endtime == $next30Minute) ? 'selected' : ''
                             ];
                        }
                    }
                        //echo $i;
                      //  echo "testing data";
                        $a = date("h:i A", strtotime('+'.$minute.' minutes', $i));
                        $timein_a =   $a;
                        $i = strtotime($a);
                       // print_r($timein_a);

                        if(isset($request->starttime) && $request->starttime != ''  )
                        {

                             if(date("h:i A",  strtotime($request->starttime)) === $timein_a){
                                          $selected = 'selected';
                                      }else{
                                         $selected = '';
                                      }
                        }else
                        {
                            $selected = '';
                        }

                        if($current_time != '' && strtotime($timein_a) <= strtotime($current_time))
                        {
                            continue;
                        }else if(in_array($timein_a, $remove_time))
                        {
                            continue;
                        }else if($etime == $i)
                        {
                            continue;
                        }else
                        {
                 
                            if(in_array($timein_a, $working_hrs_array))
                            {
                                $next30Minute = date('h:i A', strtotime($timein_a) + (30 * 60));
                                $startTimeArray[strtotime($timein_a)] = [
                                   'time' => $timein_a,
                                    'selected' => $selected
                                ];

                                $endTimeArray[strtotime($next30Minute)] = [
                                    'time' => $next30Minute,
                                    'selected' => (isset($request->endtime) && $request->endtime !== '' && $request->endtime == $next30Minute) ? 'selected' : ''
                                ];
                            }
                        }
                }

                ksort($startTimeArray);
                ksort($endTimeArray);

                foreach ($startTimeArray as $key => $value) {
                    $total_minute .= '<option value="'.$value['time'].'" '.$value['selected'].'>'.$value['time'].'</option>';
                }

                foreach ($endTimeArray as $key => $value) {
                    $total_next_minute .= '<option value="'.$value['time'].'" '.$value['selected'].'>'.$value['time'].'</option>';
                }

                if($total_minute == '')
                {
                    $total_minute ='<div class="col-md-6">
                                    <div style="padding-left: 6.25rem!important;color:black!important;font-size:20px!important;">
                                        <label>Not Available.</label>
                                    </div>
                                </div>';
                }else{
                    $total_minute .= '</select></div>';
                    $total_minute .= '<div class="col-xs-1 text-center">To</div>';
                    $total_minute .= $total_next_minute . '</select></div>';
                }

                $data['total_minute'] = $total_minute;

            }
            
           return response()->json($data);
            /* Main loop -- End */

        }else{
             $total_minute ='<div class="col-md-6">
                                <div style="padding-left: 6.25rem!important;color:black!important;font-size:20px!important;">
                              
                                    <label>Not Available.</label>
                                </div>
                            </div>';
            $data['total_minute'] = $total_minute;
             $data['schedule_st_or_not'] = "true";
            // echo json_encode($data);
             return response()->json($data);
        }      
    /* Find Employee Schedule -- END */
    }
     public function getbSubType(Request $request)
    {
        $id = $request->id;
        $data = DB::table('servicetypes')->where('servicetype', $id)->get();
        return response()->json($data);
    }

    public function getworktypeemp(Request $request){

        $work_type = $request->work_type;

        $work_type_emp =DB::table('employees')->select('id','fname','mname','lname')->whereRaw('FIND_IN_SET(?, work_responsibility)', [$work_type])->get();

        $list = '<option value="">Select</option>';

        foreach ($work_type_emp as $emp) {

            $list .='<option value="'.$emp->id.'">'.$emp->fname.' '.$emp->mname.' '.$emp->lname.'</option>';

        }

        $data=array('work_type_emp'=>$list);

        return response()->json($data);

    }

    public function getworktypebroker(Request $request){

        $work_type = $request->work_type;

        $work_type_emp =DB::table('employees')->select('id','fname','mname','lname')->whereRaw('FIND_IN_SET(?, work_responsibility)', [$work_type])->get();

        $list = '<option value="">Select</option>';

        foreach ($work_type_emp as $emp) {

            $list .='<option value="'.$emp->id.'">'.$emp->fname.' '.$emp->mname.' '.$emp->lname.'</option>';

        }

        $data=array('work_type_emp'=>$list);

        return response()->json($data);

    }

    public function getcSubTypebroker(Request $request)
    {
        $id = $request->id;
        $data = DB::table('servicetypes')->where('servicetype', $id)->get();
        return response()->json($data);
    }
      public function clientname12(Request $request)

        {   
        

          if(($request->id=='employee') or ($request->id=='user') or ($request->state=='employee'))

          {

            $data = Employee::select('firstName','id','middleName','lastName','type','employee_id','telephoneNo1')->get();

          }

          else

          {

           $commonregiser  = DB::table('customers')

           ->select(

            'customers.type as Type',

            'customers.id as cid',

            'customers.filename as entityid',

            'customers.fname as fname',

            'customers.mname as mname',

            'customers.lname as lname',

            'customers.company_name as cname',

            'customers.business_name',

            'customers.status')

           ->where('status','1')

           ->where('id', Auth::user()->id)->first();

           $data = array();

                $data[] = array(

                  'filename'=>$commonregiser->entityid,

                  'company_name'=>$commonregiser->fname . ' ' . $commonregiser->mname . ' ' . $commonregiser->lname,

                );
          
        }

        return response()->json($data);  

      }

      public function getcavailabletimebroker(Request $request)
      {
          
          $work_type= $request->work_type;
          $emp = $request->employee;       
          $date =  date('Y-m-d',strtotime($request->date));
  
          /* get total minte -- START */
          
          $get_minute =DB::table('appoinment_wotktype')->select('total_minute')->where('id',$work_type)->first();
  
          if(isset($get_minute->total_minute) && $get_minute->total_minute != '' && $get_minute->total_minute != null){
              $minute = $get_minute->total_minute;
          }else{
              $minute = '30';
          }
          /*  get total minte -- END */
  
          /*  Find Employee Schedule -- START */
              $get_emptype = employee_admin::where('id', $emp)->first();
             
              if(isset($get_emptype->types) && $get_emptype->types=='1')
              {
                  $columns = [
                      'mon' => ['mon', 'mon2', 'mon3', 'mon4', 'mon5', 'mon6', 'mon7'],
                      'tue' => ['tue', 'tue2', 'tue3', 'tue4', 'tue5', 'tue6', 'tue7'],
                      'wed' => ['wed', 'wed2', 'wed3', 'wed4', 'wed5', 'wed6', 'wed7'],
                      'thu' => ['thu', 'thu2', 'thu3', 'thu4', 'thu5', 'thu6', 'thu7'],
                      'fri' => ['fri', 'fri2', 'fri3', 'fri4', 'fri5', 'fri6', 'fri7'],
                      'sat' => ['sat', 'sat2', 'sat3', 'sat4', 'sat5', 'sat6', 'sat7'],
                      'sun' => ['sun', 'sun2', 'sun3', 'sun4', 'sun5', 'sun6', 'sun7']
                  ];
  
                  $day = strtolower(date('D', strtotime($request->date)));
                  
                  
  
                  if (array_key_exists($day, $columns)) {
                      $chosenColumns = $columns[$day];
                  } else {
                      // Handle case if the day doesn't exist in the columns array
                      $chosenColumns = [];
                  }
  
                  $get_emp = employee_admin::where('id', $emp)->where(function($query) use ($chosenColumns) {
                      foreach ($chosenColumns as $column) {
                          $query->orWhere($column, 1);
                      }
                  })->first();
      
              }else{
  
                  $selecteddate= strtotime($date);
                  $get_emp = DB::table('empschedules')->select('empschedules.*','schedule_emp_dates.*')
                              ->leftJoin('schedule_emp_dates', 'schedule_emp_dates.emp_sch_id', 'empschedules.id')
                              ->where('schedule_emp_dates.date_1',$selecteddate)
                              ->where('empschedules.emp_name','=',$emp)->first();
  
                  if(!(isset($get_emp) && $get_emp !='')){
                      $day = strtolower(date('l', strtotime($request->date)));
  
                      $get_emp = employee_admin::where('id', $emp)->where($day, 1)->first();
                  }
  
              }
              
  
          if(isset($get_emp) &&   $get_emp !=''){
  
  
               if(isset($get_emptype->types) && $get_emptype->types=='1')
              {
                  //Tue
                  if($day == "tue"){
                  if($get_emp->Tue=='1')
                  {
                      $startanyone=$get_emp->time_period_startm;
                      $endtimeanyone=$get_emp->time_period_endm;
  
                  }
                  elseif ($get_emp->Tue2=='1') {
                      $startanyone=$get_emp->time_period_startt;
                      $endtimeanyone=$get_emp->time_period_endt;
                  }
                  elseif ($get_emp->Tue3=='1') {
                      $startanyone=$get_emp->time_period_startw;
                      $endtimeanyone=$get_emp->time_period_endw;
                      
                  }
                  elseif ($get_emp->Tue4=='1') {
                      $startanyone=$get_emp->time_period_startth;
                      $endtimeanyone=$get_emp->time_period_endth;
                  }
                  elseif ($get_emp->Tue5=='1') {
                      $startanyone=$get_emp->time_period_startf;
                      $endtimeanyone=$get_emp->time_period_endf;
                      
                  }
                  elseif ($get_emp->Tue6=='1') {
                      $startanyone=$get_emp->time_period_starts;
                      $endtimeanyone=$get_emp->time_period_ends;
                      
                  }
                  elseif ($get_emp->Tue7=='1') {
                      $startanyone=$get_emp->time_period_startsu;
                      $endtimeanyone=$get_emp->time_period_endsu;
                      
                  }
                  }
  
                  //Mon
                  elseif($day == "mon"){
                  if($get_emp->Mon=='1')
                  {
                      $startanyone=$get_emp->time_period_startm;
                      $endtimeanyone=$get_emp->time_period_endm;
  
                  }
                  elseif ($get_emp->Mon2=='1') {
                      $startanyone=$get_emp->time_period_startt;
                      $endtimeanyone=$get_emp->time_period_endt;
                  }
                  elseif ($get_emp->Mon3=='1') {
                      $startanyone=$get_emp->time_period_startw;
                      $endtimeanyone=$get_emp->time_period_endw;
                      
                  }
                  elseif ($get_emp->Mon4=='1') {
                      $startanyone=$get_emp->time_period_startth;
                      $endtimeanyone=$get_emp->time_period_endth;
                  
                  }
                  elseif ($get_emp->Mon5=='1') {
                      $startanyone=$get_emp->time_period_startf;
                      $endtimeanyone=$get_emp->time_period_endf;
                      
                  }
                  elseif ($get_emp->Mon6=='1') {
                      $startanyone=$get_emp->time_period_starts;
                      $endtimeanyone=$get_emp->time_period_ends;
                      
                  }
                  elseif ($get_emp->Mon7=='1') {
                      $startanyone=$get_emp->time_period_startsu;
                      $endtimeanyone=$get_emp->time_period_endsu;
                      
                  }
                  }
  
                  //Wed
                  elseif($day == "wed"){
                  if($get_emp->Wed=='1')
                  {
                      $startanyone=$get_emp->time_period_startm;
                      $endtimeanyone=$get_emp->time_period_endm;
  
                  }
                  elseif ($get_emp->Wed2=='1') {
                      $startanyone=$get_emp->time_period_startt;
                      $endtimeanyone=$get_emp->time_period_endt;
                  }
                  elseif ($get_emp->Wed3=='1') {
                      $startanyone=$get_emp->time_period_startw;
                      $endtimeanyone=$get_emp->time_period_endw;
                      
                  }
                  elseif ($get_emp->Wed4=='1') {
                      $startanyone=$get_emp->time_period_startth;
                      $endtimeanyone=$get_emp->time_period_endth;
                      
                  }
                  elseif ($get_emp->Wed5=='1') {
                      $startanyone=$get_emp->time_period_startf;
                      $endtimeanyone=$get_emp->time_period_endf;
                      
                  }
                  elseif ($get_emp->Wed6=='1') {
                      $startanyone=$get_emp->time_period_starts;
                      $endtimeanyone=$get_emp->time_period_ends;
                      
                  }
                  elseif ($get_emp->Wed7=='1') {
                      $startanyone=$get_emp->time_period_startsu;
                      $endtimeanyone=$get_emp->time_period_endsu;
                      
                  }
                  }
  
                  //Thu
                  elseif($day == "thu"){
                  if($get_emp->Thu=='1')
                  {
                      $startanyone=$get_emp->time_period_startm;
                      $endtimeanyone=$get_emp->time_period_endm;
  
                  }
                  elseif ($get_emp->Thu2=='1') {
                      $startanyone=$get_emp->time_period_startt;
                      $endtimeanyone=$get_emp->time_period_endt;
                  }
                  elseif ($get_emp->Thu3=='1') {
                      $startanyone=$get_emp->time_period_startw;
                      $endtimeanyone=$get_emp->time_period_endw;
                      
                  }
                  elseif ($get_emp->Thu4=='1') {
                      $startanyone=$get_emp->time_period_startth;
                      $endtimeanyone=$get_emp->time_period_endth;
                      
                  }
                  elseif ($get_emp->Thu5=='1') {
                      $startanyone=$get_emp->time_period_startf;
                      $endtimeanyone=$get_emp->time_period_endf;
                      
                  }
                  elseif ($get_emp->Thu6=='1') {
                      $startanyone=$get_emp->time_period_starts;
                      $endtimeanyone=$get_emp->time_period_ends;
                      
                  }
                  elseif ($get_emp->Thu7=='1') {
                      $startanyone=$get_emp->time_period_startsu;
                      $endtimeanyone=$get_emp->time_period_endsu;
                      
                  }
                  }
  
  
                  //Fri
                  elseif($day == "fri"){
                  if($get_emp->Fri=='1')
                  {
                      $startanyone=$get_emp->time_period_startm;
                      $endtimeanyone=$get_emp->time_period_endm;
  
                  }
                  elseif ($get_emp->Fri2=='1') {
                      $startanyone=$get_emp->time_period_startt;
                      $endtimeanyone=$get_emp->time_period_endt;
                  }
                  elseif ($get_emp->Fri3=='1') {
                      $startanyone=$get_emp->time_period_startw;
                      $endtimeanyone=$get_emp->time_period_endw;
                      
                  }
                  elseif ($get_emp->Fri4=='1') {
                      $startanyone=$get_emp->time_period_startth;
                      $endtimeanyone=$get_emp->time_period_endth;
                      
                  }
                  elseif ($get_emp->Fri5=='1') {
                      $startanyone=$get_emp->time_period_startf;
                      $endtimeanyone=$get_emp->time_period_endf;
                      
                  }
                  elseif ($get_emp->Fri6=='1') {
                      $startanyone=$get_emp->time_period_starts;
                      $endtimeanyone=$get_emp->time_period_ends;
                      
                  }
                  elseif ($get_emp->Fri7=='1') {
                      $startanyone=$get_emp->time_period_startsu;
                      $endtimeanyone=$get_emp->time_period_endsu;
                      
                  }
                  }
                  //Sat
                  elseif($day == "sat"){
                  if($get_emp->Sat=='1')
                  {
                      $startanyone=$get_emp->time_period_startm;
                      $endtimeanyone=$get_emp->time_period_endm;
  
                  }
                  elseif ($get_emp->Sat2=='1') {
                      $startanyone=$get_emp->time_period_startt;
                      $endtimeanyone=$get_emp->time_period_endt;
                  }
                  elseif ($get_emp->Sat3=='1') {
                      $startanyone=$get_emp->time_period_startw;
                      $endtimeanyone=$get_emp->time_period_endw;
                      
                  }
                  elseif ($get_emp->Sat4=='1') {
                      $startanyone=$get_emp->time_period_startth;
                      $endtimeanyone=$get_emp->time_period_endth;
                      
                  }
                  elseif ($get_emp->Sat5=='1') {
                      $startanyone=$get_emp->time_period_startf;
                      $endtimeanyone=$get_emp->time_period_endf;
                      
                  }
                  elseif ($get_emp->Sat6=='1') {
                      $startanyone=$get_emp->time_period_starts;
                      $endtimeanyone=$get_emp->time_period_ends;
                      
                  }
                  elseif ($get_emp->Sat7=='1') {
                      $startanyone=$get_emp->time_period_startsu;
                      $endtimeanyone=$get_emp->time_period_endsu;
                      
                  }
                  }
                  //Sun
                  else{
                  if($get_emp->Sun=='1')
                  {
                      $startanyone=$get_emp->time_period_startm;
                      $endtimeanyone=$get_emp->time_period_endm;
  
                  }
                  elseif ($get_emp->Sun2=='1') {
                      $startanyone=$get_emp->time_period_startt;
                      $endtimeanyone=$get_emp->time_period_endt;
                  }
                  elseif ($get_emp->Sun3=='1') {
                      $startanyone=$get_emp->time_period_startw;
                      $endtimeanyone=$get_emp->time_period_endw;
                      
                  }
                  elseif ($get_emp->Sun4=='1') {
                      $startanyone=$get_emp->time_period_startth;
                      $endtimeanyone=$get_emp->time_period_endth;
                      
                  }
                  elseif ($get_emp->Sun5=='1') {
                      $startanyone=$get_emp->time_period_startf;
                      $endtimeanyone=$get_emp->time_period_endf;
                      
                  }
                  elseif ($get_emp->Sun6=='1') {
                      $startanyone=$get_emp->time_period_starts;
                      $endtimeanyone=$get_emp->time_period_ends;
                      
                  }
                  elseif ($get_emp->Sun7=='1') {
                      $startanyone=$get_emp->time_period_startsu;
                      $endtimeanyone=$get_emp->time_period_endsu;
                      
                  }
                  }
                  
                  $emp_shcedule = $get_emp->schedule_in_time.' - '.$get_emp->schedule_out_time;
                  $stime =  strtotime($startanyone); 
                  $etime =  strtotime($endtimeanyone);
                  $timein_est = $get_emp->schedule_in_time ?? date("h:i A", strtotime($get_emp->real_work_time));
              }else{
         
                  $emp_shcedule = $get_emp->schedule_in_time.' - '.$get_emp->schedule_out_time;
                   $stime =  strtotime($get_emp->schedule_in_time); 
                   $etime =  strtotime($get_emp->schedule_out_time);
                  $timein_est = $get_emp->schedule_in_time ?? date("h:i A", strtotime($get_emp->real_work_time));
              }
  
  
  
              /* Working Hours start*/
              $working_hrs_array = array(
              '09:00 AM','09:30 AM','10:00 AM','10:30 AM','11:00 AM','11:30 AM','12:00 PM','12:30 PM','01:00 PM','01:30 PM','02:00 PM','02:30 PM','03:00 PM','03:30 PM','04:00 PM','04:30 PM','05:00 PM','05:30 PM','06:00 PM','06:30 PM','07:00 PM','07:30 PM','08:00 PM','08:30 PM','09:00 PM','09:30 PM','10:00 PM','10:30 PM','11:00 PM','11:30 PM','12:00 AM','01:00 AM','01:30 AM','02:00 AM','02:30 AM','03:00 AM','03:30 AM','04:00 AM','04:30 AM','05:00 AM','05:30 AM','06:00 AM','06:30 AM','07:00 AM','07:30 AM','08:00 AM','08:30 AM'
              );
              /* Working Hours End*/
  
              /* Break In Break Out Time start*/
              $breakin_est ='01:00 PM';
              $breakout_est = '02:00 PM';
              $breaktime = array();
  
              for ($j=strtotime($breakin_est); $j < strtotime($breakout_est); $j++) { 
              if($j == strtotime($breakin_est)){
                  $aj = date("h:i A", strtotime('+0 minutes', $j));
              }else{
                  $aj = date("h:i A", strtotime('+'.$minute.' minutes', $j));
              }
              $j = strtotime($aj);
              $breaktime[] = $aj;
          }
  
          array_pop($breaktime);
  
          /* Break In Break Out Time End */
  
          /* Find another meeting -- START */

              $another_meeting = array();
              $adate = date('M-d-Y',strtotime($date));
              $ddate = date('Y-m-d',strtotime($date));
              $q3  = DB::table('appointment')->select('appointment.*')->leftJoin('employees', 'appointment.appo_with', 'employees.employee_id')->where('appointment.startdate','=',$ddate)->get();
  
              if(count($q3) > 0){
                  foreach ($q3 as $value) {
                      if(isset($request->appo_id)  && $request->appo_id == $value->id){
  
                      }else{
                          $ams_est = $value->starttime;
                          $ame_est = $value->endtime;
                          $another_meeting[] = date("h:i A", strtotime('+0 minutes', strtotime($ams_est)));
                      }
                  }
              }
  
              $remove_time = array_merge($breaktime,$another_meeting);
              $remove_time = array_unique($remove_time);
  
  
                  /* Find another meeting -- END */
                  $current_date = date('M-d-Y');
              if(strtotime($date) == strtotime($current_date)){
                  $current_time = date('h:i A');
              }
              $current_time = '';
              /* Main loop -- START */
              
              $startTimeArray = [];
              $endTimeArray = [];
              $startTimeArray1 = [];
              $endTimeArray1 = [];
              
  
              if(isset($get_emptype->types) && $get_emptype->types=='1')
              {
              
  

                      $minute12 = 30;
                      for ($ie = $stime; $ie < $etime; $ie = strtotime("+{$minute12} minutes", $ie)) {
                      $timein_a = date("h:i A", $ie);
  
                      // Calculate next 30 minutes time
                      $next30Minute = date('h:i A', $ie + (30 * 60));
  
                      // Store start and end times in arrays
                      $startTimeArray1[$ie] = ['time' => $timein_a];
                      $endTimeArray1[$ie + (30 * 60)] = ['time' => $next30Minute];
  
                      // Sort arrays by key
                      ksort($startTimeArray1);
                      ksort($endTimeArray1);
  
                        
                          $total_minutenew1 = '<div class="col-xs-5 p-0"><select name="time" id="select_startTime" class="form-control" style="">';
                      foreach ($startTimeArray1 as $key => $value) {
                          $total_minutenew1 .= '<option value="'.$value['time'].'">'.$value['time'].'</option>';
                      }
                          $total_minutenew1 .= '</select></div>';
  
                          $total_next_minutenew= '<div class="col-xs-5 p-0"><select name="next_time" id="select_nextTime" class="form-control">';
                      foreach ($endTimeArray1 as $key => $value) {
                          $total_next_minutenew .= '<option value="'.$value['time'].'">'.$value['time'].'</option>';
                      }
                      $total_next_minutenew .='</select></div>';
                  
                      if($total_minutenew1 == '')
                      {
                          $total_minutenew2 ='<div class="col-md-6">
                                          <div style="padding-left: 6.25rem!important;color:black!important;font-size:20px!important;">
                                              <label>Not Available.</label>
                                          </div>
                                      </div>';
                      }else{
                          $total_minutenew2 = $total_minutenew1;
                          $total_minutenew2.= '<div class="col-xs-2 text-center">To</div>';
                          $total_minutenew2.= $total_next_minutenew;
                      }
                  }
                  $data['total_minute'] = $total_minutenew2;
              }else{
                   $total_minute = '<div class="col-xs-5"><select name="time" id="select_startTime" class="form-control">';
               $total_next_minute = '<div class="col-xs-5"><select name="next_time" id="select_nextTime" class="form-control">';
  
                  for ($i=$stime; $i < $etime; $i++)
                  { 
                      if($i == $stime)
                      {
              
                          if(in_array($timein_est, $working_hrs_array) && !in_array($timein_est, $remove_time) )
                          {
                            
                              if(isset($request->starttime) && $request->starttime != ''){
                                  if(date("h:i A",  strtotime($request->starttime)) === $timein_est){
                                        $selected = 'selected';
                                    }else{
                                       $selected = '';
                                    }
                              }else{
                                   $selected = '';
                              }
  
                              
                              $next30Minute = date('h:i A', strtotime($timein_est) + (30 * 60));
  
                              $startTimeArray[strtotime($timein_est)] = [
                                  'time' => $timein_est,
                                   'selected' => $selected
                               ];
  
                               $endTimeArray[strtotime($next30Minute)] = [
                                   'time' => $next30Minute,
                                   'selected' => (isset($request->endtime) && $request->endtime !== '' && $request->endtime == $next30Minute) ? 'selected' : ''
                               ];
                          }
                      }
                          //echo $i;
                        //  echo "testing data";
                          $a = date("h:i A", strtotime('+'.$minute.' minutes', $i));
                          $timein_a =   $a;
                          $i = strtotime($a);
                         // print_r($timein_a);
  
                          if(isset($request->starttime) && $request->starttime != ''  )
                          {
                          
                               if(date("h:i A",  strtotime($request->starttime)) === $timein_a){
                                            $selected = 'selected';
                                        }else{
                                           $selected = '';
                                        }
                          }else
                          {
                              $selected = '';
                          }
  
                          if($current_time != '' && strtotime($timein_a) <= strtotime($current_time))
                          {
                              continue;
                          }else if(in_array($timein_a, $remove_time))
                          {
                              continue;
                          }else if($etime == $i)
                          {
                              continue;
                          }else
                          {
                   
                              if(in_array($timein_a, $working_hrs_array))
                              {
                                  $next30Minute = date('h:i A', strtotime($timein_a) + (30 * 60));
                                  $startTimeArray[strtotime($timein_a)] = [
                                     'time' => $timein_a,
                                      'selected' => $selected
                                  ];
  
                                  $endTimeArray[strtotime($next30Minute)] = [
                                      'time' => $next30Minute,
                                      'selected' => (isset($request->endtime) && $request->endtime !== '' && $request->endtime == $next30Minute) ? 'selected' : ''
                                  ];
                              }
                          }
                  }
  
                  ksort($startTimeArray);
                  ksort($endTimeArray);
  
                  foreach ($startTimeArray as $key => $value) {
                      $total_minute .= '<option value="'.$value['time'].'" '.$value['selected'].'>'.$value['time'].'</option>';
                  }
  
                  foreach ($endTimeArray as $key => $value) {
                      $total_next_minute .= '<option value="'.$value['time'].'" '.$value['selected'].'>'.$value['time'].'</option>';
                  }
  
                  if($total_minute == '')
                  {
                      $total_minute ='<div class="col-md-6">
                                      <div style="padding-left: 6.25rem!important;color:black!important;font-size:20px!important;">
                                          <label>Not Available.</label>
                                      </div>
                                  </div>';
                  }else{
                      $total_minute .= '</select></div>';
                      $total_minute .= '<div class="col-xs-2 text-center">To</div>';
                      $total_minute .= $total_next_minute . '</select></div>';
                  }
  
                  $data['total_minute'] = $total_minute;
  
              }
              
             return response()->json($data);
              /* Main loop -- End */
  
          }else{
               $total_minute ='<div class="col-md-6">
                                  <div style="padding-left: 6.25rem!important;color:black!important;font-size:20px!important;">
                                
                                      <label>Not Available.</label>
                                  </div>
                              </div>';
              $data['total_minute'] = $total_minute;
               $data['schedule_st_or_not'] = "true";
              // echo json_encode($data);
               return response()->json($data);
          }     
        }
        public function getAppointmentbroker()
        {
            $appoinment = Appointment::all();
            $data = array();
        
            foreach ($appoinment as $appo) {
                // Fetch employee details
                $employees = DB::table('employees')->select('id', 'fname', 'mname', 'lname')->where('id', '=', $appo->appo_with)->first();
        
                $emp_full_name = $employees ? 
                    trim("{$employees->fname} {$employees->mname} {$employees->lname}") : '';
        
                // Fetch client details based on client_type
                if ($appo->client_type == "insurance_company") {
                    $insurancecompany = DB::table('insurancecompany')
                        ->select('company_name')
                        ->where('insuranceid', '=', $appo->client_id)
                        ->first();
        
                    $client_name = $insurancecompany ? 
                        "{$insurancecompany->company_name} ({$appo->client_id})" : '';
                } elseif ($appo->client_type == "agent_broker") {
                    $agent = DB::table('agents')
                        ->select('fname', 'lname')
                        ->where('agent_id', '=', $appo->client_id)
                        ->first();
        
                    $client_name = $agent ? 
                        "{$agent->fname} {$agent->lname} ({$appo->client_id})" : '';
                } else {
                    $member = DB::table('customers')
                        ->select('company_name')
                        ->where('filename', '=', $appo->client_id)
                        ->first();
        
                    $client_name = $member ? 
                        "{$member->company_name} ({$appo->client_id})" : '';
                }
                    $subtype=db::table('servicetypes')->where('id',$appo->sub_type)->first();
                    if(!empty($subtype->servicename))
                    {
                        $sub=$subtype->servicename;
                    }else{
                        $sub='';
                    }
    
                // Set end date
                $enddates = $appo->enddate ?? $appo->startdate;
        
                // Get color
                $color_id = DB::table('appoinment_wotktype')
                    ->where('short_name', $appo->work_type_id)
                    ->first();
        
                $color = $color_id ? $color_id->color : '#000000'; // Default color
    
                $data[] = array(
                    'id' => $appo->id,
                    'title' => $appo->starttime . '  ' . $appo->endtime . '  |  ' . $appo->work_type_id . ' | ' . $appo->regard_short . '  ' . $appo->client_id,
                    'start' => $appo->startdate . ' ' . $appo->starttime,
                   'description' => '<b><span style="color:#a8650b;">Appointment with whom :</span> <span style="color:green;">' . $client_name . '</span></b>
                   <b><span style="color:#a8650b;">Appointment with :</span><span style="color:green;">' . $emp_full_name .'</span><br>
                   <b>Appointment Time (EST) : </b>' . $appo->starttime . ' - ' . $appo->endtime . '<br><b>Appointment Type : </b>' . $appo->work_type_id .  ' </b>
                   <br><b>Type of service : </b>' . $appo->regard_short.'</br><b>Sub : </b>'.$sub.'</br>',
    
                    'details' => $appo->details,
                    'end' => $enddates . ' ' . $appo->endtime,
                    'color' => $color,
                    'url' => route('adminappointment.edit', $appo->id)
                );
            }
        
            echo json_encode($data);
        }
        public function brokergetAppointment()
    {
       
        $appoinment = Appointment::where('appointment_by','Agent')->get();
        $data = array();
   
        foreach ($appoinment as $appo) {
            // Fetch employee details
            $employees = DB::table('employees')->select('id', 'fname', 'mname', 'lname')->where('id', '=', $appo->appo_with)->first();
   
            $emp_full_name = $employees ?
                trim("{$employees->fname} {$employees->mname} {$employees->lname}") : '';
   
            // Fetch client details based on client_type
            if ($appo->client_type == "insurance_company") {
                $insurancecompany = DB::table('insurancecompany')
                    ->select('company_name')
                    ->where('insuranceid', '=', $appo->client_id)
                    ->first();
   
                $client_name = $insurancecompany ?
                    "{$insurancecompany->company_name} ({$appo->client_id})" : '';
            } elseif ($appo->client_type == "agent_broker") {
                $agent = DB::table('agents')
                    ->select('company_name')
                    ->where('agent_id', '=', $appo->client_id)
                    ->first();
   
                $client_name = $agent ?
                    "{$agent->company_name} ({$appo->client_id})" : '';
            } else {
                $member = DB::table('customers')
                    ->select('company_name')
                    ->where('filename', '=', $appo->client_id)
                    ->first();
   
                $client_name = $member ?
                    "{$member->company_name} ({$appo->client_id})" : '';
            }
                $subtype=db::table('servicetypes')->where('id',$appo->sub_type)->first();
                if(!empty($subtype->servicename))
                {
                    $sub=$subtype->servicename;
                }else{
                    $sub='';
                }
 
            // Set end date
            $enddates = $appo->enddate ?? $appo->startdate;
            if (!empty($appo->participant)) {
                $parti = $this->getTeamName($appo->participant);
            } else {
                $parti = '';
            }  
 
              $participantIds = explode(',', $appo->participant);
 
                    // Initialize an empty array to store concatenated employee details
                    $employees = [];
 
                    // Loop through each participant ID
                    foreach ($participantIds as $participantId) {
                        // Query employee details for each participant ID
                        $employee = DB::table('employees')
                                    ->select('employees.*', 'teams.team as team')
                                    ->leftJoin('teams', 'teams.id', '=', 'employees.team')
                                    ->where('employees.employee_id', '=', $participantId)
                                    ->first();
                         
                    if ($employee) {
                        // Concatenate employee details into a formatted string
                        $employeeDetails = $employee->fname . ' ' .
                                        ($employee->mname ? $employee->mname . ' ' : '') .
                                        $employee->lname . ' / ' .
                                        $employee->team;
 
                        // Add concatenated details to the array
                        $employees[] = $employeeDetails;
                    }
                }
                   $employeesString = implode(' ,', ($employees));
   
            // Get color
            $color_id = DB::table('appoinment_wotktype')
                ->where('short_name', $appo->work_type_id)
                ->first();
   
            $color = $color_id ? $color_id->color : '#000000'; // Default color
 
            $data[] = array(
                'id' => $appo->id,
                'title' => $appo->starttime . '  ' . $appo->endtime . '  |  ' . $appo->work_type_id . ' | ' . $appo->regard_short . '  ' . $appo->client_id,
                'start' => $appo->startdate . ' ' . $appo->starttime,
               'description' => '<b><span style="color:#a8650b;">Appointment with whom :</span> <span style="color:green;">' . $client_name . '</span></b>
               <b><span style="color:#a8650b;">Appointment with :</span><span style="color:green;">' . $emp_full_name .'</span><br>
               <b>Appointment Time (EST) : </b>' . $appo->starttime . ' - ' . $appo->endtime . '<br><b>Appointment Type : </b>' . $appo->work_type_id .  ' </b>
               <br><b>Type of service : </b>' . $appo->regard_short.'</br><b>Sub : </b>'.$sub.'</br><b>Participant : </b>' . $employeesString .  ' </b></br>',
 
                'details' => $appo->details,
                'end' => $enddates . ' ' . $appo->endtime,
                'color' => $color,
                'url' => route('appointmentss.edit', $appo->id)
            );
        }
     return response()->json($data);
       
    }
}

