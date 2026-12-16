<?php

namespace App\Http\Controllers\customerss\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\admin\customer;


class LoginController extends Controller
{
  
     public function __construct()
     {
     
       $this->middleware('guest:customer');
     }
    
    public function showLoginForm()
    {
      return view('customers/login');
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
      // echo "<pre>";print_r($request->all());exit;
      $user = DB::table('customers')->where('email', @$request->email)->first();

      if(!empty($user))
      {

            $user_locked = $user->locked;
            $login_count=$user->login_count;
            $check_active = DB::table('customers')->where('email',@$request->email)->where('adminstatus','1')->first();

                    if($check_active)
                    {
                        if($login_count >= 3){

                          DB::table('customers')->where('id', $user->id) ->update( ['locked' => 1]); 

                          return redirect()->back()->with('error','Your Member Id  have been lock for  more then 3 incorrect attempts. So please contact to Office');
                        }
                        else if($user_locked == 1)
                        {
                          return redirect()->back()->with('error','Your Member Id  have been lock. So please contact to Office');
                        }
                        else
                        {

                           if($user->first_time_login=='1')
                           {

                            $serverdate = $user->updated_at;  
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

                                  if (Auth::guard('customer')->attempt(['email' => @$request->email, 'password' => @$request->password], @$request->remember)) 
                                    {
                                      DB::table('customers')->where('id', @$user->id)
                                            ->update([
                                             'login_count'=>0,
                                             'first_time_login'=>0
                                           ]);
                                      // if successful, then redirect to their intended location
                                      return redirect()->intended(route('customer.customerdashboard'))->with('success','Welcome Our Dashboard!!!');
                                    }
                                    else
                                    {
                                        $login_count=$user->login_count +1 ;
                                        DB::table('customers')->where('id', @$user->id)
                                                ->update([
                                                 'login_count' => $login_count
                                               ]);
                                                // echo "yes";exit;
                                          if($login_count >=3)
                                          {

                                            DB::table('customers')->where('id', @$user->id)->update( ['locked' => 1]); 

                                            return redirect()->back()->with('error','Your Member Id  have been lock for  more then 3 incorrect attempts. So please contact to Office');
                                          }
                                          else
                                          {
                                            return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username Password Invalid!!!');
                                          }
                                    }
                              }
                           }else{

                            if (Auth::guard('customer')->attempt(['email' => @$request->email, 'password' => @$request->password], @$request->remember)) 
                            {
                              DB::table('customers')->where('id', @$user->id)
                                    ->update([
                                     'login_count'=>0
                                   ]);
                              // if successful, then redirect to their intended location
                              return redirect()->intended(route('customer.customerdashboard'))->with('success','Welcome Our Dashboard!!!');
                            }
                            else
                            {
                                $login_count=$user->login_count +1 ;
                                DB::table('customers')->where('id', @$user->id)
                                        ->update([
                                         'login_count' => $login_count
                                       ]);
                                        // echo "yes";exit;
                                  if($login_count >=3)
                                  {

                                    DB::table('customers')->where('id', @$user->id)->update( ['locked' => 1]); 

                                    return redirect()->back()->with('error','Your Member Id  have been lock for  more then 3 incorrect attempts. So please contact to Office');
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

      }else{
        return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username Password Invalid!!!');

      }
        

    }

    // public function login(Request $request)
    // {
    //     $this->validate($request, [
    //         'email'   => 'required|email',
    //         'password' => 'required|min:6'
    //     ]);
        
    //     $user = DB::table('customers')->where('email', $request->email)->where('status', 1)->first();
    //     $user1 = DB::table('customers')->where('newpassword', $request->password)->where('status', 1)->first();
    //     if($user===Null)
    //     {   
    //         return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username  is wrong!!!');
    //     }
    //     else if($user1===Null)
    //     {   
    //         return redirect()->back()->withInput($request->only('password', 'remember'))->with('error','Your password  is wrong!!!');
    //     }
    //     else
    //     {
    //         // $data_user=array
    //         // (
    //         //     'email' => $request->email, 
    //         //     'password' => $request->password
    //         // );
    //         $data_user = DB::table('customers')->where('email',$request->email)->where('newpassword',$request->password)->first();
    //         $request->session()->put('data',$request->input());
    //         if($request->session()->has('data'))
    //         {
    //             return redirect('customer/customerdashboard')->with('success','Welcome Our Dashboard!!!');    
    //         }
            
    //         // if(Auth::guard('insurance')->attempt(['email' => $request->email, 'password' => $request->password], $request->remember))
    //     //     if(Auth::attempt(['email' => $request->email, 'password' => $request->password]))
    //     //     {
    //     //         return redirect('insurance/insurancedashboard')->with('success','Welcome Our Dashboard!!!');
    // 	   // }
    //     }

    //     // if unsuccessful, then redirect back to the login with the form data
    //     //  return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username Password Invalid!!!');

    // }

//     public function login(Request $request)
//     {
//       // Validate the form data
//       $this->validate($request, [
//         'email'   => 'required|email',
//         'password' => 'required|min:6'
//       ]);
//       // Attempt to log the user in
     
//       if (Auth::guard('customer')->attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
//         // if successful, then redirect to their intended location
//         return redirect()->intended(route('customer.customerdashboard'))->with('success','Welcome Our Dashboard!!!');
// 	  }

//       // if unsuccessful, then redirect back to the login with the form data
//       return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username Password Invalid!!!');

//     }

//     protected function credentials(Request $request)
//     {
//  //$input = $request->only($this->username(), 'password');
//   // $input['type'] = 1; //Add extra key,value which need to be checked.
//     return ['email'=>$request->email,'password'=>$request->password];

//     }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect()->guest(route( 'customer.login.submit' ));
    }

    public function forgotpassword()
    {
      return view('customers/passwords/email');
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
      $user = DB::table('customers')->where('email',@$email)->first();
      return view('customers/passwords/reset',compact('checktoken','token','email','diff','user'));
      
    }

    public function resetpassword(Request $request)
    {
      $input = $request->all();
      $token = @$input['_token'];
      $email = @$input['email'];
            DB::table('password_resets')->insert([
            'email'      => $email,
            'token'      => $token,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $subject = 'Reset Password Notification';
        $subject1 = "Do My Insurance";
        $cc='vimbot1@gmail.com';

        $data = array('email' => @$email,'subject' => @$subject, 'subject1' => @$subject1, 'firstName' => 'Vijay', 'from' =>'vijay@domyinsurance.com', 'token' =>$token,'type'=>$cc);       
        Mail::send( 'customers/email_templates/resetpassword', $data, function( $message ) use ($data)
        {
            $message->to( $data['email'] )->from( @$data['from'], @$data['subject1'], @$data['token'], @$data['type'] )->subject( @$data['subject'] );
        });
        return redirect()->back()->withInput($request->only('email'))->with('success','Email is sent for reset password!!!');
    }

    public function changepassword(Request $request)
    {
      $input = $request->all();
      $this->validate($request, [
        'email'   => 'required|email',
        'password' => 'required|confirmed|min:6'
      ]);

      $new_password = bcrypt($input['password']);
      DB::table('customers')->where('email',@$input['email'])->update(array('password' => @$new_password, 'newpassword'=> @$input['password']));
      DB::table('password_resets')->where('token',$input['token'])->delete();
      return redirect(url('customers/login'))->with('success','Password has been changed. You can now login');
    }

    public function checksecurityquestions(Request $request)
    {
        $ans1 = @$request->ans1;
        $ans2 = @$request->ans2;
        $ans3 = @$request->ans3;
        $email = @$request->email;

        $employee = DB::table('customers')->where('email',@$email)->first();
        $attempts = @$employee->reset_attempts;
        $attempts = $attempts + 1;
        $updateUser = DB::table('customers')->where('email',@$email)->update(['reset_attempts'=>@$attempts]);
        if($attempts > 2)
        {
          $lock = DB::table('customers')->where('email',@$email)->update(['locked'=>1]);
          echo '2';
        }
        else
        {
          $checkAns = DB::table('customers')->where('email',@$email)->where('answer1',@$ans1)->where('answer2',@$ans2)->where('answer3',@$ans3)->get();
          if(count($checkAns))
          {
            $attempts = 0;
            $updateUser = DB::table('customers')->where('email',@$email)->update(['reset_attempts'=>@$attempts]);
          }
          echo count($checkAns);
        }
    }

    public function showUnlockForm()
        {
          return view('customers.unlock');
        }

        public function unlockCustomer(Request $request)
        {
            $this->validate($request, [
                'email' => 'required|email',
                'vcode' => 'required'
            ]);

            $email = @$request->email;
            $vcode = @$request->vcode;

            $empdata = DB::table('customers')->where('email',@$email)->first();
            
            if($empdata)
            {
                $check_active = DB::table('customers')->where('email',@$email)->where('adminstatus','1')->first();
                if($check_active)
                {
                    $password = @$empdata->newpassword;
                    if($vcode == $empdata->vcode)
                    {
                        DB::table('customers')->where('email',@$email)->update(['login_count'=>0, 'locked' => 0,'enddate' => date('Y-m-d')]);
                        if (Auth::guard('customer')->attempt(['email' => $email, 'password' => @$password], '0')) {
                        return redirect()->intended(route('customer.customerdashboard'))->with('success','Welcome to Do My Insurance Member Dashboard');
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