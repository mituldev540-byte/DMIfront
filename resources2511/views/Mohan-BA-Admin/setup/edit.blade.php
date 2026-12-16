@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
      <div class="main">
         <!-- MAIN CONTENT -->
         <section class="content-header">
              <h1>Edit Insurance Company</h1>
      </section>
         <div class="main-content">
            <div class="container-fluid">
               <div class="panel">
                        <div class="panel-body">
                              <div id="exTab2" class="tab-form">
                                 <ul class="nav nav-tabs nav-justified">
                                    <li class="active"><a href="#1" data-toggle="tab">Company Information</a></li>
                                    <li><a href="#2" data-toggle="tab">Contact Information</a></li>
                                    <li><a href="#3" data-toggle="tab">Product Information</a></li>
                                    <li><a href="#4" data-toggle="tab">Rating</a></li>
                                 </ul>

                              <form role="form" method="post" class="" id="" action="{{route('insurance.update',$insurance->id)}}" >
                                 {{csrf_field()}} {{method_field('PATCH')}} 
                                 <div class="tab-content">
                                 
                                    <div class="tab-pane active" id="1">
                                       
                                       <div class="form-tab {{ $errors->has('company_name') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Insurance Company Name :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-8">
                                                   <input type="text" class="form-control"  value="{{$insurance->company_name}}" name="company_name" placeholder="Insurance Company Name" >
                                                   @if ($errors->has('company_name'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('company_name') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       
                                       <div class="form-tab {{ $errors->has('address') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Address :</label>
                                          <div class="col-md-7">
                                             <textarea class="form-control" rows="1" name="address" placeholder="Address"> {{$insurance->address}}</textarea>
                                             @if ($errors->has('address'))
                                             <span class="help-block">
                                             <strong>{{ $errors->first('address') }}</strong>
                                             </span>
                                             @endif
                                          </div>
                                       </div>                                    
                                       
                                       <div class="form-tab {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('state') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }}">
                                          <label class="col-md-3">City / State / Zip :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                                   <input type="text" name="city" id="city" value="{{$insurance->city}}" class="form-control" placeholder="City" >
                                                   @if ($errors->has('city'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('city') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4">
                                                   <select id="state" name="state" class="form-control" placeholder="State">
                                                     @if(empty($insurance->state))                                
                                                    <option value=''>State</option>                                     
                                                    @else <option value='{{$insurance->state}}'>{{$insurance->state}}</option>
                                                    @endif  
                                                      <option value="">State</option>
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
                                                   @if ($errors->has('state'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('state') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4 {{ $errors->has('zip') ? ' has-error' : '' }}">
                                                   <input type="text" id="zip" name='zip' value="{{$insurance->zip}}" class="form-control" placeholder="Zip" >
                                                   @if ($errors->has('zip'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('zip') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       
                                       <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Country :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-4">
                                                   <select name="country" id="country" class="form-control" placeholder="State">
                                                    @if(empty($insurance->country))                                
                                                  <option value=''>Country</option>
                                                  @else <option value='{{$insurance->country}}'> {{$insurance->country}}</option>
                                                   @endif 
                                                      <option value="USA">USA</option>
                                                      <option value="India">India</option>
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
                                       
                                       <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Telephone Number 1 :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-4">
                                                   <input type="text" class="form-control" name="telephone1" id="telephone1" value="{{$insurance->telephone1}}" placeholder="Telephone No" >
                                                   @if ($errors->has('telephone1'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('telephone1') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4">
                                                   <select name="telephone_type1" id="telephone_type1" class="form-control" placeholder="">
                                                <option value='Mobile' @if($insurance->telephone_type1=='Mobile') selected @endif>Mobile</option>
                                                <option value='Home' @if($insurance->telephone_type1=='Home') selected @endif>Home</option>
                                                <option value='Work' @if($insurance->telephone_type1=='Work') selected @endif>Work</option>
                                                <option value='Office' @if($insurance->telephone_type1=='Office') selected @endif>Office</option>
                                                <option value='Other' @if($insurance->telephone_type1=='Other') selected @endif>>Other</option>
                                                   </select>
                                                   @if ($errors->has('telephone_type1'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('telephone_type1') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4">
                                                   <input type="text" class="form-control" id="ext1" readOnly value="{{$insurance->ext1}}" name='ext1' placeholder="Extension" >
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       
                                       <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Telephone Number 2 :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-4">
                                                   <input type="text" class="form-control" name="telephone2" id="telephone2" value="{{$insurance->telephone2}}" placeholder="Telephone No" >
                                                   @if ($errors->has('telephone2'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('telephone2') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4">
                                                <select name="telephone_type2" id="telephone_type2" class="form-control" placeholder="">
                                                <option value='Mobile' @if($insurance->telephone_type2=='Mobile') selected @endif>Mobile</option>
                                                <option value='Home' @if($insurance->telephone_type2=='Home') selected @endif>Home</option>
                                                <option value='Work' @if($insurance->telephone_type2=='Work') selected @endif>Work</option>
                                                <option value='Office' @if($insurance->telephone_type2=='Office') selected @endif>Office</option>
                                                <option value='Other' @if($insurance->telephone_type2=='Other') selected @endif>Other</option>
                                                   </select>
                                                    @if ($errors->has('telephone_type2'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('telephone_type2') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4">
                                                   <input type="text" class="form-control" id="ext2" readOnly value="{{$insurance->ext2}}" name='ext2' placeholder="Extension" >
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       
                                       <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Email :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-8">
                                                   <input type="text" class="form-control" value="{{$insurance->email}}" id="email" name="email" placeholder="Email" >
                                                   @if ($errors->has('email'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('email') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       
                                       <div class="form-tab {{ $errors->has('website') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Website :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-8">
                                                   <input type="text" class="form-control" value="{{$insurance->website}}" id="website" name="website"  placeholder="Website" >
                                                   @if ($errors->has('website'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('website') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       
                                    </div>
                                    
                                    <div class="tab-pane" id="2">
                                       
                                       <div class="form-tab">
                                          <label class="col-md-3">Name :</label>
                                          <div class="col-md-7  {{ $errors->has('fname') ? ' has-error' : '' }}{{ $errors->has('mname') ? ' has-error' : '' }}{{ $errors->has('lname') ? ' has-error' : '' }}">
                                             <div class="row">
                                                <div class="col-md-4 {{ $errors->has('fname') ? ' has-error' : '' }}">
                                                   <input type="text" id="fname" value="{{$insurance->fname}}" name="fname" class="form-control" placeholder="First Name">
                                                   @if ($errors->has('fname'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('fname') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4 {{ $errors->has('mname') ? ' has-error' : '' }}">
                                                   <input type="text" id="mname" value="{{$insurance->mname}}" name="mname" class="form-control" placeholder="Middle Name">
                                                   @if ($errors->has('mname'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('mname') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4 {{ $errors->has('lname') ? ' has-error' : '' }}">
                                                   <input type="text" id="lname" value="{{$insurance->lname}}" name="lname" class="form-control" placeholder="Last Name">
                                                   @if ($errors->has('lname'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('lname') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                             </div>
                                          </div>
                                       </div>

                                       <div class="form-tab {{ $errors->has('cont_telephone_number1') ? ' has-error' : '' }} {{ $errors->has('cont_telephone_type1') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Telephone Number Work :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-4">
                                                   <input type="text" class="form-control" name="cont_telephone_number1" value="{{$insurance->cont_telephone_number1}}" id="cont_telephone_number1" placeholder="Telephone No" >
                                                   @if ($errors->has('cont_telephone_number1'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('cont_telephone_number1') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4">
                                                   <select name="cont_telephone_type1" id="cont_telephone_type1" class="form-control" placeholder="">
                                                <option value='Mobile' @if($insurance->cont_telephone_type1=='Mobile') selected @endif>Mobile</option>
                                                <option value='Home' @if($insurance->cont_telephone_type1=='Home') selected @endif>Home</option>
                                                <option value='Work' @if($insurance->cont_telephone_type1=='Work') selected @endif>Work</option>
                                                <option value='Office' @if($insurance->cont_telephone_type1=='Office') selected @endif>Office</option>
                                                <option value='Other' @if($insurance->cont_telephone_type1=='Other') selected @endif>Other</option>
                                                   </select>
                                                   @if ($errors->has('cont_telephone_type1'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('cont_telephone_type1') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4">
                                                   <input type="text" class="form-control" id="cont_telephone_ext1" readOnly  name='cont_telephone_ext1' value="{{$insurance->cont_telephone_ext1}}" placeholder="Extension" >
                                                </div>
                                             </div>
                                          </div>
                                       </div>

                                       <div class="form-tab {{ $errors->has('cont_telephone_number2') ? ' has-error' : '' }} {{ $errors->has('cont_telephone_type2') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Telephone Number Cell :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-4">
                                                   <input type="text" class="form-control" name="cont_telephone_number2" id="cont_telephone_number2" value="{{$insurance->cont_telephone_number2}}" placeholder="Telephone No" >
                                                   @if ($errors->has('cont_telephone_number2'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('cont_telephone_number2') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4">
                                                   <select name="cont_telephone_type2" id="cont_telephone_type2" class="form-control" placeholder="">
                                                <option value='Mobile' @if($insurance->cont_telephone_type2=='Mobile') selected @endif>Mobile</option>
                                                <option value='Home' @if($insurance->cont_telephone_type2=='Home') selected @endif>Home</option>
                                                <option value='Work' @if($insurance->cont_telephone_type2=='Work') selected @endif>Work</option>
                                                <option value='Office' @if($insurance->cont_telephone_type2=='Office') selected @endif>Office</option>
                                                <option value='Other' @if($insurance->cont_telephone_type2=='Other') selected @endif>Other</option>
                                                   </select>
                                                   @if ($errors->has('cont_telephone_type2'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('cont_telephone_type2') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <div class="col-md-4">
                                                   <input type="text" class="form-control" id="cont_telephone_ext2" readOnly  name='cont_telephone_ext2' value="{{$insurance->cont_telephone_ext2}}" placeholder="Extension" >
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    
                                       <div class="form-tab {{ $errors->has('cont_email') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Email :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-8">
                                                   <input type="text" class="form-control" value="{{$insurance->cont_email}}" id="cont_email" name="cont_email" placeholder="Email" >
                                                   @if ($errors->has('cont_email'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('cont_email') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       
                                       <div class="form-tab {{ $errors->has('cont_department') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Department :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-8">
                                                   <input type="text" class="form-control" value="{{$insurance->cont_department}}" id="cont_department" 
                                                   name="cont_department" placeholder="Department" >
                                                   @if ($errors->has('cont_department'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('cont_department') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       
                                    </div>
                                    
                                    <div class="tab-pane" id="3">
                                       <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                          <div class="panel panel-default">
                                             <div class="panel-heading" role="tab" id="headingOne">
                                                <h4 class="panel-title">
                                                   <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                      <i class="more-less glyphicon glyphicon-plus"></i>
                                                      Bond
                                                   </a>
                                                </h4>
                                             </div>
                                             <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                                <div class="panel-body accordion-body">
                                                   <div class="comm_tabs_main">
                                                      <div class="comm_tabs">
                                                         <div class="comm_tab comm_state_main">
                                                            <label>State</label>
                                                            <select name="" id="" class="form-control" placeholder="State">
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
                                                         <div class="comm_tab comm_type">
                                                            <label>Type of Bond</label>
                                                            <input type="text" class="form-control-insu" placeholder="Type of Bond">
                                                         </div>
                                                         <div class="comm_tab comm_obilgee_name">
                                                            <label>Obilgee Name</label>
                                                            <input type="text" class="form-control-insu" placeholder="Obilgee Name">
                                                         </div>
                                                         <div class="comm_tab comm_commission">
                                                            <label>Commission Rate</label>
                                                            <input type="text" class="form-control-insu" placeholder="Commission Rate">
                                                         </div>
                                                         <div class="comm_add">
                                                            <button type="button" id="add_row1" class="comm_addbtn btn-success">ADD</button>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>

                                          <div class="panel panel-default">
                                             <div class="panel-heading" role="tab" id="headingTwo">
                                                <h4 class="panel-title">
                                                   <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                      <i class="more-less glyphicon glyphicon-plus"></i>
                                                      Personal Lines
                                                   </a>
                                                </h4>
                                             </div>
                                             <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                                <div class="panel-body accordion-body">
                                                </div>
                                             </div>
                                          </div>

                                          <div class="panel panel-default">
                                             <div class="panel-heading" role="tab" id="headingThree">
                                                <h4 class="panel-title">
                                                   <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                      <i class="more-less glyphicon glyphicon-plus"></i>
                                                      Commercial Insurance
                                                   </a>
                                                </h4>
                                             </div>
                                             <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                                <div class="panel-body">
                                                   
                                                </div>
                                             </div>
                                          </div>
                                          
                                          <div class="panel panel-default">
                                             <div class="panel-heading" role="tab" id="headingFour">
                                                <h4 class="panel-title">
                                                   <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseThree">
                                                      <i class="more-less glyphicon glyphicon-plus"></i>
                                                      Other Insurance
                                                   </a>
                                                </h4>
                                             </div>
                                             <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">
                                                <div class="panel-body">
                                                </div>
                                             </div>
                                          </div>

                                       </div><!-- panel-group -->
                                    </div>

                                    
                                    <div class="tab-pane" id="4">
                                       <h3>Step 4</h3>
                                       <p>This is step 4</p> 
                                    </div>
                                    
                                    <div class="clearfix"></div>
                                 </div>

                              <div class="form-tab-button">
                                 <div class="col-md-7 col-md-offset-3">
                                    <button type="submit" class="btn btn-success btn-primary1">Save</button>
                                    <a href='{{url('/VARR-Admin/dashboard')}}' class="btn btn-danger" > Cancel </a>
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
     

<script>
   $("#telephone1").mask("(999) 999-9999");
   $("#telephone2").mask("(999) 999-9999");
   $("#ext1").mask("99999");
   $("#ext2").mask("99999");
   $("#zip").mask("99999");
   $("#cont_telephone_number1").mask("(999) 999-9999");
   $("#cont_telephone_number2").mask("(999) 999-9999");
   $("#cont_telephone_ext1").mask("99999");
   $("#cont_telephone_ext2").mask("99999");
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
var dat2 = $('#cont_telephone_ext1').val();
$('#cont_telephone_type1').on('change', function() {
if(this.value=='Office')
{
document.getElementById('cont_telephone_ext1').removeAttribute('readonly');
$('#cont_telephone_ext1').val();
}
else
{
document.getElementById('cont_telephone_ext1').readOnly =true;
  $('#cont_telephone_ext1').val('');
}
})
</script>
<script>
var dat2 = $('#cont_telephone_ext2').val();
$('#cont_telephone_type2').on('change', function() {
if(this.value=='Office')
{
document.getElementById('cont_telephone_ext2').removeAttribute('readonly');
$('#cont_telephone_ext2').val();
}
else
{
document.getElementById('cont_telephone_ext2').readOnly =true;
  $('#cont_telephone_ext2').val('');
}
})
</script>

<script type="text/javascript">
   $(document).ready(function(){
      var maxField = 5;
      //Input fields increment limitation
      var addButton = $('#add_row1');
      //Add button selector
      var wrapper = $('.comm_tabs_main');
      //Input field wrapper
      var fieldHTML = "<div class='comm_tabs'><div class='comm_tab comm_state_main'><label>State</label><select name='' id='' class='form-control' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='comm_tab comm_type'><label>Type of Bond</label><input type='text' class='form-control-insu' placeholder='Type of Bond'></div><div class='comm_tab comm_obilgee_name'><label>Obilgee Name</label><input type='text' class='form-control-insu' placeholder='Obilgee Name'></div><div class='comm_tab comm_commission'><label>Commission Rate</label><input type='text' class='form-control-insu' placeholder='Commission Rate'></div><div class='comm_remove'><button type='button' id='delete_row1' class='comm_removebtn btn-danger'>Remove</button></div>";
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
      $(wrapper).on('click', '#delete_row1', function(e){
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

