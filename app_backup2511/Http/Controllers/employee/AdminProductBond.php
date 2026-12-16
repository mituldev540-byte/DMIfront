<?php

namespace App\Http\Controllers\employee;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Models\product_bond;

use App\Models\typeofbonds;

use App\Models\typeofbonds_names;

use App\Models\Product;

use App\Models\Productcategory;

use Illuminate\Support\Facades\Input;

use Illuminate\Support\Facades\DB;

use App\Models\Country;

use Illuminate\Support\Facades\Response;

class AdminProductBond extends Controller

{
    public function __construct()
    {

      $this->middleware('auth:employee');

    }

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

     

    public function index(Request $request)
    {

        $producttype_val12='';

        if(isset($request->id)){

              $producttype_val12=ucfirst($request->id);

        }else{

            $producttype_val12='';

        }

        // exit;

        $bond = product_bond::All();

        $product =Product::where('producttype','=','Personal')->orderBy('productname', 'asc')->get();

        $product1 =Product::where('producttype','=','Commercial')->get();

        $product2 =Product::where('producttype','=','Life')->orderBy('productname', 'asc')->get();

        $product3 =Product::where('producttype','=','Health')->get();

        $annuity_products =Product::where('producttype','=','Annuity')->orderBy('productname', 'asc')->get();

        $category = Productcategory::All();

        $industries_list=DB::table('industries_master')->orderBy('name', 'asc')->get();

        $bond_commercial = product_bond::where('bond_category','commercial')->get();

        $bond_personal = product_bond::where('bond_category','personal')->get();

        return view('/employee/product/product',compact(['bond','product','product1','category','producttype_val12','product2','product3','industries_list','annuity_products','bond_commercial','bond_personal']));

    }
    public function typeofedit($id)
    {
        $userData = typeofbonds::find($id);
        return view('userData.edit',compact('userData','id'));
    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */
     

    public function create()
    {
        return view('/employee/product/create');
    }

    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)
    {
        $this->validate($request,[

            'type_of_bond' => 'required',

            'obilgee_name' => 'required',

        ]); 

        $checkDuplicate = product_bond::where('state',$request->state)->where('type_of_bond',$request->type_of_bond)->where('obilgee_name',$request->obilgee_name)->where('bond_category',$request->bond_category)->count();

        if($checkDuplicate)
        {

            return redirect('employee/empproduct?id='.ucfirst($request->bond_category))->with('error','Duplicate entry!');

        }
        else
        {

            $bond= new product_bond;       

            $bond->state = $request->state;

            $bond->type_of_bond = $request->type_of_bond;

            $bond->obilgee_name = $request->obilgee_name;

            $bond->bond_category = $request->bond_category;

            $bond->telephone = $request->telephone;

            $bond->commission_rate = $request->commission_rate;

            $bond->address = $request->address;

            $bond->city = $request->city;

            $bond->state1 = $request->state1;

            $bond->zip = $request->zip;

            $bond->save();

            return redirect('employee/empproduct?id='.ucfirst($request->bond_category))->with('success','Seccessfully Add New Product');
        }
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



    public function getcategory(Request $request)

    {  

      $data = product_bond::select('state','type_of_bond','obilgee_name','address','city','state1','zip','id')->where('state',$request->id)->take(100)->get();

        return response()->json($data);  

    }





    /**

     * Show the form for editing the specified resource.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function edit($id)

    {

        $bond = product_bond::where('id',$id)->first(); 

        return view('/employee/product/edit',compact(['bond']));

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

        $bond= product_bond::find($id);

        $bond->state = $request->state;

        $bond->type_of_bond = $request->type_of_bond;

        $bond->obilgee_name = $request->obilgee_name;

        $bond->telephone = $request->telephone;

        $bond->commission_rate = $request->commission_rate;

        $bond->address = $request->address;

        $bond->city = $request->city;

        $bond->state1 = $request->state1;

        $bond->zip = $request->zip;

        $bond->update();

        return redirect('employee/empproduct')->with('success','Successfully Update Product');

    }



public function period1(Request $request)

    { 

   //echo"<pre>";print_r($request->all());die;

    $_POST = $request->all();

        // print_r($_POST); exit;
        if(isset($_POST['newopt2']))
        {
            $newopt = $_POST['newopt2'];
        }else{
           $newopt = $_POST['newopt3']; 
        }
        

        $newopt1 = $_POST['producttype'];

         if (isset($_POST['state'])) {
            $array = $_POST['state'];
        } else {
            $array = [];
        }  
        if (isset($_POST['ATTACHMENTS'])) {
            $selectedValues = $_POST['ATTACHMENTS'];
            $selectedValuesString = implode(',', $selectedValues);
        } else {
            $selectedValuesString = '';
        }

        //$array=$_POST['state'];

        $country=$_POST['country'];

//        $product_image=$_POST['product_image'];

        //upload product image

        if ($request->hasFile('product_image'))
        {
            $filname = $request->product_image->getClientOriginalName();

            s3_upload($request->product_image, 'public_main/product_image', 's3', $filname);
        }else{

            $filname = null;

        }


        if($request->hasFile('plan_brochure'))

        {

            $plan_brochure = $request->plan_brochure->getClientOriginalName();

            s3_upload($request->plan_brochure, 'public_main/plan_brochure', 's3', $filname);

        }else{

            $plan_brochure = null;

        }

        

//        $array=explode(",",$str_state);

        $industrytype = $_POST['industryname'];

        $industry_year = $_POST['industry_year'];
        $displayinhome = $_POST['displayinhome'];
        $product_type = $_POST['product_type'];
        $product_subtype = $_POST['product_subtype'];
        $product_capacity = $_POST['product_capacity'];
        
        if($newopt1=='Health')
        {
            /* dd($request->all()); */
            $position = new Product;

                    $position->producttype = $newopt1;

                    $position->productname = $newopt;

                     if(isset($position->product_capacity) && $product_capacity != ''){

                        $position->product_capacity = $request->product_capacity;

                    }
                    $position->country = $country;
                   
                    $position->product_image = $filname;
                    $position->plan_brochure = $plan_brochure;
                    $position->ATTACHMENTS = $selectedValuesString;

                    if(isset($industrytype) && $industrytype != ''){

                        $position->industry_id = $industrytype;

                    }
                    if(isset($industry_year) && $industry_year != ''){

                        $position->industry_year = $industry_year;

                    }        
                    if(isset($displayinhome) && $displayinhome != ''){

                        $position->displayinhome = $displayinhome;

                    }
                    if(isset($product_type) && $product_type != ''){

                        $position->product_type = $product_type;

                    } 
                    if(isset($product_subtype) && $product_subtype != ''){
                        $position->product_subtype = $product_subtype;
                    } 

                    if(isset($product_capacity) && $product_capacity != ''){
                        $position->product_capacity = $product_capacity;
                    } 
           
                         
                    $position->save();   

                    $last_id=$position->id;

                    if ($position) {

                        

                        foreach($array as $state_array){

                            $state_code = $state_array;
                    
                           $returnValue = DB::table('product_state_master')

                                        ->insert([ 

                                                  'state_code' =>$state_code,

                                                  'product_id' =>$last_id,    

                                            ]);

                        }

                        

                        return redirect('employee/empproduct#'.$newopt1)->with('success','Successfully Added Product');

                    return response()->json([

                        'status'     => 'success',

                         'newopt2'     => $newopt]);

                    } else {

                        return response()->json([

                            'status' => 'error']);

                    }
        }else{
            if (DB::table('products')->where('productname', '=', $newopt)->where('producttype', '=', $newopt1)->where('industry_id', '=', $request->industryname)->exists())   {

            return redirect('employee/empproduct#'.$newopt1)->with('error','This Product name already exists!');

                }   

                else 

                {  

                    $position = new Product;

                    $position->producttype = $newopt1;

                    $position->productname = $newopt;

                     if(isset($position->product_capacity) && $product_capacity != ''){

                        $position->product_capacity = $request->product_capacity;

                    }
                    $position->country = $country;

                    $position->product_image = $filname;
                    $position->plan_brochure = $plan_brochure;
                    $position->ATTACHMENTS = $selectedValuesString;
                    $check_all = $request->has('check_all') ? 1 : 0; 
                    $position->check_all = $check_all;

                    if(isset($industrytype) && $industrytype != ''){

                        $position->industry_id = $industrytype;

                    }
                    if(isset($industry_year) && $industry_year != ''){

                        $position->industry_year = $industry_year;

                    }        
                    if(isset($displayinhome) && $displayinhome != ''){

                        $position->displayinhome = $displayinhome;

                    }
                    if(isset($product_type) && $product_type != ''){

                        $position->product_type = $product_type;

                    } 
                    if(isset($product_subtype) && $product_subtype != ''){

                        $position->product_subtype = $product_subtype;

                    } 
                    if(isset($product_language) && $product_language != ''){

                        $position->product_language = $product_language;
                    }   

                    if(isset($product_capacity) && $product_capacity != ''){
                        $position->product_capacity = $product_capacity;
                    } 
                         
                    $position->save();

                    $last_id=$position->id;

                    if ($position) {

                        

                        foreach($array as $state_array){

                            $state_code = $state_array;

                          

                          

                           $returnValue = DB::table('product_state_master')

                                        ->insert([ 

                                                  'state_code' =>$state_code,

                                                  'product_id' =>$last_id,    

                                            ]);

                        }

                        

                        return redirect('employee/empproduct#'.$newopt1)->with('success','Successfully Added Product');

                    return response()->json([

                        'status'     => 'success',

                         'newopt2'     => $newopt]);

                    } else {

                        return response()->json([

                            'status' => 'error']);

                    }

                }
        }
        

    }

    

    

    public function period3()

    {   

        $newopt = $_POST['newopt3'];

        $newopt1 = $_POST['productId']; 

        if (DB::table('productcategories')->where('categoryname', '=', $newopt)->where('product_id','=', $newopt1)->exists())   {

                //return response()->json(['status' => 'error']);

                }   

        else 

        { 

            $position = new Productcategory;

            $position->product_id = $newopt1;

            $position->categoryname = $newopt;

            $position->save();

            if ($position) {

                return response()->json([

                    'status'     => 'success',

                     'newopt3'     => $newopt]);

            } else {

                return response()->json([

                    'status' => 'error']);

            }

        }

    }

    public function period6()

    {   

        $newopt = $_POST['newopt6'];

        $newopt1 = $_POST['productId']; 

        if (DB::table('productcategories')->where('categoryname', '=', $newopt)->where('product_id','=', $newopt1)->exists())   {

                }   

        else 

        { 

            $position = new Productcategory;

            $position->product_id = $newopt1;

            $position->categoryname = $newopt;

            $position->save();

            if ($position) {

                return response()->json([

                    'status'     => 'success',

                     'newopt6'     => $newopt]);

            } else {

                return response()->json([

                    'status' => 'error']);

            }

        }

    }

    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        $category = product_bond::where('id',$id)->first();

        product_bond::where('id',$id)->delete();

        return redirect('employee/empproduct?id='.ucfirst($category->bond_category))->with('error','Product Bond Deleted Successfully!');

    }



    public function editProductBondInfo(Request $request)

    {

        $returnValue = product_bond::where('id',$request->id)->first();

        return response()->json($returnValue);  

    }

            public function typeofbonds(Request $request)

    {
       $data=$request->all();
       $typeofbond = $data['typeofbond'];


        if (DB::table('typeofbonds')->where('name', '=', $typeofbond)->exists()) {

            //return response()->json(['status' => 'error']);

        } else {

            $typeofbonds = new typeofbonds;

            $typeofbonds->name = $typeofbond;

            $typeofbonds->save();

            if ($typeofbonds) {

                return response()->json([

                    'status'     => 'success',

                    'newopt'     => $typeofbond

                ]);

            } else {

                return response()->json([

                    'status' => 'error'

                ]);

            }

        }

    }

      public function removebond2(Request $request)

    {

        $data = typeofbonds::find($request->input('id'));

        $check = product_bond::where('type_of_bond',$data->name)->get();

        if(count($check))

        {

            echo false;

        }

        else

        {

            if ($data->delete()) {

                echo 'Data Deleted';

            }

        }

        

    }

      public function removebondname(Request $request)

    {

        $data = typeofbonds_names::find($request->input('id'));

        $check = product_bond::where('obilgee_name',$data->name)->get();

        if(count($check))

        {

            echo false;

        }

        else

        {

            if ($data->delete()) {

                echo 'Data Deleted';

            }

        }

        

    }

    

    public function typeofbondsname(Request $request)

    {

        $data=$request->all();
       
        $typeofbond = $data['typeofbond'];
        $typeofbondname = $data['typeofbondname'];

        if (DB::table('typeofbonds_names')->where('typeofbondidname', '=', $typeofbond)->where('name', '=', $typeofbondname)->exists()) {

            //return response()->json(['status' => 'error']);

        } else {

            $typeofbondname = DB::table('typeofbonds_names')

                ->insert([ 

                    'typeofbondidname' =>$typeofbond,

                    'name' => $typeofbondname,

                ]);

            if ($typeofbondname) {

                return response()->json([

                    'status'     => 'success',

                    'newopt'     => $typeofbond

                ]);

            } else {

                return response()->json([

                    'status' => 'error'

                ]);

            }

        }

    }
     /*public function typeofbondsname_address(Request $request)
    {

        $data=$request->all();
        //print_r($data);
        //exit();
        $Obligee_name = $data['info_obligee_bond'];
        $city = $data['city'];
         $info_state = $data['info_state'];
          $info_zip_bond = $data['info_zip_bond'];
          $address = $data['address'];
          $info_address2_bond = $data['info_address2_bond'];
        if (DB::table('quote_address')->where('Obligee_name', '=', $Obligee_name)->exists()) {

            //return response()->json(['status' => 'error']);

        } else {

            $typeofbondname = DB::table('quote_address')

                ->insert([ 

                    'Obligee_name' =>$Obligee_name,
                    'address' =>$address,
                    'address1' =>$info_address2_bond,
                    'city' => $city,
                    'state' => $info_state,
                    'zip' => $info_zip_bond,

                ]);

            if ($typeofbondname) {


                $typeofbondname = DB::table('quote_address')->get();

                return response()->json([

                    'status'     => 'success',

                    'newopt'     => $address

                ]);

            } else {

                return response()->json([

                    'status' => 'error'

                ]);

            }

        }

    } */

    public function relatednames(Request $request)
    {
        // Validate the request
        $request->validate([
            'Obligee_name' => 'required|string|max:255'
        ]);
    
        $obligeeName = $request->Obligee_name;
    
        // Check if the record already exists
        if (DB::table('quote_address')->where('Obligee_name', $obligeeName)->exists()) {
            return response()->json(['message' => 'Duplicate option, please enter a new one!', 'success' => false], 400);
        } else {
            // Insert the new record
            DB::table('quote_address')->insert([
                'Obligee_name' => $obligeeName,
                
            ]);
    
            return response()->json(['message' => 'Successfully Added', 'success' => true]);
        }
    }

    public function editcovObligees(Request $request)
    {
        $returnValue = DB::table('quote_address')->where('id',$request->id)->get()->toArray()[0];
        return response()->json($returnValue);  
    }

    public function updateObligeeeditdetail(Request $request)
{

    $Obligee_name = $request->Obligee_name;
    
    $id = $request->id;

    $updated = DB::table('quote_address')
        ->where('id', $id)
        ->update(['Obligee_name' => $Obligee_name]);
        
    if ($updated) {
        return response()->json(['message' => 'Successfully Updated', 'success' => true]);
    } else {
        return response()->json(['message' => 'Record not found or no changes made', 'success' => false], 404);
    }
}
    public function deletesubcategoryemp(Request $request){

        DB::table('productcategories')->where('id', '=', $request->input('id'))->delete();
            echo 'Data Deleted';

    }


    public function deleteproduct(Request $request){

        DB::table('products')->where('id', '=', $request->input('id'))->delete();

        $request->session()->flash('error', 'Product deleted  successfully');

            echo 'Data Deleted';

    }



    public function deletecategory(Request $request){

    //    echo"<pre>";print_r($request->all());die;

        // echo $request->input('.id'); exit;

        $insuranceProduct = DB::table('products')->where('industry_id', '=', $request->input('id'))->get()->toArray();

//        echo"<pre>";print_r($insuranceProduct);die;

        if(empty($insuranceProduct)){

            DB::table('products')->where('industry_id', '=', $request->input('id'))->delete();

            DB::table('industries_master')->where('id', '=', $request->input('id'))->delete();

            

            

        }else{

//        echo"<pre>";print_r($insuranceProduct);die;

            $productName = DB::table('industries_master')->where('id', '=', $request->input('id'))->delete();

//            return redirect('Ganesh-Admin/product')->with('error','Insurance is activate in these Product');

        }

        $message = 'Successfully Deleted Insurance Industry.'; // Replace this with your desired message

        $request->session()->flash('error', $message);

        return response()->json(['status' => 'success']);

    }
