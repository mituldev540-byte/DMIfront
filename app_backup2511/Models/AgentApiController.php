<?php

namespace App\Http\Controllers\brokeragent;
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
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;

class AgentApiController extends Controller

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

                    DB::table('customers')
                        ->where('id', $user->id)
                        ->update([
                            'login_count'      => 0,
                            'first_time_login' => 0
                        ]);

                    $userdata = DB::table('customers')
                                    ->where('id', $user->id)
                                    ->first();

                    return response()->json([
                        'status'  => true,
                        'message' => 'Login Successfully',
                        'data'    => $userdata
                    ]);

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

                DB::table('customers')
                    ->where('id', $user->id)
                    ->update([
                        'login_count' => 0
                    ]);

                $token = JWTAuth::fromUser(Customer::find($user->id));

                $userdata = DB::table('customers')
                                ->where('id', $user->id)
                                ->first();

                $is_popup = ($user->first_login == 1) ? '0' : '1';

                return response()->json([
                    'status'  => true,
                    'message' => 'Login Successfully',
                    'access_token' => $token,
                    'is_popup'    => $is_popup,
                    'data'    => $userdata
                ]);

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

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('customerimage'), $imageName);

            $getdat->photo = $imageName;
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

    $getdat->adminstatus = ($getdat->adminstatus == 1) ? 'Active' : 'In-Active';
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

public function countrywisestate(Request $request)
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

    $allstate=DB::table('statemaster')->where('countrycode',$request->country)->select('id','code','countrycode')->get();

    return response()->json([
        'status' => true,
        'message' => 'Data fetched successfully.',
        'data' => $allstate
    ]);
     } catch (TokenExpiredException $e) {
 
             return response()->json([
                 'status' => false,
                 'message' => 'Token expired'
             ], 401);
 
         }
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
                'c.fname',
                'c.lname',
                'cs.withwhom',
                'cs.employerid',
                'cs.connotes',
                'cs.created_at',
                'cs.updated_at'
            )
            ->where('cs.type_user', 'Member')
            ->where('cs.customerid', $userId);

        // Search All Fields
        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('creattiondate', 'LIKE', "%{$search}%")
                  ->orWhere('day', 'LIKE', "%{$search}%")
                  ->orWhere('type_user', 'LIKE', "%{$search}%")
                  ->orWhere('time', 'LIKE', "%{$search}%")
                  ->orWhere('conrelatedname', 'LIKE', "%{$search}%")
                  ->orWhere('connotes', 'LIKE', "%{$search}%")
                  ->orWhere('withwhom', 'LIKE', "%{$search}%");
                  
            });
        }

        $conversations = $query->orderBy('created_at', 'desc')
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
                ->leftjoin('customers as c','c.id', '=','ns.notecustomerid')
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
                    'ns.updated_at',
                )
                    ->where('ns.notetype_user', 'Member')
                    ->where('ns.notecustomerid', $userId);

        // Search All Fields
        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('creattiondate', 'LIKE', "%{$search}%")
                  ->orWhere('noteday', 'LIKE', "%{$search}%")
                  ->orWhere('notetime', 'LIKE', "%{$search}%")
                  ->orWhere('noterelated', 'LIKE', "%{$search}%")
                  ->orWhere('notes', 'LIKE', "%{$search}%")
                  ->orWhere('notesrelatedcat', 'LIKE', "%{$search}%");
                 
            });
        }

        $conversations = $query->orderBy('created_at', 'desc')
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
    $data = DB::table('notesrelateds')->orderBy('id','desc')->select('id','notesrelated')->get();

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

