@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<!-- MAIN -->

<style>

.modal-body {
    display: block !important;
}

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

.modal-body {
    padding: 20px;
    background-color: #f9f9f9;
    overflow-y: auto;
    border-radius: 6px;
}

.btn-box > ul {
    display: flex
;
    justify-content: center;
    align-items: center;
    list-style: none;
    padding: 2px;
    margin: 2px;
    column-gap: 15px;
    width: 72%;
}

   .pad {padding: 0px !important;  }

   @media (max-width:991px) {
      .form-horizontal .control-label {padding-left: 15px;}
   }
   .main-content {
      padding: 10px 0;
   }

   .table-bordered, .table-bordered > tbody > tr > td, .table-bordered > tbody > tr > th, .table-bordered > tfoot > tr > td, .table-bordered > tfoot > tr > th, .table-bordered > thead > tr > td, .table-bordered > thead > tr > th {
    border: 0px solid #000080;
    text-align: left;
    color: #222;
}

.table>tbody>tr>td, .table>tfoot>tr>td {
    line-height: 15px !important;
    height: 32px !important;
    padding: 8px 7px !important;
    vertical-align: inherit;
}

</style>

<div class="main">

   <!-- MAIN CONTENT -->

   <section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{ url('employee/employeerules') }}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Edit Rules / Resposibilty</h3>
            </div>
        </div>
    </section>

   <div class="main-content">

   <div class="container-fluid">
          
          <div class="panel">

              <div class="panel-body">

                  <div class="panel-body-form">

                <div class="col-md-12">
                  <form method="post" action="{{route('employeerules.update',$homecontent->id)}}" class="form-horizontal" id="homecontent" name="homecontent" enctype="multipart/form-data">

                     {{csrf_field()}}{{method_field('PATCH')}}

                     <div class="form-tab">

								<label class="control-label col-md-3">Date / Day / Time:</label>

								<div class="col-lg-8 col-md-9">

									<div class="row">

										<div class="col-lg-3 col-md-4">

											<div class="">

												<input type="text" name="date" id="date" class="form-control" value="{!!$homecontent->date!!}" placeholder="Date" <?php if($homecontent->status=='2'){echo "readonly";} ?>>

											</div>

										</div>

										<div class="col-lg-3 col-md-4 col-xs-6">

											<div class="">

												<input type="text" name="day" id="day" class="form-control" placeholder="Day"  value="{!!$homecontent->day!!}" <?php if($homecontent->status=='2'){echo "readonly";} ?>>

											</div>

										</div>

										<input type="hidden" name="state" readonly id="state" value="employee"  class="form-control">

										<div class="col-lg-3 col-md-4 col-xs-6">

											<div class="">

												<input type="text" name="time" id="time" class="form-control"  value="{!!$homecontent->time!!}" placeholder="Time" <?php if($homecontent->status=='2'){echo "readonly";} ?>>

											</div>

										</div>

									</div></div>

								</div>

                           <div class="form-tab{{ $errors->has('type') ? ' has-error' : '' }}">

									      <label class="control-label col-md-3">Type :</label>

										<div class="col-md-6">

												<?php if($homecontent->status=='2'){ ?>

													<input type="hidden" name="text" id="text" class="form-control"  value="{!!$homecontent->type!!}"  <?php if($homecontent->status=='2'){echo "readonly";} ?>>

												<?php } ?>

													<select name="type" type="text" id="type" class="form-control"  <?php if($homecontent->status=='2'){echo "readonly style='pointer-events: none;'";} ?>>

													<option value="">---Select---</option>

													<option value="Rules" @if($homecontent->type=='Rules') selected @endif>Rules</option>

													<option value="Resposibilty" @if($homecontent->type=='Resposibilty') selected @endif>Responsibility</option>

												</select>							

												@if ($errors->has('type'))

												<span class="help-block">

													<strong>{{ $errors->first('type') }}</strong>

												</span>

												@endif

										</div>

								   </div>	

                           <div class="form-tab">

									<label class="control-label col-md-3">User Type :</label>

											<div class="col-md-6">

												<?php if($homecontent->status=='2'){ ?>

													<input type="hidden" name="usertype"  class="form-control"  value="{!!$homecontent->usertype!!}"  <?php if($homecontent->status=='2'){echo "readonly";} ?>>

												<?php } ?>

												<select name="usertype" type="text" id="usertype" class="form-control" <?php if($homecontent->status=='2'){echo "readonly style='pointer-events: none;'";} ?>>

													<option value="">---Select---</option>

													<option value="DomyInsurance Employee" @if($homecontent->usertype=='DomyInsurance Employee') selected @endif>DomyInsurance Employee</option>

													<option value="DomyInsurance User" @if($homecontent->usertype=='DomyInsurance User') selected @endif>DomyInsurance User</option>

												</select>	

											</div>

								</div>

								<div class="form-tab{{ $errors->has('type') ? ' has-error' : '' }} emp" @if($homecontent->type=='Resposibilty') @else style="display:none" @endif >

									<label class="control-label col-md-3"><?php if($homecontent->usertype=='DomyInsurance Employee'){?>Employee <?}else{?> User <?}?> :</label>

											<div class="col-md-6">

												<?php if($homecontent->status=='2'){ ?>

													<input type="hidden" name="employee_id" id="employee_id" class="form-control"  value="{!!$homecontent->employee_id!!}"  <?php if($homecontent->status=='2'){echo "readonly";} ?>>

												<?php } ?>

													<select name="employee_id" id="employee_id" class="form-control" <?php if($homecontent->status=='2'){echo "readonly style='pointer-events: none;'";} ?>>

													<option value="">---Select Employee---</option>

													@foreach($employee as $as)

													<option value="{{$as->id}}" @if($homecontent->employee_id==$as->id) selected @endif>{{ucfirst($as->fname.' '.$as->mname.' '.$as->lname)}} ({{$as->teams}})</option>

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

                        <div class="form-tab emp" @if($homecontent->type=='Resposibilty') @else style="display:none" @endif>

									<label class="control-label col-md-3">Responsibility Type :</label>
									
											<div class="col-md-6">

												<?php if($homecontent->status=='2'){ ?>

													<input type="hidden" name="respon_type"  class="form-control"  value="{!!$homecontent->respon_type!!}"  <?php if($homecontent->status=='2'){echo "readonly";} ?>>

												<?php } ?>

												<select name="respon_type" id="respon_type" class="form-control" <?php if($homecontent->status=='2'){echo "readonly style='pointer-events: none;'";} ?>>

													<option value="">Select</option>
													@foreach ($responsibility_type as $type)
													<option value="{{ $type->type }}" @if($homecontent->respon_type==$type->type) selected @endif id="pertype_{{$type->id}}" >{{ $type->type }}</option>
													@endforeach
													
												

												</select>		
									</div>
                                           <div class="col-md-2 pm-btn">
												<a href="#" data-toggle="modal" data-target="#addtype" class="redius" style="margin-right: 15px;"><i class="fa fa-plus"></i></a>
												<a href="#" data-toggle="modal" data-target="#listtype" class="redius"><i class="fa fa-minus"></i></a>      
											</div>

								</div>
 
								@if($homecontent->howmany_time !='')
								<div class="form-tab choose_time" style="display:none;">
									<label class="control-label col-md-3">Choose Time :</label>
									<div class="col-lg-8 col-md-9" id="timeRows">
										<!-- Time rows will be dynamically added here -->
									</div>
								</div>
								@endif
								
								

                        <div class="form-tab choose_day"  @if($homecontent->respon_type=='Weekly')  @else style="display:none" @endif >

									<label class="control-label col-md-3">Choose Day :</label>
									
											<div class="col-md-6">

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck1" @if($homecontent->choose_day1=='Monday') checked @endif name="choose_day1" value="Monday">

													<label class="form-check-label" for="exampleCheck1">Monday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck2" name="choose_day2" value="Tuesday" @if($homecontent->choose_day2=='Tuesday') checked @endif>

													<label class="form-check-label" for="exampleCheck2">Tuesday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck3" name="choose_day3" value="Wednesday" @if($homecontent->choose_day3=='Wednesday') checked @endif>

													<label class="form-check-label" for="exampleCheck3">Wednesday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck4" name="choose_day4" value="Thursday" @if($homecontent->choose_day4=='Thursday') checked @endif>

													<label class="form-check-label" for="exampleCheck4">Thursday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck5" name="choose_day5" value="Friday" @if($homecontent->choose_day5=='Friday') checked @endif>

													<label class="form-check-label" for="exampleCheck5">Friday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck6" name="choose_day6" value="Saturday" @if($homecontent->choose_day6=='Saturday') checked @endif>

													<label class="form-check-label" for="exampleCheck6">Saturday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck7" name="choose_day7" value="Sunday" @if($homecontent->choose_day7=='Sunday') checked @endif>

													<label class="form-check-label" for="exampleCheck7">Sunday</label>

												</div>					
									</div>

								</div>



								<div class="form-tab emp1" @if(!empty($homecontent->choose_date)) @else style="display:none" @endif>

									<label class="control-label col-md-3">Choose Date :</label>
								
											<div class="col-md-6">

												<select name="choose_date" id="choose_date" class="form-control">

													<option value="">Select</option>

													<?php 

													for( $i=1; $i<=31; $i++ )

														{?>

															<option value="<?php echo $i;?>" @if($homecontent->choose_date==$i) selected @endif><?php echo $i;?></option>

															<?php 

														}?>                     

													</select>	
										</div>

									</div>


                           <div class="form-tab {{ $errors->has('typeofservice') ? ' has-error' : '' }}">
                                 <label class="control-label col-md-3">Type of Service :</label>
                                 <div class="col-md-6">

                                    <?php if($homecontent->status=='2'){ ?>

                                    <input type="hidden" name="typeofservice"  class="form-control"  value="{!!$homecontent->typeofservice!!}"  <?php if($homecontent->status=='2'){echo "readonly";} ?>>

                                    <?php } ?>

                                    <select name="typeofservice" type="text" id="typeofservice" class="form-control" <?php if($homecontent->status=='2'){echo "readonly style='pointer-events: none;'";} ?>>

                                       <option value="">Type of Service</option>

                                       @foreach($typeofser as $typeofser1)

                                       <option value="{{$typeofser1->id}}" @if($typeofser1->id==$homecontent->typeofservice) selected @endif>{{$typeofser1->typeofservice}}</option>

                                       @endforeach

                                    </select>

                                    @if ($errors->has('typeofservice'))

                                    <span class="help-block">

                                       <strong>{{ $errors->first('typeofservice') }}</strong>

                                    </span>

                                    @endif

                                    </div>
                                    
                     </div>

                    <div class="form-tab{{ $errors->has('title') ? ' has-error' : '' }}">

                        <label class="control-label col-md-3">Title :</label>

                        <div class="col-md-6">

                           <input name="title" type="text" id="title" value="{!!$homecontent->title!!}" class="form-control"<?php if($homecontent->status=='2'){echo "readonly style='pointer-events: none;'";} ?>>

                           @if ($errors->has('title'))

                           <span class="help-block">

                              <strong>{{ $errors->first('title') }}</strong>

                           </span>

                           @endif

                        </div>

                    </div>

                    
                    <div class="form-group{{ $errors->has('rules') ? ' has-error' : '' }} dis_show_title" @if($homecontent->respon_type=='General') style="display:none" @else style="display:block" @endif>

                        <label class="control-label col-md-3 dis_type_title">Rules :</label>


                                <div class=" col-md-6">

                                <textarea id="editor1" name="rules" rows="10" cols="65">{!!$homecontent->rules!!}</textarea>

                                </div>

                                @if ($errors->has('rules'))

                                <span class="help-block">

                                <strong>{{ $errors->first('rules') }}</strong>

                                </span>

                                @endif
                    </div>

                        <script>
                            CKEDITOR.replace('editor1');
                        </script>

                    <div class="form-tab{{ $errors->has('howtodo_id') ? ' has-error' : '' }}">

                        <label class="control-label col-md-3">How To Do :</label>

                        <div class="col-md-6">

                        <select name="howtodo_id" id="howtodo_id" class="form-control">

                        <option value="">Select</option>

                        @foreach($howtodos as $howtodo)

                        <option value="{{$howtodo->id}}" @if($homecontent->howtodo_id ==$howtodo->id) selected @endif>{{$howtodo->subject}}</option>

                        @endforeach
                        </select>	

                           @if ($errors->has('title'))

                           <span class="help-block">

                              <strong>{{ $errors->first('title') }}</strong>

                           </span>

                           @endif

                        </div>

                     </div>

         <?php $general_step = DB::table('general_step')->where('resp_id',$homecontent->id)->get(); ?>

      <!-- <div class="table-responsive">
         <table class="table" id="tablelic" style="width:930px;margin-left:532px;">
            <thead>
               <tr style="background:#00a0e3;color:#222 !important;border-bottom:1px solid #222 !important;border-top:1px solid #222 !important;">
               <th style="border-bottom:1px solid #222 !important;width: 10px;" scope="col">No</th>
               <th style="border-bottom:1px solid #222 !important;width: 10px;" scope="col">General Step</th>
               <th style="border-bottom:1px solid #222 !important;width: 10px;" scope="col">Action</th>
               </tr>
            </thead>
            <tbody>
               <?php $i = 0;
               ?>
               @foreach($general_step as $step)
               <tr data-id="{{ $step->id }}" style="background:#f5f5f5 !important;border:1px solid !important;">
               <td style="border:1px solid;">{{ $loop->iteration }}</td>
               <td style="border:1px solid;">{{strip_tags($step->description)}}</td>
               <td style="border:1px solid;"><a  class="deletestep" data-id="{{$step->id}}" style="margin-right: 5px;">
                     <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                  </a>
               </td>
               </tr>
               @endforeach
               <?php $i++; ?>
            </tbody>

         </table>
      </div>
   </div> -->


                     <!-- <div class="form-group">

                     <label class="control-label col-md-3">How To Do :</label>
                  
                           <div class="col-md-6">

                              <select name="howtodo_id" id="howtodo_id" class="form-control">

                                 <option value="">Select</option>

                                 @foreach($howtodos as $howtodo)

                                 <option value="{{$howtodo->id}}" @if($homecontent->howtodo_id ==$howtodo->id) selected @endif>{{$howtodo->subject}}</option>

                              @endforeach</select>	

                           </div>
                        
                     </div> -->

                     <div class="card-footer">

                        <div class="row">


                           <div class="col-md-8 col-md-offset-3">
                              <div class="btn-box">
                                 <ul>
                                    <li><button type="submit" class=" primary1 btn-primary1 btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>
                                    <li><a class="btn_new_cancel" href="{{url('employee/employeerules')}}" style="padding:-1px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> </li>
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

