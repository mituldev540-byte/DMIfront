<?php

namespace App\Http\Controllers\admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\customer\customerprofile;
use App\admin\quote_admin;
use App\Models\Customer;
use App\Models\Agent;
use App\Models\agent_admin;
use App\Models\taxstate;
use App\Models\taxfederal;
use App\Models\Message;
use App\Models\admin_profession;
use App\Models\admin_professional;
use App\Models\employee_admin;
use App\Models\Appointment_worktype;
use App\Models\Appointment;
use App\Models\Teams;
use Illuminate\Support\Facades\Auth;
use App\Models\typeofbonds_names;
use Illuminate\Support\Facades\DB;
use Mail;
use Carbon\Carbon;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminApiController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */


   public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email'    => 'required|email',
        'password' => 'required'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => $validator->errors()->first()
        ], 422);
    }

    $credentials = [
        'email'    => $request->email,
        'password' => $request->password
    ];

    if (!$token = JWTAuth::attempt($credentials)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid Email or Password'
        ], 401);
    }

    $user = auth()->user();
  $baseUrl = url('public/adminupload');

    $user->sos_certi_one = !empty($user->sos_certi_one)
        ? $baseUrl . '/' . rawurlencode($user->sos_certi_one)
        : '';

    $user->sos_certi_two = !empty($user->sos_certi_two)
        ? $baseUrl . '/' . rawurlencode($user->sos_certi_two)
        : '';
    return response()->json([
        'status' => true,
        'message' => 'Login Successful',
        'token' => $token,
        'user' => $user
    ]);
}

    // SEND OTP
    public function forgotsendcode(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Email not registered'
            ]);
        }

        $otp = rand(1000, 9999);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $otp,
                'created_at' => now()
            ]
        );

            $html = "
            <table width='700' border='1' cellpadding='8' cellspacing='0' style='border-collapse:collapse;font-family:Arial'>
                <tr>
                    <td colspan='2' style='background:#4f57a8;color:white;text-align:center'>
                        <h3>You have received Verification Code</h3>
                    </td>
                </tr>
                <tr>
                    <td><b>Email :</b></td>
                    <td>{$request->email}</td>
                </tr>
                <tr>
                    <td><b>Code :</b></td>
                    <td><b>{$otp}</b></td>
                </tr>
                <tr>
                    <td colspan='2'>
                        <b>Note :</b> This code enter website.
                    </td>
                </tr>
            </table>
            ";

            Mail::send([], [], function ($message) use ($request, $html) {

                $message->to($request->email)
                        ->subject('Forgot Password OTP')
                        ->setBody($html, 'text/html');

            });

        return response()->json([
            'status' => true,
            'message' => 'Verification code sent successfully'
        ]);
    }

    // VERIFY OTP
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required'
        ]);

        $check = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $request->otp)
            ->first();

        if (!$check) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP'
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'OTP Verified'
        ]);
    }

    // UPDATE PASSWORD
    public function updatePassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required',
            'password' => 'required|min:6'
        ]);

        $check = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $request->otp)
            ->first();

        if (!$check) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP'
            ]);
        }

        User::where('email', $request->email)
            ->update([
                'password' => Hash::make($request->password),
                'newpassword' => $request->password
            ]);

        DB::table('password_resets')
            ->where('email', $request->email)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Password Updated Successfully'
        ]);
    }

public function logout(Request $request)
{
    try {

        $token = JWTAuth::getToken();

        if (!$token) {
            return response()->json([
                'status' => false,
                'message' => 'Token not provided'
            ], 401);
        }

        $user = JWTAuth::parseToken()->authenticate();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        JWTAuth::invalidate($token);

        return response()->json([
            'status' => true,
            'message' => 'Logout Successfully'
        ]);

    } catch (\PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    } catch (\PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token invalid'
        ], 401);

    } catch (\PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token absent'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function dashboardcount(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $getdat = User::where('id', $userId)->first();

        if (!$getdat) {

            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $customersnew = DB::table('customers')->where('new_member','1')->get()->count();  
        $member = DB::table('tbl_member_inquiry')->count();
        $customers = DB::table('customers')->where('businesstype', '!=', 'Null')->count();
        $quote_admin = DB::table('quote_admin')->count();
        
        $comericialCount = DB::table('cust_commricial_ind')->get();
        $activeCountcomm = 0; 
        foreach ($comericialCount as $pro) {
            $commer = DB::table('commercial_industry')->where('comm_id',$pro->id)->orderby('id','desc')->first();
            $today = new \DateTime(date('m/d/Y'));
            $expiryDateTime = null;
            $diffDays = null;
            
            if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
            }
            
            // Ensure $expiryDateTime is valid before calculations
            if ($expiryDateTime instanceof \DateTime) {
                $diffDays = $today->diff($expiryDateTime)->days;
                $isPast = $expiryDateTime < $today;
            } else {
                $isPast = false; // Default value to prevent errors
            }
            if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                $status = 'Cancel';
                $color  = 'blue';
            } else {
                if(isset($expiryDateTime)){
                $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                $color  = $expiryDateTime < $today ? 'red' : 'green';
                } else {
                $status = '';
                $color  = '';
                } 
            }
            if ($status === 'Active') {
                $activeCountcomm++;
            }
        }
        $bondCount = DB::table('cust_commricial_bond')->get();
        $activeCountbond = 0; 
        foreach ($bondCount as $pro) {
            $commer = DB::table('commercial_bond')->where('comm_id',$pro->id)->orderby('id','desc')->first();
            $today = new \DateTime(date('m/d/Y'));
            $expiryDateTime = null;
            $diffDays = null;
            
            if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
            }
            
            // Ensure $expiryDateTime is valid before calculations
            if ($expiryDateTime instanceof \DateTime) {
                $diffDays = $today->diff($expiryDateTime)->days;
                $isPast = $expiryDateTime < $today;
            } else {
                $isPast = false; // Default value to prevent errors
            }
            if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                $status = 'Cancel';
                $color  = 'blue';
            } else {
                if(isset($expiryDateTime)){
                $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                $color  = $expiryDateTime < $today ? 'red' : 'green';
                } else {
                $status = '';
                $color  = '';
                } 
            }
            if ($status === 'Active') {
                $activeCountbond++;
            }
        }
        $healthCount = DB::table('cust_commricial_health')->get();
        $activeCounthealth = 0; 
        foreach ($healthCount as $pro) {
            $commer = DB::table('commercial_health')->where('comm_id',$pro->id)->orderby('id','desc')->first();
            $today = new \DateTime(date('m/d/Y'));
            $expiryDateTime = null;
            $diffDays = null;
            
            if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
            }
            
            // Ensure $expiryDateTime is valid before calculations
            if ($expiryDateTime instanceof \DateTime) {
                $diffDays = $today->diff($expiryDateTime)->days;
                $isPast = $expiryDateTime < $today;
            } else {
                $isPast = false; // Default value to prevent errors
            }
            if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                $status = 'Cancel';
                $color  = 'blue';
            } else {
                if(isset($expiryDateTime)){
                $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                $color  = $expiryDateTime < $today ? 'red' : 'green';
                } else {
                $status = '';
                $color  = '';
                } 
            }
            if ($status === 'Active') {
                $activeCounthealth++;
            }
        }
        $lifeCount = DB::table('cust_commricial_life')->get();
        $activeCountlife = 0; 
        foreach ($lifeCount as $pro) {
            $commer = DB::table('commercial_life')->where('comm_id',$pro->id)->orderby('id','desc')->first();
            $today = new \DateTime(date('m/d/Y'));
            $expiryDateTime = null;
            $diffDays = null;
            
            if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
            }
            
            // Ensure $expiryDateTime is valid before calculations
            if ($expiryDateTime instanceof \DateTime) {
                $diffDays = $today->diff($expiryDateTime)->days;
                $isPast = $expiryDateTime < $today;
            } else {
                $isPast = false; // Default value to prevent errors
            }
            if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                $status = 'Cancel';
                $color  = 'blue';
            } else {
                if(isset($expiryDateTime)){
                $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                $color  = $expiryDateTime < $today ? 'red' : 'green';
                } else {
                $status = '';
                $color  = '';
                } 
            }
            if ($status === 'Active') {
                $activeCountlife++;
            }
        }
        $annuityCount = DB::table('cust_commricial_annuity')->get();
        $activeCountannuity = 0; 
        foreach ($annuityCount as $pro) {
            $commer = DB::table('commercial_anuity')->where('comm_id',$pro->id)->orderby('id','desc')->first();
            $today = new \DateTime(date('m/d/Y'));
            $expiryDateTime = null;
            $diffDays = null;
            
            if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
            }
            
            // Ensure $expiryDateTime is valid before calculations
            if ($expiryDateTime instanceof \DateTime) {
                $diffDays = $today->diff($expiryDateTime)->days;
                $isPast = $expiryDateTime < $today;
            } else {
                $isPast = false; // Default value to prevent errors
            }
            if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                $status = 'Cancel';
                $color  = 'blue';
            } else {
                if(isset($expiryDateTime)){
                $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                $color  = $expiryDateTime < $today ? 'red' : 'green';
                } else {
                $status = '';
                $color  = '';
                } 
            }
            if ($status === 'Active') {
                $activeCountannuity++;
            }
        }

        $insurance_policy = $activeCountcomm + $activeCountbond + $activeCounthealth + $activeCountlife + $activeCountannuity + 3;
        $contactus = DB::table('contact_inquiry')->where('verify', '1')->get();
                               
        $filteredContacts = $contactus->filter(function ($contact) {
            return DB::table('banned_emails')->where('email', $contact->email)->count() === 0;
        });

        $bannedemail = 0; 
        $allowedContactCount = $filteredContacts->count();

        $agent_agency_inquiry = DB::table('agent_agency_inquiry')->count(); 
        $agent = DB::table('agents')->where('usertype', '=', 'Agent')->count();
        $agent1 = DB::table('agents')->where('usertype', '=', 'Agency')->count();
        $newemp = DB::table('employees')->where('type','=','Employee')->count();
        $newemp1 = DB::table('employees')->where('type', '=', 'User')->count();

        $pandc='Property-Casualty';
        $totalcountpandc=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$pandc])->get()->count();

        $likeandhe='Life-Health';
        $totalcountlandh=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$likeandhe])->get()->count();  

        $bond='Bond';
        $totalcountbond=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$bond])->get()->count();  

        $Annuity='Annuity';
        $totalcountannuity=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$Annuity])->get()->count(); 
        

        /* $insurancecompany2 = DB::table('insurancecompany')->where('type', '=', 'Insurance Company Broker')->count(); */
        /*  $insurancecompany = DB::table('insurancecompany')->where('type', '=', 'Insurance Company Wholesaler')->count();*/
        $Insurance='Insurance Company Wholesaler'; 
        $insurancecompany=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type) > 0", [$Insurance])->get()->count();

        $Insurance2='Insurance Company Broker';
        $insurancecompany2=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type) > 0", [$Insurance2])->get()->count();
        $leave = DB::table('leaves')->select('leaves.*','employees.fname','employees.lname')->join('employees', 'employees.id', '=', 'leaves.emp_id')->count();


           $header = [

                [
                    'type' => 'Member',

                    'items' => [

                        [
                            'name' => 'New Member',
                            'count' => $customersnew
                        ],

                        [
                            'name' => 'Member Inquiry',
                            'count' => $member
                        ],

                        [
                            'name' => 'Member',
                            'count' => $customers
                        ],

                        [
                            'name' => 'Quote',
                            'count' => $quote_admin
                        ],

                        [
                            'name' => 'Policy',
                            'count' => $insurance_policy
                        ],

                        [
                            'name' => 'Contact Us',
                            'count' => $allowedContactCount
                        ],
                    ]
                ],

                [
                    'type' => 'Agent / Agency',

                    'items' => [

                        [
                            'name' => 'Agent / Agency Inquiry',
                            'count' => $agent_agency_inquiry
                        ],

                        [
                            'name' => 'DMI Agent',
                            'count' => $agent
                        ],

                        [
                            'name' => 'DMI Agency',
                            'count' => $agent1
                        ],
                    ]
                ],

                [
                    'type' => 'Insurance Company',

                    'items' => [

                        [
                            'name' => 'Insurance Co. (P & C)',
                            'count' => $totalcountpandc
                        ],

                        [
                            'name' => 'Insurance Co. (L & H)',
                            'count' => $totalcountlandh
                        ],

                        [
                            'name' => 'Insurance Co. (Annuity)',
                            'count' => $totalcountannuity
                        ],

                        [
                            'name' => 'Insurance Co. (Bond)',
                            'count' => $totalcountbond
                        ],

                        [
                            'name' => 'Insurance Co. Wholesaler',
                            'count' => $insurancecompany
                        ],

                        [
                            'name' => 'Insurance Co. Broker',
                            'count' => $insurancecompany2
                        ],
                    ]
                ],

                [
                    'type' => 'Employee / User',

                    'items' => [

                        [
                            'name' => 'Candidate',
                            'count' => 00
                        ],

                        [
                            'name' => 'DMI Employee',
                            'count' => $newemp
                        ],

                        [
                            'name' => 'DMI User',
                            'count' => $newemp1
                        ],

                        [
                            'name' => 'Leave Application',
                            'count' => $leave
                        ],
                    ]
                ]

            ];

        // ================= FUNCTION FOR POLICY REPORT =================

        function getPolicyData($customerTable, $commercialTable)
            {
                $productCounts = [];

                $products = DB::table($customerTable)->get();

                foreach ($products as $product) {

                    $customer = DB::table('customers')
                        ->where('id', $product->customer_id)
                        ->first();

                    if (!$customer) {
                        continue;
                    }

                    $indName = $product->ind_name;

                    if (!isset($productCounts[$indName])) {

                        $productCounts[$indName] = [
                            'title'     => $indName,
                            'count'     => 0,
                            'Active'    => 0,
                            'Inactive'  => 0,
                            'Expired'   => 0,
                        ];
                    }

                    $commer = DB::table($commercialTable)
                        ->where('comm_id', $product->id)
                        ->where('member_id', $product->customer_id)
                        ->orderBy('id', 'desc')
                        ->first();

                    $today = new \DateTime(date('m/d/Y'));

                    $expiryDateTime = null;

                    if (
                        isset($commer) &&
                        is_object($commer) &&
                        !empty($commer->expiry_date)
                    ) {
                        $expiryDateTime = \DateTime::createFromFormat(
                            'm/d/Y',
                            $commer->expiry_date
                        );
                    }

                    $status = '';

                    if ($expiryDateTime instanceof \DateTime) {
                        $status = $expiryDateTime < $today
                            ? 'Expire'
                            : 'Active';
                    }

                    if ($status == 'Active') {

                        $productCounts[$indName]['Active']++;

                        // WEB wala right side count
                        $productCounts[$indName]['count']++;

                    }
                    elseif ($status == 'Cancel') {

                        $productCounts[$indName]['Inactive']++;

                    }
                    elseif ($status == 'Expire') {

                        $productCounts[$indName]['Expired']++;

                    }
                }

                // Web me sirf active wale cards show ho rahe hain
                $result = [];

                foreach ($productCounts as $row) {

                    if ($row['Active'] != 0) {
                        $result[] = $row;
                    }
                }

                return array_values($result);
            }

        // ================= INSURANCE POLICY REPORT =================

        $insurance_policy_report = [

            [
                'title' => 'Commercial',
                'policies' => getPolicyData(
                    'cust_commricial_ind',
                    'commercial_industry'
                )
            ],

            [
                'title' => 'Bond',
                'policies' => getPolicyData(
                    'cust_commricial_bond',
                    'commercial_bond'
                )
            ],

            [
                'title' => 'Health',
                'policies' => getPolicyData(
                    'cust_commricial_health',
                    'commercial_health'
                )
            ],

            [
                'title' => 'Life',
                'policies' => getPolicyData(
                    'cust_commricial_life',
                    'commercial_life'
                )
            ],

            [
                'title' => 'Annuity',
                'policies' => getPolicyData(
                    'cust_commricial_annuity',
                    'commercial_anuity'
                )
            ]
        ];

        // ================= FINAL RESPONSE =================

        return response()->json([

            'status' => true,

            'message' => 'Data fetched successfully.',

            'data' => [

                'header' => $header,

                'insurance_policy_report' => $insurance_policy_report

            ]

        ]);

    }

    catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    }

    catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function getprofile(Request $request)
{
    try{
    $token = JWTAuth::getToken();
    $apy = JWTAuth::getPayload($token)->toArray();
    $userId = $apy['sub'];

    $getdat = User::where('id', $userId)->first();   

    if (!$getdat) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ]);
    }

    if (!empty($getdat->sos_certi_one)) {
    $getdat->sos_certi_one = url('public/adminupload/' . $getdat->sos_certi_one);
    }

    if (!empty($getdat->sos_certi_two)) {
        $getdat->sos_certi_two = url('public/adminupload/' . $getdat->sos_certi_two);
    } 
    
    $getdat->date_of_formation = !empty($getdat->date_of_formation)
        ? Carbon::parse($getdat->date_of_formation)->format('m/d/Y')
        : '';
    $getdat->adminstatus = ($getdat->adminstatus == 1) ? 'Active' : 'In-Active';
   

    return response()->json([
        'status' => true,
        'message' => 'Data fetched successfully.',
        'data' => $getdat
    ]);
     } catch (TokenExpiredException $e) {
 
             return response()->json([
                 'status' => false,
                 'message' => 'Token expired'
             ], 401);
 
         }
}

public function countrywisestate(Request $request)
{
    $allstate=DB::table('statemaster')->where('countrycode',$request->country)->select('id','code','countrycode')->get();

    return response()->json([
        'status' => true,
        'message' => 'Data fetched successfully.',
        'data' => $allstate
    ]);
     
}

public function countycodelist(Request $request)
{
    try{
    $token = JWTAuth::getToken();
    $apy = JWTAuth::getPayload($token)->toArray();
    $userId = $apy['sub'];

    $getdat = User::where('id', $userId)->first();   

    if (!$getdat) {
        return response()->json([
            'status' => false,
            'message' => 'User not found'
        ]);
    }
    $taxstate = taxstate::select('id','county','countycode')->get();
} catch (TokenExpiredException $e) {
 
             return response()->json([
                 'status' => false,
                 'message' => 'Token expired'
             ], 401);
 
         }
    return response()->json([
        'status' => true,
        'message' => 'Data fetched successfully.',
        'data' => $taxstate
    ]);
     
}

