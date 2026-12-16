@extends('broker-agent.brokerlayouts.app')
@section('main-content')


<style>

   .bregular {

      background-color:#fef99b;

   }

   .burgent {

      background-color:#fd9800;

   }

   .bvurgent {

      background-color:#f55d1e;

   }

   .error {

      color:red;

   }.Req_S {

    color: red;

    display:none;
   }

</style>

<style>
   .control-label {
      font-weight: 700;
   }
   .content {
      padding: 0px;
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
        margin-right:210px;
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
    /* section.content-header {
        display: inline-block;
        background: #fafbfc !important;
        color: #6c757d !important;
        border: 2px solid #222 !important;
        text-align: center;
        width: 100%;
    } */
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
        /* padding: 6px 8px 6px 8px !important; */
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

<div class="main">

<section class="content-header">
   <div class="row">
      <div class="pull-left"  style="margin-left:15px;">
            <a href="{{url('broker-agent/agenttask')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Task</h3>
      </div>
   </div>
</section>

<script type="text/javascript" src="//code.jquery.com/jquery-1.11.3.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>

<!-- MAIN -->

      <div class="content">

       <div class="panel">

      <div class="panel-body" style="padding:0;">

          <div class="">

              <div class="">

             

            </div>

               <form method="post" action="{{route('agenttask.update',$task->id)}}" id="register_form" class="form-horizontal"  enctype="multipart/form-data">

                  {{csrf_field()}} {{method_field('PATCH')}}

                   <div class="form-group">

                   <label class="control-label col-md-3">Date / Day / Time:</label>

                     <div class="col-lg-6 col-md-9">

                         <div class="row">

                     <div class="col-md-4 col-xs-4">

                        <div class="">

                           <input type="text" name="date" id="date" class="form-control" value="{{date('m/d/Y',strtotime($task->created_at))}}" readonly placeholder="Date">

                        </div>

                     </div>

                      

                     <div class="col-md-4 col-xs-4">

                        <div class="">

                           <input type="text" name="day" id="day" class="form-control" placeholder="Day" readonly value="{{date('l',strtotime($task->created_at))}}">

                        </div>

                     </div>

                     <input type="hidden" name="state" readonly id="state" value="employee"  class="form-control">

                     <div class="col-md-4  col-xs-4" >

                        <div class="">

                           <input type="text" name="time" id="time" class="form-control" readonly value="{{date('g:i a',strtotime($task->created_at))}}" placeholder="Time">

                        </div>

                     </div>

                     </div></div>

                  </div>

                  

                    <div class="form-group{{ $errors->has('employee') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Employee :</label>

                     <div class="col-lg-6 col-md-9">

                        <div class="">
                           <div class="">

                              <select name="employee" id="employee" class="form-control fsc-input select2">

                                 <option value="">Select Employee</option>

                                 

                                 @foreach($emp1 as $em)

                                 <option value='{{$em->id}}' @if($task->employeeid==$em->id) selected @endif>{{$em->fname.' '.$em->mname.' '.$em->lname}}</option>

                                                         @endforeach

                              </select>

                           </div>
                        </div>

                        @if ($errors->has('employee'))

                        <span class="help-block">

                        <strong>{{ $errors->first('employee') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>


                    <div class="form-group{{ $errors->has('whone') ? ' has-error' : '' }}">
                    <label class="control-label col-md-3">For Whom :</label>
                    <div class="col-lg-6 col-md-9">

                     <div class="">
                        <div class="">
                          <select name="whone" id="whone" class="form-control fsc-input select2">
                             <option value="">Select</option>
                             <option value='Insurance Company' @if($task->whone=='Insurance Company') selected @endif>Insurance Company</option>
                             <option value='Agent / Agency' @if($task->whone=='Agent / Agency') selected @endif>Agent / Agency</option>
                             <option value='Member' @if($task->whone=='Member') selected @endif>Member</option>
                             <option value='Other' @if($task->whone=='Other') selected @endif>Other</option>
                          </select>
                       </div>
                    </div>
                    </div>
                  </div>
                  
                     <div class="form-group{{ $errors->has('insurance_company') ? ' has-error' : '' }}" style="display:none;"  id="insurance_companys">
                       <label class="control-label col-md-3">Insurance Company :</label>
                       <div class="col-lg-6 col-md-9">

                        <div class="">
                           <div class="">
                             <select name="insurance_company" id="insurance_company" class="form-control fsc-input select2">
                                <option value="">Select</option>
                                @foreach($insurancecompany as $cust)

                              <option value='{{$cust->id}}' @if ($task->insurance_company == $cust->id) selected @endif> {{$cust->company_name}} ({{$cust->insuranceid}})</option>
                                      

                              @endforeach
                             </select>
                          </div>
                        </div>
                       </div>
                     </div>

                     <div class="form-group{{ $errors->has('agent_agency') ? ' has-error' : '' }}" style="display:none;"  id="agent_agencys">
                       <label class="control-label col-md-3">Agent / Agency :</label>
                       <div class="col-lg-6 col-md-9">

                           <div class="">
                              <div class="">
                             <select name="agent_agency" id="agent_agency" class="form-control fsc-input select2">
                                <option value="">Select</option>
                                @foreach($agent as $cust)

                              <option value='{{$cust->id}}' @if($task->insurance_company == $cust->id) selected @endif> {{$cust->company_name}} ({{$cust->agent_id}})</option>

                              @endforeach
                             </select>
                          </div>
                           </div>
                       </div>
                     </div>

                     <div class="form-group{{ $errors->has('member') ? ' has-error' : '' }}" style="display:none;"  id="members">
                       <label class="control-label col-md-3">Member :</label>
                       <div class="col-lg-6 col-md-9">
                        <div class="">
                           <div class="">
                             <select name="member" id="member" class="form-control fsc-input select2">
                                <option value="">Select</option>
                                @foreach($member as $cust)

                              <option value='{{$cust->id}}' @if($task->insurance_company == $cust->id) selected @endif>{{$cust->fname}} {{$cust->lname}} ({{$cust->filename}})</option>

                              @endforeach
                             </select>
                          </div>
                           </div>
                       </div>
                     </div>

                  

                   <div class="form-group{{ $errors->has('other') ? ' has-error' : '' }}" style="display:none;"  id="client1">

                     <label class="control-label col-md-3">Other :</label>

                     <div class="col-lg-6 col-md-9">

                     <div class="">
                        <div class="">

                            <input type="text" name="othername" id="othername" class="form-control" value="{{$task->insurance_company}}">

                        </div>

                        	

                     </div>

                  </div>
                     </div>

                  <div class="form-group{{ $errors->has('title') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Subject :</label>

                     <div class="col-lg-6 col-md-9">

                        <div class="">
                           <div class="">
                              <input type="text" value="{{$task->title}}" name="title" id="title" class="form-control fsc-input">
   
                               <input type="hidden" value="{{$task->admin_id}}" name="admin_id" id="admin_id" class="form-control fsc-input">
                           </div>


                        </div>

                     </div>

                  </div>

                   <div class="form-group">

                     <label class="control-label col-md-3">Priority :</label>

                     <div class="col-lg-6 col-md-9">
                        <div class="">
                           <div class="">

                              <?php

                              $class= 'bregular';

                              ?>

                              @if($task->priority == 'Urgent')

                              <?php

                              $class= 'burgent';

                              ?>

                              @endif

                              @if($task->priority == 'Very Urgent')

                              <?php

                              $class= 'bvurgent';

                              ?>

                              @endif



                              <select name="priority" id="priority" class="form-control fsc-input {{$class}}">

                                 <option value='Regular' class="bregular" @if($task->priority=='Regular') selected @endif>Regular</option>

                              <option value='Urgent' class="burgent" @if($task->priority=='Urgent') selected @endif>Urgent</option>

                              <option value='Very Urgent' class="bvurgent" @if($task->priority=='Very Urgent') selected @endif>Very Urgent</option>

                              

                              </select>

                           </div>
                        </div>
                        

                     </div>

                  </div>

                  

                  <div class="form-group">

                     <label class="control-label col-md-3">Due Date :</label>

                     <div class="col-lg-6 col-md-9">

                        <div class="">
                           <div class="">
                              <input type="text" name="duedate" id="duedate" value="{{$task->duedate}}" class="form-control fsc-input opendate" readonly>
                           </div>

                        </div>

                     

                     </div>

                  </div>

                  <div class="form-group{{ $errors->has('description') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Description :</label>

                     <div class="col-lg-6 col-md-9">

                        <div class="">

                           <textarea id="editor1" name="description" rows="10" cols="65">{!!$task->content!!}</textarea>

                        </div>

                        <script>
                            CKEDITOR.replace('editor1');
                        </script>

                        @if ($errors->has('description'))

                        <span class="help-block">

                        <strong>{{ $errors->first('description') }}</strong>

                        </span>

                        @endif	

                     </div>

                  </div>



                  <div class="form-group{{ $errors->has('work_status') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Status:</label>
                     <?php  
                        $colors = DB::table('general_settings')->first();  ?>
                    
                     <div class="col-lg-6 col-md-9">
                        <div class="">
                           <div class="">

                           <select name="status" id="status" class="form-control fsc-input">
                              <option style="background-color: {{ $colors->Work_Status_ColorPlaningsend ?? '#000' }} !important;color: #fff;" value='1' @if($task->status=='1') selected @endif>Send</option>

                              <option style="background-color: {{ $colors->Work_Status_ColorPlaningreceived ?? '#000' }} !important;color: #fff;" value='2' @if($task->status=='2') selected @endif>Received</option>

                              <option style="background-color: {{ $colors->Work_Status_ColorOn_Hold ?? '#000' }} !important;color: #fff;" value='3' @if($task->status=='3') selected @endif>On Hold</option>

                              <option style="background-color: {{ $colors->Work_Status_ColorPlaningunder_process ?? '#000' }} !important;color: #fff;" value='4' @if($task->status=='4') selected @endif>Under Process</option>

                              <option style="background-color: {{ $colors->Work_Status_ColorPlaningwaiting ?? '#000' }} !important;color: #fff;" value='5' @if($task->status=='5') selected @endif>Waiting</option>

                              <option style="background-color: {{ $colors->Work_Status_ColorPlaningwaitingdone ?? '#000' }} !important;color: #fff;" value='6' @if($task->status=='6') selected @endif>Done</option>
                           </select>

                           </div>
                        </div>

                        @if ($errors->has('work_status'))

                        <span class="help-block">

                        <strong>{{ $errors->first('work_status') }}</strong>

                        </span>

                        @endif	

                     </div>

                     <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                  </div>

                     <div class="form-group">
                     
                        <label class="control-label col-md-3">Estimate Time :</label>

                        <div class="col-lg-1 col-md-8">
                           <input  name="etime"  class="form-control fsc-input" id="etime" value="{{$task->etime}}">HH:MM
                        </div>

                     </div>

                     <hr class="dashbrd">

                     <?php $todaywork=DB::table('todays_work')->where('emp_id', $task->employeeid)->where('clientid', $task->insurance_company)->where('type', $task->title)->get();
                        ?>

                     <table class="table table-bordered" id="taskhistory">
                        <thead>
                           <tr>
                              <th width="5%">No.</th>
                              <th width="12%">Date</th>
                              <th width="12%">Start Time</th>
                              <th width="12%">End Time</th>
                              <th width="12%">Hours</th>
                           </tr>
                        </thead>
                        <tbody>
                        @if(isset($todaywork))
                        @foreach($todaywork as $work)
                        <tr>
                           <td class="text-center">{{$loop->index+1}}</td>
                           <td class="text-center">{{ explode(',', $work->start_time)[0] }}</td>
                           <td class="text-center">{{ explode(':', explode(',', $work->start_time)[1])[0] . ':' . explode(':', explode(',', $work->start_time)[1])[1] }}</td>
                           <td class="text-center">@if(isset($work->end_time)){{ explode(':', explode(',', $work->end_time)[1])[0] . ':' . explode(':', explode(',', $work->end_time)[1])[1] }}@endif</td>
                           <td class="text-center">
                           @if(isset($work->end_time))
                           @php
                              preg_match('/(\d+) hours (\d+) minutes (\d+) seconds/', $work->total_time, $matches);
                              $hours = str_pad($matches[1] ?? 0, 2, '0', STR_PAD_LEFT);
                              $minutes = str_pad($matches[2] ?? 0, 2, '0', STR_PAD_LEFT);
                              $seconds = str_pad($matches[3] ?? 0, 2, '0', STR_PAD_LEFT);
                              echo "$hours:$minutes"; 
                           @endphp 
                           @endif</td>
                        </tr>
                        @endforeach
                        @endif
                        </tbody>
                     </table>

                    
                   <div class="form-group">

                     <div class="col-xs-12">
                        <div class="btn-box">
                           <ul style="margin-bottom: 0;">
                              <li><input class="btn_new_save" type="submit" name="submit" value="Save"></li>
                              <li><a class="btn_new_cancel" href="{{url('broker-agent/agenttask')}}">Cancel</a></li>
                           </ul>
                        </div>
                        
                     </div>

                  </div>

               </form>

          </div>

            </div>

   </div>

                  

            </div>

        







<script>

    

$(document).ready(function()

{

   $('.select2').select2();

   $('#priority').on('change',function() {

         var priority = $(this).val();

         if(priority == 'Important')

         {

            $(this).addClass('bregular');

            $(this).removeClass('burgent');

            $(this).removeClass('bvurgent');

         }

         else if(priority == 'Urgent')

         {

            $(this).removeClass('bregular');

            $(this).addClass('burgent');

            $(this).removeClass('bvurgent');

         }

         else

         {

            $(this).removeClass('bregular');

            $(this).removeClass('burgent');

            $(this).addClass('bvurgent');

         }

        });

		$("#register_form").validate(

		{

				rules: {

					employee: {

							required: true,

						

								},

					// whone: {

					// 		required: true,

						

					// 			},

				// 	othername: {

				// 			required: true,

							

				// 				},

					title: {

							required: true,

						

								},

				    priority: {

							required: true,

						

								},

					duedate: {

							required: true,

						

								}		

							

				},



				messages:{

					employee: {

							required: "Please select an employee",

							//minlength: "Please enter a atleast at 3 characters!"

								},

					// whone: {

					// 		required: "Please select a whom",

					// 		//minlength: "Please enter a atleast at 5 characters!"

					// 			},

				// 	othername: {

				// 			required: "Please enter a contact number ",

				// 			//minlength: "Please enter a atleast at 10 numbers!"

				// 				},

					title: {

							required: "Please enter a subject",

                           // minlength: "Please enter a atleast at 5 characters!"

								},

					priority: {

							required: "Please select a priority",

							//minlength: "Please enter a atleast at 5 characters!"

								},

					duedate: {

							required: "Please select a due date",

							//minlength: "Please enter a atleast at 10 numbers!"

								}

			},

         errorPlacement: function (error, element) {

    		if(element.hasClass('select2') && element.next('.select2-container').length) {

        	error.insertAfter(element.next('.select2-container'));

        } else if (element.parent('.input-group').length) {

            error.insertAfter(element.parent());

        }

        else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {

            error.insertAfter(element.parent().parent());

        }

        else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {

            error.appendTo(element.parent().parent());

        }

        else {

            error.insertAfter(element);

        }

        $(element).parent().parent().find('.Req_S').show();

    }

		});		

});	

</script>

<script>

   $(document).ready(function() {

      $('input').on('keyup',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      

      if(input)

      {

         $(this).parent().parent().find('.Req_S').hide();

      }

      else

      {

         $(this).parent().parent().find('.Req_S').show();

      }

   });

   $('input').on('change',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      

      if(input)

      {

         $(this).parent().parent().find('.Req_S').hide();

      }

      else

      {

         $(this).parent().parent().find('.Req_S').show();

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

         $(this).parent().parent().find('.Req_S').hide();

      }

      else

      {

         $(this).parent().parent().find('.Req_S').show();

      }

   });

  var dateInput = $('input[name="duedate"]'); 

  var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';

  dateInput.datepicker({

   format: 'mm/dd/yyyy',

    container: container,

    todayHighlight: true,

    autoclose: true,

    startDate: truncateDate(new Date())

  });



  $('#duedate').datepicker('setStartDate', truncateDate(new Date())); 

});



function truncateDate(date) {

  return new Date(date.getFullYear(), date.getMonth(), date.getDate());

}

</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
<script>
$(document).ready(function() {
    function updateDropdownColor() {
        var selectedColor = $('#status').find(':selected').css('background-color');
        $('#status').css('background-color', selectedColor);
    }

    // Run the function on page load
    updateDropdownColor();

    // Run the function when dropdown changes
    $('#status').on('change', function() {
        updateDropdownColor();
    });
});

</script>
<script>
    $(document).ready(function() {
    var tvalue = $('#whone').val();

    if (tvalue == 'Insurance Company') {
        $('#insurance_companys').show();
        $('#agent_agencys').hide();
        $('#members').hide();
        $('#client1').hide();
    } else if (tvalue == 'Agent / Agency') { // Fixed typo here
        $('#insurance_companys').hide();
        $('#members').hide();
        $('#agent_agencys').show();
        $('#client1').hide();
    } else if (tvalue == 'Member') {
        $('#insurance_companys').hide();
        $('#agent_agencys').hide();
        $('#members').show();
        $('#client1').hide();
    } else if (tvalue == 'Other') {
        $('#insurance_companys').hide();
        $('#agent_agencys').hide();
        $('#members').hide();
        $('#client1').show();
    } else {
        $('#insurance_companys').hide();
        $('#agent_agencys').hide();
        $('#members').hide();
        $('#client1').hide();
    }

    // Also, listen for changes in the dropdown
    $('#whone').change(function() {
        var tvalue = $(this).val();
        
        if (tvalue == 'Insurance Company') {
            $('#insurance_companys').show();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').hide();
        } else if (tvalue == 'Agent / Agency') { 
            $('#insurance_companys').hide();
            $('#members').hide();
            $('#agent_agencys').show();
            $('#client1').hide();
        } else if (tvalue == 'Member') {
            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#members').show();
            $('#client1').hide();
        } else if (tvalue == 'Other') {
            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').show();
        } else {
            $('#insurance_companys').hide();
            $('#agent_agencys').hide();
            $('#members').hide();
            $('#client1').hide();
        }
    });
});


</script>

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>


$(document).ready(function() {
    // Get the formation date from PHP
    var formationDate = "{{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}";
    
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
         alert("Cannot add before this date: {{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}");
      }
    });
});

//Add 
    document.getElementById('duedate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });

</script>
<script>
   $('#etime').on('input', function () {
        var time = $(this).val().replace(/[^0-9]/g, ''); // Remove non-numeric characters

        if (time.length >= 3) {
            var rawHours = time.slice(0, -2); // Extract first part (hours)
            var rawMinutes = time.slice(-2); // Extract last two digits (minutes)

            var hours = parseInt(rawHours) || 0;
            var minutes = parseInt(rawMinutes) || 0;

            // Convert overflow minutes into hours
            if (minutes >= 60) {
                hours += Math.floor(minutes / 60); // Add extra hours
                minutes = minutes % 60; // Keep remaining minutes
            }

            // Ensure valid ranges
            if (hours > 23) hours = 23; // Max 23 hours
            if (minutes > 59) minutes = 59; // Max 59 minutes

            // Format and set value
            $(this).val(hours.toString().padStart(2, '0') + ':' + minutes.toString().padStart(2, '0'));
        }
    });
</script>    

<style>

    .select2 {width:100% !important;}

    .select2-container .select2-selection--single, textarea#editor1 {

   

   border: 2px solid #29abe2;

}
.select2-container .select2-selection--single{ height:36px;}

</style

@endsection()