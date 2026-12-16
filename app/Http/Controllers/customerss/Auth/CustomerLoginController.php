<?php

namespace App\Http\Controllers\customerss\Auth;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use Illuminate\Notifications\Notifiable;

use Illuminate\Foundation\Auth\User as Authenticatable;

//use Illuminate\Foundation\Auth\AuthenticatesCustomer;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

//use App\Notifications\AgentResetPasswordNotification;

use Auth;

use DB;

use Hash;

class CustomerLoginController extends Controller

{



    //use AuthenticatesCustomer;
   
   use AuthenticatesUsers;
    

    public function customerLoginForm()
     
    {

        return view('customers/login');

    }

    // public function index()

    // {

    //     $description  = DB::table('terms_agreement_master')->select('description')->where('panel_title','agent')->get();

    //   return view('customers/registration');

    // }

    public function customerregistrationForm()

    {

        

        return view('customers/registration');

    }

    public function customerInquiryForm()

    {

        return view('customers/inquiry');

    }

    

    protected $redirectTo = 'customers/customerdashboard/';

        

    public function __construct()

    {

        $this->middleware('guest:customer')->except('logout');

    }

    

    

    public function login(Request $request)

    {

      $email = $request->email;

      $password = $request->password;

      $user = DB::table('customers')->where('email', $email)->first();

      

      if ($user === null) {

          return redirect()->back()->withInput($request->only('email', 'remember'))->with('error', 'Invalid email');

      }

      

      if ($user->locked) {

          return redirect()->back()->with('error', 'Your account is locked. Please contact the office.');

      }

      

      $loginCount = $user->login_count;

      if ($loginCount >= 3) {

          DB::table('customers')->where('id', $user->id)->update(['locked' => 1]);

          return redirect()->back()->with('error', 'Your account has been locked due to too many incorrect attempts. Please contact the office.');

      }

      

      if ($user->newpassword === $password) {

          DB::table('customers')->where('id', $user->id)->update(['login_count' => 0]);

          return redirect('customers/customerdashboard')->with('success', 'Login successful');

      }

      

      $loginCount++;

      DB::table('customers')->where('id', $user->id)->update(['login_count' => $loginCount]);

      

      if ($loginCount >= 3) {

          DB::table('customers')->where('id', $user->id)->update(['locked' => 1]);

          return redirect()->back()->with('error', 'Your account has been locked due to too many incorrect attempts. Please contact the office.');

      }

      

      return redirect()->back()->withInput($request->only('email', 'remember'))->with('error', 'Invalid username or password');

      

        

    }





    public function customerdashboard()

    {

        //echo "hiiiiiii";die;

        return view('/customers/dashboard');

    }

    

}

