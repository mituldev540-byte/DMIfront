<?php
namespace App\Http\Controllers\brokeragent\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use App\brokeragent\agentprofile;
use Password;
use Auth;

class AgentResetPasswordController extends Controller
{
    use ResetsPasswords;
    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/broker-agent/login';

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct()
    {
        $this->middleware('guest:agent');
    }

    public function showResetForm(Request $request, $token = null) {
        return view('broker-agent.auth.passwords.reset')
            ->with(['token' => $token, 'email' => $request->email]
            );
    }
 
    //defining which guard to use in our case, it's the admin guard
    protected function guard(){
        return Auth::guard('agent');
    }
 
    //defining our password broker function
    protected function broker() {
        return Password::broker('agents');
    }

    public function reset(Request $request){
        if ($_POST['password'] == $_POST['password_confirmation']) {
            $agent = $request->except('_token');

            $agent = agentprofile::where('email',$_POST['email'])->update([
                    'password' => bcrypt($_POST['password']),
                    ]);

            session()->flash('success','Password reset successfully!');
            return redirect()->to(route('broker-agent.login'));
        }
    }
}
