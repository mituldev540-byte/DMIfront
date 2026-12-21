<?php



namespace App\Http\Controllers\brokeragent;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\User;

use App\customer\customerprofile;

use App\admin\quote_admin;

use App\Models\employee_admin;

use App\Models\Advertise;

use App\Models\agent_admin;

use App\Models\Customer;

use App\Models\Agent;

use App\Models\Appointment_worktype;

use App\Models\Appointment;

use Illuminate\Support\Facades\Auth;

use App\Models\typeofbonds_names;

use Illuminate\Support\Facades\DB;

use Mail;

use Carbon\Carbon;

use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\RateLimiter;

use Illuminate\Support\Str;



class AgentApiController extends Controller



{



    /**



     * Display a listing of the resource.



     *



     * @return \Illuminate\Http\Response



     */





    public function agentlogin(Request $request)

    {

    

        $user = DB::table('agents')->where('email', $request->email)->first();



        if (empty($user)) {

            return response()->json([

                'status'  => false,

                'message' => 'Your Username Password Invalid!!!'

            ], 401);

        }



        $user_locked = $user->locked;

        $login_count = $user->login_count;



        $check_active = DB::table('agents')->where('email', $request->email)->where('status', '1')->first();



        if (!$check_active) {

            return response()->json([

                'status'  => false,

                'message' => 'Your account is inactive! Please contact Administrator.'

            ], 403);

        }



        if ($login_count >= 3) {



            DB::table('agents')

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



                if (Auth::guard('agent')->attempt([

                    'email'    => $request->email,

                    'password' => $request->password

                ])) {

                    return $this->sendAgentLoginOtp($user);

                } else {



                    $login_count = $user->login_count + 1;



                    DB::table('agents')

                        ->where('id', $user->id)

                        ->update([

                            'login_count' => $login_count

                        ]);



                    if ($login_count >= 3) {



                        DB::table('agents')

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



            if (Auth::guard('agent')->attempt([

                'email'    => $request->email,

                'password' => $request->password

            ])) {

                return $this->sendAgentLoginOtp($user);

            } else {



                $login_count = $user->login_count + 1;



                DB::table('agents')

                    ->where('id', $user->id)

                    ->update([

                        'login_count' => $login_count

                    ]);



                if ($login_count >= 3) {



                    DB::table('agents')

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

    public function verifyAgentLoginOtp(Request $request)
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

        $user = DB::table('agents')->where('email', $request->email)->first();

        $tokenError = $this->validateAgentLoginToken($user, $request->login_token);
        if ($tokenError) {
            return $tokenError;
        }

        if ((int) $user->login_otp_attempts >= $this->agentLoginOtpMaxAttempts()) {
            return response()->json([
                'status' => false,
                'message' => 'Maximum OTP attempts reached. Please resend OTP.',
                'remaining_attempts' => 0,
                'max_attempts' => $this->agentLoginOtpMaxAttempts(),
            ], 429);
        }

        if (empty($user->login_otp) || empty($user->login_otp_expires_at) || Carbon::parse($user->login_otp_expires_at)->isPast()) {
            return response()->json([
                'status' => false,
                'message' => 'OTP expired. Please resend OTP.',
                'otp_expired' => true,
                'remaining_attempts' => max(0, $this->agentLoginOtpMaxAttempts() - (int) $user->login_otp_attempts),
            ], 400);
        }

        if (!Hash::check((string) $request->otp, $user->login_otp)) {
            $attempts = (int) $user->login_otp_attempts + 1;
            $remaining = max(0, $this->agentLoginOtpMaxAttempts() - $attempts);

            $update = ['login_otp_attempts' => $attempts];
            if ($remaining === 0) {
                $update['login_otp'] = null;
            }

            DB::table('agents')->where('id', $user->id)->update($update);

            if ($remaining === 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Maximum OTP attempts reached. Please resend OTP.',
                    'remaining_attempts' => 0,
                    'max_attempts' => $this->agentLoginOtpMaxAttempts(),
                ], 429);
            }

            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP.',
                'remaining_attempts' => $remaining,
                'max_attempts' => $this->agentLoginOtpMaxAttempts(),
            ], 401);
        }

        return $this->completeAgentLogin($user);
    }

    public function resendAgentLoginOtp(Request $request)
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

        $user = DB::table('agents')->where('email', $request->email)->first();

        $tokenError = $this->validateAgentLoginToken($user, $request->login_token);
        if ($tokenError) {
            return $tokenError;
        }

        $resendAfter = $this->agentLoginOtpResendAfter($user);
        if ($resendAfter > 0) {
            return response()->json([
                'status' => false,
                'message' => 'Please wait ' . $resendAfter . ' seconds before resending OTP.',
                'resend_after' => $resendAfter,
                'otp_expires_in' => $this->agentLoginOtpExpiresIn($user),
            ], 429);
        }

        return $this->sendAgentLoginOtp($user, $request->login_token);
    }

    private function sendAgentLoginOtp($user, $existingLoginToken = null)
    {
        $otp = (string) random_int(100000, 999999);
        $loginToken = $existingLoginToken ?: Str::random(64);
        $now = Carbon::now();

        try {
            Mail::send('emails.agent-login-otp', [
                'otp' => $otp,
                'expiresInMinutes' => $this->agentLoginOtpExpireMinutes(),
            ], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Agent Login OTP');
            });
        } catch (\Throwable $e) {
            \Log::error('Agent login OTP email failed', [
                'agent_id' => $user->id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to send OTP email. Please try again.',
            ], 500);
        }

        DB::table('agents')->where('id', $user->id)->update([
            'login_otp' => Hash::make($otp),
            'login_otp_expires_at' => $now->copy()->addMinutes($this->agentLoginOtpExpireMinutes()),
            'login_otp_sent_at' => $now,
            'login_otp_attempts' => 0,
            'login_token' => Hash::make($loginToken),
            'login_token_expires_at' => $now->copy()->addMinutes($this->agentLoginTokenExpireMinutes()),
        ]);

