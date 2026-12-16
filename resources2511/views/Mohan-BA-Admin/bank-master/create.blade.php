@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>
    .select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 1px solid #2fa6f2 !important;
    border-radius: 0 !important;
}
span.select2.select2-container.select2-container--default.select2-container--below.select2-container--open:focus
.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    height: 34px !important;
    user-select: none;
    -webkit-user-select: none;
}
span.select2.select2-container.select2-container--default.select2-container--above.select2-container--open:focus, span.select2.select2-container.select2-container--default.select2-container--below.select2-container--open:focus, span.select2.select2-container.select2-container--default.select2-container--below.select2-container--open:focus {
    background-color: rgb(255,250,205) !important;
}
    .per_right {
	display: flex;
}
.modal-dialog {
	max-width: 600px;
}
    .button-box > ul {
	display: flex;
	justify-content: center;
	list-style: none;
	column-gap: 15px;
	margin: 0;
	padding-top: 0px;
	padding-left: 0;
	width: 100%;
}
    ul.curency li {
	border: 1px solid;
	padding: 5px 10px;
	margin-bottom: 7px;
	list-style: none;
}
    .btn-1 {
        padding: 5px 9px;
    }
    .modal-dialog {
        width: 600px;
        margin: 30px auto;
    }
.btn_new_cancel{
        padding: 0px !important;
        width: 78px !important;
        height: 26px !important;
        border-radius: 7px !important;
        margin-left: 0 !important;
    }
/* input[type="file"] {
opacity : 1 !important;
right: -47px !important;
min-width: 110% !important;
} */
ul.curency li {
	border: 1px solid;
	padding: 5px 10px;
	margin-bottom: 7px;
	list-style: none;
}

#clientid-error {
	position: absolute;
}

.nex1:hover,
.nex1:focus {
	background-color: transparent;
}

.ag {
	position: relative;
	top: -25px;
	font-size: 13px;


	left: -100px;


}


.green-border {


	background-color: #003b6d !important;


}


.breadcrumb {


	background: #fff2b3;


	border: 2px solid #103b68;


}


.resactab2 {


	width: 29% !important;


}


.resactab3 {


	width: 18% !important;


}


.breadcrumb li a {


	color: #103b68;


}


.breadcrumb>li.ddd.active1 a {


	background: green !important;


}


.title-form-group p {


	font-size: 16px;


	line-height: 30px;


}


.tess {


	text-align: left;


	float: right;


	font-size: 11px;


	margin-right: 20px;


}


.star-required1 {


	color: transparent;


}


.fsc-reg-sub-header {


	padding-left: 0;


}


.pager li>a,
.pager li>span {


	width: 93px;


}


.Branch h1 {


	line-height: 35px;


}


.services2,
.services3,
.services4,
.services5 .border .col-md-12 {


	border: 1px solid #cccccc;


	padding: 15px 0px !important;


	margin-bottom: 15px !important;


}


.nav-pills>li.active>a,
.nav-pills>li.active>a:focus,
.nav-pills>li.active>a:hover {


	color: #fff;


	background-color: green;


}


.bread .title-form-group p {


	font-size: 12px
}


li.next {


	width: 93px;


	font-size: 16px;


	padding: 0 0 10px 0;


}


.nav-pills>li>a {


	border-radius: 0 !important;


}


li.previous {


	width: 93px;


	font-size: 16px;


	padding: 0 0 10px 0;


}


.fsc-reg-sub-header-div {


	border-radius: 0;


	padding: 6px 4%;


	border-top: 2px solid #fff;


	border-bottom: 2px solid #fff;


}


.breadcrumb {


	padding: 0px;


	list-style: none;


	overflow: hidden;


	margin-top: -2px;


}


.breadcrumb>li+li:before {


	padding: 0;


}


.breadcrumb li {


	float: left;


	width: 24.6%;


	text-align: center;


	font-size: 15px;


	color: #103b68;


}


}


.breadcrumb li.active a {


	background: brown;


	background: green;


}


.breadcrumb li.completed a {


	background: brown;


	background: hsla(153, 57%, 51%, 1);


}


.breadcrumb li.active a:after {


	border-left: 30px solid green;


}


.breadcrumb li.completed a:after {


	border-left: 30px solid hsla(153, 57%, 51%, 1);


}


.breadcrumb li a {


	width: 95%;


	text-decoration: none;


	padding: 5px 0 5px 45px;


	position: relative;


	display: block;


	float: left;


}


.breadcrumb li a:after {


	content: " ";


	display: block;


	width: 0;


	height: 0;


	border-top: 50px solid transparent;


	border-bottom: 50px solid transparent;


	border-left: 30px solid #fff2b3;


	position: absolute;


	top: 50%;


	margin-top: -50px;


	left: 100%;


	z-index: 2;


}


.breadcrumb li.selected-bg a:after {


	content: " ";


	display: block;


	width: 0;


	height: 0;


	border-top: 50px solid transparent;


	border-bottom: 50px solid transparent;


	border-left: 30px solid green;


	position: absolute;


	top: 50%;


	margin-top: -50px;


	left: 100%;


	z-index: 2;


}


.form-group.bg-color.has-success label {


	color: #fff;


}


.breadcrumb li a:before {


	content: " ";


	display: block;


	width: 0;


	height: 0;


	border-top: 50px solid transparent;


	/* Go big on the size, and let overflow hide */


	border-bottom: 50px solid transparent;


	border-left: 30px solid #103b68;


	position: absolute;


	top: 50%;


	margin-top: -50px;


	margin-left: 1px;


	left: 100%;


	z-index: 1;


}


.breadcrumb li a {


	border-top: 0 !important;


}


.breadcrumb li:first-child a {


	background: green;


	padding-left: 15px;


	width: 100%;


	color: #fff;


}


.breadcrumb li:first-child a:after {


	border-left: 30px solid green;


}


.breadcrumb li.selected-bg a {


	background: green;


	color: #fff;


}


li.previous.previous1 a {


	background: linear-gradient(to top, #ffcc99 0%, #ff6600 100%);


	margin-right: 20px;


}


.content-wrapper {


	height: 100%;


}


.breadcrumb li:nth-o a {


	padding-left: 15px;


	width: 100%;


	border-radius: 0;


	background: green;


}


.pager {


	top: auto;


	bottom: 4px;


	right: 25px;


	position: relative !important;


	display: table !important;


	float: right !important;


}


.pager .disabled>a,
.pager .disabled>a:focus,
.pager .disabled>a:hover,
.pager .disabled>span {


	color: #fff;


	cursor: not-allowed;


	background-color: #428bca;


	font-size: 14px;


}


.pager li>a,
.pager li>span {


	display: inline-block;


	padding: 5px 14px;


	background-color: #0472d0;


	border: 1px solid #ddd;


	border-radius: 15px;


	font-size: 14px;


	color: #fff;


}


.error {


	font-size: 16px;


	color: #ff0000;


	font-weight: normal;


}


.breadcrumb li a:hover {


	background: green !important;


	color: #fff;


}


.breadcrumb li a:hover:after {


	border-left-color: green !important;


}


.nav-tabs>li {


	width: 25%;


}


.nav-tabs>li>a {


	height: 40px;


}


.tess {


	text-align: right;


	position: absolute;


	font-size: 11px;


	margin: 22px 40px 0 0;


	right: 0;


	width: 100%;


}


.star-required {


	color: red;


	position: absolute;


}


.fieldGroup {


	width: 100%;


	display: inline-block;


	border-bottom: 2px solid #512e90;


	padding-bottom: 20px;


}


.fieldGroup:last-child {


	border-bottom: transparent;


}


.Red {


	background-color: red !important;


	color: #fff !important
}


.Blue {


	background-color: rgb(124, 124, 255) !important;


	color: #fff !important
}


.Green {


	background-color: #00ef00 !important;


	color: #fff !important
}


.Yellow {


	background-color: Yellow !important;


	color: #555 !important
}


.Orange {


	background-color: Orange !important;


	color: #fff !important
}


.btn3d.btn-info {


	background: linear-gradient(#e7f3ff, #74b7fd);


	font-size: 11px;


	padding: 9px 10px;


	color: #000000;


	font-weight: 600;


	border: 1px solid #000;


	width: 100%;


	transition: 0.2s;


	text-align: center;


	box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);


	-webkit-box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);


}