<div class="modal fade" id="general_step" tabindex="-1" role="dialog" aria-labelledby="general_step" aria-hidden="true">
    <div class="modal-dialog" role="document" style="">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title" id="general_step">General Step</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="post" id="accounttype_ajax" >

                {{ csrf_field() }}
                <div class="modal-body" style="display: flex;">
                
                  <div class="col-xs-12">
                      <textarea type="text"  name="name" id="name" class="form-control"
                          placeholder="General Step"  style="text-align: left;margin-left: 2px;"></textarea>
					  <input type="hidden"  name="respid" value="{{$homecontent->id}}">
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





<script>

$(document).ready(function(){

//    alert();
var id = $('#type').val(); 
//  alert(id);
var label = id === "Rules" ? "Rules :" : "Resposibilty :";
            $(".dis_type_title").text(label);
});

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



$(document).ready(function(){
   var id = $('#usertype').val();
   var sel_id = '{{ $homecontent->employee_id }}';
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
if(subcatobj.id == sel_id){
   var selected = 'selected';
}else{
   var selected = '';
}
$('#employee_id').append('<option value="'+subcatobj.id+'" '+selected+'>'+subcatobj.fname+' '+subcatobj.lname+'  '+team+'</option>');
})
});


   $('#usertype').on('change', function()
{
//    alert();
var id = $(this).val(); 
//  alert(id);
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
});
   $(document).ready(function() {

      $('#type').on('change', function() {

         if ($('#type').val() == 'Resposibilty')

         {

            $('.emp').show();

         } else

         {

            $('.emp').hide();

         }



      });

   });

   $(document).ready(function(){

$('#respon_type').on('change', function(){

   if($('#respon_type').val()=='Weekly')
   {
      $('.choose_day').show();
          $('.times').hide();
      $('.emp1').hide();
      $('.choose_time').hide();
      $('.input_fields_wrap_notes2').hide();
      $('.dis_show_title').show();

   }

   else if($('#respon_type').val()=='Monthly')
   {
      $('.emp1').show();
          $('.times').hide();
      $('.choose_day').hide();
      $('.choose_time').hide();
      $('.input_fields_wrap_notes2').hide();
      $('.dis_show_title').show();
   }

   else if($('#respon_type').val()=='Quarterly')
   {
      $('.emp1').show();
          $('.times').hide();
      $('.choose_day').hide();
      $('.choose_time').hide();
      $('.input_fields_wrap_notes2').hide();
      $('.dis_show_title').show();

   }else if($('#respon_type').val()=='Daily')
   {
      $('.emp1').hide();
      $('.choose_day').hide();
      $('.times').show();
      $('.choose_time').show();
      $('.input_fields_wrap_notes2').hide();
      $('.dis_show_title').show();
   }else if($('#respon_type').val()=='General'){
       $('.emp1').hide();
          $('.times').hide();
      $('.choose_day').hide();
      $('.choose_time').hide();
      $('.input_fields_wrap_notes2').show();
      $('.dis_show_title').hide();
   }else 
   {
      $('.emp1').hide();
      $('.choose_day').hide();  
      $('.times').hide();
      $('.choose_time').hide();
      $('.input_fields_wrap_notes2').hide();
      $('.dis_show_title').show();
   }

});

});