public function profilecompanyinfoupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $getdat = User::where('id', $userId)->first();   

        if (!$getdat) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $admindetail = User::find($userId);

        $admindetail->company_name       = $request->company_name;
        $admindetail->business_name      = $request->business_name;
        $admindetail->company_address1   = $request->company_address1;
        $admindetail->company_address2   = $request->company_address2;
        $admindetail->company_city       = $request->company_city;
        $admindetail->company_state      = $request->company_state;
        $admindetail->company_zip        = $request->company_zip;

        $admindetail->company_telphone   = $request->company_telphone;
        $admindetail->company_tel_type   = $request->company_tel_type;
        $admindetail->company_tel_ext    = $request->company_tel_ext;

        $admindetail->company_telphone2  = $request->company_telphone2;
        $admindetail->company_tel_type2  = $request->company_tel_type2;
        $admindetail->company_tel_ext2   = $request->company_tel_ext2;

        $admindetail->company_fax        = $request->company_fax;
        $admindetail->company_website    = $request->company_website;
        $admindetail->company_email      = $request->company_email;

        $admindetail->sameaddress        = $request->billingphical;
        $admindetail->billingtoo         = $request->billingtoo;

        $admindetail->physical_county    = $request->physical_county;
        $admindetail->physical_county_no = $request->physical_county_no;

        $admindetail->physical_1     = $request->physical_1;
        $admindetail->physical_2     = $request->physical_2;
        $admindetail->physical_city  = $request->physical_city;
        $admindetail->physical_state = $request->physical_state;
        $admindetail->physical_zip   = $request->physical_zip;
    
        $admindetail->save();

        return response()->json([
            'status' => true,
            'message' => 'Company information updated successfully.',
            //'data' => $admindetail
        ]);

    } catch (Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    } catch (Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token invalid'
        ], 401);

    } catch (Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function profilecontactupdate(Request $request)
{
    try {

       $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $getdat = User::where('id', $userId)->first();   

        if (!$getdat) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $admindetail = User::find($userId);

        $admindetail->mr = $request->nametype;
        $admindetail->first_name = $request->first_name;
        $admindetail->mid_name = $request->mid_name;
        $admindetail->last_name = $request->last_name;

        $admindetail->samecontactaddress = $request->samecontactaddress;
        $admindetail->sametelephone = $request->sametelephone;
        $admindetail->samefax = $request->samefax;
        $admindetail->samecontactemail = $request->samecontactemail;

            $admindetail->address = $request->address;
            $admindetail->address2 = $request->address2;
            $admindetail->city = $request->city;
            $admindetail->state = $request->state;
            $admindetail->zip = $request->zip;

            $admindetail->telephone = $request->telephone;
            $admindetail->telephone_type = $request->telephone_type;
            $admindetail->telephone_ext = $request->telephone_ext;

            $admindetail->telephone2 = $request->telephone2;
            $admindetail->telephone2_type = $request->telephone2_type;
            $admindetail->telephone2_ext = $request->telephone2_ext;

           $admindetail->fax = $request->fax;
           $admindetail->contactemail = $request->contactemail;

        $admindetail->save();

        return response()->json([
            'status' => true,
            'message' => 'Contact information updated successfully.',
            // 'data' => $admindetail
        ]);

    } catch (Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    } catch (Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token invalid'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function profilesecurityupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $getdat = User::where('id', $userId)->first();   

        if (!$getdat) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $admindetail = User::find($userId);

        $day = $request->resetdays ?? 0;

        $startdate = date('d-m-Y');
        $enddate = date('d-m-Y', strtotime("+$day days"));

        
        
        if (!empty($request->newpassword)) {

            $threeYearsAgo = now()
                ->subYears(3)
                ->format('Y-m-d');

            $passwordExists = DB::table('password_history')
                ->where('type', '0')
                ->where('user_id', $userId)
                ->where('password', $request->newpassword)
                ->where('changed_at', '>', $threeYearsAgo)
                ->exists();

            if ($passwordExists) {

                return response()->json([
                    'status' => false,
                    'message' => 'The password cannot be one of your last three passwords'
                ]);
            }

            $admindetail->newpassword = $request->cpassword;
            $admindetail->password = bcrypt($request->newpassword);

            DB::table('password_history')->insert([
                'type'       => '0',
                'user_id'    => $userId,
                'password'   => $request->newpassword,
                'changed_at' => date('Y-m-d')
            ]);
        }
       
        $admindetail->username = $request->username;

        $admindetail->resetdays = $request->resetdays;
        $admindetail->reset_date = $request->reset_date;
        $admindetail->start_date = $startdate;
        $admindetail->end_date = $enddate;

        $admindetail->flag = 1;

        $admindetail->que1 = $request->que1;
        $admindetail->ans1 = $request->ans1;

        $admindetail->que2 = $request->que2;
        $admindetail->ans2 = $request->ans2;

        $admindetail->que3 = $request->que3;
        $admindetail->ans3 = $request->ans3;

        $admindetail->save();

        return response()->json([
            'status' => true,
            'message' => 'Security information updated successfully.',
        ]);

    } catch (Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    } catch (Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token invalid'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function profileformationcertificatedelete(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $getdat = User::where('id', $userId)->first();   

        if (!$getdat) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $user = User::find($userId);

        $sos_certi = $request->certificate;

        if ($sos_certi == 'sos_certi_one') {

            $certi_name = $user->sos_certi_one;

            if (!empty($certi_name)) {

                $certi_path = public_path('adminupload/' . $certi_name);

                if (file_exists($certi_path)) {
                    unlink($certi_path);
                }

                DB::table('users')
                    ->where('id', $userId)
                    ->update([
                        'sos_certi_one' => ''
                    ]);
            }
        }

        elseif ($sos_certi == 'sos_certi_two') {

            $certi_name = $user->sos_certi_two;

            if (!empty($certi_name)) {

                $certi_path = public_path('adminupload/' . $certi_name);

                if (file_exists($certi_path)) {
                    unlink($certi_path);
                }

                DB::table('users')
                    ->where('id', $userId)
                    ->update([
                        'sos_certi_two' => ''
                    ]);
            }
        }

        else {

            return response()->json([
                'status' => false,
                'message' => 'Invalid certificate type'
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Certificate deleted successfully'
        ]);

    } catch (Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function profileformationtypeentitylist()
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $getdat = User::where('id', $userId)->first();   

        if (!$getdat) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

    $data = [

        [
            'title' => 'C Corporation'
        ],

        [
            'title' => 'S Corporation'
        ],

        [
            'title' => 'Double Member LLC'
        ],

        [
            'title' => 'Single Member LLC'
        ]

    ];

    return response()->json([
        'status' => true,
        'message' => 'Data fetched successfully',
        'data' => $data
    ]);
    } catch (Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function profileformationcertificatedupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $getdat = User::where('id', $userId)->first();   

        if (!$getdat) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $admindetail = User::find($userId);

        

        /*
        |--------------------------------------------------------------------------
        | Certificate Of Corporation
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('sos_certi_one')) {

            $filename = time().'_'.$request->sos_certi_one->getClientOriginalName();

            $request->sos_certi_one->move(
                public_path('adminupload'),
                $filename
            );

            DB::table('admintodocument')->insert([
                'doctype'         => 'Certificate Of Corporation',
                'documentid'      => '10002000',
                'document'        => $filename,
                'amount'          => '',
                'documenttype'    => 'content',
                'donedatetime'    => date('m/d/Y'),
                'doneby'          => 'FSC',
                'meetingdate'     => date('m/d/Y'),
                'client_document' => $filename
            ]);

            $admindetail->sos_certi_one = $filename;
        }

        if ($request->hasFile('sos_certi_two')) {

            $filename = time().'_'.$request->sos_certi_two->getClientOriginalName();

            $request->sos_certi_two->move(
                public_path('adminupload'),
                $filename
            );

            DB::table('admintodocument')->insert([
                'doctype'         => 'Articles Of Incorporation',
                'documentid'      => '11002100',
                'document'        => $filename,
                'amount'          => '',
                'documenttype'    => 'content',
                'donedatetime'    => date('m/d/Y'),
                'doneby'          => 'FSC',
                'meetingdate'     => date('m/d/Y'),
                'client_document' => $filename
            ]);

            $admindetail->sos_certi_two = $filename;
        }

        $admindetail->typeofcorp          = $request->typeofcorp;
        $admindetail->state_of_formation = $request->state_of_formation;
         if (!empty($request->date_of_formation)) {
            $admindetail->date_of_formation =
                date('Y-m-d', strtotime($request->date_of_formation));
        }
        $admindetail->formation_legalname = $request->formation_legalname; 
        $admindetail->contact_number      = $request->contact_number;
        $admindetail->corporation         = $request->corporation;
        $admindetail->agent_fname         = $request->agent_fname;
        $admindetail->agent_mname         = $request->agent_mname;
        $admindetail->agent_lname         = $request->agent_lname;
        $admindetail->agent_expiredate    = $request->agent_expiredate;

        $admindetail->save();

        return response()->json([
            'status' => true,
            'message' => 'Formation information updated successfully.',
        ]);

    }catch (Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    }catch (Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
public function profileformationshareholderpositionlist()
{
    try {
        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $getdat = User::where('id', $userId)->first();   

        if (!$getdat) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }
    $positions = [

        [
            'id' => 'CEO',
            'title' => 'CEO/(President)'
        ],

        [
            'id' => 'CFO',
            'title' => 'CFO'
        ],

        [
            'id' => 'Secretary',
            'title' => 'Secretary'
        ]

    ];

    return response()->json([
        'status' => true,
        'message' => 'Data fetched successfuully.',
        'data' => $positions
    ]);
    }catch (Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    }catch (Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function profileformationshareholderaddupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $user = User::find($userId);

        if (!$user) {

            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $data = [

            'agentstatus'     => $request->agentstatus,
            'nametype'    => $request->nametype,
            'agent_fname1'    => $request->agent_fname1,
            'agent_mname1'    => $request->agent_mname1,
            'agent_lname1'    => $request->agent_lname1,
            'agent_position'  => $request->agent_position,
            'agent_orignalissue'  => $request->agent_orignalissue, 
            // 'total'           => $request->total,
            'admin_id'        => $userId,
            'agent_per'       => $request->agent_per,
            'effective_date'  => $request->effective_date,
            'updated_at'      => now()
        ];

        // ================= UPDATE =================

        if ($request->filled('id')) {

            $shareholder = DB::table('admin_shareholder')
                            ->where('id', $request->id)
                            ->where('admin_id', $userId)
                            ->first();

            if (!$shareholder) {

                return response()->json([
                    'status' => false,
                    'message' => 'Shareholder not found'
                ]);
            }

            DB::table('admin_shareholder')
                ->where('id', $request->id)
                ->where('admin_id', $userId)
                ->update($data);

            $message = 'Shareholder updated successfully';
        }

        // ================= INSERT =================

        else {

            $data['created_at'] = now();

            DB::table('admin_shareholder')->insert($data);

            $message = 'Shareholder added successfully';
        }

        return response()->json([
            'status' => true,
            'message' => $message
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function profileformationshareholderlist(Request $request)
{
    try {

       $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $user = User::find($userId);

        if (!$user) {

            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $search = trim($request->search);

        $query = DB::table('admin_shareholder')
            ->whereNull('agent_id')
            ->where('void', '0');

        // Search
        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('agent_fname1', 'LIKE', "%{$search}%") 
                    ->orWhere('nametype', 'LIKE', "%{$search}%")
                    ->orWhere('agent_mname1', 'LIKE', "%{$search}%")
                    ->orWhere('agent_lname1', 'LIKE', "%{$search}%")
                    ->orWhere('agent_position', 'LIKE', "%{$search}%")
                    ->orWhere('agent_position1', 'LIKE', "%{$search}%")
                    ->orWhere('agentstatus', 'LIKE', "%{$search}%")
                    ->orWhere('agent_per', 'LIKE', "%{$search}%")
                    ->orWhere('effective_date', 'LIKE', "%{$search}%");
            });
        }

        $shareholders = $query
            ->orderBy('id', 'desc')
            ->paginate(10);

        $totalPercentage = DB::table('admin_shareholder')
            ->whereNull('agent_id')
            ->where('void', '0')
            ->sum('agent_per');

        $data = [];

        foreach ($shareholders as $key => $row) {

            $data[] = [

                'id' => $row->id,

                'nametype' => $row->nametype,

                'agent_fname1' => $row->agent_fname1,

                'agent_mname1' => $row->agent_mname1,

                'agent_lname1' => $row->agent_lname1,

                'agent_position' => $row->agent_position,

                'agent_position1' => $row->agent_position1,

                'agent_per' => number_format((float) $row->agent_per, 2) . '%',

                'agent_orignalissue' => $row->agent_orignalissue,

                'original_issue' => $row->agent_orignalissue == 'Yes' ? true : false,

                'effective_date' => !empty($row->effective_date)
                    ? date('m/d/Y', strtotime($row->effective_date))
                    : '',

                'agentstatus' => $row->agentstatus,

                'created_at' => !empty($row->created_at)
                    ? date('m/d/Y H:i:s', strtotime($row->created_at))
                    : ''
            ];
        }

        return response()->json([

            'status' => true,

            'message' => 'Shareholder list fetched successfully',

             'total_percentage' => number_format($totalPercentage, 2) . '%',

            'current_page' => $shareholders->currentPage(),

            'last_page' => $shareholders->lastPage(),

            'total_records' => $shareholders->total(),

            // 'search' => $search,

            'data' => $data

        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function profileformationshareholderdelete(Request $request)
{ try{
      $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $user = User::find($userId);

        if (!$user) {

            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

    $deleted = DB::table('admin_shareholder')
        ->where('id', $request->id)
        ->delete();

    if ($deleted) {
        return response()->json([
            'status' => true,
            'message' => 'Data deleted successfully.'
        ], 200);
    }

    return response()->json([
        'status' => false,
        'message' => 'Data not found.'
    ], 404);
     } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function profilebusinesslicenselist(Request $request)
{ try{
      $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $user = User::find($userId);

        if (!$user) {

            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

    //    $buslicense = DB::table('admin_license')->select('*')->where('admin_id', '=',$userId)->orderBy('id', 'DESC')->first();
    //      if ($buslicense) {
    //         $buslicense->license_copy = !empty($buslicense->license_copy)
    //             ? asset('public/adminupload/' . $buslicense->license_copy)
    //             : '';
    //     }
                $admin = DB::table('users')
                ->select('business_license1','lic_required')
                ->where('id', $userId)
                ->first();

            $buslicense = DB::table('admin_license')
                ->where('admin_id', $userId)
                ->orderByDesc('id')
                ->first();

            if ($buslicense) {
                $buslicense->license_copy = !empty($buslicense->license_copy)
                    ? asset('public/adminupload/' . $buslicense->license_copy)
                    : '';

                $buslicense->county = $admin->business_license1 ?? '';
                $buslicense->lic_required = $admin->lic_required ?? '';
            } 

        return response()->json([
            'status' => true,
            'message' => 'Data deleted successfully.',
            'data' => $buslicense
        ], 200);
   
     } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function profilebusinesslicenseupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        
        $user->lic_required = 1;
        $user->pro_license_required = $request->pro_license_required;
        $user->business_license_jurisdiction = $request->business_license_jurisdiction;
        $user->business_license1 = $request->county;
        $user->business_license3 = $request->license;
        
        // $user->business_license2 = $request->business_license2;
        // $user->business_license = $request->business_license;

        $user->save();

        if (!empty($request->bus_license_exp_date) && !empty($request->id)) {

            DB::table('admin_license')
                ->where('id', $request->id)
                ->update([
                    'bus_license_exp_date' => $request->bus_license_exp_date
                ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Data updated successfully.'
        ], 200);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function professionTypeList()
{
    try {
        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $data = [
            [
                "id" => 1,
                "title" => "Firm"
            ],
            [
                "id" => 2,
                "title" => "Individual"
            ]
        ];

        return response()->json([
            "status" => true,
            "message" => "Profession type list fetched successfully.",
            "data" => $data
        ], 200);

    }catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    }
}

public function professionPeriodList()
{
    try{
        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }
    $data = [
        [
            'id'   => 1,
            'name' => 'Annually',
        ],
        [
            'id'   => 2,
            'name' => 'Bi Annual',
        ],
    ];

    return response()->json([
        'status'  => true,
        'message' => 'Profession period list fetched successfully.',
        'data'    => $data,
    ]);
    }catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    }
}

public function professionplsmnsaddupdate(Request $request)
{
    try {
        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        if (!empty($request->id)) {

            // Update
            $profession = admin_profession::find($request->id);

            if (!$profession) {
                return response()->json([
                    'status' => false,
                    'message' => 'Profession not found.'
                ], 404);
            }

            $exists = admin_profession::where('name', $request->profession_name)
                        ->where('id', '!=', $request->id)
                        ->exists();

            if ($exists) {
                return response()->json([
                    'status' => false,
                    'message' => 'Profession name already exists.'
                ]);
            }

        } else {

            // Add
            $exists = admin_profession::where('name', $request->profession_name)->exists();

            if ($exists) {
                return response()->json([
                    'status' => false,
                    'message' => 'Profession name already exists.'
                ]);
            }

            $profession = new admin_profession();
        }

        
        $profession->profession_type = $request->profession_type;
        $profession->name = $request->profession_name;
        $profession->profession_period = $request->profession_period;
        $profession->save();

        return response()->json([
            'status' => true,
            'message' => !empty($request->id)
                ? 'Profession updated successfully.'
                : 'Profession added successfully.',
            //'data' => $profession
        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    }
}

public function professionplsmnsList()
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $admin_professionlist = DB::table('admin_profession')
            ->orderBy('id', 'DESC')
            ->get();

        foreach ($admin_professionlist as $profession) {

            $isUsed = DB::table('admin_professionals')
                ->where('professional', $profession->name)
                ->exists();

            $profession->is_delete = !$isUsed;
            // true  => delete allowed
            // false => delete not allowed
        }

        return response()->json([
            'status' => true,
            'message' => 'Profession list fetched successfully.',
            'data' => $admin_professionlist
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function professionplsminsDelete(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        admin_profession::where('id',$request->id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Profession deleted successfully.'
        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    }
}

public function professionallisenceaddupdate(Request $request)
{
    try {

        // JWT Authentication
        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $licenfile = '';

        if ($request->hasFile('licensecopy')) {

            $filename = time() . '_licensecopy_' . $request->file('licensecopy')->getClientOriginalName();
            $request->file('licensecopy')->move(public_path('adminupload'), $filename);
            $licenfile = $filename;

        }
        
        elseif ($request->filled('recordonfile')) {

            $datetime = date('m/d/Y - H:i:s');

            $logo = 'https://domyinsurance.com/live/public/admincss/img/logo.png';

            require base_path('storage/app/public/libs/fdpf/fpdf.php');

            $pdf = new \FPDF();
            $pdf->AddPage();

            if (file_exists($logo)) {
                $pdf->Image($logo, 80, 10, 50);
            }

            $pdf->Ln(40);

            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(0, 8, 'Record On File', 0, 1, 'C');
            $pdf->Ln(5);

            $licensePeriod = 'Other';

            if ($request->licenseperiod == 1) {
                $licensePeriod = 'Annually';
            } elseif ($request->licenseperiod == 2) {
                $licensePeriod = 'Bi Annual';
            }

            $pdf->SetFont('Arial', '', 12);

            $pdf->Cell(0, 10, 'Type : ' . $request->professiontype, 0, 1);
            $pdf->Cell(0, 10, 'Admin ID : ' . $admin_id, 0, 1);
            $pdf->Cell(0, 10, 'Professional : ' . $request->professional, 0, 1);
            $pdf->Cell(0, 10, 'License Period : ' . $licensePeriod, 0, 1);
            $pdf->Cell(0, 10, 'License No : ' . $request->profession_license, 0, 1);
            $pdf->Cell(0, 10, 'License Note : ' . $request->profession_note, 0, 1);
            $pdf->Cell(0, 10, 'Issue Date : ' . $request->profession_epr_date, 0, 1);
            $pdf->Cell(0, 10, 'Expiry Date : ' . $request->profession_Expiration_date, 0, 1);
            $pdf->Cell(0, 10, 'Done By : Admin ' . $datetime, 0, 1);

            $pdfFilename = time() . '_license.pdf';

            $pdf->Output('F', public_path('adminupload/' . $pdfFilename));

            $licenfile = $pdfFilename;
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        if (!empty($request->id)) {

            $professional = DB::table('admin_professionals')
                ->where('id', $request->id)
                ->where('admin_id', $admin_id)
                ->first();

            if (!$professional) {

                return response()->json([
                    'status' => false,
                    'message' => 'Professional License not found.'
                ], 404);
            }

            // Keep old file if no new file generated/uploaded
            if (empty($licenfile)) {
                $licenfile = $professional->licensecopy;
            }

            DB::table('admin_professionals')
                ->where('id', $request->id)
                ->update([

                    'profession_state' => $request->profession_state,
                    'professional' => $request->professional,
                    'editlic' => $request->lic,
                    'profession_license' => $request->profession_license,
                    'profession_epr_date' => $request->profession_epr_date,
                    'profession_Expiration_date' => $request->profession_Expiration_date,
                    'profession_note' => $request->profession_note,
                    'professiontype' => $request->professiontype,
                    'profession_priority' => $request->licenseperiod,
                    'licensecopy' => $licenfile,
                    'updated_at' => now()

                ]);

            $id = $request->id;
            $message = "Professional License updated successfully.";

        } else {

            /*
            |--------------------------------------------------------------------------
            | ADD
            |--------------------------------------------------------------------------
            */

            $id = DB::table('admin_professionals')->insertGetId([

                'profession_state' => $request->profession_state,
                'professional' => $request->professional,
                'editlic' => $request->lic,
                'profession_license' => $request->profession_license,
                'profession_epr_date' => $request->profession_epr_date,
                'profession_Expiration_date' => $request->profession_Expiration_date,
                'profession_note' => $request->profession_note,
                'admin_id' => $admin_id,
                'licensecopy' => $licenfile,
                'professiontype' => $request->professiontype,
                'profession_priority' => $request->licenseperiod,
                'created_at' => now(),
                'updated_at' => now()

            ]);

            $message = "Professional License added successfully.";
        }

        return response()->json([
            'status' => true,
            'message' => $message,
            'id' => $id,
        ], 200);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Illuminate\Validation\ValidationException $e) {

        return response()->json([
            'status' => false,
            'message' => $e->errors()
        ], 422);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function professionalliselist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        // Fixed records per page
        $perPage = 10;

        // Current page (Postman -> page=1,2,3...)
        $page = $request->input('page', 1);

        $search = trim($request->input('search'));

        $query = DB::table('admin_professionals')
                    ->where('admin_id', $admin_id);

        // Search
        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('professional', 'LIKE', "%{$search}%")
                  ->orWhere('profession_state', 'LIKE', "%{$search}%")
                  ->orWhere('professiontype', 'LIKE', "%{$search}%")
                  ->orWhere('profession_license', 'LIKE', "%{$search}%")
                  ->orWhere('profession_note', 'LIKE', "%{$search}%")
                  ->orWhere('profession_epr_date', 'LIKE', "%{$search}%")
                  ->orWhere('profession_Expiration_date', 'LIKE', "%{$search}%");

            });
        }

        // Pagination
        $professionals = $query->orderBy('id', 'DESC')
                               ->paginate($perPage, ['*'], 'page', $page);

        $data = [];

        foreach ($professionals as $key => $per) {

            $state = DB::table('statemaster')
                        ->where('code', $per->profession_state)
                        ->first();

            if ($per->profession_priority == 1) {
                $priority = "Annually";
            } elseif ($per->profession_priority == 2) {
                $priority = "Bi Annual";
            } else {
                $priority = "Other";
            }

            $data[] = [

                'sr_no' => (($professionals->currentPage() - 1) * $perPage) + ($key + 1),

                'id' => $per->id,

                'professional' => $per->professional,

                'profession_state' => $per->profession_state,

                'country_code' => $state->countrycode ?? '',

                'professiontype' => $per->professiontype,

                'profession_priority' => $priority,

                'profession_license' => $per->profession_license,

                'profession_epr_date' => $per->profession_epr_date,

                'profession_Expiration_date' => $per->profession_Expiration_date,

                'profession_note' => $per->profession_note,

                'licensecopy' => !empty($per->licensecopy)
                    ? asset('adminupload/' . $per->licensecopy)
                    : '',

                'created_at' => $per->created_at,
            ];
        }

        return response()->json([
            'status' => true,
            'message' => 'Professional License List fetched successfully.',

            'pagination' => [
                'current_page' => $professionals->currentPage(),
                'last_page' => $professionals->lastPage(),
                'per_page' => $professionals->perPage(),
                'total_records' => $professionals->total(),
                // 'from' => $professionals->firstItem(),
                // 'to' => $professionals->lastItem(),
                // 'has_more_pages' => $professionals->hasMorePages(),
            ],

            'data' => $data

        ], 200);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function professionallicensedelete(Request $request)
{
    try {
        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }
        $id = $request->id;
        $professional = admin_professional::find($id);

        if (!$professional) {
            return response()->json([
                'status' => false,
                'message' => 'Professional License Record not found.'
            ], 404);
        }

        $professional->delete();

        return response()->json([
            'status' => true,
            'message' => 'Professional License Record Deleted Successfully.'
        ], 200);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } 
}