.btn3d.btn-info:hover,
.btn3d.btn-info.active {


	background: linear-gradient(#74b7fd, #e7f3ff);


	transition: 0.2s;


}


.fsc-form-label {


	display: block;


	text-align: right;


}


.tab-content>.tab-pane {


	padding: 20px 0;


}


.btnNext {


	float: right;


}


.btnPrevious {


	float: left;


}


.ps_main {


	float: left;


}


.ps_mr {


	float: left;


	width: 14%;


	margin-right: 1%;


}


.ps_firstname {


	float: left;


	width: 33%;


	margin: 0 1%;


}


.ps_middlename {


	float: left;


	width: 10%;


	margin: 0 1%;


}


.ps_lastname {


	float: left;


	width: 33%;


	margin-left: 1%;


}


.form-control {


	font-size: 14px !important;


}


.form-control1 {


	width: 100%;


	line-height: 1.44;


	color: #555;


	border: 2px solid #286db5;


	border-radius: 3px;


	transition: border-color ease-in-out .15s;


	padding: 8px 3px 8px 8px !important;


}


.clientid2-error {


	color: red !important;


	font-size: 20px;


}


.center_main {


	width: 100%;


	text-align: center;


}


.center_tab {


	display: inline-block;


	width: 170px;


	margin: 0 10px;


}


.ser:nth-of-type(odd) {


	padding: 15px;


	width: 100%;


	background-color: #e8f7fd;


	margin: auto;


	border: solid 1px #d2c292;


}


.ser:nth-of-type(even) {


	background-color: #fff5dd;


	padding: 15px 0;


	width: 100%;


	margin: auto;


	border: solid 1px #d2c292;


}


.bg-color {


	background: #286db5;


	width: 100%;


	margin: 0 auto 16px auto !important;


	padding: 5px 0;


	color: #fff;


	border: 0;


}


.bg-color .form-control {


	background: #fff !important;


}


.breadcrumb li.selected-bg a:before {


	border-left: 30px solid #fff;


}


.pager.wizard {


	display: block !important;


	width: 100%;


	right: 0px;


}


.pager.wizard li.next.previous2 {


	float: right;


	margin-right: 0px;


}


.pager.wizard li.previous.previous1 a {


	margin-left: 0px !important;


}


.clientidbox {


	position: relative;


}


.clientidbox .error.help-block {


	position: absolute !important;


	top: 28px;


}


.tab-content>.tab-pane {


	padding: 10px 0 !important;


}


.breadcrumb>li+li:before {


	display: none;


}


textarea.form-control {}
.p-0{
        padding:0;
    }

@media (max-width: 1032px) {


	.breadcrumb li a {


		height: 65px;


	}


	.tab_1 {


		line-height: 3;


	}


	.tab2 {


		line-height: 3;


	}


	.tab3 {


		line-height: 3;


	}


}


@media (max-width: 1023px) {


	.tab2 {


		line-height: 1.5;


	}


}


@media (max-width: 856px) {


	.tab_1 {


		line-height: 1.5;


	}


}

@media (max-width:768px) {
    .col-xs-4 {
        width: 100%;
        margin-bottom: 5px;
    }
    .col-xs-3 {
        width: 100%;
        margin-bottom: 5px;
    }
    .p-0{
        padding:0 15px;
    }
    .col-md-1 {
        margin-bottom: 5px;
    }
}
@media (max-width: 767px) {


	.tab_1 {


		line-height: 3;


	}
}


@media (max-width: 618px) {


	.tab_1 {


		line-height: 1.5;


	}


}


@media (max-width: 580px) {
	.breadcrumb li {
		width: 50%;
		margin: 0px !important;
		border: 1px solid;
	}

	.breadcrumb li a:before {
		display: none;
	}

	.breadcrumb li a:after {
		display: none;
	}

	.breadcrumb li a {
		padding: 5px 5px 10px 10px;
		height: 43px;
	}

	.tab_1,
	.tab1,
	.tab2,
	.tab3 {
		line-height: 2;
	}
}

.clear {
	clear: both;
}

.brd_border {
	border: 1px solid #cccccc;
	padding: 15px 0px !important;
	margin-bottom: 15px !important;
	border-bottom: none;
	padding-bottom: 0px !important;
	margin-bottom: 0px !important;
}

.border.show_lic_price_2 .col-md-12 {
	margin-bottom: 0px !important;
}

.services2,
.services3,
.services4,
.services5 .border .col-md-12 {
	border: none;
	padding: 15px 0px;
	margin-bottom: 0px;
	border-bottom: 1px solid #ccc;
}

.brd_div:last-child {
	border-bottom: 0px !important;
}

.services5 .border:last-child .col-md-12 {
	border-bottom: none !important;
}

.displynoneonetimeservices {
	display: none !important;
}

.displynonemonthlyservices {
	display: none !important;
}

.displynonequarterlyservices {
	display: none !important;
}

.displynonehalfyearlyservices {
	display: none !important;
}

.displynoneyearlyservices {
	display: none !important;
}

.Resdentialbreadcrumb li {
	width: 15.6% !important;
}

.btnNext,
.btnPrevious {
	background: linear-gradient(to top, #ffcc99 0%, #ff6600 100%) !important;
	width: 125px !important;
	border: 1px solid #ddd !important;
	border-radius: 15px;
	color: #000 !important;
}


.col-md-2:has(#addmore_Routing) {
	text-align: right;
}

.Branch h4 {
	margin: 0;
}

.select2.select2-container.select2-container--default {
	width: 100% !important;
}

#listservice ul.curency li {
	display: flex;
	justify-content: space-between;
	align-items: center;
}

#tab4 ul.tabs1>li {
	width: calc(50% - 10px) !important;
	margin: 0 5px;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice,
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
	color: #000;
	font-size: 16px;
}

.breadcrumb li a:hover {
	border-radius: 0 !important;
}

input[type="file"] {
	opacity: 1 !important;
	position: unset;
	text-align: left !important;
}

ul.d-flex.justify-between {
	display: flex;
	justify-content: space-between;
	padding: 0;
	margin: 0;
	list-style: none;
	align-items: center;
}
.btn_new_cancel{
    padding: 0px !important;
    width: 78px !important;
    height: 26px !important;
    border-radius: 7px !important;
    margin-left: 0 !important;
}
.form-tab-title, .Branch {
	padding: 4px 0px !important;
	width: 68% !important;
	margin-left: 16% !important;
	margin-right: 20% !important;
}
@media (max-width: 1220px) {
	.breadcrumb li {
		width: calc(50% - 3px) !important;
		margin-left: 1px !important;
		margin-right: 1px !important;
	}

	.breadcrumb>li>a {
		width: 100%;
	}

	.breadcrumb li a::after,
	.breadcrumb li a::before,
	.breadcrumb li.selected-bg a::after,
	.breadcrumb li.selected-bg a::before {
		display: none;
	}
}

@media (max-width: 1032px) {
	.breadcrumb li a {
		height: auto !important;
	}
}

@media (max-width:991px) {
	.error {
		padding-left: 15px !important;
		margin-top: 10px;
	}

	.form-group .nc-btn {
		text-align: left;
	}

	.pm-btn {
		margin-top: 10px;
	}

	#bcard-preview {
		max-width: 200px !important;
		margin-top: 15px;
	}
}

@media (max-width: 550px) {

	.col-xs-1,
	.col-xs-10,
	.col-xs-11,
	.col-xs-12,
	.col-xs-2,
	.col-xs-3,
	.col-xs-4,
	.col-xs-5,
	.col-xs-6,
	.col-xs-7,
	.col-xs-8,
	.col-xs-9 {
		width: 100%;
	}

	.col-md-2:has(#addmore_Routing) {
		text-align: left;
		margin-top: 10px;
	}

	.name-box>.fsc-element-margin .col-xs-1 {
		padding-left: 15px !important;
		padding-right: 15px !important;
	}

	.breadcrumb li {
		width: calc(100% - 2px) !important;
	}
}

@media (max-width:480px) {
	#tab4 ul.tabs1>li {
		width: calc(100% - 10px) !important;
	}
    
}

@media (max-width: 1400px) and (min-width: 1200px) {
	.form-group>.col-lg-5 {
		width: 55%;
	}
}
@media (max-width: 500px) {
  .breadcrumb > li{width: calc(100% - 4px) !important;}
  .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9 {width: 100%;}
  .name-box .row .mf-box {padding-left: 15px !important;	padding-right: 15px !important;}
  .pm-btn {margin-top: 10px;}

}

</style>

<script src="https://rawgit.com/RobinHerbots/Inputmask/4.x/dist/jquery.inputmask.bundle.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.10/jquery.mask.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>

