<?php
namespace App\Http\Controllers\brokeragent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\agent_admin;
use DB;
use Illuminate\Support\Facades\RateLimiter;
use Mail;

class AgentregistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $agent_id = "0001";
        $lastagent = DB::table('tbl_agents_registration')->select('agent_id')->orderby('id','DESC')->first();
        if($lastagent)
        {
            $agentid = $lastagent->agent_id;
            $agent_id_digit_array = explode('-',$agentid);
            $agent_id = $agent_id_digit_array[2] + '0001';
        }
        $next_agent_suggestion = str_pad($agent_id, 4, '0', STR_PAD_LEFT);
        return view('broker-agent/registration',compact(['description','next_agent_suggestion']));
    }
    public function agencyagent()
    {
        return view('broker-agent/agentempuser/agent');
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
        
        // echo 'dewf';die;

        $agent= new agent_admin;       
        $agent->type = $request->agent;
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
        $agent->fname= $request->fname;
        $agent->mname= $request->mname;
        $agent->lname= $request->lname;
        $agent->address1= $request->address1;
        $agent->address2= $request->address2;
        $agent->city= $request->city;
        $agent->state= $request->state;
        $agent->zip= $request->zip;
        $agent->country= $request->country;
        $agent->telephone1= $request->telephone1;
        $agent->telephone2= $request->telephone2;
        $agent->ext1= $request->ext1;
        $agent->ext2= $request->ext2;
        $agent->telephone_type1= $request->telephone_type1;
        $agent->telephone_type2= $request->telephone_type2;
        $agent->email= $request->email;
        $agent->adminstatus= '0';
        $agent->username  = $request->username;
        $agent->newpassword = $request->password;
        $agent->password  = bcrypt($request->password);
        $agent->que1  = $request->que1;
        $agent->ans1 = $request->ans1;
        $agent->que2  = $request->que2;
        $agent->ans2 = $request->ans2;
        $agent->que3  = $request->que3;
        $agent->ans3 = $request->ans3;
//        $agent->term = $request->term;
        $agent->save();
        return redirect('broker-agent')->with('success','Successfully Added Agent / Agency');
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

    public function showInquiryForm()
    {
        return view('broker-agent/inquiry');
    }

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
        $recaptcha=$_POST['g-recaptcha-response'];
        if(!empty($recaptcha)){
            $google_url="https://www.google.com/recaptcha/api/siteverify";
            $secret='6Lc8_EQUAAAAAEoSU-PvSUSKjifrOCtT-HRCpSoe';
            $ip=$_SERVER['REMOTE_ADDR'];
            $url=$google_url."?secret=".$secret."&response=".$recaptcha."&remoteip=".$ip;
            $res=$this->getCurlData($url);
            $res= json_decode($res, true);
            $company_name=$request->company_name;
            $agency_name=$request->agency_name;
            $email=$request->email;
            $telephone=$request->telephone;
            $website=$request->website;
            $inquiry=$request->inquiry;

            // check maximum inquiry reached

            $total_inquiry = DB::table('agent_agency_inquiry')->where('email', $request->email)->count();
            
            if($total_inquiry >= 3)
            {
                return redirect()->back()->with('error','Sorry! Maximum inquiry reached!');
            }
            // End check maximum inquiry reached

            // check banned email extention -- START
            $banned_emails = DB::table('tbl_banned_email')->get();
            $banned_email_ext = array();
            foreach ($banned_emails as $email_ext) {
                $banned_email_ext[] = $email_ext->extention;
            }

            $parts = explode('@', $request->email);
            $domain = $parts[1]; 
            $extension = substr($domain, strrpos($domain, '.') + 1);
            if(in_array($extension, $banned_email_ext)){
                return redirect()->back()->with('error','Sorry! This email is banned.');
            }
            // check banned email extention -- END
            if(!in_array($extension, $banned_email_ext))
            {
                $user = DB::table('banned_emails')->where('email', $request->email)->count();
                //echo $user;die;
                if($user==0)
                {
                    $returnValue = DB::table('agent_agency_inquiry')
                        ->insertGetId([ 
                        'company_name' => $company_name,
                        'agency_name' => $agency_name,
                        'email' => $email,
                        'telephone' =>$telephone,
                        'website' =>$website,
                        'inquiry' =>$inquiry,
                        ]);
                        
                    return redirect()->back()->with('success','Agent / Agency Inquiry Submitted.');
                }
                else
                {  
                    return redirect()->back()->with('error','Sorry! This email is banned.');
                }
            }
        }
        else
        {
            return redirect()->back()->withInput()->with('error','Error! Google Recaptcha verification is required.');
        }
    }

public function agent_getthecode(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'company_name' => 'nullable|string',
    ]);

    $email = strtolower(trim($request->email));

    // Maximum 5 successful OTP emails per email per hour
    $key = 'agentcode:' . hash('sha256', $email);
    $maxAttempts = 5;
    $decaySeconds = 3600;

    if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
        $seconds = RateLimiter::availableIn($key);

        return response()->json([
            'status' => 'error',
            'message' => 'Maximum 5 OTP attempts reached. Please try again after '
                . ceil($seconds / 60) . ' minutes.',
        ], 429);
    }

    try {
        // Check banned email extensions
        $bannedExtensions = DB::table('tbl_banned_email')
            ->pluck('extention')
            ->map(fn ($extension) => strtolower(trim($extension)))
            ->toArray();

        $domain = substr(strrchr($email, '@'), 1);
        $extension = strtolower(substr(strrchr($domain, '.'), 1));

        if (in_array($extension, $bannedExtensions, true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sorry! Your email is banned.',
            ], 422);
        }

        // Check banned email address
        $isBanned = DB::table('banned_emails')
            ->where('email', $email)
            ->exists();

        if ($isBanned) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sorry! Your email is banned.',
            ], 422);
        }

        // Check maximum inquiry count
        $totalInquiry = DB::table('agent_agency_inquiry')
            ->where('email', $email)
            ->count();

        if ($totalInquiry >= 3) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sorry! Maximum inquiry reached.',
            ], 422);
        }

        // Generate verification code
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
        $code = '';

        for ($i = 0; $i < 8; $i++) {
            $code .= $characters[random_int(0, strlen($characters) - 1)];
        }

        $data = [
            'email' => $email,
            'firstName' => $request->company_name,
            'from' => 'vijay@domyinsurance.com',
            'code' => $code,
            'type' => 'vimbot1@gmail.com',
        ];

        Mail::send('front-section/email/agent_inquiry', $data, function ($message) use ($data) {
            $message->to($data['email'])
                ->from($data['from'], 'Do My Insurance Agent Inquiry Get Code')
                ->subject('Do My Insurance Agent Inquiry Code.');
        });

        // Count only after the email send succeeds
        RateLimiter::hit($key, $decaySeconds);

        // Keep the existing frontend flow working.
        // NOTE: This returns the OTP to the browser, as the old method did.
        return response()->json($code);

    } catch (\Throwable $e) {
        Log::error('agent_getthecode failed', [
            'message' => $e->getMessage(),
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Unable to send verification code. Please try again.',
        ], 500);
    }
}
}
