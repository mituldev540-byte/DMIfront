@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
@endphp
<!-- Include Bootstrap CSS -->
<script>

  </script>
    <!-- Include Bootstrap Datepicker CSS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Include jQuery UI CSS -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    
    <!-- Include jQuery UI JS -->
   
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>



<style>
   
   .nav.nav-pills.nav-tabs {
      margin-top: 10px;
   }

   .eye-icon {
    position: absolute;
    top: 2px; 
    right: -40px; 
}

   input[type="checkbox"], input[type="radio"] {
      width: 20px;
      height: 20px;
   }
   .form-tab label {
      text-align: right !important;
   }
   .form-tab label {
      text-align: left;
      padding: 0 15px;
   }
 
   .select2-container .select2-selection--single{
      height: 34px;
      border: 2px solid #29abe2;
      border-radius: 0;
   }

   @media (min-width: 992px) {
    /* .col-md-6 {
        width: 56%;
    } */
}

   .select-box {
        text-align: left !important;
        text-align-last: left !important;
        padding-left: 20px !important;
    }
    .select-box option {
        padding-left: 20px;
    }

    .btnsend {
    margin: 0;
    font: inherit;
    color: white;
    background: #c98e0d !important;
    display: inline-block; /* Ensures inline-block display */
    padding: 3px 26px; /* Add padding to make it look like a button */
    text-align: center; /* Centers the text */
    border-radius: 10px; /* Optional: Rounded corners */
    cursor: pointer; /* Optional: Pointer cursor on hover */
}


    .select2{
        text-align: left !important;
        text-align-last: left !important;
        padding-left: 20px !important;
    }
    .select2 option {
        padding-left: 20px;
    }

   .nav-tabs > li {
      width: 33.2% !important;
   }
   label.if_yes {
      padding-right: 12px !important;
   }
   .nav-tabs > li.active > a {
      background-color: #075387 !important;
   }
   .nav-tabs > li > a:first-child {
      /* margin: 4px 2px 0 2px; */
      /* background: #FFF; */
      margin: 0px 2px 0 2px !important;
      border-radius: 10px !important;
      /* color: #FFF; */
      border: 2px solid #29abe2;
   }
   .nav-tabs {
      padding: 4px 12px 10px 12px;
      border: 1px solid #3598dc;
      background: #e0f1fd;
   }

   span#select2-type_of_insurance_bond-container {
      line-height: 20px;
   }

   .float_right{
      float:right !important;
   }

   .float_left{
      float:left !important;
   }

   span#select2-insurance_type_bond-container { 
      line-height: 22px !important;
   }   
   span#select2-type_of_industry_bond-container {
      line-height: 20px;
   }

   span.select2.select2-container.select2-container--default {
      width: 100% !important;
   }

   .date-icon {
            background-image: url('calendar-icon.png'); /* Replace with your calendar icon URL */
            background-size: 20px 20px; /* Adjust icon size */
            background-repeat: no-repeat;
            background-position: right center;
            padding-right: 30px; /* Adjust the padding to make room for the icon */
        }

.pad{
   padding:0;
}

style attribute {
    /* text-align: center; */
    border-top: 2px solid rgb(41, 171, 226);
}

.pad2 {
    padding-top: 2px !important;
}

input#data_business_date1 {
    
    text-align: center;
}

   span.lines_checkbox {
    padding-left: 0px !important;
}
   .nav-pills>li.active>a, .nav-pills>li.active>a:hover, .nav-pills>li.active>a:focus{ border:none !important;border-top-color: #337ab7 !important;}

   .activebtn{background: #3c8dbc !important; color: #fff !important;}

   .inactivebtn{color:lightgray !important;pointer-events:none;}

.input-group { margin:0; }

.ft_checkbox { margin-bottom:10px; }

.ft_checkbox label.checkbox { display:inline-block; text-align:left; padding:6px 10px; }

.quote-sub-head { font-size:20px; color:#075387; margin:0 0 10px 0; padding:0 0 5px 0; border-bottom:1px solid #DDD;}

.help-block strong {

    color: #a94442;

}

/* Chrome, Safari, Edge, Opera */

input::-webkit-outer-spin-button,

input::-webkit-inner-spin-button {

  -webkit-appearance: none;

  margin: 0;

}



/* Firefox */

input[type=number] {

  -moz-appearance: textfield;

}

.form-tab-title, .Branch {

    padding: 0px !important;

    width: 67% !important;

    margin-left: 17% !important;

    margin-right: 20% !important;

}

.Req_S {

    color: red !important;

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

.lineunder{position: relative;}

/* .lineunder:before{

      position: absolute;

    content: '';

    background: #29abe2;

    width: 100%;

    height: 2px;

    

    bottom:-5px;

} */

.table>thead:first-child>tr:first-child>th {

   font-size:14px;

}

#IndividualsTableBody #IndividualsRecord:first-child .RemoveRow {

   display:block;

}

.form-tab label {

   font-size:15px;

}


/* ===== */

#lineunder{	display: flex;	justify-content: center;	align-items: center;}
.nav-justified {	width: 100%;	display: flex;	align-items: center;	flex-wrap: wrap; row-gap: 5px;}
.nav-justified > li {	width: calc(33.333% - 5px) !important;}
#lineunder{flex-wrap: wrap;}
.btn-box > ul {margin-bottom: 0;}
.pad {padding: 0;display: flex;white-space: nowrap;margin-right: 12px;width: unset !important;}
.pad > input {margin-right: 3px;}
.p-0{padding:0 15px;}

@media (min-width:1450px) {
   .col-lg-6 {
      width: 50%;
   }
}
@media (max-width:1450px) and (min-width:991px) {
   .col-lg-6 {
      width: 100%;
   }
}
@media (max-width:991px) {
   #lineunder,#bondlist {	display: flex;	justify-content: center;	align-items: center;flex-wrap: wrap;	row-gap: 10px;}
   .pager {	float: left;}
   #step1 .form-tab, #step1 .form-tab label  {	text-align: left; width:100%;}
   #step1 .form-tab .col-md-7 {	padding: 0;}
   #step1 .form-tab .col-md-7 .row > div:not(:last-child) {	margin-bottom: 5px;}
   #tab-bond-info .control-label {padding-left: 15px;padding-bottom: 2px; text-align: left;}
   #tab-applicant-info label {text-align: left !important;padding-left: 15px;}
   .form-tab label {
      text-align: left !important;
   }
   .p-0{padding:0;}
}
@media (max-width:880px) {
   .nav-tabs > li {
      width: 99% !important;
      margin: 5px 0;
   }
}
@media (max-width: 767px) {
 .nav-justified > li {	width: calc(100% - 5px) !important;}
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
@media (max-width: 600px) {
   #bondlist .col-xs-4, #bondlist .col-xs-8 {width: 100%;}
   #bondlist .form-tab label {text-align: left; padding-left: 15px;}
   .px-0 {padding-left: 0;padding-right: 0;}
   .form-tab label {
	text-align: left !important;
}
}

@media (max-width:480px) {
   .col-xs-4 {width: 100%;}
   #step1 .form-tab label{padding-left: 0 !important;}
   .col-xs-8 {
      width: 100%;
   }
}

@media (max-width:400px) {
   .form-tab label {
      text-align: left;
   }
}

div#QuoteFormbond {
    padding-top: 162px !important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered{
   line-height: 25px !important;
}

form#Customerregister span.select2.select2-container.select2-container--default{
 padding-left:0 !important;
}

#formDescriptionModal .modal-dialog {
    width: 1200px;
    margin: 30px auto;
}

#formDescriptionModal .modal-dialog .modal-content {
    width: 100% !important;
    max-width: 1200px;
    margin: auto;
}

div#formNameCheckboxContainer input {
    position: relative;
    top: 4px;
}

h5#modalTitle {
    font-size: 24px;
}
@media (max-width:1450px) {
   label.col-md-4.col-xs-12.pad2 {
    width: 25%;
}
}
div#admintable_paginate {
    margin-top: 10px;
    margin-bottom: 20px;
}
 
div#notestable_paginate{
    margin-top: 10px;
    margin-bottom: 20px;
}
input[type="checkbox"] {
    position: relative;
    top: 4px;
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
#tab-result-submission label.control-label {
    font-size: 13px !important;
    padding-top: 7px;
}
}
div#QuoteFormbond .nav.nav-pills.nav-tabs {
    display: flex;
    align-items: center;
}


span.col-md-2.pad input[type="checkbox"] {
    position: relative;
    top: -2px !important;
}

input#data_business_date1
 {
    border-radius: 0 !important;
}

span.col-md-2.pad label {
    padding: 0 5px !important;
}

#tab-bond-info .form-tab label {
    padding-top: 5px;
}

#step3 label.control-label {
    padding-left: 0 !important;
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
</style> 