<div class="content-wrapper" style="margin:0">


    <section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{url('Ganesh-Admin/residentialLendor')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Bank / Lender  Information</h3>
      </div>
   </div>
</section>



    <section class="content">



        <div class="row">



            <div class="col-md-12">



                <div class="">



                    <div class="">



                        <h3 class="box-title" style="margin-top:13px !important;"></h3>



                        <div class="box-tools pull-right">



                        </div>



                    </div>



                    <div class="col-md-12">



                        <div class="panel with-nav-tabs panel-primary">



                            <div class="panel-heading">



                            </div>



                        <style type="text/css">

  .agenthr{



    margin-top: 20px;

    margin-bottom: 20px;

    border: 0;

    border-top: 1px solid #2fa6f2;



  }

  .form-horizontal .control-label {

    padding-top: 4px!important;

}

    .w-2{

        width:20% !important;

    }

    .w-9{

         width:9% !important;

    }

    .w-13{

         width:13% !important;

         padding:0px 5px!important;

    }

    .w-15{

         width:15% !important;

    }

    .w-8{

        width:80% !important;

    }



  .datepicker.datepicker-dropdown.dropdown-menu.datepicker-orient-left.datepicker-orient-top{

    z-index: 9999 !important;

  }

    body{

        font-size: 13px !important;

    }

    

    .form-control, .form-control-insu{

        border: 1px solid #2fa6f2 !important;

    }

    .pointerevnent_none{

        pointer-events: none;

    }

</style>



<form method="post" id="saveBank" action="{{route('bank.store')}}"

class="form-horizontal" name="clientname" enctype="multipart/form-data">

{{csrf_field()}}

<div id="smartwizard" class="smartwizard21"  style="display: "; >

   <ul class="breadcrumb nav nav-pills"style="margin-bottom:0px !important;" id="mytabs">

      <li class="active resactab pointerevnent_none"><a href="#tab1" data-toggle="tab"> Step 1 -- Basic Info</a></li>

      <li class="resactab1 pointerevnent_none"><a href="#tab2" data-toggle="tab">Step: 2 --- Contacts</a></li>

      <li class="resactab2 pointerevnent_none"><a href="#tab3" data-toggle="tab"> <span class="servicenameget">Step: 3 --- Product</span> Information</a></li>
    
     <li class="resactab3 pointerevnent_none"><a href="#tab4" data-toggle="tab">Step: 4 --- Other</a></li>
  </ul>



  <div class="panel-body">

   <div class="tab-content">

      <div class="tab-pane active " id="tab1">

       

          <div class="Branch" style=" margin-left: 5%;width: 85%;">

            <h4>Basic Information</h4>

        </div>


        <div class="form-group {{ $errors->has('bankname') ? ' has-error' : '' }}">

         <label class="control-label col-lg-4 col-md-3 ">Bank Name : <span class="star-required"></span></label>

         <div class="col-lg-5 col-md-8">

            <input name="bankname" type="text" id="bankname" class="form-control p-l-10" required="required" placeholder=" Enter Bank Name">

            <label class="errors_message" style="color: red ;display: none;">Bank name already exist.</label>                

            @if ($errors->has('bankname'))

            <span class="help-block">

             <strong>{{ $errors->first('bankname') }}</strong>

         </span>

         @endif

     </div>
     <div class="col-xs-1 purchase_estimate_date-asteriskname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>


 </div>



 <div class="form-group {{ $errors->has('bankaddress') ? ' has-error' : '' }}">

    <label class="control-label col-lg-4  col-md-3"> Country : <span class="star-required"></span></label>

    <div class="col-lg-2 col-md-2">

        <select class="form-control" name="bank_countryId"  id="bank_countryId">

            <option value="">Select</option>

            @foreach($countriesmaster as $country)

            <option value="{{$country->id}}">{{$country->iso3}}</option>

            @endforeach

        </select>

    </div>

</div>



<div class="form-group {{ $errors->has('bankaddress') ? ' has-error' : '' }}">

    <label class="control-label col-lg-4  col-md-3"> Address : <span class="star-required"></span></label>

    <div class="col-lg-5 col-md-8">

        <input name="bankaddress" type="text" id="bankaddress" class="form-control p-l-10" placeholder="Address" >                                                            

        @if ($errors->has('bankaddress'))

        <span class="help-block">

            <strong>{{ $errors->first('bankaddress') }}</strong>

        </span>

        @endif

    </div>

</div>

<div class="form-group">

    <label class="control-label col-lg-4  col-md-3">City / State / Zip : <span class="star-required"></span></label>

    <div class="col-lg-5 col-md-8">

        <div class="row">

            <div class="col-md-4 col-xs-4">

                <input name="bankcity" type="text" id="" class="form-control" placeholder="City">

            </div>

            <div class="col-md-4 col-xs-4">

                <select class="form-control" name="bankstate" id="bankstate" >

                    <option value="">Select</option>

                  

                </select>

            </div>

            <div class="col-md-4 col-xs-4">

                <input name="bankzip" id="zip" type="text"  class="form-control" placeholder="Zip" >

            </div>

        </div>

    </div>

</div>

<div class="form-group">    

    <label class="col-md-3 col-lg-4  control-label">Bank Routing # :<span class="required" style="color: red"></span></label>

    <div class="col-lg-5 col-md-8">
        <div class="row add_Routing_form">
            <div class="col-lg-4 col-xs-4">                 
                <input type="text" placeholder="Bank Routing #" name="routingnumber[]" maxlength="9" minlength="2" class="form-control required routingnumber" id="routingnumber1" required="required">
            </div>
            <div class="col-lg-4 col-xs-4">                 
                <input type="text" placeholder="" name="routingnumber2[]"  class="form-control " id="routingnumber2">
            </div>
            <div class="col-lg-3 col-xs-3">                 
                <input type="text" placeholder="" name="routingnumber3[]"  class="form-control " id="routingnumber3">
            </div>
            
            <div class="col-lg-1 col-xs-1 pl-0" style="padding-left: 0px;">               
                <input type="hidden" id="hiddenflag"  name="hiddenflag" value="1">
                <a id="addmore_Routing" class="btn btn-primary"><i class="" aria-hidden="true"> <span class="glyphicon glyphicon-plus"></span></i></a>           

            </div>
            <div class="Routing" id="Routing"></div>
      
        </div>
    </div>

    <div class="col-xs-1 purchase_estimate_date-asteriskrouting error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

    

</div>

<div class="form-group">

    <label class="control-label col-lg-4  col-md-3">Bank Telephone #: <span class="star-required"></span></label>

    <div class="col-lg-5 col-md-8">

        <div class="row">

            <div class="col-lg-4 col-xs-4">

                <input name="banknumber" type="tel" id="banknumber" class="form-control p-l-10"  placeholder="(999) 999-9999">  


                @if ($errors->has('contactnumber'))

                <span class="help-block">

                    <strong>{{ $errors->first('contactnumber') }}</strong>

                </span>

                @endif

            </div>

        </div>

    </div>

</div>  
<div class="form-group {{ $errors->has('bankwebsite') ? ' has-error' : '' }}">

 <label class="control-label col-lg-4  col-md-3">Website :</label>

 <div class="col-lg-5 col-md-8">

    <input name="bankwebsite" type="text" id="bankwebsite" class="form-control p-l-10" placeholder=" Enter Website" >

    @if ($errors->has('bankwebsite'))

    <span class="help-block">

     <strong>{{ $errors->first('bankwebsite') }}</strong>

 </span>

 @endif

</div>

</div> 

<div class="form-group">

    <label class="control-label col-lg-4  col-md-3">Main Telephone #: <span class="star-required"></span></label>

    <div class="col-lg-4 col-md-8">

        <div class="row">

            <div class="col-lg-5 col-xs-4">

                <input name="contactnumber" type="tel" id="contactnumber" class="form-control p-l-10"  placeholder="(999) 999-9999">  





                @if ($errors->has('contactnumber'))

                <span class="help-block">

                    <strong>{{ $errors->first('contactnumber') }}</strong>

                </span>

                @endif

            </div>

        </div>

    </div>

</div>  

<div class="form-group">

    <label class="control-label col-lg-4  col-md-3">Support Telephone #: <span class="star-required"></span></label>

    <div class="col-lg-4 col-md-8">

        <div class="row">

            <div class="col-lg-5 col-xs-4">

                <input name="support_contactnumber"  type="tel" id="support_contactnumber" class="form-control p-l-10"  placeholder="(999) 999-9999">                   @if ($errors->has('contactnumber'))

                <span class="help-block">

                    <strong>{{ $errors->first('contactnumber') }}</strong>

                </span>

                @endif

            </div>

        </div>

    </div>

</div>  

<div class="form-group">

    <label class="control-label col-lg-4  col-md-3">Customer Service Rap Telephone #: <span class="star-required"></span></label>

    <div class="col-lg-4 col-md-8">

        <div class="row">

            <div class="col-lg-5 col-xs-4">

                <input name="csr_contactnumber" type="tel" id="csr_contactnumber" class="form-control p-l-10" placeholder="(999) 999-9999">

                @if ($errors->has('contactnumber'))

                <span class="help-block">

                    <strong>{{ $errors->first('contactnumber') }}</strong>

                </span>

                @endif

            </div>

        </div>

    </div>

</div> 

<div class="form-group {{ $errors->has('bcard') ? 'has-error' : ''}}">
    <label class="control-label col-lg-4 col-md-3">Business Card : </label>
    <div class="col-lg-5 col-md-8 ac">
        <div class="row">
            <div class="col-md-6">
                <input type="file" class="form-control fsc-input" id="bcard" name='bcard' >
                @if ($errors->has('bcard'))
                <span class="help-block">
                    <strong>{{ $errors->first('bcard') }}</strong>
                </span>
                @endif
            </div>
            <div class="col-md-6">
                <img id="bcard-preview" src="#" alt="Image Preview" style="display: none; max-width: 100%; height: auto;">
            </div>
        </div>
    </div>
</div>



<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('bcard');
    const previewImage = document.getElementById('bcard-preview');

    fileInput.addEventListener('change', function(event) {
        const file = event.target.files[0]; // Get the selected file

        if (file) {
            const reader = new FileReader(); // Create a FileReader object

            reader.onload = function(e) {
                // When the file is loaded, set the preview image source
                previewImage.src = e.target.result;
                previewImage.style.display = 'block'; // Show the image
            };

            reader.readAsDataURL(file); // Read the file as a data URL
        } else {
            previewImage.src = '#';
            previewImage.style.display = 'none'; // Hide the image if no file is selected
        }
    });
});
</script>

