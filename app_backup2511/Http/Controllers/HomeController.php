<?php

namespace App\Http\Controllers;

use App\Models\taxfederal;
use App\Models\Adminupload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\User;
use View;
use Validator;
use Redirect;
use Session;
use Illuminate\Support\Facades\DB;

use App\Models\agent_admin;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Input;
use App\Models\employee_admin;
use App\Models\insurance_admin;
use App\Models\bank;
use DateTime;


//use App\admin\Notesrelated;
class HomeController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {

         $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {


        $from = date('m-d-Y');
        $to = date('m-d-Y', strtotime($from . ' + 30 days'));
        $adminEmployee = array();
        $adminEmployeeReview = array();
        $adminClient = [];
        $adminAgent = [];
        $adminInsurance = [];
        $employee_admin = employee_admin::get();
        $employee_review = DB::table('employee_review')->get();
        $customer_admin = customer::get()->where('status','1');
        $agent_admin = agent_admin::get()->where('status','1');
        $insurance_admin = insurance_admin::get();
        //$admin_license = DB::table('admin_license')->get();
        $currentYear = date('Y');
        $nextYear = date('Y', strtotime('+1 year'));
        $admin_license = DB::table('admin_license')
        ->whereRaw("YEAR(STR_TO_DATE(bus_license_exp_date, '%m/%d/%Y')) >= ?", [$currentYear])  // Filter for current and future licenses
        ->whereRaw("YEAR(STR_TO_DATE(bus_license_exp_date, '%m/%d/%Y')) <= ?", [$nextYear])     // Skip records beyond next year
        ->where('type', 'Business License')     // Filter for Business License
        ->get();
    
    $admin_licenseProfessional = DB::table('admin_license')
        ->whereRaw("YEAR(STR_TO_DATE(bus_license_exp_date, '%m/%d/%Y')) >= ?", [$currentYear])  // Filter for current and future licenses
        ->whereRaw("YEAR(STR_TO_DATE(bus_license_exp_date, '%m/%d/%Y')) <= ?", [$nextYear])     // Skip records beyond next year
        ->where('type', 'Professional License')     // Filter for Professional License
        ->get();

        $Insurancelicense = DB::table('Insurancelicense')->get();

        $Businesslicense = DB::table('agents')->where('status','1')->get();
        
        $adminEmployee['warning']['EmployeeLogin']=array();
        $adminEmployee['notification']['EmployeeLogin']=array();
        $adminEmployee['reminder']['EmployeeLogin']=array();

        $adminEmployeeReview['warning']['EmployeeReviewInfo']=array();
        $adminEmployeeReview['notification']['EmployeeReviewInfo']=array();
        $adminEmployeeReview['reminder']['EmployeeReviewInfo']=array();
        
        $adminClient['warning']['ClientLogin']=array();
        $adminClient['notification']['ClientLogin']=array();
        $adminClient['reminder']['ClientLogin']=array();
        
        $adminAgent['warning']['AgentLogin']=array();
        $adminAgent['notification']['AgentLogin']=array();
        $adminAgent['reminder']['AgentLogin']=array();
        
        $adminInsurance['warning']['InsuranceLogin']=array();
        $adminInsurance['notification']['InsuranceLogin']=array();
        $adminInsurance['reminder']['InsuranceLogin']=array();
        
        $adminProfile['warning']['AdminLogin']=array();
        $adminProfile['notification']['AdminLogin']=array();
        $adminProfile['reminder']['AdminLogin']=array();

        $adminInsurancelice['warning']['Insurancelicense']=array();
        $adminInsurancelice['notification']['Insurancelicense']=array();
        $adminInsurancelice['reminder']['Insurancelicense']=array();

        $adminBusinesslicense['warning']['Businesslicense']=array();
        $adminBusinesslicense['notification']['Businesslicense']=array();
        $adminBusinesslicense['reminder']['Businesslicense']=array();

        $admin_licensebusinessandpro['warning']['businessandpro']=array();
        $admin_licensebusinessandpro['notification']['businessandpro']=array();
        $admin_licensebusinessandpro['reminder']['businessandpro']=array();
            
           // echo Auth::user()->reset_date;
            if(empty(Auth::user()->reset_date)){
                $NewDate=Date('m-d-Y', strtotime('+90 days'));
                $notify = $this->get_date($NewDate);

            }
            else{
                //echo Auth::user()->reset_date;
                $notify = $this->get_date(Auth::user()->reset_date);
            }
            //echo $notify;
           // echo "<br/>";
            $set = true;
            if ($notify <= 2 && $set == true) {
                $warning['id'] = Auth::user()->id;
                $warning['admin_id'] = 'Admin';
                $warning['name'] = Auth::user()->first_name . ' ' . Auth::user()->mid_name . ' ' . Auth::user()->last_name;
                $warning['regarding'] = 'Admin Login Password Reset';
                $warning['resetdate'] = Auth::user()->reset_date;
                array_push($adminProfile['warning']['AdminLogin'], $warning);
                $set = false;
            } else if ($notify <= 10 && $set == true) {
                $notification['id'] = Auth::user()->id;
                $notification['admin_id'] = 'Admin';
                $notification['name'] = Auth::user()->first_name . ' ' . Auth::user()->mid_name . ' ' . Auth::user()->last_name;
                $notification['regarding'] = 'Admin Login Password Reset';
                $notification['resetdate'] = Auth::user()->reset_date;
                array_push($adminProfile['notification']['AdminLogin'], $notification);
                $set = false;
            } else if ($notify <= 30 && $set == true) {

                $reminder['id'] = Auth::user()->id;
                $reminder['admin_id'] = 'Admin';
                $reminder['name'] = Auth::user()->first_name . ' ' . Auth::user()->mid_name . ' ' . Auth::user()->last_name;
                $reminder['regarding'] = 'Admin Login Password Reset';
                $reminder['resetdate'] = Auth::user()->reset_date;

                array_push($adminProfile['reminder']['AdminLogin'], $reminder);
            }
        foreach ($employee_admin as $employee) {
            if($employee)
            {
              // print_r($employee->resetdate);
                //echo "emp";
               // echo $employee->resetdate;
                if(empty($employee->resetdate)){
                    $NewDate=Date('m-d-Y', strtotime('+90 days'));
                    //echo $NewDate;
                    $notify = $this->get_date1($NewDate);
    
                }
                else{
                    $notify = $this->get_date1($employee->resetdate);
                }
                //echo $notify;
                //echo "<br/>";
               // exit();
                $set = true;
                if ($notify <= 2 && $set == true) {
                    $warning['id'] = $employee->id;
                    $warning['admin_id'] = $employee->employee_id;
                    $warning['name'] = $employee->fname . ' ' . $employee->mname . ' ' . $employee->lname;
                    $warning['regarding'] = 'EE / User Login Password Reset';
                    $warning['resetdate'] = $employee->resetdate;
                    array_push($adminEmployee['warning']['EmployeeLogin'], $warning);
                    $set = false;
                } else if ($notify <= 10 && $set == true) {
                    $notification['id'] = $employee->id;
                    $notification['admin_id'] = $employee->employee_id;
                    $notification['name'] = $employee->fname . ' ' . $employee->mname . ' ' . $employee->lname;
                    $notification['regarding'] = 'EE / User Login Password Reset';
                    $notification['resetdate'] = $employee->resetdate;
                    array_push($adminEmployee['notification']['EmployeeLogin'], $notification);
                    $set = false;
                } else if ($notify <= 30 && $set == true) {
                    $reminder['id'] = $employee->id;
                    $reminder['admin_id'] = $employee->employee_id;
                    $reminder['name'] = $employee->fname . ' ' . $employee->mname . ' ' . $employee->lname;
                    $reminder['regarding'] = 'EE / User Login Password Reset';
                    $reminder['resetdate'] = $employee->resetdate;
                    array_push($adminEmployee['reminder']['EmployeeLogin'], $reminder);
                }
            }
        }

        foreach ($Insurancelicense as $Inicense) {
            if($Inicense)
            {
                         
                $ldate = date('Y-m-d');
                $date1 = strtotime($ldate);
                $date2 = strtotime($Inicense->duedate);
                $diff = $date2 - $date1;
                $notify = floor($diff / (60 * 60 * 24));
          
                $set = true;
                if ($notify <= 2 && $set == true) {
                    //echo "2";
                   // echo "<br/>";
                    $warning['id'] = $Inicense->id;
                    $warning['admin_id'] = $Inicense->id;
                    $warning['name'] = $Inicense->profession;
                    $warning['regarding'] = 'Insurance License';
                    $warning['resetdate'] = $Inicense->duedate;
                    $warning['typeoflicense'] = $Inicense->typeoflicense;
                    $warning['license'] = $Inicense->license;

                    $warning['state'] = $Inicense->state;
                    $warning['agent_id'] = $Inicense->agent_id;
                    array_push($adminInsurancelice['warning']['Insurancelicense'], $warning);
                    $set = false;
                } else if ($notify <= 10 && $set == true) {
                     //echo "10";
                     // echo "<br/>";
                    $warning['id'] = $Inicense->id;
                    $warning['admin_id'] = $Inicense->id;
                    $warning['name'] = $Inicense->profession;
                    $warning['regarding'] = 'Insurance License ';
                    $warning['resetdate'] = $Inicense->duedate;
                    $warning['typeoflicense'] = $Inicense->typeoflicense;
                    $warning['license'] = $Inicense->license;
                    $warning['state'] = $Inicense->state;
                    $warning['agent_id'] = $Inicense->agent_id;
                    array_push($adminInsurancelice['notification']['Insurancelicense'], $warning);
                    $set = false;
                } else if ($notify <= 30 && $set == true) {
                    // echo "30";
                     // echo "<br/>";
                    $warning['id'] = $Inicense->id;
                    $warning['admin_id'] = $Inicense->id;
                    $warning['name'] = $Inicense->profession;
                    $warning['regarding'] = 'Insurance License ';
                    $warning['resetdate'] = $Inicense->duedate;
                    $warning['typeoflicense'] = $Inicense->typeoflicense;
                    $warning['license'] = $Inicense->license;
                    $warning['state'] = $Inicense->state;
                    $warning['agent_id'] = $Inicense->agent_id;
                    array_push($adminInsurancelice['reminder']['Insurancelicense'], $warning);
                }
            }
        }
        foreach ($Businesslicense as $business) {
            if($business)
            {
                 // echo "dfdffdf";
                 // echo $business->due_date2;
                 // echo "<br/>";
                if(!empty($business->due_date2))
                {
                    $ldate = date('Y-m-d');
                    $date1 = strtotime($ldate);
                    $date2 = strtotime($business->due_date2);
                    $diff = $date2 - $date1;
                    $notify = floor($diff / (60 * 60 * 24));
                   // echo $notify;
                    //echo "<br/>";
                    $set = true;
                    if ($notify <= 2 && $set == true) {
                        //echo "2";
                       // echo "<br/>";
                        $warning['id'] = $business->id;
                        $warning['admin_id'] = $business->agent_id;
                        $warning['name'] = $business->business_license3;
                        $warning['regarding'] = 'Business License expiration';
                        $warning['resetdate'] = $business->due_date2;
                        $warning['usertype'] = $business->usertype;
                        $warning['company_name'] = $business->company_name;
                        $warning['fname'] = $business->fname;
                        $warning['lname'] = $business->lname;
                        array_push($adminBusinesslicense['warning']['Businesslicense'], $warning);
                        $set = false;
                    } else if ($notify <= 10 && $set == true) {
                         //echo "10";
                         // echo "<br/>";
                        $warning['id'] = $business->id;
                        $warning['admin_id'] = $business->agent_id;
                        $warning['name'] = $business->business_license3;
                        $warning['regarding'] = 'Business License expiration';
                        $warning['resetdate'] = $business->due_date2;
                         $warning['usertype'] = $business->usertype;
                        $warning['company_name'] = $business->company_name;
                        $warning['fname'] = $business->fname;
                        $warning['lname'] = $business->lname;
                        array_push($adminBusinesslicense['notification']['Businesslicense'], $warning);
                        $set = false;
                    } else if ($notify <= 30 && $set == true) {
                        // echo "30";
                         // echo "<br/>";
                        $warning['id'] = $business->id;
                        $warning['admin_id'] = $business->agent_id;
                        $warning['name'] = $business->business_license3;
                        $warning['regarding'] = 'Business License expiration';
                        $warning['resetdate'] = $business->due_date2;
                        $warning['usertype'] = $business->usertype;
                        $warning['company_name'] = $business->company_name;
                        $warning['fname'] = $business->fname;
                        $warning['lname'] = $business->lname;
                        array_push($adminBusinesslicense['reminder']['Businesslicense'], $warning);
                    }
                }
            }
            
        }
        /*foreach ($admin_license as $businesslicde) {
            if($businesslicde)
            {
                
                
                if(!empty($businesslicde->bus_license_exp_date))
                {
                    $ldate = date('Y-m-d');
                    $date1 = strtotime($ldate);
                    $date2 = strtotime($businesslicde->bus_license_exp_date);
                    $diff = $date2 - $date1;
                    $notify = floor($diff / (60 * 60 * 24));

         
                    $set = true;
                    if ($notify <= 2 && $set == true) {
                        //echo "2";
                       // echo "<br/>";
                        $warning['id'] = $businesslicde->id;
                        $warning['admin_id'] = $businesslicde->admin_id;
                        
                        $warning['name'] = $businesslicde->type;
                        if($businesslicde->type=='Business License')
                        {
                            $warning['regarding'] = 'Admin Business License expiration';
                        }else{
                            $warning['regarding'] = 'Admin Professional License expiration';
                        } 
                        $warning['resetdate'] = $businesslicde->bus_license_exp_date;
                        $warning['usertype'] = 'Admin';
                        $warning['company_name'] = 'Bombaywala Agency LLC';
                        $warning['fname'] = 'Do My Insurance';
                        $warning['lname'] = '';
                        array_push($admin_licensebusinessandpro['warning']['businessandpro'], $warning);
                        $set = false;
                    } else if ($notify <= 10 && $set == true) {
                         //echo "10";
                         // echo "<br/>";
                         $warning['id'] = $businesslicde->id;
                         $warning['admin_id'] = $businesslicde->admin_id;
                         $warning['name'] = $businesslicde->type;
                         if($businesslicde->type=='Business License')
                        {
                            $warning['regarding'] = 'Admin Business License expiration';
                        }else{
                            $warning['regarding'] = 'Admin Professional License expiration';
                        }
                         $warning['resetdate'] = $businesslicde->bus_license_exp_date;
                         $warning['usertype'] = 'Admin';
                         $warning['company_name'] = 'Bombaywala Agency LLC';
                         $warning['fname'] = 'Do My Insurance';
                         $warning['lname'] = '';
                        array_push($admin_licensebusinessandpro['notification']['businessandpro'], $warning);
                        $set = false;
                    } else if ($notify <= 30 && $set == true) {
                        // echo "30";
                         // echo "<br/>";
                         $warning['id'] = $businesslicde->id;
                        $warning['admin_id'] = $businesslicde->admin_id;
                        $warning['name'] = $businesslicde->type;
                        if($businesslicde->type=='Business License')
                        {
                            $warning['regarding'] = 'Admin Business License expiration';
                        }else{
                            $warning['regarding'] = 'Admin Professional License expiration';
                        }
                        $warning['resetdate'] = $businesslicde->bus_license_exp_date;
                        $warning['usertype'] = 'Admin';
                        $warning['company_name'] = 'Bombaywala Agency LLC';
                        $warning['fname'] = 'Do My Insurance';
                        $warning['lname'] = '';
                        array_push($admin_licensebusinessandpro['reminder']['businessandpro'], $warning);
                        $set = false;
                    }
                }
               
            }
        }*/
        $ldate = date('Y-m-d'); // Current date
        $date1 = strtotime($ldate);
        $currentYear = date('Y');
        $nextYear = date('Y', strtotime('+1 year'));
        
        // Flag to check if current year licenses exist
        $currentYearLicenseExists = false;



        $hasCurrentYearLicense = false; // Flag to track if a current year license exists

        $licenses = $admin_license->merge($admin_licenseProfessional);

foreach ($licenses as $businesslicde) {
    if ($businesslicde) {
        if (!empty($businesslicde->bus_license_exp_date)) {
            $date2 = strtotime($businesslicde->bus_license_exp_date);
            $diff = $date2 - $date1; // Difference in seconds
            $notify = floor($diff / (60 * 60 * 24)); // Convert to days
            $expYear = date('Y', $date2);

           

            // Handle notifications based on the notify days
            if ($notify <= 2) {
                $warning = $this->createWarningArray($businesslicde);
                array_push($admin_licensebusinessandpro['warning']['businessandpro'], $warning);
            } elseif ($notify <= 10) {
                $warning = $this->createWarningArray($businesslicde);
                array_push($admin_licensebusinessandpro['notification']['businessandpro'], $warning);
            } elseif ($notify <= 30) {
                $warning = $this->createWarningArray($businesslicde);
                array_push($admin_licensebusinessandpro['reminder']['businessandpro'], $warning);
            }
        }
    }
}

        
       
        
        // print_r($employee_review);exit;
        foreach ($employee_review as $emp) {
            if($emp)
            {
                $emp_data = DB::table('employees')->where('id',$emp->employee_id)->first();
                // echo "<pre>";print_r($emp_data);exit;
                if(empty($emp->next_rev_date)){
                    $NewDate=Date('m-d-Y', strtotime('+90 days'));
                    $notify = $this->get_date($NewDate);
    
                }
                else{
                    $notify = $this->get_date1($emp->next_rev_date);
                }
                $set = true;
                // echo $notify;exit;
                if($emp_data)
                {
                    if ($notify <= 2 && $set == true) {
                        $warning['id'] = $emp->employee_id;
                        $warning['admin_id'] = $emp_data->employee_id;
                        $warning['name'] = $emp_data->fname . ' ' . $emp_data->mname . ' ' . $emp_data->lname;
                        $warning['regarding'] = 'EE Review Info';
                        $warning['next_rev_date'] = $emp->next_rev_date;
                        array_push($adminEmployeeReview['warning']['EmployeeReviewInfo'], $warning);
                        $set = false;
                    } else if ($notify <= 10 && $set == true) {
                        $notification['id'] = $emp->employee_id;
                        $notification['admin_id'] = $emp_data->employee_id;
                        $notification['name'] = $emp_data->fname . ' ' . $emp_data->mname . ' ' . $emp_data->lname;
                        $notification['regarding'] = 'EE Review Info';
                        $notification['next_rev_date'] = $emp->next_rev_date;
                        array_push($adminEmployeeReview['notification']['EmployeeReviewInfo'], $notification);
                        $set = false;
                    } else if ($notify <= 30 && $set == true) {
                        $reminder['id'] = $emp->employee_id;
                        $reminder['admin_id'] = $emp_data->employee_id;
                        $reminder['name'] = $emp_data->fname . ' ' . $emp_data->mname . ' ' . $emp_data->lname;
                        $reminder['regarding'] = 'EE Review Info';
                        $reminder['next_rev_date'] = $emp->next_rev_date;
                        array_push($adminEmployeeReview['reminder']['EmployeeReviewInfo'], $reminder);
                    }
                }
                
            }
            
        }
// echo "<pre>";
//         print_r($adminEmployee);exit;
        
        foreach ($customer_admin as $customer) {
            if(empty($customer->resetdate)){
                $NewDate=Date('m-d-Y', strtotime('+90 days'));
                $notify = $this->get_date($NewDate);

            }
            else{
                $notify = $this->get_date1($customer->resetdate);
            }
            $set = true;
            if ($notify <= 2 && $set == true) {
                $warning['id'] = $customer->id;
                $warning['admin_id'] = $customer->filename;
                $warning['name'] = $customer->fname . ' ' . $customer->mname . ' ' . $customer->lname;
                $warning['regarding'] = 'Customer Login Password Reset';
                $warning['resetdate'] = $customer->resetdate;
                array_push($adminClient['warning']['ClientLogin'], $warning);
                $set = false;
            } else if ($notify <= 10 && $set == true) {
                $notification['id'] = $customer->id;
                $notification['admin_id'] = $customer->filename;
                $notification['name'] = $customer->fname . ' ' . $customer->mname . ' ' . $customer->lname;
                $notification['regarding'] = 'Customer Login Password Reset';
                $notification['resetdate'] = $customer->resetdate;
                array_push($adminClient['notification']['ClientLogin'], $notification);
                $set = false;
            } else if ($notify <= 30 && $set == true) {
                $reminder['id'] = $customer->id;
                $reminder['admin_id'] = $customer->filename;
                $reminder['name'] = $customer->fname . ' ' . $customer->mname . ' ' . $customer->lname;
                $reminder['regarding'] = 'Customer Login Password Reset';
                $reminder['resetdate'] = $customer->resetdate;
                array_push($adminClient['reminder']['ClientLogin'], $reminder);
            }
        }
        
        foreach ($agent_admin as $agent) {
            if(empty($agent->resetdate)){
                $NewDate=Date('m-d-Y', strtotime('+90 days'));
                $notify = $this->get_date($NewDate);

            }
            else{
                $notify = $this->get_date1($agent->resetdate);
            }
            $set = true;
            if ($notify <= 2 && $set == true) {
                $warning['id'] = $agent->id;
                $warning['admin_id'] = $agent->agent_id;
                if($agent->usertype=='Agency')
                {
                    $warning['name'] = $agent->company_name;
                }else{
                  $warning['name'] = $agent->fname . ' ' . $agent->mname . ' ' . $agent->lname;      
                }
                
                $warning['regarding'] = 'Agent / Broker Login Password Reset';
                $warning['resetdate'] = $agent->resetdate;
                array_push($adminAgent['warning']['AgentLogin'], $warning);
                $set = false;
            } else if ($notify <= 10 && $set == true) {
                $notification['id'] = $agent->agent_id;
                $notification['admin_id'] = 'Admin';
                if($agent->usertype=='Agency')
                {
                    $notification['name'] = $agent->company_name;
                }else{
                  $notification['name'] = $agent->fname . ' ' . $agent->mname . ' ' . $agent->lname;      
                }
   
                $notification['regarding'] = 'Agent / Broker Login Password Reset';
                $notification['resetdate'] = $agent->resetdate;
                array_push($adminAgent['notification']['AgentLogin'], $notification);
                $set = false;
            } else if ($notify <= 30 && $set == true) {
                $reminder['id'] = $agent->agent_id;
                $reminder['admin_id'] = 'Admin';
                if($agent->usertype=='Agency')
                {
                    $reminder['name'] = $agent->company_name;
                }else{
                  $reminder['name'] = $agent->fname . ' ' . $agent->mname . ' ' . $agent->lname;      
                }
                $reminder['regarding'] = 'Agent / Broker Login Password Reset';
                $reminder['resetdate'] = $agent->resetdate;
                array_push($adminAgent['reminder']['AgentLogin'], $reminder);
            }
        }
        
        foreach ($insurance_admin as $insurance) {
            if(empty($insurance->resetdate)){
                $NewDate=Date('m-d-Y', strtotime('+90 days'));
                $notify = $this->get_date($NewDate);

            }
            else{
                $notify = $this->get_date1($insurance->resetdate);
            }
            $set = true;
            if ($notify <= 2 && $set == true) {
                $warning['id'] = $insurance->id;
                $warning['admin_id'] = '';
                $warning['name'] = $insurance->company_name ?: '-';
                $warning['regarding'] = 'Ins Co. Login Password Reset';
                $warning['resetdate'] = $insurance->resetdate;
                array_push($adminInsurance['warning']['InsuranceLogin'], $warning);
                $set = false;
            } else if ($notify <= 10 && $set == true) {
                $notification['id'] = $insurance->id;
                $notification['admin_id'] = '';
                $notification['name'] = $insurance->fname . ' ' . $insurance->mname . ' ' . $insurance->lname;
                $notification['regarding'] = 'Ins Co. Login Password Reset';
                $notification['resetdate'] = $insurance->resetdate;
                array_push($adminInsurance['notification']['InsuranceLogin'], $notification);
                $set = false;
            } else if ($notify <= 30 && $set == true) {
                $reminder['id'] = $insurance->id;
                $reminder['admin_id'] = '';
                $reminder['name'] = $insurance->fname . ' ' . $insurance->mname . ' ' . $insurance->lname;
                $reminder['regarding'] = 'Ins Co. Login Password Reset';
                $reminder['resetdate'] = $insurance->resetdate;
                array_push($adminInsurance['reminder']['InsuranceLogin'], $reminder);
            }
        }

        $to1 = "2019-07-18";
        $from1 = date('Y-m-d', strtotime("-0 day", strtotime($to1)));
        $adminupload2 = Adminupload::whereBetween('expired_date', [$from1, $to1])->get();
//
        $to12 = "2019-07-18";
        $from12 = date('Y-m-d', strtotime("-0 day", strtotime($to12)));
        $adminupload23 = Adminupload::whereBetween('expired_date', [$from12, $to12])->get();
        $u = Auth::user()->typeofservice;
        $taxfederal = taxfederal::where('type_of_entity', '=', $u)->get();
        $member = DB::table('tbl_member_inquiry')->count();
        $quote_admin = DB::table('quote_admin')->count();
        $insurance_policy = DB::table('insurance_policy')->count();

        $agent_agency_inquiry = DB::table('agent_agency_inquiry')->count(); 
        //remove ->where('status','1') 
        $customers = DB::table('customers')->where('businesstype', '!=', 'Null')->count();
        $newemp = DB::table('employees')->where('type','=','Employee')->count();
        $newemp1 = DB::table('employees')->where('type', '=', 'User')->count();
        $insurancecompany1 = DB::table('insurancecompany')->where('type', '=', 'Insurance Company')->count();
        
        //remove this filed ->where('status','1') ->where('status','1')
        $agent = DB::table('agents')->where('usertype', '=', 'Agent')->count();
        $agent1 = DB::table('agents')->where('usertype', '=', 'Agency')->count();
        $message = DB::table('messages')->where('status', '=', 'New')->where('message_from','!=','Admin')->count();

        $listemployeeuser = DB::table('employees')->where('fname', '!=', '')->where('lname', '!=', '')->orderBy('fname', 'ASC')->get();
        $relatedNames = DB::table('relatednames')->get();
        $relatedNames1 = DB::table('relatednames')->get();
        $notesRelated = DB::table('notesrelateds')->get();
        $notesRelated1 = DB::table('notesrelateds')->get();

        $insuranceCompany = DB::table('insurancecompany')->get();

        $taskall = DB::table('tasks')->where('status', '!=', 3)->where('checked', '=', 0)->orderBy('priority', 'desc')->get();
        $empfsc = DB::table('employees')->where('fname', '!=', '')->get();
        //die;
        return view('/Mohan-BA-Admin/dashboard', compact(['agent_agency_inquiry','insurance_policy','member','empfsc', 'taskall', 'insuranceCompany', 'notesRelated1', 'relatedNames1', 'notesRelated', 'listemployeeuser', 'relatedNames', 'adminupload23', 'adminupload2', 'adminProfile', 'adminEmployee','adminEmployeeReview', 'adminClient', 'adminAgent','adminInsurance', 'insurancecompany1', 'quote_admin', 'customers', 'taxfederal', 'newemp', 'newemp1', 'agent', 'agent1','message','adminInsurancelice','adminBusinesslicense','admin_licensebusinessandpro']));
    }