public function deletecategoryhelth(Request $request){

    $insuranceProduct = DB::table('products')->where('product_subtype', '=', $request->input('id'))->get()->toArray();

//        echo"<pre>";print_r($insuranceProduct);die;

        if(empty($insuranceProduct)){
            DB::table('products')->where('product_subtype', '=', $request->input('id'))->delete();
            DB::table('helthcategory')->where('id', '=', $request->input('id'))->delete();

        }else{
           DB::table('helthcategory')->where('id', '=', $request->input('id'))->delete();

        }
       $message = 'Successfully Deleted Health type.'; // Replace this with your desired message

        $request->session()->flash('error', $message);

        return response()->json(['status' => 'success']);
}





    public function productnameValidation(Request $request)

    {

        $product= DB::table('products')->where('productname', '=', $request->name)->where('producttype', '=', $request->type)->where('industry_id', '=', $request->industryname)->first();

        

        if($product){

            return response()->json($product);  

        }

        else{

            $product = 'Product name valid';

            return response()->json($product);

        }

    }

    

       public function statename(Request $request)
       {

        // echo $request->input('id'); exit;

      $html='';

      $i=1;

      $countryCode=Country::where('code','=', $request->input('country_code'))->first();
       if(!empty($countryCode->name))
        {
         $statecount=DB::table('statemaster')->where('countrycode',$countryCode->name)->get();
        }else{
             $statecount=[];
        }
       
        if($request->input('product_type')=="Commercial")
        {
            $typecode='Property-Casualty';
        }elseif($request->input('product_type')=="Personal"){
            $typecode='Property-Casualty';
        }else{
            $typecode=$request->input('product_type');
        }
        $usa_states = DB::table('Insurancelicense')->where('profession',$typecode)->where('agentlince_country',$countryCode->name)->select('state')->get()->toArray();
    
        $ind_states = DB::table('ins_states_licensed')->where('country','IND')->select('state')->get()->toArray();

        $allowed_usa_states = array();

        $allowed_ind_states = array();

        foreach($usa_states as $state)

        {

            array_push($allowed_usa_states,$state->state);

        }

        foreach($ind_states as $state)

        {

            array_push($allowed_ind_states,$state->state);

        }

        $countrycode = $countryCode->name;

        if($countrycode == 'USA')

        {

            $html.=  '<tr>';

            foreach($statecount as $s_list){

                if(in_array($s_list->code,$allowed_usa_states))

                {

                    $html.='<td style="padding-left: 15px;"><input type="checkbox" value="'.$s_list->code.'" name="state[]" required> </td>';

                    $html.='<td style="padding-left: 15px;"><lable>'.$s_list->code.'</lable></td>';

                    if($i % 8 == 0){

                    $html.=  '</tr>';

                    };

                    if($i % 8 == 0){

                    $html.=  '<tr>';

                    };

                    $i++;

                }

            }

       }

       if($countrycode == 'IND')

        {

            $html.=  '<tr>';

            foreach($statecount as $s_list){

                if(in_array($s_list->code,$allowed_usa_states))

                {

                    $html.='<td style="padding-left: 15px;"><input type="checkbox" value="'.$s_list->code.'" name="state[]" required> </td>';

                    $html.='<td style="padding-left: 15px;"><lable>'.$s_list->code.'</lable></td>';

                    if($i % 8 == 0){

                    $html.=  '</tr>';

                    };

                    if($i % 8 == 0){

                    $html.=  '<tr>';

                    };

                    $i++;

                }

                

            }

        }

        

     

             return response()->json([

                    'statecount'     => $html,

                   

                ]);

    }

    

     public function stateNameEdit(Request $request){

//         echo $request->input('id'); exit;

//         echo"<pre>";print_r($request->all());die;

      $html='';

      $i=1;

        $productData = Product::join('product_state_master','product_state_master.product_id','products.id')

                ->where('products.id',$request->input('productId'))->get()->toArray();

        

            $usa_states = DB::table('Insurancelicense')->where('profession',$request->input('producttype'))->where('agentlince_country',$request->input('country_name'))->select('state')->get()->toArray();

        $countryCode=Country::where('code','=', $request->input('country_name'))->first();

        

        $statecount=DB::table('statemaster')->where('countrycode','=', $countryCode->code)->get();

        $statecount = json_decode($statecount, true);
        $allowed_usa_states1 = array();

 foreach($usa_states as $state)

        {

            array_push($allowed_usa_states1,$state->state);

        }

        foreach($statecount as $key=>$state){

            foreach($productData as $product){

                if($product['state_code'] == $state['code']){

                    $statecount[$key]['checkbox'] = 'true';

                }

            

            }

        }

        $html.=  '<tr>';

        foreach($statecount as $s_list){

                if(in_array($s_list['code'],$allowed_usa_states1))
                {

                    if(isset($s_list['checkbox'])){

                        $html.='<td style="padding-left: 15px;"><input type="checkbox" value="'.$s_list['code'].'" checked name="state[]" required> </td>';

                    }else{

                        $html.='<td style="padding-left: 15px;"><input type="checkbox" value="'.$s_list['code'].'" name="state[]" required> </td>';

                    }

                    $html.='<td style="padding-left: 15px;"><lable>'.$s_list['code'].'</lable></td>';

                    if($i % 8 == 0){

                    $html.=  '</tr>';

                    };

                    if($i % 8 == 0){

                    $html.=  '<tr>';

                    };

                     $i++;
                }

        }

     

             return response()->json([

                    'statecount'     => $html,

                   

                ]);

    }

    

      public function add_industry(Request $request)

    {   

        // print_r($_FILES); exit;

         $industry_name = $_POST['industry_name'];

         

//          if($file =  $_FILES['industry_icon'])

//         {

//             $file = $_FILES['industry_icon'];

// //                 echo $file;die;

//             $destinationPath = public_path().'/industry_icon/' ;

//             // print_r($request->industry_icon->getClientOriginalName()); exit;

//             $filename = $request->industry_icon->getClientOriginalName();

//             $file->move($destinationPath,$filename);

//             $file->move(public_path('/uploads'), end($filename));

//             $url = asset('public/industry_icon/'.$filename);

//                 $filname = "$url";     

//         }  

//         else

//         {

//             $filname ='';

//         }





        if($request->hasFile('industry_icon'))

        {

         $filname = $request->industry_icon->getClientOriginalName();

        //  print_r($filname); exit;

         s3_upload($request->industry_icon, 'public_main/industry_icon', 's3', $filname);

        }else

        {

            $filname ='';

        }
            if (DB::table('industries_master')->where('name', '=', $industry_name)->exists())   {

                return redirect('employee/empproduct#commercial')->with('error','Industry name already exists!');

            }   

            else 

            { 

                DB::table('industries_master')->insert([ 

                                      'name' =>$industry_name,

                                      'industry_icon' => $filname,

                                ]);

                return redirect('employee/empproduct#commercial')->with('success','Successfully Added Industry.');            

        }

    }

    /*public function add_industry_type(Request $request)
    {
        $category_name = $_POST['category_name'];
         DB::table('helthcategory')->insert([ 
                                      'name' =>$category_name
                                       ]);
         return redirect('employee/empproduct#Health')->with('success','Successfully Added Type.');    
    }*/

    public function add_industry_type(Request $request)
    {
        $category_name = $_POST['category_name'];
        $product_name = $_POST['product_type'];
         DB::table('helthcategory')->insert([ 
                                      'name' =>$category_name,
                                      'product_type' =>$product_name
                                       ]);
        return redirect('employee/empproduct#Health')->with('success','Successfully Added Type.');      
    }
    public function industrynameValidation(Request $request)

    {

        $industry_name= DB::table('industries_master')->where('name',$request->industry_name)->get()->first();

        if(empty($request->id)){

            return response()->json($industry_name);  

        }

        else{

            if($request->id == $industry_name->id){

                $industry_name = 'industry_name valid for these id';

                return response()->json($industry_name);  

            }

            else{

                return response()->json($industry_name);  

            }

        }

    }

    

    public function productCommercialEdit(Request $request)

    { 

        //echo"<pre>";print_r($request->all());die;
       
        $_POST = $request->all();

        $productName = isset($_POST['productname_edit']) ? $_POST['productname_edit'] : '';

        $productCapacity = $_POST['product_capacity_edit'];

        $productId = $_POST['product_id'];

        $productCountry = $_POST['country_edit'];

        $check_all = $request->has('check_all') ? 1 : 0;

        $productIndustryName = $_POST['productIndustryName'];

        $product_type = $_POST['product_type2edit'];
        $industry_year = isset($_POST['industry_year1edit']) ? $_POST['industry_year1edit'] : '';
        
        $product_subtype = $_POST['product_subtypeedit'];

         $displayinhome = $_POST['displayinhome'];

        //upload product image

       if($request->hasFile('product_image'))

        {

            $filname = $request->product_image->getClientOriginalName();

            s3_upload($request->product_image, 'public_main/product_image', 's3', $filname);

        }else{

            $filname = $request->old_product_image;

        }
        if($request->hasFile('plan_brochure'))

        {

            $filnameplanbro = $request->plan_brochure->getClientOriginalName();

            s3_upload($request->plan_brochure, 'public_main/product_image', 's3', $filname);

        }else{

            $filnameplanbro = $request->old_plsbro_image;

        }
        if (isset($request->ATTACHMENTS_edit)) {
            $selectedValues = $request->ATTACHMENTS_edit;
            $selectedValuesString = implode(',', $selectedValues);
        }
        $productData = Product::where('id',$productId)->update([

                'country' => $productCountry,

                'check_all' => $check_all,

                'productname' => $productName,

                'product_capacity' => $productCapacity,

                'check_all' => $check_all,

                'product_image' => $filname,

                'plan_brochure' => $filnameplanbro,

                'plan_brochure' => $filnameplanbro,
                'product_type' => $product_type,
                'industry_year' => $industry_year,
                'product_subtype' => $product_subtype,
                'displayinhome'=>$displayinhome,
               'ATTACHMENTS' => $selectedValuesString ?? '',

        ]);

         /* $productStateData = DB::table('product_state_master')->where('product_id',$productId)->delete();

        foreach($array as $state_array){

                $state_code = $state_array;

               $returnValue = DB::table('product_state_master')

                            ->insert([ 

                                      'state_code' =>$state_code,

                                      'product_id' =>$productId,    

                                ]); 

        } */

        return redirect('employee/empproduct#commercial')->with('success','Successfully Update Product');

    }



    public function updateProductBondInfo(Request $request)

    {

        $requestData = $request->all();

        $editBondData = [];

        $editBondData['state'] = $requestData['state'];

        $editBondData['type_of_bond'] = $requestData['type_of_bond'];

        $editBondData['obilgee_name'] = $requestData['obilgee_name'];

        $update = DB::table('product_bond')->where('id', $requestData['editbondid'])->update($editBondData);

        $data = [];

        $data['message'] = 'Product Bond Update Successfully';

        $data['data'] = $update;

        return response()->json($data); 

    }
    public function updateProductBondcategory(Request $request)

    {
      
        $requestData = $request->all();
       
       
        $requestnew['name'] = $request->typesofbonds;
      
    
        $update = DB::table('typeofbonds')->where('id', $requestData['editbond'])->update($requestnew);
   
    
      
      

        return redirect()->back();
    }
    public function updateProductBond(Request $request)

    {
      
        $requestData = $request->all();
       
       
        $requestnew['name'] = $request->typesofbonds;
      
    
        $update = DB::table('typeofbonds_names')->where('id', $requestData['editbond'])->update($requestnew);
   
    
      
      

        return redirect()->back();
    }
          

      
        public function destroyaddree(Request $request)
        {
            $id = $request->id; 
            $deleted = DB::table('quote_address')->where('id', $id)->delete();
            return response()->json(['message' => 'Record deleted successfully']);
            exit();
        }
        public function addproduct(Request $request)
        { 
            // Insert the record into the database
            $name = $request->input('product_name');
            $shortname = $request->input('product_shortname'); 
            $lastInsertedId = DB::table('commercial_product')->insertGetId(['productname' => $name, 'product_shortname' => $shortname]);

            // Respond with a JSON indicating success
            return Response::json(['status' => 'success','id'=>$lastInsertedId]);
        }
        public function deleteproducts(Request $request)
        {
            $Id = $request->input('id');

            // Delete the record from the database
            $deleted = DB::table('commercial_product')->where('id', $Id)->delete();

            if ($deleted) {
                return response()->json(['status' => 'success']);
            } else {
                return response()->json(['status' => 'error']);
            }
        }
        public function updateproduct(Request $request)
        {
            $update_p = $request->input('update_p');
        $update_shortp = $request->input('update_shortp');
        $update_pid = $request->input('update_pid');

        // Update the record in the database
        $affected = DB::table('commercial_product')
                    ->where('id', $update_pid)
                    ->update(['productname' => $update_p, 'product_shortname' => $update_shortp]);

            if ($affected) {
                return response()->json(['status' => 'success']);
            } else {
                return response()->json(['status' => 'error']);
            }
        }
        public function annityaddcategory()
        {   

            $newoptannuity = $_POST['newopt6'];

            $newopt1 = $_POST['productId']; 

            if (DB::table('productcategories')->where('categoryname', '=', $newoptannuity)->where('product_id','=', $newopt1)->exists())   {

                    }   

            else 

            { 

                $position = new Productcategory;

                $position->product_id = $newopt1;

                $position->categoryname = $newoptannuity;

                $position->save();

                if ($position) {

                    return response()->json([

                        'status'     => 'success',

                        'newopt6'     => $newoptannuity]);

                } else {

                    return response()->json([

                        'status' => 'error']);

                }

            }

        }
        public function annuitydeletecategory(Request $request)
        {

            DB::table('products')->where('id', '=', $request->input('id'))->delete();

            $request->session()->flash('error', 'Annuity deleted  successfully');

                echo 'Data Deleted';

        }

}

