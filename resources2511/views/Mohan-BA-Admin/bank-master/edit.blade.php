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
.select2-container--default .select2-selection--multiple {
    background-color: white;
    border: 1px solid #2fa6f2 !important;
    border-radius: 0 !important;
    cursor: text;
}
.select2-container--default.select2-container--focus .select2-selection--multiple {
    border: 1px solid #2fa6f2 !important;
    outline: 0;
}

  .dataTables_length, .dataTables_info {
    width: 25% !important;
    display: inline-block;
  }
  .btn {
    -webkit-border-radius: 2px;
    -moz-border-radius: 2px;
    border-radius: 2px;
    -moz-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.2);
    -webkit-box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.2);
    box-shadow: 0px 1px 2px 0 rgba(0, 0, 0, 0.2);
    padding: 3px 15px;
    margin-right: 10px;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: var(--font16);
    margin: 0 5px; 
}

td.action-column {
    text-align: center;
}

.action-icons {
    display: flex;
    justify-content: center;
    gap: 10px; 
}


.btn-action {
  margin: 0px 0px 0px 0px;
}

.btn-actions {
  margin: 0px 0px 0px 0px;
}

  ul.curency li {
	border: 1px solid;
	padding: 5px 10px;
	margin-bottom: 7px;
	list-style: none;
}

#listservice ul.curency li {
	display: flex;
	justify-content: space-between;
	align-items: center;
}
      .panel-primary > .panel-heading {
        color: #fff;
        background-color: white;
        border-color: white;
      }
      /* .panel {
        box-shadow: none;
        border: none;
        margin-bottom: 0;
        padding-bottom: 0 !important;
      } */
      input[type="file"] {
        opacity: 1 !important;
        position: unset;
        text-align: left !important;
      }
    .error{

        color: red;

    }

    #myModalcontactinfopopup .modal-body{

        padding: 5px 5px !important;

    }

    #myModalcontactinfopopup .form-group {

        margin-bottom: 10px !important;

    }

    #myModalcontactinfopopup .form-control {

        /* height: 25px !important; */

        padding: 0px 5px !important;

    }

    #myModalcontactinfopopup .control-label{

        padding-top: 0px !important;

    }



    .Branch1 {

    /*width: 70%;*/

    /*! float: left; */

    /*! margin: 0 0 12px 0; */

    text-align: center;

    background: #fff2b3 !important;

    border: 2px solid #103b68;

    padding: 4px 0;

    margin: auto;

    /*! margin-top: 0px; */

    /*! margin: 0 0 10; */

}

.nav-tabs > li {

    /*width:32% !important;*/

} 



.Branch1 h1 {

    padding: 0px;

    margin: 0px 0 0 0;

    color: #103b68 !important;

    font-size: 22px;

}

ul.nav.nav-tabs.tabs1 {

    padding: 12px;

    /* background: #fffaf4 !important; */

    border: 1px solid #3598dc !important;

}

/* ul.nav.nav-tabs.tabs1>li>a {

    background: #ffe2bf !important;

    color: black !important;

    border: 1px solid #ff9a1e !important;

} */

/* ul.nav.nav-tabs.tabs1 > li.active > a, ul.nav.nav-tabs.tabs1 > li.active > a:focus, ul.nav.nav-tabs.tabs1 > li.active > a:hover {

    border: 1px solid #945201;

    background: #ff9a1e !important;

    color: #ffffff !important;

} */

input[type=checkbox] {

    opacity: 1;

    position: absolute;

}



element.style {

}

.form-control:not(select) {

    -webkit-appearance: none;

    -moz-appearance: none;

    appearance: none;

}

.p-l-10 {

    padding-left: 10px;

}

.form-control, .form-control-insu {

    border: 1px solid #2fa6f2 !important;

}
.dataTables_length {
	width: 25%;
	float: left;
  text-align: left;
}
.dataTables_info {
	width: 25%;
	text-align: left;
}
.dataTables_filter {
	width: 40%;
	float: left;
	margin-top: 0px;
	margin-bottom: 10px;
}
/* .col-md-2:has(#addmore_Routing) {text-align: right;} */
.nav-tabs > li{width: calc(25% - 10px) !important;margin: 2px 5px 0 5px;}
.add-btn {text-align: right;margin-bottom: -35px;}
#step8 .tabs1 > li {width: calc(50% - 10px) !important;}
.Branch h4 {margin: 0;}
.modal-header {position: relative;padding-right: 30px !important;}
.close-btn {position: absolute;right: 10px;top: 50%;transform: translateY(-50%);}
#step8 > .tabs1,#note > .nav.nav-tabs {margin-bottom: 15px;}
#note > .nav.nav-tabs > li{width: calc(47% - 10px) !important;}
#myModalcontactinfopopup .btn-box > ul li > button {margin: 0 !important;}
.btn-box > ul{width: 100%;}
.btn-box > ul > li > a, .btn-box > ul > li > button,.btn-box > ul > li > input {margin: 0 !important;}
#conversation_sheet .control-label.col-md-4.text-right.sele-label ,
#notesModal .control-label.col-md-4.text-right.sele-label 
{padding-top: 0 !important;padding-right: 0;}
#conversation_sheet .col-md-8.select-type-user,
#notesModal .col-md-8.select-type-user 
{padding-left: 18px;}
.date-box {padding-right: 10px;}
.pr-15 {padding-right: 15px;}
.btn_new_cancel {
	padding: 0px !important;
	width: 78px !important;
	height: 26px !important;
	border-radius: 7px !important;
	margin-left: 0 !important;
}
.p-0{padding:0;}
.table-responsive > .table-bordered > tbody > tr > td:first-child, .table-responsive > .table-bordered > tbody > tr > th:first-child, .table-responsive > .table-bordered > tfoot > tr > td:first-child, .table-responsive > .table-bordered > tfoot > tr > th:first-child, .table-responsive > .table-bordered > thead > tr > td:first-child, .table-responsive > .table-bordered > thead > tr > th:first-child {
    border-left: 1px solid #000;
}
.table > caption + thead > tr:first-child > td, .table > caption + thead > tr:first-child > th, .table > colgroup + thead > tr:first-child > td, .table > colgroup + thead > tr:first-child > th, .table > thead:first-child > tr:first-child > td, .table > thead:first-child > tr:first-child > th {
    border-top: 1px solid #000;
}
.table-responsive > .table-bordered > tbody > tr:last-child > td, .table-responsive > .table-bordered > tbody > tr:last-child > th, .table-responsive > .table-bordered > tfoot > tr:last-child > td, .table-responsive > .table-bordered > tfoot > tr:last-child > th {
    border-bottom: 1px solid #000;
}
.table-responsive > .table-bordered > tbody > tr > td:last-child, .table-responsive > .table-bordered > tbody > tr > th:last-child, .table-responsive > .table-bordered > tfoot > tr > td:last-child, .table-responsive > .table-bordered > tfoot > tr > th:last-child, .table-responsive > .table-bordered > thead > tr > td:last-child, .table-responsive > .table-bordered > thead > tr > th:last-child {
    border-right: 1px solid #000;
}
.nav-tabs > li {
    width: calc(25% - 10px) !important;
    margin: 2px 5px 0 5px;
}
input[type="checkbox"], input[type="radio"] {
	  margin: 7px 0 0;
    /* margin-top: 1px \9; */
    line-height: normal;
    width: 20px;
    height: 20px;
}
.panel-heading > ul#myTab {
	display: flex;
	align-items: center;
	flex-wrap: wrap;
	row-gap: 5px;
}
.modal-dialog {
	max-width: 600px;
}
@media (max-width:1100px) {
  .dataTables_length, .dataTables_info {
    width: 50% !important;
    display: inline-block;
  }
}
@media (max-width:520px) {
  .dataTables_length, .dataTables_info {
    width: 100% !important;
    display: inline-block;
  }
}
@media (min-width: 992px) {

  #conversationModal .form-group > .col-md-10,
  #notesModal .form-group > .col-md-10 
  {padding-left: 0;}
  .date-box > .col-md-5 {
    padding-right: 0;
    text-align: right;
  }
}
@media (max-width: 991px) {
  section.content-header.page-title h1{width: 100%; text-align: center;}
  .error {padding-left: 15px !important;margin-top: 5px;}
  .time-box .col-md-8.p-0 {padding-left: 15px;}
  .day-box .col-md-7.p-0 {padding-left: 15px;}
  .time-box .col-md-8.p-0 {padding-left: 15px;}
  .day-box .col-md-7.p-0 {padding-left: 15px;}
  .date-box {padding: 0;}
  .date-box .pr-0 {padding-right: 15px;}
  .day-box .col-md-7.p-0 {padding-right: 15px;}
  .p-0{padding:0 15px;}
      .col-xs-8 {
        width: 66.66666667%;
        margin-bottom: 5px;
      }
      .col-xs-4 {
        width: 33.33333333%;
        margin-bottom: 5px;
      }
      .col-md-4 {
        margin-bottom: 5px;
      }
      input[type="checkbox"], input[type="radio"] {
        margin: 0px 0 0;
        margin-top: 1px\9;
        line-height: normal;
      }
      .nav-tabs > li {
        width: calc(50% - 4px) !important;
        margin: 0 2px !important;
      }
      .dataTables_length {
        width: 100%;
        float: unset;
        text-align: center;
      }
      .dataTables_info {
        width: 100%;
        text-align: center;
      }
      div.dataTables_wrapper div.dataTables_paginate {
        margin: 0;
        white-space: normal;
        text-align: center;
      }
      .dataTables_paginate {
        float: unset;
      }
}
@media (max-width: 768px) {
        .col-xs-3 {
          width: 100%;
          margin-bottom: 5px;
      }
      .col-xs-4 {
          width: 100%;
          margin-bottom: 5px;
      }
      .col-md-1 {
          margin-bottom: 5px;
      }
      .p-0{
          padding:0 15px;
      }
      .col-xs-8 {
        width: 100%;
        margin-bottom: 5px;
      }
      .col-md-4 {
        margin-bottom: 5px;
      }
    }
@media (max-width: 767px) {
  .Branch h4 {text-align: center !important;}
}
@media (max-width: 767px) {
  .modal .modal-dialog {
    width: 95% !important;
    margin-left: auto;
    margin-right: auto;
  }
}
@media (max-width:614px) {
  .table-responsive:has(#temporarynote_banktable) {
    overflow-x: hidden !important;
  }

  .table-responsive:has(#temporarynote_banktable) table {
    display: block !important;
    overflow-x: auto !important;
  }
}
@media (max-width:599px) {
  .table-responsive:has(#contact_info_table) {
    overflow-x: hidden !important;
  }

  .table-responsive:has(#contact_info_table) table {
    display: block !important;
    overflow-x: auto !important;
  }
}
@media (max-width:551px) {
  .table-responsive:has(#conversationsheet_banktable) {
    overflow-x: hidden !important;
  }

  .table-responsive:has(#conversationsheet_banktable) table {
    display: block !important;
    overflow-x: auto !important;
  }
}

