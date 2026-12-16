<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\employees\Fscemployee;
use Illuminate\Http\Request;
use App\Models\Position;
use App\Models\Branch;
use App\Models\Rules;
use App\User;
use View;
use Validator;
use Redirect;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Hash;
use App\Models\Super;
use App\Models\Schedule;
use App\Models\Msg;
use App\Models\Task;
use Illuminate\Support\Facades\Input;
use App\Front\ApplyEmployment;
use Illuminate\Support\Facades\File;
use App\Models\Category;
use App\Models\Product;
use App\Models\Utilities;
use App\Models\Other_businesstype;
use App\Models\InsuranceCompany;
use App\Models\Relatednames;
use App\Models\Accountcode;
use App\Models\Notesrelated;
use App\Models\admin_profession;
use App\Models\Teams;
class VendorController extends Controller
{
    public function __construct()
    {
       // $this->middleware('auth:admin');
    }
    public function index(Request $request)
    {
        $position = Position::All();
        $category = Category::orderby('business_cat_name', 'asc')->get();
        $employee = DB::table('employees')->select('employees.*', 'utilities.id as uid', 'utilities.utilitiesname as uname', 'insurance_companies.id as iid', 'insurance_companies.insurance_company as iname')
            ->leftJoin('utilities', function ($join) {
                $join->on('utilities.id', '=', 'employees.utilitiesname');
            })
            ->leftJoin('insurance_companies', function ($join) {
                $join->on('insurance_companies.id', '=', 'employees.insurance_company');
            })
            ->where('employees.type', '=', 'Vendor')->orderBy('employees.vendordate', 'desc')->get();
        return view('/Mohan-BA-Admin/vendor/vendor', compact(['employee', 'position', 'category']));
    }
    public function relatednames()
    {
        $newopt = Input::get('newopt');
        $sign = Input::get('sign');
        if (DB::table('relatednames')->where('relatednames', '=', $newopt)->exists()) {
        } else {
            $relatednames = new Relatednames;
            $relatednames->relatednames = $newopt;
            $relatednames->save();
            $id = $relatednames->id;
            if ($relatednames) {
                return response()->json([
                    'status' => 'success',
                    'id'=>$id,
                    'newopt' => $newopt]);
            } else {
                return response()->json([
                    'status' => 'error']);
            }
        }
    }
    public function profession(Request $request){
        $profession = $request->input('profession_name');
    $profession_period = $request->input('profession_period');
    $profession_type = $request->input('profession_type');
        if(DB::table('admin_profession')->where('name', '=', $profession)->exists()){
            return response()->json([
                    'status' => 'Message',
                    'Msg'=>'Name is exists, Please try again']);
        }else{
            $profession_ = new admin_profession;
            $profession_->name = $profession;
            $profession_->profession_type = $profession_type;
            $profession_->profession_period = $profession_period;
            $profession_->created_at = now();
            $profession_->save();
            $lastId = $profession_->id;
            if($profession_){
                return response()->json([
                    'status' => 'success',
                    'id'=>$lastId,
                    'name' => $profession,
                    'profession_type' => $profession_type,
                    'profession_period' => $profession_period  
                ]);
            }else{
                return response()->json([
                    'status' => 'error']);
            }
        }
    }
    public function professionDelete(Request $request){
        $id=$request->input('id');
        $student = DB::table('admin_profession')->where('id', $id)->delete();
        if($student){
           $data = array();
            $remove = DB::table('admin_profession')->get();
            foreach($remove as $rm){
               $data[] =[
                    'status' => 'success',
                    'id'=>$rm->id,
                    'name' => $rm->name
                ];
            }
        }
        return json_encode($data);
    }
    public function notesrelateds()
    {
        $newopt2 = Input::get('newopt2');
        if (DB::table('notesrelateds')->where('notesrelated', '=', $newopt2)->exists()) {
        } else {
            $notesrelated = new Notesrelated;
            $notesrelated->notesrelated = $newopt2;
            $notesrelated->save();
            $id = $notesrelated->id;
            if ($notesrelated) {
                return response()->json([
                    'status' => 'success',
                    'id'=>$id,
                    'newopt2' => $newopt2]);
            } else {
                return response()->json([
                    'status' => 'error']);
            }
        }
    }
    public function create()
    {
        $category = Category::orderby('business_cat_name', 'asc')->get();
        $products1 = DB::table('products')->orderby('productname', 'asc')->get();
        $positions1 = DB::table('positions')->orderby('position', 'asc')->get();
        $accountcode = Accountcode::orderby('accountcode', 'asc')->get();
        $utilities = DB::table('utilities')->orderby('utilitiesname', 'asc')->get();
        $insurance = DB::table('insurance_companies')->orderby('insurance_company', 'asc')->get();
        $businesstypes = DB::table('other_businesstypes')->orderby('businesstype', 'asc')->get();

        $countriesmaster = DB::table('countriesmaster')->orWhereIn('id', [101,233])->orderBy('iso3','ASC')->get();
     $statedata = DB::table('statesmaster')->select('state_code as state','id')->where('country_id',233)->orderBy('state_code','ASC')->take(1000)->get();


        return view('/Mohan-BA-Admin/vendor/create', compact(['businesstypes', 'insurance', 'utilities', 'positions1', 'category', 'products1', 'accountcode','countriesmaster','statedata']));
    }
    public function store(Request $request)
    { 
      
        $employee = new Employee;
        $c = $request->productid;
        if (empty($c)) {
            $List = '';
        } else {
            $List = implode(', ', $c);
        }
        $posc = $request->positions;
        if (empty($posc)) {
            $poscList = '';
        } else {
            $poscList = implode(', ', $posc);
        }
        if ($request->entity == 'Business') {
            $c1 = $request->business_catagory_name;
            if (empty($c1)) {
                $List1 = '';
            } else {
                $List1 = implode(', ', $c1);
            }
            $employee->business_catagory_name = isset($List1) ? $List1 : "";
        } else {
            if ($request->categorys == 'Utility') {
                $c2 = $request->utilitiesname;
                if (empty($c2)) {
                    $List2 = '';
                } else {
                    $List2 = $request->utilitiesname;
                }
                $employee->utilitiesname = isset($List2) ? $List2 : "";
            } else {
                $c3 = $request->insurance_company;
                if (empty($c3)) {
                    $List2i = '';
                } else {
                    $List2i = $request->insurance_company;
                }
                $employee->insurance_company = isset($List2i) ? $List2i : "";
            }
            $employee->categorys = $request->categorys;
        }
       
        $employee->billingtoo123 = isset($request->billingtoo123) ? $request->billingtoo123 : "";
        $employee->billingtoo = isset($request->billingtoo) ? $request->billingtoo : "";
        $employee->emailbli2 = isset($request->emailbli2) ? $request->emailbli2 : "";
        $employee->entity = isset($request->entity) ? $request->entity : "";

        $employee->positions = isset($poscList) ? $poscList : "";
         $employee->employee_id = $request->employee_id;
        $employee->product = isset($List) ? $List : "";
        $employee->vendorid = Auth::user()->fname . ' ' . Auth::user()->mname . ' ' . Auth::user()->lname;
        $employee->type = 'Vendor';
        $employee->vendortype = 'Admin';

        $employee->business_catagory_name = isset($List1) ? $List1 : "";
        $employee->business_name = isset($request->business_name) ? $request->business_name : "";
        $employee->howtoshow = isset($request->howtoshow) ? $request->howtoshow : "";
        $employee->countryId = isset($request->countryId) ? $request->countryId : "";
        $employee->typeofservice = isset($request->typeofservice) ? $request->typeofservice : "";
        $employee->typeofproduct = isset($request->typeofproduct) ? $request->typeofproduct : "";
        $employee->typeofbusiness = isset($request->typeofbusiness) ? $request->typeofbusiness : "";
        $employee->address1 = isset($request->address) ? $request->address : "";
        $employee->address2 = isset($request->address1) ? $request->address1 : "";
        $employee->city = isset($request->city) ? $request->city : "";
        $employee->stateId = isset($request->stateId) ? $request->stateId : "";
        $employee->zip = isset($request->zip) ? $request->zip : "";
        $employee->telephone1 = isset($request->telephone) ? $request->telephone : "";
        $employee->telephone_type1 = isset($request->telephone_type1) ? $request->telephone_type1 : "";
        $employee->ext1 = isset($request->ext1) ? $request->ext1 : "";
        $employee->telephone_type2 = isset($request->motelephoneile1) ? $request->motelephoneile1 : "";
        $employee->telephoneNo2Type = isset($request->telephoneNo2Type) ? $request->telephoneNo2Type : "";
        $employee->ext2 = isset($request->ext2) ? $request->ext2 : "";
        $employee->email = isset($request->email) ? $request->email : "";
        $employee->fax = isset($request->business_fax) ? $request->business_fax : "";
        $employee->company_website = isset($request->company_website) ? $request->company_website : "";
        $employee->check = isset($request->status) ? $request->status : "";
        $employee->accountcode = isset($request->accountcode) ? $request->accountcode : "";
        $employee->account_name = isset($request->account_name) ? $request->account_name : "";
        $employee->account_belongs_to = isset($request->account_belongs_to) ? $request->account_belongs_to : "";
        $employee->notes = isset($request->note) ? $request->note : "";
      $employee->billingtoo123 = isset($request->billingtoo123) ? $request->billingtoo123 : "";
          $employee->vendordate = date('Y-m-d H:i:s');
        $employee->save();
       $basicinfo= $employee->id;

        DB::table('bank_lender_contact_userinfos')->insertGetId([ 
            'b_v_o_id'=> $basicinfo,
            'contact_type'=> "Vendor",
            'title'   =>   $request->contact_title,
            'contact_nametype'   =>   $request->contact_nametype,
            'contact_first_name'   =>   $request->contact_first_name,
            'contact_middle_name'   =>   $request->contact_middle_name,
            'contact_last_name'   =>   $request->contact_last_name,
            'contact_address'   =>   $request->contact_address,
            'contact_address1'   =>   $request->contact_address1,
            'contact_city'   =>   $request->contact_city,
            'contact_state'   =>   $request->contact_state,
            'contact_zip'   =>   $request->contact_zip,
            'contact_telno1'   =>   isset($request->contact_telno1) ? $request->contact_telno1 : "",
            'contact_telephoneNo1Type' => isset($request->contact_telephoneNo1Type) ? $request->contact_telephoneNo1Type : "",
             'contact_ext1' => isset($request->contact_ext1) ? $request->contact_ext1 : "",
            
            'contact_telno2'   =>    isset($request->contact_telno2) ? $request->contact_telno2 : "",
            'contact_telephoneNo2Type' => isset($request->contact_telephoneNo2Type) ? $request->contact_telephoneNo2Type : "",
           
            'contact_ext2' => isset($request->contact_ext2) ? $request->contact_ext2 : "",
            'contact_fax' => isset($request->contact_fax_1) ? $request->contact_fax_1 : "",
            'contact_email'   =>   $request->contact_email,
            'is_primary'=>1
        ]);
        return redirect('/Ganesh-Admin/residentialLendor?tab=tab4primary')->with('success', 'Vendor Add Successfully');
    }
    public function servicedel2(Request $request)
    {
        $users = DB::table('clientservices')->where('id', '=', $request->input('id'))->delete();
        if ($users) {
            echo 'Data Deleted';
        }
    }
    public function servicedel3(Request $request)
    {
        $users = DB::table('clientservicetitles')->where('id', '=', $request->input('id'))->delete();
        if ($users) {
            echo 'Data Deleted';
        }
    }
    public function show($id)
    {
        $common = DB::table('bank_lender_contact_userinfos')->where('id', $id)->get();
        return View::make('/Mohan-BA-Admin.vendor.vendor', compact(['common']));
    }
    public function edit($id)
    {
        $emp = Employee::where('id', $id)->first();
        $category = Category::All();
        $positions1 = DB::table('positions')->orderby('position', 'asc')->get();
        $products1 = DB::table('products')->orderby('productname', 'asc')->get();
        $newclient = Employee::where('id', $id)->update(['newemp' => 2]);
        $accountcode = Accountcode::orderby('accountcode', 'asc')->get();
        $insurance = DB::table('insurance_companies')->orderby('insurance_company', 'asc')->get();
        $businesstypes = DB::table('other_businesstypes')->orderby('businesstype', 'asc')->get();
        /* $conversation = DB::table('conversation_sheet as t1')->select('t1.*', 't2.id as ids', 't2.relatednames')
            ->Join('relatednames as t2', function ($join) {
                $join->on('t2.id', '=', 't1.conrelatedname');
            })
            ->where('t1.vendorid', '=', $id)
            ->get(); */
            $conversation = DB::table('conversation_sheet')->where('type_user' , 'Vendor')->get();
        $listclient = DB::table('commonregisters')->where('first_name', '!=', '')->where('last_name', '!=', '')->orderBy('first_name', 'ASC')->get();
        // $listvendoe = DB::table('employees')->where('type', 'Vendor')->where('firstName', '!=', '')->where('lastName', '!=', '')->orderBy('firstName', 'ASC')->get();
           $listvendoe = DB::table('employees')->where('type', 'Vendor')->orderBy('business_name', 'ASC')->get();
        $listemployeeuser = DB::table('employees')->where('type', 'employee')->where('firstName_1', '!=', '')->where('lastName_1', '!=', '')->orderBy('firstName_1', 'ASC')->get();
        $relatedNames  = DB::table('relatednames')->get();
        $utilities = DB::table('utilities')->orderby('utilitiesname', 'asc')->get();
        $notesdata = DB::table('notes_sheet as t1')->select('t1.*', 't2.id as ids', 't2.notesrelated')
            ->Join('notesrelateds as t2', function ($join) {
                $join->on('t2.id', '=', 't1.noterelated');
            })
            ->where('t1.notevendorid', '=', $id)
            ->get();
        $NotesNames = DB::table('notesrelateds')->get();
          $contact_info= DB::table('bank_lender_contact_userinfos')->where('b_v_o_id','=',$id)->where('contact_type','=',"Vendor")->get();
           //233->USA ,101->India
  $statedata = DB::table('statesmaster')->select('state_code as state','id')->where('country_id',233)->orderBy('state_code','ASC')->take(1000)->get();
  $countriesmaster = DB::table('countriesmaster')->orWhereIn('id', [101,233])->orderBy('iso3','ASC')->get();


  $temporary_note = DB::table('notes_sheet as t1')->select('t1.*', 't2.id as ids', 't2.notesrelated')
  ->Join('notesrelateds as t2', function ($join) {
    $join->on('t2.id', '=', 't1.noterelated');
})
  ->where('t1.notevendorid', '=', $id)->where('t1.notesrelatedcat','=','Temporary Note')
  ->get();


  $permenant_note = DB::table('notes_sheet as t1')->select('t1.*', 't2.id as ids', 't2.notesrelated')
  ->Join('notesrelateds as t2', function ($join) {
    $join->on('t2.id', '=', 't1.noterelated');
})
  ->where('t1.notevendorid', '=', $id)->where('t1.notesrelatedcat','=','Permenant Note')
  ->get();


        return view('/Mohan-BA-Admin.vendor.edit', compact(['businesstypes', 'insurance', 'utilities', 'notesdata', 'NotesNames', 'listclient', 'listvendoe', 'listemployeeuser', 'conversation', 'positions1', 'emp', 'category', 'products1', 'accountcode','contact_info','statedata','countriesmaster','temporary_note','permenant_note','relatedNames']));
    }