     // Helper function to create warning array
     public function createWarningArray($businesslicde) {
        return [
            'id' => $businesslicde->id,
            'admin_id' => $businesslicde->admin_id,
            'name' => $businesslicde->type,
            'regarding' => ($businesslicde->type == 'Business License') 
                ? 'Admin Business License expiration' 
                : 'Admin Professional License expiration',
            'resetdate' => $businesslicde->bus_license_exp_date,
            'usertype' => 'Admin',
            'company_name' => 'Bombaywala Agency LLC',
            'fname' => 'Do My Insurance',
            'lname' => '',
        ];
    }

    public function get_date($reset_date) {

        $reset_date = explode("/", $reset_date);
        $year = "1970";
        $day = "01";
        $month = "01";

        if (isset($reset_date['0'])) {
            $month = $reset_date['0'];
        }
        if (isset($reset_date['1'])) {
            $day = $reset_date['1'];
        }
        if (isset($reset_date['2'])) {
            $year = $reset_date['2'];
        }

        $newDate = date($day . "-" . $month . "-" . $year);

        $now = time();
        $your_date = strtotime($newDate);

        $datediff = $your_date - $now;
        $notify = round($datediff / (60 * 60 * 24));
        return $notify;
    }

    public function get_date1($reset_date) {

        $reset_date = explode("-", $reset_date);
        $year = "1970";
        $day = "01";
        $month = "01";

        if (isset($reset_date['1'])) {
            $month = $reset_date['1'];
        }
        if (isset($reset_date['2'])) {
            $day = $reset_date['2'];
        }
        if (isset($reset_date['0'])) {
            $year = $reset_date['0'];
        }

        $newDate = date($day . "-" . $month . "-" . $year);

        $now = time();
        $your_date = strtotime($newDate);

        $datediff = $your_date - $now;
        $notify = round($datediff / (60 * 60 * 24));
        return $notify;
    }
    public function editcoversationsheetinliagent(Request $request)
    {

        $returnValue = DB::table('AgencyInsurancelicense')->where('id',$request->id)->get()->toArray()[0];

        $statemaster=DB::table('statemaster')->where('countrycode','USA')->get();
        $dropdown=[];
        foreach ($statemaster as $key => $value) {
            $dropdown[]='
        <option value='.$value->code.'>'.$value->code.'</option>';
        }
       
        return response()->json([
                'returnValue'     =>$returnValue,
                'dropdown'     => $dropdown]);  
    }
    public function editcoversationsheetinliagreement(Request $request)
    {

        $returnValue = DB::table('Agent_agreement')->where('id',$request->id)->get()->toArray()[0];
        return response()->json([
                'returnValue'     =>$returnValue
               ]);  
    }