@media (max-width:580px) {
  .add-btn {
    text-align: center;
    margin-bottom: 0;
  }
}
@media (max-width: 550px) {
  .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9{width: 100%; }
  .col-md-2:has(#addmore_Routing) {text-align: left; margin-top: 10px;}
  .name-box > .fsc-element-margin .col-xs-1 {padding-left: 15px !important;padding-right: 15px !important;}
  .nav-tabs > li{width: calc(50% - 10px) !important;margin: 2px 5px 0 5px;}
  #step8 .tabs1 > li {width: calc(100% - 10px) !important;}
}

@media (max-width: 420px) {
  #note > .nav.nav-tabs > li{width: calc(100% - 10px) !important;}
}

@media (min-width:1200px) and (max-width:1300px) {
  .form-group > .col-lg-6 {width: 55%;}
}
@media (max-width:350px) {
  .nav-tabs > li {
    width: 98% !important;
  }
}

#contact_info_table_wrapper > .dt-buttons {
    float: right;
    margin-bottom: 0px;
    margin-right: 57px;
}

.dt-buttons {
    float: right;
    margin-bottom: 0px;
    margin-right: 100px;
}

#myModalcustomershseetAdd .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px !important;
}

#basicExampleModal3 .modal-dialog {
    max-width: 800px !important;
}

#myModalcustomershseet .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px !important;
}

#myModalcustomershseet .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 32px !important;
    padding-left: 4px !important;
    margin-top: -1px !important;
}

#myModalnotes .select2-container--default .select2-selection--single .select2-selection__rendered, #notesModaladdbank .select2-container--default .select2-selection--single .select2-selection__rendered, #notesModal .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 33px !important;
    padding-left: 3px !important;
}

   
</style>



