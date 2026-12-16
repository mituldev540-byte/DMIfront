<?php







namespace App\Http\Controllers\admin;







use Illuminate\Http\Request;



use App\Http\Controllers\Controller;



use App\Models\quote_admin;



use App\Models\product_bond;



use Illuminate\Support\Facades\DB;



use App\Models\admin_whoweare;

use App\Models\typeofbonds_names;



use Illuminate\Support\Facades\RateLimiter;

use Illuminate\Support\Facades\Input;



use App\Models\customer;



use App\Models\Product;



use Illuminate\Support\Facades\Mail;



class AdminFrontQuoteController extends Controller



{



    /**



     * Display a listing of the resource.



     *



     * @return \Illuminate\Http\Response



     */



    public function index()



    {



        $procat = DB::table('productmaster')->get();



        $bondsubcat = DB::table('productcategories')->where('status',1)->get();



        $bond = product_bond::All();



        $who = admin_whoweare::All();



        $con_detail = DB::table('contact_detail')->first();



        $com_logo = DB::table('company_logo')->first();



        $homescreen = DB::table('home_screen')->orderBy('typeservice','asc')->get();



        $bondtype = DB::table('products')->where('producttype','Bond')->orderBy('productname','asc')->get();



        $bondtype_com = DB::table('products')->where('producttype','Commercial')->orderBy('productname','asc')->get();



        $terms = DB::table('terms')->where('status',1)->orderBy('title','asc')->get();



        $industriesList=DB::table('industries_master')->orderBy('name','asc')->get();



        $productPersonal =Product::where('producttype','=','Personal')->get();



        $productCommercial =Product::where('producttype','=','Commercial')->get();



        $productLifeHealth =Product::whereIn('producttype',['Life','Health'])->get();



//        echo"<pre>";print_r($industriesList);die;



        return view('/front',compact('terms','bondtype','homescreen','bond','who',



            'bondsubcat','procat','con_detail','com_logo','bondtype_com','industriesList',



            'productPersonal','productCommercial','productLifeHealth'));



    }



    public function employment()



    {



        $hirings  = DB::table('hirings')->get();



        return view('/front-section/employments', compact('hirings'));



    }



    



    public function addservice()



    {



        $procat = DB::table('productmaster')->get();



        $bondsubcat = DB::table('productcategories')->where('status',1)->get();



        $bond = product_bond::All();



        $who = admin_whoweare::All();



        $con_detail = DB::table('contact_detail')->first();



        $com_logo = DB::table('company_logo')->first();



        $homescreen = DB::table('home_screen')->orderBy('typeservice','asc')->get();



        $bondtype = DB::table('products')->where('producttype','Bond')->orderBy('productname','asc')->get();



        $terms = DB::table('terms')->where('status',1)->orderBy('title','asc')->get();



        return view('/addservice',compact('terms','bondtype','homescreen','bond','who','bondsubcat','procat','con_detail','com_logo'));



    }







     function gettermsagreement(Request $request) 



