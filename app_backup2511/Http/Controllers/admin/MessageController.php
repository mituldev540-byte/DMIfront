<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\Msg;

use App\Models\Message;

use App\Models\employee_admin;

use Illuminate\Support\Facades\DB;
 
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller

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

       $messages = DB::table('messages')->join('employees','employees.id','=','messages.employee_id','left')->select('messages.*','employees.fname','employees.lname')->orderby('messages.priority','asc')->where('messages.message_from','!=','Admin')->get();

    //    print_r($messages);exit;

      $employees = employee_admin::where('type','=','Employee')->get();

       return view('Mohan-BA-Admin/message/message', compact(['messages','employees']));

    }



    public function getmessageout()

    {

       $messages = DB::table('messages')->join('employees','employees.id','=','messages.employee_id','left')->select('messages.*','employees.fname','employees.lname')->orderby('messages.priority','desc')->orderby('messages.date','desc')
       ->orderby('messages.time','desc')->where('messages.message_from','Admin')->where('messages.in_out','2')->get();

    //    print_r($messages);exit;

      $employees = employee_admin::where('type','=','Employee')->get();

       return view('Mohan-BA-Admin/message/messageout', compact(['messages','employees']));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        $employees = employee_admin::where('type','=','Employee')->get();

       return view('Mohan-BA-Admin/message/create',compact(['employees']));

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)

    {
        $request->validate([
        'message' => 'nullable|string|max:1000', 
    ]);

        $employees = $request->employee;

        foreach($employees as $emp)

        {

            $message = new Message;

            $message->admin_id= Auth::user()->id;

            $message->message_from= 'Admin';

            $message->sender_id= Auth::user()->id;

            $message->message_to= $request->type;

            $message->employee_id= $emp;

            $message->subject= $request->subject;

            $message->message= $request->message;

            $message->priority= $request->priority;

            $message->status= 'New';

            $message->in_out= '2';

            $message->created_at= date('Y-m-d H:i:s');

            $message->date= date('Y-m-d',strtotime($request->date));

            $message->day= $request->day;

            $message->time= $request->time;

            $message->save();

        }

        return redirect('Ganesh-Admin/messageout')->with('success','Success fully Sent Message');

    }



    /**

     * Display the specified resource.

     *

     * @param  \App\Model\State  $state

     * @return \Illuminate\Http\Response

     */

    public function show(State $state)

    {

        //

    }



    /**

     * Show the form for editing the specified resource.

     *

     * @param  \App\Model\State  $state

     * @return \Illuminate\Http\Response

     */

    public function edit($id)

    {  

        $update_read_notification = DB::table('notification')->where('table_name','message')->where('ids',$id)->update(['read_status' => 1]);

        $message = Message::where('id',$id)->first(); 

        $employees = employee_admin::where('type','=','Employee')->get();

        return View('Mohan-BA-Admin.message.edit',compact(['message','employees']));

    }



    /**

     * Update the specified resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @param  \App\Model\State  $state

     * @return \Illuminate\Http\Response

     */

    public function update(Request $request, $id)

    {

        $message =Message::find($id);

        $message->subject= $request->subject;

        $message->message= $request->message;

        $message->priority= $request->priority;

        $message->updated_at = date('Y-m-d H:i:s');

        $message->update();

        if($message->message_from == 'Admin')

        {

            return redirect('Ganesh-Admin/messageout')->with('success','Success fully Updated Message');

        }

        else

        {

            return redirect('Ganesh-Admin/message')->with('success','Success fully Updated Message');

        }

    }

    

    public function clientname(Request $request)

    {   

        if(($request->id=='employee') or ($request->state=='employee'))

        {

        $data = Employee::select('firstName','id','middleName','lastName','type','employee_id','telephoneNo1')->where('type',$request->id)->orWhere('id', $request->id)->take(1000)->get();

        }

        

        else

        {

           $data = Commonregister::select('first_name','id','middle_name','last_name','business_no','status','filename','business_name')->where('status',$request->id)->orWhere('id', $request->id)->take(1000)->get(); 

        }

        return response()->json($data);  

    }

    /**

     * Remove the specified resource from storage.

     *

     * @param  \App\Model\State  $state

     * @return \Illuminate\Http\Response

     */

    public function destroy(Request $request,$id)

    {

        Message::where('id',$id)->delete();

        return redirect('Ganesh-Admin/messageout')->with('success','Success fully Deleted Message.');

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

           ->where('status','Active')

           ->orWhere('id', $request->id)->get();

           $data = array();

           foreach ($commonregiser as $row) {

            if ($row->status == '1'  || $row->status == 'Active') {


                $data[] = array(

                  'filename'=>$row->entityid,

                  'company_name'=>$row->fname . ' ' . $row->mname . ' ' . $row->lname,

                );

              } else {

                $data[] = array(

                  'filename'=>$row->entityid,

                  'company_name'=>$row->cname,

                  'business_name'=>$row->business_name

                );

              

            }

          }

        }

        return response()->json($data);  

      }

}