    public function editmembercoversationsheetinliagreement(Request $request)
    {

        $returnValue = DB::table('Agent_agreement')->where('id',$request->id)->get()->toArray()[0];
        return response()->json([
                'returnValue'     =>$returnValue
               ]);  
    }
    public function updatecoversationsheeteditagent(Request $request)
    {
        $requestData = $request->all();

        $editNoteData['state'] = $requestData['state'];
        $editNoteData['profession'] = $requestData['profession'];
        $editNoteData['license'] = $requestData['license'];
        $editNoteData['duedate'] = $requestData['duedate'];
         DB::table('Insurancelicense')->where('id',$requestData['liceince_id'])->update($editNoteData);
        $redirect_link = 'Ganesh-Admin/agent/'.$requestData['agent_id'].'/edit?tab=9';
        return redirect($redirect_link)->with('success', 'Note Updated Successfully');

    }
    public function updatecoversationsheeteditmember(Request $request)
    {
        $requestData = $request->all();

        $editNoteData['state'] = $requestData['state'];
        $editNoteData['profession'] = $requestData['profession'];
        $editNoteData['license'] = $requestData['license'];
        $editNoteData['duedate'] = $requestData['duedate'];
         DB::table('Insurancelicense')->where('id',$requestData['liceince_id'])->update($editNoteData);
        $redirect_link = 'customers/memberagent/'.$requestData['agent_id'].'/edit?tab=9';
        return redirect($redirect_link)->with('success', 'License Updated Successfully');

    }
    public function addcoversationsheet(Request $request) {
                 //echo "<pre>";
                 //print_r($_REQUEST);die;
               
        $this->validate($request, [
            'type_user' => 'required',
        ]);

        $date = $request->date;
        $day = $request->day;
        $time = $request->time;
        $type_user = $request->type_user;

        if ($request->insurancecompanyid != '') {
            $insurancecompanyid = $request->insurancecompanyid;
        } else {
            $insurancecompanyid = null;
        }

        if ($request->employeeuserid != '') {
            $employeeuserid = $request->employeeuserid;
        } else {
            $employeeuserid = null;
        }


        if ($request->customerid != '') {
            $customerid = $request->customerid;
        } else {
            $customerid = null;
        }

        if ($request->agentbrokerid != '') {
            $agentbrokerid = $request->agentbrokerid;
        } else {
            $agentbrokerid = null;
        }

         $conrelatedname = $request->conrelatedname;
       /*  $condescription = $request->condescription; */
        $connotes = $request->connotes;
        $withwhom = $request->withwhom;
        $othername = $request->othername;
        $returnValue = DB::table('conversation_sheet')
                ->insert([
            'creattiondate' => date('Y-m-d',strtotime($date)),
            'day' => $day,
            'time' => $time,
            'type_user' => $type_user,
            'employeeuserid' => $employeeuserid,
            'insurancecompanyid' => $insurancecompanyid,
            'customerid' => $customerid,
            'agentbrokerid' => $agentbrokerid,
             'conrelatedname' => $conrelatedname,
            /* 'condescription' => $condescription, */
            'connotes' => $connotes,
            'withwhom' => $withwhom,
            'othername' => $othername,
        ]);
        if($type_user == 'EE-User')
        {
            $redirect_link = 'Ganesh-Admin/employee/'.$employeeuserid.'/edit?tab=10&active=1';
        }
        else if($type_user == 'Insurance Company')
        {
            $redirect_link = 'Ganesh-Admin/insurance/'.$insurancecompanyid.'/edit?tab=8&active=1';
        }
        else if($type_user == 'Member')
        {
            //?tab=9&active=1
            $redirect_link = 'Ganesh-Admin/customer/'.$customerid.'/edit?tab=9&active=1';
        }
        else
        {
            $redirect_link = 'Ganesh-Admin/agent/'.$agentbrokerid.'/edit?tab=8&active=1';
        }
        return redirect($redirect_link)->with('success', 'Record Added Successfully');
        //return redirect()->back()->with('success', 'Record Added Successfully');
    }
    public function empaddcoversationsheet(Request $request) {
      //dd($request->all());

        $this->validate($request, [
            'type_user' => 'required',
            'conrelatedname' => 'required',
        ]);

        $date = $request->date;
        $day = $request->day;
        $time = $request->time;
        $type_user = $request->type_user;

        if ($request->insurancecompanyid != '') {
            $insurancecompanyid = $request->insurancecompanyid;
        } else {
            $insurancecompanyid = null;
        }

        if ($request->employeeuserid != '') {
            $employeeuserid = $request->employeeuserid;
        } else {
            $employeeuserid = null;
        }


        if ($request->customerid != '') {
            $customerid = $request->customerid;
        } else {
            $customerid = null;
        }

        if ($request->agentbrokerid != '') {
            $agentbrokerid = $request->agentbrokerid;
        } else {
            $agentbrokerid = null;
        }

        $conrelatedname = $request->conrelatedname;
        /* $condescription = $request->condescription; */
        $connotes = $request->connotes;

        $returnValue = DB::table('conversation_sheet')
                ->insert([
            'creattiondate' => date('Y-m-d',strtotime($date)),
            'day' => $day,
            'time' => $time,
            'type_user' => $type_user,
            'employeeuserid' => $employeeuserid,
            'insurancecompanyid' => $insurancecompanyid,
            'customerid' => $customerid,
            'agentbrokerid' => $agentbrokerid,
            'conrelatedname' => $conrelatedname,
            /* 'condescription' => $condescription, */
            'connotes' => $connotes,
        ]);
        if($type_user == 'EE-User')
        {
            $redirect_link = 'employee/employee/'.$employeeuserid.'/edit?tab=10&active=1';
        }
        else if($type_user == 'Insurance Company')
        {
            $redirect_link = 'employee/insurance/'.$insurancecompanyid.'/edit?tab=8&active=1';
        }
        else if($type_user == 'Member')
        {
            //?tab=9&active=1
            $redirect_link = 'employee/customer/'.$customerid.'/edit?tab=9&active=1';
        }
        else
        {
            $redirect_link = 'employee/agent/'.$agentbrokerid.'/edit?tab=8&active=1';
        }
        return redirect($redirect_link)->with('success', 'Record Added Successfully');
        //return redirect()->back()->with('success', 'Record Added Successfully');
    }
   

public function addnotesrelatedinlice(Request $request)
{
    //dd($request->all());
    // Convert 'profession' array to comma-separated string if it's an array
    $professionString = is_array($request->profession) ? implode(',', $request->profession) : $request->profession;

    // Format effectivedate
    $effectivedate = !empty($request->effectivedate) ? $this->formatDate($request->effectivedate) : null;

    // Format duedate
    $duedate = !empty($request->duedate) ? $this->formatDate($request->duedate) : null;

    // Prepare data array for insertion
    $data = [
        'state' => $request->state,
        'agentlince_country' => $request->agentlince_country,
        'profession' => $professionString,
        'typeoflicense' => $request->typeoflicense,
        'license' => $request->license,
        'duedate' => $duedate,
        'effectivedate' => $effectivedate,
        'agent_id' => $request->agent_id,
    ];

    // File Upload
    if ($request->hasFile('Licensename')) {
        $file = $request->file('Licensename');
        $destinationPath = storage_path('Licensepdf');

        // Create directory if not exists
        if (!is_dir($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $filename = time() . '_' . $file->getClientOriginalName(); // Adding timestamp to avoid filename conflict
        $file->move($destinationPath, $filename);
        $data['licensename'] = $filename; // Add filename to data array
    }

    // Insert Data
    DB::table('Insurancelicense')->insert($data);

    // Redirect with success message
    $redirect_link = 'Ganesh-Admin/agent/' . $request->agent_id . '/edit?tab=6&active=2';
    return redirect($redirect_link)->with('success', 'Insurance license added successfully.');
}

private function formatDate($date)
{
    try {
        // Replace slashes with dashes
        $date = str_replace('/', '/', $date);

        // Try parsing in 'm/d/y' format
        $formattedDate = Carbon::createFromFormat('m/d/y', $date);

        // Adjust year if it's less than 2000
        if ($formattedDate->year < 2000) {
            $formattedDate->addCentury();
        }
    } catch (\Exception $e) {
        try {
            // Try parsing in 'm/d/Y' format
            $formattedDate = Carbon::createFromFormat('m/d/Y', $date);
        } catch (\Exception $e) {
            return null; // Return null if parsing fails
        }
    }

    return $formattedDate->format('m/d/Y');
}

public function addnotesrelatedinlice2(Request $request) {

    $professionString = is_array($request->profession) ? implode(',', $request->profession) : $request->profession;
    if($file =  $request->hasFile('Licensename'))
    {
        $file = $request->file('Licensename') ;
        $destinationPath = storage_path().'/Licensepdf' ;
        if(!is_dir($destinationPath)){
            mkdir($destinationPath, 0755, TRUE);
        }
        $filename = $request->Licensename->getClientOriginalName();
        $file->move($destinationPath,$filename);
        $url = asset('storage/Licensepdf/'.$filename);
        $filname = "$url"; 
        $returnValue = DB::table('Insurancelicense')
                ->insert([
            'state' => $request->state,
            'agentlince_country' => $request->agentlince_country,
            'profession' => $professionString,
            'typeoflicense' => $request->typeoflicense,
            'license' => $request->license,
            'duedate' => $request->duedate,
            'effectivedate' => $request->effectivedate,
            'agent_id' =>$request->agent_id,
            'licensename'=>$filename,
        ]);   
    }else
    {
      $returnValue = DB::table('Insurancelicense')
                ->insert([
            'state' => $request->state,
            'agentlince_country' => $request->agentlince_country,
            'profession' => $professionString,
            'typeoflicense' => $request->typeoflicense,
            'license' => $request->license,
            'duedate' => $request->duedate,
            'effectivedate' => $request->effectivedate,
            'agent_id' =>$request->agent_id,
        ]);
    }
            $redirect_link = 'customers/memberagent/'.$request->agent_id.'/edit?tab=6&active=2';
            return redirect($redirect_link)->with('success', 'Insurance license Added Successfully');
   
      
}
public function addAgreement(Request $request) {

    $form = DB::table('forms')->where('id', $request->agreement_name)->first();
    $str =$form->description;


    if ($form->formno == 'DMI-1052 (Acord 25)') {
            $logo = public_path('admincss/img/logo.png');
    
    require base_path('storage/app/public/libs/fdpf/fpdf.php');

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->Image($logo, 80, 10, 50);
        $pdf->Ln(40);

        // Title
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 8, 'CERTIFICATE OF LIABILITY INSURANCE New', 0, 1, 'C');

        $pdf->Ln(10);

        // Table Headers
        $pdf->SetFont('Arial', 'B', 12);
        
        $pdf->SetFont('Arial', '', 12);

        // Table Rows
        $fields = [
            'Company Name' => '',
            'Dba Name' => '',
            'Telephone' => '',
            'Telephone Type' => '',
            'Address' => '',
            'Country' => '',
            'City' => '',
            'State' => '',
            'Zip' => '',
            'Business Email' => '',
            'Contact Mobile' => '',
            'Effective Date' => '',
            'Obligee State' => '',
            'INSURER A' => '',
            'INSURER B' => '',
            'INSURER C' => '',
            'INSURER D' => '',
            'INSURER E' => '',
            'INSURER F' => '',
            'CERTIFICATE Number' => '',
            'REVISION Number' => '',
            'COMMERCIAL GENERAL LIABILITY' => '',
            'GENL AGGREGATE LIMIT' => '',
            'AUTOMOBILE LIABILITY' => '',
            'AUTHORIZED REPRESENTATIVE' => '',
            'EACH OCCURRENCE' => '',
            'INSRLTR' => '',
            'DAMAGE TO RENTED' => '',
            'PERSONAL & ADV INJURY' => '',
            'GENERAL AGGREGATE' => '',
            'PRODUCTS - COMP/OP AGG' => '',
            'COMBINED SINGLE' => '',
            'BODILY INJURY' => '',
            'PROPERTY DAMAGE' => '',
            'WORKERS COMPENSATION' => '',
            'ANYPROPRIET' => '',
            'E.L. DISEASE' => '',
            'E.L. DISEASE - POLICY LIMIT' => '',
            'DESCRIPTION OF OPERATIONS' => '',
            'ERTIFICATE HOLDER' => '',
            'AUTHORIZED REPRESENTATIVE' => '',
            'MED EXP (Any one person)' => '',
            'BODILY INJURY (Per accident)' => '',
            'E.L. EACH ACCIDENT' => '',
            
        ];

        // Loop through fields to create table rows
        foreach ($fields as $key => $value) {
            $pdf->Cell(80, 10, $key, 1, 0, 'L');
            $pdf->Cell(100, 10, $value, 1, 1, 'L');
        }

    
        // Save the PDF file
        $pdfFilename = time() . '_form.pdf';
        $pdfPath = public_path('adminupload/') . $pdfFilename;
        $pdf->Output('F', $pdfPath);
    
    }else if ($form->formno == 'Accord 125 new') {
            $logo = public_path('admincss/img/logo.png');
    
    require base_path('storage/app/public/libs/fdpf/fpdf.php');

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->Image($logo, 80, 10, 50);
        $pdf->Ln(40);

        // Title
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 8, 'COMMERCIAL INSURANCE APPLICATION new', 0, 1, 'C');

        $pdf->Ln(10);

        // Table Headers
        $pdf->SetFont('Arial', 'B', 12);
        
        $pdf->SetFont('Arial', '', 12);

        // Table Rows
        $fields = [
                'Company' => '',
                'Company Name' => '',
                'Dba Name' => '',
                'Telephone' => '',
                'Telephone Type' => '',
                'Address' => '',
                'Country' => '',
                'City' => '',
                'State' => '',
                'Zip' => '',
                'Business Email' => '',
                'Contact Mobile' => '',
                'Effective Date' => '',
                'Obligee State' => '',
                'Agency Customer ID' => '',
                'Agency' => '',
                'Phone (A/C, No. Ext)' => '',
                'Policy Number' => '',
                'Today' => '',
                'Payment Plan' => '',
                'linesofbusiness' => '',
                'billingplan' => '',
                'paymentplan' => '',
                'natureofbusiness' => '',
                'interest' => '',
                'citulimit' => '',
                'fulltimeempl' => '',
                'parttimrempl' => '',
                'annualrevenue' => '',
                'occupiedarea' => '',
                'opentopublica' => '',
                'totalbuidinga' => '',
                'anyarealeasedtoother' => '',
                'additionalinterest' => '',
                'losehistory' => '',
                'parentcompany' => '',
                'prelationdescription' => '',
                'powne' => '',
                'BOWNED' => '',
                'AMOUNT' => '',
                'BOWNED' => '',
                'FORMALSAFETY' => '',
                'ANYEXPOSURETOFLAMMABLES' => '',
                'LINEOFBUSINESS' => '',
                'POLICYNUMBER' => '',
                'POLICYORCOVERAGE' => '',
                'anypastlosses' => '',
                'propertyinsurance' => '',
                'OCCURDATE' => '',
                'EXPLANATION' => '',
                'RESOLUTION' => '',
                'RESOLVEDATE' => '',
                'OCCURDATEF' => '',
                'EXPLANATIONF' => '',
                'RESOLUTIONF' => '',
                'RESOLVEDATEF' => '',
                'OCCURDATEJ' => '',
                'EXPLANATIONJ' => '',
                'RESOLUTIONJ' => '',
                'RESOLVEDATEJ' => '',
                'hasbusiness' => '',
                'anyforeignopersttons' => '',
                'doesapplicant' => '',
                'doesapplicantol' => '',
                'doesapplicantoo' => '',
                'occurancedateone' => '',
                'occurancedatetwo' => '',
                'occurancedatethree' => '',
                'lineone' => '',
                'linetwo' => '',
                'linethree' => '',
                'occurateclaimone' => '',
                'occurateclaimtwo' => '',
                'occurateclaimthree' => '',
                'dateofone' => '',
                'dateoftwo' => '',
                'dateofthree' => '',
                'amountpaidone' => '',
                'amountpaidtwo' => '',
                'amountpaidthree' => '',
                'amountresone' => '',
                'amountrestwo' => '',
                'amountresthree' => '',
                'subrogone' => '',
                'subrogtwo' => '',
                'subrogthree' => '',
                'claimopenone' => '',
                'claimopentwo' => '',
                'claimopenthree' => '',
                
            ];

        // Loop through fields to create table rows
        foreach ($fields as $key => $value) {
            $pdf->Cell(80, 10, $key, 1, 0, 'L');
            $pdf->Cell(100, 10, $value, 1, 1, 'L');
        }

    
        // Save the PDF file
        $pdfFilename = time() . '_form.pdf';
        $pdfPath = public_path('adminupload/') . $pdfFilename;
        $pdf->Output('F', $pdfPath);
    }

    if($file =  $request->hasFile('agreement_documents'))
    {
        $file = $request->file('agreement_documents') ;
        $destinationPath = storage_path().'/agreement_documents' ;
        if(!is_dir($destinationPath)){
            mkdir($destinationPath, 0755, TRUE);
        }
        $filename = $request->agreement_documents->getClientOriginalName();
        $file->move($destinationPath,$filename);
        $url = asset('storage/agreement_documents/'.$filename);
        $filname = "$url"; 
        $returnValue = DB::table('Agent_agreement')
                ->insert([
            'agreement_name' => $request->agreement_name,
            'agent_id' =>$request->agent_id,
            'agreement_documents'=>$filename,
            'file' => $pdfFilename,
            'type' => $request->typeagreement,
            'updated_at'=> date('y-m-d H:i:s'),
            'created_at'=> date('y-m-d H:i:s'),
        ]);   
    }else
    {
        $returnValue = DB::table('Agent_agreement')
                ->insert([
            'agreement_name' => $request->agreement_name,
            'agent_id' =>$request->agent_id,
            'file' => $pdfFilename,
            'type' => $request->typeagreement,
            'updated_at'=> date('y-m-d H:i:s'),
            'created_at'=> date('y-m-d H:i:s'),
        ]);
    }
    $redirect_link = 'Ganesh-Admin/agent/'.$request->agent_id.'/edit?tab=6&active=3';
    return redirect($redirect_link)->with('success', 'Agreement Added Successfully');
   
      
}

public function addAgreement1(Request $request) {


    if($file =  $request->hasFile('agreement_documents'))
    {
        $file = $request->file('agreement_documents') ;
        $destinationPath = storage_path().'/agreement_documents' ;
        if(!is_dir($destinationPath)){
            mkdir($destinationPath, 0755, TRUE);
        }
        $filename = $request->agreement_documents->getClientOriginalName();
        $file->move($destinationPath,$filename);
        $url = asset('storage/agreement_documents/'.$filename);
        $filname = "$url"; 
        $returnValue = DB::table('Agent_agreement')
                ->insert([
            'agreement_name' => $request->agreement_name,
             'agent_id' =>$request->agent_id,
            'agreement_documents'=>$filename,
            'updated_at'=> date('y-m-d H:i:s'),
            'created_at'=> date('y-m-d H:i:s'),
        ]);   
    }else
    {
        $returnValue = DB::table('Agent_agreement')
                ->insert([
            'agreement_name' => $request->agreement_name,
            'agent_id' =>$request->agent_id,
            'updated_at'=> date('y-m-d H:i:s'),
            'created_at'=> date('y-m-d H:i:s'),
        ]);
    }
    $redirect_link = 'customers/memberagent/'.$request->agent_id.'/edit?tab=6';
    return redirect($redirect_link)->with('success', 'Agreement Added Successfully');
   
      
}


public function addAgreement3(Request $request) {


    if($file =  $request->hasFile('agreement_documents'))
    {
        $file = $request->file('agreement_documents') ;
        $destinationPath = storage_path().'/agreement_documents' ;
        if(!is_dir($destinationPath)){
            mkdir($destinationPath, 0755, TRUE);
        }
        $filename = $request->agreement_documents->getClientOriginalName();
        $file->move($destinationPath,$filename);
        $url = asset('storage/agreement_documents/'.$filename);
        $filname = "$url"; 
        $returnValue = DB::table('Agent_agreement')
                ->insert([
            'agreement_name' => $request->agreement_name,
             'agent_id' =>$request->agent_id,
            'agreement_documents'=>$filename,
            'updated_at'=> date('y-m-d H:i:s'),
            'created_at'=> date('y-m-d H:i:s'),
        ]);   
    }else
    {
        $returnValue = DB::table('Agent_agreement')
                ->insert([
            'agreement_name' => $request->agreement_name,
            'agent_id' =>$request->agent_id,
            'updated_at'=> date('y-m-d H:i:s'),
            'created_at'=> date('y-m-d H:i:s'),
        ]);
    }
    $redirect_link = 'customers/memberagent/'.$request->agent_id.'/edit?tab=6&active=3';
    return redirect($redirect_link)->with('success', 'Agreement Added Successfully');       
    }