// public function professionallicenseusaStateList(Request $request)
// {
//     try {

//         $token = JWTAuth::getToken();
//         $payload = JWTAuth::getPayload($token)->toArray();
//         $admin_id = $payload['sub'];

//         $user = User::find($admin_id);

//         if (!$user) {
//             return response()->json([
//                 'status' => false,
//                 'message' => 'User not found.'
//             ], 404);
//         }

//         // All USA States
//         $states = \App\Models\State::where('countrycode', 'USA')->get();

//         // User allowed states
//         $allowedStates = DB::table('admin_professionals')
//                             ->where('admin_id', $admin_id)
//                             ->pluck('profession_state')
//                             ->toArray();

//         $data = [];

//         foreach ($states as $state) {

//             $data[] = [
//                 'state_code'   => $state->code,
//                 'country_code' => $state->countrycode,
//                 'is_checked'   => in_array($state->code, $allowedStates)
//             ];
//         }

//         return response()->json([
//             'status' => true,
//             'message' => 'States list fetched successfully.',
//             'data' => $data
//         ], 200);

//     } catch (TokenExpiredException $e) {

//         return response()->json([
//             'status' => false,
//             'message' => 'Token expired.'
//         ], 401);

//     } catch (\Exception $e) {

//         return response()->json([
//             'status' => false,
//             'message' => $e->getMessage()
//         ], 500);
//     }
// }