</script>

<script>
$(document).ready(function() {
    // Get the existing values for choose_time, choose_ampm, and choose_sec
    var existingChooseTime = "{!! $homecontent->choose_time !!}".split(",");
    var existingChooseampm = "{!! $homecontent->choose_ampm !!}".split(",");
    var existingChooseSec = "{!! $homecontent->choose_sec !!}".split(",");

    // Function to render the time rows
    function renderTimeRows(timesCount) {
        let timeRows = $('#timeRows');  // The div where time rows will be appended
        timeRows.empty(); // Clear existing time rows before adding new ones

        for (let i = 0; i < timesCount; i++) {
            var rowHtml = `
            <div class="row time-row">
                <div class="col-lg-2 col-md-10">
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
                <div class="col-lg-2 col-md-10">
                    <select name="choose_ampm[]" class="form-control">
                        <option value="">Select</option>
                        <option value="AM">AM</option>
                        <option value="PM">PM</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-10">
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
            </div>&nbsp;
            `;

            // Append the new time row to the timeRows div
            timeRows.append(rowHtml);

            // Set prefilled values for choose_time[], choose_ampm[], and choose_sec[]
            if (existingChooseTime[i]) {
                $('select[name="choose_time[]"]').last().val(existingChooseTime[i]);
            }
            if (existingChooseampm[i]) {
                $('select[name="choose_ampm[]"]').last().val(existingChooseampm[i]);
            }
            if (existingChooseSec[i]) {
                $('select[name="choose_sec[]"]').last().val(existingChooseSec[i]);
            }
        }
    }

    // Initial setup: show/hide the choose_time section based on howmany_time value
    var howManyTimes = parseInt($('#howmany_time').val()) || 0;
    if (howManyTimes > 0) {
        $('.choose_time').show();
        renderTimeRows(howManyTimes); // Render initial time rows
    } else {
        $('.choose_time').hide(); // Hide if count is 0 or empty
    }

    // Handle input change in howmany_time
    $('#howmany_time').on('input', function() {
        var timesCount = parseInt($(this).val()) || 0; // Get the value entered and ensure it's a number

        if (timesCount > 0) {
            $('.choose_time').show(); // Show the time section if more than 0
            renderTimeRows(timesCount); // Update the time rows with the new count
        } else {
            $('.choose_time').hide(); // Hide the time section if 0 or empty
            $('#timeRows').empty(); // Clear the rows
        }
    });
});

