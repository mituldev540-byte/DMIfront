<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Foundation\Auth\AuthenticatesUsers;



use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
 
use Illuminate\Support\Facades\Auth;

use App\Models\admin_screen;

use Mail;

class LoginController extends Controller 

{

    /*

    |--------------------------------------------------------------------------

    | Login Controller

    |--------------------------------------------------------------------------

    |

    | This controller handles authenticating users for the application and

    | redirecting them to your home screen. The controller uses a trait

    | to conveniently provide its functionality to your applications.

    |

    */

    use AuthenticatesUsers;

    public function showLoginForm()

    { 
     
      $admin = admin_screen::first();

      return view('Mohan-BA-Admin/login',compact('admin'));

    }

    /**

     * Where to redirect users after login.

     *

     * @var string

     */

    protected $redirectTo = '/Ganesh-Admin/dashboard';

    /**

     * Create a new controller instance.

     *

     * @return void

     */

     

    public function __construct()

    {
        
        //echo "11";

        //exit;

        //$this->middleware('guest')->except('logout');

        //return redirect('/Mohan-BA-Admin/login');

    }

    public function login1(Request $request)

    {
        
       print_r($request->all());
       exit(); 
    
      // Validate the form data

      $this->validate($request, [

        'email'   => 'required|email',

        'password' => 'required|min:6'

      ]);

      // Attempt to log the user in

     $user = Fscemployee::where('email', $request->email)->first();

    if($user==Null)

    {

        return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username Password  Not Registered!!!');

    }

    else

    {

     if($user->type==1)

    {

        // echo $request->email;exit;

        // echo $request->password;exit;

      if (Auth::guard('employee')->attempt(['email' => $request->email, 'password' => $request->password, 'type' => 1], $request->remember)) {

        // if successful, then redirect to their intended location

        //exit('1111');

        //return redirect()->intended(route('employee/employeedashboard'))->with('success','Welcome Our Dashboard!!!');

        return redirect(route('employee/employeedashboard'))->with('success','Welcome Our Dashboard!!!');

      }

    }

    else if($user->type==0)

    {

        return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Account is Inactive pelase contact your admin!!!');

    }

      }

      // if unsuccessful, then redirect back to the login with the form data

      return redirect()->back()->withInput($request->only('email', 'remember'))->with('error','Your Username Password Invalid!!!');

    }

    public function logout()

    {

        Auth::logout();

        return redirect('/Ganesh-Admin/login');

    }



    public function forgotpassword()

    {

      return view('Mohan-BA-Admin/passwords/email');

    }



    public function resetpasswordform($token,$email)

    {

      $checktoken = DB::table('password_resets')->where('token',$token)->where('email',$email)->first();

      $diff = 10;

      if($checktoken)

      {

        $time = strtotime($checktoken->created_at);

        $cur_time = strtotime(date('Y-m-d H:i:s'));

        $diff = floor(($cur_time - $time) / 60);

      }

      $user = DB::table('users')->where('email',$email)->first();

      return view('Mohan-BA-Admin/passwords/reset',compact('checktoken','token','email','diff','user'));

      

    }



    public function resetpassword(Request $request)

    {

      $input = $request->all();

      $token = $input['_token'];

      $email = $input['email'];


      $user = DB::table('users')->where('email',$email)->first();

      if($user)

      {

      DB::table('password_resets')->insert([
              'email'      => $email,
              'token'      => $token,
              'created_at' => date('Y-m-d H:i:s'),
          ]);
        $subject = 'Reset Password Notification';

        $subject1 = "Do My Insurance";

        $cc=env('MAIL_CC');

        $from = env('MAIL_FROM_EMAIL');

        $data = array('email' => $email,'subject' => $subject, 'subject1' => $subject1, 'firstName' => 'Vijay', 'from' =>$from, 'token' =>$token,'type'=>$cc,'fullname' => 'Admin');       

        // echo "<pre>";print_r($data);exit;

      Mail::send('Mohan-BA-Admin/employeeemail/resetpassword', $data, function($message) use ($data)
{
    $message->to($data['email'])
            ->from($data['from'] ?? config('mail.from.address'), $data['subject1'] ?? 'Do My Insurance')
            ->subject($data['subject']);
});

        return redirect()->back()->withInput($request->only('email'))->with('success','Email is sent for reset password!!!');

      }

      else

      {

        return redirect()->back()->withInput($request->only('email'))->with('error','Sorry This Email is not registered!!!');

      }



        

    }



    public function checksecurityquestions(Request $request)

    {

        $ans1 = $request->ans1;

        $ans2 = $request->ans2;

        $ans3 = $request->ans3;

        $email = $request->email;



        $checkAns = DB::table('users')->where('email',$email)->where('ans1',$ans1)->where('ans2',$ans2)->where('ans3',$ans3)->get();

        echo count($checkAns);

    }



    public function changepassword(Request $request)

    {

      $input = $request->all();

      $this->validate($request, [

        'email'   => 'required|email',

        'password' => 'required|confirmed|min:6'

      ]);



      $new_password = bcrypt($input['password']);

      DB::table('users')->where('email',$input['email'])->update(array('password' => $new_password, 'newpassword'=> $input['password']));

      DB::table('password_resets')->where('token',$input['token'])->delete();

      return redirect(url('Ganesh-Admin/login'))->with('success','Password has been changed. You can now login');

    }

    

    

}