        return response()->json([
            'status' => true,
            'otp_required' => true,
            'message' => 'OTP sent to your email.',
            'email' => $user->email,
            'login_token' => $loginToken,
            'otp_expires_in' => $this->agentLoginOtpExpireMinutes() * 60,
            'resend_after' => $this->agentLoginOtpResendSeconds(),
            'max_attempts' => $this->agentLoginOtpMaxAttempts(),
            'remaining_attempts' => $this->agentLoginOtpMaxAttempts(),
        ]);
    }

    private function completeAgentLogin($user)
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

        DB::table('agents')->where('id', $user->id)->update($clearOtp);

        $userdata = $this->agentLoginUserData($user->id);

        if ($isFirstTimeLogin) {
            return response()->json([
                'status' => true,
                'message' => 'Login Successfully',
                'data' => $userdata,
            ]);
        }

        $token = JWTAuth::fromUser(Agent::find($user->id));
        $is_popup = ($user->first_login == 0) ? '1' : '0';

        return response()->json([
            'status' => true,
            'message' => 'Login Successfully',
            'access_token' => $token,
            'is_popup' => $is_popup,
            'data' => $userdata,
        ]);
    }

    private function validateAgentLoginToken($user, $loginToken)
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

    private function agentLoginUserData($userId)
    {
        $userdata = DB::table('agents')->where('id', $userId)->first();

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

    private function agentLoginOtpExpiresIn($user)
    {
        if (empty($user->login_otp_expires_at)) {
            return 0;
        }

        return max(0, (int) ceil(Carbon::now()->diffInSeconds(Carbon::parse($user->login_otp_expires_at), false)));
    }

    private function agentLoginOtpResendAfter($user)
    {
        if (empty($user->login_otp_sent_at)) {
            return 0;
        }

        $availableAt = Carbon::parse($user->login_otp_sent_at)->addSeconds($this->agentLoginOtpResendSeconds());

        if (Carbon::now()->gte($availableAt)) {
            return 0;
        }

        return max(1, (int) ceil(Carbon::now()->diffInSeconds($availableAt)));
    }

    private function agentLoginOtpExpireMinutes()
    {
        return 5;
    }

    private function agentLoginOtpResendSeconds()
    {
        return 60;
    }

    private function agentLoginOtpMaxAttempts()
    {
        return 5;
    }

    private function agentLoginTokenExpireMinutes()
    {
        return 10;
    }

public function agentlogout(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        if (!$token) {

            return response()->json([

                'status' => false,

                'message' => 'Token not provided'

            ], 401);

        }



        $payload = JWTAuth::getPayload($token)->toArray();

        $agentId = $payload['sub'];



        $agent = Agent::where('id', $agentId)->first();



        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ]);

        }



        JWTAuth::invalidate($token);



        return response()->json([

            'status' => true,

            'message' => 'Logout Successfully'

        ]);



    } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {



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







public function agentgetprofile(Request $request)

{

    try{

    $token = JWTAuth::getToken();

    $apy = JWTAuth::getPayload($token)->toArray();

    $userId = $apy['sub'];



    $getdat = Agent::where('id', $userId)->first();   



    if (!$getdat) {

        return response()->json([

            'status' => false,

            'message' => 'Customer not found'

        ]);

    }



     if (!empty($getdat->photo)) {

        $getdat->photo = url('public/customerimage/' . $getdat->photo);

    }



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



public function agentgeneralinformationupdate(Request $request)
{
    try {
        $token = JWTAuth::getToken();
        $apy = JWTAuth::getPayload($token)->toArray();
        $userId = $apy['sub'];

        $agent = Agent::where('id', $userId)->first();
        if (!$agent) {
            return response()->json([
                'status' => false,
                'message' => 'Agent not found',
            ], 404);
        }

        if ($request->filled('newpassword')) {
            $agent->newpassword = $request->newpassword;
            $agent->password = bcrypt($request->newpassword);
        }
        if ($request->filled('reset')) {
            $agent->resetdays = $request->reset;
        }
        if ($request->filled('reset_date')) {
            $ts = strtotime((string) $request->reset_date);
            if ($ts !== false) {
                $agent->resetdate = date('Y-m-d', $ts);
            }
        }
        if ($request->has('question1')) {
            $agent->que1 = $request->question1;
        }
        if ($request->has('answer1')) {
            $agent->ans1 = $request->answer1;
        }
        if ($request->has('question2')) {
            $agent->que2 = $request->question2;
        }
        if ($request->has('answer2')) {
            $agent->ans2 = $request->answer2;
        }
        if ($request->has('question3')) {
            $agent->que3 = $request->question3;
        }
        if ($request->has('answer3')) {
            $agent->ans3 = $request->answer3;
        }
        if ($request->has('address1')) {
            $agent->address1 = $request->address1;
        }
        if ($request->has('address2')) {
            $agent->address2 = $request->address2;
        }
        if ($request->has('country')) {
            $agent->country = $request->country;
        }
        if ($request->has('city')) {
            $agent->city = $request->city;
        }
        if ($request->has('state')) {
            $agent->state = $request->state;
        }
        if ($request->has('zip')) {
            $agent->zip = $request->zip;
        }
        if ($request->has('telephone1')) {
            $agent->telephone1 = $request->telephone1;
        }
        if ($request->has('telephone1type')) {
            $agent->telephone_type1 = $request->telephone1type;
        }
        if ($request->has('telephone2')) {
            $agent->telephone2 = $request->telephone2;
        }
        if ($request->has('telephone2type')) {
            $agent->telephone_type2 = $request->telephone2type;
        }

        $agent->first_login = 1;
        $agent->save();

        return response()->json([
            'status' => true,
            'message' => 'Successfully Updated Information!',
        ], 200);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage(),
        ], 500);
    }
}

private function agentDashboardDaysUntil($date)
{
    $timestamp = strtotime((string) $date);
    if ($timestamp === false) {
        return null;
    }
    return (int) floor(($timestamp - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
}

private function agentDashboardFormatDate($date)
{
    $timestamp = strtotime((string) $date);
    return $timestamp === false ? (string) $date : date('m/d/Y', $timestamp);
}

private function agentDashboardSection($title, array $items)
{
    return ['title' => $title, 'count' => count($items), 'items' => $items];
}

private function agentDashboardAlerts($agent)
{
    $insuranceLicenseBuckets = ['reminder' => [], 'notification' => [], 'warning' => []];
    $licenseOwners = [];
    foreach (DB::table('Insurancelicense')->get() as $license) {
        $days = $this->agentDashboardDaysUntil($license->duedate);
        if ($days === null) {
            continue;
        }
        $bucket = $days <= 2 ? 'warning' : ($days <= 10 ? 'notification' : ($days <= 30 ? 'reminder' : null));
        if ($bucket === null) {
            continue;
        }
        if (!array_key_exists($license->agent_id, $licenseOwners)) {
            $licenseOwners[$license->agent_id] = DB::table('agents')->where('id', $license->agent_id)->value('company_name');
        }
        $insuranceLicenseBuckets[$bucket][] = [
            'code' => (string) ($licenseOwners[$license->agent_id] ?? ''),
            'name' => (string) ($license->profession ?? ''),
            'regarding' => 'Insurance License expiration',
            'date' => $this->agentDashboardFormatDate($license->duedate),
            'extra' => [
                ['label' => 'Type of license', 'value' => (string) ($license->typeoflicense ?? '')],
                ['label' => 'License', 'value' => (string) ($license->license ?? '')],
            ],
        ];
    }

    $agentLicenses = [];
    foreach (DB::table('Insurancelicense')->where('agent_id', $agent->id)->get() as $license) {
        $agentLicenses[] = [
            'code' => (string) ($agent->company_name ?? ''),
            'name' => (string) ($license->profession ?? ''),
            'regarding' => 'Insurance License / ' . ($license->state ?? ''),
            'date' => $this->agentDashboardFormatDate($license->duedate),
            'extra' => [
                ['label' => 'Type of license', 'value' => (string) ($license->typeoflicense ?? '')],
                ['label' => 'License', 'value' => (string) ($license->license ?? '')],
            ],
        ];
    }

    $adminLicenseBuckets = ['reminder' => [], 'notification' => [], 'warning' => []];
    $currentYear = date('Y');
    $nextYear = date('Y', strtotime('+1 year'));
    $adminLicenses = DB::table('admin_license')
        ->whereIn('type', ['Business License', 'Professional License'])
        ->whereRaw("YEAR(STR_TO_DATE(bus_license_exp_date, '%m/%d/%Y')) >= ?", [$currentYear])
        ->whereRaw("YEAR(STR_TO_DATE(bus_license_exp_date, '%m/%d/%Y')) <= ?", [$nextYear])
        ->get();
    foreach ($adminLicenses as $license) {
        $days = $this->agentDashboardDaysUntil($license->bus_license_exp_date);
        if ($days === null) {
            continue;
        }
        $bucket = $days <= 2 ? 'warning' : ($days <= 10 ? 'notification' : ($days <= 30 ? 'reminder' : null));
        if ($bucket === null) {
            continue;
        }
        $adminLicenseBuckets[$bucket][] = [
            'code' => 'Admin',
            'name' => 'Bombaywala Agency LLC',
            'regarding' => $license->type == 'Business License'
                ? 'Admin Business License expiration'
                : 'Admin Professional License expiration',
            'date' => $this->agentDashboardFormatDate($license->bus_license_exp_date),
            'extra' => [
                ['label' => 'License', 'value' => (string) $license->type],
            ],
        ];
    }

    $eoBucketOf = function ($policyEndDate) {
        $expiry = \DateTime::createFromFormat('m/d/Y', (string) $policyEndDate);
        if (!$expiry) {
            return null;
        }
        $today = new \DateTime(date('m/d/Y'));
        $diffDays = $today->diff($expiry)->days;
        if ($expiry < $today || $diffDays <= 2) {
            return 'warning';
        }
        if ($diffDays <= 10) {
            return 'notification';
        }
        return $diffDays <= 30 ? 'reminder' : null;
    };

    $allEoCounts = ['reminder' => 0, 'notification' => 0, 'warning' => 0];
    foreach (DB::table('e_and_o_ins')->get() as $eo) {
        $bucket = $eoBucketOf($eo->policy_end_date);
        if ($bucket !== null) {
            $allEoCounts[$bucket]++;
        }
    }

    $agentEoBuckets = ['reminder' => [], 'notification' => [], 'warning' => []];
    foreach (DB::table('e_and_o_ins')->where('agent_id', $agent->id)->get() as $eo) {
        $bucket = $eoBucketOf($eo->policy_end_date);
        if ($bucket === null) {
            continue;
        }
        $agentEoBuckets[$bucket][] = [
            'code' => (string) ($agent->agent_id ?? ''),
            'name' => (string) ($agent->company_name ?? ''),
            'regarding' => 'E & O Ins.',
            'date' => (string) $eo->policy_end_date,
            'extra' => [
                ['label' => 'Coverage Amount', 'value' => (string) ($eo->coverage_amount ?? '')],
                ['label' => 'Company Name', 'value' => (string) ($eo->company_name ?? '')],
            ],
        ];
    }

    $agentLogin = [[
        'code' => (string) ($agent->agent_id ?? ''),
        'name' => (string) ($agent->company_name ?? ''),
        'regarding' => ($agent->usertype ?? '') . ' Login password Reset',
        'date' => $this->agentDashboardFormatDate($agent->resetdate ?? ''),
        'extra' => [],
    ]];

    $nonEmpty = function (array $sections) {
        return array_values(array_filter($sections, function ($section) {
            return $section['count'] > 0;
        }));
    };

    return [
        'reminder' => [
            'title' => 'Reminder',
            'subtitle' => '30 Days',
            'count' => count($insuranceLicenseBuckets['reminder']) + $allEoCounts['reminder'],
            'sections' => $nonEmpty([
                $this->agentDashboardSection('Agent/Agency Insurance License Expiration', $insuranceLicenseBuckets['reminder']),
                $this->agentDashboardSection('Admin Profile', $adminLicenseBuckets['reminder']),
                $this->agentDashboardSection('E & O Ins.', $agentEoBuckets['reminder']),
            ]),
        ],
        'notification' => [
            'title' => 'Notification',
            'subtitle' => '10 Days',
            'count' => count($insuranceLicenseBuckets['notification']) + $allEoCounts['notification'],
            'sections' => $nonEmpty([
                $this->agentDashboardSection('Agent/Agency Insurance License Expiration', $insuranceLicenseBuckets['notification']),
                $this->agentDashboardSection('Admin Profile', $adminLicenseBuckets['notification']),
                $this->agentDashboardSection('E & O Ins.', $agentEoBuckets['notification']),
            ]),
        ],
        'warning' => [
            'title' => 'Warning',
            'subtitle' => '2 Days',
            'count' => count($agentLogin) + count($agentLicenses) + count($agentEoBuckets['warning']),
            'sections' => $nonEmpty([
                $this->agentDashboardSection('Agent Login Password', $agentLogin),
                $this->agentDashboardSection('Agent/Agency Insurance License Expiration', $agentLicenses),
                $this->agentDashboardSection('E & O Ins.', $agentEoBuckets['warning']),
                $this->agentDashboardSection('Admin Profile', $adminLicenseBuckets['notification']),
            ]),
        ],
    ];
}

private function agentDashboardPolicyReport()
{
    $tabs = [
        'Commercial' => 'cust_commricial_ind',
        'Bond' => 'cust_commricial_bond',
        'Health' => 'cust_commricial_health',
        'Life' => 'cust_commricial_life',
        'Annuity' => 'cust_commricial_annuity',
    ];

    $report = [];
    foreach ($tabs as $title => $table) {
        $rows = DB::table($table)
            ->join('customers', 'customers.id', '=', $table . '.customer_id')
            ->select($table . '.ind_name', 'customers.policystatus')
            ->get();

        $counts = [];
        foreach ($rows as $row) {
            $name = (string) $row->ind_name;
            if (!isset($counts[$name])) {
                $counts[$name] = ['title' => $name, 'active' => 0, 'inactive' => 0, 'expired' => 0];
            }
            if ($row->policystatus == 1) {
                $counts[$name]['active']++;
            } elseif ($row->policystatus == 0) {
                $counts[$name]['inactive']++;
            } elseif ($row->policystatus == 2) {
                $counts[$name]['expired']++;
            }
        }

        $report[] = ['title' => $title, 'policies' => array_values($counts)];
    }

    return $report;
}

public function agentgetdashboardcount(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $getdat = Agent::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ]);

        }



        // ================= HEADER COUNTS =================



        $quote_admin = DB::table('quote_admin')->count();



        $agent = DB::table('agents')->where('usertype', '=', 'Agent')->count();

        $agent1 = DB::table('agents')->where('usertype', '=', 'Agency')->count();



        $comericialCount = DB::table('cust_commricial_ind')->count();

        $bondCount = DB::table('cust_commricial_bond')->count();

        $healthCount = DB::table('cust_commricial_health')->count();

        $lifeCount = DB::table('cust_commricial_life')->count();

        $annuityCount = DB::table('cust_commricial_annuity')->count();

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

                    'type' => 'Agent / Employee / User',



                    'items' => [



                        [

                            'name' => 'Candidate',

                            'count' => 0

                        ],



                        [

                            'name' => 'Employee / User',

                            'count' => 0

                        ],



                        [

                            'name' => 'Employee / EE',

                            'count' => 0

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

                            'name' => 'DMI Employee',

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



        // ================= FINAL RESPONSE =================



        return response()->json([



            'status' => true,



            'message' => 'Data fetched successfully.',



            'data' => [



                'header' => $header,



                'today_date' => date('m/d/Y'),

                'today_day' => date('l'),

                'alerts' => $this->agentDashboardAlerts($getdat),

                'todo_list' => [
                    ['id' => 1, 'title' => '1', 'description' => 'Item 1'],
                    ['id' => 2, 'title' => '2', 'description' => 'Item 2'],
                    ['id' => 3, 'title' => '3', 'description' => 'Item 3'],
                ],

                'insurance_policy_report' => $this->agentDashboardPolicyReport()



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



public function agentcountrywisestate(Request $request)

{

   



    $allstate=DB::table('statemaster')->where('countrycode',$request->country)->select('id','code','countrycode')->get();



    return response()->json([

        'status' => true,

        'message' => 'Data fetched successfully.',

        'data' => $allstate

    ]);

     

}



public function agentusastates(Request $request)

{

    try{

    $token = JWTAuth::getToken();

    $apy = JWTAuth::getPayload($token)->toArray();

    $userId = $apy['sub'];



    $getdat = Agent::where('id', $userId)->first();   



    if (!$getdat) {

        return response()->json([

            'status' => false,

            'message' => 'Agent not found'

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







public function agentprofileupdatedata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $agent = DB::table('agents')

                    ->where('id', $userId)

                    ->first();



        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ]);

        }



        $updateData = [



            'fname' => $request->fname,

            'mname' => $request->mname,

            'lname' => $request->lname,



            'basic_address1' => $request->basic_address1,

            'basic_address2' => $request->basic_address2,



            'basic_city' => $request->basic_city,

            'basic_state' => $request->basic_state,

            'basic_zip' => $request->basic_zip,



            'basic_telephone1' => $request->basic_telephone1,

            'basic_telephone2' => $request->basic_telephone2,

                'basic_fax' => $request->basic_fax,

             'type' => $request->type,

            //'email' => $request->email,

            'physical_1' => $request->physical_1,

             'physical_2' => $request->physical_2,

               'physical_city' => $request->physical_city,

            'physical_state' => $request->physical_state,

            'physical_zip' => $request->physical_zip,

           

            'physical_county' => $request->physical_county,

            'updated_at' => now()



        ];



        DB::table('agents')

            ->where('id', $userId)

            ->update($updateData);



        return response()->json([

            'status' => true,

            'message' => 'Agent Profile Updated Successfully'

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







public function agenttermsconditions(Request $request)

{



    

     $termscondition =  DB::table('terms_agreement_master')->where('title','agent')->select('id','title','description')->first();



    return response()->json([

        'status' => true,

        'message' => 'Data fetched successfully.',

        'data' => $termscondition

    ]);



}

public function listofagentemployeeuser()

    {

         $agents = DB::table('Agencyagent')->get();



        return response()->json([

            'status' => true,

            'message' => 'List of Agent / Employee /User',

            'data' => $agents

        ]);

    }



public function agentforgotPassword(Request $request)

    {

        try {



            $Agent = Agent::where('email', $request->email)->first();



            if (!$Agent) {

                return response()->json([

                    'status' => false,

                    'message' => 'Email not found.'

                ]);

            }



            // Generate 4 digit OTP

            $otp = rand(1000, 9999);



            // Save OTP

            DB::table('agents')->updateOrInsert(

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



     public function agentverifyForgotOtp(Request $request)

    {

        try {



            $checkOtp = DB::table('agents')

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



     public function agentresetPassword(Request $request)

    {

        try {



          Agent::where('email', $request->email)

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









public function agentgettypeofappt(Request $request)

{

    try {



         $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Agent::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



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



        $work_type = $request->work_type;



        $work_type_emp = DB::table('employees')
            ->select(
                'id',
                'fname',
                'mname',
                'lname'
            )
            ->whereRaw(
                'FIND_IN_SET(?, work_responsibility)',
                [$work_type]
            )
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



public function getagentlist(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $getdat = Agent::where('id', $userId)->first();



        if (!$getdat) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ]);

        }



        $members = DB::table('customers')->select('id','filename','fname','lname')->get();

        $insurance_company = DB::table('insurancecompany')->select('id','insuranceid','company_name')->get();

        $agent_brokers = DB::table('agents')->select('id','agent_id','company_name')->get();



        return response()->json([



            'status' => true,



            'message' => 'Employee list fetched successfully.',



            'memberlist' => $members,

            'brokeragentlist' => $agent_brokers,

            'Insurancelist' => $insurance_company





        ]);



    }



     catch (TokenExpiredException $e) {



        return response()->json([



            'status' => false,



            'message' => 'Token expired'



        ], 401);



    }

}











public function agenttasklistdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ]);

        }



        // ================= SEARCH =================



        $search = $request->search;



        // ================= PAGINATION =================



        $perPage = $request->per_page ?? 10;



        // ================= QUERY =================



        $query = DB::table('tasks');



        // ================= SEARCH FILTER =================



        if (!empty($search)) {



            $query->where(function ($q) use ($search) {



                $q->where('priority', 'LIKE', '%' . $search . '%')

                  ->orWhere('title', 'LIKE', '%' . $search . '%')

                  ->orWhere('content', 'LIKE', '%' . $search . '%')

                  ->orWhere('duedate', 'LIKE', '%' . $search . '%') 

                  ->orWhere('work_status', 'LIKE', '%' . $search . '%')

                  ->orWhere('employeeid', 'LIKE', '%' . $search . '%')

                  ->orWhere('whone', 'LIKE', '%' . $search . '%');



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



            if ($com->whone == 'Insurance Company') {



                $insurancecompany = DB::table('insurancecompany')

                                        ->where('id', $com->insurance_company)

                                        ->first();



                if ($insurancecompany) {



                    $for_whom =

                        ($insurancecompany->insuranceid ?? '') .

                        ' Insurance Company (' .

                        ($insurancecompany->company_name ?? '') .

                        ')';

                }

            }



            elseif ($com->whone == 'Agent / Agency') {



                $agent = DB::table('agents')

                            ->where('id', $com->insurance_company)

                            ->first();



                if ($agent) {



                    $for_whom =

                        ($agent->agent_id ?? '') .

                        ' Agent (' .

                        ($agent->fname ?? '') . ' ' .

                        ($agent->lname ?? '') .

                        ')';

                }

            }



            elseif ($com->whone == 'Member') {



                $member = DB::table('customers')

                                ->where('id', $com->insurance_company)

                                ->first();



                if ($member) {



                    $for_whom =

                        ($member->filename ?? '') .

                        ' Member (' .

                        ($member->fname ?? '') . ' ' .

                        ($member->lname ?? '') .

                        ')';

                }

            }



            else {



                $for_whom =

                    'Other (' .

                    ($com->insurance_company ?? '') .

                    ')';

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



                'priority' => $com->priority,



                'priority_color' => $priority_color,



                'employee_id' => $com->employeeid,



                'employee_name' => $employee_name,



                'for_whom' => $for_whom,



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

public function agenttaskaddupdate(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ]);

        }



        $combinedValue = '';



        if ($request->whom == 'Insurance Company') {



            $combinedValue = $request->whomType;



        }



        elseif ($request->whom == 'Agent / Agency') {



            $combinedValue = $request->whomType;



        }



        elseif ($request->whom == 'Member') {



            $combinedValue = $request->whomType;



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



                    'etime' => $request->etime,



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



                    'etime' => $request->etime,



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



public function agenttaskdeletedata(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $Agent = Agent::where('id', $userId)->first();



        if (!$Agent) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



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





public function agenthowtodolist(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $Agent = Agent::where('id', $userId)->first();



        if (!$Agent) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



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



// public function agenthowtodoaddupdate(Request $request)

// {

//     try {



//         $token = JWTAuth::getToken();



//         $apy = JWTAuth::getPayload($token)->toArray();



//         $userId = $apy['sub'];



//         $Agent = Agent::where('id', $userId)->first();



//         if (!$Agent) {



//             return response()->json([



//                 'status' => false,



//                 'message' => 'Agent not found'



//             ]);

//         }



//         // ================= VALIDATION =================



//         $validator = Validator::make($request->all(), [



//             'subject' => 'required'



//         ]);



//         if ($validator->fails()) {



//             return response()->json([



//                 'status' => false,



//                 'message' => $validator->errors()->first()



//             ]);

//         }



//         // ================= CHECKBOX VALUES =================



//         $finalstep =

//             $request->finalstep ? 1 : 0;



//         $view_access_ee_user =

//             $request->view_access_ee_user ? 1 : 0;



//         $access_for_client =

//             $request->access_for_client ? 1 : 0;



//         $access_for_client_employee =

//             $request->access_for_client_employee ? 1 : 0;



//         // ================= UPDATE =================



//         if ($request->filled('id')) {



//             $howtodo = DB::table('howtodos')

//                             ->where('id', $request->id)

//                             ->first();



//             if (!$howtodo) {



//                 return response()->json([



//                     'status' => false,



//                     'message' => 'How To Do not found'



//                 ]);

//             }



//             DB::table('howtodos')

//                 ->where('id', $request->id)

//                 ->update([



//                     'subject' => $request->subject,



//                     'website' => $request->website,



//                     'telephone' => $request->telephone,



//                     'software' => $request->software,



//                     'finalstep' => $finalstep,



//                     'view_access_ee_user' =>

//                         $view_access_ee_user,



//                     'access_for_client' =>

//                         $access_for_client,



//                     'access_for_client_employee' =>

//                         $access_for_client_employee,



//                     'updated_at' => now()



//                 ]);



//             $howtodoId = $request->id;



//             $message = 'How To Do updated successfully';



//         }



//         // ================= INSERT =================



//         else {



//             $howtodoid =

//                 $request->howtodoids .

//                 $request->howtodoid;



//             $howtodoId = DB::table('howtodos')

//                 ->insertGetId([



//                     'howtodoid' => $howtodoid,



//                     'subject' => $request->subject,



//                     'website' => $request->website,



//                     'telephone' => $request->telephone,



//                     'software' => $request->software,



//                     'finalstep' => $finalstep,



//                     'view_access_ee_user' =>

//                         $view_access_ee_user,



//                     'access_for_client' =>

//                         $access_for_client,



//                     'access_for_client_employee' =>

//                         $access_for_client_employee,



//                     'created_at' => now(),



//                     'updated_at' => now()



//                 ]);



//             $message = 'How To Do added successfully';

//         }



//         // ================= STEPS =================



//         $stepids = $request->stepid ?? [];



//         $noteids = $request->noteid ?? [];



//         $steps = $request->step ?? [];



//         foreach ($steps as $k => $stepText) {



//             $copy = '';



//             // ================= FILE =================



//             if ($request->hasFile("photo.$k")) {



//                 $file = $request->file("photo.$k");



//                 $copy = time() . '_' .

//                         $file->getClientOriginalName();



//                 $file->move(

//                     public_path('adminupload'),

//                     $copy

//                 );

//             }



//             // ================= PDF =================



//             elseif ($request->filename) {



//                 $copy =

//                     $this->generateHowtodoPDF($request);

//             }



//             $stepid =

//                 $stepids[$k] ?? null;



//             $noteid =

//                 $noteids[$k] ?? null;



//             // ================= UPDATE STEP =================



//             if (!empty($stepid)) {



//                 $updateData = [



//                     'steps' => $stepText,



//                     'howtodo_id' => $howtodoId,



//                     'noteid' => $noteid,



//                     'filename' => $request->filename,



//                     'updated_at' => now()



//                 ];



//                 if (!empty($copy)) {



//                     $updateData['photo'] = $copy;

//                 }



//                 DB::table('howtodos_steps')

//                     ->where('id', $stepid)

//                     ->update($updateData);

//             }



//             // ================= INSERT STEP =================



//             else {



//                 DB::table('howtodos_steps')

//                     ->insert([



//                         'steps' => $stepText,



//                         'howtodo_id' => $howtodoId,



//                         'noteid' => $noteid,



//                         'photo' => $copy,



//                         'filename' => $request->filename,



//                         'created_at' => now(),



//                         'updated_at' => now()



//                     ]);

//             }

//         }



//         return response()->json([



//             'status' => true,



//             'message' => $message,



//             'howtodo_id' => $howtodoId



//         ]);



//     }



//     catch (\Exception $e) {



//         return response()->json([



//             'status' => false,



//             'message' => $e->getMessage()



//         ], 500);

//     }

// }



public function agenthowtodoaddupdate(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $Agent = Agent::where('id', $userId)->first();



        if (!$Agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ]);

        }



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

    $logo = public_path('admincss/img/logo.png');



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

    $pdfContent = $pdf->Output('S');

    s3_upload($pdfContent, 'internal/adminupload', 's3', $pdfFilename);

    return $pdfFilename;

}



public function agenthowtododelete(Request $request)

{

    try {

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







public function agentquotelistdata(Request $request)

{

    try {



        $search = $request->input('search')

                ?? $request->query('search')

                ?? '';



        $page = (int) (

            $request->input('page')

            ?? $request->query('page')

            ?? 1

        );



        $perPage = (int) (

            $request->input('per_page')

            ?? $request->query('per_page')

            ?? 10

        );



        $query = DB::table('quote_admin');



        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('quot_id', 'like', "%{$search}%")

                  ->orWhere('company_name', 'like', "%{$search}%")

                  ->orWhere('type', 'like', "%{$search}%")

                  ->orWhere('cont_telephone_number1', 'like', "%{$search}%")

                  ->orWhere('status', 'like', "%{$search}%");

            });

        }



        $records = $query->orderBy('id', 'DESC')->get();



        $data = [];

        $srNo = 1;



        foreach ($records as $row) {



            // 🔥 ADD serial number but keep ALL fields

            $row->sr_no = $srNo++;



            $data[] = $row;

        }



        $total = count($data);

        $lastPage = max(1, ceil($total / $perPage));

        $offset = ($page - 1) * $perPage;



        $paginatedData = array_slice($data, $offset, $perPage);



        return response()->json([

            'status'       => true,

            'message'      => 'Quote list fetched successfully',

            'current_page' => $page,

            'last_page'    => $lastPage,

            'per_page'     => $perPage,

            'total'        => $total,

            'data'         => $paginatedData

        ]);



    } catch (\Exception $e) {

        return response()->json([

            'status'  => false,

            'message' => $e->getMessage()

        ], 500);

    }

}

public function insurancepolicylist(Request $request)

{

    try {



     $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ]);

        }



        // SEARCH

        $search = $request->search ?? '';



        // PAGINATION

        $page = (int)($request->page ?? 1);

        $perPage = (int)($request->per_page ?? 10);



        if ($page < 1) {

            $page = 1;

        }



        if ($perPage < 1) {

            $perPage = 10;

        }



        $data = [];



        $tables = [

            'cust_commricial_ind',

            'cust_commricial_bond',

            'cust_commricial_health',

            'cust_commricial_life',

            'cust_commricial_annuity'

        ];



        foreach ($tables as $table) {



            $records = DB::table($table)

                ->orderBy('customer_id', 'ASC')

                ->get();



            foreach ($records as $row) {



                // CUSTOMER DETAILS

                $customer = DB::table('customers')

                    ->where('id', $row->customer_id)

                    ->first();



                // MEMBER ID

                $memberId = $customer->filename ?? '';



                // TYPE OF POLICY

                $typeOfPolicy = '';



                if (!empty($row->ind_name ?? '')) {



                    $typeOfPolicy = $row->ind_name;



                } elseif (!empty($row->bond_name ?? '')) {



                    $typeOfPolicy = $row->bond_name;



                } elseif (!empty($row->health_name ?? '')) {



                    $typeOfPolicy = $row->health_name;



                } elseif (!empty($row->life_name ?? '')) {



                    $typeOfPolicy = $row->life_name;



                } elseif (!empty($row->annuity_name ?? '')) {



                    $typeOfPolicy = $row->annuity_name;

                }



                // POLICY TABLE

                $policyTable = '';



                if ($table == 'cust_commricial_ind') {



                    $policyTable = 'commercial_industry';



                } elseif ($table == 'cust_commricial_bond') {



                    $policyTable = 'commercial_bond';



                } elseif ($table == 'cust_commricial_health') {



                    $policyTable = 'commercial_health';



                } elseif ($table == 'cust_commricial_life') {



                    $policyTable = 'commercial_life';



                } elseif ($table == 'cust_commricial_annuity') {



                    $policyTable = 'commercial_anuity';

                }



                // POLICY STATUS

                $status = '';



                $policy = DB::table($policyTable)

                    ->where('comm_id', $row->id)

                    ->where('member_id', $row->customer_id)

                    ->orderBy('id', 'DESC')

                    ->first();



                if ($policy && !empty($policy->expiry_date)) {



                    $today = strtotime(date('Y-m-d'));

                    $expiry = strtotime($policy->expiry_date);



                    $status = ($expiry < $today) ? 'Expire' : 'Active';

                }



                $data[] = [



                    'id'             => $row->id,

                    'member_id'      => $memberId,

                    'member_name'    => $customer->company_name ?? '',

                    'type_of_policy' => $typeOfPolicy,

                    'policy_status'  => $status,

                    'customer_id'    => $row->customer_id,

                    'policy_table'   => $table,

                ];

            }

        }



        // MEMBER ID ORDER BY ASC

        usort($data, function ($a, $b) {



            preg_match('/(\d+)$/', $a['member_id'], $aMatch);

            preg_match('/(\d+)$/', $b['member_id'], $bMatch);



            $aNum = isset($aMatch[1]) ? (int)$aMatch[1] : 0;

            $bNum = isset($bMatch[1]) ? (int)$bMatch[1] : 0;



            return $aNum <=> $bNum;

        });



        // SEARCH FILTER

        if (!empty($search)) {



            $data = array_filter($data, function ($item) use ($search) {



                return stripos($item['member_id'], $search) !== false

                    || stripos($item['member_name'], $search) !== false

                    || stripos($item['type_of_policy'], $search) !== false

                    || stripos($item['policy_status'], $search) !== false;

            });



            $data = array_values($data);

        }



        // PAGINATION

        $total = count($data);



        $lastPage = max(1, ceil($total / $perPage));



        $offset = ($page - 1) * $perPage;



        $paginatedData = array_slice($data, $offset, $perPage);



        return response()->json([

            'status'       => true,

            'message'      => 'Policy list fetched successfully',

            'current_page' => $page,

            'last_page'    => $lastPage,

            'per_page'     => $perPage,

            'total'        => $total,

            'data'         => array_values($paginatedData)

        ]);



    } catch (\Exception $e) {



        return response()->json([

            'status'  => false,

            'message' => $e->getMessage()

        ], 500);

    }

}



public function agentquoteupdate(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $agent = Agent::where('id', $userId)->first();



        if (!$agent) {



            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ]);

        }



        $quote = DB::table('quote_admin')->where('id', $request->id)->first();



        if (!$quote) {



            return response()->json([

                'status' => false,

                'message' => 'Quote not found'

            ]);

        }



$updateData = [



    // BASIC

    'clientStatus' => $request->clientStatus,

    'client_name' => $request->client_name,

    'type' => $request->fav_language,



    // QUOTE TYPE

    'state_name' => $request->insurance_type_state,

    'insurance_type' => $request->insurance_type,

    'type_of_industry' => $request->type_of_industry_commercial,

    'type_of_insurance' => $request->type_of_insurance,



    // BOND

    'type_of_insurance_bond' => $request->type_of_industry_commercial_bond,

    'type_of_bond' => $request->type_of_insurance_bond,

    'state' => $request->state,

    'amount' => $request->amount,



    // DATE

    'renewalduedate' => $request->renewalduedate,

    'renewal_expiry_date' => $request->renewal_expiry_date,

    'due_expiry_date' => $request->due_expiry_date,

    'effective_date' => $request->effective_date,



    // FORM

    'form_name' => $request->form_name,



    // OBILGEE

    'obilgee' => $request->obilgee,

    'obilgee_address' => $request->obilgee_address,

    'obilgee_city' => $request->obilgee_city,

    'obilgee_state' => $request->obilgee_state,

    'obilgee_zip' => $request->obilgee_zip,



    // COMPANY

    'company_name' => $request->company_name,

    'business_name' => $request->dba_name,



    // ADDRESS

    'cont_address' => $request->cont_address,

    'cont_country' => $request->cont_country,

    'cont_city' => $request->cont_city,

    'cont_state' => $request->cont_state,

    'cont_zip' => $request->cont_zip,



    // CONTACT

    'contact_name' => $request->contact_name,

    'business_email' => $request->business_email,

    'cont_mobile' => $request->cont_mobile,



    // REMARKS

    'remarks' => $request->remarks,



    'updated_at' => now()



];





        DB::table('quote_admin')

            ->where('id', $request->id)

            ->update($updateData);



        $updatedData = DB::table('quote_admin')

                            ->where('id', $request->id)

                            ->first();



        return response()->json([



            'status' => true,

            'message' => 'Quote Updated Successfully',

            'data' => $updatedData



        ]);



    } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {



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



    public function agentquotedelete(Request $request)

    {

        try {



            $id = $request->id;



            if(empty($id))

            {

                return response()->json([

                    'status' => false,

                    'message' => 'ID is required'

                ]);

            }



            $quote = DB::table('quote_admin')

                        ->where('id',$id)

                        ->first();



            if(!$quote)

            {

                return response()->json([

                    'status' => false,

                    'message' => 'Quote not found'

                ]);

            }



            DB::table('quote_admin')

                ->where('id',$id)

                ->delete();



            return response()->json([

                'status' => true,

                'message' => 'Quote deleted successfully'

            ]);



        } catch (\Exception $e) {



            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);

        }

    }



    public function agentindustrylist()

    {

        try {



            $data = DB::table('industries_master')

                        ->get();



            return response()->json([

                'status' => true,

                'message' => 'Industry list fetched successfully',

                'data' => $data

            ]);



        } catch (\Exception $e) {



            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);

        }

    }



    public function agentinsurancetypebyindustry(Request $request)

    {

        try {



            $industryId = $request->industry_id;



            $data = DB::table('products')

                        ->where('industry_id',$industryId)

                        ->get();



            return response()->json([

                'status' => true,

                'message' => 'Insurance type fetched successfully',

                'data' => $data

            ]);



        } catch (\Exception $e) {



            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);

        }

    }





    public function agentbondcategorylist()

    {

        try {



            $data = DB::table('typeofbonds')

                        ->where('name','!=','License')

                        ->get();



            return response()->json([

                'status' => true,

                'message' => 'Bond category list fetched successfully',

                'data' => $data

            ]);



        } catch (\Exception $e) {



            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);

        }

    }







public function agentbondtypelist(Request $request)

{

    try {



        $category_name = $request->category_name;



        if(empty($category_name))

        {

            return response()->json([

                'status' => false,

                'message' => 'Category name is required'

            ]);

        }



        $data = typeofbonds_names::where(

                    'typeofbondidname',

                    $category_name

                )

                ->select(

                    'id',

                    'typeofbondidname',

                    'name'

                )

                ->get();



        return response()->json([

            'status' => true,

            'message' => 'Bond type list fetched successfully',

            'data' => $data

        ]);



    } catch (\Exception $e) {



        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);

    }

}



public function agentformlist()

{

    try {



        $data = DB::table('forms')

                    ->where('aggtypes','Quote Form')

                    ->select(

                        'id',

                        'formno',

                        'name',

                        'description'

                    )

                    ->get();



        return response()->json([

            'status' => true,

            'message' => 'Form list fetched successfully',

            'data' => $data

        ]);



    } catch (\Exception $e) {



        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);

    }

}



public function agenttaskgetemployee(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ]);

        }



         $employees = DB::table('employees')

            ->where('fname', '!=', '')

            ->select(

                'id',

                'employee_id',

                'fname',

                'mname',

                'lname'

            )

            ->orderBy('fname', 'ASC')

            ->get();



        // TASK DATA

        $taskData = [];



        // APPOINTMENT DATA

        $appointmentData = [];



        foreach ($employees as $emp) {



            $employeeName = trim(

                ($emp->fname ?? '') . ' ' .

                ($emp->mname ?? '') . ' ' .

                ($emp->lname ?? '')

            );



            // TASK

            $taskData[] = [



                'id' => $emp->id,



                'name' => $employeeName

            ];



            // APPOINTMENT

            $appointmentData[] = [



                'id' => $emp->employee_id ?? '',



                'name' => $employeeName

            ];

        }



        return response()->json([



            'status' => true,



            'message' => 'Employee list fetched successfully',



            'data' => [



                'task' => $taskData,



                'appointment' => $appointmentData

            ]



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



public function agenttaskgetforwhomwisedatalist(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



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



public function agenttaskgetprioritylist(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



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



            'message' => 'Data list fetched successfully',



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



public function agenthowtodoid(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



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



// public function agentappointmentlistdata(Request $request)

// {

//     try {



//         $token = JWTAuth::getToken();



//         $apy = JWTAuth::getPayload($token)->toArray();



//         $userId = $apy['sub'];



//         $customer = Agent::where('id', $userId)->first();



//         if (!$customer) {



//             return response()->json([



//                 'status' => false,



//                 'message' => 'Agent not found'



//             ]);

//         }





//         $search = $request->search;

//         $perPage = $request->per_page ?? 10;



//         $query = Appointment::query();

//         if (!empty($search)) {



//             $query->where(function ($q) use ($search) {



//                 $q->where('regarding', 'LIKE', '%' . $search . '%')

//                       ->orWhere('participant', 'LIKE', '%' . $search . '%')

//                       ->orWhere('priority', 'LIKE', '%' . $search . '%')

//                       ->orWhere('work_type', 'LIKE', '%' . $search . '%')

//                       ->orWhere('client_type', 'LIKE', '%' . $search . '%')

//                       ->orWhere('details', 'LIKE', '%' . $search . '%')

//                       ->orWhere('startdate', 'LIKE', '%' . $search . '%')

//                       ->orWhere('sub_type', 'LIKE', '%' . $search . '%')

//                       ->orWhere('appo_with', 'LIKE', '%' . $search . '%')

//                       ->orWhere('work_type_id', 'LIKE', '%' . $search . '%')

//                       ->orWhere('appointment_by', 'LIKE', '%' . $search . '%') 

//                       ->orWhere('regard_short', 'LIKE', '%' . $search . '%')

//                       ->orWhere('appointment_by', 'LIKE', '%' . $search . '%')

//                       ->orWhere('appointment_by', 'LIKE', '%' . $search . '%')

//                       ->orWhere('appointment_by', 'LIKE', '%' . $search . '%')

//                       ->orWhere('appointment_by', 'LIKE', '%' . $search . '%')

//                       ->orWhere('client_id_no', 'LIKE', '%' . $search . '%');



//                 });

//         }



//         $appointments = $query

//                             ->orderBy('created_at', 'DESC')

//                             ->paginate($perPage);



//         $data = [];



//         foreach ($appointments as $appointment) {



//             $data[] = [



//                 'id' => $appointment->id,



//                 'regarding' => $appointment->regarding,



//                 'sub_type' => $appointment->sub_type,



//                 'appo_with' => $appointment->appo_with,



//                 'regards' => $appointment->regard_short,



//                 'client_id_no' => $appointment->client_id_no,

//                 'client_id' => $appointment->client_id,

//                 'work_type_id' => $appointment->work_type_id,

//                 'other_details' => $appointment->other_details,

//                 'endtime' => $appointment->endtime,

//                 'starttime' => $appointment->starttime,

//                 'enddate' => $appointment->enddate,

//                 'startdate' => $appointment->startdate,

//                 'status' => $appointment->status,

//                 'service' => $appointment->service,

//                 'type_of_meeting' => $appointment->type_of_meeting,

//                 'employee' => $appointment->employee,

//                 'email' => $appointment->email,

//                 'phone_no' => $appointment->phone_no,

//                 'phone_type' => $appointment->phone_type,

//                 'client_type' => $appointment->client_type,

//                 'appointment_by' => $appointment->appointment_by,

//                 'notification' => $appointment->notification,

//                 'reminder' => $appointment->reminder,

//                 'notificationreceive' => $appointment->notificationreceive,

//                 'alertOn' => $appointment->alertOn,

//                 'other_details_email' => $appointment->other_details_email,

//                 'appointment_attend' => $appointment->appointment_attend,



//                 'participant' => $appointment->participant,



//                 'priority' => $appointment->priority,



//                 'work_type' => $appointment->work_type,



//                 'client_type' => $appointment->client_type,



//                 'details' => $appointment->details,



//                 'date' => !empty($appointment->startdate)

//                     ? date('m/d/Y', strtotime($appointment->startdate))

//                     : '',



//                 'start_time' => $appointment->starttime,



//                 'end_time' => $appointment->endtime,



//                 'created_at' => !empty($appointment->created_at)

//                     ? date('m/d/Y h:i A', strtotime($appointment->created_at))

//                     : ''



//             ];

//         }



//         // ================= RESPONSE =================



//         return response()->json([



//             'status' => true,



//             'message' => 'Appointment list fetched successfully.',



//             'current_page' => $appointments->currentPage(),



//             'last_page' => $appointments->lastPage(),



//             'per_page' => $appointments->perPage(),



//             'total' => $appointments->total(),



//             'data' => $data



//         ]);



//     }catch (TokenExpiredException $e) {



//         return response()->json([



//             'status' => false,



//             'message' => 'Token expired'



//         ], 401);



//     }



//     catch (\Exception $e) {



//         return response()->json([



//             'status' => false,



//             'message' => $e->getMessage()



//         ], 500);

//     }

// }



public function agentappointmentlistdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,

                'message' => 'Agent not found'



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



public function agentappointmentgetregarding(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];

        $customer = Agent::where('id', $userId)->first();

        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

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



public function agentappointmentgetsubdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];

        $customer = Agent::where('id', $userId)->first();

        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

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



public function agentappointmentgettypeofappt(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];

        $customer = Agent::where('id', $userId)->first();

        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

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



public function agentgetappointmentwith(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];

        $customer = Agent::where('id', $userId)->first();

        if (!$customer) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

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



public function agentappointmentnamewisedatalist(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ]);

        }



        $forwhom = $request->name;



        if($forwhom == 'insurance_company'){

        $datalist = DB::table('insurancecompany')->where('company_name','!=','')->select('id','insuranceid','company_name')->get();

        }elseif($forwhom == 'agent_broker'){

        $datalist = DB::table('agents')->where('fname','!=','')->select('id','agent_id','fname','mname','lname')->get();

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



public function agentappointmentaddupdate(Request $request)

{

    try {

        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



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



public function agentappointmentdeletedata(Request $request)

{

    try {

        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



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



public function agentappointmentgetschedulelist(Request $request)

{

    try {



        $token = JWTAuth::getToken();



        $apy = JWTAuth::getPayload($token)->toArray();



        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ]);

        }



        $start = date('Y-m-d', strtotime($request->startdate));

        $end   = date('Y-m-d', strtotime($request->enddate));



        // Employees

        $employees = employee_admin::where('status', 1)

            ->orderBy('fname', 'asc')

            ->get();



        // Schedules

        $schedules = DB::table('empschedules')

            ->whereBetween('emp_in_date', [$start, $end])

            ->get()

            ->groupBy('employee_id');



        $response = [];



        $grandTotalMinutes = 0;



        foreach ($employees as $employee) {



            $employeeSchedules = $schedules[$employee->id] ?? collect();



            $scheduleData = [];



            $employeeTotalMinutes = 0;



            // Date Loop

            $current = strtotime($start);

            $last = strtotime($end);



            while ($current <= $last) {



                $date = date('Y-m-d', $current);



                //$formattedDate = date('m/d/Y', $current);

                $formattedDate = date('m-d', $current);



                $record = $employeeSchedules

                    ->where('emp_in_date', $date)

                    ->first();



                $workMinutes = 0;



                if ($record) {



                    // Working Minutes

                    if ($record->emp_in && $record->emp_out) {



                        $in  = strtotime($record->emp_in);

                        $out = strtotime($record->emp_out);



                        $workMinutes = ($out - $in) / 60;



                        // Break 1

                        if ($record->launch_in && $record->launch_out) {



                            $break1 = (

                                strtotime($record->launch_out)

                                -

                                strtotime($record->launch_in)

                            ) / 60;



                            $workMinutes -= $break1;

                        }



                        // Break 2

                        if ($record->launch_in_second && $record->launch_out_second) {



                            $break2 = (

                                strtotime($record->launch_out_second)

                                -

                                strtotime($record->launch_in_second)

                            ) / 60;



                            $workMinutes -= $break2;

                        }

                    }



                    $employeeTotalMinutes += $workMinutes;



                    $scheduleData[$formattedDate] = [



                        'day' => date('D', $current),



                        'in' => $record->emp_in

                            ? date('h:i A', strtotime($record->emp_in))

                            : '--',



                        'out' => $record->emp_out

                            ? date('h:i A', strtotime($record->emp_out))

                            : '--',



                        'l_in' => $record->launch_in

                            ? date('h:i A', strtotime($record->launch_in))

                            : '--',



                        'l_out' => $record->launch_out

                            ? date('h:i A', strtotime($record->launch_out))

                            : '--',



                        'l1_in' => $record->launch_in_second

                            ? date('h:i A', strtotime($record->launch_in_second))

                            : '--',



                        'l1_out' => $record->launch_out_second

                            ? date('h:i A', strtotime($record->launch_out_second))

                            : '--',



                        //'working_hours' => $this->minutesToHours($workMinutes),

                    ];



                } else {



                    // Empty Record

                    $scheduleData[$formattedDate] = [



                        'day' => date('D', $current),



                        'in' => '--',

                        'out' => '--',

                        'l_in' => '--',

                        'l_out' => '--',

                        'l1_in' => '--',

                        'l1_out' => '--',

                        //'working_hours' => '00:00',

                    ];

                }



                $current = strtotime('+1 day', $current);

            }



            $grandTotalMinutes += $employeeTotalMinutes;



            $response[] = [



                'employee_id' => $employee->employee_id,



                'employee_name' => trim(

                    $employee->fname . ' ' .

                    $employee->mname . ' ' .

                    $employee->lname

                ),



                //'total_hours' => $this->minutesToHours($employeeTotalMinutes),



                'schedule' => $scheduleData

            ];

        }



        return response()->json([



            'status' => true,



            'start_date' => date('m/d/Y', strtotime($start)),



            'end_date' => date('m/d/Y', strtotime($end)),



            'total_hours' => $this->minutesToHours($grandTotalMinutes),



            'data' => $response



        ]);



    } catch (TokenExpiredException $e) {



        return response()->json([



            'status' => false,



            'message' => 'Token expired'



        ], 401);

    }

}



private function minutesToHours($minutes)

{

    $hours = floor($minutes / 60);



    $mins = $minutes % 60;



    return sprintf('%02d:%02d', $hours, $mins);

}

    

public function agentappointmentcalanderlistdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $apy = JWTAuth::getPayload($token)->toArray();

        $userId = $apy['sub'];



        $customer = Agent::where('id', $userId)->first();



        if (!$customer) {



            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ]);

        }



        // =========================

        // DATE FORMAT

        // =========================



        $startDate = Carbon::createFromFormat('m/d/Y', $request->startdate)

            ->format('Y-m-d');



        $endDate = Carbon::createFromFormat('m/d/Y', $request->enddate)

            ->format('Y-m-d');



        // =========================

        // HEADER ITEMS

        // =========================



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

            ->where('appointment_by', 'Agent')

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



public function agentregistration(Request $request)

{

    try {



    $agent_id = "0001";



        $lastagent = agent_admin::orderBy('id', 'DESC')

            ->select('agent_id')

            ->first();



        if ($lastagent && $lastagent->agent_id) {



            $agentid = $lastagent->agent_id;



            $agent_id_digit_array = explode('-', $agentid);



            $lastNumber = end($agent_id_digit_array);



            $agent_id = (int)$lastNumber + 1;

        }



        $next_agent_suggestion = str_pad(

            $agent_id,

            4,

            '0',

            STR_PAD_LEFT

        );



        $finalAgentId = "DMI-REG-AG-" . $next_agent_suggestion;



         $agent = new agent_admin;

             $agent->agent_id = $finalAgentId;

            $agent->usertype = $request->agent;

            $agent->company_name = $request->company_name;

            $agent->agency_name = $request->agency_name;



            $agent->basic_address1 = $request->basic_address1;

            $agent->basic_address2 = $request->basic_address2;

            $agent->basic_country = $request->basic_country;

            $agent->basic_city = $request->basic_city;

            $agent->basic_state = $request->basic_state;

            $agent->basic_zip = $request->basic_zip;



            $agent->basic_telephone1 = $request->basic_telephone1;

            $agent->basic_telephone2 = $request->basic_telephone2;



            $agent->basic_ext1 = $request->basic_ext1;

            $agent->basic_ext2 = $request->basic_ext2;



            $agent->basic_telephone_type1 = $request->basic_telephone_type1;

            $agent->basic_telephone_type2 = $request->basic_telephone_type2;



            $agent->basic_email = $request->basic_email;

            $agent->basic_fax = $request->basic_fax;



            $agent->fname = $request->fname;

            $agent->mname = $request->mname; 

            $agent->lname = $request->lname;

            $agent->type = $request->typename;



            $agent->address1 = $request->address1;

            $agent->address2 = $request->address2;



            $agent->city = $request->city;

            $agent->state = $request->state;

            $agent->zip = $request->zip;

            $agent->country = $request->country;



            $agent->telephone1 = $request->telephone1;

            $agent->telephone2 = $request->telephone2;



            $agent->ext1 = $request->ext1;

            $agent->ext2 = $request->ext2;



            $agent->telephone_type1 = $request->telephone_type1;

            $agent->telephone_type2 = $request->telephone_type2;



            $agent->email = $request->email;



            $agent->adminstatus = '0';



            $agent->username = $request->username;



            // Plain password if needed 

            $agent->newpassword = $request->password;

            $agent->newpassword = $request->password;



            // Encrypted Password

            $agent->password = bcrypt($request->password);



            $agent->que1 = $request->que1;

            $agent->ans1 = $request->ans1;



            $agent->que2 = $request->que2;

            $agent->ans2 = $request->ans2;



            $agent->que3 = $request->que3;

            $agent->ans3 = $request->ans3;



            $agent->save();



            return response()->json([



                'status' => true,

                'message' => 'Successfully Added Agent / Agency',



            ]);



    }catch (\Exception $e) {

        return response()->json([

            'status'  => false,

            'message' => $e->getMessage()

        ], 500);

    }

}



public function agentregistrationquestionlist()

    {

         $questions = [



        [

            'type' => 'question_1',

            'questions' => [



                "What was your favorite place to visit as a child?",

                "Who is your favorite actor, musician, or artist?",

                "What is the name of your favorite pet?",

                "In what city were you born?",

                "What is the name of your first school?"

            ]

        ],



        [

            'type' => 'question_2',

            'questions' => [



                "What is your favorite movie?",

                "What was the make of your first car?",

                "What is your favorite color?",

                "What is your father's middle name?",

                "What is the name of your first grade teacher?"

            ]

        ],



        [

            'type' => 'question_3',

            'questions' => [



                "What was your high school mascot?",

                "Which is your favorite web browser?",

                "In what year was your father born?",

                "What is the name of your favorite childhood friend?",

                "What was your favorite food as a child?"

            ]

        ]

    ];



    return response()->json([



        'status' => true,



        'message' => 'Security Questions List',



        'data' => $questions



    ]);

    }



 public function insurancepolicyadd(Request $request)

    {

        try {



            $token = JWTAuth::getToken();



            $payload = JWTAuth::getPayload($token)->toArray();



            $userId = $payload['sub'];



            $agent = Agent::where('id', $userId)->first();



            if (!$agent) {



                return response()->json([



                    'status' => false,

                    'message' => 'Agent not found'



                ], 404);

            }



            $countryCodes = [



            'USA' => '001',

            'IND' => '091',

            'CANADA' => '002',

            'AUSTRALIA' => '061',

            'UK' => '044',

        ];



        // Generate Country Code Automatically

        $code = $countryCodes[strtoupper($request->country)] ?? '000';



        $rand = str_pad(

            mt_rand(0, 999999),

            6,

            '0',

            STR_PAD_LEFT

        );



        $generate_code =

            "DMI-B/P-Q/P-(" .

            $code .

            ")-" .

            $request->state .

            "-(" .

            $rand .

            ")";



            $policyId = DB::table('insurance_policy')->insertGetId([



                'policy_name' => $request->policy_name,



                'policy_details' => $request->policy_details,



                'country' => $request->country,



                'state' => $request->state,



                'code' => $code,



                'generate_code' => $generate_code,



                'agent_id' => $userId,

            ]);



          

            $policy = DB::table('insurance_policy')

                ->where('policy_id', $policyId)

                ->first();



            return response()->json([



                'status' => true,



                'message' => 'Data inserted successfully',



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



public function agentadvertisementlist(Request $request)

    {

        try {

            $token = JWTAuth::getToken();



            $payload = JWTAuth::getPayload($token)->toArray();



            $userId = $payload['sub'];



            $agent = Agent::where('id', $userId)->first();



            if (!$agent) {



                return response()->json([



                    'status' => false,

                    'message' => 'Agent not found'



                ], 404);

            }



            $perPage = $request->per_page ?? 10;

            $query = Advertise::query();



            if ($request->search) {



                $search = $request->search;



                $query->where(function ($q) use ($search) {



                    $q->where('advertise_name', 'LIKE', "%{$search}%")

                      ->orWhere('type', 'LIKE', "%{$search}%");

                });

            }



            $advertises = $query

                ->paginate($perPage);



            $data = [];



            foreach ($advertises as $key => $advertise) {



                $data[] = [



                    'id' => $advertise->id,



                    'advertise_name' => $advertise->advertise_name,



                    'advertise_type' => $advertise->type,



                    'advertise_image' =>

                    url('public/advertiser/' . rawurlencode($advertise->image_name)),

                ];

            }



            return response()->json([



                'status' => true,



                'message' => 'Advertise List',



                'current_page' => $advertises->currentPage(),



                'last_page' => $advertises->lastPage(),



                'per_page' => $advertises->perPage(),



                'total' => $advertises->total(),



                'data' => $data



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



public function agentadvertisementaddupdate(Request $request)

    {

        try {

            $token = JWTAuth::getToken();



            $payload = JWTAuth::getPayload($token)->toArray();



            $userId = $payload['sub'];



            $agent = Agent::where('id', $userId)->first();



            if (!$agent) {



                return response()->json([



                    'status' => false,

                    'message' => 'Agent not found'



                ], 404);

            }



            if ($request->id) {



                // UPDATE

                $advertise = Advertise::find($request->id);



                if (!$advertise) {



                    return response()->json([



                        'status' => false,



                        'message' => 'Advertise not found'



                    ], 404);

                }



                $message = "Advertise updated successfully";



            } else {



                // ADD

                $advertise = new Advertise;



                $message = "Advertise added successfully";

            }



            if ($request->hasFile('image')) {



                $file = $request->file('image');



                $filename = time() . '_' .

                    $file->getClientOriginalName();



                $s3Path = s3_upload($file, 'public_main/advertiser', 's3', $filename);

                $advertise->image_name = basename($s3Path);

            }



            $advertise->advertise_name = $request->name;



            $advertise->type = $request->type;



            $advertise->save();



           

            return response()->json([



                'status' => true,



                'message' => $message,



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



    public function agentadvertisementdelete(Request $request)

    {

        try {

            $token = JWTAuth::getToken();



            $payload = JWTAuth::getPayload($token)->toArray();



            $userId = $payload['sub'];



            $agent = Agent::where('id', $userId)->first();



            if (!$agent) {



                return response()->json([



                    'status' => false,

                    'message' => 'Agent not found'



                ], 404);

            }



            $id = $request->id;

            $advertise = Advertise::find($id);



            if (!$advertise) {



                return response()->json([



                    'status' => false,



                    'message' => 'Advertise not found'



                ], 404);

            }



            $imagePath = public_path(

                'advertiser/' . $advertise->image_name

            );



            if (file_exists($imagePath)) {



                unlink($imagePath);

            }



            $advertise->delete();



            return response()->json([



                'status' => true,



                'message' => 'Data deleted successfully'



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



public function agentadvertisementtypelist(Request $request)

    {

        try {

            $token = JWTAuth::getToken();



            $payload = JWTAuth::getPayload($token)->toArray();



            $userId = $payload['sub'];



            $agent = Agent::where('id', $userId)->first();



            if (!$agent) {



                return response()->json([



                    'status' => false,

                    'message' => 'Agent not found'



                ], 404);

            }



            $types = [



                [

                   

                    'title' => 'admin'

                ],



                [

                   

                    'title' => 'customer'

                ],



                [

                   

                    'title' => 'employee'

                ],



                [

                    

                    'title' => 'agent'

                ],



                [

                    

                    'title' => 'insurance'

                ]

            ];



            return response()->json([



                'status' => true,



                'message' => 'Data fetched successfully',



                'data' => $types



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



 public function conversationsheetaddupdate(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];

        // dd($userId);



        $agent = Agent::where('id', $userId)->first();



        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ], 404);

        }



        $agentbrokerid = $request->AgentAgency ?? '';



        $data = [

            'creattiondate'  => $request->date,

            'day'            => $request->day,

            'time'           => $request->time,

            'type_user'      => $request->select,

            'agentbrokerid'  => $agentbrokerid,

            'conrelatedname' => $request->subject,

            'condescription' => $request->withwhom,

            'withwhom'       => $request->withwhom,

            'othername'      => $request->othername,

            'connotes'       => $request->detail,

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

                'status' => true,

                'message' => 'Record Updated Successfully',

                'id'      => $request->id

            ]);

        }



        // ADD

        $conversationId = DB::table('conversation_sheet')

            ->insertGetId($data);



        return response()->json([

            'status' => true,

            'message' => 'Record Added Successfully',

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



       public function conversationsheetagentagencylist(Request $request)

    {

        try {



            $token = JWTAuth::getToken();



            $payload = JWTAuth::getPayload($token)->toArray();



            $userId = $payload['sub'];



            $agent = Agent::where('id', $userId)->first();



            if (!$agent) {



                return response()->json([



                    'status' => false,



                    'message' => 'Agent not found'



                ], 404);

            }



            $agentBroker = DB::table('agents')

            ->whereNotNull('company_name')

            ->where('id', $userId)

            ->select('id','company_name as title')

            ->get();

            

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



 public function conversationsheetsubjectaddupdate(Request $request)

{

    try {



        /*

        |--------------------------------------------------------------------------

        | JWT AUTH

        |--------------------------------------------------------------------------

        */



        $token = JWTAuth::getToken();



        $payload = JWTAuth::getPayload($token)->toArray();



        $userId = $payload['sub'];



        $agent = Agent::where('id', $userId)->first();



        if (!$agent) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ], 404);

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



        $userId = $payload['sub'];



        $agent = Agent::where('id', $userId)->first();



        if (!$agent) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ], 404);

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



        $userId = $payload['sub'];



        $agent = Agent::where('id', $userId)->first();



        if (!$agent) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ], 404);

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



public function notesheetaddupdate(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];



        $agent = Agent::where('id', $userId)->first();



        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ], 404);

        }



        $agentbrokerid = $request->AgentAgency ?? '';



        $data = [

            'creattiondate'     => $request->date,

            'noteday'           => $request->day,

            'notetime'          => $request->time,

            'notetype_user'     => $request->select,

            'noteagentbrokerid' => $agentbrokerid,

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



 public function notesheetsubjectaddupdate(Request $request)

{

    try {



        /*

        |--------------------------------------------------------------------------

        | JWT AUTH

        |--------------------------------------------------------------------------

        */



        $token = JWTAuth::getToken();



        $payload = JWTAuth::getPayload($token)->toArray();



        $userId = $payload['sub'];



        $agent = Agent::where('id', $userId)->first();



        if (!$agent) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ], 404);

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



        $userId = $payload['sub'];



        $agent = Agent::where('id', $userId)->first();



        if (!$agent) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ], 404);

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



        $userId = $payload['sub'];



        $agent = Agent::where('id', $userId)->first();



        if (!$agent) {



            return response()->json([



                'status' => false,



                'message' => 'Agent not found'



            ], 404);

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



public function conversationsheetlistdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];



        $agent = Agent::find($userId);



        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ], 404);

        }



        $page = $request->page ?? 1;

        $search  = trim($request->search);



        $query = DB::table('conversation_sheet')

            ->where('type_user', 'Agent/Agency')

            ->where('agentbrokerid', $userId);



        if (!empty($search)) {



            $query->where(function ($q) use ($search) {



                $q->where('conrelatedname', 'like', "%{$search}%")

                  ->orWhere('condescription', 'like', "%{$search}%")

                  ->orWhere('withwhom', 'like', "%{$search}%") 

                  ->orWhere('othername', 'like', "%{$search}%")

                  ->orWhere('connotes', 'like', "%{$search}%")

                  ->orWhere('day', 'like', "%{$search}%")

                  ->orWhere('time', 'like', "%{$search}%")

                  ->orWhereRaw("DATE_FORMAT(creattiondate, '%m/%d/%Y') LIKE ?", ["%{$search}%"]);

            });

        }



        $conversations = $query

            ->orderBy('created_at', 'desc')

            ->paginate(10, ['*'], 'page', $page);



        $conversationData = collect($conversations->items())->map(function ($conversation) {



            $conversation->creattiondate = !empty($conversation->creattiondate)

                ? date('m/d/Y', strtotime($conversation->creattiondate))

                : '';

            

            return $conversation;

        });



        return response()->json([

            'status'       => true,

            'message'      => 'Conversation List',

            'current_page' => $conversations->currentPage(),

            'last_page'    => $conversations->lastPage(),

            'page'         => $conversations->perPage(),

            'total'        => $conversations->total(),

            'data'         => $conversationData->values()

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



public function notesheetlistdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];



        $agent = Agent::find($userId);



        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ], 404);

        }



        $page   = $request->page ?? 1;

        $search = trim($request->search ?? '');



        $query = DB::table('notes_sheet')

            ->where('notetype_user', 'Agent/Agency')

            ->where('noteagentbrokerid', $userId);



        if (!empty($search)) {



            $query->where(function ($q) use ($search) {

                

                $q->where('noterelated', 'like', "%{$search}%")

                    ->orWhere('withwhomnote', 'like', "%{$search}%")

                    ->orWhere('noteothername', 'like', "%{$search}%")

                    ->orWhere('notes', 'like', "%{$search}%")

                    ->orWhere('noteday', 'like', "%{$search}%")

                    ->orWhere('notetime', 'like', "%{$search}%")

                    ->orWhere('notesrelatedcat', 'like', "%{$search}%")

                    ->orWhereRaw("DATE_FORMAT(creattiondate, '%m/%d/%Y') LIKE ?", ["%{$search}%"]);

            });

        }



            $notes = $query

                ->orderBy('created_at', 'desc')

                ->paginate(10, ['*'], 'page', $page);



            $notesData = collect($notes->items())->map(function ($note) {



                $note->creattiondate = !empty($note->creattiondate)

                    ? date('m/d/Y', strtotime($note->creattiondate))

                    : '';



                return $note;

            });



        return response()->json([

            'status'       => true,

            'message'      => 'Notes List',

            'current_page' => $notes->currentPage(),

            'last_page'    => $notes->lastPage(),

            'total'        => $notes->total(),

            'data'         => $notesData->values()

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



public function profileappointmentlist(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];



        $agent = Agent::find($userId);



        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ], 404);

        }



        $page = $request->page ?? 1;

        $search = trim($request->search ?? '');



        $query = DB::table('appointment')

            ->leftJoin('services', 'services.id', '=', 'appointment.regarding')

            ->leftJoin('employees', 'employees.id', '=', 'appointment.appo_with')

            ->select(

                'appointment.*',

                'services.service_name',

                'employees.employee_id',

                'employees.firstName_1',

                'employees.middleName_1',

                'employees.lastName_1'

            )

            ->where('appointment.client_type', 'agent_broker')

            ->where('appointment.client_id_no', $userId);



        if (!empty($search)) {



            $query->where(function ($q) use ($search) {



            $q->where('appointment.priority', 'like', "%{$search}%")

                ->orWhere('appointment.work_type', 'like', "%{$search}%")

                ->orWhere('appointment.first_name', 'like', "%{$search}%")

                ->orWhere('appointment.last_name', 'like', "%{$search}%")

                ->orWhere('appointment.client_type', 'like', "%{$search}%")

                ->orWhere('appointment.starttime', 'like', "%{$search}%")

                ->orWhere('appointment.endtime', 'like', "%{$search}%")

                ->orWhere('appointment.client_id', 'like', "%{$search}%")

                ->orWhere('services.service_name', 'like', "%{$search}%")

                ->orWhere('employees.employee_id', 'like', "%{$search}%")

                ->orWhere('employees.firstName_1', 'like', "%{$search}%")

                ->orWhere('employees.middleName_1', 'like', "%{$search}%")

                ->orWhere('employees.lastName_1', 'like', "%{$search}%")



                // Full Employee Name Search

                ->orWhereRaw(

                    "CONCAT(

                        COALESCE(employees.firstName_1,''),

                        ' ',

                        COALESCE(employees.middleName_1,''),

                        ' ',

                        COALESCE(employees.lastName_1,'')

                    ) LIKE ?",

                    ["%{$search}%"]

                )



                // Full Client Name Search

                ->orWhereRaw(

                    "CONCAT(

                        COALESCE(appointment.first_name,''),

                        ' ',

                        COALESCE(appointment.last_name,'')

                    ) LIKE ?",

                    ["%{$search}%"]

                )



                // Date Search

                ->orWhereRaw(

                    "DATE_FORMAT(appointment.startdate, '%m/%d/%Y') LIKE ?",

                    ["%{$search}%"]

                )

                ->orWhereRaw(

                    "DATE_FORMAT(appointment.enddate, '%m/%d/%Y') LIKE ?",

                    ["%{$search}%"]

                );

        });

        }



        $appointments = $query

            ->orderBy('appointment.created_at', 'desc')

            ->paginate(10, ['*'], 'page', $page);



        $data = collect($appointments->items())->map(function ($row) {



            return [

                'id' => $row->id,

                'priority' => $row->priority,



                'start_date' => !empty($row->startdate)

                    ? date('m/d/Y', strtotime($row->startdate))

                    : '',



                'end_date' => !empty($row->enddate)

                    ? date('m/d/Y', strtotime($row->enddate))

                    : '',



                'start_time' => $row->starttime,

                'end_time' => $row->endtime,



                'work_type' => $row->work_type,



                'client_name' => $row->client_id == 'new_client'

                    ? trim($row->first_name . ' ' . $row->last_name)

                    : '',



                'service_name' => $row->service_name ?? '',



                'employee_name' => !empty(trim(

                    ($row->firstName_1 ?? '') . ' ' .

                    ($row->middleName_1 ?? '') . ' ' .

                    ($row->lastName_1 ?? '')

                ))

                ? trim(

                    ($row->firstName_1 ?? '') . ' ' .

                    ($row->middleName_1 ?? '') . ' ' .

                    ($row->lastName_1 ?? '')

                )

                : 'Employee detail not found',

                'client_type' => !empty($row->client_type)

                    ? $row->client_type

                    : 'New Client'

            ];

        });



        return response()->json([

            'status' => true,

            'message' => 'Appointment List',

            'current_page' => $appointments->currentPage(),

            'last_page' => $appointments->lastPage(),

            'page' => $appointments->perPage(),

            'total' => $appointments->total(),

            'data' => $data->values()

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



public function profiletraininglist(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];



        $agent = Agent::find($userId);



        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ], 404);

        }



        $page = $request->page ?? 1;

        $search = trim($request->search ?? '');



        $query = DB::table('training');



        if (!empty($search)) {



            $query->where(function ($q) use ($search) {



                $q->where('name', 'like', "%{$search}%")

                  ->orWhere('description', 'like', "%{$search}%");



                // Accepted Status Search

                if (stripos('accepted', $search) !== false) {

                    $q->orWhere('accepted_status', 1);

                }



                // Not Accepted Search

                if (

                    stripos('not accepted', $search) !== false ||

                    stripos('not', $search) !== false

                ) {

                    $q->orWhere('accepted_status', 0);

                }

            });

        }



        $trainings = $query

            ->orderBy('id', 'asc')

            ->paginate(10, ['*'], 'page', $page);



        $data = collect($trainings->items())->map(function ($row, $index) {



            return [

                'sr_no' => $index + 1,



                'id' => $row->id,



                'title' => $row->name,



                'description' => strlen($row->description) > 200

                    ? substr(ucfirst($row->description), 0, 200) . '.....'

                    : ucfirst($row->description),



                'accepted_status' => $row->accepted_status,



                'status_text' => $row->accepted_status == 1

                    ? 'Accepted'

                    : 'Not Accepted'

            ];

        });



        return response()->json([

            'status' => true,

            'message' => 'Training List',

            'current_page' => $trainings->currentPage(),

            'last_page' => $trainings->lastPage(),

            'page' => $trainings->perPage(),

            'total' => $trainings->total(),

            'data' => $data->values()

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



public function profilecontactaddupdate(Request $request)

{

    try {

            $token = JWTAuth::getToken();

            $payload = JWTAuth::getPayload($token)->toArray();

            $userId = $payload['sub'];



            $agent = Agent::find($userId);



            if (!$agent) {

                return response()->json([

                    'status' => false,

                    'message' => 'Agent not found'

                ], 404);

            }



        $data = [

            'agent_id'          => $userId,

            'agent_dmi_id'      => $agent->agent_id,

            'nametype'          => $request->typename,

            'fname'             => $request->fname,

            'mname'             => $request->mname,

            'lname'             => $request->lname,

            'company_name'      => $request->company_name,

            'address1'          => $request->address1,

            'address2'          => $request->address2,

            'country'           => $request->country,

            'city'              => $request->city,

            'state'             => $request->state,

            'zip'               => $request->zip,

            'telephone1'        => $request->telephone1,

            'telephone1_type'   => $request->telephone_type1,

            'ext1'              => $request->ext1,

            'telephone2'        => $request->telephone2,

            'telephone2_type'   => $request->telephone_type2,

            'ext2'              => $request->ext2,

            'fax'               => $request->fax,

            'email'             => $request->email,

            'billingcontact'    => $request->billingcontact,

            'billingcity'       => $request->billingcity,

            'billingtelephone'  => $request->billingtelephone,

            'billingemail'      => $request->billingemail,

        ];



        // UPDATE

        if (!empty($request->id)) {



            $contact = DB::table('agent_contact_info')

                ->where('id', $request->id)

                ->first();



            if (!$contact) {

                return response()->json([

                    'status' => false,

                    'message' => 'Contact record not found'

                ], 404);

            }



            DB::table('agent_contact_info')

                ->where('id', $request->id)

                ->update($data);



            return response()->json([

                'status' => true,

                'message' => 'Contact Updated Successfully',

                'id' => $request->id

            ]);

        }



        // ADD

        $contactId = DB::table('agent_contact_info')

            ->insertGetId($data);



        return response()->json([

            'status' => true,

            'message' => 'Contact Added Successfully',

            'id' => $contactId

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



public function profilecontactlistdata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];



        $agent = Agent::find($userId);

        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ], 404);

        }



        $page   = $request->page ?? 1;

        $search = trim($request->search ?? '');



        $query = DB::table('agent_contact_info')

            ->where('agent_id', $userId);



        if (!empty($search)) {



            $query->where(function ($q) use ($search) {



                $q->where('agent_dmi_id', 'like', "%{$search}%")

                    ->orWhere('nametype', 'like', "%{$search}%")

                    ->orWhere('fname', 'like', "%{$search}%")

                    ->orWhere('mname', 'like', "%{$search}%")

                    ->orWhere('lname', 'like', "%{$search}%")

                    ->orWhere('country', 'like', "%{$search}%")

                    ->orWhere('telephone1', 'like', "%{$search}%")

                    ->orWhere('fax', 'like', "%{$search}%")

                    ->orWhere('email', 'like', "%{$search}%")



                    // Full Name Search

                    ->orWhereRaw(

                        "CONCAT(

                            COALESCE(nametype,''),

                            ' ',

                            COALESCE(fname,''),

                            ' ',

                            COALESCE(mname,''),

                            ' ',

                            COALESCE(lname,'')

                        ) LIKE ?",

                        ["%{$search}%"]

                    );

            });

        }



        $contacts = $query

            ->orderBy('created_at', 'desc')

            ->paginate(10, ['*'], 'page', $page);



        $data = collect($contacts->items())->map(function ($row, $index) {



            $fullName = trim(

                ucfirst($row->nametype ?? '') . ' ' .

                ucfirst($row->fname ?? '') . ' ' .

                ucfirst($row->mname ?? '') . ' ' .

                ucfirst($row->lname ?? '')

            );



            return [

                'sr_no'         => $index + 1,

                'id'            => $row->id,

                'agent_dmi_id'  => $row->agent_dmi_id ?? '',

                // 'full_name'     => $fullName,

                'typename'       => $row->nametype ?? '',

                'fname'       => $row->fname ?? '',

                'mname'       => $row->mname ?? '',

                'lname'       => $row->lname ?? '',

                'address1'       => $row->address1 ?? '',

                'address2'       => $row->address2 ?? '',

                'city'           => $row->city ?? '',

                'country'         => $row->country ?? '',

                'state'          => $row->state ?? '',

                'zip'            => $row->zip ?? '',

                'telephone1'     => $row->telephone1 ?? '',

                'telephone1_type' => $row->telephone1_type ?? '',

                'ext1'           => $row->ext1 ?? '',

                'telephone2'     => $row->telephone2 ?? '',

                'telephone2_type' => $row->telephone2_type ?? '',

                'ext2'           => $row->ext2 ?? '',

                'fax'            => $row->fax ?? '',

                'billingcontact' => $row->billingcontact ?? '',

                'billingcity'    => $row->billingcity ?? '',

                'billingtelephone' => $row->billingtelephone ?? '',

                'billingemail'   => $row->billingemail ?? '',

                'email'          => $row->email ?? ''

            ];

        });



        return response()->json([

            'status'       => true,

            'message'      => 'Agent Contact List',

            'current_page' => $contacts->currentPage(),

            'last_page'    => $contacts->lastPage(),

            'page'         => $contacts->perPage(),

            'total'        => $contacts->total(),

            'data'         => $data->values()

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



public function profilecontactdeletedata(Request $request)

{

    try {



        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];



        $agent = Agent::find($userId);



        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ], 404);

        }



        $contact = DB::table('agent_contact_info')

            ->where('id', $request->id)

            ->where('agent_id', $userId)

            ->first();



        if (!$contact) {

            return response()->json([

                'status' => false,

                'message' => 'Contact record not found'

            ], 404);

        }



        DB::table('agent_contact_info')

            ->where('id', $request->id)

            ->delete();



        return response()->json([

            'status' => true,

            'message' => 'Contact deleted successfully'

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



public function conversationsheetdelete(Request $request)

{

    try {

        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];



        $agent = Agent::find($userId);



        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ], 404);

        }



        $record = DB::table('conversation_sheet')->where('id', $request->id)->first();



        if (!$record) {

            return response()->json([

                'status' => false,

                'message' => 'Record not found.'

            ]);

        }



        DB::table('conversation_sheet')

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



public function notesheetdelete(Request $request)

{

    try {

        $token = JWTAuth::getToken();

        $payload = JWTAuth::getPayload($token)->toArray();

        $userId = $payload['sub'];



        $agent = Agent::find($userId);



        if (!$agent) {

            return response()->json([

                'status' => false,

                'message' => 'Agent not found'

            ], 404);

        }



        $record = DB::table('notes_sheet')->where('id', $request->id)->first();



        if (!$record) {

            return response()->json([

                'status' => false,

                'message' => 'Record not found.'

            ]);

        }



        DB::table('notes_sheet')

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
        $agent = $this->findSignupAgentByEmail($email);

        if ($this->isCompletedSignupAgent($agent)) {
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
            'pending' => !empty($agent),
            'id' => $agent->id ?? null,
            'message' => 'Email is available.',
        ]);
    }

    public function signupGetCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'agent' => 'required|in:Agent,Agency',
            'basic_address1' => 'required|string',
            'basic_country' => 'required|string',
            'basic_city' => 'required|string',
            'basic_state' => 'required|string',
            'basic_zip' => 'required|string',
            'basic_telephone1' => 'required|string',
            'basic_telephone_type1' => 'required|string',
            'basic_email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        if ($request->agent === 'Agent' && trim((string) $request->fname) === '') {
            return response()->json([
                'status' => false,
                'message' => 'First Name is required.',
            ], 422);
        }

        if ($request->agent === 'Agency') {
            if (trim((string) $request->company_name) === '' || trim((string) $request->agency_name) === '') {
                return response()->json([
                    'status' => false,
                    'message' => 'Company Name and Agency Name are required.',
                ], 422);
            }
        }

        $email = strtolower(trim($request->basic_email));
        $agent = $this->findSignupAgentByEmail($email);

        if ($this->isCompletedSignupAgent($agent)) {
            return response()->json([
                'status' => false,
                'message' => 'This email already in used',
            ], 409);
        }

        $key = 'agent-signup-otp:' . hash('sha256', $email);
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

            $agentData = $this->signupBasicAgentData($request, $email);
            $agentData['vcode'] = $code;
            $agentData['status'] = 3;
            $agentData['updated_at'] = date('Y-m-d H:i:s');

            if ($agent) {
                DB::table('agents')->where('id', $agent->id)->update($agentData);
                $agentRowId = $agent->id;
            } else {
                $agentData['created_at'] = date('Y-m-d H:i:s');
                $agentRowId = DB::table('agents')->insertGetId($agentData);
            }

            $displayName = $request->agent === 'Agency'
                ? trim((string) $request->agency_name)
                : trim($request->fname . ' ' . $request->lname);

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
                                    <td>' . e($displayName) . '</td>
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
                \Log::error('agent signupGetCode email failed', [
                    'email' => $email,
                    'message' => $mailError->getMessage(),
                ]);

                if (!config('app.debug')) {
                    throw $mailError;
                }

                \Log::info('agent signupGetCode local verification code', [
                    'email' => $email,
                    'code' => $code,
                ]);
            }

            RateLimiter::hit($key, $decaySeconds);

            return response()->json([
                'status' => true,
                'message' => 'Verification code sent successfully. Please check your email.',
                'id' => $agentRowId,
                'email' => $email,
            ]);
        } catch (\Throwable $e) {
            \Log::error('agent signupGetCode failed', [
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
        $agent = $this->findSignupAgentByEmail($email);

        if (!$agent) {
            return response()->json([
                'status' => false,
                'message' => 'Please click Get Code first.',
            ], 404);
        }

        if ($this->isCompletedSignupAgent($agent)) {
            return response()->json([
                'status' => false,
                'message' => 'This email already in used',
            ], 409);
        }

        if (trim((string) $agent->vcode) === '' || trim((string) $agent->vcode) !== $code) {
            return response()->json([
                'status' => false,
                'verified' => false,
                'message' => 'Invalid verification code. Please check your email and try again.',
            ], 422);
        }

        return response()->json([
            'status' => true,
            'verified' => true,
            'id' => $agent->id,
            'email' => $email,
            'message' => 'Verification code verified successfully.',
        ]);
    }

    public function signupRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'code' => 'required|string',
            'agent' => 'required|in:Agent,Agency',
            'basic_address1' => 'required|string',
            'basic_country' => 'required|string',
            'basic_city' => 'required|string',
            'basic_state' => 'required|string',
            'basic_zip' => 'required|string',
            'basic_telephone1' => 'required|string',
            'basic_email' => 'required|email',
            'username' => 'required|string',
            'password' => 'required|string',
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

        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/', $password)) {
            return response()->json([
                'status' => false,
                'message' => 'Password must be at least 8 characters and include uppercase, lowercase, number, and special character (!@#$%^&*).',
            ], 422);
        }

        if ($request->agent === 'Agent' && trim((string) $request->fname) === '') {
            return response()->json([
                'status' => false,
                'message' => 'First Name is required.',
            ], 422);
        }

        if ($request->agent === 'Agency') {
            if (trim((string) $request->company_name) === '' || trim((string) $request->agency_name) === '') {
                return response()->json([
                    'status' => false,
                    'message' => 'Company Name and Agency Name are required.',
                ], 422);
            }
        }

        try {
            $email = strtolower(trim($request->basic_email));
            $agent = DB::table('agents')->where('id', $request->id)->first();

            if (!$agent) {
                return response()->json([
                    'status' => false,
                    'message' => 'Signup session not found. Please click Get Code again.',
                ], 404);
            }

            $savedEmail = strtolower(trim((string) ($agent->basic_email ?: $agent->email)));
            if ($savedEmail !== $email) {
                return response()->json([
                    'status' => false,
                    'message' => 'Email does not match the verified signup record.',
                ], 422);
            }

            if ($this->isCompletedSignupAgent($agent)) {
                return response()->json([
                    'status' => false,
                    'message' => 'This email already in used',
                ], 409);
            }

            if (trim((string) $agent->vcode) === '' || trim((string) $agent->vcode) !== trim((string) $request->code)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Please verify the email code before creating your account.',
                ], 422);
            }

            $username = trim((string) $request->username);
            $usernameTaken = DB::table('agents')
                ->whereRaw('LOWER(username) = ?', [strtolower($username)])
                ->where('id', '!=', $agent->id)
                ->whereNotNull('password')
                ->where('password', '!=', '')
                ->exists();

            if ($usernameTaken) {
                return response()->json([
                    'status' => false,
                    'message' => 'This username already in used',
                ], 409);
            }

            $finalAgentId = $this->generateSignupAgentId();
            $agentData = $this->signupBasicAgentData($request, $email);

            $agentData['agent_id'] = $finalAgentId;
            $agentData['username'] = $username;
            $agentData['password'] = Hash::make($password);
            $agentData['newpassword'] = substr($password, 0, 15);
            $agentData['que1'] = $request->que1;
            $agentData['ans1'] = $request->ans1;
            $agentData['que2'] = $request->que2;
            $agentData['ans2'] = $request->ans2;
            $agentData['que3'] = $request->que3;
            $agentData['ans3'] = $request->ans3;
            $agentData['term'] = 1;
            $agentData['vcode'] = '';
            $agentData['status'] = 0;
            $agentData['adminstatus'] = 0;
            $agentData['startdate'] = date('d-m-Y');
            $agentData['updated_at'] = date('Y-m-d H:i:s');

            DB::table('agents')->where('id', $agent->id)->update($agentData);

            $displayName = $request->agent === 'Agency'
                ? trim((string) $request->agency_name)
                : trim($request->fname . ' ' . $request->mname . ' ' . $request->lname);

            try {
                $html = '
                <html>
                <body style="margin:0;padding:0;font-family:Arial,Helvetica,sans-serif;">
                    <table style="width:800px;margin-top:30px;border:1px solid #ccc;font-family:Arial,Helvetica,sans-serif;" align="center">
                        <tr>
                            <td style="background:#29abe2;color:#ffffff;padding:5px;text-align:center;font-size:20px;font-weight:bold;">DMI Agent</td>
                        </tr>
                        <tr>
                            <td>
                                <table style="font-size:14px;text-align:left;width:100%;" cellpadding="5">
                                    <tr><td style="width:40%;padding:7px 10px;">Agent ID</td><td>:</td><td>' . e($finalAgentId) . '</td></tr>
                                    <tr><td style="width:40%;padding:7px 10px;">Agent Name</td><td>:</td><td>' . e($displayName) . '</td></tr>
                                    <tr><td style="width:40%;padding:7px 10px;">Agent Email</td><td>:</td><td>' . e($email) . '</td></tr>
                                    <tr><td style="width:40%;padding:7px 10px;">Password</td><td>:</td><td>' . e($password) . '</td></tr>
                                    <tr><td style="width:40%;padding:7px 10px;">Link</td><td>:</td><td><a href="http://domyinsurance.com/broker-agent/login">Click Here</a></td></tr>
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
                        ->subject('Agent Registration');
                });
            } catch (\Throwable $mailError) {
                \Log::error('agent signupRegister email failed', [
                    'id' => $agent->id,
                    'message' => $mailError->getMessage(),
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => 'Successfully Added Agent / Agency',
                'agent_id' => $finalAgentId,
                'id' => $agent->id,
            ]);
        } catch (\Throwable $e) {
            \Log::error('agent signupRegister failed', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to register agent. Please try again.',
            ], 500);
        }
    }

    private function signupBasicAgentData(Request $request, $email)
    {
        return [
            'usertype' => $request->agent,
            'company_name' => $request->company_name,
            'agency_name' => $request->agency_name,
            'basic_address1' => $request->basic_address1,
            'basic_address2' => $request->basic_address2,
            'basic_country' => $request->basic_country,
            'basic_city' => $request->basic_city,
            'basic_state' => $request->basic_state,
            'basic_zip' => $request->basic_zip,
            'basic_telephone1' => $request->basic_telephone1,
            'basic_telephone2' => $request->basic_telephone2,
            'basic_ext1' => $request->basic_ext1,
            'basic_ext2' => $request->basic_ext2,
            'basic_telephone_type1' => $request->basic_telephone_type1,
            'basic_telephone_type2' => $request->basic_telephone_type2,
            'basic_email' => $email,
            'basic_fax' => $request->basic_fax,
            'fname' => $request->fname,
            'mname' => $request->mname,
            'lname' => $request->lname,
            'type' => $request->typename,
            'address1' => $request->basic_address1,
            'address2' => $request->basic_address2,
            'city' => $request->basic_city,
            'state' => $request->basic_state,
            'zip' => $request->basic_zip,
            'country' => $request->basic_country,
            'telephone1' => $request->basic_telephone1,
            'telephone2' => $request->basic_telephone2,
            'ext1' => $request->basic_ext1,
            'ext2' => $request->basic_ext2,
            'telephone_type1' => $request->basic_telephone_type1,
            'telephone_type2' => $request->basic_telephone_type2,
            'email' => $email,
            'fax' => $request->basic_fax,
        ];
    }

    private function findSignupAgentByEmail($email)
    {
        $email = strtolower(trim($email));

        return DB::table('agents')
            ->where(function ($query) use ($email) {
                $query->whereRaw('LOWER(email) = ?', [$email])
                    ->orWhereRaw('LOWER(basic_email) = ?', [$email]);
            })
            ->orderBy('id', 'desc')
            ->first();
    }

    private function isCompletedSignupAgent($agent)
    {
        if (!$agent) {
            return false;
        }

        $status = (string) $agent->status;
        $hasPassword = !empty($agent->password);
        $hasAgentId = !empty($agent->agent_id);

        if ($status === '1') {
            return true;
        }

        return $hasPassword && $hasAgentId;
    }

    private function generateSignupAgentId()
    {
        $lastAgent = DB::table('agents')
            ->whereNotNull('agent_id')
            ->where('agent_id', '!=', '')
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = 1;
        if ($lastAgent && !empty($lastAgent->agent_id)) {
            $parts = explode('-', $lastAgent->agent_id);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return 'DMI-REG-AG-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

}

