@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
.has-error .form-control { border-color: #fb3b37; }
.has-error .help-block { color: #fb3b37; }
#additional_attach, #additional_attach_1, #additional_attach_2 { width: 100%; }
.btn.btn-danger.pull-right { margin-right: 0; }
.share_tabs_main { margin-bottom: 10px; }
.addMore {margin-right: 0;}
.input_fields_wrap_1 .remove { display: none; }
.input_fields_wrap .ad { display: none; }
.input_fields_wrap_1 .ad { display: block; }
.btn { margin-right: 4px; }
li { list-style: none; }
</style>
 <section class="content-header">
     <div class="col-md-12">
                    <div class="row">
                      <div class="col-md-4">
                        <div class="new_company_name">
                          <p> <lable> EE ID :</lable> {{$emp->employee_id}} </p>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="new_company_name">
                          <p> <lable> Name :</lable> {{$emp->fname}} {{$emp->lname}} </p> 
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="new_company_name">
                          <p>  <lable> Type :</lable> {{$emp->type}} </p>
                        </div>
                      </div>
                    </div>
                  </div>
    
    </section>
		<div class="content">
         <!-- MAIN CONTENT -->
         <div class="">
            
               <div class="panel">
                 

                 
                  
                   <div class="panel-body">
                        @if (session()->has('success'))
                                 <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                                 @endif
                                 @if ( session()->has('error') )
                                 <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                                 @endif  
                    <div id="exTab2" class="tab-form">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#1" data-toggle="tab">General Info</a></li>
                            <li><a href="#2" data-toggle="tab" >Hiring Info</a></li>
                            <li><a href="#3" data-toggle="tab">Pay Info</a></li>
                            <li><a href="#4" data-toggle="tab">Personal Info</a></li>
                            <li><a href="#5" data-toggle="tab">Security Info</a></li>
                            <li><a href="#6" data-toggle="tab">User Rights</a></li>
                            <li><a href="#7" data-toggle="tab">Responsibility</a></li>
                            <li><a href="#8" data-toggle="tab">Rule</a></li>
                        </ul>



                     <div class="tab-content">
                        <form method="post" class="" id="" action="{{route('employee.update',$emp->id)}}" enctype="multipart/form-data">
                           {{csrf_field()}} {{method_field('PATCH')}} 
                           
                           <div class="tab-pane active" id="1">
                               <div class="form-tab-title">
                                            <h4>General Information</h4>
                                        </div>
                              <div class="form-tab {{ $errors->has('employee_id') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Employee ID : </label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                             <input class="form-control" name="employee_id" id="employee_id" type="text" value="{{$emp->employee_id}}" readonly="">
                                             @if ($errors->has('employee_id'))
                                            <span class="help-block">
                                            <strong>{{ $errors->first('employee_id') }}</strong>
                                            </span>
                                            @endif
                                       </div>
                                    </div>
                                    @if($emp->status=='0')
                                      <input name="password1" value="<?php echo mt_rand();?>" class="form-control" id="password1" readonly="" type="hidden">
                                    @endif
                                 </div>
                              </div>

                            <div class="form-tab">
                              <label class="col-md-3">Status : </label>
                               <div class="col-md-7">
                                 <div class="row">
                                   <div class="col-md-4">
                                     <select name="status" id="status" class="form-control">          
                                     <option value="0" @if($emp->status=='0') selected @endif>Inactive</option>  
                                     <option value="1" @if($emp->status=='1') selected @endif>Active</option>   
                                     </select>
                                   </div>
                                 </div>
                               </div>
                            </div>

                               @if($emp->type=='Employee') 
                              <!--<div class="form-tab {{ $errors->has('employee_id') ? ' has-error' : '' }}" id="div2" >
                                 <label class="col-md-3">User ID :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" placeholder="User ID" id="employee_id" value="{{$emp->employee_id}}" name="employee_id">
                                          <div id="email_status"></div>
                                          @if ($errors->has('employee_id'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('employee_id') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              @endif @if($emp->type=='User')
                              <div class="form-tab {{ $errors->has('employee_id') ? ' has-error' : '' }}" id="div1">
                                 <label class="col-md-3">Employee ID :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" placeholder="Employee ID" id="employee_id"  value="{{$emp->employee_id}}"  name="employee_id">
                                          <div id="email_status"></div>
                                          @if ($errors->has('employee_id'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('employee_id') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>-->
                               @endif

                            <!--  <div class="form-tab">
                                 <label class="col-md-3">Name :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4 {{ $errors->has('fname') ? ' has-error' : '' }}">
                                          <input type="text" name="fname" value="{{$emp->fname}}" class="form-control" placeholder="First Name">
                                          @if ($errors->has('fname'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('fname') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4 {{ $errors->has('mname') ? ' has-error' : '' }}">
                                          <input type="text" name="mname" class="form-control"  value="{{$emp->mname}}" placeholder="Middle">
                                          @if ($errors->has('mname'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('mname') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4 {{ $errors->has('lname') ? ' has-error' : '' }}">
                                          <input type="text" name="lname" class="form-control"  value="{{$emp->lname}}" placeholder="Last Name">
                                          @if ($errors->has('lname'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('lname') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>-->
                              
                              <div class="form-tab {{ $errors->has('address1') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Address 1 :</label>
                                 <div class="col-md-7">
                                    <textarea class="form-control" rows="1" id="address1" name="address1" placeholder="Address 1">{{$emp->address1}}</textarea>
                                       @if ($errors->has('address1'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('address1') }}</strong>
                                       </span>
                                       @endif
                                 </div>
                              </div>
                              
                              <div class="form-tab">
                                 <label class="col-md-3">Address 2 :</label>
                                 <div class="col-md-7">
                                    <textarea class="form-control" rows="1" id="address2" name="address2" placeholder="Address 2">{{$emp->address2}} </textarea>
                                       @if ($errors->has('address2'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('address2') }}</strong>
                                       </span>
                                       @endif
                                 </div>
                              </div>
                               <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Country :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <select name="country"  class="form-control bfh-countries" id="countries_states1" data-country="{{$emp->country}}" placeholder="State">
                                             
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
                              <div class="form-tab {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('state') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }}">
                                 <label class="col-md-3">City / State / Zip :</label>
                                 <div class="col-md-7">
                                    <div class="row"> 
                                       <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                          <input type="text" name="city" id="city" class="form-control" value="{{$emp->city}}" placeholder="City" >
                                          @if ($errors->has('city'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('city') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                       <select id="state" name="state" class="form-control bfh-states" data-country="countries_states1"  data-state="{{$emp->state}}">
                                       
                                          </select>
                                          @if ($errors->has('state'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('state') }}</strong>
                                          </span>
                                          @endif
                                       </div>

                                       <div class="col-md-4 {{ $errors->has('zip') ? ' has-error' : '' }}">
                                          <input type="text" id="zip" name='zip' class="form-control" placeholder="Zip" value="{{$emp->zip}}" >
                                          @if ($errors->has('zip'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('zip') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                             
                              
                              <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Telephone Number 1 :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" name="telephone1" value="{{$emp->telephone1}}" id="telephone1" placeholder="Telephone No">
                                          @if ($errors->has('telephone1'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone1') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <select name="telephone_type1" id="telephone_type1" class="form-control" placeholder="">
                                                <option value='Mobile' @if($emp->telephone_type1=='Mobile') selected @endif>Mobile</option>
                                                <option value='Home' @if($emp->telephone_type1=='Home') selected @endif>Home</option>
                                                <option value='Work' @if($emp->telephone_type1=='Work') selected @endif>Work</option>
                                                <option value='Office' @if($emp->telephone_type1=='Office') selected @endif>Office</option>
                                                <option value='Other' @if($emp->telephone_type1=='Other') selected @endif>Other</option>
                                          </select>
                                          @if ($errors->has('telephone_type1'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone_type1') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" id="ext1" readOnly value="{{$emp->ext1}}"  name='ext1' placeholder="Extension" >
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Telephone Number 2 :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" name="telephone2" value="{{$emp->telephone2}}" id="telephone2" placeholder="Telephone No" >
                                          @if ($errors->has('telephone2'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone2') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <select name="telephone_type2" id="telephone_type2" class="form-control" placeholder="">
                                                <option value='Mobile' @if($emp->telephone_type2=='Mobile') selected @endif>Mobile</option>
                                                <option value='Home' @if($emp->telephone_type2=='Home') selected @endif>Home</option>
                                                <option value='Work' @if($emp->telephone_type2=='Work') selected @endif>Work</option>
                                                <option value='Office' @if($emp->telephone_type2=='Office') selected @endif>Office</option>
                                                <option value='Other' @if($emp->telephone_type2=='Other') selected @endif>Other</option>
                                          </select>
                                          @if ($errors->has('telephone_type2'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone_type2') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" id="ext2" readOnly value="{{$emp->ext2}}"  name='ext2' placeholder="Extension" >
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Email :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-8">
                                          <input type="text" class="form-control" id="email" value="{{$emp->email}}" name="email" placeholder="Email" >
                                          @if ($errors->has('email'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('email') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('photo') ? ' has-error' : '' }}">
                                 <label class="col-md-3">New Photo :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-8">
                                          <input type="file" class="form-control" id="photo" name="photo" placeholder="Upload Service Image" >
                                          <input name="photo1" placeholder="Upload Service Image" value="{{$emp->photo}}"class="form-control" id="photo1" type="hidden"> <br><img style="width: 80px;height: 50px;" src="{{s3_private_url('employeeimage/' .$emp->photo)}}" alt=""  style="width:69px;display:none" id="blah">
                                          @if ($errors->has('photo'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('photo') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                    </div>
                                 </div>
                              </div>

                           </div>


                           <div class="tab-pane" id="2">
                               
                                        <div class="form-tab-title">
                                            <h4>Hiring Information</h4>
                                        </div>

                                        <div class="form-tab">
                                            
                                            <label class="col-md-3 ">Hire Date : </label>
                                            <div class="col-md-6">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="dropdown" style="margin-top: 1%;">
                                                            <input name="hiremonth" type="text" value="{{$emp->hiremonth}}" id="hiremonth" class="form-control" readonly="readonly">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="col-md-12">Termination Date : </label>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <input name="termimonth" type="text" value="{{$emp->termimonth}}" id="termimonth" class="form-control" readonly="readonly">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-tab">
                                            <label class="col-md-3">Note :</label>
                                            <div class="col-md-8">
                                                <div class="row">
                                                    <div class="col-md-9">
                                                        <textarea name="tnote" id="tnote" class="form-control" rows="2">{{$emp->tnote}}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-tab">
                                            <label class="col-md-3">Re-Hire Date :</label>
                                            <div class="col-md-6">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                      <div class="dropdown" style="margin-top: 1%;">
                                                          <input name="rehiremonth" type="text" value="{{$emp->rehiremonth}}" id="rehiremonth" class="form-control" readonly="readonly">
                                                      </div>
                                                    </div>
                                                    
                                                    <div class="col-md-4">
                                                        <label class="col-md-12"> Termination Date :</label>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <input name="rehireyear" type="text" value="{{$emp->rehireyear}}" id="rehireyear" class="form-control" readonly="readonly">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-tab">
                                            <label class="col-md-3">Note :</label>
                                            <div class="col-md-8">
                                                <div class="row">
                                                    <div class="col-md-9">
                                                        <textarea name="note" id="tnote" class="form-control" rows="2">{{$emp->note}}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <!--<div class="form-tab-title">
                                            <h4>Branch / Department Information</h4>
                                        </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Branch City:</label>
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <select name="branch_city" id="branch_city" class="form-control fsc-input category">
                                                                    @foreach($branch as $pos)
                                                                    <option value="{{$pos->city}}" @if($emp->branch_city ==$pos->city) selected @endif>{{$pos->city}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Branch Name:</label>
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <input type="text" readonly class="form-control fsc-input" id="branch_name" name="branch_name" placeholder="" value="{{$emp->branch_name}}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Position :</label>
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <select name="position" id="position" class="form-control fsc-input">
                                                                    <option value="">---Select Position---</option>
                                                                    @foreach($position as $pos)
                                                                    <option value="{{$pos->id}}" @if($emp->position ==$pos->id) selected @endif>{{$pos->position}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Note :</label>
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <textarea name="note" id="note" class="form-control fsc-input">{{$emp->note}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>-->

                                            <div class="form-tab-title">
                                                <h4>Review Information</h4>
                                            </div>

                                            <div class="input_fields_wrap share_tabs_main" style="display: block;">
                                              <div class="input_fields_wrap_1">
                                                <div class="form-tab">
                                                  <input name="id[]" placeholder="Expire Date" value="" type="hidden" id="" class="form-control">
                                                    <label class="col-md-3">First Review Days :</label>
                                                    <div class="col-md-6">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="dropdown">
                                                                    <input type="text" class="form-control" name="first_rev_day1[]" id="first_rev_day" value="" onkeypress="return isNumberKey(event)" maxlength="3" >
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                              <label class="col-md-12">First Review Date :</label>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="dropdown">
                                                                    <input name="reviewmonth1[]" type="text" value="" id="reviewmonth" class="form-control" readonly="readonly">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1">
                                                      <a href="javascript:void(0)" class="btn btn-danger remove pull-right"><i class="fa fa-trash-o" aria-hidden="true"></i> </a>
                                                    </div>
                                                </div>

                                                <div class="form-tab">
                                                    <label class="col-md-3">Comments :</label>
                                                    <div class="col-md-6">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <textarea name="hiring_comments1[]" id="hiring_comments" rows="1" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-2">
                                                      <a href="javascript:void(0)" class="ad pull-right btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> Add Review</a>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                          

                                            <div class="review">
                                                @foreach($review1 as $re)
                                                @if($re->first_rev_day1==NULL)
                                                @else 
                                                
                                                <div class="form-tab">
                                                    <input name="id[]" placeholder="Expire Date" value="{{$re->id}}" type="hidden" id="" class="form-control">

                                                    <label class="col-md-3">First Review Days :</label>
                                                    <div class="col-md-6">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="dropdown">
                                                                    <input type="text" class="form-control" name="first_rev_day1[]" id="first_rev_day" value="{{$re->first_rev_day1}}" onkeypress="return isNumberKey(event)" maxlength="3">
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="dropdown" style="margin-top: 1%;">
                                                                    <label class="fsc-form-label">First Review Date :</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="dropdown" style="margin-top: 1%;">
                                                                    <input name="reviewmonth1[]" type="text" value="{{$re->reviewmonth1}}" id="reviewmonth{{$re->id}}" class="form-control" readonly="readonly">
                                                                    <input name="ree[]" type="hidden" value="{{$re->id}}" id="ree" class="form-control">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1"> 
                                                      <a href="#myModalk_{{$re->id}}" role="button" class="btn btn-danger pull-right" title="Add field" data-toggle="modal"> <i class="fa fa-trash-o" aria-hidden="true"></i> </a>
                                                    </div>
                                                </div>

                                                <script>
                                                    
                                                    /*$(document).ready(function() {
                                                      var dateInput = $('input[name="reviewmonth"]'); // Our date input has the name "date"
                                                      var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
                                                      dateInput.datepicker({
                                                      format: 'M-dd-yyyy',
                                                      container: container,
                                                      todayHighlight: true,
                                                      autoclose: true,
                                                      startDate: truncateDate(new Date()) // <-- THIS WORKS
                                                      });

                                                      $('#reviewmonth{{$re->id}}').datepicker('setStartDate', truncateDate(new Date()));
                                                      // <-- SO DOES THIS
                                                      });


                                                      function truncateDate(date) {
                                                      return new Date(date.getFullYear(), date.getMonth(), date.getDate());
                                                      }*/
                                                </script>

                                                <div class="form-tab">
                                                    <label class="col-md-3">Comments :</label>
                                                    <div class="col-md-6">
                                                        <div class="row">
                                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 fsc-form-col">
                                                                <textarea name="hiring_comments1[]" id="hiring_comments" class="form-control">{{$re->hiring_comments1}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!--<div class="form-tab">
                                                    <div class="pull-right col-lg-4"> 
                                                        <a href="javascript:void(0)" class="btn btn-danger remove"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>-->
                                                @endif
                                                @endforeach
                                              </div>
                                              </div>
                           </div>


                          <div class="tab-pane" id="3">
                              <div class="form-tab-title">
                                <h4>Salary Information</h4>
                              </div>
                              
                              <div class="form-tab">
                                  <label class="col-md-3">Pay Method : </label>
                                    <div class="col-md-6">
                                      <div class="row">
                                        <div class="col-md-4">
                                          <div class="dropdown" style="margin-top: 1%;">
                                           <select name="pay_method" id="pay_method" class="form-control">
                                              <option value="Salary" @if($emp->pay_method=='Salary') selected @endif>Salary</option>
                                              <option value="Hourly" @if($emp->pay_method=='Hourly') selected @endif>Hourly</option>
                                            </select>
                                          </div>
                                        </div>
                                                        
                                        <label class="col-md-4">Pay Duration : </label>
                                        
                                        <div class="col-md-4">
                                          <select name="pay_frequency" id="pay_frequency" class="form-control">
                                            <option value="Weekly" @if($emp->pay_frequency=='Weekly') selected @endif>Weekly</option>
                                            <option value="Bi-Weekly" @if($emp->pay_frequency=='Bi-Weekly') selected @endif>Bi-Weekly</option>
                                            <option value="Bi-Monthly" @if($emp->pay_frequency=='Semi-Monthly') selected @endif>Semi-Monthly</option>
                                            <option value="Monthly" @if($emp->pay_frequency=='Monthly') selected @endif>Monthly</option>
                                          </select>
                                        </div>
                                      </div>
                                    </div>
                              </div>



                              <div id="Pay Method">
                                    <div class="form-tab">
                                      <label class="col-md-3">Pay Rate : </label>
                                        <div class="col-md-6">
                                          <div class="row">
                                           <div class="col-md-4">
                                              <div class="dropdown" style="margin-top: 1%;">
                                                <input name="pay_scale[]" value="" type="text" id="pay_scale" class="form-control" onkeypress="return isNumberKey(event)" maxlength="3" />
                                                <input name="employee_pay[]" placeholder="Expire Date" value="" type="hidden" id="" class="form-control">
                                                
                                              </div>
                                            </div>
                                                                    
                                            <label class="col-md-4">Effective Date : </label>
                                                                    
                                            <div class="col-md-4">
                                              <input name="effective_date[]" value="" type="text" id="effective_date" class="form-control date_Picker" />
                                            </div>
                                          </div>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                      <label class="col-md-3">Note :</label>
                                        <div class="col-md-6">
                                          <div class="row">
                                            <div class="col-md-12">
                                              <textarea id="fields" name="fields[]" class="form-control"></textarea>
                                            </div>
                                          </div>
                                        </div>

                                        <div class="col-md-2"> 
                                          <a href="javascript:void(0)" class="addMore btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> Add Pay</a>
                                        </div>
                                    </div>
                                  </div>

                              <div class="fieldGroup">
                                @foreach($info as $in)
                                @if($in->pay_scale==NULL)
                                @else 

                                  <div id="field{{$in->id}}">
                                    <div class="form-tab">
                                      <!--<input name="id[]" placeholder="Expire Date" value="{{$in->id}}" type="hidden" id="" class="form-control">-->
                                      <input name="employee_pay[]" value="{{$in->id}}" type="hidden" id="employee_pay" class="form-control" />
                                      <label class="col-md-3">Pay Rate : </label>
                                        <div class="col-md-6">
                                          <div class="row">
                                            <div class="col-md-4">
                                              <div class="dropdown" style="margin-top: 1%;">
                                                <input name="pay_scale[]" value="{{$in->pay_scale}}" type="text" id="pay_scale" class="form-control" onkeypress="return isNumberKey(event)" maxlength="3" />
                                                <!--<input name="employee[]" value="{{$in->id}}" type="hidden" id="employee" class="form-control" />-->
                                              </div>
                                            </div>

                                            <label class="col-md-4">Effective Date : </label>
                                            
                                            <div class="col-md-4">
                                              <input name="effective_date[]" value="{{$in->effective_date}}" readonly type="text" id="effective_date{{$in->id}}" class="form-control" />
                                            </div>
                                          </div>
                                        </div>
                                        
                                        <div class="col-md-3">
                                          <div class="row">
                                            <div class="col-md-7"> 
                                                <a href="#myModalk_{{$in->id}}" role="button" class="btn btn-danger pull-right" title="Add field" data-toggle="modal"> <i class="fa fa-trash-o" aria-hidden="true"></i> </a>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      
                                      <script>
                                        /*$(document).ready(function() {
                                            var dateInput = $('input[name="effective_date"]'); // Our date input has the name "date"
                                            var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
                                                        dateInput.datepicker({
                                                                format: 'M-dd-yyyy',
                                                                container: container,
                                                                todayHighlight: true,
                                                                autoclose: true,
                                                                startDate: truncateDate(new Date()) // <-- THIS WORKS
                                                        });

                                                        $('#effective_date{{$in->id}}').datepicker('setStartDate', truncateDate(new Date()));
                                                            // <-- SO DOES THIS
                                                      });

                                            function truncateDate(date) {
                                            return new Date(date.getFullYear(), date.getMonth(), date.getDate());
                                            }*/
                                      </script>

                                      <div class="form-tab">
                                        <label class="col-md-3">Note :</label>
                                          <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-12">
                                                  <textarea id="fields" name="fields[]" class="form-control">{{$in->fields}}</textarea>
                                                </div>
                                            </div>
                                          </div>

                                      </div>  

                                  </div>
                                  @endif
                                  @endforeach
                                </div>



                              <div class="form-tab-title">
                                <h4>Taxes Information</h4>
                              </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Filling Status :</label>
                                                <div class="col-md-8">
                                                    <select name="filling_status" id="filling_status" class="form-control">
                                                        <option value="Single" @if($emp->filling_status=='Single') selected @endif>Single</option>
                                                        <option value="Married File Jointly" @if($emp->filling_status=='Married File Jointly') selected @endif>Married File Jointly</option>
                                                        <option value="Married File Separately" @if($emp->filling_status=='Married File Separately') selected @endif>Married File Separately</option>
                                                        <option value="Head of Household" @if($emp->filling_status=='Head of Household') selected @endif>Head of Household</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Fedral Claim : </label>
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <input name="fedral_claim" value="{{$emp->fedral_claim}}" type="text" id="fedral_claim" maxlength="3" onkeypress="return isNumberKey(event)" class="form-control" />
                                                            </div>
                                                        </div>
                                                        
                                                        <label class="col-md-3">Additional Withholding : </label>
                                                        <div class="col-md-2">
                                                            <input name="additional_withholding" onkeypress="return isNumberKey(event)" value="{{$emp->additional_withholding}}" type="text" id="additional_withholding" class="form-control" />
                                                        </div>

                                                        <div class="col-md-5">
                                                            <label class="">
                                                                <input name="additional_attach" value="{{$emp->additional_attach}}" style="opecity:0" placeholder="Upload Service Image" id="additional_attach" type="file">
                                                            </label>
                                                            <input name="additional_attach1" value="{{$emp->additional_attach}}" type="hidden" id="additional_attach1" class="form-control" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">State Claim : </label>
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <input name="state_claim" value="{{$emp->state_claim}}" type="text" maxlength="3" id="state_claim" onkeypress="return isNumberKey(event)" class="form-control" />
                                                            </div>
                                                        </div>
                                                          <label class="col-md-3">Additional Withholding : </label>
                                                        <div class="col-md-2">
                                                            <input name="additional_withholding_1" onkeypress="return isNumberKey(event)" value="{{$emp->additional_withholding_1}}" type="text" id="additional_withholding_1" class="form-control" />
                                                        </div>
                                                        <div class="col-md-5">
                                                            <label class="">
                                                                <input name="additional_attach_1" value="{{$emp->additional_attach_1}}" style="opecity:0" placeholder="Upload Service Image" id="additional_attach_1" type="file">
                                                            </label>
                                                            <input name="additional_attach2" value="{{$emp->additional_attach_1}}" type="hidden" id="additional_attach2" class="form-control" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Local Claim : </label>
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <input name="local_claim" value="{{$emp->local_claim}}" maxlength="3" onkeypress="return isNumberKey(event)" type="text" id="local_claim" class="form-control" />
                                                            </div>
                                                        </div>
                                                        <label class="col-md-3">Additional Withholding : </label>
                                                        <div class="col-md-2">
                                                            <input name="additional_withholding_2" onkeypress="return isNumberKey(event)" value="{{$emp->additional_withholding_2}}" type="text" id="additional_withholding_2" class="form-control" />
                                                        </div>
                                                        <div class="col-md-5">
                                                            <label class="">
                                                                <input name="additional_attach_2" value="{{$emp->additional_attach_2}}" style="opecity:0" placeholder="Upload Service Image" id="additional_attach_2" type="file">
                                                            </label>
                                                            <input name="additional_attach3" value="{{$emp->additional_attach_2}}" type="hidden" id="additional_attach3" class="form-control" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                      
                          </div>

                          <div class="tab-pane" id="4">

                              <div class="form-tab-title">
                                <h4>Personal Information</h4>
                              </div>

                              <div class="form-tab">                                    
                                <label class="col-md-3">Gender :</label>
                                <div class="col-md-8">
                                    <div class="row">
                                      <div class="col-md-3">
                                        <div class="dropdown">
                                          <select name="gender" id="gender" class="form-control">
                                            <option value="Male" @if($emp->gender=='Male') selected @endif>Male</option>
                                            <option value="Female" @if($emp->gender=='Female') selected @endif>Female</option>
                                          </select>
                                        </div>
                                      </div>
                                    </div>
                                </div>
                              </div>

                              <div class="form-tab">
                                  <label class="col-md-3">Marital Status :</label>
                                  <div class="col-md-8">
                                    <div class="row">
                                      <div class="col-md-3">
                                            <div class="dropdown" style="margin-top: 1%;">
                                              <select name="marital" id="marital" class="form-control">
                                                <option value="Married" @if($emp->marital=='Married') selected @endif>Married</option>
                                                <option value="UnMarried" @if($emp->marital=='UnMarried') selected @endif>UnMarried</option>
                                              </select>
                                            </div>
                                      </div>
                                    </div>
                                  </div>
                              </div>

                              <div class="form-tab">
                                <label class="col-md-3">Date Of Birth : </label>
                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <input type="text" class="form-control" name="month" readonly id="month" value="{{$emp->month}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                              </div>

                              <div class="form-tab">
                                  <label class="col-md-3">ID Proof 1 :</label>
                                  <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <select name="pf1" class="form-control" id="pf1">
                                                                    <option value="">Select</option>
                                                                    <option value="Voter Id" @if($emp->pf1=='Voter ID') selected @endif>Voter ID</option>
                                                                    <option value="Driving Licence" @if($emp->pf1=='Driving Licence') selected @endif>Driving Licence</option>
                                                                    <option value="Pan Card" @if($emp->pf1=='DPan Card') selected @endif>Pan Card</option>
                                                                    <option value="Pass Port" @if($emp->pf1=='Pass Port') selected @endif>Pass Port</option>
                                                                    <option value="state id" @if($emp->pf1==' State ID') selected @endif>State ID</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-5 {{ $errors->has('pfid1') ? ' has-error' : '' }}">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <input name="pfid1" placeholder="Upload Service Image" class="form-control" id="pfid1" type="file"> @if ($errors->has('pfid1'))
                                                                <span class="help-block">
                                                                <strong>{{ $errors->first('pfid1') }}</strong>
                                                                </span> @endif
                                                                <input name="pfid12" placeholder="Upload Service Image" class="form-control" value="{{$emp->pfid1}}" id="pfid12" type="hidden">
                                                                <input name="pfid22" placeholder="Upload Service Image" class="form-control" value="{{$emp->pfid2}}" id="pfid22" type="hidden">
                                                                <img src="{{s3_private_url('employeeProof1')}}/{{$emp->pfid1}}" alt="" id="blah-1" src="#" alt="your image" style="margin-top:10px;width:69px;display:none">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                              </div>

                              <div class="form-tab">
                                  <label class="col-md-3">ID Proof 2 :</label>
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <select name="pf2" class="form-control" id="pf2">
                                                                    <option value="">Select</option>
                                                                    <option value="Voter Id" @if($emp->pf2=='Voter ID') selected @endif>Voter ID</option>
                                                                    <option value="Driving Licence" @if($emp->pf2=='Driving Licence') selected @endif>Driving Licence</option>
                                                                    <option value="Pan Card" @if($emp->pf2=='DPan Card') selected @endif>Pan Card</option>
                                                                    <option value="Pass Port" @if($emp->pf2=='Pass Port') selected @endif>Pass Port</option>
                                                                    <option value="State ID" @if($emp->pf2=='State ID') selected @endif>State ID</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-5 {{ $errors->has('pfid2') ? ' has-error' : '' }}">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <input name="pfid2" placeholder="Upload Service Image" class="form-control" id="pfid2" type="file">
                                                                <img src="{{s3_private_url('employeeProof2')}}/{{$emp->pfid2}}" alt="" id="blah-2" src="#" alt="your image" style="margin-top:10px;width:69px;display:none"> @if ($errors->has('pfid2'))
                                                                <span class="help-block">
                                                            <strong>{{ $errors->first('pfid2') }}</strong>
                                                            </span> @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                            </div>

                            <div class="form-tab">
                              <label class="col-md-3">Resume :</label>
                              <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-5 {{ $errors->has('resume') ? ' has-error' : '' }}">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <input name="resume" placeholder="Upload Service Image" class="form-control" id="resume" type="file">
                                                                <input name="resume_1" placeholder="Upload Service Image" value="{{$emp->resume}}" class="form-control" id="resume_1" type="hidden"> @if ($errors->has('resume'))
                                                                <span class="help-block">
                                                                <strong>{{ $errors->first('resume') }}</strong>
                                                                </span> @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                            </div>

                            <div class="form-tab">
                              <label class="col-md-3">Type of Agreement :</label>
                              <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <select name="type_agreement" class="form-control" id="type_agreement">
                                                                    <option value="">Select</option>
                                                                    <option value="Hiring Letter" @if($emp->type_agreement=='Hiring Letter') selected @endif>Hiring Letter</option>
                                                                    <option value="Employment Agreement" @if($emp->type_agreement=='Employment Agreement') selected @endif>Employment Agreement</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-5 {{ $errors->has('agreement') ? ' has-error' : '' }}">
                                                            <div class="dropdown" style="margin-top: 1%;">
                                                                <input name="agreement" placeholder="Upload Service Image" class="form-control" id="agreement" type="file">
                                                                <input name="agreement_1" value="{{$emp->agreement}}" placeholder="Upload Service Image" class="form-control" id="agreement_1" type="hidden">
                                                                <img src="{{s3_private_url('agreement')}}/{{$emp->agreement}}" alt="" id="blah-3" src="#" alt="your image" style="margin-top:10px;width:69px;display:none"> @if ($errors->has('agreement'))
                                                                <span class="help-block">
                                                          <strong>{{ $errors->first('agreement') }}</strong>
                                                          </span> @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                              </div>

                              <div class="form-tab-title">
                                <h4>Emergency Contact Info</h4>
                              </div>
                              
                              <div class="form-tab">
                                <label class="col-md-3">Contact Person Name : </label>
                                <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <input type="text" class="form-control" id="firstName_1" name="firstName_1" placeholder="First" value="{{$emp->firstName_1}}"> 
                                                                </div>
                                                                
                                                                <div class="col-md-3">
                                                                    <input type="text" maxlength="1" class="form-control" id="middleName_1" name="middleName_1" placeholder="Middle" value="{{$emp->middleName_1}}">
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <input type="text" class="form-control" id="lastName_1" name="lastName_1" value="{{$emp->lastName_1}}" placeholder="Last">
                                                                </div>
                                                            </div>
                                                        </div>
                              </div>
                              
                              <div class="form-tab">
                                <label class="col-md-3">Address 1 : </label>
                                <div class="col-md-6">
                                    <input type="text" placeholder="Address 1" class="form-control" name="address11" id="address11" value="{{$emp->address11}}"> 
                                </div>
                              </div>
                                                    <div class="form-tab">
                                                        <label class="col-md-3">Address 2:</label>
                                                        <div class="col-md-6">
                                                            <input type="text" placeholder="Address2" class="form-control" name="eaddress1" id="eaddress1" value="{{$emp->eaddress1}}">
                                                            <!--<input type="hidden" class="form-control" name="status" id="status" value="{{$emp->status}}">-->
                                                        </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <label class="col-md-3">City/State/Zip : </label>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <input type="text" class="form-control" id="ecity" name="ecity" placeholder="City" value="{{$emp->ecity}}">
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="dropdown" style="margin-top: 1%;">
                                                                        <select name="estate" id="estate" class="form-control">
                                                                            <option value="">Select</option>
                                                  <option value="GA" @if($emp->estate=='GA') selected @endif>GA</option>
                                                  <option value="AK" @if($emp->estate=='AK') selected @endif>AK</option>
                                                  <option value="AS" @if($emp->estate=='AS') selected @endif>AS</option>
                                                  <option value="AZ" @if($emp->estate=='AZ') selected @endif>AZ</option>
                                                  <option value="AR" @if($emp->estate=='AR') selected @endif>AR</option>
                                                  <option value="CA" @if($emp->estate=='CA') selected @endif>CA</option>
                                                  <option value="CO" @if($emp->estate=='CO') selected @endif>CO</option>
                                                  <option value="CT" @if($emp->estate=='CT') selected @endif>CT</option>
                                                  <option value="DE" @if($emp->estate=='DE') selected @endif>DE</option>
                                                  <option value="DC" @if($emp->estate=='DC') selected @endif>DC</option>
                                                  <option value="FM" @if($emp->estate=='FM') selected @endif>FM</option>
                                                  <option value="FL" @if($emp->estate=='FL') selected @endif>FL</option>
                                                  <option value="GA" @if($emp->estate=='GA') selected @endif>GA</option>
                                                  <option value="GU" @if($emp->estate=='GU') selected @endif>GU</option>
                                                  <option value="HI" @if($emp->estate=='HI') selected @endif>HI</option>
                                                  <option value="ID" @if($emp->estate=='ID') selected @endif>ID</option>
                                                  <option value="IL" @if($emp->estate=='IL') selected @endif>IL</option>
                                                  <option value="IN" @if($emp->estate=='IN') selected @endif>IN</option>
                                                  <option value="IA" @if($emp->estate=='IA') selected @endif>IA</option>
                                                  <option value="KS" @if($emp->estate=='KS') selected @endif>KS</option>
                                                  <option value="KY" @if($emp->estate=='KY') selected @endif>KY</option>
                                                  <option value="LA" @if($emp->estate=='LA') selected @endif>LA</option>
                                                  <option value="ME" @if($emp->estate=='ME') selected @endif>ME</option>
                                                  <option value="MH" @if($emp->estate=='MH') selected @endif>MH</option>
                                                  <option value="MD" @if($emp->estate=='MD') selected @endif>MD</option>
                                                  <option value="MA" @if($emp->estate=='MA') selected @endif>MA</option>
                                                  <option value="MI" @if($emp->estate=='MI') selected @endif>MI</option>
                                                  <option value="MN" @if($emp->estate=='MN') selected @endif>MN</option>
                                                  <option value="MS" @if($emp->estate=='MS') selected @endif>MS</option>
                                                  <option value="MO" @if($emp->estate=='MO') selected @endif>MO</option>
                                                  <option value="MT" @if($emp->estate=='MT') selected @endif>MT</option>
                                                  <option value="NE" @if($emp->estate=='NE') selected @endif>NE</option>
                                                  <option value="NV" @if($emp->estate=='NV') selected @endif>NV</option>
                                                  <option value="NH" @if($emp->estate=='NH') selected @endif>NH</option>
                                                  <option value="NJ" @if($emp->estate=='NJ') selected @endif>NJ</option>
                                                  <option value="NM" @if($emp->estate=='NM') selected @endif>NM</option>
                                                  <option value="NY" @if($emp->estate=='NY') selected @endif>NY</option>
                                                  <option value="NC" @if($emp->estate=='NC') selected @endif>NC</option>
                                                  <option value="ND" @if($emp->estate=='ND') selected @endif>ND</option>
                                                  <option value="MP" @if($emp->estate=='MP') selected @endif>MP</option>
                                                  <option value="OH" @if($emp->estate=='OH') selected @endif>OH</option>
                                                  <option value="OK" @if($emp->estate=='OK') selected @endif>OK</option>
                                                  <option value="OR" @if($emp->estate=='OR') selected @endif>OR</option>
                                                  <option value="PW" @if($emp->estate=='PW') selected @endif>PW</option>
                                                  <option value="PA" @if($emp->estate=='PA') selected @endif>PA</option>
                                                  <option value="PR" @if($emp->estate=='PR') selected @endif>PR</option>
                                                  <option value="RI" @if($emp->estate=='RI') selected @endif>RI</option>
                                                  <option value="SC" @if($emp->estate=='SC') selected @endif>SC</option>
                                                  <option value="SD" @if($emp->estate=='SD') selected @endif>SD</option>
                                                  <option value="TN" @if($emp->estate=='TN') selected @endif>TN</option>
                                                  <option value="TX" @if($emp->estate=='TX') selected @endif>TX</option>
                                                  <option value="UT" @if($emp->estate=='UT') selected @endif>UT</option>
                                                  <option value="VT" @if($emp->estate=='VT') selected @endif>VT</option>
                                                  <option value="VI" @if($emp->estate=='VI') selected @endif>VI</option>
                                                  <option value="VA" @if($emp->estate=='VA') selected @endif>VA</option>
                                                  <option value="WA" @if($emp->estate=='WA') selected @endif>WA</option>
                                                  <option value="WV" @if($emp->estate=='WV') selected @endif>WV</option>
                                                  <option value="WI" @if($emp->estate=='WI') selected @endif>WI</option>
                                                  <option value="WY" @if($emp->estate=='WY') selected @endif>WY</option> 
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <input type="text" class="form-control" id="ezipcode" maxlength="5" name="ezipcode" value="{{$emp->ezipcode}}" placeholder="Zip">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <label class="col-md-3">Telephone 1 :</label>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <input type="text" class="form-control" id="etelephone1" name="etelephone1" placeholder="(000)000-0000" value="{{$emp->etelephone1}}">
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="dropdown" style="margin-top: 1%;">
                                                                        <select name="eteletype1" id="eteletype1" class="form-control">
                                                                            <option value="Mobile" @if($emp->eteletype1=='Mobile') selected @endif>Mobile</option>
                                                                            <option value="Resident" @if($emp->eteletype1=='Resident') selected @endif>Resident</option>
                                                                            <option value="Office" @if($emp->eteletype1=='Office') selected @endif>Office</option>
                                                                            <option value="Other" @if($emp->eteletype1=='Other') selected @endif>Other</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <input type="text" class="form-control" maxlength="5" value="{{$emp->eext1}}" readonly id="eext1" name="eext1" placeholder="Ext">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <label class="col-md-3">Telephone 2 :</label>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <input type="text" class="form-control" id="etelephone2" name="etelephone2" placeholder="(000) 000 0000" value="{{$emp->etelephone2}}">
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="dropdown" style="margin-top: 1%;">
                                                                        <select name="eteletype2" id="eteletype2" class="form-control">
                                                                            <option value="Mobile" @if($emp->eteletype1=='Mobile') selected @endif>Mobile</option>
                                                                            <option value="Resident" @if($emp->eteletype1=='Resident') selected @endif>Resident</option>
                                                                            <option value="Office" @if($emp->eteletype1=='Office') selected @endif>Office</option>
                                                                            <option value="Other" @if($emp->eteletype1=='Other') selected @endif>Other</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <input type="text" class="form-control" maxlength="5" value="{{$emp->eext2}}" readonly id="eext2" name="eext2" placeholder="Ext">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <label class="col-md-3">Fax :</label>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <input type="text" class="form-control" name="efax" placeholder="Fax" id="efax" value="{{$emp->efax}}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <label class="col-md-3">E-mail :</label>
                                                        <div class="col-md-4">
                                                            <input type="text" class="form-control" name="eemail" placeholder="Email" id="eemail" value="{{$emp->eemail}}">
                                                        </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <label class="col-md-3">Relationship :</label>
                                                        <div class="col-md-3">
                                                            <input type="text" class="form-control" name="relation" placeholder="Relationship" id="relation" value="{{$emp->relation}}">
                                                        </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <label class="col-md-3">Note For Emergency :</label>
                                                        <div class="col-md-6">
                                                            <textarea name="comments1" id="comments1" rows="1" placeholder="Note For Emergency" class="form-control">{{$emp->comments1}}</textarea>
                                                        </div>
                                                    </div>

                          </div>

                          <div class="tab-pane" id="5">

                            <div class="form-tab-title">
                              <h4>Security Information</h4>
                            </div>
                              
                            <div class="form-tab">
                              <label class="col-md-3">User Name :</label>
                              <div class="col-md-4">
                                                    <input id="uname" class="form-control" placeholder="User Name" value="{{$emp->uname}}" readonly="" name="uname" type="text">
                              </div>
                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Password :</label>
                                                <div class="col-md-4">
                                                    <input placeholder="Password" class="form-control" id="password" name="password" value="{{$emp->password}}" readonly="" type="password">
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Reset Days : </label>
                                                <div class="col-md-2">
                                                    <select name="reset" id="resetdays" class="form-control" readonly="" onchange="addday(this)" >
                                                        <!--<option value="120">120</option>-->
                                                        <option value="">Reset Days</option>
                                                        <option value="120" @if($emp->resetdays=='120') selected @endif>120</option>
                                                    </select>
                                                </div>
                                                <label class="col-md-1">Reset Date : </label>
                                                <div class="col-md-2">
                                                    <input type="text" name="reset_date" id="reset_date" value="{{$emp->reset_date}}" class="form-control reset_date" readonly="">
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Question 1 : </label>
                                                <div class="col-md-5">
                                                    <select name="question1" id="question1" class="form-control" readonly="">
                                                        <option value="">Select</option>
                                                        <option value="What was your favorite place to visit as a child?">What was your favorite place to visit as a child?</option>
                                                        <option value="Who is your favorite actor, musician, or artist?">Who is your favorite actor, musician, or artist?</option>
                                                        <option value="What is the name of your favorite pet?">What is the name of your favorite pet?</option>
                                                        <option value="In what city were you born?" selected="selected">In what city were you born?</option>
                                                        <option value="What is the name of your first school?">What is the name of your first school?</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Answer 1 :</label>
                                                <div class="col-md-5">
                                                    <input name="answer1" value="{{$emp->answer1}}" placeholder="" class="form-control" id="answer1" readonly="" type="text">
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Question 2 :</label>
                                                <div class="col-md-5">
                                                    <select name="question2" id="question2" class="form-control" readonly="">
                                                        <option value="">Select</option>
                                                        <option value="What is your favorite movie?">What is your favorite movie?</option>
                                                        <option value="What was the make of your first car?">What was the make of your first car?</option>
                                                        <option value="What is your favorite color?" selected="selected">What is your favorite color?</option>
                                                        <option value="What is your father's middle name?">What is your fathers middle name?</option>
                                                        <option value="What is the name of your first grade teacher?">What is the name of your first grade teacher?</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Answer 2 :</label>
                                                <div class="col-md-5">
                                                    <input name="answer2" value="{{$emp->answer2}}" placeholder="" class="form-control" id="answer2" readonly="" type="text">
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Question 3 :</label>
                                                <div class="col-md-5">
                                                    <select name="question3" id="question3" class="form-control" readonly="">
                                                        <option value="">Select</option>
                                                        <option value="What was your high school mascot?">What was your high school mascot?</option>
                                                        <option value="Which is your favorite web browser?">Which is your favorite web browser?</option>
                                                        <option value="In what year was your father born?">In what year was your father born?</option>
                                                        <option value="What is the name of your favorite childhood friend?" selected="selected">What is the name of your favorite childhood friend?</option>
                                                        <option value="What was your favorite food as a child?">What was your favorite food as a child?</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-tab">
                                                <label class="col-md-3">Answer 3 :</label>
                                                <div class="col-md-5">
                                                    <input name="answer3" value="{{$emp->answer3}}" placeholder="" class="form-control" id="answer3" readonly="" type="text">
                                                </div>
                                            </div>
                          
                          </div>

                          <div class="tab-pane" id="6">
                            
                            <div class="form-tab-title">
                              <h4>User Rights</h4>
                            </div>

                          </div>

                          <div class="tab-pane" id="7">
                            
                            <div class="form-tab-title">
                              <h4>Work Responsibility</h4>
                            </div>

                            <div class="responsibility">
                              <div class="form-group">
                                <div class="col-md-12">
                                  <table id="example" class="table table-striped table-bordered customers" style="width:100%">
                                        <thead>
                                        <tr>
                                        <th>No.</th>
                                        <th style="width:80%;">Responsibility</th>
                                        <th style="width:20%;">Checked</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                             @foreach($rules as $rule)
                                             @if($rule->type=='Resposibilty')
                                        <tr>
                                        <td>{{$loop->index+1}}</td>
                                        <td>{!!$rule->rules!!}</td>
                                        <td>@if($rule->status=='2') checked @else Uncheck @endif</td>
                                        </tr>
                                            @endif
                                            @endforeach
                                        </tbody>
                                        </table>
                                </div>
                              </div>
                            </div>

                          </div>

                          <div class="tab-pane" id="8">

                            <div class="form-tab-title">
                              <h4>Employee Rules</h4>
                            </div>
                                           
                            <div class="responsibility-8">                    
                              <div id="responsibility">
                                <ul>
                                    @foreach($rules as $rule)
                                    @if($rule->type=='Rules')
                                    <li><b>{{$rule->title}} : </b><br>{!!$rule->rules!!}</li>
                                    @endif
                                    @endforeach
                                    <li>
                                      <label for="terms" style="float:left">  <input @if($rule->status=='2') checked @else  @endif type="checkbox" id="terms" name="terms" value="terms" disabled>  
                                      I read an acknowledge the rules of Businesssolutionteam and I will follow as per company's rule.</label>
                                  </li>
                                </ul>
                              </div>
                            </div>

                          </div>

                              
                              <div class="form-tab">
                                 <div class="col-md-7 col-md-offset-3">
                                    <button type="submit" class="btn btn-success">Save</button>
                                    <!--<button type="submit" class="btn btn-danger">Cancel</button>-->
                                    <a href='{{url('/Ganesh/employee')}}' class="btn btn-danger" > Cancel </a>
                                 </div>
                              </div>
                              
                        </form>
                     </div>



                  </div>
               </div>
                  
            </div>
         </div>
      </div>


<!-- Review fields group -->
<!--<div class="form-group fieldGroupCopy-3" style="display: none;">
   <div class="">      
      <div class="form-tab"><label class="col-md-3">First Review Days :</label><div class="col-md-6"><div class="row"><div class="col-md-4"><div class="dropdown" style="margin-top: 1%;"><input type="text" class="form-control" name="first_rev_day1[]" id="first_rev_day" value=""></div></div><div class="col-md-4"><div class="dropdown" style="margin-top: 1%;"><label class="fsc-form-label">First Review Date :</label></div></div><div class="col-md-4"><div class="dropdown" style="margin-top: 1%;"><input name="reviewmonth1[]" readonly type="text" value="" id="reviewmonth" class="date_Picker form-control" readonly="readonly"></div></div></div></div></div><div class="form-tab"><label class="col-md-3">Comments :</label><div class="col-md-6"><div class="row"><div class="col-md-12"><textarea name="hiring_comments1[]" id="hiring_comments" rows="1" class="form-control"></textarea></div></div></div></div>

      <div class="form-tab"><div class="pull-right col-lg-4" style="margin-top: 10px;"> 
         <a href="javascript:void(0)" class="btn btn-danger remove"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
      </div></div>
</div>
<div class="clearfix"></div>
</div>-->


<!-- Pay Method fields -->
<div class="form-group fieldGroupCopy" style="display: none;">
   <div class="">      
<input type="hidden" class="col-md-3" name="employee_pay[]" id="employee_pay" value="">
      <div class="form-tab"><label class="col-md-3">Pay Rate  : </label><div class="col-md-6"><div class="row"><div class="col-md-4"><div class="dropdown" style="margin-top: 1%;"><input name="pay_scale[]" value="" type="text" id="pay_scale" class="form-control" onkeypress="return isNumberKey(event)" maxlength="3" /></div></div><label class="col-md-4">Effective Date : </label><div class="col-md-4"><input name="effective_date[]" value="" readonly  type="text" id="effective_date" class="form-control date_Picker" /></div></div></div><div class="col-md-3"><div class="row"><div class="col-md-7"><a href="javascript:void(0)" class="btn btn-danger remove pull-right"><i class="fa fa-trash-o" aria-hidden="true"></i></a></div></div></div></div><div class="form-tab"><label class="col-md-3">Note :</label><div class="col-md-6"><div class="row"><div class="col-md-12"><textarea id="fields" name="fields[]" class="form-control"></textarea></div></div></div></div></div>
<div class="clearfix"></div>
   </div>
</div>

<!-- Work Responsibility fields group -->
<div class="form-group fieldGroupCopy-2" style="display: none;">
   <div class=""> 
      <input type="hidden" class="form-control" name="work[]" id="work" value="">     
      <div class="form-tab"><label class="col-md-3">Work Responsibility : </label><div class="col-md-5"><input type="text" class="form-control" name="work_responsibility[]" id="work_responsibility" value=""></div>
<div class="col-md-5 pull-right"> <a href="javascript:void(0)" class="btn btn-danger remove"><i class="fa fa-trash-o" aria-hidden="true"></i></a></div>
      </div>
<div class="clearfix"></div>
   </div>
</div>

<!-- Employee Rules fields group -->
<div class="form-group fieldGroupCopy-8" style="display: none;">
   <div class=""> 
<input type="hidden" class="form-control" name="employee_rules_id[]" id="employee_rules_id" value="">     
      <div class="form-tab"><label class="col-md-3">Employee Rules : </label><div class="col-md-5"><input type="text" class="form-control" name="employee_rules[]" id="employee_rules" value=""></div>
<div class="pull-right col-md-5"> 
         <a href="javascript:void(0)" class="btn btn-danger remove"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
      </div>
      </div>
<div class="clearfix"></div>
   </div>
</div>


@foreach($review1 as $re)
@if($re->first_rev_day1==NULL)
@else 
<div id="myModalk_{{$re->id}}" class="modal fade">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Confirmation</h4>
                </div>
                <div class="modal-body">
                    <p>Do you want to delete this record ?</p>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('empind.employeedelete',$re->id) }}" class="btn btn-danger">Delete</a>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
</div>

@endif
@endforeach


@foreach($info as $in)
@if($in->pay_scale==NULL)
@else 
<div id="myModalk_{{$in->id}}" class="modal fade">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Confirmation</h4>
                </div>
                <div class="modal-body">
                    <p>Do you want to delete this record ?</p>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('emppay.employeepay',$in->id) }}" class="btn btn-danger">Delete</a>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
</div>
@endif
@endforeach


<script>
   $(document).ready(function(){

       //group add limit
       var maxGroup = 120;
       count = 0;
       $(".ad").click(function(){
           count += 1;// alert( count);
         var aa = $('body').find('.input_fields_wrap').length; 
         
         if(count > aa)
         { //alert();
          //$('.input_fields_wrap').css('display', 'block');
           if($('body').find('.input_fields_wrap').length < maxGroup){
               var fieldHTML = '<div class="input_fields_wrap" style="display:block">'+$(".input_fields_wrap_1").html()+'</div>';
               $('body').find('.input_fields_wrap:last').after(fieldHTML);
           }else{
               alert('Maximum '+maxGroup+' Persons are allowed.');
           }
         }
         else
         {
             $('.input_fields_wrap').css('display', 'block');
         
         }
       });
       
       //remove fields group
       $("body").on("click",".remove",function(){ 
           $(this).parents(".input_fields_wrap").remove();
       });
   });
</script>

<script type="text/javascript">
function checkemail1()
{
 var email=document.getElementById("email").value;
   //alert(client_id);
 if(email)
 {
  $.ajax({
  type: 'get',
  url: '{!!URL::to('/getemail')!!}',
  data: {
   email:email,
  },
  success: function (response) {
   $( '#email_status1').html(response);
   if(response=="OK")   
   {
    return true;  
   }
   else
   {
    return false; 
   }
  }
  });
 }
 else
 {
  $( '#email_status1' ).html("");
  return false;
 }
}

function checkall1()
{
 var emailhtml=document.getElementById("email_status1").innerHTML;

 if((emailhtml)=="OK")
 {
  return true;
 }
 else
 {
  return false;
 }
}

</script>


<script>
   $("#telephone1").mask("(999) 999-9999");
   $("#telephone2").mask("(999) 999-9999");
   $(".ext").mask("99999");
   $("#zip").mask("99999");
   $("#ext1").mask("99999");
   $("#ext2").mask("99999");
   $("#mobile_no").mask("(999) 999-9999");
   $(".usapfax").mask("(999) 999-9999");
   $("#ext1").mask("99999");
   $("#ezipcode").mask("99999");
   $("#eext1").mask("99999");
   $("#eext2").mask("99999");
   $("#etelephone1").mask("(999) 999-9999");
   $("#etelephone2").mask("(999) 999-9999");  
   $("#efax").mask("(999) 999-9999"); 

</script>

<script>
var dat2 = $('#ext1').val();
$('#telephone_type1').on('change', function() {
if(this.value=='Office')
{
document.getElementById('ext1').removeAttribute('readonly');
$('#ext1').val();
}
else
{
document.getElementById('ext1').readOnly =true;
  $('#ext1').val('');
}
})
</script>

<script>
var dat2 = $('#ext2').val();
$('#telephone_type2').on('change', function() {
if(this.value=='Office')
{
document.getElementById('ext2').removeAttribute('readonly');
$('#ext2').val();
}
else
{
document.getElementById('ext2').readOnly =true;
  $('#ext2').val('');
}
})
</script>

<script>
var dat2 = $('#eext1').val({{$emp->eext1}});

$('#eteletype1').on('change', function() {
if(this.value=='Office')
{
document.getElementById('eext1').removeAttribute('readonly');
$('#eext1').val({{$emp->eext1}});
}
else
{

document.getElementById('eext1').readOnly =true;
  $('#eext1').val('');
}
})
</script>

<script>
var dat2 = $('#eext2').val({{$emp->eext2}});

$('#eteletype2').on('change', function() {
if(this.value=='Office')
{
document.getElementById('eext2').removeAttribute('readonly');
$('#eext2').val({{$emp->eext2}});
}
else
{

document.getElementById('eext2').readOnly =true;
  $('#eext2').val('');
}
})
</script>

<script>
function show1(){ 
  document.getElementById('div1').style.display ='none';
document.getElementById('div2').style.display ='block';
}
function show2(){
  document.getElementById('div1').style.display = 'block';document.getElementById('div2').style.display ='none';
}
</script>

<script>
   $(document).ready(function() {
  var dateInput = $('input[name="hiremonth"]'); // Our date input has the name "date"
  var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
  dateInput.datepicker({
    format: 'M-dd-yyyy',
    container: container,
    todayHighlight: true,
    autoclose: true,
    startDate: truncateDate(new Date()) // <-- THIS WORKS
  });

  $('#hiremonth').datepicker('setStartDate', truncateDate(new Date()));
 // <-- SO DOES THIS
});

function truncateDate(date) {
  return new Date(date.getFullYear(), date.getMonth(), date.getDate());
}


 $(document).ready(function() {
  var dateInput = $('input[name="termimonth"]'); // Our date input has the name "date"
  var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
  dateInput.datepicker({
    format: 'M-dd-yyyy',
    container: container,
    todayHighlight: true,
    autoclose: true,
    startDate: truncateDate(new Date()) // <-- THIS WORKS
  });

  $('#termimonth').datepicker('setStartDate', truncateDate(new Date()));
 // <-- SO DOES THIS
});

function truncateDate(date) {
  return new Date(date.getFullYear(), date.getMonth(), date.getDate());
}


 $(document).ready(function() {
  var dateInput = $('input[name="rehiremonth"]'); // Our date input has the name "date"
  var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
  dateInput.datepicker({
    format: 'M-dd-yyyy',
    container: container,
    todayHighlight: true,
    autoclose: true,
    startDate: truncateDate(new Date()) // <-- THIS WORKS
  });

  $('#rehiremonth').datepicker('setStartDate', truncateDate(new Date()));
 // <-- SO DOES THIS
});

function truncateDate(date) {
  return new Date(date.getFullYear(), date.getMonth(), date.getDate());
}
 $(document).ready(function() {
  var dateInput = $('input[name="rehireyear"]'); // Our date input has the name "date"
  var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
  dateInput.datepicker({
    format: 'M-dd-yyyy',
    container: container,
    todayHighlight: true,
    autoclose: true,
    startDate: truncateDate(new Date()) // <-- THIS WORKS
  });

  $('#rehireyear').datepicker('setStartDate', truncateDate(new Date()));
 // <-- SO DOES THIS
});

/*function truncateDate(date) {
  return new Date(date.getFullYear(), date.getMonth(), date.getDate());
}

 $(document).ready(function() {
  var dateInput = $('input[name="reviewmonth"]'); // Our date input has the name "date"
  var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
  dateInput.datepicker({
    format: 'M-dd-yyyy',
    container: container,
    todayHighlight: true,
    autoclose: true,
    startDate: truncateDate(new Date()) // <-- THIS WORKS
  });

  $('#reviewmonth').datepicker('setStartDate', truncateDate(new Date()));
 // <-- SO DOES THIS
});*/


 function truncateDate(date) {
  return new Date(date.getFullYear(), date.getMonth(), date.getDate());
}

 $(document).ready(function() {
  var dateInput = $('input[name="month"]'); // Our date input has the name "date"
  var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';
  dateInput.datepicker({
    format: 'M-dd-yyyy',
    container: container,
    todayHighlight: true,
    autoclose: true
    //startDate: truncateDate(new Date()) // <-- THIS WORKS
  });

  $('#month').datepicker('setStartDate');
 // <-- SO DOES THIS
});

</script>

<script>
 $(document).ready(function(){
    $(document).on('change','.category', function()
    { 
      //console.log('htm');
      var id = $(this).val();
//alert(id);
      $.get('{!!URL::to('getBranch1')!!}?id='+id, function(data)
      {  
              $('#branch_name').empty();
              $.each(data, function(index, subcatobj)
         {
           $('#branch_name').val(subcatobj.branchname);
         })
   
      });
        
    });
   });

</script>

<script>
jQuery.fn.getNum = function() {
    var val = $.trim($(this).val());
    if(val.indexOf(',') > -1) {
        val = val.replace(',', '.');
    }
    var num = parseFloat(val);
    var num = num.toFixed(2);
    if(isNaN(num)) {
        num = '';
    }
    return num;
}

$(function() {

    $('#additional_withholding,#additional_withholding_1,#additional_withholding_2').blur(function() {
        $(this).val($(this).getNum());
    });

});
</script>

<script>
   $(document).ready(function(){
       //group add limit
       var maxGroup = 120;
       
       //add more fields group
       $(".addMore").click(function(){
           if($('body').find('.fieldGroup').length < maxGroup){
               var fieldHTML = '<div class="fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
               $('body').find('.fieldGroup:last').after(fieldHTML);
           }else{
               alert('Maximum '+maxGroup+' Persons are allowed.');
           }
       });
       
       //remove fields group
       $("body").on("click",".remove",function(){ 
           $(this).parents(".fieldGroup").remove();
       });
   });
</script>

<script type="text/javascript">
function isNumberKey(evt){
var charCode = (evt.which) ? evt.which : event.keyCode
if (charCode > 31 && (charCode < 48 || charCode > 57))
return false;
return true;
}
</script>

<script type="text/javascript">
$(function() {
    $(document).on("click",".date_Picker",function(){        
         $(this).datepicker({                        
            changeMonth: true,
            changeYear: true,
            format: 'M-dd-yyyy'                       
          }).datepicker("show");
    });
                 
    });
</script>

<!--<script>
   $(document).ready(function(){
       //group add limit
       var maxGroup = 120;
       
       //add more fields group
       $(".ad").click(function(){
           if($('body').find('.review').length < maxGroup){
               var fieldHTML = '<div class="review">'+$(".fieldGroupCopy-3").html()+'</div>';
               $('body').find('.review:last').after(fieldHTML);
           }else{
               alert('Maximum '+maxGroup+' Persons are allowed.');
           }
       });
       
       //remove fields group
       $("body").on("click",".remove",function(){ 
           $(this).parents(".review").remove();
       });
   });
</script>-->

<script>
   $(document).ready(function(){
       //group add limit
       var maxGroup = 120;
       
       //add more fields group
       $(".add").click(function(){
           if($('body').find('.responsibility').length < maxGroup){
               var fieldHTML = '<div class="responsibility">'+$(".fieldGroupCopy-2").html()+'</div>';
               $('body').find('.responsibility:last').after(fieldHTML);
           }else{
               alert('Maximum '+maxGroup+' Persons are allowed.');
           }
       });
       
       //remove fields group
       $("body").on("click",".remove",function(){ 
           $(this).parents(".responsibility").remove();
       });
   });
</script>

<script>
   $(document).ready(function(){
       //group add limit
       var maxGroup = 120;
       
       //add more fields group
       $(".add1").click(function(){
           if($('body').find('.responsibility-8').length < maxGroup){
               var fieldHTML = '<div class="responsibility-8">'+$(".fieldGroupCopy-8").html()+'</div>';
               $('body').find('.responsibility-8:last').after(fieldHTML);
           }else{
               alert('Maximum '+maxGroup+' Persons are allowed.');
           }
       });
       
       //remove fields group
       $("body").on("click",".remove",function(){ 
           $(this).parents(".responsibility-8").remove();
       });
   });
</script>

<script>
    $(document).ready(function(){
      $('#first_rev_day').on('keyup',function(){
        var hiremonth = $('#hiremonth').val();
        var reset1 = parseInt($('#first_rev_day').val()); //alert(reset);
        var t = new Date(hiremonth); 
      t.setDate(t.getDate() + reset1);
      var month = "0"+(t.getMonth()+1);
      var date = "0"+t.getDate();
      const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June","July", "Aug", "Sept", "Oct", "Nov", "Dec"];
      const d = new Date();
    month = month.slice(-2);
    date = date.slice(-2);
    var date = monthNames[t.getMonth()]+"-"+date+"-"+t.getFullYear();
    if(reset1=='')
    {
        $('#reviewmonth').empty();
    }
    else
    {
        $('#reviewmonth').val(date);
    }
        });
    });
</script>

@endsection()