public function professionallicenseusaStateList(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $professional = DB::table('admin_professionals')
            ->where('admin_id', $admin_id)
            ->first();

        if (!$professional) {
            return response()->json([
                'status' => false,
                'message' => 'Professional not found.'
            ], 404);
        }

        // Request se country code (Default IND)
        $countryCode = strtoupper($request->country ?? 'IND');

        // Country ke hisab se states
        $states = DB::table('statemaster')
            ->where('countrycode', $countryCode)
            ->get();

        // Selected states
        $allowedStates = array_filter(explode(',', $professional->profession_state));

        $data = [];

        foreach ($states as $state) {
            $data[] = [
                'state_code'   => $state->code,
                'state_name'   => $state->name,
                'country_code' => $state->countrycode,
                'is_checked'   => in_array($state->code, $allowedStates)
            ];
        }

        return response()->json([
            'status'  => true,
            'message' => 'State list fetched successfully.',
            'data'    => $data
        ], 200);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function taxationentitylist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $taxfederals = taxfederal::select('id','authority_name')->get();

        return response()->json([
            'status' => true,
            'message' => 'Data fetched successfully.',
            'data' => $taxfederals
        ], 200);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function taxationupdate(Request $request)
{
    try {

       $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $business = User::find($admin_id);

        // $business->typeofcorp1 = $request->typeofcorp1;
        $business->state_id = $request->state_id;
        $business->typeofservice = $request->tyoeofentity;
        // $business->typeofcorp = $request->typeofcorp;
        // $business->typeofcorp_effect_2 = $request->typeofcorp_effect_2;
        $business->federal_id = $request->federal_id;
        // $business->type_form = $request->type_form;
        // $business->due_date = $request->due_date;
        // $business->fedral_state = $request->fedral_state;
        // $business->extension_due_date = $request->extension_due_date;
        // $business->extension_due_date2 = $request->extension_due_date2;
        // $business->type_form_file2 = $request->type_form_file2;
        // $business->payroll_required = $request->payroll_required;
        // $business->due_date_2 = $request->due_date_2;
        // $business->federal_payment_frequency_date = $request->federal_payment_frequency_date;
        // $business->federal_frequency_due_date = $request->federal_frequency_due_date;
        // $business->quarter_type = $request->quarter_type;
        // $business->quarter_date = $request->quarter_date;
        $business->typeofcorp_effect = $request->effectivedate;
        // $business->eptpspin = $request->eptpspin;
        // $business->pin = $request->pin;
        // $business->pay_pw = $request->pay_pw;
        // $business->quarter_type_holding1 = $request->quarter_type_holding1;
        // $business->quarter_date_holding = $request->quarter_date_holding;
        // $business->frequency_type_holding1 = $request->frequency_type_holding1;
        // $business->federal_frequency_due_date_holding = $request->federal_frequency_due_date_holding;
        // $business->payment_frequency_type_holding2 = $request->payment_frequency_type_holding2;
        // $business->payment_frequency_due_date_holding = $request->payment_frequency_due_date_holding;
        // $business->quarter_type_unemploy1 = $request->quarter_type_unemploy1;
        // $business->quarter_date_unemploy = $request->quarter_date_unemploy;
        // $business->frequency_type_unemploy1 = $request->frequency_type_unemploy1;
        // $business->federal_frequency_due_date_unemploy = $request->federal_frequency_due_date_unemploy;
        // $business->payment_frequency_type_unemploy2 = $request->payment_frequency_type_unemploy2;
        // $business->payment_frequency_due_date_unemploy = $request->payment_frequency_due_date_unemploy;

        $business->save();

        return response()->json([
            'status' => true,
            'message' => 'Taxation Information Updated Successfully.',
            // 'data' => $business
        ], 200);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function taxationaddbanklist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $bankmaster = DB::table('bankmaster')->orderby('bankname', 'asc')->select('id','bankname')->get();

        return response()->json([
            'status' => true,
            'message' => 'Data fetched successfully.',
            'data' => $bankmaster
        ], 200);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function taxationaddbankCheckStatementStatus()
{
    try{
        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }
        $stubs = [
            [
                'title' => 'St. With Check Image'
            ],
            [
                'title' => 'St. Without Check Image'
            ],
            [
                'title' => 'Counter Check'
            ]
        ];

        $statements = [
            [
                'title' => 'E-Statement'
            ],
            [
                'title' => 'Paper-Statement'
            ],
            [
                'title' => 'FSC get Online'
            ]
        ];

        $status = [
            [
                'title' => 'Active'
            ],
            [
                'title' => 'Close'
            ],
            [
                'title' => 'FSC get Online'
            ]
        ];

    return response()->json([
        'status' => true,
        'message' => 'Stubs list fetched successfully.',
        'data' => [
            'stubs'      => $stubs,
            'statements' => $statements,
            'status'     => $status,
        ]
    ], 200);
    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function taxationaddbankaddupdate(Request $request)
{
    try {
        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }


        $data = [
            'admin_id'       => $admin_id,
            'bank_name'      => $request->bank_name,
            'nick_name'      => $request->nick_name,
            'fourdigit'      => $request->fourdigit,
            'opendate'       => $request->opendate,
            'stubs'          => $request->stubs,
            'statement'      => $request->statement,
            'bankstatus'     => $request->bankstatus,
            'closedate'      => $request->closedate,
            'banking_notes'  => $request->banking_notes,
        ];

        if (!empty($request->id)) {

            DB::table('admin_bank')
                ->where('id', $request->id)
                ->update($data);

            return response()->json([
                'status'  => true,
                'message' => 'Bank details updated successfully.'
            ]);

        } else {

            $id = DB::table('admin_bank')->insertGetId($data);

            return response()->json([
                'status'  => true,
                'message' => 'Bank details added successfully.',
                'id'      => $id
            ]);
        }

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function taxationaddbanklistdata(Request $request)
{
    try {

        $token = JWTAuth::getToken();

        if (!$token) {
            return response()->json([
                'status' => false,
                'message' => 'Token not provided.'
            ], 401);
        }

        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        // Records per page
        $perPage = $request->input('per_page', 10);

        // Search keyword
        $search = $request->input('search');

        $query = DB::table('admin_bank')
                    ->where('admin_id', $admin_id);

        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('bank_name', 'like', "%{$search}%")
                  ->orWhere('nick_name', 'like', "%{$search}%")
                  ->orWhere('fourdigit', 'like', "%{$search}%")
                  ->orWhere('statement', 'like', "%{$search}%")
                  ->orWhere('stubs', 'like', "%{$search}%")
                  ->orWhere('bankstatus', 'like', "%{$search}%")
                  ->orWhere('banking_notes', 'like', "%{$search}%")
                  ->orWhere('opendate', 'like', "%{$search}%")
                  ->orWhere('closedate', 'like', "%{$search}%");

            });

        }

        $bankdata = $query->orderBy('id', 'DESC')
                          ->paginate($perPage);

        return response()->json([
            'status'       => true,
            'message'      => 'Bank details fetched successfully.',
            'current_page' => $bankdata->currentPage(),
            'last_page'    => $bankdata->lastPage(),
            'per_page'     => $bankdata->perPage(),
            'total'        => $bankdata->total(),
            'data'         => $bankdata->items(),
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);

    }
}

public function taxationaddbankdelete(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $bank = DB::table('admin_bank')->where('id', $request->id)->first();

        if (!$bank) {
            return response()->json([
                'status' => false,
                'message' => 'Bank record not found.'
            ], 404);
        }

        DB::table('admin_bank')
            ->where('id', $request->id)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Bank record deleted successfully.'
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function creditcardaddtypeofcclist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $banks = [
            [
                'id' => 1,
                'title' => 'American Express'
            ],
            [
                'id' => 2,
                'title' => 'Discover'
            ],
            [
                'id' => 3,
                'title' => 'Master Card'
            ],
            [
                'id' => 4,
                'title' => 'Other'
            ],
            [
                'id' => 5,
                'title' => 'Visa'
            ]
        ];

        return response()->json([
            'status' => true,
            'message' => 'Card bank list fetched successfully.',
            'data' => $banks
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function creditcardaddupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $data = [
            'admin_id'         => $userId,
            'card_bank_name'   => $request->typeofcc,
            'card_nick_name'   => $request->issuername,
            'card_fourdigit'   => $request->card_fourdigit,
            'card_statement'   => $request->card_statement,
            'card_notes'       => $request->card_notes,
            'card_opendate'    => $request->card_opendate,
            'card_bankstatus'  => $request->card_bankstatus,
            'card_closedate'   => $request->card_closedate,
        ];

        // UPDATE
        if ($request->filled('id')) {

            $creditCard = DB::table('admin_credit_information')
                ->where('id', $request->id)
                ->where('admin_id', $userId)
                ->first();

            if (!$creditCard) {
                return response()->json([
                    'status' => false,
                    'message' => 'Credit card not found.'
                ], 404);
            }

            DB::table('admin_credit_information')
                ->where('id', $request->id)
                ->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Credit card updated successfully.'
            ]);
        }

        // ADD
        $id = DB::table('admin_credit_information')->insertGetId($data);

        return response()->json([
            'status' => true,
            'message' => 'Credit card added successfully.',
            'id' => $id
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function creditcardlistdata(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        // Per page from request
        $perPage = $request->input('para_page', 10);

        $query = DB::table('admin_credit_information')
                    ->where('admin_id', $userId);

        // Search
        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('card_bank_name', 'LIKE', "%{$search}%")
                  ->orWhere('card_nick_name', 'LIKE', "%{$search}%")
                  ->orWhere('card_fourdigit', 'LIKE', "%{$search}%")
                  ->orWhere('card_notes', 'LIKE', "%{$search}%")
                  ->orWhere('card_statement', 'LIKE', "%{$search}%")
                  ->orWhere('card_opendate', 'LIKE', "%{$search}%")
                  ->orWhere('card_closedate', 'LIKE', "%{$search}%")
                  ->orWhere('card_bankstatus', 'LIKE', "%{$search}%");

            });
        }

        $cards = $query->orderBy('id', 'DESC')->paginate($perPage);

        $data = [];

        foreach ($cards as $card) {

            $data[] = [
                'id'               => $card->id,
                'card_bank_name'   => $card->card_bank_name,
                'card_nick_name'   => $card->card_nick_name,
                'card_fourdigit'   => $card->card_fourdigit,
                'card_statement'   => $card->card_statement,
                'card_notes'       => $card->card_notes,
                'card_opendate'    => $card->card_opendate,
                'card_bankstatus'  => $card->card_bankstatus,
                'card_closedate'   => $card->card_closedate,
            ];
        }

        return response()->json([
            'status'        => true,
            'message'       => 'Credit card list fetched successfully.',
            'current_page'  => $cards->currentPage(),
            'last_page'     => $cards->lastPage(),
            'per_page'      => $cards->perPage(),
            'total'         => $cards->total(),
            'data'          => $data
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function creditcarddeletedata(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $creditCard = DB::table('admin_credit_information')
            ->where('id', $request->id)
            ->first();

        if (!$creditCard) {
            return response()->json([
                'status' => false,
                'message' => 'Credit card not found.'
            ], 404);
        }

        DB::table('admin_credit_information')
            ->where('id', $request->id)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Credit card deleted successfully.'
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function loanaddtypelist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $loanTypes = [
            [
                'id' => 1,
                'name' => 'Business Loan'
            ],
            [
                'id' => 2,
                'name' => 'Property Loan'
            ],
            [
                'id' => 3,
                'name' => 'Personal Loan'
            ],
            [
                'id' => 4,
                'name' => 'Seller Note'
            ]
        ];

        return response()->json([
            'status' => true,
            'message' => 'Loan types fetched successfully.',
            'data' => $loanTypes
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function loanaddupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }
        
        $data = [
            'admin_id'        => $userId,
            'types_of_loan'   => $request->typeofloan,
            'loan_nick_name'  => $request->issuerby,
            'loan_fourdigit'  => $request->loan_fourdigit,
            'loan_statement'  => $request->loan_statement,
            'loan_status'     => $request->loan_status,
            'loan_opendate'   => $request->loan_opendate,
            'loan_closedate'  => $request->loan_closedate,
            'loan_notes'      => $request->loan_notes,
        ];

        // UPDATE
        if ($request->filled('id')) {

            $loan = DB::table('admin_loan_information')
                ->where('id', $request->id)
                ->where('admin_id', $userId)
                ->first();

            if (!$loan) {
                return response()->json([
                    'status' => false,
                    'message' => 'Loan record not found.'
                ], 404);
            }

            DB::table('admin_loan_information')
                ->where('id', $request->id)
                ->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Loan updated successfully.'
            ]);
        }

        // ADD
        $id = DB::table('admin_loan_information')->insertGetId($data);

        return response()->json([
            'status' => true,
            'message' => 'Loan added successfully.',
            'id' => $id
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function loanlist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $perPage = $request->input('para_page', 10);

        $query = DB::table('admin_loan_information')
                    ->where('admin_id', $userId);

        // Search
        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('types_of_loan', 'LIKE', "%{$search}%")
                  ->orWhere('loan_nick_name', 'LIKE', "%{$search}%")
                  ->orWhere('loan_opendate', 'LIKE', "%{$search}%")
                  ->orWhere('loan_closedate', 'LIKE', "%{$search}%")
                  ->orWhere('loan_fourdigit', 'LIKE', "%{$search}%")
                  ->orWhere('loan_statement', 'LIKE', "%{$search}%")
                  ->orWhere('loan_status', 'LIKE', "%{$search}%")
                  ->orWhere('loan_notes', 'LIKE', "%{$search}%");

            });
        }

        $loans = $query->orderBy('id', 'DESC')->paginate($perPage);

        $data = [];

        foreach ($loans as $loan) {

            $data[] = [
                'id'               => $loan->id,
                'types_of_loan'    => $loan->types_of_loan,
                'loan_nick_name'   => $loan->loan_nick_name,
                'loan_fourdigit'   => $loan->loan_fourdigit,
                'loan_statement'   => $loan->loan_statement,
                'loan_status'      => $loan->loan_status,
                'loan_opendate'    => $loan->loan_opendate,
                'loan_closedate'   => $loan->loan_closedate,
                'loan_notes'       => $loan->loan_notes,
            ];
        }

        return response()->json([
            'status'        => true,
            'message'       => 'Loan list fetched successfully.',
            'current_page'  => $loans->currentPage(),
            'last_page'     => $loans->lastPage(),
            'per_page'      => $loans->perPage(),
            'total'         => $loans->total(),
            'data'          => $data
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function loandelete(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'id' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $loan = DB::table('admin_loan_information')
            ->where('id', $request->id)
            ->first();

        if (!$loan) {
            return response()->json([
                'status' => false,
                'message' => 'Loan record not found.'
            ], 404);
        }

        DB::table('admin_loan_information')
            ->where('id', $request->id)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Loan record deleted successfully.'
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function othernoteaddupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $data = [
            'admin_id'      => $userId,
            'subject'       => $request->subject,
            'type'          => 'admin',
            'type_of_notes' => $request->type_of_notes,
            'notes'         => $request->notes,
        ];

        // UPDATE
        if ($request->filled('id')) {

            $note = DB::table('notes')->where('id', $request->id)->first();

            if (!$note) {
                return response()->json([
                    'status' => false,
                    'message' => 'Note not found.'
                ], 404);
            }

            DB::table('notes')
                ->where('id', $request->id)
                ->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Note updated successfully.'
            ]);
        }

        // ADD
        $noteId = DB::table('notes')->insertGetId($data);

        return response()->json([
            'status' => true,
            'message' => 'Note added successfully.',
            'id' => $noteId
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function othernotelistdata(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $perPage = $request->input('per_page', 10);

        $query = DB::table('notes')
            ->where('admin_id', $userId)
            ->where('type','=','admin');

        // Search
        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('subject', 'LIKE', "%{$search}%")
                  ->orWhere('type_of_notes', 'LIKE', "%{$search}%")
                  ->orWhere('notes', 'LIKE', "%{$search}%");
            });
        }

        $notes = $query->orderBy('id', 'DESC')->paginate($perPage);

        $data = [];

        foreach ($notes as $note) {

            $data[] = [
                'id' => $note->id,
                'subject' => $note->subject,
                'type_of_notes' => $note->type_of_notes,
                'notes' => $note->notes,
                'created_at' => !empty($note->created_at)
                ? date('m/d/Y', strtotime($note->created_at))
                : '',
            ];
        }

        return response()->json([
            'status' => true,
            'message' => 'Notes list fetched successfully.',
            'current_page' => $notes->currentPage(),
            'last_page' => $notes->lastPage(),
            'per_page' => $notes->perPage(),
            'total' => $notes->total(),
            'data' => $data
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function othernotedelete(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $note = DB::table('notes')
            ->where('id', $request->id)
            ->where('admin_id', $userId)
            ->first();

        if (!$note) {
            return response()->json([
                'status' => false,
                'message' => 'Note not found.'
            ], 404);
        }

        DB::table('notes')
            ->where('id', $request->id)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Note deleted successfully.'
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function taskaddemployeelist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $emp1 = DB::table('employees')->where('fname','!=','')->get();

        return response()->json([
            'status' => true,
            'message' => 'Data fetched successfully.',
            'data' => $emp1,
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function taskforwhomwisegetdata(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $forwhom = $request->forwhom;

        if($forwhom == 'Insurance Company'){
        $datalist = DB::table('insurancecompany')->where('company_name','!=','')->select('id','insuranceid','company_name')->get();
        }elseif($forwhom == 'Agent / Agency'){
        $datalist = DB::table('agents')->where('fname','!=','')->select('id','company_name','agent_id')->get();
        }elseif($forwhom == 'Member'){
        $datalist = DB::table('customers')->where('fname','!=','')->select('id','fname','lname','filename')->get();
        }

        return response()->json([

            'status' => true,

            'message' => 'Data list fetched successfully',

            'data' => $datalist

        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);
    }catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function taskprioritylist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $data = [

            // TASK PRIORITY
            [
                'type'  => 'task',
                'title' => 'Regular',
                'color' => '#fef99b',
            ],

            [
                'type'  => 'task',
                'title' => 'Urgent',
                'color' => '#fd9800',
            ],

            [
                'type'  => 'task',
                'title' => 'Very Urgent',
                'color' => '#f55d1e',
            ],

            [
                'type'  => 'appointment',
                'title' => 'Time Sensitive',
            ],

            [
                'type'  => 'appointment',
                'title' => 'Urgent',
            ],

            [
                'type'  => 'appointment',
                'title' => 'Regular',
            ]

        ];

        return response()->json([

            'status' => true,

            'message' => 'Priority list fetched successfully.',

            'data' => $data

        ]);

     }

     catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    }
}

public function taskAddUpdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $combinedValue = '';

        if ($request->forwhom == 'Insurance Company') {

            $combinedValue = $request->forwhomtype;

        } elseif ($request->forwhom == 'Agent / Agency') {

            $combinedValue = $request->forwhomtype;

        } elseif ($request->forwhom == 'Member') {

            $combinedValue = $request->forwhomtype;

        } elseif ($request->forwhom == 'Other') {

            $combinedValue = $request->othername;
        }

        $data = [

            'title' => $request->subject,
            'content' => $request->description,
            'employeeid' => $request->employee,
            'etime' => $request->esttime,
            'whone' => $request->forwhom,
            'insurance_company' => $combinedValue,
            'othername' => $request->othername,
            'priority' => $request->priority,
            'duedate' => $request->duedate,
            'creattiondate' => $request->date,
            'time' => $request->time,
            'day' => $request->day,
            'status' => $request->status,
        ];

        if (!empty($request->id)) {

            $task = DB::table('tasks')->where('id', $request->id)->first();

            if (!$task) {
                return response()->json([
                    'status' => false,
                    'message' => 'Task not found.'
                ]);
            }

            $data['status'] = $request->status ?? $task->status;

            DB::table('tasks')
                ->where('id', $request->id)
                ->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Task Updated Successfully',
                'id' => $id
            ]);
        }


        $data['admin_id'] = $admin_id;
        $data['status'] = 1;

        $id = DB::table('tasks')->insertGetId($data);

        return response()->json([
            'status' => true,
            'message' => 'Task Added Successfully',
            'id' => $id
        ]);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function tasklistdata(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $userId = $payload['sub'];

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $search = $request->search;

        $perPage = $request->per_page ?? 10;

        $query = DB::table('tasks')
            ->leftJoin('employees', 'employees.id', '=', 'tasks.employeeid')
            ->leftJoin('insurancecompany', function ($join) {
                $join->on('insurancecompany.id', '=', 'tasks.insurance_company')
                    ->where('tasks.whone', '=', 'Insurance Company');
            })
            ->leftJoin('agents', function ($join) {
                $join->on('agents.id', '=', 'tasks.insurance_company')
                    ->where('tasks.whone', '=', 'Agent / Agency');
            })
            ->leftJoin('customers as members', function ($join) {
                $join->on('members.id', '=', 'tasks.insurance_company')
                    ->where('tasks.whone', '=', 'Member');
            })
            ->select('tasks.*');

        // ================= SEARCH FILTER =================

        if (!empty($search)) {

    $query->where(function ($q) use ($search) {

        $q->where('tasks.priority', 'LIKE', "%{$search}%")
          ->orWhere('tasks.title', 'LIKE', "%{$search}%")
          ->orWhere('tasks.content', 'LIKE', "%{$search}%")
          ->orWhere('tasks.duedate', 'LIKE', "%{$search}%")
          ->orWhere('tasks.day', 'LIKE', "%{$search}%")
          ->orWhere('tasks.creattiondate', 'LIKE', "%{$search}%")
          ->orWhere('tasks.time', 'LIKE', "%{$search}%")
          ->orWhere('tasks.work_status', 'LIKE', "%{$search}%")
          ->orWhere('tasks.whone', 'LIKE', "%{$search}%")

          // Employee
          ->orWhere('employees.fname', 'LIKE', "%{$search}%")
          ->orWhere('employees.mname', 'LIKE', "%{$search}%")
          ->orWhere('employees.lname', 'LIKE', "%{$search}%")
          ->orWhere(DB::raw("CONCAT(employees.fname,' ',employees.mname,' ',employees.lname)"), 'LIKE', "%{$search}%")

          // Insurance Company
          ->orWhere('insurancecompany.company_name', 'LIKE', "%{$search}%")
          ->orWhere('insurancecompany.insuranceid', 'LIKE', "%{$search}%")

          // Agent
          ->orWhere('agents.agent_id', 'LIKE', "%{$search}%")
          ->orWhere('agents.fname', 'LIKE', "%{$search}%")
          ->orWhere('agents.lname', 'LIKE', "%{$search}%")
          ->orWhere(DB::raw("CONCAT(agents.fname,' ',agents.lname)"), 'LIKE', "%{$search}%")

          // Member
          ->orWhere('members.filename', 'LIKE', "%{$search}%")
          ->orWhere('members.fname', 'LIKE', "%{$search}%")
          ->orWhere('members.lname', 'LIKE', "%{$search}%")
          ->orWhere(DB::raw("CONCAT(members.fname,' ',members.lname)"), 'LIKE', "%{$search}%");
    });
}

        // ================= PAGINATE =================

        $tasks = $query
                    ->orderBy('work_status', 'ASC')
                    ->paginate($perPage);

        // ================= SETTINGS =================

        $color = DB::table('general_settings')->first();

        // ================= DATA =================

        $data = [];

        foreach ($tasks as $com) {

            // ================= PRIORITY COLOR =================

            $priority_color = '';

            if ($com->priority == "Regular") {

                $priority_color = $color->Regular ?? '';

            }

            else if ($com->priority == "Very Urgent") {

                $priority_color = $color->veryurgent ?? '';

            }

            else if ($com->priority == "Urgent") {

                $priority_color = $color->Urgent ?? '';
            }

            // ================= EMPLOYEE =================

            $employee = DB::table('employees')
                            ->where('id', $com->employeeid)
                            ->first();

            $employee_name = '';

            if ($employee) {

                $employee_name = ucwords(

                    ($employee->fname ?? '') . ' ' .
                    ($employee->mname ?? '') . ' ' .
                    ($employee->lname ?? '')

                );
            }

            // ================= CLIENT DATA =================

                $for_whom = '';
                $for_whom_type = '';
                $for_whom_id = '';       // Database ID
                $for_whom_name = '';     // Display Name

                if ($com->whone == 'Insurance Company') {

                    $insurancecompany = DB::table('insurancecompany')
                        ->where('id', $com->insurance_company)
                        ->first();

                    if ($insurancecompany) {

                        $for_whom_type = 'Insurance Company';
                        $for_whom_id   = $insurancecompany->id; // Database ID

                        $for_whom_name =
                            ($insurancecompany->insuranceid ?? '') .
                            ' Insurance Company (' .
                            ($insurancecompany->company_name ?? '') .
                            ')';

                        $for_whom = $for_whom_name;
                    }

                } elseif ($com->whone == 'Agent / Agency') {

                    $agent = DB::table('agents')
                        ->where('id', $com->insurance_company)
                        ->first();

                    if ($agent) {

                        $for_whom_type = 'Agent / Agency';
                        $for_whom_id   = $agent->id; // Database ID

                        $for_whom_name =
                            ($agent->agent_id ?? '') .
                            ' Agent (' .
                            trim(($agent->fname ?? '') . ' ' . ($agent->lname ?? '')) .
                            ')';

                        $for_whom = $for_whom_name;
                    }

                } elseif ($com->whone == 'Member') {

                    $member = DB::table('customers')
                        ->where('id', $com->insurance_company)
                        ->first();

                    if ($member) {

                        $for_whom_type = 'Member';
                        $for_whom_id   = $member->id; // Database ID

                        $for_whom_name =
                            ($member->filename ?? '') .
                            ' Member (' .
                            trim(($member->fname ?? '') . ' ' . ($member->lname ?? '')) .
                            ')';

                        $for_whom = $for_whom_name;
                    }

                } else {

                    $for_whom_type = 'Other';
                    $for_whom_id   = '';
                    $for_whom_name = $com->insurance_company ?? '';
                    $for_whom = $for_whom_name;
                }

            // ================= ASSIGN BY =================

            $assign_by = '';

            if ($com->admin_id) {

                $assign_by =
                    $user->first_name . ' ' .
                    $user->last_name;

            } else {

                $assign_by =
                    ($employee->nametype ?? '') . ' ' .
                    ($employee->fname ?? '') . ' ' .
                    ($employee->lname ?? '');
            }

            // ================= STATUS =================

            $todaywork = DB::table('todays_work')
                            ->where('emp_id', $com->employeeid)
                            ->where('clientid', $com->insurance_company)
                            ->where('type', $com->title)
                            ->orderby('id', 'desc')
                            ->first();

            $status = '';

            $status_color = '';

            if (isset($todaywork)) {

                if ($todaywork->work_status == null) {

                    $status = "Work Started";

                    $status_color = '#FFFF00';

                }

                else if ($todaywork->work_status == 'Work Under Process') {

                    $status = "Work Under Process";

                    $status_color = '#5b67a4';
                }

                elseif ($todaywork->work_status == 'Work Hold') {

                    $status = "Work Hold";

                    $status_color = '#5b67a4';
                }

                elseif ($todaywork->work_status == 'Discussion') {

                    $status = "Discussion";

                    $status_color = '#5b67a4';
                }

                elseif ($todaywork->work_status == 'Ready for Cheked') {

                    $status = "Done";

                    $status_color = $color->Work_Status_done ?? '';
                }

            }

            else {

                if ($com->status == 1) {

                    $status = "Send";

                    $status_color =
                        $color->Work_Status_ColorPlaningsend ?? '';
                }

                elseif ($com->status == 2) {

                    $status = "Received";

                    $status_color =
                        $color->Work_Status_ColorPlaningsend ?? '';
                }

                elseif ($com->status == 3) {

                    $status = "On Hold";

                    $status_color =
                        $color->Work_Status_ColorWork_Hold ?? '';
                }

                elseif ($com->status == 4) {

                    $status = "Under Process";

                    $status_color =
                        $color->Work_Status_ColorWork_U_P ?? '';
                }

                elseif ($com->status == 5) {

                    $status = "Waiting";

                    $status_color =
                        $color->Work_Status_ColorPlaningwaiting ?? '';
                }

                elseif ($com->status == 6) {

                    $status = "Done";

                    $status_color =
                        $color->Work_Status_done ?? '';
                }
            }

            // ================= DATA ARRAY =================

            $data[] = [

                'id' => $com->id,

                'date' => !empty($com->created_at)
                    ? date(
                        'm/d/Y',
                        strtotime($com->created_at)
                    )
                    : '',

                'time' => $com->time,

                'day' => $com->day,

                'priority' => $com->priority,

                'priority_color' => $priority_color,

                'employee_id' => $com->employeeid,

                'employee_name' => $employee_name,

                // 'for_whom' => $for_whom,
                'for_whom_type' => $for_whom_type,
                'for_whom_id'   => $for_whom_id,
                // 'for_whom_name' => $for_whom_name,
                'for_whom_name'      => $for_whom,

                'subject' => $com->title,

                'assign_by' => $assign_by,

                'status' => $status,

                'status_color' => $status_color,

                'due_date' => !empty($com->duedate)
                    ? date(
                        'm/d/Y',
                        strtotime($com->duedate)
                    )
                    : '',

                'description' => strip_tags($com->content),

                'work_status' => $com->work_status,

                'created_at' => !empty($com->created_at)
                    ? date(
                        'm/d/Y h:i A',
                        strtotime($com->created_at)
                    )
                    : '',

                'updated_at' => !empty($com->updated_at)
                    ? date(
                        'm/d/Y h:i A',
                        strtotime($com->updated_at)
                    )
                    : ''

            ];
        }

        // ================= RESPONSE =================

        return response()->json([

            'status' => true,

            'message' => 'Task list fetched successfully',

            'current_page' => $tasks->currentPage(),

            'last_page' => $tasks->lastPage(),

            'per_page' => $tasks->perPage(),

            'total' => $tasks->total(),

            'data' => $data

        ]);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    } 
    catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function taskdeletedata(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $task = DB::table('tasks')->where('id', $request->id)->first();

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Task not found.'
            ], 404);
        }

        DB::table('tasks')->where('id', $request->id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Task Deleted Successfully'
        ]);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    }catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function taskStatusList()
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $colors = DB::table('general_settings')->first();

        $data = [

            [
                'id' => 1,
                'title' => 'Send',
                'color' => $colors->Work_Status_ColorPlaningsend ?? ''
            ],

            [
                'id' => 2,
                'title' => 'Received',
                'color' => $colors->Work_Status_ColorPlaningreceived ?? ''
            ],

            [
                'id' => 3,
                'title' => 'On Hold',
                'color' => $colors->Work_Status_ColorOn_Hold ?? ''
            ],

            [
                'id' => 4,
                'title' => 'Under Process',
                'color' => $colors->Work_Status_ColorPlaningunder_process ?? ''
            ],

            [
                'id' => 5,
                'title' => 'Waiting',
                'color' => $colors->Work_Status_ColorPlaningwaiting ?? ''
            ],

            [
                'id' => 6,
                'title' => 'Done',
                'color' => $colors->Work_Status_ColorPlaningwaitingdone ?? ''
            ],

        ];

        return response()->json([
            'status' => true,
            'message' => 'Task Status List',
            'data' => $data
        ]);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    }catch (\Exception $e) {

    return response()->json([
        'status' => false,
        'message' => $e->getMessage()
    ], 500);
    }
}

public function taskHistoryList(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $task = DB::table('tasks')->where('id', $request->taskid)->first();

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Task not found.'
            ], 404);
        }

        $search = $request->search;
        $perPage = $request->per_page ?? 10;

        $query = DB::table('todays_work')
            ->where('emp_id', $task->employeeid)
            ->where('clientid', $task->insurance_company)
            ->where('type', $task->title);

        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('start_time', 'LIKE', "%{$search}%")
                  ->orWhere('end_time', 'LIKE', "%{$search}%")
                  ->orWhere('total_time', 'LIKE', "%{$search}%")
                  ->orWhere('work_status', 'LIKE', "%{$search}%");
            });
        }

        $history = $query->orderBy('id', 'DESC')->paginate($perPage);

        $data = [];

        foreach ($history as $key => $work) {

            $date = '';
            $start_time = '';
            $end_time = '';
            $hours = '';

            if (!empty($work->start_time)) {

                $start = explode(',', $work->start_time);

                $date = $start[0] ?? '';

                if (isset($start[1])) {
                    $time = explode(':', trim($start[1]));
                    $start_time = ($time[0] ?? '00') . ':' . ($time[1] ?? '00');
                }
            }

            if (!empty($work->end_time)) {

                $end = explode(',', $work->end_time);

                if (isset($end[1])) {
                    $time = explode(':', trim($end[1]));
                    $end_time = ($time[0] ?? '00') . ':' . ($time[1] ?? '00');
                }
            }

            if (!empty($work->total_time)) {

                preg_match('/(\d+)\s*hours\s*(\d+)\s*minutes\s*(\d+)\s*seconds/i', $work->total_time, $matches);

                $hour = str_pad($matches[1] ?? 0, 2, '0', STR_PAD_LEFT);
                $minute = str_pad($matches[2] ?? 0, 2, '0', STR_PAD_LEFT);

                $hours = $hour . ':' . $minute;
            }

            $data[] = [

                'id' => $work->id,

                'sr_no' => $key + 1 + (($history->currentPage() - 1) * $history->perPage()),

                'date' => $date,

                'start_time' => $start_time,

                'end_time' => $end_time,

                'hours' => $hours,

                'work_status' => $work->work_status,

                'created_at' => !empty($work->created_at)
                    ? date('m/d/Y h:i A', strtotime($work->created_at))
                    : ''

            ];
        }

        return response()->json([

            'status' => true,

            'message' => 'Task history fetched successfully.',

            'current_page' => $history->currentPage(),

            'last_page' => $history->lastPage(),

            'per_page' => $history->perPage(),

            'total' => $history->total(),

            'data' => $data

        ]);

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function employeeidget(Request $request)
{
    try {
    $token = JWTAuth::getToken();
    $payload = JWTAuth::getPayload($token)->toArray();
    $admin_id = $payload['sub'];

    $user = User::find($admin_id);

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found.'
        ], 404);
    }

    if ($request->type == 'Employee') {

        $lastRecord = DB::table('employees')->where('type', 'Employee')->orderBy('id', 'DESC')->first();

        $nextNumber = 1;

        if ($lastRecord) {
            $parts = explode('-', $lastRecord->employee_id);

            if (count($parts) == 3) {
                $nextNumber = (int)$parts[2] + 1;
            }
        }

        $employeeId = 'DMI-EE-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

    } else {

        $lastRecord = DB::table('employees')->where('type', 'User')->orderBy('id', 'DESC')->first();

        $nextNumber = 1;

        if ($lastRecord) {
            $parts = explode('-', $lastRecord->employee_id);

            if (count($parts) == 3) {
                $nextNumber = (int)$parts[2] + 1;
            }
        }

        $employeeId = 'DMI-US-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    return response()->json([
        'status' => true,
        'message' => 'Data fetched successfully.',
        'data' => [
            'type' => $request->type,
            'employee_id' => $employeeId
        ]
    ]);
    } catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function employeeAddUpdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

       // Email Check
        $email = $request->dmiemail;

        if ($request->filled('id')) {

            $emailExists = DB::table('employees')
                ->where('email', $email)
                ->where('id', '!=', $request->id)
                ->exists();

        } else {

            $emailExists = DB::table('employees')
                ->where('email', $email)
                ->exists();
        }

        if ($emailExists) {
            return response()->json([
                'status' => false,
                'message' => 'Email already exists.'
            ]);
        }


        // Upload Photo
        $photo = '';

        if ($request->hasFile('photo')) {

            $file = $request->file('photo');

            $destinationPath = storage_path('employeeimage');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move($destinationPath, $filename);

            $photo = asset('storage/employeeimage/'.$filename);
        }


        // Generate Employee/User ID
        if (!$request->filled('id')) {

            $lastRecord = DB::table('employees')
                ->where('type', $request->type)
                ->orderByDesc('id')
                ->first();

            $number = 1;

            if ($lastRecord) {
                $parts = explode('-', $lastRecord->employee_id);
                if (count($parts) == 3) {
                    $number = (int)$parts[2] + 1;
                }
            }

            $employee_id = $request->type == 'Employee'
                ? 'DMI-EE-' . str_pad($number, 4, '0', STR_PAD_LEFT)
                : 'DMI-US-' . str_pad($number, 4, '0', STR_PAD_LEFT);

        } else {

            $employee = DB::table('employees')->where('id', $request->id)->first();

            if (!$employee) {
                return response()->json([
                    'status' => false,
                    'message' => 'Employee not found.'
                ]);
            }

            $employee_id = $employee->employee_id;

            if (empty($photo)) {
                $photo = $employee->photo;
            }
        }


        // Data
        $data = [
            'employee_id'      => $employee_id,
            'type'             => $request->type,
            'fname'            => $request->fname,
            'mname'            => $request->mname,
            'lname'            => $request->lname,
            'address1'         => $request->address1,
            'address2'         => $request->address2,
            'city'             => $request->city,
            'state'            => $request->state,
            'zip'              => $request->zip,
            'country'          => $request->country,

            'telephone1'       => $request->telephone1,
            'telephone2'       => $request->telephone2,

            'ext1'             => $request->ext1,
            'ext2'             => $request->ext2,

            'telephone_type1'  => $request->telephonetype1,
            'telephone_type2'  => $request->telephonetype2,

            'email'            => $request->dmiemail,
            'personalemail'    => $request->personalemail,

            'photo'            => $photo,
            'nametype'         => $request->nametype,

            'status'           => $request->status,
            'team'             => $request->nickname,

            // 'dmitelephone'     => $request->dmitelephone,
            // 'dmiext'           => $request->dmiext,
            'fax'              => $request->fax,

            'updated_at'       => now(),
        ];


        // Update
        if ($request->filled('id')) {

            $id = $request->id;

            DB::table('employees')
                ->where('id', $id)
                ->update($data);


            if ($request->status == '1') {

                $password  = $this->generateStrongPassword();
                $password1 = bcrypt($password);
                $npassword = $password;
                $cc = 'info@vimboce.com';

                if ($request->type == 'Employee') {
                    $mail_template = 'employe';
                    $subject = 'Do My Insurance Employee Registration';
                    $subject1 = 'Do My Insurance';
                } else {
                    $mail_template = 'user';
                    $subject = 'Do My Insurance User Registration';
                    $subject1 = 'Do My Insurance';
                }

                $mailData = [
                    'email'      => $request->dmiemail,
                    'subject'    => $subject,
                    'subject1'   => $subject1,
                    'firstName'  => $request->fname,
                    'from'       => 'support@businesssolutionteam.com',
                    'password'   => $password,
                    'type'       => $cc,
                ];

                Mail::send('Mohan-BA-Admin/employeeemail/'.$mail_template, $mailData, function ($message) use ($mailData) {

                    $message->to($mailData['email'])
                            ->from(
                                $mailData['from'],
                                $mailData['subject1'],
                                $mailData['password'],
                                $mailData['type']
                            )
                            ->subject($mailData['subject']);
                });

                DB::table('employees')
                    ->where('id', $id)
                    ->update([
                        'password'  => $password1,
                        'npassword' => $npassword,
                    ]);
            }

            $message = "Employee updated successfully.";

        }
        // Add
        else {

            $data['first_time_login'] = 1;
            $data['created_at'] = now();

            DB::table('employees')->insert($data);

            $message = "Employee added successfully.";
        }

        return response()->json([
            'status' => true,
            'message' => $message,
            'employee_id' => $employee_id
        ]);

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function employeeteamlist()
{
   try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }
        $teams = Teams::orderBy('team', 'ASC')->select('id', 'team as title')->get();

        return response()->json([
            'status' => true,
            'message' => 'Team list fetched successfully.',
            'data' => $teams
        ], 200);

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function teamAddUpdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        if (!empty($request->id)) {

            $exists = Teams::where('team', $request->team)
                ->where('id', '!=', $request->id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => false,
                    'message' => 'Team already exists.'
                ]);
            }

            $team = Teams::find($request->id);
            $team->team = $request->team;
            $team->save();

            return response()->json([
                'status' => true,
                'message' => 'Team updated successfully.',
                //'data' => $team
            ]);
        } else {

            // Add
            $exists = Teams::where('team', $request->team)->exists();

            if ($exists) {
                return response()->json([
                    'status' => false,
                    'message' => 'Team already exists.'
                ]);
            }

            $team = new Teams();
            $team->team = $request->team;
            $team->save();

            return response()->json([
                'status' => true,
                'message' => 'Team added successfully.',
                //'data' => $team
            ]);
        }

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function teamDelete(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }
        
        $team = Teams::find($request->id);

        if (!$team) {
            return response()->json([
                'status' => false,
                'message' => 'Team not found.'
            ], 404);
        }

        $team->delete();

        return response()->json([
            'status' => true,
            'message' => 'Team deleted successfully.'
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function generateStrongPassword($length = 9, $add_dashes = false, $available_sets = 'luds')
{
    $sets = [];

    if (strpos($available_sets, 'l') !== false)
        $sets[] = 'abcdefghjkmnpqrstuvwxyz';

    if (strpos($available_sets, 'u') !== false)
        $sets[] = 'ABCDEFGHJKMNPQRSTUVWXYZ';

    if (strpos($available_sets, 'd') !== false)
        $sets[] = '23456789';

    if (strpos($available_sets, 's') !== false)
        $sets[] = '!@#$%&*?';

    $all = '';
    $password = '';

    foreach ($sets as $set) {
        $chars = str_split($set);
        $password .= $chars[array_rand($chars)];
        $all .= $set;
    }

    $all = str_split($all);

    for ($i = 0; $i < $length - count($sets); $i++) {
        $password .= $all[array_rand($all)];
    }

    $password = str_shuffle($password);

    if (!$add_dashes) {
        return $password;
    }

    $dash_len = floor(sqrt($length));
    $dash_str = '';

    while (strlen($password) > $dash_len) {
        $dash_str .= substr($password, 0, $dash_len) . '-';
        $password = substr($password, $dash_len);
    }

    $dash_str .= $password;

    return $dash_str;
}

public function employeedeletedata(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $employee = DB::table('employees')->where('id', $request->id)->first();

        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found.'
            ], 404);
        }

        DB::table('employees')->where('id', $request->id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Employee deleted successfully.'
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function employeelistdata(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $query = DB::table('employees')
            ->where('status','!=',5)
            ->whereIn('type',['Employee','User']);

        if($request->filled('status')){

            if(strtolower($request->status) == 'active' || $request->status == 'active'){
                $query->where('status',1);
            }
            elseif(strtolower($request->status) == 'inactive' || $request->status == 'inactive'){
                $query->where('status','!=',1);
            }

        }

        //======================
        // Type Filter
        // Employee/User
        //======================

        if($request->filled('type')){

            if(in_array($request->type,['Employee','User'])){
                $query->where('type',$request->type);
            }

        }

        //======================
        // Search
        //======================

        if ($request->filled('search')) {

                $search = trim($request->search);

                $query->where(function ($q) use ($search) {

                    $q->where('employee_id', 'LIKE', "%{$search}%")
                    ->orWhere('fname', 'LIKE', "%{$search}%")
                    ->orWhere('mname', 'LIKE', "%{$search}%")
                    ->orWhere('lname', 'LIKE', "%{$search}%")
                    ->orWhere('telephone1', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhereRaw("CONCAT(fname,' ',mname,' ',lname) LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("CONCAT(fname,' ',lname) LIKE ?", ["%{$search}%"]);

                    if (strtolower($search) == 'active') {
                        $q->orWhere('status', 1);
                    }

                    if (strtolower($search) == 'inactive') {
                        $q->orWhere('status', '!=', 1);
                    }
                });
            }

            $perPage = $request->per_page ?? 10;

            $employees = $query
                ->paginate($perPage);

            $employees->getCollection()->transform(function ($row) {

                return [

                    'id' => $row->id,

                    'employee_type' => $row->type == 'Employee' ? 'EE' : 'U',

                    'employee_id' => $row->employee_id,

                    'type' => $row->type,

                    'status' => $row->status == 1 ? 'Active' : 'Inactive',

                    'status_value' => (int)$row->status,

                    'nametype' => $row->nametype,

                    'fname' => $row->fname,

                    'mname' => $row->mname,

                    'lname' => $row->lname,

                    'employee_name' => trim($row->fname.' '.$row->mname.' '.$row->lname),

                    'nickname' => $row->team,

                    'address1' => $row->address1,

                    'address2' => $row->address2,

                    'city' => $row->city,

                    'state' => $row->state,

                    'zip' => $row->zip,

                    'country' => $row->country,

                    'telephone1' => $row->telephone1,

                    'telephone2' => $row->telephone2,

                    'telephone' => $row->telephone1,

                    'telephone_type1' => $row->telephone_type1,

                    'telephone_type2' => $row->telephone_type2,

                    'ext1' => $row->ext1,

                    'ext2' => $row->ext2,

                    'fax' => $row->fax,

                    'email' => $row->email,

                    'personalemail' => $row->personalemail,

                    // 'dmitelephone' => $row->dmitelephone,

                    // 'dmiext' => $row->dmiext,

                    'photo' => $row->photo,

                    'password' => $row->password,

                    'npassword' => $row->npassword,

                    'first_time_login' => $row->first_time_login,

                    'created_at' => $row->created_at,

                    'updated_at' => $row->updated_at,

                ];

            });

        return response()->json([

            'status' => true,

            'message' => 'Employee list.',

            'current_page' => $employees->currentPage(),

            'last_page' => $employees->lastPage(),

            'per_page' => $employees->perPage(),

            'total' => $employees->total(),

            'data' => $employees->items()

        ]);

    }
    catch (TokenExpiredException $e) {

        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    }
    catch (\Exception $e) {

        return response()->json([
            'status'=>false,
            'message'=>$e->getMessage()
        ],500);

    }
}

public function getAgentDmiId(Request $request)
    {
        try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }
        $type = $request->type; 

        if ($type == 'Agency') {
            $prefix = 'AGC';
        } else {
            $prefix = 'AG';
        }

        $lastAgent = DB::table('agents')
            ->where('usertype', $type)
            ->where('agent_id', 'LIKE', 'DMI-' . $prefix . '-%')
            ->orderBy('id', 'DESC')
            ->first();

        if ($lastAgent) {

            $parts = explode('-', $lastAgent->agent_id);

            $lastNumber = (int)$parts[2];

            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        } else {

            $nextNumber = '0001';

        }

        return response()->json([
            'status' => true,
            'agent_id' => "DMI-{$prefix}-{$nextNumber}",
            'filename1' => 'DMI',
            'filename2' => $prefix,
            'filename3' => $nextNumber
        ]);
        }
    catch (TokenExpiredException $e) {

        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    }
    catch (\Exception $e) {

        return response()->json([
            'status'=>false,
            'message'=>$e->getMessage()
        ],500);

    }
    }

 public function agentAddUpdate(Request $request)
    {
        try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        if (empty($request->id)) {

        $agent = new agent_admin();

        $agent->agent_id = $request->dmiid;
        $agent->usertype = $request->role;

        $agent->basic_address1 = $request->address1;
        $agent->basic_address2 = $request->address2;
        $agent->basic_country = $request->country;
        $agent->basic_city = $request->city;
        $agent->basic_state = $request->state;
        $agent->basic_zip = $request->zip;
        $agent->basic_telephone1 = $request->telephone1;
        $agent->basic_telephone2 = $request->telephone2;
        $agent->basic_ext1 = $request->ext1;
        $agent->basic_ext2 = $request->ext2;
        $agent->basic_telephone_type1 = $request->telephonetype1;
        $agent->basic_telephone_type2 = $request->telephonetype2;
        $agent->basic_email = $request->email;
        $agent->basic_fax = $request->fax;

        // $agent->same_physical = $request->billingphical;
        // $agent->physical_1 = $request->physical_address1;
        // $agent->physical_2 = $request->physical_address2;
        // $agent->physical_city = $request->physical_city;
        // $agent->physical_state = $request->physical_state;
        // $agent->physical_zip = $request->physical_zip;
        // $agent->physical_county = $request->physical_county;
        // $agent->physical_county_no = $request->physical_county_no;

        if ($request->type == 'Agent') {

            $agent->type = $request->nametype;
            $agent->fname = $request->fname;
            $agent->mname = $request->mname;
            $agent->lname = $request->lname;

        } else {

            $agent->company_name = $request->companyname;
            $agent->agency_name = $request->businessname;
        }

        // Password Generate
        $password = $this->generateStrongPassword();

        $agent->status = 0;
        $agent->password = bcrypt($password);
        $agent->newpassword = $password;
        $agent->first_time_login = 1;

        $agent->save();

        // Contact Info Save
        DB::table('agent_contact_info')->insert([

            'agent_id' => $agent->id,
            'nametype' => $request->nametype,
            'fname' => $request->fname,
            'mname' => $request->mname,
            'lname' => $request->lname,
            'address1' => $request->address1,
            'address2' => $request->address2,
            'country' => $request->country,
            'city' => $request->city,
            'state' => $request->state,
            'zip' => $request->zip,
            'telephone1' => $request->telephone1,
            'telephone1_type' => $request->telephonetype1,
            'ext1' => $request->ext1,
            'telephone2' => $request->telephone2,
            'telephone2_type' => $request->telephonetype2,
            'ext2' => $request->ext2,
            'fax' => $request->fax,
            'email' => $request->email,
        ]);

        // Send Mail
        //$cc = "siddharth.sheth@meghtechnologies.com";

      $data = [
            'email'     => $request->email,
            'firstName' => $request->fname,
            'password'  => $password,
        ];

        Mail::send('Mohan-BA-Admin/email/agent_register', $data, function ($message) use ($data) {

            $message->to($data['email']);
            $message->subject('Do My Insurance Agent Username and Password.');

        });

        return response()->json([
            'status' => true,
            'message' => 'Agent added successfully.',
            'id' => $agent->id,
        ]);
        }else {

        $agent = agent_admin::find($request->id);

        if (!$agent) {
            return response()->json([
                'status' => false,
                'message' => 'Agent not found.'
            ], 404);
        }

        $agent->agent_id = $request->dmiid;
        $agent->usertype = $request->role;

        $agent->basic_address1 = $request->address1;
        $agent->basic_address2 = $request->address2;
        $agent->basic_country = $request->country;
        $agent->basic_city = $request->city;
        $agent->basic_state = $request->state;
        $agent->basic_zip = $request->zip;
        $agent->basic_telephone1 = $request->telephone1;
        $agent->basic_telephone2 = $request->telephone2;
        $agent->basic_ext1 = $request->ext1;
        $agent->basic_ext2 = $request->ext2;
        $agent->basic_telephone_type1 = $request->telephonetype1;
        $agent->basic_telephone_type2 = $request->telephonetype2;
        $agent->basic_email = $request->email;
        $agent->basic_fax = $request->fax;

        $agent->same_physical = $request->billingphical;
        $agent->physical_1 = $request->physical_address1;
        $agent->physical_2 = $request->physical_address2;
        $agent->physical_city = $request->physical_city;
        $agent->physical_state = $request->physical_state;
        $agent->physical_zip = $request->physical_zip;
        $agent->physical_county = $request->physical_county;
        $agent->physical_county_no = $request->physical_county_no;

        $agent->status = $request->status;

        if ($request->type == 'Agent') {

            $agent->type = $request->nametype;
            $agent->fname = $request->fname;
            $agent->mname = $request->mname;
            $agent->lname = $request->lname;

            $agent->company_name = null;
            $agent->agency_name = null;

        } else {

            $agent->company_name = $request->companyname;
            $agent->agency_name = $request->businessname;

            $agent->fname = null;
            $agent->mname = null;
            $agent->lname = null;
        }

        $agent->save();

        DB::table('agent_contact_info')
            ->where('agent_id', $agent->id)
            ->update([

                'nametype' => $request->nametype,
                'fname' => $request->fname,
                'mname' => $request->mname,
                'lname' => $request->lname,
                'address1' => $request->address1,
                'address2' => $request->address2,
                'country' => $request->country,
                'city' => $request->city,
                'state' => $request->state,
                'zip' => $request->zip,
                'telephone1' => $request->telephone1,
                'telephone1_type' => $request->telephonetype1,
                'ext1' => $request->ext1,
                'telephone2' => $request->telephone2,
                'telephone2_type' => $request->telephonetype2,
                'ext2' => $request->ext2,
                'fax' => $request->fax,
                'email' => $request->email,

            ]);

        return response()->json([
            'status' => true,
            'message' => 'Agent updated successfully.',
            'id' => $agent->id
        ]);
    }

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function agentListData(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $query = agent_admin::query();

        if ($request->filled('status') && strtolower($request->status) != 'all') {

            $status = strtolower(trim($request->status));

            if ($status == 'active') {
                $query->where('status', 1);
            } elseif ($status == 'inactive') {
                $query->where('status', 0);
            } elseif ($status == 'hold') {
                $query->where('status', 2);
            }
        }

       
       if ($request->filled('type') && strtolower($request->type) != 'all') {

            $query->where('usertype', ucfirst(strtolower(trim($request->type))));
        }

        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('agent_id', 'LIKE', "%{$search}%")
                  ->orWhere('fname', 'LIKE', "%{$search}%")
                  ->orWhere('mname', 'LIKE', "%{$search}%")
                  ->orWhere('lname', 'LIKE', "%{$search}%")
                  ->orWhere('company_name', 'LIKE', "%{$search}%") 
                  ->orWhere('usertype', 'LIKE', "%{$search}%")
                  ->orWhere('basic_email', 'LIKE', "%{$search}%")
                  ->orWhere('basic_telephone1', 'LIKE', "%{$search}%")
                  ->orWhereRaw("
                CASE
                    WHEN status = 1 THEN 'Active'
                    WHEN status = 0 THEN 'Inactive'
                    WHEN status = 2 THEN 'Hold'
                    END LIKE ?
            ", ["%{$search}%"]);
            });
        }

       
        $perPage = $request->per_page ?? 10;

        $agents = $query->orderBy('id', 'DESC')->paginate($perPage);

        $data = [];

        foreach ($agents as $row) {

            if ($row->usertype == "Agent") {
                $name = trim($row->fname.' '.$row->mname.' '.$row->lname);
            } else {
                $name = $row->company_name;
            }

            switch ($row->status) {
                case 1:
                    $status = "Active";
                    break;
                case 2:
                    $status = "Hold";
                    break;
                default:
                    $status = "Inactive";
                    break;
            }

            $industry = DB::table('commercial_industry')
                        ->where('agent',$row->id)
                        ->exists();

            $bond = DB::table('commercial_bond')
                    ->where('agent',$row->id)
                    ->exists();

            $health = DB::table('commercial_health')
                    ->where('agent',$row->id)
                    ->exists();

            $anuity = DB::table('commercial_anuity')
                    ->where('agent',$row->id)
                    ->exists();

            $life = DB::table('commercial_life')
                    ->where('agent',$row->id)
                    ->exists();

            $agency = DB::table('Agencyagent')
                    ->where('agency_id',$row->id)
                    ->exists();

            $can_delete = !($industry || $bond || $health || $anuity || $life || $agency);

            $data[] = [

                'id' => $row->id,
                'agent_id' => $row->agent_id,
                'type' => $row->usertype,
                'agent_company_name' => $name,
                'agent_business_name' => $row->agency_name,
                'address1' => $row->basic_address1,
                'address2' => $row->basic_address2,
                'country' => $row->basic_country,
                'city' => $row->basic_city,
                'state' => $row->basic_state,
                'zip' => $row->basic_zip,
                'telephone1' => $row->basic_telephone1,
                'telephone2' => $row->basic_telephone2,
                'ext1' => $row->basic_ext1,
                'ext2' => $row->basic_ext2,
                'telephone_type1' => $row->basic_telephone_type1,
                'telephone_type2' => $row->basic_telephone_type2,
                'fax' => $row->basic_fax,
                'email' => $row->basic_email,
                'same_physical' => $row->same_physical,
                'physical_1' => $row->physical_1,
                'physical_2' => $row->physical_2,
                'physical_city' => $row->physical_city,
                'physical_state' => $row->physical_state,
                'physical_zip' => $row->physical_zip,
                'physical_county' => $row->physical_county,
                'physical_county_no' => $row->physical_county_no,
                'status' => $status,
                'status_value' => $row->status,
                'is_delete' => $can_delete,

            ];
        }

        return response()->json([
            'status' => true,
            'message' => 'Agent List',
            'current_page' => $agents->currentPage(),
            'last_page' => $agents->lastPage(),
            'per_page' => $agents->perPage(),
            'total' => $agents->total(),
            'data' => $data
        ]);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function agentDeleteData(Request $request)
{
   try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $agent = agent_admin::find($request->id);

        if (!$agent) {
            return response()->json([
                'status' => false,
                'message' => 'Agent not found.'
            ], 404);
        }

        $agent->delete();

        return response()->json([
            'status' => true,
            'message' => 'Successfully Deleted Agent.'
        ], 200);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function memberAddUpdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        // $cus_id = $request->filename1 . '-' .
        //           $request->filename2 . '-' .
        //           $request->filename3 . '-' .
        //           $request->filename4 . '-' .
        //           $request->filename5;
        DB::beginTransaction();
        $faxbli1 = ($request->faxbli1 == 'on' || $request->faxbli1 == 1) ? 1 : 0;
        $emailbli1 = ($request->emailbli1 == 'on' || $request->emailbli1 == 1) ? 1 : 0;
        $isUpdate = !empty($request->id);
        if ($isUpdate){
            $customer = customer::find($request->id);
            if (!$customer) {
                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Customer not found.'
                ], 404);
            }
            
            $password = $this->generateStrongPassword();
            $customer->filename          = $request->dmiid;
            $customer->businesstype      = $request->type;
            $customer->company_name      = $request->companyname;
            $customer->business_name     = $request->businessname;
            $customer->fname             = $request->fname;
            $customer->typename          = $request->nametype;
            $customer->productname       = $request->typeinsurance;
            $customer->mname             = $request->mname;
            $customer->lname             = $request->lname;
            $customer->address           = $request->address1;
            $customer->address1          = $request->address2;
            $customer->country           = $request->country;
            $customer->city              = $request->city;
            $customer->state             = $request->state;
            $customer->zip               = $request->zip;
            $customer->telephone1        = $request->telephone1;
            $customer->telephone1type    = $request->telephonetype1;
            $customer->telephone1ext     = $request->ext1;
            $customer->telephone2        = $request->telephone2;
            $customer->telephone2type    = $request->telephonetype2;
            $customer->telephone2ext     = $request->ext2;
            $customer->fax               = $request->fax;
            $customer->email             = $request->email; 
            $customer->websitenew           = $request->website;
            $customer->physical_county   = $request->countyname;
            $customer->physical_county_no  = $request->countyno;
            $customer->first_time_login  = 1;
            $customer->adminstatus       = $request->adminstatus . $request->adminstatuss;
            $customer->policystatus      = null;
            $customer->password          = bcrypt($password);
            $customer->newpassword       = $password;

            $customer->save();

            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'Customer not found.'
                ],404);
            }
        } else {
        $password = $this->generateStrongPassword();

        $customer = new customer();

        $customer->filename          = $request->dmiid;
        $customer->businesstype      = $request->type;
        $customer->company_name      = $request->companyname;
        $customer->business_name     = $request->businessname;
        $customer->fname             = $request->fname;
        $customer->typename          = $request->nametype;
        $customer->productname       = $request->typeinsurance;
        $customer->mname             = $request->mname;
        $customer->lname             = $request->lname;
        $customer->address           = $request->address1;
        $customer->address1          = $request->address2;
        $customer->country           = $request->country;
        $customer->city              = $request->city;
        $customer->state             = $request->state;
        $customer->zip               = $request->zip;
        $customer->telephone1        = $request->telephone1;
        $customer->telephone1type    = $request->telephonetype1;
        $customer->telephone1ext     = $request->ext1;
        $customer->telephone2        = $request->telephone2;
        $customer->telephone2type    = $request->telephonetype2;
        $customer->telephone2ext     = $request->ext2;
        $customer->fax               = $request->fax;
        $customer->email             = $request->email; 
        $customer->first_time_login  = 1;
        $customer->policystatus      = null;
        $customer->password          = bcrypt($password);
        $customer->newpassword       = $password;

        $customer->save();
    }

       $detail = DB::table('customers_detail')
            ->where('customerid', $customer->id)
            ->first();

            $data = [
                'dmimember_id'    => $request->dmiid.' (Primary)',
                'customerid'      => $customer->id,
                'nametype'        => $request->nametype,
                'first_name'      => $request->fname,
                'middle_name'     => $request->mname,
                'last_name'       => $request->lname,
                'con_address1'    => $request->address1,
                'con_address2'    => $request->address2,
                'city_1'          => $request->city,
                'state_1'         => $request->state,
                'zip_1'           => $request->zip,
                'telephone_1'     => $request->telephone1,
                'telephonetype_1' => $request->telephonetype1,
                'telephoneext_1'  => $request->ext1,
                'telephone_2'     => $request->telephone2,
                'telephonetype_2' => $request->telephonetype2,
                'telephoneext_2'  => $request->ext2,
                'contact_fax_1'   => $request->fax,
                'email_1'         => $request->email,
                'faxbli1'         => $faxbli1,
                'emailbli1'       => $emailbli1,
            ];

            if ($detail) {
                DB::table('customers_detail')
                    ->where('customerid', $customer->id)
                    ->update($data);
            } else {
                DB::table('customers_detail')->insert($data);
            }

        DB::commit();

        return response()->json([
            'status'  => true,
            'message' => $isUpdate
                ? 'Customer updated successfully.'
                : 'Customer added successfully.',
            'id' => $customer->id,
        ], $isUpdate ? 201 : 201);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    } catch (\Exception $e) {
         DB::rollBack();
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function getTypeOfInsurance(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $selectedValue = $request->type;

        if ($selectedValue == "Business") {

            $industries = DB::table('industries_master')
                ->select(
                    'id',
                    DB::raw('name as title')
                )
                ->orderBy('name', 'asc')
                ->get();

            $healthCategory = DB::table('helthcategory')
                ->where('product_type', 'Commercial')
                ->select(
                    'id',
                    DB::raw('name as title')
                )
                ->get();

            $data = $industries->merge($healthCategory);

        } else {

            $products = DB::table('products')
                ->whereIn('producttype', ['Personal', 'Life', 'Annuity'])
                ->select(
                    'id',
                    DB::raw('productname as title')
                )
                ->orderBy('productname', 'asc')
                ->get();

            $healthCategory = DB::table('helthcategory')
                ->where('product_type', 'Personal')
                ->select(
                    'id',
                    DB::raw('name as title')
                )
                ->get();

            $data = $products->merge($healthCategory);
        }

        return response()->json([
            'status' => true,
            'message' => 'Data fetched successfully.',
            'data' => $data
        ], 200);

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    }catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong.',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function memberDeleteData(Request $request)
{
   try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $customer = customer::find($request->id);

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'Customer not found.'
            ], 404);
        }

        // Delete customer details
        DB::table('customers_detail')
            ->where('customerid', $request->id)
            ->delete();

        // Delete customer notes
        DB::table('customers_notes')
            ->where('customerid', $request->id)
            ->delete();

        // Delete customer
        $customer->delete();

        return response()->json([
            'status' => true,
            'message' => 'Customer deleted successfully.'
        ], 200);

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    }catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong.',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function getMemberDmiId(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        // Business Type Code
        if ($request->type == "Business") {
            $typeCode = "B";
        } elseif ($request->type == "Personal") {
            $typeCode = "P";
        } elseif ($request->type == "Both (Com & Per)") {
            $typeCode = "CP"; 
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Type not found.'
            ], 404);
        }

        $record = Customer::where('businesstype', $request->type)
            ->where('country', $request->country)
            ->where('state', $request->state)
            ->orderBy(DB::raw("CAST(SUBSTRING_INDEX(filename,'-',-1) AS UNSIGNED)"), 'DESC')
            ->first();

        if ($record) {

            $parts = explode('-', $record->filename);

            $lastNumber = isset($parts[4]) ? (int)$parts[4] : 0;

            $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);

        } else {

            $nextNumber = "00001";
        }

        return response()->json([
            'status' => true,
            'message' => 'Member ID Generated Successfully.',
            'data' => [
                'filename1' => 'DMI',
                'filename2' => $typeCode,
                'filename3' => $request->country,
                'filename4' => $request->state,
                'filename5' => $nextNumber,
                'member_id' => 'DMI-'.$typeCode.'-'.$request->country.'-'.$request->state.'-'.$nextNumber
            ]
        ]);

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    }catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ],500);
    }
}

