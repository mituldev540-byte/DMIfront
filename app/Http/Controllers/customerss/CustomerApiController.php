<?php

namespace App\Http\Controllers\customerss;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\User;

use App\customer\customerprofile;

use App\admin\quote_admin;

use App\Models\Customer;

use App\Models\Appointment_worktype;

use App\Models\Appointment;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use Mail;

use Carbon\Carbon;

use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\RateLimiter;

use Illuminate\Support\Str;



class CustomerApiController extends Controller



{



    /**



     * Display a listing of the resource.



     *



     * @return \Illuminate\Http\Response



     */





    public function login(Request $request)

    {

    

        $user = DB::table('customers')->where('email', $request->email)->first();



        if (empty($user)) {

            return response()->json([

                'status'  => false,

                'message' => 'Your Username Password Invalid!!!'

            ], 401);

        }



        $user_locked = $user->locked;

        $login_count = $user->login_count;



        $check_active = DB::table('customers')->where('email', $request->email)->where('adminstatus', '1')->first();



        if (!$check_active) {

            return response()->json([

                'status'  => false,

                'message' => 'Your account is inactive! Please contact Administrator.'

            ], 403);

        }



        if ($login_count >= 3) {



            DB::table('customers')

                ->where('id', $user->id)

                ->update(['locked' => 1]);



            return response()->json([

                'status'  => false,

                'message' => 'Your Member Id have been lock for more then 3 incorrect attempts. So please contact to Office'

            ], 403);

        }



        if ($user_locked == 1) {

            return response()->json([

                'status'  => false,

                'message' => 'Your Member Id have been lock. So please contact to Office'

            ], 403);

        }



        // =========================

        // FIRST TIME LOGIN

        // =========================



        if ($user->first_time_login == '1') {



            $serverdate = $user->updated_at;

            $now = date('Y-m-d H:i:s');



            $dateTimeObject1 = date_create($serverdate);

            $dateTimeObject2 = date_create($now);



            $interval = date_diff($dateTimeObject1, $dateTimeObject2);



            $min = $interval->days * 24 * 60;

            $min += $interval->h * 60;

            $min += $interval->i;



            if ($min > 30) {



                return response()->json([

                    'status'  => false,

                    'message' => 'Your password expired can you please contact admin'

                ], 403);



            } else {



                if (Auth::guard('customer')->attempt([

                    'email'    => $request->email,

                    'password' => $request->password

                ])) {

                    return $this->sendMemberLoginOtp($user);

                } else {



                    $login_count = $user->login_count + 1;



                    DB::table('customers')

                        ->where('id', $user->id)

                        ->update([

                            'login_count' => $login_count

                        ]);



                    if ($login_count >= 3) {



                        DB::table('customers')

                            ->where('id', $user->id)

                            ->update(['locked' => 1]);



                        return response()->json([

                            'status'  => false,

                            'message' => 'Your Member Id have been lock for more then 3 incorrect attempts. So please contact to Office'

                        ], 403);



                    } else {



                        return response()->json([

                            'status'  => false,

                            'message' => 'Your Username Password Invalid!!!'

                        ], 401);

                    }

                }

            }



        } else {



            // =========================

            // NORMAL LOGIN

            // =========================



            if (Auth::guard('customer')->attempt([

                'email'    => $request->email,

                'password' => $request->password

            ])) {

                return $this->sendMemberLoginOtp($user);



            } else {



                $login_count = $user->login_count + 1;



                DB::table('customers')

                    ->where('id', $user->id)

                    ->update([

                        'login_count' => $login_count

                    ]);



                if ($login_count >= 3) {



                    DB::table('customers')

                        ->where('id', $user->id)

                        ->update(['locked' => 1]);



                    return response()->json([

                        'status'  => false,

                        'message' => 'Your Member Id have been lock for more then 3 incorrect attempts. So please contact to Office'

                    ], 403);



                } else {



                    return response()->json([

                        'status'  => false,

                        'message' => 'Your Username Password Invalid!!!'

                    ], 401);

                }

            }

        }

    }

    public function verifyLoginOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required',
            'login_token' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $user = DB::table('customers')->where('email', $request->email)->first();

        $tokenError = $this->validateMemberLoginToken($user, $request->login_token);
        if ($tokenError) {
            return $tokenError;
        }

        if ((int) $user->login_otp_attempts >= $this->memberLoginOtpMaxAttempts()) {
            return response()->json([
                'status' => false,
                'message' => 'Maximum OTP attempts reached. Please resend OTP.',
                'remaining_attempts' => 0,
                'max_attempts' => $this->memberLoginOtpMaxAttempts(),
            ], 429);
        }

        if (empty($user->login_otp) || empty($user->login_otp_expires_at) || Carbon::parse($user->login_otp_expires_at)->isPast()) {
            return response()->json([
                'status' => false,
                'message' => 'OTP expired. Please resend OTP.',
                'otp_expired' => true,
                'remaining_attempts' => max(0, $this->memberLoginOtpMaxAttempts() - (int) $user->login_otp_attempts),
            ], 400);
        }

        if (!Hash::check((string) $request->otp, $user->login_otp)) {
            $attempts = (int) $user->login_otp_attempts + 1;
            $remaining = max(0, $this->memberLoginOtpMaxAttempts() - $attempts);

            $update = ['login_otp_attempts' => $attempts];
            if ($remaining === 0) {
                $update['login_otp'] = null;
            }

            DB::table('customers')->where('id', $user->id)->update($update);

            if ($remaining === 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Maximum OTP attempts reached. Please resend OTP.',
                    'remaining_attempts' => 0,
                    'max_attempts' => $this->memberLoginOtpMaxAttempts(),
                ], 429);
            }

            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP.',
                'remaining_attempts' => $remaining,
                'max_attempts' => $this->memberLoginOtpMaxAttempts(),
            ], 401);
        }

        return $this->completeMemberLogin($user);
    }

    public function resendLoginOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'login_token' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $user = DB::table('customers')->where('email', $request->email)->first();

        $tokenError = $this->validateMemberLoginToken($user, $request->login_token);
        if ($tokenError) {
            return $tokenError;
        }

        $resendAfter = $this->memberLoginOtpResendAfter($user);
        if ($resendAfter > 0) {
            return response()->json([
                'status' => false,
                'message' => 'Please wait ' . $resendAfter . ' seconds before resending OTP.',
                'resend_after' => $resendAfter,
                'otp_expires_in' => $this->memberLoginOtpExpiresIn($user),
            ], 429);
        }

        return $this->sendMemberLoginOtp($user, $request->login_token);
    }

    private function sendMemberLoginOtp($user, $existingLoginToken = null)
    {
        $otp = (string) random_int(100000, 999999);
        $loginToken = $existingLoginToken ?: Str::random(64);
        $now = Carbon::now();

        try {
            Mail::send('emails.member-login-otp', [
                'otp' => $otp,
                'expiresInMinutes' => $this->memberLoginOtpExpireMinutes(),
            ], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Member Login OTP');
            });
        } catch (\Throwable $e) {
            \Log::error('Member login OTP email failed', [
                'customer_id' => $user->id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to send OTP email. Please try again.',
            ], 500);
        }

        DB::table('customers')->where('id', $user->id)->update([
            'login_otp' => Hash::make($otp),
            'login_otp_expires_at' => $now->copy()->addMinutes($this->memberLoginOtpExpireMinutes()),
            'login_otp_sent_at' => $now,
            'login_otp_attempts' => 0,
            'login_token' => Hash::make($loginToken),
            'login_token_expires_at' => $now->copy()->addMinutes($this->memberLoginTokenExpireMinutes()),
        ]);

        return response()->json([
            'status' => true,
            'otp_required' => true,
            'message' => 'OTP sent to your email.',
            'email' => $user->email,
            'login_token' => $loginToken,
            'otp_expires_in' => $this->memberLoginOtpExpireMinutes() * 60,
            'resend_after' => $this->memberLoginOtpResendSeconds(),
            'max_attempts' => $this->memberLoginOtpMaxAttempts(),
            'remaining_attempts' => $this->memberLoginOtpMaxAttempts(),
        ]);
    }

    private function completeMemberLogin($user)
    {
        $isFirstTimeLogin = ((string) $user->first_time_login === '1');

        $clearOtp = [
            'login_count' => 0,
            'login_otp' => null,
            'login_otp_expires_at' => null,
            'login_otp_sent_at' => null,
            'login_otp_attempts' => 0,
            'login_token' => null,
            'login_token_expires_at' => null,
        ];

        if ($isFirstTimeLogin) {
            $clearOtp['first_time_login'] = 0;
        }

        DB::table('customers')->where('id', $user->id)->update($clearOtp);

        $userdata = $this->memberLoginUserData($user->id);

        if ($isFirstTimeLogin) {
            return response()->json([
                'status' => true,
                'message' => 'Login Successfully',
                'data' => $userdata,
            ]);
        }

        $token = JWTAuth::fromUser(Customer::find($user->id));
        $is_popup = ($user->first_login == 1) ? '0' : '1';

        return response()->json([
            'status' => true,
            'message' => 'Login Successfully',
            'access_token' => $token,
            'is_popup' => $is_popup,
            'data' => $userdata,
        ]);
    }

    private function validateMemberLoginToken($user, $loginToken)
    {
        if (empty($user) || empty($user->login_token) || empty($user->login_token_expires_at)) {
            return response()->json([
                'status' => false,
                'message' => 'Login session expired. Please login again.',
            ], 401);
        }

        if (Carbon::parse($user->login_token_expires_at)->isPast() || !Hash::check((string) $loginToken, $user->login_token)) {
            return response()->json([
                'status' => false,
                'message' => 'Login session expired. Please login again.',
            ], 401);
        }

        return null;
    }

    private function memberLoginUserData($userId)
    {
        $userdata = DB::table('customers')->where('id', $userId)->first();

        if ($userdata) {
            unset(
                $userdata->login_otp,
                $userdata->login_otp_expires_at,
                $userdata->login_otp_sent_at,
                $userdata->login_otp_attempts,
                $userdata->login_token,
                $userdata->login_token_expires_at
            );
        }

        return $userdata;
    }

    private function memberLoginOtpExpiresIn($user)
    {
        if (empty($user->login_otp_expires_at)) {
            return 0;
        }

        return max(0, (int) ceil(Carbon::now()->diffInSeconds(Carbon::parse($user->login_otp_expires_at), false)));
    }

    private function memberLoginOtpResendAfter($user)
    {
        if (empty($user->login_otp_sent_at)) {
            return 0;
        }

        $availableAt = Carbon::parse($user->login_otp_sent_at)->addSeconds($this->memberLoginOtpResendSeconds());

        if (Carbon::now()->gte($availableAt)) {
            return 0;
        }

        return max(1, (int) ceil(Carbon::now()->diffInSeconds($availableAt)));
    }

    private function memberLoginOtpExpireMinutes()
    {
        return 5;
    }

    private function memberLoginOtpResendSeconds()
    {
        return 60;
    }

    private function memberLoginOtpMaxAttempts()
    {
        return 5;
    }

    private function memberLoginTokenExpireMinutes()
    {
        return 10;
    }

public function logout(Request $request)

{

    try{

    $token = JWTAuth::getToken();

    $apy = JWTAuth::getPayload($token)->toArray();

    $userId = $apy['sub'];



    $getdat = Customer::where('id', $userId)->first();   

    //dd($userId);



    if (!$getdat) {

        return response()->json([

            'status' => false,

            'message' => 'Customer not found'

        ]);

    }



        auth('customer')->logout();



        return response()->json([

            'status' => true,

            'message' => 'Logout Successfully'

        ]);



    } catch (TokenExpiredException $e) {

 

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);



    }

}



public function generalinformationupdate(Request $request)

{

    try {

        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();   

        //dd($userId);



        if (!$getdat) {

            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }

        $today = date('Y-m-d');

       

        DB::table('password_history')->insert([

            'type'       => '3',

            'user_id'    => $userId,

            'password'   => $request->newpassword,

            'changed_at' => $today

        ]);



        //dd($request->newpassword);

        $getdat->password = Hash::make($request->newpassword);

        $getdat->newpassword = $request->cpassword;

        $getdat->resetdays      = $request->resetdays;

        $getdat->resetdate      = $request->resetdate;

        $getdat->question1 = $request->question1;

        $getdat->answer1   = $request->answer1;

        $getdat->question2 = $request->question2;

        $getdat->answer2   = $request->answer2;

        $getdat->question3 = $request->question3;

        $getdat->answer3   = $request->answer3;

        $getdat->address           = $request->address1;

        $getdat->address1          = $request->address2;

        $getdat->country           = $request->country;

        $getdat->city              = $request->city;

        $getdat->state             = $request->state;

        $getdat->zip               = $request->zip;



        $getdat->telephone1        = $request->telephone1;

        $getdat->telephone1type    = $request->telephone1type;

        $getdat->telephone2        = $request->telephone2;

        $getdat->telephone2type    = $request->telephone2type;

        $getdat->gender    = $request->gender;

        $getdat->maritalstatus    = $request->maritalstatus;

        $getdat->dob    = $request->dob;

        if ($request->hasFile('photo')) {

            $image = $request->file('photo');

            $s3Path = s3_upload($image, 'public_main/customerimage');

            $getdat->photo = basename($s3Path);

        }

        $getdat->first_login = 1;



        // Optional Password Update

       

        $getdat->save();



        return response()->json([

            'status' => true,

            'message' => 'Successfully Updated Information!',

            //'data' => $getdat

        ], 200);



    } catch (TokenExpiredException $e) {

 

             return response()->json([

                 'status' => false,

                 'message' => 'Token expired'

             ], 401);

 

         }

}



