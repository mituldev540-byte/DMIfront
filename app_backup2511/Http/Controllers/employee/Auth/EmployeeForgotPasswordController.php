<?php

namespace App\Http\Controllers\employee\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class EmployeeForgotPasswordController extends Controller
{

    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest:employee');
    }

    public function showLinkRequestForm()
    {
        return view('employee/auth/passwords/email');
    }
    
    public function broker()
    {
        return Password::broker('employee');
    }
}
