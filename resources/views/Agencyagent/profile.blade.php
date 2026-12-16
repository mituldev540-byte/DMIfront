@extends('Agencyagent.layouts.app')
@section('main-content')
<style>
.help-block strong { color:#bd2626; }
.help-block { color:#bd2626; }
</style>

		<div class="main">
			<!-- MAIN CONTENT -->
			<div class="main-content">
				<div class="container-fluid">
					<div class="panel">
						<div class="panel-heading">
							<h3 class="panel-title">Admin Profile</h3>
						</div>
						 <input type="hidden" id="adminformId" value="{{Auth::user()->id}}">
						<div class="panel-body">
							<div id="exTab2" class="tab-form">	
								<ul class="nav nav-tabs nav-justified">
									<li class="active"><a href="#1" data-toggle="tab">Company Info</a></li>
									<li><a href="#2" data-toggle="tab">Contact</a></li>
									<li><a href="#3" data-toggle="tab">Security / Login </a></li>
									<li><a href="#4" data-toggle="tab">Formation </a></li>
									<li><a href="#5" data-toggle="tab">Tax & License </a></li>
									<li><a href="#6" data-toggle="tab">Other </a></li>
								</ul>
								<div class="tab-content">
								<form method="post" class="" id="adminprofile" action="{{route('profile.update',Auth::user()->id)}}">

									{{csrf_field()}}
									{{method_field('PATCH')}}

									<div class="tab-pane active" id="1">
										<div class="form-tab-title">
											<h4>Company Information</h4>
										</div>
										<input type="hidden" name="admin_id" class="form-control" value="{{Auth::user()->id}}">
										
										
				
										@if(Auth::user()->businesstype == 'Business')
										<div class="form-tab {{ $errors->has('company_name') ? ' has-error' : '' }}">
											<label class="col-md-3">Company Name : <span class="sub_label">(Legal Name)</span></label>
											<div class="col-md-7">
												<input type="text" value="{{Auth::user()->company_name}}" class="form-control" name="company_name" placeholder="Company Name" >
												 @if ($errors->has('company_name'))
												 <span class="help-block">
												 <strong>{{ $errors->first('company_name') }}</strong>
												 </span>
												 @endif
											</div>
										</div>
										@else
										
										@endif
										@if(Auth::user()->businesstype == 'Business')
										<div class="form-tab {{ $errors->has('agency_name') ? ' has-error' : '' }}">
											<label class="col-md-3">Business Name :<span class="sub_label">(DBA)</span></label>
											<div class="col-md-7">
												<input type="text"  value="{{Auth::user()->business_name}}" class="form-control" name="agency_name" placeholder="Business Name" >
												@if ($errors->has('agency_name'))
												 <span class="help-block">
												 <strong>{{ $errors->first('agency_name') }}</strong>
												 </span>
												 @endif
											</div>
										</div>
										@else
										
										@endif
										<div class="form-tab">

										<label class="col-md-3">Name :</label>

										<div class="col-md-7">

											<div class="row">

												<div class="col-md-4">

													<input type="text" name="fname" id="fname"  value="{{Auth::user()->fname}}" class="form-control" placeholder="First Name">

												</div>

												<div class="col-md-4">

													<input type="text" class="form-control" name="mname" value="{{Auth::user()->mname}}"  id="mname" placeholder="Middle Name">

												</div>

												<div class="col-md-4">

													<input type="text" class="form-control" name="lname"  value="{{Auth::user()->lname}}"  id="lname" placeholder="Last Name">

												</div>

											</div>

										</div>
										</div>
										@if(Auth::user()->businesstype == 'Personal')
										<div class="form-tab {{ $errors->has('basic_address1') ? ' has-error' : '' }}">
											<label class="col-md-3"> Address:</label>
											<div class="col-md-7">
												<textarea class="form-control" name="basic_address1" rows="1" placeholder="Address 1"> {{Auth::user()->address}} </textarea>
												@if ($errors->has('basic_address1'))
												 <span class="help-block">
												 <strong>{{ $errors->first('basic_address1') }}</strong>
												 </span>
												 @endif
											</div>
										</div>
										@else
										<div class="form-tab {{ $errors->has('basic_address1') ? ' has-error' : '' }}">
											<label class="col-md-3">Business Address:</label>
											<div class="col-md-7">
												<textarea class="form-control" name="basic_address1" rows="1" placeholder="Address 1"> {{Auth::user()->address1}} </textarea>
												@if ($errors->has('basic_address1'))
												 <span class="help-block">
												 <strong>{{ $errors->first('basic_address1') }}</strong>
												 </span>
												 @endif
											</div>
										</div>
										@endif
										@if(Auth::user()->businesstype == 'Personal')
										<div class="form-tab">
											<label class="col-md-3">Address1 :</label>
											<div class="col-md-7">
												<textarea class="form-control" name="basic_address2" rows="1" placeholder="Address 2"> {{Auth::user()->address2}} </textarea>
											</div>
										</div>
										@else
										<div class="form-tab">
											<label class="col-md-3">Business Address1 :</label>
											<div class="col-md-7">
												<textarea class="form-control" name="basic_address2" rows="1" placeholder="Address 2"> {{Auth::user()->address2}} </textarea>
											</div>
										</div>
										@endif
										
										
										<div class="form-tab">
											<label class="col-md-3">City / State / Zip :</label>
											<div class="col-md-7">
												<div class="row">
													<div class="col-md-4">
														<input type="text" value="{{Auth::user()->city}}" name="basic_city" class="form-control" placeholder="City" >
												@if ($errors->has('basic_city'))
												 <span class="help-block">
												 <strong>{{ $errors->first('basic_city') }}</strong>
												 </span>

												 @endif
													</div>
													<div class="col-md-4">
														
														 <?php
                                                        $allstate=DB::table('statemaster')->where('countrycode',Auth::user()->country)->get();

                                                    ?>
														<select id="" name="state" class="form-control" placeholder="State">
															<option value="">State</option>
															 @foreach($allstate as $allstlist)
                                                           	 <option value="{{$allstlist->code}}" <?php if($allstlist->code == Auth::user()->state): ?> selected="selected"<?php endif; ?>>{{$allstlist->code}}</option>
                                                       		 @endforeach
														</select>
														@if ($errors->has('basic_state'))
														 <span class="help-block">
														 <strong>{{ $errors->first('basic_state') }}</strong>
														 </span>
														 @endif
													</div>
													<div class="col-md-4">
														<input type="text" value="{{Auth::user()->zip}}" name="basic_zip" id="basic_zip" class="form-control" placeholder="Zip" >
														@if ($errors->has('basic_zip'))
														<span class="help-block">
														<strong>{{ $errors->first('basic_zip') }}</strong>
														</span>
														@endif
													</div>
												</div>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Telephone No. :</label>
											<div class="col-md-7">
												<div class="row">
													<div class="col-md-4">
														<input type="tel" value="{{Auth::user()->telephone1}}" id="basic_telephone1" name="basic_telephone1" class="form-control" placeholder="(000)000-0000" >
														@if ($errors->has('basic_telephone1'))
													 <span class="help-block">
													 <strong>{{ $errors->first('basic_telephone1') }}</strong>
													 </span>
													 @endif
													</div>
													<div class="col-md-4">
														<select name="basic_telephone_type1" id="basic_telephone_type1" class="form-control" placeholder="">
															<option value="Office" @if(Auth::user()->telephone1type=='Office') selected @endif>Office</option>
															<option value="Mobile" @if(Auth::user()->telephone1type=='Mobile') selected @endif>Mobile</option>
														</select>
														@if ($errors->has('basic_telephone_type1'))
													 <span class="help-block">
													 <strong>{{ $errors->first('basic_telephone_type1') }}</strong>
													 </span>
													 @endif
													</div>
													<div class="col-md-4">
														<input class="form-control fsc-input" @if(Auth::user()->basic_ext1=='Office') @else readonly="" @endif id="basic_ext1" name="basic_ext1" value="{{ Auth::user()->telephone1ext}}" placeholder="Ext" type="text">
													</div>
												</div>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Fax No. :</label>
											<div class="col-md-7">
												<div class="row">
													<div class="col-md-4">
														<input type="text" id="basic_fax" value="{{Auth::user()->basic_fax}}" name="basic_fax" class="form-control" placeholder="(999) 999-9999" >
													</div>
												</div>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Website :</label>
											<div class="col-md-7">
												<div class="row">
													<div class="col-md-8">
														<input type="text" value="{{Auth::user()->company_website}}" name="company_website" class="form-control" placeholder="Website" >
													</div>
												</div>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Email :</label>
											<div class="col-md-7">
												<div class="row">
													<div class="col-md-8">
														<input type="text" value="{{Auth::user()->email}}" name="email" class="form-control" placeholder="Email" >
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="tab-pane" id="6">
											<div id="responsibility">
                                            <div class="tabbable-custom nav-justified">
                                                <!-- Start Tab -->
                                                <?php
                                                   $conversation_tab = 'active';
														$notes_tab = '';

														if (request('active') == 2) {
															$conversation_tab = '';
															$notes_tab = 'active';
														}
                                                ?>
                                                <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                                    <li class="{{$conversation_tab}}"> <a href="#conversation" data-toggle="tab" class="tab_click" aria-expanded="true"> Conversation </a> </li>
                                                    <li class="{{$notes_tab}}"> <a href="#note" data-toggle="tab" class="tab_click" aria-expanded="true"> Note </a> </li>
                                                    <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->
                                                    <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>--> 
                                                </ul>
                                                <!-- End Tab -->
                                                <div class="tab-content">
                                                    <!-- Start Company Info Tab -->
                                                    <div class="tab-pane {{$conversation_tab}}" id="conversation">
                                                       
                                                        
                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTable">
                                                                 <div class="col-md-3 pull-right-add fixed-element" >
                                                                <!--<a class="btn btn-primary" href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add Conversation</a>-->
                                                        </div>
                                                                <thead class="table-thead">
                                                                    <tr>
                                                                        <th width="4%">No.</th>
                                                                        <th width="20%">Date - Day - Time</th>
                                                                        <th width="20%">Subject</th>
                                                                        <th width="17%">Details</th>
                                                                        <th width="8%" class="noExport">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($conversations->where('customerid',Auth::user()->id) as $key=>$conv)
                                                                    <tr>
                                                                        <td style="text-align:center">{{++$key}}</td>
                                                                        <td style="text-align:center">{{date('m/d/Y',strtotime($conv->creattiondate))}} - {{$conv->day}} - {{$conv->time}}</td>
                                                                        <td>{{$conv->condescription}}</td>
                                                                        <td>{{$conv->connotes}}</td>
                                                                        <td class="action" style="text-align:center;vertical-align:middle;">
                                                                                <a class="btn-action btn-view-edit" style="background:transparent"  class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheet({{$conv->id}})" data-id="{{$conv->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>
                                                                                <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$conv->id}}').submit(); } else{event.preventDefault(); }" href="{{route('agencyagendeletecoversationsheet',$conv->id)}}"><i class="fa fa-trash"></i></a>
                                                                                <form action="{{ route('agencyagendeletecoversationsheet',$conv->id) }}" method="post" style="display:none" id="delete-id-{{$conv->id}}">
                                                                                    {{csrf_field()}} {{method_field('POST')}}
                                                                                </form>
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach 
                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane {{$notes_tab}}" id="note">
                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                           <!-- <a class="btn btn-primary" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;" id="AgentNote" data-toggle="modal" data-target="#myModalnotes">Add Note</a>-->
                                                        </div>
                                                                            <div class="clearfix"></div>
                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                            <div class="clear"></div>
                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTable">
                                                                <thead class="table-thead">
                                                                    <tr>
                                                                        <th width="4%">No.</th>
                                                                        <th width="20%">Date - Day - Time</th>
                                                                        <th width="36%">Types of Notes</th>
                                                                        <th width="17%">Notes</th>
                                                                        <th width="8%" class="noExport">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($notes->where('notecustomerid',Auth::user()->id) as $key=>$note)
                                                                    <tr>
                                                                        <td style="text-align:center">
                                                                            {{++$key}}    
                                                                        </td>
                                                                        <td style="text-align:center">
                                                                            {{date('m/d/Y',strtotime($note->creattiondate))}} - {{$note->noteday}} - {{$note->notetime}} </td>
                                                                        <td>
                                                                            {{$note->notesrelatedcat}}
                                                                        </td>
                                                                        <td>
                                                                            {{$note->notes}}
                                                                        </td>
                                                                        <td class="action" style="text-align:center;vertical-align:middle;">
                                                                            <span>
                                                                                <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{$note->id}})" data-id="{{$note->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>
                                                                                <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$note->id}}').submit(); } else{event.preventDefault(); }" href="{{route('memberdeletenotesheet',$note->id)}}"><i class="fa fa-trash"></i></a>
                                                                                <form action="{{ route('agencyagentdeletenotesheet',$note->id) }}" method="post" style="display:none" id="delete-id-{{$note->id}}">
                                                                                    {{csrf_field()}} {{method_field('POST')}}
                                                                                </form> 
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach 
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
									<div class="tab-pane" id="2">
										<div class="form-tab-title">
											<h4>Contact Information</h4>
										</div>
										<div class="col-md-12 col-sm-12 col-xs-12">
										<!--<a class="btn btn-primary note contact-table pull-right" data-toggle="modal" data-target="#admincontactdetailpopup" style="margin-top: -48px;margin-bottom: 7px;">Add Contact</a>-->

                                                        <span class="recordcontactUpdate" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>

                                                    </div>
										<div id="addContactTable">
                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTable">
                                                <thead class="table-thead">
                                                    <tr>
                                                        <th style="text-align: center;width:5%;" width="2%">No</th>
                                                        <th style="text-align: center;width:17%;" width="17%">Name</th>
                                                        <th style="text-align: center;width:5%;" width="5%">Country</th>
                                                        <th style="text-align: center;width:13%;" width="13%">Telephone</th>
                                                        <th style="text-align: center;width:13%;" width="13%">Fax</th>
                                                        <th style="text-align: center;width:20%;" width="20%">Email</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                	<?php 
                                                	$agentContactData = DB::table('customers_detail')->where('customerid',Auth::user()->id)->orderBy('created_at','desc')->get(); 

                                                	?>
                                                    @foreach ($agentContactData as $agt)
                                                        <tr>
                                                            <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                            <td >{{ ucfirst($agt->first_name) }} {{ ucfirst($agt->first_name) }} @if($agt->middle_name !== '') {{ ucfirst($agt->middle_name) }} @endif {{ ucfirst($agt->last_name) }}</td>
                                                            <td style="text-align: center">{{ $agt->country }}
                                                            </td>
                                                            <td style="text-align: center">{{ $agt->telephone }}</td>
                                                            <td style="text-align: center">{{ $agt->fax }}
                                                            </td>
                                                            <td>{{ $agt->email }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
										
										
									</div>
									
									<div class="tab-pane" id="3">
										
										<div class="form-tab-title">
											<h4>Login Information</h4>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">User Name :</label>
											<div class="col-md-6">
												<input type="text" name="username" value="{{Auth::user()->email}}" class="form-control" placeholder="User Name" >
											</div>
										</div>
										
										<div class="form-tab {{ $errors->has('password') ? ' has-error' : '' }}">
											<label class="col-md-3">Old Password :</label>
											<div class="col-md-6">
												<input type="password" name="password" value="{{Auth::user()->newpassword}}" id="password1"  data-bv-field="password" value="" class="form-control"><span toggle="#password1" class="fa fa-fw fa-eye field-icon toggle-password1" style="position: absolute;top: 9px;right: 19px;"></span>
												 @if ($errors->has('password'))
												  <span class="help-block">
												  <strong>{{ $errors->first('password') }}</strong>
												  </span>
												  @endif
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">New Password :</label>
											<div class="col-md-6">
												<input type="password" name="newpassword" id="newpassword" value="" class="form-control">
												<div id="messages"></div>
												<div class="pwstrength_viewport_progress"></div>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Confirm  Password :</label>
											<div class="col-md-6">
												<input type="password" name="cpassword" id="cpassword" class="form-control">
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Reset Days :</label>
											<div class="col-md-6">
												<div class="row">
													<div class="col-md-4">

														<select name="reset_days"  id="reset_days" class="form-control" placeholder="State">
															<option value="">Reset Days</option>
															<option value="30" @if(Auth::user()->resetdays=='30') selected @endif>30</option>
															<option value="90" @if(Auth::user()->resetdays=='90') selected @endif>90</option>
															<option value="120" @if(Auth::user()->resetdays=='120') selected @endif>120</option>
															<option value="180" @if(Auth::user()->resetdays=='180') selected @endif>180</option>
															<option value="365" @if(Auth::user()->resetdays=='365') selected @endif>365</option>
														</select>
													</div>
													 <div class="row">

                                                        <div class="col-md-4">

                                                            <input type="text" name="resetdate"

                                                                value="{{ date('m/d/Y',strtotime(Auth::user()->resetdate)) }}" id="resetdate"

                                                                class="form-control" readonly>

                                                        </div>

                                                    </div>

												</div>
												
											</div>
										</div>
										
										<div class="form-tab-title">
											<h4>Security Information</h4>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Security Q-1 :</label>
											<div class="col-md-6">
												<select name="que1" id="question1" class="form-control">
													<option value="What was your favorite place to visit as a child?" @if(Auth::user()->question1=='What was your favorite place to visit as a child?') selected @endif>What was your favorite place to visit as a child?</option>
													<option value="Who is your favorite actor, musician, or artist?" @if(Auth::user()->question1=='Who is your favorite actor, musician, or artist?') selected @endif> Who is your favorite actor, musician, or artist?</option>
													<option value="What is the name of your favorite pet?" @if(Auth::user()->question1=='What is the name of your favorite pet?') selected @endif> What is the name of your favorite pet?</option>
													<option value="In what city were you born?" @if(Auth::user()->question1=='In what city were you born?') selected @endif> In what city were you born?</option>
													<option value="What is the name of your first school?" @if(Auth::user()->question1=='What is the name of your first school?') selected @endif> What is the name of your first school?</option>
												</select>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Answer Q-1 :</label>
											<div class="col-md-6">
												<input type="password" name="ans1" value="{{Auth::user()->answer1}}" id="ans1" class="form-control" placeholder="" ><span toggle="#ans1" class="fa fa-fw fa-eye field-icon toggle-password1" style="position: absolute;top: 9px;right: 19px;"></span>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Security Q-2 :</label>
											<div class="col-md-6">
												<select name="que2" id="question2" class="form-control">
													<option value="What is your favorite movie?" @if(Auth::user()->question2=='What is your favorite movie?') selected @endif> What is your favorite movie?</option>
													<option value="What was the make of your first car?" @if(Auth::user()->question2=='What was the make of your first car?') selected @endif>What was the make of your first car?</option>
													<option value="What is your favorite color?" @if(Auth::user()->question2=='What is your favorite color?') selected @endif>What is your favorite color?</option>
													<option value="What is your father middle name?" @if(Auth::user()->question2=='What is your fathers middle name?') selected @endif> What is your father's middle name?</option>
													<option value="What is the name of your first grade teacher?" @if(Auth::user()->question2=='What is the name of your first grade teacher?') selected @endif> What is the name of your first grade teacher?</option>
												</select>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Answer Q-2 :</label>
											<div class="col-md-6">
												<input type="password" name="ans2" value="{{Auth::user()->answer2}}" id="ans2" class="form-control" placeholder="" ><span toggle="#ans2" class="fa fa-fw fa-eye field-icon toggle-password1" style="position: absolute;top: 9px;right: 19px;"></span>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Security Q-3 :</label>
											<div class="col-md-6">
												
												<select name="que3" id="question3" class="form-control">
													<option value="What was your high school mascot?" @if(Auth::user()->question3=='What was your high school mascot?') selected @endif>What was your high school mascot?</option>
													<option value="Which is your favorite web browser?" @if(Auth::user()->question3=='Which is your favorite web browser?') selected @endif> Which is your favorite web browser?</option>
													<option value="In what year was your father born?" @if(Auth::user()->question3=='In what year was your father born?') selected @endif> In what year was your father born?</option>
													<option value="What is the name of your favorite childhood friend?" @if(Auth::user()->question3=='What is the name of your favorite childhood friend?') selected @endif> What is the name of your favorite childhood friend?</option>
													<option value="What was your favorite food as a child?" @if(Auth::user()->question3=='What was your favorite food as a child?') selected @endif> What was your favorite food as a child?</option>
												</select>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Answer Q-3 :</label>
											<div class="col-md-6">
												<input type="password" name="ans3" value="{{Auth::user()->answer3}}" id="ans3" class="form-control" placeholder="" ><span toggle="#ans3" class="fa fa-fw fa-eye field-icon toggle-password1" style="position: absolute;top: 9px;right: 19px;"></span>
											</div>
										</div>
									</div>
									
									<div class="tab-pane" id="4">
										<div class="form-tab">
                                          <label class="col-md-3">Type of Entity :</label>
                                          <div class="col-md-6">
                                             <select type="text" class="form-control" name="typeofservice" id="typeofservice" placeholder="Enter Your Company Name" data-bv-field="typeofservice">
                                   <option value="">---Select---</option>
                                    <option value="C Corporation" @if(Auth::user()->typeofservice=='C Corporation') selected @endif>C Corporation</option>
                                    <option value="S Corporation" @if(Auth::user()->typeofservice=='S Corporation') selected @endif>S Corporation</option>
                                    <option value="LLC" @if(Auth::user()->typeofservice=='LLC') selected @endif>LLC</option>
                                    <option value="LLP" @if(Auth::user()->typeofservice=='LLP') selected @endif>LLP </option>
                                    <option value="Double Member LLC" @if(Auth::user()->typeofservice=='Double Member LLC') selected @endif>Double Member LLC</option>
                                    <option value="Single Member LLC" @if(Auth::user()->typeofservice=='Single Member LLC') selected @endif>Single Member LLC</option>
                                 </select>				
                                           </div>
                                        </div>

										<div class="form-tab-title">
											<h4>Formation Information</h4>
										</div>

										<div class="form-tab {{ $errors->has('state_of_formation') ? ' has-error' : '' }}">
											<label class="col-md-3">State of Formation :</label>
											<div class="col-md-2">
												<select name="state_of_formation" id="state_of_formation" class="form-control fsc-input state_of_formation">
												 @if(empty(Auth::user()->state_of_formation))
                                                   <option value="">---Select State---</option>
                                                   @else
                                                   <option value="{{ Auth::user()->state_of_formation}}">{{ Auth::user()->state_of_formation}}</option>
                                                   @endif
														<option value="AK">AK</option>
														<option value="AS">AS</option>
														<option value="AZ">AZ</option>
														<option value="AR">AR</option>
														<option value="CA">CA</option>
														<option value="CO">CO</option>
														<option value="CT">CT</option>
														<option value="DE">DE</option>
														<option value="DC">DC</option>
														<option value="FM">FM</option>
														<option value="FL">FL</option>
														<option value="GA">GA</option>
														<option value="GU">GU</option>
														<option value="HI">HI</option>
														<option value="ID">ID</option>
														<option value="IL">IL</option>
														<option value="IN">IN</option>
														<option value="IA">IA</option>
														<option value="KS">KS</option>
														<option value="KY">KY</option>
														<option value="LA">LA</option>
														<option value="ME">ME</option>
														<option value="MH">MH</option>
														<option value="MD">MD</option>
														<option value="MA">MA</option>
														<option value="MI">MI</option>
														<option value="MN">MN</option>
														<option value="MS">MS</option>
														<option value="MO">MO</option>
														<option value="MT">MT</option>
														<option value="NE">NE</option>
														<option value="NV">NV</option>
														<option value="NH">NH</option>
														<option value="NJ">NJ</option>
														<option value="NM">NM</option>
														<option value="NY">NY</option>
														<option value="NC">NC</option>
														<option value="ND">ND</option>
														<option value="MP">MP</option>
														<option value="OH">OH</option>
														<option value="OK">OK</option>
														<option value="OR">OR</option>
														<option value="PW">PW</option>
														<option value="PA">PA</option>
														<option value="PR">PR</option>
														<option value="RI">RI</option>
														<option value="SC">SC</option>
														<option value="SD">SD</option>
														<option value="TN">TN</option>
														<option value="TX">TX</option>
														<option value="UT">UT</option>
														<option value="VT">VT</option>
														<option value="VI">VI</option>
														<option value="VA">VA</option>
														<option value="WA">WA</option>
														<option value="WV">WV</option>
														<option value="WI">WI</option>
														<option value="WY">WY</option>
												</select>
												 @if ($errors->has('state_of_formation'))
	                                             <span class="help-block">
	                                             <strong>{{ $errors->first('state_of_formation') }}</strong>
	                                             </span>
	                                             @endif
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Legal Name :</label>
											<div class="col-md-6">
												<input type="text" name="formation_legalname" value="{{Auth::user()->formation_legalname}}" class="form-control" placeholder="Legal Name" >
											</div>
										</div>
										
										<div class="form-tab {{ $errors->has('contact_number') ? ' has-error' : '' }}">
											<label class="col-md-3">Control Number :</label>
											<div class="col-md-6">
												<input type="text" class="form-control" id="contact_number1" name="contact_number"  maxlength="7" readonly value="{{ Auth::user()->contact_number}}" style="text-transform: capitalize;" placeholder="Control Number">
												 @if ($errors->has('contact_number'))
	                                             <span class="help-block">
	                                             <strong>{{ $errors->first('contact_number') }}</strong>
	                                             </span>
	                                             @endif
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Secretary of State :</label>
											<div class="col-md-6">
												<div class="row">
													<div class="col-md-6">
														<a href="#" class="btn btn-primary btn-block btn-certi">Certificate of Formation</a>
													</div>
													<div class="col-md-6">
														<a href="#" class="btn btn-primary btn-block btn-certi">Articles of Incorporation</a>
													</div>
												</div>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Member Name :</label>
											<div class="col-md-6">
												<div class="row">
													<div class="col-md-4">
														<input type="text" name="agent_fname" value="{{Auth::user()->firstname}}" class="form-control" placeholder="" >
													</div>
													<div class="col-md-4">
														<input type="text" name="agent_mname" value="{{Auth::user()->middlename}}" class="form-control" placeholder="" >
													</div>
													<div class="col-md-4">
														<input type="text" name="agent_lname" value="{{Auth::user()->lastname}}" class="form-control" placeholder="">
													</div>
												</div>
											</div>
										</div>
									</div>
									
									<div class="tab-pane" id="5">
										
										<div class="form-tab-title">
											<h4>Federal</h4>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Federal ID :</label>
											<div class="col-md-6">
												<div class="row">
													<div class="col-md-6">
														<input type="text" name="federal_id" id="federal_id" value="{{Auth::user()->federal_id}}" class="form-control" placeholder="99-9999999" >
													</div>
												</div>
											</div>
										</div>
										
										<div class="form-tab">
											<label class="col-md-3">Type of Form To File :</label>
											<div class="col-md-6">
												<div class="row">
													<div class="col-md-6">
														<select type="text" name="type_form" class="form-control">
															<option value="">Select</option>
															<option value="Form-1120" @if(Auth::user()->type_form=='1120') selected @endif> 1120</option>
															<option value="Form-1120S"  @if(Auth::user()->type_form=='1120S') selected @endif> 1120S</option>
															<option value="Form-1020" @if(Auth::user()->type_form=='Form-1020') selected @endif>Form-1020</option>
															<option value="Form-1040-C/E" @if(Auth::user()->type_form=='Form-1040-C/E') selected @endif>Form-1040-C/E</option>
															<option value="Form-1065" @if(Auth::user()->type_form=='Form-1065') selected @endif>Form-1065</option>
															<option value="Form-1020S" @if(Auth::user()->type_form=='Form-1020S') selected @endif>Form-1020S</option>
														</select>
														 @if ($errors->has('type_form'))
			                                             <span class="help-block">
			                                             <strong>{{ $errors->first('type_form') }}</strong>
			                                             </span>
			                                             @endif
													</div>
												</div>
											</div>	
										</div>		
										<div class="form-tab">	
											<label class="col-md-3">Due Date :</label>
											<div class="col-md-6">
												<div class="row">											
													<div class="col-md-6">
														<input type="text" class="form-control" id="due_date" name="due_date" value="{{Auth::user()->due_date}}"  placeholder="Due Date" >
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="form-tab-button">
										<div class="col-md-12">
											<div class="col-md-7 col-md-offset-5">
												<button type="submit" class="btn_new_save" style="padding: 0px !important; width:78px !important;height:26px !important;border-radius: 7px !important;">Save</button>
												<a href='{{url('/VARR-Admin/dashboard')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;margin-left: 100px;margin-top: -46px;" > Cancel </a>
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
		<!-- END MAIN -->
		   <!-------start add contact detail module------------->

		   		<div id="myModalcustomershseetedit" class="modal fade" role="dialog" style="z-index: 1050;">
    <div class="modal-dialog" style="width:900px;">
        <form method="post" id="UpdateConversation" action="{{route('agencyagentupdatecoversationsheetedit')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}
            <input type="hidden" name="cs_id" id="connotes_id" value="">
            <!-- Modal content-->
            <div class="modal-content" style="width:900px;">
                <div class="modal-header">
                <span class="pull-left col-md-4" style="font-weight:700;">{{Auth::user()->id}}</span>
                        <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Conversation Sheet</h4>
                         @if(Auth::user()->usertype=='Agency')
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{Auth::user()->company_name}}</span>
                        @else
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{Auth::user()->fname}} @if(Auth::user()->mname) {{Auth::user()->mname}} @endif {{Auth::user()->lname}}</span>
                        @endif
                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:900px;">
                    <div style="max-width:700px; margin:0px auto;">
                        <div class="row mt-3" style="margin-top:20px;">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-5 text-right" style="padding-right:28px!important;"><strong>Date:</strong></label>
                                        <div class="col-md-5" style="padding-left:2px!important; padding-right:0px!important">
                                         <!--<input type="text" class="form-control effective_date2"/>-->
                                            <input type="text" name="date" id="con_date" class="form-control" value="{{date('m-d-Y')}}" placeholder="Date" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-3 text-right" style="padding-left: 0px; padding-right: 25px!important;" ><strong>Day:</strong></label>
                                        <div class="col-md-7" style="padding-right: 0px!important; padding-left: 0px;">
                                            <input type="text" name="day" id="con_day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-3"><strong>Time:</strong></label>
                                        <div class="col-md-8" style="width: 174px;">
                                            <input type="text" name="time" id="con_time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            

                            <div class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }} col-md-7">
                                <div class="row">
                                    <label class="control-label col-md-4" style=" text-align:right; width:122px;"><strong>Related to:</strong></label>
                                    <div class="col-md-6">
                                        <div class="">
                                            <select class="form-control" name="conrelatedname" id="conrelatedname_edit_conversation" required>
                                                <option value="">Select</option>
                                                @foreach($relatedNames as $related)
                                                <option value="{{$related->relatednames}}">{{$related->relatednames}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @if($errors->has('conrelatedname'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('conrelatedname') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="col-md-1" style="padding-left:6px; margin-top:3px; display: flex;">
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp; 
                                        <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" id="editemployeeuserid" name="editemployeeuserid" value>
                        <input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>
                        <input type="hidden" id="editcustomerid" name="editcustomerid" value>
                       
                        
                       
                        <input type="hidden" id="editemployeeuserid" name="editemployeeuserid" value>
                        <div class="form-group" id="insurancecompanyid_ins" style="display:none;">
                            <div class="row">
                                <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Insurance Co. &nbsp;:</strong></label>
                                <div class="col-md-5">
                                    <select class="form-control" name="insurancecompanyid" id="editinsurancecompanyid">
                                        <option value="">Select</option>
                                      
                                    </select>
                                    <input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>
                                </div>

                            </div>
                        </div>
                       
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Subject:</strong></label>
                                <div class="col-md-9">
                                    <textarea rows="3" cols="12" class="form-control" id="condescription_edit" name="condescription"> </textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Details:</strong></label>
                                <div class="col-md-9">
                                    <textarea rows="3" cols="12" class="form-control" id="connotes_edit" name="connotes"> </textarea>

                                </div>
                            </div>
                        </div>

                        <div class="form-tab-button" style="margin-left:25%">
                            <div class="row">
                                <div class="col-md-2" style="width:22%">
                                    <input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save">
                                </div>
                                <div class="col-md-2" style="width:22%">
                                    <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>


<!--Modal Notes Start-->
<div id="myModalnotesedit" class="modal fade" role="dialog" style="z-index: 1050;">
    <div class="modal-dialog" style="width:900px;">
        <form method="post" id="saveNotes" action="{{route('agencyagentupdatenotesheet')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}

            <input type="hidden" name="edit_notes_id" id="edit_notes_id" value="">
            <!-- Modal content-->
            <div class="modal-content" style="width:900px;">
                <div class="modal-header">
                <span class="pull-left col-md-4" style="font-weight:700;">{{Auth::user()->id}}</span>
                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Note</h4>
                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{Auth::user()->fname}} @if(Auth::user()->mname) {{Auth::user()->mname}} @endif {{Auth::user()->lname}}</span>
                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:900px;">
                    <div style="max-width:700px; margin:0px auto;">
                        <div class="row mt-3" style="margin-top:20px;">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-5 text-right"  style="padding-right:28px!important;" ><strong>Date:</strong></label>
                                        <div class="col-md-6" style="padding-left:12px!important; padding-right:0px!important;">
                                         <!--<input type="text" class="form-control effective_date2"/>-->
                                            <input type="text" name="notedate" id="note_date" class="form-control" value="{{date('m-d-Y')}}" placeholder="Date" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-4 text-right" style="padding-right:15px;"><strong>Day:</strong></label>
                                        <div class="col-md-6" style=" padding-right:0px!important; padding-left:0px!important;">
                                            <input type="text" name="noteday" id="note_day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-3"><strong>Time:</strong></label>
                                        <div class="col-md-5" style="padding-right:0px!important;">
                                            <input type="text" name="notetime" id="note_time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">   
                           
                            <div class="form-group{{ $errors->has('notesrelated') ? ' has-error' : '' }}  col-md-7">
                                <div class="row">
                                    <label class="control-label col-md-4 text-right"><strong>Related to :</strong></label>
                                    <div class="col-md-6">
                                        <div class="">
                                            <select class="form-control" name="noterelated" id="note_relatedname_edit" required>
                                                <option>Select</option>
                                                @foreach($notesRelated as $notesRelated)
                                                <option value="{{$notesRelated->notesrelated}}">{{$notesRelated->notesrelated}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @if($errors->has('notesrelated'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('notesrelated') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="col-md-1" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:right; display: flex;">
                                        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp; 
                                        <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <input type="hidden" id="editnoteemployeeuserid" name="editnoteemployeeuserid" value>
                        <input type="hidden" id="editnoteinsurancecompanyid" name="editnoteinsurancecompanyid" value>
                        <input type="hidden" id="editnotecustomerid" name="editnotecustomerid" value>
                       

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>Types of Note: <span class="star-required">*</span></strong></label>
                                <div class="col-md-5">
                                    <select class="form-control" name="notesrelatedcat" id="editnotesrelatedcat" required>
                                        <option value="">Select</option>
                                        <option>Permenant Note</option>
                                        <option>Temporary  Note</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>Note:</strong></label>
                                <div class="col-md-9" style="padding-right:10px;">
                                    <textarea rows="3" cols="12" class="form-control" id="types_of_notes_edit" name="notes"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>
                                <div class="col-md-2">
                                    <input class="btn_new_save btn-primary1" id="recInsert2" type="submit" name="submit" value="Save">
                                </div>
                                <div class="col-md-2">
                                    <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

        </form>
    </div>
</div> 

		   <div id="admincontactdetailpopup" class="modal fade" role="dialog">

<div class="modal-dialog" style="width:850px;">



	<!-- Modal content-->

	<div class="modal-content note" style="width:850px;">

		<div class="modal-header">

			<button type="button" class="close" data-dismiss="modal">&times;</button>

			<h4 class="modal-title"> Add Contact Detail</h4>

		</div>

		<form action="" method="post">

			{{csrf_field()}}

			<div class="modal-body" style="width:1000px;">

			  <div class="form-tab">

											<label class="control-label col-md-3">Name <span class="star-required">*</span>:</label>

											<div class="col-md-6">

												<div class="row">

													<div class="col-md-3">

														<select type="text" class="form-control txtOnly" id="nametype" name="nametype">

															<option value="mr" >Mr.</option>

															<option value="mrs">Mrs.</option>

															<option value="miss">Miss.</option>

														</select>			

													</div>



													<div class="col-md-4">

														<input type="text" class="form-control textonly" id="firstname" name="firstname" placeholder="First">				

													</div>



													<div class="col-md-1"><div class="row">

															<input type="text" class="form-control textonly" id="middlename" name="middlename" maxlength="1" placeholder="M">				

														</div>

													</div>

													<div class="">

														<div class="col-md-4">

															<input type="text" class="form-control textonly" id="lastname" name="lastname" placeholder="Last">				

														</div>

													</div>  

												</div>

											</div> 

										</div>

										<div class="form-tab">

											<label class="control-label col-md-3">Address 1 :</label>

											<div class="col-md-6">

												<input type="text" class="form-control" id="contact_address1" name="contact_address1"  placeholder="Address 1">				

											</div>

										</div>

										<div class="form-tab">

											<label class="control-label col-md-3">Address 2 :</label>

											<div class="col-md-6">

												<input type="text" class="form-control" id="contact_address2" name="contact_address2" placeholder="Address 2">				

											</div>

										</div>

										<div class="form-tab">

											<label class="control-label col-md-3">City / State / Zip :</label>

											<div class="col-md-2">

												<input name="city_1" value="" type="text" id="city_1" class="textonly form-control">

											</div>

											<div class="">

												<div class="col-md-2">

													<select name="state" id="stateId1" class="form-control">

														<option value="GA">GA</option>

														<option value="AK">AK</option>

														<option value="AS">AS</option>

														<option value="AZ">AZ</option>

														<option value="AR">AR</option>

														<option value="CA">CA</option>

														<option value="CO">CO</option>

														<option value="CT">CT</option>

														<option value="DE">DE</option>

														<option value="DC">DC</option>

														<option value="FM">FM</option>

														<option value="FL">FL</option>

														<option value="GA">GA</option>

														<option value="GU">GU</option>

														<option value="HI">HI</option>

														<option value="ID">ID</option>

														<option value="IL">IL</option>

														<option value="IN">IN</option>

														<option value="IA">IA</option>

														<option value="KS">KS</option>

														<option value="KY">KY</option>

														<option value="LA">LA</option>

														<option value="ME">ME</option>

														<option value="MH">MH</option>

														<option value="MD">MD</option>

														<option value="MA">MA</option>

														<option value="MI">MI</option>

														<option value="MN">MN</option>

														<option value="MS">MS</option>

														<option value="MO">MO</option>

														<option value="MT">MT</option>

														<option value="NE">NE</option>

														<option value="NV">NV</option>

														<option value="NH">NH</option>

														<option value="NJ">NJ</option>

														<option value="NM">NM</option>

														<option value="NY">NY</option>

														<option value="NC">NC</option>

														<option value="ND">ND</option>

														<option value="MP">MP</option>

														<option value="OH">OH</option>

														<option value="OK">OK</option>

														<option value="OR">OR</option>

														<option value="PW">PW</option>

														<option value="PA">PA</option>

														<option value="PR">PR</option>

														<option value="RI">RI</option>

														<option value="SC">SC</option>

														<option value="SD">SD</option>

														<option value="TN">TN</option>

														<option value="TX">TX</option>

														<option value="UT">UT</option>

														<option value="VT">VT</option>

														<option value="VI">VI</option>

														<option value="VA">VA</option>

														<option value="WA">WA</option>

														<option value="WV">WV</option>

														<option value="WI">WI</option>

														<option value="WY">WY</option>

													</select>

												</div>

											</div>

											<div class="">

												<div class="col-md-2">

													<input name="zip_1" value="" type="text" id="zip_1" class="form-control zip">

												</div>

											</div>

										</div>

										<div class="form-tab">

											<label class="control-label col-md-3">Telephone 1 :</label>

											<div class="col-md-2">

												<input name="mobile_1" placeholder="(999) 999-9999" type="tel" id="mobile_1" class="form-control phone" onkeypress="return isNumberKey(event)">

											</div>

											<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin ">

												<select name="mobiletype_1" id="mobiletype_1" class="form-control">

													<option value="Mobile">Mobile</option>

													<option value="Office">Office</option>



													<option value="Other">Other</option>

												</select>

											</div>

											<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

												<input class="form-control fsc-input" onkeypress="return isNumberKey(event)" id="ext2_1" name="ext2_1" readonly placeholder="Ext" type="text">

											</div>

										</div>





										<div class="form-tab">

											<label class="control-label col-md-3">Telephone 2 :</label>

											<div class="col-md-2">

												<input name="mobile_2" placeholder="(999) 999-9999" value="" type="tel" id="mobile_2" class="form-control phone" onkeypress="return isNumberKey(event)">

											</div>

											<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin ">

												<select name="mobiletype_2" id="mobiletype_2" class="form-control">

													<option value="Mobile">Mobile</option>

													<option value="Office">Office</option>

													<option value="Other">Other</option>

												</select>

											</div>

											<div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

												<input class="form-control fsc-input" readonly  id="ext2_2" onkeypress="return isNumberKey(event)"  name="ext2_2"   placeholder="Ext" type="text">

											</div>

										</div>

										<!-- <div class="form-tab" style="margin-bottom:0px;">

											<label class="control-label col-md-3"></label>

											<div class="col-md-5">

												<label><input type="checkbox" class="" name="faxbli1" id="faxbli1" onclick="faxbli(this.form)"> Same As Above Business Fax</label>

											</div>



										</div> -->

										<div class="form-tab">

											<label class="control-label col-md-3">Fax No. :</label>

											<div class="col-md-4">



												<input name="contact_fax_1" placeholder="(999) 999-9999" value="" type="tel" id="contact_fax_1" class="phone form-control" onkeypress="return isNumberKey(event)">



											</div>



										</div>

										<!-- <div class="form-tab">

											<label class="control-label col-md-3"></label>

											<div class="col-md-5">

												<label><input type="checkbox" class="" name="emailbli1"  id="emailbli1" onclick="emailbli(this.form)"> Same As Above Email</label>

											</div>



										</div> -->

										<div class="form-tab">

											<label class="control-label col-md-3">Email <span class="star-required">*</span>:</label>

											<div class="col-md-4">

												<input type="text" class="form-control" id="email_1" name="email_1" value="">	

											</div>            

										</div>

				<div class="form-tab">

					<div class="col-md-7 col-md-offset-3">

						<div class="row" >

							<div class="col-md-3" style="margin-left: 17% !important;">

								<input type="button" class="btn_new_save" id="primaryAddcontact" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">

							</div>

							<div class="col-md-3" style="margin-left: -9% !important;">

								<a data-dismiss="modal" class="btn btn-danger btn_new_cancel"   style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a>

							</div>

						</div>

					</div>

				</div>

			</div>

		</form>

	</div>

</div>		

</div>



<script>
$('document').ready(function() {
	    function getConvrsationsheet(id){
    $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
    });
    $.ajax({
    type: "post",
            url: "{{ route('editcoversationsheet') }}",
            data: {id:id},
            success: function(data)
            {
                var date_arr = data['creattiondate'].split("-");
                var creationdate = date_arr[1]+'/'+date_arr[2]+'/'+date_arr[0];

                $('#con_date').val(creationdate);
                $('#con_day').val(data['day']);
                $('#con_time').val(data['time']);
                $("#type_user_edit_conversation option[value='" + data['type_user'] + "']").prop("selected", true);
                $("#conrelatedname_edit_conversation option[value='" + data['conrelatedname'] + "']").prop("selected", true);
                $('#condescription_edit').val(data['condescription']);
                $('#connotes_edit').val(data['connotes']);
                $('#connotes_id').val(data['id']);
                $('#editemployeeuserid').val(data['employeeuserid']);
                $('#editinsurancecompanyid').val(data['insurancecompanyid']);
                $('#editcustomerid').val(data['customerid']);
                $('#editagentbrokerid').val(data['agentbrokerid']);
                $('#employeeuserid').val(data['employeeuserid']);
                $('#edittype_user_edit_conversation').val(data['type_user']);
                $("#type_user_edit_conversation").trigger('change');
                setTimeout(function(){

                $("#employeeuserid option[value='" + data['employeeuserid'] + "']").prop("selected", true);
                }, 1000);
                $('#myModalcustomershseetedit').modal('show');
            }
    });
    }
     function getNotesheet(id){
    $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
    });
    $.ajax({
    type: "post",
            url: "{{ route('editnotesheet') }}",
            data: {id:id},
            success: function(data)
            {
//                console.log(data);return;
            $('#note_date').val(data['creattiondate']);
            $('#note_day').val(data['noteday']);
            $('#note_time').val(data['notetime']);
            $("#note_type_user_edit option[value='" + data['notetype_user'] + "']").prop("selected", true);
            $("#note_relatedname_edit option[value='" + data['noterelated'] + "']").prop("selected", true);
            $('#types_of_notes_edit').val(data['notes']);
            $('#editnotesrelatedcat').val(data['notesrelatedcat']);
            $('#edit_notes_id').val(data['id']);
            $('#editnoteemployeeuserid').val(data['noteemployeeuserid']);
            $('#editnoteinsurancecompanyid').val(data['noteinsurancecompanyid']);
            $('#editnotecustomerid').val(data['notecustomerid']);
            $('#editnoteagentbrokerid').val(data['noteagentbrokerid']);
            $('#editnote_type_user_edit').val(data['notetype_user']);
            $("#note_type_user_edit").trigger('change');
//                    setTimeout( function(){ 
//                        
//                        $("#clientidseditsubjectnote option[value='"+data['clientids']+"']").prop("selected", true);
//                    }  , 1000 );
            $('#myModalnotesedit').modal('show');
            }
    });
    }
});
	$("#company_telphone").mask("(999) 999-9999");
	$("#company_zip").mask("99999");
	$("#company_tel_ext").mask("99999");
	$("#company_fax").mask("(999) 999-9999");
	$("#zip").mask("99999");
	$("#telephone").mask("(999) 999-9999");
	$("#telephone_ext").mask("99999");
	$("#telephone2").mask("(999) 999-9999");
	$("#telephone2_ext").mask("99999");
	$("#fax").mask("(999) 999-9999");
	$("#contact_number").mask("(999) 999-9999");
	$("#federal_id").mask("99-9999999");
</script>

<script>
//var date = $('#company_tel_ext').val();
$('#company_tel_type').on('change', function() {

if(this.value=='Office')
{
	//alert('gg');
document.getElementById('company_tel_ext').removeAttribute('readonly');
$('#company_tel_ext').val();
}
else
{
document.getElementById('company_tel_ext').readOnly =true;
$('#company_tel_ext').val('');
}
})
</script>

<script>
$('#telephone_type').on('change', function() {
if(this.value=='Office')
{
	//alert('gg');
document.getElementById('telephone_ext').removeAttribute('readonly');
$('#telephone_ext').val();
}
else
{
document.getElementById('telephone_ext').readOnly =true;
$('#telephone_ext').val('');
}
})
</script>
<script>
$('#telephone2_type').on('change', function() {
if(this.value=='Office')
{
	//alert('gg');
document.getElementById('telephone2_ext').removeAttribute('readonly');
$('#telephone2_ext').val();
}
else
{
document.getElementById('telephone2_ext').readOnly =true;
$('#telephone2_ext').val('');
}
})
</script>

<script type="text/javascript" src="{{URL::asset('admincss/js/passwordst.js')}}"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>

<script>
   $.ajaxSetup({
       headers:
       {
           'X-CSRF-Token': $('input[name="_token"]').val()
       }
   });
   $(document).ready(function() {
   
   $('#adminprofile').bootstrapValidator({        
           feedbackIcons: {
               valid: 'glyphicon glyphicon-ok',
               invalid: 'glyphicon glyphicon-remove',
               validating: 'glyphicon glyphicon-refresh'
           },
   		fields: {
   			newpassword: {
           	validators: {
               notEmpty: {
                   message: 'The password is required and cannot be empty'
               },
               regexp:
            	{
            
           	regexp: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]{8}/,
   
           	message: 'The password should contain Minimum 8 and Maximum 12 characters at least 1 Uppercase Alphabet, 1 Lowercase Alphabet, 1 Number and 1 Special Character:'
   	   		},
   	 
   				different: {
   					field: 'password',
   					message: 'The password cannot be the same as Current Password'
   				}
           	}
       	},


    			password: {
                validators: {
                    notEmpty: {
                        message: 'Please Enter Your Current Password'
					},	
                    /*remote: {
                        message: 'The Password is not available',
                        //url: '{{ URL::to('/VARR-Admin/profile/checkpassword') }}',
                        data: {
                            type: 'password'
                        },
                        type: 'post'
                    }*/																		
                }
            },
               cpassword: {
                   validators: {  
   					notEmpty: {  
   						message: 'The confirm password is required and can\'t be empty'  
   					},  
   					identical: {  
   						field: 'newpassword',  
   						message: 'The password and its confirm are not the same'  
   					},  
   					different: {  
   						field: 'password',  
   						message: 'The password can\'t be the same as Old Password'  
   					}  
   				}  
               },
               }
           }).on('success.form.bv', function(e) {
               $('#adminprofile').slideDown({ opacity: "show" }, "slow") // Do something ...
                   $('#adminprofile').data('bootstrapValidator').resetForm();
               // Prevent form submission
               e.preventDefault();
               // Get the form instance
               var $form = $(e.target);
   
               // Get the BootstrapValidator instance
               var bv = $form.data('bootstrapValidator');
   
               // Use Ajax to submit form data
               $.post($form.attr('action'), $form.serialize(), function(result) {
                  // console.log(result);
               }, 'json');
           });
   });