     public function update(Request $request, $id)
    {
      
        $employee = Employee::find($id);
        $c = $request->productid;
        if (empty($c)) {
            $List = '';
        } else {
            $List = implode(', ', $c);
        }
        $posc = $request->positions;
        if (empty($posc)) {
            $poscList = '';
        } else {
            $poscList = implode(', ', $posc);
        }
        if ($request->entity == 'Business') {
            $c1 = $request->business_catagory_name;
            if (empty($c1)) {
                $List1 = '';
            } else {
                $List1 = implode(', ', $c1);
            }
            $employee->business_catagory_name = isset($List1) ? $List1 : "";
        } else {
            if ($request->categorys == 'Utility') {
                $c2 = $request->utilitiesname;
                if (empty($c2)) {
                    $List2 = '';
                } else {
                    $List2 = $request->utilitiesname;
                }
                $employee->utilitiesname = isset($List2) ? $List2 : "";
            } else {
                $c3 = $request->insurance_company;
                if (empty($c3)) {
                    $List2i = '';
                } else {
                    $List2i = $request->insurance_company;
                }
                $employee->insurance_company = isset($List2i) ? $List2i : "";
            }
            $employee->categorys = $request->categorys;
        }
        $employee->employee_id = $request->employee_id;
        $employee->product = isset($List) ? $List : "";
        $employee->vendorid = Auth::user()->fname . ' ' . Auth::user()->mname . ' ' . Auth::user()->lname;
        $employee->type = 'Vendor';

        $employee->vendortype = 'Admin';

        $employee->entity = isset($request->entity) ? $request->entity : "";

        $employee->business_catagory_name = isset($List1) ? $List1 : "";

        $employee->business_name = isset($request->business_name) ? $request->business_name : "";

        $employee->howtoshow = isset($request->howtoshow) ? $request->howtoshow : "";

        $employee->countryId = isset($request->countryId) ? $request->countryId : "";

        $employee->address1 = isset($request->address) ? $request->address : "";

        $employee->address2 = isset($request->address1) ? $request->address1 : "";

        $employee->city = isset($request->city) ? $request->city : "";

        $employee->stateId = isset($request->stateId) ? $request->stateId : "";

        $employee->zip = isset($request->zip) ? $request->zip : "";

        $employee->telephone1 = isset($request->telephone) ? $request->telephone : "";

        $employee->telephone_type2 = isset($request->motelephoneile1) ? $request->motelephoneile1 : "";

        $employee->telephone_type1 = isset($request->telephone_type1) ? $request->telephone_type1 : "";
        $employee->telephoneNo2Type = isset($request->telephoneNo2Type) ? $request->telephoneNo2Type : "";

        $employee->ext1 = isset($request->ext1) ? $request->ext1 : "";

        $employee->ext2 = isset($request->ext2) ? $request->ext2 : "";

        $employee->email = isset($request->email) ? $request->email : "";

        $employee->fax = isset($request->business_fax) ? $request->business_fax : "";

        $employee->company_website = isset($request->company_website) ? $request->company_website : "";

        $employee->check = isset($request->status) ? $request->status : "";

        $employee->accountcode = isset($request->accountcode) ? $request->accountcode : "";

        $employee->account_name = isset($request->account_name) ? $request->account_name : "";

        $employee->account_belongs_to = isset($request->account_belongs_to) ? $request->account_belongs_to : "";

        $employee->notes = isset($request->note) ? $request->note : "";

        $employee->vendordate = date('Y-m-d H:i:s');

        $employee->efax = isset($request->contact_fax_1) ? $request->contact_fax_1 : "";
      
        $employee->positions = isset($poscList) ? $poscList : "";
          
        $employee->update();
        return redirect(('Ganesh-Admin/residentialLendor?tab=tab4primary'))->with('success', 'Vendor Information Update Successfully');
    }
    public function updatecoversation(Request $request)
    {
        $this->validate($request, [
            'type_user' => 'required',
            'conrelatedname' => 'required',
        ]);
        $CovID = $request->CovID;
        $date = $request->date;
        $day = $request->day;
        $time = $request->time;
        $type_user = $request->type_user;
        if ($request->clientid != '') {
            $clientid = $request->clientid;
        } else {
            $clientid = '';
        }
        if ($request->employeeuserid != '') {
            $employeeuserid = $request->employeeuserid;
        } else {
            $employeeuserid = '';
        }
        if ($request->vendorid != '') {
            $vendorid = $request->vendorid;
        } else {
            $vendorid = '';
        }
        if ($request->otherid != '') {
            $otherid = $request->otherid;
        } else {
            $otherid = '';
        }
        $conrelatedname = $request->conrelatedname;
        $condescription = $request->condescription;
        $connotes = $request->connotes;
        $returnValue = DB::table('conversation_sheet')->where('id', $CovID)
            ->update([
                'creattiondate' => $date,
                'day' => $day,
                'time' => $time,
                'type_user' => $type_user,
                'clientid' => $clientid,
                'employeeuserid' => $employeeuserid,
                'vendorid' => $vendorid,
                'otherid' => $otherid,
                'conrelatedname' => $conrelatedname,
                'condescription' => $condescription,
                'connotes' => $connotes,
            ]);
        return redirect()->back()->with('success', 'Record Updated Successfully');
    }
    public function updatenotes(Request $request)
    {
        $this->validate($request, [
            'notetype_user' => 'required',
            'notesrelatedcat' => 'required',
        ]);
        $NoteID = $request->NoteID;
        $notedate = $request->notedate;
        $noteday = $request->noteday;
        $notetime = $request->notetime;
        $notetype_user = $request->notetype_user;
        if ($request->noteclientid != '') {
            $noteclientid = $request->noteclientid;
        } else {
            $noteclientid = '';
        }
        if ($request->noteemployeeuserid != '') {
            $noteemployeeuserid = $request->noteemployeeuserid;
        } else {
            $noteemployeeuserid = '';
        }
        if ($request->notevendorid != '') {
            $notevendorid = $request->notevendorid;
        } else {
            $notevendorid = '';
        }
        if ($request->noteotherid != '') {
            $noteotherid = $request->noteotherid;
        } else {
            $noteotherid = '';
        }
        $notesrelatedcat = $request->notesrelatedcat;
        $notes = $request->notes;
        $returnValue = DB::table('notes_sheet')->where('id', $NoteID)
            ->update([
                'creattiondate' => $notedate,
                'noteday' => $noteday,
                'notetime' => $notetime,
                'notetype_user' => $notetype_user,
                'noteclientid' => $noteclientid,
                'noteemployeeuserid' => $noteemployeeuserid,
                'notevendorid' => $notevendorid,
                'noteotherid' => $noteotherid,
                'notesrelatedcat' => $notesrelatedcat,
                'notes' => $notes,
            ]);
        return redirect()->back()->with('success', 'Record Updated Successfully');
    }
   
