@extends('broker-agent.brokerlayouts.app')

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

						<div class="panel-body">

							<div id="exTab2" class="tab-form">	

								<ul class="nav nav-tabs nav-justified">

									<li class="active"><a href="#1" data-toggle="tab">Company Info</a></li>

									<li><a href="#2" data-toggle="tab">Contact Info</a></li>

									<li><a href="#3" data-toggle="tab">Security / Login Info</a></li>

									<li><a href="#4" data-toggle="tab">Formation Info</a></li>

									<li><a href="#5" data-toggle="tab">Tax & License Info</a></li>

								</ul>



								<div class="tab-content">

								<form method="post" class="" id="adminprofile" action="{{route('agentprofile.update',Auth::user()->id)}}">



									{{csrf_field()}}{{method_field('PATCH')}}

									

									<div class="tab-pane active" id="1">

										<div class="form-tab-title">

											<h4>Company Information</h4>

										</div>

										<input type="hidden" name="admin_id" class="form-control" value="{{Auth::user()->id}}">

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

										

										<div class="form-tab {{ $errors->has('business_name') ? ' has-error' : '' }}">

											<label class="col-md-3">Business Name :<span class="sub_label">(DBA)</span></label>

											<div class="col-md-7">

												<input type="text"  value="{{Auth::user()->business_name}}" class="form-control" name="business_name" placeholder="Business Name" >

												@if ($errors->has('business_name'))

												 <span class="help-block">

												 <strong>{{ $errors->first('business_name') }}</strong>

												 </span>

												 @endif

											</div>

										</div>

										

										<div class="form-tab {{ $errors->has('company_address1') ? ' has-error' : '' }}">

											<label class="col-md-3">Reg. Address 1 :</label>

											<div class="col-md-7">

												<textarea class="form-control" name="company_address1" rows="1" placeholder="Address 1"> {{Auth::user()->company_address1}} </textarea>

												@if ($errors->has('company_address1'))

												 <span class="help-block">

												 <strong>{{ $errors->first('company_address1') }}</strong>

												 </span>

												 @endif

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Reg. Address 2 :</label>

											<div class="col-md-7">

												<textarea class="form-control" name="company_address2" rows="1" placeholder="Address 2"> {{Auth::user()->company_address2}} </textarea>

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">City / State / Zip :</label>

											<div class="col-md-7">

												<div class="row">

													<div class="col-md-4">

														<input type="text" value="{{Auth::user()->company_city}}" name="company_city" class="form-control" placeholder="City" >

												@if ($errors->has('company_city'))

												 <span class="help-block">

												 <strong>{{ $errors->first('company_city') }}</strong>

												 </span>



												 @endif

													</div>

													<div class="col-md-4">

														<select id="" name="company_state" class="form-control" placeholder="State">

															<option value="">State</option>

															<option value="GA" @if(Auth::user()->company_state=='GA') selected @endif>GA</option>

															<option value="AK" @if(Auth::user()->company_state=='AK') selected @endif>AK</option>

															<option value="AS" @if(Auth::user()->company_state=='AS') selected @endif>AS</option>

															<option value="AZ"  @if(Auth::user()->company_state=='AZ') selected @endif>AZ</option>

															<option value="AR"  @if(Auth::user()->company_state=='AR') selected @endif>AR</option>

															<option value="CA"  @if(Auth::user()->company_state=='CA') selected @endif>CA</option>

															<option value="CO"  @if(Auth::user()->company_state=='CO') selected @endif>CO</option>

															<option value="CT"  @if(Auth::user()->company_state=='CT') selected @endif>CT</option>

															<option value="DE"  @if(Auth::user()->company_state=='DE') selected @endif>DE</option>

															<option value="DC"  @if(Auth::user()->company_state=='DC') selected @endif>DC</option>

															<option value="FM"  @if(Auth::user()->company_state=='FM') selected @endif>FM</option>

															<option value="FL"  @if(Auth::user()->company_state=='FL') selected @endif>FL</option>

															<option value="GA"  @if(Auth::user()->company_state=='GA') selected @endif>GA</option>

															<option value="GU"  @if(Auth::user()->company_state=='GU') selected @endif>GU</option>

															<option value="HI"  @if(Auth::user()->company_state=='HI') selected @endif>HI</option>

															<option value="ID"  @if(Auth::user()->company_state=='ID') selected @endif>ID</option>

															<option value="IL"  @if(Auth::user()->company_state=='IL') selected @endif>IL</option>

															<option value="IN"  @if(Auth::user()->company_state=='IN') selected @endif>IN</option>

															<option value="IA"  @if(Auth::user()->company_state=='IA') selected @endif>IA</option>

															<option value="KS"  @if(Auth::user()->company_state=='KS') selected @endif>KS</option>

															<option value="KY"  @if(Auth::user()->company_state=='KY') selected @endif>KY</option>

															<option value="LA"  @if(Auth::user()->company_state=='LA') selected @endif>LA</option>

															<option value="ME"  @if(Auth::user()->company_state=='ME') selected @endif>ME</option>

															<option value="MH"  @if(Auth::user()->company_state=='MH') selected @endif>MH</option>

															<option value="MD"  @if(Auth::user()->company_state=='MD') selected @endif>MD</option>

															<option value="MA"  @if(Auth::user()->company_state=='MA') selected @endif>MA</option>

															<option value="MI"  @if(Auth::user()->company_state=='MI') selected @endif>MI</option>

															<option value="MN"  @if(Auth::user()->company_state=='MN') selected @endif>MN</option>

															<option value="MS"  @if(Auth::user()->company_state=='MS') selected @endif>MS</option>

															<option value="MO"  @if(Auth::user()->company_state=='MO') selected @endif>MO</option>

															<option value="MT"  @if(Auth::user()->company_state=='MT') selected @endif>MT</option>

															<option value="NE"  @if(Auth::user()->company_state=='NE') selected @endif>NE</option>

															<option value="NV"  @if(Auth::user()->company_state=='NV') selected @endif>NV</option>

															<option value="NH"  @if(Auth::user()->company_state=='NH') selected @endif>NH</option>

															<option value="NJ"  @if(Auth::user()->company_state=='NJ') selected @endif>NJ</option>

															<option value="NM"  @if(Auth::user()->company_state=='NM') selected @endif>NM</option>

															<option value="NY"  @if(Auth::user()->company_state=='NY') selected @endif>NY</option>

															<option value="NC"  @if(Auth::user()->company_state=='NC') selected @endif>NC</option>

															<option value="ND"  @if(Auth::user()->company_state=='ND') selected @endif>ND</option>

															<option value="MP"  @if(Auth::user()->company_state=='MP') selected @endif>MP</option>

															<option value="OH"  @if(Auth::user()->company_state=='OH') selected @endif>OH</option>

															<option value="OK"  @if(Auth::user()->company_state=='OK') selected @endif>OK</option>

															<option value="OR"  @if(Auth::user()->company_state=='OR') selected @endif>OR</option>

															<option value="PW"  @if(Auth::user()->company_state=='PW') selected @endif>PW</option>

															<option value="PA"  @if(Auth::user()->company_state=='PA') selected @endif>PA</option>

															<option value="PR"  @if(Auth::user()->company_state=='PR') selected @endif>PR</option>

															<option value="RI"  @if(Auth::user()->company_state=='RI') selected @endif>RI</option>

															<option value="SC"  @if(Auth::user()->company_state=='SC') selected @endif>SC</option>

															<option value="SD"  @if(Auth::user()->company_state=='SD') selected @endif>SD</option>

															<option value="TN"  @if(Auth::user()->company_state=='TN') selected @endif>TN</option>

															<option value="TX"  @if(Auth::user()->company_state=='TX') selected @endif>TX</option>

															<option value="UT"  @if(Auth::user()->company_state=='UT') selected @endif>UT</option>

															<option value="VT"  @if(Auth::user()->company_state=='VT') selected @endif>VT</option>

															<option value="VI"  @if(Auth::user()->company_state=='VI') selected @endif>VI</option>

															<option value="VA"  @if(Auth::user()->company_state=='VA') selected @endif>VA</option>

															<option value="WA"  @if(Auth::user()->company_state=='WA') selected @endif>WA</option>

															<option value="WV"  @if(Auth::user()->company_state=='WV') selected @endif>WV</option>

															<option value="WI"  @if(Auth::user()->company_state=='WI') selected @endif>WI</option>

															<option value="WY"  @if(Auth::user()->company_state=='WY') selected @endif>WY</option>

														</select>

														@if ($errors->has('company_state'))

														 <span class="help-block">

														 <strong>{{ $errors->first('company_state') }}</strong>

														 </span>

														 @endif

													</div>

													<div class="col-md-4">

														<input type="text" value="{{Auth::user()->company_zip}}" name="company_zip" id="company_zip" class="form-control" placeholder="Zip" >

														@if ($errors->has('company_zip'))

														<span class="help-block">

														<strong>{{ $errors->first('company_zip') }}</strong>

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

														<input type="tel" value="{{Auth::user()->company_telphone}}" id="company_telphone" name="company_telphone" class="form-control" placeholder="(000)000-0000" >

														@if ($errors->has('company_telphone'))

													 <span class="help-block">

													 <strong>{{ $errors->first('company_telphone') }}</strong>

													 </span>

													 @endif

													</div>

													<div class="col-md-4">

														<select name="company_tel_type" id="company_tel_type" class="form-control" placeholder="">

															<option value="Office" @if(Auth::user()->company_tel_type=='Office') selected @endif>Office</option>

															<option value="Mobile" @if(Auth::user()->company_tel_type=='Mobile') selected @endif>Mobile</option>

														</select>

														@if ($errors->has('company_tel_type'))

													 <span class="help-block">

													 <strong>{{ $errors->first('company_tel_type') }}</strong>

													 </span>

													 @endif

													</div>

													<div class="col-md-4">

														<input class="form-control fsc-input" @if(Auth::user()->company_tel_type=='Office') @else readonly="" @endif id="company_tel_ext" maxlength="5" name="company_tel_ext" value="{{ Auth::user()->company_tel_ext}}" placeholder="Ext" type="text">

													</div>

												</div>

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Fax No. :</label>

											<div class="col-md-7">

												<div class="row">

													<div class="col-md-4">

														<input type="text" id="company_fax" value="{{Auth::user()->company_fax}}" name="company_fax" class="form-control" placeholder="(999) 999-9999" >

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

														<input type="text" value="{{Auth::user()->company_email}}" name="company_email" class="form-control" placeholder="Email" >

													</div>

												</div>

											</div>

										</div>

									</div>

									

									<div class="tab-pane" id="2">

										<div class="form-tab-title">

											<h4>Contact Information</h4>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Name :</label>

											<div class="col-md-7">

												<div class="row">

													<div class="col-md-2">

														<select name="mr" id="mr" class="form-control" placeholder="Mr.">

																	<option value="mr" @if(Auth::user()->mr=='mr') selected @endif>Mr.</option>

																	<option value="mrs" @if(Auth::user()->mr=='mrs') selected @endif>Mrs.</option>

																	<option value="miss" @if(Auth::user()->mr=='miss') selected @endif>Miss.</option>

																	<option value="ms" @if(Auth::user()->mr=='ms') selected @endif>Ms.</option>

																	<option value="dr" @if(Auth::user()->mr=='dr') selected @endif>Dr.</option>

																	<option value="er" @if(Auth::user()->mr=='er') selected @endif>Er.</option>

															</select>

													</div>

													<div class="col-md-4">

														<input type="text" value="{{Auth::user()->first_name}}" name="first_name" class="form-control" placeholder="First Name" >

													</div>

													<div class="col-md-2">

														<input type="text" value="{{Auth::user()->mid_name}}" name="mid_name" class="form-control" placeholder="Middle Name" >

													</div>

													<div class="col-md-4">

														<input type="text" value="{{Auth::user()->last_name}}" name="last_name" class="form-control" placeholder="Last Name" >

													</div>

												</div>

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Address 1 :</label>

											<div class="col-md-7">

												<textarea class="form-control" name="address" rows="1" placeholder="Address 1"> {{Auth::user()->address}} </textarea>

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Address 2 :</label>

											<div class="col-md-7">

												<textarea class="form-control" name="address2" rows="1" placeholder="Address 2"> {{Auth::user()->address2}} </textarea>

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">City / State / Zip :</label>

											<div class="col-md-7">

												<div class="row">

													<div class="col-md-4">

														<input type="text" value="{{Auth::user()->city}}" name="city" class="form-control"  placeholder="City">

													</div>

													<div class="col-md-4">

														<select name="state" id="" class="form-control" placeholder="State">

															<option value="GA" @if(Auth::user()->state=='GA') selected @endif>GA</option>

															<option value="AK" @if(Auth::user()->state=='AK') selected @endif>AK</option>

															<option value="AS" @if(Auth::user()->state=='AS') selected @endif>AS</option>

															<option value="AZ"  @if(Auth::user()->state=='AZ') selected @endif>AZ</option>

															<option value="AR"  @if(Auth::user()->state=='AR') selected @endif>AR</option>

															<option value="CA"  @if(Auth::user()->state=='CA') selected @endif>CA</option>

															<option value="CO"  @if(Auth::user()->state=='CO') selected @endif>CO</option>

															<option value="CT"  @if(Auth::user()->state=='CT') selected @endif>CT</option>

															<option value="DE"  @if(Auth::user()->state=='DE') selected @endif>DE</option>

															<option value="DC"  @if(Auth::user()->state=='DC') selected @endif>DC</option>

															<option value="FM"  @if(Auth::user()->state=='FM') selected @endif>FM</option>

															<option value="FL"  @if(Auth::user()->state=='FL') selected @endif>FL</option>

															<option value="GA"  @if(Auth::user()->state=='GA') selected @endif>GA</option>

															<option value="GU"  @if(Auth::user()->state=='GU') selected @endif>GU</option>

															<option value="HI"  @if(Auth::user()->state=='HI') selected @endif>HI</option>

															<option value="ID"  @if(Auth::user()->state=='ID') selected @endif>ID</option>

															<option value="IL"  @if(Auth::user()->state=='IL') selected @endif>IL</option>

															<option value="IN"  @if(Auth::user()->state=='IN') selected @endif>IN</option>

															<option value="IA"  @if(Auth::user()->state=='IA') selected @endif>IA</option>

															<option value="KS"  @if(Auth::user()->state=='KS') selected @endif>KS</option>

															<option value="KY"  @if(Auth::user()->state=='KY') selected @endif>KY</option>

															<option value="LA"  @if(Auth::user()->state=='LA') selected @endif>LA</option>

															<option value="ME"  @if(Auth::user()->state=='ME') selected @endif>ME</option>

															<option value="MH"  @if(Auth::user()->state=='MH') selected @endif>MH</option>

															<option value="MD"  @if(Auth::user()->state=='MD') selected @endif>MD</option>

															<option value="MA"  @if(Auth::user()->state=='MA') selected @endif>MA</option>

															<option value="MI"  @if(Auth::user()->state=='MI') selected @endif>MI</option>

															<option value="MN"  @if(Auth::user()->state=='MN') selected @endif>MN</option>

															<option value="MS"  @if(Auth::user()->state=='MS') selected @endif>MS</option>

															<option value="MO"  @if(Auth::user()->state=='MO') selected @endif>MO</option>

															<option value="MT"  @if(Auth::user()->state=='MT') selected @endif>MT</option>

															<option value="NE"  @if(Auth::user()->state=='NE') selected @endif>NE</option>

															<option value="NV"  @if(Auth::user()->state=='NV') selected @endif>NV</option>

															<option value="NH"  @if(Auth::user()->state=='NH') selected @endif>NH</option>

															<option value="NJ"  @if(Auth::user()->state=='NJ') selected @endif>NJ</option>

															<option value="NM"  @if(Auth::user()->state=='NM') selected @endif>NM</option>

															<option value="NY"  @if(Auth::user()->state=='NY') selected @endif>NY</option>

															<option value="NC"  @if(Auth::user()->state=='NC') selected @endif>NC</option>

															<option value="ND"  @if(Auth::user()->state=='ND') selected @endif>ND</option>

															<option value="MP"  @if(Auth::user()->state=='MP') selected @endif>MP</option>

															<option value="OH"  @if(Auth::user()->state=='OH') selected @endif>OH</option>

															<option value="OK"  @if(Auth::user()->state=='OK') selected @endif>OK</option>

															<option value="OR"  @if(Auth::user()->state=='OR') selected @endif>OR</option>

															<option value="PW"  @if(Auth::user()->state=='PW') selected @endif>PW</option>

															<option value="PA"  @if(Auth::user()->state=='PA') selected @endif>PA</option>

															<option value="PR"  @if(Auth::user()->state=='PR') selected @endif>PR</option>

															<option value="RI"  @if(Auth::user()->state=='RI') selected @endif>RI</option>

															<option value="SC"  @if(Auth::user()->state=='SC') selected @endif>SC</option>

															<option value="SD"  @if(Auth::user()->state=='SD') selected @endif>SD</option>

															<option value="TN"  @if(Auth::user()->state=='TN') selected @endif>TN</option>

															<option value="TX"  @if(Auth::user()->state=='TX') selected @endif>TX</option>

															<option value="UT"  @if(Auth::user()->state=='UT') selected @endif>UT</option>

															<option value="VT"  @if(Auth::user()->state=='VT') selected @endif>VT</option>

															<option value="VI"  @if(Auth::user()->state=='VI') selected @endif>VI</option>

															<option value="VA"  @if(Auth::user()->state=='VA') selected @endif>VA</option>

															<option value="WA"  @if(Auth::user()->state=='WA') selected @endif>WA</option>

															<option value="WV"  @if(Auth::user()->state=='WV') selected @endif>WV</option>

															<option value="WI"  @if(Auth::user()->state=='WI') selected @endif>WI</option>

															<option value="WY"  @if(Auth::user()->state=='WY') selected @endif>WY</option>

														</select>

													</div>

													<div class="col-md-4">

														<input type="text" name="zip" id="zip" value="{{Auth::user()->zip}}" class="form-control"  placeholder="Zip" >

													</div>

												</div>

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Telephone No. 1 :</label>

											<div class="col-md-7">

												<div class="row">

													<div class="col-md-4">

														<input type="text" name="telephone" 

														value="{{Auth::user()->telephone}}" id="telephone" class="form-control" placeholder="Telephone No" >

													</div>

													<div class="col-md-4">

														<select id="telephone_type" name="telephone_type" class="form-control" placeholder="">

															<option value="Office" @if(Auth::user()->telephone_type=='Office') selected @endif>Office</option>

															<option value="Mobile" @if(Auth::user()->telephone_type=='Mobile') selected @endif>Mobile</option>

														</select>

													@if ($errors->has('telephone_type'))

													 <span class="help-block">

													 <strong>{{ $errors->first('telephone_type') }}</strong>

													 </span>

													 @endif

													</div>

													<div class="col-md-4">

														<input class="form-control fsc-input" @if(Auth::user()->telephone_type=='Office') @else readonly="" @endif id="telephone_ext" maxlength="5" name="telephone_ext" value="{{ Auth::user()->telephone_ext}}" placeholder="Ext" type="text">

													</div>

												</div>

											</div>

										</div>

                                                                                 

                                                                                

												<div class="form-tab">

													<label class="col-md-3">Telephone No. 2 :</label>

													<div class="col-md-7">

														<div class="row">

															<div class="col-md-4">

																<input type="text" name="telephone2" 

																value="{{Auth::user()->telephone2}}" id="telephone2" class="form-control" placeholder="Telephone No" >

															</div>

															<div class="col-md-4">

																<select id="telephone2_type" name="telephone2_type" class="form-control" placeholder="">

																	<option value="Office" @if(Auth::user()->telephone2_type=='Office') selected @endif>Office</option>

																	<option value="Mobile" @if(Auth::user()->telephone2_type=='Mobile') selected @endif>Mobile</option>

																</select>

															@if ($errors->has('telephone2_type'))

				                                             <span class="help-block">

				                                             <strong>{{ $errors->first('telephone2_type') }}</strong>

				                                             </span>

				                                             @endif

															</div>

															<div class="col-md-4">

	<input class="form-control" @if(Auth::user()->telephone2_type=='Office') @else readonly="" @endif id="telephone2_ext" maxlength="5" name="telephone2_ext" value="{{ Auth::user()->telephone2_ext}}" placeholder="Ext" type="text">

															</div>

														</div>

													</div>

												</div>

										

										<div class="form-tab">

											<label class="col-md-3">Fax No. :</label>

											<div class="col-md-7">

												<div class="row">

													<div class="col-md-4">

														<input type="text" name="fax" id="fax" value="{{Auth::user()->fax}}" class="form-control"  placeholder="Fax Number">

													</div>

												</div>

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Email :</label>

											<div class="col-md-7">

												<div class="row">

													<div class="col-md-8">

														<input type="email" value="{{Auth::user()->email}}" name="email" class="form-control" placeholder="Email" >

													</div>

												</div>

											</div>

										</div>

									</div>

									

									<div class="tab-pane" id="3">

										

										<div class="form-tab-title">

											<h4>Login Information</h4>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">User Name :</label>

											<div class="col-md-6">

												<input type="text" name="username" value="{{Auth::user()->username}}" class="form-control" placeholder="User Name" >

											</div>

										</div>

										

										<div class="form-tab {{ $errors->has('password') ? ' has-error' : '' }}">

											<label class="col-md-3">Old Password :</label>

											<div class="col-md-6">

												<input type="password" name="password" data-bv-field="password" value="" class="form-control">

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

														<select name="reset_days"  id="" class="form-control" placeholder="State">

															<option value="">Reset Days</option>

															<option value="30" @if(Auth::user()->reset_days=='30') selected @endif>30</option>

															<option value="90" @if(Auth::user()->reset_days=='90') selected @endif>90</option>

															<option value="120" @if(Auth::user()->reset_days=='120') selected @endif>120</option>

															<option value="180" @if(Auth::user()->reset_days=='180') selected @endif>180</option>

															<option value="365" @if(Auth::user()->reset_days=='365') selected @endif>365</option>

														</select>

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

													<option value="What was your favorite place to visit as a child?" @if(Auth::user()->que1=='What was your favorite place to visit as a child?') selected @endif>What was your favorite place to visit as a child?</option>

													<option value="Who is your favorite actor, musician, or artist?" @if(Auth::user()->que1=='Who is your favorite actor, musician, or artist?') selected @endif> Who is your favorite actor, musician, or artist?</option>

													<option value="What is the name of your favorite pet?" @if(Auth::user()->que1=='What is the name of your favorite pet?') selected @endif> What is the name of your favorite pet?</option>

													<option value="In what city were you born?" @if(Auth::user()->que1=='In what city were you born?') selected @endif> In what city were you born?</option>

													<option value="What is the name of your first school?" @if(Auth::user()->que1=='What is the name of your first school?') selected @endif> What is the name of your first school?</option>

												</select>

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Answer Q-1 :</label>

											<div class="col-md-6">

												<input type="text" name="ans1" value="{{Auth::user()->ans1}}" class="form-control" placeholder="" >

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Security Q-2 :</label>

											<div class="col-md-6">

												<select name="que2" id="question2" class="form-control">

													<option value="What is your favorite movie?" @if(Auth::user()->que2=='What is your favorite movie?') selected @endif> What is your favorite movie?</option>

													<option value="What was the make of your first car?" @if(Auth::user()->que2=='What was the make of your first car?') selected @endif>What was the make of your first car?</option>

													<option value="What is your favorite color?" @if(Auth::user()->que2=='What is your favorite color?') selected @endif>What is your favorite color?</option>

													<option value="What is your father middle name?" @if(Auth::user()->que2=='What is your fathers middle name?') selected @endif> What is your father's middle name?</option>

													<option value="What is the name of your first grade teacher?" @if(Auth::user()->que2=='What is the name of your first grade teacher?') selected @endif> What is the name of your first grade teacher?</option>

												</select>

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Answer Q-2 :</label>

											<div class="col-md-6">

												<input type="text" name="ans2" value="{{Auth::user()->ans2}}" class="form-control" placeholder="" >

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Security Q-3 :</label>

											<div class="col-md-6">

												

												<select name="que3" id="question3" class="form-control">

													<option value="What was your high school mascot?" @if(Auth::user()->que3=='What was your high school mascot?') selected @endif>What was your high school mascot?</option>

													<option value="Which is your favorite web browser?" @if(Auth::user()->que3=='Which is your favorite web browser?') selected @endif> Which is your favorite web browser?</option>

													<option value="In what year was your father born?" @if(Auth::user()->que3=='In what year was your father born?') selected @endif> In what year was your father born?</option>

													<option value="What is the name of your favorite childhood friend?" @if(Auth::user()->que3=='What is the name of your favorite childhood friend?') selected @endif> What is the name of your favorite childhood friend?</option>

													<option value="What was your favorite food as a child?" @if(Auth::user()->que3=='What was your favorite food as a child?') selected @endif> What was your favorite food as a child?</option>

												</select>

											</div>

										</div>

										

										<div class="form-tab">

											<label class="col-md-3">Answer Q-3 :</label>

											<div class="col-md-6">

												<input type="text" name="ans3" value="{{Auth::user()->ans3}}" class="form-control" placeholder="" >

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

											<label class="col-md-3">Agent Name :</label>

											<div class="col-md-6">

												<div class="row">

													<div class="col-md-4">

														<input type="text" name="agent_fname" value="{{Auth::user()->agent_fname}}" class="form-control" placeholder="" >

													</div>

													<div class="col-md-4">

														<input type="text" name="agent_mname" value="{{Auth::user()->agent_mname}}" class="form-control" placeholder="" >

													</div>

													<div class="col-md-4">

														<input type="text" name="agent_lname" value="{{Auth::user()->agent_lname}}" class="form-control" placeholder="">

													</div>

												</div>

											</div>

										</div>



										

										<div class="form-tab-title">

											<h4>Shareholder Information</h4>

										</div>

										

										<div class="form-tab">

											<div class="col-md-12">

											<input type="checkbox" placeholder="" name="billingtoo" onclick="FillBilling(this.form)">

												<label>Same As Agent</label>

											</div>

											<div class="share_tabs_main">

												<div class="share_tabs">

													<div class="share_tab share_firstn">

														<input type="text" id="agent_fname2" name="agent_fname1[]" class="form-control-insu" placeholder="First Name">

													</div>

													<div class="share_tab share_m">

														<input type="text" id="agent_mname2" name="agent_mname1[]"class="form-control-insu" placeholder="M">

													</div>

													<div class="share_tab share_lastn">

														<input type="text" id="agent_lname2" name="agent_lname1[]" class="form-control-insu" placeholder="Last Name">

													</div>

													<div class="share_tab share_position">

														<select name="agent_position[]" id="agent_position" class="form-control-insu">

															<option value="">Position</option>

															<option value="CEO">CEO</option>

															<option value="CFO">CFO</option>

															<option value="Secretary">Secretary</option>

															<option value="Sec">CEO / CFO / Sec.</option>

														</select>

														@if ($errors->has('agent_position'))

		                                                <span class="help-block">

		                                                <strong>{{ $errors->first('agent_position') }}</strong>

		                                                </span>

		                                                @endif

													</div>

													<div class="share_tab share_persentage"  >

														<input class="form-control-insu txtOnly form-control numeric1 " name="agent_per[]" value="" type="text" placeholder="" id="agent_per">

														@if ($errors->has('agent_per'))

		                                                <span class="help-block">

		                                                <strong>{{ $errors->first('agent_per') }}</strong>

		                                                </span>

		                                                @endif

													</div>

													<div class="share_tab share_date">

														<input name="effective_date[]" value="" type="text" placeholder="Effective Date" id="effective_date" class="txtOnly form-control effective_date form-control-insu" >

														@if ($errors->has('effective_date'))

		                                                <span class="help-block">

		                                                <strong>{{ $errors->first('effective_date') }}</strong>

		                                                </span>

		                                                @endif

													</div>

													<input name="conid[]" value="" type="hidden" placeholder="" id="conid" class="textonly form-control" />



													<div class="share_add">

														<!--<button type="button" id="add_row1" class="addbtn btn-success">ADD</button>-->

														<button class="btn btn-success addbtn" type="button"  onclick="education_fields();"> Add </button>

      

													</div>



													<div id="education_fields"> </div>

												</div>







												

												<div class="share_tabs_other">

													<div class="share_tab share_firstn">&nbsp;</div>

													<div class="share_tab share_m">&nbsp;</div>

													<div class="share_tab share_lastn">&nbsp;</div>

													<div class="share_tab share_position">

														<label class="share_total">Total :</label>

													</div>

													<div class="share_tab share_persentage">

														<input type="text" name="total" id="total" class="form-control-insu total" value="%" placeholder="" readonly>

													</div>

												</div>

											</div>

										</div>



										<div class="form-tab-title">

											<h4>For Income-Tax Purpose, Select Type of Corporation</h4>

										</div>

										<div class="form-tab">

			                                 <label class="col-md-3" for="">Type of Corp :</label>

			                             	<div class="col-md-6">

			                             		<select type="text" class="form-control" name="typeofcorp" id="typeofcorp" placeholder="Enter Your Company Name" onchange="showDiv(this)">

		                                    <option value="">---Select Type Of Corp---</option>

                                    <option value="S Corporation ( Form-1120S)" @if(Auth::user()->typeofcorp=='S Corporation') selected @endif>S Corporation ( Form-1120S) </option>

                                    <option value="C Corporation ( Form-1120)" @if(Auth::user()->typeofcorp=='C Corporation') selected @endif>C Corporation ( Form-1120) </option>

                                    <option value="I Don't Know- Select Later On">I Don't Know- Select Later On</option>

                                 			</select>	





			                                <!--<select type="text" class="form-control" name="typeofcorp" id="typeofcorp" 

			                                 placeholder="" data-bv-field="typeofservice" onchange="showDiv(this)">

			                                    <option value="">---Select Type Of Corp---</option>

			                                    <option value="S Corporation (Form-1120S)" @if(Auth::user()->typeofcorp=='S Corporation') selected @endif>S Corporation ( Form-1120S) </option>

			                                    <option value="C Corporation (Form-1120)" @if(Auth::user()->typeofcorp=='C Corporation') selected @endif>C Corporation ( Form-1120) </option>

			                                    <option value="I Don't Know- Select Later On" @if(Auth::user()->typeofcorp=='I Dont Know- Select Later On') selected @endif>I Don't Know- Select Later On</option>

			                                 </select>-->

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

														<input type="text" class="form-control" id="due_date" name="due_date" value="{{Auth::user()->due_date}}" readonly placeholder="Due Date" >

													</div>

												</div>

											</div>

										</div>

										

										<div class="form-tab-title">

											<h4>State</h4>

										</div>



										<div class="form-tab">

										<div class="col-md-2">

										<label class="">State :</label>

												<select name="fedral_state" id="fedral_state" class="form-control">  

                                                @if(empty(Auth::user()->fedral_state)) 

                                                <option value="">---Select---</option> @else  <option value="{{Auth::user()->fedral_state}}">{{Auth::user()->fedral_state}}</option> @endif  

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

                                                @if ($errors->has('fedral_state'))

                                                <span class="help-block">

                                                <strong>{{ $errors->first('fedral_state') }}</strong>

                                                </span>

                                                @endif

                                            </div>



                                            <div class="col-md-3">

												<label class="">State Taxpayer ID :</label>

                                                <input name="authority" value="{{ Auth::user()->authority}}" type="text" placeholder="State Taxpayer ID" id="authority" class="form-control col-md-12" />

                                                @if ($errors->has('authority'))

                                                <span class="help-block">

                                                <strong>{{ $errors->first('authority') }}</strong>

                                                </span>

                                                @endif

                                            </div>



                                            <div class="col-md-3">

												<label class="">Type of Form To File:</label>

                                             	<select type="text" class="form-control col-md-12" id="type_form1" name="type_form1">

													<option value="">Select</option>

													<option value="Form-1120" @if(Auth::user()->type_form1=='Form-1120') selected @endif>Form-1120</option>

													<option value="Form-1120S" @if(Auth::user()->type_form1=='Form-1120S') selected @endif>Form-1120S</option>

													<option value="Form-1020" @if(Auth::user()->type_form1=='Form-1020') selected @endif>Form-1020</option>

													<option value="Form-1040-C/E" @if(Auth::user()->type_form1=='Form-1040-C/E') selected @endif>Form-1040-C/E</option>

													<option value="Form-1065" @if(Auth::user()->type_form1=='Form-1065') selected @endif>Form-1065</option>

													<option value="Form-1020S" @if(Auth::user()->type_form1=='Form-1020S') selected @endif>Form-1020S</option>

												</select>				

                                             @if ($errors->has('type_form1'))

                                             <span class="help-block">

                                             <strong>{{ $errors->first('type_form1') }}</strong>

                                             </span>

                                             @endif

                                            </div>



                                            <div class="col-md-3">

                                          		<label class="">Expire Date :</label>

                                             	<input type="text" class="form-control col-md-12" id="due_date1" name="due_date1" value="{{Auth::user()->due_date1}}" readonly>

	                                             @if ($errors->has('ex_date'))

	                                             <span class="help-block">

	                                             <strong>{{ $errors->first('ex_date') }}</strong>

	                                             </span>

	                                             @endif

                                          	</div>

                                        </div>



										<div class="form-tab-title">

											<h4>Business License</h4>

										</div>

										

										<div class="business_tabs_main">

											<div class="business_tabs {{ $errors->has('business_license_jurisdiction') ? ' has-error' : '' }}">

												<div class="business_tab business_juris">

													<label class="control-label">Business License Jurisdiction :</label>

													<select type="text" class="form-control" id="type_form3" name="business_license_jurisdiction">

														<option value="">Select</option>

														<option value="City" @if(Auth::user()->business_license_jurisdiction=='City') selected @endif>City</option>

														<option value="County" @if(Auth::user()->business_license_jurisdiction=='County') selected @endif>County</option>

													</select>

													@if ($errors->has('business_license_jurisdiction'))

													<span class="help-block">

														<strong>{{ $errors->first('business_license_jurisdiction') }}</strong>

													</span>

													@endif

												</div>

												<div class="business_tab business_city">

													<label id="city-change" class="control-label" style="display:none;">City :</label> 

													<label id="county-change" class="control-label">County :</label>

													<select type="text" class="form-control" id="business_license" name="business_license">

														<option value="{{ Auth::user()->business_license}}">{{ Auth::user()->business_license}}</option>

													</select>

													<input name="business_license2" placeholder="" style="display:none" value="" type="text" id="business_license2" class="form-control" />

													@if ($errors->has('business_license'))

													<span class="help-block">

														<strong>{{ $errors->first('business_license') }}</strong>

													</span>

													@endif

												</div>

												<div class="business_tab business_county">

													<label id="city-change1" class="control-label" style="display:none;">City # :</label> 

													<label id="county-change1" class="control-label">County # :</label>

													<input name="business_license1" placeholder="" value="{{ Auth::user()->business_license1}}" type="text" id="business_license1" class="form-control" />

													@if ($errors->has('business_license1'))

													<span class="help-block">

														<strong>{{ $errors->first('business_license1') }}</strong>

													</span>

													@endif

												</div>

												<div class="business_tab business_license">

													<label id="county-change1" class="control-label">License # :</label>

													<input name="business_license3" placeholder="" value="{{ Auth::user()->business_license3}}" type="text" id="business_license1" class="form-control" />

													@if ($errors->has('business_license3'))

													<span class="help-block">

														<strong>{{ $errors->first('business_license3') }}</strong>

													</span>

													@endif

												</div>

												<div class="business_tab business_expire">

													<label class="control-label">Expire Date :</label>

													<input type="text" class="form-control" id="due_date2" name="due_date2" value="{{ Auth::user()->due_date2}}">

												</div>

											</div>

											<div class="business_tabs">

												<div class="business_tab business_juris"></div>

												<div class="business_tab business_city"></div>

												<div class="business_tab business_county"></div>

												<div class="business_tab business_renew">

													<a href="javascript:void(0);" class="business_addbtn">Renew Now</a>

												</div>

												<div class="business_tab business_view">

													<a href="javascript:void(0);" class="business_addbtn">View License</a>

												</div>

											</div>

										</div>

                                        

										<div class="form-tab-title">

											<h4>Insurance License Information</h4>

										</div>

										

										<div class="insu_tabs_main">

											<div class="insu_tabs">

												<div class="insu_tab insu_state">

													<label>State :</label>

													<select name="" id="" class="form-control-insu" placeholder="State">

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

												<div class="insu_tab insu_type_l">

													<label>Type of License :</label>

													<select type="text" class="form-control-insu">

														<option value="">Select</option>

														<option value="">Life</option>

														<option value="">Health</option>

														<option value="">Life & Health</option>

														<option value="">Property & Casualty</option>

													</select>

												</div>

												<div class="insu_tab insu_licen_id">

													<label>License # :</label>

													<input type="text" class="form-control-insu" placeholder="" >

												</div>

												<div class="insu_tab insu_license">

													<label>License ?? :</label>

													<select type="text" class="form-control-insu">

														<option value="">Select</option>

														<option value="">Agent</option>

														<option value="">Broker</option>

														<option value="">Company Name</option>

													</select>

												</div>

												<div class="insu_tab insu_expire">

													<label>Expire Date :</label>

													<input type="text" class="form-control-insu" placeholder="" >

												</div>

												<div class="insu_tab insu_notes">

													<label>Notes :</label>

													<input type="text" class="form-control-insu" placeholder="" >

												</div>

												<div class="insu_add">

													<button id="add_row" type="button" class="addbtn btn-success">ADD</button>

												</div>

											</div>

										</div>

									</div>



									<div class="form-tab-button">

										<div class="col-md-12">

											<div class="col-md-7 col-md-offset-3">

												<button type="submit" class="btn btn-success btn-primary1">Save</button>

												<a href='{{url('/VARR-Admin/dashboard')}}' class="btn btn-danger" > Cancel </a>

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



