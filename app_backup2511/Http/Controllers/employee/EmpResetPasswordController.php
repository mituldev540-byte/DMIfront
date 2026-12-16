<?php
namespace App\Http\Controllers\employee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\employee\employeeprofile;
use App\employee\employee_shareholder;
use App\admin\employee_admin;
use Auth;
use DB;
class EmpResetPasswordController extends Controller
{
    public function __construct()
    {
        
        $this->middleware('guest:employee');
    }
    
    
    public function index()
    {
        
        return view('employee.resetpasswordemp');
    }
    

    

}
