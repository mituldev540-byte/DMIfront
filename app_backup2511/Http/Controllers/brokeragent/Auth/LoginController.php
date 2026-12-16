<?php

namespace App\Http\Controllers\brokeragent\Auth;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use Illuminate\Notifications\Notifiable;

use Illuminate\Foundation\Auth\User as Authenticatable;

use App\Models\agent_admin;
use Illuminate\Support\Facades\Auth;

use DB;

use Mail;

class LoginController extends Controller

{

    public function __construct()

    {

      $this->middleware('guest:agent');

    }

    
    public function showLoginForm()

    {

      

      return view('broker-agent.login');

    }

    public function login(Request $request)

    {

      // Validate the form data

      $this->validate($request, [
          'email'   => 'required|email',
          'password' => 'required|min:6',
          'termcondition' => 'accepted'
      ], [
          'termcondition.accepted' => 'You must agree to the Terms and Conditions.',
      ]);

      

      $user = agent_admin::where('basic_email', @$request->email)->first();

        //$user_locked = $user['locked'];
        if (isset($user) && is_array($user) && array_key_exists('locked', $user)) {
          $user_locked = $user['locked'];
      } else {
          
          $user_locked = null; 
      }

     // $login_count=$user['login_count'];
     if (isset($user) && is_array($user) && array_key_exists('login_count', $user)) {
          $login_count = $user['login_count'];
      } else {
         
          $login_count = null; 
      }

        $check_active = agent_admin::where('basic_email',@$request->email)->where('status','1')->first();


                if($check_active)

                {

      if($login_count >= 3){



        agent_admin::where('id', $user['id']) ->update( ['locked' => 1]); 



        return redirect()->back()->with('error','Your Agent Id  have been lock for  more then 3 incorrect attempts. So please contact to Office');

      }

      else if($user_locked == 1)

      {

        return redirect()->back()->with('error','Your Agent Id  have been lock. So please contact to Office');

      }

      else

      {
    
          // Attempt to log the user in

        if($user['first_time_login']=='1')
        {
            
            $serverdate = $user['updated_at'];  
              $now = date('Y-m-d H:i:s');  

                $dateTimeObject1 = date_create($serverdate);  
              $dateTimeObject2 = date_create($now);  

              $interval = date_diff($dateTimeObject1, $dateTimeObject2);  

              $min = $interval->days * 24 * 60; 
              $min += $interval->h * 60; 
              $min += $interval->i; 
                
                if($min>30)
                {
                  return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your password expired can you please contact admin');
                }else{

                if (Auth::guard('agent')->attempt(['basic_email' => @$request->email, 'password' => @$request->password], @$request->remember))
                 {

                        agent_admin::where('id', @$user['id'])

                            ->update([

                             'login_count'=>0,
                             'first_time_login'=>0,

                           ]);

                      // if successful, then redirect to their intended location

                      return redirect()->intended(route('broker-agent.agentdashboard'))->with('success','Welcome Our Dashboard!!!');

                  }
                  else
                  {

                      $login_count=$user['login_count'] +1 ;

                      agent_admin::where('id', $user['id'])

                              ->update([

                               'login_count' => $login_count

                             ]);

                              // echo "yes";exit;

                        if($login_count >=3)

                        {



                          agent_admin::where('id', $user['id'])->update( ['locked' => 1]); 



                          return redirect()->back()->with('error','Your Agent Id  have been lock for  more then 3 incorrect attempts. So please contact to Office');

                        }

                        else

                        {

                          return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username Password Invalid!!!');

                        }

                  }
            }

        }
        else
        {

            if (Auth::guard('agent')->attempt(['basic_email' => @$request->email, 'password' => @$request->password], @$request->remember))
             {

                    agent_admin::where('id', @$user['id'])

                        ->update([

                         'login_count'=>0

                       ]);

                  // if successful, then redirect to their intended location

                  return redirect()->intended(route('broker-agent.agentdashboard'))->with('success','Welcome Our Dashboard!!!');

              }
              else
              {

                  $login_count=$user['login_count'] +1 ;

                  agent_admin::where('id', $user['id'])

                          ->update([

                           'login_count' => $login_count

                         ]);

                          // echo "yes";exit;

                    if($login_count >=3)

                    {



                      agent_admin::where('id', $user['id'])->update( ['locked' => 1]); 



                      return redirect()->back()->with('error','Your Agent Id  have been lock for  more then 3 incorrect attempts. So please contact to Office');

                    }

                    else

                    {

                      return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username Password Invalid!!!');

                    }

              }


        }
      }

    }

    else

    {

      return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your account is inactive! Please contact Administrator.');

    }



      // if unsuccessful, then redirect back to the login with the form data

      return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username Password Invalid!!!');



    }



    protected function credentials(Request $request)

    {

 //$input = $request->only($this->username(), 'password');

   // $input['type'] = 1; //Add extra key,value which need to be checked.

    return ['email'=>$request->email,'password'=>$request->password];



    }

    public function logout(Request $request)

