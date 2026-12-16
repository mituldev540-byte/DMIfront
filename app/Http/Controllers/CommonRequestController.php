<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\employee_admin;
use App\Models\Customer;
use App\Models\agent_admin;
use Illuminate\Support\Facades\DB;
 
use Illuminate\Support\Facades\Auth;
class CommonRequestController extends Controller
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
        //echo "<pre>";
        //print_r($request->all());
        //exit();
      
        if (Auth::guard('web')->check()) {
            $requestsin = DB::table('tbl_requests')->select('*')->where('request_from','!=','Admin')->get();
            $requestsout = DB::table('tbl_requests')->select('*')->where('request_from','Admin')->get();
            $panel_folder = 'Mohan-BA-Admin';
        }
        if (Auth::guard('employee')->check()) {
            $requestsin = DB::table('tbl_requests')->select('*')->where('request_to','Employee')->where('request_to_id',Auth::user()->id)->get();
            $requestsout = DB::table('tbl_requests')->select('*')->where('request_from','Employee')->where('request_from_id',Auth::user()->id)->get();
            $panel_folder = 'employee';
        }
        if (Auth::guard('agent')->check()) {
            $requestsin = DB::table('tbl_requests')->select('*')->where('request_to','Agent')->where('request_to_id',Auth::user()->id)->get();
            $requestsout = DB::table('tbl_requests')->select('*')->where('request_from','Agent')->where('request_from_id',Auth::user()->id)->get();
            $panel_folder = 'broker-agent';
         

        }
        if (Auth::guard('customer')->check()) {
            $requestsin = DB::table('tbl_requests')->select('*')->where('request_to','Member')->where('request_to_id',Auth::user()->id)->get();
            $requestsout = DB::table('tbl_requests')->select('*')->where('request_from','Member')->where('request_from_id',Auth::user()->id)->get();
            $panel_folder = 'customers';
        }
        
        $employees = employee_admin::get();
        $agents = agent_admin::get();
        $members = Customer::get();
       
        return view($panel_folder.'/request/request', compact(['requestsin','requestsout','employees','agents','members']));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Model\State  $state
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$id)
    {
        DB::table('tbl_requests')->where('id',$id)->delete();
        if (Auth::guard('web')->check()) {
            $panel = 'Ganesh-Admin/adminrequest';
        }
        if (Auth::guard('employee')->check()) {
            $panel = 'employee/employeerequest';
        }
        if (Auth::guard('agent')->check()) {
            $panel = 'broker-agent/agentrequest';
        }
        if (Auth::guard('customer')->check()) {
            $panel = 'customers/customersrequest';
        }
        return redirect($panel.'?tab=out')->with('error','Success fully Deleted Request.');
    }

    public function addRequest(Request $request) {
        
        $date = $request->date;
        $day = $request->day;
        $time = $request->time;
        $type_user = $request->type_user_add;

        if ($request->employeeuserid != '') {
            $request_to = "Employee";
            $request_to_id = $request->employeeuserid;
            $employeeuserid = $request->employeeuserid;
        } else {
            $employeeuserid = null;
        }


        if ($request->customerid != '') {
            $request_to = "Member";
            $request_to_id = $request->customerid;
            $customerid = $request->customerid;
        } else {
            $customerid = null;
        }

        if ($request->agentbrokerid != '') {
            $request_to = "Agent";
            $request_to_id = $request->agentbrokerid;
            $agentbrokerid = $request->agentbrokerid;
        } else {
            $agentbrokerid = null;
        }

        $subject = $request->subject;
        $details = $request->details;
        $instructions = $request->instructions;
        if(isset($request->attachment) && $request->attachment!=''){
            $attachment = time().'.'.$request->attachment->extension();  
            $request->attachment->move('attachment', $attachment);
        }
        else
        {
            $attachment='';
        }
        if (Auth::guard('web')->check()) {
            $request_from = 'Admin';
            $panel = 'Ganesh-Admin/adminrequest';
        }
        if (Auth::guard('employee')->check()) {
            $request_from = 'Employee';
            $panel = 'employee/employeerequest';
        }
        if (Auth::guard('agent')->check()) {
            $request_from = 'Agent';
            $panel = 'broker-agent/agentrequest';
        }
        if (Auth::guard('customer')->check()) {
            $request_from = 'Member';
            $panel = 'customers/customersrequest';
        }

        $request_from_id = Auth::user()->id;


        $returnValue = DB::table('tbl_requests')
                ->insert([
            'creattiondate' => date('Y-m-d',strtotime($date)),
            'day' => $day,
            'time' => $time,
            'type_user' => $type_user,
            'employeeuserid' => $employeeuserid,
            'customerid' => $customerid,
            'agentbrokerid' => $agentbrokerid,
            'subject' => $subject,
            'details' => $details,
            'instructions' => $instructions,
            'attachment' => $attachment,
            'request_from' => $request_from,
            'request_from_id' => $request_from_id,
            'request_to' => $request_to,
            'request_to_id' => $request_to_id,
        ]);
        
        return redirect($panel.'?tab=out')->with('success', 'Request Added Successfully');
    }

    public function updateRequest(Request $request)
    {
        $requestData = $request->all();
        $editData = [];
        $editData['id'] = $requestData['cs_id'];
        $editData['creattiondate'] = date('Y-m-d',strtotime($requestData['date']));
        $editData['day'] = $requestData['day'];
        $editData['time'] = $requestData['time'];
        $editData['subject'] = $requestData['subject'];
        $editData['details'] = $requestData['details'];
        $editData['instructions'] = $requestData['instructions'];
        if(isset($request->attachment_edit) && $request->attachment_edit!=''){
            $attachment = time().'.'.$request->attachment_edit->extension();  
            $request->attachment_edit->move('attachment', $attachment);
            if($request->old_attachment)
            {
                $filepath = 'attachment/'.$request->old_attachment;
                unlink($filepath);
            }
            $editData['attachment'] = $attachment;
        }
        
        
        DB::table('tbl_requests')->where('id', $editData['id'])->update($editData);
        $request = DB::table('tbl_requests')->where('id', $editData['id'])->first();
        if (Auth::guard('web')->check()) {
            $request_from = 'Admin';
            $panel = 'Ganesh-Admin/adminrequest';
        }
        if (Auth::guard('employee')->check()) {
            $request_from = 'Employee';
            $panel = 'employee/employeerequest';
        }
        if (Auth::guard('agent')->check()) {
            $request_from = 'Agent';
            $panel = 'broker-agent/agentrequest';
        }
        if (Auth::guard('customer')->check()) {
            $request_from = 'Member';
            $panel = 'customers/customersrequest';
        }
        if($request->request_from_id == Auth::user()->id)
        {
            return redirect($panel.'?tab=out')->with('success', 'Request Updated Successfully');
        }
        else
        {
            return redirect($panel.'?tab=in')->with('success', 'Request Updated Successfully');
        }
    }

    public function editRequest(Request $request)
    {
        $returnValue = DB::table('tbl_requests')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }
}
