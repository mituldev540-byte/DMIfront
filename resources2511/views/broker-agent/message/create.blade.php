@extends('broker-agent.brokerlayouts.app')

@section('main-content')

<!-- MAIN -->

<style type="text/css">

   .has-error .form-control {

      border-color: #fb3b37;

   }

   .error {

      color: #fb3b37;

   }

   .has-error .help-block {

      color: #fb3b37;

   }

   .select2-container { width:100% !important;}

</style>

<style>

    .form-check{width: 50%;float: left;}

    #photo1{

        display:none;

    }

	.error { 

		color:#fb3b37;

	}

    input[type=checkbox] + label {

      background: url(icon_checkbox.png) no-repeat left top;

      padding-left: 10px;

      margin-top: 3px;

      height: 25px;

   }

   input[type=checkbox], input[type=radio]{

      width: 20px;

      height: 20px;

   }

   .form-check{

      display:flex;

   }

   .form-horizontal .control-label{

      padding-top:0px;

   }

   .fc-prev-button.fc-button {

      border: 2px solid #5120a7 !important;

      background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;

      color: #ffffff !important;

      margin-right: 5px !important;

      border-radius: 3px !important;

   }

   th.fc-day-header.fc-widget-header {

      background: #9675ce;

      color: #ffffff;

      line-height: 30px;

   }

   .fc-myCustom1-button {

      background-image: none !important;

      border: 2px solid #5120a7 !important;

      margin-right: 4px !important;

   }

   .fc-next-button.fc-button {

      border: 2px solid #5120a7 !important;

      background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;

      color: #ffffff !important;

      margin-left: 4px !important;

      border-radius: 3px !important;

   }

   .fc-state-down, .fc-state-active {

      background-color: #9675ce !important;

      color: #FFF !important;

   }

   .star-required {

      color:red;

   }
</style>