<!-- MAIN -->

   <div class="main">

         <!-- MAIN CONTENT -->

      <!-- <section class="content-header">
         <div class="row">
            <div class="pull-left" style="margin-left: 15px;">
                  <a href="{{url('/Ganesh-Admin/quote')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
              </div>
            <div class="col-md-6 text-right" style="margin-left: -90px;">
               <h3 style="margin:0;">New Quote</h3>
            </div>
         </div>
      </section> -->
      <section class="content-header">
        <div class="row">
           <div class="col-md-6 text-left">
                 <a href="{{url('Ganesh-Admin/quote')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
             </div>
           <div class="col-md-6 text-right">
              <h3 style="margin:0;">New Quote</h3>
           </div>
        </div>
     </section>

         <div class="main-content">

            <div class="container-fluid">

               <div class="panel">

                  <div class="panel-body">

                     <div class="">

                        <form role="form" method="post" class="" id="Customerregister" action="{{route('quote.store')}}" >

                           {{csrf_field()}}
                           <div id="renewalId">
                              <div class="col-lg-6">
                                 <div class="row">
                                    <div class="col-md-12 col-xs-12 type_bond">
                                       <div class="form-tab">
                                          <label class="col-md-4 col-xs-12 pad2">Are You A Member ? :<span class="star-required"></span></label>
                                          <div class="col-md-8 col-xs-12 p-0" >
                                             <div class="row">
                                                <div class="col-xs-12">
                                                   <select name="clientStatus" id="clientStatus" class="form-control category select-box type1" >  
                                                      <option value="">Select</option> 
                                                      <option value="YES">Yes</option>
                                                      <option value="No">No</option>
                                                   </select>
                                                </div>
                                             </div>
                                          </div>
                                       </div>                                       
                                    </div>
                                 </div>
                                 @php
                                 $client = DB::table('customers')->get();
                              @endphp
                              <div id="clientTab" style="display:none; position: relative;">      
                                 <div class="form-tab">      
                                    <label class="col-md-4 col-xs-12 pad2">Member : <span class="star-required"></span></label>      
                                    <div class="col-md-8 col-xs-12 p-0">      
                                       <div class="row">      
                                          <div class="col-xs-12">      
                                             <select name="client_name" id="client_name" class="form-control category select-box type1 client_name" style="padding-right: 40px;">
                                                <option value="">Select</option>
                                                @foreach($client as $cs)
                                                   @if($cs->businesstype == 'Personal')
                                                      <option value="{{$cs->id}}"> {{$cs->filename}} || {{$cs->fname}} {{$cs->mname}} {{$cs->lname}}</option>
                                                   @elseif($cs->businesstype == 'Business')
                                                      <option value="{{$cs->id}}"> {{$cs->filename}} || {{$cs->company_name}}</option>
                                                   @endif
                                                @endforeach
                                             </select>
                                                <a href="{{ url('Ganesh-Admin/customer') }}" title="Member" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                   <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                </a>   
                                             </div>    
                                          </div>
                                       </div>   
                                    </div>
                                 </div>
                                 <div class="mainTab row" style="display:none;">
                                    <div class="col-md-12 col-xs-12 type_bond">
                                       <div class="form-tab">
                                          <label class="col-md-4 col-xs-12 pad2">Type Of Quote : <span class="star-required"></span></label>
                                          <div class="col-md-8 col-xs-12 p-0" >
                                             <div class="row">
                                                <div class="col-xs-12">
                                                   <select name="fav_language" id="fav_language" class="form-control category select-box type1" >
                                                      <option value="">Select</option>
                                                      <option value="Insurance">Insurance</option>
                                                      <option value="Bond">Bond</option>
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
                                 <div class="col-md-12 col-xs-12 type_bond px-0" id="bondstate" style="display:none;">
                                    <div class="form-tab">
                                       <label class="col-md-4 col-xs-12 pad2  ">State : <span class="star-required"></span></label>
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
                                                                  echo '<option value="'.$state.'">'.$state.'</option>';
                                                            }
                                                         }
                                                      endforeach; ?>
                                                   
                                                </select>
                                                @if ($errors->has('insurance_type_state'))
                                                <span class="help-block">
                                                <strong>{{ $errors->first('insurance_type_state') }}</strong>
                                                </span>
                                                @endif
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div> 
                              </div>
                              <div class="col-lg-6">
                                 <div class="mainTab" style="display:none;">
                                    <div class="row " id="lineunder" style="display:none;">
                                       <div class="col-md-12 col-xs-12 type_bond">
                                          <div class="form-tab">
                                             <label class="col-md-4 col-xs-12 pad2">Type of Policy: <span class="star-required"></span></label>
                                             <div class="col-md-8 col-xs-12 p-0" >
                                                <div class="row">
                                                   <div class="col-xs-12">
                                                      <select name="insurance_type" id="insurance_type" class="form-control category select-box type1" placeholder="Type">
                                                         <option value="">Type</option>
                                                         <option value="Commercial">Commercial</option>
                                                         <option value="Personal">Personal</option>
                                                      </select>
                                                      @if ($errors->has('insurance_type'))
                                                      <span class="help-block">
                                                      <strong>{{ $errors->first('insurance_type') }}</strong>
                                                      </span>
                                                      @endif
                                                   </div>
                                                   <div class="col-xs-1 purchase_estimate_date-asterisktype1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                           
                                       <div class="col-md-12 col-xs-12" id="IndustryTypeDiv" style="display:none;">
                                          <div class="form-tab">
                                             <label class="col-md-4 col-xs-12 pad2 ">Type of Industry : <span class="star-required"></span></label>
                                             <div class="col-md-8 col-xs-12 p-0">
                                                <div class="row" style="position: relative;">
                                                   <div class="col-xs-12">
                                                      <select id="type_of_industry_blank" class="form-control" placeholder="Type of Industry">
                                                         <option value="">Type of Industry</option>
                                                      </select>
                                                      <select name="type_of_industry_commercial" id="type_of_industry" class="form-control type_of_industry_commercial type2 select-box" placeholder="Type of Industry">
                                                         <option value="">Type of Industry</option>
                                                         @foreach($industries as $ind)
                                                         <option value="{{ $ind->id }}">{{ $ind->name }}</option>
                                                         @endforeach
                                                      </select>
                                                         <a href="{{ url('Ganesh-Admin/product')}}" title="Product" style="position: absolute; right: -25px; top: 50%; transform: translateY(-50%);">
                                                            <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                         </a> 
                                                      @if ($errors->has('insurance_type'))
                                                      <span class="help-block">
                                                      <strong>{{ $errors->first('insurance_type') }}</strong>
                                                      </span>
                                                      @endif
                                                   </div>
                                                   <div class="col-xs-1 purchase_estimate_date-asterisktype2 error" style="color:red;padding: 0px; position: absolute;right: 0;float: right;text-align: right;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-md-12 col-xs-12" id="InsuranceTypeDiv" style="display:none;">
                                          <div class="form-tab">
                                             <label class="col-md-4 col-xs-12 pad2">Type of Insurance : <span class="star-required"></span></label>
                                             <div class="col-md-8 col-xs-12 p-0" >
                                                <div class="row">
                                                   <div class="col-xs-12">
                                                      <select name="type_of_insurance" id="type_of_insurance" class="form-control select-box" placeholder="Type of Insurance">
                                                         <option value="">Type of Insurance</option>
                                                      </select>
                                                      <a href="{{ url('Ganesh-Admin/product')}}" title="Product" style="position: absolute; right: -13px; top: 50%; transform: translateY(-50%);">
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
                                          </div>
                                       </div>
                                    </div>
                                    <div class="row" id="bondlist" style="display:none;">
                                                                       
                                       <div class="col-md-12 col-xs-12 type_bond" id="bondTab" style="display:none;">
                                          <div class="form-tab">
                                             <label class="col-md-4 col-xs-12 pad2">Type of Policy : <span class="star-required"></span></label>
                                             <div class="col-md-8 col-xs-12 p-0">
                                                <div class="row">
                                                   <div class="col-xs-12">
                                                      <select name="insurance_type_bond" id="insurance_type_bond" class="form-control category select-box type3" placeholder="Type">
                                                         <option value="">Select</option>
                                                         <option value="Commercial">Commercial</option>
                                                         <option value="Personal">Personal</option>
                                                         
                                                      </select>
                                                      @if ($errors->has('insurance_type_bond'))
                                                      <span class="help-block">
                                                      <strong>{{ $errors->first('insurance_type_bond') }}</strong>
                                                      </span>
                                                      @endif
                                                   </div>
                                                   <div class="col-xs-1 purchase_estimate_date-asterisktype3 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-md-12 col-xs-12" id="IndustryTypeDiv_bond" style="display:none;">
                                          <div class="form-tab">
                                             <label class="col-md-4 col-xs-12 pad2" style="white-space: nowrap;">Type of Bond category : <span class="star-required"></span></label>
                                             <div class="col-md-8 col-xs-12 p-0" >
                                                <div class="row" style="position: relative;">
                                                   <?php                                        
                                                      $typesofbonds = DB::table('insurance_bond')->distinct()->pluck('type_of_bond')->toArray();
                                                      ?>
                                                   <div class="col-xs-12">
                                                     <select name="type_of_industrys" id="type_of_industry_bond" class="form-control type_of_industry_commercial_bond select-box type4" placeholder="Type of Industry">

                                                   <option value="">Select</option>

                                               <?php  if(!empty($typesofbonds))

                                                      foreach($typesofbonds as $type )

                                                      { ?>

                                                      <option value="{{$type }}">{{$type }}</option>

                                                      <?php } ?>
                                                      </select>
                                                   </div>
                                                   <div class="col-xs-1 purchase_estimate_date-asterisktype4 error" style="color:red;padding: 0px;position: absolute;right: 0;float: right;text-align: right;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       
                                       <div class="col-md-12 col-xs-12" id="InsuranceTypeDiv_bond" style="display:none;">
                                          <div class="form-tab">
                                             <label class="col-md-4 col-xs-12 pad2">Type of Bond : <span class="star-required"></span></label>
                                             <div class="col-md-8 col-xs-12 p-0">
                                                <div class="row" style="position: relative;">
                                                   <div class="col-xs-12" >
                                                      <select name="type_of_insurance_bond" id="type_of_insurance_bond" class="form-control select-box type5" placeholder="Type of Insurance">
                                                         <option value="">Select</option>
                                                      </select>                                          
                                                   </div>
                                                   <div class="col-xs-1 purchase_estimate_date-asterisktype5 error" style="color:red;padding: 0px;position: absolute;right: 0;float: right;text-align: right;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>   
                                 </div>
                              </div>

                           <div class="col-md-12 mainTab " style="text-align:center;display:none;border-top: 2px solid #29abe2;">
                                                              
                                                         
                              <!-- <div class="form-tab">

                                 <label class="col-md-4 ttt">Commercial :</label>

                                 <div class="col-md-7">

                                    <div class="row">

                                       <div class="col-md-5">

                                          <select name="residential" id="residential" class="form-control commerce" placeholder="State">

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

                                 <label class="col-md-4 control-label">State :</label>

                                 <div class="col-md-3">

                                    <select name="state" id="state" class="form-control bfh-states" data-country="USA" data-state="GA" placeholder="State" onChange="statlist()">

                                       

                                    </select>

                                    @if ($errors->has('state'))

                                       <span class="help-block">

                                       <strong>{{ $errors->first('state') }}</strong>

                                       </span>

                                    @endif

                                 </div>

                              </div>

                              <div class="form-tab">

                                 <label class="col-md-4 control-label">Type of Bond Needed :</label>

                                 <div class="col-md-3">

                                    

                                    <select name="type_of_bond" id="type_of_bond" class="form-control">

                                       @foreach($bondlist as $bo)

                                       <option value="{{$bo->type_of_bond}}">{{$bo->type_of_bond}}</option>

                                       @endforeach

                                    </select>                       
                                       @if ($errors->has('type_of_bond'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('type_of_bond') }}</strong>

                                                   </span>

                                                   @endif
                                 </div>

                              </div>

                              <div class="form-tab">

                                 <label class="col-md-4 control-label">Bond Amount :</label>

                                 <div class="col-md-3">

                                    <input class="form-control numeric1" name="amount" id="amount" type="text" placeholder="Bond Amount" >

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

                                       <input class="form-control input-group input-append date" type="text" name="effective_date" id="effective_date" placeholder="Effective Date" >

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

                                 <label class="col-md-4 control-label">For Whom you need Bond to :<span class="small-text">(Obilgee)</span></label>

                                    <div class="col-md-7">

                                    <input class="form-control" type="text" name="obilgee" id="obilgee" placeholder="Obilgee" >

                                       @if ($errors->has('obilgee'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('obilgee') }}</strong>

                                                   </span>

                                                   @endif

                                    </div>

                              </div>

                              <div class="form-tab">

                                 <label class="col-md-4 control-label">Obilgee's Address :</label>

                                 <div class="col-md-7">

                                    <input class="form-control" type="text" name="obilgee_address" id="obilgee_address" placeholder="Address" >

                                       @if ($errors->has('obilgee_address'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('obilgee_address') }}</strong>

                                                   </span>

                                                   @endif

                                 </div>

                              </div>

                                 

                              <div class="form-tab">

                                 <label class="col-md-4 control-label">Obilgee's City / State / Zip :</label>

                                 <div class="col-md-7">

                                    <div class="row">

                                       <div class="col-md-3 ">

                                          <input type="text" name="obilgee_city" id="obilgee_city" class="form-control" placeholder="City" >

                                                   @if ($errors->has('obilgee_city'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('obilgee_city') }}</strong>

                                                   </span>

                                                   @endif

                                       </div>

                                       <div class="col-md-3 ">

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

                                       <div class="col-md-3 ">

                                          <input class="form-control" type="text" name="obilgee_zip" id="obilgee_zip" placeholder="Enter zip code" >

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

                              <div id="QuoteForm" style="display:none;">

                                 <div class="navbar" style="margin-top:8px">

                                    <div class="navbar-inner">

                                       <ul class="nav nav-pills nav-justified nav-tabs">

                                          <li class="active"><a href="#step1" data-toggle="tab" data-step="1" style="border: 2px solid #29abe2; border-radius: 12px;margin-left: 5%;">Applicant Information</a></li>

                                          <li><a href="#step2" data-toggle="tab" data-step="2" style="border: 2px solid #29abe2;border-radius: 12px;margin-left: 5%;">Insurance Information</a></li>

                                          <li><a href="#step3" id="nav_step3" data-toggle="tab" data-step="3" style="border: 2px solid #29abe2;border-radius: 12px;margin-left: 5%;">Result / Submission</a></li>

                                       </ul>

                                    </div>

                                 </div>

                                 <div class="tab-content">

                                    <div class="tab-pane active"  role="tabpanel" id="step1">

                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">Company Name (Legal Name) :</label>

                                          <div class="col-md-7">

                                             <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company Name">

                                             @if ($errors->has('company_name'))

                                                <span class="help-block">

                                                <strong>{{ $errors->first('company_name') }}</strong>

                                                </span>

                                             @endif

                                          </div>
                                          <div class="col-md-1">
                                             <a href="" id="mylinkjumpsinsurance"  title="Member" target="_blank" style="display: inline-block; margin-right: 12px;">
                                             <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a> 
                                             <a href="#" class="refreshClientData" title="Refresh"><i class="fa fa-refresh" aria-hidden="true"></i></a> 
                                          </div>

                                             <div class="col-md-1 purchase_estimate_date-asteriskcompany_name error" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>  

                                       </div>



                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">DBA Name :</label>

                                          <div class="col-md-7">

                                             <input class="form-control" placeholder="DBA Name" name="dba_name" id="dba_name">
                                               
                                          </div>

                                       </div>


                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">Physical Address :</label>

                                          <div class="col-md-7">

                                             <!-- <textarea class="form-control" rows="1" placeholder="Address" name="cont_address" id="cont_address"
                                              onkeyup="checkasterisk('cont_address');"></textarea> -->
                                              <input class="form-control" placeholder="Address" name="cont_address" id="cont_address"
                                              onkeyup="checkasterisk('cont_address');">

                                             @if ($errors->has('cont_address'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('cont_address') }}</strong>

                                                   </span>

                                                   @endif

                                          </div>

                                          <div class="col-md-1 bussines_asterisk" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                          </div>
                                       <!--<div class="form-tab">

                                          <label class="col-md-3 control-label">Physical Address :</label>

                                          <div class="col-md-7">

                                             <textarea class="form-control" rows="1" placeholder="Address" name="cont_address" id="cont_address"></textarea>
                                             
                                          </div>

                                         
                                       </div> -->

                                       <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">

                                          <label class="col-md-3">Country :</label>

                                          <div class="col-md-7">

                                             <div class="row">

                                                <div class="col-md-4">

                                                   <select name="cont_country" id="countries_states1" data-country="USA"  class="form-control bfh-countries countrysId">

                                                      <option value="">Select</option>

                                                      <option value="USA">USA</option>

                                                      <option value="India">India</option>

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

                                       <div class="form-tab">

                                          <label class="col-md-3 col-sm-3 col-xs-12 control-label">City / State / Zip :</label>

                                          <div class="col-md-7">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                   <input type="text" name="cont_city" id="cont_city" onkeyup="checkasterisk('cont_city');" class="form-control" placeholder="City">

                                                   @if ($errors->has('cont_city'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('cont_city') }}</strong>

                                                   </span>

                                                   @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <select id="cont_state" name="cont_state" id="stateId" onchange="checkasterisk('cont_state');" data-country="countries_states1" data-state="GA" class="form-control statebond bfh-states" placeholder="State">

                                                      

                                                   </select>

                                                   @if ($errors->has('cont_state'))

                                                            <span class="help-block">

                                                            <strong>{{ $errors->first('cont_state') }}</strong>

                                                            </span>

                                                            @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <input type="text" id="cont_zip" name="cont_zip" id="stateId" onkeyup="checkasterisk('cont_zip');" onkeypress="return isNumberKey(event)" maxlength="6" class="form-control" placeholder="Zip">

                                                   @if ($errors->has('cont_zip'))

                                                            <span class="help-block">

                                                            <strong>{{ $errors->first('cont_zip') }}</strong>

                                                            </span>

                                                            @endif

                                                </div>

                                             </div>

                                          </div>

                                          <div class="col-md-1 businesasterisk" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3 col-sm-3 col-xs-12 control-label">Telephone 1 :</label>

                                          <div class="col-md-7">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                   <input class="form-control" type="text" name="cont_telephone_number1" id="cont_telephone_number1" onkeyup="checkasterisk('cont_telephone_number1');" placeholder="Telephone" maxlength="15" onkeypress="return isNumberKey(event)">

                                                   @if ($errors->has('cont_telephone_number1'))

                                                            <span class="help-block">

                                                            <strong>{{ $errors->first('cont_telephone_number1') }}</strong>

                                                            </span>

                                                            @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <select class="form-control" name="cont_telephone_type1" id="cont_telephone_type1" onkeyup="checkasterisk('cont_telephone_type1');" >

                                                      <option value="Mobile">Mobile</option>

                                                      <option value="Home">Home</option>

                                                      <option value="Work">Work</option>

                                                      <option value="Office">Office</option>

                                                      <option value="Other">Other</option>

                                                   </select>

                                                   @if ($errors->has('cont_telephone_type1'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('cont_telephone_type1') }}</strong>

                                                   </span>

                                                   @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <input type="text" class="form-control" id="cont_telephone_ext1" readonly="" name="cont_telephone_ext1" placeholder="Extension">

                                                </div>

                                             </div>

                                          </div>

                                          <div class="col-md-1 businessasterisk" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3 col-sm-3 col-xs-12 control-label">Telephone 2 :</label>

                                          <div class="col-md-7">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                   <input class="form-control" type="text" name="cont_telephone_number2" id="cont_telephone_number2" placeholder="Telephone">

                                                   @if ($errors->has('cont_telephone_number2'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('cont_telephone_number2') }}</strong>

                                                   </span>

                                                   @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <select name="cont_telephone_type2" id="cont_telephone_type2" class="form-control" placeholder="">

                                                      <option value="Mobile">Mobile</option>

                                                      <option value="Home">Home</option>

                                                      <option value="Work">Work</option>

                                                      <option value="Office">Office</option>

                                                      <option value="Other">Other</option>

                                                   </select>

                                                   @if ($errors->has('cont_telephone_type2'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('cont_telephone_type2') }}</strong>

                                                   </span>

                                                   @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <input type="text" class="form-control" id="cont_telephone_ext2" readonly="" name="cont_telephone_ext2" placeholder="Extension">

                                                </div>

                                             </div>

                                          </div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3">Business Email :</label>

                                          <div class="col-md-7">

                                             <div class="row">

                                                <div class="col-md-8">

                                                   <input type="email" class="form-control" onkeyup="FillBilling1(this.form)" id="business_email" name="business_email" placeholder="Email">

                                                   @if ($errors->has('business_email'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('business_email') }}</strong>

                                                   </span>

                                                   @endif

                                                </div>

                                             </div>

                                          </div>

                                             <div class="col-md-1 purchase_estimate_date-asteriskbusiness_email error" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>  

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">Contact Person Name :</label>

                                          <div class="col-md-7">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                      <select name="contact_typename" id="contact_typename" onchange="checkasterisk('contact_typename');" class="form-control">
                                                         <option value="">Select</option>

                                                         <option value="mr">Mr.</option>

                                                         <option value="mrs">Mrs.</option>

                                                         <option value="miss">Miss.</option>

                                                      </select>

                                          

                                                   </div>

                                                   <div class="col-md-4  col-xs-4 {{ $errors->has('contact_fname') ? ' has-error' : '' }}">

                                                      <input type="text" name="contact_fname" id="contact_fname" onkeyup="checkasterisk('contact_fname');" class="form-control" placeholder="First Name">

                                                      @if ($errors->has('contact_fname'))

                                                      <span class="help-block">

                                                      <strong>{{ $errors->first('contact_fname') }}</strong>

                                                      </span>

                                                      @endif

                                                   </div>

                                                   <div class="col-md-4  col-xs-4 {{ $errors->has('contact_lname') ? ' has-error' : '' }}">

                                                      <input type="text" name="contact_lname" id="contact_lname" onkeyup="checkasterisk('contact_lname');" class="form-control" placeholder="Last Name">

                                                      @if ($errors->has('contact_lname'))

                                                      <span class="help-block">

                                                      <strong>{{ $errors->first('contact_lname') }}</strong>

                                                      </span>

                                                      @endif

                                                   </div>

                                                </div>

                                          </div>

                                          <div class="col-md-1 business_asterisk" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3 col-sm-3 col-xs-12 control-label">Contact Person Mobile :</label>

                                          <div class="col-md-7">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                   <input class="form-control" type="text" name="cont_mobile" id="cont_mobile" placeholder="Telephone" onkeyup="checkasterisk('cont_mobile');" maxlength="15" onkeypress="return isNumberKey(event)">

                                                   @if ($errors->has('cont_mobile'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('cont_mobile') }}</strong>

                                                   </span>

                                                   @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <select name="cont_mobile_type" id="cont_mobile_type" onkeyup="checkasterisk('cont_mobile_type');" class="form-control" placeholder="">

                                                      <option value="Mobile">Mobile</option>

                                                      <option value="Home">Home</option>

                                                      <option value="Work">Work</option>

                                                      <option value="Office">Office</option>

                                                      <option value="Other">Other</option>

                                                   </select>

                                                   @if ($errors->has('cont_mobile_type'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('cont_mobile_type') }}</strong>

                                                   </span>

                                                   @endif

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <input type="text" class="form-control" id="cont_mobile_ext" readonly="" name="cont_mobile_ext" placeholder="Extension">

                                                </div>

                                             </div>

                                          </div>

                                          <div class="col-md-1 busines_asterisk" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                       </div>

                                       <div class="form-tab email-box">

                                          <div class="col-md-7 col-md-offset-3" style="text-align: left !important;">

                                             <input type="checkbox" placeholder="" id="sameasbusiness" value="1" name="sameasbusiness" onclick="FillBilling(this.form)" class="form-group-checkbox" style="position: relative;top: 4px;">

                                             <label for="sameasbusiness" style="user-select: none; cursor:pointer;">Same as Business Email</label>

                                          </div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3">Email :</label>

                                          <div class="col-md-7">

                                             <div class="row">

                                                <div class="col-md-8">

                                                   <input type="email" class="form-control" id="email" name="email" placeholder="Email">

                                                   @if ($errors->has('email'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('email') }}</strong>

                                                   </span>

                                                   @endif

                                                </div>

                                             </div>

                                          </div>

                                       </div>

                                       
                                       <div class="row">

                                          <div class="col-md-12 col-xs-12">
                                             <ul class="pager wizard">
                                                <li class="next-step float_right"><a class="next_btn"  href="#step2" data-step="2" data-toggle="tab" id="nexttab" style="display: none;">Next >>></a></li>                                      
                                          </ul>
                                          </div>

                                       </div>
                                      
                                    </div>

                                    <div class="tab-pane" role="tabpanel" id="step2">

                                       <div class="form-tab">

                                          <label class="col-md-3 col-xs-12 control-label">Type of Insurance :</label>

                                          <div class="col-md-7 p-0">

                                             <input type="text" id="type_of_insurance1" class="form-control" placeholder="Type of Insurance" readonly>

                                          </div>

                                       </div>

                                       <div class="form-tab">
                                          <label class="col-md-3  col-xs-12 control-label">Type :</label>
                                          <div class="col-md-7 p-0" style="text-align: left;">
                                             <select class="form-control select-box" name="renewalduedate" id="effective_dates" style="width: 90%;">
                                                <option value="">Select</option>
                                                <option value="Due">Due</option>
                                                <option value="Renewal">Renewal</option>
                                             </select>
                                          </div>
                                       </div>

                                          <div class="form-tab" id="renewal_expiry_date_section" style="display: none;">
                                             <label class="col-md-3 col-xs-12 control-label">Renewal Expiry Date :</label>
                                             <div class="col-md-7 p-0">
                                                <input type="text" class="form-control datepicker opendate" placeholder="Renewal Expiry Date" name="renewal_expiry_date" id="renewal_expiry_date">
                                             </div>
                                          </div>

                                          <div class="form-tab" id="due_expiry_date_section" style="display: none;">
                                             <label class="col-md-3 col-xs-12 control-label">Due Date :</label>
                                             <div class="col-md-7 p-0">
                                                <input type="text" class="form-control datepicker opendate" placeholder="Due Date" name="due_expiry_date" id="due_expiry_date">
                                             </div>
                                          </div>
                                      
                                       <div class="form-tab">
                                          <label class="col-md-3 col-xs-12 control-label">Policy Effective Date :</label>
                                          <div class="col-md-7 p-0">
                                             <input type="text" class="form-control datepicker opendate" placeholder="Effective Date" name="effective_date" id="effective_date">
                                          </div>
                                       </div>
                                      <?php  $forms = DB::table('forms')->orderby('name', 'asc')->get(); ?>
                                      <div id="form-container">
                                       <div class="form-tab" style="position: relative;">
                                          <label class="col-md-3 col-xs-12 control-label">Form 1 :</label>
                                          <div class="col-md-7 p-0"style="text-align: left;">
                                             <select class="form-control select-box dropdowns" name="form_name" id="form_name" style="width: 90%;">
                                                   <option value="" data-description="">Select</option>
                                                   @foreach ($forms as $form)
                                                      <option value="{{ $form->name }}" data-description="{{ $form->description }}">
                                                      @if($form->formno) {{ $form->formno }} || @endif {{ $form->name }}
                                                      </option>
                                                   @endforeach
                                             </select>
                                             
                                             <a id="eye_icon" class="btn-action view-btn eye-icon" href="#" data-toggle="modal" data-target="#formDescriptionModal">
                                                <i class="fa fa-eye" aria-hidden="true" style="color: #0c80e3;" title="View Form"></i>
                                             </a>

                                             <a href="{{ url('Ganesh-Admin/forms')}}" title="Agreement Forms" style="position: absolute; right: -75px; top: 36%; transform: translateY(-50%);">
                                                <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                             </a>

                                             <!-- Plus Icon -->
                                                <a href="javascript:void(0);" id="plus_icon" style="position: absolute; right: -138px; top: 46%; transform: translateY(-50%); height: 30px; width: 50px; display: flex; align-items: center; justify-content: center; background-color: #f0f0f0; border-radius: 50%;">
                                                   <i class="fa fa-plus" title="Add Form"></i>
                                                </a>

                                                <!-- Container for new form fields -->
                                               


                                          </div>
                                          </div>
                                       </div>
                                       <div id="new_form_fields"></div>

                                       <!-- Bootstrap Modal -->
                                       <div class="modal fade" id="formDescriptionModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
                                          <div class="modal-dialog" role="document">
                                             <div class="modal-content">
                                                   <div class="modal-header" style="position: relative; justify-content: center;">
                                                      <h5 class="modal-title" id="modalTitle">Form View</h5>
                                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute;right: 19px;top: 10px;font-size: 30px;">
                                                         <span aria-hidden="true">&times;</span>
                                                      </button>
                                                   </div>
                                                   <div class="modal-body">
                                                      <p id="modalDescription">No description available.</p>
                                                   </div>
                                             </div>
                                          </div>
                                       </div>

                                       <div id="addIndividualsTable" >

                                          <div class="table-responsive">

                                             <table class="table table-hover table-bordered dataTable no-footer text-left" id="IndividualsDatatable">

                                                <thead class="table-thead">

                                                      <tr>

                                                         <th style="text-align: center;width:8%">State <span class="star-required">*</span></th>

                                                         <th style="text-align: center;width:5%">LOC # <span class="star-required">*</span></th>

                                                         <th style="text-align: center;width:19%">Name <span class="star-required">*</span></th>

                                                         <th style="text-align: center;width:14%">Date of Birth</th>

                                                         <th style="text-align: center;width:14%">Title / Relationship</th>

                                                         <th style="text-align: center;width:6%">Owner ship %</th>

                                                         <th style="text-align: center;width:17%">Duties</th>

                                                         <th style="text-align: center;width:10%">Inc/ Exc <span class="star-required">*</span></th>

                                                         <th style="text-align: center;width:9%">Class Code</th>

                                                         <th style="text-align: center;">Remuneration / Payroll <span class="star-required">*</span></th>

                                                         <th style="text-align: center;"></th>

                                                      </tr>

                                                </thead>

                                                <tbody id="IndividualsTableBody">

                                                   <tr id="IndividualsRecord">

                                                      <td style="text-align:center;vertical-align:top"><select name="individuals_state[]" id="individuals_state1"  data-country="countries_states1" data-state="GA" class="form-control statebond bfh-states individual_states individual_input"></select></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input" value="1" readonly name="individuals_loc[]" id="individuals_loc1"><small class="help-block" style="display:none;">This field is Required.</small></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input" name="individuals_name[]" id="individuals_name1"><small class="help-block" style="display:none;">This field is Required.</small></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control datepicker" name="individuals_dob[]" id="individuals_dob1"></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control" name="individuals_title[]" id="individuals_title1"></td>

                                                      <td style="text-align:center;vertical-align:top"><input type="number" class="form-control individuals_ownership" step="any" name="individuals_ownership[]" id="individuals_ownership1" onkeypress="return isNumberKey(event)"><small class="help-block" style="display:none;">Please enter a value less than or equal to 100.</small></td>

                                                      <td style="text-align:center;vertical-align:top"><textarea class="form-control individual_input" name="individuals_duties[]" id="individuals_duties1" style="height:80px !important;"></textarea></td>

                                                      <td style="text-align:center;vertical-align:top">

                                                         <select class="form-control individual_input individuals_incexc" name="individuals_incexc[]" id="individuals_incexc1">

                                                            <option value="">Select</option>

                                                            <option value="INC">INC</option>

                                                            <option value="EXC">EXC</option>

                                                         </select>

                                                         <small class="help-block" style="display:none;">This field is Required.</small>

                                                      </td>

                                                      <td style="text-align:center;vertical-align:top">

                                                         <select class="form-control individuals_classcode" name="individuals_classcode[]" id="individuals_classcode">

                                                            <option value="">Select</option>

                                                            @foreach($wccodes as $wccode)

                                                            <option value="{{$wccode->id}}" style="display:none" data-state='{{$wccode->state}}'>{{$wccode->code_no}}</option>

                                                            @endforeach

                                                         </select>

                                                      </td>

                                                      <td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input individuals_payroll" name="individuals_remuneration[]" id="individuals_remuneration1" onkeypress="return isNumberKey(event)"><small class="help-block" style="display:none;">This field is Required.</small></td>

                                                      <td style="text-align:center;vertical-align:top"><i style="margin-left:0px;cursor:pointer;" class="fa fa-trash RemoveRow"></i></td>

                                                   </tr>

                                                </tbody>

                                             </table>
                                          </div>
                                       </div>

                                        <div class="clearfix"></div>

                                        <div class="form-tab" id="ownershiperror" style="display:none;">

                                          <div class="col-md-12"><span class="help-block">Ownership Percentage should not be more than 100%.</span></div>

                                        </div>

                                        <!-- <div class="form-tab pull-right">

                                          <label class="col-md-12 control-label" style="display: flex;align-items: center;justify-content: end;"><strong>Total</strong> : <input readonly type="text" class="form-control" id="amountTotal" style="width: 12%;margin-left: 7px;text-align:right;"></label>

                                       </div> -->



                                       <!-- <div class="form-tab">

                                          <label class="col-md-3 col-xs-12 control-label">Remarks :</label>

                                          <div class="col-md-7 p-0">

                                             <textarea class="form-control" placeholder="Remarks" name="remarks" id="remarks" style="height:80px !important;"></textarea>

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
                                             <li class="next-step">
                                                <li class="prev-step float_left"><a class="prev_btn" data-step="1" href="#step1" data-toggle="tab"><<< Previous</a></li>
                                                <li class="next-step float_right"><a class="next_btn" data-step="3" href="#step3" data-toggle="tab">Next >>></a></li>
                                                </li>
                                             </ul>
                                          </div>
                                       </div>

                                    </div>

                                    <div class="tab-pane" role="tabpanel" id="step3">

                                       <div class="row">

                                          <div class="col-md-12">

                                          <?php  $insurancecompanys = DB::table('insurancecompany')->where('type', 'Insurance Company Wholesaler')->get(); ?>
                                       <div class="form-tab" style="position: relative;">
                                          <label class="col-md-3 col-xs-12 control-label">Send To :</label>
                                          <div class="col-md-7 p-0"style="text-align: left;">
                                             <select class="form-control select-box" name="insurance_company" id="insurance_company" style="width: 90%;">
                                                   <option value="" data-description="">Select</option>
                                                   @foreach ($insurancecompanys as $insurancecompany)
                                                      <option value="{{ $insurancecompany->company_name }}">
                                                      @if($insurancecompany->insuranceid) {{ $insurancecompany->insuranceid }} || @endif {{ $insurancecompany->company_name }}
                                                      </option>
                                                   @endforeach
                                             </select>
                                          
                                          </div>
                                       </div>

                                       <div class="form-tab" style="position: relative; margin-bottom: 30px !important; " >
                                          <label class="col-md-3 col-xs-12 control-label">Description (Body Of Email) :</label>
                                          <div class="col-md-7 p-0" style="text-align: left;">
                                             <textarea id="editor1" name="description" rows="10" cols="80"></textarea>
                                             <label class="col-md-2 col-xs-12 control-label attachment-label" style="margin-top: 20px;">Attachment :</label>
                                             <div class="col-md-9 p-0" id="formNameCheckboxContainer" style="margin-top: 10px; display: none;">
                                             </div>
                                          </div>
                                       </div>

                                          <ul class="pager wizard">

                                             <li class="next-step">

                                                <li class="prev-step float_left"><a class="prev_btn" data-step="2" href="#step2" data-toggle="tab"><<< Previous</a> </li>
                                               

                                                <li class="text-center" style="display: inline-block; margin-right: 10px;">
                                                   <button type="submit" class="btn_new_save" style="height: 30px !important;" id="btnSave" name="action" value="save">Save</button>
                                                </li>

                                                <li class="text-center btnsend" style="display: inline-block; background-color: #c98e0d !important;" id="btnSend">
                                                   <button type="submit" name="action" value="send" style="background: none; border: none; color: white; cursor: pointer;">Send</button>
                                                </li>
                                             
                                             <li>

                                          </ul>

                                          </div>

                                       </div>

                                    </div>

                                 </div>                              

                              </div>
                           </div>

                        </form>
                        <div class="">

                        <form role="form" method="post" class="" id="Customerregisterbond" action="{{route('quotebond.storebond')}}" >

                           {{csrf_field()}}
                           <input name="insurance_type_statebond" id="insurance_type_statebond"   hidden>
                           <input name="client_namebond" id="client_namebond"   hidden>
                           <input name="clientStatusbond" id="clientStatusbond"   hidden>
                           <input name="insurance_type_bond" id="insurancetypebond"   hidden>
                           

                           
                              <div id="QuoteFormbond" style="display:none;">

                                 <div class="navbar" style="margin-top:8px">

                                    <div class="navbar-inner tab-form" style="">

                                    <ul class="nav nav-pills nav-tabs" style="">
                                       <li class="active"><a href="#tab-applicant-info" data-toggle="tab">Applicant Information</a></li>
                                       <li><a href="#tab-bond-info" data-toggle="tab">Bond Information</a></li>
                                       <li><a href="#tab-result-submission" data-toggle="tab">Result / Submission</a></li>
                                    </ul>

                                    </div>

                                 </div>
                                    <select name="insurance_type_bond" id="insurance_type_bond" hidden>
                                       
                                    </select>
                                    <input name="type_of_industry_commercial_bond" id="type_of_industry_bond111"   hidden>

                                     
                                    
                                 
                                 <div class="tab-content">

                                    <div class="tab-pane active" id="tab-applicant-info">

                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">Company Name (Legal Name) :</label>

                                          <div class="col-lg-7 col-md-8">

                                             <input type="text" name="company_name_bond" id="company_name_bond" class="form-control name1" placeholder="Company Name" required>
                                       
                                          </div>
                                          <div class="col-md-1" style="display: flex;">
                                             <a href="" id="mylinkjumpicon"  title="Member" target="_blank" style="display: inline-block;">
                                             <img src="{{ s3_private_url('insuranceCompanylogo/Conv.png') }}" style="height: 20px;"></a>&nbsp;   
                                             <a href="#" class="refreshClientData" title="Refresh"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                          </div>
                                          <div class="col-lg-1 purchase_estimate_date-asteriskname1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                       </div>



                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">DBA Name :</label>

                                          <div class="col-lg-7 col-md-8">

                                             <input class="form-control name2" placeholder="DBA Name" name="dba_name_bond" id="dba_name_bond" required>

                                          </div>
                                           <div class="col-lg-1 purchase_estimate_date-asteriskname2 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">Physical Address :</label>

                                          <div class="col-lg-7 col-md-8">

                                             <textarea class="form-control" rows="1" placeholder="Address" name="cont_address_bond" id="cont_address_bond"></textarea>

                                          
                                          </div>

                                        
                                       </div>

                                       <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">

                                          <label class="col-md-3">Country :</label>

                                          <div class="col-lg-7 col-md-8">

                                             <div class="row">

                                                <div class="col-md-4">

                                                   <select name="cont_country_bond" id="countries_states1_bond" data-country="USA"  class="form-control bfh-countries countryIdbond" required>

                                                      <option value="">Select</option>

                                                      <option value="USA">USA</option>

                                                      <option value="India">India</option>

                                                   </select>

                                                </div>

                                             </div>

                                          </div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">City / State / Zip :</label>

                                          <div class="col-lg-7 col-md-8 name3">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                   <input type="text" name="cont_city_bond" id="cont_city_bond" onkeyup="checkasterisk('cont_city_bond')" class="form-control" placeholder="City">

                                                   

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <select  name="cont_state_bond" id="stateId_bond" data-country="countries_states1" class="form-control statebond bfh-states" placeholder="State">

                                                      

                                                   </select>

                                                  

                                                </div>

                                                <div class="col-md-4 col-xs-4">
                                                         <input type="text" id="cont_zip_bond" onkeyup="checkasterisk('cont_zip_bond')" name="cont_zip_bond" class="form-control" placeholder="Zip">
                                                      </div>

                                             </div>

                                          </div>

                                          <div class="col-lg-1 bness_asterisk error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">Telephone 1 :</label>

                                          <div class="col-lg-7 col-md-8 name4">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                   <input class="form-control" type="text" name="cont_telephone_number1" id="cont_telphone" placeholder="Telephone">

                                                   <input class="form-control" type="hidden" name="cont_fax" id="cont_fax">

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <select class="form-control" name="cont_telephone_type1_bond" id="cont_telephone_type1_bond">

                                                      <option value="Mobile">Mobile</option>

                                                      <option value="Home">Home</option>

                                                      <option value="Work">Work</option>

                                                      <option value="Office">Office</option>

                                                      <option value="Other">Other</option>

                                                   </select>

                                                  

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <input type="text" class="form-control" id="cont_telephone_ext1_bond" readonly="" name="cont_telephone_ext1_bond" placeholder="Extension">

                                                </div>

                                             </div>

                                          </div>

                                          <div class="col-lg-1 purchase_estimate_date-asteriskname4 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>


                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">Telephone 2 :</label>

                                          <div class="col-lg-7 col-md-8">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                   <input class="form-control" type="text" name="cont_telephone_number2_bond" id="cont_telephone_number2_bond" placeholder="Telephone">

                                                  

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <select name="cont_telephone_type2_bond" id="cont_telephone_type2_bond" class="form-control" placeholder="">

                                                      <option value="Mobile">Mobile</option>

                                                      <option value="Home">Home</option>

                                                      <option value="Work">Work</option>

                                                      <option value="Office">Office</option>

                                                      <option value="Other">Other</option>

                                                   </select>

                                                   

                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <input type="text" class="form-control" id="cont_telephone_ext2_bond" readonly="" name="cont_telephone_ext2_bond" placeholder="Extension">

                                                </div>

                                             </div>

                                          </div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3">Business Email :</label>

                                          <div class="col-lg-7 col-md-8">

                                             <div class="row">

                                                <div class="col-md-8">

                                                   <input type="email" class="form-control" onkeyup="FillBilling1(this.form)" id="business_email_bond" name="business_email_bond" placeholder="Email">

                                                  

                                                </div>

                                             </div>

                                          </div>

                                         
                                       </div>



                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">Contact Person Name :</label>

                                          <div class="col-lg-7 col-md-8 name5">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                      <select name="contact_typename_bond" id="contact_typename_bond" class="form-control">
                                                         <option value="">Select</option>

                                                         <option value="mr">Mr.</option>

                                                         <option value="mrs">Mrs.</option>

                                                         <option value="miss">Miss.</option>

                                                      </select>

                                          

                                                   </div>

                                                   <div class="col-md-4 col-xs-4 {{ $errors->has('contact_fname') ? ' has-error' : '' }}">

                                                      <input type="text" name="contact_fname_bond" id="contact_fname_bond" onkeyup="checkasterisk('contact_fname_bond')" class="form-control" placeholder="First Name">

                                                     

                                                   </div>

                                                   <div class="col-md-4 col-xs-4 {{ $errors->has('contact_lname') ? ' has-error' : '' }}">

                                                      <input type="text" name="contact_lname_bond" id="contact_lname_bond" onkeyup="checkasterisk('contact_lname_bond')" class="form-control" placeholder="Last Name">
                                                      
                                                   </div>

                                                </div>

                                          </div>

                                        <div class="col-lg-1 bisness_asterisk error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>


                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3 control-label">Contact Person Mobile :</label>

                                          <div class="col-lg-7 col-md-8">

                                             <div class="row">

                                                <div class="col-md-4 col-xs-4">

                                                   <input class="form-control" type="text" name="cont_mobile_bond" id="cont_mobile_bond" placeholder="Telephone">

                                                  
                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <select name="cont_mobile_type_bond" id="cont_mobile_type_bond" class="form-control" placeholder="">

                                                      <option value="Mobile">Mobile</option>

                                                      <option value="Home">Home</option>

                                                      <option value="Work">Work</option>

                                                      <option value="Office">Office</option>

                                                      <option value="Other">Other</option>

                                                   </select>

                                                   
                                                </div>

                                                <div class="col-md-4 col-xs-4">

                                                   <input type="text" class="form-control" id="cont_mobile_ext_bond" readonly="" name="cont_mobile_ext_bond" placeholder="Extension">

                                                </div>

                                             </div>

                                          </div>

                                         

                                       </div>

                                       <div class="form-tab  email-box">

                                       

                                          <div class="col-lg-7 col-md-8 col-md-offset-3">

                                            
                                             <input type="checkbox"  class="" value='1' name="sameasbusiness_bond" id="sameasbusiness_bond" onclick="FillPhical(this.form)">
                                             <label>Same as Business Email</label>

                                          </div>

                                       </div>

                                       <div class="form-tab">

                                          <label class="col-md-3">Email :</label>

                                          <div class="col-lg-7 col-md-8">

                                             <div class="row">

                                                <div class="col-md-8">

                                                   <input type="email" class="form-control" id="email_bond" name="email_bond" placeholder="Email">

                                                  

                                                </div>

                                             </div>

                                          </div>

                                       </div>

                                       <div class="row">

                                          <div class="col-md-12 col-xs-12">
                                             <ul class="pager wizard">
                                                <li class="next-step float_right"><a class="next_btn" href="#tab-bond-info" data-toggle="tab" id="nexttabbond" style="display: none;">Next >>></a></li>                                      
                                            </ul>
                                          </div>

                                       </div>

                                    </div>

                                    <div class="tab-pane " id="tab-bond-info">

                                       <div class="form-tab">                                    
                                          <!-- 
                                          <div class="col-md-7">
                                               <label class="col-md-3 control-label">Type of Bond :</label>
                                             <input type="text" id="type_of_insurance1_bond" class="form-control" placeholder="Type of Insurance" readonly>

                                          </div> -->
                                       

                                          <label class="col-md-3 control-label">Type of Bond:</label>
                                          <div class="col-lg-7 col-md-9">
                                             <div class="row">
                                                <div class="col-md-4 col-xs-4">
                                                   <input class="form-control" type="text" name="Type of Bond" id="typeofbond_info" placeholder="Type of Bond" readonly>
                                                   @if ($errors->has('cont_telephone_number2'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('cont_telephone_number2') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4 col-xs-4">
                                                   <input class="form-control" type="text" name="amount" id="state_int_hour_initial" placeholder="Amount">
                                                   @if ($errors->has('cont_telephone_type2'))
                                                   <span class="help-block">
                                                      <strong>{{ $errors->first('cont_telephone_type2') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4 col-xs-4">
                                                   <input type="text" class="form-control datepicker date-icon" id="effective_date_bond"  name="effective_date" placeholder="Effective date">
                                                </div>
                                                
                                             </div>

                                          </div>                             
                                       </div>

                                       <div class="form-tab">
                                          <label class="col-md-3 control-label">Who is requiring the Bind(Obligee) :</label>
                                          <div class="col-lg-7 col-md-8">
                                             <?php 
                                             $obligees=DB::table('quote_address')->get();
                                             ?>
                                              <select name="Obligee" id="Obligee_name" class="form-control" placeholder="" required>
                                                <option value="">Select</option>
                                                @foreach($obligees as $obligee)
                                                   <option value="{{$obligee->Obligee_name}}">{{$obligee->Obligee_name}}</option>
                                                @endforeach
                                             </select>
                                          </div>
                                          <div class="col-lg-1 purchase_estimate_date-asteriskObligee_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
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
                                            <input type="text"  id="sameasbusiness" value="" name="sameasbusinessadd"  class="form-control addresses">
                                          </div>
                                          
                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"></span></div>
                                       </div>
                                       <div class="form-tab">
                                          <label class="col-md-3 control-label">Address1 :</label>
                                          <div class="col-lg-7 col-md-9">
                                            <input type="text" placeholder="" id="sameasbusiness" value="" name="Obligee_address1"  class="form-control">
                                          </div>
                                          
                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"></span></div>
                                       </div>
                                       <div class="form-tab">
                                          <label class="col-md-3 control-label">Address2 :</label>
                                          <div class="col-lg-7 col-md-9">
                                            <input type="text" placeholder="" id="sameasbusiness" value="" name="obligee_address2"  class="form-control">
                                          </div>
                                          
                                          <div class="col-md-1" style="padding:0px;"><span class="Req_S"></span></div>
                                       </div>
                                       <div class="form-tab">               
                                                                                 
                                          <label class="col-md-3 control-label">City/State/Zip</label>
                                          <div class="col-lg-7 col-md-9">
                                             <div class="row">
                                                <div class="col-md-4 col-xs-4">
                                                   <input class="form-control" rows="1" placeholder="City" name="obilgee_city" id="bligee_city"/>
                                                </div>  
                                                <div class="col-md-4 col-xs-4">
                                                   <select name="obilgee_state" id="bligee_state" class="form-control-insu form-control" placeholder="State">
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
                                                </div> 
                                                <div class="col-md-4 col-xs-4">
                                                   <input type="text" id="bligee_zip" name="obilgee_zip" class="form-control" placeholder="Zip">                    
                                                </div>
                                             </div>
                                          </div>
                                       </div>   
                                       <div class="form-tab">
                                          <label class="col-md-3 control-label">Does Oblige require their own bond form?</label>
                                          <div class="col-md-3">
                                             <input type="checkbox" placeholder="" id="sameasbusiness" value="1" name="sameasbusiness" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                             <label class="if_yes">YES</label>                                                                                            
                                             <input type="checkbox" placeholder="" id="sameasbusiness" value="2" name="sameasbusiness" onclick="FillBilling(this.form)" class="form-group-checkbox">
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
                                       

                                          <label class="col-md-3 col-sm-3 col-xs-12 control-label">Data Business started</label>
                                          <div class="col-lg-7 col-md-9">
                                             <div class="row">
                                                <div class="col-md-3">
                                                   <input class="form-control datepicker date-icon" type="text" name="data_business_date1" id="data_business_date1" placeholder="mm/dd/yyyy">                                              
                                                   <span class="help-block">
                                                   <strong></strong>
                                                   </span>                                               
                                                </div>
                                                <div class="col-md-9" style="display: flex;column-gap: 5px;">                                                    
                                                   <span class="col-md-2 pad checkpart">
                                                      <input type="checkbox" placeholder="" id="individule" value="1" name="businesstype[]" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                      <label class="" for="individule">Individule</label>
                                                   </span>
                                                   <span class="col-md-2 pad checkpart">
                                                      <input type="checkbox" placeholder="" id="partnership" value="2" name="businesstype[]" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                      <label class="s" for="partnership">Partnership</label>
                                                   </span>
                                                   <span class="col-md-2 pad checkpart">
                                                      <input type="checkbox" placeholder="" id="corporation" value="3" name="businesstype[]" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                      <label class="" for="corporation">Corporation</label>
                                                   </span>
                                                   <span class="col-md-2 pad">
                                                      <input type="checkbox" placeholder="" id="s_crop" value="4" name="businesstype[]" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                      <label class="" for="s_crop">S crop</label>
                                                   </span>
                                                   <span class="col-md-2 pad">
                                                      <input type="checkbox" placeholder="" id="llp" value="5" name="businesstype[]" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                      <label for="llp">LLP</label>
                                                   </span>
                                                </div>
                                             </div>
                                          </div>                                                           
                                       </div>
                                       
                                       <div class="form-tab">
                                          <label class="col-md-3 col-sm-3 col-xs-12 control-label">Has the business or any principal involved:</label>
                                             <div class="col-md-2">
                                                <label>#yes, attach an explanation</label>
                                             </div>
                                              <div class="col-md-5">
                                                  <input id="info_yearwith" name="info_yearwith_bond" id="info_yearwith"   class="form-control" >
                                              </div>                                            
                                       </div>

                                       <div class="form-tab">
                                          <label class="col-md-3 col-xs-8 control-label">Have any outstanding collection items or liens?</label>
                                          <div class="col-md-4  col-xs-4">
                                             <span class="lines_checkbox ">  
                                                <input type="checkbox" placeholder="" id="outstanding" value="1" name="outstanding" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label class="if_yes" >YES</label>
                                                <input type="checkbox" placeholder="" id="outstanding" value="2" name="outstanding" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label>NO</label>
                                             </span>                                                                                      
                                          </div>   
                                       </div>

                                       <div class="form-tab">
                                          <label class="col-md-3  col-xs-8 control-label">Ever had any lawsuits or judgments against them?</label>
                                          <div class="col-md-3 col-xs-4">
                                            
                                             <span class="lines_checkbox ">  
                                                <input type="checkbox" placeholder="" id="prior_surety" value="1" name="lawsuits_or_judgments" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label class="if_yes">YES</label>
                                                <input type="checkbox" placeholder="" id="prior_surety" value="2" name="lawsuits_or_judgments" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label>NO</label>
                                             </span>                                        
                                          </div>
                                       </div>

                                       <div class="form-tab">
                                          <label class="col-md-3  col-xs-8 control-label">Ever failed in business or declared bankruptcy?</label>
                                          <div class="col-md-3 col-xs-4">
                                             
                                             <span class="lines_checkbox">  
                                                <input type="checkbox" placeholder="" id="prior_surety" value="1" name="business_or_declared" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label class="if_yes">YES</label>
                                                <input type="checkbox" placeholder="" id="prior_surety" value="2" name="business_or_declared" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label>NO</label>
                                             </span>
                                          </div>
                                       </div>

                                       <div class="form-tab">
                                          <label class="col-md-3  col-xs-8 control-label">Ever been refused a license or bond canceled or denied?</label>
                                          <div class="col-md-3  col-xs-4">
                                             <span class="lines_checkbox ">  
                                                <input type="checkbox" placeholder="" id="prior_surety" value="1" name="license_or_bond_cancelled" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label class="if_yes">YES</label>
                                                <input type="checkbox" placeholder="" id="prior_surety" value="2" name="license_or_bond_cancelled" onclick="FillBilling(this.form)" class="form-group-checkbox">
                                                <label>NO</label>
                                             </span>                                          
                                          </div>
                                       </div>
                                       <div class="row">
                                          <div class="col-md-12">
                                             <ul class="pager wizard">
                                                <li class="next-step">                                                 
                                                <li class="prev-step float_left"><a class="prev_btn" href="#tab-applicant-info" data-toggle="tab"><<< Previous</a></li>
                                                <li class="next-step float_right"><a class="next_btn" href="#tab-result-submission" data-toggle="tab">Next >>></a></li>
                                                </li>
                                             </ul>
                                          </div>
                                       </div>
                                    </div>

                                    

                                    <div class="tab-pane" id="tab-result-submission">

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
                                                         <input type="text" name="bankname" id="bankname" class="form-control">
                                                   </div>  
                                                   <label class="col-sm-2 col-xs-12 control-label">Bank Address:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="bankaddress" id="bankaddress" class="form-control">
                                                   </div>  
                                                    
                                                </div>
                                                
                                             </div>    
                                       </div> 
                                    
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Bank Contact Name:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="bankcontact" id="bankcontact" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Contact Phone Number:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="contactphone" id="contactphone" class="form-control">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Years with Bank:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="yearwithbank" id="yearwithbank" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Credit line:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="creditline" id="creditline" class="form-control">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Prior Surety?:</label>
                                                   <div class="col-sm-3">
                                                         <input type="checkbox" id="priorsurety" value="1" name="priorsurety" class="form-group-checkbox">
                                                         <label class="if_yes">YES</label>                                                                                            
                                                         <input type="checkbox" id="priorsurety" value="2" name="priorsurety" class="form-group-checkbox">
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
                                                         <input type="text" name="nameowner" id="nameowner" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Owner SSN:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="ssnowner" id="ssnowner" class="form-control">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Owner Email:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="emailowner" id="emailowner" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Owner DOB:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="dobowner" id="dobowner" class="form-control date-icon">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label"></label>
                                                   <div class="col-sm-3">
                                                         <input type="checkbox" id="ownrent" value="1" name="ownrent" class="form-group-checkbox">
                                                         <label class="if_yes">Own</label>                                                                                            
                                                         <input type="checkbox" id="ownrent" value="2" name="ownrent" class="form-group-checkbox">
                                                         <label>Rent</label>
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Home Address:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="addressowner" id="addressowner" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">City / State / Zip:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="cityowner" id="cityowner" class="form-control">
                                                   </div> 
                                                   <div class="col-sm-2">
                                                         <select type="text" name="stateowner" id="stateowner" class="form-control">
                                                            <option value="">Select</option>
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
                                                   </div>  
                                                   <div class="col-sm-3">
                                                         <input type="text" name="zipowner" id="zipowner" class="form-control">
                                                   </div>    
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Owner Phone:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="phoneowner" id="phoneowner" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Owner Spouse:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="spouseowner" id="spouseowner" class="form-control">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Net Worth $:</label>
                                                   <div class="col-sm-2 networthin">
                                                         <input type="text" name="networth" id="networth" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-1 col-xs-12 control-label businesso">Business Ownership %:</label>
                                                   <div class="col-sm-2 businessoin">
                                                         <input type="text" name="ownership" id="ownership" class="form-control">
                                                   </div>  
                                                   <label class="col-sm-1 col-xs-12 control-label yrsind">Yrs of industry experience:</label>
                                                   <div class="col-sm-2 yrsindinpu">
                                                         <input type="text" name="expindustry" id="expindustry" class="form-control">
                                                   </div>    
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Owner's Name:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="finname" id="finname" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Statement as of Date:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="findate" id="findate" class="form-control">
                                                   </div>     
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Cash on hand and in banks:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="cashonhand" id="cashonhand"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Accounts payable:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="accpay" id="accpay"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Savings Accounts:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="saveacc" id="saveacc"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Notes Payable to banks:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="notepay" id="notepay"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">IRA or retirement accounts:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="iraacc" id="iraacc"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Notes Payable to others (describe):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="notepayother" id="notepayother"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Accounts & Notes Receivable:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="receivable" id="receivable"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Installment Accounts (describe):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="insacc" id="insacc"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Life insurance (cash surrender value only):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="lifeins" id="lifeins"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Loan on Life Insurance:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="loanlife" id="loanlife"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Stocks & Bonds:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="stcbnd" id="stcbnd"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Unpaid taxes:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="untax" id="untax" data-type="currencyss"  class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Real Estate (homestead):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="homestd" id="homestd"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Mortgage on Homestead:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="morstd" id="morstd"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Real Estate (investments):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="invmnt" id="invmnt"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Mortgage on real estate investments:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="mrgivst" id="mrgivst"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Autos Toyota RAV4-2015:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="autosss" id="autosss"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Other Liabilities (describe):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="olibts" id="olibts"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Other personal property:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="opp" id="opp"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Total Liabilities:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="tl" id="tl"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       <div class="form-tab bdhinfo" style="display:none;">
                                             <div class="col-md-12">
                                                <div class="row">
                                                   <label class="col-sm-3 col-xs-12 control-label">Other Assets (describe):</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="oa" id="oa"  data-type="currencyss" class="form-control">
                                                   </div> 
                                                   <label class="col-sm-2 col-xs-12 control-label">Net Worth (Assets less liabilities)	:</label>
                                                   <div class="col-sm-3">
                                                         <input type="text" name="nw" id="nw"  data-type="currencyss" class="form-control">
                                                   </div>  
                                                </div>
                                                
                                             </div>    
                                       </div>
                                       
                                        <div class="tabing-main bondforms form-tab" style="display:none;">
                                          
                                       </div>

                                      
                                       

                                       <p id="form-description-display" class="form-tab" style="margin-top:15px; text-align:center; font-weight:bold; color:#444;"></p>
                  
                                       
                                          <div class="col-md-12">
                                          

                                             <ul class="pager wizard">
                                             <li class="next-step">
                                                
                                                <li class="prev-step float_left"><a class="prev_btn" href="#tab-bond-info" data-toggle="tab"><<< Previous</a></li>
                                                <li class="pull-right">	<button type="submit" class="btn_new_save">Save </button></li>
                                             </li>
                                                       
                                          </div>

                                       </div>

                                    </div>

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

      <!--model popup + -->

      <div class="modal fade" id="MyCustomModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

aria-labelledby="exampleModalLabel" aria-hidden="true">

<div class="modal-dialog" role="document" sty>

    <div class="modal-content">

        <div class="modal-header">

        <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

            <h4 class="modal-title col-md-4" style="text-align:center;"> Obligee's Add  </h4>

            <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

            <button type="button" class="close close-btn" data-dismiss="modal" >×</button>

            </button>

        </div>

        <form action="" method="post" name="typeofbondname_ajax" id="typeofbondname_ajax">
    {{ csrf_field() }}
    <div class="modal-body" style="width:100%">
        <div class="form-tab">
            <div class="col-md-12">
                <div class="row">
                    <label class="col-sm-3 col-xs-12 control-label">Obligee name:</label>
                    <div class="col-sm-8">
                        <input type="text" name="Obligee_name" id="Obligee_name" class="form-control quote" placeholder="Obligee's name">
                    </div>   
                    <div class="col-lg-1 purchase_estimate_date-asteriskquote error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                </div>
                 
            </div>    
        </div>  
        <div class="form-tab">
            <div class="btn-box">
                <ul>
                    <li><input type="button" class="btn_new_save" id="add_opt_bname" name="submit" value="Save"></li>
                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" onclick="reset_typeofbondname_ajax()">Cancel</a></li>
                </ul>
            </div>
        </div>
    </div>
</form>


    </div>

</div>

</div>


 <div  class="modal fade in" id="MyCustomModaledit"  role="dialog" >

<div class="modal-dialog" role="document">

    <div class="modal-content">

        <div class="modal-header">

        <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

            <h4 class="modal-title col-md-4" style="text-align:center;"> Obligee's Edit  </h4>

            <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

            <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

            </button>

        </div>
        <form action="" method="post" name="ajax1" id="ajax1">
    {{ csrf_field() }}
    <input type="hidden" name="id" id="id" value="{{ $obligee->id }}"> <!-- This should be removed if you don't want to use ID -->
    <div class="modal-body" style="width:100%">
        <div class="form-tab">
            <div class="col-md-12">
                <div class="row">
                    <label class="col-sm-3 col-xs-12 control-label">Obligee name:</label>
                    <div class="col-sm-9">
                        <input type="text" name="Obligee_name" id="Obligee_names" class="form-control" placeholder="Obligee's name" value="{{ $obligee->Obligee_name }}">
                    </div>   
                </div>
            </div>    
        </div>  
        <div class="form-tab">
            <div class="btn-box">
                <ul>
                    <li><input type="button" class="btn_new_save" id="save_changes" name="submit" value="Save"></li>
                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" onclick="reset_form()">Cancel</a></li>
                </ul>
            </div>
        </div>
    </div>
</form>


    </div>

</div>

</div>

<!--model popup - -->
<div class="modal fade" id="mycustomcatemodel" tabindex="-1" role="dialog" aria-hidden="true">

        
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header icon-header" style="background:#038ee0;">

                    <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                    <h4 class="modal-title col-md-4" style="text-align:center;color:#fff;">Obligee's list</h4>

                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                    </button>

                </div>
               
                <div class="modal-body" style="width:100%;">

                    <div class="curency curency_ref" id="div">

                          <div class="col-md-12" style="display: flex; justify-content: space-around;">

                            <div class="table-responsive" style="width: 100% !important;">

                                <table class="table table-bordered" id="sampleTable3categroybondinfo" style="margin-bottom: 20px !important;">

                                    <thead>

                                        <tr>
                                             <th>Name</th>
                                             <th>Action</th> 
                                        </tr>

                                    </thead>

                                    <tbody>
                                        <?php 
                                        $i=1;
                                        $typeofbondname = DB::table('quote_address')->get(); 
                                          foreach ($typeofbondname as $key => $value) {
                                        ?>

                                        <tr>
                                            <td>{{$value->Obligee_name}}</td>
                                            <td >

                                             <a class="btn-action btn-view-edit" style="background:transparent"  class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheetinli({{$value->id}})" data-id="{{$value->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a> 
                                             <a class="delete-quote-address" style="color:#000;" data-id="{{ $value->id }}"  ><span class="pull-right">

                                            <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span></a>
                                             
                                             </td> 
                                        </tr>
                                         <?php 
                                         $i++;
                                      } ?>
                                    </tbody>
                                </table><br/><br/>
                           </div>
                        </div>   
                    </div>

                   </div>
          </div>   
       </div>
</div>
      <script type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>

      <script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrap.validation.min.js')}}"></script>

<script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrapvalidator.min.js')}}"></script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/1000hz-bootstrap-validator/0.10.2/validator.min.js"></script>

<script>
    $(document).ready(function () {
        // Event listener for the Save button
        $('.addvalidation').click(function (e) {
            // Prevent the default form submission
            e.preventDefault();

            // Get the value of the Company Name field
            var companyName = $('#company_name_bond').val().trim();
            var dbaName = $('#dba_name_bond').val().trim();
            var cityName = $('#cont_city_bond').val().trim();
            var telephoneName = $('#cont_telphone').val().trim();
            var contactName = $('#contact_fname_bond').val().trim();
            var Obligee_name = $('#Obligee_name').val().trim();
            

            // Check if the Company Name field is empty
            if (companyName === '') {
                // Display an error message
                alert('Please enter Company Name (Legal Name).');
                // Prevent further execution of the form submission
                return;
            }

            if (dbaName === '') {
                // Display an error message
                alert('Please enter DBA Name.');
                // Prevent further execution of the form submission
                return;
            }

            if (cityName === '') {
                // Display an error message
                alert('Please enter City / State / Zip.');
                // Prevent further execution of the form submission
                return;
            }

            if (telephoneName === '') {
                // Display an error message
                alert('Please enter Telephone.');
                // Prevent further execution of the form submission
                return;
            }

            if (contactName === '') {
                // Display an error message
                alert('Please enter Contact Person Name.');
                // Prevent further execution of the form submission
                return;
            }

            if (Obligee_name === '') {
                // Display an error message
                alert('Please enter Obligee Name.');
                // Prevent further execution of the form submission
                return;
            }

            if (obilgee_city === '') {
                // Display an error message
                alert('Please enter Obligee Name.');
                // Prevent further execution of the form submission
                return;
            }

            if (obilgee_zip === '') {
                // Display an error message
                alert('Please enter Obligee Name.');
                // Prevent further execution of the form submission
                return;
            }

            $('#Customerregisterbond').submit();

        });
    });
</script>

<script type="text/javascript">   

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
 function getConvrsationsheetinli(id){
   
    $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
    });
    $.ajax({
    type: "post",
            url: "{{ route('editcovObligee') }}",
            data: {id:id},
            success: function(data)
            {
                console.log(data); 
                $('#bligee_id').val(data['id']);          
                $('#bligee_address').val(data['address']);
                $('#bligee_city').val(data['city']);
                $('#Obligee_name').val(data['Obligee_name']);
                $('#bligee_address1').val(data['address1']);
                $('#bligee_zip').val(data['zip']);
                $("#bligee_state option[value='" + data['state'] + "']").prop("selected", true);
                
                $('#MyCustomModaledit').modal('show');
            }
    });
    $('#mycustomcatemodel').modal('hide');
               // $('.modal-backdrop').hide();
    }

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

         var input_val = $(this).val().split(",").join("");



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

      var individual_row = '<tr><td style="text-align:center;vertical-align:top"><select name="individuals_state[]" class="form-control statebond individual_input newbindedstates">'+states+'</select><small class="help-block" style="display:none;">This field is Required.</small></td><td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input"  value="1" name="individuals_loc[]" id="individuals_loc1"><small class="help-block" style="display:none;">This field is Required.</small></td><td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input" name="individuals_name[]" id="individuals_name1"><small class="help-block" style="display:none;">This field is Required.</small></td><td style="text-align:center;vertical-align:top"><input type="text" class="form-control datepicker" name="individuals_dob[]" id="individuals_dob1"></td><td style="text-align:center;vertical-align:top"><input type="text" class="form-control" name="individuals_title[]" id="individuals_title1"></td><td style="text-align:center;vertical-align:top"><input type="number" class="form-control individuals_ownership" name="individuals_ownership[]" step="any" onkeypress="return isNumberKey(event)" id="individuals_ownership11"></td><td style="text-align:center;vertical-align:top"><textarea class="form-control" name="individuals_duties[]" id="individuals_duties1" style="height:80px !important;"></textarea></td><td style="text-align:center;vertical-align:top"><select class="form-control individuals_incexc individual_input" name="individuals_incexc[]" id="individuals_incexc1"><option value="">Select</option><option value="INC">INC</option><option value="EXC">EXC</option></select><small class="help-block" style="display:none;">This field is Required.</small></td><td style="text-align:center;vertical-align:top"><select class="form-control individuals_classcode" name="individuals_classcode[]" id="individuals_classcode1"><option value="">Select</option>  @foreach($wccodes as $wccode) <option value="{{$wccode->id}}" style="display:none" data-state="{{$wccode->state}}">{{$wccode->code_no}}</option>@endforeach </select></td><td style="text-align:center;vertical-align:top"><input type="text" class="form-control individual_input individuals_payroll" name="individuals_remuneration[]" onkeypress="return isNumberKey(event)" id="individuals_remuneration1"><small class="help-block" style="display:none;">This field is Required.</small></td><td style="text-align:center;vertical-align:top"><i style="margin-left:0px;cursor:pointer;" class="fa fa-trash RemoveRow"></i></td></tr>';

      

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







/* $(document).on('change','.bfh-countries',function() {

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

}); */

$('#countries_states1').on('change', function() {
      var countcode = $('#countries_states1').find(":selected").text();
      $.ajaxSetup({
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         }
      });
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

$(document).on('click', '.RemoveRow', function() {

   if(confirm('Are you sure you want to remove this row?'))

      {

         $(this).parent().parent().remove();

      }

 });

$('.residential').on('change',function() {

   $('.residential').not(this).prop('checked',false);

});

</script>



<script>

   $(".auto-main,.home-main,.auto-home-main,.boat-main,.renters-main,.others-main,.bond-main,.business-main,.workman-main,.professional-main,.investment-main,.motel-main").hide();

   $(document).on("focus", ".datepicker", function() {

      $(this).mask('99/99/9999');

   });
   $(document).on("focus", ".datepicker1", function() {

      $(this).mask('99/99/9999');

   });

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

})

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

function isNumberKey(evt) {

            var charCode = (evt.which) ? evt.which : evt.keyCode

            if (charCode > 31 && (charCode < 48 || charCode > 57))

                return false;

            return true;

        }

      
   $('#countries_states1').on('change', function() {
      var countcode = $('#countries_states1').find(":selected").text();
      $.ajaxSetup({
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         }
      });
      $.ajax({
         type: "post",
         url: "{{ route('statulist') }}",
         data: {
            countcode: countcode
         },
         success: function(response) {
            $('#stateold').hide();
            $('#stateId').show();
            $('#stateId').html(response.result);
         }
      });
   });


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

   



</script>



<script>



$(document).ready(function(){

   $('.bfh-countries').change();

   $('input').on('keyup',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      if(input != '' && input != '(___) ___-____' && input != '_____ _____')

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

         else if(name == 'cont_mobile')

         {

            var cont_mobile = $('#cont_mobile').val();

            if(cont_mobile !== '(___)-___-____')

            {

               $(this).parent().parent().parent().parent().find('.Req_S').hide();

            }

            else

            {

               $(this).parent().parent().parent().parent().find('.Req_S').show();

            }

         }

         else if(name == 'business_email')

         {

            $(this).parent().parent().parent().parent().find('.Req_S').hide();

         }

         else if(name == 'contact_lname' || name == 'contact_fname')

         {

            var contact_fname = $('#contact_fname').val();

            var contact_lname = $('#contact_lname').val();

            var contact_typename = $('#contact_typename').val();

            if(contact_fname !== '' && contact_lname !== '' && contact_typename !== '')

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

            $(this).parent().parent().find('.Req_S').hide();

         }

      }

      else

      {

         if(name == 'city' || name == 'zip' || name == 'cont_telephone_number1' || name == 'cont_mobile' || name == 'contact_lname' || name == 'contact_fname')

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

         else if(name == 'contact_typename')

         {

            var contact_fname = $('#contact_fname').val();

            var contact_lname = $('#contact_lname').val();

            var contact_typename = $('#contact_typename').val();

            if(contact_fname !== '' && contact_lname !== '' && contact_typename !== '')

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

   /* $(document).on('change','.countryId', function()

   	{

       var id = $(this).val();

       if(id=='USA')

       {       

            $("#cont_telephone_number1").mask("(999) 999-9999");

            $("#cont_telephone_number2").mask("(999) 999-9999");

            $("#cont_zip").mask("99999");

         

       }

       else if(id=='IND')

       {

            $("#cont_telephone_number1").mask("99999 99999");

            $("#cont_telephone_number2").mask("99999 99999");

            $("#cont_zip").mask("999999");

       }

   }); */

   $(document).on('change','.category', function()

   {

      

      //console.log('htm');

      var id = $(this).val();



   if(id=="Residential")

   {

      $('.ttt').text('Residential');

   }

   if(id=="Commercial")

   {

      $('.ttt').text('Commercial');

   }



      //alert(id);

      $.get('{!!URL::to('/getQuoteres')!!}?id='+id, function(data)

      {  

         $('#residential').empty();

        $('#residential').append('<option value="">Select</option>');

           $.each(data, function(index, subcatobj)

         {

            $('#residential').append('<option value="'+subcatobj.bondname+'">'+subcatobj.bondname+'</option>');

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

                cont_address: {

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

                cont_state: {

                    validators: {

                        notEmpty: {

                            message: 'This field is required.'

                        }

                    }

                },

              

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
                
                business_email: {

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

                     callback: {

                        message: 'This field is required.',

                        callback: function(value, validator) {

                              // Check if the value is not empty and not equal to a specific value

                              return value !== '' && value !== '(___) ___-____' && value !== '_____ _____'; // Modify the value accordingly

                        }

                     }



                    }

                },
           

                /* effective_date: {

               validators: {

               callback: {

                  message: 'This field is required.',

                  callback: function(value, validator) {

                        return value !== ''; // Modify the value accordingly

                  }

               }

               }

               }, */

                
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

                'individuals_loc[]': {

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

      $("#cont_mobile").on("change", function() {

            $('#cont_mobile').trigger('input');

               

      });

      $("#cont_zip").on("change", function() {

            $('#cont_zip').trigger('input');

               

      });



      $(".type_of_industry_commercial").hide();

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

      var client_name = $('.client_name').val(); 
       if(client_name) {
          $.ajax({
             url: "{{ url('/get-productname') }}", 
             type: "GET",
             data: { client_name: client_name },
             success: function(response) {
                let productName = response.productname ? response.productname.trim() : '';
                $("#type_of_industry option").each(function() {
                   if ($(this).text().trim() == productName) {
                         $(this).prop("selected", true).trigger('change');
                   }
                });
             }
          });
       } else {
          $("#type_of_industry").val("").trigger('change'); 
       }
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
 $('#insurance_type_bond').on('change',function() {

         $('#type_of_industry').val('');

         $('#type_of_insurance').val('');

         var type = $(this).val();

         var type_of_industry = $('#type_of_industry').val();

         var type_of_insurance = $('#type_of_insurance').val();

         if(type == 'Commercial')

         {
            $('#type_of_industry_commercial_bond').show();
            $('#IndustryTypeDiv_bond').show();
           // $('#InsuranceTypeDiv_bond').show();

         }

         else

         {

           // $(".type_of_industry_commercial").hide();

           // $("#type_of_industry_blank").show();

            //$('#IndustryTypeDiv_bond').hide();

          //  $('#InsuranceTypeDiv').hide();

         }

         

         

      });

      $('#IndustryTypeDiv_bond').on('change',function() {
         var type = $('#type_of_industry_bond').val();

          $.ajax({
           url: "{{ route('subcategoryajax') }}",
           dataType: 'html',
           data: { category_id : type },
           
           success: function(data) {
               $('#InsuranceTypeDiv_bond').show();
               $('#type_of_insurance_bond').html( data );
              
               
           }
        });
      }); 

  $('#type_of_insurance_bond').on('change',function() {
      var type = $(this).val();
     
      var typeincu=$('#type_of_insurance_bond option:selected').text();
      //alert();
      if(type !='')
      {
          $('#QuoteFormbond').show();
          $('#typeofbond_info').val(typeincu);
          $('#bondlist').addClass('lineunder');
      }
   
  });


      $('#type_of_industry').on('change',function() {

         var type_of_industry = $(this).val();

         

         $.get('{!!URL::to('getproduct')!!}?type_of_industry='+type_of_industry, function(data)

         {  

            if(data)

            {

               $('#type_of_insurance').html(data);

               $('#InsuranceTypeDiv').show();

               $('#type_of_insurance').val('');

               $('#type_of_insurance1').val('');

               var type = $('#insurance_type').val();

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

            }

         });

         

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

     

        $('select').on('change',function() {

         var valid = false;

         if($('#insurance_type').val() != '' && $('#company_name').val() != '' && $('#cont_address').val() != '' && $('#cont_city').val() != '' && $('#cont_zip').val() != '' && $('#cont_telephone_number1').val() != '' && $('#business_email').val() != '')

         {

            valid = true;

         }

      if(valid)

      {

         $('#step1_btn').removeClass('inactivebtn');

         $('#step1_btn').addClass('activebtn');

      }

   });

   $('#contact_lname').keyup('input',function(e){
    //alert('Changed!')
    $('#nexttab').show();
});

});

</script>



<script>

   function FillBilling(f) {

      if(f.sameasbusiness.checked == true) {

         f.email.value = f.business_email.value;  

         $('#email').attr('readonly','readonly');

      }

      else

      {

         f.email.value = '';

         $('#email').removeAttr('readonly');

      }

   }

   function FillBilling1(f) {

      if(f.sameasbusiness.checked == true) {

         f.email.value = f.business_email.value;  

         $('#email').attr('readonly','readonly');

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

                 });

});

</script>



<script type="text/javascript">

$(document).ready(function(){

    $('#residential').on('change', function() {

      if ( this.value == 'Auto Insurance')

      {

        $(".auto-main").show();

       // alert('sssss');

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

}
   $("#fav_language").change(function(){
 
      var val = $(this).val();
           if(val == 'Insurance')
           {
            $("#lineunder").show();
            $("#bondlist").hide();
            $("#bondstate").hide();
            $("#QuoteFormbond").hide();
           }
    });
 
    $("#fav_language")
    .change(function(){
   
            var val = $(this).val();
           if(val=='Bond')
           {
            $("#lineunder").hide();
            $("#bondlist").show();
            $("#bondstate").show();
            $("#QuoteForm").hide();
           }
     
    });
</script>

<!-- <script type="text/javascript">

   $(document).ready(function(){

      $('.datepicker')

        .datepicker({

            format: 'mm/dd/yyyy',

            todayHighlight :true,

            autoclose: true

        })

   });



</script> -->
 <!-- Include Bootstrap and jQuery JavaScript -->
 
 
 <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>

    <!-- <script>
        $(document).ready(function () {
            $('.next-step').click(function () {
                var activeTab = $('.nav-tabs .active');
                activeTab.next('li').find('a').tab('show');
            });

            $('.prev-step').click(function () {
                var activeTab = $('.nav-tabs .active');
                activeTab.prev('li').find('a').tab('show');
            });
        });


    </script> -->




<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    
    <!-- Initialize the date picker -->
    <script>
        $(document).ready(function () {
            // Target the input field by its ID "cont_telephone_number2" and apply the datepicker widget
            $('#data_business_date1').datepicker({
                dateFormat: 'mm/dd/yy', // Set the desired date format (MM/DD/YYYY)
                autoclose: true,        // Close the datepicker when a date is selected
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            // Target the input field by its ID "cont_telephone_number2" and apply the datepicker widget
            $('#effective_date_bond').datepicker({
                dateFormat: 'mm/dd/yy', // Set the desired date format (MM/DD/YYYY)
                autoclose: true,        // Close the datepicker when a date is selected
            });
        });
    </script>
     <script>
        $(document).ready(function () {
            // Target the input field by its ID "cont_telephone_number2" and apply the datepicker widget
            $('#dobowner').datepicker({
                dateFormat: 'mm/dd/yy', // Set the desired date format (MM/DD/YYYY)
                autoclose: true,        // Close the datepicker when a date is selected
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            // Target the input field by its ID "cont_telephone_number2" and apply the datepicker widget
            $('#findate').datepicker({
                dateFormat: 'mm/dd/yy', // Set the desired date format (MM/DD/YYYY)
                autoclose: true,        // Close the datepicker when a date is selected
            });
        });
    </script>

<script>
$(document).ready(function() {
  $('.select-box').select2();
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
});

$('#contact_fname_bond').change('input',function(e){
    //alert('Changed!')
    $('#nexttabbond').show();
});


$(document).ready(function() {
    $('#add_opt_bname').click(function() {
        var newopt = $('#Obligee_name').val();
        var duplicate = false;

        // Check if the option value is already in the select box
        $('#vendor_product option').each(function() {
            if ($(this).val() == newopt) {
                alert('Duplicate option, please enter a new one!');
                duplicate = true;
                return false; // Exit the each loop
            }
        });

        if (!duplicate) {
            $.ajax({
                type: "post",
                url: "{{ route('relatedname') }}",
                dataType: "json",
                data: $('#typeofbondname_ajax').serialize(),
                success: function(data) {
                    alert('Successfully Added');
                    location.reload();
                },
                
            });

            $('#MyCustomModal').modal('hide');
        }
    });
});

        
 //$('#add_opt_bname_Obligeeedit').click(function() { //alert();
 
 $(document).ready(function() {
    $('#save_changes').click(function() {
        // Collect form data
        var id = $('#id').val();
        var Obligee_name = $('#Obligee_names').val();
        var csrfToken = $('meta[name="csrf-token"]').attr('content'); // Fetch CSRF token from meta tag
  
        // Perform AJAX request
        $.ajax({
            type: "POST", // Use POST method
            url: "{{ route('updateObligeeeditdetails') }}", // Ensure this route is correct
            dataType: "json",
            data: {
                _token: csrfToken, // Include CSRF token
                id: id,
                Obligee_name: Obligee_name
            },
            success: function(response) {
                alert('Record Updated Successfully');
                console.log(response);
                location.reload(); // Reload the page to reflect changes
            },
            error: function(xhr) {
                console.error('An error occurred:', xhr.responseText);
                alert('An error occurred. Please try again.');
            }
        });
    });
});
</script>

<script>
      $(document).ready(function () {
        $('.delete-quote-address').click(function () {
            var id = $(this).data('id');
            
            var button = $(this); 

            if (confirm('Are you sure you want to delete this record?')) {
                $.ajax({
                    type: 'get', 
                    url: '{{ route("quote-address.destroy") }}',
                    data: {
                     id: id
                    },
                 
                    success: function (data) {
                        //alert(data.message);
                        $('#mycustomcatemodel').modal('hide');
                        $('.modal-backdrop').hide();
                    },
                    error: function (data) {
                        console.log(data);
                        alert('Something went wrong. Please try again.');
                    }
                });
            }
            
        });
    });

  var table10category = $('#sampleTable3categroybondinfo').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "autoWidth": false,
                    "columnDefs": [ {
                        "searchable": true,
                                           },
                    {
                        "searchable": false,
                   }
                    ],
                    "columns": [
                      { "width": '10%' },
                      { "width": '1%' },
                    
                  ],
               
                   

                } );
    
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const zipInput = document.getElementById('cont_zip_bond');
        
        zipInput.addEventListener('input', function() {
            const value = zipInput.value;
            const numericValue = value.replace(/\D/g, ''); // Remove non-numeric characters
            
            // Limit the input to a maximum of 5 characters
            const limitedValue = numericValue.slice(0, 5);
            
            // Set the cleaned value back to the input
            zipInput.value = limitedValue;
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const zipInput = document.getElementById('bligee_zip');
        
        zipInput.addEventListener('input', function() {
            const value = zipInput.value;
            const numericValue = value.replace(/\D/g, ''); // Remove non-numeric characters
            
            // Limit the input to a maximum of 5 characters
            const limitedValue = numericValue.slice(0, 5);
            
            // Set the cleaned value back to the input
            zipInput.value = limitedValue;
        });
    });
</script>
<script>

function FillPhical(f)

{

if (f.sameasbusiness_bond.checked == true) {

f.email_bond.value = f.business_email_bond.value;

f.physical_2.value = f.company_address2.value;

f.physical_city.value = f.company_city.value;

f.physical_zip.value = f.company_zip.value;

f.physical_state.value = f.company_state.value;

$('#physical_1').attr('readonly',true);

$('#physical_2').attr('readonly',true);

$('#physical_city').attr('readonly',true);

$('#physical_zip').attr('readonly',true);

$('#physical_state').attr('readonly',true);

} else

{

f.email_bond.value = '';

f.physical_2.value = '';

f.physical_city.value = '';

f.physical_zip.value = '';

f.physical_state.value = '';

$('#physical_1').removeAttr('readonly');

$('#physical_2').removeAttr('readonly');

$('#physical_city').removeAttr('readonly');

$('#physical_zip').removeAttr('readonly');

$('#physical_state').removeAttr('readonly');

$('#physical_state').removeAttr('style');



}

}

</script>

<script>
   $(document).ready(function(){
    $("#state_int_hour_initial").change(function(){
        var val = parseFloat($(this).val());
        if(isNaN(val))
        {
            val1='0.00';
        }else{
            val1=val;
        }
        $(this).val(val1.toFixed(2));

    });
});
   </script>
<script>

function checkasterisk(value) {
            if (value == "cont_city" || value == "cont_state" || value == "cont_zip") {
                var cont_city = $('#cont_city').val();
                var cont_state = $('#cont_state').val();
                var cont_zip = $('#cont_zip').val();
                if (cont_city.length > 0 && cont_state.length > 0 && cont_zip.length > 0) {
                    $('.businesasterisk').hide();
                } else {
                    $('.businesasterisk').show();
                }
            }
            else if (value == "cont_telephone_number1" || value == "cont_telephone_type1") {
                var cont_telephone_number1 = $('#cont_telephone_number1').val();
                var cont_telephone_type1 = $('#cont_telephone_type1').val();
                if (cont_telephone_number1.length > 0 && cont_telephone_type1.length > 0) {
                    $('.businessasterisk').hide();
                } else {
                    $('.businessasterisk').show();
                }
            }else if (value == "contact_typename" || value == "contact_fname" || value == "contact_lname") {
                var contact_typename = $('#contact_typename').val();
                var contact_fname = $('#contact_fname').val();
                var contact_lname = $('#contact_lname').val();
                if (contact_typename.length > 0 && contact_fname.length > 0 && contact_lname.length > 0) {
                    $('.business_asterisk').hide();
                } else {
                    $('.business_asterisk').show();
                }
            }
             else if (value == "cont_mobile" || value == "cont_mobile_type") {
                var cont_mobile = $('#cont_mobile').val();
                var cont_mobile_type = $('#cont_mobile_type').val();
                if (cont_mobile.length > 0 && cont_mobile_type.length > 0) {
                    $('.busines_asterisk').hide();
                } else {
                    $('.busines_asterisk').show();
                }
            }else if (value == "cont_address") {
                var cont_address = $('#cont_address').val();
                if (cont_address.length > 0) {
                    $('.bussines_asterisk').hide();
                } else {
                    $('.bussines_asterisk').show();
                }
            }else if (value == "cont_city_bond" || value == "cont_zip_bond") {
                var cont_city_bond = $('#cont_city_bond').val();
                var cont_zip_bond = $('#cont_zip_bond').val();
                if (cont_city_bond.length > 0 && cont_zip_bond.length > 0) {
                    $('.bness_asterisk').hide();
                } else {
                    $('.bness_asterisk').show();
                }
            }else if (value == "contact_fname_bond" || value == "contact_lname_bond") {
                var contact_fname_bond = $('#contact_fname_bond').val();
                var contact_lname_bond = $('#contact_lname_bond').val();
                if (contact_fname_bond.length > 0 && contact_lname_bond.length > 0) {
                    $('.bisness_asterisk').hide();
                } else {
                    $('.bisness_asterisk').show();
                }
            }

        }

        $(document).ready(function() {
            $('#cont_city').on('input', function() {
                checkasterisk('cont_city');
            });

            $('#cont_state').on('change', function() {
                checkasterisk('cont_state');
            });
             $('#cont_zip').on('input', function() {
                checkasterisk('cont_zip');
            });

            $('#cont_telephone_number1').on('input', function() {
                checkasterisk('cont_telephone_number1');
            });
            $('#cont_telephone_type1').on('change', function() {
                checkasterisk('cont_telephone_type1');
            });
             $('#contact_typename').on('change', function() {
                checkasterisk('contact_typename');
            });

            $('#contact_fname').on('input', function() {
                checkasterisk('contact_fname');
            });
            $('#contact_lname').on('input', function() { 
                checkasterisk('contact_lname');
            });
            $('#cont_mobile').on('input', function() {
                checkasterisk('cont_mobile');
            });
            $('#cont_mobile_type').on('change', function() { 
                checkasterisk('cont_mobile_type');
            });
            $('#cont_city_bond').on('input', function() {
                checkasterisk('cont_city_bond');
            });
            $('#cont_zip_bond').on('input', function() { 
                checkasterisk('cont_zip_bond');
            });
            $('#contact_fname_bond').on('input', function() {
                checkasterisk('contact_fname_bond');
            });
            $('#contact_lname_bond').on('input', function() { 
                checkasterisk('contact_lname_bond');
            });
        });

   $('.type1').change(function(e) {
      $('.purchase_estimate_date-asterisktype1').hide();
   });
   $('.type2').change(function(e) {
      $('.purchase_estimate_date-asterisktype2').hide();
   });
   $('.type3').change(function(e) {
      $('.purchase_estimate_date-asterisktype3').hide();
   });
   $('.type4').change(function(e) {
      $('.purchase_estimate_date-asterisktype4').hide();
   });
   $('.type5').change(function(e) {
      $('.purchase_estimate_date-asterisktype5').hide();
   });
    $('.name1').keyup(function(e) {
      $('.purchase_estimate_date-asteriskname1').hide();
   });
     $('.name2').keyup(function(e) {
      $('.purchase_estimate_date-asteriskname2').hide();
   });
       $('.name4').change(function(e) {
      $('.purchase_estimate_date-asteriskname4').hide();
   });
        $('.name5').change(function(e) {
      $('.purchase_estimate_date-asteriskname5').hide();
   });
         $('#company_name').keyup(function(e) {
      $('.purchase_estimate_date-asteriskcompany_name').hide();
   });
        $('#business_email').keyup(function(e) {
      $('.purchase_estimate_date-asteriskbusiness_email').hide();
   });
   $('.quote').keyup(function(e) {
      $('.purchase_estimate_date-asteriskquote').hide();
   });
   $('#effective_date').change(function(e) {
      $('.purchase_estimate_date-asteriskeffective_date').hide();
   });
   $('#Obligee_name').change(function(e) {
      $('.purchase_estimate_date-asteriskObligee_name').hide();
   });


   $(document).ready(function() {  
    // Get the formation date from PHP
    var formationDate = "{{ Auth::user()?->date_of_formation ? date('m/d/Y',strtotime(Auth::user()->date_of_formation)) : '' }}";
    // Listen for changes in the input field (assuming the calendar updates the input)
    $(".opendate").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
       
        
      // Convert selectedDate and formationDate to Date objects
      var selectedDateObject = new Date(selectedDate);
      var formationDateObject = new Date(formationDate);

      // Compare the selected date with the formation date
      if (selectedDateObject.getTime() < formationDateObject.getTime()) {
         // Clear the input value
         $(this).val('');
         
         // Display an alert message
         alert("Cannot add before this date: {{ Auth::check() && Auth::user()->date_of_formation ? date('m/d/Y',strtotime(Auth::user()->date_of_formation)) : 'N/A' }}");
      }
    });
});

document.getElementById('effective_date').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
}); 

document.getElementById('due_expiry_date').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
}); 


document.getElementById('renewal_expiry_date').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
}); 

</script> 
<script>
    function nextStep() {
        // Get the current active tab
        var currentTab = document.querySelector('.tab-pane.fade.active');
        
        // Get the next tab
        var nextTab = currentTab.nextElementSibling;
        
        if (nextTab) {
            // Remove the active class from the current tab
            currentTab.classList.remove('active');
            currentTab.classList.remove('show');

            // Add the active class to the next tab
            nextTab.classList.add('active');
            nextTab.classList.add('show');
        }
    }

    
</script>
  
<script>
$('#clientStatus').on('change', function() {
    var clientStatus = $(this).val();
    if (clientStatus == "YES") {
        $('#clientTab').show();
        $('#company_name_bond').prop('readonly', true);
        $('#dba_name_bond').prop('readonly', true);
        $('#cont_address_bond').prop('readonly', true);
        $('#countries_states1_bond').prop('disabled', true);
        $('#cont_city_bond').prop('readonly', true);
        $('#stateId_bond').prop('disabled', true);
        $('#cont_zip_bond').prop('readonly', true);
        $('#cont_telphone').prop('readonly', true);
        $('#cont_telephone_type1_bond').prop('disabled', true);
        $('#cont_telephone_ext1_bond').prop('readonly', true);
        $('#cont_telephone_number2_bond').prop('readonly', true);
        $('#cont_telephone_type2_bond').prop('disabled', true);
        $('#cont_telephone_ext2_bond').prop('readonly', true);
        $('#business_email_bond').prop('readonly', true);
        $('#contact_typename_bond').prop('disabled', true);
        $('#contact_fname_bond').prop('readonly', true);
        $('#contact_lname_bond').prop('readonly', true);
        $('#cont_mobile_bond').prop('readonly', true);
        $('#cont_mobile_type_bond').prop('disabled', true);
        $('#cont_mobile_ext_bond').prop('readonly', true);
        $('#email_bond').prop('readonly', true);

        $('#company_name').prop('readonly', true);
        $('#dba_name').prop('readonly', true);
        $('#cont_address').prop('readonly', true);
        $('#countries_states1').prop('disabled', true);
        $('#cont_city').prop('readonly', true);
        $('#cont_state').prop('disabled', true);
        $('#cont_zip').prop('readonly', true);
        $('#cont_telephone_number1').prop('readonly', true);
        $('#cont_telephone_type1').prop('disabled', true);
        $('#cont_telephone_ext1').prop('readonly', true);
        $('#cont_telephone_number2').prop('readonly', true);
        $('#cont_telephone_type2').prop('disabled', true);
        $('#cont_telephone_ext2').prop('readonly', true);
        $('#business_email').prop('readonly', true);
        $('#contact_typename').prop('disabled', true);
        $('#contact_fname').prop('readonly', true);
        $('#contact_lname').prop('readonly', true);
        $('#cont_mobile').prop('readonly', true);
        $('#cont_mobile_type').prop('disabled', true);
        $('#cont_mobile_ext').prop('readonly', true);
        $('#email').prop('readonly', true);

        $('#mylinkjumpsinsurance').show();
        $('#mylinkjumpicon').show();
        $('.refreshClientData').show();

    } else {
        $('#clientTab').hide();
        $('.mainTab').show();
        $('.mainTab').addClass('active');
        $('#company_name_bond').prop('readonly', false);
        $('#dba_name_bond').prop('readonly', false);
        $('#cont_address_bond').prop('readonly', false);
        $('#countries_states1_bond').prop('disabled', false);
        $('#cont_city_bond').prop('readonly', false);
        $('#stateId_bond').prop('disabled', false);
        $('#cont_zip_bond').prop('readonly', false);
        $('#cont_telphone').prop('readonly', false);
        $('#cont_telephone_type1_bond').prop('disabled', false);
        $('#cont_telephone_ext1_bond').prop('readonly', false);
        $('#cont_telephone_number2_bond').prop('readonly', false);
        $('#cont_telephone_type2_bond').prop('disabled', false);
        $('#cont_telephone_ext2_bond').prop('readonly', false);
        $('#business_email_bond').prop('readonly', false);
        $('#contact_typename_bond').prop('disabled', false);
        $('#contact_fname_bond').prop('readonly', false);
        $('#contact_lname_bond').prop('readonly', false);
        $('#cont_mobile_bond').prop('readonly', false);
        $('#cont_mobile_type_bond').prop('disabled', false);
        $('#cont_mobile_ext_bond').prop('readonly', false);
        $('#email_bond').prop('readonly', false);

        $('#company_name').prop('readonly', false);
        $('#dba_name').prop('readonly', false);
        $('#cont_address').prop('readonly', false);
        $('#countries_states1').prop('disabled', false);
        $('#cont_city').prop('readonly', false);
        $('#cont_state').prop('disabled', false);
        $('#cont_zip').prop('readonly', false);
        $('#cont_telephone_number1').prop('readonly', false);
        $('#cont_telephone_type1').prop('disabled', false);
        $('#cont_telephone_ext1').prop('readonly', false);
        $('#cont_telephone_number2').prop('readonly', false);
        $('#cont_telephone_type2').prop('disabled', false);
        $('#cont_telephone_ext2').prop('readonly', false);
        $('#business_email').prop('readonly', false);
        $('#contact_typename').prop('disabled', false);
        $('#contact_fname').prop('readonly', false);
        $('#contact_lname').prop('readonly', false);
        $('#cont_mobile').prop('readonly', false);
        $('#cont_mobile_type').prop('disabled', false);
        $('#cont_mobile_ext').prop('readonly', false);
        $('#email').prop('readonly', false);

        $('#mylinkjumpsinsurance').hide();
        $('#mylinkjumpicon').hide();
        $('.refreshClientData').hide();
    }
});
</script>
<!-- <script>
$(document).ready(function() {
    // When the element with the id 'insurance_type_state' changes, trigger the AJAX request
    $('#insurance_type_state').on('change', function() {
    $('#bondTab').show();
        var insurance_type_state = $(this).val();
        $.ajax({
            url: "{{ route('get.type') }}",
            method: "get",
            data: { insurance_type_state: insurance_type_state },
            success: function(response) {
                var data = response.data; 
                
                // Clear the existing options in the select dropdown
                $('#type_of_industry_bond').empty().append('<option value="">Select</option>');

                // Append new options based on the response
                $.each(data, function(index, value) {
                    $('#type_of_industry_bond').append('<option value="' + value + '">' + value + '</option>');
                });

                // Show the select element if it was hidden
                $('#type_of_industry_bond').show();
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error: " + status + error);
            }
        });
    });
});
</script> -->

<script>
$(document).ready(function() {
    // When the element with id 'insurance_type_state' changes
    $('#insurance_type_state').on('change', function() {
        // Show the 'bondTab' element
        $('#bondTab').show();
    });
});
</script>

<script>
$(document).ready(function() {
    // Check the initial selected client status and set form fields accordingly
    var clientStatus = $('#clientStatus').val();
    handleClientStatus(clientStatus);

    // Event listener for changes in the radio buttons
    $('#clientStatus').on('change', function() {
        var clientStatus = $(this).val();
        handleClientStatus(clientStatus);
    });

    // Event listener for changes in the client name dropdown
    $('#client_name').on('change', function() {
        var clientStatus = $('#clientStatus').val();
        if(clientStatus === "YES") {
           $('.mainTab').show();
           $('.mainTab').addClass('active');
            var client_name = $(this).val();
            $.ajax({
                url: "{{ route('get.client_name') }}",
                method: "get",
                data: { client_name: client_name },
                success: function(response) {
                    var data = response.data; 
                    $.each(data, function(index, item) {
                        // Populate the fields with data from the AJAX response
                        $('#company_name').val(item.company_name);
                        $("#dba_name").val(item.business_name);
                        $("#cont_address").val(item.address);
                        $("#countries_states1").val(item.country);
                        $("#cont_city").val(item.city);
                        $("#cont_state").val(item.state);
                        $("#cont_zip").val(item.zip);
                        $("#cont_telephone_number1").val(item.telephone1);
                        $("#cont_telephone_type1").val(item.telephone1type);
                        $("#cont_telephone_ext1").val(item.telephone1ext);
                        $("#cont_telephone_number2").val(item.telephone2);
                        $("#cont_telephone_type2").val(item.telephone2type);
                        $("#cont_telephone_ext2").val(item.telephone2ext);
                        $("#business_email").val(item.email);
                        $("#contact_fname").val(item.fname);
                        $("#contact_lname").val(item.lname);
                        $("#cont_mobile").val(item.telephone1);
                        $("#cont_mobile_type").val(item.telephone1type);
                        $("#cont_mobile_ext").val(item.telephone1ext);

                        $('#company_name_bond').val(item.company_name);
                        $("#dba_name_bond").val(item.business_name);
                        $("#cont_address_bond").val(item.address);
                        $("#countries_states1_bond").val(item.country);
                        $("#cont_city_bond").val(item.city);
                        $("#stateId_bond").val(item.state);
                        $("#cont_zip_bond").val(item.zip);
                        $("#cont_telphone").val(item.telephone1);
                        $('#cont_fax').val(item.fax);
                        $("#cont_telephone_type1_bond").val(item.telephone1type);
                        $("#cont_telephone_ext1_bond").val(item.telephone1ext);
                        $("#cont_telephone_number2_bond").val(item.telephone2);
                        $("#cont_telephone_type2_bond").val(item.telephone2type);
                        $("#cont_telephone_ext2_bond").val(item.telephone2ext);
                        $("#business_email_bond").val(item.email);
                        $("#contact_fname_bond").val(item.fname);
                        $("#contact_lname_bond").val(item.lname);
                        $("#cont_mobile_bond").val(item.telephone1);
                        $("#cont_mobile_type_bond").val(item.telephone1type);
                        $("#cont_mobile_ext_bond").val(item.telephone1ext);

                        var baseURL = window.location.origin + '/live/Ganesh-Admin/customer/';

                        var dynamicURL = baseURL + item.id + '/edit';
                        if (document.getElementById("mylinkjumpicon")) {
                           document.getElementById("mylinkjumpicon").href = dynamicURL;
                        }

                        var dynamicinsURL = baseURL + item.id + '/edit';
                        if (document.getElementById("mylinkjumpsinsurance")) {
                           document.getElementById("mylinkjumpsinsurance").href = dynamicinsURL;
                        }
                        
                        // Hide asterisks for required fields
                        $(".purchase_estimate_date-asteriskcompany_name").hide();
                        $(".bussines_asterisk").hide();
                        $(".businesasterisk").hide();
                        $(".businessasterisk").hide();
                        $(".purchase_estimate_date-asteriskbusiness_email").hide();
                        $(".business_asterisk").hide();
                        $(".busines_asterisk").hide();
                        $("#nexttab").show();


                        $(".purchase_estimate_date-asteriskname1").hide();
                        $(".purchase_estimate_date-asteriskname2").hide();
                        $(".bness_asterisk").hide();
                        $(".purchase_estimate_date-asteriskname4").hide();
                        $(".bisness_asterisk ").hide();
                        $("#nexttabbond").show();
                    });
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error: " + status + error);
                }
            });
        } 
    });

    // Function to handle client status
    function handleClientStatus(status) {
        if(status === "No") {
            // Clear all fields if the user is not a client
            $('#company_name, #dba_name, #cont_address, #countries_states1, #cont_city, #cont_state, #cont_zip, #cont_telephone_number1, #cont_telephone_type1, #cont_telephone_ext1, #cont_telephone_number2, #cont_telephone_type2, #cont_telephone_ext2, #business_email, #contact_fname, #contact_lname, #cont_mobile, #cont_mobile_type, #cont_mobile_ext, #email').val('');
            $('#company_name_bond, #dba_name_bond, #cont_address_bond, #countries_states1_bond, #cont_city_bond, #stateId_bond, #cont_zip_bond, #cont_telphone, #cont_telephone_type1_bond, #cont_telephone_ext1_bond,#cont_telephone_number2_bond, #cont_telephone_type2_bond, #cont_telephone_ext2_bond, #business_email_bond, #contact_fname_bond, #contact_lname_bond, #cont_mobile_bond, #cont_mobile_type_bond, #cont_mobile_ext_bond, #email_bond').val('');

            // Show required asterisk indicators
            $(".purchase_estimate_date-asteriskcompany_name").show();
            $(".bussines_asterisk").show();
            $(".businesasterisk").show();
            $(".businessasterisk").show();
            $(".purchase_estimate_date-asteriskbusiness_email").show();
            $(".business_asterisk").show();
            $(".busines_asterisk").show();
            $("#email").removeAttr('readonly');
            $("#sameasbusiness").prop('checked', false);
            $("#nexttab").hide();


            $(".purchase_estimate_date-asteriskname1").show();
            $(".purchase_estimate_date-asteriskname2").show();
            $(".bness_asterisk").show();
            $(".purchase_estimate_date-asteriskname4").show();
            $(".bisness_asterisk ").show();
            $("#email_bond").removeAttr('readonly');
            $("#sameasbusiness_bond").prop('checked', false);
            $("#nexttabbond").hide();
             
        }
    }
});
</script>

<script>
$(document).ready(function() {
    // Event listener for changes in the select with ID type_of_industry_bond111
    $('#type_of_industry_bond').on('change', function() {
        // Get the selected value
        var selectedValue = $(this).val();
        // Set the selected value to the type_of_industry_bond select
        $('#type_of_industry_bond111').val(selectedValue);
    });
});
$(document).ready(function() {
    // Event listener for changes in the select with ID type_of_industry_bond111
    $('#clientStatus').on('change', function() {
        // Get the selected value
        var selectedValue = $(this).val();
        // Set the selected value to the type_of_industry_bond select
        $('#clientStatusbond').val(selectedValue);
    });
});
$(document).ready(function() {
    // Event listener for changes in the select with ID type_of_industry_bond111
    $('#clientStatus').on('change', function() {
        // Get the selected value
        var selectedValue = $(this).val();
        // Set the selected value to the type_of_industry_bond select
        $('#clientStatusbond').val(selectedValue);
    });
});
$(document).ready(function() {
    // Event listener for changes in the select with ID type_of_industry_bond111
    $('#client_name').on('change', function() {
        // Get the selected value
        var selectedValue = $(this).val();
        // Set the selected value to the type_of_industry_bond select
        $('#client_namebond').val(selectedValue);
    });
});
$(document).ready(function() {
    // Event listener for changes in the select with ID type_of_industry_bond111
    $('#insurance_type_state').on('change', function() {
        // Get the selected value
        var selectedValue = $(this).val();
        // Set the selected value to the type_of_industry_bond select
        $('#insurance_type_statebond').val(selectedValue);
    });
});
$(document).ready(function() {
    // Event listener for changes in the select with ID type_of_industry_bond111
    $('#insurance_type_bond').on('change', function() {
        // Get the selected value
        var selectedValue = $(this).val();
        // Set the selected value to the type_of_industry_bond select
        $('#insurancetypebond').val(selectedValue);
    });
});
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
$(document).on('change', '.countrysId', function() {
   var id = $(this).val();
   
   if (id === 'USA') {
      // Apply USA format
      $(".phone").mask("(999) 999-9999");
      $("#cont_telephone_number1").mask("(999) 999-9999");
      $("#cont_telephone_number2").mask("(999) 999-9999");
      $("#cont_mobile").mask("(999) 999-9999");
      $("#phoneowner").mask("(999) 999-9999");
      $('#zipowner').mask("99999");
      
   } else if (id === 'IND') {
      // Apply India format: 99999 99999
      $(".phone").mask("9999999999");
      $("#cont_telephone_number1").mask("9999999999");
      $("#cont_telephone_number2").mask("9999999999");
      $("#cont_mobile").mask("9999999999");
      $("#phoneowner").mask("9999999999");
      $('#zipowner').mask("99999");
   }
});
</script> 

<!-- jQuery Script -->
<script>
   $(document).ready(function(){
      $(".client_name").change(function(){
         var client_name = $(this).val(); 
         if(client_name) {
            $.ajax({
               url: "{{ url('/get-productname') }}", 
               type: "GET",
               data: { client_name: client_name },
               success: function(response) {
                  let productName = response.productname ? response.productname.trim() : '';
                  $("#type_of_industry option").each(function() {
                     if ($(this).text().trim() == productName) {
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
    $("#effective_dates").change(function () {
        var selectedValue = $(this).val();

        if (selectedValue === "Renewal") {
            $("#renewal_expiry_date_section").show();
            $("#due_expiry_date_section").hide();

        } else if (selectedValue === "Due") {
            $("#due_expiry_date_section").show();
            $("#renewal_expiry_date_section").hide();
        } else {
            $("#renewal_expiry_date_section, #due_expiry_date_section").hide();
        }
    });
});
</script>

 <script>
   $(document).ready(function () {
      $("#eye_icon").click(function () {
    var selectedOption = $("#form_name option:selected"); 
    var formDescription = $.trim(selectedOption.data("description")) || "No description available."; 
    
    $("#modalDescription").html(formDescription); 
});
   });
</script>

<script>
 $(document).on('change', '.countryIdbond', function() {
   var id = $(this).val();
   
   if (id === 'USA') {
      // Apply USA format
      $(".phone").mask("(999) 999-9999");
      $("#cont_telphone").mask("(999) 999-9999");
      $("#cont_telephone_number2_bond").mask("(999) 999-9999");
      $("#cont_mobile_bond").mask("(999) 999-9999");
      $("#contactphone").mask("(999) 999-9999");
      
   } else if (id === 'IND') {
      // Apply India format: 99999 99999
      $(".phone").mask("9999999999");
      $("#cont_telphone").mask("9999999999");
      $("#cont_telephone_number2_bond").mask("9999999999");
      $("#cont_mobile_bond").mask("9999999999");
      $("#contactphone").mask("9999999999");
   }
}); 

</script> 
<script src="js/jquery.mask.min.js"></script>

<script>
$(document).ready(function () {
   var selectedForms = [];
   var formCount = 1;

   $('.dropdowns').select2();

   // Function to Handle Dropdown Change
   function handleDropdownChange(dropdown) {
      var selectedOption = $(dropdown).find(':selected');
      var description = selectedOption.data('description');
      var formName = selectedOption.val();
      var prevFormName = $(dropdown).data('prevValue');

      // Set Description in Textarea
      $('#editor1').val(description);

      // Remove Previous Checkbox if Different Form Selected
      if (prevFormName && prevFormName !== formName) {
         selectedForms = selectedForms.filter(function (item) {
            return item !== prevFormName;
         });
         $(`label[data-form-name="${prevFormName}"]`).remove();
      }

      // Add New Checkbox if New Form Selected
      if (formName && !selectedForms.includes(formName)) {
         selectedForms.push(formName);
         var checkboxHtml = `
            <label style="margin-top: 10px;" data-form-name="${formName}">
             <input type="hidden" name="selected_forms[${formName}]" value="0">
             <input type="checkbox" name="selected_forms[${formName}]" value="1" checked> ${formName}
            </label>
         `;
         $('#formNameCheckboxContainer').append(checkboxHtml).show();
      }

      // Store Current Value as Previous Value
      $(dropdown).data('prevValue', formName);

      // Hide Checkbox Container if No Forms Selected
      if (selectedForms.length === 0) {
         $('#formNameCheckboxContainer').hide();
      }
   }

   // Attach Change Event to Dropdown
   $(document).on('change', '.dropdowns', function () {
      handleDropdownChange(this);
   })

   // Function to Add New Form Field
   $("#plus_icon").click(function () {
      formCount++;
      var newField = `
         <div class="form-group new-form-group" style="margin-bottom:10px; margin-top: 10px; position: relative;">
            <label class="col-md-3 col-xs-12 control-label" style="text-align: right;">Form ${formCount} :</label>
            <div class="col-md-7 p-0" style="position: relative; margin-bottom: 11px;">
               <select class="form-control select3 dropdowns" name="form_name" style="width: 100%; margin-bottom: 11px;">
                  <option value="" data-description="">Select</option>
                  @foreach ($forms as $form)
                     <option value="{{ $form->name }}" data-description="{{ $form->description }}">
                        @if($form->formno) {{ $form->formno }} || @endif {{ $form->name }}
                     </option>
                  @endforeach
               </select>
               <a class="btn-action view-btn eye-icon" href="#" data-toggle="modal" data-target="#formDescriptionModal" onclick="showDescription(this)" style="position: absolute; right: -42px; top: 50%; transform: translateY(-50%);">
                  <i class="fa fa-eye" aria-hidden="true" style="color: #0c80e3;" title="View Form"></i>
               </a>
               <a href="javascript:void(0);" class="remove-icon" style="position: absolute; right: -80px; top: 50%; transform: translateY(-50%);">
                  <i class="fa fa-trash" title="Remove"></i>
               </a>
            </div>
         </div>
      `;
      $("#new_form_fields").append(newField);
      $('.select3').select2();
      updateOptions();

   });

   // Remove Field
$(document).on("click", ".remove-icon", function () {
   var dropdown = $(this).closest(".new-form-group").find(".dropdowns");
   var formName = dropdown.val(); // Get selected form name from dropdown

   // Remove Checkbox if Form is Selected
   if (formName) {
      selectedForms = selectedForms.filter(function (item) {
         return item !== formName; // Remove form name from selectedForms array
      });

      // Remove Checkbox from Container
      $(`label[data-form-name="${formName}"]`).remove();
   }

   // Remove Form Field
   $(this).closest(".new-form-group").remove();

   // Hide Checkbox Container if No Checkboxes Exist
   if (selectedForms.length === 0) {
      $('#formNameCheckboxContainer').hide();
   }
});


   $(document).on("change", ".dropdowns", function () {
      updateOptions();
   });

   function updateOptions() {
   let selectedValues = [];
   $(".dropdowns").each(function () {
      let value = $(this).val();
      if (value) {
         selectedValues.push(value);
      }
   });

   $(".dropdowns").each(function () {
      let currentValue = $(this).val();
      let select = $(this);

      select.find("option").each(function () {
         let optionValue = $(this).val();
         if (selectedValues.includes(optionValue) && optionValue !== currentValue) {
            $(this).remove(); // Remove option
         } else if (!selectedValues.includes(optionValue) || optionValue === currentValue) {
            if (select.find(`option[value="${optionValue}"]`).length === 0) {
               select.append($(this).clone()); // Re-add option if necessary
            }
         }
      });

      // Re-initialize select2 to refresh the options
      select.select2();
   });
}

   // Show Description in Modal
   window.showDescription = function (element) {
      let select = $(element).closest('.new-form-group').find('select');
      let description = select.find(":selected").data("description");
      $("#modalDescription").text(description ? description : "No description available.");
   };

});
$('.refreshClientData').on('click', function(e) {
var client_name = $('#client_name').val();
   $.ajax({
         url: "{{ route('get.client_name') }}",
         method: "get",
         data: { client_name: client_name },
         success: function(response) {
            var data = response.data; 
            $.each(data, function(index, item) {
               // Populate the fields with data from the AJAX response
               $('#company_name').val(item.company_name);
               $("#dba_name").val(item.business_name);
               $("#cont_address").val(item.address);
               $("#countries_states1").val(item.country);
               $("#cont_city").val(item.city);
               $("#cont_state").val(item.state);
               $("#cont_zip").val(item.zip);
               $("#cont_telephone_number1").val(item.telephone1);
               $("#cont_telephone_type1").val(item.telephone1type);
               $("#cont_telephone_ext1").val(item.telephone1ext);
               $("#cont_telephone_number2").val(item.telephone2);
               $("#cont_telephone_type2").val(item.telephone2type);
               $("#cont_telephone_ext2").val(item.telephone2ext);
               $("#business_email").val(item.email);
               $("#contact_fname").val(item.fname);
               $("#contact_lname").val(item.lname);
               $("#cont_mobile").val(item.telephone1);
               $("#cont_mobile_type").val(item.telephone1type);
               $("#cont_mobile_ext").val(item.telephone1ext);

               $('#company_name_bond').val(item.company_name);
               $("#dba_name_bond").val(item.business_name);
               $("#cont_address_bond").val(item.address);
               $("#countries_states1_bond").val(item.country);
               $("#cont_city_bond").val(item.city);
               $("#stateId_bond").val(item.state);
               $("#cont_zip_bond").val(item.zip);
               $("#cont_telphone").val(item.telephone1);
               $("#cont_telephone_type1_bond").val(item.telephone1type);
               $("#cont_telephone_ext1_bond").val(item.telephone1ext);
               $("#cont_telephone_number2_bond").val(item.telephone2);
               $("#cont_telephone_type2_bond").val(item.telephone2type);
               $("#cont_telephone_ext2_bond").val(item.telephone2ext);
               $("#business_email_bond").val(item.email);
               $("#contact_fname_bond").val(item.fname);
               $("#contact_lname_bond").val(item.lname);
               $("#cont_mobile_bond").val(item.telephone1);
               $("#cont_mobile_type_bond").val(item.telephone1type);
               $("#cont_mobile_ext_bond").val(item.telephone1ext);
               
               // Hide asterisks for required fields
               $(".purchase_estimate_date-asteriskcompany_name").hide();
               $(".bussines_asterisk").hide();
               $(".businesasterisk").hide();
               $(".businessasterisk").hide();
               $(".purchase_estimate_date-asteriskbusiness_email").hide();
               $(".business_asterisk").hide();
               $(".busines_asterisk").hide();
               $("#nexttab").show();


               $(".purchase_estimate_date-asteriskname1").hide();
               $(".purchase_estimate_date-asteriskname2").hide();
               $(".bness_asterisk").hide();
               $(".purchase_estimate_date-asteriskname4").hide();
               $(".bisness_asterisk ").hide();
               $("#nexttabbond").show();
            });
         },
         error: function(xhr, status, error) {
            console.error("AJAX Error: " + status + error);
         }
   });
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
            $('.bondforms').hide();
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
                $('.bondforms').show();
            });

        },
        error: function(xhr, status, error) {
            console.error("AJAX Error: " + status + error);
        }
    });
});

$('#client_name').on('change', function(e) {
var clientname = $('#client_name').val();
   $.ajax({
         url: "{{ route('get.policy') }}",
         method: "get",
         data: { clientname: clientname },
         success: function(response) {
         console.log(response);

         $('#insurance_type_bond').empty().append('<option value="">Select</option>');
         $('#insurance_type').empty().append('<option value="">Select</option>');

         if (response.policy) {
            let type = response.policy.businesstype || '';
            let label = (type === 'Business') ? 'Commercial' : type;

            $('#insurance_type_bond').append(
               '<option value="' + label + '">' + label + '</option>'
            );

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
$('#iraacc').on('input', function () {
    runAjaxother();
});
$('#notepayother').on('input', function () {
    runAjaxother();
});
$('#invmnt').on('input', function () {
    runAjaxother();
});
$('#olibts').on('input', function () {
    runAjaxother();
});
$('#lifeins').on('input', function () {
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
   var applicantname = $('#company_name_bond').val();
   var maddress = $('#cont_address_bond').val();
   var mcity = $('#cont_city_bond').val();
   var mstate = $('#stateId_bond').val();
   var mzip = $('#cont_zip_bond').val();
   var mcounty = $('#countries_states1_bond').val();
   var mphone = $('#cont_telphone').val();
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
               $('input[name="businesstype[]"]').prop('checked', false);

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
   var applicantname = $('#company_name_bond').val();
   var maddress = $('#cont_address_bond').val();
   var mcity = $('#cont_city_bond').val();
   var mstate = $('#stateId_bond').val();
   var mzip = $('#cont_zip_bond').val();
   var mcounty = $('#countries_states1_bond').val();
   var mphone = $('#cont_telphone').val();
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
               $('input[name="businesstype[]"]').prop('checked', false);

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

@endsection()