</script>


<script>
var i = 1;

$('select[name*="agent_position[]"]').change(function() {
    var selectedOptions = $('select option:selected'); 
    $('select option').removeAttr('disabled');
    selectedOptions.each(function() {        
        var value = this.value; 
        if (value !== ''){           
        var id = $(this).parent('select[name*="agent_position[]"]').prop('id');		
        var options = $('select[name*="agent_position[]"]:not(#' + id + ') option[value=' + value + ']');
        options.prop('disabled', 'true');
 if (value == 'CEO'){
$(".agent_position option[value='Sec']").remove();
}
else if(value == 'CFO')
{
$(".agent_position option[value='Sec']").remove();
}
else if(value != 'CFO')
{
$(".agent_position").append('<option value="Sec">CEO / CFO / Sec.</option>');
}
else if(value != 'CEO')
{
$(".agent_position").append('<option value="Sec">CEO / CFO / Sec.</option>');
}
else
{
//
}
        }
else
{

}
    });
});

</script>

<script>
$('#state_of_formation').on('change', function() {
  //  alert( this.value ); // or $(this).val()
  if(this.value == "") {
    $('#legal_name1').show();
    $('#legal_name').hide();
  } else {
    $('#legal_name1').hide();
    $('#legal_name').show();
  }
});
</script>
<script>
   $(document).ready(function(){
$(document).on('change','.state_of_formation', function()
   	{
   		var id = $(this).val();
   		$.get('{!!URL::to('getcontrol')!!}?id='+id, function(data)
   		{ 
              $('#contact_number1').empty();
              $.each(data, function(index, subcatobj)
   		   {
   			   $('#contact_number1').val(subcatobj.controlname);
   		   })
   
   		});
   			
   	});
   });


