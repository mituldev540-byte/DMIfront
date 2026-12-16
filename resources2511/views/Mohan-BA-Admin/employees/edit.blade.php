@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
	ul li{list-style:decimal-leading-zero !important;}
	.btn-center { margin:auto; width:250px; }
	.remove {display: block;padding: 6px 16px;margin: -52px 0 0 0;position: absolute;right: 134px;/* top: 0; */}
	label{float:right}
	.addMore{position: absolute;right: 151px;top: 66px;}
	.nav-tabs>li{width:19.5% !important;
	    margin: 2px 0 0 5px !important;
	}
	.remove11 {
	    display: block;
	    padding: 6px 16px;
	    margin: -52px 0 0 0;
	    position: absolute;
	    right: 202px;
	    /* top: 0; */
	}
	.nav-tabs{
	    padding:5px !important;
	}
	.form-control1 {
	    width: 100%;
	    line-height: 1.44;
	    color: #555!important;
	    border: 2px solid #286db5;
	    border-radius: 3px;
	    transition: border-color ease-in-out .15s;
	    padding: 3px 3px 7px 8px!important;
	}
	.Red{background-color:red;color:#fff !important;}
	.Blue{background-color:red !important;color:#fff}
	.Green{background-color:#00ef00 !important;color:#fff}
	.Yellow{background-color:Yellow !important;}
	.Orange{background-color:Orange !important;color:#fff}
	.checkbox label:after, 
	.radio label:after {
	    content: '';
	    display: table;
	    clear: both;
	}
	
	.checkbox .cr,
	.radio .cr {
	    position: relative;
	    display: inline-block;
	    border: 1px solid #000;
	    border-radius: .25em;
	    width: 1.3em;
	    height: 1.3em;
	    float: left;
	    margin-right: .5em;
	}
	.radio .cr {border-radius: 50%;}
	.checkbox .cr .cr-icon,
	.radio .cr .cr-icon {
	    position: absolute;
	    font-size: .8em;
	    line-height: 0;
	    top: 43%;
	    left: 20%;
	}
	.radio .cr .cr-icon {
	    margin-left: 0.04em;
	}
	.checkbox label input[type="checkbox"],
	.radio label input[type="radio"] {
	    display: none;
	}
	.checkbox label input[type="checkbox"] + .cr > .cr-icon,
	.radio label input[type="radio"] + .cr > .cr-icon {
	    transform: scale(3) rotateZ(-20deg);
	    opacity: 0;
	    transition: all .3s ease-in;
	}
	.checkbox label input[type="checkbox"]:checked + .cr > .cr-icon,
	.radio label input[type="radio"]:checked + .cr > .cr-icon {
	    transform: scale(1) rotateZ(0deg);
	    opacity: 1;
	}
	.checkbox label input[type="checkbox"]:disabled + .cr,
	.radio label input[type="radio"]:disabled + .cr {
	    opacity: 1;
	}
	.model-width{margin: auto; width: 485px;border: #3668f6 1px solid;border-radius: 0;}
	.model-width .modal-header {padding: 4px 10px; background: #fff;}
	.model-width .modal-header h4{font-size:16px;}
	.model-width .modal-footer{text-align:center;}
	.primary {background-color: #d0d0d0 !important;border-radius: 0px;color: #000;padding: 5px 10px;width: 93px;font-weight: 200px;}
	.langcheckbox label{float:none;}
	   .disabledd{pointer-events:none;}
	   .checkboxbox label{float:none;}
	   .martop7{margin-top:8px;}
	   .text-center{text-align:center;}
	   .usergihtsbox{border:0px solid #ccc; margin-top:30px; }
	   .usergihtsbox .tab-content{ padding:20px 25px; min-height:200px; border: 2px solid #ccc; margin-top: -6px;}
	  .usergihtsbox .nav-tabs>li{margin-left:0px!important; border-radius:5px 5px 0px 0px!important; overflow:hidden!important; margin-right:2px!important; background:#e6e6e6; width:auto!important;}
	  .usergihtsbox .nav-tabs>li a{border:0px!important; border-radius:0px!important; }
	  .usergihtsbox  .nav-tabs > li.active{border:1px solid #12186b!important;}
	  .usergihtsbox .nav-tabs{padding-left:0px!important; padding-right:0px!important;}
	  .subtabsbox{display:flex; flex-direction:row; justify-content:flex-start;}
	  .sidemenucnt{width: calc(100% - 200px)!important; padding: 12px; min-height:200px; border:1px solid #ccc; margin-top:7px;}
	  .subtabsbox .sidemenutab{width:200px;}
	  .subtabsbox .sidemenutab .nav.nav-tabs li, .subtabsbox .sidemenutab .nav.nav-tabs li a{width:100%!important; border-radius:0px!important; font-size:14px!important; text-align:left!important;}
	  .subtabsbox .sidemenutab .nav.nav-tabs li a{padding:7px 15px;}
	  .subtabsbox .tab-pane.fade{display:none;}
	   .subtabsbox .tab-pane.fade.in{display:block;}
	   .chkboxtab{margin: 0px;
    padding: 0px;
    list-style-type: none;
    display: flex;
    flex-direction: row;
    justify-content: flex-start;}
    .chkboxtab li{list-style-type: none!important;
    border: 1px solid #ccc;
    border-radius: 3px;
    padding: 3px 10px 0px 5px;
    margin: 0px 5px;
    background: #f2f2f2;}
     .chkboxtab li label{margin-bottom:0px!important;}
     .chklabel{text-align:center;float:left}
     .userpermissionbox{display:block; }
     .userpermissionbox .row{border-bottom:1px solid #ccc; margin-bottom:10px; padding-bottom:10px;}
     .userpermissionbox .row label.perttl{padding-top: 5px;
    border-right: 1px solid #ccc;
    padding-right: 20px;
    margin-bottom: 0px;
    height: 29px;}
    
    #alerts .modal-width{
    margin: auto;
    width: 390px!important;
    border: #3668f6 1px solid!important;
    border-radius: 0;
}
</style>
@if($emp->type=='user')
<style>
	#tab3primary,.tttt{pointer-events: none;background: #ccc !important;}
	.tttt1{display:none !important;}
</style>
@endif
<div class="content-wrapper">
	<section class="content-header page-title" style="height:40px;">
		<div class="row col-md-12">
			<div class="col-md-4"></div>
			<div class="col-md-4">
				<h1>{{$emp->firstName}} {{$emp->lastName}}</h1>
			</div>
			<div class="col-md-4">
				<h1 class="pull-right"> @if($emp->type=='clientemployee') Client Employee @else FSC {{ucfirst($emp->type)}} @endif</h1>
			</div>
		</div>
	</section>
	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-success">
					<div class="card-body">
						<div class="panel with-nav-tabs panel-primary">
							<div class="panel-heading">
								<ul class="nav nav-tabs" id="myTab">
									<li class="active"><a href="#tab1primary" data-toggle="tab">General Info</a>
									</li>
									<li><a data-toggle="tab" href="#tab2primary" class="hvr-shutter-in-horizontal">Hiring Info</a>
									</li>
									<li><a href="#tab3primary" data-toggle="tab" class="hvr-shutter-in-horizontal">Pay Info</a>
									</li>
									<li><a href="#tab4primary" data-toggle="tab" class="hvr-shutter-in-horizontal">Personal Info</a>
									</li>
									<li><a href="#tab5primary" data-toggle="tab" class="hvr-shutter-in-horizontal">Security Info</a>
									</li>
									<li><a href="#tab7primary" data-toggle="tab" class="hvr-shutter-in-horizontal">User Rights</a>
									</li>
									<li><a href="#tab8primary" data-toggle="tab" class="hvr-shutter-in-horizontal">Rules</a>
									</li>
									<li><a href="#tab9primary" data-toggle="tab" class="hvr-shutter-in-horizontal">Responsibility</a>
									</li>
									<li><a href="#tab10primary" data-toggle="tab" class="hvr-shutter-in-horizontal">Agreement</a>
									</li>
									<li><a href="#tab11primary" data-toggle="tab" class="hvr-shutter-in-horizontal">Notes</a>
									</li>
								</ul>
							</div>
							@if ( session()->has('success') )
							<div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>@endif
							<form method="post" action="{{route('employees.update',$emp->id)}}" id="registrationForm" class="form-horizontal" enctype="multipart/form-data">
							    {{csrf_field()}}{{method_field('PATCH')}}
								<div class="panel-body">
									<input name="text1" value="" type="hidden" placeholder="" id="text1" class="textonly form-control">
									<div class="tab-content">
										<div class="tab-pane fade" id="tab10primary">
											<div class="col-md-12 col-sm-12 col-xs-12">
												<div class="Branch" style="text-align:left; padding-left:15px;">
													<h1 class="text-center">Agreement</h1>
												</div>
											</div>
										</div>
										
										<div class="tab-pane fade" id="tab11primary">
										    <?php if($emp->type !='user')
										    {?>
										    <div class="col-md-12 col-sm-12 col-xs-12">
												<div class="Branch" style="text-align:left; padding-left:15px;">
													<h1 style="text-align:center;">Holiday</h1>
												</div>
											</div>
											<div class="col-md-12 col-sm-12 col-xs-12 checkboxbox">
											    <div class="row">
											     <?php
												           $myStringh = $emp->holidays;
                                                            $arrayh =explode(",",$myStringh); ?>
                                                            
												             @foreach($holiday as $lan1)
												            <div class="col-md-4"><input type="checkbox"  id="holiday_{{$lan1->holiday_name}}" 
												            <?php foreach($arrayh as $arr){ if($arr==$lan1->holiday_name){?> checked <?php } } ?> 
												            name="holidays[]" value="{{$lan1->holiday_name}}"> 
												            <label class="fsc-form-label" for="holiday_{{$lan1->holiday_name}}"> {{$lan1->holiday_name}}</label>
												            </div>
												            @endforeach
											
										
										    </div>
										    </div>
										    	<?php
										    }
										    ?>
											<div class="col-md-12 col-sm-12 col-xs-12">
												<div class="Branch" style="text-align:left; padding-left:15px;">
													<h1 class="text-center">Notes</h1>
												</div>
											</div>
											<br>
											<div class="col-md-12 col-sm-12 col-xs-12">
												<div class="input_fields_wrap_notes">
													<?php $l=1; $notecon=count($admin_notes);?>@if($notecon!=NULL) @foreach($admin_notes as $notes)
													<input name="noteid[]" value="{{$notes->id}}" type="hidden" placeholder="" id="noteid" class="textonly form-control">
													<div class="form-group">
														<label class="control-label col-md-3">Note
															<?php echo $l; $l++;?>:</label>
														<div class="col-md-6">
															<input name="adminnotes[]" value="{{$notes->notes}}" type="text" placeholder="Create Note" id="adminnotes" class="textonly form-control">
														</div>
														<input type="hidden" value="{{ucfirst($emp->type)}}" name="go">@if($l==2)
														<div class="col-md-1"> <a class="btn btn-primary" onclick="education_field_note();"> Add</a>
														</div>@else
														<div class="col-md-1"> <a href="#myModalnote_{{$notes->id}}" id="add_row_note" role="button" class="btn btn-danger remove_note" title="Remove field" data-toggle="modal"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span></a>
														</div>@endif</div>@endforeach @else
													<input name="noteid[]" value="" type="hidden" placeholder="" id="noteid" class="textonly form-control">
													<div class="form-group">
														<label class="control-label col-md-3">Note :</label>
														<div class="col-md-6">
															<input name="adminnotes[]" value="" type="text" placeholder="Create Note" id="adminnotes" class="textonly form-control">
														</div>
														<div class="col-md-1"> <a class="btn btn-primary" onclick="education_field_note();"> Add</a>
														</div>@if($l==2) @else @endif</div>@endif</div>
												<div id="input_fields_wrap_notes"></div>
											</div>
										</div>
										<div class="tab-pane fade in active" id="tab1primary">
											<div class="col-md-12">
												<div class="Branch">
													<h1>General Information</h1>
												</div>
												<div class="form-group {{ $errors->has('type') ? ' has-error' : '' }}">
													<label class="control-label col-md-3">Type :</label>
													<div class="col-md-3">
														<div class="row">
															<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown">
																	<select name="types" id="type" class="form-control">
																	    <option value="">Select</option>
																	    <option value="user" @if($emp->type=='user') selected @endif>User</option>
																	    <option value="employee" @if($emp->type=='employee') selected @endif>Employee</option>
																	</select>
																</div>
															</div>
														</div>
													</div>
													
													
													<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<label class="fsc-form-label control-label">Status :</label>
															</div>
															<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<select name="check" @if($emp->check=='1') class="form-control fsc-input Green" @endif @if($emp->check=='0') class="form-control fsc-input Blue" @endif id="check" >
																	<option value="0" class="Red" @if($emp->check=='0') selected @endif>In-Active</option>
																	<option class="Green" value="1" @if($emp->check=='1') selected @endif>Active</option>
																</select>
															</div>
													
													
												</div>
												
												<div class="form-group {{ $errors->has('employee_id') ? ' has-error' : '' }}">
													<label class="control-label col-md-3">{{ucfirst($emp->type)}} ID :</label>
													<div class="col-md-3">
														<div class="row">
															<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
																<input type="text" class="form-control fsc-input" name="employee_id" placeholder="GUA-999-9999" id="employee_id" value="{{$emp->employee_id}}">@if ($errors->has('employee_id'))	<span class="help-block">
														<strong>{{ $errors->first('employee_id') }}</strong>
														</span>
																@endif @if($emp->check=='0')
																<input name="password1" value="<?php echo mt_rand();?>" class="form-control fsc-input" id="password1" readonly="" type="hidden">@endif
														</div>
													</div>
													</div>
													
													<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<label class="fsc-form-label control-label">Represent :</label>
															</div>
															<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<select name="team" class="form-control fsc-input">
																    <option value="">Select</option>
																    <option value="Team"  @if($emp->team=='Team') selected @endif>Team</option>
																	
																	<option value="Team - A"  @if($emp->team=='Team - A') selected @endif>Team - A</option>
																	<option value="Team - B"  @if($emp->team=='Team - B') selected @endif>Team - B</option>
																	<option value="Team - C"  @if($emp->team=='Team - C') selected @endif>Team - C</option>
																	
															        <option value="Team - D"  @if($emp->team=='Team - D') selected @endif>Team - D</option>
																	<option value="Team - R-2-A"  @if($emp->team=='Team - R-2-A') selected @endif>Team - R-2-A</option>
																	<option value="Team - R-2-B"  @if($emp->team=='Team - R-2-B') selected @endif>Team - R-2-B</option>
																	<option value="Team - R-2-C"  @if($emp->team=='Team - R-2-C') selected @endif>Team - R-2-C</option>
																	<option value="Team - R-2-D"  @if($emp->team=='Team - R-2-D') selected @endif>Team - R-2-D</option>
																	<option value="Temp"  @if($emp->team=='Temp') selected @endif>Temp</option>
																	
																</select>
															</div>
																
															
													
												</div>
												<div class="form-group {{ $errors->has('firstName') ? ' has-error' : '' }}{{ $errors->has('middleName') ? ' has-error' : '' }}{{ $errors->has('lastName') ? ' has-error' : '' }}">
													<label class="control-label col-md-3">Name :</label>
													<div class="col-md-7">
														<div class="row">
															<div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin">
																<select class="form-control fsc-input" id="nametype" name="nametype">
																	<option value="mr" @if($emp->nametype=='mr') selected @endif>Mr.</option>
																	<option value="mrs" @if($emp->nametype=='mrs') selected @endif>Mrs.</option>
																	<option value="miss" @if($emp->nametype=='miss') selected @endif>Miss.</option>
																</select>
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input " id="firstName" name="firstName" placeholder="First" value="{{$emp->firstName}}">@if ($errors->has('firstName'))	<span class="help-block">
														<strong>{{ $errors->first('firstName') }}</strong>
														</span>
																@endif</div>
															<div class="col-lg-1 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<div class="row">
																	<input type="text" maxlength="1" class="form-control fsc-input " id="middleName" name="middleName" placeholder="M" value="{{$emp->middleName}}">
																</div>@if ($errors->has('middleName'))	<span class="help-block">
														<strong>{{ $errors->first('middleName') }}</strong>
														</span>
																@endif
																</div>
															<div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input" id="lastName" name="lastName" value="{{$emp->lastName}}" placeholder="Last">
																<input type="hidden" class="form-control fsc-input" id="type" name="type" value="{{$emp->type}}" placeholder="Last">@if ($errors->has('lastName'))	<span class="help-block">
														<strong>{{ $errors->first('lastName') }}</strong>
														</span>
																@endif
																</div>
														</div>
													</div>
												</div>
												<div class="form-group {{ $errors->has('address1') ? ' has-error' : '' }}">
													<label class="control-label col-md-3">Address 1 :</label>
													<div class="col-md-7">
														<input type="text" placeholder="Address 1" class="form-control fsc-input" name="address1" id="address1" value="{{$emp->address1}}">@if ($errors->has('address1'))	<span class="help-block">
												<strong>{{ $errors->first('address1') }}</strong>
												</span>
														@endif
														</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Address 2 :</label>
													<div class="col-md-7">
														<input type="text" placeholder="Address 2" class="form-control fsc-input" name="address2" id="address2" value="{{$emp->address2}}">
													</div>
												</div>
												<div class="form-group {{ $errors->has('countryId') ? ' has-error' : '' }}">
													<label class="control-label col-md-3">Country :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown">
																	<select name="countryId" id="countries_states1" class="form-control fsc-input bfh-countries" data-country="{{$emp->countryId}}"></select>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('stateId') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }} ">
													<label class="control-label col-md-3">City / State / Zip :</label>
													<div class="col-md-7">
														<div class="row">
															<div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input textonly" id="city" name="city" placeholder="City" value="{{$emp->city}}">@if ($errors->has('city'))	<span class="help-block">
														<strong>{{ $errors->first('city') }}</strong>
														</span>
																@endif</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="stateId" id="stateId" class="form-control fsc-input  bfh-states" data-country="countries_states1" data-state="{{$emp->stateId}}"></select>@if ($errors->has('stateId'))	<span class="help-block">
															<strong>{{ $errors->first('stateId') }}</strong>
															</span>
																	@endif</div>
															</div>
															<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input zip" id="zip" name="zip" maxlength="6" value="{{$emp->zip}}" placeholder="Zip">@if ($errors->has('zip'))	<span class="help-block">
														<strong>{{ $errors->first('zip') }}</strong>
														</span>
																@endif</div>
														</div>
													</div>
												</div>
												<div class="form-group {{ $errors->has('telephoneNo1') ? ' has-error' : '' }} {{ $errors->has('telephoneNo1Type') ? ' has-error' : '' }} ">
													<label class="control-label col-md-3">Personal Telephone:</label>
													<div class="col-md-7">
														<div class="row">
															<div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input bfh-phone" data-country="countries_states1" id="telephoneNo1" name="telephoneNo1" placeholder="(999) 999-9999" value="{{$emp->telephoneNo1}}">@if ($errors->has('telephoneNo1'))	<span class="help-block">
														<strong>{{ $errors->first('telephoneNo1') }}</strong>
														</span>
																@endif</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="telephoneNo1Type" id="telephoneNo1Type" class="form-control fsc-input">
																		<option value='Home' @if($emp->telephoneNo1Type=='Home') selected @endif>Home</option>
																		<option value='Mobile' @if($emp->telephoneNo1Type=='Mobile') selected @endif>Mobile</option>
																		<option value='Office' @if($emp->telephoneNo1Type=='Office') selected @endif>Office</option>
																		<option value='Other' @if($emp->telephoneNo1Type=='Other') selected @endif>Other</option>
																		<option value='Work' @if($emp->telephoneNo1Type=='Work') selected @endif>Work</option>
																	</select>@if ($errors->has('telephoneNo1Type'))	<span class="help-block">
															<strong>{{ $errors->first('telephoneNo1Type') }}</strong>
															</span>
																	@endif</div>
															</div>
															<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input zip"  maxlength="5" @if($emp->telephoneNo1Type=='Office') @else readonly @endif id="ext1" name="ext1" value="{{$emp->ext1}}" placeholder="Ext"></div>
														</div>
													</div>
												</div>
												<div class="form-group {{ $errors->has('telephoneNo2') ? ' has-error' : '' }} {{ $errors->has('telephoneNo2Type') ? ' has-error' : '' }} ">
													<label class="control-label col-md-3">FSC Telephone:</label>
													<div class="col-md-7">
														<div class="row">
															<div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input bfh-phone" data-country="countries_states1" id="telephoneNo2" name="telephoneNo2" placeholder="(999) 999-9999" value="{{$emp->telephoneNo2}}">@if ($errors->has('telephoneNo2'))	<span class="help-block">
														<strong>{{ $errors->first('telephoneNo2') }}</strong>
														</span>
																@endif</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="telephoneNo2Type" id="telephoneNo2Type" class="form-control fsc-input">
																		<option value='Home' @if($emp->telephoneNo2Type=='Home') selected @endif>Home</option>
																		<option value='Mobile' @if($emp->telephoneNo2Type=='Mobile') selected @endif>Mobile</option>
																		<option value='Office' @if($emp->telephoneNo2Type=='Office') selected @endif>Office</option>
																		<option value='Other' @if($emp->telephoneNo2Type=='Other') selected @endif>Other</option>
																		<option value='Work' @if($emp->telephoneNo2Type=='Work') selected @endif>Work</option>
																	</select>@if ($errors->has('telephoneNo2Type'))	<span class="help-block">
															<strong>{{ $errors->first('telephoneNo2Type') }}</strong>
															</span>
																	@endif</div>
															</div>
															<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input zip"  maxlength="5" @if($emp->telephoneNo2Type=='Office') @else readonly @endif id="ext2" name="ext2" value="{{$emp->ext2}}" placeholder="Ext"></div>
														</div>
													</div>
												</div>
												<div class="form-group {{ $errors->has('fax') ? ' has-error' : '' }}">
													<label class="control-label col-md-3">Fax :</label>
													<div class="col-md-7">
														<div class="row">
															<div class="col-lg-5 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown">
																	<input type="tel" class="form-control fsc-input bfh-phone" data-country="countries_states1" id="fax" name="fax" value="{{$emp->fax}}" placeholder="(999) 999-9999">
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Personal Email :</label>
													<div class="col-md-7">
														<input type="text" class="form-control fsc-input" id="email" readonly name="email" value="{{$emp->email}}" placeholder="Email">
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">FSC Email :</label>
													<div class="col-md-7">
														<input type="text" class="form-control fsc-input" id="fscemail"  name="fscemail" value="{{$emp->fscemail}}" placeholder="FSC Email">
													</div>
												</div>
												
												<div class="form-group {{ $errors->has('photo') ? ' has-error' : '' }}">
													<label class="control-label col-md-3">Picture :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
															    @if(empty($emp->photo))
															    <label class="file-upload btn btn-primary">
                              Browse for file ... <input name="photo" style="opecity:0" placeholder="Upload Service Image" id="photo" type="file">
                              </label>
                              @else
                              
																<div style="width:100px;height:100px; border: 1px solid whitesmoke ;text-align: center;position: relative" id="image">
																	<img width="100%" height="100%" id="preview_image_5" src="{{asset('public/employeeimage/')}}/{{$emp->photo}}" /> <i id="loading5" class="fa fa-spinner fa-spin fa-3x fa-fw" style="position: absolute;left: 10%;top:10%;display: none"></i>
																</div>
															
																<span style="position: absolute;top: 33px;left: 29px;background: #1d0000b3;padding: 5px;">
<a href="javascript:photo_upload()" style="text-decoration: none;"><i class="glyphicon glyphicon-edit"></i> Change</a>
																	<!--<a href="javascript:additional_attach_remo()" style="color: red;text-decoration: none;"><i class="glyphicon glyphicon-trash"></i> Remove</a>-->
																</span>
																<span><a class="btn btn-danger removeimage" href="{{route('employee.removeimage',$emp->id) }}">Remove</a></span>
																
																	@endif
																<input type="file" id="photo" style="display: none" />
																<input type="hidden" id="photo_name" />
																<input type="hidden" id="user_id11" value="{{$emp->id}}" />
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane fade" id="tab2primary">
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="Branch">
													<h1>Hiring Information2</h1>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Hire Date :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-form-col">
																<div class="dropdown" style="margin-top: 1%;">
																	<input name="hiremonth" type="text" value="{{$emp->hiremonth}}" id="hiremonth" class="form-control tttt date1">
																</div>
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-form-col">
																<label class="control-label">Termination Date :</label>
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-form-col">
																<input name="termimonth" type="text" value="{{$emp->termimonth}}" id="termimonth" class="form-control tttt date1">
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Note :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 fsc-form-col">
																<textarea name="tnote1" id="tnote1" class="form-control tttt fsc-input">{{$emp->tnote1}}</textarea>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group ">
													<label class="control-label col-md-3">Re-Hire Date :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<input name="rehiremonth" type="text" value="{{$emp->rehiremonth}}" id="rehiremonth" class="tttt form-control date1">
																</div>
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<label class="control-label">Termination Date :</label>
																</div>
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<input name="rehireyear" type="text" value="{{$emp->rehireyear}}" id="rehireyear" class="tttt form-control date1">
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group ">
													<label class="control-label col-md-3">Note :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
																<textarea name="tnote" id="tnote" class="form-control tttt fsc-input">{{$emp->tnote}}</textarea>
															</div>
														</div>
													</div>
												</div>
												<div class="Branch">
													<h1>Branch / Department Information</h1>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3 martop7">Branch City:</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="branch_city" id="branch_city" class="form-control tttt  fsc-input category">
																		<option value="">---Select---</option>@foreach($branch as $pos)
																		<option value="{{$pos->city}}" @if($emp->branch_city ==$pos->city) selected @endif>{{$pos->city}}</option>@endforeach</select>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Branch Name:</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
																<input type="text" readonly class="form-control tttt fsc-input" id="branch_name" name="branch_name" placeholder="" value="{{$emp->branch_name}}">
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Position :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="position" id="position" class="form-control tttt fsc-input">
																		<option value="">---Select Position---</option>@foreach($position as $pos)
																		<option value="{{$pos->id}}" @if($emp->position ==$pos->id) selected @endif>{{$pos->position}}</option>@endforeach</select>
																</div>
															</div>
														</div>
													</div>
													<div class="col-md-2">
														
															<input type="checkbox" class="tttt1" id="super" name="super" value="1" @if($emp->super =='1') checked @endif><label for="super"> Supervisor</label>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Note :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
																<textarea name="note" id="note" class="form-control tttt fsc-input">{{$emp->note}}</textarea>
															</div>
														</div>
													</div>
												</div>
												<div class="Branch">
													<h1>Review Information</h1>
												</div>
												<div class="review ">
													<div class="form-group">
														<div class="col-md-12">	<a href="javascript:void(0)" class="ad pull-right btn btn-primary tttt" style="margin:10px 0;position: absolute;right: 113px;top: 0px;"><i class="fa fa-plus" aria-hidden="true"></i> Add Review</a> 
														</div>
													</div>
													<?php $i=1; $j=1; $count=count($review1);?>@if($count!=null) @foreach($review1 as $re)
													<script>
														$(document).ready(function(){
														        $('#first_rev_day{{$re->id}}').on('keyup',function(){
														           var hiremonth = $('#hiremonth').val();
														           var reset1 = parseInt($('#first_rev_day{{$re->id}}').val()); //alert(reset);
														            var tt = hiremonth.split("-").reverse().join(" ");
														         var t = new Date(tt); 
														        // alert(reset1);
																t.setDate(t.getDate() + reset1);
																var month = "0"+(t.getMonth()+1);
																var date = "0"+t.getDate();
																const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June","July", "Aug", "Sept", "Oct", "Nov", "Dec"];
																const d = new Date();
																month = month.slice(-2);
																date = date.slice(-2);
																var date = monthNames[t.getMonth()]+"-"+date+"-"+t.getFullYear();
																if($(this).val() == '') { // check if value changed
														         $('#reviewmonth{{$re->id}}').val('');
																}
																else
																{
														           $('#reviewmonth{{$re->id}}').val(date);
																}
														        });
														    });
													</script>
													<div class="form-group">
														<label class="control-label col-md-3">
															<?php echo '('.$i.') '; $i++;?>Review Days :</label>
														<div class="col-md-6">
															<div class="row">
																<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																	<div class="dropdown" style="margin-top: 1%;">
																		<input type="text" class="form-control tttt fsc-input first_rev_day" maxlength="3" onkeypress="return isNumberKey(event)" name="first_rev_day[]" id="first_rev_day{{$re->id}}" value="{{$re->first_rev_day}}">
																	</div>
																</div>
																<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																	<div class="dropdown" style="margin-top: 1%;">
																		<label class="control-label">
																			<?php echo '('.$j.') '; $j++;?>Review Date :</label>
																	</div>
																</div>
																<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																	<div class="dropdown" style="margin-top: 1%;">
																		<input name="reviewmonth[]" type="text" value="{{$re->reviewmonth}}" id="reviewmonth{{$re->id}}" class="form-control tttt reviewmonth">
																		<input name="ree[]" type="hidden" value="{{$re->id}}" id="ree" class="form-control">
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="form-group">
														<label class="control-label col-md-3">Comments :</label>
														<div class="col-md-6">
															<div class="row">
																<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
																	<textarea name="hiring_comments[]" id="hiring_comments" class="form-control tttt fsc-input">{{$re->hiring_comments}}</textarea>
																</div>
															</div>
														</div>
													</div>@if($i == 2) @else
													<a href="#myModal{{$re->id}}" role="button" class="btn btn-danger remove pull-right" title="Add field" data-toggle="modal"> <i class="fa fa-trash-o" aria-hidden="true"></i> 
													</a>@endif @endforeach @else
													<div class="form-group">
														<label class="control-label col-md-3">Review Days :</label>
														<div class="col-md-6">
															<div class="row">
																<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																	<div class="dropdown" style="margin-top: 1%;">
																		<input type="text" class="form-control tttt fsc-input first_rev_day" onkeypress="return isNumberKey(event)" maxlength="3" name="first_rev_day[]" id="first_rev_day">
																	</div>
																</div>
																<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																	<div class="dropdown" style="margin-top: 1%;">
																		<label class="control-label">Review Date :</label>
																	</div>
																</div>
																<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																	<div class="dropdown" style="margin-top: 1%;">
																		<input name="reviewmonth[]" type="text" id="reviewmonth" class="form-control tttt reviewmonth">
																	</div>
																</div>
															</div>
														</div>
													</div>
													<input name="ree[]" type="hidden" value="" id="ree" class="form-control">
													<div class="form-group">
														<label class="control-label col-md-3">Comments :</label>
														<div class="col-md-6">
															<div class="row">
																<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
																	<textarea name="hiring_comments[]" id="hiring_comments" rows="1" class="form-control tttt fsc-input"></textarea>
																</div>
															</div>
														</div>
													</div>@endif
													<div class="review-1">
														<div class="review-2">
															<div class="input_fields_wrap_1">
										</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane fade " id="tab3primary">
										    <?php if($emp->type !='user')
										    {?>
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="Branch">
													<h1>Salary Information</h1>
												</div>
												<div class="form-group ">
													<label class="control-label col-md-3">Pay Method :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="pay_method" id="pay_method" class="form-control tttt">
																		<option value="Salary" @if($emp->pay_method=='Salary') selected @endif>Salary</option>
																		<option value="Hourly" @if($emp->pay_method=='Hourly') selected @endif>Hourly</option>
																	</select>
																</div>
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<label class="fsc-form-label">Pay Duration :</label>
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<select name="pay_frequency" id="pay_frequency" class="form-control tttt">
																	<option value="Weekly" @if($emp->pay_frequency=='Weekly') selected @endif>Weekly</option>
																	<option value="Bi-Weekly" @if($emp->pay_frequency=='Bi-Weekly') selected @endif>Bi-Weekly</option>
																	<option value="Bi-Monthly" @if($emp->pay_frequency=='Semi-Monthly') selected @endif>Semi-Monthly</option>
																	<option value="Monthly" @if($emp->pay_frequency=='Monthly') selected @endif>Monthly</option>
																</select>
															</div>
														</div>
													</div>
												</div>
												<div class="fieldGroup ">	<a href="javascript:void(0)" class="addMore pull-right"><i class="fa fa-plus" aria-hidden="true"></i> Add Pay</a>
											
													<?php $k=1 ; $in=count($info );?>@if($in!=null) @foreach($info as $in)
													<div id="field{{$in->id}}">
														<div class="form-group">
															<label class="control-label col-md-3">Pay Rate :</label>
															<div class="col-md-6">
																<div class="row">
																	<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																		<div class="dropdown" style="margin-top: 1%;">
																			<input name="pay_scale[]" value="{{$in->pay_scale}}" type="text" maxlength="10" id="pay_scale" class="form-control tttt pay_scale" />
																			<input name="employee[]" value="{{$in->id}}" type="hidden" id="employee" class="form-control" />
																		</div>
																	</div>
																	<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																		<label class="fsc-form-label">Effective Date :</label>
																	</div>
																	<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																		<input name="effective_date[]" value="{{$in->effective_date}}" type="text" id="effective_date{{$in->id}}" class="form-control date1 tttt" />
																	</div>
																</div>
															</div>
														</div>
														<div class="form-group">
															<label class="control-label col-md-3">Note :</label>
															<div class="col-md-6">
																<textarea id="fields" name="fields[]" class="form-control tttt fsc-input">{{$in->fields}}</textarea>
															</div>
														</div>
														<?php $k; $k++;?>@if($k == 2) @else
														<div class="form-group">
															<div class="col-md-12"><a href="#myModal1{{$in->id}}" role="button" class="btn btn-danger remove11 pull-right" data-toggle="modal"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
															</div>
														</div>@endif</div>@endforeach @else
													<div id="Pay Method">
														<div class="form-group">
															<label class="control-label col-md-3">Pay Rate :</label>
															<div class="col-md-6">
																<div class="row">
																	<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																		<div class="dropdown" style="margin-top: 1%;">
																			<input name="pay_scale[]" value="" type="text" id="pay_scale" maxlength="10" onkeypress="return isNumberKey(event)" class="form-control tttt pay_scale" />
																			<input name="employee[]" value="" type="hidden" id="employee" class="form-control" />
																		</div>
																	</div>
																	<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																		<label class="fsc-form-label">Effective Date :</label>
																	</div>
																	<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																		<input name="effective_date[]" value="" type="text" id="effective_date" class="form-control date1 tttt" />
																	</div>
																</div>
															</div>
														</div>
														<div class="form-group">
															<label class="control-label col-md-3">Note :</label>
															<div class="col-md-6">
																<textarea id="fields" name="fields[]" class="form-control fsc-input tttt"></textarea>
															</div>
														</div>
													</div>@endif</div>
											</div>
											<?php
										    }
										    ?>
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
												<div class="Branch">
													<h1>Taxes Information</h1>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Filling Status :</label>
													<div class="col-md-6">
														<select name="filling_status" id="filling_status" class="form-control tttt">
															<option value="Single" @if($emp->filling_status=='Single') selected @endif>Single</option>
															<option value="Married File Jointly" @if($emp->filling_status=='Married File Jointly') selected @endif>Married File Jointly</option>
															<option value="Married File Separately" @if($emp->filling_status=='Married File Separately') selected @endif>Married File Separately</option>
															<option value="Head of Household" @if($emp->filling_status=='Head of Household') selected @endif>Head of Household</option>
														</select>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Federal Claim :</label>
													<div class="col-md-8">
														<div class="row">
															<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<input name="fedral_claim" value="{{$emp->fedral_claim}}" maxlength="3" onkeypress="return isNumberKey(event)" type="text" id="fedral_claim" onkeypress="return isNumberKey(event)" class="form-control tttt" />
																</div>
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<label class="fsc-form-label martop7">Additional Withholding :</label>
															</div>
															<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
																<input name="additional_withholding" value="{{$emp->additional_withholding}}" type="text" id="additional_withholding" class="form-control tttt" />
															</div>
															<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
																<center>
																<div class="dropdown" style="margin-top: 1%;">
																	<label class="file-upload btn btn-primary">Browse for file ...
																		<input name="additional_attach" style="opecity:0" placeholder="Upload Service Image"  type="file">
																	</label>
																	<input name="file_name_2" placeholder="Upload  Image" value="{{$emp->additional_attach}}" 
																	class="form-control fsc-input" id="" type="hidden">	<span>
															{{ $emp->additional_attach }}
															</span>
																</div>
																</center>
															</div>
															
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">State Claim :</label>
													<div class="col-md-8">
														<div class="row">
															<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<input name="state_claim" value="{{$emp->state_claim}}" maxlength="3" type="text" id="state_claim" onkeypress="return isNumberKey(event)" class="form-control tttt" />
																</div>
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<label class="fsc-form-label martop7">Additional Withholding :</label>
															</div>
															<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
																<input name="additional_withholding_1" value="{{$emp->additional_withholding_1}}" type="text" id="additional_withholding_1" class="form-control tttt" />
															</div>
															
															
																<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
																<center>
																<div class="dropdown" style="margin-top: 1%;">
																	<label class="file-upload btn btn-primary">Browse for file ...
																		<input name="additional_attach_1" style="opecity:0" placeholder="Upload  Image" id="" type="file">
																	</label>
																	<input name="file_name_1" placeholder="Upload  Image" value="{{$emp->additional_attach_1}}" class="form-control fsc-input" 
																	id="file_name_1" type="hidden">	<span>
															{{ $emp->additional_attach_1 }}
															</span>
																	</div>
																</center>
															</div>
														
														</div>
													</div>
													
												
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Local Claim :</label>
													<div class="col-md-8">
														<div class="row">
															<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<input name="local_claim" value="{{$emp->local_claim}}" maxlength="3" type="text" id="local_claim" class="form-control tttt" />
																</div>
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<label class="fsc-form-label martop7">Additional Withholding :</label>
															</div>
															<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
																<input name="additional_withholding_2" value="{{$emp->additional_withholding_2}}" type="text" id="additional_withholding_2" class="form-control tttt" />
															</div>
															
															<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
																<center>
																<div class="dropdown" style="margin-top: 1%;">
																	<label class="file-upload btn btn-primary">Browse for file ...
																		<input name="additional_attach_2" style="opecity:0" placeholder="Upload  Image" id="" type="file">
																	</label>
																	<input name="file_name" placeholder="Upload  Image" value="{{$emp->additional_attach_2}}" class="form-control fsc-input" 
																	id="file_name" type="hidden"></div>
																	<span>{{$emp->additional_attach_2}}</span>
																</center>
															</div>
														
														</div>
													</div>
													
												
												</div>
											</div>
										</div>
										<div class="tab-pane fade" id="tab4primary">
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="Branch">
													<h1>Personal Information</h1>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Gender :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-md-6">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="gender" id="gender" class="form-control fsc-input">
																		<option value="">Select</option>
																		<option value="Male" @if($emp->gender=='Male') selected @endif>Male</option>
																		<option value="Female" @if($emp->gender=='Female') selected @endif>Female</option>
																	</select>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Marital Status :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-md-6">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="marital" id="marital" class="form-control fsc-input">
																		<option value="">Select</option>
																		<option value="Married" @if($emp->marital=='Married') selected @endif>Married</option>
																		<option value="UnMarried" @if($emp->marital=='UnMarried') selected @endif>UnMarried</option>
																	</select>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Date of Birth :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-md-6">
																<div class="dropdown" style="margin-top: 1%;">
																	<input type="text" class="form-control date1 fsc-input" name="month" id="month" value="{{$emp->month}}">
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
												    <label class="control-label col-md-3">Languages Known:</label>
												    <div class="col-md-6 langcheckbox"> 
												        <div class="row">
												     <?php
												           $myString = $emp->languages;
$array =explode(",",$myString); ?>
												             @foreach($language as $lan1)
												            <div class="col-md-4"><input type="checkbox"  id="lanbengali_{{$lan1->language_name}}" <?php foreach($array as $arr){ if($arr==$lan1->language_name){?> checked <?php } } ?> name="languages[]" value="{{$lan1->language_name}}"> <label class="fsc-form-label" for="lanbengali_{{$lan1->language_name}}"> {{$lan1->language_name}}</label></div>
												            @endforeach
												        </div>
												       
												    </div>
												   
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">ID Proof 1 :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="pf1" class="form-control fsc-input" id="pf1">
																		<option value="">Select</option>
																		<option value="State ID" @if($emp->pf1=='State ID') selected @endif>State ID</option>
																		<option value="Voter Id" @if($emp->pf1=='Voter Id') selected @endif>Voter ID</option>
																		<option value="Driving Licence" @if($emp->pf1=='Driving Licence') selected @endif>Driving Licence</option>
																		<option value="Pan Card" @if($emp->pf1=='DPan Card') selected @endif>Pan Card</option>
																		<option value="Pass Port" @if($emp->pf1=='Pass Port') selected @endif>Pass Port</option>
																	</select>
																</div>
															</div>
															
															
															<div class="col-md-6">
														<div class="row">
															<div class="col-lg-7 col-md-12 col-sm-12 col-xs-12 {{ $errors->has('pfid1') ? ' has-error' : '' }}">
																<div class="dropdown" style="margin-top: 1%;">
																	<label class="file-upload btn btn-primary">Browse for file ...
																		<input name="pfid1" style="opecity:0" placeholder="Upload  Image" id="" type="file">
																	</label>
																	<input name="pfid1_name" placeholder="Upload Image" value="{{$emp->pfid1}}" class="form-control fsc-input" 
																	id="" type="hidden"><span>
															<strong>{{ $emp->pfid1 }}</strong>
															</span>
																	</div>
															</div>
														</div>
													</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">ID Proof 2 :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="pf2" class="form-control fsc-input" id="pf2">
																		<option value="">Select</option>
																		<option value="State ID" @if($emp->pf2=='State ID') selected @endif>State ID</option>
																		<option value="Voter Id" @if($emp->pf2=='Voter Id') selected @endif>Voter ID</option>
																		<option value="Driving Licence" @if($emp->pf2=='Driving Licence') selected @endif>Driving Licence</option>
																		<option value="Pan Card" @if($emp->pf2=='DPan Card') selected @endif>Pan Card</option>
																		<option value="Pass Port" @if($emp->pf2=='Pass Port') selected @endif>Pass Port</option>
																	</select>
																</div>
															</div>
														<div class="col-md-6">
														<div class="row">
															<div class="col-lg-7 col-md-12 col-sm-12 col-xs-12 {{ $errors->has('pfid2') ? ' has-error' : '' }}">
																<div class="dropdown" style="margin-top: 1%;">
																	<label class="file-upload btn btn-primary">Browse for file ...
																		<input name="pfid2" style="opecity:0" placeholder="Upload  Image" id="" type="file">
																	</label>
																	<input name="pfid2_name" placeholder="Upload Image" value="{{$emp->pfid2}}" class="form-control fsc-input" 
																	id="" type="hidden"><span>
															<strong>{{ $emp->pfid2 }}</strong>
															</span>
																	</div>
															</div>
														</div>
													</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Resume :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 {{ $errors->has('resume') ? ' has-error' : '' }}">
																<div class="dropdown" style="margin-top: 1%;">
																	<label class="file-upload btn btn-primary">Browse for file ...
																		<input name="resume" style="opecity:0" placeholder="Upload Service Image" id="resume" type="file">
																	</label>
																	<input name="resume_1" placeholder="Upload Service Image" value="{{$emp->resume}}" class="form-control fsc-input" id="resume_1" type="hidden">@if ($errors->has('resume'))	<span class="help-block">
															<strong>{{ $errors->first('resume') }}</strong>
															</span>
																	@endif</div>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Type of Agreement :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="type_agreement" class="form-control fsc-input" id="type_agreement">
																		<option value="">Select</option>
																		<option value="Hiring Letter" @if($emp->type_agreement=='Hiring Letter') selected @endif>Hiring Letter</option>
																		<option value="Employment Agreement" @if($emp->type_agreement=='Employment Agreement') selected @endif>Employment Agreement</option>
																	</select>
																</div>
															</div>
															<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 {{ $errors->has('agreement') ? ' has-error' : '' }}">
																<div class="dropdown" style="margin-top: 1%;">
																	<label class="file-upload btn btn-primary">Browse for file ...
																		<input name="agreement" placeholder="Upload Service Image" class="form-control fsc-input" id="agreement" type="file">
																	</label>
																	<input name="agreement_1" value="{{$emp->agreement}}" placeholder="Upload Service Image" class="form-control fsc-input" id="agreement_1" type="hidden">
																	<img src="{{asset('public/agreement')}}/{{$emp->agreement}}" alt="" id="blah-3" alt="your image" style="margin-top:10px;width:69px;">
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="Branch">
													<h1>Emergency Contact Info</h1>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Contact Person Name :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input textonly" id="firstName_1" name="firstName_1" placeholder="First" value="{{$emp->firstName_1}}">
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" maxlength="1" class="form-control fsc-input textonly" id="middleName_1" name="middleName_1" placeholder="Middle" value="{{$emp->middleName_1}}">
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input textonly" id="lastName_1" name="lastName_1" value="{{$emp->lastName_1}}" placeholder="Last">
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Address 1 :</label>
													<div class="col-md-6">
														<input type="text" placeholder="Address 1" class="form-control fsc-input" name="address11" id="address11" value="{{$emp->address11}}">
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Address 2:</label>
													<div class="col-md-6">
														<input type="text" class="form-control fsc-input" name="eaddress1" id="eaddress1" value="{{$emp->eaddress1}}">
														<input type="hidden" class="form-control fsc-input" name="status" id="status" value="{{$emp->status}}">
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">City/State/Zip :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control textonly fsc-input" id="ecity" name="ecity" placeholder="City" value="{{$emp->ecity}}">
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="estate" id="estate" class="form-control fsc-input bfh-states" data-country="countries_states1"></select>
																</div>
															</div>
															<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input zip" id="ezipcode" maxlength="5" name="ezipcode" value="{{$emp->ezipcode}}" placeholder="Zip">
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Telephone 1 :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input phone" id="etelephone1" name="etelephone1" placeholder="(000) 000-0000" value="{{$emp->etelephone1}}">
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="eteletype1" id="eteletype1" class="form-control fsc-input">
																		<option value="Mobile" @if($emp->eteletype1=='Mobile') selected @endif>Mobile</option>
																		<option value="Resident" @if($emp->eteletype1=='Resident') selected @endif>Resident</option>
																		<option value="Office" @if($emp->eteletype1=='Office') selected @endif>Work</option>
																		<option value="Other" @if($emp->eteletype1=='Other') selected @endif>Other</option>
																	</select>
																</div>
															</div>
															<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input zip"  maxlength="5" value="{{$emp->eext1}}" readonly id="eext1" name="eext1" placeholder="Ext">
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Telephone 2 :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input phone" id="etelephone2" name="etelephone2" placeholder="(000) 000 0000" value="{{$emp->etelephone2}}">
															</div>
															<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
																<div class="dropdown" style="margin-top: 1%;">
																	<select name="eteletype2" id="eteletype2" class="form-control fsc-input">
																		<option value="Mobile" @if($emp->eteletype1=='Mobile') selected @endif>Mobile</option>
																		<option value="Resident" @if($emp->eteletype1=='Resident') selected @endif>Resident</option>
																		<option value="Office" @if($emp->eteletype1=='Office') selected @endif>Work</option>
																		<option value="Other" @if($emp->eteletype1=='Other') selected @endif>Other</option>
																	</select>
																</div>
															</div>
															<div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
																<input type="text" class="form-control fsc-input zip"  maxlength="5" value="{{$emp->eext2}}" readonly id="eext2" name="eext2" placeholder="Ext">
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Fax :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-md-5">
																<input type="text" class="form-control fsc-input phone" placeholder="(000) 000 0000" name="efax" id="efax" value="{{$emp->efax}}">
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">E-mail :</label>
													<div class="col-md-6">
														<input type="text" class="form-control fsc-input" name="eemail" id="eemail" value="{{$emp->eemail}}">
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Relationship :</label>
													<div class="col-md-6">
														<input type="text" class="form-control fsc-input" name="relation" id="relation" value="{{$emp->relation}}">
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Note For Emergency :</label>
													<div class="col-md-6">
														<textarea name="comments1" id="comments1" rows="1" class="form-control fsc-input">{{$emp->comments1}}</textarea>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane fade" id="tab5primary">
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="Branch">
													<h1>Security Information</h1>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">User Name :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-md-12">
																<input id="uname" class="form-control fsc-input" placeholder="User Name" value="{{$emp->email}}" readonly="" name="uname" type="text">
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Password :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-md-6">
																<input placeholder="Password" class="form-control fsc-input" id="password" name="password" value="@if(empty($empfsc->newpassword)) @else {{$empfsc->newpassword}} @endif" readonly="" type="password"> <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password"></span>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Reset Days :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-md-3">
																<select name="reset" id="reset" class="form-control fsc-input disabledd" readonly="">
																	<option value="30" @if($emp->reset=='30') selected @endif>30</option>
																	<option value="60" @if($emp->reset=='60') selected @endif>60</option>
																	<option value="90" @if($emp->reset=='90') selected @endif>90</option>
																	<option value="120" @if($emp->reset=='120') selected @endif>120</option>
																</select>
															</div>
															<div class="col-md-3">
																<input name="reset_date" id="reset_date" value="@if(empty($empfsc->enddate)) @else {{$empfsc->enddate}} @endif" class="form-control fsc-input" readonly="">
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Question 1 :</label>
													<div class="col-md-6">
														<select name="question1" id="question1" class="form-control fsc-input disabledd" readonly="">
															<option value="">Select</option>
															<option value="What was your favorite place to visit as a child?">What was your favorite place to visit as a child?</option>
															<option value="Who is your favorite actor, musician, or artist?">Who is your favorite actor, musician, or artist?</option>
															<option value="What is the name of your favorite pet?">What is the name of your favorite pet?</option>
															<option value="In what city were you born?" selected="selected">In what city were you born?</option>
															<option value="What is the name of your first school?">What is the name of your first school?</option>
														</select>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Answer 1 :</label>
													<div class="col-md-6">
														<input name="answer1" value="{{$emp->answer1}}" placeholder="" class="form-control fsc-input" id="answer1" readonly="" type="text">
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Question 2 :</label>
													<div class="col-md-6">
														<select name="question2" id="question2" class="form-control fsc-input disabledd" readonly="">
															<option value="">Select</option>
															<option value="What is your favorite movie?">What is your favorite movie?</option>
															<option value="What was the make of your first car?">What was the make of your first car?</option>
															<option value="What is your favorite color?" selected="selected">What is your favorite color?</option>
															<option value="What is your father's middle name?">What is your fathers middle name?</option>
															<option value="What is the name of your first grade teacher?">What is the name of your first grade teacher?</option>
														</select>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Answer 2 :</label>
													<div class="col-md-6">
														<input name="answer2" value="{{$emp->answer2}}" placeholder="" class="form-control fsc-input" id="answer2" readonly="" type="text">
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Question 3 :</label>
													<div class="col-md-6">
														<select name="question3" id="question3" class="form-control fsc-input disabledd" readonly="">
															<option value="">Select</option>
															<option value="What was your high school mascot?">What was your high school mascot?</option>
															<option value="Which is your favorite web browser?">Which is your favorite web browser?</option>
															<option value="In what year was your father born?">In what year was your father born?</option>
															<option value="What is the name of your favorite childhood friend?" selected="selected">What is the name of your favorite childhood friend?</option>
															<option value="What was your favorite food as a child?">What was your favorite food as a child?</option>
														</select>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Answer 3 :</label>
													<div class="col-md-6">
														<input name="answer3" value="{{$emp->answer3}}" placeholder="" class="form-control fsc-input" id="answer3" readonly="" type="text">
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane fade" id="tab6primary">
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="Branch">
													<h1>Coming Soon..</h1>
												</div>
											</div>
										</div>
										<div class="tab-pane fade" id="tab7primary">
											<div class="col-md-12">
												<div class="Branch">
													<h1>User Rights</h1>
												</div>
												<div class="usergihtsbox">
												    <ul class="nav nav-tabs" style="border:0px!important; background:none!important">
                                                                <li class="active"><a data-toggle="tab" href="#utab1">Client Management</a></li>
                                                                <li><a data-toggle="tab" href="#utab2">Work Management</a></li>
                                                                <li><a data-toggle="tab" href="#utab3">Employee Management</a></li>
                                                                <li><a data-toggle="tab" href="#utab4">Report</a></li>
                                                                <li><a data-toggle="tab" href="#utab5">Technical Support</a></li>
                                                              </ul>
                                                        
                                                              <div class="tab-content">
                                                                <div id="utab1" class="tab-pane fade in active">
                                                                    <div class="userpermissionbox">
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Client Edit / View</label></div>
                                                                             <div class="col-md-9">
                                                                                   <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess" name="editaccess" value="Edit" class="check" > <label for="addaccess" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess" name="editaccess" value="Edit" class="check" > <label for="editaccess"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess" name="updateaccess" value="Edit" class="check" > <label for="updateaccess" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                          <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">View Addressbook</label></div>
                                                                             <div class="col-md-9">
                                                                                  <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess01" name="editaccess" value="Edit" class="check" > <label for="addaccess01" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess01" name="editaccess" value="Edit" class="check" > <label for="editaccess01"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess01" name="updateaccess" value="Edit" class="check" > <label for="updateaccess01" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess01" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess01" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                     </div>
                                                                        <div class="clear"></div>
                                                                   
                                                                </div>
                                                                <div id="utab2" class="tab-pane fade">
                                                                     <div class="userpermissionbox">
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Work New</label></div>
                                                                             <div class="col-md-9">
                                                                                  <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess1" name="editaccess" value="Edit" class="check" > <label for="addaccess1" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess1" name="editaccess" value="Edit" class="check" > <label for="editaccess1"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess1" name="updateaccess" value="Edit" class="check" > <label for="updateaccess1" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess1" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess1" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                          <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Work To Do</label></div>
                                                                             <div class="col-md-9">
                                                                                 <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess2" name="editaccess" value="Edit" class="check" > <label for="addaccess2" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess2" name="editaccess" value="Edit" class="check" > <label for="editaccess2"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess2" name="updateaccess" value="Edit" class="check" > <label for="updateaccess2" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess2" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess2" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                         
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Work Record</label></div>
                                                                             <div class="col-md-9">
                                                                                <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess3" name="editaccess" value="Edit" class="check" > <label for="addaccess3" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess3" name="editaccess" value="Edit" class="check" > <label for="editaccess3"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess3" name="updateaccess" value="Edit" class="check" > <label for="updateaccess3" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess3" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess3" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                         
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Work Status</label></div>
                                                                             <div class="col-md-9">
                                                                                 <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess4" name="editaccess" value="Edit" class="check" > <label for="addaccess4" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess4" name="editaccess" value="Edit" class="check" > <label for="editaccess4"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess4" name="updateaccess" value="Edit" class="check" > <label for="updateaccess4" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess4" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess4" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                         
                                                                         
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Work Submission</label></div>
                                                                             <div class="col-md-9">
                                                                                 <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess5" name="editaccess" value="Edit" class="check" > <label for="addaccess5" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess5" name="editaccess" value="Edit" class="check" > <label for="editaccess5"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess5" name="updateaccess" value="Edit" class="check" > <label for="updateaccess5" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess5" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess5" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                         
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Upload</label></div>
                                                                             <div class="col-md-9">
                                                                                 <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess6" name="editaccess" value="Edit" class="check" > <label for="addaccess6" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess6" name="editaccess" value="Edit" class="check" > <label for="editaccess6"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess6" name="updateaccess" value="Edit" class="check" > <label for="updateaccess6" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess6" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess6" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                         
                                                                         
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Task</label></label></div>
                                                                             <div class="col-md-9">
                                                                                 <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess7" name="editaccess" value="Edit" class="check" > <label for="addaccess7" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess7" name="editaccess" value="Edit" class="check" > <label for="editaccess7"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess7" name="updateaccess" value="Edit" class="check" > <label for="updateaccess7" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess7" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess7" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                         
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Message</label></div>
                                                                             <div class="col-md-9">
                                                                                 <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess8" name="editaccess" value="Edit" class="check" > <label for="addaccess8" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess8" name="editaccess" value="Edit" class="check" > <label for="editaccess8"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess8" name="updateaccess" value="Edit" class="check" > <label for="updateaccess8" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess8" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess8" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                         
                                                                         
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Calendar</label></label></div>
                                                                             <div class="col-md-9">
                                                                                 <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess9" name="editaccess" value="Edit" class="check" > <label for="addaccess9" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess9" name="editaccess" value="Edit" class="check" > <label for="editaccess9"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess9" name="updateaccess" value="Edit" class="check" > <label for="updateaccess9" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess9" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess9" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                         
                                                                     </div>
                                                                        <div class="clear"></div>
                                                                 
                                                                </div>
                                                                <div id="utab3" class="tab-pane fade">
                                                                      <div class="userpermissionbox">
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">FSC EE Schedule </label></div>
                                                                             <div class="col-md-9">
                                                                                   <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess010" name="editaccess" value="Edit" class="check" > <label for="addaccess010" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess020" name="editaccess" value="Edit" class="check" > <label for="editaccess020"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess030" name="updateaccess" value="Edit" class="check" > <label for="updateaccess030" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess040" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess040" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                          <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">FSC EE Leave Application</label></div>
                                                                             <div class="col-md-9">
                                                                                  <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess01" name="editaccess" value="Edit" class="check" > <label for="addaccess01" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess01" name="editaccess" value="Edit" class="check" > <label for="editaccess01"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess01" name="updateaccess" value="Edit" class="check" > <label for="updateaccess01" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess01" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess01" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                     </div>
                                                                        <div class="clear"></div>
                                                                  
                                                                </div>
                                                                <div id="utab4" class="tab-pane fade">
                                                                     <div class="userpermissionbox">
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Client Report  </label></div>
                                                                             <div class="col-md-9">
                                                                                   <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess001" name="editaccess" value="Edit" class="check" > <label for="addaccess001" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess002" name="editaccess" value="Edit" class="check" > <label for="editaccess002"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess003" name="updateaccess" value="Edit" class="check" > <label for="updateaccess003" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess004" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess004" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                          <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Work Report</label></div>
                                                                             <div class="col-md-9">
                                                                                  <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess0001" name="editaccess" value="Edit" class="check" > <label for="addaccess0001" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess0002" name="editaccess" value="Edit" class="check" > <label for="editaccess0002"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess0003" name="updateaccess" value="Edit" class="check" > <label for="updateaccess0003" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess0004" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess0004" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                          <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Employee Report</label></div>
                                                                             <div class="col-md-9">
                                                                                  <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess00001" name="editaccess" value="Edit" class="check" > <label for="addaccess00001" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess00002" name="editaccess" value="Edit" class="check" > <label for="editaccess00002"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess00003" name="updateaccess" value="Edit" class="check" > <label for="updateaccess00003" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess00004" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess00004" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                         
                                                                     </div>
                                                                        <div class="clear"></div>
                                                                        
                                                                        
                                                                 
                                                                </div>
                                                                <div id="utab5" class="tab-pane fade">
                                                                     <div class="userpermissionbox">
                                                                         <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Client Support   </label></div>
                                                                             <div class="col-md-9">
                                                                                   <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess001" name="editaccess" value="Edit" class="check" > <label for="addaccess001" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess002" name="editaccess" value="Edit" class="check" > <label for="editaccess002"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess003" name="updateaccess" value="Edit" class="check" > <label for="updateaccess003" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess004" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess004" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                          <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Employee Support</label></div>
                                                                             <div class="col-md-9">
                                                                                  <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess0001" name="editaccess" value="Edit" class="check" > <label for="addaccess0001" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess0002" name="editaccess" value="Edit" class="check" > <label for="editaccess0002"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess0003" name="updateaccess" value="Edit" class="check" > <label for="updateaccess0003" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess0004" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess0004" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                          <div class="row">
                                                                             <div class="col-md-3"><label class="perttl">Other Support</label></div>
                                                                             <div class="col-md-9">
                                                                                  <ul class="chkboxtab">
                                                                                 <li>
                                                                                    	<input type="checkbox" id="addaccess00001" name="editaccess" value="Edit" class="check" > <label for="addaccess00001" class="chklabel">Add</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="editaccess00002" name="editaccess" value="Edit" class="check" > <label for="editaccess00002"  class="chklabel">Edit</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="updateaccess00003" name="updateaccess" value="Edit" class="check" > <label for="updateaccess00003" class="chklabel">View</label>
                                                                                </li>
                                                                                <li>
                                                                                    	<input type="checkbox" id="deleteaccess00004" name="deleteaccess" value="Edit" class="check" > <label for="deleteaccess00004" class="chklabel">Delete</label>
                                                                                </li>
                                                                            </ul>
                                                                             </div>
                                                                         </div>
                                                                         
                                                                     </div>
                                                                        <div class="clear"></div>
                                                                        
                                                                  
                                                                </div>
                                                              </div>
                                                        												
                                                        </div>
												
												
												<div class="form-group">
													<label class="control-label col-md-3">Supervisor Name :</label>
													<div class="col-md-6">
														<div class="row">
															<div class="col-md-7">
																<select name="question3" id="question3" class="form-control fsc-input disabledd" readonly="">
																	<option value="">Select</option>
															
																	@foreach($super as $sup)
																	<option value="{{ $sup->username}}">{{ $sup->firstName.' '.$sup->middleName.' '.$sup->lastName}}</option>
																	@endforeach 
																	</select>
															</div>
														</div>
													</div>
												</div>
												<div class="form-group">
													<label class="control-label col-md-3">Access RIghts:</label>
													<div class="col-md-6">
													    <div class="row">
														<div class="col-md-6">
															
																<input type="checkbox" id="technical_support" name="technical_support" value="Technical Support" class="check" @if($emp->technical_support =='Technical Support') checked @endif> <label for="technical_support" style="text-align:center;float:left">Technical Support</label>
														</div>
														<div class="col-md-6">
															
																<input type="checkbox" id="timing_support" name="timing_support" value="Timing Support" class="check" @if($emp->timing_support =='Timing Support') checked @endif><label for="timing_support" style="text-align:center;float:left"> Timing Support</label>
														</div>
														<div class="col-md-6">
															
																<input type="checkbox" id="system_support" name="system_support" value="System Support" class="check" @if($emp->system_support =='System Support') checked @endif><label for="system_support" style="text-align:center;float:left"> System Support</label>
														</div>
														<div class="col-md-6">
															
																<input type="checkbox" id="other_support" name="other_support" value="Other Support" class="check" @if($emp->other_support =='Other Support') checked @endif><label for="other_support" style="text-align:center;float:left"> Other Support</label>
														</div>
														<div class="col-md-6">
														
																<input type="checkbox" id="timesheet" name="timesheet" value="Time Sheet" class="check" @if($emp->timesheet =='Time Sheet') checked @endif>	<label for="timesheet" style="text-align:center;float:left"> Time Sheet</label>
														</div>
													</div>
													</div>
												</div>
											</div>
										</div>
										<div class="tab-pane fade" id="tab8primary">
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="Branch">
													<h1>Employee Rules <?php echo 'aa'.$emp->read;?></h1>
													
												</div>
												<div class="responsibility-8">
													<div id="responsibility">
														<ul>@foreach($rules as $rule) @if($rule->type=='Rules')
															<li><b>{{$rule->title}} : </b>
																<br>{!!$rule->rules!!}</li>@endif @endforeach
															<li style="list-style:none !important;">
																<div class="checkbox">
																	
																		<input type="checkbox" id="terms" name="terms" value="2" disabled @if(empty($emp->read)) @else @if($emp->read=='2') checked @endif @endif> <span class="cr"><i class="cr-icon glyphicon glyphicon-ok" style="color: green;"></i></span>
																		<label style="float:left" for="terms">I read and acknowledge the rules of Financial Service Center and I will follow as per company's rule.</label>
																</div>
															</li>
														</ul>
														<input name="rulesdate" style="width: 160px;border: transparent;background: transparent;" value="@if($emp->rulesdate) {{date(" F-d-Y ",strtotime($emp->rulesdate))}} @else  @endif" class="form-control fsc-input" id="rulesdate" readonly="" type="hidden">
														<p style="text-align:center;font-weight:bold">@if($emp->rulesdate) Client Signature &nbsp;&nbsp;&nbsp; {{date("F-d-Y",strtotime($emp->rulesdate))}} @else @endif</p>
													</div>
												</div>
											</div>
											<style></style>
										</div>
										<div class="tab-pane fade" id="tab9primary">
											<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
												<div class="Branch">
													<h1>Work Responsibility</h1>
												</div>
												<div class="responsibility">
													<div class="form-group">
														<div class="col-md-12">
															<table id="example" class="table table-striped table-bordered customers" style="width:100%">
																<thead>
																	<tr>
																		<th>No.</th>
																		<th style="width:80%;">Responsibility</th>
																		<th style="width:20%;">Checked Date</th>
																		<th style="width:20%;">Checked</th>
																	</tr>
																</thead>
																<tbody>@foreach($rules as $rule) @if($rule->type=='Resposibilty' && $rule->employee_id==$emp->id)
																	<tr>
																		<td>{{$loop->index+1}}</td>
																		<td>{!!$rule->rules!!}</td>
																		<td>@if($rule->status=='2') checked @else Uncheck @endif</td>@if($rule->rulesdate) {{date("F-d-Y",strtotime($rule->rulesdate))}} @else @endif</td>
																	</tr>@endif @endforeach</tbody>
															</table>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="card-footer">
									<div class="col-sm-12">
										<div class="col-md-2 col-md-offset-3">@if($emp->clienttype=='client') @else
											<input class="btn_new_save btn-primary" type="submit" value="Save">@endif</div>
										<div class="col-md-2 row">	<a class="btn_new_cancel" href="{{url('fac-Bhavesh-0554/employees')}}">Cancel</a> 
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
<script src="https://cdn.rawgit.com/Eonasdan/bootstrap-datetimepicker/d004434a5ff76e7b97c8b07c01f34ca69e635d97/src/js/bootstrap-datetimepicker.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment-with-locales.js"></script>
<!-- copy of input fields group -->
<div class="form-group fieldGroupCopy" style="display: none;">
	<div>
		<input type="hidden" class="form-control fsc-input" name="employee[]" id="employee" value="">
		<div class="form-group">
			<label class="control-label col-md-3">Pay Rate :</label>
			<div class="col-md-6">
				<div class="row">
					<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
						<div class="dropdown" style="margin-top: 1%;">
							<input name="pay_scale[]" value="" type="text" id="pay_scale" maxlength="10" class="form-control pay_scale" />
						</div>
					</div>
					<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
						<label class="fsc-form-label">Effective Date :</label>
					</div>
					<div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
						<input name="effective_date[]" type="text" id="effective_date" class="form-control date1" />
					</div>
				</div>
			</div>
		</div>
		<div class="form-group">
			<label class="control-label col-md-3">Note :</label>
			<div class="col-md-6">
				<textarea id="fields" name="fields[]" class="form-control fsc-input"></textarea>
			</div>
		</div>
		<div class="form-group">
			<div class="col-md-12"><a href="javascript:void(0)" class="btn btn-danger remove pull-right"><i class="fa fa-trash-o" aria-hidden="true"></i></a>
			</div>
		</div>
	</div>
	<script>
		$(".date1").datepicker({
			autoclose: true,
	format: "mm/dd/yyyy",
			//endDate: "today"
		});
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
			$('.pay_scale').blur(function() {
			$(this).val('$' + $(this).getNum());
			});
		});
	</script>
</div>
<script>
	
		$("#computer_ip").mask("999.999.999.999");
</script>
<script>
	var date = $('#ext1').val({{$emp->ext1}});
	$('#telephoneNo1Type').on('change', function() {
	if(this.value=='Office' || this.value=='Work'){
	document.getElementById('ext1').removeAttribute('readonly');
	$('#ext1').val({{$emp->ext1}});
	}
	else{
	document.getElementById('ext1').readOnly =true;
	$('#ext1').val('');
	}
	})
</script>
<script>
	var dat1 = $('#ext2').val({{$emp->ext2}});
	$('#telephoneNo2Type').on('change', function() {
	if(this.value=='Office')
	{
	document.getElementById('ext2').removeAttribute('readonly');
	$('#ext2').val({{$emp->ext2}}); 
	}
	else
	{
	document.getElementById('ext2').readOnly =true;
	$('#ext2').val('');
	}
	})
</script>
<script>
	$('#eteletype2').on('change', function() {
	if(this.value=='Office' || this.value=='Work')
	{
	$('#eext2').val({{$emp->eext2}});
	document.getElementById('eext2').removeAttribute('readonly');
	}
	else
	{
	document.getElementById('eext2').readOnly =true;
	$('#eext2').val('');
	}
	})
</script>
<script>
	var dat2 = $('#eext1').val({{$emp->eext1}});
	$('#eteletype1').on('change', function() {
	if(this.value=='Office' || this.value=='Work')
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
	$('.date1').mask("99/99/9999", {placeholder: 'mm/dd/yyyy' });
</script>
<script>
	$(document).ready(function(){
	        $('#reset').on('change',function(){
	           var reset = parseInt($('#reset').val()); 
	           var date = new Date();
	         var t = new Date(); 
			//var n = $("#resetdays").val(); 
			//alert(offset);
			t.setDate(t.getDate() + reset);
			var month = "0"+(t.getMonth()+1);
			var date = "0"+t.getDate();
			
			const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June","July", "Aug", "Sept", "Oct", "Nov", "Dec"];
			const d = new Date();
			
			month = month.slice(-2);
			date = date.slice(-2);
			//var date = date +"/"+month+"/"+t.getFullYear();
			var date = monthNames[t.getMonth()]+"-"+date+"-"+t.getFullYear();
	           $('#reset_date').val(date);
	        });
	    });
</script>
<script>
	$(document).ready(function(){
	        $('#first_rev_day').on('keyup',function(){
	           var hiremonth = $('#hiremonth').val();
	           var reset1 = parseInt($('#first_rev_day').val()); //alert(reset);
	          var tt = hiremonth.split("-").reverse().join(" ");
	         var t = new Date(tt); 
	         
			t.setDate(t.getDate() + reset1);
			var month = "0"+(t.getMonth()+1);
			var date = "0"+t.getDate();
			const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June","July", "Aug", "Sept", "Oct", "Nov", "Dec"];
			const d = new Date();
			month = month.slice(-2);
			date = date.slice(-2);
			var date = monthNames[t.getMonth()]+"-"+date+"-"+t.getFullYear();
			if($(this).val() == '')
			{ // check if value changed
	         $('#reviewmonth').val('');
			}
			else
			{
	           $('#reviewmonth').val(date);
			}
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
	$('select').on('change', function() {
    $('#text1').val(this.value);
});
   jQuery(function($) {
  var input = $('input,textarea,select,checkbox');
  input.on('keydown', function() {
    var key = event.keyCode || event.charCode || event.which;

    if( key == 8 || key == 46 ){
   $('#text1').val(key);
    }
     else{   
         $('#text1').val(key);
     }
  });
  $(".check").click(function(){ //alert();
        $("#text1").val('121');
    });
    $(".check").click(function(){ //alert();
        $("#text1").prop("checked", false);
    });
  
});


  
    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
        var currentTab = $(e.target).text(); // get current tab
        var vf = $('#text1').val();//alert(vf);
        var current_tab = e.target;
        var previousTab = $(e.relatedTarget).text(); 
        var target = $(e.relatedTarget).attr("href");
        $('.no-button').eq(0).attr('href',target);
        var href = $('.no-button').attr('href');
       
     if(target==href){ 
        if(vf)
        {// alert('2');
         $("#alerts").modal({
		show: true,
	});
           
        } 
        else
        {
            
        }
     }
     else
     { 
     }
  
});

$(function() {

    $('#login-form-link').click(function(e) {
		$("#login-form").delay(100).fadeIn(100);
 		$("#register-form").fadeOut(100);
		$('#register-form-link').removeClass('active');
		$(this).addClass('active');
		e.preventDefault();
	});
	$('#register-form-link').click(function(e) {
		$("#register-form").delay(100).fadeIn(100);
 		$("#login-form").fadeOut(100);
		$('#login-form-link').removeClass('active');
		$(this).addClass('active');
		e.preventDefault();
	});

});


$(document).on('click', '.no-button', function () {
    var href = $(this).attr('href');
     var $link = $('li.active a[data-toggle="tab"]');
    $link.parent().removeClass('active');
    var tabLink = $link.attr('href');//alert(tabLink);
     $('#alerts').modal('hide');
    $('#myTab a[href="' + href + '"]').tab('show');
      
});
	}
	else
	{
	alert('Maximum '+maxGroup+' Persons are allowed.');
	}
	
	});
	//remove fields group
	$("body").on("click",".remove",function(){ 
	$(this).parents(".fieldGroup").remove();
	});
	});
</script>
<script>
	$(document).ready(function(){
	//group add limit
	var maxGroup = 120;
	//add more fields group
	$(".add").click(function(){
	if($('body').find('.responsibility').length < maxGroup){
	var fieldHTML = '<div class="responsibility">'+$(".fieldGroupCopy-2").html()+'</div>';
	$('body').find('.responsibility:last').after(fieldHTML);
	$('select').on('change', function() {
    $('#text1').val(this.value);
});
   jQuery(function($) {
  var input = $('input,textarea,select,checkbox');
  input.on('keydown', function() {
    var key = event.keyCode || event.charCode || event.which;

    if( key == 8 || key == 46 ){
   $('#text1').val(key);
    }
     else{   
         $('#text1').val(key);
     }
  });
  $(".check").click(function(){ //alert();
        $("#text1").val('121');
    });
    $(".check").click(function(){ //alert();
        $("#text1").prop("checked", false);
    });
  
});


  
    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
        var currentTab = $(e.target).text(); // get current tab
        var vf = $('#text1').val();//alert(vf);
        var current_tab = e.target;
        var previousTab = $(e.relatedTarget).text(); 
        var target = $(e.relatedTarget).attr("href");
        $('.no-button').eq(0).attr('href',target);
        var href = $('.no-button').attr('href');
       
     if(target==href){ 
        if(vf)
        {// alert('2');
         $("#alerts").modal({
		show: true,
	});
           
        } 
        else
        {
            
        }
     }
     else
     { 
     }
  
});

$(function() {

    $('#login-form-link').click(function(e) {
		$("#login-form").delay(100).fadeIn(100);
 		$("#register-form").fadeOut(100);
		$('#register-form-link').removeClass('active');
		$(this).addClass('active');
		e.preventDefault();
	});
	$('#register-form-link').click(function(e) {
		$("#register-form").delay(100).fadeIn(100);
 		$("#login-form").fadeOut(100);
		$('#login-form-link').removeClass('active');
		$(this).addClass('active');
		e.preventDefault();
	});

});


$(document).on('click', '.no-button', function () {
    var href = $(this).attr('href');
     var $link = $('li.active a[data-toggle="tab"]');
    $link.parent().removeClass('active');
    var tabLink = $link.attr('href');//alert(tabLink);
     $('#alerts').modal('hide');
    $('#myTab a[href="' + href + '"]').tab('show');
      
});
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
<script type="text/javascript">
	$(document).ready(function(){
		var maxField = 10; //Input fields increment limitation
		var addButton = $('.ad'); //Add button selector
		var x = 1;
		var y = <?php echo $count;?>;
		var z = x + y;
		var wrapper = $('.review-1'); //Input field wrapper 
	

		$(addButton).click(function(){ 	
			if(z < maxField){
			$(wrapper).append('<div class="review-2"><div class="input_fields_wrap_1"><div class="form-group"><label class="control-label col-md-3">('+z+') Review Days :</label><div class="col-md-6"><div class="row"><div class="col-lg-4 col-md-12 col-sm-12 col-xs-12"><div class="dropdown" style="margin-top: 1%;"><input name="ree[]" type="hidden" value="" id="ree" class="form-control"><input type="text"  maxlength="3" class="form-control fsc-input first_rev_day" name="first_rev_day[]" id="first_rev_day'+z+'" value=""></div></div><div class="col-lg-4 col-md-12 col-sm-12 col-xs-12"><div class="dropdown" style="margin-top: 1%;"><label class="control-label">('+z+') Review Date :</label></div></div><div class="col-lg-4 col-md-12 col-sm-12 col-xs-12"><div class="dropdown" style="margin-top: 1%;"><input name="reviewmonth[]"  type="text" value="" id="reviewmonth'+z+'" class="form-control reviewmonth"></div></div></div></div></div><div class="form-group"><label class="control-label col-md-3">Comments :</label><div class="col-md-6"><div class="row"><div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"><textarea name="hiring_comments[]" id="hiring_comments'+z+'" rows="1" class="form-control fsc-input"></textarea></div></div></div></div><a href="javascript:void(0)" class="btn btn-danger remove pull-right "><i class="fa fa-trash-o" aria-hidden="true"></i></a></div></div></div>'); // Add field html
	   $('select').on('change', function() {
	    $('#text1').val(this.value);
	});
	   jQuery(function($) {
	  var input = $('input,textarea,select,checkbox');
	  input.on('keydown', function() {
	    var key = event.keyCode || event.charCode || event.which;
	
	    if( key == 8 || key == 46 ){
	   $('#text1').val(key);
	    }
	     else{   
	         $('#text1').val(key);
	     }
	  });
	  $(".check").click(function(){ //alert();
	        $("#text1").val('121');
	    });
	    $(".check").click(function(){ //alert();
	        $("#text1").prop("checked", false);
	    });
	  
	});
	
	
	  
	    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
	        var currentTab = $(e.target).text(); // get current tab
	        var vf = $('#text1').val();//alert(vf);
	        var current_tab = e.target;
	        var previousTab = $(e.relatedTarget).text(); 
	        var target = $(e.relatedTarget).attr("href");
	        $('.no-button').eq(0).attr('href',target);
	        var href = $('.no-button').attr('href');
	       
	     if(target==href){ 
	        if(vf)
	        {// alert('2');
	         $("#alerts").modal({
			show: true,
		});
	           
	        } 
	        else
	        {
	            
	        }
	     }
	     else
	     { 
	     }
	  
	});
	
	$(function() {
	
	    $('#login-form-link').click(function(e) {
			$("#login-form").delay(100).fadeIn(100);
	 		$("#register-form").fadeOut(100);
			$('#register-form-link').removeClass('active');
			$(this).addClass('active');
			e.preventDefault();
		});
		$('#register-form-link').click(function(e) {
			$("#register-form").delay(100).fadeIn(100);
	 		$("#login-form").fadeOut(100);
			$('#login-form-link').removeClass('active');
			$(this).addClass('active');
			e.preventDefault();
		});
	
	});
	
	
	$(document).on('click', '.no-button', function () {
	    var href = $(this).attr('href');
	     var $link = $('li.active a[data-toggle="tab"]');
	    $link.parent().removeClass('active');
	    var tabLink = $link.attr('href');//alert(tabLink);
	     $('#alerts').modal('hide');
	    $('#myTab a[href="' + href + '"]').tab('show');
	      
	});
	        var rdiv1 = '#first_rev_day'+z;
	            var rdiv2 = '#reviewmonth'+z;//alert(rdiv2);
	      $(rdiv1).on('keyup',function(){ 
	           var hiremonth = $('#hiremonth').val();
	           var gg = $(rdiv1).val();
	           var reset1 = parseInt(gg); //alert(gg);
	          var tt = hiremonth.split("-").reverse().join(" ");
	         var t = new Date(tt); 
	         
			t.setDate(t.getDate() + reset1);
			var month = "0"+(t.getMonth()+1);
			var date = "0"+t.getDate();
			const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June","July", "Aug", "Sept", "Oct", "Nov", "Dec"];
			const d = new Date();
			month = month.slice(-2);
			date = date.slice(-2);
			var date = monthNames[t.getMonth()]+"-"+date+"-"+t.getFullYear();
		
			if($(this).val() == '')
			{ // check if value changed
	         $(rdiv2).val('');
			}
			else
			{
	           $(rdiv2).val(date);
			}
	        });
	    x++;
	    z++;
			}
		});
		$(wrapper).on('click', '.ad', function(e){ //Once remove button is clicked
			e.preventDefault();
			$(wrapper).append(fieldHTML); //Remove field html
			x++; 
			z++;
		});  
		$(wrapper).on('click', '.remove', function(e){ //Once remove button is clicked
			e.preventDefault();
			$(this).parent().parent('.review-2').remove(); //Remove field html
			x--;
			z--; //Decrement field counter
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
	//	$(this).val('$' + $(this).getNum());
	$(this).val($(this).getNum());
		});
	});
</script>
<script>
	$(document).ready(function(){
		$(document).on('change','.category', function(){ 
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
	$(document).ready(function(){
		$("#ezipcode").keyup(function() {
		//console.log('htm');
		var id = $(this).val();
		$.get('{!!URL::to('/getzip')!!}?zip='+id, function(data)
		{ 
		$('#ecity').empty();
		$('#estate').empty();//$('#countryId').empty();
		$.each(data, function(index, subcatobj)
		{$('#city').removeAttr("disabled"); $('#stateId').removeAttr("disabled"); 
		$('#ecity').val(subcatobj.city);
		$('#estate').append('<option value="'+subcatobj.state+'">'+subcatobj.state+'</option>');
		//$('#countryId').append('<option value="'+subcatobj.country+'">'+subcatobj.country+'</option>');
		})
		});
		});
	});
</script>@foreach($review1 as $re)
<div id="myModal{{$re->id}}" class="modal fade">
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
<a href="{{ route('review.reviewdelete',$re->id) }}" class="btn btn-danger">Delete</a>
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>@endforeach @foreach($info as $in)
<div id="myModal1{{$in->id}}" class="modal fade">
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
<a href="{{ route('pay.paydelete',$in->id) }}" class="btn btn-danger">Delete</a>
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>@endforeach
<script>
	$(document).ready(function(){
	    $("select#check").change(function(){
	        var selectedCountry = $(this).children("option:selected").val();
	        var color = $("option:selected", this).attr("class");
	          $("#check").attr("class", color).addClass("form-control1 fsc-input");
	    });
	});
</script>
<script>
	function changeProfile() {
	        $('#file').click();
	    }
	    $('#file').change(function () {
	        if ($(this).val() != '') {
	            upload(this);
	        }
	    });
	    function upload(img) {
	        var form_data = new FormData();
	        form_data.append('file', img.files[0]);
	        form_data.append('_token', '{{csrf_token()}}');
	        $('#loading2').css('display', 'block');
	        $.ajax({
	            url: "{{url('ajax-image-upload')}}/" + $('#user_id11').val(),
	            data: form_data,
	            type: 'POST',
	            contentType: false,
	            processData: false,
	            success: function (data) {
	                if (data.fail) {
	                    $('#preview_image').attr('src', '{{asset('public/images/noimage.jpg')}}');
	                    alert(data.errors['file']);
	                }
	                else {
	                    $('#file_name').val(data);
	                    $('#preview_image').attr('src', '{{asset('public/uploads')}}/' + data);
	                }
	                $('#loading2').css('display', 'none');
	            },
	            error: function (xhr, status, error) {
	                alert(xhr.responseText);
	                $('#preview_image').attr('src', '{{asset('public/images/noimage.jpg')}}');
	            }
	        });
	    }
</script>
<script>
	function additional_attach_update() {
	        $('#file_1').click();
	    }
	    $('#file_1').change(function () {
	        if ($(this).val() != '') {
	            upload1(this);
	
	        }
	    });
	    function upload1(img) {
	        var form_data = new FormData();
	        form_data.append('file_1', img.files[0]);
	        form_data.append('_token', '{{csrf_token()}}');
	        $('#loading1').css('display', 'block');
	        $.ajax({
	            url: "{{url('ajax-image-upload1')}}/" + $('#user_id11').val(),
	            data: form_data,
	            type: 'POST',
	            contentType: false,
	            processData: false,
	            success: function (data) {
	                if (data.fail) {
	                    $('#preview_image_1').attr('src', '{{asset('public/images/noimage.jpg')}}');
	                    alert(data.errors['file']);
	                }
	                else {
	                    $('#file_name_1').val(data);
	                    $('#preview_image_1').attr('src', '{{asset('public/uploads')}}/' + data);
	                }
	                $('#loading1').css('display', 'none');
	            },
	            error: function (xhr, status, error) {
	                alert(xhr.responseText);
	                $('#preview_image_1').attr('src', '{{asset('public/images/noimage.jpg')}}');
	            }
	        });
	    }
	    function additional_attach_remove() {
	        if ($('#file_name_1').val() != '')
	            if (confirm('Are you sure want to remove profile picture?')) {
	                $('#loading1').css('display', 'block');
	                var form_data = new FormData();
	                form_data.append('_method', 'DELETE');
	                form_data.append('_token', '{{csrf_token()}}');
	                $.ajax({
	                    url: "ajax-image-upload1/" + $('#file_name_1').val(),
	                    data: form_data,
	                    type: 'POST',
	                    contentType: false,
	                    processData: false,
	                    success: function (data) {
	                        $('#preview_image_1').attr('src', '{{asset('public/images/noimage.jpg')}}');
	                        $('#file_name_1').val('');
	                        $('#loading1').css('display', 'none');
	                    },
	                    error: function (xhr, status, error) {
	                        alert(xhr.responseText);
	                    }
	                });
	            }
	    }
</script>
<script>
	function additional_attach() {
	        $('#file_2').click();
	    }
	    $('#file_2').change(function () {
	        if ($(this).val() != '') {
	            upload2(this);
	
	        }
	    });
	    function upload2(img) {
	        var form_data = new FormData();
	        form_data.append('file_2', img.files[0]);
	        form_data.append('_token', '{{csrf_token()}}');
	        $('#loading').css('display', 'block');
	        $.ajax({
	            url: "{{url('ajax-image-upload2')}}/" + $('#user_id11').val(),
	            data: form_data,
	            type: 'POST',
	            contentType: false,
	            processData: false,
	            success: function (data) {
	                if (data.fail) {
	                    $('#preview_image_2').attr('src', '{{asset('public/images/noimage.jpg')}}');
	                    alert(data.errors['file']);
	                }
	                else {
	                    $('#file_name_2').val(data);
	                    $('#preview_image_2').attr('src', '{{asset('public/uploads')}}/' + data);
	                }
	                $('#loading').css('display', 'none');
	            },
	            error: function (xhr, status, error) {
	                alert(xhr.responseText);
	                $('#preview_image_2').attr('src', '{{asset('public/images/noimage.jpg')}}');
	            }
	        });
	    }
</script>
<script>
	function pfid_upload() {
	        $('#pfid1').click();
	    }
	    $('#pfid1').change(function () {
	        if ($(this).val() != '') {
	            upload3(this);
	
	        }
	    });
	    function upload3(img) {
	        var form_data = new FormData();
	        form_data.append('pfid1', img.files[0]);
	        form_data.append('_token', '{{csrf_token()}}');
	        $('#loading3').css('display', 'block');
	        $.ajax({
	            url: "{{url('pfid_upload')}}/" + $('#user_id11').val(),
	            data: form_data,
	            type: 'POST',
	            contentType: false,
	            processData: false,
	            success: function (data) {
	                if (data.fail) {
	                    $('#preview_image_3').attr('src', '{{asset('public/images/noimage.jpg')}}');
	                    alert(data.errors['file']);
	                }
	                else {
	                    $('#pfid1_name').val(data);
	                    $('#preview_image_3').attr('src', '{{s3_private_url('employeeProof1')}}/' + data);
	                }
	                $('#loading3').css('display', 'none');
	            },
	            error: function (xhr, status, error) {
	                alert(xhr.responseText);
	                $('#preview_image_3').attr('src', '{{s3_public_url('images/noimage.jpg')}}');
	            }
	        });
	    }
</script>
<script>
	function pfid_upload() {
	        $('#pfid1').click();
	    }
	    $('#pfid1').change(function () {
	        if ($(this).val() != '') {
	            upload3(this);
	
	        }
	    });
	    function upload3(img) {
	        var form_data = new FormData();
	        form_data.append('pfid1', img.files[0]);
	        form_data.append('_token', '{{csrf_token()}}');
	        $('#loading3').css('display', 'block');
	        $.ajax({
	            url: "{{url('pfid_upload')}}/" + $('#user_id11').val(),
	            data: form_data,
	            type: 'POST',
	            contentType: false,
	            processData: false,
	            success: function (data) {
	                if (data.fail) {
	                    $('#preview_image_3').attr('src', '{{asset('public/images/noimage.jpg')}}');
	                    alert(data.errors['file']);
	                }
	                else {
	                    $('#pfid1_name').val(data);
	                    $('#preview_image_3').attr('src', '{{asset('public/employeeProof1')}}/' + data);
	                }
	                $('#loading3').css('display', 'none');
	            },
	            error: function (xhr, status, error) {
	                alert(xhr.responseText);
	                $('#preview_image_3').attr('src', '{{asset('public/images/noimage.jpg')}}');
	            }
	        });
	    }
</script>
<script>
	function pfid2_upload() {
	        $('#pfid2').click();
	    }
	    $('#pfid2').change(function () {
	        if ($(this).val() != '') {
	            upload4(this);
	
	        }
	    });
	    function upload4(img) {
	        var form_data = new FormData();
	        form_data.append('pfid2', img.files[0]);
	        form_data.append('_token', '{{csrf_token()}}');
	        $('#loading4').css('display', 'block');
	        $.ajax({
	            url: "{{url('pfid_upload2')}}/" + $('#user_id11').val(),
	            data: form_data,
	            type: 'POST',
	            contentType: false,
	            processData: false,
	            success: function (data) {
	                if (data.fail) {
	                    $('#preview_image_4').attr('src', '{{asset('public/images/noimage.jpg')}}');
	                    alert(data.errors['file']);
	                }
	                else {
	                    $('#pfid2_name').val(data);
	                    $('#preview_image_4').attr('src', '{{asset('public/employeeProof2')}}/' + data);
	                }
	                $('#loading4').css('display', 'none');
	            },
	            error: function (xhr, status, error) {
	                alert(xhr.responseText);
	                $('#preview_image_4').attr('src', '{{asset('public/images/noimage.jpg')}}');
	            }
	        });
	    }
</script>
<script>
	function photo_upload() {
	        $('#photo').click();
	    }
	    $('#photo').change(function () {
	        if ($(this).val() != '') {
	            upload5(this);
	           // alert(this);
	        }
	    });
	    function upload5(img) {
	        var form_data = new FormData(); //alert(form_data);
	        form_data.append('photo', img.files[0]);
	        form_data.append('_token', '{{csrf_token()}}');
	        $('#loading5').css('display', 'block');
	        $.ajax({
	            url: "{{url('photo_upload')}}/" + $('#user_id11').val(),
	            data: form_data,
	            type: 'POST',
	            contentType: false,
	            processData: false,
	            success: function (data) {
	                if (data.fail) {
	                    $('#preview_image_5').attr('src', '{{asset('public/images/noimage.jpg')}}');
	                    alert(data.errors['file']);
	                }
	                else {
	                    $('#photo_name').val(data);//
	                    
	                   // alert();
	                    $('#preview_image_5').attr('src', '{{s3_private_url('employeeimage')}}/' + data);
	                }
	                $('#loading5').css('display', 'none');
	            },
	            error: function (xhr, status, error) {
	                alert(xhr.responseText);
	                $('#preview_image_5').attr('src', '{{asset('public/images/noimage.jpg')}}');
	            }
	        });
	    }
	  
	  $(document).ready(function(){
	  /***phone number format***/
	  $(".phone").keypress(function (e) {
	    if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
	      return false;
	    }
	    var curchr = this.value.length;
	    var curval = $(this).val();
	    if (curchr == 3 && curval.indexOf("(") <= -1) {
	      $(this).val("(" + curval + ")" + " ");
	    } else if (curchr == 4 && curval.indexOf("(") > -1) {
	      $(this).val(curval + ")-");
	    } else if (curchr == 5 && curval.indexOf(")") > -1) {
	      $(this).val(curval + "-");
	    } else if (curchr == 9) {
	      $(this).val(curval + "-");
	      $(this).attr('maxlength', '14');
	    }
	  });
	});
</script>
<script>
	var room1 = 0;
	var coun = <?php echo $notecon;?>;
	var z = room1 + coun; 
	function education_field_note() {
	room1++;
	z++;
	var objTo = document.getElementById('input_fields_wrap_notes')
	var divtest = document.createElement("div");
	divtest.setAttribute("class", "form-group removeclass"+z);
	divtest.innerHTML = '<label class="control-label col-md-3">Note '+ z +' :</label><div class="col-md-6"><input name="noteid[]" value="" type="hidden" placeholder="" id="noteid" class=""><input name="adminnotes[]" value="" type="text" id="adminnotes" placeholder="Create Note" class="textonly form-control" /></div></div><div class="col-md-1"> <button class="btn btn-danger" type="button" onclick="remove_education_fields('+ z +');"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';
	var rdiv = 'removeclass'+z;
	var rdiv1 = 'Schoolname'+z;
	
	objTo.appendChild(divtest)
	$('select').on('change', function() {
	    $('#text1').val(this.value);
	});
	   jQuery(function($) {
	  var input = $('input,textarea,select,checkbox');
	  input.on('keydown', function() {
	    var key = event.keyCode || event.charCode || event.which;
	
	    if( key == 8 || key == 46 ){
	   $('#text1').val(key);
	    }
	     else{   
	         $('#text1').val(key);
	     }
	  });
	  $(".check").click(function(){ //alert();
	        $("#text1").val('121');
	    });
	    $(".check").click(function(){ //alert();
	        $("#text1").prop("checked", false);
	    });
	  
	});
	
	
	  
	    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
	        var currentTab = $(e.target).text(); // get current tab
	        var vf = $('#text1').val();//alert(vf);
	        var current_tab = e.target;
	        var previousTab = $(e.relatedTarget).text(); 
	        var target = $(e.relatedTarget).attr("href");
	        $('.no-button').eq(0).attr('href',target);
	        var href = $('.no-button').attr('href');
	       
	     if(target==href){ 
	        if(vf)
	        {// alert('2');
	         $("#alerts").modal({
			show: true,
		});
	           
	        } 
	        else
	        {
	            
	        }
	     }
	     else
	     { 
	     }
	  
	});
	
	$(function() {
	
	    $('#login-form-link').click(function(e) {
			$("#login-form").delay(100).fadeIn(100);
	 		$("#register-form").fadeOut(100);
			$('#register-form-link').removeClass('active');
			$(this).addClass('active');
			e.preventDefault();
		});
		$('#register-form-link').click(function(e) {
			$("#register-form").delay(100).fadeIn(100);
	 		$("#login-form").fadeOut(100);
			$('#login-form-link').removeClass('active');
			$(this).addClass('active');
			e.preventDefault();
		});
	
	});
	
	
	$(document).on('click', '.no-button', function () {
	    var href = $(this).attr('href');
	     var $link = $('li.active a[data-toggle="tab"]');
	    $link.parent().removeClass('active');
	    var tabLink = $link.attr('href');//alert(tabLink);
	     $('#alerts').modal('hide');
	    $('#myTab a[href="' + href + '"]').tab('show');
	      
	});
	
	}
	function remove_education_fields(rid) {
	$('.removeclass'+rid).remove();
	room1--;
	z--;
	}
</script>@foreach($admin_notes as $notes) @if($notes->notes==NULL) @else
<div id="myModalnote_{{$notes->id}}" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title">Confirmation</h4>
			</div>
			<div class="modal-body">
				<p>Do you want to delete this record ?</p>
			</div>
			<div class="modal-footer"> <a href="{{ route('empnote.empnotedelete',$notes->id) }}" class="btn btn-danger">Delete</a>
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>@endif @endforeach
<div id="alertss" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content" style="background-color: #ededed;">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Save</h4>
			</div>
			<div class="modal-body">
				<p>{{ucfirst($emp->type)}} Successfully Saved.</p>
			</div>
			<div class="modal-footer">
				<button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>
			</div>
		</div>
	</div>
</div>
<div id="alertss1" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content model-width" style="background-color: #f3f3f3;">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Save</h4>
			</div>
			<div class="modal-body">
				<p>{{ucfirst($emp->type)}} not Successfully Saved.</p>
			</div>
			<div class="modal-footer">
				<button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>
			</div>
		</div>
	</div>
</div>
<div id="alerts" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content  model-width" style="background-color: #ededed;">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Save changes</h4>
			</div>
			<div class="modal-body">
				<center>
					<p>Do you want to save the changes ?</p>
				</center>
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-default primary1 primary" style="width:69px;">Yes</button>
				<button type="button" id="button" class="btn btn-default primary" style="width:69px;">No</button> <a class="btn btn-default primary no-button">Cancel</a>
			</div>
		</div>
	</div>
</div>
<script>
	$('select').on('change', function() {
	    $('#text1').val(this.value);
	});
	   jQuery(function($) {
	  var input = $('input,textarea,select,checkbox');
	  input.on('keydown', function() {
	    var key = event.keyCode || event.charCode || event.which;
	
	    if( key == 8 || key == 46 ){
	   $('#text1').val(key);
	    }
	     else{   
	         $('#text1').val(key);
	     }
	  });
	  $(".check").click(function(){ //alert();
	        $("#text1").val('121');
	    });
	    $(".check").click(function(){ //alert();
	        $("#text1").prop("checked", false);
	    });
	  
	});
	$(document).ready(function(){
	
	  
	    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
	        var currentTab = $(e.target).text(); // get current tab
	        var vf = $('#text1').val();//alert(vf);
	        var current_tab = e.target;
	        var previousTab = $(e.relatedTarget).text(); 
	        var target = $(e.relatedTarget).attr("href");
	        $('.no-button').eq(0).attr('href',target);
	        var href = $('.no-button').attr('href');
	       
	     if(target==href){ 
	        if(vf)
	        {// alert('2');
	         $("#alerts").modal({
			show: true,
		});
	           
	        } 
	        else
	        {
	            
	        }
	     }
	     else
	     { 
	     }
	     
	    });
	});
	
	$(function() {
	
	    $('#login-form-link').click(function(e) {
			$("#login-form").delay(100).fadeIn(100);
	 		$("#register-form").fadeOut(100);
			$('#register-form-link').removeClass('active');
			$(this).addClass('active');
			e.preventDefault();
		});
		$('#register-form-link').click(function(e) {
			$("#register-form").delay(100).fadeIn(100);
	 		$("#login-form").fadeOut(100);
			$('#login-form-link').removeClass('active');
			$(this).addClass('active');
			e.preventDefault();
		});
	
	});
	
	
	$(document).on('click', '.no-button', function () {
	    var href = $(this).attr('href');
	     var $link = $('li.active a[data-toggle="tab"]');
	    $link.parent().removeClass('active');
	    var tabLink = $link.attr('href');//alert(tabLink);
	     $('#alerts').modal('hide');
	    $('#myTab a[href="' + href + '"]').tab('show');
	      
	});
</script>
<script>
	$(function () {
	        $('.primary1').click(function () {  //alert(newopt);
	        $.ajax({
	        type: "post",
	        url: "{{route('employee.update',$emp->id)}}",
	        dataType: "json",
	        data: $('#registrationForm').serialize(),
	        success: function(data){
	            $('#alerts').modal('hide');
	            $('#alertss').modal('show');
	            var vf = $('#text1').val('');
	          
	        },
	        error: function(data){
	            $('#alerts').modal('hide');
	               alert('Employee Updated Successfully');
	         
	            location.reload(true);
	            
	        }
	    });m
	       
	
	                });
	            });
</script>
<script type="text/javascript">
	$(document).ready(function(){
	        $("#button").click(function(){
	            location.reload(true);
	         });
	    });
</script>
@endsection()