<style>
    .btn-success, .btn-primary {
        color: #444 !important;
        font-weight: 600 !important;
        background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;
        padding: 3px 6px !important;
        font-size: 13px !important;
        margin-bottom:0;
    }
    .btn {
        font-size: var(--font16) !important;
    }
    .btn-success {
        border-top: 1px solid #03876b !important;
        border-left: 1px solid #03876b !important;
        border-right: 1px solid #03876b !important;
        border-bottom: 1px solid #03876b !important;
    }
    label {
        display: inline-block;
        max-width: 100%;
        margin-bottom: 5px;
        font-weight: 700;
    }
    .nav-tabs > li > a:hover {
        border-color: #075387;
        color: #075387;
        background-color: #0cd1f1;
    }
    .schedule-date > ul li > input {
        width: 200px;
    }
    .schedule-date > ul {
        display: flex;
        align-items: center;
        list-style: none;
        justify-content: center;
        flex-wrap: wrap;
        row-gap: 10px;
        padding-left: 0;
    }
    .schedule-date > ul li {
        display: flex;
        align-items: center;
        margin-right: 10px;
    }
    .select2-container .select2-selection--single, .select2-selection.select2-selection--multiple {
        box-sizing: border-box;
        cursor: pointer;
        display: block;
        height: 35px;
        user-select: none;
        -webkit-user-select: none;
    }
    .panel .panel-heading {
        background: #fff !important;
        color: #6c757d !important;
        padding: 0 !important;
    }
    .select2-container--default .select2-selection--single, .select2-selection.select2-selection--multiple {
        background-color: #fff;
        border: 2px solid #29abe2;
        border-radius: 0px;
    }
    .btn-renew {
        display: block;
        width: 100%;
        color: #444;
        background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%);
        border: 1px solid #e2a616;
        padding: 8px 0px !important;
        font-size: 14px !important;
        margin-bottom: 0;
    }
    .btn-renew:hover {
        color: #444;
        background: linear-gradient(180deg, #ffe4a3 50%, #f5c34d 50%);
        border: 1px solid #1px solid #e2a616 !important;
        padding: 8px 0px !important;
        font-size: 14px !important;
    }
    .business_juris {
        width: 26%;
    }
    .add-btn {
        float: right;
        /* padding-right: 15px; */
        margin-bottom: -32px;
        position: relative;
        z-index: 1;
    }
    div.dataTables_wrapper div.dataTables_paginate {
        margin-top: 10px;
        white-space: nowrap;
        text-align: right;
    }
    td .btn-view-edit > i {
        border: 1px solid #367fa9;
        color: #3db0e1;
        height: 27px;
        width: 27px;
        line-height: 1.4;
        transition: all 0.2s;
        border-radius: 3px;
        text-align: center;
        margin: 0;
        background: none;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .fa-edit {
        color: #0f4cc5 !important;
        padding: 5px;
    }
    .fa-edit {
        color: #0f4cc5 !important;
        padding: 5px;
    }
    td .btn-view-edit, td .view-btn, td .btn-delete, td .btn-view-print {
        background: none !important;
        display: inline-block;
        cursor: pointer;
    }
    a:hover, a:focus {
        color: #3b98c8;
        text-decoration: none;
    }
    td .btn-delete > i {
        border: 1px solid #da0206;
        color: #da0206;
        height: 27px;
        width: 27px;
        line-height: 1.4;
        transition: all 0.2s;
        border-radius: 3px;
        text-align: center;
        margin: 0;
        background: none;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .fa-trash {
        color: #ef1010 !important;
        padding: 5px !important;
        margin: 0px !important;
    }
    .table > tbody > tr > td, .table > tfoot > tr > td, .table > thead > tr > td {
        vertical-align: middle;
    }
    .dt-buttons {
        float: right;
        margin-bottom: 10px;
        margin-right:10px;
    }
    .table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th {
        line-height: 1.42857143;
    }
    .table > tbody > tr > td, .table > tfoot > tr > td, .table > thead > tr > td {
        line-height: 1.42857143 !important;
    }
    .w-10 {
        width: 32%;
    }
    .new_set {
        float: left;
        width: 68% !important;
        margin-left: 16% !important;
        margin-right: 20% !important;
    }
    .col-xs-6.col-md-3 > .row > .control-label, .col-xs-6.col-md-2 > .control-label, .col-xs-6.col-md-3 > .control-label, .business_tab.business_juris > .control-label, .business_tab.business_city > .control-label, .business_tab.business_county > .control-label, .business_tab.business_license > .control-label, .business_tab.business_expire > .control-label, .insu_tab.insu_state > label, .insu_tab.insu_type_l > label, .insu_tab.insu_licen_id > label, .insu_tab.insu_expire > label, .insu_tab.insu_notes > label, .insu_tab .insu_license > label {
        text-align: left !important;
        width: 100%;
    }
    .business_tab label {
        font-size: 16px;
        font-weight: normal;
    }
    .new_set {
        float: left;
        width: 68% !important;
        margin-left: 16% !important;
        margin-right: 20% !important;
    }
    .content-header {
        background: #fafbfc !important;
        color: #6c757d !important;
        padding-top: 8px !important;
        padding-bottom: 9px !important;
        text-align: center !important;
    }
    section.content-header {
        display: inline-block;
        background: #fafbfc !important;
        color: #6c757d !important;
        border: 2px solid #222 !important;
        text-align: center;
        width: 100%;
    }
    .dashbaordheader {
        padding: 5px 11px 5px !important;
        background: #d2ebf5 !important;
    }
    .dashbaordheader h1 {
        width: 100% !important;
    }
    .content-header > h1 {
        margin: 0;
        font-size: 24px;
    }
    .dashbaordheader h1 {
        margin: 0px !important;
        text-align: center;
        width: 72%;
    }
    .help-block strong { color:#bd2626; }
    .help-block { color:#bd2626; }
    .modal-dialog .modal-content {
        width: 100% !important;
        max-width: 800px;
        margin: auto;
    }
    #table3_length, #table7_length {
        width: 50%;
        text-align: left !important;
        float: left;
    }
    #table3_info, #table7_info {
        width: 50%;
        /* text-align: right !important; */
    }
    .close-btn {
	    position: absolute;
        top: 50%;
        right: 5px !important;
        transform: translateY(-50%);
        color: #000 !important;
        opacity: 1 !important;
        font-size: 25px;
        /* border: 1px solid #000 !important; */
        width: 25px;
        height: 25px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 0 !important;
    }
    button.close {
        -webkit-appearance: none;
        padding: 0;
        cursor: pointer;
        background: 0 0;
        border: 0;
    }
    .panel .panel-heading .panel-title {
        background: #4cabe2c2;
        margin: 0;
        color: #fff !important;
        font-weight: 500;
        padding: 5px;
        font-size: 27px;
        text-align: center;
    }
    .panel {
        background-color: white !important;
        margin-top: 10px;
    }
    .container-fluid {
        padding-right: 15px !important;
        padding-left: 15px !important;
        margin-right: auto ;
        margin-left: auto;
    }
    .panel-group .panel {
        margin-top: 0;
        padding: 10px 10px;
        margin: 10px 0;
    }
    .panel-group .panel {
        margin-top: 5px !important;
    }
    .panel-group .panel {
        margin-top: 5px !important;
    }
    #accordion .panel .panel-heading .panel-title {
        border-top: 3px solid #4cabe2c2 !important;
        box-shadow: 0 0 1px rgb(0 0 0 / 13%), 0 1px 3px rgb(0 0 0 / 20%);
        background-color: #fff;
        background-clip: border-box;
        border: 0 solid rgba(0, 0, 0, .125);
        border-radius: 0.25rem;
    }
    .panel .panel-heading .panel-title {
        padding: 0px;
    }
    .panel-title > a {
        display: block;
        font-size: 15px;
        color: #075387;
        padding: 15px;
        text-decoration: none;
    }
    .panel-title > a {
        text-align: left;
    }
    .panel-title > a.collapsed::before {
        float: right !important;
        content: "\f067";
    }
    .panel-title > a::before {
        padding-right: 30px;
    }
    .panel-title > a::before {
        float: right !important;
        font-family: FontAwesome;
        content: "\f068";
        padding-right: 5px;
    }
    .panel-title > a {
        font-size: 15px;
        color: #075387;
    }
	.panel .panel-body {
		padding: 15px !important;
	}
	.btn-box > ul {
		display: flex;
		justify-content: center;
		padding: 0;
		list-style: none;
		width: 100%;
		column-gap: var(--col-gap) !important;
	}
	.btn_new_save, .btn_new_cancel {
		padding: 0px !important;
		width: 78px !important;
		height: 26px !important;
		border-radius: 7px !important;
	}
	ol, ul {
		margin-top: 0;
		margin-bottom: 10px;
		list-style: none;
	}
	.btn_new_cancel {
		cursor: pointer;
		margin: 0 !important;
		margin-left: 15px !important;
	}
	.dataTables_wrapper .dataTables_filter {
		float: left !important;
		text-align: right !important;
		margin-bottom: 5px;
	}
    @media (max-width: 400px) {
            #exampleModal .table-responsive  {overflow-x: hidden;}
            #exampleModal .table-responsive table{ display: block; overflow-x: auto !important;}
        }
    .table > tbody > tr > td{
        padding: 6px 8px 6px 8px !important;
        vertical-align: middle;
    }
    .dataTables_length, .dataTables_info,.dataTables_paginate {display: inline-block;vertical-align: middle;padding-top: 0px;}
    .dataTables_length, .dataTables_info {width: 25%;}
    div.dataTables_wrapper div.dataTables_info {text-align: right !important; padding-top: 0; float: unset;}
    .dataTables_paginate{width: 50%;}
    @media (max-width:1199px) {
        .dataTables_length,.dataTables_info {width: 50% !important;}
        .dataTables_paginate.paging_input {width: 100% !important;margin-top: 10px !important;text-align: right !important;}
        .dataTables_paginate{width: 100%;}
    }
    @media (max-width:991px) {
        .box-tools > form {
            display: block;
            justify-content: center;
            flex-wrap: wrap;
        }
    }
    .table-responsive:has(#sampleTable4) {
        overflow-y: hidden;
    }
    @media (max-width:1105px) {
        .table-responsive:has(#sampleTable4) {
            overflow-x: hidden !important;
        }

        .table-responsive:has(#sampleTable4) table {
            display: block !important;
            overflow-x: auto !important;
        }
    }
    @media (max-width: 450px) {
        .dataTables_length, .dataTables_info {width: 100% !important;}
        .m-10 {
            margin-top: 30px;
        }
    }
    @media (max-width: 400px) {
        .dataTables_paginate.paging_input{white-space: wrap !important;}
        .dataTables_paginate.paging_input > span {margin-bottom: 10px;display: inline-block;}
    }
    @media screen and (max-width: 767px) {
        .dataTables_paginate{width: 100%; text-align:right;}
        div.dataTables_wrapper div.dataTables_paginate{width: 100%; text-align:right;}
        div.dataTables_wrapper div.dataTables_length{text-align:left;}
    }
    @media screen and (max-width: 767px) {
        .table-responsive {
        width: 100%;
        margin-bottom: 15px;
        overflow-y: hidden;
        -ms-overflow-style: -ms-autohiding-scrollbar;
        border: none;
        }
    }
    @media (max-width:450px) {
        div.dataTables_wrapper div.dataTables_length {
        text-align: right;
        }}
        @media only screen and (min-width: 421px) and (max-width: 768px) {
    .panel-body {
        margin-top: 0px !important;
    }
    }
    @media (max-width: 1299px) {
        .nav-tabs > li {
            width: 25% !important;
            float: left !important;
            margin-bottom: 5px;
        }
    }
    @media (max-width:991px) {
        .form-tab label {
            padding: 5px 15px !important;
        }
    }
    @media (max-width: 600px) {
        .nav-tabs > li {
            width: 100% !important;
            margin-bottom: 5px;
            float: left !important;
        }
    }
    @media only screen and (min-width: 421px) and (max-width: 768px) {
        .panel-body {
            margin-top: 0px !important;
        }
    }
    @media only screen and (max-width: 420px) {
        .panel-body {
            margin-top: 0px !important;
        }
    }
    @media (max-width: 480px) {
        .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-8 {
            width: 100%;
        }
    }

</style>

            <?php
                $segments = request()->segments();
                $employeeID = Auth::user()->id;
                $userrights=DB::table('employees')->where('id',$employeeID)->first();
        
            ?>
      <div class="main">

      <section class="content-header" style=" ">
        <h1>Add New Message</h1>
      </section>

         <!-- MAIN CONTENT -->

         <div class="main-content">

            <div class="container-fluid">

               <div class="panel">

               <!-- <div class="panel-heading">

              <h3 class="panel-title">Add New Message</h3>

            </div> -->

                  <div class="panel-body">

                     <div class="">

                         <form method="post" action="{{route('messagess.store')}}" class="form-horizontal" id="message_form" name="content" enctype="multipart/form-data">

                  {{csrf_field()}}

                  <div class="form-group">
                     <label class="control-label col-md-3">Date / Day / Time:</label>
                     <div class="col-lg-6 col-md-9">
                        <div class="row">
                           <div class="col-lg-4 col-md-4">
                              <div class="">
                                 <input type="text" name="date" id="date" value="{{date('m/d/Y')}}" class="form-control" placeholder="Date" readonly>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-xs-6">
                              <div class="">
                                 <input type="text" name="day" id="day" class="form-control" value="{{date('l',strtotime(date('Y-m-d')))}}" placeholder="Day" readonly>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-xs-6">
                              <div class="">
                                 <input type="text" name="time" id="time" class="form-control" value="{{date('h:i A')}}" placeholder="Time" readonly>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>

                  <div class="form-group{{ $errors->has('type') ? ' has-error' : '' }}">

                   <label class="control-label col-md-3">Message To : <span class="star-required"></span></label>

                    <div class="col-lg-6 col-md-9">

                        <div class="">

                          <select name="type" id="type" class="form-control fsc-input select2" required>

                              <option value="">---Select---</option>

                              <option value="employee">DMI Employee / User</option>

                           </select>

                        </div>

                        @if ($errors->has('type'))

                        <span class="help-block">

                        <strong>{{ $errors->first('type') }}</strong>

                        </span>

                        @endif	

                     </div>
                        <div class="col-lg-1 purchase_estimate_date-asterisktype error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                  </div>

                  <div id="employee_div" class="form-group{{ $errors->has('employee') ? ' has-error' : '' }}" style="display:none;">

                     <label class="control-label col-md-3">DMI Employee / User : <span class="star-required"></span></label>

                     <div class="col-lg-6 col-md-9">
                     @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                        <div class="">

                          <select name="employee[]" multiple id="employee" class="form-control fsc-input select2" required>

                              <option value="">Select</option>

                              @foreach($employees as $emp)

                              <option value="{{$emp->id}}">{{$emp->fname}} {{$emp->lname}}</option>

                              @endforeach

                           </select>

                        </div>
                        @else
                        <div class="">
                        @foreach($employees as $emp)
                     @endforeach
                     <input type="hidden" name="employee" id="employee" class="form-control" value="{{$emp->id}}">
                                
                                

                                <input type="text" class="form-control" value="{{$emp->fname.' '.$emp->mname.' '.$emp->lname}}" readonly>
                        
                  </div>
                     @endif
                        @if ($errors->has('employee'))

                        <span class="help-block">

                        <strong>{{ $errors->first('employee') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Subject : <span class="star-required"></span></label>

                    <div class="col-lg-6 col-md-9">

                        <div class="">

                           <input type="text" id="subject" name="subject" class="form-control" placeholder="Subject" required>

                        </div>

                        @if ($errors->has('subject'))

                        <span class="help-block">

                        <strong>{{ $errors->first('subject') }}</strong>

                        </span>

                        @endif	

                     </div>

                        <div class="col-lg-1 purchase_estimate_date-asterisksubject error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                  </div>

                  <div class="form-group{{ $errors->has('message') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Message :</label>

                     <div class="col-lg-6 col-md-9">

                        <div class="">

                           <textarea id="editor1" name="message" rows="10" required cols="80" ></textarea>

                        </div>

                        @if ($errors->has('message'))

                        <span class="help-block">

                        <strong>{{ $errors->first('message') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('priority') ? ' has-error' : '' }}">

                   <label class="control-label col-md-3">Priority : <span class="star-required"></span></label>

                    <div class="col-lg-6 col-md-9">

                        <div class="">

                          <select name="priority" id="priority" class="form-control fsc-input select2" required>

                              <option value="">---Select---</option>

                              <option value="regular">Regular</option>

                              <option value="urgent">Urgent</option>

                              <option value="very urgent">Very Urgent</option>

                           </select>

                        </div>

                        @if ($errors->has('priority'))

                        <span class="help-block">

                        <strong>{{ $errors->first('priority') }}</strong>

                        </span>

                        @endif	

                     </div>

                     <div class="col-lg-1 purchase_estimate_date-asteriskpriority error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                  </div>

                  
          <div class="form-tab">
                            	<div class="col-md-7 col-md-offset-3">
                            		<div class="row">
                            			<div class="col-md-3" style="margin-left: 17% !important;">
                            				<button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Send</button>
                            			</div>
                                     <div class="col-md-3" style="margin-left: -10% !important;">
                                				<a href='{{url('broker-agent/messagess')}}' class="btn_new_cancel" style="padding:0px !important; width: 78px !important; height:26px !important">Cancel</a>
                                			</div>

                            		</div>
                            	</div>
                            </div> 

                  

               </form>
               <div class="modal-footer">
                  {{-- <div class="btn-box">
                        <ul>
                           <li><input class="btn_new_save" type="submit" name="submit" value="Send" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                           
                           <li><a class="btn_new_cancel" href='{{url('broker-agent/messagess')}}' style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                        </ul>
                  </div> --}}
               </div>
                     </div>

                  </div>

               </div>

                  

            </div>

         </div>

      </div>

      <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>



<script>

$(document).ready(function(){

   $("#message_form").validate(

		{

				rules: {

					type: {

							required: true

								},

					employee: {

							required: true

								},

					subject: {

                  required: true

								},

                    message: {

                  required: true

                                },

					priority: {

                  required: true

								}

				

								

				},



				messages:{

					type: {

							required: "Please Select Message To",

								},

					employee: {

                  required: "Please Select Employee"

								},

					subject: {

                  required: "Please Enter Subject"

								},

                    message: {

                  required: "Please Enter Message"

                                },

					priority: {

                  required: "Please Select Priority"

								}

					

			},

         errorPlacement: function (error, element) {

            

            if(element.hasClass('select2') && element.next('.select2-container').length) {

               error.insertAfter(element.next('.select2-container'));

            }

            else {

               error.insertAfter(element);

            }

         }



		});

   CKEDITOR.replace('editor1')

   $('.select2').select2();

	$(document).on('change','#type', function()

	{

		var id = $(this).val();



      if(id=='employee')

      {

         $('#employee_div').show();

      }

      else

      {

         $('#employee_div').hide();

      }

			

	});

});





$( "#date" ).datepicker({

    'dateFormat':'yy-mm-dd',

    onSelect: function(dateText){ alert();

        var seldate = $(this).datepicker('getDate');

        seldate = seldate.toDateString();

        seldate = seldate.split(' ');

        var weekday=new Array();

            weekday['Mon']="Monday";

            weekday['Tue']="Tuesday";

            weekday['Wed']="Wednesday";

            weekday['Thu']="Thursday";

            weekday['Fri']="Friday";

            weekday['Sat']="Saturday";

            weekday['Sun']="Sunday";

        var dayOfWeek = weekday[seldate[0]];

        $('#day').val(dayOfWeek);

    }

});



</script>

<script>

$(document).ready(function(){

	$(document).on('change','#employee', function()

	{

	    var selectedCountry = $("#type option:selected").val();

		var id = $(this).val(); //alert(selectedCountry);

		$.get('{!!URL::to('/clientid')!!}?id='+id+'&state=' + selectedCountry, function(data)

		{  

           $('#clientname').empty();

           $('#clientname').empty();

           $('#clientno').empty();

           $('#busname').empty();

           $('#clientfile').empty();

           $.each(data, function(index, subcatobj)

		   {

            document.getElementById('busname').readOnly =true;

            document.getElementById('clientname').readOnly =true;

            document.getElementById('clientfile').readOnly =true;

            document.getElementById('clientno').readOnly =true;	

        //   alert(subcatobj.type);

if('employee'==subcatobj.type)

{

$('.client').show();

$('.client1').show();

$('#clientname').val(subcatobj.firstName);

$('#clientno').val(subcatobj.telephoneNo1);

$('#busname').val(subcatobj.business_name);

$('#clientfile').val(subcatobj.employee_id); 

}

if('Approval'==subcatobj.status)

{

     $('.client').show();

      $('.client1').show();

$('#clientname').val(subcatobj.first_name);

$('#clientno').val(subcatobj.business_no);

$('#busname').val(subcatobj.business_name);

$('#clientfile').val(subcatobj.filename);

}	

	})

	});

	});

});

</script>

<script type="text/javascript">

  $(document).ready(function() {

    $("#date").change(function() {

      var startdate= $("#date").val();

      var monthNames = [

        "Jan", "Feb", "Mar",

        "Apr", "May", "Jun", "Jul",

        "Aug", "Sep", "Oct",

        "Nov", "Dec"

      ];

    var weekday = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];

      var durtion=$('#duration').val();

      var  date = new Date(startdate);

      var day = weekday[date.getDay()];

      var monthly=30;

      var weekly=7;

      var bimonthly=15;

      var biweekly=14;

      var monthss=monthNames[(date.getMonth())];

      var yearss=date.getFullYear();

      var yyy=yearss % 4 ;

      //if(yyy)

      //{

      //alert('true');

      //}

      //else

      //{

      //alert('false');

      //}

      if(durtion == "Weekly")

      {

        var totaldays=6;

      }

      else if(durtion == "Monthly")

      {

        if(monthss == 'Jan' || monthss == 'Mar' || monthss == 'May' || monthss == 'Jul' || monthss == 'Aug' || monthss == 'Oct' || monthss == 'Dec')

        {

          var totaldays=30;

        }

        else if(monthss == 'Feb')

        {

          //if(years / 4 = 0)

          if(yyy ==0)

          {

            var totaldays=28;

          }

          else if(yyy ==1)

          {

            var totaldays=27;

          }

        }

        else if(monthss == 'Apr' || monthss == 'Jun' || monthss == 'Sep' || monthss == 'Nov' )

        {

          var totaldays=29;

        }

      }

      else if(durtion == "Bi-Weekly")

      {

        var totaldays=13;

      }

      else if(durtion == "Bi-Monthly")

      {

        var totaldays=14;

      }

    // var vv = day + totaldays;

      

    date.setDate(date.getDate() + totaldays);// alert(vv);

      var date1 = ("0" + (date.getMonth() + 1)).slice(-2)  + "/" + ("0" + date.getDate()).slice(-2) + "/" + date.getFullYear();// alert(date.getDate())

     // alert(date1);

      var newdate = new Date(date1);

        var day1 = weekday[newdate.getDay()];

       //alert(newdate);

      var date2=monthNames[(date.getMonth())] + "/" + date.getDate() + "/" + date.getFullYear() ;

     // $('#sch_end_date').val(date1);

      $('#day').val(day);

      $('#sch_end_day').val(day1);

      //document.write(date2);

    });

    $("#duration").change(function() {

      $('#sch_end_date').val('');

      $('#sch_start_date').val('');

    });

  });

</script>

<script>
$('#type').change(function(e) {
        $('.purchase_estimate_date-asterisktype').hide();
    });
$('#priority').change(function(e) {
        $('.purchase_estimate_date-asteriskpriority').hide();
    });
$('#subject').keyup(function(e) {
        $('.purchase_estimate_date-asterisksubject').hide();
    });
</script>

@endsection()