    public function getcategory(Request $request)
    {
        $data = Category::select('business_cat_name', 'id')->where('bussiness_name', $request->id)->take(1000)->get();
        return response()->json($data);
    }
    public function locked2(Request $request)
    {
        $lock = $request->id;
        $cid = $request->clientid;
        $data = DB::table('clientservices')->where('id', $cid)->update(['locked' => $lock]);
        return response()->json($data);
    }
    public function getcategory_1(Request $request)
    {
        $data = Category::select('business_cat_name', 'id', 'business_cat_image')->where('id', $request->id)->take(1000)->get();
        return response()->json($data);
    }
    public function getcategory1(Request $request)
    {
        $data = Business::select('bussiness_name', 'id', 'bussiness_image_name', 'newimage')->where('id', $request->id)->take(1000)->get();
        return response()->json($data);
    }
    public function getcategory1m(Request $request)
    {
        $data = BusinessBrand::select('business_brand_name', 'id')->where('business_cat_id', $request->id)->take(1000)->get();
        return response()->json($data);
    }
    public function getcategoryimage(Request $request)
    {
        $data = BusinessBrand::select('business_brand_name', 'id', 'business_brand_image')->where('id', $request->id)->take(1000)->get();
        return response()->json($data);
    }
    public function getcategory1mm(Request $request)
    {
        $data = Categorybusiness::select('business_brand_category_name', 'id')->where('business_brand_id', $request->id)->take(100)->get();
        return response()->json($data);
    }
    public function business_brand_category_name(Request $request)
    {
        $data = Categorybusiness::select('business_brand_category_name', 'id', 'business_brand_category_image')->where('id', $request->id)->take(100)->get();
        return response()->json($data);
    }
    public function Accountcode1(Request $request)
    {
        $data = Accountcode::select('accountcode', 'id', 'account_name', 'account_belongs_to')->where('accountcode', $request->id)->take(100)->get();
        return response()->json($data);
    }
    public function salestax1(Request $request)
    {
        if ($request->typeofservice == '3') {
            $data = DB::table('taxationservice')->select('regularprice1', 'id', 'comboprice1')->where('currency', $request->currency)->where('typeofservice', $request->typeofservice)->where('period', $request->serviceperiod)->where('title', $request->id)->take(100)->get();
        } else {
            $data = DB::table('prices')->select('regularprice', 'id', 'comboprice', 'serviceincludes')->where('currency', $request->currency)->where('typeofservice', $request->id)->where('period', $request->serviceperiod)->take(100)->get();
        }
        return response()->json($data);
    }
    public function deletecon(Request $request)
    {
        $users = DB::table('contact_userinfos')->where('id', '=', $request->input('id'))->delete();
        if ($users) {
            echo 'Data Deleted';
        }
    }
    public function notedelete($id)
    {
        DB::table('notes')->where('id', '=', $id)->delete();
        return redirect('/Ganesh-Admin/residentialLendor?tab=tab4primary')->with('error', 'Your Record Deleted Successfully');;
    }
    public function locksdelete($id)
    {
        DB::table('clientservices')->where('id', '=', $id)->delete();
        return redirect('/Ganesh-Admin/residentialLendor?tab=tab4primary')->with('error', 'Your Record Deleted Successfully');;
    }
    public function destroy($id)
    {
        Employee::where('id', $id)->delete();
        return redirect('/Ganesh-Admin/residentialLendor?tab=tab4primary')->with('error', 'Your Record Deleted Successfully');
    }
    public function productss()
    {
        $newopt = Input::get('newoptp');
        if (DB::table('products')->where('productname', '=', $newopt)->exists()) {
        } else {
            $position = new Product;
            $position->productname = $newopt;
            $position->save();
            if ($position) {
                return response()->json([
                    'status' => 'success',
                    'newopt' => $newopt]);
            } else {
                return response()->json([
                    'status' => 'error']);
            }
        }
    }
    public function utilitiess()
    {
        $newopt = Input::get('newopt');
        if (DB::table('utilities')->where('utilitiesname', '=', $newopt)->exists()) {
        } else {
            $position = new Utilities;
            $position->utilitiesname = $newopt;
            $position->save();
            if ($position) {
                return response()->json([
                    'utilitiesname' => 'success',
                    'newopt' => $newopt]);
            } else {
                return response()->json([
                    'utilitiesname' => 'error']);
            }
        }
    }
    public function otherbusinesss()
    {
        $newopt = Input::get('newopt');
        if (DB::table('other_businesstypes')->where('businesstype', '=', $newopt)->exists()) {
        } else {
            $position = new Other_businesstype;
            $position->businesstype = $newopt;
            $position->save();
            if ($position) {
                return response()->json([
                    'businesstype' => 'success',
                    'newopt' => $newopt]);
            } else {
                return response()->json([
                    'businesstype' => 'error']);
            }
        }
    }
    public function insurances()
    {
        $newopt = Input::get('newopti');
        if (DB::table('insurance_companies')->where('insurance_company', '=', $newopt)->exists()) {
        } else {
            $position = new InsuranceCompany;
            $position->insurance_company = $newopt;
            $position->save();
            if ($position) {
                return response()->json([
                    'insurance_name' => 'success',
                    'newopt' => $newopt]);
            } else {
                return response()->json([
                    'insurance_name' => 'error']);
            }
        }
    }
    public function teams(Request $request)
    {
        $alldata=$request->all();
        $newopt = $alldata['newopt'];
        if (DB::table('teams')->where('team', '=', $newopt)->exists()) {
        } else {
            $position = new Teams;
            $position->team = $newopt;
            $position->save();
            if ($position) {
                return response()->json([
                    'status' => 'success',
                    'newopt' => $newopt]);
            } else {
                return response()->json([
                    'status' => 'error']);
            }
        }
    }
    public function positions()
    {
        $newopt = Input::get('newopt');
        $sign = Input::get('sign');
        if (DB::table('positions')->where('position', '=', $newopt)->exists()) {
        } else {
            $position = new Position;
            $position->position = $newopt;
            $position->save();
            if ($position) {
                return response()->json([
                    'status' => 'success',
                    'newopt' => $newopt]);
            } else {
                return response()->json([
                    'status' => 'error']);
            }
        }
    }
    public function removeutilitiess(Request $request)
    {
        $student = Utilities::find($request->input('id'));
        if ($student->delete()) {
            echo 'Data Deleted';
        }
    }
    public function removebusinesss(Request $request)
    {
        $student = Other_businesstype::find($request->input('id'));
        if ($student->delete()) {
            echo 'Data Deleted';
        }
    }
    public function removeinsurances(Request $request)
    {
        $student = InsuranceCompany::find($request->input('id'));
        if ($student->delete()) {
            echo 'Data Deleted';
        }
    }
    public function removeproducts(Request $request)
    {
        $student = Product::find($request->input('id'));
        if ($student->delete()) {
            echo 'Data Deleted';
        }
    }
    public function removeteams(Request $request)
    {
        $student = Teams::find($request->input('id'));
        if ($student->delete()) {
            echo 'Data Deleted';
        }
    }
    public function removepositions(Request $request)
    {
        $student = Position::find($request->input('id'));
        if ($student->delete()) {
            echo 'Data Deleted';
        }
    }
     public function vendor_licenseno_duplication(Request $request)
{
  $data = DB::table('employees')->where('howtoshow', $request->howroshow)->where('categorys','=',$request->categorys2)->where('type','=','Vendor')->count();
return response()->json($data);  
}