public function memberListData(Request $request)
{
     try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $query = Customer::query();

        // ================= Search =================
        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('filename', 'LIKE', "%{$search}%")
                  ->orWhereRaw("CONCAT(IFNULL(fname,''),' ',IFNULL(mname,''),' ',IFNULL(lname,'')) LIKE ?", ["%{$search}%"])
                  ->orWhere('company_name', 'LIKE', "%{$search}%")
                  ->orWhere('business_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('telephone1', 'LIKE', "%{$search}%");

            });
        }

        // ================= Business Type Filter =================
        if ($request->filled('type') &&
            strtolower($request->type) != 'all') {

            $query->where('businesstype', $request->type);
        }

        // ================= Status Filter =================
        if ($request->filled('status') &&
            strtolower($request->status) != 'all') {

            switch (strtolower($request->status)) {

                case 'active':
                    $query->where('adminstatus',1);
                    break;

                case 'inactive':
                    $query->where(function($q){
                        $q->where('adminstatus',0)
                          ->orWhereNull('adminstatus');
                    });
                    break;

                case 'hold':
                    $query->where('adminstatus',2);
                    break;

                case 'process':
                    $query->where('adminstatus',3);
                    break;

                case 'waiting_agent':
                    $query->where('adminstatus',4);
                    break;

                case 'waiting_member':
                    $query->where('adminstatus',5);
                    break;

                case 'waiting_insco':
                    $query->where('adminstatus',6);
                    break;
            }
        }

        // ================= Sorting =================
        $query->orderBy('filename','ASC');

        // ================= Pagination =================
        $perPage = $request->get('per_page',10);

        $customers = $query->paginate($perPage);

        return response()->json([
            'status' => true,
            'message' => 'Customer list fetched successfully.',
            'current_page' => $customers->currentPage(),
            'last_page' => $customers->lastPage(),
            'per_page' => $customers->perPage(),
            'total' => $customers->total(),
            'data' => $customers->items()
        ]);

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    }catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ],500);
    }
}

