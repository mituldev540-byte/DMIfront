<?php
namespace App\Http\Controllers\customerss;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use DB;
use App\admin\customer;
class EmailAccessController extends Controller
{
    public function __construct()
    {
      $this->middleware('auth:customer');
    }  
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        $emailtelephone = DB::table('email_telephone')->get();

        return view('customers/emailaccess/emailaccess',compact(['emailtelephone']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {  
        
       return view('customers/emailaccess/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $name = $request->name;
        $main_email = $request->main_email;
        $main_telephone = $request->main_telephone;
        $main_fax = $request->main_fax;
        $password = $request->password;
        $address = $request->address;
        $created_at = $request->now;

        $Referance = DB::table('email_telephone')->insert([
            'name' => $name,
            'main_email' => $main_email,
            'main_telephone' => $main_telephone,
            'main_fax' => $main_fax,
            'password' => $password,
            'address' => $address,
            'created_at' => $created_at
        ]);

        return redirect()->route('customers/customersemailaccess')->with('success','Email Access Inserted Successfully');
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
        $emailtelephone = DB::table('email_telephone')->where('id',$id)->first();

        return view('customers.emailaccess.edit',compact(['emailtelephone']));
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
        
        $subject= $request->subject;
        $website= $request->website;
        $telephone= $request->telephone;
        $software= $request->software;
        
        $returnValue = DB::table('howtodos')->where('id', '=', $id)
                ->update([ 
                      'subject' =>$subject,
                      'website' =>$website,
                      'telephone' =>$telephone,
                      'software' =>$software,
                ]);
        
        $noteid = $request->stepid;
        $noteid2 = $request->noteid;
        $photo2 = $request->photos2;
        $adminnotes= $request->step;
        $k=0;
        //$iddd = $position->id;
        $users = DB::table('howtodos_steps')->where('id', '=', $noteid)->first();
       // echo "<pre>";print_r($_POST['photos2']);exit;
        foreach($adminnotes as $notess)
        { 
            if($request->hasFile("photo.$k")) 
            {
               $s3Path = s3_upload($request->file("photo.$k"), 'internal/adminupload');
               $filesname1 = basename($s3Path); 
            } 
            else
            {
                if(isset($_POST['photos2'][$k])!='')
                {
                    $filesname1= $_POST['photos2'][$k]; 
                }
                else
                {
                    $filesname1= '';    
                }
               
            }
            
           $noteid1 = $noteid[$k];
           $note1 =$adminnotes[$k];
           $noteid3 =$noteid2[$k];
           $img=$filesname1;
           $k++;
            if(empty($noteid1))
            {
                    $insert2 = DB::table('howtodos_steps')->insert([
                        'steps'      => $note1,
                        'howtodo_id' => $iddd,
                        'noteid'     => $noteid3,
                        'photo'      => $img,
                    ]);
                
            }
            else
            {
                $returnValue = DB::table('howtodos_steps')->where('id', '=', $noteid1)
                ->update([ 
                       'steps' => $note1,
                       'howtodo_id' =>$id,
                       'noteid' =>$noteid3,
                       'photo' =>$img,
                ]);    
        //$users = DB::table('howtodos_steps')->where('steps','')->delete();
            }
        }
        
        //$position->update();
       // return back()->with('success','Success fully update How To Do'); 
        return redirect()->back()->with('success','Success fully update How To Do');   

    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //Howtodo::where('id',$id)->delete();
        DB::table('email_telephone')->where('id', '=',$id)->delete();
        return redirect()->route('customers/customersemailaccess')->with('success','Success fully Deleted Email Access'); 
    }
}
