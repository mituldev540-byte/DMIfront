@extends('employee.employeelayouts.app'):

@section('main-content')

<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" rel="stylesheet">

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>

<style>

.nav-tabs>li{

    width:25% !important;

    text-align:center !important;

}

.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {

    background-color: #075387;

    color: #fff;

}

        .help-block strong {

            color: #bd2626;

        }



        .help-block {

            color: #bd2626;

        }



        .nav-tabs.nav-justified>li {

            display: inline-block;

            width: 20%;

        }

        .nav-justified{

            display: flex;

            justify-content: space-between;

            flex-wrap: wrap;

        }

        .form-tab label{

            padding: 0px 0px !important;

        }

        .input-symbol-percent {

            position: relative;

        }

        .input-symbol-percent input {

            padding-left:15px !important;

        }

        .input-symbol-percent:after {

            position: absolute;

            top: 3px;

            content:"$";

            left: 5px;

            font-size: 19px;

        }

       

        .nav-tabs.nav-justified > .active > a, .nav-tabs.nav-justified > .active > a:hover, .nav-tabs.nav-justified > .active > a:focus {

    color: #FFF;

    border: 2px solid #29abe2;

}

    </style>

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

</style>

<div class="main">

<div class="main-content">

            <div class="container-fluid">

                <div class="panel">

                    <div class="panel-heading">

                        <h3 class="panel-title text-center">Edit Appointment</h3>

                    </div>

                    <div class="panel-body">  

    <section class="content">

        <div class="row">

            <div class="responsibility">

                <div class="box box-success">

                    <div class="col-md-12">

                        <div class="panel with-nav-tabs panel-primary">

                            

                            <div class="panel-body">

                                <div class="tab-content" style="font-size:14px">

                                    <div class="tab-pane fade in active" id="tab1primary">



                                         <form method="post" action="{{route('appointment.update',$appoinment->id)}}" class="form-horizontal" id="appoinment_form">

                                          {{csrf_field()}}{{method_field('PATCH')}}

                                        

                                        <div class="form-group">

                                            <label class="control-label col-lg-2 col-md-3 p_cmn_991" style="padding-right:0px;">Regarding  :</label>

                                            <div class="col-lg-7 col-md-9">

                                                <div class="">

                                                    <select name="regarding" id="regarding" class="form-control fsc-input">
                                                        <option value="">---Select---</option>
                                                        @foreach($service as $cat)
                                                        <option value="{{$cat->id}}" <?php if($cat->id==$appoinment->regarding){?> Selected <?}?>>{{$cat->service_name}}</option>
                                                        @endforeach
                                                       
                                                    </select>

                                                    <input type="hidden" value="{{$appoinment->regard_short}}" id="regarding_shortname" name="regarding_shortname"/>

                                                </div>



                                            </div>

                                             

                                        </div>



                                        <!-- Type of Appo Start -->

                                         <div class="form-group">

                                            <label class="control-label col-lg-2 col-md-3 p_cmn_991" style="padding-right:0px;">Type of Appt :</label>

                                            <div class="col-lg-4 col-md-6">

                                                <div class="">

                                                     <select name="type_of_meeting" id="type_of_meeting" class="form-control fsc-input type_of_meeting">

                                                    <option value="">---Select---</option>

                                                        @php $i=0; @endphp

                                                        @foreach($work_type as $type)

                                                            @if ($type->worktype != 'Work')

                                                            @php $i++; @endphp

                                                                <option value="{{$type->worktype}}" <?php if($type->worktype==$appoinment->type_of_meeting){?> Selected <?}?>>{{$type->worktype}}</option>

                                                            @endif

                                                        @endforeach

                                                </select>

                                                  </div>

                                            </div>

                                           </div>

                                        <!-- Type of Appo End -->

                                        <div class="form-group">

                                            <label class="control-label col-lg-2 col-md-3 p_cmn_991" style="padding-right:0px;">Appointment With :</label>

                                            <div class="col-lg-4 col-md-9">

                                                <select  class="form-control fsc-input wizard-required" name="employee" id="employee" >

                                                    <option>Select</option>

                                                    <?php if(count($work_type_emp)>0){?>

                                                        <?php foreach($work_type_emp as $row){?>

                                                            <option value="<?=$row->id?>" <?php if($row->id==$appoinment->employee){?> Selected <?}?>> <?= $row->fname?> <?= $row->mname?> <?= $row->lname?></option>

                                                            <?}?>

                                                        <?}?>

                                                </select>

                                            </div>

                                            <label class="control-label col-lg-1 col-md-3 p_cmn_991 m_top_1200" style="padding-right:0px;">Name :</label>

                                            <div class="col-lg-2 col-md-9 m_top_1200">

                                                <div class="">

                                                    <select name="client_type" id="client_type" class="form-control fsc-input">

                                                        <option value="">---Select---</option>

                                                        <option value="insurance_company" <?php if($appoinment->client_type=="insurance_company"){?> Selected <?}?> >Insurance Company</option>

                                                        <option value="agent_broker" <?php if($appoinment->client_type=="agent_broker"){?> Selected <?}?> >Agent / Broker</option>

                                                        <option value="member" <?php if($appoinment->client_type=="member"){?> Selected <?}?>>Member</option>

                                                    </select>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="insurance_company form-group{{ $errors->has('type') ? ' has-error' : '' }}" @if($appoinment->client_type=="insurance_company") style="display:block;" @else style="display:none" @endif>

                                         

                                         <label class="control-label col-lg-2 col-md-3  p_cmn_991" style="padding-right:0px;">Insurance Company :</label>

                                         <div class="col-lg-7 col-md-9">

                                            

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

                                      

                                         <label class="control-label col-lg-2 col-md-3  p_cmn_991" style="padding-right:0px;">Agent / Broker :</label>

                                         <div class="col-lg-7 col-md-9">

                                            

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

                                      

                                         <label class="control-label col-lg-2 col-md-3  p_cmn_991" style="padding-right:0px;">Member :</label>

                                         <div class="col-lg-7 col-md-9">

                                            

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



                                        <div class="form-group ">

                                            <div class="col-md-12"> 

                                                <div class="row">

                                                    <label class="control-label col-lg-2 col-md-3 col-xs-12 p_cmn_991" style="padding-right:0px;">Appointment Date :</label>

                                                    <div class="col-lg-2 col-md-5 col-xs-6">

                                                        <input type="text" id="startdate2" name="date" value="<?=  date("m/d/Y", strtotime($appoinment->startdate))?>" class="form-control " required autocomplete="off"/>

                                                      </div>

                                                  </div>

                                            </div>

                                        </div>

                                        <div class="form-group {{ $errors->has('branchtype') ? ' has-error' : '' }}">

                                            <div class="col-md-12 dis_appo_time">

                                                <div class="row">

                                                    <label class="control-label col-lg-2 col-md-3 col-xs-12 left_991 p_cmn_991" style="padding-right:0px;">Appointment Time (EST) :</label>

                                                    <div class=" col-xs-6" id="ptime">

                                                        <input type="time" name="time" value="{{date('H:i',strtotime($appoinment->starttime))}}" class="timepicker form-control fsc-input">

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                        

                                        <div class="form-group">

                                            <label class="control-label col-lg-2 col-md-3 p_cmn_991" style="padding-right:0px;">Participant :</label>

                                            <div class="col-lg-7 col-md-9">

                                                <select name="participants[]" id="participant" class="form-control fsc-input" multiple>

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

                                            <label class="control-label col-lg-2 col-md-3 p_cmn_991" style="padding-right:0px;">Priority :</label>

                                            <div class="col-lg-7 col-md-9">

                                                <select name="priority" id="priority" class="form-control">

                                                    <option value="">Select</option>

                                                    <option value="Time Sensitive" <?php if($appoinment->priority=="Time Sensitive"){?> Selected <?}?>>Time Sensitive</option>

                                                    <option value="Urgent" <?php if($appoinment->priority=="Urgent"){?> Selected <?}?> >Urgent</option>

                                                    <option value="Regular" <?php if($appoinment->priority=="Regular"){?> Selected <?}?> >Regular</option>

                                                   

                                                </select>

                                            </div>

                                        </div>

                                        

                                         <div class="form-group">

                                            <label class="control-label col-lg-2 col-md-3 p_cmn_991" style="padding-right:0px;">Details :</label>

                                            <div class="col-lg-7 col-md-9">

                                                <textarea class="form-control" name='details'>{{$appoinment->details}}</textarea>

                                            </div>

                                        </div>

                                        

                                            <div class="card-footer">

                                            <div class="row">

                                                <label class="control-label col-lg-2 col-md-3"> </label>

                                                <div class="col-md-2">

                                                    <input class=" icon-btn btn_new_save" type="submit" name="submit" value="Update" style="padding:0px !important; width:78px !important; height:26px !important;margin-left: 90px;">



                                                </div>

                                                   <div class="col-lg-3 col-xl-3 col-xs-6 col-sm-6" style="width:155px"> <a class="btn_new_cancel" href="{{url('employee/appointment?tab=list')}}">Cancel</a> </div>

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

