@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
@endphp
 <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            text-indent: 0;
        }

        .s1 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 16.5pt;
        }

        .s2 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 6pt;
        }

        .s3 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 8pt;
        }

        p {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 8.5pt;
            margin: 0pt;
        }

        .s4 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 7pt;
        }

        .s5 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 5.5pt;
        }

        .s6 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 6pt;
        }

        .s7 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 6pt;
            vertical-align: -2pt;
        }

        .s8 {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 5.5pt;
        }

        table,
        tbody {
            vertical-align: top;
            overflow: visible;
        }
        .numberList ul, .numberList ul li {
            display: flex;
            padding: 0;
            margin: 0;
            list-style: none;
            justify-content: space-between;
        }
        .form-box {
            max-width: 800px;
            padding: 25px;
            margin: 0 auto;
        }
        .footer-box {
            display: flex;
        }
        .footer-box > div {
            flex: 0 0 50%;
            max-width: 50%;
        }
        .signBox {
            height: calc(100% - 18px);
            border: 1px solid;
            border-right: none;
        }
        .numberList ul li.w33 {
            flex: 0 0 33.33%;
            max-width: 33.33%;
            justify-content: start;
        }
        .pFlex{
            display: flex;
            align-items: center;
        }
        .pFlex-justify{
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
    </style>
<style>
   .modal-body {
      width: 100%;
   }
   input[type="checkbox"], input[type="radio"] {
      width: 20px;
      height: 20px;
   }
   .select-box {
      text-align: left !important;
      text-align-last: left !important;
      padding-left: 20px !important;
   }
   .select-box option {
      padding-left: 20px;
   }

   .float_left {
	   float: left !important;
   }

.eye-icon {
    position: absolute;
    top: 2px; 
    right: -30px; 
}

/* style attribute {
    display: block;
    text-align: center;
    border-top: 2px solid rgb(41, 171, 226);
    margin-top: 10px;
} */

   .nav-pills>li.active>a, .nav-pills>li.active>a:hover, .nav-pills>li.active>a:focus{ border:none !important;border-top-color: #337ab7 !important;}

   /* .activebtn{background: #3c8dbc !important; color: #fff !important;} */

   .inactivebtn{color:lightgray !important;pointer-events:none;}

.input-group { margin:0; }

.ft_checkbox { margin-bottom:10px; }

.ft_checkbox label.checkbox { display:inline-block; text-align:left; padding:6px 10px; }

.quote-sub-head { font-size:20px; color:#075387; margin:0 0 10px 0; padding:0 0 5px 0; border-bottom:1px solid #DDD;}

.help-block strong {

    color: #a94442;

}
.p-0{
   padding:0 15px;
}
/* Chrome, Safari, Edge, Opera */

input::-webkit-outer-spin-button,

input::-webkit-inner-spin-button {

  -webkit-appearance: none;

  margin: 0;

}

@media (min-width: 992px) {
    .col-md-6 {
        width: 56%;
    }
   .content-header .col-md-6{
      width: 50%;
   }
}

/* Firefox */

input[type=number] {

  -moz-appearance: textfield;

}

.Green {

   background-color: #00ff2a !important;

}

.Red {

   background-color: #ff0000 !important;

}

.error {

    color: #a94442 !important;

}

.form-tab-title, .Branch {

    padding: 0px !important;

    width: 67% !important;

    margin-left: 17% !important;

    margin-right: 20% !important;

}

.Req_S {

    color: red !important;

    display:none;

}

.select_readonly {

   pointer-events:none;

   appearance:none;

}

.help-block {

   color:red;

}

.active-width {

    width: 100px;

    float: right;

    margin-bottom: 0;

    margin-right: 10px !important;

    margin-top: -4px;

}

/* .lineunder{position: relative;} */

.table>thead:first-child>tr:first-child>th {

   font-size:14px;

}

#IndividualsTableBody #IndividualsRecord:first-child .RemoveRow {

   display:none;

}

.form-tab label {

   font-size:15px;

}


/* ===== */

.table > thead > tr > th{ white-space: nowrap;}
.table-responsive {width: 100%;}

@media (max-width:991px) {
   #lineunder label,#step1 label {padding-left: 15px;}
   .p-0{
      padding:0;
   }
}

@media (max-width: 960px) {
   .add-btn {margin-bottom: 45px;}
   .add-btn > div {right: 0 !important;top: auto !important;bottom: -35px;text-align: right;margin: 0 !important;}
   .add-btn > div > button {margin-right: 0 !important;}
   #step2 .form-tab-title {padding: 0px !important;	width: 100% !important;margin-left: auto !important;	margin-right: auto !important;}
}

@media (max-width: 920px) {
   .nav-justified > li {width: 100% !important;display: block;	margin-bottom: 5px;}
}
@media (max-width:920px) {
   .nav-tabs.nav-justified > li {
      display: block !important;
      /* width: 1%; */
   }
}
@media (max-width:767px) {
   .table-responsive > .table-bordered > tbody > tr > td:first-child, .table-responsive > .table-bordered > tbody > tr > th:first-child, .table-responsive > .table-bordered > tfoot > tr > td:first-child, .table-responsive > .table-bordered > tfoot > tr > th:first-child, .table-responsive > .table-bordered > thead > tr > td:first-child, .table-responsive > .table-bordered > thead > tr > th:first-child {
      border-left: 1px solid #000;
   }
   .table > caption + thead > tr:first-child > td, .table > caption + thead > tr:first-child > th, .table > colgroup + thead > tr:first-child > td, .table > colgroup + thead > tr:first-child > th, .table > thead:first-child > tr:first-child > td, .table > thead:first-child > tr:first-child > th {
      border-top: 1px solid #000;
   }
   .table-responsive > .table-bordered > tbody > tr:last-child > td, .table-responsive > .table-bordered > tbody > tr:last-child > th, .table-responsive > .table-bordered > tfoot > tr:last-child > td, .table-responsive > .table-bordered > tfoot > tr:last-child > th {
      border-bottom: 1px solid #000;
   }
}
@media (max-width:480px) {
   .col-xs-4 {width: 100%;}
}


</style> 
<style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #ffffff;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="time"],
        select {
            width: 100%;
            padding: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        h1, h2 {
            text-align: center;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #ffffff;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            background-color: #eef3fa;
        }
        .checkbox-container {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        input[type="checkbox"] {
            transform: scale(1.3);
            cursor: pointer;
        }
        h2 {
            margin-bottom: 10px;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f8f8f8;
        }
        .container {
            width: 100%;
            max-width: 1200px;
            margin: auto;
            background-color: #ffffff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border: 1px solid #ccc;
        }
        h2 {
            background-color: #000;
            color: #fff;
            padding: 10px;
            margin-top: 0;
            font-size: 18px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 14px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }
        input[type="text"], input[type="number"], input[type="date"] {
            width: 100%;
            padding: 6px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .bond_application label {
    margin-bottom: 0 !important;
}

.bond_application input[type="checkbox"] {
    position: relative;
    top: 2px !important;
    margin: 0 !important;
    margin-left: 8px !important;
}

.bond_application label {
    text-align: left !important;
    margin-left: 12px;
}

input#ownerown {
    position: relative;
    top: -1px !important;
}

input#ownerrent {
    position: relative;
   top: -1px !important;
}
input#ownerownt {
    position: relative;
    top: -1px !important;
}
input#ownerrentt {
    position: relative;
    top: -1px !important;
}

input#namefin {
    border-radius: 0 !important;
}

input#satdate {
    border-radius: 0 !important;
}

.form-control {
    border: 2px solid #29abe2 !important;
    color: #000 !important;
    -moz-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1) ;
    -webkit-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.1);
    border-color: #29abe2 !important;
    background-color: #FFF !important;
    font-size: 16px !important;
    padding: 0px 12px;
    border-radius: 0 !important;
}

.networthin{
width: 10%;
}

.businesso{
width: 18%;
}

.businessoin{
width: 10%;
}

.yrsind{
width: 20%;
}

.yrsindinpu{
    width: 8.7%;
}

@media (max-width:1396px){
#step4 label.control-label {
    font-size: 13px !important;
}
}

.form-tabing {
    cursor: pointer;
    display: inline-block;
    border: 2px solid #29abe2;
    margin: 0px 2px 0 2px !important;
    border-radius: 10px !important;
    padding: 5px 20px;
    line-height: 25px;
    color: #444;
    background: #FFF;
}

.tabing-main {
    border-radius: 15px !important;
    border: 1px solid #3fb1ff !important;
    padding: 5px 20px !important;
    background: #e0f1fd;
    display: flex;
    gap: 5px;
    align-items: center;
}

.tabing-main > span.form-tabing:hover {
    border-color: #075387;
    color: #075387;
    background-color: #0cd1f1;
}

.tabing-main > span.form-tabing.active {
    border-color: #075387;
    color: white;
    background-color: #075387 !important;
}

.pad {
    padding: 0;
    display: flex;
    white-space: nowrap;
    margin-right: 12px;
    width: unset !important;
}

.pad input {
    left: 2px;
    margin-right: 8px;
    position: relative;
    top: 6px;
}

label.reslabel {
    padding: 0 !important;
}



@media (max-width: 1450px) and (min-width: 991px) {
   .responfill{
   width:100% !important;
}
}

@media (max-width: 1450px) {
    label.col-md-4.col-xs-12.pad2 {
        width: 25%;
    }

    label.col-md-4.responsivetype {
      width: 25%;
    }

      .col-md-7.responsivetype2 {
         width: 66.7%;
      }

}

@media (max-width: 1230px){

span.small-text {
    left: 73px !important;
}

}
@media (max-width: 991px){

span.small-text {
    position: unset !important;
}

}



    </style>



<!-- MAIN -->

   <div class="main">

         <!-- MAIN CONTENT -->

         

      <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('/Ganesh-Admin/quote')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Quote</h3>
      </div>
   </div>
</section>

         <div class="main-content">

            <div class="container-fluid">

               <div class="panel">

                  <div class="panel-body">

                  @if (session()->has('success'))

                            <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                        @endif

                        @if (session()->has('error'))

                            <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                        @endif

                     <div class="">

                        <form role="form" method="post" class="" id="Customerregister" action="{{route('quote.update',$bond->id)}}" >

                           {{csrf_field()}}{{method_field('PATCH')}}

                           <div class="col-md-5 responfill">
                              <div class="row">
                                 <div class="col-md-12 col-xs-12 type_bond">
                                    <div class="form-tab">
                                       <label class="col-md-4 col-xs-12 pad2">Are You Member ? :<span class="star-required"></span></label>
                                       <div class="col-md-8 col-xs-12 p-0" >
                                          <div class="row">
                                             <div class="col-xs-12">
                                                <select name="clientStatus" id="clientStatus" class="form-control category select-box type1" >  
                                                   <option value="">Select</option> 
                                                   <option value="YES"  @if($bond->clientStatus == 'YES') selected @endif>Yes</option>
                                                   <option value="No"  @if($bond->clientStatus == 'No') selected @endif>No</option>
                                                </select>
                                             </div>
                                          </div>
                                       </div>
                                    </div>                               
                                 </div>
                                 @php
                                    $client = DB::table('customers')->get();
                                    $usedClients = DB::table('quote_admin')->pluck('client_name')->toArray(); // Get already used client IDs
                                 @endphp
                                 <div id="clientTab" class="col-md-12" @if($bond->client_name != '') style="display:block;" @else style="display:none;" @endif position: relative;">
                                    <div class="form-tab">
                                       <label class="col-md-4 col-xs-12 pad2">Member : <span class="star-required"></span></label>
                                       <div class="col-md-8 col-xs-12 p-0">
                                             <div class="row">
                                                <div class="col-xs-12">
                                                   <select name="client_name" id="client_name" class="form-control category select-box type1 client_name">
                                                         <option value="">Select</option>
                                                         @foreach($client as $cl)
                                                            @if(!in_array($cl->id, $usedClients) || $bond->client_name == $cl->id)
                                                               @php
                                                                     $isSelected = $bond->client_name == $cl->id ? 'selected' : '';
                                                               @endphp
                                                               @if($cl->businesstype == 'Personal')
                                                                     <option value="{{$cl->id}}" {{$isSelected}}>
                                                                     {{$cl->filename}} || {{$cl->fname}} {{$cl->mname}} {{$cl->lname}}
                                                                     </option>
                                                               @elseif($cl->businesstype == 'Business')
                                                                     <option value="{{$cl->id}}" {{$isSelected}}>
                                                                     {{$cl->filename}} || {{$cl->company_name}}
                                                                     </option>
                                                               @endif
                                                            @endif
                                                         @endforeach
                                                   </select>
                                                   <a href="{{url('Ganesh-Admin/customer')}}" title="Member" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                   <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                </a>  
                                                </div>
                                             </div>
                                       </div>
                                    </div>
                                 </div>


                                 <div class="lineunder" id="lineunder">
                                    <div class="col-md-12 col-xs-12 type_bond">
                                       <div class="form-tab">
                                          <label class="col-md-4 col-xs-12 pad2">Type Of Quote :<span class="star-required"></span></label>
                                          <div class="col-md-8 col-xs-12 p-0" >
                                             <div class="row">
                                                <div class="col-xs-12">
                                                   <select name="fav_language" id="fav_language" class="form-control category select-box type1" >
                                                      <option value="">Select</option>
                                                      <option value="Insurance" @if($bond->type == 'Insurance') selected @endif>Insurance</option>
                                                      <option value="Bond" @if($bond->type == 'Bond') selected @endif>Bond</option>
                                                   </select>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <?php
                                 $states = DB::table('insurance_bond')
                                             ->leftJoin('insurancecompany', 'insurance_bond.insurance_id', '=', 'insurancecompany.id')
                                             ->select('insurance_bond.*', 'insurancecompany.*')
                                             ->get();

                                 $addedStates = []; // To track unique states
                                 ?>
                                 <div class="col-md-12 col-xs-12 type_bond" @if($bond->type == 'Bond') style="display:block;" @else style="display:none;" @endif>
                                    <div class="form-tab">
                                       <label class="col-md-4 col-xs-12 pad2 ">State : <span class="star-required"></span></label>
                                       <div class="col-md-8 col-xs-12 p-0" >
                                          <div class="row">
                                             <div class="col-xs-12">
                                                <select name="insurance_type_state" id="insurance_type_state" class="form-control category select-box type3" placeholder="Type">                                                    
                                                      <option value="">Select</option>
                                                       <?php foreach ($states as $row): 
                                                         if ($row->type == 'Insurance Company') {
                                                            $stateList = DB::table('business_state')
                                                                              ->where('insurancecompanyid', $row->id)
                                                                              ->pluck('statecode')
                                                                              ->toArray();
                                                         } else {
                                                            $stateList = [$row->bond_state];
                                                         }

                                                         foreach ($stateList as $state) {
                                                            if ($state && !in_array($state, $addedStates)) {
                                                                  $addedStates[] = $state;
                                                                  $selected = (isset($bond) && $bond->state_name == $state) ? 'selected' : '';
                                                                  echo '<option value="'.$state.'" '.$selected.'>'.$state.'</option>';
                                                            }
                                                         }
                                                      endforeach; ?>
                                                </select>                                            
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>                             
                           <div class="col-md-7 responfill">
                              <div class="row lineunder" id="lineunder">
                                 <!-- <div class="col-md-12 col-xs-12 type_bond">
                                    <div class="form-tab">
                                       <label class="col-md-4 col-xs-12 pad2">Quote Type : <span class="star-required"></span></label>
                                       <div class="col-md-7 col-xs-12 p-0" >
                                          <div class="row">
                                             <div class="col-xs-12">
                                                <select name="fav_language" id="fav_language" class="form-control category select-box type1" >
                                                   <option value="">Select</option>
                                                   <option value="Insurance" @if($bond->type == 'Insurance') selected @endif>Insurance</option>
                                                   <option value="Bond" @if($bond->type == 'Bond') selected @endif>Bond</option>
                                                </select>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div> -->
                                 
                                 <div class="col-xs-12" >
                                    <div class="form-tab">
                                       <label class="col-md-4 responsivetype">Type of Policy:</label>
                                       <div class="col-md-7 responsivetype2">
                                          <select name="insurance_type" id="insurance_type" class="form-control category select-box" placeholder="State">
                                             <option value="">Select Type</option>   
                                             <option value="Commercial">Commercial</option>
                                             <option value="Personal">Personal</option>                                 
                                          </select>                                             
                                          @if ($errors->has('insurance_type'))
                                          <span class="help-block">
                                             <strong>{{ $errors->first('insurance_type') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                                 @if($bond->type == 'Insurance') 
                                 <div class="col-xs-12" id="IndustryTypeDiv" >
                                    <div class="form-tab">
                                       <label class="col-md-4 responsivetype">Type Of Industry : </label>
                                       <div class="col-md-7 responsivetype2">
                                          <select id="type_of_industry_blank" class="form-control" placeholder="Type of Industry">
                                             <option value="">Type of Industry</option>
                                          </select>
                                          <select name="type_of_industry_commercial" id="type_of_industry" class="form-control type_of_industry_commercial select-box" placeholder="Type of Industry">
                                             <option value="">Type of Industry</option>
                                             @foreach($industries as $ind)
                                             <option value="{{$ind->id}}">{{$ind->name}}</option>
                                             @endforeach
                                          </select>  
                                          <a href="{{url('Ganesh-Admin/product')}}" title="Product" style="position: absolute; right: -25px; top: 50%; transform: translateY(-50%);">
                                             <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                          </a>                                              
                                          @if ($errors->has('insurance_type'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('insurance_type') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-xs-12" id="InsuranceTypeDiv" >
                                    <div class="form-tab">
                                       <label class="col-md-4 responsivetype">Type Of Insurance : </label>
                                       <div class="col-md-7 responsivetype2">
                                          <select name="type_of_insurance" id="type_of_insurance" class="form-control select-box" placeholder="Type of Insurance">                                                 
                                             <option value="">Type of Insurance</option>
                                          </select>
                                          <a href="{{url('Ganesh-Admin/product')}}" title="Product" style="position: absolute; right: -25px; top: 50%; transform: translateY(-50%);">
                                             <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                          </a> 
                                          @if ($errors->has('insurance_type'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('insurance_type') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                                 @endif
                                 @if($bond->type == 'Bond') 
                                 <?php
                                    $typesofbonds = DB::table('typeofbonds')->where('name', '!=', 'License')->get();
                                 ?>
                                 <div class="col-xs-12">
                                    <div class="form-tab">
                                       <label class="col-md-4 responsivetype">Type of Bond category : </label>
                                       <div class="col-md-7 responsivetype2">
                                          <select name="type_of_industry_commercial_bond" id="type_of_industry_bond" class="form-control type_of_industry_commercial_bond select-box type4" placeholder="Type of Bond">
                                             <option value="">Select</option>
                                                @foreach($typesofbonds as $typesofbond)
                                                <option value="{{$typesofbond->name}}" @if($bond->type_of_insurance_bond == $typesofbond->name) selected @endif>{{$typesofbond->name}}</option>
                                                @endforeach
                                          </select>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-xs-12" >
                                    <div class="form-tab">
                                       <label class="col-md-4 responsivetype">Type of Bond : </label>
                                       <div class="col-md-7 responsivetype2">
                                          <select name="type_of_insurance_bond" id="type_of_insurance_bond" class="form-control select-box type5" placeholder="Type of Insurance">
                                             <option value="">Select</option>                                          
                                          </select>
                                          <input type="hidden" name="type_of_insurance_bonddummy" id="type_of_insurance_bonddummy" class="form-control type5" value="{{$bond->type_of_bond}}">
                                       </div>
                                    </div>
                                 </div>
                                 @endif
                              </div>
                           </div>

                              <!-- <h3 class="quote-title">Quote</h3> -->

                              <!-- <div class="form-tab">

                                 <label class="col-md-3">Commercial :</label>

                                 <div class="col-lg-7 col-md-9">

                                    <div class="row">

                                       <div class="col-md-5">

                                          <select name="residential" id="residential" class="form-control commerce" placeholder="State">

                                                @foreach($bondlist as $bo)

                                                <option @if($bond->residential==$bo->bondname) selected @endif value='{{$bo->bondname}}'>{{$bo->bondname}}</option>

                                                @endforeach

                                          </select>

                                                @if ($errors->has('residential'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('residential') }}</strong>

                                                   </span>

                                                   @endif

                                       </div>

                                    </div>

                                 </div>

                              </div> -->

                              <!-- Auto Insurance -->

                              <div class="auto-main">

                                 <h3 class="quote-title"> Auto Insurance</h3>

                              </div>



                              <!-- Home Insurance -->

                              <div class="home-main">

                                 <h3 class="quote-title"> Home Insurance</h3>

                              </div>

                              

                              <!-- Auto + Home -->

                              <div class="auto-home-main">

                                 <h3 class="quote-title"> Auto + Home</h3>

                              </div>

                              

                              <!-- Boat Insurance -->

                              <div class="boat-main">

                                 <h3 class="quote-title"> Boat Insurance</h3>

                              </div>

                              

                              <!-- Renters Insurance -->

                              <div class="renters-main">

                                 <h3 class="quote-title"> Renters Insurance</h3>

                              </div>



                              <!-- Others Insurance -->

                              <div class="others-main">

                                 <h3 class="quote-title"> Others</h3>

                              </div>



                              <div class="bond-main">

                                 <h3 class="quote-title">Bond Information</h3>

                              

                              <div class="form-tab">

                                 <label class="col-md-3 control-label">State :</label>

                                 <div class="col-md-3">

                                    <select name="state" id="state" class="form-control" placeholder="State" onChange="statlist()">

                                       @if(empty($bond->state))                                

                                       <option value=''>State</option>                                     

                                       @else <option selected value='{{$bond->state}}'>{{$bond->state}}</option>

                                       @endif 

                                       <option value="GA">GA</option>

                                       <option value="AK">AK</option>

                                       <option value="AS">AS</option>

                                       <option value="AZ">AZ</option>

                                       <option value="AR">AR</option>

                                       <option value="CA">CA</option>

                                       <option value="CO">CO</option>

                                       <option value="CT">CT</option>

                                       <option value="DE">DE</option>

                                       <option value="DC">DC</option>

                                       <option value="FM">FM</option>

                                       <option value="FL">FL</option>

                                       <option value="GA">GA</option>

                                       <option value="GU">GU</option>

                                       <option value="HI">HI</option>

                                       <option value="ID">ID</option>

                                       <option value="IL">IL</option>

                                       <option value="IN">IN</option>

                                       <option value="IA">IA</option>

                                       <option value="KS">KS</option>

                                       <option value="KY">KY</option>

                                       <option value="LA">LA</option>

                                       <option value="ME">ME</option>

                                       <option value="MH">MH</option>

                                       <option value="MD">MD</option>

                                       <option value="MA">MA</option>

                                       <option value="MI">MI</option>

                                       <option value="MN">MN</option>

                                       <option value="MS">MS</option>

                                       <option value="MO">MO</option>

                                       <option value="MT">MT</option>

                                       <option value="NE">NE</option>

                                       <option value="NV">NV</option>

                                       <option value="NH">NH</option>

                                       <option value="NJ">NJ</option>

                                       <option value="NM">NM</option>

                                       <option value="NY">NY</option>

                                       <option value="NC">NC</option>

                                       <option value="ND">ND</option>

                                       <option value="MP">MP</option>

                                       <option value="OH">OH</option>

                                       <option value="OK">OK</option>

                                       <option value="OR">OR</option>

                                       <option value="PW">PW</option>

                                       <option value="PA">PA</option>

                                       <option value="PR">PR</option>

                                       <option value="RI">RI</option>

                                       <option value="SC">SC</option>

                                       <option value="SD">SD</option>

                                       <option value="TN">TN</option>

                                       <option value="TX">TX</option>

                                       <option value="UT">UT</option>

                                       <option value="VT">VT</option>

                                       <option value="VI">VI</option>

                                       <option value="VA">VA</option>

                                       <option value="WA">WA</option>

                                       <option value="WV">WV</option>

                                       <option value="WI">WI</option>

                                       <option value="WY">WY</option>

                                    </select>

                                    @if ($errors->has('state'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('state') }}</strong>

                                                   </span>

                                                   @endif

                                 </div>

                              </div>

                              <div class="form-tab">

                                 <label class="col-md-3 control-label">Type of Bond Needed :</label>

                                 <div class="col-md-3">

                                    

                                    <select name="type_of_bond" id="type_of_bond" class="form-control">

                                             @if(empty($bond->type_of_bond))                                

                                             <option value="">Bond</option>                                    

                                             @else <option value='{{$bond->type_of_bond}}'>{{$bond->type_of_bond}}</option>

                                             @endif 

                                    </select>

                                    

                                       

                                       @if ($errors->has('type_of_bond'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('type_of_bond') }}</strong>

                                                   </span>

                                                   @endif

                                 </div>

                              </div>

                              <div class="form-tab">

                                 <label class="col-md-3 control-label">Bond Amount :</label>

                                 <div class="col-md-3">

                                    <input class="form-control numeric1" name="amount" id="amount" value="{{$bond->amount}}" type="text" placeholder="Bond Amount" >

                                       @if ($errors->has('amount'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('amount') }}</strong>

                                                   </span>

                                                   @endif

                                 </div>

                              </div>



                              <!-- <div class="form-tab">

                                 <label class="col-md-3 control-label">Effective Date :</label>

                                 <div class="col-md-3 date">

                                    <div class="input-group input-append date" id="datePicker">

                                 <input class="form-control input-group input-append date" type="text" value="{{$bond->effective_date}}" name="effective_date" id="effective_date" placeholder="Effective Date" >

                                 <span class="input-group-addon add-on"><span class="glyphicon glyphicon-calendar"></span></span>

                                    @if ($errors->has('effective_date'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('effective_date') }}</strong>

                                                   </span>

                                                   @endif

                                            </div>

                                 </div>

                              </div> -->

                                       <div class="form-tab">
                                          <label class="col-md-3  col-xs-12 control-label">Type :</label>
                                          <div class="col-md-7 p-0">
                                             <select class="form-control select-box" name="renewalduedate" id="effective_datess">
                                             <option value="">Select</option>
                                             <option value="Due" {{ $bond->renewalduedate == 'Due' ? 'selected' : '' }}>Due</option>
                                             <option value="Renewal" {{ $bond->renewalduedate == 'Renewal' ? 'selected' : '' }}>Renewal</option>

                                             </select>
                                          </div>
                                       </div>

                                          <div class="form-tab" id="renewal_expiry_date_section"  style="display: {{ $bond->renewalduedate == 'Renewal' ? 'block' : 'none' }};">
                                             <label class="col-md-3 col-xs-12 control-label">Renewal Expiry Date :</label>
                                             <div class="col-md-7 p-0">
                                                <input type="text" class="form-control datepicker opendate" value="{{$bond->renewal_expiry_date}}" placeholder="Renewal Expiry Date" name="renewal_expiry_date" id="renewal_expiry_date">
                                             </div>
                                          </div>

                                          <div class="form-tab" id="due_expiry_date_section" style="display: {{ $bond->renewalduedate == 'Due' ? 'block' : 'none' }};">
                                             <label class="col-md-3 col-xs-12 control-label">Due Date :</label>
                                             <div class="col-md-7 p-0">
                                                <input type="text" class="form-control datepicker opendate" value="{{$bond->due_expiry_date}}" placeholder="Due Date" name="due_expiry_date" id="due_expiry_date">
                                             </div>
                                          </div>
                                      
                                       <div class="form-tab">
                                          <label class="col-md-3 col-xs-12 control-label">Policy Effective Date :</label>
                                          <div class="col-md-7 p-0">
                                             <input type="text" class="form-control datepicker opendate" value="{{$bond->effective_date}}" placeholder="Effective Date" name="effective_date" id="effective_date">
                                          </div>
                                       </div>
                                      <?php  $forms = DB::table('forms')->get(); ?>
                                      <div class="form-tab" style="position: relative;">
                                          <label class="col-md-3 col-xs-12 control-label">Form:</label>
                                          <div class="col-md-6 p-0">
                                             <select class="form-control" name="form_names" id="form_names" style="width: 90%;">
                                                   <option value="" data-description="">Select</option>
                                                   @foreach ($forms as $form)
                                                   <option value="{{ $form->name }}" @if($bond->form_names == $form->name) selected @endif data-description="{{ $form->description }}">
                                                      
                                                      {{ $form->name }}
                                                   </option>
                                                   @endforeach
                                             </select>
                                             <!-- <a id="eye_icon" class="btn-action view-btn eye-icon" href="#" data-toggle="modal" data-target="#formDescriptionModals">
                                                   <i class="fa fa-eye" aria-hidden="true" style="color: #0c80e3;" title="View Form"></i>
                                             </a> -->
                                          </div>
                                       </div>

                                       <!-- Bootstrap Modal -->
                                       <!-- <div class="modal fade" id="formDescriptionModals" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
                                          <div class="modal-dialog" role="document">
                                             <div class="modal-content">
                                                   <div class="modal-header">
                                                      <h5 class="modal-title" id="modalTitle">Form View</h5>
                                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                         <span aria-hidden="true">&times;</span>
                                                      </button>
                                                   </div>
                                                   <div class="modal-body">
                                                      <p id="modalDescription">No description available.</p>
                                                   </div>
                                             </div>
                                          </div>
                                       </div> -->

                              <div class="form-tab">

                                 <label class="col-md-3 control-label">For Whom you need Bond to :<span class="small-text">(Obilgee)</span> :</label>

                                    <div class="col-lg-7 col-md-9">

                                    <input class="form-control" type="text" name="obilgee" value="{{$bond->obilgee}}" id="obilgee" placeholder="Obilgee" >

                                       @if ($errors->has('obilgee'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('obilgee') }}</strong>

                                                   </span>

                                                   @endif

                                    </div>

                              </div>

                              <div class="form-tab">

                                 <label class="col-md-3 control-label">Obilgee's Address :</label>

                                 <div class="col-lg-7 col-md-9">

                                    <input class="form-control" type="text" name="obilgee_address" value="{{$bond->obilgee_address}}" id="obilgee_address" placeholder="Address" >

                                       @if ($errors->has('obilgee_address'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('obilgee_address') }}</strong>

                                                   </span>

                                                   @endif

                                 </div>

                              </div>

                                 

                              <div class="form-tab">

                                 <label class="col-md-3 control-label">Obilgee's City / State / Zip :</label>

                                 <div class="col-lg-7 col-md-9">

                                    <div class="row">

                                       <div class="col-md-4 ">

                                          <input type="text" name="obilgee_city" id="obilgee_city" value="{{$bond->obilgee_city}}" class="form-control" placeholder="City" >

                                                   @if ($errors->has('obilgee_city'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('obilgee_city') }}</strong>

                                                   </span>

                                                   @endif

                                       </div>

                                       <div class="col-md-4 ">

                                          <select name="obilgee_state" id="obilgee_state" class="form-control" placeholder="State">

                                             <option value="GA">GA</option>

                                             <option value="AK">AK</option>

                                             <option value="AS">AS</option>

                                             <option value="AZ">AZ</option>

                                             <option value="AR">AR</option>

                                             <option value="CA">CA</option>

                                             <option value="CO">CO</option>

                                             <option value="CT">CT</option>

                                             <option value="DE">DE</option>

                                             <option value="DC">DC</option>

                                             <option value="FM">FM</option>

                                             <option value="FL">FL</option>

                                             <option value="GA">GA</option>

                                             <option value="GU">GU</option>

                                             <option value="HI">HI</option>

                                             <option value="ID">ID</option>

                                             <option value="IL">IL</option>

                                             <option value="IN">IN</option>

                                             <option value="IA">IA</option>

                                             <option value="KS">KS</option>

                                             <option value="KY">KY</option>

                                             <option value="LA">LA</option>

                                             <option value="ME">ME</option>

                                             <option value="MH">MH</option>

                                             <option value="MD">MD</option>

                                             <option value="MA">MA</option>

                                             <option value="MI">MI</option>

                                             <option value="MN">MN</option>

                                             <option value="MS">MS</option>

                                             <option value="MO">MO</option>

                                             <option value="MT">MT</option>

                                             <option value="NE">NE</option>

                                             <option value="NV">NV</option>

                                             <option value="NH">NH</option>

                                             <option value="NJ">NJ</option>

                                             <option value="NM">NM</option>

                                             <option value="NY">NY</option>

                                             <option value="NC">NC</option>

                                             <option value="ND">ND</option>

                                             <option value="MP">MP</option>

                                             <option value="OH">OH</option>

                                             <option value="OK">OK</option>

                                             <option value="OR">OR</option>

                                             <option value="PW">PW</option>

                                             <option value="PA">PA</option>

                                             <option value="PR">PR</option>

                                             <option value="RI">RI</option>

                                             <option value="SC">SC</option>

                                             <option value="SD">SD</option>

                                             <option value="TN">TN</option>

                                             <option value="TX">TX</option>

                                             <option value="UT">UT</option>

                                             <option value="VT">VT</option>

                                             <option value="VI">VI</option>

                                             <option value="VA">VA</option>

                                             <option value="WA">WA</option>

                                             <option value="WV">WV</option>

                                             <option value="WI">WI</option>

                                             <option value="WY">WY</option>

                                          </select>

                                             @if ($errors->has('obilgee_state'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('obilgee_state') }}</strong>

                                                   </span>

                                                   @endif

                                       </div>

                                       <div class="col-md-4 ">

                                          <input class="form-control" type="text" name="obilgee_zip" value="{{$bond->obilgee_zip}}" id="obilgee_zip" placeholder="Enter zip code" >

                                             @if ($errors->has('obilgee_zip'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('obilgee_zip') }}</strong>

                                                   </span>

                                                   @endif

                                       </div>

                                    </div>

                                 </div>

                              </div>

                              </div>



                              <!-- Business Liability -->

                              <div class="business-main">

                                 <h3 class="quote-title"> Business Liability</h3>

                              </div>



                              <!-- Workman's Company -->

                              <div class="workman-main">

                                 <h3 class="quote-title">Workman's Company</h3>

                              </div>



                              <!-- Professional Liability -->

                              <div class="professional-main">

                                 <h3 class="quote-title"> Professional Liability </h3>

                              </div>

                              

                              <!-- Investment Propert -->

                              <div class="investment-main">

                                 <h3 class="quote-title"> Investment Propert </h3>

                              </div>



                              <!-- Hotel/Motel Insurance -->

                              <div class="motel-main">

                                 <h3 class="quote-title"> Hotel/Motel Insurance </h3>

                              </div>

                              

                              <div class="clearfix"></div>

                              <div id="QuoteForm" style="display:block; border-top: 2px solid rgb(41, 171, 226);margin-top:10px">

                                 <div class="navbar" style="margin-top:10px">

                                    <div class="navbar-inner">

                                       <ul class="nav nav-pills nav-justified nav-tabs">

                                          <li class="active"><a href="#step1" data-toggle="tab" data-step="1" style="border: 2px solid #29abe2; border-radius: 12px;margin-left: 5%;">Applicant Information</a></li>

                                          <li><a href="#step2" data-toggle="tab" data-step="2" style=" border: 2px solid #29abe2;border-radius: 12px;margin-left: 5%;">Insurance Information</a></li>
                                       
                                          <li><a href="#step3" data-toggle="tab" data-step="4" style=" border: 2px solid #29abe2;border-radius: 12px;margin-left: 5%;">Form Information</a></li>
                                    
                                          <li><a href="#step4" data-toggle="tab" data-step="3" style=" border: 2px solid #29abe2;border-radius: 12px;margin-left: 5%;">Result / Submission</a></li>

                                       </ul>

                                    </div>

                                 </div>

                                 <div class="tab-content">

                                    <div class="tab-pane fade in active" id="step1">

                                       <div class="form-tab">

                                          <label class="col-md-3 control-label" style="padding-top: 0px;">Company Name <span class="small-text" style="position: absolute;white-space: nowrap;top: 20px;left: 135px;font-size: 13px !important;">(Legal Name)</span> :</label>

                                          <div class="col-lg-7 col-md-8">

                                             <input type="text" name="company_name" id="company_name" value="{{$bond->company_name}}" class="form-control" placeholder="Company Name">

                                             @if ($errors->has('company_name'))

                                                <span class="help-block">

                                                <strong>{{ $errors->first('company_name') }}</strong>

                                                </span>

                                             @endif

                                          </div>
                                          <div class="col-md-1">
                                             <a href="{{url('Ganesh-Admin/customer')}}" title="Member" target="_blank" style="display: inline-block;">
                                             <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>&nbsp;  
                                             <a href="#" class="refreshClientData" title="Refresh"><i class="fa fa-refresh" aria-hidden="true"></i></a> 
                                          </div>

                                          <div class="col-md-1 " style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>



                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">DBA Name :</label>

                                          <div class="col-lg-7 col-md-9">

                                             <input class="form-control" placeholder="DBA Name" name="dba_name" value="{{$bond->business_name}}" id="dba_name">

                                                @if ($errors->has('dba_name'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('dba_name') }}</strong>

                                                   </span>

                                                @endif

                                          </div>

                                       </div>



                                       <div class="form-tab {{ $errors->has('cont_address') ? ' has-error' : '' }}">

                                          <label class="col-md-3 control-label">Physical Address :</label>

                                          <div class="col-lg-7 col-md-9">

                                             <!-- <textarea class="form-control" rows="1" name="cont_address" id="cont_address">{{$bond->cont_address}}</textarea> -->

                                             <input class="form-control" name="cont_address" id="cont_address" value="{{$bond->cont_address}}">

                                             @if ($errors->has('cont_address'))

                                                      <span class="help-block">

                                                      <strong>{{ $errors->first('cont_address') }}</strong>

                                                      </span>

                                                      @endif

                                          </div>

                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>

                                       <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">

                                          <label class="col-md-3">Country :</label>

                                          <div class="col-lg-7 col-md-9">

                                             <div class="row">

                                                <div class="col-md-4">

                                                   <select name="cont_country" id="countries_states1" data-country="USA"  class="form-control bfh-countries countryId">

                                                      <option value="">Select</option>

                                                      <option value="USA" @if($bond->cont_country == 'USA') selected @endif>USA</option>

                                                      <option value="IND" @if($bond->cont_country == 'IND') selected @endif>IND</option>

                                                   </select>

                                                   @if ($errors->has('country'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('country') }}</strong>

                                                   </span>

                                                   @endif

                                                </div>

                                             </div>

                                          </div>

                                       </div>

                                       <div class="form-tab {{ $errors->has('cont_city') ? ' has-error' : '' }}{{ $errors->has('cont_state') ? ' has-error' : '' }}{{ $errors->has('cont_zip') ? ' has-error' : '' }}">

                                          <label class="col-md-3 control-label">City / State / Zip :</label>

                                          <div class="col-lg-7 col-md-9">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4  {{ $errors->has('cont_city') ? ' has-error' : '' }}">

                                                            <input type="text" name="cont_city" value="{{$bond->cont_city}}" id="cont_city" class="form-control" placeholder="City" >

                                                            @if ($errors->has('cont_city'))

                                                            <span class="help-block">

                                                            <strong>{{ $errors->first('cont_city') }}</strong>

                                                            </span>

                                                            @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4  {{ $errors->has('cont_state') ? ' has-error' : '' }}">

                                                <select id="cont_state" name="cont_state" data-country="countries_states1" data-state="{{$bond->cont_state}}" class="form-control bfh-states" placeholder="State">
                                                
                                                               </select>

                                                               @if ($errors->has('cont_state'))

                                                               <span class="help-block">

                                                               <strong>{{ $errors->first('cont_state') }}</strong>

                                                               </span>

                                                               @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4  {{ $errors->has('cont_zip') ? ' has-error' : '' }}">

                                                   <input type="text" id="cont_zip" value="{{$bond->cont_zip}}" name='cont_zip' class="form-control" placeholder="Zip" >

                                                                  @if ($errors->has('cont_zip'))

                                                                  <span class="help-block">

                                                                  <strong>{{ $errors->first('cont_zip') }}</strong>

                                                                  </span>

                                                                  @endif

                                                </div>



                                             </div>

                                          </div>

                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>

                                       <div class="form-tab {{ $errors->has('cont_telephone_number1') ? ' has-error' : '' }} {{ $errors->has('cont_telephone_type1') ? ' has-error' : '' }}">

                                          <label class="col-md-3 control-label">Telephone 1 :</label>

                                          <div class="col-lg-7 col-md-9">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4 ">

                                                <input class="form-control" type="text" value="{{$bond->cont_telephone_number1}}" name="cont_telephone_number1" id="cont_telephone_number1" placeholder="Telephone" >
                                                <input class="form-control" type="hidden" value="{{$bond->cont_fax}}" name="cont_fax" id="cont_fax">
                                                @if ($errors->has('cont_telephone_number1'))

                                                            <span class="help-block">

                                                            <strong>{{ $errors->first('cont_telephone_number1') }}</strong>

                                                            </span>

                                                            @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4 ">

                                                   <select class="form-control" name="cont_telephone_type1" id="cont_telephone_type1">

                                                      <option value='Mobile' @if($bond->cont_telephone_type1=='Mobile') selected @endif>Mobile</option>

                                                      <option value='Home' @if($bond->cont_telephone_type1=='Home') selected @endif>Home</option>

                                                      <option value='Work' @if($bond->cont_telephone_type1=='Work') selected @endif>Work</option>

                                                      <option value='Office' @if($bond->cont_telephone_type1=='Office') selected @endif>Office</option>

                                                      <option value='Other' @if($bond->cont_telephone_type1=='Other') selected @endif>Other</option>

                                                   </select>

                                                   @if ($errors->has('cont_telephone_type1'))

                                                               <span class="help-block">

                                                               <strong>{{ $errors->first('cont_telephone_type1') }}</strong>

                                                               </span>

                                                               @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4 ">

                                                   <input type="text" class="form-control" value="{{$bond->cont_telephone_ext1}}" id="cont_telephone_ext1" @if($bond->cont_telephone_type1 != 'Office') readOnly @endif  name='cont_telephone_ext1' placeholder="Extension" >

                                                </div>



                                             </div>

                                          </div>

                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>

                                       <div class="form-tab {{ $errors->has('cont_telephone_number2') ? ' has-error' : '' }} {{ $errors->has('cont_telephone_type2') ? ' has-error' : '' }}">

                                          <label class="col-md-3 control-label">Telephone 2 :</label>

                                          <div class="col-lg-7 col-md-9">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4 ">

                                                <input class="form-control" type="text" name="cont_telephone_number2" value="{{$bond->cont_telephone_number2}}" id="cont_telephone_number2" placeholder="Telephone" >

                                                @if ($errors->has('cont_telephone_number2'))

                                                            <span class="help-block">

                                                            <strong>{{ $errors->first('cont_telephone_number2') }}</strong>

                                                            </span>

                                                            @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4 ">

                                                   <select name="cont_telephone_type2" id="cont_telephone_type2" class="form-control" placeholder="">

                                                      <option value='Mobile' @if($bond->cont_telephone_type2=='Mobile') selected @endif>Mobile</option>

                                                      <option value='Home' @if($bond->cont_telephone_type2=='Home') selected @endif>Home</option>

                                                      <option value='Work' @if($bond->cont_telephone_type2=='Work') selected @endif>Work</option>

                                                      <option value='Office' @if($bond->cont_telephone_type2=='Office') selected @endif>Office</option>

                                                      <option value='Other' @if($bond->cont_telephone_type2=='Other') selected @endif>Other</option>

                                                               </select>

                                                               @if ($errors->has('cont_telephone_type2'))

                                                               <span class="help-block">

                                                               <strong>{{ $errors->first('cont_telephone_type2') }}</strong>

                                                               </span>

                                                               @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4 ">

                                                            <input type="text" class="form-control" id="cont_telephone_ext2" @if($bond->cont_telephone_type2 != 'Office') readOnly @endif value="{{$bond->cont_telephone_ext2}}" name='cont_telephone_ext2' placeholder="Extension" >

                                                </div>



                                             </div>

                                          </div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3">Business Email :</label>

                                          <div class="col-lg-7 col-md-9">

                                             <div class="row">

                                                <div class="col-md-8">

                                                   <input type="email" value="{{$bond->business_email}}" class="form-control" onkeyup="FillBilling1(this.form)" id="business_email" name="business_email" placeholder="Email">

                                                   

                                                </div>

                                             </div>

                                          </div>

                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>

                                       <?php

                                       $contact_name = $bond->contact_name;

                                       $contactname_arr = explode(" ",$contact_name);



                                       ?>

                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">Contact Person Name :</label>

                                          <div class="col-lg-7 col-md-9">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4 ">

                                                      <select name="contact_typename" id="contact_typename" class="form-control">

                                                         <option value="mr" @if($contactname_arr[0] == 'mr') selected @endif>Mr.</option>

                                                         <option value="mrs" @if($contactname_arr[0] == 'mrs') selected @endif>Mrs.</option>

                                                         <option value="miss" @if($contactname_arr[0] == 'miss') selected @endif>Miss.</option>

                                                      </select>

                                          

                                                   </div>

                                                   <div class="col-md-4 col-xs-4  {{ $errors->has('contact_fname') ? ' has-error' : '' }}">

                                                      <input type="text" value="{{ isset($contactname_arr[1]) ? $contactname_arr[1] : '' }}"  name="contact_fname" id="contact_fname" class="form-control" placeholder="First Name">

                                                      @if ($errors->has('contact_fname'))

                                                      <span class="help-block">

                                                      <strong>{{ $errors->first('contact_fname') }}</strong>

                                                      </span>

                                                      @endif

                                                   </div>

                                                   <div class="col-md-4 col-xs-4  {{ $errors->has('contact_lname') ? ' has-error' : '' }}">

                                                      <input type="text" value="{{ isset($contactname_arr[2]) ? $contactname_arr[2] : '' }}" name="contact_lname" id="contact_lname" class="form-control" placeholder="Last Name">

                                                      @if ($errors->has('contact_lname'))

                                                      <span class="help-block">

                                                      <strong>{{ $errors->first('contact_lname') }}</strong>

                                                      </span>

                                                      @endif

                                                   </div>

                                                </div>

                                          </div>

                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">Contact Person Mobile :</label>

                                          <div class="col-lg-7 col-md-9">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4 ">

                                                   <input class="form-control" value="{{$bond->cont_mobile}}" type="text" name="cont_mobile" id="cont_mobile" placeholder="Telephone">

                                                   

                                                </div>

                                                <div class="col-md-4 col-xs-4 ">

                                                   <select name="cont_mobile_type" id="cont_mobile_type" class="form-control" placeholder="">

                                                      <option value="Mobile" @if($bond->cont_mobile_type == 'Mobile') selected @endif>Mobile</option>

                                                      <option value="Home" @if($bond->cont_mobile_type == 'Home') selected @endif>Home</option>

                                                      <option value="Work" @if($bond->cont_mobile_type == 'Work') selected @endif>Work</option>

                                                      <option value="Office" @if($bond->cont_mobile_type == 'Office') selected @endif>Office</option>

                                                      <option value="Other" @if($bond->cont_mobile_type == 'Other') selected @endif>Other</option>

                                                   </select>

                                                   @if ($errors->has('cont_mobile_type'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('cont_mobile_type') }}</strong>

                                                   </span>

                                                   @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4 ">

                                                   <input type="text" class="form-control" id="cont_mobile_ext" @if($bond->cont_mobile_type != 'Office') readonly="" @endif value="{{$bond->cont_mobile_ext}}" name="cont_mobile_ext" placeholder="Extension">

                                                </div>

                                             </div>

                                          </div>

                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>

                                       <div class="form-tab">

                                          <div class="col-md-7 col-md-offset-3 text-left">

                                             <input type="checkbox" @if($bond->sameasbusiness == 1) checked @endif placeholder="" id="sameasbusiness" value="1" name="sameasbusiness" onclick="FillBilling(this.form)" class="form-group-checkbox">

                                             <label style="padding-left: 15px;">Same as Business Email</label>

                                          </div>

                                       </div>

                                       <div class="form-tab {{ $errors->has('cont_email') ? ' has-error' : '' }}">

                                          <label class="col-md-3">Email :</label>

                                          <div class="col-lg-7 col-md-9">

                                             <div class="row">

                                                <div class="col-md-8">

                                                   <input type="email" class="form-control" id="cont_email" value="{{$bond->email}}"  name="cont_email" placeholder="Email" >

                                                            @if ($errors->has('cont_email'))

                                                            <span class="help-block">

                                                            <strong>{{ $errors->first('email') }}</strong>

                                                            </span>

                                                            @endif

                                                </div>

                                             </div>

                                          </div>

                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3">Status : </label>

                                          <div class="col-lg-7 col-md-9">

                                             <div class="row">

                                                <div class="col-md-4">

                                                      <select name="status" id="status" class="form-control @if ($bond->status == '0') Red @else Green @endif">

                                                         <option value="0" class="Red"

                                                            @if ($bond->status == '0') selected @endif>Inactive

                                                         </option>

                                                         <option value="1" class="Green"

                                                            @if ($bond->status == '1') selected @endif>Active

                                                         </option>

                                                      </select>

                                                </div>

                                             </div>

                                          </div>

                                       </div>

                                       <div class="row">

                                          <div class="col-md-12 col-xs-12">
                                          <ul class="pager wizard">

                                                <li class="st_next next"><a href="#step2" data-toggle="tab" data-step="2" class="activebtn next_btn">Next >>></a></li>

                                                </ul>
                                          </div>

                                       </div>

                                    </div>

                                    @if($bond->type == "Insurance")

                                    <div class="tab-pane fade" id="step2">

                                    <div class="form-tab">
                                          <label class="col-md-3  col-xs-12 control-label">Type :</label>
                                          <div class="col-md-3 p-0">
                                             <select class="form-control select-box" name="renewalduedate" id="effective_dates">
                                             <option value="">Select</option>
                                             <option value="New" {{ $bond->renewalduedate == 'New' ? 'selected' : '' }}>New</option>
                                             <option value="Renewal" {{ $bond->renewalduedate == 'Renewal' ? 'selected' : '' }}>Renewal</option>

                                             </select>
                                          </div>
                                           <label class="col-md-2 control-label">Type of Insurance :</label>

                                          <div class="col-lg-3 col-md-9 p-0">

                                             <input type="text" id="type_of_insurance1" class="form-control" placeholder="Type of Insurance" readonly>

                                          </div>
                                       </div>

                                           <div class="form-tab">
                                             <label class="col-md-3 col-xs-12 control-label">Policy Effective Date :</label>
                                             <div class="col-md-3 p-0">
                                                <input type="text" class="form-control datepicker opendate" value="{{$bond->effective_date}}" placeholder="Effective Date" name="effective_date" id="effective_date">
                                             </div>
                                                <?php if($bond->renewalduedate=="Renewal"){ ?>
                                                   <div class="" id="renewal_expiry_date_sections" style="display: {{ $bond->renewalduedate == 'Renewal' ? 'block' : 'none' }};">
                                                         <label class="col-md-2 col-xs-12 control-label">Renewal Expiry Date :</label>
                                                         <div class="col-md-3 p-0">
                                                            <input type="text" class="form-control datepicker opendate" value="{{$bond->renewal_expiry_date}}" placeholder="Renewal Expiry Date" name="renewal_expiry_date" id="renewal_expiry_date">
                                                         </div>
                                                   </div>
                                               <?php }elseif($bond->renewalduedate=="new"){?>
                                                <div class="" id="due_expiry_date_sections" style="display: {{ $bond->renewalduedate == 'new' ? 'block' : 'none' }};">
                                                      <label class="col-md-2 col-xs-12 control-label">Due Date :</label>
                                                      <div class="col-md-3 p-0">
                                                         <input type="text" class="form-control datepicker opendate" value="{{$bond->due_expiry_date}}" placeholder="Due Date" name="due_expiry_date" id="due_expiry_date">
                                                      </div>
                                                </div>
                                                <?php } ?>
                                          </div>

                                          <?php  $forms = DB::table('forms')->where('aggtypes','Quote Form')->get(); ?>
                                       <div class="form-tab" style="position: relative;">
                                          <label class="col-md-3 col-xs-12 control-label">Form:</label>
                                          <div class="col-md-6 p-0">
                                             <select class="form-control select-box getquotefromdata" name="form_name" id="form_name" style="width: 100%;">
                                                   <option value="" data-description="">Select</option>
                                                   @foreach ($forms as $form)
                                                   <option value="{{ $form->name }}"
                                                      data-description="{{ $form->description }}">
                                                   {{ $form->formno }} ({{ $form->name }})
                                             </option>
                                                   @endforeach
                                             </select>
                                             
                                             <a id="eye_icon" class="btn-action view-btn eye-icon" href="#" data-toggle="modal" data-target="#formDescriptionModal">
                                                <i class="fa fa-eye" aria-hidden="true" style="color: #0c80e3;" title="View Form"></i>
                                             </a>

                                             <a href="{{url('Ganesh-Admin/forms')}}" title="Agreement Forms" style="position: absolute; right: -53px; top: 50%; transform: translateY(-50%);">
                                                <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                             </a>
                                          </div>
                                       </div>    
 
                                       <!-- form 37 -->

                                       <div class="form-tab" id="nameds" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">NAMED INSURED :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="named" name="named" class="form-control" placeholder="NAMED INSURED" >
                                          </div>
                                          <!-- <label class="col-md-2 control-label">CONTACT NAME :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="named1" name="named1" class="form-control" placeholder="CONTACT NAME" > 
                                          </div> -->
                                       </div>

                                       <div class="form-tab" id="nameds2" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">CARRIER :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="named2" name="named2" class="form-control" placeholder="CARRIER" >
                                          </div>
                                          <label class="col-md-2 control-label">NAIC CODE :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="named3" name="named3" class="form-control numericvalue" placeholder="NAIC CODE" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="nameds4" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">APPROVED BY :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="named4" name="named4" class="form-control" placeholder="APPROVED BY" >
                                          </div>
                                          <label class="col-md-2 control-label">CODE :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="named5" name="named5" class="form-control numericvalue" placeholder="CODE" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="nameds6" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">SUBCODE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="named6" name="named6" class="form-control numericvalue" placeholder="SUBCODE" >
                                          </div>
                                          <label class="col-md-2 control-label">CANCELLATION DATE START:</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="named7" name="named7" class="form-control datepicker" placeholder="CANCELLATION DATE" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="nameds8" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">CANCELLATION DATE END :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="named8" name="named8" class="form-control datepicker" placeholder="CANCELLATION DATE END" >
                                          </div>
                                          <label class="col-md-2 control-label">AMOUNT RECEIVED $:</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="named9" name="named9" class="form-control numericvalue" placeholder="CODECODE" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="nameds10" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">AMOUNT RECEIVED BY :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="named10" name="named10" class="form-control" placeholder="AMOUNT RECEIVED BY" >
                                          </div>
                                          <label class="col-md-2 control-label">PRODUCER :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="named11" name="named11" class="form-control" placeholder="PRODUCER" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="nameds12" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">WITNESS :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="named12" name="named12" class="form-control" placeholder="WITNESS" >
                                          </div>
                                          <label class="col-md-2 control-label">DATE AND TIME :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="named13" name="named13" class="form-control datepicker" placeholder="DATE AND TIME" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="nameds14" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">APPLICANT'S SIGNATURE : </label>
                                          <div class="col-md-3 showrejectreason">
                                             <div id="tssignature-pad" name="tssignature" class="tssignature-pad">
                                                   <div class="tssignature-pad-body">
                                                      <canvas></canvas>
                                                   </div>
                                                   <div class="tssignature-pad-footer">
                                                      <button type="button" id="clear-tssignature">Clear</button>
                                                   </div>
                                             </div>
                                          </div>
                                          <input type="hidden" name="tssignature" id="tssignature-data">
                                       </div>
                                    </br></br></br>

                                       <!-- form 25 -->  

                                       <div class="form-tab" id="insurers" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">INSURER A :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer" name="insurer" class="form-control" placeholder="INSURER A" >
                                          </div>
                                          <label class="col-md-2 control-label">INSURER B :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="insurer1" name="insurer1" class="form-control" placeholder="INSURER B" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insurers10" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">INSURER C :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer10" name="insurer10" class="form-control" placeholder="INSURER C" >
                                          </div>
                                          <label class="col-md-2 control-label">INSURER D :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="insurer11" name="insurer11" class="form-control" placeholder="INSURER D" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insurers26" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">INSURER E :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer26" name="insurer26" class="form-control" placeholder="INSURER E" >
                                          </div>
                                          <label class="col-md-2 control-label">INSURER F :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="insurer27" name="insurer27" class="form-control" placeholder="INSURER F" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insurers2" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">CERTIFICATE NUMBER :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer2" name="insurer2" class="form-control numericvalue" placeholder="CERTIFICATE NUMBER" >
                                          </div>
                                          <label class="col-md-2 control-label">REVISION NUMBER :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="insurer3" name="insurer3" class="form-control numericvalue" placeholder="REVISION NUMBER" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insurers4" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">COMMERCIAL GENERAL LIABILITY :</label>
                                          <div class="col-md-3 p-0">
                                          <select class="form-control select-box" name="insurer4" id="insurer4">
                                             <option value="">Select</option>
                                             <option value="CLAIMS-MADE">CLAIMS-MADE</option>
                                             <option value="OCCUR">OCCUR</option>
                                          </select> 
                                          </div>
                                          <label class="col-md-2 control-label">GEN'L AGGREGATE LIMIT APPLIES PER :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <select class="form-control select-box" name="insurer5" id="insurer5">
                                             <option value="">Select</option>
                                             <option value="POLICY">POLICY</option>
                                             <option value="PROJECT">PROJECT</option>
                                             <option value="LOC">LOC</option>
                                             <option value="OTHER">OTHER</option>
                                          </select>
                                          </div>
                                       </div> 

                                       <div class="form-tab" id="insurers6" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">AUTOMOBILE LIABILITY :</label>
                                          <div class="col-md-3 p-0">
                                          <select class="form-control select-box" name="insurer6" id="insurer6">
                                             <option value="">Select</option>
                                             <option value="ANY AUTO">ANY AUTO</option>
                                             <option value="OWNED AUTOS ONLY">OWNED AUTOS ONLY</option>
                                             <option value="HIRED AUTOS ONLY">HIRED AUTOS ONLY</option>
                                             <option value="SCHEDULED AUTOS">SCHEDULED AUTOS</option>
                                             <option value="NON-OWNED AUTOS ONLY">NON-OWNED AUTOS ONLY</option>
                                          </select>                                          </div>
                                          <label class="col-md-2 col-xs-12 control-label">AUTHORIZED REPRESENTATIVE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer7" name="insurer7" class="form-control" placeholder="AUTHORIZED REPRESENTATIVE" />
                                          </div>
                                       </div> 

                                       <div class="form-tab" id="insurers8" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">EACH OCCURRENCE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer8" name="insurer8" class="form-control" placeholder="EACH OCCURRENCE" />                                        
                                       </div>
                                          <label class="col-md-2 col-xs-12 control-label">INSRLTR :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer9" name="insurer9" class="form-control" placeholder="INSRLTR" />
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insurers12" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">DAMAGE TO RENTED PREMISES :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer12" name="insurer12" class="form-control" placeholder="DAMAGE TO RENTED PREMISES" />                                        
                                       </div>
                                          <label class="col-md-2 col-xs-12 control-label">PERSONAL & ADV INJURY :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer13" name="insurer13" class="form-control" placeholder="PERSONAL & ADV INJURY" />
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insurers14" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">GENERAL AGGREGATE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer14" name="insurer14" class="form-control" placeholder="GENERAL AGGREGATE" />                                        
                                       </div>
                                          <label class="col-md-2 col-xs-12 control-label">PRODUCTS - COMP/OP AGG :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer15" name="insurer15" class="form-control" placeholder="PRODUCTS - COMP/OP AGG" />
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insures16" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">COMBINED SINGLE LIMIT (Ea accident) :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer16" name="insurer16" class="form-control" placeholder="COMBINED SINGLE LIMIT (Ea accident)" />                                        
                                       </div>
                                          <label class="col-md-2 col-xs-12 control-label">BODILY INJURY (Per person) :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer17" name="insurer17" class="form-control" placeholder="BODILY INJURY (Per person)" />
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insurers18" style="display: none;">
                                          <label class="col-md-3 col-xs-12 control-label">PROPERTY DAMAGE Per accident :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer18" name="insurer18" class="form-control" placeholder="PROPERTY DAMAGE Per accident" />                                        
                                       </div>
                                          <label class="col-md-2 col-xs-12 control-label">WORKERS COMPENSATION :</label>
                                          <div class="col-md-3 p-0">
                                          <select class="form-control select-box" name="insurer19" id="insurer19">
                                             <option value="">Select</option>
                                             <option value="PER">PER</option>
                                             <option value="STATUTEOTHER">STATUTEOTHER</option>
                                          </select>
                                          </div>
                                       </div>   

                                       <div class="form-tab" id="insurers20" style="display: none;">
                                          <label class="col-md-3 col-xs-12 control-label">ANYPROPRIET :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer20" name="insurer20" class="form-control" placeholder="ANYPROPRIET" />                                        
                                       </div>
                                          <label class="col-md-2 col-xs-12 control-label">E.L. DISEASE - EA EMPLOYEE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer21" name="insurer21" class="form-control" placeholder="E.L. DISEASE - EA EMPLOYEE" />
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insurers22" style="display: none;">
                                          <label class="col-md-3 col-xs-12 control-label">E.L. DISEASE - POLICY LIMIT :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer22" name="insurer22" class="form-control" placeholder="E.L. DISEASE - POLICY LIMIT" />                                        
                                       </div>
                                          <label class="col-md-2 col-xs-12 control-label">DESCRIPTION OF OPERATIONS :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer23" name="insurer23" class="form-control" placeholder="DESCRIPTION OF OPERATIONS" />
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insurers24" style="display: none;">
                                          <label class="col-md-3 col-xs-12 control-label">ERTIFICATE HOLDER :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer24" name="insurer24" class="form-control" placeholder="ERTIFICATE HOLDER" />                                        
                                       </div>
                                          <label class="col-md-2 col-xs-12 control-label">AUTHORIZED REPRESENTATIVE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer25" name="insurer25" class="form-control" placeholder="AUTHORIZED REPRESENTATIVE" />
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insurers28" style="display: none;">
                                          <label class="col-md-3 col-xs-12 control-label">MED EXP (Any one person) :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer28" name="insurer28" class="form-control" placeholder="MED EXP (Any one person)" />                                        
                                       </div>
                                          <label class="col-md-2 col-xs-12 control-label">BODILY INJURY (Per accident) :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="insurer29" name="insurer29" class="form-control" placeholder="BODILY INJURY (Per accident)" />
                                          </div>
                                       </div>

                                       <div class="form-tab" id="insurers30" style="display: none;">
                                          <label class="col-md-3 col-xs-12 control-label">E.L. EACH ACCIDENT :</label>
                                          <div class="col-md-5 p-0">
                                          <input type="text" id="insurer30" name="insurer30" class="form-control" placeholder="E.L. EACH ACCIDENT" />                                        
                                       </div>
                                       </div>
                                       
                                       <!-- form 140 data -->

                                       <div class="form-tab" id="premisess" style="display: none;">
                                          <label class="col-md-6  col-xs-12 control-label">PREMISES INFORMATION :</label>                                          
                                       </div>

                                       <div class="form-tab" id="premis" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">PREMISES :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fpremises" name="fpremises" class="form-control" placeholder="PREMISES" >
                                          </div>
                                          <label class="col-md-2 control-label">STREET ADDRESS :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="street" name="street" class="form-control" placeholder="STREET ADDRESS" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fbuildings" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">BUILDING :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fbuilding" name="fbuilding" class="form-control" placeholder="BUILDING" >
                                          </div>
                                          <label class="col-md-2 control-label">BLDG DESCRIPTION :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="bdescription" name="bdescription" class="form-control" placeholder="BLDG DESCRIPTION" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="sbinsurances" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">SUBJECT OF INSURANCE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="sbinsurance" name="sbinsurance" class="form-control numericvalue" placeholder="SUBJECT OF INSURANCE" >
                                          </div>
                                          <label class="col-md-2 control-label">AMOUNT :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="famount" name="famount" class="form-control numericvalue" placeholder="AMOUNT"> 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="coinss" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">COINS % :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="coins" name="coins" class="form-control numericvalue" placeholder="COINS %" >
                                          </div>
                                          <label class="col-md-2 control-label">VALUATION :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="valuation" name="valuation" class="form-control numericvalue" placeholder="VALUATION" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="causelos" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">CAUSES OF LOSS :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="causeloss" name="causeloss" class="form-control numericvalue" placeholder="CAUSES OF LOSS" >
                                          </div>
                                          <label class="col-md-2 control-label">INFLATION GUARD % :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="inflation" name="inflation" class="form-control numericvalue" placeholder="INFLATION GUARD %" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="deds" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">DED :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="ded" name="ded" class="form-control numericvalue" placeholder="DED" >
                                          </div>
                                          <label class="col-md-2 control-label">BLKT :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="blkt" name="blkt" class="form-control" placeholder="BLKT" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fconditions" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">FORMS AND CONDITIONS TO APPLY :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fcondition" name="fcondition" class="form-control" placeholder="FORMS AND CONDITIONS TO APPLY" >
                                          </div>
                                       </div>

                                       <div class="form-tab" id="adinformation" style="display: none;">
                                          <label class="col-md-6  col-xs-12 control-label">ADDITIONAL INFORMATION :</label>                                          
                                       </div>

                                       <div class="form-tab" id="fcoverages" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">SPOILAGE COVERAGE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fcoverage" name="fcoverage" class="form-control" placeholder="SPOILAGE COVERAGE" >
                                          </div>
                                          <label class="col-md-2 control-label">DESCRIPTION OF PROPERTY COVERED :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="pdescription" name="pdescription" class="form-control" placeholder="DESCRIPTION OF PROPERTY COVERED" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="flimits" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">LIMIT $:</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="flimit" name="flimit" class="form-control numericvalue" placeholder="LIMIT $" >
                                          </div>
                                          <label class="col-md-2 control-label">DEDUCTIBLE $:</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="deductible" name="deductible" class="form-control numericvalue" placeholder="DEDUCTIBLE $" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="refrigs" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">REFRIG MAINT AGREEMENT :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="refrig" name="refrig" class="form-control numericvalue" placeholder="REFRIG MAINT AGREEMENT" >
                                          </div>
                                          <label class="col-md-2 control-label">OPTIONS :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <select class="form-control select-box" name="breakdown" id="breakdown">
                                             <option value="">Select</option>
                                             <option value="BREAKDOWN OR CONTAMINATION">BREAKDOWN OR CONTAMINATION</option>
                                             <option value="POWER OUTAGE">POWER OUTAGE</option>
                                             <option value="SELLING PRICE">SELLING PRICE</option>
                                             </select>
                                          </div>
                                       </div>

                                       <div class="form-tab" id="sinkholes" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">SINKHOLE COVERAGE :</label>
                                          <div class="col-md-3 p-0">
                                          <select class="form-control select-box" name="sinkhole" id="sinkhole">
                                             <option value="">Select</option>
                                             <option value="ACCEPT COVERAGE">ACCEPT COVERAGE</option>
                                             <option value="REJECT COVERAGE">REJECT COVERAGE</option>
                                          </select>                                          </div>
                                          <label class="col-md-2 control-label">PROPERTY HAS BEEN DESIGNATED AN HISTORICAL LANDMARK :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="propertys" name="propertys" class="form-control" placeholder="PROPERTY HAS BEEN DESIGNATED AN HISTORICAL LANDMARK" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fsides" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">OF OPEN SIDES ON STRUCTURE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fside" name="fside" class="form-control" placeholder="OF OPEN SIDES ON STRUCTURE:" >
                                          </div>
                                          <label class="col-md-2 control-label">CONSTRUCTION TYPE :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fconstruction" name="fconstruction" class="form-control" placeholder="CONSTRUCTION TYPE" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fdistances" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">DISTANCE TO HYDRANT :</label>
                                          <div class="col-md-1 p-0">
                                          <input type="text" id="fdistance" name="fdistance" class="form-control numericvalue" placeholder="FT">
                                          </div>

                                          <div class="col-md-2 p-0">
                                          <input type="text" id="fdistance1" name="fdistance1" class="form-control numericvalue" placeholder="MI">
                                          </div>

                                          <label class="col-md-2 control-label">FIRE DISTRICT :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fdistric" name="fdistric" class="form-control" placeholder="FIRE DISTRICT" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fnumbers" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">CODE NUMBER :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fnumber" name="fnumber" class="form-control numericvalue" placeholder="CODE NUMBER" >
                                          </div>
                                          <label class="col-md-2 control-label">PROT CL :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fprot" name="fprot" class="form-control" placeholder="PROT CL" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="storie" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">STORIES :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="stories" name="stories" class="form-control numericvalue" placeholder="STORIES" >
                                          </div>
                                          <label class="col-md-2 control-label"> BASM'TS :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fbasm" name="fbasm" class="form-control numericvalue" placeholder=" BASM'TS" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fbuilts" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">YR BUILT :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fbuilt" name="fbuilt" class="form-control numericvalue" placeholder="YR BUILT" >
                                          </div>
                                          <label class="col-md-2 control-label">TOTAL AREA :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="ftotal" name="ftotal" class="form-control numericvalue" placeholder="TOTAL AREA" > 
                                          </div>
                                       </div>


                                       <div class="form-tab" id="fbldgs" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">BLDG CODE GRADE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fbldg" name="fbldg" class="form-control numericvalue" placeholder="BLDG CODE GRADE" >
                                          </div>
                                          <label class="col-md-2 control-label">TAX CODE :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="ftaxcode" name="ftaxcode" class="form-control numericvalue" placeholder="TAX CODE" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="froofs" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">ROOF TYPE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="froof" name="froof" class="form-control numericvalue" placeholder="ROOF TYPE" >
                                          </div>
                                          <label class="col-md-2 control-label">OTHER OCCUPANCIES :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fother" name="fother" class="form-control" placeholder="OTHER OCCUPANCIES" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fwinds" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">WIND CLASS :</label>
                                          <div class="col-md-3 p-0">
                                          <select class="form-control select-box" name="fwind" id="fwind">
                                             <option value="">Select</option>
                                             <option value="RESISTIVE  ">RESISTIVE  </option>
                                             <option value="SEMI- RESISTIVE">SEMI- RESISTIVE</option>
                                          </select>
                                          </div>
                                          <label class="col-md-2 control-label">HEATING SOURCE INCL WOODBURNING STOVE OR FIREPLACE INSERT :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fboiler" name="fboiler" class="form-control" placeholder="MANUFACTURER" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fboiler1" name="fboiler1" class="form-control" placeholder="DATE INSTALLED" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fprimarys" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">PRIMARY HEAT :</label>
                                          <div class="col-md-3 p-0">
                                          <select class="form-control select-box" name="fprimary" id="fprimary">
                                             <option value="">Select</option>
                                             <option value="BOILER ">BOILER </option>
                                             <option value="SOLID FUEL">SOLID FUEL</option>
                                          </select>                                          </div>
                                          <label class="col-md-2 control-label">BOILER, IS INSURANCE PLACED ELSEWHERE? :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="finsurance" name="finsurance" class="form-control" placeholder="BOILER, IS INSURANCE PLACED ELSEWHERE?" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fsecondarys" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">SECONDARY HEAT :</label>
                                          <div class="col-md-3 p-0">
                                          <select class="form-control select-box" name="fsecondary" id="fsecondary">
                                             <option value="">Select</option>
                                             <option value="BOILER ">BOILER </option>
                                             <option value="SOLID FUEL">SOLID FUEL</option>
                                          </select>                                          </div>
                                          <label class="col-md-2 control-label">BOILER, IS INSURANCE PLACED ELSEWHERE? :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fplaced" name="fplaced" class="form-control" placeholder="BOILER, IS INSURANCE PLACED ELSEWHERE?" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="frights" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">RIGHT EXPOSURE & DISTANCE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fright" name="fright" class="form-control numericvalue" placeholder="RIGHT EXPOSURE & DISTANCE" >
                                          </div>
                                          <label class="col-md-2 control-label">LEFT EXPOSURE & DISTANCE :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fexposure" name="fexposure" class="form-control" placeholder="LEFT EXPOSURE & DISTANCE" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fdistancess" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">FRONT EXPOSURE & DISTANCE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fdistances" name="fdistances" class="form-control numericvalue" placeholder="FRONT EXPOSURE & DISTANCE" >
                                          </div>
                                          <label class="col-md-2 control-label">REAR EXPOSURE & DISTANCE :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="frear" name="frear" class="form-control" placeholder="REAR EXPOSURE & DISTANCE" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fburglars" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">BURGLAR ALARM TYPE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fburglar" name="fburglar" class="form-control numericvalue" placeholder="BURGLAR ALARM TYPE" >
                                          </div>
                                          <label class="col-md-2 control-label">CERTIFICATE  :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fcertificate" name="fcertificate" class="form-control" placeholder="CERTIFICATE " > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fdates" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">EXPIRATION DATE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fdate" name="fdate" class="form-control datepicker">
                                          </div>
                                          <label class="col-md-2 control-label">BUILDING IMPROVEMENTS :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <select class="form-control select-box" name="fdeductibles" id="fdeductibles">
                                             <option value="">Select</option>
                                             <option value="CENTRAL STATION">CENTRAL STATION</option>
                                             <option value="WITH KEYS">WITH KEYS</option>
                                             <option value="LOCAL GONG">LOCAL GONG</option>
                                          </select>                                          </div>
                                       </div>

                                       <div class="form-tab" id="falarms" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">BURGLAR ALARM INSTALLED AND SERVICED BY :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="falarm" name="falarm" class="form-control" placeholder="BURGLAR ALARM INSTALLED AND SERVICED BY" >
                                          </div>
                                          <label class="col-md-2 control-label">EXTENT :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fextent" name="fextent" class="form-control" placeholder="EXTENT" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fgrades" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">GRADE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fgrade" name="fgrade" class="form-control" placeholder="GRADE" >
                                          </div>
                                          <label class="col-md-2 control-label">GUARDS 1 WATCHMEN :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fguards" name="fguards" class="form-control" placeholder="GUARDS 1 WATCHMEN" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fpremisess" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">PREMISES FIRE PROTECTION :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fpremises" name="fpremises" class="form-control numericvalue" placeholder="PREMISES FIRE PROTECTION" >
                                          </div>
                                          <label class="col-md-2 control-label">% SPRNK :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fsprink" name="fsprink" class="form-control numericvalue" placeholder="% SPRNK" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fmanus" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">FIRE ALARM MANUFACTURER :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fmanu" name="fmanu" class="form-control numericvalue" placeholder="FIRE ALARM MANUFACTURER" >
                                          </div>
                                          <label class="col-md-2 control-label">INTEREST :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <select class="form-control select-box" name="fintrest" id="fintrest">
                                             <option value="">Select</option>
                                             <option value="LOSS PAYEE">LOSS PAYEE</option>
                                             <option value="MORTGAGEE">MORTGAGEE</option>
                                            
                                          </select>              
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fsdranks" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">NAME AND ADDRESS RANK :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fsdrank" name="fsdrank" class="form-control" placeholder="NAME AND ADDRESS RANK:" >
                                          </div>
                                          <label class="col-md-2 control-label">REFERENCE 1 LOAN :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="frefrences" name="frefrences" class="form-control numericvalue" placeholder="REFERENCE 1 LOAN" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="flocationss" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">LOCATION :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="flocations" name="flocations" class="form-control" placeholder="LOCATION" >
                                          </div>
                                          <label class="col-md-2 control-label">BUILDING :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fbuild" name="fbuild" class="form-control" placeholder="BUILDING" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fitemcs" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">ITEM CLAASS :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fitemc" name="fitemc" class="form-control" placeholder="ITEM CLAASS" >
                                          </div>
                                          <label class="col-md-2 control-label">ITEM :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fitmvs" name="fitmvs" class="form-control" placeholder="ITEM" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fitdescrs" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">ITEM DESCRIPTION :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fitdescr" name="fitdescr" class="form-control" placeholder="ITEM DESCRIPTION" >
                                          </div>
                                          <label class="col-md-2 control-label">HISTORICAL LANDMARK :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="fhistrical" name="fhistrical" class="form-control" placeholder="HISTORICAL LANDMARK" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fremarks" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">REMARK :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <textarea class="form-control" name="fremark" id="fremark"></textarea>
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="fremarks2" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">REMARKS :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <textarea class="form-control" name="fremark2" id="fremark2"></textarea>
                                          </div>                                     
                                       </div>

                                      <!-- form 126 data -->
                                       <div class="form-tab" id="coverage" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">COVERAGES :</label>
                                          <div class="col-md-3 p-0">
                                             <select class="form-control select-box select2" name="coverages" id="coverages" multiple>
                                             <option value="">Select</option>
                                             <option value="CLAIMS MADE">CLAIMS MADE</option>
                                             <option value="OCCURRENCE">OCCURRENCE</option>
                                             <option value="OWNER'S & CONTRACTOR'S PROTECTIVE">OWNER'S & CONTRACTOR'S PROTECTIVE</option>
                                             </select>
                                          </div>
                                          <label class="col-md-2 control-label">DEDUCTIBLES :</label>
                                          <div class="col-lg-3 col-md-9 p-0">

                                          <select class="form-control select-box" name="deductibles" id="deductibles">
                                             <option value="">Select</option>
                                             <option value="PROPERTY DAMAGE">PROPERTY DAMAGE</option>
                                             <option value="BODILY INJURY">BODILY INJURY</option>
                                             <option value="PER CLAIM">PER CLAIM</option>
                                             <option value="PER OCCURRENCE">PER OCCURRENCE</option>
                                             </select>

                                          </div>
                                       </div>

                                       <div class="form-tab" id="limits" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">LIMIT APPLIES PER :</label>
                                          <div class="col-md-3 p-0">
                                             <select class="form-control select-box select2" name="limit" id="limit" multiple>
                                             <option value="">Select</option>
                                             <option value="POLICY">POLICY</option>
                                             <option value="LOCATION ">LOCATION </option>
                                             <option value="PROJECT  ">PROJECT  </option>
                                             <option value="OTHER  ">OTHER  </option>
                                             </select>
                                          </div>
                                          <label class="col-md-2 control-label">GENERAL AGGREGATE :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="GENERALAGGREGATE" name="generalaggegate" class="form-control" placeholder="GENERAL AGGREGATE" >
                                          </div>
                                       </div>

                                       <div class="form-tab" id="limitss" style="display: none;">
                                          <label class="col-md-6  col-xs-12 control-label">LIMITS INFORMATION:</label>                                          
                                       </div> 

                                       <div class="form-tab" id="product" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">PRODUCTS & COMPLETED OPERATIONS AGGREGATE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="products" name="products" class="form-control" placeholder="PRODUCTS & COMPLETED OPERATIONS AGGREGATE" >
                                          </div>
                                          <label class="col-md-2 control-label">PERSONAL & ADVERTISING INJURY :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="ADVERTISING" name="advertising" class="form-control" placeholder="PERSONAL & ADVERTISING INJURY" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="OCCURRENCES" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">EACH OCCURRENCE :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="OCCURRENCEE" name="occurrence" class="form-control" placeholder="EACH OCCURRENCE" >
                                          </div>
                                          <label class="col-md-2 control-label">DAMAGE TO RENTED PREMISES (Each occurrence) :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="DAMAGE" name="damage" class="form-control" placeholder="DAMAGE TO RENTED PREMISES" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="MEDICALS" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">MEDICAL EXPENSE (Any one person) :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="MEDICAL" name="medical" class="form-control" placeholder="MEDICAL EXPENSE" >
                                          </div>
                                          <label class="col-md-2 control-label">EMPLOYEE BENEFITS :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="EMPLOYEE" name="employee" class="form-control" placeholder="EMPLOYEE BENEFITS" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="premise" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">PREMISES/OPERATIONS :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="PREMISES" name="premises" class="form-control" placeholder="PREMISES/OPERATIONS" >
                                          </div>
                                          <label class="col-md-2 control-label">PRODUCTS :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="PPRODUCTS" name="pproducts" class="form-control" placeholder="PRODUCTS" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="others" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">OTHER :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="OTHER" name="other" class="form-control" placeholder="MEDICAL EXPENSE" >
                                          </div>
                                          <label class="col-md-2 control-label">OTHER COVERAGES, RESTRICTIONS :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="RESTRICTIONS" name="restrictions" class="form-control" placeholder="OTHER COVERAGES, RESTRICTIONS" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="schedule" style="display: none;">
                                          <label class="col-md-6  col-xs-12 control-label">SCHEDULE OF HAZARDS INFORMATION:</label>                                          
                                       </div>  

                                       <div class="form-tab" id="locs" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">#LOC :</label>
                                          <div class="col-md-2 p-0">
                                          <input type="text" id="loc" name="loc" maxlength="10" class="form-control numericvalue" placeholder="LOC" >
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="loc1" name="loc1" maxlength="10" class="form-control numericvalue" placeholder="LOC" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="loc2" name="loc2" maxlength="10" class="form-control numericvalue" placeholder="LOC" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="hazs" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">#HAZ :</label>
                                          <div class="col-md-2 p-0">
                                          <input type="text" id="haz" name="haz" maxlength="10" class="form-control numericvalue" placeholder="HAZ" >
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="haz1" name="haz1" maxlength="10" class="form-control numericvalue" placeholder="HAZ" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="haz2" name="haz2" maxlength="10" class="form-control numericvalue" placeholder="HAZ" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="classcodes" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">#CLASS CODE :</label>
                                          <div class="col-md-2 p-0">
                                          <input type="text" id="classcode" name="classcode" maxlength="10" class="form-control numericvalue" placeholder="LOCLASS CODEC" >
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="classcode1" name="classcode1" maxlength="10" class="form-control numericvalue" placeholder="CLASS CODE" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="classcode2" name="classcode2" maxlength="10" class="form-control numericvalue" placeholder="CLASS CODE" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="classifications" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">CLASSIFICATION :</label>
                                          <div class="col-md-2 p-0">
                                          <input type="text" id="classification" name="classification" maxlength="10" class="form-control" placeholder="CLASSIFICATION" >
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="classification1" name="classification1" maxlength="10" class="form-control" placeholder="CLASSIFICATION" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="classification2" name="classification2" maxlength="10" class="form-control" placeholder="CLASSIFICATION" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="premiumbas" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">PREMIUM BASIS :</label>
                                          <div class="col-md-2 p-0">
                                          <input type="text" id="premiumbasis" name="premiumbasis" maxlength="10" class="form-control" placeholder="PREMIUM BASIS" >
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="premiumbasis1" name="premiumbasis1" maxlength="10" class="form-control" placeholder="PREMIUM BASIS" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="premiumbasis2" name="premiumbasis2" maxlength="10" class="form-control" placeholder="PREMIUM BASIS" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="exposures" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">EXPOSURE :</label>
                                          <div class="col-md-2 p-0">
                                          <input type="text" id="exposure" name="exposure" maxlength="10" class="form-control" placeholder="EXPOSURE" >
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="exposure1" name="exposure1" maxlength="10" class="form-control" placeholder="EXPOSURE" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="exposure2" name="exposure2" maxlength="10" class="form-control" placeholder="EXPOSURE" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="terrs" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">TERR :</label>
                                          <div class="col-md-2 p-0">
                                          <input type="text" id="terr" name="terr" maxlength="10" class="form-control numericvalue" placeholder="TERR" >
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="terr1" name="terr1" maxlength="10" class="form-control numericvalue" placeholder="TERR" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="terr2" name="terr2" maxlength="10" class="form-control numericvalue" placeholder="TERR" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="premop" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">RATE / PREM/OPS :</label>
                                          <div class="col-md-2 p-0">
                                          <input type="text" id="premops" name="premops" maxlength="10" class="form-control numericvalue" placeholder="PREM/OPS" >
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="premops1" name="premops1" maxlength="10" class="form-control numericvalue" placeholder="PREM/OPS" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="premops2" name="premops2" maxlength="10" class="form-control numericvalue" placeholder="PREM/OPS" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="scproduct" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">PRODUCTS :</label>
                                          <div class="col-md-2 p-0">
                                          <input type="text" id="scproducts" name="scproducts" class="form-control" placeholder="PRODUCTS" >
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="scproducts1" name="scproducts1" class="form-control" placeholder="PRODUCTS" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="scproducts2" name="scproducts2" class="form-control" placeholder="PRODUCTS" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="sscproduct" style="display: none;">
                                       <label class="col-md-3  col-xs-12 control-label">PREMIUM / PREM/OPS :</label>
                                          <div class="col-md-2 p-0">
                                          <input type="text" id="ppremops" name="ppremops" class="form-control" placeholder="PREM/OPS" >
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="ppremops1" name="ppremops1" class="form-control" placeholder="PREM/OPS" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="ppremops2" name="ppremops2" class="form-control" placeholder="PREM/OPS" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="spcproduct" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">PRODUCTS :</label>
                                          <div class="col-md-2 p-0">
                                          <input type="text" id="spcproducts" name="spcproducts" class="form-control" placeholder="PRODUCTS" >
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="spcproducts1" name="spcproducts1" class="form-control" placeholder="PRODUCTS" > 
                                          </div>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="spcproducts2" name="spcproducts2" class="form-control" placeholder="PRODUCTS" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="INTERESTS" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">INTEREST :</label>
                                          <div class="col-md-3 p-0">
                                             <select class="form-control select-box select2" name="INTERESTED" id="interested" multiple>
                                             <option value="">Select</option>
                                             <option value="ADDITIONAL INSURED">ADDITIONAL INSURED</option>
                                             <option value="EMPLOYEE AS LESSOR">EMPLOYEE AS LESSOR</option>
                                             <option value="LIENHOLDER">LIENHOLDER</option>
                                             <option value="LOSS PAYEE">LOSS PAYEE</option>
                                             <option value="MORTGAGEE">MORTGAGEE</option>
                                             </select>
                                          </div>
                                          <label class="col-md-2 control-label">NAME AND ADDRESS :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="ADDRESS" name="address" class="form-control" placeholder="NAME AND ADDRESS" >
                                          </div>
                                       </div>

                                       <div class="form-tab" id="fulltimes" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">FULL-TIME STAFF :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fulltimess" name="fulltimess" class="form-control" placeholder="FULL-TIME STAFF" >
                                          </div>
                                          <label class="col-md-2 control-label">PART-TIME STAFF :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="parttimess" name="parttimess" class="form-control" placeholder="PART-TIME STAFF" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="locationss" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">LOCATION :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="LOCATION" name="location" class="form-control" placeholder="LOCATION" >
                                          </div>
                                          <label class="col-md-2 control-label">BUILDING :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="BUILDING" name="building" class="form-control" placeholder="BUILDING" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="itemclas" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">ITEM CLASS :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="itemclass" name="itemclass" class="form-control" placeholder="ITEM CLASS" >
                                          </div>
                                          <label class="col-md-2 control-label">ITEM :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="itemss" name="itemss" class="form-control numericvalue" placeholder="ITEM" > 
                                          </div>
                                       </div>

                                       <div class="form-tab" id="ITEMS" style="display: none;">
                                          <label class="col-md-3 col-xs-12 control-label">ITEM DESCRIPTION  :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <textarea class="form-control" name="itme" id="ITEM" style="height: 200px !important;"></textarea>
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals" style="display: none;">
                                          <label class="col-md-6  col-xs-12 control-label">GENERAL INFORMATION  :</label>                                          
                                       </div> 

                                       <div class="form-tab" id="generals1" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">1. ANY MEDICAL FACILITIES PROVIDED OR MEDICAL PROFESSIONALS EMPLOYED OR CONTRACTED?  :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general1" name="general1" class="form-control" placeholder="ANY MEDICAL FACILITIES PROVIDED OR MEDICAL PROFESSIONALS EMPLOYED OR CONTRACTED" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals2" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">2. ANY EXPOSURE TO RADIOACTIVE/NUCLEAR MATERIALS? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general2" name="general2" class="form-control" placeholder="ANY EXPOSURE TO RADIOACTIVE/NUCLEAR MATERIALS" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals3" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">3. DO/HAVE PAST, PRESENT OR DISCONTINUED OPERATIONS INVOLVE(D) STORING, TREATING, DISCHARGING, APPLYING, DISPOSING, OR TRANSPORTING OF HAZARDOUS MATERIAL? (e.g. landfills, wastes, fuel tanks, etc) :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general3" name="general3" class="form-control" placeholder="DISCONTINUED OPERATIONS INVOLVE" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals4" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">4. ANY OPERATIONS SOLD, ACQUIRED, OR DISCONTINUED IN LAST FIVE (5) YEARS? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general4" name="general4" class="form-control" placeholder="ANY OPERATIONS SOLD" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals5" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">5. MACHINERY OR EQUIPMENT LOANED OR RENTED TO OTHERS? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general5" name="general5" class="form-control" placeholder="MACHINERY OR EQUIPMENT LOANED" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals6" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">6. ANY WATERCRAFT, DOCKS, FLOATS OWNED, HIRED OR LEASED? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general6" name="general6" class="form-control" placeholder="ANY WATERCRAFT, DOCKS, FLOATS" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals7" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">7. ANY PARKING FACILITIES OWNED/RENTED? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general7" name="general7" class="form-control" placeholder="ANY PARKING FACILITIES" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals8" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">8. IS A FEE CHARGED FOR PARKING? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general8" name="general8" class="form-control" placeholder="CHARGED FOR PARKING" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals9" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">9. RECREATION FACILITIES PROVIDED? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general9" name="general9" class="form-control" placeholder="RECREATION FACILITIES PROVIDED" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals10" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">10. IS THERE A SWIMMING POOL ON THE PREMISES? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general10" name="general10" class="form-control" placeholder="A SWIMMING POOL ON THE PREMISES" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals11" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">11. SPORTING OR SOCIAL EVENTS SPONSORED? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general11" name="general11" class="form-control" placeholder="SPORTING OR SOCIAL EVENTS SPONSORED" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals12" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">12. ANY STRUCTURAL ALTERATIONS CONTEMPLATED? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general12" name="general12" class="form-control" placeholder="ANY STRUCTURAL ALTERATIONS CONTEMPLATED" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals13" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">13. ANY DEMOLITION EXPOSURE CONTEMPLATED? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general13" name="general13" class="form-control" placeholder="ANY DEMOLITION EXPOSURE CONTEMPLATED" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals14" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">14. HAS APPLICANT BEEN ACTIVE 'N OR IS CURRENTLY ACTIVE IN JOINT VENTURES? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general14" name="general14" class="form-control" placeholder="CURRENTLY ACTIVE IN JOINT VENTURES" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals15" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">15. DO YOU LEASE EMPLOYEES TO OR FROM OTHER EMPLOYERS? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general15" name="general15" class="form-control" placeholder="LEASE EMPLOYEES TO OR FROM OTHER EMPLOYERS" >
                                          </div>                                     
                                       </div> 

                                       <div class="form-tab" id="generals16" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">16. THERE A LABOR INTERCHANGE WITH ANY OTHER BUSINESS OR SUBSIDIARIES? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general16" name="general16" class="form-control" placeholder="THERE A LABOR INTERCHANGE" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals17" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">17. RE DAY CARE FACILITIES OPERATED OR CONTROLLED? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general17" name="general17" class="form-control" placeholder="CARE FACILITIES OPERATED OR CONTROLLED" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals18" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">18. HAVE ANY CRIMES OCCURRED OR BEEN ATTEMPTED ON YOUR PREMISES WITHIN THE LAST THREE (3) YEARS? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general18" name="general18" class="form-control" placeholder="ATTEMPTED ON YOUR PREMISES WITHIN" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals19" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">19. IS THERE A FORMAL, WRITTEN SAFETY AND SECURITY POLICY IN EFFECT? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general19" name="general19" class="form-control" placeholder="WRITTEN SAFETY AND SECURITY POLICY" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals20" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">20. DOES THE BUSINESSES' PROMOTIONAL LITERATURE MAKE ANY REPRESENTATIONS ABOUT THE SAFETY OR SECURITY OF THE PREMISES? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="general20" name="general20" class="form-control" placeholder="PROMOTIONAL LITERATURE MAKE ANY REPRESENTATIONS" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="generals21" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">REMARKS (Attach ACORD 101, Additional Remarks Schedule, if more s ace is re uired) :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <textarea class="form-control" name="general21" id="general21" style="height: 200px !important;"></textarea>
                                          </div>                                     
                                       </div>
                                      
                                       <!-- form 125 data -->
                                       <div class="form-tab" id="linesofbusine" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">LINES OF BUSINESS :</label>
                                          <div class="col-md-3 p-0">
                                             <select class="form-control select-box select2" name="linesofbusiness" id="linesofbusiness" value="{{$bond->linesofbusiness}}" multiple>
                                             <option value="">Select</option>
                                             <option value="BOILER & MACHINERY" {{ $bond->linesofbusiness == 'BOILER & MACHINERY' ? 'selected' : '' }}>BOILER & MACHINERY</option>
                                             <option value="BUSINESS AUTO" {{ $bond->linesofbusiness == 'BUSINESS AUTO' ? 'selected' : '' }}>BUSINESS AUTO</option>
                                             <option value="BUSINESS OWNERS" {{ $bond->linesofbusiness == 'BUSINESS OWNERS' ? 'selected' : '' }}>BUSINESS OWNERS</option>
                                             <option value="COMMERCIAL GENERAL LIABILITY" {{ $bond->linesofbusiness == 'COMMERCIAL GENERAL LIABILITY' ? 'selected' : '' }}>COMMERCIAL GENERAL LIABILITY</option>
                                             <option value="COMMERCIAL INLAND MARINE" {{ $bond->linesofbusiness == 'COMMERCIAL INLAND MARINE' ? 'selected' : '' }}>COMMERCIAL INLAND MARINE</option>
                                             <option value="COMMERCIAL PROPERTY" {{ $bond->linesofbusiness == 'COMMERCIAL PROPERTY' ? 'selected' : '' }}>COMMERCIAL PROPERTY</option>
                                             <option value="CRIME" {{ $bond->linesofbusiness == 'CRIME' ? 'selected' : '' }}>CRIME</option>
                                             <option value="CYBER AND PRIVACY" {{ $bond->linesofbusiness == 'CYBER AND PRIVACY' ? 'selected' : '' }}>CYBER AND PRIVACY</option>
                                             <option value="FIDUCIARY LIABILITY" {{ $bond->linesofbusiness == 'FIDUCIARY LIABILITY' ? 'selected' : '' }}>FIDUCIARY LIABILITY</option>
                                             <option value="GARAGE AND DEALERS" {{ $bond->linesofbusiness == 'GARAGE AND DEALERS' ? 'selected' : '' }}>GARAGE AND DEALERS</option>
                                             <option value="LIQUOR LIABILITY" {{ $bond->linesofbusiness == 'LIQUOR LIABILITY' ? 'selected' : '' }}>LIQUOR LIABILITY</option>
                                             <option value="MOTOR CARRIER" {{ $bond->linesofbusiness == 'MOTOR CARRIER' ? 'selected' : '' }}>MOTOR CARRIER</option>
                                             <option value="TRUCKERS" {{ $bond->linesofbusiness == 'TRUCKERS' ? 'selected' : '' }}>TRUCKERS</option>
                                             <option value="UMBRELLA" {{ $bond->linesofbusiness == 'UMBRELLA' ? 'selected' : '' }}>UMBRELLA</option>
                                             <option value="YACHT" {{ $bond->linesofbusiness == 'YACHT' ? 'selected' : '' }}>YACHT</option>     
                                             </select>
                                          </div>
                                          <label class="col-md-2 control-label">Billing plan :</label>
                                          <div class="col-lg-3 col-md-9 p-0">

                                          <select class="form-control select-box" name="billingplan" id="billingplan">
                                             <option value="">Select</option>
                                             <option value="DIRECT" {{ $bond->billingplan == 'DIRECT' ? 'selected' : '' }}>DIRECT</option>
                                             <option value="AGENCY" {{ $bond->billingplan == 'AGENCY' ? 'selected' : '' }}>AGENCY</option>
                                             </select>

                                          </div>
                                       </div>

                                       <div class="form-tab" id="paymentplans" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">Payment plan :</label>
                                          <div class="col-md-3 p-0">
                                             <select class="form-control select-box" name="paymentplan" id="paymentplan">
                                             <option value="">Select</option>
                                             <option value="1 (Installment)" {{ $bond->paymentplan == '1 (Installment)' ? 'selected' : '' }}>1 (Installment)</option>
                                             <option value="2 (Installment)" {{ $bond->paymentplan == '2 (Installment)' ? 'selected' : '' }}>2 (Installment)</option>
                                             <option value="3 (Installment)" {{ $bond->paymentplan == '3 (Installment)' ? 'selected' : '' }}>3 (Installment)</option>
                                             <option value="4 (Installment)" {{ $bond->paymentplan == '4 (Installment)' ? 'selected' : '' }}>4 (Installment)</option>
                                             <option value="5 (Installment)" {{ $bond->paymentplan == '5 (Installment)' ? 'selected' : '' }}>5 (Installment)</option>
                                             <option value="6 (Installment)" {{ $bond->paymentplan == '6 (Installment)' ? 'selected' : '' }}>6 (Installment)</option>
                                             <option value="7 (Installment)" {{ $bond->paymentplan == '7 (Installment)' ? 'selected' : '' }}>7 (Installment)</option>
                                             <option value="8 (Installment)" {{ $bond->paymentplan == '8 (Installment)' ? 'selected' : '' }}>8 (Installment)</option>
                                             <option value="9 (Installment)" {{ $bond->paymentplan == '9 (Installment)' ? 'selected' : '' }}>9 (Installment)</option>
                                             <option value="10 (Installment)" {{ $bond->paymentplan == '10 (Installment)' ? 'selected' : '' }}>10 (Installment)</option>
                                             <option value="11 (Installment)" {{ $bond->paymentplan == '11 (Installment)' ? 'selected' : '' }}>11 (Installment)</option>
                                             <option value="12 (Installment)" {{ $bond->paymentplan == '12 (Installment)' ? 'selected' : '' }}>12 (Installment)</option>
                                             </select>
                                          </div>
                                          <label class="col-md-2 control-label">NATURE OF BUSINESS :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                             <select class="form-control select-box" name="natureofbusiness" id="natureofbusiness">
                                                <option value="">Select</option>
                                                <option value="APARTMENTS" {{ $bond->natureofbusiness == 'APARTMENTS' ? 'selected' : '' }}>APARTMENTS</option>
                                                <option value="CONDOMINIUMS" {{ $bond->natureofbusiness == 'CONDOMINIUMS' ? 'selected' : '' }}>CONDOMINIUMS</option>
                                                <option value="CONTRACTOR" {{ $bond->natureofbusiness == 'CONTRACTOR' ? 'selected' : '' }}>CONTRACTOR</option>
                                                <option value="INSTITUTIONAL" {{ $bond->natureofbusiness == 'INSTITUTIONAL' ? 'selected' : '' }}>INSTITUTIONAL</option>
                                                <option value="MANUFACTURING" {{ $bond->natureofbusiness == 'MANUFACTURING' ? 'selected' : '' }}>MANUFACTURING</option>
                                                <option value="OFFICE" {{ $bond->natureofbusiness == 'OFFICE' ? 'selected' : '' }}>OFFICE</option>
                                                <option value="RESTAURANT" {{ $bond->natureofbusiness == 'RESTAURANT' ? 'selected' : '' }}>RESTAURANT</option>
                                                <option value="RETAIL" {{ $bond->natureofbusiness == 'RETAIL' ? 'selected' : '' }}>RETAIL</option>
                                                <option value="SERVICE" {{ $bond->natureofbusiness == 'SERVICE' ? 'selected' : '' }}>SERVICE</option>
                                                <option value="WHOLESALE" {{ $bond->natureofbusiness == 'WHOLESALE' ? 'selected' : '' }}>WHOLESALE</option>
                                                <option value="OTHER" {{ $bond->natureofbusiness == 'OTHER' ? 'selected' : '' }}>OTHER</option>
                                             </select>
                                          </div>
                                       </div>                                       
                                       <div class="form-tab" id="interests" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">INTEREST :</label>
                                          <div class="col-md-3 p-0">
                                             <select class="form-control select-box" name="interest" id="INTEREST">
                                             <option value="">Select</option>
                                             <option value="OWNER" {{ $bond->interest == 'OWNER' ? 'selected' : '' }}>OWNER</option>
                                             <option value="TENANT" {{ $bond->interest == 'TENANT' ? 'selected' : '' }}>TENANT</option>                                            
                                             </select>
                                          </div>
                                          <label class="col-md-2 control-label">CITY LIMITS :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <select class="form-control select-box" name="citulimit" id="citulimit">
                                             <option value="">Select</option>
                                             <option value="INSIDE" {{ $bond->citulimit == 'INSIDE' ? 'selected' : '' }}>INSIDE</option>
                                             <option value="OUTSIDE" {{ $bond->citulimit == 'OUTSIDE' ? 'selected' : '' }}>OUTSIDE</option>
                                             </select>

                                          </div>
                                       </div>
                                       <div class="form-tab" id="fulltimeempls" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">FULL TIME EMPL :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="fulltimeempl" name="fulltimeempl" value="{{$bond->fulltimeempl}}" maxlength="10" class="form-control numericvalue" placeholder="FULL TIME EMPL" >
                                          </div>
                                          <label class="col-md-2 control-label">PART TIME EMPL :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="parttimrempl" name="parttimrempl" value="{{$bond->parttimrempl}}" maxlength="10" class="form-control numericvalue" placeholder="PART TIME EMPL" >
                                          </div>
                                       </div>
                                       <div class="form-tab" id="annualrevenues" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">ANNUAL REVENUES :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="ANNUALREVENUES" name="annualrevenue" value="{{$bond->annualrevenue}}" maxlength="10" class="form-control numericvalue" placeholder="ANNUALREVENUES" >
                                          </div>
                                          <label class="col-md-2 control-label">OCCUPIED AREA :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="OCCUPIEDAREA" name="occupiedarea" value="{{$bond->occupiedarea}}" maxlength="10" class="form-control numericvalue" placeholder="OCCUPIED AREA" > SQ FT
                                          </div>
                                       </div>
                                       <div class="form-tab" id="opentopublicas" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">OPEN TO PUBLIC AREA :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="OPENTOPUBLICAREA" name="opentopublica" value="{{$bond->opentopublica}}" maxlength="10" class="form-control numericvalue" placeholder="OPEN TO PUBLIC AREA" > SQ FT
                                          </div>
                                          <label class="col-md-2 control-label">TOTAL BUILDING AREA :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="TOTALBUILDINGAREA" name="totalbuidinga" value="{{$bond->totalbuidinga}}" maxlength="10" class="form-control numericvalue" placeholder="TOTAL BUILDING AREA" > SQ FT
                                          </div>
                                       </div>
                                       <div class="form-tab" id="anyarealeasedtoothers" style="display: none;">
                                          <label class="col-md-3  col-xs-12 control-label">ANY AREA LEASED TO OTHERS? Y / N  :</label>
                                          <div class="col-md-3 p-0">
                                          <input type="text" id="anyarealeasedtoother" name="anyarealeasedtoother" value="{{$bond->anyarealeasedtoother}}" class="form-control" placeholder="ANY AREA LEASED TO OTHERS" >
                                          </div>
                                          <label class="col-md-2  col-xs-12 control-label">ADDITIONAL INTEREST :</label>
                                          <div class="col-md-3 p-0">
                                             <select class="form-control select-box" name="additionalinterest" id="ADDITIONALINTEREST">
                                             <option value="">Select</option>
                                             <option value="ADDITIONAL INSURED" {{ $bond->additionalinterest == 'ADDITIONAL INSURED' ? 'selected' : '' }}>ADDITIONAL INSURED</option>
                                             <option value="BREACH OF WARRANTY" {{ $bond->additionalinterest == 'BREACH OF WARRANTY' ? 'selected' : '' }}>BREACH OF WARRANTY</option>
                                             <option value="CO-OWNER" {{ $bond->additionalinterest == 'CO-OWNER' ? 'selected' : '' }}>CO-OWNER</option> 
                                             <option value="EMPLOYEE AS LESSOR" {{ $bond->additionalinterest == 'EMPLOYEE AS LESSOR' ? 'selected' : '' }}>EMPLOYEE AS LESSOR</option> 
                                             <option value="LEASEBACK OWNER" {{ $bond->additionalinterest == 'LEASEBACK OWNER' ? 'selected' : '' }}>LEASEBACK OWNER</option> 
                                             <option value="LENDER'S" {{ $bond->additionalinterest == 'LENDER\'S' ? 'selected' : '' }}>LENDER'S</option>
                                             <option value="LOSS PAYABLE" {{ $bond->additionalinterest == 'LOSS PAYABLE' ? 'selected' : '' }}>LOSS PAYABLE</option>                                           
                                             </select>
                                          </div>
                                          
                                       </div>

                                       <div class="form-tab" id="losehistorys" style="display: none;">
                                          <label class="col-md-3 control-label">LOSS HISTORY :</label>
                                          <div class="col-lg-3 col-md-9 p-0">
                                             <select class="form-control select-box" name="losehistory" id="losehistory">
                                                <option value="">Select</option>
                                                <option value="Yes" {{ $bond->losehistory == 'Yes' ? 'selected' : '' }}>Yes</option>
                                                <option value="No" {{ $bond->losehistory == 'No' ? 'selected' : '' }}>No</option>
                                             </select>
                                          </div>
                                       </div>

                                       <div class="form-tab" id="GENERALs" style="display: none;">
                                          <label class="col-md-6  col-xs-12 control-label">GENERAL INFORMATION  :</label>                                          
                                       </div>
                                       
                                       <div class="form-tab" id="parentcompanys" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">1a IS THE APPLICANT A SUBSIDIARY OF ANOTHER ENTITY ?  :</label>   
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="PARENTCOMPANYNAME" name="parentcompany" value="{{$bond->parentcompany}}" class="form-control" placeholder="PARENT COMPANY NAME" >
                                          </div> 
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="ARELATIONSHIPDESCRIPTION" name="prelationdescription" value="{{$bond->prelationdescription}}" class="form-control" placeholder="RELATIONSHIP DESCRIPTION" >
                                          </div>
                                          <div class="col-lg-1 col-md-9 p-0">
                                          <input type="text" id="AOWNED" name="powne" class="form-control numericvalue" value="{{$bond->powne}}" maxlength="10" placeholder="% OWNED " >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="subsidiarycompanys" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">1b DOES THE APPLICANT HAVE ANY SUBSIDIARIES?  :</label>   
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="SUBSIDIARYCOMPANYNAME" name="subsidiarycompany" value="{{$bond->subsidiarycompany}}" class="form-control" placeholder="SUBSIDIARY COMPANY NAME" >
                                          </div> 
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="BRELATIONSHIPDESCRIPTION" name="BRELATIONSHIPDESCRIPTION" value="{{$bond->BRELATIONSHIPDESCRIPTION}}" class="form-control" placeholder="RELATIONSHIP DESCRIPTION" >
                                          </div>
                                          <div class="col-lg-1 col-md-9 p-0"> 
                                          <input type="text" id="BOWNED" name="BOWNED" class="form-control numericvalue" value="{{$bond->BOWNED}}" maxlength="10" placeholder="% OWNED " >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="FORMALSAFETYs" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">2 IS A FORMAL SAFETY PROGRAM IN OPERATION?   :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <select class="form-control select-box select2" name="FORMALSAFETY" id="FORMALSAFETY" multiple>
                                             <option value="">Select</option>
                                             <option value="SAFETY MANUAL" {{ $bond->FORMALSAFETY == 'SAFETY MANUAL' ? 'selected' : '' }}>SAFETY MANUAL</option>
                                             <option value="SAFETY POSITION" {{ $bond->FORMALSAFETY == 'SAFETY POSITION' ? 'selected' : '' }}>SAFETY POSITION</option>
                                             <option value="MONTHLY MEETINGS" {{ $bond->FORMALSAFETY == 'MONTHLY MEETINGS' ? 'selected' : '' }}>MONTHLY MEETINGS</option>
                                             <option value="OSHA" {{ $bond->FORMALSAFETY == 'OSHA' ? 'selected' : '' }}>OSHA</option>
                                             <option value="OTHER" {{ $bond->FORMALSAFETY == 'OTHER' ? 'selected' : '' }}>OTHER</option> 
                                          </select>  
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="ANYEXPOSURETOFLAMMABLE" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">3 ANY EXPOSURE TO FLAMMABLES, EXPLOSIVES, CHEMICALS? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <textarea class="form-control" name="ANYEXPOSURETOFLAMMABLES" id="ANYEXPOSURETOFLAMMABLES">{{ old('ANYEXPOSURETOFLAMMABLES', $bond->ANYEXPOSURETOFLAMMABLES) }}</textarea>                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="LINEOFBUSINES" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">4 ANY OTHER INSURANCE WITH THIS COMPANY? (List policy numbers) :</label>   
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="LINEOFBUSINESS " name="LINEOFBUSINESS" value="{{$bond->LINEOFBUSINESS}}" class="form-control" placeholder="LINE OF BUSINESS " >
                                          </div> 
                                          <div class="col-lg-3 col-md-9 p-0">
                                          <input type="text" id="POLICYNUMBER" name="POLICYNUMBER" value="{{$bond->POLICYNUMBER}}" maxlength="10" class="form-control numericvalue" placeholder="POLICY NUMBER" >
                                          </div>                                                                              
                                       </div>  
                                             
                                       <div class="form-tab" id="POLICYORCOVERAGES" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">5 ANY POLICY OR COVERAGE DECLINED, CANCELLED OR NON-RENEWED DURING THE PRIOR THREE (3) YEARS FOR ANY PREMISES OR 
                                            OPERATIONS? (Missouri Applicants - Do not answer this question) :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <select class="form-control select-box select2" name="POLICYORCOVERAGE" id="POLICYORCOVERAGE" multiple>
                                             <option value="">Select</option>
                                             <option value="NON-PAYMENT" {{ $bond->POLICYORCOVERAGE == 'NON-PAYMENT' ? 'selected' : '' }}>NON-PAYMENT</option>
                                             <option value="NON-RENEWAL" {{ $bond->POLICYORCOVERAGE == 'NON-RENEWAL' ? 'selected' : '' }}>NON-RENEWAL</option>
                                             <option value="AGENT NO LONGER REPRESENTS CARRIER" {{ $bond->POLICYORCOVERAGE == 'AGENT NO LONGER REPRESENTS CARRIER' ? 'selected' : '' }}>AGENT NO LONGER REPRESENTS CARRIER</option>
                                             <option value="UNDERWRITING" {{ $bond->POLICYORCOVERAGE == 'UNDERWRITING' ? 'selected' : '' }}>UNDERWRITING</option>
                                             <option value="UNDERWRITING" {{ $bond->POLICYORCOVERAGE == 'UNDERWRITING' ? 'selected' : '' }}>CONDITION CORRECTED (Describe)</option>                                             
                                             <option value="OTHER" {{ $bond->POLICYORCOVERAGE == 'OTHER' ? 'selected' : '' }}>OTHER</option> 
                                          </select>  
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="anypastloss" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">6 ANY PAST LOSSES OR CLAIMS RELATING TO SEXUAL ABUSE OR MOLESTATION ALLEGATIONS, DISCRIMINATION OR NEGLIGENT HIRING? :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <textarea class="form-control" name="anypastlosses" id="anypastlosses">{{ old('anypastlosses', $bond->anypastlosses) }}</textarea>
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="propertyinsurances" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">7 DURING THE LAST FIVE YEARS (TEN IN RI), HAS ANY APPLICANT BEEN INDICTED FOR OR CONVICTED OF ANY DEGREE OF THE CRIME OF FRAUD, 
                                          BRIBERY, ARSON OR ANY OTHER ARSON-RELATED CRIME IN CONNECTION WITH THIS OR ANY OTHER PROPERTY? 
                                          (In RI, this question must be answered by any applicant for property insurance. Failure to disclose the existence of an arson conviction is a misdemeanor punishable 
                                          by a sentence of up to one year of imprisonment) :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <textarea class="form-control" name="propertyinsurance" id="propertyinsurance" style="height: 200px !important;
                                          ">{{ old('propertyinsurance', $bond->propertyinsurance) }}</textarea>
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="OCCURDATES" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">8 ANY UNCORRECTED FIRE AND/OR SAFETY CODE VIOLATIONS?  :</label>   
                                          <div class="col-lg-2 col-md-9 p-0">
                                          <input type="text" id="OCCURDATE" name="OCCURDATE" value="{{$bond->OCCURDATE}}" class="form-control datepicker" placeholder="OCCUR DATE" >
                                          </div> 
                                          <div class="col-lg-2 col-md-9 p-0">
                                          <input type="text" id="EXPLANATION" name="EXPLANATION" value="{{$bond->EXPLANATION}}" class="form-control" placeholder="EXPLANATION" >
                                          </div>
                                          <div class="col-lg-2 col-md-9 p-0">
                                          <input type="text" id="RESOLUTION" name="RESOLUTION" value="{{$bond->RESOLUTION}}" class="form-control" placeholder="RESOLUTION" >
                                          </div>
                                          <div class="col-lg-1 col-md-9 p-0">
                                          <input type="text" id="RESOLVEDATE" name="RESOLVEDATE" value="{{$bond->RESOLVEDATE}}" class="form-control datepicker" placeholder="RESOLVE DATE" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="OCCURDATEFS" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">9 HAS APPLICANT HAD A FORECLOSURE, REPOSSESSION, BANKRUPTCY OR FILED FOR BANKRUPTCY DURING THE LAST FIVE (5) YEARS?  :</label>   
                                          <div class="col-lg-2 col-md-9 p-0">
                                          <input type="text" id="OCCURDATEF" name="OCCURDATEF" value="{{$bond->OCCURDATEF}}" class="form-control datepicker" placeholder="OCCUR DATE" >
                                          </div> 
                                          <div class="col-lg-2 col-md-9 p-0">
                                          <input type="text" id="EXPLANATIONF" name="EXPLANATIONF" value="{{$bond->EXPLANATIONF}}" class="form-control" placeholder="EXPLANATION" >
                                          </div>
                                          <div class="col-lg-2 col-md-9 p-0">
                                          <input type="text" id="RESOLUTIONF" name="RESOLUTIONF" value="{{$bond->RESOLUTIONF}}" class="form-control" placeholder="RESOLUTION" >
                                          </div>
                                          <div class="col-lg-1 col-md-9 p-0">
                                          <input type="text" id="RESOLVEDATEF" name="RESOLVEDATEF" value="{{$bond->RESOLVEDATEF}}" class="form-control datepicker" placeholder="RESOLVE DATE" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="OCCURDATEJS" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">10 HAS APPLICANT HAD A JUDGEMENT OR LIEN DURING THE LAST FIVE (5) YEARS?  :</label>   
                                          <div class="col-lg-2 col-md-9 p-0">
                                          <input type="text" id="OCCURDATEJ" name="OCCURDATEJ" value="{{$bond->OCCURDATEJ}}" class="form-control datepicker" placeholder="OCCUR DATE" >
                                          </div> 
                                          <div class="col-lg-2 col-md-9 p-0">
                                          <input type="text" id="EXPLANATIONJ" name="EXPLANATIONJ" value="{{$bond->EXPLANATIONJ}}" class="form-control" placeholder="EXPLANATION" >
                                          </div>
                                          <div class="col-lg-2 col-md-9 p-0">
                                          <input type="text" id="RESOLUTIONJ" name="RESOLUTIONJ" value="{{$bond->RESOLUTIONJ}}" class="form-control" placeholder="RESOLUTION" >
                                          </div>
                                          <div class="col-lg-1 col-md-9 p-0">
                                          <input type="text" id="RESOLVEDATEJ" name="RESOLVEDATEJ" value="{{$bond->RESOLVEDATEJ}}" class="form-control datepicker" placeholder="RESOLVE DATE" >
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="hasbusines" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">11 HAS BUSINESS BEEN PLACED IN A TRUST? NAME OF TRUST :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <input type="text" id="hasbusiness" name="hasbusiness" value="{{$bond->hasbusiness}}" class="form-control" placeholder="HAS BUSINESS BEEN PLACED IN A TRUST" >
                                          </div>                                                                                                                      
                                       </div>  

                                       <div class="form-tab" id="anyforeignoperstton" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">12 ANY FOREIGN OPERATIONS, FOREIGN PRODUCTS DISTRIBUTED IN USA, OR US PRODUCTS SOLD / DISTRIBUTED IN FOREIGN COUNTRIES? 
                                         (If "YES", attach ACORD 815 for Liability Exposure and/or ACORD 816 for Property Exposure) :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <textarea class="form-control" name="anyforeignopersttons" id="anyforeignopersttons" style="height: 200px !important;">{{ old('anyforeignopersttons', $bond->anyforeignopersttons) }}</textarea>
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="doesapplicants" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">13 DOES APPLICANT HAVE OTHER BUSINESS VENTURES FOR WHICH COVERAGE IS NOT REQUESTED?  :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <textarea class="form-control" name="doesapplicant" id="doesapplicant" style="height: 200px !important;">{{ old('doesapplicant', $bond->doesapplicant) }}</textarea>
                                          </div>                                     
                                       </div>

                                        <div class="form-tab" id="doesapplicantols" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">14 DOES APPLICANT OWN / LEASE / OPERATE ANY DRONES? (If "YES", describe use)  :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <textarea class="form-control" name="doesapplicantol" id="doesapplicantol" style="height: 200px !important;">{{ old('doesapplicantol', $bond->doesapplicantol) }}</textarea>
                                          </div>                                     
                                       </div>
                                       
                                       <div class="form-tab" id="doesapplicanto" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">15 DOES APPLICANT HIRE OTHERS TO OPERATE DRONES? (If "YES", describe use)  :</label>   
                                          <div class="col-lg-6 col-md-9 p-0">
                                          <textarea class="form-control" name="doesapplicantoo" id="doesapplicantoo" style="height: 200px !important;">{{ old('doesapplicantoo', $bond->doesapplicantoo) }}</textarea>
                                          </div>                                     
                                       </div>

                                       <div class="form-tab" id="signatures" style="display: none;">
                                          <label class="col-md-4 col-xs-12 control-label">PRODUCER'S SIGNATURE :</label>
                                          <div class="col-md-3 showrejectreason">
                                             <div id="signature-pad" class="signature-pad">
                                                   <div class="signature-pad-body">
                                                      <canvas></canvas>
                                                   </div>
                                                   <div class="signature-pad-footer">
                                                      <button type="button" id="clear-signature">Clear</button>
                                                   </div>
                                             </div>
                                          </div>
                                          <input type="hidden" name="signature" id="signature-data">
                                       </div>

                                       <div class="form-tab" id="appsignatures" style="display: none;">
                                          <label class="col-md-4  col-xs-12 control-label">APPLICANT'S SIGNATURE : </label>
                                          <div class="col-md-3 showrejectreason">
                                             <div id="appsignature-pad" class="appsignature-pad">
                                                   <div class="appsignature-pad-body">
                                                      <canvas></canvas>
                                                   </div>
                                                   <div class="appsignature-pad-footer">
                                                      <button type="button" id="appclear-signature">Clear</button>
                                                   </div>
                                             </div>
                                          </div>
                                          <input type="hidden" name="appsignature" id="appsignature-data">
                                       </div>
                                    </br></br></br>

                                       <div class="modal fade" id="loseHostoryModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
                                          <div class="modal-dialog" role="document">
                                             <div class="modal-content">
                                                   <div class="modal-header">
                                                      <h5 class="modal-title" id="modalLosshostoryTitle">LOSS HISTORY</h5>
                                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                         <span aria-hidden="true">&times;</span>
                                                      </button>
                                                   </div>
                                                   <div class="modal-body">
                                                         <div class="form-tab">
                                                            <label class="col-md-3  col-xs-12 control-label">DATE OF  OCCURRENCE :</label>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="occurancedateone" name="occurancedateone" value="{{$bond->occurancedateone}}" class="form-control datepicker" placeholder="DATE OF  OCCURRENCE" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="occurancedatetwo" name="occurancedatetwo" value="{{$bond->occurancedatetwo}}" class="form-control datepicker" placeholder="DATE OF  OCCURRENCE" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="occurancedatethree" name="occurancedatethree" value="{{$bond->occurancedatethree}}" class="form-control datepicker" placeholder="DATE OF  OCCURRENCE" >
                                                            </div>
                                                         </div>
                                                         <div class="form-tab">
                                                            <label class="col-md-3  col-xs-12 control-label">LINE  :</label>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="lineone" name="lineone" value="{{$bond->lineone}}" class="form-control" placeholder="LINE" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="linetwo" name="linetwo" value="{{$bond->linetwo}}" class="form-control" placeholder="LINE" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="linethree" name="linethree" value="{{$bond->linethree}}" class="form-control" placeholder="LINE" >
                                                            </div>
                                                         </div>
                                                         <div class="form-tab">
                                                            <label class="col-md-3  col-xs-12 control-label">TYPE / DESCRIPTION OF OCCURRENCE OR CLAIM  :</label>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="occurateclaimone" name="occurateclaimone" value="{{$bond->occurateclaimone}}" class="form-control" placeholder="TYPE / DESCRIPTION OF OCCURRENCE OR CLAIM" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="occurateclaimtwo" name="occurateclaimtwo" value="{{$bond->occurateclaimtwo}}" class="form-control" placeholder="TYPE / DESCRIPTION OF OCCURRENCE OR CLAIM" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="occurateclaimthree" name="occurateclaimthree" value="{{$bond->occurateclaimthree}}" class="form-control" placeholder="TYPE / DESCRIPTION OF OCCURRENCE OR CLAIM" >
                                                            </div>
                                                         </div>
                                                         <div class="form-tab">
                                                            <label class="col-md-3  col-xs-12 control-label">DATE OF CLAIM :</label>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="dateofone" name="dateofone" value="{{$bond->dateofone}}" class="form-control datepicker" placeholder="DATE OF CLAIM" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="dateoftwo" name="dateoftwo" value="{{$bond->dateoftwo}}" class="form-control datepicker" placeholder="DATE OF CLAIM" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="dateofthree" name="dateofthree" value="{{$bond->dateofthree}}" class="form-control datepicker" placeholder="DATE OF CLAIM" >
                                                            </div>
                                                         </div>
                                                         <div class="form-tab">
                                                            <label class="col-md-3  col-xs-12 control-label">AMOUNT PAID :</label>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="amountpaidone" name="amountpaidone" value="{{$bond->amountpaidone}}" class="form-control" placeholder="AMOUNT PAID" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="amountpaidtwo" name="amountpaidtwo" value="{{$bond->amountpaidtwo}}" class="form-control" placeholder="AMOUNT PAID" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="amountpaidthree" name="amountpaidthree" value="{{$bond->amountpaidthree}}" class="form-control" placeholder="AMOUNT PAID" >
                                                            </div>
                                                         </div>
                                                         <div class="form-tab">
                                                            <label class="col-md-3  col-xs-12 control-label">AMOUNT RESERVED :</label>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="amountresone" name="amountresone" value="{{$bond->amountresone}}" class="form-control" placeholder="AMOUNT RESERVED" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="amountrestwo" name="amountrestwo" value="{{$bond->amountrestwo}}" class="form-control" placeholder="AMOUNT RESERVED" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="amountresthree" name="amountresthree" value="{{$bond->amountresthree}}" class="form-control" placeholder="AMOUNT RESERVED" >
                                                            </div>
                                                         </div>
                                                         <div class="form-tab">
                                                            <label class="col-md-3  col-xs-12 control-label">SUBRO-GATION  Y / N   :</label>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="subrogone" name="subrogone" value="{{$bond->subrogone}}" class="form-control" placeholder="SUBRO-GATION" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="subrogtwo" name="subrogtwo" value="{{$bond->subrogtwo}}" class="form-control" placeholder="SUBRO-GATION" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="subrogthree" name="subrogthree" value="{{$bond->subrogthree}}" class="form-control" placeholder="SUBRO-GATION" >
                                                            </div>
                                                         </div>
                                                         <div class="form-tab">
                                                            <label class="col-md-3  col-xs-12 control-label">CLAIM  OPEN  Y / N   :</label>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="claimopenone" name="claimopenone" value="{{$bond->claimopenone}}" class="form-control" placeholder="CLAIM  OPEN" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="claimopentwo" name="claimopentwo" value="{{$bond->claimopentwo}}" class="form-control" placeholder="CLAIM  OPEN" >
                                                            </div>
                                                            <div class="col-md-3 p-0">
                                                            <input type="text" id="claimopenthree" name="claimopenthree" value="{{$bond->claimopenthree}}" class="form-control" placeholder="CLAIM  OPEN" >
                                                            </div>
                                                         </div>
                                                   </div>
                                                   <button type="button" class="btn_new_cancel" style="margin-bottom: 20px !important;margin-left: 360px !important;" data-dismiss="modal">Close</button> 
                                             </div>
                                          </div>
                                       </div>
                                       
                                       <!-- Bootstrap Modal -->
                                          <div class="modal fade" id="formDescriptionModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
                                             <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                      <div class="modal-header">
                                                         <h5 class="modal-title" id="modalTitle">Form View</h5>
                                                         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                         </button>
                                                      </div>
                                                      <div class="modal-body">
                                                         <p id="modalDescription">No description available.</p>
                                                      </div>
                                                </div>
                                             </div>
                                          </div>

                                       <div id="addIndividualsTable" style="display:none;">
                                          <div class="table-responsive">
                                             <table class="table table-hover table-bordered dataTable no-footer text-left" id="IndividualsDatatable">

                                                <thead class="table-thead">

                                                   <tr>

                                                      <th style="text-align: center; min-width:60px;" >State </th>

                                                      <th style="text-align: center; min-width:80px; ">LOC # </th>

                                                      <th style="text-align: center; min-width:100px; ">Name </th>

                                                      <th style="text-align: center; min-width:100px; ">Date of Birth</th>

                                                      <th style="text-align: center; min-width:80px; ">Title / Relationship</th>

                                                      <th style="text-align: center; min-width:80px; ">Owner ship %</th>

                                                      <th style="text-align: center; min-width:80px;">Duties</th>

                                                      <th style="text-align: center; min-width:80px; ">Inc/ Exc </th>

                                                      <th style="text-align: center; min-width:80px; ">Class Code</th>

                                                      <th style="text-align: center;">Remuneration / Payroll </th>

                                                      <th style="text-align: center;min-width:50px "></th>

                                                   </tr>

                                                </thead>

                                                <tbody id="IndividualsTableBody">
                                                  
                                                   @php $i = 1;$total = 0; @endphp

                                                   @if(count($individuals))

                                                   @foreach($individuals as $individual)
                                                   @php
                                                  $i++;
                                                  $payroll = str_replace(',', '', $individual->renumeration_payroll);
                                                  
                                                      @endphp

                                                   <tr @if($i == 1) id="IndividualsRecord" @endif>

                                                      <td style="text-align:center;vertical-align:top"><select name="individuals_state[]" id="individuals_state{{$i}}"  data-country="countries_states1" readonly value="GA" class="form-control statebond bfh-states"></select></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input" name="individuals_loc[]" value="1" readonly id="individuals_loc{{$i}}"><small class="help-block" style="display:none;">This field is Required.</small></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input" name="individuals_name[]" value="{{$individual->name}}" id="individuals_name{{$i}}"><small class="help-block" style="display:none;">This field is Required.</small></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control datepicker" name="individuals_dob[]" value="@if($individual->date_of_birth) {{date('m/d/Y',strtotime($individual->date_of_birth))}} @endif" id="individuals_dob{{$i}}"></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control" name="individuals_title[]" value="{{$individual->title_relationship}}" id="individuals_title{{$i}}"></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individuals_ownership" name="individuals_ownership[]" value="{{$individual->ownership}}" id="individuals_ownership{{$i}}" onkeypress="return isNumberKey(event)"></td>

                                                      <td style="text-align:center;vertical-align:top"><textarea class="form-control" name="individuals_duties[]" id="individuals_duties{{$i}}">{{$individual->duties}}</textarea></td>

                                                      <td style="text-align:center;vertical-align:top">

                                                         <select class="form-control individuals_incexc individual_input" name="individuals_incexc[]" id="individuals_incexc1">

                                                            <option value="">Select</option>

                                                            <option @if($individual->inc_exc == 'INC') selected @endif value="INC">INC</option>

                                                            <option @if($individual->inc_exc == 'EXC') selected @endif value="EXC">EXC</option>

                                                         </select>

                                                         <small class="help-block" style="display:none;">This field is Required.</small>

                                                      </td>

                                                      <td style="text-align:center;vertical-align:top">

                                                         <select class="form-control individuals_classcode @if($individual->inc_exc == 'EXC') select_readonly @endif " @if($individual->inc_exc == 'EXC') readonly @endif  name="individuals_classcode[]" id="individuals_classcode{{$i}}" value="{{$individual->classcode}}">

                                                            <option value="">Select</option>

                                                            @foreach($wccodes as $wccode)

                                                            <option value="{{$wccode->id}}" @if($wccode->state == $individual->state) style="display:block;" @else style="display:none;" @endif @if($wccode->id == $individual->classcode) selected @endif>{{$wccode->code_no}}</option>
                                                              
                                                            @endforeach

                                                         </select>

                                                      </td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input individuals_payroll" value="{{$individual->renumeration_payroll}}" name="individuals_remuneration[]" id="individuals_remuneration{{$i}}"><small class="help-block" style="display:none;">This field is Required.</small></td>

                                                      <td style="text-align:center;vertical-align:top"><a><i style="margin-left:0px;cursor:pointer;" class="fa fa-trash RemoveRow"></i></a></td>

                                                   </tr>

                                                   

                                                   @endforeach

                                                   @else

                                                   <tr id="IndividualsRecord">

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input" name="individuals_state[]" value="GA" readonly id="individuals_state1"></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input" name="individuals_loc[]" value="1" readonly id="individuals_loc1"><small class="help-block" style="display:none;">This field is Required.</small></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input" name="individuals_name[]" id="individuals_name1"><small class="help-block" style="display:none;">This field is Required.</small></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control datepicker" name="individuals_dob[]" id="individuals_dob1"></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control" name="individuals_title[]" id="individuals_title1"></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individuals_ownership" name="individuals_ownership[]" id="individuals_ownership1"></td>

                                                      <td style="text-align:center;vertical-align:top"><textarea class="form-control" name="individuals_duties[]" id="individuals_duties1"></textarea></td>

                                                      <td style="text-align:center;vertical-align:top">

                                                      <select class="form-control individuals_incexc individual_input" name="individuals_incexc[]" id="individuals_incexc">

                                                            <option value="">Select</option>

                                                            <option value="INC">INC</option>

                                                            <option value="EXC">EXC</option>

                                                         </select>

                                                         <small class="help-block" style="display:none;">This field is Required.</small>

                                                      </td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individuals_classcode" name="individuals_classcode[]" id="individuals_classcode1"></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input individuals_payroll" name="individuals_remuneration[]" id="individuals_remuneration1"><small class="help-block" style="display:none;">This field is Required.</small></td>

                                                      <td style="text-align:center;vertical-align:top"><a><i style="margin-left:0px;cursor:pointer;" class="fa fa-trash RemoveRow"></i></a></td>

                                                   </tr>

                                                   @endif

                                                </tbody>

                                             </table>
                                          </div>
                                       </div> 

                                         <div class="clearfix"></div>

                                        <div class="form-tab" id="ownershiperror" style="display:none;">

                                          <div class="col-md-12"><span class="help-block">Ownership Percentage should not be more than 100%.</span></div>

                                        </div>

                                        <!-- <div class="form-tab pull-right">

                                          <label class="col-md-12 control-label" style="display: flex;align-items: center;justify-content: end;"><strong>Total</strong> : <input readonly type="text" class="form-control" value="{{number_format($total)}}" id="amountTotal" style="width: 12%;margin-left: 7px;text-align:right;min-width: 100px;"></label>

                                       </div> -->



                                       <!-- <div class="form-tab">

                                          <label class="col-md-3 control-label">Remarks :</label>

                                          <div class="col-lg-7 col-md-9 p-0">

                                             <textarea class="form-control" style="height:80px !important" placeholder="Remarks" name="remarks" id="remarks">{{$bond->remarks}}</textarea>

                                                @if ($errors->has('remarks'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('remarks') }}</strong>

                                                   </span>

                                                @endif

                                          </div>

                                       </div> -->



                                       <div class="row">

                                          <div class="col-md-12">

                                                   <ul class="pager wizard">

                                                         <li class="st_previous previous"><a href="#step1" data-toggle="tab" data-step="1" class="activebtn prev_btn"> <<< Previous</a></li>

                                                         <li class="st_next next"><a href="#step3" data-toggle="tab" data-step="3" class="activebtn next_btn">Next >>></a></li>

                                                   </ul>

                                          </div>

                                       </div>

                                    </div>

                                    @endif

                                    

                                    @if($bond->type == "Bond")
                                    <div class="tab-pane fade" id="step2">
                                       <div class="form-tab">                                    
                                         
                                          <label class="col-md-3 control-label"> Type of Bond: </label>
                                          <div class="col-lg-7 col-md-9">
                                             <div class="row">
                                                <div class="col-md-4 col-xs-4">
                                                   <input class="form-control" type="text" name="Type of Bond" id="typeofbond_info" placeholder="Type of Bond" value="{{$bond->type_of_bond}}"  readonly>
                                                   @if ($errors->has('cont_telephone_number2'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('cont_telephone_number2') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4 col-xs-4">
                                                   <input class="form-control" type="text" name="amount" id="state_int_hour_initial" value="{{$bond->amount }}" placeholder="Amount">
                                                   @if ($errors->has('cont_telephone_type2'))
                                                   <span class="help-block">
                                                      <strong>{{ $errors->first('cont_telephone_type2') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4 col-xs-4">
                                                   <input type="text" class="form-control datepicker date-icon" id="effective_date_bond"  name="effective_date"  value="{{$bond->effective_date }}"  placeholder="Effective date">
                                                </div>
                                                
                                             </div>

                                          </div>                             
                                       </div>

                                       <div class="form-tab">
                                          <label class="col-md-3 control-label reslabel">Who is requiring the Bind(Obligee) :</label>
                                          <div class="col-lg-7 col-md-8">
                                             <?php 
                                             $obligees=DB::table('quote_address')->get();
                                             ?>
                                              <select name="Obligee" id="Obligee_name" class="form-control" placeholder="" required>
                                                <option value="">Select</option>
                                                @foreach($obligees as $obligee)
                                                   <option value="{{$obligee->Obligee_name}}" @if($bond->obilgee == $obligee->Obligee_name) selected @endif>{{$obligee->Obligee_name}}</option>
                                                @endforeach
                                             </select>
                                          </div>
                                          <div class="col-lg-1 col-md-2" style="display:flex;">
                                             <a href="" data-toggle="modal" data-target="#MyCustomModal"
                                                class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp; <br>
                                             <a href="" data-toggle="modal" data-target="#mycustomcatemodel" class="redius"><i class="fa fa-minus"></i></a>                                                 
                                          </div>
                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"></span></div>
                                       </div>
                                       

                                       <div class="form-tab">
                                          <label class="col-md-3 control-label">Address :</label>
                                          <div class="col-lg-7 col-md-9">
                                            <input type="text"  id="sameasbusiness" name="sameasbusinessadd" value="{{$bond->obilgee_address}}" class="form-control addresses">
                                          </div>
                                          
                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"></span></div>
                                       </div>
                                       <div class="form-tab">
                                          <label class="col-md-3 control-label">Address1 :</label>
                                          <div class="col-lg-7 col-md-9">
                                            <input type="text" placeholder="" id="sameasbusiness"  value="{{$bond->Obligee_address1}}" name="Obligee_address1"  class="form-control">
                                          </div>
                                          
                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"></span></div>
                                       </div>
                                       <div class="form-tab">
                                          <label class="col-md-3 control-label">Address2 :</label>
                                          <div class="col-lg-7 col-md-9">
                                            <input type="text" placeholder="" id="sameasbusiness" name="obligee_address2"  value="{{$bond->obligee_address2}}" class="form-control">
                                          </div>
                                          
                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"></span></div>
                                       </div>
                                       <div class="form-tab">               
                                                                                 
                                          <label class="col-md-3 control-label">City/State/Zip</label>
                                          <div class="col-lg-7 col-md-9">
                                             <div class="row">
                                                <div class="col-md-4 col-xs-4">
                                                   <input class="form-control" rows="1" placeholder="City" name="obilgee_city" value="{{$bond->obilgee_city}}" id="bligee_city"/>
                                                </div>  
                                                <div class="col-md-4 col-xs-4">
                                                   <select name="obilgee_state" id="bligee_state" class="form-control-insu form-control" placeholder="State">
                                                      <option value="GA" @if($bond->obilgee_state == "GA") selected @endif>GA</option>
                                                      <option value="AK" @if($bond->obilgee_state == "AK") selected @endif>AK</option>
                                                      <option value="AS" @if($bond->obilgee_state == "AS") selected @endif>AS</option>
                                                      <option value="AZ" @if($bond->obilgee_state == "AZ") selected @endif>AZ</option>
                                                      <option value="AR" @if($bond->obilgee_state == "AR") selected @endif>AR</option>
                                                      <option value="CA" @if($bond->obilgee_state == "CA") selected @endif>CA</option>
                                                      <option value="CO" @if($bond->obilgee_state == "CO") selected @endif>CO</option>
                                                      <option value="CT" @if($bond->obilgee_state == "CT") selected @endif>CT</option>
                                                      <option value="DE" @if($bond->obilgee_state == "DE") selected @endif>DE</option>
                                                      <option value="DC" @if($bond->obilgee_state == "DC") selected @endif>DC</option>
                                                      <option value="FM" @if($bond->obilgee_state == "FM") selected @endif>FM</option>
                                                      <option value="FL" @if($bond->obilgee_state == "FL") selected @endif>FL</option>
                                                      <option value="GA" @if($bond->obilgee_state == "GA") selected @endif>GA</option>
                                                      <option value="GU" @if($bond->obilgee_state == "GU") selected @endif>GU</option>
                                                      <option value="HI" @if($bond->obilgee_state == "HI") selected @endif>HI</option>
                                                      <option value="ID" @if($bond->obilgee_state == "ID") selected @endif>ID</option>
                                                      <option value="IL" @if($bond->obilgee_state == "IL") selected @endif>IL</option>
                                                      <option value="IN" @if($bond->obilgee_state == "IN") selected @endif>IN</option>
                                                      <option value="IA" @if($bond->obilgee_state == "IA") selected @endif>IA</option>
                                                      <option value="KS" @if($bond->obilgee_state == "KS") selected @endif>KS</option>
                                                      <option value="KY" @if($bond->obilgee_state == "KY") selected @endif>KY</option>
                                                      <option value="LA" @if($bond->obilgee_state == "LA") selected @endif>LA</option>
                                                      <option value="ME" @if($bond->obilgee_state == "ME") selected @endif>ME</option>
                                                      <option value="MH" @if($bond->obilgee_state == "MH") selected @endif>MH</option>
                                                      <option value="MD" @if($bond->obilgee_state == "MD") selected @endif>MD</option>
                                                      <option value="MA" @if($bond->obilgee_state == "MA") selected @endif>MA</option>
                                                      <option value="MI" @if($bond->obilgee_state == "MI") selected @endif>MI</option>
                                                      <option value="MN" @if($bond->obilgee_state == "MN") selected @endif>MN</option>
                                                      <option value="MS" @if($bond->obilgee_state == "MS") selected @endif>MS</option>
                                                      <option value="MO" @if($bond->obilgee_state == "MO") selected @endif>MO</option>
                                                      <option value="MT" @if($bond->obilgee_state == "MT") selected @endif>MT</option>
                                                      <option value="NE" @if($bond->obilgee_state == "NE") selected @endif>NE</option>
                                                      <option value="NV" @if($bond->obilgee_state == "NV") selected @endif>NV</option>
                                                      <option value="NH" @if($bond->obilgee_state == "NH") selected @endif>NH</option>
                                                      <option value="NJ" @if($bond->obilgee_state == "NJ") selected @endif>NJ</option>
                                                      <option value="NM" @if($bond->obilgee_state == "NM") selected @endif>NM</option>
                                                      <option value="NY" @if($bond->obilgee_state == "NY") selected @endif>NY</option>
                                                      <option value="NC" @if($bond->obilgee_state == "NC") selected @endif>NC</option>
                                                      <option value="ND" @if($bond->obilgee_state == "ND") selected @endif>ND</option>
                                                      <option value="MP" @if($bond->obilgee_state == "MP") selected @endif>MP</option>
                                                      <option value="OH" @if($bond->obilgee_state == "OH") selected @endif>OH</option>
                                                      <option value="OK" @if($bond->obilgee_state == "OK") selected @endif>OK</option>
                                                      <option value="OR" @if($bond->obilgee_state == "OR") selected @endif>OR</option>
                                                      <option value="PW" @if($bond->obilgee_state == "PW") selected @endif>PW</option>
                                                      <option value="PA" @if($bond->obilgee_state == "PA") selected @endif>PA</option>
                                                      <option value="PR" @if($bond->obilgee_state == "PR") selected @endif>PR</option>
                                                      <option value="RI" @if($bond->obilgee_state == "RI") selected @endif>RI</option>
                                                      <option value="SC" @if($bond->obilgee_state == "SC") selected @endif>SC</option>
                                                      <option value="SD" @if($bond->obilgee_state == "SD") selected @endif>SD</option>
                                                      <option value="TN" @if($bond->obilgee_state == "TN") selected @endif>TN</option>
                                                      <option value="TX" @if($bond->obilgee_state == "TX") selected @endif>TX</option>
                                                      <option value="UT" @if($bond->obilgee_state == "UT") selected @endif>UT</option>
                                                      <option value="VT" @if($bond->obilgee_state == "VT") selected @endif>VT</option>
                                                      <option value="VI" @if($bond->obilgee_state == "VI") selected @endif>VI</option>
                                                      <option value="VA" @if($bond->obilgee_state == "VA") selected @endif>VA</option>
                                                      <option value="WA" @if($bond->obilgee_state == "WA") selected @endif>WA</option>
                                                      <option value="WV" @if($bond->obilgee_state == "WV") selected @endif>WV</option>
                                                      <option value="WI" @if($bond->obilgee_state == "WI") selected @endif>WI</option>
                                                      <option value="WY" @if($bond->obilgee_state == "WY") selected @endif>WY</option>
                                                   </select>                                               
                                                </div> 
                                                <div class="col-md-4 col-xs-4">
                                                   <input type="text" id="bligee_zip" name="obilgee_zip" value="{{$bond->obilgee_zip}}" class="form-control" placeholder="Zip">                    
                                                </div>
                                             </div>
                                          </div>
                                       </div>   
                                       <div class="form-tab">
                                          <label class="col-md-3 control-label reslabel">Does Oblige require their own bond form?</label>
                                          <div class="col-md-3">
                                             <input type="checkbox" placeholder="" id="sameasbusiness" value="1" @if($bond->sameasbusiness == "1") checked @endif name="sameasbusiness" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                             <label class="if_yes">YES</label>                                                                                            
                                             <input type="checkbox" placeholder="" id="sameasbusiness" value="1" name="sameasbusiness" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                             <label>NO</label>
                                          </div>
                                          <div class="col-md-5">                                            
                                             <label>if yes please attach a copy if possible</label>
                                          </div>
                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"></span></div>                                      
                                       </div>
                                       <!--<div class="form-tab">

                                          <label class="col-md-3 control-label">Applicant Name(as it is apper on the bond)</label>

                                          <div class="col-md-7">

                                             <input type="text" name="company_name" id="" class="form-control" placeholder="">

                                             @if ($errors->has('company_name'))

                                                <span class="help-block">

                                                <strong>{{ $errors->first('company_name') }}</strong>

                                                </span>

                                             @endif

                                          </div>

                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"></span></div>

                                       </div>-->
                                       <div class="form-tab">

                                        
                                           <!-- 
                                          <div class="col-md-7">
                                               <label class="col-md-3 control-label">Type of Bond :</label>
                                             <input type="text" id="type_of_insurance1_bond" class="form-control" placeholder="Type of Insurance" readonly>

                                          </div> -->
                                       
                                          <?php 
                                             $selectedTypes = array_map('trim', explode(',', $bond->businesstype ?? ''));
                                          ?>
                                          <label class="col-md-3 col-sm-3 col-xs-12 control-label">Data Business started</label>
                                          <div class="col-lg-7 col-md-9">
                                             <div class="row">
                                                <div class="col-md-3">
                                                   <input class="form-control datepicker date-icon" type="text" name="data_business_date1" id="data_business_date1" value="{{$bond->data_business_date1}}"placeholder="mm/dd/yyyy">                                              
                                                   <span class="help-block">
                                                   <strong></strong>
                                                   </span>                                               
                                                </div>
                                                <div class="col-md-9" style="display: flex;column-gap: 5px;">                                                    
                                                   <span class="col-md-2 pad checkpart">
                                                      <input type="checkbox"  name="businesstype[]" id="individule" value="1"  @if(in_array("1", $selectedTypes)) checked @endif onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                      <label class="" for="individule">Individule</label>
                                                   </span>
                                                   <span class="col-md-2 pad checkpart">
                                                      <input type="checkbox"  name="businesstype[]" id="partnership" value="2" @if(in_array("2", $selectedTypes)) checked @endif onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                      <label class="s" for="partnership">Partnership</label>
                                                   </span>
                                                   <span class="col-md-2 pad checkpart">
                                                      <input type="checkbox"  name="businesstype[]" id="corporation" value="3"  @if(in_array("3", $selectedTypes)) checked @endif onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                      <label class="" for="corporation">Corporation</label>
                                                   </span>
                                                   <span class="col-md-2 pad">
                                                      <input type="checkbox"  name="businesstype[]" id="s_crop" value="4"  @if(in_array("4", $selectedTypes)) checked @endif onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                      <label class="" for="s_crop">S crop</label>
                                                   </span>
                                                   <span class="col-md-2 pad">
                                                      <input type="checkbox"  name="businesstype[]" id="llp" value="5"  @if(in_array("5", $selectedTypes)) checked @endif onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                      <label for="llp">LLP</label>
                                                   </span>
                                                </div>
                                             </div>
                                          </div>                                                           
                                       </div>
                                       <!--
                                       <div class="form-tab ">

                                          <label class="col-md-3 col-sm-3 col-xs-12 control-label">Country / SS or TaxID / Phone / Fax :</label>
                                          
                                          <div class="col-md-7">

                                             <div class="row">

                                                <div class="col-md-3">

                                                   <select name="info_country_bond" id="countries_states1_info" data-country="USA"  class="form-control bfh-countries countryId">

                                                      <option value="">Select</option>

                                                      <option value="USA">USA</option>

                                                      <option value="India">India</option>

                                                   </select>

                                                </div>

                                                <div class="col-md-3">

                                                   <input id="info_tax" name="info_tax_bond" id="info_taxid"   class="form-control" placeholder="SS# or Tax ID#">

                                                </div>

                                                <div class="col-md-3">

                                                   <input id="info_phon" name="info_phon_bond" id="info_phon"   class="form-control" placeholder="Phone No">

                                                </div>


                                                <div class="col-md-3">

                                                   <input id="info_fax" name="info_fax_bond" id="info_fax"   class="form-control" placeholder="Fax">

                                                </div>

                                             </div>

                                          </div>

                                          

                                       </div>
                                                   --><!--
                                       <div class="form-tab">

                                          <label class="col-md-3 col-sm-3 col-xs-12 control-label">Name of Bank / Bank Address :</label>

                                          <div class="col-md-7">

                                             <div class="row">
                                             
                                                <div class="col-md-6">

                                                <input type="text" name="info_bankname_bond" id="info_bankname_bond" class="form-control" placeholder="Bank Name">

                                                </div>
                                                   <div class="col-md-6">
                                                   <input class="form-control" rows="1" placeholder="Bank Address" name="info_bankaddress_bond" id="info_bankaddress_bond"/> 

                                                </div>

                                             </div>

                                          </div>                                                                                    

                                       </div>
                                       <div class="form-tab ">

                                          <label class="col-md-3 col-sm-3 col-xs-12 control-label">Bank Contact Name / Phone Number / Years / Credit line :</label>

                                          <div class="col-md-7">

                                             <div class="row">

                                                <div class="col-md-3">

                                                   <input name="info_bankcontact_bond" id="bankcontact_info" class="form-control" placeholder="Bank Contact Name">                                   

                                                </div>

                                                <div class="col-md-3">

                                                   <input id="info_contectphon" name="info_contectphon_bond" id="info_contectphone"   class="form-control" placeholder="Contact Phone Number">

                                                </div>

                                                <div class="col-md-3">

                                                   <input id="info_yearwith" name="info_yearwith_bond" id="info_yearwith"   class="form-control" placeholder="Years with Bank">

                                                </div>


                                                <div class="col-md-3">

                                                   <input id="info_craditline" name="info_craditline_bond" id="info_craditline"   class="form-control" placeholder="Credit line $">

                                                </div>

                                             </div>

                                          </div>

                                       </div>
                                                   -->             
                                       <!--
                                       <div class="form-tab">

                                          <label class="col-md-3 col-sm-3 col-xs-12 control-labell">Prior Surety?</label>

                                          <div class="col-md-2">

                                             <input type="checkbox" placeholder="" id="prior_surety" value="1" name="priorsurety" onclick="FillBilling(this.form)" class="form-group-checkbox">

                                                <label>YES</label>

                                           </div>
                                          <div class="col-md-2">

                                             <input type="checkbox" placeholder="" id="prior_surety" value="1" name="priorsurety" onclick="FillBilling(this.form)" class="form-group-checkbox">

                                             <label>NO</label>

                                          </div>
                                          <div class="col-md-4">

                                          

                                             <label>if yes, please give name and reason for change</label>

                                          </div>
                                       </div>              
                                                   -->
                                       <div class="form-tab">
                                          <label class="col-md-3 col-sm-3 col-xs-12 control-label reslabel">Has the business or any principal involved:</label>
                                             <div class="col-md-2">
                                                <label class="reslabel">#yes, attach an explanation</label>
                                             </div>
                                              <div class="col-md-5">
                                                  <input id="info_yearwith" name="info_yearwith_bond" id="info_yearwith"  value="{{$bond->info_yearwith_bond}}" class="form-control" >
                                              </div>                                            
                                       </div>

                                       <div class="form-tab">
                                          <label class="col-md-3 col-xs-8 control-label reslabel">Have any outstanding collection items or liens?</label>
                                          <div class="col-md-4  col-xs-4">
                                             <span class="lines_checkbox ">  
                                                <input type="checkbox" placeholder="" id="outstanding" value="1" @if($bond->outstanding == "1") checked @endif name="outstanding" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label class="if_yes" >YES</label>
                                                <input type="checkbox" placeholder="" id="outstanding" value="2" @if($bond->outstanding == "2") checked @endif name="outstanding" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label>NO</label>
                                             </span>                                                                                      
                                          </div>   
                                       </div>

                                       <div class="form-tab">
                                          <label class="col-md-3  col-xs-8 control-label reslabel">Ever had any lawsuits or judgments against them?</label>
                                          <div class="col-md-3 col-xs-4">
                                            
                                             <span class="lines_checkbox ">  
                                                <input type="checkbox" placeholder="" id="prior_surety" value="1" @if($bond->lawsuits_or_judgments == "1") checked @endif  name="lawsuits_or_judgments" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label class="if_yes">YES</label>
                                                <input type="checkbox" placeholder="" id="prior_surety" value="2" @if($bond->lawsuits_or_judgments == "2") checked @endif name="lawsuits_or_judgments" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label>NO</label>
                                             </span>                                        
                                          </div>
                                       </div>

                                       <div class="form-tab">
                                          <label class="col-md-3  col-xs-8 control-label reslabel">Ever failed in business or declared bankruptcy?</label>
                                          <div class="col-md-3 col-xs-4">
                                             
                                             <span class="lines_checkbox">  
                                                <input type="checkbox" placeholder="" id="prior_surety" value="1" name="business_or_declared" @if($bond->business_or_declared == "1") checked @endif onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label class="if_yes">YES</label>
                                                <input type="checkbox" placeholder="" id="prior_surety" value="2" name="business_or_declared" @if($bond->business_or_declared == "2") checked @endif onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label>NO</label>
                                             </span>
                                          </div>
                                       </div>

                                       <div class="form-tab">
                                          <label class="col-md-3  col-xs-8 control-label reslabel">Ever been refused a license or bond canceled or denied?</label>
                                          <div class="col-md-3  col-xs-4">
                                             <span class="lines_checkbox ">  
                                                <input type="checkbox" placeholder="" id="prior_surety" value="1" name="license_or_bond_cancelled" @if($bond->license_or_bond_cancelled == "1") checked @endif  onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label class="if_yes">YES</label>
                                                <input type="checkbox" placeholder="" id="prior_surety" value="2" name="license_or_bond_cancelled" @if($bond->license_or_bond_cancelled == "2") checked @endif  onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label>NO</label>
                                             </span>                                          
                                          </div>
                                       </div>
                                       <div class="row">

                                          <div class="col-md-12">

                                                   <ul class="pager wizard">

                                                         <li class="st_previous previous"><a href="#step2" data-toggle="tab" data-step="1" class="activebtn prev_btn"><<< Previous</a></li>

                                                         <li class="st_next next"><a href="#step3" data-toggle="tab" data-step="3" class="activebtn next_btn">Next >>></a></li>

                                                   </ul>

                                          </div>

                                       </div>
                                    </div>
                                    @endif

                                    <?php $formlist = DB::table('form_information')->where('quoteit',$bond->id)->get(); ?>

                                    <div class="tab-pane fade" id="step3">
                                    
                                    <?php if($bond->type == 'Insurance') { ?>
                                    <div id="formSelection" class="form-tab" style="margin-top: 10px;">
                                       <div class="table-responsive">
                                          <table class="table table-hover table-bordered dataTable no-footer text-left" >

                                             <thead class="table-thead">

                                                <tr>

                                                   <th style="text-align: center; min-width:60px;" >No </th>

                                                   <th style="text-align: center; min-width:80px; ">Form Name </th>

                                                   <th style="text-align: center; min-width:100px; ">Accord View </th>

                                                   <th style="text-align: center; min-width:100px; ">DMI View </th>

                                                </tr>

                                             </thead>

                                             <tbody>

                                             @foreach($formlist as $index => $form)
                                             <tr>
                                                <td>{{ $index+1 }}</td>
                                                <?php  $formno = DB::table('forms')->where('aggtypes','Quote Form')->where('name',$form->form_id)->first(); ?>
                                                <td>{{$formno->formno ?? ''}} ({{$form->form_id}})</td>
                                                <?php if($formno->formno == "Accord 125"){
                                                         $pdf = 'Acord125CommInsApp.pdf';
                                                      } elseif($formno->formno == "Accord 126 GL") {
                                                         $pdf = 'Acord 126 GL.pdf';
                                                      } elseif($formno->formno == "Accord 37") {
                                                         $pdf = 'Acord-37.pdf';
                                                      } elseif($formno->formno == "Acord-140") {
                                                         $pdf = 'Acord 140 Prop.pdf';
                                                      } elseif($formno->formno == "Accord 25") {
                                                         $pdf = 'acord_25.pdf';
                                                      } else{
                                                         $pdf = '';
                                                      }
                                                   ?>
                                                <td style="width:10%;">
                                                   <div style="display: flex; align-items: center; justify-content: center; gap: 15px;">
                                                   <a class="" href="{{ asset('public/Accordpdf/' . $pdf) }}" target="_blank">
                                                      <i class="fa fa-eye" aria-hidden="true" style="color: #0c80e3;" title="Accord View"></i>
                                                    </a>
                                                   <input type="checkbox" class="accord-checkbox" data-index="{{ $index+1 }}" data-pdf="{{$pdf}}" data-formno="{{ $formno->formno ?? '' }}" data-formid="{{ $form->form_id }}">
                                                   </div>
                                                </td>
                                                <td style="width:10%;">
                                                   <div style="display: flex; align-items: center; justify-content: center; gap: 15px;">
                                                   <a class="" href="{{ asset('public/adminupload/' . $form->licensecopy) }}" target="_blank">
                                                      <i class="fa fa-eye" aria-hidden="true" style="color: #0c80e3;" title="DMI View"></i>
                                                    </a>
                                                    <input type="checkbox" class="dmi-checkbox" data-index="{{ $index+1 }}" data-dpdf="{{$form->licensecopy}}" data-formno="{{ $formno->formno ?? '' }}" data-formid="{{ $form->form_id }}">
                                                   </div>
                                                </td>
                                             </tr>

                                             @endforeach
                                                

                                             </tbody>

                                          </table>
                                       </div>
                                    </div>
                                    <?php } ?>
                                    
                                       <div class="row">
                                          <div class="col-md-12">
                                                   
                                                   <ul class="pager wizard">

                                                         <li class="st_previous previous"><a href="#step2" data-toggle="tab" data-step="1" class="activebtn prev_btn"> <<< Previous</a></li>

                                                         <li class="st_next next"><a href="#step4" data-toggle="tab" data-step="3" class="activebtn next_btn">Next >>></a></li>

                                                   </ul>
                                          </div>

                                       </div>
                                    
                                    </div>


                                    <div class="tab-pane fade" id="step4">

                                       <?php if($bond->type == 'Insurance') { ?>

                                       <div class="table-responsive">
                                          <table id="selectedReportsTable" class="table table-hover table-bordered dataTable no-footer text-left" >

                                             <thead class="table-thead">

                                                <tr>

                                                   <th style="text-align: center; min-width:60px;" >No </th>

                                                   <th style="text-align: center; min-width:80px; ">Insurance Company </th>

                                                   <th style="text-align: center; min-width:80px; ">Email </th>

                                                   <th style="text-align: center; min-width:100px; " title="Accordian View"> Accord View</th>

                                                   <th style="text-align: center; min-width:100px; " title="DMI View">DMI View </th>

                                                   <th style="text-align: center; min-width:100px; " title="Company Application"> Co. App.</th>

                                                   <th style="text-align: center; min-width:100px; "> Action</th>

                                                </tr>

                                             </thead>

                                             <tbody>

                                             
                                             </tbody>

                                          </table>
                                       </div>

                                       <?php } ?>

                                       <?php if($bond->type == 'Bond') { ?>

                                       <div class="row">
                                       <div class="form-tab">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">List of Company:</label>
                                                   <div class="col-sm-8">
                                                         <select type="text" name="companylist[]" id="companylist" class="form-control select-box companylist" multiple>
                                                         </select>
                                                   </div>   
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Name of Bank:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="bankname" id="bankname" value="{{$bond->bankname}}" class="form-control">
                                                   </div>  
                                                   <label class="col-sm-2 col-xs-12 control-label">Bank Address:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="bankaddress" id="bankaddress" value="{{$bond->bankaddress}}" class="form-control">
                                                   </div>  
                                                    
                                                </div>
                                                
                                             </div>    
                                       </div> 
                                    
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Bank Contact Name:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="bankcontact" id="bankcontact" value="{{$bond->bankcontact}}" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Contact Phone Number:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="contactphone" id="contactphone" value="{{$bond->contactphone}}" class="form-control">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Years with Bank:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="yearwithbank" id="yearwithbank" value="{{$bond->yearwithbank}}" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Credit line:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="creditline" id="creditline" value="{{$bond->creditline}}" class="form-control">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Prior Surety?:</label>
                                                   <div class="col-sm-3">
                                                         <input type="checkbox" id="priorsurety" value="1" name="priorsurety" @if($bond->priorsurety == "1") checked @endif class="form-group-checkbox">
                                                         <label class="if_yes">YES</label>                                                                                            
                                                         <input type="checkbox" id="priorsurety" value="2" name="priorsurety" @if($bond->priorsurety == "2") checked @endif class="form-group-checkbox">
                                                         <label>NO</label>
                                                   </div> 
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Owner Name:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="nameowner" id="nameowner" value="{{$bond->nameowner}}" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Owner SSN:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="ssnowner" id="ssnowner" value="{{$bond->ssnowner}}" class="form-control">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Owner Email:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="emailowner" id="emailowner" value="{{$bond->emailowner}}" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Owner DOB:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="dobowner" id="dobowner" value="{{$bond->dobowner}}" class="form-control datepicker date-icon">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label"></label>
                                                   <div class="col-sm-3">
                                                         <input type="checkbox" id="ownrent" value="1" name="ownrent" @if($bond->ownrent == "1") checked @endif class="form-group-checkbox">
                                                         <label class="if_yes">Own</label>                                                                                            
                                                         <input type="checkbox" id="ownrent" value="2" name="ownrent" @if($bond->ownrent == "2") checked @endif class="form-group-checkbox">
                                                         <label>Rent</label>
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Home Address:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="addressowner" id="addressowner" value="{{$bond->addressowner}}" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">City / State / Zip:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="cityowner" id="cityowner" value="{{$bond->cityowner}}" class="form-control">
                                                   </div> 
                                                   <div class="col-sm-2">
                                                         <select type="text" name="stateowner" id="stateowner" class="form-control">
                                                            <option value="">Select</option>
                                                            <option value="AK" @if($bond->stateowner == "AK") selected @endif>AK</option>
                                                            <option value="AS" @if($bond->stateowner == "AS") selected @endif>AS</option>
                                                            <option value="AZ" @if($bond->stateowner == "AZ") selected @endif>AZ</option>
                                                            <option value="AR" @if($bond->stateowner == "AR") selected @endif>AR</option>
                                                            <option value="CA" @if($bond->stateowner == "CA") selected @endif>CA</option>
                                                            <option value="CO" @if($bond->stateowner == "CO") selected @endif>CO</option>
                                                            <option value="CT" @if($bond->stateowner == "CT") selected @endif>CT</option>
                                                            <option value="DE" @if($bond->stateowner == "DE") selected @endif>DE</option>
                                                            <option value="DC" @if($bond->stateowner == "DC") selected @endif>DC</option>
                                                            <option value="FM" @if($bond->stateowner == "FM") selected @endif>FM</option>
                                                            <option value="FL" @if($bond->stateowner == "FL") selected @endif>FL</option>
                                                            <option value="GA" @if($bond->stateowner == "GA") selected @endif>GA</option>
                                                            <option value="GU" @if($bond->stateowner == "GU") selected @endif>GU</option>
                                                            <option value="HI" @if($bond->stateowner == "HI") selected @endif>HI</option>
                                                            <option value="ID" @if($bond->stateowner == "ID") selected @endif>ID</option>
                                                            <option value="IL" @if($bond->stateowner == "IL") selected @endif>IL</option>
                                                            <option value="IN" @if($bond->stateowner == "IN") selected @endif>IN</option>
                                                            <option value="IA" @if($bond->stateowner == "IA") selected @endif>IA</option>
                                                            <option value="KS" @if($bond->stateowner == "KS") selected @endif>KS</option>
                                                            <option value="KY" @if($bond->stateowner == "KY") selected @endif>KY</option>
                                                            <option value="LA" @if($bond->stateowner == "LA") selected @endif>LA</option>
                                                            <option value="ME" @if($bond->stateowner == "ME") selected @endif>ME</option>
                                                            <option value="MH" @if($bond->stateowner == "MH") selected @endif>MH</option>
                                                            <option value="MD" @if($bond->stateowner == "MD") selected @endif>MD</option>
                                                            <option value="MA" @if($bond->stateowner == "MA") selected @endif>MA</option>
                                                            <option value="MI" @if($bond->stateowner == "MI") selected @endif>MI</option>
                                                            <option value="MN" @if($bond->stateowner == "MN") selected @endif>MN</option>
                                                            <option value="MS" @if($bond->stateowner == "MS") selected @endif>MS</option>
                                                            <option value="MO" @if($bond->stateowner == "MO") selected @endif>MO</option>
                                                            <option value="MT" @if($bond->stateowner == "MT") selected @endif>MT</option>
                                                            <option value="NE" @if($bond->stateowner == "NE") selected @endif>NE</option>
                                                            <option value="NV" @if($bond->stateowner == "NV") selected @endif>NV</option>
                                                            <option value="NH" @if($bond->stateowner == "NH") selected @endif>NH</option>
                                                            <option value="NJ" @if($bond->stateowner == "NJ") selected @endif>NJ</option>
                                                            <option value="NM" @if($bond->stateowner == "NM") selected @endif>NM</option>
                                                            <option value="NY" @if($bond->stateowner == "NY") selected @endif>NY</option>
                                                            <option value="NC" @if($bond->stateowner == "NC") selected @endif>NC</option>
                                                            <option value="ND" @if($bond->stateowner == "ND") selected @endif>ND</option>
                                                            <option value="MP" @if($bond->stateowner == "MP") selected @endif>MP</option>
                                                            <option value="OH" @if($bond->stateowner == "OH") selected @endif>OH</option>
                                                            <option value="OK" @if($bond->stateowner == "OK") selected @endif>OK</option>
                                                            <option value="OR" @if($bond->stateowner == "OR") selected @endif>OR</option>
                                                            <option value="PW" @if($bond->stateowner == "PW") selected @endif>PW</option>
                                                            <option value="PA" @if($bond->stateowner == "PA") selected @endif>PA</option>
                                                            <option value="PR" @if($bond->stateowner == "PR") selected @endif>PR</option>
                                                            <option value="RI" @if($bond->stateowner == "RI") selected @endif>RI</option>
                                                            <option value="SC" @if($bond->stateowner == "SC") selected @endif>SC</option>
                                                            <option value="SD" @if($bond->stateowner == "SD") selected @endif>SD</option>
                                                            <option value="TN" @if($bond->stateowner == "TN") selected @endif>TN</option>
                                                            <option value="TX" @if($bond->stateowner == "TX") selected @endif>TX</option>
                                                            <option value="UT" @if($bond->stateowner == "UT") selected @endif>UT</option>
                                                            <option value="VT" @if($bond->stateowner == "VT") selected @endif>VT</option>
                                                            <option value="VI" @if($bond->stateowner == "VI") selected @endif>VI</option>
                                                            <option value="VA" @if($bond->stateowner == "VA") selected @endif>VA</option>
                                                            <option value="WA" @if($bond->stateowner == "WA") selected @endif>WA</option>
                                                            <option value="WV" @if($bond->stateowner == "WV") selected @endif>WV</option>
                                                            <option value="WI" @if($bond->stateowner == "WI") selected @endif>WI</option>
                                                            <option value="WY" @if($bond->stateowner == "WY") selected @endif>WY</option>
                                                         </select>
                                                   </div>  
                                                   <div class="col-sm-3">
                                                         <input type="text" name="zipowner" id="zipowner" value="{{$bond->zipowner}}" class="form-control">
                                                   </div>    
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Owner Phone:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="phoneowner" id="phoneowner" value="{{$bond->phoneowner}}" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Owner Spouse:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="spouseowner" id="spouseowner" value="{{$bond->spouseowner}}" class="form-control">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Net Worth $:</label>
                                                   <div class="col-sm-2 networthin">
                                                         <input type="text" name="networth" id="networth" value="{{$bond->networth}}" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-1 col-xs-12 control-label businesso">Business Ownership %:</label>
                                                   <div class="col-sm-2 businessoin">
                                                         <input type="text" name="ownership" id="ownership" value="{{$bond->ownership}}" class="form-control">
                                                   </div>  
                                                   <label class="col-sm-1 col-xs-12 control-label yrsind">Yrs of industry experience:</label>
                                                   <div class="col-sm-2 yrsindinpu">
                                                         <input type="text" name="expindustry" id="expindustry" value="{{$bond->expindustry}}" class="form-control">
                                                   </div>    
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Owner's Name:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="finname" id="finname" value="{{$bond->finname}}" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Statement as of Date:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="findate" id="findate" value="{{$bond->findate}}" class="form-control datepicker">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Cash on hand and in banks:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="cashonhand" id="cashonhand" value="{{$bond->cashonhand}}" data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Accounts payable:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="accpay" id="accpay" value="{{$bond->accpay}}" data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Savings Accounts:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="saveacc" id="saveacc"  value="{{$bond->saveacc}}" data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Notes Payable to banks:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="notepay" id="notepay"  value="{{$bond->notepay}}" data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">IRA or retirement accounts:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="iraacc" id="iraacc"  value="{{$bond->iraacc}}" data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Notes Payable to others (describe):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="notepayother" id="notepayother"  value="{{$bond->notepayother}}" data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Accounts & Notes Receivable:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="receivable" id="receivable"  value="{{$bond->receivable}}"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Installment Accounts (describe):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="insacc" id="insacc"  value="{{$bond->insacc}}"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Life insurance (cash surrender value only):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="lifeins" id="lifeins"  value="{{$bond->lifeins}}" data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Loan on Life Insurance:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="loanlife" id="loanlife"  value="{{$bond->loanlife}}" data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Stocks & Bonds:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="stcbnd" id="stcbnd"  value="{{$bond->stcbnd}}" data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Unpaid taxes:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="untax" id="untax" value="{{$bond->untax}}" data-type="currencyss"  class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Real Estate (homestead):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="homestd" id="homestd" value="{{$bond->homestd}}"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Mortgage on Homestead:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="morstd" id="morstd" value="{{$bond->morstd}}"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Real Estate (investments):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="invmnt" id="invmnt" value="{{$bond->invmnt}}" data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Mortgage on real estate investments:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="mrgivst" id="mrgivst" value="{{$bond->mrgivst}}" data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Autos Toyota RAV4-2015:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="autosss" id="autosss" value="{{$bond->autosss}}" data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Other Liabilities (describe):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="olibts" id="olibts" value="{{$bond->olibts}}" data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Other personal property:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="opp" id="opp" value="{{$bond->opp}}" data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Total Liabilities:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="tl" id="tl" value="{{$bond->tl}}" data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Other Assets (describe):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="oa" id="oa" value="{{$bond->oa}}" data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Net Worth (Assets less liabilities)	:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="nw" id="nw" value="{{$bond->nw}}" data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       
                                       </br>
                                       <div class="tabing-main bondforms form-tab"></div>

                                       

                                       <p id="form-description-display" class="form-tab" style="margin-top:15px; text-align:center; font-weight:bold; color:#444;"></p>
                                       </div>
                                       <?php } ?>
                                       
                                       <ul class="pager wizard">

                                          <li class="next-step"></li>
                                          
                                          <li class="st_previous previous"><a href="#step3" data-toggle="tab" data-step="2" class="activebtn prev_btn"><<< Previous</a></li></li>

                                          <li class="pull-right">	<button type="submit" name="save" value="save" class="btn_new_save">Save </button></li>

                                          <li></li>
                                       </ul>
                                    
                                    </div>

                              </div>                              

                           </div>

                        </form>

                     </div>

                  </div>

               </div>

                  

            </div>

         </div>

      </div>
      <script>
      var type = "{{ $bond->type ?? '' }}";
      if(type == "Insurance") {
         $(document).ready(function () {
      $('.st_next a').on('click', function (e) {
         e.preventDefault();

         // Find the target tab pane
         var targetTab = $(this).attr('href'); // #step2

         // Show the tab content
         $('.tab-pane').removeClass('active in');
         $(targetTab).addClass('active in');

         // Update the active class on the tab title
         
         $('.nav-tabs li').removeClass('active');
         $('.nav-tabs a[href="' + targetTab + '"]').parent().addClass('active');
      });

      $('.st_previous a').on('click', function (e) {
         e.preventDefault();

         // Find the target tab pane
         var targetTab = $(this).attr('href'); // #step2

         // Show the tab content
         $('.tab-pane').removeClass('active in');
         $(targetTab).addClass('active in');

         // Update the active class on the tab title
         $('.nav-tabs li').removeClass('active');
         $('.nav-tabs a[href="' + targetTab + '"]').parent().addClass('active');
      });
   });
      }

   </script>

<?php 
$companies = DB::table('insurance_product')
                ->where('industry_id', $bond->type_of_industry)
                ->pluck('insurance_id');

$emails = DB::table('ins_contact_info')
      ->whereIn('ins_id', $companies)
      ->where('ins_position', 'Quote')
      ->pluck('ins_email')
      ->toArray(); // Convert to array

$emailList = implode(',  ', $emails); // Convert array to a comma-separated string
?>

<script>
$(document).ready(function () {
    $('.accord-checkbox, .dmi-checkbox').on('change', function () {
        var index = $(this).data('index');
        var formNo = $(this).data('formno');
        var formId = $(this).data('formid');
        var pdf = $(`.accord-checkbox[data-index="${index}"]`).data('pdf') || '';
        var dpdf = $(`.dmi-checkbox[data-index="${index}"]`).data('dpdf') || '';
        var companyname = $('#company_name').val();
        var email = "<?php echo $emailList; ?>"

        // Check if the row already exists
        var rowExists = $(`#selected-row-${index}`).length > 0;

        // Get checked status of checkboxes
        var isAccordChecked = $(`.accord-checkbox[data-index="${index}"]`).prop('checked');
        var isDmiChecked = $(`.dmi-checkbox[data-index="${index}"]`).prop('checked');


        if (isAccordChecked || isDmiChecked) {
            // If row exists, update it instead of appending a new row
            if (rowExists) {
                if (isAccordChecked) {
                    $(`#selected-row-${index} .accord-view`).html(`
                        <a href="{{asset('/public/Accordpdf/${pdf}')}}" target="_blank">
                            <i class="fa fa-eye" style="color: #0c80e3;" title="Accord View"></i>
                        </a>${formNo}
                        <input type="hidden" name="pdf[${formId}]" value="${pdf}">
                    `);
                } else {
                    $(`#selected-row-${index} .accord-view`).html('');
                }

                if (isDmiChecked) {
                    $(`#selected-row-${index} .dmi-view`).html(`
                        <a href="{{asset('/public/adminupload/${dpdf}')}}" target="_blank">
                            <i class="fa fa-eye" style="color: #0c80e3;" title="DMI View"></i>
                        </a>${formNo} DMI
                        <input type="hidden" name="pdfdmi[${formId}]" value="${dpdf}">
                    `);
                } else {
                    $(`#selected-row-${index} .dmi-view`).html('');
                }
            } else {
                // Append new row if it does not exist
                var newRow = `<tr id="selected-row-${index}">
                                <td>${index}</td>
                                <td>${companyname}</td>
                                <td>${email}</td>
                                <td class="accord-view">
                                    ${isAccordChecked ? `
                                       <a href="{{asset('/public/Accordpdf/${pdf}')}}" target="_blank">
                                             <i class="fa fa-eye" style="color: #0c80e3;" title="Accord View"></i>
                                       </a>
                                       <span>${formNo}</span>
                                       <input type="hidden" name="pdf[${formId}]" value="${pdf}">
                                    ` : ''}
                                 </td>
                                <td class="dmi-view">
                                    ${isDmiChecked ? `
                                    <a href="{{asset('/public/adminupload/${dpdf}')}}" target="_blank">
                                        <i class="fa fa-eye" style="color: #0c80e3;" title="DMI View"></i>
                                    </a> <span>${formNo}</span> DMI
                                    <input type="hidden" name="pdfdmi[${formId}]" value="${dpdf}">` : ''}
                                </td>
                                <td></td>
                                <td><input type="checkbox" value="${formId}" name="sendemail[]" class="form-group-checkbox" style="margin-left:100px;"></td>
                            </tr>`;
                $('#selectedReportsTable tbody').append(newRow);
            }
        } else {
            // Remove row if neither checkbox is checked
            $(`#selected-row-${index}`).remove();
        }
    });
});
</script>

<script type="text/javascript">
        $(document).ready(function() {
    var table = $('#selectedReportsTable').DataTable({
        dom: 'rt', 
        "columnDefs": [{
            "searchable": true,
        }],
        "order": [[0, 'asc']],
        "language": {
            "emptyTable": "",        
            "zeroRecords": "",      
            "info": "",             
            "infoEmpty": "",         
            "infoFiltered": ""       
        },
        "paging": false,             
        "info": false,               
        "lengthChange": false       
    });
});
</script>


<script type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>
<script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrap.validation.min.js')}}"></script>
<script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrapvalidator.min.js')}}"></script>

<script>
$(document).ready(function() {
   $('.select-box').select2();
});
</script>

<script>
   $(document).ready(function() {
    $(".datepicker").datepicker({
        dateFormat: "mm-dd-yy" 
    });
    });
    </script>
<script>
   $(document).ready(function () {
   $('#effective_dates').on('change',function() {
      var selectedValue = $(this).val();
if (selectedValue == "Renewal") {
      $("#renewal_expiry_date_sections").show();
      $("#due_expiry_date_sections").hide();

} else if (selectedValue == "Due") {
      $("#due_expiry_date_sections").show();
      $("#renewal_expiry_date_sections").hide();
} else {
      $("#renewal_expiry_date_sections, #due_expiry_date_sections").hide();
}
});
});
</script>
<script>
   $(document).ready(function(){
      $(".client_name").change(function(){
         var client_name = $(this).val(); 
         if(client_name) {
            $.ajax({
               url: "{{ url('/get-productnameedit') }}", 
               type: "GET",
               data: { client_name: client_name },
               success: function(response) {
                  let productName = response.productname ? response.productname.trim() : '';
                  $("#type_of_industry option").each(function() {
                     if ($(this).text().trim() === productName) {
                           $(this).prop("selected", true).trigger('change');
                     }
                  });
               }
            });
         } else {
            $("#type_of_industry").val("").trigger('change'); 
         }
      });
   });
</script>
<script>
$(document).ready(function () {
    // Function to navigate to the next tab
    $('.next-step').click(function () {

      var company_name_bond = $("#company_name_bond").val();
    var dba_name_bond = $("#dba_name_bond").val();
    //alert("sdsdsds"+company_name_bond);

    
    // Validate Name
    if (company_name_bond === "") {
      $("#name-error").show();
    }
    
    // Validate Email
    if (dba_name_bond === "") {
      $("#email-error").show();
    }
    
    // If there are no errors, proceed to the next step
    if (company_name_bond !== "" && dba_name_bond !== "") {
      var $activeTab = $('.nav-pills li.active');
        var $nextTab = $activeTab.next('li');

        // Check if there is a next tab
        if ($nextTab.length > 0) {
            $activeTab.removeClass('active');
            $nextTab.addClass('active');

            // Switch the content of the tabs
            var $activeContent = $('.tab-content .tab-pane.active');
            var $nextContent = $($nextTab.find('a').attr('href'));
            $activeContent.removeClass('active');
            $nextContent.addClass('active');
        }
    }
        
    });

    $('.next-step').click(function () {

var company_name = $("#company_name").val();
var dba_name_bond = $("#dba_name").val();
//alert("sdsdsds"+company_name_bond);


// Validate Name
if (company_name === "") {
$("#name-error").show();
}

// Validate Email
if (dba_name === "") {
$("#email-error").show();
}

// If there are no errors, proceed to the next step
if (company_name !== "" && dba_name !== "") {
var $activeTab = $('.nav-pills li.active');
  var $nextTab = $activeTab.next('li');

  // Check if there is a next tab
  if ($nextTab.length > 0) {
      $activeTab.removeClass('active');
      $nextTab.addClass('active');

      // Switch the content of the tabs
      var $activeContent = $('.tab-content .tab-pane.active');
      var $nextContent = $($nextTab.find('a').attr('href'));
      $activeContent.removeClass('active');
      $nextContent.addClass('active');
  }
}
  
});

$('.prev-step').click(function () {
        var $activeTab = $('.nav-pills li.active');
        var $prevTab = $activeTab.prev('li');

        // Check if there is a previous tab
        if ($prevTab.length > 0) {
            $activeTab.removeClass('active');
            $prevTab.addClass('active');

            // Switch the content of the tabs
            var $activeContent = $('.tab-content .tab-pane.active');
            var $prevContent = $($prevTab.find('a').attr('href'));
            $activeContent.removeClass('active');
            $prevContent.addClass('active');
        }
   });

    // Function to navigate to the previous tab
   $('.prev-step').click(function () {
        var $activeTab = $('.nav-pills li.active');
        var $prevTab = $activeTab.prev('li');

        // Check if there is a previous tab
        if ($prevTab.length > 0) {
            $activeTab.removeClass('active');
            $prevTab.addClass('active');

            // Switch the content of the tabs
            var $activeContent = $('.tab-content .tab-pane.active');
            var $prevContent = $($prevTab.find('a').attr('href'));
            $activeContent.removeClass('active');
            $prevContent.addClass('active');
        }
   });
});
$('#contact_fname_bond').change('input',function(e){
    //alert('Changed!')
    $('#nexttabbond').show();
});

</script>



<script>

   function initializeFormHelpers() {

      $('.bfh-states').each(function() {

         $(this).bfhstates();

      });

   }

   $(document).on('change','.individuals_ownership',function() {

      var ownership = CheckOwnership();

      if(ownership > 100)

      {

         $('#ownershiperror').show();

         $(':button[type="submit"]').prop('disabled', true);

      }

      else

      {

         $('#ownershiperror').hide();

         $(':button[type="submit"]').prop('disabled', false);

      }

   });

   $(document).on('change','.individual_input',function() {

      CheckIndividuals();

   });

   function CheckOwnership() {

      var ownerpercentage = 0;

      $('input[name^="individuals_ownership"]').each(function(){

         if($(this).val() > 100)

         {

            $(this).next().show();

         }

         else

         {

            $(this).next().hide();

         }

         if($(this).val())

         {

            ownerpercentage = parseFloat(ownerpercentage) + parseFloat($(this).val());

         }

      });

      console.log(parseFloat(ownerpercentage));

      return parseFloat(ownerpercentage);

   }

   function CheckIndividuals() {

      var emptyNamecount = 0;

      var emptyLoccount = 0;

      var emptyIncExccount = 0;

      var emptyPayrollcount = 0;

      

      $('input[name^="individuals_loc"]').each(function(){

               if($(this).val() == '')

               {

                  emptyLoccount++;

                  $(this).next().show();

               }

               else

               {

                  $(this).next().hide();

               }

      });

      $('input[name^="individuals_name"]').each(function(){

               if($(this).val() == '')

               {

                  emptyNamecount++;

                  $(this).next().show();

               }

               else

               {

                  $(this).next().hide();

               }

      });

      

      $('select[name^="individuals_incexc"]').each(function(){

               if($(this).val() == '')

               {

                  emptyNamecount++;

                  $(this).next().show();

               }

               else

               {

                  $(this).next().hide();

               }

      });

      $('input[name^="individuals_remuneration"]').each(function(){

               if($(this).val() == '')

               {

                  emptyNamecount++;

                  $(this).next().show();

               }

               else

               {

                  $(this).next().hide();

               }

      });



      var count = emptyNamecount + emptyIncExccount + emptyPayrollcount + emptyLoccount;

      return count;

   }

   function addCommas(str){

        return str.replace(/^0+/, '').replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",");

    }



   $(document).on('change','.individuals_payroll',function() {

      var total = 0;

      var value = parseFloat($(this).val().split(",").join(""));

      $('input[name^="individuals_remuneration"]').each(function(){

         var input_val = $(this).val().split(",").join("");;

         if(input_val)

         {

            total = parseFloat(total) + parseFloat(input_val);

         }

         

      });



      $('#amountTotal').val(total.toLocaleString("en"));

      var new_val = value.toLocaleString("en");

      $(this).val(new_val);

   });

function AddNewRowIndividuals() {

   var count = CheckIndividuals();



   if(count == 0)

   {

      var states = $('#cont_state').html();

      var individual_row = '<tr><td style="text-align:center;vertical-align:top"><select name="individuals_state[]" value="GA" readonly class="form-control statebond individual_input newbindedstates">'+states+'</select><small class="help-block" style="display:none;">This field is Required.</small></td><td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input"  value="1" readonly name="individuals_loc[]" id="individuals_loc1"></td><td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input" name="individuals_name[]" id="individuals_name1"><small class="help-block" style="display:none;">This field is Required.</small></td><td style="text-align:center;vertical-align:top"><input type="text" class="form-control datepicker" name="individuals_dob[]" id="individuals_dob1"></td><td style="text-align:center;vertical-align:top"><input type="text" class="form-control" name="individuals_title[]" id="individuals_title1"></td><td style="text-align:center;vertical-align:top"><input type="number" class="form-control individuals_ownership" name="individuals_ownership[]" step="any" onkeypress="return isNumberKey(event)" id="individuals_ownership11"></td><td style="text-align:center;vertical-align:top"><textarea class="form-control" name="individuals_duties[]" id="individuals_duties1" style="height:80px !important;"></textarea></td><td style="text-align:center;vertical-align:top"><select class="form-control individuals_incexc individual_input" name="individuals_incexc[]" id="individuals_incexc1"><option value="">Select</option><option value="INC">INC</option><option value="EXC">EXC</option></select><small class="help-block" style="display:none;">This field is Required.</small></td><td style="text-align:center;vertical-align:top"><select class="form-control individuals_classcode" name="individuals_classcode[]" id="individuals_classcode1"><option value="">Select</option>  @foreach($wccodes as $wccode) <option value="{{$wccode->id}}" style="display:none" data-state="{{$wccode->state}}">{{$wccode->code_no}}</option>@endforeach </select></td><td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input individuals_payroll" name="individuals_remuneration[]" onkeypress="return isNumberKey(event)" id="individuals_remuneration1"><small class="help-block" style="display:none;">This field is Required.</small></td><td style="text-align:center;vertical-align:top"><i style="margin-left:0px;cursor:pointer;" class="fa fa-trash RemoveRow"></i></td></tr>';

      

      $('#IndividualsTableBody').append(individual_row);

      var cont_state = $('#cont_state').val();

      $('.newbindedstates').val(cont_state);

   }   

}

function reloadFormHelpersScript() {

    var script = $('script[src*="bootstrap-formhelpers.js"]');

    var src = script.attr('src');

    

    script.remove();



    // Create a new script element and append it to the body

    var newScript = document.createElement('script');

    newScript.src = src;

    document.body.appendChild(newScript);

}





$(document).on('click','.st_next', function() {

   $('.btn_new_save').removeAttr('disabled');

   $('.btn_new_save').removeClass('disabled');

});

$(document).on('change','#cont_state',function() {

   var state  = $(this).val();

   $('.individual_states').val(state);

   $('.newbindedstates').val(state);

});

$(document).on('change','.individual_states',function() {

   $(this).parent().parent().find('.individuals_incexc').val('');

   $(this).parent().parent().find('.individuals_classcode').val('');

   $(this).parent().parent().find('.individuals_classcode').find('option').each(function(index,element) {

         var data_state = $(this).attr('data-state');

         

         if(data_state == '')

         {

            $(this).attr('style','display:block')

         }

         else

         {

            $(this).attr('style','display:none');

         }

      });

});

$(document).on('change','.newbindedstates',function() {

   $(this).parent().parent().find('.individuals_incexc').val('');

   $(this).parent().parent().find('.individuals_classcode').val('');

   $(this).parent().parent().find('.individuals_classcode').find('option').each(function(index,element) {

         var data_state = $(this).attr('data-state');

         

         if(data_state == '')

         {

            $(this).attr('style','display:block')

         }

         else

         {

            $(this).attr('style','display:none');

         }

      });

});

$(document).on('click','#nav_step3', function() {

   $('.btn_new_save').removeAttr('disabled');

   $('.btn_new_save').removeClass('disabled');

});







$(document).on('change','.bfh-countries',function() {

   var country = $('#countries_states1').val();

   var allowed_usa_states = <?php echo json_encode($allowed_usa_states) ?>;

   var allowed_ind_states = <?php echo json_encode($allowed_ind_states) ?>;

   if(country == 'USA')

   {

      $.each($(".bfh-states option"), function(){

         if($.inArray($(this).val(),allowed_usa_states) !== -1)

         {

            $(this).attr('style','display:block');

         }  

         else

         {

            $(this).attr('style','display:none');

         }               

      });

   }

   if(country == 'IND')

   {

      $.each($(".bfh-states option"), function(){

         if($.inArray($(this).val(),allowed_ind_states) !== -1)

         {

            $(this).attr('style','display:block');

         }  

         else

         {

            $(this).attr('style','display:none');

         }               

      });

   }

});

$(document).on('change','.individuals_incexc',function() {

   var state = $(this).parent().parent().find('.statebond').val();

   if($(this).val() != 'INC')

   {

      $(this).parent().next('td').find('.individuals_classcode').addClass('select_readonly');

      $(this).parent().next('td').find('.individuals_classcode').attr('readonly','readonly');

   }

   else

   {

      

      $(this).parent().next('td').find('.individuals_classcode').find('option').each(function(index,element) {

         var data_state = $(this).attr('data-state');

         

         if(data_state == state)

         {

            $(this).attr('style','display:block')

         }

         else

         {

            $(this).attr('style','display:none');

         }

      });

      $(this).parent().next('td').find('.individuals_classcode').removeClass('select_readonly');

      $(this).parent().next('td').find('.individuals_classcode').removeAttr('readonly');

   }

});



function isNumberKey(evt) {

   var charCode = (evt.which) ? evt.which : evt.keyCode;



   // Allow numeric digits (0-9) and the decimal point (.) with proper validation

   if ((charCode >= 48 && charCode <= 57) || charCode === 46) {

      // Check if there is already a decimal point in the input

      var inputValue = evt.target.value;

      if (charCode === 46 && inputValue.indexOf('.') !== -1) {

         return false; // Decimal point already exists

      }

      return true; // Allow the input

   }



   return false; // Disallow all other characters

}







$(document).on('click', '.RemoveRow', function() {

   if(confirm('Are you sure you want to remove this row?'))

      {

         $(this).parent().parent().remove();

      }

 });

   

            $(document).ready(function() {

               $('.bfh-countries').change(); 

               var type = "{{$bond->insurance_type}}";

               $("#type_of_industry_blank").hide();

               if(type == 'Commercial')

               {

                  $(".type_of_industry_commercial").show();

                  $('#type_of_industry').val("{{$bond->type_of_industry}}");

               }

               else

               {

                  $(".type_of_industry_commercial").hide();

               }

               

               $('#insurance_type').on('change',function() {

                  $('#type_of_industry').val('');

                  $('#type_of_insurance').val('');

                  var type = $(this).val();

                  var type_of_industry = $('#type_of_industry').val();

                  var type_of_insurance = $('#type_of_insurance').val();

                  if(type != '' && type_of_industry != '' && type_of_insurance != '')

                  {

                     $('#QuoteForm').show();

                     $('#lineunder').addClass('lineunder');

                  }

                  else

                  {

                     $('#QuoteForm').hide();

                     $('#lineunder').removeClass('lineunder');

                  }

                  if(type == 'Commercial')

                  {

                     $(".type_of_industry_commercial").show();

                     $("#type_of_industry_blank").hide();

                     $('#IndustryTypeDiv').show();

                  }

                  else

                  {

                     $(".type_of_industry_commercial").hide();

                     $("#type_of_industry_blank").show();

                     $('#IndustryTypeDiv').hide();

                     $('#InsuranceTypeDiv').hide();

                  }

               });

                  
                $("select#status").change(function() {

                    var selectedCountry = $(this).children("option:selected").val();

                    var color = $("option:selected", this).attr("class");

                    // alert(color);

                    $("#status").attr("class","form-control "+color);



                });



               $('#type_of_insurance').on('change',function() {

                  var type = $('#insurance_type').val();

                  var type_of_industry = $('#type_of_industry').val();

                  var type_of_insurance = $('#type_of_insurance').val();

                  if(type != '' && type_of_industry != '' && type_of_insurance != '')

                  {

                     $('#QuoteForm').show();

                     $('#lineunder').addClass('lineunder');

                  }

                  else

                  {

                     $('#QuoteForm').hide();

                     $('#lineunder').removeClass('lineunder');

                  }

                  var type_of_insurance1 = $( "#type_of_insurance option:selected" ).text();

                  $('#type_of_insurance1').val(type_of_insurance1);

               });





            });

        </script>

<script type="text/javascript">   

$('.residential').on('change',function() {

   $('.residential').not(this).prop('checked',false);

});

</script>



<script>

   $(".auto-main,.home-main,.auto-home-main,.boat-main,.renters-main,.others-main,.bond-main,.business-main,.workman-main,.professional-main,.investment-main,.motel-main").hide();

   $("#obilgee_zip").mask("99999");

   $(document).on("focus", ".datepicker", function() {

      $(this).mask('99/99/9999');

   });

   $("#cont_zip").mask("99999");

   $("#cont_telephone_number1").mask("(999) 999-9999");

   $("#cont_telephone_number2").mask("(999) 999-9999");

   $("#cont_mobile").mask("(999) 999-9999");

   $("#contactphone").mask("(999) 999-9999");

   $("#phoneowner").mask("(999) 999-9999");

   $("#zipowner").mask("99999");

</script>

<script>

var dat2 = $('#cont_telephone_ext1').val();

$('#cont_telephone_type1').on('change', function() {

if(this.value=='Office')

{

document.getElementById('cont_telephone_ext1').removeAttribute('readonly');

$('#cont_telephone_ext1').val();

}

else

{

document.getElementById('cont_telephone_ext1').readOnly =true;

  $('#cont_telephone_ext1').val('');

}

});

$('#cont_mobile_type').on('change', function() {

if(this.value=='Office')

{

document.getElementById('cont_mobile_ext').removeAttribute('readonly');

$('#cont_mobile_ext').val();

}

else

{

document.getElementById('cont_mobile_ext').readOnly =true;

  $('#cont_mobile_ext').val('');

}

});

</script>

<script>

var dat2 = $('#cont_telephone_ext2').val();

$('#cont_telephone_type2').on('change', function() {

if(this.value=='Office')

{

document.getElementById('cont_telephone_ext2').removeAttribute('readonly');

$('#cont_telephone_ext2').val();

}

else

{

document.getElementById('cont_telephone_ext2').readOnly =true;

  $('#cont_telephone_ext2').val('');

}

});

$(document).on('change', '.countryId', function() {

   var id = $(this).val();

   if (id == 'USA') {

      $(".phone").mask("(999)-999-9999");

      $("#cont_telephone_number1").mask("(999)-999-9999");

      $("#cont_telephone_number2").mask("(999)-999-9999");

      $("#cont_mobile").mask("(999)-999-9999");

      $("#cont_zip").mask("99999");

   } else if (id == 'IND') {

      $("#cont_telephone_number1").mask("99999 99999");

      $("#cont_telephone_number2").mask("99999 99999");

      $("#cont_mobile").mask("99999 99999");

      $("#cont_zip").mask("999999");

   }

   var states = $('#cont_state').html();

   // alert(states);

   $('.newbindedstates').html(states);

   if(id == 'USA')

   {

      $('.newbindedstates').val('GA');

   }

   else

   {

      $('.newbindedstates').val('');

   }

});

</script>



<script>



$(document).ready(function(){

   var type = "{{$bond->insurance_type}}";

   $('#type_of_industry').on('change',function() {

         var type_of_industry = $(this).val();

         var type_of_insurance = "{{$bond->type_of_insurance}}";

         $.get('{!!URL::to('getproduct')!!}?type_of_industry='+type_of_industry, function(data)

         {  

            if(data)

            {

               $('#type_of_insurance').html(data);

               $('#type_of_insurance').val(type_of_insurance);

               var val = $( "#type_of_insurance option:selected" ).text();

               $('#type_of_insurance1').val(val);

               

               var type = $('#insurance_type').val();

               var type_of_insurance1 = $('#type_of_insurance').val();

               if(type != '' && type_of_industry != '' && type_of_insurance1 != '')

               {

                  $('#QuoteForm').show();

                  $('#lineunder').addClass('lineunder');

               }

               else

               {

                  $('#QuoteForm').hide();

                  $('#lineunder').removeClass('lineunder');

               }

            }

         });

      });

  

      $('#type_of_industry').change();

      

      

      

      

   $('input').on('keyup',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      if(input)

      {

         if(name == 'cont_city' || name == 'cont_zip')

         {

            var city = $('#cont_city').val();

            var state = $('#cont_state').val();

            var zip = $('#cont_zip').val();

            

            if(city !== '' && state !== '' && zip !== '')

            {

               // alert(city+' '+state+' '+zip);

               $(this).parent().parent().parent().parent().find('.Req_S').hide();

            }

            else

            {

               $(this).parent().parent().parent().parent().find('.Req_S').show();

            }

         }

         else if(name == 'cont_telephone_number1')

         {

            var telephone1 = $('#cont_telephone_number1').val();

            var telephone_type1 = $('#cont_telephone_type1').val();

            if(telephone_type1 == 'Office')

            {

               if(telephone1 !== '' && telephone_type1 !== '')

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').hide();

               }

               else

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').show();

               }

            }

            else

            {

               if(telephone1 !== '' && telephone_type1 !== '')

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').hide();

               }

               else

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').show();

               }

            }

         }

         else if(name == 'email')

         {

            $(this).parent().parent().parent().parent().find('.Req_S').hide();

         }

         else

         {

            $(this).parent().parent().find('.Req_S').hide();

         }

      }

      else

      {

         if(name == 'city' || name == 'zip' || name == 'telephone1')

         {

            $(this).parent().parent().parent().parent().find('.Req_S').show();

         }

         else

         {

            $(this).parent().parent().find('.Req_S').show();

         }

      }

   });

   $('textarea').on('keyup',function() {

      var input = $(this).val();

      if(input)

      {

         $(this).parent().parent().find('.Req_S').hide();

      }

      else

      {

         $(this).parent().parent().find('.Req_S').show();

      }

   });

   $('select').on('change',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      if(input)

      {

         if(name == 'state')

         {

            var city = $('#city').val();

            var state = $('#state').val();

            var zip = $('#zip').val();

            if(city !== '' && state !== '' && zip !== '')

            {

               $(this).parent().parent().parent().parent().find('.Req_S').hide();

            }

         }

         else if(name == 'telephone_type1')

         {

            var telephone1 = $('#telephone1').val();

            var telephone_type1 = $('#telephone_type1').val();

            // alert(telephone_type1);

            if(telephone_type1 == 'Office')

            {

               if(telephone1 !== '' && telephone_type1 !== '')

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').hide();

               }

               else

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').show();

               }

            }

            else

            {

               if(telephone1 !== '' && telephone_type1 !== '')

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').hide();

               }

               else

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').show();

               }

            }

         }

         else

         {

            $(this).parent().parent().find('.Req_S').hide();

         }

      }

      else

      {

         if(name == 'state' || name == 'telephone_type1')

         {

            $(this).parent().parent().parent().parent().find('.Req_S').show();

         }

         else

         {

            $(this).parent().parent().find('.Req_S').show();

         }

      }

   });

   $(document).on('change','.category', function()

   {

      

      //console.log('htm');

      var id = $(this).val();

      //alert(id);

      $.get('{!!URL::to('/getQuoteres')!!}?id='+id, function(data)

      {  

         //$('#insurance_type').empty();

         $('#residential').empty();

         //$('#type_of_bond').empty();

         //$('#obilgee').empty();

         //$('#obilgee_address').empty();

         //$('#obilgee_city').empty();

        // $('#obilgee_zip').empty();

           $.each(data, function(index, subcatobj)

         {

            //$('#insurance_type').append('<option value="'+subcatobj.bondtype+'">'+subcatobj.bondtype+'</option>');

            $('#residential').append('<option value="'+subcatobj.bondname+'">'+subcatobj.bondname+'</option>');

            //$('#obilgee_state').append('<option value="'+subcatobj.state1+'">'+subcatobj.state1+'</option>');

            //$('#type_of_bond').append('<option value="'+subcatobj.type_of_bond+'">'+subcatobj.type_of_bond+'</option>');

               //$('#obilgee').val(subcatobj.obilgee_name);

               //$('#obilgee_address').val(subcatobj.address);

               //$('#obilgee_city').val(subcatobj.city);

               //$('#obilgee_zip').val(subcatobj.zip);

         })



      });

         

   });

});



</script>



<script type="text/javascript">

   

        function validateTab(index) {

        var fv   = $('#Customerregister').data('formValidation'), // FormValidation instance

            // The current tab

            $tab = $('#Customerregister').find('.tab-pane').eq(index);



        // Validate the container

        fv.validateContainer($tab);



        var isValidStep = fv.isValidContainer($tab);

        if (isValidStep === false || isValidStep === null) {

            // Do not jump to the target tab

            return false;

        }



        return true;

    }

    function adjustIframeHeight() {

        var $body   = $('body'),

                $iframe = $body.data('iframe.fv');

        if ($iframe) {

            // Adjust the height of iframe

            $iframe.height($body.height());

        }

    }

$.ajaxSetup({

headers:

       {

'X-CSRF-Token': $('input[name="_token"]').val()

       }

});



      $(document).ready(function() {

      var $validator = $('#Customerregister').formValidation({

            framework: 'bootstrap',

            // This option will not ignore invisible fields which belong to inactive panels

            

            fields: {

            	

               insurance_type: {

                    validators: {

                        notEmpty: {

                            message: 'This field is required.'

                        }

                    }

                },

                company_name: {

                    validators: {

                        notEmpty: {

                            message: 'This field is required.'

                        }

                    }

                },

                
                cont_city: {

                    validators: {

                        notEmpty: {

                            message: 'This field is required.'

                        }

                    }

                },

                /* cont_state: {

                    validators: {

                        notEmpty: {

                            message: 'This field is required.'

                        }

                    }

                }, */

                cont_zip: {

                    validators: {

                        notEmpty: {

                            message: 'This field is required.'

                        }

                    }

                },

                cont_telephone_number1: {

                    validators: {

                     callback: {

                        message: 'This field is required.',

                        callback: function(value, validator) {

                              // Check if the value is not empty and not equal to a specific value

                              return value !== '' && value !== '(___) ___-____' && value !== '_____ _____'; // Modify the value accordingly

                        }

                     }



                    }

                },

                term: {

                    validators: {

                        notEmpty: {

                            message: 'This field is required.'

                        }

                    }

                },

                
                contact_typename: {

                    validators: {

                        notEmpty: {

                            message: 'This field is required.'

                        }

                    }

                },   

                contact_fname: {

                    validators: {

                        notEmpty: {

                            message: 'This field is required.'

                        }

                    }

                },   

                contact_lname: {

                    validators: {

                        notEmpty: {

                            message: 'This field is required.'

                        }

                    }

                },   

              

                cont_mobile: {

                    validators: {

                        notEmpty: {

                            message: 'This field is required.'

                        }

                    }

                },             

                effective_date: {

                    validators: {

                     callback: {

                        message: 'This field is required.',

                        callback: function(value, validator) {

                              // Check if the value is not empty and not equal to a specific value

                              return value !== ''; // Modify the value accordingly

                        }

                     }

                    }

                },

                'individuals_state[]': {

                    validators: {

                     callback: {

                        message: ' ',

                        callback: function(value, validator) {

                              // Check if the value is not empty and not equal to a specific value

                              return value !== ''; // Modify the value accordingly

                        }

                     }

                    }

                },

                /* 'individuals_loc[]': {

                    validators: {

                     callback: {

                        message: ' ',

                        callback: function(value, validator) {

                              // Check if the value is not empty and not equal to a specific value

                              return value !== ''; // Modify the value accordingly

                        }

                     }

                    }

                }, */

                'individuals_name[]': {

                    validators: {

                     callback: {

                        message: ' ',

                        callback: function(value, validator) {

                              // Check if the value is not empty and not equal to a specific value

                              return value !== ''; // Modify the value accordingly

                        }

                     }

                    }

                },

                'individuals_remuneration[]': {

                    validators: {

                     callback: {

                        message: '  ',

                        callback: function(value, validator) {

                              // Check if the value is not empty and not equal to a specific value

                              return value !== ''; // Modify the value accordingly

                        }

                     }

                    }

                },

                'individuals_incexc[]': {

                    validators: {

                     callback: {

                        message: '  ',

                        callback: function(value, validator) {

                              // Check if the value is not empty and not equal to a specific value

                              return value !== ''; // Modify the value accordingly

                        }

                     }

                    }

                } 

              



              

                

                

            }

        })

        .bootstrapWizard({

            tabClass: 'nav nav-pills',

            onTabClick: function(tab, navigation, index) {

                return validateTab(index);

            },

            onNext: function(tab, navigation, index) {

               if(index == 2)

               {

                  var individuals = CheckIndividuals();

                  var ownership = CheckOwnership();

                  if(individuals != 0 || ownership > 100)

                  {

                     return false;

                  }

                  

               }

                var numTabs    = $('#Customerregister').find('.tab-pane').length,

                    isValidTab = validateTab(index - 1);

                if (!isValidTab) {

                    return false;

                }



                if (index === numTabs) {

                    // We are at the last tab



                    // Uncomment the following line to submit the form using the defaultSubmit() method

                    // $('#Customerregister').formValidation('defaultSubmit');



                    // For testing purpose

                    $('#completeModal').modal();

                }



                return true;

            },

            onPrevious: function(tab, navigation, index) {

                return validateTab(index + 1);

            },

            onTabShow: function(tab, navigation, index) {

                // Update the label of Next button when we are at the last tab

                var numTabs = $('#Customerregister').find('.tab-pane').length;



                // You don't need to care about it

                // It is for the specific demo

                adjustIframeHeight();

            }

        });

      $("#cont_telephone_number1").on("change", function() {

            $('#cont_telephone_number1').trigger('input');

               

      });

      $("#cont_zip").on("change", function() {

            $('#cont_zip').trigger('input');

               

      });

      $(document).on('focus', '.datepicker', function() {

         $(this).datepicker({

            format: 'mm/dd/yyyy',

            todayHighlight :true,

            autoclose: true

        })

        .on('changeDate', function(e) {

            // Revalidate the date field

            $(this).parent().parent().find('.Req_S').hide();

            $('#Customerregister').formValidation('revalidateField', 'effective_date');

        });

      });



      $('input').on('change',function() {

         var valid = false;

         if($('#insurance_type').val() != '' && $('#company_name').val() != '' && $('#cont_address').val() != '' && $('#cont_city').val() != '' && $('#cont_zip').val() != '' && $('#cont_telephone_number1').val() != '' && $('#business_email').val() != '' && $('#cont_mobile').val() != '' && $('#contact_typename').val() != '' && $('#contact_fname').val() != '' && $('#contact_lname').val() != '')

         {

            valid = true;

         }

      if(valid)

      {

         $('#step1_btn').removeClass('inactivebtn');

         $('#step1_btn').addClass('activebtn');

      }

   });



   $.validator.addMethod("regex", function(value, element, regexpr) {          

     return regexpr.test(value);

   }, "The password should contain Minimum 8 and Maximum 12 characters at least 1 Uppercase Alphabet, 1 Lowercase Alphabet, 1 Number and 1 Special Character");  





  $('#smartwizard').bootstrapWizard({

    'tabClass': 'nav nav-pills',

    'onNext': function(tab, navigation, index) {

      var $valid = $("#Customerregister").valid();

      if (!$valid) {

        $validator.focusInvalid();

        return false;

      }

    },

    'onTabClick': function(activeTab, navigation, currentIndex, nextIndex) {

      if (nextIndex <= currentIndex) {

        return;

      }

      var $valid = $("#Customerregister").valid();

      if (!$valid) {

        $validator.focusInvalid();

        return false;

      }

      if (nextIndex > currentIndex+1){

       return false;

      }

    }

  });

});

</script>



<script>

   function FillBilling(f) {

      if(f.sameasbusiness.checked == true) {

         f.cont_email.value = f.business_email.value;  

         $('#cont_email').attr('readonly','readonly');

      }

      else

      {

         f.cont_email.value = '';

         $('#cont_email').removeAttr('readonly');

      }

   }

   function FillBilling1(f) {

      if(f.sameasbusiness.checked == true) {

         f.cont_email.value = f.business_email.value;  

         $('#cont_email').attr('readonly','readonly');

      }

   }

</script>

<script>

$(document).on("change", ".numeric1", function() {

    var sum = 0; 

    $(".numeric1").each(function(){

                    sum += +$(this).val().replace("%", "");

                    var num = parseFloat($(this).val());

                    $(this).val(num.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ","));

                    //$(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ","));

                    //$(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")+"%");

                  //$(".numeric2").val(num.toFixed(2)); 

                 });

                 });

</script>



<script type="text/javascript">

   $(document).ready(function(){

      if ($("select[name=residential] option:selected").val() == 'Auto Insurance') {

        $(".auto-main").show();

      }

      if ($("select[name=residential] option:selected").val() == 'Home Insurance') {

        $(".home-main").show();

      }

      if ($("select[name=residential] option:selected").val() == 'Auto + Home') {

        $(".auto-home-main").show();

      }

      if ($("select[name=residential] option:selected").val() == 'Boat Insurance') {

        $(".boat-main").show();

      }

      if ($("select[name=residential] option:selected").val() == 'Renters Insurance') {

        $(".renters-main").show();

      }

      if ($("select[name=residential] option:selected").val() == 'Others') {

        $(".others-main").show();

      }

      if ($("select[name=residential] option:selected").val() == 'Bond') {

        $(".bond-main").show();

      }

      if ($("select[name=residential] option:selected").val() == 'Business Liability') {

        $(".business-main").show();

      }

      if ($("select[name=residential] option:selected").val() == 'Workmans Company') {

        $(".workman-main").show();

      }

      if ($("select[name=residential] option:selected").val() == 'Professional Liability') {

        $(".professional-main").show();

      }

      if ($("select[name=residential] option:selected").val() == 'Investment Propert') {

        $(".investment-main").show();

      }

      if ($("select[name=residential] option:selected").val() == 'Hotel/Motel Insurance') {

        $(".motel-main").show();

      }

   });

</script>



<script type="text/javascript">

$(document).ready(function(){

    $('#residential').on('change', function() {

      if ( this.value == 'Bond')

      {

        $(".bond-main").show();

      }

      else

      {

        $(".bond-main").hide();

      }

    });







    $('#residential').on('change', function() {

      if ( this.value == 'Auto Insurance')

      {

        $(".auto-main").show();

      }

      else

      {

        $(".auto-main").hide();

      }

    });

    $('#residential').on('change', function() {

      if ( this.value == 'Home Insurance')

      {

        $(".home-main").show();

      }

      else

      {

        $(".home-main").hide();

      }

    });

    $('#residential').on('change', function() {

      if ( this.value == 'Auto + Home')

      {

        $(".auto-home-main").show();

      }

      else

      {

        $(".auto-home-main").hide();

      }

    });

    $('#residential').on('change', function() {

      if ( this.value == 'Boat Insurance')

      {

        $(".boat-main").show();

      }

      else

      {

        $(".boat-main").hide();

      }

    });

    $('#residential').on('change', function() {

      if ( this.value == 'Renters Insurance')

      {

        $(".renters-main").show();

      }

      else

      {

        $(".renters-main").hide();

      }

    });

     $('#residential').on('change', function() {

      if ( this.value == 'Others')

      {

        $(".others-main").show();

      }

      else

      {

        $(".others-main").hide();

      }

    });

    $('#residential').on('change', function() {

      if ( this.value == 'Bond')

      {

        $(".bond-main").show();

      }

      else

      {

        $(".bond-main").hide();

      }

    });

    $('#residential').on('change', function() {

      if ( this.value == 'Business Liability')

      {

        $(".business-main").show();

      }

      else

      {

        $(".business-main").hide();

      }

    });

    $('#residential').on('change', function() {

      if ( this.value == 'Workmans Company')

      {

        $(".workman-main").show();

      }

      else

      {

        $(".workman-main").hide();

      }

    });

    $('#residential').on('change', function() {

      if ( this.value == 'Professional Liability')

      {

        $(".professional-main").show();

      }

      else

      {

        $(".professional-main").hide();

      }

    });

    $('#residential').on('change', function() {

      if ( this.value == 'Investment Propert')

      {

        $(".investment-main").show();

      }

      else

      {

        $(".investment-main").hide();

      }

    });

    $('#residential').on('change', function() {

      if ( this.value == 'Hotel/Motel Insurance')

      {

        $(".motel-main").show();

      }

      else

      {

        $(".motel-main").hide();

      }

    });

});

</script>



<script>

function statlist() {

 var cx = document.getElementById("state").value;

 $('#obilgee_state').html('<option value="'+cx+'">'+cx+'</option>');

 //$('#address').val(cx);

}
</script>
<script>
$(document).ready(function() {
   var type = $('#type_of_industry_bond').val();
   var record = $('#type_of_insurance_bonddummy').val();
      $.ajax({
      url: "{{ route('subcategoryajax') }}",
      dataType: 'html',
      data: { category_id : type,
      record :  record },
      success: function(data) {
         $('#type_of_insurance_bond').html(data);
         
         
      }
   });


    $('#losehistory').on('change', function (e) {

      var losehistory = $('#losehistory').val();

      if(losehistory == "Yes"){
         $('#loseHostoryModal').modal('show');
      } else {
         $('#loseHostoryModal').modal('hide');
      }
       
    });

});
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/signature_pad/1.5.3/signature_pad.min.js"></script>
<script>
console.log('Script loaded.'); // Check if the script is loaded

var signaturePad = new SignaturePad(document.querySelector('#signature-pad canvas'));
var clearButton = document.getElementById('clear-signature');

clearButton.addEventListener('click', function () {
   signaturePad.clear();
});

document.querySelector('#Customerregister').addEventListener('submit', function(e) {
        console.log('Form submitted.'); 

        document.getElementById('signature-data').value = signaturePad.toDataURL();

        console.log('Signature Data:', document.getElementById('signature-data').value);

    });

var appsignaturePad = new SignaturePad(document.querySelector('#appsignature-pad canvas'));
var appclearButton = document.getElementById('appclear-signature');

appclearButton.addEventListener('click', function () {
   appsignaturePad.clear();
});

document.querySelector('#Customerregister').addEventListener('submit', function(e) {
        console.log('Form submitted.'); 

        document.getElementById('appsignature-data').value = appsignaturePad.toDataURL();

        console.log('Signature Data:', document.getElementById('appsignature-data').value);

    });

var tssignaturePad = new SignaturePad(document.querySelector('#tssignature-pad canvas'));
      var tsclearButton = document.getElementById('clear-tssignature');

      tsclearButton.addEventListener('click', function () {
         tssignaturePad.clear();
      });

    document.querySelector('#Customerregister').addEventListener('submit', function(e) {
        console.log('Form submitted.'); 

        document.getElementById('tssignature-data').value = tssignaturePad.toDataURL();

        console.log('Signature Data:', document.getElementById('tssignature-data').value);

    });
</script>
<script>
$(document).ready(function () {      
$('#tssignature-data, #named, #named12, #named4, #named8, #named10, #named13, #insurer30, #insurer28, #insurer24, #insurer20, #insurer16, #insurer12, #insurer9, #insurer5, #insurer1, #insurer, #fexposure, #fextent, #fitemc, #sbinsurance, #fburglar, #sinkhole, #inflation, #sinkhole, #fpremises, #ITEM, #parttimess, #ADVERTISING, #OCCURRENCEE, #DAMAGE, #MEDICAL, #INTERESTED, #fulltimess, #GENERALAGGREGATE, #coverages, #products, #limit, .getquotefromdata, #paymentplan, #fulltimeempl, #parttimrempl, #ANNUALREVENUES, #OCCUPIEDAREA, #OPENTOPUBLICAREA, #TOTALBUILDINGAREA, #anyarealeasedtoother, #AOWNED, #BOWNED, #POLICYNUMBER, #RESOLVEDATE, #RESOLVEDATEF, #RESOLVEDATEJ, #anyforeignopersttons, #doesapplicantol, #doesapplicantoo, #occurancedatethree, #linethree, #occurateclaimthree, #dateofthree, #amountpaidthree, #amountresthree, #subrogthree, #claimopenthree, #signature-data,  #appsignature-data').on('change input', function () {
   var signature = signaturePad.toDataURL();
   var appsignature = appsignaturePad.toDataURL();
   var tssignature = tssignaturePad.toDataURL();
   var formname = $('#form_name').val().trim(); 
   /* form 125 */
   if (formname === "COMMERCIAL INSURANCE APPLICATION") {
      $('#linesofbusine').show(); 
      $('#paymentplans').show(); 
      $('#interests').show(); 
      $('#fulltimeempls').show(); 
      $('#annualrevenues').show(); 
      $('#opentopublicas').show(); 
      $('#anyarealeasedtoothers').show(); 
      $('#losehistorys').show(); 
      $('#GENERALs').show(); 
      $('#parentcompanys').show(); 
      $('#subsidiarycompanys').show(); 
      $('#FORMALSAFETYs').show(); 
      $('#ANYEXPOSURETOFLAMMABLE').show(); 
      $('#LINEOFBUSINES').show(); 
      $('#POLICYORCOVERAGES').show(); 
      $('#anypastloss').show(); 
      $('#propertyinsurances').show(); 
      $('#OCCURDATES').show(); 
      $('#OCCURDATEFS').show(); 
      $('#OCCURDATEJS').show(); 
      $('#hasbusines').show(); 
      $('#anyforeignoperstton').show(); 
      $('#doesapplicants').show(); 
      $('#doesapplicantols').show(); 
      $('#doesapplicanto').show(); 
      $('#signatures').show(); 
      $('#appsignatures').show();  
      $('#coverage').hide();
      $('#limits').hide();
      $('#limitss').hide();
      $('#schedule').hide();
      $('#product').hide();
      $('#OCCURRENCES').hide();
      $('#MEDICALS').hide();
      $('#INTERESTS').hide();
      $('#ITEMS').hide();
      $('#generals').hide(); 
      $('#generals1').hide(); 
      $('#generals2').hide(); 
      $('#generals3').hide(); 
      $('#generals4').hide(); 
      $('#generals5').hide(); 
      $('#generals6').hide(); 
      $('#generals7').hide(); 
      $('#generals8').hide();  
      $('#generals9').hide();
      $('#generals10').hide();
      $('#generals11').hide();
      $('#generals12').hide();
      $('#generals13').hide();
      $('#generals14').hide();
      $('#generals15').hide();  
      $('#generals16').hide();
      $('#generals17').hide();
      $('#generals18').hide();
      $('#generals19').hide();
      $('#generals20').hide();
      $('#generals21').hide();
      $('#fulltimes').hide();
      $('#premise').hide();
      
      $('#premis').hide();
      $('#others').hide();
      $('#locationss').hide();
      $('#itemclas').hide();
      $('#locs').hide();
      $('#hazs').hide();
      $('#classifications').hide();
      $('#classcodes').hide();
      $('#premiumbas').hide();
      $('#exposures').hide();
      $('#terrs').hide(); 
      $('#premop').hide(); 
      $('#scproduct').hide(); 
      $('#sscproduct').hide(); 
      $('#spcproduct').hide(); 
      $('#adinformation').hide();
      $('#premisess').hide();
      $('#fbuildings').hide();
      $('#sbinsurances').hide();
      $('#famount').hide();
      $('#coinss').hide();
      $('#causelos').hide();
      $('#deds').hide();
      $('#fconditions').hide();
      $('#fbusiness').hide();
      $('#fcoverages').hide();
      $('#flimits').hide();
      $('#refrigs').hide();
      $('#sinkholes').hide();
      $('#fsides').hide(); 
      $('#fdistances').hide(); 
      $('#fnumbers').hide(); 
      $('#storie').hide(); 
      $('#fbuilts').hide();
      $('#fbldgs').hide();
      $('#froofs').hide(); 
      $('#fwinds').hide(); 
      $('#fprimarys').hide(); 
      $('#fsecondarys').hide(); 
      $('#frights').hide(); 
      $('#fdistancess').hide(); 
      $('#fburglars').hide(); 
      $('#fdates').hide(); 
      $('#falarms').hide();  
      $('#fgrades').hide();
      $('#fpremisess').hide();
      $('#fmanus').hide();
      $('#fsdranks').hide();
      $('#flocationss').hide();
      $('#fitemcs').hide();
      $('#fitdescrs').hide();  
      $('#fremarks').hide();
      $('#fremarks2').hide();
      
      $('#insurers').hide();
      $('#insurers2').hide();
      $('#insurers4').hide();
      $('#insurers6').hide();
      $('#insurers8').hide();
      $('#insurers10').hide();
      $('#insurers12').hide();
      $('#insurers14').hide();
      $('#insures16').hide();
      $('#insurers18').hide();
      $('#insurers20').hide();
      $('#insurers22').hide(); 
      $('#insurers24').hide();
      $('#insurers26').hide();
      $('#insurers28').hide();
      $('#insurers30').hide();

      $('#nameds').hide();
      $('#nameds2').hide();
      $('#nameds4').hide();
      $('#nameds6').hide();
      $('#nameds8').hide();
      $('#nameds10').hide();
      $('#nameds12').hide();
      $('#nameds14').hide();

      /* form 126 */
   } else if(formname === "COMMERCIAL GENERAL LIABILITY SECTION") {
      $('#coverage').show();
      $('#premis').hide();
      $('#limits').show();
      $('#schedule').show();
      $('#premisess').hide();
      $('#limitss').show();
      $('#product').show();
      $('#OCCURRENCES').show();
      $('#MEDICALS').show();
      $('#INTERESTS').show();
      $('#locs').show();
      $('#hazs').show();
      $('#classifications').show();
      $('#classcodes').show();
      $('#premiumbas').show();
      $('#exposures').show();
      $('#terrs').show(); 
      $('#premop').show(); 
      $('#scproduct').show(); 
      $('#sscproduct').show(); 
      $('#spcproduct').show();
      $('#ITEMS').show();
      $('#generals').show(); 
      $('#generals1').show(); 
      $('#generals2').show(); 
      $('#generals3').show(); 
      $('#generals4').show(); 
      $('#generals5').show(); 
      $('#generals6').show(); 
      $('#generals7').show(); 
      $('#generals8').show();  
      $('#generals9').show();
      $('#generals10').show();
      $('#generals11').show();
      $('#generals12').show();
      $('#generals13').show();
      $('#generals14').show();
      $('#generals15').show();  
      $('#generals16').show();
      $('#generals17').show();
      $('#generals18').show();
      $('#generals19').show();
      $('#generals20').show();
      $('#generals21').show();
      $('#fulltimes').show();
      $('#locationss').show();
      $('#itemclas').show();
      $('#premise').show();
      $('#others').show();

      $('#linesofbusine').hide(); 
      $('#paymentplans').hide();
      $('#interests').hide();
      $('#fulltimeempls').hide();
      $('#annualrevenues').hide();
      $('#opentopublicas').hide();
      $('#anyarealeasedtoothers').hide();
      $('#losehistorys').hide();
      $('#GENERALs').hide();
      $('#parentcompanys').hide();
      $('#subsidiarycompanys').hide();
      $('#FORMALSAFETYs').hide();
      $('#ANYEXPOSURETOFLAMMABLE').hide();
      $('#LINEOFBUSINES').hide();
      $('#POLICYORCOVERAGES').hide();
      $('#anypastloss').hide();
      $('#propertyinsurances').hide();
      $('#OCCURDATES').hide();
      $('#OCCURDATEFS').hide();
      $('#OCCURDATEJS').hide();
      $('#hasbusines').hide();
      $('#anyforeignoperstton').hide();
      $('#doesapplicants').hide();
      $('#doesapplicantols').hide();
      $('#doesapplicanto').hide();
      $('#signatures').hide();
      $('#appsignatures').hide();
      $('#adinformation').hide();
      $('#fbuildings').hide();
      $('#sbinsurances').hide();
      $('#famount').hide();
      $('#coinss').hide();
      $('#causelos').hide();
      $('#deds').hide();
      $('#fconditions').hide();
      $('#fbusiness').hide();
      $('#fcoverages').hide();
      $('#flimits').hide();
      $('#refrigs').hide();
      $('#sinkholes').hide();
      $('#fsides').hide(); 
      $('#fdistances').hide(); 
      $('#fnumbers').hide(); 
      $('#storie').hide(); 
      $('#fbuilts').hide();
      $('#fbldgs').hide();
      $('#froofs').hide(); 
      $('#fwinds').hide(); 
      $('#fprimarys').hide(); 
      $('#fsecondarys').hide(); 
      $('#frights').hide(); 
      $('#fdistancess').hide(); 
      $('#fburglars').hide(); 
      $('#fdates').hide(); 
      $('#falarms').hide();  
      $('#fgrades').hide();
      $('#fpremisess').hide();
      $('#fmanus').hide();
      $('#fsdranks').hide();
      $('#flocationss').hide();
      $('#fitemcs').hide();
      $('#fitdescrs').hide();  
      $('#fremarks').hide();
      $('#fremarks2').hide();

      $('#insurers').hide();
      $('#insurers2').hide();
      $('#insurers4').hide();
      $('#insurers6').hide();
      $('#insurers8').hide();
      $('#insurers10').hide();
      $('#insurers12').hide();
      $('#insurers14').hide();
      $('#insures16').hide();
      $('#insurers18').hide();
      $('#insurers20').hide();
      $('#insurers22').hide();
      $('#insurers24').hide();
      $('#insurers26').hide();
      $('#insurers28').hide();
      $('#insurers30').hide();

      $('#nameds').hide();
      $('#nameds2').hide();
      $('#nameds4').hide();
      $('#nameds6').hide();
      $('#nameds8').hide();
      $('#nameds10').hide();
      $('#nameds12').hide();
      $('#nameds14').hide();

      /* form 140 */
   }else if(formname === "PROPERTY SECTION") {
      $('#adinformation').show();
      $('#premise').show();
      $('#fbuildings').show();
      $('#premis').show();
      $('#premisess').show();
      $('#sbinsurances').show();
      $('#famount').show();
      $('#coinss').show();
      $('#causelos').show();
      $('#deds').show();
      $('#fconditions').show();
      $('#fbusiness').show();
      $('#fcoverages').show();
      $('#flimits').show();
      $('#refrigs').show();
      $('#sinkholes').show();
      $('#fsides').show(); 
      $('#fdistances').show(); 
      $('#fnumbers').show(); 
      $('#storie').show(); 
      $('#fbuilts').show();
      $('#fbldgs').show();
      $('#froofs').show(); 
      $('#fwinds').show(); 
      $('#fprimarys').show(); 
      $('#fsecondarys').show(); 
      $('#frights').show(); 
      $('#fdistancess').show(); 
      $('#fburglars').show(); 
      $('#fdates').show(); 
      $('#falarms').show();  
      $('#fgrades').show();
      $('#fpremisess').show();
      $('#fmanus').show();
      $('#fsdranks').show();
      $('#flocationss').show();
      $('#fitemcs').show();
      $('#fitdescrs').show();  
      $('#fremarks').show();
      $('#fremarks2').show();

      $('#linesofbusine').hide(); 
      $('#paymentplans').hide(); 
      $('#interests').hide(); 
      $('#fulltimeempls').hide(); 
      $('#annualrevenues').hide(); 
      $('#opentopublicas').hide(); 
      $('#anyarealeasedtoothers').hide(); 
      $('#losehistorys').hide(); 
      $('#GENERALs').hide(); 
      $('#parentcompanys').hide(); 
      $('#subsidiarycompanys').hide(); 
      $('#FORMALSAFETYs').hide(); 
      $('#ANYEXPOSURETOFLAMMABLE').hide(); 
      $('#LINEOFBUSINES').hide(); 
      $('#POLICYORCOVERAGES').hide(); 
      $('#anypastloss').hide(); 
      $('#propertyinsurances').hide(); 
      $('#OCCURDATES').hide(); 
      $('#OCCURDATEFS').hide(); 
      $('#OCCURDATEJS').hide(); 
      $('#hasbusines').hide(); 
      $('#anyforeignoperstton').hide(); 
      $('#doesapplicants').hide(); 
      $('#doesapplicantols').hide(); 
      $('#doesapplicanto').hide(); 
      $('#signatures').hide(); 
      $('#appsignatures').hide(); 

      $('#coverage').hide();
      $('#limits').hide();
      $('#schedule').hide();
      $('#limitss').hide();
      $('#product').hide();
      $('#OCCURRENCES').hide();
      $('#MEDICALS').hide();
      $('#INTERESTS').hide();
      $('#locs').hide();
      $('#hazs').hide();
      $('#classifications').hide();
      $('#classcodes').hide();
      $('#premiumbas').hide();
      $('#exposures').hide();
      $('#terrs').hide(); 
      $('#premop').hide(); 
      $('#scproduct').hide(); 
      $('#sscproduct').hide(); 
      $('#spcproduct').hide();
      $('#ITEMS').hide();
      $('#generals').hide(); 
      $('#generals1').hide(); 
      $('#generals2').hide(); 
      $('#generals3').hide(); 
      $('#generals4').hide(); 
      $('#generals5').hide(); 
      $('#generals6').hide(); 
      $('#generals7').hide(); 
      $('#generals8').hide();  
      $('#generals9').hide();
      $('#generals10').hide();
      $('#generals11').hide();
      $('#generals12').hide();
      $('#generals13').hide();
      $('#generals14').hide();
      $('#generals15').hide();  
      $('#generals16').hide();
      $('#generals17').hide();
      $('#generals18').hide();
      $('#generals19').hide();
      $('#generals20').hide();
      $('#generals21').hide();
      $('#fulltimes').hide();
      $('#locationss').hide();
      $('#itemclas').hide();
      $('#premise').hide();
      $('#others').hide();
      
      $('#insurers').hide();
      $('#insurers2').hide();
      $('#insurers4').hide();
      $('#insurers6').hide();
      $('#insurers8').hide();
      $('#insurers10').hide();
      $('#insurers12').hide();
      $('#insurers14').hide();
      $('#insures16').hide();
      $('#insurers18').hide();
      $('#insurers20').hide();
      $('#insurers22').hide(); 
      $('#insurers24').hide();
      $('#insurers26').hide();
      $('#insurers28').hide();
      $('#insurers30').hide();

      $('#nameds').hide();
      $('#nameds2').hide();
      $('#nameds4').hide();
      $('#nameds6').hide();
      $('#nameds8').hide();
      $('#nameds10').hide();
      $('#nameds12').hide();
      $('#nameds14').hide();
      
      /* form 25 */
   }else if(formname === "CERTIFICATE OF LIABILITY INSURANCE") {
      $('#insurers').show();
      $('#insurers2').show();
      $('#insurers4').show();
      $('#insurers6').show();
      $('#insurers8').show();
      $('#insurers10').show();
      $('#insurers12').show();
      $('#insurers14').show();
      $('#insures16').show();
      $('#insurers18').show();
      $('#insurers20').show();
      $('#insurers22').show();
      $('#insurers24').show();
      $('#insurers26').show();
      $('#insurers28').show();
      $('#insurers30').show();
      
      $('#nameds').hide();
      $('#nameds2').hide();
      $('#nameds4').hide();
      $('#nameds6').hide();
      $('#nameds8').hide();
      $('#nameds10').hide();
      $('#nameds12').hide();
      $('#nameds14').hide();
   
      $('#linesofbusine').hide(); 
      $('#paymentplans').hide(); 
      $('#interests').hide(); 
      $('#fulltimeempls').hide(); 
      $('#annualrevenues').hide(); 
      $('#opentopublicas').hide(); 
      $('#anyarealeasedtoothers').hide(); 
      $('#losehistorys').hide(); 
      $('#GENERALs').hide(); 
      $('#parentcompanys').hide(); 
      $('#subsidiarycompanys').hide(); 
      $('#FORMALSAFETYs').hide(); 
      $('#ANYEXPOSURETOFLAMMABLE').hide(); 
      $('#LINEOFBUSINES').hide(); 
      $('#POLICYORCOVERAGES').hide(); 
      $('#anypastloss').hide(); 
      $('#propertyinsurances').hide(); 
      $('#OCCURDATES').hide(); 
      $('#OCCURDATEFS').hide(); 
      $('#OCCURDATEJS').hide(); 
      $('#hasbusines').hide(); 
      $('#anyforeignoperstton').hide(); 
      $('#doesapplicants').hide(); 
      $('#doesapplicantols').hide(); 
      $('#doesapplicanto').hide(); 
      $('#signatures').hide(); 
      $('#appsignatures').hide(); 

      $('#coverage').hide();
      $('#limits').hide();
      $('#schedule').hide();
      $('#limitss').hide();
      $('#product').hide();
      $('#OCCURRENCES').hide();
      $('#MEDICALS').hide();
      $('#INTERESTS').hide();
      $('#locs').hide();
      $('#hazs').hide();
      $('#classifications').hide();
      $('#classcodes').hide();
      $('#premiumbas').hide();
      $('#exposures').hide();
      $('#terrs').hide(); 
      $('#premop').hide(); 
      $('#scproduct').hide(); 
      $('#sscproduct').hide(); 
      $('#spcproduct').hide();
      $('#ITEMS').hide();
      $('#generals').hide(); 
      $('#generals1').hide(); 
      $('#generals2').hide(); 
      $('#generals3').hide(); 
      $('#generals4').hide(); 
      $('#generals5').hide(); 
      $('#generals6').hide(); 
      $('#generals7').hide(); 
      $('#generals8').hide();  
      $('#generals9').hide();
      $('#generals10').hide();
      $('#generals11').hide();
      $('#generals12').hide();
      $('#generals13').hide();
      $('#generals14').hide();
      $('#generals15').hide();  
      $('#generals16').hide();
      $('#generals17').hide();
      $('#generals18').hide();
      $('#generals19').hide();
      $('#generals20').hide();
      $('#generals21').hide();
      $('#fulltimes').hide();
      $('#locationss').hide();
      $('#itemclas').hide();
      $('#premise').hide();
      $('#others').hide();

      /* form 37 */
   }else if(formname === "STATEMENT OF NO LOSS") {
      $('#insurers').hide();
      $('#insurers2').hide();
      $('#insurers4').hide();
      $('#insurers6').hide();
      $('#insurers8').hide();
      $('#insurers10').hide();
      $('#insurers12').hide();
      $('#insurers14').hide();
      $('#insures16').hide();
      $('#insurers18').hide();
      $('#insurers20').hide();
      $('#insurers22').hide();
      $('#insurers24').hide();
      $('#insurers26').hide();
      $('#insurers28').hide();
      $('#insurers30').hide();

      $('#nameds').show();
      $('#nameds2').show();
      $('#nameds4').show();
      $('#nameds6').show();
      $('#nameds8').show();
      $('#nameds10').show();
      $('#nameds12').show();
      $('#nameds14').show();
   
      $('#linesofbusine').hide(); 
      $('#paymentplans').hide(); 
      $('#interests').hide(); 
      $('#fulltimeempls').hide(); 
      $('#annualrevenues').hide(); 
      $('#opentopublicas').hide(); 
      $('#anyarealeasedtoothers').hide(); 
      $('#losehistorys').hide(); 
      $('#GENERALs').hide(); 
      $('#parentcompanys').hide(); 
      $('#subsidiarycompanys').hide(); 
      $('#FORMALSAFETYs').hide(); 
      $('#ANYEXPOSURETOFLAMMABLE').hide(); 
      $('#LINEOFBUSINES').hide(); 
      $('#POLICYORCOVERAGES').hide(); 
      $('#anypastloss').hide(); 
      $('#propertyinsurances').hide(); 
      $('#OCCURDATES').hide(); 
      $('#OCCURDATEFS').hide(); 
      $('#OCCURDATEJS').hide(); 
      $('#hasbusines').hide(); 
      $('#anyforeignoperstton').hide(); 
      $('#doesapplicants').hide(); 
      $('#doesapplicantols').hide(); 
      $('#doesapplicanto').hide(); 
      $('#signatures').hide(); 
      $('#appsignatures').hide(); 

      $('#coverage').hide();
      $('#limits').hide();
      $('#schedule').hide();
      $('#limitss').hide();
      $('#product').hide();
      $('#OCCURRENCES').hide();
      $('#MEDICALS').hide();
      $('#INTERESTS').hide();
      $('#locs').hide();
      $('#hazs').hide();
      $('#classifications').hide();
      $('#classcodes').hide();
      $('#premiumbas').hide();
      $('#exposures').hide();
      $('#terrs').hide(); 
      $('#premop').hide(); 
      $('#scproduct').hide(); 
      $('#sscproduct').hide(); 
      $('#spcproduct').hide();
      $('#ITEMS').hide();
      $('#generals').hide(); 
      $('#generals1').hide(); 
      $('#generals2').hide(); 
      $('#generals3').hide(); 
      $('#generals4').hide(); 
      $('#generals5').hide(); 
      $('#generals6').hide(); 
      $('#generals7').hide(); 
      $('#generals8').hide();  
      $('#generals9').hide();
      $('#generals10').hide();
      $('#generals11').hide();
      $('#generals12').hide();
      $('#generals13').hide();
      $('#generals14').hide();
      $('#generals15').hide();  
      $('#generals16').hide();
      $('#generals17').hide();
      $('#generals18').hide();
      $('#generals19').hide();
      $('#generals20').hide();
      $('#generals21').hide();
      $('#fulltimes').hide();
      $('#locationss').hide();
      $('#itemclas').hide();
      $('#premise').hide();
      $('#others').hide();
   }
   else {
      $('#nameds').hide();
      $('#nameds2').hide();
      $('#nameds4').hide();
      $('#nameds6').hide();
      $('#nameds8').hide();
      $('#nameds10').hide();
      $('#nameds12').hide();
      $('#nameds14').hide();
      $('#coverage').hide();
      $('#limits').hide();
      $('#limitss').hide();
      $('#schedule').hide();
      $('#product').hide();
      $('#OCCURRENCES').hide();
      $('#premisess').hide();
      $('#MEDICALS').hide();
      $('#locs').hide();
      $('#hazs').hide();
      $('#classifications').hide();
      $('#classcodes').hide();
      $('#premiumbas').hide();
      $('#exposures').hide();
      $('#terrs').hide(); 
      $('#premop').hide(); 
      $('#scproduct').hide(); 
      $('#sscproduct').hide(); 
      $('#spcproduct').hide();
      $('#INTERESTS').hide();
      $('#ITEMS').hide();
      $('#generals').hide(); 
      $('#generals1').hide(); 
      $('#generals2').hide(); 
      $('#generals3').hide(); 
      $('#generals4').hide(); 
      $('#generals5').hide(); 
      $('#generals6').hide(); 
      $('#generals7').hide(); 
      $('#generals8').hide();  
      $('#generals9').hide();
      $('#generals10').hide();
      $('#generals11').hide();
      $('#generals12').hide();
      $('#generals13').hide();
      $('#generals14').hide();
      $('#generals15').hide();  
      $('#generals16').hide();
      $('#generals17').hide();
      $('#generals18').hide();
      $('#generals19').hide();
      $('#generals20').hide();
      $('#generals21').hide();
      $('#fulltimes').hide();
      $('#premise').hide();
      $('#others').hide();
      $('#linesofbusine').hide(); 
      $('#paymentplans').hide();
      $('#interests').hide();
      $('#fulltimeempls').hide();
      $('#annualrevenues').hide();
      $('#opentopublicas').hide();
      $('#anyarealeasedtoothers').hide();
      $('#losehistorys').hide();
      $('#GENERALs').hide();
      $('#parentcompanys').hide();
      $('#subsidiarycompanys').hide();
      $('#FORMALSAFETYs').hide();
      $('#ANYEXPOSURETOFLAMMABLE').hide();
      $('#LINEOFBUSINES').hide();
      $('#POLICYORCOVERAGES').hide();
      $('#anypastloss').hide();
      $('#propertyinsurances').hide();
      $('#OCCURDATES').hide();
      $('#OCCURDATEFS').hide();
      $('#OCCURDATEJS').hide();
      $('#hasbusines').hide();
      $('#anyforeignoperstton').hide();
      $('#doesapplicants').hide();
      $('#doesapplicantols').hide();
      $('#doesapplicanto').hide();
      $('#signatures').hide();
      $('#appsignatures').hide();
      $('#locationss').hide();
      $('#itemclas').hide();
      $('#adinformation').hide();
      $('#premise').hide();
      $('#fbuildings').hide();
      $('#sbinsurances').hide();
      $('#famount').hide();
      $('#coinss').hide();
      $('#causelos').hide();
      $('#deds').hide();
      $('#fconditions').hide();
      $('#fbusiness').hide();
      $('#fcoverages').hide();
      $('#flimits').hide();
      $('#refrigs').hide();
      $('#sinkholes').hide();
      $('#fsides').hide(); 
      $('#fdistances').hide(); 
      $('#fnumbers').hide(); 
      $('#storie').hide(); 
      $('#fbuilts').hide();
      $('#fbldgs').hide();
      $('#froofs').hide(); 
      $('#fwinds').hide(); 
      $('#fprimarys').hide(); 
      $('#fsecondarys').hide(); 
      $('#frights').hide(); 
      $('#fdistancess').hide(); 
      $('#fburglars').hide(); 
      $('#fdates').hide(); 
      $('#falarms').hide();  
      $('#fgrades').hide();
      $('#fpremisess').hide();
      $('#fmanus').hide();
      $('#fsdranks').hide();
      $('#flocationss').hide();
      $('#fitemcs').hide();
      $('#fitdescrs').hide();  
      $('#fremarks').hide();
      $('#fremarks2').hide();
      $('#premis').hide();
      $('#insurers').hide();
      $('#insurers2').hide();
      $('#insurers4').hide();
      $('#insurers6').hide();
      $('#insurers8').hide();
      $('#insurers10').hide();
      $('#insurers12').hide();
      $('#insurers14').hide();
      $('#insures16').hide();
      $('#insurers18').hide();
      $('#insurers20').hide();
      $('#insurers22').hide();
      $('#insurers24').hide();
      $('#insurers26').hide();
      $('#insurers28').hide();
      $('#insurers30').hide();
      }

   if(formname != ""){
      $('#full_page_loader').show();
   }
   var policy = $('#type_of_insurance').val();
   var paymentplan = $('#paymentplan').val();
   var clientname = $('#client_name').val();
   var fulltime = $('#fulltimeempl').val();
   var parttime = $('#parttimrempl').val();
   var annualrevenue = $('#ANNUALREVENUES').val();
   var occupiedarea = $('#OCCUPIEDAREA').val();
   var opentopublica = $('#OPENTOPUBLICAREA').val();
   var totalbuidinga = $('#TOTALBUILDINGAREA').val();
   var leasedtoother = $('#anyarealeasedtoother').val();
   var typeofindustry = $('#type_of_industry').val();
   var parentcompany = $('#PARENTCOMPANYNAME').val();
   var prelationdescription = $('#ARELATIONSHIPDESCRIPTION').val();
   var powne = $('#AOWNED').val();
   var subsidiarycompany = $('#SUBSIDIARYCOMPANYNAME').val();
   var srelationdescription = $('#BRELATIONSHIPDESCRIPTION').val();
   var sowne = $('#BOWNED').val();
   var explosivechemicals = $('#ANYEXPOSURETOFLAMMABLES').val();
   var lineofb = $('#LINEOFBUSINESS').val();
   var policyn = $('#POLICYNUMBER').val();
   var pastlosses = $('#anypastlosses').val();
   var propertyinsurance = $('#propertyinsurance').val();
   var occurdate = $('#OCCURDATE').val();
   var explanation = $('#EXPLANATION').val();
   var resolution = $('#RESOLUTION').val();
   var resolvedate = $('#RESOLVEDATE').val();
   var occurdatef = $('#OCCURDATEF').val();
   var explanationf = $('#EXPLANATIONF').val();
   var resolutionf = $('#RESOLUTIONF').val();
   var resolvedatef = $('#RESOLVEDATEF').val();
   var occurdatej = $('#OCCURDATEJ').val();
   var explanationj = $('#EXPLANATIONJ').val();
   var resolutionj = $('#RESOLUTIONJ').val();
   var resolvedatej = $('#RESOLVEDATEJ').val();
   var hasbusiness = $('#hasbusiness').val();
   var anyforeignopersttons = $('#anyforeignopersttons').val();
   var doesapplicant = $('#doesapplicant').val();
   var doesapplicantol = $('#doesapplicantol').val();
   var doesapplicantoo = $('#doesapplicantoo').val();

   var occurancedateone = $('#occurancedateone').val();
   var occurancedatetwo = $('#occurancedatetwo').val();
   var occurancedatethree = $('#occurancedatethree').val();
   var lineone = $('#lineone').val();
   var linetwo = $('#linetwo').val();
   var linethree = $('#linethree').val();
   var occurateclaimone = $('#occurateclaimone').val();
   var occurateclaimtwo = $('#occurateclaimtwo').val();
   var occurateclaimthree = $('#occurateclaimthree').val();
   var dateofone = $('#dateofone').val();
   var dateoftwo = $('#dateoftwo').val();
   var dateofthree = $('#dateofthree').val();
   var amountpaidone = $('#amountpaidone').val();
   var amountpaidtwo = $('#amountpaidtwo').val();
   var amountpaidthree = $('#amountpaidthree').val();
   var amountresone = $('#amountresone').val();
   var amountrestwo = $('#amountrestwo').val();
   var amountresthree = $('#amountresthree').val();
   var subrogone = $('#subrogone').val();
   var subrogtwo = $('#subrogtwo').val();
   var subrogthree = $('#subrogthree').val();
   var claimopenone = $('#claimopenone').val();
   var claimopentwo = $('#claimopentwo').val();
   var claimopenthree = $('#claimopenthree').val();
   var linbusiness = $('#linesofbusiness').val();
   var billingplan = $('#billingplan').val();
   var interest = $('#INTEREST').val();
   var natureofbusiness = $('#natureofbusiness').val();
   var citylimits = $('#citulimit').val();
   var additionalinterest = $('#ADDITIONALINTEREST').val();
   var formsafety = $('#FORMALSAFETY').val();
   var policycoverage = $('#POLICYORCOVERAGE').val();
   var losshistory = $('#losehistory').val();
   var products = $('#products').val();

   var coverages = $('#coverages').val(); 
   var deductibles = $('#deductibles').val(); 
   var generalaggegate = $('#GENERALAGGREGATE').val(); 
   var advertising = $('#ADVERTISING').val(); 
   var occurrence = $('#OCCURRENCEE').val(); 
   var medical = $('#MEDICAL').val(); 
   var damage = $('#DAMAGE').val(); 
   var employee = $('#EMPLOYEE').val(); 
   var premises = $('#PREMISES').val(); 
   var pproducts = $('#PPRODUCTS').val(); 
   var other = $('#OTHER').val(); 
   var restrictions = $('#RESTRICTIONS').val(); 
   var interested = $('#INTERESTED').val(); 
   var address = $('#ADDRESS').val(); 
   var general1 = $('#general1').val();
   var general2 = $('#general2').val(); 
   var general3 = $('#general3').val();
   var general4 = $('#general4').val();
   var general5 = $('#general5').val();
   var general6 = $('#general6').val();
   var general7 = $('#general7').val();
   var general8 = $('#general8').val();
   var general9 = $('#general9').val();
   var general10 = $('#general10').val();
   var general11 = $('#general11').val();
   var general12 = $('#general12').val();
   var general13 = $('#general13').val();
   var general14 = $('#general14').val();
   var general15 = $('#general15').val();
   var general16 = $('#general16').val();
   var general17 = $('#general17').val();
   var general18 = $('#general18').val();
   var general19 = $('#general19').val();
   var general20 = $('#general20').val();
   var general21 = $('#general21').val();
   var fulltimess = $('#fulltimess').val();
   var parttimess = $('#parttimess').val();
   var limit = $('#limit').val();
   var itme = $('#ITEM').val();
   var location = $('#LOCATION').val();
   var building = $('#BUILDING').val();
   var itemclass = $('#itemclass').val();
   var itemss = $('#itemss').val();
   var loc = $('#loc').val();
   var loc1 = $('#loc1').val();
   var loc2 = $('#loc2').val();
   var haz = $('#haz').val();
   var haz1 = $('#haz1').val();
   var haz2 = $('#haz2').val();
   var classification = $('#classification').val();
   var classification1 = $('#classification1').val();
   var classification2 = $('#classification2').val();
   var classcode = $('#classcode').val();
   var classcode1 = $('#classcode1').val();
   var classcode2 = $('#classcode2').val();
   var premiumbasis = $('#premiumbasis').val();
   var premiumbasis1 = $('#premiumbasis1').val();
   var premiumbasis2 = $('#premiumbasis2').val();
   var exposure = $('#exposure').val();
   var exposure1 = $('#exposure1').val();
   var exposure2 = $('#exposure2').val();
   var terr = $('#terr').val();
   var terr1 = $('#terr1').val();
   var terr2 = $('#terr2').val();
   var premops = $('#premops').val();
   var premops1 = $('#premops1').val();
   var premops2 = $('#premops2').val();
   var scproducts = $('#scproducts').val();
   var scproducts1 = $('#scproducts1').val();
   var scproducts2 = $('#scproducts2').val();
   var ppremops = $('#ppremops').val();
   var ppremops1 = $('#ppremops1').val();
   var ppremops2 = $('#ppremops2').val();
   var spcproducts = $('#spcproducts').val();
   var spcproducts1 = $('#spcproducts1').val();
   var spcproducts2 = $('#spcproducts2').val();

   /* form 140 */
   var premise = $('#premise').val();
   var fpremises = $('#fpremises').val();
   var street = $('#street').val();
   var fbuilding = $('#fbuilding').val();
   var bdescription = $('#bdescription').val();
   var sbinsurance = $('#sbinsurance').val();
   var famount = $('#famount').val();
   var coins = $('#coins').val();
   var valuation = $('#valuation').val();
   var causeloss = $('#causeloss').val();
   var inflation = $('#inflation').val();
   var ded = $('#ded').val();
   var blkt = $('#blkt').val();
   var fcondition = $('#fcondition').val();
   var fbusines = $('#fbusines').val();
   var fcoverage = $('#fcoverage').val();
   var pdescription = $('#pdescription').val();
   var flimit = $('#flimit').val();
   var deductible = $('#deductible').val();
   var refrig = $('#refrig').val();
   var breakdown = $('#breakdown').val();
   var sinkhole = $('#sinkhole').val();
   var propertys = $('#propertys').val();
   var fside = $('#fside').val();
   var fconstruction = $('#fconstruction').val();
   var fdistance = $('#fdistance').val();
   var fdistance1 = $('#fdistance1').val();
   var fdistric = $('#fdistric').val();
   var fnumber = $('#fnumber').val();
   var fprot = $('#fprot').val();
   var stories = $('#stories').val();
   var fbasm = $('#fbasm').val();
   var fbuilt = $('#fbuilt').val();
   var ftotal = $('#ftotal').val();
   var fbldg = $('#fbldg').val();
   var ftaxcode = $('#ftaxcode').val();
   var froof = $('#froof').val();
   var fother = $('#fother').val();
   var fwind = $('#fwind').val();
   var fboiler = $('#fboiler').val();
   var fboiler1 = $('#fboiler1').val();
   var fprimary = $('#fprimary').val();
   var finsurance = $('#finsurance').val();
   var fsecondary = $('#fsecondary').val();
   var fplaced = $('#fplaced').val();
   var fright = $('#fright').val();
   var fexposure = $('#fexposure').val();
   var fdistances = $('#fdistances').val();
   var frear = $('#frear').val();
   var fburglar = $('#fburglar').val();
   var fcertificate = $('#fcertificate').val();
   var fdate = $('#fdate').val();
   var fdeductibles = $('#fdeductibles').val();
   var falarm = $('#falarm').val();
   var fextent = $('#fextent').val();
   var fgrade = $('#fgrade').val();
   var fguards = $('#fguards').val();
   var fpremises = $('#fpremises').val();
   var fsprink = $('#fsprink').val();
   var fmanu = $('#fmanu').val();
   var fintrest = $('#fintrest').val();
   var fsdrank = $('#fsdrank').val();
   var frefrences = $('#frefrences').val();
   var flocations = $('#flocations').val();
   var fbuild = $('#fbuild').val();
   var fitemc = $('#fitemc').val();
   var fitmvs = $('#fitmvs').val();
   var fitdescr = $('#fitdescr').val();
   var fhistrical = $('#fhistrical').val();
   var fremark = $('#fremark').val();
   var fremark2 = $('#fremark2').val();

   var insurer = $('#insurer').val();
   var insurer1 = $('#insurer1').val();
   var insurer2 = $('#insurer2').val();
   var insurer3 = $('#insurer3').val();
   var insurer4 = $('#insurer4').val();
   var insurer5 = $('#insurer5').val();
   var insurer6 = $('#insurer6').val();
   var insurer7 = $('#insurer7').val();
   var insurer8 = $('#insurer8').val();
   var insurer9 = $('#insurer9').val();
   var insurer10 = $('#insurer10').val();
   var insurer11 = $('#insurer11').val();
   var insurer12 = $('#insurer12').val();
   var insurer13 = $('#insurer13').val();
   var insurer14 = $('#insurer14').val();
   var insurer15 = $('#insurer15').val();
   var insurer16 = $('#insurer16').val();
   var insurer17 = $('#insurer17').val();
   var insurer18 = $('#insurer18').val();
   var insurer19 = $('#insurer19').val();
   var insurer20 = $('#insurer20').val();
   var insurer21 = $('#insurer21').val();
   var insurer22 = $('#insurer22').val();
   var insurer23 = $('#insurer23').val();
   var insurer24 = $('#insurer24').val();
   var insurer25 = $('#insurer25').val();
   var insurer26 = $('#insurer26').val();  
   var insurer27 = $('#insurer27').val();
   var insurer28 = $('#insurer28').val();
   var insurer29 = $('#insurer29').val();
   var insurer30 = $('#insurer30').val();

   var named = $('#named').val();
   var named1 = $('#named1').val();
   var named2 = $('#named2').val();
   var named3 = $('#named3').val();
   var named4 = $('#named4').val();
   var named5 = $('#named5').val();
   var named6 = $('#named6').val();
   var named7 = $('#named7').val();
   var named8 = $('#named8').val();
   var named9 = $('#named9').val();
   var named10 = $('#named10').val();
   var named11 = $('#named11').val();
   var named12 = $('#named12').val();
   var named13 = $('#named13').val();
   var named14 = $('#named14').val();


      $.ajax({
         url: '{!! URL::to("getquotedata") !!}', // Laravel route
         type: 'POST',
         data: {
            formname: formname,
            policy: policy,
            paymentplan: paymentplan,
            clientname: clientname,
            fulltime: fulltime,
            parttime: parttime,
            annualrevenue: annualrevenue,
            occupiedarea: occupiedarea,
            opentopublica: opentopublica,
            totalbuidinga: totalbuidinga,
            leasedtoother: leasedtoother,
            parentcompany: parentcompany,
            prelationdescription: prelationdescription,
            powne: powne,
            subsidiarycompany: subsidiarycompany,
            srelationdescription: srelationdescription,
            sowne: sowne,
            explosivechemicals: explosivechemicals,
            lineofb: lineofb,
            policyn: policyn,
            pastlosses: pastlosses,
            propertyinsurance: propertyinsurance,
            occurdate: occurdate,
            explanation: explanation,
            resolution: resolution,
            resolvedate: resolvedate,
            occurdatef: occurdatef,
            explanationf: explanationf,
            resolutionf: resolutionf,
            resolvedatef: resolvedatef,
            occurdatej: occurdatej,
            explanationj: explanationj,
            resolutionj: resolutionj,
            resolvedatej: resolvedatej,
            hasbusiness: hasbusiness,
            anyforeignopersttons: anyforeignopersttons,
            doesapplicant: doesapplicant,
            doesapplicantol: doesapplicantol,
            doesapplicantoo: doesapplicantoo,
            occurancedateone: occurancedateone,
            occurancedatetwo: occurancedatetwo,
            occurancedatethree: occurancedatethree,
            lineone: lineone,
            linetwo: linetwo,
            linethree: linethree,
            occurateclaimone: occurateclaimone,
            occurateclaimtwo: occurateclaimtwo,
            occurateclaimthree: occurateclaimthree,
            dateofone: dateofone,
            dateoftwo: dateoftwo,
            dateofthree: dateofthree,
            amountpaidone: amountpaidone,
            amountpaidtwo: amountpaidtwo,
            amountpaidthree: amountpaidthree,
            amountresone: amountresone,
            amountrestwo: amountrestwo,
            amountresthree: amountresthree,
            subrogone: subrogone,
            subrogtwo: subrogtwo,
            subrogthree: subrogthree,
            claimopenone: claimopenone,
            claimopentwo: claimopentwo,
            claimopenthree: claimopenthree,
            linbusiness: linbusiness,
            billingplan: billingplan,
            interest: interest,
            natureofbusiness: natureofbusiness,
            citylimits: citylimits,
            typeofindustry: typeofindustry,
            additionalinterest: additionalinterest,
            formsafety: formsafety,
            policycoverage: policycoverage,
            losshistory: losshistory,
            signature: signature,
            appsignature: appsignature,
            tssignature: tssignature,
            products: products,
            coverages: coverages,
            deductibles: deductibles,
            generalaggegate: generalaggegate,
            advertising: advertising,
            occurrence: occurrence,
            medical: medical,
            damage: damage,
            employee:employee,
            interested: interested,   
            address: address,
            general1: general1,
            general2: general2,
            general3: general3,
            general4: general4,
            general5: general5,
            general6: general6,
            general7: general7,
            general8: general8,
            general9: general9,
            general10: general10,
            general11: general11,
            general12: general12,
            general13: general13,
            general14: general14,
            general15: general15,
            general16: general16,
            general17: general17,
            general18: general18,
            general19: general19,
            general20: general20,
            general21: general21,
            fulltimess: fulltimess,
            parttimess: parttimess,
            loc: loc,
            loc1: loc1,
            loc2: loc2,
            haz: haz,
            haz1: haz1,
            haz2: haz2,
            classification: classification,
            classification1: classification1,
            classification2: classification2,
            classcode: classcode,
            classcode1: classcode1,
            classcode2: classcode2,
            premiumbasis: general11,
            premiumbasis1: general12,
            genepremiumbasis2al13: general13,
            exposure: general14,
            exposure1: exposure1,
            exposure2: exposure2,
            terr: terr,
            terr1: terr1,
            terr2: terr2,
            premops: premops,
            premops1: premops1,
            premops2: premops2,
            parttimess: parttimess,
            scproducts: scproducts,
            scproducts1: scproducts1,
            scproducts2: scproducts2,
            ppremops: ppremops,
            ppremops1: ppremops1,
            ppremops2: ppremops2,
            spcproducts: spcproducts,
            spcproducts1: spcproducts1,
            spcproducts2: spcproducts2,
            limit: limit,
            premises: premises,
            pproducts: pproducts,
            other: other,
            restrictions: restrictions,
            location: location,
            building: building,
            itemclass: itemclass,
            itemss: itemss,
            itme: itme,

            /* form 140 */
            premise: premise,
            fpremises: fpremises, 
            street: street,
            fbuilding: fbuilding, 
            bdescription: bdescription,
            sbinsurance: sbinsurance, 
            famount: famount, 
            coins: coins,
            valuation: valuation,
            causeloss: causeloss, 
            inflation: inflation,
            ded: ded,  
            blkt: blkt,
            fcondition: fcondition,
            fbusines: fbusines,  
            fcoverage: fcoverage,  
            pdescription: pdescription,
            flimit: flimit,  
            deductible: deductible,
            refrig: refrig,  
            breakdown:breakdown,
            sinkhole: sinkhole, 
            propertys: propertys,
            fside: fside,  
            fconstruction: fconstruction,
            fdistance: fdistance,  
            fdistance1: fdistance1,
            fdistric: fdistric,
            fnumber: fnumber,  
            fprot: fprot,
            stories: stories, 
            fbasm: fbasm,
            fbuilt: fbuilt, 
            ftotal: ftotal,
            fbldg: fbldg,  
            ftaxcode: ftaxcode,
            froof: froof,  
            fother: fother,
            fwind: fwind,  
            fboiler: fboiler,
            fboiler1: fboiler1,
            fprimary: fprimary,  
            finsurance: finsurance, 
            fsecondary: fsecondary, 
            fplaced: fplaced,
            fright: fright,  
            fexposure: fexposure,
            fdistances: fdistances, 
            frear: frear,
            fburglar: fburglar,  
            fcertificate: fcertificate,
            fdate: fdate,  
            fdeductibles: fdeductibles,
            falarm: falarm,  
            fextent: fextent,
            fgrade: fgrade,  
            fguards: fguards,
            fpremises: fpremises,  
            fsprink: fsprink,
            fmanu: fmanu,  
            fintrest: fintrest,
            fsdrank: fsdrank,  
            frefrences: frefrences,
            flocations: flocations, 
            fbuild: fbuild,
            fitemc: fitemc,  
            fitmvs: fitmvs,
            fitdescr: fitdescr,  
            fhistricalL: fhistrical,
            fremark: fremark,  
            fremark2: fremark2,

            insurer: insurer,
            insurer1: insurer1,
            insurer2: insurer2,
            insurer3: insurer3,
            insurer4: insurer4,
            insurer5: insurer5,
            insurer6: insurer6,
            insurer7: insurer7,
            insurer8: insurer8,
            insurer9: insurer9,
            insurer10: insurer10,
            insurer11: insurer11,
            insurer12: insurer12,
            insurer13: insurer13,
            insurer14: insurer14,
            insurer15: insurer15,
            insurer16: insurer16,
            insurer17: insurer17,
            insurer18: insurer18,
            insurer19: insurer19,
            insurer20: insurer20,
            insurer21: insurer21,
            insurer22: insurer22,
            insurer23: insurer23,
            insurer24: insurer24,
            insurer25: insurer25,
            insurer26: insurer26,
            insurer27: insurer27,
            insurer28: insurer28,
            insurer29: insurer29,  
            insurer30: insurer30,
            
            named: named,
            named1: named1,
            named2: named2,
            named3: named3,
            named4: named4,
            named5: named5,
            named6: named6,
            named7: named7,
            named8: named8,
            named9: named9,
            named10: named10,
            named11: named11,
            named12: named12,
            named13: named13,
            named14: named14           

         },
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Laravel CSRF protection
         },
         success: function (data) {
               
               if (data.doctype == 'content') {

                  $('#modalDescription').html(data.file);
                  
               }

               else {

               }

               /* form 25 */ 
               if (data.insurer4 && data.insurer4 !== null) {
                  if(data.insurer4 =="CLAIMS-MADE"){
                     $('#insur').prop('checked', true);
                  } else if(data.insurer4 =="OCCUR") {
                     $('#insur1').prop('checked', true);
                  }
               }

               if (data.insurer5 && data.insurer5 !== null) {
                  if(data.insurer5 =="POLICY"){
                     $('#insur2').prop('checked', true);
                  } else if(data.insurer5 =="PROJECT") {
                     $('#insur3').prop('checked', true);
                  }else if(data.insurer5 =="LOC") {
                     $('#insur4').prop('checked', true);
                  }else if(data.insurer5 =="OTHER") {
                     $('#insur5').prop('checked', true);
                  }
               }

               if (data.insurer6 && data.insurer6 !== null) {
                  if(data.insurer6 =="ANY AUTO"){
                     $('#insur6').prop('checked', true);
                  } else if(data.insurer6 =="OWNED AUTOS ONLY") {
                     $('#insur7').prop('checked', true);
                  }else if(data.insurer6 =="HIRED AUTOS ONLY") { 
                     $('#insur8').prop('checked', true);
                  }else if(data.insurer6 =="SCHEDULED AUTOS") { 
                     $('#insur9').prop('checked', true);
                  }else if(data.insurer6 =="NON-OWNED AUTOS ONLY") {
                     $('#insur10').prop('checked', true);
                  }
                  
               }

               if (data.insurer19 && data.insurer19 !== null) {
                  if(data.insurer19 =="PER"){
                     $('#insur11').prop('checked', true);
                  } else if(data.insurer19 =="STATUTEOTHER") {
                     $('#insur12').prop('checked', true);
                  }
               }
               
               /* form 140 */
                  if (data.breakdown && data.breakdown !== null) {
                     if(data.breakdown =="BREAKDOWN OR CONTAMINATION"){
                        $('#breakdowns').prop('checked', true);
                     } else if(data.breakdown =="POWER OUTAGE") {
                        $('#putage').prop('checked', true);
                     }else if(data.breakdown =="SELLING PRICE") {
                        $('#sellingss').prop('checked', true);
                     }
                  }

                  if (data.sinkhole && data.sinkhole !== null) {
                     if(data.sinkhole =="ACCEPT COVERAGE"){
                        $('#coveragess').prop('checked', true);
                     } else if(data.sinkhole =="REJECT COVERAGE") {
                        $('#rcoverages').prop('checked', true);
                     }
                  }

                  if (data.fwind && data.fwind !== null) {
                     if(data.fwind =="RESISTIVE"){
                        $('#resitivess').prop('checked', true);
                     } else if(data.fwind =="SEMI- RESISTIVE") {
                        $('#semires').prop('checked', true);
                     }
                  }

                  
                  if (data.fprimary && data.fprimary !== null) {
                     if(data.fprimary =="BOILER"){
                        $('#boils').prop('checked', true);
                     } else if(data.fprimary =="SOLID FUEL") {
                        $('#solidf').prop('checked', true);
                     }
                  }

                  if (data.fsecondary && data.fsecondary !== null) {
                     if(data.fsecondary =="BOILER"){
                        $('#fboils').prop('checked', true);
                     } else if(data.fsecondary =="SOLID FUEL") {
                        $('#fsfuel').prop('checked', true);
                     }
                  }
                  
                  if (data.fdeductibles && data.fdeductibles !== null) {
                     if(data.fdeductibles =="CENTRAL STATION"){
                        $('#fct').prop('checked', true);  
                     } else if(data.fdeductibles =="WITH KEYS") {
                        $('#fwitkey').prop('checked', true);
                     }else if(data.fdeductibles =="LOCAL GONG") {
                        $('#flocalg').prop('checked', true);
                     }
                  }

                  if (data.fintrest && data.fintrest !== null) {
                     if(data.fintrest =="LOSS PAYEE"){
                        $('#flp').prop('checked', true);  
                     } else if(data.fintrest =="MORTGAGEE") {
                        $('#fmotrf').prop('checked', true);
                     }
                  }


               /* FORM 126 */
                  if (data.coverages && data.coverages !== null) {
                     //console.log (data.coverages);
                     if(data.coverages =="CLAIMS MADE"){
                        $('#claims').prop('checked', true);
                     } else if(data.coverages =="OCCURRENCE") {
                        $('#occurence').prop('checked', true);
                     }else if(data.coverages =="OWNER'S & CONTRACTOR'S PROTECTIVE") {
                        $('#protective').prop('checked', true);
                     }
                  }

                  if (data.deductibles && data.deductibles !== null) {
                     if(data.deductibles =="PROPERTY DAMAGE"){
                        $('#propertys').prop('checked', true);
                     } else if(data.deductibles =="BODILY INJURY") {
                        $('#bodily').prop('checked', true);
                     }else if(data.deductibles =="PER CLAIM") {
                        $('#perclaim').prop('checked', true);
                     }
                     else if(data.deductibles =="PER OCCURRENCE") {
                        $('#peroccurrence').prop('checked', true);
                     }
                  }

                  if (data.limit && data.limit !== null) {
                     if(data.limit =="POLICY"){
                        $('#policys').prop('checked', true);
                     } else if(data.limit =="LOCATION") {
                        $('#locations').prop('checked', true);
                     }else if(data.limit =="PROJECT") {
                        $('#protectives').prop('checked', true);
                     }else if(data.limit =="OTHER") {
                        $('#others').prop('checked', true);
                     }
                     
                  }

                  if (data.interested && data.interested !== null) {
                     if(data.interested =="ADDITIONAL INSURED"){
                        $('#additional').prop('checked', true);
                     } else if(data.interested =="EMPLOYEE AS LESSOR") {
                        $('#lessor').prop('checked', true);
                     }else if(data.interested =="LIENHOLDER") {
                        $('#lienholder').prop('checked', true);
                     }else if(data.interested =="LOSS PAYEE") {
                        $('#losspayee').prop('checked', true);
                     }else if(data.interested =="MORTGAGEE") {
                        $('#mortgagee').prop('checked', true);
                     }

                  }

                  
                  if (data.billingplan && data.billingplan !== null) {
                     if(data.billingplan =="AGENCY"){
                        $('#agency').prop('checked', true);
                     } else if(data.billingplan =="DIRECT") {
                        $('#direct').prop('checked', true);
                     }
                  }

                  if (data.citylimits && data.citylimits !== null) {
                     if(data.citylimits =="OUTSIDE"){
                        $('#outside').prop('checked', true);
                     } else if(data.citylimits =="INSIDE") {
                        $('#inside').prop('checked', true);
                     }
                  }

                  if (data.interest && data.interest !== null) {
                     if(data.interest =="OWNER"){
                        $('#owner').prop('checked', true);
                     } else if(data.interest =="TENANT") {
                        $('#tenant').prop('checked', true);
                     }
                  }

                  if (data.losshistory && data.losshistory !== null) {
                     if(data.losshistory =="Yes"){
                        $('#losshistory').prop('checked', true);
                     } else if(data.losshistory =="No") {
                        $('#losshistory').prop('checked', false);
                     }
                  }

                  if (data.typeofantity && data.typeofantity !== null) {
                     if(data.typeofantity =="CORPORATION"){
                        $('#corp').prop('checked', true);
                     } else if(data.typeofantity =="INDIVIDUAL") {
                        $('#indi').prop('checked', true);
                     } else if(data.typeofantity =="JOINT VENTURE") {
                        $('#joint').prop('checked', true);
                     } else if(data.typeofantity =="LLC") {
                        $('#llc').prop('checked', true);
                     } else if(data.typeofantity =="NOT FOR PROFIT ORG") {
                        $('#profito').prop('checked', true);
                     } else if(data.typeofantity =="PARTNERSHIP") {
                        $('#part').prop('checked', true);
                     } else if(data.typeofantity =="SUBCHAPTER 'S' CORPORATION") {
                        $('#subchap').prop('checked', true);
                     } else if(data.typeofantity =="TRUST") {
                        $('#tru').prop('checked', true);
                     } else if(data.typeofantity =="Other") {
                        $('#oth').prop('checked', true);
                     }
                  }

                  if (data.natureofbusiness && data.natureofbusiness !== null) {
                     if(data.natureofbusiness =="APARTMENTS"){
                        $('#apartments').prop('checked', true);
                     } else if(data.natureofbusiness =="CONTRACTOR") {
                        $('#contractor').prop('checked', true);
                     } else if(data.natureofbusiness =="MANUFACTURING") {
                        $('#manufacture').prop('checked', true);
                     } else if(data.natureofbusiness =="RESTAURANT") {
                        $('#restaurant').prop('checked', true);
                     } else if(data.natureofbusiness =="SERVICE") {
                        $('#service').prop('checked', true);
                     } else if(data.natureofbusiness =="CONDOMINIUMS") {
                        $('#condominuiums').prop('checked', true);
                     } else if(data.natureofbusiness =="INSTITUTIONAL") {
                        $('#institutional').prop('checked', true);
                     } else if(data.natureofbusiness =="OFFICE") {
                        $('#office').prop('checked', true);
                     } else if(data.natureofbusiness =="RETAIL") {
                        $('#reatil').prop('checked', true);
                     } else if(data.natureofbusiness =="WHOLESALE") {
                        $('#wholesale').prop('checked', true);
                     }
                  }

                  if (data.additionalinterest && data.additionalinterest !== null) {
                     if(data.additionalinterest =="ADDITIONAL INSURED"){
                        $('#insured').prop('checked', true);
                     } else if(data.additionalinterest =="BREACH OF WARRANTY") {
                        $('#breach').prop('checked', true);
                     } else if(data.additionalinterest =="CO-OWNER") {
                        $('#coowner').prop('checked', true);
                     } else if(data.additionalinterest =="EMPLOYEE AS LESSOR") {
                        $('#lessor').prop('checked', true);
                     } else if(data.additionalinterest =="LEASEBACK OWNER") {
                        $('#leaserback').prop('checked', true);
                     } else if(data.additionalinterest =="LENDER'S") {
                        $('#lender').prop('checked', true);
                     } else if(data.additionalinterest =="LIENHOLDER") {
                        $('#lienholder').prop('checked', true);
                     } else if(data.additionalinterest =="LOSS PAYEE") {
                        $('#losspayer').prop('checked', true);
                     } else if(data.additionalinterest =="MORTGAGEE") {
                        $('#mortage').prop('checked', true);
                     } else if(data.additionalinterest =="OWNER") {
                        $('#owner').prop('checked', true);
                     } else if(data.additionalinterest =="REGISTRANT") {
                        $('#registrant').prop('checked', true);
                     } else if(data.additionalinterest =="TRUSTEE") {
                        $('#trustee').prop('checked', true);
                     } 
                  }

                  if (data.attchment && data.attchment !== null) {
                     if (data.attchment.includes("ACCOUNTS RECEIVABLE / VALUABLE PAPERS")) {
                        $('#accounts').prop('checked', true);
                     }
                     if (data.attchment.includes("GLASS AND SIGN SECTION")) {
                        $('#glass').prop('checked', true);
                     }
                     if (data.attchment.includes("STATEMENT / SCHEDULE OF VALUES")) {
                        $('#statement').prop('checked', true);
                     }
                     if (data.attchment.includes("ADDITIONAL INTEREST SCHEDULE")) {
                        $('#addition').prop('checked', true);
                     }
                     if (data.attchment.includes("HOTEL / MOTEL SUPPLEMENT")) {
                        $('#hotel').prop('checked', true);
                     }
                     if (data.attchment.includes("STATE SUPPLEMENT")) {
                        $('#states').prop('checked', true);
                     }
                     if (data.attchment.includes("ADDITIONAL PREMISES INFORMATION SCHEDULE")) {
                        $('#premises').prop('checked', true);
                     }
                     if (data.attchment.includes("INSTALLATION / BUILDERS RISK SECTION")) {
                        $('#installation').prop('checked', true);
                     }
                     if (data.attchment.includes("VACANT BUILDING SUPPLEMENT")) {
                        $('#vacant').prop('checked', true);
                     }
                     if (data.attchment.includes("APARTMENT BUILDING SUPPLEMENT")) {
                        $('#apartment').prop('checked', true);
                     }
                     if (data.attchment.includes("INTERNATIONAL LIABILITY EXPOSURE SUPPLEMENT")) {
                        $('#international').prop('checked', true);
                     }
                     if (data.attchment.includes("VEHICLE SCHEDULE")) {
                        $('#vehicle').prop('checked', true);
                     }
                  }

                  if (data.agentteltype) {
                     switch (data.agentteltype) {
                        case "Mobile":
                              $('#cell1').prop('checked', true);
                              break;
                        case "Home":
                              $('#home1').prop('checked', true);
                              break;
                        case "Work":
                        case "Office": // Office and Work both check #bus1
                              $('#bus1').prop('checked', true);
                              break;
                     }
                  }

                  if (data.agentteltypeo) {
                     switch (data.agentteltypeo) {
                        case "Mobile":
                              $('#cell2').prop('checked', true);
                              break;
                        case "Home":
                              $('#home2').prop('checked', true);
                              break;
                        case "Work":
                        case "Office": // Office and Work both check #bus2
                              $('#bus2').prop('checked', true);
                              break;
                     }
                  }

                  if (data.formsafety && Array.isArray(data.formsafety)) {

                     if (data.formsafety.indexOf("SAFETY MANUAL") !== -1) {
                        $('#manual').prop('checked', true);
                     }
                     if (data.formsafety.indexOf("SAFETY POSITION") !== -1) {
                        $('#position').prop('checked', true);
                     }
                     if (data.formsafety.indexOf("MONTHLY MEETINGS") !== -1) {
                        $('#monthly').prop('checked', true);
                     }
                     if (data.formsafety.indexOf("OSHA") !== -1) {
                        $('#osha').prop('checked', true);
                     }
                  }

                  if (data.policycoverage && Array.isArray(data.policycoverage)) {

                     if (data.policycoverage.indexOf("NON-PAYMENT") !== -1) {
                        $('#payment').prop('checked', true);
                     }
                     if (data.policycoverage.indexOf("NON-RENEWAL") !== -1) {
                        $('#renewal').prop('checked', true);
                     }
                     if (data.policycoverage.indexOf("AGENT NO LONGER REPRESENTS CARRIER") !== -1) {
                        $('#carrier').prop('checked', true);
                     }
                     if (data.policycoverage.indexOf("UNDERWRITING") !== -1) {
                        $('#underwriting').prop('checked', true);
                     }
                     if (data.policycoverage.indexOf("CONDITION CORRECTED") !== -1) {
                        $('#correct').prop('checked', true);
                     }
                  }

                  if (data.linbusiness && Array.isArray(data.linbusiness)) {

                     if (data.linbusiness.indexOf("BUSINESS AUTO") !== -1) {
                        $('#bauto').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("BOILER & MACHINERY") !== -1) {
                        $('#boiler').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("CYBER AND PRIVACY") !== -1) {
                        $('#cyber').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("YACHT") !== -1) {
                        $('#yacht').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("FIDUCIARY LIABILITY") !== -1) {
                        $('#fiduciary').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("BUSINESS OWNERS") !== -1) {
                        $('#businessowner').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("GARAGE AND DEALERS") !== -1) {
                        $('#garage').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("COMMERCIAL GENERAL LIABILITY") !== -1) {
                        $('#commercial').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("LIQUOR LIABILITY") !== -1) {
                        $('#liquor').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("COMMERCIAL INLAND MARINE") !== -1) {
                        $('#inland').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("MOTOR CARRIER") !== -1) {
                        $('#motor').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("COMMERCIAL PROPERTY") !== -1) {
                        $('#property').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("TRUCKERS") !== -1) {
                        $('#truckers').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("CRIME") !== -1) {
                        $('#crime').prop('checked', true);
                     }
                     if (data.linbusiness.indexOf("UMBRELLA") !== -1) {
                        $('#umbrella').prop('checked', true);
                     }
                  }

               $('#full_page_loader').hide();
         },
         error: function (xhr, status, error) {
            console.error("Error:", error);
         }
      });

   });
   $(document).ready(function(){
        $('.numericvalue').on('input', function() {
            this.value = this.value.replace(/\D/g, '');
        });
    });

    
   });
  </script>

  <script> 
   $(document).ready(function(){
   var formname = $('#form_name').val().trim(); 
   /* form 125 */
   if (formname === "COMMERCIAL INSURANCE APPLICATION") {
      $('#linesofbusine').show(); 
      $('#paymentplans').show(); 
      $('#interests').show(); 
      $('#fulltimeempls').show(); 
      $('#annualrevenues').show(); 
      $('#opentopublicas').show(); 
      $('#anyarealeasedtoothers').show(); 
      $('#losehistorys').show(); 
      $('#GENERALs').show(); 
      $('#parentcompanys').show(); 
      $('#subsidiarycompanys').show(); 
      $('#FORMALSAFETYs').show(); 
      $('#ANYEXPOSURETOFLAMMABLE').show(); 
      $('#LINEOFBUSINES').show(); 
      $('#POLICYORCOVERAGES').show(); 
      $('#anypastloss').show(); 
      $('#propertyinsurances').show(); 
      $('#OCCURDATES').show(); 
      $('#OCCURDATEFS').show(); 
      $('#OCCURDATEJS').show(); 
      $('#hasbusines').show(); 
      $('#anyforeignoperstton').show(); 
      $('#doesapplicants').show(); 
      $('#doesapplicantols').show(); 
      $('#doesapplicanto').show(); 
      $('#signatures').show(); 
      $('#appsignatures').show();  
      $('#coverage').hide();
      $('#limits').hide();
      $('#limitss').hide();
      $('#schedule').hide();
      $('#product').hide();
      $('#OCCURRENCES').hide();
      $('#MEDICALS').hide();
      $('#INTERESTS').hide();
      $('#ITEMS').hide();
      $('#generals').hide(); 
      $('#generals1').hide(); 
      $('#generals2').hide(); 
      $('#generals3').hide(); 
      $('#generals4').hide(); 
      $('#generals5').hide(); 
      $('#generals6').hide(); 
      $('#generals7').hide(); 
      $('#generals8').hide();  
      $('#generals9').hide();
      $('#generals10').hide();
      $('#generals11').hide();
      $('#generals12').hide();
      $('#generals13').hide();
      $('#generals14').hide();
      $('#generals15').hide();  
      $('#generals16').hide();
      $('#generals17').hide();
      $('#generals18').hide();
      $('#generals19').hide();
      $('#generals20').hide();
      $('#generals21').hide();
      $('#fulltimes').hide();
      $('#premise').hide();
      
      $('#premis').hide();
      $('#others').hide();
      $('#locationss').hide();
      $('#itemclas').hide();
      $('#locs').hide();
      $('#hazs').hide();
      $('#classifications').hide();
      $('#classcodes').hide();
      $('#premiumbas').hide();
      $('#exposures').hide();
      $('#terrs').hide(); 
      $('#premop').hide(); 
      $('#scproduct').hide(); 
      $('#sscproduct').hide(); 
      $('#spcproduct').hide(); 
      $('#adinformation').hide();
      $('#premisess').hide();
      $('#fbuildings').hide();
      $('#sbinsurances').hide();
      $('#famount').hide();
      $('#coinss').hide();
      $('#causelos').hide();
      $('#deds').hide();
      $('#fconditions').hide();
      $('#fbusiness').hide();
      $('#fcoverages').hide();
      $('#flimits').hide();
      $('#refrigs').hide();
      $('#sinkholes').hide();
      $('#fsides').hide(); 
      $('#fdistances').hide(); 
      $('#fnumbers').hide(); 
      $('#storie').hide(); 
      $('#fbuilts').hide();
      $('#fbldgs').hide();
      $('#froofs').hide(); 
      $('#fwinds').hide(); 
      $('#fprimarys').hide(); 
      $('#fsecondarys').hide(); 
      $('#frights').hide(); 
      $('#fdistancess').hide(); 
      $('#fburglars').hide(); 
      $('#fdates').hide(); 
      $('#falarms').hide();  
      $('#fgrades').hide();
      $('#fpremisess').hide();
      $('#fmanus').hide();
      $('#fsdranks').hide();
      $('#flocationss').hide();
      $('#fitemcs').hide();
      $('#fitdescrs').hide();  
      $('#fremarks').hide();
      $('#fremarks2').hide();
      
      $('#insurers').hide();
      $('#insurers2').hide();
      $('#insurers4').hide();
      $('#insurers6').hide();
      $('#insurers8').hide();
      $('#insurers10').hide();
      $('#insurers12').hide();
      $('#insurers14').hide();
      $('#insures16').hide();
      $('#insurers18').hide();
      $('#insurers20').hide();
      $('#insurers22').hide(); 
      $('#insurers24').hide();
      $('#insurers26').hide();
      $('#insurers28').hide();
      $('#insurers30').hide();

      $('#nameds').hide();
      $('#nameds2').hide();
      $('#nameds4').hide();
      $('#nameds6').hide();
      $('#nameds8').hide();
      $('#nameds10').hide();
      $('#nameds12').hide();
      $('#nameds14').hide();

      /* form 126 */
   } else if(formname === "COMMERCIAL GENERAL LIABILITY SECTION") {
      $('#coverage').show();
      $('#premis').hide();
      $('#limits').show();
      $('#schedule').show();
      $('#premisess').hide();
      $('#limitss').show();
      $('#product').show();
      $('#OCCURRENCES').show();
      $('#MEDICALS').show();
      $('#INTERESTS').show();
      $('#locs').show();
      $('#hazs').show();
      $('#classifications').show();
      $('#classcodes').show();
      $('#premiumbas').show();
      $('#exposures').show();
      $('#terrs').show(); 
      $('#premop').show(); 
      $('#scproduct').show(); 
      $('#sscproduct').show(); 
      $('#spcproduct').show();
      $('#ITEMS').show();
      $('#generals').show(); 
      $('#generals1').show(); 
      $('#generals2').show(); 
      $('#generals3').show(); 
      $('#generals4').show(); 
      $('#generals5').show(); 
      $('#generals6').show(); 
      $('#generals7').show(); 
      $('#generals8').show();  
      $('#generals9').show();
      $('#generals10').show();
      $('#generals11').show();
      $('#generals12').show();
      $('#generals13').show();
      $('#generals14').show();
      $('#generals15').show();  
      $('#generals16').show();
      $('#generals17').show();
      $('#generals18').show();
      $('#generals19').show();
      $('#generals20').show();
      $('#generals21').show();
      $('#fulltimes').show();
      $('#locationss').show();
      $('#itemclas').show();
      $('#premise').show();
      $('#others').show();

      $('#linesofbusine').hide(); 
      $('#paymentplans').hide();
      $('#interests').hide();
      $('#fulltimeempls').hide();
      $('#annualrevenues').hide();
      $('#opentopublicas').hide();
      $('#anyarealeasedtoothers').hide();
      $('#losehistorys').hide();
      $('#GENERALs').hide();
      $('#parentcompanys').hide();
      $('#subsidiarycompanys').hide();
      $('#FORMALSAFETYs').hide();
      $('#ANYEXPOSURETOFLAMMABLE').hide();
      $('#LINEOFBUSINES').hide();
      $('#POLICYORCOVERAGES').hide();
      $('#anypastloss').hide();
      $('#propertyinsurances').hide();
      $('#OCCURDATES').hide();
      $('#OCCURDATEFS').hide();
      $('#OCCURDATEJS').hide();
      $('#hasbusines').hide();
      $('#anyforeignoperstton').hide();
      $('#doesapplicants').hide();
      $('#doesapplicantols').hide();
      $('#doesapplicanto').hide();
      $('#signatures').hide();
      $('#appsignatures').hide();
      $('#adinformation').hide();
      $('#fbuildings').hide();
      $('#sbinsurances').hide();
      $('#famount').hide();
      $('#coinss').hide();
      $('#causelos').hide();
      $('#deds').hide();
      $('#fconditions').hide();
      $('#fbusiness').hide();
      $('#fcoverages').hide();
      $('#flimits').hide();
      $('#refrigs').hide();
      $('#sinkholes').hide();
      $('#fsides').hide(); 
      $('#fdistances').hide(); 
      $('#fnumbers').hide(); 
      $('#storie').hide(); 
      $('#fbuilts').hide();
      $('#fbldgs').hide();
      $('#froofs').hide(); 
      $('#fwinds').hide(); 
      $('#fprimarys').hide(); 
      $('#fsecondarys').hide(); 
      $('#frights').hide(); 
      $('#fdistancess').hide(); 
      $('#fburglars').hide(); 
      $('#fdates').hide(); 
      $('#falarms').hide();  
      $('#fgrades').hide();
      $('#fpremisess').hide();
      $('#fmanus').hide();
      $('#fsdranks').hide();
      $('#flocationss').hide();
      $('#fitemcs').hide();
      $('#fitdescrs').hide();  
      $('#fremarks').hide();
      $('#fremarks2').hide();

      $('#insurers').hide();
      $('#insurers2').hide();
      $('#insurers4').hide();
      $('#insurers6').hide();
      $('#insurers8').hide();
      $('#insurers10').hide();
      $('#insurers12').hide();
      $('#insurers14').hide();
      $('#insures16').hide();
      $('#insurers18').hide();
      $('#insurers20').hide();
      $('#insurers22').hide();
      $('#insurers24').hide();
      $('#insurers26').hide();
      $('#insurers28').hide();
      $('#insurers30').hide();

      $('#nameds').hide();
      $('#nameds2').hide();
      $('#nameds4').hide();
      $('#nameds6').hide();
      $('#nameds8').hide();
      $('#nameds10').hide();
      $('#nameds12').hide();
      $('#nameds14').hide();

      /* form 140 */
   }else if(formname === "PROPERTY SECTION") {
      $('#adinformation').show();
      $('#premise').show();
      $('#fbuildings').show();
      $('#premis').show();
      $('#premisess').show();
      $('#sbinsurances').show();
      $('#famount').show();
      $('#coinss').show();
      $('#causelos').show();
      $('#deds').show();
      $('#fconditions').show();
      $('#fbusiness').show();
      $('#fcoverages').show();
      $('#flimits').show();
      $('#refrigs').show();
      $('#sinkholes').show();
      $('#fsides').show(); 
      $('#fdistances').show(); 
      $('#fnumbers').show(); 
      $('#storie').show(); 
      $('#fbuilts').show();
      $('#fbldgs').show();
      $('#froofs').show(); 
      $('#fwinds').show(); 
      $('#fprimarys').show(); 
      $('#fsecondarys').show(); 
      $('#frights').show(); 
      $('#fdistancess').show(); 
      $('#fburglars').show(); 
      $('#fdates').show(); 
      $('#falarms').show();  
      $('#fgrades').show();
      $('#fpremisess').show();
      $('#fmanus').show();
      $('#fsdranks').show();
      $('#flocationss').show();
      $('#fitemcs').show();
      $('#fitdescrs').show();  
      $('#fremarks').show();
      $('#fremarks2').show();

      $('#linesofbusine').hide(); 
      $('#paymentplans').hide(); 
      $('#interests').hide(); 
      $('#fulltimeempls').hide(); 
      $('#annualrevenues').hide(); 
      $('#opentopublicas').hide(); 
      $('#anyarealeasedtoothers').hide(); 
      $('#losehistorys').hide(); 
      $('#GENERALs').hide(); 
      $('#parentcompanys').hide(); 
      $('#subsidiarycompanys').hide(); 
      $('#FORMALSAFETYs').hide(); 
      $('#ANYEXPOSURETOFLAMMABLE').hide(); 
      $('#LINEOFBUSINES').hide(); 
      $('#POLICYORCOVERAGES').hide(); 
      $('#anypastloss').hide(); 
      $('#propertyinsurances').hide(); 
      $('#OCCURDATES').hide(); 
      $('#OCCURDATEFS').hide(); 
      $('#OCCURDATEJS').hide(); 
      $('#hasbusines').hide(); 
      $('#anyforeignoperstton').hide(); 
      $('#doesapplicants').hide(); 
      $('#doesapplicantols').hide(); 
      $('#doesapplicanto').hide(); 
      $('#signatures').hide(); 
      $('#appsignatures').hide(); 

      $('#coverage').hide();
      $('#limits').hide();
      $('#schedule').hide();
      $('#limitss').hide();
      $('#product').hide();
      $('#OCCURRENCES').hide();
      $('#MEDICALS').hide();
      $('#INTERESTS').hide();
      $('#locs').hide();
      $('#hazs').hide();
      $('#classifications').hide();
      $('#classcodes').hide();
      $('#premiumbas').hide();
      $('#exposures').hide();
      $('#terrs').hide(); 
      $('#premop').hide(); 
      $('#scproduct').hide(); 
      $('#sscproduct').hide(); 
      $('#spcproduct').hide();
      $('#ITEMS').hide();
      $('#generals').hide(); 
      $('#generals1').hide(); 
      $('#generals2').hide(); 
      $('#generals3').hide(); 
      $('#generals4').hide(); 
      $('#generals5').hide(); 
      $('#generals6').hide(); 
      $('#generals7').hide(); 
      $('#generals8').hide();  
      $('#generals9').hide();
      $('#generals10').hide();
      $('#generals11').hide();
      $('#generals12').hide();
      $('#generals13').hide();
      $('#generals14').hide();
      $('#generals15').hide();  
      $('#generals16').hide();
      $('#generals17').hide();
      $('#generals18').hide();
      $('#generals19').hide();
      $('#generals20').hide();
      $('#generals21').hide();
      $('#fulltimes').hide();
      $('#locationss').hide();
      $('#itemclas').hide();
      $('#premise').hide();
      $('#others').hide();
      
      $('#insurers').hide();
      $('#insurers2').hide();
      $('#insurers4').hide();
      $('#insurers6').hide();
      $('#insurers8').hide();
      $('#insurers10').hide();
      $('#insurers12').hide();
      $('#insurers14').hide();
      $('#insures16').hide();
      $('#insurers18').hide();
      $('#insurers20').hide();
      $('#insurers22').hide(); 
      $('#insurers24').hide();
      $('#insurers26').hide();
      $('#insurers28').hide();
      $('#insurers30').hide();

      $('#nameds').hide();
      $('#nameds2').hide();
      $('#nameds4').hide();
      $('#nameds6').hide();
      $('#nameds8').hide();
      $('#nameds10').hide();
      $('#nameds12').hide();
      $('#nameds14').hide();
      
      /* form 25 */
   }else if(formname === "CERTIFICATE OF LIABILITY INSURANCE") {
      $('#insurers').show();
      $('#insurers2').show();
      $('#insurers4').show();
      $('#insurers6').show();
      $('#insurers8').show();
      $('#insurers10').show();
      $('#insurers12').show();
      $('#insurers14').show();
      $('#insures16').show();
      $('#insurers18').show();
      $('#insurers20').show();
      $('#insurers22').show();
      $('#insurers24').show();
      $('#insurers26').show();
      $('#insurers28').show();
      $('#insurers30').show();
      
      $('#nameds').hide();
      $('#nameds2').hide();
      $('#nameds4').hide();
      $('#nameds6').hide();
      $('#nameds8').hide();
      $('#nameds10').hide();
      $('#nameds12').hide();
      $('#nameds14').hide();
   
      $('#linesofbusine').hide(); 
      $('#paymentplans').hide(); 
      $('#interests').hide(); 
      $('#fulltimeempls').hide(); 
      $('#annualrevenues').hide(); 
      $('#opentopublicas').hide(); 
      $('#anyarealeasedtoothers').hide(); 
      $('#losehistorys').hide(); 
      $('#GENERALs').hide(); 
      $('#parentcompanys').hide(); 
      $('#subsidiarycompanys').hide(); 
      $('#FORMALSAFETYs').hide(); 
      $('#ANYEXPOSURETOFLAMMABLE').hide(); 
      $('#LINEOFBUSINES').hide(); 
      $('#POLICYORCOVERAGES').hide(); 
      $('#anypastloss').hide(); 
      $('#propertyinsurances').hide(); 
      $('#OCCURDATES').hide(); 
      $('#OCCURDATEFS').hide(); 
      $('#OCCURDATEJS').hide(); 
      $('#hasbusines').hide(); 
      $('#anyforeignoperstton').hide(); 
      $('#doesapplicants').hide(); 
      $('#doesapplicantols').hide(); 
      $('#doesapplicanto').hide(); 
      $('#signatures').hide(); 
      $('#appsignatures').hide(); 

      $('#coverage').hide();
      $('#limits').hide();
      $('#schedule').hide();
      $('#limitss').hide();
      $('#product').hide();
      $('#OCCURRENCES').hide();
      $('#MEDICALS').hide();
      $('#INTERESTS').hide();
      $('#locs').hide();
      $('#hazs').hide();
      $('#classifications').hide();
      $('#classcodes').hide();
      $('#premiumbas').hide();
      $('#exposures').hide();
      $('#terrs').hide(); 
      $('#premop').hide(); 
      $('#scproduct').hide(); 
      $('#sscproduct').hide(); 
      $('#spcproduct').hide();
      $('#ITEMS').hide();
      $('#generals').hide(); 
      $('#generals1').hide(); 
      $('#generals2').hide(); 
      $('#generals3').hide(); 
      $('#generals4').hide(); 
      $('#generals5').hide(); 
      $('#generals6').hide(); 
      $('#generals7').hide(); 
      $('#generals8').hide();  
      $('#generals9').hide();
      $('#generals10').hide();
      $('#generals11').hide();
      $('#generals12').hide();
      $('#generals13').hide();
      $('#generals14').hide();
      $('#generals15').hide();  
      $('#generals16').hide();
      $('#generals17').hide();
      $('#generals18').hide();
      $('#generals19').hide();
      $('#generals20').hide();
      $('#generals21').hide();
      $('#fulltimes').hide();
      $('#locationss').hide();
      $('#itemclas').hide();
      $('#premise').hide();
      $('#others').hide();

      /* form 37 */
   }else if(formname === "STATEMENT OF NO LOSS") {
      $('#insurers').hide();
      $('#insurers2').hide();
      $('#insurers4').hide();
      $('#insurers6').hide();
      $('#insurers8').hide();
      $('#insurers10').hide();
      $('#insurers12').hide();
      $('#insurers14').hide();
      $('#insures16').hide();
      $('#insurers18').hide();
      $('#insurers20').hide();
      $('#insurers22').hide();
      $('#insurers24').hide();
      $('#insurers26').hide();
      $('#insurers28').hide();
      $('#insurers30').hide();

      $('#nameds').show();
      $('#nameds2').show();
      $('#nameds4').show();
      $('#nameds6').show();
      $('#nameds8').show();
      $('#nameds10').show();
      $('#nameds12').show();
      $('#nameds14').show();
   
      $('#linesofbusine').hide(); 
      $('#paymentplans').hide(); 
      $('#interests').hide(); 
      $('#fulltimeempls').hide(); 
      $('#annualrevenues').hide(); 
      $('#opentopublicas').hide(); 
      $('#anyarealeasedtoothers').hide(); 
      $('#losehistorys').hide(); 
      $('#GENERALs').hide(); 
      $('#parentcompanys').hide(); 
      $('#subsidiarycompanys').hide(); 
      $('#FORMALSAFETYs').hide(); 
      $('#ANYEXPOSURETOFLAMMABLE').hide(); 
      $('#LINEOFBUSINES').hide(); 
      $('#POLICYORCOVERAGES').hide(); 
      $('#anypastloss').hide(); 
      $('#propertyinsurances').hide(); 
      $('#OCCURDATES').hide(); 
      $('#OCCURDATEFS').hide(); 
      $('#OCCURDATEJS').hide(); 
      $('#hasbusines').hide(); 
      $('#anyforeignoperstton').hide(); 
      $('#doesapplicants').hide(); 
      $('#doesapplicantols').hide(); 
      $('#doesapplicanto').hide(); 
      $('#signatures').hide(); 
      $('#appsignatures').hide(); 

      $('#coverage').hide();
      $('#limits').hide();
      $('#schedule').hide();
      $('#limitss').hide();
      $('#product').hide();
      $('#OCCURRENCES').hide();
      $('#MEDICALS').hide();
      $('#INTERESTS').hide();
      $('#locs').hide();
      $('#hazs').hide();
      $('#classifications').hide();
      $('#classcodes').hide();
      $('#premiumbas').hide();
      $('#exposures').hide();
      $('#terrs').hide(); 
      $('#premop').hide(); 
      $('#scproduct').hide(); 
      $('#sscproduct').hide(); 
      $('#spcproduct').hide();
      $('#ITEMS').hide();
      $('#generals').hide(); 
      $('#generals1').hide(); 
      $('#generals2').hide(); 
      $('#generals3').hide(); 
      $('#generals4').hide(); 
      $('#generals5').hide(); 
      $('#generals6').hide(); 
      $('#generals7').hide(); 
      $('#generals8').hide();  
      $('#generals9').hide();
      $('#generals10').hide();
      $('#generals11').hide();
      $('#generals12').hide();
      $('#generals13').hide();
      $('#generals14').hide();
      $('#generals15').hide();  
      $('#generals16').hide();
      $('#generals17').hide();
      $('#generals18').hide();
      $('#generals19').hide();
      $('#generals20').hide();
      $('#generals21').hide();
      $('#fulltimes').hide();
      $('#locationss').hide();
      $('#itemclas').hide();
      $('#premise').hide();
      $('#others').hide();
   }
   else {
      $('#nameds').hide();
      $('#nameds2').hide();
      $('#nameds4').hide();
      $('#nameds6').hide();
      $('#nameds8').hide();
      $('#nameds10').hide();
      $('#nameds12').hide();
      $('#nameds14').hide();
      $('#coverage').hide();
      $('#limits').hide();
      $('#limitss').hide();
      $('#schedule').hide();
      $('#product').hide();
      $('#OCCURRENCES').hide();
      $('#premisess').hide();
      $('#MEDICALS').hide();
      $('#locs').hide();
      $('#hazs').hide();
      $('#classifications').hide();
      $('#classcodes').hide();
      $('#premiumbas').hide();
      $('#exposures').hide();
      $('#terrs').hide(); 
      $('#premop').hide(); 
      $('#scproduct').hide(); 
      $('#sscproduct').hide(); 
      $('#spcproduct').hide();
      $('#INTERESTS').hide();
      $('#ITEMS').hide();
      $('#generals').hide(); 
      $('#generals1').hide(); 
      $('#generals2').hide(); 
      $('#generals3').hide(); 
      $('#generals4').hide(); 
      $('#generals5').hide(); 
      $('#generals6').hide(); 
      $('#generals7').hide(); 
      $('#generals8').hide();  
      $('#generals9').hide();
      $('#generals10').hide();
      $('#generals11').hide();
      $('#generals12').hide();
      $('#generals13').hide();
      $('#generals14').hide();
      $('#generals15').hide();  
      $('#generals16').hide();
      $('#generals17').hide();
      $('#generals18').hide();
      $('#generals19').hide();
      $('#generals20').hide();
      $('#generals21').hide();
      $('#fulltimes').hide();
      $('#premise').hide();
      $('#others').hide();
      $('#linesofbusine').hide(); 
      $('#paymentplans').hide();
      $('#interests').hide();
      $('#fulltimeempls').hide();
      $('#annualrevenues').hide();
      $('#opentopublicas').hide();
      $('#anyarealeasedtoothers').hide();
      $('#losehistorys').hide();
      $('#GENERALs').hide();
      $('#parentcompanys').hide();
      $('#subsidiarycompanys').hide();
      $('#FORMALSAFETYs').hide();
      $('#ANYEXPOSURETOFLAMMABLE').hide();
      $('#LINEOFBUSINES').hide();
      $('#POLICYORCOVERAGES').hide();
      $('#anypastloss').hide();
      $('#propertyinsurances').hide();
      $('#OCCURDATES').hide();
      $('#OCCURDATEFS').hide();
      $('#OCCURDATEJS').hide();
      $('#hasbusines').hide();
      $('#anyforeignoperstton').hide();
      $('#doesapplicants').hide();
      $('#doesapplicantols').hide();
      $('#doesapplicanto').hide();
      $('#signatures').hide();
      $('#appsignatures').hide();
      $('#locationss').hide();
      $('#itemclas').hide();
      $('#adinformation').hide();
      $('#premise').hide();
      $('#fbuildings').hide();
      $('#sbinsurances').hide();
      $('#famount').hide();
      $('#coinss').hide();
      $('#causelos').hide();
      $('#deds').hide();
      $('#fconditions').hide();
      $('#fbusiness').hide();
      $('#fcoverages').hide();
      $('#flimits').hide();
      $('#refrigs').hide();
      $('#sinkholes').hide();
      $('#fsides').hide(); 
      $('#fdistances').hide(); 
      $('#fnumbers').hide(); 
      $('#storie').hide(); 
      $('#fbuilts').hide();
      $('#fbldgs').hide();
      $('#froofs').hide(); 
      $('#fwinds').hide(); 
      $('#fprimarys').hide(); 
      $('#fsecondarys').hide(); 
      $('#frights').hide(); 
      $('#fdistancess').hide(); 
      $('#fburglars').hide(); 
      $('#fdates').hide(); 
      $('#falarms').hide();  
      $('#fgrades').hide();
      $('#fpremisess').hide();
      $('#fmanus').hide();
      $('#fsdranks').hide();
      $('#flocationss').hide();
      $('#fitemcs').hide();
      $('#fitdescrs').hide();  
      $('#fremarks').hide();
      $('#fremarks2').hide();
      $('#premis').hide();
      $('#insurers').hide();
      $('#insurers2').hide();
      $('#insurers4').hide();
      $('#insurers6').hide();
      $('#insurers8').hide();
      $('#insurers10').hide();
      $('#insurers12').hide();
      $('#insurers14').hide();
      $('#insures16').hide();
      $('#insurers18').hide();
      $('#insurers20').hide();
      $('#insurers22').hide();
      $('#insurers24').hide();
      $('#insurers26').hide();
      $('#insurers28').hide();
      $('#insurers30').hide();
      }
   });

   $('#type_of_industry_bond').on('change', function(e) {
var typebond = $('#type_of_industry_bond').val();
   $.ajax({
         url: "{{ route('get.insurancecompany') }}",
         method: "get",
         data: { typebond: typebond },
         success: function(response) {
         console.log(response);

         $('#companylist').empty().append('<option value="">Select</option>');

         // Loop through each item
         $.each(response.company, function(index, item) {
            if ($('#companylist option[value="' + item.insurance_id + '"]').length === 0) {
               $('#companylist').append(
                  '<option value="' + item.insurance_id + '">' + item.company_name + '</option>'
               );
            }
         });
            
         },
         error: function(xhr, status, error) {
            console.error("AJAX Error: " + status + error);
         }
   });
});
$('#companylist').on('change', function(e) {
    var companylist = $(this).val();

    $.ajax({
        url: "{{ route('get.companyform') }}",
        method: "get",
        data: { companylist: companylist },
        success: function(response) {
            console.log(response);

            $('.bondforms').empty();
            $('#form-description-display').empty();

            const descriptionMap = {}; // className → description

            $.each(response, function(index, form) {
                // Use form.name or fallback if formno is null
                const formLabel = form.formno || 'No Code';
                const safeClass = formLabel
                    .replace(/\s+/g, '-')           // spaces to dashes
                    .replace(/[^a-zA-Z0-9-_]/g, ''); // remove unsafe chars

                // Store description in map
                descriptionMap[safeClass] = form.description || 'No description available.';

                const html = `
                    <span 
                        class="${safeClass} form-clickable form-tabing" 
                        data-formkey="${safeClass}" style="cursor:pointer; display:inline-block;">
                        ${formLabel}
                    </span>
                `;

                $('.bondforms').append(html);
                $('.bdhinfo').show();
            });

        },
        error: function(xhr, status, error) {
            console.error("AJAX Error: " + status + error);
        }
    });
});
$('.companylist').on('change', function () {
    runAjax(); 
});

$('#bankaddress').on('input', function () {
    runAjaxother();
});
$('#contactphone').on('input', function () {
    runAjaxother();
});
$('#creditline').on('input', function () {
    runAjaxother();
});
$('#nameowner').on('input', function () {
    runAjaxother();
});
$('#addressowner').on('input', function () {
    runAjaxother();
});
$('#zipowner').on('input', function () {
    runAjaxother();
});
$('#expindustry').on('input', function () {
    runAjaxother();
});

$('#finname').on('input', function () {
    runAjaxother();
});
$('#findate').on('input', function () {
    runAjaxother();
});
$('#cashonhand').on('input', function () {
    runAjaxother();
});
$('#accpay').on('input', function () {
    runAjaxother();
});
$('#saveacc').on('input', function () {
    runAjaxother();
});
$('#notepay').on('input', function () {
    runAjaxother();
});
$('#iraacc').on('input', function () {
    runAjaxother();
});
$('#notepayother').on('input', function () {
    runAjaxother();
});
$('#receivable').on('input', function () {
    runAjaxother();
});
$('#insacc').on('input', function () {
    runAjaxother();
});
$('#lifeins').on('input', function () {
    runAjaxother();
});
$('#loanlife').on('input', function () {
    runAjaxother();
});
$('#stcbnd').on('input', function () {
    runAjaxother();
});
$('#untax').on('input', function () {
    runAjaxother();
});
$('#homestd').on('input', function () {
    runAjaxother();
});
$('#morstd').on('input', function () {
    runAjaxother();
});
$('#invmnt').on('input', function () {
    runAjaxother();
});
$('#mrgivst').on('input', function () {
    runAjaxother();
});
$('#autosss').on('input', function () {
    runAjaxother();
});
$('#olibts').on('input', function () {
    runAjaxother();
});
$('#opp').on('input', function () {
    runAjaxother();
});
$('#tl').on('input', function () {
    runAjaxother();
});
$('#oa').on('input', function () {
    runAjaxother();
});
$('#nw').on('input', function () {
    runAjaxother();
});

function runAjax() {

   var companylist = $('#companylist').val();
   var Obligeename = $('#Obligee_name').val();
   var effectivedate = $('#effective_date_bond').val();
   var typeofbond = $('#typeofbond_info').val();
   var amount = $('#state_int_hour_initial').val();
   var address = $('.addresses').val();
   var city = $('#bligee_city').val();
   var state = $('#bligee_state').val();
   var zip = $('#bligee_zip').val();
   var applicantname = $('#company_name').val();
   var maddress = $('#cont_address').val();
   var mcity = $('#cont_city').val();
   var mstate = $('#cont_state').val();
   var mzip = $('#cont_zip').val();
   var mcounty = $('#countries_states1').val();
   var mphone = $('#cont_telephone_number1').val();
   var mfax = $('#cont_fax').val();
   var explanation = $('#info_yearwith').val();
   var bondform = $('input[name="sameasbusiness"]:checked').val();
   var businessdate = $('#data_business_date1').val();
   var businesstype = $('input[name="businesstype[]"]:checked').map(function () {
         return this.value;
      }).get();
   var outstanding = $('input[name="outstanding"]:checked').val();
   var lawsuits = $('input[name="lawsuits_or_judgments"]:checked').val();
   var bankruptcy = $('input[name="business_or_declared"]:checked').val();
   var canceled = $('input[name="license_or_bond_cancelled"]:checked').val();
   
   var bankname = $('#bankname').val();
   var bankaddress = $('#bankaddress').val();
   var bankcontact = $('#bankcontact').val();
   var contactphone = $('#contactphone').val();
   var yearwithbank = $('#yearwithbank').val();
   var creditline = $('#creditline').val();
   var priorsurety = $('input[name="priorsurety"]:checked').val();

   var nameowner = $('#nameowner').val();
   var ssnowner = $('#ssnowner').val();
   var emailowner = $('#emailowner').val();
   var dobowner = $('#dobowner').val();
   var ownrent = $('input[name="ownrent"]:checked').val();
   var addressowner = $('#addressowner').val();
   var cityowner = $('#cityowner').val();
   var stateowner = $('#stateowner').val();
   var zipowner = $('#zipowner').val();
   var phoneowner = $('#phoneowner').val();
   var spouseowner = $('#spouseowner').val();
   var networth = $('#networth').val();
   var ownership = $('#ownership').val();
   var expindustry = $('#expindustry').val();

   var finname = $('#finname').val();
   var findate = $('#findate').val();
   var cashonhand = $('#cashonhand').val();
   var accpay = $('#accpay').val();
   var saveacc = $('#saveacc').val();
   var notepay = $('#notepay').val();
   var iraacc = $('#iraacc').val();
   var notepayother = $('#notepayother').val();
   var receivable = $('#receivable').val();
   var insacc = $('#insacc').val();
   var lifeins = $('#lifeins').val();
   var loanlife = $('#loanlife').val();
   var stcbnd = $('#stcbnd').val();
   var untax = $('#untax').val();
   var homestd = $('#homestd').val();
   var morstd = $('#morstd').val();
   var invmnt = $('#invmnt').val();
   var mrgivst = $('#mrgivst').val();
   var autosss = $('#autosss').val();
   var olibts = $('#olibts').val();
   var opp = $('#opp').val();
   var tl = $('#tl').val();
   var oa = $('#oa').val();
   var nw = $('#nw').val();

   if(companylist != ""){
      $('#full_page_loader').show();

   $.ajax({
      url: '{!! URL::to("getbonddata") !!}', // Laravel route
      type: 'POST',
      data: {
         companylist: companylist,
         Obligeename: Obligeename,
         effectivedate: effectivedate,
         typeofbond: typeofbond,
         amount: amount,
         address: address,
         city: city,
         state: state,
         zip: zip,
         applicantname: applicantname,
         maddress: maddress,
         mcity: mcity,
         mstate: mstate,
         mzip: mzip,
         mcounty: mcounty,
         mphone: mphone,
         mfax: mfax,
         explanation: explanation,
         businessdate: businessdate,
         businesstype: businesstype,
         outstanding: outstanding,
         lawsuits: lawsuits,
         bankruptcy: bankruptcy,
         canceled: canceled,
         bondform: bondform,
         bankname: bankname,
         bankaddress: bankaddress,
         bankcontact: bankcontact,
         contactphone: contactphone,
         yearwithbank: yearwithbank,
         creditline: creditline,
         priorsurety: priorsurety,
         nameowner: nameowner,
         ssnowner: ssnowner,
         emailowner: emailowner,
         dobowner: dobowner,
         ownrent: ownrent,
         addressowner: addressowner,
         cityowner: cityowner,
         stateowner: stateowner,
         zipowner: zipowner,
         phoneowner: phoneowner,
         spouseowner: spouseowner,
         networth: networth,
         ownership: ownership,
         expindustry: expindustry,
         finname: finname,
         findate: findate,
         cashonhand: cashonhand,
         accpay: accpay,
         saveacc: saveacc,
         notepay: notepay,
         iraacc: iraacc,
         notepayother: notepayother,
         receivable: receivable,
         insacc: insacc,
         lifeins: lifeins,
         loanlife: loanlife,
         stcbnd: stcbnd,
         untax: untax,
         homestd: homestd,
         morstd: morstd,
         invmnt: invmnt,
         mrgivst: mrgivst,
         autosss: autosss,
         olibts: olibts,
         opp: opp,
         tl: tl,
         oa: oa,
         nw: nw,
         
         
      },
      headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Laravel CSRF protection
      },
      success: function (data) {
      
         if (data.doctype == 'content') {

          $(document).on('click', '.' + data.formno + '.form-clickable', function () {
            $('#form-description-display').empty();

               $('#form-description-display').append('<div>' + data.file + '</div>');
              

            if (data.bondform && data.bondform !== null) {
               if (data.bondform == "1") {
                  $('#ownbondyes').prop('checked', true);
                  $('#ownbondno').prop('checked', false);
               } else if (data.bondform == "2") {
                  $('#ownbondyes').prop('checked', false);
                  $('#ownbondno').prop('checked', true);
               }
            }
            
            if (Array.isArray(data.businesstype)) {

               data.businesstype.forEach(function(type) {
                  if (type == "1") {
                        $('#individuals').prop('checked', true);
                  } else if (type == "2") {
                        $('#partnerships').prop('checked', true);
                  } else if (type == "3") {
                        $('#corporations').prop('checked', true);
                  } else if (type == "4") {
                        $('#scorps').prop('checked', true);
                  } else if (type == "5") {
                        $('#llps').prop('checked', true);
                  }
               });
            }


            if (data.outstanding && data.outstanding !== null) {
               if (data.outstanding == "1") {
                  $('#collectionyes').prop('checked', true);
                  $('#collectionno').prop('checked', false);
               } else if (data.outstanding == "2") {
                  $('#collectionyes').prop('checked', false);
                  $('#collectionno').prop('checked', true);
               }
            }

            if (data.lawsuits && data.lawsuits !== null) {
               if (data.lawsuits == "1") {
                  $('#lawsuitsyes').prop('checked', true);
                  $('#lawsuitsno').prop('checked', false);
               } else if (data.lawsuits == "2") {
                  $('#lawsuitsyes').prop('checked', false);
                  $('#lawsuitsno').prop('checked', true);
               }
            }

            if (data.bankruptcy && data.bankruptcy !== null) {
               if (data.bankruptcy == "1") {
                  $('#bankruptcyyes').prop('checked', true);
                  $('#bankruptcyno').prop('checked', false);
               } else if (data.bankruptcy == "2") {
                  $('#bankruptcyyes').prop('checked', false);
                  $('#bankruptcyno').prop('checked', true);
               }
            }

            if (data.canceled && data.canceled !== null) {
               if (data.canceled == "1") {
                  $('#deniedyes').prop('checked', true);
                  $('#deniedno').prop('checked', false);
               } else if (data.canceled == "2") {
                  $('#deniedyes').prop('checked', false);
                  $('#deniedno').prop('checked', true);
               }
            }

            if(data.bankcontactname && data.bankcontactname !== null) {
               $('#bankcontactname').val(data.bankcontactname);
            }
            if(data.bankname && data.bankname !== null) {
               $('#namebank').val(data.bankname);
            }
            if(data.bankaddress && data.bankaddress !== null) {
               $('#addressbank').val(data.bankaddress);
            }
            if(data.contactphone && data.contactphone !== null) {
               $('#bankphone').val(data.contactphone);
            }
            if(data.yearwithbank && data.yearwithbank !== null) {
               $('#yearswithbank').val(data.yearwithbank);
            }
            if(data.creditline && data.creditline !== null) {
               $('#bankcreditline').val(data.creditline);
            }

            if (data.priorsurety && data.priorsurety !== null) {
               if (data.priorsurety == "1") {
                  $('#prioryes').prop('checked', true);
                  $('#priorno').prop('checked', false);
               } else if (data.priorsurety == "2") {
                  $('#prioryes').prop('checked', false);
                  $('#priorno').prop('checked', true);
               }
            }

            
            if(data.nameowner && data.nameowner !== null) {
               $('#ownername').val(data.nameowner);
            }
            if(data.ssnowner && data.ssnowner !== null) {
               $('#ownerssn').val(data.ssnowner);
            }
            if(data.emailowner && data.emailowner !== null) {
               $('#owneremail').val(data.emailowner);
            }
            if(data.dobowner && data.dobowner !== null) {
               $('#ownerdob').val(data.dobowner);
            }
            if(data.addressowner && data.addressowner !== null) {
               $('#owneraddress').val(data.addressowner);
            }
            if(data.cityowner && data.cityowner !== null) {
               $('#ownercity').val(data.cityowner);
            }
            if(data.stateowner && data.stateowner !== null) {
               $('#ownerstate').val(data.stateowner);
            }
            if(data.zipowner && data.zipowner !== null) {
               $('#ownerzip').val(data.zipowner);
            }
            if(data.phoneowner && data.phoneowner !== null) {
               $('#ownerphone').val(data.phoneowner);
            }
            if(data.spouseowner && data.spouseowner !== null) {
               $('#ownerspouse').val(data.spouseowner);
            }
            if(data.networth && data.networth !== null) {
               $('#ownernetworth').val(data.networth);
            }
            if(data.ownership && data.ownership !== null) {
               $('#bownership').val(data.ownership);
            }
            if(data.expindustry && data.expindustry !== null) {
               $('#industryexp').val(data.expindustry);
            }

            if (data.ownrent && data.ownrent !== null) {
               if (data.ownrent == "1") {
                  $('#ownerown').prop('checked', true);
                  $('#ownerrent').prop('checked', false);
               } else if (data.ownrent == "2") {
                  $('#ownerown').prop('checked', false);
                  $('#ownerrent').prop('checked', true);
               }
            }

            if(data.finname && data.finname !== null) {
               $('#namefin').val(data.finname);
            }
            if(data.findate && data.findate !== null) {
               $('#satdate').val(data.findate);
            }
            if(data.saveacc && data.saveacc !== null) {
               $('#accsav').val(data.saveacc);
            }
            if(data.notepay && data.notepay !== null) {
               $('#paynote').val(data.notepay);
            }
            if(data.iraacc && data.iraacc !== null) {
               $('#accira').val(data.iraacc);
            }
            if(data.notepayother && data.notepayother !== null) {
               $('#othernote').val(data.notepayother);
            }
            if(data.receivable && data.receivable !== null) {
               $('#accnote').val(data.receivable);
            }
            if(data.insacc && data.insacc !== null) {
               $('#accins').val(data.insacc);
            }
            if(data.lifeins && data.lifeins !== null) {
               $('#inslife').val(data.lifeins);
            }
            if(data.loanlife && data.loanlife !== null) {
               $('#lli').val(data.loanlife);
            }
            if(data.stcbnd && data.stcbnd !== null) {
               $('#sbond').val(data.stcbnd);
            }
            if(data.untax && data.untax !== null) {
               $('#taxunp').val(data.untax);
            }
            if(data.homestd && data.homestd !== null) {
               $('#reh').val(data.homestd);
            }
            if(data.morstd && data.morstd !== null) {
               $('#moh').val(data.morstd);
            }
            if(data.invmnt && data.invmnt !== null) {
               $('#rei').val(data.invmnt);
            }
            if(data.mrgivst && data.mrgivst !== null) {
               $('#mori').val(data.mrgivst);
            }
            if(data.autosss && data.autosss !== null) {
               $('#atoyota').val(data.autosss);
            }
            if(data.olibts && data.olibts !== null) {
               $('#old').val(data.olibts);
            }
            if(data.opp && data.opp !== null) {
               $('#perpro').val(data.opp);
            }
            if(data.tl && data.tl !== null) {
               $('#tlia').val(data.tl);
            }
            if(data.oa && data.oa !== null) {
               $('#dao').val(data.oa);
            }
            if(data.nw && data.nw !== null) {
               $('#awn').val(data.nw);
            }

          });

         }

         else {

         }

      $('#full_page_loader').hide();
      },
      error: function (xhr, status, error) {
         console.error("Error:", error);
      }
   });
   }

}

function runAjaxother() {

   var companylist = $('#companylist').val();
   var Obligeename = $('#Obligee_name').val();
   var effectivedate = $('#effective_date_bond').val();
   var typeofbond = $('#typeofbond_info').val();
   var amount = $('#state_int_hour_initial').val();
   var address = $('.addresses').val();
   var city = $('#bligee_city').val();
   var state = $('#bligee_state').val();
   var zip = $('#bligee_zip').val();
   var applicantname = $('#company_name').val();
   var maddress = $('#cont_address').val();
   var mcity = $('#cont_city').val();
   var mstate = $('#cont_state').val();
   var mzip = $('#cont_zip').val();
   var mcounty = $('#countries_states1').val();
   var mphone = $('#cont_telephone_number1').val();
   var mfax = $('#cont_fax').val();
   var explanation = $('#info_yearwith').val();
   var bondform = $('input[name="sameasbusiness"]:checked').val();
   var businessdate = $('#data_business_date1').val();
   var businesstype = $('input[name="businesstype[]"]:checked').map(function () {
         return this.value;
      }).get();
   var outstanding = $('input[name="outstanding"]:checked').val();
   var lawsuits = $('input[name="lawsuits_or_judgments"]:checked').val();
   var bankruptcy = $('input[name="business_or_declared"]:checked').val();
   var canceled = $('input[name="license_or_bond_cancelled"]:checked').val();
   
   var bankname = $('#bankname').val();
   var bankaddress = $('#bankaddress').val();
   var bankcontact = $('#bankcontact').val();
   var contactphone = $('#contactphone').val();
   var yearwithbank = $('#yearwithbank').val();
   var creditline = $('#creditline').val();
   var priorsurety = $('input[name="priorsurety"]:checked').val();

   var nameowner = $('#nameowner').val();
   var ssnowner = $('#ssnowner').val();
   var emailowner = $('#emailowner').val();
   var dobowner = $('#dobowner').val();
   var ownrent = $('input[name="ownrent"]:checked').val();
   var addressowner = $('#addressowner').val();
   var cityowner = $('#cityowner').val();
   var stateowner = $('#stateowner').val();
   var zipowner = $('#zipowner').val();
   var phoneowner = $('#phoneowner').val();
   var spouseowner = $('#spouseowner').val();
   var networth = $('#networth').val();
   var ownership = $('#ownership').val();
   var expindustry = $('#expindustry').val();

   var finname = $('#finname').val();
   var findate = $('#findate').val();
   var cashonhand = $('#cashonhand').val();
   var accpay = $('#accpay').val();
   var saveacc = $('#saveacc').val();
   var notepay = $('#notepay').val();
   var iraacc = $('#iraacc').val();
   var notepayother = $('#notepayother').val();
   var receivable = $('#receivable').val();
   var insacc = $('#insacc').val();
   var lifeins = $('#lifeins').val();
   var loanlife = $('#loanlife').val();
   var stcbnd = $('#stcbnd').val();
   var untax = $('#untax').val();
   var homestd = $('#homestd').val();
   var morstd = $('#morstd').val();
   var invmnt = $('#invmnt').val();
   var mrgivst = $('#mrgivst').val();
   var autosss = $('#autosss').val();
   var olibts = $('#olibts').val();
   var opp = $('#opp').val();
   var tl = $('#tl').val();
   var oa = $('#oa').val();
   var nw = $('#nw').val();

   if(companylist != ""){
      $('#full_page_loader').show();

   $.ajax({
      url: '{!! URL::to("getbonddata") !!}', // Laravel route
      type: 'POST',
      data: {
         companylist: companylist,
         Obligeename: Obligeename,
         effectivedate: effectivedate,
         typeofbond: typeofbond,
         amount: amount,
         address: address,
         city: city,
         state: state,
         zip: zip,
         applicantname: applicantname,
         maddress: maddress,
         mcity: mcity,
         mstate: mstate,
         mzip: mzip,
         mcounty: mcounty,
         mphone: mphone,
         mfax: mfax,
         explanation: explanation,
         businessdate: businessdate,
         businesstype: businesstype,
         outstanding: outstanding,
         lawsuits: lawsuits,
         bankruptcy: bankruptcy,
         canceled: canceled,
         bondform: bondform,
         bankname: bankname,
         bankaddress: bankaddress,
         bankcontact: bankcontact,
         contactphone: contactphone,
         yearwithbank: yearwithbank,
         creditline: creditline,
         priorsurety: priorsurety,
         nameowner: nameowner,
         ssnowner: ssnowner,
         emailowner: emailowner,
         dobowner: dobowner,
         ownrent: ownrent,
         addressowner: addressowner,
         cityowner: cityowner,
         stateowner: stateowner,
         zipowner: zipowner,
         phoneowner: phoneowner,
         spouseowner: spouseowner,
         networth: networth,
         ownership: ownership,
         expindustry: expindustry,
         finname: finname,
         findate: findate,
         cashonhand: cashonhand,
         accpay: accpay,
         saveacc: saveacc,
         notepay: notepay,
         iraacc: iraacc,
         notepayother: notepayother,
         receivable: receivable,
         insacc: insacc,
         lifeins: lifeins,
         loanlife: loanlife,
         stcbnd: stcbnd,
         untax: untax,
         homestd: homestd,
         morstd: morstd,
         invmnt: invmnt,
         mrgivst: mrgivst,
         autosss: autosss,
         olibts: olibts,
         opp: opp,
         tl: tl,
         oa: oa,
         nw: nw,
         
         
      },
      headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Laravel CSRF protection
      },
      success: function (data) {
      
         if (data.doctype == 'content') {

            $('#form-description-display').empty();

            $('#form-description-display').append('<div>' + data.file + '</div>');

            if (data.bondform && data.bondform !== null) {
               if (data.bondform == "1") {
                  $('#ownbondyes').prop('checked', true);
                  $('#ownbondno').prop('checked', false);
               } else if (data.bondform == "2") {
                  $('#ownbondyes').prop('checked', false);
                  $('#ownbondno').prop('checked', true);
               }
            }
            
            if (Array.isArray(data.businesstype)) {

               data.businesstype.forEach(function(type) {
                  if (type == "1") {
                        $('#individuals').prop('checked', true);
                  } else if (type == "2") {
                        $('#partnerships').prop('checked', true);
                  } else if (type == "3") {
                        $('#corporations').prop('checked', true);
                  } else if (type == "4") {
                        $('#scorps').prop('checked', true);
                  } else if (type == "5") {
                        $('#llps').prop('checked', true);
                  }
               });
            }


            if (data.outstanding && data.outstanding !== null) {
               if (data.outstanding == "1") {
                  $('#collectionyes').prop('checked', true);
                  $('#collectionno').prop('checked', false);
               } else if (data.outstanding == "2") {
                  $('#collectionyes').prop('checked', false);
                  $('#collectionno').prop('checked', true);
               }
            }

            if (data.lawsuits && data.lawsuits !== null) {
               if (data.lawsuits == "1") {
                  $('#lawsuitsyes').prop('checked', true);
                  $('#lawsuitsno').prop('checked', false);
               } else if (data.lawsuits == "2") {
                  $('#lawsuitsyes').prop('checked', false);
                  $('#lawsuitsno').prop('checked', true);
               }
            }

            if (data.bankruptcy && data.bankruptcy !== null) {
               if (data.bankruptcy == "1") {
                  $('#bankruptcyyes').prop('checked', true);
                  $('#bankruptcyno').prop('checked', false);
               } else if (data.bankruptcy == "2") {
                  $('#bankruptcyyes').prop('checked', false);
                  $('#bankruptcyno').prop('checked', true);
               }
            }

            if (data.canceled && data.canceled !== null) {
               if (data.canceled == "1") {
                  $('#deniedyes').prop('checked', true);
                  $('#deniedno').prop('checked', false);
               } else if (data.canceled == "2") {
                  $('#deniedyes').prop('checked', false);
                  $('#deniedno').prop('checked', true);
               }
            }

            if(data.bankcontactname && data.bankcontactname !== null) {
               $('#bankcontactname').val(data.bankcontactname);
            }
            if(data.bankname && data.bankname !== null) {
               $('#namebank').val(data.bankname);
            }
            if(data.bankaddress && data.bankaddress !== null) {
               $('#addressbank').val(data.bankaddress);
            }
            if(data.contactphone && data.contactphone !== null) {
               $('#bankphone').val(data.contactphone);
            }
            if(data.yearwithbank && data.yearwithbank !== null) {
               $('#yearswithbank').val(data.yearwithbank);
            }
            if(data.creditline && data.creditline !== null) {
               $('#bankcreditline').val(data.creditline);
            }

            if (data.priorsurety && data.priorsurety !== null) {
               if (data.priorsurety == "1") {
                  $('#prioryes').prop('checked', true);
                  $('#priorno').prop('checked', false);
               } else if (data.priorsurety == "2") {
                  $('#prioryes').prop('checked', false);
                  $('#priorno').prop('checked', true);
               }
            }

            
            if(data.nameowner && data.nameowner !== null) {
               $('#ownername').val(data.nameowner);
            }
            if(data.ssnowner && data.ssnowner !== null) {
               $('#ownerssn').val(data.ssnowner);
            }
            if(data.emailowner && data.emailowner !== null) {
               $('#owneremail').val(data.emailowner);
            }
            if(data.dobowner && data.dobowner !== null) {
               $('#ownerdob').val(data.dobowner);
            }
            if(data.addressowner && data.addressowner !== null) {
               $('#owneraddress').val(data.addressowner);
            }
            if(data.cityowner && data.cityowner !== null) {
               $('#ownercity').val(data.cityowner);
            }
            if(data.stateowner && data.stateowner !== null) {
               $('#ownerstate').val(data.stateowner);
            }
            if(data.zipowner && data.zipowner !== null) {
               $('#ownerzip').val(data.zipowner);
            }
            if(data.phoneowner && data.phoneowner !== null) {
               $('#ownerphone').val(data.phoneowner);
            }
            if(data.spouseowner && data.spouseowner !== null) {
               $('#ownerspouse').val(data.spouseowner);
            }
            if(data.networth && data.networth !== null) {
               $('#ownernetworth').val(data.networth);
            }
            if(data.ownership && data.ownership !== null) {
               $('#bownership').val(data.ownership);
            }
            if(data.expindustry && data.expindustry !== null) {
               $('#industryexp').val(data.expindustry);
            }

            if (data.ownrent && data.ownrent !== null) {
               if (data.ownrent == "1") {
                  $('#ownerown').prop('checked', true);
                  $('#ownerrent').prop('checked', false);
               } else if (data.ownrent == "2") {
                  $('#ownerown').prop('checked', false);
                  $('#ownerrent').prop('checked', true);
               }
            }

            if(data.finname && data.finname !== null) {
               $('#namefin').val(data.finname);
            }
            if(data.findate && data.findate !== null) {
               $('#satdate').val(data.findate);
            }
            if(data.saveacc && data.saveacc !== null) {
               $('#accsav').val(data.saveacc);
            }
            if(data.notepay && data.notepay !== null) {
               $('#paynote').val(data.notepay);
            }
            if(data.iraacc && data.iraacc !== null) {
               $('#accira').val(data.iraacc);
            }
            if(data.notepayother && data.notepayother !== null) {
               $('#othernote').val(data.notepayother);
            }
            if(data.receivable && data.receivable !== null) {
               $('#accnote').val(data.receivable);
            }
            if(data.insacc && data.insacc !== null) {
               $('#accins').val(data.insacc);
            }
            if(data.lifeins && data.lifeins !== null) {
               $('#inslife').val(data.lifeins);
            }
            if(data.loanlife && data.loanlife !== null) {
               $('#lli').val(data.loanlife);
            }
            if(data.stcbnd && data.stcbnd !== null) {
               $('#sbond').val(data.stcbnd);
            }
            if(data.untax && data.untax !== null) {
               $('#taxunp').val(data.untax);
            }
            if(data.homestd && data.homestd !== null) {
               $('#reh').val(data.homestd);
            }
            if(data.morstd && data.morstd !== null) {
               $('#moh').val(data.morstd);
            }
            if(data.invmnt && data.invmnt !== null) {
               $('#rei').val(data.invmnt);
            }
            if(data.mrgivst && data.mrgivst !== null) {
               $('#mori').val(data.mrgivst);
            }
            if(data.autosss && data.autosss !== null) {
               $('#atoyota').val(data.autosss);
            }
            if(data.olibts && data.olibts !== null) {
               $('#old').val(data.olibts);
            }
            if(data.opp && data.opp !== null) {
               $('#perpro').val(data.opp);
            }
            if(data.tl && data.tl !== null) {
               $('#tlia').val(data.tl);
            }
            if(data.oa && data.oa !== null) {
               $('#dao').val(data.oa);
            }
            if(data.nw && data.nw !== null) {
               $('#awn').val(data.nw);
            }

         }

         else {

         }

      $('#full_page_loader').hide();
      },
      error: function (xhr, status, error) {
         console.error("Error:", error);
      }
   });
   }

}
$("input[data-type='currencyss']").on({
        keyup: function() {
            formatCurrencyss($(this));
        },
        blur: function() {
            formatCurrencyss($(this), "blur");
        }
    });

    function formatNumberss(n) {
        // format number 1000000 to 1,234,567
        return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")
    }

    function formatCurrencyss(input, blur) {
        // appends $ to value, validates decimal side
        // and puts cursor back in right position.
        // get input value
        var input_val = input.val();
        // don't validate empty input
        if (input_val === "") {
            return;
        }
        // original length
        var original_len = input_val.length;
        // initial caret position 
        var caret_pos = input.prop("selectionStart");
        // check for decimal
        if (input_val.indexOf(".") >= 0) {
            // get position of first decimal
            // this prevents multiple decimals from
            // being entered
            var decimal_pos = input_val.indexOf(".");
            // split number by decimal point
            var left_side = input_val.substring(0, decimal_pos);
            var right_side = input_val.substring(decimal_pos);
            // add commas to left side of number
            left_side = formatNumberss(left_side);
            // validate right side
            right_side = formatNumberss(right_side);
            // On blur make sure 2 numbers after decimal
            if (blur === "blur") {
                right_side += "00";
            }
            // Limit decimal to only 2 digits
            right_side = right_side.substring(0, 2);
            // join number by .
            input_val = left_side + "." + right_side;
        } else {
            // no decimal entered
            // add commas to number
            // remove all non-digits
            input_val = formatNumberss(input_val);
            input_val = input_val;
            // final formatting
            if (blur === "blur") {
                input_val += ".00";
            }
        }
        // send updated string to input
        input.val(input_val);
        // put caret back in the right position
        var updated_len = input_val.length;
        caret_pos = updated_len - original_len + caret_pos;
        input[0].setSelectionRange(caret_pos, caret_pos);
    }
</script>

<script>
   $(document).ready(function () {
      // When a form is selected
      $('#form_name').change(function () {
         let selectedOption = $(this).find(":selected");
         let formName = selectedOption.text().trim();

         if (formName !== "Select") {
            $("#selectedFormName").text(formName);
            $("#formSelection").show();
         } else {
            $("#formSelection").hide();
         }
      });
   });

   // Show Description in Modal
   function showDescription(element) {
      if ($(element).is(":checked")) {
         let description = $("#form_name option:selected").data("description");
         $("#modalDescription").text(description ? description : "No description available.");
         $("#descriptionModal").modal("show");
      }
   }
$('#client_name').on('change', function(e) {
var clientname = $('#client_name').val();
   $.ajax({
         url: "{{ route('get.policy') }}",
         method: "get",
         data: { clientname: clientname },
         success: function(response) {
         console.log(response);

         $('#insurance_type').empty().append('<option value="">Select</option>');

         if (response.policy) {
            let type = response.policy.businesstype || '';
            let label = (type === 'Business') ? 'Commercial' : type;

            $('#insurance_type').append(
               '<option value="' + label + '">' + label + '</option>'
            );
         } else {
         }
            
         },
         error: function(xhr, status, error) {
            console.error("AJAX Error: " + status + error);
         }
   });
});

var clientname = $('#client_name').val();
var bondtype = "{{ $bond->insurance_type ?? '' }}";
   $.ajax({
         url: "{{ route('get.policy') }}",
         method: "get",
         data: { clientname: clientname },
         success: function(response) {
         console.log(response);

         $('#insurance_type').empty().append('<option value="">Select</option>');

         if (response.policy) {
            let type = response.policy.businesstype || '';
            let label = (type === 'Business') ? 'Commercial' : type;
            var selected = (label === bondtype) ? 'selected' : '';

            $('#insurance_type').append(
               '<option value="' + label + '" ' + selected + '>' + label + '</option>'
            );
         } else {
         }

         },
         error: function(xhr, status, error) {
            console.error("AJAX Error: " + status + error);
         }
   });

var typebond = $('#type_of_industry_bond').val();
var ins = "{{ $bond->companylist ?? '' }}".split(','); 
   $.ajax({
         url: "{{ route('get.insurancecompany') }}",
         method: "get",
         data: { typebond: typebond },
         success: function(response) {
         console.log(response);

         $('#companylist').empty().append('<option value="">Select</option>');

         // Loop through each item
         $.each(response.company, function(index, item) {
         var selected = (ins.includes(String(item.insurance_id))) ? 'selected' : '';
            if ($('#companylist option[value="' + item.insurance_id + '"]').length === 0) {
               $('#companylist').append(
                  '<option value="' + item.insurance_id + '" ' + selected + '>' + item.company_name + '</option>'
               );
            }
         });
            
         },
         error: function(xhr, status, error) {
            console.error("AJAX Error: " + status + error);
         }
   });

 var companylist ="{{ $bond->companylist ?? '' }}".split(','); 

    $.ajax({
        url: "{{ route('get.companyform') }}",
        method: "get",
        data: { companylist: companylist },
        success: function(response) {
            console.log(response);

            $('.bondforms').empty();

            const descriptionMap = {}; // className → description

            $.each(response, function(index, form) {
                // Use form.name or fallback if formno is null
                const formLabel = form.formno || 'No Code';
                const safeClass = formLabel
                    .replace(/\s+/g, '-')           // spaces to dashes
                    .replace(/[^a-zA-Z0-9-_]/g, ''); // remove unsafe chars

                // Store description in map
                descriptionMap[safeClass] = form.description || 'No description available.';

                const html = `
                    <span 
                        class="${safeClass} form-clickable form-tabing" 
                        data-formkey="${safeClass}" style="cursor:pointer; display:inline-block;">
                        ${formLabel}
                    </span>
                `;

                $('.bondforms').append(html);
                $('.bdhinfo').show();
            });

        },
        error: function(xhr, status, error) {
            console.error("AJAX Error: " + status + error);
        }
    });

   var companylist = "{{ $bond->companylist ?? '' }}";
   var Obligeename = $('#Obligee_name').val();
   var effectivedate = $('#effective_date_bond').val();
   var typeofbond = $('#typeofbond_info').val();
   var amount = $('#state_int_hour_initial').val();
   var address = $('.addresses').val();
   var city = $('#bligee_city').val();
   var state = $('#bligee_state').val();
   var zip = $('#bligee_zip').val();
   var applicantname = $('#company_name').val();
   var maddress = $('#cont_address').val();
   var mcity = $('#cont_city').val();
   var mstate = $('#cont_state').val();
   var mzip = $('#cont_zip').val();
   var mcounty = 'USA';
   var mphone = $('#cont_telephone_number1').val();
   var mfax = $('#cont_fax').val();
   var explanation = $('#info_yearwith').val();
   var bondform = $('input[name="sameasbusiness"]:checked').val();
   var businessdate = $('#data_business_date1').val();
   var businesstype = $('input[name="businesstype[]"]:checked').map(function () {
         return this.value;
      }).get();
   var outstanding = $('input[name="outstanding"]:checked').val();
   var lawsuits = $('input[name="lawsuits_or_judgments"]:checked').val();
   var bankruptcy = $('input[name="business_or_declared"]:checked').val();
   var canceled = $('input[name="license_or_bond_cancelled"]:checked').val();
   
   var bankname = $('#bankname').val();
   var bankaddress = $('#bankaddress').val();
   var bankcontact = $('#bankcontact').val();
   var contactphone = $('#contactphone').val();
   var yearwithbank = $('#yearwithbank').val();
   var creditline = $('#creditline').val();
   var priorsurety = $('input[name="priorsurety"]:checked').val();

   var nameowner = $('#nameowner').val();
   var ssnowner = $('#ssnowner').val();
   var emailowner = $('#emailowner').val();
   var dobowner = $('#dobowner').val();
   var ownrent = $('input[name="ownrent"]:checked').val();
   var addressowner = $('#addressowner').val();
   var cityowner = $('#cityowner').val();
   var stateowner = $('#stateowner').val();
   var zipowner = $('#zipowner').val();
   var phoneowner = $('#phoneowner').val();
   var spouseowner = $('#spouseowner').val();
   var networth = $('#networth').val();
   var ownership = $('#ownership').val();
   var expindustry = $('#expindustry').val();

   var finname = $('#finname').val();
   var findate = $('#findate').val();
   var cashonhand = $('#cashonhand').val();
   var accpay = $('#accpay').val();
   var saveacc = $('#saveacc').val();
   var notepay = $('#notepay').val();
   var iraacc = $('#iraacc').val();
   var notepayother = $('#notepayother').val();
   var receivable = $('#receivable').val();
   var insacc = $('#insacc').val();
   var lifeins = $('#lifeins').val();
   var loanlife = $('#loanlife').val();
   var stcbnd = $('#stcbnd').val();
   var untax = $('#untax').val();
   var homestd = $('#homestd').val();
   var morstd = $('#morstd').val();
   var invmnt = $('#invmnt').val();
   var mrgivst = $('#mrgivst').val();
   var autosss = $('#autosss').val();
   var olibts = $('#olibts').val();
   var opp = $('#opp').val();
   var tl = $('#tl').val();
   var oa = $('#oa').val();
   var nw = $('#nw').val();

   if(companylist != ""){
      $('#full_page_loader').show();

   $.ajax({
      url: '{!! URL::to("getbonddata") !!}', // Laravel route
      type: 'POST',
      data: {
         companylist: companylist,
         Obligeename: Obligeename,
         effectivedate: effectivedate,
         typeofbond: typeofbond,
         amount: amount,
         address: address,
         city: city,
         state: state,
         zip: zip,
         applicantname: applicantname,
         maddress: maddress,
         mcity: mcity,
         mstate: mstate,
         mzip: mzip,
         mcounty: mcounty,
         mphone: mphone,
         mfax: mfax,
         explanation: explanation,
         businessdate: businessdate,
         businesstype: businesstype,
         outstanding: outstanding,
         lawsuits: lawsuits,
         bankruptcy: bankruptcy,
         canceled: canceled,
         bondform: bondform,
         bankname: bankname,
         bankaddress: bankaddress,
         bankcontact: bankcontact,
         contactphone: contactphone,
         yearwithbank: yearwithbank,
         creditline: creditline,
         priorsurety: priorsurety,
         nameowner: nameowner,
         ssnowner: ssnowner,
         emailowner: emailowner,
         dobowner: dobowner,
         ownrent: ownrent,
         addressowner: addressowner,
         cityowner: cityowner,
         stateowner: stateowner,
         zipowner: zipowner,
         phoneowner: phoneowner,
         spouseowner: spouseowner,
         networth: networth,
         ownership: ownership,
         expindustry: expindustry,
         finname: finname,
         findate: findate,
         cashonhand: cashonhand,
         accpay: accpay,
         saveacc: saveacc,
         notepay: notepay,
         iraacc: iraacc,
         notepayother: notepayother,
         receivable: receivable,
         insacc: insacc,
         lifeins: lifeins,
         loanlife: loanlife,
         stcbnd: stcbnd,
         untax: untax,
         homestd: homestd,
         morstd: morstd,
         invmnt: invmnt,
         mrgivst: mrgivst,
         autosss: autosss,
         olibts: olibts,
         opp: opp,
         tl: tl,
         oa: oa,
         nw: nw,
         
         
      },
      headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Laravel CSRF protection
      },
      success: function (data) {
      
         if (data.doctype == 'content') {

               $('#form-description-display').append('<div>' + data.file + '</div>');
              

            if (data.bondform && data.bondform !== null) {
               if (data.bondform == "1") {
                  $('#ownbondyes').prop('checked', true);
                  $('#ownbondno').prop('checked', false);
               } else if (data.bondform == "2") {
                  $('#ownbondyes').prop('checked', false);
                  $('#ownbondno').prop('checked', true);
               }
            }
            
            if (Array.isArray(data.businesstype)) {

               data.businesstype.forEach(function(type) {
                  if (type == "1") {
                        $('#individuals').prop('checked', true);
                  } else if (type == "2") {
                        $('#partnerships').prop('checked', true);
                  } else if (type == "3") {
                        $('#corporations').prop('checked', true);
                  } else if (type == "4") {
                        $('#scorps').prop('checked', true);
                  } else if (type == "5") {
                        $('#llps').prop('checked', true);
                  }
               });
            }


            if (data.outstanding && data.outstanding !== null) {
               if (data.outstanding == "1") {
                  $('#collectionyes').prop('checked', true);
                  $('#collectionno').prop('checked', false);
               } else if (data.outstanding == "2") {
                  $('#collectionyes').prop('checked', false);
                  $('#collectionno').prop('checked', true);
               }
            }

            if (data.lawsuits && data.lawsuits !== null) {
               if (data.lawsuits == "1") {
                  $('#lawsuitsyes').prop('checked', true);
                  $('#lawsuitsno').prop('checked', false);
               } else if (data.lawsuits == "2") {
                  $('#lawsuitsyes').prop('checked', false);
                  $('#lawsuitsno').prop('checked', true);
               }
            }

            if (data.bankruptcy && data.bankruptcy !== null) {
               if (data.bankruptcy == "1") {
                  $('#bankruptcyyes').prop('checked', true);
                  $('#bankruptcyno').prop('checked', false);
               } else if (data.bankruptcy == "2") {
                  $('#bankruptcyyes').prop('checked', false);
                  $('#bankruptcyno').prop('checked', true);
               }
            }

            if (data.canceled && data.canceled !== null) {
               if (data.canceled == "1") {
                  $('#deniedyes').prop('checked', true);
                  $('#deniedno').prop('checked', false);
               } else if (data.canceled == "2") {
                  $('#deniedyes').prop('checked', false);
                  $('#deniedno').prop('checked', true);
               }
            }

            if(data.bankcontactname && data.bankcontactname !== null) {
               $('#bankcontactname').val(data.bankcontactname);
            }
            if(data.bankname && data.bankname !== null) {
               $('#namebank').val(data.bankname);
            }
            if(data.bankaddress && data.bankaddress !== null) {
               $('#addressbank').val(data.bankaddress);
            }
            if(data.contactphone && data.contactphone !== null) {
               $('#bankphone').val(data.contactphone);
            }
            if(data.yearwithbank && data.yearwithbank !== null) {
               $('#yearswithbank').val(data.yearwithbank);
            }
            if(data.creditline && data.creditline !== null) {
               $('#bankcreditline').val(data.creditline);
            }

            if (data.priorsurety && data.priorsurety !== null) {
               if (data.priorsurety == "1") {
                  $('#prioryes').prop('checked', true);
                  $('#priorno').prop('checked', false);
               } else if (data.priorsurety == "2") {
                  $('#prioryes').prop('checked', false);
                  $('#priorno').prop('checked', true);
               }
            }

            
            if(data.nameowner && data.nameowner !== null) {
               $('#ownername').val(data.nameowner);
            }
            if(data.ssnowner && data.ssnowner !== null) {
               $('#ownerssn').val(data.ssnowner);
            }
            if(data.emailowner && data.emailowner !== null) {
               $('#owneremail').val(data.emailowner);
            }
            if(data.dobowner && data.dobowner !== null) {
               $('#ownerdob').val(data.dobowner);
            }
            if(data.addressowner && data.addressowner !== null) {
               $('#owneraddress').val(data.addressowner);
            }
            if(data.cityowner && data.cityowner !== null) {
               $('#ownercity').val(data.cityowner);
            }
            if(data.stateowner && data.stateowner !== null) {
               $('#ownerstate').val(data.stateowner);
            }
            if(data.zipowner && data.zipowner !== null) {
               $('#ownerzip').val(data.zipowner);
            }
            if(data.phoneowner && data.phoneowner !== null) {
               $('#ownerphone').val(data.phoneowner);
            }
            if(data.spouseowner && data.spouseowner !== null) {
               $('#ownerspouse').val(data.spouseowner);
            }
            if(data.networth && data.networth !== null) {
               $('#ownernetworth').val(data.networth);
            }
            if(data.ownership && data.ownership !== null) {
               $('#bownership').val(data.ownership);
            }
            if(data.expindustry && data.expindustry !== null) {
               $('#industryexp').val(data.expindustry);
            }

            if (data.ownrent && data.ownrent !== null) {
               if (data.ownrent == "1") {
                  $('#ownerown').prop('checked', true);
                  $('#ownerrent').prop('checked', false);
               } else if (data.ownrent == "2") {
                  $('#ownerown').prop('checked', false);
                  $('#ownerrent').prop('checked', true);
               }
            }

            if(data.finname && data.finname !== null) {
               $('#namefin').val(data.finname);
            }
            if(data.findate && data.findate !== null) {
               $('#satdate').val(data.findate);
            }
            if(data.saveacc && data.saveacc !== null) {
               $('#accsav').val(data.saveacc);
            }
            if(data.notepay && data.notepay !== null) {
               $('#paynote').val(data.notepay);
            }
            if(data.iraacc && data.iraacc !== null) {
               $('#accira').val(data.iraacc);
            }
            if(data.notepayother && data.notepayother !== null) {
               $('#othernote').val(data.notepayother);
            }
            if(data.receivable && data.receivable !== null) {
               $('#accnote').val(data.receivable);
            }
            if(data.insacc && data.insacc !== null) {
               $('#accins').val(data.insacc);
            }
            if(data.lifeins && data.lifeins !== null) {
               $('#inslife').val(data.lifeins);
            }
            if(data.loanlife && data.loanlife !== null) {
               $('#lli').val(data.loanlife);
            }
            if(data.stcbnd && data.stcbnd !== null) {
               $('#sbond').val(data.stcbnd);
            }
            if(data.untax && data.untax !== null) {
               $('#taxunp').val(data.untax);
            }
            if(data.homestd && data.homestd !== null) {
               $('#reh').val(data.homestd);
            }
            if(data.morstd && data.morstd !== null) {
               $('#moh').val(data.morstd);
            }
            if(data.invmnt && data.invmnt !== null) {
               $('#rei').val(data.invmnt);
            }
            if(data.mrgivst && data.mrgivst !== null) {
               $('#mori').val(data.mrgivst);
            }
            if(data.autosss && data.autosss !== null) {
               $('#atoyota').val(data.autosss);
            }
            if(data.olibts && data.olibts !== null) {
               $('#old').val(data.olibts);
            }
            if(data.opp && data.opp !== null) {
               $('#perpro').val(data.opp);
            }
            if(data.tl && data.tl !== null) {
               $('#tlia').val(data.tl);
            }
            if(data.oa && data.oa !== null) {
               $('#dao').val(data.oa);
            }
            if(data.nw && data.nw !== null) {
               $('#awn').val(data.nw);
            }

         }

         else {

         }

      $('#full_page_loader').hide();
      },
      error: function (xhr, status, error) {
         console.error("Error:", error);
      }
   });
   }
</script>

@endsection()