<ul class="d-flex justify-between">
    <li><span style="min-width: 124px;"></span></li>
    <li><a class="btn_new_cancel" style="margin-bottom:0px;" href="{{url('Ganesh-Admin/residentialLendor')}}">Cancel</a> </li>
    <li><a class="next_btn btnNext btnNext1" style="display: none; cursor: pointer;">Next >></a></li>
</ul>

</div>

<div class="tab-pane " id="tab2">

<div class="Branch">
    <h4>Contact Information</h4>
  </div>

    <div class="form-group personal name-box">

        <label class="control-label col-lg-4 col-md-3">Name : <span class="star-required"></span></label>

        <div class="col-lg-5 col-md-8 col-xs-12 fsc-element-margin">

            <div class="row">

                <div class="col-md-3 col-xs-3 fsc-form-col fsc-element-margin">

                        <select class="form-control fsc-input"

                        id="contact_nametype" name="contact_nametype" >

                        <option value="">Select</option>

                        <option value="Mr.">Mr.</option>

                        <option value="Mrs.">Mrs.</option>

                        <option value="Miss.">Miss.</option>

                    </select>

                </div>

                <div class="col-md-4 col-xs-4 fsc-element-margin">

                    <input type="text"

                    class="form-control  fsc-input textonly"

                    id="contact_first_name" onkeyup="checkasterisk('contact_first_name')" name="contact_first_name"

                    placeholder="First Name" required="">

                </div>

                <div class="col-md-1 col-xs-1 fsc-element-margin p-0" >

                    <input type="text" class="form-control fsc-input textonly" id="contact_middle_name" maxlength="1" name="contact_middle_name" placeholder="M" >

                </div>

                <div class="col-md-4 col-xs-4 fsc-element-margin">

                    <input type="text" class="form-control fsc-input textonly" id="contact_last_name" onkeyup="checkasterisk('contact_last_name')"  name="contact_last_name" placeholder="Last name"  required="">

                </div>

            </div>

        </div>
        <div class="col-xs-1 businessasterisk error" style="color: red; padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

    </div>

<?php $titles = DB::table('fin_title')->orderby('title','asc')->get(); ?>
<div class="form-group row">
  <label class="control-label col-lg-4 col-md-3">Title :</label>
  <div class="col-lg-5 col-md-6 col-xs-10 ">
    <select type="text" class="form-control select2" id="contact_title" name="contact_title"
    value="">
        <option value="" >Select</option>
        @foreach ($titles as $title)
        <option value="{{ ucwords(strtoupper($title->title)) }}" id="per_{{$title->id}}" >{{ ucwords(strtoupper($title->title)) }}</option>
        @endforeach
    </select>
  </div>
    <div class="col-md-2 col-xs-2">
        <a href="#" data-toggle="modal" data-target="#addtitle" class="redius" style="margin-right: 15px;"><i class="fa fa-plus"></i></a>
        <a href="#" data-toggle="modal" data-target="#listtitle" class="redius"><i class="fa fa-minus"></i></a>      
    </div>
</div>
<div class="form-group" style="margin-bottom:0px;">
  <label class="control-label col-lg-4 col-md-3"></label>
  <div class="col-lg-6 col-md-9 col-sm-12 col-xs-12 fsc-element-margin">
    <input type="checkbox" value="1" id="faxbli3" name="faxbli3" onclick="faxbli233(this.form)">
    <label for="faxbli3"> Same As Basic Address</label>
  </div>
</div>

<div class="form-group {{ $errors->has('contact_address') ? 'has-error' : ''}}">

  <label class="control-label col-lg-4  col-md-3"> Address  :

    <span class="star-required"></span></label>

    <div class="col-lg-5 col-md-8 col-xs-12 fsc-element-margin">

       <div class="row">

          <div class="col-xs-12">

             <input type="text"class="form-control fsc-input"

             id="contact_address" name="contact_address"

             placeholder=" Address 1" >

         </div>

     </div>

 </div>

</div>

<!-- <div class="form-group {{ $errors->has('contact_address1') ? 'has-error' : ''}}">

  <label class="control-label col-md-3"> Address 2

  : </label>

  <div class="col-lg-8 col-md-9 col-sm-12 col-xs-12 fsc-element-margin">

     <div class="row">

        <div class="col-md-9">

           <input type="text"

           class="form-control fsc-input" id="contact_address1"name="contact_address1"  placeholder=" Address 2">

       </div>

   </div>

</div>

</div> -->

<div class="form-group {{ $errors->has('contact_city') ? 'has-error' : ''}} {{ $errors->has('contact_city') ? 'has-error' : ''}}{{ $errors->has('contact_city') ? 'has-error' : ''}}">

  <label class="control-label col-lg-4  col-md-3">City / State / Zip :

    <span class="star-required"></span></label>

    <div class="col-lg-5 col-md-8 col-xs-12 fsc-element-margin">

       <div class="row">

          <div class="col-md-4 col-xs-4">

             <input type="text"

             class="form-control fsc-input"

             id="contact_city" name="contact_city"

             placeholder="City">

         </div>

         <div class="col-md-4 col-xs-4">

           <div class="dropdown">

             <select class="form-control" name="contact_state" id="contact_state" >

                <option value="">Select</option>

                <?php foreach($statedata as $row){ ?>

                    <option value="<?= $row->state ?>"><?= $row->state ?></option>

                    <?}?>
                    <option value="AN" >AN</option>
                    <option value="AP" >AP</option>
                    <option value="AR" >AR</option>
                    <option value="AS" >AS</option>
                    <option value="BR" >BR</option>
                    <option value="CH" >CH</option>
                    <option value="CT" >CT</option>
                    <option value="DH" >DH</option>
                    <option value="DL" >DL</option>
                    <option value="GA" >GA</option>
                    <option value="GJ" >GJ</option>
                    <option value="HP" >HP</option>
                    <option value="JH" >JH</option>
                    <option value="JK" >JK</option>
                    <option value="KA" >KA</option>
                    <option value="KL" >KL</option>
                    <option value="LA" >LA</option>
                    <option value="LD" >LD</option>
                    <option value="MH" >MH</option>
                    <option value="ML" >ML</option>
                    <option value="MN" >MN</option>
                    <option value="MP" >MP</option>
                    <option value="MZ" >MZ</option>
                    <option value="NL" >NL</option>
                    <option value="OR" >OR</option>
                    <option value="PB" >PB</option>
                    <option value="PY" >PY</option>
                    <option value="RJ" >RJ</option>
                    <option value="SK" >SK</option>
                    <option value="TG" >TG</option>
                    <option value="TN" >TN</option>
                    <option value="TR" >TR</option>
                    <option value="UP" >UP</option>
                    <option value="UT" >>UT</option>
                    <option value="WB" >WB</option>

                </select>

            </div>

        </div>

      <div class="col-md-4 col-xs-4">

         <input type="text"

         class="form-control fsc-input zip"

         id="contact_zip" name="contact_zip"

         maxlength="6" placeholder="Zip" >

     </div>

 </div>