</div>

</div>

</div>

<div>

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

          $('#employee,#regarding,#client_type,#clientname,#participant,#work_type_id,#insurance_company,#agent_broker,#customer').select2();

         $('#employee,#regarding,#client_type,#clientname,#insurance_company,#agent_broker,#customer').on('select2:opening select2:closing', function( event ) {

         var $searchfield = $(this).parent().find('.select2-search__field');

         $searchfield.prop('disabled', true);

         });

    </script>





    <script>

         $('#regarding').on('change',function(){

        var id = $(this).find(':selected').text();

        $('#regarding_shortname').val(id);

    });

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

        }else if(id=='agent_broker'){

            $('.agent_brokers').show();

            $('.insurance_company').hide();

            $('.members').hide();

        }else if(id="member"){

            $('.members').show();

            $('.insurance_company').hide();

            $('.agent_brokers').hide();

        }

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

            url: '{!!URL::to('/getavailabletime')!!}',

            data : {'work_type':work,'employee':emp,'date':date},

            dataType : 'json',

            success: function (response) {

                $('#ptime').html(response.total_minute);

               

               

            }

        });

    });



// $('#phone').mask('(999) 999-9999');

        $("#startdate2").datepicker({

            beforeShowDay: function(date) {

                var day = date.getDay();

                return [(day != 0 && day != 6),  ''];

            },

            dateFormat: 'M-dd-yy',

            minDate:0

        });

        

         $("#phone_no").mask("(999) 999-9999");

         /* Preferred time (EST)*/

</script>







<!-- New Code implement by Siddharth  End -->

@endsection