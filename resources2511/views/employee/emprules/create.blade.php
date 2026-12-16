@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>

@media (max-width:991px) {
   .form-horizontal .control-label {padding-left: 15px;}
}

.modal-body {
    display: block !important;
}

.main-content {
	padding: 10px 0;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    color: black;
}
div#policyDataTable_filter {
    margin-bottom: 5px;
}
.select2-container--default .select2-selection--single:focus,.select2-container--default.select2-container--open.select2-container--below .select2-selection--single {background: rgb(255, 250, 205) !important;}
div#basicExampleModal3 {
    z-index: 9999;
}

.select2-container--default .select2-selection--single {
	/* background-color: #fff; */
	border: 2px solid #29abe2 !important;
	border-radius: 0;
}
.select2-container .select2-selection--single {
	height: 34px;
}
.select2-container--default .select2-selection--single {
	background-color: #fff;
	border: 2px solid #29abe2 !important;
	border-radius: 0;
}
.select2-container .select2-selection--single {
	box-sizing: border-box;
	cursor: pointer;
	display: block;
	height: 34px !important;
	user-select: none;
	-webkit-user-select: none;
}
.select2-container--default.select2-container--focus .select2-selection--multiple {
	border: 2px solid #29abe2 !important;
	outline: 0;
	border-color: #29abe2 !important;
	border-radius: 0 !important;
}
.select2-container--default.select2-container--focus .select2-selection--multiple {
	border: 2px solid #29abe2;
	outline: 0;
}
.select2-container--default .select2-selection--multiple {
	background-color: white;
	border: 2px solid #29abe2 !important;
	border-radius: 0px;
	cursor: text;
}

.btn-box {
    display: flex
;
    margin-top: 13px;
}

.modal-body {
    padding: 20px;
    background-color: #f9f9f9;
    overflow-y: auto;
    border-radius: 6px;
}

/* Table styling */
table#responsibilityTable {
    width: 100%;
    border-collapse: collapse;
    background-color: #fff;
    font-size: 14px;
    margin-top: 10px;
}

table#responsibilityTable thead {
    background-color: #007bff;
    color: white;
}

table#responsibilityTable th,
table#responsibilityTable td {
    padding: 10px 12px;
    text-align: left;
    vertical-align: middle;
    border: 1px solid #ddd;
}

table#responsibilityTable tbody tr:hover {
    background-color: #f1f1f1;
}

/* Action buttons */
.fa-edit, .fa-trash {
    cursor: pointer;
    padding: 6px;
    border-radius: 4px;
    transition: background-color 0.2s ease;
}

.fa-edit:hover {
    background-color: #28a745;
    color: white;
}

.fa-trash:hover {
    background-color: #dc3545;
    color: white;
}

/* Optional: Align action buttons */
td:last-child {
    display: flex;
    gap: 10px;
    align-items: center;
}

table.dataTable {
    clear: both;
    margin-top: 6px !important;
    margin-bottom: 13px !important;
    max-width: none !important;
    border-collapse: separate !important;
}

.table>tbody>tr>td, .table>tfoot>tr>td {
    line-height: 15px !important;
    height: 32px !important;
    padding: 8px 7px !important;
    vertical-align: inherit;
}

</style>

<!-- MAIN -->
 