public function profileconversationupdate(Request $request)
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

            $customerexists = DB::table('conversation_sheet')
                                ->where('id', $request->id)
                                ->first();

            if (!$customerexists) {

                return response()->json([

                    'status' => false,

                    'message' => 'Data not found'

                ]);
            }

            DB::table('conversation_sheet')
                ->where('id', $request->id)
                ->update([

                    'creattiondate' => $request->date,

                    'day' => $request->day,

                    'time' => $request->time,

                    'conrelatedname' => $request->subject,

                    'type_user' => $request->select,

                    'withwhom' => $request->withwhom,

                    'othername' => $request->othername,

                    'connotes' => $request->details,

                    'customerid' => $request->customer,

                    'updated_at' => now()

                ]);

            $message = 'Data updated successfully';

        }

        // ================= INSERT =================

        else {

            DB::table('conversation_sheet')
                ->insert([

                    'creattiondate' => $request->date,

                    'day' => $request->day,

                    'time' => $request->time,

                    'conrelatedname' => $request->subject,

                    'type_user' => $request->select,

                    'withwhom' => $request->withwhom,

                    'othername' => $request->othername,

                    'connotes' => $request->details,

                    'customerid' => $request->customer,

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

public function profilenoteupdate(Request $request)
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

public function quotelistdata(Request $request)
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

        $work_type = $request->work_type;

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

            [
                'title' => 'Time Sensitive'
            ],

            [
                'title' => 'Urgent'
            ],

            [
                'title' => 'Regular'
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
        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('regarding', 'LIKE', '%' . $search . '%')
                      ->orWhere('participant', 'LIKE', '%' . $search . '%')
                      ->orWhere('priority', 'LIKE', '%' . $search . '%')
                      ->orWhere('work_type', 'LIKE', '%' . $search . '%')
                      ->orWhere('client_type', 'LIKE', '%' . $search . '%')
                      ->orWhere('details', 'LIKE', '%' . $search . '%')
                      ->orWhere('startdate', 'LIKE', '%' . $search . '%')
                      ->orWhere('sub_type', 'LIKE', '%' . $search . '%')
                      ->orWhere('appo_with', 'LIKE', '%' . $search . '%')
                      ->orWhere('work_type_id', 'LIKE', '%' . $search . '%')
                      ->orWhere('appointment_by', 'LIKE', '%' . $search . '%')
                      ->orWhere('client_id_no', 'LIKE', '%' . $search . '%');

                });
        }

        $appointments = $query
                            ->orderBy('created_at', 'DESC')
                            ->paginate($perPage);

        $data = [];

        foreach ($appointments as $appointment) {

            $data[] = [

                'id' => $appointment->id,

                'regarding' => $appointment->regarding,

                'sub_type' => $appointment->sub_type,

                'appo_with' => $appointment->appo_with,

                'client_id_no' => $appointment->client_id_no,
                'client_id' => $appointment->client_id,
                'work_type_id' => $appointment->work_type_id,
                'other_details' => $appointment->other_details,
                'endtime' => $appointment->endtime,
                'starttime' => $appointment->starttime,
                'enddate' => $appointment->enddate,
                'startdate' => $appointment->startdate,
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

                'client_type' => $appointment->client_type,

                'details' => $appointment->details,

                'date' => !empty($appointment->startdate)
                    ? date('m/d/Y', strtotime($appointment->startdate))
                    : '',

                'start_time' => $appointment->starttime,

                'end_time' => $appointment->endtime,

                'created_at' => !empty($appointment->created_at)
                    ? date('m/d/Y h:i A', strtotime($appointment->created_at))
                    : ''

            ];
        }

        // ================= RESPONSE =================

        return response()->json([

            'status' => true,

            'message' => 'Appointment list fetched successfully.',

            'current_page' => $appointments->currentPage(),

            'last_page' => $appointments->lastPage(),

            'per_page' => $appointments->perPage(),

            'total' => $appointments->total(),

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

        $query = DB::table('tasks');

        // ================= SEARCH FILTER =================

        if (!empty($search)) {

            $query->where(function ($q) use ($search) {

                $q->where('priority', 'LIKE', '%' . $search . '%')
                  ->orWhere('title', 'LIKE', '%' . $search . '%')
                  ->orWhere('content', 'LIKE', '%' . $search . '%')
                  ->orWhere('duedate', 'LIKE', '%' . $search . '%')
                  ->orWhere('work_status', 'LIKE', '%' . $search . '%')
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

            // ================= STEP LOOP =================

            foreach ($howtodoSteps as $index => $how) {

                $stepKey =
                    'step' . ($index + 1);

                $photoKey =
                    'step' . ($index + 1) . '_photo';

                $fileTypeKey =
                    'step' . ($index + 1) . '_file_type';

                $filenameKey =
                    'step' . ($index + 1) . '_filename';

                // ================= FILE TYPE =================

                $file_type = '';

                if (!empty($how->photo)) {

                    $ext = pathinfo(
                        $how->photo,
                        PATHINFO_EXTENSION
                    );

                    if ($ext == 'pdf') {

                        $file_type = 'pdf';

                    } elseif ($ext == 'docx') {

                        $file_type = 'docx';

                    } elseif (
                        $ext == 'xlsx' ||
                        $ext == 'csv'
                    ) {

                        $file_type = 'excel';

                    } else {

                        $file_type = 'image';
                    }
                }

                // ================= STEP DATA =================

                $mainData[$stepKey] =
                    $how->steps;

                $mainData[$photoKey] =
                    !empty($how->photo)
                    ? url(
                        'public/adminupload/' .
                        $how->photo
                    )
                    : '';

                $mainData[$fileTypeKey] =
                    $file_type;

                $mainData[$filenameKey] =
                    $how->filename;
            }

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

public function howtodoAddUpdate(Request $request)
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

        // ================= CHECKBOX VALUES =================

        $finalstep =
            $request->finalstep ? 1 : 0;

        $view_access_ee_user =
            $request->view_access_ee_user ? 1 : 0;

        $access_for_client =
            $request->access_for_client ? 1 : 0;

        $access_for_client_employee =
            $request->access_for_client_employee ? 1 : 0;

        // ================= UPDATE =================

        if ($request->filled('id')) {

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

                    'view_access_ee_user' =>
                        $view_access_ee_user,

                    'access_for_client' =>
                        $access_for_client,

                    'access_for_client_employee' =>
                        $access_for_client_employee,

                    'updated_at' => now()

                ]);

            $howtodoId = $request->id;

            $message = 'How To Do updated successfully';

        }

        // ================= INSERT =================

        else {

            $howtodoid =
                $request->howtodoids .
                $request->howtodoid;

            $howtodoId = DB::table('howtodos')
                ->insertGetId([

                    'howtodoid' => $howtodoid,

                    'subject' => $request->subject,

                    'website' => $request->website,

                    'telephone' => $request->telephone,

                    'software' => $request->software,

                    'finalstep' => $finalstep,

                    'view_access_ee_user' =>
                        $view_access_ee_user,

                    'access_for_client' =>
                        $access_for_client,

                    'access_for_client_employee' =>
                        $access_for_client_employee,

                    'created_at' => now(),

                    'updated_at' => now()

                ]);

            $message = 'How To Do added successfully';
        }

        // ================= STEPS =================

        $stepids = $request->stepid ?? [];

        $noteids = $request->noteid ?? [];

        $steps = $request->step ?? [];

        foreach ($steps as $k => $stepText) {

            $copy = '';

            // ================= FILE =================

            if ($request->hasFile("photo.$k")) {

                $file = $request->file("photo.$k");

                $copy = time() . '_' .
                        $file->getClientOriginalName();

                $file->move(
                    public_path('adminupload'),
                    $copy
                );
            }

            // ================= PDF =================

            elseif ($request->filename) {

                $copy =
                    $this->generateHowtodoPDF($request);
            }

            $stepid =
                $stepids[$k] ?? null;

            $noteid =
                $noteids[$k] ?? null;

            // ================= UPDATE STEP =================

            if (!empty($stepid)) {

                $updateData = [

                    'steps' => $stepText,

                    'howtodo_id' => $howtodoId,

                    'noteid' => $noteid,

                    'filename' => $request->filename,

                    'updated_at' => now()

                ];

                if (!empty($copy)) {

                    $updateData['photo'] = $copy;
                }

                DB::table('howtodos_steps')
                    ->where('id', $stepid)
                    ->update($updateData);
            }

            // ================= INSERT STEP =================

            else {

                DB::table('howtodos_steps')
                    ->insert([

                        'steps' => $stepText,

                        'howtodo_id' => $howtodoId,

                        'noteid' => $noteid,

                        'photo' => $copy,

                        'filename' => $request->filename,

                        'created_at' => now(),

                        'updated_at' => now()

                    ]);
            }
        }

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

public function howtodoDelete($id)
{
    try {

        $howtodo = DB::table('howtodos')
                        ->where('id', $id)
                        ->first();

        if (!$howtodo) {

            return response()->json([

                'status' => false,

                'message' => 'How To Do not found'

            ]);
        }

        DB::table('howtodos')
            ->where('id', $id)
            ->delete();

        DB::table('howtodos_steps')
            ->where('howtodo_id', $id)
            ->delete();

        return response()->json([

            'status' => true,

            'message' => 'How To Do deleted successfully'

        ]);

    }

    catch (\Exception $e) {

        return response()->json([

            'status' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}
}