<div class="content-wrapper" style="margin:0">

    <section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{url('Ganesh-Admin/residentialLendor')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-7 text-right">
         <h3 style="margin:0;">Bank Information / View / Edit</h3>
      </div>
   </div>
</section>
<div class="panel-body" style="padding: 0 15px;">
    <section class="content" style="padding: 0 10px;">

	<div class="row" style="padding-top: 0;">

		<div class="">

			<div class=" with-nav-tabs panel-primary">
<div class="box-header"style="padding-top: 5px;">
			      

				<div class="">

				    <div class="panel with-nav-tabs panel-primary">

            <?php
                     $activeTab = (int) request('tab', 1);

                    // Allow tab 1 to 11
                    if ($activeTab < 1 || $activeTab > 11) {
                        $activeTab = 1;
                    }

                    $active1  = ($activeTab == 1) ? 'active' : '';
                    $active2  = ($activeTab == 2) ? 'active' : '';
                    $active3  = ($activeTab == 3) ? 'active' : '';
                    $active4  = ($activeTab == 4) ? 'active' : '';
                    $active5  = ($activeTab == 5) ? 'active' : '';
                    $active6  = ($activeTab == 6) ? 'active' : '';
                    $active7  = ($activeTab == 7) ? 'active' : '';
                    $active8  = ($activeTab == 8) ? 'active' : '';
                    $active9  = ($activeTab == 9) ? 'active' : '';
                    $active10 = ($activeTab == 10) ? 'active' : '';
                    $active11 = ($activeTab == 11) ? 'active' : '';

                   

                    ?>

                        <div class="panel-heading">

                            <ul class="nav nav-tabs" id="myTab">

                                <li class="{{$active1}}"><a href="#tab1primary" data-toggle="tab" aria-expanded="true">Bank Info</a></li>

                                <li class="{{$active2}}"><a href="#tab2primary" data-toggle="tab" aria-expanded="true">Contact Info </a></li>

                                <li class="{{$active3}}"><a href="#tab3primary" data-toggle="tab" aria-expanded="false">Product</a></li>

                                <li class="{{$active4}}"><a href="#step8" data-toggle="tab" aria-expanded="false">Misc</a></li>

                            </ul>

                        </div>

                    



                        @if(session()->has('success'))

                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                        @endif

						<div class="panel-body">

                            <div class="tab-content">

                                <div class="tab-pane {{$active1}}" id="tab1primary" >

                                    <div class="Branch">

                                      <h1>Bank Information</h1>

                                  </div>


                                  <form method="post" action="{{route('bank.update',$bankdata->id)}}" class="form-horizontal" enctype="multipart/form-data">    

                                    {{csrf_field()}} {{method_field('PATCH')}}     

                                    <div class="form-group {{ $errors->has('bankname') ? ' has-error' : '' }}">

                                     <label class="control-label col-lg-4  col-md-4">Bank Name : </label>

                                     <div class="col-lg-6 col-md-7">

                                        <input name="bankname" type="text" id="bankname" class="form-control p-l-10" value="{{$bankdata->bankname}}" required="required">                     

                                            @if ($errors->has('bankname'))

                                            <span class="help-block">

                                            <strong>{{ $errors->first('bankname') }}</strong>

                                        </span>

                                        @endif

                                      </div>
                                      

                             </div>



                             <div class="form-group {{ $errors->has('bankaddress') ? ' has-error' : '' }}">

                                <label class="control-label col-lg-4  col-md-4"> Country : <span class="star-required"></span></label>

                                <div class="col-lg-2 col-md-2">

                                    <select class="form-control" name="bank_countryId"  id="bank_countryId">

                                        <option value="">Select</option>

                                        @foreach($countriesmaster as $country)

                                        <option value="{{$country->id}}" <?php if($country->id==$bankdata->bank_countryId){?> Selected <?}?>>{{$country->iso3}}</option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>

                            <div class="form-group {{ $errors->has('bankaddress') ? ' has-error' : '' }}">

                                <label class="control-label col-lg-4  col-md-4">Address : <span class="star-required"></span></label>

                                <div class="col-lg-6 col-md-7">

                                    <input name="bankaddress" type="text" id="bankaddress" class="form-control p-l-10" value="{{$bankdata->bankaddress}}" > @if ($errors->has('bankaddress'))

                                    <span class="help-block">

                                        <strong>{{ $errors->first('bankaddress') }}</strong>

                                    </span>

                                    @endif

                                </div>

                            </div>

                            <div class="form-group">

                                <label class="control-label  col-lg-4 col-md-4">City / State / Zip : <span class="star-required"></span></label>

                                <div class="col-lg-6 col-md-7">

                                    <div class="row">

                                        <div class="col-md-4 col-xs-4">

                                            <input name="bankcity" type="text" id="" class="form-control" value="{{$bankdata->bankcity}}" >

                                        </div>

                                        <div class="col-md-4 col-xs-4">

                                            <select class="form-control" name="bankstate" id="bankstate">

                                                <option value="">Select</option>

                                            </select>

                                        </div>

                                        <div class="col-md-4 col-xs-4">

                                            <input name="bankzip" id="zip" type="text"  class="form-control" value="{{$bankdata->bankzip}}" >

                                        </div>

                                    </div>

                                </div>

                            </div>



                            <!-- <div class="form-group">
                              <label class=" col-lg-4 col-md-4 control-label">Bank Routing # :</label>
                              <div class="col-lg-6 col-md-7">
                                  <div class="add_Routing_form">
                                    <?php $routnig_no = explode(", ",$bankdata->routingnumber)?>

                                    <?php $i=0;foreach($routnig_no as $row){?>

                                      <div class="row" id="row<?=$i?>" style="margin-top: 5px;">
                                        <div class="col-lg-10 col-xs-10">
                                          <input type="text" placeholder="Bank Routing Number" name="routingnumber[]" maxlength="9" minlength="2" class="form-control required routingnumber" id="routingnumber1" value="<?=$row?>" required="required">
                                        </div>
                                        <div class="col-md-2 col-xs-2">                                        

                                          <?php  if($i==0){?>

                                            <a id="addmore_Routing" class="readmore1"><i class="btn btn-warning" aria-hidden="true"> Add</i></a><?}else{?>

                                            <a href="javascript:void(0)" onclick="btnremove_Routing(<?=$i?>)"><i class="btn btn-danger btn-xs" aria-hidden="true"> Remove</i></a>

                                          <?}?>                                                   
                                        </div>
                                      </div>

                                    <?$i++;}?>

                                    <input type="hidden" id="hiddenflag"  name="hiddenflag" value="<?=count($routnig_no) ?>">

                                    <div class="Routing" id="Routing"></div>

                                  </div>

                              </div>
                               
                             </div> -->

                             <div class="form-group" style="margin-bottom:0px;">
                              <label class=" col-lg-4 col-md-4 control-label">Bank Routing # :</label>
                              <div class="col-lg-6 col-md-7">
                                  <div class="add_Routing_form">
                                      <?php 
                                          $routing_no = explode(", ", $bankdata->routingnumber);
                                          $routing_no2 = explode(", ", $bankdata->routingnumber2);
                                          $routing_no3 = explode(", ", $bankdata->routingnumber3);
                                      ?> 

                                      <?php $i = 0; foreach ($routing_no as $row): ?>
                                          <div class="row" id="row<?=$i?>" style="margin-bottom:8px;">
                                              <div class="col-lg-4 col-xs-4">
                                                  <input type="text" placeholder="Bank Routing #" name="routingnumber[]" maxlength="9" minlength="2" class="form-control required routingnumber" id="routingnumber1" value="<?=$row?>" required="required">
                                              </div>
                                              <div class="col-lg-4 col-xs-4">
                                                  <!-- Use $routing_no2[$i] to assign values to the second input field -->
                                                  <input type="text" placeholder="" name="routingnumber2[]"  class="form-control " id="routingnumber2" value="<?=isset($routing_no2[$i]) ? $routing_no2[$i] : ''?>">
                                              </div>
                                              <div class="col-lg-3 col-xs-3">
                                                  <!-- Use $routing_no3[$i] to assign values to the third input field -->
                                                  <input type="text" placeholder="" name="routingnumber3[]"  class="form-control " id="routingnumber3" value="<?=isset($routing_no3[$i]) ? $routing_no3[$i] : ''?>">
                                              </div>
                                              <div class="col-lg-1 col-xs-2 pl-0" style="padding-left: 0px;">
                                                  <?php if ($i == 0): ?>
                                                      <a id="addmore_Routing" class="btn btn-primary readmore1">
                                                          <i class="" aria-hidden="true"><span class="glyphicon glyphicon-plus"></span></i>
                                                      </a>
                                                  <?php else: ?>
                                                      <a href="javascript:void(0)" onclick="btnremove_Routing(<?=$i?>)">
                                                          <i class="btn btn-danger" aria-hidden="true"> Remove</i>
                                                      </a>
                                                  <?php endif; ?>
                                              </div>
                                          </div>
                                      <?php $i++; endforeach; ?>

                                      <input type="hidden" id="hiddenflag" name="hiddenflag" value="<?=count($routing_no)?>">
                                      <div class="Routing" id="Routing" style="margin-bottom: 10px;"></div>
                                  </div>
                              </div>
                             </div>

                             <div class="form-group">

                                <label class=" col-lg-4 control-label col-md-4">Bank Telephone #: <span class="star-required"></span></label>

                                <div class="col-lg-6 col-md-7">

                                    <div class="row">

                                        <div class="col-lg-4 col-md-5 col-xs-4">

                                            <input name="banknumber" type="tel" id="banknumber" class="form-control p-l-10"  placeholder="(999) 999-9999"  value="{{$bankdata->banknumber}}">  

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

                                <label class=" col-lg-4 control-label col-md-4">Main Telephone #: <span class="star-required"></span></label>

                                <div class="col-lg-6 col-md-7">

                                    <div class="row">

                                        <div class="col-lg-4 col-md-5 col-xs-4">

                                            <input name="contactnumber" type="tel" id="contactnumber" class="form-control p-l-10"  placeholder="(999) 999-9999"  value="{{$bankdata->contactnumber}}">  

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

                                <label class="control-label col-lg-4  col-md-4">Support Telephone #: <span class="star-required"></span></label>

                                <div class="col-lg-6 col-md-7">

                                    <div class="row">

                                        <div class="col-lg-4 col-md-5 col-xs-4">

                                            <input name="support_contactnumber"  type="tel" id="support_contactnumber" class="form-control p-l-10"  placeholder="(999) 999-9999" value="{{$bankdata->support_contactnumber}}">                   @if ($errors->has('contactnumber'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('contactnumber') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                    </div>

                                </div>

                            </div>  

                            <div class="form-group">

                                <label class="control-label col-lg-4  col-md-4">Customer Service Rap Telephone #: <span class="star-required"></span></label>

                                <div class="col-lg-6 col-md-7">

                                    <div class="row">

                                        <div class="col-lg-4 col-md-5 col-xs-4">

                                            <input name="csr_contactnumber" type="tel" id="csr_contactnumber" class="form-control p-l-10" placeholder="(999) 999-9999" value="{{$bankdata->csr_contactnumber}}">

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

                             <label class="control-label col-lg-4  col-md-4">Website :</label>

                             <div class="col-lg-6 col-md-7">

                                <input name="bankwebsite" type="text" id="bankwebsite" class="form-control p-l-10" placeholder=" Enter Website"  value="{{$bankdata->bankwebsite}}" >

                                @if ($errors->has('bankwebsite'))

                                <span class="help-block">

                                 <strong>{{ $errors->first('bankwebsite') }}</strong>

                             </span>

                             @endif

                         </div>

                     </div>

                     <div class="form-group ">

                         <label class="control-label col-lg-4  col-md-4">Active : <span class="star-required"></span></label>

                         <div class="col-lg-6 col-md-7">

                            <input type="checkbox" id="is_active_flag" name="is_active_flag" value="{{$bankdata->is_active_flag}}" <?php if($bankdata->is_active_flag==1){?> checked <?}?>>



                        </div>

                    </div>

                    <div class="form-group {{ $errors->has('bcard') ? 'has-error' : ''}}">
                      <label class="control-label col-lg-4 col-md-3">Business Card : </label>
                      <div class="col-lg-5 col-md-7 ac">
                          <div class="row">
                              <div class="col-md-6">
                                  <input type="file" class="form-control fsc-input" id="bcard" name='bcard' >
                                  @if ($errors->has('bcard'))
                                  <span class="help-block">
                                      <strong>{{ $errors->first('bcard') }}</strong>
                                  </span>
                                  @endif
                              </div>
                            
                              @if(!empty($bankdata->bcard))
                              <div class="col-md-6">
                                <div style="display: block; max-width: 180px; height: auto;width: 100%;margin: 0 auto;" id="image">
                                  <img width="100%" height="100%" id="preview_image_5" src="{{ asset('public/employeeimage/') }}/{{ $bankdata->bcard }}" />
                                </div>
                              </div>
                              @else
                                <div class="col-md-6">
                                  <img id="bcard-preview" src="#" alt="Image Preview" style="display: none; max-width: 100%; height: auto;">
                              </div>
                              @endif
                          </div>
                      </div>
                  </div>
                  <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const fileInput = document.getElementById('bcard');
                        const previewImage = document.getElementById('preview_image_5');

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

                    <?php if($bankdata->routingnumber_flag==1){?>

                      <div class="form-group ">

                         <label class="control-label col-lg-4  col-md-4">Routing Number Correct (Y/N) : <span class="star-required"></span></label>

                         <div class="col-lg-6 col-md-7">

                            <select name="routingnumber_flag" id="routingnumber_flag" class="form-control p-l-6">

                               <option value="">Select Routing Verification(Y/N)</option>

                               <option value="0">Yes</option>

                               <option value="1">No</option>

                           </select>



                       </div>

                   </div>

                   <?}?>





                   <div class="card-footer" >
                    <div class="btn-box">
                      <ul>
                        <li><input class="btn_new_save" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                        <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/residentialLendor')}}">Cancel</a> </li>
                      </ul>
                    </div>
                </div>

            </form>

        </div>

<div class="tab-pane {{$active2}}" id="tab2primary">

  <div class="input_fields_wrap_text">

    <div class="Branch" style="position: relative;">

      <h1>Contact Information</h1>

      

    </div>

    <div class="col-md-12 col-sm-12 col-xs-12">

    <div class="add-btn">
      <button type="button" class="btn btn-primary myModalcontactinfopopup" style="width: 50px;right: 5px;top: 2px;padding: 3px 12px;margin-right: 0;">Add</button>
    </div>

      <div class="table-responsive">

        <table class="table table-bordered" id="contact_info_table">

          <thead>

            <tr>

              <th scope="col" style="text-align: center;width: 30px;">No</th>

              <th scope="col" style="text-align: center;width: 160px;">Name</th>

              <th scope="col" style="text-align: center;width: 210px;">Address</th>

              <th scope="col" style="text-align: center;width: 70px;">Telephone</th>

              <th scope="col" style="text-align: center;width: 160px;">Email</th>

              <th scope="col" style="text-align: center;width: 40px;">Action</th>

            </tr>

          </thead>

          <tbody>

            <?php 

                  $i=1;

                  if(count($contact_info)>0){?>

            <?php  foreach($contact_info as $row){?>

            <tr>

              <td style="text-align: center; "><?=$i?></td>

              <td style="">

                <?= ucfirst($row->contact_nametype)?>

                <?= ucfirst($row->contact_first_name)?>

                <?= ucfirst($row->contact_middle_name)?>

                <?= ucfirst($row->contact_last_name)?>

              </td>

              <td style=""><?= $row->contact_address?></td>

              <td style="text-align: center;"><?= $row->contact_telno1?></td>

              <td style=""><?= $row->contact_email?></td>

              <td class="action-column">
    <div class="action-icons">
        <a data-id="{{$row->id}}" data-stid="2" 
           @if($row->is_primary!='1') data-contacttype="Secondary"
           @else data-contacttype="Primary" @endif
           id="edit_button_contactdetail" role="button" class="edit_button_contactdetail">
            <i class="fa fa-edit"></i>
        </a>

        <form action="{{ route('bankingsetup.bankingsetupdelete', $row->id) }}" method="post" style="display:none" id="delete-id-{{$row->id}}">
          @csrf
          @method('DELETE')
      </form>

      <a class="btn-action btn-delete" 
        onclick="if(confirm('Are you sure, You want to delete this record?')) 
        {event.preventDefault();document.getElementById('delete-id-{{$row->id}}').submit();} 
        else{event.preventDefault();}" href="#">
          <i class="fa fa-trash"></i>
      </a>

    </div>
</td>


            </tr>

            <? $i++; }?>

            <?}?>

          </tbody>

        </table>

      </div>

    </div>

    <table id="myTable" style="border: 1px solid black;" class="table"></table>

  </div>

  <div id="myModalcontactinfopopup" class="modal fade" role="dialog">

    <div class="modal-dialog" style="max-width: 700px !important;">

      <div class="modal-content" style="">

        <div class="modal-header">

          <h4 class="modal-title" style="width: 100%;">

            <span class="pull-left"></span><i class="text-center" style="font-style: normal;"><span id="contacttype">Secondary</span> Contact Information</i>

            <span style="float: right;margin-left: 10px;" class="contactaddedittitle">Add </span>

          </h4>

          <button type="button" class="close close-btn addorupdateresetmodal" data-dismiss="modal">&times;</button>

        </div>

        <form method="post" action="{{route('bankingsetup.addorupdatecontact')}}" class="form-horizontal" id="addorupdatecontactform" enctype="multipart/form-data">

          {{csrf_field()}}

          <div class="modal-body" style="padding: 25px 15px;">

            <div class="col-md-12 col-sm-12 col-xs-12">

              <input type="hidden" name="cid" value="<?=$bankdata->id?>" />

              <input type="hidden" name="ccid" id="ccid" value="0" />

              <input type="hidden" name="stid" id="stid" value="" />



              <div class="form-group contact_borrower_billingtoo_div">

                <label class="control-label col-md-3"></label>

                <div class="col-md-6"></div>

              </div>

              <div class="form-group personal name-box">

                <label class="control-label col-md-3"> Name :</label>

                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                  <div class="row">

                    <div class="col-lg-3 col-md-3 col-xs-3 fsc-form-col fsc-element-margin">

                      <select class="form-control fsc-input" id="contact_nametype" name="contact_nametype" required="">

                        <option value="">Select</option>

                        <option value="Mr.">Mr.</option>

                        <option value="Mrs.">Mrs.</option>

                        <option value="Miss.">Miss.</option>

                      </select>

                    </div>

                    <div class="col-lg-4 col-md-4 col-xs-4 fsc-element-margin">

                      <input type="text" class="form-control fsc-input textonly" id="contact_first_name" name="contact_first_name" placeholder="First Name" required="" />

                    </div>

                    <div class="col-lg-1 col-md-1 col-xs-1 fsc-element-margin p-0">

                      <input type="text" class="form-control fsc-input textonly" id="contact_middle_name" maxlength="1" name="contact_middle_name" placeholder="M" />

                    </div>

                    <div class="col-lg-4 col-md-4 col-xs-4 fsc-element-margin">

                      <input type="text" class="form-control fsc-input textonly" id="contact_last_name" name="contact_last_name" placeholder="Last name" required="" />

                    </div>

                  </div>

                </div>
                <div class="col-xs-1 error1" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> 
                

              </div>



              <div class="form-group {{ $errors->has('second_contact_borrower_address') ? 'has-error' : ''}}">

                <label class="control-label col-md-3"> Address 1 : </label>

                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                  <div class="row">

                    <div class="col-md-12">

                      <input type="text" class="form-control fsc-input" id="contact_address" name="contact_address" placeholder=" Address 1" required="" />

                    </div>

                  </div>

                </div>
                <div class="col-xs-1 error2" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> 

              </div>
              
              <?php $titles = DB::table('fin_title')->orderby('title','asc')->get(); ?>
              <div class="form-group row">
                <label class="control-label col-lg-3 col-md-3">Title
                :</label>
                <div class="col-lg-6 col-md-6 col-xs-6">
                  <select type="text" class="form-control select2" id="contact_title" name="contact_title"
                  value="">
                      <option value="" >Select</option>
                      @foreach ($titles as $title)
                      <option value="{{ ucwords(strtoupper($title->title)) }}" id="per_{{$title->id}}">{{ ucwords(strtoupper($title->title)) }}</option>
                      @endforeach
                  </select>
                </div>
                  <div class="col-md-2" style="display:flex;">
                      <a href="#" data-toggle="modal" data-target="#addtitle" class="btn btn-primary" style="margin-right: 15px;"><i class="fa fa-plus"></i></a>
                      <a href="#" data-toggle="modal" data-target="#listtitle" class="btn btn-primary"><i class="fa fa-minus"></i></a>      
                  </div>
              </div>

              <div class="form-group {{ $errors->has('second_contact_borrower_address1') ? 'has-error' : ''}}">

                <label class="control-label col-md-3"> Address 2 : </label>

                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                  <div class="row">

                    <div class="col-md-12">

                      <input type="text" class="form-control fsc-input" id="contact_address1" name="contact_address1" placeholder=" Address 2" />

                    </div>

                  </div>

                </div>

              </div>



              <div class="form-group {{ $errors->has('contact_city') ? 'has-error' : ''}} {{ $errors->has('contact_city') ? 'has-error' : ''}}{{ $errors->has('contact_city') ? 'has-error' : ''}}" >

                <label class="control-label col-md-3">City / State / Zip : </label>

                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                  <div class="row">

                    <div class="col-md-4 col-xs-4">

                      <input type="text" class="form-control fsc-input" id="contact_city" name="contact_city" placeholder="City" required="" />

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
                                <option value="UT" >UT</option>
                                <option value="WB" >WB</option>

                            </select>

                      </div>

                    </div>

                    <div class="col-md-4 col-xs-4">

                      <input type="text" class="form-control fsc-input zip" id="contact_zip" name="contact_zip" maxlength="6" placeholder="Zip" required="" />

                    </div>

                  </div>

                </div>
                <div class="col-xs-1 error3" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> 

              </div>



              <div class="form-group">

                <label class="control-label col-md-3">Telephone No 1 : </label>

                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                  <div class="row">

                    <div class="col-md-6">

                      <input name="contact_telno1" value=""type="tel" id="contact_telno1" class="form-control bfh-phone" data-country="countries_states1" data-format="  (999) 999-9999"placeholder="(999) 999-9999" required="" />

                    </div>

                  </div>

                </div>
                <div class="col-xs-1 error4" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> 
              </div>

              <div class="form-group">

                <label class="control-label col-md-3">Telephone No 2 :</label>

                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                  <div class="row">

                    <div class="col-md-6">

                      <input name="contact_telno2" type="tel" id="contact_telno2" class="form-control bfh-phone" data-country="countries_states1" data-format="  (999) 999-9999" placeholder="(999) 999-9999" />

                    </div>

                  </div>

                </div>

              </div>

              <div class="form-group">

                <label class="control-label col-md-3"><span class="bus"></span> Email : </label>

                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                  <div class="row">

                    <div class="col-md-12">

                      <input type="email" class="form-control fsc-input valid" id="contact_email" name="contact_email" placeholder="Email ID" value="" aria-invalid="false" required="" />

                    </div>

                  </div>

                </div>
                <div class="col-xs-1 error5" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> 
              </div>

            </div>

          </div>

          <div class="modal-footer" style="display: flex; justify-content: center;padding-top:0">
            <div class="btn-box">
              <ul>
                <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
                <li><button type="button" class="btn_new_cancel addorupdateresetmodal" data-dismiss="modal" style="width: 78px;  margin-top: 5px;">Cancel</button></li>
              </ul>
            </div>
          </div>

        </form>

      </div>

    </div>

  </div>

</div>



                 <div class="tab-pane {{$active3}}" id="tab3primary" >
                 <form method="post"  action="{{route('update.product')}}" class="form-horizontal" id="updateproduct" enctype="multipart/form-data">
                   {{csrf_field()}} 
                  
                   <?php
// Fetch all business types
$allBusinessTypes = DB::table('typeofbusiness')->get();
// Explode the selected business types from the `business_type` column of the current record
$selectedBusinessTypes = explode(',', $bankdata->business_type);
?>
<div class="form-group" >
    <label class="control-label col-lg-4 col-md-3">Type of Business : <span class="star-required"></span></label>
    <div class="col-lg-5 col-md-7 col-xs-12 fsc-element-margin">
        <div class="row">
            <div class="col-md-10">
            <input type="hidden" name="bankid" id="bankid" value="{{$bankdata->id}}">
                <select name="business_type[]" id="business_type" required class="form-control fsc-input select2" multiple>
                    <option value="">---Select---</option>
                    @foreach($allBusinessTypes as $type)
                        <option value="{{ $type->businessType }}"
                            {{ in_array($type->businessType, $selectedBusinessTypes) ? 'selected' : '' }}>
                            {{ $type->businessType }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 pm-btn" style="display: flex;">
                <a href="#" data-toggle="modal" data-target="#addservice" class="redius  btn btn-primary" style="margin-right: 10px;">
                    <i class="fa fa-plus"></i>
                </a>
                <a href="#" data-toggle="modal" data-target="#listservice" class="redius  btn btn-primary">
                    <i class="fa fa-minus"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-xs-1 purchase_estimate_date-asteriskbusiness_type error" style="color: red; display:none; padding: 0px;">
        <i class="fa fa-asterisk"></i>
    </div>
</div>




                                   <!-- <input type="hidden" name="totalproduct" id="totalproduct" value="">-->
																		<div class="modal-footer">                  
																			<div class="btn-box">
																				<ul>
																					<li><button type="submit" class="btn_new_save" style="width:78px !important;padding: 0px 0px !important;margin-top: 5px; color: #fff !important; border-radius: 7px !important; margin-right:15px; margin-bottom:0;">Save</button></li>
																					<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/residentialLendor')}}">Cancel</a> </li>
																				</ul>                      
																			</div>
																		</div>
																	</form>

                </div>

								
               <div class="tab-pane {{$active4}}" id="step8" style="padding: 0;">

                <?php
                     $conversation_tab = 'active';
                        $notes_tab = '';

                        if (request('active') == 2) {
                            $conversation_tab = '';
                            $notes_tab = 'active';
                        }
                ?>


                <ul class="nav nav-tabs tabs1" role="tablist" style="margin-bottom: 0px;">

                    <li class="{{$conversation_tab}}"><a href="#conv_sheet_tab" aria-controls="profile" role="tab" data-toggle="tab" aria-expanded="true"> <span>Conversation Sheet</span></a></li>

                    <li class="{{$notes_tab}}"><a href="#note" aria-controls="settings" role="tab" data-toggle="tab" aria-expanded="true"><span>Notes</span></a></li>

                </ul>

                <div class="tab-content">

                    <div role="tabpanel" class="tab-pane {{$conversation_tab}}" id="conv_sheet_tab" style="padding: 0;">

                        <div class="col-md-12 col-sm-12 col-xs-12">

                            <div class="Branch" style="text-align:left; padding-left:15px;">

                               <h1 class="text-center">Conversation Sheet</h1>

                           </div>

                       </div>
                       <div class="add-btns" style="text-align:right;position: absolute;right: 30px;top: 177px;z-index: 999;">
                          <a class="btn btn-primary" href="javascript:void(0)" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add Converasation</a>
                        </div>

                       <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                        <div class="clear"></div>

                        <div class="table-responsive">

                           <table class="table table-hover table-bordered dataTable no-footer" id="conversationsheet_banktable">

                               <thead>

                                   <tr>

                                      <th style="width: 30px;" >No.</th>

                                      <th style="width: 371px;"> Date - Day - Time</th>

                                      <th style="width: 370px;">Related To</th>

                                      <th style="width: 490px;">Notes</th>

                                      <th style="width: 80px;">Action</th>

                                  </tr>

                              </thead>
                            
                            <tbody>
                              
                              @if(isset($conversation))

                              @if(count($conversation) > 0)

                              @foreach($conversation as $conversation)

                              <tr>

                                 <td style="text-align:center;">{{$loop->index+1}} </td>

                                 <td style="text-align:center;">{{ date('d/m/Y',strtotime($conversation->creattiondate)) }} - {{$conversation->day}} - {{$conversation->time}}</td>

                                 <td style="">{{$conversation->conrelatedname}} </td>

                                 <td><span class="truncate">{{$conversation->connotes}} </span></td>

                                 <td style="text-align:center;white-space: nowrap;">

                                    <a class="btn-action btn-view-edit conversationID" style="cursor: pointer;" id="modal-Bank-records" data-id="{{$conversation->id}}"><i class="fa fa-edit"></i></a>

                                    <a onclick="return confirm('Are you sure to remove this record?')" href="{{ route('clientsetup.conversationdelete',$conversation->id) }}" class="btn-action btn-delete"><i class="fa fa-trash"></i></a>
                                    <input type="hidden"  name="bankid" value="{{$conversation->id}}" />

                                 </td>

                           </tr>                     

                           @endforeach


                           
                           @endif

                           @endif

                        </tbody>



                          </table>

                      </div>

                  </div>

              </div>

              <div class="tab-pane {{$notes_tab}}" id="note" style="padding: 0;">

                 <ul class="nav nav-tabs" role="tablist" style="margin-bottom: 0px;">

                    <li role="presentation" class="active"><a href="#temp_note" aria-controls="profile" role="tab" data-toggle="tab" aria-expanded="true"> <span> Temporary Note </span></a></li>

                    <li role="presentation"><a href="#per_note" aria-controls="messages" role="tab" data-toggle="tab" aria-expanded="true"><span> Permenant Note </span></a></li>

                    <!-- <button class="btn btn-primary addnoteaddbank" style="float: right;margin-top: 5px;">Add</button> -->

                </ul>

                <div class="tab-content">

                      <div class="add-btns" style="text-align:right;position: absolute;right: 61px;top: 195px;z-index: 999;">
                          <a class="btn btn-primary addnoteaddbank" style="float: right;margin-top: 38px;margin-right: -19px;">Add Note</a>
                      </div>

                    <div role="tabpanel" class="tab-pane active" id="temp_note" style="padding: 0;">

                        <div class="col-md-12 col-sm-12 col-xs-12">

                            <div class="Branch" style="text-align:left; padding-left:15px;">

                               <h1 class="text-center">Temporary Note</h1>

                           </div>

                       </div>
                       
            
                       <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                          <div class="clear"></div>

                       

                               <div class="table-responsive">

                           <table class="table table-hover table-bordered dataTable no-footer" id="temporarynote_banktable">

                             <thead>

                                 <tr>

                                  <th style="width: 2%;">No.</th>

                                  <th style="width: 22%;">Date - Day - Time</th>

                                  <th>With Whom</th>

                                  <th>Subject</th>

                                  <th>Notes</th>

                                  <th>Created By</th>

                                  <th>Action</th>

                              </tr>

                          </thead>

                          <tbody>

                                 @if(isset($temporary_note))

                                 @if(count($temporary_note) > 0)

                                 @foreach($temporary_note as $conversation)

                                 <tr>

                                    <td style="text-align:center;">{{$loop->index+1}} </td>

                                    <td style="text-align:center;">{{ date('m/d/y', strtotime($conversation->creattiondate)) }} - {{$conversation->noteday}} - {{$conversation->notetime}}</td>

                                    <td style="text-align:center;">{{$conversation->withwhomnote}} </td>

                                    <td style="text-align:center;">{{$conversation->notesrelated}} </td>

                                    <td><span class="truncate">{{$conversation->notes}} </span></td>

                                    <td style="text-align:center;">{{$conversation->created_by}} </td>

                                    <td style="display: flex; justify-content: center; margin-bottom: 10px;">

                                       <a class="btn-actions btn-view-edit notesID" style="cursor: pointer;" id="modal-Bank-records" data-id="{{$conversation->id}}"><i class="fa fa-edit"></i></a>

                                       <a onclick="return confirm('Are you sure to remove this record?')" href="{{ route('clientsetup.notesheetdelete',$conversation->id) }}" class="btn-actions btn-delete"><i class="fa fa-trash"></i></a>
                                      
                                       <input type="hidden" name="bankid" id="bankid" value="{{ $bankdata->id }}"/>
                                      
                                    </td>

                                 </td>

                              </tr>                     

                              @endforeach

                              @endif
                              @endif

                           </tbody>

                      </table>

                  </div>

                  </div>

              </div>

              <div role="tabpanel" class="tab-pane" id="per_note" style="padding: 0;">

                <div class="col-md-12 col-sm-12 col-xs-12">

                    <div class="Branch" style="text-align:left; padding-left:15px;">

                       <h1 class="text-center">Permenant Note</h1>

                   </div>

               </div>

               <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                  <div class="clear"></div>

                 

                     <div class="table-responsive">

                    <table class="table table-hover table-bordered dataTable no-footer" id="permenantnote_banktable">

                   <thead>

                       <tr>

                          <th style="width: 2%;">No.</th>

                          <th style="width: 22%;">Date - Day - Time</th>

                          <th>With Whom</th>

                          <th>Subject</th>

                          <th>Notes</th>

                          <th>Created By</th>

                          <th style="width:8%">Action</th>

                      </tr>

                  </thead>

                  <tbody>

                      @if(isset($permenant_note))

                      @if(count($permenant_note) > 0)

                      @foreach($permenant_note as $conversation)

                      <tr>

                       <td style="text-align:center;">{{$loop->index+1}} </td>

                       <td style="text-align:center;">{{ date('m/d/Y', strtotime($conversation->creattiondate)) }} - {{$conversation->noteday}} - {{$conversation->notetime}}</td>

                       <td style="text-align:center;">{{$conversation->withwhomnote}} </td>

                       <td style="text-align:center;">{{$conversation->notesrelated}} </td>

                       <td><span class="truncate">{{$conversation->notes}} </span></td>

                       <td style="text-align:center;">{{$conversation->created_by}} </td>

                       <td style="display: flex; justify-content: center; margin-bottom: 10px;">

                        <a class="btn-actions btn-view-edit notesID" style="cursor: pointer;" id="modal-Bank-records" data-id="{{$conversation->id}}"><i class="fa fa-edit"></i></a>

                        <a onclick="return confirm('Are you sure to remove this record?')" href="{{ route('clientsetup.notesheetdelete',$conversation->id) }}" class="btn-actions btn-delete"><i class="fa fa-trash"></i></a>

                    </td>

                </td>

            </tr>                     

            @endforeach

            @else

            <tr>

              <td style="text-align:center;" colspan="7">No records found</td>

          </tr>

          @endif

          @endif

      </tbody>

  </table>

</div>

</div>

      </div>

  </div>

</div>

</div>

</div>

							</div>

						</div>

						

					

				</div>

				</div>

			</div>

		</div>

	</div>

<!-- Modal Convesation Start-->
<div id="myModalcustomershseetAdd" class="modal fade" role="dialog">
    <div class="modal-dialog" style="max-width:680px;">
        <form method="post" id="saveConversation" action="{{ route('addcoversationsheetemp') }}" class="form-horizontal" enctype="multipart/form-data">
            {{ csrf_field() }}

            <!-- Modal content-->
            <div class="modal-content" style="max-width:770px; padding: 0 !important;">
                <div class="modal-header icon-header">
                    <button type="button" class="close close-btn"  data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Add Conversation Sheet</h4>
                </div>
                <div class="modal-body" style="width:100%;">
                    <div class="row mt-3">
                        <div class="col-md-4 col-sm-4 date-box">
                        <div class="form-group">
                            <label class="control-label col-md-6 text-right"><strong>Date:</strong></label>
                            <div class="col-md-6 pl-0">
                            <input type="text" name="date" id="date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                            </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4 day-box">
                            <div class="">
                            <label class="control-label col-md-5 text-right"><strong>Day:</strong></label>
                            <div class="col-md-7 pl-0">
                                <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                            </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4">
                            <div class="form-group">
                            <label class="control-label col-md-4"><strong>Time:</strong></label>
                            <div class="col-md-8 pl-0">
                                <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
                            </div>
                            </div>
                        </div>
                    </div>
                      <div class="form-group  " style="">
                        <div class="">
                          <label class="control-label col-md-2 text-right"><strong>Select :</strong></label>
                          <div class="col-md-10 pl-0">
                              <input type="text" class="form-control fsc-input" name="type_user_add" value="Bank" readonly>
                              @if ($errors->has('type_user'))
                              <span class="help-block">
                                  <strong>{{ $errors->first('type_user') }}</strong>
                              </span>
                              @endif
                          </div>
                        </div>
                      </div>        
                    
                   
                    
                    <div class="form-group" id="bankid_add">
                        <div class="">
                            <label class="control-label col-md-2 text-right" ><strong>Bank:</strong></label>
                            <div class="col-md-10 pl-0">
                               <?php $listbank = DB::table('bankmaster')->get();
                               ?>
                               
                                <select class="form-control select2" name="bankid">
                                    <option value="">Select</option>
                                    @foreach ($listbank as $bank)
                                    
                                    <option value="{{$bank->id}}" @if($bankdata->id ==$bank->id) Selected @endif>{{$bank->bankname}} </option>

                                    @endforeach
                                </select> 
                                
                            </div>

                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="">
                            <label class="control-label col-md-2 text-right" ><strong>Subject:</strong></label>
                            <div class="col-md-8 pl-0">
                              <select class="form-control relatedtab select2" name="conrelatedname" id="conrelatedname" required>
                                  <option value="">Select</option>
                                  @foreach (DB::table('relatednames')->get() as $relatedNames)
                                  <option value="{{ $relatedNames->relatednames }}">
                                      {{ $relatedNames->relatednames }}
                                  </option>
                                  @endforeach
                              </select>
                            </div>
                            <div class="col-md-2 pm-btn" style="display: flex;">
                            <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                            <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                        </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="">
                            <label class="control-label col-md-2 text-right" ><strong>Detail:</strong></label>
                            <div class="col-md-10 pl-0">
                                <textarea rows="3" cols="12" class="form-control" name="connotes"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="padding-bottom:0;">
                        <div class="btn-box">
                            <ul>
                                <li><input class="btn_new_save " id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-left: 0 !important;">Cancel</a></li>
                            </ul>
                        </div>
                    </div>
                    
                </div>
                
            </div>

        </form>
    </div>
</div>
<!-- Modal Convesation End-->

    <!--Modal Conversation Update Start-->

<form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{route('common.updatecoversation')}}" id="conversation_sheet">

   {{csrf_field()}}

   <div id="conversationModal" class="modal fade" role="dialog">

      <div class="modal-dialog" style="max-width: 700px !important;width: 100%;">

         <!-- Modal content-->

         <div class="modal-content">

            <div class="modal-header" style="    justify-content: center;">             
               <h4 class="modal-title">Edit Conversation Sheet</h4> 
               <button style="position: absolute;right: 17px;top: 8px;" type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

                <div class="modal-body">
                  <div class="row mt-3">
                    <div class="col-md-4 col-sm-4 date-box">
                        <label class="control-label col-md-5 text-right"><strong>Date:</strong></label>
                      <div class="col-md-7 pr-0">
                        <input type="hidden" name="CovID" id="CovID" class="form-control">
                        <input type="text" name="date" id="creattiondate1" class="form-control"  placeholder="Date" readonly>
                      </div>
                    </div>

                    <div class="col-md-4 col-sm-4 day-box">
                      <div class="form-group">
                            <label class="control-label col-md-5 text-right" ><strong>Day:</strong></label>
                            <div class="col-md-7 pr-0">
                                <input type="text" name="day" id="day1" class="form-control" placeholder="Day" readonly>
                            </div>
                      </div>
                    </div>

                    <div class="col-md-4 col-sm-4 time-box">
                      <div class="form-group">
                        <label class="control-label col-md-4"><strong>Time:</strong></label>
                          <div class="col-md-6 pr-0 ">
                            <input type="text" name="time" id="time1" class="form-control"  placeholder="Time" readonly>
                          </div>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                  <label class="control-label col-md-2" style="padding-right: 15px !important;"><strong>Select:</strong></label>
                    <div class="col-md-10" >
                      <select class="form-control fsc-input" name="type_user"  value="Bank" readonly  id="" style="pointer-events:none; appearance:none;">
                        <option>Bank</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="control-label col-md-2" style="padding-right: 15px !important;"><strong>Bank:</strong></label>
                    <div class="col-md-10" >
                      <select class="form-control bankdetails_id select2" name="bankid" style="width: 100%" id="bankids">
                          <?php $bankmaster= DB::table('bankmaster')->orderby('bankname','ASC')->get();?>
                          <option>Select</option>
                          @foreach($bankmaster as $bank)
                          <option value="{{$bank->id}}" >{{$bank->bankname}} </option>
                          @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="control-label col-md-2" style="padding-right: 15px !important;"><strong>Subject:</strong></label>
                    <div class="col-md-8 p-0">
                      @php
                        $relatedNames = DB::table('relatednames')->get();
                      @endphp
                      <select name="conrelatedname" id="conrelatedname1" class="form-control">
                        @foreach($relatedNames as $relatedName)
                            <option value="{{ $relatedName->relatednames }}">{{ $relatedName->relatednames }}</option>
                        @endforeach
                      </select>
                    </div>
                      <div class="col-md-2 pm-btn" style="display: flex;">
                        <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                        <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                    </div>
                  </div>

                <div class="form-group">

                      <label class="control-label col-md-2" style="padding-right: 15px !important;"><strong>Note</strong></label>

                      <div class="col-md-10" >

                          <textarea rows="3" cols="12" class="form-control" name="connotes" id="connotes1"> </textarea>

                      </div>

                </div>

            </div>

            <div class="modal-footer">
              <div class="btn-box">
                <ul>
                  <li><input class="btn_new_save btn-primary1" id="recInsert" type="submit" name="submit" value="Save"></li>
                  <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-left: 0 !important;">Cancel</a></li>
                </ul>
              </div>

            </div>

         </div>

      </div>

   </div>

</form>

<!--Modal Conversation Update End-->

<!--Modal Notes Add Start-->


<div id="notesModaladdbank" class="modal fade" role="dialog">

 <div class="modal-dialog" style="width:100%;max-width: 800px;">

  <form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{route('addnotesrelated')}}">

     {{csrf_field()}}

     <!-- Modal content-->

     <div class="modal-content">

        <div class="modal-header">



           <h4 class="modal-title">Add Note</h4>

           <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

       </div>

          <div class="modal-body">
              <div class="row mt-3" style="margin-top:20px;">
                <!-- <div class="col-md-4 col-sm-4 date-box">
                <div class="form-group">
                  <label class="control-label col-md-5 text-right" ><strong>Date:</strong></label>
                  <div class="col-md-7 pr-0">
                      <input type="hidden" name="NoteID" id="NoteIDs"> 
                      <input type="text" name="notedate" id="date2" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>
                  </div>
                  </div>
                </div> -->
                <div class="col-md-4 col-sm-4 date-box">
                  <div class="form-group">
                      <label class="control-label col-md-6 text-right" ><strong>Date:</strong></label>
                    <div class="col-md-6 pl-0" style="padding-left: 13px;">
                      <input type="text" name="date" id="date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 col-sm-4 day-box">      
                  <div class="form-group">
                    <label class="control-label col-md-5 text-right" ><strong>Day:</strong></label>
                    <div class="col-md-7 pr-0">
                      <input type="text" name="noteday" id="day2" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                    </div>               
                  </div>       
                </div>
                <div class="col-md-4 col-sm-4 time-box">
                  <div class="form-group">
                    <label class="control-label col-md-4 text-right" ><strong>Time:</strong></label>
                    <div class="col-md-7 pr-0" style="padding-right: 7px;">
                      <input type="text" name="notetime" id="time2" class="form-control" value="{{date('g:i a')}}" placeholder="Time" readonly>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group" >
                  <label class="control-label col-md-2 text-right"><strong>Select :</strong></label>
                  <div class="col-md-10">
                    <select class="form-control fsc-input notetype_user" readonly name="notetype_user" id="notetype_user1" style="pointer-events: none; appearance:none;" >
                     <option value="Bank">Bank</option>
                    </select>
                  </div>
              </div>
              <div class="form-group " id="" >
                  <label class="control-label col-md-2 text-right"><strong>Bank :</strong></label>
                  <div class="col-md-10">

                      <select class="form-control bankdetails_id select2" name="bankid" style="width: 100%" id="note_bankids">

                          <?php $bankmaster= DB::table('bankmaster')->orderby('bankname','ASC')->get();?>

                          <option>Select</option>

                          @foreach($bankmaster as $bank)

                          <option value="{{$bank->id}}" @if($bankdata->id ==$bank->id) Selected @endif>{{$bank->bankname}} </option>

                          @endforeach

                      </select>

                  </div>
              </div>
            <div class="form-group noteclientid2" id="noteclientid" style="display:none;">
                <label class="control-label col-md-2 text-right"><strong>Client :</strong></label>
                <div class="col-md-10">
                    <input type="text" name="" class="form-control" value="" readonly="">
                    <input type="hidden"  name="noteclientid" id="noteclientid1">
                </div>
            </div>
            <div class="form-group notevendorid2" id="notevendorid" style="display:none;">
                <label class="control-label col-md-2 text-right"><strong>Vendor :</strong></label>
                <div class="col-md-10">
                    <select class="form-control" name="notevendorid" id="notevendorid1">
                        <option>Select</option>
                    </select>
                </div>
            </div>
            <div class="form-group noteotherid2" id="noteotherid" style="display:none;">
              <label class="control-label col-md-2 text-right"><strong>Other :</strong></label>
              <div class="col-md-10">
                <input type="text" class="form-control" name="noteotherid" id="noteotherid1">
              </div>
            </div>

            <div class="form-group" >
                <label class="control-label col-md-2 text-right"><strong>Subject :</strong></label>
                <div class="col-md-7">
                <?php 
                    $notesRelatednew = DB::table('notesrelateds')->select('notesrelated','id')->get();
                    ?>
                  <select class="form-control select2" name="noterelated" id="noterelated2" required>

                      <option value="">Select</option>
                      @foreach($notesRelatednew as $noterastenae)
                      <option
                      value="{{$noterastenae->id}}">{{$noterastenae->notesrelated}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="col-md-3" style="display: flex;">
                    <a href="#" style="margin: 0;" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
                    <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                </div>
            </div>

            <div class="form-group" >
                <label class="control-label col-md-2 text-right"><strong>With Whom :</strong></label>
                <div class="col-md-10">
                    <input type="text" name="withwhomnote" class="form-control" id="withwhomnotes">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-2" style="text-align:right;"><strong>Types of Note:</strong></label>
                <div class="col-md-10">
                  <select class="form-control" name="notesrelatedcat" id="notesrelatedcat2" required>
                      <option value="Permenant Note">Permenant Note</option>
                      <option value="Temporary Note">Temporary  Note</option>
                  </select>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-2" style="text-align:right;"><strong>Note:</strong></label>
                <div class="col-md-10">
                  <textarea rows="3" cols="12" class="form-control" name="notes" id="notes2"> </textarea>
                </div>
            </div>
            <div class="form-group">
              <div class="col-md-12">
                <div class="button-box">
                  <ul>
                    <li>
                      <input class="btn_new_save btn-primary1" id="recInsert2" type="submit" name="submit" value="Save" style="margin-bottom: 0;">
                    </li>
                    <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-left: 0 !important;">Cancel</a></li>
                  </ul>
                </div>
              </div>
            </div>
</div>

</div>


</div>

</form>

</div>

</div>

<!--Modal Notes Add End-->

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
                <div class="modal-body" style="display: flex;width:100%;">
                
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
                <tr id="per_{{$Title->id}}">
                  <td>{{ ucwords(strtoupper($Title->title)) }}</td>
                  <td style="text-align: center; vertical-align: middle;">
                  <div style="display: inline-flex; align-items: center;">
                    <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123"
                      class="basicExampleModal2_update123"
                      data-id='{{$Title->id}}'
                      data-periodname='{{$Title->title}}'>
                      <i class="fa fa-edit button_white_color" style="font-size: 15px !important; text-align: center; padding-top: 2px;"></i>
                    </a>
                    <a class="delete2" data-id="{{ $Title->id }}" style="margin-left: 10px;">
                      <i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important; font-size: 15px !important; text-align: center; padding-top: 2px;"></i>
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
            <div class="modal-body" style="width: 100%;">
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

<!--Modal Notes Update Start-->

<div id="notesModal" class="modal fade" role="dialog">

 <div class="modal-dialog" style="width:100%;max-width: 800px;">

  <form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{route('common.updatenote')}}">

     {{csrf_field()}}

     <!-- Modal content-->

     <div class="modal-content">

        <div class="modal-header" >



           <h4 class="modal-title"> Edit Note</h4>

           <button type="button" class="close" data-dismiss="modal" style=" position: absolute; right: 10px;top: 9px;">&times;</button>

       </div>

       <div class="modal-body">

            <div>

              <div class="row mt-3" style="margin-top:20px;">
                <!-- <div class="col-md-4 col-sm-4 date-box">
                  <label class="control-label col-md-5 text-right" ><strong>Date:</strong></label> -->
                  <div class="col-md-4 col-sm-4 date-box" style=" padding-right: 3px !important;">
                <label class="control-label col-md-5 text-right"><strong>Date :</strong></label>
                  <div class="col-md-7 pr-0">

                      <!--<input type="text" class="form-control effective_date2"/>-->

                      <input type="hidden" name="NoteID" id="NoteID"> 

                      <input type="text" name="notedate" id="date2" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>

                  </div>
                </div>
                <div class="col-md-4 col-sm-4 day-box">      
                  <div class="form-group">
                    <label class="control-label col-md-5 text-right" style="padding-right: 15px !important;"><strong>Day:</strong></label>
                    <div class="col-md-7 p-0">
                      <input type="text" name="noteday" id="day2" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                    </div>               
                  </div>       
                </div>
                <div class="col-md-4 col-sm-4 time-box">
                  <div class="form-group">
                    <label class="control-label col-md-4 text-right" style="padding-right: 15px !important;"><strong>Time:</strong></label>
                    <div class="col-md-7 p-0 pr-15">
                      <input type="text" name="notetime" id="time2" class="form-control" value="{{date('g:i a')}}" placeholder="Time" readonly>
                    </div>
                  </div>
                </div>
              </div>

              <div class="form-group" >
                <label class="control-label col-md-2 text-right" style="padding-right: 16px !important;"><strong>Select :</strong></label>
                  <div class="col-md-10">
                    <select class="form-control fsc-input notetype_user" readonly name="notetype_user" id="notetype_user1" style="pointer-events: none; appearance:none;" >
                        <option value="Bank">Bank</option>
                    </select>
                  </div>
              </div>

              <div class="form-group " id="" >
                  <label class="control-label col-md-2 text-right" style="padding-right: 16px !important;"><strong>Bank :</strong></label>
                  <div class="col-md-10">
                      <select class="form-control bankdetails_id select2" name="bankid" style="width: 100%" id="note_bankid">
                          <?php $bankmaster= DB::table('bankmaster')->orderby('bankname','ASC')->get();?>
                          <option>Select</option>
                          @foreach($bankmaster as $bank)
                          <option value="{{$bank->id}}">{{$bank->bankname}} </option>
                          @endforeach
                      </select>
                  </div>
              </div>

            <div class="form-group noteclientid2" id="noteclientid" style="display:none;">
                <label class="control-label col-md-2 text-right" style="padding-right: 16px !important;"><strong>Client :</strong></label>
                <div class="col-md-10">
                    <input type="text" name="" class="form-control" value="" readonly="">
                    <input type="hidden"  name="noteclientid" id="noteclientid1">
                </div>
            </div>
            <div class="form-group notevendorid2" id="notevendorid" style="display:none;">
                <label class="control-label col-md-2 text-right" style="padding-right: 16px !important;"><strong>Vendor :</strong></label>
                <div class="col-md-10">
                    <select class="form-control" name="notevendorid" id="notevendorid1">
                        <option>Select</option>
                    </select>
                </div>
            </div>

            <div class="form-group noteotherid2" id="noteotherid" style="display:none;">
              <label class="control-label col-md-2 text-right" style="padding-right: 16px !important;"><strong>Other :</strong></label>
              <div class="col-md-10">
                <input type="text" class="form-control" name="noteotherid" id="noteotherid1">
              </div>
            </div>

            <div class="form-group" >
                <label class="control-label col-md-2 text-right" style="padding-right: 16px !important;"><strong>Subject :</strong></label>
                <div class="col-md-7" style="padding-left: 0;">
                <select class="form-control select2" name="notenotesrelatedname"

                id="noterelated1" required>

                <option>Select</option>

                @foreach($NotesNames as $notesRelated)

                <option

                value="{{$notesRelated->id}}">{{$notesRelated->notesrelated}}</option>

                @endforeach

                </select>
                </div>
                <div class="col-md-3" style="display: flex;">
                  <a href="#" style="margin: 0;" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
                  <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                </div>
            </div>

            <div class="form-group" >
                <label class="control-label col-md-2 text-right" style="padding-right: 16px !important;"><strong>With Whom :</strong></label>
                <div class="col-md-10">
                    <input type="text" name="withwhomnote" class="form-control" id="withwhomnote">
                </div>
            </div>

            <div class="form-group">
                <label class="control-label col-md-2" style="text-align:right; padding-right: 16px !important;"><strong>Types of Note:</strong></label>
                <div class="col-md-10">
                  <select class="form-control" name="notesrelatedcat" id="notesrelatedcat1" required>
                      <option value="Permenant Note">Permenant Note</option>
                      <option value="Temporary Note">Temporary  Note</option>
                  </select>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-2" style="text-align:right; padding-right: 16px !important;"><strong>Note:</strong></label>
                <div class="col-md-10">
                  <textarea rows="3" cols="12" class="form-control" name="notes" id="notes1"> </textarea>
                </div>
            </div>
            <div class="form-group">
              <div class="col-md-12">
                <div class="button-box">
                  <ul>
                    <li>
                      <input class="btn_new_save btn-primary1" id="recInsert2" type="submit" name="submit" value="Save" style="margin-bottom: 0;">
                    </li>
                    <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-left: 0 !important;">Cancel</a></li>
                  </ul>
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
                                placeholder="Type of Business"  style="margin-left: 2px; text-align: center;">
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
  </div>
<!--</div>-->
         <!-- @php
          $typeofBusiness =  DB::table('typeofbusiness')->where('type','Bank')->get();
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
                  <div class="modal-body" style="width:100%">
                  <table id="businessTable" class="table table-striped table-bordered">
                      <thead>
                          <tr>
                              <th>Business Type</th>
                              <th>Actions</th>
                          </tr>
                      </thead>
                      <tbody>
                          @foreach($typeofBusiness as $business) 
                              <?php  
                                  $typeofservice = DB::table('bankmaster')->where('business_type', $business->businessType)->count();
                              ?>
                              <tr id="per_{{$business->id}}">
                                  <td>{{$business->businessType}}</td>
                                  <td style="text-align: center;">
                                      @if($typeofservice == 0)
                                          <a class="delete22" data-id="{{$business->id}}">
                                          <i class="fa fa-trash button_white_color" style="border: 0px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;float: right;"></i>
                                          </a>
                                      @endif

                                      <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update" class="basicExampleModal2_update"
                                        data-id="{{$business->id}}" data-periodname="{{$business->businessType}}">
                                          <i class="fa fa-edit button_white_color" style=" border: 0px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;float: right;"></i>
                                      </a> 
                                  </td>
                              </tr>
                          @endforeach
                      </tbody>
                  </table>
              </div>

              {{-- DataTable Initialization --}}
              <script>
                  $(document).ready(function() {
                      $('#businessTable').DataTable({
                          "paging": true,
                          "searching": true,
                          "ordering": true,
                          "info": true
                      });
                  });
              </script>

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
         </div> -->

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
                                  <?php  
                                    $typeofservice = DB::table('bankmaster')->where('business_type', $business->businessType)->count();
                                ?>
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
                                            @if($typeofservice == 0)
                                            <a class="delete22" data-id="{{ $item->id ?? ''}}" style="margin-left: 10px;">
                                                <i class="fa fa-trash button_white_color"></i>
                                            </a>
                                            @endif
                                        </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    </div>
                  <div class="modal-footer" style="padding-top: 0px;border: none;">
                   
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
                            <button type="button" id="" class="btn_new_save addopt2_updates" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button>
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

<style>

.select2-container--default .select2-selection--single .select2-selection__rendered{

    font-size:16px !important;

    padding:0;

     color:#000;

}

.p-l-10{ padding-left:10px;}

.select2-container--default .select2-selection--single .select2-selection__arrow b{ border-color:#000 transparent transparent transparent; }

.select2-container--default .select2-selection--single .select2-selection__arrow{ top:6px; right:4px; }

.select2-container {

    box-sizing: border-box;

    display: inline-block;

    margin: 0;

    position: relative;

    vertical-align: middle;

    width: 100% !important;

}.select2-container--default .select2-selection--single {

    background-color: #fff;

    /* border: 1px solid #aaa; */

    border-radius: 4px;

    border: 2px solid #2fa6f2;

    height:40px;

    padding:8px;


}
</style>

<script type="text/javascript">
  $(document).ready(function() {

 $('#conversationsheet_banktable').DataTable( {

        dom: 'frtlip',

      "columnDefs": [ {

        "searchable": true,

        "orderable": true,

        "targets": 0

    } , { "bSortable": false, "aTargets": [2,4] }, ],

    "order": [[ 0, 'asc' ]],

});  

var table = $('#contact_info_table').DataTable({
    dom: 'frtlip', // Removed 'B' from 'Bfrtlip'
    "columnDefs": [{
        "searchable": true,
        "orderable": true,
        "targets": 0
    }],
    "order": [[0, 'asc']],
});

var table = $('#temporarynote_banktable').DataTable({
    dom: 'frtlip', 
    "columnDefs": [{
        "searchable": true,
        "orderable": true,
        "targets": 0
    }],
    "order": [[0, 'asc']],
    buttons: [

        {

            extend:    'excelHtml5',

            title: 'List of Ratings',

            text:      '<img src="{{asset('/public/admincss/img/icon_xlsx.png')}}">',

            titleAttr: 'Excel',

            exportOptions: {

                columns: "thead th:not(.noExport)"

            }

        },

        {

            extend:    'csvHtml5',

            title: 'List of Ratings',

            text:      '<img src="{{asset('/public/admincss/img/icon_csv.png')}}">',

            titleAttr: 'CSV',

            exportOptions: {

                columns: "thead th:not(.noExport)"

            }

        },

        {

            extend:    'pdfHtml5',

            title: 'List of Ratings',

            text:      '<img src="{{asset('/public/admincss/img/icon_pdf.png')}}">',

            titleAttr: 'PDF',

            exportOptions: {

                columns: "thead th:not(.noExport)"

            }

        },

        {

            extend:    'print',

            text:      '<img src="{{asset('/public/admincss/img/icon_print.png')}}">',

            titleAttr: 'Print',

            exportOptions: {

                columns: "thead th:not(.noExport)"

            }

        }

        ]
}); 

var table = $('#permenantnote_banktable').DataTable({
    dom: 'frtlip', 
    "columnDefs": [{
        "searchable": true,
        "orderable": true,
        "targets": 0
    }],
    "order": [[0, 'asc']],
    buttons: [

        {

            extend:    'excelHtml5',

            title: 'List of Ratings',

            text:      '<img src="{{asset('/public/admincss/img/icon_xlsx.png')}}">',

            titleAttr: 'Excel',

            exportOptions: {

                columns: "thead th:not(.noExport)"

            }

        },

        {

            extend:    'csvHtml5',

            title: 'List of Ratings',

            text:      '<img src="{{asset('/public/admincss/img/icon_csv.png')}}">',

            titleAttr: 'CSV',

            exportOptions: {

                columns: "thead th:not(.noExport)"

            }

        },

        {

            extend:    'pdfHtml5',

            title: 'List of Ratings',

            text:      '<img src="{{asset('/public/admincss/img/icon_pdf.png')}}">',

            titleAttr: 'PDF',

            exportOptions: {

                columns: "thead th:not(.noExport)"

            }

        },

        {

            extend:    'print',

            text:      '<img src="{{asset('/public/admincss/img/icon_print.png')}}">',

            titleAttr: 'Print',

            exportOptions: {

                columns: "thead th:not(.noExport)"

            }

        }

        ]
}); 

});

</script>



<script>

$("#contactnumber").mask("(999) 999-9999");

$("#banknumber").mask("(999) 999-9999");

$('#addorupdatecontactform').validate({});

  $('#conversation_sheet').validate({});

   

  var flag = $("#hiddenflag").val();

  $('#addmore_Routing').click(function()

  {

   flag++;

   /* $('.Routing').append('<div class="row" id="row'+flag+'" style="margin-top: 5px;">  <div class="col-lg-10 col-xs-10"><div class=""> <input type="text" placeholder="Bank Routing Number" name="routingnumber[]" maxlength="9" minlength="2"class="form-control required routingnumber" id="routingnumber'+flag+'"></div></div><div class="col-lg-2 col-xs-2 btnremove_Routing" style="margin-top: 5px;"><a id="bindAddMore" class="readmore1"><i class="btn btn-xs btn-danger"> Remove</i> </a></div></div>'); */
   $('.Routing').append('<div class="row" id="row'+flag+'" style="margin-top: 10px !important;">  <div class="col-lg-4 col-xs-4"><div class=""> <input type="text" placeholder="Bank Routing #" name="routingnumber[]" maxlength="9" minlength="2"class="form-control required routingnumber" id="routingnumber'+flag+'"></div></div><div class="col-lg-4 col-xs-4"><div class=""> <input type="text" placeholder="" name="routingnumber2[]" class="form-control" id="routingnumber'+flag+'"></div></div><div class="col-lg-3 col-xs-3"><div class=""> <input type="text" placeholder="" name="routingnumber3[]" class="form-control " id="routingnumber'+flag+'"></div></div><div class="col-lg-2 col-xs-2 btnremove_Routing"><a id="bindAddMore" class="readmore1"><i class="btn btn-danger"> <span class="glyphicon glyphicon-minus" aria-hidden="true"></span></i> </a></div></div>');


});





  $('.add_Routing_form').on('click','.btnremove_Routing',function(e)

  {

   e.preventDefault();

   $(this).parent('div').remove();

});

function  btnremove_Routing(id) {

 $('#row' + id + '').remove();

 

}



</script>



<script type="text/javascript">

  

        //On Load State Data

        $("#contactnumber").mask("(999) 999-9999");

        $("#banknumber").mask("(999) 999-9999");

        $("#support_contactnumber").mask("(999) 999-9999");

        $("#csr_contactnumber").mask("(999) 999-9999");

        $("#contact_telno1").mask("(999) 999-9999");

        $("#contact_telno2").mask("(999) 999-9999");



        var id = $('#bank_countryId').val();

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

               var bankstate = "<?= $bankdata->bankstate?>";

               

            if(bankstate==subcatobj.state){

               var Selected = "Selected";

            }

           $('#bankstate').append('<option value="'+subcatobj.state+'" '+ Selected +'>'+subcatobj.state+'</option>'); 

       })



    });





    





     $(document).on('change','#bank_countryId', function()

    {

        //console.log('htm');

        var id = $(this).val();



        

        if(id == 233){

            $("#contactnumber").mask("(999) 999-9999");

            $("#support_contactnumber").mask("(999) 999-9999");

            $("#csr_contactnumber").mask("(999) 999-9999");

            $("#zip").mask("99999");

        }else if(id== 101){

          $("#contactnumber").mask("(999) 999-9999");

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

<script type="text/javascript">

    $('.myModalcontactinfopopup').click(function (argument) {

     $('.contactaddedittitle').html('Add');

     $('#myModalcontactinfopopup').modal('show');

   

     $('form#addorupdatecontactform').trigger("reset");

     $('form#addorupdatecontactform select, form input[type=checkbox]').trigger("change");

 });

    $('.addorupdateresetmodal').click(function (argument) {

        $('form#addorupdatecontactform').trigger("reset");

        $('form#addorupdatecontactform select, form input[type=checkbox]').trigger("change");

    });

</script>

<script type="text/javascript">

   $(".addcontactinfo").click(function () {

    $('.displaycontactinfo').show();

    $('.addcontact').val('1');

});

   $(".closecontactinfo").click(function () {

    $('.displaycontactinfo').hide();

    $('.addcontact').val('');

});

   $('.edit_button_contactdetail').on('click',function() {

 // $('#full_page_loader').show();

 var id = $(this).attr('data-id');

 var stid = $(this).attr('data-stid');

 var contacttype = $(this).attr('data-contacttype');

 $('#contacttype').html(contacttype);

 $('.contactaddedittitle').html('Edit');

       // $('#myModalcontactinfopopup').modal('show');

        $.ajax({

           url: "{{route('bankingsetup.getcontactdata')}}", 

           mehtod: "get",

           data: {id: id,stid:stid},

           success: function (data) {

              console.log(data);

              var json = JSON.stringify(data);

              var parsed = JSON.parse(json);

          //alert(parsed.mobiletype); 

          $('#myModalcontactinfopopup').modal('show');

          $('#stid').val(stid);

          $('#contacttype').html(contacttype);

          $('#ccid').val(data.id);

          $('#contact_nametype').val(data.contact_nametype);

          $('#contact_first_name').val(data.contact_first_name);

          $('#contact_middle_name').val(data.contact_middle_name);

          $('#contact_last_name').val(data.contact_last_name);

          $('#contact_address').val(data.contact_address);

          $('#contact_title').val(data.contact_title).trigger('change');

          $('#contact_address1').val(data.contact_address1);

          $('#contact_city').val(data.contact_city);

          $('#contact_state').val(data.contact_state);

          $('#contact_zip').val(data.contact_zip);

          $('#contact_telno1').val(data.contact_telno1);

          $('#contact_telno2').val(data.contact_telno2);

          $('#contact_email').val(data.contact_email);

          $('#full_page_loader').hide();
          $('.error1').hide('');
          $('.error2').hide('');
          $('.error3').hide('');
          $('.error4').hide('');
          $('.error5').hide('');

      }

  }); 

   });

</script>

<script type="text/javascript">

    /* Conversation Update Satart*/

      $(".conversationID").click(function () 

      {

        var ids = $(this).attr('data-id');

          //alert(ids);

          $("#conversationid").val(ids);

          $('#conversationModal').modal('show');

          //console.log(ids);           

          $.get('{!!URL::to('getConversation_sheet_data')!!}?documentid='+ids, function(data)

          {  
              if(data == "")
              {
              }
              else
              {
                  //console.log(data.id);exit;

                  $('#CovID').val(data.id);

                  $('#creattiondate1').val(data.creattiondate);

                  $('#day1').val(data.day);

                  $('#time1').val(data.time);

                  $('#type_user1').val(data.type_user);

                  $('#clientid1').val(data.clientid);

                  $('#employeeuserid1').val(data.employeeuserid);

                  $('#bankids').val(data.bankid).trigger('change');

                  $('#otherid1').val(data.otherid);

                  $('#conrelatedname1').val(data.conrelatedname);

                  $('#condescription1').val(data.condescription);

                  $('#connotes1').val(data.connotes);

                  var thisss=$('#type_user1').val();

                  if(thisss =='Client')

                  {

                    $('.clientid2').show();

                    $('.employeeuserid2').hide();

                    $('.vendorid2').hide();

                    $('.otherid2').hide();

                 }

                 else if(thisss =='EE-User')

                 {

                    $('.clientid2').hide();

                    $('.employeeuserid2').show();

                    $('.vendorid2').hide();

                    $('.otherid2').hide();

                 }

                 else if(thisss =='Vendor')

                 {

                    $('.clientid2').hide();

                    $('.employeeuserid2').hide();

                    $('.vendorid2').show();

                    $('.otherid2').hide();

                 }

                 else if(thisss =='Other')

                 {

                    $('.clientid2').hide();

                    $('.employeeuserid2').hide();

                    $('.vendorid2').hide();

                    $('.otherid2').show();

                 }



              }

           });

       });

      /* Conversation Update End */

      $(".addnoteaddbank").click(function (){
        $('#notesModaladdbank').modal('show');
      });

      /* Notes Update Start */



      $(".notesID").click(function () 

      {

        var ids = $(this).attr('data-id');

          //alert(ids);

          $("#notesid").val(ids);

          $('#notesModal').modal('show');

          //console.log(ids);           

          $.get('{!!URL::to('getNotesemp')!!}?documentid='+ids, function(data)

          {  
              //console.log(data);exit;
              if(data == "")

              {

              }

              else

              {

               console.log(data);
             
               $('#NoteID').val(data.id);
               
               $('#creattiondate1').val(data.creattiondate);

               $('#noteday1').val(data.noteday);

               $('#notetime1').val(data.notetime);

               $('#notetype_user1').val(data.notetype_user);

               $('#noteclientid1').val(data.noteclientid);

               $('#noteemployeeuserid1').val(data.noteemployeeuserid);

               $('#notevendorid1').val(data.notevendorid);

               $('#noteotherid1').val(data.noteotherid);

               $('#noterelated1').val(data.noterelated).trigger('change');

               $('#note_bankid').val(data.bankid).trigger('change');

               $('#notesrelatedcat1').val(data.notesrelatedcat);

               $('#notes1').val(data.notes);

                $('#withwhomnote').val(data.withwhomnote);

               var thisss=$('#notetype_user1').val();

               console.log(thisss);

               if(thisss =='Client')

               {
                 $('.noteclientid2').show();

                 $('.noteemployeeuserid2').hide();

                 $('.notevendorid2').hide();

                 $('.noteotherid2').hide();

              }

              else if(thisss =='EE-User')

              {

                 $('.noteclientid2').hide();

                 $('.noteemployeeuserid2').show();

                 $('.notevendorid2').hide();

                 $('.noteotherid2').hide();

              }

              else if(thisss =='Vendor')

              {

                 $('.noteclientid2').hide();

                 $('.noteemployeeuserid2').hide();

                 $('.notevendorid2').show();

                 $('.noteotherid2').hide();

              }

              else if(thisss =='Other')

              {

                 $('.noteclientid2').hide();

                 $('.noteemployeeuserid2').hide();

                 $('.notevendorid2').hide();

                 $('.noteotherid2').show();

              }

           }

        });

       });



      /* Notes Update End */

      setTimeout(function() {

        $(".alert-success").fadeOut("slow");

    }, 5000);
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
                    
                    // Append the new option to the select box
                    $('#contact_title').append('<option value="' + titleadd + '" id="per_' + data.id + '">' + titleadd + '</option>');
                    
                    // Optionally, you can clear the input field
                    $('#titleadd').val('');

                    $('#addtitle').modal('hide');
                    $("#servs1111").load(" #servs1111 > *");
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

$('.addopt2_updates').click(function () {
       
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
                    'id': BusinesstypeId  
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#per_' + BusinesstypeId).remove(); 
                        $("#servs1111").load(" #servs1111 > *"); 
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
<script>
$('#contact_last_name').keyup(function(e) {
	$('.error1').hide();
});
$('#contact_address').keyup(function(e) {
	$('.error2').hide();
});
$('#contact_zip').keyup(function(e) {
	$('.error3').hide();
});
$('#contact_telno1').keyup(function(e) {
	$('.error4').hide();
});
$('#contact_email').keyup(function(e) {
	$('.error5').hide();
});
</script>

<script>
    $(document).ready(function() {
        // Initialize Select2 on the dropdown
        $('.select2').select2({
        });
    });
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


$(document).on('click','.basicExampleModal2_update' , function() {
var id = $(this).attr('data-id');
var period = $(this).attr('data-periodname');
$('#update_type_businessid').val(id);
$('#update_businesstype').val(period);
});
</script>

<script>
$(document).ready(function() {
    $('#titlesTable').DataTable({
        "paging": true,
        "lengthChange": false, // Optional: hide page size selector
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

@endsection()