    public function updateagreement(Request $request) {

     $requestData = $request->all();
    if($file =  $request->hasFile('agreement_documents'))
    {
        $file = $request->file('agreement_documents') ;
        $destinationPath = storage_path().'/agreement_documents' ;
        if(!is_dir($destinationPath)){
            mkdir($destinationPath, 0755, TRUE);
        }
        $filename = $request->agreement_documents->getClientOriginalName();
        $file->move($destinationPath,$filename);
        $url = asset('storage/agreement_documents/'.$filename);
        $filname = "$url";        
        $editNoteData = [];
        $editNoteData['agreement_name'] = $requestData['agreement_name'];
        $editNoteData['agreement_documents'] = $filename;
         $editNoteData['updated_at'] =  date('y-m-d H:i:s');
         $update = DB::table('Agent_agreement')->where('id', $requestData['agrement_id'])->update($editNoteData);
       
    }else
    {
       $editNoteData = [];
        $editNoteData['agreement_name'] = $requestData['agreement_name'];
         $editNoteData['updated_at'] =  date('y-m-d H:i:s');
         $update = DB::table('Agent_agreement')->where('id', $requestData['agrement_id'])->update($editNoteData);
    }
    $redirect_link = 'Ganesh-Admin/agent/'.$request->agent_id.'/edit?tab=6&active=3';
    return redirect($redirect_link)->with('success', 'Agreement Updated Successfully');
   
      
}