<div class="main">
   <!-- MAIN CONTENT -->
   <section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{ url('employee/employeerules') }}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Add Rules / Resposibilty</h3>
            </div>
        </div>
    </section>
   <div class="main-content">
   <div class="container-fluid">
          
          <div class="panel">

              <div class="panel-body">

                  <div class="panel-body-form">

                <div class="col-md-12">

                  <form method="post" action="{{route('employeerules.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">
                  {{csrf_field()}}

                  <div class="form-tab">
                   <label class="control-label col-md-3">Date / Day / Time:</label>
                     <div class="col-lg-8 col-md-9">
                         <div class="row">
                     <div class="col-lg-3 col-md-4">
                        <div class="">
                           <input type="text" name="date" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date">
                        </div>
                     </div>
                      
                     <div class="col-lg-3 col-md-4 col-xs-6">
                        <div class="">
                           <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{date('l')}}">
                        </div>
                     </div>
                     <input type="hidden" name="state" readonly id="state" value="employee"  class="form-control">
                     <div class="col-lg-3 col-md-4 col-xs-6">
                        <div class="">
                           <input type="text" name="time" id="time" class="form-control" value="{{date("H:i a")}}" placeholder="Time">
                        </div>
                     </div>
                     </div></div>
                  </div> 

                  <div class="form-tab{{ $errors->has('type') ? ' has-error' : '' }}">
							<label class="control-label col-md-3">Type :</label>
							<div class="col-md-6">
								<select name="type" type="type" id="type" class="form-control">
                           <option value="">---Select---</option>
                           <option value="Rules">Rules</option>
                           <option value="Resposibilty">Responsibility</option>
                        </select>	
								@if ($errors->has('type'))
										<span class="help-block">
											<strong>{{ $errors->first('type') }}</strong>
										</span>
									@endif							
							</div>
							<div class="col-lg-1 purchase_estimate_date-asterisktype error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
						</div>

                  <div class="form-tab{{ $errors->has('type') ? ' has-error' : '' }}">
							<label class="control-label col-md-3">User Type :</label>
							<div class="col-md-6">
								<select name="usertype" type="type" id="usertype" class="form-control">
								 <option value="">---Select---</option>
								 <!-- <option value="All">DomyInsurance Employee / User</option> -->
								 <option value="DomyInsurance Employee">DomyInsurance Employee</option>
								 <option value="DomyInsurance User">DomyInsurance User</option>
								</select>	
								@if ($errors->has('type'))
										<span class="help-block">
											<strong>{{ $errors->first('type') }}</strong>
										</span>
									@endif							
							</div>
						</div>

                  <div class="form-tab emp hideemp" style="display:none">
							<label class="control-label col-md-3 dis_ee_title">Employee :</label>
							<div class="col-md-6">
								<select name="employee_id" id="employee_id" class="form-control">
                                      <option value="">---Select Employee---</option>
                                      @foreach($employee as $as)
                                          <option value="{{$as->id}}">{{ucfirst($as->fname.' '.$as->mname.' '.$as->lname)}} ({{$as->teams}})</option>
                                      @endforeach
                                </select>	
								@if ($errors->has('type'))
										<span class="help-block">
											<strong>{{ $errors->first('type') }}</strong>
										</span>
									@endif							
							</div>
						</div>	
                  <?php $responsibility_type = DB::table('responsibility_type')->get(); ?>
						
						<div class="form-tab emp" style="display:none">
							<label class="control-label col-md-3">Responsibility Type :</label>
							<div class="col-md-6">
                     <select name="respon_type" id="respon_type" class="form-control select2">
                                <option value="">Select</option>
                                @foreach ($responsibility_type as $type)
                                <option value="{{ $type->type }}" {{ old('respon_type') == $type->type ? 'selected' : '' }} id="pertype_{{$type->id}}" >{{ $type->type }}</option>
                                @endforeach
                                </select>	
							</div>
                     <div class="col-md-2 pm-btn">
                                <a href="#" data-toggle="modal" data-target="#addtype" class="redius" style="margin-right: 15px;"><i class="fa fa-plus"></i></a>
                                <a href="#" data-toggle="modal" data-target="#listtype" class="redius"><i class="fa fa-minus"></i></a>      
                  </div>
						</div>

                  <div class="form-tab times" style="display:none;">
                     <label class="control-label col-md-3">How Many Times ? </label>
                     <div class="col-md-6">
                        <input name="howmany_time" id="howmany_time" class="form-control" type="number" min="1">
                     </div>
                  </div>

                  <div class="form-tab choose_time" style="display:none;">
                     <label class="control-label col-md-3">Choose Time :</label>
                     <div class="col-lg-8 col-md-9" id="timeRows">
                        <!-- Time rows will be appended here -->
                     </div>
                  </div>

						<div class="form-tab choose_day" style="display:none">
							<label class="control-label col-md-3">Choose Day :</label>
							<div class="col-lg-8 col-md-9">
							<div class="row">
							<div class="col-lg-8 col-md-12">
								<div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="choose_day1" value="Monday">
                                    <label class="form-check-label" for="exampleCheck1">Monday</label>
                                 </div>	
                                 	<div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck2" name="choose_day2" value="Tuesday">
                                    <label class="form-check-label" for="exampleCheck2">Tuesday</label>
                                 </div>	
                                 <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck3" name="choose_day3" value="Wednesday">
                                    <label class="form-check-label" for="exampleCheck3">Wednesday</label>
                                 </div>	
                                 	<div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck4" name="choose_day4" value="Thursday">
                                    <label class="form-check-label" for="exampleCheck4">Thursday</label>
                                 </div>	
                                 <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck5" name="choose_day5" value="Friday">
                                    <label class="form-check-label" for="exampleCheck5">Friday</label>
                                 </div>	
                                 	<div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck6" name="choose_day6" value="Saturday">
                                    <label class="form-check-label" for="exampleCheck6">Saturday</label>
                                 </div>	
                                 	<div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck7" name="choose_day7" value="Sunday">
                                    <label class="form-check-label" for="exampleCheck7">Sunday</label>
                                 </div>	
							</div>
							</div>
							</div>
						</div>
						
						<div class="form-tab emp1" style="display:none">
							<label class="control-label col-md-3">Choose Date :</label>
							<div class="col-lg-8 col-md-9">
							<div class="row">
							<div class="col-lg-8 col-md-12">
								<select name="choose_date" id="choose_date" class="form-control">
                           <option value="">Select</option>
                              <?php 
                                 for( $i=1; $i<=31; $i++ )
                                 {?>
                                 <option value="<?php echo $i;?>"><?php echo $i;?></option>
                                 <?php 
                                 }?> 
                        </select>	
                     </div>					
                  </div>					
               </div>
            </div>
            <div class="form-tab {{ $errors->has('typeofservice') ? ' has-error' : '' }}">
            <label class="control-label col-md-3">Type of Service :</label>
                     <div class="col-lg-8 col-md-9">
							<div class="row">
							<div class="col-lg-9 col-md-12">
                        <select name="typeofservice" type="text" id="typeofservice" class="form-control">
                           <option value="">Type of Service</option>
                          @foreach($typeofser as $typeofser1)
                          <option value="{{$typeofser1->id}}" {{ old('typeofservice') == $typeofser1->id ? 'selected' : '' }}>{{$typeofser1->typeofservice}}</option>
                          @endforeach
                        </select>
                        @if ($errors->has('typeofservice'))
                        <span class="help-block">
                        <strong>{{ $errors->first('typeofservice') }}</strong>
                        </span>
                        @endif
                     </div>
                      </div>
                      </div>
                     </div>

                  <div class="form-tab{{ $errors->has('title') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3">Title :</label>
                     <div class="col-md-6">
                        <input name="title" type="text" id="title" class="form-control">

                        @if ($errors->has('title'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('title') }}</strong>
                              </span>
                           @endif                     
                     </div>
                     <div class="col-lg-1 purchase_estimate_date-asterisktitle error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                  </div>   

                  <div class="form-tab">
                     <label class="control-label col-md-3 dis_type_title">Rules :</label>

                     <div class="col-md-6">
                     
                          <textarea id="editor1" name="rules" rows="8" cols="65"></textarea>  
                     </div>
                     
                  </div>

                  <script>
                    CKEDITOR.replace('editor1');
                </script>

                  <div class="form-tab resp1" style="display:none;">
							<label class="control-label col-md-3">How To Do :</label>
							<div class="col-md-6">
								<select name="howtodo_id" id="howtodo_id" class="form-control">
                        <option value="">Select</option>
                        @foreach($howtodos as $howtodo)
                        <option value="{{$howtodo->id}}">{{$howtodo->subject}}</option>
                        @endforeach</select>	
							</div>
							</div>

                            <div class="card-footer">
                     <div class="row">

                        <div class="col-xs-12">
                            <div class="btn-box">
                                <ul>
                                    <li><input class="btn_new_save" type="submit" name="submit" value="save"></li>
                                    <button type="button" class="btn_new_cancel btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </ul>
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
</div>

