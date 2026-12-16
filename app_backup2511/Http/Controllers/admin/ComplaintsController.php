<?php
namespace App\Http\Controllers\admin;
use App\admin\Contact;
use App\admin\Link;
use App\admin\StoreContact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Hash;
use Mail;
class ComplaintsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $complaints =DB::table('temp_complaint')->orderBy('id', 'desc')->first();
        return view('Mohan-BA-Admin.complaint',compact(['complaints']));
    }
     public function DailyCronResponsibility()
     {
         exit('Test');
         $returnValue = DB::table('rules')->update([ 'flag' => '0']);
         
     }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    { 
         $contact = Contact::orderBy('id', 'desc')->first();
         $link = Link::where('post_id','=', $request->id)->get()->first();
         $contact1 = StoreContact::All();
         return view('contacts',compact(['contact','contact1','link']));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
     
     public function store2(Request $request)
     {
        $id=$request->id;
        
        DB::table('temp_complaint')->where('id', $id)->update(['verifycheck' =>'1']);

               return redirect()->back()->with('success','Your message successfully sent, we will contact soon...');
 
      }

      public function getthecode(Request $request)
      {  
        //echo "13";die;
        $seed = str_split('abcdefghijklmnopqrstuvwxyz'
           .'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
                     .'0123456789!@#$%^&*()'); // and any other characters
    shuffle($seed); // probably optional since array_is randomized; this may be redundant
    $rand = '';
    foreach (array_rand($seed, 8) as $k) $rand .= $seed[$k];
    
    $email=$request->email;
    $from_email = 'support@businesssolutionteam.com';
    
    $user = DB::table('temp_complaint')->where('email', $request->email)->count();
 //    if($user > 0) {
 //     $data = 'false';      
 // } 
 // else {
 //               // echo 'true';
 //   $data= $rand;
   //echo $rand;die;
   
   $data = array('email' => $email, 'code' => $rand,'from' => $from_email,'name'=>env('MAIL_FROM_NAME'));       
   \Mail::send('/codeemail', $data, function( $message ) use ($data)
   {
       $message->to($data['email'])->from( $data['from'],$data['name'],$data['email'],$data['code'])->subject('Email Verification Code!');
   });
// }
$datanew = array('email' => $email, 'code' => base64_encode($rand),'from' => $from_email,'name'=>env('MAIL_FROM_NAME'));  
return response()->json($datanew);
}
    public function store(Request $request){
        $recaptcha=$request->g-recaptcha-response;
        if(!empty($recaptcha)){
            $google_url="https://www.google.com/recaptcha/api/siteverify";
            $secret='6Lc8_EQUAAAAAEoSU-PvSUSKjifrOCtT-HRCpSoe';
            $ip=$_SERVER['REMOTE_ADDR'];
            $url=$google_url."?secret=".$secret."&response=".$recaptcha."&remoteip=".$ip;
            $res=$this->getCurlData($url);
            $res= json_decode($res, true);

            $name = $request->name;
            $email = $request->email;
            $subject= $request->subject;
            $detail= $request->detail;
            $ip_address = $request->ip_address;
        
            $returnValue = DB::table('temp_complaint')
            ->insertGetId([ 
               'name' =>$name,
               'email' =>$email,
               'subject' =>$subject,
               'details' =>$detail,
               'ip_address' =>$ip_address                         
            ]);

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
            // check banned email extention -- START
            
            $user = DB::table('banned_emails')->where('email', $request->email)->count();
            if($user==0){
                $data = array('id' => $returnValue,'email' => $request->email, 'name' => $name,'mailsubject' => $subject, 'details' => $detail, 'from' => 'vijay2@businesssolutionteam.com');       
                \Mail::send('compaintsinfo', $data, function( $message) use ($data){
                    $message->to($data['email'])->from($data['id'],$data['from'],$data['name'],$data['details'],$data['mailsubject'])->subject('Welcome!');
                });
                return redirect()->back()->with('success','Please Check Your email and verify data...');
            }else{  
                return redirect()->back()->with('error','Sorry! This email is banned.');
            }
        }else{
            return redirect()->back()->with('error','Please enter your reCAPTCHA.');
        }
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
       $branch  = StoreContact::find($id);
       $branch->verify = 2;
       $branch->update();
       return redirect('consuccess')->with('success','Sent your message successfully');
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
}