</script>

<script>
$(document).on("change", ".numeric1", function() {

    var sum = 0; 
    $(".numeric1").each(function(){
	sum += +$(this).val().replace("%", "");
	var num = parseFloat($(this).val());
        $(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")+"%");
        //$(".numeric2").val(num.toFixed(2)); 
    });
if(sum > 100)
{
$(".total").val(sum.toFixed(2)+"%");
$('.btn-primary1').addClass("disabled");
}
else if(sum < 100)
{
$(".total").val(sum.toFixed(2)+"%");
$('.btn-primary1').addClass("disabled");
}
else if(sum = 100)
{
$(".total").val(sum.toFixed(2)+"%");
$('.btn-primary1').removeClass("disabled");
}
else
{
$(".total").val(sum.toFixed(2)+"%");
$('.btn-primary1').removeClass("disabled");
}
});
</script>

<script> 
	function FillBilling(f) { 
		if(f.billingtoo.checked == true) { f.agent_fname2.value = f.agent_fname.value; f.agent_mname2.value = f.agent_mname.value; f.agent_lname2.value = f.agent_lname.value; } } 
</script>

<script>
	
	 $(".effective_date").datepicker();

	 $("#due_date1").datepicker();

	 $("#due_date2").datepicker();

	 $(".Expiredate").datepicker();
	 
	 $("#due_date").datepicker();
	 

	var room = 1;
function education_fields() {
 
    room++;
    var objTo = document.getElementById('education_fields')
    var divtest = document.createElement("div");
	divtest.setAttribute('class', 'form-group removeclass'+room);
    divtest.innerHTML = "<div class='share_tabs'><div class='share_tab share_firstn'><input type='text' class='form-control-insu' name='agent_fname1[]' placeholder='First Name'></div><div class='share_tab share_m'><input type='text' class='form-control-insu' name='agent_mname1[]' placeholder='M'></div><div class='share_tab share_lastn'><input type='text' class='form-control-insu' name='agent_lname1[]' placeholder='Last Name'></div><div class='share_tab share_position'><select name='agent_position[]' id='' class='form-control-insu'><option value=''>Position</option><option value='CEO'>CEO</option><option value='CFO'>CFO</option><option value='Secretary'>Secretary</option><option value='Sec'>CEO / CFO / Sec.</option></select></div><div class='share_tab share_persentage'><input class='form-control-insu numeric1' name='agent_per[]' placeholder='' type='text'></div><div class='share_tab share_date'><input type='text' class='effective_date Expiredate form-control-insu' name='effective_date[]' placeholder='Effective Date'></div><div class='share_remove'><input name='conid[] value='' type='hidden' placeholder='' id='conid' class='textonly form-control' /><button class='btn btn-danger' type='button' onclick='remove_education_fields("+ room +");'>Remove </button></div></div>";
	var rdiv = 'removeclass'+room;
	//var rdiv1 = 'Schoolname'+room;
    
    objTo.appendChild(divtest)
	$(".effective_date").datepicker();
}
   function remove_education_fields(rid) {
	   $('.removeclass'+rid).remove();
   }
  
   
 </script>


<script>
   function showDiv(elem){ 
      if(elem.value == 'S Corporation ( Form-1120S)'){ 

$('#due_date').val('March 15th <?php echo date('Y');?>');
   }
else if(elem.value == 'C Corporation ( Form-1120)'){ //alert();
        $('#due_date').val('March 15th <?php echo date('Y');?>');
   }

   else
   {
   document.getElementById('hidden_div').style.display = "block";
   }
   }
</script>

<script>
   $(document).ready(function(){
   	$(document).on('change','#typeofservice', function()
   	{
   		//console.log('htm');
   		var id = $(this).val();
   		$.get('{!!URL::to('/faderal')!!}?id='+id, function(data)
   		{  $('#typeofcorp').empty();$('#due_date').empty();$('#type_form').empty();$('#due_date1').empty();$('#type_form1').empty();$('#fedral_state').empty();
//$('#type_form').append('<option value="">Select</option>');
//$('#type_form1').append('<option value="">Select</option>');
//$('#fedral_state').append('<option value="">Select</option>');
              $.each(data, function(index, subcatobj)
   		   {
$('#typeofcorp').append('<option value="'+subcatobj.authority_name+'">'+subcatobj.authority_name+' ('+subcatobj.telephone+')</option>');
$('#type_form').append('<option value="'+subcatobj.telephone+'">'+subcatobj.telephone+'</option>');
   		  // $('#type_form').val(subcatobj.telephone);
  $('#due_date').val(subcatobj.address);
  $('#due_date1').val(subcatobj.address);
 $('#fedral_state').append('<option value="'+subcatobj.city+'">'+subcatobj.city+'</option>');
 $('#type_form1').append('<option value="'+subcatobj.city+' '+subcatobj.zip+'">'+subcatobj.city+' '+subcatobj.zip+'</option>');
})
   
   		});
   			
   	});
   });
</script>

	
	<script type="text/javascript">
		$(document).ready(function(){
			var maxField = 5;
			//Input fields increment limitation
			var addButton = $('#add_row');
			//Add button selector
			var wrapper = $('.insu_tabs');
			//Input field wrapper
			var fieldHTML = "<div class='insu_tabs'><div class='insu_tab insu_state'><label>State :</label><select name='' id='' class='form-control-insu' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='insu_tab insu_type_l'><label>Type of License :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Life</option><option value=''>Health</option><option value=''>Life & Health</option><option value=''>Property & Casualty</option></select></div><div class='insu_tab insu_licen_id'><label>License # :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_license'><label>License ?? :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Agent</option><option value=''>Broker</option><option value=''>Company Name</option></select></div><div class='insu_tab insu_expire'><label>Expire Date :</label><input type='text' class='form-control-insu Expiredate' placeholder='' ></div><div class='insu_tab insu_notes'><label>Notes :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_remove'><button id='delete_row' type='button' class='removebtn btn-danger'>Remove</button></div>";
			//New input field html 
			var x = 1;
			//Initial field counter is 1
			$(addButton).click(function(){
				//Once add button is clicked
				if(x < maxField){
				//Check maximum number of input fields
				x++;
				//Increment field counter
				$(wrapper).append(fieldHTML);
				// Add field html
				}
			}
			);
			$(wrapper).on('click', '#delete_row', function(e){
				//Once remove button is clicked
				e.preventDefault();
				$(this).parent().parent('div').remove();
				//Remove field html
				// $(this).parent().parent('div').remove();
				x--;
				//Decrement field counter
			}
			);
		});
	</script>
 <script>

function getContact(id) {

	$.ajaxSetup({

		headers: {

			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

		}

	});

	$.ajax({

		type: "post",

		url: "{{ route('editMemberContactInfo') }}",

		data: {

			id: id

		},

		success: function(data) {

			$('#edit_nametype').val(data['nametype']);

			$('#edit_firstname').val(data['first_name']);

			$('#edit_middlename').val(data['middle_name']);

			$('#edit_lastname').val(data['last_name']);                    

			$('#edit_contact_address1').val(data['con_address1']);

			$('#edit_contact_address2').val(data['con_address2']);

			$('#edit_city_1').val(data['city_1']);

			$('#edit_stateId1').val(data['state_1']);

			$('#edit_zip_1').val(data['zip_1']);

			$('#edit_mobile_1').val(data['telephone_1']);

			$('#edit_mobiletype_1').val(data['telephonetype_1']);

			$('#edit_ext2_1').val(data['telephoneext_1']);

			if(data['telephonetype_1'] == 'Office')

			{

				$('#edit_ext2_1').removeAttr('readonly');

			}

			else

			{

				$('#edit_ext2_1').attr('readonly','readonly');

				$('#edit_ext2_1').val('');

			}

			if(data['telephonetype_2'] == 'Office')

			{

				$('#edit_ext2_2').removeAttr('readonly');

			}

			else

			{

				$('#edit_ext2_2').attr('readonly','readonly');

				$('#edit_ext2_2').val('');

			}

			$('#edit_mobile_2').val(data['telephone_2']);

			$('#edit_mobiletype_2').val(data['telephonetype_2']);

			$('#edit_ext2_2').val(data['telephoneext_2']);

			$('#edit_contact_fax_1').val(data['contact_fax_1']);

			$('#edit_email_1').val(data['email_1']);

			$('#editcontactid').val(data['id']);

			$('#editContact').modal('show');

		}

	});

}

function faxbli(f) { //alert(f.faxbli1.checked);

		if (f.faxbli1.checked == true) { //alert(f.fax.value);

			$('#contact_fax_1').val(f.fax.value);

			$('#contact_fax_1').attr('readonly', 'readonly');

		} else {

			$('#contact_fax_1').val('');

			$('#contact_fax_1').removeAttr('readonly');

		}

	}

	function emailbli(f) { //alert();

		if (f.emailbli1.checked == true) {//alert();

			$('#email_1').val(f.email.value);

			$('#email_1').attr('readonly', 'readonly');

		} else {

			$('#email_1').val('');

			$('#email_1').removeAttr('readonly');

		}

	}

	

$("#mobile_1").mask("(999) 999-9999");

$("#mobile_2").mask("(999) 999-9999");

$("#contact_fax_1").mask("(999) 999-9999");

$("#zip_1").mask("99999");

$("#edit_mobile_1").mask("(999) 999-9999");

$("#edit_mobile_2").mask("(999) 999-9999");

$("#edit_contact_fax_1").mask("(999) 999-9999");

$("#edit_zip_1").mask("99999");



$('#zip').mask("99999");

	

	

	  $('#telephone1').mask("(999) 999-9999");

	  $('#telephone1').attr("placeholder", "(000) 000-0000");

	

	  $('#telephone2').mask("(999) 999-9999");

	  $('#telephone2').attr("placeholder", "(000) 000-0000");

	

	  $('#fax').mask("(999) 999 -9999");

	  $('#fax').attr("placeholder", "(000) 000-0000");

	   $("#countries_states1").change(function()

					   {

	var id=$(this).val();

	  if(id=='USA')

	{

		  $('#zip').mask("99999");

	

	  //$('#zipcodes').mask("99999");

	  $('#telephone1').mask("(999) 999-9999");

	  $('#telephone1').attr("placeholder", "(000) 000-0000");

	

	  $('#telephone2').mask("(999) 999-9999");

	  $('#telephone2').attr("placeholder", "(000) 000-0000");

	

	  $('#fax').mask("(999) 999 -9999");

	  $('#fax').attr("placeholder", "(000) 000-0000");

	

	 }

	else

	{

			  $('#zip').mask("999999");

	

	  $('#zipcodes').mask("999999");

	  $('#telephone1').mask("99999 99999");

	  $('#telephone1').attr("placeholder", "00000 00000");

	  $('#telephone2').mask("99999 99999");

	  $('#telephone2').attr("placeholder", "00000 00000");

		

	  $('#fax').mask("99999 99999");

	  $('#fax').attr("placeholder", "00000 00000");

		

	}

					   });



$('#primaryAddcontact').click(function(){

var customerid = $('#adminformId').val();

var nametype = $('#nametype').val();

var firstname = $('#firstname').val();

var middlename = $('#middlename').val();

var lastname = $('#lastname').val();

var con_address1 = $('#contact_address1').val();

var con_address2 = $('#contact_address2').val();

var city_1 = $('#city_1').val();

var state_1 = $('#stateId1').val();

var zip_1 = $('#zip_1').val();

var mobile_1 = $('#mobile_1').val();

var mobiletype_1 = $('#mobiletype_1').val();

var ext2_1 = $('#ext2_1').val();

var mobile_2 = $('#mobile_2').val();

var mobiletype_2 = $('#mobiletype_2').val();

var ext2_2 = $('#ext2_2').val();

var faxbli1 = $('#faxbli1').val();

var contact_fax_1 = $('#contact_fax_1').val();

var emailbli1 = $('#emailbli1').val();

var email_1 = $('#email_1').val();

if (nametype == "" || firstname == "" || lastname == "" || email_1 == "") {

	alert("Please Fill All Required Field");

	return false;

}

else {

	$.ajaxSetup({

		headers: {

			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

		}

	});

	$.ajax({

		url:  "{{ route('addCustomer') }}",

		type: "post",

		data: {

				customerid: customerid,

				nametype: nametype,

				firstname: firstname,

				middlename: middlename,

				lastname: lastname,

				con_address1: con_address1,

				con_address2: con_address2,

				city_1: city_1,

				state_1: state_1,

				zip_1: zip_1,

				mobile_1: mobile_1,

				mobiletype_1: mobiletype_1,

				ext2_1: ext2_1,

				mobile_2: mobile_2,

				mobiletype_2: mobiletype_2,

				ext2_2: ext2_2,

				faxbli1: faxbli1,

				contact_fax_1: contact_fax_1,

				emailbli1: emailbli1,

				email_1: email_1,

		},

		dataType: "json",

		success: function(response){

			

			if (response['data'] == true){

				 $('#admincontactdetailpopup').modal('hide');
				  $('.modal-backdrop ').addClass('out');
				  $('.modal-backdrop').removeClass('in');
				  
			$('.recordcontactUpdate').text(response['message']).show().fadeOut(3000);

			$("#addcontactdetailTable").load(" #addcontactdetailTable");

			}



		}

	});

}

});
 $("#primaryAddcontactproduct").click(function(){
	
  $.ajaxSetup({
	headers: {
		'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	}
});

  var name = $('#typeofinsurance option:selected').text();

var type = $('#businesstypeproduct').val();
var memberid = $('#adminformId').val();

$.ajax({
	type: "post",
	url: "{{ route('addCustomerproduct') }}",
	data: {
		name: name,type:type,memberid:memberid
	},
	success: function(response) {
		 
			if (response['data'] === true){
			 $('#admincontactdetailproduct').hide();
			 $('.modal-backdrop').hide();
			   location.reload();
			//$('.recordcontactUpdate').text(response['message']).show().fadeOut(5000);

			//$("#addcontactdetailTableproduct").load(" #addcontactdetailTableproduct");


			}
	}
});
});
 $('.deleteproduct').on('click',function() {
	var id=$(this).data("id");
	   $.ajaxSetup({
	headers: {
		'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	}
});
	 $.ajax({
	type: "post",
	url: "{{ route('deleteproductype') }}",
	data: {
		id: id
	},
	success: function(response) {
		 
			if (response['data'] === true){
			 location.reload();
			//$('.recordcontactUpdate').text(response['message']).show().fadeOut(5000);

			//$("#addcontactdetailTableproduct").load(" #addcontactdetailTableproduct");

			}
	}
	 });
 })
$('#permenant_note_add').on('click',function() {

		

			$('#notecustomername').attr('style','pointer-events:none');

			$('#notecustomername').attr('readonly','readonly');

		});



$('#editContactInfo').click(function() {

	var editcontactid = $('#editcontactid').val();

	var customerid = $('#adminformId').val();

	var nametype = $('#edit_nametype').val();

	var firstname = $('#edit_firstname').val();

	var middlename = $('#edit_middlename').val();

	var lastname = $('#edit_lastname').val();

	var con_address1 = $('#edit_contact_address1').val();

	var con_address2 = $('#edit_contact_address2').val();

	var city_1 = $('#edit_city_1').val();

	var state_1 = $('#edit_stateId1').val();

	var zip_1 = $('#edit_zip_1').val();

	var mobile_1 = $('#edit_mobile_1').val();

	var mobiletype_1 = $('#edit_mobiletype_1').val();

	var ext2_1 = $('#edit_ext2_1').val();

	var mobile_2 = $('#edit_mobile_2').val();

	var mobiletype_2 = $('#edit_mobiletype_2').val();

	var ext2_2 = $('#edit_ext2_2').val();

	var faxbli1 = $('#edit_faxbli1').val();

	var contact_fax_1 = $('#edit_contact_fax_1').val();

	var emailbli1 = $('#edit_emailbli1').val();

	var email_1 = $('#edit_email_1').val();

	if (nametype == "" || firstname == "" || lastname == "" || email_1 == "") {

		alert("Please Fill All Required Field");

		return false;

	} else {

		$.ajaxSetup({

			headers: {

				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

			}

		});

		$.ajax({

			url: "{{ route('agent.updatememberContactInfo') }}",

			type: "post",

			data: {

				customerid: customerid,

				nametype: nametype,

				firstname: firstname,

				middlename: middlename,

				lastname: lastname,

				con_address1: con_address1,

				con_address2: con_address2,

				city_1: city_1,

				state_1: state_1,

				zip_1: zip_1,

				mobile_1: mobile_1,

				mobiletype_1: mobiletype_1,

				ext2_1: ext2_1,

				mobile_2: mobile_2,

				mobiletype_2: mobiletype_2,

				ext2_2: ext2_2,

				faxbli1: faxbli1,

				contact_fax_1: contact_fax_1,

				emailbli1: emailbli1,

				email_1: email_1,

				id: editcontactid,

			},

			// dataType: "json",

			success: function(response) {

				$('#editContact').modal('hide');

				$('.recordcontactUpdate').text(response['message']).show().fadeOut(5000);

				$("#addcontactdetailTable").load(" #addcontactdetailTable");



			}

		});

	}

});

$(document).on('click', '.toggle-password', function() {

		$(this).toggleClass("fa-eye fa-eye-slash");

		var input = $($(this).attr('toggle'));

		input.attr('type') === 'password' ? input.attr('type', 'text') : input.attr('type',

			'password')

	});



$('select').on('change', function() {

$('#text1').val(this.value);

});

jQuery(function($) {

var input = $('input,textarea,select');

input.on('keydown', function() {

var key = event.keyCode || event.charCode || event.which;

if (key == 8 || key == 46){

$('#text1').val(key);

}

else{

$('#text1').val(key);

}

});

});

$(document).ready(function(){

	var table = $('#ContactDataTable').DataTable( {

dom: 'Bfrtip',

"oLanguage": { "sSearch": "Search" },

"columnDefs": [ {

	"searchable": true,

	"orderable": true,

	"targets": [1,2,3,4,5],

	"width" : ["15%","5%","13%","13%","20%"]

},

{

	"searchable": false,

	"orderable": false,

	"targets": [0,6]

}

],

"order": [[ 1, 'asc' ]],

buttons: [

	{

		extend:    'copyHtml5',

		text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',

		titleAttr: 'Copy',

		exportOptions: {

			columns: "thead th:not(.noExport)"

		}

	},

	{

		extend:    'excelHtml5',

		text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',

		titleAttr: 'Excel',

		exportOptions: {

			columns: "thead th:not(.noExport)"

		}

	},

	{

		extend:    'csvHtml5',

		text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',

		titleAttr: 'CSV',

		exportOptions: {

			columns: "thead th:not(.noExport)"

		}

	},

	{

		extend:    'pdfHtml5',

		text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',

		titleAttr: 'PDF',

		exportOptions: {

			columns: "thead th:not(.noExport)"

		}

	},

	{

		extend:    'print',

		text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',

		titleAttr: 'Print',

		exportOptions: {

			columns: "thead th:not(.noExport)"

		}

	}

]



} );

$('a[data-toggle="tab"]').on('shown.bs.tab', function(e){

var currentTab = $(e.target).text(); // get current tab

var vf = $('#text1').val(); //alert(vf);

var current_tab = e.target;

var previousTab = $(e.relatedTarget).text();

var target = $(e.relatedTarget).attr("href");

$('.no-button').eq(0).attr('href', target);

var href = $('.no-button').attr('href');

if (target == href){

if (vf)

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

var tabLink = $link.attr('href'); //alert(tabLink);

$('#alerts').modal('hide');

$('#myTab a[href="' + href + '"]').tab('show');

});

</script>

<script>

	$(document).ready(function() {



		$("select#status").change(function() {



			var selectedCountry = $(this).children("option:selected").val();



			var color = $("option:selected", this).attr("class");

			// alert(color);

			$("#status").attr("class","form-control "+color);



		});



	});

</script>

<script>

$(function () {

$('.primary1').click(function () {  //alert(newopt);

if ($('#editCustomerForm').valid()) {



}

//$('#myModal2').modal('hide');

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

<script>

$('input[type=radio][name=businesstype]').change(function() {

if (this.value == 'Personal') {

$('.per').hide();

$('.per1').show();

}

else if (this.value == 'Business') {

$('.per1').hide();

$('.per').show();

}

});

</script>

<script type="text/javascript">

$(document).ready(function(){

$("#button").click(function(){

location.reload(true);

});

});

$(document).ready(function () {

$('#corporation').click(function () {

if ($(this).is(':checked')) {

// alert("Allot Thai Gayo Bhai");

$('#hide1').show();

$('#show1').hide();

$('#hide2').show();

$('#show2').hide();

}

});

$('#corporation1').click(function () {

if ($(this).is(':checked')) {

//alert("Transfer Thai Gayo");

$('#hide2').hide();

$('#show2').show();

$('#hide1').hide();

$('#show1').show();

}

});

});

$("input[name='telephone1']").keyup(function() {

$(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

});

$("input[name='telephone2']").keyup(function() {

$(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

});

$("input[name='mobile_1']").keyup(function() {

$(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

});

$("input[name='mobile_2']").keyup(function() {

$(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

});

$("input[name='contact_fax_1']").keyup(function() {

$(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

});

</script>



<script>

function getConvrsationsheet(id){

$.ajaxSetup({

headers: {

'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

}

});

$.ajax({

type: "post",

		url: "{{ route('editcoversationsheet') }}",

		data: {id:id},

		success: function(data)

		{

		$('#con_date').val(data['creattiondate']);

		$('#con_day').val(data['day']);

		$('#con_time').val(data['time']);

		$("#type_user_edit_conversation option[value='" + data['type_user'] + "']").prop("selected", true);

		$("#conrelatedname_edit_conversation option[value='" + data['conrelatedname'] + "']").prop("selected", true);

		$('#condescription_edit').val(data['condescription']);

		$('#connotes_edit').val(data['connotes']);

		$('#connotes_id').val(data['id']);

		$('#editemployeeuserid').val(data['employeeuserid']);

		$('#editinsurancecompanyid').val(data['insurancecompanyid']);

		$('#editcustomerid').val(data['customerid']);

		$('#editagentbrokerid').val(data['agentbrokerid']);

		$('#employeeuserid').val(data['employeeuserid']);

		$('#edittype_user_edit_conversation').val(data['type_user']);

		$("#type_user_edit_conversation").trigger('change');

		setTimeout(function(){



		$("#employeeuserid option[value='" + data['employeeuserid'] + "']").prop("selected", true);

		}, 1000);

		$('#myModalcustomershseetedit').modal('show');

		}

});

}

$('.close-btn').click(function(e) {



$('.close-modal').hide();

e.preventDefault();

});

function getNotesheet(id){

$.ajaxSetup({

headers: {

'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

}

});

$.ajax({

type: "post",

		url: "{{ route('editnotesheet') }}",

		data: {id:id},

		success: function(data)

		{

		//                console.log(data);return;

		$('#note_date').val(data['creattiondate']);

		$('#note_day').val(data['noteday']);

		$('#note_time').val(data['notetime']);

		$("#note_type_user_edit option[value='" + data['notetype_user'] + "']").prop("selected", true);

		$("#note_relatedname_edit option[value='" + data['noterelated'] + "']").prop("selected", true);

		$('#types_of_notes_edit').val(data['notes']);

		$('#editnotesrelatedcat').val(data['notesrelatedcat']);

		$('#edit_notes_id').val(data['id']);

		$('#editnoteemployeeuserid').val(data['noteemployeeuserid']);

		$('#editnoteinsurancecompanyid').val(data['noteinsurancecompanyid']);

		$('#editnotecustomerid').val(data['notecustomerid']);

		$('#editnoteagentbrokerid').val(data['noteagentbrokerid']);

		$('#editnote_type_user_edit').val(data['notetype_user']);

		$("#note_type_user_edit").trigger('change');

		//                    setTimeout( function(){ 

		//                        

		//                        $("#clientidseditsubjectnote option[value='"+data['clientids']+"']").prop("selected", true);

		//                    }  , 1000 );

		$('#myModalnotesedit').modal('show');

		}

});

}

$('.close-btn').click(function(e) {



$('.close-modal').hide();

e.preventDefault();

});

</script>

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>     

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>

<script type="text/javascript">



$(document).ready(function()

{

$('#editCustomerForm').validate({ // initialize the plugin

rules: {

company_name:{

required : true,

},

		business_name:{

		required : true,

		},

		fname: {

		required: true,

		},

		

		lname:{

		required : true,

		},

		address:{

		required : true,

		},

		city:{

		required : true,

		},

		state:{

		required : true,

		},

		zip:{

		required : true,

		},

		telephone1:{

		required : true,

				// pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

		},

		telephone2:{

		// pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

		},

		fax:{

		//                pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

		},

		email:{

		required : true,

				email: true,

				remote: function(){

				var email = $('#email').val();

				var id = $('#adminformId').val();

				if (email != ''){

				$.ajaxSetup({

				headers: {

				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

				}

				});

				$.ajax({

				type: "POST",

						url: "{{route('customer.emailValidation')}}",

						data: {

						email:email,

								id: id,

						},

						dataType: "json",

						success: function (result, status, xhr) {

						if (result['email'] === email){

						$('.emailError').text('The email has already been taken.').show();

						$(':button[type="submit"]').prop('disabled', true);

						}

						else{

						$('.emailError').text('').hide();

						$(':button[type="submit"]').prop('disabled', false);

						}



						},

				});

				}

				},

		},

},

		messages: {

		company_name:{

		required : "The Company Name field is required.",

		},

				business_name:{

				required : "The Business Name field is required.",

				},

				fname:{

				required : "The fname field is required.",

				},

				lname:{

				required : "The lname field is required.",

				},

				address:{

				required : "The address field is required.",

				},

				city:{

				required : "The city field is required.",

				},

				state:{

				required : "The state field is required.",

				},

				zip:{

				required : "The zip field is required.",

				},

				telephone1:{

				required : "The telephone1 field is required.",

						pattern: "Please enter numbers only",

				},

				telephone2:{

				pattern: "Please enter numbers only",

				},

				fax:{

				pattern: "Please enter numbers only",

				},

				email:{

				required : "The email field is required.",

				},

				photo : {

				extension : "Only jpeg,png,jpg,gif,svg file is allowed!",

						//                livefilesize : "file size must be less than 2MB",

				},

		},

});

});

$("input[name='fax']").keyup(function() {

$(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>

<script>

$(document).ready(function() {

$('#country').on('change.states', function() {

$("#states").toggle($(this).val() == '2');

}).trigger('change.states');

});
$('document').ready(function() {

});
$(document).ready(function() {
$('#countries_states1').on('change',function() {
var countcode=$('#countries_states1').find(":selected").text();
  $.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});
	$.ajax({
		type: "post",
		url: "{{ route('statulist') }}",
		data: {
			countcode: countcode
		},
		success: function(response) {
			$('#stateold').hide();
			$('#state').show();
		   $('#state').html(response.result);
		}
	   }); 
});
});
$(document).ready(function() {

            $('#reset_days').on('change', function() {

                var reset = parseInt($('#reset_days').val());

                var date = new Date();

                var t = new Date();

                //var n = $("#resetdays").val(); 

                //alert(offset);

                t.setDate(t.getDate() + reset);

                var month = "0" + (t.getMonth() + 1);

                var date = "0" + t.getDate();



                const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "June", "July", "Aug", "Sept", "Oct",

                    "Nov", "Dec"

                ];

                const d = new Date();



                month = month.slice(-2);

                date = date.slice(-2);

                //var date = date +"/"+month+"/"+t.getFullYear();

                var date = month + "/" + date + "/" + t.getFullYear();

                $('#resetdate').val(date);

            });

        });

</script>
<script>
     $(document).on('click', '.toggle-password1', function() {
        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $($(this).attr('toggle'));
        input.attr('type') === 'password' ? input.attr('type', 'text') : input.attr('type',
            'password')
    });
</script>
<script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
@endsection()