<div class="modal fade" id="addtype" tabindex="-1" role="dialog" aria-labelledby="addtype" aria-hidden="true">
    <div class="modal-dialog" role="document" style="">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title" id="addmonthdpayment">Responsibility Type</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="post" id="type_ajax" >

                {{ csrf_field() }}
                <div class="modal-content">
                
                  <div class="col-xs-12">
                      <input type="text"  name="type" id="resptype" class="form-control"
                          placeholder="Responsibility Type" style="text-align: left;margin-left: 2px;margin-top: 7px;">
                  </div>               
                
                </div>
                <div class="modal-footer">
                  <div class="col-xs-12">
                    <div class="btn-box">
                      <ul>
                        <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>
                        <button type="button" class="btn_new_cancel btn btn-secondary" data-dismiss="modal">Cancel</button>
                      </ul>
                    </div>
                  </div>
                </div>
            </form>
        </div>
    </div>
</div>

@php
$responsibility_type =  DB::table('responsibility_type')->get();
@endphp
<div class="modal fade" id="listtype" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h4
            class="modal-title" id="exampleModalLabel" style="display: inline">Responsibility Type</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <!-- <div class="modal-body">
            <ul class="curency"  id="servs1111" style="padding: 0;">
            @foreach($responsibility_type as $type)
            
            <li id="per_{{$type->id}}" style="display: flex;justify-content: space-between;align-items: center;">
              {{$type->type}}
                <div class="per_right">
                    
                  
                  <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123" class="basicExampleModal2_update123" data-id='{{$type->id}}' data-periodname='{{$type->type}}'>
                    <span><i class="fa fa-edit button_white_color" style="font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                  </a>
                  <a  class="delete2" data-id="{{$type->id}}" style="margin-right: 5px;">
                    <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                  </a>
                </div>    
                
            </li>

            @endforeach
            </ul>
        </div> -->
        <div class="modal-body">
            <div id="servs1111">
            <table id="responsibilityTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Responsibility Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($responsibility_type as $type)
                        <tr id="per_{{$type->id}}">
                            <td>{{ $type->type }}</td>
                            <td>
                                <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123"
                                class="basicExampleModal2_update123"
                                data-id="{{ $type->id }}"
                                data-periodname="{{ $type->type }}">
                                    <i class="fa fa-edit button_white_color" style="font-size: 15px !important;"></i>
                                </a>
                                <a class="delete2" data-id="{{ $type->id }}" style="margin-left: 10px;">
                                    <i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important; font-size: 15px !important;"></i>
                                </a>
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