 public function getcontactdata(Request $request)
    {
        $validated = $request->validate([
            'id'   => 'required|integer',
            'stid' => 'nullable|integer',
        ]);

        $id = $validated['id'];
        $stid = $validated['stid'] ?? null;
        if($stid==1)
        {
          $data = DB::table('bank_lender_contact_userinfos')->select(
            'id as id','contact_nametype','contact_first_name','contact_middle_name',
            'contact_last_name','contact_address','contact_address1','contact_city',
            'contact_state','contact_zip','contact_telno1','contact_telno2','contact_email','title','same_as_b_address','same_as_b_telephone','same_as_b_email')
          ->where('id','=',$id)->where('contact_type','=','Vendor')->first();
        }
        else
        {
         $data = DB::table('bank_lender_contact_userinfos')->select(
            'id as id','contact_nametype','contact_first_name','contact_middle_name',
            'contact_last_name','contact_address','contact_address1','contact_city',
            'contact_state','contact_zip','contact_telno1','contact_telno2','contact_email','title','same_as_b_address','same_as_b_telephone','same_as_b_email')
         ->where('id','=',$id)->where('contact_type','=','Vendor')->first();
       }
       return response()->json($data);
   }

   public function addvendortype(Request $request)
    { 
        // Insert the record into the database
        $businessType = $request->input('businessType');
        $type = "Vendor";
         DB::table('typeofbusiness')->insert([
        'businessType' => $businessType,
        'type' => $type // Include the 'type' value
         ]);

        // Respond with a JSON indicating success
        return response()->json(['status' => 'success']);
    }
    public function updatevendortype(Request $request)
    {
        $businesstypeId = $request->input('businesstypeId');
        $updatedBusinesstype = $request->input('updatedBusinesstype');

        // Update the record in the database
        $affected = DB::table('typeofbusiness')
                    ->where('id', $businesstypeId)
                    ->update(['businessType' => $updatedBusinesstype]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    public function deletevendortype(Request $request)
    {
        $BusinesstypeId = $request->input('BusinesstypeId');
        $deleted = DB::table('typeofbusiness')->where('id', $BusinesstypeId)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    public function addvendorstype(Request $request)
    { 
        // Insert the record into the database
        $businessType = $request->input('businessType');
        $type = "Vendors";
         DB::table('typeofbusiness')->insert([
        'businessType' => $businessType,
        'type' => $type // Include the 'type' value
         ]);
        
         return response()->json(['status' => 'success']);
    }
    public function updatevendorstype(Request $request)
    {
        $businesstypeId = $request->input('businesstypeId');
        $updatedBusinesstype = $request->input('updatedBusinesstype');

        // Update the record in the database
        $affected = DB::table('typeofbusiness')
                    ->where('id', $businesstypeId)
                    ->update(['businessType' => $updatedBusinesstype]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
    public function deletevendorstype(Request $request)
    {
        $BusinesstypeId = $request->input('BusinesstypeId');

        // Delete the record from the database
        $deleted = DB::table('typeofbusiness')->where('id', $BusinesstypeId)->delete();

        if ($deleted) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function updateprofession(Request $request)
    {
        $professionid = $request->input('professionid');
        $professionname = $request->input('professionname');
        $profession_types = $request->input('profession_types');
        $professionperiod = $request->input('professionperiod');

        // Update the record in the database
        $affected = DB::table('admin_profession')
                    ->where('id', $professionid)
                    ->update(['name' => $professionname,
                              'profession_type' => $profession_types,
                              'profession_period' => $professionperiod
                              ]);

        if ($affected) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function addcoversationsheet(Request $request)
    {
        /* dd($request->all());
        exit(); */
        $requestData = $request->all();
        $date=$request->date;
        $day=$request->day;
        $time=$request->time;
        $type_user=$request->type_user_add ?? $request->type_user;

        if($request->bankid!='')
        {
            $bankid=$request->bankid;    
        }
        else
        {
            $bankid = null;
        }

        $conrelatedname=$request->conrelatedname;
        $condescription=$request->condescription;
        $connotes=$request->connotes;
        
        $returnValue = DB::table('conversation_sheet')
        ->insert([ 
                   'creattiondate' => date('Y-m-d',strtotime($date)),
                   'day' => $day,
                   'time' =>$time,
                   'type_user' =>$type_user,
                   'employeeuserid' => $employeeuserid ?? null,
                   'insurancecompanyid' =>$insurancecompanyid ?? null,
                   'customerid' =>$customerid ?? null, 
                   'agentbrokerid' =>$agentbrokerid ?? null,
                   'conrelatedname' =>$conrelatedname,
                   'condescription' =>$condescription,
                   'connotes' =>$connotes,
                   'bankid' =>$bankid,
            ]);    
            
            if($type_user == 'Bank')
        {
            $redirect_link = 'Ganesh-Admin/vendor/'.$requestData['bankid'].'/edit?tab=conv_sheet_tab&active=1';
               
        }   

        return redirect($redirect_link)->with('success', 'Conversation sheet Added Successfully');
    }


    public function accountcodedetail(Request $request)
{
    $accountDetails = DB::table('accountcodes')->where('accountcode', $request->account_id)->first();

    if ($accountDetails) {
        return response()->json($accountDetails);
    } else {
        return response()->json(['error' => 'Account not found'], 404);
    }
}

public function vendorsetupdelete($id)
{
    DB::table('bank_lender_contact_userinfos')->where('id', $id)->delete();
    return redirect()->back()->with('error', 'Contact data Deleted Successfully');
}

}