    {

        Auth::guard('agent')->logout();

        $request->session()->flush();

        $request->session()->regenerate();

        return redirect()->guest(route( 'broker-agent.login.submit' ));

    }



    public function forgotpassword()

    {
     
      return view('broker-agent/passwords/email');

    }



    public function resetpasswordform($token,$email)

    {

      $checktoken = DB::table('password_resets')->where('token',@$token)->where('email',@$email)->first();

      $diff = 60;

      if($checktoken)

      {

        $time = strtotime($checktoken->created_at);

        $cur_time = strtotime(date('Y-m-d H:i:s'));

        $diff = ceil(($cur_time - $time) / 3600);

      }

      $user = DB::table('agents')->where('basic_email',@$email)->first();

      return view('broker-agent/passwords/reset',compact('checktoken','token','email','diff','user'));

      

    }



    public function resetpassword(Request $request)

    {
      
      $input = $request->all();

      $token = @$input['_token'];

      $email = @$input['email'];

      $emailcount=DB::table('agents')->where('basic_email',@$email)->get()->count();
      if($emailcount>0)
      {
         DB::table('password_resets')->insert([
            'email'      => @$email,
            'token'      => @$token,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $subject = 'Reset Password Notification';

        $subject1 = "Do My Insurance";

        $cc='vimbot1@gmail.com';



        $data = array('email' => @$email,'subject' => @$subject, 'subject1' => @$subject1, 'firstName' => 'Vijay', 'from' =>'vijay@domyinsurance.com', 'token' =>$token,'type'=>$cc);       

        Mail::send( 'broker-agent/email_templates/resetpassword', $data, function( $message ) use ($data)

        {

            $message->to(@$data['email'] )->from(@$data['from'],@$data['subject1'],@$data['token'],@$data['type'] )->subject(@$data['subject'] );

        });

        return redirect()->back()->withInput($request->only('email'))->with('success','Email is sent for reset password!!!');
      }else{
        return redirect()->back()->withInput($request->only('email'))->with('success','This Email id not found in agent panel');
      }
     

    }



    public function changepassword(Request $request)
    {
      
      $input = $request->all();

      $this->validate($request, [

        'email'   => 'required|email',

        'password' => 'required|confirmed|min:6'

      ]);



      $new_password = bcrypt($input['password']);

      DB::table('agents')->where('basic_email',@$input['email'])->update(array('password' => @$new_password, 'newpassword'=> @$input['password']));

      DB::table('password_resets')->where('token',@$input['token'])->delete();

      return redirect(url('broker-agent/login'))->with('success','Password has been changed. You can now login');

    }



    public function checksecurityquestions(Request $request)

    {

        $ans1 = @$request->ans1;

        $ans2 = @$request->ans2;

        $ans3 = @$request->ans3;

        $email = @$request->email;



        $employee = DB::table('agents')->where('basic_email',@$email)->first();

        $attempts = $employee->reset_attempts;

        $attempts = $attempts + 1;

        $updateUser = DB::table('agents')->where('basic_email',@$email)->update(['reset_attempts'=>@$attempts]);

        if($attempts > 2)

        {

          $lock = DB::table('agents')->where('basic_email',@$email)->update(['locked'=>1]);

          echo '2';

        }

        else

        {

          $checkAns = DB::table('agents')->where('basic_email',@$email)->where('ans1',@$ans1)->where('ans2',@$ans2)->where('ans3',@$ans3)->get();

          if(count($checkAns))

          {

            $attempts = 0;

            $updateUser = DB::table('agents')->where('basic_email',@$email)->update(['reset_attempts'=>@$attempts]);

          }

          echo count($checkAns);

        }

    }



    public function showUnlockForm()

        {

          return view('broker-agent.unlock');

        }



        public function unlockAgent(Request $request)

        {

            $this->validate($request, [

                'email' => 'required|email',

                'vcode' => 'required'

            ]);



            $email = @$request->email;

            $vcode = @$request->vcode;



            $empdata = DB::table('agents')->where('email',@$email)->first();

            

            if($empdata)

            {

                $check_active = DB::table('agents')->where('email',@$email)->where('status','1')->first();

                if($check_active)

                {

                    $password = @$empdata->newpassword;

                    if($vcode == $empdata->vcode)

                    {

                        DB::table('agents')->where('email',@$email)->update(['login_count'=>0, 'locked' => 0,'enddate' => date('Y-m-d')]);

                        if (Auth::guard('agent')->attempt(['email' =>@$email, 'password' => @$password], '0')) {

                        return redirect()->intended(route('broker-agent.agentdashboard'))->with('success','Welcome to Do My Insurance Agent / Agency Dashboard');

                    }

                    }

                    else

                    {

                        return redirect()->back()->with('error','Code is Wrong!');

                    }

                }

                else

                {

                    return redirect()->back()->with('error','Your account is inactive. Please contact administrator!');

                }

                

            }

            else

            {

                return redirect()->back()->with('error','Email is Wrong!');

            }

            

            

        }



}

