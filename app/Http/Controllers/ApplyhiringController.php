<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\employee_admin;
use App\admin\Position;
use App\admin\Branch;
use App\admin\employee_review;
use App\admin\employee_pay_info;
use App\admin\Rules;
use App\User;
use View;
use Validator;
use Redirect;
use Session;
use DB;
use Auth;
use Hash;
use Illuminate\Support\Facades\Input;
class ApplyhiringController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    /*public function __construct()
    {
      $this->middleware('auth');
    }*/

    public function index()
    {
        $position = Position::All();
        return view('/apply-employment',compact('position'));
    }

    public function getemp1(Request $request) {
        
            $user = DB::table('employees')->where('employee_id', Input::get('employee_id'))->count();        
            if($user > 0) {
               return "<span style=\"color:red;font-size:16px;\">Client Id already exists</span>";
            } else {
            return "<span style=\"color:green;font-size:16px;\">Client Id Available</span>";
            }      
    }

   
    



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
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
                
        ]); 
        if($request->hasFile('resume'))
        {
            $filname = $request->resume->getClientOriginalName();
            $request->resume->move('resumes', $filname);
        }  
        else
        {
            $filname ='';
        }

        $employee= new employee_admin;       
        $employee->postid = $request->postid;
        //$employee->position_name = $request->position_name;
        $employee->fname= $request->fname;
        $employee->mname= $request->mname;
        $employee->lname= $request->lname;
        $employee->address1= $request->address1;
        $employee->address2= $request->address2;
        $employee->country= $request->country;
        $employee->city= $request->city;
        $employee->state= $request->state;
        $employee->zip= $request->zip;
        $employee->telephone1= $request->telephone1;
        $employee->telephone2= $request->telephone2;
        $employee->ext1= $request->telephone1ext;
        $employee->ext2= $request->telephone2ext;
        $employee->telephone_type1= $request->telephone1type;
        $employee->telephone_type2= $request->telephone2type;
        $employee->fax= $request->fax;
        $employee->email= $request->email;
        $employee->position1 = $request->position;
        $employee->resume1 = $filname;
        $employee->status = 5;
        $employee->save();
        return redirect('/employment')->with('success','Successfully Add Apply Employment');
    }

public function checkemailAvailability1(Request $request) {
        
            $user = DB::table('employees')->where('email', Input::get('email'))->count();
        
            if($user > 0) {
                $isAvailable = FALSE;
            } else {
                $isAvailable = TRUE;
            }        
            echo json_encode(
                    array(
                        'valid' => $isAvailable
                    ));
        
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
    public function edit($id,Request $request)
    {

      //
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
        //
    }


    public function store2(Request $request)
    {
        
        DB::table('contact_inquiry')->where('id', $request->id)->update(['verifycheck' =>'1']);
        return redirect()->back()->with('success','Your message successfully sent, we will contact soon...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
