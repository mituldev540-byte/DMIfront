<?php



namespace App\Http\Controllers\admin;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\agent_registration;
use App\Models\agent_admin;

use Illuminate\Support\Facades\Input;

use Session;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\URL;

use Illuminate\Support\Facades\Auth;

use Mail;

class AdminFrontAgentController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index()

    {

        $agent_id = "0001";

        $lastagent = DB::table('tbl_agents_registration')->select('agent_id')->orderby('id','DESC')->first();

        if($lastagent)

        {

            $agentid = @$lastagent->agent_id;

            $agent_id_digit_array = explode('-',$agentid);

            $agent_id = @$agent_id_digit_array[3] + '0001';

        }

        $next_agent_suggestion = str_pad($agent_id, 4, '0', STR_PAD_LEFT);

        $description  = DB::table('terms_agreement_master')->select('description')->where('panel_title','agent')->first();

        return view('/broker-agent/registration',compact(['description','next_agent_suggestion']));

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        return view(route('agentthank.create'));

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)

    {

        $agent= new agent_admin;     

        $agent->agent_id = @$request->agent_id;

        $agent->usertype = @$request->agent;

        $agent->company_name = @$request->company_name;

        $agent->agency_name = @$request->agency_name;

        $agent->basic_address1 = @$request->basic_address1;

        $agent->basic_address2 = @$request->basic_address2;

        $agent->basic_country = @$request->basic_country;

        $agent->basic_city = @$request->basic_city;

        $agent->basic_state = @$request->basic_state;

        $agent->basic_zip = @$request->basic_zip;

        $agent->basic_telephone1 = @$request->basic_telephone1;

        $agent->basic_telephone2 = @$request->basic_telephone2;

        $agent->basic_ext1 = @$request->basic_ext1;

        $agent->basic_ext2 = @$request->basic_ext2;

        $agent->basic_telephone_type1 = @$request->basic_telephone_type1;

        $agent->basic_telephone_type2 = @$request->basic_telephone_type2;

        $agent->basic_email = @$request->basic_email;

        $agent->basic_fax = @$request->basic_fax;

        $agent->type = @$request->typename;
        $agent->fname = @$request->fname;
        $agent->mname = @$request->mname;
        $agent->lname = @$request->lname;

        $agent->adminstatus= "0";

        $agent->username  = @$request->username;

        $agent->newpassword = @$request->password;

        $password = @$request->password;

        $agent->password  = bcrypt($request->password);

        $password1 =  bcrypt($password);

        $agent->que1  = @$request->que1;

        $agent->ans1 = @$request->ans1;

        $agent->que2  = @$request->que2;

        $agent->ans2 = @$request->ans2;

        $agent->que3  = @$request->que3;

        $agent->ans3 = @$request->ans3;
        $agent->frontregisation = '1';
        

        $cc='vimbot1@gmail.com';

        

        if($request->agent == 'Agent')

        {

            // echo 'dewfc';die;

            $subject = 'Do My Insurance Agent Registration';

            $subject1 = 'Do My Insurance';

            $type ="Agent";

        }

        else

        {

            $subject = 'Do My Insurance Agency Registration';

            $subject1 = 'Do My Insurance';

            $type ="Agency";

        }

        $email = $request->basic_email;

        

        $data = array('basic_email' => @$email ,'subject' => @$subject, 'subject1' => @$subject1,  'from' =>'vijay@domyinsurance.com', 'password' =>@$password,'usertype'=>@$cc,'type' => @$type);       

        // echo "<pre>";print_r($data);exit;

        Mail::send( 'broker-agent/agent_agency', $data, function( $message ) use ($data)

        {

            $message->to( $data['basic_email'] )->from( $data['from'], $data['subject1'], $data['password'], $data['usertype'] )->subject( $data['subject'] );

        });

        // $agent->term = $request->term;

        $agent->save();

        // echo "jhghgh"; exit;

        return redirect('broker-agent/registration')->with('success','Successfully Added Agent / Agency');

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

    public function emailValidation(Request $request)

    {

    

        $basic_email= agent_registration::where('basic_email',$request->basic_email)->get()->first();

        if(empty($request->id)){

            return response()->json($basic_email);  

        }

        else{

            if($request->id == $basic_email->id){

                $basic_email = 'email valid for these id';

                return response()->json($basic_email);  

            }

            else{

                return response()->json($basic_email);  

            }

        }

    }

    public function contactemailValidation(Request $request)

    {

    

        $email= agent_registration::where('email',$request->email)->get()->first();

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

    public function checkusername(Request $request)

    {

    

        $username= agent_registration::where('username',$request->username)->get()->first();

        if(empty($request->id)){

            return response()->json($username);  

        }

        else{

            if($request->id == $username->id){

                $username = 'username valid for these id';

                return response()->json($username);  

            }

            else{

                return response()->json($username);  

            }

        }

    }

    /**

     * Show the form for editing the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function edit($id)

    {

        //

    }



 public function checkemailAvailability11(Request $request) {

            $validatedData = $request->validate([
                    'email' => 'required|email'
                ]);

            $user = DB::table('tbl_agents_registration')->where('basic_email',$validatedData['email'])->count();

        

            if($user > 0) {

                $isAvailable = 0;

            } else {

                $isAvailable = 1;

            }        

            echo $isAvailable;

        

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