</div>

</div>

<div class="form-group" style="margin-bottom:0px;">
 <label class="control-label col-lg-4 col-md-3"></label>
 <div class="col-lg-5 col-md-8 col-xs-12">
  <input type="checkbox" class="" id="bill1" name="billingtoo123" value="1" onclick="FillBilling123(this.form)"> <label for="bill1">Same as Business Telephone</label>
</div>
</div>

<div class="form-group">

  <label class="control-label col-lg-4  col-md-3">bank Telephone #:

    <span class="star-required"></span></label>

    <div class="col-lg-5 col-md-8 col-xs-12 fsc-element-margin">

     <div class="row">

        <div class="col-lg-5 col-xs-4">

           <input name="contact_telno1" value="" type="tel"

           id="contact_telno1"class="form-control bfh-phone"data-country="countries_states1"data-format="  (999) 999-9999"placeholder="(999) 999-9999" >

       </div>

   </div>

</div>

</div>

<!-- <div class="form-group">

  <label class="control-label col-md-3">Telephone No 2.#

  :</label>

  <div class="col-lg-8 col-md-9 col-sm-12 col-xs-12 fsc-element-margin">

   <div class="row">

    <div class="col-md-3">

     <input name="contact_telno2" type="tel"

     id="contact_telno2"class="form-control bfh-phone"

     data-country="countries_states1"data-format="  (999) 999-9999"placeholder="(999) 999-9999">

 </div>

</div>

</div>

</div> -->

<!-- <div class="form-group ">

  <label class="control-label col-md-3"><span class="bus"></span>

    Email : <span class="star-required"></span></label>

    <div class="col-lg-8 col-md-9 col-sm-12 col-xs-12 fsc-element-margin">

     <div class="row">

      <div class="col-md-6">

       <input type="email" class="form-control fsc-input valid" id="contact_email" name="contact_email" placeholder="Email ID" value="" aria-invalid="false">

   </div>

</div>

</div>

</div> -->

    <ul class="d-flex justify-between">
        <li><a class="prev_btn" style="cursor: pointer;"><< Previous</a></li>
        <li><a class="btn_new_cancel" style="margin-bottom:0px;" href="{{url('Ganesh-Admin/residentialLendor')}}">Cancel</a> </li>
        <li><a class="next_btn btnNext btnNext2 " style="display:none; cursor: pointer;">Next >></a></li>
    </ul>


<!-- <div><a class="btn_new_cancel" style="margin-left:830px;margin-top:30px;margin-bottom:-20px;" href="{{url('Ganesh-Admin/residentialLendor')}}">Cancel</a> </div>

<a class="btn btn-primary btnNext btnNext2 " style="display:none;">Next >></a>
<a class="btn btn-primary btnPrevious" ><< Previous</a> -->

</div>

<div class="tab-pane  " id="tab3">

  <div class="Branch" >

    <h4>Product Information</h4>

</div>

<!-- <div style="margin: 5%"></div> -->



    @php
    $typeofbusiness = DB::table('typeofbusiness')->get();
    @endphp
    <div class="form-group ">
     <label class="control-label col-lg-4 col-md-3">Type of Business : <span
        class="star-required"></span></label>
        <div class="col-lg-5 col-md-7 col-xs-12 fsc-element-margin">
            <div class="row">   
                <div class="col-md-10">
                    <select name="business_type[]" id="business_type" required="" class="form-control select2" multiple >
                        <option value=''>---Select---</option>
                        @foreach($typeofbusiness as $type)
                        <option value="{{$type->businessType}}" >{{$type->businessType}}</option>
                        @endforeach
                    
                    </select>
                </div>
                <div class="col-md-2 pm-btn">
                    <a href="#" data-toggle="modal" data-target="#addservice" class="redius" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>
                    <a href="#" data-toggle="modal" data-target="#listservice" class="redius">
                        <i class="fa fa-minus"></i>
                    </a>      
                </div>
            </div>
        </div>
        <div class="col-xs-1 purchase_estimate_date-asteriskbusiness_type error" style="color: red; padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

    </div>


    <ul class="d-flex justify-between">
        <li><a class="prev_btn" style="cursor: pointer;"><< Previous</a></li>
        <li><a class="btn_new_cancel" style="margin-bottom:0px;" href="{{url('Ganesh-Admin/residentialLendor')}}">Cancel</a> </li>
        <li><a class="next_btn btnNext btnNext3" style="display: none; cursor: pointer;" >Next >></a></li>
    </ul>

    <!-- <div><a class="btn_new_cancel" style="margin-left:830px;margin-top:56px;margin-bottom:-20px;" href="{{url('Ganesh-Admin/residentialLendor')}}">Cancel</a> </div>

<a class="btn btn-primary btnNext btnNext3" style="display: none;" >Next >></a>
<a class="btn btn-primary btnPrevious" ><< Previous</a> -->

</div>


<div class="tab-pane  " id="tab4">
<!-- <ul class="nav nav-tabs tabs1" role="tablist">
    <li role="presentation" <?php if (isset($_REQUEST['subaction'])) { ?>class="" <? } else { ?>class="active" <? } ?>  >
        <a href="#otherInner" aria-controls="settings" role="tab" data-toggle="tab">
            <span>Conversation Sheet</span>
        </a>
        
    </li>
    <li role="presentation" class="noteTab">
        <a href="#noteInner" aria-controls="profile" role="tab" data-toggle="tab">
            <span>Note</span>
        </a>
    </li>
</ul> -->
<div class="tab-content">
   <!--  <div role="tabpanel" <?php if (isset($_REQUEST['subaction'])) { ?> class="tab-pane " <? } else { ?> class="tab-pane active" <? } ?> id="otherInner">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="input_fields_wrap">
                <input name="convid[]" value="" type="hidden" placeholder="Last Name" id="convid" class="form-control">
                <input name="type" value="Bank" type="hidden" class="form-control">
                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-3 col-xs-12 nc-btn">Conversation Sheet:</label>
                    <div class="col-md-6 col-xs-10">
                        <input name="conversationsheet[]" value="" type="text" placeholder="Create Conversation Sheet" id="convsheet" class="form-control">
                    </div>  
                    <div class="col-md-1 col-xs-2">
                        <button class="btn btn-success" type="button" onclick="education_con_fields();"><i class="fa fa-plus" aria-hidden="true"></i></button>
                    </div>
                </div>
            </div>
            <div id="education_con_fields"></div>
                    
        </div>
    </div> -->
    <div role="tabpanel" <?php if (isset($_REQUEST['subaction'])) { ?> class="tab-pane " <? } else { ?> class="tab-pane active" <? } ?> id="noteInner">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="input_fields_wrap"> 
                <input name="noteid[]" value="" type="hidden" placeholder="Last Name" id="noteid" class="form-control">
                <input name="type" value="Bank" type="hidden" class="form-control">
                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-3 col-xs-12 nc-btn">Permenant Note::</label>
                    <div class="col-md-6 col-xs-10">
                        <input name="notes[]" value="" type="text" placeholder="Create Note" id="notes" class="form-control">
                    </div>  
                    <div class="col-md-1 col-xs-2">
                        <button class="btn btn-success" type="button" onclick="education_fields();"><i class="fa fa-plus" aria-hidden="true"></i></button>
                    </div>
                </div>
            </div>
            <div id="education_fields"></div>
                
        </div>

        <!-- <div class="card-footer">
            <div class="btn-box">
                <ul>
                    <li><input class="btn_new_save" type="submit" name="submit" value="Save"style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                    <li><a class="btn_new_cancel" href="{{url('fac-Bhavesh-0554/bankingsetup')}}">Cancel</a> </li>
                </ul>
            </div>
        </div> -->
        <div class="card-footer">
            <div class="col-md-offset-3 col-md-5">
                <div class="btn-box">
                    <ul>
                        <li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                        <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/bank')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a> </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
    <a class="prev_btn btnPrevious" style="cursor: pointer;"><< Previous</a>