public function memberTypeEntity()
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $data = [
            ["title" => "CORPORATION"],
            ["title" => "INDIVIDUAL"],
            ["title" => "JOINT VENTURE"],
            ["title" => "LLC"],
            ["title" => "NOT FOR PROFIT ORG"],
            ["title" => "PARTNERSHIP"],
            ["title" => "SUBCHAPTER S CORPORATION"],
            ["title" => "TRUST"],
            ["title" => "Other"],
        ];

        return response()->json([
            'status' => true,
            'message' => 'Type of Entity list fetched successfully.',
            'data' => $data
        ], 200);

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    }catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ],500);
    }
}

public function complaintlistdata(Request $request)
{
    try {
        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $query = DB::table('complaint');

        // Search
        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('create_at', 'LIKE', "%{$search}%")
                  ->orWhere('subject', 'LIKE', "%{$search}%")
                  ->orWhere('complain_from', 'LIKE', "%{$search}%")
                  ->orWhere('views', 'LIKE', "%{$search}%");
                   if (stripos('In Process', $search) !== false) {
                        $q->orWhere('status', 1);
                    }

                    if (stripos('Work Allocate', $search) !== false) {
                        $q->orWhere('status', 2);
                    }

            });
        }

        $complaints = $query->paginate($request->get('per_page', 10));
                            

        // Format Response
        $data = [];

        foreach ($complaints as $row) {

            $data[] = [
                'id' => $row->id,
                'date' => date('m/d/Y', strtotime($row->create_at)),
                'subject' => $row->subject,
                'complain_from' => $row->complain_from,
                'views' => $row->views,
                'status' => $row->status,
                'status_text' => $row->status == 1 ? 'In Process' :
                                ($row->status == 2 ? 'Work Allocate' : ''),
            ];
        }

        return response()->json([
            'status' => true,
            'message' => 'Complaint list fetched successfully.',
            'current_page' => $complaints->currentPage(),
            'last_page' => $complaints->lastPage(),
            'per_page' => $complaints->perPage(),
            'total' => $complaints->total(),
            'data' => $data
        ]);

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    }catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ],500);
    }
}

public function complaintupdatedata(Request $request)
{
    try {
        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $complaint = DB::table('complaint')->where('id', $request->id)->first();

        if (!$complaint) {
            return response()->json([
                'status' => false,
                'message' => 'Complaint not found.'
            ], 404);
        }

        DB::table('complaint')
            ->where('id', $request->id)
            ->update([
                'status'        => $request->status,
            ]);

        return response()->json([
            'status' => true,
            'message' => 'Complaint updated successfully.'
        ], 200);

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    }catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ],500);
    }
}

public function complaintgetstatus()
{
    try {
        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $data = [
            [
                "id" => 1,
                "title" => "In Process"
            ],
            [
                "id" => 2,
                "title" => "Work Allocate"
            ]
        ];

        return response()->json([
            'status' => true,
            'message' => 'Complaint status list fetched successfully.',
            'data' => $data
        ], 200);

    } catch (TokenExpiredException $e) {
        return response()->json([
            'status'=>false,
            'message'=>'Token expired.'
        ],401);

    }catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ],500);
    }
}

public function conversationsheetsubjectaddupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        if ($request->id) {

            // UPDATE

            $relatedName = DB::table('relatednames')
                ->where('id', $request->id)
                ->first();

            if (!$relatedName) {

                return response()->json([

                    'status' => false,

                    'message' => 'Related name not found'

                ], 404);
            }

            // Duplicate Check
            $exists = DB::table('relatednames')
                ->where('relatednames', $request->subjectname)
                ->where('id', '!=', $request->id)
                ->exists();

            if ($exists) {

                return response()->json([

                    'status' => false,

                    'message' => 'Related name already exists'

                ]);
            }

            DB::table('relatednames')
                ->where('id', $request->id)
                ->update([

                    'relatednames' => $request->subjectname,

                    'updated_at' => now()

                ]);

            $message = 'Related name updated successfully';

            $id = $request->id;

        } else {

            // ADD

            $exists = DB::table('relatednames')
                ->where('relatednames', $request->subjectname)
                ->exists();

            if ($exists) {

                return response()->json([

                    'status' => false,

                    'message' => 'Related name already exists'

                ]);
            }

            $id = DB::table('relatednames')->insertGetId([

                'relatednames' => $request->subjectname,

                'created_at' => now(),

                'updated_at' => now()

            ]);

            $message = 'Related name added successfully';
        }


        return response()->json([

            'status' => true,

            'message' => $message,

        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function conversationsheetsubjectlist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $subjects = DB::table('relatednames')->get();

        $data = [];

        foreach ($subjects as $subject) {

            $data[] = [

                'id' => $subject->id,

                'title' => $subject->relatednames,
                
            ];
        }

        return response()->json([

            'status' => true,

            'message' => 'Conversation subject list fetched successfully',

            'data' => $data

        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function conversationsheetsubjectdelete(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $id = $request->id;
        $subject = DB::table('relatednames')
            ->where('id', $id)
            ->first();

        if (!$subject) {

            return response()->json([

                'status' => false,

                'message' => 'Subject not found'

            ], 404);
        }

       
        DB::table('relatednames')
            ->where('id', $id)
            ->delete();

        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'status' => true,

            'message' => 'Subject deleted successfully'

        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function conversationsheetaddupdate(Request $request)
{
    try {

        // ================= JWT Authentication =================
        $token = JWTAuth::getToken();

        if (!$token) {
            return response()->json([
                'status' => false,
                'message' => 'Token not provided.'
            ], 401);
        }

        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        // ================= User Type =================
        $insurancecompanyid = null;
        $employeeuserid = null;
        $customerid = null;
        $agentbrokerid = null;

        if (!empty($request->typenameid)) {

            switch ($request->type) {

                case 'Insurance Company':
                    $insurancecompanyid = $request->typenameid;
                    break;

                case 'EE-User':
                    $employeeuserid = $request->typenameid;
                    break;

                case 'Member':
                    $customerid = $request->typenameid;
                    break;

                case 'Agent/Agency':
                    $agentbrokerid = $request->typenameid;
                   
                    break;
            }
        }

        // ================= Data =================
        $data = [
            'creattiondate'      => $request->date,
            'day'                => $request->day,
            'time'               => $request->time,
            'type_user'          => $request->type,
            'insurancecompanyid' => $insurancecompanyid,
            'employeeuserid'     => $employeeuserid,
            'customerid'         => $customerid,
            'agentbrokerid'      => $agentbrokerid,
            'conrelatedname'     => $request->subject,
            // 'condescription'     => $request->withwhom,
            'withwhom'           => $request->withwhom,
            'othername'          => $request->othername,
            'connotes'           => $request->detail,
        ];

        // ================= UPDATE =================
        if (!empty($request->id)) {

            $conversation = DB::table('conversation_sheet')
                ->where('id', $request->id)
                ->first();

            if (!$conversation) {
                return response()->json([
                    'status' => false,
                    'message' => 'Conversation record not found.'
                ], 404);
            }

            DB::table('conversation_sheet')
                ->where('id', $request->id)
                ->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Conversation updated successfully.',
                'id'      => $request->id
            ], 200);
        }

        // ================= ADD =================
        $conversationId = DB::table('conversation_sheet')->insertGetId($data);

        return response()->json([
            'status' => true,
            'message' => 'Conversation added successfully.',
            'id'      => $conversationId
        ], 201);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired.'
        ], 401);

    } catch (TokenInvalidException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token invalid.'
        ], 401);

    } catch (JWTException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token absent.'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong.',
            'error'   => $e->getMessage()
        ], 500);
    }
}

public function conversationsheetgetwithwhom(Request $request)
{
   try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $agent_id = $request->id;
        $type = $request->type;

        switch ($type) {

            case 'Agent/Agency':
                $withwhoms = DB::table('agent_contact_info')
                    ->where('agent_id', $agent_id)
                    ->select('id','agent_id','nametype','fname','lname')
                    ->get();
                break;

            case 'Insurance Company':
                $withwhoms = DB::table('ins_contact_info')
                    ->where('ins_id', $agent_id)
                    ->select('id','ins_id','ins_name','ins_department')
                    ->get();
                break;

            case 'Member':
                $withwhoms = DB::table('customers_detail')
                    ->where('customerid', $agent_id)
                    ->select('id','nametype','first_name','last_name')
                    ->get();
                break;

            case 'EE-User':
                $withwhoms = collect([]);
                break;

            default:
                $withwhoms = collect([]);
                break;
        }

        return response()->json([
            'status'    => true,
            'message'   => 'Data fetched successfully.',
            'type'      => $type,
            'withwhoms' => $withwhoms
        ], 200);

    }catch (TokenExpiredException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Token expired'
            ], 401);
        } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function conversationsheetselectdatalist(Request $request)
    {
        try {

            $token = JWTAuth::getToken();
            $payload = JWTAuth::getPayload($token)->toArray();
            $admin_id = $payload['sub'];

            $user = User::find($admin_id);

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found.'
                ],404);
            }

            $type = $request->type;
            if($type == 'EE-User'){
                $agentBroker = DB::table('employees')->where('fname', '!=', '')->where('lname', '!=', '')->select('id','fname','mname','lname')->orderBy('fname', 'ASC')->get();
            }elseif($type == 'Insurance Company'){
                $agentBroker = DB::table('insurancecompany')->where('status','2')->select('id','company_name')->get();
            }elseif($type == 'Agent/Agency'){
               $agentBroker = DB::table('agents')->select('id','company_name')->get();
            }elseif($type == 'Member'){
                $agentBroker = DB::table('customers')->select('id','filename','company_name','telephone1')->get();
            }
            
            return response()->json([
                'status' => true,
                'message' => 'Data fetched Successfully',
                'data' => $agentBroker
            ]);

        }catch (TokenExpiredException $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Token expired'
                ], 401);
            } catch (\Exception $e) {

            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);
        }
 
}

