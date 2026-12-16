<?php

namespace App\Http\Controllers\customerss;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\taxfederal;
use App\Models\Adminupload;
use Illuminate\Support\Facades\Auth;
use App\User;
use View;
use Validator;
use Redirect;
use Session;
use Illuminate\Support\Facades\DB;
use App\Models\agent_admin;
use App\Models\customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Input;
use App\Models\employee_admin;
use App\Models\insurance_admin;
use App\Models\bank;
use DateTime;


class CustomerDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->middleware('auth:customer');
    }

    public function index()
    {

        $adminEmployee = array();
        $adminEmployeeReview = array();
        $adminClient = [];
        $adminAgent = [];
        $adminInsurance = [];
        $employee_admin = employee_admin::get();
        $employee_review = DB::table('employee_review')->get();
        $customer_admin = customer::get()->where('id',Auth::user()->id)->where('status','1');
        $agent_admin = agent_admin::get()->where('status','1');
        $insurance_admin = insurance_admin::get();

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
                    $warning['regarding'] = 'Insurance License expiration';
                    $warning['resetdate'] = $Inicense->duedate;
                    $warning['typeoflicense'] = $Inicense->typeoflicense;
                    $warning['license'] = $Inicense->license;
                    array_push($adminInsurancelice['warning']['Insurancelicense'], $warning);
                    $set = false;
                } else if ($notify <= 10 && $set == true) {
                     //echo "10";
                     // echo "<br/>";
                    $warning['id'] = $Inicense->id;
                    $warning['admin_id'] = $Inicense->id;
                    $warning['name'] = $Inicense->profession;
                    $warning['regarding'] = 'Insurance License expiration';
                    $warning['resetdate'] = $Inicense->duedate;
                    $warning['typeoflicense'] = $Inicense->typeoflicense;
                    $warning['license'] = $Inicense->license;
                    array_push($adminInsurancelice['notification']['Insurancelicense'], $warning);
                    $set = false;
                } else if ($notify <= 30 && $set == true) {
                    // echo "30";
                     // echo "<br/>";
                    $warning['id'] = $Inicense->id;
                    $warning['admin_id'] = $Inicense->id;
                    $warning['name'] = $Inicense->profession;
                    $warning['regarding'] = 'Insurance License expiration';
                    $warning['resetdate'] = $Inicense->duedate;
                    $warning['typeoflicense'] = $Inicense->typeoflicense;
                    $warning['license'] = $Inicense->license;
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
        $quote_admin = DB::table('quote_admin')->count();
        $policy_admin = DB::table('insurance_policy')->whereNotNull('member_id')->count();
        $agent_agency_inquiry = DB::table('agents')->count();
        $customers = DB::table('customers')->count();
        $newemp = DB::table('employees')->where('type','=','Employee')->count();
        $newemp1 = DB::table('employees')->where('type', '=', 'User')->count();
        $insurancecompany1 = DB::table('insurancecompany')->where('type', '=', 'Insurance Company')->count();
        $insurancecompany2 = DB::table('insurancecompany')->where('type', '=', 'Insurance Company Broker')->count();
        $insurancecompany = DB::table('insurancecompany')->where('type', '=', 'Insurance Company Wholesaler')->count();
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
        return view('/customers/dashboard', compact(['agent_agency_inquiry','empfsc', 'taskall', 'insuranceCompany', 'notesRelated1', 'relatedNames1', 'notesRelated', 'listemployeeuser', 'relatedNames', 'adminupload23', 'adminupload2', 'adminProfile', 'adminEmployee','adminEmployeeReview', 'adminClient', 'adminAgent','adminInsurance', 'insurancecompany1', 'quote_admin', 'customers', 'taxfederal', 'newemp', 'newemp1', 'agent', 'agent1','message','adminInsurancelice','adminBusinesslicense','admin_licensebusinessandpro','policy_admin']));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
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

    public function removerelated(Request $request) {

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

    public function removenote(Request $request) {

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

            if ($student) {

                echo 'Data Deleted';

            }

        }
    }

    public function memberrelatedname(Request $request) {

        if (DB::table('relatednames')->where('relatednames', '=', $request->newopt)->exists()) {

        } else {

            $relatednames = DB::table('relatednames')->insert([
                    'relatednames' => $request->newopt,
                    'updated_at'   => date('Y-m-d H:i:s'),
                    'created_at'   => date('Y-m-d H:i:s'),
                ]);
            if ($relatednames) {

                return response()->json([

                            'status' => 'success',

                            'newopt' => $request->newopt]);

            } else {

                return response()->json([

                            'status' => 'error']);

            }

        }

    }

    public function notrelatednamescus(Request $request) {

        if (DB::table('notesrelateds')->where('notesrelated', '=', $request->newopt2)->exists()) {

        } else {

            $notesrelated = DB::table('notesrelateds')->insert([
                    'notesrelated' => $request->newopt2,
                    'updated_at'   => date('Y-m-d H:i:s'),
                    'created_at'   => date('Y-m-d H:i:s'),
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
}