<script>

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

	var room = 1;

function education_fields() {

 

    room++;

    var objTo = document.getElementById('education_fields')

    var divtest = document.createElement("div");

	divtest.setAttribute('class', 'form-group removeclass'+room);

    divtest.innerHTML = "<div class='share_tabs'><div class='share_tab share_firstn'><input type='text' class='form-control-insu' name='agent_fname1[]' placeholder='First Name'></div><div class='share_tab share_m'><input type='text' class='form-control-insu' name='agent_mname1[]' placeholder='M'></div><div class='share_tab share_lastn'><input type='text' class='form-control-insu' name='agent_lname1[]' placeholder='Last Name'></div><div class='share_tab share_position'><select name='agent_position[]' id='' class='form-control-insu'><option value=''>Position</option><option value='CEO'>CEO</option><option value='CFO'>CFO</option><option value='Secretary'>Secretary</option><option value='Sec'>CEO / CFO / Sec.</option></select></div><div class='share_tab share_persentage'><input class='form-control-insu numeric1' name='agent_per[]' placeholder='' type='text'></div><div class='share_tab share_date'><input type='text' class='effective_date form-control-insu' name='effective_date[]' placeholder='Effective Date'></div><div class='share_remove'><input name='conid[] value='' type='hidden' placeholder='' id='conid' class='textonly form-control' /><button class='btn btn-danger' type='button' onclick='remove_education_fields("+ room +");'>Remove </button></div></div>";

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

			var fieldHTML = "<div class='insu_tabs'><div class='insu_tab insu_state'><label>State :</label><select name='' id='' class='form-control-insu' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='insu_tab insu_type_l'><label>Type of License :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Life</option><option value=''>Health</option><option value=''>Life & Health</option><option value=''>Property & Casualty</option></select></div><div class='insu_tab insu_licen_id'><label>License # :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_license'><label>License ?? :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Agent</option><option value=''>Broker</option><option value=''>Company Name</option></select></div><div class='insu_tab insu_expire'><label>Expire Date :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_notes'><label>Notes :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_remove'><button id='delete_row' type='button' class='removebtn btn-danger'>Remove</button></div>";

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





@endsection()