$(document).ready(function () {
    $('#general_step').on('hidden.bs.modal', function (e) {
        console.log('Modal hidden event triggered');
    });
    
    $('#accounttype_ajax').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally
        
        var name = $('#name').val();
        
        if(name != "")
        {
        $.ajax({
            type: 'POST',
            url: '{{ route('empgeneral.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                    alert('Successfully added!');
                    
                    
                    // Optionally, you can clear the input field
                    $('#name').val('');

                    $('#general_step').modal('hide');
                     var newRow = `
                            <tr data-id="${data.id}" style="background:#f5f5f5 !important;border:1px solid !important;">
                                <td style="border:1px solid;">${$('#tablelic tr').length + 0}</td>
                                <td style="border:1px solid;">${name}</td>
								<td style="border:1px solid;"><a  class="deletestep" data-id="${data.id}" style="margin-right: 5px;">
										<span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
									</a></td>
                            </tr>
                        `;
                         $('#tablelic tbody').append(newRow);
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
    $(document).on('click', '.deletestep', function (e) {
        e.preventDefault();
        var Id = $(this).data('id');
        
        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('empgeneral.delete') }}',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id': Id
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
						$(`#tablelic tr[data-id="${Id}"]`).remove();
						// Recalculate row numbers
						$('#tablelic tbody tr').each(function (index) {
							$(this).find('td:first').text(index + 1);
						});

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