</div>

</div> 

</div>



<!--Client Requirement tab End  -->

</div>

</div>

</div>

</form>
   
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6/css/select2.min.css" rel="stylesheet" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6/js/select2.min.js"></script>

<script>

  $(".selectpicker").select2({

  })

</script>



<script type="text/javascript">

    $("#contactnumber").mask("(999) 999-9999");

    $("#banknumber").mask("(999) 999-9999");

    $("#support_contactnumber").mask("(999) 999-9999");

    $("#csr_contactnumber").mask("(999) 999-9999");

    $("#contact_telno1").mask("(999) 999-9999");

    $("#contact_telno2").mask("(999) 999-9999");



    $("#zip").mask("99999");

    $(".routingnumber").mask("999999999");



     $('.btnNext1').click(function(){

      var form = $(this).closest("form");

      var validator = form.data("validator");

      var section = $(this).closest("div");

      var fields = section.find(":input");

      var bankname=$('#bankname').val();

      if (fields.valid()){

        $('.nav-pills > .active').next('li').find('a').trigger('click');

        $(".resactab1").removeClass("selected-bg");

        $(".resactab").removeClass("pointerevnent_none");

    }

    var res_type=$('#res_type').val();

    $('#purchase_type').val(res_type);

    });



    $('.btnNext2').click(function(){
          var form = $(this).closest("form");
          var validator = form.data("validator");
          var section = $(this).closest("div");
          var fields = section.find(":input");
          if (fields.valid()){
              $('#mytabs a[href="#tab3"]').tab('show');
              $(".resactab1").addClass("selected-bg");
              $(".resactab1").removeClass("pointerevnent_none");
              $(".resactab2").addClass("selected-bg");
              $(".resactab2").removeClass("pointerevnent_none");
          }
      });

      $('.btnNext3').click(function(){
      var form = $(this).closest("form");
      var validator = form.data("validator");
      var section = $(this).closest("div");
      var fields = section.find(":input");
      if (fields.valid()){
        $('#mytabs a[href="#tab4"]').tab('show');
              $(".resactab1").addClass("selected-bg");
              $(".resactab1").removeClass("pointerevnent_none");
    }
});


$('.btnPrevious').click(function(){

$('.nav-pills > .active').prev('li').find('a').trigger('click');

});
</script>

<script type="text/javascript">

      function isNumber(evt) {

        evt = (evt) ? evt : window.event;

        var charCode = (evt.which) ? evt.which : evt.keyCode;

        if (charCode > 31 && (charCode < 48 || charCode > 57)) {

          return false;

      }

      return true;

    }

  $.ajaxSetup({headers: {'X-CSRF-Token': $('input[name="_token"]').val()}});

  $(document).ready(function () {

    $.validator.addMethod("bankname", function (value, element) {

      return this.optional(element) || /^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}$/i.test(value);

  }, "Email Address is invalid: Please enter a valid email address.");

    var $validator = $("#bankingsetup_form").validate({

      rules: {

          bankname: {

            required: true,                            

        },



        borrower_zip: {

            required: true,

        }

    },

    messages: {

      bankname: {

        required: "Please Enter Bank Name",

    },

}

});

});



    









</script>

<script type="text/javascript">

  $('.js-example-tags').select2({

    tags: true,

    tokenSeparators: [",", " "]

});

  var flag = $("#hiddenflag").val();

  $('#addmore_Routing').click(function()

  {

     flag++;

     $('.Routing').append('<div class=" " id="row'+flag+'" style="margin-top: 10px;display: inline-flex;flex-wrap: wrap;width: 100%;"> <div class="col-lg-4 col-xs-4"><div class=""> <input type="text" placeholder="Bank Routing #" name="routingnumber[]" maxlength="9" minlength="2" class="form-control required routingnumber" id="routingnumber1" required="required"'+flag+'"></div></div><div class="col-lg-4 col-xs-4"><div class=""> <input type="text" placeholder="" name="routingnumber2[]"  class="form-control " id="routingnumber'+flag+'"></div></div><div class="col-lg-3 col-xs-3"><div class=""> <input type="text" placeholder="" name="routingnumber3[]" class="form-control" id="routingnumber'+flag+'"></div></div><div class="col-lg-1 col-xs-1 btnremove_Routing"style="padding-left: 0;"><div class=""><a id="bindAddMore" class="btn btn-primary"><i class=""> <span class="glyphicon glyphicon-minus" aria-hidden="true"></span></i> </a></div></div></div>');

 });





  $('.add_Routing_form').on('click','.btnremove_Routing',function(e)

  {

     e.preventDefault();

     $(this).parent('div').remove();

 });





  $('#bankname').on('blur', function () {

    var bankname = $("#bankname").val();

    $.get('{!!URL::to('get_checkbankname_duplication')!!}?bankname=' + bankname, function (data) {

        if (data >0) {

            $('.errors_message').show();

            $('.btn_new_save').prop("disabled", true);

        } else {

          $('.errors_message').hide();

          $('.btn_new_save').prop("disabled", false);

      }

  });

});



    $(document).on('change','#bank_countryId', function()

    {

        //console.log('htm');

        var id = $(this).val();

       





        if(id == 233){

            $("#contactnumber").mask("(999) 999-9999");

            $("#banknumber").mask("(999) 999-9999");

            $("#support_contactnumber").mask("(999) 999-9999");

            $("#csr_contactnumber").mask("(999) 999-9999");

            $("#zip").mask("99999");

        }else if(id== 101){

          $("#contactnumber").mask("(999) 999-9999");

          $("#banknumber").mask("(999) 999-9999");

          $("#support_contactnumber").mask("(999) 999-9999");

          $("#csr_contactnumber").mask("(999) 999-9999");

          $("#zip").mask("999999");

      }

      $.get('{!!URL::to('/getcountywise_state')!!}?id='+id, function(data)

      {  

        $('#bankstate').empty();

        $('#bankstate').append('<option value="">Select</option>');

        $.each(data, function(index, subcatobj)

        {

         $('#bankstate').append('<option value="'+subcatobj.state+'">'+subcatobj.state+'</option>');

     })



    });



  });



</script>







                        </div>



                    </div>



                </div>



            </div>



        </div>



    </section>
