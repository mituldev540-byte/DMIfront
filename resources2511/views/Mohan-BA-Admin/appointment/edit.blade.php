@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
    .form-check{width: 50%;float: left;}
    #photo{
        display:none;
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
.select2-container {
	width: 100% !important;
}
    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 2px solid #29abe2;
        border-radius: 0px;
    }
    .select2-container .select2-selection--single {
        box-sizing: border-box;
        cursor: pointer;
        display: block;
        height: 35px;
        user-select: none;
        -webkit-user-select: none;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple, .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 2px solid #29abe2 !important;
        border-radius: 0;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple, .select2-container--default .select2-search--dropdown .select2-search__field {
        border-color: #29abe2 !important;
    }
    .select2-container--default .select2-selection--multiple {
        background-color: white;
        border: 2px solid #29abe2;
        border-radius: 0;
        cursor: text;
    }
    @media (min-width: 1300px) {
        #reminder_component > .col-lg-3.col-md-3, .form-group.participant-box > .col-lg-3.col-md-3 {
            max-width: 16.66666667%;
        }
        }
        @media (max-width: 991px) {
  .form-horizontal .control-label {
    padding-top: 7px;
    margin-bottom: 0;
    text-align: left;
  }


}

#notification, #reminder{

position: relative;
    top: 4px;
}

@media (max-width:1629px){
    .maincheck{
display: flex;
}
#notification, #reminder{
width: 13px;
height: 15px;
position: relative;
    top: 4px;
}
.checktext{
font-size: 15px !important;
 white-space: nowrap;
}

.responsivel{
    display: flex;
    flex-direction: column;
}
.responsivediv{
       width: 48%;
}
}
</style>
<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" rel="stylesheet">
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>