    public function updateagreement1(Request $request) {

     $requestData = $request->all();
    if($file =  $request->hasFile('agreement_documents'))
    {
        $file = $request->file('agreement_documents') ;
        $destinationPath = storage_path().'/agreement_documents' ;
        if(!is_dir($destinationPath)){
            mkdir($destinationPath, 0755, TRUE);
        }
        $filename = $request->agreement_documents->getClientOriginalName();
        $file->move($destinationPath,$filename);
        $url = asset('storage/agreement_documents/'.$filename);
        $filname = "$url";        
        $editNoteData = [];
        $editNoteData['agreement_name'] = $requestData['agreement_name'];
        $editNoteData['agreement_documents'] = $filename;
         $editNoteData['updated_at'] =  date('y-m-d H:i:s');
         $update = DB::table('Agent_agreement')->where('id', $requestData['agrement_id'])->update($editNoteData);

    }else
    {
       $editNoteData = [];
        $editNoteData['agreement_name'] = $requestData['agreement_name'];
         $editNoteData['updated_at'] =  date('y-m-d H:i:s');
         $update = DB::table('Agent_agreement')->where('id', $requestData['agrement_id'])->update($editNoteData);
    }
    $redirect_link = 'customers/memberagent/'.$request->agent_id.'/edit?tab=6';
    return redirect($redirect_link)->with('success', 'Agreement Added Successfully');
     
    }

    public function updateagreement3(Request $request) {

    $requestData = $request->all();
   if($file =  $request->hasFile('agreement_documents'))
   {
       $file = $request->file('agreement_documents') ;
       $destinationPath = storage_path().'/agreement_documents' ;
       if(!is_dir($destinationPath)){
           mkdir($destinationPath, 0755, TRUE);
       }
       $filename = $request->agreement_documents->getClientOriginalName();
       $file->move($destinationPath,$filename);
       $url = asset('storage/agreement_documents/'.$filename);
       $filname = "$url";        
       $editNoteData = [];
       $editNoteData['agreement_name'] = $requestData['agreement_name'];
       $editNoteData['agreement_documents'] = $filename;
        $editNoteData['updated_at'] =  date('y-m-d H:i:s');
        $update = DB::table('Agent_agreement')->where('id', $requestData['agrement_id'])->update($editNoteData);


      
    }else
    {
        $editNoteData = [];
        $editNoteData['agreement_name'] = $requestData['agreement_name'];
            $editNoteData['updated_at'] =  date('y-m-d H:i:s');
            $update = DB::table('Agent_agreement')->where('id', $requestData['agrement_id'])->update($editNoteData);
    }
    $redirect_link = 'customers/memberagent/'.$request->agent_id.'/edit?tab=6&active=3';
    return redirect($redirect_link)->with('success', 'Agreement Added Successfully');
    
     
    }
    public function addeandoinsadd(Request $request) 
    {


        $returnValue = DB::table('e_and_o_ins')
                ->insert([
          
            
            'company_name' => $request->company_name,
            'coverage_amount' => $request->coverage_amount,
            'policy_start_date' => $request->policy_start_date,
            'policy_end_date' => $request->policy_end_date,
            'agent_id' => $request->agent_id,
            'updated_at'=> date('y-m-d H:i:s'),
            'created_at'=> date('y-m-d H:i:s'),
            
        ]);

      
        
        
        $redirect_link = 'Ganesh-Admin/agent/'.$request->agent_id.'/edit?tab=18';
            return redirect($redirect_link)->with('success', 'Agent Added Successfully');
    }
     public function editeandoinsedit(Request $request) 
    {
            $eandoins = DB::table('e_and_o_ins')->where('id',$request ->id)->first();

            return response()->json($eandoins);
       
    }
    public function updateeandoins(Request $request) 
    {

        $returnValue = DB::table('e_and_o_ins')->where('id',$request->id)
                ->update([
            'company_name' => $request->company_name,
            'coverage_amount' => $request->coverage_amount,
            'policy_start_date' => $request->policy_start_date,
            'policy_end_date' => $request->policy_end_date,
            'agent_id' => $request->agent_id,
            'updated_at'=> date('y-m-d H:i:s'),
        ]);
   

       

        $redirect_link = 'Ganesh-Admin/agent/'.$request->agent_id.'/edit?tab=18';
            return redirect($redirect_link)->with('success', 'Agent Update Successfully');
    }
     public function eandoinsdelete(Request $request,$id) 
    {
    
        
        DB::table('e_and_o_ins')->where('id',$id)->delete();

     $redirect_link = 'Ganesh-Admin/agent/'.$request->agent_id.'/edit?tab=18';
            return redirect($redirect_link)->with('success', 'Agent delete Successfully');

    }
    
    public function addagentliceadd(Request $request) 
    {

        $lastagent = DB::table('agents')->select('agent_id')->where('usertype','Agent')->orderby('id','DESC')->first();
        $subagent = DB::table('Agencyagent')->select('agency_id','agent_id')->where('agency_id',$request->agencyisredirect)->orderby('id','DESC')->first();

        $subagentid = DB::table('agents')->select('agent_id')->where('company_name',$request->agencycompayname)->orderby('id','DESC')->first();

        if(isset($subagent))
        {
            $agentid = $subagent->agent_id;

            if (preg_match('/\((\d+)\)$/', $agentid, $matches)) {
                $number = $matches[1]; // "02"
                $newNumber = str_pad(((int)$number + 1), strlen($number), '0', STR_PAD_LEFT); // "03"
                $agent_id = preg_replace('/\(\d+\)$/', "($newNumber)", $agentid); // Replace (02) with (03)
            }

        }else{
            $number = "01";
            $agent_id =  $subagentid->agent_id.'-'.'AG'.'-'.'('.$number.')';
        }

        $next_agent_suggestion = str_pad($agent_id, 4, '0', STR_PAD_LEFT);

        $returnValue = DB::table('Agencyagent')
                ->insert([
            'usertype'=>$request->types,
            'fname' => $request->fname,
            'mname' => $request->mname,
            'lname' => $request->lname,
            'address1' => $request->address1,
            'address2' => $request->basic_address2,
            'country' => $request->basic_country,
            'city' => $request->basic_city,
            'state' => $request->state,
            'zip' => $request->zip,
            'email' => $request->email,
            'telephone1' => $request->telephone1,
            'telephone_type1' => $request->telephone_type1,
            'ext1' => $request->ext1,
            'telephone2' => $request->telephone2,
            'telephone_type2' => $request->telephone_type2,
            'ext2' => $request->ext2,
            'fax' => $request->fax,
            'agent_id'=>$agent_id,
            'agency_id'=> $request->agencyisredirect,
        ]);

        $lastInsertedID =DB::getPdo()->lastInsertId();
        
        foreach ($request->agent as $key => $value) {
                $agentfile = null; 

                if (isset($value['agentfile']) && $value['agentfile'] != '') {
                    $filename = $value['agentfile']->getClientOriginalName();
                    $agentfile = time() . '_' . $filename;  
                    $value['agentfile']->move(public_path('agentfile'), $agentfile); 
                }
                $retur = DB::table('AgencyInsurancelicense')
                            ->insert([
                        'state' => $value['agentstate'],
                        'profession' => $value['position'],
                        'agentfile' => $agentfile,
                        'typeoflicense' => 'Agent',
                        'license' => $value['licensenumber'],
                        'duedate' => $value['explicensedate'],
                        'effectivedate' => $value['efflicensedate'],
                        'agent_id' =>$lastInsertedID,
                    ]); 
            }

        $redirect_link = 'Ganesh-Admin/agent/'.$request->agencyisredirect.'/edit?tab=9';
            return redirect($redirect_link)->with('success', 'Agent Added Successfully');
    }
    public function editagentliceedit(Request $request) 
    {

        $returnValue = DB::table('Agencyagent')->where('id',$request->editid)
                ->update([
            'usertype'=>'Agent',
            'fname' => $request->fname,
            'mname' => $request->mname,
            'lname' => $request->lname,
            'address1' => $request->address1,
            'address2' => $request->basic_address2,
            'country' => $request->basic_country,
            'city' => $request->basic_city,
            'state' => $request->state,
            'zip' => $request->zip,
            'email' => $request->email,
            'telephone1' => $request->telephone1,
            'telephone_type1' => $request->telephone_type1,
            'ext1' => $request->ext1,
            'telephone2' => $request->telephone2,
            'telephone_type2' => $request->telephone_type2,
            'ext2' => $request->ext2,
            'fax' => $request->fax,
        ]);

        DB::table('AgencyInsurancelicense')->where('agent_id',$request->editid)->delete();

        foreach ($request->agent as $key => $value) {
            $agentfile = null; 

            if (isset($value['agentfile']) && $value['agentfile'] != '') {
                $filename = $value['agentfile']->getClientOriginalName();
                $agentfile = time() . '_' . $filename;  
                $value['agentfile']->move(public_path('agentfile'), $agentfile); 
            }
            $retur = DB::table('AgencyInsurancelicense')
                        ->insert([
                    'state' => $value['agentstate'],
                    'profession' => $value['position'],
                    'agentfile' => $agentfile,
                    'typeoflicense' => 'Agent',
                    'license' => $value['licensenumber'],
                    'duedate' => $value['explicensedate'],
                    'effectivedate' => $value['efflicensedate'],
                    'agent_id' =>$request->editid,
                ]); 
        }

        $redirect_link = 'Ganesh-Admin/agent/'.$request->agencyisredirect.'/edit?tab=9';
            return redirect($redirect_link)->with('success', 'Agent Update Successfully');
    }

    public function insurancelidestroy(Request $request,$id) 
    {
    
        $getdata=DB::table('Insurancelicense')->where('id',$id)->first();
        DB::table('Insurancelicense')->where('id',$id)->delete();

      $redirect_link = 'Ganesh-Admin/agent/'.$getdata->agent_id.'/edit?tab=6&active=2';
      return redirect($redirect_link)->with('error', 'Insurance license delete Successfully');

    }
    public function insurancelidestroy2(Request $request,$id) {
    
        $getdata=DB::table('Insurancelicense')->where('id',$id)->first();
        DB::table('Insurancelicense')->where('id',$id)->delete();

      $redirect_link = 'customers/memberagent/'.$getdata->agent_id.'/edit?tab=6&active=2';
      return redirect($redirect_link)->with('error', 'Insurance license delete Successfully');

    }
    public function Agreementdestroy(Request $request,$id) {
    
        $getdata=DB::table('Agent_agreement')->where('id',$id)->first();
        DB::table('Agent_agreement')->where('id',$id)->delete();

      $redirect_link = 'Ganesh-Admin/agent/'.$getdata->agent_id.'/edit?tab=6&active=3';
      return redirect($redirect_link)->with('success', 'Agreement delete Successfully');

    }

    public function Agreementmemberdestroy(Request $request,$id) {
    
        $getdata=DB::table('Agent_agreement')->where('id',$id)->first();
        DB::table('Agent_agreement')->where('id',$id)->delete();

        $redirect_link = 'customers/memberagent/'.$getdata->agent_id.'/edit?tab=6&active=3';
      return redirect($redirect_link)->with('success', 'Agreement delete Successfully');

    }

    public function Agreementdestroy1(Request $request,$id) {
    
        $getdata=DB::table('Agent_agreement')->where('id',$id)->first();
        DB::table('Agent_agreement')->where('id',$id)->delete();

      $redirect_link = 'customers/memberagent/'.$getdata->agent_id.'/edit?tab=6';
      return redirect($redirect_link)->with('success', 'Agreement delete Successfully');

    }


    public function agentremovelice(Request $request,$id) {
    
        $getdata=DB::table('Insurancelicense')->where('id',$id)->first();
        DB::table('Insurancelicense')->where('id',$id)->delete();

      $redirect_link = 'Ganesh-Admin/agent/'.$getdata->agent_id.'/edit?tab=9';
      return redirect($redirect_link)->with('error', 'Insurance license delete Successfully');

    }


