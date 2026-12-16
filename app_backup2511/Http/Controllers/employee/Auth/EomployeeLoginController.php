<?php



namespace App\Http\Controllers\employee\Auth;



use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use Illuminate\Notifications\Notifiable;

use Illuminate\Foundation\Auth\User as Authenticatable;

//use Illuminate\Foundation\Auth\AuthenticatesEmployee;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Auth;

use App\Models\employee_screen;

use DB;



class EomployeeLoginController extends Controller

{



    // use AuthenticatesEmployee;
use AuthenticatesUsers;
    

        /**

         * Where to redirect users after login.

         *

         * @var string

         */

       protected $redirectTo = 'employee/employeedashboard/';

    

        /**

         * Create a new controller instance.

         *

         * @return void

         */

        

        public function __construct()

        {

            $this->middleware('guest:employee')->except('logout');

        }

        

        public function showUnlockForm()

        {

          return view('employee.unlock');

        }



        public function employeeLoginForm()
        {
          $employee = employee_screen::first();
          return view('employee/login',compact('employee'));
        }

        public function unlockEmployee(Request $request)

        {
            $this->validate($request, [
                'email' => 'required|email',
                'vcode' => 'required'
            ]);

            $email = $request->email;
            $vcode = $request->vcode;
            $empdata = DB::table('employees')->where('email', $email)->first();
            if($empdata)

            {
                $check_active = DB::table('employees')->where('email',$email)->where('status','1')->first();
                /* if($check_active)

                {
                   
                    $password = $empdata->npassword;
          
                    if($vcode == $empdata->vcode)

                    {

                        DB::table('employees')->where('email', $email)->update(['login_count'=>0, 'locked' => 0,'enddate' => date('Y-m-d')]);

                        if (Auth::guard('employee')->attempt(['email' => $email, 'password' => $password], '0')) {
                            echo "ifddd";

                        return redirect()->intended(route('employee.employeedashboard'))->with('success','Welcome to Do My Insurance Employee/ User Dashboard');

                        }else{
                            echo $vcode;
                            echo "<br/>";
                            echo $empdata->vcode;
                            echo "else";
                            exit();
                        }

                    }

                    else

                    {

                        return redirect()->back()->with('error','Code is Wrong!');

                    }

                }
                else

                {
                    echo "dddddddddddddddd";
                    exit();
                    return redirect()->back()->with('error','Your account is inactive. Please contact administrator!');
                }

            }
            else

            {
                return redirect()->back()->with('error','Email is Wrong!');
            }
        } */
        if ($check_active) {
            $password = $request->input('password');
        
            if ($vcode == $empdata->vcode) {
                DB::table('employees')
                    ->where('email', $email)
                    ->update([
                        'login_count' => 0, 
                        'locked' => 0,
                        'enddate' => date('Y-m-d')
                    ]);
        
                if (Auth::guard('employee')->attempt(['email' => $email, 'password' => $password])) {
                    return redirect()->intended(route('employee.employeedashboard'))
                                     ->with('success', 'Welcome to Do My Insurance Employee/User Dashboard');
                } else {
                    return redirect()->back()->with('error', 'Authentication failed. Please check your credentials.');
                }
            } else {
                return redirect()->back()->with('error', 'Verification code is wrong!');
            }
        } else {
            return redirect()->back()->with('error', 'Your account is inactive. Please contact the administrator!');
        }
        
        return redirect()->back()->with('error', 'Something went wrong. Please try again.');
    }
}        

}