public function notesheetsubjectaddupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        if ($request->id) {

            // UPDATE

            $relatedName = DB::table('notesrelateds')
                ->where('id', $request->id)
                ->first();

            if (!$relatedName) {

                return response()->json([

                    'status' => false,

                    'message' => 'Subject name not found'

                ], 404);
            }

            // Duplicate Check
            $exists = DB::table('notesrelateds')
                ->where('notesrelated', $request->subjectname)
                ->where('id', '!=', $request->id)
                ->exists();

            if ($exists) {

                return response()->json([

                    'status' => false,

                    'message' => 'Related name already exists'

                ]);
            }

            DB::table('notesrelateds')
                ->where('id', $request->id)
                ->update([

                    'notesrelated' => $request->subjectname,

                    'updated_at' => now()

                ]);

            $message = 'Data updated successfully';

            $id = $request->id;

        } else {

            // ADD

            $exists = DB::table('notesrelateds')
                ->where('notesrelated', $request->subjectname)
                ->exists();

            if ($exists) {

                return response()->json([

                    'status' => false,

                    'message' => 'Subject name already exists'

                ]);
            }

            $id = DB::table('notesrelateds')->insertGetId([

                'notesrelated' => $request->subjectname,

                'created_at' => now(),

                'updated_at' => now()

            ]);

            $message = 'Data added successfully';
        }


        return response()->json([

            'status' => true,

            'message' => $message,

        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function notesheetsubjectlist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $subjects = DB::table('notesrelateds')->get();

        $data = [];

        foreach ($subjects as $subject) {

            $data[] = [

                'id' => $subject->id,

                'title' => $subject->notesrelated,
                
            ];
        }

        return response()->json([

            'status' => true,

            'message' => 'Conversation subject list fetched successfully',

            'data' => $data

        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function notesheetsubjectdelete(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $id = $request->id;
        $subject = DB::table('notesrelateds')
            ->where('id', $id)
            ->first();

        if (!$subject) {

            return response()->json([

                'status' => false,

                'message' => 'Subject not found'

            ], 404);
        }

       
        DB::table('notesrelateds')
            ->where('id', $id)
            ->delete();

        return response()->json([

            'status' => true,

            'message' => 'Subject deleted successfully'

        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function notesheetaddupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $noteinsurancecompanyid = null;
        $noteemployeeuserid = null;
        $notecustomerid = null;
        $noteagentbrokerid = null;
        if (!empty($request->typenameid)) {

            switch ($request->type) {

                case 'Insurance Company':
                    $noteinsurancecompanyid = $request->typenameid;
                    break;

                case 'EE-User':
                    $noteemployeeuserid = $request->typenameid;
                    break;

                case 'Member':
                    $notecustomerid = $request->typenameid;
                    break;

                case 'Agent/Agency':
                    $noteagentbrokerid = $request->typenameid;
                   
                    break;
            }
        }

        $data = [
            'creattiondate'     => $request->date,
            'noteday'           => $request->day,
            'notetime'          => $request->time,
            'notetype_user'     => $request->type,
            'noteinsurancecompanyid' => $noteinsurancecompanyid,
            'noteemployeeuserid'     => $noteemployeeuserid,
            'notecustomerid'         => $notecustomerid,
            'noteagentbrokerid' => $noteagentbrokerid,
            'noterelated'       => $request->subject,
            'withwhomnote'      => $request->withwhom,
            'noteothername'     => $request->othername,
            'notes'             => $request->detail,
            'notesrelatedcat'   => $request->typeofnote,
        ];

        // UPDATE
        if (!empty($request->id)) {

            $note = DB::table('notes_sheet')
                ->where('id', $request->id)
                ->first();

            if (!$note) {
                return response()->json([
                    'status' => false,
                    'message' => 'Note record not found'
                ], 404);
            }

            DB::table('notes_sheet')
                ->where('id', $request->id)
                ->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Record Updated Successfully',
                'id'      => $request->id
            ]);
        }

        // ADD
        $noteId = DB::table('notes_sheet')
            ->insertGetId($data);

        return response()->json([
            'status' => true,
            'message' => 'Record Added Successfully',
            'id'      => $noteId
        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function adminhowtodoaddupdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        DB::beginTransaction();

        $finalstep = $request->finalstep ? 1 : 0;
        $view_access_ee_user = $request->view_access_ee_user ? 1 : 0;
        $access_for_client = $request->access_for_client ? 1 : 0;
        $access_for_client_employee = $request->access_for_client_employee ? 1 : 0;

        if (!empty($request->id)) {

            $howtodo = DB::table('howtodos')
                ->where('id', $request->id)
                ->first();

            if (!$howtodo) {
                return response()->json([
                    'status' => false,
                    'message' => 'How To Do not found'
                ]);
            }

            DB::table('howtodos')
                ->where('id', $request->id)
                ->update([
                    'subject' => $request->subject,
                    'website' => $request->website,
                    'telephone' => $request->telephone,
                    'software' => $request->software,
                    'finalstep' => $finalstep,
                    'view_access_ee_user' => $view_access_ee_user,
                    'access_for_client' => $access_for_client,
                    'access_for_client_employee' => $access_for_client_employee,
                    'updated_at' => now()
                ]);

            $howtodoId = $request->id;
            $message = 'How To Do updated successfully';
        }
        /*
        |--------------------------------------------------------------------------
        | INSERT HOWTODO
        |--------------------------------------------------------------------------
        */
        else {

            $howtodoIdText = $request->howtodoid;

            if (!empty($request->howtodoids)) {
                $howtodoIdText = $request->howtodoids . $request->howtodoid;
            }

            $howtodoId = DB::table('howtodos')->insertGetId([
                'howtodoid' => $howtodoIdText,
                'subject' => $request->subject,
                'website' => $request->website,
                'telephone' => $request->telephone,
                'software' => $request->software,
                'finalstep' => $finalstep,
                'view_access_ee_user' => $view_access_ee_user,
                'access_for_client' => $access_for_client,
                'access_for_client_employee' => $access_for_client_employee,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $message = 'How To Do added successfully';
        }

       /*
        |--------------------------------------------------------------------------
        | STEPS INSERT / UPDATE
        |--------------------------------------------------------------------------
        */

        $steps = json_decode($request->steps, true) ?? [];

        /*
        |--------------------------------------------------------------------------
        | Generate PDF Once
        |--------------------------------------------------------------------------
        */
        $pdfFileName = null;

        if ($request->hasFile('recordfile')) {

            $pdfFileName = $this->generateHowtodoPDF($request);
        }

        /*
        |--------------------------------------------------------------------------
        | Upload Files Once
        |--------------------------------------------------------------------------
        */
        $fileMap = [];

        $uploadedFiles = $request->file('file', []);

        if (!empty($uploadedFiles)) {

            foreach ($uploadedFiles as $file) {

                if (!$file) {
                    continue;
                }

                $originalName = $file->getClientOriginalName();

                // Same file name already uploaded
                if (isset($fileMap[$originalName])) {
                    continue;
                }

                $newFileName =
                    time() . '_' .
                    uniqid() . '_' .
                    $originalName;

                $file->move(
                    public_path('adminupload'),
                    $newFileName
                );

                $fileMap[$originalName] = $newFileName;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Steps Insert / Update
        |--------------------------------------------------------------------------
        */
        foreach ($steps as $row) {

            $stepText = $row['title'] ?? '';
            $stepid   = $row['stepid'] ?? '';
            $jsonFile = $row['filename'] ?? '';

            if (empty(trim($stepText))) {
                continue;
            }

            $fileName = null;

            /*
            |--------------------------------------------------------------------------
            | Get Uploaded File By Filename
            |--------------------------------------------------------------------------
            */
            if (
                !empty($jsonFile) &&
                isset($fileMap[$jsonFile])
            ) {

                $fileName = $fileMap[$jsonFile];
            }

            /*
            |--------------------------------------------------------------------------
            | PDF Override
            |--------------------------------------------------------------------------
            */
            if (!empty($pdfFileName)) {

                $fileName = $pdfFileName;
            }

            /*
            |--------------------------------------------------------------------------
            | Keep Existing File If No New File
            |--------------------------------------------------------------------------
            */
            if (!empty($stepid) && empty($fileName)) {

                $oldStep = DB::table('howtodos_steps')
                    ->where('id', $stepid)
                    ->first();

                if ($oldStep) {

                    $fileName = $oldStep->photo;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | UPDATE
            |--------------------------------------------------------------------------
            */
            if (!empty($stepid)) {

                DB::table('howtodos_steps')
                    ->where('id', $stepid)
                    ->update([
                        'steps'       => $stepText,
                        'howtodo_id'  => $howtodoId,
                        'photo'       => $fileName,
                        'filename'    => $fileName,
                        'updated_at'  => now(),
                    ]);
            }

            /*
            |--------------------------------------------------------------------------
            | INSERT
            |--------------------------------------------------------------------------
            */
            else {

                DB::table('howtodos_steps')
                    ->insert([
                        'steps'       => $stepText,
                        'howtodo_id'  => $howtodoId,
                        'photo'       => $fileName,
                        'filename'    => $fileName,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
            }
        }

        DB::commit();

        return response()->json([
            'status' => true,
            'message' => $message,
            'howtodo_id' => $howtodoId
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'message' => $e->getMessage(),
            'line' => $e->getLine()
        ], 500);
    }
}

private function generateHowtodoPDF($request)
{
    $logo = 'https://domyinsurance.com/live/public/admincss/img/logo.png';

    require_once base_path('storage/app/public/libs/fdpf/fpdf.php');

    $pdf = new \FPDF();
    $pdf->AddPage();

    // Logo
    if (file_exists($logo)) {
        $pdf->Image($logo, 80, 10, 50);
        $pdf->Ln(40);
    }

    // Title
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'How To Do - '.$request->subject, 0, 1, 'C');
    $pdf->Ln(5);

    // Basic Details
    $pdf->SetFont('Arial', '', 12);

    $pdf->Cell(0, 8, 'Subject : '.$request->subject, 0, 1);
    $pdf->Cell(0, 8, 'Website : '.$request->website, 0, 1);
    $pdf->Cell(0, 8, 'Software : '.$request->software, 0, 1);
    $pdf->Cell(0, 8, 'Telephone : '.$request->telephone, 0, 1);

    $pdf->Ln(5);

    /*
    |--------------------------------------------------------------------------
    | Steps
    |--------------------------------------------------------------------------
    */
    $steps = [];

    if (!empty($request->step)) {
        $steps = json_decode($request->step, true) ?? [];
    }

    foreach ($steps as $index => $step) {

        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(0, 8, 'Step '.($index + 1), 0, 1);

        $pdf->SetFont('Arial', '', 11);
        $pdf->MultiCell(0, 7, $step);

        $pdf->Ln(2);
    }

    /*
    |--------------------------------------------------------------------------
    | Save PDF
    |--------------------------------------------------------------------------
    */
    $pdfFilename = time().'_howtodo.pdf';

    $pdfPath = public_path('adminupload/'.$pdfFilename);

    $pdf->Output('F', $pdfPath);

    return $pdfFilename;
}

public function adminhowtododelete(Request $request)
{
    try {

    $token = JWTAuth::getToken();
    $payload = JWTAuth::getPayload($token)->toArray();
    $admin_id = $payload['sub'];

    $user = User::find($admin_id);

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found.'
        ],404);
    }
        $id = $request->id;

        if (empty($id)) {
            return response()->json([
                'status' => false,
                'message' => 'ID is required'
            ]);
        }


        $howtodo = DB::table('howtodos')
                    ->where('id', $id)
                    ->first();

        if (!$howtodo) {
            return response()->json([
                'status' => false,
                'message' => 'How To Do not found'
            ], 404);
        }

        DB::beginTransaction();

        DB::table('howtodos_steps')
            ->where('howtodo_id', $id)
            ->delete();

        DB::table('howtodos')
            ->where('id', $id)
            ->delete();

        DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'How To Do deleted successfully'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function adminhowtodoid(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }
         $lastRecord = DB::table('howtodos')
            ->orderBy('id', 'DESC')
            ->first();

        // DEFAULT
        $nextId = 'DMI-HTD-0001';

        // IF RECORD EXISTS
        if ($lastRecord && !empty($lastRecord->howtodoid)) {

            $lastId = $lastRecord->howtodoid;

            // GET LAST NUMBER
            preg_match('/(\d+)$/', $lastId, $matches);

            $lastNumber = isset($matches[1]) ? (int)$matches[1] : 0;

            // INCREMENT
            $newNumber = $lastNumber + 1;

            // FORMAT
            $nextId = 'DMI-HTD-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        }
        return response()->json([

            'status' => true,

            'message' => 'Data list fetched successfully',

            'data' => $nextId

        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);
    }catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function adminhowtodolist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $search = $request->search;

        $perPage = $request->per_page ?? 10;

        $query = DB::table('howtodos');

        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('howtodoid', 'LIKE', '%' . $search . '%')
                  ->orWhere('subject', 'LIKE', '%' . $search . '%')
                  ->orWhere('software', 'LIKE', '%' . $search . '%')
                  ->orWhere('website', 'LIKE', '%' . $search . '%')
                  ->orWhere('telephone', 'LIKE', '%' . $search . '%');

            });
        }

        // ================= PAGINATION =================

        $homecontent = $query
                            ->orderBy('created_at', 'DESC')
                            ->paginate($perPage);

        // ================= DATA =================

        $data = [];

        foreach ($homecontent as $sli) {

            // ================= DELETE CONDITION =================

            $backupused = DB::table('tab_backup')
                                ->where('how_to_do', $sli->howtodoid)
                                ->count();

            $is_delete = true;

            if (
                $backupused > 0 ||
                $sli->finalstep == "1"
            ) {

                $is_delete = false;
            }

            // ================= MAIN ARRAY =================

            $mainData = [

                'id' => $sli->id,

                'howtodoid' => $sli->howtodoid,

                'subject' => $sli->subject,

                'software' => $sli->software,

                'website' => $sli->website,

                'telephone' => $sli->telephone,

                'finalstep' => $sli->finalstep,

                'view_access_ee_user' =>
                    $sli->view_access_ee_user,

                'is_delete' => $is_delete,

                'created_at' => !empty($sli->created_at)
                    ? date(
                        'm/d/Y h:i A',
                        strtotime($sli->created_at)
                    )
                    : ''
            ];

            // ================= STEPS =================

            $howtodoSteps = DB::table('howtodos_steps')
                                ->where('howtodo_id', $sli->id)
                                ->where(function($q){

                                    $q->whereNull('noteid')
                                      ->orWhere('noteid', '');

                                })
                                ->get();

            // ================= STEPS =================

                        $steps = [];

                        foreach ($howtodoSteps as $how) {

                            $file_type = '';

                            if (!empty($how->photo)) {

                                $ext = strtolower(pathinfo($how->photo, PATHINFO_EXTENSION));

                                if ($ext == 'pdf') {

                                    $file_type = 'pdf';

                                } elseif (in_array($ext, ['doc', 'docx'])) {

                                    $file_type = 'docx';

                                } elseif (in_array($ext, ['xls', 'xlsx', 'csv'])) {

                                    $file_type = 'excel';

                                } else {

                                    $file_type = 'image';
                                }
                            }

                            $steps[] = [

                                'id' => $how->id,

                                'title' => $how->steps,

                                'filename' => !empty($how->photo)
                                    ? url('public/adminupload/' . $how->photo)
                                    : '',

                                'file_type' => $file_type,

                                //'filename' => $how->filename
                            ];
                        }

                        $mainData['steps'] = $steps;
                        $data[] = $mainData;
        }

        // ================= RESPONSE =================

        return response()->json([

            'status' => true,

            'message' => 'How To Do list fetched successfully',

            'current_page' => $homecontent->currentPage(),

            'last_page' => $homecontent->lastPage(),

            'per_page' => $homecontent->perPage(),

            'total' => $homecontent->total(),

            'data' => $data

        ]);

    }

    catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    }

    catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function faqAddUpdate(Request $request)
{
   try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $data = [
            'question'                    => $request->question,
            'answer'                      => $request->answer,
            'View_Access_FSC_Employee'    => $request->employeeuser,
            'View_Access_Client'          => $request->member,
            'View_Access_Client_Employee' => $request->agentagency,
        ];

        // ================= UPDATE =================
        if (!empty($request->id)) {

            $faq = DB::table('faq')->where('id', $request->id)->first();

            if (!$faq) {
                return response()->json([
                    'status' => false,
                    'message' => 'FAQ not found.'
                ], 404);
            }

            DB::table('faq')
                ->where('id', $request->id)
                ->update($data);

            return response()->json([
                'status' => true,
                'message' => 'FAQ updated successfully.',
                'id' => $request->id
            ], 200);
        }

        // ================= ADD =================
        $faqId = DB::table('faq')->insertGetId($data);

        return response()->json([
            'status' => true,
            'message' => 'FAQ added successfully.',
            'id' => $faqId
        ], 201);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    }

    catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function faqlistdata(Request $request)
{
    try {

    $token = JWTAuth::getToken();
    $payload = JWTAuth::getPayload($token)->toArray();
    $admin_id = $payload['sub'];

    $user = User::find($admin_id);

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not found.'
        ],404);
    }

        $query = DB::table('faq');

        // Search
        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('question', 'LIKE', "%{$search}%")
                  ->orWhere('answer', 'LIKE', "%{$search}%");

                // View Access Search
                if (stripos('FSC Employee', $search) !== false) {
                    $q->orWhere('View_Access_FSC_Employee', 1);
                }

                if (stripos('Client', $search) !== false) {
                    $q->orWhere('View_Access_Client', 1);
                }

                if (stripos('Client Employee', $search) !== false) {
                    $q->orWhere('View_Access_Client_Employee', 1);
                }

            });
        }

        $faqs = $query->orderBy('id', 'DESC')
                      ->paginate($request->get('per_page', 10));

        $data = [];

        foreach ($faqs as $faq) {

            $data[] = [
                'id' => $faq->id,
                'question' => $faq->question,
                'answer' => $faq->answer,
                'View_Access_FSC_Employee' => $faq->View_Access_FSC_Employee,
                'View_Access_Client' => $faq->View_Access_Client,
                'View_Access_Client_Employee' => $faq->View_Access_Client_Employee,
            ];
        }

        return response()->json([
            'status' => true,
            'message' => 'FAQ list fetched successfully.',
            'current_page' => $faqs->currentPage(),
            'last_page' => $faqs->lastPage(),
            'per_page' => $faqs->perPage(),
            'total' => $faqs->total(),
            'data' => $data
        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    }

    catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function faqdeletedata(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $faq = DB::table('faq')->where('id', $request->id)->first();

        if (!$faq) {
            return response()->json([
                'status' => false,
                'message' => 'FAQ not found.'
            ], 404);
        }

        DB::table('faq')->where('id', $request->id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'FAQ deleted successfully.'
        ], 200);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    }

    catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function messageAddUpdate(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

       $employees = json_decode($request->employeeid, true);
    //    dd($employees);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($employees)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid employee data.'
            ], 400);
        }

        // ================= UPDATE =================
        if (!empty($request->id)) {

            $message = Message::find($request->id);

            if (!$message) {
                return response()->json([
                    'status' => false,
                    'message' => 'Message not found.'
                ], 404);
            }

            // Update only one employee
            if (isset($employees[0]['id'])) {
                $message->employee_id = $employees[0]['id'];
            }

            $message->message_to = $request->type;
            $message->subject = $request->subject;
            $message->message = $request->message;
            $message->priority = $request->priority;
            $message->date = date('Y-m-d', strtotime($request->date));
            $message->day = $request->day;
            $message->time = $request->time;
            $message->save();

            return response()->json([
                'status' => true,
                'message' => 'Message updated successfully.',
                'id' => $message->id
            ]);
        }

        // ================= ADD =================
        foreach ($employees as $emp) {

            $message = new Message();

            $message->admin_id = auth()->id();
            $message->sender_id = auth()->id();
            $message->message_from = 'Admin';
            $message->status = 'New';
            $message->in_out = '2';

            $message->message_to = $request->type;
            $message->employee_id = $emp['id'];
            $message->subject = $request->subject;
            $message->message = $request->message;
            $message->priority = $request->priority;
            $message->date = date('Y-m-d', strtotime($request->date));
            $message->day = $request->day;
            $message->time = $request->time;

            $message->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Message add successfully.'
        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    }

    catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function messagegetemplist()
{
   try {

        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $employees = employee_admin::where('type', 'Employee')
            ->select('id', 'fname', 'lname')
            ->orderBy('fname', 'ASC')
            ->get();

        $data = [];

        foreach ($employees as $emp) {
            $data[] = [
                'id'    => $emp->id,
                'title' => $emp->fname . ' ' . $emp->lname
            ];
        }

        return response()->json([
            'status' => true,
            'message' => 'Employee list fetched successfully.',
            'data' => $data
        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    }

    catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function messagelistdata(Request $request)
{
    try{
        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $query = DB::table('messages')
            ->leftJoin('employees','employees.id','=','messages.employee_id')
            ->select(
                'messages.*',
                'employees.fname',
                'employees.lname'
            )
            ->where('messages.message_from','=','Admin');

        // Search
        if($request->filled('search')){

            $search = trim($request->search);

            $query->where(function($q) use($search){

                $q->where('messages.subject','LIKE',"%$search%")
                  ->orWhere('messages.message','LIKE',"%$search%")
                  ->orWhere('messages.priority','LIKE',"%$search%")
                  ->orWhere('messages.status','LIKE',"%$search%")
                  ->orWhereRaw("CONCAT(employees.fname,' ',employees.lname) LIKE ?",["%$search%"]);

            });

        }

        $messages = $query->orderBy('messages.priority','asc')
                          ->paginate($request->per_page ?? 10);

        return response()->json([
            'status'=>true,
            'message'=>'Message list fetched successfully.',
            'current_page'=>$messages->currentPage(),
            'last_page'=>$messages->lastPage(),
            'per_page'=>$messages->perPage(),
            'total'=>$messages->total(),
            'data'=>$messages->items()
        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    }

    catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function messagedeletedata(Request $request)
{
    try{
        $token = JWTAuth::getToken();
        $payload = JWTAuth::getPayload($token)->toArray();
        $admin_id = $payload['sub'];

        $user = User::find($admin_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ],404);
        }

        $message = Message::find($request->id);

        if(!$message){

            return response()->json([
                'status'=>false,
                'message'=>'Message not found.'
            ],404);

        }

        $message->delete();

        return response()->json([
            'status'=>true,
            'message'=>'Message deleted successfully.'
        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    }

    catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function adminappointmentgetregarding(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];
        $customer = User::where('id', $userId)->first();
        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $getservices=DB::table('services')->select('id','service_name as title')->get();

        return response()->json([

            'status'       => true,
            'message'      => 'Data list fetched successfully',
            'data'         =>  $getservices

        ]);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function adminappointmentgetsubdata(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];
        $customer = User::where('id', $userId)->first();
        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $data = DB::table('servicetypes')->where('servicetype', $request->regarding)->get();

        return response()->json([

            'status'       => true,
            'message'      => 'Data list fetched successfully',
            'data'         =>  $data

        ]);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function adminappointmentgettypeofappt(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];
        $customer = User::where('id', $userId)->first();
        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

          $workTypes = Appointment_worktype::where('worktype', '!=', 'Work')
            ->orderBy('id', 'ASC')
            ->get();

        $data = [];

        foreach ($workTypes as $type) {

            $data[] = [

                'id'         => $type->id,
                'work_type'  => $type->worktype,
                'color'      => $type->color,
            ];
        }
        
        return response()->json([

            'status'  => true,
            'message' => 'Data list fetched successfully',
            'data'    => $data

        ]);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function admingetappointmentwith(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];
        $customer = User::where('id', $userId)->first();
        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $work_type = $request->typeofappt;

        // EMPLOYEE LIST
        $employees = DB::table('employees')
            ->select('id', 'fname', 'mname', 'lname')
            ->whereRaw('FIND_IN_SET(?, work_responsibility)', [$work_type])
            ->orderBy('fname', 'ASC')
            ->get();

        $data = [];

        foreach ($employees as $emp) {

            $fullName = trim(
                $emp->fname . ' ' .
                $emp->mname . ' ' .
                $emp->lname
            );

            $data[] = [

                'id'            => $emp->id,
                'employee_name' => $fullName,
            ];
        }

        return response()->json([

            'status'       => true,
            'message'      => 'Data list fetched successfully',
            'data'         =>  $data

        ]);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function adminappointmentnamewisedatalist(Request $request)
{
    try {

        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];

        $customer = User::where('id', $userId)->first();

        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'User not found'

            ]);
        }

        $forwhom = $request->name;

        if($forwhom == 'insurance_company'){
        $datalist = DB::table('insurancecompany')->where('company_name','!=','')->select('id','insuranceid','company_name')->get();
        }elseif($forwhom == 'agent_broker'){
        $datalist = DB::table('agents')->select('id','agent_id','fname','mname','lname')->get();
        }elseif($forwhom == 'member'){
        $datalist = DB::table('customers')->where('fname','!=','')->select('id','fname','lname','filename')->get();
        }


        return response()->json([

            'status' => true,

            'message' => 'Data list fetched successfully',

            'data' => $datalist

        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);
    }catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function adminappointmentaddupdate(Request $request)
{
    try {
        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];

        $customer = User::where('id', $userId)->first();

        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'User not found'

            ]);
        }

        if (!empty($request->id)) {

            $appointment = Appointment::find($request->id);

            if (!$appointment) {

                return response()->json([

                    'status' => false,

                    'message' => 'Appointment not found'

                ]);
            }

            $message = 'Appointment updated successfully';

        } else {

            $appointment = new Appointment();

            $message = 'Appointment added successfully';
        }

        // ================= WORK TYPE =================

        $get_minute = DB::table('appoinment_wotktype')
            ->select('worktype', 'short_name')
            ->where('id', $request->typeofappt)
            ->first();

        $minute = 30;

        $appointment_time = date(
            'h:i A',
            strtotime($request->time)
        );

        $startTime = date(
            'h:i A',
            strtotime($request->time)
        );

        $endTime = date(
            "h:i A",
            strtotime("+{$minute} minutes", strtotime($appointment_time))
        );

        // ================= CHECK SLOT =================

        $checkAppointment = Appointment::where(
                'startdate',
                date('Y-m-d', strtotime($request->date))
            )
            ->where(function ($query) use ($startTime, $endTime) {

                $query->where('starttime', $startTime)
                      ->orWhere('endtime', $endTime);

            });
            //dd();

        // UPDATE CASE
        if (!empty($request->id)) {

            $checkAppointment->where('id', '!=', $request->id);
        }

        $isBooked = $checkAppointment->count();
        //dd($isBooked);

        if ($isBooked > 0) {

            return response()->json([

                'status' => false,

                'message' => 'Appointment slot already booked'

            ]);
        }

        $service = DB::table('services')->where('id', $request->regarding)->first();

        // ================= SAVE DATA =================

        $appointment->regard_short =
       $service->service_name ?? '';

        $appointment->regarding =
            $request->regarding;

        $appointment->sub_type =
            $request->subType;

        $appointment->type_of_meeting =
            $request->typeofappt;

        $appointment->employee =
            $request->participant;

        $appointment->appo_with =
            $request->participant;

        $appointment->client_type =
            $request->name;

        $appointment->notification =
            $request->notification ?? 0;

        $appointment->reminder =
            $request->reminder ?? 0;

        $appointment->notificationreceive =
            $request->notificationreceive;

        $appointment->alertOn =
            $request->day;

        $appointment->priority =
            $request->priority;

        $appointment->details =
            $request->details;

        $appointment->email =
            $request->email;

        $appointment->other_details =
            $request->other_details;

        $appointment->other_details_email =
            $request->other_details_email;

        $appointment->other_details_phone =
            $request->telephone;

        $appointment->other_details_select =
            $request->telephone_type;

        $appointment->other_details_ext =
            $request->ext;

        $appointment->work_type_id =
            $get_minute->short_name ?? '';

        $appointment->work_type =
            $get_minute->worktype ?? '';

        $appointment->starttime =
            $startTime;

        $appointment->endtime =
            $endTime;

        $appointment->startdate =
            date('Y-m-d', strtotime($request->date));

        $appointment->enddate =
            date('Y-m-d', strtotime($request->date));

        $appointment->appointment_by =
            'Agent';

      // ================= PARTICIPANTS =================

            if (!empty($request->participants)) {

                $participants = $request->participants;

                // CONVERT TO STRING
                if (is_array($participants)) {

                    $participants = json_encode($participants);
                }

                // REMOVE ALL EXTRA SYMBOLS
                $participants = str_replace(
                    ['[', ']', '{', '}', '"'],
                    '',
                    $participants
                );

                // REMOVE SPACES
                $participants = trim($participants);

                $appointment->participant = $participants;

            } else {

                $appointment->participant = '';
            }

        // ================= CLIENT TYPE =================

        $client_email = '';

        if ($request->name == "insurance_company") {

            $insurancecompany = DB::table('insurancecompany')
                ->where('insuranceid', $request->nametype)
                ->first();

            $appointment->client_id =
                $request->nametype;

            $appointment->client_id_no =
                $insurancecompany->id ?? '';

            $client_email =
                $insurancecompany->email ?? '';
        }

        elseif ($request->name == "agent_broker") {

            $agent = DB::table('agents')
                ->where('agent_id', $request->nametype)
                ->first();

            $appointment->client_id =
                $request->nametype;

            $appointment->client_id_no =
                $agent->id ?? '';

            $client_email =
                $agent->email ?? '';
        }

        elseif ($request->name == "member") {

            $member = DB::table('customers')
                ->where('filename', $request->nametype)
                ->first();

            $appointment->client_id =
                $request->nametype;

            $appointment->client_id_no =
                $member->id ?? '';

            $client_email =
                $member->email ?? '';
        }

        // ================= SAVE =================

        $appointment->save();

        // ================= EMAIL =================

        if ($request->notification == 1
            && !empty($client_email)) {

            Mail::raw(
                $message,
                function ($mail) use ($client_email) {

                    $mail->to($client_email)
                         ->subject('Appointment Notification');

                }
            );
        }

        return response()->json([

            'status'  => true,
            'message' => $message,
            //'data'    => $position

        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);
    } catch (\Exception $e) {

        return response()->json([

            'status'  => false,
            'message' => $e->getMessage()

        ], 500);
    }
}

public function adminappointmentdeletedata(Request $request)
{
    try {
        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];

        $customer = User::where('id', $userId)->first();

        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'User not found'

            ]);
        }

        $appointment = Appointment::find($request->id);

        if (!$appointment) {

            return response()->json([
                'status' => false,
                'message' => 'Appointment not found'
            ]);
        }

        $appointment->delete();

        return response()->json([
            'status' => true,
            'message' => 'Appointment deleted successfully'
        ]);

    }catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);
    } catch (\Exception $e) {

        return response()->json([

            'status'  => false,
            'message' => $e->getMessage()

        ], 500);
    }
}