<div class="modal fade" id="addservice" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document" style="max-width:600px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="businessofType">Type of Business </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form id="business_ajax" action="#" method="post">

                        {{ csrf_field() }}
                        <div class="modal-body" style="width:100%">
                        <!-- </br> -->
                        <div class="">
                            <input type="text" id="businessType" name="businessType" class="form-control"
                                placeholder="Type of Business"  style="margin-left: 2px; ">
                        </div>
                        
                        <!-- <div class="col-md-12 text-center">

                            <div class="row"> 
                                <div class="col-md-12 col-sm-4 col-xs-12" style="display: flex; justify-content: center;"> 
                                    <input type="submit" value="Save" class="btn_new_save btn-primary1 " style="margin-right: 20px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-bottom: 0;">
                                    <button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Cancel</button> 
                                </div>
                            </div> 
                        </div> -->
                    </div>
                    <div class="modal-footer"style="padding-top: 0px;border: none;">
                        <div class="btn-box">
                            <ul>
                                <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="margin-right: 20px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-bottom: 0;"></li>
                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Cancel</button> </li>
                            </ul>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
         @php
         $typeofBusiness =  DB::table('typeofbusiness')->get();
         @endphp
         <div class="modal fade" id="listservice" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document" style="max-width: 600px;">
               <div class="modal-content">
                  <div class="modal-header">
                     <h4
                     class="modal-title" id="exampleModalLabel" style="display: inline">List Method of Payment</h4>
                     <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                    <!-- <div class="modal-body" style="width:100%">
                     <ul class="curency"  id="serv1111" style="margin: 0;padding: 0;">
                        @foreach($typeofBusiness as $typeofBusiness)
                        <li id="per_{{$typeofBusiness->id}}">
                            <span>{{$typeofBusiness->businessType}}</span>
                            <div class="d-flex">
                                
                                <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update" class="basicExampleModal2_update" data-id='{{$typeofBusiness->id}}' data-periodname='{{$typeofBusiness->businessType}}'>
                                    <span>
                                        <i class="fa fa-edit button_white_color" style=" "></i>
                                    </span>
                                </a> 
                                <a  class="delete22" data-id="{{$typeofBusiness->id}}">
                                    <span>
                                        <i class="fa fa-trash button_white_color" style=""></i>
                                    </span>
                                </a>
                            </div>
                        </li>

                        @endforeach
                     </ul>
                    </div> -->
                    <div class="modal-body" style="width:100%;">
                        <div id="serv1111">
                        <table id="businessTypeTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Business Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            @php
                                $typeofBusiness =  DB::table('typeofbusiness')->get();
                            @endphp

                                @foreach($typeofBusiness as $item)
                                    <tr id="per_{{$item->id ?? ''}}">
                                        <td>{{ $item->businessType ?? ''}}</td>
                                        <td style="text-align: center; vertical-align: middle;">
                                        <div style="display: inline-flex; align-items: center;">
                                            <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update"
                                            class="basicExampleModal2_update"
                                            data-id="{{ $item->id ?? ''}}"
                                            data-periodname="{{ $item->businessType ?? ''}}">
                                                <i class="fa fa-edit button_white_color"></i>
                                            </a>
                                            <a class="delete22" data-id="{{ $item->id ?? ''}}" style="margin-left: 10px;">
                                                <i class="fa fa-trash button_white_color"></i>
                                            </a>
                                        </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    </div>

                  <div class="modal-footer" style="padding-top: 0px;border: none;">
                    <div class="button-box">
                        <ul style="margin-top:0px;">
                            <li>
                                <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom:0px;">Cancel</button>
                            </li>
                        </ul>
                    </div>
                  </div>
               </div>
            </div>
        </div>

    <div class="modal fade" id="basicExampleModal2_update" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update Type of Business</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_type_business">
            {{csrf_field()}}
            <div class="modal-body" style="width:100%;">
               <input type="hidden" id="update_type_businessid" name="update_type_businessid"  class="form-control" value="" />
               <input type="text" id="update_businesstype" name="update_businesstype"  class="form-control" value="" />
            </div>
            <div class="modal-footer"style="padding-top: 0px;border: none;">
                <div class="button-box">
                    <ul style="margin-top:0px;">
                        <li>
                            <button type="button" id="" class="btn_new_save addopt2_update" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button>
                        </li>
                        <li>
                            <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom:0px;">Cancel</button>
                        </li>
                    </ul>
                </div>
            </div>
         </form>
      </div>
   </div>
</div>

<div class="modal fade" id="addtitle" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
    <div class="modal-dialog" role="document" style="">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h4 class="modal-title" id="addmonthdpayment">Title </h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="post" id="title_ajax" >

                {{ csrf_field() }}
                <div class="modal-body" style="display: flex;width: 100%;">
                
                  <div class="col-xs-12">
                      <input type="text"  name="title" id="titleadd" class="form-control"
                          placeholder="Title"  style="text-align: left;margin-left: 2px;">
                  </div>               
                
                </div>
                <div class="modal-footer">
                  <div class="col-xs-12">
                    <div class="btn-box">
                      <ul>
                        <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>
                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0;">Cancel</button> </li>
                      </ul>
                    </div>
                  </div>
                </div>
            </form>
        </div>
    </div>
</div>
@php
$Titles =  DB::table('fin_title')->orderby('title','asc')->get();
@endphp
<div class="modal fade" id="listtitle" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h4
            class="modal-title" id="exampleModalLabel" style="display: inline">Title</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <!-- <div class="modal-body"style="width: 100%;">
            <ul class="curency"  id="servs1111" style="padding: 0;">
            @foreach($Titles as $Title)
            
            <li id="per_{{$Title->id}}" style="display: flex;justify-content: space-between;align-items: center;">
              {{ ucwords(strtoupper($Title->title))}}
                <div class="per_right">
                    
                  
                  <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123" class="basicExampleModal2_update123" data-id='{{$Title->id}}' data-periodname='{{$Title->title}}'>
                    <span><i class="fa fa-edit button_white_color" style="font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                  </a>

                  <a class="delete2" data-id="{{ $Title->id }}" style="margin-right: 5px;">
                    <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                </a>

                </div>    
                
            </li>

            @endforeach
            </ul>
        </div> -->

        <div class="modal-body" style="width: 100%;">
            <div id="servs1111">
            <table id="titlesTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($Titles as $Title)
                        <tr id="per_{{ $Title->id }}">
                            <td>{{ ucwords(strtoupper($Title->title)) }}</td>
                            <!-- <td style="">
                                <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123"
                                class="basicExampleModal2_update123"
                                data-id="{{ $Title->id }}"
                                data-periodname="{{ $Title->title }}">
                                    <i class="fa fa-edit button_white_color" style="font-size: 15px; text-align: center; padding-top: 2px;"></i>
                                </a>
                                <a class="delete2" data-id="{{ $Title->id }}" style="margin-left: 10px;">
                                    <i class="fa fa-trash button_white_color" style="border: 1px solid #da0206; font-size: 15px; text-align: center; padding-top: 2px;"></i>
                                </a>
                            </td> -->
                            <td style="text-align: center; vertical-align: middle;">
                                <div style="display: inline-flex; align-items: center;">
                                    <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123"
                                    class="basicExampleModal2_update123"
                                    data-id="{{ $Title->id }}"
                                    data-periodname="{{ $Title->title }}"
                                    style="margin-right: 8px;">
                                        <i class="fa fa-edit button_white_color" style="font-size: 15px; padding-top: 2px;"></i>
                                    </a>
                                    <a class="delete2" data-id="{{ $Title->id }}">
                                        <i class="fa fa-trash button_white_color" style="border: 1px solid #da0206; font-size: 15px; padding-top: 2px;"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        </div>
        <div class="modal-footer">
          <div class="col-xs-12">
            <div class="btn-box">
              <ul>
                  <li>
                      <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom: 0;">Cancel</button>
                  </li>
              </ul>
            </div>

          </div>
        </div>
    </div>
</div>
</div>
<div class="modal fade" id="basicExampleModal2_update123" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document" style="width: 100%;max-width:600px;">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Title</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_title">
            {{csrf_field()}}
            <div class="modal-body" style="width:100%;">
               <input type="hidden" id="update_titleid" name="update_titleid"  class="form-control" value="" />
               <input type="text" id="update_titles" name="updatetitle"  class="form-control" />
            </div>
            <div class="modal-footer">
              <div class="col-xs-12">
                <div class="button-box">
                   <ul style="margin-top: 0;">
                      <li>
                         <button type="button" id="" class="addopt2_update btn_new_save" style="margin: 0;">Save</button>
                      </li>
                      <li>
                         <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin: 0;">Cancel</button>
                      </li>
                   </ul>
                </div>
              </div>
            </div>
         </form>
      </div>
   </div>
</div>

<script>
  $('document').ready(function () {
      $('#banknumber').on('input', function () {
          var banknumber=$('#banknumber').val();
          if (this.value != '') {
            $(".btnNext1").css({"display": "block"});
        } else {
            $(".btnNext1").css({"display": "none"});
        }
    });

    
});
</script> 
 
<script>

function checkasterisk(value) {
            if (value == "contact_first_name" || value == "contact_last_name") {
                var contact_first_name = $('#contact_first_name').val();
                var contact_last_name = $('#contact_last_name').val();
                if (contact_last_name.length > 0) {
                    $('.businessasterisk').hide();
                    $('.btnNext2').show();
                } else {
                    $('.businessasterisk').show();
                }
            }
            
        }

				$(document).ready(function() {
            $('#contact_first_name').on('input', function() {
                checkasterisk('contact_first_name');
            });

            $('#contact_last_name').on('input', function() {
                checkasterisk('contact_last_name');
            });
             
        });


        $('#bankname').keyup(function(e) {
        $('.purchase_estimate_date-asteriskname').hide();
    });
         $('#routingnumber1').keyup(function(e) {
        $('.purchase_estimate_date-asteriskrouting').hide(); 
    });

    $('#banknumber').keyup(function(e) {
        $('.btnNext1').show();
    });

    $('#business_type').change(function(e) {
        $('.purchase_estimate_date-asteriskbusiness_type').hide();
        $('.btnNext3').show();
    });
    
    function faxbli233(f) {
            if (f.faxbli3.checked == true) {
                f.contact_address.value = f.bankaddress.value;
                $('#contact_address').attr('readonly', 'readonly');
                f.contact_city.value = f.bankcity.value;
                $('#contact_city').attr('readonly', 'readonly');
                f.contact_state.value = f.bankstate.value;
                $('#contact_state').css('appearance', 'none');
                $('#contact_state').prop('disabled', true);
                $('#contact_state').attr('readonly', 'readonly');
                f.contact_zip.value = f.bankzip.value;
                $('#contact_zip').attr('readonly', 'readonly');
            } else {
                f.contact_address.value = '';
                $('#contact_address').removeAttr('readonly');
                f.contact_city.value = '';
                $('#contact_city').removeAttr('readonly');
                f.contact_state.value = '';
                $('#contact_state').removeAttr("readonly");
                $('#contact_state').val('');
                $('#contact_state').css('appearance', '');
                $('#contact_state').prop('disabled', false);
                f.contact_zip.value = '';
                $('#contact_zip').removeAttr('readonly');
            }
        }
         function FillBilling123(f) {
             if(f.billingtoo123.checked == true) {
               f.contact_telno1.value = f.banknumber.value;
                $('#contact_telno1').attr('readonly', 'readonly');
             } else {
                f.contact_telno1.value = '';
                $('#contact_telno1').removeAttr('readonly');
             }
         }