    public function addnotesrelated(Request $request) {
     //dd($request->all());
        $this->validate($request, [
            'notetype_user' => 'required',
            'notesrelatedcat' => 'required',
        ]);

        $notedate = date('Y-m-d',strtotime($request->notedate));
        $noteday = $request->noteday;
        $notetime = $request->notetime;
        $noteothername = $request->noteothername;
        $withwhomnote = $request->withwhomnote;
        $notetype_user = $request->notetype_user;

        if ($request->noteinsurancecompanyid != '') {
            $noteinsurancecompanyid = $request->noteinsurancecompanyid;
        } else {
            $noteinsurancecompanyid = null;
        }

        if ($request->noteemployeeuserid != '') {
            $noteemployeeuserid = $request->noteemployeeuserid;
        } else {
            $noteemployeeuserid = null;
        }


        if ($request->notecustomerid != '') {
            $notecustomerid = $request->notecustomerid;
        } else {
            $notecustomerid = null;
        }

        if ($request->noteagentagency != '') {
            $noteagentagency = $request->noteagentagency;
        } else {
            $noteagentagency = null;
        }

        if ($request->bankid != '') {
            $bankid = $request->bankid;
        } else {
            $bankid = null;
        }

        if ($request->notevendorid != '') {
            $notevendorid = $request->notevendorid;
        } else {
            $notevendorid = null;
        }

        if ($request->noteemployerid != '') {
            $noteemployerid = $request->noteemployerid;
        } else {
            $noteemployerid = null;
        }

        if ($request->noteotherid != '') {
            $noteotherid = $request->noteotherid;
        } else {
            $noteotherid = null;
        }
        
        $noterelated = $request->noterelated;
        $notesrelatedcat = $request->notesrelatedcat;
        $notes = $request->notes;

        $returnValue = DB::table('notes_sheet')
                ->insert([
            'creattiondate' => $notedate,
            'noteday' => $noteday,
            'notetime' => $notetime,
            'notetype_user' => $notetype_user,
            'noteinsurancecompanyid' => $noteinsurancecompanyid,
            'noteemployeeuserid' => $noteemployeeuserid,
            'notecustomerid' => $notecustomerid,
            'noteagentbrokerid' => $noteagentagency,
            'noterelated' => $noterelated,
            'notesrelatedcat' => $notesrelatedcat,
            'notes' => $notes,
            'bankid' => $bankid,
            'notevendorid' => $notevendorid,
            'noteemployerid' => $noteemployerid,
            'noteotherid' => $noteotherid,
            'withwhomnote' => $request->withwhomnote,
            'noteothername' => $request->noteothername,
            'created_by' =>'Admin',
        ]);

        if($request->notetype_user =="Bank"){
            $redirection='Ganesh-Admin/bank/'.$request->bankid.'/edit?tab=4&active=2';
            return redirect($redirection)->with('success', 'Note Added Successfully');
        }

        if($request->notetype_user =="Vendor"){
            $redirection='Ganesh-Admin/vendor/'.$request->notevendorid.'/edit?tab=4&active=2';
            return redirect($redirection)->with('success', 'Note Added Successfully');
        }

        if($request->notetype_user =="Employer"){
            $redirection='Ganesh-Admin/employer/'.$request->noteemployerid.'/edit?tab=4&active=2';
            return redirect($redirection)->with('success', 'Note Added Successfully');
        }

        if($request->notetype_user =="Other"){
            $redirection='Ganesh-Admin/residentialLendor/'.$request->noteotherid.'/edit?tab=4&active=2';
            return redirect($redirection)->with('success', 'Note Added Successfully');
        }

        if($notetype_user == 'EE-User')
        {
            $redirect_link = 'Ganesh-Admin/employee/'.$noteemployeeuserid.'/edit?tab=10&active=2';
        }
        else if($notetype_user == 'Insurance Company')
        {
            $redirect_link = 'Ganesh-Admin/insurance/'.$noteinsurancecompanyid.'/edit?tab=8&active=2';
        }
        else if($notetype_user == 'Member')
        {
            //edit?tab=9&active=2
            $redirect_link = 'Ganesh-Admin/customer/'.$notecustomerid.'/edit?tab=9&active=2';
        }
        else
        {
            $redirect_link = 'Ganesh-Admin/agent/'.$noteagentagency.'/edit?tab=8&active=2';
        }

        return redirect($redirect_link)->with('success', 'Note Added Successfully');
    }

    public function empaddnotesrelated(Request $request) {
        //dd($request->all());
           $this->validate($request, [
               'notetype_user' => 'required',
               'notesrelatedcat' => 'required',
           ]);
   
           $notedate = date('Y-m-d',strtotime($request->date));
           $noteday = $request->noteday;
           $notetime = $request->notetime;
           $noteothername = $request->noteothername;
           $withwhomnote = $request->withwhomnote;
           $notetype_user = $request->notetype_user;
   
           if ($request->noteinsurancecompanyid != '') {
               $noteinsurancecompanyid = $request->noteinsurancecompanyid;
           } else {
               $noteinsurancecompanyid = null;
           }
   
           if ($request->noteemployeeuserid != '') {
               $noteemployeeuserid = $request->noteemployeeuserid;
           } else {
               $noteemployeeuserid = null;
           }
   
   
           if ($request->notecustomerid != '') {
               $notecustomerid = $request->notecustomerid;
           } else {
               $notecustomerid = null;
           }
   
           if ($request->noteagentagency != '') {
               $noteagentagency = $request->noteagentagency;
           } else {
               $noteagentagency = null;
           }
   
           if ($request->bankid != '') {
               $bankid = $request->bankid;
           } else {
               $bankid = null;
           }
   
           if ($request->notevendorid != '') {
               $notevendorid = $request->notevendorid;
           } else {
               $notevendorid = null;
           }
   
           if ($request->noteemployerid != '') {
               $noteemployerid = $request->noteemployerid;
           } else {
               $noteemployerid = null;
           }
   
           if ($request->noteotherid != '') {
               $noteotherid = $request->noteotherid;
           } else {
               $noteotherid = null;
           }
           
           $noterelated = $request->noterelated;
           $notesrelatedcat = $request->notesrelatedcat;
           $notes = $request->notes;
   
           $returnValue = DB::table('notes_sheet')
                   ->insert([
               'creattiondate' => $notedate,
               'noteday' => $noteday,
               'notetime' => $notetime,
               'notetype_user' => $notetype_user,
               'noteinsurancecompanyid' => $noteinsurancecompanyid,
               'noteemployeeuserid' => $noteemployeeuserid,
               'notecustomerid' => $notecustomerid,
               'noteagentbrokerid' => $noteagentagency,
               'noterelated' => $noterelated,
               'notesrelatedcat' => $notesrelatedcat,
               'notes' => $notes,
               'bankid' => $bankid,
               'notevendorid' => $notevendorid,
               'noteemployerid' => $noteemployerid,
               'noteotherid' => $noteotherid,
               'withwhomnote' => $request->withwhomnote,
               'noteothername' => $request->noteothername,
               'created_by' =>'Admin',
           ]);
   
           if($request->notetype_user =="Bank"){
               $redirection='employee/empbank/'.$request->bankid.'/edit?tab=4&active=2';
               return redirect($redirection)->with('success', 'Note Added Successfully');
           }
   
           if($request->notetype_user =="Vendor"){
               $redirection='employee/empvendor/'.$request->notevendorid.'/edit?tab=4&active=2';
               return redirect($redirection)->with('success', 'Note Added Successfully');
           }
   
           if($request->notetype_user =="Employer"){
               $redirection='employee/employeremp/'.$request->noteemployerid.'/edit?tab=4&active=2';
               return redirect($redirection)->with('success', 'Note Added Successfully');
           }
   
           if($request->notetype_user =="Other"){
               $redirection='employee/empresidentialLendor/'.$request->noteotherid.'/edit?tab=4&active=2';
               return redirect($redirection)->with('success', 'Note Added Successfully');
           }
   
           if($notetype_user == 'EE-User')
           {
               $redirect_link = 'employee/employee/'.$noteemployeeuserid.'/edit?tab=10&active=2';
           }
           else if($notetype_user == 'Insurance Company')
           {
               $redirect_link = 'employee/insurance/'.$noteinsurancecompanyid.'/edit?tab=8&active=2';
           }
           else if($notetype_user == 'Member')
           {
               //edit?tab=9&active=2
               $redirect_link = 'employee/customer/'.$notecustomerid.'/edit?tab=9&active=2';
           }
           else
           {
               $redirect_link = 'employee/agent/'.$noteagentagency.'/edit?tab=8&active=2';
           }
   
           return redirect($redirect_link)->with('success', 'Note Added Successfully');
       }

    public function handleAjaxAction(Request $request)
    {
        // Set the flash message
        $message = $request->message; // Replace this with your desired message
        $request->session()->flash('success', $message);

        // Return a response, it can be an empty JSON response if you don't need any data.
        return response()->json([]);
    }


    public function relatednames(Request $request) {

        $relatedname=DB::table('relatednames')->where('relatednames','=',$request->newopt)->get()->count();
     

         $relatednames = DB::table('relatednames')->insert([
                'relatednames' => $request->newopt,
                'updated_at'   => now(),
                'created_at'   => now(),
            ]);   
            //return redirect()->back()->with('success', 'Record Updated Successfully');

            return response()->json(['status' => 'success']);
       
    }

    public function notesrelateds(Request $request) {
        //        echo"<pre>";print_r($request->all());die;
        //        $newopt2 = Input::get('newopt2');
        //$sign = Input::get('sign');
        if (DB::table('notesrelateds')->where('notesrelated', '=', $request->newopt2)->exists()) {
            //return response()->json(['status' => 'error']);
        } else {
            $notesrelated = DB::table('notesrelateds')->insert([
                'notesrelated' => $request->newopt2,
                'updated_at'   => now(),
                'created_at'   => now(),
            ]);
            //            $notesrelated = new Notesrelated;
            //            $notesrelated->notesrelated = $request->newopt2;
            //           // $notesrelated->sign = $sign;
            //            $notesrelated->save();
            if ($notesrelated) {
                return response()->json([
                            'status' => 'success',
                            'newopt2' => $request->newopt2]);
            } else {
                return response()->json([
                            'status' => 'error']);
            }
        }
    }

    public function removenotes(Request $request) {
        $id = $request->input('id');
        $notesrelated = DB::table('notesrelateds')->where('id', $id)->first();
        $related_to = $notesrelated->notesrelated;
        $checkifused = DB::table('notes_sheet')->where('noterelated',$related_to)->get();
        if(count($checkifused))
        {
            echo 'Can not delete. Related to already used!';
        }
        else
        {
            $student = DB::table('notesrelateds')->where('id', $id)->delete();
            return response()->json(['status' => 'success']);
        }
        
    }
      

    public function removerelateds(Request $request) {
        $id = $request->input('id');
        $relatedname = DB::table('relatednames')->where('id', $id)->first();
        $check = DB::table('conversation_sheet')->where('conrelatedname',$relatedname->relatednames)->get();
        if(count($check))
        {
            echo "Can not delete. Related to already used!";
        }
        else
        {
            $student = DB::table('relatednames')->where('id', $id)->delete();
            if ($student) {
                echo 'Data Deleted';
            }
        }        
    }

