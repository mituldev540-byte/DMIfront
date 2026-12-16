<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;




use Illuminate\Support\Facades\DB;



use App\Models\agent_registration;
use App\Models\agent_admin;
use App\Models\taxstate;


use View;

use Validator;

use Redirect;

use Illuminate\Support\Facades\Auth;

use Mail;

use Illuminate\Support\Facades\Session;

class AdminAgentAgencyController extends Controller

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

        $agent = agent_registration::ALL();

        return view('/employee/agent_agency_registration/agent_agency_registration',compact('agent'));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        $agent_id = "0001";

        $lastagent = DB::table('agents')->select('agent_id')->orderby('id','DESC')->first();

        if($lastagent)

        {

            $agentid = $lastagent->agent_id;

            $agent_id_digit_array = explode('-',$agentid);

            $agent_id = $agent_id_digit_array[2] + '0001';

        }

        $next_agent_suggestion = str_pad($agent_id, 4, '0', STR_PAD_LEFT);

        return view('/employee/agent/create',compact('next_agent_suggestion'));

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

            'address1' => 'required',

            'city' => 'required',

            'zip' => 'required',

            'state' => 'required',

            'country' => 'required',

            'telephone1' => 'required',  

            'telephone_type1' => 'required',  

            'email' => 'required|unique:agents',

        ]); 

        // echo "<pre>";print_r($request->all());exit;

        $agent= new agent_admin;       

        $agent->agent_id = $request->agent_id;

        $agent->usertype = $request->type;

        $agent->type = $request->typename;

        $agent->fname= $request->fname;

        $agent->mname= $request->mname;

        $agent->lname= $request->lname;

        $agent->company_name= $request->company_name;

        $agent->agency_name= $request->agency_name;

        $agent->basic_address1= $request->address1;

        $agent->basic_address2= $request->address2;

        $agent->basic_city= $request->city;

        $agent->basic_state= $request->state;

        $agent->basic_zip= $request->zip;

        $agent->basic_country= $request->country;

        $agent->basic_telephone1= $request->telephone1;

        $agent->basic_telephone2= $request->telephone2;

        $agent->basic_ext1= $request->ext1;

        $agent->basic_ext2= $request->ext2;

        $agent->basic_telephone_type1= $request->telephone_type1;

        $agent->basic_telephone_type2= $request->telephone_type2;

        $agent->basic_email= $request->email;

        $agent->email= $request->email;

        $agent->basic_fax = $request->fax;

        $agent->status = 0;

        $password =  $this->generateStrongPassword();

        $password1 =  bcrypt($password);

        $agent->password = $password1;

        $agent->newpassword = $password;

        $cc='siddharth.sheth@meghtechnologies.com';

        

        $data = array('email' => $request->email, 'firstName' => $request->fname, 'from' =>'leena@meghtechnologies.com', 'password' =>$password,'type'=>$cc);       

        Mail::send( 'Mohan-BA-Admin/email/agent_register', $data, function( $message ) use ($data)

        {

            $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance Agent Registration', $data['password'], $data['type'] )->subject( 'Do My Insurance Agent Username and Password.' );

        });

        $agent->save();

        return redirect('employee/empagent')->with('success','Successfully Added Agent / Agency');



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



    function generateStrongPassword($length = 9, $add_dashes = false, $available_sets = 'luds')

    {

        $sets = array();

        if(strpos($available_sets, 'l') !== false)

            $sets[] = 'abcdefghjkmnpqrstuvwxyz';

        if(strpos($available_sets, 'u') !== false)

            $sets[] = 'ABCDEFGHJKMNPQRSTUVWXYZ';

        if(strpos($available_sets, 'd') !== false)

            $sets[] = '23456789';

        if(strpos($available_sets, 's') !== false)

            $sets[] = '!@#$%&*?';



        $all = '';

        $password = '';

        foreach($sets as $set)

        {

            $password .= $set[array_rand(str_split($set))];

            $all .= $set;

        }



        $all = str_split($all);

        for($i = 0; $i < $length - count($sets); $i++)

            $password .= $all[array_rand($all)];



        $password = str_shuffle($password);



        if(!$add_dashes)

            return $password;



        $dash_len = floor(sqrt($length));

        $dash_str = '';

        while(strlen($password) > $dash_len)

        {

            $dash_str .= substr($password, 0, $dash_len) . '-';

            $password = substr($password, $dash_len);

        }

        $dash_str .= $password;

        return $dash_str;

    }



    /**

     * Show the form for editing the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */
    public function edit($id,Request $request)

    {

        $agent = agent_admin::where('id',$id)->first(); 

        $type= $agent->typeofcorp;

        $taxstate = taxstate::All();

        $upload = Adminupload::where('user_type','=','Agent')->get();

         

        $conversations = DB::table('conversation_sheet')->where('agentbrokerid',$id)->orderBy('created_at','desc')->get(); 

      $taskall = DB::table('tasks')->orderBy('created_at','desc')->get(); 

        $empfsc= DB::table('employees')->where('fname','!=','')->get();

        $relatedNames = DB::table('relatednames')->get();

        $relatedNames1 = DB::table('relatednames')->get();

        $notesRelated = DB::table('notesrelateds')->get();

        $notesRelated1 = DB::table('notesrelateds')->get();

        $insuranceCompany = DB::table('insurancecompany')->get();

        $listemployeeuser = DB::table('employees')->where('fname','!=','')->where('lname','!=','')->orderBy('fname', 'ASC')->get();

        $insurancecompany1 = DB::table('insurancecompany')->where('type','=','Insurance Company')->count();

        $insurancecompany = DB::table('insurancecompany')->where('type','=','Agency')->count();

        $customers = DB::table('customers')->get();

        $agentContactData = DB::table('agent_contact_info')->where('agent_id',$id)->orderBy('created_at','desc')->get(); 

        $agentBroker = DB::table('agents')->get();

      $notes = DB::table('notes_sheet')->where('notetype_user','Agent/Agency')->orderBy('created_at','desc')->get(); 

        return view('/employee/empagent/edit',compact(['agent','taxstate','upload','taxfederal','taxfederal1','conversations','notes','taskall','empfsc','relatedNames','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','agentContactData']));

    }

    // public function edit($id,Request $request)

    // {

    //     $agent = agent_admin::where('id',$id)->first(); 

    //     $type= $agent->typeofcorp;

    //     $taxstate = taxstate::All();

    //     $upload = Adminupload::where('user_type','=','Agent')->get();

    //      $taxfederal= taxfederal::where('type_of_entity','=', $type)->first();

    //     $taxfederal1= taxfederalstate::where('type_of_entity','=', $type)->first();

    //     $conversations = DB::table('conversation_sheet')->where('agentbrokerid',$id)->orderBy('created_at','desc')->get(); 

    //   $taskall = DB::table('tasks')->orderBy('created_at','desc')->get(); 

    //     $empfsc= DB::table('employees')->where('fname','!=','')->get();

    //     $relatedNames = DB::table('relatednames')->get();

    //     $relatedNames1 = DB::table('relatednames')->get();

    //     $notesRelated = DB::table('notesrelateds')->get();

    //     $notesRelated1 = DB::table('notesrelateds')->get();

    //     $insuranceCompany = DB::table('insurancecompany')->get();

    //     $listemployeeuser = DB::table('employees')->where('fname','!=','')->where('lname','!=','')->orderBy('fname', 'ASC')->get();

    //     $insurancecompany1 = DB::table('insurancecompany')->where('type','=','Insurance Company')->count();

    //     $insurancecompany = DB::table('insurancecompany')->where('type','=','Agency')->count();

    //     $customers = DB::table('customers')->get();

    //     $agentContactData = DB::table('agent_contact_info')->where('agent_id',$id)->orderBy('created_at','desc')->get(); 

    //     $agentBroker = DB::table('agents')->get();

    //   $notes = DB::table('notes_sheet')->where('notetype_user','Agent/Agency')->orderBy('created_at','desc')->get(); 

    //     return view('/Mohan-BA-Admin/agent/edit',compact(['agent','taxstate','upload','taxfederal','taxfederal1','conversations','notes','taskall','empfsc','relatedNames','relatedNames1','notesRelated','notesRelated1','insuranceCompany','listemployeeuser','insurancecompany1','insurancecompany','customers','agentBroker','agentContactData']));

    // }



    public function editAgentContactInfo(Request $request)

    {

        $returnValue = DB::table('agent_contact_info')->where('id',$request->id)->get()->toArray()[0];

        return response()->json($returnValue);  

    }



    public function deleteAgentContactInfo($id)

    {

        DB::table('agent_contact_info')->where('id',$id)->delete();

        return back()->with('error','Your Record Deleted Successfully');

    }



    public function addagentContactInfo(Request $request)

    {

        $requestData = $request->all();

        $insert2 = DB::table('agent_contact_info')->insert([
                        'agent_id'         => $requestData['id'],
                        'nametype'         => $requestData['typename'],
                        'fname'            => $requestData['fname'],
                        'mname'            => $requestData['mname'],
                        'lname'            => $requestData['lname'],
                        'address1'         => $requestData['address1'],
                        'address2'         => $requestData['address2'],
                        'country'          => $requestData['country'],
                        'city'             => $requestData['city'],
                        'state'            => $requestData['state'],
                        'zip'              => $requestData['zip'],
                        'telephone1'       => $requestData['telephone1'],
                        'telephone1_type'  => $requestData['telephone_type1'],
                        'ext1'             => $requestData['ext1'],
                        'telephone2'       => $requestData['telephone2'],
                        'telephone2_type'  => $requestData['telephone_type2'],
                        'ext2'             => $requestData['ext2'],
                        'fax'              => $requestData['fax'],
                        'email'            => $requestData['email'],
                    ]);
        $data = [];

         $data['message'] = 'Your Record Insert Successfully';

         $data['data'] = $insert2;

        return response()->json($data); 

    }



    public function updateagentContactInfo(Request $request){

        $requestData = $request->all();

        $editContactData = [];

        $editContactData['agent_id'] = $requestData['agent_id'];

        $editContactData['nametype'] = $requestData['typename'];

        $editContactData['fname'] = $requestData['fname'];

        $editContactData['mname'] = $requestData['mname'];

        $editContactData['lname'] = $requestData['lname'];

        $editContactData['address1'] = $requestData['address1'];

        $editContactData['address2'] = $requestData['address2'];

        $editContactData['country'] = $requestData['country'];

        $editContactData['city'] = $requestData['city'];

        $editContactData['state'] = $requestData['state'];

        $editContactData['zip'] = $requestData['zip'];

        $editContactData['telephone1'] = $requestData['telephone1'];

        $editContactData['telephone1_type'] = $requestData['telephone_type1'];

        $editContactData['ext1'] = $requestData['ext1'];

        $editContactData['telephone2'] = $requestData['telephone2'];

        $editContactData['telephone2_type'] = $requestData['telephone_type2'];

        $editContactData['ext2'] = $requestData['ext2'];

        $editContactData['fax'] = $requestData['fax'];

        $editContactData['email'] = $requestData['email'];

         $update = DB::table('agent_contact_info')->where('id', $requestData['id'])->update($editContactData);

         $data = [];

         $data['message'] = 'Your Record Update Successfully';

         $data['data'] = $update;

         Session::flash('message', 'Contact Updated Successfully!'); 



         return response()->json($data); 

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

        

        $tabtoredirect = $request->tabtoredirect;

        $get_locked = agent_admin::where('id', $id)->first();

        $old_locked_flag = $get_locked->locked;

        

        $agent= agent_admin::find($id);

        if($tabtoredirect == '1')

        {

            // Update General Info

            $agent->agent_id = $request->agent_id;   

            $agent->usertype = $request->type;

            

            $agent->basic_address1 = $request->basic_address1;

            $agent->basic_address2 = $request->basic_address2;

            $agent->basic_country = $request->basic_country;

            $agent->basic_city = $request->basic_city;

            $agent->basic_state = $request->basic_state;

            $agent->basic_zip = $request->basic_zip;

            $agent->basic_telephone1 = $request->basic_telephone1;

            $agent->basic_telephone2 = $request->basic_telephone2;

            $agent->basic_ext1 = $request->basic_ext1;

            $agent->basic_ext2 = $request->basic_ext2;

            $agent->basic_telephone_type1 = $request->basic_telephone_type1;

            $agent->basic_telephone_type2 = $request->basic_telephone_type2;

            $agent->basic_email = $request->basic_email;

            $agent->basic_fax = $request->basic_fax;

            $agent->same_physical= $request->billingphical;

            $agent->physical_1= $request->physical_1;

            $agent->physical_2= $request->physical_2;

            $agent->physical_city= $request->physical_city;

            $agent->physical_state= $request->physical_state;

            $agent->physical_zip= $request->physical_zip;

            $agent->physical_county= $request->physical_county;

            $agent->physical_county_no= $request->physical_county_no;  

            if($request->type == 'Agent')

            {

                $agent->type = $request->typename;

                $agent->fname= $request->fname;

                $agent->mname= $request->mname;

                $agent->lname= $request->lname;

            }

            else

            {

                $agent->company_name = $request->company_name;

                $agent->agency_name = $request->agency_name;

            }

            $agent->address1= $request->address1;

            $agent->address2= $request->address2;

            $agent->city= $request->city;

            $agent->state= $request->state;

            $agent->zip= $request->zip;

            $agent->country= $request->country;

            $agent->telephone1= $request->telephone1;

            $agent->telephone2= $request->telephone2;

            $agent->ext1= $request->ext1;

            $agent->ext2= $request->ext2;

            $agent->telephone_type1= $request->telephone_type1;

            $agent->telephone_type2= $request->telephone_type2;

            $agent->email= $request->basic_email;

            $agent->status= $request->status;

            $agent->fax= $request->fax;     

        }

        else if($tabtoredirect == '3')

        {

            // Update Login Info

            $agent->locked = $request->locked;

            $locked = $request->locked;

            if($locked !== $old_locked_flag)

            {

                if($locked == 0)

                {

                    $agent->first_login = 0;

                    $agent->reset_attempts = 0;

                    $seed = str_split('abcdefghijklmnopqrstuvwxyz'

                        .'ABCDEFGHIJKLMNOPQRSTUVWXYZ'

                        .'0123456789!@#$%^&*()');

                        shuffle($seed);

                    $rand = '';

                    foreach (array_rand($seed, 6) as $k) $rand .= $seed[$k];

                    $email = $get_locked->email;

                    if($request->type == 'Agent')

                    {

                        $name = $get_locked->fname.' '.$get_locked->lname;

                    }

                    else

                    {

                        $name = $get_locked->company_name;

                    }

                    $link = env('APP_URL').'/live/broker-agent/unlock';



                    $data = array('email' => $email, 'name' => $name, 'from' =>'vijay@domyinsurance.com', 'code' =>$rand,'link'=>$link);       

                    Mail::send( 'Mohan-BA-Admin/send_agent_unlock_email', $data, function( $message ) use ($data)

                    {

                        $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance', $data['code'], $data['link'] )->subject( 'Do My Insurance Agent Unlock Account' );

                    });

                    agent_admin::where('id', $id)->update(['vcode'=>$rand]);

                }

                agent_admin::where('id', $id)->update(['login_count'=>0]);

            }

        }

        else if($tabtoredirect == '4')

        {

            // Update Formation Info

            $agent->federal_id = $request->federal_id;

            $agent->authority = $request->authority;

            $agent->typeofcorp_effect = $request->typeofcorp_effect;

            $agent->typeofcorp1 = $request->typeofcorp1;

            $agent->typeofcorp = $request->typeofcorp;

            $agent->state_of_formation  = $request->state_of_formation;

            $agent->formation_legalname = $request->formation_legalname;

            $agent->contact_number  = $request->contact_number;

            $agent->agent_fname = $request->agent_fname;

            $agent->agent_mname  = $request->agent_mname;

            $agent->agent_lname = $request->agent_lname;

        }

        else if($tabtoredirect == '5')

        {

            // Update Taxaion Info

        }

        else

        {

            // Update License Info

        }        

        

        $agent->update();

        return redirect('employee/empagent/'.$id.'/edit?tab='.$tabtoredirect)->with('success','Successfully Update Agent!');

    }



    public function updateemail(Request $request,$id)

    {

        // print_r($request->email);exit;

        $agent = agent_admin::where('id',$id)->first();

        $fname = $agent->fname;

        $email= $request->email;

        $password =  $this->generateStrongPassword();

        $password1 =  bcrypt($password);

        $cc='leena@meghtechnologies.com';

        

        $data = array('email' => $email, 'firstName' => $fname, 'from' =>'leena@meghtechnologies.com', 'password' =>$password,'type'=>$cc);       

        Mail::send( 'Mohan-BA-Admin/email/agent_register', $data, function( $message ) use ($data)

        {

            $message->to( $data['email'] )->from( $data['from'], 'Do My Insurance Employee Email Update', $data['password'], $data['type'] )->subject( 'Do My Insurance Employee Username and Password.' );

        });



        DB::table('employees')->where('id', $id)->update(['email'=>$email,'password'=>$password1,'npassword'=> $password]);

        echo true;

    }



    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        agent_registration::where('id',$id)->delete();

        return redirect(route('agent_agency_registration.index'))->with('error','Successfully Deleted Agent / Agency');

    }

    public function agentEmailValidation(Request $request)

    {

//        print_r($request->all());die;

        $email= agent_admin::where('email',$request->email)->get()->first();

        if(empty($request->id)){

            return response()->json($email);  

        }

        else{

            if($request->id == $email->id){

                $email = 'email valid for these id';

                return response()->json($email);  

            }

            else{

                return response()->json($email);  

            }

        }

    }

    public function uniqueIDValidation(Request $request)

    {

//        print_r($request->all());die;

        $agent= agent_admin::where('agent_id',$request->agent_id)->get()->first();

        if(empty($request->id)){

            return response()->json($agent);  

        }

        else{

            if($request->id == $agent->id){

                $agent = 'agent-id valid for these id';

                return response()->json($agent);  

            }

            else{

                return response()->json($agent);  

            }

        }

    }

}