<!-- <div class="modal fade" id="basicExampleModal2_update123" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document" style="width: 100%;max-width:600px;">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Responsibility Type</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_type">
            {{csrf_field()}}
            <div class="modal-content">
               <input type="hidden" id="update_typeid" name="update_typeid"  class="form-control" value="" />
               <input type="text" id="update_types" name="update_types"  class="form-control" />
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
</div> -->

<div class="modal fade" id="basicExampleModal2_update123" tabindex="-1" role="dialog" aria-labelledby="addtype" aria-hidden="true">
    <div class="modal-dialog" role="document" style="">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title" id="exampleModalLabel">Responsibility Type</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="post" id="update_type">
            {{csrf_field()}}
            <div class="modal-content">
               <input type="hidden" id="update_typeid" name="update_typeid"  class="form-control" value="" />
               <input type="text" id="update_types" name="update_types"  class="form-control" />
            </div>
            <div class="modal-footer justify-content-center" style="margin-left: 156px;">
                <div class="btn-box" style="display: flex; gap: 15px;">
                    <button type="button" id="" class="addopt2_update btn_new_save btn-primary1" style="min-width: 90px;">Save</button>
                    <button type="button" class="btn_new_cancel" data-dismiss="modal" style="min-width: 90px;">Cancel</button>
                </div>
                </div>
         </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
       $('#type').on('change', function(){
         if($('#type').val()=='Resposibilty')
         {
             $('.emp').show();
             $('.resp1').show();
             
         }
         else
         {
             $('.resp1').hide();
             
            $('.emp').hide();  
         }
         
       });
    });
