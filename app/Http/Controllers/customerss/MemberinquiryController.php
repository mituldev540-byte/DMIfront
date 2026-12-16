<?php

namespace App\Http\Controllers\customerss;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\admin\customer;

use DB;

use Hash;

use Mail;

use Illuminate\Support\Facades\RateLimiter;

class MemberinquiryController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    // public function index()

    // {

    //     return view('customers/memberinquiry',compact(['description']));

    // }

    public function showInquiryForm()

    {

        return view('customers/memberinquiry');

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        ///

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)

    {

     $customer = new customer;

      $customer->filename = $cus_id;

       $customer->position = $request->position;

      $customer->businesstype = $request->businesstype;

      $customer->member_name = $request->member_name;

      $customer->business_name = $request->business_name;

      $customer->address = $request->address;

      $customer->address1 = $request->address1;

      $customer->contact_address1 = $request->contact_address1;

      $customer->contact_address2 = $request->contact_address2;

      $customer->typename = $request->typename;

      $customer->fname = $request->fname;  

      $customer->mname = $request->mname;      

      $customer->lname = $request->lname;

      $customer->address= $request->address;

      $customer->country = $request->country;

      $customer->state = $request->state;      

      $customer->city = $request->city; 

      $customer->bustelephone1 = $request->bustelephone1;      

      $customer->bustelephone1type = $request->bustelephone1type;

      $customer->bustelephone1type = $request->bustelephone1type;

      $customer->bustelephone1ext = $request->bustelephone1ext;

      $customer->website = $request->website;

      

      $customer->zip= $request->zip;

      $customer->telephone1 = $request->telephone1;

      $customer->telephone1type = $request->telephone1type;      

      $customer->telephone1ext = $request->telephone1ext;

      $customer->telephone2= $request->telephone2;        

      $customer->telephone2type = $request->telephone2type;      

      $customer->telephone2ext = $request->telephone2ext; 

      $customer->email = $request->email;

      

      

      $customer->save();

      $id=$customer->id;

        return redirect('customers/memberregistration')->with('success','Successfully Added Member');

    }



    /**

     * Display the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    // public function show($id)

    // {

    //     //

    // }



    /**

     * Show the form for editing the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    // public function edit($id)

    // {

    //     //

    // }



    /**

     * Update the specified resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    // public function update(Request $request, $id)

    // {

    //     //

    // }



    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    // public function destroy($id)

    // {

    //     //

    // }



   



    function getCurlData($url)

    {

        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, $url);

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

        curl_setopt($curl, CURLOPT_TIMEOUT, 10);

        curl_setopt($curl, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.2.16) Gecko/20110319 Firefox/3.6.16");

        $curlData = curl_exec($curl);

        curl_close($curl);

        return $curlData;

    }



   
public function submitInquiryForm(Request $request)
{
    $recaptcha = $_POST['g-recaptcha-response'];

    if (!empty($recaptcha)) {

        $google_url = "https://www.google.com/recaptcha/api/siteverify";
        $secret = '6Lc8_EQUAAAAAEoSU-PvSUSKjifrOCtT-HRCpSoe';

        $ip = $_SERVER['REMOTE_ADDR'];
        $url = $google_url . "?secret=" . $secret . "&response=" . $recaptcha . "&remoteip=" . $ip;

        $res = $this->getCurlData($url);
        $res = json_decode($res, true);

        $member_name = $request->member_name;
        // $agency_name = $request->agency_name;
        $email = $request->email;
        $telephone = $request->telephone;
        $website = $request->website;
        $inquiry = $request->inquiry;

        // Maximum 5 inquiry attempts per email per hour
        $email = strtolower(trim($email));
        $key = 'member-inquiry:' . hash('sha256', $email);
        $maxAttempts = 5;
        $decaySeconds = 3600;

        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($key);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Maximum 5 attempts allowed. Please try again after '
                    . ceil($seconds / 60) . ' minutes.');
        }

        // Check banned email extension -- START
        $banned_emails = DB::table('tbl_banned_email')->get();
        $banned_email_ext = array();

        foreach ($banned_emails as $email_ext) {
            $banned_email_ext[] = $email_ext->extention;
        }

        $parts = explode('@', $request->email);

        if (count($parts) < 2) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please enter a valid email address.');
        }

        $domain = $parts[1];
        $extension = substr($domain, strrpos($domain, '.') + 1);

        if (in_array($extension, $banned_email_ext)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Sorry! This email is banned.');
        }
        // Check banned email extension -- END

        if (!in_array($extension, $banned_email_ext)) {

            $user = DB::table('banned_emails')
                ->where('email', $request->email)
                ->count();

            if ($user == 0) {

                $returnValue = DB::table('tbl_member_inquiry')
                    ->insertGetId([
                        'member_name' => $member_name,
                        'email' => $email,
                        'telephone' => $telephone,
                        'website' => $website,
                        'inquiry' => $inquiry,
                    ]);

                // Count successful inquiry submissions only
                \Illuminate\Support\Facades\RateLimiter::hit(
                    $key,
                    $decaySeconds
                );

                return redirect()->back()
                    ->with('success', 'Member Inquiry Submitted.');
            } else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Sorry! This email is banned.');
            }
        }

    } else {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Error! Google Recaptcha verification is required.');
    }
}


    
public function member_getthecode(Request $request)
{
    $request->validate([
        'email' => 'required|email',
    ]);

    $email = strtolower(trim($request->email));

    // Maximum 5 successful OTP emails per email per hour
    $key = 'member-otp:' . hash('sha256', $email);
    $maxAttempts = 5;
    $decaySeconds = 3600;

    if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($key, $maxAttempts)) {
        $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($key);

        return response()->json([
            'success' => false,
            'message' => 'Maximum 5 OTP requests allowed. Please try again after '
                . ceil($seconds / 60) . ' minutes.',
        ], 429);
    }

    // Check banned email extension -- START
    $banned_emails = DB::table('tbl_banned_email')->get();
    $banned_email_ext = [];

    foreach ($banned_emails as $email_ext) {
        $banned_email_ext[] = $email_ext->extention;
    }

    $parts = explode('@', $email);
    $domain = $parts[1];
    $extension = substr($domain, strrpos($domain, '.') + 1);

    if (in_array($extension, $banned_email_ext)) {
        $request->session()->flash('error', 'Sorry! Your email is banned!');

        return response()->json([
            'success' => false,
            'message' => 'Sorry! Your email is banned!',
        ]);
    }
    // Check banned email extension -- END

    $user = DB::table('banned_emails')
        ->where('email', $email)
        ->count();

    if ($user > 0) {
        $request->session()->flash('error', 'Sorry! Your email is banned!');

        return response()->json([
            'success' => false,
            'message' => 'Sorry! Your email is banned!',
        ]);
    }

    $total_inquiry = DB::table('tbl_member_inquiry')
        ->where('email', $email)
        ->count();

    if ($total_inquiry >= 3) {
        $request->session()->flash('error', 'Sorry! Maximum Inquiry Reached!');

        return response()->json([
            'success' => false,
            'message' => 'Sorry! Maximum Inquiry Reached!',
        ]);
    }

    // Generate an 8-character verification code
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
    $rand = '';

    for ($i = 0; $i < 8; $i++) {
        $rand .= $characters[random_int(0, strlen($characters) - 1)];
    }

    $data = [
        'email' => $email,
        'firstName' => $request->member_name,
        'from' => 'vijay@domyinsurance.com',
        'code' => $rand,
        'type' => 'vimbot1@gmail.com',
    ];

    try {
        Mail::send(
            'front-section/email/member_inquiry',
            $data,
            function ($message) use ($data) {
                $message->to($data['email'])
                    ->from(
                        $data['from'],
                        'Do My Insurance Member Inquiry Get Code'
                    )
                    ->subject('Do My Insurance Member Inquiry Code.');
            }
        );

        // Count only successfully sent emails
        \Illuminate\Support\Facades\RateLimiter::hit(
            $key,
            $decaySeconds
        );

        // Do NOT return the OTP in the response
        return response()->json([
            'success' => true,
            'message' => 'Verification code sent successfully. Please check your email.',
        ]);

    } catch (\Throwable $e) {
        \Log::error('Member inquiry OTP email failed', [
            'exception' => get_class($e),
            'message' => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Unable to send verification code. Please try again.',
        ], 500);
    }
}


}

