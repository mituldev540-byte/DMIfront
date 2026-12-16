<?php



namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;

use App\Models\insurance_admin;

use App\Models\Customer;

use App\Models\agent_admin;

use App\Models\Super;

use App\Http\Controllers\Controller;



use Illuminate\Support\Facades\Auth;

use Carbon\Carbon;

use Illuminate\Support\Facades\DB;





class EmployeeDashboardController extends Controller



{



    /**



     * Display a listing of the resource.



     *



     * @return \Illuminate\Http\Response



     */







    public function __construct()



    {



        $this->middleware('auth:employee');



    }



    



    public function index()



    {



        /* $id=Auth::user()->id;

        $adminEmployee = array();

        $adminEmployeeReview = array();

        $adminClient = [];

        $adminAgent = []; */

        $adminClient = [];

        $id = Auth::user()->id;

         $adminAgent = [

        'warning' => ['AgentLogin' => []],

        'notification' => ['AgentLogin' => []],

        'reminder' => ['AgentLogin' => []],

        ];

        /* $adminClient = [

            'warning' => ['ClientLogin' => []],

            'notification' => ['ClientLogin' => []],

            'reminder' => ['ClientLogin' => []],

        ]; */

        $adminEmployee = [

            'warning' => ['EmployeeLogin' => []],

            'notification' => ['EmployeeLogin' => []],

            'reminder' => ['EmployeeLogin' => []],

        ];

        $adminEmployeeReview = [

            'warning' => ['EmployeeReviewInfo' => []],

            'notification' => ['EmployeeReviewInfo' => []],

            'reminder' => ['EmployeeReviewInfo' => []],

        ];

        

        $adminInsurance = [];

        $employee_review = DB::table('employee_review')->get();

/*         $employees = DB::table('employee')->get();

 */        $insurance_admin = insurance_admin::get();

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

        

        $agent_admin = agent_admin::get();

        $taskcountnew = DB::table('tasks')->where('employeeid',$id)->where('checked',1)->count();



        $taskcount = DB::table('tasks')->where('employeeid',$id)->orWhere('sendby','=',$id)->count();



        $insurancecompany1 = DB::table('insurancecompany')->where('type', '=', 'Insurance Company')->count();



        $agent = DB::table('agents')->where('usertype', '=', 'Agent')->count();



        $listemployeeuser = DB::table('employees')->where('fname','!=','')->where('lname','!=','')->orderBy('fname', 'ASC')->get();

        $insuranceCompany = DB::table('insurancecompany')->get();

        $customers = DB::table('customers')->get();

        $agentBroker = DB::table('agents')->get();

        $customer_admin = Customer::get();

        $relatedNames = DB::table('relatednames')->get();



        $relatedNames1 = DB::table('relatednames')->get();



        $notesRelated = DB::table('notesrelateds')->get();



        $notesRelated1 = DB::table('notesrelateds')->get();



       



        $taskall = DB::table('tasks')->where('status', '!=',3)->where('checked', '=',0)->orderBy('created_at','desc')->get();



        $insurancecompany = DB::table('insurancecompany')->where('type', '=', 'Insurance Company Wholesaler')->count();



        $quote_admin = DB::table('quote_admin')->count();



        $member = DB::table('customers')->count();



        $agent1 = DB::table('agents')->where('usertype', '=', 'Broker')->count();



        $Insurancelicense = DB::table('Insurancelicense')->get();



        $Businesslicense = DB::table('agents')->where('status','1')->get();



        $empfsc= DB::table('employees')->where('fname','!=','')->get();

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



        $adminAgent['warning']['AgentLogin']=array();

        $adminAgent['notification']['AgentLogin']=array();

        $adminAgent['reminder']['AgentLogin']=array();





        $adminClient['warning']['ClientLogin']=array();

        $adminClient['notification']['ClientLogin']=array();

        $adminClient['reminder']['ClientLogin']=array();



        $adminEmployee['warning']['EmployeeLogin']=array();

        $adminEmployee['notification']['EmployeeLogin']=array();

        $adminEmployee['reminder']['EmployeeLogin']=array();



        $adminEmployeeReview['warning']['EmployeeReviewInfo']=array();

        $adminEmployeeReview['notification']['EmployeeReviewInfo']=array();

        $adminEmployeeReview['reminder']['EmployeeReviewInfo']=array();



        $adminInsurance['warning']['InsuranceLogin']=array();

        $adminInsurance['notification']['InsuranceLogin']=array();

        $adminInsurance['reminder']['InsuranceLogin']=array();

        if(empty(Auth::user()->reset_date)){

            $NewDate=Date('m-d-Y', strtotime('+90 days'));

            $notify = $this->get_date($NewDate);



        }

        else{

            $notify = $this->get_date1(Auth::user()->reset_date);

        }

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

        $licenses = $admin_license->merge($admin_licenseProfessional);



        foreach ($licenses as $businesslicde) {

            if ($businesslicde) {

                if (!empty($businesslicde->bus_license_exp_date)) {

                    $date2 = strtotime($businesslicde->bus_license_exp_date);

                    $diff = $date2 - $date1; // Difference in seconds

                    $notify = floor($diff / (60 * 60 * 24)); // Convert to days

                    $expYear = date('Y', $date2);

        

                   

        

                    // Handle notifications based on the notify days

                    if (isset($businesslicde) && method_exists($this, 'createWarningArray')) {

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

        }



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

       

         /* foreach ($customer_admin as $customer) {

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

        } */ 

       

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

        

        foreach ($agent_admin as $agentdes) {

            // Check if the reset date is empty

            if (empty($agentdes->resetdate)) {

                $newDate = date('m-d-Y', strtotime('+90 days'));

                $notify = $this->get_date($newDate);

            } else {

                $notify = $this->get_date1($agentdes->resetdate);

            }

                $set = true;

        

            if ($notify <= 2 && $set) {

                $warning = [

                    'id' => $agentdes->id,

                    'admin_id' => $agentdes->agent_id,

                    'name' => trim($agentdes->fname . ' ' . $agentdes->mname . ' ' . $agentdes->lname),

                    'regarding' => 'Agent / Broker Login Password Reset',

                    'resetdate' => $agentdes->resetdate,

                ];

                array_push($adminAgent['warning']['AgentLogin'], $warning);

                $set = false; 

            } elseif ($notify <= 10 && $set) {

                $notification = [

                    'id' => $agentdes->agent_id,

                    'admin_id' => 'Admin',

                    'name' => trim($agentdes->fname . ' ' . $agentdes->mname . ' ' . $agentdes->lname),

                    'regarding' => 'Agent / Broker Login Password Reset',

                    'resetdate' => $agentdes->resetdate,

                ];

                array_push($adminAgent['notification']['AgentLogin'], $notification);

                $set = false; 

            } elseif ($notify <= 30 && $set) {

                $reminder = [

                    'id' => $agentdes->agent_id,

                    'admin_id' => 'Admin',

                    'name' => trim($agentdes->fname . ' ' . $agentdes->mname . ' ' . $agentdes->lname),

                    'regarding' => 'Agent / Broker Login Password Reset',

                    'resetdate' => $agentdes->resetdate,

                ];

                array_push($adminAgent['reminder']['AgentLogin'], $reminder);

            }

        }



        foreach ($listemployeeuser as $agentdes) {

            // Check if the reset date is empty

            if (empty($agentdes->resetdate)) {

                $newDate = date('m-d-Y', strtotime('+90 days'));

                $notify = $this->get_date($newDate);

            } else {

                $notify = $this->get_date1($agentdes->resetdate);

            }

                $set = true;

        

            if ($notify <= 2 && $set) {

                $warning = [

                    'id' => $agentdes->id,

                    'employee_id' => $agentdes->employee_id,

                    'name' => trim($agentdes->fname . ' ' . $agentdes->mname . ' ' . $agentdes->lname),

                    'regarding' => 'Agent / Broker Login Password Reset',

                    'resetdate' => $agentdes->resetdate,

                ];

                array_push($adminEmployee['warning']['EmployeeLogin'], $warning);

                $set = false; 

            } elseif ($notify <= 10 && $set) {

                $notification = [

                    'id' => $agentdes->employee_id,

                    'employee_id' => 'Admin',

                    'name' => trim($agentdes->fname . ' ' . $agentdes->mname . ' ' . $agentdes->lname),

                    'regarding' => 'Agent / Broker Login Password Reset',

                    'resetdate' => $agentdes->resetdate,

                ];

                array_push($adminEmployee['notification']['EmployeeLogin'], $notification);

                $set = false; 

            } elseif ($notify <= 30 && $set) {

                $reminder = [

                    'id' => $agentdes->employee_id,

                    'employee_id' => 'Admin',

                    'name' => trim($agentdes->fname . ' ' . $agentdes->mname . ' ' . $agentdes->lname),

                    'regarding' => 'EE / User Login Password',

                    'resetdate' => $agentdes->resetdate,

                ];

                array_push($adminEmployee['reminder']['EmployeeLogin'], $reminder);

            }

        }



        $message = DB::table('messages')->where('status', '=', 'New')->where('message_from','!=','Admin')->count();



        $monday = date('Y-m-d', strtotime('Monday this week'));



        $friday = date('Y-m-d', strtotime('Friday this week'));



        $current_time = Carbon::now()->toDateTimeString();



        $del = DB::Table('empschedules')->whereBetween('emp_in_date', [$monday, $friday])->where('employee_id', '=', $id)->where('emp_in_date', '=', date('Y-m-d'))->selectRaw('emp_in,emp_out,launch_out,launch_in,launch_out_second,launch_in_second')->first();



        if (empty($del->emp_in)) {



            $currenttime = "0.0";



        } else {



            $actual_start_at = Carbon::parse($del->emp_in);



            $actual_end_at = Carbon::parse($current_time);



            $launch_in = Carbon::parse($del->launch_in);



            $launch_out = Carbon::parse($del->launch_out);



            $min = $launch_out->diffInMinutes($launch_in, true);



            $mins = $actual_end_at->diffInMinutes($actual_start_at, true);



            if (empty($out)) {



                $currenttime = (($mins / 60) - ($min / 60));



            } else {



                $currenttime = "0.0";



            }



        }



        $super = Super::All();



        $emp22 = DB::table('employees')->select('employees.super', 'employees.firstName_1', 'employees.middleName_1', 'employees.lastName_1', 'employees.id', 'super.username')



        ->leftJoin('super', function ($join) {



            $join->on('employees.id', '=', 'super.username');



        });



        $decimal1 = DB::table('empschedules')
            ->whereBetween('emp_in_date', [$monday, $friday])
            ->where('employee_id', '=', $id)
            ->whereNotNull('emp_out')
            ->selectRaw('
                TIMEDIFF(emp_out, emp_in) as total,
                TIMEDIFF(launch_out, launch_in) as breaktime,
                TIMEDIFF(launch_out_second, launch_in_second) as breaktime1,
                emp_out,
                launch_in,
                launch_out,
                emp_in,
                launch_out_second,
                launch_in_second
            ')
            ->get();

        

        return view('/employee/employeedashboard', compact(['super','emp22','del','decimal1','taskall','empfsc','notesRelated1','relatedNames1','notesRelated','listemployeeuser','relatedNames','taskcount','taskcountnew','insurancecompany1','agent','quote_admin','member','insurancecompany','agent1','insuranceCompany','customers','agentBroker','adminProfile','adminAgent','adminClient','adminEmployee','adminEmployeeReview','adminInsurance','message','adminBusinesslicense','adminInsurancelice','admin_licensebusinessandpro']));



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



    public function get_date($reset_date) {



        $reset_date = explode("-", $reset_date);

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



    



    



      public function addcoversationsheets(Request $request)



    {



        // echo "<pre>";



        // print_r($_REQUEST);die;



        



        $this->validate($request,[



            'type_user' =>'required',



            'conrelatedname' =>'required',



        ]);



                



    



        $date=$request->date;



        $day=$request->day;



        $time=$request->time;



        $type_user=$request->type_user;



        // if($request->clientid!='')



        // {



        //     $clientid=$request->clientid;    



        // }



        // else



        // {



        //     $clientid='';    



        // }



        



        if($request->employeeuserid!='')



        {



            $employeeuserid=$request->employeeuserid;    



        }



        else



        {



            $employeeuserid='';    



        }



        if($request->insurancecompanyid!='')



        {



            $insurancecompanyid=$request->insurancecompanyid;    



        }



        else



        {



            $insurancecompanyid='';    



        }



        if($request->customerid!='')



        {



            $customerid=$request->customerid;    



        }



        else



        {



            $customerid='';    



        }



        



        if($request->agentbrokerid!='')



        {



            $agentbrokerid=$request->agentbrokerid;    



        }



        else



        {



            $agentbrokerid='';    



        }



        



        $conrelatedname=$request->conrelatedname;



        $condescription=$request->condescription;



        $connotes=$request->connotes;





        $returnValue = DB::table('conversation_sheet')



        ->insert([ 



                   'creattiondate' => $date,



                   'day' => $day,



                   'time' =>$time,



                   'type_user' =>$type_user,



                   //'clientid' =>$clientid,



                   'employeeuserid' =>$employeeuserid,



                   'customerid' =>$customerid,



                    'agentbrokerid' =>$agentbrokerid,

                    'insurancecompanyid'=>$insurancecompanyid,



                   //'otherid' =>$otherid,



                   'conrelatedname' =>$conrelatedname,



                   'condescription' =>$condescription,



                   'connotes' =>$connotes,



                 



            ]);     



       



        



        return redirect()->back()->with('success','Record Added Successfully');



    }



    



    public function addnotesrelateds(Request $request)



    {



        // echo "<pre>";



        // print_r($_REQUEST);die;



        



        $this->validate($request,[



            'notetype_user' =>'required',



            'notesrelatedcat' =>'required',



        ]);



                



    



        $notedate=$request->notedate;



        $noteday=$request->noteday;



        $notetime=$request->notetime;



        $notetype_user=$request->notetype_user;



        if($request->noteclientid!='')



        {



            $noteclientid=$request->noteclientid;    



        }



        else



        {



            $noteclientid=null;    



        }







        if ($request->noteinsurancecompanyid != '') {



            $noteinsurancecompanyid = $request->noteinsurancecompanyid;



        } else {



            $noteinsurancecompanyid = null;



        }



        



        if($request->noteemployeeuserid!='')



        {



            $noteemployeeuserid=$request->noteemployeeuserid;    



        }



        else



        {



            $noteemployeeuserid=null;    



        }



        



        if($request->notevendorid!='')



        {



            $notevendorid=$request->notevendorid;    



        }



        else



        {



            $notevendorid=null;    



        }



        



        if($request->noteotherid!='')



        {



            $noteotherid=$request->noteotherid;    



        }



        else



        {



            $noteotherid=null;    



        }



        



        $noterelated=$request->noterelated;



        $notesrelatedcat=$request->notesrelatedcat;



        $notes=$request->notes;



        



        $returnValue = DB::table('notes_sheet')



        ->insert([ 



                   'creattiondate' => $notedate,



                   'noteday' => $noteday,



                   'notetime' =>$notetime,



                   'notetype_user' =>$notetype_user,



                   //'noteclientid' =>$noteclientid,



                   'noteemployeeuserid' =>$noteemployeeuserid,



                   'noteinsurancecompanyid' =>$noteinsurancecompanyid,



                   //'notevendorid' =>$notevendorid,



                   //'noteotherid' =>$noteotherid,



                   'noterelated' =>$noterelated,



                   'notesrelatedcat' =>$notesrelatedcat,



                   'notes' =>$notes,



                 



            ]);     



       



        



        return redirect()->back()->with('success','Record Added Successfully');



    }



    



    public function relatednamesemp(Request $request) {



        if (DB::table('relatednames')->where('relatednames', '=', $request->newopt)->exists()) {



        } else {



           $relatednames = DB::table('relatednames')->insert([

                    'relatednames' => $request->newopt,

                    'updated_at'   => date('y-m-d H:i:s'),

                    'created_at'   => date('y-m-d H:i:s'),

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







    public function minusNotes(Request $request) {



        $notes_sheet=DB::table('notes_sheet')->get();

        $notesRelated1 = DB::table('notesrelateds')->get();



        return view('employee.employeelayouts.minus_notes_model')->with(['notesRelated1' => $notesRelated1,'notes_sheet'=>$notes_sheet]);



       

    }

    public function empupdatearalatednamessheet(Request $request)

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



    

    public function empupdatearalatednamesnote(Request $request)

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



    public function minusConversation(Request $request) {

        





         $conversation_sheet=DB::table('conversation_sheet')->get();

        $relatedNames1 = DB::table('relatednames')->get();

     

        return view('employee.employeelayouts.minus_conversation_model')->with(['relatedNames1' => $relatedNames1,'conversation_sheet'=>$conversation_sheet]);



    }











    public function notesrelateds(Request $request) {

        //echo"<pre>";print_r($request->all());die;

        if (DB::table('notesrelateds')->where('notesrelated', '=', $request->newopt2)->exists()) {



        } else {



            $notesrelated = DB::table('notesrelateds')->insert([

                        'notesrelated' => $request->newopt2,

                        'updated_at'   => date('y-m-d H:i:s'),

                        'created_at'   => date('y-m-d H:i:s'),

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



            if ($student) {



                echo 'Data Deleted';



            }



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



    public function handleAjaxAction(Request $request)



    {



        // Set the flash message



        $message = $request->message; // Replace this with your desired message



        $request->session()->flash('success', $message);







        // Return a response, it can be an empty JSON response if you don't need any data.



        return response()->json([]);



    }



    public function insertstartrecord(Request $request)

{

    /* dd($request->all());

    exit(); */

    $recordId = $request->input('recordId');

    $startTime = $request->input('startTime');  // The current date and time

    $user_id = Auth::user()->id;;

    $formattedDate = Carbon::createFromFormat('d/m/Y, H:i:s', $startTime)->format('m/d/Y');



    DB::table('todays_work')->insert([

        'start_time' => $startTime,

        'time' => $formattedDate,

        'status' => 1,  

        'emp_id' => $user_id,  

        'clientid' => $request->Clientid,

        'type' => $request->Types,

        'subject' => $request->Subject,

        'todaywork_id' => $recordId  

    ]);



    if ($request->Type == 'Rules') {

        DB::table('rules')->where('id', $request->Id)->update(['top' => 'a']);

    } else if ($request->Type == 'Task') {

        DB::table('tasks')->where('id', $request->Id)->update(['top' => 'a']);

    } else if ($request->Type == 'Mywork') {

        DB::table('appointment')->where('id', $request->Id)->update(['top' => 'a']);

    }



    return response()->json(['success' => true, 'message' => 'Record started successfully']);

}



public function getstartrecord(Request $request)

{

   /*  dd($request->all());

    all(); */

    $user_id = $request->input('user_id');

    $status = $request->input('status'); 



    $record = DB::table('todays_work')->where('status',$status)->where('emp_id',$user_id)->first();

    //dd($record);



    return response()->json($record);

}



public function insertendrecord(Request $request)

{

    /* dd($request->all());

    exit(); */

    // Capture the record ID, start time, and user ID from the request

    $recordId = $request->input('recordId');

    $endTime = $request->input('endTime');  // The current date and time

    $user_id = Auth::user()->id;



    $record = DB::table('todays_work')->where('todaywork_id',$recordId)->where('status',1)->where('emp_id', $user_id)->first();

    $start_time = $record->start_time;



    $startDateTime = \DateTime::createFromFormat('d/m/Y, H:i:s', $start_time);

    $endDateTime = \DateTime::createFromFormat('d/m/Y, H:i:s', $endTime);



    $interval = $startDateTime->diff($endDateTime);

    $totalTime = $interval->h . ' hours ' . $interval->i . ' minutes ' . $interval->s . ' seconds';

    $totalMinutes = ($interval->h * 60) + $interval->i;

    $totalTimemin = str_pad($totalMinutes, 2, '0', STR_PAD_LEFT) . ':' . str_pad($interval->s, 2, '0', STR_PAD_LEFT);



    



    DB::table('todays_work')->where('todaywork_id',$recordId)->where('status',1)->where('emp_id', $user_id)

                            ->update([

                                    'end_time' => $endTime,

                                    'status' => 0,  

                                    'total_time' =>$totalTime,

                                    'totaltime' => $totalTimemin,

                                    'work_status' => $request->workstatus,

                                    'reason' => $request->addreason,

                                    'note' => $request->workholdnote,

                                    'clientid' => $request->ClientId,

                                    'type' => $request->type,

                                    'subject' => $request->subject,

                                    ]);



    if($request->discussionwith == "Agent/Agency"){



        if (!empty($request->agentwithwhoms)) {

            foreach ($request->agentwithwhoms as $agentwithwhom) {





            DB::table('tasks')->insert([

                'insurance_company' => $request->ClientId,

                'whone' => 'Agent / Agency',

                'othername' => $agentwithwhom,

                'status' => '1',

                'priority' => 'Regular',

                'title' => $request->type,

                //'admin_id' => $user_id,

                'employeeid' => $user_id,

                'sendby' => $user_id,

                'content' => $request->subject,

                'etime' => $request->time,

                'duedate'=> date('m-d-Y', strtotime($request->date)),

            ]);



            }

        }

    }



    if($request->discussionwith == "Insurance Company"){



        if (!empty($request->clientwithwhoms)) {

            foreach ($request->clientwithwhoms as $clientwithwhom) {





            DB::table('tasks')->insert([

                'insurance_company' => $request->ClientId,

                'whone' => 'Agent / Agency',

                'othername' => $clientwithwhom,

                'status' => '1',

                'priority' => 'Regular',

                'title' => $request->type,

                //'admin_id' => $user_id,

                'employeeid' => $user_id,

                'sendby' => $user_id,

                'content' => $request->subject,

                'etime' => $request->time,

                'duedate'=> date('m-d-Y', strtotime($request->date))

            ]);



            }

        }

    }



    if($request->discussionwith == "Member"){



        if (!empty($request->memberwithwhoms)) {

            foreach ($request->memberwithwhoms as $memberwithwhom) {



            DB::table('tasks')->insert([

                'insurance_company' => $request->ClientId,

                'whone' => 'Agent / Agency',

                'othername' => $memberwithwhom,

                'status' => '1',

                'priority' => 'Regular',

                'title' => $request->type,

                //'admin_id' => $user_id,

                'employeeid' => $user_id,

                'sendby' => $user_id,

                'content' => $request->subject,

                'etime' => $request->time,

                'duedate'=> date('m-d-Y', strtotime($request->date))

            ]);



            }

        }

    }



    if($request->discussionwith == "Supervisor"){



        $supervisorName = trim(explode('(', $request->superwithwhom)[0]);



        $emp = DB::table('employees')->where('firstName_1', $supervisorName)->first();



    

        DB::table('appointment')->insert([

            'client_id_no' => $request->ClientId,

            'priority' => 'Regular',

            'client_type' => 'member',

            'receivedate' => $request->date,

            'services' => $request->subject,

            'employee' => $emp->employee_id,

            'due_date'=> date('Y-m-d H:i:s', strtotime($request->date)),

        ]);



        DB::table('tasks')->insert([

            'client' => $request->ClientId,

            'whone' => 'Client',

            'status' => '1',

            'priority' => 'Regular',

            'title' => $request->type,

            'admin_id' => $user_id,

            'employeeid' => $emp->id,

            'content' => $request->subject,

            'etime' => $request->time,

            'sendby' => $user_id,

            'duedate'=> date('M-d-Y', strtotime($request->date)),



            

        ]);



    }



    if($request->discussionwith == "Employee"){



        if (!empty($request->empwithwhoms)) {

            foreach ($request->empwithwhoms as $empwithwhom) {



            $empwithwhoms = explode(' ', trim($empwithwhom))[0];



            $emp = DB::table('employees')->where('fname', $empwithwhoms)->first();

           //$user = DB::table('users')->where('id', Auth::id())->first();





        

            DB::table('appointment')->insert([

                'client_id_no' => $request->ClientId,

                'regard_short' => 'Account Service',

                'priority' => 'Regular',

                'client_type' => 'Employee',

                'receivedate' => $request->date,

                'details' => $request->subject,

                'client_id' => $emp->employee_id,

                'appointment_by' => 'employee',

                'appo_with' => $emp->id,

                'enddate'=> date('Y-m-d H:i:s', strtotime($request->date)),

            ]);



            DB::table('tasks')->insert([

                'insurance_company' => $request->ClientId,

                'whone' => 'Employee',

                'status' => '1',

                'priority' => 'Regular',

                'title' => $request->type,

                //'admin_id' => $user_id,

                'employeeid' => $emp->id,

                'content' => $request->subject,

                'etime' => $request->time,

                'sendby' => $user_id,

                'duedate'=> date('m-d-Y', strtotime($request->date)),

               

            ]);



            }

        }

    }

    



    if($request->workstatus == "Ready for Cheked"){

        dd($request->workstatus);

        $bank = DB::table('tbl_requirements')->where('client_id',$request->ClientId)->where('requirement_enddate',date('Y-m-d', strtotime($request->date)))->where('requirement_banktype',$request->subject)->where('account_no',$request->no)->first();

        

        $id = $bank->id;

        

        if(isset($id)){

        DB::table('client_worknew')->where('typeid',$id)->delete();

        DB::table('mywork')->where('typeid',$id)->delete();

        $emp = DB::table('clientservices')->where('clientid',$request->ClientId)->first();

        $name = DB::table('employees')->where('id',$emp->employee_id)->first();

        $team = DB::table('teams')->where('id',$name->team)->first();



        $allpdfdetails=DB::table('tbl_requirements')->where('id', $id)->first();

        $commonregisters = DB::table('commonregisters')->where('id', $request->ClientId)->first();

        $stateuploaddeta = DB::table('tbl_requirements_statement_upload')->where('requirements_id', $allpdfdetails->id)->orderby('id','desc')->first();



        $logo = s3_public_url('dashboard/images/fsc_logo.png');

        $pdfContent = "

                <img src='$logo' alt='Logo' style='text-align: center;display: block; margin: 0 auto;width:120px;margin-left:300px;margin-top:-30px;'>

                <div style='text-align: center; max-width: 500px; margin: 0 auto;margin-top:50px;'>

                    <div class='text-left pdfTitle'>

                    <h1>Statement Work Sheet </h1><br>

                        

                    </div>

                    <h4>Step-1(Receive Statement)</h4>

                    <div class='pdfinfo'>

                        <table style='border-spacing: 0;border-collapse: collapse;width:100%;'>

                            <tr style='background: #ddd5;'>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>Client ID :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> ".$commonregisters->filename." </span></td>

                            </tr>

                            <tr>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>Client Name :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> ".$commonregisters->company_name." </span></td>

                            </tr>

                            <tr style='background: #ddd5;'>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>Type :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> ".$allpdfdetails->requirement_banktype." </span></td>

                            </tr>                                

                            <tr>

                                <td style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>Bank Name :</span></td>

                                <td style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> ".$allpdfdetails->bankname." </span></td>

                            </tr>

                            <tr>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>A/C Number(Last four digit) :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> ".$allpdfdetails->account_no."</span></td>

                            </tr>

                            <tr>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>St. End Date :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> ".date('m/d/Y', strtotime($allpdfdetails->requirement_enddate))." </span></td>

                            </tr>

                            <tr style='background: #ddd5;'>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>Receive Date :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> " .date('m/d/Y', strtotime($allpdfdetails->st_Receive_enddate)). " </span></td>

                            </tr>

                            <tr>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>Receive Method :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> " . $stateuploaddeta->st_Receivemethod . " </span></td>

                            </tr>

                            <tr style='background: #ddd5;'>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>Save In :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> " . $stateuploaddeta->st_Receive_savein . " </span></td>

                            </tr>

                            <tr style='background: #ddd5;'>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>How Many Transaction :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> " . $stateuploaddeta->howmany_transaction . " </span></td>

                            </tr>

                            <tr style='background: #ddd5;'>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'</span>Receive Done By: </td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'>  $allpdfdetails->file_uploaded_by </span></td>

                            </tr>

                        </table>  

                    </div>

                     <h4>Step-2(RTP Statement)</h4>

                      <div class='pdfinfo'>

                       <table style='border-spacing: 0;border-collapse: collapse;width:100%;'>

                            <tr>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>RTP Date :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> ".$allpdfdetails->st_Receive_enddate." </span></td>

                            </tr>

                            <tr style='background: #ddd5;'>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'</span>RTP Done By: </td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'>  $allpdfdetails->moved_to_rcp_by </span></td>

                            </tr>    

                        </table> 

                        </div> 

                        <h4>Step-3(Work Statement)</h4>                        

                      <div class='pdfinfo'>

                       <table style='border-spacing: 0;border-collapse: collapse;width:100%;'>

                            <tr>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>Ending Balance :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> ".$request->endingbal." </span></td>

                            </tr>

                             <tr>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'>Work Done Date :</span></td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'> ".$request->donedate." ".$request->donetime."</span></td>

                            </tr>

                            <tr style='background: #ddd5;'>

                                <td  style='border: 1px solid #ddd;padding: 5px;white-space: nowrap;'><span style='font-weight: 600;font-size: 18px;'</span>Work Done By: </td>

                                <td  style='border: 1px solid #ddd;padding: 5px;'><span style='font-size: 18px;'>  $name->firstName_1 ($team->team) </span></td>

                            </tr>    

                        </table> 

                        </div> 

                </div>"; 





                // Generate PDF using DomPDF

                $pdf = PDF::loadHTML($pdfContent);



                // Generate a unique filename for the PDF

                $pdfFilename = time() . '.pdf';



                // Save the PDF to the storage/public directory

                // $pdf->save(public_path('statement_copy/' . $pdfFilename));

                $pdfContentBinary = $pdf->output();

                $s3Path = s3_upload($pdfContentBinary, 'public_main/statement_copy', 's3', $pdfFilename);

                $pdfFilename = basename($s3Path);

            

                

                $federalsfile = $pdfFilename;



        

                $st_filename_copy =  $federalsfile;

        DB::table('tbl_requirements')->where('id',$id)

                                    ->update([

                                    'moved_to_work_status' => 1,

                                    'moved_to_work_status_by' => $name->firstName_1 . '(' . $team->team . ')',

                                    'moved_to_work_status_by_id' =>1,

                                    'moved_to_work_status_date' => date('m/d/Y (h:i A)'),

                                    'st_ending_balance' => $request->endingbal,

                                    'note' => $request->note,

                                    'statement_copy' => $st_filename_copy,

                                    ]);

        DB::table('tbl_requirements_statement_upload')->where('id', $stateuploaddeta->id)->update(['document' => $st_filename_copy]);

        DB::table('todays_work')->where('emp_id',$user_id)->where('todaywork_id',$recordId)->delete();

        }

    }



    return response()->json(['success' => true, 'message' => 'Record updated successfully']);

}



public function getstoprecord(Request $request)

{

    $user_id = $request->input('user_id');

    $record_id = $request->input('record_id'); 



    $record = DB::table('todays_work')->where('todaywork_id',$record_id)->where('emp_id',$user_id)->get();



    return response()->json($record);

}

public function fetch11(Request $request)



    { 



        if ($request->get('query')) {



            $query = $request->get('query');



            $search_types = $request->get('search_types');



            $commonregiser='';



            $employ1='';



            $bank1='';



            $datas=array();



            if($search_types=='Client')



            {



                $commonregiser = DB::table('commonregisters')
                    ->select(
                        'commonregisters.type as Type',
                        'commonregisters.id as cid',
                        'commonregisters.filename as entityid',
                        'commonregisters.first_name as fname',
                        'commonregisters.middle_name as mname',
                        'commonregisters.last_name as lname',
                        'commonregisters.company_name as cname',
                        'commonregisters.business_name',
                        'commonregisters.business_id',
                        'commonregisters.status',
                        'commonregisters.personalname',
                        'commonregisters.maritial_first_name',
                        'commonregisters.maritial_middle_name',
                        'commonregisters.maritial_last_name',
                        'commonregisters.nametype as miss'
                    )
                    ->selectRaw("
                        REPLACE(
                            REPLACE(
                                REPLACE(
                                    REPLACE(business_no, '(', ''),
                                    ')', ''
                                ),
                                ' ', ''
                            ),
                            '-', ''
                        ) as business_no
                    ")
                    ->where(function ($q) use ($query) {
                        $q->where('filename', 'LIKE', "%{$query}%")
                        ->orWhere('business_no', 'LIKE', "%{$query}%")
                        ->orWhere('business_name', 'LIKE', "%{$query}%")
                        ->orWhere('company_name', 'LIKE', "%{$query}%")
                        ->orWhere('first_name', 'LIKE', "%{$query}%")
                        ->orWhere('last_name', 'LIKE', "%{$query}%");
                    })
                    ->get();



                $datasfirst = $commonregiser;



                
                    $commonregiser = DB::table('financial_service_clients')
                        ->select(
                            'financial_service_clients.res_type as Type',
                            'financial_service_clients.id as cid',
                            'financial_service_clients.filename as entityid',
                            'financial_service_clients.borrower_first_name as fname',
                            'financial_service_clients.borrower_middle_name as mname',
                            'financial_service_clients.borrower_last_name as lname',
                            'financial_service_clients.borrower_company_name as cname',
                            'financial_service_clients.status',
                            'financial_service_clients.borrower_company_name as business_name',
                            'financial_service_clients.business_id',
                            'financial_service_clients.resclientId',
                            'financial_service_clients.borrower_nametype as miss'
                        )
                        ->selectRaw("
                            REPLACE(
                                REPLACE(
                                    REPLACE(
                                        REPLACE(borrower_telno1, '(', ''),
                                        ')', ''
                                    ),
                                    ' ', ''
                                ),
                                '-', ''
                            ) as business_no
                        ")
                        ->where(function ($q) use ($query) {
                            $q->where('filename', 'LIKE', "%{$query}%")
                            ->orWhere('borrower_telno1', 'LIKE', "%{$query}%")
                            ->orWhere('borrower_company_name', 'LIKE', "%{$query}%")
                            ->orWhere('borrower_first_name', 'LIKE', "%{$query}%")
                            ->orWhere('borrower_maritial_last_name', 'LIKE', "%{$query}%");
                        })
                        ->get();

                $datasnew = $commonregiser;


                        $commonregisercom = DB::table('commercial_mtg_clients')
                            ->select(
                                'commercial_mtg_clients.res_type as Type',
                                'commercial_mtg_clients.id as cid',
                                'commercial_mtg_clients.filename as entityid',
                                'commercial_mtg_clients.borrower_first_name as fname',
                                'commercial_mtg_clients.borrower_middle_name as mname',
                                'commercial_mtg_clients.borrower_last_name as lname',
                                'commercial_mtg_clients.borrower_company_name as cname',
                                'commercial_mtg_clients.status',
                                'commercial_mtg_clients.borrower_company_name as business_name',
                                'commercial_mtg_clients.business_id',
                                'commercial_mtg_clients.resclientId',
                                'commercial_mtg_clients.borrower_nametype as miss'
                            )
                            ->selectRaw("
                                REPLACE(
                                    REPLACE(
                                        REPLACE(
                                            REPLACE(borrower_telno1, '(', ''),
                                            ')', ''
                                        ),
                                        ' ', ''
                                    ),
                                    '-', ''
                                ) as business_no
                            ")
                            ->where(function ($q) use ($query) {
                                $q->where('filename', 'LIKE', "%{$query}%")
                                ->orWhere('borrower_telno1', 'LIKE', "%{$query}%")
                                ->orWhere('borrower_company_name', 'LIKE', "%{$query}%")
                                ->orWhere('borrower_first_name', 'LIKE', "%{$query}%")
                                ->orWhere('borrower_maritial_last_name', 'LIKE', "%{$query}%");
                            })
                            ->get();

                $datasnewcom = $commonregisercom;



                if($datasnew->isNotEmpty() && $datasnewcom->isNotEmpty())

                {

                    $datasnewArray = $datasnew->toArray(); 

                    $datasnewcomArray = $datasnewcom->toArray(); 

                    $datasnewArraynew = $datasfirst->toArray();                   

                    $Finaldata=array_merge($datasnewcomArray,$datasnewArray,$datasnewArraynew);



                }elseif($datasnew->isNotEmpty())

                {

                    $datasnewArray = $datasnew->toArray(); 

                    $datasnewArraynew = $datasfirst->toArray();                   

                    $Finaldata=array_merge($datasnewArraynew,$datasnewArray);

                }elseif($datasnewcom->isNotEmpty()) {

                    $datasnewcomArray = $datasnewcom->toArray(); 

                    $datasnewArraynew = $datasfirst->toArray();                   

                    $Finaldata=array_merge($datasnewcomArray,$datasnewArraynew);

                }



                else{

                    $Finaldata=$datasfirst;

                }

               

                $datas=$Finaldata;



            }



            else if($search_types=='Client Employee')

            {

                    $clientemployee = DB::table('client_employee')
                        ->select(
                            'client_employee.user_type as Type',
                            'client_employee.id as cid',
                            'client_employee.employee_id as entityid',
                            'client_employee.fname as fname',
                            'client_employee.mname as mname',
                            'client_employee.lname as lname',
                            'client_employee.fname as cname',
                            'client_employee.fname as business_name',
                            'client_employee.client_id as business_id',
                            'client_employee.status'
                        )
                        ->selectRaw("
                            REPLACE(
                                REPLACE(
                                    REPLACE(
                                        REPLACE(telephoneNo1, '(', ''),
                                        ')', ''
                                    ),
                                    ' ', ''
                                ),
                                '-', ''
                            ) as telephoneNo1
                        ")
                        ->where(function ($q) use ($query) {
                            $q->where('employee_id', 'LIKE', "%{$query}%")
                            ->orWhere('telephoneNo1', 'LIKE', "%{$query}%")
                            ->orWhere('fname', 'LIKE', "%{$query}%");
                        })
                        ->get();

                $datas = $clientemployee;



            }

            else if ($search_types=='employee' || $search_types=='user' || $search_types=='Vendor') {

                $name= $request->get('query');

               $employ1 = DB::table('employees')

               ->select( 'employees.type as Type','employees.id as cid','employees.employee_id as entityid',

                'employees.firstName as fname', 'employees.middleName as mname', 'employees.lastName as lname',

                'employees.company_name as cname','employees.business_name as business_name','employees.business_id',

                'employees.status','employees.check','employees.business_name','employees.telephoneNo1','employees.email','employees.city'

            )

                  ->selectRaw("REPLACE(REPLACE(REPLACE(REPLACE(business_no, '(', ''),')',''),' ',''),'-','')  as business_no")

              ->where(function($query) use ($name) {

                $query->where('business_name', 'like', '%' . $name . '%')

                ->orWhere('business_no', 'like', '%' . $name . '%')

                ->orWhere('employee_id', 'like', '%' . $name . '%')

                ->orWhere('firstName', 'like', '%' . $name . '%')

                ->orWhere('business_name', 'like', '%' . $name . '%')

                ->orWhere('telephoneNo1', 'like', '%' . $name . '%')

                ->orWhere('email', 'like', '%' . $name . '%')

                ->orWhere('city', 'like', '%' . $name . '%')

                ->orWhere('lastName', 'like', '%' . $name . '%');

            })

              ->Where('type', '=', $search_types)

               ->get();

               $datas = $employ1;

           }else if ($search_types=='Others') {

            $name= $request->get('query');

           $employ1 = DB::table('admin_lender')

           ->select('admin_lender.name as fname','admin_lender.id as cid','admin_lender.business_type as entityid', 'admin_lender.lname as lname',

            'admin_lender.cname as cname','admin_lender.email','admin_lender.city','admin_lender.status','admin_lender.Type'

        )

              ->selectRaw("REPLACE(REPLACE(REPLACE(REPLACE(business_no, '(', ''),')',''),' ',''),'-','')  as business_no")

          ->where(function($query) use ($name) {

            $query->where('cname', 'like', '%' . $name . '%')

            ->orWhere('business_no', 'like', '%' . $name . '%')

            ->orWhere('name', 'like', '%' . $name . '%')

            ->orWhere('email', 'like', '%' . $name . '%')

            ->orWhere('city', 'like', '%' . $name . '%')

            ->orWhere('lname', 'like', '%' . $name . '%');

        })

         

           ->get();

           $datas = $employ1;

         }

            // else if ($search_types=='FSC Employee' || $search_types=='user'|| $search_types=='Vendor') {



            //  $employ1 = DB::table('employees')



            //  ->select(



            //     'employees.type as Type',



            //     'employees.id as cid',



            //     'employees.employee_id as entityid',



            //     'employees.firstName as fname',



            //     'employees.middleName as mname',



            //     'employees.lastName as lname',



            //     'employees.company_name as cname',



            //     'employees.business_name',



            //     'employees.business_id',



            //     'employees.status',



            //     'employees.check'



            // )



            //  ->selectRaw("REPLACE(REPLACE(REPLACE(REPLACE(business_no, '(', ''),')',''),' ',''),'-','')  as business_no")->where('business_name', 'LIKE', "%{$query}%")->orwhere('business_no', 'LIKE', "%{$query}%")->orwhere('employee_id', 'LIKE', "%{$query}%")->orwhere('firstName', 'LIKE', "%{$query}%")->orwhere('lastName', 'LIKE', "%{$query}%")->get();



            //  $datas = $employ1;



         //}



        else if ($search_types=='Bank') {



             $bank1 = DB::table('bankmaster')



             ->select(



                'bankmaster.type as Type',



                'bankmaster.id as cid',



                'bankmaster.branchcity as entityid',



                'bankmaster.branchcontactname as fname',



                'bankmaster.branchzip as mname',



                'bankmaster.telephone2 as lname',



                'bankmaster.bankname as cname',



                'bankmaster.branchname as business_name',



                'bankmaster.routingnumber as business_id',



                'bankmaster.status'



            )



             ->selectRaw("REPLACE(REPLACE(REPLACE(REPLACE(telephone1, '(', ''),')',''),' ',''),'-','')  as business_no")



             ->where('bankname', 'LIKE', "%{$query}%")->orwhere('telephone1', 'LIKE', "%{$query}%")->orwhere('routingnumber', 'LIKE', "%{$query}%")->orwhere('branchname', 'LIKE', "%{$query}%")->orwhere('branchcontactname', 'LIKE', "%{$query}%")->get();



             $datas = $bank1;







         }else if($search_types=="state"){



              $query = $request->get('query');



            $states=DB::table('states')->select('states.id as cid','states.state as fname','states.short_name as mname','states.authority_name as cname') ->where('state', 'LIKE', "%{$query}%")->orwhere('short_name', 'LIKE', "%{$query}%")->orwhere('authority_name', 'LIKE', "%{$query}%")->get();



              $datas = $states;







         }else if($search_types=="county"){



              $query = $request->get('query');



            $states=DB::table('taxstates')->select('taxstates.id as cid','taxstates.state as fname','taxstates.county as mname','taxstates.countycode as cname') ->where('state', 'LIKE', "%{$query}%")->orwhere('county', 'LIKE', "%{$query}%")->orwhere('countycode', 'LIKE', "%{$query}%")->get();



              $datas = $states;







         }



         else if($search_types=="federal"){



              $query = $request->get('query');



            $states=DB::table('taxfederals')->select('taxfederals.id as cid','taxfederals.authority_name as fname','taxfederals.typeofform as mname','taxfederals.formname as cname') ->where('authority_name', 'LIKE', "%{$query}%")->orwhere('typeofform', 'LIKE', "%{$query}%")->orwhere('formname', 'LIKE', "%{$query}%")->get();



              $datas = $states;







         } else if($search_types=="city"){



              $query = $request->get('query');



            $states=DB::table('taxcity')->select('taxcity.id as cid','taxcity.city_state as fname','taxcity.city as mname','taxcity.city_zip as cname') ->where('city_state', 'LIKE', "%{$query}%")->orwhere('city', 'LIKE', "%{$query}%")->orwhere('city_zip', 'LIKE', "%{$query}%")->get();



              $datas = $states;







         }



       $output = '';



       $i;



       foreach ($datas as $row) {







        if($search_types=="county"){



         $types1 = 'CO';



         $id = $row->cid;



         $state = $row->fname;



         $short_name = $row->mname;



         $authority_name = $row->cname; 



         $url=route('empsstates.edit', $id );



         ?>



         <li style="text-align:left;"><a href="<?php echo $url; ?>"><span



            class="bgcolors"><?php echo $types1; ?></span><span



            class="clientalign"><?php echo $state . ' '; ?></span><span



            class="entityname"><?php echo $short_name .' '.$authority_name ; ?></span></a></li>



        <? }else



        if($search_types=="state"){



         $types1 = 'ST';



         $id = $row->cid;



         $state = $row->fname;



         $short_name = $row->mname;



         $authority_name = $row->cname; 



         $url=route('empstates.edit', $id );



         // $url='#';



         ?>



         <li style="text-align:left;"><a href="<?php echo $url; ?>"><span



            class="bgcolors"><?php echo $types1; ?></span><span



            class="clientalign"><?php echo $state . ' '; ?></span><span



            class="entityname"><?php echo $short_name .' '.$authority_name ; ?></span></a></li>



        <? }else  if($search_types=="federal"){



           $types1 = 'FED';



           $id = $row->cid;



           $state = $row->fname;



           $short_name = $row->mname;



           $authority_name = $row->cname; 



           $url=route('employetaxfederal.edit', $id );



           // $url='#';



           ?>



           <li style="text-align:left;"><a href="<?php echo $url; ?>"><span



            class="bgcolors"><?php echo $types1; ?></span><span



            class="clientalign"><?php echo $short_name  ; ?></span><span



            class="entityname"> <?php echo $state .'   ( '. $authority_name  .' )' ;?></span></a></li>



        <? }else if($search_types=="city"){







           $types1 = 'CI';



           $id = $row->cid;



           $state = $row->fname;



           $short_name = $row->mname;



           $authority_name = $row->cname; 



           $url=route('employetaxcity.edit', $id );



          



           ?>



           <li style="text-align:left;"><a href="<?php echo $url; ?>"><span



            class="bgcolors"><?php echo $types1; ?></span><span



            class="clientalign"><?php echo $state  ; ?></span><span



            class="entityname"> <?php echo $short_name .'   ( '. $authority_name  .' )' ;?></span></a></li>



        <? }else if($search_types == 'Bank'){



            $types1 = 'B';



            $id = $row->cid;



            $names = $row->cname;?>



            <li style="text-align:left;"><a onclick="searchbankdetails('<?php echo $id; ?>','<?php echo $types1; ?>')"><span



                class="bgcolors"><?php echo $types1; ?></span><span



                class="clientalign"><?php echo $row->entityid . ' '; ?></span><span



                class="entityname"><?php echo $names; ?></span></a></li>



            <? }else



            {



                if(isset($row->status)){







              



                if ($row->status == '1' || $row->status == 'Active' && $row->status != '0' ) {



                    if ($row->Type == 'Vendor' || $row->Type === 'employee' || $row->Type == 'user' || $row->Type == 'clientemployee' || $row->Type =='other') {



                        $id = $row->cid;



                        if ($row->Type == 'Vendor') {



                            $names = $row->business_name;



                        } else if ($row->Type == 'bank') {



                            $names = $row->cname;



                        }else if ($row->Type == 'other') {

                            $names = $row->fname.' '.$row->lname;

                        }  else {



                            $names = $row->fname . ' ' . $row->mname . ' ' . $row->lname;



                        }



                        if ($row->Type == 'employee') {



                            $types1 = 'EE';



                        } else if ($row->Type == 'user') {



                            $types1 = 'U';



                        } else if ($row->Type == 'Vendor') {



                            $types1 = 'V';



                        } else if ($row->Type == 'clientemployee') {



                            $types1 = 'C-EE';



                        } else if ($row->Type == 'bank') {



                            $types1 = 'B';



                        } else if ($row->Type == 'other') {

                            $types1 = 'O';

                        }



                    } else {



                        if ($row->business_id == '6') {



                           if(isset($row->business_name) && $row->business_name !=''){



                                $bname='(' .$row->business_name.')';



                            }else{



                               $bname='';



                           }



                           $names = $row->miss.' '.$row->fname . ' ' . $row->mname . ' ' . $row->lname .''.$bname;



                           $types1 = "C";



                           $id = $row->cid;



                     } else { 



                        if ($row->Type === 'Employee') {



                            $names =  $row->miss.' '.$row->fname . ' ' . $row->mname . ' ' . $row->lname;



                            $types1 = "CE";



                            $id = $row->cid;



                        }



                        else



                        {



                         if(isset($row->business_name)){



                            $bname='(' .$row->business_name.')';



                        }else{



                         $bname='';



                     }



                     $names = $row->cname .' <br> '.$bname ;



                     $types1 = "C";



                     $id = $row->cid;



                 }



             }



         }



         ?>



         <?php if($row->Type == 'Vendor'){  ?>



          <li style="text-align:left;"><a onclick="searchvendordetails('<?php echo $id; ?>','<?php echo $types1; ?>')"><span



            class="bgcolors"><?php echo $types1; ?></span><span



            class="clientalign"><?php echo $row->entityid . ' '; ?></span><span



            class="entityname"><?php echo $names; ?></span></a></li>



            <?}elseif ($row->Type =='other') {

                  $fullname_state = preg_replace("/(" . $query . ")/i", '<span class="highlight" >$1</span>', $row->entityid );

                  $fullname = preg_replace("/(" . $query . ")/i", '<span class="highlight" >$1</span>', $names );

                 ?>

     

               <li class="otherBtn" style="text-align:left;"><a onclick="searchvendordetailsother('<?php echo $id; ?>','<?php echo $types1; ?>')"><span

                 class="bgcolors"><?php echo $types1; ?></span><span

                 class="clientalign"><?php echo $fullname_state ; ?></span><span

                 class="entityname"><?php echo $fullname; ?></span></a></li>

           <?php }else{

             $businesstype='';

                $fullname_state = preg_replace("/(" . $query . ")/i", '<span class="highlight" >$1</span>', $row->entityid );

                $names = preg_replace("/(" . $query . ")/i", '<span class="highlight" >$1</span>', $names );

                if(isset($row->resclientId) && $row->resclientId=="RES")

                {

                    $redirectpage="RES";

                    $persona='';

                }elseif(isset($row->resclientId) && $row->resclientId=="FIN") {

                     $redirectpage="FIN";

                     $persona='';

                }elseif(isset($row->resclientId) && $row->resclientId=="COM") {

                    $redirectpage="COM";

                    $persona='';

                }else{

                    

                    $redirectpage="comm";

                     if(isset($row->personalname) && $row->personalname=='Single')

                        {

                            $miss='Mr.';

                        }elseif (isset($row->personalname) && $row->personalname=='Married') {

                            $miss='Mrs.';

                        }elseif (isset($row->personalname) && $row->personalname=='Widowed') {

                            $miss='Miss.';

                        }else{

                            $miss='';

                        }

                        if(isset($row->maritial_first_name))

                        {

                            $firstname=$row->maritial_first_name;

                        }else{

                            $firstname='';

                        }

                        if(isset($row->maritial_middle_name))

                        {

                            $middle_name=$row->maritial_middle_name;

                        }else{

                            $middle_name='';

                        }

                        if(isset($row->maritial_last_name))

                        {

                            $last_name=$row->maritial_last_name;

                        }else{

                            $last_name='';

                        }

                        if(!empty($firstname))

                        {

                            $persona = $miss . ' ' . $firstname . ' ' . $middle_name .''. $last_name;

                        }else{

                            $persona = '';

                        }



                        if(isset($row->business_id) && $row->business_id=='1')

                        {   

                            $businesstype='Business';

                        }elseif(isset($row->business_id) && $row->business_id=='5') {

                            $businesstype='Investor';

                        }

                        elseif(isset($row->business_id) && $row->business_id=='2') {

                            $businesstype='Non-Profit Organization';

                        }elseif(isset($row->business_id) && $row->business_id=='6') {

                            $businesstype='Personal';

                        }elseif(isset($row->business_id) && $row->business_id=='4') {

                            $businesstype='Profession';

                        }elseif(isset($row->business_id) && $row->business_id=='3') {

                            $businesstype='Service Industry';

                        }

                }

                ?>



              <li style="text-align:left;"><a onclick="myfun('<?php echo $id; ?>','<?php echo $types1; ?>')"><span



                class="bgcolors"><?php echo $types1; ?></span><span



                class="clientalign"><?php echo $row->entityid . ' '; ?></span><span



                class="entityname"><?php echo $names; ?><br/><?php echo  $persona; ?></span></a><input type="hidden" name="serachmodulename" id="serachredirec<?php echo $id; ?>" value="<?php echo $redirectpage; ?>"></li>

               



                <?}?>



                <?php



            }



        }



        }



    }



    $output .= '';



    echo $output;



}

}



    public function empgetcagentcontact(Request $request)

    {

        $contacts = DB::table('agent_contact_info')->where('agent_id', $request->clientid)->get();

    

        return response()->json([

            'agents' => $contacts, 

        ]);

    }





    public function empgetmembercontact(Request $request)

    {

        $contacts = DB::table('customers_detail')->where('customerid', $request->clientid)->get();

    

        return response()->json([

            'member' => $contacts, 

        ]);

    }



    public function empgetsupervisor(Request $request)

    {

        $clientservices = DB::table('clientservices')->where('clientid', $request->clientid)->first();



        $emp = DB::table('employees')->where('id',$clientservices->acc_check_by)->first();

        $team = DB::table('teams')->where('id',$emp->team)->first();



        return response()->json([

            'emp' => $emp->firstName,

            'team' => $team->team

        ]);

    }



    public function checknewtasks(Request $request)

    {

        $user_id  = Auth::user()->id;



        // Count new tasks assigned to or sent by the user

        $taskCount = DB::table('tasks')

            ->where(function ($query) use ($user_id) {

                $query->where('employeeid', $user_id)

                    ->orWhere('sendby', $user_id);

            })

            ->where('status', '1')

            ->count();



        return response()->json(['task_count' => $taskCount]);

    }



    public function empgetclientcontact(Request $request)

    {

        $contacts = DB::table('ins_contact_info')->where('ins_id', $request->clientid)->get();

    

        return response()->json([

            'insurancecompany' => $contacts, 

        ]);

    }

    



}