public function adminappointmentlistdata(Request $request)
{
    try {

        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];

        $customer = User::where('id', $userId)->first();

        if (!$customer) {

            return response()->json([

                'status' => false,
                'message' => 'User not found'

            ]);
        }

        $search = $request->search;

        $perPage = $request->per_page ?? 10;

        $query = Appointment::query();

        $appointments = $query
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage);

        $data = [];

        foreach ($appointments as $appointment) {

            /*
            |--------------------------------------------------------------------------
            | CLIENT DISPLAY NAME
            |--------------------------------------------------------------------------
            */

            $clientDisplay = '';
            $clientName = '';

            if ($appointment->client_type == "insurance_company") {

                $insurancecompany = DB::table('insurancecompany')
                    ->select('company_name')
                    ->where('insuranceid', $appointment->client_id)
                    ->first();

                if ($insurancecompany) {

                    $clientName = $insurancecompany->company_name;

                    $clientDisplay =
                        'Insurance Company : ' .
                        $insurancecompany->company_name .
                        '(' . $appointment->client_id . ')';
                }

            } elseif ($appointment->client_type == "agent_broker") {

                $agent = DB::table('agents')
                    ->select('fname', 'lname')
                    ->where('agent_id', $appointment->client_id)
                    ->first();

                if ($agent) {

                    $clientName = $agent->fname . ' ' . $agent->lname;

                    $clientDisplay =
                        'Agent / Broker : ' .
                        $agent->fname . ' ' .
                        $agent->lname .
                        '(' . $appointment->client_id . ')';
                }

            } elseif ($appointment->client_type == "member") {

                $member = DB::table('customers')
                    ->select('company_name')
                    ->where('filename', $appointment->client_id)
                    ->first();

                if ($member) {

                    $clientName = $member->company_name;

                    $clientDisplay =
                        'Member : ' .
                        $member->company_name .
                        '(' . $appointment->client_id . ')';
                }

            } else {

                $clientName = $appointment->other_details;

                $clientDisplay =
                    'Other : ' . $appointment->other_details;
            }

            /*
            |--------------------------------------------------------------------------
            | SEARCH CLIENT NAME ALSO
            |--------------------------------------------------------------------------
            */

            if (!empty($search)) {

            $fullSearchText =

                $appointment->regarding . ' ' .
                $appointment->participant . ' ' .
                $appointment->priority . ' ' .
                $appointment->work_type . ' ' .
                $appointment->client_type . ' ' .
                $appointment->details . ' ' .
                $appointment->sub_type . ' ' .
                $appointment->appo_with . ' ' .
                $appointment->work_type_id . ' ' .
                $appointment->appointment_by . ' ' .
                $appointment->regard_short . ' ' .
                $appointment->client_id_no . ' ' .
                $clientDisplay . ' ' .
                $appointment->starttime . ' ' .
                $appointment->endtime . ' ' .
                $appointment->enddate . ' ' .
                $appointment->startdate . ' ' .
                $clientName;

            if (stripos($fullSearchText, $search) === false) {

                continue;
            }
        }

            /*
            |--------------------------------------------------------------------------
            | RESPONSE
            |--------------------------------------------------------------------------
            */

            $data[] = [

                'id' => $appointment->id,

                'regarding' => $appointment->regarding,

                'sub_type' => $appointment->sub_type,

                'appo_with' => $appointment->appo_with,

                'regards' => $appointment->regard_short,

                'client_id_no' => $appointment->client_id_no,

                'client_id' => $appointment->client_id,

                'client_name' => $clientName,

                'name' => $clientDisplay,

                'work_type_id' => $appointment->work_type_id,

                'other_details' => $appointment->other_details,

                'endtime' => $appointment->endtime,

                'starttime' => $appointment->starttime,

                'enddate' => $appointment->enddate,

                'startdate' => !empty($appointment->startdate)
                    ? date('m/d/Y', strtotime($appointment->startdate))
                    : '',

                'status' => $appointment->status,

                'service' => $appointment->service,

                'type_of_meeting' => $appointment->type_of_meeting,

                'employee' => $appointment->employee,

                'email' => $appointment->email,

                'phone_no' => $appointment->phone_no,

                'phone_type' => $appointment->phone_type,

                'client_type' => $appointment->client_type,

                'appointment_by' => $appointment->appointment_by,

                'notification' => $appointment->notification,

                'reminder' => $appointment->reminder,

                'notificationreceive' => $appointment->notificationreceive,

                'alertOn' => $appointment->alertOn,

                'other_details_email' => $appointment->other_details_email,

                'appointment_attend' => $appointment->appointment_attend,

                'participant' => $appointment->participant,

                'priority' => $appointment->priority,

                'work_type' => $appointment->work_type,

                'details' => $appointment->details,

                'start_time' => $appointment->starttime,

                'end_time' => $appointment->endtime,

                'created_at' => !empty($appointment->created_at)
                    ? date('m/d/Y h:i A', strtotime($appointment->created_at))
                    : ''
            ];
        }

        return response()->json([

            'status' => true,

            'message' => 'Appointment list fetched successfully.',

            'current_page' => $appointments->currentPage(),

            'last_page' => $appointments->lastPage(),

            'per_page' => $appointments->perPage(),

            'total' => count($data),

            'data' => array_values($data)

        ]);

    } catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);

    } catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

public function quotegetcustomerlist(Request $request)
{
    try {

        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];
        $customer = User::where('id', $userId)->first();

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

         $clients = DB::table('customers')
            ->select(
                'id',
                'filename',
                'fname',
                'mname',
                'lname',
                'company_name',
                'businesstype'
            )  ->whereNotNull('filename')
                ->whereNotNull('businesstype')
                ->where(function ($q) {
                    $q->where(function ($q1) {
                        $q1->where('businesstype', 'Personal')
                        ->whereNotNull('fname');
                    })->orWhere(function ($q2) {
                        $q2->where('businesstype', 'Business')
                        ->whereNotNull('company_name');
                    });
                })
            ->get();

        $data = [];

        foreach ($clients as $client) {

            if ($client->businesstype == 'Personal') {
                $name = trim($client->fname . ' ' . $client->mname . ' ' . $client->lname);
            } else {
                $name = $client->company_name;
            }

            $data[] = [
                'id'            => $client->id,
                'filename'      => $client->filename,
                'businesstype'  => $client->businesstype,
                'name'          => $name,
                'display_name'  => $client->filename . ' || ' . $name,
            ];
        }

        return response()->json([

            'status' => true,
            'message' => 'Appointment list fetched successfully.',
            'data'    => $data
        ]);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    }catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function typeOfQuoteIndustryList(Request $request)
{
    try {
        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];
        $customer = User::where('id', $userId)->first();

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $data = [
            [
                'type' => 'TypeOfQuote',
                'title' => 'Insurance'
            ],
            [
                'type' => 'TypeOfQuote',
                'title' => 'Bond'
            ]

        ];

            $industries = DB::table('industries_master')
                ->select('id', 'name')
                ->orderBy('name', 'asc')
                ->get()
                ->map(function ($item) {
                    return [
                        'type'  => 'TypeOfIndustry',
                        'id'    => $item->id,
                        'title' => $item->name
                    ];
                });

             $bonds = DB::table('insurance_bond')
            ->select('type_of_bond')
            ->whereNotNull('type_of_bond')
            ->where('type_of_bond', '!=', '')
            ->distinct()
            ->orderBy('type_of_bond', 'asc')
            ->get()
            ->map(function ($item, $key) {
                return [
                    'type'  => 'TypeOfBond',
                    'id'    => $key + 1,
                    'title' => $item->type_of_bond
                ];
            });

            $data = array_merge(
                $data,
                $industries->toArray(),
                $bonds->toArray()
            );

        return response()->json([
            'status' => true,
            'message' => 'Type of Quote list fetched successfully.',
            'data' => $data
        ], 200);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    }catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function typeOfPolicy(Request $request)
{
    try {
        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];
        $customer = User::where('id', $userId)->first();

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $policy = DB::table('customers')->where('id', $request->customerid)->select('id','businesstype')->first();

        if ($policy) {
            if ($policy->businesstype == 'Business') {
                $policy->businesstype = 'Commercial';
            } elseif ($policy->businesstype == 'Personal') {
                $policy->businesstype = 'Personal';
            }
        }


        return response()->json([
            'status' => true,
            'message' => 'Type of policy list fetched successfully.',
            'data' => $policy
        ], 200);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    }catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function typeOfInsurance(Request $request)
{
    try {
        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];
        $customer = User::where('id', $userId)->first();

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $products = DB::table('products')->select('id', 'productname')->where('industry_id', $request->typeOfIndustry)->get();


        return response()->json([
            'status' => true,
            'message' => 'Type of insurance list fetched successfully.',
            'data' => $products
        ], 200);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    }catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function getStateList(Request $request)
{
    try {
        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];
        $customer = User::where('id', $userId)->first();

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $states = DB::table('insurance_bond')
            ->leftJoin('insurancecompany', 'insurance_bond.insurance_id', '=', 'insurancecompany.id')
            ->select('insurance_bond.*', 'insurancecompany.*')
            ->get();

        $addedStates = [];
        $data = [];

        foreach ($states as $row) {

            if ($row->type == 'Insurance Company') {

                $stateList = DB::table('business_state')
                    ->where('insurancecompanyid', $row->id)
                    ->pluck('statecode')
                    ->toArray();

            } else {

                $stateList = [$row->bond_state];
            }

            foreach ($stateList as $state) {

                if (!empty($state) && !in_array($state, $addedStates)) {

                    $addedStates[] = $state;

                    $data[] = [
                        'state' => $state
                    ];
                }
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Data fetched successfully.',
            'data' => $data
        ], 200);

    }catch (TokenExpiredException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Token expired'
        ], 401);
    }catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
}