    public function search(Request $request) {
        $requestData = $request->all();
        $employees = DB::table("employees")
                ->select('id', 'type','company_name', 'fname', 'mname', 'lname', 'employee_id', 'telephone1', 'telephone_type1', 'telephone2', 'telephone_type2', 'email', 'ext1', 'ext2','status')
                ->where([['type', 'like', "%{$requestData['type']}%"], ['id', '=', $requestData['id']]]);
       
        $agents = DB::table("agents")
                ->select('id', 'usertype','company_name', 'fname', 'mname', 'lname', 'agent_id', 'basic_telephone1', 'basic_telephone_type1', 'basic_telephone2', 'basic_telephone_type2', 'basic_email', 'basic_ext1', 'basic_ext2','status')
                ->where([['usertype', 'like', "%{$requestData['type']}%"], ['id', '=', $requestData['id']]]);

        $insurance = DB::table("insurancecompany")
                ->select('id', 'type','company_name','insuranceid', 'mname', 'lname', 'company_name', 'telephone1', 'telephone_type1', 'telephone2', 'telephone_type2', 'email', 'ext1', 'ext2', 'itype')
                ->where([['type', 'like', "%{$requestData['type']}%"], ['insurancecompany.id', '=', $requestData['id']]]);
                
        if($requestData['type'] == 'Agent' || $requestData['type'] == 'Agency')
        {
            $final = DB::table("agents")
            ->select('id', 'usertype','company_name', 'fname', 'mname', 'lname', 'agent_id as unique_id', 'basic_telephone1', 'basic_telephone_type1', 'basic_telephone2', 'basic_telephone_type2', 'basic_email', 'basic_ext1', 'basic_ext2','status')
            ->where('id', $requestData['id'])->get();
        }
        else if($requestData['type'] == 'Bank')
        {
            $final = DB::table('bankmaster')
            ->select('id',"bankname",'routingnumber','contactnumber','bankwebsite')
            ->where('id', $requestData['id'])
            ->get();

            foreach($final as $data)
            {
                $data->type = "Bank";
            }
            
        }

        else if($requestData['type'] == 'Vendor')
        {
            $final = DB::table("employees")
                ->select('id', 'type','federal_id', 'firstName_1', 'middleName_1', 'lastName_1', 'business_types', 'telephone1', 'telephone_type1', 'telephone2', 'telephone_type2', 'email', 'ext1', 'ext2','status', 'business_name','entity')
                ->where([['type', 'like', "%{$requestData['type']}%"], ['id', '=', $requestData['id']]]) ->get();

            foreach($final as $data)
            {
                $data->type = "Vendor";
            }
        }
        else if($requestData['type'] == 'other')
        {
            $final = DB::table("admin_lender")
                ->select('id', 'type','name', 'lname', 'city', 'business_no', 'email', 'title', 'business_type', 'status')
                ->where([['type', 'like', "%{$requestData['type']}%"], ['id', '=', $requestData['id']]]) ->get();

            foreach($final as $data)
            {
                $data->type = "other";
            }
            
        }
        
        else
        {
            $final = DB::table("customers")
            ->select('id', 'type','company_name', 'fname', 'mname', 'lname', 'filename as unique_id', 'telephone1', 'telephone1type', 'businesstype', 'telephone2type', 'email', 'telephone1ext', 'telephone2ext','adminstatus')
            ->where([['type', 'like', "%{$requestData['type']}%"], ['id', '=', $requestData['id']]])
            ->union($employees)
            ->union($agents)
            ->union($insurance)
            ->get();
        }

        if($requestData['type'] == 'Commercial' || $requestData['type'] == 'Residential')
        {
            $final = DB::table("quote_admin")
                ->select('nametype','fname','lname','mname',"company_name",'insurance_type as type', 'id', 'business_name', 'email', 'quot_id as unique_id', 'cont_telephone_number1 as telephone1','cont_telephone_type1 as telephone1type','cont_telephone_ext1 as telephone1ext','cont_telephone_number2 as telephone2','cont_telephone_type2 as telephone2type','cont_telephone_ext2 as telephone2ext', 'client','residential','status')
                ->where('id', $requestData['id'])
                ->get();
        }

        $result = json_decode($final, true);

        if($requestData['type'] == 'Bank')
        {
            $result[0]['bankhtml'] = "<div class='col-md-12'><div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Bank Name</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['bankname']."' readonly></div>
            </div>
            <div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Routing Number</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['routingnumber']."' readonly></div>
            </div>
            <div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Contact Number</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['contactnumber']."' readonly></div>
            </div>
            <div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Website</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['bankwebsite']."' readonly></div>
            </div>
            </div>";
        }

        if($requestData['type'] == 'Vendor')
        {
            $result[0]['bankhtml'] = "<div class='col-md-12'><div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Vendor Name</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['business_name']."' readonly></div>
            </div>
            <div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Email</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['email']."' readonly></div>
            </div>
            <div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Entity</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['entity']."' readonly></div>
            </div>
            <div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Contact</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['telephone1']."' readonly></div>
            </div>
           
            </div>";
        }

        if($requestData['type'] == 'other')
        {
            $result[0]['bankhtml'] = "<div class='col-md-12'><div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Other Contact Name</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['name']."' readonly></div>
            </div>
            <div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Email</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['email']."' readonly></div>
            </div>
            <div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Business Type</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['business_type']."' readonly></div>
            </div>
            <div class='row form-group'>
            <label class='control-label col-md-3 text-left'>Contact</label>
            <div class='col-md-9'><input type='text' class='form-control' value='".$result[0]['business_no']."' readonly></div>
            </div>
           
            </div>";
        }

        return response()->json($result[0]);
    }

    public function autocomplete(Request $request) { 
        $keyword = $request->get('query');
        $search_types = $request->get('search_types');

        $employees = DB::table("employees")
                ->select("fname", 'id', 'type', 'email', 'telephone1', 'employee_id', 'lname', 'mname', 'country', 'state')
                ->where('fname', 'like', "%{$keyword}%")
                ->orwhere('email', 'like', "%{$keyword}%")
                ->orwhere('telephone1', 'like', "%{$keyword}%")
                ->orwhere('employee_id', 'like', "%{$keyword}%")
                ->orwhere('lname', 'like', "%{$keyword}%")
                ->orwhere('mname', 'like', "%{$keyword}%");

        $employer = DB::table("employees")
                ->select("firstName_1", 'id', 'type', 'email', 'telephone1', 'employee_id', 'lname', 'mname', 'country', 'state','federal_id')
                ->where('firstName_1', 'like', "%{$keyword}%")
                ->orwhere('email', 'like', "%{$keyword}%")
                ->orwhere('telephone1', 'like', "%{$keyword}%")
                ->orwhere('employee_id', 'like', "%{$keyword}%")
                ->orwhere('lname', 'like', "%{$keyword}%")
                ->orwhere('mname', 'like', "%{$keyword}%");

        $agents = DB::table("agents")
                    ->select("agents.id","agents.fname","agents.company_name","agents.id as agent_id", "agents.usertype","agents.basic_email","agents.basic_telephone1","agents.agent_id","agents.lname","agents.mname","agents.country","agents.state","Insurancelicense.license")
                    ->leftJoin("Insurancelicense","agents.id", "=","Insurancelicense.agent_id")
                    ->where('agents.fname', 'like', "%{$keyword}%")
                    ->orWhere('Insurancelicense.license', 'like', "%{$keyword}%")
                    ->orWhere('agents.company_name', 'like', "%{$keyword}%")
                    ->orWhere('agents.basic_email', 'like', "%{$keyword}%")
                    ->orWhere('agents.basic_telephone1', 'like', "%{$keyword}%")
                    ->orWhere('agents.agent_id', 'like', "%{$keyword}%")
                    ->orWhere('agents.lname', 'like', "%{$keyword}%")
                    ->orWhere('agents.mname', 'like', "%{$keyword}%");        

        $insurance = DB::table("insurancecompany")
                ->select('insuranceid as uniqueid', 'id', 'type', 'email', 'telephone1', 'company_name', 'lname', 'mname', 'country', 'state','website','itype')
                ->orwhere('email', 'like', "%{$keyword}%")
                ->orwhere('telephone1', 'like', "%{$keyword}%")
                ->orwhere('company_name', 'like', "%{$keyword}%")
                ->orwhere('lname', 'like', "%{$keyword}%")
                ->orwhere('website', 'like', "%{$keyword}%")
                ->orwhere('mname', 'like', "%{$keyword}%")
                ->orwhere('insuranceid', 'like', "%{$keyword}%");

        $quotes = DB::table("quote_admin")
                ->select("company_name",'insurance_type', 'id', 'business_name', 'email', 'quot_id', 'cont_telephone_number1', 'client','residential')
                ->where('fname', 'like', "%{$keyword}%")
                ->orwhere('email', 'like', "%{$keyword}%")
                ->orwhere('telephone1', 'like', "%{$keyword}%")
                ->orwhere('employee_id', 'like', "%{$keyword}%")
                ->orwhere('lname', 'like', "%{$keyword}%")
                ->orwhere('mname', 'like', "%{$keyword}%");

        
        
        if($search_types == 'Employee')
        {
            $final = DB::table("employees")
                ->select("fname as name", 'id', 'type', 'email', 'telephone1', 'employee_id as unique_id', 'lname', 'mname', 'country', 'state')
                ->where('fname', 'like', "%{$keyword}%")
                ->orwhere('email', 'like', "%{$keyword}%")
                ->orwhere('telephone1', 'like', "%{$keyword}%")
                ->orwhere('employee_id', 'like', "%{$keyword}%")
                ->orwhere('lname', 'like', "%{$keyword}%")
                ->orwhere('mname', 'like', "%{$keyword}%")
                ->get();
        }

        
        if ($search_types == 'Agent_Broker') {
            $final = DB::table("agents")
                ->select("agents.id","agents.fname as name","agents.company_name","agents.id as agent_id","agents.usertype as type","agents.basic_email","agents.basic_telephone1","agents.agent_id as unique_id","agents.lname","agents.mname","agents.country","agents.state","Insurancelicense.license")
                ->leftJoin("Insurancelicense", "agents.id", "=", "Insurancelicense.agent_id")
                ->where('agents.fname', 'like', "%{$keyword}%")
                ->orWhere('Insurancelicense.license', 'like', "%{$keyword}%")
                ->orWhere('agents.company_name', 'like', "%{$keyword}%")
                ->orWhere('agents.basic_email', 'like', "%{$keyword}%")
                ->orWhere('agents.basic_telephone1', 'like', "%{$keyword}%")
                ->orWhere('agents.agent_id', 'like', "%{$keyword}%")
                ->orWhere('agents.lname', 'like', "%{$keyword}%")
                ->orWhere('agents.mname', 'like', "%{$keyword}%")
                ->groupBy('agents.id')
                //->union($agents)
                ->get();
        }

        if($search_types == 'Insurance Company')
        {
            $final = DB::table("insurancecompany")
                    ->select('insuranceid as unique_id', 'id', 'type', 'email', 'telephone1', 'company_name as name', 'lname', 'mname', 'country', 'state','website','status','itype')
                    ->where('status','!=',2)
                    ->where('insuranceid', 'like', "%{$keyword}%")
                    ->orwhere('email', 'like', "%{$keyword}%")
                    ->orwhere('telephone1', 'like', "%{$keyword}%")
                    ->orwhere('company_name', 'like', "%{$keyword}%")
                    ->orwhere('lname', 'like', "%{$keyword}%")
                    ->orwhere('website', 'like', "%{$keyword}%")
                    ->orwhere('mname', 'like', "%{$keyword}%")
                    ->orwhere('insuranceid', 'like', "%{$keyword}%")                
                    ->get();

                   
           
        }

        if($search_types == 'Quote')
        {
            $final = DB::table("quote_admin")
                ->select("company_name",'nametype','fname','mname','lname','insurance_type as type', 'id', 'business_name', 'email', 'quot_id as unique_id', 'cont_telephone_number1', 'client','residential')
                ->where('company_name', 'like', "%{$keyword}%")
                ->orwhere('insurance_type', 'like', "%{$keyword}%")
                ->orwhere('email', 'like', "%{$keyword}%")
                ->orwhere('quot_id', 'like', "%{$keyword}%")
                ->orwhere('cont_telephone_number1', 'like', "%{$keyword}%")
                ->orwhere('residential', 'like', "%{$keyword}%")
                ->orwhere('client', 'like', "%{$keyword}%")
                ->get();
        }

        if($search_types == 'Bank')
        {
            $final = DB::table("bankmaster")
                ->select('id',"bankname",'routingnumber','contactnumber','bankwebsite')
                ->where('bankname', 'like', "%{$keyword}%")
                ->orwhere('routingnumber', 'like', "%{$keyword}%")
                ->orwhere('contactnumber', 'like', "%{$keyword}%")
                ->orwhere('bankwebsite', 'like', "%{$keyword}%")
                ->get();

                foreach($final as $data)
                {
                    $data->type = "Bank";
                }
        }    

        if($search_types == 'Vendor')
        {
            $final = DB::table("employees")
            ->select("business_name as name", 'id', 'type', 'email', 'telephone1', 'employee_id as unique_id', 'lname', 'mname', 'country', 'state', 'federal_id')
            ->where('business_name', 'like', "%{$keyword}%")
            ->orwhere('email', 'like', "%{$keyword}%")
            ->orwhere('telephone1', 'like', "%{$keyword}%")
            ->get();

                foreach($final as $datas)
                {
                    $datas->type = "Vendor";
                }
        }

        if($search_types == 'Other')
        {
            $final = DB::table("admin_lender")
            ->select('id', 'name','type', 'lname', 'city', 'business_no', 'email', 'title', 'business_type', 'status')
                ->where('name', 'like', "%{$keyword}%")
                ->orwhere('email', 'like', "%{$keyword}%")
                ->orwhere('business_no', 'like', "%{$keyword}%")->get();

                foreach($final as $datas)
                {
                    $datas->type = "other";
                }
        }
    
        if ($search_types == 'Member') {
            $final = DB::table("customers")
                ->select(
                    "id",
                    "type",
                    "email",
                    "telephone1",
                    "filename as unique_id",
                    "fname",
                    "mname",
                    "lname",
                    "country",
                    "state",
                    "company_name",
                    "businesstype", 
                    "business_name"
                )
                ->where('fname', 'like', "%{$keyword}%")
                ->orWhere('email', 'like', "%{$keyword}%")
                ->orWhere('telephone1', 'like', "%{$keyword}%")
                ->orWhere('filename', 'like', "%{$keyword}%")
                ->orWhere('lname', 'like', "%{$keyword}%")
                ->orWhere('mname', 'like', "%{$keyword}%")
                ->orWhere('company_name', 'like', "%{$keyword}%")
                ->orWhere('business_name', 'like', "%{$keyword}%")
                ->get();
        }


        $input = preg_quote($keyword, '~');
        $result = json_decode($final, true);

        return response()->json($result);
    }