<div class="responsibility-8" style="clear:both;">
    <!-- Content Header (Page header) -->

    <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/adminappointment/create?tab=list')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Appointment</h3>
      </div>
   </div>
    </section>

    <section class="content">
        <div class="main-content">
            <div class="container-fluid">
                <div class="panel">
                    <div class="panel-body">
                        <div class="panel-body-form with-nav-tabs panel-primary">
                            
                            <div class="">
                                <div class="" style="font-size:14px">
                                    <div class="tab-pane fade in active" id="tab1primary">

                                         <form method="post" action="{{route('adminappointment.update',$appoinment->id)}}" class="form-horizontal" id="appoinment_form">
                                          {{csrf_field()}}{{method_field('PATCH')}}
                                        
                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3 p_cmn_991" style="padding-right:0px;">Regarding  :</label>
                                            <div class="col-lg-5 col-md-7">
                                                <div class="">

                                           
                                                     <select name="regarding" id="regarding" class="form-control fsc-input select2">
                                                        <option value="">---Select---</option>
                                                        @foreach($service as $cat)
                                                        <option value="{{$cat->id}}" <?php if($cat->id==$appoinment->regarding){?> Selected <?}?>>{{$cat->service_name}}</option>
                                                        @endforeach
                                                       
                                                    </select>
                                                    <input type="hidden" value="{{$appoinment->regard_short}}" id="regarding_shortname" name="regarding_shortname"/>
                                                </div>

                                            </div>
                                             
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Sub :</label>
                                            <div class="col-lg-5 col-md-7">
                                                <div class="">
                                                    <select name="subType" id="subType" class="form-control fsc-input select2" placeholder="---Select---">
                                                        <option value="">---Select---</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Type of Appo Start -->
                                         <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3 p_cmn_991" style="padding-right:0px;">Type of Appt :</label>
                                            <div class="col-lg-5 col-md-7">
                                                <div class="">
                                                     <select name="type_of_meeting" id="type_of_meeting" class="form-control fsc-input type_of_meeting select2">
                                                    <option value="">---Select---</option>
                                                    @php $i=0;
                                                        @endphp

                                                        @foreach($work_type as $type)

                                                            @if ($type->worktype != 'Work')

                                                            @php $i++; @endphp

                                                                <option value="{{$type->id}}" <?php if($type->id==$appoinment->type_of_meeting){?> Selected <?}?>>{{$type->worktype}}</option>

                                                            @endif

                                                        @endforeach
                                                </select>
                                                  </div>
                                            </div>
                                           </div>
                                        <!-- Type of Appo End -->
                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3 p_cmn_991" style="padding-right:0px;">Appointment With :</label>
                                            <div class="col-lg-5 col-md-7">
                                                <select  class="form-control fsc-input wizard-required select2" name="employee" id="employee" >
                                                <option>Select</option>
                                                    <?php foreach($work_type_emp as $row){?>
                                                        <option value="<?=$row->id?>" <?php if($row->id==$appoinment->employee){?> Selected <?}?>> <?= $row->fname?> <?= $row->mname?> <?= $row->lname?></option>
                                                        <?}?>
                                                        
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3 p_cmn_991 m_top_1200" style="padding-right:0px;">Name :</label>
                                            <div class="col-lg-5 col-md-7 m_top_1200">
                                                <div class="">
                                                    <select name="client_type" id="client_type" class="form-control fsc-input select2">
                                                        <option value="">---Select---</option>
                                                        <option value="insurance_company" <?php if($appoinment->client_type=="insurance_company"){?> Selected <?}?> >Insurance Company</option>
                                                        <option value="agent_broker" <?php if($appoinment->client_type=="agent_broker"){?> Selected <?}?> >Agent / Broker</option>
                                                        <option value="member" <?php if($appoinment->client_type=="member"){?> Selected <?}?>>Member</option>
                                                        <option value="others" <?php if($appoinment->client_type=="others"){?> Selected <?}?> >Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="insurance_company form-group{{ $errors->has('type') ? ' has-error' : '' }}" @if($appoinment->client_type=="insurance_company") style="display:block;" @else style="display:none" @endif>
                                         
                                         <label class="control-label col-lg-4 col-md-3  p_cmn_991" style="padding-right:0px;">Insurance Company :</label>
                                         <div class="col-lg-5 col-md-7">
                                            
                                             <div class="">
                                                 <select name="insurance_company" id="insurance_company" class="form-control select2" style="width:100%">
                                                     <option value="">---Select---</option>
                                                     @foreach($insurance_company as $insurance)
                                                     <option value="{{$insurance->insuranceid}}" @if($insurance->insuranceid == $appoinment->client_id) selected @endif>{{$insurance->insuranceid}} - {{$insurance->company_name}}</option>
                                                     @endforeach
                                                 </select>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="agent_brokers form-group{{ $errors->has('type') ? ' has-error' : '' }}" @if($appoinment->client_type=="agent_broker") style="display:block;" @else style="display:none" @endif>
                                      
                                         <label class="control-label col-lg-4 col-md-3  p_cmn_991" style="padding-right:0px;">Agent / Broker :</label>
                                         <div class="col-lg-5 col-md-7">
                                            
                                             <div class="">
                                                 <select name="agent_broker" id="agent_broker" class="form-control select2" style="width:100%">
                                                     <option value="">---Select---</option>
                                                     @foreach($agent_brokers as $agent)
                                                     <option value="{{$agent->agent_id}}" @if($agent->agent_id == $appoinment->client_id) selected @endif>{{$agent->agent_id}} - {{$agent->fname}} {{$agent->mname}} {{$agent->lname}}</option>
                                                     @endforeach
                                                 </select>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="members form-group{{ $errors->has('type') ? ' has-error' : '' }}" @if($appoinment->client_type=="member") style="display:block;" @else style="display:none" @endif>
                                      
                                         <label class="control-label col-lg-4 col-md-3  p_cmn_991" style="padding-right:0px;">Member :</label>
                                         <div class="col-lg-5 col-md-7">
                                            
                                             <div class="">
                                                 <select name="customer" id="customer" class="form-control select2" style="width:100%">
                                                     <option value="">---Select---</option>
                                                     @foreach($members as $member)
                                                     <option value="{{$member->filename}}" @if($member->filename == $appoinment->client_id) selected @endif>{{$member->filename}} - {{$member->fname}} {{$member->lname}}</option>
                                                     @endforeach
                                                 </select>
                                             </div>
                                         </div>
                                     </div>

                                        <div class="dis_other_information" @if($appoinment->client_type=="others") style="display:block;" @else style="display:none" @endif>

                                             <div class="form-group">

                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;"> Name :</label>

                                            <div class="col-lg-5 col-md-7">

                                                <input type="text" class="form-control wizard-required" id="other_details" name="other_details" placeholder="Enter Other Details" value="{{$appoinment->other_details}}">

                                            </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;"> Email :</label>
                                                <div class="col-lg-5 col-md-7">
                                                    <input type="text" class="form-control wizard-required" id="other_details" name="other_details_email" placeholder="Enter Other Email" value="{{$appoinment->other_details_email}}">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="form-group ">
                                            <div class="col-md-12"> 
                                                <div class="row">
                                                    <label class="control-label col-lg-4 col-md-3 col-xs-12 p_cmn_991" style="padding-right:0px;">Appointment Date :</label>
                                                    <div class="col-lg-5 col-md-7">
                                                    
                                                    <input type="text" id="startdate2" name="date" value="<?=  date("m/d/Y", strtotime($appoinment->startdate))?>" class="form-control opendate" required autocomplete="off"/>
                                                      </div>
                                                  </div>
                                            </div>
                                        </div>

                                        <div class="form-group">                                                   
                                                <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;"> Phone :</label>
                                                <div class="col-lg-2 col-md-3 col-xs-4">
                                                    <input type="text" class="form-control wizard-required" id="phone_noother" name="other_details_phone" placeholder="Enter Other Phone" value="{{$appoinment->other_details_phone}}">
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-xs-4">
                                                    <select name="other_details_select"
                                                        id="phone_noother"
                                                        class="form-control fsc-input"
                                                        style="height:-1% !important">
                                                        <option value="">Select</option>
                                                        <option value="Mobile" <?php if($appoinment->other_details_select=="Mobile"){?> Selected <?}?>>Mobile
                                                        </option>
                                                        <option value="Home" <?php if($appoinment->other_details_select=="Home"){?> Selected <?}?>>Home</option>
                                                        <option value="Work" <?php if($appoinment->other_details_select=="Work"){?> Selected <?}?>>Work</option>
                                                        <option value="Office" <?php if($appoinment->other_details_select=="Office"){?> Selected <?}?>>Office
                                                        </option>
                                                        <option value="Other" <?php if($appoinment->other_details_select=="Other"){?> Selected <?}?>>Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-2 col-md-2  col-xs-4">
                                                    <input type="text"
                                                        class="form-control wizard-required"
                                                        id="phone_noother"
                                                        name="other_details_ext" maxlength="6"
                                                        value="{{$appoinment->other_details_ext}}" placeholder="Ext">
                                                </div>

                                            </div>

                                        <div class="form-group {{ $errors->has('branchtype') ? ' has-error' : '' }}">
                                            <div class="col-md-12 dis_appo_time">
                                                <div class="row">
                                                    <label class="control-label col-lg-4 col-md-3 col-xs-12 left_991 p_cmn_991" style="padding-right:0px;">Appointment Time (EST) :</label>
                                                    <div class=" col-lg-5 col-md-7" id="ptime">
                                                        <div class="col-md-5 p-0">
                                                            <select name="time" id="select_startTime" class="form-control" style="margin-left:-14px\">
                                                                <option value="{{date('H:i',strtotime($appoinment->starttime))}}">{{date('H:i',strtotime($appoinment->starttime))}}</option>
                                                            </select>
                                                        </div>
                                                    
                                                        <div class="col-md-2 p-0 text-center">To</div>
                                                        <div class="col-md-5 p-0">
                                                            <select name="next_time" id="select_nextTime" class="form-control">
                                                                <option value="{{date('H:i',strtotime($appoinment->endtime))}}">{{date('H:i',strtotime($appoinment->endtime))}}</option>
                                                            </select>
                                                        </div>    
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                
                                        
                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3 p_cmn_991" style="padding-right:0px;">Participant :</label>
                                            <div class="col-lg-5 col-md-7">
                                                <select name="participants[]" id="participant" class="form-control fsc-input select2" multiple>
                                                    <option value="">Select</option>
                                                    <?php $participant= explode(',', $appoinment->participant);?>

                                                    @foreach($employee as $emp)
                                                        <?php if( count($participant)>0){

                                                             if(in_array($emp->employee_id,$participant)){
                                                        $selected="selected";
                                                    }else{
                                                        $selected='';
                                                    }
                                                  }else{
                                                    $selected='';
                                                  }
                                                        ?>

                                                        <option value="{{$emp->employee_id}}" <?=$selected?>>{{$emp->fname.' '.$emp->mname.' '.$emp->lname }} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3 p_cmn_991" style="padding-right:0px;">Priority :</label>
                                            <div class="col-lg-5 col-md-7">
                                                <select name="priority" id="priority" class="form-control">
                                                    <option value="">Select</option>
                                                    <option value="Time Sensitive" <?php if($appoinment->priority=="Time Sensitive"){?> Selected <?}?>>Time Sensitive</option>
                                                    <option value="Urgent" <?php if($appoinment->priority=="Urgent"){?> Selected <?}?> >Urgent</option>
                                                    <option value="Regular" <?php if($appoinment->priority=="Regular"){?> Selected <?}?> >Regular</option>
                                                   
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group">

                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Details :</label>

                                            <div class="col-lg-5 col-md-7">

                                                <textarea class="form-control" name='details'>{{$appoinment->details}}</textarea>

                                            </div>

                                        </div>
                                        
                                        @php
                                                $isNotificationOn = (isset($appoinment->notification) && $appoinment->notification == 1);
                                            @endphp
                                                
                                                <div class="form-group remind-box">
                                                    <div class=" col-lg-4 col-md-3"></div>
                                                    <div class="col-lg-5 col-md-8">
                                                        <div class="row responsivel">
                                                            <div class="col-lg-8 col-md-8 col-xs-12 maincheck">
                                                               <input type="checkbox" name="notification" id="notification" {{ $isNotificationOn ? 'checked' : ''}}>
                                                                <label class="control-label p_cmn_991 checktext"  for="notification">Participant Will Be Receive Notification</label>
                                                            </div>
                                                              <div class="col-lg-4  col-md-4 col-xs-5 responsivediv">
                                                              <select name="notificationreceive" id="alertOn" class="form-control">
                                                                <option value="">Select</option>
                                                                <option value="15" {{$appoinment->notificationreceive == 15 ? 'selected' : ''}}>15 Min</option>
                                                                <option value="30" {{$appoinment->notificationreceive == 30 ? 'selected' : ''}}>30 Min</option>
                                                                <option value="60" {{$appoinment->notificationreceive == 60 ? 'selected' : ''}}>60 Min (1 Hour)</option>
                                                                <option value="120" {{$appoinment->notificationreceive == 120 ? 'selected' : ''}}>120 Min (2 Hour)</option>
                                                            </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <div class="form-group d-none remind-box" id="reminder_component" style="display: {{ $isNotificationOn ? 'block' : 'none' }}">
                                                    <div class=" col-lg-4 col-md-3"></div>
                                                    <div class="col-lg-5 col-md-8">
                                                        <div class="row responsivel">
                                                            <div class="col-lg-8 col-md-8 col-xs-12 maincheck">
                                                                <input type="checkbox" name="reminder" id="reminder" {{(isset($appoinment->reminder) && $appoinment->reminder == 1) ? 'checked' : ''}}>
                                                                <label class="control-label p_cmn_991 checktext"  for="reminder">Client Will Be Receive Reminder</label>
                                                            </div>
                                                            <div class="col-lg-4  col-md-4 col-xs-5 responsivediv">
                                                                <select name="alertOn" id="alertOn" class="form-control">
                                                                    <option value="1" {{$appoinment->alertOn == 1 ? 'selected' : ''}}>One day before</option>
                                                                    <option value="2" {{$appoinment->alertOn == 2 ? 'selected' : ''}}>Two days before</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <hr class="dashbrd">


                                                <div class="form-group">

                                                    <label class="control-label col-lg-4 col-md-3">Appointment Attend :</label>

                                                    <div class="col-lg-2 col-md-9">

                                                        <select name="appointment_attend" id="appointment_attend" class="form-control">

                                                            <option value="">Select</option>

                                                            <option value="Yes" @if($appoinment->appointment_attend == "Yes") {{'selected'}} @endif>Yes</option>

                                                            <option value="No" @if($appoinment->appointment_attend == "No") {{'selected'}} @endif>No</option>

                                                        </select>

                                                    </div>

                                                </div>

                                                <div class="form-tab-button">
                                                    <div class="btn-box">
                                                        <ul>
                                                            <li>
                                                                <input class="btn_new_save" type="submit" name="submit" value="Save"></li>
                                                            <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/adminappointment/create?tab=list')}}">Cancel</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                    </form>
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
<!-- <script type="text/javascript">
        $("#starttime").timepicker({
            use24hours: true
        });
        $("#endtime").timepicker({
            use24hours: true
        });
    </script> -->
    <script>
        var $start = $(".input-daterange").find('#startdate');
        var $end = $(".input-daterange").find('#enddate');
        $(".input-daterange").datepicker({
            orientation: "bottom left",
            autoclose: true,
            start: '+1d',
        });
        $end.on('show', function(e) {
            var date = $start.datepicker('getDate');
            date = moment(date).add(1, 'year').toDate();
            $end.datepicker('setEndDate', date);
        });
    </script>
    <script>
        //   $('#employee,#regarding,#client_type,#clientname,#participant,#work_type_id,#insurance_company,#agent_broker,#customer').select2();
        //  $('#employee,#regarding,#client_type,#clientname,#insurance_company,#agent_broker,#customer').on('select2:opening select2:closing', function( event ) {
        //  var $searchfield = $(this).parent().find('.select2-search__field');
        //  $searchfield.prop('disabled', true);
        //  });
    </script>

    <script>
        $(document).ready(function() {

            $('#_enddate').hide();
            var work_type = $('#work_type_id').find(':selected').val();

            if (work_type == 'W') {
                $('#_enddate').show();
            } else {
                $('#_enddate').hide();
            }

            $('#work_type_id').on('change', function() {
                var id = $(this).find(':selected').text();
                $('#work_type').val(id);
                if (id == "Work") {
                    $('#_enddate').show();
                } else {
                    $('#_enddate').hide();
                }
            });



            /* Client Type onload Start*/
            var id = $('#client_type').val();
        var work = $('#type_of_meeting').val();
        var emp = $('#employee').val();
        var date = "{{$appoinment->startdate}}";
        var starttime = "{{$appoinment->starttime}}";
        var appo_id = "{{$appoinment->id}}";
            /* Client Type onload End*/


            
            

        $(document).on('change','#client_type', function()
	{
		var id = $(this).val();
		if(id=='insurance_company'){
            $('.insurance_company').show();
            $('.agent_brokers').hide();
            $('.members').hide();
            $('.dis_other_information').hide();
        }else if(id=='agent_broker'){
            $('.agent_brokers').show();
            $('.insurance_company').hide();
            $('.members').hide();
            $('.dis_other_information').hide();
        }else if(id=="member"){
            $('.members').show();
            $('.insurance_company').hide();
            $('.agent_brokers').hide();
            $('.dis_other_information').hide();
        }else if (id=="others") {

            $('.dis_other_information').show();

            $('.members').hide();

            $('.insurance_company').hide();

            $('.agent_brokers').hide(); 
            }
                });

            $(document).on('click', '#sendmail', function() {
                var email = $('#email').val();
                var id = "<?=$appoinment->id?>";
                //  alert(id);
                $.get('{!!URL::to('Mohan-BA-Admin/send_appointment_mail')!!}?email='+ email+'&id='+id, function(data) {
                  
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('change', '#clientname', function() {
                var id = $(this).val();
                //alert(id);
                $.get('{!!URL::to(' / clientid ')!!}?id=' + id, function(data) {
                    $('#clientno').empty();
                    $('.client1').hide();
                    //$('#clientno').append('<option value="">---Select Client---</option>');
                    $.each(data, function(index, subcatobj) {
                        $('.client1').show();
                        $('#clientno').val(subcatobj.business_no);
                    })
                });
            });
        });
    </script>
    <script type="text/javascript">

  

 
    </script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qtip2/3.0.3/jquery.qtip.min.js"></script>
   


<!-- New Code implement by Siddharth  Start -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.min.js" integrity="sha512-d4KkQohk+HswGs6A1d6Gak6Bb9rMWtxjOa0IiY49Q3TeFd5xAzjWXDCBW9RS7m86FQ4RzM2BdHmdJnnKRYknxw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">

<script type="text/javascript">
    /* get Employee List Start */
       $(document).on('change','.type_of_meeting', function(){
        var work = $('#type_of_meeting').val();
        $.ajax({
            type: 'GET',
            url: '{!!URL::to('/getworktypeemp')!!}',
            data: {
               work_type:work,
            },
            dataType : 'json',
            success: function (response) {
                if(response.work_type_emp != ''){
                    $('#employee').html(response.work_type_emp);
                }
            }
        });
    });

/* get Employee List End*/

/* Preferred time (EST) */


$(document).on('change','#startdate2',function(){
        $('.dis_appo_time').show();
        var work = $('#type_of_meeting').val();
        var emp = $('#employee').val();
        var date = $(this).val();
        $.ajax({
            type: 'GET',
            url: '{!!URL::to('Ganesh-Admin/getavailabletime')!!}',
            data : {'work_type':work,'employee':emp,'date':date},
            dataType : 'json',
            success: function (response) {
                $('#ptime').html('');
                $('#ptime').html(response.total_minute);
               
               
            }
        });
    });

// $('#phone').mask('(999) 999-9999');
       $(document).ready(function() {
        $("#startdate2").datepicker({
            beforeShowDay: function(date) {
            var day = date.getDay();
            return [(day != 0 && day != 6),  ''];
            },
            dateFormat: 'mm/dd/yy', 
            minDate:0
        });
    });
        
         $("#phone_no").mask("(999) 999-9999");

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
    document.getElementById('startdate2').addEventListener('input', function (e) {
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
<script type="text/javascript">    
      $('input#notification').on('change', (event) => {
            const divInstence = $('#reminder_component')
            event.target.checked ? divInstence.show() : divInstence.hide();
        })
    $("#starttime").timepicker({

        use24hours: true

    });

    $("#endtime").timepicker({

        use24hours: true

    });

</script>

<script>

$('#regarding').on('change',function(){

var id = $(this).find(':selected').text();

$('#regarding_shortname').val(id);

});
      $('#regarding').on('change', getSubTypes);

//getSubServices
function getSubTypes() {
    $('#subType').html('<option value="">---Select---</option>')
    const id = $('#regarding').val();
    
    if(!id){
        return false;
    }
    
    var _token = $('input[name="_token"]').val();
        $.ajax({
            url: "{{ route('getSubServices') }}",
            method: "POST",
            data: {
                id,
                _token: _token
            },
            success: function(data) {
            let optionsList = '<option value="">---Select---</option>'

            if(data && data.length > 0){
                    const selected = '{{$appoinment->sub_type}}';
                    data.forEach((item) => optionsList += `<option value="${item.id}" ${selected == item.id ? 'selected' : ''}>${item.servicename}</option>`)
            }

            $('#subType').html(optionsList)
            }
        });
}

getSubTypes();
</script>

@endsection