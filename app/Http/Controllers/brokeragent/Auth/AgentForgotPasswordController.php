<?php

namespace App\Http\Controllers\brokeragent\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class AgentForgotPasswordController extends Controller
{

    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest:agent');
    }

    public function showLinkRequestForm()
    {
        return view('broker-agent/auth/passwords/email');
    }
    
    public function broker()
    {
        return Password::broker('agents');
    }
}