public function getprofile(Request $request)

{

    try{

    $token = JWTAuth::getToken();

    $apy = JWTAuth::getPayload($token)->toArray();

    $userId = $apy['sub'];



    $getdat = Customer::where('id', $userId)->first();   



    if (!$getdat) {

        return response()->json([

            'status' => false,

            'message' => 'Customer not found'

        ]);

    }



     if (!empty($getdat->photo)) {

        $getdat->photo = url('public/customerimage/' . $getdat->photo);

    }



    //$getdat->adminstatuss = ((int)$getdat->adminstatus === 1) ? 'Active' : 'In-Active';

        $getdat->adminstatuss = ((int)$getdat->adminstatus === 1) ? 'Active' : 'In-Active';



    if ($getdat->businesstype == 'Business') {



        $getdat->businesstype = 'Commercial';



    } elseif ($getdat->businesstype == 'Personal') {



        $getdat->businesstype = 'Personal';

    }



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



public function getdashboardcount(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }



        // ================= HEADER COUNTS =================



        $quote_admin = DB::table('quote_admin')->count();



        $agent = DB::table('agents')->where('usertype', '=', 'Agent')->count();

        $agent1 = DB::table('agents')->where('usertype', '=', 'Agency')->count();



        $comericialCount = DB::table('cust_commricial_ind')->where('customer_id',$userId)->count();

        $bondCount = DB::table('cust_commricial_bond')->where('customer_id',$userId)->count();

        $healthCount = DB::table('cust_commricial_health')->where('customer_id',$userId)->count();

        $lifeCount = DB::table('cust_commricial_life')->where('customer_id',$userId)->count();

        $annuityCount = DB::table('cust_commricial_annuity')->where('customer_id',$userId)->count();

        $insurance_policy = $comericialCount + $bondCount + $healthCount + $lifeCount + $annuityCount;



        $insurance_policy =

            $comericialCount +

            $bondCount +

            $healthCount +

            $lifeCount +

            $annuityCount;



           $header = [



                [

                    'type' => 'Member',



                    'items' => [



                        [

                            'name' => 'Quote',

                            'count' => $quote_admin

                        ],



                        [

                            'name' => 'Policy',

                            'count' => $insurance_policy

                        ],

                    ]

                ],



                [

                    'type' => 'Agent/Broker',



                    'items' => [



                        [

                            'name' => 'Agent / Agency Inquiry',

                            'count' => 0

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

                    'type' => 'Insurance',



                    'items' => [



                        [

                            'name' => 'Insurance Co. (P & C)',

                            'count' => 0

                        ],



                        [

                            'name' => 'Insurance Co. (L & H)',

                            'count' => 0

                        ],



                        [

                            'name' => 'Insurance Co. (Ann)',

                            'count' => 0

                        ],



                        [

                            'name' => 'Insurance Co. (Bond)',

                            'count' => 0

                        ],



                        [

                            'name' => 'Insurance Co. Wholesaler',

                            'count' => 0

                        ],



                        [

                            'name' => 'Insurance Co. Broker',

                            'count' => 0

                        ],

                    ]

                ],



                [

                    'type' => 'My Work',



                    'items' => [



                        [

                            'name' => 'DMI User',

                            'count' => 0

                        ],



                        [

                            'name' => 'Leave Application',

                            'count' => 0

                        ],

                    ]

                ]



            ];



        // ================= FUNCTION FOR POLICY REPORT =================



        function getPolicyData($customerTable, $commercialTable, $userId)

        {

            $result = [];



            $productCounts = [];



            $products = DB::table($customerTable)

                ->where('customer_id', $userId)

                ->get();



            foreach ($products as $product) {



                $indName = $product->ind_name;



                if (!isset($productCounts[$indName])) {



                    $productCounts[$indName] = [

                        'title' => $indName,

                        'Active' => 0,

                        'Inactive' => 0,

                        'Expired' => 0,

                    ];

                }



                $commer = DB::table($commercialTable)

                    ->where('comm_id', $product->id)

                    ->where('member_id', $userId)

                    ->orderBy('id', 'desc')

                    ->first();



                $today = new \DateTime(date('m/d/Y'));



                $expiryDateTime = null;



                if (isset($commer) && !empty($commer->expiry_date)) {



                    $expiryDateTime = \DateTime::createFromFormat(

                        'm/d/Y',

                        $commer->expiry_date

                    );

                }



                if ($expiryDateTime) {



                    $status = $expiryDateTime < $today

                        ? 'Expired'

                        : 'Active';



                } else {



                    $status = 'Inactive';

                }



                if ($status == 'Active') {



                    $productCounts[$indName]['Active'] += 1;



                } elseif ($status == 'Inactive') {



                    $productCounts[$indName]['Inactive'] += 1;



                } elseif ($status == 'Expired') {



                    $productCounts[$indName]['Expired'] += 1;

                }

            }



            return array_values($productCounts);

        }



        // ================= INSURANCE POLICY REPORT =================



        $insurance_policy_report = [



            [

                'title' => 'Commercial',

                'policies' => getPolicyData(

                    'cust_commricial_ind',

                    'commercial_industry',

                    $userId

                )

            ],



            [

                'title' => 'Bond',

                'policies' => getPolicyData(

                    'cust_commricial_bond',

                    'commercial_bond',

                    $userId

                )

            ],



            [

                'title' => 'Health',

                'policies' => getPolicyData(

                    'cust_commricial_health',

                    'commercial_health',

                    $userId

                )

            ],



            [

                'title' => 'Life',

                'policies' => getPolicyData(

                    'cust_commricial_life',

                    'commercial_life',

                    $userId

                )

            ],



            [

                'title' => 'Annuity',

                'policies' => getPolicyData(

                    'cust_commricial_annuity',

                    'commercial_annuity',

                    $userId

                )

            ]

        ];



        // ================= REMINDER / NOTIFICATION / WARNING & POLICY RENEWAL =================

        $todayStr = date('m/d/Y');
        $todayYmd = date('Y-m-d');
        $date10DaysYmd = date('Y-m-d', strtotime('+10 days'));
        $date30DaysYmd = date('Y-m-d', strtotime('+30 days'));

        $formatPolicyRenewal = function ($records, $memberIdColumn = 'member_id') {
            $items = [];
            foreach ($records as $record) {
                $memberId = $record->{$memberIdColumn} ?? null;
                $member = $memberId
                    ? DB::table('customers')->select('filename', 'company_name', 'fname', 'lname')->where('id', $memberId)->first()
                    : null;
                $product = isset($record->ins_id)
                    ? DB::table('cust_commricial_ind')->where('id', $record->ins_id)->value('ind_name')
                    : '';

                $memberName = '';
                if ($member) {
                    $memberName = !empty($member->company_name)
                        ? $member->company_name
                        : trim(($member->fname ?? '') . ' ' . ($member->lname ?? ''));
                }

                $items[] = [
                    'id' => $record->id ?? null,
                    'member_id' => $memberId,
                    'member_no' => $member->filename ?? '',
                    'member_name' => $memberName,
                    'product' => $product ?? '',
                    'expire_date' => $record->date ?? '',
                ];
            }
            return $items;
        };

        $reminderPolicyRenewals = [];
        try {
            $reminderRecords = DB::table('reminder_productrenewal')
                ->whereBetween(
                    DB::raw('STR_TO_DATE(date, "%m/%d/%Y")'),
                    [$todayYmd, $date30DaysYmd]
                )
                ->get();
            $reminderPolicyRenewals = $formatPolicyRenewal($reminderRecords, 'member_id');
        } catch (\Throwable $e) {
            $reminderPolicyRenewals = [];
        }

        $notificationPolicyRenewals = [];
        try {
            $notificationRecords = DB::table('notification_productrenewal')
                ->whereBetween(
                    DB::raw('STR_TO_DATE(date, "%m/%d/%Y")'),
                    [$todayYmd, $date10DaysYmd]
                )
                ->get();
            $notificationPolicyRenewals = $formatPolicyRenewal($notificationRecords, 'member_id');
        } catch (\Throwable $e) {
            $notificationPolicyRenewals = [];
        }

        $warningPolicyRenewals = [];
        try {
            $warningRecords = DB::table('warning_productrenewal')
                ->where('mem_id', $userId)
                ->get();

            $renew = DB::table('corporation_renew_records')->get();
            $existingYears = [];
            foreach ($renew as $formation) {
                $years = explode(',', (string) ($formation->renew_year ?? ''));
                foreach ($years as $year) {
                    $trimmed = trim($year);
                    if ($trimmed !== '') {
                        $existingYears[] = $trimmed;
                    }
                }
            }

            $filteredWarningRecords = $warningRecords->filter(function ($record) use ($existingYears) {
                $year = (int) date('Y', strtotime((string) ($record->date ?? '')));
                return !in_array((string) $year, $existingYears, true);
            });

            $warningPolicyRenewals = $formatPolicyRenewal($filteredWarningRecords, 'mem_id');
        } catch (\Throwable $e) {
            $warningPolicyRenewals = [];
        }

        // ================= WEB-MATCHED REMINDER / NOTIFICATION / WARNING SECTIONS =================

        $calcDaysSlash = function ($resetDate) {
            $parts = explode('/', (string) $resetDate);
            $month = $parts[0] ?? '01';
            $day = $parts[1] ?? '01';
            $year = $parts[2] ?? '1970';
            $yourDate = strtotime($day . '-' . $month . '-' . $year);
            return (int) round(($yourDate - time()) / (60 * 60 * 24));
        };

        $calcDaysDash = function ($resetDate) {
            $parts = explode('-', (string) $resetDate);
            $year = $parts[0] ?? '1970';
            $month = $parts[1] ?? '01';
            $day = $parts[2] ?? '01';
            $yourDate = strtotime($day . '-' . $month . '-' . $year);
            return (int) round(($yourDate - time()) / (60 * 60 * 24));
        };

        $adminProfileWarning = [];
        try {
            $userResetDate = $getdat->reset_date ?? null;
            $notify = empty($userResetDate)
                ? $calcDaysSlash(date('m-d-Y', strtotime('+90 days')))
                : $calcDaysSlash($userResetDate);
            if ($notify <= 2) {
                $adminProfileWarning[] = [
                    'code' => 'Admin',
                    'name' => trim(($getdat->first_name ?? $getdat->fname ?? '') . ' ' . ($getdat->mid_name ?? $getdat->mname ?? '') . ' ' . ($getdat->last_name ?? $getdat->lname ?? '')),
                    'regarding' => 'Admin Login Password Reset',
                    'date' => (string) ($userResetDate ?? ''),
                ];
            }
        } catch (\Throwable $e) {
            $adminProfileWarning = [];
        }

        $empLoginWarning = [];
        $empLoginNotification = [];
        $empLoginReminder = [];
        try {
            $employees = DB::table('employees')->get();
            foreach ($employees as $employee) {
                $notify = empty($employee->resetdate)
                    ? $calcDaysDash(date('m-d-Y', strtotime('+90 days')))
                    : $calcDaysDash($employee->resetdate);
                $row = [
                    'code' => (string) ($employee->employee_id ?? ''),
                    'name' => trim(($employee->fname ?? '') . ' ' . ($employee->mname ?? '') . ' ' . ($employee->lname ?? '')),
                    'regarding' => 'EE / User Login Password Reset',
                    'date' => (string) ($employee->resetdate ?? ''),
                ];
                if ($notify <= 2) {
                    $empLoginWarning[] = $row;
                } elseif ($notify <= 10) {
                    $empLoginNotification[] = $row;
                } elseif ($notify <= 30) {
                    $empLoginReminder[] = $row;
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $empReviewNotification = [];
        $empReviewReminder = [];
        try {
            $empReviews = DB::table('employee_review')->get();
            foreach ($empReviews as $emp) {
                $empData = DB::table('employees')->where('id', $emp->employee_id)->first();
                if (!$empData) {
                    continue;
                }
                $notify = empty($emp->next_rev_date)
                    ? $calcDaysDash(date('m-d-Y', strtotime('+90 days')))
                    : $calcDaysDash($emp->next_rev_date);
                $row = [
                    'code' => (string) ($empData->employee_id ?? ''),
                    'name' => trim(($empData->fname ?? '') . ' ' . ($empData->mname ?? '') . ' ' . ($empData->lname ?? '')),
                    'regarding' => 'EE Review Info',
                    'date' => (string) ($emp->next_rev_date ?? ''),
                ];
                if ($notify <= 2) {
                    // not included in web warning count
                } elseif ($notify <= 10) {
                    $empReviewNotification[] = $row;
                } elseif ($notify <= 30) {
                    $empReviewReminder[] = $row;
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $clientLoginNotification = [];
        try {
            $customerAdmins = DB::table('customers')->where('id', $userId)->where('status', '1')->get();
            foreach ($customerAdmins as $cust) {
                $notify = empty($cust->resetdate)
                    ? $calcDaysSlash(date('m-d-Y', strtotime('+90 days')))
                    : $calcDaysDash($cust->resetdate);
                if ($notify > 2 && $notify <= 10) {
                    $clientLoginNotification[] = [
                        'code' => (string) ($cust->filename ?? ''),
                        'name' => trim(($cust->fname ?? '') . ' ' . ($cust->mname ?? '') . ' ' . ($cust->lname ?? '')),
                        'regarding' => 'Customer Login Password Reset',
                        'date' => (string) ($cust->resetdate ?? ''),
                    ];
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $agentLoginWarning = [];
        $agentLoginNotification = [];
        try {
            $agentAdmins = DB::table('agents')->where('status', '1')->get();
            foreach ($agentAdmins as $ag) {
                $notify = empty($ag->resetdate)
                    ? $calcDaysSlash(date('m-d-Y', strtotime('+90 days')))
                    : $calcDaysDash($ag->resetdate);
                $agName = ($ag->usertype ?? '') === 'Agency'
                    ? (string) ($ag->company_name ?? '')
                    : trim(($ag->fname ?? '') . ' ' . ($ag->mname ?? '') . ' ' . ($ag->lname ?? ''));
                $row = [
                    'code' => (string) ($ag->agent_id ?? ''),
                    'name' => $agName,
                    'regarding' => 'Agent / Broker Login Password Reset',
                    'date' => (string) ($ag->resetdate ?? ''),
                ];
                if ($notify <= 2) {
                    $agentLoginWarning[] = $row;
                } elseif ($notify <= 10) {
                    $agentLoginNotification[] = $row;
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $eoWarning = [];
        $eoNotification = [];
        $eoReminder = [];
        try {
            $eoList = DB::table('e_and_o_ins')->get();
            $todayDt = new \DateTime(date('m/d/Y'));
            foreach ($eoList as $ins) {
                $expiryDt = \DateTime::createFromFormat('m/d/Y', (string) ($ins->policy_end_date ?? ''));
                if (!$expiryDt) {
                    continue;
                }
                $isPast = $expiryDt < $todayDt;
                $diffDays = $todayDt->diff($expiryDt)->days;
                $row = [
                    'code' => (string) ($ins->policy_no ?? $ins->id ?? ''),
                    'name' => (string) ($ins->ins_company_name ?? $ins->company_name ?? 'E & O Insurance'),
                    'regarding' => 'E & O Insurance',
                    'date' => (string) ($ins->policy_end_date ?? ''),
                ];
                if ($isPast || $diffDays <= 2) {
                    $eoWarning[] = $row;
                } elseif ($diffDays > 2 && $diffDays <= 10) {
                    $eoNotification[] = $row;
                } elseif ($diffDays > 10 && $diffDays <= 30) {
                    $eoReminder[] = $row;
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $formatPolicySectionItems = function ($list) {
            return array_map(function ($item) {
                return [
                    'code' => (string) ($item['member_no'] ?? ''),
                    'name' => (string) ($item['member_name'] ?? ''),
                    'regarding' => (string) ($item['product'] ?? 'Policy Renewal'),
                    'date' => (string) ($item['expire_date'] ?? ''),
                ];
            }, $list);
        };

        $buildSections = function ($rawSections) {
            $sections = [];
            foreach ($rawSections as $sec) {
                if (!empty($sec['items'])) {
                    $sections[] = [
                        'title' => $sec['title'],
                        'count' => count($sec['items']),
                        'items' => $sec['items'],
                    ];
                }
            }
            return $sections;
        };

        $reminderSections = $buildSections([
            ['title' => 'EE / User Login Password Reset', 'items' => $empLoginReminder],
            ['title' => 'EE Review Info', 'items' => $empReviewReminder],
            ['title' => 'E & O Insurance', 'items' => $eoReminder],
        ]);
        $totalReminderCount = count($empLoginReminder) + count($empReviewReminder) + count($eoReminder);

        $notificationSections = $buildSections([
            ['title' => 'Agent / Broker Login Password Reset', 'items' => $agentLoginNotification],
            ['title' => 'Customer Login Password Reset', 'items' => $clientLoginNotification],
            ['title' => 'EE / User Login Password Reset', 'items' => $empLoginNotification],
            ['title' => 'EE Review Info', 'items' => $empReviewNotification],
            ['title' => 'Policy Renewal', 'items' => $formatPolicySectionItems($notificationPolicyRenewals)],
            ['title' => 'E & O Insurance', 'items' => $eoNotification],
        ]);
        $totalNotificationCount = count($agentLoginNotification) + count($clientLoginNotification) + count($empLoginNotification) + count($empReviewNotification) + count($notificationPolicyRenewals) + count($eoNotification);

        $warningSections = $buildSections([
            ['title' => 'Admin Login Password Reset', 'items' => $adminProfileWarning],
            ['title' => 'EE / User Login Password Reset', 'items' => $empLoginWarning],
            ['title' => 'Agent / Broker Login Password Reset', 'items' => $agentLoginWarning],
            ['title' => 'Policy Renewal', 'items' => $formatPolicySectionItems($warningPolicyRenewals)],
            ['title' => 'E & O Insurance', 'items' => $eoWarning],
        ]);
        $totalWarningCount = count($adminProfileWarning) + count($empLoginWarning) + count($agentLoginWarning) + count($warningPolicyRenewals) + count($eoWarning);

        $alerts = [
            'reminder' => [
                'title' => 'Reminder',
                'subtitle' => '30 Days',
                'count' => $totalReminderCount,
                'sections' => $reminderSections,
                'policy_renewal' => $reminderPolicyRenewals,
            ],
            'notification' => [
                'title' => 'Notification',
                'subtitle' => '10 Days',
                'count' => $totalNotificationCount,
                'sections' => $notificationSections,
                'policy_renewal' => $notificationPolicyRenewals,
            ],
            'warning' => [
                'title' => 'Warning',
                'subtitle' => '2 Days',
                'count' => $totalWarningCount,
                'sections' => $warningSections,
                'policy_renewal' => $warningPolicyRenewals,
            ],
        ];

        $policy_renewal = [
            'total_count' => count($reminderPolicyRenewals) + count($notificationPolicyRenewals) + count($warningPolicyRenewals),
            'reminder' => $reminderPolicyRenewals,
            'notification' => $notificationPolicyRenewals,
            'warning' => $warningPolicyRenewals,
        ];

        // ================= TO-DO LIST =================

        $todo_list = [];
        try {
            $tasks = DB::table('tasks')
                ->where('whone', 'Member')
                ->where('insurance_company', $userId)
                ->orderBy('id', 'desc')
                ->limit(10)
                ->get();

            foreach ($tasks as $task) {
                $todo_list[] = [
                    'id' => $task->id,
                    'title' => $task->title ?? '',
                    'description' => strip_tags((string) ($task->content ?? '')),
                    'due_date' => $task->duedate ?? '',
                    'priority' => $task->priority ?? '',
                    'status' => $task->work_status ?? '',
                ];
            }
        } catch (\Throwable $e) {
            $todo_list = [];
        }

        // ================= FINAL RESPONSE =================

        return response()->json([
            'status' => true,
            'message' => 'Data fetched successfully.',
            'data' => [
                'today_date' => $todayStr,
                'today_day' => date('l'),
                'header' => $header,
                'alerts' => $alerts,
                'todo_list' => $todo_list,
                'insurance_policy_report' => $insurance_policy_report,
                'policy_renewal' => $policy_renewal,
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



public function countrywisestate(Request $request)

{

    $validator = Validator::make($request->all(), [

        'country' => 'required',

    ]);



    if ($validator->fails()) {

        return response()->json([

            'status' => false,

            'message' => $validator->errors()->first(),

        ], 422);

    }



    $allstate = DB::table('statemaster')

        ->where('countrycode', $request->country)

        ->select('id', 'code', 'countrycode')

        ->get();



    return response()->json([

        'status' => true,

        'message' => 'Data fetched successfully.',

        'data' => $allstate

    ]);

}



public function usastates(Request $request)

{

    try{

    $token = JWTAuth::getToken();

    $apy = JWTAuth::getPayload($token)->toArray();

    $userId = $apy['sub'];



    $getdat = Customer::where('id', $userId)->first();   



    if (!$getdat) {

        return response()->json([

            'status' => false,

            'message' => 'Customer not found'

        ]);

    }



     $usaStates = [



            'AL','AK','AS','AZ','AR','AF','AA','AC','AE','AM','AP',

            'CA','CO','CT','DE','DC','FM','FL','GA','GU','HI','ID',

            'IL','IN','IA','KS','KY','LA','ME','MH','MD','MA','MI',

            'MN','MS','MO','MT','NE','NV','NH','NJ','NM','NY','NC',

            'ND','MP','OH','OK','OR','PW','PA','PR','RI','SC','SD',

            'TN','TX','UT','VT','VI','VA','WA','WV','WI','WY'



        ];



    return response()->json([

        'status' => true,

        'message' => 'Data fetched successfully.',

        'data' => $usaStates

    ]);

 } catch (TokenExpiredException $e) {

 

             return response()->json([

                 'status' => false,

                 'message' => 'Token expired'

             ], 401);

 

         

}

}



public function profileaddupdatecontact(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }



        // Checkbox Values

        $faxbli1 = ($request->faxbli1 == 1 || $request->faxbli1 == 'on') ? 1 : 0;



        $emailbli1 = ($request->emailbli1 == 1 || $request->emailbli1 == 'on') ? 1 : 0;





        // UPDATE

        if (!empty($request->id)) {



            $updateData = [



                'customerid' => $userId,



                'nametype' => $request->nametype,



                'first_name' => $request->firstname,



                'middle_name' => $request->middlename,



                'last_name' => $request->lastname,



                'con_address1' => $request->address1,



                'con_address2' => $request->address2,



                'city_1' => $request->city,



                'state_1' => $request->state,



                'zip_1' => $request->zip,



                'telephone_1' => $request->mobile1,



                'telephonetype_1' => $request->mobiletype1,



                'telephoneext_1' => $request->ext1,



                'telephone_2' => $request->mobile2,



                'telephonetype_2' => $request->mobiletype2,



                'telephoneext_2' => $request->ext2,



                'contact_fax_1' => $request->contact_fax,



                'email_1' => $request->email,



                'faxbli1' => $faxbli1,



                'emailbli1' => $emailbli1,



                'same_as_company_address' => $request->same_as_company_address,



                'same_as_company_telephone' => $request->same_as_company_telephone,



                'same_as_company_email' => $request->same_as_company_email,

            ];



            DB::table('customers_detail')

                ->where('id', $request->id)

                ->update($updateData);



            return response()->json([



                'status' => true,



                'message' => 'Data Updated Successfully.'



            ]);

        }





        // ADD

        $insertId = DB::table('customers_detail')->insertGetId([



            'dmimember_id' => $customer->filename,



            'customerid' => $userId,



            'nametype' => $request->nametype,



            'first_name' => $request->firstname,



            'middle_name' => $request->middlename,



            'last_name' => $request->lastname,



            'con_address1' => $request->address1,



            'con_address2' => $request->address2,



            'city_1' => $request->city,



            'state_1' => $request->state,



            'zip_1' => $request->zip,



            'telephone_1' => $request->mobile1,



            'telephonetype_1' => $request->mobiletype1,



            'telephoneext_1' => $request->ext1,



            'telephone_2' => $request->mobile2,



            'telephonetype_2' => $request->mobiletype2,



            'telephoneext_2' => $request->ext2,



            'contact_fax_1' => $request->contact_fax,



            'email_1' => $request->email,



            'faxbli1' => $faxbli1,



            'emailbli1' => $emailbli1,



            'same_as_company_address' => $request->same_as_company_address,



            'same_as_company_telephone' => $request->same_as_company_telephone,



            'same_as_company_email' => $request->same_as_company_email,



        ]);



        return response()->json([



            'status' => true,

            'message' => 'Data Added Successfully.'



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



public function profilecontactlist(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];

        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }



        // Pagination

        $perPage = $request->per_page ?? 10;



        // Search

        $search = $request->search;



        $query = DB::table('customers_detail')

                    ->where('customerid', $userId);



        // Search All Fields

        if (!empty($search)) {



            $query->where(function($q) use ($search) {



                $q->where('dmimember_id', 'LIKE', "%{$search}%")

                  ->orWhere('nametype', 'LIKE', "%{$search}%")

                  ->orWhere('first_name', 'LIKE', "%{$search}%")

                  ->orWhere('middle_name', 'LIKE', "%{$search}%")

                  ->orWhere('last_name', 'LIKE', "%{$search}%")

                  ->orWhere('con_address1', 'LIKE', "%{$search}%")

                  ->orWhere('con_address2', 'LIKE', "%{$search}%")

                  ->orWhere('city_1', 'LIKE', "%{$search}%")

                  ->orWhere('state_1', 'LIKE', "%{$search}%")

                  ->orWhere('zip_1', 'LIKE', "%{$search}%")

                  ->orWhere('telephone_1', 'LIKE', "%{$search}%")

                  ->orWhere('telephone_2', 'LIKE', "%{$search}%")

                  ->orWhere('contact_fax_1', 'LIKE', "%{$search}%")

                  ->orWhere('email_1', 'LIKE', "%{$search}%");



            });

        }



        $list = $query->orderBy('created_at', 'desc')

                      ->paginate($perPage);



        return response()->json([



            'status' => true,



            'message' => 'Data fetched successfully',



            'current_page' => $list->currentPage(),



            'last_page' => $list->lastPage(),



            'per_page' => $list->perPage(),



            'total' => $list->total(),



            'data' => $list->items()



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



// DELETE API



public function profilecontactdelete(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }



        $check = DB::table('customers_detail')->where('customerid', $userId)->where('id', $request->id)->first();



        if (!$check) {



            return response()->json([

                'status' => false,

                'message' => 'Record not found'

            ]);

        }



        DB::table('customers_detail')

            ->where('id', $request->id)

            ->delete();



        return response()->json([



            'status' => true,



            'message' => 'Data Deleted Successfully'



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



public function profileupdatedata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }





            $updateData = [



                'customerid' => $userId,



                'nametype' => $request->nametype,



                'first_name' => $request->firstname,



                'middle_name' => $request->middlename,



                'last_name' => $request->lastname,



                'con_address1' => $request->address1,



                'con_address2' => $request->address2,



                'city_1' => $request->city,



                'state_1' => $request->state,



                'zip_1' => $request->zip,



                'telephone_1' => $request->mobile1,



                'telephonetype_1' => $request->mobiletype1,



                'telephoneext_1' => $request->ext1,



                'telephone_2' => $request->mobile2,



                'telephonetype_2' => $request->mobiletype2,



                'telephoneext_2' => $request->ext2,



                'contact_fax_1' => $request->contact_fax,



                'email_1' => $request->email,



                'faxbli1' => $faxbli1,



                'emailbli1' => $emailbli1,



                'same_as_company_address' => $request->same_as_company_address,



                'same_as_company_telephone' => $request->same_as_company_telephone,



                'same_as_company_email' => $request->same_as_company_email,

            ];



            DB::table('customers_detail')

                ->where('id', $userId)

                ->update($updateData);



            return response()->json([



                'status' => true,

                'message' => 'Data Updated Successfully.'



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



public function profilegetconversationdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }



        // Pagination

        $perPage = $request->per_page ?? 10;



        // Search

        $search = $request->search;



        $query = DB::table('conversation_sheet as cs')
            ->leftJoin('customers as c', 'c.id', '=', 'cs.customerid')
            ->select(
                'cs.id',
                'cs.creattiondate',
                'cs.day',
                'cs.time',
                'cs.type_user',
                'cs.customerid',
                'cs.conrelatedname as subjectname',
                'c.filename',
                'c.fname',
                'c.mname',
                'c.lname',
                'cs.withwhom',
                'cs.employerid',
                'cs.connotes',
                'cs.othername',
                'cs.created_at',
                'cs.updated_at'
            )
            ->where('cs.type_user', 'Member')
            ->where('cs.customerid', $userId);

        // Search All Fields
        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('cs.creattiondate', 'LIKE', "%{$search}%")
                ->orWhere('cs.day', 'LIKE', "%{$search}%")
                ->orWhere('cs.type_user', 'LIKE', "%{$search}%")
                ->orWhere('cs.time', 'LIKE', "%{$search}%")
                ->orWhere('cs.conrelatedname', 'LIKE', "%{$search}%")
                ->orWhere('cs.connotes', 'LIKE', "%{$search}%")
                ->orWhere('cs.withwhom', 'LIKE', "%{$search}%");

            });
        }

        $conversations = $query
            ->orderBy('cs.created_at', 'desc')
            ->paginate($perPage);



        return response()->json([



            'status' => true,



            'message' => 'Data fetched successfully.',



            'current_page' => $conversations->currentPage(),



            'last_page' => $conversations->lastPage(),



            'per_page' => $conversations->perPage(),



            'total' => $conversations->total(),



            'data' => $conversations->items(),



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



public function profilegetnotedata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }



        // Pagination

        $perPage = $request->per_page ?? 10;

        $search = $request->search;



        $query = DB::table('notes_sheet as ns')
            ->leftJoin('customers as c', 'c.id', '=', 'ns.notecustomerid')
            ->select(
                'ns.id',
                'ns.creattiondate',
                'ns.noteday',
                'ns.notetime',
                'ns.notetype_user',
                'ns.noterelated as subjectname',
                'c.fname',
                'c.lname',
                'ns.notesrelatedcat',
                'ns.notes',
                'ns.noteothername',
                'ns.withwhomnote',
                'ns.created_at',
                'ns.updated_at'
            )
            ->where('ns.notetype_user', 'Member')
            ->where('ns.notecustomerid', $userId);

        // Search All Fields
        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('ns.creattiondate', 'LIKE', "%{$search}%")
                ->orWhere('ns.noteday', 'LIKE', "%{$search}%")
                ->orWhere('ns.notetime', 'LIKE', "%{$search}%")
                ->orWhere('ns.noterelated', 'LIKE', "%{$search}%")
                ->orWhere('ns.notes', 'LIKE', "%{$search}%")
                ->orWhere('ns.notesrelatedcat', 'LIKE', "%{$search}%");

            });
        }

        $conversations = $query
            ->orderBy('ns.created_at', 'desc')
            ->paginate($perPage);

        $conversations->getCollection()->transform(function ($conversation) {

            $conversation->customername = trim(
                ($conversation->fname ?? '') . ' ' .
                ($conversation->lname ?? '')
            );

            unset(
                $conversation->fname,
                $conversation->lname
            );

            return $conversation;
        });



        return response()->json([



            'status' => true,



            'message' => 'Data fetched successfully.',



            'current_page' => $conversations->currentPage(),



            'last_page' => $conversations->lastPage(),



            'per_page' => $conversations->perPage(),



            'total' => $conversations->total(),



            'data' => $conversations->items(),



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



public function profilegetduesdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }



        $status = [

            [

                'id' => 0,

                'name' => 'Inactive',

                'color' => '#ff0000'

            ],

            [

                'id' => 1,

                'name' => 'Active',

                'color' => '#00ff2a'

            ],

            [

                'id' => 2,

                'name' => 'On Hold',

                'color' => '#7c7cff'

            ],

            [

                'id' => 3,

                'name' => 'In Progress',

                'color' => '#fbeb00'

            ],

            [

                'id' => 4,

                'name' => 'Waiting from the Agent',

                'color' => '#FFFFFF'

            ],

            [

                'id' => 5,

                'name' => 'Waiting from the Member',

                'color' => '#FFFFFF'

            ],

            [

                'id' => 6,

                'name' => 'Waiting from the Ins Co',

                'color' => '#FFFFFF'

            ]

        ];



        return response()->json([



            'status' => true,



            'message' => 'Data fetched successfully.',



            'data' => $status,



        ]);



    } catch (TokenExpiredException $e) {

        return response()->json([

            'status' => false,

            'message' => 'Token expired'

        ], 401);



    }

}



public function profilegetduesupdatedata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }

        DB::table('customers')

            ->where('id', $userId)

            ->update([

                'adminstatus' => $request->adminstatuss

            ]);



        return response()->json([

            'status' => true,

            'message' => 'Data updated successfully',

        ]);



        } catch (TokenExpiredException $e) {

            return response()->json([

                'status' => false,

                'message' => 'Token expired'

            ], 401);



    }

}



public function profileconvsubjectaddupdate(Request $request)

{

   try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }

    if (!empty($request->id)) {



        $record = DB::table('relatednames')->where('id', $request->id)->first();



        if (!$record) {

            return response()->json([

                'status' => false,

                'message' => 'Record not found.'

            ]);

        }



        $exists = DB::table('relatednames')

                    ->where('relatednames', $request->subjectname)

                    ->where('id', '!=', $request->id)

                    ->exists();



        if ($exists) {

            return response()->json([

                'status' => false,

                'message' => 'Subject Name already exists.'

            ]);

        }



        DB::table('relatednames')

            ->where('id', $request->id)

            ->update([

                'relatednames' => $request->subjectname,

                'updated_at'   => now()

            ]);



        return response()->json([

            'status' => true,

            'message' => 'Subject Name updated successfully.'

        ]);

    }



    // Add

    $exists = DB::table('relatednames')

                ->where('relatednames', $request->subjectname)

                ->exists();



    if ($exists) {

        return response()->json([

            'status' => false,

            'message' => 'Subject Name already exists.'

        ]);

    }



    $id = DB::table('relatednames')->insertGetId([

        'relatednames' => $request->subjectname,

        'created_at'   => now(),

        'updated_at'   => now()

    ]);



    return response()->json([

        'status' => true,

        'message' => 'Subject Name added successfully.',

        //'id' => $id

    ]);

    } catch (TokenExpiredException $e) {

            return response()->json([

                'status' => false,

                'message' => 'Token expired'

            ], 401);



    }

}



public function profileconvsubjectlist()

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }

    $data = DB::table('relatednames')->orderBy('id','desc')->select('id','relatednames')->get();



    return response()->json([

        'status' => true,

        'data' => $data

    ]);

    } catch (TokenExpiredException $e) {

            return response()->json([

                'status' => false,

                'message' => 'Token expired'

            ], 401);



    }

}



public function profileconvsubjectdelete(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }

    $record = DB::table('relatednames')->where('id', $request->id)->first();



    if (!$record) {

        return response()->json([

            'status' => false,

            'message' => 'Record not found.'

        ]);

    }



    DB::table('relatednames')

      ->where('id', $request->id)

      ->delete();



    return response()->json([

        'status' => true,

        'message' => 'Data deleted successfully.'

    ]);

    } catch (TokenExpiredException $e) {

            return response()->json([

                'status' => false,

                'message' => 'Token expired'

            ], 401);



    }

}



public function profilenotesubjectaddupdate(Request $request)

{

   try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }

    if (!empty($request->id)) {



        $record = DB::table('notesrelateds')->where('id', $request->id)->first();



        if (!$record) {

            return response()->json([

                'status' => false,

                'message' => 'Record not found.'

            ]);

        }



        $exists = DB::table('notesrelateds')

                    ->where('notesrelated', $request->subjectname)

                    ->where('id', '!=', $request->id)

                    ->exists();



        if ($exists) {

            return response()->json([

                'status' => false,

                'message' => 'Subject Name already exists.'

            ]);

        }



        DB::table('notesrelateds')

            ->where('id', $request->id)

            ->update([

                'notesrelated' => $request->subjectname,

                'updated_at'   => now()

            ]);



        return response()->json([

            'status' => true,

            'message' => 'Subject Name updated successfully.'

        ]);

    }



    // Add

    $exists = DB::table('notesrelateds')

                ->where('notesrelated', $request->subjectname)

                ->exists();



    if ($exists) {

        return response()->json([

            'status' => false,

            'message' => 'Subject Name already exists.'

        ]);

    }



    $id = DB::table('notesrelateds')->insertGetId([

        'notesrelated' => $request->subjectname,

        'created_at'   => now(),

        'updated_at'   => now()

    ]);



    return response()->json([

        'status' => true,

        'message' => 'Subject Name added successfully.',

        //'id' => $id

    ]);

    } catch (TokenExpiredException $e) {

            return response()->json([

                'status' => false,

                'message' => 'Token expired'

            ], 401);



    }

}



public function profilenotesubjectlist()

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }

    $data = DB::table('notesrelateds')->orderBy('id','asc')->select('id','notesrelated')->get();



    return response()->json([

        'status' => true,

        'data' => $data

    ]);

    } catch (TokenExpiredException $e) {

            return response()->json([

                'status' => false,

                'message' => 'Token expired'

            ], 401);



    }

}



public function profilenotesubjectdelete(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }

    $record = DB::table('notesrelateds')->where('id', $request->id)->first();



    if (!$record) {

        return response()->json([

            'status' => false,

            'message' => 'Record not found.'

        ]);

    }



    DB::table('notesrelateds')

      ->where('id', $request->id)

      ->delete();



    return response()->json([

        'status' => true,

        'message' => 'Data deleted successfully.'

    ]);

    } catch (TokenExpiredException $e) {

            return response()->json([

                'status' => false,

                'message' => 'Token expired'

            ], 401);



    }

}



public function profilecustomerlist()

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }

     $customers = DB::table('customers')

                        ->where('id', $userId)

                        ->select(

                            'id',

                            'filename',

                            'company_name',

                            'telephone1'

                        )

                        ->get();



    return response()->json([

        'status' => true,

        'data' => $customers

    ]);

    } catch (TokenExpiredException $e) {

            return response()->json([

                'status' => false,

                'message' => 'Token expired'

            ], 401);



    }

}



public function profileconversationaddupdate(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];



        $customer = Customer::find($userId);



        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ], 404);

        }



        $data = [

            'creattiondate'  => $request->date,

            'day'            => $request->day,

            'time'           => $request->time,

            'conrelatedname' => $request->subject,

            'type_user'      => $request->select,

            'withwhom'       => $request->withwhom,

            'othername'      => $request->othername,

            'connotes'       => $request->details,

            'customerid'     => $request->customer,

            'updated_at'     => now()

        ];



        // UPDATE

        if (!empty($request->id)) {



            $conversation = DB::table('conversation_sheet')

                ->where('id', $request->id)

                ->first();



            if (!$conversation) {

                return response()->json([

                    'status' => false,

                    'message' => 'Conversation record not found'

                ], 404);

            }



            DB::table('conversation_sheet')

                ->where('id', $request->id)

                ->update($data);



            return response()->json([

                'status'  => true,

                'message' => 'Conversation updated successfully',

                'id'      => $request->id

            ]);

        }



        // ADD

        $data['created_at'] = now();



        $conversationId = DB::table('conversation_sheet')

            ->insertGetId($data);



        return response()->json([

            'status'  => true,

            'message' => 'Conversation added successfully',

            'id'      => $conversationId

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



public function profilenoteaddupdate(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        // ================= UPDATE =================



        if ($request->filled('id')) {



            $customerexists = DB::table('notes_sheet')

                                ->where('id', $request->id)

                                ->first();



            if (!$customerexists) {



                return response()->json([



                    'status' => false,



                    'message' => 'Data not found'



                ]);

            }



            DB::table('notes_sheet')

                ->where('id', $request->id)

                ->update([



                    'creattiondate' => $request->date,



                    'noteday' => $request->day,



                    'notetime' => $request->time,



                    'noterelated' => $request->subject,



                    'notetype_user' => $request->select,



                    'withwhomnote' => $request->withwhom,



                    'noteothername' => $request->othername,



                    'notesrelatedcat' => $request->tyoeofnote,



                    'notes' => $request->details,



                    'notecustomerid' => $request->customer,



                    'updated_at' => now()



                ]);



            $message = 'Data updated successfully';

        }



        // ================= INSERT =================



        else {



            DB::table('notes_sheet')

                ->insert([



                    'creattiondate' => $request->date,



                    'noteday' => $request->day,



                    'notetime' => $request->time,



                    'noterelated' => $request->subject,



                    'notetype_user' => $request->select,



                    'withwhomnote' => $request->withwhom,



                    'noteothername' => $request->othername,



                    'notesrelatedcat' => $request->tyoeofnote,



                    'notes' => $request->details,



                    'notecustomerid' => $request->customer,



                    'created_at' => now(),



                    'updated_at' => now()



                ]);



            $message = 'Data added successfully';

        }



        return response()->json([



            'status' => true,



            'message' => $message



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



public function termsconditions(Request $request)

{



    

     $termscondition =  DB::table('terms_agreement_master')->where('title','Member')->select('id','title','description')->first();



    return response()->json([

        'status' => true,

        'message' => 'Data fetched successfully.',

        'data' => $termscondition

    ]);



}



public function forgotPassword(Request $request)

    {

        try {



            $customer = Customer::where('email', $request->email)->first();



            if (!$customer) {

                return response()->json([

                    'status' => false,

                    'message' => 'Email not found.'

                ]);

            }



            // Generate 4 digit OTP

            $otp = rand(1000, 9999);



            // Save OTP

            DB::table('customers')->updateOrInsert(

                ['email' => $request->email],

                [

                    'otp' => $otp,

                ]

            );



            // Send Email

            Mail::raw("Your OTP for forgot password is: ".$otp, function ($message) use ($request) {



                $message->to($request->email)

                        ->subject('Forgot Password OTP');



            });



            return response()->json([

                'status' => true,

                'message' => 'OTP sent successfully on email.'

            ]);



        } catch (\Exception $e) {



            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ]);



        }

    }



     public function verifyForgotOtp(Request $request)

    {

        try {



            $checkOtp = DB::table('customers')

                            ->where('email', $request->email)

                            ->where('otp', $request->otp)

                            ->first();



            if (!$checkOtp) {



                return response()->json([

                    'status' => false,

                    'message' => 'Invalid OTP.'

                ]);



            }



            return response()->json([

                'status' => true,

                'message' => 'OTP verified successfully.'

            ]);



        } catch (\Exception $e) {



            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ]);



        }

    }



     public function resetPassword(Request $request)

    {

        try {



          Customer::where('email', $request->email)

                ->update([



                    'password' => Hash::make($request->npassword),



                    'newpassword' => $request->cpassword



                ]);



           

            return response()->json([

                'status' => true,

                'message' => 'Password reset successfully.'

            ]);



        } catch (\Exception $e) {



            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ]);



        }

    }



