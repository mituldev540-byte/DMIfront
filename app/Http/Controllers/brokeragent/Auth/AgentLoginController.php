<?php
namespace App\Http\Controllers\brokeragent\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
//use Illuminate\Foundation\Auth\AuthenticatesAgent;

use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Auth;
class AgentLoginController extends Controller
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

   // use AuthenticatesAgent;
   use AuthenticatesUsers;
    
        /**
         * Where to redirect users after login.
         *
         * @var string
         */
       protected $redirectTo = 'broker-agent/agentdashboard';
    
        /**
         * Create a new controller instance.
         *
         * @return void
         */
        
        public function __construct()
        {
            $this->middleware('guest:agent')->except('logout');
        }

}