    public function minusNotes(Request $request) {

        $notes_sheet=DB::table('notes_sheet')->get();
        $notesRelated1 = DB::table('notesrelateds')->get();
        return view('Mohan-BA-Admin.layouts.minus_notes_model')->with(['notesRelated1' => $notesRelated1,'notes_sheet'=>$notes_sheet]);
    }

    public function minusConversation(Request $request) {
        
        $conversation_sheet=DB::table('conversation_sheet')->get();
        $relatedNames1 = DB::table('relatednames')->get();
        return view('Mohan-BA-Admin.layouts.minus_conversation_model')->with(['relatedNames1' => $relatedNames1,'conversation_sheet'=>$conversation_sheet]);
    }
    public function updatearalatednamessheet(Request $request)
     {
        $requestData = $request->all();
        $editNoteData = [];
        $editNoteData['id'] = $requestData['id'];
        $editNoteData['relatednames'] = $requestData['name'];
         $update = DB::table('relatednames')->where('id', $editNoteData['id'])->update($editNoteData);
         $data = [];
         $data['message'] = 'Your Record Update Successfully';
         $data['data'] = $requestData['id'];
         return response()->json($data); 
    }
    public function updatearalatednamesnote(Request $request)
     {
        $requestData = $request->all();
        $editNoteData = [];
        $editNoteData['id'] = $requestData['id'];
        $editNoteData['notesrelated'] = $requestData['name'];
         $update = DB::table('notesrelateds')->where('id', $editNoteData['id'])->update($editNoteData);
         $data = [];
         $data['message'] = 'Your Record Update Successfully';
         $data['data'] = $requestData['id'];
         return response()->json($data); 
    }





    public function ajaxFetchNotifications()
    {
        $notifications = DB::table('notification')->where('notification_send_status',0)->get();
        $msg_count = DB::table('notification')->where('read_status',0)->where('table_name','message')->count();
        $taskall = DB::table('tasks')->orderBy('priority','desc')->count(); 
        $delete_read_notifications = DB::table('notification')->where('notification_send_status',1)->where('read_status',1)->delete();

        $data = array();
        $count_data = array();
        $final_data = array();
        foreach($notifications as $notification)
        {
            $data[] = array(
                'subject' => $notification->subject,
                'body' => $notification->message,
                'url' => $notification->url,
                'push_notification_count' => count($notifications)
            );
            $update_status = DB::table('notification')->where('id',$notification->id)->update(array('notification_send_status'=>1));
        }
        $total_count = $msg_count + $taskall;
        $count_data[] = array(
            'unseen_msg_notification' => $msg_count,
            'totalunseen_notification' => $total_count
        );
        $final_data = array_merge($data, $count_data);
        echo json_encode($final_data);
    }

    public function ajaxFetchNotification()
    {
        $notifications = DB::table('notification')->where('notification_send_status',0)->get();
        $msg_count = DB::table('notification')->where('read_status',0)->where('table_name','message')->count();
        $taskall = DB::table('tasks')->orderBy('priority','desc')->count(); 
        $delete_read_notifications = DB::table('notification')->where('notification_send_status',1)->where('read_status',1)->delete();

        $data = array();
        $count_data = array();
        $final_data = array();
        foreach($notifications as $notification)
        {
            $data[] = array(
                'subject' => $notification->subject,
                'body' => $notification->message,
                'url' => $notification->url,
                'push_notification_count' => count($notifications)
            );
            $update_status = DB::table('notification')->where('id',$notification->id)->update(array('notification_send_status'=>1));
        }
        $total_count = $msg_count + $taskall;
        $count_data[] = array(
            'unseen_msg_notification' => $msg_count,
            'totalunseen_notification' => $total_count
        );
        $final_data = array_merge($data, $count_data);
        echo json_encode($final_data);
    }

    public function statulist(Request $request)
{
    $dataall = $request->all();
    $allstate = DB::table('statemaster')->where('countrycode', $dataall['countcode'])->get();
    $alloption = [];

    foreach ($allstate as $value) {
        $selected = ($value->countrycode == "USA" && $value->code == "GA") ? 'selected' : '';
        $alloption[] = '<option value="' . $value->code . '" ' . $selected . '>' . $value->code . '</option>';
    }

    $flashArr = [
        'status' => 'success',
        'result' => $alloption
    ];
    return response()->json($flashArr);
}


    public function relatednamescus(Request $request) {
        //        $newopt = Input::get('newopt');
        //        $sign = Input::get('sign');
        if (DB::table('relatednames')->where('relatednames', '=', $request->newopt)->exists()) {
            // return response()->json(['status' => 'Already Exists!']);
        } else {
            // echo "uyes";exit;
            //            $relatednames = new Relatednames;
            //            $relatednames->relatednames = $newopt;
            //           // $relatednames->sign = $sign;
            //            $relatednames->save();
          
            $relatednames = DB::table('relatednames')->insert([
                    'relatednames' => $request->newopt,
                    'updated_at'   => now(),
                    'created_at'   => now(),
                ]);          
          
            return redirect()->back()->with('success', 'Record Updated Successfully');
        }
    }

    public function notrelatednamescus(Request $request) {
        //        echo"<pre>";print_r($request->all());die;
        //        $newopt2 = Input::get('newopt2');
        //$sign = Input::get('sign');
        if (DB::table('notesrelateds')->where('notesrelated', '=', $request->newopt2)->exists()) {
            //return response()->json(['status' => 'error']);
        } else {

           $notesrelated = DB::table('notesrelateds')->insert([
                    'notesrelated' => $request->newopt2,
                    'updated_at'   => now(),
                    'created_at'   => now(),
                ]);
            if ($notesrelated) {
                return response()->json([
                            'status' => 'success',
                            'newopt2' => $request->newopt2]);
            } else {
                return response()->json([
                            'status' => 'error']);
            }
        }
    }

    public function getwithwhom(Request $request)
    {
        $customerid = $request->id;
        $type = $request->type;
    
        // Check the type and fetch data accordingly
        if ($type == 'Member') {
            $withwhoms = DB::table('customers_detail')
                           ->where('customerid', $customerid)
                           ->get();
        } elseif ($type == 'Insurance Company') {
            $withwhoms = DB::table('ins_contact_info') 
                           ->where('ins_id', $customerid)
                           ->get();
        } else {
            $withwhoms = []; 
        }
    
        return response()->json([
            'withwhoms' => $withwhoms,
            'type'=> $type,
        ]);
    }

    public function getwithwhomnote(Request $request)
    {
        $customerid = $request->id;
        $type = $request->type;
    
        // Check the type and fetch data accordingly
        if ($type == 'Member') {
            $withwhoms = DB::table('customers_detail')
                           ->where('customerid', $customerid)
                           ->get();
        } elseif ($type == 'Insurance Company') {
            $withwhoms = DB::table('ins_contact_info') // Assuming 'insurance_details' is the table for insurance data
                           ->where('ins_id', $customerid)
                           ->get();
        } else {
            $withwhoms = []; // Return empty if no valid type is provided
        }
    
        return response()->json([
            'withwhoms' => $withwhoms,
            'type'=> $type,
        ]);
    }
    
    public function getwithwhomagent(Request $request)
    {
        $agent_id = $request->id;
        $type = $request->type;
    
        // Check the type and fetch data accordingly
        if ($type == 'Agent / Agency') {
            $withwhoms = DB::table('agent_contact_info')
                           ->where('agent_id', $agent_id)
                           ->get();
        } elseif ($type == 'Insurance Company') {
            $withwhoms = DB::table('ins_contact_info') // Assuming 'insurance_details' is the table for insurance data
                           ->where('ins_id', $agent_id)
                           ->get();
        } else {
            $withwhoms = []; // Return empty if no valid type is provided
        }
    
        return response()->json([
            'withwhoms' => $withwhoms,
            'type'=> $type,
        ]);
    }

    public function getwithwhomagentheader(Request $request)
{
    $agent_id = $request->id;
    $type = $request->type;
    if ($type == 'Agent/Agency') {
        $withwhoms = DB::table('agent_contact_info')
                       ->where('agent_id', $agent_id)
                       ->get();
      
    } elseif ($type == 'Insurance Company') {
        $withwhoms = DB::table('ins_contact_info') 
                       ->where('ins_id', $agent_id)
                       ->get();
    }
    elseif ($type == 'Member') {
           $withwhoms = DB::table('customers_detail')
                       ->where('customerid', $agent_id)
                       ->get();
    }
    elseif ($type == 'EE-User') {
        $withwhoms = []; 
    } 
    else {
        $withwhoms = []; 
    }

    return response()->json([
        'withwhoms' => $withwhoms,
        'type' => $type,
    ]);
}

public function getwithwhomagentheadernote(Request $request)
{
    $agent_id = $request->id;
    $type = $request->type;
    if ($type == 'Agent/Agency') {
        $withwhoms = DB::table('agent_contact_info')
                       ->where('agent_id', $agent_id)
                       ->get();
      
    } elseif ($type == 'Insurance Company') {
        $withwhoms = DB::table('ins_contact_info') 
                       ->where('ins_id', $agent_id)
                       ->get();
    }
    elseif ($type == 'Member') {
           $withwhoms = DB::table('customers_detail')
                       ->where('customerid', $agent_id)
                       ->get();
    }
    elseif ($type == 'EE-User') {
        $withwhoms = []; 
    } 
    else {
        $withwhoms = []; 
    }

    return response()->json([
        'withwhoms' => $withwhoms,
        'type' => $type,
    ]);
}


    public function getwithwhominsurance(Request $request)
    {
        $ins_id = $request->id;
        $type = $request->type;
    
        // Check the type and fetch data accordingly
        if ($type == 'Insurance Company') {
            $withwhoms = DB::table('ins_contact_info')
                           ->where('ins_id', $ins_id)
                           ->get();
        } elseif ($type == 'Insurance Company') {
            $withwhoms = DB::table('ins_contact_info') // Assuming 'insurance_details' is the table for insurance data
                           ->where('ins_id', $ins_id)
                           ->get();
        } else {
            $withwhoms = []; // Return empty if no valid type is provided
        }
    
        return response()->json([
            'withwhoms' => $withwhoms,
            'type'=> $type,
        ]);
    }

    
    public function getwithwhominsurancenote(Request $request)
    {
        $ins_id = $request->id;
        $type = $request->type;
    
        // Check the type and fetch data accordingly
        if ($type == 'Insurance Company') {
            $withwhoms = DB::table('ins_contact_info')
                           ->where('ins_id', $ins_id)
                           ->get();
        } elseif ($type == 'Insurance Company') {
            $withwhoms = DB::table('ins_contact_info') // Assuming 'insurance_details' is the table for insurance data
                           ->where('ins_id', $ins_id)
                           ->get();
        } else {
            $withwhoms = []; // Return empty if no valid type is provided
        }
    
        return response()->json([
            'withwhoms' => $withwhoms,
            'type'=> $type,
        ]);
    }

    public function getwithwhomemp(Request $request)
    {
        $ins_id = $request->id;
        $type = $request->type;
    
        // Check the type and fetch data accordingly
        if ($type == 'Insurance Company') {
            $withwhoms = DB::table('ins_contact_info')
                           ->where('ins_id', $ins_id)
                           ->get();
        } elseif ($type == 'Insurance Company') {
            $withwhoms = DB::table('ins_contact_info') // Assuming 'insurance_details' is the table for insurance data
                           ->where('ins_id', $ins_id)
                           ->get();
        } else {
            $withwhoms = []; // Return empty if no valid type is provided
        }
    
        return response()->json([
            'withwhoms' => $withwhoms,
            'type'=> $type,
        ]);
    }

    public function getwithwhomagentnote(Request $request)
    {
        $agent_id = $request->id;
        $type = $request->type;
    
        // Check the type and fetch data accordingly
        if ($type == 'Agent / Agency') {
            $withwhoms = DB::table('agent_contact_info')
                           ->where('agent_id', $agent_id)
                           ->get();

        } elseif ($type == 'Agent / Agency') {
            $withwhoms = DB::table('ins_contact_info') // Assuming 'insurance_details' is the table for insurance data
                           ->where('agent_id', $agent_id)
                           ->get();
        } else {
            $withwhoms = []; 
        }
    
        return response()->json([
            'withwhoms' => $withwhoms,
            'type'=> $type,
        ]);
    }

    
}