public function addtypeofinsurance(Request $request)

    {

        try {



            $token = JWTAuth::getToken();

            $apy = JWTAuth::getPayload($token)->toArray();

            $userId = $apy['sub'];



            $getdat = Customer::where('id', $userId)->first();   



            if (!$getdat) {

                return response()->json([

                    'status' => false,

                    'message' => 'Customer not found'

                ]);

            }





            $productId = DB::table('producttypeInsurance')

                ->insertGetId([



                    'name' => $request->name,



                    'businesstype' => $request->type,



                    'memberid' => $userId,

                ]);



            return response()->json([



                'status' => true,



                'message' => 'Product added successfully.',



                'product_id' => $productId



            ]);



        } catch (TokenExpiredException $e) {

 

             return response()->json([

                 'status' => false,

                 'message' => 'Token expired'

             ], 401);

 

         }

    }



public function profilequotelistdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        // ================= PAGINATION =================



        $perPage = $request->per_page ?? 10;



        // ================= SEARCH =================



        $search = $request->search;



        $query = DB::table('quote_admin')

                    ->where('company_name', $getdat->company_name);



        // ================= SEARCH FILTER =================



        if (!empty($search)) {



            $query->where(function ($q) use ($search) {



                $q->where('quot_id', 'LIKE', "%{$search}%")

                  ->orWhere('type', 'LIKE', "%{$search}%")

                  ->orWhere('cont_telephone_number1', 'LIKE', "%{$search}%")

                  ->orWhere('company_name', 'LIKE', "%{$search}%");



            });

        }



        // ================= PAGINATE =================



        $quotes = $query

                    ->orderBy('quot_id', 'DESC')

                    ->paginate($perPage);



        // ================= CUSTOM DATA FORMAT =================



        $data = [];



        foreach ($quotes as $quote) {



            $data[] = [



                'id' => $quote->id,



                'quote_id' => $quote->quot_id,



                'date' => !empty($quote->created_at)

                    ? date('m/d/Y', strtotime($quote->created_at))

                    : '',



                'type' => $quote->type,



                'phone' => $quote->cont_telephone_number1,



                'status' => $quote->status == 1

                    ? 'Active'

                    : 'Inactive',



            ];

        }



        // ================= RESPONSE =================



        return response()->json([



            'status' => true,



            'message' => 'Quote list fetched successfully',



            'current_page' => $quotes->currentPage(),



            'last_page' => $quotes->lastPage(),



            'per_page' => $quotes->perPage(),



            'total' => $quotes->total(),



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



 public function addtypeofinsurancelist(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        // ================= SEARCH =================



        $search = $request->search;



        // ================= PAGINATION =================



        $perPage = $request->per_page ?? 10;



        $query = DB::table('producttypeInsurance')

                    ->where('memberid', $userId);



        // ================= SEARCH FILTER =================



        if (!empty($search)) {



            $query->where(function ($q) use ($search) {



                $q->where('name', 'LIKE', '%' . $search . '%')

                  ->orWhere('businesstype', 'LIKE', '%' . $search . '%');



            });

        }



        // ================= PAGINATE =================



        $products = $query

                        ->orderBy('id', 'DESC')

                        ->paginate($perPage);



        // ================= CUSTOM RESPONSE =================



        $data = [];



        foreach ($products as $product) {



            $hasCommercialRecord = DB::table('cust_commricial_ind')

                                        ->where('customer_id', $userId)

                                        ->count();



            $data[] = [



                'id' => $product->id,



                'name' => $product->name,



                'businesstype' => $product->businesstype,



                'memberid' => $product->memberid,



                'is_delete' => $hasCommercialRecord == 0 ? true : false



            ];

        }



        return response()->json([



            'status' => true,



            'message' => 'Data list fetched successfully.',



            'current_page' => $products->currentPage(),



            'last_page' => $products->lastPage(),



            'per_page' => $products->perPage(),



            'total' => $products->total(),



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



public function addtypeofinsurancegetinsurance(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        $businesstupedara = $getdat->businesstype;



       

        return response()->json([



            'status' => true,



            'message' => 'Data list fetched successfully.',



            'current_page' => $products->currentPage(),



            'last_page' => $products->lastPage(),



            'per_page' => $products->perPage(),



            'total' => $products->total(),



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



public function appontmentgetregarding(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        $getservices=DB::table('services')->select('id','service_name')->get();



        return response()->json([



            'status' => true,



            'message' => 'Data list fetched successfully',



            'data' => $getservices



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



public function appontmentgetsubdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        $id = $request->regarding;

        $data = DB::table('servicetypes')->where('servicetype', $id)->get();



        return response()->json([



            'status' => true,



            'message' => 'Data list fetched successfully',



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



public function gettypeofappt(Request $request)

{

    try {



         $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        $work_type = Appointment_worktype::where('worktype', '!=', 'Work')

                        ->select(

                            'id',

                            'worktype',

                            'color'

                        )

                        ->orderBy('id', 'DESC')

                        ->get();



        $data = [];



        foreach ($work_type as $type) {



            $data[] = [



                'id' => $type->id,



                'name' => $type->worktype,



                'color' => $type->color



            ];

        }



        return response()->json([



            'status' => true,



            'message' => 'Work type list fetched successfully.',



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



public function getappointmentwith(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        $work_type = $request->typeofappt;



        $work_type_emp = DB::table('employees')
            ->select(
                'id',
                'fname',
                'mname',
                'lname'
            )
            ->where(function ($query) use ($work_type) {
                $query->where('work_responsibility', $work_type)
                    ->orWhere('work_responsibility', 'LIKE', $work_type . ',%')
                    ->orWhere('work_responsibility', 'LIKE', '%,' . $work_type)
                    ->orWhere('work_responsibility', 'LIKE', '%,' . $work_type . ',%');
            })
            ->get();



        $data = [];



        foreach ($work_type_emp as $emp) {



            $data[] = [



                'id' => $emp->id,



                'name' => trim(

                    $emp->fname . ' ' .

                    $emp->mname . ' ' .

                    $emp->lname

                )



            ];

        }



        return response()->json([



            'status' => true,



            'message' => 'Employee list fetched successfully.',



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



public function getcustomerlist(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }

        if ($request->nametype == 'member') {

            $data = DB::table('customers')

                ->select('id', 'filename', 'fname', 'lname')

                ->get();

        } elseif ($request->nametype == 'insurance_company') {

            $data = DB::table('insurancecompany')

                ->select('id', 'insuranceid', 'company_name')

                ->get();

        } elseif ($request->nametype == 'agent_broker') {

            $data = DB::table('agents')

                ->select('id', 'agent_id', 'company_name')

                ->get();

        } else {

            $data = [];

        }



        return response()->json([



            'status' => true,



            'message' => 'Employee list fetched successfully.',



            'data' => $data,



        ]);



    }



     catch (TokenExpiredException $e) {



        return response()->json([



            'status' => false,



            'message' => 'Token expired'



        ], 401);



    }

}



public function getparticipantlist(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



       $employee = DB::table('employees')



            ->select('employees.*')



            ->where('employees.status','=',1)



            ->select('employee_id','fname','mname','lname')



            ->orderBy('employees.fname', 'asc')



            ->get();

        return response()->json([



            'status' => true,



            'message' => 'Data list fetched successfully.',



            'data' => $employee

           





        ]);



    }



     catch (TokenExpiredException $e) {



        return response()->json([



            'status' => false,



            'message' => 'Token expired'



        ], 401);



    }

}



public function getprioritylist(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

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



public function appointmentaddupdate(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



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



        // UPDATE CASE

        if (!empty($request->id)) {



            $checkAppointment->where('id', '!=', $request->id);

        }



        $isBooked = $checkAppointment->count();



        if ($isBooked > 0) {



            return response()->json([



                'status' => false,



                'message' => 'Appointment slot already booked'



            ]);

        }



        // ================= SAVE DATA =================



        $appointment->regard_short =

            $request->regarding_shortname;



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

            'Member';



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

                ->where('insuranceid', $request->insurance_company)

                ->first();



            $appointment->client_id =

                $request->insurance_company;



            $appointment->client_id_no =

                $insurancecompany->id ?? '';



            $client_email =

                $insurancecompany->email ?? '';

        }



        elseif ($request->name == "agent_broker") {



            $agent = DB::table('agents')

                ->where('agent_id', $request->agent_broker)

                ->first();



            $appointment->client_id =

                $request->agent_broker;



            $appointment->client_id_no =

                $agent->id ?? '';



            $client_email =

                $agent->email ?? '';

        }



        elseif ($request->name == "member") {



            $member = DB::table('customers')

                ->where('filename', $request->member)

                ->first();



            $appointment->client_id =

                $request->member;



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



            'status' => true,



            'message' => $message,



            //'appointment_id' => $appointment->id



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

public function appointmentdelete(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Customer::find($userId);



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }



        $validator = Validator::make($request->all(), [

            'id' => 'required|integer'

        ]);



        if ($validator->fails()) {



            return response()->json([

                'status' => false,

                'message' => $validator->errors()->first()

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

public function appointmentlistdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Customer::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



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



public function profilegetconversationdelete(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        $id = $request->id;

        $conversation = DB::table('conversation_sheet')

                            ->where('id', $id)

                            ->first();



        if (!$conversation) {



            return response()->json([



                'status' => false,



                'message' => 'Conversation data not found'



            ]);

        }



        // ================= DELETE =================



        DB::table('conversation_sheet')

            ->where('id', $id)

            ->delete();



        return response()->json([



            'status' => true,



            'message' => 'Conversation sheet deleted successfully'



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



public function profilenotedelete(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        $id = $request->id;

        $conversation = DB::table('notes_sheet')

                            ->where('id', $id)

                            ->first();



        if (!$conversation) {



            return response()->json([



                'status' => false,



                'message' => 'Note data not found'



            ]);

        }



        // ================= DELETE =================



        DB::table('notes_sheet')

            ->where('id', $id)

            ->delete();



        return response()->json([



            'status' => true,



            'message' => 'Note sheet deleted successfully'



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



public function tasklistdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        // ================= SEARCH =================



        $search = $request->search;



        // ================= PAGINATION =================



        $perPage = $request->per_page ?? 10;



        // ================= QUERY =================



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

    $searchValue = "%{$search}%";

        $q->where('tasks.priority', 'LIKE', $searchValue)
        ->orWhere('tasks.title', 'LIKE', $searchValue)
        ->orWhere('tasks.content', 'LIKE', $searchValue)
        ->orWhere('tasks.duedate', 'LIKE', $searchValue)
        ->orWhere('tasks.day', 'LIKE', $searchValue)
        ->orWhere('tasks.creattiondate', 'LIKE', $searchValue)
        ->orWhere('tasks.time', 'LIKE', $searchValue)
        ->orWhere('tasks.work_status', 'LIKE', $searchValue)
        ->orWhere('tasks.whone', 'LIKE', $searchValue)

        // Employee
        ->orWhere('employees.fname', 'LIKE', $searchValue)
        ->orWhere('employees.mname', 'LIKE', $searchValue)
        ->orWhere('employees.lname', 'LIKE', $searchValue)
        ->orWhereRaw(
            "CONCAT(employees.fname, ' ', employees.mname, ' ', employees.lname) LIKE ?",
            [$searchValue]
        )

        // Insurance Company
        ->orWhere('insurancecompany.company_name', 'LIKE', $searchValue)
        ->orWhere('insurancecompany.insuranceid', 'LIKE', $searchValue)

        // Agent
        ->orWhere('agents.agent_id', 'LIKE', $searchValue)
        ->orWhere('agents.fname', 'LIKE', $searchValue)
        ->orWhere('agents.lname', 'LIKE', $searchValue)
        ->orWhereRaw(
            "CONCAT(agents.fname, ' ', agents.lname) LIKE ?",
            [$searchValue]
        )

        // Member
        ->orWhere('members.filename', 'LIKE', $searchValue)
        ->orWhere('members.fname', 'LIKE', $searchValue)
        ->orWhere('members.lname', 'LIKE', $searchValue)
        ->orWhereRaw(
            "CONCAT(members.fname, ' ', members.lname) LIKE ?",
            [$searchValue]
        );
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

                $for_whom_id = 0;       // Database ID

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

                    $customer->first_name . ' ' .

                    $customer->last_name;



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



    }



    catch (\Exception $e) {



        return response()->json([



            'status' => false,



            'message' => $e->getMessage()



        ], 500);

    }

}



public function taskaddupdate(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        $combinedValue = '';



        if ($request->whom == 'Insurance Company') {



            $combinedValue = $request->insurancecompany;



        }



        elseif ($request->whom == 'Agent / Agency') {



            $combinedValue = $request->agentagency;



        }



        elseif ($request->whom == 'Member') {



            $combinedValue = $request->member;



        }



        elseif ($request->whom == 'Other') {



            $combinedValue = $request->othername;

        }



        // ================= UPDATE =================



        if ($request->filled('id')) {



            $task = DB::table('tasks')

                        ->where('id', $request->id)

                        ->first();



            if (!$task) {



                return response()->json([



                    'status' => false,



                    'message' => 'Task not found'



                ]);

            }



            DB::table('tasks')

                ->where('id', $request->id)

                ->update([



                    'title' => $request->subject,



                    'content' => $request->description,



                    'employeeid' => $request->employee,



                    'status' => 1,



                    'etime' => $request->status,



                    'insurance_company' => $combinedValue,



                    'whone' => $request->whom,



                    'othername' => $request->othername,



                    'priority' => $request->priority,



                    'duedate' => $request->duedate,



                    'creattiondate' => $request->date,



                    'time' => $request->time,



                    'day' => $request->day,



                    'updated_at' => now()



                ]);



            $message = 'Task updated successfully';

        }



        // ================= INSERT =================



        else {



            DB::table('tasks')

                ->insert([



                    'title' => $request->subject,



                    'content' => $request->description,



                    'admin_id' => $userId,



                    'employeeid' => $request->employee,



                    'status' => 1,



                    'etime' => $request->status,



                    'whone' => $request->whom,



                    'insurance_company' => $combinedValue,



                    'priority' => $request->priority,



                    'duedate' => $request->duedate,



                    'creattiondate' => $request->date,



                    'time' => $request->time,



                    'day' => $request->day,



                    'created_at' => now(),



                    'updated_at' => now()



                ]);



            $message = 'Task added successfully';

        }



        return response()->json([



            'status' => true,



            'message' => $message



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



public function taskdeletedata(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        $id = $request->id;

        $task = DB::table('tasks')

                    ->where('id', $id)

                    ->first();



        if (!$task) {



            return response()->json([



                'status' => false,



                'message' => 'Task not found'



            ]);

        }



        // ================= DELETE =================



        DB::table('tasks')

            ->where('id', $id)

            ->delete();



        return response()->json([



            'status' => true,



            'message' => 'Task deleted successfully'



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



public function taskaddgetemployee(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        $emp1 = DB::table('employees')->where('fname','!=','')->select('id','fname','mname','lname')->get();



        return response()->json([



            'status' => true,



            'message' => 'Data fetched successfully',



            'data' => $emp1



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



public function howtodolist(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



         // ================= SEARCH =================



        $search = $request->search;



        // ================= PAGINATION =================



        $perPage = $request->per_page ?? 10;



        // ================= QUERY =================



        $query = DB::table('howtodos');



        // ================= SEARCH =================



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



public function howtodoaddupdate(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

        }



        // ================= VALIDATION =================



        $validator = Validator::make($request->all(), [



            'subject' => 'required'



        ]);



        if ($validator->fails()) {



            return response()->json([



                'status' => false,



                'message' => $validator->errors()->first()



            ]);

        }



        DB::beginTransaction();



        $finalstep = $request->finalstep ? 1 : 0;

        $view_access_ee_user = $request->view_access_ee_user ? 1 : 0;

        $access_for_client = $request->access_for_client ? 1 : 0;

        $access_for_client_employee = $request->access_for_client_employee ? 1 : 0;



        /*

        |--------------------------------------------------------------------------

        | UPDATE HOWTODO

        |--------------------------------------------------------------------------

        */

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



                $s3Path = s3_upload($file, 'internal/adminupload', 's3', $newFileName);



                $fileMap[$originalName] = basename($s3Path);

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



    }



    catch (\Exception $e) {



        return response()->json([



            'status' => false,



            'message' => $e->getMessage()



        ], 500);

    }

}



public function howtodoDelete(Request $request)

{

    try {



     $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Customer not found'



            ]);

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



public function customerregister(Request $request)

    {

        try {

            $token = JWTAuth::getToken();

            $apy = JWTAuth::getPayload($token)->toArray();

            $userId = $apy['sub'];

            $customer = Customer::where('id', $userId)->first();

            if (!$customer) {

                return response()->json([

                    'status' => false,

                    'message' => 'Customer not found'

                ]);

            }



            $customerid = DB::table('customers')

                ->where('businesstype', $request->businesstype)

                ->orderBy('id', 'desc')

                ->first();



            if (!empty($customerid->filename)) {



                if ($request->businesstype == 'Personal') {



                    $cuscode = intval(substr($customerid->filename, 9)) + 1;

                    $cuscode1 = str_pad($cuscode, 4, '0', STR_PAD_LEFT);



                    $cus_id = 'P-' . $request->country . '-' . $request->cont_state . '-' . $cuscode1;

                } else {



                    $cuscode = intval(substr($customerid->filename, 9)) + 1;

                    $cuscode1 = str_pad($cuscode, 5, '0', STR_PAD_LEFT);



                    $cus_id = 'B-' . $request->country . '-' . $request->cont_state . '-' . $cuscode1;

                }

            } else {



                if ($request->businesstype == 'Personal') {

                    $cus_id = 'P-' . $request->country . '-' . $request->cont_state . '-0001';

                } else {

                    $cus_id = 'B-' . $request->country . '-' . $request->cont_state . '-00001';

                }

            }



            $customer = new Customer();

            $customer->filename = $cus_id;

            $customer->position = $request->position;

            $customer->company_name = $request->company_name;

            $customer->business_name = $request->business_name;

            $customer->businesstype = $request->businesstype;

            $customer->typename = $request->nametype;

            $customer->fname = $request->fname;

            $customer->mname = $request->mname;

            $customer->lname = $request->lname;

            $customer->frontend_login = 1;

            $customer->new_member = 1;

            $customer->adminstatus = 0;

            $customer->address = $request->cont_address;

            $customer->country = $request->country;

            $customer->state = $request->cont_state;

            $customer->city = $request->cont_city;

            $customer->zip = $request->cont_zip;

            $customer->telephone1 = $request->cont_telephone_number1;

            $customer->telephone1type = $request->cont_telephone_type1;

            $customer->telephone1ext = $request->cont_telephone_ext1;

            $customer->telephone2 = $request->cont_telephone_number2;

            $customer->telephone2type = $request->cont_telephone_type2;

            $customer->telephone2ext = $request->cont_telephone_ext2;

            $customer->fax = $request->fax;

            $customer->email = $request->email; 

            $customer->user_name = $request->email;

            //$customer->product_name = $request->product_name;



            $customer->question1 = $request->question1;

            $customer->question2 = $request->question2;

            $customer->question3 = $request->question3;



            $customer->answer1 = $request->answer1;

            $customer->answer2 = $request->answer2;

            $customer->answer3 = $request->answer3;



            $customer->verfi_code = '';

            $customer->status = 3;

            $customer->password = Hash::make($request->cpassword);

            $customer->newpassword = $request->cpassword;

            $customer->resetdays = $request->resetdays;

            $customer->resetdate = $request->resetdate;

            $customer->startdate = date('d-m-Y');



            $customer->save();



            // Newly inserted ID

            $id = $customer->id;



            $status = 3;



            if (empty($customer->password)) {



                $password = $request->cpassword;



                DB::table('customers')

                    ->where('id', $id)

                    ->update([

                        'status' => $status,

                        'password' => Hash::make($password),

                        'newpassword' => $password,

                        'resetdays' => $request->resetdays,

                        'resetdate' => $request->resetdate,

                        'startdate' => date('d-m-Y')

                    ]);

            }



            return response()->json([

                'status' => true,

                'message' => 'Member Registered Successfully',

                'member_id' => $cus_id,

                'customer_id' => $customer->id

            ]);



        } catch (\Exception $e) {



            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);

        }

    }



public function profilequotelist(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }



        $search = $request->search;

        $perPage = $request->per_page ?? 10;



        $query = DB::table('quote_admin')

            ->where('company_name', $customer->company_name);



        // Search

        if (!empty($search)) {



            $query->where(function ($q) use ($search) {



                $q->where('quot_id', 'LIKE', "%{$search}%")

                  ->orWhere('type', 'LIKE', "%{$search}%")

                  ->orWhere('cont_telephone_number1', 'LIKE', "%{$search}%")

                  ->orWhere('company_name', 'LIKE', "%{$search}%");

            });

        }



        $quotes = $query

            ->orderBy('quot_id', 'ASC')

            ->paginate($perPage);



        $data = [];



        foreach ($quotes as $quote) {



            $data[] = [



                'sr_no' => $quotes->firstItem() + count($data),



                'id' => $quote->id,



                'date' => !empty($quote->created_at)

                    ? date('m/d/Y', strtotime($quote->created_at))

                    : '',



                'quote_id' => $quote->quot_id,



                'type' => $quote->type,



                'phone' => $quote->cont_telephone_number1,



                'status' => $quote->status,



                'status_text' => $quote->status == 1

                    ? 'Active'

                    : 'Inactive',



                // 'quote_url' => url('/customers/memberquote'),

            ];

        }



        return response()->json([



            'status' => true,

            'message' => 'Quote list fetched successfully',



            'current_page' => $quotes->currentPage(),

            'last_page' => $quotes->lastPage(),

            'per_page' => $quotes->perPage(),

            'total' => $quotes->total(),



            'data' => $data



        ]);



    } catch (\Exception $e) {



        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);

    }

}



public function appointmentcalanderdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }

       

        $startDate = Carbon::createFromFormat('m/d/Y', $request->startdate)

            ->format('Y-m-d');

        $endDate = Carbon::createFromFormat('m/d/Y', $request->enddate)

            ->format('Y-m-d');



        $workTypes = Appointment_worktype::select(

            'worktype as title',

            'color'

        )->get();



        $header_items = [];



        foreach ($workTypes as $work) {



            $header_items[] = [

                'title' => $work->title,

                'color' => $work->color

            ];

        }



        // =========================

        // GET APPOINTMENTS

        // =========================



        $appointments = Appointment::whereBetween('startdate', [$startDate, $endDate])

            ->where('appointment_by', 'Member')

            ->orderBy('startdate', 'ASC')

            ->orderBy('starttime', 'ASC')

            ->get();



        // =========================

        // GROUP DATA DATEWISE

        // =========================



        $groupedData = [];



        foreach ($appointments as $appo) {



            $date = Carbon::parse($appo->startdate)->format('m/d/Y');



            // =========================

            // EMPLOYEE DETAILS

            // =========================



            $employee = DB::table('employees')

                ->select('id', 'fname', 'mname', 'lname')

                ->where('id', '=', $appo->appo_with)

                ->first();



            $emp_full_name = $employee

                ? trim("{$employee->fname} {$employee->mname} {$employee->lname}")

                : '';



            // =========================

            // CLIENT DETAILS

            // =========================



            if ($appo->client_type == "insurance_company") {



                $insurancecompany = DB::table('insurancecompany')

                    ->select('company_name')

                    ->where('insuranceid', '=', $appo->client_id)

                    ->first();



                $client_name = $insurancecompany

                    ? "{$insurancecompany->company_name} ({$appo->client_id})"

                    : '';



            } elseif ($appo->client_type == "agent_broker") {



                $agent = DB::table('agents')

                    ->select('company_name')

                    ->where('agent_id', '=', $appo->client_id)

                    ->first();



                $client_name = $agent

                    ? "{$agent->company_name} ({$appo->client_id})"

                    : '';



            } else {



                $member = DB::table('customers')

                    ->select('company_name')

                    ->where('filename', '=', $appo->client_id)

                    ->first();



                $client_name = $member

                    ? "{$member->company_name} ({$appo->client_id})"

                    : '';

            }



            // =========================

            // SUB TYPE

            // =========================



            $subtype = DB::table('servicetypes')

                ->where('id', $appo->sub_type)

                ->first();



            if (!empty($subtype->servicename)) {



                $sub = $subtype->servicename;



            } else {



                $sub = '';

            }



            // =========================

            // PARTICIPANTS

            // =========================



            $employeesString = '';



            if (!empty($appo->participant)) {



                $participantIds = explode(',', $appo->participant);



                $employeesArray = [];



                foreach ($participantIds as $participantId) {



                    $participantEmployee = DB::table('employees')

                        ->select('employees.*', 'teams.team as team')

                        ->leftJoin('teams', 'teams.id', '=', 'employees.team')

                        ->where('employees.employee_id', '=', $participantId)

                        ->first();



                    if ($participantEmployee) {



                        $employeeDetails =

                            $participantEmployee->fname . ' ' .

                            ($participantEmployee->mname ? $participantEmployee->mname . ' ' : '') .

                            $participantEmployee->lname . ' / ' .

                            $participantEmployee->team;



                        $employeesArray[] = $employeeDetails;

                    }

                }



                $employeesString = implode(', ', $employeesArray);

            }



            // =========================

            // CREATE DATE INDEX

            // =========================



            if (!isset($groupedData[$date])) {



                $groupedData[$date] = [

                    'date' => $date,

                    'data' => []

                ];

            }



            // =========================

            // ADD APPOINTMENT DATA

            // =========================



            $groupedData[$date]['data'][] = [



                'type' => $appo->work_type,



                'value' => [



                    'id' => $appo->id,



                    'in_time' => date('h:i a', strtotime($appo->starttime)),



                    'out_time' => date('h:i a', strtotime($appo->endtime)),



                    'type' => $appo->work_type_id,



                    'regard_short' => $appo->regard_short,



                    'appointmentwithwhom' => $client_name,



                    'appointmentwith' => $emp_full_name,



                    'sub' => $sub,



                    'participants' => $employeesString,

                ]

            ];

        }



        // =========================

        // FINAL DATE ITEMS

        // =========================



        $date_items = array_values($groupedData);



        return response()->json([



            'status' => true,



            'message' => 'Data list fetched successfully',



            'startdate' => Carbon::parse($startDate)->format('m/d/Y'),



            'enddate' => Carbon::parse($endDate)->format('m/d/Y'),



            'header_items' => $header_items,



            'date_items' => $date_items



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



public function taskgetforwhomwisedatalist(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];

        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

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



public function howtodoid(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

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



 public function profileproductupdate(Request $request)

    {

        try{

        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Customer::where('id', $userId)->first();



        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Customer not found'

            ]);

        }



        $data = [

            'add1'            => $request->address1,

            'add2'            => $request->address2,

            'city'            => $request->physical_city,

            'state'           => $request->physical_state,

            'zip'             => $request->physical_zip,

            'Samadd1'         => $request->Samadd1 ?? 0,

            'business_status' => $request->business_status,

            'business_date'   => $request->business_date,

        ];



        $exists = DB::table('product_customerinfo')

                    ->where('c_id', $userId)

                    ->exists();



        if ($exists) {



            DB::table('product_customerinfo')

                ->where('c_id', $userId)

                ->update($data);



            return response()->json([

                'status' => true,

                'message' => 'Address updated successfully.'

            ]);

        }



        $data['c_id'] = $userId;



        DB::table('product_customerinfo')->insert($data);



        return response()->json([

            'status' => true,

            'message' => 'Address saved successfully.'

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



public function profileproducttypeinsuracelist(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];



        $customer = Customer::find($userId);



        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Customer not found.'

            ], 404);

        }



        // Customer business type

        $businessType = $customer->type; // change to businesstype if that's your column name



        // Already added products

        $addedProducts = DB::table('producttypeInsurance')

            ->where('memberid', $userId)

            ->pluck('name')

            ->toArray();



        $insuranceTypes = [];

        $id = 1;



        // Personal / Commercial

        if ($businessType == 'Personal') {



            if (!in_array('Personal Line', $addedProducts)) {

                $insuranceTypes[] = [

                    'id' => $id++,

                    'name' => 'Personal Line'

                ];

            }



        } else {



            if (!in_array('Business Line', $addedProducts)) {

                $insuranceTypes[] = [

                    'id' => $id++,

                    'name' => 'Business Line'

                ];

            }

        }



        // Other products

        $otherTypes = [

            'Annuity',

            'Bond',

            'Health',

            'Life'

        ];



        foreach ($otherTypes as $type) {



            if (!in_array($type, $addedProducts)) {

                $insuranceTypes[] = [

                    'id' => $id++,

                    'name' => $type

                ];

            }

        }



        return response()->json([

            'status' => true,

            'message' => 'Insurance types fetched successfully.',

            'data' => $insuranceTypes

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



public function profileproducttypeinsuraceadd(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $customerId = $payload['sub'];



        $customer = Customer::find($customerId);



        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Customer not found.'

            ], 404);

        }



        $productId = DB::table('producttypeInsurance')->insertGetId([

            'name'         => $request->name,

            'businesstype' => $customer->businesstype,

            'memberid'     => $customerId,

        ]);



        return response()->json([

            'status' => true,

            'message' => 'Product added successfully.',

            'id' => $productId,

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



public function profileproducttypeinsurancedelete(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $customerId = $payload['sub'];



        $customer = Customer::find($customerId);



        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Customer not found.'

            ], 404);

        }

        $id = $request->id;

        $product = DB::table('producttypeInsurance')

            ->where('id', $request->id)

            ->where('memberid', $customerId)

            ->first();



        if (!$product) {

            return response()->json([

                'status' => false,

                'message' => 'Product not found.'

            ], 404);

        }



        DB::table('producttypeInsurance')

            ->where('id', $request->id)

            ->delete();



        return response()->json([

            'status' => true,

            'message' => 'Product deleted successfully.'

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



public function profileproductinsuracelist(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $customerId = $payload['sub'];



        $customer = Customer::find($customerId);



        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Customer not found.'

            ], 404);

        }



        $perPage = $request->input('per_page', 10);



        $query = DB::table('producttypeInsurance')

                    ->where('memberid', $customerId);



        // Search by product name only

        if ($request->filled('search')) {



            $search = trim($request->search);



            $query->where('name', 'LIKE', "%{$search}%");

        }



        $products = $query->orderBy('id', 'DESC')->paginate($perPage);



        $data = [];



        foreach ($products as $product) {



            $data[] = [

                'id' => $product->id,

                'name' => $product->name,

                //'business_type' => $product->businesstype,

            ];

        }



        return response()->json([

            'status' => true,

            'message' => 'Product list fetched successfully.',

            'current_page' => $products->currentPage(),

            'last_page' => $products->lastPage(),

            'per_page' => $products->perPage(),

            'total' => $products->total(),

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

    public function signupCheckEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $email = strtolower(trim($request->email));
        $customer = $this->findSignupCustomerByEmail($email);

        if ($this->isCompletedSignupCustomer($customer)) {
            return response()->json([
                'status' => true,
                'available' => false,
                'pending' => false,
                'message' => 'This email already in used',
            ]);
        }

        return response()->json([
            'status' => true,
            'available' => true,
            'pending' => !empty($customer),
            'customer_id' => $customer->id ?? null,
            'message' => 'Email is available.',
        ]);
    }

    public function signupGetCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'businesstype' => 'required|in:Personal,Business',
            'nametype' => 'required',
            'fname' => 'required|string',
            'lname' => 'required|string',
            'cont_address' => 'required|string',
            'country' => 'required|string',
            'cont_city' => 'required|string',
            'cont_state' => 'required|string',
            'cont_zip' => 'required|string',
            'cont_telephone_number1' => 'required|string',
            'cont_telephone_type1' => 'required|string',
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        if ($request->businesstype === 'Business') {
            if (trim((string) $request->company_name) === '' || trim((string) $request->business_name) === '') {
                return response()->json([
                    'status' => false,
                    'message' => 'Company Name and Business Name are required.',
                ], 422);
            }
        }

        if ($request->cont_telephone_type1 === 'Office' && trim((string) $request->cont_telephone_ext1) === '') {
            return response()->json([
                'status' => false,
                'message' => 'Telephone 1 extension is required for Office type.',
            ], 422);
        }

        $email = strtolower(trim($request->email));
        $customer = $this->findSignupCustomerByEmail($email);

        if ($this->isCompletedSignupCustomer($customer)) {
            return response()->json([
                'status' => false,
                'message' => 'This email already in used',
            ], 409);
        }

        $key = 'memservice-otp:' . hash('sha256', $email);
        $maxAttempts = 5;
        $decaySeconds = 3600;

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'status' => false,
                'message' => 'Maximum 5 OTP requests allowed. Please try again after '
                    . ceil($seconds / 60) . ' minutes.',
            ], 429);
        }

        try {
            $code = '';
            $permittedChars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*';
            for ($i = 0; $i < 8; $i++) {
                $code .= $permittedChars[random_int(0, strlen($permittedChars) - 1)];
            }

            $customerData = [
                'businesstype' => $request->businesstype,
                'company_name' => $request->company_name,
                'business_name' => $request->business_name,
                'typename' => $request->nametype,
                'fname' => $request->fname,
                'mname' => $request->mname,
                'lname' => $request->lname,
                'address' => $request->cont_address,
                'country' => $request->country,
                'city' => $request->cont_city,
                'state' => $request->cont_state,
                'zip' => $request->cont_zip,
                'telephone1' => $request->cont_telephone_number1,
                'telephone1type' => $request->cont_telephone_type1,
                'telephone1ext' => $request->cont_telephone_ext1,
                'telephone2' => $request->cont_telephone_number2,
                'telephone2type' => $request->cont_telephone_type2,
                'telephone2ext' => $request->cont_telephone_ext2,
                'email' => $email,
                'user_name' => $email,
                'verfi_code' => $code,
                'status' => 3,
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if ($customer) {
                DB::table('customers')->where('id', $customer->id)->update($customerData);
                $customerId = $customer->id;
            } else {
                $customerData['created_at'] = date('Y-m-d H:i:s');
                $customerId = DB::table('customers')->insertGetId($customerData);
            }

            $fname = trim($request->fname . ' ' . $request->lname);
            $html = '
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
            </head>
            <body style="margin:0;padding:20px;font-family:Arial,Helvetica,sans-serif;color:#222;">
                <table role="presentation" cellpadding="0" cellspacing="0"
                       style="width:100%;max-width:800px;border:1px solid #ccc;margin:0 auto;">
                    <tr>
                        <td style="background:#29abe2;color:#fff;padding:10px;text-align:center;font-size:20px;font-weight:bold;">
                            Do My Insurance Email Verification
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:15px;">
                            <table role="presentation" cellpadding="5" cellspacing="0"
                                   style="width:100%;font-size:14px;text-align:left;">
                                <tr>
                                    <td>Name</td>
                                    <td>:</td>
                                    <td>' . e($fname) . '</td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>:</td>
                                    <td>' . e($email) . '</td>
                                </tr>
                                <tr>
                                    <td>Verification Code</td>
                                    <td>:</td>
                                    <td>' . e($code) . '</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#025f86;color:#fff;font-size:12px;text-align:center;padding:10px;">
                            &copy; 2026 Do My Insurance. All Rights Reserved.
                        </td>
                    </tr>
                </table>
            </body>
            </html>';

            try {
                Mail::html($html, function ($message) use ($email) {
                    $message->to($email)
                        ->from(config('mail.from.address'), config('mail.from.name'))
                        ->subject('DMI Code Verification');
                });
            } catch (\Throwable $mailError) {
                \Log::error('signupGetCode email failed', [
                    'email' => $email,
                    'message' => $mailError->getMessage(),
                ]);

                if (!config('app.debug')) {
                    throw $mailError;
                }

                \Log::info('signupGetCode local verification code', [
                    'email' => $email,
                    'code' => $code,
                ]);
            }

            RateLimiter::hit($key, $decaySeconds);

            return response()->json([
                'status' => true,
                'message' => 'Verification code sent successfully. Please check your email.',
                'customer_id' => $customerId,
                'email' => $email,
            ]);
        } catch (\Throwable $e) {
            \Log::error('signupGetCode failed', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to process your request. Please try again.',
            ], 500);
        }
    }

    public function signupVerifyCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'code' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $email = strtolower(trim($request->email));
        $code = trim((string) $request->code);
        $customer = $this->findSignupCustomerByEmail($email);

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'Please click Get Code first.',
            ], 404);
        }

        if ($this->isCompletedSignupCustomer($customer)) {
            return response()->json([
                'status' => false,
                'message' => 'This email already in used',
            ], 409);
        }

        if (trim((string) $customer->verfi_code) === '' || trim((string) $customer->verfi_code) !== $code) {
            return response()->json([
                'status' => false,
                'verified' => false,
                'message' => 'Invalid verification code. Please check your email and try again.',
            ], 422);
        }

        return response()->json([
            'status' => true,
            'verified' => true,
            'customer_id' => $customer->id,
            'email' => $email,
            'message' => 'Verification code verified successfully.',
        ]);
    }

    public function signupRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required',
            'code' => 'required|string',
            'businesstype' => 'required|in:Personal,Business',
            'fname' => 'required|string',
            'lname' => 'required|string',
            'cont_address' => 'required|string',
            'country' => 'required|string',
            'cont_city' => 'required|string',
            'cont_state' => 'required|string',
            'cont_zip' => 'required|string',
            'cont_telephone_number1' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string',
            'cpassword' => 'required|string',
            'term' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        if (!in_array((string) $request->term, ['1', 'true', 'on'], true) && $request->term !== true && $request->term !== 1) {
            return response()->json([
                'status' => false,
                'message' => 'Please agree to the Terms and Conditions.',
            ], 422);
        }

        $password = (string) $request->password;
        $confirmPassword = (string) $request->cpassword;

        if ($password !== $confirmPassword) {
            return response()->json([
                'status' => false,
                'message' => 'Password and Confirm Password must be same.',
            ], 422);
        }

        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]{8,}$/', $password)) {
            return response()->json([
                'status' => false,
                'message' => 'Password must be at least 8 characters and include uppercase, lowercase, number, and special character.',
            ], 422);
        }

        if ($request->businesstype === 'Business') {
            if (trim((string) $request->company_name) === '' || trim((string) $request->business_name) === '') {
                return response()->json([
                    'status' => false,
                    'message' => 'Company Name and Business Name are required.',
                ], 422);
            }
        }

        try {
            $email = strtolower(trim($request->email));
            $customer = DB::table('customers')->where('id', $request->customer_id)->first();

            if (!$customer) {
                return response()->json([
                    'status' => false,
                    'message' => 'Signup session not found. Please click Get Code again.',
                ], 404);
            }

            if (strtolower(trim((string) $customer->email)) !== $email) {
                return response()->json([
                    'status' => false,
                    'message' => 'Email does not match the verified signup record.',
                ], 422);
            }

            if ($this->isCompletedSignupCustomer($customer)) {
                return response()->json([
                    'status' => false,
                    'message' => 'This email already in used',
                ], 409);
            }

            if (trim((string) $customer->verfi_code) === '' || trim((string) $customer->verfi_code) !== trim((string) $request->code)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Please verify the email code before creating your account.',
                ], 422);
            }

            $cusId = $this->generateSignupMemberId(
                $request->businesstype,
                $request->country,
                $request->cont_state
            );

            $fname = trim($request->fname . ' ' . $request->mname . ' ' . $request->lname);

            DB::table('customers')->where('id', $customer->id)->update([
                'filename' => $cusId,
                'position' => $request->position,
                'company_name' => $request->company_name,
                'business_name' => $request->business_name,
                'businesstype' => $request->businesstype,
                'typename' => $request->nametype,
                'fname' => $request->fname,
                'mname' => $request->mname,
                'lname' => $request->lname,
                'frontend_login' => 1,
                'new_member' => 1,
                'adminstatus' => 0,
                'address' => $request->cont_address,
                'country' => $request->country,
                'state' => $request->cont_state,
                'city' => $request->cont_city,
                'zip' => $request->cont_zip,
                'telephone1' => $request->cont_telephone_number1,
                'telephone1type' => $request->cont_telephone_type1,
                'telephone1ext' => $request->cont_telephone_ext1,
                'telephone2' => $request->cont_telephone_number2,
                'telephone2type' => $request->cont_telephone_type2,
                'telephone2ext' => $request->cont_telephone_ext2,
                'fax' => $request->fax,
                'email' => $email,
                'user_name' => $email,
                'question1' => $request->question1,
                'question2' => $request->question2,
                'question3' => $request->question3,
                'answer1' => $request->answer1,
                'answer2' => $request->answer2,
                'answer3' => $request->answer3,
                'verfi_code' => '',
                'status' => 3,
                'password' => Hash::make($password),
                'newpassword' => $password,
                'resetdays' => $request->resetdays,
                'resetdate' => $request->resetdate,
                'startdate' => date('d-m-Y'),
                'first_time_login' => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            try {
                $html = '
                <html>
                <body style="margin:0;padding:0;font-family:Arial,Helvetica,sans-serif;">
                    <table style="width:800px;margin-top:30px;border:1px solid #ccc;font-family:Arial,Helvetica,sans-serif;" align="center">
                        <tr>
                            <td style="background:#29abe2;color:#ffffff;padding:5px;text-align:center;font-size:20px;font-weight:bold;">DMI Member</td>
                        </tr>
                        <tr>
                            <td>
                                <table style="font-size:14px;text-align:left;width:100%;" cellpadding="5">
                                    <tr><td style="width:40%;padding:7px 10px;">Member ID</td><td>:</td><td>' . e($cusId) . '</td></tr>
                                    <tr><td style="width:40%;padding:7px 10px;">Member Name</td><td>:</td><td>' . e($fname) . '</td></tr>
                                    <tr><td style="width:40%;padding:7px 10px;">Member Email</td><td>:</td><td>' . e($email) . '</td></tr>
                                    <tr><td style="width:40%;padding:7px 10px;">Password</td><td>:</td><td>' . e($password) . '</td></tr>
                                    <tr><td style="width:40%;padding:7px 10px;">Link</td><td>:</td><td><a href="http://domyinsurance.com/customer/login">Click Here</a></td></tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="background:#025f86;color:#fff;font-size:12px;text-align:center;padding:10px 0;">&copy; 2026 Do My Insurance. All Rights Reserved.</td>
                        </tr>
                    </table>
                </body>
                </html>';

                Mail::html($html, function ($message) use ($email) {
                    $message->to($email)
                        ->from(config('mail.from.address'), config('mail.from.name'))
                        ->subject('Member Registration');
                });
            } catch (\Throwable $mailError) {
                \Log::error('signupRegister email failed', [
                    'customer_id' => $customer->id,
                    'message' => $mailError->getMessage(),
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => 'Member Registered Successfully',
                'member_id' => $cusId,
                'customer_id' => $customer->id,
            ]);
        } catch (\Throwable $e) {
            \Log::error('signupRegister failed', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to register member. Please try again.',
            ], 500);
        }
    }

    private function findSignupCustomerByEmail($email)
    {
        return DB::table('customers')
            ->whereRaw('LOWER(email) = ?', [strtolower(trim($email))])
            ->orderBy('id', 'desc')
            ->first();
    }

    private function isCompletedSignupCustomer($customer)
    {
        if (!$customer) {
            return false;
        }

        $status = (string) $customer->status;
        $hasPassword = !empty($customer->password);
        $hasFilename = !empty($customer->filename);

        if ($status === '1') {
            return true;
        }

        return $hasPassword && $hasFilename;
    }

    private function generateSignupMemberId($businesstype, $country, $state)
    {
        $last = DB::table('customers')
            ->where('businesstype', $businesstype)
            ->whereNotNull('filename')
            ->where('filename', '!=', '')
            ->orderBy('id', 'desc')
            ->first();

        $isPersonal = strcasecmp((string) $businesstype, 'Personal') === 0;
        if ($last && !empty($last->filename) && strlen($last->filename) > 9) {
            $next = intval(substr($last->filename, 9)) + 1;
            $suffix = str_pad((string) $next, $isPersonal ? 4 : 5, '0', STR_PAD_LEFT);
        } else {
            $suffix = $isPersonal ? '0001' : '00001';
        }

        $prefix = $isPersonal ? 'P' : 'B';
        return $prefix . '-' . $country . '-' . $state . '-' . $suffix;
    }

}