</script>
<script>
    $(document).ready(function(){
        $('#type').on('change', function()
        {
            //    alert();
            var id = $(this).val(); 
            //  alert(id);
            var label = id === "Rules" ? "Rules :" : "Resposibilty :";
                        $(".dis_type_title").text(label);
        });
    });

    $(document).ready(function(){
            //    alert();
            var id = $('#type').val(); 
            //  alert(id);
            var label = id === "Rules" ? "Rules :" : "Resposibilty :";
                        $(".dis_type_title").text(label);
    });
    $(document).ready(function(){
        $('#usertype').on('change', function()
   {
   var id = $(this).val(); 
 //  alert(id);
 var label = id === "DomyInsurance Employee" ? "Employee :" : "User :";
                $(".dis_ee_title").text(label);
   $.get('{!!URL::to('eempgetusertyp')!!}?id='+id, function(data)
   { 
   if(data == "")
   {
   
   }
   else
   {
   
   }
   $('#employee_id').empty();
   $('.hideemp').hide();
   $('#employee_id').append('<option value="">---Select---</option>');
   $.each(data, function(index, subcatobj)
   {
       if(subcatobj.teams)
       {
           var team='('+subcatobj.teams+')';
       }
       else
       {
           var team='';
       }
   $('.hideemp').show();
   $('#employee_id').append('<option value="'+subcatobj.id+'">'+subcatobj.fname+' '+subcatobj.lname+'  '+team+'</option>');
   })
   });
   });
   
       $('#respon_type').on('change', function(){
         if($('#respon_type').val()=='Weekly')
         {
             $('.choose_day').show();
             $('.emp1').hide();
         }
         else if($('#respon_type').val()=='Monthly')
         {
             
             $('.emp1').show();
             $('.choose_day').hide();
         }
         else if($('#respon_type').val()=='Quarterly')
         {
             
             $('.emp1').show();
             $('.choose_day').hide();
         }
         else
         {
             $('.emp1').hide();
            $('.choose_day').hide();  
         }
         
       });
    });    

   $('#title').keyup(function(e) {
      $('.purchase_estimate_date-asterisktitle').hide();
   }); 

   $('#type').change(function(e) {
      $('.purchase_estimate_date-asterisktype').hide();
   }); 

   $('#respon_type').on('change', function(){
         if($('#respon_type').val() == 'Daily'){
        $('.times').show();

    // Handle input change
    $('#howmany_time').on('input', function() {
        var times = $(this).val(); // Get the value entered
        var timeRowsContainer = $('#timeRows'); // The container for time rows

        // Clear previous rows
        timeRowsContainer.empty();

        // If input is greater than 0, show the "Choose Time" section
         if (times > 0) {
            $('.choose_time').show();
            for (var i = 0; i < times; i++) {
                var rowHtml = `
                    <div class="row time-row">
                        <div class="col-lg-3 col-md-10">
                            <select name="choose_time[]" class="form-control">
                                <option value="">Select</option>
                                <option value="12:00">12:00</option>
                                <option value="12:30">12:30</option>
                                <option value="01:00">01:00</option>
                                <option value="01:30">01:30</option>
                                <option value="02:00">02:00</option>
                                <option value="02:30">02:30</option>
                                <option value="03:00">03:00</option>
                                <option value="03:30">03:30</option>
                                <option value="04:00">04:00</option>
                                <option value="04:30">04:30</option>
                                <option value="05:00">05:00</option>
                                <option value="05:30">05:30</option>
                                <option value="06:00">06:00</option>
                                <option value="06:30">06:30</option>
                                <option value="07:00">07:00</option>
                                <option value="07:30">07:30</option>
                                <option value="08:00">08:00</option>
                                <option value="08:30">08:30</option>
                                <option value="09:00">09:00</option>
                                <option value="09:30">09:30</option>
                                <option value="10:00">10:00</option>
                                <option value="10:30">10:30</option>
                                <option value="11:00">11:00</option>
                                <option value="11:30">11:30</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-10">
                            <select name="choose_ampm[]" class="form-control">
                                <option value="">Select</option>
                                <option value="AM">AM</option>
                                <option value="PM">PM</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-10">
                            <select name="choose_sec[]" class="form-control">
                                <option value="">Select</option>
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="15">15</option>
                                <option value="20">20</option>
                                <option value="25">25</option>
                                <option value="30">30</option>
                                <option value="35">35</option>
                                <option value="40">40</option>
                                <option value="45">45</option>
                                <option value="50">50</option>
                                <option value="55">55</option>
                                <option value="60">60</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-10">
                            <label>Minutes</label>
                        </div>
                    </div>&nbsp`;
                     
                timeRowsContainer.append(rowHtml); // Add the row to the container
            }
        } else {
            $('.choose_time').hide(); // Hide if input is 0 or empty
        }
    });
         }
         else {
            // Hide 'howmany_time' and reset 'choose_time' when 'Daily' is not selected
            $('.times').hide();
            $('.choose_time').hide();
            $('#howmany_time').val(''); // Optionally reset the value of the input
            $('#timeRows').empty(); // Clear any time rows
        }
});