</script>
    <script>
    

        $('#addservice').on('hidden.bs.modal', function (e) {
            console.log('Modal hidden event triggered');
        });

        
        $('#business_ajax').submit(function (e) {
            e.preventDefault(); // Prevent the form from submitting normally
            
            var businessType = $('#businessType').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('bank.add') }}',
                data: $(this).serialize(),
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Successfully added!');
                        
                        // Append the new option to the select box
                        $('#business_type').append('<option value=' + businessType + '>' + businessType + '</option>');
                        
                        // Optionally, you can clear the input field
                        $('#businessType').val('');

                        $('#addservice').modal('hide');
                        $("#serv1111").load(" #serv1111 > *");
                    } else {
                        console.error('Error adding business type');
                    }
                },
                error: function (data) {
                    console.error('AJAX request failed');
                }
            });
        });

        $('.addopt2_update').click(function () {
       
            var businesstypeId = $('#update_type_businessid').val();
            var updatedBusinesstype = $('#update_businesstype').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('bank-update') }}',
                data: {
                    '_token': $('input[name=_token]').val(),
                    'businesstypeId': businesstypeId,
                    'updatedBusinesstype': updatedBusinesstype
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Type Of Business updated successfully!');
                         $("#serv1111").load(" #serv1111 > *");
                          $('#per_' + businesstypeId).text(businesstypeId);

                         $('#basicExampleModal2_update').modal('hide');
                    } else {
                        console.error('Error updating method of payment');
                    }
                },
                error: function () {
                    console.error('AJAX request failed');
                }
            });
        });


        

$(document).on('click','.basicExampleModal2_update' , function() {
     var id = $(this).attr('data-id');
     var period = $(this).attr('data-periodname');
     $('#update_type_businessid').val(id);
     $('#update_businesstype').val(period);
  });

        $(document).on('click', '.delete22', function (e) {
    
            e.preventDefault();
            var BusinesstypeId = $(this).data('id');
            
            if(confirm("Are you sure you want to delete this record?")) {
                $.ajax({
                    type: 'POST',
                    url: '{{ route('bank.delete') }}',
                    data: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                        'BusinesstypeId': BusinesstypeId
                    },
                    success: function (data) {
                        if (data.status === 'success') {
                            alert('Record deleted successfully!');
                            $('#per_' + BusinesstypeId).remove(); // Remove the list item from the DOM
                            $("#serv1111").load(" #serv1111 > *");
                        } else {
                            console.error('Error deleting record');
                        }
                    },
                    error: function () {
                        console.error('AJAX request failed');
                    }
                });
            }
        });
</script>
<script>
$(document).ready(function() {
    $('#titlesTable').DataTable({
        "paging": true,
        "lengthChange": false, 
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
    });
});
</script>

<script>
    $(document).ready(function() {
        $('#businessTypeTable').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
        });
    });
    </script>

<script>
   $(document).ready(function() {
    $('.select2').select2();
});
</script>
    <script>
    var highestconvsheet = 0;

    function education_con_fields() {
        var objTo = document.getElementById('education_con_fields');
        
        var divtest = document.createElement("div");
        highestconvsheet++;
        divtest.setAttribute("class", "form-group removeclass" + highestconvsheet);
        divtest.innerHTML = '<label class="control-label col-lg-4 col-md-3 col-xs-12 nc-btn">Conversation Sheet :</label><div class="col-md-6 col-xs-10"><input name="conversationsheet[]" value="" type="text" id="convsheet" placeholder="Create Note" class=" form-control" /></div></div><div class="col-md-1 col-xs-2"> <button class="btn-1 btn btn-danger" type="button" onclick="remove_education_fields(' + highestconvsheet + ');"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';
        objTo.appendChild(divtest);
        $(".effective_date").datepicker({
            autoclose: true,
            orientation: "top",
            endDate: "today"
        });
    }
  function remove_education_fields(rid) {
    $('.removeclass' + rid).remove();
    // Update highestNote if the removed note was the highest note
    if (rid == highestconvsheet) {
        highestconvsheet--;
    }
    };

var highestNote = 0;

    function education_fields() {
        var objTo = document.getElementById('education_fields');
        
        var divtest = document.createElement("div");
        highestNote++;
        divtest.setAttribute("class", "form-group removeclass" + highestNote);
        divtest.innerHTML = '<label class="control-label col-lg-4 col-md-3 col-xs-12 nc-btn">Note :</label><div class="col-md-6 col-xs-10"><input name="notes[]" value="" type="text" id="notes" placeholder="Create Note" class=" form-control" /></div></div><div class="col-md-1 col-xs-2"> <button class="btn-1 btn btn-danger" type="button" onclick="remove_education_fields(' + highestNote + ');"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';
        objTo.appendChild(divtest);
        $(".effective_date").datepicker({
            autoclose: true,
            orientation: "top",
            endDate: "today"
        });
    }
  function remove_education_fields(rid) {
    $('.removeclass' + rid).remove();
    // Update highestNote if the removed note was the highest note
    if (rid == highestNote) {
        highestNote--;
    }
    };

    $(document).ready(function () {
    $('#addtitle').on('hidden.bs.modal', function (e) {
        console.log('Modal hidden event triggered');
    });
    
    $('#title_ajax').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally
        
        var titleadd = $('#titleadd').val();
        
        if(titleadd != "")
        {
        $.ajax({
            type: 'POST',
            url: '{{ route('ftitle.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                    alert('Successfully added!');
                    $('#contact_title').append('<option value="' + titleadd + '" id="per_' + data.id + '">' + titleadd + '</option>');
                    $('#titleadd').val('');
                    $('#addtitle').modal('hide');
                    $("#servs1111").load(location.href + " #servs1111 > *");
                } else {
                    console.error('Error adding business type');
                }
            },
            error: function (data) {
                console.error('AJAX request failed');
            }
        });
        }
    });
});
$(document).ready(function () {
    $('.addopt2_update').click(function () {
    
        var update_titleid = $('#update_titleid').val();
        var updatetitle = $('#update_titles').val();

        $.ajax({
            type: 'POST',
            url: '{{ route('ftitle-update') }}',
            data: {
                '_token': $('input[name=_token]').val(),
                'update_titleid': update_titleid,
                'updatetitle': updatetitle
            },
            success: function (data) {
                if (data.status === 'success') {
                    alert('Title updated successfully!');
                        $("#servs1111").load(" #servs1111 > *");
                        $('#per_' + update_titleid).text(updatetitle);

                        $('#basicExampleModal2_update123').modal('hide');
                } else {
                    console.error('Error updating method of payment');
                }
            },
            error: function () {
                console.error('AJAX request failed');
            }
        });
    });
        
});


$(document).on('click','.basicExampleModal2_update123' , function() {
    var id = $(this).attr('data-id');
    var period = $(this).attr('data-periodname');

    $('#update_titleid').val(id);
    $('#update_titles').val(period);
});

$(document).ready(function () {
    $(document).on('click', '.delete2', function (e) {
        e.preventDefault();
        
        var BusinesstypeId = $(this).data('id');

        if (!BusinesstypeId) {
            console.error("No ID found for deletion");
            return;
        }

        if (confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                url: '{{ route('title.deletee') }}',
                type: 'POST',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id': BusinesstypeId  // Make sure it matches the controller's expected parameter
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#per_' + BusinesstypeId).remove(); // Remove from DOM
                        $("#servs1111").load(" #servs1111 > *"); // Reload the section
                    } else {
                        alert('Error deleting record.');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', error);
                }
            });
        }
    });
});

</script>
    @endsection()