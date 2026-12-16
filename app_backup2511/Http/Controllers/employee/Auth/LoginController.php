<?php
namespace App\Http\Controllers\employee\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\employee_admin;
use App\Models\employee_screen;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use Mail;

class LoginController extends Controller
{
    public function __construct()
    {
      $this->middleware('guest:employee');
    }
    
    public function showLoginForm()
    {
      
      $employee = employee_screen::first();
      return view('employee/login',compact('employee'));
    }

    public function login(Request $request)
    {
 
      $this->validate($request, [
        'email'   => 'required|email',
        'password' => 'required|min:6'
      ]);
    $user = employee_admin::where('email', @$request->email)->first();
    
    // $user1 = employee_admin::where('npassword', $request->password)->first();
    
    if($user===Null)
    {
        return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username is  wrong!!!');
    }
    // else if($user1==Null)
    // {
    //      return redirect()->back()->withInput($request->only('password', 'remember'))->with('error','Your password  is wrong!!!');
    // }
    else
    {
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
                  $user_locked = $user['locked'];
                    $check_active = employee_admin::where('email',@$request->email)->where('status','1')->first();
                              if($check_active)
                              {
                                $login_count=$user['login_count'];
                    if($login_count >=3){

                      employee_admin::where('id', $user['id']) ->update( ['locked' => 1]); 

                      return redirect()->back()->with('error','Your Employee Id  have been lock for  more then 3 incorrect attempts. So please contact to Office');
                    }
                    else if($user_locked == 1)
                    {
                      return redirect()->back()->with('error','Your Employee Id  have been lock. So please contact to Office');
                    }
                    else
                    {
                   
                        if (Auth::guard('employee')->attempt(['email' => @$request->email, 'password' => @$request->password], @$request->remember)) 
                        {
                            employee_admin::where('id', @$user['id'])
                                ->update([
                                 'login_count'=>0,
                                 'first_time_login'=>0,
                               ]);
                                
                               return redirect()->intended(route('employee.employeedashboard'))->with('success','Welcome to Do My Insurance Employee/ User Dashboard');
                        }
                        else
                        {
                            $login_count=$user['login_count'] +1 ;
                            employee_admin::where('id', $user['id'])
                                    ->update([
                                     'login_count' => $login_count
                                   ]);
                                   
                                    // echo "yes";exit;
                              if($login_count >=3)
                              {

                                employee_admin::where('id', @$user['id'])->update( ['locked' => 1]); 

                                return redirect()->back()->with('error','Your Employee Id  have been lock for  more then 3 incorrect attempts. So please contact to Office');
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
                            return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your account is inactive! Please contact Administrator.');
                          }
                }
             
            }else{
              $user_locked = $user['locked'];
              $check_active = employee_admin::where('email',@$request->email)->where('status','1')->first();
                        if($check_active)
                        {
                          $login_count=$user['login_count'];
              if($login_count >=3){

                employee_admin::where('id', $user['id']) ->update( ['locked' => 1]); 

                return redirect()->back()->with('error','Your Employee Id  have been lock for  more then 3 incorrect attempts. So please contact to Office');
              }
              else if($user_locked == 1)
              {
                return redirect()->back()->with('error','Your Employee Id  have been lock. So please contact to Office');
              }
              else
              {
              if (Auth::guard('employee')->attempt(['email' => @$request->email, 'password' => @$request->password], @$request->remember)) 
              {
                  employee_admin::where('id', @$user['id'])
                      ->update([
                       'login_count'=>0
                     ]);
                    
                     $employee = DB::table('employees')->where('employee_id',$user->employee_id)->first(); 
                      if($employee->msgrule == '1') {
                        return redirect(route('employee.employeedashboard'))->with('warning','Welcome to Do My Insurance Employee/ User Dashboard !!!');
                      }
                  if($user->reset == ''){
                  return redirect(route('employee.employeedashboard'))->with('alert','Welcome to Do My Insurance Employee/ User Dashboard !!!');
                  } else {
                  return redirect('employee/employeedashboard')->with('success','Welcome to Do My Insurance Employee/ User Dashboard !!!');
                  }
            }
            else
            {
                $login_count=$user['login_count'] +1 ;
                employee_admin::where('id', $user['id'])
                        ->update([
                         'login_count' => $login_count
                       ]);
                        // echo "yes";exit;
                  if($login_count >=3)
                  {

                    employee_admin::where('id', @$user['id'])->update( ['locked' => 1]); 

                    return redirect()->back()->with('error','Your Employee Id  have been lock for  more then 3 incorrect attempts. So please contact to Office');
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
                      return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your account is inactive! Please contact Administrator.');
                    }
          
          
        }
      }
      

        // if unsuccessful, then redirect back to the login with the form data
        //  return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username Password Invalid!!!');

    }

    protected function credentials(Request $request)
    {
        //$input = $request->only($this->username(), 'password');
        // $input['type'] = 1; //Add extra key,value which need to be checked.
        return ['email'=>$request->email,'password'=>$request->password];

    }
    public function logout(Request $request)
    {
        Auth::guard('employee')->logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect()->guest(route( 'employee.login.submit' ));
    }

    public function forgotpassword()
    {
      return view('employee/passwords/email');
    }

    public function resetpasswordform($token,$email)
    {
      $checktoken = DB::table('password_resets')->where('token',$token)->where('email',@$email)->first();
      $diff = 15;
      if($checktoken)
      {
        $time = strtotime($checktoken->created_at);
        $cur_time = strtotime(date('Y-m-d H:i:s'));
        $diff = ceil(($cur_time - $time) / 3600);
      }
      $user = DB::table('employees')->where('email',@$email)->first();
      return view('employee/passwords/reset',compact('checktoken','token','email','diff','user'));
      
    }

    public function resetpassword(Request $request)
    {
      $input = $request->all();
      $token = @$input['_token'];
      $email = @$input['email'];
      DB::table('password_resets')->insert([
            'email'      => @$email,
            'token'      => @$token,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $subject = 'Reset Password Notification';
        $subject1 = "Do My Insurance";
        $cc='vimbot1@gmail.com';

        $data = array('email' => $email,'subject' => $subject, 'subject1' => $subject1, 'firstName' => 'Vijay', 'from' =>'vijay@domyinsurance.com', 'token' =>$token,'type'=>$cc);       
        Mail::send( 'employee/email_templates/resetpassword', $data, function( $message ) use ($data)
        {
            $message->to( $data['email'] )->from( $data['from'], $data['subject1'], $data['token'], $data['type'] )->subject( $data['subject'] );
        });
        return redirect(url('employee/login'))->withInput($request->only('email'))->with('success','Email is sent for reset password!!!');
    }

    public function changepassword(Request $request)
    {
      $input = $request->all();
      $token = @$input['_token'];
      $this->validate($request, [
        'email'   => 'required|email',
        'password' => [
        'required',
        'confirmed',
        'min:8',
        'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[@$!%*?&]).+$/'
    ],
      ],
      [
    'password.regex' => 'Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, and one special character (@$!%*?&).'
]);
      $employeeid=DB::table('employees')->where('email',@$input['email'])->first();


      $val='1';
      $id=$employeeid->id;
      $passwordhistroy=$input['password'];
      $date = new \DateTime();
     // Subtract 3 years from the current date
     $date->modify('-3 years');
     // Format the date to a string that MySQL understands
      $threeYearsAgo = $date->format('Y-m-d');
 
     $results = DB::table('password_history')
         ->select('id')
         ->where('type', $val)
         ->where('user_id', $id)
         ->where('password',$input['password'])
         ->where('changed_at', '>', $threeYearsAgo)
         ->get();
 
     if(count($results)>0)
     {
       //return redirect(url('employee/resetpassword').'/'.$token.'/'.$employeeid->email)->with('error', 'The password cannot be one of your last three passwords');
       return redirect()->back()->with('success', 'The password cannot be one of your last three passwords');

     }else{

      $new_password = bcrypt($input['password']);
      DB::table('employees')->where('email',@$input['email'])->update(array('password' => @$new_password, 'newpassword'=> @$input['password'] , 'npassword'=> @$input['password']));
      DB::table('password_resets')->where('token',$input['token'])->delete();
      $today = date('Y-m-d');
        DB::table('password_history')->insert([
            'type' => '1',
            'user_id' => $employeeid->id,
            'password' => $input['password'], 
            'changed_at' =>$today
        ]);
      return redirect(url('employee/login'))->with('success','Password has been changed. You can now login');
     }
    }

    public function checksecurityquestions(Request $request)
    {
        $ans1 = @$request->ans1;
        $ans2 = @$request->ans2;
        $ans3 = @$request->ans3;
        $email = @$request->email;

        $employee = DB::table('employees')->where('email',@$email)->first();
        $attempts = @$employee->reset_attempts;
        $attempts = $attempts + 1;
        $updateUser = DB::table('employees')->where('email',@$email)->update(['reset_attempts'=>@$attempts]);
        if($attempts > 2)
        {
          $lock = DB::table('employees')->where('email',@$email)->update(['locked'=>1]);
          echo '2';
        }
        else
        {
          $checkAns = DB::table('employees')->where('email',@$email)->where('answer1',@$ans1)->where('answer2',@$ans2)->where('answer3',@$ans3)->get();
          if(count($checkAns))
          {
            $attempts = 0;
            $updateUser = DB::table('employees')->where('email',@$email)->update(['reset_attempts'=>@$attempts]);
          }
          echo count($checkAns);
        }
    }

}