$(document).ready(function () {
    $('#addtype').on('hidden.bs.modal', function (e) {
        console.log('Modal hidden event triggered');
    });
    
    $('#type_ajax').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally
        
        var resptype = $('#resptype').val();
        
        if(resptype != "")
        {
        $.ajax({
            type: 'POST',
            url: '{{ route('emprtype.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                    alert('Successfully added!');
                    
                    // Append the new option to the select box
                    $('#respon_type').append('<option value="' + resptype + '" id="pertype_' + data.id + '">' + resptype + '</option>');
                    
                    // Optionally, you can clear the input field
                    $('#resptype').val('');

                    $('#addtype').modal('hide');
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


$(document).ready(function () {
    $('.addopt2_update').click(function () {
    
        var update_typeid = $('#update_typeid').val();
        var update_types = $('#update_types').val();

        $.ajax({
            type: 'POST',
            url: '{{ route('emprtype-update') }}',
            data: {
                '_token': $('input[name=_token]').val(),
                'update_typeid': update_typeid,
                'update_types': update_types
            },
            success: function (data) {
                if (data.status === 'success') {
                    alert('Title updated successfully!');
                        $("#servs1111").load(" #servs1111 > *");
                        $('#pertype_' + update_typeid).text(update_types);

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

    $('#update_typeid').val(id);
    $('#update_types').val(period);
});



$(document).ready(function () {
    $(document).on('click', '.delete2', function (e) {
        e.preventDefault();
        var Id = $(this).data('id');
        
        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('emprtype.delete') }}',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id': Id
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#pertype_' + Id).remove(); // Remove the list item from the DOM
                        $("#servs1111").load(" #servs1111 > *");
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
});

</script>

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
   $(document).ready(function() {
    $('.select2').select2();
});
</script>
<script>
    $(document).ready(function() {
        $('#responsibilityTable').DataTable({
            "paging": true,
            "pageLength": 10,
            "lengthChange": false,
            "searching": true,
            "ordering": false,
            "info": true,
        });
    });
</script>


@endsection()