    {



        $cont_state = $request->cont_state;



        $terms = DB::table('terms_agreement_master')->where('location',$cont_state)->first();



        if(isset($terms->description))



        {



            $description = $terms->description;



        }



        else



        {



            $description = '';



        }



        







        



        echo $description;



    }




public function getthecode(Request $request)
{
      

    $request->validate([
        'email' => 'required|email',
    ]);

    // Generate 8-character verification code
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';

    $rand = '';

    for ($i = 0; $i < 8; $i++) {
        $rand .= $characters[random_int(0, strlen($characters) - 1)];
    }

    $logo = s3_public_url('admincss/img/logo.png');
    

    $email = $request->email;

    // S3 public logo
    

    try {
        Mail::send([], [], function ($message) use ($email, $rand, $logo) {
            $message->to($email)
                ->subject('Email Verification Code!')
                ->from(
                    config('mail.from.address'),
                    config('mail.from.name')
                )
                ->html("
                    <html>
                    <body>
                        <img src=\"{$logo}\" alt=\"Domy Insurance\"
                             style=\"max-width:200px;\">

                        <h2>Email Verification</h2>
                        <p>You have requested an email verification code.</p>

                        <p>
                            <strong>Verification Code:</strong>
                            {$rand}
                        </p>

                        <p>Please use this code to verify your email address.</p>

                        <p>Regards,<br>Domy Insurance</p>
                    </body>
                    </html>
                ");
        });
    } catch (\Throwable $e) {
        \Log::error('Contact verification email failed', [
            'exception' => get_class($e),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Unable to send verification code. Please try again.',
        ], 500);
    }

    return response()->json([
        'success' => true,
        'message' => 'Verification code sent successfully. Please check your email.',
    ]);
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



    



    public function frontservice(Request $request)



    {



        $bondsubcat = DB::table('productcategories')->where('status',1)->get();



        $servicetype=$request->servicetype;



        $bond = '';



        $who = '';



        return view('/front2',compact('servicetype','bond','who','bondsubcat'));



    }











    public function contactinquiry(Request $request)



    {



        $recaptcha=$_POST['g-recaptcha-response'];



        if(!empty($recaptcha)){



            $google_url="https://www.google.com/recaptcha/api/siteverify";



            $secret='6Lc8_EQUAAAAAEoSU-PvSUSKjifrOCtT-HRCpSoe';



            $ip=$_SERVER['REMOTE_ADDR'];



            $url=$google_url."?secret=".$secret."&response=".$recaptcha."&remoteip=".$ip;



            $res=$this->getCurlData($url);



            $res= json_decode($res, true);



            $fullname=$request->fullname;



            $email=$request->email;



            $subject=$request->subject;



            $address=$request->address;



            $phoneno=$request->phone_no;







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



            // check extension email extention -- END

         

            $email = strtolower($request->email);

            $dotCom = substr($email, strrpos($email, "."));



            // Fetch banned extensions as an array

            $bannedExtensions = DB::table('tbl_bandemail')->pluck('name')->toArray();



            if (in_array($dotCom, $bannedExtensions)) {

                return redirect()->back()->with('success', 'Data has been saved successfully.');

            }



           

            $user = DB::table('banned_emails')->where('email', $request->email)->count();





            //echo $user;die;



            if($user==0)



            {



                $returnValue = DB::table('tbl_tempdatacontact')



                    ->insertGetId([ 



                    'fullname' => $fullname,



                    'email' => $email,



                    'subject' =>$subject,



                    'address' =>$address,



                    'phone_no' =>$phoneno,



                    ]);     



                    



            //$to = 'vijay2@businesssolutionteam.com';



                $to = $email;



                $subject = "Email Verification Code!";

                $logo = s3_public_url('admincss/img/logo.png');



                //$message = "<html class='no-js' lang='en-US'><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><meta name='viewport' content='width=device-width, initial-scale=1.0' /><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><style> body { margin: 0px;padding: 0px;font-family: Arial, Helvetica, sans-serif;} </style></head><body><table style='width:600px; margin-top: 30px; border:1px solid #ccc; font-family: Arial, Helvetica, sans-serif;'align='center'><tr><td style='text-align: center; padding:20px;'><img src='http://domyinsurance.com/public/admincss/img/dmilogo.png' /></td></tr><tr><td style='background:#29abe2; color:#ffffff; padding:5px; text-align: center; font-size:20px; font-weight: bold;'> DMI Employee </td></tr><tr><td style='text-align: center; padding:20px;'><table style='font-size:14px; text-align:left;' cellpadding='5'><tr><td style='width:150px'>Employee Name</td><td style='width: 10px; text-align: center;'>:</td><td>$fname</td></tr><tr><td style='text-align: center; padding:20px;'><table style='font-size:14px; text-align:left;' cellpadding='5'><tr><td style='width:150px'>User Name</td><td style='width: 10px; text-align: center;'>:</td><td>$email</td></tr><tr><td style='width:150px'>Password</td><td style='width: 10px; text-align: center;'>:</td><td>$password</td></tr><tr><td style='width:100px'>Link</td><td style='width: 10px; text-align: center;'>:</td><td><a href='http://domyinsurance.com/employee/login'> Click Here </a></td></tr></table></td></tr><tr><td style='background:#025f86; color:#fff; font-size:12px; text-align:center; padding:10px 0px;'>&copy; 2018 Do My Insurance. All Rights Reserved.</td></tr></table></html>";



                $message="<html lang='en-US'><head></head><body><img src='" . $logo . "' alt=''><h2></h2><div><p></p><p>You have received Verification Code: $email </p><p>Name: $fullname </p><p>Subject: $subject </p><p>Phoneno: $phoneno </p><p>Message: $address </p><p>Verify Link: <a href='http://domyinsurance.com/live/store2?id=$returnValue'  style='color:#fff;background-color:#103b68;border: 1px solid #06223f;'>Click Here</a></p></div></body></html>";



                $headers= 'MIME-Version: 1.0' . "\r\n";



                $headers.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";



                $headers.= 'From: <vimbot1@gmail.com>' . "\r\n";



                $headers.= 'Cc: vimbot1@gmail.com' . "\r\n";



                mail($to,$subject,$message,$headers);             



                return redirect()->back()->with('success','Please Check Your email and verify data...');



            

        }



            else



            {  



                return redirect()->back()->with('error','Sorry! This email is banned.');



            }



        }



        else{



            return redirect()->back()->with('error','Please enter your reCAPTCHA.');



        }



    }





    public function store2()



    {



        $id=$_REQUEST['id'];



        DB::table('contact_inquiry')->where('id', $id)->update(['verifycheck' =>'1']);



        return redirect()->back()->with('success','Your message successfully sent, we will contact soon...');



    }



    public function complaintinquiry(Request $request)



    {

        

        $recaptcha=$_POST['g-recaptcha-response'];



        if(!empty($recaptcha)){



            $google_url="https://www.google.com/recaptcha/api/siteverify";



            $secret='6Lc8_EQUAAAAAEoSU-PvSUSKjifrOCtT-HRCpSoe';



            $ip=$_SERVER['REMOTE_ADDR'];



            $url=$google_url."?secret=".$secret."&response=".$recaptcha."&remoteip=".$ip;



            $res=$this->getCurlData($url);



            $res= json_decode($res, true);



            $fullname=$request->fullname;



            $email=$request->email;



            $subject=$request->subject;



            $address=$request->address;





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



                // check extension email extention -- END

                

                $email = strtolower($request->email);

                $dotCom = substr($email, strrpos($email, "."));



                // Fetch banned extensions as an array

                $bannedExtensions = DB::table('tbl_bandemail')->pluck('name')->toArray();



                if (in_array($dotCom, $bannedExtensions)) {

                    return redirect()->back()->with('success', 'Data has been saved successfully.');

                }



            $user = DB::table('banned_emails')->where('email', $request->email)->count();



            //echo $user;die;



            if($user==0)



            {



                $returnValue = DB::table('tbl_tempdatacomplaint')



                    ->insertGetId([ 



                    'fullname' => $fullname,



                    'email' => $email,



                    'subject' =>$subject,



                    'address' =>$address,



                    ]);     



                    



            //$to = 'vijay2@businesssolutionteam.com';



                $to = $email;



                $subject = "Welcome!";

                $logo = s3_public_url('admincss/img/logo.png');



                //$message = "<html class='no-js' lang='en-US'><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><meta name='viewport' content='width=device-width, initial-scale=1.0' /><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><style> body { margin: 0px;padding: 0px;font-family: Arial, Helvetica, sans-serif;} </style></head><body><table style='width:600px; margin-top: 30px; border:1px solid #ccc; font-family: Arial, Helvetica, sans-serif;'align='center'><tr><td style='text-align: center; padding:20px;'><img src='http://domyinsurance.com/public/admincss/img/dmilogo.png' /></td></tr><tr><td style='background:#29abe2; color:#ffffff; padding:5px; text-align: center; font-size:20px; font-weight: bold;'> DMI Employee </td></tr><tr><td style='text-align: center; padding:20px;'><table style='font-size:14px; text-align:left;' cellpadding='5'><tr><td style='width:150px'>Employee Name</td><td style='width: 10px; text-align: center;'>:</td><td>$fname</td></tr><tr><td style='text-align: center; padding:20px;'><table style='font-size:14px; text-align:left;' cellpadding='5'><tr><td style='width:150px'>User Name</td><td style='width: 10px; text-align: center;'>:</td><td>$email</td></tr><tr><td style='width:150px'>Password</td><td style='width: 10px; text-align: center;'>:</td><td>$password</td></tr><tr><td style='width:100px'>Link</td><td style='width: 10px; text-align: center;'>:</td><td><a href='http://domyinsurance.com/employee/login'> Click Here </a></td></tr></table></td></tr><tr><td style='background:#025f86; color:#fff; font-size:12px; text-align:center; padding:10px 0px;'>&copy; 2018 Do My Insurance. All Rights Reserved.</td></tr></table></html>";



                $message="<html lang='en-US'><head></head><body><img src='" . $logo . "'  alt=''><h2></h2><div><p></p><p>Email Address: $email </p><p>Name: $fullname </p><p>Subject: $subject </p><p>Message: $address </p><p>Verify Link: <a href='http://domyinsurance.com/live/store2?id=$returnValue'  style='color:#fff;background-color:#103b68;border: 1px solid #06223f;'>Click Here</a></p></div></body></html>";



                $headers= 'MIME-Version: 1.0' . "\r\n";



                $headers.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";



                $headers.= 'From: <vimbot1@gmail.com>' . "\r\n";



                $headers.= 'Cc: vimbot1@gmail.com' . "\r\n";



                mail($to,$subject,$message,$headers);             



                return redirect()->back()->with('success','Please Check Your email and verify data...');



            }



            else



            {  



                return redirect()->back()->with('error','Sorry! This email is banned.');



            }



        }



        else{



            return redirect()->back()->with('error','Please enter your reCAPTCHA.');



        }



    }







    public function companyinfo(Request $request)



    {



        //echo "<pre>";



        //print_r($_REQUEST);die;



        $servicename=$request->servicename;



        $servicetype=$request->servicetype;



        $company_name=$request->company_name;



        $business_name=$request->business_name;



        



        $type_of_business=$request->type_of_business;



        $mr=$request->mr;



        $firstName=$request->firstName;



        $middleName=$request->middleName;



        



        $lastName=$request->lastName;



        $address=$request->address;



        $address2=$request->address2;



        $countryId=$request->countryId;



        



        $city=$request->city;



        $stateId=$request->stateId;



        $zip=$request->zip;



        $telephoneNo1=$request->telephoneNo1;



        



        $telephoneNo1Type=$request->telephoneNo1Type;



        $ext1=$request->ext1;



        $telephoneNo2=$request->telephoneNo2;



        $telephoneNo2Type=$request->telephoneNo2Type;



        



        $ext2=$request->ext2;



        $fax=$request->fax;



        $email=$request->email;



        $reference=$request->reference;



        



        $note=$request->note;



        $captcha=$request->captcha;



        



        $returnValue = DB::table('company_info')



        ->insert([ 



            



                   'servicename' => $servicename,



                   'servicetype' => $servicetype,



                   'company_name' =>$company_name,



                   'business_name' =>$business_name,



                   



                   'type_of_business' =>$type_of_business,



                   'mr' =>$mr,



                   'firstName' =>$firstName,



                   'middleName' =>$middleName,



                   



                   'lastName' =>$lastName,



                   'address' =>$address,



                   'address2' =>$address2,



                   'countryId' =>$countryId,



                 



                   'city' =>$city,



                   'stateId' =>$stateId,



                   'zip' =>$zip,



                   'telephoneNo1' =>$telephoneNo1,



                   



                   'telephoneNo1Type' =>$telephoneNo1Type,



                   'ext1' =>$ext1,



                   'telephoneNo2' =>$telephoneNo2,



                   'telephoneNo2Type' =>$telephoneNo2Type,



                   



                   'ext2' =>$ext2,



                   'fax' =>$fax,



                   'email' =>$email,



                   'reference' =>$reference,



                   



                   'note' =>$note,



                   'captcha' =>$captcha,



                   



            ]);     



       



        // return redirect()->back()->with('success','Your record Inserted Successfully');



        return redirect('/frontservice')->with('success','Your record Inserted Successfully');



        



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



    



    public function getbustype(Request $request)



    {



        $data = DB::table('productmaster')->where('state',$request->wcstate)->get();



        $st1=array();



        foreach($data as $st)



        {



            $st1[]="<option value='".$st->id."'>".$st->business_type."</option>";



        }



        return response()->json($st1);



    }



    

  public function checkemailunique(Request $request) {



        $userData = customer::where('email',$request->input('email'))->get()->count();

        if($userData>0) {

            echo "yes";

        } else {

            echo 'no';

        }

        exit();

    }

    
public function memserviceadd1(Request $request)
{
    $request->validate([
        'nametype_ai' => 'required',
        'fname_ai' => 'nullable|string',
        'mname_ai' => 'nullable|string',
        'lname_ai' => 'nullable|string',
        'cont_city_ai' => 'nullable|string',
        'cont_state_ai' => 'nullable|string',
        'cont_zip_ai' => 'nullable|string',
        'cont_telephone_number1_ai' => 'nullable|string',
        'cont_telephone_type1_ai' => 'nullable|string',
        'cont_telephone_ext1_ai' => 'nullable|string',
        'cont_telephone_number2_ai' => 'nullable|string',
        'cont_telephone_type2_ai' => 'nullable|string',
        'cont_telephone_ext2_ai' => 'nullable|string',
        'email_ai' => 'required|email',
    ]);

    $email_ai = strtolower(trim($request->email_ai));

    // Maximum 5 successful verification emails per email per hour
    $key = 'memservice-otp:' . hash('sha256', $email_ai);
    $maxAttempts = 5;
    $decaySeconds = 3600;

    if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($key, $maxAttempts)) {
        $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($key);

        return response()->json([
            'status' => 'error',
            'message' => 'Maximum 5 OTP requests allowed. Please try again after '
                . ceil($seconds / 60) . ' minutes.',
        ], 429);
    }

    try {
        $newopt = $request->fname_ai;

        $nametype_ai = $request->nametype_ai;
        $fname_ai = $request->fname_ai;
        $mname_ai = $request->mname_ai;
        $lname_ai = $request->lname_ai;
        $cont_city_ai = $request->cont_city_ai;
        $cont_state_ai = $request->cont_state_ai;
        $cont_zip_ai = $request->cont_zip_ai;
        $cont_telephone_number1_ai = $request->cont_telephone_number1_ai;
        $cont_telephone_type1_ai = $request->cont_telephone_type1_ai;
        $cont_telephone_ext1_ai = $request->cont_telephone_ext1_ai;
        $cont_telephone_number2_ai = $request->cont_telephone_number2_ai;
        $cont_telephone_type2_ai = $request->cont_telephone_type2_ai;
        $cont_telephone_ext2_ai = $request->cont_telephone_ext2_ai;

        $customer = DB::table('customers')
            ->where('email', $email_ai)
            ->first();

        $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*';
        $code = '';

        for ($i = 0; $i < 8; $i++) {
            $code .= $permitted_chars[random_int(0, strlen($permitted_chars) - 1)];
        }

        $customerData = [
            'typename' => $nametype_ai,
            'fname' => $fname_ai,
            'lname' => $lname_ai,
            'state' => $cont_city_ai,
            'city' => $cont_state_ai,
            'zip' => $cont_zip_ai,
            'telephone1' => $cont_telephone_number1_ai,
            'telephone1type' => $cont_telephone_type1_ai,
            'telephone1ext' => $cont_telephone_ext1_ai,
            'telephone2' => $cont_telephone_number2_ai,
            'telephone2type' => $cont_telephone_type2_ai,
            'telephone2ext' => $cont_telephone_ext2_ai,
            'email' => $email_ai,
            'verfi_code' => $code,
            'status' => 3,
        ];

        if ($customer) {
            $returnValue = DB::table('customers')
                ->where('id', $customer->id)
                ->update($customerData);
        } else {
            $returnValue = DB::table('customers')->insert($customerData);
        }

        if (!$returnValue) {
            return response()->json([
                'status' => 'error',
                'message' => 'Customer details could not be saved. Please try again.',
            ], 500);
        }

        if (!empty($fname_ai) && !empty($lname_ai)) {
            $fnameco = 'Name';
            $fname = trim($fname_ai . ' ' . $lname_ai);
        } else {
            $fnameco = 'Company Name';
            $fname = $request->input('company_name_ai', '');
        }

        $logo = s3_public_url('admincss/img/logo.png');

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
                                <td>' . e($fnameco) . '</td>
                                <td>:</td>
                                <td>' . e($fname) . '</td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td>:</td>
                                <td>' . e($email_ai) . '</td>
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

        \Illuminate\Support\Facades\Mail::html($html, function ($message) use ($email_ai) {
            $message->to($email_ai)
                ->from(
                    config('mail.from.address'),
                    config('mail.from.name')
                )
                ->subject('DMI Code Verification');
        });

        // Count only successful email sends
        \Illuminate\Support\Facades\RateLimiter::hit($key, $decaySeconds);

        // Never return the verification code in the AJAX response
        return response()->json([
            'status' => 'success',
            'message' => 'Verification code sent successfully. Please check your email.',
            'fname_ai' => $newopt,
        ]);

    } catch (\Throwable $e) {
        \Log::error('memserviceadd1 failed', [
            'exception' => get_class($e),
            'message' => $e->getMessage(),
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Unable to process your request. Please try again.',
        ], 500);
    }
}



    public function serviceadd1()



    {   



        //print_r($_POST);die;



        $newopt = $_POST['fname_ai'];



        $insurance_type = $_POST['insurance_type'];



        $company_name_ai = $_POST['company_name_ai'];



        $fname_ai = $_POST['fname_ai'];



        $lname_ai = $_POST['lname_ai'];



        $email_ai = $_POST['email_ai'];



        $cont_telephone_number_ai = $_POST['cont_telephone_number_ai'];



        $cont_telephone_type_ai = $_POST['cont_telephone_type_ai'];



        if(quote_admin::select('id','email','status')->where('email',$_POST['email_ai'])->first())   



        {



            //return response()->json(['status' => 'error']);



            



            // $length = 8;



            // $random = "";



            // srand((double) microtime() * 1000000);



            // $data = "123456123456789071234567890890";



            // for ($i = 0; $i < $length; $i++) {



            //     $random .= substr($data, (rand() % (strlen($data))), 1);



            // }



            // $code=$random;



            



            $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*';



            $code=substr(str_shuffle($permitted_chars), 0, 8);



            



            $returnValue = DB::table('quote_admin')->where('email',$email_ai)



                ->update([ 



                  'insurance_type' =>$insurance_type,



                  'company_name' =>$company_name_ai,



                  'fname' =>$fname_ai,



                  'lname' =>$lname_ai,



                  'email' =>$email_ai,



                  'telephone1' =>$cont_telephone_number_ai,



                  'telephone_type1' =>$cont_telephone_type_ai,



                  'verfi_code' =>$code,



                  'status' =>3



            ]);



            



            



            if(!empty($_POST['fname_ai']) && !empty($_POST['lname_ai']))



            {



                $fnameco='Name';



                $fname = $_POST['fname_ai'].' '.$_POST['lname_ai'];



            }



            else



            {



                $fnameco='Company Name';



                $fname = $_POST['company_name_ai'];    



            }



            $type='DMI Code Verification';



            $to = $email_ai;

             $logo = s3_public_url('admincss/img/logo.png');



            $subject = $type; 



            $message = "<html class='no-js' lang='en-US'><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><meta name='viewport' content='width=device-width, initial-scale=1.0' /><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><style> body { margin: 0px;padding: 0px;font-family: Arial, Helvetica, sans-serif;} </style></head><body><table style='width:800px; margin-top: 30px; border:1px solid #ccc; font-family: Arial, Helvetica, sans-serif;'align='center'><tr><td style='text-align: center; padding:20px;'><img src='" . $logo . "' /></td></tr><tr><td style='background:#29abe2; color:#ffffff; padding:5px; text-align: center; font-size:20px; font-weight: bold;'> Do My Insurance Email Verification</td></tr><tr><td style='text-align: left; width:100%;'><table style='font-size:14px; text-align:left;width:100%;' cellpadding='5'><tr><td style='width:40%; padding:7px 10px;'>$fnameco</td><td style='width: 10px; text-align: left;'>:</td><td>$fname</td></tr><tr><td style='width:40%; padding:7px 10px;'>Email</td><td style='width: 10px; text-align: left;'>:</td><td>$email_ai</td></tr><tr><td style='wwidth:40%; padding:7px 10px;'>Verification Code</td><td style='width: 10px; text-align: left;'>:</td><td>$code</td></tr></table></td></tr><tr><td style='background:#025f86; color:#fff; font-size:12px; text-align:center; padding:10px 0px;'>&copy; 2018 Do My Insurance. All Rights Reserved.</td></table></body></html>";



            $headers= 'MIME-Version: 1.0' . "\r\n";



            $headers.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";



            $headers.= 'From: <vimbot1@gmail.com>' . "\r\n";



            $headers.= 'Cc: vimbot1@gmail.com' . "\r\n";



            mail($to,$subject,$message,$headers);



            //$insurance->update();



            if ($returnValue) {



            return response()->json([



                'status'     => 'success',



                 'fname_ai'     => $newopt]);



                } else {



                return response()->json([



                    'status' => 'error']);



            }



        }   



        else 



        { 



            $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';



            $code=substr(str_shuffle($permitted_chars), 0, 8);



            



            $insurance = new quote_admin;     



            $insurance->insurance_type= $insurance_type;



            $insurance->company_name = $company_name_ai;



            $insurance->fname= $fname_ai;



            $insurance->lname= $lname_ai;



            $insurance->email= $email_ai;



            $insurance->telephone1= $cont_telephone_number_ai;



            $insurance->telephone_type1= $cont_telephone_type_ai;



            $insurance->verfi_code= $code;



            $insurance->status= 3;



            if(!empty($_POST['fname_ai']) && !empty($_POST['lname_ai']))



            {



                $fnameco='Name';



                $fname = $_POST['fname_ai'].' '.$_POST['lname_ai'];



            }



            else



            {



                $fnameco='Company Name';



                $fname = $_POST['company_name_ai'];    



            }



            $type='DMI Code Verification';



            $to = $email_ai;

             $logo = s3_public_url('admincss/img/logo.png');



            $subject = $type; 



            $message = "<html class='no-js' lang='en-US'><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><meta name='viewport' content='width=device-width, initial-scale=1.0' /><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><style> body { margin: 0px;padding: 0px;font-family: Arial, Helvetica, sans-serif;} </style></head><body><table style='width:800px; margin-top: 30px; border:1px solid #ccc; font-family: Arial, Helvetica, sans-serif;'align='center'><tr><td style='text-align: center; padding:20px;'><img src='" . $logo . "' /></td></tr><tr><td style='background:#29abe2; color:#ffffff; padding:5px; text-align: center; font-size:20px; font-weight: bold;'> Do My Insurance Email Verification </td></tr><tr><td style='text-align: left; width:100%;'><table style='font-size:14px; text-align:left;width:100%;' cellpadding='5'><tr><td style='width:40%; padding:7px 10px;'>$fnameco</td><td style='width: 10px; text-align: left;'>:</td><td>$fname</td></tr><tr><td style='width:40%; padding:7px 10px;'>Email</td><td style='width: 10px; text-align: left;'>:</td><td>$email_ai</td></tr><tr><td style='wwidth:40%; padding:7px 10px;'>Verification Code</td><td style='width: 10px; text-align: left;'>:</td><td>$code</td></tr></table></td></tr><tr><td style='background:#025f86; color:#fff; font-size:12px; text-align:center; padding:10px 0px;'>&copy; 2018 Do My Insurance. All Rights Reserved.</td></table></body></html>";



            $headers= 'MIME-Version: 1.0' . "\r\n";



            $headers.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";



            $headers.= 'From: <vimbot1@gmail.com>' . "\r\n";



            $headers.= 'Cc: vimbot1@gmail.com' . "\r\n";



            mail($to,$subject,$message,$headers);



            $insurance->save();



            if ($insurance) {



            return response()->json([



                'status'     => 'success',



                 'fname_ai'     => $newopt]);



                } else {



                return response()->json([



                    'status' => 'error']);



            }



        }



    }



    



    public function getquote(Request $request)



    {  



        $data = quote_admin::select('id','email','verfi_code')->where('email',$request->email)->first();



        //$data = quote_admin::select('id','email','verfi_code')->where('verfi_code',$request->code)->first();



        return response()->json($data);  



    }







    public function getquotemember(Request $request)



    {  



        $data = DB::table('customers')->select('id','email','verfi_code')->where('email',$request->email)->first();



        //$data = quote_admin::select('id','email','verfi_code')->where('verfi_code',$request->code)->first();



        return response()->json($data);  



    }



    



    



    public function store(Request $request)



    {



        //echo "<pre>";



        //print_r($_REQUEST);die;



        



        /*$this->validate($request,[



            'residential' => 'required',



            'bond_state' => 'required',



            'type_of_bond' => 'required',



            'amount' => 'required',



            'company_name' => 'required',



            'address' => 'required',



            'city' => 'required',



            'zip' => 'required',



            'state' => 'required',



            'country' => 'required',



            'telephone1' => 'required',  



            'telephone_type1' => 'required',  



            'email' => 'required',



        ]);*/







        $id=$request->id;



        $insurance = quote_admin::find($id);     



        $insurance->insurance_type= $request->insurance_type;



        $insurance->company_name = $request->company_name;



        $insurance->address = $request->address;



        $insurance->city = $request->city;



        $insurance->state = $request->state;



        $insurance->zip = $request->zip;



        $insurance->country= $request->country;



        $insurance->telephone1= $request->telephone1;



        $insurance->telephone2= $request->telephone2;



        $insurance->ext1= $request->ext1;



        $insurance->ext2= $request->ext2;



        $insurance->telephone_type1= $request->telephone_type1;



        $insurance->telephone_type2= $request->telephone_type2;



        



        $insurance->website= $request->website;  



        $insurance->nametype= $request->nametype;



        $insurance->fname= $request->fname;



        $insurance->mname= $request->mname;



        $insurance->lname= $request->lname;



        $insurance->client= $request->client;



        $insurance->cont_telephone_number1= $request->cont_telephone_number1;



        $insurance->cont_telephone_number2= $request->cont_telephone_number2;



        $insurance->cont_telephone_type1= $request->cont_telephone_type1;



        $insurance->cont_telephone_type2= $request->cont_telephone_type2;



        $insurance->cont_telephone_ext1= $request->cont_telephone_ext1;



        $insurance->cont_telephone_ext2= $request->cont_telephone_ext2;



        $insurance->cont_address= $request->cont_address;



        $insurance->cont_city= $request->cont_city;



        $insurance->cont_state= $request->cont_state;



        $insurance->cont_zip= $request->cont_zip;



        $insurance->email= $request->email;



        $insurance->verfi_code= '';



        $insurance->status= 1;



        $insurance->term= $request->term;







        $insurance->residential = $request->residential;



        $insurance->bond_state = $request->bond_state;



        $insurance->type_of_bond = $request->type_of_bond;



        $insurance->amount = $request->amount;



        $insurance->effective_date = $request->effective_date;



        $insurance->obilgee = $request->obilgee;



        $insurance->obilgee_address = $request->obilgee_address;



        $insurance->obilgee_city = $request->obilgee_city;



        $insurance->obilgee_state = $request->obilgee_state;



        $insurance->obilgee_zip = $request->obilgee_zip;







        $bond_state = $request->bond_state;



        $type_of_bond= $request->type_of_bond;



        $obilgee_name= $request->obilgee_name;



        $commission_rate= $request->commission_rate;



        $random= $request->random;



        $insurance->username  = $request->email;



        $insurance->cpassword = $request->password;



        $insurance->password  = bcrypt($request->password);





        // $email = $request->email;



        // $fname = $request->fname.''.$request->mname.''.$request->lname;





        $id=$insurance->update();



        if(!empty($id))



        {



            if(!empty($_POST['fname_ai']) && !empty($_POST['lname_ai']))



            {



                $fnameco='Name';



                $fname = $_POST['fname_ai'].' '.$_POST['lname_ai'];



            }



            else



            {



                $fnameco='Company Name';



                $fname = $_POST['company_name_ai'];    



            }



            $type='DMI Registration ';



            $to = $request->email;



            $password=$request->password;



            $subject = $type; 



            $message = "<html class='no-js' lang='en-US'><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><meta name='viewport' content='width=device-width, initial-scale=1.0' /><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><style> body { margin: 0px;padding: 0px;font-family: Arial, Helvetica, sans-serif;} </style></head><body><table style='width:800px; margin-top: 30px; border:1px solid #ccc; font-family: Arial, Helvetica, sans-serif;'align='center'><tr><td style='text-align: center; padding:20px;'><img src='" . $logo . "' /></td></tr><tr><td style='background:#29abe2; color:#ffffff; padding:5px; text-align: center; font-size:20px; font-weight: bold;'> Do My Insurance Registration </td></tr><tr><td style='text-align: left; width:100%;'><table style='font-size:14px; text-align:left;width:100%;' cellpadding='5'><tr><td style='width:40%; padding:7px 10px;'>$fnameco</td><td style='width: 10px; text-align: left;'>:</td><td>$fname</td></tr><tr><td style='width:40%; padding:7px 10px;'>Email</td><td style='width: 10px; text-align: left;'>:</td><td>$to</td></tr><tr><td style='wwidth:40%; padding:7px 10px;'>Password</td><td style='width: 10px; text-align: left;'>:</td><td>$password</td></tr></table></td></tr><tr><td style='background:#025f86; color:#fff; font-size:12px; text-align:center; padding:10px 0px;'>&copy; 2018 Do My Insurance. All Rights Reserved.</td></table></body></html>";



            $headers= 'MIME-Version: 1.0' . "\r\n";



            $headers.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";



            $headers.= 'From: <vimbot1@gmail.com>' . "\r\n";



            $headers.= 'Cc: vimbot1@gmail.com' . "\r\n";



            mail($to,$subject,$message,$headers);



        }



        else



        {



            return redirect()->back()->with('error','Something is wrong');        



        }



        



        // return redirect()->back()->with('success','Seccessfully Add Insurance Company');



        return redirect('/customerthank')->with('success','Seccessfully Add Insurance Company');        



    }



    



    public function registermember1(Request $request)



    {



        $id=$request->id;



        $customerid=DB::table('customers')->where('businesstype',@$request->businesstype)->orderBy('id','desc')->first();



        if(!empty($customerid->filename))



        {



            if($request->businesstype=='Personal')



            {



                $cuscode=intval(substr($customerid->filename,9))+1;



    	        $cuscode1=str_pad($cuscode,4,'0',STR_PAD_LEFT);



                $cus_id='P'.'-'.$request->country.'-'.$request->cont_state.'-'.$cuscode1;



            }



            else



            {



                $cuscode=intval(substr($customerid->filename,9))+1;



    	        $cuscode1=str_pad($cuscode,5,'0',STR_PAD_LEFT);



                $cus_id='B'.'-'.$request->country.'-'.$request->cont_state.'-'.$cuscode1;



            }



        }



        else



        {



            if($request->businesstype=='Personal')



            {



                $cus_id='P'.'-'.$request->country.'-'.$request->cont_state.'-'.'0001';



            }



            else



            {



                $cus_id='B'.'-'.$request->country.'-'.$request->cont_state.'-'.'00001';



            }



        }



        



       //$customer = new customer;



       $customer= customer::find($id); 



       $customer->filename = @$cus_id;



       $customer->position = @$request->position;



       $customer->company_name = @$request->company_name;



       $customer->business_name = @$request->business_name;



      $customer->businesstype = @$request->businesstype;



      $customer->typename = @$request->nametype;



      $customer->fname = @$request->fname;  



      $customer->mname = @$request->mname;      



      $customer->lname = @$request->lname;



      $customer->frontend_login = '1';

      $customer->new_member = '1';

      $customer->adminstatus = '0';

      $customer->address= @$request->cont_address;



      $customer->country = @$request->country;



      $customer->state = @$request->cont_state;      



      $customer->city = @$request->cont_city; 



      $customer->zip= @$request->cont_zip;



      $customer->telephone1 = @$request->cont_telephone_number1;



      $customer->telephone1type = @$request->cont_telephone_type1;      



      $customer->telephone1ext = @$request->cont_telephone_ext1;



      $customer->telephone2= @$request->cont_telephone_number2;        



      $customer->telephone2type = @$request->cont_telephone_type2;      



      $customer->telephone2ext = @$request->cont_telephone_ext2; 



      $customer->fax = @$request->fax; 



      $customer->email = @$request->email;



      $customer->user_name = @$request->email;



      



      $customer->question1 = @$request->question1;



      $customer->question2 = @$request->question2;



      $customer->question3 = @$request->question3;



      $customer->answer1 = @$request->answer1;



      $customer->answer2 = @$request->answer2;



      $customer->answer3 = @$request->answer3;



      



      $customer->verfi_code='';



      



      //$customer->save();



      $customer->update();



      



      //$id = DB::getPdo()->lastInsertId();



        // if($request->status==0)



        // {



        //     $status = 0;



        // }



        // else 



        // {



            $status = 3;



            $email = @$request->email;



            $cus_id;



            $fname = @$request->fname.' '.$request->mname.' '.$request->lname;



            // $password =  mt_rand(); $password1 =  bcrypt($password);



            $password = @$request->cpassword;



            $password1 =  bcrypt($password);



            



            $user = DB::table('customers')->where('status', '=', $status)->where('id', '=', $id)->first();



            if(empty($user->password))



            {



                $resetdays = @$request->resetdays;



                $resetdate =@$request->resetdate;



                $startdate = date('d-m-Y');



                DB::table('customers')->where('id', @$id)->update(['status'=>@$status,'password'=>@$password1,'newpassword'=>@$password,'resetdays'=>@$resetdays,'resetdate'=>@$resetdate,'startdate'=>@$startdate]);



                $to = $email;



                $subject = "Member Registration"; 



                $message = "<html class='no-js' lang='en-US'><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><meta name='viewport' content='width=device-width, initial-scale=1.0' /><meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><style> body { margin: 0px;padding: 0px;font-family: Arial, Helvetica, sans-serif;} </style></head><body><table style='width:800px; margin-top: 30px; border:1px solid #ccc; font-family: Arial, Helvetica, sans-serif;'align='center'><tr><td style='text-align: center; padding:20px;'><img src='" . $logo . "' /></td></tr><tr><td style='background:#29abe2; color:#ffffff; padding:5px; text-align: center; font-size:20px; font-weight: bold;'> DMI Member </td></tr><tr><td style='text-align: left; width:100%;'><table style='font-size:14px; text-align:left;width:100%;' cellpadding='5'><tr><td style='width:40%; padding:7px 10px;'>Member ID</td><td style='width: 10px; text-align: left;'>:</td><td>$cus_id</td></tr><tr><td style='width:40%; padding:7px 10px;'>Member Name</td><td style='width: 10px; text-align: left;'>:</td><td>$fname</td></tr><tr><td style='width:40%; padding:7px 10px;'>Member Email</td><td style='width: 10px; text-align: left;'>:</td><td>$email</td></tr><tr><td style='wwidth:40%; padding:7px 10px;'>Password</td><td style='width: 10px; text-align: left;'>:</td><td>$password</td></tr><tr><td style='width:40%; padding:7px 10px;;'>Link</td><td style='width: 10px; text-align: left;'>:</td><td><a href='http://domyinsurance.com/customer/login'> Click Here </a></td></tr></table></td></tr><tr><td style='background:#025f86; color:#fff; font-size:12px; text-align:center; padding:10px 0px;'>&copy; 2018 Do My Insurance. All Rights Reserved.</td></table></body></html>";



                $headers= 'MIME-Version: 1.0' . "\r\n";



                $headers.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";



                $headers.= 'From: <vimbot1@gmail.com>' . "\r\n";



                $headers.= 'Cc: vimbot1@gmail.com' . "\r\n";



                mail($to,$subject,$message,$headers);



            }



        //     else



        //     {



        //         $password1= $request->password;



        //     }



        // }



        return redirect('/customerthank')->with('success','Member add Successfully');        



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







    



    public function edit($id)



    {



        //



    }







    public function checkquoteemail(Request $request)



    {



        $data = quote_admin::select('id','email','status')->where('email',$request->email)->first();



        return response()->json($data);



    }







    public function checkmemberemail(Request $request)



    {



        $data = DB::table('customers')->select('id','email','status')->where('email',$request->email)->first();



        return response()->json($data);



    }







    public function checkemailAvailability(Request $request)



    {



        



        $user = DB::table('quote_admin')->where('email', Input::get('email'))->count();



        if($user > 0) {



                $isAvailable = TRUE;



            } else {



                $isAvailable = FALSE;



                



            }        



            echo json_encode(



                    array(



                        'valid' => $isAvailable



                    ));



            



    }



    



    public function getBondsubcat(Request $request)



    {  



        $data = DB::table('productcategories')->where('product_id',$request->id)->where('status',1)->take(100)->get();



        return response()->json($data);  



    }



    



    public function update(Request $request, $id)



    {



        //echo "<pre>";



        //print_r($_REQUEST);die;



        



        /*$this->validate($request,[



            'residential' => 'required',



            'bond_state' => 'required',



            'type_of_bond' => 'required',



            'amount' => 'required',



            'company_name' => 'required',



            'address' => 'required',



            'city' => 'required',



            'zip' => 'required',



            'state' => 'required',



            'country' => 'required',



            'telephone1' => 'required',  



            'telephone_type1' => 'required',  



            'email' => 'required',



        ]);*/







        $insurance = quote_admin::find($id);     



        $insurance->insurance_type= $request->insurance_type;



        $insurance->company_name = $request->company_name;



        $insurance->address = $request->address;



        $insurance->city = $request->city;



        $insurance->state = $request->state;



        $insurance->zip = $request->zip;



        $insurance->country= $request->country;



        $insurance->telephone1= $request->telephone1;



        $insurance->telephone2= $request->telephone2;



        $insurance->ext1= $request->ext1;



        $insurance->ext2= $request->ext2;



        $insurance->telephone_type1= $request->telephone_type1;



        $insurance->telephone_type2= $request->telephone_type2;



        $insurance->website= $request->website;        



        $insurance->fname= $request->fname;



        $insurance->mname= $request->mname;



        $insurance->lname= $request->lname;



        $insurance->client= $request->client;



        $insurance->cont_telephone_number1= $request->cont_telephone_number1;



        $insurance->cont_telephone_number2= $request->cont_telephone_number2;



        $insurance->cont_telephone_type1= $request->cont_telephone_type1;



        $insurance->cont_telephone_type2= $request->cont_telephone_type2;



        $insurance->cont_telephone_ext1= $request->cont_telephone_ext1;



        $insurance->cont_telephone_ext2= $request->cont_telephone_ext2;



        $insurance->cont_address= $request->cont_address;



        $insurance->cont_city= $request->cont_city;



        $insurance->cont_state= $request->cont_state;



        $insurance->cont_zip= $request->cont_zip;



        $insurance->email= $request->email;



        $insurance->term= $request->term;







        $insurance->residential = $request->residential;



        $insurance->bond_state = $request->bond_state;



        $insurance->type_of_bond = $request->type_of_bond;



        $insurance->amount = $request->amount;



        $insurance->effective_date = $request->effective_date;



        $insurance->obilgee = $request->obilgee;



        $insurance->obilgee_address = $request->obilgee_address;



        $insurance->obilgee_city = $request->obilgee_city;



        $insurance->obilgee_state = $request->obilgee_state;



        $insurance->obilgee_zip = $request->obilgee_zip;







        $bond_state = $request->bond_state;



        $type_of_bond= $request->type_of_bond;



        $obilgee_name= $request->obilgee_name;



        $commission_rate= $request->commission_rate;



        $random= $request->random;











        $insurance->username  = $request->username;



        $insurance->cpassword = $request->password;



        $insurance->password  = bcrypt($request->password);







        // $email = $request->email;



        // $fname = $request->fname.''.$request->mname.''.$request->lname;







        $insurance->update();



        return redirect()->back()->with('success','Seccessfully Add Insurance Company');        



    }







    



    public function destroy($id)



    {



        //



    }



    



     public function quotation()



    {



       $industries_list=DB::table('industries_master')->get();



        return view('/quotation',compact('industries_list'));



    }

    public function subcategoryajax(Request $request)

    {

        $category_id = $request['category_id'];

        $record = $request['record'];

        $subcategory = typeofbonds_names::where('typeofbondidname', $category_id)->get();

        $html = '';

        



        foreach ($subcategory as $subdatacategory) {

            // Find the selected value for this subcategory

            $selectedValue = quote_admin::where('type_of_insurance', $subdatacategory->id)->first();



            $selected = ''; // Initialize selected variable

            // Check if the option's value matches the selected value

            if ($subdatacategory->name == $record) {

                $selected = 'selected'; // Set 'selected' attribute

            }

            // Add the option to the HTML string

            $html .= '<option value="'.$subdatacategory->id.'" '.$selected.'>'.$subdatacategory->name.'</option>';

        }



        return $html; // Return the HTML string containing the options

    }





    public function getcompanylogo(Request $request)

    {

      $alldata=$request->all();



      $statecode=DB::Table('state')->where('name',$alldata['id'])->first();

       

      $getalldatacompanye=DB::Table('business_state')->where('statecode',$statecode->code)->get();

      $allcompany=[];

        foreach ($getalldatacompanye as $key => $value) {

            $allcompany[]=$value->insurancecompanyid;

        }

       $getcompany=DB::Table('insurancecompany')->where('homepagedisplay','1')->whereIN('id',$allcompany)->get();

            $data=array();

            foreach($getcompany as $homesservice)

            {

                if(!empty($homesservice->insuranceCompanylogo))

                {

                      

                    $data[]='<div class="col-md-4 col-sm-6 col-xs-12">

                    <div class="insurance-services-tab">

                    <figure class="effect-lily">

                        <img src="'.$homesservice->insuranceCompanylogo.'" alt="'.$homesservice->insuranceCompanylogo.'"/>

                      

                    </figure>

                    </div>

                </div>';

                }

          }



         $flashArr = array('status' => 'success','result' =>$data);

              return $flashArr;

              exit();

    }



    public function getstatusname(Request $request)

    {

      $alldata=$request->all();

      $statecode=DB::Table('state')->where('countrycode',$alldata['id'])->get();

      

            $data=array();

            foreach($statecode as $homesservice)

            {

                $data[]='<option value="'.$homesservice->code.'">'.$homesservice->code.'</option>';

          }



         $flashArr = array('status' => 'success','result' =>$data);

              return $flashArr;

              exit();

    }



}



