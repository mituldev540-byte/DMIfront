<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use App\Models\customer;

class EmployeeComplaintController extends Controller

{

     public function __construct()

    {

      $this->middleware('auth:employee');

    }  

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index()

    {   

        $getcomplaint=DB::table('complaint')->get();

        return view('employee/complaint/complaint', compact('getcomplaint'));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    { 

       return view('employee/complaint/create');

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)

    {

        

    }



    /**

     * Display the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function show($id)

    {

        //

    }



    /**

     * Show the form for editing the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function edit($id)

    {
        $Referances = DB::table('complaint')->where('id', $id)->first();
        return view('employee.complaint.edit',compact(['Referances']));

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

        $complain_from= $request->complain_from;
        $subject= $request->subject;
        $status= $request->status;
         $returnValue = DB::table('complaint')->where('id', '=', $id)
         ->update([ 
               'complain_from' =>$complain_from,
               'subject' =>$subject,
               'status' =>$status,
         ]);

        return redirect()->route('empcomplaint.index')->with('success','Successfully update Complaint');

    }





    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        DB::table('complaint')->where('id', '=',$id)->delete();
        return redirect()->back()->with('success','Successfully Deleted Complaint'); 

    }

    public function tempcomplaint(Request $request)
    {
        $tempcomplaint = DB::table('tbl_tempdatacomplaint')->get();
        return view('employee/tempcomplaint/complaint', compact('tempcomplaint'));
    }
    
    public function tempcontact (Request $request){

    $tempcontact = DB::table('tbl_tempdatacontact')->get();

    return view('employee/tempcontact/contact', compact('tempcontact'));
}

    public function movedatacontact(Request $request)
    {   
        $contactId = $request->input('contact_id');

        // Retrieve contact data
        $contact = DB::table('tbl_tempdatacontact')->where('id', $contactId)->first();


        // Move data to contact_inquiry
        DB::table('contact_inquiry')->insert([
            'fullname' => $contact->fullname,
            'email' => $contact->email,
            'subject' => $contact->subject,
            'address' => $contact->address,
            'phone_no' => $contact->phone_no,
            'status' => $contact->status,
            'verify' => $contact->verify,
            'verifycheck' => 1,
            'created_at' => $contact->created_at
        ]);

        // Delete the record from tbl_tempdatacontact
        DB::table('tbl_tempdatacontact')->where('id', $contactId)->delete();

        return response()->json(['message' => 'Data moved successfully']);
    }
    
    public function movedatacomplaint(Request $request)
    {   
        $complaintId = $request->input('complaint_id');

        // Retrieve contact data
        $complaint = DB::table('tbl_tempdatacomplaint')->where('id', $complaintId)->first();

        // Move data to contact_inquiry
        DB::table('complaint')->insert([
            'complain_from' => $complaint->fullname,
            'subject' => $complaint->subject,
            'views' => $complaint->address,
            'status' => 1,
        ]);

        // Delete the record from tbl_tempdatacontact
        DB::table('tbl_tempdatacomplaint')->where('id', $complaintId)->delete();

        return response()->json(['message' => 'Data moved successfully']);
    }

    public function emptempcontactdelete($contactsId)
    {
        DB::table('tbl_tempdatacontact')->where('id', '=', $contactsId)->delete();
        return redirect()->back()->with('error', 'Successfully Deleted Tempcontact');
    }

    public function emptempcomplaintdelete($complaintsId)
    {
        DB::table('tbl_tempdatacomplaint')->where('id', '=', $complaintsId)->delete();
        return redirect()->back()->with('error', 'Successfully Deleted Tempcomplaint');
    }
}

